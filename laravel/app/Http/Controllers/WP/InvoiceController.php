<?php

namespace App\Http\Controllers\WP;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\BillPAT;
use App\Model\BillReklame;
use App\Model\BillPBB;
use App\Model\RefReklame;
use App\Model\CaraBayar;
use App\Model\MBayarPajak;
use App\Model\DBayarPajak;
use App\Model\MSSPD;
use App\Model\DSSPD;
use App\Model\PembayaranSP2D;
use App\Mail\SPTPDOTP;
use App\Model\BillBPHTB;
use App\Model\BillSP2D;
use App\Model\BillSp2dNtpd;
use App\Model\MSPTPDSP2D;
use App\Model\InfoSPTPDSP2D;
use App\Model\Fasilitas;
use App\Model\DBayarSPTPDSP2D;
use App\Model\PdkgSPTPDSP2D;
use App\Model\PNAListPenerima;
use App\Model\MSPTPDSP2DHist;
use App\Model\InfoSPTPDSP2DHist;
use App\Model\DBayarSPTPDSP2DHist;
use App\Model\PdkgSPTPDSP2DHist;
use App\Model\RefSP2D;
use App\Model\RefPDKGSPTPD;
use App\Model\MSPTPDBulk;
use App\Model\SPTPDPetugas;
use App\Model\KodeBayarWait;
use App\Model\KodeBayarPaid;
use App\Model\JenisPajak;
use App\Model\RefPAT;
use App\Model\RefPBB;
use App\Model\BPHTB;
use App\Model\RefCaraBayar;
use App\Model\RefPetunjukBayar;
use App\Model\DatObjek;
use App\Model\DatPemeriksaan;
use App\Helpers\VirtualAccountHelper;
use App\Model\MParameter;
use App\Model\MSPTPDSP2DDraft;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Auth, DB, PDF, Str;
use Carbon\Carbon;
use Datetime;

class InvoiceController extends Controller
{
    public $detailPembayaran = [];
    public $dataWp = [];
    public $vw_bill = [];
    const JENISPAJAK = "PBB-KB";
    const KODEJENISPAJAKSP2D = "03";
    const KODEJENISPAJAKREF = "09";
    const BERDASARKAN_SKPD = 'skpd';
    const BERDASARKAN_KODEBAYAR = 'kodebayar';
    const STATUS_BLM_TERBAYARKAN = 'Belum Terbayarkan';
    const STATUS_TAGIHAN_BELUM_DIBAYAR = 'Tagihan Belum Dibayar';
    const JENIS_PEMBAYARAN_KODE_BAYAR = 'KODE BAYAR';

    private $_listBerdasarkan = [
        'kodebayar' => 'Berdasarkan Kode Bayar',
        'skpd' => 'Berdasarkan SKPD/STPD/SPPT'
    ];

    public function __construct()
    {
        $this->middleware('auth:web');
    }

