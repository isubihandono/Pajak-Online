<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class MyHelper{
    public static function removeCurrency($currency, $thousandSeparator = '.'){
        return str_replace($thousandSeparator, '', $currency);
    }

    /**
     * $nop Input NOP tanpa titik
     *
     * return nop dengan titik
     */
    public static function formatNopSp2dLama($nop){
        if (empty($nop) || $nop == null || $nop == 'null' || strlen($nop) > 13 || strlen($nop) < 13){
            return $nop;
        }
        $pattern = '%%%.%%.%%.%%.%%%%';
        return vsprintf(str_replace('%', '%s', $pattern), str_split($nop));
    }

    /**
     * $nop NOP dengan titik
     *
     * return NOP tanpa titik
     */
    public static function formatNopCoretax($nop){
        return str_replace('.', '', $nop);
    }

    public static function generateUppd($unitkerja) {
        $remove_kota = explode('Kota Administrasi', $unitkerja);
        return str_replace('UPPPD', 'UNIT PELAYANAN PEMUNGUTAN PAJAK DAERAH', strtoupper($remove_kota[0]));
    }

    public static function checkFileIsset($url) {
        $local_storage = file_exists(url('/images/WP/data-pna/'.$url));
        if (file_exists(url('/images/WP/data-pna/'.$url))) {
            $status_file = url('/images/WP/data-pna/'.$url);
        }else{
            $file_check = DB::table('K_M_DATA_SURAT')->where('nama_file', $url)->first();
            $status_file = 'HCP';
            if (!empty($file_check)) {
                $status_file = $file_check->file_path;
            }

        }

        return $status_file;
    }

    public static function decodeId($value)
    {
        try {
            return hex2bin(substr($value, 20));
        } catch (\Throwable $th) {
            abort(404);
        }
    }


    public static function generateRandomString($length = 10, $type = 'normal')
    {
        if ($type === 'normal') {
            $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        } else {
            $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        }
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }
}
