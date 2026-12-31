<?php

namespace App\Http\Controllers\V2;

use App\Helpers\HCPHelper;
use App\Http\Controllers\Controller;
use App\Imports\CollectionImport;
use Illuminate\Http\Request;
use App\Model\CaraBayar;
use App\Model\MSurat;
use App\Model\DSurat;
use App\Model\Penerima;
use App\Model\Pemaraf;
use App\Model\Petugas;
use App\Model\PetugasRole;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\SuratHimbauan;
use App\Mail\SuratHimbauanSuban;
use Swift_SmtpTransport;
use Swift_Mailer;
//use DB, Log;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;



class SidataController extends Controller
{
    public function index(Request $request)
    {
        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
        $result = [];
        foreach ($carabayar as $key => $cara) {
            $result[$key] = $cara;
            // $result[$key]['child'] = [];
            foreach ($cara->child as $keychild => $child) {
                $result[$key]['child'][$keychild] = $child;
                $result[$key]['child'][$keychild]['petunjukbayar'] = $child->petunjukbayar;
            }
        }

        return response()->json(['data' => $result]);
    }

    function tgl_indo($tanggal, $reverse = false)
    {
        $bulan = array(1 =>   'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
        $exp = explode('-', $tanggal);

        if ($reverse) {
            return $exp[2] . ' ' . $bulan[(int)$exp[1]] . ' ' . $exp[0];
        }

        return $exp[0] . ' ' . $bulan[(int)$exp[1]] . ' ' . $exp[2];
    }

    public function cetak_himbauan(Request $request)
    {
        // Get kepala badan
        $kepala_role = PetugasRole::where('id', 1)->first();

        $kaunit_name = $request['kepala_up3d'];
        $kaunit_nip = $request['nip_kepala_up3d'];
        $kasubag_tu_name = $request['tu_up3d'];
        $kasubag_tu_nip = $request['nip_tu_up3d'];
        $kategori_surat_id = 3; // Himbauan 
        $kategori_surat = get_kategorisurat($kategori_surat_id)->keterangan_kategori;

        // Get data pembuat surat
        $pembuat_surat = Petugas::where('username', $request['petugas'])->first();
        $username_ttde = Petugas::where('nik', $request['nip_kepala_up3d'])->where('aktif', 1)->first();


        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $fileNm = "himbauan_" . $request['id_himbauan'] . ".pdf";
        $path = "$pajakonlinefiles/SURATKELUAR/$kaunit_nip/$kategori_surat/";

        $httpPath = "api/pdf/suratkeluar/$kaunit_nip/$kategori_surat/";
        if (!file_exists($path)) {
            if (!@mkdir($path, 0755, true)) {
                //$error = error_get_last();
                return response()->json([
                    "error" => true,
                    "status" => http_response_code(),
                    "message" => 'Tidak dapat membuat folder ' . $path //$error['message']
                ], http_response_code());
                die();
            };
        };
        if (isset($request['pdf']))
            file_put_contents($path . $fileNm, base64_decode($request['pdf']));

        // Insert to TTE table
        DB::beginTransaction();
        $msurat = new MSurat;
        $msurat->username_pembuat_surat = $request['petugas'];
        $msurat->nip_pembuat_surat = $request['petugas'];
        $msurat->kantorid = $request['kantorid'];
        $msurat->nomor_surat = $request['no_surat'];
        $msurat->tgl_surat = $request['tgl_surat'];
        $msurat->perihal_surat = $request['kriteria'];
        $msurat->tipe_penerima_id = 1; //Wajib Pajak
        $msurat->nip_ttde = $request['nip_kepala_up3d'];
        $msurat->nama_ttde = $request['kepala_up3d'];
        $msurat->username_ttde = $username_ttde->username;
        $msurat->jenis_pajakid = 1; // PKB
        $msurat->jabatan_ttde = $kepala_role->keterangan;
        $msurat->status_surat_id = 0; // Handler event observer update
        $msurat->posisi_ttd = 1;
        $msurat->bidangid = 0;
        $msurat->kategori_surat_id = $kategori_surat_id;
        $msurat->file_path = $path . $fileNm;
        $msurat->nama_file = $fileNm;
        $msurat->sumber = $request['sumber'];
        if ($msurat->save()) {
            $penerima = new Penerima;
            $penerima->m_surat_id = $msurat->m_surat_id;
            $penerima->nama_kepada = $request['nama_op'];
            $penerima->alamat_kepada = $request['alamat_op'];
            $penerima->save();

            $pemaraf = new Pemaraf;
            $pemaraf->m_surat_id = $msurat->m_surat_id;
            $pemaraf->nama_pemaraf = $request['tu_up3d'];
            $pemaraf->nip_pemaraf = $request['nip_tu_up3d'];
            $pemaraf->username_pemaraf = $request['nip_tu_up3d'];
            $pemaraf->save();

            $msurat->status_surat_id = 1; //Menunggu approval ka unit
            $msurat->save();

            DB::commit();
            return response()->json([
                "error" => false,
                "status" => http_response_code(),
                "message" => "Surat himbauan berhasil disimpan",
                "surat_id" => $msurat->m_surat_id,
                "pdf" => $httpPath . $fileNm
            ], http_response_code());
        } else {
            DB::rollback();
            //Log::info("cetak_pkb_skb log", array('data' => $data));
            unlink($path . $fileNm);

            return response()->json([
                "error" => true,
                "status" => http_response_code(),
                "message" => "Surat himbauan gagal disimpan"
            ], http_response_code());
        }
    }


    public function send_mail_himbauan(Request $request)
    {
        $data_kontent = [];
        $data_kontent =  array(
            'nopd'          => $request['nopd'],
            'nama_op'       => $request['nama_op'],
            'alamat_op'     => $request['alamat_op'],
            'status'        => $request['status_bayar'],
            'HTTP_LINK_DOC' => $request['HTTP_LINK_DOC'],
            'email_wp'      => $request['email_wp'],

        );
        
        $mail = Mail::to($request['email_wp'])->send(new SuratHimbauan($data_kontent));
        if (!$mail) {
            return response()->json([
                "error" => false,
                "status" => http_response_code(),
                "message" => "Surat himbauan sukses dikirim"
            ], http_response_code());
        } else {

            return response()->json([
                "error" => true,
                "status" => http_response_code(),
                "message" => "Surat himbauan gagal dikirim"
            ], http_response_code());


        }
    }

    public function send_mail_himbauan_suban(Request $request)
    {
       
        $data_kontent = [];
        $data_kontent =  array(
            'nopd'          => $request['nopd'],
            'nama_op'       => $request['nama_op'],
            'alamat_op'     => $request['alamat_op'],
            'status_bayar'  => $request['status_bayar'],
            'email_suban'   => $request['email_suban']

        );
        
        $mail = Mail::to($request['email_suban'])->send(new SuratHimbauanSuban($data_kontent));
        if (!$mail) {
            return response()->json([
                "error" => false,
                "status" => http_response_code(),
                "message" => "Surat himbauan sukses dikirim"
            ], http_response_code());
        } else {

            return response()->json([
                "error" => true,
                "status" => http_response_code(),
                "message" => "Surat himbauan gagal dikirim"
            ], http_response_code());


        }
    }

    function riwayat_surat(Request $request)
    {
        $suratID = $request['M_SURAT_ID'];
        $riwayat = DB::select("SELECT X.*, B.NAMA,
                    FLOOR((X.TGL_ORA - LAG(X.TGL_ORA) OVER (ORDER BY X.TGL_ORA))*60) AS DURASI 
                    FROM (
                        SELECT 'Draft dikirim' DESCR, A.TGL_REKAM TGL_ORA, 
                            TO_CHAR(A.TGL_REKAM, 'dd/mm/yyyy') TGL, A.NIP_PEMBUAT_SURAT NIP
                        FROM K_M_DATA_SURAT A
                        WHERE A.M_SURAT_ID = $suratID
                        UNION
                        SELECT 'Surat diparaf' DESCR, A.TGL_PARAF TGL_ORA, 
                            TO_CHAR(A.TGL_PARAF, 'dd/mm/yyyy') TGL, A.NIP_PEMARAF NIP
                        FROM K_SURAT_PEMARAF A
                        WHERE A.M_SURAT_ID = $suratID
                        /*UNION
                        SELECT 'Surat dikirim' DESCR, A.SENT_AT TGL_ORA, 
                            TO_CHAR(A.SENT_AT, 'dd/mm/yyyy') TGL, A.SENT_BY NIP
                        FROM PENDATAAN.SURAT_HIMBAUAN A
                        WHERE A.M_SURAT_ID = $suratID*/
                    ) X 
                    LEFT JOIN TBL_M_USER_PETUGAS B ON X.NIP = B.USERNAME");

        foreach ($riwayat as $k => $v) {
        };

        return response()->json([
            "error" => false,
            "status" => http_response_code(),
            "message" => "",
            "data" => $riwayat
        ], http_response_code());
    }

    function status_surat(Request $request)
    {
        $arrStr = $request['ARR_M_SURAT_ID'];
        $dtStatus = DB::select("SELECT A.M_SURAT_ID, C.NAMA_STATUS, A.STATUS_SURAT_ID
                        FROM K_M_DATA_SURAT A
                        LEFT JOIN K_REF_STATUS_SURAT_KELUAR C ON A.STATUS_SURAT_ID = C.STATUS_SURAT_ID
                        WHERE A.M_SURAT_ID IN $arrStr");

        return response()->json([
            "error" => false,
            "status" => http_response_code(),
            "message" => "",
            "data" => $dtStatus
        ], http_response_code());
    }


    function sendEmailWP(Request $request)
    {
    }

    function test()
    {
        print_r(exif_imagetype($_FILES['dok']['tmp_name']));
        die();

        print_r(array_diff(scandir('../../pajakonlinefiles/'), array('.', '..')));
        die();
        $path = "../temp/test/";
        if (!file_exists($path)) {
            @mkdir($path, 0755, true);
        };
        file_put_contents($path . 'test.txt', 'HALLO WORLD');
        //$file = fopen($path.'test.txt', 'w'); 
        //fwrite($file, 'HALLO WORLD');
        //fclose($file);
        return response()->json([
            "status" => true,
            "message" => "Succes",
            "files" => scandir($path)
        ], http_response_code());
    }
}