    public function index()
    {
        $user = Auth::User();
        $title = 'Pajak Air Tanah';
        $objects = DB::select("SELECT * FROM VW_REF_PAT WHERE
        NO_KTP='$user->nik_npwp_nokehakiman' OR NPWP_PUSAT='$user->nik_npwp_nokehakiman'");
        return view('wp.pat.index', compact('objects', 'user', 'title'));
    }

    #===========================Fungsi riwayat===========================#
    function get_riwayat(Request $request)
    {

        $user = Auth::User();
        $thn = $request->thn != '' ? $request->thn : date("Y");

        $kodeBayarTypeWait = KodeBayarWait::select('*')->where('THNPAJAK', $thn)->with(['carabayar' => function ($query) {
            $query->with(['petunjukbayar']);
        }]);

        $kodeBayarTypePaid = KodeBayarPaid::select('*')->where('THNPAJAK', $thn)->with(['carabayar' => function ($query) {
            $query->with(['petunjukbayar']);
        }]);


        // --Wait-- //
        $nopd = $request->nopd != '' ? $request->nopd : "%";
        $skpd = $request->skpd != '' ? $request->skpd : "%";
        $jenispajakid = $request->jenis_pajak_id != 'ALL'  ? $request->jenis_pajak_id : "%";
        $status = $request->status;

        $wait = $kodeBayarTypeWait->where([
            ['userid', $user->userid],
            ['nopd', 'like', $nopd],
            ['jenispajakid', 'like', $jenispajakid],
            ['no_skpd', 'like', $skpd]
        ]);
        $countWait = $wait->count();
        $itemWait = $wait->orderBy("TGLPERMOHONAN", "desc");
        $riwayatsWait =  $itemWait->get();

        $w = 0;
        $today = date("Y-m-d");
        $history_va = $this->_getListActiveAndHistory()['history'];

        if(count($riwayatsWait)>0){
            foreach ($riwayatsWait as $object) {

                $date_expired = date_add(date_create($object->tglpermohonan), date_interval_create_from_date_string("14 days"));
                $object->tglpermohonan = (Carbon::parse($object->tglpermohonan)->format('Y') == '2023' && trim($object->sspd_input) == 'BH') ? '31-12-2023 23:59:59' : date_format($date_expired, 'd-m-Y H:i:s');
                $object->nilai = "Rp. " . fnumber($object->nilai);
                $object->no_skpd = ($object->no_skpd != '0') ? $object->no_skpd : '';

                switch ($object->jenispajakid) {
                    case "3":
                        $slug = 'pbbkb';
                        break;
                    case "5":
                        $slug = 'hotel';
                        break;
                    case "6":
                        $slug = 'restoran';
                        break;
                    case "7":
                        $slug = 'hiburan';
                        break;
                    case "9":
                        $slug = 'penerangan';
                        break;
                    case "10":
                        $slug = 'parkir';
                        break;
                }

                if (strtotime($object->tglpermohonan) < strtotime($today)) {
                    $riwayatsWait[$w]->status_riwayat = 'expired';
                    $riwayatsWait[$w]->keterangan = '';
                } else {
                    $riwayatsWait[$w]->status_riwayat = 'wait';
                    $riwayatsWait[$w]->keterangan ='<div class="clearfix"></div><a href="javascript:;" onclick="batalKodeBayar(`'.$object->kodebayar.'`,`'.$slug.'`,`UMUM`)" title="Batalkan Kode Bayar"><i class="fas fa-times-circle"></i>Batalkan</a>';
                }

                // $riwayatsWait[$w]->noVa = '-';
                foreach ($history_va as $key => $object_va) {
                    $first = count($object_va['dataSet']) > 0 && $object_va['dataSet']->where('berdasarkan', '!=', 'skpd')->firstWhere('kodebayar', $object->kodebayar);

                    if (count($object_va['dataSet']) > 0 && $first) {
                        $riwayatsWait[$w]->noVa = $object_va['noVa'];
                        $riwayatsWait[$w]->masaberlaku =  $object_va['masaBerlaku'];
                        break;
                    }
                }

                $w++;
            }
        }


        // --Paid-- //
        $paid = $kodeBayarTypePaid->where([
            ['userid', $user->userid],
            ['nopd', 'like', $nopd],
            ['jenispajakid', 'like', $jenispajakid],
            ['no_skpd', 'like', $skpd]
        ]);
        $countPaid = $paid->count();
        $itemPaid = $paid->orderBy("TGLPERMOHONAN", "desc");
        $riwayatsPaid =  $itemPaid->get();

        $p = 0;
        //$sp2ds = ['hotel', 'hiburan', 'parkir', 'pbbkb', 'penerangan', 'restoran'];
        $slug = '';
        if(count($riwayatsPaid)>0){
            foreach ($riwayatsPaid as $object) {
                $date_expired = date_add(date_create($object->tglpermohonan), date_interval_create_from_date_string("14 days"));
                // $object->tglpermohonan = date_format($date_expired, 'd-m-Y H:i:s');
                $object->tglpermohonan = (Carbon::parse($object->tglpermohonan)->format('Y') == '2023' && trim($object->sspd_input) == 'BH') ? '31-12-2023 23:59:59' : date_format($date_expired, 'd-m-Y H:i:s');
                $object->nilai = "Rp. " . fnumber($object->nilai);
                $object->no_skpd = ($object->no_skpd != '0') ? $object->no_skpd : '';

                $riwayatsPaid[$p]->keterangan = '';

                if ($object->jenispajakid == '3' || $object->jenispajakid == '5' || $object->jenispajakid == '6' || $object->jenispajakid == '7' || $object->jenispajakid == '9' || $object->jenispajakid == '10') {

                    switch ($object->jenispajakid) {
                        case "3":
                            $slug = 'pbbkb';
                            break;
                        case "5":
                            $slug = 'hotel';
                            break;
                        case "6":
                            $slug = 'restoran';
                            break;
                        case "7":
                            $slug = 'hiburan';
                            break;
                        case "9":
                            $slug = 'penerangan';
                            break;
                        case "10":
                            $slug = 'parkir';
                            break;
                    }

                    $pembayarans = PembayaranSP2D::where('kodebayar', $object->kodebayar)
                        ->where('kodeobjek', $object->nopd)->get();
                    foreach ($pembayarans as $pembayaran) {
                        if ($pembayaran->status == "SUDAH BAYAR") {
                            $riwayatsPaid[$p]->keterangan = '<a target="_blank" href="' . url('wp/' . $slug . '/buktibayar/' . $pembayaran->sspdid . '/' . $pembayaran->jenissetoran) . '" title="bukti"><i class="fas fa-list-alt"></i>&nbsp;&nbsp;Bukti Lunas</a>';
                        }
                    }
                }

                if ($object->jenispajakid == '4') {
                    $pembayarans = BillPAT::where('nopd', $object->nopd)
                        ->where('nomor_skpd', $object->no_skpd)->get();
                    foreach ($pembayarans as $pembayaran) {
                        if ($pembayaran->status_bayar == "SUDAH DIBAYAR") {
                            $riwayatsPaid[$p]->keterangan =
                                '<a target="_blank" href="' . url('wp/pat/get/bukti_pembayaran/' . $pembayaran->nopd . '/' . $pembayaran->nomor_skpd) . '" title="bukti"><i class="fas fa-list-alt"></i>&nbsp;&nbsp;Bukti Lunas</a>';
                        }
                    }
                }

                if ($object->jenispajakid == '8') {
                    $pembayarans = BillReklame::where('nopd', $object->nopd)
                        ->where('no_skpd', $object->no_skpd)->get();
                    foreach ($pembayarans as $pembayaran) {
                        if ($pembayaran->status_bayar == "SUDAH DIBAYAR") {
                            $riwayatsPaid[$p]->keterangan =
                                '<a target="_blank" href="' . url('wp/reklame/get/bukti_pembayaran/' . $object->no_skpd) . '" title="bukti"><i class="fas fa-list-alt"></i>&nbsp;&nbsp;Bukti Lunas</a>';
                        }
                    }
                }

                if ($object->jenispajakid == '11') {
                    $pembayarans = BPHTB::where('kodedaftar', $object->kode)->get();
                    foreach ($pembayarans as $pembayaran) {
                        if ($pembayaran->status == 9) {
                            $riwayatsPaid[$p]->keterangan = '<a target="_blank" href="' . url('wp/bphtb/buktibayar/' . $pembayaran->kodedaftar) . '" title="bukti"><i class="fas fa-list-alt"></i>&nbsp;&nbsp;Bukti Lunas</a>';
                        }
                    }
                }

                if ($object->jenispajakid == '13') {
                    $pembayarans = BillPBB::where('kode', $object->kodebayar)
                        ->where('nop', $object->nopd)->get();
                    foreach ($pembayarans as $pembayaran) {
                        if ($pembayaran->status_pembayaran == "LUNAS") {
                            $riwayatsPaid[$p]->keterangan = '<a target="_blank" href="' . url('wp/pbb/get/bukti_pembayaran/' . $pembayaran->kode . '/' . $pembayaran->nop) . '" title="bukti"><i class="fas fa-list-alt"></i>&nbsp;&nbsp;Bukti Lunas</a>';
                        }
                    }
                }
                $riwayatsPaid[$p]->keterangan = '<a target="_blank" href="' . url('esppt/invoice/cetak/' . $object->kodebayar) . '" title="bukti"><i class="fas fa-print"></i>&nbsp;&nbsp;Cetak</a>';

                $riwayatsPaid[$p]->status_riwayat = 'paid';
                $p++;
            }
        }


        $riwayats = [];
        if ($status == 'wait' || $status == 'expired') {
            $totalKodeBayar = $countWait;
            $riwayats =  json_decode($riwayatsWait);
        } else if ($status == 'paid') {
            $totalKodeBayar = $countPaid;
            $riwayats =  json_decode($riwayatsPaid);
        } else {
            //if(count($riwayatsWait)>0 && count($riwayatsPaid)>0){
                $totalKodeBayar = $countWait + $countPaid;
                $riwayats = array_merge(json_decode($riwayatsPaid), json_decode($riwayatsWait));
            // }else if(count($riwayatsWait)>0){
            //     $totalKodeBayar = $countWait;
            //     $riwayats = json_decode($riwayatsWait);
            // }else if(count($riwayatsPaid)>0){
            //     $totalKodeBayar = $countPaid;
            //     $riwayats = json_decode($riwayatsPaid);
            // }
        }


        if ($status == 'wait') {
            foreach ($riwayats as $key => $value) {
                if ($value->status_riwayat != 'wait') {
                    unset($riwayats[$key]);
                }
            }
        } else if ($status == 'expired') {
            foreach ($riwayats as $key => $value) {
                if ($value->status_riwayat != 'expired') {
                    unset($riwayats[$key]);
                }
            }
        } else if ($status == 'paid') {
            foreach ($riwayats as $key => $value) {
                if ($value->status_riwayat != 'paid') {
                    unset($riwayats[$key]);
                }
            }
        }

        $totalFiltered = count($riwayats);
        $totalPembayaran = $totalKodeBayar;


        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPembayaran),
            "recordsFiltered" => intval($totalFiltered),
            "data" => array_values($riwayats),
        );
        echo json_encode($json_data);
    }

    public function cetak($kodebayar)
    {
        $data = KodeBayarWait::with(['user'])
            ->where('kodebayar', $kodebayar)
            ->first();

        if (!$data) {
            $data = KodeBayarPaid::with(['user'])
                ->where('kodebayar', $kodebayar)
                ->first();
        }

        $dataWp = $data->user;
        if ($data->jenispajakid == '3' || $data->jenispajakid == '5' || $data->jenispajakid == '6' || $data->jenispajakid == '7' || $data->jenispajakid == '10') {
            $dtl = RefSP2D::where('nop', $data->nopd)->first();
            $data->alamat_op = $dtl->alamat_op;
        } else if ($data->jenispajakid == '8') {
            $dtl = RefReklame::where('nopd', str_replace(".", "", $data->nopd))->first();
            $data->alamat_op = $dtl->alamat_pasang;
        } else if ($data->jenispajakid == '4') {
            $dtl = RefPAT::where('nopd', $data->nopd)->first();
            $data->alamat_op = $dtl->alamat_op;
        } else if ($data->jenispajakid == '13') {
            $dtl = RefPBB::where('nop', $data->nopd)->first();
            $alamat_op = $dtl->jalan_op . ' ' . $dtl->blok_kav_no_op . ' ' . $dtl->rt_op . ' ' . $dtl->rw_op;
            $data->alamat_op = $alamat_op;
        } else if ($data->jenispajakid == '11') {
            $dtl = MBayarPajak::with(['dbayarpajak'])->where('kodebayar', $data->kodebayar)->first();
            $data->alamat_op = $dtl[0]['dbayarpajak']['alamat_objek'];
        } else {
            $data->alamat_op = '';
        }

        $bulan = bulan($data->masapajak);
        if (is_array($bulan)) $bulan = $data->masapajak;

        $pdf = PDF::loadView('pdf.buktibayar_esppt', compact('data', 'dataWp', 'bulan'));
        return $pdf->stream('kodebayar.pdf', ['Attachment' => 0]);
    }

    #===========================Fungsi detail riwayat===========================#
    function detail_riwayat(Request $request)
    {

        $user = Auth::User();

        if ($request->status_riwayat == 'expired' || $request->status_riwayat == 'wait') {
            $kodeBayarType = KodeBayarWait::select('*')->with(['carabayar' => function ($query) {
                $query->with(['petunjukbayar']);
            }]);
        } else {
            $kodeBayarType = KodeBayarPaid::select('*')->with(['carabayar' => function ($query) {
                $query->with(['petunjukbayar']);
            }]);
        }

        $riwayats = $kodeBayarType->where([
            ['userid', $user->userid],
            ['kodebayar', $request->kodebayar]
        ]);

        $item = $riwayats->orderBy("TGLPERMOHONAN", "desc");
        $riwayats = $item->get();


        $i = 0;
        $months = array('', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',  'Agustus',  'September', 'Oktober',  'November', 'Desember');

        if($riwayats[$i]['carabayarid'] == 84) {
            $petunjukbayarvirtual = RefPetunjukBayar::where('carabayarid', 2)->where('parentid', 1)->orderBy('nomor', 'ASC')->get();
            $riwayats[$i]->carabayar['petunjukbayar'] = [];

            foreach ($petunjukbayarvirtual as $item) {
                $riwayats[$i]->carabayar['petunjukbayarva'][] = $item;
            }

            $petunjukbayarvirtual = RefPetunjukBayar::where('carabayarid', 2)->where('petunjukbayarid', 1)->get();
            foreach ($petunjukbayarvirtual as $item) {
                $riwayats[$i]->carabayar['petunjukbayarvapetunjuk'][] = $item;
            }

            $petunjukbayarvirtual = RefPetunjukBayar::where('carabayarid', 2)->where('parentid', 9)->orderBy('nomor', 'ASC')->get();
            $riwayats[$i]->carabayar['petunjukbayar'] = [];

            foreach ($petunjukbayarvirtual as $item) {
                $riwayats[$i]->carabayar['petunjukbayarvaatm'][] = $item;
            }

            $petunjukbayarvirtual = RefPetunjukBayar::where('carabayarid', 2)->where('petunjukbayarid', 9)->get();
            foreach ($petunjukbayarvirtual as $item) {
                $riwayats[$i]->carabayar['petunjukbayarvapetunjukatm'][] = $item;
            }

            $petunjukbayarvirtual = RefPetunjukBayar::where('carabayarid', 4)->where('parentid', 24)->orderBy('nomor', 'ASC')->get();
            $riwayats[$i]->carabayar['petunjukbayar'] = [];

            foreach ($petunjukbayarvirtual as $item) {
                $riwayats[$i]->carabayar['petunjukbayarvateller'][] = $item;
            }

            $petunjukbayarvirtual = RefPetunjukBayar::where('carabayarid', 4)->where('petunjukbayarid', 24)->get();
            foreach ($petunjukbayarvirtual as $item) {
                $riwayats[$i]->carabayar['petunjukbayarvapetunjukteller'][] = $item;
            }

            $petunjukbayarvirtual = RefPetunjukBayar::where('carabayarid', 4)->where('parentid', 31)->orderBy('nomor', 'ASC')->get();
            $riwayats[$i]->carabayar['petunjukbayar'] = [];

            foreach ($petunjukbayarvirtual as $item) {
                $riwayats[$i]->carabayar['petunjukbayarvaebanking'][] = $item;
            }

            $petunjukbayarvirtual = RefPetunjukBayar::where('carabayarid', 4)->where('petunjukbayarid', 31)->get();
            foreach ($petunjukbayarvirtual as $item) {
                $riwayats[$i]->carabayar['petunjukbayarvapetunjukebanking'][] = $item;
            }

            $petunjukbayarvirtual = RefPetunjukBayar::where('carabayarid', 3)->where('parentid', 16)->orderBy('nomor', 'ASC')->get();
            $riwayats[$i]->carabayar['petunjukbayar'] = [];

            foreach ($petunjukbayarvirtual as $item) {
                $riwayats[$i]->carabayar['petunjukbayarvajakone'][] = $item;
            }

            $petunjukbayarvirtual = RefPetunjukBayar::where('carabayarid', 3)->where('petunjukbayarid', 16)->get();
            foreach ($petunjukbayarvirtual as $item) {
                $riwayats[$i]->carabayar['petunjukbayarvapetunjukjakone'][] = $item;
            }

            $petunjukbayarvirtual = RefPetunjukBayar::where('carabayarid', 3)->where('parentid', 35)->orderBy('nomor', 'ASC')->get();
            $riwayats[$i]->carabayar['petunjukbayar'] = [];

            foreach ($petunjukbayarvirtual as $item) {
                $riwayats[$i]->carabayar['petunjukbayarvambanking'][] = $item;
            }

            $petunjukbayarvirtual = RefPetunjukBayar::where('carabayarid', 3)->where('petunjukbayarid', 35)->get();
            foreach ($petunjukbayarvirtual as $item) {
                $riwayats[$i]->carabayar['petunjukbayarvapetunjukmbanking'][] = $item;
            }

            $petunjukbayarvirtual = RefPetunjukBayar::where('carabayarid', 5)->where('parentid', 42)->orderBy('nomor', 'ASC')->get();
            $riwayats[$i]->carabayar['petunjukbayar'] = [];

            foreach ($petunjukbayarvirtual as $item) {
                $riwayats[$i]->carabayar['petunjukbayarvampos'][] = $item;
            }

            $petunjukbayarvirtual = RefPetunjukBayar::where('carabayarid', 5)->where('petunjukbayarid', 42)->get();
            foreach ($petunjukbayarvirtual as $item) {
                $riwayats[$i]->carabayar['petunjukbayarvapetunjukmpos'][] = $item;
            }

            $petunjukbayarvirtual = RefPetunjukBayar::where('carabayarid', 5)->where('parentid', 51)->orderBy('nomor', 'ASC')->get();
            $riwayats[$i]->carabayar['petunjukbayar'] = [];

            foreach ($petunjukbayarvirtual as $item) {
                $riwayats[$i]->carabayar['petunjukbayarvacms'][] = $item;
            }

            $petunjukbayarvirtual = RefPetunjukBayar::where('carabayarid', 5)->where('petunjukbayarid', 51)->get();
            foreach ($petunjukbayarvirtual as $item) {
                $riwayats[$i]->carabayar['petunjukbayarvapetunjukcms'][] = $item;
            }
        }

        if($riwayats[$i]['carabayarid'] == 84) {
            $history_va = $this->_getListActiveAndHistory()['history'][$i];
        }
        foreach ($riwayats as $object) {
            $object->nilai = "Rp. " . fnumber($object->nilai);
            $object->pokok = "Rp. " . fnumber($object->pokok);
            $object->denda = "Rp. " . fnumber($object->denda);
            $object->sanksi = "Rp. " . fnumber($object->sanksi);
            $object->bunga = "Rp. " . fnumber($object->bunga);

            if($riwayats[$i]['carabayarid'] == 84) {
                if ($object->kodebayar == $history_va['dataSet'][$i]['kodebayar']) {
                    $history_va['noVa'];
                } else {
                    $history_va['noVa'] = '-';
                }
            } else {
                $history_va['noVa'] = '-';
            }

            $object->no_skpd = ($object->no_skpd != '0') ? $object->no_skpd : '';
            $object->thnpajak = ($object->thnpajak != '0') ? $object->thnpajak : '';

            if (strlen($object->masapajak) == 2 && substr($object->masapajak, 0, -1) == '0') {
                $object->masapajak = substr($object->masapajak, 1);
            }

            $object->masapajak = $months[$object->masapajak];

            if ($object->jenispajakid == '3' || $object->jenispajakid == '5' || $object->jenispajakid == '6' || $object->jenispajakid == '7' || $object->jenispajakid == '10') {
                $dtl = RefSP2D::where('nop', $object->nopd)->get();
                $riwayats[$i]->nama_wp = $dtl[0]->nama_op;
                $riwayats[$i]->alamat_wp = $dtl[0]->alamat_op;
                $riwayats[$i]->noVa = $history_va['noVa'];
            } else if ($object->jenispajakid == '8') {
                $dtl = RefReklame::where('nopd', str_replace(".", "", $object->nopd))->get();
                $riwayats[$i]->nama_wp = $dtl[0]->teks;
                $riwayats[$i]->alamat_wp = $dtl[0]->alamat_pasang;
                $riwayats[$i]->noVa = $history_va['noVa'];
            } else if ($object->jenispajakid == '4') {
                $dtl = RefPAT::where('nopd', $object->nopd)->get();
                $riwayats[$i]->nama_wp = $dtl[0]->nama_wp;
                $riwayats[$i]->alamat_wp = $dtl[0]->alamat_op;
                $riwayats[$i]->noVa = $history_va['noVa'];
            } else if ($object->jenispajakid == '13') {
                $dtl = RefPBB::where('nop', $object->nopd)->get();
                $alamat_op = $dtl[0]->jalan_op . ' ' . $dtl[0]->blok_kav_no_op . ' ' . $dtl[0]->rt_op . ' ' . $dtl[0]->rw_op;
                $riwayats[$i]->nama_wp = '';
                $riwayats[$i]->alamat_wp = $alamat_op;
                $riwayats[$i]->noVa = $history_va['noVa'];
            } else if ($object->jenispajakid == '11') {
                $dtl = MBayarPajak::with(['dbayarpajak'])->where('kodebayar', $object->kodebayar)->get();
                $riwayats[$i]->nama_wp = '';
                $riwayats[$i]->alamat_wp = $dtl[0]['dbayarpajak']['alamat_objek'];
                $riwayats[$i]->noVa = $history_va['noVa'];
            } else {
                $riwayats[$i]->nama_wp = '';
                $riwayats[$i]->alamat_wp = '';
            }

            $i++;
        }

        echo json_encode($riwayats);
    }


    #===========================Fungsi Awal===========================#
    function invoice()
    {
        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();

        $jenisPajak = JenisPajak::select('*')->get();


        $allOption = new \stdClass;
        $allOption->jenispajakid = 'ALL';
        $allOption->jenispajak = 'Semua Jenis Pajak';
        $jenisPajak->prepend($allOption);


        return view('invoice.requestInvoice', compact('carabayar', 'jenisPajak'));
    }

    function get_invoice(request $request)
    {
        // return json_encode($request->all());
        $userid = Auth::User()->userid;
        if ($request->jenis == '2') {
            $this->validate($request, [
                'stpd' => 'required|max:49'
            ]);
            $carabayar = $request->bank;
            $skpd = $request->stpd;

            // check existing bayar $skpd
            $existingBayarPajak = MBayarPajak::where('kode', $skpd)
                ->where('userid', $userid)
                ->where('status', 2) // status 2?
                ->first();
            if ($existingBayarPajak) {
                $date = Carbon::createFromFormat('Y-m-d H:i:s', $existingBayarPajak->tglpermohonan);
                $daysToAdd = 14;
                $date = $date->addDays($daysToAdd);
                if (Carbon::now()->lt($date)) {
                    return redirect()->back()->withInput(['tab' => 'kode_bayar'])->withErrors(["not_found_skpd" => 'Masih terdapat kode bayar yang aktif dengan kode ' . $existingBayarPajak->kodebayar . ' berlaku s.d ' . $date->format('d-m-Y H:i:s')]);
                }
            }
            if ($request->pajak == 'PAT') {
                $pembayarans = BillPAT::where('nomor_skpd', $request->stpd)
                    ->where('status_bayar', 'BELUM DIBAYAR')
                    ->orderBy('bulan_skpd', 'desc')->first();
                if (!($pembayarans)) {
                    //return redirect()->back()->withErrors(["not_found_skpd"=>"nomor skpd sudah dibayar / tidak ditemukan"]);
                    return redirect()->back()->withInput(['tab' => 'kode_bayar'])->withErrors(["not_found_skpd" => "nomor skpd sudah dibayar / tidak ditemukan"]);
                }
                $nopd = $pembayarans->nopd;
                if($carabayar == 84) {
                    if(!empty($pembayarans)) {
                        $int = array(
                            "nama_bank" => 'DKI',
                            "tanggal_request" => date("Y-m-d"),
                            "user_id" => $this->_getUserId(),
                            "total_amount" => intval($pembayarans->pajak_terutang),
                            "data_billing" => [[
                                "kode_payment" => "3000",
                                "kode_billing" => $pembayarans->nomor_skpd,
                                "kd_jenis_pajak" => "04",
                                "nama_jenis_pajak" => "PAT",
                                "tanggal_jatuh_tempo" => date('Y-m-d', strtotime($pembayarans->tgl_jth_tempo_bayar)),
                                "nominal" => intval($pembayarans->pajak_terutang),
                                "nop" => $pembayarans->nopd,
                                "no_skpd" => $pembayarans->nomor_skpd
                            ]]
                        );
                        // $res = $this->create_va($int);
                        try{
                            $result = VirtualAccountHelper::createBilling($int);

                            if ($result['error'] == false){
                                $history = $this->_getListActiveAndHistory();
                                $response = [
                                    'status' => true,
                                    'message' => 'Virtual Account Berhasil disimpan.',
                                    'active' => $history['active'],
                                    'history' => $history['history'],
                                ];
                                session()->flash('success', 'Virtual Account Berhasil disimpan.');
                                return redirect('/wp/virtual-account');
                            } else {
                                // $response['message']  = $result["response"];
                                $response['message']  = 'No VA tidak bisa digunakan, silakan cek apakah anda pernah membuat VA sebelumnya atau data skpd/stpd tidak ditemukan';
                                Log::error('Gagal Simpan Virtual Account', $result);
                                return redirect()->back()->withInput(['tab' => 'kode_bayar'])->withErrors(["not_found_skpd" => $response['message']]);
                            }
                        }catch(Throwable $ex){
                            Log::error($ex);
                        }
                    } else {
                        return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "generate nomor virtual account gagal"]);
                    }
                } else {
                    $this->generateKodeBayarPAT($nopd, $skpd, $carabayar);
                }
            } else if ($request->pajak == 'REKLAME') {
                $pembayarans = BillReklame::where('no_skpd', $request->stpd)
                    ->where('status_bayar', 'BELUM DIBAYAR')
                    ->first();
                if (!($pembayarans)) {
                    return redirect()->back()->withInput(['tab' => 'kode_bayar'])->withErrors(["not_found_skpd" => "nomor skpd sudah dibayar / tidak ditemukan"]);
                }
                $nopd = $pembayarans->nopd;
                if($carabayar == 84) {
                    if(!empty($pembayarans)) {
                        $int = array(
                            "nama_bank" => 'DKI',
                            "tanggal_request" => date("Y-m-d"),
                            "user_id" => $this->_getUserId(),
                            "total_amount" => intval($pembayarans->total_bayar),
                            "data_billing" => [[
                                "kode_payment" => "3000",
                                "kode_billing" => $pembayarans->no_skpd,
                                "kd_jenis_pajak" => "08",
                                "nama_jenis_pajak" => "PAJAK REKLAME",
                                "tanggal_jatuh_tempo" => date('Y-m-d', strtotime($pembayarans->batas_penyetoran)),
                                "nominal" => intval($pembayarans->total_bayar),
                                "nop" => $pembayarans->nopd,
                                "no_skpd" => $pembayarans->no_skpd
                            ]]
                        );
                        // $res = $this->create_va($int);
                        try{
                            $result = VirtualAccountHelper::createBilling($int);

                            if ($result['error'] == false){
                                $history = $this->_getListActiveAndHistory();
                                $response = [
                                    'status' => true,
                                    'message' => 'Virtual Account Berhasil disimpan.',
                                    'active' => $history['active'],
                                    'history' => $history['history'],
                                ];
                                session()->flash('success', 'Virtual Account Berhasil disimpan.');
                                return redirect('/wp/virtual-account');
                            } else {
                                // $response['message']  = $result["response"];
                                $response['message']  = 'No VA tidak bisa digunakan, silakan cek apakah anda pernah membuat VA sebelumnya atau data skpd/stpd tidak ditemukan';
                                Log::error('Gagal Simpan Virtual Account', $result);
                                return redirect()->back()->withInput(['tab' => 'kode_bayar'])->withErrors(["not_found_skpd" => $response['message']]);
                            }
                        }catch(Throwable $ex){
                            Log::error($ex);
                        }
                    } else {
                        return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "generate nomor virtual account gagal"]);
                    }
                } else {
                    $this->generateKodeBayarReklame($nopd, $skpd, $carabayar, $pembayarans->jenis_surat);
                }
            } else if ($request->pajak == 'bphtb') {
                // return json_encode('generate bphtb');

                $pembayarans = BillBPHTB::where('no_ketetapan', $request->stpd)
                    ->where('status_bayar', 'BELUM LUNAS')
                    ->first();
                if (!($pembayarans)) {
                    return redirect()->back()->withInput(['tab' => 'kode_bayar'])->withErrors(["not_found_skpd" => "nomor skpd bphtb sudah dibayar / tidak ditemukan"]);
                }
                $nopd = $pembayarans->nopd;
                if($carabayar == 84) {
                    if(!empty($pembayarans)) {
                        $int = array(
                            "nama_bank" => 'DKI',
                            "tanggal_request" => date("Y-m-d"),
                            "user_id" => $this->_getUserId(),
                            "total_amount" => intval($pembayarans->total_ketetapan),
                            "data_billing" => [[
                                "kode_payment" => "3000",
                                "kode_billing" => $pembayarans->no_ketetapan,
                                "kd_jenis_pajak" => "11",
                                "nama_jenis_pajak" => "PAJAK BPHTB",
                                "tanggal_jatuh_tempo" => date('Y-m-d', strtotime($pembayarans->tanggal_jatuh_tempo)),
                                "nominal" => intval($pembayarans->total_ketetapan),
                                "nop" => $pembayarans->nopd,
                                "no_skpd" => $pembayarans->no_ketetapan
                            ]]
                        );
                        // $res = $this->create_va($int);
                        try{
                            $result = VirtualAccountHelper::createBilling($int);

                            if ($result['error'] == false){
                                $history = $this->_getListActiveAndHistory();
                                $response = [
                                    'status' => true,
                                    'message' => 'Virtual Account Berhasil disimpan.',
                                    'active' => $history['active'],
                                    'history' => $history['history'],
                                ];
                                session()->flash('success', 'Virtual Account Berhasil disimpan.');
                                return redirect('/wp/virtual-account');
                            } else {
                                // $response['message']  = $result["response"];
                                $response['message']  = 'No VA tidak bisa digunakan, silakan cek apakah anda pernah membuat VA sebelumnya atau data skpd/stpd tidak ditemukan';
                                Log::error('Gagal Simpan Virtual Account', $result);
                                return redirect()->back()->withInput(['tab' => 'kode_bayar'])->withErrors(["not_found_skpd" => $response['message']]);
                            }
                        }catch(Throwable $ex){
                            Log::error($ex);
                        }
                    } else {
                        return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "generate nomor virtual account gagal"]);
                    }
                } else {
                    $this->generateKodeBayarBPHTB($nopd, $skpd, $carabayar, $pembayarans->jenis_surat);
                }
            } else {
                $pembayarans = BillSp2D::where('i_skpd', $request->stpd)
                    ->join('vw_ref_sp2d', function ($join) {
                        $join->on('vw_bill_sp2d.kodeobjek', '=', 'vw_ref_sp2d.nop');
                    })
                    ->where('status', 'BLM LUNAS')
                    ->first();
                    if($request->pajak == 'restoran'){
                        $kodejenispajakref = '06';
                        $request->pajak = 'PBJT JASA MAKANAN/MINUMAN';
                    } elseif($request->pajak == 'hotel'){
                        $kodejenispajakref = '05';
                        $request->pajak = 'PBJT JASA PERHOTELAN';
                    } elseif($request->pajak == 'hiburan'){
                        $kodejenispajakref = '07';
                        $request->pajak = 'PBJT JASA KESENIAN DAN HIBURAN';
                    } elseif($request->pajak == 'parkir'){
                        $request->pajak = 'PBJT JASA PARKIR';
                        $kodejenispajakref = '10';
                    }
                if (!($pembayarans)) {
                    return redirect()->back()->withInput(['tab' => 'kode_bayar'])->withErrors(["not_found_skpd" => "nomor skpd sudah dibayar / tidak ditemukan"]);
                } else if ($pembayarans->kdjenispajak != $kodejenispajakref) {
                    return redirect()->back()->withInput(['tab' => 'kode_bayar'])->withErrors(["not_found_skpd" => 'Objek pajak (' . $pembayarans->jenis_pajak .  ') tidak sesuai dengan jenis pajak (' . $request->pajak . ')']);
                }
                // else if (strpos(strtolower($pembayarans->jenis_pajak), strtolower($request->pajak)) === false) {
                //     return redirect()->back()->withInput(['tab' => 'kode_bayar'])->withErrors(["not_found_skpd" => 'Objek pajak (' . $pembayarans->jenis_pajak .  ') tidak sesuai dengan jenis pajak (' . $request->pajak . ')']);
                // }

                $nopd = $pembayarans->kodeobjek;
                $slug = $request->pajak;
                if ($slug == 'PBJT JASA PERHOTELAN') {
                    $kodejenispajaksp2d = '04';
                    $kodejenispajakref = '05';
                } else if ($slug == 'PBJT JASA MAKANAN/MINUMAN') {
                    $kodejenispajaksp2d = '05';
                    $kodejenispajakref = '06';
                } else if ($slug == 'PBJT JASA KESENIAN DAN HIBURAN') {
                    $kodejenispajaksp2d = '06';
                    $kodejenispajakref = '07';
                } else if ($slug == 'PBJT JASA PARKIR') {
                    $kodejenispajaksp2d = '11';
                    $kodejenispajakref = '10';
                }
                if($carabayar == 84) {
                    if(!empty($pembayarans)) {
                        $penjumlahan = $pembayarans->pokok + $pembayarans->kenaikan + $pembayarans->denda + $pembayarans->bunga;
                        $int = array(
                            "nama_bank" => 'DKI',
                            "tanggal_request" => date("Y-m-d"),
                            "user_id" => $this->_getUserId(),
                            "total_amount" => intval($penjumlahan),
                            "data_billing" => [[
                                "kode_payment" => "3000",
                                "kode_billing" => $pembayarans->kode,
                                "kd_jenis_pajak" => $kodejenispajakref,
                                "nama_jenis_pajak" => $pembayarans->jenis_pajak,
                                "tanggal_jatuh_tempo" => date('Y-m-d', strtotime($pembayarans->d_jatuh_tempo)),
                                "nominal" => $penjumlahan,
                                "nop" => str_replace(".", "", $pembayarans->nop),
                                "no_skpd" => $pembayarans->i_skpd
                            ]]
                        );
                        // $res = $this->create_va($int);
                        try{
                            $result = VirtualAccountHelper::createBilling($int);

                            if ($result['error'] == false){
                                $history = $this->_getListActiveAndHistory();
                                $response = [
                                    'status' => true,
                                    'message' => 'Virtual Account Berhasil disimpan.',
                                    'active' => $history['active'],
                                    'history' => $history['history'],
                                ];
                                session()->flash('success', 'Virtual Account Berhasil disimpan.');
                                return redirect('/wp/virtual-account');
                            } else {
                                // $response['message']  = $result["response"];
                                $response['message']  = 'No VA tidak bisa digunakan, silakan cek apakah anda pernah membuat VA sebelumnya atau data skpd/stpd tidak ditemukan';
                                Log::error('Gagal Simpan Virtual Account', $result);
                                return redirect()->back()->withInput(['tab' => 'kode_bayar'])->withErrors(["not_found_skpd" => $response['message']]);
                            }
                        }catch(Throwable $ex){
                            Log::error($ex);
                        }
                    } else {
                        return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "generate nomor virtual account gagal"]);
                    }
                } else {
                    $res = $this->generateKodeBayarSP2D($nopd, $skpd, $carabayar, $kodejenispajakref);
                }
                if ($res == 'gagal') {
                    // return view('invoice.requestInvoice')->withErrors(["not_found_skpd"=>"data skpd pada jenis pajak tersebut tidak ditemukan"]);
                    return redirect()->back()->withInput(['tab' => 'kode_bayar'])->withErrors(["nop tidak ditemukan" => "nop tidak sesuai/ditemukan"]);
                }
            }
        } else {
            // echo "cetak setma";
            $nop = $request->nop;
            $url = $request->pajak;
            $slug = $url;
            // return json_encode($slug);
            if ($slug == 'hotel') {
                $kodejenispajaksp2d = '04';
                $kodejenispajakref = '05';
            } else if ($slug == 'restoran') {
                $kodejenispajaksp2d = '05';
                $kodejenispajakref = '06';
            } else if ($slug == 'hiburan') {
                $kodejenispajaksp2d = '06';
                $kodejenispajakref = '07';
            } else if ($slug == 'parkir') {
                $kodejenispajaksp2d = '11';
                $kodejenispajakref = '10';
            } else if ($slug == 'ppj') {
                $kodejenispajaksp2d = '08';
                $kodejenispajakref = '09';
            } else if ($slug == 'pbbkb') {
                $kodejenispajaksp2d = '03';
                $kodejenispajakref = '03';
            }
            if ($url == 'pbbkb') {

                $jenispajak = self::KODEJENISPAJAKSP2D;
                $object = ref_sp2d_nop($nop);
                // return json_encode($object);
                if ($object == 'not') {
                    return redirect()->back()->withInput(['tab' => 'kode_bayar'])->withErrors(["nop tidak ditemukan" => "nop tidak ditemukan"]);
                }
                if (strtoupper($object->jenis_pajak) != 'PAJAK BAHAN BAKAR KENDARAAN BERMOTOR') {
                    return redirect()->back()->withInput(['tab' => 'kode_bayar'])->withErrors(["nop tidak sesuai" => "nop tidak sesuai dengan jenis pajak"]);
                }
                $duedate = false;
                if (date('d') > 15) {
                    $workDay = checkHolidayDate(date('15mY'));
                    if (date('Y-m-d') > $workDay) {
                        $duedate = true;
                    }
                }
                $jenissetoran = jenisSetoran($jenispajak);

                return view('invoice/pbbkb_input_setoran_masa', compact('object', 'duedate', 'jenissetoran'));
            } else {
                $object = ref_sp2d_nop($nop);
                if ($object == 'not') {
                    return redirect()->back()->withInput(['tab' => 'kode_bayar'])->withErrors(["nop tidak ditemukan" => "nop tidak ditemukan"]);
                }
                $ambil = explode(' ', $object->jenis_pajak);
                $pajak = strtoupper(trim($ambil[2]));
                // return json_encode($pajak);
                // if($pajak == 'PERHOTELAN'){
                //     $pajak = 'hotel';
                // } elseif ($pajak == 'MAKANAN/MINUMAN') {
                //     $pajak = 'restoran';
                // } elseif ($pajak == 'HIBURAN') {
                //     $pajak = 'hiburan';
                // } elseif ($pajak == 'PARKIR') {
                //     $pajak = 'parkir';
                // }
                if ($object->jenis_pajak == 'Pajak Bahan Bakar Kendaraan Bermotor' || $object == 'not' || $object->kdjenispajak  != $kodejenispajakref) {
                    return redirect()->back()->withInput(['tab' => 'kode_bayar'])->withErrors(["nop tidak sesuai" => "nop tidak sesuai dengan jenis pajak"]);
                }
                $duedate = false;
                if (date('d') > 15) {
                    $workDay = checkHolidayDate(date('15mY'));
                    if (date('Y-m-d') > $workDay) {
                        $duedate = true;
                    }
                }
                $jenissetoran = jenisSetoran($kodejenispajakref);
                return view('invoice.page_input_setoran_masa', compact('object', 'url', 'duedate', 'jenissetoran'));
            }
        }
    }

    #=========================SKPD===================================#

    public function generateKodeBayarSP2D($nopd, $nomor_skpd, $carabayars, $kodejenispajakref)
    {
        $userid = Auth::User()->userid;

        $dataWp = DB::select("SELECT A.*, (SELECT B.UNITKERJA from TBL_REF_KANTOR B where B.KODEUNIT_SP2D=A.KODEUNIT) UNITKERJA from VW_REF_SP2D A WHERE NOP='$nopd'")[0];
        if (!$dataWp) {
            return 'gagal';
        }

        // $detailPembayaran = DB::select("SELECT
        // NULL NPWP, a.NAMA_WP NAMA, a.ALAMAT_OP ALAMAT, '".$nomor_skpd."' NOSKPD, b.KD_REKENING, b.KD_SANKSI, b.KD_BUNGA, b.KD_DENDA
        // FROM VW_BILL_SP2D a LEFT JOIN VW_REF_KODE_JENIS b
        // ON a.KDJENIS = b.KD_PAJAK
        // WHERE a.VAKREG = '".$dataWp->vakreg."'")[0];

        $detailPembayaran = DB::select("SELECT * FROM (
            SELECT * FROM VW_REF_SP2D a, VW_BILL_SP2D b WHERE
            STATUS = 'BLM LUNAS' AND
            a.NOP = b.KODEOBJEK
            AND i_skpd = '$nomor_skpd'
            )a, VW_REF_KODE_JENIS b WHERE a.KDKLASIFIKASI = b.KD_PAJAK")[0];

        $vw_bill = DB::select("SELECT * FROM VW_BILL_SP2D WHERE i_skpd='$nomor_skpd'")[0];

        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();

        $sequenceNextId = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
        $kodebayar = kodebayar($kodejenispajakref);

        $mbayarpajak = new MBayarPajak;
        $mbayarpajak->bayarpajakid = $sequenceNextId->nextid;
        $mbayarpajak->kodebayar = $kodebayar;
        $mbayarpajak->kode = $nomor_skpd;
        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
        $mbayarpajak->userid = $userid;
        $mbayarpajak->carabayarid = $carabayars;
        if($carabayars == 83 || $carabayars == 84) {
            $mbayarpajak->status = 3;
        } else {
            $mbayarpajak->status = 0;
        }
        $mbayarpajak->sspd_input = 'KDBU';

        if ($mbayarpajak->save()) {
            $dual_d = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
            $dbayarpajak = new DBayarPajak;
            $dbayarpajak->bayarpajakdetilid = $dual_d->nextid;
            $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
            $dbayarpajak->pajakuserid = $userid;
            $jml = $vw_bill->pokok + $vw_bill->bunga + $vw_bill->denda + $vw_bill->kenaikan;
            $tahun_skpd = substr($vw_bill->periode, 1, 4);
            $bulan_skpd = substr($vw_bill->periode, 5, 2);
            $dbayarpajak->nilai = $jml;
            $dbayarpajak->thnpajak = $tahun_skpd;
            $dbayarpajak->masapajak = (int)$bulan_skpd;
            $dbayarpajak->tanggal = date('Ymd');
            $dbayarpajak->pokok = $vw_bill->pokok;
            $dbayarpajak->bunga = $vw_bill->bunga;
            $dbayarpajak->denda = $vw_bill->denda;
            $dbayarpajak->sanksi = $vw_bill->kenaikan;
            $dbayarpajak->nopd = $nopd;
            $dbayarpajak->npwpd = 0;
            $dbayarpajak->no_skpd = $nomor_skpd;
            $dbayarpajak->kd_rekening = $detailPembayaran->kd_rekening;
            $dbayarpajak->kd_bunga = $detailPembayaran->kd_bunga;
            $dbayarpajak->kd_denda = $detailPembayaran->kd_denda;
            $dbayarpajak->kd_sanksi = $detailPembayaran->kd_sanksi;
            $dbayarpajak->nama_objek = $detailPembayaran->nama_op;
            $dbayarpajak->alamat_objek = $detailPembayaran->alamat_op;
            if ($dbayarpajak->save()) {
                if($mbayarpajak->carabayarid == 83 || $mbayarpajak->carabayarid == 84) {
                    $thn_pajak = substr($detailPembayaran->periode, 1, 4);
                    $penjumlahan = $detailPembayaran->pokok + $detailPembayaran->kenaikan + $detailPembayaran->denda + $detailPembayaran->bunga;

                    $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$detailPembayaran->kode;$thn_pajak' ORDER BY CREATED_DT DESC");
                    $dataWp= Auth::user();
                    $adminFee = config('bprd.bayar.qris.adminfee');
                    $limitQris = config('bprd.bayar.qris.limit');
                    $qrisResponse = null;

                    // DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_SPOPD_DEV.BAPENDA.JAKARTA.GO.ID
                    // (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, npwpd, nopd, no_skpd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    // [$mbayarpajak->kodebayar, substr($detailPembayaran->nama_op, 0, 30), date('Y-m-d', strtotime($detailPembayaran->d_jatuh_tempo)), intval($dbayarpajak->nilai), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($detailPembayaran->alamat_op, 0, 45), $dbayarpajak->pokok, $dbayarpajak->bunga, $dbayarpajak->denda, str_replace(".", "", $detailPembayaran->npwp), str_replace(".", "", $detailPembayaran->nop), $nomor_skpd, $dbayarpajak->thnpajak, $dbayarpajak->masapajak]);

                    DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                    (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak)
                    VALUES (?, ?, TO_DATE(?, \'YYYY-MM-DD\'), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        $mbayarpajak->kodebayar,
                        substr($detailPembayaran->nama_op, 0, 30),
                        date('Y-m-d', strtotime($detailPembayaran->d_jatuh_tempo)),
                        intval($dbayarpajak->nilai),
                        $dbayarpajak->kd_rekening,
                        $dbayarpajak->kd_sanksi,
                        $dbayarpajak->kd_bunga,
                        $dbayarpajak->kd_denda,
                        substr($detailPembayaran->alamat_op, 0, 45),
                        $dbayarpajak->pokok,
                        $dbayarpajak->bunga,
                        $dbayarpajak->denda,
                        $dbayarpajak->sanksi,
                        str_replace(".", "", $detailPembayaran->npwp),
                        str_replace(".", "", $detailPembayaran->nop),
                        $dbayarpajak->no_skpd,
                        $thn_pajak,
                        $dbayarpajak->masapajak
                    ]
                );

                    // Set jam jatuh tempo ke 23:59
                    $detailPembayaran->d_jatuh_tempo = (new DateTime($detailPembayaran->d_jatuh_tempo))->setTime('23', '59', '59');

                    $detailPembayaran->isJatuhTempo = $detailPembayaran->d_jatuh_tempo < new DateTime();
                    $qrExpiry =  custom_date_diff(new DateTime(), $detailPembayaran->d_jatuh_tempo, 'minutes');
                    if($detailPembayaran->isJatuhTempo == false && ($penjumlahan+$adminFee) <= $limitQris) {
                    // if(($penjumlahan+$adminFee) <= $limitQris) {
                        $status_qris = 'skpd';
                        if(count($qrisData) > 0) {
                            $qrisResponse = json_decode($qrisData[0]->qris_result, true);

                            // Retry to get newer QR when bit 39 response != sukses
                            if(array_key_exists("39", $qrisResponse) && $qrisResponse["39"] != "00") {
                                $qrisResponse = getQris_skpd('913304', '100085', $detailPembayaran->kode, $qrExpiry, $dataWp->userid, $dbayarpajak->thnpajak, $mbayarpajak->kodebayar, $status_qris);
                            }
                        } else if(count($qrisData) < 1) {
                            $qrisResponse = getQris_skpd('913304', '100085', $detailPembayaran->kode, $qrExpiry, $dataWp->userid, $dbayarpajak->thnpajak, $mbayarpajak->kodebayar, $status_qris);
                            if(array_key_exists("status", $qrisResponse) && $qrisResponse["status"] == "error") return $qrisResponse;
                        }
                        if (isset($qrisResponse) && is_array($qrisResponse) && array_key_exists("39", $qrisResponse)) {
                            if($qrisResponse["39"] == "00") {
                                 // print_r($dataWp);
                                $pdf = PDF::loadView('wp.hotel.invoice', compact('dataWp', 'dbayarpajak', 'mbayarpajak', 'qrisResponse'));
                                // return redirect('wp/pat')
                                return $pdf->stream('invoice_pajak.pdf', ['Attachment' => 0]);
                            } else {
                                Log::info('Gagal Generate QRIS');
                                Log::info($qrisResponse["39"]);
                                $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                                $mbayarpajak->kodebayar);
                                if($hapus){
                                    session()->flash('error', 'Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran.');
                                } else {
                                    session()->flash('error', 'Kode Bayar Qris gagal dibuat');
                                }
                            }
                        }

                    } else {
                        $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                        $mbayarpajak->kodebayar);
                        if($hapus){
                            session()->flash('error', 'Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran');
                        } else {
                            session()->flash('error', 'Kode Bayar Qris gagal dibuat');
                        }
                        session()->flash('error', 'Tagihan sudah jatuh tempo, sudah dibayar atau tagihan lebih dari Rp. 10.000.000,-');
                    }
                } else {
                    $qrisResponse = null;
                }
                if($mbayarpajak->carabayarid != 83){
                    // print_r($dataWp);
                    $pdf = PDF::loadView('wp.hotel.invoice', compact('dataWp', 'dbayarpajak', 'mbayarpajak', 'qrisResponse'));
                    // return redirect('wp/pat')
                    return $pdf->stream('invoice_pajak.pdf', ['Attachment' => 0]);
                }
            } else {
                session()->flash('error', 'Pembayaran HOTEL gagal.');
            }
        }
    }

    public function generateKodeBayarPAT($nopd, $nomor_skpd, $carabayars)
    {
        $userid = Auth::User()->userid;
        $dataWp = DB::select("SELECT A.*, (SELECT B.UNITKERJA from TBL_REF_KANTOR B where B.KODEUNIT_PAT=A.UNIT_ID ) UNITKERJA from VW_REF_PAT A WHERE NOPD='$nopd'")[0];

        $detailPembayaran = DB::select("SELECT
        NULL NPWP, a.NAMA_WP NAMA, a.ALAMAT_OP ALAMAT, '" . $nomor_skpd . "' NOSKPD, b.KD_REKENING, b.KD_SANKSI, b.KD_BUNGA, b.KD_DENDA
        FROM VW_REF_PAT a LEFT JOIN VW_REF_KODE_JENIS b
        ON a.KDJENIS = b.KD_PAJAK
        WHERE a.VAKREG = '" . $dataWp->vakreg . "'")[0];
        $vw_bill = DB::select("SELECT VW_BILL_PAT.*, nilai_ketetapan AS jumlah_bayar, tahun_skpd, bulan_skpd FROM VW_BILL_PAT WHERE NOMOR_SKPD='$nomor_skpd'")[0];
        // $vw_bill = DB::select("SELECT nilai_ketetapan as jumlah_bayar,tahun_skpd,bulan_skpd FROM VW_BILL_PAT WHERE NOMOR_SKPD='$nomor_skpd'")[0];
        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
        $sequenceNextId = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
        $kodebayar = kodebayar("4");

        $mbayarpajak = new MBayarPajak;
        $mbayarpajak->bayarpajakid = $sequenceNextId->nextid;
        $mbayarpajak->kodebayar = $kodebayar;
        $mbayarpajak->kode = $nomor_skpd;
        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
        $mbayarpajak->userid = $userid;
        $mbayarpajak->carabayarid = $carabayars;
        if ($carabayars == 83 || $carabayars == 84){
            $mbayarpajak->status = 3;
        } else {
            $mbayarpajak->status = 0;
        }
        $mbayarpajak->sspd_input = 'KDBU';
        if ($mbayarpajak->save()) {
            $dual_d = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
            $dbayarpajak = new DBayarPajak;
            $dbayarpajak->bayarpajakdetilid = $dual_d->nextid;
            $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
            $dbayarpajak->pajakuserid = $userid;
            $dbayarpajak->nilai = $vw_bill->jumlah_bayar;
            $dbayarpajak->thnpajak = $vw_bill->tahun_skpd;
            $dbayarpajak->masapajak = (int) $vw_bill->bulan_skpd;
            $dbayarpajak->tanggal = date('Ymd');
            $dbayarpajak->pokok = $vw_bill->jumlah_bayar;
            $dbayarpajak->bunga = 0;
            $dbayarpajak->denda = 0;
            $dbayarpajak->sanksi = 0;
            $dbayarpajak->nopd = $nopd;
            $dbayarpajak->npwpd = 0;
            $dbayarpajak->no_skpd = $nomor_skpd;
            $dbayarpajak->kd_rekening = $detailPembayaran->kd_rekening;
            $dbayarpajak->kd_bunga = $detailPembayaran->kd_bunga;
            $dbayarpajak->kd_denda = $detailPembayaran->kd_denda;
            $dbayarpajak->kd_sanksi = $detailPembayaran->kd_sanksi;
            $dbayarpajak->nama_objek = $detailPembayaran->nama;
            $dbayarpajak->alamat_objek = $detailPembayaran->alamat;
            if ($dbayarpajak->save()) {
                $qrisResponse = null;
                $status_qris = null;
                if($mbayarpajak->carabayarid == 83) {
                    $thn_pajak = $vw_bill->tahun_skpd;
                    $penjumlahan = $vw_bill->jumlah_bayar;

                    $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$mbayarpajak->kodebayar;$thn_pajak' ORDER BY CREATED_DT DESC");
                    $dataWp= Auth::user();
                    $adminFee = config('bprd.bayar.qris.adminfee');
                    $limitQris = config('bprd.bayar.qris.limit');
                    $qrisResponse;
                    // DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_SPOPD_DEV.BAPENDA.JAKARTA.GO.ID
                    // (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, npwpd, nopd, no_skpd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    // [$mbayarpajak->kodebayar, substr($detailPembayaran->nama, 0, 30), date('Y-m-d', strtotime($vw_bill->tgl_jth_tempo_bayar)), intval($dbayarpajak->nilai), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($detailPembayaran->alamat, 0, 45), $dbayarpajak->pokok, $dbayarpajak->bunga, $dbayarpajak->denda, str_replace(".", "", $vw_bill->npwpd), str_replace(".", "", $vw_bill->nopd), $nomor_skpd, $dbayarpajak->thnpajak, $dbayarpajak->masapajak]);

                    DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                    (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        $mbayarpajak->kodebayar,
                        substr($detailPembayaran->nama, 0, 30),
                        date('Y-m-d', strtotime($vw_bill->tgl_jth_tempo_bayar)),
                        intval($dbayarpajak->nilai),
                        $dbayarpajak->kd_rekening,
                        $dbayarpajak->kd_sanksi,
                        $dbayarpajak->kd_bunga,
                        $dbayarpajak->kd_denda,
                        substr($detailPembayaran->alamat, 0, 45),
                        $dbayarpajak->pokok,
                        $dbayarpajak->bunga,
                        $dbayarpajak->denda,
                        $dbayarpajak->sanksi,
                        str_replace(".", "", $vw_bill->npwpd),
                        str_replace(".", "", $vw_bill->nopd),
                        $nomor_skpd,
                        $dbayarpajak->thnpajak,
                        $dbayarpajak->masapajak
                    ]
        );


                    // Set jam jatuh tempo ke 23:59
                    $vw_bill->tgl_jth_tempo_bayar = (new DateTime($vw_bill->tgl_jth_tempo_bayar))->setTime('23', '59', '59');

                    $vw_bill->isJatuhTempo = $vw_bill->tgl_jth_tempo_bayar < new DateTime();
                    $qrExpiry =  custom_date_diff(new DateTime(), $vw_bill->tgl_jth_tempo_bayar, 'minutes');

                    if($vw_bill->isJatuhTempo == false && ($penjumlahan+$adminFee) <= $limitQris) {
                        $status_qris = 'skpd';
                        if(count($qrisData) > 0) {
                            $qrisResponse = json_decode($qrisData[0]->qris_result, true);

                            // Retry to get newer QR when bit 39 response != sukses
                            if(array_key_exists("39", $qrisResponse) && $qrisResponse["39"] != "00") {
                                $qrisResponse = getQris_skpd('913304', '100085', $vw_bill->nomor_skpd, $qrExpiry, $dataWp->userid, $dbayarpajak->thnpajak, $mbayarpajak->kodebayar, $status_qris);
                            }
                        } else if(count($qrisData) < 1) {
                            $qrisResponse = getQris_skpd('913304', '100085', $vw_bill->nomor_skpd, $qrExpiry, $dataWp->userid, $dbayarpajak->thnpajak, $mbayarpajak->kodebayar, $status_qris);
                            if(array_key_exists("status", $qrisResponse) && $qrisResponse["status"] == "error") return $qrisResponse;
                        }
                        if (isset($qrisResponse) && is_array($qrisResponse) && array_key_exists("39", $qrisResponse)) {
                            if($qrisResponse["39"] == "00") {
                                $pdf = PDF::loadView('wp.pat.invoice', compact('dataWp', 'dbayarpajak', 'mbayarpajak','qrisResponse'));
                                // return redirect('wp/pat')
                                return $pdf->stream('invoice_preview.pdf', ['Attachment' => 0]);
                            } else {
                                Log::info('Gagal Generate QRIS');
                                Log::info($qrisResponse["39"]);
                                $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                                $mbayarpajak->kodebayar);
                                if($hapus){
                                    session()->flash('error', 'Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran');
                                } else {
                                    session()->flash('error', 'Kode  Qris gagal dibuat');
                                }
                            }
                        }
                    } else {
                        $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                        $mbayarpajak->kodebayar);
                        if($hapus){
                            session()->flash('error', 'Tagihan sudah jatuh tempo, sudah dibayar atau tagihan lebih dari Rp. 10.000.000,-');
                        } else {
                            session()->flash('error', 'Kode Bayar Qris gagal dibuat');
                        }
                    }
                }
                if($mbayarpajak->carabayarid != 83) {
                    $pdf = PDF::loadView('wp.pat.invoice', compact('dataWp', 'dbayarpajak', 'mbayarpajak','qrisResponse'));
                    // return redirect('wp/pat')
                    return $pdf->stream('invoice_preview.pdf', ['Attachment' => 0]);
                }
            } else {
                session()->flash('error', 'Pembayaran HOTEL gagal.');
            }
        }
    }

    public function deleteKodeBayar($mbayarpajakid, $kodebayar) {
        try {
            DB::beginTransaction();

            $mbayarpajak = MBayarPajak::where('bayarpajakid', $mbayarpajakid)->delete();
            $dbayarpajak = DBayarPajak::where('bayarpajakid', $mbayarpajakid)->delete();
            $kodebayar = DB::delete("DELETE FROM SPOPD.KODE_BAYAR@DBLINK_POS WHERE KODE_BAYAR='$kodebayar'");

            DB::commit();

            return "Rekaman berhasil dihapus";
        } catch (\Exception $e) {
            DB::rollback();
            return "Error: " . $e->getMessage();
        }
    }

    public function generateKodeBayarReklame($nopd, $no_skpd, $carabayars, $jenis_surat)
    {
        $user = auth()->user();

        if ($jenis_surat == "STPD") {
            // $vw_bill = BillReklame::where('no_skpd', $no_skpd)
            //     ->where('status_bayar', 'BELUM DIBAYAR')
            //     ->where('jenis_surat', "STPD")
            //     ->first();
            // +"total_bayar": "16658"
            // +"tambahan_denda": "16017"
            // +"total_pajak": "0"
            // +"bunga_tlb": "641"
            $vw_bill = DB::select("SELECT (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)+total_bayar) total_bayar, tambahan_denda, total_pajak, (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)) bunga_tlb, no_skpd_penetapan, pasang_akhir, npwpd, kd_rekening, kd_bunga, kd_denda, kd_sanksi, pemilik, alamat_pemilik, batas_penyetoran, alamat_pasang, nopd FROM VW_BILL_REKLAME_NEW WHERE NO_SKPD='$no_skpd'")[0];

            // $detailPembayaran = RefReklame::with('kodejenis')->where('nomorpenetapan', $vw_bill->no_skpd_penetapan)->first();
            // $detailPembayaran = DB::table('');

            $dataWp = RefReklame::where('nomorpenetapan', $vw_bill->no_skpd_penetapan)->first();


            $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
            $kodebayar = kodebayar("8");
            $mbayarpajak = new MBayarPajak;
            $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
            $mbayarpajak->kodebayar = $kodebayar;
            $mbayarpajak->kode = $no_skpd;
            $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
            $mbayarpajak->userid = $user->userid;
            $mbayarpajak->carabayarid = $carabayars;
            if ($carabayars == 83 || $carabayars == 84){
                $mbayarpajak->status = 3;
            } else {
                $mbayarpajak->status = 0;
            }
            $mbayarpajak->sspd_input = 'KDBU';
            if ($mbayarpajak->save()) {
                $dbayarpajak = new DBayarPajak;
                $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
                $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                $dbayarpajak->pajakuserid = $user->userid;
                $dbayarpajak->nilai = $vw_bill->total_bayar;
                $dbayarpajak->thnpajak = date("Y", strtotime($vw_bill->pasang_akhir));
                $dbayarpajak->masapajak = (int) date("m", strtotime($vw_bill->pasang_akhir));
                $dbayarpajak->tanggal = date('Ymd');
                $dbayarpajak->pokok = $vw_bill->total_pajak;
                $dbayarpajak->bunga = $vw_bill->tambahan_denda;
                $dbayarpajak->denda = $vw_bill->bunga_tlb;
                $dbayarpajak->sanksi = 0;
                $dbayarpajak->nopd = $nopd;
                $dbayarpajak->npwpd = $vw_bill->npwpd;
                $dbayarpajak->no_skpd = $no_skpd;
                $dbayarpajak->kd_rekening = $vw_bill->kd_rekening;
                $dbayarpajak->kd_bunga = $vw_bill->kd_bunga;
                $dbayarpajak->kd_denda = $vw_bill->kd_denda;
                $dbayarpajak->kd_sanksi = $vw_bill->kd_sanksi;
                $dbayarpajak->nama_objek = $vw_bill->pemilik;
                $dbayarpajak->alamat_objek = $vw_bill->alamat_pemilik;
                if ($dbayarpajak->save()) {
                    if($mbayarpajak->carabayarid == 83) {
                        $qrisResponse = null;
                        $status_qris = null;
                        // $thn_pajak = substr($detailPembayaran->periode, 1, 4);
                        $thn_pajak = date("Y", strtotime($vw_bill->pasang_akhir));
                        $penjumlahan = $vw_bill->total_pajak + $vw_bill->tambahan_denda + $vw_bill->bunga_tlb;

                        $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$vw_bill->no_skpd_penetapan;$thn_pajak' ORDER BY CREATED_DT DESC");
                        $dataWp= Auth::user();
                        $adminFee = config('bprd.bayar.qris.adminfee');
                        $limitQris = config('bprd.bayar.qris.limit');
                        $qrisResponse;

                        // DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_SPOPD_DEV.BAPENDA.JAKARTA.GO.ID
                        // (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, npwpd, nopd, no_skpd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                        // [$mbayarpajak->kodebayar, substr($detailPembayaran->nama_op, 0, 30), date('Y-m-d', strtotime($detailPembayaran->d_jatuh_tempo)), intval($dbayarpajak->nilai), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($detailPembayaran->alamat_op, 0, 45), $dbayarpajak->pokok, $dbayarpajak->bunga, $dbayarpajak->denda, str_replace(".", "", $detailPembayaran->npwp), str_replace(".", "", $detailPembayaran->nop), $no_skpd, $dbayarpajak->thnpajak, $dbayarpajak->masapajak]);

                        DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                        (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                        [
                            $mbayarpajak->kodebayar,
                            substr($vw_bill->pemilik, 0, 30),
                            date('Y-m-d', strtotime($vw_bill->batas_penyetoran)),
                            intval($dbayarpajak->nilai),
                            $dbayarpajak->kd_rekening,
                            $dbayarpajak->kd_sanksi,
                            $dbayarpajak->kd_bunga,
                            $dbayarpajak->kd_denda,
                            substr($vw_bill->alamat_pemilik, 0, 45),
                            $dbayarpajak->pokok,
                            $dbayarpajak->bunga,
                            $dbayarpajak->denda,
                            $dbayarpajak->sanksi,
                            str_replace(".", "", $vw_bill->npwpd),
                            str_replace(".", "", $vw_bill->nopd),
                            $dbayarpajak->no_skpd,
                            $dbayarpajak->thnpajak,
                            $dbayarpajak->masapajak
                        ]
                    );

                        // Set jam jatuh tempo ke 23:59
                        $vw_bill->batas_penyetoran = (new DateTime($vw_bill->batas_penyetoran))->setTime('23', '59', '59');

                        $vw_bill->isJatuhTempo = $vw_bill->batas_penyetoran < new DateTime();
                        $qrExpiry =  custom_date_diff(new DateTime(), $vw_bill->batas_penyetoran, 'minutes');

                        if($vw_bill->isJatuhTempo == false && ($penjumlahan+$adminFee) <= $limitQris) {
                            $status_qris = 'skpd';
                            if(count($qrisData) > 0) {
                                $qrisResponse = json_decode($qrisData[0]->qris_result, true);

                                // Retry to get newer QR when bit 39 response != sukses
                                if(array_key_exists("39", $qrisResponse) && $qrisResponse["39"] != "00") {
                                    $qrisResponse = getQris_skpd('913304', '100085', $vw_bill->no_skpd_penetapan, $qrExpiry, $dataWp->userid, $dbayarpajak->thnpajak, $mbayarpajak->kodebayar, $status_qris);
                                }
                            } else if(count($qrisData) < 1) {
                                $qrisResponse = getQris_skpd('913304', '100085', $vw_bill->no_skpd_penetapan, $qrExpiry, $dataWp->userid, $dbayarpajak->thnpajak, $mbayarpajak->kodebayar, $status_qris);
                                if(array_key_exists("status", $qrisResponse) && $qrisResponse["status"] == "error") return $qrisResponse;
                            }
                            if(array_key_exists("39", $qrisResponse)) {
                                if($qrisResponse["39"] == "00") {
                                    $pdf = PDF::loadView('wp.reklame.invoice', compact('dataWp', 'dbayarpajak', 'mbayarpajak', 'vw_bill', 'qrisResponse'));
                                    return $pdf->stream('invoice_preview.pdf', ['Attachment' => 0]);
                                } else {
                                    Log::info('Gagal Generate QRIS');
                                    Log::info($qrisResponse["39"]);
                                    $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                                    $mbayarpajak->kodebayar);
                                    if($hapus){
                                        session()->flash('error', 'Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran');
                                    } else {
                                        session()->flash('error', 'Kode Bayar Qris gagal dibuat');
                                    }
                                }
                            }
                        } else {
                            $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                            $mbayarpajak->kodebayar);
                            if($hapus){
                                session()->flash('error', 'Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran');
                            } else {
                                session()->flash('error', 'Kode Bayar Qris gagal dibuat');
                            }
                            session()->flash('error', 'Tagihan sudah jatuh tempo, sudah dibayar atau tagihan lebih dari Rp. 10.000.000,-');
                        }
                    }
                    if($mbayarpajak->carabayarid != 83){
                        $pdf = PDF::loadView('wp.reklame.invoice', compact('dataWp', 'dbayarpajak', 'mbayarpajak', 'vw_bill', 'qrisResponse'));
                        return $pdf->stream('invoice_preview.pdf', ['Attachment' => 0]);
                    }
                } else {
                    session()->flash('error', 'Generate Kode Bayar Reklame gagal.');
                }
            }

            return;
        }
        //--perbaikan denda tlb yang selisih---- 18 Mar 2020
        // $vw_bill = DB::select("SELECT
        // (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)+total_bayar) total_bayar, tambahan_denda, total_pajak FROM VW_BILL_REKLAME WHERE NO_SKPD='$no_skpd'")[0];
        // $detailPembayaran = RefReklame::with('kodejenis')->where('nomorpenetapan', $no_skpd)->first();

        $dataWp = RefReklame::where('nomorpenetapan', $no_skpd)->first();
        // $vw_bill = DB::select("SELECT (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)+total_bayar) total_bayar, tambahan_denda, total_pajak, (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)) bunga_tlb FROM VW_BILL_REKLAME WHERE NO_SKPD='$no_skpd'")[0];
        $vw_bill = DB::select("SELECT (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)+total_bayar) total_bayar, tambahan_denda, total_pajak, (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)) bunga_tlb, no_skpd_penetapan, pasang_akhir, npwpd, kd_rekening, kd_bunga, kd_denda, kd_sanksi, pemilik, alamat_pemilik, batas_penyetoran, alamat_pasang, nopd, tgl_skpd FROM VW_BILL_REKLAME_NEW WHERE NO_SKPD='$no_skpd'")[0];
        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();

        $kodebayar = kodebayar("8");

        $mbayarpajak = new MBayarPajak;
        $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
        $mbayarpajak->kodebayar = $kodebayar;
        $mbayarpajak->kode = $no_skpd;
        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
        $mbayarpajak->userid = $user->userid;
        $mbayarpajak->carabayarid = $carabayars;
        if ($carabayars == 83 || $carabayars == 84){
            $mbayarpajak->status = 3;
        } else {
            $mbayarpajak->status = 0;
        }
        $mbayarpajak->sspd_input = 'KDBU';
        if ($mbayarpajak->save()) {
            $dbayarpajak = new DBayarPajak;
            $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
            $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
            $dbayarpajak->pajakuserid = $user->userid;
            $dbayarpajak->nilai = $vw_bill->total_bayar;
            $dbayarpajak->thnpajak = date("Y", strtotime($vw_bill->tgl_skpd));
            $dbayarpajak->masapajak = (int) date("m", strtotime($vw_bill->pasang_akhir));
            $dbayarpajak->tanggal = date('Ymd');
            $dbayarpajak->pokok = $vw_bill->total_pajak;
            $dbayarpajak->bunga = $vw_bill->tambahan_denda;
            $dbayarpajak->denda = $vw_bill->bunga_tlb;
            $dbayarpajak->sanksi = 0;
            $dbayarpajak->nopd = $nopd;
            $dbayarpajak->npwpd = $vw_bill->npwpd;
            $dbayarpajak->no_skpd = $no_skpd;
            $dbayarpajak->kd_rekening = $vw_bill->kd_rekening;
            $dbayarpajak->kd_bunga = $vw_bill->kd_bunga;
            $dbayarpajak->kd_denda = $vw_bill->kd_denda;
            $dbayarpajak->kd_sanksi = $vw_bill->kd_sanksi;
            $dbayarpajak->nama_objek = $vw_bill->pemilik;
            $dbayarpajak->alamat_objek = $vw_bill->alamat_pemilik;

            if ($dbayarpajak->save()) {
                $qrisResponse = null;
                if($mbayarpajak->carabayarid == 83) {

                    $status_qris = null;
                    $thn_pajak = date("Y", strtotime($vw_bill->pasang_akhir));
                    // $penjumlahan = $detailPembayaran->pokok + $detailPembayaran->kenaikan + $detailPembayaran->denda + $detailPembayaran->bunga;
                    $penjumlahan = $vw_bill->total_pajak + $vw_bill->tambahan_denda + $vw_bill->bunga_tlb;

                    $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$vw_bill->no_skpd_penetapan;$thn_pajak' ORDER BY CREATED_DT DESC");
                    $dataWp= Auth::user();
                    $adminFee = config('bprd.bayar.qris.adminfee');
                    $limitQris = config('bprd.bayar.qris.limit');
                    $qrisResponse;

                    // DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_SPOPD_DEV.BAPENDA.JAKARTA.GO.ID
                    // (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, npwpd, nopd, no_skpd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    // [$mbayarpajak->kodebayar, substr($detailPembayaran->nama_op, 0, 30), date('Y-m-d', strtotime($detailPembayaran->d_jatuh_tempo)), intval($dbayarpajak->nilai), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($detailPembayaran->alamat_op, 0, 45), $dbayarpajak->pokok, $dbayarpajak->bunga, $dbayarpajak->denda, str_replace(".", "", $detailPembayaran->npwp), str_replace(".", "", $detailPembayaran->nop), $no_skpd, $dbayarpajak->thnpajak, $dbayarpajak->masapajak]);
                    DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                    (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        $mbayarpajak->kodebayar,
                        substr($vw_bill->pemilik, 0, 30),
                        date('Y-m-d', strtotime($vw_bill->batas_penyetoran)),
                        intval($dbayarpajak->nilai),
                        $dbayarpajak->kd_rekening,
                        $dbayarpajak->kd_sanksi,
                        $dbayarpajak->kd_bunga,
                        $dbayarpajak->kd_denda,
                        substr($vw_bill->alamat_pemilik, 0, 45),
                        $dbayarpajak->pokok,
                        $dbayarpajak->bunga,
                        $dbayarpajak->denda,
                        $dbayarpajak->sanksi,
                        str_replace(".", "", $vw_bill->npwpd),
                        str_replace(".", "", $vw_bill->nop),
                        $dbayarpajak->no_skpd,
                        $dbayarpajak->thnpajak,
                        $dbayarpajak->masapajak
                    ]
                );

                    // Set jam jatuh tempo ke 23:59
                    $vw_bill->batas_penyetoran = (new DateTime($vw_bill->batas_penyetoran))->setTime('23', '59', '59');

                    $vw_bill->isJatuhTempo = $vw_bill->batas_penyetoran < new DateTime();
                    $qrExpiry =  custom_date_diff(new DateTime(), $vw_bill->batas_penyetoran, 'minutes');
                    if($vw_bill->isJatuhTempo == false && ($penjumlahan+$adminFee) <= $limitQris) {
                        $status_qris = 'skpd';
                        if(count($qrisData) > 0) {
                            $qrisResponse = json_decode($qrisData[0]->qris_result, true);

                            // Retry to get newer QR when bit 39 response != sukses
                            if(array_key_exists("39", $qrisResponse) && $qrisResponse["39"] != "00") {
                                $qrisResponse = getQris_skpd('913304', '100085', $vw_bill->no_skpd_penetapan, $qrExpiry, $dataWp->userid, $dbayarpajak->thnpajak, $mbayarpajak->kodebayar, $status_qris);
                            }
                        } else if(count($qrisData) < 1) {
                            $qrisResponse = getQris_skpd('913304', '100085', $vw_bill->no_skpd_penetapan, $qrExpiry, $dataWp->userid, $dbayarpajak->thnpajak, $mbayarpajak->kodebayar, $status_qris);
                            if(array_key_exists("status", $qrisResponse) && $qrisResponse["status"] == "error") return $qrisResponse;
                        }
                        if(array_key_exists("39", $qrisResponse)) {
                            if($qrisResponse["39"] == "00") {
                                $pdf = PDF::loadView('wp.reklame.invoice', compact('dataWp', 'dbayarpajak', 'mbayarpajak', 'vw_bill', 'qrisResponse'));
                                return $pdf->stream('invoice_preview.pdf', ['Attachment' => 0]);
                            } else {
                                Log::info('Gagal Generate QRIS');
                                Log::info($qrisResponse["39"]);
                                $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                                $mbayarpajak->kodebayar);
                                if($hapus){
                                    session()->flash('error', 'Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran');
                                } else {
                                    session()->flash('error', 'Kode Bayar Qris gagal dibuat');
                                }
                            }
                        }
                    } else {
                        $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                        $mbayarpajak->kodebayar);
                        if($hapus){
                            session()->flash('error', 'Tagihan sudah jatuh tempo, sudah dibayar atau tagihan lebih dari Rp. 10.000.000,-');
                        } else {
                            session()->flash('error', 'Kode Bayar Qris gagal dibuat');
                        }
                    }
                }
                $pdf = PDF::loadView('wp.reklame.invoice', compact('dataWp', 'dbayarpajak', 'mbayarpajak', 'vw_bill', 'qrisResponse'));
                return $pdf->stream('invoice_preview.pdf', ['Attachment' => 0]);
            } else {
                session()->flash('error', 'Generate Kode Bayar Reklame gagal.');
            }
        }
    }

    public function generateKodeBayarBPHTB($nopd, $no_skpd, $carabayars, $jenis_surat)
    {
        $userid = Auth::User()->userid;

        $vw_kode_jenis = DB::table('VW_REF_KODE_JENIS')->where([
            ['KD_PAJAK', '=', '1101']
        ])->first();

        $vw_bill = BillBPHTB::where('no_ketetapan', $no_skpd)->first();
        if (!$vw_bill) {
            return 'gagal';
        }
        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();

        $sequenceNextId = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
        $kodebayar = kodebayar('11');

        $mbayarpajak = new MBayarPajak;
        $mbayarpajak->bayarpajakid = $sequenceNextId->nextid;
        $mbayarpajak->kodebayar = $kodebayar;
        $mbayarpajak->kode = $no_skpd;
        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
        $mbayarpajak->userid = $userid;
        $mbayarpajak->carabayarid = $carabayars;
        if ($carabayars == 83 || $carabayars == 84){
            $mbayarpajak->status = 3;
        } else {
            $mbayarpajak->status = 0;
        }
        $mbayarpajak->sspd_input = 'KDBU';

        if ($mbayarpajak->save()) {
            $dual_d = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
            $dbayarpajak = new DBayarPajak;
            $dbayarpajak->bayarpajakdetilid = $dual_d->nextid;
            $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
            $dbayarpajak->pajakuserid = $userid;
            $jml = $vw_bill->total_ketetapan;
            $tahun_skpd = $vw_bill->tahun_pajak;
            $bulan_skpd = null;
            $dbayarpajak->nilai = $jml;
            $dbayarpajak->thnpajak = $tahun_skpd;
            $dbayarpajak->masapajak = (int)$bulan_skpd;
            $dbayarpajak->tanggal = date('Ymd');
            $dbayarpajak->pokok = $vw_bill->total_pokok;
            $dbayarpajak->bunga = $vw_bill->total_bunga;
            $dbayarpajak->denda = $vw_bill->total_denda;
            $dbayarpajak->sanksi = $vw_bill->total_kenaikan;
            $dbayarpajak->nopd = $nopd;
            $dbayarpajak->npwpd = 0;
            $dbayarpajak->no_skpd = $no_skpd;
            $dbayarpajak->kd_rekening = $vw_kode_jenis->kd_rekening;
            $dbayarpajak->kd_bunga = $vw_kode_jenis->kd_bunga;
            $dbayarpajak->kd_denda = $vw_kode_jenis->kd_denda;
            $dbayarpajak->kd_sanksi = $vw_kode_jenis->kd_sanksi;
            $dbayarpajak->nama_objek = $vw_bill->nama_wp;
            $dbayarpajak->alamat_objek = $vw_bill->alamat_op;
            if ($dbayarpajak->save()) {
                if($mbayarpajak->carabayarid == 83) {
                    $status_qris = null;
                    $qrisResponse = null;
                    $thn_pajak = substr($vw_bill->periode, 1, 4);
                    $penjumlahan = $vw_bill->pokok + $vw_bill->kenaikan + $vw_bill->denda + $vw_bill->bunga;

                    $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$mbayarpajak->kodebayar;$thn_pajak' ORDER BY CREATED_DT DESC");
                    $dataWp= Auth::user();
                    $adminFee = config('bprd.bayar.qris.adminfee');
                    $limitQris = config('bprd.bayar.qris.limit');
                    $qrisResponse;

                    // DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_SPOPD_DEV.BAPENDA.JAKARTA.GO.ID
                    // (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, npwpd, nopd, no_skpd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    // [$mbayarpajak->kodebayar, substr($vw_bill->nama_wp, 0, 30), date('Y-m-d', strtotime($vw_bill->tanggal_jatuh_tempo)), intval($vw_bill->total_ketetapan), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($vw_bill->alamat_wp, 0, 45), $dbayarpajak->pokok, $dbayarpajak->bunga, $dbayarpajak->denda, "", str_replace(".", "", $vw_bill->nopd), $no_skpd, $dbayarpajak->thnpajak, $dbayarpajak->masapajak]);

                    DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                    (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak)
                    VALUES (?, ?, TO_DATE(?, \'YYYY-MM-DD\'), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        $mbayarpajak->kodebayar,
                        substr($vw_bill->nama_wp, 0, 30),
                        date('Y-m-d', strtotime($vw_bill->tanggal_jatuh_tempo)),
                        intval($vw_bill->total_ketetapan),
                        $dbayarpajak->kd_rekening,
                        $dbayarpajak->kd_sanksi,
                        $dbayarpajak->kd_bunga,
                        $dbayarpajak->kd_denda,
                        substr($vw_bill->alamat_wp, 0, 45),
                        $dbayarpajak->pokok,
                        $dbayarpajak->bunga,
                        $dbayarpajak->denda,
                        $dbayarpajak->sanksi,
                        str_replace(".", "", $dbayarpajak->npwpd),
                        str_replace(".", "", $vw_bill->nopd),
                        $no_skpd,
                        $dbayarpajak->thnpajak,
                        $dbayarpajak->masapajak
                    ]
                );

                    // Set jam jatuh tempo ke 23:59
                    $vw_bill->tanggal_jatuh_tempo = (new DateTime($vw_bill->tanggal_jatuh_tempo))->setTime('23', '59', '59');

                    $vw_bill->isJatuhTempo = $vw_bill->tanggal_jatuh_tempo < new DateTime();
                    $qrExpiry =  custom_date_diff(new DateTime(), $vw_bill->tanggal_jatuh_tempo, 'minutes');

                    if($vw_bill->isJatuhTempo == false && ($penjumlahan+$adminFee) <= $limitQris) {
                    // if(($penjumlahan+$adminFee) <= $limitQris) {
                        $status_qris = 'skpd';
                        if(count($qrisData) > 0) {
                            $qrisResponse = json_decode($qrisData[0]->qris_result, true);

                            // Retry to get newer QR when bit 39 response != sukses
                            if(array_key_exists("39", $qrisResponse) && $qrisResponse["39"] != "00") {
                                $qrisResponse = getQris_skpd('913304', '100085', $no_skpd, $qrExpiry, $dataWp->userid, $dbayarpajak->thnpajak, $mbayarpajak->kodebayar, $status_qris);
                            }
                        } else if(count($qrisData) < 1) {
                            $qrisResponse = getQris_skpd('913304', '100085', $no_skpd, $qrExpiry, $dataWp->userid, $dbayarpajak->thnpajak, $mbayarpajak->kodebayar, $status_qris);
                            if(array_key_exists("status", $qrisResponse) && $qrisResponse["status"] == "error") return $qrisResponse;
                        }
                        if (isset($qrisResponse) && is_array($qrisResponse) && array_key_exists("39", $qrisResponse)) {
                            if($qrisResponse["39"] == "00") {
                                $pdf = PDF::loadView('wp.bphtb.invoice_kode_bayar', compact('vw_bill', 'dbayarpajak', 'mbayarpajak', 'qrisResponse'));
                                return $pdf->stream('invoice_pajak_bphtb_'.$no_skpd.'.pdf', ['Attachment' => 0]);
                            } else {
                                Log::info('Gagal Generate QRIS');
                                Log::info($qrisResponse["39"]);
                                $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                                $mbayarpajak->kodebayar);
                                if($hapus){
                                    session()->flash('error', 'Kode Bayar gagal Qris dibuat, silahkan coba lagi atau ubah metode pembayaran');
                                } else {
                                    session()->flash('error', 'Kode Bayar Qris gagal dibuat');
                                }
                            }
                        } else {
                            $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                                $mbayarpajak->kodebayar);
                            if($hapus){
                                session()->flash('error', 'Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran');
                            } else {
                                session()->flash('error', 'Kode Bayar Qris gagal dibuat');
                            }
                        }

                    }

                    else {
                        $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                                $mbayarpajak->kodebayar);
                            if($hapus){
                                session()->flash('error', 'Tagihan sudah jatuh tempo, sudah dibayar atau tagihan lebih dari Rp. 10.000.000,-.');
                            } else {
                                session()->flash('error', 'Kode Bayar Qris gagal dibuat');
                            }
                        }

                }
                $pdf = PDF::loadView('wp.bphtb.invoice_kode_bayar', compact('vw_bill', 'dbayarpajak', 'mbayarpajak', 'qrisResponse'));
                return $pdf->stream('invoice_pajak_bphtb_'.$no_skpd.'.pdf', ['Attachment' => 0]);
            } else {
                session()->flash('error', 'Pembayaran BPHTB gagal.');
            }
        }
    }

    #=====================================END SKPD========================================#

    #=========================Setma Non PBBKB========================#
    public function simpan_setoran_masa(Request $request)
    {
        $userid = Auth::User()->userid;
        $slug = $request->jenispajak;
        $title = $slug;
        $jenispajak = strtoupper($slug);
        if ($slug == 'hotel') {
            $kodejenispajaksp2d = '04';
            $kodejenispajakref = '05';
        } else if ($slug == 'restoran') {
            $kodejenispajaksp2d = '05';
            $kodejenispajakref = '06';
        } else if ($slug == 'hiburan') {
            $kodejenispajaksp2d = '06';
            $kodejenispajakref = '07';
        } else if ($slug == 'parkir') {
            $kodejenispajaksp2d = '11';
            $kodejenispajakref = '10';
        } else if ($slug == 'ppj') {
            $kodejenispajaksp2d = '08';
            $kodejenispajakref = '09';
        } else if ($slug == 'pbbkb') {
            $kodejenispajaksp2d = '03';
            $kodejenispajakref = '03';
        }
        $object = ref_sp2d_nop($request->nop);
        // return json_encode($object);
        //cek exist on draft
        $exist = DB::table('VW_SP2D_PEMBAYARAN_ALL')->where([
            ['tahunpajak', '=', $request->tahunpajak],
            ['masapajak', '=', $request->masapajak],
            ['kodeobjek', '=', $request->nop],
            ['status', '=', 'INVOICE']
        ])->first();

        if (($object->sifat_objek == '6006001') && (!empty($exist))) {
            return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "NOPD ".$request->nop." Masa Pajak [".$request->tahunpajak."-".$request->masapajak."] Sudah Membuat Kode Bayar (".$exist->kodebayar.") dan Belum Di Bayar"]);
        }

        $cek_pemeriksaan = DatPemeriksaan::leftjoin('DAT_OBJEK', 'DAT_PEMERIKSAAN.id_nopd', 'DAT_OBJEK.id_nopd')
                            ->join('DAT_OBJEK_PEMERIKSA_SP2D', 'DAT_OBJEK_PEMERIKSA_SP2D.id_nopd', 'DAT_OBJEK.id_nopd')
                            ->where('DAT_OBJEK.nopd', $request->nop)->where('DAT_PEMERIKSAAN.id_status', '=', 90025001)
                            ->whereNotIn('DAT_PEMERIKSAAN.id_jenis_pemeriksaan_det', [300201, 500201, 600201, 700201, 700301, 900201, 1000201, 1100201])
                            ->whereIn('DAT_PEMERIKSAAN.id_status', [90025001, 90025005])
                            ->orderBy('DAT_OBJEK_PEMERIKSA_SP2D.id_objek_pemeriksa_sp2d', 'DESC')->first();

        $env = config('app.env');

        if(!empty($cek_pemeriksaan)) {
            $periodeawal = substr($cek_pemeriksaan->periodeawal, 0, strrpos($cek_pemeriksaan->periodeawal, '-'));
            $periodeakhir = substr($cek_pemeriksaan->periodeakhir, 0, strrpos($cek_pemeriksaan->periodeakhir, '-'));
            $hasil = $request->tahunpajak . '-' . $request->masapajak;

            if ($hasil >= $periodeawal && $hasil <= $periodeakhir) {
                return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "generate kode bayar gagal, dikarenakan objek sedang diperiksa"]);
            } else {
                $msspd = new MSSPD;
                $msspd->sspdid = sequences('SEQ_SSPD');
                $msspd->pajakuserid = $msspd->sspdid;
                $msspd->masapajak = $request->masapajak;
                $msspd->tahunpajak = $request->tahunpajak;
                $msspd->ipaddress = $request->ip();
                $msspd->noobjekpajak = $request->nop;
                if ($msspd->save()) {
                    $pokok = 0;
                    $bunga = 0;
                    $denda = 0;
                    $sanksi = 0;
                    $jenissetoran = jenisSetoran($kodejenispajakref);
                    foreach ($jenissetoran as $jenis) {
                        $setoran = 'setoran' . $jenis->jenissetoranid;
                        $dsspd = new DSSPD;
                        $dsspd->id = sequences('SEQ_SSPD_DETAIL');
                        $dsspd->sspdid = $msspd->sspdid;
                        $dsspd->jenissetoranid = $jenis->jenissetoranid;
                        $dsspd->norekening = $object->kodejenis->kd_rekening;
                        $dsspd->jumlah = $request->$setoran;
                        $dsspd->save();
                        if ($jenis->jenissetoran == 'pokok')
                            $pokok += $dsspd->jumlah;
                        if ($jenis->jenissetoran == 'bunga')
                            $bunga += $dsspd->jumlah;
                        if ($jenis->jenissetoran == 'denda')
                            $denda += $dsspd->jumlah;
                        if ($jenis->jenissetoran == 'sanksi')
                            $sanksi += $dsspd->jumlah;
                    }

                    $mbayarpajak = new MBayarPajak;
                    $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
                    $mbayarpajak->kodebayar = kodebayar($kodejenispajakref);
                    $mbayarpajak->kode = $msspd->sspdid;
                    $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
                    $mbayarpajak->userid = $userid;
                    $mbayarpajak->carabayarid = $request->bank;
                    if($request->bank == 84 || $request->bank == 83) {
                        $mbayarpajak->status = 3;
                    } else {
                        $mbayarpajak->status = 0;
                    }
                    $mbayarpajak->sspd_input = 'KDBU';
                    if ($mbayarpajak->save()) {
                        $dbayarpajak = new DBayarPajak;
                        $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
                        $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                        $dbayarpajak->pajakuserid = $userid;
                        $dbayarpajak->nilai = $request->jumlah;
                        $dbayarpajak->thnpajak = $request->tahunpajak;
                        $dbayarpajak->masapajak = (int) $request->masapajak;
                        $dbayarpajak->tanggal = date('Ymd');
                        $dbayarpajak->pokok = $pokok;
                        $dbayarpajak->bunga = $bunga;
                        $dbayarpajak->denda = $denda;
                        $dbayarpajak->sanksi = $sanksi;
                        $dbayarpajak->nopd = $object->nop;
                        $dbayarpajak->npwpd = $object->npwp;
                        $dbayarpajak->no_skpd = 0;
                        $dbayarpajak->kd_rekening = $object->kodejenis->kd_rekening;
                        $dbayarpajak->kd_bunga = $object->kodejenis->kd_bunga;
                        $dbayarpajak->kd_denda = $object->kodejenis->kd_denda;
                        $dbayarpajak->kd_sanksi = $object->kodejenis->kd_sanksi;
                        $dbayarpajak->nama_objek = $object->nama_op;
                        $dbayarpajak->alamat_objek = $object->alamat_op;
                        if ($dbayarpajak->save()) {
                            if($request->bank == 84) {
                                    $tanggal = date("Y-m-d");
                                    $tgl_jth_tempo = date('Y-m-d', strtotime('+14 day', strtotime($tanggal)));

                                    // DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                                    // (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                                    // [$mbayarpajak->kodebayar, substr($object->nama_op, 0, 30), date('Y-m-d', strtotime($pembayarans->d_jatuh_tempo)), intval($request->jumlah), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($object->alamat_op, 0, 45), $pokok, $bunga, $denda, $sanksi, str_replace(".", "", $object->npwp), str_replace(".", "", $object->nop), $no_skpd, $request->tahunpajak, $request->masapajak]);

                                    if($env == 'production' || $env == 'staging') {
                                        DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                                        (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak)
                                        VALUES
                                        (:kode_bayar, :nm_wp, :tgl_jatuh_tempo, :pajak_yg_harus_dibayar, :kd_rekening, :kd_sanksi, :kd_bunga, :kd_denda, :alamat_wp, :nilai_pokok, :nilai_bunga, :nilai_denda, :nilai_sanksi, :npwpd, :nopd, :no_skpd, :thnpajak, :masapajak)',
                                        [
                                            ':kode_bayar' => $mbayarpajak->kodebayar,
                                            ':nm_wp' => substr($object->nama_op, 0, 30),
                                            ':tgl_jatuh_tempo' => date('Y-m-d', strtotime($tgl_jth_tempo)),
                                            ':pajak_yg_harus_dibayar' => intval($request->jumlah),
                                            ':kd_rekening' => $dbayarpajak->kd_rekening,
                                            ':kd_sanksi' => $dbayarpajak->kd_sanksi,
                                            ':kd_bunga' => $dbayarpajak->kd_bunga,
                                            ':kd_denda' => $dbayarpajak->kd_denda,
                                            ':alamat_wp' => substr($object->alamat_op, 0, 45),
                                            ':nilai_pokok' => $pokok,
                                            ':nilai_bunga' => $bunga,
                                            ':nilai_denda' => $denda,
                                            ':nilai_sanksi' => $sanksi,
                                            ':npwpd' => str_replace(".", "", $object->npwp),
                                            ':nopd' => str_replace(".", "", $object->nop),
                                            ':no_skpd' => '0',
                                            ':thnpajak' => $request->tahunpajak,
                                            ':masapajak' => $request->masapajak
                                        ]);
                                    } else {
                                        DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_SPOPD_DEV.BAPENDA.JAKARTA.GO.ID
                                        (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, npwpd, nopd, no_skpd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                                        [$mbayarpajak->kodebayar, substr($object->nama_op, 0, 30), date('Y-m-d', strtotime($tgl_jth_tempo)), intval($request->jumlah), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($object->alamat_op, 0, 45), $pokok, $bunga, $denda, str_replace(".", "", $object->npwp), str_replace(".", "", $object->nop), 0, $request->tahunpajak, $request->masapajak]);
                                    }

                                    $int = array(
                                        "nama_bank" => 'DKI',
                                        "tanggal_request" => date("Y-m-d"),
                                        "user_id" => $this->_getUserId(),
                                        "total_amount" => intval($request->jumlah),
                                        "data_billing" => [[
                                            "kode_payment" => "2000",
                                            "kode_billing" => $mbayarpajak->kodebayar,
                                            "kd_jenis_pajak" => $kodejenispajakref,
                                            "nama_jenis_pajak" => '-',
                                            "tanggal_jatuh_tempo" => date('Y-m-d', strtotime($tgl_jth_tempo)),
                                            "nominal" => intval($request->jumlah),
                                            "nop" => str_replace(".", "", $request->nop),
                                            "no_skpd" => '-'
                                        ]]
                                    );
                                    $res = $this->create_va($int);
                                    $qrisResponse = null;
                                    $pembayarans = null;
                            }else if(($mbayarpajak->carabayarid == 83)) {
                                $pembayarans = null;
                                $tanggal = date("Y-m-d");
                                $tgl_jth_tempo = date('Y-m-d', strtotime('+14 day', strtotime($tanggal)));
                                DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                                    (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak)
                                    VALUES
                                    (:kode_bayar, :nm_wp, :tgl_jatuh_tempo, :pajak_yg_harus_dibayar, :kd_rekening, :kd_sanksi, :kd_bunga, :kd_denda, :alamat_wp, :nilai_pokok, :nilai_bunga, :nilai_denda, :nilai_sanksi, :npwpd, :nopd, :no_skpd, :thnpajak, :masapajak)',
                                    [
                                        ':kode_bayar' => $mbayarpajak->kodebayar,
                                        ':nm_wp' => substr($object->nama_op, 0, 30),
                                        ':tgl_jatuh_tempo' => date('Y-m-d', strtotime($tgl_jth_tempo)),
                                        ':pajak_yg_harus_dibayar' => intval($request->jumlah),
                                        ':kd_rekening' => $dbayarpajak->kd_rekening,
                                        ':kd_sanksi' => $dbayarpajak->kd_sanksi,
                                        ':kd_bunga' => $dbayarpajak->kd_bunga,
                                        ':kd_denda' => $dbayarpajak->kd_denda,
                                        ':alamat_wp' => substr($object->alamat_op, 0, 45),
                                        ':nilai_pokok' => $pokok,
                                        ':nilai_bunga' => $bunga,
                                        ':nilai_denda' => $denda,
                                        ':nilai_sanksi' => $sanksi,
                                        ':npwpd' => str_replace(".", "", $object->npwp),
                                        ':nopd' => str_replace(".", "", $object->nop),
                                        ':no_skpd' => '0',
                                        ':thnpajak' => $request->tahunpajak,
                                        ':masapajak' => $request->masapajak
                                    ]);
                                $penjumlahan = $dbayarpajak->pokok + $dbayarpajak->sanksi + $dbayarpajak->denda + $dbayarpajak->bunga;

                                $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$mbayarpajak->kodebayar;$dbayarpajak->thnpajak' ORDER BY CREATED_DT DESC");
                                $dataWp= Auth::user();
                                $adminFee = config('bprd.bayar.qris.adminfee');
                                $limitQris = config('bprd.bayar.qris.limit');
                                $qrisResponse;




                                // Set jam jatuh tempo ke 23:59
                                $tgl_jth_tempo= (new DateTime($tgl_jth_tempo))->setTime('23', '59', '59');

                                $is_tgl_jth_tempo = $tgl_jth_tempo < new DateTime();
                                $qrExpiry =  custom_date_diff(new DateTime(), $tgl_jth_tempo, 'minutes');

                                if($is_tgl_jth_tempo == false && ($penjumlahan+$adminFee) <= $limitQris) {
                                    $status_qris = 'skpd';
                                    if(count($qrisData) > 0) {
                                        $qrisResponse = json_decode($qrisData[0]->qris_result, true);

                                        // Retry to get newer QR when bit 39 response != sukses
                                        if(array_key_exists("39", $qrisResponse) && $qrisResponse["39"] != "00") {
                                            $qrisResponse = getQris_skpd('913304', '100085', $mbayarpajak->kode, $qrExpiry, $dataWp->userid, $request->tahunpajak, $mbayarpajak->kodebayar, $status_qris);
                                        }
                                    } else if(count($qrisData) < 1) {
                                        $qrisResponse = getQris_skpd('913304', '100085', $mbayarpajak->kode, $qrExpiry, $dataWp->userid, $request->tahunpajak, $mbayarpajak->kodebayar, $status_qris);
                                        if(array_key_exists("status", $qrisResponse) && $qrisResponse["status"] == "error") return $qrisResponse;
                                    }
                                    if (isset($qrisResponse) && is_array($qrisResponse) && array_key_exists("39", $qrisResponse)) {
                                        if($qrisResponse["39"] == "00") {
                                            $this->cetak_kodebayar_pdf($mbayarpajak->kodebayar, $title, $slug, $qrisResponse, $pembayarans);
                                        } else {
                                            Log::info('Gagal Generate QRIS');
                                            Log::info($qrisResponse["39"]);
                                            $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                                            $mbayarpajak->kodebayar);
                                            if($hapus){
                                                return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran'"]);
                                            } else {
                                                return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran'"]);
                                            }
                                        }
                                    } else {
                                        $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                                            $mbayarpajak->kodebayar);
                                        if($hapus){
                                            return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran'"]);
                                        } else {
                                            return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "Kode Bayar  Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran'"]);
                                        }
                                    }
                                } else {
                                    return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "Gagal Generate Qris, Tagihan sudah jatuh tempo, sudah dibayar atau tagihan lebih dari Rp. 10.000.000,-'"]);
                                }
                            } else {
                                $qrisResponse = null;
                                $pembayarans = null;
                            }
                            if($mbayarpajak->carabayarid != 83){
                                $this->cetak_kodebayar_pdf($mbayarpajak->kodebayar, $title, $slug, $qrisResponse, $pembayarans);
                                // $pdf = PDF::loadView('wp.global.invoice_pdf', compact('title', 'object', 'mbayarpajak'));
                                // return view('wp.global.invoice_pdf', compact('title', 'object', 'mbayarpajak'));
                            }

                        } else {
                            session()->flash('error', 'Pembayaran ' . $title . ' gagal.');
                            return view('invoice.requestInvoice')->withErrors(["generate_fail" => "generate kode bayar gagal"]);
                        }
                    } else {
                        return view('invoice.requestInvoice')->withErrors(["generate_fail" => "generate kode bayar gagal"]);
                    }
                }
            }
        } else {
            $msspd = new MSSPD;
            $msspd->sspdid = sequences('SEQ_SSPD');
            $msspd->pajakuserid = $msspd->sspdid;
            $msspd->masapajak = $request->masapajak;
            $msspd->tahunpajak = $request->tahunpajak;
            $msspd->ipaddress = $request->ip();
            $msspd->noobjekpajak = $request->nop;
            if ($msspd->save()) {
                $pokok = 0;
                $bunga = 0;
                $denda = 0;
                $sanksi = 0;
                $jenissetoran = jenisSetoran($kodejenispajakref);
                foreach ($jenissetoran as $jenis) {
                    $setoran = 'setoran' . $jenis->jenissetoranid;
                    $dsspd = new DSSPD;
                    $dsspd->id = sequences('SEQ_SSPD_DETAIL');
                    $dsspd->sspdid = $msspd->sspdid;
                    $dsspd->jenissetoranid = $jenis->jenissetoranid;
                    $dsspd->norekening = $object->kodejenis->kd_rekening;
                    $dsspd->jumlah = $request->$setoran;
                    $dsspd->save();
                    if ($jenis->jenissetoran == 'pokok')
                        $pokok += $dsspd->jumlah;
                    if ($jenis->jenissetoran == 'bunga')
                        $bunga += $dsspd->jumlah;
                    if ($jenis->jenissetoran == 'denda')
                        $denda += $dsspd->jumlah;
                    if ($jenis->jenissetoran == 'sanksi')
                        $sanksi += $dsspd->jumlah;
                }


                $mbayarpajak = new MBayarPajak;
                $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
                $mbayarpajak->kodebayar = kodebayar($kodejenispajakref);
                $mbayarpajak->kode = $msspd->sspdid;
                $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
                $mbayarpajak->userid = $userid;
                $mbayarpajak->carabayarid = $request->bank;
                if($request->bank == 84 || $request->bank == 83 ) {
                    $mbayarpajak->status = 3;
                } else {
                    $mbayarpajak->status = 0;
                }
                $mbayarpajak->sspd_input = 'KDBU';
                if ($mbayarpajak->save()) {
                    $dbayarpajak = new DBayarPajak;
                    $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
                    $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                    $dbayarpajak->pajakuserid = $userid;
                    $dbayarpajak->nilai = $request->jumlah;
                    $dbayarpajak->thnpajak = $request->tahunpajak;
                    $dbayarpajak->masapajak = (int) $request->masapajak;
                    $dbayarpajak->tanggal = date('Ymd');
                    $dbayarpajak->pokok = $pokok;
                    $dbayarpajak->bunga = $bunga;
                    $dbayarpajak->denda = $denda;
                    $dbayarpajak->sanksi = $sanksi;
                    $dbayarpajak->nopd = $object->nop;
                    $dbayarpajak->npwpd = $object->npwp;
                    $dbayarpajak->no_skpd = 0;
                    $dbayarpajak->kd_rekening = $object->kodejenis->kd_rekening;
                    $dbayarpajak->kd_bunga = $object->kodejenis->kd_bunga;
                    $dbayarpajak->kd_denda = $object->kodejenis->kd_denda;
                    $dbayarpajak->kd_sanksi = $object->kodejenis->kd_sanksi;
                    $dbayarpajak->nama_objek = $object->nama_op;
                    $dbayarpajak->alamat_objek = $object->alamat_op;
                    if ($dbayarpajak->save()) {
                        if($request->bank == 84) {
                                $tanggal = date("Y-m-d");
                                $tgl_jth_tempo = date('Y-m-d', strtotime('+14 day', strtotime($tanggal)));

                                // DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                                // (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                                // [$mbayarpajak->kodebayar, substr($object->nama_op, 0, 30), date('Y-m-d', strtotime($pembayarans->d_jatuh_tempo)), intval($request->jumlah), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($object->alamat_op, 0, 45), $pokok, $bunga, $denda, $sanksi, str_replace(".", "", $object->npwp), str_replace(".", "", $object->nop), $no_skpd, $request->tahunpajak, $request->masapajak]);

                                if($env == 'production' || $env == 'staging') {
                                    DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                                    (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak)
                                    VALUES
                                    (:kode_bayar, :nm_wp, :tgl_jatuh_tempo, :pajak_yg_harus_dibayar, :kd_rekening, :kd_sanksi, :kd_bunga, :kd_denda, :alamat_wp, :nilai_pokok, :nilai_bunga, :nilai_denda, :nilai_sanksi, :npwpd, :nopd, :no_skpd, :thnpajak, :masapajak)',
                                    [
                                        ':kode_bayar' => $mbayarpajak->kodebayar,
                                        ':nm_wp' => substr($object->nama_op, 0, 30),
                                        ':tgl_jatuh_tempo' => date('Y-m-d', strtotime($tgl_jth_tempo)),
                                        ':pajak_yg_harus_dibayar' => intval($request->jumlah),
                                        ':kd_rekening' => $dbayarpajak->kd_rekening,
                                        ':kd_sanksi' => $dbayarpajak->kd_sanksi,
                                        ':kd_bunga' => $dbayarpajak->kd_bunga,
                                        ':kd_denda' => $dbayarpajak->kd_denda,
                                        ':alamat_wp' => substr($object->alamat_op, 0, 45),
                                        ':nilai_pokok' => $pokok,
                                        ':nilai_bunga' => $bunga,
                                        ':nilai_denda' => $denda,
                                        ':nilai_sanksi' => $sanksi,
                                        ':npwpd' => str_replace(".", "", $object->npwp),
                                        ':nopd' => str_replace(".", "", $object->nop),
                                        ':no_skpd' => '0',
                                        ':thnpajak' => $request->tahunpajak,
                                        ':masapajak' => $request->masapajak
                                    ]);
                                } else {
                                    DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_SPOPD_DEV.BAPENDA.JAKARTA.GO.ID
                                    (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, npwpd, nopd, no_skpd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                                    [$mbayarpajak->kodebayar, substr($object->nama_op, 0, 30), date('Y-m-d', strtotime($tgl_jth_tempo)), intval($request->jumlah), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($object->alamat_op, 0, 45), $pokok, $bunga, $denda, str_replace(".", "", $object->npwp), str_replace(".", "", $object->nop), 0, $request->tahunpajak, $request->masapajak]);
                                }

                                $int = array(
                                    "nama_bank" => 'DKI',
                                    "tanggal_request" => date("Y-m-d"),
                                    "user_id" => $this->_getUserId(),
                                    "total_amount" => intval($request->jumlah),
                                    "data_billing" => [[
                                        "kode_payment" => "2000",
                                        "kode_billing" => $mbayarpajak->kodebayar,
                                        "kd_jenis_pajak" => $kodejenispajakref,
                                        "nama_jenis_pajak" => '-',
                                        "tanggal_jatuh_tempo" => date('Y-m-d', strtotime($tgl_jth_tempo)),
                                        "nominal" => intval($request->jumlah),
                                        "nop" => str_replace(".", "", $request->nop),
                                        "no_skpd" => '-'
                                    ]]
                                );
                                $res = $this->create_va($int);
                                $qrisResponse = null;
                                $pembayarans = null;
                        } else if(($mbayarpajak->carabayarid == 83)) {
                            $pembayarans = null;
                            $tanggal = date("Y-m-d");
                            $tgl_jth_tempo = date('Y-m-d', strtotime('+14 day', strtotime($tanggal)));
                            DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                                (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak)
                                VALUES
                                (:kode_bayar, :nm_wp, :tgl_jatuh_tempo, :pajak_yg_harus_dibayar, :kd_rekening, :kd_sanksi, :kd_bunga, :kd_denda, :alamat_wp, :nilai_pokok, :nilai_bunga, :nilai_denda, :nilai_sanksi, :npwpd, :nopd, :no_skpd, :thnpajak, :masapajak)',
                                [
                                    ':kode_bayar' => $mbayarpajak->kodebayar,
                                    ':nm_wp' => substr($object->nama_op, 0, 30),
                                    ':tgl_jatuh_tempo' => date('Y-m-d', strtotime($tgl_jth_tempo)),
                                    ':pajak_yg_harus_dibayar' => intval($request->jumlah),
                                    ':kd_rekening' => $dbayarpajak->kd_rekening,
                                    ':kd_sanksi' => $dbayarpajak->kd_sanksi,
                                    ':kd_bunga' => $dbayarpajak->kd_bunga,
                                    ':kd_denda' => $dbayarpajak->kd_denda,
                                    ':alamat_wp' => substr($object->alamat_op, 0, 45),
                                    ':nilai_pokok' => $pokok,
                                    ':nilai_bunga' => $bunga,
                                    ':nilai_denda' => $denda,
                                    ':nilai_sanksi' => $sanksi,
                                    ':npwpd' => str_replace(".", "", $object->npwp),
                                    ':nopd' => str_replace(".", "", $object->nop),
                                    ':no_skpd' => '0',
                                    ':thnpajak' => $request->tahunpajak,
                                    ':masapajak' => $request->masapajak
                                ]);
                            $penjumlahan = $dbayarpajak->pokok + $dbayarpajak->sanksi + $dbayarpajak->denda + $dbayarpajak->bunga;

                            $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$mbayarpajak->kodebayar;$dbayarpajak->thnpajak' ORDER BY CREATED_DT DESC");
                            $dataWp= Auth::user();
                            $adminFee = config('bprd.bayar.qris.adminfee');
                            $limitQris = config('bprd.bayar.qris.limit');
                            $qrisResponse;




                            // Set jam jatuh tempo ke 23:59
                            $tgl_jth_tempo = (new DateTime($tgl_jth_tempo))->setTime('23', '59', '59');

                            $is_tgl_jth_tempo = $tgl_jth_tempo < new DateTime();
                            $qrExpiry =  custom_date_diff(new DateTime(), $tgl_jth_tempo, 'minutes');

                            if($is_tgl_jth_tempo == false && ($penjumlahan+$adminFee) <= $limitQris) {
                                $status_qris = 'skpd';
                                if(count($qrisData) > 0) {
                                    $qrisResponse = json_decode($qrisData[0]->qris_result, true);

                                    // Retry to get newer QR when bit 39 response != sukses
                                    if(array_key_exists("39", $qrisResponse) && $qrisResponse["39"] != "00") {
                                        $qrisResponse = getQris_skpd('913304', '100085', $mbayarpajak->kode, $qrExpiry, $dataWp->userid, $request->tahunpajak, $mbayarpajak->kodebayar, $status_qris);
                                    }
                                } else if(count($qrisData) < 1) {
                                    $qrisResponse = getQris_skpd('913304', '100085', $mbayarpajak->kode, $qrExpiry, $dataWp->userid, $request->tahunpajak, $mbayarpajak->kodebayar, $status_qris);
                                    if(array_key_exists("status", $qrisResponse) && $qrisResponse["status"] == "error") return $qrisResponse;
                                }
                                if (isset($qrisResponse) && is_array($qrisResponse) && array_key_exists("39", $qrisResponse)) {
                                    if($qrisResponse["39"] == "00") {
                                        $this->cetak_kodebayar_pdf($mbayarpajak->kodebayar, $title, $slug, $qrisResponse, $pembayarans);
                                    } else {
                                        Log::info('Gagal Generate QRIS');
                                        Log::info($qrisResponse["39"]);
                                        $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                                        $mbayarpajak->kodebayar);
                                        if($hapus){
                                            return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "Kode Bayar gagal Qris dibuat, silahkan coba lagi atau ubah metode pembayaran'"]);
                                        } else {
                                            return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "Kode Bayar gagal Qris dibuat, silahkan coba lagi atau ubah metode pembayaran'"]);
                                        }
                                    }
                                } else {
                                    $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                                        $mbayarpajak->kodebayar);
                                    if($hapus){
                                        return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran'"]);
                                    } else {
                                        return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran'"]);
                                    }
                                }
                            } else {
                                $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                                        $mbayarpajak->kodebayar);
                                    if($hapus){
                                        return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran'"]);
                                    } else {
                                        return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran'"]);
                                    }
                            }
                        } else {
                            $qrisResponse = null;
                            $pembayarans = null;
                        }
                        //menyimpan ke draft utk npwpd terkeculaikan
                        $includeBulking = MParameter::where('id', 9)->first();
                        if (!empty($includeBulking) && ($includeBulking->param_value == $object->npwp) && ($object->sifat_objek == '6006001')) {
                            $msptpdsp2ddraft = new MSPTPDSP2DDraft();
                            // $msptpdsp2ddraft->id = sequences('SEQ_M_SPTPD_DRAFT');
                            $msptpdsp2ddraft->npwpd = $object->npwp;
                            $msptpdsp2ddraft->jenispajak = $kodejenispajakref;
                            $msptpdsp2ddraft->idklasifikasi = $object->kdklasifikasi;
                            $msptpdsp2ddraft->sanksiadministrasi = $dbayarpajak->bunga + $dbayarpajak->denda + $dbayarpajak->sanksi;
                            $msptpdsp2ddraft->pajaksudahbayar = $dbayarpajak->pokok;
                            $msptpdsp2ddraft->pajaklebihbayar = 0;
                            $msptpdsp2ddraft->pajakkurangbayar = 0;
                            $msptpdsp2ddraft->tglentri = date('Y-m-d H:i:s');
                            $msptpdsp2ddraft->nopd = $object->nop;
                            $msptpdsp2ddraft->masapajak = $request->masapajak;
                            $msptpdsp2ddraft->tahunpajak = $request->tahunpajak;
                            $msptpdsp2ddraft->jumlahcetak = 0;
                            $msptpdsp2ddraft->dpp = 0;
                            $msptpdsp2ddraft->tarifpajak = 0;
                            $msptpdsp2ddraft->status = 0;
                            $msptpdsp2ddraft->entriby = auth()->user()->userid;
                            $msptpdsp2ddraft->kodebayar = $mbayarpajak->kodebayar;
                            $msptpdsp2ddraft->tglkirimkode = null;
                            $msptpdsp2ddraft->tglpelaporan = null;
                            $msptpdsp2ddraft->flagsp2d = null;
                            $msptpdsp2ddraft->id_pelayanan_coretax = null;
                            $msptpdsp2ddraft->save();
                        }
                        if($mbayarpajak->carabayarid != 83){
                            $this->cetak_kodebayar_pdf($mbayarpajak->kodebayar, $title, $slug, $qrisResponse, $pembayarans);
                            // $pdf = PDF::loadView('wp.global.invoice_pdf', compact('title', 'object', 'mbayarpajak'));
                            // return view('wp.global.invoice_pdf', compact('title', 'object', 'mbayarpajak'));
                        }

                    } else {
                        session()->flash('error', 'Pembayaran ' . $title . ' gagal.');
                        return view('invoice.requestInvoice')->withErrors(["generate_fail" => "generate kode bayar gagal"]);
                    }
                } else {
                    return view('invoice.requestInvoice')->withErrors(["generate_fail" => "generate kode bayar gagal"]);
                }
            }
        }
    }

    public function pembayaran_setoran_masa(Request $request)
    {
        $title = $request->jenispajak;
        $slug = $title;
        if ($slug == 'hotel') {
            $kodejenispajaksp2d = '04';
            $kodejenispajakref = '05';
        } else if ($slug == 'restoran') {
            $kodejenispajaksp2d = '05';
            $kodejenispajakref = '06';
        } else if ($slug == 'hiburan') {
            $kodejenispajaksp2d = '06';
            $kodejenispajakref = '07';
        } else if ($slug == 'parkir') {
            $kodejenispajaksp2d = '11';
            $kodejenispajakref = '10';
        } else if ($slug == 'ppj') {
            $kodejenispajaksp2d = '08';
            $kodejenispajakref = '09';
        } else if ($slug == 'pbbkb') {
            $kodejenispajaksp2d = '03';
            $kodejenispajakref = '03';
        }
        $object = ref_sp2d_nop($request->nop);
        $jenissetoran = jenisSetoran($kodejenispajakref);
        //cek exist on draft
        $exist = DB::table('VW_SP2D_PEMBAYARAN_ALL')->where([
            ['tahunpajak', '=', $request->tahunpajak],
            ['masapajak', '=', $request->masapajak],
            ['kodeobjek', '=', $request->nop],
            ['status', '=', 'INVOICE']
        ])->first();

        if (($object->sifat_objek == '6006001') && (!empty($exist))) {

            return redirect('esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "NOPD ".$request->nop." Masa Pajak [".$request->tahunpajak."-".$request->masapajak."] Sudah Membuat Kode Bayar (".$exist->kodebayar.") dan Belum Di Bayar"]);
        }

        $data['masapajak'] = $request->masapajak;
        $data['tahunpajak'] = $request->tahunpajak;
        $data['jumlah'] = preg_replace("/[^0-9]/", "", $request->jumlah);
        $data['terbilang'] = terbilang($data['jumlah']);
        foreach ($jenissetoran as $jenis) {
            $setoran = 'setoran' . $jenis->jenissetoranid;
            $data['setoran' . $jenis->jenissetoranid] = preg_replace("/[^0-9]/", "", $request->$setoran);
        }

        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();

        return view('invoice.page_pembayaran_setoran_masa', compact('object', 'title', 'slug', 'carabayar', 'jenissetoran', 'data'));
    }

    public function cetak_kodebayar_pdf($kodebayar, $title, $slug, $qrisResponse, $pembayarans)
    {

        $mbayarpajak = MBayarPajak::where('kodebayar', $kodebayar)->first();
        if (!$mbayarpajak) {
            abort(404);
        }

        $object = ref_sp2d_nop($mbayarpajak->dbayarpajak->nopd);

        if ($slug == "pbbkb") {
            $check_jenis_setoran = PembayaranSP2D::where('sspdid', $mbayarpajak->kode)->first();
            $pdf = PDF::loadView('wp/pbbkb/cetak_kodebayar_print_to_pdf', compact('object', 'mbayarpajak', 'check_jenis_setoran'));
            return $pdf->stream('cetak_kodebayar_print_to_pdf.pdf');
        }

        if($mbayarpajak->carabayarid == 84) {
            $petunjukbayarvirtual1 = RefPetunjukBayar::where('carabayarid', 2)->where('parentid', 1)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual2 = RefPetunjukBayar::where('carabayarid', 2)->where('parentid', 9)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual3 = RefPetunjukBayar::where('carabayarid', 3)->where('parentid', 16)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual4 = RefPetunjukBayar::where('carabayarid', 4)->where('parentid', 24)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual5 = RefPetunjukBayar::where('carabayarid', 4)->where('parentid', 31)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual6 = RefPetunjukBayar::where('carabayarid', 3)->where('parentid', 35)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual7 = RefPetunjukBayar::where('carabayarid', 3)->where('parentid', 42)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual8 = RefPetunjukBayar::where('carabayarid', 5)->where('parentid', 51)->orderBy('nomor', 'ASC')->get();
            $carabayar1 = RefPetunjukBayar::where('carabayarid', 2)->where('petunjukbayarid', 1)->get();
            $carabayar2 = RefPetunjukBayar::where('carabayarid', 2)->where('petunjukbayarid', 9)->get();
            $carabayar3 = RefPetunjukBayar::where('carabayarid', 3)->where('petunjukbayarid', 16)->get();
            $carabayar4 = RefPetunjukBayar::where('carabayarid', 4)->where('petunjukbayarid', 24)->get();
            $carabayar5 = RefPetunjukBayar::where('carabayarid', 4)->where('petunjukbayarid', 31)->get();
            $carabayar6 = RefPetunjukBayar::where('carabayarid', 3)->where('petunjukbayarid', 35)->get();
            $carabayar7 = RefPetunjukBayar::where('carabayarid', 3)->where('petunjukbayarid', 42)->get();
            $carabayar8 = RefPetunjukBayar::where('carabayarid', 5)->where('petunjukbayarid', 51)->get();

            // $history_va = $this->_getListActiveAndHistory()['history'][0];
            $history_va = $this->_getListActiveAndHistory()['active'];

            if ($mbayarpajak->kodebayar == $history_va['dataSet'][0]['kodebayar']) {
                $history_va['noVa'];
            } else {
                $history_va['noVa'] = '-';
            }
            $adminFee = config('bprd.bayar.va.adminfee');

            $pdf = PDF::loadView('wp.global.invoice_pdf', compact('title', 'object', 'mbayarpajak', 'petunjukbayarvirtual1', 'petunjukbayarvirtual2', 'petunjukbayarvirtual3', 'petunjukbayarvirtual4', 'petunjukbayarvirtual5', 'petunjukbayarvirtual6', 'petunjukbayarvirtual7', 'petunjukbayarvirtual8', 'carabayar1', 'carabayar2', 'carabayar3', 'carabayar4', 'carabayar5', 'carabayar6', 'carabayar7', 'carabayar8', 'history_va', 'adminFee'));
            return $pdf->stream('invoice_pdf.pdf');
        }
        else if ($mbayarpajak->carabayarid == 83) {
            $qrisResponse = $qrisResponse;
            $pembayarans = $pembayarans;
            $history_va['noVa'] = '-';
            $pdf = PDF::loadView('wp.global.invoice_pdf', compact('title', 'object', 'mbayarpajak', 'history_va', 'qrisResponse', 'pembayarans'));
            return $pdf->stream('invoice_pdf.pdf');
        }
        else {
            $history_va['noVa'] = '-';
        }

        $pdf = PDF::loadView('wp.global.invoice_pdf', compact('title', 'object', 'mbayarpajak', 'history_va'));
        return $pdf->stream('invoice_pdf.pdf');
    }



    #======================================PBBKB FUNCTION======================================#
    public function pembayaran_setoran_pbbkb(Request $request)
    {
        $jenispajak = self::KODEJENISPAJAKSP2D;

        $object = ref_sp2d_nop($request->nop);
        $jenissetoran = jenisSetoran($jenispajak);

        $data['masapajak'] = $request->masapajak;
        $data['tahunpajak'] = $request->tahunpajak;
        $data['jumlah'] = preg_replace("/[^0-9]/", "", $request->jumlah);
        $data['terbilang'] = terbilang($data['jumlah']);
        foreach ($jenissetoran as $jenis) {
            $setoran = 'setoran' . $jenis->jenissetoranid;
            $data['setoran' . $jenis->jenissetoranid] = preg_replace("/[^0-9]/", "", $request->$setoran);
        }

        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();

        return view('invoice/pbbkb_pembayaran_setoran_masa', compact('object', 'carabayar', 'jenissetoran', 'data'));
    }

    public function simpan_setoran_pbbkb(Request $request)
    {
        $jenispajak = self::KODEJENISPAJAKSP2D;
        $title = $jenispajak;
        $slug = $jenispajak;
        $object = ref_sp2d_nop($request->nop);
        $msspd = new MSSPD;
        $msspd->sspdid = sequences('SEQ_SSPD');
        $msspd->pajakuserid = $msspd->sspdid;
        $msspd->masapajak = $request->masapajak;
        $msspd->tahunpajak = $request->tahunpajak;
        $msspd->ipaddress = $request->ip();
        $msspd->noobjekpajak = $request->nop;
        if ($msspd->save()) {
            $pokok = 0;
            $bunga = 0;
            $denda = 0;
            $sanksi = 0;
            $jenissetoran = jenisSetoran($jenispajak);
            foreach ($jenissetoran as $jenis) {
                $setoran = 'setoran' . $jenis->jenissetoranid;
                $dsspd = new DSSPD;
                $dsspd->id = sequences('SEQ_SSPD_DETAIL');
                $dsspd->sspdid = $msspd->sspdid;
                $dsspd->jenissetoranid = $jenis->jenissetoranid;
                $dsspd->norekening = $object->kodejenis->kd_rekening;
                $dsspd->jumlah = $request->$setoran;
                $dsspd->save();
                if ($jenis->jenissetoran == 'pokok')
                    $pokok += $dsspd->jumlah;
                if ($jenis->jenissetoran == 'bunga')
                    $bunga += $dsspd->jumlah;
                if ($jenis->jenissetoran == 'denda')
                    $denda += $dsspd->jumlah;
                if ($jenis->jenissetoran == 'sanksi')
                    $sanksi += $dsspd->jumlah;
            }
            $mbayarpajak = new MBayarPajak;
            $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
            $mbayarpajak->kodebayar = kodebayar($jenispajak);
            $mbayarpajak->kode = $msspd->sspdid;
            $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
            $mbayarpajak->userid = auth()->user()->userid;
            $mbayarpajak->carabayarid = $request->bank;
            $mbayarpajak->status = 0;
            $mbayarpajak->sspd_input = 'KDBU';
            if ($mbayarpajak->save()) {
                $dbayarpajak = new DBayarPajak;
                $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
                $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                $dbayarpajak->pajakuserid = auth()->user()->userid;
                $dbayarpajak->nilai = $request->jumlah;
                $dbayarpajak->thnpajak = $request->tahunpajak;
                $dbayarpajak->masapajak = (int) $request->masapajak;
                $dbayarpajak->tanggal = date('Ymd');
                $dbayarpajak->pokok = $pokok;
                $dbayarpajak->bunga = $bunga;
                $dbayarpajak->denda = $denda;
                $dbayarpajak->sanksi = $sanksi;
                $dbayarpajak->nopd = $object->nop;
                $dbayarpajak->npwpd = $object->npwp;
                $dbayarpajak->no_skpd = 0;
                $dbayarpajak->kd_rekening = $object->kodejenis->kd_rekening;
                $dbayarpajak->kd_bunga = $object->kodejenis->kd_bunga;
                $dbayarpajak->kd_denda = $object->kodejenis->kd_denda;
                $dbayarpajak->kd_sanksi = $object->kodejenis->kd_sanksi;
                $dbayarpajak->nama_objek = $object->nama_op;
                $dbayarpajak->alamat_objek = $object->alamat_op;
                if ($dbayarpajak->save()) {
                    // return redirect('/wp/pbbkb/cetak_kodebayar/'.$mbayarpajak->kodebayar);
                    $qrisResponse = null;
                    $pembayarans = null;
                    $this->cetak_kodebayar_pdf($mbayarpajak->kodebayar, $title, $slug, $qrisResponse, $pembayarans);
                    echo "<script>window.close()</script>";
                } else {
                    session()->flash('error', 'Pembayaran PBB-KB gagal.');
                }
            } else {
                session()->flash('error', 'Pembayaran PBB-KB gagal.');
            }
        }
    }

    /**
     * populate data yang akan dikirim ke virtual akun berdasarkan dokumen spek pos v1.2
     */
    private function _processDataVa($item){
        $jenisPajak = JenisPajak::where('jenispajakid', $item['jenispajakid'])->first();
        $result = [
            "kode_payment" => "2000",
            "kode_billing" => $item['kodebayar'],
            "kd_jenis_pajak" => $jenisPajak->pajakrefid,
            "nama_jenis_pajak" => $jenisPajak->jenispajak,
            "tanggal_jatuh_tempo" => $item['jatuh_tempo'],
            "nominal" => (float) $item['nilai'],
            "nop" => $item['jenispajakid'] == JenisPajak::PAT ? $item['nopd'] : str_replace('.','',$item['nopd']),
            "no_skpd" => $item['noskpd']
        ];
        if ($item['berdasarkan'] == 'skpd'){
            $result['kode_payment'] = "3000";
            $result['kode_billing'] = $item['noskpd'];
            if ($item['jenispajakid'] == JenisPajak::PBB){
                $result['kode_payment'] = "1000";
                $result['tahun_pajak'] = $item['tahun_pajak'];
                $result['kode_billing'] = $item['nopd'].$item['tahun_pajak'];
            }
        }

        return $result;
    }

    /**
     * Buat Virtual Account
     */
    public function create_va($int){
        // $this->_validasiCreate($int);

        $response = [
            'status' => false,
            'message' => ["Gagal Menyimpan Virtual Account."]
        ];

        try{
            $result = VirtualAccountHelper::createBilling($int);

            if ($result['error'] == false){
                $history = $this->_getListActiveAndHistory();
                $response = [
                    'status' => true,
                    'message' => 'Virtual Account Berhasil disimpan.',
                    'active' => $history['active'],
                    'history' => $history['history'],
                ];
                session()->flash('success', 'Virtual Account Berhasil disimpan.');
            } else {
                // $response['message']  = $result["response"];
                $response['message']  = 'No VA tidak bisa digunakan, silakan cek apakah anda pernah membuat VA sebelumnya atau data skpd/stpd tidak ditemukan';
                Log::error('Gagal Simpan Virtual Account', $result);
            }
        }catch(Throwable $ex){
            Log::error($ex);
        }

        return json_encode($response);
    }

    /**
     * Validasi data tagihan
     */
    private function _validasiCreate(Request $request){
        $namaBank = $this->_getListBank()->keys()->toArray();
        $listBerdasarkan = array_keys($this->_listBerdasarkan);
        $rules = [
            'bank' => ['required', Rule::in($namaBank)],
            'list' => ['required'],
            'list.*.jenispajakid' => ['required'],
            'list.*.berdasarkan' => ['required', Rule::in($listBerdasarkan)],
            'list.*.noskpd' => ['required_if:type,skpd'],
            'list.*.nopd' => ['required'],
            'list.*.kodebayar' => ['required_if:type,kodebayar'],
            'list.*.jatuh_tempo' => ['required'],
        ];

        $messages = [];
        $attributes = [
            'bank' => 'Bank',
            'list' => 'List Tagihan',
            'list.*.jenispajakid' => 'Jenis Pajak',
            'list.*.berdasarkan' => 'Berdasarkan',
            'list.*.noskpd' => 'No. SKPD/STPD/SPPT',
            'list.*.nopd' => 'NOPD',
            'list.*.kodebayar' => 'Kodebayar',
            'list.*.jatuh_tempo' => 'Tanggal Jatuh Tempo',
        ];

        $validator = Validator::make($request->all(), $rules, $messages,  $attributes);
        if ($validator->fails()) {

            $listErrors = [];
            foreach ($validator->errors()->toArray() as $errors){
                if (count($errors)){
                    foreach ($errors as $err){
                        $listErrors[] = $err.'<br/>';
                    }
                }
            }

            throw new ValidationException($validator, response([
                'status' => false,
                'message' => $listErrors
            ]));
        }
    }

    private function _getListActiveAndHistory(){
        $userId = $this->_getUserId();
        $params = [
            "user_id" => $userId,
        ];
        $response = VirtualAccountHelper::getHistory($params);

        $history = [];
        $active = [
            "dataSet" => [],
            "totalObjek" => 0,
            "maxObjek" => 10,
            "totalTagihan" => 0,
            "noVa" => '',
            "caraBayar" => [],
        ];

        if ($response['error'] == false){
            $history = collect($response['content']->history)->map(function($item){
                return [
                    'id' => $item->id_dat_va,
                    'noVa' => $item->no_va,
                    'namaBank' => $item->nama_bank,
                    'totalObjek' => $item->total_data,
                    'totalTagihan' => $this->_formatCurrency($item->total_tagihan),
                    'tanggalBayar' => isset($item->tanggal_transaksi) ? VirtualAccountHelper::formatTanggalIndo($item->tanggal_transaksi) : '',
                    'channel' => isset($item->terminal_name) ? $item->terminal_name : '',
                    'status' => $item->status,
                    'masaBerlaku' => $item->expired_date,
                    'dataSet' => property_exists($item, 'details_va') ? $this->_parseDetailTagihanVa($item->details_va): [],
                ];
            });

            $tagihanPertama = $history->first();
            if ($tagihanPertama['status'] == self::STATUS_TAGIHAN_BELUM_DIBAYAR){
                $active = array_merge($active, $tagihanPertama);
                $active['caraBayar'] = $this->_getListCaraBayar($active['namaBank']);
            }
        }

        return [
            'history' => $history,
            'active' => $active
        ];
    }

    private function _getListBank(){
        return RefCaraBayar::where(['isparent' => 1, 'isaktif' => 1, 'type' => RefCaraBayar::TYPE_VIRTUAL_ACCOUNT ])->get()->keyBy('unique_key');
    }

    private function _getListCaraBayar($namaBank = null){
        $list = RefCaraBayar::where(['isparent' => 0, 'isaktif' => 1, 'type' => RefCaraBayar::TYPE_VIRTUAL_ACCOUNT ])
            ->with('petunjukBayar')
            ->get();

        $list = $list->map(function($item) {
            $child = $item->petunjukBayar->groupBy('parentid');
            $content = [];
            if ($child->get(""))
                $content = $child->get("")->map(function($item) use ($child) {
                    return [
                        'id' => $item->petunjukbayarid,
                        'name' => $item->deskripsi,
                        'content' => $child->get($item->petunjukbayarid)
                    ];
                });

            return [
                'id' => $item->carabayarid,
                'name' => $item->deskripsi,
                'unique_key' => $item->unique_key,
                'child' => $content,
            ];
        })->groupBy('unique_key');

        if (isset($list[$namaBank])){
            return $list[$namaBank];
        }
        return $list;
    }

    private function _parseDetailTagihanVa($details){
        $allJenisPajak = JenisPajak::all()->mapWithKeys(function($item) {
            return [$item['pajakrefid'] => $item['jenispajakid']];
        });

        return collect($details)->map(function($detail) use ($allJenisPajak) {
            $result =[
                "jenispajakid" => isset($allJenisPajak, $allJenisPajak[$detail->kd_jenis_pajak]) ? $allJenisPajak[$detail->kd_jenis_pajak] : '' ,
                "kodebayar" => empty($detail->kode_bayar) ? '-' : $detail->kode_bayar,
                "nopd" => $detail->nop,
                "jenispajak" => $detail->jenis_pajak,
                "noskpd" => empty($detail->no_skpd) ? '-' : $detail->no_skpd,
                "nilai" => $detail->jumlah_tagihan,
                "jumlah" => $this->_formatCurrency($detail->jumlah_tagihan),
                "status" => $detail->status,
                'berdasarkan' => $detail->jenis_pembayaran == strtoupper(self::JENIS_PEMBAYARAN_KODE_BAYAR) ? self::BERDASARKAN_KODEBAYAR : self::BERDASARKAN_SKPD ,
                "jatuh_tempo" => $detail->tanggal_jatuh_tempo,
            ];

            if (JenisPajak::PBB == $result['jenispajakid'] && self::BERDASARKAN_SKPD == $result['berdasarkan']){
                $tahunPajak = str_replace($detail->nop, '', $detail->kode_billing);
                $result['tahun_pajak'] = $tahunPajak ?? '';
                $result['noskpd'] = $detail->nop.'-'.$result['tahun_pajak'];
            }

            $result['id'] = $this->generateId($result);

            return $result;
        });
    }

    private function _getUserId(){
        return Auth::user()->userid;
    }

    /**
     * Format indonesia currency
     */
    private function _formatCurrency($amount){
        return 'Rp. '.fnumber($amount);
    }

    /**
     * generate key identifier
     */
    private function generateId($params){
        return  $params['jenispajakid'].'-'.$params['nopd'].'-'.$params['kodebayar'].'-'.$params['noskpd'];
    }
}
