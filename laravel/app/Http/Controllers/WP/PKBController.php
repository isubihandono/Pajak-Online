<?php

namespace App\Http\Controllers\WP;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use DB;
use PDF;
use Mail;
use App\Model\BillPKB;
use App\Model\RefPKB;

use App\Model\MasterPelayanan;
use App\Model\MasterPelayananHistory;
use App\Model\DPelayananLaporJual;
use App\Model\DPelayananLaporJualHistory;
use App\Model\DPendukungPelayanan;
use App\Model\PelayananPetugas;
use App\Model\Pelayanan;
use App\Model\DPelayananSKPOnline;

use App\Mail\LaporJualKirimOTP;
use App\Model\Thread;
use App\Helpers\HCPHelper;
use DateTime;
use Ixudra\Curl\Facades\Curl;

class PKBController extends Controller
{
    const KDJENISREF = 1;
    const KdPelayananLaporJual = 155;
    const JenisPelayananLaporJual = 'LAPOR JUAL';
    const KdPelayananSKPOnline = 157;
    const JenisPelayananSKPOnline = 'SKP';

    public function __construct()
    {
            $this->middleware('auth:web');
    }

    public function webService($nik_npwp_nokehakiman){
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
        $objects=json_decode($response,true);
        return $objects;
    }

    public function webService_filter($nik_npwp_nokehakiman){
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
        $objects=json_decode($response,true);
        $status_blokir = 'TIDAK DIBLOKIR';
        $filtered = [];

        if (strlen($nik_npwp_nokehakiman) > 15 && $objects != null)  {
            $filtered = array_filter($objects, function ($var) use ($status_blokir){
                return($var['STATUS_BLOKIR'] == $status_blokir);
            });
        }

        return $filtered;
    }

    public function index()
    {
        $user = Auth::User();
        $title = 'Pajak Kendaraan Bermotor';
        $objects = $this->webService_filter($user->nik_npwp_nokehakiman);
        // dd($objects);
        $jenisPelayanan = Pelayanan::where('statusaktif', 1)->whereHas('persyaratans', function ($q) {
            $q->where('jenispersyaratan', self::KDJENISREF);
        })->select('pelayananid', 'pelayanan')->orderBy('pelayananid')->get();
        // dd(!isset($objects['pesan']));

        $dpel = DPelayananSKPOnline::select('TBL_D_PELAYANAN_SKPONLINE.*', 'TBL_REF_STS_PELAYANAN.id AS id_status', 'TBL_REF_STS_PELAYANAN.keterangan', 'TBL_MASTER_PELAYANAN.status as mp_status')
                ->leftjoin('TBL_MASTER_PELAYANAN', 'TBL_D_PELAYANAN_SKPONLINE.masterpelayananid', '=', 'TBL_MASTER_PELAYANAN.id')
                ->leftjoin('TBL_REF_STS_PELAYANAN', 'TBL_REF_STS_PELAYANAN.id', '=', 'TBL_MASTER_PELAYANAN.status')
                ->whereNotIn('TBL_MASTER_PELAYANAN.status', [0, 1])
                ->where('TBL_D_PELAYANAN_SKPONLINE.niknpwp_wp', '=', $user->nik_npwp_nokehakiman)
                ->orWhere('TBL_D_PELAYANAN_SKPONLINE.userid', '=', $user->userid)
                ->orderby('TBL_D_PELAYANAN_SKPONLINE.tglpermohonan', 'DESC')
                ->get();
        // $objects = DB::SELECT("SELECT * from vw_ref_pkb where NOKTP  ='3175091111911001'");
        // dd($objects[0]);
        return view('wp.pkb.index', compact('objects', 'user', 'title', 'jenisPelayanan','dpel'));
    }

    public function pkb_detail(Request $request)
    {
        $user = Auth::User();
        $objectWS = $this->webService($user->nik_npwp_nokehakiman);
        $kendaraanDetail = $this->_getKendaraanByNopol($request->nopol);
        $object = [];
        foreach ($objectWS as $dataWS) {
            if (array_search($request->nopol, $dataWS)) {
                $dataWS['NILAI_JUAL'] = "Rp. " . fnumber($dataWS['NILAI_JUAL']);
                $dataWS['MASA_PAJAK'] = fdate($dataWS['MASA_PAJAK']);
                $object = array_merge($object, $dataWS);
                if (array_key_exists('nama', $kendaraanDetail)) { // if data is get existing data
                    $object = array_merge($object, $kendaraanDetail);
                }
            }
        }
        // dd($object);
        return json_encode($object);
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

    public function get_dtpembayaran(Request $request)
    {
        $columns = array(
            0 => 'no',
            1 => 'nama',
            2 => 'alamat',
            3 => 'merek',
            4 => 'type',
            5 => 'pkbpk',
            6 => 'pkbdd'
        );

        $nopol=substr(str_replace(" ", "", $request->nopol),1);
        $totalPembayaran = BillPKB::where('nopol', $nopol)->count();
        $totalFiltered = $totalPembayaran;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        if ($order == 'no') {
            $order = 'tglbay';
            $dir = 'desc';
        }
        if (empty($request->input('search.value'))) {
            $pembayarans = BillPKB::where('nopol', $nopol)
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $pembayaran = BillPKB::where('nopol', $nopol)->where(function($query) use ($search) {
                    $query->whereRaw('lower(nama) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(alamat) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(merek) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(type) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(pkbpk) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(pkbdd) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tglbay) LIKE (?)', "%{$search}%");
                });
            $pembayarans = $pembayaran
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $totalFiltered = $pembayaran->count();
        }
        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPembayaran),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $pembayarans,
        );


