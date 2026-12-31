<?php
namespace App\Http\Controllers\V2;

use App\Helpers\HCPHelper;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use stdClass;
use App\Model\VwRefSp2d;
use GuzzleHttp\Client;
use thiagoalessio\TesseractOCR\TesseractOCR;

use Illuminate\Support\Facades\Hash;

class JakartaRewardsController extends APIController {

    public function __construct(){
        $this->middleware('auth:oauth');
    }

    // EOP-0203: Daftar jenis pajak
    public function getJenispajak(){
        $data = [];
        try{
            $result = DB::table('V_DB_PO_TBL_REF_JENIS_PAJAK')
                ->get();

            foreach ($result as $k => $v) {
                $jenispajak = $v->jenispajak;
                $data[] = array(
                    'id' => $v->jenispajakid,
                    'text' => str_replace('Pajak ', '', $v->jenispajak)
                );
            };
            array_multisort(array_column($data, 'text'), SORT_ASC, $data);

            return $this->response([
                "status" => http_response_code(),
                "error" => false,
                "message" => '',
                "data" => $data,
                "recordsTotal" => count($data),
                "recordsFiltered" => count($data),
                "length" => count($data)
            ]);
        }catch(\Illuminate\Database\QueryException $ex){
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $ex->getMessage(),
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
        }
    }

    // EOP-0101: Daftar objek pajak
    public function getObjekPajak(){
        $whereID = " 1 = 1 "; $whereFind = "1 = 1";
        if(isset($_GET['nop'])){
            if(!empty($_GET['nop'])){
                $whereID = "NOP = '".$_GET['nop']."'";
            };
        } else {
            if(isset($_GET['findByKey'])){
                if(!empty($_GET['findByKey'])){
                    $whereFind = "(
                        regexp_like(NOP, '".trim($_GET['findByKey'])."', 'i')
                        OR regexp_like(NAMA_OP, '".trim($_GET['findByKey'])."', 'i')
                        OR regexp_like(JENIS_PAJAK, '".trim($_GET['findByKey'])."', 'i')
                        OR regexp_like(ALAMAT_OP, '".trim($_GET['findByKey'])."', 'i')
                    )";
                };
            };
        };

        try{
            $objekPajak = VwRefSp2d::selectRaw("NOP, NAMA_OP,
            (CASE KDJENISPAJAK WHEN '04' THEN '5' WHEN '05' THEN '6' WHEN '06' THEN '7' WHEN '11' THEN '10' ELSE '99' END) AS JENIS_PAJAK_ID,
            JENIS_PAJAK, ALAMAT_OP")
            // $objekPajak = VwRefSp2d::selectRaw('SELECT NOP, UPPER(NAMA_OP) AS NAMA_OP, KDJENISPAJAK AS JENIS_PAJAK_ID, JENIS_PAJAK, ALAMAT_OP')
            ->whereRaw($whereFind)
                ->whereRaw($whereID)
                    ->whereRaw("KDJENISPAJAK IN ('04','05','06','11')");

            if(isset($_GET['page'])){
                $limit = $_GET['lengthPerPage'];
                $offset = ($_GET['lengthPerPage']*$_GET['page'])-$_GET['lengthPerPage'];

                $objekPajak = $objekPajak->limit($limit)
                    ->offset($offset);
            };

            if(isset($_GET['ordBy'])){
                if(!empty($_GET['ordBy'])){
                    // $objekPajak = $objekPajak->orderBy($_GET['ordBy'], $_GET['ordType']);
                    $objekPajak = $objekPajak->orderByRaw('UPPER('.$_GET['ordBy'].') '.$_GET['ordType']);
                };
            };

            $objekPajak = $objekPajak->get();

            $countAllResults = VwRefSp2d::whereRaw($whereFind)
                ->whereRaw($whereID)
                ->count();
            // $response = json_decode($objekPajak);
            return $this->response([
                "status" => http_response_code(),
                "error" => false,
                "message" => '',
                "data" => $objekPajak,
                "recordsTotal" => count($objekPajak),
                "recordsFiltered" => $countAllResults,
                "length" => count($objekPajak)
            ]);
        }catch(\Illuminate\Database\QueryException $e){
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $e->getMessage(),
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
        }
    }

