<?php

namespace App\Http\Controllers;

use App\Events\RealTimeMessage;
use App\Helpers\HCPHelper;
use App\Mail\SKPBBSend;
use App\Model\Berita;
use Illuminate\Http\Request;
use Ixudra\Curl\Facades\Curl;
use App\Model\Register;
use App\Model\User;
use App\Model\PPAT;
use DB;
use File;
use Mail;
use PDF;
use App\Model\CaraBayar;
use App\Model\Faq;
use App\Model\RefFaq;
use App\Model\Message;
use App\Model\DatSubjek;
use App\Model\DatSubjekPribadi;
use App\Model\DatSubjekBadan;
use App\Model\RefDati2;
use App\Model\RefKecamatan;
use App\Model\RefKelurahan;
use App\Model\MasterPelayanan;
use App\Model\MPermohonanPelayanan;
use App\Model\MSurat;
use App\Model\Petugas;
use App\Model\RekDetailPerpanjangan;
use App\Model\RefParam;
use App\Model\RefPropinsi;
use App\Model\RefPetunjukBayar;
use App\Model\RefReklame;
use App\Model\RefReklameSkpdAkhir;
use App\Model\RefWilayahPbb;
use App\Model\LogEmail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use setasign\Fpdi\Fpdi;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Log;
use Mpdf\Tag\Q;
use Illuminate\Support\Facades\Crypt;

class FrontController extends Controller
{
    public function index()
    {

        //$carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
        $channels = [];

        // foreach ($carabayar as $key => $cara) {
        //     if ($cara->isaktif) { // only aktif parent
        //         $channels[$key] = $cara;
        //         foreach ($cara->child as $keychild => $child) {
        //             $channels[$key]['child'][$keychild] = $child;
        //             $channels[$key]['child'][$keychild]['petunjukbayar'] = $child->petunjukbayar;
        //         }
        //     }
        // }

        $lokasis = DB::table('WEBSITE.M_OFFICE')
        ->select('OFFICE_LATITUDE', 'OFFICE_LONGITUDE', 'OFFICE_UNIT', 'OFFICE_ADDRESS', 'OFFICE_EMAIL', 'OFFICE_TELP')
        ->get();

        return view('landing.pajakonline', compact('channels', 'lokasis'));
    }

    public function checkData(Request $request)
    {
        $registeredid = User::where('nik_npwp_nokehakiman', $request->id)->first();
        if ($request->type == 'nik') {
            if ($registeredid) {
                $data['message'] = 'Nomor Induk Kependudukan (NIK) sudah terdaftar. Masukkan Nomor Induk Kependudukan (NIK) lainnya!';
            } else {
                $data = $this->checkNIK($request->id);
            }
        } else {
            if ($registeredid) {
                $data['message'] = 'Nomor Pokok Wajib Pajak (NPWP) sudah terdaftar. Masukkan Nomor Pokok Wajib Pajak (NPWP) lainnya!';
            } else {
                $data = $this->checkNPWP($request->id);
                if ($data['valid']) {
                    $jeniswp = $data['jeniswp'] == 'BADAN' ? 2 : 1;
                    if (isset($data['jeniswp']) && $request->jeniswp != $jeniswp) {
                        $data['valid'] = false;
                        $data['message'] = 'NPWP yang anda masukkan tidak sesuai dengan jenis wajib pajak yang anda pilih.';
                    }
                }
            }
        }
        return json_encode($data);
    }

    public function checkDataPerorangan(Request $request)
    {
        $registeredid = User::where('nik_npwp_nokehakiman', $request->id)->first();
        if ($request->type == 'nik') {
            if ($registeredid) {
                $data['message'] = 'Nomor Induk Kependudukan (NIK) sudah terdaftar. Masukkan Nomor Induk Kependudukan (NIK) lainnya!';
            } else {
                $data = $this->checkNIKPerorangan($request);
            }
        }

        return json_encode($data);
    }

    public function checkEmail(Request $request)
    {
        $registeredemail = User::where('alamatemail', $request->alamatemail)->first();

        if ($registeredemail) {
            $data['email_is_registered'] = true;
        } else {
            $data['email_is_registered'] = false;
        }

        return json_encode($data);
    }

    public function checkDataPenjual(Request $request)
    {
        $id = preg_replace( '/[^0-9]/', '', $request->id );
        $checkData = DatSubjek::where([['npwpd_new', '=', $id]])->first();
              // return json_encode($checkData);
        if (!empty($checkData)) {
            // if ($checkData->id_kategori == '90008001') {
            //     $data = $this->nik($request->id);
            // } else {
            //     $data = $this->npwp($request->id);
            // }
            if ($request->type == 'nik' && $checkData->id_kategori != '90008001') {
                return json_encode(array(
                    'valid' => true,
                    'status' => false,
                    'message' => 'No. Identitas yang anda masukan terdaftar, namun tidak sesuai dengan jenis subjek yg dipilih'
                ));
            }else if ($request->type == 'npwp' && $checkData->id_kategori != '90008002') {
                return json_encode(array(
                    'valid' => true,
                    'status' => false,
                    'message' => 'No. Identitas yang anda masukan terdaftar, namun tidak sesuai dengan jenis subjek yg dipilih'
                ));
            }else{
                if ($checkData->id_kategori == '90008001') {
                    $data = $this->nik($request->id);
                } else {
                    $data = $this->npwp($request->id);
                }
            }
        }else{
            if ($request->type == 'nik') {
                $data = $this->nik($request->id);
            } else {
                //$data = $this->checkNPWPAPI($request->id);VIA API KEMENKEU
                //$data = $this->checkNPWP($request->id);//API
                $data = $this->npwp($request->id);//KE CORETAX DAT_SUBJEK-DAT_SUBJEK_BADAN
            }
        }

        return json_encode($data);
    }

    public function checkPPAT(Request $request)
    {
        $data = $this->checkNIK($request->nik);
        $data['type'] = 'nik';
        if ($data['valid'] == false) {
            $data = $this->checkNPWP($request->npwp);
            $data['type'] = 'npwp';
        }
        if ($data['valid']) {
            $nama = preg_replace('!,.s+!', ' ', str_replace('.', '', $data['nama']));
            // dd($nama);
            $names = explode(' ', $nama);
            foreach ($names as $name) {
                //$response = Curl::to('http://103.49.37.84:8080/BpnApiService/Api/BPHTB/getPPAT')
                $response = Curl::to('https://services.atrbpn.go.id/BpnApiService/api/bphtb/getPPAT')
                    ->withData(array('username' => 'dispendadki', 'password' => 'a', 'nama' => '%' . $name))
                    ->post();
                $response = json_decode($response);
                if (count($response->result)) {
                    foreach ($response->result as $result) {

                        $NOID = preg_replace('/[^A-Za-z0-9]/', '', $result->NOID);
                        $NOID = str_replace(' ', '', $NOID);

                        $data['result'][$NOID]['nama'] = strtoupper($result->NAMA);
                        $data['result'][$NOID]['nosk'] = strtoupper($result->NOSK);
                        $data['result'][$NOID]['kota'] = strtoupper($result->KOTA);
                        $data['result'][$NOID]['alamat'] = strtoupper($result->ALAMAT);
                    }
                    $data['selects'] = '';
                    foreach ($data['result'] as $noid => $bpn) {

                        $noid = preg_replace('/[^A-Za-z0-9]/', '', $noid);
                        $noid = str_replace(' ', '', $noid);

                        $data['selects'] .= '<optgroup label="' . $bpn['nosk'] . '">
                                        <option value="' . $noid . '" data-content="<span id=\'' . $noid . '\' data-noid=\'' . $noid . '\' data-nama=\'' . $bpn['nama'] . '\' data-nosk=\'' . $bpn['nosk'] . '\' data-kota=\'' . $bpn['kota'] . '\' data-alamat=\'' . $bpn['alamat'] . '\'>' . $bpn['nama'] . '</span>">' . $bpn['nama'] . '</option>
                                    </optgroup>';
                    }
                }
            }
            if (empty($data['selects'])) {
                $data['type'] = 'bpn';
                $data['valid'] = false;
                $data['selects'] = '<option disabled>-- Masukkan NIK / NPWP terlebih dahulu --</option>';
                $data['message'] = 'Data tidak ditemukan!';
            }
        } else {
            $data['selects'] = '<option disabled>-- Masukkan NIK / NPWP terlebih dahulu --</option>';
            $data['message'] = 'Data tidak ditemukan!';
        }
        return json_encode($data);
    }

    protected function checkNIK($id)
    {
        $response = Curl::to('http://10.15.90.192:8000/api/getnik/' . $id)
            ->get();
        // dd($response);
        $response = json_decode($response);
        if (isset($response->status) || (isset($response->ok) && $response->ok == false)) {
            $data['valid'] = false;
            $data['message'] = 'Data tidak ditemukan!';
        } else if (isset($response->nama_lgkp)) {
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
        } else {
            $data['valid'] = false;
            $data['message'] = 'Layanan pengecekan sedang mengalami gangguan, silakan coba beberapa saat lagi!';
        }
        return $data;
    }

    protected function checkNIKPerorangan(Request $request)
    {
        if (empty($request)) {
            return \Response::json([]);
        }

        $username  = 'pajakonline';
        $key = env('NIK_VERIFY_KEY', '');
        $nik_key = $request->id . '' . $key;
        $password  = hash('sha256', $nik_key);

        $kabkot = (in_array(strtoupper($request->kabupaten), array('JAKARTA TIMUR', 'JAKARTA BARAT', 'JAKARTA SELATAN', 'JAKARTA UTARA', 'JAKARTA PUSAT'))) ? 'KOTA ADM. ' . $request->kabupaten : $request->kabupaten;

        $auth       = base64_encode($username . ':' . $password);
        $data = [];
        $response = Curl::to('http://10.15.90.192:8000/api/getNikVerify')
            ->withHeaders([
                'Authorization: Basic ' . $auth
            ])
            ->withData(array('NIK' => strtoupper($request->id), 'NAMA_LGKP' => strtoupper($request->nama), 'ALAMAT' => strtoupper($request->alamat), 'NO_RT' => strtoupper($request->rt), 'NO_RW' => strtoupper($request->rw), 'KEL_NAME' => strtoupper($request->kelurahan), 'KEC_NAME' => strtoupper($request->kecamatan), 'KAB_NAME' => strtoupper($kabkot), 'PROP_NAME' => strtoupper($request->provinsi)))
            ->post();
        $response = json_decode($response);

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
        } else if ($response->code == 460) {
            $data['valid'] = false;
            $data['message'] = $response->error;
        }

