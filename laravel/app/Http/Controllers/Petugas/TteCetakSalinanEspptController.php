<?php


namespace App\Http\Controllers\Petugas;

use App\Helpers\HCPHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\CetakESpptS;
use App\Model\Kantor;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use App\Helpers\KafkaHelper;
use Illuminate\Support\Facades\Log;
use App\Imports\CollectionImport;
use App\Model\CetakESpptM;
use Illuminate\Support\Arr;
use Auth, Exception;
use Excel;
use Response;
use App\Model\Petugas;
use PDF;
use setasign\Fpdi\Fpdi;
use DateTime;

class TteCetakSalinanEspptController extends Controller
{
    private $_tahunBerjalan;
    private $_dataList;

    public function __construct()
    {
        $this->middleware('auth:web_petugas');
        $this->_tahunBerjalan = getTahunBerjalan();
    }

    public function index(Request $request)
    {

        $preload = [
            'tahun' => '',
            'tgl_surat' => '',
            'tipe_penerima_id' => '',
            'status_surat_id' => '',
            'valid_surat_id' => '0'
        ];
        $user = auth()->user();
        $kantor = Kantor::where('id', $user->kantorid)->first();

        $kd_dati2 = $kantor['kd_dati2'];
        $kd_kecamatan = $kantor['kd_kecamatan'];
        $kelurahan = DB::table('VW_REF_KELURAHAN')
            ->where('KD_DATI2', $kd_dati2)
            ->where('KD_KECAMATAN', $kd_kecamatan)->get(["nm_kelurahan", "kd_kelurahan"]);

        $listStatus = CetakESpptS::listSalinanStatus();

        return view('ttesalinanesppt.index', compact('preload', 'kelurahan', 'listStatus'));
    }

    public function detail(Request $request)
    {
        $id_salinan = $request['id'];
        $detail = DB::table('TBL_SALINAN_ESPPT')->where('id', $id_salinan)->first();
        return view('ttesalinanesppt.detail', compact('detail'));
    }

    public function detail_salinan(Request $request)
    {
        $user = auth()->user();
        $kantor = Kantor::where('id', $user->kantorid)->first();
        $id_salinan = $request['id'];
        $kd_dati2 = $kantor['kd_dati2'];
        $kd_kecamatan = $kantor['kd_kecamatan'];
        $kelurahan = DB::table('VW_REF_KELURAHAN')
        ->where('KD_DATI2', $kd_dati2)
        ->where('KD_KECAMATAN', $kd_kecamatan)->first();
        $detail = DB::table('TBL_SALINAN_ESPPT')->where('id', $id_salinan)->first();
        $kd_kelurahan = $kelurahan->kd_kelurahan;

        $tgl_jatuh_tempo_sppt = $this->tgl_indo($detail->tgl_jatuh_tempo_sppt, true);
        $tgl_terbit_sppt = $this->tgl_indo($detail->tgl_rekam, true);

        return view('ttesalinanesppt.detail_salinan', compact('detail', 'kd_dati2', 'kd_kecamatan', 'kd_kelurahan', 'tgl_jatuh_tempo_sppt', 'tgl_terbit_sppt'));
    }

    private function tgl_indo($tanggal, $reverse = false){
        $bulan = array (1 =>   'JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI', 'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOVEMBER', 'DESEMBER');
        $tanggal = substr($tanggal, 0 , 10);
        $exp = explode('-', $tanggal);

        if ($reverse){
            return $exp[2] . ' ' . $bulan[ (int)$exp[1] ] . ' ' . $exp[0];
        }

        return $exp[0] . ' ' . $bulan[ (int)$exp[1] ] . ' ' . $exp[2];
    }

    public function downloadAction(Request $request)
    {
        // Get path from storage directory
        $file = public_path() . "/template_bulk_insert_nop.xlsx";
        return Response::download($file, 'template_bulk_insert_nop.xlsx');
    }

    public function extractImportData($data)
    {
        $data = Arr::except($data, ['0']);
        $result = [];
        foreach ($data as $val) {
            if (!in_array($val->first(), $result) && $val->first()) {
                $result[] = $val->first();
            }
        }

        return $result;
    }

