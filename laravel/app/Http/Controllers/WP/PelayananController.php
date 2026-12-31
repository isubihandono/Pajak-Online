<?php

namespace App\Http\Controllers\WP;

use App\Model\NopBaruPemecahan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use DB, Mail, PDF;

use App\Helpers\HCPHelper;

use App\Mail\PelayananGeneralOTP;
use App\Model\Kantor;
use App\Model\RefJenisPajakCT;
use App\Model\RefJenisPelayananCT;

use App\Model\RefJenisPelayananDetailCT;

use App\Model\MPermohonanPelayanan;
use App\Model\DPermohonanPelayanan;
use App\Model\PermohonanPetugas;
use App\Model\MPermohonanPelayananHistory;
use App\Model\DPermohonanPelayananHistory;
use App\Model\LogKompensasiPergub60;
use App\Model\LogSalinanEsppt;
use App\Model\MSurat;
use App\Model\PbbExcludeNopPengurangan;
use App\Model\PermohonanPetugasHistory;
use App\Model\RefTemplateDokumenPelayanan;
use App\Model\Thread;
use App\Model\VwPBBBayarP60;
use App\Model\VwPBBStatusP60;
use App\Model\VwBigBookPBB;
use App\Model\RegEsppt;
use App\Model\LogDownloadDokumen;
use Carbon\Carbon;
use Monolog\Handler\IFTTTHandler;
use PhpParser\Node\Expr\FuncCall;
use Ratchet\Wamp\Exception;
use App\Model\SurveiLayanan;

