<?php

namespace App\Http\Controllers\WP;

use App\Helpers\RiwayatUnduhanEsppt;
use Illuminate\Http\Request;
use Illuminate\Contracts\Encryption\DecryptException;
use Ixudra\Curl\Facades\Curl;
use App\Http\Controllers\Controller;
use App\Model\BillPBB;
use App\Model\CaraBayar;
use App\Model\MBayarPajak;
use App\Model\DBayarPajak;
use App\Model\MPelunasanBertahap;
use App\Model\DPelunasanBertahap;
use App\Model\RegEsppt;
use Config;
use DateTime;
use DB, Auth, PDF;

class PBBController extends Controller
{

    use RiwayatUnduhanEsppt;

    public function __construct(){
        $this->middleware('auth:web');
    }

    public function index(){
        $user = Auth::User();
        $title = 'Pajak Bumi dan Bangunan';
        $objects = DB::select("SELECT * FROM VW_REF_PBB WHERE NO_KTP='$user->nik_npwp_nokehakiman'");
        return view('wp.pbb.index', compact('objects', 'user', 'title'));
    }

    public function pbb_detail(Request $request){
        $nop=$request->nop;
        $object = DB::select("SELECT A.*,
        (SELECT UNITKERJA FROM TBL_REF_KANTOR B WHERE  B.KD_DATI2=A.KD_DATI2 AND B.KD_KECAMATAN=A.KD_KECAMATAN ) UNITKERJA
         FROM VW_REF_PBB A WHERE  NOP='$nop'")[0];
        return json_encode($object);
    }

    public function get_dtpembayaran(Request $request,$nop=null){
        $columns = array(
            0 => 'no',
            1 => 'nop',
            2 => 'alamat_op',
            3 => 'thn_pajak_sppt',
            4 => 'pbb_yg_harus_dibayar_sppt',
            5 => 'status_pembayaran',
            6 => 'cetak_sppt',
            7 => 'keterangan'
        );

        $totalPembayaran = BillPBB::with('mbayarpajak')->where('nop', $nop)->count();
        $totalFiltered = $totalPembayaran;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        if ($order == 'no') {
            $order = 'thn_pajak_sppt';
            $dir = 'desc';
        }

        if (empty($request->input('search.value'))) {
            $pembayarans = BillPBB::with('mbayarpajak')
            ->where('nop', $nop)
            ->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir)
            ->get();

        } else {
            $search = $request->input('search.value');
            $pembayaran = BillPBB::with('mbayarpajak')->where('nop', $nop)->where(function($query) use ($search) {
                    $query->whereRaw('lower(alamat_op) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(pbb_yg_harus_dibayar_sppt) LIKE (?)', "%{$search}%");
                });
            $pembayarans = $pembayaran
                ->selectRaw('ROWIDTOCHAR(rowid) as "rowid"')
                ->select('VW_BILL_PBB_PAJOL.*')
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

                $totalFiltered = $pembayaran->count();
        }

        foreach ($pembayarans as $object) {
            // Construct Salinan SPPT Link Data
            $dataURLSppt = [
                'nop' => $object->nop,
                'thn_pajak' => $object->thn_pajak_sppt
            ];
            $dataURLSpptEncrpted = encrypt($dataURLSppt);

            $object->pbb_yg_harus_dibayar_sppt= "Rp. ".fnumber($object->pbb_yg_harus_dibayar_sppt);
            if ($object->status_pembayaran == "LUNAS") {
                $object->keterangan =
                    '<a target="_blank" href="/wp/pbb/get/bukti_pembayaran/'. $object->kode .'/'. $object->nop .'" title="bukti" target="_blank" class="btn btn-block btn-success"> BUKTI LUNAS
                </a>';
                $object->cetak_sppt = '<a target="_blank" href="/wp/pbb/get/sppt/' . $dataURLSpptEncrpted . '" title="Print salinan SPPT" class="btn btn-block btn-info">
                    Cetak Salinan SPPT
                </a>';
            }
            else if($object->status_pembayaran == 'BELUM LUNAS' && !empty($object->mbayarpajak['kodebayar'])) {
                $object->keterangan =
                '<a target="_blank" href="/wp/pbb/faktur/'. $object->kode .'/'.$object->nop.'" title="bukti" class="btn btn-block btn-warning"> Cetak Kode Bayar
                </a>';
                $object->cetak_sppt = '<a target="_blank" href="/wp/pbb/get/sppt/' . $dataURLSpptEncrpted . '" title="Print salinan SPPT" class="btn btn-block btn-info">
                    Cetak Salinan SPPT
                </a>';
            }
            else {
                $object->keterangan = '<a target="_blank" href="/wp/pbb/kodebayar/' . $object->nop . '/' . $object->thn_pajak_sppt . '" title="Buat Kode Bayar" class="btn btn-block btn-primary">Buat Kode Bayar</a>';
                $object->cetak_sppt = '<a target="_blank" href="/wp/pbb/get/sppt/'. $dataURLSpptEncrpted . '" title="Print salinan SPPT" class="btn btn-block btn-info">
                    Cetak Salinan SPPT
                </a>';
            }
            $object->cetak_sppt = "";
        }
        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPembayaran),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $pembayarans,
        );
        echo json_encode($json_data);
    }

    public function kodebayar($nop, $tahun_pajak) {
        $dataWp = BillPBB::where('nop',$nop)->where('thn_pajak_sppt',$tahun_pajak)->firstOrFail();

        // $perhitungan = DB::select("SELECT
        // (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(TGL_JATUH_TEMPO_PEMBAYARAN),'DDMMYYYY') ,JML_BAYAR)+JML_BAYAR) POKOK FROM VW_BILL_PBB_PAJOL_PAJOL
        // WHERE NOP = '".$nop."' AND THN_PAJAK_SPPT = '".$tahun_pajak."'")[0];

        $perhitungan=DB::select("SELECT
        PIUTANG_POKOK POKOK, PIUTANG_BUNGA BUNGA, PIUTANG_SANKSI SANKSI, PIUTANG_DENDA DENDA, JML_BAYAR TOTAL FROM VW_BILL_PBB_PAJOL
        WHERE NOP = '".$nop."' AND THN_PAJAK_SPPT = '".$tahun_pajak."'")[0];

        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
        // dd($dataWp,$perhitungan);
        return view('wp.pbb.kodebayar', compact('dataWp', 'perhitungan', 'carabayar'));
    }

    public function generateKodeBayar(Request $request, $nop, $tahun_pajak){
        $userid = Auth::User()->userid;
        $nik_npwp_nokehakiman = Auth::User()->nik_npwp_nokehakiman;

        $detailPembayaran = DB::select("SELECT
        b.KD_REKENING, b.KD_SANKSI, b.KD_BUNGA, b.KD_DENDA, NULL NOSKPD,
        a.NM_WP NAMA, JALAN_OP || ' ' || BLOK_KAV_NO_OP ALAMAT
        FROM VW_REF_PBB a LEFT JOIN VW_REF_KODE_JENIS b
        ON a.KDJENIS = b.KD_PAJAK
        WHERE a.NOP = '".$nop."'")[0];

        $dataWp = BillPBB::where('nop',$nop)->where('thn_pajak_sppt',$tahun_pajak)->firstOrFail(); //should be $user

        // $vw_bill=DB::select("SELECT
        // (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(TGL_JATUH_TEMPO_PEMBAYARAN),'DDMMYYYY') ,JML_BAYAR)+JML_BAYAR) POKOK FROM VW_BILL_PBB_PAJOL
        // WHERE NOP = '".$nop."' AND THN_PAJAK_SPPT = '".$tahun_pajak."'")[0];
        $vw_bill=DB::select("SELECT
        PIUTANG_POKOK POKOK, PIUTANG_BUNGA BUNGA, PIUTANG_SANKSI SANKSI, PIUTANG_DENDA DENDA, JML_BAYAR TOTAL FROM VW_BILL_PBB_PAJOL
        WHERE NOP = '".$nop."' AND THN_PAJAK_SPPT = '".$tahun_pajak."'")[0];

        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();

        $sequenceNextId = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
        $kodebayar=kodebayar("13");

        $mbayarpajak = new MBayarPajak;
        $mbayarpajak->bayarpajakid = $sequenceNextId->nextid;
        $mbayarpajak->kodebayar = $kodebayar;
        $mbayarpajak->kode = $dataWp->nop.$dataWp->thn_pajak_sppt;
        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
        $mbayarpajak->userid = $userid;
        $mbayarpajak->carabayarid = $request->bank;
        $mbayarpajak->status = 0;
        $mbayarpajak->sspd_input = 'WP';

        if($mbayarpajak->save()) {
            $dual_d = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
            $dbayarpajak = new DBayarPajak;
            $dbayarpajak->bayarpajakdetilid = $dual_d->nextid;
            $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
            $dbayarpajak->pajakuserid = $userid;
            $dbayarpajak->nilai = $vw_bill->total;
            $dbayarpajak->thnpajak = $dataWp->thn_pajak_sppt;
            $dbayarpajak->masapajak = 0;
            $dbayarpajak->tanggal = date('Ymd');
            $dbayarpajak->pokok = $vw_bill->pokok;
            $dbayarpajak->bunga = $vw_bill->bunga;
            $dbayarpajak->denda = $vw_bill->denda;
            $dbayarpajak->sanksi = $vw_bill->sanksi;
            $dbayarpajak->nopd = $nop;
            $dbayarpajak->npwpd = $nik_npwp_nokehakiman;
            $dbayarpajak->no_skpd = 0;
            $dbayarpajak->kd_rekening = $detailPembayaran->kd_rekening;
            $dbayarpajak->kd_bunga = $detailPembayaran->kd_bunga;
            $dbayarpajak->kd_denda = $detailPembayaran->kd_denda;
            $dbayarpajak->kd_sanksi = $detailPembayaran->kd_sanksi;
            $dbayarpajak->nama_objek = $detailPembayaran->nama;
            $dbayarpajak->alamat_objek = $detailPembayaran->alamat;
            if ($dbayarpajak->save()) {
                $pdf = PDF::loadView('wp.pbb.invoice', compact('dataWp','dbayarpajak','mbayarpajak'));
                return $pdf->stream('invoice_preview.pdf',['Attachment'=>0]);
            } else {
                session()->flash('error', 'Pembayaran HOTEL gagal.');
            }
        }
    }

    public function getInvoice($kode, $nop){
        $dataWp = BillPBB::with('mbayarpajak')->where('nop', $nop)->where('kode',$kode)->firstOrFail();
        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
        $mbayarpajak = MBayarPajak::where('kode', $kode)->firstOrFail();
        $dbayarpajak = DBayarPajak::where('bayarpajakid', $mbayarpajak->bayarpajakid)->firstOrFail();
        return [
            'dataWp' => $dataWp,
            'carabayar' => $carabayar,
            'mbayarpajak' => $mbayarpajak,
            'dbayarpajak' => $dbayarpajak
        ];
    }

    public function faktur($kode, $nop){
        $dataInvoice = $this->getInvoice( $kode, $nop);
        return view('wp.pbb.faktur', [
            'dataWp'        => $dataInvoice['dataWp'],
            'carabayar'     => $dataInvoice['carabayar'],
            'mbayarpajak'   => $dataInvoice['mbayarpajak'],
            'dbayarpajak'   => $dataInvoice['dbayarpajak']
        ]);
    }

    public function cetak($kode, $nop){
        $dataInvoice = $this->getInvoice( $kode, $nop);
        $pdf = PDF::loadView('wp.pbb.invoice', [
            'dataWp'        => $dataInvoice['dataWp'],
            'carabayar'     => $dataInvoice['carabayar'],
            'mbayarpajak'   => $dataInvoice['mbayarpajak'],
            'dbayarpajak'   => $dataInvoice['dbayarpajak']
        ]);
        return $pdf->stream('invoice_preview.pdf', ['Attachment' => 0]);
    }

    public function buktibayar($kode, $nop){
        $dataWp = BillPBB::where("kode",$kode)->where('nop', $nop)->firstOrFail();
        // $buktibayar = DB::select("SELECT
        // (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(TGL_JATUH_TEMPO_PEMBAYARAN),'DDMMYYYY') ,JML_BAYAR)+JML_BAYAR) POKOK FROM VW_BILL_PBB_PAJOL
        // WHERE NOP = '" . $nop . "' AND KODE='".$kode."'")[0];
        $buktibayar=DB::select("SELECT
        PIUTANG_POKOK POKOK, PIUTANG_BUNGA BUNGA, PIUTANG_SANKSI SANKSI, PIUTANG_DENDA DENDA, JML_BAYAR TOTAL FROM VW_BILL_PBB_PAJOL
        WHERE NOP = '" . $nop . "' AND KODE='".$kode."'")[0];
        // dd($dataWp,$buktibayar);
        $pdf = PDF::loadView('wp.pbb.bukti_pembayaran', compact('dataWp', 'buktibayar'));
        return $pdf->stream('bukti_pembayaran.pdf');
    }

    public function sppt_pbb($nop_thnpajak){
        try {
            $decrypted = decrypt($nop_thnpajak);
            $nop = $decrypted['nop'];
            $thn_pajak = $decrypted['thn_pajak'];

            $data=DB::SELECT( "SELECT * FROM VW_REF_SAL_SPPT_PBB WHERE NOP='$nop' AND THN_PAJAK_SPPT='$thn_pajak'")[0];
            $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$nop;$thn_pajak' ORDER BY CREATED_DT DESC");
            $dataWp= Auth::user();
            $adminFee = config('bprd.bayar.qris.adminfee');
            $limitQris = config('bprd.bayar.qris.limit');
            $qrisResponse;
            // dd($data,Auth::user());

            // Set jam jatuh tempo ke 23:59
            $data->tgl_jatuh_tempo_sppt = (new DateTime($data->tgl_jatuh_tempo_sppt))->setTime('23', '59', '59');
            // $data->tgl_jatuh_tempo_sppt = (new DateTime('2020-03-08'))->setTime('23', '59', '59');

            $data->isJatuhTempo = $data->tgl_jatuh_tempo_sppt < new DateTime();
            $qrExpiry =  custom_date_diff(new DateTime(), $data->tgl_jatuh_tempo_sppt, 'minutes');

            if($data->isJatuhTempo == false && ($data->pbb_yg_harus_dibayar_sppt+$adminFee) <= $limitQris) {
                if(count($qrisData) > 0) {
                    $qrisResponse = json_decode($qrisData[0]->qris_result, true);

                    // Retry to get newer QR when bit 39 response != sukses
                    if(array_key_exists("39", $qrisResponse) && $qrisResponse["39"] != "00") {
                        $qrisResponse = getQris('913304', '100085', $nop, $qrExpiry, $dataWp->userid, $thn_pajak);
                    }
                } else if(count($qrisData) < 1) {
                    $qrisResponse = getQris('913304', '100085', $nop, $qrExpiry, $dataWp->userid, $thn_pajak);
                    if(array_key_exists("status", $qrisResponse) && $qrisResponse["status"] == "error") return $qrisResponse;
                }
            }

            // Generate PDF
            $pdf = new PDF(['format' => 'A4']);
            $pdf = PDF::loadView('wp.pbb.sppt', compact('data','dataWp', 'qrisResponse'));
            return $pdf->stream('salinan_sppt_pbb.pdf');
        } catch(DecryptException $e) {
            return "URL Tidak Valid";
        }

    }

    ##=================Bayar PBB Diangsur===================##
    public function previewKodeBayar(Request $request){
        ini_set('max_execution_time', 120);
        error_reporting(0);
        $userid = Auth::User()->userid;

        // $nik_npwp_nokehakiman = Auth::User()->nik_npwp_nokehakiman;
        $raw_nop = str_replace(',','',$request->nop);

        $wp['nop'] = str_replace('-','',$raw_nop);
        $wp['pemohon'] = $request->nama_pengunduh;
        $wp['nik_pemohon'] = $request->nik;
        $wp['email'] = $request->email;
        $wp['hp'] = $request->telp;
        $wp['nama_wp'] = $request->nama;
        $wp['lbm'] = $request->lbm;
        $wp['lbb'] = $request->lbb;
        $wp['hubungan'] = $request->hubungan;
        $wp['jum_sppt'] = str_replace(',','',$request->jum_sppt);
        $tahun_pajak = '2021';
        $nops =$wp['nop'];


        // $angsurans = DB::select("SELECT NOP, THN_PAJAK FROM (
        //     SELECT KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP NOP, THN_PAJAK FROM DAT_NON_SPPT@DBLINK_PBB_NEW
        //     )asd WHERE NOP = '$nops' AND THN_PAJAK = '$tahun_pajak'");

        $angsurans = DB::select("SELECT NOP, ANGSURAN, THN_PAJAK_SPPT FROM (
            SELECT KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP NOP, ANGSURAN, THN_PAJAK_SPPT FROM VW_PBB_STATUS_P60
            )asd WHERE NOP = '$nops' AND  ANGSURAN > 0 AND THN_PAJAK_SPPT = '$tahun_pajak'");

        $pengurangan = DB::select("SELECT NOP, PELAYANAN_PENGURANGAN, THN_PAJAK_SPPT FROM (
            SELECT KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP NOP, PELAYANAN_PENGURANGAN, THN_PAJAK_SPPT FROM VW_PBB_STATUS_P60
            )asd WHERE NOP = '$nops' AND  PELAYANAN_PENGURANGAN > 0 AND THN_PAJAK_SPPT = '$tahun_pajak'");

        if($request->jeniswp == 1 && $request->wilayah == 'injakarta') {
            $dataNik = $this->checkNIK($request->nik);
            // echo "masuk";die;
            if($dataNik['valid'] == false) {
                return redirect()->back()->withErrors(["NIK inValid"=>"NIK KTP anda tidak valid/sesuai"])->withInput();
                //return redirect('form')->withInput()->withErrors(["NIK inValid"=>"NIK KTP anda tidak valid/sesuai"]);

            }
            $wp['nik_pemohon'] = $request->nik;
        } else if($request->jeniswp == 2 || ($request->jeniswp == 1 && $request->wilayah == 'outjakarta')) {
            $dataNik = $this->checkNPWP($request->npwp);
            if($dataNik['valid'] == false) {
                return redirect()->back()->withErrors(["NPWP inValid"=>"NPWP anda tidak valid/sesuai"])->withInput();
            }
            $wp['nik_pemohon'] = $request->npwp;
        }




        $Pengajuan = DB::table('TBL_M_PELUNASAN_BERTAHAP_2020')->where('nop',  $wp['nop'])->whereYear('tgl_permohonan', 2021)->count();
        //ganti ke POS Pembayaran
        // $lunas = DB::table('VW_REF_SAL_SPPT_PBB@DBLINK_PBB_NEW')->where('nop',  $wp['nop'])->where('THN_PAJAK_SPPT', '2021')->where('STATUS_PEMBAYARAN', 'LUNAS')->count();
        // $lunas = DB::select("SELECT * from(
        // SELECT KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP NOP FROM SPOPD.PEMBAYARAN_SPPT WHERE THN_PAJAK_SPPT = '2021'
        // )a WHERE a.NOP =  '$nops' ");

            // $lunas = DB::select("SELECT * from(
            //     SELECT KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP NOP FROM PEMBAYARAN_SPPT@DBLINK_POS WHERE THN_PAJAK_SPPT = '2021'
            //     )a WHERE a.NOP =  '$nops'");

            $lunas = DB::select("SELECT a.*, KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP NOP FROM VW_PIUTANG_PBB a WHERE THN_PAJAK_SPPT = '2021' AND KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP = '$nops'");


        if($Pengajuan > 0) {
            return redirect()->back()->withErrors(["sudah diajukan"=>"Anda sudah pernah mengajukan permohonan pelunasan bertahap untuk NOP PBB ini"])->withInput();
        }else if(!empty($lunas) && $lunas <= 0) {
            return redirect()->back()->withErrors(["sudah lunas"=>"Tagihan SPPT anda sudah lunas / dibayar"]);
        }else if( !empty($angsurans) ) {
            return redirect()->back()->withErrors(["sudah permohonan pelayanan angsuran"=>"anda memiliki permohonan pelayanan angsuran"])->withInput();
        }else if( !empty($pengurangan) ) {
            return redirect()->back()->withErrors(["sudah memiliki SK pengurangan"=>"anda memiliki SK pengurangan yang telah terbit"])->withInput();
        }



        //PBB.DAT_NON_SPPT



        $isSalinanExists = DB::table('V_PBB_SAL')->where('nop',  $wp['nop'])->where('thn_pajak_sppt', '2021')->count();
        if($isSalinanExists <= 0) {
            return redirect()->back()->withErrors(["nop tidak terdaftar"=>"nop tidak terdaftar mohon cek kembali"])->withInput();
        }else{
            $salinanSppt = DB::table('V_PBB_SAL')->where('nop', $wp['nop'])->where('thn_pajak_sppt', '2021')->first();

            if($wp['lbm'] != $salinanSppt->total_luas_bumi) {
                return redirect()->back()->withErrors(["error"=>"Luas bumi tidak sesuai"])->withInput();
            }
            if($wp['lbb'] != $salinanSppt->total_luas_bang) {
                return redirect()->back()->withErrors(["error"=>"Luas bangunan tidak sesuai"])->withInput();
                $status['message'] = array_merge($status['message'], ['Luas bangunan tidak sesuai']);
            }
            if($wp['jum_sppt'] != $salinanSppt->pbb_yg_harus_dibayar_sppt) {
                return redirect()->back()->withErrors(["error"=>"Jumlah pembayaran tidak sesuai SPPT"])->withInput();;
            }
            if(strtoupper($wp['nama_wp']) != strtoupper($salinanSppt->nm_wp_sppt)) {
                return redirect()->back()->withErrors(["error"=>"Nama Wajib Pajak tidak sesuai SPPT"])->withInput();;
            }
            if($salinanSppt->pbb_yg_harus_dibayar_sppt < 1000000000) {
                return redirect()->back()->withErrors(["error"=>"Nilai SPPT PBB 2021 kurang dari RP. 1 Milyar"])->withInput();;
            }

        }



        // $dataWp = BillPBB::where('nop',$wp['nop'])->where('thn_pajak_sppt',$tahun_pajak)->firstOrFail();
        $dataWp = DB::table('V_PBB_SAL')->where('NOP',$nops)->where('thn_pajak_sppt',$tahun_pajak)->first();
        $dataPiutang = DB::select("SELECT a.*, KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP NOP FROM VW_PIUTANG_PBB a WHERE THN_PAJAK_SPPT = $tahun_pajak AND KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP = '$nops'");

        // $dataPiutang = DB::table('VW_PIUTANG_PBB')->where(DB::RAW('KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP'),$nops)->where('thn_pajak_sppt',$tahun_pajak)->first();


        // $dataPiutang = DB::table('VW_PIUTANG_PBB a')->select()

        // dd($dataPiutang[0]->piutang_pokok);

        // $perhitungan = DB::select("SELECT
        // (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(TGL_JATUH_TEMPO_PEMBAYARAN),'DDMMYYYY') ,JML_BAYAR)+JML_BAYAR) POKOK FROM VW_BILL_PBB_PAJOL
        // WHERE NOP = '".$nop."' AND THN_PAJAK_SPPT = '".$tahun_pajak."'")[0];

        // $perhitungan=DB::select("SELECT
        // PBB_YG_HARUS_DIBAYAR_SPPT TOTAL FROM VW_REF_SAL_SPPT_PBB@DBLINK_PBB_NEW
        //  WHERE NOP = '" .$wp['nop']. "' AND THN_PAJAK_SPPT = '2020' ")[0];
        $totalPotongan = (1/10)*$dataPiutang[0]->piutang_pokok;

        $total =  round($dataPiutang[0]->piutang_pokok - $totalPotongan);
        $perhitungan['total'] = $total;
        // dd($total); die;

        //Logic Angsuran
        if($request->jumlah_angsuran == 1){
            $angsuran1 = $total;

            $banyakangsuran = 1;
            $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
            // dd($dataWp,$perhitungan);
            return view('wp.pelunasan_bertahap.prev_kodebayar', compact('dataWp', 'total', 'totalPotongan', 'carabayar','angsuran1','banyakangsuran','wp'));

        }  else if($request->jumlah_angsuran == 2){
            $angsuran1 = round((1/2)*$total);
            $angsuran2 = ($total-$angsuran1);

            $banyakangsuran = 2;
            $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
            // dd($dataWp,$perhitungan);
            return view('wp.pelunasan_bertahap.prev_kodebayar', compact('dataWp', 'total', 'totalPotongan', 'carabayar','angsuran1','angsuran2','banyakangsuran','wp'));

        }   else if($request->jumlah_angsuran == 3){
            $angsuran1 = round((1/3)*$total);
            $angsuran2 = round((1/3)*$total);
            $angsuran3 = ($total-$angsuran1-$angsuran2);

            $banyakangsuran = 3;
            $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
            // dd($dataWp,$perhitungan);
            return view('wp.pelunasan_bertahap.prev_kodebayar', compact('dataWp', 'total', 'totalPotongan', 'carabayar','angsuran1','angsuran2','angsuran3','banyakangsuran','wp'));

        } else if($request->jumlah_angsuran == 4){
            $angsuran1 = round((1/4)*$total);
            $angsuran2 = round((1/4)*$total);
            $angsuran3 = round((1/4)*$total);
            $angsuran4 = ($total-$angsuran1-$angsuran2-$angsuran3);

            $banyakangsuran = 4;
            $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
            // dd($dataWp,$perhitungan);
            return view('wp.pelunasan_bertahap.prev_kodebayar', compact('dataWp', 'total', 'totalPotongan', 'carabayar','angsuran1','angsuran2','angsuran3','angsuran4','banyakangsuran','wp'));

        } else if($request->jumlah_angsuran == 5){
            $angsuran1 = round((1/5)*$total);
            $angsuran2 = round((1/5)*$total);
            $angsuran3 = round((1/5)*$total);
            $angsuran4 = round((1/5)*$total);
            $angsuran5 = ($total-$angsuran1-$angsuran2-$angsuran3-$angsuran4);

            $banyakangsuran = 5;
            $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
            // dd($dataWp,$perhitungan);
            return view('wp.pelunasan_bertahap.prev_kodebayar', compact('dataWp', 'total', 'totalPotongan', 'carabayar','angsuran1','angsuran2','angsuran3','angsuran4','angsuran5','banyakangsuran','wp'));

        } else{
            $angsuran1 = round((1/6)*$total);
            $angsuran2 = round((1/6)*$total);
            $angsuran3 = round((1/6)*$total);
            $angsuran4 = round((1/6)*$total);
            $angsuran5 = round((1/6)*$total);
            $angsuran6 = ($total-$angsuran1-$angsuran2-$angsuran3-$angsuran4-$angsuran5);

            $banyakangsuran = 6;
            $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
            // dd($dataWp,$perhitungan);
            return view('wp.pelunasan_bertahap.prev_kodebayar', compact('dataWp', 'total', 'totalPotongan', 'carabayar','angsuran1','angsuran2','angsuran3','angsuran4','angsuran5','angsuran6','banyakangsuran','wp'));
        }
            // if ($dbayarpajak->save()) {
            //     $pdf = PDF::loadView('wp.pbb.invoice', compact('dataWp','dbayarpajak','mbayarpajak'));
            //     return $pdf->stream('invoice_preview.pdf',['Attachment'=>0]);
            // } else {
            //     session()->flash('error', 'Pembayaran HOTEL gagal.');
            // }
        // }
    }


    public function newgeneratekodebayar(Request $request, $nop, $tahun_pajak){
        $userid = Auth::User()->userid;
        // $nik_npwp_nokehakiman = Auth::User()->nik_npwp_nokehakiman;
        // echo $request->angsuran[1];die;

        $Pengajuan = DB::table('TBL_M_PELUNASAN_BERTAHAP_2020')->where('nop',  $nop)->where('thn_pajak', $tahun_pajak)->count();
        $kd_propinsi = substr($nop, 0, 2);
        $kd_dati2 = substr($nop, 2, 2);
        $kd_kecamatan = substr($nop, 4, 3);
        $kd_kelurahan = substr($nop, 7, 3);
        $kd_blok = substr($nop, 10, 3);
        $no_urut = substr($nop, 13, 4);
        $kd_jns_op = substr($nop, 17, 1);

        // $statusNOP = DB::select("SELECT
        // ANGSURAN, PELAYANAN_PENGURANGAN
        // FROM VW_PBB_STATUS_P60
        // WHERE THN_PAJAK_SPPT = '".$tahun_pajak."' AND KD_PROPINSI = '".$kd_propinsi."' AND KD_DATI2 = '".$kd_dati2."' AND KD_KECAMATAN = '".$kd_kecamatan."' AND KD_KELURAHAN = '".$kd_kelurahan."' AND KD_BLOK = '".$kd_blok."' AND NO_URUT = '".$no_urut."'");

        if($Pengajuan > 0){
            session()->flash('error', 'Mohon pastikan NOP yang dimasukan belum pernah mengajukan pelunasan bertahap');
            return redirect('wp/pelunasan_bertahap/pelunasan');

        }
        //ganti ke POS Pembayaran

        $detailPembayaran = DB::select("SELECT
        b.KD_REKENING, b.KD_SANKSI, b.KD_BUNGA, b.KD_DENDA, NULL NOSKPD,
        a.NM_WP NAMA, JALAN_OP || ' ' || BLOK_KAV_NO_OP ALAMAT
        FROM VW_REF_PBB a LEFT JOIN VW_REF_KODE_JENIS b
        ON a.KDJENIS = b.KD_PAJAK
        WHERE a.NOP = '".$nop."'")[0];

        // $dataWp = BillPBB::where('nop',$nop)->where('thn_pajak_sppt','2020')->firstOrFail(); //should be $user
        $dataWp = DB::table('V_REF_SAL_NEW')->where('nop',$nop)->where('thn_pajak_sppt',$tahun_pajak)->first();


        // $vw_bill=DB::select("SELECT
        // (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(TGL_JATUH_TEMPO_PEMBAYARAN),'DDMMYYYY') ,JML_BAYAR)+JML_BAYAR) POKOK FROM VW_BILL_PBB_PAJOL
        // WHERE NOP = '".$nop."' AND THN_PAJAK_SPPT = '".$tahun_pajak."'")[0];
        // $vw_bill=DB::select("SELECT
        // KD_KECAMATAN, JML_TAGIHAN POKOK, PIUTANG_BUNGA BUNGA, PIUTANG_SANKSI SANKSI, PIUTANG_DENDA DENDA, PBB_YG_HARUS_DIBAYAR_SPPT TOTAL FROM VW_BILL_PBB_PAJOL_PAJOL
        // WHERE NOP = '".$nop."' AND THN_PAJAK_SPPT = '2020'")[0];

        /*$vw_bill=DB::select("SELECT
        KD_KECAMATAN, PBB_YG_HARUS_DIBAYAR_SPPT TOTAL FROM V_REF_SAL_NEW
        WHERE NOP = '".$nop."' AND THN_PAJAK_SPPT = ".$tahun_pajak)[0];


        $potongan = round((1/10)*$vw_bill->total);
        $total = $vw_bill->total - $potongan;*/


        $dataPiutang = DB::select("SELECT a.*, KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP NOP FROM VW_PIUTANG_PBB a WHERE THN_PAJAK_SPPT = $tahun_pajak AND KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP = '$nop'");

        $id_kantor = DB::table('TBL_REF_KANTOR')->where('kd_dati2', $kd_dati2)->where('kd_kecamatan', $dataPiutang[0]->kd_kecamatan)->first();

        $totalPotongan = 0;
        $total =  round($dataPiutang[0]->piutang_pokok - $totalPotongan);

        $jumlahangsuran = sizeof($request->angsuran) + 1;

        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
        $mpelunasan = new MPelunasanBertahap;
        $mpelunasan->user_id = $userid;
        $mpelunasan->nop = $nop;
        $mpelunasan->nik_npwp_pemohon = $request->nik_pemohon;
        $mpelunasan->email = $request->email;
        $mpelunasan->telp = $request->hp;
        $mpelunasan->nama_pemohon = $request->pemohon;
        $mpelunasan->tgl_permohonan = date('Y-m-d H:i:s');
        $mpelunasan->jenis_pemohon = 1;
        $mpelunasan->wilayah_pemohon = $dataPiutang[0]->kd_kecamatan;
        $mpelunasan->luas_bumi = $request->lbm;
        $mpelunasan->luas_bangunan = $request->lbb;
        $mpelunasan->jumlah_nilai_pajak = $total;
        $mpelunasan->status_permohonan = 1;
        $mpelunasan->alamat_objek = $detailPembayaran->alamat;
        $mpelunasan->status_hub = $request->hubungan;
        $mpelunasan->thn_pajak = $tahun_pajak;
        $mpelunasan->id_kantor = $id_kantor->id;
        $mpelunasan->nomor_surat = "-";

        DB::beginTransaction();
        if($mpelunasan->save()) {
            for($i=1; $i < $jumlahangsuran; $i++){
                $sequenceNextId = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
                $kodebayar=kodebayar("13");
                $kodes[$i] = $kodebayar;
                $mbayarpajak = new MBayarPajak;
                $mbayarpajak->bayarpajakid = $sequenceNextId->nextid;
                $mbayarpajak->kodebayar = $kodebayar;
                $mbayarpajak->kode = $dataWp->nop.$dataWp->thn_pajak_sppt;

                if($i == 1){
                    $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
                } else {
                    $strDt = intval(date('Y')).'-'.(intval(date('n')) + ($i)).'-0';
                    $dt = strtotime($strDt);
                    $mbayarpajak->tglpermohonan = date("Y-m-d H:i:s", $dt);
                };

                /*if($jumlahangsuran == 2){
                    $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
                }else if($jumlahangsuran == 3){
                    if($i==1){
                        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
                    }else{
                        $mbayarpajak->tglpermohonan = "2021-12-30 00:00:00";
                    }
                }else if($jumlahangsuran == 4){
                    if($i==1){
                        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
                    }else if($i==2){
                        $mbayarpajak->tglpermohonan = "2021-12-30 00:00:00";
                    }else{
                        $mbayarpajak->tglpermohonan = "2022-01-31 00:00:00";
                    }
                }else if($jumlahangsuran == 5){
                    if($i==1){
                        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
                    }else if($i==2){
                        $mbayarpajak->tglpermohonan = "2021-12-30 00:00:00";
                    }else if($i==3){
                        $mbayarpajak->tglpermohonan = "2022-01-31 00:00:00";
                    }else {
                        $mbayarpajak->tglpermohonan = "2022-02-28 00:00:00";
                    }
                }else if($jumlahangsuran == 6){
                    if($i==1){
                        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
                    }else if($i==2){
                        $mbayarpajak->tglpermohonan = "2021-12-30 00:00:00";
                    }else if($i==3){
                        $mbayarpajak->tglpermohonan = "2022-01-31 00:00:00";
                    }else if($i==4){
                        $mbayarpajak->tglpermohonan = "2022-02-28 00:00:00";
                    }else {
                        $mbayarpajak->tglpermohonan = "2022-03-31 00:00:00";
                    }
                }else if($jumlahangsuran == 7){
                    if($i==1){
                        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
                    }else if($i==2){
                        $mbayarpajak->tglpermohonan = "2021-12-30 00:00:00";
                    }else if($i==3){
                        $mbayarpajak->tglpermohonan = "2022-01-31 00:00:00";
                    }else if($i==4){
                        $mbayarpajak->tglpermohonan = "2022-02-28 00:00:00";
                    }else if($i==5){
                        $mbayarpajak->tglpermohonan = "2022-03-31 00:00:00";
                    }else{
                        $mbayarpajak->tglpermohonan = "2022-04-30 00:00:00";
                    }
                }*/

                // $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
                $mbayarpajak->userid = $userid;
                $mbayarpajak->carabayarid = $request->bank;
                $mbayarpajak->status = 0;
                $mbayarpajak->sspd_input = 'BH';
                $id_mba = '';
                if($mbayarpajak->save()) {
                    $dual_d = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
                    $dbayarpajak = new DBayarPajak;
                    $dbayarpajak->bayarpajakdetilid = $dual_d->nextid;
                    $id_mba = $dual_d->nextid;
                    $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                    $dbayarpajak->pajakuserid = $userid;
                    $dbayarpajak->nilai = str_replace(".","",$request->angsuran[$i-1]);
                    $dbayarpajak->thnpajak = $dataWp->thn_pajak_sppt;
                    $dbayarpajak->masapajak = 0;
                    $dbayarpajak->tanggal = date('Ymd');
                    $dbayarpajak->pokok = str_replace(".","",$request->angsuran[$i-1]);
                    $dbayarpajak->bunga = 0;
                    $dbayarpajak->denda = 0;
                    $dbayarpajak->sanksi = 0;
                    $dbayarpajak->nopd = $nop;
                    // $dbayarpajak->npwpd = $nik_npwp_nokehakiman;
                    $dbayarpajak->no_skpd = 0;
                    $dbayarpajak->kd_rekening = $detailPembayaran->kd_rekening;
                    $dbayarpajak->kd_bunga = $detailPembayaran->kd_bunga;
                    $dbayarpajak->kd_denda = $detailPembayaran->kd_denda;
                    $dbayarpajak->kd_sanksi = $detailPembayaran->kd_sanksi;
                    $dbayarpajak->nama_objek = $detailPembayaran->nama;
                    $dbayarpajak->alamat_objek = $detailPembayaran->alamat;
                    if ($dbayarpajak->save()) {
                        $dpelunasan = new DPelunasanBertahap;
                        $sequenceNextIdz = DB::select("SELECT ID FROM TBL_M_PELUNASAN_BERTAHAP_2020 WHERE NOP = '$nop' ORDER BY ID DESC")[0];
                        $dpelunasan->id_m = $sequenceNextIdz->id;
                        $dpelunasan->tahapan_ke = $i;
                        $dpelunasan->jumlah_nilai = str_replace(".","",$request->angsuran[$i-1]);
                        $wep[$i] = str_replace(".","",$request->angsuran[$i-1]);
                        $dpelunasan->kode_bayar = $kodebayar;
                        $dpelunasan->status_pembayaran = 0;

                        $strDt = intval(date('Y')).'-'.(intval(date('n')) + ($i)).'-0';
                        $dt = strtotime($strDt);
                        $dpelunasan->tgl_jatuh_tempo = date("Y-m-d H:i:s", $dt);

                        /*if($jumlahangsuran == 2){
                            $dpelunasan->tgl_jatuh_tempo = "2021-12-31";

                        } else if($jumlahangsuran == 3){
                            if($i==1){
                                $dpelunasan->tgl_jatuh_tempo = "2021-12-31";
                            }else {
                                $dpelunasan->tgl_jatuh_tempo = "2022-01-31";
                            }

                        }else if($jumlahangsuran == 4){
                            if($i==1){
                                $dpelunasan->tgl_jatuh_tempo = "2021-12-31";
                            }else if($i==2){
                                $dpelunasan->tgl_jatuh_tempo = "2022-01-31";
                            }else {
                                $dpelunasan->tgl_jatuh_tempo = "2022-02-28";
                            }

                        } else if($jumlahangsuran == 5){
                            if($i==1){
                                $dpelunasan->tgl_jatuh_tempo = "2021-12-31";
                            }else if($i==2){
                                $dpelunasan->tgl_jatuh_tempo = "2022-01-31";
                            }else if($i==3){
                                $dpelunasan->tgl_jatuh_tempo = "2022-02-28";
                            }else {
                                $dpelunasan->tgl_jatuh_tempo = "2022-03-31";
                            }

                        }else if($jumlahangsuran == 6){
                            if($i==1){
                                $dpelunasan->tgl_jatuh_tempo = "2021-12-31";
                            }else if($i==2){
                                $dpelunasan->tgl_jatuh_tempo = "2022-01-31";
                            }else if($i==3){
                                $dpelunasan->tgl_jatuh_tempo = "2022-02-28";
                            }else if($i==4){
                                $dpelunasan->tgl_jatuh_tempo = "2022-03-31";
                            }else {
                                $dpelunasan->tgl_jatuh_tempo = "2022-04-30";
                            }
                        }else if($jumlahangsuran == 7){
                            if($i==1){
                                $dpelunasan->tgl_jatuh_tempo = "2021-12-31";
                            }else if($i==2){
                                $dpelunasan->tgl_jatuh_tempo = "2022-01-31";
                            }else if($i==3){
                                $dpelunasan->tgl_jatuh_tempo = "2022-02-28";
                            }else if($i==4){
                                $dpelunasan->tgl_jatuh_tempo = "2022-03-31";
                            }else if($i==5){
                                $dpelunasan->tgl_jatuh_tempo = "2022-04-30";
                            }else{
                                $dpelunasan->tgl_jatuh_tempo = "2022-05-31";
                            }
                        }*/

                        if(!$dpelunasan->save()) {
                            DB::rollBack();
                            session()->flash('error', 'Pembayaran gagal.');
                        }

                    } else {
                        DB::rollBack();
                        session()->flash('error', 'Pembayaran gagal.');
                    }
                } else {
                    DB::rollBack();
                    session()->flash('error', 'Pembayaran gagal.');
                }
            }
        } else {
            DB::rollBack();
            session()->flash('error', 'Pembayaran gagal.');
        }
        $affected = DB::table('TBL_M_PELUNASAN_BERTAHAP_2020')
              ->where('NOP', $nop)
              ->update(['id_mbayar' => $sequenceNextId->nextid]);
        DB::commit();
        // return view('wp.pelunasan_bertahap.reinvoice', compact('dataWp','dbayarpajak','mbayarpajak','mpelunasan','wep','kodes','nop'));
        // $pdf = PDF::loadView('wp.pbb.invoice', compact('dataWp','dbayarpajak','mbayarpajak'));
        // return $pdf->stream('invoice_preview.pdf',['Attachment'=>0]);
        session()->flash('success', 'Permohonan sudah diterima dan dalam verifikasi petugas.');
        return redirect('wp/pelunasan_bertahap');
    }

    public function get_riwayat_esppt(Request $request) {
        $user = Auth::User();

        $columns = array(
            0 => 'no',
            1 => 'nop',
            2 => 'thn_pajak',
            3 => 'tgl_kirim'
        );

        $totalEsppt = RegEsppt::select('nop','thn_pajak', DB::raw('MAX(tgl_kirim) as tgl_kirim'))
                ->where('status', 'berhasil')
                ->where(function($query) use ($user) {
                    $query->orWhere('nik_pengunduh', $user->nik_npwp_nokehakiman)
                        ->orWhere('npwp_pengunduh',$user->nik_npwp_nokehakiman)
                        ->orWhere('alamat_email',$user->alamatemail);
                })
                ->groupBy('NOP','THN_PAJAK')
                ->toBase()
                ->getCountForPagination();
        $totalFiltered = $totalEsppt;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        if ($order == 'no') {
            $order = 'tgl_kirim';
            $dir = 'desc';
        }

        if (empty($request->input('search.value'))) {
            $riwayat_esppt = RegEsppt::select('nop','thn_pajak', DB::raw('MAX(tgl_kirim) as tgl_kirim'))
                ->where('status', 'berhasil')
                ->where(function($query) use ($user) {
                    $query->orWhere('nik_pengunduh', $user->nik_npwp_nokehakiman)
                        ->orWhere('npwp_pengunduh',$user->nik_npwp_nokehakiman)
                        ->orWhere('alamat_email',$user->alamatemail);
                })
                ->groupBy('NOP','THN_PAJAK')
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $riwayat_esppt_query = RegEsppt::where('status', 'berhasil')
                ->select('nop','thn_pajak', DB::raw('MAX(tgl_kirim) as tgl_kirim'))
                ->where(function($query) use ($user) {
                    $query->orWhere('nik_pengunduh', $user->nik_npwp_nokehakiman)
                        ->orWhere('npwp_pengunduh',$user->nik_npwp_nokehakiman)
                        ->orWhere('alamat_email',$user->alamatemail);
                })
                ->where(function($q) use($search) {
                    $q->whereRaw("nop LIKE (?)", "%{$search}%")
                        ->orWhere("thn_pajak", $search);
                })
                ->groupBy('NOP','THN_PAJAK');

            $riwayat_esppt = $riwayat_esppt_query
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $totalFiltered = $riwayat_esppt_query->toBase()->getCountForPagination();
        }

        $condition = $this->_getConditionVersiCetakan($riwayat_esppt);
        $listCetakan = $this->_getVersiCetakan($condition);
        $riwayat_esppt = $this->_getRiwayatEsppt($riwayat_esppt, $listCetakan);

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalEsppt),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $riwayat_esppt,
        );
        return $json_data;
    }

    function detail_riwayat_esppt($nop_tahun_pajak) {
        try {
            $decrypted = decrypt($nop_tahun_pajak);
            $nop = $decrypted['nop'];
            $thn_pajak = $decrypted['thn_pajak'];

            return RegEsppt::where('nop', $nop)->where('thn_pajak', $thn_pajak)->where('status', 'berhasil')->orderBy('tgl_kirim', 'desc')->get();
        } catch(Exception $e) {
            return response()->json([
                "status" => false,
                "message" => $e
            ], 500);
        }
    }

    protected function checkNIK($id)
    {
        $response = Curl::to('http://10.15.90.192:8000/api/getnik/'.$id)
                    ->returnResponseObject()
                    ->get();

        if(!isset($response->error)) {
            $response = json_decode($response->content);
            $valid = isset($response->nama_lgkp) ? true : false;
            if (!$valid) {
                $data['valid'] = false;
                $data['message'] = 'Data tidak ditemukan!';
            } else {
                $data = [
                    'valid' => true,
                    'nama' => $response->nama_lgkp,
                    'alamat' => $response->alamat,
                    'provinsi' => 'DKI JAKARTA',
                    'kabkot' => $response->kab_kota,
                    'kecamatan' => $response->kecamatan,
                    'kelurahan' => $response->kelurahan,
                    'kdpos' => $response->kode_pos,
                    'rt' => $response->no_rt,
                    'rw' => $response->no_rw,
                ];
            }
        } else {
            $data['valid'] = false;
            $data['message'] = $response->error;
        }
        return $data;
    }

    protected function checkNPWP($id)
    {
        $response = Curl::to('http://10.15.90.192:8000/api/getnpwp/'.$id)
            ->returnResponseObject()
            ->get();

        if(!isset($response->error)) {
            $response = json_decode($response->content);
            $valid = isset($response->NAMA) ? true : false;
            if (!$valid) {
                $data['valid'] = false;
                $data['message'] = 'Data tidak ditemukan!';
            } else {
                $data = [
                    'valid' => true,
                    'nama' => $response->NAMA,
                    'jeniswp' => $response->JENIS_WP,
                    'alamat' => $response->ALAMAT,
                    'provinsi' => $response->PROVINSI,
                    'kabkot' => $response->KABKOT,
                    'kecamatan' => $response->KECAMATAN,
                    'kelurahan' => $response->KELURAHAN,
                    'kdpos' => '',
                    'rt' => '',
                    'rw' => '',
                ];
            }
        } else {
            $data['valid'] = false;
            $data['message'] = $response->error;
        }
        return $data;
    }



}
