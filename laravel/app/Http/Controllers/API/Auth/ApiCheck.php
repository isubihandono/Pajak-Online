<?php

namespace App\Http\Controllers\API\Auth;

use Ixudra\Curl\Facades\Curl;

trait ApiCheck
{
    protected function checkNIK($id)
    {
        $response = Curl::to('http://10.15.90.192:8000/api/getnik/' . $id)
            ->get();
        $response = json_decode($response);
        $valid = isset($response->nama_lgkp) ? true : false;
        if (!$valid) {
            $data['status'] = false;
            $data['message'] = 'Data tidak ditemukan!';
        } else {
            $data = [
                'status' => true,
                'data' => [
                    'nama' => $response->nama_lgkp,
                    'alamat' => $response->alamat,
                    'provinsi' => 'DKI JAKARTA',
                    'kabkot' => $response->kab_kota,
                    'kecamatan' => $response->kecamatan,
                    'kelurahan' => $response->kelurahan,
                    'kdpos' => $response->kode_pos,
                    'rt' => $response->no_rt,
                    'rw' => $response->no_rw,
                ]

            ];
        }
        return $data;
    }

    protected function checkNPWP($id)
    {
        $response = Curl::to('http://10.15.90.192:8000/api/getnpwp/' . $id)
            ->get();

        $response = json_decode($response);

        $valid = isset($response->NAMA) ? true : false;
        if (!$valid) {
            $data['status'] = false;
            $data['message'] = 'Data tidak ditemukan!';
        } else {
            $data = [
                'status' => true,
                'data' => [
                    'nama' => $response->NAMA,
                    'jeniswp' => $response->JENIS_WP,
                    'alamat' => $response->ALAMAT,
                    'provinsi' => $response->PROVINSI,
                    'kabkot' => $response->KABKOT,
                    'kecamatan' => $response->KECAMATAN,
                    'kelurahan' => $response->KELURAHAN,
                ]
            ];
        }
        return $data;
    }
}
