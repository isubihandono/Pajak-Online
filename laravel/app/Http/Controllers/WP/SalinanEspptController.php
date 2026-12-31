<?php

namespace App\Http\Controllers\wp;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Encryption\DecryptException;
use Ixudra\Curl\Facades\Curl;
use App\Mail\EspptSend;
use App\Model\RegEsppt;
use App\Model\Register;
use App\Model\BillPBB;
use App\Model\CaraBayar;
use App\Model\CetakESpptD;
use App\Model\VwBigBookPBB;
use App\Model\User;
use App\Model\Kantor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DateTime;
use Illuminate\Support\Facades\Storage;
use PDF;
use Mail, File;
use Swift_SmtpTransport;
use Swift_Mailer;

use Session;

class SalinanEspptController extends Controller
{
    var $options;

    public function __construct()
    {
        $default_options = [
            'base_url' => config('bprd.hcp.esppt.api_url'),
            'username' => config('bprd.hcp.esppt.api_username'),
            'password' => config('bprd.hcp.esppt.api_password')
          ];
          $this->options = array_merge($default_options);

    }

    public function index()
    {
        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
        $channels = [];

        foreach ($carabayar as $key => $cara) {
            if($cara->isaktif) { // only aktif parent
                $channels[$key] = $cara;
                foreach ($cara->child as $keychild => $child) {
                    $channels[$key]['child'][$keychild] = $child;
                    $channels[$key]['child'][$keychild]['petunjukbayar'] = $child->petunjukbayar;
                }
            }
        }

        return view('landing.esppt', compact('carabayar'));
    }

