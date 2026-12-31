<?php

namespace App\Http\Controllers\WP;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use PDF;
use Mail;
use App\Model\User;
use App\Model\VRetribusi;
use App\Model\LogRetribusi;
use Illuminate\Support\Facades\DB;
use App\Model\Thread;
use App\Helpers\HCPHelper;
use DateTime;
use Ixudra\Curl\Facades\Curl;
use Yajra\DataTables\DataTables;
use GuzzleHttp\Client;
use Illuminate\Contracts\Encryption\DecryptException;

class RetribusiControllerMobile extends Controller
{


    public function __construct()
    {
    }

    public function index(Request $request)
    {
        // $this->middleware('auth:oauth'); 
        $user = auth('oauth')->user();
        // Auth::login($user);

        if ($user) {
            $data_nik = $user->nik_npwp_nokehakiman;
        } else {
            $data_nik = "";
        }
        return $this->jaki_retribusi();
    }

    public function jaki_retribusi()
    {
        $user = auth('oauth')->user();
        if ($user) {
            $data_nik = $user->nik_npwp_nokehakiman;
        } else {
            $data_nik = '';
        }
        $title = 'Retribusi';
        if(!empty($data_nik)){
            $drets = $this->getPendapatanList($data_nik);
        } else {
            $drets = '';
        }
        return view('wp.jaki_retribusi.index', compact('title', 'drets', 'data_nik'));
    }

    public function get_modheader()
    {
        $token = request()->bearerToken();

        return $token;
    }


