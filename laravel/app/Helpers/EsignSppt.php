<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use DateTime;
use PDF;

class EsignSppt
{
   public function __construct($file, $nama_file, $nip_ttde = "123123123", $kategori_surat= "123123", $halaman_tte = "1")
    {
        // $user = Auth::User();

        $noktp = "3276051004840007";
        $passphrase = "Inf0rd4";

        // // Get petugas jabatan
        // $petugas = Petugas::where('username', $user->username)->first();

        $curl_fields = array(
            "file" => new \CurlFile($file, "application/pdf"),
            "nik" => $noktp,
            "passphrase" => $passphrase,
            "tampilan" => "visible",
            "image" => "false",
            "linkQR" => "https://bprd.jakarta.go.id/api/pdf/suratkeluar/$nip_ttde/$kategori_surat/$nama_file",
            "xAxis" => -50,
            "width" => 600,
            "height" => 100,
            "yAxis" => 60,
            "reason" => "Dokumen ditandatangani secara elektronik",
            "text" => "Dokumen ini telah ditanda tangani secara elektronik oleh:\n",
        );

        if(is_numeric($halaman_tte)) {
            $curl_fields["page"] = $halaman_tte;
        } else {
            $curl_fields["halaman"] = $halaman_tte;
        }

        $curl = curl_init();

        // $signApiURL = config('services.tte_bsre.url') ."/api/sign/pdf?nik=$user->noktp&passphrase=$passphrase&tampilan=$signConfig->tampilan&halaman=$signConfig->halaman&image=$signConfig->image&linkQR=$signConfig->linkQR&xAxis=$signConfig->xAxis&width=$signConfig->width&height=$signConfig->height&yAxis=$signConfig->yAxis&reason=$signConfig->reason&text=$signConfig->text";
        $signApiURL = config('services.tte_bsre.url') ."/api/sign/pdf";

        echo $signApiURL;

        curl_setopt_array($curl, array(
            CURLOPT_USERPWD => config('services.tte_bsre.username') .":" .config('services.tte_bsre.password'),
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

        if ($err) {
            $status = $err;
            echo "GGGg";
            dd($err);
        }
        else {
            $status = json_decode($response);
            if (isset($status->error)) {
               echo "Aaaa";
            } else if($http_status_code != '200') {
                echo "BBBB";
            } else {
                file_put_contents($file, $response);
                echo "Berhasil";
            }
        }
    }
}
