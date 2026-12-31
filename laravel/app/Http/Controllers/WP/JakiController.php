<?php

namespace App\Http\Controllers\wp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\HCPHelper;
use App\Model\MasterPelayanan;
use App\Model\MasterPelayananHistory;
use App\Model\Pelayanan;
use App\Model\PelayananPetugas;
use App\Model\DPelayananLaporJual;
use App\Model\DPelayananLaporJualHistory;
use App\Model\DPelayananSKPOnline;
use App\Model\DPendukungPelayanan;
use App\Model\RefParam;
use App\Model\LogLacakPermohonan;
use Session;
use Ixudra\Curl\Facades\Curl;

use App\Model\User;
use Auth, DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class JakiController extends Controller
{
    const KDJENISREF = 1;
    const KdPelayananLaporJual = 155;
    const KdPelayananSKPOnline = 157;

    public function __construct()
    {

    }

    protected function response($data = [], $status, $headers = [], $option = 0){
        return response()->json($data, $status, $headers, $option);
    }

    private function webService_filter($nik_npwp_nokehakiman){
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "http://10.15.90.192:3110/getPKBNIK/?NIKNPWP=$nik_npwp_nokehakiman",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                "cache-control: no-cache",
                "content-type: application/x-www-form-urlencoded",
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);
        $objects=json_decode($response, true);
        $status_blokir = 'TIDAK DIBLOKIR';
        $filtered = [];

        if (strlen($nik_npwp_nokehakiman) > 15 && $objects != null)  {
            $filtered = array_filter($objects, function ($var) use ($status_blokir){
                return($var['STATUS_BLOKIR'] == $status_blokir);
            });
        }

        return $filtered;
    }

    public function getDataNPWP(Request $request){
        $this->middleware('auth:web');
        //$this->middleware('auth:oauth');

        $response = Curl::to('http://10.15.90.192:8000/api/getnpwp/'.$request->npwp)
            ->returnResponseObject()
            ->get();

        if(!isset($response->error)) {
            $response = json_decode($response->content);
            $valid = isset($response->NAMA) ? true : false;
            if (!$valid) {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => true,
                    "message" => 'Data tidak dikenal',
                    "data" => []
                ], http_response_code());
            } else {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => false,
                    "message" => '',
                    "data" => [
                        'nama' => $response->NAMA,
                        'jeniswp' => $response->JENIS_WP,
                        'alamat' => $response->ALAMAT,
                        'provinsi' => $response->PROVINSI,
                        'kabkot' => $response->KABKOT,
                        'kecamatan' => $response->KECAMATAN,
                        'kelurahan' => $response->KELURAHAN,
                        'kdpos' => '',
                        'rt' => '',
                        'rw' => ''
                    ]
                ], http_response_code());
            }
        } else {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $response->error,
                "data" => []
            ], http_response_code());
        };
    }

    public function getDataNIK(Request $request){
        $this->middleware('auth:web');
        //$this->middleware('auth:oauth');

        $username  = 'pajakonline';
        $key = env('NIK_VERIFY_KEY', '');
        $nik_key = $request->nik . '' . $key;
        $password  = hash('sha256', $nik_key);
        $auth       = base64_encode($username . ':' . $password);

        $response = Curl::to('http://10.15.90.192:8000/api/getNikVerify')
            ->withHeaders([
                'Authorization: Basic ' . $auth
            ])
            ->withData(array(
                'NIK' => strtoupper($request->nik),
                'NAMA_LGKP' => strtoupper($request->nama)))
            ->post();

        if(!isset($response->error)) {
            $response = json_decode($response);

            return $this->response([
                "status" => http_response_code(),
                "error" => false,
                "data" => $response
            ], http_response_code());
        } else {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "data" => $response
            ], http_response_code());
        };
    }

    public function index(Request $request)
    {
        $this->middleware('auth:oauth');
        $user = auth('oauth')->user();
        Auth::login($user);
        return $this->jaki_pkb();
    }

    public function jaki_loadPage($page){
        $this->middleware('auth:web');
        $user = Auth::User();
        $assetKB = $this->webService_filter($user->nik_npwp_nokehakiman);

        $ref = [];
        //$ref['jnsWP'] = RefParam::select('id_param as id', 'nm_lookup as text')->whereRaw("GROUP_ID=8 and JENIS_ID=90")->where('id_param', '<>', '90008003')->where('id_param', '<>', '90008004')->get();

        $ref['jnsWP'] = [[
            'id' => '90008001',
            'id_laporjual' => '0',
            'text' => 'ORANG PRIBADI'
        ],[
            'id' => '90008002',
            'id_laporjual' => '1',
            'text' => 'BADAN'
        ]];

        $tpl = '';
        switch($page){
            case 'detailskp':
                $tpl = 'wp.jaki.jaki_detailskp';
                $pelayananId = self::KdPelayananSKPOnline;
                break;

            case 'detaillaporjual':
                $tpl = 'wp.jaki.jaki_detaillaporjual';
                $pelayananId = self::KdPelayananLaporJual;
                break;

            case 'entryskp':
                $tpl = 'wp.jaki.jaki_entryskp';
                $pelayananId = self::KdPelayananSKPOnline;
                break;

            case 'entrylaporjual':
                $tpl = 'wp.jaki.jaki_entrylaporjual';
                $pelayananId = self::KdPelayananLaporJual;
                break;
        };

        $dokPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN, a.PERSYARATANID, b.MANDATORY,
            b.LINK_DOKUMEN, b.KETERANGAN_DOKUMEN
            FROM TBL_M_PERSYARATAN a
            JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
            JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
            WHERE A.PELAYANANID = $pelayananId
            order by c.dokumenid");

        return view($tpl, compact('user', 'assetKB', 'ref', 'dokPendukung'));
    }

    public function jaki_pkb(){
        $this->middleware('auth:web');
        $user = Auth::User();

        $jnsPermohonan = Pelayanan::where('statusaktif', 1)->whereHas('persyaratans', function ($q) {
            $q->where('jenispersyaratan', self::KDJENISREF);
        })->select('pelayananid', 'pelayanan')->orderBy('pelayananid')->get();
        $assetKB = $this->webService_filter($user->nik_npwp_nokehakiman);

        return view('wp.jaki.jaki_pkb', compact('user', 'jnsPermohonan', 'assetKB'));
    }

    public function getProfilKB(){
        //$this->middleware('auth:web');
        $this->middleware('auth:oauth');

        $nopol = str_replace(" ", "", $_GET['nopol']); //nopol tanpa inisial B
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "http://10.15.90.192:3110/wrapperKendaraanByNopol/$nopol?source=PajakMobile",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                "cache-control: no-cache",
                "content-type: application/x-www-form-urlencoded",
                // "x-forwarded-for: " . explode(",", $_SERVER['HTTP_X_FORWARDED_FOR'])[0]
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $data = json_decode($response, true);
        if(isset($data['nama'])){
            $data['profil_pemilik'] = [];
            $profil_pemilik = DB::select("SELECT * FROM VW_REF_PKB
                    WHERE NOPOL = '".substr($_GET['nopol'], 1)."'");
            if(count($profil_pemilik) > 0) $data['profil_pemilik'] = $profil_pemilik[0];
        };

        return $this->response([
            "status" => http_response_code(),
            "error" => false,
            "message" => '',
            "data" => $data,
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "length" => count($data)
        ], http_response_code());
    }

    public function test123(){
        /*DB::enableQueryLog();
        $data2Del = DPendukungPelayanan::where('idmpelayanan', '530');
        $id2del = ['587', '589'];
        if(sizeof($id2del) > 0)
            $data2Del->whereIn('id', $id2del);

        //if(trim($request->jnsPendaftaran) != 'kuasa')
            $data2Del->orWhere('dokumenid', 166);

        $data2Del->get();
        foreach($data2Del as $k => $v){
            echo $v->id;
        };
        print_r(DB::getQueryLog());*/

        $strDt = '2023-2-0';
        $dt = strtotime($strDt);
        echo date("Y-m-d H:i:s", $dt);

    }

    public function getDataSKPOnline(){
        $this->middleware('auth:web');
        $user = Auth::User();
        $nik = $user->nik_npwp_nokehakiman;

        DB::enableQueryLog();

        $data = DB::table('TBL_D_PELAYANAN_SKPONLINE a')
                      ->join('TBL_MASTER_PELAYANAN b', 'a.MASTERPELAYANANID', '=', 'b.ID')
                      ->leftJoin('TBL_REF_STS_PELAYANAN c', 'b.STATUS', '=', 'c.id')
                      ->leftJoin('TBL_REF_JENIS_PAJAK d', 'b.JENISPAJAK', '=', 'd.JENISPAJAKID');
        try{
            $whereID = " 1 = 1 "; $whereFind = "1 = 1";
            if(isset($_GET['id'])){
                if(!empty($_GET['id'])){
                    $whereID = "a.id = '".$_GET['id']."'";
                };

                $objects = $this->webService_filter($nik);

                $data = $data->selectRaw("a.id, UPPER(a.nama_wp) nama_wp, UPPER(b.nop) nopol_wp,
                        c.keterangan status, c.id status_id, d.jenispajak, a.masa_pajak_wp, a.masterpelayananid,
                        a.jeniskuasa, a.jeniswp, a.niknpwp_kuasa, a.nama_kuasa, a.alamat_kuasa, a.blok_kuasa,
                        a.rt_kuasa, a.rw_kuasa,
                        TO_CHAR(a.tglpermohonan,'DD FMMONTH YYYY','nls_date_language = INDONESIAN') tgl_permohonan,
                        a.provinsi_kuasa, a.kabkota_kuasa, a.kecamatan_kuasa, a.kelurahan_kuasa, a.no_telp_kuasa,
                        a.email_kuasa, a.niknpwp_wp, a.nama_wp, a.alamat_wp, a.blok_wp, a.rt_wp, a.rw_wp,
                        a.provinsi_wp, a.kabkota_wp, a.kecamatan_wp, a.kelurahan_wp, a.no_telp_wp,
                        a.email_wp, a.kode");

                $countAllResults = DB::table('TBL_D_PELAYANAN_SKPONLINE a')
                      ->whereRaw($whereID)
                      ->join('TBL_MASTER_PELAYANAN b', 'a.MASTERPELAYANANID', '=', 'b.ID');

            } else {
                if(isset($_GET['findByKey'])){
                    if(!empty($_GET['findByKey'])){
                        $whereFind = "(
                            regexp_like(LOWER(a.nama_wp), '".trim(strtolower($_GET['findByKey']))."', 'i')
                            OR regexp_like(LOWER(b.nop), '".trim(strtolower($_GET['findByKey']))."', 'i')
                        )";
                    };
                };

                $data = $data->selectRaw("a.id, UPPER(a.nama_wp) nama_wp, UPPER(b.nop) nopol_wp, a.niknpwp_wp,
                        c.keterangan status, b.STATUS status_id, b.keterangan, a.masterpelayananid,
                        TO_CHAR(a.tglpermohonan,'DD FMMONTH YYYY','nls_date_language = INDONESIAN') tgl_permohonan,
                        TO_CHAR(a.tglsubmit,'DD FMMONTH YYYY','nls_date_language = INDONESIAN') tgl_update")
                        ->whereRaw("a.niknpwp_wp = '$nik' OR a.USERID = '$user->userid'");

                $countAllResults = DB::table('TBL_D_PELAYANAN_SKPONLINE a')
                      ->whereRaw("a.niknpwp_wp = '$nik' OR a.USERID = '$user->user_id'")
                      ->join('TBL_MASTER_PELAYANAN b', 'a.MASTERPELAYANANID', '=', 'b.ID');

                if(isset($_GET['page'])){
                    $limit = $_GET['lengthPerPage'];
                    $offset = ($_GET['lengthPerPage']*$_GET['page'])-$_GET['lengthPerPage'];

                    $data = $data->limit($limit)->offset($offset);
                };

                if(isset($_GET['ordBy'])){
                    if(!empty($_GET['ordBy'])){
                        $data = $data->orderByRaw($_GET['ordBy'].' '.$_GET['ordType']);
                    };
                };
            };

            $data = $data->whereRaw($whereFind)->whereRaw($whereID)->get();
            if($data && isset($_GET['id'])){
                $assetKB = $this->webService_filter($nik);
                if($assetKB){
                    foreach($data as $k => $v){
                        $nop1 = trim(str_replace(' ', '', $v->nopol_wp));
                        foreach($assetKB as $kk => $vv){
                            $nop2 = substr(trim(str_replace(' ', '', $vv['NOPD'])), 1);
                            if($nop1 == $nop2){
                                $data[$k]->milik_ke = $vv['KEPEMILIKAN_KE'];
                                $data[$k]->nopd = $vv['NOPD'];
                                $data[$k]->thn_rakit = $vv['TAHUN_BUAT'];
                                $data[$k]->nilai = $vv['NILAI_JUAL'];
                                $data[$k]->sts_blokir = $vv['STATUS_BLOKIR'];
                                $data[$k]->masa_berlaku_pajak = $vv['MASA_PAJAK'];
                            }
                        }
                    }
                };

                foreach($data as $k => $v){
                    $docs = DB::select("SELECT a.id, a.filetype, c.DOKUMEN, a.filelampiran, a.dokumenid
                        FROM TBL_D_PDKG_PELAYANAN a
                        JOIN TBL_M_DOKUMEN c ON a.DOKUMENID = c.DOKUMENID
                        WHERE a.IDMPELAYANAN = ".$v->masterpelayananid."
                        order by c.dokumenid");

                    foreach($docs as $kk => $vv){
                        $data[$k]->pendukung[] = array(
                            'id' => $vv->id,
                            'dokumenid' => $vv->dokumenid,
                            'filetype' => $vv->filetype,
                            'dokumen' => $vv->dokumen,
                            'img_data' => $v->niknpwp_wp."depepe/1/".$vv->filelampiran,
                            'img_name' => $vv->filelampiran
                        );
                    };
                };
            };

            foreach($data as $k => $v){
                if(in_array($v->status_id, [3, 4, 5])){
                    $data[$k]->catatan_petugas = PelayananPetugas::where('idnopelayanan', $v->masterpelayananid)->orderBy('id', 'desc')->first();
                    $data[$k]->img_data = $v->niknpwp_wp."depepe/1/".$v->catatan_petugas['keterangan'];
                };
            };

            if(isset($_GET['template'])){
                if($_GET['template']){
                    $pelayananId = 'skponline';
                    return view('wp.jaki.jaki_records', compact('pelayananId', 'data'));
                };
            };

            $countAllResults = $countAllResults->count();

            return $this->response([
                "status" => http_response_code(),
                "error" => false,
                "message" => '',
                "data" => $data,
                "sql" => DB::getQueryLog(),
                "recordsTotal" => count($data),
                "recordsFiltered" => $countAllResults,
                "length" => count($data)
            ], http_response_code());
        } catch(\Illuminate\Database\QueryException $e){
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $e->getMessage(),
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ], http_response_code());
        };
    }

    private function getHCPConfig(){
        return new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);
    }

    private function uploadFile($file, $fileNm){
        $hcp = $this->getHCPConfig();
        return $hcp->uploadHCPFile($file, $fileNm);
    }

    function downloadFile(){
        $hcp = $this->getHCPConfig();
        $imgData = $hcp->getHCPFile($_GET['fileNm']);
        if (!empty($imgData) && strlen($imgData) > 500) {
            return $imgData;
        };
    }

    function downloadFileSKP(){
        $niknpwp_wp = $_GET['niknpwp'];
        $filename = $_GET['fileNm'];

        $hcp = $this->getHCPConfig();
        $imgData = $hcp->getHCPFileNewSKP($niknpwp_wp.'depepe', $filename);
        if (!empty($imgData) && strlen($imgData) > 500) {
            return $imgData;
        };
    }

    function downloadFileEncode(){
        $hcp = $this->getHCPConfig();
        $imgData = $hcp->getHCPFile($_GET['fileNm']);
        $dataType = $this->getDataType($_GET['fileNm']);
        if (!empty($imgData) && strlen($imgData) > 500) {
            return $this->response([
                "status" => http_response_code(),
                "error" => false,
                "message" => 'File berhasil dibaca',
                "data_type" => $dataType,
                "data" => base64_encode($imgData)
            ], http_response_code());

            // return base64_encode($imgData);
        } else {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => 'File gagal dibaca',
                "data_type" => $dataType,
                "data" => ''
            ], http_response_code());
        };

    }

    function getContenType($filename) {
        switch($filename) {
            case stripos(strtolower($filename), '.jpg') !== false:
            case stripos(strtolower($filename), '.jpeg') !== false:
                return "Content-Type: image/jpeg";
            case stripos(strtolower($filename), '.png') !== false:
                return "Content-Type: image/png";
            case stripos(strtolower($filename), '.xls') !== false:
                return "Content-Type: application/vnd.ms-excel";
            case stripos(strtolower($filename), '.xlsx') !== false:
                return "Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet";
            case stripos(strtolower($filename), '.rar') !== false:
                return "Content-Type: application/vnd.rar";
            case stripos(strtolower($filename), '.zip') !== false:
                return "Content-Type: application/zip";
            default:
                return "Content-Type: application/pdf";
        }
    }

    function downloadPajakOnlineFile_old(){
        //$_GET['fileNm'] = substr($_GET['fileNm'], 1); //awg (khusus utk lokal)
        $filename = $_GET['fileNm'];
        // $filename = 'gambar.png';
        if (file_exists($filename)) {
            header($_SERVER["SERVER_PROTOCOL"] . " 200 OK");
            header("Cache-Control: public"); // needed for internet explorer
            header("Content-Type: application/zip");
            header("Content-Transfer-Encoding: Binary");
            header("Content-Length:".filesize($filename));
            header("Content-Disposition: attachment; filename=".$filename);
            readfile($filename);
        };
    }

    function downloadPajakOnlineFile(){
        $urlfile = $_GET['urlFile'];
        $filename = $_GET['fileNm'];

        // $filename = 'gambar.png';
        if (file_exists($urlfile )) {
            header($_SERVER["SERVER_PROTOCOL"] . " 200 OK");
            header("Cache-Control: public"); // needed for internet explorer
            header("Content-Type: application/zip");
            header("Content-Transfer-Encoding: Binary");
            header("Content-Length:".filesize($urlfile ));
            header("Content-Disposition: attachment; filename=".$filename);
            readfile($urlfile );
        };
    }

    public function saveDataSKPOnline(Request $request){
        $this->middleware('auth:web');
        $user = Auth::User();

        if($request->editMode == 'false'){ //add new
            $masterPelayanan = new MasterPelayanan;
            $masterPelayanan->id_pelayanan = self::KdPelayananSKPOnline; //id nya pelayanan skp online
            $masterPelayanan->jenispermohonan = 'SKP';
            $masterPelayanan->jenispajak = 1;
            $noPol = str_replace(' ', "", trim($request->noPol));
            $noPol = str_replace('.', "", $noPol);
            $noPol = str_replace('_', "", $noPol);
            if(strtoupper(substr($noPol, 0, 1)) == 'B') $noPol = substr($noPol, 1);
            $masterPelayanan->nop =  $noPol;
            $masterPelayanan->entri_by =  $user->nik_npwp_nokehakiman;
            $masterPelayanan->status =  2;
        } else {
            $masterPelayanan = MasterPelayanan::find($request->masterpelayananid);
            //untuk status 3 (ditolak), jika di resubmit akan kembali menjadi 2;
            if($request->status_id == 3) $masterPelayanan->status =  2;
        };

        //cek masa pajak nomor kendaraan
        $respCekNopol = $this->_getKendaraanByNopol($noPol);
        $respNopol = [
            'status' => 'NOPOL tidak ditemukan',
            'pkblama' => false
        ] ;
        Log::info('cek masa pajak kendaraan');
        Log::info($respCekNopol);
        $status_cek_nopol = false;
        if (!$respCekNopol) {
            $respNopol['status'] = 'NOPOL tidak ditemukan!!';
            $respNopol['pkblama'] = false;
            $status_cek_nopol = false;
        } else {
            if (strpos($respCekNopol['status'], 'TIDAK DITEMUKAN')) {
                $respNopol['status'] = 'NOPOL tidak ditemukan!!';
                $respNopol['pkblama'] = false;
            }else if ($respCekNopol['status'] != "trim($request->noPol) TIDAK DITEMUKAN" && !strpos($respCekNopol['status'], "BLOKIR") && !strpos($respCekNopol['status'], "DIJUAL")) {
                $mpajak = $respCekNopol['pkblama'];
                if ( date("Y-m-d", strtotime(date("Y-m-d", strtotime($mpajak)) . " + 1 year")) < date('Y-m-d') ) {
                    $respNopol['pkblama'] = true;
                    $respNopol['status'] = 'Silahkan lanjutkan pendaftaran SKP dengan klik tombol FORMULIR SKP pada bagian pojok kanan bawah.';
                    $status_cek_nopol = true;
                } else{
                    $respNopol['pkblama'] = false;
                    $respNopol['status'] = 'Pendaftaran SKP tidak dapat dilanjutkan karena jatuh tempo kurang dari 1 tahun';
                }
            } elseif($respCekNopol['status'] == "NOPOL DIBLOKIR POLISI"){
                $respNopol['status'] = 'NOPOL diblokir Polisi!!';
                $respNopol['pkblama'] = false;
            } elseif($respCekNopol['status'] == "NOPOL SUDAH DIJUAL"){
                $respNopol['status'] = 'NOPOL sudah dijual!!';
                $respNopol['pkblama'] = false;
            } else {
                $respNopol['status'] = 'NOPOL tidak ditemukan!!';
                $respNopol['pkblama'] = false;
            }
        }

        if (!$status_cek_nopol) {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $respNopol['status'],
                "data" => $respCekNopol,
                "recordsTotal" => 1,
                "recordsFiltered" => 1,
                "length" => 1
            ], http_response_code());
        }

        return 'error';

        if($masterPelayanan->save()){
            if($request->editMode == 'false'){ //add new
                $dPelayananskp = new DPelayananSKPOnline;

                $dPelayananskp->masterpelayananid = $masterPelayanan->id;
                $dPelayananskp->nopol_wp = $noPol;
                $dPelayananskp->masa_pajak_wp = trim($request->masaPajak);
                $dPelayananskp->tglpermohonan = date('Y-m-d H:i:s');
                $dPelayananskp->device_id = 'Jaki';
                $dPelayananskp->userid = $user->userid;
            } else {
                $dPelayananskp = DPelayananSKPOnline::find($request->id);
            };

            $dPelayananskp->tglsubmit = date('Y-m-d H:i:s');

            $dokPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN, A.PERSYARATANID
                    FROM TBL_M_PERSYARATAN a
                    JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
                    JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
                    WHERE A.PELAYANANID = ".self::KdPelayananSKPOnline."
                    order by c.dokumenid");

            $jnsPajak = '1'; //SKP
            $folder = trim($request->niknpwpPemohon).'depepe/'.$jnsPajak;
            $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
            $dest = $pajakonlinefiles.'/'.$folder;
            $upTime = date('YmdHis');
            $hcp = $this->getHCPConfig();

            $extDocs = DPendukungPelayanan::where('idmpelayanan', $masterPelayanan->id)->orderBy('filelampiran', 'desc')->get();
            $id2edit = '';
            foreach($dokPendukung as $k => $v){
                if($request->hasFile('file_'.$v->dokumenid)){
                    $doc = $request->file('file_'.$v->dokumenid);
                    $dokNm = str_replace('/', '_', $v->dokumen);
                    $dokNm = str_replace(' ', '_', $dokNm);
                    $fileNm = 'SKP_JAKI_'.$dokNm.'_'.$upTime.'_'.$masterPelayanan->id.'.'.$doc->getClientOriginalExtension();

                    if($doc->isValid()){
                        $msg = $hcp->uploadHCPFileNewSKP($doc, $fileNm, trim($request->niknpwpPemohon), $jnsPajak);
                        if(!$msg['error']){
                            $id2edit = '';
                            foreach($extDocs as $kk => $vv){
                                if($vv->dokumenid == $v->dokumenid){
                                    $hcp->deleteHCPFileSKP($request->niknpwpPemohon.'depepe', $vv->filelampiran);
                                    $id2edit = $vv->id;
                                    break;
                                };
                            };

                            if(empty($id2edit)){
                                $dPendukung = new DPendukungPelayanan;
                                $dPendukung->idmpelayanan = $masterPelayanan->id;
                                $dPendukung->dokumenid = $v->dokumenid;
                                $dPendukung->filelampiran = $fileNm;
                                $dPendukung->filetype = $doc->getClientOriginalExtension();
                            } else {
                                $dPendukung = DPendukungPelayanan::find($id2edit);
                                $dPendukung->filelampiran = $fileNm;
                                $dPendukung->filetype = $doc->getClientOriginalExtension();
                            };
                            $dPendukung->save();
                        };
                    };
                };
            };

            //membersihkan data pendukung ganda (jika ada)
            $lastDocId = ''; $id2del = [];
            foreach($extDocs as $k => $v){
                if($lastDocId != $v->dokumenid){
                    $lastDocId = $v->dokumenid;
                } else $id2del[] = $v->id;
            };

            $data2Del = DPendukungPelayanan::whereIn('id', $id2del);
            if(trim($request->jnsPendaftaran) != 'kuasa')
                $data2Del->orWhere('dokumenid', 169);

            $data2Del->get();
            foreach($data2Del as $k => $v){
                $hcp->deleteHCPFileSKP($request->niknpwpPemohon.'depepe', $v->filelampiran);
            };
            $data2Del->delete();

            $dPelayananskp->jeniswp = trim($request->jnsWPPemohon);
            $dPelayananskp->niknpwp_wp = trim($request->niknpwpPemohon);
            $dPelayananskp->nama_wp = trim($request->namaPemohon);
            $dPelayananskp->alamat_wp = trim($request->alamatPemohon);
            $dPelayananskp->blok_wp = trim($request->blokPemohon);
            $dPelayananskp->rt_wp = trim($request->rtPemohon);
            $dPelayananskp->rw_wp = trim($request->rwPemohon);
            $dPelayananskp->provinsi_wp = trim($request->provPemohon_txt);
            $dPelayananskp->kabkota_wp = trim($request->kabPemohon_txt);
            $dPelayananskp->kecamatan_wp = trim($request->kecPemohon_txt);
            $dPelayananskp->kelurahan_wp = trim($request->kelPemohon_txt);
            $dPelayananskp->no_telp_wp = trim($request->telpPemohon);
            $dPelayananskp->email_wp = trim($request->emailPemohon);

            if(trim($request->jnsPendaftaran) == 'kuasa'){
                $dPelayananskp->jeniskuasa = trim($request->jnsWPKuasa);
                $dPelayananskp->niknpwp_kuasa = trim($request->niknpwpKuasa);
                $dPelayananskp->nama_kuasa = trim($request->namaKuasa);
                $dPelayananskp->alamat_kuasa = trim($request->alamatKuasa);
                $dPelayananskp->blok_kuasa = trim($request->blokKuasa);
                $dPelayananskp->rt_kuasa = trim($request->rtKuasa);
                $dPelayananskp->rw_kuasa = trim($request->rwKuasa);
                $dPelayananskp->provinsi_kuasa = trim($request->provKuasa);
                $dPelayananskp->kabkota_kuasa = trim($request->kabKuasa);
                $dPelayananskp->kecamatan_kuasa = trim($request->kecKuasa);
                $dPelayananskp->kelurahan_kuasa = trim($request->kelKuasa);
                $dPelayananskp->no_telp_kuasa = trim($request->telpKuasa);
                $dPelayananskp->email_kuasa = trim($request->emailKuasa);
            } else {
                if($request->editMode == 'true'){
                    $dPelayananskp->jeniskuasa = null;
                    $dPelayananskp->niknpwp_kuasa = null;
                    $dPelayananskp->nama_kuasa = null;
                    $dPelayananskp->alamat_kuasa = null;
                    $dPelayananskp->blok_kuasa = null;
                    $dPelayananskp->rt_kuasa = null;
                    $dPelayananskp->rw_kuasa = null;
                    $dPelayananskp->provinsi_kuasa = null;
                    $dPelayananskp->kabkota_kuasa = null;
                    $dPelayananskp->kecamatan_kuasa = null;
                    $dPelayananskp->kelurahan_kuasa = null;
                    $dPelayananskp->no_telp_kuasa = null;
                    $dPelayananskp->email_kuasa = null;
                };
            };

            $dPelayananskp->kode = $request->provPemohon.$request->kabPemohon.$request->kecPemohon.$request->kelPemohon;

            $dPelayananskp->save();

            return $this->response([
                "status" => http_response_code(),
                "error" => false,
                "message" => 'Data pelayanan berhasil disimpan!',
                "data" => [], //$masterPelayanan,
                //"data2Del" => $data2Del,
                "recordsTotal" => 1,
                "recordsFiltered" => 1,
                "length" => 1
            ], http_response_code());
        } else {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => 'Data pelayanan gagal disimpan!',
                "data" => $masterPelayanan,
                "recordsTotal" => 1,
                "recordsFiltered" => 1,
                "length" => 1
            ], http_response_code());
        };
    }

    public function deleteDataSKPOnline(Request $request){
        $this->middleware('auth:web');
        $user = Auth::User();

        // Object utk delete db
        $dtPelayanan = DPelayananSKPOnline::find($request->id);
        $mrPelayanan = MasterPelayanan::find($dtPelayanan->masterpelayananid);
        $pdPelayanan = DPendukungPelayanan::where('idmpelayanan', $dtPelayanan->masterpelayananid);

        // Buffer data sebelum dihapus utk looping hapus HCP
        $pdPelayanan_hcp = $pdPelayanan->get();
        $hcp = $this->getHCPConfig();

        if($pdPelayanan->delete()){
            if($mrPelayanan->delete()){
                if($dtPelayanan->delete()){
                    foreach($pdPelayanan_hcp as $k => $v){
                        $hcp->deleteHCPFileSKP($request->niknpwp_wp.'depepe', $v->filelampiran);
                    };

                    return $this->response([
                        "status" => http_response_code(),
                        "error" => false,
                        "message" => 'Data pelayanan SKP online '.$request->nopolSKP.' berhasil dihapus!',
                        "data" => [], //$masterPelayanan,
                        "recordsTotal" => 1,
                        "recordsFiltered" => 1,
                        "length" => 1
                    ], http_response_code());
                } else {
                    return $this->response([
                        "status" => http_response_code(),
                        "error" => true,
                        "message" => 'Gagal menghapus data pelayanan SKP online '.$request->nopolSKP.'!',
                        "data" => $masterPelayanan,
                        "recordsTotal" => 1,
                        "recordsFiltered" => 1,
                        "length" => 1
                    ], http_response_code());
                };
            } else {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => true,
                    "message" => 'Gagal menghapus data pelayanan SKP online '.$request->nopolSKP.'!',
                    "data" => $masterPelayanan,
                    "recordsTotal" => 1,
                    "recordsFiltered" => 1,
                    "length" => 1
                ], http_response_code());
            };
        } else {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => 'Gagal menghapus data pelayanan SKP online '.$request->nopolSKP.'!',
                "data" => $masterPelayanan,
                "recordsTotal" => 1,
                "recordsFiltered" => 1,
                "length" => 1
            ], http_response_code());
        };
    }


    public function getDataLaporJual(){
        $this->middleware('auth:web');
        $user = Auth::User();
        $nik = $user->nik_npwp_nokehakiman;

        DB::enableQueryLog();

        $data = DB::table('TBL_D_PELAYANAN_LAPORJUAL a')
                      ->join('TBL_MASTER_PELAYANAN b', 'a.MASTERPELAYANANID', '=', 'b.ID')
                      ->leftJoin('TBL_REF_STS_PELAYANAN c', 'b.STATUS', '=', 'c.id')
                      ->leftJoin('TBL_REF_JENIS_PAJAK d', 'b.JENISPAJAK', '=', 'd.JENISPAJAKID');
        try{
            $whereID = " 1 = 1 "; $whereFind = "1 = 1";
            if(isset($_GET['id'])){
                if(!empty($_GET['id'])){
                    $whereID = "a.id = '".$_GET['id']."'";
                };

                $objects = $this->webService_filter($nik);

                $data = $data->selectRaw("a.id, UPPER(a.nama_pembeli) nama_pembeli, UPPER(a.nopol) nopol,
                        c.keterangan ket_status, b.status, c.id status_id, a.kode, a.masterpelayananid,
                        TO_CHAR(a.tgl_penyerahan,'DD/MM/YYYY') tgl_penyerahan,
                        TO_CHAR(a.tglpermohonan,'DD FMMONTH YYYY','nls_date_language = INDONESIAN') tgl_permohonan,
                        a.masterPelayananid, a.niknpwp_pelapor, a.nama_pelapor, a.alamat_pelapor, a.rt_pelapor,
                        a.rw_pelapor, a.kel_pelapor, a.kec_pelapor, a.dati2_pelapor, a.prov_pelapor,
                        a.jeniswp_pembeli, a.niknpwp_pembeli, a.nama_pembeli, a.alamat_pembeli, a.rt_pembeli,
                        a.rw_pembeli, a.kel_pembeli, a.kec_pembeli, a.dati2_pembeli, a.prov_pembeli,
                        a.thnbuatkbm, a.merekkbm, a.typekbm, a.ponsel_pembeli");
            } else {
                if(isset($_GET['findByKey'])){
                    if(!empty($_GET['findByKey'])){
                        $whereFind = "(
                            regexp_like(LOWER(a.nama_pembeli), '".trim(strtolower($_GET['findByKey']))."', 'i')
                            OR regexp_like(LOWER(b.nopol), '".trim(strtolower($_GET['findByKey']))."', 'i')
                        )";
                    };
                };

                $data = $data->selectRaw("a.id, UPPER(a.nama_pembeli) nama_pembeli, UPPER(a.nopol) nopol,
                        c.keterangan ket_status, b.status status_id, a.masterpelayananid,
                        TO_CHAR(a.tgl_penyerahan,'DD FMMONTH YYYY','nls_date_language = INDONESIAN') tgl_penyerahan,
                        TO_CHAR(a.tglpermohonan,'DD FMMONTH YYYY','nls_date_language = INDONESIAN') tgl_permohonan,
                        TO_CHAR(a.tglsubmit,'DD FMMONTH YYYY','nls_date_language = INDONESIAN') tgl_update")
                        ->whereRaw("a.niknpwp_pelapor = '$nik'");

                if(isset($_GET['page'])){
                    $limit = $_GET['lengthPerPage'];
                    $offset = ($_GET['lengthPerPage']*$_GET['page'])-$_GET['lengthPerPage'];

                    $data = $data->limit($limit)->offset($offset);
                };

                if(isset($_GET['ordBy'])){
                    if(!empty($_GET['ordBy'])){
                        $data = $data->orderByRaw($_GET['ordBy'].' '.$_GET['ordType']);
                    };
                };
            };

            $assetKB = $this->webService_filter($nik);
            foreach($assetKB as $k => $v){
                $assetKB[$k]['id'] = null;
                $assetKB[$k]['masterpelayananid'] = null;
                $assetKB[$k]['nama_pembeli'] = '-';
                $assetKB[$k]['nopol'] = substr(trim(str_replace(' ', '', $v['NOPD'])), 1);
                $assetKB[$k]['ket_status'] = null;
                $assetKB[$k]['status'] = null;
                $assetKB[$k]['tgl_penyerahan'] = '-';
                $assetKB[$k]['tgl_permohonan'] = '-';
            };

            $data = $data->whereRaw($whereFind)->whereRaw($whereID)->get();
            if($data){
                if($assetKB){
                    foreach($assetKB as $k => $v){
                        foreach($data as $kk => $vv){
                            $nopol = substr(trim(str_replace(' ', '', $v['NOPD'])), 1);
                            if($nopol == $vv->nopol){
                                $assetKB[$k]['id'] = $vv->id;
                                $assetKB[$k]['masterpelayananid'] = $vv->masterpelayananid;
                                $assetKB[$k]['nama_pembeli'] = $vv->nama_pembeli;
                                $assetKB[$k]['nopol'] = $vv->nopol;
                                $assetKB[$k]['ket_status'] = $vv->ket_status;
                                $assetKB[$k]['status'] = $vv->status_id;
                                $assetKB[$k]['tgl_penyerahan'] = $vv->tgl_penyerahan;
                                $assetKB[$k]['tgl_permohonan'] = $vv->tgl_permohonan;
                            };
                        };
                    };
                };

                if(isset($_GET['id'])){
                    foreach($data as $k => $v){
                        $docs = DB::select("SELECT a.id, a.filetype, c.DOKUMEN, a.filelampiran, a.dokumenid
                            FROM TBL_D_PDKG_PELAYANAN a
                            JOIN TBL_M_DOKUMEN c ON a.DOKUMENID = c.DOKUMENID
                            WHERE a.IDMPELAYANAN = ".$v->masterpelayananid."
                            order by c.dokumenid");

                        $root = config('bprd.pajakonlinefiles');
                        //$root = 'pajakonlinefiles'; //AWG test lokal
                        foreach($docs as $kk => $vv){
                            $data[$k]->pendukung[] = array(
                                'id' => $vv->id,
                                'dokumenid' => $vv->dokumenid,
                                'filetype' => $vv->filetype,
                                'dokumen' => $vv->dokumen,
                                'img_data' => $root.'/Data-Wajib-Pajak/'.$v->niknpwp_pelapor."depepe/".$vv->filelampiran,
                                'img_name' => $vv->filelampiran
                            );
                        };
                    };
                };
            };

            foreach($data as $k => $v){
                // print_r('v[status] : '.$v->status_id);
                if($v->status_id == 3){
                    $assetKB[$k]['catatan_petugas'] = PelayananPetugas::where('idnopelayanan', $v->masterpelayananid)->orderBy('id', 'desc')->first();
                    // $assetKB[$k]->catatan_petugas = PelayananPetugas::where('idnopelayanan', $v['masterpelayananid'])->orderBy('id', 'desc')->first();
                };
            };
// die();
            if(isset($_GET['template'])){
                if($_GET['template']){
                    $pelayananId = 'laporjual';
                    return view('wp.jaki.jaki_records', compact('pelayananId', 'assetKB'));
                };
            };

            return $this->response([
                "status" => http_response_code(),
                "error" => false,
                "message" => '',
                "data" => $data,
                "recordsTotal" => count($data),
                "recordsFiltered" => count($data),
                //"sql" => DB::getQueryLog(),
                "length" => count($data)
            ], http_response_code());
        } catch(\Illuminate\Database\QueryException $e){
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $e->getMessage(),
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ], http_response_code());
        };
    }

    public function saveDataLaporJual(Request $request){
        $this->middleware('auth:web');
        $user = Auth::User();

        if($request->editMode == 'false'){ //add new
            $masterPelayanan = new MasterPelayanan;
            $masterPelayanan->id_pelayanan = self::KdPelayananLaporJual;
            $masterPelayanan->jenispermohonan = 'LAPOR JUAL';
            $masterPelayanan->jenispajak = 1;
            $noPol = str_replace(' ', "", trim($request->noPol));
            $noPol = str_replace('.', "", $noPol);
            $noPol = str_replace('_', "", $noPol);
            if(strtoupper(substr($noPol, 0, 1)) == 'B') $noPol = substr($noPol, 1);
            $masterPelayanan->nop =  $noPol;
            $masterPelayanan->entri_by =  $user->nik_npwp_nokehakiman;
            $masterPelayanan->status =  2;
        } else {
            $masterPelayanan = MasterPelayanan::find($request->masterpelayananid);
            //untuk status 3 (ditolak), jika di resubmit akan kembali menjadi 2;
            if($request->status == 3) $masterPelayanan->status =  2;
        };

        if($masterPelayanan->save()){
            if($request->editMode == 'false'){ //add new
                $dPelayanan = new DPelayananLaporJual;

                $dPelayanan->nopol = $noPol;
                $dPelayanan->thnbuatkbm = $request->thnBuat;
                $dPelayanan->merekkbm = $request->merek;
                $dPelayanan->typekbm = $request->type;
                $dPelayanan->tglpermohonan = date('Y-m-d H:i:s');
            } else {
                $dPelayanan = DPelayananLaporJual::find($request->id);
            };

            $dPelayanan->tglsubmit = date('Y-m-d H:i:s');

            $dPelayanan->masterpelayananid = $masterPelayanan->id;
            $dPelayanan->niknpwp_pelapor = $request->niknpwpPemohon;
            $dPelayanan->nama_pelapor = $request->namaPemohon;
            $dPelayanan->alamat_pelapor = $request->alamatPemohon;
            $dPelayanan->rt_pelapor = $request->rtPemohon;
            $dPelayanan->rw_pelapor = $request->rwPemohon;
            $dPelayanan->kel_pelapor = $request->kelPemohon_txt;
            $dPelayanan->kec_pelapor = $request->kecPemohon_txt;
            $dPelayanan->dati2_pelapor = $request->kabPemohon_txt;
            $dPelayanan->prov_pelapor = $request->provPemohon_txt;
            $dPelayanan->kode = $request->provPemohon.$request->kabPemohon.$request->kecPemohon.$request->kelPemohon;
            $dPelayanan->jeniswp_pembeli = trim($request->jnsWPPembeli);
            $dPelayanan->niknpwp_pembeli = $request->niknpwpPembeli;
            $dPelayanan->nama_pembeli = $request->namaPembeli;
            $dPelayanan->alamat_pembeli = $request->alamatPembeli;
            $dPelayanan->rt_pembeli = $request->rtPembeli;
            $dPelayanan->rw_pembeli = $request->rwPembeli;
            $dPelayanan->kel_pembeli = $request->kelPembeli;
            $dPelayanan->kec_pembeli = $request->kecPembeli;
            $dPelayanan->dati2_pembeli = $request->kabPembeli;
            $dPelayanan->prov_pembeli = $request->provPembeli;
            $dtArr = explode('/', trim($request->tgl_penyerahan));
            $mkTglPenyerahan = mktime(0, 0, 0, $dtArr[1], $dtArr[0], $dtArr[2]);
            $dPelayanan->tgl_penyerahan = date('Y-m-d H:i:s', $mkTglPenyerahan);
            $dPelayanan->ponsel_pembeli = $request->telpPembeli;
            $dPelayanan->device_id = 'Jaki';


            $dokPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN, A.PERSYARATANID
                    FROM TBL_M_PERSYARATAN a
                    JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
                    JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
                    WHERE A.PELAYANANID = ".self::KdPelayananLaporJual."
                    order by c.dokumenid");
            $upTime = date('YmdHis');

            $extDocs = DPendukungPelayanan::where('idmpelayanan', $masterPelayanan->id)->get();
            $id2edit = '';
            foreach($dokPendukung as $k => $v){
                if($request->hasFile('file_'.$v->dokumenid)){
                    $doc = $request->file('file_'.$v->dokumenid);
                    $dokNm = str_replace('/', '_', $v->dokumen);
                    $dokNm = str_replace(' ', '_', $dokNm);
                    $fileNm = 'LAPORJUAL_JAKI_'.$dokNm.'_'.$upTime.'_'.$masterPelayanan->id.'.'.$doc->getClientOriginalExtension();
                    $dest = config('bprd.pajakonlinefiles').'/Data-Wajib-Pajak/'.trim($request->niknpwpPemohon).'depepe';
                    //$dest = 'pajakonlinefiles/Data-Wajib-Pajak/'.trim($request->niknpwpPemohon).'depepe'; //AWG test lokal

                    if($doc->isValid()){
                        if (!file_exists($dest)) {
                            mkdir($dest, 0755, true);
                        };

                        if($doc->move($dest, $fileNm)){
                            $id2edit = '';
                            foreach($extDocs as $kk => $vv){
                                if($vv->dokumenid == $v->dokumenid){
                                    if(file_exists($dest.'/'.$vv->filelampiran)){
                                        unlink($dest.'/'.$vv->filelampiran);
                                    };
                                    $id2edit = $vv->id;
                                    break;
                                };
                            };

                            if(empty($id2edit)){
                                $dPendukung = new DPendukungPelayanan;
                                $dPendukung->idmpelayanan = $masterPelayanan->id;
                                $dPendukung->dokumenid = $v->dokumenid;
                                $dPendukung->filelampiran = $fileNm;
                                $dPendukung->filetype = $doc->getClientOriginalExtension();
                            } else {
                                $dPendukung = DPendukungPelayanan::find($id2edit);
                                $dPendukung->filelampiran = $fileNm;
                                $dPendukung->filetype = $doc->getClientOriginalExtension();
                            };
                            $dPendukung->save();
                        };
                    };
                };
            };
            $dPelayanan->save();

            return $this->response([
                "status" => http_response_code(),
                "error" => false,
                "message" => 'Data pelayanan berhasil disimpan!',
                "data" => [], //$masterPelayanan,
                "recordsTotal" => 1,
                "recordsFiltered" => 1,
                "length" => 1
            ], http_response_code());
        } else {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => 'Data pelayanan gagal disimpan!',
                "data" => $masterPelayanan,
                "recordsTotal" => 1,
                "recordsFiltered" => 1,
                "length" => 1
            ], http_response_code());
        };
    }

    public function deleteDataLaporJual(Request $request){
        $this->middleware('auth:web');
        $user = Auth::User();

        $dtPelayanan = DPelayananLaporJual::find($request->id);
        $mrPelayanan = MasterPelayanan::find($dtPelayanan->masterpelayananid);
        $pdPelayanan = DPendukungPelayanan::where('idmpelayanan', $dtPelayanan->masterpelayananid);
        $fileNm = [];
        foreach($pdPelayanan as $k => $v){
            $fileNm[] = $v->filelampiran;
        };

        if($pdPelayanan->delete()){
            if($mrPelayanan->delete()){
                if($dtPelayanan->delete()){
                    $dest = config('bprd.pajakonlinefiles').'/Data-Wajib-Pajak/'.trim($dtPelayanan->niknpwp_pelapor).'depepe';
                    //$dest = 'pajakonlinefiles/Data-Wajib-Pajak/'.trim($dtPelayanan->niknpwp_pelapor).'depepe'; //AWG test lokal
                    foreach($fileNm as $k => $v){
                        if(file_exists($dest.'/'.$v)){
                            unlink($dest.'/'.$v);
                        };
                    };

                    return $this->response([
                        "status" => http_response_code(),
                        "error" => false,
                        "message" => 'Data pelayanan lapor jual '.$request->noPol.' berhasil dihapus!',
                        "data" => [], //$masterPelayanan,
                        "recordsTotal" => 1,
                        "recordsFiltered" => 1,
                        "length" => 1
                    ], http_response_code());
                } else {
                    return $this->response([
                        "status" => http_response_code(),
                        "error" => true,
                        "message" => 'Gagal menghapus data pelayanan lapor jual '.$request->noPol.'!',
                        "data" => $masterPelayanan,
                        "recordsTotal" => 1,
                        "recordsFiltered" => 1,
                        "length" => 1
                    ], http_response_code());
                };
            } else {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => true,
                    "message" => 'Gagal menghapus data pelayanan lapor jual '.$request->noPol.'!',
                    "data" => $masterPelayanan,
                    "recordsTotal" => 1,
                    "recordsFiltered" => 1,
                    "length" => 1
                ], http_response_code());
            };
        } else {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => 'Gagal menghapus data pelayanan lapor jual '.$request->noPol.'!',
                "data" => $masterPelayanan,
                "recordsTotal" => 1,
                "recordsFiltered" => 1,
                "length" => 1
            ], http_response_code());
        };
    }

    public function jaki_home_lacak_permohonan()
    {
        // $this->middleware('auth:oauth');
        // $user = auth('oauth')->user();
        // $user = Auth::User();

        $title = 'Lacak Permohonan';

        return view('wp.jaki.jaki_home_lacak_permohonan', compact('title'));
    }

    public function getDataPajak(Request $request)
    {
        $this->middleware('auth:web');
        $user = Auth::User();

        $data = DB::table('VW_LACAK_PERMOHONAN_JAKI')->where('no_pelayanan', $request->nopel)->first();

        $customIpAddress = $_SERVER['HTTP_X_FORWARDED_FOR'];

        // $log = LogLacakPermohonan::where('log_ip', $request->ip())
        $log = LogLacakPermohonan::where('log_ip', $customIpAddress)
            ->whereDate('log_Date', Carbon::today())
            ->first();

        if (empty($log)) {
            // Jika belum ada log, buat entri log
            LogLacakPermohonan::createLog();
        }

        return response()->json($data);
    }

    private function _getKendaraanByNopol($nopol) {
        $nopol = str_replace(" ", "", $nopol);
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "http://10.15.90.192:3110/wrapperKendaraanByNopol/$nopol?source=PajakMobile",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                "cache-control: no-cache",
                "content-type: application/x-www-form-urlencoded",
                // "x-forwarded-for: " . explode(",", $_SERVER['HTTP_X_FORWARDED_FOR'])[0]
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $objects = json_decode($response, true);

        return $objects;
    }
}