        return $data;
        // return \Response::json($data);
    }

    protected function checkNIKV2(Request $request)
    {
        try {
            if (empty($request)) {
                return response()->json(['message' => 'Silahkan cek isian anda'], 500);
            }
            $username  = 'pajakonline';
            $key = env('NIK_VERIFY_KEY', '');
            $nik_key = $request->id . '' . $key;
            $password  = hash('sha256', $nik_key);
            // return json_encode($password);
            $auth       = base64_encode($username . ':' . $password);
            $kabkot = (in_array(strtoupper($request->kabupaten), array('JAKARTA TIMUR', 'JAKARTA BARAT', 'JAKARTA SELATAN', 'JAKARTA UTARA', 'JAKARTA PUSAT'))) ? 'KOTA ADM. ' . $request->kabupaten : $request->kabupaten;

            // return json_encode(array(
            //     'NIK' => strtoupper($request->id),
            //     'NAMA_LGKP' => strtoupper($request->nama),
            //     'ALAMAT' => strtoupper($request->alamat),
            //     'NO_RT' => strtoupper($request->rt),
            //     'NO_RW' => strtoupper($request->rw),
            //     'PROP_NAME' => strtoupper($request->provinsi),
            //     'KEL_NAME' => strtoupper($request->kelurahan),
            //     'KEC_NAME' => strtoupper($request->kecamatan),
            //     'KAB_NAME' => strtoupper($kabkot)));
            $data = [];
            $response = Curl::to('http://10.15.90.192:8000/api/getNikVerify')
                ->withHeaders([
                    'Authorization: Basic ' . $auth
                ])
                ->withData(array(
                    'NIK' => strtoupper($request->id),
                    'NAMA_LGKP' => strtoupper($request->nama),
                    'ALAMAT' => strtoupper($request->alamat),
                    'NO_RT' => strtoupper($request->rt),
                    'NO_RW' => strtoupper($request->rw),
                    'PROP_NAME' => strtoupper($request->provinsi),
                    'KEL_NAME' => strtoupper($request->kelurahan),
                    'KEC_NAME' => strtoupper($request->kecamatan),
                    'KAB_NAME' => strtoupper($kabkot)
                ))
                ->post();
            $response = json_decode($response);
            // return json_encode($response);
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
           // dd($data);
            return $data;
        } catch (Exception $error) {
            return response()->json(['message' => $error->getMessage()], 500);
        }

        // return \Response::json($data);

        // $response = Curl::to('http://10.15.90.192:8000/api/getnik/'.$id)
        //             ->get();
        //             // dd($response);
        // $response = json_decode($response);
        // if (isset($response->status) || (isset($response->ok) && $response->ok == false)) {
        //     $data['valid'] = false;
        //     $data['message'] = 'Data tidak ditemukan!';
        // } else if(isset($response->nama_lgkp)) {
        //     $data = [
        //         'valid' => true,
        //         'nama' => $response->nama_lgkp,
        //         'alamat' => $response->alamat,
        //         'provinsi' => 'DKI JAKARTA',
        //         'kabkot' => $response->kab_kota,
        //         'kecamatan' => $response->kecamatan,
        //         'kelurahan' => $response->kelurahan,
        //         'kdpos' => $response->kode_pos,
        //         'rt' => $response->no_rt,
        //         'rw' => $response->no_rw,
        //     ];
        // } else {
        //     $data['valid'] = false;
        //     $data['message'] = 'Layanan pengecekan sedang mengalami gangguan, silakan coba beberapa saat lagi!';
        // }
        //return $data;
    }


    public function nik($nik)
    {
        $user = request()->user();
            $subjek = DatSubjek::where([['id_kategori', '=', '90008001'], ['npwpd_new', '=', $nik]])->first();
            if ($subjek) {
                $model = DatSubjekPribadi::where('id_npwpd', $subjek->id_npwpd)->first();
                $kd_propinsi = RefPropinsi::where('nm_propinsi', $model->propinsi_huni)->first();

                if(!empty($kd_propinsi)){
                    $kd_kab_kota = RefDati2::where('nm_dati2', $model->kota_huni)->where('kd_propinsi', $kd_propinsi->kd_propinsi)->first();
                    if(!empty($kd_kab_kota)){
                        $kd_kecamatan = RefKecamatan::where('kd_dati2', $kd_kab_kota->kd_dati2)->where('kd_propinsi', $kd_propinsi->kd_propinsi)->where('nm_kecamatan', $model->kecamatan_huni)->first();
                        if(!empty($kd_kecamatan)){
                            $kd_kelurahan = RefKelurahan::where('kd_dati2', $kd_kab_kota->kd_dati2)->where('kd_propinsi', $kd_propinsi->kd_propinsi)->where('nm_kelurahan', $model->kelurahan_huni)->first();

                        }
                    }
                }

                $daftarTransaksi = DB::table('BPHTB_TBL_DAT_SUBJEK')
                                    ->leftJoin('BPHTB_TBL_DAT_SUBJEK_BPHTB', 'BPHTB_TBL_DAT_SUBJEK_BPHTB.ID_NPWPD', '=', 'BPHTB_TBL_DAT_SUBJEK.ID_NPWPD')
                                    ->leftJoin('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_SUBJEK_BPHTB.ID_NOPD', '=', 'BPHTB_TBL_DAT_OBJEK.ID_NOPD')
                                    ->leftJoin('BPHTB_TBL_DAT_OBJEK_BPHTB', 'BPHTB_TBL_DAT_OBJEK_BPHTB.ID_NOPD', '=', 'BPHTB_TBL_DAT_OBJEK.ID_NOPD')
                                    ->leftJoin('TMP_DAT_SSPD_BPHTB', 'BPHTB_TBL_DAT_OBJEK.ID_NOPD', '=', 'TMP_DAT_SSPD_BPHTB.ID_NOPD')
                                    ->leftjoin('BPHTB_TBL_DAT_PELAYANAN_DETAIL', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.ID_NOPD', '=', 'BPHTB_TBL_DAT_OBJEK.ID_NOPD')
                                    ->leftjoin('BPHTB_TBL_DAT_PELAYANAN', function ($join) {
                                        $join->on('BPHTB_TBL_DAT_PELAYANAN.ID_PELAYANAN', '=', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.ID_PELAYANAN')
                                            ->whereNotIn('BPHTB_TBL_DAT_PELAYANAN.ID_STATUS', [90025002, 90025003, 90025014, 90025009]);
                                    })
                                    ->where('BPHTB_TBL_DAT_SUBJEK.NPWPD_NEW', $nik)
                                    ->where('BPHTB_TBL_DAT_OBJEK.ID_JNS_PAJAK', 11)
                                    // ->where('BPHTB_TBL_DAT_OBJEK.ID_NOPD', '<>', $id_nopd)
                                    ->whereNotIn('BPHTB_TBL_DAT_OBJEK.ID_STATUS', [90025002, 90025003, 90025014, 90025009])
                                    // ->where('BPHTB_TBL_DAT_OBJEK.ID_STATUS', '90025001')
                                    ->where(function ($query) {
                                        $query->where('TMP_DAT_SSPD_BPHTB.ID_JENIS_OBJEK', '!=', 2)
                                            ->orWhereNull('TMP_DAT_SSPD_BPHTB.ID_JENIS_OBJEK');
                                    })
                                    ->whereNotNull('BPHTB_TBL_DAT_OBJEK.NOP_PBB')->count();

                if($daftarTransaksi == 0) {
                    $jumlahTransaksi = 0;
                } else {
                    $jumlahTransaksi = 1;
                }

                $data = [
                    'valid' => true,
                    "id" => $model->id_npwpd,
                    "nik" => $nik,
                    "nama" => $model->nama_wp,
                    "nama_lgkp" => $model->nama_wp,
                    "tmpt_lhr" => $model->tempat_lahir,
                    "tgl_lhr" => date('d-m-Y', strtotime($model->tgl_lahir)),
                    "alamat" => $subjek->alamat,
                    "alamat_lgkp" => $subjek->alamat,
                    "no_rt" => $model->rt_huni,
                    "no_rw" => $model->rw_huni,
                    "kd_kel" => $model->kd_wilayah_huni,
                    "kelurahan" => $model->kelurahan_huni,
                    "kecamatan" => $model->kecamatan_huni,
                    "kab_kota" => $model->kota_huni,
                    "provinsi" => $model->propinsi_huni,
                    "kd_kel" => $model->kd_wilayah_huni,
                    "kd_kelurahan" => (!empty($kd_kelurahan)) ? $kd_kelurahan->kd_kelurahan: null,
                    "kd_kecamatan" => (!empty($kd_kecamatan)) ? $kd_kecamatan->kd_kecamatan: null,
                    "kd_kab_kota" => (!empty($kd_kab_kota)) ? $kd_kab_kota->kd_dati2: null,
                    "kd_provinsi" => (!empty($kd_propinsi)) ? $kd_propinsi->kd_propinsi: null,
                    "kode_pos" => (!empty($model)) ? $model->kode_pos_huni: null,
                    "email" => (!empty($subjek)) ? $subjek->email: null,
                    "no_blok" => (!empty($model)) ? $model->blok_huni: null,
                    "telepon" => (!empty($subjek)) ? $subjek->telepon: null,
                    "npwp" => $model->npwpd,
                    "status_perkawinan" => (!empty($model)) ? $model->id_kawin: null,
                    "kebangsaan" =>  (!empty($model->kebangsaan)) ? $model->kebangsaan: null,
                    "hp" => $subjek->no_hp,
                    "negara_asal" => $model->negara_asal,
                    "niora" => $model->niora,
                    "no_paspor" => $model->no_paspor,
                    'jumlahTransaksi' => $jumlahTransaksi,
                ];
        } else {
            $data['valid'] = false;
            // $data['message'] = 'Layanan pengecekan sedang mengalami gangguan, silakan coba beberapa saat lagi!';
        }
        // return response()->json(['status' => 'failed', 'data' => 'Unauthorized']);
        return $data;
    }

    public function npwp($id)
    {
        $user = request()->user();
        $id = str_replace(".","",$id);
        $id = str_replace("-","",$id);

        $subjek = DatSubjek::where([['npwpd_new', '=', $id]])->first();

        if ($subjek) {
            $badan= DatSubjekBadan::where([['id_npwpd', '=',$subjek->id_npwpd]])->first();

            if(!empty($badan->kategori)){
                $jeniswp = RefParam::where([['id_param', '=', $badan->kategori]])->first();
            }
            if(!empty($badan->bentuk_badan)){
                $badan_hukum = RefParam::where([['id_param', '=', $badan->bentuk_badan]])->first();
            }
            if(!empty($badan->status_pusat_cabang)){
                $status_pusat_cabang = RefParam::where([['id_param', '=', $badan->status_pusat_cabang]])->first();
            }
            if(!empty($badan->permodalan_kepemilikan)){
                $permodalan_kepemilikan = RefParam::where([['id_param', '=', $badan->permodalan_kepemilikan]])->first();
            }
            if(!empty($badan->propinsi_badan)){
                $kd_propinsi = RefPropinsi::where('nm_propinsi', $badan->propinsi_badan)->first();
            }


            if(!empty($kd_propinsi)){
                $kd_kab_kota = RefDati2::where('nm_dati2', $badan->kota_badan)->where('kd_propinsi', $kd_propinsi->kd_propinsi)->first();
                if(!empty($kd_kab_kota)){
                    $kd_kecamatan = RefKecamatan::where('kd_dati2', $kd_kab_kota->kd_dati2)->where('kd_propinsi', $kd_propinsi->kd_propinsi)->where('nm_kecamatan', $badan->kecamatan_badan)->first();
                    if(!empty($kd_kecamatan)){
                        $kd_kelurahan = RefKelurahan::where('kd_dati2', $kd_kab_kota->kd_dati2)->where('kd_propinsi', $kd_propinsi->kd_propinsi)->where('nm_kelurahan', $badan->kelurahan_badan)->first();

                    }
                }
            }

            $daftarTransaksi = DB::table('BPHTB_TBL_DAT_SUBJEK')
                                    ->leftJoin('BPHTB_TBL_DAT_SUBJEK_BPHTB', 'BPHTB_TBL_DAT_SUBJEK_BPHTB.ID_NPWPD', '=', 'BPHTB_TBL_DAT_SUBJEK.ID_NPWPD')
                                    ->leftJoin('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_SUBJEK_BPHTB.ID_NOPD', '=', 'BPHTB_TBL_DAT_OBJEK.ID_NOPD')
                                    ->leftJoin('BPHTB_TBL_DAT_OBJEK_BPHTB', 'BPHTB_TBL_DAT_OBJEK_BPHTB.ID_NOPD', '=', 'BPHTB_TBL_DAT_OBJEK.ID_NOPD')
                                    ->leftJoin('TMP_DAT_SSPD_BPHTB', 'BPHTB_TBL_DAT_OBJEK.ID_NOPD', '=', 'TMP_DAT_SSPD_BPHTB.ID_NOPD')
                                    ->leftjoin('BPHTB_TBL_DAT_PELAYANAN_DETAIL', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.ID_NOPD', '=', 'BPHTB_TBL_DAT_OBJEK.ID_NOPD')
                                    ->leftjoin('BPHTB_TBL_DAT_PELAYANAN', function ($join) {
                                        $join->on('BPHTB_TBL_DAT_PELAYANAN.ID_PELAYANAN', '=', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.ID_PELAYANAN')
                                            ->whereNotIn('BPHTB_TBL_DAT_PELAYANAN.ID_STATUS', [90025002, 90025003, 90025014, 90025009]);
                                    })
                                    ->where('BPHTB_TBL_DAT_SUBJEK.NPWPD_NEW', $id)
                                    ->where('BPHTB_TBL_DAT_OBJEK.ID_JNS_PAJAK', 11)
                                    // ->where('BPHTB_TBL_DAT_OBJEK.ID_NOPD', '<>', $id_nopd)
                                    ->whereNotIn('BPHTB_TBL_DAT_OBJEK.ID_STATUS', [90025002, 90025003, 90025014, 90025009])
                                    // ->where('BPHTB_TBL_DAT_OBJEK.ID_STATUS', '90025001')
                                    ->where(function ($query) {
                                        $query->where('TMP_DAT_SSPD_BPHTB.ID_JENIS_OBJEK', '!=', 2)
                                            ->orWhereNull('TMP_DAT_SSPD_BPHTB.ID_JENIS_OBJEK');
                                    })
                                    ->whereNotNull('BPHTB_TBL_DAT_OBJEK.NOP_PBB')->count();

            if($daftarTransaksi == 0) {
                $jumlahTransaksi = 0;
            } else {
                $jumlahTransaksi = 1;
            }

            $data = [
                'valid' => true,
                'nama' => $subjek->nama,
                'jeniswp' => (!empty($jeniswp)) ? $jeniswp->nm_lookup: null,
                'kd_jeniswp' => (!empty($jeniswp)) ? $jeniswp->id_param: null,
                'alamat' => (!empty($badan)) ? $badan->jalan_badan : null,
                'jenis_pendaftaran_badan' => (!empty($badan->id_jns_daftar)) ? $badan->id_jns_daftar: null,
                'kategori_badan' => (!empty($badan)) ? $badan->kategori: null,
                'status_badan' => (!empty($badan)) ? $badan->status_pusat_cabang: null,
                'bentuk_badan' => (!empty($badan)) ? $badan->bentuk_badan: null,
                'status_kepemilikan' => (!empty($badan)) ? $badan->permodalan_kepemilikan: null,
                'provinsi' => (!empty($badan)) ? $badan->propinsi_badan : null,
                'kabkot' => (!empty($badan)) ? $badan->kota_badan : null,
                'kecamatan' => (!empty($badan)) ? $badan->kecamatan_badan : null,
                'kelurahan' => (!empty($badan)) ? $badan->kelurahan_badan : null,
                'npwp' => (!empty($badan)) ? $badan->npwp : null,
                'badan_hukum' => (!empty($badan_hukum)) ? $badan_hukum->nm_lookup: null,
                'kd_badan_hukum' => (!empty($badan_hukum)) ? $badan_hukum->id_param: null,
                'status_pusat_cabang' => (!empty($status_pusat_cabang)) ? $status_pusat_cabang->nm_lookup: null,
                'kd_status_pusat_cabang' =>(!empty($status_pusat_cabang)) ? $status_pusat_cabang->id_param: null,
                'permodalan_kepemilikan' => (!empty($permodalan_kepemilikan)) ? $permodalan_kepemilikan->nm_lookup: null,
                'kd_permodalan_kepemilikan' => (!empty($permodalan_kepemilikan)) ? $permodalan_kepemilikan->id_param: null,
                'fax' => (!empty($badan)) ? $badan->fax_badan : null,
                'rt_wp_badan' => (!empty($badan)) ?$badan->rt_badan : null,
                'rw_wp_badan' =>  (!empty($badan)) ? $badan->rw_badan : null,
                'blok_wp_badan' => (!empty($badan)) ? $badan->blok_badan : null,
                'no_wp_badan' => (!empty($badan)) ? $badan->nomor_badan : null,
                'kodepos_wp_badan' => (!empty($badan)) ? $badan->kode_pos_badan : null,
                'telepon' => (!empty($badan)) ? $badan->telp_badan : null,
                'hp' => $subjek->no_hp,
                'email' => (!empty($badan)) ? $badan->email_badan : null,
                "kd_kelurahan" => (!empty($kd_kelurahan)) ? $kd_kelurahan->kd_kelurahan: null,
                "kd_kecamatan" => (!empty($kd_kecamatan)) ? $kd_kecamatan->kd_kecamatan: null,
                "kd_kab_kota" => (!empty($kd_kab_kota)) ? $kd_kab_kota->kd_dati2: null,
                "kd_provinsi" => (!empty($kd_propinsi)) ? $kd_propinsi->kd_propinsi: null,
                'jumlahTransaksi' => $jumlahTransaksi,
            ];

        } else {
            $data['valid'] = false;
            $data['message'] = 'Layanan pengecekan sedang mengalami gangguan, silakan coba beberapa saat lagi!';
        }
        // return response()->json(['status' => 'failed', 'data' => 'Unauthorized']);
        return $data;
    }

    // protected function checkNPWP($id)
    // {
    //     // $response = Curl::to('http://10.15.90.192:8000/api/getnpwp/' . $id)
    //     //     ->get();

    //     // $response = json_decode($response);

    //     // if (isset($response->status) || (isset($response->ok) && $response->ok == false)) {
    //     //     $data['valid'] = false;
    //     //     $data['message'] = 'Data tidak ditemukan!';
    //     // } else if (isset($response->NAMA)) {
    //     //     $kec_kel = $this->getKecamatanKelurahan($response->KECAMATAN,$response->KELURAHAN);
    //     //     $data = [
    //     //         'valid' => true,
    //     //         'nama' => $response->NAMA,
    //     //         'jeniswp' => $response->JENIS_WP,
    //     //         'alamat' => $response->ALAMAT,
    //     //         'provinsi' => $response->PROVINSI,
    //     //         'kabkot' => $response->KABKOT,
    //     //         'kecamatan' => $response->KECAMATAN,
    //     //         'kelurahan' => $response->KELURAHAN,
    //     //         'npwp' => $response->NPWP,
    //     //         'badan_hukum' => $response->BADAN_HUKUM,
    //     //         'fax' => $response->FAX,
    //     //         'telp' => $response->TELP,
    //     //         'email' => $response->EMAIL,
    //     //         'kd_kecamatan' => $kec_kel->kd_kecamatan,
    //     //         'kd_kelurahan' => $kec_kel->kd_kelurahan,

    //     //     ];
    //     // } else {
    //     //     $data['valid'] = false;
    //     //     $data['message'] = 'Layanan pengecekan sedang mengalami gangguan, silakan coba beberapa saat lagi!';
    //     // }
    //     // return $data;


    //         $id = str_replace(".","",$id);
    //         $id = str_replace("-","",$id);

    //         $subjek = DatSubjek::where([['npwpd_new', '=', $id]])->first();

    //         if ($subjek) {
    //             $badan= DatSubjekBadan::where([['id_npwpd', '=',$subjek->id_npwpd]])->first();
    //             $jeniswp = RefParam::where([['id_param', '=', $badan->kategori]])->first();
    //             $badan_hukum = RefParam::where([['id_param', '=', $badan->bentuk_badan]])->first();

    //             if(!empty($badan->kecamatan_badan) && !empty($badan->kelurahan_badan)){
    //                 $kec_kel = $this->getKecamatanKelurahan($badan->kecamatan_badan,$badan->kelurahan_badan);

    //                 $kode_kec = $kec_kel->kd_kecamatan;
    //                 $kode_kel = $kec_kel->kd_kelurahan;
    //             }else{
    //                 $kode_kec = '';
    //                 $kode_kel = '';
    //             }

    //             $data = [
    //                 'valid' => true,
    //                 'nama' => $badan->nama_wp,
    //                 'jeniswp' => $jeniswp->nm_lookup,
    //                 'alamat' => $badan->jalan_badan,
    //                 'provinsi' => $badan->propinsi_badan,
    //                 'kabkot' => $badan->kota_badan,
    //                 'kecamatan' => $badan->kecamatan_badan,
    //                 'kelurahan' => $badan->kelurahan_badan,
    //                 'npwp' => $badan->npwp,
    //                 'badan_hukum' => $badan_hukum->nm_lookup,
    //                 'fax' => $badan->fax_badan,
    //                 'rt' => $badan->rt_badan,
    //                 'rw' => $badan->rw_badan,
    //                 'blok' => $badan->blok_badan,
    //                 'telp' => $badan->telp_badan,
    //                 'email' => $badan->email_badan,
    //                 'kd_kecamatan' => $kode_kec,
    //                 'kd_kelurahan' => $kode_kel,

    //             ];
    //         } else {
    //             $data['valid'] = false;
    //             $data['message'] = 'Layanan pengecekan sedang mengalami gangguan, silakan coba beberapa saat lagi...!';
    //         }
    //     return $data;
    // }

    protected function checkNPWP($id)
    {
        $response = Curl::to('http://10.15.90.192:8000/api/getnpwp/' . $id)
            ->get();
        $response = json_decode($response);

        if (isset($response->status) || (isset($response->ok) && $response->ok == false)) {
            $data['valid'] = false;
            $data['message'] = 'Data tidak ditemukan!';
        } else if (isset($response->NAMA)) {
            //$kec_kel = $this->getKecamatanKelurahan($response->KECAMATAN,$response->KELURAHAN);
            $data = [
                'valid' => true,
                'nama' => $response->NAMA,
                'jeniswp' => $response->JENIS_WP,
                'alamat' => $response->ALAMAT,
                'provinsi' => $response->PROVINSI,
                'kabkot' => $response->KABKOT,
                'kecamatan' => $response->KECAMATAN,
                'kelurahan' => $response->KELURAHAN,
                'npwp' => $response->NPWP,
                'badan_hukum' => $response->BADAN_HUKUM,
                'fax' => $response->FAX,
                'telp' => $response->TELP,
                'email' => $response->EMAIL,
                // 'kd_kecamatan' => $kec_kel->kd_kecamatan,
                // 'kd_kelurahan' => $kec_kel->kd_kelurahan,

            ];
        } else {
            $data['valid'] = false;
            $data['message'] = 'Layanan pengecekan sedang mengalami gangguan, silakan coba beberapa saat lagi!';
        }
        return $data;
    }

    protected function checkNPWPV2(Request $request)
    {
        $id = $request->id;
        $response = Curl::to('http://10.15.90.192:8000/api/getnpwp/' . $id)
            ->get();
        $response = json_decode($response);
        if (isset($response->status) || (isset($response->ok) && $response->ok == false)) {
            $data['valid'] = false;
            $data['message'] = 'Data tidak ditemukan!';
        } else if (isset($response->NAMA)) {
            //$kec_kel = $this->getKecamatanKelurahan($response->KECAMATAN,$response->KELURAHAN);

            if (!empty($request->is_detil) && $request->is_detil) {
                $wilayah_pbb = RefWilayahPbb::where('namakelurahan', $response->KELURAHAN)
                ->where('namakecamatan', $response->KECAMATAN)
                ->where('namawilayah', str_replace('KOTA ADM. ', '',$response->KABKOT))
                ->first();
                $data = [
                    'valid' => true,
                    'nama' => $response->NAMA,
                    'jeniswp' => $response->JENIS_WP,
                    'alamat' => $response->ALAMAT,
                    'provinsi' => $response->PROVINSI,
                    'kabkot' => $response->KABKOT,
                    'kecamatan' => $response->KECAMATAN,
                    'kelurahan' => $response->KELURAHAN,
                    'npwp' => $response->NPWP,
                    'badan_hukum' => $response->BADAN_HUKUM,
                    'fax' => $response->FAX,
                    'telp' => $response->TELP,
                    'email' => $response->EMAIL,
                    'kd_kecamatan' => (!empty($wilayah_pbb)) ? $wilayah_pbb->kd_kecamatan : null,
                    'kd_kelurahan' => (!empty($wilayah_pbb)) ? $wilayah_pbb->kd_kelurahan : null,
                    'kd_dati' => (!empty($wilayah_pbb)) ? $wilayah_pbb->kd_dati2 : null,

                    // 'kd_kecamatan' => $kec_kel->kd_kecamatan,
                    // 'kd_kelurahan' => $kec_kel->kd_kelurahan,
                ];
            }else{
                $data = [
                    'valid' => true,
                    'nama' => $response->NAMA,
                    'jeniswp' => $response->JENIS_WP,
                    'alamat' => $response->ALAMAT,
                    'provinsi' => $response->PROVINSI,
                    'kabkot' => $response->KABKOT,
                    'kecamatan' => $response->KECAMATAN,
                    'kelurahan' => $response->KELURAHAN,
                    'npwp' => $response->NPWP,
                    'badan_hukum' => $response->BADAN_HUKUM,
                    'fax' => $response->FAX,
                    'telp' => $response->TELP,
                    'email' => $response->EMAIL,
                    // 'kd_kecamatan' => $kec_kel->kd_kecamatan,
                    // 'kd_kelurahan' => $kec_kel->kd_kelurahan,
                ];
            }

        } else {
            $data['valid'] = false;
            $data['message'] = 'Layanan pengecekan sedang mengalami gangguan, silakan coba beberapa saat lagi!';
        }
        return $data;
    }

    protected function getKecamatanKelurahan($nama_kec,$nama_kel)
    {
        $kec_kel = DB::table('VW_REF_KELURAHAN')->where('NM_KECAMATAN', $nama_kec)
        ->where('NM_KELURAHAN', $nama_kel)->first();

        return $kec_kel;
    }

    protected function getNamaKecamatanKelurahan($id_kec,$id_kel)
    {
        $kec_kel = DB::table('VW_REF_KELURAHAN')->where('KD_KECAMATAN', $id_kec)
        ->where('KD_KELURAHAN', $id_kel)->first();

        return $kec_kel;
    }

    protected function getNamaKota($id_dati2)
    {
        $kec_kel = DB::table('VW_REF_DATI2')->where('KD_DATI2', $id_dati2)->first();

        return $kec_kel;
    }

    public function registered($email)
    {
        $user = Register::where('alamatemail', $email)->whereNull('tglaktivasi')->orderBy('registrasiid', 'desc')->first();
        if ($user) {
            return view('registered', compact('user'));
        } else {
            return redirect('register');
        }
    }

    public function registered_ppat($email)
    {
        $user = PPAT::where('alamatemail', $email)->whereNull('tglaktivasi')->orderBy('userid', 'desc')->first();
        if ($user) {
            return view('registered_ppat', compact('user'));
        } else {
            return redirect('register');
        }
    }

    public function activate($id, $auth)
    {
        $id = utf8_decode(base64_decode($id));
        $auth = utf8_decode(base64_decode($auth));
        $register = Register::where('registrasiid', $id)->where('kodeauthemail', $auth)->first();
        $check = User::where('registrasiid', $id)->where('kodeauthemail', $auth)->first();
        if ($check) {
            return redirect('login');
        }
        if ($register) {
            $user = new User;
            //$user->USERID = $this->generateId();
            $user->registrasiid = $register->registrasiid;
            $user->nama = $register->nama;
            $user->password = $register->password;
            $user->alamatemail = $register->alamatemail;
            $user->jeniswp = $register->jeniswp;
            $user->nik_npwp_nokehakiman = $register->nik_npwp_nokehakiman;
            $user->npwp = $register->npwp;
            $user->kodeauthemail = $register->kodeauthemail;
            $user->tglregistrasi = $register->tglregistrasi;
            $user->tglaktivasi = date('Y-m-d H:i:s');
            $user->alamat = $register->alamat;
            $user->telp = $register->telp;
            $user->rt = $register->rt;
            $user->rw = $register->rw;
            $user->nohp = $register->nohp;
            $user->itemverifikasi1 = $register->itemverifikasi1;
            $user->itemverifikasi2 = $register->itemverifikasi2;
            $user->provinsi = $register->provinsi;
            $user->kabkot = $register->kabkot;
            $user->kecamatan = $register->kecamatan;
            $user->kelurahan = $register->kelurahan;
            $user->save();
            $register->tglaktivasi = date('Y-m-d H:i:s');
            $register->save();
            $info['status'] = 'success';
            $info['title'] = 'Aktivasi Berhasil';
            $info['message'] = 'Selamat Akun anda sudah aktif , Silahkan Login kembali';
        } else {
            $info['status'] = 'error';
            $info['title'] = 'Aktivasi Gagal';
            $info['message'] = 'Maaf Aktivasi akun anda gagal silakan registrasi kembali';
        }
        return view('aktivasi', compact('info'));
    }

    private function generateId()
    {
        $dual = DB::table('DUAL')->select(DB::raw('SEQ_REGISTRASI.NEXTVAL AS NEXTID'))->get()[0];
        return $dual->nextid;
    }

    public function activate_ppat($id, $auth)
    {
        $id = utf8_decode(base64_decode($id));
        $auth = utf8_decode(base64_decode($auth));
        $ppat = PPAT::where('userid', $id)->where('kodeauthemail', $auth)->first();
        if (!empty($ppat->tglaktivasi)) {
            return redirect('login');
        }
        if ($ppat) {
            $ppat->tglaktivasi = date('Y-m-d H:i:s');
            $ppat->save();
            $info['status'] = 'success';
            $info['title'] = 'Aktivasi Berhasil';
            $info['message'] = 'Selamat Akun anda sudah aktif , Silahkan Login kembali';
        } else {
            $info['status'] = 'error';
            $info['title'] = 'Aktivasi Gagal';
            $info['message'] = 'Maaf Aktivasi akun anda gagal silakan registrasi kembali';
        }
        return view('aktivasi', compact('info'));
    }

    public function select_ppat(Request $request) // fungsi untuk mengambil data interest (autocomplete) di halaman depan (frontend)
    {
        $term = strtoupper(trim($request->q));
        if (empty($term)) {
            return \Response::json([]);
        }
        $ppats = PPAT::whereRaw('upper(nama_bpn) like ?', ['%' . $term . '%'])->get();
        $response = [];
        foreach ($ppats as $ppat) {
            $response[] = ['id' => $ppat->userid, 'text' => '[' . $ppat->no_sk . '] ' . $ppat->nama_bpn];
        }
        return \Response::json($response);
    }

    public function select_ppat_bpn(Request $request) // fungsi untuk mengambil data interest (autocomplete) di halaman depan (frontend)
    {
        $term = strtoupper(trim($request->q));
        if (empty($term)) {
            return \Response::json([]);
        }
        $data = [];
        // $response = Curl::to('http://103.49.37.84:8080/BpnApiService/Api/BPHTB/getPPAT')
        $response = Curl::to('https://services.atrbpn.go.id/BpnApiService/api/bphtb/getPPAT')
            ->withData( array( 'username' => 'dispendadki', 'password' => 'a', 'nama' => '%'.$term ) )
            ->post();
        $response = json_decode($response);
        if (count($response->result)) {
            foreach ($response->result as $result) {
                $data[] = ['id' => $result->NOSK.' ]===[ '.$result->NAMA, 'text' => '['.$result->NOSK.'] '.$result->NAMA];
            }
        }
        return \Response::json($data);
    }

    public function terbilang($price)
    {
        return strtoupper(terbilang($price, ' rupiah'));
    }

    public function get_images($jeniswp, $folder, $filename)
    {
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        if ($jeniswp == 'WP') {
            $path = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder . '/' . $filename;
        } else if ($jeniswp == 'PPAT') {
            $path = $pajakonlinefiles . '/Data-PPAT/' . $folder . '/' . $filename;
        }
        if (!file_exists($path)) {
            $path = base_path('public/images/no-image.jpg');
        }

        $file = File::get($path);
        $type = File::mimeType($path);

        $response = \Response::make($file, 200);
        $response->header("Content-Type", $type);

        return $response;
    }

    public function get_images_pelayanan($jeniswp, $folder, $nopel, $filename)
    {
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        if ($jeniswp == 'WP') {
            $path = $pajakonlinefiles . '/pelayanan_general/' . $folder . '/' . $nopel . '/' . $filename;
        } else if ($jeniswp == 'PPAT') {
            $path = $pajakonlinefiles . '/pelayanan_general/' . $folder . '/' . $nopel . '/' . $filename;
        }
        if (!file_exists($path)) {
            $path = base_path('public/images/no-image.jpg');
        }

        $file = File::get($path);
        $type = File::mimeType($path);

        $response = \Response::make($file, 200);
        $response->header("Content-Type", $type);

        return $response;
    }


    public function cetak_sk_pelayananumum()
    {
        $encryptedPath = request()->query('file');
        try {
            $path = @decrypt($encryptedPath);

            if (!file_exists($path)) {
                $path = base_path('public/images/no-image.jpg');
            }


            $file = File::get($path);
            $type = File::mimeType($path);
            $response = \Response::make($file, 200);
            $response->header("Content-Type", $type);

            return $response;
        } catch (\Throwable $th) {
            return response("Url tidak valid!");
        }
    }

    public function checkBank(Request $request)
    {
        $listbank = CaraBayar::where('parentid', $request->id)->where('isaktif', 1)->get();
        $html = '<tr id="bank">
                    <th>' . $request->deskripsi . '<span class="col-red">*</span></th>
                    <td>
                        <div class="input-group">';
        foreach ($listbank as $bank) {
            $html .= '<input name="bank" type="radio" id="cara' . $bank->carabayarid . '" class="with-gap radio-col-green" value="' . $bank->carabayarid . '" onchange="checkCaranya(' . $bank->carabayarid . ');" required>
                        <label for="cara' . $bank->carabayarid . '">' . $bank->deskripsi . '</label>';
        }
        $html .= '</div></td></tr>';
        return $html;
    }

    public function checkCaranya(Request $request)
    {
        $carabayar = CaraBayar::where('carabayarid', $request->id)->first();
        $html = '<tr id="caranya">
                    <th>Cara Pembayaran</th>
                    <td><h4>' . $carabayar->deskripsi . '</h4><ol>';
        foreach ($carabayar->petunjukbayar as $caranya) {
            $html .= '<li>' . $caranya->deskripsi . '</li>';
        }

        if($request->get('id') == 84) {
            $petunjukbayarva = RefPetunjukBayar::where('carabayarid', 2)->first();
            if($petunjukbayarva->petunjukbayarid == 1) {
                $petunjukbayarvirtual4 = RefPetunjukBayar::where('carabayarid', 4)->where('petunjukbayarid', 24)->first();
                $html = '<tr id="caranya" class="carabayarva">
                        <td>Cara Pembayaran</td>
                        <td><h4>' . $petunjukbayarvirtual4->deskripsi . '</h4><ol>';

                $petunjukbayarvirtual4 = RefPetunjukBayar::where('carabayarid', 4)->where('parentid', 24)->orderBy('nomor', 'ASC')->get();
                foreach ($petunjukbayarvirtual4 as $caranya) {
                    if($caranya->nomor != null) {
                        $html .= '<li>' . $caranya->deskripsi . '</li>';
                    }
                }

                $petunjukbayarvirtual5 = RefPetunjukBayar::where('carabayarid', 4)->where('petunjukbayarid', 31)->first();
                $html .= '<tr id="caranya" class="carabayarva">
                        <td></td>
                        <td><h4>' . $petunjukbayarvirtual5->deskripsi . '</h4><ol>';

                $petunjukbayarvirtual5 = RefPetunjukBayar::where('carabayarid', 4)->where('parentid', 31)->orderBy('nomor', 'ASC')->get();
                foreach ($petunjukbayarvirtual5 as $caranya) {
                    if($caranya->nomor != null) {
                        $html .= '<li>' . $caranya->deskripsi . '</li>';
                    }
                }

                $petunjukbayarvirtual2 = RefPetunjukBayar::where('carabayarid', 2)->where('petunjukbayarid', 9)->first();
                $html .= '<tr id="caranya" class="carabayarva">
                        <td></td>
                        <td><h4>' . $petunjukbayarvirtual2->deskripsi . '</h4><ol>';

                $petunjukbayarvirtual2 = RefPetunjukBayar::where('carabayarid', 2)->where('parentid', 9)->orderBy('nomor', 'ASC')->get();
                foreach ($petunjukbayarvirtual2 as $caranya) {
                    if($caranya->nomor != null) {
                        $html .= '<li>' . $caranya->deskripsi . '</li>';
                    }
                }

                $petunjukbayarvirtual = RefPetunjukBayar::where('carabayarid', 2)->where('petunjukbayarid', 1)->first();

                $html .= '<tr id="caranya" class="carabayarva">
                        <th></th>
                        <td><h4>' . $petunjukbayarvirtual->deskripsi . '</h4><ol>';

                $petunjukbayarvirtual = RefPetunjukBayar::where('carabayarid', 2)->where('parentid', 1)->orderBy('nomor', 'ASC')->get();

                foreach ($petunjukbayarvirtual as $caranya) {
                    if($caranya->nomor != null) {
                        $html .= '<li>' . $caranya->deskripsi . '</li>';
                    }
                }

                $petunjukbayarvirtual3 = RefPetunjukBayar::where('carabayarid', 3)->where('petunjukbayarid', 16)->first();
                $html .= '<tr id="caranya" class="carabayarva">
                        <td></td>
                        <td><h4>' . $petunjukbayarvirtual3->deskripsi . '</h4><ol>';

                $petunjukbayarvirtual3 = RefPetunjukBayar::where('carabayarid', 3)->where('parentid', 16)->orderBy('nomor', 'ASC')->get();
                foreach ($petunjukbayarvirtual3 as $caranya) {
                    if($caranya->nomor != null) {
                        $html .= '<li>' . $caranya->deskripsi . '</li>';
                    }
                }

                $petunjukbayarvirtual6 = RefPetunjukBayar::where('carabayarid', 3)->where('petunjukbayarid', 35)->first();
                $html .= '<tr id="caranya" class="carabayarva">
                        <td></td>
                        <td><h4>' . $petunjukbayarvirtual6->deskripsi . '</h4><ol>';

                $petunjukbayarvirtual6 = RefPetunjukBayar::where('carabayarid', 3)->where('parentid', 35)->orderBy('nomor', 'ASC')->get();
                foreach ($petunjukbayarvirtual6 as $caranya) {
                    if($caranya->nomor != null) {
                        $html .= '<li>' . $caranya->deskripsi . '</li>';
                    }
                }

                $petunjukbayarvirtual7 = RefPetunjukBayar::where('carabayarid', 5)->where('petunjukbayarid', 42)->first();
                $html .= '<tr id="caranya" class="carabayarva">
                        <td></td>
                        <td><h4>' . $petunjukbayarvirtual7->deskripsi . '</h4><ol>';

                $petunjukbayarvirtual7 = RefPetunjukBayar::where('carabayarid', 5)->where('parentid', 42)->orderBy('nomor', 'ASC')->get();
                foreach ($petunjukbayarvirtual7 as $caranya) {
                    if($caranya->nomor != null) {
                        $html .= '<li>' . $caranya->deskripsi . '</li>';
                    }
                }

                $petunjukbayarvirtual8 = RefPetunjukBayar::where('carabayarid', 5)->where('petunjukbayarid', 51)->first();
                $html .= '<tr id="caranya" class="carabayarva">
                        <td></td>
                        <td><h4>' . $petunjukbayarvirtual8->deskripsi . '</h4><ol>';

                $petunjukbayarvirtual8 = RefPetunjukBayar::where('carabayarid', 5)->where('parentid', 51)->orderBy('nomor', 'ASC')->get();
                foreach ($petunjukbayarvirtual8 as $caranya) {
                    if($caranya->nomor != null) {
                        $html .= '<li>' . $caranya->deskripsi . '</li>';
                    }
                }
            }
            $html .= '</ol></td></tr>';
            $html .= '<tr id="konfirmasi"><td colspan="2"><button class="btn btn-success pull-right" @click="$store.virtualAccount.prosesVirtualAccount()" x-bind:disabled="$store.virtualAccount.isLoading" x-text="$store.virtualAccount.isLoading ? "Loading" : "Proses"">Konfirmasi dan Proses</button></td></tr>';
            return $html;
        }

        $html .= '</ol></td></tr>';
        $html .= '<tr id="konfirmasi"><td colspan="2"><button type="submit" class="btn btn-success pull-right">Konfirmasi dan Proses</button></td></tr>';
        return $html;
    }

    public function unduh_petunjuk_registrasi()
    {
        return response()->download(public_path() . '/petunjuk_registrasi.pdf');
    }

    public function get_file()
    {
        $path = request()->query('file');
        if (!$path) abort(404);

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
        ]);

        $result = $hcp->getBuffer($path);
        if (!$result['response']) return response()->json(['message' => 'No response from HCP']);

        $response = \Response::make($result['response'], 200);
        $response->header("Content-Type", $result['type'])
            ->header("Content-disposition", $result['Content-Disposition'] . '; filename="' . $result['filename'] . '"');

        return $response;
    }

    public function faq()
    {
        $fra = Faq::where('status_aktif', 1)->orderByDesc('views')->limit(8)->get();
        $refFaq = RefFaq::where('status_aktif', 1)->get();

        return view('landing.faq', compact('fra', 'refFaq'));
    }

    public function show_faq($id)
    {
        $data = Faq::findOrFail($id);
        $data->views += 1;
        $data->save();

        $rand = rand(0, 1);

        $related = Faq::where('ref_id', $data->ref_id)
            ->where('id', '!=', $data->id)
            ->orderBy("views", $rand ? 'asc' : 'desc')
            ->limit(20)->get()->random(6);

        return view('landing.article', compact('data', 'related'));
    }

    public function show_ref($id)
    {
        $data = Faq::where('ref_id', $id)
            ->get();
        $related = RefFaq::where('id', "!=", $id)
            ->get();

        return view('landing.list-article', compact('data', 'related'));
    }

    public function search(Request $request)
    {
        $search = strtolower($request->search);
        $data = Faq::whereRaw('lower(judul) LIKE (?)', "%{$search}%")->get();

        return $data;
    }

    public function read_messages(Request $request)
    {
        $messages = Message::where('seen', false)->findMany($request->unreadMessagesId);
        foreach ($messages as $message) {
            $message->seen = true;
            $message->save();
        }

        return response()->json(['success']);
    }

    public function testing_ws(Request $request)
    {
        event(new RealTimeMessage('Hallo testing ws'));
        return json_encode('testing ws');
    }

    public function popup_active(Request $request)
    {
        $data = Berita::where([
            ['is_popup', '=', 1],
            ['tanggal_mulai', '<=', Carbon::now()->startOfDay()],
            ['tanggal_berakhir', '>=', Carbon::now()->endOfDay()]
        ])->first();
            // return json_encode($data);
        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);

        $image = (!empty($data)) ? $hcp->hcp_file_get(config('bprd.hcp.pajakonline.api_path').'/'.$data->attachment_path) : null;
        return (!empty($data)) ? view('petugas.superadmin.popup.popup_modal', array('popup' => $data, 'image' => $image)) : null;
    }

    public function detailReklame(Request $request)
    {
        // $getLastSkpd =
        // return json_encode(base64_decode($request->no_nopd));
        $no_nopd = base64_decode($request->no_nopd);
        $getLastSkpd = RefReklameSkpdAkhir::where('nopd', $no_nopd)->first();
        $dataDetail = DB::table('vw_bill_reklame')->where('no_skpd', $getLastSkpd->nomorpenetapan)->first();
        $dateDiff = Carbon::now()->diffInDays(Carbon::parse($dataDetail->pasang_akhir), false);
        $list_penetapan = RefReklame::where('nopd', $no_nopd)->orderBy('pasang_akhir', 'asc')->get();
        // return json_encode($list_penetapan);
        if (empty($dataDetail)) {
            return abort(404);
        }

        return view('wp/reklame/information_reklame', compact('dataDetail', 'dateDiff', 'list_penetapan'));
    }


    public function checkDataPenjualBPHTB(Request $request)
    {

        if ($request->type == 'nik') {

            $jnsPelayanan = explode('|',$request->jnsPelayanan);
            $jnsPajak = intval($jnsPelayanan[0]);

            if($jnsPajak == '14'){
                $response = Curl::to('http://10.15.90.192:3111/getTCNIKNPWP?NIKNPWP='.$request->id)
                ->get();
                $response = json_decode($response);
                if(is_object($response)){
                    $data = $this->checkNIKV2BPHTB(['id' => preg_replace("/[^0-9]/", "", $request->id), 'nama' => $request->nama, 'jnsPelayanan' => $request->jnsPelayanan]);
                }else{
                    $count = count($response);
                    $cek_api = '2';
                    for($i=0;$i<$count;$i++){
                        if ($response[$i]->NILAI_TUNGGAKAN != '0' && $response[$i]->JNS_PAJAK != 'PBB'){
                            $cek_api = 1;
                        }
                    }
                    if($cek_api != '1'){
                        $data = $this->checkNIKV2BPHTB(['id' => preg_replace("/[^0-9]/", "", $request->id), 'nama' => $request->nama, 'jnsPelayanan' => $request->jnsPelayanan]);
                    } else{
                        // dd($response);
                        $jns_pajak =[];
                        $nopd = [];
                        $nilai = [];
                        $max = 0;
                        for($i=0;$i<$count;$i++){
                            if ($response[$i]->NILAI_TUNGGAKAN != '0' && $max < 5 && $response[$i]->JNS_PAJAK != 'PBB'){
                                $max++;
                                array_push($jns_pajak, $response[$i]->JNS_PAJAK);
                                array_push($nopd, $response[$i]->NOPD);
                                array_push($nilai, $response[$i]->NILAI_TUNGGAKAN);
                            }
                        }
                        $jns_pajak = json_encode($jns_pajak);
                        $nopd = json_encode($nopd);
                        $nilai = json_encode($nilai);
                        $data['jns_pajak'] = $jns_pajak;
                        $data['nopd'] = $nopd;
                        $data['nilai'] = $nilai;
                        $data['valid'] = false;
                        $data['message_id'] = '03';
                        $data['message'] = 'NIK Masih Ada Tunggakan. Silahkan hubungi UPPPD Terkait';
                        $data['PROP_NAME'] = '';
                    }
                }
                // $data = $this->checkNIKV2BPHTB(['id' => preg_replace("/[^0-9]/", "", $request->id), 'nama' => $request->nama, 'jnsPelayanan' => $request->jnsPelayanan]);
            } elseif($jnsPajak == '3' || $jnsPajak == '5' || $jnsPajak == '6' || $jnsPajak == '7' || $jnsPajak == '9' || $jnsPajak == '10') {
                $data = $this->checkNIKV2BPHTB(['id' => preg_replace("/[^0-9]/", "", $request->id), 'nama' => $request->nama, 'jnsPelayanan' => $request->jnsPelayanan]);
            } else {
                $data = $this->checkNIKV2BPHTB(['id' => preg_replace("/[^0-9]/", "", $request->id), 'nama' => $request->nama]);
            }

            if($data['valid'] == false || $data['NAMA_LGKP'] == "Tidak Sesuai") {
                session()->flash('error', "NIK & Nama anda tidak valid / tidak sesuai");
            }
        } else {
            $data = $this->checkNPWP($request->id);
        }
        return json_encode($data);
    }

    protected function checkNIKV2BPHTB($request)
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
                    'NAMA_LGKP' => strtoupper($request->nama),
                    // 'ALAMAT' => strtoupper($request->alamat),
                    // 'NO_RT' => strtoupper($request->rt),
                    // 'NO_RW' => strtoupper($request->rw),
                    'PROP_NAME' => 'DKI JAKARTA'))
                    // 'KEL_NAME' => strtoupper($request->kelurahan),
                    // 'KEC_NAME' => strtoupper($request->kecamatan),
                    // 'KAB_NAME' => strtoupper($kabkot)))
                ->post();
            $response = json_decode($response);

            $data['NO_PROP'] = '';
            $jnsPajak = explode('|',$request->jnsPelayanan);
            $jnsPelayanan = intval($jnsPajak[2]);
            $jnsSubpelayanan = intval($jnsPajak[3]);

            if (!empty($response->error)){
                $data['valid'] = false;
                $data['message_id'] = '';
                $data['message'] = $response->error;
                $data['NAMA_LGKP'] = '';
                $data['PROP_NAME'] = '';
            } else {
                $res_nama_lgkp = substr($response->NAMA_LGKP, 0, 12);
                $res_prop = substr($response->PROP_NAME, 0, 12);
                if ($res_nama_lgkp == 'Tidak Sesuai') {
                    $data['valid'] = false;
                    $data['message_id'] = '01';
                    $data['message'] = 'Data Tidak Ditemukan, NIK dan Nama tidak sesuai dengan database kependudukan';
                    $data['NAMA_LGKP'] = $res_nama_lgkp;
                } elseif ($jnsPelayanan == '14015' && $jnsSubpelayanan != '1401504' && $res_prop == 'Tidak Sesuai') {
                    $data['valid'] = false;
                    $data['message_id'] = '02';
                    $data['message'] = 'Domisili tidak valid, KTP diluar wilayah DKI Jakarta';
                    $data['PROP_NAME'] = $res_prop;
                } else {
                    $data['valid'] = true;
                    $data['message_id'] = '00';
                    $data['message'] = 'NIK tervalidasi di database Kependudukan, Silahkan isi data lengkap anda';
                    $data['NAMA_LGKP'] = $res_nama_lgkp;
                    $data['PROP_NAME'] = $res_prop;
                }
            }
            return $data;
        } catch (Exception $error) {
            return response()->json(['message' => $error->getMessage()], 500);
        }
    }
    public function update_subjek(Request $request)
    {
       //return json_encode($request->all());
        $data_subjek = $request->data_subjek;
        $data_subjek_detail = $request->subjek_detail;
        $type= $request->type;
        try{
            \DB::connection('coretax')->beginTransaction();
            if($type == 'nik'){
                $kec_kel = $this->getNamaKecamatanKelurahan($data_subjek_detail['kecamatan_huni'],$data_subjek_detail['kelurahan_huni']);
                $kota = $this->getNamaKota($data_subjek_detail['kota_huni']);
                $updateSubjek = DatSubjek::where('npwpd', $data_subjek['npwpd'])
                ->orWhere('npwpd_new', '=', $data_subjek['npwpd'])
                ->update([
                    'npwpd' => $data_subjek['npwpd'],
                    'nama' => strtoupper($data_subjek['nama']),
                    'alamat' => strtoupper($data_subjek['alamat']),
                    'nip_petugas' => 'eBPHTB',
                    'id_jenis_nik' => '90049001',
                    'telepon' => $data_subjek['telepon'],
                    'email' => $data_subjek['email'],
                    'tgl_upd' => date('Y-m-d H:i:s'),

                ]);

                $updateSubjekPribadi = DatSubjekPribadi::where('npwpd', $data_subjek_detail['npwpd'])
                ->update([
                    'npwpd' => $data_subjek_detail['npwpd'],
                    'npwp' => $data_subjek['npwp'],
                    'id_jns_daftar' => 90007001,
                    'nik' => $data_subjek_detail['nik'],
                    'nama_wp' => $data_subjek_detail['nama_wp'],
                    'tempat_lahir' => $data_subjek_detail['tempat_lahir'],
                    'tgl_lahir' => $data_subjek_detail['tgl_lahir'],
                    'jalan_huni' => $data_subjek_detail['jalan_huni'],
                    'rt_huni' => $data_subjek_detail['rt_huni'],
                    'rw_huni' => $data_subjek_detail['rw_huni'],
                    'kelurahan_huni' => $data_subjek_detail['kelurahan_huni'],
                    'kecamatan_huni' => $data_subjek_detail['kecamatan_huni'],
                    'kota_huni' => $data_subjek_detail['kota_huni'],
                    'propinsi_huni' => $data_subjek_detail['propinsi_huni'],
                    'kode_pos_huni' => $data_subjek_detail['kode_pos_huni'],
                    'jalan_domisili' => $data_subjek_detail['jalan_domisili'],
                    'blok_huni' => $data_subjek_detail['blok_huni'],
                    'id_kawin' => $data_subjek_detail['id_kawin'],
                    'kebangsaan' => $data_subjek_detail['kebangsaan'],
                    'telp_huni' => $data_subjek['telepon'],
                    'tgl_upd' => date('Y-m-d H:i:s'),
                    'nip_petugas' => 'eBPHTB',
                    'id_status' => '90025001',
                ]);


                if ($updateSubjek && $updateSubjekPribadi){
                    \DB::connection('coretax')->commit();
                    $data['valid'] = true;
                    $data['message'] = 'Data Subjek berhasil diupdate.';
                    return $data;
                } else {
                    $data['valid'] = false;
                    $data['message'] = 'Data Subjek gagal diupdate.';
                    return $data;
                }

            }else if($type == 'npwp'){
                $kec_kel = $this->getNamaKecamatanKelurahan($data_subjek_detail['kecamatan_badan'],$data_subjek_detail['kelurahan_badan']);
                $kota = $this->getNamaKota($data_subjek_detail['kota_badan']);

                $updateSubjek = DatSubjek::where('npwpd', $data_subjek['npwpd'])
                ->orWhere('npwpd_new', '=', $data_subjek['npwpd'])
                ->update([
                    'npwpd' => $data_subjek['npwpd'],
                    'nama' => strtoupper($data_subjek['nama']),
                    'alamat' => strtoupper($data_subjek['alamat']),
                    'nip_petugas' => 'eBPHTB',
                    'telepon' => $data_subjek['telepon'],
                    'email' => $data_subjek['email'],
                    'tgl_upd' => date('Y-m-d H:i:s'),
                ]);

                $updateSubjekBadan = DatSubjekBadan::where('npwpd', $data_subjek_detail['npwpd'])
                ->update([
                    'npwpd' => $data_subjek_detail['npwpd'],
                    'nama_wp' => $data_subjek_detail['nama_wp'],
                    'jalan_badan' => $data_subjek_detail['jalan_badan'],
                    'blok_badan' => $data_subjek_detail['blok_badan'],
                    'nomor_badan' => $data_subjek_detail['nomor_badan'],
                    'rt_badan' => $data_subjek_detail['rt_badan'],
                    'rw_badan' => $data_subjek_detail['rw_badan'],
                    'kelurahan_badan' => $kec_kel->nm_kelurahan,
                    'kecamatan_badan' => $kec_kel->nm_kecamatan,
                    'kota_badan' => $kota->nm_dati2,
                    'propinsi_badan' => 'DKI JAKARTA',
                    'kode_pos_badan' => $data_subjek_detail['kode_pos_badan'],
                    'telp_badan' => $data_subjek_detail['telp_badan'],
                    'fax_badan' => $data_subjek_detail['fax_badan'],
                    'email_badan' => $data_subjek_detail['email_badan'],
                    'tgl_upd' => date('Y-m-d H:i:s'),
                    'nip_petugas' => 'eBPHTB',
                ]);


                if ($updateSubjek && $updateSubjekBadan){
                    \DB::connection('coretax')->commit();
                    $data['valid'] = true;
                    $data['message'] = 'Data Subjek berhasil diupdate.';
                    return $data;
                } else {
                    $data['valid'] = false;
                    $data['message'] = 'Data Subjek gagal diupdate.';
                    return $data;
                }
            }else{

            }
        } catch (Exception $error) {
            return response()->json(['message' => $error->getMessage()], 500);
        }
    }

    public function checkDataPenjualBPHTBPengenaan(Request $request)
    {
        if ($request->type == 'nik') {
            $data = $this->checkNIKV2Pengenaan(['id' => preg_replace("/[^0-9]/", "", $request->id), 'nama' => $request->nama, 'no_prop' => $request->no_prop]);
        } else {
            $data = $this->checkNPWP($request->id);
        }
        return json_encode($data);
    }

    protected function checkNIKV2Pengenaan($request)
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
            // $kabkot = (in_array(strtoupper($request->kabupaten), array('JAKARTA TIMUR', 'JAKARTA BARAT', 'JAKARTA SELATAN', 'JAKARTA UTARA', 'JAKARTA PUSAT'))) ? 'KOTA ADM. ' . $request->kabupaten : $request->kabupaten;

            // return json_encode(array(
            //     'NIK' => strtoupper($request->id),
            //     'NAMA_LGKP' => strtoupper($request->nama),
            //     'ALAMAT' => strtoupper($request->alamat),
            //     'NO_RT' => strtoupper($request->rt),
            //     'NO_RW' => strtoupper($request->rw),
            //     'PROP_NAME' => strtoupper($request->provinsi),
            //     'KEL_NAME' => strtoupper($request->kelurahan),
            //     'KEC_NAME' => strtoupper($request->kecamatan),
            //     'KAB_NAME' => strtoupper($kabkot)));
            $data = [];
            $response = Curl::to('http://10.15.90.192:8000/api/getNikVerify')
            // $response = Curl::to('http://10.0.0.49:8080/dukcapil/get_json/31/bapenda_31/koneksitas_verifby_elemen')
                ->withHeaders([
                    'Authorization: Basic ' . $auth
                ])
                ->withData(array(
                    'NIK' => strtoupper($request->id),
                    'NAMA_LGKP' => strtoupper($request->nama),
                    // 'ALAMAT' => strtoupper($request->alamat),
                    // 'NO_RT' => strtoupper($request->rt),
                    // 'NO_RW' => strtoupper($request->rw),
                    'NO_PROP' => $request->no_prop,
                    // 'PROP_NAME' => strtoupper($request->provinsi),
                    // 'KEL_NAME' => strtoupper($request->kelurahan),
                    // 'KEC_NAME' => strtoupper($request->kecamatan),
                    // 'KAB_NAME' => strtoupper($kabkot)
                ))
                ->post();
            $response = json_decode($response);
            // return json_encode($response);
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

            // dd($request, $response);
            if (!empty($response->NIK)) {
                $data = [
                    'valid' => true,
                    'NIK' => $response->NIK,
                    'NAMA_LGKP' => $res_nama_lgkp,
                    'NO_PROP' => $request->no_prop,
                    // 'NO_KAB' => $response->NO_KAB,
                    // 'ALAMAT' => $res_alamat,
                    // 'NO_RT' => $response->NO_RT,
                    // 'NO_RW' => $response->NO_RW,
                    // 'KEL_NAME' => $response->KEL_NAME,
                    // 'KEC_NAME' => $response->KEC_NAME,
                    // 'KAB_NAME' => $response->KAB_NAME,
                    // 'PROP_NAME' => $response->PROP_NAME
                ];
            }
            // dd($data);
            return $data;
        } catch (Exception $error) {
            return response()->json(['message' => $error->getMessage()], 500);
        }
    }

    public function monitoringReklameProgress(Request $request)
    {
        $data = array(
            'list_upppd' => DB::select(DB::RAW("SELECT ID, UNITKERJA, UNIT_KEWENANGAN_REKLAME FROM TBL_REF_KANTOR WHERE UNITKERJA LIKE 'UPPPD%'"))
        );
        return view('landing/monitoring_reklame', $data);
    }

    public function dataMonitoringReklameProgress(Request $request)
    {
        $columns = array(
            0 => 'no',
            1 => 'nop',
            2 => 'no_ketetapan_lama',
            3 => 'no_ketetapan_baru',
            4 => 'tgl_entri',
            5 => 'd_pel_rek.unit_kewenangan',
            6 => 'status',
        );

        $status_keterangan = array(
            8 => 'PERMOHONAN MENUNGGU APPROVAL KA. TU',
            9 => 'PERMOHONAN MENUNGGU TTDE SKPD',
            10 => 'PERMOHONAN MENUNGGU PEMBAYARAN INVOICE',
            11 => 'PERMOHONAN SELESAI (CETAK E-PENENG)'
        );

        $totalPelayanans = MasterPelayanan::join('tbl_d_pelayanan_reklame d_pel_rek', 'tbl_master_pelayanan.id', '=', 'd_pel_rek.idmpelayanan')
            ->whereRaw("tbl_master_pelayanan.tgl_entri > TO_DATE ('2022/11/01', 'yyyy/mm/dd')")
            ->count();
        $totalFiltered = $totalPelayanans;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        if ($order == 'no') {
            $order = 'tgl_entri';
            $dir = 'asc';
        }
        //need check VW_BILL is 0
        if (empty($request->input('search.value'))) {
            $pelayanan = MasterPelayanan::join('tbl_d_pelayanan_reklame d_pel_rek', 'tbl_master_pelayanan.id', '=', 'd_pel_rek.idmpelayanan')
                ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0') surat"), function ($join) {
                    $join->on('tbl_master_pelayanan.no_ketetapan_baru', '=', 'surat.nomor_surat');
                })
                ->leftJoin(DB::RAW("(SELECT * FROM VW_BILL_REKLAME WHERE NO_SKPD != '0') bill_reklame"), function ($join) {
                    $join->on('tbl_master_pelayanan.no_ketetapan_baru', '=', 'bill_reklame.no_skpd');
                })
                ->leftJoin('tbl_ref_kantor', 'd_pel_rek.unit_kewenangan', '=', 'tbl_ref_kantor.unit_kewenangan_reklame')
                ->leftJoin('TBL_REF_STS_PELAYANAN sts', 'tbl_master_pelayanan.status', '=', 'sts.id')

                // ->leftJoin('VW_BILL_REKLAME', 'tbl_master_pelayanan.no_ketetapan_baru', '=', 'vw_bill_reklame.no_skpd')
                ->select('tbl_master_pelayanan.*',  DB::RAW("d_pel_rek.alamatpasang || ' ' || d_pel_rek.nokavpasang as LOKASI "), 'surat.nomor_surat', 'surat.status_surat_id','surat.nama_file', 'bill_reklame.status_bayar', 'tbl_ref_kantor.unitkerja', 'sts.keterangan as keterangan_status')
                ->whereRaw("tbl_master_pelayanan.tgl_entri > TO_DATE ('2022/11/01', 'yyyy/mm/dd')")
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->orderBy('tbl_master_pelayanan.status', 'asc');
                if (!empty($request->input('columns.5.search.value'))) {
                    $pelayanan = $pelayanan->where('tbl_ref_kantor.unit_kewenangan_reklame', $request->input('columns.5.search.value'));
                }
            $pelayanans = $pelayanan->get();
        } else {
            $search = strtolower($request->input('search.value'));
            $pelayanan = MasterPelayanan::join('tbl_d_pelayanan_reklame d_pel_rek', 'tbl_master_pelayanan.id', '=', 'd_pel_rek.idmpelayanan')
                ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0') surat"), function ($join) {
                    $join->on('tbl_master_pelayanan.no_ketetapan_baru', '=', 'surat.nomor_surat');
                })
                ->leftJoin(DB::RAW("(SELECT * FROM VW_BILL_REKLAME WHERE NO_SKPD != '0') bill_reklame"), function ($join) {
                    $join->on('tbl_master_pelayanan.no_ketetapan_baru', '=', 'bill_reklame.no_skpd');
                })
                ->leftJoin('tbl_ref_kantor', 'd_pel_rek.unit_kewenangan', '=', 'tbl_ref_kantor.unit_kewenangan_reklame')
                ->leftJoin('TBL_REF_STS_PELAYANAN sts', 'tbl_master_pelayanan.status', '=', 'sts.id')
                ->select('tbl_master_pelayanan.*',  DB::RAW("d_pel_rek.alamatpasang || ' ' || d_pel_rek.nokavpasang as LOKASI "),  'surat.nomor_surat', 'surat.status_surat_id','surat.nama_file', 'bill_reklame.status_bayar', 'tbl_ref_kantor.unitkerja', 'sts.keterangan as keterangan_status')
                ->whereRaw("tbl_master_pelayanan.tgl_entri > TO_DATE ('2022/11/01', 'yyyy/mm/dd')")
                ->where(function ($query) use ($search) {
                    $query->whereRaw('lower(tbl_master_pelayanan.nop) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tbl_master_pelayanan.no_ketetapan_lama) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tbl_master_pelayanan.no_ketetapan_baru) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tbl_ref_kantor.unitkerja) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tbl_master_pelayanan.status) LIKE (?)', "%{$search}%");
                });

            if (!empty($request->input('columns.5.search.value'))) {
                $pelayanan = $pelayanan->where('tbl_ref_kantor.unit_kewenangan_reklame', $request->input('columns.5.search.value'));
            }

            $pelayanans = $pelayanan
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->orderBy('tbl_master_pelayanan.status', 'asc')
                ->get();

            $totalFiltered = $pelayanan->count();
        }
        // $json_data = array();
        if (!empty($pelayanans)) {
            foreach ($pelayanans as $object) {

                $status = $object->status;
                if ($object->status_bayar == 'SUDAH DIBAYAR') {
                    $status = 11;
                } else if (!empty($object->nomor_surat)) {
                    if ($object->status_surat_id == '5') {
                        $status = 10;
                    } else if($object->status_surat_id == '3') {
                        $status = 9;
                    }else{
                        $status = 8;
                    }
                }

                $object->status_pelayanan = $status;
                $object->status_keterangan = $status >= 8 ? $status_keterangan[$status] : $object->keterangan_status;
            }
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval(count($pelayanans)),
            "recordsFiltered" => intval(count($pelayanans)),
            "data" => $pelayanans,
        );
        echo json_encode($json_data);
    }

    public function dataMonitoringReklamePerUppd(Request $request)
    {
        $list_keterangan = DB::select(DB::RAW("
        SELECT
            LISTAGG (
                '''' || KETERANGAN || ''' AS ' || REGEXP_REPLACE( KETERANGAN, '[^0-9A-Za-z]', '' ),
                ','
            ) WITHIN GROUP ( ORDER BY KETERANGAN ) AS ket
        FROM
            (
                SELECT
                CASE
                        REKAP_REKLAME.STATUS_PELAYANAN
                        WHEN '11' THEN
                        'PERMOHONAN SELESAI (CETAK E-PENENG)'
                        WHEN '10' THEN
                        'PERMOHONAN MENUNGGU PEMBAYARAN INVOICE'
                        WHEN '9' THEN
                        'PERMOHONAN MENUNGGU TTDE SKPD'
                        WHEN '8' THEN
                        'PERMOHONAN MENUNGGU APPROVAL KA. TU' ELSE STS.KETERANGAN
                    END KETERANGAN
                FROM
                    (
                        SELECT DISTINCT
                            M.STATUS,
                            CASE
                            WHEN BILL.STATUS_BAYAR = 'SUDAH DIBAYAR' THEN
                                '11' ELSE (
                                CASE

                                        WHEN SURAT.NOMOR_SURAT IS NOT NULL THEN
                                        (
                                        CASE

                                                WHEN SURAT.STATUS_SURAT_ID = 5 THEN
                                                '10'
                                                WHEN SURAT.STATUS_SURAT_ID = 3 THEN
                                                '9' ELSE '8'
                                            END
                                            ) ELSE M.STATUS
                                        END
                                        )
                            END STATUS_PELAYANAN
                        FROM
                            TBL_MASTER_PELAYANAN M
                            LEFT JOIN (
                                SELECT
                                    NOMOR_SURAT,
                                    STATUS_SURAT_ID,
                                    TGL_TTDE,
                                    TGL_APPROVE,
                                    TGL_REJECT
                                FROM
                                    K_M_DATA_SURAT
                                WHERE
                                    NOMOR_SURAT != '0'
                                    AND SUMBER = 'SIMR'
                            ) SURAT ON M.NO_KETETAPAN_BARU = SURAT.NOMOR_SURAT
                            LEFT JOIN ( SELECT NO_SKPD, STATUS_BAYAR FROM VW_BILL_REKLAME WHERE NO_SKPD != '0' ) BILL ON M.NO_KETETAPAN_BARU = BILL.NO_SKPD
                        WHERE
                            M.ID_PELAYANAN IN ( 25, 26 )
                            AND M.TGL_ENTRI > TO_DATE( '2022/11/01', 'yyyy/mm/dd' )
                    ) REKAP_REKLAME
                    LEFT JOIN TBL_REF_STS_PELAYANAN STS ON REKAP_REKLAME.STATUS_PELAYANAN = STS.ID
                ORDER BY
                    to_number( REKAP_REKLAME.STATUS_PELAYANAN ) ASC
            )
        "));
        $search = '';

        if (!empty($request->input('search.value'))) {
            $search = "AND KANTOR.UNITKERJA LIKE '%".strtolower($request->input('search.value'))."'";
        }

        $list_uppd = DB::select(DB::RAW("
                        SELECT
                            *
                        FROM
                            (
                                SELECT
                                    KANTOR.UNIT_KEWENANGAN_REKLAME,
                                    KANTOR.UNITKERJA,
                                    CASE
                                        REKAP_REKLAME.STATUS_PELAYANAN
                                        WHEN '11' THEN 'PERMOHONAN SELESAI (CETAK E-PENENG)'
                                        WHEN '10' THEN 'PERMOHONAN MENUNGGU PEMBAYARAN INVOICE'
                                        WHEN '9' THEN 'PERMOHONAN MENUNGGU TTDE SKPD'
                                        WHEN '8' THEN 'PERMOHONAN MENUNGGU APPROVAL KA. TU'
                                        ELSE NVL(STS.KETERANGAN, 'PERMOHONAN BELUM DIKIRIM WAJIB PAJAK')
                                    END KETERANGAN,
                                    NVL(COUNT(REKAP_REKLAME.ID), 0) JUMLAH_PERMOHONAN
                                FROM
                                    (
                                            SELECT
                                                    M.ID,
                                                    M.STATUS,
                                                    D.UNIT_KEWENANGAN,
                                                    CASE
                                                            WHEN BILL.STATUS_BAYAR = 'SUDAH DIBAYAR' THEN '11'
                                                            ELSE (
                                                                    CASE
                                                                            WHEN SURAT.NOMOR_SURAT IS NOT NULL THEN (
                                                                                    CASE
                                                                                            WHEN SURAT.STATUS_SURAT_ID = 5 THEN '10'
                                                                                            WHEN SURAT.STATUS_SURAT_ID = 3 THEN '9'
                                                                                            ELSE '8'
                                                                                    END
                                                                            )
                                                                            ELSE M.STATUS
                                                                    END
                                                            )
                                                    END STATUS_PELAYANAN
                                            FROM
                                                    TBL_MASTER_PELAYANAN M
                                                    JOIN TBL_D_PELAYANAN_REKLAME D ON M.ID = D.IDMPELAYANAN
                                                    LEFT JOIN (
                                                            SELECT
                                                                    NOMOR_SURAT,
                                                                    STATUS_SURAT_ID,
                                                                    TGL_TTDE,
                                                                    TGL_APPROVE,
                                                                    TGL_REJECT
                                                            FROM
                                                                    K_M_DATA_SURAT
                                                            WHERE
                                                                    NOMOR_SURAT != '0'
                                                                    AND SUMBER = 'SIMR'
                                                    ) SURAT ON M.NO_KETETAPAN_BARU = SURAT.NOMOR_SURAT
                                                    LEFT JOIN (
                                                            SELECT
                                                                    NO_SKPD,
                                                                    STATUS_BAYAR
                                                            FROM
                                                                    VW_BILL_REKLAME
                                                            WHERE
                                                                    NO_SKPD != '0'
                                                    ) BILL ON M.NO_KETETAPAN_BARU = BILL.NO_SKPD
                                            WHERE
                                                    M.ID_PELAYANAN IN (25, 26)
                                                    AND M.TGL_ENTRI > TO_DATE('2022/11/01', 'yyyy/mm/dd')
                                    ) REKAP_REKLAME
                                    LEFT JOIN TBL_REF_STS_PELAYANAN STS ON REKAP_REKLAME.STATUS_PELAYANAN = STS.ID
                                    FULL JOIN TBL_REF_KANTOR KANTOR ON KANTOR.UNIT_KEWENANGAN_REKLAME = REKAP_REKLAME.UNIT_KEWENANGAN
                                    WHERE
                                        KANTOR.UNITKERJA LIKE 'UPPPD%'
                                    GROUP BY
                                                KANTOR.UNIT_KEWENANGAN_REKLAME,
                                                KANTOR.UNITKERJA,
                                                REKAP_REKLAME.STATUS_PELAYANAN,
                                                KETERANGAN
                                        ORDER BY
                                                to_number(REKAP_REKLAME.STATUS_PELAYANAN) ASC
                            )
                            PIVOT (SUM(JUMLAH_PERMOHONAN) AS sum FOR (KETERANGAN) IN (
                                ".$list_keterangan[0]->ket."
                            ))
                    "));
        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval(count($list_uppd)),
            "recordsFiltered" => intval(count($list_uppd)),
            "data" => $list_uppd,
        );
        echo json_encode($json_data);
    }

    public function dataMonitoringReklameStatus(Request $request)
    {
        $list_keterangan = DB::select(DB::RAW("
            SELECT
            CASE
                REKAP_REKLAME.STATUS_PELAYANAN
                    WHEN '11' THEN
                    'PERMOHONAN SELESAI (CETAK E-PENENG)'
                    WHEN '10' THEN
                    'PERMOHONAN MENUNGGU PEMBAYARAN INVOICE'
                    WHEN '9' THEN
                    'PERMOHONAN MENUNGGU TTDE SKPD'
                    WHEN '8' THEN
                    'PERMOHONAN MENUNGGU APPROVAL KA. TU' ELSE STS.KETERANGAN
                END KETERANGAN,
            CASE
                REKAP_REKLAME.STATUS_PELAYANAN
                    WHEN '11' THEN
                    'permohonanselesaicetakepeneng_sum'
                    WHEN '10' THEN
                    'permohonanmenunggupembayaraninvoice_sum'
                    WHEN '9' THEN
                    'permohonanmenungguttdeskpd_sum'
                    WHEN '8' THEN
                    'permohonanmenungguapprovalkatu_sum' ELSE REGEXP_REPLACE(lower(STS.KETERANGAN), '[^0-9A-Za-z]', '' ) || '_sum'
                END KETERANGAN_COLUMN
            FROM
                (
                    SELECT DISTINCT
                        M.STATUS,
                        CASE
                        WHEN BILL.STATUS_BAYAR = 'SUDAH DIBAYAR' THEN
                            '11' ELSE (
                            CASE

                                    WHEN SURAT.NOMOR_SURAT IS NOT NULL THEN
                                    (
                                    CASE

                                            WHEN SURAT.STATUS_SURAT_ID = 5 THEN
                                            '10'
                                            WHEN SURAT.STATUS_SURAT_ID = 3 THEN
                                            '9' ELSE '8'
                                        END
                                        ) ELSE M.STATUS
                                    END
                                    )
                        END STATUS_PELAYANAN
                    FROM
                        TBL_MASTER_PELAYANAN M
                        LEFT JOIN (
                            SELECT
                                NOMOR_SURAT,
                                STATUS_SURAT_ID,
                                TGL_TTDE,
                                TGL_APPROVE,
                                TGL_REJECT
                            FROM
                                K_M_DATA_SURAT
                            WHERE
                                NOMOR_SURAT != '0'
                                AND SUMBER = 'SIMR'
                        ) SURAT ON M.NO_KETETAPAN_BARU = SURAT.NOMOR_SURAT
                        LEFT JOIN ( SELECT NO_SKPD, STATUS_BAYAR FROM VW_BILL_REKLAME WHERE NO_SKPD != '0' ) BILL ON M.NO_KETETAPAN_BARU = BILL.NO_SKPD
                    WHERE
                        M.ID_PELAYANAN IN ( 25, 26 )
                        AND M.TGL_ENTRI > TO_DATE( '2022/11/01', 'yyyy/mm/dd' )
                ) REKAP_REKLAME
                LEFT JOIN TBL_REF_STS_PELAYANAN STS ON REKAP_REKLAME.STATUS_PELAYANAN = STS.ID
            ORDER BY
                to_number( REKAP_REKLAME.STATUS_PELAYANAN ) ASC
        "));
        $column_def = array(
            (object)array(
                'title'=>'UPPD',
                'targets'=>0,
                'width'=>'20%'
            )
        );
        $cols = array(
            (object)array(
                'data'=>'unitkerja'
            )
        );

        foreach ($list_keterangan as $key => $value) {
            array_push($column_def, (object)array(
                'title' => $value->keterangan,
                'targets' => $key+1,
                'width' => 80 / count($list_keterangan).'%'
            ) );

            array_push($cols, (object)array(
                'data' => $value->keterangan_column
            ) );
        }
        return json_encode(array(
            'column_defs' => $column_def,
            'columns' => $cols
        ));
    }

    public function dataMonitoringReklameStats(Request $request)
    {
        $stats_status = DB::select(DB::RAW("
                        SELECT
                            CASE
                                REKAP_REKLAME.STATUS_PELAYANAN
                                WHEN '11' THEN 'PERMOHONAN SELESAI (CETAK E-PENENG)'
                                WHEN '10' THEN 'PERMOHONAN MENUNGGU PEMBAYARAN INVOICE'
                                WHEN '9' THEN 'PERMOHONAN MENUNGGU TTDE SKPD'
                                WHEN '8' THEN 'PERMOHONAN MENUNGGU APPROVAL KA. TU'
                                ELSE STS.KETERANGAN
                            END KETERANGAN,
                            COUNT(REKAP_REKLAME.ID) JUMLAH_PERMOHONAN
                        FROM
                            (
                                SELECT
                                    M.ID,
                                    M.STATUS,
                                    CASE
                                        WHEN BILL.STATUS_BAYAR = 'SUDAH DIBAYAR' THEN '11'
                                        ELSE (
                                            CASE
                                                WHEN SURAT.NOMOR_SURAT IS NOT NULL THEN (
                                                    CASE
                                                        WHEN SURAT.STATUS_SURAT_ID = 5 THEN '10'
                                                        WHEN SURAT.STATUS_SURAT_ID = 3 THEN '9'
                                                        ELSE '8'
                                                    END
                                                )
                                                ELSE M.STATUS
                                            END
                                        )
                                    END STATUS_PELAYANAN
                                FROM
                                    TBL_MASTER_PELAYANAN M
                                    LEFT JOIN (
                                        SELECT
                                            NOMOR_SURAT,
                                            STATUS_SURAT_ID,
                                            TGL_TTDE,
                                            TGL_APPROVE,
                                            TGL_REJECT
                                        FROM
                                            K_M_DATA_SURAT
                                        WHERE
                                            NOMOR_SURAT != '0'
                                            AND SUMBER = 'SIMR'
                                    ) SURAT ON M.NO_KETETAPAN_BARU = SURAT.NOMOR_SURAT
                                    LEFT JOIN (
                                        SELECT
                                            NO_SKPD,
                                            STATUS_BAYAR
                                        FROM
                                            VW_BILL_REKLAME
                                        WHERE
                                            NO_SKPD != '0'
                                    ) BILL ON M.NO_KETETAPAN_BARU = BILL.NO_SKPD
                                WHERE
                                    M.ID_PELAYANAN IN (25, 26)
                                    AND M.TGL_ENTRI > TO_DATE('2022/11/01', 'yyyy/mm/dd')
                            ) REKAP_REKLAME
                            LEFT JOIN TBL_REF_STS_PELAYANAN STS ON REKAP_REKLAME.STATUS_PELAYANAN = STS.ID
                        GROUP BY
                            REKAP_REKLAME.STATUS_PELAYANAN,
                            KETERANGAN
                        ORDER BY
                            to_number(REKAP_REKLAME.STATUS_PELAYANAN) ASC
                    "));
        $stats_total = DB::select(DB::RAW("
            SELECT
                M.ID_PELAYANAN,
                CASE M.ID_PELAYANAN
                    WHEN 25 THEN 'Pendaftaran Baru'
                    ELSE 'Perpanjangan'
                END KETERANGAN,
                COUNT(M.ID) JML_PERMOHONAN
            FROM
                TBL_MASTER_PELAYANAN M WHERE M.ID_PELAYANAN IN (25, 26) AND M.TGL_ENTRI > TO_DATE('2022/11/01', 'yyyy/mm/dd') GROUP BY M.ID_PELAYANAN, KETERANGAN
        "));

        return json_encode((object)array(
             'stats_total' => $stats_total,
             'stats_status' => $stats_status
        ));
    }

    public function checkDocumentFromHCP(Request $request) {
        $surat = MSurat::where('nama_file', $request->filename)->first();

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

    public function print_srt_permohonan($id_jenis_pelayanan, $m_permohonan_id){
        $pelayanan = MPermohonanPelayanan::where('m_permohonan_id',$m_permohonan_id)->first();
        $no_pelayanan = $pelayanan->no_pelayanan;
        $tgl = $pelayanan->tgl_permohonan;
        $formatted_tgl = date('d-m-Y', strtotime($tgl));
        setlocale(LC_TIME, 'id_ID.utf8');
        // $tgl_permohonan = strftime("%e %b %Y", $timestamp);
        $tgl = $formatted_tgl;
        $tgl_arr = explode("-", $tgl);
        $tanggal = $tgl_arr[0];  // tgl
        $bulans = $tgl_arr[1];    // bulan
        $tahun = $tgl_arr[2];    //tahun
        $bulan = bulanShort($bulans);
        $bulan = ucfirst($bulan);
        $tgl_permohonan = $tanggal." ".$bulan." ".$tahun;

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);

        $user_ = User::where('userid', $pelayanan->m_user_id)->first();
        if(!empty($user_)){
            //untuk user biasa
            $user_wp = User::where('userid', $pelayanan->m_user_id)->first();
            $nik_npwp_kehakiman = $pelayanan->nik_npwp_m_user;
            $nama_wp = $pelayanan->nama_pemohon;
            $alamat_wp = $pelayanan->alamat_pemohon;
            $kota = $pelayanan->dati2_pemohon;
            $kecamatan = $pelayanan->kec_pemohon;
            $kelurahan = $pelayanan->kel_pemohon;
            $no_hp= $user_wp->nohp;
            $nop_pbb = $pelayanan->nopd_pemohon;
            $alamat_op = $pelayanan->alamat_objek;
            $tahun_pajak = $pelayanan->tahun_pajak;
            $kantor_kewenangan =DB::table('TBL_REF_KANTOR')
            ->where('id', $pelayanan->unit_kewenangan)->first();
            $kantor = str_replace('Kota Administrasi ', '', $kantor_kewenangan->unitkerja);
            $link = 'wp/pbb/index';

        } else{
            //untuk PPAT
            $user_wp =DB::table('tbl_m_user_ppat')
            ->where('userid', $pelayanan->user_id_ppat)->first();
            $nik_npwp_kehakiman = $pelayanan->nik_user_ppat;
            $nama_wp = $pelayanan->nama_pemohon;
            $alamat_wp = $pelayanan->alamat_pemohon;
            $kota = $pelayanan->dati2_pemohon;
            $kecamatan = $pelayanan->kec_pemohon;
            $kelurahan = $pelayanan->kel_pemohon;
            $no_hp= $user_wp->nohp;
            $nop_pbb = $pelayanan->nopd_pemohon;
            $alamat_op = $pelayanan->alamat_objek;
            $tahun_pajak = $pelayanan->tahun_pajak;
            $kantor_kewenangan =DB::table('TBL_REF_KANTOR')
            ->where('id', $pelayanan->unit_kewenangan)->first();
            $kantor = str_replace('Kota Administrasi ', '', $kantor_kewenangan->unitkerja);
            $link = 'ppat/pbb/index';
        }
        $filename ='srt'.$pelayanan->m_permohonan_id.date('dmyhis').'.pdf';
        $jenis_pajak_id = $pelayanan->id_jenis_pajak;
        $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
        $path = $nik_npwp_kehakiman.'depepe'.'/'.date('dmyhis');
        $path_srt = $path.'/14';
        $path_pyt = $path.'/14';
        $contents = true;
        $filename_pernyataan = 'srt_pyt'.$pelayanan->m_permohonan_id.date('dmyhis').'.pdf';

        if($pelayanan->id_jenis_pelayanan == '14007'){
            MPermohonanPelayanan::where('m_permohonan_id', $pelayanan->m_permohonan_id)->update(['nama_file_srt' => $filename,'path_file_srt' => $path_pyt]);
            $perguba = DB::select("SELECT A.NAMA_PERGUB, A.NM_PELAYANAN_DETAIL FROM REF_JENIS_PELAYANAN_DETAIL_NEW A, TBL_M_PERMOHONAN_PELAYANAN B
								WHERE  A.ID_JNS_PELAYANAN = B.ID_JENIS_PELAYANAN  AND A.URUT_DETAIL_PELAYANAN = B.URUT_SUB_DETAIL AND B.M_PERMOHONAN_ID ='$pelayanan->m_permohonan_id' ")[0];
            $pergub = ucwords(strtolower($perguba->nama_pergub));
            $alasan = ucwords(strtolower($perguba->nm_pelayanan_detail));
            $presentase = $pelayanan->presentase_pengajuan;
            MPermohonanPelayanan::where('m_permohonan_id', $pelayanan->m_permohonan_id)->update(['nama_file_pernyataan' => $filename_pernyataan,'path_file_pernyataan' => $path_srt]);
            $pdf_keberatan = PDF::loadView('pdf/permohonan_pengurangan_tidak_keberatan', compact('nama_wp', 'alamat_wp','kota', 'kecamatan','kelurahan', 'no_hp', 'nop_pbb', 'alamat_op', 'tahun_pajak', 'kantor', 'no_pelayanan', 'tgl_permohonan','pelayanan','filename_pernyataan','pergub','alasan','presentase','pelayanan'));
            $dokumen1 = $pdf_keberatan->Output();
            $hcp->uploadHCPFileGlobal($dokumen1, $filename_pernyataan, $path, $jenis_pajak_id, $contents);
            // return $pdf_keberatan->stream('pdf/surat_permohonan_tidak_keberatan.pdf');

            $pdf = PDF::loadView('pdf/permohonan_pengurangan_pbb', compact('nama_wp', 'alamat_wp','kota', 'kecamatan','kelurahan', 'no_hp', 'nop_pbb', 'alamat_op', 'tahun_pajak', 'kantor', 'no_pelayanan', 'tgl_permohonan','pelayanan','filename','pergub','alasan','presentase'));
            $dokumen = $pdf->Output();
            // $dokumen = $pdf('imagedokumenpendukung'.$pelayanan->m_permohonan_id);
            $hcp->uploadHCPFileGlobal($dokumen, $filename, $path, $jenis_pajak_id, $contents);
            $filename = $filename; //awg
            session()->flash('success', "Permohonan telah berhasil dibuat. Petugas akan melanjutkan proses permohonan anda, tunggu pemberitahuan selanjutnya!");
            return redirect($link);
            // return $pdf->stream('pdf/surat_permohonan_pengurangan.pdf');
        }
        elseif($pelayanan->id_jenis_pelayanan == '14015'){
            MPermohonanPelayanan::where('m_permohonan_id', $pelayanan->m_permohonan_id)->update(['nama_file_srt' => $filename,'path_file_srt' => $path_srt]);
            $pdf = PDF::loadView('pdf/permohonan_pembebasan_pbb', compact('nama_wp', 'alamat_wp','kota', 'kecamatan','kelurahan', 'no_hp', 'nop_pbb', 'alamat_op', 'tahun_pajak', 'kantor', 'no_pelayanan', 'tgl_permohonan','pelayanan','filename'));
            $dokumen = $pdf->Output();
            $hcp->uploadHCPFileGlobal($dokumen, $filename, $path, $jenis_pajak_id, $contents);
            $filename = $filename; //awg
            session()->flash('success', "Permohonan telah berhasil dibuat. Petugas akan melanjutkan proses permohonan anda, tunggu pemberitahuan selanjutnya!");
            return redirect($link);
        }
        else {
            session()->flash('success', "Permohonan telah berhasil dibuat. Petugas akan melanjutkan proses permohonan anda, tunggu pemberitahuan selanjutnya!");
            return redirect($link);
        }

            // return view('pdf.permohonan_pengurangan_pbb', compact('nama_wp', 'alamat_wp','kota', 'kecamatan','kelurahan', 'no_hp', 'nop_pbb', 'alamat_op', 'tahun_pajak', 'kantor', 'no_pelayanan', 'tgl_permohonan'));
    }

    public function get_pna_docs($filename)
    {
        $pajakonlinefiles = config('bprd.pajakonlinefiles');

        $local_storage = file_exists(url('/images/WP/data-pna/'.$filename));
        if (file_exists(url('/images/WP/data-pna/'.$filename))) {
            $file_located = url('/images/WP/data-pna/'.$filename);
        }else{
            $file_check = DB::table('K_M_DATA_SURAT')->where('nama_file', $filename)->first();
            $file_located = 'HCP';
            if (!empty($file_check)) {
                $file_located = $file_check->file_path;
            }

        }
        // return json_encode($pajakonlinefiles);
        // return $status_file;

        // if ($jeniswp == 'WP') {
        //     $path = $pajakonlinefiles . '/pelayanan_general/' . $folder . '/' . $nopel . '/' . $filename;
        // } else if ($jeniswp == 'PPAT') {
        //     $path = $pajakonlinefiles . '/pelayanan_general/' . $folder . '/' . $nopel . '/' . $filename;
        // }
        if (!file_exists($file_located)) {
            $file_located = base_path('public/images/no-image.jpg');
        }

        $file = File::get($file_located);
        $type = File::mimeType($file_located);

        $response = \Response::make($file, 200);
        $response->header("Content-Type", $type);

        return $response;
    }

    public function stampText(Request $request)
    {
        try {
            $return = [
                'success' => false,
                'message' => 'Surat Gagal ditandatangani'
            ];

            $file = public_path().'/test_surat_stamp_manual.pdf';

            $pdf = $this->stampReklamePDF($file, $file, 'pertama');

            $status = $this->esign_api_baru('Hantek1234.!',$file,'esign_test','ta_development','KETETAPAN', 1, $pdf, false);
            return json_encode($status);
            $pdf = new FPDI();

            $petugas = Petugas::where('username', 'ta_development')->first();
            // Form

            $pagecount = $pdf->setSourceFile($file); // Specify which file to import

            // return json_encode($pagecount);
            $posisi_ttd = 1;
            // Support for old values where $posisi_ttd = pertama or terakhir
            // if ($posisi_ttd == "pertama") {
            //     $posisi_ttd = 1;
            // } else if ($posisi_ttd == "terakhir") {
            //     $posisi_ttd = $pagecount;
            // }
            // dd($pagecount);
            for ($i=1; $i<=$pagecount; $i++) {
                $template = $pdf->importPage($i);
                $size = $pdf->getTemplateSize($template);
                // return json_encode($size);
                $pdf->AddPage($size['orientation'], array($size['width'], $size['height']));
                $pdf->useTemplate($template);
                $pdf->SetFont("Arial", "B", 6.5);
                $pdf->SetTextColor(0,0,0);

                $top = ($size['orientation'] == "P") ? ($size['height'] - ($size['height'] / 8)) : ($size['height'] - ($size['height'] / 5));
                $left = ($size['orientation'] == "P") ? ($size['width'] / 3) : ($size['width'] / 3);

                // $left = 20;
                // $top = 600;
                $text = "Dokumen ini telah ditanda tangani secara elektronik oleh:\n" . strtoupper($petugas->petugas_role->keterangan) . "\n\n" . $petugas->nama . "\n" . "NIP. " . $petugas->nik;
                // $pdf->Text($left,$top,$text);
                $pdf->SetXY($left, $top);
                $pdf->MultiCell(100, 3, $text, 1, 'J');
            }



            return $pdf->Output('downloaded.pdf', 'I');


        } catch (\Exception $e) {
            $return['success'] = false;
            $return['message'] = (strpos($e->getMessage(), 'compression technique') !== false) ? 'Kompresi dokumen yang digunakan tidak didukung' : $e->getMessage();
        }
        return $return;
    }

    public function stampReklamePDF($oriPath, $resultPath, $posisi_ttd, $need_stamp = TRUE)
    {
        $stampPath_portrait =  public_path() . "/Stamp_TTE_Template_Reklame_Portrait_V2.pdf";
        $stampPath_landscape =  public_path() . "/Stamp_TTE_Template_Landscape.pdf";

        $pdf = new FPDI();

        // Form
        $pagecount = $pdf->setSourceFile($oriPath); // Specify which file to import

        // Support for old values where $posisi_ttd = pertama or terakhir
        if ($posisi_ttd == "pertama") {
            $posisi_ttd = 1;
        } else if ($posisi_ttd == "terakhir") {
            $posisi_ttd = $pagecount;
        }

        $detect = $this->detect_orientation_pdf($oriPath, $posisi_ttd);
        $stampPath = ($detect['orientation'] == "P") ? $stampPath_portrait : $stampPath_landscape;
        $height    = $detect['height'];
        $width    = $detect['width'];

        for ($i = 0; $i < $pagecount; $i++) {

            $pdf->addPage();
            $tplidx = $pdf->importPage($i + 1); // Import first page
            $pdf->useTemplate($tplidx, null, null, null, null, true); // Position at 0,0 and use original page size

            if ($posisi_ttd - 1 == $i) {
                $pdf->setSourceFile($stampPath); // Specify which file to import
                $tplidx2 = $pdf->importPage(1); // Import first page
                $pdf->useTemplate($tplidx2, 0, 0, $width, $height);
                $pdf->setSourceFile($oriPath);
            }
        }

        $pdf->Output($resultPath, 'F');
        return $pdf;
    }

    public function detect_orientation_pdf($file_pdf, $halaman_tte)
    {
        $data = array();
        $page = new FPDI();
        $page->setSourceFile($file_pdf);
        $tplidx = $page->importPage($halaman_tte);
        $size = $page->getTemplateSize($tplidx);
        $data['orientation'] = ($size['height'] > $size['width']) ? 'P' : 'L';
        $data['height']    = (int)$size['height'];
        $data['width']    = (int)$size['width'];

        $page->cleanUp();

        return $data;
    }

    public function esign_api_baru($passphrase, $file, $nama_file, $nip_ttde, $kategori_surat, $halaman_tte, $pdf, $is_hcp)
    {

        // Ge;t petugas jabatan
        $petugas = Petugas::where('username', 'ta_development')->first();

        // Support for old values where $posisi_ttd = pertama or terakhir
        $pagecount = $pdf->setSourceFile($file); // Specify which file to import
        if ($halaman_tte == "pertama") {
            $halaman_tte = 1;
        } else if ($halaman_tte == "terakhir") {
            $halaman_tte = $pagecount;
        }

        $detect = $this->detect_orientation_pdf($file, $halaman_tte);
        $stampPath = $detect['orientation'];
        $xAxis = ($stampPath == "P") ? -250 : -50;
        $width = 630;
        $height = 110;
        $yAxis = ($stampPath == "P") ? 60 : 50;


        $curl_fields = array(
            "file" => new \CurlFile($file, "application/pdf"),
            "nik" => $petugas->noktp,
            "passphrase" => $passphrase,
            "tampilan" => "visible",
            "image" => "false",
            "linkQR" => $is_hcp ? url('dokumen/download/'.$nama_file) : "https://bprd.jakarta.go.id/api/pdf/suratkeluar/$nip_ttde/$kategori_surat/$nama_file",
            "xAxis" => $xAxis,
            "width" => $width,
            "height" => $height,
            "yAxis" => $yAxis,
            "reason" => "Dokumen ditandatangani secara elektronik",
            "text" => "\nDokumen ini telah ditanda tangani secara elektronik oleh:\n" . strtoupper($petugas->petugas_role->keterangan) . "\n\n" . $petugas->nama . "\n" . "NIP. " . $petugas->nik,
        );
        Log::info('TTE for ');
        Log::info($curl_fields);

        if (is_numeric($halaman_tte)) {
            $curl_fields["page"] = $halaman_tte;
        } else {
            $curl_fields["halaman"] = $halaman_tte;
        }

        $curl = curl_init();

        // $signApiURL = config('services.tte_bsre.url') ."/api/sign/pdf?nik=$user->noktp&passphrase=$passphrase&tampilan=$signConfig->tampilan&halaman=$signConfig->halaman&image=$signConfig->image&linkQR=$signConfig->linkQR&xAxis=$signConfig->xAxis&width=$signConfig->width&height=$signConfig->height&yAxis=$signConfig->yAxis&reason=$signConfig->reason&text=$signConfig->text";
        $signApiURL = config('services.tte_bsre.url') . "/api/sign/pdf";

        curl_setopt_array($curl, array(
            CURLOPT_USERPWD => config('services.tte_bsre.username') . ":" . config('services.tte_bsre.password'),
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
            Log::info("e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' => $err));
        } else {
            $status = json_decode($response);
            if (isset($status->error)) {
                if (property_exists($status, "message")) {
                    Log::info("e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' => $status->error . $status->message));
                    $status = $status->error . $status->message;
                } else {
                    Log::info("e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' => $status->error));
                    $status = $status->error;
                }
            } else if ($http_status_code != '200') {
                $status = $http_status_code;
                Log::info("e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' => $http_status_code));
            } else {
                //Add Text Stamp For TTE
                // dd($sspdbphtbid);
                header('Cache-Control: public');
                header('Content-type: application/pdf');
                header('Content-Disposition: attachment; filename="new.pdf"');
                file_put_contents($file, $response);
                header_remove('Cache-Control');
                header_remove('Content-type');
                header_remove('Content-Disposition');
                $status = 'berhasil';
            }
        }

        return $status;
    }

    public function checkDataEncrypt(Request $request)
    {
        $registeredid = User::where('nik_npwp_nokehakiman', $request->id)->first();
        if ($request->type == 'nik') {
            if ($registeredid) {
                $data['message'] = 'Nomor Induk Kependudukan (NIK) sudah terdaftar. Masukkan Nomor Induk Kependudukan (NIK) lainnya!';
            } else {
                $data = $this->checkNIK($request->id);
            }
        } else {
            if ($registeredid) {
                $data['message'] = 'Nomor Pokok Wajib Pajak (NPWP) sudah terdaftar. Masukkan Nomor Pokok Wajib Pajak (NPWP) lainnya!';
            } else {
                $data = $this->checkNPWP($request->id);
                if ($data['valid']) {
                    $jeniswp = $data['jeniswp'] == 'BADAN' ? 2 : 1;
                    if (isset($data['jeniswp']) && $request->jeniswp != $jeniswp) {
                        $data['valid'] = false;
                        $data['message'] = 'NPWP yang anda masukkan tidak sesuai dengan jenis wajib pajak yang anda pilih.';
                    }
                }
            }
        }
        $encryptedData = Crypt::encryptString(json_encode($data));
        return response()->json(['encrypted_data' => $encryptedData]);
        // return 'Hallo';
    }

    private function _emailReaded($no_pelayanan) {
        $timestamp = date('Y-m-d H:i:s');
        $update = LogEmail::where('no_pelayanan', $no_pelayanan)
        ->whereRaw('status_baca is null')->update([
            'status_baca' => 1,
            'tgl_baca' => $timestamp
        ]);
    }

    public function trackEmailOpened($no_pelayanan) {
        $this->_emailReaded($no_pelayanan);
        return response()->make('', 204);
    }

    public function testing_function(Request $request)
    {
        Mail::to('ta_development@gmail.com')->send(new SKPBBSend('0735202400041840', '14013', 'dom_surat_keterangan_pbb_0735-202400041840-317103100300708760-2024.pdf', "\/pajakonlinefiles\/SURATKELUAR\/197408181998031007\/KETERANGAN\/dom_surat_keterangan_pbb_0735-202400041840-317103100300708760-2024.pdf", '80743', '0036141324020143', 'ta_development@gmail.com'));

        if (Mail::failures()) {
            return 'mail failed';
        }else{
            return 'mail success';
        }
    }



}
