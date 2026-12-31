<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Ixudra\Curl\Facades\Curl;

class VirtualAccountHelper {

    public static function generateUrl($path){
        return config('services.virtual_account.url').'/v1/'.$path;
    }

    public static function getAuthorization(){
        return 'Basic '.config('services.virtual_account.auth');
    }

    private static function _validateCreateBilling($billing){
        $rules = [
            'jeniswp' => ['required', ],
        ];
        $validator = Validator::make($request->all(['jeniswp']), $rules);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 200);
        }

    }

    public static function generateVaNumber($bank, $userId){
        $bankList = [
            "DKI" => "990111000000000000000",
        ];

        $noVa = '';
        if (isset($bankList[$bank])){
            $noVa = $bankList[$bank];
        }
        $noVa = substr($noVa, 0, -strlen($userId)) . $userId;

        return $noVa;
    }

    /**
     * Create Billing Virtual Account
     * $billing = [
            "nama_bank" => "DKI",
            "tanggal_request" => "2020-12-22",
            "user_id" => 289092,
            "total_amount" => 289092,
            "data_billing" => [
                [
                    "kode_payment" => "1000",
                    "kode_billing" => "3171031006002158502019",
                    "kd_jenis_pajak" => "04",
                    "nama_jenis_pajak" => "PAT",
                    "tanggal_jatuh_tempo" => "2021-01-22",
                    "nominal" => 289092,
                    "nop" => "317103100600215850",
                    "tahun_pajak" => "2019",
                    "no_skpd" => ""
                ]
            ]
        ]
     */
    public static function createBilling($billing = []){
        $response = [
            'error' => true,
            'response' => "Gagal Buat Billing",
        ];

        try {
            $result = Curl::to(self::generateUrl('create-billing'))
                ->withHeaders([
                    'Authorization' => self::getAuthorization(),
                    'Expect' => '',
                ])
                ->withData($billing)
                ->returnResponseObject()
                ->withOption('SSL_VERIFYHOST', false)
                ->asJson()
                ->post();

                $response = self::parseResponse($result, $response);

        } catch (\Exception $e) {
            Log::error('Create Billing Virtual Account ' , [$e->getMessage()]);
            $response['response'] = $e->getMessage();
        }

        return $response;
    }

    /**
     * Melihat History Virtual Account User
     * $user = [
            "nama_bank" => "DKI",
            "user_id" => 1,
            "no_va" => "990111000000000000001"
        ]
     */
    public static function getHistory($user = []){
        $response = [
            'error' => true,
            'response' => "Gagal Melihat History",
        ];

        try {
            $result = Curl::to(self::generateUrl('get-history-va'))
                ->withHeaders([
                    'Authorization' => self::getAuthorization(),
                    'Expect' => '',
                ])
                ->withData($user)
                ->returnResponseObject()
                ->withOption('SSL_VERIFYHOST', false)
                ->asJson()
                ->post();

                $response = self::parseResponse($result, $response);

        } catch (\Exception $e) {
            Log::error('Get History Virtual Account ' , [$e->getMessage()]);
            $response['response'] = $e->getMessage();
        }

        return $response;
    }

    /**
     * Get Detail Virtual Account
     * $id = [
            "id_dat_va" => 1,
        ]
     */
    public static function getDetail($id = []){
         $response = [
            'error' => true,
            'response' => "Gagal Get Detail",
        ];

        try {
            $result = Curl::to(self::generateUrl('get-history-va-detail'))
                ->withHeaders([
                    'Authorization' => self::getAuthorization(),
                    'Expect' => '',
                ])
                ->withData($id)
                ->returnResponseObject()
                ->withOption('SSL_VERIFYHOST', false)
                ->asJson()
                ->post();

                $response = self::parseResponse($result, $response);

        } catch (\Exception $e) {
            Log::error('Get Detail Virtual Account ' , [$e->getMessage()]);
            $response['response'] = $e->getMessage();
        }

        return $response;
    }

    public static function parseResponse($result, $response){
        if (in_array($result->status, [200, 201])) {
            if ($result->content){
                if ($result->content->response_code == '00'){
                    $response['error'] = false;
                }
                $response['content'] = $result->content;
                $response['response'] = $result->content->desc_code;
            }
        }

        return $response;
    }

    /**
     * Estimasi Masa Berlaku Virtual Account
     * $listTagihan List<Array> harus berisi kolom jatuhTempo dengan format tanggal 'Y-m-d'
     * $resultFormat String format result yang diinginkan default 'Y-m-d'
     *
     * ex: estimasiMasaBerlaku([
     *  [ 'jatuhTempo' => '2022-08-12' ],
     * ], 'd F Y')
     */
    public static function estimasiMasaBerlaku($listTagihan = [], $resultFormat = 'Y-m-d'){
        $maxDate = collect($listTagihan)->max('jatuhTempo');
        if ($maxDate == null){
            $maxDate = date('Y-m-d');
        }

        return Carbon::createFromFormat('Y-m-d', $maxDate)->addDays(config('bprd.virtual_account_expiry_after'))->format($resultFormat);
    }

    /**
     * format Tanggal Indonesia 2022-07-26 ke 26 Juli 2022
     *
     * $tanggal string Date / Datetime ie: 2022-07-26, 2022-07-26 11:05:20
     */
    public static function formatTanggalIndo($tanggal){
        $bulan = bulan();
        $kelebihan = substr($tanggal, 10, strlen($tanggal));
        $tanggal = substr($tanggal, 0 , 10);
        $exp = explode('-', $tanggal);
        return $exp[2] . ' ' . $bulan[ (int)$exp[1] ] . ' ' . $exp[0].$kelebihan;
    }


    public static function cancelBilling($billing = []){
        // $response = [
        //     'error' => true,
        //     'response' => "Gagal Cancel Billing",
        // ];

        try {
            $result = Curl::to(self::generateUrl('cancel-billing'))
                ->withHeaders([
                    'Authorization' => self::getAuthorization(),
                    'Expect' => '',
                ])
                ->withData($billing)
                ->returnResponseObject()
                ->withOption('SSL_VERIFYHOST', false)
                ->asJson()
                ->post();

                $response = self::parseResponse($result, $response);

        } catch (\Exception $e) {
            Log::error('Cancel Billing Virtual Account ' , [$e->getMessage()]);
            $response['response'] = $e->getMessage();
        }

        return $response;
    }

}

