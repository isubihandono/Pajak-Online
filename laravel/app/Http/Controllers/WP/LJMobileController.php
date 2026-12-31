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

use App\Mail\LaporJualKirimOTP;
use App\Model\Thread;

class LJMobileController extends Controller
{
    const KDJENISREF = 1;
    const KdPelayananLaporJual = 155;
    const JenisPelayananLaporJual = 'LAPOR JUAL';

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
        $title = 'Pajak Kendaraan Bermotor | Lapor Jual';
        $objects = $this->webService_filter($user->nik_npwp_nokehakiman);
        // dd($objects);
        $jenisPelayanan = Pelayanan::where('statusaktif', 1)->whereHas('persyaratans', function ($q) {
            $q->where('jenispersyaratan', self::KDJENISREF);
        })->select('pelayananid', 'pelayanan')->orderBy('pelayananid')->get();
        // dd(!isset($objects['pesan']));
        // $objects = DB::SELECT("SELECT * from vw_ref_pkb where NOKTP  ='3175091111911001'");
        // dd($objects[0]);
        return view('wp.ljmobile.index', compact('objects', 'user', 'title', 'jenisPelayanan'));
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
}
