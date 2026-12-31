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

class RetribusiController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth:web');
    }

    

    public function index()
    {
        $user = Auth::User();
        //$nik = encrypt($user->nik_npwp_nokehakiman);
        $title = 'Retribusi';
        $drets = $this->getPendapatanList($user->nik_npwp_nokehakiman);
        // $drets = DB::connection('oracle2')->table('V_PENDAPATAN')->select('*')
        // ->paginate(10);
        return view('wp.retribusi.index', compact( 'user', 'title'));
    }
    public function indexwebview()
    {
        $user = Auth::User();
        //$nik = encrypt($user->nik_npwp_nokehakiman);
        $title = 'Retribusi';
        $drets = $this->getPendapatanList($user->nik_npwp_nokehakiman);
        return view('wp.jaki_retribusi.index', compact( 'user', 'title'));
    }

    public function storelogRetribusiActionSearch(Request $request)
    {

            $user = Auth::User();
            $queryLog = new LogRetribusi();
            $queryLog->nik_npwp = $request->get('nik');
            $queryLog->no_penetapan = '';
            $queryLog->audit_date = date('Y-m-d H:i:s');
            $queryLog->source = 'PajakOnline';
            $queryLog->action = 'Search';
            $queryLog->userid = $user->userid;
            $queryLog->save();
        
    }


    public function storelogRetribusiActionCetakSSRD(Request $request)
    {
        $nik = decrypt($request->get('nik'));
        $nop = decrypt($request->get('nop'));
        $user = Auth::User();
        //$queryLog = DB::connection('oracle2')->table('LOG_RETRIBUSI');
        $queryLog = new LogRetribusi();
        $queryLog->nik_npwp = $nik;
        $queryLog->no_penetapan = $nop;
        //$queryLog->result = 
        $queryLog->audit_date = date('Y-m-d H:i:s');
        $queryLog->source = 'PajakOnline';
        $queryLog->action = 'Cetak SSRD';
        $queryLog->userid = $user->userid;
        $queryLog->save();
    }


    public function storelogRetribusiActionCetakSKRD(Request $request)
    {
        $nik = decrypt($request->get('nik'));
        $nop = decrypt($request->get('nop'));
        $user = Auth::User();
        $queryLog = new LogRetribusi();
        $queryLog->nik_npwp = $nik;
        $queryLog->no_penetapan = $nop;
        $queryLog->audit_date = date('Y-m-d H:i:s');
        $queryLog->source = 'PajakOnline';
        $queryLog->action = 'Cetak SKRD';
        $queryLog->userid = $user->userid;
        $queryLog->save();
    }



    public function jsonRetribusi(Request $request)
    {
        
    $data = $this->getPendapatanList($request->get('nik'));
    $formattedData = [];
    
    foreach ($data as $item) {
        $formattedData[] = [
            'no_penetapan' => $item['NO_PENETAPAN'],
            'sub_nama_rekening' => $item['SUB_NAMA_REKENING'],
            'tanggal_penetapan' => $item['TANGGAL_PENETAPAN'],
            'tanggal_transaksi' => $item['TANGGAL_TRANSAKSI'],
            'tanggal_jatuh_tempo' => $item['TANGGAL_JATUH_TEMPO'],
            'status' => $item['STATUS'],
            'no_identitas' => $item['NO_IDENTITAS'],
            'pengurangan_pokok' =>  $item['PENGURANGAN_POKOK'],
            'nama_rekening_pokok' => $item['NAMA_REKENING_POKOK'] . ' (' . $item['SUB_NAMA_REKENING'] . ')',
            'jumlah_pokok' => (($item['JUMLAH_POKOK'])),
        ];
            
    }
       
        return DataTables::of($formattedData)
            ->addIndexColumn()
            ->addColumn('no_skrd', function ($formattedData) {
                $skrd =   $formattedData['no_penetapan'];
                return $skrd;
            })

            ->addColumn('nama_rekening_pokok', function ($formattedData) {
                $nama_rek_pokok =   $formattedData['nama_rekening_pokok'] . ' (' . $formattedData['sub_nama_rekening'] . ')';
                return $nama_rek_pokok;
            })
            ->addColumn('nilai_retribusi', function ($formattedData) {
                $nilai =  'Rp. '. number_format(intval($formattedData['jumlah_pokok']) - intval($formattedData['pengurangan_pokok']));
                return $nilai;
            })
            ->addColumn('action', function ($formattedData) {
                $nop = encrypt($formattedData['no_penetapan']);
                $nik = encrypt($formattedData['no_identitas']);
                //$nop = encrypt('2220000911');//testing data pdf
                //if ($data->status != "Dibayar") {
                $actionBtn = " 
                    <button style='margin-bottom:10px' type='button' class='btn btn-primary' title='Cetak SKRD' onclick='return cetakSKRD(\"{$nop}\",\"{$nik}\")'
                    data-type='confirm'><i class='fa fa-print'></i> Cetak SKRD</button>

                    <button type='button' class='btn btn-danger' title='Cetak SSRD' onclick='return cetakSSRD(\"{$nop}\",\"{$nik}\")'
                    data-type='confirm'><i class='fa fa-print'></i> Cetak SSRD</button>
                    ";
                return $actionBtn;
                // }
            })
            ->rawColumns(['no_skrd', 'nilai_retribusi', 'action'])
            ->toJson();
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
            'X-APP-SOURCE: PAJOL',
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

    function cetakSSRD(Request $request)
    {
        $url = config('bprd.retribusi.ssrd_skrd.url');
        $token = config('bprd.retribusi.ssrd_skrd.token');
        $ids = decrypt($request->get('id'));
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HEADER, 1);
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url. '/api/services/get-surat?jenis=SSRD&no_penetapan=' . $ids,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer '.$token,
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
    
        $ids = decrypt($request->get('id'));
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HEADER, 1);

        curl_setopt_array($ch, array(
            CURLOPT_URL => $url.'/api/services/get-surat?jenis=SKRD&no_penetapan='. $ids,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer '.$token,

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
        
        $ids = decrypt($id);
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url. '/api/services/get-surat?jenis=SSRD&no_penetapan=' . $ids,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer '.$token,
            ),
        ));
        header('Content-type: application/pdf');
        $response = curl_exec($curl);
        curl_close($curl);
        echo $response;
    }

    function pdfSKRD($id)
    {
        $url = config('bprd.retribusi.ssrd_skrd.url');
        $token = config('bprd.retribusi.ssrd_skrd.token');
        $ids = decrypt($id);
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
                'Authorization: Bearer '.$token,
            ),
        ));
        header('Content-type: application/pdf');
        $response = curl_exec($curl);
        curl_close($curl);
        echo $response;
    }
}