    public function create(Request $request)
    {
        $user = Auth::User();
        $kantor = Kantor::where('id', $user->kantorid)->first();
        $id_kantor = $kantor['id'];
        $kdKecamatan = $kantor['kd_kecamatan'];
        $kd_dati2 = $kantor['kd_dati2'];
        $nop = $request->nop;
        $tahun = $request->tahun;
        $id = $request->id;
        $nip_login = $user->nik;
        $kantor = Kantor::where('id', $user->kantorid)->first();
        $status = [
            'status' => 'error',
            'message' => 'Terjadi kesalahan'
        ];

        $dataErrors = array();
        $dataSalinan = DB::table('TBL_SALINAN_ESPPT')
            ->where('NOP', $nop)
            ->where('KD_KECAMATAN', $kdKecamatan)
            ->where('KD_DATI2', $kd_dati2)
            ->where('thn_pajak_sppt', $tahun)
            ->where('nip_tte', $nip_login)
            ->first();

        if(count((array)$dataSalinan) < 1){
            $status = [
                'status' => 'error',
                'message' => "NIP esppt yang akan ditandatangani tidak sesuai dengan NIP anda"
            ];
            return $status;
        }

        $data = DB::table('V_BIGBOOK_PBB')
        ->select('KD_PROPINSI','KD_DATI2','KD_KECAMATAN','KD_KELURAHAN','KD_BLOK','NO_URUT','KD_JNS_OP','THN_PAJAK_SPPT','SUBJEK_PAJAK_ID','NM_WP_SPPT','ALAMAT_WP','NAMA_OP','ALAMAT_OP','TGL_JATUH_TEMPO_PEMBAYARAN','TGL_TERBIT_SPPT','NJOP_BUMI_SPPT','NJOP_BNG_SPPT','NJOP_SPPT','NJOPTKP_SPPT','PBB_TERHUTANG_SPPT','FAKTOR_PENGURANG_SPPT','PBB_YG_HARUS_DIBAYAR_SPPT','BUNGA','JML_BAYAR_POKOK','JML_BAYAR_BUNGA','PIUTANG_POKOK','PDM_POKOK','PIUTANG_BUNGA','PDM_BUNGA','TGL_LAST_BAYAR','STATUS_PEMBAYARAN_SPPT','KDX_KELURAHAN','TGL_CETAK_SPPT','NIP_PENCETAK_SPPT','BUKU','NM_KECAMATAN','NOP','JUMLAH_TUNGGAKAN')
        ->where("NOP",$nop)
        ->where("THN_PAJAK_SPPT",$tahun)
        ->get();

        return $data;
    }

    private function _processBulkNop(Request $request)
    {
        $user = Auth::User();
        $kantor = Kantor::where('id', $user->kantorid)->first();
        $id_kantor = $kantor['id'];
        $kdKecamatan = $kantor['kd_kecamatan'];
        $kd_dati2 = $kantor['kd_dati2'];
        $nik = $user->noktp;
        $tgl = date('Y-m-d H:i:s');
        $passphrase = Crypt::encryptString($request->passphrase);
        $username = $user->username;
        $nop = $request->nop;
        $tahun = $request->tahun;

        $listData = [];
        $status = [
            'status' => 'error',
            'message' => 'Terjadi kesalahan'
        ];

        $dataErrors = array();
        $dataEsppt = DB::table('V_BIGBOOK_PBB')
            ->where('NOP', $nop)
            ->where('KD_KECAMATAN', $kdKecamatan)
            ->where('KD_DATI2', $kd_dati2)
            ->where('thn_pajak_sppt', $tahun)->first();

        if(count((array)$dataEsppt) < 1){
            array_push($dataErrors, $nop);
        }

        if ($dataErrors) {
            $dataError = implode(", ",$dataErrors);
            $status = [
                    'status' => 'error',
                    'message' => "NOP $dataError berada diluar wilayah anda"
                ];
                return $status;
        }
        $salinan = DB::table('TBL_SALINAN_ESPPT')->where('nop', $request['nop'])->where('thn_pajak_sppt', $request['tahun'])->first();
        $insert = DB::table('TBL_SALINAN_ESPPT_LOG')->insert(
            [
            'ID_SALINAN' => $salinan->id,
            'TGL_PROSES' => $tgl,
            'KETERANGAN_ERROR' => '-',
            'PASSPHRASE' => $passphrase,
            'NIP_TTE' => $user->username,
            'NAMA_TTE' => $user->nama,
            'USERNAME' => $user->username,
            'TGL_REKAM' => $tgl,
            'NIP_REKAM' => $user->username,
            ]
        );

        DB::beginTransaction();
        try {
            if ($insert) {
                DB::commit();
                $status['status'] = 'success';
                $status['message'] = 'Data berhasil disimpan';
            } else {
                throw new Exception("Gagal proses TTE Satuan");
            }
        } catch (Exception $ex) {
            Log::info($ex->getMessage());
            DB::rollBack();
        }

        return $status;
    }