    #====================================Capcay=======================#
    public function tunggakan()
    {
        return view('landing.cek_tunggakan');
    }
    public function cekTunggakan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'g-recaptcha-response' => 'required|captcha',
            'nop' => 'required',
            'nik' => 'required|size:16'
        ]);

        if ($validator->fails()) {

            return redirect('/esppt/informasi_sppt')->withErrors($validator);
        }

        $validasi = DB::select(
            "SELECT (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) AS NOP, THN_PAJAK_SPPT,
            PBB_YG_HARUS_DIBAYAR_SPPT, TGL_LAST_BAYAR, CASE WHEN (PIUTANG_POKOK) <= 0 THEN 'LUNAS' ELSE 'BELUM LUNAS' END AS STATUS_PEMBAYARAN from VW_MOBILE_INFO_SPPT
            WHERE (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) = ? AND STATUS_PEMBAYARAN_SPPT != 2
            ORDER BY THN_PAJAK_SPPT DESC",
            [$request->nop]
        );

            if($validasi){
            DB::table('tbl_informasi_sppt')->insert(
                array('nop' => $request->nop, 'nik' => $request->nik, 'source' => "informasi_sppt")
            );
            return view('landing.cek_tunggakan',compact('validasi'));
            }else{
                //echo 'anjing';
                // return view('landing.cek_tunggakan')->withErrors(["nop tidak ditemukan"=>"nop tidak ditemukan"]);
                return redirect()->back()->withErrors(["nop tidak ditemukan"=>"nop tidak ditemukan"]);
            }

    }

    public function cetakTunggakan($nop)
    {
        $validasi = DB::select(
            "SELECT (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) AS NOP, THN_PAJAK_SPPT,
            PBB_YG_HARUS_DIBAYAR_SPPT, TGL_LAST_BAYAR, CASE WHEN (PIUTANG_POKOK) <= 0 THEN 'LUNAS' ELSE 'BELUM LUNAS' END AS STATUS_PEMBAYARAN from VW_MOBILE_INFO_SPPT
            WHERE (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) = ? AND STATUS_PEMBAYARAN_SPPT != 2
            ORDER BY THN_PAJAK_SPPT DESC",
            [$nop]
        );
        $pdf = PDF::loadView('pdf/tunggakan_sppt', compact('validasi'));
        return $pdf->stream('pdf/tunggakan_sppt.pdf');
    }

    public function refreshCaptcha()
    {
        return response()->json(['captcha'=> captcha_img()]);
    }

    #==============================END CAPCAY=========================#

    protected function _validateInputEsppt(Request $request){
        $v = Validator::make($request->all(),
            [
                'g-recaptcha-response' => 'required|captcha',
                'nop' => 'required',
                'telp' => 'digits_between:10,13',
                'email' => 'required|email:rfc',
                'source' => 'required'
            ],
            [
                'telp.digits_between' => 'Nomor telepon harus 10 sampai 13 digit',
                'wilayah.in' => 'Wilayah harus dipilih',
                'g-recaptcha-response.required' => 'Captcha harus diisi',
                'g-recaptcha-response.captcha' => 'Captcha Tidak Valid',
                'email.required' => 'Email harus diisi',
                'email.email' => 'Format email tidak valid',
            ]
        );
        $v->sometimes('wilayah', 'required|in:injakarta,outjakarta', function ($input) {
            return $input->jeniswp != 2;
        });
        $v->sometimes('nik', 'required|size:16', function ($input) {
            return $input->jeniswp != 2 && $input->wilayah != 'outjakarta';
        });
        $v->sometimes('npwp', 'required|min:15', function ($input) {
            if ($input->jeniswp == 2) return true;
            return $input->jeniswp == 1 && $input->wilayah == 'outjakarta';
        });
        $v->validate();
    }

    private function _checkEmailSppt($request){
        $v = Validator::make($request->only(['email']),
            [
                'email' => function ($attribute, $value, $fail) {
                    $jumlah = DB::table('tbl_register_esppt')->whereRaw('TANGGAL_INPUT >= SYSDATE - 7')
                    ->where('ALAMAT_EMAIL', $value)
                    ->where('STATUS', 'berhasil')
                    ->count();

                    if ($jumlah >= RegEsppt::JUMLAH_EMAIL_MAX_TERDAFTAR_DLM_ESPPT) {
                        $fail(":attribute ini terdeteksi telah digunakan pada beberapa NOP, harap hubungi UP3D terkait untuk mendaftarkan NOP secara masal.");
                    }
                },
            ]
        );
        $v->validate();
    }

    public function input(Request $request)
    {
        $request->merge(['email' => strtolower($request->email)]);
        $this->_checkEmailSppt($request);
        $this->_validateInputEsppt($request);
        $jenis_wp = $request->jeniswp;
        $nop = $request->nop;
        $nama = $request->nama;
        $nama_pengunduh = $request->nama_pengunduh;
        $nik_pengunduh = $request->nik;
        $npwp_pengunduh = $request->npwp;
        $hp_pengunduh = $request->telp;
        $email = $request->email;
        $hubungan = $request->hubungan;
        $thn_pajak = "2021";
        $source = $request->source;

        // Mapping to Register eSPPT
        $regsppt = new RegEsppt;
        $regsppt->nop = $nop;
        $regsppt->nama_wp = $nama;
        $regsppt->nama_pengunduh = $nama_pengunduh;
        $regsppt->nik_pengunduh = $nik_pengunduh;
        $regsppt->npwp_pengunduh = $npwp_pengunduh;
        $regsppt->no_hp = $hp_pengunduh;
        $regsppt->alamat_email = $email;
        $regsppt->status_hub = $hubungan;
        $regsppt->status = 0;
        $regsppt->jenis_wp = $jenis_wp;
        $regsppt->lokasi_wp = $request->wilayah;
        $regsppt->thn_pajak = $thn_pajak;
        $regsppt->jenis_pengunduh = $request->jeniswp;
        $regsppt->lokasi_pengunduh = $request->wilayah;
        $regsppt->source = $source;

        $pajakonlinefiles = config('bprd.pajakonlinefiles'); // Link ke HCP
        $validateSPPT;
        if ($thn_pajak == '2020') {
            $validateSPPT = $this->process_sppt_2020($regsppt);
        } else {
            $validateSPPT = $this->process_sppt($regsppt);
        }
        //print_r($validateSPPT);die();
        return $this->_response($validateSPPT);
    }


    private function process_sppt_2020($register_esppt) {
        $validateSPPT = $this->validate_sppt($register_esppt);
        $isNewUserCreated = false;

        if($validateSPPT["valid"] == true) {
            $dataNik = $validateSPPT["message"]["dataNik"];
            $esppt = $validateSPPT["message"]["esppt"];
            $status = ['valid' => true, 'message' => []];

            DB::beginTransaction();
            /*
            |--------------------------------------------------------------------------
            | Insert TBL_M_REGISTER
            |--------------------------------------------------------------------------
            */
            // Check is email, nik or npwp already exists


            $isUserExists;
            if($register_esppt->jenis_wp == 1 && $register_esppt->lokasi_wp == 'injakarta')
                $isUserExists = User::where('alamatemail', $register_esppt->alamat_email)->orWhere('nik_npwp_nokehakiman', $register_esppt->nik_pengunduh)->count();
            else
                $isUserExists = User::where('alamatemail', $register_esppt->alamat_email)->orWhere('nik_npwp_nokehakiman', $register_esppt->npwp_pengunduh)->count();


            // $isUserExists;
            // if($register_esppt->jenis_pengunduh == 1 && $register_esppt->lokasi_wp == 'injakarta')
            //     $isUserExists = User::where('alamatemail', $register_esppt->alamat_email)->orWhere('nik_npwp_nokehakiman', $register_esppt->nik_pengunduh)->count();
            // else
            //     $isUserExists = User::where('alamatemail', $register_esppt->alamat_email)->orWhere('nik_npwp_nokehakiman', $register_esppt->npwp_pengunduh)->count();


            if($isUserExists < 1) {
                $dataRegistrasiUser = [
                    'registrasiid' => $this->generateRegistrasiId(),
                    'jeniswp' => $register_esppt->jenis_wp,
                    'nama' => $dataNik['nama'],
                    'nik_npwp_nokehakiman' => $register_esppt->jenis_wp == 1 && $register_esppt->lokasi_wp == 'injakarta' ? $register_esppt->nik_pengunduh : $register_esppt->npwp_pengunduh,
                    'npwp' => $register_esppt->npwp_pengunduh,
                    'alamat' => $dataNik['alamat'],
                    'provinsi' => $dataNik['provinsi'],
                    'kabkot' => $dataNik['kabkot'],
                    'kecamatan' => $dataNik['kecamatan'],
                    'kelurahan' => $dataNik['kelurahan'],
                    'rt' => $dataNik['rt'],
                    'rw' => $dataNik['rw'],
                    'kdpos' => $dataNik['kdpos'],
                    'nohp' => $register_esppt->no_hp,
                    'itemverifikasi1' => $register_esppt->npwp_pengunduh,
                    'itemverifikasi2' => $register_esppt->nama_pengunduh,
                    'alamatemail' => $register_esppt->alamat_email,
                    'password' => crypt(generateKodeVerifikasi(5), ''),
                    'kodeauthemail' => sha1(uniqid(mt_rand(), true)),
                ];

                $insertedRegistrasiUser = $this->createRegistrasiUser($dataRegistrasiUser);

                if(!isset($insertedRegistrasiUser)) {
                    $status['valid'] = false;
                    $status['message'] = ["Failed create record on TBL_M_REGISTRASI"];

                    DB::rollBack();
                    return $status;
                }

                /*
                |--------------------------------------------------------------------------
                | Insert TBL_M_USER
                |--------------------------------------------------------------------------
                */
                $Muser =  $this->createMUser($insertedRegistrasiUser);
                if(!isset($Muser)) {
                    $status['valid'] = false;
                    $status['message'] = ["Failed create record on TBL_M_USER"];

                    DB::rollBack();
                    return $status;
                }
                $isNewUserCreated = true;
            }

            /*
            |--------------------------------------------------------------------------
            | Insert REGISTER_ESPPT
            |--------------------------------------------------------------------------
            */
            $register_esppt->status = 'berhasil';
            $register_esppt->tgl_kirim = date('Y-m-d H:i:s');
            $register_esppt->nama_pengunduh = $dataNik['nama'];
            if(!$register_esppt->save()) {
                $status['valid'] = false;
                $status['message'] = ["Failed create record on TBL_REGISTER_ESPPT"];

                DB::rollBack();
                return $status;
            }

            /*
            |--------------------------------------------------------------------------
            | Generate SPPT & Send Email
            |--------------------------------------------------------------------------
            */
            // Construct QR Link


            $dataQR = [
                'nop' => $esppt->nop,
                'thn_pajak' => $esppt->thn_pajak
            ];
            $QRLinkDownloadInformation = url("/esppt/download_information/") .'/' .encrypt($dataQR);

            // Generate SPPT, QRIS, Daftar Pembayaran
            $data = DB::table('VW_REF_SAL_SPPT_PBB')->where('nop', $esppt->nop)->where('thn_pajak_sppt', $esppt->thn_pajak)->first();
            $pajakonlinefiles = config('bprd.pajakonlinefiles');
            $filename = "ESPPT_" .$esppt->nop. "_" .$esppt->thn_pajak. ".pdf";
            $destination = $pajakonlinefiles.'/esppt/' .$filename;

            // $validasi = DB::select("
            //     SELECT (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) AS NOP, THN_PAJAK_SPPT,
            //     PBB_YG_HARUS_DIBAYAR_SPPT, TGL_LAST_BAYAR, DECODE(STATUS_PEMBAYARAN_SPPT, '1', 'LUNAS', 'BELUM LUNAS') AS STATUS_PEMBAYARAN from SYNONYM_V_BIG_BOOK_SPPT
            //     WHERE (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) = ? AND STATUS_PEMBAYARAN_SPPT != 2
            //     ORDER BY THN_PAJAK_SPPT DESC",
            //     [$esppt->nop]
            // );

            $validasi = DB::select("
                    SELECT (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) AS NOP, THN_PAJAK_SPPT,
                    PBB_YG_HARUS_DIBAYAR_SPPT, TGL_LAST_BAYAR, CASE WHEN PBB_YG_HARUS_DIBAYAR_SPPT = 0 THEN 'LUNAS' ELSE DECODE(STATUS_PEMBAYARAN_SPPT, '1', 'LUNAS', 'BELUM LUNAS') END AS STATUS_PEMBAYARAN from SYNONYM_V_BIG_BOOK_SPPT
                    WHERE (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) = ? AND STATUS_PEMBAYARAN_SPPT != 2
                    ORDER BY THN_PAJAK_SPPT DESC",
                    [$esppt->nopp]
                );

            $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$esppt->nop;$esppt->thn_pajak' ORDER BY CREATED_DT");
            $adminFee = config('bprd.bayar.qris.adminfee');
            $limitQris = config('bprd.bayar.qris.limit');
            $qrisResponse = "";

            // Set jam jatuh tempo ke 23:59
            $data->qr_tgl_jatuh_tempo = (new DateTime($data->tgl_jatuh_tempo_sppt))->setTime('23', '59', '59');
            // $data->tgl_jatuh_tempo_sppt = (new DateTime('2020-03-08'))->setTime('23', '59', '59');

            $data->isJatuhTempo = $data->qr_tgl_jatuh_tempo < new DateTime();
            $qrExpiry =  custom_date_diff(new DateTime(), $data->qr_tgl_jatuh_tempo, 'minutes');

            if($data->isJatuhTempo == false && ($data->pbb_yg_harus_dibayar_sppt+$adminFee) <= $limitQris) {
                if(count($qrisData) > 0) {
                    $qrisResponse = json_decode($qrisData[0]->qris_result, true);

                    // Retry to get newer QR when bit 39 response != sukses
                    if(!array_key_exists("39", $qrisResponse) || $qrisResponse["39"] != "00") {
                        $qrisResponse = getQris('913304', '100085', $register_esppt->nop, $qrExpiry, "esppt", $esppt->thn_pajak);
                    }
                } else if(count($qrisData) < 1) {
                    $qrisResponse = getQris('913304', '100085', $register_esppt->nop, $qrExpiry, "esppt", $esppt->thn_pajak);
                    if(array_key_exists("status", $qrisResponse) && $qrisResponse["status"] == "error") {
                        DB::rollBack();

                        $status['valid'] = false;
                        $status['message'] = ["Failed when generating QRIS", $qrisResponse];
                        return $status;
                    }
                }
            }

            $data->tgl_jatuh_tempo_sppt_formatted = $this->tgl_indo($data->tgl_jatuh_tempo_sppt, true);
            $data->tgl_terbit_sppt_formatted = $this->tgl_indo($data->tgl_terbit_sppt, true);

            // TODO: Remove for eSPPT 2021
            $pdf = PDF::loadView('wp.pbb.blangko_2020', compact('data', 'QRLinkDownloadInformation', 'qrisResponse', 'validasi'),[],[
                'title' => 'ESPPT_PBB',
                'format' => [210, 215]
            ]);
            $pdf->save($destination);

            // Send email
            if($register_esppt->jenis_wp == 1 && $register_esppt->lokasi_wp == 'injakarta')
                $user = User::where('alamatemail', $esppt->alamat_email)->orWhere('nik_npwp_nokehakiman', $esppt->nik_pengunduh)->first();
            else
                $user = User::where('alamatemail', $esppt->alamat_email)->orWhere('nik_npwp_nokehakiman', $esppt->npwp_pengunduh)->first();

                if (!empty(config('services.sppt_mail.username'))) {
                $backup = Mail::getSwiftMailer();
                $transport = new Swift_SmtpTransport(config('services.sppt_mail.host'), config('services.sppt_mail.port'), config('services.sppt_mail.encryption'));
                $transport->setUsername(config('services.sppt_mail.username'));
                $transport->setPassword(config('services.sppt_mail.password'));
                $mailtrap = new Swift_Mailer($transport);

                Mail::setSwiftMailer($mailtrap);
            }

            Mail::to($esppt->alamat_email)->send(new EspptSend($esppt, $user, 1, $destination, null, $QRLinkDownloadInformation, $isNewUserCreated));

            DB::commit();

            //link download esppt
            $encrypted_nop_thn_pajak = encrypt([ 'nop' => $esppt->nop, 'thn_pajak' => $esppt->thn_pajak ]);
            $status["link_download"] = url("/esppt/download_esppt/") ."/" .$encrypted_nop_thn_pajak;

            return $status;
        } else {
            $register_esppt->status = 'gagal';
            $register_esppt->nama_pengunduh = isset($validateSPPT["message"]["dataNik"]) ? $validateSPPT["message"]["dataNik"]['nama'] : "";
            $register_esppt->keterangan_gagal = join(', ', $validateSPPT['message']);
            $register_esppt->save();
            return $validateSPPT;
        }
    }

    protected function _response($validateSPPT){
        if($validateSPPT["valid"] == false) {
            return redirect()->back()->withErrors($validateSPPT['message'])->withInput();
        } else {
            return view('auth.registered_esppt');
        }
    }

    function tgl_indo($tanggal, $reverse = false){
        $bulan = array (1 =>   'JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI', 'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOVEMBER', 'DESEMBER');
        $tanggal = substr($tanggal, 0 , 10);
        $exp = explode('-', $tanggal);

        if ($reverse){
            return $exp[2] . ' ' . $bulan[ (int)$exp[1] ] . ' ' . $exp[0];
        }

        return $exp[0] . ' ' . $bulan[ (int)$exp[1] ] . ' ' . $exp[2];
    }

    public function test_blanko()
    {
        $nop = '317102000303100440';
        $thn_pajak = '2020';

        $data=DB::SELECT( "SELECT * FROM VW_REF_SAL_SPPT_PBB WHERE NOP='$nop' AND THN_PAJAK_SPPT='$thn_pajak'")[0];
        $QRLinkDownloadInformation = "http://localhost/esppt/download_information/eyJpdiI6ImM4WElwSmV4Rk5cL01oWVhvc1FDMitnPT0iLCJ2YWx1ZSI6ImVZRmVpbkRjK0hsdHF3STdLRjd6cHJYbUo2cU13b0Q5TlJNaVMzcEtvc3JTczl5Ukc0QmZxa0JnVHdtVDZZOENtMWpGWmVhd2xQSmxwWjlvRmJtZTZiQlJjWE1MclwvY21obGowbVBCUWw4TT0iLCJtYWMiOiI0NTMxZDM4ZDFkOTQ2MjI1MjUzMmI4ZDhmMzQwN2ZjODJjNTVlNGYzMDc5ZDg1ODMxZDhiYWU4YjAyNzZlNjEwIn0=";

        $validasi = DB::select("SELECT * FROM VW_BILL_PBB WHERE nop = '$nop' ORDER BY THN_PAJAK_SPPT desc");

        $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$nop;$thn_pajak' ORDER BY CREATED_DT");
        $adminFee = config('bprd.bayar.qris.adminfee');
        $limitQris = config('bprd.bayar.qris.limit');
        $qrisResponse;

        // Set jam jatuh tempo ke 23:59
        $data->qr_tgl_jatuh_tempo = (new DateTime($data->tgl_jatuh_tempo_sppt))->setTime('23', '59', '59');
        // $data->tgl_jatuh_tempo_sppt = (new DateTime('2020-03-08'))->setTime('23', '59', '59');
        $data->tgl_jatuh_tempo_sppt_formatted = $this->tgl_indo($data->tgl_jatuh_tempo_sppt, true);
        $data->tgl_terbit_sppt_formatted = $this->tgl_indo($data->tgl_terbit_sppt, true);

        $data->isJatuhTempo = $data->qr_tgl_jatuh_tempo < new DateTime();
        $qrExpiry =  custom_date_diff(new DateTime(), $data->qr_tgl_jatuh_tempo, 'minutes');

        if($data->isJatuhTempo == false && count($qrisData) < 1 && ($data->pbb_yg_harus_dibayar_sppt+$adminFee) <= $limitQris) {
            $qrisResponse = getQris('913304', '100085', $nop, $qrExpiry ,$dataWp->userid, $thn_pajak);
            if(array_key_exists("status", $qrisResponse) && $qrisResponse["status"] == "error") return $qrisResponse;
        } else if($data->isJatuhTempo == false && count($qrisData) > 0) {
            $qrisResponse = json_decode($qrisData[0]->qris_result, true);
        }



        // dd($data, $QRLinkDownloadInformation);

        $pdf = PDF::loadView('wp.pbb.blangko_new', compact('data', 'QRLinkDownloadInformation', 'validasi'),[],[
            'title' => 'ESPPT_PBB',
            'format' => [210, 215]
        ]);

        //$pdf->SetProtection(array(), 'UserPassword', $pdfPassword);
        //$pdf->save($destination);
        $pdf->stream('test_blanko.pdf');
    }

    public function getFile($filename) {

        // $endpoint = "rest/development/ESPPT_317103100100311210_2020_9.pdf";
        // $endpoint = "rest/development/".$filename;
        $URL = $this->options['base_url'] ."/$filename";
        $auth_key = 'HCP ' . base64_encode($this->options['username']) . ":" . md5($this->options['password']);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL,$URL);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key", "Content-Type: application/pdf"));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_AUTOREFERER, false);

        // Panggil Rest
        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch);
        $httpcode['response'] = $response;
        curl_close($ch);

        // return pdf from hcp response
        return response($response)
                ->header('Cache-Control', 'no-cache private')
                ->header('Content-Description', 'File Transfer')
                ->header('Content-Type', 'application/pdf')
                ->header('Content-disposition','attachment; filename="'.$filename.'"')
                ->header('Content-Transfer-Encoding', 'binary');


    }

    public function get_url($file) {
        $endpoint = "rest/$file";
        $URL = $this->options['base_url'] ."/$file";
        return $URL;
    }


    public function process_sppt($register_esppt) {
        $validateSPPT = $this->validate_sppt($register_esppt);
        $isNewUserCreated = false;

        if($validateSPPT["valid"] == true) {
            $dataNik = $validateSPPT["message"]["dataNik"];
            $esppt = $validateSPPT["message"]["esppt"];
            $status = ['valid' => true, 'message' => []];

            DB::beginTransaction();
            /*
            |--------------------------------------------------------------------------
            | Insert TBL_M_REGISTER
            |--------------------------------------------------------------------------
            */
            // Check is email, nik or npwp already exists


            //$isUserExists;
            if($register_esppt->jenis_wp == 1 && $register_esppt->lokasi_wp == 'injakarta')
                $isUserExists = User::where('alamatemail', $register_esppt->alamat_email)->orWhere('nik_npwp_nokehakiman', $register_esppt->nik_pengunduh)->count();
            else
                $isUserExists = User::where('alamatemail', $register_esppt->alamat_email)->orWhere('nik_npwp_nokehakiman', $register_esppt->npwp_pengunduh)->count();

            if($isUserExists < 1) {
                $dataRegistrasiUser = [
                    'registrasiid' => $this->generateRegistrasiId(),
                    'jeniswp' => $register_esppt->jenis_wp,
                    'nama' => $dataNik['nama'],
                    'nik_npwp_nokehakiman' => $register_esppt->jenis_wp == 1 && $register_esppt->lokasi_wp == 'injakarta' ? $register_esppt->nik_pengunduh : $register_esppt->npwp_pengunduh,
                    'npwp' => $register_esppt->npwp_pengunduh,
                    'alamat' => $dataNik['alamat'],
                    'provinsi' => $dataNik['provinsi'],
                    'kabkot' => $dataNik['kabkot'],
                    'kecamatan' => $dataNik['kecamatan'],
                    'kelurahan' => $dataNik['kelurahan'],
                    'rt' => $dataNik['rt'],
                    'rw' => $dataNik['rw'],
                    'kdpos' => $dataNik['kdpos'],
                    'nohp' => $register_esppt->no_hp,
                    'itemverifikasi1' => $register_esppt->npwp_pengunduh,
                    'itemverifikasi2' => $register_esppt->nama_pengunduh,
                    'alamatemail' => $register_esppt->alamat_email,
                    'password' => crypt(generateKodeVerifikasi(5), ''),
                    'kodeauthemail' => sha1(uniqid(mt_rand(), true)),
                ];

                $insertedRegistrasiUser = $this->createRegistrasiUser($dataRegistrasiUser);

                if(!isset($insertedRegistrasiUser)) {
                    $status['valid'] = false;
                    $status['message'] = ["Failed create record on TBL_M_REGISTRASI"];

                    DB::rollBack();
                    return $status;
                }

                /*
                |--------------------------------------------------------------------------
                | Insert TBL_M_USER
                |--------------------------------------------------------------------------
                */
                $Muser =  $this->createMUser($insertedRegistrasiUser);
                if(!isset($Muser)) {
                    $status['valid'] = false;
                    $status['message'] = ["Failed create record on TBL_M_USER"];

                    DB::rollBack();
                    return $status;
                }
                $isNewUserCreated = true;
            }

            /*
            |--------------------------------------------------------------------------
            | Insert REGISTER_ESPPT
            |--------------------------------------------------------------------------
            */
            $register_esppt->status = 'berhasil';
            $register_esppt->tgl_kirim = date('Y-m-d H:i:s');
            $register_esppt->nama_pengunduh = $dataNik['nama'];
            if(!$register_esppt->save()) {
                $status['valid'] = false;
                $status['message'] = ["Failed create record on TBL_REGISTER_ESPPT"];

                DB::rollBack();
                return $status;
            }

            /*
            |--------------------------------------------------------------------------
            | Generate SPPT & Send Email
            ///////lo kerjain disini mas haris
            |--------------------------------------------------------------------------
            */
            // Construct QR Link

            $versi=CetakESpptD::where('NOP', $esppt->nop)->where('THN_PAJAK',$esppt->thn_pajak)->orderBy('VERSI_CETAKAN','DESC')->first();

            if(!$versi) {
                DB::rollBack();
                return ['valid' => false, "message" => "Mohon Maaf ESPPT Anda masih dalam proses, silakan coba download kembali secara berkala."];
            }
            $dataQR = [
                'nop' => $esppt->nop,
                'thn_pajak' => $esppt->thn_pajak,
                'versi_cetakan' => $versi->versi_cetakan
                // tambahin versi esppt
            ];
            $QRLinkDownloadInformation = url("/esppt/download_information/") .'/' .encrypt($dataQR);

            $pajakonlinefiles = config('bprd.pajakonlinefiles');
            $filename = "ESPPT_" .$esppt->nop. "_" .$esppt->thn_pajak. ".pdf";
            $destination = $pajakonlinefiles.'/esppt/' .$filename;

            // Generate SPPT, QRIS, Daftar Pembayaran
            // $data = DB::table('VW_REF_SAL_SPPT_PBB')->where('nop', $esppt->nop)->where('thn_pajak_sppt', $esppt->thn_pajak)->first();
            // $pajakonlinefiles = config('bprd.pajakonlinefiles');
            // $filename = "ESPPT_" .$esppt->nop. "_" .$esppt->thn_pajak. ".pdf";
            // $destination = $pajakonlinefiles.'/esppt/' .$filename;

            // $validasi = DB::select("SELECT * FROM VW_BILL_PBB WHERE nop = '$esppt->nop' ORDER BY THN_PAJAK_SPPT desc");

            // $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$esppt->nop;$esppt->thn_pajak' ORDER BY CREATED_DT");
            // $adminFee = config('bprd.bayar.qris.adminfee');
            // $limitQris = config('bprd.bayar.qris.limit');
            // $qrisResponse;

            // // Set jam jatuh tempo ke 23:59
            // $data->qr_tgl_jatuh_tempo = (new DateTime($data->tgl_jatuh_tempo_sppt))->setTime('23', '59', '59');
            // // $data->tgl_jatuh_tempo_sppt = (new DateTime('2020-03-08'))->setTime('23', '59', '59');

            // $data->isJatuhTempo = $data->qr_tgl_jatuh_tempo < new DateTime();
            // $qrExpiry =  custom_date_diff(new DateTime(), $data->qr_tgl_jatuh_tempo, 'minutes');

            // if($data->isJatuhTempo == false && ($data->pbb_yg_harus_dibayar_sppt+$adminFee) <= $limitQris) {
            //     if(count($qrisData) > 0) {
            //         $qrisResponse = json_decode($qrisData[0]->qris_result, true);

            //         // Retry to get newer QR when bit 39 response != sukses
            //         if(!array_key_exists("39", $qrisResponse) || $qrisResponse["39"] != "00") {
            //             $qrisResponse = getQris('913304', '100085', $register_esppt->nop, $qrExpiry, "esppt", $esppt->thn_pajak);
            //         }
            //     } else if(count($qrisData) < 1) {
            //         $qrisResponse = getQris('913304', '100085', $register_esppt->nop, $qrExpiry, "esppt", $esppt->thn_pajak);
            //         if(array_key_exists("status", $qrisResponse) && $qrisResponse["status"] == "error") {
            //             DB::rollBack();

            //             $status['valid'] = false;
            //             $status['message'] = ["Failed when generating QRIS", $qrisResponse];
            //             return $status;
            //         }
            //     }
            // }

            // $data->tgl_jatuh_tempo_sppt_formatted = $this->tgl_indo($data->tgl_jatuh_tempo_sppt, true);
            // $data->tgl_terbit_sppt_formatted = $this->tgl_indo($data->tgl_terbit_sppt, true);

            // // TODO: Remove for eSPPT 2021
            // $pdf = PDF::loadView('wp.pbb.blangko_new', compact('data', 'QRLinkDownloadInformation', 'qrisResponse', 'validasi'),[],[
            //     'title' => 'ESPPT_PBB',
            //     'format' => [210, 215]
            // ]);
            // $pdf->save($destination);

            // Send email
            if($register_esppt->jenis_wp == 1 && $register_esppt->lokasi_wp == 'injakarta')
                $user = User::where('alamatemail', $esppt->alamat_email)->orWhere('nik_npwp_nokehakiman', $esppt->nik_pengunduh)->first();
            else
                $user = User::where('alamatemail', $esppt->alamat_email)->orWhere('nik_npwp_nokehakiman', $esppt->npwp_pengunduh)->first();

            if (!empty(config('services.sppt_mail.username'))) {
                $backup = Mail::getSwiftMailer();
                $transport = new Swift_SmtpTransport(config('services.sppt_mail.host'), config('services.sppt_mail.port'), config('services.sppt_mail.encryption'));
                $transport->setUsername(config('services.sppt_mail.username'));
                $transport->setPassword(config('services.sppt_mail.password'));
                $mailtrap = new Swift_Mailer($transport);

                Mail::setSwiftMailer($mailtrap);
            }

            Mail::to($esppt->alamat_email)->send(new EspptSend($esppt, $user, 1, $destination, null, $QRLinkDownloadInformation, $isNewUserCreated));

            DB::commit();

            //link download esppt
            $encrypted_nop_thn_pajak = encrypt([ 'nop' => $esppt->nop, 'thn_pajak' => $esppt->thn_pajak ]);
            $status["link_download"] = url("/esppt/download_esppt/") ."/" .encrypt($dataQR);

            // if($esppt->thn_pajak<2021){
            //     return response()->file(
            //         $destination
            //     );
            // }else{
            //     $filename = "ESPPT_" .$esppt->nop. "_" .$esppt->thn_pajak. "_".$esppt->versi_cetakan.".pdf";
            //     return $this->getFile($filename);
            // }
            return $status;
        } else {
            $register_esppt->status = 'gagal';
            $register_esppt->nama_pengunduh = isset($validateSPPT["message"]["dataNik"]) ? $validateSPPT["message"]["dataNik"]['nama'] : "";
            $register_esppt->keterangan_gagal = join(', ', $validateSPPT['message']);
            $register_esppt->save();

            return $validateSPPT;
        }
    }

    public function validate_sppt($esppt){
        $status = [
            'valid' => 'true',
            'message' => []
        ];
        //$dataNik;

        /*
        |--------------------------------------------------------------------------
        | Validate against SPPT
        |--------------------------------------------------------------------------
        */
        if($esppt) {
            $nop = $esppt->nop;
            $thn_pajak = $esppt->thn_pajak;

            $isSalinanExists = DB::table('VW_REF_SAL_SPPT_PBB')->where('nop', $nop)->where('thn_pajak_sppt', $thn_pajak)->count();
            if($isSalinanExists <= 0) {
                $status = [
                    'valid' => false,
                    'message' => ['NOP/SPPT belum tersedia']
                ];

                return $status;
            } else {
                $salinanSppt = DB::table('VW_REF_SAL_SPPT_PBB')->where('nop', $nop)->where('thn_pajak_sppt', $thn_pajak)->first();
                $jaro_winkler = DB::select("SELECT UTL_MATCH.JARO_WINKLER(?, ?) AS rasio FROM DUAL", [strtolower($esppt->nama_wp), strtolower($salinanSppt->nm_wp_sppt)])[0];

                // Check blacklist NOP from esppt
                $kd_dati2 = substr($esppt->nop, 2, 2);
                $kd_kecamatan = substr($esppt->nop, 4, 3);
                if($kd_dati2 == '76') {
                    $ref_kantor = Kantor::where('kd_dati2', $kd_dati2)->first();
                } else {
                    $ref_kantor = Kantor::where('kd_dati2', $kd_dati2)->where('kd_kecamatan', $kd_kecamatan)->first();
                }

                $isUnitAllowed = DB::table('tbl_unit_exclude_esppt')->where('unit_id', $ref_kantor->id)->count();

                if($isUnitAllowed < 1) {
                    $status['valid'] = false;
                    $status['message'] = array_merge($status['message'], ['eSPPT belum tersedia, silakan datang ke kantor UP3D Kecamatan ' .ucwords(strtolower($salinanSppt->nama_kec))]);

                    return $status;
                } else {
                    $isBlacklisted = DB::table('TBL_EXCLUDE_NOP_ESPPT')->where('nop', $esppt->nop)->count();

                    if($isBlacklisted > 0) {
                        $status['valid'] = false;
                        $status['message'] = array_merge($status['message'], ['eSPPT belum tersedia, silakan datang ke kantor UP3D Kecamatan ' .ucwords(strtolower($salinanSppt->nama_kec))]);

                        return $status;
                    }
                }

                // Validate user input
                if(floatval($jaro_winkler->rasio) < 0.80) {
                    $status['valid'] = false;
                    $status['message'] = array_merge($status['message'], ['Nama WP SPPT tidak sesuai']);
                }

                if($status['valid'] == false) return $status;
            }
        } else {
            $status = [
                'valid' => false,
                'message' => ['Data registrasi tidak ditemukan']
            ];

            return $status;
        }

        /*
        |--------------------------------------------------------------------------
        | Validate NIK atau NPWP Pengunduh
        |--------------------------------------------------------------------------
        */
        if($esppt->jenis_wp == 1 && $esppt->lokasi_wp == 'injakarta') {
            $dataNik = $this->checkNIK($esppt->nik_pengunduh);

            if($dataNik['valid'] == false) {
                $status = [
                    'valid' => false,
                    'message' => [$dataNik['message'] .' NIK Pengunduh: ' .$esppt->nik_pengunduh]
                ];

                return $status;
            }
        } else if($esppt->jenis_wp == 2 || ($esppt->jenis_wp == 1 && $esppt->lokasi_wp == 'outjakarta')) {
            $dataNik = $this->checkNPWP($esppt->npwp_pengunduh);

            if($dataNik['valid'] == false) {
                $status = [
                    'valid' => false,
                    'message' => [$dataNik['message'] .' NPWP Pengunduh: ' .$esppt->npwp_pengunduh]
                ];

                return $status;
            }
        } else {
            // Costruct data nik, when WP outside jakarta
            $dataNik = [
                'nama' => '',
                'alamat' => '',
                'provinsi' => '',
                'kabkot' => '',
                'kecamatan' => '',
                'kelurahan' => '',
                'kdpos' => '',
                'rt' => '',
                'rw' => ''
            ];
        }

        if($status["valid"] == true) {
            $status['message'] = [
                'dataNik' => $dataNik,
                'esppt' => $esppt
            ];

            return $status;
        }
        else {
            return $status;
        }
    }

    protected function download_information($nop_thnpajak) {
        // $err;
        // $esppt;

        //dd("Test");
        $data = [];
        $qrisResponse = "";
        $download_history = "";

        try {
            $decrypted = @decrypt($nop_thnpajak);
            // dd($decrypted);

            // Something went wrong when decrypting the data
            if(!$decrypted) {
                return view('wp.pbb.error_download_esppt');
            }

            $dataEsppt = RegEsppt::where('nop', $decrypted['nop'])->where('thn_pajak', $decrypted['thn_pajak'])->where('status', 'berhasil')->orderBy('id', 'desc')->get();

            /* $versi=CetakESpptD::where('NOP', $decrypted['nop'])->where('THN_PAJAK',$decrypted['thn_pajak'])->orderBy('VERSI_CETAKAN','DESC');
            if($versi->get()->count()>0){
                $versi=$versi->first()->versi_cetakan;
            }else{
                $versi=null;
            } */
            if(isset($decrypted["versi_cetakan"])) {
                $versi = $decrypted["versi_cetakan"];
            } else {
                $versi = null;
            }

            if($dataEsppt->count() < 1) {
                $err = 'Data tidak ditemukan';

                $esppt = new RegEsppt;
                $esppt->nama_pengunduh = "";
                $esppt->tgl_verifikasi = "";
                $esppt->nama_file = "";

                $jml_download = 0;
                $url_download = "";
            } else {
                $err = "";
                $esppt = $dataEsppt[0];
                $jml_download = $dataEsppt->count();
                $url_download = url("/esppt/download_esppt/$nop_thnpajak");
                $download_history = $dataEsppt->map(function($esppt) {
                    $temp = new RegEsppt;
                    $temp->nama_pengunduh = $esppt->nama_pengunduh;
                    $temp->tgl_kirim = $esppt->tgl_kirim;

                    return $temp;
                });
            }


        } catch(DecryptException $e) {
            $err = 'Kode URL Tidak Valid';
        }

        return view('auth.download_information_esppt', compact('err', 'esppt', 'jml_download', 'url_download', 'download_history', 'data','qrisResponse','versi'));
    }

    protected function download_salinan_esppt($data) {
        $decrypted = decrypt($data);
        $now = date('dmyhis');

        if($decrypted['thn_pajak_sppt']<2021){
            try {
                //S_ESPPT_[NOP][THN PAJAK][NOPEL]_[YYYYMMDDHH24MiSs].Pdf
                $file_name = "S_ESPPT_{$decrypted['nop']}_{$decrypted['thn_pajak_sppt']}_{$decrypted['nopel']}_{$now}";
                $detail = DB::table('TBL_SALINAN_ESPPT')->where('nop', $decrypted['nop'])->where('thn_pajak_sppt', $decrypted['thn_pajak_sppt'])->first();
                $file_path = "http://localhost/api/pdf/esppt/$detail->file_name";

                if(File::exists($file_path)) {
                    return response()->file($file_path, [
                            "Content-Disposition" =>"inline; filename=$file_name.pdf"
                        ]);
                } else {
                    return 'File tidak ditemukan';
                }
            } catch(DecryptException $e) {
                return 'Kode URL Tidak Valid';
            }
        }else{
            // $cetakan = CetakESpptD::where('nop', $decrypted['nop'])
            //     ->where('thn_pajak_sppt', $decrypted['thn_pajak_sppt'])
            //     ->orderBy('INSERT_DATE', 'DESC') // handler if tarif berubah
            //     ->first();
            // $decrypted['versi_cetakan'] = $cetakan->versi_cetakan;

            $file_name = "S_ESPPT_{$decrypted['nop']}_{$decrypted['thn_pajak_sppt']}_{$decrypted['nopel']}_{$now}";
            //$file_name = getHcpEspptPath($decrypted);
            return $this->getFile($file_name);
        }
    }

    protected function get_detail_sppt($nop, $thn_pajak) {
        $sppt = DB::table('VW_MOBILE_INFO_SPPT')->where('no_ketetapan', $nop.$thn_pajak)->get()[0];
        $adminFee = config('bprd.bayar.qris.adminfee');
        $limitQris = config('bprd.bayar.qris.limit');

        $sppt->tgl_jatuh_tempo_sppt = (new DateTime($sppt->tgl_jatuh_tempo_sppt))->setTime('23', '59', '59');
        $sppt->isJatuhTempo = $sppt->tgl_jatuh_tempo_sppt < new DateTime();

        if($sppt->isJatuhTempo == false && ($sppt->pbb_yg_harus_dibayar_sppt+$adminFee) <= $limitQris && $sppt->tgl_last_bayar == null) {
            // Construct QR Link
            $dataQR = [
                'nop' => $nop,
                'thn_pajak' => $thn_pajak
            ];
            $sppt->urlQris = url("/esppt/get_qris_pembayaran/") .'/' .encrypt($dataQR) ."?source=informasi_sppt";

            $sppt->isQrisAllowed = true;
        } else {
            $sppt->isQrisAllowed = false;
        }

        return response(json_encode($sppt))->header('Content-Type', 'application/json');
    }

    protected function get_qris_pembayaran(Request $request, $nop_thnpajak) {
        try {
            $decrypted = decrypt($nop_thnpajak);
            $nop = $decrypted['nop'];
            $thn_pajak = $decrypted['thn_pajak'];
            $source = request()->query('source');

            $validator = Validator::make($request->all(), ["source" => "required"]);
            if ($validator->fails()) {
                return response()->json([
                    "status" => false,
                    "message" => $validator->errors()
                ], 200);
            }

            $data=DB::SELECT( "SELECT * FROM VW_REF_SAL_SPPT_PBB WHERE NOP='$nop' AND THN_PAJAK_SPPT='$thn_pajak'")[0];
            $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$nop;$thn_pajak' ORDER BY CREATED_DT DESC");
            $adminFee = config('bprd.bayar.qris.adminfee');
            $limitQris = config('bprd.bayar.qris.limit');
            $qrisResponse = "";

            // Set jam jatuh tempo ke 23:59
            $data->tgl_jatuh_tempo_sppt = (new DateTime($data->tgl_jatuh_tempo_sppt))->setTime('23', '59', '59');

            $data->isJatuhTempo = $data->tgl_jatuh_tempo_sppt < new DateTime();
            $qrExpiry = custom_date_diff(new DateTime(), $data->tgl_jatuh_tempo_sppt, 'minutes');


            if($data->isJatuhTempo == false && ($data->pbb_yg_harus_dibayar_sppt+$adminFee) <= $limitQris) {
                if(count($qrisData) > 0) {
                    $qrisResponse = json_decode($qrisData[0]->qris_result, true);

                    // Retry to get newer QR when bit 39 response != sukses
                    if(!array_key_exists("39", $qrisResponse) || $qrisResponse["39"] != "00") {
                        $qrisResponse = getQris('913304', '100085', $nop, $qrExpiry, $source, $thn_pajak);
                    }
                } else if(count($qrisData) < 1) {
                    $qrisResponse = getQris('913304', '100085', $nop, $qrExpiry, $source, $thn_pajak);
                    if(array_key_exists("status", $qrisResponse) && $qrisResponse["status"] == "error") return $qrisResponse;
                }
            }

            // Generate PDF
            $pdf = new PDF(['format' => 'A4']);
            $pdf = PDF::loadView('pdf/informasi_sppt_qris', compact('data', 'qrisResponse'));
            return $pdf->stream('qris_pembayaran_' .$nop  .'.pdf');
        } catch(DecryptException $e) {
            return "URL Tidak Valid";
        }

    }

    protected function checkNIK($id)
    {
        $response = Curl::to('http://10.15.90.192:8000/api/getnik/'.$id)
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
            // $data['message'] = $response->error;
           // $data['message'] = "Terjadi kesalahan pada API NIK";
           //temporary edited By Egi until Dukcapil API reliable enought.
           $data = [
            'valid' => true,
            'nama' => 'default',
            'alamat' => 'default',
            'provinsi' => 'DKI JAKARTA',
            'kabkot' => 'default',
            'kecamatan' => 'default',
            'kelurahan' => 'default',
            'kdpos' => '0',
            'rt' => '0',
            'rw' => '0',
            ];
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
            // $data['message'] = $response->error;
            $data['message'] = "Terjadi kesalahan pada API NPWP";
        }
        return $data;
    }

    private function generateRegistrasiId()
    {
        $dual = DB::table('DUAL')->select(DB::raw('SEQ_REGISTRASI.NEXTVAL AS NEXTID'))->get()[0];
        return $dual->nextid;
    }

    protected function createRegistrasiUser(array $data)
    {
        $data['npwp'] = preg_replace("/[^0-9]/", "", $data['npwp']);
        if (isset($data['nik'])) {
            $data['nik'] = preg_replace("/[^0-9]/", "", $data['nik']);
        }
        return Register::create([
            'registrasiid' => $data['registrasiid'],
            'jeniswp' => $data['jeniswp'],
            'nama' => $data['nama'],
            'nik_npwp_nokehakiman' => $data['nik_npwp_nokehakiman'],
            'npwp' => $data['npwp'],
            'alamat' => $data['alamat'],
            'provinsi' => $data['provinsi'],
            'kabkot' => $data['kabkot'],
            'kecamatan' => $data['kecamatan'],
            'kelurahan' => $data['kelurahan'],
            'rt' => $data['rt'],
            'rw' => $data['rw'],
            'kdpos' => $data['kdpos'],
            'nohp' => $data['nohp'],
            'itemverifikasi1' => $data['itemverifikasi1'],
            'itemverifikasi2' => $data['itemverifikasi2'],
            'alamatemail' => $data['alamatemail'],
            'password' => $data['password'],
            'kodeauthemail' => $data['password'],
            'tglregistrasi' => date('Y-m-d H:i:s'),
            'status' => 4,
            'kantorid' => 0,
        ]);
    }

    public function createMUser(Register $register)
    {
        $user = new User;
        $user->registrasiid = $register->registrasiid;
        $user->nama = $register->nama;
        $user->password = $register->password;
        $user->alamatemail = $register->alamatemail;
        $user->jeniswp = $register->jeniswp;
        $user->nik_npwp_nokehakiman = $register->nik_npwp_nokehakiman;
        $user->npwp = $register->npwp;
        $user->kodeauthemail = $register->kodeauthemail;
        $user->tglregistrasi = $register->tglregistrasi;
        $user->tglaktivasi = $register->tglregistrasi; // To denote this user is registered via esppt (tglaktivasi = tglregistrasi)
        $user->alamat = $register->alamat;
        $user->nohp = $register->nohp;
        $user->rt = $register->rt;
        $user->rw = $register->rw;
        $user->itemverifikasi1 = $register->itemverifikasi1;
        $user->itemverifikasi2 = $register->itemverifikasi2;
        $user->provinsi = $register->provinsi;
        $user->kabkot = $register->kabkot;
        $user->kecamatan = $register->kecamatan;
        $user->kelurahan = $register->kelurahan;
        $user->resetpasswordauth = sha1(uniqid(mt_rand(), true));// Generate reset password
        $user->save();

        $register->tglaktivasi = $register->tglregistrasi;
        $register->save();

        return $user;
    }


    public function registered_esppt()
    {
        return view('registered_esppt');
    }

    public function sppt_pbb($nop,$thn_pajak){
        $data=DB::SELECT( "SELECT * FROM VW_REF_SAL_SPPT_PBB WHERE NOP='$nop' AND THN_PAJAK_SPPT='$thn_pajak'")[0];
        $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$nop;$thn_pajak' ORDER BY CREATED_DT");
        // $dataWp= Auth::user();
        $adminFee = config('bprd.bayar.qris.adminfee');
        $limitQris = config('bprd.bayar.qris.limit');
        $qrisResponse;
        // dd($data,Auth::user());

        // Set jam jatuh tempo ke 23:59
        $data->tgl_jatuh_tempo_sppt = (new DateTime($data->tgl_jatuh_tempo_sppt))->setTime('23', '59', '59');
        // $data->tgl_jatuh_tempo_sppt = (new DateTime('2020-03-08'))->setTime('23', '59', '59');

        $data->isJatuhTempo = $data->tgl_jatuh_tempo_sppt < new DateTime();
        $qrExpiry =  custom_date_diff(new DateTime(), $data->tgl_jatuh_tempo_sppt, 'minutes');

        if($data->isJatuhTempo == false && count($qrisData) < 1 && ($data->pbb_yg_harus_dibayar_sppt+$adminFee) <= $limitQris) {
            $qrisResponse = getQris('913304', '100085', $nop, $qrExpiry ,$dataWp->userid, $thn_pajak);
            if(array_key_exists("status", $qrisResponse) && $qrisResponse["status"] == "error") return $qrisResponse;
        } else if($data->isJatuhTempo == false && count($qrisData) > 0) {
            $qrisResponse = json_decode($qrisData[0]->qris_result, true);
        }

        // Generate PDF
        $pdf = new PDF(['format' => 'A4']);
        $pdf = PDF::loadView('wp.pbb.sppt', compact('data','qrisResponse'));
        return $pdf->stream('salinan_sppt_pbb.pdf');
    }



    /**
     * For internal use: process batch eSPPT 2020
     * TODO: Remove when eSPPT 2021 is ready
     */
    public function process_sppt_withoutemail($register_esppt) {
        $validateSPPT = $this->validate_sppt($register_esppt);
        $isNewUserCreated = false;

        if($validateSPPT["valid"] == true) {
            $dataNik = $validateSPPT["message"]["dataNik"];
            $esppt = $validateSPPT["message"]["esppt"];
            $status = ['valid' => true, 'message' => []];

            DB::beginTransaction();
            /*
            |--------------------------------------------------------------------------
            | Insert TBL_M_REGISTER
            |--------------------------------------------------------------------------
            */
            // Check is email, nik or npwp already exists


            //$isUserExists;
            if($register_esppt->jenis_wp == 1 && $register_esppt->lokasi_wp == 'injakarta')
                $isUserExists = User::where('alamatemail', $register_esppt->alamat_email)->orWhere('nik_npwp_nokehakiman', $register_esppt->nik_pengunduh)->count();
            else
                $isUserExists = User::where('alamatemail', $register_esppt->alamat_email)->orWhere('nik_npwp_nokehakiman', $register_esppt->npwp_pengunduh)->count();

            if($isUserExists < 1) {
                $dataRegistrasiUser = [
                    'registrasiid' => $this->generateRegistrasiId(),
                    'jeniswp' => $register_esppt->jenis_wp,
                    'nama' => $dataNik['nama'],
                    'nik_npwp_nokehakiman' => $register_esppt->jenis_wp == 1 && $register_esppt->lokasi_wp == 'injakarta' ? $register_esppt->nik_pengunduh : $register_esppt->npwp_pengunduh,
                    'npwp' => $register_esppt->npwp_pengunduh,
                    'alamat' => $dataNik['alamat'],
                    'provinsi' => $dataNik['provinsi'],
                    'kabkot' => $dataNik['kabkot'],
                    'kecamatan' => $dataNik['kecamatan'],
                    'kelurahan' => $dataNik['kelurahan'],
                    'rt' => $dataNik['rt'],
                    'rw' => $dataNik['rw'],
                    'kdpos' => $dataNik['kdpos'],
                    'nohp' => $register_esppt->no_hp,
                    'itemverifikasi1' => $register_esppt->npwp_pengunduh,
                    'itemverifikasi2' => $register_esppt->nama_pengunduh,
                    'alamatemail' => $register_esppt->alamat_email,
                    'password' => crypt(generateKodeVerifikasi(5), ''),
                    'kodeauthemail' => sha1(uniqid(mt_rand(), true)),
                ];

                $insertedRegistrasiUser = $this->createRegistrasiUser($dataRegistrasiUser);

                if(!isset($insertedRegistrasiUser)) {
                    $status['valid'] = false;
                    $status['message'] = ["Failed create record on TBL_M_REGISTRASI"];

                    DB::rollBack();
                    return $status;
                }

                /*
                |--------------------------------------------------------------------------
                | Insert TBL_M_USER
                |--------------------------------------------------------------------------
                */
                $Muser =  $this->createMUser($insertedRegistrasiUser);
                if(!isset($Muser)) {
                    $status['valid'] = false;
                    $status['message'] = ["Failed create record on TBL_M_USER"];

                    DB::rollBack();
                    return $status;
                }
                $isNewUserCreated = true;
            }

            /*
            |--------------------------------------------------------------------------
            | Insert REGISTER_ESPPT
            |--------------------------------------------------------------------------
            */
            $register_esppt->status = 'berhasil';
            $register_esppt->tgl_kirim = date('Y-m-d H:i:s');
            $register_esppt->nama_pengunduh = $dataNik['nama'];
            if(!$register_esppt->save()) {
                $status['valid'] = false;
                $status['message'] = ["Failed create record on TBL_REGISTER_ESPPT"];

                DB::rollBack();
                return $status;
            }

            /*
            |--------------------------------------------------------------------------
            | Generate SPPT & Send Email
            ///////lo kerjain disini mas haris
            |--------------------------------------------------------------------------
            */
            // Construct QR Link

            $versi=CetakESpptD::where('NOP', $esppt->nop)->where('THN_PAJAK',$esppt->thn_pajak)->orderBy('VERSI_CETAKAN','DESC')->first();

            if(!$versi) {
                DB::rollBack();
                return ['valid' => false, "message" => "Mohon Maaf ESPPT Anda masih dalam proses, silakan coba download kembali secara berkala."];
            }

            $dataQR = [
                'nop' => $esppt->nop,
                'thn_pajak' => $esppt->thn_pajak,
                'versi_cetakan' => $versi->versi_cetakan
            ];
            $QRLinkDownloadInformation = url("/esppt/download_information/") .'/' .encrypt($dataQR);

            $pajakonlinefiles = config('bprd.pajakonlinefiles');
            $filename = "ESPPT_" .$esppt->nop. "_" .$esppt->thn_pajak. ".pdf";
            $destination = $pajakonlinefiles.'/esppt/' .$filename;

            DB::commit();

            //link download esppt
            $encrypted_nop_thn_pajak = encrypt([ 'nop' => $esppt->nop, 'thn_pajak' => $esppt->thn_pajak ]);
            $status["link_download"] = url("/esppt/download_esppt/") ."/" .encrypt($dataQR);

            return $status;
        } else {
            $register_esppt->status = 'gagal';
            $register_esppt->nama_pengunduh = isset($validateSPPT["message"]["dataNik"]) ? $validateSPPT["message"]["dataNik"]['nama'] : "";
            $register_esppt->keterangan_gagal = join(', ', $validateSPPT['message']);
            $register_esppt->save();

            return $validateSPPT;
        }
    }

    // TODO: Remove when eSPPT 2021 is ready
    public function input_esppt_internal(Request $request)
    {
        $request->merge(['email' => strtolower($request->email)]);
        $this->_validateInputEsppt($request);

        $jenis_wp = $request->jeniswp;
        $nop = $request->nop;
        $nama = $request->nama;
        $nama_pengunduh = $request->nama_pengunduh;
        $nik_pengunduh = $request->nik;
        $npwp_pengunduh = $request->npwp;
        $hp_pengunduh = $request->telp;
        $email = $request->email;
        $hubungan = $request->hubungan;
        $thn_pajak = $request->thn_sppt;
        $source = $request->source;

        // Mapping to Register eSPPT
        $regsppt = new RegEsppt;
        $regsppt->nop = $nop;
        $regsppt->nama_wp = $nama;
        $regsppt->nama_pengunduh = $nama_pengunduh;
        $regsppt->nik_pengunduh = $nik_pengunduh;
        $regsppt->npwp_pengunduh = $npwp_pengunduh;
        $regsppt->no_hp = $hp_pengunduh;
        $regsppt->alamat_email = $email;
        $regsppt->status_hub = $hubungan;
        $regsppt->status = 0;
        $regsppt->jenis_wp = $jenis_wp;
        $regsppt->lokasi_wp = $request->wilayah;
        $regsppt->thn_pajak = $thn_pajak;
        $regsppt->jenis_pengunduh = $request->jeniswp;
        $regsppt->lokasi_pengunduh = $request->wilayah;
        $regsppt->source = $source;
        $pajakonlinefiles = config('bprd.pajakonlinefiles');

        $validateSPPT = $this->process_sppt_withoutemail($regsppt);
        //print_r($validateSPPT);die();
        return $this->_response($validateSPPT);
    }

    public function detailSalinanEsppt(Request $request)
    {
        $salinan = DB::table('TBL_SALINAN_ESPPT')->where('id', $request->id)->first();
        return view('landing.esppt', compact('salinan'));
    }


}