        echo json_encode($json_data);
    }

    public function get_dtpelayanan(Request $request)
    {
        $user = auth()->user();

        $columns = array(
            0 => 'no',
            1 => 'nopol',
            2 => 'tgl_penyerahan',
            3 => 'nama_pembeli',
            4 => 'status',
            5 => 'keterangan'
        );

        $objects = collect($this->webService($user->nik_npwp_nokehakiman));
        $datas = [];
        if (count($objects) > 0) {
            foreach ($objects as $key => $object) {
                $nopol = substr(str_replace(" ", "", $object['NOPD']),1);
                $dpel = DPelayananLaporJual::where('nopol', $nopol)->where('niknpwp_pelapor', $user->nik_npwp_nokehakiman)->first();
                $datas[$key]['nopol'] = $object['NOPD'];
                $datas[$key]['tgl_penyerahan'] = '';
                $datas[$key]['nama_pembeli'] = '';
                $datas[$key]['status'] = $object['STATUS_BLOKIR'];
                $datas[$key]['keterangan'] = $object['STATUS_BLOKIR'] == 'TIDAK DIBLOKIR' ? '<a class="btn btn-info" href="'.url('wp/pkb/add_detail_pelayanan/'.$nopol).'">Ajukan Lapor Jual</a>' : '';
                if ($dpel) {
                    $status = $dpel->masterPelayanan->status;
                    $datas[$key]['tgl_penyerahan'] = fdate($dpel->tgl_penyerahan);
                    $datas[$key]['nama_pembeli'] = $dpel->nama_pembeli;
                    $datas[$key]['status'] = $dpel->masterPelayanan->statuspelayanan->keterangan;
                    $datas[$key]['keterangan'] = "<a href='".url('wp/pkb/detail_pelayanan/'.$nopol)."' title='Detail' id='waitingPelayananState-".$nopol."' ><i class='glyphicon glyphicon-th-list'></i></a>";
                    if (in_array($status, [3, 4])) {
                        $datas[$key]['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" onclick="message_pelayanan('.$dpel->id.');" title="Pesan Petugas"><i class="glyphicon glyphicon-envelope"></i></a>';
                    }
                    if (in_array($status, [0, 3])) {
                        $datas[$key]['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href='.url('wp/pkb/edit_pelayanan/'.$nopol.'/'.$user->nik_npwp_nokehakiman.'/'.$dpel->id).' title="Edit Permohonan"><i class="glyphicon glyphicon-edit"></i></a>';
                        $datas[$key]['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return approve_pelayanan('.$dpel->id.');" title="Kirim Permohonan"><i class="glyphicon glyphicon-send"></i></a>';
                    }
                    if ($status == 1) {
                        $datas[$key]['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="kirim_ulang_kode('.$dpel->id.');" title="Kirim Ulang Kode Verifikasi"><i class="glyphicon glyphicon-repeat"></i></a>';
                        $datas[$key]['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="input_kode('.$dpel->id.');" title="Input Kode Verifikasi"><i class="glyphicon glyphicon-open"></i></a>';
                    }
                    if (in_array($status, [0, 1, 3])) {
                        $datas[$key]['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return delete_pelayanan('.$dpel->id.');" title="Hapus Permohonan"><i class="glyphicon glyphicon-trash"></i></a>';
                    }
                    if (in_array($status, [4, 5])) {
                        $datas[$key]['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="'.url('wp/pkb/cetak/'.$dpel->id).'"  title="Cetak Pelayanan" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
                    }
                }
            }
        }

        echo json_encode($datas);
    }

    public function get_dtpelayananskp(Request $request) //JAKI
    {
        $user = auth()->user();

        // $dpel = DPelayananSKPOnline::orderby('tglpermohonan', 'DESC')->get();
        // $dpel = DB::table('TBL_D_PELAYANAN_SKPONLINE')
        //         ->leftjoin('TBL_REF_STS_PELAYANAN', 'TBL_REF_STS_PELAYANAN.id', '=', 'TBL_D_PELAYANAN_SKPONLINE.status')
        //         ->where('TBL_D_PELAYANAN_SKPONLINE.niknpwp_wp', '=', $user->nik_npwp_nokehakiman)
        //         ->orderby('TBL_D_PELAYANAN_SKPONLINE.tglpermohonan', 'DESC')
        //         ->get();

        $dpel = DPelayananSKPOnline::select('TBL_D_PELAYANAN_SKPONLINE.*', 'TBL_REF_STS_PELAYANAN.id AS id_status', 'TBL_REF_STS_PELAYANAN.keterangan', 'TBL_MASTER_PELAYANAN.status as mp_status')
                ->leftjoin('TBL_MASTER_PELAYANAN', 'TBL_D_PELAYANAN_SKPONLINE.masterpelayananid', '=', 'TBL_MASTER_PELAYANAN.id')
                ->leftjoin('TBL_REF_STS_PELAYANAN', 'TBL_REF_STS_PELAYANAN.id', '=', 'TBL_MASTER_PELAYANAN.status')
                ->whereNotIn('TBL_MASTER_PELAYANAN.status', [0, 1])
                ->where('TBL_D_PELAYANAN_SKPONLINE.niknpwp_wp', '=', $user->nik_npwp_nokehakiman)
                ->orWhere('TBL_D_PELAYANAN_SKPONLINE.userid', '=', $user->userid)
                ->orderby('TBL_D_PELAYANAN_SKPONLINE.tglpermohonan', 'DESC')
                ->get();

        echo json_encode($dpel);
    }

    public function get_dtpelayanan_old(Request $request)
    {
        $user = auth()->user();

        $columns = array(
            0 => 'no',
            1 => 'nopol',
            2 => 'merekkbm',
            3 => 'typekbm',
            4 => 'thnbuatkbm',
            5 => 'tgl_penyerahan',
            6 => 'niknpwp_pembeli',
            7 => 'nama_pembeli'
        );

        $nopol=substr(str_replace(" ", "", $request->nopol),1);
        $totalPelayanan = DPelayananLaporJual::where('nopol', $nopol)->where('niknpwp_pelapor', $user->nik_npwp_nokehakiman)->count();
        $totalFiltered = $totalPelayanan;


        $limit = $request->input('length');
        $start = $request->input('start');

        if (empty($request->input('search.value'))) {
            $pelayanans = DPelayananLaporJual::where('nopol', $nopol)
                ->where('niknpwp_pelapor', $user->nik_npwp_nokehakiman)
                ->offset($start)
                ->limit($limit)
                ->get();
        } else {
            $search = $request->input('search.value');
            $pelayanan = DPelayananLaporJual::where('nopol', $nopol)->where('niknpwp_pelapor', $user->nik_npwp_nokehakiman)->where(function($query) use ($search) {
                    $query->whereRaw('lower(nama_pelapor) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(alamat_pelapor) LIKE (?)', "%{$search}%");
                });
            $pelayanans = $pelayanan
                ->offset($start)
                ->limit($limit)
                ->get();

            $totalFiltered = $pelayanans->count();
        }

        $json_data = array();
        if(!empty($pelayanans)){
            foreach ($pelayanans as $object) {

                $MPelayanan = MasterPelayanan::where('id',$object->masterpelayananid)->with('statuspelayanan')->first();

                $object->status = $MPelayanan->statuspelayanan->keterangan;

                $status = $MPelayanan->status;

                $object->keterangan =  "
                    <a href='".url('wp/pkb/detail_pelayanan/'.$object->nopol)."' target='_blank' title='Detail' id='waitingPelayananState-".$object->nopol."' ><i class='glyphicon glyphicon-th-list'></i></a>
                ";

                if (in_array($status, [3, 4])) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" onclick="message_pelayanan('.$object->id.');" title="Pesan Petugas"><i class="glyphicon glyphicon-envelope"></i></a>';
                }

                if (in_array($status, [0, 3])) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href='.url('wp/pkb/edit_pelayanan/'.$object->nopol.'/'.$user->nik_npwp_nokehakiman.'/'.$object->id).' title="Edit Permohonan" target="_blank"><i class="glyphicon glyphicon-edit"></i></a>';
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return approve_pelayanan('.$object->id.');" title="Kirim Permohonan"><i class="glyphicon glyphicon-send"></i></a>';
                }

                if ($status == 1) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="kirim_ulang_kode('.$object->id.');" title="Kirim Ulang Kode Verifikasi"><i class="glyphicon glyphicon-repeat"></i></a>';
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="input_kode('.$object->id.');" title="Input Kode Verifikasi"><i class="glyphicon glyphicon-open"></i></a>';
                }

                if (in_array($status, [0, 1, 3])) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return delete_pelayanan('.$object->id.');" title="Hapus Permohonan"><i class="glyphicon glyphicon-trash"></i></a>';
                }
            }
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPelayanan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $pelayanans,
        );

        echo json_encode($json_data);
    }


    public function add_detail_pelayanan($nopol)
    {
        $object = RefPKB::where("nopol",$nopol)->first();

        $pendukungs = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID, b.MANDATORY, b.LINK_DOKUMEN, b.KETERANGAN_DOKUMEN
        FROM TBL_M_PERSYARATAN a
        JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
        JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
        WHERE A.PELAYANANID =".self::KdPelayananLaporJual."
        order by dokumenid");
        // dd($pendukungs);
        return view('wp.pkb.add_detail_pelayanan', compact('object', 'pendukungs'));
    }

    public function create_pelayanan(Request $request) {
        $user = auth()->user();
        $masterPelayanan = new MasterPelayanan;
        $masterPelayanan->id_pelayanan = self::KdPelayananLaporJual;
        $masterPelayanan->jenispermohonan = self::JenisPelayananLaporJual;
        $masterPelayanan->jenispajak = self::KDJENISREF;
        $masterPelayanan->nop =  $request->nopol;
        $masterPelayanan->entri_by =  $user->nik_npwp_nokehakiman;

        //dd($user);
        if($masterPelayanan->save()) {
            $dPelayanan = new DPelayananLaporJual;
            // PELAPOR
            $dPelayanan->masterpelayananid = $masterPelayanan->id;
            $dPelayanan->niknpwp_pelapor = $user->nik_npwp_nokehakiman;
            $dPelayanan->nama_pelapor = strtoupper($request->nama);
            $dPelayanan->alamat_pelapor = strtoupper($request->alamat);
            $dPelayanan->rt_pelapor = $request->rt;
            $dPelayanan->rw_pelapor = $request->rw;
            $dPelayanan->kode = $request->provinsi.$request->kabkot.$request->kecamatan.$request->kelurahan;
            $dPelayanan->kel_pelapor = kelurahan($request->kabkot, $request->kecamatan, $request->kelurahan);
            $dPelayanan->kec_pelapor = kecamatan($request->kabkot, $request->kecamatan);
            $dPelayanan->dati2_pelapor = kota($request->kabkot);
            $dPelayanan->prov_pelapor = 'DKI JAKARTA';

            //KENDARAAN
            $dPelayanan->nopol = $request->nopol;
            $dPelayanan->merekkbm = $request->merek;
            $dPelayanan->typekbm = $request->type;
            $dPelayanan->thnbuatkbm = $request->thbuat;

            // PEMBELI
            $niknpwp_pembeli = $request->nikpembeli;
            if($request->nikpembeli == null) {
                $niknpwp_pembeli = $request->npwppembeli;
            }
            $dPelayanan->jeniswp_pembeli = $request->pembeli;
            $dPelayanan->niknpwp_pembeli = $niknpwp_pembeli;
            $dPelayanan->nama_pembeli = strtoupper($request->namapembeli);
            $dPelayanan->alamat_pembeli = strtoupper($request->alamatpembeli);
            $dPelayanan->rt_pembeli = $request->rtpembeli;
            $dPelayanan->rw_pembeli = $request->rwpembeli;
            $dPelayanan->kel_pembeli = strtoupper($request->kelurahanpembeli);
            $dPelayanan->kec_pembeli = strtoupper($request->kecamatanpembeli);
            $dPelayanan->dati2_pembeli = strtoupper($request->kabkotpembeli);
            $dPelayanan->prov_pembeli = strtoupper($request->provinsipembeli);
            $dPelayanan->ponsel_pembeli = $request->ponselpembeli;
            $dPelayanan->tgl_penyerahan = $request->tgl_penyerahan;
            $dPelayanan->tglsubmit = date('Y-m-d H:i:s');
            $dPelayanan->device_id = 'PajakOnline';

            if($dPelayanan->save()) {
                $pelayananId = self::KdPelayananLaporJual;
                $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID
                    FROM TBL_M_PERSYARATAN a
                    JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
                    JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
                    WHERE A.PELAYANANID ='$pelayananId'
                    order by dokumenid");

                foreach($dataPendukung as $pendukung){
                    if($request->hasFile('imagedokumenpendukung'.$pendukung->dokumenid)) {
                        $dokumen = $request->file('imagedokumenpendukung'.$pendukung->dokumenid);
                        $folder = auth()->user()->nik_npwp_nokehakiman.'depepe';
                        $pajakonlinefiles = config('bprd.pajakonlinefiles');
                        $destination = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
                        $filename = str_replace('/', '_', $pendukung->dokumen).date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                        $dokumen->move($destination, $filename);
                        $dPendukung = new DPendukungPelayanan;
                        $dPendukung->idmpelayanan = $masterPelayanan->id;
                        $dPendukung->dokumenid = $pendukung->dokumenid;
                        $dPendukung->filelampiran = $filename;
                        $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                        $dPendukung->save();
                    }
                }
            }
        }

        session()->flash('success', "Pembuatan pelayanan lapor jual telah berhasil");
        return redirect('wp/pkb')->with(['tabactive'=>'pelayanan', 'pelayananid'=>155]);
    }

    public function checkskp(Request $request) //JAKI
    {
        $user = Auth::User();
        $object = $this->webService_filter($user->nik_npwp_nokehakiman);
        $skp = [];
        $data = [];
        $data['nopol'] = '';
        $data['nopol_angka'] = '';
        $data['nopol_huruf'] = '';
        $data['nopol_tanpa_plat'] = '';
        $data['status'] = '';
        if ($request->nopol_angka) {
            $nopol_angka = substr("0000".$request->nopol_angka,-4,4);
            $nopol_huruf = strtoupper($request->nopol_huruf);

            $nopol = 'B'.$nopol_angka.$nopol_huruf;
            // dd($nopol);
            $data['nopol_angka'] = $nopol_angka;
            $data['nopol_huruf'] = $nopol_huruf;
            $data['nopol'] = $nopol;
            $data['nopol_tanpa_plat'] = $nopol_angka.$nopol_huruf;
            $skp = $this->_getKendaraanByNopol($nopol);
            if (!$skp) {
                $data['status'] = 'NOPOL tidak ditemukan!!';
                $data['pkblama'] = false;
            } else {
                if ($skp['status'] != "$nopol TIDAK DITEMUKAN" && !strpos($skp['status'], "BLOKIR") && !strpos($skp['status'], "DIJUAL")) {
                    $mpajak = $skp['pkblama'];
                    if ( date("Y-m-d", strtotime(date("Y-m-d", strtotime($mpajak)) . " + 1 year")) < date('Y-m-d') ) {
                        $data['pkblama'] = true;
                        $data['status'] = 'Silahkan lanjutkan pendaftaran SKP dengan klik tombol FORMULIR SKP pada bagian pojok kanan bawah.';
                    } else{
                        $data['pkblama'] = false;
                        $data['status'] = 'Pendaftaran SKP tidak dapat dilanjutkan karena jatuh tempo kurang dari 1 tahun';
                    }
                } elseif($skp['status'] == "NOPOL DIBLOKIR POLISI"){
                    $data['status'] = 'NOPOL diblokir Polisi!!';
                    $data['pkblama'] = false;
                } elseif($skp['status'] == "NOPOL SUDAH DIJUAL"){
                    $data['status'] = 'NOPOL sudah dijual!!';
                    $data['pkblama'] = false;
                } else {
                    $data['status'] = 'NOPOL tidak ditemukan!!';
                    $data['pkblama'] = false;
                }
            }
        }
        return view('wp.pkb.checkskp', compact('object', 'data'));
    }

    public function add_detail_pelayanan_skp($nopol,$nopol_tanpa_plat) //JAKI
    {
        $objects = DB::select("SELECT * FROM VW_REF_PKB WHERE NOPOL = '".$nopol_tanpa_plat."' AND ROWNUM = 1");
        foreach($objects as $obj){
            $trimobj = trim($obj->noktp);
        }
        // RefPKB::where("nopol","'".$nopol_tanpa_plat."'")->first();
        // $mpajak = DateTime::createFromFormat('dmY', $objects["mpajak"])->format('Y-m-d');
        $skp = $this->_getKendaraanByNopol($nopol);

        $pendukungs = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID, b.MANDATORY, b.LINK_DOKUMEN, b.KETERANGAN_DOKUMEN
        FROM TBL_M_PERSYARATAN a
        JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
        JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
        WHERE A.PELAYANANID =".self::KdPelayananSKPOnline."
        order by dokumenid");
        // dd($pendukungs);
        return view('wp.pkb.add_detail_pelayanan_skp', compact('objects', 'skp', 'pendukungs', 'trimobj'));
    }

    public function create_pelayanan_skp(Request $request) {
        $user = auth()->user();
        $masterPelayanan = new MasterPelayanan;
        $masterPelayanan->id_pelayanan = self::KdPelayananSKPOnline;
        $masterPelayanan->jenispermohonan = self::JenisPelayananSKPOnline;
        $masterPelayanan->jenispajak = self::KDJENISREF;
        $masterPelayanan->nop = preg_replace('/^./', '', $request->nopol);
        $masterPelayanan->status =  '2';
        $masterPelayanan->entri_by =  $user->nik_npwp_nokehakiman;

        //dd($user);
        if($masterPelayanan->save()) {
            $dPelayananskp = new DPelayananSKPOnline;
            // Wajib Pajak
            $dPelayananskp->masterpelayananid = $masterPelayanan->id;
            $dPelayananskp->jeniswp = $request->jenis_wp;
            $niknpwp_wp = $request->nikwp;
            if($request->nikwp == null) {
                $niknpwp_wp = $request->npwpwp;
            }
            $dPelayananskp->niknpwp_wp = preg_replace("/[^0-9]/", "", $niknpwp_wp);
            $nama_wp = strtoupper($request->nama);
            $dPelayananskp->nama_wp = $nama_wp;
            $dPelayananskp->alamat_wp = strtoupper($request->alamat);
            $dPelayananskp->blok_wp = $request->blok;
            $dPelayananskp->rt_wp = $request->rt;
            $dPelayananskp->rw_wp = $request->rw;
            $dPelayananskp->kode = $request->provinsi.$request->kabkot_wp.$request->kecamatan_wp.$request->kelurahan_wp;
            $dPelayananskp->kelurahan_wp = kelurahan($request->kabkot_wp, $request->kecamatan_wp, $request->kelurahan_wp);
            $dPelayananskp->kecamatan_wp = kecamatan($request->kabkot_wp, $request->kecamatan_wp);
            $dPelayananskp->kabkota_wp = kota($request->kabkot_wp);
            $dPelayananskp->provinsi_wp = 'DKI JAKARTA';
            $dPelayananskp->nopol_wp = preg_replace('/^./', '', $request->nopol);
            $dPelayananskp->masa_pajak_wp = $request->masa_pajak;
            $dPelayananskp->no_telp_wp = $request->notelp;
            $dPelayananskp->email_wp = $request->email;
            $dPelayananskp->tglpermohonan = date('Y-m-d H:i:s');
            // $dPelayananskp->status = '2';
            $dPelayananskp->device_id = 'PajakOnline';
            $dPelayananskp->userid = $user->userid;
            $dPelayananskp->tglsubmit = date('Y-m-d H:i:s');

            $objects = DB::select("SELECT * FROM VW_REF_PKB WHERE NOPOL = '".$dPelayananskp->nopol_wp."' AND ROWNUM = 1");
            foreach($objects as $obj){
                $trimobj = trim($obj->noktp);
            }
            if(empty($trimobj) || empty($objects)){
                if($dPelayananskp->jeniswp == 90008001) {
                    $dataNik = $this->checkNIKV2(['id' => preg_replace("/[^0-9]/", "", $niknpwp_wp), 'nama' => $nama_wp]);
                    // dd($dataNik);
                    if($dataNik['valid'] == false || $dataNik['NAMA_LGKP'] == "Tidak Sesuai") {
                        session()->flash('error', "NIK & Nama WP anda tidak valid / tidak sesuai");
                        return redirect()->back()->withErrors(["NIK inValid"=>"NIK & Nama WP anda tidak valid / tidak sesuai"])->withInput();
                    }
                    $dPelayananskp->jeniswp = $request->jenis_wp;
                    $dPelayananskp->niknpwp_wp = preg_replace("/[^0-9]/", "", $niknpwp_wp);
                    $dPelayananskp->nama_wp = $nama_wp;
                }
            }
            if($dPelayananskp->jeniswp == 90008002) {
                $dataNik = $this->checkNPWP($dPelayananskp->niknpwp_wp);
                // dd($dataNik);
                if($dataNik['valid'] == false) {
                    session()->flash('error', "NPWP WP anda tidak valid / tidak sesuai");
                    return redirect()->back()->withErrors(["NPWP inValid"=>"NPWP WP anda tidak valid / tidak sesuai"])->withInput();
                }
                $dPelayananskp->jeniswp = $request->jenis_wp;
                $dPelayananskp->niknpwp_wp = preg_replace("/[^0-9]/", "", $niknpwp_wp);
            };

            // Kuasa
            if($request->biro_checkbox == 1){
                $niknpwp_kuasa = $request->nik_kuasa;
                if($request->nik_kuasa == null) {
                    $niknpwp_kuasa = $request->npwp_kuasa;
                }
                $dPelayananskp->jeniskuasa = $request->jenis_kuasa;
                $dPelayananskp->niknpwp_kuasa = preg_replace("/[^0-9]/", "", $niknpwp_kuasa);
                $nama_kuasa = strtoupper($request->nama_kuasa);
                $dPelayananskp->nama_kuasa = $nama_kuasa;
                if($dPelayananskp->jeniskuasa == 90008001) {
                    $dataNik = $this->checkNIKV2(['id' => preg_replace("/[^0-9]/", "", $niknpwp_kuasa), 'nama' => $nama_kuasa]);
                    // dd($dataNik);
                    if($dataNik['valid'] == false || $dataNik['NAMA_LGKP'] == "Tidak Sesuai") {
                        session()->flash('error', "NIK & Nama Kuasa / Pembeli Kendaraan anda tidak valid / tidak sesuai");
                        return redirect()->back()->withErrors(["NIK inValid"=>"NIK & Nama Kuasa / Pembeli Kendaraan anda tidak valid / tidak sesuai"])->withInput();
                    }
                    $dPelayananskp->jeniskuasa = $request->jenis_kuasa;
                    $dPelayananskp->niknpwp_kuasa = preg_replace("/[^0-9]/", "", $niknpwp_kuasa);
                    $dPelayananskp->nama_kuasa = $nama_kuasa;
                } else if($dPelayananskp->jeniskuasa == 90008002) {
                    $dataNik = $this->checkNPWP($dPelayananskp->niknpwp_kuasa);
                    // dd($dataNik);
                    if($dataNik['valid'] == false) {
                        session()->flash('error', "NPWP Kuasa / Pembeli Kendaraan anda tidak valid / tidak sesuai");
                        return redirect()->back()->withErrors(["NPWP inValid"=>"NPWP Kuasa / Pembeli Kendaraan anda tidak valid / tidak sesuai"])->withInput();
                    }
                    $dPelayananskp->jeniskuasa = $request->jenis_kuasa;
                    $dPelayananskp->niknpwp_kuasa = preg_replace("/[^0-9]/", "", $niknpwp_kuasa);
                };
                $dPelayananskp->alamat_kuasa = strtoupper($request->alamat_kuasa);
                $dPelayananskp->blok_kuasa = $request->blok_kuasa;
                $dPelayananskp->rt_kuasa = $request->rt_kuasa;
                $dPelayananskp->rw_kuasa = $request->rw_kuasa;
                $dPelayananskp->kelurahan_kuasa = strtoupper($request->kelurahan_kuasa);
                $dPelayananskp->kecamatan_kuasa = strtoupper($request->kecamatan_kuasa);
                $dPelayananskp->kabkota_kuasa = strtoupper($request->kabkota_kuasa);
                $dPelayananskp->provinsi_kuasa = strtoupper($request->provinsi_kuasa);
                $dPelayananskp->no_telp_kuasa = $request->notelp_kuasa;
                $dPelayananskp->email_kuasa = $request->email_kuasa;
            }
            // $dPelayananskp->save();

            if($dPelayananskp->save()) {
                $dPelayananskp->id;
                $pelayananId = self::KdPelayananSKPOnline;
                $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID
                    FROM TBL_M_PERSYARATAN a
                    JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
                    JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
                    WHERE A.PELAYANANID ='$pelayananId'
                    order by dokumenid");

                $folder = $user->nik_npwp_nokehakiman.'depepe';
                $nik_npwp_kehakiman = $dPelayananskp->niknpwp_wp;
                $jenis_pajak_id = '1';
                $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
                $destination = $pajakonlinefiles.'/'.$folder;

                $hcp = new HCPHelper([
                    'base_url' => config('bprd.hcp.pajakonline.api_url'),
                    'username' => config('bprd.hcp.pajakonline.api_username'),
                    'password' => config('bprd.hcp.pajakonline.api_password'),
                    'path' => config('bprd.hcp.pajakonline.api_path')
                ]);
                foreach($dataPendukung as $pendukung){
                    if($request->hasFile('imagedokumenpendukung'.$pendukung->dokumenid)) {
                        $dokumen = $request->file('imagedokumenpendukung'.$pendukung->dokumenid);
                        $dokName = str_replace('/', '_', $pendukung->dokumen);
                        $dokNameNew = str_replace(' ', '_', $dokName);
                        $upTime = date('YmdHis');
                        $filename = 'SKP_'.$dokNameNew.'_'.$upTime.'_'.$dPelayananskp->masterpelayananid.'.'.$dokumen->getClientOriginalExtension();
                        // $filename = 'SKP_'.str_replace('/', '_', $pendukung->dokumen).'_'.$upTime.'_'.$dPelayananskp->masterpelayananid.'.'.$dokumen->getClientOriginalExtension();

                        if ($dokumen->isValid()) {
                            if (!config('bprd.hcp_upload')) {
                                $dokumen->move($destination, $filename);
                                // $upload = true;
                            } else {
                                // HCP upload
                                $hcp->uploadHCPFileNewSKP($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id);
                                // $file_name = 'HCP://' . $file_name;
                                // $upload = true;
                            }
                            $dPendukung = new DPendukungPelayanan;
                            $dPendukung->idmpelayanan = $masterPelayanan->id;
                            $dPendukung->dokumenid = $pendukung->dokumenid;
                            $dPendukung->filelampiran = $filename;
                            $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                            $dPendukung->save();
                        }
                    }
                }
            }
        }

        session()->flash('success', "Pembuatan pelayanan SKP telah berhasil");
        return redirect('wp/pkb')->with(['tabactive'=>'pelayanan', 'pelayananid'=>157]);
    }

    public function detail_pelayanan_skp($id) //JAKI
    {

        $user = auth()->user();
        // 3175072106790012
        // $dataDetail = DPelayananSKPOnline::where('nopol',$nopol)->first();
        $dataDetail = DPelayananSKPOnline::where('id', $id)->first();
        if(empty($dataDetail)) {
            session()->flash('error', "Terjadi kesalahan saat mengambil data");
            return redirect('wp/pkb')->with(['tabactive'=>'pelayanan']);
        }
        $MPelayanan = MasterPelayanan::where('id',$dataDetail->masterpelayananid)->first();

        $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID
        FROM TBL_M_PERSYARATAN a
        JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
        JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
        WHERE A.PELAYANANID =".self::KdPelayananSKPOnline."
        order by dokumenid");

        // if($dataDetail->jeniskuasa){
        //     $dataPelayanan = DPendukungPelayanan::where('idmpelayanan', $dataDetail->masterpelayananid)->orderBy('id', 'DESC')->take(3)->get();
        // } else{
        //     $dataPelayanan = DPendukungPelayanan::where('idmpelayanan', $dataDetail->masterpelayananid)->orderBy('id', 'DESC')->take(3)->get();
        // }
        $dataPelayanan = $MPelayanan->pendukungPelayanan;

        // dd($dataDetail, $dataPendukung, $dataPelayanan);

        return view('wp.pkb.detail_pelayanan_skp', compact('dataDetail', 'dataPendukung', 'dataPelayanan'));
    }


    public function detail_pelayanan($nopol)
    {

        $user = auth()->user();
        // 3175072106790012
        // $dataDetail = DPelayananLaporJual::where('nopol',$nopol)->first();
        $dataDetail = DPelayananLaporJual::where('nopol', $nopol)->where('niknpwp_pelapor', $user->nik_npwp_nokehakiman)->first();
        if(empty($dataDetail)) {
            session()->flash('error', "Terjadi kesalahan saat mengambil data");
            return redirect('wp/pkb')->with(['tabactive'=>'pelayanan']);
        }
        $MPelayanan = MasterPelayanan::where('id',$dataDetail->masterpelayananid)->first();

        $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID
        FROM TBL_M_PERSYARATAN a
        JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
        JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
        WHERE A.PELAYANANID =".self::KdPelayananLaporJual."
        order by dokumenid");

        $dataPelayanan = $MPelayanan->pendukungPelayanan;

        // dd($dataDetail, $dataPendukung, $dataPelayanan);

        return view('wp.pkb.detail_pelayanan', compact('dataDetail', 'dataPendukung', 'dataPelayanan'));
    }


    public function edit_pelayanan($nopol, $niknpwppelapor, $id)
    {
        $user = auth()->user();

        $dataDetail = DPelayananLaporJual::where('nopol', $nopol)->where('niknpwp_pelapor', $niknpwppelapor)->where('id', $id)->first();
        $MPelayanan = MasterPelayanan::where('id',$dataDetail->masterpelayananid)->first();

        $dataPelayanan = $MPelayanan->pendukungPelayanan;

        $kd_dati2 = substr($dataDetail->kode, 2, 2);
        $kd_kecamatan = substr($dataDetail->kode, 4, 3);
        $kd_kelurahan = substr($dataDetail->kode, 7, 3);

        $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID, b.MANDATORY, b.LINK_DOKUMEN, b.KETERANGAN_DOKUMEN
        FROM TBL_M_PERSYARATAN a
        JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
        JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
        WHERE A.PELAYANANID =".self::KdPelayananLaporJual."
        order by dokumenid");

        //dd($nopol, $dataDetail);

        return view('wp.pkb.edit_pelayanan', compact('dataDetail', 'dataPendukung', 'dataPelayanan', 'kd_dati2', 'kd_kecamatan', 'kd_kelurahan'));
    }

    public function edit_pelayanan_skp($id)
    {
        $user = auth()->user();
        $dataDetail = DPelayananSKPOnline::where('id', $id)->first();
        $MPelayanan = MasterPelayanan::where('id',$dataDetail->masterpelayananid)->first();

        $dataPelayanan = $MPelayanan->pendukungPelayanan;

        $kd_dati2 = substr($dataDetail->kode, 2, 2);
        $kd_kecamatan = substr($dataDetail->kode, 4, 3);
        $kd_kelurahan = substr($dataDetail->kode, 7, 3);

        $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID, b.MANDATORY, b.LINK_DOKUMEN, b.KETERANGAN_DOKUMEN
        FROM TBL_M_PERSYARATAN a
        JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
        JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
        WHERE A.PELAYANANID =".self::KdPelayananSKPOnline."
        order by dokumenid");

        //dd($nopol, $dataDetail);

        return view('wp.pkb.edit_pelayanan_skp', compact('dataDetail', 'dataPendukung', 'dataPelayanan', 'kd_dati2', 'kd_kecamatan', 'kd_kelurahan'));
    }

    public function approve_pelayanan(Request $request){

        $user = auth()->user();

        $DPelayanan = DPelayananLaporJual::find($request->id);
        $MPelayanan = $DPelayanan->masterPelayanan;
        if($MPelayanan->status != 3){
            $MPelayanan->status = 1;
            $DPelayanan->tglkirimkode = date('Y-m-d H:i:s');
            $DPelayanan->tglpermohonan = date('Y-m-d H:i:s');
            $DPelayanan->kodeverifikasi = generateKodeVerifikasi(5);
            $response['text'] = "Permohonan berhasil di kirim, silahkan cek email/ halaman pesan anda untuk kode OTP!";
        } else{
            $MPelayanan->status = 2;
            $response['text'] = "Permohonan berhasil di kirim, berkas Akan diverifikasi oleh Petugas!!";
        }

        if($MPelayanan->save()){
            $DPelayanan->save();

            $message = "
            Kode Verifikasi untuk Pelayanan Lapor Jual Anda dengan dengan Nomor Polisi $DPelayanan->nopol adalah <br><br><strong>$DPelayanan->kodeverifikasi</strong><br><br>Silahkan input kode ini di menu pelayanan lapor jual.<br>
            Kode ini berlaku selama 5 menit setelah $DPelayanan->tglkirimkode.<br>
            Jangan kasih kode ini ke siapapun ya..
            <br /><br />
            Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.";
            Thread::generateMessageBySystem($message);

            Mail::to($user->alamatemail)->send(new LaporJualKirimOTP($DPelayanan));

            $response['type'] = "success";
        }else{
            $response['text'] = "Data gagal di kirim. silakan kontak administrator!";
            $response['type'] = "error";
        }

        //dd($dataDetail, $MPelayanan);

        echo json_encode($response);
    }

    public function delete_pelayanan(Request $request){

        $DPelayanan = DPelayananLaporJual::find($request->id);
        $MPelayanan = MasterPelayanan::find($DPelayanan->masterpelayananid);

        $response['text'] = "Permohonan gagal di kirim. silakan kontak administrator!";
        $response['type'] = "error";

        $MPHistory = new MasterPelayananHistory;
        $MPHistory->id = $MPelayanan->id;
        $MPHistory->id_pelayanan = $MPelayanan->id_pelayanan;
        $MPHistory->jenispermohonan = $MPelayanan->jenispermohonan;
        $MPHistory->jenispajak = $MPelayanan->jenispajak;
        $MPHistory->nop = $MPelayanan->nop;
        $MPHistory->entri_by = $MPelayanan->entri_by;
        $MPHistory->tgl_entri = $MPelayanan->tgl_entri;




        if($MPHistory->save()){

            $DPHistory = new DPelayananLaporJualHistory;
            $DPHistory->id = $DPelayanan->id;
            // PELAPOR
            $DPHistory->masterpelayananid = $DPelayanan->masterpelayananid;
            $DPHistory->niknpwp_pelapor = $DPelayanan->niknpwp_pelapor;
            $DPHistory->nama_pelapor = $DPelayanan->nama_pelapor;
            $DPHistory->alamat_pelapor = $DPelayanan->alamat_pelapor;


            //KENDARAAN
            $DPHistory->nopol = $DPelayanan->nopol;
            $DPHistory->merekkbm = $DPelayanan->merekkbm;
            $DPHistory->typekbm = $DPelayanan->typekbm;
            $DPHistory->thnbuatkbm = $DPelayanan->thnbuatkbm;


            // PEMBELI
            $DPHistory->jeniswp_pembeli = $DPelayanan->jeniswp_pembeli;
            $DPHistory->niknpwp_pembeli = $DPelayanan->niknpwp_pembeli;
            $DPHistory->nama_pembeli = $DPelayanan->nama_pembeli;
            $DPHistory->alamat_pembeli = $DPelayanan->alamat_pembeli;
            $DPHistory->rt_pembeli = $DPelayanan->rt_pembeli;
            $DPHistory->rw_pembeli = $DPelayanan->rw_pembeli;
            $DPHistory->kel_pembeli = $DPelayanan->kel_pembeli;
            $DPHistory->kec_pembeli = $DPelayanan->kec_pembeli;
            $DPHistory->dati2_pembeli = $DPelayanan->dati2_pembeli;
            $DPHistory->prov_pembeli = $DPelayanan->prov_pembeli;
            $DPHistory->ponsel_pembeli = $DPelayanan->ponsel_pembeli;
            $DPHistory->tgl_penyerahan = $DPelayanan->tgl_penyerahan;


            if($DPHistory->save()){
                if($DPelayanan->delete()){
                    if($MPelayanan->delete()){
                        $response['text'] = "Permohonan berhasil di hapus!";
                        $response['type'] = "success";
                    }
                }
            }
        }

        echo json_encode($response);
    }

    public function kirim_ulang_kode(Request $request)
    {

        $user = Auth::User();

        $DPelayanan = DPelayananLaporJual::findOrFail($request->id);
        $MPelayanan = MasterPelayanan::find($DPelayanan->masterpelayananid);

        $DPelayanan->tglkirimkode = date('Y-m-d H:i:s');
        $DPelayanan->kodeverifikasi = generateKodeVerifikasi(5);
        $DPelayanan->save();

        $message = "
        Kode Verifikasi untuk Pelayanan Lapor Jual Anda dengan dengan Nomor Polisi $DPelayanan->nopol adalah <br><br><strong>$DPelayanan->kodeverifikasi</strong><br><br>Silahkan input kode ini di menu pelayanan lapor jual.<br>
        Kode ini berlaku selama 5 menit setelah $DPelayanan->tglkirimkode.<br>
        Jangan kasih kode ini ke siapapun ya..
        <br /><br />
        Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.";
        Thread::generateMessageBySystem($message);

        Mail::to($user->alamatemail)->send(new LaporJualKirimOTP($DPelayanan));

        return json_encode([
            "message" => "Kode Verifikasi sudah dikirim, silakan cek email/ halaman pesan Anda!"
        ]);
    }

    public function input_kode(Request $request)
    {
        $DPelayanan = DPelayananLaporJual::where('id', $request->id)->where('kodeverifikasi', $request->kodeverifikasi)->first();
        if($DPelayanan){
            $expired = strtotime("+5 minutes", strtotime($DPelayanan->tglkirimkode));
            $now = strtotime(date('Y-m-d H:i:s'));
            if ($now > $expired) {
                $data['status'] = 'error';
                $data['message'] = 'Kode sudah tidak berlaku! Silahkan kirim ulang Kode Verifikasi!';
            } else {
                $data['status'] = 'success';
                $data['message'] = 'Berhasil! berkas Akan diverifikasi oleh Petugas!';
                $MPelayanan = $DPelayanan->masterPelayanan;
                $MPelayanan->status = 2;
                $MPelayanan->save();
            }
        } else{
            $data['status'] = 'error';
            $data['message'] = 'Kode Verifikasi anda tidak cocok!';
        }

        return json_encode($data);
    }

    public function message_pelayanan(Request $request)
    {
        $DPelayanan = DPelayananLaporJual::find($request->id);
        $data = PelayananPetugas::where('idnopelayanan', $DPelayanan->masterpelayananid)->orderBy('id', 'desc')->first();
		return json_encode($data);
    }
    public function message_pelayanan_skp(Request $request)
    {
        $DPelayananskp = DPelayananSKPOnline::find($request->id);
        $data = PelayananPetugas::where('idnopelayanan', $DPelayananskp->masterpelayananid)->orderBy('id', 'desc')->first();
		return json_encode($data);
    }


    public function update_pelayanan(Request $request){

        $dPelayanan = DPelayananLaporJual::find($request->id);
        $masterPelayanan = MasterPelayanan::find($dPelayanan->masterpelayananid);

        if($dPelayanan) {
            // Pelapor
            $dPelayanan->rt_pelapor = $request->rt;
            $dPelayanan->rw_pelapor = $request->rw;
            $dPelayanan->kode = $request->provinsi.$request->kabkot.$request->kecamatan.$request->kelurahan;
            $dPelayanan->kel_pelapor = kelurahan($request->kabkot, $request->kecamatan, $request->kelurahan);
            $dPelayanan->kec_pelapor = kecamatan($request->kabkot, $request->kecamatan);
            $dPelayanan->dati2_pelapor = kota($request->kabkot);
            $dPelayanan->prov_pelapor = 'DKI JAKARTA';
            $dPelayanan->alamat_pelapor = strtoupper($request->alamat);

            // PEMBELI
            $niknpwp_pembeli = $request->nikpembeli;
            if($request->nikpembeli == null){
                $niknpwp_pembeli = $request->npwppembeli;
            }
            $dPelayanan->jeniswp_pembeli = $request->pembeli;
            $dPelayanan->niknpwp_pembeli = $niknpwp_pembeli;
            $dPelayanan->nama_pembeli = strtoupper($request->namapembeli);
            $dPelayanan->alamat_pembeli = strtoupper($request->alamatpembeli);
            $dPelayanan->rt_pembeli = $request->rtpembeli;
            $dPelayanan->rw_pembeli = $request->rwpembeli;
            $dPelayanan->kel_pembeli = strtoupper($request->kelurahanpembeli);
            $dPelayanan->kec_pembeli = strtoupper($request->kecamatanpembeli);
            $dPelayanan->dati2_pembeli = strtoupper($request->kabkotpembeli);
            $dPelayanan->prov_pembeli = strtoupper($request->provinsipembeli);
            $dPelayanan->ponsel_pembeli = $request->ponselpembeli;
            $dPelayanan->tgl_penyerahan = $request->tgl_penyerahan;
            $dPelayanan->tglsubmit = date('Y-m-d H:i:s');

            if($dPelayanan->save()){

                $pelayananId = self::KdPelayananLaporJual;
                $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID
                    FROM TBL_M_PERSYARATAN a
                    JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
                    JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
                    WHERE A.PELAYANANID ='$pelayananId'
                    order by dokumenid");

                foreach($dataPendukung as $pendukung){
                    if($request->hasFile('imagedokumenpendukung'.$pendukung->dokumenid)) {
                        $dokumen = $request->file('imagedokumenpendukung'.$pendukung->dokumenid);
                        $folder = auth()->user()->nik_npwp_nokehakiman.'depepe';
                        $pajakonlinefiles = config('bprd.pajakonlinefiles');
                        $destination = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
                        $filename = str_replace('/', '_', $pendukung->dokumen).date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                        $dokumen->move($destination, $filename);
                        $dPendukung = new DPendukungPelayanan;
                        $dPendukung->idmpelayanan = $masterPelayanan->id;
                        $dPendukung->dokumenid = $pendukung->dokumenid;
                        $dPendukung->filelampiran = $filename;
                        $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                        $dPendukung->save();
                    }
                }
            }
        }

        session()->flash('success', "Ubah pelayanan telah berhasil");
        return redirect('wp/pkb')->with(['tabactive'=>'pelayanan', 'pelayananid'=>155]);
    }

    public function update_pelayanan_skp(Request $request){
        $user = auth()->user();
        $dPelayananskp = DPelayananSKPOnline::find($request->id);
        $masterPelayanan = MasterPelayanan::with('pendukungPelayanan')->find($dPelayananskp->masterpelayananid);
        $masterPelayanan->status =  '2';

        if($dPelayananskp) {
            $masterPelayanan->save();
            // Wajib Pajak
            $dPelayananskp->masterpelayananid = $masterPelayanan->id;
            // $dPelayananskp->jeniswp = $request->jenis_wp;
            $niknpwp_wp = $request->nikwp;
            if($request->nikwp == null) {
                $niknpwp_wp = $request->npwpwp;
            }
            $dPelayananskp->niknpwp_wp = preg_replace("/[^0-9]/", "", $niknpwp_wp);
            $dPelayananskp->nama_wp = strtoupper($request->nama_wp);
            $dPelayananskp->alamat_wp = strtoupper($request->alamat_wp);
            $dPelayananskp->blok_wp = $request->blok_wp;
            $dPelayananskp->rt_wp = $request->rt_wp;
            $dPelayananskp->rw_wp = $request->rw_wp;
            $dPelayananskp->kode = $request->provinsi_wp.$request->kabkota_wp.$request->kecamatan_wp.$request->kelurahan_wp;
            $dPelayananskp->kelurahan_wp = kelurahan($request->kabkota_wp, $request->kecamatan_wp, $request->kelurahan_wp);
            $dPelayananskp->kecamatan_wp = kecamatan($request->kabkota_wp, $request->kecamatan_wp);
            $dPelayananskp->kabkota_wp = kota($request->kabkota_wp);
            $dPelayananskp->provinsi_wp = 'DKI JAKARTA';
            $dPelayananskp->nopol_wp = $request->nopol_wp;
            $dPelayananskp->masa_pajak_wp = $request->masa_pajak_wp;
            $dPelayananskp->no_telp_wp = $request->no_telp_wp;
            $dPelayananskp->email_wp = $request->email_wp;
            // $dPelayananskp->tglpermohonan = date('Y-m-d H:i:s');
            // $dPelayananskp->status = '2';
            $dPelayananskp->device_id = 'PajakOnline';
            $dPelayananskp->userid = $user->userid;
            $dPelayananskp->tglsubmit = date('Y-m-d H:i:s');

            // Kuasa
            if($request->biro_checkbox == 1){
                $niknpwp_kuasa = $request->nik_kuasa;
                if($request->nik_kuasa == null) {
                    $niknpwp_kuasa = $request->npwp_kuasa;
                }
                $dPelayananskp->jeniskuasa = $request->jenis_kuasa;
                $dPelayananskp->niknpwp_kuasa = preg_replace("/[^0-9]/", "", $niknpwp_kuasa);
                $nama_kuasa = strtoupper($request->nama_kuasa);
                $dPelayananskp->nama_kuasa = $nama_kuasa;
                if($dPelayananskp->jeniskuasa == 90008001) {
                    $dataNik = $this->checkNIKV2(['id' => preg_replace("/[^0-9]/", "", $niknpwp_kuasa), 'nama' => $nama_kuasa]);
                    // dd($dataNik);
                    if($dataNik['valid'] == false || $dataNik['NAMA_LGKP'] == "Tidak Sesuai") {
                        session()->flash('error', "NIK & Nama Kuasa / Pembeli Kendaraan anda tidak valid / tidak sesuai");
                        return redirect()->back()->withErrors(["NIK inValid"=>"NIK & Nama Kuasa / Pembeli Kendaraan anda tidak valid / tidak sesuai"])->withInput();
                    }
                    $dPelayananskp->jeniskuasa = $request->jenis_kuasa;
                    $dPelayananskp->niknpwp_kuasa = preg_replace("/[^0-9]/", "", $niknpwp_kuasa);
                    $dPelayananskp->nama_kuasa = $nama_kuasa;
                } else if($dPelayananskp->jeniskuasa == 90008002) {
                    $dataNik = $this->checkNPWP($dPelayananskp->niknpwp_kuasa);
                    // dd($dataNik);
                    if($dataNik['valid'] == false) {
                        session()->flash('error', "NPWP Kuasa / Pembeli Kendaraan anda tidak valid / tidak sesuai");
                        return redirect()->back()->withErrors(["NPWP inValid"=>"NPWP Kuasa / Pembeli Kendaraan anda tidak valid / tidak sesuai"])->withInput();
                    }
                    $dPelayananskp->jeniskuasa = $request->jenis_kuasa;
                    $dPelayananskp->niknpwp_kuasa = preg_replace("/[^0-9]/", "", $niknpwp_kuasa);
                };
                $dPelayananskp->alamat_kuasa = strtoupper($request->alamat_kuasa);
                $dPelayananskp->blok_kuasa = $request->blok_kuasa;
                $dPelayananskp->rt_kuasa = $request->rt_kuasa;
                $dPelayananskp->rw_kuasa = $request->rw_kuasa;
                $dPelayananskp->kelurahan_kuasa = strtoupper($request->kelurahan_kuasa);
                $dPelayananskp->kecamatan_kuasa = strtoupper($request->kecamatan_kuasa);
                $dPelayananskp->kabkota_kuasa = strtoupper($request->kabkota_kuasa);
                $dPelayananskp->provinsi_kuasa = strtoupper($request->provinsi_kuasa);
                $dPelayananskp->no_telp_kuasa = $request->no_telp_kuasa;
                $dPelayananskp->email_kuasa = $request->email_kuasa;
            }
            // $dPelayananskp->save();

            if($dPelayananskp->save()) {
                $pelayananId = self::KdPelayananSKPOnline;
                $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID
                    FROM TBL_M_PERSYARATAN a
                    JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
                    JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
                    WHERE A.PELAYANANID ='$pelayananId'
                    order by dokumenid");

                $folder = $user->nik_npwp_nokehakiman.'depepe';
                $nik_npwp_kehakiman = $dPelayananskp->niknpwp_wp;
                $jenis_pajak_id = '1';
                $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
                $destination = $pajakonlinefiles.'/'.$folder;

                $hcp = new HCPHelper([
                    'base_url' => config('bprd.hcp.pajakonline.api_url'),
                    'username' => config('bprd.hcp.pajakonline.api_username'),
                    'password' => config('bprd.hcp.pajakonline.api_password'),
                    'path' => config('bprd.hcp.pajakonline.api_path')
                ]);
                foreach($dataPendukung as $pendukung){
                    if($request->hasFile('imagedokumenpendukung'.$pendukung->dokumenid)) {
                        $dokumen = $request->file('imagedokumenpendukung'.$pendukung->dokumenid);
                        $dataOld = DPendukungPelayanan::where('idmpelayanan', $dPelayananskp->masterpelayananid)->where('dokumenid', $pendukung->dokumenid)->first();
                        $oldFileName = $dataOld->filelampiran;
                        $dokName = str_replace('/', '_', $pendukung->dokumen);
                        $dokNameNew = str_replace(' ', '_', $dokName);
                        $hcp->deleteHCPFileSKP(preg_replace("/[^0-9]/", "", $niknpwp_wp).'depepe', $oldFileName);
                        $upTime = date('YmdHis');
                        $filename = 'SKP_'.$dokNameNew.'_'.$upTime.'_'.$dPelayananskp->masterpelayananid.'.'.$dokumen->getClientOriginalExtension();

                        if ($dokumen->isValid()) {
                            if (!config('bprd.hcp_upload')) {
                                $dokumen->move($destination, $filename);
                                // $upload = true;
                            } else {
                                // return file_get_contents($dokumen->getPathName());
                                // exit();
                                // HCP upload
                                $hcp->uploadHCPFileNewSKP($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id);
                                // $file_name = 'HCP://' . $file_name;
                                // $upload = true;
                            }

                            // Check for existing document, if found update it
                            if($masterPelayanan->pendukungPelayanan->where('dokumenid', $pendukung->dokumenid)->count() > 0) {
                                $updatedDokumenPendukung = $masterPelayanan->pendukungPelayanan->where('dokumenid', $pendukung->dokumenid)->first();
                                $updatedDokumenPendukung->filelampiran = $filename;
                                $updatedDokumenPendukung->filetype = $dokumen->getClientOriginalExtension();
                                $updatedDokumenPendukung->save();
                            } else {
                                $dPendukung = new DPendukungPelayanan;
                                $dPendukung->idmpelayanan = $masterPelayanan->id;
                                $dPendukung->dokumenid = $pendukung->dokumenid;
                                $dPendukung->filelampiran = $filename;
                                $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                                $dPendukung->save();
                            }
                        }
                    }
                }
            }
        }

        session()->flash('success', "Ubah pelayanan SKP telah berhasil");
        return redirect('wp/pkb')->with(['tabactive'=>'pelayanan', 'pelayananid'=>157]);
    }

    public function count_pelayanan($nopol)
    {
        $user = auth()->user();

        $nopol=substr(str_replace(" ", "", $nopol),1);
        $totalPelayanan = DPelayananLaporJual::where('nopol', $nopol)->where('niknpwp_pelapor', $user->nik_npwp_nokehakiman)->count();

        return $totalPelayanan;
    }

    public function pelayanan_cetak($id){

        $dataDetail = DPelayananLaporJual::find($id);
        $data = $dataDetail->masterPelayanan;

        $pdf = PDF::loadView('pdf/form_pkb_lapor_jual', compact('data', 'dataDetail'));

        //dd($data, $dataDetail);

        return $pdf->stream('form_pkb_lapor_jual.pdf');
    }

    public function download_dokumen_skp($niknpwp_wp, $filelampiran) {

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);

        return $hcp->getHCPFileNewSKP($niknpwp_wp, $filelampiran);
    }

    public function cetak_skp(Request $request)
    {
        $datskp = DPelayananSKPOnline::where('id', $request->id)->first();
        // $datdok = DPendukungPelayanan::where('idmpelayanan', $datskp->masterpelayananid)->orderBy('id', 'desc')->first();
        $datdok = PelayananPetugas::where('idnopelayanan', $datskp->masterpelayananid)->where('status', '=', '4')->orderBy('id', 'desc')->first();
        // dd($datdok->filelampiran);

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);

        $hcpShow = $hcp->getHCPFileNewSKP($datskp->niknpwp_wp.'depepe',preg_replace('/\s+|[,\/]/', '_',$datdok->keterangan));

        if (is_array($hcpShow)) {
            session()->flash('error', 'Gagal Cetak SKP.');
            return $hcpShow;
        } else {

            return $hcpShow;
        }
    }
    public function delete_dokumen_skp($niknpwp_wp, $filelampiran) {

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);

        return $hcp->deleteHCPFileSKP($niknpwp_wp, $filelampiran);
    }

    public function modal_cetak_skp(Request $request)
    {
        $user = Auth::User();
        $datskp = DPelayananSKPOnline::where('id', $request->id)->first();
        $datdok = PelayananPetugas::where('idnopelayanan', $datskp->masterpelayananid)->where('status', '=', '4')->orderBy('id', 'desc')->first();

        $href = url('wp/pkb/cetak_skp/'.$datskp->id);
        $src = "http://10.15.90.96/assets/LOGO%20BAPENDA-01.png";
        $blank = $datdok->keterangan;
        $html = '<div class="row clearfix">
                                <div class="col-xs-12">
                                    <div style="float: left;">
                                    <a href="'.$href.'" class="btn btn-warning btn-block" target="_blank">'.$blank.'</a>
                                    </div>
                                </div>
                            </div>';

        $datdok->keterangan = $html;
        return json_encode($datdok);
    }

    protected function checkNIK($id)
    {
        $response = Curl::to('http://10.15.90.192:8000/api/getNikVerify/'.$id)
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

    protected function checkNIKV2($request)
    {
    $request = (object) $request;
        try {
            if (empty($request)) {
                return response()->json(['message' => 'Silahkan cek isian anda'], 500);
            }
            $username  = 'pajakonline';
            $key = env('NIK_VERIFY_KEY', '');
            $nik_key = $request->id . '' . $key;
            $password  = hash('sha256', $nik_key);

            $auth       = base64_encode($username . ':' . $password);
            // $kabkot = (in_array(strtoupper($request->kabupaten), array('JAKARTA TIMUR', 'JAKARTA BARAT', 'JAKARTA SELATAN', 'JAKARTA UTARA', 'JAKARTA PUSAT'))) ? 'KOTA ADM. '.$request->kabupaten : $request->kabupaten;

            $data = ['valid' => true];
            $response = Curl::to('http://10.15.90.192:8000/api/getNikVerify')
                ->withHeaders([
                    'Authorization: Basic ' . $auth
                ])
                ->withData(array(
                    'NIK' => strtoupper($request->id),
                    'NAMA_LGKP' => strtoupper($request->nama)))
                    // 'ALAMAT' => strtoupper($request->alamat),
                    // 'NO_RT' => strtoupper($request->rt),
                    // 'NO_RW' => strtoupper($request->rw),
                    // 'PROP_NAME' => strtoupper($request->provinsi),
                    // 'KEL_NAME' => strtoupper($request->kelurahan),
                    // 'KEC_NAME' => strtoupper($request->kecamatan),
                    // 'KAB_NAME' => strtoupper($kabkot)))
                ->post();
            $response = json_decode($response);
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
            return $data;
        } catch (Exception $error) {
            return response()->json(['message' => $error->getMessage()], 500);
        }
    }
}
