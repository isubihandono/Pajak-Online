<?php

namespace App\Http\Controllers\WP;

use Illuminate\Http\Request;
//use Illuminate\Support\Collection;
use App\Http\Controllers\Controller;
use Auth;
use DB, Mail, PDF;
use App\Model\BillPBB;
use App\Model\CaraBayar;
use App\Model\MBayarPajak;
use App\Model\DBayarPajak;
use App\Model\MPelunasanBertahap;
use App\Model\DPelunasanBertahap;


use Ixudra\Curl\Facades\Curl;



class BertahapController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web');
        $this->minHutang = 100000000;
    }

    public function index()
    {
        $user = Auth::User();
        $title = 'Permohonan Pelunasan Bertahap PBB-P2';
        $date = date("Y-m-d");

        return view('wp.pelunasan_bertahap.home_screen', compact('user', 'title', 'date'));
    }

    // Get Detail Data

    public function get_dtpelunasan(Request $request)
    {
        //print_r("masuk sini");die();
        $userid = Auth::User()->userid;
        $columns = array(
            0 => 'no',
            1 => 'nop',
            2 => 'nik_npwp_pemohon',
            3 => 'nama_pemohon',
            4 => 'alamat_objek',
            5 => 'tgl_permohonan',
            6 => 'jumlah_nilai_pajak',
            7 => 'status',
            8 => 'keterangan',
        );

        $master_data = DB::table('tbl_m_pelunasan_bertahap_2020')
                ->where('user_id',$userid)
                ->orderBy('tgl_permohonan', 'DESC')
                ->get();

        //dd($master_data);

        $totalPembayaran = $master_data->count();
        $totalFiltered = $totalPembayaran;

        //$limit = $request->input('length');
        //$start = $request->input('start');
        $limit = 5;
        $start = 1;
        //$order = $columns[$request->input('order.0.column')];
        $order = "no";
        $dir = $request->input('order.0.dir');
        if ($order == 'no') {
            $order = 'nopd';
            $dir = 'asc';
        }

        if (empty($request->input('search.value')))
        {
           // print_r("masuk disini");die();
            //$pembayarans = BillPAT::with('mbayarpajak')->where('nopd', $nopd)->orderBy('tahun_skpd', 'desc')->orderBy('bulan_skpd', 'desc')
            $master_data;
            //->offset($start)
              //  ->limit($limit)
               // ->orderBy($order, $dir)
               // ->get();
        } else
        {
            $search = $request->input('search.value');
            //$pembayaran = BillPAT::with('mbayarpajak')->where('nopd', $nopd)->orderBy('tahun_skpd', 'desc')->orderBy('bulan_skpd', 'desc')
            $master_data ->where(function($query) use ($search)
             {
                $query->whereRaw('lower(nop) LIKE (?)', "%{$search}%");

            });
            $master_data = $pembayaran
             //->offset($start)
            //->limit($limit)
            //->orderBy($order, $dir)
            ->get();

                $totalFiltered = count($master_data);
        }
        foreach ($master_data as $object)
        {
            $object->tgl_permohonan =  ($object->tgl_permohonan);
            $object->jumlah_nilai_pajak =  number_format($object->jumlah_nilai_pajak,0,'','.');

            $object->keterangan = '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);"  title="Detail Permohonan" onclick="details(\''.$object->id.'\');"  ><i class="glyphicon glyphicon-th-list"></i></a>';

            $pecahFile = explode("/pajakonlinefiles/", $object->path_sk);

            if ($object->status == 1) {
                $object->status = "SELESAI";
                //$object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url("wp/pelunasan_bertahap/cetak_invoice/$object->nop").'" title="Cetak Kode Bayar" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
                $object->keterangan .= "&nbsp;&nbsp;&nbsp;<a href='https://bprd.jakarta.go.id/api/pdf/".$pecahFile[1]."' target='_blank'><i class='glyphicon glyphicon-download' title='Unduh Surat Keputusan' ></i></a>";
            } else if ($object->status == 2) {
                $object->status = "DITOLAK";
                $object->keterangan = '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);"  title="Detail Permohonan" onclick="details(\'' . $object->id . '\');"  ><i class="glyphicon glyphicon-th-list"></i></a>';
            } else {
                $object->status = "PROSES";
            }

        }
        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPembayaran),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $master_data,
        );
        echo json_encode($json_data);
    }


    public function details(Request $request)
    {
        $user = Auth::User();



        $master_data =DB::table('tbl_m_pelunasan_bertahap_2020')
        ->select('id', 'thn_pajak', 'alamat_objek','user_id', 'nop', 'nik_npwp_pemohon', 'nama_pemohon', 'tgl_permohonan', 'jenis_pemohon', 'wilayah_pemohon', 'luas_bumi', 'luas_bangunan', 'jumlah_nilai_pajak', 'status_permohonan','alasan')
        ->where('id', $request->id)
        ->first();


        $details = array();
        $details['nop'] = $master_data->nop;
        $details['thn_pajak'] = $master_data->thn_pajak;
        $details['nama_pemohon'] = $master_data->nama_pemohon;
        $details['alamat_objek'] = $master_data->alamat_objek;
        $details['tgl_permohonan'] = $master_data->tgl_permohonan;
        $details['luas_bumi'] =  number_format($master_data->luas_bumi,0,'','.');//$master_data->luas_bumi;
        $details['luas_bangunan'] = number_format($master_data->luas_bangunan,0,'','.');
        $details['jumlah_nilai_pajak'] = "Rp " . number_format($master_data->jumlah_nilai_pajak,0,'','.');//$master_data->jumlah_nilai_pajak;
        $details['status_permohonan'] = $master_data->status_permohonan;
        $details['terbilang'] = strtoupper(terbilang($master_data->jumlah_nilai_pajak, ' Rupiah'));
        $details['alasan'] = $master_data->alasan;

        //$details['nama_pemohon_sk'] = $detilWp->nama_pemohon;



        return json_encode($details);

    }


    public function cetak_invoice($id)
    {
        error_reporting(0);
        $user = Auth::User();

        //$dataWp = BillPBB::where('nop',$nop)->where('thn_pajak_sppt',$tahun_pajak)->firstOrFail();

        //$dataWp = BillPBB::where('nop',$nop)->where('thn_pajak_sppt',$tahun_pajak)->firstOrFail();

        // $carabayar = CaraBayar::where('isparent', 1)->where('carabayarid', 1)->get();
        $mpelunasan = MPelunasanBertahap::where('nop', $id)->firstOrFail();
        $dpelunasan = DPelunasanBertahap::where('id_m', $mpelunasan->id)->orderBy('tahapan_ke', 'asc')->get();
        $mbayarpajak = MBayarPajak::where('bayarpajakid', $mpelunasan->id_mbayar)->firstOrFail();
        // $dataWp = BillPBB::where('nop',$id)->where('thn_pajak_sppt','2019')->firstOrFail();
        $dataWp = DB::table('V_REF_SAL_NEW')->where('NOP',$id)->where('THN_PAJAK_SPPT', $mpelunasan->thn_pajak)->first();
        $i = 1;
        $carabayar = CaraBayar::where('carabayarid', $mbayarpajak->carabayarid)->first();
        foreach($dpelunasan as $detail){
            $wep[$i] = $detail->jumlah_nilai;
            $kodes[$i] = $detail->kode_bayar;
            $i++;
        }

        $jumlahangsuran = sizeof($kodes) + 1;
        // dd($mbayarpajak->carabayar->parent->deskripsi);
        // dd($dataWp);

        $pdf = PDF::loadView('pdf/new_invoice',compact('dataWp','dbayarpajak','mbayarpajak','mpelunasan','wep','kodes','jumlahangsuran'));
        return $pdf->stream('Cetak_Pelunasan_Bertahap.pdf');
        // echo $mbayarpajak->carabayarid;
        // return view('pdf/new_invoice', compact('dataWp','dbayarpajak','mbayarpajak','mpelunasan','wep','kodes','jumlahangsuran'));

    }

    public function testView()
    {
        $data = [];

        $pdf = PDF::loadView('wp.pelunasan_bertahap.sk_pembayaran_angsuran_view', compact('data'),[],[
            'title' => 'Surat Keputusan Bebas',
            'format' => [210, 330]
        ]);
    }


    //move from pbbController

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
        //$wp['lbm'] = 78760;//$request->lbm;
        //$wp['lbb'] = 72809; //$request->lbb;
        $wp['hubungan'] = $request->hubungan;
        $wp['jum_sppt'] = str_replace(',','',$request->jum_sppt);
        $tahun_pajak = $request->thnPajak;
        $nops = $wp['nop'];


        // $angsurans = DB::select("SELECT NOP, THN_PAJAK FROM (
        //     SELECT KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP NOP, THN_PAJAK FROM DAT_NON_SPPT@DBLINK_PBB_NEW
        //     )asd WHERE NOP = '$nops' AND THN_PAJAK = '$tahun_pajak'");

        $angsurans = DB::select("SELECT NOP, ANGSURAN, THN_PAJAK_SPPT FROM (
            SELECT KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP NOP, ANGSURAN, THN_PAJAK_SPPT FROM VW_PBB_STATUS_P60
            )asd WHERE NOP = '$nops' AND  ANGSURAN > 0 AND THN_PAJAK_SPPT = '$tahun_pajak'");

        $pengurangan = DB::select("SELECT NOP, PELAYANAN_PENGURANGAN, THN_PAJAK_SPPT FROM (
            SELECT KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP NOP, PELAYANAN_PENGURANGAN, THN_PAJAK_SPPT FROM VW_PBB_STATUS_P60
            )asd WHERE NOP = '$nops' AND  PELAYANAN_PENGURANGAN > 0 AND THN_PAJAK_SPPT = '$tahun_pajak'");

        if($request->jeniswp == 1) {
            $dataNik = $this->checkNIKV2($request);
            if($dataNik['NAMA_LGKP'] == 'Tidak Sesuai' || $dataNik['NIK'] == 'Tidak Sesuai') {
                return redirect()->back()->withErrors(["NIK inValid"=>"NIK KTP anda tidak valid/sesuai dengan Nama anda"])->withInput();
            }
            if($dataNik['valid'] == false) {
                return redirect()->back()->withErrors(["NIK inValid"=>"NIK KTP anda tidak valid/sesuai"])->withInput();
            }
            if(empty($request->nik)) {
                return redirect()->back()->withErrors(["error"=>"NIK Harus Diisi"])->withInput();;
            }
            $wp['nik_pemohon'] = $request->nik;
        } else if($request->jeniswp == 2) {
            $dataNik = $this->checkNPWP($request->npwp);
            if($dataNik['valid'] == false) {
                return redirect()->back()->withErrors(["NPWP inValid"=>"NPWP anda tidak valid/sesuai"])->withInput();
            }
            if(empty($request->npwp)) {
                return redirect()->back()->withErrors(["error"=>"NPWP Harus Diisi"])->withInput();;
            }
            $wp['nik_pemohon'] = $request->npwp;
        };

        $Pengajuan = DB::table('TBL_M_PELUNASAN_BERTAHAP_2020')
            ->where('nop',  $wp['nop'])
            ->where('thn_pajak',  $tahun_pajak)
            ->whereYear('tgl_permohonan', date('Y'))->count();

            $lunas = DB::select("SELECT a.*, KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP NOP FROM VW_PIUTANG_PBB a WHERE THN_PAJAK_SPPT = '".$tahun_pajak."' AND KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP = '$nops'");

        if($Pengajuan > 0) {
            return redirect()->back()->withErrors(["sudah diajukan"=>"Anda sudah pernah mengajukan permohonan pelunasan bertahap untuk NOP PBB Tahun Pajak $tahun_pajak pada tahun ini"])->withInput();
        }else if(!empty($lunas) && $lunas <= 0) {
            return redirect()->back()->withErrors(["sudah lunas"=>"Tagihan SPPT anda sudah lunas / dibayar"]);
        }else if( !empty($angsurans) ) {
            return redirect()->back()->withErrors(["sudah permohonan pelayanan angsuran"=>"anda memiliki permohonan pelayanan angsuran"])->withInput();
        }else if( !empty($pengurangan) ) {
            return redirect()->back()->withErrors(["sudah memiliki SK pengurangan"=>"anda memiliki SK pengurangan yang telah terbit"])->withInput();
        }



        //PBB.DAT_NON_SPPT



        $isSalinanExists = DB::table('V_PBB_SAL')->where('nop',  $wp['nop'])->where('thn_pajak_sppt', $tahun_pajak)->count();

        if($isSalinanExists <= 0) {
            return redirect()->back()->withErrors(["nop tidak terdaftar"=>"nop tidak terdaftar mohon cek kembali"])->withInput();
       }else{
            $salinanSppt = DB::table('V_PBB_SAL')->where('nop', $wp['nop'])->where('thn_pajak_sppt', $tahun_pajak)->first();

            $wp['lbm'] = $salinanSppt->total_luas_bumi;
            $wp['lbb'] = $salinanSppt->total_luas_bang;

            /*if($wp['lbm'] != $salinanSppt->total_luas_bumi) {
                return redirect()->back()->withErrors(["error"=>"Luas bumi tidak sesuai"])->withInput();
            }
            if($wp['lbb'] != $salinanSppt->total_luas_bang) {
                return redirect()->back()->withErrors(["error"=>"Luas bangunan tidak sesuai"])->withInput();
                $status['message'] = array_merge($status['message'], ['Luas bangunan tidak sesuai']);
            }*/

            if($wp['jum_sppt'] != $salinanSppt->pbb_yg_harus_dibayar_sppt) {
                return redirect()->back()->withErrors(["error"=>"Jumlah pembayaran tidak sesuai SPPT"])->withInput();;
            }
            if(strtoupper($wp['nama_wp']) != strtoupper($salinanSppt->nm_wp_sppt)) {
                return redirect()->back()->withErrors(["error"=>"Nama Wajib Pajak tidak sesuai SPPT"])->withInput();;
            }


            //awg
            setlocale(LC_ALL, 'IND');
            $dtHutang = DB::table('V_PBB_SAL')
                ->select('thn_pajak_sppt', 'pbb_yg_harus_dibayar_sppt')
                ->where('nop', $wp['nop'])
                ->whereRaw("thn_pajak_sppt = $tahun_pajak")
                ->get();

            foreach($dtHutang as $k => $v){
                if($v->pbb_yg_harus_dibayar_sppt < $this->minHutang){
                    $errMsg = "Nilai SPPT PBB tahun ".$v->thn_pajak_sppt." kurang dari Rp. ".number_format($this->minHutang , 0 , '.' , ',' )." (".strtoupper(terbilang($this->minHutang, ' rupiah')).")";
                    return redirect()->back()->withErrors(["error" => $errMsg])->withInput();
                    break;
                };
            };
        }



        // $dataWp = BillPBB::where('nop',$wp['nop'])->where('thn_pajak_sppt',$tahun_pajak)->firstOrFail();
        $dataWp = DB::table('V_PBB_SAL')->where('NOP',$nops)->where('thn_pajak_sppt',$tahun_pajak)->first();
        $dataPiutang = DB::select("SELECT a.*, KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP NOP FROM VW_PIUTANG_PBB a WHERE THN_PAJAK_SPPT = $tahun_pajak AND KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP = '$nops'");

        // $dataPiutang = DB::table('VW_PIUTANG_PBB')->where(DB::RAW('KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP'),$nops)->where('thn_pajak_sppt',$tahun_pajak)->first();


        // $dataPiutang = DB::table('VW_PIUTANG_PBB a')->select()

        // dd($dataPiutang[0]->piutang_pokok);

        // $perhitungan = DB::select("SELECT
        // (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(TGL_JATUH_TEMPO_PEMBAYARAN),'DDMMYYYY') ,JML_BAYAR)+JML_BAYAR) POKOK FROM VW_BILL_PBB
        // WHERE NOP = '".$nop."' AND THN_PAJAK_SPPT = '".$tahun_pajak."'")[0];

        // $perhitungan=DB::select("SELECT
        // PBB_YG_HARUS_DIBAYAR_SPPT TOTAL FROM VW_REF_SAL_SPPT_PBB@DBLINK_PBB_NEW
        //  WHERE NOP = '" .$wp['nop']. "' AND THN_PAJAK_SPPT = '2020' ")[0];
        // $totalPotongan = (1/10)*$dataPiutang[0]->piutang_pokok;
        $totalPotongan = 0;

       // $total =  200000000;
        $total =  round($dataPiutang[0]->piutang_pokok - $totalPotongan);
        $perhitungan['total'] = $total;
        // dd($total); die;

        //Logic Angsuran
        if($request->jumlah_angsuran == 1){
            $angsuran1 = $total;
            $banyakangsuran = 1;
            $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
            return view('wp.pelunasan_bertahap.prev_kodebayar', compact('tahun_pajak', 'dataWp', 'total', 'totalPotongan', 'carabayar','angsuran1','banyakangsuran','wp'));
        }  else if($request->jumlah_angsuran == 2){
            $angsuran1 = ceil((1/2)*$total);
            $angsuran2 = $total-$angsuran1;
            $banyakangsuran = 2;
            $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
            return view('wp.pelunasan_bertahap.prev_kodebayar', compact('tahun_pajak', 'dataWp', 'total', 'totalPotongan', 'carabayar','angsuran1','angsuran2','banyakangsuran','wp'));
        }   else if($request->jumlah_angsuran == 3){
            $angsuran1 = ceil((1/3)*$total);
            $angsuran2 = ceil((1/3)*$total);
            $angsuran3 = $total-($angsuran1+$angsuran2);
            $banyakangsuran = 3;
            $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
            return view('wp.pelunasan_bertahap.prev_kodebayar', compact('tahun_pajak', 'dataWp', 'total', 'totalPotongan', 'carabayar','angsuran1','angsuran2','angsuran3','banyakangsuran','wp'));
        } else if($request->jumlah_angsuran == 4){
            $angsuran1 = ceil((1/4)*$total);
            $angsuran2 = ceil((1/4)*$total);
            $angsuran3 = ceil((1/4)*$total);
            $angsuran4 = $total-($angsuran1+$angsuran2+$angsuran3);
            $banyakangsuran = 4;
            $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
            return view('wp.pelunasan_bertahap.prev_kodebayar', compact('tahun_pajak', 'dataWp', 'total', 'totalPotongan', 'carabayar','angsuran1','angsuran2','angsuran3','angsuran4','banyakangsuran','wp'));
        } else if($request->jumlah_angsuran == 5){
            $angsuran1 = ceil((1/5)*$total);
            $angsuran2 = ceil((1/5)*$total);
            $angsuran3 = ceil((1/5)*$total);
            $angsuran4 = ceil((1/5)*$total);
            $angsuran5 = $total-($angsuran1+$angsuran2+$angsuran3+$angsuran4);
            $banyakangsuran = 5;
            $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
            return view('wp.pelunasan_bertahap.prev_kodebayar', compact('tahun_pajak', 'dataWp', 'total', 'totalPotongan', 'carabayar','angsuran1','angsuran2','angsuran3','angsuran4','angsuran5','banyakangsuran','wp'));
        } else if($request->jumlah_angsuran == 6){
            $angsuran1 = ceil((1/6)*$total);
            $angsuran2 = ceil((1/6)*$total);
            $angsuran3 = ceil((1/6)*$total);
            $angsuran4 = ceil((1/6)*$total);
            $angsuran5 = ceil((1/6)*$total);
            $angsuran6 = $total-($angsuran1+$angsuran2+$angsuran3+$angsuran4+$angsuran5);
            $banyakangsuran = 6;
            $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
            return view('wp.pelunasan_bertahap.prev_kodebayar', compact('tahun_pajak', 'dataWp', 'total', 'totalPotongan', 'carabayar','angsuran1','angsuran2','angsuran3','angsuran4','angsuran5','angsuran6','banyakangsuran','wp'));
        } else if($request->jumlah_angsuran == 7){
            $angsuran1 = ceil((1/7)*$total);
            $angsuran2 = ceil((1/7)*$total);
            $angsuran3 = ceil((1/7)*$total);
            $angsuran4 = ceil((1/7)*$total);
            $angsuran5 = ceil((1/7)*$total);
            $angsuran6 = ceil((1/7)*$total);
            $angsuran7 = $total-($angsuran1+$angsuran2+$angsuran3+$angsuran4+$angsuran5+$angsuran6);
            $banyakangsuran = 7;
            $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
            return view('wp.pelunasan_bertahap.prev_kodebayar', compact('tahun_pajak', 'dataWp', 'total', 'totalPotongan', 'carabayar','angsuran1','angsuran2','angsuran3','angsuran4','angsuran5','angsuran6','angsuran7','banyakangsuran','wp'));
        } else if($request->jumlah_angsuran == 8){
            $angsuran1 = ceil((1/8)*$total);
            $angsuran2 = ceil((1/8)*$total);
            $angsuran3 = ceil((1/8)*$total);
            $angsuran4 = ceil((1/8)*$total);
            $angsuran5 = ceil((1/8)*$total);
            $angsuran6 = ceil((1/8)*$total);
            $angsuran7 = ceil((1/8)*$total);
            $angsuran8 = $total-($angsuran1+$angsuran2+$angsuran3+$angsuran4+$angsuran5+$angsuran6+$angsuran7);
            $banyakangsuran = 8;
            $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
            return view('wp.pelunasan_bertahap.prev_kodebayar', compact('tahun_pajak', 'dataWp', 'total', 'totalPotongan', 'carabayar','angsuran1','angsuran2','angsuran3','angsuran4','angsuran5','angsuran6','angsuran7','angsuran8','banyakangsuran','wp'));
        }else if($request->jumlah_angsuran == 9){
            $angsuran1 = ceil((1/9)*$total);
            $angsuran2 = ceil((1/9)*$total);
            $angsuran3 = ceil((1/9)*$total);
            $angsuran4 = ceil((1/9)*$total);
            $angsuran5 = ceil((1/9)*$total);
            $angsuran6 = ceil((1/9)*$total);
            $angsuran7 = ceil((1/9)*$total);
            $angsuran8 = ceil((1/9)*$total);
            $angsuran9 = $total-($angsuran1+$angsuran2+$angsuran3+$angsuran4+$angsuran5+$angsuran6+$angsuran7+$angsuran8);
            $banyakangsuran = 9;
            $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
            return view('wp.pelunasan_bertahap.prev_kodebayar', compact('tahun_pajak', 'dataWp', 'total', 'totalPotongan', 'carabayar','angsuran1','angsuran2','angsuran3','angsuran4','angsuran5','angsuran6','angsuran7','angsuran8','angsuran9','banyakangsuran','wp'));
        }else{
            $angsuran1 = ceil((1/10)*$total);
            $angsuran2 = ceil((1/10)*$total);
            $angsuran3 = ceil((1/10)*$total);
            $angsuran4 = ceil((1/10)*$total);
            $angsuran5 = ceil((1/10)*$total);
            $angsuran6 = ceil((1/10)*$total);
            $angsuran7 = ceil((1/10)*$total);
            $angsuran8 = ceil((1/10)*$total);
            $angsuran9 = ceil((1/10)*$total);
            $angsuran10 = $total-($angsuran1+$angsuran2+$angsuran3+$angsuran4+$angsuran5+$angsuran6+$angsuran7+$angsuran8+$angsuran9);
            $banyakangsuran = 10;
            $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
            return view('wp.pelunasan_bertahap.prev_kodebayar', compact('tahun_pajak', 'dataWp', 'total', 'totalPotongan', 'carabayar','angsuran1','angsuran2','angsuran3','angsuran4','angsuran5','angsuran6','angsuran7','angsuran8','angsuran9','angsuran10','banyakangsuran','wp'));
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
        // (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(TGL_JATUH_TEMPO_PEMBAYARAN),'DDMMYYYY') ,JML_BAYAR)+JML_BAYAR) POKOK FROM VW_BILL_PBB
        // WHERE NOP = '".$nop."' AND THN_PAJAK_SPPT = '".$tahun_pajak."'")[0];
        // $vw_bill=DB::select("SELECT
        // KD_KECAMATAN, JML_TAGIHAN POKOK, PIUTANG_BUNGA BUNGA, PIUTANG_SANKSI SANKSI, PIUTANG_DENDA DENDA, PBB_YG_HARUS_DIBAYAR_SPPT TOTAL FROM VW_BILL_PBB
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
                $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');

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

                        $blnNr = (intval(date('n')) + ($i));
                        if($blnNr < 13)
                            $strDt = intval(date('Y')).'-'.$blnNr.'-0';
                        else
                            $strDt = (intval(date('Y'))+1).'-1'.'-0';
                        $dt = strtotime($strDt);
                        // $dpelunasan->tgl_jatuh_tempo = date("Y-m-d H:i:s", $dt);//JT per bulan
                        $dpelunasan->tgl_jatuh_tempo =  "2023-12-31 00:00:00";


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

    protected function checkNIKV2(Request $request)
    {

        try {
            if (empty($request)) {
                return response()->json(['message' => 'Silahkan cek isian anda'], 500);
            }
            $username  = 'pajakonline';
            $key = env('NIK_VERIFY_KEY', '');
            $nik_key = $request->nik . '' . $key;
            $password  = hash('sha256', $nik_key);

            $auth       = base64_encode($username . ':' . $password);
            $kabkot = (in_array(strtoupper($request->kabupaten), array('JAKARTA TIMUR', 'JAKARTA BARAT', 'JAKARTA SELATAN', 'JAKARTA UTARA', 'JAKARTA PUSAT'))) ? 'KOTA ADM. ' . $request->kabupaten : $request->kabupaten;

            $data = [];
            $response = Curl::to('http://10.15.90.192:8000/api/getNikVerify')
                ->withHeaders([
                    'Authorization: Basic ' . $auth
                ])
                ->withData(array(
                    'NIK' => strtoupper($request->nik),
                    'NAMA_LGKP' => strtoupper($request->nama_pengunduh),
                ))
                ->post();
            $response = json_decode($response);

            // return json_encode($response);
            if (!empty($response->code) && ($response->code == 460)) {
                $data['valid'] = false;
                $data['message'] = $response->error;
            }

            if ((!empty($response->RESPONSE_CODE) && $response->RESPONSE_CODE == '13') || $response == null) {
                $data['valid'] = false;
                $data['message'] = 'Data Tidak Ditemukan, NIK tidak terdapat di database Kependudukan';
            }

            if (!empty($response->NAMA_LGKP)) {
                $res_nama_lgkp = substr($response->NAMA_LGKP, 0, 12);
                $res_alamat = substr($response->ALAMAT, 0, 12);
            }

            if (!empty($response->NIK)) {
                $data = [
                    'valid' => true,
                    'NIK' => $response->NIK,
                    'NAMA_LGKP' => $res_nama_lgkp,
                    'NO_PROP' => $response->NO_PROP,
                    'NO_KAB' => $response->NO_KAB,
                    'ALAMAT' => $res_alamat,
                    'NO_RT' => $response->NO_RT,
                    'NO_RW' => $response->NO_RW,
                    'KEL_NAME' => $response->KEL_NAME,
                    'KEC_NAME' => $response->KEC_NAME,
                    'KAB_NAME' => $response->KAB_NAME,
                    'PROP_NAME' => $response->PROP_NAME
                ];
            }
           // dd($data);
            return $data;
        } catch (Exception $error) {
            return response()->json(['message' => $error->getMessage()], 500);
        }
    }
}
