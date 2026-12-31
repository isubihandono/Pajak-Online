<?php

namespace App\Http\Controllers\wp\SP2D;

use App\Exports\TemplateExport;
use App\Helpers\HCPHelper;
use App\Helpers\MyHelper;
use App\Http\Controllers\Controller;
use App\Imports\CollectionImport;
use App\Mail\SPTPDOTP;
use App\Model\BillSP2D;
use App\Model\BillSp2dNtpd;
use App\Model\CaraBayar;
use App\Model\Coretax\DatPelayanan;
use App\Model\Coretax\DatPelayananDetail;
use App\Model\Coretax\DatPelayananLampiran;
use App\Model\Coretax\DatPelayananProses;
use App\Model\Coretax\DatPembayaran;
use App\Model\Coretax\DatPenomoran;
use App\Model\Coretax\DatSptpd;
use App\Model\Coretax\DatSptpdDetail;
use App\Model\Coretax\RefJenisPajakDetail;
use App\Model\Coretax\RefJenisPelayananDetail;
use App\Model\Coretax\RefParam;
use App\Model\Coretax\DatDokumen;
use App\Model\DBayarPajak;
use App\Model\DBayarSPTPDSP2D;
use App\Model\DBayarSPTPDSP2DHist;
use App\Model\DSSPD;
use App\Model\Fasilitas;
use App\Model\InfoSPTPDSP2D;
use App\Model\InfoSPTPDSP2DHist;
use App\Model\MBayarPajak;
use App\Model\MSPTPDBulk;
use App\Model\MSPTPDSP2D;
use App\Model\MSPTPDSP2DHist;
use App\Model\MSSPD;
use App\Model\PdkgSPTPDSP2D;
use App\Model\PdkgSPTPDSP2DHist;
use App\Model\PembayaranSP2D;
use App\Model\RefPDKGSPTPD;
use App\Model\RefSP2D;
use App\Model\Coretax\RefTarif;
use App\Model\Coretax\RefTemplateDokumenPel;
use App\Model\SPTPDPetugas;
use App\Model\DBayarSPTPDPenerangan;
use App\Model\DBayarSPTPDPeneranganHist;
use App\Model\Thread;
// model dan helper VA
use App\Model\JenisPajak;
use App\Model\RefCaraBayar;
use App\Model\RefPetunjukBayar;
use App\Helpers\VirtualAccountHelper;
use App\Model\MParameter;
use App\Model\MSPTPDSP2DDraft;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Mail;
use PDF;
use Zip;
use Exception;
use Illuminate\Support\Str;
use DateTime;
use Illuminate\Support\Facades\File;
use ZipArchive;
use App\Model\RefStatusSPTPD;
use Carbon\Carbon;

class SP2DController extends Controller
{
    const STATUS_VERIFIKASI_PETUGAS = 9;
    const STATUS_SUDAH_SELESAI = 4;
    const DEFAULT_NIP_PETUGAS = 'eSP2D';

    const STATUS_DITOLAK_PETUGAS = 3;
    const STATUS_DIBATALKAN_PETUGAS = 5;

    const JENIS_SETORAN_MASA = '90019001';
    const JENIS_SETORAN_PERBAIKAN = '90019008';

    const BERDASARKAN_SKPD = 'skpd';
    const BERDASARKAN_KODEBAYAR = 'kodebayar';
    const STATUS_BLM_TERBAYARKAN = 'Belum Terbayarkan';
    const STATUS_TAGIHAN_BELUM_DIBAYAR = 'Tagihan Belum Dibayar';
    const JENIS_PEMBAYARAN_KODE_BAYAR = 'KODE BAYAR';

    private $slug;
    private $jenispajak;
    private $kodejenispajaksp2d;
    private $kodejenispajakref;

    public function __construct()
    {
        $this->middleware('auth:web');
        $this->slug = request()->segment(2);
        $this->jenispajak = strtoupper($this->slug);
        if ($this->slug == 'hotel') {
            $this->kodejenispajaksp2d = '04';
            $this->kodejenispajakref = '05';
        } else if ($this->slug == 'restoran') {
            $this->kodejenispajaksp2d = '05';
            $this->kodejenispajakref = '06';
        } else if ($this->slug == 'hiburan') {
            $this->kodejenispajaksp2d = '06';
            $this->kodejenispajakref = '07';
        } else if ($this->slug == 'parkir') {
            $this->kodejenispajaksp2d = '11';
            $this->kodejenispajakref = '10';
        } else if ($this->slug == 'penerangan') {
            $this->kodejenispajaksp2d = '08';
            $this->kodejenispajakref = '09';
        } else if ($this->slug == 'pbbkb') {
            $this->kodejenispajaksp2d = '03';
            $this->kodejenispajakref = '03';
        }
    }

    public function index()
    {
        $user = Auth::User();
        $title = $this->jenispajak;
        if ($title == 'HOTEL') {
            $title = 'PBJT JASA PERHOTELAN';
        } elseif ($title == 'RESTORAN'){
            $title = 'PBJT JASA MAKANAN/MINUMAN';
        } elseif ($title == 'HIBURAN'){
            $title = 'PBJT JASA KESENIAN DAN HIBURAN';
        } elseif ($title == 'PARKIR'){
            $title = 'PBJT JASA PARKIR';
        } elseif ($title == 'PENERANGAN'){
            $title = 'PBJT JASA TENAGA LISTRIK';
        }
        else {
            $title = $title;
        }
        $slug = $this->slug;

        $objects = RefSp2d::where('kdjenispajak', $this->kodejenispajakref)
                ->where('no_ktp', $user->nik_npwp_nokehakiman)->get();

        $session_pln = session()->has('pln');
        // return json_encode(auth()->user()->nik_npwp_nokehakiman);
        $pna_list_penerima = DB::select(
            "SELECT
             ROWNUM,
             A.IDLIST,
             B.NAMANEGARA,
             UPPER(A.NAMAPNA) NAMAPNA,
             A.NOIDCARD,
             A.JABATANPNA,
             A.URLPDF
             FROM
             PNA_LIST_PENERIMA A,
             PNA_REF_KDNEGARA B
             WHERE
             A.KDNEGARA = B.KODENEGARA AND A.ISVALID = 'Y'"
        );

        $param = MParameter::where('id', 9)->select('param_name', 'param_value')->first();
        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();

        $stat = ["BLM LUNAS", "SUDAH BAYAR", "INVOICE"];
        $stat_sptpd = RefStatusSPTPD::where('id', '<>', 1)->get();

        return view('wp/sp2d/index', compact('objects', 'user', 'title', 'slug', 'pna_list_penerima', 'session_pln', 'param', 'carabayar', 'stat', 'stat_sptpd'));
    }

    public function kodebayar($nop, $kode)
    {
        $title = $this->jenispajak;
        $slug = $this->slug;
        $object = ref_sp2d($nop);
        $bill_sp2d = bill_sp2d($nop, $kode);
        if (checkmpajak($kode)) {
            // abort(404);
            session()->flash('error', 'Terdapat kesalahan pada Data Kode Bayar');
            return redirect()->back()->withErrors(["Terdapat kesalahan pada Data Kode Bayar"]);
        }

        return view('wp/sp2d/kodebayar', compact('title', 'slug', 'object', 'bill_sp2d'));
    }

    /**
     * Format NOPD SP2D Menyesuaikan dengan data lama
     */
    private function _formatNopSp2d($nop){
        return MyHelper::formatNopSp2dLama($nop);
    }

