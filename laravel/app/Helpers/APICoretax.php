<?php

namespace App\Helpers;

use Exception;
use Ixudra\Curl\Facades\Curl;
use Illuminate\Support\Facades\Log;

class APICoretax {

    public static function login()
    {
        $username = 'admin';
        $password = 'password';
        $device = 'web';

        $curl = curl_init();
        $payload = json_encode(
            array(
                "username" => $username,
                "password" => $password,
                "device_name" => $device
            )
        );

        curl_setopt_array($curl, array(
            CURLOPT_URL => config('services.api_coretax').'/api/v1/login',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json"
            )
        ));
        $response = curl_exec($curl);
        $http_status_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            return [
                'status' => false,
                'message' => $err
            ];
        } else {
            $response_berhasil = json_decode($response, true);

            if($response_berhasil['status'] == 'User login successfully.') {
                return [
                    'status' => true,
                    'message' => $response_berhasil['data']
                ];
            }
        }
        return [
            'status' => false,
            'message' => 'Gagal Login'
        ];
    }

    public static function notif($nip_petugas_notif, $berkas_notif, $url_notif, $url_plh_notif, $nopelayanan, $menu_notif, $id_unit_notif)
    {
        $berhasil_login = self::login();
        $auth = 'Authorization:Bearer '.$berhasil_login['message'];

        $curl = curl_init();
        $payload = json_encode(
            array(
                "nip" => [
                    $nip_petugas_notif
                ],
                "title" => $berkas_notif,
                "url" => $url_notif,
                "url_plh" => $url_plh_notif,
                "no_referensi" => $nopelayanan,
                "menu" => $menu_notif,
                "id_unit" => $id_unit_notif,
            )
        );

        curl_setopt_array($curl, array(
            CURLOPT_URL => config('services.api_coretax').'/api/v1/notif',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                $auth
            )
        ));
        $response = curl_exec($curl);
        $http_status_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            return [
                'status' => false,
                'message' => $err
            ];
        } else {
            $response_berhasil = json_decode($response, true);

            if($response_berhasil['status'] == true) {
                return [
                    'status' => true,
                    'message' => $response_berhasil['data']
                ];
            }
        }
        return [
            'status' => false,
            'message' => 'Gagal Kirim Notifikasi'
        ];
    }
}
