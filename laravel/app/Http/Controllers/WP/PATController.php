<?php

namespace App\Http\Controllers\WP;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\BillPAT;
use App\Model\CaraBayar;
use App\Model\MBayarPajak;
use App\Model\DBayarPajak;

// model dan helper VA
use App\Model\JenisPajak;
use App\Model\RefCaraBayar;
use App\Model\RefPetunjukBayar;
use App\Helpers\VirtualAccountHelper;
use Illuminate\Support\Facades\Log;
use Auth,DB,PDF,DateTime;

class PATController extends Controller
{
    const BERDASARKAN_SKPD = 'skpd';
    const BERDASARKAN_KODEBAYAR = 'kodebayar';
    const STATUS_BLM_TERBAYARKAN = 'Belum Terbayarkan';
    const STATUS_TAGIHAN_BELUM_DIBAYAR = 'Tagihan Belum Dibayar';
    const JENIS_PEMBAYARAN_KODE_BAYAR = 'KODE BAYAR';

    public $detailPembayaran=[];
    public $dataWp=[];
    public $vw_bill=[];
    public function __construct(){
            $this->middleware('auth:web');
    }

    public function index(){
        $user = Auth::User();
        $title = 'Pajak Air Tanah';
        $objects = DB::select("SELECT * FROM VW_REF_PAT WHERE
        NO_KTP='$user->nik_npwp_nokehakiman' OR NPWP_PUSAT='$user->nik_npwp_nokehakiman'");
        return view('wp.pat.index', compact('objects', 'user', 'title'));
    }

    public function pat_detail(Request $request){
        $nopd=$request->nopd;
        $object = DB::select("SELECT A.*, (SELECT B.UNITKERJA from TBL_REF_KANTOR B where B.KODEUNIT_PAT=A.UNIT_ID ) UNITKERJA from VW_REF_PAT A WHERE NOPD='$nopd'")[0];
        return json_encode($object);
    }

    public function get_dtpembayaran(Request $request,$nopd=null){
        $columns = array(
            0 => 'no',
            1 => 'nopd',
            2 => 'bulan_skpd',
            3 => 'tahun_skpd',
            4 => 'vakreg',
            5 => 'alamat_op',
            6 => 'keterangan',
        );

        $totalPembayaran = BillPAT::with('mbayarpajak')->where('nopd', $nopd)->count();
        $totalFiltered = $totalPembayaran;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        if ($order == 'no') {
            $order = 'nopd';
            $dir = 'asc';
        }

        if (empty($request->input('search.value'))) {
            $pembayarans = BillPAT::with('mbayarpajak')->where('nopd', $nopd)->orderBy('tahun_skpd', 'desc')->orderBy('bulan_skpd', 'desc')
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $pembayaran = BillPAT::with('mbayarpajak')->where('nopd', $nopd)->orderBy('tahun_skpd', 'desc')->orderBy('bulan_skpd', 'desc')
            ->where(function($query) use ($search) {
                $query->whereRaw('lower(bulan_skpd) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(tahun_skpd) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(vakreg) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(pajak_terutang) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(alamat_objek) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(nopd) LIKE (?)', "%{$search}%");
            });
            $pembayarans = $pembayaran
            ->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir)
            ->get();

                $totalFiltered = count($pembayarans);
        }
        foreach ($pembayarans as $object) {
            $object->pajak_terutang="Rp. ".fnumber($object->pajak_terutang);
            if ($object->status_bayar == "SUDAH DIBAYAR") {
                $object->keterangan =
                '<a target="_blank" href="/wp/pat/get/bukti_pembayaran/'.$object->nopd.'/'.$object->nomor_skpd.'" title="bukti" target="_blank" class="btn btn-block btn-success"> BUKTI LUNAS
                </a>';
            }
            else if($object->status_bayar == 'BELUM DIBAYAR' && !empty($object->mbayarpajak['kodebayar'])) {
                $object->keterangan =
                '<a target="_blank" href="/wp/pat/faktur/'.$object->nopd.'/'.$object->mbayarpajak['kodebayar'].'" title="bukti" class="btn btn-block btn-warning"> Cetak Kode Bayar
                </a>';
            }
            else {
                $object->keterangan = '<a target="_blank" href="/wp/pat/kodebayar/'.$object->nopd.'/'.$object->nomor_skpd.'" title="kodebayar" class="btn btn-block btn-primary">Buat Kode Bayar</a>';
            }
        }
        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPembayaran),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $pembayarans,
        );
        echo json_encode($json_data);
    }

    public function kodebayar($nopd,$nomor_skpd){
        $dataWp = DB::select("SELECT A.*, (SELECT B.UNITKERJA from TBL_REF_KANTOR B where B.KODEUNIT_PAT=A.UNIT_ID ) UNITKERJA from VW_REF_PAT A WHERE NOPD='$nopd'")[0];

        $detailPembayaran = DB::select("SELECT
        NULL NPWP, a.NAMA_WP NAMA, a.ALAMAT_OP ALAMAT, '".$nomor_skpd."' NOSKPD, b.KD_REKENING, b.KD_SANKSI, b.KD_BUNGA, b.KD_DENDA
        FROM VW_REF_PAT a LEFT JOIN VW_REF_KODE_JENIS b
        ON a.KDJENIS = b.KD_PAJAK
        WHERE a.VAKREG = '".$dataWp->vakreg."'")[0];

        $vw_bill=DB::select("SELECT nilai_ketetapan as jumlah_bayar,tahun_skpd,bulan_skpd FROM VW_BILL_PAT WHERE NOMOR_SKPD='$nomor_skpd'")[0];

        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
        $detailPembayaran->jumlah_bayar=$vw_bill->jumlah_bayar;
        // dd($dataWp,$detailPembayaran,$vw_bill);

        session()->flash('success', "Kode bayar berhasil di buat!");
        return view('wp.pat.kodebayar', compact('dataWp', 'detailPembayaran', 'carabayar', 'nopd'));
    }

    public function generateKodeBayar(Request $request, $nopd, $nomor_skpd){
        $userid = Auth::User()->userid;

        $dataWp = DB::select("SELECT A.*, (SELECT B.UNITKERJA from TBL_REF_KANTOR B where B.KODEUNIT_PAT=A.UNIT_ID ) UNITKERJA from VW_REF_PAT A WHERE NOPD='$nopd'")[0];

        $detailPembayaran = DB::select("SELECT
        NULL NPWP, a.NAMA_WP NAMA, a.ALAMAT_OP ALAMAT, '".$nomor_skpd."' NOSKPD, b.KD_REKENING, b.KD_SANKSI, b.KD_BUNGA, b.KD_DENDA
        FROM VW_REF_PAT a LEFT JOIN VW_REF_KODE_JENIS b
        ON a.KDJENIS = b.KD_PAJAK
        WHERE a.VAKREG = '".$dataWp->vakreg."'")[0];

        $vw_bill=DB::select("SELECT npwpd, nomor_skpd, nilai_ketetapan as jumlah_bayar,tahun_skpd,bulan_skpd, tgl_jth_tempo_bayar FROM VW_BILL_PAT WHERE NOMOR_SKPD='$nomor_skpd'")[0];

        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();

        $sequenceNextId = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
        $kodebayar=kodebayar("4");

        $mbayarpajak = new MBayarPajak;
        $mbayarpajak->bayarpajakid = $sequenceNextId->nextid;
        $mbayarpajak->kodebayar = $kodebayar;
        $mbayarpajak->kode = $nomor_skpd;
        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
        $mbayarpajak->userid = $userid;
        $mbayarpajak->carabayarid = $request->bank;
        if($request->bank == 84 || $request->bank == 83) {
            $mbayarpajak->status = 3;
        } else {
            $mbayarpajak->status = 0;
        }
        $mbayarpajak->sspd_input = 'WP';

        $env = config('app.env');

        if($mbayarpajak->save()) {
            $dual_d = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
            $dbayarpajak = new DBayarPajak;
            $dbayarpajak->bayarpajakdetilid = $dual_d->nextid;
            $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
            $dbayarpajak->pajakuserid = $userid;
            $dbayarpajak->nilai = $vw_bill->jumlah_bayar;
            $dbayarpajak->thnpajak = $vw_bill->tahun_skpd;
            $dbayarpajak->masapajak = $vw_bill->bulan_skpd;
            $dbayarpajak->tanggal = date('Ymd');
            $dbayarpajak->pokok = $vw_bill->jumlah_bayar;
            $dbayarpajak->bunga = 0;
            $dbayarpajak->denda = 0;
            $dbayarpajak->sanksi = 0;
            $dbayarpajak->nopd = $nopd;
            $dbayarpajak->npwpd = $vw_bill->npwpd;
            $dbayarpajak->no_skpd = $vw_bill->nomor_skpd;
            $dbayarpajak->kd_rekening = $detailPembayaran->kd_rekening;
            $dbayarpajak->kd_bunga = $detailPembayaran->kd_bunga;
            $dbayarpajak->kd_denda = $detailPembayaran->kd_denda;
            $dbayarpajak->kd_sanksi = $detailPembayaran->kd_sanksi;
            $dbayarpajak->nama_objek = $detailPembayaran->nama;
            $dbayarpajak->alamat_objek = $detailPembayaran->alamat;
            if ($dbayarpajak->save()) {
                if($request->bank == 84) {
                    if(!empty($vw_bill) || !empty($detailPembayaran)) {
                        $tanggal = date("Y-m-d");
                        $tgl_jth_tempo = date('Y-m-d', strtotime('+14 day', strtotime($tanggal)));
                        $no_skpd = 0;

                        // DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                        // (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                        // [$mbayarpajak->kodebayar, substr($detailPembayaran->nama, 0, 30), $vw_bill->tgl_jth_tempo_bayar, intval($vw_bill->jumlah_bayar), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($detailPembayaran->alamat, 0, 45), $dbayarpajak->pokok, $dbayarpajak->bunga, $dbayarpajak->denda, $dbayarpajak->sanksi, str_replace(".", "", $vw_bill->npwpd), str_replace(".", "", $nopd), $nomor_skpd, $dbayarpajak->thnpajak, $dbayarpajak->masapajak]);

                        if($env == 'production' || $env == 'staging') {
                            DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                            (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, thnpajak, masapajak)
                            VALUES
                            (:kode_bayar, :nm_wp, :tgl_jatuh_tempo, :pajak_yg_harus_dibayar, :kd_rekening, :kd_sanksi, :kd_bunga, :kd_denda, :alamat_wp, :nilai_pokok, :nilai_bunga, :nilai_denda, :nilai_sanksi, :npwpd, :nopd, :thnpajak, :masapajak)',
                            [
                                ':kode_bayar' => $mbayarpajak->kodebayar,
                                ':nm_wp' => substr($detailPembayaran->nama, 0, 30),
                                ':tgl_jatuh_tempo' => $vw_bill->tgl_jth_tempo_bayar,
                                ':pajak_yg_harus_dibayar' => intval($vw_bill->jumlah_bayar),
                                ':kd_rekening' => $dbayarpajak->kd_rekening,
                                ':kd_sanksi' => $dbayarpajak->kd_sanksi,
                                ':kd_bunga' => $dbayarpajak->kd_bunga,
                                ':kd_denda' => $dbayarpajak->kd_denda,
                                ':alamat_wp' => substr($detailPembayaran->alamat, 0, 45),
                                ':nilai_pokok' => $dbayarpajak->pokok,
                                ':nilai_bunga' => $dbayarpajak->bunga,
                                ':nilai_denda' => $dbayarpajak->denda,
                                ':nilai_sanksi' => $dbayarpajak->sanksi,
                                ':npwpd' => str_replace(".", "", $vw_bill->npwpd),
                                ':nopd' => str_replace(".", "", $nopd),
                                ':thnpajak' => $dbayarpajak->thnpajak,
                                ':masapajak' => $dbayarpajak->masapajak
                            ]);
                        } else {
                            DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_SPOPD_DEV.BAPENDA.JAKARTA.GO.ID
                            (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                            [$mbayarpajak->kodebayar, substr($detailPembayaran->nama, 0, 30), $vw_bill->tgl_jth_tempo_bayar, intval($vw_bill->jumlah_bayar), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($detailPembayaran->alamat, 0, 45), $dbayarpajak->pokok, $dbayarpajak->bunga, $dbayarpajak->denda, $dbayarpajak->sanksi, str_replace(".", "", $vw_bill->npwpd), str_replace(".", "", $nopd), $dbayarpajak->thnpajak, $dbayarpajak->masapajak]);
                        }

                        $int = array(
                            "nama_bank" => 'DKI',
                            "tanggal_request" => date("Y-m-d"),
                            "user_id" => $this->_getUserId(),
                            "total_amount" => intval($vw_bill->jumlah_bayar),
                            "data_billing" => [[
                                "kode_payment" => "2000",
                                "kode_billing" => $mbayarpajak->kodebayar,
                                "kd_jenis_pajak" => '04',
                                "nama_jenis_pajak" => 'PAT',
                                "tanggal_jatuh_tempo" => $vw_bill->tgl_jth_tempo_bayar,
                                "nominal" => intval($vw_bill->jumlah_bayar),
                                "nop" => str_replace(".", "", $nopd),
                                "no_skpd" => $nomor_skpd
                            ]]
                        );
                        $res = $this->create_va($int);
                        $json = json_decode($res, true);
                    } else {
                        session()->flash('error', 'Pembayaran PAT gagal.');
                        return redirect('wp/pat');
                    }
                }

                else if($request->bank == 83) {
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
                        str_replace(".", "", $nopd),
                        $nomor_skpd,
                        $dbayarpajak->thnpajak,
                        $dbayarpajak->masapajak
                    ]
        );


                    // Set jam jatuh tempo ke 23:59
                    $vw_bill->tgl_jth_tempo_bayar = (new DateTime($vw_bill->tgl_jth_tempo_bayar))->setTime('23', '59', '59');

                    $vw_bill->isJatuhTempo = $vw_bill->tgl_jth_tempo_bayar < new DateTime();
                    $qrExpiry =  custom_date_diff(new DateTime(), $vw_bill->tgl_jth_tempo_bayar, 'minutes');

                    // if($vw_bill->isJatuhTempo == false && ($penjumlahan+$adminFee) <= $limitQris) {
                    if(($penjumlahan+$adminFee) <= $limitQris) {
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
                                    return redirect('wp/pat');
                                } else {
                                    session()->flash('error', 'Kode  Qris gagal dibuat');
                                    return redirect('wp/pat');
                                }
                            }
                        }
                    } else {
                        $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                        $mbayarpajak->kodebayar);
                        if($hapus){
                            session()->flash('error', 'Tagihan sudah jatuh tempo, sudah dibayar atau tagihan lebih dari Rp. 10.000.000,-');
                            return redirect('wp/pat');
                        } else {
                            session()->flash('error', 'Kode Bayar Qris gagal dibuat');
                            return redirect('wp/pat');
                        }
                    }
                }

                // $history_va = $this->_getListActiveAndHistory()['history'][0];
                $history_va = $this->_getListActiveAndHistory()['active'];
                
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
                    
                    if ($mbayarpajak->kodebayar == $history_va['dataSet'][0]['kodebayar']) {
                        $history_va['noVa'];
                    } else {
                        $history_va['noVa'];
                    }
                    $adminFee = config('bprd.bayar.va.adminfee');

                    if($json['status'] == false) {
                        session()->flash('error', 'Pembayaran PAT gagal.');
                        return redirect('wp/pat');
                    } else {
                        $pdf = PDF::loadView('wp.pat.invoice', compact('dataWp','dbayarpajak','mbayarpajak', 'petunjukbayarvirtual1', 'petunjukbayarvirtual2', 'petunjukbayarvirtual3', 'petunjukbayarvirtual4', 'petunjukbayarvirtual5', 'petunjukbayarvirtual6', 'petunjukbayarvirtual7', 'petunjukbayarvirtual8', 'carabayar1', 'carabayar2', 'carabayar3', 'carabayar4', 'carabayar5', 'carabayar6', 'carabayar7', 'carabayar8', 'history_va', 'adminFee'));
                    }
                } else {
                    $history_va['noVa'] = '-';

                    $pdf = PDF::loadView('wp.pat.invoice', compact('dataWp','dbayarpajak','mbayarpajak', 'history_va'));
                }
                // return redirect('wp/pat')
                if($request->bank != 83){
                    return $pdf->stream('invoice_preview.pdf',['Attachment'=>0]);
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

    public function getInvoice($nopd,$kodebayar){
        $dataWp = DB::select("SELECT A.*, (SELECT B.UNITKERJA from TBL_REF_KANTOR B where B.KODEUNIT_PAT=A.UNIT_ID ) UNITKERJA from VW_REF_PAT A WHERE NOPD='$nopd'")[0];

        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
        $mbayarpajak = MBayarPajak::where('kodebayar', $kodebayar)->first();
        $dbayarpajak = DBayarPajak::where('bayarpajakid', $mbayarpajak->bayarpajakid)->first();

        return [
            'dataWp'=>$dataWp,
            'carabayar'=>$carabayar,
            'mbayarpajak'=>$mbayarpajak,
            'dbayarpajak'=>$dbayarpajak
        ];
    }

    public function faktur($nopd, $kodebayar){
        $dataInvoice=$this->getInvoice($nopd,$kodebayar);

        if($dataInvoice['mbayarpajak']['carabayarid'] == 84) {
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
                $history_va = $this->_getListActiveAndHistory()['history'][0];
            }

            if ($dataInvoice['mbayarpajak']['kodebayar'] == $history_va['dataSet'][0]['kodebayar']) {
                $history_va['noVa'];
            } else {
                $history_va['noVa'];
            }
            $adminFee = config('bprd.bayar.va.adminfee');
        } else {
            $history_va['noVa'] = '-';
        }

        if($dataInvoice['mbayarpajak']['carabayarid'] == 84) {
            return view('wp.pat.faktur',[
                'dataWp'        =>$dataInvoice['dataWp'],
                'carabayar'     =>$dataInvoice['carabayar'],
                'mbayarpajak'   =>$dataInvoice['mbayarpajak'],
                'dbayarpajak'   =>$dataInvoice['dbayarpajak'],
                'petunjukbayarvirtual1' =>$petunjukbayarvirtual1,
                'petunjukbayarvirtual2' =>$petunjukbayarvirtual2,
                'petunjukbayarvirtual3' =>$petunjukbayarvirtual3,
                'petunjukbayarvirtual4' =>$petunjukbayarvirtual4,
                'petunjukbayarvirtual5' =>$petunjukbayarvirtual5,
                'petunjukbayarvirtual6' =>$petunjukbayarvirtual6,
                'petunjukbayarvirtual7' =>$petunjukbayarvirtual7,
                'petunjukbayarvirtual8' =>$petunjukbayarvirtual8,
                'carabayar1'            =>$carabayar1,
                'carabayar2'            =>$carabayar2,
                'carabayar3'            =>$carabayar3,
                'carabayar4'            =>$carabayar4,
                'carabayar5'            =>$carabayar5,
                'carabayar6'            =>$carabayar6,
                'carabayar7'            =>$carabayar7,
                'carabayar8'            =>$carabayar8,
                'history_va'            =>$history_va,
                'adminFee'              =>$adminFee
            ]);
        } else {
            return view('wp.pat.faktur',[
                'dataWp'        =>$dataInvoice['dataWp'],
                'carabayar'     =>$dataInvoice['carabayar'],
                'mbayarpajak'   =>$dataInvoice['mbayarpajak'],
                'dbayarpajak'   =>$dataInvoice['dbayarpajak'],
                'history_va'    =>$history_va
            ]);
        }
    }

    public function cetak($nopd, $kodebayar){
        $dataInvoice=$this->getInvoice($nopd,$kodebayar);

        if($dataInvoice['mbayarpajak']['carabayarid'] == 84) {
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
                $history_va = $this->_getListActiveAndHistory()['history'][0];
            }

            if ($dataInvoice['mbayarpajak']['kodebayar'] == $history_va['dataSet'][0]['kodebayar']) {
                $history_va['noVa'];
            } else {
                $history_va['noVa'];
            }
            $adminFee = config('bprd.bayar.va.adminfee');
        } else {
            $history_va['noVa'] = '-';
        }

        if($dataInvoice['mbayarpajak']['carabayarid'] == 84) {
            $pdf = PDF::loadView('wp.pat.invoice', [
                'dataWp'        =>$dataInvoice['dataWp'],
                'carabayar'     =>$dataInvoice['carabayar'],
                'mbayarpajak'   =>$dataInvoice['mbayarpajak'],
                'dbayarpajak'   =>$dataInvoice['dbayarpajak'],
                'petunjukbayarvirtual1' =>$petunjukbayarvirtual1,
                'petunjukbayarvirtual2' =>$petunjukbayarvirtual2,
                'petunjukbayarvirtual3' =>$petunjukbayarvirtual3,
                'petunjukbayarvirtual4' =>$petunjukbayarvirtual4,
                'petunjukbayarvirtual5' =>$petunjukbayarvirtual5,
                'petunjukbayarvirtual6' =>$petunjukbayarvirtual6,
                'petunjukbayarvirtual7' =>$petunjukbayarvirtual7,
                'petunjukbayarvirtual8' =>$petunjukbayarvirtual8,
                'carabayar1'            =>$carabayar1,
                'carabayar2'            =>$carabayar2,
                'carabayar3'            =>$carabayar3,
                'carabayar4'            =>$carabayar4,
                'carabayar5'            =>$carabayar5,
                'carabayar6'            =>$carabayar6,
                'carabayar7'            =>$carabayar7,
                'carabayar8'            =>$carabayar8,
                'history_va'            =>$history_va,
                'adminFee'              =>$adminFee
            ]);
        } 
        elseif($dataInvoice['mbayarpajak']['carabayarid'] == 83){
            $thn_pajak = $dataInvoice['dbayarpajak']['thnpajak'];
            $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$kodebayar;$thn_pajak' ORDER BY CREATED_DT DESC");
            $qrisResponse = json_decode($qrisData[0]->qris_result, true);
            $dataWp= Auth::user();
            $dbayarpajak = DBayarPajak::where('bayarpajakid', $dataInvoice['mbayarpajak']['bayarpajakid'])->first();
            $mbayarpajak = MBayarPajak::where('bayarpajakid', $dataInvoice['mbayarpajak']['bayarpajakid'])->first();

            $pdf = PDF::loadView('wp.pat.invoice', compact('dataWp', 'dbayarpajak', 'mbayarpajak','qrisResponse'));
                                // return redirect('wp/pat')
             return $pdf->stream('invoice_preview.pdf', ['Attachment' => 0]);
        }
        else {
            $pdf = PDF::loadView('wp.pat.invoice', [
                'dataWp'        =>$dataInvoice['dataWp'],
                'carabayar'     =>$dataInvoice['carabayar'],
                'mbayarpajak'   =>$dataInvoice['mbayarpajak'],
                'dbayarpajak'   =>$dataInvoice['dbayarpajak'],
                'history_va'    =>$history_va
            ]);
        }
        return $pdf->stream('invoice_preview.pdf',['Attachment'=>0]);
    }

    public function buktibayar($nopd,$nomor_skpd) {
        $dataWp = DB::select("SELECT A.*, (SELECT B.UNITKERJA from TBL_REF_KANTOR B where B.KODEUNIT_PAT=A.UNIT_ID ) UNITKERJA from VW_REF_PAT A WHERE NOPD='$nopd'")[0];
        $buktibayar=DB::select("SELECT nilai_ketetapan as jumlah_bayar,tahun_skpd,bulan_skpd FROM VW_BILL_PAT WHERE NOMOR_SKPD='$nomor_skpd'")[0];
        // dd($dataWp,$buktibayar);
        $pdf = PDF::loadView('wp.pat.bukti_pembayaran', compact('dataWp','buktibayar', 'nomor_skpd'));
        return $pdf->stream('bukti_pembayaran.pdf');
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
}
