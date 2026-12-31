<?php

namespace App\Http\Controllers\Petugas;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\CetakESpptM;
use App\Model\Kantor;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use App\Helpers\KafkaHelper;
use Illuminate\Support\Facades\Log;
use Exception, Auth;
use Yajra\DataTables\Facades\DataTables;

class TteCetakMassalController extends Controller
{
    private $_columns = array(
        0 => 'no',
        1 => 'kelurahann',
        2 => 'tarif',
        3 => 'total',
    );

    private $_dataList = [];

    private $_tahunBerjalan;

    public function __construct()
    {
        $this->middleware('auth:web_petugas');
        $this->_tahunBerjalan = getTahunBerjalan();
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $kantor = Kantor::where('id', $user->kantorid)->first();
        $kd_dati2 = $kantor['kd_dati2'];
        $kd_kecamatan = $kantor['kd_kecamatan'];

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
            ->where('KD_DATI2',$kd_dati2)
            ->where('KD_KECAMATAN',$kd_kecamatan)->get(["nm_kelurahan", "kd_kelurahan"]);

        return view('tte.index',compact('preload','kelurahan'));
    }

    public function create(Request $request){
        // $rules = [
        //     "disclaimer" => "required",
        // ];

        // $attributes = [
        //     "disclaimer" => "Disclaimer",
        // ];

        // $validator = Validator::make($request->post(), $rules, [],$attributes);

        // if ($validator->fails()) {
        //     return redirect('petugas/tte/massal')
        //                 ->withErrors($validator)->withInput();
        // }

        // $user = auth()->user();

        // $cetakSppt = new CetakESpptM();
        // $cetakSppt->unit_id = $user->kantorid;
        // $cetakSppt->thn_pajak = date('Y');
        // $cetakSppt->versi_cetakan = 1;
        // $cetakSppt->status = 0;

        $retry = $request->retry;
        $tahunBerjalan = $this->_tahunBerjalan;
        $user = auth()->user();
        $unit_id = $user->kantorid;
        $passphrase = Crypt::encryptString($request->passphrase);
        $tgl = date('Y-m-d H:i:s');
        $kantor = Kantor::where('id', $user->kantorid)->first();
        $kd_dati2 = $kantor['kd_dati2'];
        $kd_kecamatan = $kantor['kd_kecamatan'];

        $requestData = $request->data;

        $currentEsppt = CetakESpptM::select('unit_id', 'kd_kelurahan', 'tarif', DB::raw('MAX(VERSI_CETAKAN) AS CETAKAN'))
                                    ->where(function ($q) use ($unit_id, $requestData, $tahunBerjalan) {
                                        $q->where('unit_id', $unit_id)
                                        ->where('THN_PAJAK', $tahunBerjalan)
                                          ->whereIn('kd_kelurahan', array_pluck($requestData, 'kd_kelurahan'))
                                          ->whereIn('tarif', array_pluck($requestData, 'tarif'), 'and');
                                    })
                                    ->groupBy('unit_id', 'kd_kelurahan', 'tarif')
                                    ->get();
                                    // ->toArray();

        $data = [];
        $listData = [];
        foreach ($requestData as $index => $value) {
            $versi_cetakan = 1;

            $filter = $currentEsppt->first(function($val, $key) use ($value, $versi_cetakan) {
                if ($val['kd_kelurahan'] == $value['kd_kelurahan'] && $val['tarif'] == $value['tarif']) {
                    return true;
                }
            });

            if ($filter){
                $versi_cetakan = $filter->cetakan+1;
                if ($retry === "1"){
                    $versi_cetakan = $filter->cetakan;
                }
            }

            $data[$index] = [
                'unit_id' => $unit_id,
                'kd_kelurahan' => $value["kd_kelurahan"],
                'tarif' => $value["tarif"],
                'insert_date' => $tgl,
                'status' => 0,
                'thn_pajak' => $tahunBerjalan,
                'passphrase'=> $passphrase,
                'versi_cetakan' => $versi_cetakan,
            ];

            $listData[$index] = $data[$index];
            $listData[$index]["nik"] = $user->noktp;
            $listData[$index]["kd_dati2"] = $kd_dati2;
            $listData[$index]["kd_kecamatan"] = $kd_kecamatan;
            if ($retry){
                $listData[$index]["retry"] = 1;
            }
        };

        $status = [
            'status' => 'error',
            'message' => 'Terjadi kesalahan',
        ];

        DB::beginTransaction();
        try {
            $cetakESppt = true;
            if ($retry !== "1") {
                $cetakESppt = CetakESpptM::insert($data);
            }

            $this->_dataList = [
                'unit_id' => $kd_dati2 . '_' . $kd_kecamatan,
                'data' => $listData
            ];

            $produceMessage = $this->_produceMessageToKafka();

            if ($cetakESppt && $produceMessage) {
                DB::commit();
                $status['status'] = 'success';
                $status['message'] = 'Data berhasil disimpan';
            } else {
                throw new Exception("Gagal proses TTE Massal");
            }
        } catch (Exception $ex) {
            Log::info($ex->getMessage());
            DB::rollBack();
        }

        return json_encode($status);
    }