    public function insertNop(Request $request)
    {
        $user = Auth::User();
        $kantor = Kantor::where('id', $user->kantorid)->first();
        $id_kantor = $kantor['id'];
        $nik = $user->noktp;

        $passphrase = Crypt::encryptString($request['passphrase']);
        $tgl = date('Y-m-d H:i:s');

        $salinan = DB::table('TBL_SALINAN_ESPPT')->where('nop', $request['nop'])->where('thn_pajak_sppt', $request['tahun'])->first();

        $status = [
            'status' => 'error',
            'message' => 'Terjadi kesalahan'
        ];

        $insert = DB::table('TBL_SALINAN_ESPPT_LOG')->insert(
            [
            'ID_SALINAN' => $salinan->id,
            'TGL_PROSES' => $tgl,
            'KETERANGAN_ERROR' => '-',
            'PASSPHRASE' => $passphrase,
            'NIP_TTE' => $user->username,
            'NAMA_TTE' => $user->nama,
            'USERNAME' => $user->username,
            'TGL_REKAM' => $tgl,
            'NIP_REKAM' => $user->username,
            ]
        );

            if ($insert) {
            $status['status'] = 'success';
            $status['message'] = 'Data berhasil disimpan';
        } else {
            throw new Exception("Gagal proses TTE Satuan");
        }

        return json_encode($status);
    }

    private function _produceMessageToKafka()
    {
        $kafka = new KafkaHelper([
            "brokerlist" => config('kafka.brokerlist'),
            "brokerVersion" => config('kafka.version'),
            "groupId" => 'pajak-online',
        ]);
        $success = true;

        try {
            $kafka->produce(
                function () {
                    return $this->_dataList;
                },
                function ($result) {
                    Log::info("Berhasil Gagal generate esppt satuan");
                },
                function ($result) {
                    throw new Exception("Gagal generate esppt satuan");
                }
            );
        } catch (Exception $ex) {
            $success = false;
            Log::error("Gagal generate esppt satuan");
        }

        return $success;
    }


    private function _getVersiCetakan($idKantor, $tahunBerjalan, $kdKelurahan, $tarif)
    {
        $currentEsppt = CetakESpptM::select('unit_id', 'kd_kelurahan', 'tarif', DB::raw('MAX(VERSI_CETAKAN) AS CETAKAN'))
            ->where('unit_id', $idKantor)
            ->where('thn_pajak', $tahunBerjalan)
            ->where('kd_kelurahan', $kdKelurahan)
            ->where('tarif', $tarif)
            ->groupBy('unit_id', 'kd_kelurahan', 'tarif')
            ->first();

        if ($currentEsppt)
            return $currentEsppt->cetakan;
        return 1;
    }

