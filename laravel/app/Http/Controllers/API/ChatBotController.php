<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Validator;

class ChatBotController extends Controller
{
    public function verifikasi_email(Request $request){
        $user = $_SERVER['PHP_AUTH_USER'];
        $pass = $_SERVER['PHP_AUTH_PW'];

        try{
            $check_auth = $this->checkAuthByNIK($user,$pass,$request->nik_npwp_nokehakiman);
            if(empty($check_auth)){
                $json_data = array(
                    "status" => false,
                    "message" => "username/password authorization salah",
                );
            }else{
                $wajibPajak = DB::table('tbl_m_user')->where('alamatemail', $request->email)->where('nik_npwp_nokehakiman', $request->nik_npwp_nokehakiman)->first();
                if(!empty($wajibPajak->alamatemail)){
                    $status = true;
                    $message = "user terdaftar di pajak online";
                }else{
                    $status = false;
                    $message = "user tidak terdaftar di pajak online";
                }

                $json_data = array(
                    "status" => $status,
                    "message" => $message,
                );
            }
            $ip = $request->ip();
            DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, $request->email, $ip, 'api/chatBot/verifikasi_email', 200]);

        }catch(\Exception $e){
            $json_data = array(
                "status" => false,
                "message" => $e->getMessage()
            );
        }
        return json_encode($json_data);

    }

    public function checkAuthByNIK($user,$pass, $nik){
        $data_user = DB::select("SELECT * FROM WS_CREDENTIALS WHERE USERNAME='".$user."'");
        if(!empty($data_user)){
            $exist_hashedPW = hash('sha256', $nik.''.$data_user[0]->secretkey);
            if($exist_hashedPW == $pass){
                return $data_user;
            }
        }
    }

    public function checkAuthByNoPelayanan($user,$pass, $no_pelayanan){
        $data_user = DB::select("SELECT * FROM WS_CREDENTIALS WHERE USERNAME='".$user."'");
        if(!empty($data_user)){
            $exist_hashedPW = hash('sha256', $no_pelayanan.''.$data_user[0]->secretkey);
            if($exist_hashedPW == $pass){
                return $data_user;
            }
        }
    }

    public function checkAuthByEmail($user,$pass, $email){
        $data_user = DB::select("SELECT * FROM WS_CREDENTIALS WHERE USERNAME='".$user."'");
        if(!empty($data_user)){
            $exist_hashedPW = hash('sha256', $email.''.$data_user[0]->secretkey);
            if($exist_hashedPW == $pass){
                return $data_user;
            }
        }
    }

    public function checkAuthByNoOp($user,$pass, $no_op){
        $data_user = DB::select("SELECT * FROM WS_CREDENTIALS WHERE USERNAME='".$user."'");
        if(!empty($data_user)){
            $exist_hashedPW = hash('sha256', $no_op.''.$data_user[0]->secretkey);
            if($exist_hashedPW == $pass){
                return $data_user;
            }
        }
    }

    public function checkAuthByIdJenisPajak($user,$pass, $id_jenis_pajak){
        $data_user = DB::select("SELECT * FROM WS_CREDENTIALS WHERE USERNAME='".$user."'");
        if(!empty($data_user)){
            $exist_hashedPW = hash('sha256', $id_jenis_pajak.''.$data_user[0]->secretkey);
            if($exist_hashedPW == $pass){
                return $data_user;
            }
        }
    }

    public function cek_status_pelayanan(Request $request){
        $user = $_SERVER['PHP_AUTH_USER'];
        $pass = $_SERVER['PHP_AUTH_PW'];
        try{
            $check_auth = $this->checkAuthByNoPelayanan($user,$pass,$request->no_pelayanan);
            if(empty($check_auth)){
                $json_data = array(
                    "status" => false,
                    "message" => "username/password authorization salah",
                );
            }else{
                $pelayanan =  DB::select("SELECT a.TGL_PERMOHONAN,a.STATUS_PERMOHONAN, c.NAMA_PAJAK, d.NAMA, b.KETERANGAN_ID
                    FROM TBL_M_PERMOHONAN_PELAYANAN a
                    LEFT JOIN TBL_REF_STATUS_PERMOHONAN b ON a.STATUS_PERMOHONAN = b.STATUS_ID
                    LEFT JOIN REF_JENIS_PAJAK_NEW c ON a.ID_JENIS_PAJAK = c.ID_JENIS_PAJAK
                    LEFT JOIN REF_JENIS_PELAYANAN_NEW d ON a.ID_JENIS_PELAYANAN = d.ID_JNS_PELAYANAN
                    WHERE a.NO_PELAYANAN = '".$request->no_pelayanan."'");

                if(!empty($pelayanan[0]->tgl_permohonan)){
                    $status = true;
                    $jenis_pajak = $pelayanan[0]->nama_pajak;
                    $jenis_pelayanan = $pelayanan[0]->nama;
                    $info_status = $pelayanan[0]->keterangan_id;
                    $id_status = $pelayanan[0]->status_permohonan;
                    $json_data = array(
                        "status" => $status,
                        "update" => date('d-m-Y'),
                        "jenis_pajak" => $jenis_pajak,
                        "jenis_pelayanan" => $jenis_pelayanan,
                        "info_status" => $info_status,
                        "id_status" => $id_status
                    );
                }else{
                    $json_data = array(
                        "status" => false
                    );
                }
            }

            $ip = $request->ip();
            DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, $request->no_pelayanan, $ip, 'api/chatBot/verifikasi_email', 200]);

        }catch(\Exception $e){
                $json_data = array(
                    "status" => false,
                    "message" => $e->getMessage()
                );
            }
        return json_encode($json_data);
    }

    public function getlist_objek_pajak(Request $request){
        $user = $_SERVER['PHP_AUTH_USER'];
        $pass = $_SERVER['PHP_AUTH_PW'];

        try{
            $check_auth = $this->checkAuthByEmail($user,$pass,$request->email);
            if(empty($check_auth)){
                return response()->json([
                    'status' => false,
                    "message" => "username/password authorization salah",
                ]);
            }else{
                $id_jenis_pajak = $request->id_jenis_pajak;
                $id_jenis_tagihan = $request->id_jenis_tagihan;
                $ip = $_SERVER['REMOTE_ADDR'];

                $wajibPajak = DB::table('tbl_m_user')->where('alamatemail', $request->email)->where('nik_npwp_nokehakiman', $request->nik_npwp_nokehakiman)->first();
                if(!empty($wajibPajak)){
                    $nik_npwp_nokehakiman = $wajibPajak->nik_npwp_nokehakiman;
                }else{
                    return response()->json([
                        "message" => "user tidak terdaftar di pajak online",
                        'status' => false
                    ]);
                }

                if($id_jenis_pajak == 1){//PKB
                    $data_pkb = $this->wrapperKendaraanByNik($nik_npwp_nokehakiman);
                    $jml = count($data_pkb)-3;

                    $result = [];
                    if(!empty($data_pkb)){
                        for ($i = 1; $i <= $jml; $i++){
                            $result[] = [
                                    'no_op' => $data_pkb['kendaraan-'.$i]['nopol'],
                                    'nama_op' => "-"
                                ];
                        }
                        $ip = $request->ip();
                        DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'PKB', $ip, 'api/chatBot/getlist_objek_pajak', 200]);

                        DB::insert('insert into TBL_LOG_CHATBOT (nama, nik_npwp_nokehakiman, email, no_hp, id_jenis_pajak) values (?, ?, ?, ?, ?)', [$request->nama, $request->nik_npwp_nokehakiman, $request->email, $request->no_hp, $request->id_jenis_pajak]);
                    }

                    if($jml<=10){
                        return response()->json([
                            'status' => true,
                            'jml' => $jml,
                            "data" => $result
                        ]);
                    }else{
                        return response()->json([
                            'status' => true,
                            'jml' => $jml,
                            "data" => false
                        ]);
                    }

                }else if($id_jenis_pajak == 2){//PBB
                    $data_pbb = DB::select("SELECT * FROM C_REF_PBB a WHERE a.NO_KTP='$nik_npwp_nokehakiman'");

                    $count_pbb = DB::select("SELECT count(*) as jml FROM C_REF_PBB WHERE NO_KTP='$nik_npwp_nokehakiman'");
                    $jml = $count_pbb[0]->jml;

                    $result = [];
                    if(!empty($data_pbb)){
                        foreach ($data_pbb as $pbb) {
                            $result[] = [
                                'no_op' => $pbb->nop,
                                'nama_op' => ucwords(strtolower($pbb->nm_wp))
                            ];
                        }
                        $ip = $request->ip();
                        DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'PBB', $ip, 'api/chatBot/getlist_objek_pajak', 200]);

                        DB::insert('insert into TBL_LOG_CHATBOT (nama, nik_npwp_nokehakiman, email, no_hp, id_jenis_pajak) values (?, ?, ?, ?, ?)', [$request->nama, $request->nik_npwp_nokehakiman, $request->email, $request->no_hp, $request->id_jenis_pajak]);
                    }

                    if($jml<=10){
                        return response()->json([
                            'status' => true,
                            'jml' => $jml,
                            "data" => $result
                        ]);
                    }else{
                        return response()->json([
                            'status' => true,
                            'jml' => $jml,
                            "data" => false
                        ]);
                    }
                }else if($id_jenis_pajak == 3){//PAT
                    $data_pat = DB::select("SELECT * FROM VW_REF_PAT WHERE
                    NO_KTP='$nik_npwp_nokehakiman' OR NPWP_PUSAT='$nik_npwp_nokehakiman'");

                    $count_pat = DB::select("SELECT count(*) as jml FROM VW_REF_PAT WHERE
                    NO_KTP='$nik_npwp_nokehakiman' OR NPWP_PUSAT='$nik_npwp_nokehakiman'");
                    $jml = $count_pat[0]->jml;

                    $result = [];
                    if(!empty($data_pat)){
                        foreach ($data_pat as $pat) {
                            $result[] = [
                                'no_op' => $pat->nopd,
                                'nama_op' => ucwords(strtolower($pat->nama_wp))
                            ];
                        }
                        $ip = $request->ip();
                        DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'PAT', $ip, 'api/chatBot/getlist_objek_pajak', 200]);

                        DB::insert('insert into TBL_LOG_CHATBOT (nama, nik_npwp_nokehakiman, email, no_hp, id_jenis_pajak) values (?, ?, ?, ?, ?)', [$request->nama, $request->nik_npwp_nokehakiman, $request->email, $request->no_hp, $request->id_jenis_pajak]);
                    }
                    if($jml<=10){
                        return response()->json([
                            'status' => true,
                            'jml' => $jml,
                            "data" => $result
                        ]);
                    }else{
                        return response()->json([
                            'status' => true,
                            'jml' => $jml,
                            "data" => false
                        ]);
                    }

                }else if($id_jenis_pajak == 4){//REKLAME
                    $data_reklame = DB::select("SELECT * FROM VW_REF_REKLAME_OBJ WHERE
                    NO_KTP='$nik_npwp_nokehakiman' OR NPWP_PUSAT='$nik_npwp_nokehakiman'");

                    $count_reklame = DB::select("SELECT count(*) as jml FROM VW_REF_REKLAME_OBJ WHERE
                    NO_KTP='$nik_npwp_nokehakiman' OR NPWP_PUSAT='$nik_npwp_nokehakiman'");
                    $jml = $count_reklame[0]->jml;

                    $result = [];
                    if(!empty($data_reklame)){
                        foreach ($data_reklame as $reklame) {
                            $result[] = [
                                'no_op' => $reklame->nopd,
                                'nama_op' => ucwords(strtolower($reklame->teks))
                            ];
                        }
                        $ip = $request->ip();
                        DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'REKLAME', $ip, 'api/chatBot/getlist_objek_pajak', 200]);

                        DB::insert('insert into TBL_LOG_CHATBOT (nama, nik_npwp_nokehakiman, email, no_hp, id_jenis_pajak) values (?, ?, ?, ?, ?)', [$request->nama, $request->nik_npwp_nokehakiman, $request->email, $request->no_hp, $request->id_jenis_pajak]);
                    }

                    if($jml<=10){
                        return response()->json([
                            'status' => true,
                            'jml' => $jml,
                            "data" => $result
                        ]);
                    }else{
                        return response()->json([
                            'status' => true,
                            'jml' => $jml,
                            "data" => false
                        ]);
                    }
                }else if($id_jenis_pajak == 5){//HIBURAN/HOTEL/RESTORAN/PARKIR
                    $data_pajak_lainnya = DB::select("SELECT * FROM VW_REF_SP2D WHERE
                    NO_KTP='$nik_npwp_nokehakiman' OR NPWP_PUSAT='$nik_npwp_nokehakiman'");
                    $jml = count($data_pajak_lainnya);

                    $result = [];
                    if(!empty($data_pajak_lainnya)){
                        foreach ($data_pajak_lainnya as $lainnya) {
                            $result[] = [
                                'no_op' => $lainnya->nop,
                                'nama_op' => ucwords(strtolower($lainnya->nama_op))
                            ];
                        }
                        $ip = $request->ip();
                        DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'SP2D', $ip, 'api/chatBot/getlist_objek_pajak', 200]);

                        DB::insert('insert into TBL_LOG_CHATBOT (nama, nik_npwp_nokehakiman, email, no_hp, id_jenis_pajak) values (?, ?, ?, ?, ?)', [$request->nama, $request->nik_npwp_nokehakiman, $request->email, $request->no_hp, $request->id_jenis_pajak]);
                    }

                    if($jml<=10){
                        return response()->json([
                            'status' => true,
                            'jml' => $jml,
                            "data" => $result
                        ]);
                    }else{
                        return response()->json([
                            'status' => true,
                            'jml' => $jml,
                            "data" => false
                        ]);
                    }
                }else{
                    $status = false;
                    $message = "id_jenis_pajak tidak boleh kosong";
                }
            }
        }catch(\Exception $e){
            return response()->json([
                'status' => false,
                "message" => $e->getMessage()
            ]);
        }
    }

    public function wrapperKendaraanByNik($nik_npwp_nokehakiman){
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "http://10.15.90.192:3110/wrapperKendaraanByNik/$nik_npwp_nokehakiman",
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

    public function pkbDetail($no_op){
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://pajakonline.jakarta.go.id/api/pkb-detail?nop=$no_op&source=pusdatin&NIK=123",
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

    public function getinfo_jenis_pajak(Request $request){
        $user = $_SERVER['PHP_AUTH_USER'];
        $pass = $_SERVER['PHP_AUTH_PW'];
        $ip = $_SERVER['REMOTE_ADDR'];

        try{
            $check_auth = $this->checkAuthByNoOp($user,$pass,$request->no_op);
            if(empty($check_auth)){
                return response()->json([
                    'status' => false,
                    "message" => "username/password authorization salah",
                ]);
            }else{
                $today = date('d-m-Y');
                $id_jenis_pajak = $request->id_jenis_pajak;
                $id_jenis_tagihan = $request->id_jenis_tagihan;
                $no_op = $request->no_op;


                if($id_jenis_pajak == 1){//PKB
                    $nik_npwp_nokehakiman = $request->nik_npwp_nokehakiman;
                    $no_op_trim = str_replace(' ', '', $no_op);
                    $data_pkb = $this->pkbDetail($no_op_trim);

                    $data_wp = $this->wrapperKendaraanByNik($nik_npwp_nokehakiman);
                    $nama = ucwords(strtolower($data_wp['nama']));

                    $result_tagihan = [];
                    $result = [];

                    $max_date = Carbon::now()->format('Y-m-d');
                    if($data_pkb['data']['masa_pajak']!=""){
                        $masa_pajak = Carbon::createFromFormat('Y-m-d', $this->konvert_tgl($data_pkb['data']['masa_pajak']))->format('Y-m-d');
                    }else{
                        return response()->json([
                            'status' => true,
                            'update' => $today,
                            'nama' => $nama,
                            'nopol' => $no_op,
                            'message' => "tidak ada tagihan"
                        ]);
                    }

                    $status_blokir = $data_pkb['data']['status_blokir'];

                    if(!empty($data_pkb)){
                        if(($masa_pajak < $max_date)){
                            if($status_blokir =='TIDAK DIBLOKIR'){
                                $result_tagihan = array(
                                    'tahun' => 'Rp. '.$data_pkb['data']['tagihan_pajak']['pnbppengesahan'],
                                    'pnbp_pengesahan' => 'Rp. '.$data_pkb['data']['tagihan_pajak']['pnbppengesahan'],
                                    'pnbp_plat' => 'Rp. '.$data_pkb['data']['tagihan_pajak']['pnbplat'],
                                    'pnbp_cetak_stnk' => 'Rp. '.$data_pkb['data']['tagihan_pajak']['pnbpcetakstnk'],
                                    'pnbp_nopil' => 'Rp. '.$data_pkb['data']['tagihan_pajak']['pnbpnopil'],
                                    'pkb_pokok' => 'Rp. '.$data_pkb['data']['tagihan_pajak']['pokokpkb'],
                                    'pkb_denda' => 'Rp. '.$data_pkb['data']['tagihan_pajak']['dendapkb'],
                                    'swdkllj_pokok' => 'Rp. '.$data_pkb['data']['tagihan_pajak']['pokokswdkllj'],
                                    'swdkllj_denda' => 'Rp. '.$data_pkb['data']['tagihan_pajak']['dendaswdkllj'],
                                    'total_tagihan' => 'Rp. '.$data_pkb['data']['tagihan_pajak']['total_tagihan']
                                );
                            }else{
                                return response()->json([
                                    'status' => true,
                                    'update' => $today,
                                    'nama' => $nama,
                                    'nopol' => $no_op,
                                    'message' => "nopol diblokir"//diblokir
                                ]);
                            }
                        }else{
                            return response()->json([
                                'status' => true,
                                'update' => $today,
                                'nama' => $nama,
                                'nopol' => $no_op,
                                'message' => "tidak ada tagihan"
                            ]);
                        }

                        $ip = $request->ip();
                        DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'PKB', $ip, 'api/chatBot/getinfo_jenis_pajak', 200]);

                        return response()->json([
                            'status' => true,
                            'update' => $today,
                            'nama' => $nama,
                            'nopol' => $no_op,
                            'message' => "ada tagihan",
                            "data" => $result_tagihan
                        ]);
                    }else{
                        return response()->json([
                            'status' => false
                        ]);
                    }

                }else if($id_jenis_pajak == 2){//PBB
                    $nik_npwp_nokehakiman = $request->nik_npwp_nokehakiman;
                    $thn_pajak_spppt =  date('Y')-29;
                    $data_pbb = DB::select("SELECT a.*,b.NO_KTP FROM C_PIUTANG_PBB a, C_REF_PBB b WHERE
                    a.NOP = b.NOP AND b.NO_KTP = '$nik_npwp_nokehakiman' AND
                    a.NOP ='$no_op' AND a.TOT_PIUTANG > 0 AND a.THN_PAJAK_SPPT >= '$thn_pajak_spppt' ORDER BY a.THN_PAJAK_SPPT DESC");

                    $count_pbb = DB::select("SELECT count(*) as jml FROM C_PIUTANG_PBB a, C_REF_PBB b WHERE a.NOP = b.NOP AND b.NO_KTP = '$nik_npwp_nokehakiman' AND
                    a.NOP ='$no_op' AND a.TOT_PIUTANG > 0 AND a.THN_PAJAK_SPPT >= '$thn_pajak_spppt' ORDER BY a.THN_PAJAK_SPPT DESC");
                    $jml = $count_pbb[0]->jml;

                    $result = [];
                    if(!empty($data_pbb)){
                        foreach ($data_pbb as $pbb) {
                            $nama = ucwords(strtolower($pbb->nm_wp_sppt));
                            $result[] = [
                                'tahun_pajak' => $pbb->thn_pajak_sppt,
                                'pokok' => 'Rp. '.$pbb->pbb_yg_harus_dibayar_sppt,
                                'sanksi' => 'Rp. '.$pbb->denda,
                                'total_tagihan' => 'Rp. '.$pbb->tot_piutang,
                            ];
                        }
                        $ip = $request->ip();
                        DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'PBB', $ip, 'api/chatBot/getinfo_jenis_pajak', 200]);
                    }else{
                        return response()->json([
                            'status' => false
                        ]);
                    }
                    return response()->json([
                        'status' => true,
                        'update' => $today,
                        'nama' => $nama,
                        'jml' => $jml,
                        'nop' => $no_op,
                        "data" => $result
                    ]);

                }else if($id_jenis_pajak == 3){//PAT
                    $data_pat = DB::select("SELECT * FROM VW_BILL_PAT WHERE
                    NOPD='$no_op' AND STATUS_BAYAR= 'BELUM DIBAYAR'");

                    $count_pat = DB::select("SELECT count(*) as jml FROM VW_BILL_PAT WHERE
                    NOPD='$no_op' AND STATUS_BAYAR= 'BELUM DIBAYAR'");
                    $jml = $count_pat[0]->jml;

                    $result = [];
                    if(!empty($data_pat)){
                        foreach ($data_pat as $pat) {
                            $nama = ucwords(strtolower($pat->nama_wp));
                            $result[] = [
                                'nomor' => $pat->nomor_skpd,
                                'nama_penomoran' => 'No. SKPD',
                                'periode' => $pat->bulan_skpd.'/'.$pat->tahun_skpd,
                                'total_tagihan' => 'Rp. '.$pat->jumlah_bayar,
                            ];
                        }
                        $ip = $request->ip();
                        DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'PAT', $ip, 'api/chatBot/getinfo_jenis_pajak', 200]);
                    }else{
                        return response()->json([
                            'status' => false
                        ]);
                    }

                    if($jml<=12){
                        return response()->json([
                            'status' => true,
                            'update' => $today,
                            'nama' => $nama,
                            'nopd' => $no_op,
                            'jenis_pajak' => 'PAT',
                            'jml' => $jml,
                            "data" => $result
                        ]);
                    }else{
                        return response()->json([
                            'status' => true,
                            'update' => $today,
                            'nama' => $nama,
                            'nopd' => $no_op,
                            'jenis_pajak' => 'PAT',
                            'jml' => $jml,
                            "data" => false
                        ]);
                    }
                }else if($id_jenis_pajak == 4){//REKLAME
                    $data_reklame = DB::select("SELECT (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)+total_bayar) total_bayar, tambahan_denda, total_pajak,  (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)) bunga_tlb, pemilik, no_skpd, jenis_surat FROM VW_BILL_REKLAME WHERE NOPD='$no_op'");

                    $count_reklame = DB::select("SELECT count(*) as jml FROM VW_BILL_REKLAME WHERE
                    NOPD='$no_op' AND STATUS_BAYAR= 'BELUM DIBAYAR'");
                    $jml = $count_reklame[0]->jml;

                    $result = [];
                    if(!empty($data_reklame)){
                        foreach ($data_reklame as $reklame) {
                            $nama = ucwords(strtolower($reklame->pemilik));
                            $result[] = [
                                'nomor' => $reklame->no_skpd,
                                'nama_penomoran' => 'No.'.$reklame->jenis_surat,
                                'total_tagihan' => 'Rp. '.$reklame->total_bayar,
                            ];
                        }
                        $ip = $request->ip();
                        DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'REKLAME', $ip, 'api/chatBot/getinfo_jenis_pajak', 200]);
                    }else{
                        return response()->json([
                            'status' => false
                        ]);
                    }

                    if($jml<=12){
                        return response()->json([
                            'status' => true,
                            'update' => $today,
                            'jml' => $jml,
                            'nama' => $nama,
                            'nopd' => $no_op,
                            'jenis_pajak' => 'Reklame',
                            'jml' => $jml,
                            "data" => $result
                        ]);
                    }else{
                        return response()->json([
                            'status' => true,
                            'update' => $today,
                            'nama' => $nama,
                            'nopd' => $no_op,
                            'jenis_pajak' => 'Reklame',
                            'jml' => $jml,
                            "data" => false
                        ]);
                    }
                }else if($id_jenis_pajak == 5){//HIBURAN/HOTEL/RESTORAN/PARKIR
                    if($id_jenis_tagihan == 1){ //SKPD
                        $tahunpajak = date("Y")-3;
                        $data_lainnya = DB::select("SELECT a.*, b.* FROM VW_BILL_SP2D a, VW_REF_SP2D b
                        WHERE (a.JENIS='STPD' OR a.JENIS='SKPD') AND REPLACE (a.KODEOBJEK,'.','') = b.NOP AND a.KODEOBJEK='$no_op' AND a.STATUS= 'BLM LUNAS'");

                        $count_lainnya = DB::select("SELECT count(*) as jml FROM VW_BILL_SP2D a, VW_REF_SP2D b
                        WHERE (a.JENIS='STPD' OR a.JENIS='SKPD') AND REPLACE (a.KODEOBJEK,'.','') = b.NOP AND a.KODEOBJEK='$no_op' AND a.STATUS= 'BLM LUNAS'");
                        $jml = $count_lainnya[0]->jml;
                        $result = [];
                        if(!empty($data_lainnya)){
                            foreach ($data_lainnya as $lainnya) {
                                $jenis_pajak = refJenisPajakSP2D($lainnya->kdjenispajak);
                                $total_tagihan = $lainnya->pokok + $lainnya->bunga + $lainnya->denda + $lainnya->kenaikan;
                                $sanksi = $lainnya->bunga + $lainnya->denda + $lainnya->kenaikan;
                                $nama = ucwords(strtolower($lainnya->nama_wp));
                                $result[] = [
                                    'nomor' => $lainnya->i_skpd,
                                    'nama_penomoran' => "No. SKPD",
                                    'total_tagihan' => 'Rp. '.$total_tagihan,
                                ];
                            }
                            $ip = $request->ip();
                            DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'PBB', $ip, 'api/chatBot/getinfo_jenis_pajak', 200]);
                        }else{
                            return response()->json([
                                'status' => false
                            ]);
                        }

                        if($jml<=12){
                            return response()->json([
                                'status' => true,
                                'update' => $today,
                                'nama' => $nama,
                                'nopd' => $no_op,
                                'jenis_pajak' => $jenis_pajak,
                                'jml' => $jml,
                                "data" => $result
                            ]);
                        }else{
                            return response()->json([
                                'status' => true,
                                'update' => $today,
                                'nama' => $nama,
                                'nopd' => $no_op,
                                'jenis_pajak' => $jenis_pajak,
                                'jml' => $jml,
                                "data" => false
                            ]);
                        }
                    }else if($id_jenis_tagihan == 2){ //SETMA
                        $tahunpajak = date("Y")-3;
                        $data_lainnya = DB::select("SELECT a.*, b.* FROM VW_TUNGGAKAN_SETMA a, VW_REF_SP2D b
                        WHERE a.JENIS='SETMA' AND REPLACE (a.KODEOBJEK,'.','') = b.NOP
                        AND a.KODEOBJEK='$no_op' AND a.STATUS= 'BLM LUNAS' AND substr(PERIODE,'2','4') >= '".$tahunpajak."'");

                        $count_lainnya = DB::select("SELECT count(*) as jml FROM VW_TUNGGAKAN_SETMA a, VW_REF_SP2D b
                        WHERE a.JENIS='SETMA' AND REPLACE (a.KODEOBJEK,'.','') = b.NOP AND a.KODEOBJEK='$no_op' AND a.STATUS= 'BLM LUNAS' AND substr(PERIODE,'2','4') >= '".$tahunpajak."'");
                        $jml = $count_lainnya[0]->jml;
                        $result = [];
                        if(!empty($data_lainnya)){
                            foreach ($data_lainnya as $lainnya) {
                                $jenis_pajak = refJenisPajakSP2D($lainnya->kdjenispajak);
                                $periode = trim($lainnya->periode, 'B');
                                $tahun = substr($periode, 0, 4);
                                $bulan = substr($periode, 4, 6);
                                $nama = ucwords(strtolower($lainnya->nama_wp));
                                $nama_penomoran = "NOPD";
                                $no_penomoran = $lainnya->kodeobjek;
                                $list_bulan[substr($periode, 0, 4)][] = bulanShort(substr($periode, 4, 6));

                            }
                            if (!empty($list_bulan)) {
                                foreach ($list_bulan as $key => $value) {
                                    $result[] = [
                                        'tahun' => $key,
                                        'jml_bln' => count($value),
                                        'bulan' => implode(',', $value),
                                    ];
                                }

                            }else{
                                $result = null;
                            }

                            $ip = $request->ip();
                            DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'SP2D', $ip, 'api/chatBot/getinfo_jenis_pajak', 200]);
                        }else{
                            return response()->json([
                                'status' => false
                            ]);
                        }
                        return response()->json([
                            'status' => true,
                            'update' => $today,
                            'nama' => $nama,
                            'nopd' => $no_penomoran,
                            'jenis_pajak' => $jenis_pajak,
                            "data" => $result
                        ]);

                    }else{
                        $status = false;
                        $message = "id_jenis_tagihan tidak boleh kosong";
                    }
                }else{
                    $status = false;
                    $message = "id_jenis_pajak tidak boleh kosong";
                }
            }
        }catch(\Exception $e){
            return response()->json([
                'status' => false,
                "message" => $e->getMessage()
            ]);
        }
    }

    public function wa_blast_tagihan(Request $request){
        $user = $_SERVER['PHP_AUTH_USER'];
        $pass = $_SERVER['PHP_AUTH_PW'];
        $ip = $_SERVER['REMOTE_ADDR'];

        try{
            $check_auth = $this->checkAuthByIdJenisPajak($user,$pass,$request->id_jenis_pajak);
            if(empty($check_auth)){
                return response()->json([
                    'status' => false,
                    "message" => "username/password authorization salah",
                ]);
            }else{
                $today = date('d-m-Y');
                $today2 = date('Y-m-d');
                setlocale(LC_TIME, 'id_ID');
                \Carbon\Carbon::setLocale('id');
                $id_jenis_pajak = $request->id_jenis_pajak;//1-5
                $id_jenis_tagihan = $request->id_jenis_tagihan;
                $hari_tempo = $request->hari_tempo;
                $tipe_blast = 'TAGIHAN';

                if($id_jenis_pajak == 1){//PKB
                    $result = [];
                    // $data_user = DB::select(" SELECT nik_npwp_nokehakiman, nama, nohp FROM tbl_m_user
                    // WHERE nohp <> ' ' AND nik_npwp_nokehakiman NOT IN (SELECT nik from LOG_WA_BLAST WHERE trunc(TGL_BLAST) = TO_DATE('$today2','yyyy-mm-dd') AND TIPE_BLAST = '$tipe_blast' AND JENIS_PAJAK = 'PKB') AND ROWNUM <= 50");

                    // $data_user = DB::select(" SELECT nik_npwp_nokehakiman, nama, nohp FROM tbl_m_user
                    // WHERE nohp <> ' ' AND nik_npwp_nokehakiman NOT IN (SELECT nik from LOG_WA_BLAST WHERE trunc(TGL_BLAST) = TO_DATE('$today2','yyyy-mm-dd') AND TIPE_BLAST = '$tipe_blast' AND JENIS_PAJAK = 'PKB') AND ROWNUM <= 50");

                    $data_user = DB::select("SELECT a.nik_npwp_nokehakiman, a.nama, a.nohp, b.nomor_polisi, b.nik  FROM tbl_m_user a, VW_PKB_DJP@DBLINK_PKB b
                    WHERE a.nohp <> ' ' AND nik_npwp_nokehakiman NOT IN (SELECT NIK_NPWP_NOKEHAKIMAN from LOG_WA_BLAST WHERE trunc(TGL_BLAST) = TO_DATE('$today2','yyyy-mm-dd')
                    AND TIPE_BLAST = '$tipe_blast' AND JENIS_PAJAK = 'PKB') AND a.nik_npwp_nokehakiman = b.NIK
                    AND ROWNUM <= 50");

                    if(!empty($data_user)){
                        foreach ($data_user as $user) {
                            $nik_npwp_nokehakiman = $user->nik_npwp_nokehakiman;
                            $no_op = 'B'.$user->nomor_polisi;

                            //$data_pkb = $this->wrapperKendaraanByNik($nik_npwp_nokehakiman);
                            //$jml = count($data_pkb)-3;

                            //if(!empty($data_pkb)){
                                $result_tagihan = [];
                                //if($jml <= 10){
                                    //for ($i = 1; $i <= $jml; $i++){
                                        // $no_op = $data_pkb['kendaraan-'.$i]['nopol'];
                                        // $no_op_trim = str_replace(' ', '', $no_op);;
                                        //$no_op_trim = str_replace(' ', '', $no_op);
                                        $data_pkb_detail = $this->pkbDetail($no_op);
                                        $max_date = Carbon::now()->addDays($hari_tempo)->format('Y-m-d');
// dd($no_op);
                                        if(!empty($data_pkb_detail)){
                                            if($data_pkb_detail['data']['masa_pajak'] <> ""){
                                                $masa_pajak = Carbon::createFromFormat('Y-m-d', $this->konvert_tgl($data_pkb_detail['data']['masa_pajak']))->format('Y-m-d');
                                                if($masa_pajak < $max_date){
                                                    $result_tagihan[] = [
                                                        'nopol' => $no_op,
                                                        'jml_tagihan' => 'Rp. '.$data_pkb_detail['data']['tagihan_pajak']['total_tagihan'],
                                                        'tgl_tempo' => $data_pkb_detail['data']['masa_pajak']//jatuh tempo
                                                    ];
                                                }
                                            }
                                        }
                                    //}
                                // }else{
                                //     for ($i = 1; $i <= 10; $i++){
                                //         $no_op = $data_pkb['kendaraan-'.$i]['nopol'];
                                //         $no_op_trim = str_replace(' ', '', $no_op);;
                                //         $data_pkb_detail = $this->pkbDetail($no_op_trim);
                                //         $max_date = Carbon::now()->addDays($hari_tempo)->format('Y-m-d');

                                //         if(!empty($data_pkb_detail)){
                                //             $masa_pajak = Carbon::createFromFormat('Y-m-d H:i:s', $this->konvert_tgl($data_pkb_detail['data']['masa_pajak']))->format('Y-m-d');
                                //             if($masa_pajak == $max_date){
                                //                 $result_tagihan[] = [
                                //                     'nopol' => $no_op,
                                //                     'jml_tagihan' => 'Rp. '.$data_pkb_detail['data']['tagihan_pajak']['total_tagihan'],
                                //                     'tgl_tempo' => $data_pkb_detail['data']['masa_pajak']
                                //                 ];
                                //             }
                                //         }
                                //     }
                                // }
                            //}

                            if(!empty($result_tagihan)){
                                $result[] = [
                                    'nama' => ucwords(strtolower($user->nama)),
                                    'hp' => $user->nohp,
                                    'data' => $result_tagihan
                                ];
                            }

                            $ip = $request->ip();
                            DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'PKB-BLAST-TAGIHAN', $ip, 'api/chatBot/wa_blast_tagihan', 200]);

                            DB::insert('insert into LOG_WA_BLAST (TIPE_BLAST, TGL_BLAST, NIK_NPWP_NOKEHAKIMAN, NAMA, NOHP, JENIS_PAJAK) values (?, ?, ?, ?, ?, ?)', ['TAGIHAN', $today2, $nik_npwp_nokehakiman, ucwords(strtolower($user->nama)), $user->nohp, 'PKB']);

                        }
                        return response()->json([
                            'status' => true,
                            'update' => $today,
                            "data" => $result
                        ]);
                    }else{
                        return response()->json([
                            'status' => false
                        ]);
                    }

                }else if($id_jenis_pajak == 2){//PBB;
                    $result = [];
                    $data_user = DB::select("SELECT a.nik_npwp_nokehakiman, a.nama, a.nohp, b.nop  FROM tbl_m_user a, VW_REF_PBB b
                    WHERE a.nohp <> ' ' AND nik_npwp_nokehakiman NOT IN (SELECT NIK_NPWP_NOKEHAKIMAN from LOG_WA_BLAST WHERE trunc(TGL_BLAST) = TO_DATE('$today2','yyyy-mm-dd')
                    AND TIPE_BLAST = '$tipe_blast' AND JENIS_PAJAK = 'PBB')AND a.nik_npwp_nokehakiman = b.NO_KTP
                    AND ROWNUM <= 50");

                    if(!empty($data_user)){
                        foreach ($data_user as $user) {
                            $nik_npwp_nokehakiman = $user->nik_npwp_nokehakiman;
                            $result_tagihan = [];
                            $no_op = $user->nop;
                            $max_date = Carbon::now()->addDays($hari_tempo)->format('Y-m-d');

                            $data_pbb_detail = DB::select("SELECT * FROM C_PIUTANG_PBB WHERE (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) ='$no_op'  AND TOT_PIUTANG > 0 AND trunc(TGL_JATUH_TEMPO_SPPT) = TO_DATE('$max_date','yyyy-mm-dd') AND ROWNUM <= 10 ORDER BY TOT_PIUTANG DESC ");

                            if(!empty($data_pbb_detail)){
                                foreach ($data_pbb_detail as $pbb_detail) {
                                    $masa_pajak = Carbon::createFromFormat('Y-m-d H:i:s', $pbb_detail->tgl_jatuh_tempo_sppt)->format('d-m-Y');;
                                        $result_tagihan[] = [
                                            'tahun_pajak' => $pbb_detail->thn_pajak_sppt,
                                            'pokok' => 'Rp. '.$pbb_detail->pbb_yg_harus_dibayar_sppt,
                                            'sanksi' => 'Rp. '.$pbb_detail->denda,
                                            'total_tagihan' => 'Rp. '.$pbb_detail->tot_piutang,
                                            'tgl_tempo' => $masa_pajak
                                        ];
                                }
                            }

                            if(!empty($result_tagihan)){
                                $result[] = [
                                    'nama' => ucwords(strtolower($user->nama)),
                                    'hp' => $user->nohp,
                                    'data' => $result_tagihan
                                ];
                            }

                            $ip = $request->ip();
                            DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'PBB-BLAST-TAGIHAN', $ip, 'api/chatBot/wa_blast_tagihan', 200]);

                            DB::insert('insert into LOG_WA_BLAST (TIPE_BLAST, TGL_BLAST, NIK_NPWP_NOKEHAKIMAN, NAMA, NOHP, JENIS_PAJAK) values (?, ?, ?, ?, ?, ?)', ['TAGIHAN', $today2, $nik_npwp_nokehakiman, ucwords(strtolower($user->nama)), $user->nohp, 'PBB']);
                        }
                        return response()->json([
                            'status' => true,
                            'update' => $today,
                            "data" => $result
                        ]);
                    }else{
                        return response()->json([
                            'status' => false
                        ]);
                    }
                }else if($id_jenis_pajak == 3){//PAT
                    $result = [];
                    $data_user = DB::select("SELECT a.nik_npwp_nokehakiman, a.nama, a.nohp, b.nopd  FROM tbl_m_user a, VW_REF_PAT b
                    WHERE a.nohp <> ' ' AND nik_npwp_nokehakiman NOT IN (SELECT NIK_NPWP_NOKEHAKIMAN from LOG_WA_BLAST WHERE trunc(TGL_BLAST) = TO_DATE('$today2','yyyy-mm-dd')
                    AND TIPE_BLAST = '$tipe_blast' AND JENIS_PAJAK = 'PAT')AND a.nik_npwp_nokehakiman = b.NO_KTP
                    AND ROWNUM <= 50");

                    if(!empty($data_user)){
                        foreach ($data_user as $user) {
                            $nik_npwp_nokehakiman = $user->nik_npwp_nokehakiman;
                            $no_op = $user->nopd;
                            $result_tagihan = [];
                            $max_date = Carbon::now()->addDays($hari_tempo)->format('Y-m-d');

                            $data_pat_detail = DB::select("SELECT * FROM VW_BILL_PAT WHERE NOPD='$no_op' AND STATUS_BAYAR= 'BELUM DIBAYAR' AND ROWNUM <= 10  ORDER BY jumlah_bayar DESC ");
                            //AND trunc(TGL_JTH_TEMPO_BAYAR) = TO_DATE('$max_date','yyyy-mm-dd')
                            if(!empty($data_pat_detail)){
                                foreach ($data_pat_detail as $pat_detail) {
                                    $masa_pajak = Carbon::createFromFormat('Y-m-d H:i:s', $pat_detail->tgl_jth_tempo_bayar)->format('d-m-Y');;
                                    $result_tagihan[] = [
                                        'tahun_pajak' => $pat_detail->tahun_skpd,
                                        'pokok' => 'Rp. '.$pat_detail->pajak_terutang,
                                        'sanksi' => 'Rp. 0',
                                        'total_tagihan' => 'Rp. '.$pat_detail->jumlah_bayar,
                                        'nomor' => $pat_detail->nomor_skpd,
                                        'nama_penomoran' => 'No. SKPD',
                                        'tgl_tempo' => $masa_pajak,


                                    ];
                                }
                            }

                            if(!empty($result_tagihan)){
                                $result[] = [
                                    'nama' => ucwords(strtolower($user->nama)),
                                    'hp' => $user->nohp,
                                    'data' => $result_tagihan
                                ];
                            }

                            $ip = $request->ip();
                            DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'PAT-BLAST-TAGIHAN', $ip, 'api/chatBot/wa_blast_tagihan', 200]);

                            DB::insert('insert into LOG_WA_BLAST (TIPE_BLAST, TGL_BLAST, NIK_NPWP_NOKEHAKIMAN, NAMA, NOHP, JENIS_PAJAK) values (?, ?, ?, ?, ?, ?)', ['TAGIHAN', $today2, $nik_npwp_nokehakiman, ucwords(strtolower($user->nama)), $user->nohp, 'PAT']);
                        }
                        return response()->json([
                            'status' => true,
                            'update' => $today,
                            "data" => $result
                        ]);
                    }else{
                        return response()->json([
                            'status' => false
                        ]);
                    }
                }else if($id_jenis_pajak == 4){//REKLAME
                    $result = [];
                    $data_user = DB::select("SELECT a.nik_npwp_nokehakiman, a.nama, a.nohp, b.nopd  FROM tbl_m_user a, VW_REF_REKLAME_OBJ b
                    WHERE a.nohp <> ' ' AND nik_npwp_nokehakiman NOT IN (SELECT NIK_NPWP_NOKEHAKIMAN from LOG_WA_BLAST WHERE trunc(TGL_BLAST) = TO_DATE('$today2','yyyy-mm-dd')
                    AND TIPE_BLAST = '$tipe_blast' AND JENIS_PAJAK = 'REKLAME')AND
                    (a.nik_npwp_nokehakiman = b.NO_KTP OR a.nik_npwp_nokehakiman = b.NPWP_PUSAT)
                    AND ROWNUM <= 50");

                    if(!empty($data_user)){
                        foreach ($data_user as $user) {
                            $nik_npwp_nokehakiman = $user->nik_npwp_nokehakiman;

                            $result_tagihan = [];
                            $no_op = $user->nopd;
                            $max_date = Carbon::now()->addDays($hari_tempo)->format('Y-m-d');
                            $data_reklame_detail = DB::select("SELECT (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)+total_bayar) total_bayar, tambahan_denda, total_pajak,  (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)) bunga_tlb, pemilik, no_skpd, jenis_surat,batas_penyetoran, tgl_skpd FROM VW_BILL_REKLAME WHERE NOPD='$no_op' AND ROWNUM <= 10 AND STATUS_BAYAR = 'BELUM DIBAYAR' ORDER BY total_bayar DESC");

                            if(!empty($data_reklame_detail)){
                                foreach ($data_reklame_detail as $reklame_detail) {
                                    if(!empty($reklame_detail->tgl_skpd)){
                                        $masa_pajak = Carbon::createFromFormat('Y-m-d H:i:s', $reklame_detail->batas_penyetoran)->format('d-m-Y');;
                                        $tahun_skpd = Carbon::createFromFormat('Y-m-d H:i:s', $reklame_detail->tgl_skpd)->format('Y');

                                        $result_tagihan[] = [
                                            'tahun_pajak' => $tahun_skpd,
                                            'pokok' => 'Rp. '.$reklame_detail->total_pajak,
                                            'sanksi' => 'Rp. '.$reklame_detail->bunga_tlb,
                                            'total_tagihan' => 'Rp. '.$reklame_detail->total_bayar,
                                            'nomor' => $reklame_detail->no_skpd,
                                            'nama_penomoran' => 'No.'.$reklame_detail->jenis_surat,
                                            'tgl_tempo' => $masa_pajak,
                                        ];
                                    }

                                }
                            }

                            if(!empty($result_tagihan)){
                                $result[] = [
                                    'nama' => ucwords(strtolower($user->nama)),
                                    'hp' => $user->nohp,
                                    'data' => $result_tagihan
                                ];
                            }

                            $ip = $request->ip();
                            DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'REKLAME-BLAST-TAGIHAN', $ip, 'api/chatBot/wa_blast_tagihan', 200]);

                            DB::insert('insert into LOG_WA_BLAST (TIPE_BLAST, TGL_BLAST, NIK_NPWP_NOKEHAKIMAN, NAMA, NOHP, JENIS_PAJAK) values (?, ?, ?, ?, ?, ?)', ['TAGIHAN', $today2, $nik_npwp_nokehakiman, ucwords(strtolower($user->nama)), $user->nohp, 'REKLAME']);
                        }
                        return response()->json([
                            'status' => true,
                            'update' => $today,
                            "data" => $result
                        ]);
                    }else{
                        return response()->json([
                            'status' => false
                        ]);
                    }
                }else if($id_jenis_pajak == 5){//HIBURAN/HOTEL/RESTORAN/PARKIR
                    if($id_jenis_tagihan == 1){ //SKPD
                        $result = [];
                        $data_user = DB::select("SELECT a.nik_npwp_nokehakiman, a.nama, a.nohp, b.nop, b.kdjenispajak  FROM tbl_m_user a, VW_REF_SP2D b
                        WHERE a.nohp <> ' ' AND nik_npwp_nokehakiman NOT IN (SELECT NIK_NPWP_NOKEHAKIMAN from LOG_WA_BLAST WHERE trunc(TGL_BLAST) = TO_DATE('$today2','yyyy-mm-dd')
                        AND TIPE_BLAST = '$tipe_blast' AND JENIS_PAJAK = 'SP2D' AND JENIS_TAGIHAN = 'SKPD')AND
                        (a.nik_npwp_nokehakiman = b.NO_KTP OR a.nik_npwp_nokehakiman = b.NPWP_PUSAT)
                        AND ROWNUM <= 50");

                        if(!empty($data_user)){
                            foreach ($data_user as $user) {
                                $nik_npwp_nokehakiman = $user->nik_npwp_nokehakiman;
                                $result_tagihan = [];

                                $no_op = $user->nop;
                                $tahunpajak = date("Y")-3;
                                $data_lainnya_detail = DB::select("SELECT a.*, a.pokok+a.bunga+a.denda+a.kenaikan as total_tagihan FROM VW_BILL_SP2D a
                                WHERE (a.JENIS='STPD' OR a.JENIS='SKPD') AND REPLACE (a.KODEOBJEK,'.','')='$no_op' AND a.STATUS= 'BLM LUNAS' AND substr(PERIODE,'2','4') >= '".$tahunpajak."' AND ROWNUM <= 10 ORDER BY total_tagihan DESC");

                                $max_date = Carbon::now()->addDays($hari_tempo)->format('Y-m-d');

                                if(!empty($data_lainnya_detail)){
                                    foreach ($data_lainnya_detail as $lainnya_detail) {
                                        $periode = trim($lainnya_detail->periode, 'B');
                                        $tahun = substr($periode, 0, 4);
                                        $jenis_pajak = refJenisPajakSP2D($user->kdjenispajak);
                                        $total_tagihan = $lainnya_detail->pokok + $lainnya_detail->bunga + $lainnya_detail->denda + $lainnya_detail->kenaikan;
                                        $sanksi = $lainnya_detail->bunga + $lainnya_detail->denda + $lainnya_detail->kenaikan;
                                        $masa_pajak = Carbon::createFromFormat('Y-m-d H:i:s', $lainnya_detail->d_jatuh_tempo)->format('d-m-Y');;

                                        $result_tagihan[] = [
                                            'tahun_pajak' => $tahun,
                                            'jenis_pajak' => $jenis_pajak,
                                            'pokok' => 'Rp. '.$lainnya_detail->pokok,
                                            'sanksi' => 'Rp. '.$sanksi,
                                            'total_tagihan' => 'Rp. '.$total_tagihan,
                                            'nomor' => $lainnya_detail->i_skpd,
                                            'nama_penomoran' => 'No. SKPD',
                                            'tgl_tempo' => $masa_pajak,
                                        ];
                                    }
                                }


                                    if(!empty($result_tagihan)){
                                        $result[] = [
                                            'nama' => ucwords(strtolower($user->nama)),
                                            'hp' => $user->nohp,
                                            'data' => $result_tagihan
                                        ];
                                    }

                                    $ip = $request->ip();
                                    DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'SP2D-BLAST-TAGIHAN', $ip, 'api/chatBot/wa_blast_tagihan', 200]);

                                    DB::insert('insert into LOG_WA_BLAST (TIPE_BLAST, TGL_BLAST, NIK_NPWP_NOKEHAKIMAN, NAMA, NOHP, JENIS_PAJAK, JENIS_TAGIHAN) values (?, ?, ?, ?, ?, ?, ?)', ['TAGIHAN', $today2, $nik_npwp_nokehakiman, ucwords(strtolower($user->nama)), $user->nohp, 'SP2D', 'SKPD']);
                            }
                            return response()->json([
                                'status' => true,
                                'update' => $today,
                                "data" => $result
                            ]);
                        }else{
                            return response()->json([
                                'status' => false
                            ]);
                        }
                    }else if($id_jenis_tagihan == 2){ //SETMA
                        $result = [];
                        $data_user = DB::select("SELECT a.nik_npwp_nokehakiman, a.nama, a.nohp, b.nop, b.kdjenispajak  FROM tbl_m_user a, VW_REF_SP2D b
                        WHERE a.nohp <> ' ' AND nik_npwp_nokehakiman NOT IN (SELECT NIK_NPWP_NOKEHAKIMAN from LOG_WA_BLAST WHERE trunc(TGL_BLAST) = TO_DATE('$today2','yyyy-mm-dd')
                        AND TIPE_BLAST = '$tipe_blast' AND JENIS_PAJAK = 'SP2D' AND JENIS_TAGIHAN = 'SETMA')AND
                        (a.nik_npwp_nokehakiman = b.NO_KTP OR a.nik_npwp_nokehakiman = b.NPWP_PUSAT)
                        AND ROWNUM <= 50");

                        if(!empty($data_user)){
                            foreach ($data_user as $user) {
                                $nik_npwp_nokehakiman = $user->nik_npwp_nokehakiman;
                                $result_tagihan = [];
                                $no_op = $user->nop;

                                $tahunpajak = date("Y")-3;
                                $data_lainnya_detail = DB::select("SELECT a.*, a.pokok+a.bunga+a.denda+a.kenaikan as total_tagihan FROM VW_TUNGGAKAN_SETMA a
                                WHERE a.JENIS='SETMA' AND REPLACE (a.KODEOBJEK,'.','')='$no_op' AND a.STATUS= 'BLM LUNAS'  AND substr(PERIODE,'2','4') >= '".$tahunpajak."' AND ROWNUM <= 10  ORDER BY total_tagihan DESC");

                                $max_date = Carbon::now()->addDays($hari_tempo)->format('Y-m-d');

                                if(!empty($data_lainnya_detail)){
                                    foreach ($data_lainnya_detail as $lainnya_detail) {
                                        $masa_pajak = Carbon::createFromFormat('Y-m-d H:i:s', $lainnya_detail->d_jatuh_tempo)->format('d-m-Y');
                                        $jenis_pajak = refJenisPajakSP2D($user->kdjenispajak);
                                        $periode = trim($lainnya_detail->periode, 'B');
                                        $tahun = substr($periode, 0, 4);
                                        $list_bulan[substr($periode, 0, 4)][] = bulanShort(substr($periode, 4, 6));
                                    }
                                    if (!empty($list_bulan)) {
                                        foreach ($list_bulan as $key => $value) {
                                            $result_tagihan[] = [
                                                'tahun' => $key,
                                                'jml_bln' => count($value),
                                                'bulan' => implode(',', $value),
                                            ];
                                        }
                                    }else{
                                        $result_tagihan = null;
                                    }
                                }


                                if(!empty($result_tagihan)){
                                    $result[] = [
                                        'nama' => ucwords(strtolower($user->nama)),
                                        'hp' => $user->nohp,
                                        'data' => $result_tagihan
                                    ];
                                }

                                $ip = $request->ip();
                                DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'SP2D-BLAST-TAGIHAN', $ip, 'api/chatBot/wa_blast_tagihan', 200]);

                                DB::insert('insert into LOG_WA_BLAST (TIPE_BLAST, TGL_BLAST, NIK_NPWP_NOKEHAKIMAN, NAMA, NOHP, JENIS_PAJAK, JENIS_TAGIHAN) values (?, ?, ?, ?, ?, ?, ?)', ['TAGIHAN', $today2, $nik_npwp_nokehakiman, ucwords(strtolower($user->nama)), $user->nohp, 'SP2D', 'SETMA']);
                            }
                            return response()->json([
                                'status' => true,
                                'update' => $today,
                                "data" => $result
                            ]);
                        }else{
                            return response()->json([
                                'status' => false
                            ]);
                        }
                    }else{
                        $status = false;
                        $message = "id_jenis_tagihan tidak boleh kosong";
                    }
                }else{
                    $status = false;
                    $message = "id_jenis_pajak tidak boleh kosong";
                }
            }
        }catch(\Exception $e){
            return response()->json([
                'status' => false,
                "message" => $e->getMessage()
            ]);
        }
    }

    public function wa_blast_umum(Request $request){
        $user = $_SERVER['PHP_AUTH_USER'];
        $pass = $_SERVER['PHP_AUTH_PW'];
        $ip = $_SERVER['REMOTE_ADDR'];

        try{
            $check_auth = $this->checkAuthByIdJenisPajak($user,$pass,$request->id_jenis_pajak);
            $kode = $request->kode;
            if(empty($check_auth)){
                return response()->json([
                    'status' => false,
                    "message" => "username/password authorization salah",
                ]);
            }else if(empty($kode)){
                return response()->json([
                    'status' => false,
                    "message" => "kode harus diisi",
                ]);
            }else{
                $today = date('d-m-Y');

                $today2 = date('Y-m-d');
                setlocale(LC_TIME, 'id_ID');
                \Carbon\Carbon::setLocale('id');
                $id_jenis_pajak = $request->id_jenis_pajak;//1-5
                $tipe_blast = 'UMUM';


                $data_user = DB::select(" SELECT nik_npwp_nokehakiman, nama, nohp FROM tbl_m_user
                WHERE nohp <> ' ' AND nik_npwp_nokehakiman NOT IN (SELECT NIK_NPWP_NOKEHAKIMAN from LOG_WA_BLAST WHERE KODE = '$kode' AND TIPE_BLAST = '$tipe_blast')
                AND ROWNUM <= 100");

                $count = DB::select("SELECT count(*) as jml FROM tbl_m_user WHERE nohp <> ' ' AND nik_npwp_nokehakiman NOT IN (SELECT NIK_NPWP_NOKEHAKIMAN from LOG_WA_BLAST WHERE KODE = '$kode' AND TIPE_BLAST = '$tipe_blast') AND ROWNUM <= 100");
                $jml = $count[0]->jml;

                if($id_jenis_pajak == 1){//PKB
                    $result = [];
                    if(!empty($data_user)){
                        foreach ($data_user as $user) {
                            $nik_npwp_nokehakiman = $user->nik_npwp_nokehakiman;
                            $data_pkb = $this->wrapperKendaraanByNik($nik_npwp_nokehakiman);
                            $jml = count($data_pkb)-3;
                            if(!empty($data_pkb && $jml >=1)){
                                $result[] = [
                                    'nama' => ucwords(strtolower($user->nama)),
                                    'hp' => $user->nohp,
                                    'jenis_pajak' => 'PKB'
                                ];
                            }

                            $ip = $request->ip();
                            DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'PKB-BLAST-UMUM', $ip, 'api/chatBot/wa_blast_tagihan', 200]);

                            DB::insert('insert into LOG_WA_BLAST (TIPE_BLAST, TGL_BLAST, NIK_NPWP_NOKEHAKIMAN, NAMA, NOHP, JENIS_PAJAK, KODE) values (?, ?, ?, ?, ?, ?, ?)', ['UMUM', $today2, $nik_npwp_nokehakiman, ucwords(strtolower($user->nama)), $user->nohp, 'PKB', $kode]);
                        }
                        return response()->json([
                            'status' => true,
                            'update' => $today,
                            "data" => $result
                        ]);
                    }else{
                        return response()->json([
                            'status' => false
                        ]);
                    }
                }else if($id_jenis_pajak == 2){//PBB
                    $result = [];
                    if(!empty($data_user)){
                        foreach ($data_user as $user) {
                            $nik_npwp_nokehakiman = $user->nik_npwp_nokehakiman;
                            $data_pbb = DB::select("SELECT * FROM VW_REF_PBB a WHERE a.NO_KTP='$nik_npwp_nokehakiman'");
                            $count_pbb = DB::select("SELECT COUNT (*) as jml FROM VW_REF_PBB a WHERE a.NO_KTP='$nik_npwp_nokehakiman'");
                            $jml = $count_pbb[0]->jml;
                            if(!empty($data_pbb && $jml >=1)){
                                $result[] = [
                                    'nama' => ucwords(strtolower($user->nama)),
                                    'hp' => $user->nohp,
                                    'jenis_pajak' => 'PBB'
                                ];
                            }

                            $ip = $request->ip();
                            DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'PBB-BLAST-UMUM', $ip, 'api/chatBot/wa_blast_tagihan', 200]);

                            DB::insert('insert into LOG_WA_BLAST (TIPE_BLAST, TGL_BLAST, NIK_NPWP_NOKEHAKIMAN, NAMA, NOHP, JENIS_PAJAK, KODE) values (?, ?, ?, ?, ?, ?, ?)', ['UMUM', $today2, $nik_npwp_nokehakiman, ucwords(strtolower($user->nama)), $user->nohp, 'PBB', $kode]);
                        }
                        return response()->json([
                            'status' => true,
                            'update' => $today,
                            "data" => $result
                        ]);
                    }else{
                        return response()->json([
                            'status' => false
                        ]);
                    }


                }else if($id_jenis_pajak == 3){//PAT
                    $result = [];
                    if(!empty($data_user)){
                        foreach ($data_user as $user) {
                            $nik_npwp_nokehakiman = $user->nik_npwp_nokehakiman;
                            $data_pat = DB::select("SELECT * FROM VW_REF_PAT WHERE
                            NO_KTP='$nik_npwp_nokehakiman' OR NPWP_PUSAT='$nik_npwp_nokehakiman'");
                            $count_pat = DB::select("SELECT COUNT (*) as jml FROM VW_REF_PAT WHERE
                            NO_KTP='$nik_npwp_nokehakiman' OR NPWP_PUSAT='$nik_npwp_nokehakiman'");
                            $jml = $count_pat[0]->jml;
                            if(!empty($data_pat && $jml >=1)){
                                $result[] = [
                                    'nama' => ucwords(strtolower($user->nama)),
                                    'hp' => $user->nohp,
                                    'jenis_pajak' => 'PAT'
                                ];
                            }

                            $ip = $request->ip();
                            DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'PAT-BLAST-UMUM', $ip, 'api/chatBot/wa_blast_tagihan', 200]);

                            DB::insert('insert into LOG_WA_BLAST (TIPE_BLAST, TGL_BLAST, NIK_NPWP_NOKEHAKIMAN, NAMA, NOHP, JENIS_PAJAK, KODE) values (?, ?, ?, ?, ?, ?, ?)', ['UMUM', $today2, $nik_npwp_nokehakiman, ucwords(strtolower($user->nama)), $user->nohp, 'PAT', $kode]);
                        }
                        return response()->json([
                            'status' => true,
                            'update' => $today,
                            "data" => $result
                        ]);
                    }else{
                        return response()->json([
                            'status' => false
                        ]);
                    }
                }else if($id_jenis_pajak == 4){//REKLAME
                    $result = [];
                    if(!empty($data_user)){
                        foreach ($data_user as $user) {
                            $nik_npwp_nokehakiman = $user->nik_npwp_nokehakiman;
                            $data_reklame = DB::select("SELECT * FROM VW_REF_REKLAME_OBJ WHERE
                            NO_KTP='$nik_npwp_nokehakiman' OR NPWP_PUSAT='$nik_npwp_nokehakiman'");
                            $count_reklame = DB::select("SELECT COUNT (*) as jml FROM VW_REF_REKLAME_OBJ WHERE
                            NO_KTP='$nik_npwp_nokehakiman' OR NPWP_PUSAT='$nik_npwp_nokehakiman'");

                            $jml = $count_reklame[0]->jml;
                            if(!empty($data_reklame && $jml >=1)){
                                $result[] = [
                                    'nama' => ucwords(strtolower($user->nama)),
                                    'hp' => $user->nohp,
                                    'jenis_pajak' => 'REKLAME'
                                ];
                            }

                            $ip = $request->ip();
                            DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'REKLAME-BLAST-UMUM', $ip, 'api/chatBot/wa_blast_tagihan', 200]);

                            DB::insert('insert into LOG_WA_BLAST (TIPE_BLAST, TGL_BLAST, NIK_NPWP_NOKEHAKIMAN, NAMA, NOHP, JENIS_PAJAK, KODE) values (?, ?, ?, ?, ?, ?, ?)', ['UMUM', $today2, $nik_npwp_nokehakiman, ucwords(strtolower($user->nama)), $user->nohp, 'REKLAME', $kode]);
                        }
                        return response()->json([
                            'status' => true,
                            'update' => $today,
                            "data" => $result
                        ]);
                    }else{
                        return response()->json([
                            'status' => false
                        ]);
                    }
                }else if($id_jenis_pajak == 5){//HIBURAN/HOTEL/RESTORAN/PARKIR
                        $result = [];
                        if(!empty($data_user)){
                            foreach ($data_user as $user) {
                                $nik_npwp_nokehakiman = $user->nik_npwp_nokehakiman;
                                $data_pajak_lainnya = DB::select("SELECT * FROM VW_REF_SP2D WHERE
                                NO_KTP='$nik_npwp_nokehakiman' OR NPWP_PUSAT='$nik_npwp_nokehakiman'");
                                $count_pajak_lainnya = DB::select("SELECT COUNT (*) as jml FROM VW_REF_SP2D WHERE
                                NO_KTP='$nik_npwp_nokehakiman' OR NPWP_PUSAT='$nik_npwp_nokehakiman'");

                                $jml = $count_pajak_lainnya[0]->jml;
                                if(!empty($data_pajak_lainnya && $jml >=1)){
                                    $result[] = [
                                        'nama' => ucwords(strtolower($user->nama)),
                                        'hp' => $user->nohp,
                                        'jenis_pajak' => 'HIBURAN/HOTEL/RESTORAN/PARKIR'//jenis
                                    ];
                                }

                                $ip = $request->ip();
                                DB::insert('insert into WS_LOG_NIK_VERIFY@MFPD_LINK (USERID, PARAM, IP, KETERANGAN, RESULT) values (?, ?, ?, ?, ?)', [81, 'SP2D-BLAST-UMUM', $ip, 'api/chatBot/wa_blast_tagihan', 200]);

                                DB::insert('insert into LOG_WA_BLAST (TIPE_BLAST, TGL_BLAST, NIK_NPWP_NOKEHAKIMAN, NAMA, NOHP,JENIS_PAJAK, KODE) values (?, ?, ?, ?, ?, ?, ?)', ['UMUM', $today2, $nik_npwp_nokehakiman, ucwords(strtolower($user->nama)), $user->nohp, 'SP2D', $kode]);
                            }
                            return response()->json([
                                'status' => true,
                                'update' => $today,
                                "data" => $result
                            ]);
                        }else{
                            return response()->json([
                                'status' => false
                            ]);
                        }
                }else{
                    $status = false;
                    $message = "id_jenis_pajak tidak boleh kosong";
                }
            }
        }catch(\Exception $e){
            return response()->json([
                'status' => false,
                "message" => $e->getMessage()
            ]);
        }
    }

    function konvert_tgl($tanggal, $reverse = false){
        $bulan = ['JANUARI', 'PEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI', 'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOVEMBER', 'DESEMBER'];
        $exp = explode(' ', $tanggal);

        $tgl_formatted = array_search(strtoupper($exp[1]),array_values($bulan));
        return  $exp[2].'-'.($tgl_formatted+1).'-'.$exp[0];
    }


}
