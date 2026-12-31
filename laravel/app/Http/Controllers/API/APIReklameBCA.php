<?php


namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use App\Model\DPelayananReklame;
use App\Model\BillReklame;
use App\Model\RefReklame;
use App\Model\RefWilayahPbb;
use App\Model\MasterPelayanan;
use App\Model\DPendukungPelayanan;
use App\Model\RefReklameSkpdLb;
use App\Model\User;
use App\Model\RefReklameSkpdAkhir;
use App\Model\RekDetailPerpanjangan;
use App\Model\RefReklJenis;
use App\Model\PelayananPetugas;
use App\Model\MSurat;
use App\Helpers\HCPHelper;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\V2\APIController;
use Exception;
use PDF, Mail, QrCode, DateTime;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;



class APIReklameBCA extends APIController
{

    public function __construct()
    {
        $this->middleware('auth:oauth')->only('getDataBCA', 'createPerpanjanganBCA', 'getDataHistory', 'getPersyaratanBCA', 'editPerpanjanganReklame');
    }

    public function validasiSignature($timestamp)
    {
        try{
            $decode = base64_decode($timestamp);
            $decrypt = Crypt::decryptString($decode);
            $parts = explode('/', $decrypt);
            $tanggal = $parts[0];
            $kodeUser = $parts[1];

            // Buat objek Carbon dari format tanggal yang telah diformat
            $parsedTimestamp = Carbon::createFromFormat('dmyHis', $tanggal);
            $currentTime = Carbon::now();
            // cekUser
            $user = Auth::user();
            if ($currentTime > $parsedTimestamp || $user->kodeauthemail != $kodeUser) {
                return false;
            }
            else {
                return true;
            }
        } catch (DecryptException $e) {
            return false;
        }
    }

    
    public function getDataBCA(Request $request)
    {
        $user = Auth::user();
        $timestamp = $request->header('session-id');
        if(empty($timestamp)){
            return response()->json([
                'status' => 301,
                'error' => true,
                'message' => 'session-id tidak boleh kosong',
            ]);
        }
        $validasi = $this->validasiSignature($timestamp);
        if (!$validasi) {
            return response()->json([
                'status' => 302,
                'error' => true,
                'message' => 'session-id kadaluwarsa',
            ]);
        }
        if($request->nomorpenetapan != null && !empty($request->nomorpenetapan)){
            $response = RefReklameSkpdAkhir::select('skpd.nomorpenetapan',
                                'skpd.nopd', 
                                'skpd.pemilik', 
                                'skpd.alamat_pasang', 
                                'jenis.namajenis', 
                                DB::raw("TO_CHAR(skpd.pasang_awal, 'YYYY-MM-DD') as tglawal"), 
                                DB::raw("TO_CHAR(skpd.pasang_akhir, 'YYYY-MM-DD') as tglakhir"),
                                'tinggi.tinggi as ketinggian',
                                'skpd.total_pajak') 
                        ->from('VW_REF_REKLAME_SKPD_AKHIR as skpd')
                        ->join('TBL_REF_KODE_JENIS_REKLAME as jenis', 'skpd.kdjenis', '=', 'jenis.kdjns')
                        ->leftJoin('VW_REKLAME_DETAIL_PERPANJANGAN as tinggi', 'skpd.nomorpenetapan', '=', 'tinggi.nomorpenetapan')
                        ->where('skpd.npwp_pusat', $user->nik_npwp_nokehakiman)
                        ->where('skpd.nomorpenetapan', $request->nomorpenetapan)
                        ->get();

        } else {
            $response = RefReklameSkpdAkhir::select('skpd.nomorpenetapan',
                                'skpd.nopd', 
                                'skpd.pemilik', 
                                'skpd.alamat_pasang', 
                                'jenis.namajenis', 
                                DB::raw("skpd.pasang_awal as tglawal"), 
                                DB::raw("skpd.pasang_akhir as tglakhir"),
                                'tinggi.tinggi as ketinggian',
                                'skpd.total_pajak') 
                        ->from('VW_REF_REKLAME_SKPD_AKHIR as skpd')
                        ->join('TBL_REF_KODE_JENIS_REKLAME as jenis', 'skpd.kdjenis', '=', 'jenis.kdjns')
                        ->leftJoin('VW_REKLAME_DETAIL_PERPANJANGAN as tinggi', 'skpd.nomorpenetapan', '=', 'tinggi.nomorpenetapan')
                        ->where('skpd.npwp_pusat', $user->nik_npwp_nokehakiman)
                        ->get();        

        }
        if ($response->isNotEmpty()) {
            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $response,
                'recordsTotal' => $response->count(),
            ]);
        } else {
            return response()->json([
                'status' => 101, //error getDataBca
                'error' => true,
                'message' => 'Data tidak ditemukan',
                'data' => null,
                'recordsTotal' => 0,
            ]);
        }
    }


    public function createPerpanjanganBCA(Request $request)
    {
        $userRequest = Auth::user();
        $user = Auth::user();
        $timestamp = $request->header('session-id');
        if(empty($timestamp)){
            return response()->json([
                'status' => 301,
                'error' => true,
                'message' => 'session-id tidak boleh kosong',
            ]);
        }
        $validasi = $this->validasiSignature($timestamp);
        if (!$validasi) {
            return response()->json([
                'status' => 302,
                'error' => true,
                'message' => 'session-id kadaluwarsa',
            ]);
        }

        $reklame = RekDetailPerpanjangan::where('nomorpenetapan', $request->nomorpenetapan)->first();
        if (empty($reklame)) {
            return response()->json([
                'status' => 201, 
                'error' => true,
                'message' => 'Nomor penetapan tidak valid',
            ]);
        }
        if (empty($request->tglakhirbaru)){
            return response()->json([
                'status' => 204, 
                'error' => true,
                'message' => 'Tanggal akhir baru tidak boleh kosong',
            ]);
        }

        $tglAkhirBaru = $request->tglakhirbaru;
        $dateObject = DateTime::createFromFormat('Y-m-d', $tglAkhirBaru);
        
        if (!$dateObject || $dateObject->format('Y-m-d') !== $tglAkhirBaru || $dateObject->format('Y-m-d') !== $tglAkhirBaru) {
            return response()->json([
                'status' => 205, 
                'error' => true,
                'message' => 'Format tanggal akhir baru tidak sesuai',
            ]);
        }  
        if($request->ketinggianreklame == null || empty($request->ketinggianreklame)){
            return response()->json([
                'status' => 206, 
                'error' => true,
                'message' => 'Ketinggian reklame tidak boleh kosong',
            ]);
        }
        if(!is_numeric($request->ketinggianreklame)){
            return response()->json([
                'status' => 207, 
                'error' => true,
                'message' => 'Ketinggian reklame harus berupa angka',
            ]);
        }
        

        if ($reklame) {
            $wilayah = RefWilayahPbb::where('kodewilayah', $reklame->kodewilayah)
                ->where('kodekelurahan', $reklame->kodekelurahan)
                ->first();

            if (!$request->hasFile('imagespendukung1') || 
                !$request->hasFile('imagespendukung2') || 
                !$request->hasFile('imagespendukung3')) {   
                    return response()->json([
                        'status' => 208,
                        'error' => true,
                        'message' => 'Semua data pendukung harus diisi',
                    ]);
            }
            

            DB::beginTransaction();
            try {
                $hcp = new HCPHelper([
                    'base_url' => config('bprd.hcp.pajakonline.api_url'),
                    'username' => config('bprd.hcp.pajakonline.api_username'),
                    'password' => config('bprd.hcp.pajakonline.api_password'),
                    'path' => config('bprd.hcp.pajakonline.api_path')
                ]);
                    // $pelayananExist = DPelayananReklame::where('nomorskpdlama', $request->nomorskpdlama[$i])->orderBy('tglakhirbaru', 'desc')->first();
                    $jenispermohonan = 'PERPANJANGAN';
                    $masterPelayanan = new MasterPelayanan;

                    $masterPelayanan->id_pelayanan = 26;
                    $masterPelayanan->jenispermohonan = $jenispermohonan;
                    $masterPelayanan->jenispajak = '8';
                    $masterPelayanan->nop =  $reklame->nopd;
                    $masterPelayanan->no_ketetapan_lama =  $request->nomorpenetapan;
                    $masterPelayanan->no_ketetapan_baru =  0;
                    $masterPelayanan->entri_by = $userRequest->nik_npwp_nokehakiman;
                    $masterPelayanan->status = 4;

                    if ($masterPelayanan->save()) {
                        $dPelayanan = new DPelayananReklame;
                        // KUASA
                        $dPelayanan->idmpelayanan = $masterPelayanan->id;
                        $dPelayanan->unit_kewenangan = $reklame->unit_kewenangan;
                        $dPelayanan->nomorskpdlama = $request->nomorpenetapan;
                        $dPelayanan->nopdreklame = $reklame->nopd;
                        // $dPelayanan->jeniswp = 'BIRO';

                        // $dPelayanan->jeniskuasa = '';
                        $dPelayanan->niknpwpkuasa = $reklame->niknpwpkuasa; //tidak ada

                        $dPelayanan->namakuasa = $reklame->namakuasa; // tidak ada
                        $dPelayanan->alamatkuasa = $reklame->alamatkuasa; //tidak ada
                        $dPelayanan->rtkuasa = $reklame->rtkuasa; //tidak ada
                        $dPelayanan->rwkuasa = $reklame->rwkuasa; //tidak ada
                        $dPelayanan->kodeposkuasa = $reklame->kodeposkuasa; //tidak ada
                        $dPelayanan->kelurahankuasa = $reklame->kelurahankuasa; //tidak ada
                        $dPelayanan->kecamatankuasa = $reklame->kecamatankuasa; //tidak ada
                        $dPelayanan->kabkotkuasa = $reklame->kabkotkuasa; //tidak ada
                        $dPelayanan->provinsikuasa = $reklame->provinsikuasa; //tidak ada
                        $dPelayanan->emailkuasa = $reklame->emailkuasa; //tidak ada
                        // $npwpproduk = ;

                        //tidak ada
                        $dPelayanan->niknpwppemilikprod = $reklame->niknpwppemilikprod;
                        $dPelayanan->namapemilikprod = $reklame->namapemilikprod;
                        $dPelayanan->alamatpemilikprod = $reklame->alamatpemilikprod;
                        $dPelayanan->rtpemilikprod = $reklame->rtpemilikprod;
                        $dPelayanan->rwpemilikprod = $reklame->rwpemilikprod;
                        $dPelayanan->kodepospemilikprod = $reklame->kodepospemilikprod;
                        $dPelayanan->kelpemilikprod = $reklame->kelpemilikprod;
                        $dPelayanan->kodekelpemilikprod = $reklame->kodekelpemilikprod;
                        $dPelayanan->kecpemilikprod = $reklame->kecpemilikprod;
                        $dPelayanan->kodekecpemilikprod = $reklame->kodekecpemilikprod;
                        $dPelayanan->dati2pemilikprod = $reklame->dati2pemilikprod;
                        $dPelayanan->kodedati2pemilikprod = $reklame->kodedati2pemilikprod;
                        $dPelayanan->telppemilikprod = $reklame->telppemilikprod;
                        $dPelayanan->jenispemilikprod = $reklame->jenispemilikprod;
                        //batas

                        // WP
                        // $npwpwp = (!empty($request->nikwp[$i]) ? $request->nikwp[$i] : $request->npwpwp[$i]);
                        // if ($request->nikwp == null) {
                        //     $npwpwp = $request->npwpwp;
                        // }
                        $dPelayanan->domisiliwp = $reklame->domisiliwp; //tidak ada
                        $dPelayanan->niknpwpwp = $userRequest->nik_npwp_nokehakiman; 
                        $dPelayanan->namawpreklame = $reklame->namawpreklame; //tidak ada
                        $dPelayanan->alamatwpreklame = $reklame->alamatwpreklame; //tidak ada
                        $dPelayanan->namawp = $userRequest->nama;
                        $dPelayanan->alamatwp = $userRequest->alamat;
                        $dPelayanan->rtwp = $userRequest->rt;
                        $dPelayanan->rwwp = $userRequest->rw;
                        $dPelayanan->kodeposwp = $userRequest->kdpos;
                        $dPelayanan->kodekelwp = $userRequest->kdkelurahan;
                        $dPelayanan->kelwp = $userRequest->kelurahan;
                        $dPelayanan->kecwp = $userRequest->kecamatan;
                        $dPelayanan->kodekecwp = $userRequest->kdkecamatan;
                        $dPelayanan->dati2wp = $userRequest->kddati2;
                        $dPelayanan->telpwp = $userRequest->telp;
                        $dPelayanan->emailwp = $userRequest->alamatemail;

                        $dPelayanan->kodejenisperhitungan = $reklame->kodejenisperhitungan; //tidak ada

                        // $dPelayanan->idbiro = $request->idbiro[$i];
                        // $dPelayanan->noskbiro = (!empty($request->noskbiro[$i]) ? $request->noskbiro[$i] : null);
                        // $dPelayanan->nilai_kontrak = (!empty($request->nilai_kontrak[$i]) ?  preg_replace("/[^0-9]/", "", $request->nilai_kontrak[$i]) : null);

                        // REKLAME
                        $dPelayanan->nomorizinptsp = $reklame->nomorizinptsp; //tidak ada
                        $dPelayanan->teksreklame = $reklame->teks; 
                        $dPelayanan->kodejenisreklame = $reklame->jenis; 
                        $dPelayanan->masadetikperhari = $reklame->masadetik;
                        $dPelayanan->tempatpasang = $reklame->tempatpasang; //tidak ada
                        $dPelayanan->alamatpasang = $reklame->alamat;
                        $dPelayanan->nokavpasang = $reklame->nokav;
                        $dPelayanan->rtpasang = $reklame->rtpasang; //tidak ada
                        $dPelayanan->rwpasang = $reklame->rwpasang; //tidak ada
                        $dPelayanan->kodepospasang = $wilayah->kdpos; 
                        $dPelayanan->kodekelpasang = $wilayah->kd_propinsi.$wilayah->kd_dati2.$wilayah->kd_kecamatan.$wilayah->kd_kelurahan; 
                        $dPelayanan->kodekecpasang =  $wilayah->kd_kecamatan; 
                        $dPelayanan->kodedati2pasang =  $wilayah->kd_dati2; 
                        $dPelayanan->kodejalan = $reklame->kodejalan; 
                        $dPelayanan->kelpasang = $wilayah->namakelurahan; 
                        $dPelayanan->kecpasang = $wilayah->namakecamatan; 
                        $dPelayanan->dati2pasang = $wilayah->namawilayah; 
                        $dPelayanan->keterangan_objek = $reklame->keterangan_objek; //tidak ada

                        $dPelayanan->nopolreklame = $reklame->nopol;
                        $dPelayanan->keteranganreklame = $request->keteranganreklame; //input
                        $dPelayanan->kodestatusreklame = $reklame->status_reklame;
                        $dPelayanan->kodelokasipemasangan = $reklame->lokasi_reklame;

                        $dPelayanan->kodekelasjalan = $reklame->kelasjalan; 

                        $dPelayanan->kodeletakreklame = $reklame->letak_reklame;

                        $dPelayanan->panjang1 = $reklame->panjang1;
                        $dPelayanan->lebar1 = $reklame->lebar1;
                        $dPelayanan->panjang2 = $reklame->panjang2;
                        $dPelayanan->lebar2 = $reklame->lebar2;
                        $dPelayanan->panjang3 = $reklame->panjang3;
                        $dPelayanan->lebar3 = $reklame->lebar3;
                        $dPelayanan->panjang4 = $reklame->panjang4;
                        $dPelayanan->lebar4 = $reklame->lebar4;
                        $dPelayanan->luasreklame = $reklame->luas;
                        $dPelayanan->ketinggianreklame = $request->ketinggianreklame;//input

                        // data lama
                        $dPelayanan->panjang1_lama = $reklame->panjang1;
                        $dPelayanan->lebar1_lama = $reklame->lebar1;
                        $dPelayanan->panjang2_lama = $reklame->panjang2;
                        $dPelayanan->lebar2_lama = $reklame->lebar2;
                        $dPelayanan->panjang3_lama = $reklame->panjang3;
                        $dPelayanan->lebar3_lama = $reklame->lebar3;
                        $dPelayanan->panjang4_lama = $reklame->panjang4;
                        $dPelayanan->lebar4_lama = $reklame->lebar4;
                        $dPelayanan->luasreklame_lama = $reklame->luas;
                        $dPelayanan->ketinggianreklame_lama = $reklame->tinggi;
                        $dPelayanan->jumlahpemasangan = $reklame->jmlpasang;
                        $dPelayanan->masapajak = $reklame->masapajak;
                        $dPelayanan->tglawal = $reklame->tglawalbaru; //tidak ada
                        $dPelayanan->tglakhir = $reklame->tglakhirbaru; //tidak ada
                        $dPelayanan->tglawalbaru = date('Y-m-d', strtotime($reklame->tglakhirbaru . ' +1 day')); // tidak ada
                        $dPelayanan->tglakhirbaru = $request->tglakhirbaru; //input
                        $dPelayanan->kodejenisproduk = $reklame->tipe_reklame;
                        $dPelayanan->kodeprodukreklame = $reklame->kd_produk_reklame;
                        $dPelayanan->keterangan = $reklame->keterangan;
                        $dPelayanan->flagstatuspelayanan = $reklame->flag;
                        $dPelayanan->longitude = $reklame->longitude; //tidak ada
                        $dPelayanan->latitude = $reklame->latitude; //tidak ada

                        $id_pelayanan = 26;
                
                    if ($dPelayanan->save()) {
                        $documents = [
                            43 => 'FC_KTP_PEMOHON',
                            100 => 'Gambar_Desain_Reklame',
                            42 => 'Foto_dan_rencana_lokasi_reklame_tertayang'
                        ];
                        foreach ($documents as $dokumenid => $documentName) {
                            if($dokumenid == 43){
                                $pendukung = 'imagespendukung1';
                            } elseif( $dokumenid == 100){
                                $pendukung = 'imagespendukung2';
                            } else {
                                $pendukung = 'imagespendukung3';
                            }
                            if ($request->hasFile($pendukung)) {
                                $dokumen = $request->file($pendukung); 
                                $extension = $dokumen->getClientOriginalExtension();
                                $extension = strtolower($extension);
                                if($extension != 'pdf' && $extension != 'jpg' && $extension != 'jpeg' && $extension != 'png'){
                                    return response()->json([
                                        'status' => 203,
                                        'error' => true,
                                        'id' => $masterPelayanan->id,
                                        'message' => 'Data pendukung tidak boleh berformat selain PDF, JPG, JPEG, PNG',
                                    ]);
                                }
                                    $filename = str_replace('/', '_', $documentName.date('dmyhis')) . '_' . $userRequest->nik_npwp_nokehakiman . '_' . $id_pelayanan . '.' . $dokumen->getClientOriginalExtension();
                                
                                    // Simpan file dokumen ke HCP
                                    $upload_hcp = $hcp->uploadHCPFileNew($dokumen, str_replace(' ', '_', $filename), $userRequest->nik_npwp_nokehakiman, 8);
                                    $filename = 'HCP://' . $filename;
                                    if (in_array($upload_hcp['code'], array('200', '201', '401'))) {
                                        $dPendukung = new DPendukungPelayanan;
                                        $dPendukung->idmpelayanan = $masterPelayanan->id;
                                        $dPendukung->dokumenid = $dokumenid;
                                        $dPendukung->filelampiran =  $filename;
                                        $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                                        $dPendukung->save();
                                    } else {
                                        throw new Exception("Gagal memproses dokumen $documentName ke HCP");
                                    }
                                
                            }
                        }
                    }
                    
                    DB::commit();
                    return response()->json([
                        'status' => 200,
                        'error' => false,
                        'id' => $masterPelayanan->id,
                        'message' => 'Pengajuan perpanjangan berhasil dibuat',
                    ]);
                } 
            } 
            catch (\Exception $e) {
                return response()->json([
                    'status' => 202,
                    'error' => true,
                    'message' => 'Nomor penetapan tidak valid',
                ]);
            }
        }else {
            return response()->json([
                'status' => 201,
                'error' => true,
                'message' => 'Data tidak ditemukan',
            ]);
        } 
    }


    public function editPerpanjanganReklame(Request $request)
    {
        $timestamp = $request->header('session-id');
        if(empty($timestamp)){
            return response()->json([
                'status' => 301,
                'error' => true,
                'message' => 'session-id tidak boleh kosong',
            ]);
        }
        $validasi = $this->validasiSignature($timestamp);
        if (!$validasi) {
            return response()->json([
                'status' => 302,
                'error' => true,
                'message' => 'session-id kadaluwarsa',
            ]);
        }
        $tglAkhirBaru = $request->tglakhirbaru;
        $dateObject = DateTime::createFromFormat('Y-m-d', $tglAkhirBaru);
        
        if (!$dateObject || $dateObject->format('Y-m-d') !== $tglAkhirBaru || $dateObject->format('Y-m-d') !== $tglAkhirBaru) {
            return response()->json([
                'status' => 205, 
                'error' => true,
                'message' => 'Format tanggal akhir baru tidak sesuai',
            ]);
        }  
          
        DB::beginTransaction();
        try {
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);
            $user = $request->user();
            $userRequest = $request->user();
            $masPelayanan = MasterPelayanan::where('id_pelayanan', 26)
                ->where('entri_by', $user->nik_npwp_nokehakiman)
                ->where('id', $request->id)
                ->orderBy('id', 'desc')->first();
            if ($masPelayanan == null || empty($masPelayanan)) {
                return response()->json([
                    'status' => 301,
                    'error' => true,
                    'message' => 'Data Reklame tidak ditemukan',
                ]);
            }

            $reklame = DPelayananReklame::where('idmpelayanan', $masPelayanan->id)->orderBy('idmpelayanan', 'desc')->first();

            if (!empty($reklame)) {
                $reklame->ketinggianreklame = $request->ketinggianreklame;
                if(!empty($request->tglakhirbaru)){
                    $reklame->tglakhirbaru = $request->tglakhirbaru;
                }
                $reklame->keteranganreklame = $request->keteranganreklame;

                    $documents = [
                        43 => 'FC KTP PEMOHON',
                        100 => 'Gambar Desain Reklame',
                        42 => 'Foto dan rencana lokasi reklame tertayang'
                    ];
                    $id_pelayanan = 26;
                     foreach ($documents as $dokumenid => $documentName) {
                        if($dokumenid == 43){
                            $pendukung = 'imagespendukung1';
                        } elseif( $dokumenid == 100){
                            $pendukung = 'imagespendukung2';
                        } else {
                            $pendukung = 'imagespendukung3';
                        }
                            if ($request->hasFile($pendukung)) {
                                $dokumen = $request->file($pendukung); 
                                $extension = $dokumen->getClientOriginalExtension();
                                if($extension != 'pdf' || $extension != 'jpg' || $extension != 'jpeg' || $extension != 'png'){
                                    return response()->json([
                                        'status' => 203,
                                        'error' => true,
                                        'id' => $masterPelayanan->id,
                                        'message' => 'Data pendukung tidak boleh berformat selain PDF, JPG, JPEG, PNG',
                                    ]);
                                }
                                    $filename = str_replace('/', '_', $documentName.date('dmyhis')) . '_' . $userRequest->nik_npwp_nokehakiman . '_' . $id_pelayanan . '.' . $dokumen->getClientOriginalExtension();
                                
                                    // Simpan file dokumen ke HCP
                                    $upload_hcp = $hcp->uploadHCPFileNew($dokumen, str_replace(' ', '_', $filename), $userRequest->nik_npwp_nokehakiman, 8);
                                    $filename = 'HCP://' . $filename;
                                    if (in_array($upload_hcp['code'], array('200', '201', '401'))) {
                                        $dPendukung = DPendukungPelayanan::where('idmpelayanan', $masPelayanan->id)
                                        ->where('dokumenid', $dokumenid)->first();
                                        if(!empty($dPendukung)){
                                            $dPendukung = DPendukungPelayanan::where('idmpelayanan', $masPelayanan->id)
                                            ->where('dokumenid', $dokumenid)
                                            ->update([
                                                'filelampiran' => $filename,
                                                'filetype' => $dokumen->getClientOriginalExtension(),
                                            ]);
                                        } else {
                                            $dPendukung = new DPendukungPelayanan;
                                            $dPendukung->idmpelayanan = $masPelayanan->id;
                                            $dPendukung->dokumenid = $dokumenid;
                                            $dPendukung->filelampiran =  $filename;
                                            $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                                            $dPendukung->save();
                                        }

                                    } else {
                                        throw new Exception("Gagal memproses dokumen $documentName ke HCP");
                                    }            
                        }
                    }
                    DB::commit();
                    return response()->json([
                        'status' => 200,
                        'error' => false,
                        'id' => $masPelayanan->id,
                        'message' => 'Data perpanjangan reklame berhasil diperbarui'
                    ]);
            }
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => 302,
                'error' => true,
                'id' => $masPelayanan->id,
                'message' => 'Terjadi kesalahan saat memproses data. Silahkan hubungi UPPD terkait.'
            ]);
        }
    }


    public function getDataHistory(Request $request)
    {
        $user = Auth::user();
        $timestamp = $request->header('session-id');
        if(empty($timestamp)){
            return response()->json([
                'status' => 301,
                'error' => true,
                'message' => 'session-id tidak boleh kosong',
            ]);
        }
        $validasi = $this->validasiSignature($timestamp);
        if (!$validasi) {
            return response()->json([
                'status' => 302,
                'error' => true,
                'message' => 'session-id kadaluwarsa',
            ]);
        }
        if (!empty($request->entriAwal) && !empty($request->entriAkhir)) {
            $startDate = Carbon::parse($request->entriAwal)->format('Y-m-d H:i:s');
            $endDate = Carbon::parse($request->entriAkhir)->format('Y-m-d H:i:s');
        } else {
            $startDate = now()->subYears(5)->format('Y-m-d H:i:s'); // Tanggal 5 tahun lalu dari sekarang
            $endDate = now()->format('Y-m-d H:i:s');
        }
        
        $env = config('app.env');
        $pelayanans = MasterPelayanan::join('tbl_d_pelayanan_reklame as d_pel_rek', 'tbl_master_pelayanan.id', '=', 'd_pel_rek.idmpelayanan')
            ->leftJoin(DB::raw("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) surat"), function ($join) {
                $join->on('tbl_master_pelayanan.no_ketetapan_baru', '=', 'surat.nomor_surat');
            })
            ->leftJoin(DB::raw("(SELECT * FROM VW_BILL_REKLAME WHERE NO_SKPD != '0') bill_reklame"), function ($join) {
                $join->on('tbl_master_pelayanan.no_ketetapan_baru', '=', 'bill_reklame.no_skpd');
            })
            ->leftJoin(DB::raw("(SELECT * FROM tbl_ref_kode_jenis_reklame) jenis_reklame"), function ($join) {
                $join->on('d_pel_rek.kodejenisreklame', '=', 'jenis_reklame.kdjns');
            })
            ->leftJoin(DB::raw("(SELECT * FROM tbl_ref_sts_pelayanan) status_pel"), function ($join) {
                $join->on('tbl_master_pelayanan.status', '=', 'status_pel.id');
            });

        if ($env == 'production' || $env == 'staging') {
            $pelayanans->leftJoin('REKLAMEDB.PENETAPAN@mfpd_link as jatuh_tempo', 'jatuh_tempo.nomorpenetapan', '=', 'tbl_master_pelayanan.no_ketetapan_baru');
        } else {
            $pelayanans->leftJoin('REKLAMEDB.PENETAPAN as jatuh_tempo', 'jatuh_tempo.nomorpenetapan', '=', 'tbl_master_pelayanan.no_ketetapan_baru');
        }
            
        if ($env == 'production' || $env == 'staging') {
            $pelayanans->select(
                'tbl_master_pelayanan.id',
                DB::raw("tbl_master_pelayanan.no_ketetapan_lama as nomorpenetapan_lama"),
                DB::raw("tbl_master_pelayanan.no_ketetapan_baru as nomorpenetapan_baru"),
                DB::raw("(CASE WHEN tbl_master_pelayanan.no_ketetapan_baru = 0 THEN 0 ELSE jatuh_tempo.total_pajak END) as total_pajak"),
                DB::raw("tbl_master_pelayanan.nop as nopd"),
                DB::raw("d_pel_rek.alamatpasang || ' ' || d_pel_rek.nokavpasang as LOKASI"),
                'd_pel_rek.teksreklame',
                'jenis_reklame.namajenis',
                DB::raw("TO_CHAR(d_pel_rek.tglawalbaru, 'YYYY-MM-DD') as tglawalbaru"),
                DB::raw("TO_CHAR(d_pel_rek.tglakhirbaru, 'YYYY-MM-DD') as tglakhirbaru"),
                'tbl_master_pelayanan.tgl_entri',
                // 'tbl_master_pelayanan.status',
                // 'status_pel.keterangan as ket_status',
                'bill_reklame.status_bayar',
                'jatuh_tempo.batas_penyetoran as tgl_jatuh_tempo',
                'REKLAMEDB.PENETAPAN@mfpd_link.batas_penyetoran as tgl_jatuh_tempo',
                DB::raw("CONCAT('https://pajakonline.jakarta.go.id/api/download-sptpd-reklame/', tbl_master_pelayanan.id) as fileSPOPD"),
                DB::raw("CONCAT('https://pajakonline.jakarta.go.id/api/download-dokumen-reklame/', surat.nama_file) as fileSKPD"),
                DB::raw("CONCAT('https://pajakonline.jakarta.go.id/api/download-epenneng-reklame/', tbl_master_pelayanan.no_ketetapan_baru) as filePenneng"),
                DB::raw('(CASE WHEN tbl_master_pelayanan.no_ketetapan_baru = 0 THEN 2 ELSE 4 END) as kode_status'),
                DB::raw("(CASE WHEN tbl_master_pelayanan.no_ketetapan_baru = 0 THEN 'DALAM PROSES VERIFIKASI BERKAS' ELSE 'PELAYANAN DAPAT DICETAK' END) as keterangan_status"  
            ));
        } else {
            $pelayanans->select(
                'tbl_master_pelayanan.id',
                DB::raw("tbl_master_pelayanan.no_ketetapan_lama as nomorpenetapan_lama"),
                DB::raw("tbl_master_pelayanan.no_ketetapan_baru as nomorpenetapan_baru"),
                DB::raw("(CASE WHEN tbl_master_pelayanan.no_ketetapan_baru = 0 THEN 0 ELSE jatuh_tempo.total_pajak END) as total_pajak"),
                DB::raw("tbl_master_pelayanan.nop as nopd"),
                DB::raw("d_pel_rek.alamatpasang || ' ' || d_pel_rek.nokavpasang as LOKASI"),
                'd_pel_rek.teksreklame',
                'jenis_reklame.namajenis',
                DB::raw("TO_CHAR(d_pel_rek.tglawalbaru, 'YYYY-MM-DD') as tglawalbaru"),
                DB::raw("TO_CHAR(d_pel_rek.tglakhirbaru, 'YYYY-MM-DD') as tglakhirbaru"),
                'tbl_master_pelayanan.tgl_entri',
                // 'tbl_master_pelayanan.status',
                // 'status_pel.keterangan as ket_status',
                'bill_reklame.status_bayar',
                'jatuh_tempo.batas_penyetoran as tgl_jatuh_tempo',
                DB::raw("CONCAT('https://pajakonlinedev.jakarta.go.id/api/download-sptpd-reklame/', tbl_master_pelayanan.id) as fileSPOPD"),
                DB::raw("CONCAT('https://pajakonlinedev.jakarta.go.id/api/download-dokumen-reklame/', surat.nama_file) as fileSKPD"),
                DB::raw("CONCAT('https://pajakonlinedev.jakarta.go.id/api/download-epenneng-reklame/', tbl_master_pelayanan.no_ketetapan_baru) as filePenneng"),
                DB::raw('(CASE WHEN tbl_master_pelayanan.no_ketetapan_baru = 0 THEN 2 ELSE 4 END) as kode_status'),
                DB::raw("(CASE WHEN tbl_master_pelayanan.no_ketetapan_baru = 0 THEN 'DALAM PROSES VERIFIKASI BERKAS' ELSE 'PELAYANAN DAPAT DICETAK' END) as keterangan_status")  
            );
        }

        $pelayanans = $pelayanans->whereBetween('tbl_master_pelayanan.tgl_entri', [$startDate, $endDate])
            ->where('tbl_master_pelayanan.id_pelayanan', 26)
            // ->where('tbl_master_pelayanan.entri_by', $user->nik_npwp_nokehakiman)
            ->orderBy('kode_status', 'asc')
            ->distinct();

            
        if($request->nomorpenetapan != null && !empty($request->nomorpenetapan)){
            $pelayanans = $pelayanans->where('tbl_master_pelayanan.no_ketetapan_lama', $request->nomorpenetapan);
        }   
        // dd($pelayanans);
        $pageSize = $request->input('rowPerPage', 10); 
        $pelayanans = $pelayanans->paginate($pageSize);

        $paginationInfo = [
            'currentPage' => $pelayanans->currentPage(),
            'lastPage' => $pelayanans->lastPage(),
            'recordsTotal' => $pelayanans->total(),
        ];

        if ($pelayanans->isEmpty()) {
            return response()->json([
                'status' => 401,
                'error' => true,
                'message' => 'Data History Pelayanan tidak ditemukan',
                'data' => null,
                'pagination' => $paginationInfo,
            ]);
        } else {
            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $pelayanans->items(),
                'pagination' => $paginationInfo,
            ]);
        }
    }


    public function loginBCA(Request $request)
    {
        $credentials = $request->only('alamatemail', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
                $token = $user->createToken('authToken')->accessToken;
                $currentTime = Carbon::now();     
                $newTime = $currentTime->addMinutes(100);
                $newTimeFormatted = $newTime->format('dmyHis'); 
                $key = '/'.$user->kodeauthemail;
                $data = $newTimeFormatted.$key;
                $encode = Crypt::encryptString($data);
                $encryptedData = base64_encode($encode);
                

                return response()->json([
                    'status' => 200,
                    'error' => false,
                    'session-id' => $encryptedData,
                    'access_token' => $token,
                    'user' => [
                        'nama' => $user->nama,
                        'alamatemail' => $user->alamatemail,
                    ]
                ]);
            } else {
                return response()->json([
                'status' => 501,
                'error' => true,
                'message' => 'Email atau Password tidak sesuai'
            ], 401);
        }
    }



    public function getPersyaratanBCA()
    {
        $timestamp = $request->header('x-session');
        $this->validasiSignature($timestamp);
        try {
            $persyaratan = DB::table('TBL_M_PERSYARATAN as a')
                ->join('TBL_D_PERSYARATAN as b', 'b.PERSYARATANID', '=', 'a.PERSYARATANID')
                ->join('TBL_M_DOKUMEN as c', 'c.DOKUMENID', '=', 'b.DOKUMENID')
                ->where('a.PELAYANANID', 26)
                ->orderBy('c.DOKUMENID')
                ->get();

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $persyaratan,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 102,
                'error' => true,
                'message' => 'Terjadi kesalahan saat memproses data.',
            ]);
        }
    }

    public function cetakSpopd($nomorpenetapan)
    {
        $dataJenis = RefReklJenis::all()->toArray();
        $dataJenis = array_chunk($dataJenis, 2);

        $masterPelayanan = MasterPelayanan::where([
            ['id', '=', $nomorpenetapan]
        ])
        ->join('tbl_m_user', 'tbl_master_pelayanan.entri_by', '=', 'tbl_m_user.nik_npwp_nokehakiman')
        ->select('tbl_master_pelayanan.*', 'tbl_m_user.nama as namawp')->first();
        $data = DPelayananReklame::where('idmpelayanan', $nomorpenetapan)
            ->join('REF_REKL_JENIS', 'tbl_d_pelayanan_reklame.kodejenisreklame', '=', 'ref_rekl_jenis.kode')
            ->join('tbl_master_pelayanan', 'tbl_d_pelayanan_reklame.idmpelayanan', '=', 'tbl_master_pelayanan.id')
            ->leftJoin('vw_ref_kelurahan', function ($join) {
                $join->on('tbl_d_pelayanan_reklame.kodekelpasang', '=', 'vw_ref_kelurahan.kd_kelurahan')
                    ->on('tbl_d_pelayanan_reklame.kodekecpasang', '=', 'vw_ref_kelurahan.kd_kecamatan');
            })
            ->leftJoin('vw_reklame_kelas_jalan_pergub27_2021', function ($join) {
                $join->on('tbl_d_pelayanan_reklame.kodekelasjalan', '=', 'vw_reklame_kelas_jalan_pergub27_2021.kelasjalan')
                    ->on('tbl_d_pelayanan_reklame.kodejenisreklame', '=', 'vw_reklame_kelas_jalan_pergub27_2021.kdjns');
            })
            ->first();

            $no_poreklame = DPelayananReklame::where('idmpelayanan', $nomorpenetapan)->select('id')->first();
            $petugasApproval = PelayananPetugas::where([
                ['idnopelayanan', '=', $nomorpenetapan],
                ['status', '=', 4]
            ])
            ->join('tbl_m_user_petugas', 'tbl_pelayanan_petugas.petugas', '=', 'tbl_m_user_petugas.username')
            ->first();

            $skpdlb = null;
            if (!empty($data->no_skpdlb)) {
                // $skpdlb = RefReklameSkpdLb::where('no_skpd', $data->no_skpdlb)->select('tgl_daftar')->first();
                $skpdlb = RefReklame::where('nomorpenetapan', $data->no_skpdlb)->select('tglterbit')->first();
            }


        $qrcodeApproval = null;
        if (!empty($petugasApproval)) {
            $qrcodeApproval = QrCode::format('png')
                // ->size(100)
                ->errorCorrection('H')
                ->generate($petugasApproval->username.' '.$petugasApproval->nama.' @ '.$petugasApproval->tgl);
        }

        $qrcodeWp = QrCode::format('png')
            // ->size(100)
            ->errorCorrection('H')
            ->generate($masterPelayanan->entri_by.' '.$masterPelayanan->namawp.' @ '.$masterPelayanan->tgl_entri);

        $pdf = PDF::loadView('pdf/spopd_pajak_reklame', compact('dataJenis', 'data', 'petugasApproval', 'no_poreklame', 'skpdlb', 'qrcodeApproval', 'qrcodeWp'));
        return $pdf->stream('spopd_pajak_reklame.pdf');
    }

    public function generateEpenneng($noskpd)
    {
        $no_skpd = $noskpd;
        $dataDetail = DB::table('tbl_master_pelayanan tmp')
            ->join('tbl_d_pelayanan_reklame tdpr', 'tmp.id', '=', 'tdpr.idmpelayanan')
            ->join('vw_bill_reklame', 'tmp.no_ketetapan_baru', '=', 'vw_bill_reklame.no_skpd')
            ->select('vw_bill_reklame.no_skpd', 'vw_bill_reklame.alamat_pasang', 'vw_bill_reklame.namakelurahan', 'vw_bill_reklame.namakecamatan', 'vw_bill_reklame.namawilayah', 'vw_bill_reklame.pasang_awal', 'vw_bill_reklame.pasang_akhir', 'vw_bill_reklame.teks', 'vw_bill_reklame.luas', 'vw_bill_reklame.status_bayar', 'tdpr.longitude', 'tdpr.latitude', 'tmp.nop', 'vw_bill_reklame.masapajak')
            ->where('vw_bill_reklame.no_skpd', $no_skpd)->first();
        if (empty($dataDetail)) {
            return abort(404);
        }
        $url = "https://pajakonline.jakarta.go.id";
        $qrcode = QrCode::format('png')
            ->merge(public_path('images/icon.png'), 0.5, true)->size(400)
            ->errorCorrection('H')
            ->generate($url . '/reklame/informasi_qr/' . base64_encode($dataDetail->nop));
        $dateDiff = Carbon::now()->diffInDays(Carbon::parse($dataDetail->pasang_akhir), false);
        $pdf = PDF::loadView('pdf.e_penneng', compact('dataDetail', 'qrcode', 'dateDiff'), [], [
            'title' => 'GENERATE_E_PENNENG',
            'format' => [170, 200]
        ]);
        return $pdf->stream();
    }

    public function downloadDokumenBca($filename) {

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


}