    public function history_data(Request $request)
    {

        $limit = $request->input('length');
        $start = $request->input('start');
        $user = auth()->user();
        $kantor = Kantor::where('id', $user->kantorid)->first();
        $id_kantor = $kantor['id'];
        $kdKecamatan = $kantor['kd_kecamatan'];
        $kd_dati2 = $kantor['kd_dati2'];
        $nop = $request->nop;

        $query = DB::table('TBL_SALINAN_ESPPT')
            ->where("KD_KECAMATAN", $kdKecamatan)
            ->where("KD_DATI2", $kd_dati2)
            // ->where("NIP_TTE", $user->username)
            ->orderBy('ID', 'desc')
            ->limit($limit)
            ->offset($start);

        $queryJumlahData = DB::table('TBL_SALINAN_ESPPT')
            ->where("KD_KECAMATAN", $kdKecamatan)
            ->where("KD_DATI2", $kd_dati2)
            ->select();

        if ($request->get('nop') != null) {
            $nop = str_replace('+', ' ', $request->get('nop'));
            $query->where('TBL_SALINAN_ESPPT.NOP', 'LIKE', '%' . $nop . '%');
            $queryJumlahData->where('TBL_SALINAN_ESPPT.NOP', 'LIKE', '%' . $nop . '%');
        }
        if ($request->get('status') != null) {
            $query->where('STATUS', $request->get('status'));
            $queryJumlahData->where('STATUS', $request->get('status'));
        }
        if ($request->get('tahun') != null) {
            $query->where('THN_PAJAK_SPPT', $request->get('tahun'));
            $queryJumlahData->where('THN_PAJAK_SPPT', $request->get('tahun'));
        }

        $data = $query->get();

        foreach ($data as $key => $row) {
            $encrypt= encrypt(['id_salinan' => $row->id,'thn_pajak_sppt' => $row->thn_pajak_sppt,'nop' => $row->nop,'nopel' => $row->nopel_pajol]);
            $data[$key]->url_detail = url('petugas/tte/tte_salinan_esppt/'.$encrypt);
            $data[$key]->url_tte = url('petugas/tte/tte_salinan_esppt/'.$encrypt);
            $data[$key]->url_download = url('esppt/download_salinan_esppt/'.$encrypt);
        }
        $jumlahData = $queryJumlahData->count();
        $totalFiltered = $jumlahData;

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($jumlahData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );

        return json_encode($json_data);
    }

    public function history_data_log(Request $request)
    {

        $limit = $request->input('length');
        $start = $request->input('start');
        $user = auth()->user();
        $kantor = Kantor::where('id', $user->kantorid)->first();
        $id_kantor = $kantor['id'];
        $kdKecamatan = $kantor['kd_kecamatan'];
        $kd_dati2 = $kantor['kd_dati2'];
        $id_salinan = $request->id_salinan;

        $query = DB::table('TBL_SALINAN_ESPPT_LOG')
            ->where("ID_SALINAN", $id_salinan)
            ->where('KETERANGAN_ERROR', '!=' ,'tte berhasil')
            ->orderBy('ID', 'desc')
            ->limit($limit)
            ->offset($start)
            ->select();
        $data = $query->get();

        $jumlahData = $query->count();
        $totalFiltered = $jumlahData;
        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($jumlahData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );

        return json_encode($json_data);
    }

    public function verify_tte_password(Request $request)
    {

        $user = Auth::User();
        $passphrase = $request->passphrase;
        $status = [
            'status' => 'error',
            'message' => 'Terjadi kesalahan'
        ];
        $id = $request['id'];
        $data_salinan=DB::selectOne( "SELECT * FROM TBL_SALINAN_ESPPT WHERE ID='$id'");
        $nop = $request['nop'];
        $thn_pajak = $request['tahun'];
        $nopel = $request['nopel_pajol'];
        $now = date('dmyhis');
        $nip_tte = $data_salinan->nip_tte;

        $filename = "S_ESPPT_" .$nop. "_" .$thn_pajak. "_".$nopel."_".$now.".pdf";
        $destination = "https://esppt.pusdatin.objstore01.pajakdki.id/rest/salinan_esppt/$filename";

        $detail = DB::table('TBL_SALINAN_ESPPT')->where('id', $request['id'])->where('nop', $request['nop'])->where('thn_pajak_sppt', $request['tahun'])->first();

        $generateEsppt = $this->execute_tte($id, $nop, $request['tahun'], false, $detail, $passphrase, $filename, $destination);
        $tgl = date('Y-m-d H:i:s');
        $passphrase = Crypt::encryptString($request['passphrase']);
        // dd($generateEsppt);
        if($generateEsppt['success'] == true ){
            $status['status'] = 'success';
            $status['message'] = 'Data berhasil disimpan';
            DB::table('TBL_SALINAN_ESPPT_LOG')->insert(
                [
                'ID_SALINAN' => $detail->id,
                'TGL_PROSES' => $tgl,
                'KETERANGAN_ERROR' => $generateEsppt['message'],
                'PASSPHRASE' => $passphrase,
                'NIP_TTE' => $user->username,
                'NAMA_TTE' => $user->nama,
                'USERNAME' => $user->username,
                'TGL_REKAM' => $tgl,
                'NIP_REKAM' => $user->username,
                ]
            );
            return response()->json($status, 200);
        }else{
            $status['status'] = 'error';
            $status['message'] = $generateEsppt['message'];
            DB::table('TBL_SALINAN_ESPPT_LOG')->insert(
                [
                'ID_SALINAN' => $detail->id,
                'TGL_PROSES' => $tgl,
                'KETERANGAN_ERROR' => $generateEsppt['message'],
                'PASSPHRASE' => $passphrase,
                'NIP_TTE' => $user->username,
                'NAMA_TTE' => $user->nama,
                'USERNAME' => $user->username,
                'TGL_REKAM' => $tgl,
                'NIP_REKAM' => $user->username,
                ]
            );
            return response()->json($status, 500);
        }
    }

