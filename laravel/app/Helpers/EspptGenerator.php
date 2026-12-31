<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use DateTime;
use Illuminate\Support\Facades\Log;
use PDF, Exception;

class EspptGenerator
{

    public function __construct($nop, $thn_pajak, $cetakan, $isQrisActive = true, $detail, $tagihan)
    {
         $dataQR = [
            'nop' => $nop,
            'thn_pajak' => $thn_pajak
        ];

        $QRLinkDownloadInformation = url("/esppt/download_information/") .'/' .encrypt($dataQR);

        if ($detail && $tagihan){
            $data = $detail;
            $data->tgl_jatuh_tempo_sppt = formatTanggalWithTz($data->tgl_jatuh_tempo_sppt);
            $data->tgl_terbit_sppt = formatTanggalWithTz($data->tgl_terbit_sppt);
            $validasi = $tagihan;
        } else {
            $data=DB::selectOne( "SELECT * FROM VW_REF_SAL_SPPT_PBB WHERE NOP='$nop' AND THN_PAJAK_SPPT='$thn_pajak'");

            if (!$data) throw new Exception("Data Tidak Ditemukan.");

            // $validasi = DB::select("
            //         SELECT (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) AS NOP, THN_PAJAK_SPPT,
            //         PBB_YG_HARUS_DIBAYAR_SPPT, TGL_LAST_BAYAR, CASE WHEN PBB_YG_HARUS_DIBAYAR_SPPT = 0 THEN 'LUNAS' ELSE DECODE(STATUS_PEMBAYARAN_SPPT, '1', 'LUNAS', 'BELUM LUNAS') END AS STATUS_PEMBAYARAN from SYNONYM_V_BIG_BOOK_SPPT
            //         WHERE (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) = ? AND STATUS_PEMBAYARAN_SPPT != 2
            //         ORDER BY THN_PAJAK_SPPT DESC",
            //         [$nop]
            //     );

            $validasi = DB::select("SELECT (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) AS NOP, THN_PAJAK_SPPT,
            PBB_YG_HARUS_DIBAYAR_SPPT, TGL_LAST_BAYAR, CASE WHEN PBB_YG_HARUS_DIBAYAR_SPPT = 0 THEN 'LUNAS' WHEN PIUTANG_POKOK <= 0 THEN 'LUNAS' ELSE 'BELUM LUNAS' END AS STATUS_PEMBAYARAN  from SYNONYM_V_BIG_BOOK_SPPT
            WHERE (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) = ? AND PIUTANG_POKOK > 0 AND STATUS_PEMBAYARAN_SPPT != 2
            ORDER BY THN_PAJAK_SPPT DESC", [$nop]);


        }

        $isQrisActive = self::cek_tunggakan_tahun_berjalan($validasi, $thn_pajak);

        $qrisResponse = null;
        if ($isQrisActive){

            $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$nop;$thn_pajak' ORDER BY CREATED_DT DESC");
            $adminFee = config('bprd.bayar.qris.adminfee');
            $limitQris = config('bprd.bayar.qris.limit');
            //dd($qrisData);
            // Set jam jatuh tempo ke 23:59
            // $data->qr_tgl_jatuh_tempo = (new DateTime($data->tgl_jatuh_tempo_sppt))->setTime('23', '59', '59');
            // $data->qr_tgl_jatuh_tempo = (new DateTime('2023-10-01'))->setTime('23', '59', '59');
            //set jatuh tempo sesuai keringanan 10%, kebijakan 2023
            $data->qr_tgl_jatuh_tempo = (new DateTime('2023-06-30'))->setTime('23', '59', '59');

            //$data->tgl_jatuh_tempo_sppt = (new DateTime('2020-03-08'))->setTime('23', '59', '59');

            $data->isJatuhTempo = $data->qr_tgl_jatuh_tempo < new DateTime();
            $qrExpiry =  custom_date_diff(new DateTime(), $data->qr_tgl_jatuh_tempo, 'minutes');

            if($data->isJatuhTempo == false && ($data->pbb_yg_harus_dibayar_sppt+$adminFee) <= $limitQris && $data->pbb_yg_harus_dibayar_sppt > 0) {
                try {
                    if(count($qrisData) > 0) {

                        $qrisResponse = json_decode($qrisData[0]->qris_result, true);

                        // Retry to get newer QR when bit 39 response != sukses
                        //jika $qrisResponse tidak memiliki response key 39, maka akan call api qris
                        //jika $qrisResponse dengan key 39 tidak sama dengan 00 & 13, maka akan call api qris
                        if (!array_key_exists("39", $qrisResponse) || ($qrisResponse["39"] != "00" && $qrisResponse["39"] != "13")) {
                            $qrisResponse = getQris('913304', '100085', $nop, $qrExpiry, "esppt", $thn_pajak);
                        }
                    } else if(count($qrisData) < 1) {
                        $qrisResponse = getQris('913304', '100085', $nop, $qrExpiry, "esppt", $thn_pajak);
                        //retry jika qris response belum ada di DB (TBL_M_QRIS) dan RC = 68
                        if (array_key_exists("39", $qrisResponse) && ($qrisResponse["39"] == "68")) {
                            throw new Exception("Gagal Generate Qris");
                        }
                    }

                    if (array_key_exists("39", $qrisResponse) && ($qrisResponse["39"] == '13' || $qrisResponse["39"] == '68')) {
                        $isQrisActive = false;
                    }else if(!array_key_exists("39", $qrisResponse) ||  $qrisResponse["39"] != "00") {
                        throw new Exception("Gagal Generate Qris");
                    }

                } catch (Exception $th) {
                    throw new Exception("Gagal Generate Qris");
                }

            } else {
                $isQrisActive = false;
            }
        }

        $data->isShowPage4 = $isQrisActive;

        $data->tgl_jatuh_tempo_sppt_formatted = $this->tgl_indo($data->tgl_jatuh_tempo_sppt, true);
        $data->tgl_terbit_sppt_formatted = $this->tgl_indo($data->tgl_terbit_sppt, true);

        $tanggalCetak = ucwords(strtolower($this->tgl_indo(date('d-m-Y'))));

        $pergub = true;

        // TODO: Remove for eSPPT 2021
        $pdf = PDF::loadView('wp.pbb.blangko_new', compact('data', 'QRLinkDownloadInformation', 'qrisResponse', 'validasi', 'tanggalCetak', 'pergub' ),[],[
            'title' => 'ESPPT_PBB',
            'format' => [210, 215]
        ]);

        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $filename = "ESPPT_" .$nop. "_" .$thn_pajak. "_".$cetakan.".pdf";
        $destination = $pajakonlinefiles.'/esppt/' .$filename;

        //$pdf->stream($destination);
        $pdf->save($destination);
    }

    private function tgl_indo($tanggal, $reverse = false){
        $bulan = array (1 =>   'JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI', 'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOVEMBER', 'DESEMBER');
        $tanggal = substr($tanggal, 0 , 10);
        $exp = explode('-', $tanggal);

        if ($reverse){
            return $exp[2] . ' ' . $bulan[ (int)$exp[1] ] . ' ' . $exp[0];
        }

        return $exp[0] . ' ' . $bulan[ (int)$exp[1] ] . ' ' . $exp[2];
    }

    public static function cek_tunggakan_tahun_berjalan($validasi, $thn_pajak) {
        $resp = true;
        $tahun_berjalan = getTahunBerjalan();
        if ($thn_pajak != $tahun_berjalan) {
            return false;
        }
        if (count($validasi) > 0) {
            if  ($validasi[0]->thn_pajak_sppt != $tahun_berjalan) {
                $resp = false;
            }
        }else if (empty($validasi)){
            $resp = false;
        }

        return $resp;
    }

}