    /**
     * EOP-0901: Cek periode aktif
     * Cek saat ini periode aktif
     *
     * @return \Illuminate\Http\JsonResponse ['status', 'message']
     */
    public function cekPeriodeAktif() {
        try {
            $client = new Client();
            $response = $client->get(
                config('bprd.coretax.url_jakrewards').'/cekPeriodeAktif',
                array(
                    'headers' => array(
                        'Authorization' => 'Bearer '.config('bprd.coretax.token')
                    )
                )
            );

            $jsonResp = json_decode($response->getBody()->getContents());


            if(!isset($jsonResp->status)) {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => true,
                    "message" => 'Token coretax invalid',
                    "data" => [],
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "length" => 0
                ]);
            } else {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => false,
                    "message" => '',
                    "data" => [$jsonResp->data],
                    "recordsTotal" => 1,
                    "recordsFiltered" => 1,
                    "length" => 1
                ]);
            };

            // return config('bprd.coretax.url_jakrewards').'/cekPeriodeAktif';
        } catch (\Exception $e) {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $e->getMessage(),
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
        };
    }

    // EOP-0205: Detail Struk
    public function getDetailPoin(){
      try {
          $client = new Client();
          $response = $client->get(
              config('bprd.coretax.url_jakrewards').'/getDetailResi/'.$this->_getUserId().'/'.$_GET['resi_id'],
              array(
                  'headers' => array(
                      'Authorization' => 'Bearer '.config('bprd.coretax.token')
                  )
              )
          );

            $jsonResp = json_decode($response->getBody()->getContents());
            if(!isset($jsonResp->status)) {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => true,
                    "message" => 'Token coretax invalid',
                    "data" => [],
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "length" => 0
                ]);
            } else {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => false,
                    "message" => '',
                    "data" => $jsonResp->data,
                    "recordsTotal" => count($jsonResp->data),
                    "recordsFiltered" => count($jsonResp->data),
                    "length" => count($jsonResp->data)
                ]);
            };
        } catch (\Exception $e) {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $e->getMessage(),
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
        };
    }

    /**
     * EOP-0204: Daftar Struk per pengguna
     * get riwayat poin endpoin pajak online call API Coretax
     * @param string status -> [Sukses, Menunggu Verifikasi, Ditolak, Semua]
     * @param string sortTanggal -> [asc, desc]
     */
    public function getRiwayatPoin() {
        $messages = [
            'status.required' => 'Status tidak boleh kosong',
            'status.in' => 'Status harus mengandung salah satu dari Sukses, Menunggu Verifikasi, Ditolak, Semua',
            'sortTanggal.required' => 'sortTanggal tidak boleh kosong',
            'sortTanggal.in' => 'sortTanggal harus mengandung asc atau desc',
        ];
        $rules = [
            'status' => 'required|in:Sukses,Menunggu Verifikasi,Ditolak,Semua',
            'sortTanggal' => 'required|in:asc,desc',
        ];
        $validator = Validator::make($_GET, $rules, $messages);
        if ($validator->fails()) {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $validator->errors(),
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
        }

        $pageOption = '';
        if(isset($_GET['page']) and isset($_GET['lengthPerPage'])){
            $pageOption = '/'.$_GET['page'].'/'.$_GET['lengthPerPage'];
        }

        try {

            $client = new Client();
            $response = $client->get(
                config('bprd.coretax.url_jakrewards').'/getRiwayatResi/'.$this->_getUserId().'/'.$_GET['status'].'/'.$_GET['sortTanggal'].$pageOption,
                array(
                    'headers' => array(
                        'Authorization' => 'Bearer '.config('bprd.coretax.token')
                    )
                )
            );

            $jsonResp = json_decode($response->getBody()->getContents());
            if(!isset($jsonResp->status)) {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => true,
                    "message" => 'Token coretax invalid',
                    "data" => [],
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "length" => 0
                ]);
            } else {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => false,
                    "message" =>  '',
                    "data" => $jsonResp->data,
                    "recordsTotal" => count($jsonResp->data),
                    "recordsFiltered" => count($jsonResp->data),
                    "length" => count($jsonResp->data)
                ]);
            };
        } catch (\Exception $e) {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $e->getMessage(),
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
        };
    }

    /**
     * Get rekap poin di periode aktif
     *
     * @return \Illuminate\Http\JsonResponse ['status', 'message', 'data']
     */
    public function getRekapPoinPeriodeAktif() {
        try {
            $client = new Client();
            $response = $client->get(
                config('bprd.coretax.url_jakrewards').'/getRekapPoinPeriodeAktif/'.config('bprd.coretax.max_top_rank'),
                array(
                    'headers' => array(
                        'Authorization' => 'Bearer '.config('bprd.coretax.token')
                    )
                )
            );

            $jsonResp = json_decode($response->getBody()->getContents());
            if(!isset($jsonResp->status)) {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => true,
                    "message" => 'Token coretax invalid',
                    "data" => [],
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "length" => 0
                ]);
            } else {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => false,
                    "message" => '',
                    "max_top_rank" => config('bprd.coretax.max_top_rank'),
                    "data" => $jsonResp->data,
                    // "sql" => $jsonResp->sql,
                    "recordsTotal" => count($jsonResp->data),
                    "recordsFiltered" => count($jsonResp->data),
                    "length" => count($jsonResp->data)
                ]);
            };
        } catch (\Exception $e) {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $e->getMessage(),
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
        };
    }

    /**
     * EOP-0902: Cek Struk di periode aktif
     * Cek Struk masuk periode aktif
     * @param string nomorResi
     * @param datetime tanggalTransaksi
     *
     * @return \Illuminate\Http\JsonResponse ['status', 'message']
     */
    public function cekPeriodeAktifResi() {
        $messages = [
            'nomorResi.required' => 'Nomor Struk tidak boleh kosong',
            'tanggalTransaksi.required' => 'Tanggal transaksi tidak boleh kosong',
            'tanggalTransaksi.date_format' => 'TANGGAL_TRANSAKSI format tanggal harus Y-m-d H:i:s',
        ];
        $rules = [
            'nomorResi' => 'required',
            'tanggalTransaksi' => 'required|date_format:Y-m-d H:i:s',
        ];
        $validator = Validator::make($_GET, $rules, $messages);
        if ($validator->fails()) {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $validator->errors(),
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
        }

        try {
            $client = new Client();
            $response = $client->get(
                config('bprd.coretax.url_jakrewards').'/cekPeriodeAktifResi?nomorResi='.$_GET['nomorResi'].'&tanggalTransaksi='.$_GET['tanggalTransaksi'],
                array(
                    'headers' => array(
                        'Authorization' => 'Bearer '.config('bprd.coretax.token')
                    )
                )
            );

            $jsonResp = json_decode($response->getBody()->getContents());

            if(!isset($jsonResp->status)) {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => true,
                    "message" => 'Token coretax invalid',
                    "data" => [],
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "length" => 0
                ]);
            } else {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => false,
                    "message" => $jsonResp->message,
                    "data" => [],
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "length" => 0
                ]);
            };
        } catch (\Exception $e) {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $e->getMessage(),
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
        };
    }

    /**
     * EOP-0206: Unduh file Struk
     * Get file Struk by filename
     * @param string filename
     *
     * @return \Illuminate\Http\Response binary file with header
     */
    public function downloadResi() {
        $messages = [
            'resi_id.required' => 'Struk ID tidak boleh kosong'
        ];
        $rules = [
            'resi_id' => 'required|integer'
        ];
        $validator = Validator::make($_GET, $rules, $messages);
        if ($validator->fails()) {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $validator->errors(),
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
            die();
        };

        try {
              $client = new Client();
              $response = $client->get(
                  config('bprd.coretax.url_jakrewards').'/getDetailResi/'.$this->_getUserId().'/'.$_GET['resi_id'],
                  array(
                      'headers' => array(
                          'Authorization' => 'Bearer '.config('bprd.coretax.token')
                      )
                  )
              );

            $jsonResp = json_decode($response->getBody()->getContents());

            if(!isset($jsonResp->status)) {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => true,
                    "message" => 'Token coretax invalid',
                    "data" => [],
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "length" => 0
                ]);
            } else {
                if(count($jsonResp->data) > 0){
                    if(isset($jsonResp->data[0]->nama_file) || !empty($jsonResp->data[0]->nama_file)){
                        $hcp = $this->getJakRewardsHcpConfig();
                        //return $this->response($jsonResp->data[0]->nama_file); die();
                        $imgData = $hcp->getHCPFile($jsonResp->data[0]->nama_file);

                        if (!empty($imgData) && strlen($imgData) > 500 ) {
                            return $imgData;
                        } else {
                            return $this->response([
                                "status" => http_response_code(),
                                "error" => false,
                                "message" => 'Gambar Struk tidak dapat dibaca',
                                "data" => [],
                                "recordsTotal" => 0,
                                "recordsFiltered" => 0,
                                "length" => 0
                            ]);
                        }

                    } else {
                        return $this->response([
                            "status" => http_response_code(),
                            "error" => false,
                            "message" => $jsonResp->message,
                            "data" => [],
                            "recordsTotal" => 0,
                            "recordsFiltered" => 0,
                            "length" => 0
                        ]);
                    };
                } else {
                    return $this->response([
                        "status" => http_response_code(),
                        "error" => false,
                        "message" => 'Gambar Struk tidak ditemukan',
                        "data" => [],
                        "recordsTotal" => 0,
                        "recordsFiltered" => 0,
                        "length" => 0
                    ]);
                };
            };
        } catch (\Exception $e) {
              return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $e->getMessage(),
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
        };
    }

    /**
     * EOP-0202: Upload Struk dan EOP-0801: Nomor Struk
     * @param file fileResi
     *
     * @return \Illuminate\Http\JsonResponse ['status', 'message', 'data' => [filename]]
     */
    public function uploadResi(Request $request){
        $messages = [
            'fileResi.required' => 'Struk tidak boleh kosong',
            'fileResi.file' => 'Struk bukan sebuah file',
            'fileResi.mimes' => 'Struk yg diupload harus berekstensi jpeg, jpg, png',
            'fileResi.max' => 'Ukuran Struk tidak boleh melebihi 2MB'
        ];
        $rules = [
            'fileResi' => 'required|file|mimes:jpeg,png|max:2048'
        ];
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $validator->errors(),
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
        }

        //find Struk by resi_id
        /*try {
              $client = new Client();
              $response = $client->get(
                  config('bprd.coretax.url_jakrewards').'/isResiExist/'.$this->_getUserId().'/'.$request->resi_id,
                  array(
                      'headers' => array(
                          'Authorization' => 'Bearer '.config('bprd.coretax.token')
                      )
                  )
              );
            $jsonResp = json_decode($response->getBody()->getContents());

            if(!isset($jsonResp->status)) {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => true,
                    "message" => 'Token coretax invalid',
                    "data" => [],
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "length" => 0
                ]);
                die();
            } else {
                if($jsonResp->message != 'Struk terdaftar'){
                    return $this->response([
                        "status" => http_response_code(),
                        "error" => true,
                        "message" => $jsonResp->message,
                        "data" => [],
                        "recordsTotal" => 0,
                        "recordsFiltered" => 0,
                        "length" => 0
                    ]);
                    die();
                };
            };
        } catch (\Exception $e) {
              return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => 'Terjadi kesalahan. Silahkan hubungi admin!',
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
            die();
        };*/

        try {
            if ($request->hasFile('fileResi')) {
                $dokumen = $request->file('fileResi');
                $filename = 'resi-'.Auth::id().'-'.date('dmYHis').'.'.$dokumen->getClientOriginalExtension();

                //do ocr
                $ocrResi = $this->getNoResi($dokumen);
                //$imgDoc = $this->resizeImg($dokumen);

                $hcp = $this->getJakRewardsHcpConfigTemp();
                $msg = $hcp->uploadHCPFile($dokumen, $filename);
                $obj = new stdClass();
                $obj->filename = $filename;

                $obj->noResi = $ocrResi['no_resi'];
                $obj->scannedResi = $ocrResi['scanned'];

                //update filename pada data Struk
                /*try {
                    $response = $client->post(
                        config('bprd.coretax.url_jakrewards').'/updateResiFileNm',
                        array(
                            'headers' => array(
                                'Authorization' => 'Bearer ' . config('bprd.coretax.token')
                            ),
                            'form_params' =>
                                [
                                    'resi_id' => $request->resi_id,
                                    'nama_file' => $filename
                                ]
                        )
                    );

                    $jsonResp2 = json_decode($response->getBody()->getContents());
                    if($jsonResp2->message == 'Nama file tidak dapat diupdate'){
                        return $this->response([
                            "status" => http_response_code(),
                            "error" => true,
                            "message" => $jsonResp2->message,
                            "data" => [],
                            "recordsTotal" => 0,
                            "recordsFiltered" => 0,
                            "length" => 0
                        ]);
                        die();
                    }
                } catch (\Exception $e) {
                    return $this->response([
                        "status" => http_response_code(),
                        "error" => true,
                        "message" => 'Terjadi kesalahan. Silahkan hubungi admin!',
                        "data" => [],
                        "recordsTotal" => 0,
                        "recordsFiltered" => 0,
                        "length" => 0
                    ]);
                    die();
                };*/

                return $this->response([
                    "status" => http_response_code(),
                    "error" => false,
                    "message" => $msg['code'] == 201 ? "File succesfully uploaded" : null,
                    "data" => [$msg['code'] == 201 ? $obj : null],
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "length" => 0
                ]);
            }
        } catch (\Exception $e) {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $e->getMessage(),
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
        }
    }

    /**
     * EOP-0202: Submit Struk
     * Submit Struk dengan parameter-parameter berikut:
     * @param integer NOMOR_OBJEK_PAJAK (kosong apabila objek pajak baru)
     * @param string NAMA_OBJEK_PAJAK
     * @param integer JENIS_PAJAK_ID
     * @param string ALAMAT_TEMPAT
     * @param string NAMA_FILE
     * @param string NO_RESI
     * @param datetime TANGGAL_TRANSAKSI [y-m-d]
     * @param string NILAI_TRANSAKSI
     * @param string KOORDINAT -> (long,lat) (kosong apabila objek pajak lama)
     *
     * @return \Illuminate\Http\JsonResponse ['status', 'message']
     */
    public function submitResi(Request $request) {
        $messages = [
            'NAMA_OBJEK_PAJAK.required' => 'NAMA_OBJEK_PAJAK tidak boleh kosong',
            'JENIS_PAJAK_ID.required' => 'JENIS_PAJAK_ID tidak boleh kosong',
            'JENIS_PAJAK_ID.integer' => 'JENIS_PAJAK_ID harus berupa integer',
            'ALAMAT_TEMPAT.required' => 'ALAMAT_TEMPAT tidak boleh kosong',
            'NO_RESI.required' => 'NO_RESI tidak boleh kosong',
            'TANGGAL_TRANSAKSI.required' => 'TANGGAL_TRANSAKSI tidak boleh kosong',
            'TANGGAL_TRANSAKSI.date_format' => 'TANGGAL_TRANSAKSI format tanggal harus Y-m-d, cth: 2021-05-10',
            'NILAI_TRANSAKSI.required' => 'NILAI_TRANSAKSI tidak boleh kosong',
            'NILAI_PAJAK.numeric' => 'NILAI_PAJAK harus berupa angka',
            'NAMA_FILE.required' => 'NAMA_FILE tidak boleh kosong',
        ];
        $rules = [
            'NAMA_OBJEK_PAJAK' => 'required',
            'JENIS_PAJAK_ID' => 'required|integer',
            'ALAMAT_TEMPAT' => 'required',
            'NO_RESI' => 'required',
            'TANGGAL_TRANSAKSI' => 'required|date_format:Y-m-d',
            'NILAI_TRANSAKSI' => 'required|integer',
            'NILAI_PAJAK' => 'numeric',
            'NAMA_FILE' => 'required',
        ];
        if ($request->NOMOR_OBJEK_PAJAK) {
            $request->merge(['STATUS_OBJEK_PAJAK' => 'Lama']);
        } else {
            $messages['KOORDINAT.required'] = 'KOORDINAT tidak boleh kosong';
            $rules['KOORDINAT'] = 'required';
            $request->merge(['STATUS_OBJEK_PAJAK' => 'Usulan']);
        }

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $validator->errors(),
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
            die();
        }

        //cek apakah Struk available untuk di-submit
        try {
            $client = new Client();
            $response = $client->get(
                config('bprd.coretax.url_jakrewards').'/cekPeriodeAktifResi?nomorResi='.$request->NO_RESI.'&tanggalTransaksi='.$request->TANGGAL_TRANSAKSI,
                array(
                    'headers' => array(
                        'Authorization' => 'Bearer '.config('bprd.coretax.token')
                    )
                )
            );

            $jsonResp = json_decode($response->getBody()->getContents());

            if(!isset($jsonResp->status)) {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => true,
                    "message" => 'Token coretax invalid',
                    "data" => [],
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "length" => 0
                ]);
                die();
            } else {
                if($jsonResp->message != 'Sukses'){
                    return $this->response([
                        "status" => http_response_code(),
                        "error" => true,
                        "message" => $jsonResp->message,
                        "data" => [],
                        "recordsTotal" => 0,
                        "recordsFiltered" => 0,
                        "length" => 0
                    ]);
                    die();
                };
            };
        } catch (\Exception $e) {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $e->getMessage(),
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
            die();
        };

        if ($this->_getUserId() == 0){
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => 'Terjadi kesalahan. Silahkan hubungi admin!',
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
            die();
        }

        try {
            $client = new Client();
            $response = $client->post(
                config('bprd.coretax.url_jakrewards').'/submitResi',
                array(
                    'headers' => array(
                        'Authorization' => 'Bearer ' . config('bprd.coretax.token')
                    ),
                    'form_params' =>
                        [
                            'PENGGUNAID' => $this->_getUserId(),
                            'NOMOR_OBJEK_PAJAK' => $request->NOMOR_OBJEK_PAJAK ? $request->NOMOR_OBJEK_PAJAK : null,
                            'NAMA_OBJEK_PAJAK' => $request->NAMA_OBJEK_PAJAK,
                            'KOORDINAT' => $request->KOORDINAT ? $request->KOORDINAT : null,
                            'NO_RESI' => $request->NO_RESI,
                            'NILAI_TRANSAKSI' => $request->NILAI_TRANSAKSI,
                            'TANGGAL_TRANSAKSI' => $request->TANGGAL_TRANSAKSI,
                            'STATUS_OBJEK_PAJAK' => $request->STATUS_OBJEK_PAJAK,
                            'JENIS_PAJAK_ID' => $request->JENIS_PAJAK_ID,
                            'ALAMAT_TEMPAT' => $request->ALAMAT_TEMPAT,
                            'NILAI_PAJAK' => $request->NILAI_PAJAK ? $request->NILAI_PAJAK : null,
                            'NAMA_FILE' => $request->NAMA_FILE
                        ]
                )
            );

            $jsonResp = json_decode($response->getBody()->getContents());

            $data = [];
            if(isset($jsonResp->data)){
                $data = array($jsonResp->data);

                if(isset($jsonResp->data->ID)){
                    $jsonResp->data->RESI_ID = $jsonResp->data->ID;
                    unset($jsonResp->data->id);
                    unset($jsonResp->data->ID);
                };
            };
            return $this->response([
                "status" => http_response_code(),
                "error" => false,
                "message" => $jsonResp->message,
                "data" => $data,
                "recordsTotal" => 1,
                "recordsFiltered" => 1,
                "length" => 1
            ]);
        } catch (\Exception $e) {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => $e->getMessage(),
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
        };
    }

    private function resizeImg($imgDoc){
        $sourceProperties = getimagesize($imgDoc);
        $imageType = $sourceProperties['mime'];

        switch ($imageType) {
            case 'image/png':
                $imageResourceId = imagecreatefrompng($imgDoc);
                $targetLayer = $this->imageResize($imageResourceId, $sourceProperties[0], $sourceProperties[1]);
                break;

            case 'image/jpeg':
                $imageResourceId = imagecreatefromjpeg($imgDoc);
                $targetLayer = $this->imageResize($imageResourceId,$sourceProperties[0],$sourceProperties[1]);
                break;

            default:
                $targetLayer = $imgDoc; //tdk diresize
                break;
        };

        return $targetLayer;
    }

    private function imageResize($image, $w, $h) {
        $oldw = imagesx($image);
        $oldh = imagesy($image);
        $temp = imagecreatetruecolor($w, $h);
        imagecopyresampled($temp, $image, 0, 0, 0, 0, $w, $h, $oldw, $oldh);
        return $temp;
    }

    private function getJakRewardsHcpConfig() {
        return new HCPHelper([
            'base_url' => config('bprd.hcp.jakrewards.api_url'),
            'username' => config('bprd.hcp.jakrewards.api_username'),
            'password' => config('bprd.hcp.jakrewards.api_password'),
            'path' => config('bprd.hcp.jakrewards.api_path')
        ]);
    }

    private function getJakRewardsHcpConfigTemp() {
        return new HCPHelper([
            'base_url' => config('bprd.hcp.jakrewards.api_url'),
            'username' => config('bprd.hcp.jakrewards.api_username'),
            'password' => config('bprd.hcp.jakrewards.api_password'),
            'path' => config('bprd.hcp.jakrewards.api_path').'/temp'
        ]);
    }

    private function getNoResi($resi) {
        $imgType = exif_imagetype($resi);
        if($imgType == 3) $processedDok = imagecreatefrompng($resi);
        else if($imgType == 2) $processedDok = imagecreatefromjpeg($resi);
        else {
            return array(
                'no_resi' => '',
                'scanned' => null
            );
            die();
        };

        /*if ($resi->getClientOriginalExtension() == 'png') {
            $processedDok = imagecreatefrompng($resi);
        } else {
            $processedDok = imagecreatefromjpeg($resi);
        };*/

        imagefilter($processedDok, IMG_FILTER_GRAYSCALE);
        //imagefilter($processedDok, IMG_FILTER_SMOOTH, 50);
        ob_start();
        imagepng($processedDok, null, 9);
        $size = ob_get_length();
        $data = ob_get_clean();
        if (ob_get_length()) ob_end_clean();

        $ocr = new TesseractOCR();
        try{
            $ocr->imageData($data, $size);
            $scanned = array($ocr->run());

            $keywords = config('bprd.jakrewards_keywords_ocr');
            $keyword_base = explode(',', $keywords);

            $adds = array("no", "id", "#");

            foreach ($keyword_base as $word){
              foreach ($adds as $add){
                $keyword_base[] = $word . ".";
                if($word != $add){
                  $keyword_base[] = $word . $add;
                }
                if($add != "."){
                  $keyword_base[] = $add . "." . $word;
                }
              }
            }

            $trailings = array("", ":");

            $keyword_resi = array();
            foreach($keyword_base as $k){
                foreach ($trailings as $t) {
                  $keyword_resi[] = $k . $t;
                }
            }

            $ignore_list = array("+", "*", ",", ">", "<", "%", "\"", "\'", "“", "|", "●", "\t");

            foreach($scanned as $string) {
                $no_resi = "";
                $found = false;

                if(!$found) {
                    foreach($ignore_list as $char) {
                        $string = str_replace($char, "", $string);
                    }

                    $lines = explode("\n", $string);

                    foreach($lines as $line) {
                        $tokens = explode(" ", $line);
                        foreach($tokens as $i=>$token) {
                            if(in_array(strtolower($token), $keyword_resi)){
                                $found = true;
                                if($found) {
                                    // get no Struk
                                    for($step_token = 1; $i+$step_token < sizeof($tokens); $step_token++){
                                        if(strlen($tokens[$i+$step_token]) >= 3 && preg_match('~[0-9]+~', $tokens[$i+$step_token])){
                                            $no_resi = $tokens[$i+$step_token];
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            };

            return array(
                'no_resi' => $no_resi,
                'scanned' => $scanned
            );
        } catch (\Exception $e) {
            return array(
                'no_resi' => '',
                'scanned' => null
            );
        };
    }

    /**
     * Total Poin per pengguna
     * get total poin endpoin pajak online call API Coretax
     */

    public function getTotalPoin(){
        try {
            $client = new Client();
            $response = $client->get(
                config('bprd.coretax.url_jakrewards').'/getTotalResi/'.$this->_getUserId(),
                array(
                    'headers' => array(
                        'Authorization' => 'Bearer '.config('bprd.coretax.token')
                    )
                )
            );

            $jsonResp = json_decode($response->getBody()->getContents());
            if(!isset($jsonResp->status)) {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => true,
                    "message" => 'Token coretax invalid',
                    "data" => [],
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "length" => 0
                ]);
            } else {
                return $this->response([
                    "status" => http_response_code(),
                    "error" => false,
                    "message" => '',
                    "data" => $jsonResp->data,
                    "recordsTotal" => count($jsonResp->data),
                    "recordsFiltered" => count($jsonResp->data),
                    "length" => count($jsonResp->data)
                ]);
            };
        } catch (\Exception $e) {
            return $this->response([
                "status" => http_response_code(),
                "error" => true,
                "message" => 'Terjadi kesalahan. Silahkan hubungi admin!',
                "data" => [],
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "length" => 0
            ]);
        };
    }

    public function getMyString(Request $request ){
        $obj = new stdClass();
        $obj->pesan = $request -> pesan;

        return $this->response([
            "status" => 200,
            "data" => $obj
        ]);
    }
}