    private function _produceMessageToKafka(){
        $kafka = new KafkaHelper([
            "brokerlist" => config('kafka.brokerlist'),
            "brokerVersion" => config('kafka.version'),
            "groupId" => 'pajak-online',
        ]);
        $success = true;

        try{
            $kafka->produce(function() {
                    return [
                        [
                            'topic' => 'ttereadmassal',
                            'value' => json_encode($this->_dataList['data']),
                            'key' => 'unit_id_'.$this->_dataList['unit_id']
                        ],
                    ];
            }, function($result) {
                Log::info("Berhasil produce tte massal");
            },
                function($result) {
                    throw new Exception("Gagal produce tte massal");
                }
            );
        } catch(Exception $ex){
            $success = false;
            Log::error("Gagal TTE Read massal");
        }

        return $success;
    }


    private function _jumlahData(){
        return  DB::selectOne("select count(*) as jumlah from pbb.sppt@DBLINK_PBB_NEW a WHERE THN_PAJAK_SPPT = ?", [date('Y')])->jumlah;
    }

    public function data(Request $request)
    {
        ini_set('max_execution_time', 300);

        $user = auth()->user();
        $kantor = Kantor::where('id', $user->kantorid)->first();
        $kd_dati2 = $kantor['kd_dati2'];
        $kd_kecamatan = $kantor['kd_kecamatan'];

        if (empty($kd_dati2) || empty($kd_kecamatan)){
            $json_data = array(
                "draw" => intval($request->input('draw')),
                "recordsTotal" => intval(0),
                "recordsFiltered" => 0,
                "data" => [],
            );

            return json_encode($json_data);
        }

        $limit = $request->input('length');
        $start = $request->input('start');

        //old query
        // $data = DB::select("SELECT j.KD_DATI2,j.kd_kecamatan, j.NAMA_KEL, j.TARIF, j.KD_KELURAHAN, total, CETAKAN from(
        //     SELECT a.KD_DATI2,a.kd_kecamatan, b.NM_KELURAHAN as NAMA_KEL, a.TARIF, b.KD_KELURAHAN, count (*) AS total FROM PBB.SPPT@MONITOR_LINK a, PBB.REF_KELURAHAN@MONITOR_LINK b
        //     WHERE a.KD_KELURAHAN = b.KD_KELURAHAN AND a.kd_dati2 = ".$kd_dati2." AND a.kd_kecamatan = b.kd_kecamatan AND a.kd_dati2 = b.kd_dati2
        //     AND a.kd_kecamatan = ".$kd_kecamatan." GROUP BY a.KD_DATI2,a.kd_kecamatan,b.NM_KELURAHAN, TARIF, b.KD_KELURAHAN ORDER BY b.NM_KELURAHAN, TARIF
        //     )j
        //     LEFT JOIN (
        //         SELECT KD_KECAMATAN, KD_DATI2, KD_KELURAHAN, TARIF, THN_PAJAK, MAX(VERSI_CETAKAN) AS CETAKAN FROM M_CETAK_ESPPT mce
        //         JOIN TBL_REF_KANTOR trk ON mce.UNIT_ID = trk.ID
        //         GROUP BY KD_KECAMATAN, KD_DATI2, KD_KELURAHAN, TARIF, THN_PAJAK
        //     ) aj ON j.kd_kecamatan = aj.kd_kecamatan AND j.KD_KELURAHAN = aj.KD_KELURAHAN AND j.KD_DATI2 = aj.KD_DATI2 AND j.TARIF = aj.TARIF

        // ");$kd_kecamatan

        $tahunBerjalan = $this->_tahunBerjalan;
        // if($kd_dati2 != '76'){
        // $data = DB::select("SELECT KD_DATI2, KD_KECAMATAN, NAMA_KEL, TARIF, KD_KELURAHAN, TOTAL, CETAKAN, BERHASIL, GAGAL
        // FROM VW_CETAK_ESSPT where THN_PAJAK_SPPT = $tahunBerjalan
        //  AND KD_DATI2 = $kd_dati2 AND KD_KECAMATAN = $kd_kecamatan
        // --  OFFSET 0 ROWS FETCH NEXT 300 ROWS ONLY
        // ");

        $data = DB::table('VW_CETAK_ESSPT')
                ->select('KD_DATI2', 'KD_KECAMATAN', 'NAMA_KEL', 'TARIF', 'KD_KELURAHAN', 'TOTAL', 'CETAKAN', 'BERHASIL', 'GAGAL')
                ->where('THN_PAJAK_SPPT', $tahunBerjalan)
                ->where('KD_DATI2', $kd_dati2)
                ->where('KD_KECAMATAN', $kd_kecamatan)
                ->orderBy('NAMA_KEL', 'asc')->get();
        // // $jumlahData = $data->get()->count();
        // $data = $data->limit($limit)->offset($start)->get();
	// $jumlahData = DB::table('VW_CETAKESSPT')->where('THN_PAJAK_SPPT', $tahunBerjalan)->where('KD_DATI2', $kd_dati2)->where('KD_KECAMATAN', $kd_kecamatan)->count();
	// }else{
        // $data = [];
    // dd('here');
	//  $data = DB::select("SELECT KD_DATI2, KD_KECAMATAN, NAMA_KEL, TARIF, KD_KELURAHAN, TOTAL, CETAKAN, BERHASIL, GAGAL
    //     FROM VW_CETAK_ESSPT where THN_PAJAK_SPPT = $tahunBerjalan
    //      AND KD_DATI2 = $kd_dati2
    //      ORDER BY NAMA_KEL
    //      OFFSET $start ROWS FETCH NEXT $limit ROWS ONLY
    //     ");
	// $jumlahData = DB::table('VW_CETAK_ESSPT')->where('THN_PAJAK_SPPT', $tahunBerjalan)->where('KD_DATI2', $kd_dati2)->count();
	// }

        #$jumlahData = DB::table('VW_CETAK_ESSPT')->where('THN_PAJAK_SPPT', $tahunBerjalan)->where('KD_DATI2', $kd_dati2)->where('KD_KECAMATAN', $kd_kecamatan)->count();

        foreach ($data as $key => $item){
            $data[$key]->status = getStatusTTE($item);
        }

        $totalFiltered = count($data);

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => sizeof($data),
            "recordsFiltered" => 0,
            "data" => $data,
        );