class PelayananController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth:web_petugas');
        $this->middleware('auth:web')->except('download_dokumen_khusus','download_dokumen_pbb','download_permohonan_pbb','download_dokumen_khusus_reklame');

    }

    public function index()
    {
        $user = Auth::User();
        $title = 'Pelayanan Perpajakan';

        $jenisPajak = RefJenisPajakCT::with(['jenis_pelayanan'])->get();
        $jenisPajak = $jenisPajak->filter(function ($value, $key) {
            return $value->jenis_pelayanan->count() > 0;
        });

        $allOption = new \stdClass;
        $allOption->jns_pajak = 'ALL';
        $allOption->nama_pajak = 'Semua Jenis Pajak';
        $jenisPajak->prepend($allOption);

        return view('wp.pelayanan.index', compact('user', 'title', 'jenisPajak'));
    }

    public function index_pbb()
    {
        $user = Auth::User();
        $title = 'Pelayanan Pajak Bumi dan Bangunan ';
        $pbb = 14;

        $jenisPajak = RefJenisPajakCT::with(['jenis_pelayanan'])->where('id_jenis_pajak', $pbb)->get();
        $jenisPajak = $jenisPajak->filter(function ($value, $key) {
            return $value->jenis_pelayanan->count() > 0;
        });

        $jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $pbb)->whereIn('id_jns_pelayanan', array('14007','14018','14013','14005','14015', '14002'));
        if(request()->has('addMode')) { // check if the query string has addMode which is from tambah_pelayanan only
            $jenis_pelayanan = $jenis_pelayanan->where('status_aktif', 'Y');
        }

        $jenis_pelayanan = $jenis_pelayanan->orderBy('urut', 'asc')->get();
        $allOption = new \stdClass;
        $allOption->id_jns_pelayanan = 'ALL';
        $allOption->nama = 'Semua Jenis Pelayanan';
        $jenis_pelayanan->prepend($allOption);

        return view('wp.pbb.index_pbb', compact('user', 'title', 'jenisPajak', 'jenis_pelayanan'));
    }

    public function set_alamat(Request $request){
        $nopd = $request->nopd;
        // $tahun_pbb = $request->tahun;
        $alamat = [];
        // if (!empty($nopd) && !empty($tahun_pbb)){
        //     $alamat = DB::table('VW_REF_SAL_SPPT_PBB')
        //     ->where('nop', $nopd)
        //     ->where('thn_pajak_sppt', $tahun_pbb)->first();
        //     if (empty($alamat)){
        //         $alamat = DB::table('VW_REF_SAL_SPPT_PBB')
        //         ->where('nop', $nopd)
        //         ->orderby('thn_pajak_sppt', 'desc')
        //         ->first();
        //     }
        $alamat = DB::table('VW_REF_PBB')
        ->where('nop', $nopd)
        ->orderby('tgl_perekaman_op', 'desc')
        ->first();

        $hasil = [];
        if ( !empty($alamat) ) {
            // $dati = DB::table('VW_REF_DATI2')->where('kd_dati2', $alamat->kd_dati2)->first();
            // $kecamatan = DB::table('VW_REF_KECAMATAN')->where('kd_dati2', $alamat->kd_dati2)->where('kd_kecamatan', $alamat->kd_kecamatan)->first();
            // $kelurahan = DB::table('VW_REF_KELURAHAN')->where('kd_dati2', $alamat->kd_dati2)->where('kd_kecamatan', $alamat->kd_kecamatan)->where('kd_kelurahan', $alamat->kd_kelurahan)->first();

            //  // $alamat = Alamat::select('jalan_op', 'blok_kav_no_op', 'rt_op', 'rw_op')->where('nop', $nopd)->first();
            // $hasil[0] = '<option value="'.$dati->kd_dati2.'" selected>'.$dati->nm_dati2.'</option>';
            // $hasil[1] = '<option value="'.$kecamatan->kd_kecamatan.'" selected>'.$kecamatan->nm_kecamatan.'</option>';
            // $hasil[2] = '<option value="'.$kelurahan->kd_kelurahan.'" selected>'.$kelurahan->nm_kelurahan.'</option>';

            $hasil[0] = '<option value="'.$alamat->kd_dati2.'" selected>'.$alamat->kota_op.'</option>';
            $hasil[1] = '<option value="'.$alamat->kd_kecamatan.'" selected>'.$alamat->kecamatan_op.'</option>';
            $hasil[2] = '<option value="'.$alamat->kd_kelurahan.'" selected>'.$alamat->kelurahan_op.'</option>';
            $hasil[3] = $alamat->jalan_op.' '.$alamat->blok_kav_no_op;
            $hasil[4] = $alamat->rt_op;
            $hasil[5] = $alamat->rw_op;
        } else {
            $hasil[0] = '<option value="" selected>'.'--Pilih Kabupaten/Kota--'.'</option>';
            $hasil[1] = '<option value="" selected>'.'--Pilih Kecamatan--'.'</option>';
            $hasil[2] = '<option value="" selected>'.'--Pilih kelurahan--'.'</option>';
            $hasil[3] = '';
            $hasil[4] = '';
            $hasil[5] = '';
        }


        echo json_encode($hasil);
    }

    public function degradasi_pbb(Request $request){
        $degradasi = [];
        $degradasi = DB::table('TBL_M_PERMOHONAN_PELAYANAN as B')
                        ->join('REF_JENIS_PELAYANAN_DETAIL_NEW as A', function ($join) {
                            $join->on('A.ID_JNS_PELAYANAN', '=', 'B.ID_JENIS_PELAYANAN')
                                ->on('A.URUT_DETAIL_PELAYANAN', '=', 'B.URUT_SUB_DETAIL');
                        })
                        ->select('B.NIK_NPWP_PEMOHON', 'B.NOPD_PEMOHON', 'B.TAHUN_PAJAK', 'B.OBJEK_KE')
                        ->where('B.NIK_NPWP_PEMOHON', '=', $request->nik_pemohon)
                        ->where('B.ID_JENIS_PELAYANAN', '=', '14007')
                        ->whereIn('A.URUT_DETAIL_PELAYANAN', ['13', '14'])
                        ->where('B.TAHUN_PAJAK', '=', $request->tahunan)
                        ->where('B.STATUS_PERMOHONAN', '!=', '4')
                        ->get();
        if($degradasi->isEmpty()){
            $data['status'] = '1';
        } else {
            $nop_deg = [];
            $nik_deg = [];
            $tahun_deg = [];
            $objek_deg = [];
            $count_deg = count($degradasi);
            for($i=0; $i<$count_deg; $i++){
                array_push($nik_deg, $degradasi[$i]->nik_npwp_pemohon);
                array_push($nop_deg, $degradasi[$i]->nopd_pemohon);
                array_push($tahun_deg, $degradasi[$i]->tahun_pajak);
                if (empty($degradasi[$i]->objek_ke) || is_null($degradasi[$i]->objek_ke)){
                    array_push($objek_deg, 0);
                } else {
                    array_push($objek_deg, $degradasi[$i]->objek_ke);
                }
            }

            $nik_npwp = json_encode($nik_deg);
            $nop_pbb = json_encode($nop_deg);
            $tahun_pajak = json_encode($tahun_deg);
            $objek = json_encode($objek_deg);
            $data['objek'] = $objek;
            $data['nik_npwp'] = $nik_npwp;
            $data['nop_pbb'] = $nop_pbb;
            $data['tahun_pajak'] = $tahun_pajak;
            $data['status'] = 2;
        }
        return json_encode($data);

    }

    public function tambah_pelayanan()
    {
        $user = Auth::User();

        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->whereIn('id_jenis_pajak', array('4','5','6','7','8','10','14'))->get();
        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();


        $selectedID = 71;
        $kd_kec = '031';
        $kd_kel = '001';


        return view('wp.pelayanan.add_pelayanan', compact('kd_kec','kd_kel','selectedID','user','jenisPajak','jeniskantor'));

    }

    public function tambah_pelayanan_pbb()
    {
        $user = Auth::User();
        $jenis_pajak_id = '14';

        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->where('id_jenis_pajak', '14')->get();
        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();

        $selectedID = 71;
        $kd_kec = '031';
        $kd_kel = '001';

        $jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $jenis_pajak_id)->whereIn('id_jns_pelayanan', array('14007','14018', '14013', '14005', '14015', '14002'));
            // if(request()->has('addMode')) { // check if the query string has addMode which is from tambah_pelayanan only
                // $jenis_pelayanan = $jenis_pelayanan->where('status_aktif', 'Y');
            // }

        $jenis_pelayanan = $jenis_pelayanan->orderBy('urut', 'asc')->get();
        // $allOption = new \stdClass;
        // $allOption->id_jns_pelayanan = 'ALL';
        // $allOption->nama = 'Semua Jenis Pelayanan';
        // $jenis_pelayanan->prepend($allOption);

        //$nikpemohon = MPermohonanPelayanan::all()->pluck('nik_npwp_pemohon')->get;
        return view('wp.pbb.add_pelayanan', compact('kd_kec','kd_kel','selectedID','user','jenisPajak','jeniskantor', 'jenis_pelayanan'));

    }

    public function getPrevDoc($idPemohon, $pelayanan_id)
    {
        try {
            $idPemohon = str_replace('.', '', $idPemohon);
            $idPemohon = str_replace('-', '', $idPemohon);
            $data = explode('|',$pelayanan_id);
            $id_jns_pelayanan = intval($data[0]);
            $urut_detail_pelayanan = intval($data[1]);
            $id_jns_pajak = intval($data[2]);
            $urut_jns_pelayanan = intval($data[3]);
            // $dataPendukung = MPermohonanPelayanan::where('nik_npwp_pemohon', $idPemohon)->orderBy('tbl_m_permohonan_pelayanan.tgl_rekam', 'desc')->first();
            // $dataFilePendukung = DPermohonanPelayanan::where('m_permohonan_id', $dataPendukung->m_permohonan_id)->get();
            $dataFilePendukung = DB::select("SELECT A.ID_TEMPLATE_DOK_PEL,
                                                    A.URUT_DOKUMEN,
                                                    A.LAMPIRAN_DOKUMEN|| ' ' || NM_SUB_DETAIL LAMPIRAN_DOKUMEN,
                                                    A.KET_OPTIONAL MANDATORY,
                                                    A.URUT_SUB_DETAIL,
                                                    A.NM_SUB_DETAIL,
                                                    COALESCE(D.NAMA_FILE,'none') NAMA_FILE,
                                                    D.PATH_FILE
                                            FROM    REF_TEMPLATE_DOKUMEN_PEL_NEW A
                                                    INNER JOIN REF_JENIS_PELAYANAN_NEW B
                                                        ON  B.ID_JNS_PAJAK = A.ID_JNS_PAJAK
                                                        AND B.URUT = A.URUT_PELAYANAN
                                                    INNER JOIN REF_JENIS_PELAYANAN_DETAIL_NEW C
                                                        ON  C.ID_JNS_PAJAK = B.ID_JNS_PAJAK
                                                        AND C.ID_JNS_PELAYANAN = B.ID_JNS_PELAYANAN
                                                        AND C.URUT_DETAIL_PELAYANAN = A.URUT_DETAIL_PELAYANAN
                                                    OUTER APPLY ( SELECT  DA.NAMA_FILE, DA.PATH_FILE
                                                                    FROM    TBL_D_PERMOHONAN_PELAYANAN DA
                                                                            INNER JOIN TBL_M_PERMOHONAN_PELAYANAN DB
                                                                                    ON DB.M_PERMOHONAN_ID = DA.M_PERMOHONAN_ID
                                                                            INNER JOIN REF_TEMPLATE_DOKUMEN_PEL_NEW DC
                                                                                    ON  DC.ID_JNS_PAJAK = DA.ID_JENIS_PAJAK
                                                                                    AND DC.URUT_PELAYANAN = DA.URUT_PELAYANAN
                                                                                    AND DC.ID_TEMPLATE_DOK_PEL = DA.ID_TEMPLATE_DOK_PEL
                                                                    WHERE   1=1
                                                                    AND     DA.ID_JENIS_PAJAK = A.ID_JNS_PAJAK
                                                                    AND     DA.URUT_PELAYANAN = A.URUT_PELAYANAN
                                                                    AND     DB.NIK_NPWP_PEMOHON = '$idPemohon'
                                                                    AND     DC.ID_JENIS_DOKUMEN = A.ID_JENIS_DOKUMEN
                                                                    ORDER   BY
                                                                            DB.TGL_REKAM DESC
                                                                    FETCH FIRST 1 ROW ONLY
                                                                ) D
                                            WHERE   A.ID_JNS_PAJAK = $id_jns_pajak
                                            AND     A.URUT_PELAYANAN = $urut_jns_pelayanan
                                            AND     A.URUT_DETAIL_PELAYANAN = $urut_detail_pelayanan
                                            ORDER   BY
                                                    A.URUT_DOKUMEN ");
            $data = [
                'filePendukung' => $dataFilePendukung
            ];
            return response()->json($data);
        } catch(Execption $e) {
            return json_encode($e);
        }
    }


    public function get_nopel($x_unit_id,$x_jenis_pajak_id,$x_jenis_pelayanan_id)
    {
        $x_unit_id = $x_unit_id;
        $x_jenis_pajak_id = $x_jenis_pajak_id;
        $x_jenis_pelayanan_id = $x_jenis_pelayanan_id;

        $count_urut_nopel = DB::select("SELECT count(1) as con
        FROM TBL_REF_PERMOHONAN_NOPEL
        WHERE UNIT_ID = $x_unit_id and
        JENIS_PAJAK_ID = $x_jenis_pajak_id and
        JENIS_PELAYANAN_ID = $x_jenis_pelayanan_id and
        TAHUN_PELAYANAN = to_char(sysdate,'YY') and
        BULAN_PELAYANAN = to_char(sysdate,'MM') ");
        $hasil_count = $count_urut_nopel[0]->con;

        // dd($hasil_count);

        $aksi = '';

        if ($hasil_count <=0){
            $aksi = DB::statement(" INSERT INTO TBL_REF_PERMOHONAN_NOPEL(UNIT_ID, JENIS_PAJAK_ID, JENIS_PELAYANAN_ID, TAHUN_PELAYANAN, BULAN_PELAYANAN, NOURUT)
            VALUES ('$x_unit_id', $x_jenis_pajak_id, $x_jenis_pelayanan_id, to_char(sysdate,'YY'), to_char(sysdate,'MM'), 1)
            ");
        } else {
            $aksi = DB::statement(" UPDATE TBL_REF_PERMOHONAN_NOPEL
            SET NOURUT = NOURUT + 1
            WHERE UNIT_ID = $x_unit_id and
                    JENIS_PAJAK_ID = $x_jenis_pajak_id and
                    JENIS_PELAYANAN_ID = $x_jenis_pelayanan_id and
                    TAHUN_PELAYANAN = to_char(sysdate,'YY') and
                    BULAN_PELAYANAN = to_char(sysdate,'MM')
                    ");
            // $aksi='gagal';
        }

        // dd($aksi);

        if ($aksi=='true') {
            $nopel = DB::select(" SELECT lpad(UNIT_ID,4,'0') || lpad(JENIS_PAJAK_ID,2,'0') || lpad(JENIS_PELAYANAN_ID,2,'0') || lpad(TAHUN_PELAYANAN,2,'0') || lpad(BULAN_PELAYANAN,2,'0') || lpad(NOURUT,4,'0')
            as xNOPEL
            FROM TBL_REF_PERMOHONAN_NOPEL
                WHERE UNIT_ID = $x_unit_id and
                      JENIS_PAJAK_ID = $x_jenis_pajak_id and
                      JENIS_PELAYANAN_ID = $x_jenis_pelayanan_id and
                      TAHUN_PELAYANAN = to_char(sysdate,'YY') and
                      BULAN_PELAYANAN = to_char(sysdate,'MM')
                      ");
            // dd(count($nopel));
            if((count($nopel))==1){
                $nopel = $nopel[0]->xnopel;
                return $nopel;
            }else{
                session()->flash('error', "Nomor Pelayanan Ganda");
                return redirect('wp/pelayanan');
            }
        }else{
            session()->flash('error', "Gagal mendapatkan Nomor Pelayanan");
            return redirect('wp/pelayanan');
        }

    }

    public function get_kantor_pelayanan(Request $request) {
        $kantor = DB::select("SELECT * from TBL_REF_KANTOR trk JOIN VW_REF_KELURAHAN k ON k.KD_DATI2 = trk.KD_DATI2 AND k.KD_KECAMATAN = trk.KD_KECAMATAN
        WHERE trk.KD_DATI2 ='$request->kabkota' AND trk.KD_KECAMATAN = '$request->kecamatan' AND k.KD_KELURAHAN = '$request->kelurahan'")[0];
        echo json_encode($kantor);
    }

    public function create_pelayanan(Request $request)
    {

        DB::beginTransaction();
        $user = auth()->user();
        $userid = $user->userid;
        $nik_npwp_kehakiman = $user->nik_npwp_nokehakiman;
        $datapajak = explode('|',$request->pelayanansubid);
        $jenisDokumen = intval($request->jenis_dokumen);

        $subpel = explode('|',$request->pelayanansubid);
        $plynan = explode('|',$request->pelayananid);

        // add check pergub 60 before insert
        $request->request->add(['tahun' => $request->tahun_pajak]);
        $request->request->add(['idsubpelayanan' => end($subpel)]);
        $request->request->add(['idpelayanan' => end($plynan)]);

        if (in_array(end($subpel), array('1401002', '1401001'))) {
            $validate_pergub = $this->check_pergub60($request, $request->nopd);
            if (!$validate_pergub->getData()->valid) {
                session()->flash('error', $validate_pergub->getData()->message);
                return redirect('wp/pelayanan');
            }
        }


        $id_jenis_pelayanan = intval($datapajak[0]);
        $urut_detail_pelayanan = intval($datapajak[1]);
        $jenis_pajak_id = intval($datapajak[2]);
        $urut_jns_pelayanan = intval($datapajak[3]);
        $id_jns_pelayanan_det = intval($datapajak[4]);

        $MPermohonanPelayanan = new MPermohonanPelayanan;
        $MPermohonanPelayanan->id_jenis_pajak = $jenis_pajak_id;
        $MPermohonanPelayanan->id_jenis_pelayanan = $id_jenis_pelayanan;
        $searchVal = array(".", "-");
        if ($request->kriteria_wp==0){
            $nik =str_replace($searchVal, '', $request->nikpemohon);
            $MPermohonanPelayanan->nik_npwp_pemohon = $nik;
        }else{
            $npwp = str_replace($searchVal, '', $request->npwppemohon);
            $MPermohonanPelayanan->nik_npwp_pemohon = $npwp;
        }

        $MPermohonanPelayanan->tahun_pajak = $request->tahun_pajak;
        $MPermohonanPelayanan->status_permohonan = 1;
        $MPermohonanPelayanan->jenis_dokumen = $jenisDokumen;
        $MPermohonanPelayanan->tgl_permohonan = date("Y-m-d H:i:s");
        $MPermohonanPelayanan->nama_pemohon = strtoupper($request->nama);
        $MPermohonanPelayanan->alamat_pemohon = strtoupper($request->alamat);
        $MPermohonanPelayanan->rt_pemohon = strtoupper($request->rt);
        $MPermohonanPelayanan->rw_pemohon = strtoupper($request->rw);
        $MPermohonanPelayanan->kel_pemohon = strtoupper($request->kelurahan_wp);
        $MPermohonanPelayanan->kec_pemohon = strtoupper($request->kecamatan_wp);
        $MPermohonanPelayanan->dati2_pemohon = strtoupper($request->kabkot_wp);
        $MPermohonanPelayanan->prop_pemohon = strtoupper($request->propinsi_wp);
        $MPermohonanPelayanan->npwpd_pemohon = strtoupper($request->npwpd);
        $MPermohonanPelayanan->nopd_pemohon = strtoupper($request->nopd);
        $MPermohonanPelayanan->no_ketetapan_pemohon = strtoupper($request->no_ketetapan);


        $MPermohonanPelayanan->kd_prop_op = $request->provinsi;
        $MPermohonanPelayanan->kd_dati2_op = $request->kabkot;
        $MPermohonanPelayanan->kd_kec_op = $request->kecamatan;
        $MPermohonanPelayanan->kd_kel_op = $request->kelurahan;

        $MPermohonanPelayanan->kode_wilayah = $request->provinsi.''.$request->kabkot.''.$request->kecamatan.''.$request->kelurahan;
        //$MPermohonanPelayanan->alamat_objek = strtoupper($request->alamat_objek).' RT '.strtoupper($request->rt_objek).' RW '.strtoupper($request->rw_objek);
        $MPermohonanPelayanan->alamat_objek = strtoupper($request->alamat_objek);
        $MPermohonanPelayanan->rt_op = strtoupper($request->rt_objek);
        $MPermohonanPelayanan->rw_op = strtoupper($request->rw_objek);


        $MPermohonanPelayanan->dati2_objek = kota($request->kabkot);
        $MPermohonanPelayanan->kec_objek = kecamatan($request->kabkot, $request->kecamatan);
        $MPermohonanPelayanan->kel_objek = kelurahan($request->kabkot, $request->kecamatan, $request->kelurahan);

        $MPermohonanPelayanan->nama_op = strtoupper($request->nama_objek);
        $MPermohonanPelayanan->jenis_pemohon = $request->kriteria_wp;
        $MPermohonanPelayanan->nik_npwp_m_user = $user->nik_npwp_nokehakiman;
        $MPermohonanPelayanan->m_user_id = $user->userid;
        $MPermohonanPelayanan->presentase_pengajuan = $request->presentase;
        $kabkota = $request->kabkot;
        $kecamatan = $request->kecamatan;
        $namakantor=DB::select("SELECT ID from TBL_REF_KANTOR
        WHERE KD_DATI2 ='$kabkota' AND  KD_KECAMATAN = '$kecamatan'")[0];
        $idkantor = $namakantor->id;

        $MPermohonanPelayanan->unit_kewenangan =$idkantor;

        $nopel = $this->get_nopel($idkantor,$jenis_pajak_id,$urut_jns_pelayanan);
        $MPermohonanPelayanan->no_pelayanan = $nopel;
        $MPermohonanPelayanan->urut_sub_detail = $urut_detail_pelayanan;

        //prev layanan, need execute before $MPermohonanPelayanan->save() below
        $dataMPelayanan  = MPermohonanPelayanan::where('m_user_id', $user->userid)
        ->where('id_jenis_pajak', $jenis_pajak_id)
        ->where('id_jenis_pelayanan', $id_jenis_pelayanan)
        ->orderBy('tgl_permohonan', 'desc')
        ->first();

        // get last data pendukung
        // $prevDataPendukung = NULL;
        // if ($dataMPelayanan !== NULL) {
        //     $prevDataPendukung = DB::select("
        //     SELECT
        //     A.ID_TEMPLATE_DOK_PEL DOKUMENID,
        //     A.LAMPIRAN_DOKUMEN DOKUMEN,
        //     A.URUT_PELAYANAN PERSYARATANID,
        //     A.URUT_DOKUMEN,
        //     A.KET_OPTIONAL MANDATORY,
        //     '' LINK_DOKUMEN,
        //     '' KETERANGAN_DOKUMEN,
        //     $jenis_pajak_id  ID_JENIS_PELAYANAN,
        //     B.PATH_FILE,
        //     B.NAMA_FILE LAMPIRAN_DOKUMEN,
        //     B.FILETYPE
        //     FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A, REF_JENIS_PELAYANAN_NEW C
        //     ,TBL_D_PERMOHONAN_PELAYANAN B, TBL_M_PERMOHONAN_PELAYANAN D
        //     , REF_JENIS_PELAYANAN_DETAIL_NEW E
        //     WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
        //     AND C.URUT = A.URUT_PELAYANAN
        //     AND B.ID_TEMPLATE_DOK_PEL = A.ID_TEMPLATE_DOK_PEL
        //     AND C.ID_JNS_PAJAK = B.ID_JENIS_PAJAK
        //     AND C.URUT = B.URUT_PELAYANAN
        //     AND D.M_PERMOHONAN_ID = B.M_PERMOHONAN_ID
        //     AND E.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
        //     AND B.M_PERMOHONAN_ID = $dataMPelayanan->m_permohonan_id
        //     AND C.ID_JNS_PAJAK = $jenis_pajak_id
        //     AND C.URUT = $urut_jns_pelayanan
        //     AND E.URUT_DETAIL_PELAYANAN = $urut_detail_pelayanan
        //     ORDER BY A.URUT_DOKUMEN"
        //     );
        // }



        // dd($user);
        if($MPermohonanPelayanan->save()) {

            $dataPendukung = DB::select("SELECT
            A.ID_TEMPLATE_DOK_PEL DOKUMENID,
            A.LAMPIRAN_DOKUMEN|| ' ' || nm_sub_detail DOKUMEN,
            A.URUT_PELAYANAN PERSYARATANID,
            A.URUT_DOKUMEN,
            A.KET_OPTIONAL MANDATORY,
            '' LINK_DOKUMEN,
            '' KETERANGAN_DOKUMEN,
             D.ID_JNS_PELAYANAN, D.NM_PELAYANAN_DETAIL,D.URUT_DETAIL_PELAYANAN
            FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A,
            REF_JENIS_PELAYANAN_NEW C,
            REF_JENIS_PELAYANAN_DETAIL_NEW D
            WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
            AND C.URUT = A.URUT_PELAYANAN
            AND D.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
            AND A.URUT_DETAIL_PELAYANAN = D.URUT_DETAIL_PELAYANAN
            AND C.ID_JNS_PAJAK = $jenis_pajak_id
            AND C.URUT = $urut_jns_pelayanan
            AND D.URUT_DETAIL_PELAYANAN = $urut_detail_pelayanan
            ORDER BY  A.URUT_DOKUMEN");




            // should inside if condition?
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);
            foreach($dataPendukung as $pendukung){
                if($request->hasFile('imagedokumenpendukung'.$pendukung->dokumenid)) {

                    // $subpath = "wp/$userid/$jenis_pajak_id";
                    $subpath = "/Data-Wajib-Pajak" ."/$nik_npwp_kehakiman"."depepe"."/$jenis_pajak_id";
                    $dokumen = $request->file('imagedokumenpendukung'.$pendukung->dokumenid);
                    $folder = $user->nik_npwp_nokehakiman.'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $destination = $pajakonlinefiles.'/pelayanan_general/'.$folder.'/'.$nopel;
                    //$filename = str_replace('/', '_', $pendukung->dokumen).date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    $filename = 'add'.$pendukung->dokumenid.$pendukung->urut_detail_pelayanan.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();

                    if (!config('bprd.hcp_upload')) {
                        $dokumen->move($destination, $filename);
                    } else {
                        // HCP upload
                        $hcp->uploadHCPFileNew($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id);
                        $filename = 'HCP://' . $filename;
                    }

                    $dPendukung = new DPermohonanPelayanan;
                    $dPendukung->m_permohonan_id = $MPermohonanPelayanan->m_permohonan_id;
                    $dPendukung->id_template_dok_pel = $pendukung->dokumenid;
                    $dPendukung->id_jenis_pajak = $jenis_pajak_id;
                    $dPendukung->urut_pelayanan = $urut_jns_pelayanan;
                    $dPendukung->urut_dokumen = $pendukung->urut_dokumen;
                    $dPendukung->lampiran_dokumen = $pendukung->dokumen;
                    // Urut Detail Pelayanan
                    $dPendukung->urut_sub_detail  = $pendukung->urut_detail_pelayanan;
                    //$dPendukung->

                    $dPendukung->ket_optional = $pendukung->mandatory;
                    $dPendukung->nama_file = $filename;
                    $dPendukung->path_file = $subpath;
                    $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                    $dPendukung->save();
                } else {
                    $nama_file = 'NULL';
                    $path_file = NULL;
                    $filetype = NULL;


                    if ((!empty($request->use_last_document) && in_array($pendukung->urut_dokumen, $request->use_last_document))) {
                        $prevDataPendukung = DB::select("
                            SELECT
                            A.ID_TEMPLATE_DOK_PEL DOKUMENID,
                            A.LAMPIRAN_DOKUMEN DOKUMEN,
                            A.URUT_PELAYANAN PERSYARATANID,
                            A.URUT_DOKUMEN,
                            A.KET_OPTIONAL MANDATORY,
                            '' LINK_DOKUMEN,
                            '' KETERANGAN_DOKUMEN,
                            $jenis_pajak_id  ID_JENIS_PELAYANAN,
                            B.PATH_FILE,
                            B.NAMA_FILE LAMPIRAN_DOKUMEN,
                            B.FILETYPE
                            FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A, REF_JENIS_PELAYANAN_NEW C
                            ,TBL_D_PERMOHONAN_PELAYANAN B, TBL_M_PERMOHONAN_PELAYANAN D
                            , REF_JENIS_PELAYANAN_DETAIL_NEW E
                            WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
                            AND C.URUT = A.URUT_PELAYANAN
                            AND B.ID_TEMPLATE_DOK_PEL = A.ID_TEMPLATE_DOK_PEL
                            AND C.ID_JNS_PAJAK = B.ID_JENIS_PAJAK
                            AND C.URUT = B.URUT_PELAYANAN
                            AND D.M_PERMOHONAN_ID = B.M_PERMOHONAN_ID
                            AND E.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
                            AND B.M_PERMOHONAN_ID = $dataMPelayanan->m_permohonan_id
                            AND C.ID_JNS_PAJAK = $jenis_pajak_id
                            AND C.URUT = $urut_jns_pelayanan
                            AND A.URUT_DOKUMEN = $pendukung->urut_dokumen
                            AND E.URUT_DETAIL_PELAYANAN = $urut_detail_pelayanan
                            ORDER BY A.URUT_DOKUMEN"
                        );
                        $dPendukung = new DPermohonanPelayanan;
                        $dPendukung->m_permohonan_id = $MPermohonanPelayanan->m_permohonan_id;
                        $dPendukung->id_template_dok_pel = $pendukung->dokumenid;
                        $dPendukung->id_jenis_pajak = $jenis_pajak_id;
                        $dPendukung->urut_pelayanan = $urut_jns_pelayanan;
                        $dPendukung->urut_dokumen = $pendukung->urut_dokumen;
                        $dPendukung->lampiran_dokumen = $pendukung->dokumen;
                        $dPendukung->ket_optional = $pendukung->mandatory;
                        $dPendukung->nama_file = $prevDataPendukung[0]->lampiran_dokumen;
                        $dPendukung->path_file = $prevDataPendukung[0]->path_file;
                        $dPendukung->filetype = $prevDataPendukung[0]->filetype;
                        $dPendukung->save();
                    }



                    // $nama_file = "kirim_by_kurir";
                    // $path_file = "kirim_by_kurir";
                    // $filetype = "kirim_by_kurir";

                    // if ($prevDataPendukung) {
                    //     foreach($prevDataPendukung as $prevDocs) {
                    //         if ($prevDocs->dokumenid == $pendukung->dokumenid) {
                    //             $nama_file = $prevDocs->lampiran_dokumen;
                    //             $path_file = $prevDocs->path_file;
                    //             $filetype = $prevDocs->filetype;
                    //             break;
                    //         }
                    //     }
                    // }


                }
            }
        }else{
            DB::rollBack();
            session()->flash('error', "Permohonan gagal ditambahkan.");
            return redirect('wp/pelayanan');
        }
        DB::commit();
        session()->flash('success', "Permohonan telah berhasil ditambahkan. Jangan lupa tekan tombol kirim ya!");
        return redirect('wp/pelayanan');
    }
    // VALIDASI PBB
    public function validasi_pbb(Request $request){
        $env = config('app.env');
        $datapajak = explode('|',$request->pelayanansubid);
        $id_urut = intval($datapajak[1]);
        $id_jenis_pelayanan = intval($datapajak[0]);


        //penambahan validasi jika nopd sudah di lakukan permohonan tersebut apa belum
        $cek_validasi = MPermohonanPelayanan::where([
            ['nopd_pemohon', '=', strtoupper($request->nopd)],
            ['tahun_pajak', '=', $request->tahun],
            ['id_jenis_pelayanan', '=', $id_jenis_pelayanan]
        ])->first();

        if ($cek_validasi) {
            $tahun = ('NOP PBB '.$request->nopd.' dengan Tahun Pajak '.$request->tahun.' tercatat sudah mengajukan permohonan dan sedang dalam proses oleh petugas.  Silahkan cek daftar permohonan anda ');
            return json_encode($tahun);
        }


        // CEK TAHUN
        if($id_jenis_pelayanan == 14007){
            $tahunIni = date('Y');

            $cek_exclude = PbbExcludeNopPengurangan::where([
                ['NOP', '=', $request->nopd],
                ['TAHUN_PAJAK', '=', $request->tahun]
            ])->first();

            if ($request->tahun != $tahunIni) {
                $tahun = ("Permohonan gagal ditambahkan. Tahun Pajak tidak sesuai dengan tahun ini");
                return json_encode($tahun);
            }
            $cek_permohonan = MPermohonanPelayanan::where('nopd_pemohon', $request->nopd)
                                      ->where('tahun_pajak', $request->tahun)
                                      ->where('id_jenis_pelayanan','14007')
                                      ->whereNotIn('status_permohonan', [4, 6])
                                      ->first();
            if(($cek_permohonan)){
                $tahun = ("Permohonan gagal ditambahkan. Anda sudah pernah mengajukan NOP PBB dan dengan tahun yang sama");
                return json_encode($tahun);
            }
        }
            if($env == 'production' || $env == 'staging'){
                $cek = DB::select("SELECT
                TO_CHAR(TGL_JATUH_TEMPO_SPPT,'DD FMMONTH YYYY','nls_date_language = INDONESIAN') TGL_JATUH_TEMPO,
                CASE
                    WHEN TOT_PIUTANG = 0
                    THEN 'LUNAS'
                    ELSE 'BELUM LUNAS'
                END STATUS_PEMBAYARAN,
                    THN_PAJAK_SPPT,
                    PBB_YG_HARUS_DIBAYAR_SPPT,
                    TOT_PIUTANG PIUTANG_POKOK
                FROM V_PIUTANG_PBB@DBLINK_PBB_NEW
                WHERE
                    (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) = '".$request->nopd."'
                    AND THN_PAJAK_SPPT < '".$request->tahun."'
                    AND (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) || THN_PAJAK_SPPT NOT IN (SELECT NO_KETETAPAN FROM CORETAX_NG.TC_EXCLUDE@CORETAX WHERE KD_JENIS_PAJAK IN ('PBB') AND STATUS = 1)
                    ORDER BY THN_PAJAK_SPPT DESC
                ");
            }else{
                $cek = DB::select("SELECT
                TO_CHAR(TGL_JATUH_TEMPO_SPPT,'DD FMMONTH YYYY','nls_date_language = INDONESIAN') TGL_JATUH_TEMPO,
                CASE
                    WHEN TOT_PIUTANG = 0
                    THEN 'LUNAS'
                    ELSE 'BELUM LUNAS'
                END STATUS_PEMBAYARAN,
                    THN_PAJAK_SPPT,
                    PBB_YG_HARUS_DIBAYAR_SPPT,
                    TOT_PIUTANG PIUTANG_POKOK
                FROM PBB.V_PIUTANG_PBB
                WHERE
                    (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) = '".$request->nopd."'
                    AND THN_PAJAK_SPPT < '".$request->tahun."'
                    ORDER BY THN_PAJAK_SPPT DESC
                ");
            }
            // CARI TAHUN BELUM LUNAS
            $jml=count($cek)-1;
            $par=0;
            for($i=0; $i<=$jml; $i++){
                if($cek[$i]->status_pembayaran == "BELUM LUNAS") {
                    $tahun_tunggakan[] = $cek[$i]->thn_pajak_sppt;
                    $par = 1;
                }
            }


            //CEK STATUS PEMBAYARAN BELUM LUNAS
            if(empty($cek_exclude) && ($par == 1 && $id_jenis_pelayanan != 14018)) {
                DB::rollBack();
                $message=implode(", ",$tahun_tunggakan);
                $tahun = ("Permohonan gagal ditambahkan. Anda memiliki tunggakan PBB-P2 Pada Tahun: " . $message);
                return json_encode($tahun);
            }

        // VALIDASI PBB BY PROC
        $result = null;
        $data = DB::table('DUAL')
        ->selectRaw("func_pelayanan_pbb_validasi('".$id_jenis_pelayanan."','".$id_urut."','".$request->nopd."','".$request->tahun."') AS hasil_validasi")
        ->first();
        $result = explode('|',$data->hasil_validasi);

        if($result[0] != 0){
            $tahun = $result[2];
            return json_encode($tahun);
            //    session()->flash('error', $message);
            //    return redirect('wp/pbb/tambah-pelayanan');
        }
        else{
            if($id_jenis_pelayanan == 14007){


                if (!empty($cek_exclude))
                {
                    if( empty($request->tgl_download) || empty($request->penerima_sppt)){
                        $tahun = 2;
                        return json_encode($tahun);
                    }
                    $tahun = 1;
                    return json_encode($tahun);
                }
                    $cek_download = RegEsppt::whereRaw("to_char(TGL_KIRIM, 'YYYYMMDD') < TO_CHAR(ADD_MONTHS(SYSDATE, -3),'YYYYMMDD')")
                                            ->where('THN_PAJAK', $request->tahun)
                                            ->where('NOP', $request->nopd)
                                            ->first();
                if (!empty($cek_download)) {
                    if( empty($request->tgl_download) || empty($request->penerima_sppt)){
                       //KALAU PERLU INPUTAN DOWNLOAD
                        // $tahun = 2;
                        // return json_encode($tahun);
                        $tahun = ("Permohonan gagal ditambahkan. Permohonan tidak dapat dilakukan karena sudah lebih dari 3 bulan sejak SPPT diterbitkan");
                        return json_encode($tahun);

                    }
                }
                $tahun = ("Permohonan gagal ditambahkan. Permohonan tidak dapat dilakukan karena sudah lebih dari 3 bulan sejak SPPT diterbitkan");
                return json_encode($tahun);
                // $tahun = 1;
                // return json_encode($tahun);
            }
            $tahun = 1;
            return json_encode($tahun);
        }
    }


    public function create_pelayanan_pbb(Request $request)
    {
        $prevDocument = json_decode($request->prevDocument);

        //dd($prevDocument);
        // die();
        DB::beginTransaction();
        $user = auth()->user();
        $userid = $user->userid;
        $nik_npwp_kehakiman = $user->nik_npwp_nokehakiman;
        $datapajak = explode('|',$request->pelayanansubid);
        $jenisDokumen = intval($request->jenis_dokumen);

        //$totalPemecahan = $request->total-pemecahan;

        $subpel = explode('|',$request->pelayanansubid);
        $plynan = explode('|',$request->pelayananid);

        // // add check pergub 60 before insert
        // $request->request->add(['tahun' => $request->tahun_pajak]);
        // $request->request->add(['idsubpelayanan' => end($subpel)]);
        // $request->request->add(['idpelayanan' => end($plynan)]);

        if (in_array(end($subpel), array('1401002', '1401001'))) {
            $validate_pergub = $this->check_pergub60($request, $request->nopd);
            if (!$validate_pergub->getData()->valid) {
                session()->flash('error', $validate_pergub->getData()->message);
                return redirect('wp/pbb/index');
            }
        }


        $id_jenis_pelayanan = intval($datapajak[0]);
        $urut_detail_pelayanan = intval($datapajak[1]);
        $jenis_pajak_id = intval($datapajak[2]);
        $urut_jns_pelayanan = intval($datapajak[3]);
        $id_jns_pelayanan_det = intval($datapajak[4]);
        $MPermohonanPelayanan = new MPermohonanPelayanan;
        $MPermohonanPelayanan->id_jenis_pajak = $jenis_pajak_id;
        $MPermohonanPelayanan->id_jenis_pelayanan = $id_jenis_pelayanan;
        $searchVal = array(".", "-");
        if ($request->kriteria_wp==0){
            $nik =str_replace($searchVal, '', $request->nikpemohon);
            $MPermohonanPelayanan->nik_npwp_pemohon = $nik;
        } elseif ($request->kriteria_wp==2) {
            $niora =str_replace($searchVal, '', $request->niorapemohon);
            $MPermohonanPelayanan->nik_npwp_pemohon = strtoupper($niora);
        }else{
            $npwp = str_replace($searchVal, '', $request->npwppemohon);
            $MPermohonanPelayanan->nik_npwp_pemohon = $npwp;
        }

        $MPermohonanPelayanan->total_pemecahan = null;

        if (in_array(end($subpel), ['1400201'])) {
            $MPermohonanPelayanan->total_pemecahan = $request->totalpemecahan;
        }

        $MPermohonanPelayanan->tahun_pajak = $request->tahun_pajak;
        $MPermohonanPelayanan->status_permohonan = 3;
        $MPermohonanPelayanan->jenis_dokumen = $jenisDokumen;
        $MPermohonanPelayanan->tgl_permohonan = date("Y-m-d H:i:s");
        $MPermohonanPelayanan->tgl_kirim= date("Y-m-d H:i:s");
        if($request->kriteria_wp==2) {
            $MPermohonanPelayanan->nama_pemohon = strtoupper($request->nama_pemohon_asing);
        } else {
            $MPermohonanPelayanan->nama_pemohon = strtoupper($request->nama);
        }
        $MPermohonanPelayanan->alamat_pemohon = strtoupper($request->alamat);
        $MPermohonanPelayanan->rt_pemohon = strtoupper($request->rt);
        $MPermohonanPelayanan->rw_pemohon = strtoupper($request->rw);
        $MPermohonanPelayanan->kel_pemohon = strtoupper($request->kelurahan_wp);
        $MPermohonanPelayanan->kec_pemohon = strtoupper($request->kecamatan_wp);
        $MPermohonanPelayanan->dati2_pemohon = strtoupper($request->kabkot_wp);
        if($id_jenis_pelayanan == 14015){
            $MPermohonanPelayanan->prop_pemohon = strtoupper($request->propinsi_wp_pembebasan);
        } else {
            $MPermohonanPelayanan->prop_pemohon = strtoupper($request->propinsi_wp);
        }
        $MPermohonanPelayanan->npwpd_pemohon = strtoupper($request->npwpd);
        $MPermohonanPelayanan->nopd_pemohon = strtoupper($request->nopd);
        $MPermohonanPelayanan->no_ketetapan_pemohon = strtoupper($request->no_ketetapan);


        $MPermohonanPelayanan->kd_prop_op = $request->provinsi;
        $MPermohonanPelayanan->kd_dati2_op = $request->kabkot;
        $MPermohonanPelayanan->status_wp = $request->status_wp;
        $MPermohonanPelayanan->no_sk_wp = strtoupper($request->no_sk);
        $MPermohonanPelayanan->nama_sk_wp = strtoupper($request->nama_sk);
        $MPermohonanPelayanan->id_hubungan_wp = strtoupper($request->hubungan_wp);
        $MPermohonanPelayanan->objek_ke = ($request->objek_ke);

        $MPermohonanPelayanan->kd_kec_op = $request->kecamatan;
        $MPermohonanPelayanan->kd_kel_op = $request->kelurahan;

        $MPermohonanPelayanan->kode_wilayah = $request->provinsi.''.$request->kabkot.''.$request->kecamatan.''.$request->kelurahan;
        //$MPermohonanPelayanan->alamat_objek = strtoupper($request->alamat_objek).' RT '.strtoupper($request->rt_objek).' RW '.strtoupper($request->rw_objek);
        $MPermohonanPelayanan->alamat_objek = strtoupper($request->alamat_objek);
        $MPermohonanPelayanan->rt_op = strtoupper($request->rt_objek);
        $MPermohonanPelayanan->rw_op = strtoupper($request->rw_objek);


        $MPermohonanPelayanan->dati2_objek = kota($request->kabkot);

        $MPermohonanPelayanan->kec_objek = kecamatan($request->kabkot, $request->kecamatan);
        $MPermohonanPelayanan->kel_objek = kelurahan($request->kabkot, $request->kecamatan, $request->kelurahan);

        $MPermohonanPelayanan->nama_op = strtoupper($request->nama_objek);
        $MPermohonanPelayanan->jenis_pemohon = $request->kriteria_wp;
        $MPermohonanPelayanan->nik_npwp_m_user = $user->nik_npwp_nokehakiman;
        $MPermohonanPelayanan->m_user_id = $user->userid;
        $MPermohonanPelayanan->nm_yg_menerima_sppt = $request->penerima_sppt;
        $MPermohonanPelayanan->tgl_terima_wp_sppt = $request->tgl_download;
        if($id_jenis_pelayanan==14018){
            $MPermohonanPelayanan->presentase_pengajuan = 100;
        }else{
            $MPermohonanPelayanan->presentase_pengajuan = $request->presentase;
        }

        $kabkota = $request->kabkot;
        $kecamatan = $request->kecamatan;
        $namakantor=DB::select("SELECT ID from TBL_REF_KANTOR
        WHERE KD_DATI2 ='$kabkota' AND  KD_KECAMATAN = '$kecamatan'")[0];
        $idkantor = $namakantor->id;

        $MPermohonanPelayanan->unit_kewenangan =$idkantor;

        $nopel = $this->get_nopel($idkantor,$jenis_pajak_id,$urut_jns_pelayanan);
        $MPermohonanPelayanan->no_pelayanan = $nopel;
        $MPermohonanPelayanan->urut_sub_detail = $urut_detail_pelayanan;
        $MPermohonanPelayanan->source = '2';

        //prev layanan, need execute before $MPermohonanPelayanan->save() below
        $dataMPelayanan  = MPermohonanPelayanan::where('m_user_id', $user->userid)
        ->where('id_jenis_pajak', $jenis_pajak_id)
        ->where('id_jenis_pelayanan', $id_jenis_pelayanan)
        ->orderBy('tgl_permohonan', 'desc')
        ->first();


        if($MPermohonanPelayanan->save()) {
            /*
            $dataPendukung = DB::select("SELECT
            A.ID_TEMPLATE_DOK_PEL DOKUMENID,
            A.LAMPIRAN_DOKUMEN|| ' ' || nm_sub_detail DOKUMEN,
            A.URUT_PELAYANAN PERSYARATANID,
            A.URUT_DOKUMEN,
            A.KET_OPTIONAL MANDATORY,
            '' LINK_DOKUMEN,
            '' KETERANGAN_DOKUMEN,
             D.ID_JNS_PELAYANAN, D.NM_PELAYANAN_DETAIL,D.URUT_DETAIL_PELAYANAN
            FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A,
            REF_JENIS_PELAYANAN_NEW C,
            REF_JENIS_PELAYANAN_DETAIL_NEW D
            WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
            AND C.URUT = A.URUT_PELAYANAN
            AND D.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
            AND A.URUT_DETAIL_PELAYANAN = D.URUT_DETAIL_PELAYANAN
            AND C.ID_JNS_PAJAK = $jenis_pajak_id
            AND C.URUT = $urut_jns_pelayanan
            AND D.URUT_DETAIL_PELAYANAN = $urut_detail_pelayanan
            ORDER BY  A.URUT_DOKUMEN");
            */

            $dataPendukung = DB::select("
                SELECT  A.ID_TEMPLATE_DOK_PEL DOKUMENID,
                        A.LAMPIRAN_DOKUMEN|| ' ' || A.NM_SUB_DETAIL DOKUMEN,
                        A.URUT_PELAYANAN PERSYARATANID,
                        A.URUT_DOKUMEN,
                        A.KET_OPTIONAL MANDATORY,
                        '' LINK_DOKUMEN,
                        '' KETERANGAN_DOKUMEN,
                        A.URUT_DETAIL_PELAYANAN
                FROM    REF_TEMPLATE_DOKUMEN_PEL_NEW A
                WHERE   A.ID_JNS_PAJAK = $jenis_pajak_id
                AND     A.URUT_PELAYANAN = $urut_jns_pelayanan
                AND     A.URUT_DETAIL_PELAYANAN = $urut_detail_pelayanan
                ORDER BY
                        A.URUT_DOKUMEN");

            // should inside if condition?
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);
            $counter = 0;
            $newFileIds = [];
            $newFileIds['id'][0] = '';
            foreach($dataPendukung as $pendukung){
                if($request->hasFile('imagedokumenpendukung'.$pendukung->dokumenid)) {
                    $newFileIds['id'][$counter] = $pendukung->dokumenid;
                    $newFileIds['status'][$counter] = 'New';
                    $counter++;
                    // $subpath = "wp/$userid/$jenis_pajak_id";
                    $subpath = "/Data-Wajib-Pajak" ."/$nik_npwp_kehakiman"."depepe"."/$jenis_pajak_id";
                    $dokumen = $request->file('imagedokumenpendukung'.$pendukung->dokumenid);
                    $folder = $user->nik_npwp_nokehakiman.'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $destination = $pajakonlinefiles.'/pelayanan_general/'.$folder.'/'.$nopel;
                    //$filename = str_replace('/', '_', $pendukung->dokumen).date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    $filename = 'add'.$pendukung->dokumenid.$pendukung->urut_detail_pelayanan.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();

                    if (!config('bprd.hcp_upload')) {
                        $dokumen->move($destination, $filename);
                    } else {
                        // HCP upload
                        $hcp->uploadHCPFileNew($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id);
                        $filename = 'HCP://' . $filename; //awg
                    }

                    $dPendukung = new DPermohonanPelayanan;
                    $dPendukung->m_permohonan_id = $MPermohonanPelayanan->m_permohonan_id;
                    $dPendukung->id_template_dok_pel = $pendukung->dokumenid;
                    $dPendukung->id_jenis_pajak = $jenis_pajak_id;
                    $dPendukung->urut_pelayanan = $urut_jns_pelayanan;
                    $dPendukung->urut_dokumen = $pendukung->urut_dokumen;
                    $dPendukung->lampiran_dokumen = $pendukung->dokumen;
                    $dPendukung->urut_sub_detail  = $pendukung->urut_detail_pelayanan;

                    $dPendukung->ket_optional = $pendukung->mandatory;
                    $dPendukung->nama_file = $filename;
                    $dPendukung->path_file = $subpath;
                    $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                    $dPendukung->save();
                } else {
                    $nama_file = 'NULL';
                    $path_file = NULL;
                    $filetype = NULL;

                }
            }
        }else{

            DB::rollBack();
            session()->flash('error', "Permohonan gagal ditambahkan.");
        }

        $counter = 0;
        $statusFileIds = [];
        if(!empty($request->prevDocument)){
            foreach ($prevDocument as $doc) {
                $exist = false;
                foreach($newFileIds['id'] as $k => $v){
                    if($doc->id_template_dok_pel == $v){
                        $exist = true;
                        break;
                    };
                };

                if(!$exist){
                    $statusFileIds['id'][$counter] = $doc->id_template_dok_pel;
                    $statusFileIds['status'][$counter] = 'Old';

                    $dPendukung = new DPermohonanPelayanan;
                    $dPendukung->m_permohonan_id =  $MPermohonanPelayanan->m_permohonan_id;
                    $dPendukung->id_template_dok_pel = $doc->id_template_dok_pel;
                    $dPendukung->id_jenis_pajak = $jenis_pajak_id;
                    $dPendukung->urut_pelayanan = $urut_jns_pelayanan;
                    $dPendukung->urut_dokumen = $doc->urut_dokumen;
                    $dPendukung->lampiran_dokumen = $doc->lampiran_dokumen;
                    $dPendukung->ket_optional = $doc->mandatory;
                    $dPendukung->urut_sub_detail = $doc->urut_sub_detail;
                    $dPendukung->nm_sub_detail = $doc->nm_sub_detail;
                    $dPendukung->nama_file = $doc->nama_file;
                    $dPendukung->path_file = $doc->path_file;
                    $dPendukung->save();
                } else {
                    $statusFileIds['id'][$counter] = $doc->id_template_dok_pel;
                    $statusFileIds['status'][$counter] = 'New';
                };
                $counter++;
            }
        }
        // dd($statusFileIds);

        DB::commit();
        return redirect("/print_srt_permohonan/$MPermohonanPelayanan->id_jenis_pelayanan/$MPermohonanPelayanan->m_permohonan_id");
        // session()->flash('success', "Permohonan telah berhasil dibuat. Petugas akan melanjutkan proses permohonan anda, tunggu pemberitahuan selanjutnya!");
    }

    public function detail_wp($id)
    {
        $user = Auth::User();
        $permohonan = MPermohonanPelayanan::where('M_PERMOHONAN_ID',$id)->first();
        $dataDetail = DPermohonanPelayanan::where('M_PERMOHONAN_ID', $id)->get();
        abort_if($permohonan->m_user_id != auth()->id(), 403);
        return view('wp.pelayanan.detail_wp', compact('$permohonan'));

    }

    public function get_jenis_pelayanan($jenis_pajak_id) {

        try {
            $jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $jenis_pajak_id);
            $jenis_pelayanan = $jenis_pelayanan->whereNotIn('id_jns_pelayanan', array('14007','14018', '14015')); // Exclude Pelayanan PBB Khusus
            if(request()->has('addMode')) { // check if the query string has addMode which is from tambah_pelayanan only
                $jenis_pelayanan = $jenis_pelayanan->where('status_aktif', 'Y');
            }

            $jenis_pelayanan = $jenis_pelayanan->orderBy('urut', 'asc')->get();

            $allOption = new \stdClass;
            $allOption->id_jns_pelayanan = 'ALL';
            $allOption->nama = 'Semua Jenis Pelayanan';
            $jenis_pelayanan->prepend($allOption);

            echo json_encode($jenis_pelayanan);
        } catch(Execption $e) {
            echo json_encode($e);
        }
    }


    // Get Jenis Sub Pelayanan PBB
    public function get_jenis_sub_pelayanan_pbb($jenis_pelayanan_id) {

        try {

        	$data = explode('|',$jenis_pelayanan_id);
        	// print_r($data);die();

            $id_jns_pajak = intval($data[0]);
            $urut = intval($data[1]);
            $id_jns_pelayanan = intval($data[2]);
            $jenis_sub_pelayanan = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $id_jns_pelayanan)
            ->where('status_aktif', 'Y')
            ->orderBy('urut_tampil', 'asc')
            ->orderBy('nm_pelayanan_detail', 'asc')
            ->get();



            echo json_encode($jenis_sub_pelayanan);
        } catch(Execption $e) {
            echo json_encode($e);
        }
    }

    // Get Jenis Sub Pelayanan
    public function get_jenis_sub_pelayanan($jenis_pelayanan_id) {

        try {

        	$data = explode('|',$jenis_pelayanan_id);
        	// print_r($data);die();

            $id_jns_pajak = intval($data[0]);
            $urut = intval($data[1]);
            $id_jns_pelayanan = intval($data[2]);
            $jenis_sub_pelayanan = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $id_jns_pelayanan)
            ->where('status_aktif', 'Y')
            ->orderBy('urut', 'asc')
            ->get();



            echo json_encode($jenis_sub_pelayanan);
        } catch(Execption $e) {
            echo json_encode($e);
        }
    }


    public function get_jenis_pelayanan_detail($jenis_pelayanan_id) {
        try {
            $referer = request()->headers->get('referer');
            $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $jenis_pelayanan_id);

            if(strpos($referer, 'tambah') !== false) { // check if the requester url contain "tambah" word
                $jenis_pelayanan_detail = $jenis_pelayanan_detail->where('status_aktif', 'Y');
            }
            $jenis_pelayanan_detail = $jenis_pelayanan_detail->orderBy('nm_pelayanan_detail', 'asc')
            ->orderBy('urut_detail_pelayanan', 'asc')
            ->get();

            $allOption = new \stdClass;
            $allOption->id_jns_pelayanan_det = 'ALL';
            $allOption->nama = 'Semua Jenis Sub Pelayanan';
            $jenis_pelayanan_detail->prepend($allOption);

            return response()->json($jenis_pelayanan_detail);
        } catch(Exception $e) {
            echo json_encode($e);
        }
    }


    public function get_jenis_dokumen($pelayanan_id) {

        try {
            $data = explode('|',$pelayanan_id);
            $id_jns_pelayanan = intval($data[0]);
            $urut_detail_pelayanan = intval($data[1]);
            $id_jns_pajak = intval($data[2]);
            $urut_jns_pelayanan = intval($data[3]);
            $id_jns = substr($id_jns_pelayanan, 4 ,1);

            $pendukungs = DB::select("SELECT
            A.ID_TEMPLATE_DOK_PEL DOKUMENID,
            A.LAMPIRAN_DOKUMEN|| ' ' || nm_sub_detail DOKUMEN,
            A.URUT_PELAYANAN PERSYARATANID,
            A.URUT_DOKUMEN,
            A.KET_OPTIONAL MANDATORY,
            '' LINK_DOKUMEN,
            '' KETERANGAN_DOKUMEN,
            A.FLAG_DOWNLOAD,
            A.FILE_DOWNLOAD,
             D.ID_JNS_PELAYANAN, D.NM_PELAYANAN_DETAIL
            FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A,
            REF_JENIS_PELAYANAN_NEW C,
            REF_JENIS_PELAYANAN_DETAIL_NEW D
            WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
            AND C.URUT = A.URUT_PELAYANAN
            AND D.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
            AND A.URUT_DETAIL_PELAYANAN = D.URUT_DETAIL_PELAYANAN
            AND C.ID_JNS_PAJAK = $id_jns_pajak
            AND C.URUT = $urut_jns_pelayanan
            AND D.URUT_DETAIL_PELAYANAN = $urut_detail_pelayanan
            ORDER BY  A.KET_OPTIONAL ");

            // get last submitted Pelayanan
            $user = Auth::User();
            $dataMPelayanan  = MPermohonanPelayanan::where('m_user_id', $user->userid)
            ->where('id_jenis_pajak', $id_jns_pajak)
            ->where('id_jenis_pelayanan', $id_jns_pelayanan)
            ->orderBy('tgl_permohonan', 'desc')
            ->first();

            if ($dataMPelayanan) {
                $no_pelayanan = $dataMPelayanan->no_pelayanan;
            } else {
                $no_pelayanan = 0;
            }

            // get last data pendukung
            $prevDataPendukung = NULL;
            if ($dataMPelayanan !== NULL) {
                $prevDataPendukung = DB::select("
                SELECT
                A.ID_TEMPLATE_DOK_PEL DOKUMENID,
                A.LAMPIRAN_DOKUMEN DOKUMEN,
                A.URUT_PELAYANAN PERSYARATANID,
                A.URUT_DOKUMEN,
                A.KET_OPTIONAL MANDATORY,
                '' LINK_DOKUMEN,
                '' KETERANGAN_DOKUMEN,
                $id_jns_pajak  ID_JENIS_PELAYANAN,
                B.PATH_FILE,
                B.NAMA_FILE LAMPIRAN_DOKUMEN,
                B.FILETYPE
                FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A, REF_JENIS_PELAYANAN_NEW C
                ,TBL_D_PERMOHONAN_PELAYANAN B, TBL_M_PERMOHONAN_PELAYANAN D
                , REF_JENIS_PELAYANAN_DETAIL_NEW E
                WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
                AND C.URUT = A.URUT_PELAYANAN
                AND B.ID_TEMPLATE_DOK_PEL = A.ID_TEMPLATE_DOK_PEL
                AND C.ID_JNS_PAJAK = B.ID_JENIS_PAJAK
                AND C.URUT = B.URUT_PELAYANAN
                AND D.M_PERMOHONAN_ID = B.M_PERMOHONAN_ID
                AND E.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
                AND B.M_PERMOHONAN_ID = $dataMPelayanan->m_permohonan_id
                AND C.ID_JNS_PAJAK = $id_jns_pajak
                AND C.URUT = $urut_jns_pelayanan
                AND E.URUT_DETAIL_PELAYANAN = $urut_detail_pelayanan
                ORDER BY A.URUT_DOKUMEN"
                );

                if(count($prevDataPendukung) == 0) {
                    $prevDataPendukung = null;
                }
            }

            $data = [
                'pendukung' => $pendukungs,
                'prevDataPendukung' => $prevDataPendukung,
                'prevNoPermohonan' => $no_pelayanan,
                'noUser' => $user->nik_npwp_nokehakiman
            ];

            echo json_encode($data);
        } catch(Execption $e) {
            echo json_encode($e);
        }
    }


    /*public function get_jenis_dokumen($pelayanan_id) {
        try {

            $data = explode('|',$pelayanan_id);
            $jenis_pajak_id = intval($data[0]);
            $urut_jns_pelayanan = intval($data[1]);
            $id_jenis_pelayanan = intval($data[2]);
            // dd($jenis_pajak_id,$id_jenis_pelayanan);

            $pendukungs = DB::select("SELECT
            A.ID_TEMPLATE_DOK_PEL DOKUMENID,
            A.LAMPIRAN_DOKUMEN DOKUMEN,
            A.URUT_PELAYANAN PERSYARATANID,
            A.URUT_DOKUMEN,
            A.KET_OPTIONAL MANDATORY,
            '' LINK_DOKUMEN,
            '' KETERANGAN_DOKUMEN,
            $id_jenis_pelayanan ID_JENIS_PELAYANAN
            FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A, REF_JENIS_PELAYANAN_NEW C
            WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
            AND C.URUT = A.URUT_PELAYANAN
            AND C.ID_JNS_PAJAK = $jenis_pajak_id
            AND C.URUT = $urut_jns_pelayanan
            ORDER BY  A.URUT_DOKUMEN");


            echo json_encode($pendukungs);
        } catch(Execption $e) {
            echo json_encode($e);
        }
    }
    */

    public function get_dtpelayanan(Request $request)
    {
        $survei = SurveiLayanan::getActive();        
        $survei_link = $survei->link ?? "#";

        $columns = array(
            0 => 'no',
            1 => 'no_pelayanan',
            2 => 'tgl_rekam',
            3 => 'tgl_kirim',
            4 => 'tgl_approve',
            5 => 'unit_kewenangan',
            6 => 'status_pelayanan',
            7 => 'keterangan',
            8 => 'survei'
        );

        $user = Auth::user();
        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $pelayanan_id = $request->input('pelayanan_id');
        $pelayanan_detail_id = $request->input('pelayanan_detail_id');
        $jenis_pajak_id = $request->input('jenis_pajak_id');


        if ($order == 'no') {
            $order = 'tgl_rekam';
            $dir = 'desc';
        }

        if (empty($request->input('search.value'))) {
            $permohonan = MpermohonanPelayanan::with([
                    "status_pelayanan" => function($q) use($order, $dir) {
                        if($order == 'status_pelayanan')  $q->orderBy('keterangan_id', $dir);
                    },
                    "unit_kewenangan" => function($q) use($order, $dir) {
                        if($order == 'unit_kewenangan')  $q->orderBy('unitkerja', $dir);

                        // if ($pelayanan_id == '14019' && $pelayanan_detail_id == '1401901') {

                        // }
                    }
                ])
                ->leftJoin('tbl_ref_kantor', function($join) {
                    $join->on('tbl_m_permohonan_pelayanan.KD_DATI2_OP', '=', 'tbl_ref_kantor.KD_DATI2');
                    $join->where('tbl_ref_kantor.KD_KECAMATAN', '=', NULL);
                    $join->where('tbl_ref_kantor.KODEUNIT_SAMSAT', '=', NULL);
                })
                ->when($jenis_pajak_id != 'ALL', function($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id == 'ALL'), function($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', 'like', '%' .$pelayanan_id .'%');
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function($q) use ($pelayanan_id, $pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_id)->where('urut_sub_detail', intval(substr($pelayanan_detail_id, -2)));
                })
                ->where('m_user_id', $user->userid)
                ->whereRaw("NVL(source,'0') not in ('2')")
                ->select('tbl_m_permohonan_pelayanan.*', 'tbl_ref_kantor.unitkerja as suban')
                ->offset($start)
                ->limit($limit);

            if($order != 'status_pelayanan' && $order != 'unit_kewenangan') $permohonan = $permohonan->orderBy($order, $dir)->get();
            else $permohonan = $permohonan->get();

            $totalPermohonan = MpermohonanPelayanan::where('m_user_id', $user->userid)
                ->when($jenis_pajak_id != 'ALL', function($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id == 'ALL'), function($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', 'like', '%' .$pelayanan_id .'%');
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function($q) use ($pelayanan_id, $pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_id)->where('urut_sub_detail', intval(substr($pelayanan_detail_id, -2)));
                })
                ->whereRaw("NVL(source,'0') not in ('2')")
                ->count();

            $totalFiltered = $totalPermohonan;
        } else {
            $search = strtolower($request->input('search.value'));
            $permohonan = MpermohonanPelayanan::with([
                    "status_pelayanan" => function($q) use($order, $dir) {
                        if($order == 'status_pelayanan')  $q->orderBy('keterangan_id', $dir);
                    },
                    "unit_kewenangan" => function($q) use($order, $dir) {
                        if($order == 'unit_kewenangan')  $q->orderBy('unitkerja', $dir);
                    }
                 ])
                ->where(function($query) use ($search, $jenis_pajak_id, $pelayanan_id, $user) {
                    $query->whereRaw('lower(no_pelayanan) LIKE (?)', "%{$search}%");
                    $query->where('m_user_id', $user->userid);
                })
                ->when($jenis_pajak_id != 'ALL', function($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id == 'ALL'), function($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', 'like', '%' .$pelayanan_id .'%');
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function($q) use ($pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_detail_id);
                })
                ->orWhereHas('status_pelayanan', function($q) use ($search) {
                    $q->whereRaw('lower(keterangan_id) LIKE (?)', "%{$search}%");
                })
                ->whereRaw("NVL(source,'0') not in ('2')")
                ->offset($start)
                ->limit($limit);

            if($order != 'status_pelayanan' && $order != 'unit_kewenangan') $permohonan = $permohonan->orderBy($order, $dir)->get();

            else $permohonan = $permohonan->get();

            $totalPermohonan = MpermohonanPelayanan::with([
                    "status_pelayanan" => function($q) use($order, $dir) {
                        if($order == 'status_pelayanan')  $q->orderBy('keterangan_id', $dir);
                    },
                    "unit_kewenangan" => function($q) use($order, $dir) {
                        if($order == 'unit_kewenangan')  $q->orderBy('unitkerja', $dir);
                    }
                ])
                ->where(function($query) use ($search, $jenis_pajak_id, $pelayanan_id, $user) {
                    $query->whereRaw('lower(no_pelayanan) LIKE (?)', "%{$search}%");
                    $query->where('m_user_id', $user->userid);
                })
                ->when($jenis_pajak_id != 'ALL', function($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id == 'ALL'), function($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', 'like', '%' .$pelayanan_id .'%');
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function($q) use ($pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_detail_id);
                })
                ->orWhereHas('status_pelayanan', function($q) use ($search) {
                    $q->whereRaw('lower(keterangan_id) LIKE (?)', "%{$search}%");
                })
                ->whereRaw("NVL(source,'0') not in ('2')")
                ->count();

            $totalFiltered = $totalPermohonan;

        }

        // Setup keterangan field
        foreach($permohonan as $object) {
            $object->keterangan .= '<div id="loader'.$object->m_permohonan_id.'" style="display: none;">
                <img src="'.asset('images/loads.gif').'">
                </div>
                <div id="action'.$object->m_permohonan_id.'">';
            $encryptedId = encrypt($object->m_permohonan_id);
                $object->survei = "";

            if($object->status_permohonan == 1) {
                // Detail
                //  $object->keterangan .= '<a href="javascript:void(0);" title="Info Detil" onclick="detail_pelaporan(\''.$object->m_permohonan_id.'\');"><i class="glyphicon glyphicon-th-list"></i></a>';
                 $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('wp/pelayanan/details_pelayanan/' . $encryptedId).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';

                // Edit
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('wp/pelayanan/edit_pelayanan/'. $encryptedId).'"  title="Edit Pelayanan"><i class="glyphicon glyphicon-edit"></i></a>';

                // Kirim
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="request_otp('.$object->m_permohonan_id.')" title="Kirim Permohonan"><i class="glyphicon glyphicon-send"></i></a>';

                // Hapus
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return delete_pelayanan('.$object->m_permohonan_id.');" title="Hapus Permohonan"><i class="glyphicon glyphicon-trash"></i></a>';
            } else if($object->status_permohonan == 2 || $object->status_permohonan == 3) {
                // Detail
                //  $object->keterangan .= '<a href="javascript:void(0);" title="Info Detil" onclick="detail_pelaporan(\''.$object->m_permohonan_id.'\');"><i class="glyphicon glyphicon-th-list"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('wp/pelayanan/details_pelayanan/'. $encryptedId).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';

                if($object->status_permohonan == 2) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="resend_otp('.$object->m_permohonan_id.')" title="Kirim Ulang Kode Verifikasi"><i class="glyphicon glyphicon-repeat"></i></a>';
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="input_kode_otp('.$object->m_permohonan_id.')" title="Input Kode Verifikasi"><i class="glyphicon glyphicon-open"></i></a>';
                }

                if($object->status_permohonan == 3) {
                    // Chat
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->m_permohonan_id . ', \' umum\')"><i class="glyphicon glyphicon-comment"></i></a>';
                }

            } else if($object->status_permohonan == 4) {
               // Detail
               $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('wp/pelayanan/details_pelayanan/'. $encryptedId ).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';

                // Chat
               $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->m_permohonan_id . ', \' umum\')"><i class="glyphicon glyphicon-comment"></i></a>';

               $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('wp/pelayanan/edit_pelayanan/'. $encryptedId).'"  title="Edit Pelayanan"><i class="glyphicon glyphicon-edit"></i></a>';

            //    // Kirim
            //    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="request_otp('.$object->m_permohonan_id.')" title="Kirim Permohonan"><i class="glyphicon glyphicon-send"></i></a>';

               // Hapus
               $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return delete_pelayanan('.$object->m_permohonan_id.');" title="Hapus Permohonan"><i class="glyphicon glyphicon-trash"></i></a>';

               // Keterangan Petugas
               $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope" onclick="get_pesan_petugas('.$object->m_permohonan_id.')"></i></a>';
            } else if($object->status_permohonan == 5) {
                // Detail
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('wp/pelayanan/details_pelayanan/'.$encryptedId).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';

                // Keterangan Petugas
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope" onclick="get_pesan_petugas('.$object->m_permohonan_id.')"></i></a>';

                // Cetak Tanda Permohonan
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url("/wp/pelayanan/cetak_permohonan_pelayanan/$object->m_permohonan_id").'" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';

                // Chat
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->m_permohonan_id . ', \' umum\')"><i class="glyphicon glyphicon-comment"></i></a>';

            } else if($object->status_permohonan == 6) {
                // Detail
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('wp/pelayanan/details_pelayanan/'. $encryptedId).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';

                // Keterangan Petugas
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope" onclick="get_pesan_petugas('.$object->m_permohonan_id.')"></i></a>';

                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url("/wp/pelayanan/cetak_permohonan_pelayanan/$object->m_permohonan_id").'" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';

                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Cetak SK" onclick="detail_foto(\''.$object->m_permohonan_id.'\');"><i class="glyphicon glyphicon-file"></i></a>';
            
                $object->survei = '<div class="text-center"><a target="_blank" href="'.$survei_link.'" title="Survei"><i class="fas fa-poll"></i></a></div>';

            } else if($object->status_permohonan == 7) {
                // Detail
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('wp/pelayanan/details_pelayanan/'. $encryptedId).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';

                // Chat
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->m_permohonan_id . ', \' umum\')"><i class="glyphicon glyphicon-comment"></i></a>';

                // Cetak
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url("/wp/pelayanan/cetak_permohonan_pelayanan/$object->m_permohonan_id").'" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';

            }

            $object->keterangan .= '</div>';
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPermohonan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $permohonan,
        );

        echo json_encode($json_data);
    }

    public function get_dtpelayanan_pbb(Request $request)
    {
        $survei = SurveiLayanan::getActive();        
        $survei_link = $survei->link ?? "#";

        $columns = array(
            0 => 'no',
            1 => 'no_pelayanan',
            2 => 'nopd_pemohon',
            3 => 'nama_pemohon',
            4 => 'tgl_rekam',
            5 => 'tgl_kirim',
            6 => 'tgl_approve',
            7 => 'unit_kewenangan',
            8 => 'status_pelayanan',
            9 => 'keterangan',
            10 => 'survei'
        );

        $user = Auth::user();
        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $pelayanan_id = $request->input('pelayanan_id');
        $pelayanan_detail_id = $request->input('pelayanan_detail_id');
        $jenis_pajak_id = $request->input('jenis_pajak_id');

        if ($order == 'no') {
            $order = 'tgl_rekam';
            $dir = 'desc';
        }

        if (empty($request->input('search.value'))) {
            $permohonan = MpermohonanPelayanan::with([
                    "status_pelayanan" => function($q) use($order, $dir) {
                        if($order == 'status_pelayanan')  $q->orderBy('keterangan_id', $dir);
                    },
                    "unit_kewenangan" => function($q) use($order, $dir) {
                        if($order == 'unit_kewenangan')  $q->orderBy('unitkerja', $dir);
                    }
                ])
                ->when($jenis_pajak_id != 'ALL', function($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id == 'ALL'), function($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', 'like', '%' .$pelayanan_id .'%');
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function($q) use ($pelayanan_id, $pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_id)->where('urut_sub_detail', intval(substr($pelayanan_detail_id, -2)));
                })
                ->where('m_user_id', $user->userid)
                ->whereIn('source', ['2'])
                ->offset($start)
                ->limit($limit);

            if($order != 'status_pelayanan' && $order != 'unit_kewenangan') $permohonan = $permohonan->orderBy($order, $dir)->get();
            else $permohonan = $permohonan->get();

            $totalPermohonan = MpermohonanPelayanan::where('m_user_id', $user->userid)
                ->when($jenis_pajak_id != 'ALL', function($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id == 'ALL'), function($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', 'like', '%' .$pelayanan_id .'%');
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function($q) use ($pelayanan_id, $pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_id)->where('urut_sub_detail', intval(substr($pelayanan_detail_id, -2)));
                })
                ->whereIn('source', ['2'])
                ->count();

            $totalFiltered = $totalPermohonan;
        } else {
            $search = strtolower($request->input('search.value'));
            $permohonan = MpermohonanPelayanan::with([
                    "status_pelayanan" => function($q) use($order, $dir) {
                        if($order == 'status_pelayanan')  $q->orderBy('keterangan_id', $dir);
                    },
                    "unit_kewenangan" => function($q) use($order, $dir) {
                        if($order == 'unit_kewenangan')  $q->orderBy('unitkerja', $dir);
                    }
                 ])
                ->where(function($query) use ($search, $jenis_pajak_id, $pelayanan_id, $user) {
                    $query->whereRaw('lower(no_pelayanan) LIKE (?)', "%{$search}%");
                    $query->orWhereRaw('lower(nama_pemohon) LIKE (?)', "%{$search}%");
                    $query->orWhereRaw('lower(nopd_pemohon) LIKE (?)', "%{$search}%");
                    $query->where('m_user_id', $user->userid);
                })
                ->when($jenis_pajak_id != 'ALL', function($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id == 'ALL'), function($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', 'like', '%' .$pelayanan_id .'%');
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function($q) use ($pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_detail_id);
                })
                ->orWhereHas('status_pelayanan', function($q) use ($search) {
                    $q->whereRaw('lower(keterangan_id) LIKE (?)', "%{$search}%");
                })
                ->whereIn('source', ['2'])
                ->offset($start)
                ->limit($limit);

            if($order != 'status_pelayanan' && $order != 'unit_kewenangan') $permohonan = $permohonan->orderBy($order, $dir)->get();

            else $permohonan = $permohonan->get();

            $totalPermohonan = MpermohonanPelayanan::with([
                    "status_pelayanan" => function($q) use($order, $dir) {
                        if($order == 'status_pelayanan')  $q->orderBy('keterangan_id', $dir);
                    },
                    "unit_kewenangan" => function($q) use($order, $dir) {
                        if($order == 'unit_kewenangan')  $q->orderBy('unitkerja', $dir);
                    }
                ])
                ->where(function($query) use ($search, $jenis_pajak_id, $pelayanan_id, $user) {
                    $query->whereRaw('lower(no_pelayanan) LIKE (?)', "%{$search}%");
                    $query->orWhereRaw('lower(nama_pemohon) LIKE (?)', "%{$search}%");
                    $query->orWhereRaw('lower(nopd_pemohon) LIKE (?)', "%{$search}%");
                    $query->where('m_user_id', $user->userid);
                })
                ->when($jenis_pajak_id != 'ALL', function($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id == 'ALL'), function($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', 'like', '%' .$pelayanan_id .'%');
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function($q) use ($pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_detail_id);
                })
                ->orWhereHas('status_pelayanan', function($q) use ($search) {
                    $q->whereRaw('lower(keterangan_id) LIKE (?)', "%{$search}%");
                })
                ->whereIn('source', ['2'])
                ->count();

            $totalFiltered = $totalPermohonan;

        }

        // Setup keterangan field
        foreach($permohonan as $object) {
            $object->keterangan .=
                '<div id="loader'.$object->m_permohonan_id.'" style="display: none;"> <img src="'.asset('images/loads.gif').'">
                </div>
                <div id="action'.$object->m_permohonan_id.'">';
            $encryptedId = encrypt($object->m_permohonan_id);
            $object->survei = "";
            // New Visual
            $sts_permohonan = $object->status_permohonan;
            $btn_disbled = 'style="color:grey;opacity:0.25"';

            // Detail
            $btn_dtl = '<td><a href="'.url('wp/pbb/details_pelayanan/' . $encryptedId).'" title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a></td>';


            $btn_edt = '<td><a href="javascript:void(0)" title="Edit Pelayanan"><i class="glyphicon glyphicon-edit" '.$btn_disbled.'></i></a></td>';
            $btn_del = '<td><a href="javascript:void(0)" title="Hapus Pelayanan"><i class="glyphicon glyphicon-trash" '.$btn_disbled.'></i></a></td>';
            $btn_srt = '<td><a href="javascript:void(0)" title="Lihat SK"><i class="glyphicon glyphicon-file" '.$btn_disbled.'></i></a></td>';
            $btn_ttd = '<td><a href="javascript:void(0)" title="Cetak Tanda Terima"><i class="glyphicon glyphicon-print" '.$btn_disbled.'></i></a></td>';
            $btn_psn = '<td><a href="javascript:void(0)" title="Kirim Pesan"><i class="glyphicon glyphicon-comment" '.$btn_disbled.'></i></a></td>';
            $btn_ket = '<td><a href="javascript:void(0)" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope" '.$btn_disbled.'></i></a></td>';
            $btn_pdf = '<td><a href="javascript:void(0)" title="Download Surat Permohonan"><i class="glyphicon glyphicon-save" '.$btn_disbled.'></i></a></td>';

            if ($sts_permohonan == 4){
                //Edit
                $btn_edt = '<td><a href="'.url('wp/pbb/edit_pelayanan/' . $encryptedId).'" title="Edit Pelayanan" target=""><i class="glyphicon glyphicon-edit"></i></a></td>';
                 //Hapus
                $btn_del = '<td><a href="javascript:void(0)" onclick="return delete_pelayanan('.$object->m_permohonan_id.')" title="Hapus Pelayanan"><i class="glyphicon glyphicon-trash"></i></a></td>';
            }

            if ($sts_permohonan == 6){
                $object->survei = '<div class="text-center"><a target="_blank" href="'.$survei_link.'" title="Survei"><i class="fas fa-poll"></i></a></div>';

                 //Download SK
                 $btn_srt = '<td><a  href="javascript:void(0)" onclick="detail_foto('.$object->m_permohonan_id.')" title="Lihat SK"><i class="glyphicon glyphicon-file"></i></a></td>';
                //  $btn_srt = '<td><a href="'.url("/wp/pelayanan/cetak_permohonan_pelayanan/$object->m_permohonan_id").'" title="Lihat SK" target="_blank"><i class="glyphicon glyphicon-file"></i></a>';
            }

            if ($sts_permohonan == 6 || $sts_permohonan == 7){
                //Cetak Tanda Terima
                $btn_ttd = '<td><a href="'.url("/wp/pelayanan/cetak_permohonan_pelayanan/$object->m_permohonan_id").'" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
            }

            if ($sts_permohonan == 4 || $sts_permohonan == 5 || $sts_permohonan == 6 || $sts_permohonan == 7 ){
                //Chat
                $btn_psn = '<td><a  href="javascript:void(0)" onclick="sendChat('.$object->m_permohonan_id. ', \' pbb\')" title="Kirim Pesan"><i class="glyphicon glyphicon-comment"></i></a></td>';
                 //Keterangan Petugas
                $btn_ket = '<td><a  href="javascript:void(0)" onclick="get_pesan_petugas('.$object->m_permohonan_id.')" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope"></i></a></td>';
            }
            if($object->id_jenis_pelayanan == '14007' || $object->id_jenis_pelayanan == '14015'){
                $btn_pdf = '<td><a href="'.url("wp/pelayanan/download_permohonan_pbb/$object->nama_file_srt/$object->m_permohonan_id").'" title="Download Surat Permohonan" target="_blank"><i class="glyphicon glyphicon-save"></i></a>';
            }
            /*
            //Kirim
            $btn_krm = '<td><a href="javascript:void(0)" onclick="request_otp('.$object->m_permohonan_id.')" title="Kirim Pelayanan"><i class="glyphicon glyphicon-send"></i></a></td>';
            //Kirim Ulang OTP
            $btn_rpt = '<td><a  href="javascript:void(0)" onclick="resend_otp('.$object->m_permohonan_id.')" title="Kirim Ulang Kode Verifikasi"><i class="glyphicon glyphicon-repeat"></i></a></td>';
            //Input OTP
            $btn_otp = '<td><a  href="javascript:void(0)" onclick="input_kode_otp('.$object->m_permohonan_id.')" title="Input Kode Verifikasi"><i class="glyphicon glyphicon-open"></i></a></td>';
            */

            $btn_row1 =  $btn_dtl.$btn_ttd.$btn_edt.$btn_del;
            $surat = MPermohonanPelayanan::where('m_permohonan_id', $object->m_permohonan_id)->first();
                if(!empty($surat->nama_file_srt)){
                    $btn_row2 =  $btn_psn.$btn_ket.$btn_srt.$btn_pdf;
                } else {
                    $btn_row2 =  $btn_psn . $btn_ket . $btn_srt;
                }

            $object->keterangan .=
                '<center>
                    <table border="0" cellpadding="0" cellspacing="0">
                        <tr>
                            '.$btn_row1.'
                        </tr>
                        <tr>
                            '.$btn_row2.'
                        </tr>
                    </table>
                </center>';
            /*
            if($object->status_permohonan == 1) {
                // Detail
                //  $object->keterangan .= '<a href="javascript:void(0);" title="Info Detil" onclick="detail_pelaporan(\''.$object->m_permohonan_id.'\');"><i class="glyphicon glyphicon-th-list"></i></a>';
                 $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('wp/pelayanan/details_pelayanan/' . $encryptedId).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';

                // Edit
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('wp/pelayanan/edit_pelayanan/'. $encryptedId).'"  title="Edit Pelayanan"><i class="glyphicon glyphicon-edit"></i></a>';

                // Kirim
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="request_otp('.$object->m_permohonan_id.')" title="Kirim Permohonan"><i class="glyphicon glyphicon-send"></i></a>';

                // Hapus
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return delete_pelayanan('.$object->m_permohonan_id.');" title="Hapus Permohonan"><i class="glyphicon glyphicon-trash"></i></a>';
            } else if($object->status_permohonan == 2 || $object->status_permohonan == 3) {
                // Detail
                //  $object->keterangan .= '<a href="javascript:void(0);" title="Info Detil" onclick="detail_pelaporan(\''.$object->m_permohonan_id.'\');"><i class="glyphicon glyphicon-th-list"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('wp/pelayanan/details_pelayanan/'. $encryptedId).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';

                if($object->status_permohonan == 2) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="resend_otp('.$object->m_permohonan_id.')" title="Kirim Ulang Kode Verifikasi"><i class="glyphicon glyphicon-repeat"></i></a>';
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="input_kode_otp('.$object->m_permohonan_id.')" title="Input Kode Verifikasi"><i class="glyphicon glyphicon-open"></i></a>';
                }

                if($object->status_permohonan == 3) {
                    // Chat
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->m_permohonan_id . ', \' umum\')"><i class="glyphicon glyphicon-comment"></i></a>';
                }

            } else if($object->status_permohonan == 4) {
               // Detail
               $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('wp/pelayanan/details_pelayanan/'. $encryptedId ).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';

                // Chat
               $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->m_permohonan_id . ', \' umum\')"><i class="glyphicon glyphicon-comment"></i></a>';

               $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('wp/pelayanan/edit_pelayanan/'. $encryptedId).'"  title="Edit Pelayanan"><i class="glyphicon glyphicon-edit"></i></a>';

            //    // Kirim
            //    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="request_otp('.$object->m_permohonan_id.')" title="Kirim Permohonan"><i class="glyphicon glyphicon-send"></i></a>';

               // Hapus
               $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return delete_pelayanan('.$object->m_permohonan_id.');" title="Hapus Permohonan"><i class="glyphicon glyphicon-trash"></i></a>';

               // Keterangan Petugas
               $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope" onclick="get_pesan_petugas('.$object->m_permohonan_id.')"></i></a>';
            } else if($object->status_permohonan == 5) {
                // Detail
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('wp/pelayanan/details_pelayanan/'.$encryptedId).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';

                // Keterangan Petugas
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope" onclick="get_pesan_petugas('.$object->m_permohonan_id.')"></i></a>';

                // Cetak Tanda Permohonan
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url("/wp/pelayanan/cetak_permohonan_pelayanan/$object->m_permohonan_id").'" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';

                // Chat
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->m_permohonan_id . ', \' umum\')"><i class="glyphicon glyphicon-comment"></i></a>';

            } else if($object->status_permohonan == 6) {
                // Detail
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('wp/pelayanan/details_pelayanan/'. $encryptedId).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';

                // Keterangan Petugas
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope" onclick="get_pesan_petugas('.$object->m_permohonan_id.')"></i></a>';

                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url("/wp/pelayanan/cetak_permohonan_pelayanan/$object->m_permohonan_id").'" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';

                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Cetak SK" onclick="detail_foto(\''.$object->m_permohonan_id.'\');"><i class="glyphicon glyphicon-file"></i></a>';

            } else if($object->status_permohonan == 7) {
                // Detail
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('wp/pelayanan/details_pelayanan/'. $encryptedId).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';

                // Chat
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->m_permohonan_id . ', \' umum\')"><i class="glyphicon glyphicon-comment"></i></a>';

                // Cetak
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url("/wp/pelayanan/cetak_permohonan_pelayanan/$object->m_permohonan_id").'" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';

            }
            */
            $object->keterangan .= '</div>';
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPermohonan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $permohonan,
        );

        echo json_encode($json_data);
    }

    public function get_pesan_petugas($m_permohonan_id) {

        try {
            $ket_petugas = PermohonanPetugas::where('id_m_permohonan', $m_permohonan_id)
                ->orderBy('id_his', 'desc')
                ->first();

            try {
                $dataNopbaru = NopBaruPemecahan::where('id_m_permohonan', $m_permohonan_id)
                    ->get();

                $permohonanPelayanan = MPermohonanPelayanan::where('M_PERMOHONAN_ID', $m_permohonan_id)
                    ->first();
                $ket_petugas->nop_pemecahan = $dataNopbaru;
                $ket_petugas->status_permohonan = $permohonanPelayanan->status_permohonan;
            } catch (Exception $e) {
                $dataNopbaru = [];
                $ket_petugas->status_permohonan = 0;
                $ket_petugas->nop_pemecahan = $dataNopbaru;
            }
            echo json_encode($ket_petugas);
        } catch(Exception $e) {
            echo json_encode($e);
        }
    }

    public function edit_pelayanan($encryptedId)
    {
        $m_permohonan_id = safelyDecryptId($encryptedId);

        $user = Auth::User();
        // dd($m_permohonan_id);
        $dataMPelayanan  = MPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)->first();
        // return json_encode($dataMPelayanan);
        // dd($dataMPelayanan);
        abort_if($dataMPelayanan->m_user_id != auth()->id(), 403);
        //$dataDPelayanan  = DPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)->first();
        if($dataMPelayanan->id_jenis_pelayanan == "6006") {
            $urut_pelayanan = 6;
        } else {
            $urut_pelayanan = intval(str_replace($dataMPelayanan->id_jenis_pajak,'',$dataMPelayanan->id_jenis_pelayanan));
        }
        // print_r($urut_pelayanan);

        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();
        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->get();
        $jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $dataMPelayanan->id_jenis_pajak)->orderBy('urut', 'asc')->get();
        $jenis_sub_pelayanan = DB::select("SELECT A.NM_PELAYANAN_DETAIL, A.ID_JNS_PELAYANAN_DET FROM REF_JENIS_PELAYANAN_DETAIL_NEW A, TBL_M_PERMOHONAN_PELAYANAN B
								WHERE  A.ID_JNS_PELAYANAN = B.ID_JENIS_PELAYANAN  AND A.URUT_DETAIL_PELAYANAN = B.URUT_SUB_DETAIL AND B.M_PERMOHONAN_ID ='$dataMPelayanan->m_permohonan_id' ")[0];
        $nama_sub_pelayanan = $jenis_sub_pelayanan->nm_pelayanan_detail;

        $namakantor=DB::select("SELECT UNITKERJA from TBL_REF_KANTOR WHERE ID ='$dataMPelayanan->unit_kewenangan' ")[0];

        $alamatop = $dataMPelayanan->alamat_objek;
        $kd_dati2 = substr($dataMPelayanan->kode_wilayah, 2, 2);
        $kd_kecamatan = substr($dataMPelayanan->kode_wilayah, 4, 3);
        $kd_kelurahan = substr($dataMPelayanan->kode_wilayah, 7, 3);
        // $kd_dati2 = $dataMPelayanan->kd_dati2_op;
        // $kd_kecamatan = $dataMPelayanan->kd_kec_op;
        // $kd_kelurahan = $dataMPelayanan->kd_kel_op;

        $jenis_dokumen = $dataMPelayanan->jenis_dokumen;
        /*
        $dataPendukung = DB::select("
        SELECT
        A.ID_TEMPLATE_DOK_PEL DOKUMENID,
        A.LAMPIRAN_DOKUMEN|| ' ' || A.nm_sub_detail DOKUMEN ,
        A.URUT_PELAYANAN PERSYARATANID,
        A.URUT_DOKUMEN,
        A.KET_OPTIONAL MANDATORY,
        '' LINK_DOKUMEN,
        '' KETERANGAN_DOKUMEN,
        $dataMPelayanan->id_jenis_pajak  ID_JENIS_PELAYANAN,
        B.PATH_FILE,
        B.NAMA_FILE LAMPIRAN_DOKUMEN,
        B.FILETYPE
        FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A, REF_JENIS_PELAYANAN_NEW C
        ,TBL_D_PERMOHONAN_PELAYANAN B, TBL_M_PERMOHONAN_PELAYANAN D
        , REF_JENIS_PELAYANAN_DETAIL_NEW E
        WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
        AND C.URUT = A.URUT_PELAYANAN
        AND B.ID_TEMPLATE_DOK_PEL = A.ID_TEMPLATE_DOK_PEL
        AND C.ID_JNS_PAJAK = B.ID_JENIS_PAJAK
        AND C.URUT = B.URUT_PELAYANAN
        AND D.M_PERMOHONAN_ID = B.M_PERMOHONAN_ID
        AND E.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
        AND B.M_PERMOHONAN_ID = $m_permohonan_id
        AND C.ID_JNS_PAJAK = $dataMPelayanan->id_jenis_pajak
        AND C.URUT = $urut_pelayanan
        AND E.URUT_DETAIL_PELAYANAN =$dataMPelayanan->urut_sub_detail
        ORDER BY  A.URUT_DOKUMEN"
    	);
        */
        $dataPendukung = DB::select("
        SELECT
                A.ID_TEMPLATE_DOK_PEL DOKUMENID,
                A.LAMPIRAN_DOKUMEN|| ' ' || A.NM_SUB_DETAIL LAMPIRAN_DOKUMEN,
                A.URUT_PELAYANAN PERSYARATANID,
                A.URUT_DOKUMEN,
                A.KET_OPTIONAL MANDATORY,
                '' LINK_DOKUMEN,
                '' KETERANGAN_DOKUMEN,
                $dataMPelayanan->id_jenis_pajak  ID_JENIS_PELAYANAN,
                B.PATH_FILE,
                B.NAMA_FILE LAMPIRAN_DOKUMEN,
                B.FILETYPE
        FROM    REF_TEMPLATE_DOKUMEN_PEL_NEW A
                LEFT JOIN
                (SELECT * FROM TBL_D_PERMOHONAN_PELAYANAN WHERE M_PERMOHONAN_ID = $m_permohonan_id) B
                ON A.ID_TEMPLATE_DOK_PEL = B.ID_TEMPLATE_DOK_PEL
        WHERE   A.ID_JNS_PAJAK = $dataMPelayanan->id_jenis_pajak
        AND     A.URUT_DETAIL_PELAYANAN = $dataMPelayanan->urut_sub_detail
        AND     A.URUT_PELAYANAN = $urut_pelayanan
        ORDER BY
                A.URUT_DOKUMEN"
    	);

        // return json_encode($dataPendukung);
        return view('wp.pelayanan.edit_pelayanan', compact('dataMPelayanan','kd_dati2','kd_kecamatan','kd_kelurahan','namakantor','user','jeniskantor','jenisPajak','jenis_pelayanan','dataPendukung','alamatop', 'jenis_sub_pelayanan','nama_sub_pelayanan','jenis_dokumen'));
    }

    public function edit_pelayanan_pbb($encryptedId)
    {
        $m_permohonan_id = safelyDecryptId($encryptedId);
        $user = Auth::User();
        // dd($m_permohonan_id);
        $dataMPelayanan  = MPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)->first();
        // dd($dataMPelayanan);
        abort_if($dataMPelayanan->m_user_id != auth()->id(), 403);
        //$dataDPelayanan  = DPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)->first();
        if($dataMPelayanan->id_jenis_pelayanan == "6006") {
            $urut_pelayanan = 6;
        } else {
            $urut_pelayanan = intval(str_replace($dataMPelayanan->id_jenis_pajak,'',$dataMPelayanan->id_jenis_pelayanan));
        }
        //print_r($urut_pelayanan);

        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();
        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->get();
        $jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $dataMPelayanan->id_jenis_pajak)->orderBy('urut', 'asc')->get();
        $jenis_sub_pelayanan = DB::select("SELECT A.NM_PELAYANAN_DETAIL, A.ID_JNS_PELAYANAN_DET FROM REF_JENIS_PELAYANAN_DETAIL_NEW A, TBL_M_PERMOHONAN_PELAYANAN B
								WHERE  A.ID_JNS_PELAYANAN = B.ID_JENIS_PELAYANAN  AND A.URUT_DETAIL_PELAYANAN = B.URUT_SUB_DETAIL AND B.M_PERMOHONAN_ID ='$dataMPelayanan->m_permohonan_id' ")[0];
        $nama_sub_pelayanan = $jenis_sub_pelayanan->nm_pelayanan_detail;
        $kode_sub_pelayanan = $jenis_sub_pelayanan->id_jns_pelayanan_det;

        $namakantor=DB::select("SELECT UNITKERJA from TBL_REF_KANTOR WHERE ID ='$dataMPelayanan->unit_kewenangan' ")[0];

        $alamatop = $dataMPelayanan->alamat_objek;
        $kd_dati2 = substr($dataMPelayanan->kode_wilayah, 2, 2);
        $kd_kecamatan = substr($dataMPelayanan->kode_wilayah, 4, 3);
        $kd_kelurahan = substr($dataMPelayanan->kode_wilayah, 7, 3);
        // $kd_dati2 = $dataMPelayanan->kd_dati2_op;
        // $kd_kecamatan = $dataMPelayanan->kd_kec_op;
        // $kd_kelurahan = $dataMPelayanan->kd_kel_op;

        $jenis_dokumen = $dataMPelayanan->jenis_dokumen;
        /*
        $dataPendukung = DB::select("
        SELECT
        A.ID_TEMPLATE_DOK_PEL DOKUMENID,
        A.LAMPIRAN_DOKUMEN|| ' ' || A.nm_sub_detail DOKUMEN ,
        A.URUT_PELAYANAN PERSYARATANID,
        A.URUT_DOKUMEN,
        A.KET_OPTIONAL MANDATORY,
        '' LINK_DOKUMEN,
        '' KETERANGAN_DOKUMEN,
        $dataMPelayanan->id_jenis_pajak  ID_JENIS_PELAYANAN,
        B.PATH_FILE,
        B.NAMA_FILE LAMPIRAN_DOKUMEN,
        B.FILETYPE
        FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A, REF_JENIS_PELAYANAN_NEW C
        ,TBL_D_PERMOHONAN_PELAYANAN B, TBL_M_PERMOHONAN_PELAYANAN D
        , REF_JENIS_PELAYANAN_DETAIL_NEW E
        WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
        AND C.URUT = A.URUT_PELAYANAN
        AND B.ID_TEMPLATE_DOK_PEL = A.ID_TEMPLATE_DOK_PEL
        AND C.ID_JNS_PAJAK = B.ID_JENIS_PAJAK
        AND C.URUT = B.URUT_PELAYANAN
        AND D.M_PERMOHONAN_ID = B.M_PERMOHONAN_ID
        AND E.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
        AND B.M_PERMOHONAN_ID = $m_permohonan_id
        AND C.ID_JNS_PAJAK = $dataMPelayanan->id_jenis_pajak
        AND C.URUT = $urut_pelayanan
        AND E.URUT_DETAIL_PELAYANAN =$dataMPelayanan->urut_sub_detail
        ORDER BY  A.URUT_DOKUMEN"
    	);
        */
        $dataPendukung = DB::select("
        SELECT
                A.ID_TEMPLATE_DOK_PEL DOKUMENID,
                A.LAMPIRAN_DOKUMEN|| ' ' || A.NM_SUB_DETAIL DOKUMEN,
                A.URUT_PELAYANAN PERSYARATANID,
                A.URUT_DOKUMEN,
                A.KET_OPTIONAL MANDATORY,
                '' LINK_DOKUMEN,
                '' KETERANGAN_DOKUMEN,
                $dataMPelayanan->id_jenis_pajak  ID_JENIS_PELAYANAN,
                B.PATH_FILE,
                B.NAMA_FILE LAMPIRAN_DOKUMEN,
                B.FILETYPE
        FROM    REF_TEMPLATE_DOKUMEN_PEL_NEW A
                LEFT JOIN TBL_D_PERMOHONAN_PELAYANAN B
                ON A.ID_TEMPLATE_DOK_PEL = B.ID_TEMPLATE_DOK_PEL
                AND A.URUT_DOKUMEN = B.URUT_DOKUMEN
                AND A.ID_JNS_PAJAK = B.ID_JENIS_PAJAK
                AND B.M_PERMOHONAN_ID = $m_permohonan_id
        WHERE   A.ID_JNS_PAJAK = $dataMPelayanan->id_jenis_pajak
        AND     A.URUT_PELAYANAN = $urut_pelayanan
        AND     A.URUT_DETAIL_PELAYANAN = $dataMPelayanan->urut_sub_detail
        ORDER BY
                A.URUT_DOKUMEN"
    	);
        return view('wp.pbb.edit_pelayanan', compact('dataMPelayanan','kd_dati2','kd_kecamatan','kd_kelurahan','namakantor','user','jeniskantor','jenisPajak','jenis_pelayanan','dataPendukung','alamatop', 'jenis_sub_pelayanan','nama_sub_pelayanan','jenis_dokumen','kode_sub_pelayanan'));
    }

    public function details_pelayanan($encryptedId)
    {
        $m_permohonan_id = safelyDecryptId($encryptedId);
        $user = Auth::User();


        $dataMPelayanan  = MPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)->first();
        abort_if($dataMPelayanan->m_user_id != auth()->id(), 403);
        $jenis_dokumen = $dataMPelayanan->jenis_dokumen;
        //$dataDPelayanan  = DPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)->first();
        if ($dataMPelayanan->id_jenis_pelayanan == "6006") {
            $urut_pelayanan = '6';
        } else {
            $urut_pelayanan = intval(str_replace($dataMPelayanan->id_jenis_pajak,'',$dataMPelayanan->id_jenis_pelayanan));
        }

        $checkNikNpwp = strlen($dataMPelayanan->nik_npwp_pemohon);
        if($checkNikNpwp=16){
            $showNik = true;
        } else{
            $showNik = false;
        }

        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();
        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->get();
        $jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $dataMPelayanan->id_jenis_pajak)->orderBy('urut', 'asc')->get();
        $jenis_sub_pelayanan = DB::select("SELECT A.NM_PELAYANAN_DETAIL FROM REF_JENIS_PELAYANAN_DETAIL_NEW A, TBL_M_PERMOHONAN_PELAYANAN B
								WHERE  A.ID_JNS_PELAYANAN = B.ID_JENIS_PELAYANAN  AND A.URUT_DETAIL_PELAYANAN = B.URUT_SUB_DETAIL AND B.M_PERMOHONAN_ID ='$dataMPelayanan->m_permohonan_id' ")[0];
        $nama_sub_pelayanan = $jenis_sub_pelayanan->nm_pelayanan_detail;




        $namakantor=DB::select("SELECT UNITKERJA from TBL_REF_KANTOR WHERE ID ='$dataMPelayanan->unit_kewenangan' ")[0];




        $alamatop = $dataMPelayanan->alamat_objek;

        $kd_dati2 = substr($dataMPelayanan->kode_wilayah, 2, 2);
        $kd_kecamatan = substr($dataMPelayanan->kode_wilayah, 4, 3);
        $kd_kelurahan = substr($dataMPelayanan->kode_wilayah, 7, 3);


        $data_rtop = $dataMPelayanan->rt_op;
        $data_rwop = $dataMPelayanan->rw_op;
        $presentase_pengajuan = $dataMPelayanan->presentase_pengajuan;

        /*
        $dataPendukung = DB::select("
        SELECT
        A.ID_TEMPLATE_DOK_PEL DOKUMENID,
        A.LAMPIRAN_DOKUMEN DOKUMEN,
        A.URUT_PELAYANAN PERSYARATANID,
        A.URUT_DOKUMEN,
        A.KET_OPTIONAL MANDATORY,
        '' LINK_DOKUMEN,
        '' KETERANGAN_DOKUMEN,
        $dataMPelayanan->id_jenis_pajak  ID_JENIS_PELAYANAN,
        B.PATH_FILE,
        B.NAMA_FILE LAMPIRAN_DOKUMEN,
        B.FILETYPE
        FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A, REF_JENIS_PELAYANAN_NEW C
        ,TBL_D_PERMOHONAN_PELAYANAN B, TBL_M_PERMOHONAN_PELAYANAN D
        , REF_JENIS_PELAYANAN_DETAIL_NEW E
        WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
        AND C.URUT = A.URUT_PELAYANAN
        AND B.ID_TEMPLATE_DOK_PEL = A.ID_TEMPLATE_DOK_PEL
        AND C.ID_JNS_PAJAK = B.ID_JENIS_PAJAK
        AND D.M_PERMOHONAN_ID = B.M_PERMOHONAN_ID
        AND E.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
        AND B.M_PERMOHONAN_ID = $m_permohonan_id
        AND C.ID_JNS_PAJAK = $dataMPelayanan->id_jenis_pajak
        AND C.URUT = $urut_pelayanan
        AND E.URUT_DETAIL_PELAYANAN =$dataMPelayanan->urut_sub_detail
        ORDER BY  A.URUT_DOKUMEN"
    	);
        */

        // Pengambilan data pendukung dengan hanya mengambil dari 2 tabel ----
        // Note : Hanya untuk tampilkan data ppendukung saja
        $dataPendukung = DB::select("
        SELECT
                A.ID_TEMPLATE_DOK_PEL DOKUMENID,
                A.LAMPIRAN_DOKUMEN DOKUMEN,
                A.URUT_PELAYANAN PERSYARATANID,
                A.URUT_DOKUMEN,
                A.KET_OPTIONAL MANDATORY,
                '' LINK_DOKUMEN,
                '' KETERANGAN_DOKUMEN,
                $dataMPelayanan->id_jenis_pajak  ID_JENIS_PELAYANAN,
                B.PATH_FILE,
                B.NAMA_FILE LAMPIRAN_DOKUMEN,
                B.FILETYPE
        FROM    REF_TEMPLATE_DOKUMEN_PEL_NEW A
                JOIN TBL_D_PERMOHONAN_PELAYANAN B
                ON A.ID_TEMPLATE_DOK_PEL = B.ID_TEMPLATE_DOK_PEL
                AND A.URUT_DOKUMEN = B.URUT_DOKUMEN
                AND A.ID_JNS_PAJAK = B.ID_JENIS_PAJAK
        WHERE   A.ID_JNS_PAJAK = $dataMPelayanan->id_jenis_pajak
        AND     B.M_PERMOHONAN_ID = $m_permohonan_id
        ORDER BY
                A.URUT_DOKUMEN"
    	);

        // dd($dataMPelayanan->id_jenis_pelayanan);
        $satuan_disposisi = null;

        if($dataMPelayanan->status_permohonan == 7) {
            $disposisi = DB::select("SELECT * FROM TBL_M_PERMOHONAN_PELAYANAN
            INNER JOIN TBL_M_PERMOHONAN_DISPOSISI ON
            TBL_M_PERMOHONAN_DISPOSISI.NO_PELAYANAN = TBL_M_PERMOHONAN_PELAYANAN.NO_PELAYANAN
            INNER JOIN TBL_SATUAN_DISPOSISI ON
            TBL_SATUAN_DISPOSISI.ID = TBL_M_PERMOHONAN_DISPOSISI.SATUAN_ID
            WHERE M_PERMOHONAN_ID = $m_permohonan_id");
            $satuan_disposisi = empty($disposisi)  ? null : $disposisi[0]->satuan;
        }

        return view('wp.pelayanan.details_pelayanan', compact('showNik', 'dataMPelayanan','kd_dati2','kd_kecamatan','kd_kelurahan','namakantor','user', 'jeniskantor','jenisPajak','jenis_pelayanan','dataPendukung','alamatop','data_rtop','data_rwop','jenis_sub_pelayanan','nama_sub_pelayanan','jenis_dokumen', 'satuan_disposisi', 'presentase_pengajuan'));


    }

    public function details_pelayanan_pbb($encryptedId)
    {
        $m_permohonan_id = safelyDecryptId($encryptedId);
        $user = Auth::User();


        $dataMPelayanan  = MPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)->first();
        abort_if($dataMPelayanan->m_user_id != auth()->id(), 403);
        $jenis_dokumen = $dataMPelayanan->jenis_dokumen;
        //$dataDPelayanan  = DPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)->first();
        if ($dataMPelayanan->id_jenis_pelayanan == "6006") {
            $urut_pelayanan = '6';
        } else {
            $urut_pelayanan = intval(str_replace($dataMPelayanan->id_jenis_pajak,'',$dataMPelayanan->id_jenis_pelayanan));
        }

        $checkNikNpwp = strlen($dataMPelayanan->nik_npwp_pemohon);
        if($checkNikNpwp=16){
            $showNik = true;
        } else{
            $showNik = false;
        }

        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();
        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->get();
        $jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $dataMPelayanan->id_jenis_pajak)->orderBy('urut', 'asc')->get();
        $jenis_sub_pelayanan = DB::select("SELECT A.NM_PELAYANAN_DETAIL FROM REF_JENIS_PELAYANAN_DETAIL_NEW A, TBL_M_PERMOHONAN_PELAYANAN B
								WHERE  A.ID_JNS_PELAYANAN = B.ID_JENIS_PELAYANAN  AND A.URUT_DETAIL_PELAYANAN = B.URUT_SUB_DETAIL AND B.M_PERMOHONAN_ID ='$dataMPelayanan->m_permohonan_id' ")[0];
        $nama_sub_pelayanan = $jenis_sub_pelayanan->nm_pelayanan_detail;




        $namakantor=DB::select("SELECT UNITKERJA from TBL_REF_KANTOR WHERE ID ='$dataMPelayanan->unit_kewenangan' ")[0];




        $alamatop = $dataMPelayanan->alamat_objek;

        $kd_dati2 = substr($dataMPelayanan->kode_wilayah, 2, 2);
        $kd_kecamatan = substr($dataMPelayanan->kode_wilayah, 4, 3);
        $kd_kelurahan = substr($dataMPelayanan->kode_wilayah, 7, 3);


        $data_rtop = $dataMPelayanan->rt_op;
        $data_rwop = $dataMPelayanan->rw_op;
        $presentase_pengajuan = $dataMPelayanan->presentase_pengajuan;
        $status_hidup = $dataMPelayanan->status_wp;
        if($status_hidup == 1){
            $status_wp = "Hidup";
        } else {
            $status_wp = "Wafat";
        }
        $objek_ke = $dataMPelayanan->objek_ke;
        if($objek_ke == 1){
            $objek = "Pertama";
        } elseif($objek_ke == 2) {
            $objek = "Kedua";
        } elseif($objek_ke == 3) {
            $objek = "Ketiga";
        }
        $no_sk_wp = $dataMPelayanan->no_sk_wp;
        $nama_sk_wp = $dataMPelayanan->nama_sk_wp;

        /*
        $dataPendukung = DB::select("
        SELECT
        A.ID_TEMPLATE_DOK_PEL DOKUMENID,
        A.LAMPIRAN_DOKUMEN DOKUMEN,
        A.URUT_PELAYANAN PERSYARATANID,
        A.URUT_DOKUMEN,
        A.KET_OPTIONAL MANDATORY,
        '' LINK_DOKUMEN,
        '' KETERANGAN_DOKUMEN,
        $dataMPelayanan->id_jenis_pajak  ID_JENIS_PELAYANAN,
        B.PATH_FILE,
        B.NAMA_FILE LAMPIRAN_DOKUMEN,
        B.FILETYPE
        FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A, REF_JENIS_PELAYANAN_NEW C
        ,TBL_D_PERMOHONAN_PELAYANAN B, TBL_M_PERMOHONAN_PELAYANAN D
        , REF_JENIS_PELAYANAN_DETAIL_NEW E
        WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
        AND C.URUT = A.URUT_PELAYANAN
        AND B.ID_TEMPLATE_DOK_PEL = A.ID_TEMPLATE_DOK_PEL
        AND C.ID_JNS_PAJAK = B.ID_JENIS_PAJAK
        AND D.M_PERMOHONAN_ID = B.M_PERMOHONAN_ID
        AND E.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
        AND B.M_PERMOHONAN_ID = $m_permohonan_id
        AND C.ID_JNS_PAJAK = $dataMPelayanan->id_jenis_pajak
        AND C.URUT = $urut_pelayanan
        AND E.URUT_DETAIL_PELAYANAN =$dataMPelayanan->urut_sub_detail
        ORDER BY  A.URUT_DOKUMEN"
    	);
        */

        // Pengambilan data pendukung dengan hanya mengambil dari 2 tabel ----
        // Note : Hanya untuk tampilkan data ppendukung saja
        $dataPendukung = DB::select("
        SELECT
                A.ID_TEMPLATE_DOK_PEL DOKUMENID,
                A.LAMPIRAN_DOKUMEN|| ' ' || A.NM_SUB_DETAIL DOKUMEN,
                A.URUT_PELAYANAN PERSYARATANID,
                A.URUT_DOKUMEN,
                A.KET_OPTIONAL MANDATORY,
                '' LINK_DOKUMEN,
                '' KETERANGAN_DOKUMEN,
                $dataMPelayanan->id_jenis_pajak  ID_JENIS_PELAYANAN,
                B.PATH_FILE,
                B.NAMA_FILE LAMPIRAN_DOKUMEN,
                B.FILETYPE
        FROM    REF_TEMPLATE_DOKUMEN_PEL_NEW A
                JOIN TBL_D_PERMOHONAN_PELAYANAN B
                ON A.ID_TEMPLATE_DOK_PEL = B.ID_TEMPLATE_DOK_PEL
                AND A.URUT_DOKUMEN = B.URUT_DOKUMEN
                AND A.ID_JNS_PAJAK = B.ID_JENIS_PAJAK
        WHERE   A.ID_JNS_PAJAK = $dataMPelayanan->id_jenis_pajak
        AND     B.M_PERMOHONAN_ID = $m_permohonan_id
        ORDER BY
                A.URUT_DOKUMEN"
    	);

        // dd($dataMPelayanan->id_jenis_pelayanan);
        $satuan_disposisi = null;

        if($dataMPelayanan->status_permohonan == 7) {
            $disposisi = DB::select("SELECT * FROM TBL_M_PERMOHONAN_PELAYANAN
            INNER JOIN TBL_M_PERMOHONAN_DISPOSISI ON
            TBL_M_PERMOHONAN_DISPOSISI.NO_PELAYANAN = TBL_M_PERMOHONAN_PELAYANAN.NO_PELAYANAN
            INNER JOIN TBL_SATUAN_DISPOSISI ON
            TBL_SATUAN_DISPOSISI.ID = TBL_M_PERMOHONAN_DISPOSISI.SATUAN_ID
            WHERE M_PERMOHONAN_ID = $m_permohonan_id");
            $satuan_disposisi = empty($disposisi)  ? null : $disposisi[0]->satuan;
        }
        //link download esppt
        $cek_srt_permohonan = $dataMPelayanan->nama_file_srt;
        if($cek_srt_permohonan == null){
            $cek_srt = 'kosong';
        }else{
            $cek_srt = 'isi';
        }
        $cek_srt_pernyatan = $dataMPelayanan->nama_file_pernyataan;
        if($cek_srt_pernyatan == null){
            $cek_pyt = 'kosong';
        }else{
            $cek_pyt = 'isi';
        }
        $encrypted_nop_thn_pajak = encrypt(['nop' => ''.$dataMPelayanan->nopd_pemohon.'', 'thn_pajak' => ''.$dataMPelayanan->tahun_pajak.'']);
        $link = url("/esppt/download_esppt/pbb/") . "/" . $encrypted_nop_thn_pajak;
        return view('wp.pbb.details_pelayanan', compact('showNik', 'dataMPelayanan','kd_dati2','kd_kecamatan','kd_kelurahan','namakantor','user', 'jeniskantor','jenisPajak','jenis_pelayanan','dataPendukung','alamatop','data_rtop','data_rwop','jenis_sub_pelayanan','nama_sub_pelayanan','jenis_dokumen', 'satuan_disposisi', 'presentase_pengajuan', 'status_wp', 'no_sk_wp', 'nama_sk_wp','link','cek_srt','cek_pyt','objek_ke'));


    }

    public function update_pelayanan(Request $request, $m_permohonan_id)
    {

        $user = Auth::User();
        $userid = $user->userid;
        $data_Detail  = MPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)->first();

        $check_pelayanan_active = RefJenisPelayananDetailCT::where([
            ['id_jns_pelayanan', '=', $data_Detail->id_jenis_pelayanan],
            ['urut_detail_pelayanan', '=', $data_Detail->urut_sub_detail]
        ])->first();

        if ($check_pelayanan_active->status_aktif == 'N') {
            session()->flash('error', 'Jenis pelayanan yang anda mohonkan sudah tidak berlaku');
            return redirect('wp/pelayanan');
        }
        // add check pergub 60 before insert
        $request->request->add(['tahun' => $data_Detail->tahun_pajak]);
        $request->request->add(['idsubpelayanan' => $data_Detail->id_jenis_pelayanan.sprintf("%'.02d", $data_Detail->urut_sub_detail)]);
        $request->request->add(['idpelayanan' => $data_Detail->id_jenis_pelayanan]);

        if (in_array($data_Detail->id_jenis_pelayanan.sprintf("%'.02d", $data_Detail->urut_sub_detail), array('1401002', '1401001'))) {
            $validate_pergub = $this->check_pergub60($request, $data_Detail->nopd_pemohon, 'update');

            if (!$validate_pergub->getData()->valid) {
                session()->flash('error', $validate_pergub->getData()->message);
                return redirect('wp/pelayanan');
            }
        }

        abort_if($data_Detail->m_user_id != auth()->id(), 403);
        $nopel = $data_Detail->no_pelayanan;
        $status = $data_Detail->status_permohonan;
        $urut_sub_detail = $data_Detail->urut_sub_detail;
        if($data_Detail->id_jenis_pelayanan == "6006") {
            $urut_pelayanan = 6;
        } else {
            $urut_pelayanan = intval(str_replace($data_Detail->id_jenis_pajak,'',$data_Detail->id_jenis_pelayanan));
        }
        $jenis_pajak_id = $data_Detail->id_jenis_pajak;
        $nik_npwp_kehakiman = $data_Detail->nik_npwp_m_user;



        // $dataPendukung = DB::select("
        // SELECT
        // A.ID_TEMPLATE_DOK_PEL DOKUMENID,
        // A.LAMPIRAN_DOKUMEN DOKUMEN,
        // A.URUT_PELAYANAN PERSYARATANID,
        // A.URUT_DOKUMEN,
        // A.KET_OPTIONAL MANDATORY,
        // '' LINK_DOKUMEN,
        // '' KETERANGAN_DOKUMEN,
        // $data_Detail->id_jenis_pajak  ID_JENIS_PELAYANAN,
        // B.PATH_FILE,
        // B.NAMA_FILE LAMPIRAN_DOKUMEN,
        // B.FILETYPE,
        // E.URUT_DETAIL_PELAYANAN,
        // B.D_PERMOHONAN_ID,
        // B.M_PERMOHONAN_ID
        // FROM
        // REF_TEMPLATE_DOKUMEN_PEL_NEW A,
        // REF_JENIS_PELAYANAN_NEW C,
        // (SELECT * FROM TBL_D_PERMOHONAN_PELAYANAN WHERE M_PERMOHONAN_ID = $m_permohonan_id) B,
        // REF_JENIS_PELAYANAN_DETAIL_NEW E
        // WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
        // AND C.URUT = A.URUT_PELAYANAN
        // AND A.ID_TEMPLATE_DOK_PEL (+) = B.ID_TEMPLATE_DOK_PEL
        // AND C.ID_JNS_PAJAK = B.ID_JENIS_PAJAK
        // AND E.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
        // AND C.ID_JNS_PAJAK = $data_Detail->id_jenis_pajak
        //  AND E.URUT_DETAIL_PELAYANAN =$data_Detail->urut_sub_detail
        //  AND C.URUT = $urut_pelayanan
        // ORDER BY  A.URUT_DOKUMEN"
    	// );
        $dataPendukung = DB::select("
        SELECT
                A.ID_TEMPLATE_DOK_PEL DOKUMENID,
                A.LAMPIRAN_DOKUMEN DOKUMEN,
                A.URUT_PELAYANAN PERSYARATANID,
                A.URUT_DOKUMEN,
                A.KET_OPTIONAL MANDATORY,
                '' LINK_DOKUMEN,
                '' KETERANGAN_DOKUMEN,
                $data_Detail->id_jenis_pajak  ID_JENIS_PELAYANAN,
                B.PATH_FILE,
                B.NAMA_FILE LAMPIRAN_DOKUMEN,
                B.FILETYPE,
                B.D_PERMOHONAN_ID,
                B.M_PERMOHONAN_ID,
                A.URUT_DETAIL_PELAYANAN
        FROM    REF_TEMPLATE_DOKUMEN_PEL_NEW A
                LEFT JOIN
                (SELECT * FROM TBL_D_PERMOHONAN_PELAYANAN WHERE M_PERMOHONAN_ID = $m_permohonan_id) B
                ON A.ID_TEMPLATE_DOK_PEL = B.ID_TEMPLATE_DOK_PEL
        WHERE   A.ID_JNS_PAJAK = $data_Detail->id_jenis_pajak
        AND     A.URUT_DETAIL_PELAYANAN = $data_Detail->urut_sub_detail
        AND     A.URUT_PELAYANAN = $urut_pelayanan
        ORDER BY
                A.URUT_DOKUMEN"
    	);

        //$Data Identitas Wajib Pajak

        $data_Detail->jenis_pemohon = $request->kriteria_wp;
        $searchVal = array(".", "-");
        //print_r(str_replace($searchVal,'',$request->npwppemohon));die();
        if ($request->kriteria_wp==0){
            $nik =str_replace($searchVal, '', $request->nikpemohon);
            $data_Detail->nik_npwp_pemohon = $nik;
        }else{
            $npwp = str_replace($searchVal, '', $request->npwppemohon);
            $data_Detail->nik_npwp_pemohon = $npwp;
        }
        if($status == 4){
            $data_Detail->status_permohonan = 3;
        }
        $data_Detail->nama_pemohon = $request->nama;
        $data_Detail->alamat_pemohon = $request->alamat;
        $data_Detail->rt_pemohon = $request->rt;
        $data_Detail->rw_pemohon = $request->rw;
        $data_Detail->prop_pemohon = $request->propinsi_wp;
        $data_Detail->dati2_pemohon = $request->kabkot_wp;
        $data_Detail->kec_pemohon = $request->kecamatan_wp;
        $data_Detail->kel_pemohon = $request->kelurahan_wp;

        //Data Objek Pajak


        $data_Detail->npwpd_pemohon = $request->npwpd;
        $data_Detail->nopd_pemohon = $request->nopd;
        $data_Detail->tahun_pajak = $request->tahun_pajak;
        $data_Detail->nama_op = $request->nama_objek;
        $data_Detail->no_ketetapan_pemohon = $request->no_ketetapan;
        //$data_Detail->alamat_objek = $request->alamat_objek;
        $data_Detail->alamat_objek = strtoupper($request->alamat_objek);
        $data_Detail->rt_op = strtoupper($request->rt_objek);
        $data_Detail->rw_op = strtoupper($request->rw_objek);

        $data_Detail->kode_wilayah = $request->provinsi.$request->kabkot.$request->kecamatan.$request->kelurahan;
        $data_Detail->kd_prop_op = $request->provinsi;
        $data_Detail->kd_dati2_op = $request->kabkot;
        $data_Detail->kd_kec_op = $request->kecamatan;
        $data_Detail->kd_kel_op = $request->kelurahan;
        $data_Detail->kel_objek = kelurahan($request->kabkot, $request->kecamatan, $request->kelurahan);
        $data_Detail->kec_objek = kecamatan($request->kabkot, $request->kecamatan);
        $data_Detail->dati2_objek = kota($request->kabkot);
        $unit_kewenangan = DB::select("SELECT ID,UNITKERJA FROM TBL_REF_KANTOR
        WHERE
         KD_DATI2 ='$request->kabkot'
        AND KD_KECAMATAN = '$request->kecamatan' ")[0];
        //print_r($unit_kewenangan);die();

        $data_Detail->unit_kewenangan = $unit_kewenangan->id;
        //$data_Detail->prov_pelapor = 'DKI JAKARTA';
        $data_Detail->save();

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);

        foreach ($dataPendukung as $pendukung) {
            if(!empty($request->file('imagedokumenpendukung'.$pendukung->dokumenid)))
            {
                //$dokumen = $request->file('imagedokumenpendukung'.$pendukung->urut_dokumen);
                // $subpath = "wp/$userid/$jenis_pajak_id";
                $subpath = "/Data-Wajib-Pajak" ."/$nik_npwp_kehakiman"."depepe"."/$jenis_pajak_id";
                $dokumen = $request->file('imagedokumenpendukung'.$pendukung->dokumenid);
                //print_r()
                $folder = $user->nik_npwp_nokehakiman.'depepe';
                $pajakonlinefiles = config('bprd.pajakonlinefiles');
                $destination = $pajakonlinefiles.'/pelayanan_general/'.$folder.'/'.$nopel;

                //$filename = 'pel'.str_replace('/', '_', $pendukung->dokumen).$pendukung->d_permohonan_id.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                $filename = 'pel'.$pendukung->dokumenid.$pendukung->urut_detail_pelayanan.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();

                if (!config('bprd.hcp_upload')) {
                    $dokumen->move($destination, $filename);
                } else {
                    // HCP upload
                    $hcp->uploadHCPFileNew($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id);
                    $filename = 'HCP://' . $filename;
                }
                // $dokumen->move($destination, $filename);

                $dPendukung = DPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)
                ->where('d_permohonan_id', $pendukung->d_permohonan_id)
                ->orderBy('d_permohonan_id', 'desc')
                ->first();

                // dd($dPendukung);
                // die();

                if(empty($dPendukung)){
                    $dPendukung = new DPermohonanPelayanan;
                }

                $dPendukung->m_permohonan_id = $pendukung->m_permohonan_id;
                $dPendukung->d_permohonan_id = $pendukung->d_permohonan_id;
                $dPendukung->urut_dokumen = $pendukung->urut_dokumen;
                $dPendukung->nama_file = $filename;
                $dPendukung->path_file = $subpath;
                $dPendukung->urut_sub_detail = $pendukung->urut_detail_pelayanan;
                $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                $dPendukung->save();

            }

       }
        session()->flash('success', 'Berhasil mengubah Data!');
        return redirect('wp/pelayanan');

    }

    public function update_pelayanan_pbb(Request $request, $m_permohonan_id)
    {
        if($request->statusnik == '0' || $request->statusnik == '' || $request->statusnik == NULL){
            session()->flash('error', 'Update Gagal');
            return redirect('wp/pbb/index');
        }

        $user = Auth::User();
        $userid = $user->userid;
        $data_Detail  = MPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)->first();


        $check_pelayanan_active = RefJenisPelayananDetailCT::where([
            ['id_jns_pelayanan', '=', $data_Detail->id_jenis_pelayanan],
            ['urut_detail_pelayanan', '=', $data_Detail->urut_sub_detail]
        ])->first();

        if ($check_pelayanan_active->status_aktif == 'N') {
            session()->flash('error', 'Jenis pelayanan yang anda mohonkan sudah tidak berlaku');
            return redirect('wp/pbb/index');
        }
        // add check pergub 60 before insert
        $request->request->add(['tahun' => $data_Detail->tahun_pajak]);
        $request->request->add(['idsubpelayanan' => $data_Detail->id_jenis_pelayanan.sprintf("%'.02d", $data_Detail->urut_sub_detail)]);
        $request->request->add(['idpelayanan' => $data_Detail->id_jenis_pelayanan]);

        if (in_array($data_Detail->id_jenis_pelayanan.sprintf("%'.02d", $data_Detail->urut_sub_detail), array('1401002', '1401001'))) {
            $validate_pergub = $this->check_pergub60($request, $data_Detail->nopd_pemohon, 'update');

            if (!$validate_pergub->getData()->valid) {
                session()->flash('error', $validate_pergub->getData()->message);
                return redirect('wp/pbb/index');
            }
        }

        abort_if($data_Detail->m_user_id != auth()->id(), 403);
        $nopel = $data_Detail->no_pelayanan;
        $status = $data_Detail->status_permohonan;
        $urut_sub_detail = $data_Detail->urut_sub_detail;
        if($data_Detail->id_jenis_pelayanan == "6006") {
            $urut_pelayanan = 6;
        } else {
            $urut_pelayanan = intval(str_replace($data_Detail->id_jenis_pajak,'',$data_Detail->id_jenis_pelayanan));
        }
        $jenis_pajak_id = $data_Detail->id_jenis_pajak;
        $nik_npwp_kehakiman = $data_Detail->nik_npwp_m_user;



        /*
        $dataPendukung = DB::select("
        SELECT
        A.ID_TEMPLATE_DOK_PEL DOKUMENID,
        A.LAMPIRAN_DOKUMEN DOKUMEN,
        A.URUT_PELAYANAN PERSYARATANID,
        A.URUT_DOKUMEN,
        A.KET_OPTIONAL MANDATORY,
        '' LINK_DOKUMEN,
        '' KETERANGAN_DOKUMEN,
        $data_Detail->id_jenis_pajak  ID_JENIS_PELAYANAN,
        B.PATH_FILE,
        B.NAMA_FILE LAMPIRAN_DOKUMEN,
        B.FILETYPE,E.URUT_DETAIL_PELAYANAN, B.D_PERMOHONAN_ID, B.M_PERMOHONAN_ID
                FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A, REF_JENIS_PELAYANAN_NEW C
        ,TBL_D_PERMOHONAN_PELAYANAN B, TBL_M_PERMOHONAN_PELAYANAN D
        , REF_JENIS_PELAYANAN_DETAIL_NEW E
        WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
        AND C.URUT = A.URUT_PELAYANAN
        AND B.ID_TEMPLATE_DOK_PEL = A.ID_TEMPLATE_DOK_PEL
        AND C.ID_JNS_PAJAK = B.ID_JENIS_PAJAK
        AND D.M_PERMOHONAN_ID = B.M_PERMOHONAN_ID
        AND E.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
        AND B.M_PERMOHONAN_ID = $m_permohonan_id
        AND C.ID_JNS_PAJAK = $data_Detail->id_jenis_pajak
         AND E.URUT_DETAIL_PELAYANAN =$data_Detail->urut_sub_detail
         AND C.URUT = $urut_pelayanan
        ORDER BY  A.URUT_DOKUMEN"
    	);
        */

        $dataPendukung = DB::select("
        SELECT
                A.ID_TEMPLATE_DOK_PEL DOKUMENID,
                A.LAMPIRAN_DOKUMEN|| ' ' || A.NM_SUB_DETAIL DOKUMEN,
                A.URUT_PELAYANAN PERSYARATANID,
                A.URUT_DOKUMEN,
                A.KET_OPTIONAL MANDATORY,
                '' LINK_DOKUMEN,
                '' KETERANGAN_DOKUMEN,
                $data_Detail->id_jenis_pajak  ID_JENIS_PELAYANAN,
                B.PATH_FILE,
                B.NAMA_FILE LAMPIRAN_DOKUMEN,
                B.FILETYPE,
                A.URUT_DETAIL_PELAYANAN,
                B.D_PERMOHONAN_ID,
                B.M_PERMOHONAN_ID
        FROM    REF_TEMPLATE_DOKUMEN_PEL_NEW A
                LEFT JOIN TBL_D_PERMOHONAN_PELAYANAN B
                ON A.ID_TEMPLATE_DOK_PEL = B.ID_TEMPLATE_DOK_PEL
                AND A.URUT_DOKUMEN = B.URUT_DOKUMEN
                AND A.ID_JNS_PAJAK = B.ID_JENIS_PAJAK
                AND B.M_PERMOHONAN_ID = $m_permohonan_id
        WHERE   A.ID_JNS_PAJAK = $data_Detail->id_jenis_pajak
        AND     A.URUT_PELAYANAN = $urut_pelayanan
        AND     A.URUT_DETAIL_PELAYANAN = $data_Detail->urut_sub_detail
        ORDER BY
                A.URUT_DOKUMEN"
    	);



        //$Data Identitas Wajib Pajak

        $data_Detail->jenis_pemohon = $request->kriteria_wp;
        $searchVal = array(".", "-");
        //print_r(str_replace($searchVal,'',$request->npwppemohon));die();
        if ($request->kriteria_wp==0){
            $nik =str_replace($searchVal, '', $request->nikpemohon);
            $data_Detail->nik_npwp_pemohon = $nik;
        } elseif ($request->kriteria_wp==2) {
            $niora =str_replace($searchVal, '', $request->niorapemohon);
            $data_Detail->nik_npwp_pemohon = strtoupper($niora);
        }else{
            $npwp = str_replace($searchVal, '', $request->npwppemohon);
            $data_Detail->nik_npwp_pemohon = $npwp;
        }
        if($status == 4){
            $data_Detail->status_permohonan = 3;
        }
        if($request->kriteria_wp==2) {
            $data_Detail->nama_pemohon = strtoupper($request->nama_pemohon_asing);
        } else {
            $data_Detail->nama_pemohon = strtoupper($request->nama);
        }
        $data_Detail->alamat_pemohon = $request->alamat;
        $data_Detail->rt_pemohon = $request->rt;
        $data_Detail->rw_pemohon = $request->rw;
        $data_Detail->prop_pemohon = $request->propinsi_wp;
        $data_Detail->dati2_pemohon = $request->kabkot_wp;
        $data_Detail->kec_pemohon = $request->kecamatan_wp;
        $data_Detail->kel_pemohon = $request->kelurahan_wp;

        //Pembebasan
        $data_Detail->status_wp = $request->status_wp;
        $data_Detail->no_sk_wp = strtoupper($request->no_sk);
        $data_Detail->nama_sk_wp = strtoupper($request->nama_sk);
        $data_Detail->id_hubungan_wp = strtoupper($request->hubungan_wp);

        //Pengurangan
        $data_Detail->objek_ke = $request->objek_ke;

        //Data Objek Pajak


        $data_Detail->npwpd_pemohon = $request->npwpd;
        $data_Detail->nopd_pemohon = $request->nopd;
        $data_Detail->tahun_pajak = $request->tahun_pajak;
        $data_Detail->nama_op = $request->nama_objek;
        $data_Detail->no_ketetapan_pemohon = $request->no_ketetapan;
        //$data_Detail->alamat_objek = $request->alamat_objek;
        $data_Detail->alamat_objek = strtoupper($request->alamat_objek);
        $data_Detail->rt_op = strtoupper($request->rt_objek);
        $data_Detail->rw_op = strtoupper($request->rw_objek);

        $data_Detail->kode_wilayah = $request->provinsi.$request->kabkot.$request->kecamatan.$request->kelurahan;
        $data_Detail->kd_prop_op = $request->provinsi;
        $data_Detail->kd_dati2_op = $request->kabkot;
        $data_Detail->kd_kec_op = $request->kecamatan;
        $data_Detail->kd_kel_op = $request->kelurahan;
        $data_Detail->kel_objek = kelurahan($request->kabkot, $request->kecamatan, $request->kelurahan);
        $data_Detail->kec_objek = kecamatan($request->kabkot, $request->kecamatan);
        $data_Detail->dati2_objek = kota($request->kabkot);

        $data_Detail->tgl_kirim= date("Y-m-d H:i:s");
        $unit_kewenangan = DB::select("SELECT ID,UNITKERJA FROM TBL_REF_KANTOR
        WHERE
         KD_DATI2 ='$request->kabkot'
        AND KD_KECAMATAN = '$request->kecamatan' ")[0];
        //print_r($unit_kewenangan);die();

        $data_Detail->unit_kewenangan = $unit_kewenangan->id;
        //$data_Detail->prov_pelapor = 'DKI JAKARTA';
        // $data_Detail->save();

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);

        if($data_Detail->save()) {
            /*
            foreach ($dataPendukung as $pendukung) {
                if(!empty($request->file('imagedokumenpendukung'.$pendukung->dokumenid)))
                {
                    //$dokumen = $request->file('imagedokumenpendukung'.$pendukung->urut_dokumen);
                    // $subpath = "wp/$userid/$jenis_pajak_id";
                    $subpath = "/Data-Wajib-Pajak" ."/$nik_npwp_kehakiman"."depepe"."/$jenis_pajak_id";
                    $dokumen = $request->file('imagedokumenpendukung'.$pendukung->dokumenid);
                    //print_r()
                    $folder = $user->nik_npwp_nokehakiman.'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $destination = $pajakonlinefiles.'/pelayanan_general/'.$folder.'/'.$nopel;

                    //$filename = 'pel'.str_replace('/', '_', $pendukung->dokumen).$pendukung->d_permohonan_id.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    $filename = 'pel'.$pendukung->dokumenid.$pendukung->urut_detail_pelayanan.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();

                    if (!config('bprd.hcp_upload')) {
                        $dokumen->move($destination, $filename);
                    } else {
                        // HCP upload
                        $hcp->uploadHCPFileNew($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id);
                        $filename = 'HCP://' . $filename;
                    }
                    // $dokumen->move($destination, $filename);

                    $dPendukung = DPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)
                    ->where('d_permohonan_id', $pendukung->d_permohonan_id)
                    ->orderBy('d_permohonan_id', 'desc')
                    ->first();

                    // dd($dPendukung);
                    // die();

                    if(empty($dPendukung)){
                    $dPendukung = new DPermohonanPelayanan;
                    }

                    $dPendukung->m_permohonan_id = $pendukung->m_permohonan_id;
                    $dPendukung->d_permohonan_id = $pendukung->d_permohonan_id;
                    $dPendukung->urut_dokumen = $pendukung->urut_dokumen;
                    $dPendukung->nama_file = $filename;
                    $dPendukung->path_file = $subpath;
                    $dPendukung->urut_sub_detail = $pendukung->urut_detail_pelayanan;
                    $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                    $dPendukung->save();

                }
            }
            */
            $counter = 0;
            $newFileIds = [];
            $newFileIds['id'][0] = '';
            // dd($dataPendukung);
            foreach($dataPendukung as $pendukung){
                if($request->hasFile('imagedokumenpendukung'.$pendukung->dokumenid)) {
                    $newFileIds['id'][$counter] = $pendukung->dokumenid;
                    $newFileIds['status'][$counter] = 'New';
                    $counter++;
                    // $subpath = "wp/$userid/$jenis_pajak_id";
                    $subpath = "/Data-Wajib-Pajak" ."/$nik_npwp_kehakiman"."depepe"."/$jenis_pajak_id";
                    $dokumen = $request->file('imagedokumenpendukung'.$pendukung->dokumenid);
                    $folder = $user->nik_npwp_nokehakiman.'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $destination = $pajakonlinefiles.'/pelayanan_general/'.$folder.'/'.$nopel;
                    //$filename = str_replace('/', '_', $pendukung->dokumen).date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    $filext = $dokumen->getClientOriginalExtension();
                    $filename = 'pel'.$pendukung->dokumenid.$pendukung->urut_detail_pelayanan.date('dmyhis').'.'.$filext;


                    if( !empty($pendukung->lampiran_dokumen) || $pendukung->lampiran_dokumen != null ) {
                        DPermohonanPelayanan::where('m_permohonan_id', $data_Detail->m_permohonan_id)
                        ->where('d_permohonan_id', $pendukung->d_permohonan_id)
                        ->update(['nama_file' => $filename,
                                'path_file' => $subpath,
                                'filetype' => $filext,
                        ]);

                        // Old File HCP delete
                        $path_file_delete = $pendukung->path_file.'/'.$pendukung->lampiran_dokumen;
                        $hcp->deleteHCPFileGlobal($path_file_delete);

                        // New File HCP upload
                        $hcp->uploadHCPFileNew($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id);
                        $filename = 'HCP://' . $filename; //awg

                    } else {
                        $dPendukung = new DPermohonanPelayanan;
                        $dPendukung->m_permohonan_id = $data_Detail->m_permohonan_id;
                        $dPendukung->id_template_dok_pel = $pendukung->dokumenid;
                        $dPendukung->id_jenis_pajak = $jenis_pajak_id;
                        $dPendukung->urut_pelayanan = $urut_pelayanan;
                        $dPendukung->urut_dokumen = $pendukung->urut_dokumen;
                        $dPendukung->lampiran_dokumen = $pendukung->dokumen;
                        $dPendukung->urut_sub_detail  = $pendukung->urut_detail_pelayanan;

                        $dPendukung->ket_optional = $pendukung->mandatory;
                        $dPendukung->nama_file = $filename;
                        $dPendukung->path_file = $subpath;
                        $dPendukung->filetype = $filext;

                        if ($dPendukung->save()){
                            if (!config('bprd.hcp_upload')) {
                                $dokumen->move($destination, $filename);
                            } else {
                                // HCP upload
                                $hcp->uploadHCPFileNew($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id);
                                $filename = 'HCP://' . $filename; //awg
                            }
                        };

                    }
                } else {
                    $nama_file = 'NULL';
                    $path_file = NULL;
                    $filetype = NULL;

                }
            }
        }else{
            DB::rollBack();
            session()->flash('error', "Permohonan gagal ditambahkan.");
            return redirect('wp/pbb/index');
        }
        // session()->flash('success', 'Berhasil mengubah Data!');
        // return redirect('wp/pbb/index');
        // $counter = 0;
        // $statusFileIds = [];
        // if(!empty($request->prevDocument)){
        //     foreach ($prevDocument as $doc) {
        //         $exist = false;
        //         foreach($newFileIds['id'] as $k => $v){
        //             if($doc->id_template_dok_pel == $v){
        //                 $exist = true;
        //                 break;
        //             };
        //         };

        //         if(!$exist){
        //             $statusFileIds['id'][$counter] = $doc->id_template_dok_pel;
        //             $statusFileIds['status'][$counter] = 'Old';

        //             $dPendukung = new DPermohonanPelayanan;
        //             $dPendukung->m_permohonan_id =  $data_Detail->m_permohonan_id;
        //             $dPendukung->id_template_dok_pel = $doc->id_template_dok_pel;
        //             $dPendukung->id_jenis_pajak = $jenis_pajak_id;
        //             $dPendukung->urut_pelayanan = $urut_jns_pelayanan;
        //             $dPendukung->urut_dokumen = $doc->urut_dokumen;
        //             $dPendukung->lampiran_dokumen = $doc->lampiran_dokumen;
        //             $dPendukung->ket_optional = $doc->mandatory;
        //             $dPendukung->urut_sub_detail = $doc->urut_sub_detail;
        //             $dPendukung->nm_sub_detail = $doc->nm_sub_detail;
        //             $dPendukung->nama_file = $doc->nama_file;
        //             $dPendukung->path_file = $doc->path_file;
        //             $dPendukung->save();
        //         } else {
        //             $statusFileIds['id'][$counter] = $doc->id_template_dok_pel;
        //             $statusFileIds['status'][$counter] = 'New';
        //         };
        //         $counter++;
        //     }
        // }
        // dd($statusFileIds);
            // dd($data_Detail);
            // $this->update_permohonan_pbb($data_Detail->nama_file_srt, $data_Detail->m_permohonan_id);
            // $this->print_srt_permohonan($data_Detail->id_jenis_pelayanan, $data_Detail->m_permohonan_id);
        // DB::commit();
        session()->flash('success', "Permohonan telah berhasil diupdate. Petugas akan melanjutkan proses permohonan anda, tunggu pemberitahuan selanjutnya!");
        return redirect('wp/pbb/index');
        //return redirect("/print_srt_permohonan/$MPermohonanPelayanan->id_jenis_pelayanan/$MPermohonanPelayanan->m_permohonan_id");
        //return redirect("wp/pelayanan/update_permohonan_pbb/$data_Detail->nama_file_srt/$data_Detail->m_permohonan_id");

    }

    //edit hcp permohonan pbb
    public function update_permohonan_pbb($filename, $m_permohonan_id)
    {
        $dokumen_sk = MPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)
            ->first();
            // dd($dokumen_sk);
            if($dokumen_sk->id_jenis_pelayanan == '14007' || $dokumen_sk->id_jenis_pelayanan == '14015'){
                if (!empty($dokumen_sk)){
                    $file_path = $dokumen_sk->path_file_srt;
                }
                $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
                $path = $pajakonlinefiles.'/'.$file_path;
                $hcp = new HCPHelper([
                    'base_url' => config('bprd.hcp.pajakonline.api_url'),
                    'username' => config('bprd.hcp.pajakonline.api_username'),
                    'password' => config('bprd.hcp.pajakonline.api_password'),
                    'path' => $path
                ]);
                 $hcp->deleteHCPFileGlobal($filename);
                 if($dokumen_sk->id_jenis_pelayanan == '14007' && !empty($dokumen_sk->nama_file_pernyataan)){
                    $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
                    $path_file = $pajakonlinefiles.'/'.$dokumen_sk->path_file_pernyataan;
                    $hcp2 = new HCPHelper([
                        'base_url' => config('bprd.hcp.pajakonline.api_url'),
                        'username' => config('bprd.hcp.pajakonline.api_username'),
                        'password' => config('bprd.hcp.pajakonline.api_password'),
                        'path' => $path_file
                    ]);
                    $hcp2->deleteHCPFileGlobal($dokumen_sk->nama_file_pernyataan);
                 }
            }
        return redirect("print_srt_permohonan/$dokumen_sk->id_jenis_pelayanan/$dokumen_sk->m_permohonan_id");
    }

    public function delete_permohonan_pelayanan($m_pelayanan_id) {
        $success = false;

        try {
            DB::beginTransaction();

            $mPelayanan = MPermohonanPelayanan::where('m_permohonan_id', $m_pelayanan_id)->get()->toArray();
            $dPelayanan = DPermohonanPelayanan::where('m_permohonan_id', $m_pelayanan_id)->get()->toArray();
            $permohonanPetugas = PermohonanPetugas::where('id_m_permohonan', $m_pelayanan_id)->get()->toArray();

            if($mPelayanan) {
                if(MPermohonanPelayananHistory::insert($mPelayanan) && DPermohonanPelayananHistory::insert($dPelayanan) && PermohonanPetugasHistory::insert($permohonanPetugas)) {
                    if((MPermohonanPelayanan::where('m_permohonan_id', $m_pelayanan_id)->delete() == count($mPelayanan)) &&
                        (DPermohonanPelayanan::where('m_permohonan_id', $m_pelayanan_id)->delete() == count($dPelayanan)) &&
                        (PermohonanPetugas::where('id_m_permohonan', $m_pelayanan_id)->delete() == count($permohonanPetugas))) {
                        $success = true;
                    }
                }
            }

            if ($success) {
                DB::commit();
                return response(json_encode(array("message" => "Data Permohonan berhasil dihapus")));
            } else {
                DB::rollback();
                return response(json_encode(array("message" =>"Gagal menghapus permohonan")), 400);

            }
        } catch(Exception $e) {
            DB::rollback();
            return json_encode($e);
        }
    }

    public function request_otp(Request $request) {
        $mPelayanan = MPermohonanPelayanan::findOrFail($request->input('m_pelayanan_id'));
        $mPelayanan->status_permohonan = 2;
        $mPelayanan->tgl_kirim = date('Y-m-d H:i:s');
        $mPelayanan->kode_otp = generateKodeVerifikasi(5);
        $mPelayanan->save();
        $user = Auth::User();

        $message = "Kode Verifikasi untuk Permohonan Pelayanan dengan Nomor Pelayanan $mPelayanan->no_pelayanan adalah <br><br><strong>$mPelayanan->kode_otp</strong><br><br>Silahkan input kode ini di menu pelayanan.<br>
        Kode ini berlaku selama 5 menit setelah $mPelayanan->tgl_kirim
        <br /><br />
        Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.";

        Thread::generateMessageBySystem($message);

        Mail::to($user->alamatemail)->send(new PelayananGeneralOTP($mPelayanan));
        return json_encode([
            "message" => "Kode Verifikasi sudah dikirim, silahkan cek email/ halaman pesan Anda!"
        ]);
    }

    public function input_otp_dan_kirim_berkas(Request $request) {
        $m_pelayanan_id = $request->input('m_permohonan_id');
        $kode_verifikasi = $request->input('kode_verifikasi');

        $mPelayanan = MPermohonanPelayanan::where('m_permohonan_id', $m_pelayanan_id)->where('kode_otp', $kode_verifikasi)->first();

        if($mPelayanan) {
            $expired = strtotime("+5 minutes", strtotime($mPelayanan->tgl_kirim));
            $now = strtotime(date('Y-m-d H:i:s'));

            $check_pelayanan_active = RefJenisPelayananDetailCT::where([
                ['id_jns_pelayanan', '=', $mPelayanan->id_jenis_pelayanan],
                ['urut_detail_pelayanan', '=', $mPelayanan->urut_sub_detail]
            ])->first();

            if ($check_pelayanan_active->status_aktif == 'N') {
                return json_encode([
                    "status" => 'error',
                    "message" => "Jenis pelayanan yang anda mohonkan sudah tidak berlaku"
                ]);
            }

            if($now > $expired) {
                $data['status'] = 'error';
                $data['message'] = 'Kode sudah tidak berlaku! Silahkan kirim ulang Kode Verifikasi!';
            } else {
                $data['status'] = 'success';
                $data['message'] = 'Berhasil! Permohonan Akan diverifikasi oleh Petugas!';
                $mPelayanan->status_permohonan = 3;
                $mPelayanan->save();
            }
        } else {
            $data['status'] = 'error';
            $data['message'] = 'Kode Verifikasi anda tidak cocok!';
        }

        return json_encode($data);
    }

    public function cetak_permohonan_pelayanan($m_permohonan_id)
    {
        try {
            $user = Auth::User();

            $detail_pelayanan =DB::table('tbl_m_permohonan_pelayanan')
                    ->join('ref_jenis_pajak_new', 'tbl_m_permohonan_pelayanan.id_jenis_pajak', '=', 'ref_jenis_pajak_new.id_jenis_pajak')
                    ->join('ref_jenis_pelayanan_new', 'tbl_m_permohonan_pelayanan.id_jenis_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
                    ->join('ref_jenis_pelayanan_detail_new', function($join) {
                        $join->on('ref_jenis_pelayanan_detail_new.id_jns_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
                        ->on('ref_jenis_pelayanan_detail_new.urut_detail_pelayanan', '=', 'TBL_M_PERMOHONAN_PELAYANAN.URUT_SUB_DETAIL');
                    })
                    ->join('tbl_ref_kantor', 'tbl_m_permohonan_pelayanan.unit_kewenangan', '=', 'tbl_ref_kantor.id')
                    ->join('tbl_m_user', 'tbl_m_permohonan_pelayanan.m_user_id', '=', 'tbl_m_user.userid')
                    ->select('ref_jenis_pelayanan_new.nama','no_pelayanan','tgl_approve','m_permohonan_id','tgl_permohonan','tgl_kirim','nama_pemohon','nama_op','alamat_objek','dati2_objek','nama_pajak','peraturan','kec_objek','kel_objek','nama_pajak','alamat_pemohon','tbl_ref_kantor.unitkerja','tbl_ref_kantor.alamat','ref_jenis_pelayanan_detail_new.*', 'alamatemail', 'nohp', 'nopd_pemohon', 'tahun_pajak', 'no_ketetapan_pemohon')
                    ->where('m_permohonan_id', $m_permohonan_id)
                    ->get()[0];
            /*
            // $id_pel = $detail_pelayanan->id_jenis
            $pbb_urut = substr($detail_pelayanan->id_jns_pelayanan, 4, 1);
            // dd($pbb_urut);
            if($detail_pelayanan->id_jns_pelayanan = 14007){
                $allDocs = RefTemplateDokumenPelayanan::where('id_jns_pajak', $detail_pelayanan->id_jns_pajak)
                ->where('urut_pelayanan', $pbb_urut)
                ->where('urut_detail_pelayanan', $detail_pelayanan->urut_detail_pelayanan)
                ->get();
            } else {
                $allDocs = RefTemplateDokumenPelayanan::where('id_jns_pajak', $detail_pelayanan->id_jns_pajak)
                ->where('urut_pelayanan', $detail_pelayanan->urut)
                ->where('urut_detail_pelayanan', $detail_pelayanan->urut_detail_pelayanan)
                ->get();
            }
            */
            $allDocs = RefTemplateDokumenPelayanan::where('id_jns_pajak', $detail_pelayanan->id_jns_pajak)
                ->where('urut_pelayanan', $detail_pelayanan->urut)
                ->where('urut_detail_pelayanan', $detail_pelayanan->urut_detail_pelayanan)
                ->get();

            $pelayananDocs = DPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)->get();
            $petugas = DB::table('tbl_m_permohonan_pelayanan')
                    ->join('tbl_m_user_petugas', 'tbl_m_permohonan_pelayanan.nip_approve', '=', 'tbl_m_user_petugas.username')
                    ->select('username','nama','alamatemail', 'nohp')
                    ->where('m_permohonan_id', $m_permohonan_id)
                    ->get()[0];

            $pdf = PDF::loadView('pdf/cetak_tanda_terima', compact('user', 'detail_pelayanan','petugas', 'allDocs', 'pelayananDocs'));
            return $pdf->stream('pdf/tanda_terima.pdf');
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }


    public function get_detail_layanan_user(Request $request)
    {
        $user = Auth::User();
        $permohonan = MPermohonanPelayanan::find($request->m_permohonan_id);

        $detilWp = MPermohonanPelayanan::where('m_permohonan_id',$permohonan->m_permohonan_id)->first();

        //$queries = DB::getQueryLog();
        $detail_pelayanan =DB::table('tbl_m_permohonan_pelayanan')
                ->join('ref_jenis_pajak_new', 'tbl_m_permohonan_pelayanan.id_jenis_pajak', '=', 'ref_jenis_pajak_new.id_jenis_pajak')
                ->join('ref_jenis_pelayanan_new', 'tbl_m_permohonan_pelayanan.id_jenis_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
                ->select('nama_pajak','peraturan','nama')
                ->where('m_permohonan_id', $permohonan->m_permohonan_id)
                ->get()[0];


        $dokHtml = '';



        $pendukungs =DB::select("select a.id_template_dok_pel, a.id_jns_pajak, a.urut_pelayanan, nama_pelayanan, urut_detail_pelayanan, nm_pelayanan_detail,
        a.urut_dokumen, a.lampiran_dokumen syarat, a.ket_optional, a.urut_sub_detail, a.nm_sub_detail, id_jenis_dokumen, c.nama
        ,d_permohonan_id, d.m_permohonan_id, d.id_template_dok_pel, d.id_jenis_pajak,
        nama_file, path_file, e.unitkerja,  d.lampiran_dokumen,b.no_pelayanan,
        filetype from ref_template_dokumen_pel_new a, tbl_m_permohonan_pelayanan b,
        ref_jenis_pelayanan_new c, tbl_d_permohonan_pelayanan d
        ,tbl_ref_kantor e
        where a.id_jns_pajak = b.id_jenis_pajak
        and a.id_jns_pajak = c.id_jns_pajak
        and d.urut_dokumen = a.urut_dokumen
        and c.id_jns_pelayanan = b.id_jenis_pelayanan and c.urut = a.urut_pelayanan
        and b.m_permohonan_id = $permohonan->m_permohonan_id
        and b.m_permohonan_id = d.m_permohonan_id and e.id = b.unit_kewenangan
        order by  d.urut_dokumen");


        $folder = $permohonan->nik_npwp_pemohon;
        //console.log($pendukungs->nik_npwp_pemohon);

        foreach ($pendukungs as $pendukung) {
            $href = 'javascript:void(0);';
            if ($pendukung->lampiran_dokumen) {
                if ($pendukung->filetype == 'pdf') {
                    $src = url('images/pdf.png');
                    $href = url('imagespelayanan/WP/'.auth()->user()->nik_npwp_nokehakiman.'depepe/'.$pendukung->no_pelayanan.'/'. $pendukung->nama_file);
                    //$href = url('images/WP/'.$folder.'pelayanan/'.$pendukung->lampiran_dokumen);
                } else if ($pendukung->filetype == 'xls' || $pendukung->filetype == 'xlsx') {
                    $src = url('images/excel.png');
                    $href = url('imagespelayanan/WP/'.auth()->user()->nik_npwp_nokehakiman.'depepe/'.$pendukung->no_pelayanan.'/'. $pendukung->nama_file);
                    //$href = url('images/WP/'.$folder.'pelayanan/'.$pendukung->lampiran_dokumen);
                } else {
                    $src=$href = url('imagespelayanan/WP/'.auth()->user()->nik_npwp_nokehakiman.'depepe/'.$pendukung->no_pelayanan.'/'. $pendukung->nama_file);
                    //$src = $href = url('images/WP/'.$folder.'pelayanan/'.$pendukung->lampiran_dokumen);
                }
                $filelampiran ='<a href="'.$href.'" target="_blank"><img src="'.$src.'" class="img-responsive thumbnail" id="display-image-dokumen-pendukung'.$pendukung->urut_dokumen.'" style="max-width: 80%; max-height: 80px; cursor: pointer;"></a>';
            }
             else {
                $filelampiran ='<img src="'.asset('/images/no-image.jpg').'" class="img-responsive thumbnail" style="max-width: 80%; max-height: 80px;">';
            }

            $dokHtml .= '<div class="row clearfix data-pendukung">'.
                '<div class="col-xs-3">'.
                     $filelampiran.
                    '<input type="file" name="imagedokumenpendukung'.$pendukung->urut_dokumen.'" id="imagedokumenpendukung'.$pendukung->urut_dokumen.'" style="display: none;" accept="image/*;capture=camera" />'.
                '</div>'.
                '<div class="col-xs-9">'.
                    '<p class="m-b-10 font-bold">'. $pendukung->lampiran_dokumen .'</p>'.
                    '<span id="filename-dokumen-pendukung'.$pendukung->urut_dokumen.'"><a href="'.$href.'" target="_blank">'.$pendukung->nama_file.'</a></span>'.
                '</div>'.
            '</div>';
        }



        $details = array();
        $details['no_pelayanan'] = $detilWp->no_pelayanan;
        $details['nama_pemohon'] = $detilWp->nama_pemohon;
        $details['nik_npwp_pemohon'] = $detilWp->nik_npwp_pemohon;
        $details['alamat_pemohon'] = $detilWp->alamat_pemohon;
        $details['rt_pemohon'] = $detilWp->rt_pemohon;
        $details['rw_pemohon'] = $detilWp->rw_pemohon;
        $details['dati2_pemohon'] = $detilWp->dati2_pemohon;
        $details['kec_pemohon'] = $detilWp->kec_pemohon;
        $details['kel_pemohon'] = $detilWp->kel_pemohon;
        $details['nopd'] = $detilWp->nopd;
        $details['npwpd'] = $detilWp->npwpd;
        $details['alamat_objek'] = $detilWp->alamat_objek;
        $details['nama_pajak'] = $detail_pelayanan->nama_pajak;
        $details['no_ketetapan_pemohon'] = $detilWp->no_ketetapan_pemohon;
        $details['nama'] = $detail_pelayanan->nama;
        $details['dati2_objek'] = $detilWp->dati2_objek;
        $details['kec_objek'] = $detilWp->kec_objek;
        $details['kel_objek'] = $detilWp->kel_objek;
        $details['prop_objek'] = $detilWp->prop_objek;






        $details['dokumen'] = $dokHtml;


        //var_dump($queries);


        return json_encode($details);

    }

    public function get_berkas_sk(Request $request)
    {
        $user = Auth::User();
        $permohonan = MPermohonanPelayanan::find($request->m_permohonan_id);

        $detilWp = MPermohonanPelayanan::where('m_permohonan_id',$permohonan->m_permohonan_id)->first();

        //$queries = DB::getQueryLog();
        $pendukung =DB::table('tbl_m_permohonan_pelayanan')
                ->join('ref_jenis_pajak_new', 'tbl_m_permohonan_pelayanan.id_jenis_pajak', '=', 'ref_jenis_pajak_new.id_jenis_pajak')
                ->join('ref_jenis_pelayanan_new', 'tbl_m_permohonan_pelayanan.id_jenis_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
                ->select('m_permohonan_id','nama_dokumen_sk','no_pelayanan','nama_pemohon','alamat_pemohon','nama_op','alamat_objek','file_type_sk','nip_upload','path_dokumen_sk','nama_pajak','peraturan','nama', 'id_jenis_pelayanan', 'tbl_m_permohonan_pelayanan.id_jenis_pajak')
                ->where('m_permohonan_id', $permohonan->m_permohonan_id)
                //->where('nama_dokumen_sk',)
                ->first();

        // dd($pendukung);die();

        //print_r($pendukungs->m_permohonan_id);die();


        $dokHtml = '';
        $folder = $permohonan->nik_npwp_pemohon;
        $keterangan = "DOKUMEN KEPADA WAJIB PAJAK";
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
    //id_jenis pelayanan:14005-> salinan
        $encryptedPath = encrypt($pendukung->path_dokumen_sk . "/" .$pendukung->nama_dokumen_sk);
        //foreach ($pendukungs as $pendukung) {
            $href = 'javascript:void(0);';
            if (isset( $pendukung->nama_dokumen_sk )) {
                if ($pendukung->file_type_sk == 'pdf' || $pendukung->id_jenis_pelayanan == '    ') {
                    $src = url('images/pdf.png');
                    if ( $pendukung->id_jenis_pajak == '14' && $pendukung->id_jenis_pelayanan != '14005') {
                        if($pendukung->id_jenis_pelayanan == '14007' || $pendukung->id_jenis_pelayanan == '14015' || $pendukung->id_jenis_pelayanan == '14018'){
                            $filename = $pendukung->nama_dokumen_sk;
                            $m_permohonan_id = $pendukung->m_permohonan_id;
                            $href = url('wp/pelayanan/download_dokumen_pbb/'. str_replace('/', '+', $filename)."/".$m_permohonan_id);
                            // $href = str_replace('/pajakonlinefiles','https://bprd.jakarta.go.id/api/pdf', $pendukung->path_dokumen_sk);
                        }else{
                            $href = str_replace('/pajakonlinefiles','https://bprd.jakarta.go.id/api/pdf', $pendukung->path_dokumen_sk).'/'.$pendukung->nama_dokumen_sk;
                        }
                    }else if (($pendukung->id_jenis_pajak == '14') && ($pendukung->file_type_sk == 'pdf' || $pendukung->id_jenis_pelayanan == '14005')) {
                        $href = url('esppt/salinan/downloadhcp_direct/'. $pendukung->nama_dokumen_sk);
                    }else if(str_contains($pendukung->nama_dokumen_sk, 'HCP://')){
                        $href = url('wp/pelayanan/download_dokumen/'. str_replace('HCP://', '', $pendukung->nama_dokumen_sk));
                        }else{
                            // $href = url('imagespelayanan/WP/'.'dokumen_sk/'.$pendukung->no_pelayanan.'/'. $pendukung->nama_dokumen_sk);
                            $href = "/cetak_sk_pelayananumum?file=".$encryptedPath;
                            // $href = url('imagespelayanan/WP/' . $folder . 'depepe/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_dokumen_sk);
                        }

                    //print_r($href);die();
                }else if ($pendukung->file_type_sk == 'xls' || $pendukung->file_type_sk == 'xlsx') {
                    $src = url('images/excel.png');
                    if(str_contains($pendukung->nama_dokumen_sk, 'HCP://')){
                        $href = url('wp/pelayanan/download_dokumen/'. str_replace('HCP://', '', $pendukung->nama_dokumen_sk));
                        }else{
                            // $href = url('imagespelayanan/WP/'.'dokumen_sk/'.$pendukung->no_pelayanan.'/'. $pendukung->nama_dokumen_sk);
                            $href = "/cetak_sk_pelayananumum?file=".$encryptedPath;
                            // $href = url('imagespelayanan/WP/' . $folder . 'depepe/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_dokumen_sk);
                        }

                    // $href = url('imagespelayanan/WP/'.'dokumen_sk/'.$pendukung->no_pelayanan.'/'. $pendukung->nama_dokumen_sk);
                } else {
                    if(str_contains($pendukung->nama_dokumen_sk, 'HCP://')){
                        $src = $href = url('wp/pelayanan/download_dokumen/'. str_replace('HCP://', '', $pendukung->nama_dokumen_sk));
                        $href = url('wp/pelayanan/download_dokumen/'. str_replace('HCP://', '', $pendukung->nama_dokumen_sk));
                        }else{
                            $src = url('images/no-image.jpg');
                            if (strpos($pendukung->path_dokumen_sk, $pendukung->nama_dokumen_sk) !== false) {
                                $encryptedPath = encrypt($pendukung->path_dokumen_sk);
                            }                            
                            // $src=$href = url('imagespelayanan/WP/'.'dokumen_sk/'.$pendukung->no_pelayanan.'/'. $pendukung->nama_dokumen_sk);
                            $href = "/cetak_sk_pelayananumum?file=".$encryptedPath;
                            // $href = url('imagespelayanan/WP/'.'dokumen_sk/'.$pendukung->no_pelayanan.'/'. $pendukung->nama_dokumen_sk);
                            // $href = url('imagespelayanan/WP/' . $folder . 'depepe/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_dokumen_sk);
                        }

                }
                //print_r("MASUK DISINI");die();
                $filelampiran ='<a href="'.$href.'" target="_blank"><img src="'.$src.'" class="img-responsive thumbnail" id="display-image-dokumen-pendukung'.$pendukung->m_permohonan_id.'" style="max-width: 80%; max-height: 80px; cursor: pointer;"></a>';
            }
             else
            {
                $filelampiran ='<img src="'.asset('/images/no-image.jpg').'" class="img-responsive thumbnail" style="max-width: 80%; max-height: 80px;">';
            }

            $dokHtml .= '<div class="row clearfix data-pendukung">'.
                '<div class="col-xs-3">'.
                     $filelampiran.
                    '<input type="file" name="imagedokumenpendukung'.$pendukung->nama_dokumen_sk.'" id="imagedokumenpendukung'.$pendukung->nama_dokumen_sk.'" style="display: none;" accept="image/*;capture=camera" />'.
                '</div>'.
                '<div class="col-xs-9">'.
                    '<p class="m-b-10 font-bold">'.$keterangan. '</p>'.
                    '<span id="filename-dokumen-pendukung'.$pendukung->nama_dokumen_sk.'"><a href="'.$href.'" target="_blank">'.$pendukung->nama_dokumen_sk.'</a></span>'.
                '</div>'.
            '</div>';

        $details = array();
        $details['no_pelayanan_sk'] = $detilWp->no_pelayanan;
        $details['nama_dokumen_sk'] = $detilWp->nama_dokumen_sk;

        $details['nama_pemohon_sk'] = $detilWp->nama_pemohon;
        $details['alamat_pemohon_sk'] = $detilWp->alamat_pemohon;
        $details['rt_pemohon_sk'] = $detilWp->rt_pemohon;
        $details['rw_pemohon_sk'] = $detilWp->rw_pemohon;
        $details['dati2_pemohon_sk'] = $detilWp->rt_pemohon;
        $details['kec_pemohon_sk'] = $detilWp->kec_pemohon;
        $details['kel_pemohon_sk'] = $detilWp->kel_pemohon;
        $details['nik_npwp_pemohon_sk'] = $detilWp->nik_npwp_pemohon;
        $details['nama_op_sk'] = $detilWp->nama_op;
        $details['no_ketetapan_pemohon_sk'] = $detilWp->no_ketetapan_pemohon;
        $details['dati2_objek_sk'] = $detilWp->dati2_objek;
        $details['kec_objek_sk'] = $detilWp->kec_objek;
        $details['kel_objek_sk'] = $detilWp->kel_objek;
        $details['nopd_pemohon_sk'] = $detilWp->nopd_pemohon;
        $details['npwpd_pemohon_sk'] = $detilWp->npwpd_pemohon;
        $details['alamat_objek_sk'] = $detilWp->alamat_objek;
        $details['nama_pajak_sk'] = $pendukung->nama_pajak;
        $details['nama_sk'] = $pendukung->nama;
        $details['nip_upload'] = $detilWp->nip_upload;
        $details['tgl_approve_sk'] = $detilWp->tgl_approve;
        //print_r($detilWp->tgl_approve);die();

        $details['dokumen_sk'] = $dokHtml;

        // print_r($details);die();
        //$details['dokumen'] = $dokHtml;
        //print_r(json_encode($details));die();


        //var_dump($queries);


        return json_encode($details);

    }
    public function download_dokumen_pbb($filename, $m_permohonan_id)
    {
        $user = auth()->user();

        $dokumen_sk = DB::table('tbl_m_permohonan_pelayanan')
            ->join('ref_jenis_pajak_new', 'tbl_m_permohonan_pelayanan.id_jenis_pajak', '=', 'ref_jenis_pajak_new.id_jenis_pajak')
            ->join('ref_jenis_pelayanan_new', 'tbl_m_permohonan_pelayanan.id_jenis_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
            ->join('ref_jenis_pelayanan_detail_new', 'ref_jenis_pelayanan_detail_new.id_jns_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
            ->select('ref_jenis_pelayanan_detail_new.nm_pelayanan_detail', 'm_permohonan_id', 'nama_dokumen_sk', 'no_pelayanan', 'nama_pemohon', 'alamat_pemohon', 'nama_op', 'alamat_objek', 'file_type_sk', 'nip_upload', 'path_dokumen_sk', 'ref_jenis_pajak_new.nama_pajak', 'peraturan', 'ref_jenis_pelayanan_new.nama', 'tbl_m_permohonan_pelayanan.id_jenis_pajak','tbl_m_permohonan_pelayanan.id_jenis_pelayanan', 'tbl_m_permohonan_pelayanan.nopd_pemohon')
            ->where('m_permohonan_id', $m_permohonan_id)
            //->where('nama_dokumen_sk',)
            ->first();
            if (!empty($dokumen_sk)){
                $file_path = $dokumen_sk->path_dokumen_sk;
            } else {
                $suratpbb = MSurat::where('m_surat_id', $m_permohonan_id)->first();
                $file_path1 = str_replace($filename, '', $suratpbb->file_path);
                $file_path = str_replace('/pajakonlinefiles', '',$file_path1);

            }
        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => $file_path
        ]);

        if(!empty($user)) {
            $data_log = array(
                'id_jenis_pajak' => $dokumen_sk->id_jenis_pajak,
                'id_jenis_pelayanan' => $dokumen_sk->id_jenis_pelayanan,
                'userid' => $user->userid,
                'nama_pemohon' => $dokumen_sk->nama_pemohon,
                'nop' => $dokumen_sk->nopd_pemohon,
                'tgl_rekam' => date('Y-m-d H:i:s'),
                'jenis_user' => 'WP',
                'source' => 'PAJOL',
            );
        } else {
            $data_log = array(
                'id_jenis_pajak' => $dokumen_sk->id_jenis_pajak,
                'id_jenis_pelayanan' => $dokumen_sk->id_jenis_pelayanan,
                'userid' => '',
                'nama_pemohon' => $dokumen_sk->nama_pemohon,
                'nop' => $dokumen_sk->nopd_pemohon,
                'tgl_rekam' => date('Y-m-d H:i:s'),
                'jenis_user' => '',
                'source' => 'EMAIL',
            );
        }

        LogDownloadDokumen::create($data_log);

        return $hcp->getHCPFileGlobal($filename);
    }

    public function download_permohonan_pbb($filename, $m_permohonan_id)
    {
        $dokumen_sk = MPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)
            ->first();
            if (!empty($dokumen_sk)){
                $file_path = $dokumen_sk->path_file_srt;
            }
        $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
        $path = $pajakonlinefiles.'/'.$file_path;
        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => $path
        ]);

        $hcpfile =  $hcp->getHCPFileGlobal($filename);
        $type = $this->getContenType($filename);
        header("Content-type: $type");
        if($type == "application/pdf"){
            $file = "data:$type;base64," . base64_encode($hcpfile);
            $showDokumen = '<iframe src="' . $file . '" width="100%" height="100%"></iframe>';
        } else{
            $file = "data:$type;base64," . base64_encode($hcpfile->getContent());
            $showDokumen = '<img src="' . $file . '" width="100%" height="100%"/>';
        }
        return $showDokumen;
    }

    public function download_pernyataan_pbb($filename, $m_permohonan_id)
    {
        $dokumen_sk = MPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)
            ->first();
            if (!empty($dokumen_sk)){
                $file_path = $dokumen_sk->path_file_pernyataan;
            }
        $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
        $path = $pajakonlinefiles.'/'.$file_path;
        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => $path
        ]);

        $hcpfile = $hcp->getHCPFileGlobal($filename);
        $type = $this->getContenType($filename);
        header("Content-type: $type");
        if($type == "application/pdf"){
            $file = "data:$type;base64," . base64_encode($hcpfile);
            $showDokumen = '<iframe src="' . $file . '" width="100%" height="100%"></iframe>';
        } else{
            $file = "data:$type;base64," . base64_encode($hcpfile->getContent());
            $showDokumen = '<img src="' . $file . '" width="100%" height="100%"/>';
        }
        return $showDokumen;
    }

    public function download_dokumen($filename) {
        // $temp_array = explode(".", $filename);
        // $array = $temp_array[0];

        // $split_array = str_split($array);
        // if (count($split_array) == 24) {
        //     $jenis_pajak_id = $split_array[3];
        // } else {
        //     $jenis_pajak_id = $split_array[3].=$split_array[4];
        // }

        // // $arr_filename = str_split($filename);
        // // $jenis_pajak_id = $arr_filename[3];
        // $user = auth()->user();
        // // $userid = $user->userid;
        // $nik_npwp_kehakiman = $user->nik_npwp_nokehakiman;

        $data_pendukung = DB::table("TBL_D_PERMOHONAN_PELAYANAN")
        ->where('nama_file', 'like', "%$filename%")
        ->first();

        // dd($data_pendukung->m_permohonan_id);
        if($data_pendukung) {
            $Mpermohonan_pelayanan = DB::table('TBL_M_PERMOHONAN_PELAYANAN')
            ->where('m_permohonan_id', $data_pendukung->m_permohonan_id)
            ->first();

            // dd($Mpermohonan_pelayanan);
            $id_jenis_pajak = $Mpermohonan_pelayanan->id_jenis_pajak;
            // $m_user_id = $Mpermohonan_pelayanan->m_user_id;
            if($Mpermohonan_pelayanan->jenis_user == 'PPAT'){
                $nik_npwp_kehakiman = $Mpermohonan_pelayanan->nik_user_ppat;
            }else {
                $nik_npwp_kehakiman = $Mpermohonan_pelayanan->nik_npwp_m_user;
            }
        } else { // untuk mencari dokumen sk
            $data_pendukung = DB::table("TBL_M_PERMOHONAN_PELAYANAN")
            ->where('nama_dokumen_sk', 'like', "%$filename%")
            ->first();
            if ($data_pendukung) {
                $Mpermohonan_pelayanan = DB::table('TBL_M_PERMOHONAN_PELAYANAN')
                ->where('m_permohonan_id', $data_pendukung->m_permohonan_id)
                ->first();
                $id_jenis_pajak = $Mpermohonan_pelayanan->id_jenis_pajak;
                // $m_user_id = $Mpermohonan_pelayanan->m_user_id;
                if($Mpermohonan_pelayanan->jenis_user == 'PPAT'){
                    $nik_npwp_kehakiman = $Mpermohonan_pelayanan->nik_user_ppat;
                }else {
                    $nik_npwp_kehakiman = $Mpermohonan_pelayanan->nik_npwp_m_user;
                }
            }
        }


        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);
        $hcpfile = $hcp->getHCPFileNew($filename, $nik_npwp_kehakiman, $id_jenis_pajak);
        $type = $this->getContenType($filename);

        if ($type == "application/pdf") {
            header("Content-type: $type");
            header("Content-Disposition: inline; filename=$filename");
            header("Content-Length: " . strlen($hcpfile));
            echo $hcpfile;
        } else {
            $file = "data:$type;base64," . base64_encode($hcpfile->getContent());
            $showDokumen = '<img src="' . $file . '" width="100%" height="100%"/>';
            return $showDokumen;
        }

    }

    public function getContenType($filename) {
        switch($filename) {
            case stripos(strtolower($filename), '.jpg') !== false:
            case stripos(strtolower($filename), '.jpeg') !== false:
                return "image/jpeg";
            case stripos(strtolower($filename), '.png') !== false:
                return "image/png";
            case stripos(strtolower($filename), '.xls') !== false:
                return "application/vnd.ms-excel";
            case stripos(strtolower($filename), '.xlsx') !== false:
                return "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet";
            case stripos(strtolower($filename), '.rar') !== false:
                return "application/vnd.rar";
            case stripos(strtolower($filename), '.zip') !== false:
                return "application/zip";
            default:
                return "application/pdf";
        }
    }

    public function check_pergub60(Request $request, $nopd, $type = NULL) {
        $response = ['valid' => true, 'message' => ""];
        $message = '';

        try {

            if (!request()->has('isEdit')) {
                //check pelayanan exist & aktif
                $wherePelayanan = [
                    ['id_jns_pelayanan_det', '=', $request->idsubpelayanan],
                    ['status_aktif', 'Y']
                ];

                // $ipelayanan = end(explode('|',$request->idpelayanan));
            }else{
                $wherePelayanan = [
                    ['id_jns_pelayanan_det', '=', $request->idsubpelayanan]
                ];
            }

            $pelayanan = RefJenisPelayananDetailCT::where($wherePelayanan)->first();
            if (empty($pelayanan))
                    throw new \Exception('Pelayanan tidak ditemukan / tidak aktif !');

            $isPermohonanExist = MPermohonanPelayanan::where('nopd_pemohon', $nopd)
                            ->where('tahun_pajak', $request->tahun)
                            ->where('status_permohonan', '>', 1)
                            ->where('ID_JENIS_PELAYANAN', $request->idpelayanan)
                            ->first();

            // 317101100501502500

            $pbbStatus = VwPBBStatusP60::where('kd_propinsi', substr($nopd, 0, 2))
                        ->where('kd_dati2', substr($nopd, 2, 2))
                        ->where('kd_kecamatan', substr($nopd, 4, 3))
                        ->where('kd_kelurahan', substr($nopd, 7, 3))
                        ->where('kd_blok', substr($nopd, 10, 3))
                        ->where('no_urut', substr($nopd, 13, 4))
                        ->where('kd_jns_op', substr($nopd, 17, 1))
                        ->where('thn_pajak_sppt', $request->tahun)
                        ->first();

            if ($request->idsubpelayanan == '1401001') {
                if((strtotime(date("Y-m-d H:i:s")) > strtotime("2021-10-16 00:00:00")) && !request()->has('isEdit')) {
                    $message = 'Tanggal Permohonan lebih dari tanggal 16 Oktober 2021';
                    throw new \Exception($message);
                }

                $esppt = DB::table('tbl_register_esppt')
                    ->where('NOP', $nopd)
                    ->where('THN_PAJAK', $request->tahun)
                    ->where('STATUS', 'berhasil')
                    ->first();

                if (!$esppt)
                    throw new \Exception("NOP Anda belum melakukan registrasi ESPPT");

                $pbbBayar = VwPBBBayarP60::where('kd_propinsi', substr($nopd, 0, 2))
                    ->where('kd_dati2', substr($nopd, 2, 2))
                    ->where('kd_kecamatan', substr($nopd, 4, 3))
                    ->where('kd_kelurahan', substr($nopd, 7, 3))
                    ->where('kd_blok', substr($nopd, 10, 3))
                    ->where('no_urut', substr($nopd, 13, 4))
                    ->where('kd_jns_op', substr($nopd, 17, 1))
                    ->where('thn_pajak_sppt', $request->tahun)
                    ->first();


                if ($pbbStatus->tunggakan_sd_20 != 0)
                    $message .= 'tunggakan, ';

            } else if ($request->idsubpelayanan == '1401002') {
                if(strtotime(date("Y-m-d H:i:s")) > strtotime("2022-01-24 23:59:59") && !request()->has('isEdit')) {
                    $message = 'Tanggal Permohonan lebih dari tanggal 24 Januari 2022';
                    throw new \Exception($message);
                }

                $pbbBayar = DB::table('VW_PBB_BAYAR_P60_NEXT')
                            ->where('kd_propinsi', substr($nopd, 0, 2))
                            ->where('kd_dati2', substr($nopd, 2, 2))
                            ->where('kd_kecamatan', substr($nopd, 4, 3))
                            ->where('kd_kelurahan', substr($nopd, 7, 3))
                            ->where('kd_blok', substr($nopd, 10, 3))
                            ->where('no_urut', substr($nopd, 13, 4))
                            ->where('kd_jns_op', substr($nopd, 17, 1))
                            ->where('thn_pajak_sppt', $request->tahun)
                            ->first();
            } else if($request->idsubpelayanan == '1400201') {
                //check fasum
                $env = config('app.env');

                try {
                    if($env == 'production' || $env == 'staging'){
                        $countFasum = DB::selectOne(
                            "SELECT *
                            FROM DAT_OP_FASUM@DBLINK_PBB_NEW A
                                WHERE (A.KD_PROPINSI || A.KD_DATI2 || A.KD_KECAMATAN || A.KD_KELURAHAN || A.KD_BLOK || A.NO_URUT || A.KD_JNS_OP) ='".$nopd."'"
                        );
                    } else {
                        $countFasum = DB::select(
                            "SELECT *
                            FROM PBB.DAT_OP_FASUM A
                                WHERE (A.KD_PROPINSI || A.KD_DATI2 || A.KD_KECAMATAN || A.KD_KELURAHAN || A.KD_BLOK || A.NO_URUT || A.KD_JNS_OP) ='".$nopd."'"
                        );
                    }

                    if (count($countFasum) > 0) {
                        $response = array(
                            'valid' => false,
                            'message' => "Objek pajak merupakan fasilitas umum"
                        );

                        return response()->json($response, 400);
                    }

                } catch (\Exception $e) {
                    $response = array(
                        'valid' => false,
                        'message' => $e->getMessage()
                    );
                    return response()->json($response);
                }

            }

            if ($isPermohonanExist && !request()->has('isEdit'))
                    throw new \Exception("Anda sudah mengajukan permohonan ".$pelayanan->nm_pelayanan_detail);

            if (!$pbbStatus)
                    throw new \Exception("Data NOP tidak ditemukan");

            if (!$pbbBayar)
                    throw new \Exception("Pembayaran NOP tidak memenuhi kriteria ".$pelayanan->nama_pergub);

            if ($pbbStatus->pelayanan_pengurangan != 0)
                    $message .= 'pelayanan permohonan pengurangan, ';

            if ($pbbStatus->angsuran != 0)
                    $message .= 'angsuran.';

            if(strlen($message) > 0)
                    throw new \Exception('Anda memiliki ' . $message);

            $response = array(
                'valid' => true,
                'message' => 'Anda berhak mendapatkan '.$pelayanan->nm_pelayanan_detail
            );

        } catch (\Exception $e) {
            $response = array(
                'valid' => false,
                'message' => $e->getMessage()
            );
        }

        return response()->json($response);
    }

    public function saveRejectedNopd(Request $request) {
        return LogKompensasiPergub60::createLog($request->nopd, $request->subPelSelected, $request->status);
    }

    public function saveRejectedNopdSalinanEsppt(Request $request) {
        return LogSalinanEsppt::createLog($request->nopd, $request->status, $request->tahun_pajak);
    }

    public function check_salinan_esppt($nopd,$tahun_pajak) {
        $response = ['valid' => true, 'message' => ""];
        $message = '';
        $pbbStatus = VwBigBookPBB::select('jumlah_tunggakan')
                ->where('kd_propinsi', substr($nopd, 0, 2))
                ->where('kd_dati2', substr($nopd, 2, 2))
                ->where('kd_kecamatan', substr($nopd, 4, 3))
                ->where('kd_kelurahan', substr($nopd, 7, 3))
                ->where('kd_blok', substr($nopd, 10, 3))
                ->where('no_urut', substr($nopd, 13, 4))
                ->where('kd_jns_op', substr($nopd, 17, 1))
                ->first();

        if(!$pbbStatus){
            $response = ['valid' => false, 'message' => $message = 'Data NOP tidak ditemukan'];
        }else if($pbbStatus->jumlah_tunggakan != 0){
            $response = ['valid' => false, 'message' => $message = 'Anda memiliki tunggakan'];
        }
        return response()->json($pbbStatus);
    }

    public function check_nopd($nopd, $tahun_pajak) {
        $response = ['valid' => true, 'message' => ""];
        $message = '';
        $CheckNopd = DB::table("V_PBB_SAL")->where('NOP',$nopd)->where('thn_pajak_sppt',$tahun_pajak)->first();
        // DB::select("SELECT * FROM VW_REF_SAL_SPPT_PBB@DBLINK_PBB_NEW WHERE ")




        // $pbbStatus = VwBigBookPBB::select('jumlah_tunggakan')
        //         ->where('kd_propinsi', substr($nopd, 0, 2))
        //         ->where('kd_dati2', substr($nopd, 2, 2))
        //         ->where('kd_kecamatan', substr($nopd, 4, 3))
        //         ->where('kd_kelurahan', substr($nopd, 7, 3))
        //         ->where('kd_blok', substr($nopd, 10, 3))
        //         ->where('no_urut', substr($nopd, 13, 4))
        //         ->where('kd_jns_op', substr($nopd, 17, 1))
        //         ->first();

        // if(!$pbbStatus){
        //     $response = ['valid' => false, 'message' => $message = 'Data NOP tidak ditemukan'];
        // }else if($pbbStatus->jumlah_tunggakan != 0){
        //     $response = ['valid' => false, 'message' => $message = 'Anda memiliki tunggakan'];
        // }
        return response()->json($CheckNopd);
    }

    public function download_dokumen_khusus($filename) {

        $data_pendukung = DB::table("TBL_D_PDKG_PELAYANAN")
        ->where('filelampiran', 'like', "%$filename%")
        ->first();
        // dd($data_pendukung->m_permohonan_id);
        if($data_pendukung) {
            $Master_pelayanan = DB::table('TBL_MASTER_PELAYANAN')
            ->where('id', $data_pendukung->idmpelayanan)
            ->first();
            // dd($Master_pelayanan);
            // dd($Mpermohonan_pelayanan);
            $id_jenis_pajak = $Master_pelayanan->jenispajak;
            // // $m_user_id = $Mpermohonan_pelayanan->m_user_id;
            $nik_npwp_kehakiman = $Master_pelayanan->entri_by;
          // }
        }

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);
        // dd($hcp);
        return $hcp->getHCPFileNew(str_replace(' ', '_',$filename), $nik_npwp_kehakiman, $id_jenis_pajak);
    }

    public function download_dokumen_khusus_reklame($filename, $idmpelayanan) {
        // return json_encode($idmpelayanan);
        $data_pendukung = DB::table("TBL_D_PDKG_PELAYANAN")
        ->where([
            ['filelampiran', 'like', "%$filename%"],
            ['idmpelayanan', '=', $idmpelayanan]
        ])
        ->first();

        if($data_pendukung) {
            $Master_pelayanan = DB::table('TBL_MASTER_PELAYANAN')
            ->where('id', $data_pendukung->idmpelayanan)
            ->first();
            $id_jenis_pajak = $Master_pelayanan->jenispajak;
            $nik_npwp_kehakiman = $Master_pelayanan->entri_by;
        }
        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);

        return $hcp->getHCPFileNew(str_replace(' ', '_',$filename), $nik_npwp_kehakiman, $id_jenis_pajak);
    }

    public function download_dokumen_hcp($filename) {

        $surat = MSurat::where('nama_file', $filename)->first();

        if (empty($surat)) {
            abort(404);
        }
        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);

        return  $hcp->getHCPFileGlobal(str_replace("HCP://", "", $surat->file_path));
    }

    public function download_dokumen_umum($nopelayanan, $filename) {

        $data_pendukung = DB::table("TBL_M_PERMOHONAN_PELAYANAN")
        ->where([
            ['nama_dokumen_sk', 'like', "%$filename%"],
            ['no_pelayanan', '=', $nopelayanan]
        ])
        ->first();

        dd($data_pendukung);
        if($data_pendukung) {
            $Master_pelayanan = DB::table('TBL_MASTER_PELAYANAN')
            ->where('id', $data_pendukung->idmpelayanan)
            ->first();
            // dd($Master_pelayanan);
            // dd($Mpermohonan_pelayanan);
            $id_jenis_pajak = $Master_pelayanan->jenispajak;
            // // $m_user_id = $Mpermohonan_pelayanan->m_user_id;
            $nik_npwp_kehakiman = $Master_pelayanan->entri_by;
          // }
        }

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);
        // dd($hcp);
        return $hcp->getHCPFileNew(str_replace(' ', '_',$filename), $nik_npwp_kehakiman, $id_jenis_pajak);
    }

    public function download_template_spop($fileName)
    {
        return response()->download(
            public_path('documents/'.$fileName)
        );
    }
}