    public function postDataPembayaran(Request $request, $nop)
    {
        $slug = $this->slug;

        $columns = array(
            0 => 'no',
            1 => 'sspdid',
            2 => 'jenissetoran',
            3 => 'masapajak',
            4 => 'tahunpajak',
            5 => 'jatuh_tempo',
            6 => 'jumlah',
            7 => 'status',
            8 => 'keterangan'
        );

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $search = $request->input('search.value');

        // $nop = $this->_formatNopSp2d($nop);
        $status = "all";
        if(strpos($nop, "|") !== false){
            $expl = explode("|", $nop);
            $status = $expl[1];
            $nop = $expl[0];
        }

        if($nop == "all"){
            $user = Auth::User();
            $getkdobj = RefSp2d::select('nop', 'nopd_new')->where('kdjenispajak', $this->kodejenispajakref)->where('no_ktp', $user->nik_npwp_nokehakiman)->get();
            foreach ($getkdobj as $go) {
                $kdobj[] = $go->nop;
            }
            $pembayarans = PembayaranSP2D::whereIn('kodeobjek', $kdobj);
            // $pembayarans = PembayaranSP2D::join('VW_REF_SP2D', 'VW_SP2D_PEMBAYARAN_ALL.kodeobjek', '=', 'VW_REF_SP2D.nop')->select('VW_SP2D_PEMBAYARAN_ALL.*', 'VW_REF_SP2D.nama_op', 'VW_REF_SP2D.alamat_op')->where([
            //     ['VW_REF_SP2D.no_ktp', '=', $user->nik_npwp_nokehakiman],
            //     ['VW_REF_SP2D.kdjenispajak', '=', $this->kodejenispajakref]
            // ]);
        }else{
            $pembayarans = PembayaranSP2D::where('kodeobjek', $nop);
            // $pembayarans = PembayaranSP2D::join('VW_REF_SP2D', 'VW_SP2D_PEMBAYARAN_ALL.kodeobjek', '=', 'VW_REF_SP2D.nop')->select('VW_SP2D_PEMBAYARAN_ALL.*', 'VW_REF_SP2D.nama_op', 'VW_REF_SP2D.alamat_op')->where('VW_SP2D_PEMBAYARAN_ALL.kodeobjek', $nop);

        }

        if($status != "all"){
            $pembayarans->where("status", $status);
        }

        $totalPembayaran = $pembayarans->count();
        $totalFiltered = $totalPembayaran;

        if (!empty($search)) {
            $pembayarans = $pembayarans
                ->where(function ($query) use ($search) {
                    $query->whereRaw('lower(jenissetoran) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(masapajak) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tahunpajak) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(jatuh_tempo) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(sspdid) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(jumlah) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(status) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(kodebayar) LIKE (?)', "%{$search}%");
                });

            $totalFiltered = $pembayarans->count();
        }

        $pembayarans = $pembayarans
                   ->offset($start)
                    ->limit($limit);

        if ($order == 'no') {
                $pembayarans = $pembayarans
                    ->orderBy('tahunpajak', 'desc')
                    ->orderBy('masapajak', 'desc')
                    ->get();
        } else {
            $pembayarans = $pembayarans
                ->orderBy($order, $dir)
                ->get();
        }
        $data = array();
        if (!empty($pembayarans)) {
            foreach ($pembayarans as $pembayaran) {
                $ref_object = ref_sp2d($pembayaran->kodeobjek);
                $kodebayarHasQoute = '\''.$pembayaran->kodebayar.'\'';
                $jenissetoranHasQoute = '\''.$pembayaran->jenissetoran.'\'';
                $kodeobjekHasQoute = '\''.$pembayaran->kodeobjek.'\'';
                $sspdidHasQoute = '\''.$pembayaran->sspdid.'\'';
                $ntpdHasQoute = '\''.$pembayaran->ntpd.'\'';
                $nestedData['objekpajak'] = '<span class="font-12" title="NOPD">['.$pembayaran->kodeobjek.']</span>
                <br>
                <span class="font-12 font-bold" title="Nama Objek Pajak">'.$ref_object->nama_op.'</span>
                <br>
                <span class="text-light font-10" title="Alamat Objek">'.$ref_object->alamat_op.'</span>';
                $nestedData['sspdid'] = $pembayaran->sspdid;
                $nestedData['jenissetoran'] = $pembayaran->jenissetoran;
                $nestedData['masapajak'] = $pembayaran->masapajak > 0 ? bulan($pembayaran->masapajak) : '';
                $nestedData['tahunpajak'] = $pembayaran->tahunpajak;
                $nestedData['jatuh_tempo'] = fdate($pembayaran->jatuh_tempo);
                $nestedData['jumlah'] = fnumber($pembayaran->jumlah);
                $nestedData['status'] = $pembayaran->status;
                if ($pembayaran->status == "SUDAH BAYAR") {
                    $nestedData['keterangan'] = '<a target="_blank" href="'.url('wp/'.$slug.'/buktibayar/'.$pembayaran->sspdid.'/'.$pembayaran->jenissetoran).'" title="bukti" class="btn btn-block btn-success">BUKTI LUNAS</a>';
                } elseif ($pembayaran->status == 'BLM LUNAS' || $pembayaran->status == "BELUM LUNAS") {
                    $nestedData['keterangan'] = '<a href="/wp/'.$slug.'/kodebayar/'.$pembayaran->kodeobjek.'/'.$pembayaran->sspdid.'" title="bayar" class="btn btn-block btn-primary">BUAT KODE BAYAR</a>';
                 } else {
                    if($pembayaran->carabayarid == '4') {
                        $nestedData['keterangan'] = '<a href="/wp/'.$slug.'/cetak_kodebayar/'. $pembayaran->kodebayar.'" title="cetak kode bayar" class="btn btn-block btn-warning">CETAK KODE BAYAR</a>
                            <a class="btn btn-block btn-primary" onclick="triggerCekNtpdModal('.$kodebayarHasQoute.','.$kodeobjekHasQoute.','.$ntpdHasQoute.','.$jenissetoranHasQoute.','.$pembayaran->masapajak.','.$pembayaran->tahunpajak.','.$pembayaran->jumlah.','.$sspdidHasQoute.')"> CEK NTPD </a>';
                    } else {
                      $nestedData['keterangan'] = '<a href="/wp/'.$slug.'/cetak_kodebayar/'. $pembayaran->kodebayar.'" title="cetak kode bayar" class="btn btn-block btn-warning">CETAK KODE BAYAR</a>';
                      $nestedData['keterangan'] .= '<a href="javascript:;" onclick="batalKodeBayar(`'.$pembayaran->kodebayar.'`)" title="Batalkan Kode Bayar" class="btn btn-block btn-danger">BATALKAN KODE BAYAR</a>';

                    }
                }
                $data[] = $nestedData;
            }
        }

        $jsonData = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPembayaran),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );

        return response()->json($jsonData);
    }

    public function bayar(Request $request, $nop, $kode)
    {
        $title = $this->jenispajak;
        $slug = $this->slug;
        $user = Auth::User();
        $object = ref_sp2d($nop);
        $bill_sp2d = bill_sp2d($nop, $kode);

        if (checkmpajak($kode)) {
            return redirect('404');
        }

        try{
            DB::beginTransaction();
            $mbayarpajak = new MBayarPajak;
            $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
            $mbayarpajak->kodebayar = kodebayar($this->kodejenispajakref);
            $mbayarpajak->kode = $kode;
            $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
            $mbayarpajak->userid = $user->userid;
            $mbayarpajak->carabayarid = $request->bank;
            $mbayarpajak->status = 0;
            $mbayarpajak->sspd_input = 'WP';

            $success = $mbayarpajak->save();

            if ($success) {
                $total = $bill_sp2d->pokok + $bill_sp2d->bunga + $bill_sp2d->denda + $bill_sp2d->kenaikan;
                $dbayarpajak = new DBayarPajak;
                $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
                $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                $dbayarpajak->pajakuserid = $user->userid;
                $dbayarpajak->nilai = $total;
                $dbayarpajak->thnpajak = $bill_sp2d->pembayaranSP2D->tahunpajak;
                $dbayarpajak->masapajak = $bill_sp2d->pembayaranSP2D->masapajak;
                $dbayarpajak->tanggal = date('Ymd');
                $dbayarpajak->pokok = $bill_sp2d->pokok;
                $dbayarpajak->bunga = $bill_sp2d->bunga;
                $dbayarpajak->denda = $bill_sp2d->denda;
                $dbayarpajak->sanksi = $bill_sp2d->kenaikan;
                $dbayarpajak->nopd = $nop;
                $dbayarpajak->npwpd = $object->npwp;
                $dbayarpajak->no_skpd = $kode;
                $dbayarpajak->kd_rekening = $object->kodejenis->kd_rekening;
                $dbayarpajak->kd_bunga = $object->kodejenis->kd_bunga;
                $dbayarpajak->kd_denda = $object->kodejenis->kd_denda;
                $dbayarpajak->kd_sanksi = $object->kodejenis->kd_sanksi;
                $dbayarpajak->nama_objek = $object->nama_op;
                $dbayarpajak->alamat_objek = $object->alamat_op;

                $success = $success && $dbayarpajak->save();
            }

            if ($success){
                DB::commit();
                return redirect('wp/' . $slug . '/cetak_kodebayar/' . $mbayarpajak->kodebayar);
            } else {
                throw new Exception("Gagal Simpan Setoran Masa");
            }
        } catch (Exception $ex){
            session()->flash('error', 'Pembayaran ' . $title . ' gagal.');
            Log::error($ex, ['context' => 'input-setma-sp2d', 'nop' => $nop]);
            DB::rollBack();
        }
    }

    public function getCetakKodebayar($kodebayar, $isPdf = false)
    {
        $title = $this->jenispajak;
        $slug = $this->slug;
        $is_pln = false;
        $mbayarpajak = MBayarPajak::where('kodebayar', $kodebayar)->first();
        if (!$mbayarpajak) {
            abort(404);
        }

        $object = ref_sp2d($mbayarpajak->dbayarpajak->nopd);

        if ($slug == "penerangan") {
            $is_pln = true;
        }

        $check_jenis_setoran = PembayaranSP2D::where('sspdid', $mbayarpajak->kode)->first();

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
            if(empty($history_va['dataSet'])){
                $history_va = $this->_getListActiveAndHistory()['history'][0] ?? null;
            }

            if (!empty($history_va['dataSet']) && ($mbayarpajak->kodebayar == $history_va['dataSet'][0]['kodebayar'])) {
                $history_va['noVa'];
            } else {
                $history_va['noVa'] = $history_va['noVa'] ?? '-';
            }
            $adminFee = config('bprd.bayar.va.adminfee');
        } elseif($mbayarpajak->carabayarid == 83) {
            $dbayarpajak = DBayarPajak::where('bayarpajakid', $mbayarpajak->bayarpajakid)->first();
            $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$mbayarpajak->kodebayar;$dbayarpajak->thnpajak' ORDER BY CREATED_DT DESC");
            $dataWp= Auth::user();
            $qrisResponse = json_decode($qrisData[0]->qris_result, true);


            $pembayarans = null;
            $history_va['noVa'] = '-';
            $pdf = PDF::loadView('wp.global.invoice_pdf', compact('title', 'object', 'mbayarpajak', 'history_va', 'qrisResponse', 'pembayarans'));
            return $pdf->stream('invoice_pdf.pdf');
        }
        else {
            $history_va['noVa'] = '-';
        }

        if ($isPdf){
            if($mbayarpajak->carabayarid == 84) {
                $pdf = PDF::loadView('wp/sp2d/cetak_kodebayar_print_to_pdf', compact('title', 'object', 'mbayarpajak', 'is_pln', 'petunjukbayarvirtual1', 'petunjukbayarvirtual2', 'petunjukbayarvirtual3', 'petunjukbayarvirtual4', 'petunjukbayarvirtual5', 'petunjukbayarvirtual6', 'petunjukbayarvirtual7', 'petunjukbayarvirtual8', 'carabayar1', 'carabayar2', 'carabayar3', 'carabayar4', 'carabayar5', 'carabayar6', 'carabayar7', 'carabayar8', 'history_va', 'check_jenis_setoran', 'slug', 'adminFee'));
            } else {
                $pdf = PDF::loadView('wp/sp2d/cetak_kodebayar_print_to_pdf', compact('title', 'object', 'mbayarpajak','check_jenis_setoran', 'slug', 'is_pln', 'history_va'));
            }
            return $pdf->stream('cetak_kodebayar_print_to_pdf.pdf');
        }

        if($mbayarpajak->carabayarid == 84) {
            return view('wp.sp2d.cetak_kodebayar_print', compact('title', 'slug', 'object', 'mbayarpajak', 'check_jenis_setoran', 'is_pln', 'petunjukbayarvirtual1', 'petunjukbayarvirtual2', 'petunjukbayarvirtual3', 'petunjukbayarvirtual4', 'petunjukbayarvirtual5', 'petunjukbayarvirtual6', 'petunjukbayarvirtual7', 'petunjukbayarvirtual8', 'carabayar1', 'carabayar2', 'carabayar3', 'carabayar4', 'carabayar5', 'carabayar6', 'carabayar7', 'carabayar8', 'history_va', 'adminFee'));
        }

        return view('wp.sp2d.cetak_kodebayar_print', compact('title', 'slug', 'object', 'mbayarpajak', 'check_jenis_setoran', 'is_pln', 'history_va'));
    }

    public function getCetakKodebayarPdf($kodebayar){
        return $this->getCetakKodebayar($kodebayar, true);
    }

    public function getDetail(Request $request){

        $objects = ref_sp2d($request->nop);

        return json_encode($objects);
    }

    public function getInputSetoranMasa($nop)
    {
        $url = request()->segment(2);
        if ($nop == 'all'){
            session()->flash('error', 'Silahkan Pilih Objek Pajak Terlebih dahulu');
            return redirect()->back()->withErrors(['Silahkan Pilih Objek Pajak Terlebih dahulu']);
        }

        $object = ref_sp2d($nop);
        $duedate = true;

        // if ($this->slug == "penerangan") {
        //     if (date('d') > 30) {
        //         $workDay = checkHolidayDate(date('30mY'));
        //         if (date('Y-m-d') > $workDay) {
        //             $duedate = true;
        //         }
        //     }
        // } else {
        //     if (date('d') > 15) {
        //         $workDay = checkHolidayDate(date('15mY'));
        //         if (date('Y-m-d') > $workDay) {
        //             $duedate = true;
        //         }
        //     }
        // }
        $dataInterest = DB::connection('coretax')
        ->table('ref_bunga')
        ->where('tp_bunga', '01')
        ->get();
        $jenissetoran = jenisSetoran($this->kodejenispajakref);

        return view('wp/sp2d/page_input_setoran_masa', compact('object', 'url', 'duedate', 'jenissetoran', 'dataInterest'));
    }

    public function cekHariLibur(Request $request)
    {
        try {
            $date = $request->date;

            $timestamp = intval($date) / 1000;

            $dateObject = new DateTime();
            $dateObject->setTimestamp($timestamp);

            $formattedDate = $dateObject->format('Y-m-d');
            $datetest = $formattedDate;
            $hariLibur = DB::select("SELECT * FROM SPOPD.HARI_KERJA@DBLINK_POS WHERE TANGGAL = TO_DATE(:formattedDate, 'YYYY-MM-DD')", ['formattedDate' => $formattedDate]);

            if (count($hariLibur) > 0) {
                // Jika tanggal adalah hari libur, maka kembalikan nilai 0
                return 0;
            } else {
                // Jika bukan hari libur, hitung jumlah hari hingga hari kerja berikutnya
                $stop = false;
                $countHari = 1;

                while (!$stop) {
                    $dateObject->modify('+1 day');
                    $formattedDate = $dateObject->format('Y-m-d');
                    $hariLibur = DB::select("SELECT * FROM SPOPD.HARI_KERJA@DBLINK_POS WHERE TANGGAL = TO_DATE(:formattedDate, 'YYYY-MM-DD')", ['formattedDate' => $formattedDate]);

                    if (count($hariLibur) > 0) {
                        $stop = true;
                    } else {
                        $countHari++;
                    }
                }
                return $countHari;
            }

        } catch (\Exception $e) {
            // dd($e->getMessage());
        }
    }

    public function cekInterest(Request $request){
        $dateWithoutTimeZone = preg_replace('/\(.*\)/', '', $request->tanggal);
        $dateObject = new DateTime($dateWithoutTimeZone);
        $year = $dateObject->format('Y');
        $month = $dateObject->format('m');
        $month = $month - 1;
        $day = $dateObject->format('d');

        $formattedDate = "{$year}-{$month}-{$day}";
        $interest = getPersentaseBunga($formattedDate, $request->tipeBunga);
        return $interest;
    }


    public function postInputSetoranMasa(Request $request)
    {
        $title = $this->jenispajak;
        $slug = $this->slug;
        $object = ref_sp2d($request->nop);
        // return json_encode($object);
        //cek exist on draft
        $exist = DB::table('VW_SP2D_PEMBAYARAN_ALL')->where([
            ['tahunpajak', '=', $request->tahunpajak],
            ['masapajak', '=', $request->masapajak],
            ['kodeobjek', '=', $request->nop],
            ['status', '=', 'INVOICE']
        ])->first();

        if (($object->sifat_objek == '6006001') && (!empty($exist))) {
            session()->flash('error', "NOPD ".$request->nop." Masa Pajak [".$request->tahunpajak."-".$request->masapajak."] Sudah Membuat Kode Bayar (".$exist->kodebayar.") dan Belum Di Bayar");
            return redirect()->back()->withErrors(["NOPD ".$request->nop." Masa Pajak [".$request->tahunpajak."-".$request->masapajak."] Sudah Membuat Kode Bayar (".$exist->kodebayar.") dan Belum Di Bayar"]);
        }

        $object = ref_sp2d($request->nop);
        $jenissetoran = jenisSetoran($this->kodejenispajakref);

        //cek exist pembayaran


        $data['masapajak'] = $request->masapajak;
        $data['tahunpajak'] = $request->tahunpajak;
        $data['jumlah'] = preg_replace("/[^0-9]/", "", $request->jumlah);
        $data['terbilang'] = terbilang($data['jumlah']);
        foreach ($jenissetoran as $jenis) {
            $setoran = 'setoran' . $jenis->jenissetoranid;
            $data['setoran' . $jenis->jenissetoranid] = preg_replace("/[^0-9]/", "", $request->$setoran);
        }

        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();

        return view('wp/sp2d/page_pembayaran_setoran_masa', compact('object', 'title', 'slug', 'carabayar', 'jenissetoran', 'data'));
    }

    public function postSimpanInputSetoranMasa(Request $request)
    {
        $nop = $this->_formatNopSp2d($request->nop);

        $title = $this->jenispajak;
        $slug = $this->slug;
        $user = Auth::User();
        $object = ref_sp2d($request->nop);
        $env = config('app.env');
        try{
            DB::beginTransaction();
            $msspd = new MSSPD;
            $msspd->sspdid = sequences('SEQ_SSPD');
            $msspd->pajakuserid = $msspd->sspdid;
            $msspd->masapajak = $request->masapajak;
            $msspd->tahunpajak = $request->tahunpajak;
            $msspd->ipaddress = $request->ip();
            $msspd->noobjekpajak = $request->nop;
            $success = $msspd->save();

            if ($success) {
                $pokok = 0;
                $bunga = 0;
                $denda = 0;
                $sanksi = 0;
                $jenissetoran = jenisSetoran($this->kodejenispajakref);
                foreach ($jenissetoran as $jenis) {
                    $setoran = 'setoran' . $jenis->jenissetoranid;
                    $dsspd = new DSSPD;
                    $dsspd->id = sequences('SEQ_SSPD_DETAIL');
                    $dsspd->sspdid = $msspd->sspdid;
                    $dsspd->jenissetoranid = $jenis->jenissetoranid;
                    $dsspd->norekening = $object->kodejenis->kd_rekening;
                    $dsspd->jumlah = $request->$setoran;
                    $success = $success && $dsspd->save();
                    if ($jenis->jenissetoran == 'pokok') {
                        $pokok += $dsspd->jumlah;
                    }

                    if ($jenis->jenissetoran == 'bunga') {
                        $bunga += $dsspd->jumlah;
                    }

                    if ($jenis->jenissetoran == 'denda') {
                        $denda += $dsspd->jumlah;
                    }

                    if ($jenis->jenissetoran == 'sanksi') {
                        $sanksi += $dsspd->jumlah;
                    }
                }

                $mbayarpajak = new MBayarPajak;
                $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
                $mbayarpajak->kodebayar = kodebayar($this->kodejenispajakref);
                $mbayarpajak->kode = $msspd->sspdid;
                $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
                $mbayarpajak->userid = $user->userid;
                $mbayarpajak->carabayarid = $request->bank;
                if($request->bank == 84 || $request->bank == 83) {
                    $mbayarpajak->status = 3;
                } else {
                    $mbayarpajak->status = 0;
                }
                $mbayarpajak->sspd_input = 'WP';
                $success = $success && $mbayarpajak->save();

                if ($success) {
                    $dbayarpajak = new DBayarPajak;
                    $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
                    $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                    $dbayarpajak->pajakuserid = $user->userid;
                    $dbayarpajak->nilai = $request->jumlah;
                    $dbayarpajak->thnpajak = $request->tahunpajak;
                    $dbayarpajak->masapajak = $request->masapajak;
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
                    $success = $success && $dbayarpajak->save();
                }
            }

            if ($success) {
                if($request->bank == 84) {
                        if(!empty($object)) {
                            $tanggal = date("Y-m-d");
                            $tgl_jth_tempo = date('Y-m-d', strtotime('+14 day', strtotime($tanggal)));
                            $no_skpd = '';

                            // DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                            // (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                            // [$mbayarpajak->kodebayar, substr($object->nama_op, 0, 30), $tgl_jth_tempo, intval($request->jumlah), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($object->alamat_op, 0, 45), $dbayarpajak->pokok, $dbayarpajak->bunga, $dbayarpajak->denda, $dbayarpajak->sanksi, str_replace(".", "", $object->npwp), str_replace(".", "", $dbayarpajak->nopd), $no_skpd, $dbayarpajak->thnpajak, $dbayarpajak->masapajak]);

                            if($env == 'production' || $env == 'staging') {
                                DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                                (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak)
                                VALUES
                                (:kode_bayar, :nm_wp, :tgl_jatuh_tempo, :pajak_yg_harus_dibayar, :kd_rekening, :kd_sanksi, :kd_bunga, :kd_denda, :alamat_wp, :nilai_pokok, :nilai_bunga, :nilai_denda, :nilai_sanksi, :npwpd, :nopd, :no_skpd, :thnpajak, :masapajak)',
                                [
                                    ':kode_bayar' => $mbayarpajak->kodebayar,
                                    ':nm_wp' => substr($object->nama_op, 0, 30),
                                    ':tgl_jatuh_tempo' => $tgl_jth_tempo,
                                    ':pajak_yg_harus_dibayar' => intval($request->jumlah),
                                    ':kd_rekening' => $dbayarpajak->kd_rekening,
                                    ':kd_sanksi' => $dbayarpajak->kd_sanksi,
                                    ':kd_bunga' => $dbayarpajak->kd_bunga,
                                    ':kd_denda' => $dbayarpajak->kd_denda,
                                    ':alamat_wp' => substr($object->alamat_op, 0, 45),
                                    ':nilai_pokok' => $dbayarpajak->pokok,
                                    ':nilai_bunga' => $dbayarpajak->bunga,
                                    ':nilai_denda' => $dbayarpajak->denda,
                                    ':nilai_sanksi' => $dbayarpajak->sanksi,
                                    ':npwpd' => str_replace(".", "", $object->npwp),
                                    ':nopd' => str_replace(".", "", $dbayarpajak->nopd),
                                    ':no_skpd' => $no_skpd,
                                    ':thnpajak' => $dbayarpajak->thnpajak,
                                    ':masapajak' => $dbayarpajak->masapajak
                                ]);
                            } else {
                                DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_SPOPD_DEV.BAPENDA.JAKARTA.GO.ID
                                (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                                [$mbayarpajak->kodebayar, substr($object->nama_op, 0, 30), $tgl_jth_tempo, intval($request->jumlah), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($object->alamat_op, 0, 45), $dbayarpajak->pokok, $dbayarpajak->bunga, $dbayarpajak->denda, $dbayarpajak->sanksi, str_replace(".", "", $object->npwp), str_replace(".", "", $dbayarpajak->nopd), $no_skpd, $dbayarpajak->thnpajak, $dbayarpajak->masapajak]);
                            }

                            $int = array(
                                "nama_bank" => 'DKI',
                                "tanggal_request" => date("Y-m-d"),
                                "user_id" => $this->_getUserId(),
                                "total_amount" => intval($request->jumlah),
                                "data_billing" => [[
                                    "kode_payment" => "2000",
                                    "kode_billing" => $mbayarpajak->kodebayar,
                                    "kd_jenis_pajak" => $this->kodejenispajakref,
                                    "nama_jenis_pajak" => $object->jenis_pajak,
                                    "tanggal_jatuh_tempo" => $tgl_jth_tempo,
                                    "nominal" => intval($request->jumlah),
                                    "nop" => str_replace(".", "", $object->nop),
                                    "no_skpd" => $no_skpd
                                ]]
                            );
                            $res = $this->create_va($int);
                        } else {
                            return redirect('wp/' .$slug. '')->withErrors(["generate_fail" => "generate nomor virtual account gagal"]);
                        }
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
                                ':nilai_pokok' => $dbayarpajak->pokok,
                                ':nilai_bunga' => $dbayarpajak->bunga,
                                ':nilai_denda' => $dbayarpajak->denda,
                                ':nilai_sanksi' => $dbayarpajak->sanksi,
                                ':npwpd' => str_replace(".", "", $object->npwp),
                                ':nopd' => str_replace(".", "", $dbayarpajak->nopd),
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
                        // if(($penjumlahan+$adminFee) <= $limitQris) {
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
                                    DB::commit();
                                    $qrisResponse = $qrisResponse;
                                    $pembayarans = $pembayarans;
                                    $history_va['noVa'] = '-';
                                    $pdf = PDF::loadView('wp.global.invoice_pdf', compact('title', 'object', 'mbayarpajak', 'history_va', 'qrisResponse', 'pembayarans'));
                                    return $pdf->stream('invoice_pdf.pdf');
                                } else {
                                    Log::info('Gagal Generate QRIS');
                                    Log::info($qrisResponse["39"]);
                                    $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                                    $mbayarpajak->kodebayar);
                                    if($hapus){
                                        return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran 1"]);
                                    } else {
                                        return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran 2"]);
                                    }
                                }
                            } else {
                                $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                                    $mbayarpajak->kodebayar);
                                if($hapus){
                                    return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran 3"]);
                                } else {
                                    return redirect('/esppt/invoice')->withInput(['tab' => 'kode_bayar'])->withErrors(["generate_fail" => "Kode Bayar  Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran 4"]);
                                }
                            }
                        }
                    }

                //menyimpan ke draft utk npwpd terkeculaikan
                $includeBulking = MParameter::where('id', 9)->first();
                if (!empty($includeBulking) && ($includeBulking->param_value == $object->npwp) && ($object->sifat_objek == '6006001')) {
                    $msptpdsp2ddraft = new MSPTPDSP2DDraft;
                    // $msptpdsp2ddraft->id = sequences('SEQ_M_SPTPD_DRAFT');
                    $msptpdsp2ddraft->npwpd = $object->npwp;
                    $msptpdsp2ddraft->jenispajak = $this->kodejenispajakref;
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
                DB::commit();
                return redirect('wp/' . $slug . '/cetak_kodebayar/' . $mbayarpajak->kodebayar);
            } else {
                throw new Exception("Pembayaran $title gagal.");
            }

        }catch(Exception $ex){
            DB::rollBack();
            Log::error($ex);
            session()->flash('error', 'Pembayaran ' . $title . ' gagal.');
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

    public function getBuktibayar($kode, $jenissetoran)
    {
        $buktibayar = BillSP2D::where('kode', $kode)->where('jenis', $jenissetoran)->first();
        if (!$buktibayar) {
            abort(404);
        }

        $object = ref_sp2d($buktibayar->kodeobjek);
        if ($buktibayar->i_skpd == 0) {
            $periode = trim($buktibayar->periode, 'B');
            $tahun = substr($periode, 0, 4);
            $bulan = substr($periode, 4, 6);
            $dataNTPD = BillSp2dNtpd::where('nopd', $buktibayar->kodeobjek)->where('jenis', $buktibayar->jenis)->where('bulan', $bulan)->where('tahun_pajak', $tahun)->get();
            $pdf = PDF::loadView('wp.sp2d.bukti_pembayaran_pdf', compact('buktibayar', 'object', 'tahun', 'bulan', 'dataNTPD'));

        } else {
            $dataNTPD = BillSp2dNtpd::where('no_ketetapan', $buktibayar->kode)->get();
            $pdf = PDF::loadView('wp.sp2d.bukti_pembayaran_pdf', compact('buktibayar', 'object', 'dataNTPD'));
        }

        return $pdf->stream('bukti_pembayaran.pdf');
    }

    public function getDataTablePelaporan(Request $request, $nop)
    {
        // $nop = $this->_formatNopSp2d($nop);
        $slug = $this->slug;
        $user = Auth::User();

        $columns = array(
            0 => 'no',
            1 => 'tglentri',
            2 => 'nopd',
            3 => 'masapajak',
            4 => 'tahunpajak',
            5 => 'status',
            6 => 'keterangan',
        );
        $status = "all";
        if(strpos($nop, "|") !== false){
            $expl = explode("|", $nop);
            $status = $expl[1];
            $nop = $expl[0];
        }
        // return json_encode($nop);
        $nop = $this->_formatNopSp2d($nop);
        if($nop == "all"){
            $getkdobj = RefSp2d::select('nop')->where('kdjenispajak', $this->kodejenispajakref)->where('no_ktp', $user->nik_npwp_nokehakiman)->get();
            foreach ($getkdobj as $go) {
                $kdobj[] = $this->_formatNopSp2d($go->nop);
            }
            $model = MSPTPDSP2D::whereIn('nopd', $kdobj);
        }else{
            $model = MSPTPDSP2D::where('nopd', $nop);
        }
        // return json_encode($status);
        if($status != "all"){
            $model->where("status", $status);
        }

        $totalPelaporan = $model->count();
        $totalFiltered = $totalPelaporan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $search = $request->input('search.value');

        if (empty($search)) {
            if ($order == 'no') {
                $pelaporans = $model
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy('tglentri', 'desc')
                    ->orderBy('tahunpajak', 'desc')
                    ->orderBy('masapajak', 'desc')
                    ->get();
            } else {
                $pelaporans = $model
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();
            }
        } else {
            $pelaporan = $model
                ->where(function ($query) use ($search) {
                    $query->whereRaw('lower(tglentri) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(nopd) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(masapajak) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tahunpajak) LIKE (?)', "%{$search}%");
                });

            $totalFiltered = $pelaporan->count();

            if ($order == 'no') {
                $pelaporans = $pelaporan
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy('tahunpajak', 'desc')
                    ->orderBy('masapajak', 'desc')
                    ->get();
            } else {
                $pelaporans = $pelaporan
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();
            }
        }

        $data = array();
        if (!empty($pelaporans)) {
            $pelayananCoretax = DatPelayanan::whereIn('id_pelayanan', $pelaporans->pluck('id_pelayanan_coretax'))->get();
            foreach ($pelaporans as $pelaporan) {
                $pelaporan = $this->_checkStatusPelayananCoretax($pelaporan, $pelayananCoretax);

                $nestedData['tglentri'] = $pelaporan->tglentri;
                $nestedData['nopd'] = $pelaporan->nopd;
                $nestedData['masapajak'] = bulan($pelaporan->masapajak);
                $nestedData['tahunpajak'] = $pelaporan->tahunpajak;
                $nestedData['status'] = $pelaporan->statusPelaporan ? $pelaporan->statusPelaporan->keterangan : '';
                $nestedData['keterangan'] = '<div id="loader' . $pelaporan->id . '" style="display: none;">
                                    <img src="' . asset('images/loads.gif') . '">
                                </div>
                                <div id="action' . $pelaporan->id . '">
                                <a href="javascript:void(0)" onclick="detailPelaporan(' . $pelaporan->id . ');" title="Detail Pelaporan"><i class="glyphicon glyphicon-th-list"></i></a>';
                // if ($pelaporan->status == 2) {
                //     $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="kirimBerkas('.$pelaporan->id.');" title="Kirim Berkas"><i class="glyphicon glyphicon-ok"></i></a>';
                // }
                if ($pelaporan->status == 0) {
                    $param = MParameter::where('id', 9)->select('param_name', 'param_value')->first();
                    if($param->param_value == $user->nik_npwp_nokehakiman ){
                        $ac  ="ubahDraftPelaporan('" . $pelaporan->nopd . "');";
                        $tl = "Ubah Data Pelaporan";
                        $ic = "glyphicon-edit";
                    }else{
                        $ac = "kirimPelaporan(" . $pelaporan->id . ");";
                        $tl = "Kirim Data Pelaporan";
                        $ic = "glyphicon-send";
                    }
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="'.$ac.'" title="'.$tl.'"><i class="glyphicon '.$ic.'"></i></a>';
                }
                if ($pelaporan->status == 3) {
                    // $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="kirimBerkas(' . $pelaporan->id . ');" title="Kirim Berkas"><i class="glyphicon glyphicon-ok"></i></a>&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Detail Info" onclick="detail_info(\'' . $pelaporan->id . '\')"><i class="glyphicon glyphicon-envelope"></i></a>';
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Detail Info" onclick="detail_info(\'' . $pelaporan->id . '\')"><i class="glyphicon glyphicon-envelope"></i></a>';
					//$nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $pelaporan->id . ', \' pelaporan sptpd\')"><i class="glyphicon glyphicon-comment"></i></a>';
                }
                if ($pelaporan->status == 2) {
					$nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $pelaporan->id . ', \' pelaporan sptpd\')"><i class="glyphicon glyphicon-comment"></i></a>';
                }
                if ($pelaporan->status == 1) {
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="kirimUlangKode(' . $pelaporan->id . ');" title="Kirim Ulang Kode Verifikasi"><i class="glyphicon glyphicon-repeat"></i></a>';
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="inputKode(' . $pelaporan->id . ');" title="Input Kode Verifikasi"><i class="glyphicon glyphicon-open"></i></a>';
                }
                if (in_array($pelaporan->status, [0, 3])) {
                    if ($pelaporan->id_pelayanan_coretax != null){
                        $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url('wp/' . $slug . '/edit_pelaporan/' . $pelaporan->id) . '"  title="Edit Pelaporan"><i class="glyphicon glyphicon-edit"></i></a>';
                    }
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)"  title="Hapus Pelaporan" onclick="hapusPelaporan(' . $pelaporan->id . ');"><i class="glyphicon glyphicon-trash"></i></a>';
                }

                if ($pelaporan->status == self::STATUS_VERIFIKASI_PETUGAS){
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url('wp/' . $slug . '/edit_pelaporan/' . $pelaporan->id) . '"  title="Edit Pelaporan"><i class="glyphicon glyphicon-edit"></i></a>';
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)"  title="Hapus Pelaporan" onclick="hapusPelaporan(' . $pelaporan->id . ');"><i class="glyphicon glyphicon-trash"></i></a>';
                }


                if ($pelaporan->status == 4) {
                    if ($pelaporan->id_pelayanan_coretax != null){
                        $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url('wp/' . $slug . '/cetak_tandaterima_sptpd/' . $pelaporan->id) . '"  title="Cetak Tanda Terima SPTPD" target="_blank"><i class="glyphicon glyphicon-floppy-save"></i></a>';
                    }
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url('wp/' . $slug . '/cetak_pelaporan_sptpd/' . $pelaporan->id) . '"  title="Cetak SPTPD" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
                }


                $nestedData['keterangan'] .= '</div>';

                $data[] = $nestedData;
            }
        }

        $jsonData = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPelaporan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );

        return response()->json($jsonData);
    }

    public function kirim_berkas_pelaporan($id)
    {
        $msptpdsp2d = MSPTPDSP2D::findOrFail($id);
        $object = ref_sp2d($msptpdsp2d->nopd);
        $msptpdsp2d->status = 2;
        $msptpdsp2d->save();

        return json_encode([
            "message" => "sukses kirim!",
        ]);
    }

    public function kirim_data_pelaporan($id)
    {
        $msptpdsp2d = MSPTPDSP2D::findOrFail($id);
        $object = ref_sp2d($msptpdsp2d->nopd);
        $msptpdsp2d->status = 1;
        $msptpdsp2d->tglpelaporan = date('Y-m-d H:i:s');
        $msptpdsp2d->tglkirimkode = date('Y-m-d H:i:s');
        $msptpdsp2d->kodeverifikasi = generateKodeVerifikasi(5);
        $msptpdsp2d->save();

        $message = "
        Kode Verifikasi untuk SPTPD ".refJenisPajakSP2D($msptpdsp2d->jenispajak)." Anda dengan NOP $msptpdsp2d->nopd, Nama Objek ".$msptpdsp2d->refSP2D->nama_op." yang beralamat di ".$msptpdsp2d->refSP2D->alamat_op." Periode Bulan bulan($msptpdsp2d->masapajak) Tahun $msptpdsp2d->tahunpajak adalah <br><br><strong>$msptpdsp2d->kodeverifikasi</strong><br><br>Silahkan input kode ini di menu pelaporan.<br>
        Kode ini berlaku selama 5 menit setelah $msptpdsp2d->tglkirimkode
        <br /><br />
        Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.";
        Thread::generateMessageBySystem($message);
        $user = Auth::User();
        Mail::to($user->alamatemail)->send(new SPTPDOTP($msptpdsp2d));

        return json_encode([
            "message" => "Kode Verifikasi sudah dikirim, silahkan cek email Anda!",
        ]);
    }

    public function kirim_ulang_kode_pelaporan($id)
    {
        $msptpdsp2d = MSPTPDSP2D::findOrFail($id);
        $object = ref_sp2d($msptpdsp2d->nopd);
        $msptpdsp2d->tglkirimkode = date('Y-m-d H:i:s');
        $msptpdsp2d->kodeverifikasi = generateKodeVerifikasi(5);
        $msptpdsp2d->save();
        $user = Auth::User();

        $message = "
        Kode Verifikasi untuk SPTPD ".refJenisPajakSP2D($msptpdsp2d->jenispajak)." Anda dengan NOP $msptpdsp2d->nopd, Nama Objek ".$msptpdsp2d->refSP2D->nama_op." yang beralamat di ".$msptpdsp2d->refSP2D->alamat_op." Periode Bulan bulan($msptpdsp2d->masapajak) Tahun $msptpdsp2d->tahunpajak adalah <br><br><strong>$msptpdsp2d->kodeverifikasi</strong><br><br>Silahkan input kode ini di menu pelaporan.<br>
        Kode ini berlaku selama 5 menit setelah $msptpdsp2d->tglkirimkode
        <br /><br />
        Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.";
        Thread::generateMessageBySystem($message);
        Mail::to($user->alamatemail)->send(new SPTPDOTP($msptpdsp2d));

        return json_encode([
            "message" => "Kode Verifikasi sudah dikirim, silahkan cek email Anda!",
        ]);
    }

    public function input_kode_verifikasi_pelaporan(Request $request, $id)
    {
        $msptpdsp2d = MSPTPDSP2D::where('id', $id)->where('kodeverifikasi', $request->kodeverifikasi)->first();
        if ($msptpdsp2d) {
            $object = ref_sp2d($msptpdsp2d->nopd);
            $expired = strtotime("+5 minutes", strtotime($msptpdsp2d->tglkirimkode));
            $now = strtotime(date('Y-m-d H:i:s'));
            if ($now > $expired) {
                $data['status'] = 'error';
                $data['message'] = 'Kode sudah tidak berlaku! Silahkan kirim ulang Kode Verifikasi!';
            } else {
                $data['status'] = 'success';
                $data['message'] = 'Berhasil! SPTPD Akan diverifikasi oleh Petugas!';
                $msptpdsp2d->status = 2;
                $msptpdsp2d->save();
            }
        } else {
            $data['status'] = 'error';
            $data['message'] = 'Kode Verifikasi anda tidak cocok!';
        }

        return json_encode($data);
    }


    private function _checkStatusPelayananCoretax($msptpdsp2d, $pelayananCoretax = null){
        // Handle Semua Pembatalan Coretax
        if ($msptpdsp2d->id_pelayanan_coretax != null && $pelayananCoretax != null){
            $pelayanan = $pelayananCoretax->firstWhere('id_pelayanan', $msptpdsp2d->id_pelayanan_coretax);
            if ($pelayanan && $this->_isPelayananDibatalkan($pelayanan)){
                $msptpdsp2d->status = self::STATUS_DIBATALKAN_PETUGAS;
                $msptpdsp2d->save();
            }
        }

        // Handle Pelayanan Ditolak dan Selesai
        if ($msptpdsp2d->status == self::STATUS_VERIFIKASI_PETUGAS){
            $pelayanan = $this->_getPelayanan($msptpdsp2d->id_pelayanan_coretax);
            if ($this->_isPelayananSelesai($pelayanan)){
                $msptpdsp2d->status = self::STATUS_SUDAH_SELESAI;
                $msptpdsp2d->save();
            }
            if ($this->_isPelayananDitolak($pelayanan)){
                $msptpdsp2d->status = self::STATUS_DITOLAK_PETUGAS;
                $msptpdsp2d->save();
            }
        }

        return $msptpdsp2d;
    }

    // Cek jika sudah ada pelayanan coretax
    private function _isPelayananCoretax($msptpdsp2d){
        if ($msptpdsp2d->id_pelayanan_coretax !== null){
            $this->_checkStatusPelayananCoretax($msptpdsp2d);
            return true;
        }
        return false;
    }

    private function _isSptpdSelesai($msptpdsp2d){
        return $msptpdsp2d->status == self::STATUS_SUDAH_SELESAI;
    }

    // Detail Informasi Pelaporan Lama
    private function _pelaporanLama($msptpdsp2d){
        $id = $msptpdsp2d->id;

        $user = Auth::User();

        $object = ref_sp2d($msptpdsp2d->nopd);
        $msptpdsp2d->pajakterutang = fnumber(($msptpdsp2d->dpp * $object->tarifpajak->tarifpajak / 100));
        $msptpdsp2d->dpp = fnumber($msptpdsp2d->dpp);
        $msptpdsp2d->sanksiadministrasi = fnumber($msptpdsp2d->sanksiadministrasi);
        $msptpdsp2d->pajaksudahbayar = fnumber($msptpdsp2d->pajaksudahbayar);
        $msptpdsp2d->pajakkurangbayar = fnumber($msptpdsp2d->pajakkurangbayar);
        $msptpdsp2d->pajaklebihbayar = fnumber($msptpdsp2d->pajaklebihbayar);

        $fasilitas = InfoSPTPDSP2D::where('idsptpd', $id)->get();

        $sumPajakTerutangPPJ = 0;
        if($this->slug == 'penerangan'){
            $data_pembayarans = DBayarSPTPDPenerangan::where('idsptpd', $id)->get();
            foreach($data_pembayarans as $bayar){
                $sumPajakTerutangPPJ += $bayar->volume * $bayar->harga_jual * $bayar->tarif / 100;
            }
        }else{
            $data_pembayarans = DBayarSPTPDSP2D::where('idsptpd', $id)->get();
        }

        $tr = "";
        $key = 1;
        if($this->slug == 'penerangan'){
            foreach ($data_pembayarans as $data_pembayaran) {
                $tr .= "<tr>" .
                "<td>" . $key . ' ) ' . $data_pembayaran->fasilitas->nama . "</td>" .
                "<td style='text-align: center'>" . $data_pembayaran->volume . "</td>" .
                "<td style='text-align: center'>" . fnumber($data_pembayaran->harga_jual) . "</td>" .
                "<td style='text-align: center'>" . $data_pembayaran->tarif .' %'. "</td>" .
                "<td style='text-align: right;' class='data-pembayaran'>" . fnumber($data_pembayaran->volume * $data_pembayaran->harga_jual * $data_pembayaran->tarif /100) . "</td>" .
                // "<td style='text-align: right;' class='data-pembayaran'>" . fnumber($data_pembayaran->volume * $data_pembayaran->harga_jual) . "</td>" .
                    "</tr>";
                $key++;
            }
        }else{
            foreach ($data_pembayarans as $data_pembayaran) {
                $tr .= "<tr>" .
                "<td>" . $key . ' ) ' . $data_pembayaran->fasilitas->nama . "</td>" .
                "<td style='text-align: right;' class='data-pembayaran'>" . fnumber($data_pembayaran->jumlah) . "</td>" .
                    "</tr>";
                $key++;
            }
        }

        $trFasilitas = '';
        foreach ($fasilitas as $fasilitas_object) {
            if ($fasilitas_object->refInfo->tipe == "TEXT") {
                $nilaiFasilitas = $fasilitas_object->nilai;
            } else {
                $nilaiFasilitas = fnumber($fasilitas_object->nilai);
            }
            $trFasilitas .= "<tr>" .
            "<td>" . $fasilitas_object->refInfo->nama . "</td>" .
            "<td>" . $nilaiFasilitas . "</td>" .
            "<td>" . $fasilitas_object->refInfo->satuan . "</td>" .
                "</tr>";
        }

        $pendukungs = pendukung($this->kodejenispajakref, $id);

        $div = '';
        $folder = $user->nik_npwp_nokehakiman . 'depepe';
        foreach ($pendukungs as $pendukung) {
            $href = 'javascript:void(0);';
            if ($pendukung->filelampiran) {
                if ($pendukung->filetype == 'pdf') {
                    $src = url('images/pdf.png');
                    $href = url('images/WP/' . $folder . '/' . $pendukung->filelampiran);
                } else if ($pendukung->filetype == 'xls' || $pendukung->filetype == 'xlsx') {
                    $src = url('images/excel.png');
                    $href = url('images/WP/' . $folder . '/' . $pendukung->filelampiran);
                } else {
                    $src = $href = url('images/WP/' . $folder . '/' . $pendukung->filelampiran);
                }
                $filelampiran = '<a href="' . $href . '" target="_blank"><img src="' . $src . '" class="img-responsive thumbnail" id="display-image-dokumen-pendukung' . $pendukung->id . '" style="max-width: 80%; max-height: 80px; cursor: pointer;"></a>';
            } else {
                $filelampiran = '<img src="' . asset('/images/no-image.jpg') . '" class="img-responsive thumbnail" style="max-width: 80%; max-height: 80px;">';
            }

            $div .= '<div class="row clearfix data-pendukung">' .
            '<div class="col-xs-3">' .
            $filelampiran .
            '<input type="file" name="imagedokumenpendukung' . $pendukung->id . '" id="imagedokumenpendukung' . $pendukung->id . '" style="display: none;" accept="image/*;capture=camera" />' .
            '</div>' .
            '<div class="col-xs-9">' .
            '<p class="m-b-10 font-bold">' . $pendukung->deskripsi . '</p>' .
            '<span id="filename-dokumen-pendukung' . $pendukung->idpendukung . '"><a href="' . $href . '" target="_blank">' . $pendukung->filelampiran . '</a></span>' .
                '</div>' .
                '</div>';
        }

        return response()->json([
            "object" => $object,
            "klasifikasis" => klasifikasi($this->kodejenispajaksp2d),
            "trFasilitas" => $trFasilitas,
            "checkFasilitas" => $fasilitas,
            "dataPembayarans" => $tr,
            "msptpdsp2d" => $msptpdsp2d,
            "dataPendukungs" => $div,
            "tarifPajak" => $object->tarifpajak->tarifpajak,
            "pajakTerutangPPJ" => fnumber((int)$sumPajakTerutangPPJ),
        ]);
    }

    public function getDownloadDokumenPendukung($id_sptpd, $id_lampiran){

        $sptpd = $this->_getDataPelaporan($id_sptpd);
        if ($sptpd){
            $pelayananLampiran = DatPelayananLampiran::where('id_pelayanan_lampiran', $id_lampiran)
            ->where('id_pelayanan', $sptpd->id_pelayanan_coretax)->firstOrFail();

            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.coretax.api_url'),
                'username' => config('bprd.hcp.coretax.api_username'),
                'password' => config('bprd.hcp.coretax.api_password'),
                'path' => config('bprd.hcp.coretax.api_path'),
                'auth' => config('bprd.hcp.coretax.api_auth')
            ]);

            $hcpShow = $hcp->showFile($pelayananLampiran->file_name, $pelayananLampiran->path_file);

            if (is_array($hcpShow)) {
                session()->flash('error', 'Gagal Cetak Lampiran SSPD BPHTB.');
                return $hcpShow;
            } else {
                return $hcpShow;
            }
        }

        abort(404);
    }

    // Detail Informasi Pelaporan Baru
    private function _detailPelaporanBaru($msptpdsp2d){

        $nop = $this->_formatNopSp2dCoretax($msptpdsp2d->nopd);
        $object = ref_sp2d($nop);
        $object->nop = $this->_formatNopSp2d($nop);

        $klasifikasis = RefJenisPajakDetail::where('kd_jns_pajak', $object->kdjenispajak)->get();
        $tarifpajak = $this->_getTarifPajak($object, $msptpdsp2d->tahunpajak, $msptpdsp2d->masapajak);
        $infosptpd = [];
        $omsets = $this->_getOmset();

        $sumPajakTerutangPPJ = 0;
        $fasilitas = [];
        $datapembayaran = [];
        $tr = '';
        $trFasilitas = '';
        if ($msptpdsp2d){
            $msptpdsp2d->pajakterutang = fnumber($msptpdsp2d->dpp * $msptpdsp2d->tarifpajak / 100);
            $msptpdsp2d->dpp = fnumber($msptpdsp2d->dpp);
            $msptpdsp2d->pajaksudahbayar = fnumber($msptpdsp2d->pajaksudahbayar);
            $msptpdsp2d->pajaklebihbayar = fnumber($msptpdsp2d->pajaklebihbayar);
            $msptpdsp2d->pajakkurangbayar = fnumber($msptpdsp2d->pajakkurangbayar);

            $pelayanan = DatPelayanan::with('refStatus')
                ->where('id_pelayanan', $msptpdsp2d->id_pelayanan_coretax)->first();
            if ($pelayanan){
                $msptpdsp2d->no_pelayanan = $pelayanan->no_pelayanan;
                $msptpdsp2d->status_pelayanan = $msptpdsp2d->statusPelaporan ? $msptpdsp2d->statusPelaporan->keterangan : '-';
            }

            $masaPajakNumber = $msptpdsp2d->masapajak;
            $datapembayaran = DatSptpdDetail::where('id_nop', $object->id_nopd)
                    ->where('masa_pajak', $masaPajakNumber)
                    ->where('id_pelayanan', $msptpdsp2d->id_pelayanan_coretax)
                    ->get()->pluck('omset', 'id_fasilitas');

            $key = 1;
            foreach ($omsets as $group => $groupOmset){
                foreach ($groupOmset as $namaGroup => $group){
                    foreach ($group as $indexOmset => $omset){
                        $isGrouping = ($omset->nm_lookup != $namaGroup && $indexOmset == 0);
                        if ($isGrouping){
                            $tr .= '<tr>
                                <td style="width: 10px;">'.$key.'). '.$namaGroup.'</td>
                                <td></td>
                            </tr>';
                        }
                        $tr .= '<tr>
                            <td style="width: 10px;">'.($omset->nm_lookup != $namaGroup ? "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" : $key.'). ').$omset->nm_lookup.'</td>
                            <td style="text-align: right;" class="data-pembayaran">
                                '. (isset($datapembayaran[$omset->id_param]) ? fnumber($datapembayaran[$omset->id_param]) : 0).'
                            </td>
                        </tr>';
                    }
                    $key++;
                }
            }
        }

        $jenisPelayananDetail = $this->_getJenisPelaporan($this->slug);

        if ($jenisPelayananDetail === null) {
            abort(404, 'Jenis Pelaporan Tidak Ditemukan');
        }

        $pendukungs = $this->_getListDokumenPendukung($jenisPelayananDetail);
        $pelayananLampiran = DatPelayananLampiran::where('id_pelayanan', $msptpdsp2d->id_pelayanan_coretax)->get()->keyBy('id_template_dok_pel')->all();

        $div = '';
        foreach ($pendukungs as $pendukung) {
            $href = 'javascript:void(0);';
            if ($pendukung->filelampiran) {
                if ($pendukung->filetype == 'pdf') {
                    $src = url('images/pdf.png');
                } else if ($pendukung->filetype == 'xls' || $pendukung->filetype == 'xlsx') {
                    $src = url('images/excel.png');
                }
                $filelampiran = '<a href="' . $href . '" target="_blank"><img src="' . $src . '" class="img-responsive thumbnail" id="display-image-dokumen-pendukung' . $pendukung->id . '" style="max-width: 80%; max-height: 80px; cursor: pointer;"></a>';
            } else {
                $filelampiran = '<img src="' . asset('/images/no-image.jpg') . '" class="img-responsive thumbnail" style="max-width: 80%; max-height: 80px;">';
            }

            $fileName = '';
            $lampiran = isset($pelayananLampiran[$pendukung->id_template_dok_pel]) ? $pelayananLampiran[$pendukung->id_template_dok_pel] : null;
            if ($lampiran && $lampiran->flag_upload == 'Y'){
                $fileName = $lampiran->file_name;
                $href = url('wp/'.$this->slug.'/dokumen_pendukung', [$msptpdsp2d->id, $lampiran->id_pelayanan_lampiran]);
            }

            $div .= '<div class="row clearfix data-pendukung">' .
            '<div class="col-xs-2">' .
            $filelampiran .
            '<input type="file" name="imagedokumenpendukung' . $pendukung->id_template_dok_pel . '" id="imagedokumenpendukung' . $pendukung->id_template_dok_pel . '" style="display: none;" accept="image/*;capture=camera" />' .
            '</div>' .
            '<div class="col-xs-10">' .
            '<p class="m-b-10 font-bold">' . $pendukung->lampiran_dokumen . '</p>' .
            '<span id="filename-dokumen-pendukung' . $pendukung->id_template_dok_pel . '"><a href="' . $href . '" target="_blank">' . $fileName . '</a></span>' .
                '</div>' .
                '</div>';
        }

        return response()->json([
            "object" => $object,
            "klasifikasis" => $klasifikasis,
            "trFasilitas" => $trFasilitas,
            "checkFasilitas" => $fasilitas,
            "dataPembayarans" => $tr,
            "msptpdsp2d" => $msptpdsp2d,
            "dataPendukungs" => $div,
            "tarifPajak" => $tarifpajak,
            "pajakTerutangPPJ" => fnumber((int)$sumPajakTerutangPPJ),
        ]);
    }

    private function _getDataPelaporan($id){
        $user = Auth::user();
        // return MSPTPDSP2D::where('id', $id)->where('entriby', $user->id)->firstOrFail();
        $datSptpd = MSPTPDSP2D::where('id', $id)->where('entriby', $user->id)->first();
        if($datSptpd) {
            $datSptpd->nopd = str_replace('.', '', $datSptpd->nopd);
            return $datSptpd;
        }

        $datSptpd = MSPTPDSP2D::where('id', $id)->firstOrFail();
        // $datSptpdbulk = MSPTPDBulk::findOrFail(str_replace('BULK', '', $datSptpd->entriby));

        $datSptpd->nopd = str_replace('.', '', $datSptpd->nopd);

        return $datSptpd;
    }
    public function postDetailPelaporan($id)
    {
        $msptpdsp2d = $this->_getDataPelaporan($id);

        if (!$this->_isPelayananCoretax($msptpdsp2d)){
            return $this->_pelaporanLama($msptpdsp2d);
        }

        return $this->_detailPelaporanBaru($msptpdsp2d);
    }

    private function _hapusDataCoretax($sptpd){
        $idPelayanan = $sptpd->id_pelayanan_coretax;
        $success = false;
        if ($idPelayanan){
            $pelayananDetail = DatPelayananDetail::where('id_pelayanan', $idPelayanan)->first();
            $success = DatPelayanan::where('id_pelayanan', $idPelayanan)->delete();
            $success = $success && $pelayananDetail->delete();
            $success = $success && DatPelayananProses::where('id_pelayanan', $idPelayanan)->delete();

            $masaPajak = $this->_generateMasaPajak($sptpd->toArray());
            $masaPajakNumber = $sptpd->masapajak;
            $datSptpd = DatSptpd::where('masa_pajak', $masaPajakNumber)
                        ->where('tahun_pajak', $sptpd->tahunpajak)
                        ->where('id_pelayanan', $pelayananDetail->id_pelayanan)
                        ->where("id_nopd", $pelayananDetail->id_nopd)->firstOrFail();

            $success = $success && $datSptpd->delete();

            $success = $success && DatSptpdDetail::where('masa_pajak', $masaPajakNumber)
                ->where('id_pelayanan', $pelayananDetail->id_pelayanan)
                ->where('id_nop', $pelayananDetail->id_nopd)
                ->delete();

            // Hapus Dokumen Lama Jika ada
            $success = $success && $this->_hapusDokumenLama($pelayananDetail);
        }

        return $success;
    }

    private function _postHapusPelaporan($msptpdsp2d){
        $result = [
            "message" => "Gagal Menghapus Laporan!",
            "status" => false
        ];

        $success = false;

        DB::beginTransaction();
        DB::connection('coretax')->beginTransaction();

        try{
            $success = $this->_hapusDataCoretax($msptpdsp2d);
            $success = $success && $msptpdsp2d->delete();
            if ($success) {
                $result = [
                    "message" => "Sukses Menghapus Laporan!",
                    'status' => true,
                ];

                DB::commit();
                DB::connection('coretax')->commit();
            } else {
                throw new Exception("Gagal Hapus Pelaporan");
            }
        }catch (Exception $ex){
            DB::rollBack();
            DB::connection('coretax')->rollBack();
            Log::error($ex, ['context' => 'hapus-pelaporan-sp2d-'.$this->slug, 'data' => $msptpdsp2d]);
        }

        return json_encode($result);
    }

    public function hapus_pelaporan($id)
    {

        $msptpdsp2d = $this->_getDataPelaporan($id);

        if ($msptpdsp2d->status == self::STATUS_SUDAH_SELESAI){
            abort(404);
        }

        $object = ref_sp2d($msptpdsp2d->nopd);

        if ($this->_isPelayananCoretax($msptpdsp2d)){
            return $this->_postHapusPelaporan($msptpdsp2d);
        }

        $infos = InfoSPTPDSP2D::where('idsptpd', $id)->get();
        if ($infos) {
            foreach ($infos as $info) {
                InfoSPTPDSP2DHist::create($info->toArray());
                $info->delete();
            }
        }
        $pdkgs = PdkgSPTPDSP2D::where('idsptpd', $id)->get();
        if ($pdkgs) {
            foreach ($pdkgs as $pdkg) {
                PdkgSPTPDSP2DHist::create($pdkg->toArray());
                $pdkg->delete();
            }
        }

        $dbayarPenerangans = DBayarSPTPDPenerangan::where('idsptpd', $id)->get();
        if ($dbayarPenerangans) {
            foreach ($dbayarPenerangans as $dbayarPenerangan) {
                DBayarSPTPDPeneranganHist::create($dbayarPenerangan->toArray());
                $dbayarPenerangan->delete();
            }
        }

        $dbayars = DBayarSPTPDSP2D::where('idsptpd', $id)->get();
        if ($dbayars) {
            foreach ($dbayars as $dbayar) {
                DBayarSPTPDSP2DHist::create($dbayar->toArray());
                $dbayar->delete();
            }
        }

        MSPTPDSP2DHist::create($msptpdsp2d->toArray());
        $msptpdsp2d->delete();

        return json_encode([
            "message" => "sukses menghapus laporan!",
        ]);
    }

    public function add_detail_pelaporan($nop)
    {
        $title = $this->jenispajak;
        $slug = $this->slug;

        $object = ref_sp2d($nop);
        $klasifikasis = klasifikasi($this->kodejenispajaksp2d);
        $infosptpd = infosptpd($this->kodejenispajakref);
        $fasilitases = fasilitas($this->kodejenispajaksp2d);
        $tarifpajak = tarifpajak($object->kdklasifikasi);
        $pendukungs = pendukung($this->kodejenispajakref);

        if($this->slug == 'penerangan'){
            return view('wp/sp2d/add_detail_pelaporan_ppj', compact('title', 'slug', 'object', 'klasifikasis', 'infosptpd', 'fasilitases', 'tarifpajak', 'pendukungs'));
        }

        return view('wp/sp2d/add_detail_pelaporan', compact('title', 'slug', 'object', 'klasifikasis', 'infosptpd', 'fasilitases', 'tarifpajak', 'pendukungs'));
    }

    public function edit_pelaporan($id)
    {
        $title = $this->jenispajak;
        $slug = $this->slug;
        $m_sptpd_sp2d = $this->_getDataPelaporan($id);

        $object = ref_sp2d($m_sptpd_sp2d->nopd);

        if ($this->_isPelayananCoretax($m_sptpd_sp2d)){
            return $this->_formPelaporan($m_sptpd_sp2d->nopd, $m_sptpd_sp2d);
        }

        $klasifikasis = klasifikasi($this->kodejenispajaksp2d);
        $fasilitases = InfoSPTPDSP2D::where('idsptpd', $id)->first();

        if($this->slug == 'penerangan'){
            $data_pembayarans = DBayarSPTPDPenerangan::where('idsptpd', $id)->get();
        }else{
            $data_pembayarans = DBayarSPTPDSP2D::where('idsptpd', $id)->get();
        }

        $tarifpajak = tarifpajak($object->kdklasifikasi);
        $klasifikasis = klasifikasi($this->kodejenispajaksp2d);
        $infosptpds = InfoSPTPDSP2D::where('idsptpd', $id)->get();
        $fasilitases = fasilitas($this->kodejenispajaksp2d);
        $tarifpajak = tarifpajak($object->kdklasifikasi);
        $pendukungs = pendukung($this->kodejenispajakref, $id);

        if($this->slug == 'penerangan'){
            return view('wp/sp2d/edit_pelaporan_ppj', compact('title', 'slug', 'object', 'klasifikasis', 'infosptpds', 'fasilitases', 'tarifpajak', 'pendukungs', 'm_sptpd_sp2d', 'data_pembayarans'));
        }else{
            return view('wp/sp2d/edit_pelaporan', compact('title', 'slug', 'object', 'klasifikasis', 'infosptpds', 'fasilitases', 'tarifpajak', 'pendukungs', 'm_sptpd_sp2d', 'data_pembayarans'));
        }
    }

    private function _getHcp(){
        return new HCPHelper([
            'base_url' => config('bprd.hcp.coretax.api_url'),
            'username' => config('bprd.hcp.coretax.api_username'),
            'password' => config('bprd.hcp.coretax.api_password'),
            'path' => config('bprd.hcp.coretax.api_path'),
            'auth' => config('bprd.hcp.coretax.api_auth')
        ]);
    }

    private function _getHcpPath($pelayanan, $pelayananDetail){
        return "/" . $pelayananDetail->nopd_new . "/PELAYANAN/" . $pelayanan->no_pelayanan;
    }

    /*
    * Hapus jika Ada lampiran lama dan hapus file di hcp
    */
    private function _hapusDokumenLama($pelayananDetail){
        $lampiranLama = DatPelayananLampiran::where('id_pelayanan' ,$pelayananDetail->id_pelayanan)
                ->where('id_pelayanan_detail', $pelayananDetail->id_pelayanan_detail);

        if ($lampiranLama->count() > 0){
            $hcp = $this->_getHcp();
            foreach ($lampiranLama->get() as $lampiran){
                $response = $hcp->deleteFile($lampiran->path_file);
                if ($response['error'])
                    Log::error($response, ['context' => 'update-laporan-sp2d-'.$this->slug, 'data' => $lampiran]);
            }

            return $lampiranLama->delete();
        }

        return true;

    }

    private function _updatePelaporanCoretax($cleanData, $sptpd){
        $jenisPelayananDetail = $this->_getJenisPelaporan($this->slug);
        $pelayanan = DatPelayanan::where('id_pelayanan', $cleanData['id_pelayanan'])->firstOrFail();

        if ($this->_isPelayananDitolak($pelayanan)){
            $tglPerkiraanSelesai = DatPelayanan::getDurasi(date("Y-m-d"), $jenisPelayananDetail->id_jns_pajak, $jenisPelayananDetail->id_jns_pelayanan_det);
            $pelayanan->update([
                "id_status" => DatPelayanan::STATUS_AKTIF,
                'tgl_pelayanan' => date("Y-m-d"),
                'tgl_perkiraan_selesai' => $tglPerkiraanSelesai,
                'tgl_upd' => date('Y-m-d H:i:s')
            ]);
        }

        $pelayananDetail = DatPelayananDetail::where('id_pelayanan', $pelayanan->id_pelayanan)->firstOrFail();
        $pelayananDetail->tahun_pajak = $cleanData['tahunpajak'];
        $success = $pelayananDetail->save();

        $jumlahPajakYangDibayar = $this->_getJumlahPajakDibayar($pelayananDetail->nopd, $cleanData['masapajak'], $cleanData['tahunpajak'], $sptpd->id);
        $jumlahPajakYangDibayar = $jumlahPajakYangDibayar->jumlahbayar ? $jumlahPajakYangDibayar->jumlahbayar : 0;

        $masaPajakLama = $sptpd->masapajak;
        $sptpd = DatSptpd::where('id_nopd', $pelayananDetail->id_nopd)
                    ->where('masa_pajak', $masaPajakLama)
                    ->where('id_pelayanan', $pelayananDetail->id_pelayanan)
                    ->where('tahun_pajak', $sptpd->tahunpajak)->firstOrFail();
        $masaPajakBaru = $cleanData['masapajak'];
        $sptpd->masa_pajak = $masaPajakBaru;
        $sptpd->tahun_pajak = $cleanData['tahunpajak'];
        $sptpd->pajak_terhutang = $cleanData['pajakterutang'];
        $sptpd->pajak_yang_dibayar = $jumlahPajakYangDibayar;
        $sptpd->omset = $cleanData['dasarpengenaanpajak'];

        $success = $success && $sptpd->save();

        $success = $success && DatSptpdDetail::where('id_nop', $sptpd->id_nopd)
                    ->where('id_pelayanan' , $pelayananDetail->id_pelayanan)
                    ->where('masa_pajak', $masaPajakLama)->delete();

        foreach ($cleanData['datapembayaran'] as $omsetId => $omset){
            $volume = (!empty($omset['volume'])) ? $omset['volume'] : null;
            $sptpdDetail = new DatSptpdDetail([
                'id_nop' => $sptpd->id_nopd,
                'id_sptpd' => $sptpd->id,
                'id_pelayanan' => $pelayananDetail->id_pelayanan,
                'masa_pajak' => $sptpd->masa_pajak,
                'tahun_pajak' => $sptpd->tahun_pajak,
                'id_fasilitas' => $omsetId,
                'omset' => $omset['omset'],
                'volume' => $volume,
                'tgl_lapor' => date('Y-m-d'),
                'tgl_rekam' => date('Y-m-d'),
            ]);

            $success = $success && $sptpdDetail->save();
        }

        $success = $success && $this->_hapusDokumenLama($pelayananDetail);
        $success = $success && $this->_uploadDokumenHcp($jenisPelayananDetail, $pelayanan, $pelayananDetail, $cleanData);

        if (!$success){
            throw new Exception("Proses Simpan Pelayanan Coretax Gagal.");
        }

        return $success;
    }

    private function _updateDataRegistrasi($cleanData, $sptpd){
        $nop = $this->_formatNopSp2dCoretax($sptpd->nopd);
        $object = ref_sp2d($nop);
        $tarifpajak = $this->_getTarifPajak($object, $cleanData['tahunpajak'], $cleanData['tahunpajak']);

        $sptpd->sanksiadministrasi = $cleanData['sanksiadministrasi'];
        $sptpd->pajaksudahbayar = $cleanData['jumlahpajakyangtelahdibayar'];
        $sptpd->pajaklebihbayar = $cleanData['pajaklebihbayar'];
        $sptpd->pajakkurangbayar = $cleanData['pajakkurangbayar'];
        $sptpd->masapajak = $cleanData['masapajak'];
        $sptpd->tahunpajak = $cleanData['tahunpajak'];
        $sptpd->dpp = $cleanData['dasarpengenaanpajak'];
        $sptpd->tglpelaporan = date('Y-m-d H:i:s');
        $sptpd->status = self::STATUS_VERIFIKASI_PETUGAS;
        $sptpd->tarifpajak = $tarifpajak;
        if(isset($cleanData['id_pelayanan_coretax'])){
            $sptpd->id_pelayanan_coretax = $cleanData['id_pelayanan_coretax'];
        }

        return $sptpd->save();
    }

    private function _getPelayanan($id_pelayanan){
        return DatPelayanan::findOrFail($id_pelayanan);
    }

    private function _isPelayananSelesai($pelayanan){
        return $pelayanan->id_status == DatPelayanan::STATUS_SELESAI;
    }

    private function _isPelayananDitolak($pelayanan){
        return $pelayanan->id_status == DatPelayanan::STATUS_DITOLAK;
    }

    private function _isPelayananDibatalkan($pelayanan){
        return $pelayanan->id_status == DatPelayanan::STATUS_DIBATALKAN;
    }

    private function _postUpdatePelaporan(Request $request, $sptpd){
        if ($this->_isSptpdSelesai($sptpd)){
            return redirect('wp/'.$this->slug);
        }
        $cleanData = $this->_validasiPelaporan($request, $sptpd->nopd, $sptpd);
        $cleanData['id_pelayanan'] = $sptpd->id_pelayanan_coretax;

        DB::beginTransaction();
        DB::connection('coretax')->beginTransaction();

        $success = false;
        try{
            $success = $this->_updatePelaporanCoretax($cleanData, $sptpd);
            $success = $success && $this->_updateDataRegistrasi($cleanData, $sptpd);

            if ($success){
                DB::commit();
                DB::connection('coretax')->commit();

                return redirect('wp/'.$this->slug)->with('success', 'Data Pelaporan berhasil diupdate.');
            } else {
                throw new Exception("Gagal Input Semua Data");
            }
        }catch(Exception $ex){
            DB::rollBack();
            DB::connection('coretax')->rollBack();
            Log::error($ex, ['context' => 'pelaporan-sp2d-'.$this->slug.'-update', 'data' => $cleanData]);
        }

        return redirect()->back()
                    ->with('error', 'Data Pelaporan gagal ditambahkan. Silahkan hubungi administrator!')->withInput();


    }

    public function update_pelaporan(Request $request, $id)
    {
        $user = Auth::User();
        $m_sptpd_sp2d = MSPTPDSP2D::find($id);

        if ($this->_isPelayananCoretax($m_sptpd_sp2d)){
            return $this->_postUpdatePelaporan($request, $m_sptpd_sp2d);
        }

        $object = ref_sp2d($m_sptpd_sp2d->nopd);
        $m_sptpd_sp2d->npwpd = $object->npwp;
        $m_sptpd_sp2d->jenispajak = $this->kodejenispajaksp2d;
        $m_sptpd_sp2d->idklasifikasi = $request->klasifikasiusaha;
        $m_sptpd_sp2d->sanksiadministrasi = preg_replace("/[^0-9]/", "", $request->sanksiadministrasi);
        $m_sptpd_sp2d->pajaksudahbayar = preg_replace("/[^0-9]/", "", $request->jumlahpajakyangtelahdibayar);
        $m_sptpd_sp2d->pajaklebihbayar = preg_replace("/[^0-9]/", "", $request->pajaklebihbayar);
        $m_sptpd_sp2d->pajakkurangbayar = preg_replace("/[^0-9]/", "", $request->pajakkurangbayar);
        $m_sptpd_sp2d->masapajak = $request->masapajak;
        $m_sptpd_sp2d->tahunpajak = $request->tahunpajak;
        $m_sptpd_sp2d->jumlahcetak = 0;
        $m_sptpd_sp2d->dpp = preg_replace("/[^0-9]/", "", $request->dasarpengenaanpajak);
        $m_sptpd_sp2d->tarifpajak = $request->tarifpajak;
        $m_sptpd_sp2d->save();

        if ($m_sptpd_sp2d->save()) {

            if($this->slug == 'penerangan'){

                foreach (fasilitas($this->kodejenispajaksp2d) as $data_pembayaran) {

                    $v_pembayaran_volume = "datapembayaran_volume" . str_replace('.', '_', $data_pembayaran->kdfasilitas);
                    $v_pembayaran_harga_jual = "datapembayaran_harga_jual" . str_replace('.', '_', $data_pembayaran->kdfasilitas);
                    $v_pembayaran_tarif = "datapembayaran_tarif" . str_replace('.', '_', $data_pembayaran->kdfasilitas);

                    $d_bayar_sptpd_penerangan = DBayarSPTPDPenerangan::where('idsptpd', $id)->where('idfasilitas', $data_pembayaran->kdfasilitas)->first();

                    if($d_bayar_sptpd_penerangan){
                        $d_bayar_sptpd_penerangan->volume = preg_replace("/[^0-9]/", "", $request->$v_pembayaran_volume);
                        $d_bayar_sptpd_penerangan->harga_jual = preg_replace("/[^0-9]/", "", $request->$v_pembayaran_harga_jual);
                        $d_bayar_sptpd_penerangan->tarif = floatval(str_replace("%", "", $request->$v_pembayaran_tarif));
                        $d_bayar_sptpd_penerangan->save();
                    }
                }

            }else{
                foreach (fasilitas($this->kodejenispajaksp2d) as $data_pembayaran) {
                    $v_pembayaran = "datapembayaran" . str_replace('.', '_', $data_pembayaran->kdfasilitas);
                    $d_bayar_sptpd_sp2d = DBayarSPTPDSP2D::where('idsptpd', $id)->where('idfasilitas', $data_pembayaran->kdfasilitas)->first();
                    if($d_bayar_sptpd_sp2d){
                        $d_bayar_sptpd_sp2d->idfasilitas = $data_pembayaran->kdfasilitas;
                        $d_bayar_sptpd_sp2d->fasilitaslain = 0;
                        $d_bayar_sptpd_sp2d->jumlah = preg_replace("/[^0-9]/", "", $request->$v_pembayaran);
                        $d_bayar_sptpd_sp2d->save();
                    }
                }
            }

            foreach (pendukung($this->kodejenispajakref) as $data_pendukung) {
                if (!empty($request->file('imagedokumenpendukung' . $data_pendukung->idpendukung))) {
                    $dokumen = $request->file('imagedokumenpendukung' . $data_pendukung->idpendukung);
                    $folder = $user->nik_npwp_nokehakiman . 'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
                    $filename = str_replace('/', '_', $data_pendukung->deskripsi) . date('dmyhis') . '.' . $dokumen->getClientOriginalExtension();
                    $dokumen->move($destination, $filename);

                    $sptpd_sp2d = PdkgSPTPDSP2D::where('idsptpd', $id)->where('idpendukung', $data_pendukung->idpendukung)->first();
                    if (empty($sptpd_sp2d)) {
                        $sptpd_sp2d = new PdkgSPTPDSP2D;
                    }
                    $sptpd_sp2d->idsptpd = $id;
                    $sptpd_sp2d->idpendukung = $data_pendukung->idpendukung;
                    $sptpd_sp2d->islampiran = "0";
                    $sptpd_sp2d->pdkglain = "0";
                    $sptpd_sp2d->filelampiran = $filename;
                    $sptpd_sp2d->filetype = $dokumen->getClientOriginalExtension();
                    $sptpd_sp2d->save();
                }
            }

            foreach (infosptpd($this->kodejenispajakref) as $fasilitas_object) {
                $v_fasilitas = "kodeinfo" . $fasilitas_object->id;
                $info_sptpd = InfoSPTPDSP2D::where('idsptpd', $id)->where('kodeinfo', $fasilitas_object->kodeinfo)->first();
                if ($fasilitas_object->tipe == "NUMBER") {
                    $info_sptpd->nilai = intval(str_replace(".", "", $request->$v_fasilitas));
                } else {
                    $info_sptpd->nilai = $request->$v_fasilitas;
                }
                $info_sptpd->save();
            }
        }

        session()->flash('success', 'Berhasil mengubah Pelaporan!');
        return redirect('/wp/' . $this->slug);
    }

    private function _cetakSptpdCoretax($sptpd){

        $object = ref_sp2d($sptpd->nopd);

        if ($this->_isSptpdSelesai($sptpd)){

            $datPelayananDetail = DatPelayananDetail::where('id_pelayanan', $sptpd->id_pelayanan_coretax)->select('id_pelayanan_detail')->first();

            $datdok = DatDokumen::whereRaw("id_pelayanan_detail=? AND id_jenis_dokumen=?", [$datPelayananDetail->id_pelayanan_detail, RefParam::JENIS_DOKUMEN_SPTPD])->orderBy('id_dokumen', 'DESC')->firstOrFail();

            $hcp = $this->_getHcp();

            $hcpShow = $hcp->showFile($datdok->file_name, $datdok->path_dokumen);

            if (is_array($hcpShow)) {
                session()->flash('error', 'Gagal Cetak SPTPD.');
                return $hcpShow;
            } else {
                return $hcpShow;
            }
        }

        abort(404);
    }

    public function getCetakTandaTerima($id){
        $sptpd = $this->_getDataPelaporan($id);
        $object = ref_sp2d($sptpd->nopd);

        if ($this->_isSptpdSelesai($sptpd)){
            $datPelayananDetail = DatPelayananDetail::where('id_pelayanan', $sptpd->id_pelayanan_coretax)->select('id_pelayanan_detail')->first();

            $datdok = DatDokumen::whereRaw("id_pelayanan_detail=? AND id_jenis_dokumen=?", [$datPelayananDetail->id_pelayanan_detail, RefParam::JENIS_DOKUMEN_TANDA_TERIMA_SPTPD])->orderBy('id_dokumen', 'DESC')->firstOrFail();

            $hcp = $this->_getHcp();

            $hcpShow = $hcp->showFile($datdok->file_name, $datdok->path_dokumen);

            if (is_array($hcpShow)) {
                session()->flash('error', 'Gagal Cetak Tanda Terima SPTPD.');
                return $hcpShow;
            } else {
                return $hcpShow;
            }
        }

        abort(404);
    }

    public function getCetakPelaporanSptpd($id)
    {
        $title = $this->jenispajak;
        $msptpdsp2d = $this->_getDataPelaporan($id);

        if ($this->_isPelayananCoretax($msptpdsp2d)){
            return $this->_cetakSptpdCoretax($msptpdsp2d);
        }

        $object = ref_sp2d($msptpdsp2d->nopd);
        $fasilitases = fasilitas($this->kodejenispajaksp2d);
        $user = Auth::User();
        $petugas = SPTPDPetugas::where('idsptpd', $id)->orderBy('id', 'desc')->first();
        $bayars = DBayarSPTPDPenerangan::where('idsptpd', $id)->get();

        $data_pendukungs = DB::select("SELECT * FROM TBL_REF_PDKG_SPTPD R LEFT JOIN (SELECT IDPENDUKUNG, FILELAMPIRAN, ROWNUM FROM TBL_D_PDKG_SPTPD_SP2D WHERE IDSPTPD = $id) D ON R.IDPENDUKUNG = D.IDPENDUKUNG WHERE R.JENISPAJAK = $this->kodejenispajakref ORDER BY R.IDPENDUKUNG");

        if($this->slug == 'penerangan'){
            $pdf = PDF::loadView('pdf/cetak_laporan_sptpd_ppj', compact('object', 'petugas', 'user', 'title', 'data_pendukungs', 'msptpdsp2d', 'bayars', 'fasilitases'));
            return $pdf->stream('pdf/cetak_laporan_sptpd_ppj.pdf');
        }else{
            $pdf = PDF::loadView('pdf/cetak_laporan_sptpd', compact('object', 'petugas', 'user', 'title', 'data_pendukungs', 'msptpdsp2d'));
            return $pdf->stream('pdf/cetak_laporan_sptpd.pdf');
        }
    }

    private function _getOmset(){
        $list = [];
        if ($this->slug == 'hotel'){
            $list[] = RefParam::where([
                    ['jenis_id', '=', 5],
                    ['group_id', '=', 4]
            ])->orderby('lookup_id', 'ASC')->get()->groupBy('nm_lookup');

            $list[] = RefParam::where([
                    ['jenis_id', '=', 5],
                    ['group_id', '=', 3]
            ])->orderby('lookup_id', 'ASC')->get()->groupBy('nm_group');

            $list[] = RefParam::where([
                    ['jenis_id', '=', 5],
                    ['group_id', '=', 5]
            ])->orderby('lookup_id', 'ASC')->get()->groupBy('nm_group');

        } else if ($this->slug == 'pbbkb'){
            $list[] = RefParam::where([
                ['jenis_id', '=', 3],
                ['group_id', '=', 8]
            ])->orderby('lookup_id', 'ASC')->get()->groupBy('nm_lookup');
        } else if ($this->slug == 'restoran'){
            $list[] = RefParam::where([
                ['jenis_id', '=', 7],
                ['group_id', '=', 2]
            ])->orderby('lookup_id', 'ASC')->get()->groupBy('nm_lookup');
        } else if ($this->slug == 'hiburan'){
            $list[] = RefParam::where([
                ['jenis_id', '=', 7],
                ['group_id', '=', 3]
            ])->orderby('lookup_id', 'ASC')->get()->groupBy('nm_lookup');
        } else if ($this->slug == 'penerangan'){

        } else if ($this->slug == 'parkir'){
            $list[] = RefParam::where([
                ['jenis_id', '=', 10],
                ['group_id', '=', 1]
            ])->orderby('lookup_id', 'ASC')->get()->groupBy('nm_lookup');
        }

        return $list;
    }

    private function _getTarifPajak($objekpajak, $tahunpajak, $masapajak){
        $tahunpajak = $tahunpajak ?? date('Y');
        $masapajak = $masapajak ?? date('m');

        if($masapajak == 1 && $tahunpajak == 2024){
            $tarifpajak_baru = RefTarif::where('id_jns_pajak', $this->kodejenispajakref)
                ->where('key_db', $objekpajak->kdklasifikasi)
                ->where('thn_awal', '<=', '2023')
                ->where('thn_akhir', '>=', '2023')
                ->orderBy('thn_awal', 'DESC')
                ->first();
        } else {
            $tarifpajak_baru = RefTarif::where('id_jns_pajak', $this->kodejenispajakref)
                ->where('key_db', $objekpajak->kdklasifikasi)
                ->where('thn_awal', '<=', $tahunpajak)
                ->where('thn_akhir', '>=', $tahunpajak)
                ->orderBy('thn_awal', 'DESC')
                ->first();
        }
        if ($tarifpajak_baru) {
            return $tarifpajak_baru->nilai_tarif;
        } else {
            return 0;

            if ($tarifpajak){
                return $tarifpajak->nilai_tarif;
            }
        }

        return 0;
    }

    private function _formatNopSp2dCoretax($nop){
        return MyHelper::formatNopCoretax($nop);
    }

    private function _getDetailOmset($id_nopd, $sptpd){
        $listDetail = DatSptpdDetail::where('id_nop', $id_nopd)
                ->where('id_pelayanan', $sptpd->id_pelayanan_coretax)
                ->get()->keyBy('id_fasilitas')->toArray();

        return $listDetail;
    }

    private function _formPelaporan($nop, $sptpd = null, $masapajak = null, $tahunpajak = null, $id_sptpd = null){

        if ($sptpd && $this->_isSptpdSelesai($sptpd)){
            abort(404, 'Halaman tidak ditemukan');
        }

        $title = $this->jenispajak;
        $slug = $this->slug;

        $jenisPelayananDetail = $this->_getJenisPelaporan($slug);

        if ($jenisPelayananDetail === null) {
            abort(404, 'Jenis Pelaporan Tidak Ditemukan');
        }

        $nop = $this->_formatNopSp2dCoretax($nop);

        $object = ref_sp2d($nop);

        $klasifikasis = RefJenisPajakDetail::where('kd_jns_pajak', $object->kdjenispajak)->get();
        $infosptpd = [];
        $omsets = $this->_getOmset();

        $trigger_tarif = json_decode($this->jumlah_pajak_telah_dibayar($nop, $masapajak, $tahunpajak, $id_sptpd), true);

        // $tarifpajak = $trigger_tarif['tarif'];

        $tarifpajak = $this->_getTarifPajak($object, $tahunpajak, $masapajak);

        $pendukungs = $this->_getListDokumenPendukung($jenisPelayananDetail);

        $datapembayaran = [];
        if ($sptpd){
            $jumlahPembayaran = $this->_getJumlahPajakDibayar($sptpd->nopd, $sptpd->masapajak, $sptpd->tahunpajak, $sptpd ? $sptpd->id : null);
            $jumlahDibayar = $jumlahPembayaran->jumlahbayar ? $jumlahPembayaran->jumlahbayar : 0;
            $sptpd->sanksiadministrasi = 0;
            $sptpd->pajaksudahbayar = $jumlahDibayar;
            $masaPajak = $sptpd->masapajak;
            $datapembayaran = $this->_getDetailOmset($object->id_nopd, $sptpd);
            $sptpd->pajakterutang = $sptpd->dpp * $tarifpajak / 100;
            $sptpd->pajakkurangbayar = max(0, $sptpd->pajakterutang + ($sptpd->sanksiadministrasi - $sptpd->pajaksudahbayar));
            $sptpd->pajaklebihbayar = max(0, $sptpd->pajaksudahbayar - ($sptpd->pajakterutang + $sptpd->sanksiadministrasi));
            $sptpd->pajakyangharusdibayar = $sptpd->pajakkurangbayar;
        }

        if ($sptpd == null)
            $sptpd = new MSPTPDSP2D([
                'dpp' => 0,
                'pajakterutang' => 0,
                'sanksiadministrasi' => 0,
                'pajaksudahbayar' => 0,
                'pajaklebihbayar' => 0,
                'pajakkurangbayar' => 0,
            ]);


        if($this->slug == 'penerangan'){
            return view('wp/sp2d/add_detail_pelaporan_ppj', compact('title', 'slug', 'object', 'klasifikasis', 'infosptpd', 'omsets', 'tarifpajak', 'pendukungs'));
        }

        return view('wp/sp2d/form_pelaporan', compact('title', 'slug', 'object', 'klasifikasis', 'infosptpd', 'omsets', 'tarifpajak', 'pendukungs', 'sptpd', 'datapembayaran'));
    }

    public function getTambahPelaporan($nop){
        return $this->_formPelaporan($nop);
    }

    private function _getListDokumenPendukung($jenisPelayananDetail){
        return RefTemplateDokumenPel::where([
            'id_jns_pajak' => $jenisPelayananDetail->id_jns_pajak,
            'urut_pelayanan' => $jenisPelayananDetail->urut,
            'urut_detail_pelayanan' => $jenisPelayananDetail->urut_detail_pelayanan
        ])->orderBy('urut_dokumen')->get();
    }

    private function _getJenisPelaporan($jenisPajak){
        $listJenisPelayananDetailPelaporan = [
            'pbbkb' => '302000',
            'hotel' => '502000',
            'restoran' => '602000',
            'hiburan' => '702000',
            'penerangan' => '902000',
            'parkir' => '1002000',
        ];

        if (isset($listJenisPelayananDetailPelaporan[$jenisPajak])){
            return RefJenisPelayananDetail::find($listJenisPelayananDetailPelaporan[$jenisPajak]);
        }

        return null;
    }

    public function detailMessage(Request $request)
    {

        $data = SPTPDPetugas::where('idsptpd', $request->id)->orderBy('id', 'desc')->first();
        $cek_pelayanan = MSPTPDSP2D::where('id', $request->id)->first();
        if(!empty($cek_pelayanan->id_pelayanan_coretax) || $cek_pelayanan->id_pelayanan_coretax != null){
            $data = DatPelayanan::where('id_pelayanan', $cek_pelayanan->id_pelayanan_coretax)->first();
        }
        return json_encode($data);
    }

    public function mass_insert()
    {
        $title = $this->slug;
        $url = $this->slug;
        $kode = $this->kodejenispajakref;
        $path = Auth::user()->nik_npwp_nokehakiman . "depepe";
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $path;
        $objects = MSPTPDBulk::where('entriby', Auth::user()->nik_npwp_nokehakiman)->get();
        foreach ($objects as $object) {
            $object->filelaporan = '<a href="' . url('images/WP/' . $path . "/" . $object->filelaporan) . '" title="File Laporan">' . $object->filelaporan . '</a>';
            $object->filependukung = '<a href="' . url('images/WP/' . $path . "/" . $object->filependukung) . '" title="File Laporan">' . $object->filependukung . '</a>';
        }

        return view('wp.global.mass_insert', compact('title', 'url', 'objects', 'kode'));

    }

    private function _validasiPelaporan($request, $nop, $sptpd = null){

        $rules = [
            'tahunpajak' => 'required|integer|min:1|digits_between: 1,5',
            'agree' => ['required'],
            'masapajak' => ['required', Rule::in(array_keys(bulan())), 'integer', 'min:1', 'max:12'],
        ];

        $messageAttributes = [
            'tahunpajak' => 'Tahun Pajak',
            'masapajak' => 'Masa Pajak',
            'agree' => "Persetujuan",
            'dasarpengenaanpajak' => 'Dasar Pengenaan Pajak',
            'pajakterutang' => 'Pajak Terutang',
            'sanksiadministrasi' => 'Sanksi Administrasi',
            'jumlahpajakyangtelahdibayar' => 'Jumlah Pajak Yang Telah Dibayar',
            'pajakkurangbayar' => 'Pajak Kurang Bayar',
            'pajaklebihbayar' => 'Pajak Lebih Bayar',
            'pajakyangharusdibayar' => 'Pajak Yang Harus Dibayar',
        ];

        $omsets = $this->_getOmset();

        $listDataPembayaran = [
            'datapembayaran' => []
        ];

        foreach ($omsets as $groupOmset){
            foreach ($groupOmset as $group){
                foreach ($group as $omset){
                    $listDataPembayaran['datapembayaran'][$omset->id_param]['omset'] = MyHelper::removeCurrency($request->input('datapembayaran.'.$omset->id_param.'.omset'));
                    $rules['datapembayaran.'.$omset->id_param.'.omset'] = ['numeric','min:0'];
                    $messageAttributes['datapembayaran.'.$omset->id_param.'.omset'] = 'Pembayaran Dari '.$omset->nm_lookup;

                    $volume = $request->input('datapembayaran.'.$omset->id_param.'.volume', null);
                    $listDataPembayaran['datapembayaran'][$omset->id_param]['volume'] = !empty($volume) ? MyHelper::removeCurrency($volume) : null;
                    $rules['datapembayaran.'.$omset->id_param.'.volume'] = ['nullable', 'numeric'];
                    $messageAttributes['datapembayaran.'.$omset->id_param.'.volume'] = 'Volume '.$omset->nm_lookup;
                }
            }
        }
        $request->merge($listDataPembayaran);

        $request->merge([
            'dasarpengenaanpajak' => MyHelper::removeCurrency($request->dasarpengenaanpajak),
            'pajakterutang' => MyHelper::removeCurrency($request->pajakterutang),
            'sanksiadministrasi' => MyHelper::removeCurrency($request->sanksiadministrasi),
            'jumlahpajakyangtelahdibayar' => MyHelper::removeCurrency($request->jumlahpajakyangtelahdibayar),
            'pajakkurangbayar' => MyHelper::removeCurrency($request->pajakkurangbayar),
            'pajaklebihbayar' => MyHelper::removeCurrency($request->pajaklebihbayar),
            'pajakyangharusdibayar' => MyHelper::removeCurrency($request->pajakyangharusdibayar),
        ]);

        $nop = $this->_formatNopSp2dCoretax($nop);
        $jumlahPembayaran = $this->_getJumlahPajakDibayar($nop, $request->masapajak, $request->tahunpajak, $sptpd ? $sptpd->id : null);
        $object = ref_sp2d($nop);
        $tarifpajak = $this->_getTarifPajak($object, $request->tahunpajak, $request->masapajak);
        $sanksiAdministrasi = $jumlahPembayaran->jumlahbunga ? $jumlahPembayaran->jumlahbunga : 0;
        // $sanksiAdministrasi = 0;

        $jumlahBayar = $jumlahPembayaran->jumlahbayar ? $jumlahPembayaran->jumlahbayar : 0;
        $dpp = 0;
        foreach ($listDataPembayaran['datapembayaran'] as $pembayaran){
            $dpp += $pembayaran['omset'];
        }
        $pajakTerutang = (int) ($dpp * $tarifpajak / 100);
        // $pajakKurangBayar = (int) (($pajakTerutang + $sanksiAdministrasi) - $jumlahBayar);
        // $pajakLebihBayar = (int) ($jumlahBayar - ($pajakTerutang + $sanksiAdministrasi));
        $pajakKurangBayar = (int) ($pajakTerutang - $jumlahBayar);
        $pajakLebihBayar = (int) ($jumlahBayar - $pajakTerutang);
        $pajakLebihBayar = max(0, $pajakLebihBayar);
        $pajakKurangBayar = max(0, $pajakKurangBayar);
        $pajakYangHarusDibayar = max(0, $pajakKurangBayar);

        $rules = array_merge($rules, [
            'dasarpengenaanpajak' => ['required','numeric','size:'.$dpp],
            'pajakterutang' => ['required','numeric', 'size:'.$pajakTerutang],
            // 'sanksiadministrasi' => ['required', 'numeric', 'size:'.$sanksiAdministrasi],
            'sanksiadministrasi' => ['required', 'numeric'],
            'jumlahpajakyangtelahdibayar' => ['required', 'numeric', 'size:'.$jumlahBayar, 'gte:'.$pajakTerutang],
            'pajakkurangbayar' => ['required', 'numeric', 'size:'.$pajakKurangBayar],
            'pajaklebihbayar' => ['required', 'numeric','size:'.$pajakLebihBayar],
            'pajakyangharusdibayar' => ['required', 'numeric', 'size:'.$pajakYangHarusDibayar],
        ]);

        $jenisPelayananDetail = $this->_getJenisPelaporan($this->slug);
        $listDokumen = $this->_getListDokumenPendukung($jenisPelayananDetail);

        foreach ($listDokumen as $key => $dokumen){
            $rules['imagedokumenpendukung.'.$dokumen->id_template_dok_pel] = [$dokumen->ket_optional == 1 ? 'required' : '', 'mimes:jpg,jpeg,png,pdf','max:3000'];
            $messageAttributes['imagedokumenpendukung.'.$dokumen->id_template_dok_pel] = 'Data Pendukung '.$dokumen->lampiran_dokumen. ' ' . $dokumen->nm_sub_detail ;
        }

        $validator = Validator::make($request->all(),
        $rules,
        [
            'mimes' => ':attribute harus file dengan tipe: :values.',
            'max' => ':attribute tidak boleh lebih besar :max kilobytes.',
            'size' => ':attribute harusnya sama dengan :size.',
            'gte' => ':attribute harus lebih besar atau sama dengan :value.'
        ],
        $messageAttributes);


        return $validator->validate();
    }

    private function _insertToRegistrasi($cleanData){
        $user = Auth::User();
        $object = ref_sp2d($cleanData['nop']);

        $tarifpajak = $this->_getTarifPajak($object, $cleanData['tahunpajak'], $cleanData['masapajak']);

        $nop = $this->_formatNopSp2d($cleanData['nop']);

        $msptpdsp2d = new MSPTPDSP2D;
        $msptpdsp2d->npwpd = $object->npwp;
        $msptpdsp2d->jenispajak = $this->kodejenispajaksp2d;
        $msptpdsp2d->idklasifikasi = $object->kdklasifikasi;
        $msptpdsp2d->sanksiadministrasi = $cleanData['sanksiadministrasi'];
        $msptpdsp2d->pajaksudahbayar = $cleanData['jumlahpajakyangtelahdibayar'];
        $msptpdsp2d->pajaklebihbayar = $cleanData['pajaklebihbayar'];
        $msptpdsp2d->pajakkurangbayar = $cleanData['pajakkurangbayar'];
        $msptpdsp2d->nopd = $nop;
        $msptpdsp2d->masapajak = $cleanData['masapajak'];
        $msptpdsp2d->tahunpajak = $cleanData['tahunpajak'];
        $msptpdsp2d->jumlahcetak = 0;
        $msptpdsp2d->entriby = $user->id;
        $msptpdsp2d->dpp = $cleanData['dasarpengenaanpajak'];
        $msptpdsp2d->tglpelaporan = date('Y-m-d H:i:s');
        $msptpdsp2d->status = self::STATUS_VERIFIKASI_PETUGAS;
        $msptpdsp2d->id_pelayanan_coretax = $cleanData['id_pelayanan_coretax'];
        $msptpdsp2d->tarifpajak = $tarifpajak;

        $success = $msptpdsp2d->save();

        if (!$success){
            throw new Exception("Gagal Simpan Informasi SP2D Pelayanan.");
        }

        return $success;

    }

    public function postTambahPelaporan(Request $request, $nop){
        $cleanData = $this->_validasiPelaporan($request, $nop);
        $cleanData['nop'] = $nop;

        DB::beginTransaction();
        DB::connection('coretax')->beginTransaction();

        $success = false;
        try{
            $datPelayananBaru = $this->_insertToCoretax($cleanData);

            if ($datPelayananBaru && $datPelayananBaru->id_pelayanan){
                $success = true;
                $cleanData['id_pelayanan_coretax'] = $datPelayananBaru->id_pelayanan;
            }
            $success = $success && $this->_insertToRegistrasi($cleanData);

            if ($success){
                DB::commit();
                DB::connection('coretax')->commit();

                return redirect('wp/'.$this->slug)->with('success', 'Data Pelaporan berhasil ditambahkan.');
            } else {
                throw new Exception("Gagal Input Semua Data");
            }
        }catch(Exception $ex){
            DB::rollBack();
            DB::connection('coretax')->rollBack();
            Log::error($ex, ['context' => 'pelaporan-sp2d-'.$this->slug, 'data' => $cleanData]);
        }

        return redirect()->back()
                    ->with('error', 'Data Pelaporan gagal ditambahkan. Silahkan hubungi administrator!')->withInput();
    }

    private function _generateNomorPelayanan($idUnit, $jenisPelayananDetail){
        $unit_id = str_pad($idUnit, 4, 0, STR_PAD_LEFT); // 4
        $jenispajak = str_pad($jenisPelayananDetail->id_jns_pajak, 2, 0, STR_PAD_LEFT); //2
        $jenispelayanan = str_pad($jenisPelayananDetail->urut_pelayanan_det, 2, 0, STR_PAD_LEFT); //2
        $tahunbulan = date('ym');
        $format = "$unit_id$jenispajak$jenispelayanan$tahunbulan";
        $nopel = DatPenomoran::generateNomor('NOPEL', $format, 4);

        return $nopel;
    }

    private function _generateMasaPajak(Array $cleanData){
        return $cleanData['tahunpajak'].'-'. $cleanData['masapajak'].'-01';
    }

    private function _generateFileName($dok){
        $detail = $dok->nm_sub_detail ? " ($dok->nm_sub_detail)" : "";
        return str_replace(" ", "_", "Unggah " . preg_replace("/[^A-Za-z0-9 -]/", "", $dok->lampiran_dokumen . $detail)).'_'.uniqid();
    }
    private function _uploadDokumenHcp($jenisPelayananDetail, $pelayanan, $pelayananDetail, $cleanData){
        $hcp = $this->_getHcp();
        $pathHcp = $this->_getHcpPath($pelayanan, $pelayananDetail);
        $success = true;
        foreach ($this->_getListDokumenPendukung($jenisPelayananDetail) as $dok) {
            $defaultFilename = $this->_generateFileName($dok);
            $filename = $defaultFilename.".jpg";
            $pathHcp_filename = $pathHcp . '/' . $filename;

            $pelayanan_lampiran = array(
                'id_pelayanan' => $pelayananDetail->id_pelayanan,
                'id_pelayanan_detail' => $pelayananDetail->id_pelayanan_detail,
                'id_template_dok_pel' => $dok->id_template_dok_pel,
                'id_jenis_dokumen' => $dok->id_jenis_dokumen,
                'no_pelayanan' => $pelayanan->no_pelayanan,
                'nip_petugas' => self::DEFAULT_NIP_PETUGAS,
                'flag_upload' => 'N',
                'path_file' => $pathHcp_filename,
                'file_name' => $filename
            );

            if (isset($cleanData['imagedokumenpendukung'][$dok->id_template_dok_pel])) {
                $dokumen = $cleanData['imagedokumenpendukung'][$dok->id_template_dok_pel];
                $ext = $dokumen->getClientOriginalExtension();
                $ext = $ext == 'bin' ? 'pdf' : $ext;
                $filename = $defaultFilename.".$ext";
                $pathHcp_filename = $pathHcp . '/' . $filename;

                //upload file
                $response = $hcp->putFile($dokumen, $pathHcp, $filename);
                if ($response['error']) {
                    throw new Exception('Gagal upload dokumen SP2D. '. $response['error']);
                }

                $pelayanan_lampiran = array_merge($pelayanan_lampiran, [
                    'path_file' => $pathHcp_filename,
                    'file_name' => $filename,
                    'flag_upload' => 'Y',
                ]);

            }

            $success = $success && DatPelayananLampiran::insert($pelayanan_lampiran);
            if (!$success){
                break;
            }
        }

        return $success;
    }

    private function _pembetulanKe($id_nopd, $masapajak, $tahunpajak){
        return DatSptpd::where('id_nopd', $id_nopd)
            ->where('masa_pajak', $masapajak)
            ->where('tahun_pajak', $tahunpajak)
            ->whereIn('status', [RefParam::STATUS_AKTIF, RefParam::STATUS_SELESAI])
            ->max('pembetulan');
    }

    private function _insertToCoretax($cleanData){
        $jenisPelayananDetail = $this->_getJenisPelaporan($this->slug);
        // dd($cleanData['nop']);
        $objekPajak = ref_sp2d(MyHelper::formatNopCoretax($cleanData['nop']));
        $tglPelayanan = date("Y-m-d");
        $tglPerkiraanSelesai = DatPelayanan::getDurasi($tglPelayanan, $jenisPelayananDetail->id_jns_pajak, $jenisPelayananDetail->id_jns_pelayanan_det);
        $noPelayanan = $this->_generateNomorPelayanan($objekPajak->id_unit, $jenisPelayananDetail);

        $idJenisPelayanan = $jenisPelayananDetail->id_jns_pelayanan;
        $idJenisPelayananDet = $jenisPelayananDetail->id_jns_pelayanan_det;
        $idJenisPajak = $jenisPelayananDetail->id_jns_pajak;
        $source = 'eSP2D';

        $pelayananBaru = new DatPelayanan([
            "id_npwpd" => $objekPajak->id_npwpd,
            "id_jenis_pajak" => $idJenisPajak,
            "id_unit" => $objekPajak->id_unit,
            "no_pelayanan" => $noPelayanan,
            "tgl_pelayanan" => $tglPelayanan,
            "no_srt_permohonan" => null,
            "tgl_surat_permohonan" => $tglPelayanan,
            "nama_pemohon" => $objekPajak->nama_wp,
            "alamat_pemohon" => $objekPajak->alamat_wp,
            "keterangan" => null,
            "catatan_pelayanan" => null,
            "id_kolektif" => '14003001',
            "tgl_terima_dokumen_wp" => $tglPelayanan,
            "tgl_perkiraan_selesai" => $tglPerkiraanSelesai,
            // "id_status" => '',
            "tgl_rekam" => date('Y-m-d H:i:s'),
            "tgl_upd" => null,
            "nip_petugas" => self::DEFAULT_NIP_PETUGAS,
            "id_jenis_pelayanan" => $idJenisPelayanan,
            "id_jenis_pelayanan_det" => $idJenisPelayananDet,
            // "status_kirim" => $pelayanan->status_kirim,
            // "source_pajak" => $pelayanan->source_pajak,
            // "asal_permohonan" => $pelayanan->asal_permohonan,
            // "email_pemohon" => $pelayanan->email_pemohon,
            // "source_pelayanan" => $pelayanan->source_pelayanan,
            // "nohp_pemohon" => $pelayanan->nohp_pemohon,
        ]);

        $success = $pelayananBaru->save();
        $success = $success && $pelayananBaru->id_pelayanan;

        $pelayananDetailBaru = new DatPelayananDetail([
            "id_pelayanan" => $pelayananBaru->id_pelayanan,
            "id_nopd" => $objekPajak->id_nopd,
            "id_npwpd" => $pelayananBaru->id_npwpd,
            "id_jenis_pajak" => $idJenisPajak,
            "id_jenis_pelayanan" => $idJenisPelayanan,
            "id_unit" => $pelayananBaru->id_unit,
            "id_wil" => $objekPajak->id_wil,
            "no_pelayanan" => $pelayananBaru->no_pelayanan,
            "no_pelayanan_old" => null,
            "nopd" => $cleanData['nop'],
            "nopd_new" => $cleanData['nop'],
            // "nop_pbb" => $pelayananDetail->nop_pbb,
            "tahun_pajak" => $cleanData['tahunpajak'],
            // "masa_pajak_awal" => $pelayananDetail->masa_pajak_awal,
            // "masa_pajak_akhir" => $pelayananDetail->masa_pajak_akhir,
            // "id_lhp" => $pelayananDetail->id_lhp,
            "tgl_rekam" => $tglPelayanan,
            "tgl_upd" => $tglPelayanan,
            "nip_petugas" => $source,
            "id_jenis_pelayanan_det" => $idJenisPelayananDet,
            "id_stpd" => null,
            "lama_angsuran" => null,
            "id_angsuran" => null,
            "source_pajak" => null,
        ]);

        $success = $success && $pelayananDetailBaru->save();

        $dataPelayananProses = DB::select("SELECT ? as ID_JENIS_PELAYANAN_DET ,(CASE WHEN URUTAN=1 OR URUTAN=2 THEN ? ELSE NULL END) NIP_PETUGAS,? as ID_PELAYANAN,? as ID_JENIS_PAJAK,? as ID_JENIS_PELAYANAN, URUTAN,NAMA as NAMA_SOP,DESKRIPSI as DESKRIPSI_SOP, '90025001' as ID_STATUS,(CASE WHEN URUTAN=1 OR URUTAN=2 THEN SYSDATE ELSE NULL END) MULAI,(CASE WHEN URUTAN=1 THEN SYSDATE ELSE NULL END) SELESAI,(CASE WHEN URUTAN=1 THEN 0 ELSE NULL END) DURASI,(CASE WHEN URUTAN=2 THEN 1 ELSE 0 END) STATUS_AKTIF
            FROM BPHTB_TBL_REF_TEMPLATE_PELAYANAN WHERE ID_JNS_PELAYANAN_DET=?", [$idJenisPelayananDet, $source, $pelayananDetailBaru->id_pelayanan, $pelayananDetailBaru->id_jenis_pajak, $idJenisPelayanan, $idJenisPelayananDet]);

        $dataPelayananProses = array_map(function ($value) {
            return (array)$value;
        }, $dataPelayananProses);

        $success = $success && DatPelayananProses::insert($dataPelayananProses);

        $masaPajakTanggal = $cleanData['masapajak'];

        $jumlahPajakYangDibayar = $this->_getJumlahPajakDibayar($cleanData['nop'], $cleanData['masapajak'], $cleanData['tahunpajak']);
        $jumlahPajakYangDibayar = $jumlahPajakYangDibayar->jumlahbayar ? $jumlahPajakYangDibayar->jumlahbayar : 0;

        $pembetulan = 0;
        $pembetulanSebelumnya = $this->_pembetulanKe($pelayananDetailBaru->id_nopd, $cleanData['masapajak'], $cleanData['tahunpajak']);
        if ($pembetulanSebelumnya != null){
            $pembetulan = $pembetulanSebelumnya + 1;
        }

        $sptpd = new DatSptpd([
            'id_nopd' => $pelayananDetailBaru->id_nopd,
            'id_pelayanan' => $pelayananDetailBaru->id_pelayanan,
            'masa_pajak' => $masaPajakTanggal,
            'tanggal' => date('Y-m-d'),
            'omset' => $cleanData['dasarpengenaanpajak'],
            'id_jns_pajak' => $idJenisPajak,
            'status' => '90025001',
            'asal' => null,
            'tgl_rekam' => date('Y-m-d'),
            'status_usulan' => null,
            'tahun_pajak' => $cleanData['tahunpajak'],
            'pajak_terhutang' => $cleanData['pajakterutang'],
            'pajak_yang_dibayar' => $jumlahPajakYangDibayar,
            'pembetulan' => $pembetulan,
            'nip_approval' => null,
            'nama_tanda_terima' => null,
            'tgl_tanda_terima' => null,
            'nip_tanda_terima' =>null,
        ]);

        $success = $success && $sptpd->save();
        foreach ($cleanData['datapembayaran'] as $omsetId => $omset){
            $volume = (!empty($omset['volume'])) ? $omset['volume'] : null;
            $sptpdDetail = new DatSptpdDetail([
                'id_sptpd' => $sptpd->id,
                'id_pelayanan' => $pelayananDetailBaru->id_pelayanan,
                'id_nop' => $sptpd->id_nopd,
                'masa_pajak' => $sptpd->masa_pajak,
                'tahun_pajak' => $sptpd->tahun_pajak,
                'id_fasilitas' => $omsetId,
                'omset' => $omset['omset'],
                'volume' => $volume,
                'tgl_lapor' => date('Y-m-d'),
                'tgl_rekam' => date('Y-m-d'),
            ]);

            $success = $success && $sptpdDetail->save();
        }

        $success = $success && $this->_uploadDokumenHcp($jenisPelayananDetail, $pelayananBaru, $pelayananDetailBaru, $cleanData);

        if (!$success){
            throw new Exception("Proses Simpan Pelayanan Coretax Gagal.");
        }

        return $pelayananBaru;
    }

    public function template()
    {
        $pendukungs = RefPDKGSPTPD::where('jenispajak', $this->kodejenispajakref)->orderBy('idpendukung', 'asc')->get();
        $details = Fasilitas::where('kdjenispajak', $this->kodejenispajaksp2d)->orderBy('kdfasilitas', 'asc')->get();

        return (new TemplateExport($pendukungs, $details))->download('Template SP2D - ' . $this->jenispajak . '.xlsx');
    }

    public function import(Request $request)
    {
        set_time_limit(0); //Menghapus limit execution time saat function berjalan
        $rules = [
            'dataLaporan' => 'required|file|mimes:xls,xlsx|max:3000',
            'dataLampiran' => 'required|file|mimes:zip|max:3000'];
        $messages = [
            'dataLaporan.required' => 'Data Laporan tidak boleh kosong!',
            'dataLampiran.required' => 'Data Lampiran tidak boleh kosong!',
            'dataLaporan.file' => 'Data Lampiran bukan sebuah file!',
            'dataLampiran.file' => 'Data Lampiran bukan sebuah file!',
            'dataLaporan.mimes' => 'Data Laporan yang di upload hanya boleh dengan extensi xlx,xlsx',
            'dataLampiran.mimes' => 'Data Lampiran yang di upload hanya boleh dengan extensi zip',
            'dataLaporan.max' => 'Data yang di upload maximal berukuran 3 Mb',
            'dataLampiran.max' => 'Data yang di upload maximal berukuran 3 Mb',
        ];
        Validator::make($request->all(), $rules, $messages)->validate();
        $fileLaporan = $request->dataLaporan;
        $fileLampiran = $request->dataLampiran;
        $zipContent = Zip::open($fileLampiran);
        $listFiles = $zipContent->listFiles();

        foreach ($listFiles as $content) {
            $contentExtension = substr(strrchr($content, '.'), 1);
            if (!in_array($contentExtension, ['jpeg', 'jpg', 'png', 'pdf'])) {
                session()->flash('error', "Maaf isi file zip hanya boleh berekstensi .jpeg, .jpg, .png, .pdf");
                return redirect('wp/' . $request->segment(2) . '/mass_insert');
            }
        }

        // Unload data persheet
        $getDataExcel = Excel::toCollection(new CollectionImport, $fileLaporan);
        if (isset($getDataExcel[1])) {
            if ((count($getDataExcel[0][0]) != 5) || (count($getDataExcel[1][0]) != 5)) {
                session()->flash('error', "Ada masalah dengan file excel Anda, silahkan download dan gunakan template excel yang baru!");
                return redirect('wp/' . $request->segment(2) . '/mass_insert');
            }
        } else {
            session()->flash('error', "Ada masalah dengan file excel Anda, silahkan download dan gunakan template excel yang baru!");
            return redirect('wp/' . $request->segment(2) . '/mass_insert');
        }

        $this->extractImportData($getDataExcel[0]);
        $dataDetail = $this->importData;
        $this->extractImportData($getDataExcel[1]);
        $dataPendukung = $this->importData;

        foreach ($dataDetail as $detail) {
            if (empty($detail['nopd'])) {
                continue;
            }
            $findNopdDetail = RefSP2D::select('nop')->where('nop', $detail['nopd'])->count();
            if ($findNopdDetail < 1) {
                session()->flash('error', "Maaf NOPD " . $detail['nopd'] . " yang anda masukan di Sheet Detail tidak valid!");
                return redirect('wp/' . $this->slug . '/mass_insert');
            }
            if (!is_numeric($detail['jumlahbayar'])) {
                session()->flash('error', "Maaf Jumlah bayar " . $detail['jumlahbayar'] . " tidak valid!");
                return redirect('wp/' . $this->slug . '/mass_insert');
            }
            if (!empty($detail['nopd']) && !empty($detail['masapajak']) && !empty($detail['tahunpajak']) && !empty($detail['idfasilitas'])) {
                $nopd['detail'][] = $detail['nopd'];
                $collection[$detail['nopd'] . "-" . $detail['masapajak'] . "-" . $detail['tahunpajak']]['nopd'] = $detail['nopd'];
                $collection[$detail['nopd'] . "-" . $detail['masapajak'] . "-" . $detail['tahunpajak']]['masapajak'] = $detail['masapajak'];
                $collection[$detail['nopd'] . "-" . $detail['masapajak'] . "-" . $detail['tahunpajak']]['tahunpajak'] = $detail['tahunpajak'];
                $collection[$detail['nopd'] . "-" . $detail['masapajak'] . "-" . $detail['tahunpajak']]['dataDetail'][] = $detail;
            }
        }
        foreach ($dataPendukung as $pendukung) {
            if (empty($pendukung['nopd'])) {
                continue;
            }

            $findNopdPendukung = RefSP2D::select('nop')->where('nop', $pendukung['nopd'])->count();
            if ($findNopdPendukung < 1) {
                session()->flash('error', "Maaf NOPD " . $pendukung['nopd'] . " yang anda masukan di Sheet Pendukung tidak valid!");
                return redirect('wp/' . $this->slug . '/mass_insert');
            }
            if (!empty($pendukung['nopd']) && !empty($pendukung['masapajak']) && !empty($pendukung['tahunpajak']) && !empty($pendukung['idpendukung'])) {
                if (!in_array($pendukung['namafile'], $listFiles)) {
                    continue;
                }
                $findIdPendukung = RefPDKGSPTPD::select(['idpendukung'])->where('idpendukung', $pendukung['idpendukung'])->where('jenispajak', $request->koderef)->first();
                if (empty($findIdPendukung)) {
                    session()->flash('error', "Maaf ID Pendukung " . $pendukung['idpendukung'] . " yang anda masukan di Sheet Pendukung tidak valid/tidak ditemukan!");
                    return redirect('wp/' . $this->slug . '/mass_insert');
                }
                $nopd['pendukung'][] = $pendukung['nopd'];
                $collection[$pendukung['nopd'] . "-" . $pendukung['masapajak'] . "-" . $pendukung['tahunpajak']]['nopd'] = $pendukung['nopd'];
                $collection[$pendukung['nopd'] . "-" . $pendukung['masapajak'] . "-" . $pendukung['tahunpajak']]['masapajak'] = $pendukung['masapajak'];
                $collection[$pendukung['nopd'] . "-" . $pendukung['masapajak'] . "-" . $pendukung['tahunpajak']]['tahunpajak'] = $pendukung['tahunpajak'];
                $collection[$pendukung['nopd'] . "-" . $pendukung['masapajak'] . "-" . $pendukung['tahunpajak']]['dataPendukung'][] = $pendukung;
            }
        }
        $generatedSequence = sequences('SEQ_M_SPTPD_BULK');

        // Staging process
        foreach ($collection as $keyLaporan => $data) {
            $objek = RefSp2d::select('npwp', 'kdjenispajak', 'kdklasifikasi', 'nama_op', 'alamat_op')
                ->with(['tarifpajak'])
                ->where('nop', $data['nopd'])->first();

            $BillSP2D = BillSP2D::selectRaw("SUM(pokok)+SUM(kenaikan)+SUM(denda)+SUM(bunga) AS jumlah_telah_dibayar, SUM(bunga) AS jumlah_sanksi")
                ->where("kodeobjek", $data['nopd'])
                ->whereRaw("substr(periode,2,4) = '" . $data['tahunpajak'] . "'")
                ->whereRaw("substr(periode,6,2) = LPAD('" . $data['masapajak'] . "',2,0)")
                ->where("status", "SUDAH BAYAR")
                ->where("jenis", "SETORAN MASA")
                ->first();

            $tarif = $objek->tarifpajak->tarifpajak / 100;

            $laporanDB[$keyLaporan]['npwpd'] = $objek['npwp'];
            $laporanDB[$keyLaporan]['jenispajak'] = $objek['kdjenispajak'];
            $laporanDB[$keyLaporan]['idklasifikasi'] = $objek['kdklasifikasi'];
            $laporanDB[$keyLaporan]['sanksiadministrasi'] = $BillSP2D->jumlah_sanksi;
            $laporanDB[$keyLaporan]['pajaksudahbayar'] = $BillSP2D->jumlah_telah_dibayar;
            $laporanDB[$keyLaporan]['nopd'] = $data['nopd'];
            $laporanDB[$keyLaporan]['masapajak'] = $data['masapajak'];
            $laporanDB[$keyLaporan]['tahunpajak'] = $data['tahunpajak'];
            $laporanDB[$keyLaporan]['jumlahcetak'] = 0;

            $jumlahOmset[$keyLaporan] = 0;
            if (isset($data['dataDetail'])) {
                foreach ($data['dataDetail'] as $detail) {
                    $findIdFasilitas = Fasilitas::select(['kdfasilitas'])->where('kdfasilitas', $detail['idfasilitas'])->count();
                    if ($findIdFasilitas < 1) {
                        session()->flash('error', "Maaf ID Fasilitas yang anda masukan di Sheet Pendukung tidak valid!");
                        return redirect('wp/' . $request->segment(2) . '/mass_insert');
                    }
                    $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['idfasilitas'] = $detail['idfasilitas'];
                    $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['fasilitaslain'] = 0;
                    $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['jumlah'] = $detail['jumlahbayar'];
                    $jumlahOmset[$keyLaporan] += $detail['jumlahbayar'];
                }
            }

            $pajakTerutang = $jumlahOmset[$keyLaporan] * $tarif;
            $pajakLebihBayar = (intval($laporanDB[$keyLaporan]['pajaksudahbayar']) - (intval($pajakTerutang) + intval($laporanDB[$keyLaporan]['sanksiadministrasi'])));
            $pajakKurangBayar = (intval($pajakTerutang) + intval($laporanDB[$keyLaporan]['sanksiadministrasi'])) - intval($laporanDB[$keyLaporan]['pajaksudahbayar']);
            $laporanDB[$keyLaporan]['pajaklebihbayar'] = max(0, $pajakLebihBayar);
            $laporanDB[$keyLaporan]['pajakkurangbayar'] = max(0, $pajakKurangBayar);
            $laporanDB[$keyLaporan]['dpp'] = $jumlahOmset[$keyLaporan];
            $laporanDB[$keyLaporan]['tarifpajak'] = $objek->tarifpajak->tarifpajak;
            $laporanDB[$keyLaporan]['status'] = 0;
            $laporanDB[$keyLaporan]['entriby'] = "BULK" . $generatedSequence;
            if (isset($data['dataPendukung'])) {
                foreach ($data['dataPendukung'] as $pendukung) {
                    $explodeExt = explode('.', $pendukung['namafile']);
                    $ext = end($explodeExt);
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['idpendukung'] = $pendukung['idpendukung'];
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['islampiran'] = "0";
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['pdkglain'] = "0";
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['filetype'] = $ext;
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['filelampiran'] = $pendukung['namafile'];
                }
            }
        }

        $folder = Auth::user()->nik_npwp_nokehakiman . "depepe";
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
        // Saving process
        foreach ($laporanDB as $laporan) {
            $dblaporan = $laporan;
            unset($dblaporan['detail'], $dblaporan['pendukung']);
            $msptpd = MSPTPDSP2D::create($dblaporan);
            if (isset($laporan['detail'])) {
                foreach ($laporan['detail'] as $detail) {
                    $detail['idsptpd'] = $msptpd->id;
                    DBayarSPTPDSP2D::create($detail);
                }
            }
            if (isset($laporan['pendukung'])) {
                foreach ($laporan['pendukung'] as $pendukung) {
                    $pendukung['idsptpd'] = $msptpd->id;
                    $zipContent->extract($destination, $pendukung['filelampiran']);
                    $ref = RefPDKGSPTPD::where('idpendukung', $pendukung['idpendukung'])->where('jenispajak', $request->koderef)->first();
                    $oldName = $destination . "/" . $pendukung['filelampiran'];
                    $newFileName = str_replace('/', '_', $ref->deskripsi) . date('dmyhis') . $laporan['nopd'] . $laporan['tahunpajak'] . $laporan['masapajak'] . '.' . $pendukung['filetype'];
                    $newPath = $destination . "/" . $newFileName;
                    $rename = rename($oldName, $newPath);
                    if ($rename) {
                        $pendukung['filelampiran'] = $newFileName;
                    }
                    PdkgSPTPDSP2D::create($pendukung);
                }
            }
        }

        $laporanNameFile = "Laporan-" . $generatedSequence . "." . $fileLaporan->extension();
        $lampiranNameFile = "Laporan-" . $generatedSequence . "." . $fileLampiran->extension();
        $fileLaporan->move($destination, $laporanNameFile);
        $fileLampiran->move($destination, $lampiranNameFile);

        $msptpd = new MSPTPDBulk;
        $msptpd->id = $generatedSequence;
        $msptpd->entriby = Auth::user()->nik_npwp_nokehakiman;
        $msptpd->filelaporan = $laporanNameFile;
        $msptpd->filependukung = $lampiranNameFile;
        $msptpd->status = 1;
        $msptpd->keterangan = "Mass Insert telah berhasil.";
        $msptpd->save();

        session()->flash('success', "Mass Insert telah berhasil");
        return redirect('wp/' . $request->segment(2) . '/mass_insert');

    }

    private $importData;
    public function extractImportData($data)
    {
        $header = Arr::get($data, '0');
        $data = Arr::except($data, ['0', '1']);
        foreach ($data as $parentKey => $val) {
            foreach ($val as $key => $detail) {
                $result[$parentKey][$header[$key]] = $detail;
            }
        }

        // kalo pake return, key nya hilang
        $this->importData = collect($result)->toArray();
    }


    /**
     * Cek Pelaporan Sebelumnya
     *
     * $nop string NOPD
     * $masapajak int masa pajak yang dipilih
     * $tahunpajak int tahun pajak
     * $id_sptpd int id_sptpd untuk pengecekan jika edit
     * $isPelaporanPetugas bool pelaporan sebelumnya ada dari petugas
     */
    private function _pelaporanSebelumnya($nop, $masapajak, $tahunpajak, $id_sptpd = null, $isPelaporanPetugas = false){

        $nop = $this->_formatNopSp2dCoretax($nop);

        $objek = ref_sp2d($nop);

        $datSptpd = DatSptpd::where('masa_pajak', $masapajak)
                        ->where('id_nopd', $objek->id_nopd)
                        ->where('tahun_pajak', $tahunpajak)
                        ->whereIn('status', [RefParam::STATUS_AKTIF, RefParam::STATUS_SELESAI]);

        if ($isPelaporanPetugas){
            $datSptpd->whereHas('pelayanan', function($query) {
                $query->where('nip_petugas', '!=', self::DEFAULT_NIP_PETUGAS);
            });
        }

        if (!empty($id_sptpd)){
            $sptpd = $this->_getDataPelaporan($id_sptpd);
            $datSptpd->where('id_pelayanan', '!=', $sptpd->id_pelayanan_coretax);
        }

        return $datSptpd->count();
    }

    public function validate_masa_pajak($nop, $masapajak, $tahunpajak, $id_sptpd = null)
    {
        $nop = $this->_formatNopSp2d($nop);
        return json_encode([
            'laporan' => $this->_pelaporanSebelumnya($nop, $masapajak, $tahunpajak, $id_sptpd),
            'laporanPetugas' => $this->_pelaporanSebelumnya($nop, $masapajak, $tahunpajak, $id_sptpd, true),
            'laporanDraft' => $this->_pelaporanDraft($nop, $masapajak, $tahunpajak),
        ]);
    }

    private function _pelaporanDraft($nop, $masapajak, $tahunpajak){
        return MSPTPDSP2D::where(['nopd' => $nop, 'masapajak' => $masapajak, 'tahunpajak' => $tahunpajak, 'status' => '0' ])->count();
    }

    private function _getJumlahPajakDibayar($nop, $masapajak, $tahunpajak, $id_sptpd = null){
        $nopPajol = $this->_formatNopSp2d($nop);
        // return json_encode($nopPajol);
        $jumlahPelaporanSebelumnya = $this->_pelaporanSebelumnya($nopPajol, $masapajak, $tahunpajak, $id_sptpd);

        $nop = $this->_formatNopSp2dCoretax($nop);

        $objekPajak = ref_sp2d($nop);

        $masaPajakTanggal = $this->_generateMasaPajak([
            'masapajak' => $masapajak,
            'tahunpajak' => $tahunpajak
        ]);
        // $masaPajakTanggal = Carbon::parse($masaPajakTanggal)->format('Y-m-d');
        // return json_encode($masaPajakTanggal);

        $masaPajakTanggal = (!empty($masapajak)) && (!empty($tahunpajak)) ? Carbon::parse($masaPajakTanggal)->format('Y-m-d') : $masaPajakTanggal;
        $pembayaranKe = $jumlahPelaporanSebelumnya + 1;
        // return json_encode(Carbon::parse($masaPajakTanggal)->format('Y-m-d'));
        return DatPembayaran::selectRaw('SUM(jml_pokok) as jumlahbayar, 0 AS jumlahbunga')
                            ->where('id_nopd', $objekPajak->id_nopd)
                            ->whereIn('id_jenis_setoran', [self::JENIS_SETORAN_MASA, self::JENIS_SETORAN_PERBAIKAN])
                            ->where('masa_pajak_awal', $masaPajakTanggal)
                            ->where('pembayaran_ke', $pembayaranKe)
                            ->where('id_status', DatPembayaran::STATUS_AKTIF)
                            ->where('tahun_pajak', $tahunpajak)
                            ->firstOrFail();
    }


    private function _getJumlahPajakDibayarSum($nop, $masapajak, $tahunpajak, $id_sptpd = null){
        $nopPajol = $this->_formatNopSp2d($nop);
        // return json_encode($nopPajol);
        $jumlahPelaporanSebelumnya = $this->_pelaporanSebelumnya($nopPajol, $masapajak, $tahunpajak, $id_sptpd);

        $nop = $this->_formatNopSp2dCoretax($nop);

        $objekPajak = ref_sp2d($nop);

        $masaPajakTanggal = $this->_generateMasaPajak([
            'masapajak' => $masapajak,
            'tahunpajak' => $tahunpajak
        ]);
        // $masaPajakTanggal = Carbon::parse($masaPajakTanggal)->format('Y-m-d');
        // return json_encode($masaPajakTanggal);

        $masaPajakTanggal = (!empty($masapajak)) && (!empty($tahunpajak)) ? Carbon::parse($masaPajakTanggal)->format('Y-m-d') : $masaPajakTanggal;
        $pembayaranKe = $jumlahPelaporanSebelumnya + 1;
        // return json_encode(Carbon::parse($masaPajakTanggal)->format('Y-m-d'));
        return DatPembayaran::selectRaw('SUM(jml_pokok) as jumlahbayar, SUM(jml_bunga) AS jumlahbunga')
                            ->where('id_nopd', $objekPajak->id_nopd)
                            ->whereIn('id_jenis_setoran', [self::JENIS_SETORAN_MASA, self::JENIS_SETORAN_PERBAIKAN])
                            ->where('masa_pajak_awal', $masaPajakTanggal)
                            ->where('pembayaran_ke', $pembayaranKe)
                            ->where('id_status', DatPembayaran::STATUS_AKTIF)
                            ->where('tahun_pajak', $tahunpajak)
                            ->firstOrFail();
    }

    // public function jumlah_pajak_telah_dibayar($nop, $masapajak, $tahunpajak, $id_sptpd = null)
    // {
    //     return json_encode($this->_getJumlahPajakDibayar($nop, $masapajak, $tahunpajak, $id_sptpd));
    // }

    public function jumlah_pajak_telah_dibayar($nop, $masapajak, $tahunpajak, $id_sptpd = null)
    {
        if($id_sptpd == "all"){
            $id_sptpd = null;
        }

        if (empty($tahunpajak)) {
            $jumlahPajakDibayar = $this->_getJumlahPajakDibayar($nop, $masapajak, $tahunpajak, $id_sptpd);
            $tarif = 0;

            $result = [
                'jumlahPajakDibayar' => $jumlahPajakDibayar,
                'tarif' => $tarif,
            ];

            return json_encode($result);
        } else {


            $object = ref_sp2d(MyHelper::formatNopCoretax($nop));
            $tarif = $this->_getTarifPajak($object, $tahunpajak, $masapajak);
            // return json_encode($tarif);

            $result = [
                'jumlahPajakDibayar' => $this->_getJumlahPajakDibayar($nop, $masapajak, $tahunpajak, $id_sptpd),
                'tarif' => $tarif,
            ];

            return json_encode($result);
        }
    }

    public function jumlah_pajak_telah_dibayar_sum($nop, $masapajak, $tahunpajak, $id_sptpd = null)
    {
        if($id_sptpd == "all"){
            $id_sptpd = null;
        }

        if (empty($tahunpajak)) {
            $jumlahPajakDibayar = $this->_getJumlahPajakDibayarSum($nop, $masapajak, $tahunpajak, $id_sptpd);
            $tarif = 0;

            $result = [
                'jumlahPajakDibayar' => $jumlahPajakDibayar,
                'tarif' => $tarif,
            ];

            return json_encode($result);
        } else {


            $object = ref_sp2d(MyHelper::formatNopCoretax($nop));
            $tarif = $this->_getTarifPajak($object, $tahunpajak, $masapajak);
            // return json_encode($tarif);

            $result = [
                'jumlahPajakDibayar' => $this->_getJumlahPajakDibayarSum($nop, $masapajak, $tahunpajak, $id_sptpd),
                'tarif' => $tarif,
            ];

            return json_encode($result);
        }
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
                $response['message']  = $result["response"];
                Log::error('Gagal Simpan Virtual Account', $result);
            }
        }catch(Throwable $ex){
            Log::error($ex);
        }

        return json_encode($response);
    }

    private function _getListActiveAndHistory(){
        $userId = $this->_getUserId();
        $params = [
            "user_id" => $userId,
        ];
        $response = VirtualAccountHelper::getHistory($params);
        Log::info($response);
        Log::info($params);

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

            $result['id'] = $this->generateId($result);

            return $result;
        });
    }

    private function _getUserId(){
        return Auth::user()->userid;
    }

    /**
     * generate key identifier
     */
    private function generateId($params){
        return  $params['jenispajakid'].'-'.$params['nopd'].'-'.$params['kodebayar'].'-'.$params['noskpd'];
    }

    /**
     * Format indonesia currency
     */
    private function _formatCurrency($amount){
        return 'Rp. '.fnumber($amount);
    }

    public function formPembayaranBatch(Request $request)
    {
        $url = request()->segment(2);
        // $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
        $carabayar = CaraBayar::where([
            ['isparent', '=', 1],
            ['isaktif', '=', 1]
        ])->whereIn('carabayarid', [1, 2, 3])->get();

        $param = MParameter::where('id', 9)->first();
        $user = Auth::User();
        if ($param->param_value !== $user->nik_npwp_nokehakiman) {
            session()->flash('error', 'Anda tidak memiliki akses untuk mengakses halaman tersebut');
            return redirect()->back()->withErrors(['Anda tidak memiliki akses untuk mengakses halaman tersebut']);
        }

        $kodejenispajakref = '00';
        switch ($url) {
            case 'restoran':
                $kodejenispajakref = '06';
                break;
            case 'hotel':
                $kodejenispajakref = '05';
                break;
            case 'hiburan':
                $kodejenispajakref = '07';
                break;
            case 'hiburan':
                $kodejenispajakref = '10';
                break;
            default:
                $kodejenispajakref = '00';
                break;
        }

        $objects = RefSp2d::where('kdjenispajak', $kodejenispajakref)->where('no_ktp', $user->nik_npwp_nokehakiman)->get();
        return view('wp/sp2d/form_pembayaran_batch', compact('carabayar','url', 'objects', 'kodejenispajakref'));
    }

    public function formPembayaranBatchSubmit(Request $request)
    {
        $response = array(
            'status' => false,
            'message' => 'Terjadi kesalahan',
            'data' => null,
            'filename' => null
        );

        DB::beginTransaction();
        $directory = public_path('invoice/batch/'.auth()->user()->nik_npwp_nokehakiman);
        try {
            $tahun_pajak_collection = collect($request->tahun_pajak);
            $is_isset_index = $tahun_pajak_collection->filter()->keys()->toArray();
            if (count($is_isset_index) < 1) {
                throw new Exception("Belum ada objek pajak yang di terisi untuk memproses pembayaran", 1);
            }
            // $directory = public_path('invoice/batch/'.auth()->user()->nik_npwp_nokehakiman);
            $ref_jenis_setoran = jenisSetoran($request->jenispajakid);

            if (empty($ref_jenis_setoran))
                    throw new Exception("Referensi jenis setoran tidak ditemukan", 1);
            // return json_encode($ref_jenis_setoran);


            if (!File::isDirectory($directory)) {
                File::makeDirectory($directory,0777,true);
            }else{
                File::deleteDirectory($directory);
                File::makeDirectory($directory,0777,true);
            }

            foreach ($is_isset_index as $key) {
                $m_sspd = new MSSPD;
                $m_sspd->sspdid = sequences('SEQ_SSPD');
                $m_sspd->pajakuserid = $m_sspd->sspdid;
                $m_sspd->tahunpajak = $request->tahun_pajak[$key];
                $m_sspd->masapajak = $request->masa_pajak[$key];
                $m_sspd->ipaddress = $request->ip();
                $m_sspd->noobjekpajak = $request->nopd[$key];
                $m_sspd->save();

                $object = ref_sp2d_nop($request->nopd[$key]);


                //cek exist on draft
                $exist = DB::table('VW_SP2D_PEMBAYARAN_ALL')->where([
                    ['tahunpajak', '=', $request->tahun_pajak[$key]],
                    ['masapajak', '=', $request->masa_pajak[$key]],
                    ['kodeobjek', '=', $request->nopd[$key]],
                    ['status', '=', 'INVOICE']
                ])->first();

                if ((!empty($exist)) && ($object->sifat_objek == '6006001'))
                    throw new Exception("NOPD ".$request->nopd[$key]." Masa Pajak [".$request->tahun_pajak[$key]."-".$request->masa_pajak[$key]."] Sudah Membuat Kode Bayar (".$exist->kodebayar.") dan Belum Di Bayar", 1);

                if (empty($object) || ($object == 'not'))
                    throw new Exception("Data objek ".$request->nopd[$key]." tidak ditemukan", 1);

                $total_pembayaran = 0;
                foreach ($ref_jenis_setoran as $item) {
                    // return json_encode($request->input($item->jenissetoran)[$key]);
                    $d_sspd = new DSSPD;
                    $d_sspd->id = sequences('SEQ_SSPD_DETAIL');
                    $d_sspd->sspdid = $m_sspd->sspdid;
                    $d_sspd->jenissetoranid = $item->jenissetoranid;
                    $d_sspd->norekening = $object->kodejenis->kd_rekening;
                    $d_sspd->jumlah = $request->input($item->jenissetoran)[$key] ?? 0;
                    $d_sspd->save();

                    $total_pembayaran += $d_sspd->jumlah;
                }

                $mbayarpajak = new MBayarPajak;
                $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
                $mbayarpajak->kodebayar = kodebayar($request->jenispajakid);
                $mbayarpajak->kode = $m_sspd->sspdid;
                $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
                $mbayarpajak->userid = auth()->user()->userid;
                $mbayarpajak->carabayarid = $request->bank;
                $mbayarpajak->status = 0;
                $mbayarpajak->sspd_input = 'WP';
                $mbayarpajak->save();

                $dbayarpajak = new DBayarPajak;
                $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
                $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                $dbayarpajak->pajakuserid = auth()->user()->userid;
                $dbayarpajak->nilai = $total_pembayaran;
                $dbayarpajak->thnpajak = $request->tahun_pajak[$key];
                $dbayarpajak->masapajak = $request->masa_pajak[$key];
                $dbayarpajak->tanggal = date('Ymd');
                $dbayarpajak->pokok = $request->input('pokok')[$key];
                $dbayarpajak->bunga = $request->input('bunga')[$key];
                $dbayarpajak->denda = $request->input('denda')[$key];
                $dbayarpajak->sanksi = $request->input('sanksi')[$key];
                $dbayarpajak->nopd = $object->nop;
                $dbayarpajak->npwpd = $object->npwp;
                $dbayarpajak->no_skpd = 0;
                $dbayarpajak->kd_rekening = $object->kodejenis->kd_rekening;
                $dbayarpajak->kd_bunga = $object->kodejenis->kd_bunga;
                $dbayarpajak->kd_denda = $object->kodejenis->kd_denda;
                $dbayarpajak->kd_sanksi = $object->kodejenis->kd_sanksi;
                $dbayarpajak->nama_objek = $object->nama_op;
                $dbayarpajak->alamat_objek = $object->alamat_op;
                $dbayarpajak->save();

                if (($object->sifat_objek == '6006001')) {
                    $msptpdsp2ddraft = new MSPTPDSP2DDraft;
                    // $msptpdsp2ddraft->id = sequences('SEQ_M_SPTPD_DRAFT');
                    $msptpdsp2ddraft->npwpd = $object->npwp;
                    $msptpdsp2ddraft->jenispajak = $request->jenispajakid;
                    $msptpdsp2ddraft->idklasifikasi = $object->kdklasifikasi;
                    $msptpdsp2ddraft->sanksiadministrasi = $dbayarpajak->bunga + $dbayarpajak->denda + $dbayarpajak->sanksi;
                    $msptpdsp2ddraft->pajaksudahbayar = $dbayarpajak->pokok;
                    $msptpdsp2ddraft->pajaklebihbayar = 0;
                    $msptpdsp2ddraft->pajakkurangbayar = 0;
                    $msptpdsp2ddraft->tglentri = date('Y-m-d H:i:s');
                    $msptpdsp2ddraft->nopd = $object->nop;
                    $msptpdsp2ddraft->masapajak = $request->masa_pajak[$key];
                    $msptpdsp2ddraft->tahunpajak = $request->tahun_pajak[$key];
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


                $qrisResponse = null;
                $dataWp = (object)array(
                    'nama_wp' => $object->nama_op,
                    'alamat_op' => $object->alamat_op,
                    'nop' => $object->nop
                );
                $pdf = PDF::loadView('wp.hotel.invoice', compact('dataWp', 'dbayarpajak', 'mbayarpajak', 'qrisResponse'));
                $filename = $directory.'/'.'invoice_' . $object->nop.'_'.$mbayarpajak->kodebayar.'_'.$request->tahun_pajak[$key].'_'.$request->masa_pajak[$key] . '.pdf';
                $pdf->save($filename);

            }

            $zipFilePath = public_path('invoice/batch/'.auth()->user()->nik_npwp_nokehakiman.'.zip');

            $zip = new ZipArchive();
            if ($zip->open($zipFilePath, ZipArchive::CREATE) !== true) {
                return response()->json(['error' => 'Failed to create ZIP archive'], 500);
            }

            $files = File::allFiles($directory);
            foreach ($files as $file) {
                $zip->addFile($file->getPathname(), $file->getRelativePathname());
            }

            $zip->close();

            $zipBase64 = base64_encode(file_get_contents($zipFilePath));

            unlink($zipFilePath);
            if (File::isDirectory($directory)) {
                File::deleteDirectory($directory);
            }

            $response['status'] = true;
            $response['message'] = 'Berhasil memproses data';
            $response['data'] = $zipBase64;
            $response['filename'] = 'invoice_batch_'.auth()->user()->nik_npwp_nokehakiman.'_'.time().'.zip';
            session()->flash('success', 'Kode bayar berhasil dibuat');
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $response['status'] = false;
            $response['message'] = $e->getMessage();
            Log::error($e);
            Log::error($e->getMessage());

            if (File::isDirectory($directory)) {
                File::deleteDirectory($directory);
            }
        }

        return $response;
    }

    public function batalKodeBayar(Request $request)
    {
        $response = array(
            'status' => false,
            'message' => 'Terjadi kesalahan',
            'data' => null,
            'filename' => null
        );
        DB::beginTransaction();

        try {
            $mBayar = MBayarPajak::where('kodebayar', $request->kodebayar)->first();
            $dBayarPajak = DBayarPajak::where('bayarpajakid', $mBayar->bayarpajakid)->first();
                $newDBayarPajak = $dBayarPajak->replicate();
                $newDBayarPajak->bayarpajakdetilid = $dBayarPajak->bayarpajakid;
                $newDBayarPajak->setTable('tbl_d_bayar_pajak_history')->save();
            DBayarPajak::where('bayarpajakid', $mBayar->bayarpajakid)->delete();

                $newMBayarPajak = $mBayar->replicate();
                $newMBayarPajak->bayarpajakid =  $mBayar->bayarpajakid;
                $newMBayarPajak->setTable('tbl_m_bayar_pajak_history')->save();
            MBayarPajak::where('kodebayar', $request->kodebayar)->delete();
            if (empty($request->tipe) || $request->tipe != 'UMUM') {
                MSPTPDSP2DDraft::where('kodebayar', $request->kodebayar)->update([
                    'status' => 3
                ]);
            }

            $response['status'] = true;
            $response['message'] = 'Kodebayar berhasil dibatalkan';
            $response['data'] = $mBayar;
            session()->flash('success', 'Kodebayar berhasil di batalkan');
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $response['status'] = false;
            $response['message'] = $e->getMessage();
            Log::error($e);
            Log::error($e->getMessage());

        }

        return $response;
    }

    public function getTambahPelaporanBatch($nop){
        // return json_encode($nop);
        // return json_encode(MyHelper::formatNopCoretax($nop));

        $user = Auth::User();
        $title = $this->jenispajak;
        $slug = $this->slug;
        $jns_pajak = $this->kodejenispajakref;
        $jenisPelayananDetail = $this->_getJenisPelaporan($slug);

        $omsets = $this->_getOmset();
        $pendukungs = $this->_getListDokumenPendukung($jenisPelayananDetail);

        foreach ($omsets as $kog => $og) {
            foreach ($og as $kng => $ng) {
                foreach ($ng as $ko => $o) {
                    $g[$o->id_param] = $o->nm_lookup;
                }
            }
        }

        $p = [
            'dasarpengenaanpajak'           => 'DPP',
            'tarifpajak'                    => 'TARIF %',
            'pajakterutang'                 => 'PAJAK TERHUTANG',
            'sanksiadministrasi'            => 'SANKSI ADMINISTRASI',
            'jumlahpajakyangtelahdibayar'   => 'JUMLAH PAJAK YANG TELAH DIBAYAR',
            'pajakkurangbayar'              => 'PAJAK KURANG BAYAR',
            'pajaklebihbayar'               => 'PAJAK LEBIH BAYAR',
            'pajakyangharusdibayar'         => 'PAJAK YANG HARUS DIBAYAR'
        ];

        $sect1 = json_encode($g);
        $sect2 = json_encode($p);
        $sect3 = json_encode($pendukungs);

        $list = MSPTPDSP2D::with('refSP2D')->where('status', '0');

        if ($nop == "all") {
            $list->where([
                ['npwpd', '=', $user->nik_npwp_nokehakiman],
                ['jenispajak', '=', $jns_pajak]
            ]);
        } else {
            $nop = MyHelper::formatNopSp2dLama($nop);
            $list->where('nopd', $nop);
        }
        $list = $list->get();

        if($list->count() == 0){
            return redirect('wp/'.$this->slug)->with('error', 'Data tidak ditemukan.');
        }
        // return json_encode($list);
        foreach ($list as $object) {
            $objct = ref_sp2d(MyHelper::formatNopCoretax($object->nopd));
            // return json_encode($objct);
            $object->nama_op = (!empty($objct)) ? $objct->nama_op : '-';
            $object->alamat_op = (!empty($objct)) ? $objct->alamat_op : '-';
            $object->klasifikasi = (!empty($objct)) ? $objct->klasifikasi : '-';
        }
        // return json_encode($list);
        $bulan = bulan();

        return view('wp/sp2d/form_pelaporan_batch', compact('title', 'slug', 'pendukungs', 'jns_pajak', 'sect1', 'sect2', 'sect3', 'list', 'bulan'));
    }


    public function postTambahPelaporanBatch(Request $request){

        set_time_limit(0);
        if(!$request->datapembayaran){
            return redirect()->back()->with('error', 'Data Pelaporan yang dtambahkan harus diisi!')->withInput();
        }

        $success = false;
        $len = count($request->datapembayaran);
        $success_len = 0;

        DB::beginTransaction();
        DB::connection('coretax')->beginTransaction();

        foreach ($request->datapembayaran as $k => $v) {

            $sptpd = MSPTPDSP2D::find($k);
            $cleanData = [];
            $nop = $request->nop[$k];
            $data = $this->_validasiPelaporanBatch($request, $k, $nop, $k);
            foreach ($data as $kd => $d) {
                $cleanData[$kd] = $d[$k];
            }

            $cleanData['nop'] = $nop;
            $cleanData['idsptpd'] = $k;

            try{
                $datPelayananBaru = $this->_insertToCoretax($cleanData);

                if ($datPelayananBaru && $datPelayananBaru->id_pelayanan){
                    $success = true;
                    $cleanData['id_pelayanan_coretax'] = $datPelayananBaru->id_pelayanan;
                }

                $success = $success && $this->_updateDataRegistrasi($cleanData, $sptpd);

                if ($success){
                    $success_len++;
                } else {
                    throw new Exception("Gagal Input Semua Data");
                }
            }catch(Exception $ex){
                DB::rollBack();
                DB::connection('coretax')->rollBack();
                Log::error($ex, ['context' => 'pelaporan-sp2d-'.$this->slug, 'data' => $cleanData]);
            }
        }

        if($success_len == $len){
            DB::commit();
            DB::connection('coretax')->commit();

            return redirect('wp/'.$this->slug)->with('success', 'Data Pelaporan berhasil ditambahkan.');
        }else{
            DB::rollBack();
            DB::connection('coretax')->rollBack();
            Log::error($ex, ['context' => 'pelaporan-sp2d-'.$this->slug, 'data' => []]);
            return redirect()->back()->with('error', 'Data Pelaporan gagal ditambahkan. Silahkan hubungi administrator!')->withInput();
        }
    }


    private function _validasiPelaporanBatch($request, $k, $nop, $sptpd_id){

        $rules = [
            'tahunpajak.'.$k => 'required|integer|min:1|digits_between: 1,5',
            'agree.'.$k => ['required'],
            'masapajak.'.$k => ['required', Rule::in(array_keys(bulan())), 'integer', 'min:1', 'max:12'],
        ];

        $messageAttributes = [
            'tahunpajak.'.$k => 'Tahun Pajak',
            'masapajak.'.$k => 'Masa Pajak',
            'agree.'.$k => "Persetujuan",
            'dasarpengenaanpajak.'.$k => 'Dasar Pengenaan Pajak',
            'pajakterutang.'.$k => 'Pajak Terutang',
            'sanksiadministrasi.'.$k => 'Sanksi Administrasi',
            'jumlahpajakyangtelahdibayar.'.$k => 'Jumlah Pajak Yang Telah Dibayar',
            'pajakkurangbayar.'.$k => 'Pajak Kurang Bayar',
            'pajaklebihbayar.'.$k => 'Pajak Lebih Bayar',
            'pajakyangharusdibayar.'.$k => 'Pajak Yang Harus Dibayar',
        ];

        $omsets = $this->_getOmset();

        $listDataPembayaran = [
            'datapembayaran' => []
        ];

        foreach ($omsets as $groupOmset){
            foreach ($groupOmset as $group){
                foreach ($group as $omset){
                    $listDataPembayaran['datapembayaran'][$k][$omset->id_param]['omset'] = MyHelper::removeCurrency($request->input('datapembayaran.'.$k.'.'.$omset->id_param.'.omset'));
                    $rules['datapembayaran.'.$k.'.'.$omset->id_param.'.omset'] = ['min:0'];
                    $messageAttributes['datapembayaran.'.$k.'.'.$omset->id_param.'.omset'] = 'Pembayaran Dari '.$omset->nm_lookup;

                    $volume = $request->input('datapembayaran.'.$k.'.'.$omset->id_param.'.volume', null);
                    $listDataPembayaran['datapembayaran'][$k][$omset->id_param]['volume'] = !empty($volume) ? MyHelper::removeCurrency($volume) : null;
                    $rules['datapembayaran.'.$k.'.'.$omset->id_param.'.volume'] = ['nullable'] ;
                    $messageAttributes['datapembayaran.'.$k.'.'.$omset->id_param.'.volume'] = 'Volume '.$omset->nm_lookup;
                }
            }
        }
        $currentDatapembayaran = $request->input('datapembayaran', []);
        $newDatapembayaran = array_replace_recursive($currentDatapembayaran, $listDataPembayaran['datapembayaran']);
        $request->merge(['datapembayaran' => $newDatapembayaran]);

        $fields = [
            'dasarpengenaanpajak',
            'pajakterutang',
            'sanksiadministrasi',
            'jumlahpajakyangtelahdibayar',
            'pajakkurangbayar',
            'pajaklebihbayar',
            'pajakyangharusdibayar',
        ];

        foreach ($fields as $field) {
            $value = $request->input($field, []);
            $value[$k] = MyHelper::removeCurrency($request->$field[$k]);
            $request->merge([$field => $value]);
        }

        $nop = $this->_formatNopSp2dCoretax($nop);
        $jumlahPembayaran = $this->jumlah_pajak_telah_dibayar($nop, $request->masapajak[$k], $request->tahunpajak[$k], $sptpd_id);
        $jumlahPembayaran = json_decode($jumlahPembayaran);


        $object = ref_sp2d($nop);
        $tarifpajak = $this->_getTarifPajak($object, $request->tahunpajak[$k], $request->masapajak[$k]);
        $sanksiAdministrasi = $jumlahPembayaran->jumlahPajakDibayar->jumlahbunga ? $jumlahPembayaran->jumlahPajakDibayar->jumlahbunga : 0;
        $jumlahBayar = $jumlahPembayaran->jumlahPajakDibayar->jumlahbayar ? $jumlahPembayaran->jumlahPajakDibayar->jumlahbayar : 0;
        $dpp = 0;

        foreach ($listDataPembayaran['datapembayaran'][$k] as $pembayaran){
            $dpp += $pembayaran['omset'];
        }
        $pajakTerutang = (int) ($dpp * $tarifpajak / 100);

        $pajakKurangBayar = (int) (($pajakTerutang + $sanksiAdministrasi) - $jumlahBayar);
        $pajakLebihBayar = (int) ($jumlahBayar - ($pajakTerutang + $sanksiAdministrasi));
        $pajakLebihBayar = max(0, $pajakLebihBayar);
        $pajakKurangBayar = max(0, $pajakKurangBayar);
        $pajakYangHarusDibayar = max(0, $pajakKurangBayar);

        $rules = array_merge($rules, [
            'dasarpengenaanpajak.'.$k => ['required','numeric','size:'.$dpp],
            'pajakterutang.'.$k => ['required','numeric', 'size:'.$pajakTerutang],
            'sanksiadministrasi.'.$k => ['required', 'numeric', 'size:'.$sanksiAdministrasi],
            'jumlahpajakyangtelahdibayar.'.$k => ['required', 'numeric', 'size:'.$jumlahBayar, 'gte:'.$pajakTerutang],
            'pajakkurangbayar.'.$k => ['required', 'numeric', 'size:'.$pajakKurangBayar],
            'pajaklebihbayar.'.$k => ['required', 'numeric','size:'.$pajakLebihBayar],
            'pajakyangharusdibayar.'.$k => ['required', 'numeric', 'size:'.$pajakYangHarusDibayar],
        ]);

        $jenisPelayananDetail = $this->_getJenisPelaporan($this->slug);
        $listDokumen = $this->_getListDokumenPendukung($jenisPelayananDetail);

        foreach ($listDokumen as $key => $dokumen){
            $rules['imagedokumenpendukung.'.$k.'.'.$dokumen->id_template_dok_pel] = [$dokumen->ket_optional == 1 ? 'required' : '', 'mimes:jpg,jpeg,png,pdf','max:3000'];
            $messageAttributes['imagedokumenpendukung.'.$k.'.'.$dokumen->id_template_dok_pel] = 'Data Pendukung '.$dokumen->lampiran_dokumen. ' ' . $dokumen->nm_sub_detail ;
        }

        $validator = Validator::make($request->all(),
        $rules,
        [
            'mimes' => ':attribute harus file dengan tipe: :values.',
            'max' => ':attribute tidak boleh lebih besar :max kilobytes.',
            'size' => ':attribute harusnya sama dengan :size.',
            'gte' => ':attribute harus lebih besar atau sama dengan :value.'
        ],
        $messageAttributes);

        return $validator->validate();
    }

    public function jml_pajak_telah_dibayar($nop, $masapajak, $tahunpajak, $id_sptpd)
    {
        $object = ref_sp2d($this->_formatNopSp2dCoretax($nop));
        $tarif = $this->_getTarifPajak($object, $tahunpajak, $masapajak);
        $sptpd = MSPTPDSP2D::find($id_sptpd);

        $result = [
            'jumlahPajakDibayar' => $sptpd,
            'tarif' => $tarif,
        ];

        return json_encode($result);
    }

}
