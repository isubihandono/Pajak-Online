<?php

namespace App\Http\Controllers\API;

use App\Helpers\HCPHelper;
use App\Http\Controllers\Controller;
use App\Model\DPelayananReklame;
use Illuminate\Http\Request;
use App\Model\Petugas;
use App\Model\MSurat;
use App\Model\Penerima;
use App\Model\Pemaraf;
use App\Model\DSurat;
use App\Model\MasterPelayanan;
use App\Model\LogEmail;
use DB, File;
use Exception;
use Illuminate\Support\Facades\Log;
use App\Model\MPermohonanPelayanan;
use App\Model\RefJenisPelayananCT;
use App\Mail\SKPBBSend;
use Illuminate\Support\Facades\Mail;

class SendEmailPBB extends Controller
{
    public function send_email_pbb(Request $request){
        $permohonan = MPermohonanPelayanan::where('nopel_sync', $request->get('nopel'))->first();
        // dd($request->get('nopel')); 
        // dd($permohonan);
        if(empty($permohonan)){
            $nopel = $request->get('nopel');
            $email_user = DB::select("SELECT  A.NOPEL_PBB, 
            A.NTPD,
            C.SSPD_INPUT,
            (CASE WHEN SSPD_INPUT = 'WP' THEN D.NAMA ELSE E.NAMA END) NAMA_USER,
            (CASE WHEN SSPD_INPUT = 'WP' THEN D.ALAMATEMAIL ELSE E.ALAMATEMAIL END) EMAIL_USER
            FROM    BPHTB_TBL_EBPHTB_PELAYANAN_PBB_MAPPING A
            INNER JOIN BPHTB_TBL_DAT_OBJEK_BPHTB B 
                  ON B.NTPD = A.NTPD
            INNER JOIN TMP_DAT_SSPD_BPHTB C 
                  ON C.ID_NOPD = B.ID_NOPD
            LEFT JOIN TBL_M_USER D
                  ON D.NIK_NPWP_NOKEHAKIMAN = C.NIK_WP
            LEFT JOIN TBL_M_USER_PPAT E
                  ON E.NIK = C.NIK_PPAT
            WHERE   A.NOPEL_PBB = '$nopel'");

            $surat = MSurat::where('nopel_sync', $nopel)->first();
            if(!empty($surat)){
                $jnspermohonan = 'SK Mutasi PBB';
                $nama_dokumen_sk = $surat->nama_file;
                $path_dokumen_sk1 = str_replace('/pajakonlinefiles','',$surat->file_path);
                $path_dokumen_sk = str_replace($nama_dokumen_sk, '', $path_dokumen_sk1);
                $m_permohonan_id = $surat->m_surat_id;
                $no_pelayanan = $surat->nopel_sync;
                try {
                    Mail::to($email_user[0]->email_user)->send(new SKPBBSend($nopel, $jnspermohonan, $nama_dokumen_sk, $path_dokumen_sk, $m_permohonan_id, $no_pelayanan, $email_user[0]->email_user));
                    $logEmail = new LogEmail();
                    $logEmail->id_jenis_pajak = 0;
                    $logEmail->keterangan = 'SK Mutasi PBB Email Berhasil Dikirim';
                    $logEmail->email = $email_user[0]->email_user;
                    $logEmail->status = 200;
                    $logEmail->id_jenis_pelayanan = 0;
                    $logEmail->id_pelayanan = '';
                    $logEmail->no_pelayanan = $no_pelayanan;
                    $logEmail->save();
                    
                    return response()->json([
                        "error" => false,
                        "status" => http_response_code(),
                        "message" => "Berhasil Mengirim Email",
                    ], http_response_code());
                } catch (\Exception $e) {
                    $logEmail = new LogEmail();
                    $logEmail->id_jenis_pajak = 0;
                    $logEmail->keterangan = 'SK Mutasi PBB Email Gagal Dikirim';
                    $logEmail->email = $email_user[0]->email_user;
                    $logEmail->status = 400;
                    $logEmail->id_jenis_pelayanan = 0;
                    $logEmail->id_pelayanan = '';
                    $logEmail->message = $e->getMessage();
                    $logEmail->no_pelayanan = $no_pelayanan;
                    $logEmail->save();

                    return response()->json([
                        "error" => true,
                        "status" => http_response_code(),
                        "message" => "Gagal Mengirim Email",
                    ], http_response_code());
                }
                // return response()->json([
                    //     "error" => true,
                    //     "status" => http_response_code(),
                    //     "message" => "Nopel Tidak Ditemukan",
                    // ], http_response_code());
            } else {
                return response()->json([
                    "error" => true,
                    "status" => http_response_code(),
                    "message" => "Gagal Mengirim Email",
                ], http_response_code());
            }
        } else {
            if($permohonan->jenis_user == 'PPAT'){
                $wajibPajak = DB::table('tbl_m_user_ppat')->where('userid', $permohonan->user_id_ppat)->first();
            } else {
                $wajibPajak = DB::table('tbl_m_user')->where('userid', $permohonan->m_user_id)->first();
            }
            $jpermohonan = RefJenisPelayananCT::where('id_jns_pelayanan', $permohonan->id_jenis_pelayanan)->first();
            $jnspermohonan = $jpermohonan->nama;
            $path_dokumen_sk = str_replace('/pajakonlinefiles','', $permohonan->path_dokumen_sk);
            $nama_dokumen_sk = $permohonan->nama_dokumen_sk;
            $m_permohonan_id = $permohonan->m_permohonan_id;
            $no_pelayanan = $permohonan->no_pelayanan;

            try {
                Mail::to($wajibPajak->alamatemail)->send(new SKPBBSend($request->nopel, $jnspermohonan, $nama_dokumen_sk, $path_dokumen_sk, $m_permohonan_id, $no_pelayanan, $wajibPajak->alamatemail));
                $logEmail = new LogEmail();
                $logEmail->id_jenis_pajak = $permohonan->id_jenis_pajak;
                $logEmail->keterangan = 'Email Berhasil Dikirim';
                $logEmail->email = $wajibPajak->alamatemail;
                $logEmail->status = 200;
                $logEmail->id_jenis_pelayanan = $permohonan->id_jenis_pelayanan;
                $logEmail->id_pelayanan = $m_permohonan_id;
                $logEmail->no_pelayanan = $no_pelayanan;
                $logEmail->save();
                return response()->json([
                    "error" => false,
                    "status" => http_response_code(),
                    "message" => "Berhasil Mengirim Email",
                ], http_response_code());
                
            } catch (\Exception $e) {
                $logEmail = new LogEmail();
                $logEmail->id_jenis_pajak = $permohonan->id_jenis_pajak;
                $logEmail->keterangan = 'Email Gagal Dikirim';
                $logEmail->email = $wajibPajak->alamatemail;
                $logEmail->status = 400;
                $logEmail->id_jenis_pelayanan = $permohonan->id_jenis_pelayanan;
                $logEmail->message = $e->getMessage();
                $logEmail->id_pelayanan = $m_permohonan_id;
                $logEmail->no_pelayanan = $no_pelayanan;
                $logEmail->save();
                return response()->json([
                    "error" => true,
                    "status" => http_response_code(),
                    "message" => "Gagal Mengirim Email",
                ], http_response_code());
            }
        }

    }
}
