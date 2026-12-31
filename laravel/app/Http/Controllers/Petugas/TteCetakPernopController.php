<?php


namespace App\Http\Controllers\Petugas;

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

class TteCetakPernopController extends Controller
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

        $listStatus = CetakESpptS::listStatus();

        return view('ttepernop.index', compact('preload', 'kelurahan', 'listStatus'));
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
        $input_type = $request->inputType;
        $tahun_berjalan = $this->_tahunBerjalan;

        if ($input_type == 0) {
            // $data = DB::table('VW_REF_SAL_SPPT_PBB_SAT')
            $data = DB::table('VW_REF_SAL_SPPT_PBB')
                ->where("NOP", $nop)
                ->where("KD_KECAMATAN", $kdKecamatan)
                ->where("KD_DATI2", $kd_dati2)
                ->where("thn_pajak_sppt", $tahun_berjalan)
                ->get();

            return $data;
        } else {
            return $this->_processBulkNop($request);
        }
    }

    private function _processBulkNop(Request $request)
    {
        $user = Auth::User();
        $kantor = Kantor::where('id', $user->kantorid)->first();
        $id_kantor = $kantor['id'];
        $kdKecamatan = $kantor['kd_kecamatan'];
        $kd_dati2 = $kantor['kd_dati2'];
        $nik = $user->noktp;
        $tahun_berjalan = $this->_tahunBerjalan;
        $tgl = date('Y-m-d H:i:s');
        $passphrase = Crypt::encryptString($request->passphrase);
        $username = $user->username;
        $fileLaporan = $request->file;
        $getDataExcel = Excel::toCollection(new CollectionImport, $fileLaporan);
        $listNop = $this->extractImportData($getDataExcel[0]);

        $listData = [];
        $status = [
            'status' => 'error',
            'message' => 'Terjadi kesalahan'
        ];

        $dataErrors = array();

        foreach ($listNop as $nopSatuan) {
            // $dataEsppt = DB::table('VW_REF_SAL_SPPT_PBB_SAT')
            $dataEsppt = DB::table('VW_REF_SAL_SPPT_PBB')
                ->where('NOP', $nopSatuan)
                ->where('KD_KECAMATAN', $kdKecamatan)
                ->where('KD_DATI2', $kd_dati2)
                ->where('thn_pajak_sppt', $tahun_berjalan)->first();

            if(count((array)$dataEsppt) < 1){

                array_push($dataErrors, $nopSatuan);
            }

            if ($dataEsppt) {
                $versiCetakan = $this->_getVersiCetakan($id_kantor, $tahun_berjalan, $dataEsppt->kd_kelurahan, $dataEsppt->tarif);
                $listData[] = [
                    'unit_id' => $id_kantor,
                    'thn_pajak' => $tahun_berjalan,
                    'kd_kelurahan' => $dataEsppt->kd_kelurahan,
                    'tarif' => $dataEsppt->tarif,
                    'versi_cetakan' => $versiCetakan,
                    'nop' => $nopSatuan,
                    'insert_date' => $tgl,
                    'status' => 0,
                    'passphrase' => $passphrase,
                    'nik' => $nik,
                    'username' => $username
                ];

            }
        }

        if ($dataErrors) {
            $dataError = implode(", ",$dataErrors);
            $status = [
                    'status' => 'error',
                    'message' => "NOP $dataError berada diluar wilayah anda"
                ];
                return $status;
        }

            // for ($i=0; $i < count($listData); $i++) {

            //     DB::table('S_CETAK_ESPPT')->insert(
            //         [
            //         'UNIT_ID' => $id_kantor,
            //         'THN_PAJAK' => $listData[$i]['thn_pajak'],
            //         'KD_KELURAHAN' => $listData[$i]['kd_kelurahan'],
            //         'TARIF' => $listData[$i]['tarif'],
            //         'VERSI_CETAKAN' => '1',
            //         'NOP' => $listData[$i]['nop'],
            //         'INSERT_DATE' => $tgl,
            //         'STATUS' => "Berhasil",
            //         'PASSPHRASE' => $passphrase,
            //         'NIK' => $nik,
            //         ]
            //     );
            // }

            $nop_unregister = array();

            // $x = array_filter($listNop, function($a) {
            //     for ($i=0; $i < count($data_nop) ; $i++) {
            //         return $a != $data_nop[$i]->nop;
            //     }
            // });

            // $nop_unregister = $x;

            $status['status'] = 'success';
            $status['message'] = 'Data berhasil disimpan';
            $status['file'] = $fileLaporan;
            $status['nop'] = $listNop;
            $status['data_nop'] = $listData;
            $status['nop_unregister'] = $nop_unregister;
        $status = [
            'status' => 'error',
            'message' => 'Terjadi kesalahan'
        ];

        DB::beginTransaction();
        try {

            $this->_dataList = [];

            $successSemua = true;
            foreach ($listData as $dataSppt){
                $idCetakEsppt = DB::table('S_CETAK_ESPPT')->insertGetId($dataSppt);
                $dataSppt['isCetakSatuan'] = 1;
                $dataSppt['id'] = $idCetakEsppt;

                $this->_dataList[] = [
                    'topic' => 'generatesppt',
                    'value' => json_encode($dataSppt),
                    'key' => getFileSpptName($dataSppt)
                ];

                $successSemua = $idCetakEsppt && $successSemua;
            }


            if ($successSemua) {
                 DB::commit();
                 if (!$this->_produceMessageToKafka()) {
                    throw new Exception("Gagal proses TTE Satuan");
                 }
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
        $data_request = $request->data;
        $user = Auth::User();
        $kantor = Kantor::where('id', $user->kantorid)->first();
        $id_kantor = $kantor['id'];
        $nik = $user->noktp;
        $passphrase = Crypt::encryptString($request->passphrase);
        $tgl = date('Y-m-d H:i:s');
        $tahunBerjalan = $this->_tahunBerjalan;
        $username = $user->username;

        $versiCetakan = $this->_getVersiCetakan($id_kantor, $tahunBerjalan, $data_request['kd_kelurahan'], $data_request['tarif']);

        $status = [
            'status' => 'error',
            'message' => 'Terjadi kesalahan'
        ];

        DB::beginTransaction();
        try {

            $dataSppt = [
                "nop" => $data_request["nop"],
                "thn_pajak" => $tahunBerjalan,
                "nik" => $nik,
                "unit_id" => $id_kantor,
                "kd_kelurahan" => $data_request['kd_kelurahan'],
                "tarif" => $data_request["tarif"],
                "versi_cetakan" => $versiCetakan,
                "passphrase" => $passphrase,
                "status" => 0,
                "insert_date" => $tgl,
                'username' => $username
            ];

            $idCetakEsppt = DB::table('S_CETAK_ESPPT')->insertGetId($dataSppt);

            // to differentiate it's from tte massal
            $dataSppt['isCetakSatuan'] = 1;
            $dataSppt['id'] = $idCetakEsppt;

            $this->_dataList = [
                [
                    'topic' => 'generatesppt',
                    'value' => json_encode($dataSppt),
                    'key' => getFileSpptName($dataSppt)
                ],
            ];

            if ($idCetakEsppt) {
                DB::commit();

                if (!$this->_produceMessageToKafka())
                    throw new Exception("Gagal proses TTE Satuan");

                $status['status'] = 'success';
                $status['message'] = 'Data berhasil disimpan';
            } else {
                throw new Exception("Gagal proses TTE Satuan");
            }
        } catch (Exception $ex) {
            Log::info($ex->getMessage());
            DB::rollBack();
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
        $kd_dati2 = $kantor['kd_dati2'];
        $kd_kecamatan = $kantor['kd_kecamatan'];
        $query = DB::table('S_CETAK_ESPPT')
            ->where('UNIT_ID', $user->kantorid)
            ->orderBy('ID', 'desc')
            ->limit($limit)
            ->offset($start);

        $queryJumlahData = DB::table('S_CETAK_ESPPT')
            ->select()
            ->where('UNIT_ID', $user->kantorid);

        if ($request->get('nop') != null) {
            $nop = str_replace('+', ' ', $request->get('nop'));
            $query->where('S_CETAK_ESPPT.NOP', 'LIKE', '%' . $nop . '%');
            $queryJumlahData->where('S_CETAK_ESPPT.NOP', 'LIKE', '%' . $nop . '%');
        }
        if ($request->get('status') != null) {
            $query->where('STATUS', $request->get('status'));
            $queryJumlahData->where('STATUS', $request->get('status'));
        }
        if ($request->get('nik') != null) {
            $query->where('NIK', $request->get('nik'));
            $queryJumlahData->where('NIK', $request->get('nik'));
        }
        if ($request->get('tahun') != null) {
            $query->where('THN_PAJAK', $request->get('tahun'));
            $queryJumlahData->where('THN_PAJAK', $request->get('tahun'));
        }

        $data = $query->get();

        foreach ($data as $key => $row) {
            $encrypt= encrypt(['nop' => $row->nop, 'thn_pajak' => $row->thn_pajak,'versi_cetakan'=>$row->versi_cetakan]);
            $data[$key]->url = ($row->status) == 1 ? url('esppt/download_esppt/'.$encrypt) : "";
            $data[$key]->status = CetakESpptS::listStatus($row->status);
        }

        $jumlahData = $queryJumlahData->count();

        // foreach ($data as $key => $value){
        //     $encrypt= encrypt(['nop' => $value->nop, 'thn_pajak' => $value->thn_pajak,'versi_cetakan'=>$value->versi_cetakan]);
        //     $data[$key]->url = url('esppt/download_esppt/'.$encrypt);
        //     $data[$key]->nm_kelurahan = isset($kelurahan[$value->kd_kelurahan]) ? $kelurahan[$value->kd_kelurahan]->nm_kelurahan : "";
        // }
        $totalFiltered = $jumlahData;

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($jumlahData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );

        return json_encode($json_data);
    }
}