    public function execute_tte($id, $nop, $thn_pajak, $isQrisActive = false, $detail, $passphrase, $filename, $destination)
    {
        $dataQR = [
            'nop' => $nop,
            'thn_pajak' => $thn_pajak
        ];

        $return['success'] = false;
        $return['message'] = 'failed';

        $QRLinkDownloadInformation = url("/esppt/download_information/") .'/' .encrypt($dataQR);

        if ($detail){
            $data = $detail;
            $data->tgl_jatuh_tempo_sppt = formatTanggalWithTz($data->tgl_jatuh_tempo_sppt);
            $data->tgl_terbit_sppt = formatTanggalWithTz($data->tgl_rekam);
        } else {
            $data=DB::selectOne( "SELECT * FROM VW_REF_SAL_SPPT_PBB WHERE NOP='$nop' AND THN_PAJAK_SPPT='$thn_pajak'");

            if (!$data) throw new Exception("Data Tidak Ditemukan.");
        }

        $data->tgl_jatuh_tempo_sppt_formatted = $this->tgl_indo($data->tgl_jatuh_tempo_sppt, true);
        $data->tgl_terbit_sppt_formatted = $this->tgl_indo($data->tgl_rekam, true);
        $tanggalCetak = ucwords(strtolower($this->tgl_indo(date('d-m-Y'))));

        // TODO: Remove for eSPPT 2021
        $pdf = PDF::loadView('wp.pbb.blangko_salinan_esppt', compact('data', 'QRLinkDownloadInformation', 'tanggalCetak'),[],[
            'title' => 'ESPPT_PBB',
            'format' => [210, 215]
        ]);
        $data_salinan=DB::selectOne( "SELECT * FROM TBL_SALINAN_ESPPT WHERE ID='$id'");
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $now = date('dmyhis');
        $tgl_proses = date('Y-m-d H:i:s');
        $nopel =$data_salinan->nopel_pajol;
        $destination = "salinan_esppt/$filename";
        $doc = $pdf->Output('S', $destination, true);
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.esppt.api_url'),
                'username' => config('bprd.hcp.esppt.api_username'),
                'password' => config('bprd.hcp.esppt.api_password')
            ]);

            $upload = file_put_contents($destination, $doc);
            if($upload){
                $status = $this->esign_api_baru($passphrase, $destination, $filename, $data_salinan->nip_tte, $QRLinkDownloadInformation, $nopel);
                if ($status == 'berhasil') {
                    $update = DB::table('TBL_SALINAN_ESPPT')
                    ->WHERE('ID', $detail->id)
                    ->update(['STATUS' => 1,'PATH' => "$destination",'FILE_NAME' => "$filename",'TGL_PROSES' => "$tgl_proses"]
                    );
                    if($update){
                        DB::table('TBL_M_PERMOHONAN_PELAYANAN')
                            ->WHERE('NO_PELAYANAN', "$nopel")
                            ->update(['STATUS_PERMOHONAN' => 6,'PATH_DOKUMEN_SK' => "$destination",'NAMA_DOKUMEN_SK' => "$filename"]
                            );
                    }
                    $return['success'] = true;
                    $return['message'] = 'TTE Successfully';
                } else {
                    $return['success'] = false;
                    $return['message'] = $status;
                }
                if (file_exists($destination)) {
                    unlink($destination);
                }
            }
        return $return;
    }

    public function esign_api_baru($passphrase, $file, $nama_file, $nip_ttde, $QRLinkDownloadInformation, $nopel)
    {
        $user = Auth::User();
        $petugas = Petugas::where('username', $user->username)->first();
        $curl_fields = array(
            "file" => new \CURLFile($file, 'application/pdf'),
            "nik" => $user->noktp,
            "passphrase" => $passphrase,
            "tampilan" => "invisible",
            "image" => "false",
            "linkQR" => $QRLinkDownloadInformation,
            "xAxis" => 0,
            "width" => 0,
            "height" => 0,
            "yAxis" => 0,
            "reason" => "Dokumen ditandatangani secara elektronik",
            "text" => "\nDokumen ini telah ditanda tangani secara elektronik oleh:\n" .strtoupper($petugas->petugas_role->keterangan) ."\n\n" .$user->nama ."\n" ."NIP. " .$user->nik,
            "halaman" => "pertama"
        );
        $curl = curl_init();
        $signApiURL = config('services.tte_bsre.url') ."/api/sign/pdf";

        curl_setopt_array($curl, array(
            CURLOPT_USERPWD => config('services.tte_bsre.username') .":" .config('services.tte_bsre.password'),
            CURLOPT_URL => $signApiURL,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $curl_fields,
            CURLOPT_HTTPHEADER => array(
                "cache-control:no-cache"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        $http_status_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        unset($curl_fields['passphrase']); // Remove passphrase from curl_fields so when error happens it not being saved in the log

        if ($err) {
            $status = $err;
            Log::info("e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' =>$err));
        }else {
            $status = json_decode($response);
            if (isset($status->error)) {
                if(property_exists($status, "message")) {
                    Log::info("e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' => $status->error.$status->message));
                    $status = $status->error.$status->message;
                } else {
                    Log::info("e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' => $status->error));
                    $status = $status->error;
                }
            } else if($http_status_code != '200') {
                $status = $http_status_code;
                Log::info("e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' => $http_status_code));
            } else {
                $hcp = new HCPHelper([
                    'base_url' => config('bprd.hcp.esppt.api_url'),
                    'username' => config('bprd.hcp.esppt.api_username'),
                    'password' => config('bprd.hcp.esppt.api_password')
                ]);
                $storeHCP = $hcp->uploadHCPSalinanEsppt($response, $nama_file, $nopel);
                if ($storeHCP['error']) {
                    $status = 'failed upload to hcp';
                }else{
                    header('Cache-Control: public');
                    header('Content-type: application/pdf');
                    header('Content-Disposition: attachment; filename="new.pdf"');
                    if (file_exists($file)) {
                        unlink($file);
                    }
                    $status = 'berhasil';
                    header_remove('Cache-Control');
                    header_remove('Content-type');
                    header_remove('Content-Disposition');
                }
            }
        }

        return $status;
    }

    function getBuffer($filename) {
        $URL = config('bprd.hcp.esppt.api_url') ."/salinan_esppt/$filename";
        $auth_key = 'HCP ' . base64_encode(config('bprd.hcp.esppt.api_username')) . ":" . md5(config('bprd.hcp.esppt.api_password'));
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        // curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key", $contentType));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key"));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_AUTOREFERER, false);

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch);
        // $httpcode['response'] = $response;
        curl_close($ch);
        $explodedUrl = explode('/', $httpcode['url']);
        $filename = end($explodedUrl);
        $type = $httpcode['content_type'];
        return [
            'type' => $type,
            'filename' => $filename,
            'data' => "data://application/octet-stream;base64,".base64_encode($response)
        ];
    }
}