    function getPendapatanList($ids){

        $url = config('bprd.retribusi.penetapan.url');
        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => $url. '/api/services/list-penetapan?NO_IDENTITAS='.$ids,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'GET',
          CURLOPT_HTTPHEADER => array(
            'X-APP-SOURCE: JAKI',
            'Authorization: Bearer QAotOanbhzaY9rB-CBv5XG9NzZyEzoBN',
            
          ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        $result = json_decode($response,true);
        if ($result['error']== true) {
                $result = array(
                    // 'no_skrd' =>'',
                    // 'tanggal_penetapan' =>'',
                    // 'tanggal_jatuh_tempo' =>'',
                    // 'nama_rekening_pokok' =>'',
                    // 'nilai_retribusi' =>'',
                    // 'status' =>''
                );
            return  $result;

        } else {
        return  json_decode($response,true)['data'];
        }
    }
    


    public function storelogRetribusiActionSearch(Request $request)
    {

        // $user = Auth::User();
        $user = auth('oauth')->user();
        $queryLog = new LogRetribusi();
        $queryLog->nik_npwp = $request->get('nik');
        $queryLog->no_penetapan = '';
        $queryLog->audit_date = date('Y-m-d H:i:s');
        $queryLog->source = 'Jaki';
        $queryLog->action = 'Search';
        if ($user == '') {
            $queryLog->userid = 0;
        } else {
            $queryLog->userid = $user->userid;
        }
        $queryLog->save();
    }


    public function storelogRetribusiActionCetakSSRD(Request $request)
    {
        // $nik = decrypt($request->get('nik'));
        // $nop = decrypt($request->get('nop'));
        $nik = ($request->get('nik'));
        $nop = ($request->get('nop'));
        $user = auth('oauth')->user();
        // $user = Auth::User();
        //$queryLog = DB::connection('oracle2')->table('LOG_RETRIBUSI');
        $queryLog = new LogRetribusi();
        $queryLog->nik_npwp = $nik;
        $queryLog->no_penetapan = $nop;
        //$queryLog->result = 
        $queryLog->audit_date = date('Y-m-d H:i:s');
        $queryLog->source = 'Jaki';
        $queryLog->action = 'Cetak SSRD';
        if ($user == '') {
            $queryLog->userid = 0;
        } else {
            $queryLog->userid = $user->userid;
        }
        $queryLog->save();
    }


    public function storelogRetribusiActionCetakSKRD(Request $request)
    {
        // $nik = decrypt($request->get('nik'));
        // $nop = decrypt($request->get('nop'));
        $nik = ($request->get('nik'));
        $nop = ($request->get('nop'));
        $user = auth('oauth')->user();
        // $user = Auth::User();
        $queryLog = new LogRetribusi();
        $queryLog->nik_npwp = $nik;
        $queryLog->no_penetapan = $nop;
        $queryLog->audit_date = date('Y-m-d H:i:s');
        $queryLog->source = 'Jaki';
        $queryLog->action = 'Cetak SKRD';
        if ($user == '') {
            $queryLog->userid = 0;
        } else {
            $queryLog->userid = $user->userid;
        }
        $queryLog->save();
    }

    public function jsonRetribusi(Request $request)
    {   
        $user = $request->get('nik');
        $data = $this->getPendapatanList($user);
        echo json_encode($data);
    }

    public function jsonRetribusiStatus(Request $request)
    {
        $user = $request->get('nik');
        $status = $request->get('status');
        $data = $this->getPendapatanList($user);
        if (is_string($data)) {
            $data = json_decode($data, true);
        }
        if ($status === null || $status === "") {
            echo json_encode($data);
        } else {
            $filteredData = array_filter($data, function ($item) use ($status) {
                return $item['STATUS'] === $status;
            });
            if (count($filteredData) > 0) {
                echo json_encode(array_values($filteredData));
            } else {
                echo json_encode([]);
            }
        }
    }

    public function jsonRetribusiTahun(Request $request)
    {
        $user = $request->get('nik');
        $data = $this->getPendapatanList($user);
        if (is_string($data)) {
            $data = json_decode($data, true);
        }
        $tahun = $request->get('tahun');
        if ($tahun === null || $tahun === "") {
            echo json_encode($data);
        } else {
            $filteredData = array_filter($data, function ($item) use ($tahun) {
                $penetapanYear = date('Y', strtotime($item['TANGGAL_PENETAPAN']));
                return $penetapanYear === $tahun;
            });
            if (count($filteredData) > 0) {
                echo json_encode(array_values($filteredData));
            } else {
                echo json_encode([]);
            }
        }
    }


    function cetakSSRD(Request $request)
    {
        $url = config('bprd.retribusi.ssrd_skrd.url');
        $token = config('bprd.retribusi.ssrd_skrd.token');
        // $ids = decrypt($request->get('id'));
        $ids = ($request->get('id'));
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HEADER, 1);

        curl_setopt_array($ch, array(
            CURLOPT_URL => $url . '/api/services/get-surat?jenis=SSRD&no_penetapan=' . $ids,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $token,
            ),
        ));
        $response = curl_exec($ch);
        curl_close($ch);
        $body = json_encode($response);
        if ($body == false) {
            $result['error'] = false;
        } else {
            $result['error'] = true;
        }
        echo json_encode($result);
    }

    function cetakSKRD(Request $request)
    {
        $url = config('bprd.retribusi.ssrd_skrd.url');
        $token = config('bprd.retribusi.ssrd_skrd.token');

        // $ids = decrypt($request->get('id'));
        $ids = ($request->get('id'));
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HEADER, 1);

        curl_setopt_array($ch, array(
            CURLOPT_URL => $url . '/api/services/get-surat?jenis=SKRD&no_penetapan=' . $ids,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $token,

            ),
        ));
        $response = curl_exec($ch);
        curl_close($ch);
        $body = json_encode($response);
        if ($body == false) {
            $result['error'] = false;
        } else {
            $result['error'] = true;
        }
        echo json_encode($result);
    }



    function pdfSSRD($id)
    {
        $url = config('bprd.retribusi.ssrd_skrd.url');
        $token = config('bprd.retribusi.ssrd_skrd.token');

        // $ids = decrypt($id);
        $ids = ($id);
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url . '/api/services/get-surat?jenis=SSRD&no_penetapan=' . $ids,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $token,
            ),
        ));
        header('Content-type: application/pdf');
        header('Content-disposition: attachment; filename=SSRD.pdf');
        $response = curl_exec($curl);
        curl_close($curl);
        echo $response;
    }

    function pdfSKRD($id)
    {
        $url = config('bprd.retribusi.ssrd_skrd.url');
        $token = config('bprd.retribusi.ssrd_skrd.token');
        // $ids = decrypt($id);
        $ids = ($id);
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url . '/api/services/get-surat?jenis=SKRD&no_penetapan=' . $ids,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $token,
            ),
        ));
        header('Content-type: application/pdf');
        header('Content-disposition: attachment; filename=SKRD.pdf');
        $response = curl_exec($curl);
        curl_close($curl);
        echo $response;
    }
}