        return json_encode($json_data);
    }

    // public function data(Request $request)
    // {
    //     ini_set('max_execution_time', 300);

    //     $user = auth()->user();
    //     $kantor = Kantor::where('id', $user->kantorid)->first();
    //     $kd_dati2 = $kantor['kd_dati2'];
    //     $kd_kecamatan = $kantor['kd_kecamatan'];

    //     if (empty($kd_dati2) || empty($kd_kecamatan)){
    //         $json_data = array(
    //             "draw" => intval($request->input('draw')),
    //             "recordsTotal" => intval(0),
    //             "recordsFiltered" => 0,
    //             "data" => [],
    //         );

    //         return json_encode($json_data);
    //     }

    //     $limit = $request->input('length');
    //     $start = $request->input('start');

    //     $tahunBerjalan = $this->_tahunBerjalan;

    //     $data = DB::table('VW_CETAK_ESSPT')
    //             ->where('THN_PAJAK_SPPT', $tahunBerjalan)
    //             ->where('KD_DATI2', $kd_dati2)
    //             ->where('KD_KECAMATAN', $kd_kecamatan)
    //             ->orderBy('NAMA_KEL', 'asc')->get();

    //     foreach ($data as $key => $item){
    //         $item->status = getStatusTTE($item);
    //     }

    //     $data = Collect($data);

    //     return Datatables::of($data)->make(true);

    //     // return json_encode($data);
    // }


    public function history_data(Request $request)
    {
        $limit = $request->input('length');
		$start = $request->input('start');
        $user = auth()->user();
        $kantor = Kantor::where('id', $user->kantorid)->first();
        $kd_dati2 = $kantor['kd_dati2'];
        $kd_kecamatan = $kantor['kd_kecamatan'];
        $query = DB::table('D_CETAK_ESPPT')
            ->where('UNIT_ID', $user->kantorid)
            ->limit($limit)
            ->offset($start);

        $queryJumlahData = DB::table('D_CETAK_ESPPT')
            ->select()
            ->where('UNIT_ID', $user->kantorid);

        $kelurahan = DB::table('VW_REF_KELURAHAN')
            ->where('KD_DATI2',$kd_dati2)
            ->where('KD_KECAMATAN',$kd_kecamatan)->get(["nm_kelurahan", "kd_kelurahan"])->keyBy('kd_kelurahan');

        if($request->get('tahun')!=null){
            $query->where('THN_PAJAK',$request->get('tahun'));
            $queryJumlahData->where('THN_PAJAK',$request->get('tahun'));
        }
        if($request->get('kelurahan')!=null){
            $query->where('D_CETAK_ESPPT.KD_KELURAHAN',$request->get('kelurahan'));
            $queryJumlahData->where('D_CETAK_ESPPT.KD_KELURAHAN',$request->get('kelurahan'));
        }
        if($request->get('nop')!=null){
            $nop=str_replace('+',' ',$request->get('nop'));
            $query->where('D_CETAK_ESPPT.NOP','LIKE','%'.$nop.'%');
            $queryJumlahData->where('D_CETAK_ESPPT.NOP','LIKE','%'.$nop.'%');
        }

        $data = $query->get();

        $jumlahData = $queryJumlahData->count();

        foreach ($data as $key => $value){
            $encrypt= encrypt(['nop' => $value->nop, 'thn_pajak' => $value->thn_pajak,'versi_cetakan'=>$value->versi_cetakan]);
            $data[$key]->url = url('esppt/download_esppt/'.$encrypt);
            $data[$key]->nm_kelurahan = isset($kelurahan[$value->kd_kelurahan]) ? $kelurahan[$value->kd_kelurahan]->nm_kelurahan : "";
        }
        $totalFiltered = $jumlahData;

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($jumlahData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );

        return json_encode($json_data);
    }

    public function cek_gagal(Request $request)
    {
        $user = auth()->user();
        $unit_id = $user->kantorid;

        $jsonData = $request->query("data");
        $kd_kelurahan = $jsonData['kd_kelurahan'];
        $tarif = $jsonData['tarif'];
        $versi_cetakan = $jsonData['cetakan'];

        $tahunBerjalan = $this->_tahunBerjalan;

        $data = DB::select("SELECT count(*) AS total, reasons FROM (
                                SELECT dgcet.NOP,
                                TO_CHAR(DBMS_LOB.SUBSTR(dgcet.REASON, 4000)) reasons
                                FROM REGISTRASI.D_GAGAL_CETAK_ESPPT dgcet
                                WHERE THN_PAJAK = $tahunBerjalan
                                AND UNIT_ID = $unit_id
                                AND TARIF = $tarif
                                AND KD_KELURAHAN = $kd_kelurahan
                                AND VERSI_CETAKAN = $versi_cetakan)
                            GROUP BY reasons");

        $jumlahData = count($data);
        $totalFiltered = $jumlahData;

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($jumlahData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data
        );

        return json_encode($json_data);
    }

    public function verify_tte_password(Request $request)
    {
        $user = Auth::User();
        $dummy_file_path = public_path() ."/Stamp_TTE_Template_Portrait.pdf";
        $passphrase = $request->passphrase;

        $curl_fields = array(
            "file" => new \CurlFile($dummy_file_path, "application/pdf"),
            "nik" => $user->noktp,
            "passphrase" => $passphrase,
            "tampilan" => "invisible",
            "image" => "false",
            "linkQR" => "",
            "xAxis" => 0,
            "width" => 0,
            "height" => 0,
            "yAxis" => 0,
            "reason" => "Verify password for mass printing esppt",
            "text" => "",
            "page" => 1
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
            $status = [
                "status" => "error",
                "message" => $err
            ];
            Log::info("tte-masal-e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' =>$err));
        }
        else {
            $status = json_decode($response);
            if (isset($status->error)) {
                if(property_exists($status, "message")) {
                    Log::info("tte-masal-e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' => $status->error.$status->message));
                    $status = [
                        "status" => "error",
                        "message" => $status->error.$status->message
                    ];
                } else {
                    Log::info("tte-masal-e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' => $status->error));
                    $status = [
                        "status" => "error",
                        "message" => $status->error
                    ];
                }
            } else if($http_status_code != '200') {
                $status = [
                    "status" => "error",
                    "message" => $http_status_code
                ];
                Log::info("tte-masal-e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' => $http_status_code));
            } else {
                $status = [
                    "status" => "success"
                ];
            }
        }

        return response()->json($status, $http_status_code);
    }
}
