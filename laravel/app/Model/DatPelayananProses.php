<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DatPelayananProses extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_PELAYANAN_PROSES';

    public $timestamps = false;

    protected $primaryKey = 'id_pelayanan_proses';

    protected $guarded = [];

    public static function nextProsesBonbillsp2d($pelayanan, $id_pelayanan_proses = null)
    {
        $user = \Auth::User();
        $id = $pelayanan->ID_PELAYANAN;
        $jumlah_pelayanan = self::where('id_pelayanan', $id)->count();
        $proses_aktif = self::where([['id_pelayanan', '=', $id], ['status_aktif', '=', 1]])->first();

        // dd($proses_aktif);
        $waktu_awal  = date_create($proses_aktif->mulai);
        $waktu_akhir = date_create(date('Y-m-d H:i:s'));
        $durasi = self::hitung_durasi($waktu_awal, $waktu_akhir);
        $durasi_fix = $durasi['hari'] . " Hari " . $durasi['jam'] . ' Jam ' . $durasi['menit'] . ' Menit' ;
        \DB::setDateFormat('DD-MM-YYYY HH24:MI:SS');

        // Urutan 1
        $data = array(
            'status_aktif' => 0,
            'durasi' => $durasi_fix,
            'selesai' =>  $waktu_akhir,
        );

        self::whereRaw("urutan=1 AND id_pelayanan=$id")->update($data);

        // dd('TEs');

        // Urutan 2
        $data2 = array(
            'nip_petugas' => $user->nik_npwp_nokehakiman,
            'status_aktif' => 1,
            'mulai' => $waktu_akhir,
            'selesai' => $waktu_akhir,
            'durasi' => $durasi_fix,
            'id_status' => '90025001',
        );

        self::whereRaw("urutan=1 AND id_pelayanan=$id")->update($data);
        self::whereRaw("urutan=2 AND id_pelayanan=$id")->update($data2);

    }

    static function hitung_durasi($mulai, $selesai)
    {
        $diff    = date_diff($mulai, $selesai);

        $result = [
            'hari'  => $diff->d,
            'jam'   => $diff->h,
            'menit' => $diff->i
        ];

        return $result;
    }

    // public static function nextProsesBonbillsp2d($pelayanan, $id_pelayanan_proses = null)
    //     {
        
    //         $id = $pelayanan->id_pelayanan;
    //         $jumlah_pelayanan = self::where('id_pelayanan', $id)->count();
    //         $proses_aktif = $pelayanan->pelayananProsesAktif;
    //         $proses_aktif = self::where([['id_pelayanan', '=', $id], ['status_aktif', '=', 1]])->first();
    //         $waktu_awal  = date_create($proses_aktif->mulai);
    //         $waktu_akhir = date_create(date('Y-m-d H:i:s'));
    //         $durasi = self::hitung_durasi($waktu_awal, $waktu_akhir);
    //         \DB::setDateFormat('DD-MM-YYYY HH24:MI:SS');
    //         $datDokumen = DatDokumen::where('id_pelayanan_proses', $proses_aktif->id_pelayanan_proses)->orderBy('id_dokumen', 'DESC')->first();
    //         $refTemplate = RefTemplatePelayanan::whereRaw("id_jns_pelayanan_det=$proses_aktif->id_jenis_pelayanan_det and urutan=$proses_aktif->urutan")->first();
    //         $status_aktif = 0;

    //         $jabatan_ttd = '';
    //         $nip = '';
    //         $ket_plh = '';

    //         // UPDATE NIP TTD PLH
    //         if ($refTemplate->need_esign == 'Y' && !empty($datDokumen)) { //JIKA ESIGN TEMPLATE Y
    //             $nip_plh = \Auth::user()->getKaUnit($pelayanan->id_unit)->nip_plh;
    //             //JIKA PLH/PLT
    //             if ((\Auth::user()->can('plh') && $nip_plh == \Auth::user()->nip_pegawai) && \Auth::user()->kepalaUnit->nip <> $nip_plh) {
    //                 $jabatan_ttd = \Auth::user()->pegawai->nmjabatan;
    //                 $nip = \Auth::user()->getKaUnit($pelayanan->id_unit)->nip_plh;
    //                 $ket_plh = \Auth::user()->getKaUnit($pelayanan->id_unit)->nm_plh;
    //             } else if (\Auth::user()->getKaUnit($pelayanan->id_unit)->nip == \Auth::user()->kepalaUnit->nip) {
    //                 $jabatan_ttd = \Auth::user()->kepalaUnit->nmjabatan;
    //                 $nip = \Auth::user()->kepalaUnit->nip;
    //                 $ket_plh = '';
    //             }
    //         }

    //         $data_ttd = array(
    //             'nip_ttd' => $nip,
    //             'ket_ttd' => $ket_plh,
    //             'jabatan_ttd' =>  $jabatan_ttd,
    //         );

    //         self::whereRaw("status_aktif=1 AND id_pelayanan=$id")->update($data_ttd);
    //         if ($jumlah_pelayanan == $proses_aktif->urutan) {
                
    //             //UPDATE PELAYANAN AKTIF PROSES TERAKHIR
    //             $data = array(
    //                 'nip_petugas' => \Auth::user()->nip_pegawai,
    //                 'durasi' => $durasi['hari'] . " Hari " . $durasi['jam'] . ' Jam ' . $durasi['menit'] . ' Menit',
    //                 'selesai' => date('d-m-Y H:i:s'),
    //             );

    //             $data_pelayanan = array(
    //                 'id_status' => '90025005', //STATUS SELESAI
    //             );
                
    //             if ($refTemplate->need_esign == 'N') {
                
    //                 if ($refTemplate->need_approval == 'Y' && empty($proses_aktif->nip_petugas)) {
    //                     // UPDATE PROSES AKTIF SAJA
    //                     self::whereRaw("status_aktif=1 AND id_pelayanan=$id")->update(['nip_petugas' => \Auth::user()->nip_pegawai]);
    //                 } else {
    //                     self::whereRaw("status_aktif=1 AND id_pelayanan=$id")->update($data);
    //                     DatPelayanan::whereRaw("id_pelayanan=$id")->update($data_pelayanan);
    //                 }
    //             } else {
                    
    //                 if (!empty($datDokumen)) {
                    
    //                     //PAJAK LAIN
    //                     if (!empty($datDokumen->esign_nip)) {
    //                         self::whereRaw("status_aktif=1 AND id_pelayanan=$id")->update($data);
    //                         DatPelayanan::whereRaw("id_pelayanan=$id")->update($data_pelayanan);
    //                     } else if ($refTemplate->need_approval == 'Y') {
    //                         self::whereRaw("status_aktif=1 AND id_pelayanan=$id")->update(['nip_petugas' => \Auth::user()->nip_pegawai]);
    //                     }
                        
    //                 } else {
    //                     //UPDATE PROSES NIP PETUGAS JIKA ESIGN Y DAN KETIKA BUAT BARU TAHAP AKHIR
    //                     if ($refTemplate->need_approval == 'Y' && empty($proses_aktif->nip_petugas)) {
    //                         self::whereRaw("status_aktif=1 AND id_pelayanan=$id")->update(['nip_petugas' => \Auth::user()->nip_pegawai]);
                        
    //                     }else {
    //                         self::whereRaw("status_aktif=1 AND id_pelayanan=$id")->update($data);
    //                         DatPelayanan::whereRaw("id_pelayanan=$id")->update($data_pelayanan);
    //                     }
    //                 }
    //             }
            
    //         } else {

    //             //UPDATE PELAYANAN AKTIF
    //             if ($refTemplate->need_esign == 'Y' && empty($datDokumen)) {
    //                 $status_aktif = 1;
    //             }
    //             $data = array(
    //                 'nip_petugas' => \Auth::user()->nip_pegawai,
    //                 'status_aktif' => $status_aktif,
    //                 'durasi' => $durasi['hari'] . " Hari " . $durasi['jam'] . ' Jam ' . $durasi['menit'] . ' Menit',
    //                 'selesai' => date('d-m-Y H:i:s'),
    //             );

    //             //UPDATE PROSES SELANJUTNYA
    //             $data2 = array(
    //                 'status_aktif' => 1,
    //                 'mulai' => date('d-m-Y H:i:s'),
    //             );

            

    //             $urutan = $proses_aktif->urutan + 1;
    //             $template = RefTemplatePelayanan::whereRaw("id_jns_pelayanan_det=$proses_aktif->id_jenis_pelayanan_det and urutan=$proses_aktif->urutan")->first();
    //             if ($template) {
    //                 if ($template->yes) {
    //                     $urutan = $template->yes;
    //                 }
    //             }

    //             //UPDATE PROSES DENGAN KONDISI NEED ESIGN
    //             if ($template->need_esign == 'N') {
    //                 if ($template->need_approval == 'Y' && empty($proses_aktif->nip_petugas)) {

    //                     // UPDATE PROSES AKTIF SAJA
    //                     self::whereRaw("status_aktif=1 AND id_pelayanan=$id")->update(['nip_petugas' => \Auth::user()->nip_pegawai]);
    //                 } else {
    //                     // UPDATE PROSES SELANJUTNYA TANPA APPROVAL
    //                     self::whereRaw("status_aktif=1 AND id_pelayanan=$id")->update($data);
    //                     self::whereRaw("urutan=$urutan AND id_pelayanan=$id")->update($data2);
    //                 }
    //             } else {

    //                 if ($datDokumen) { //JIKA ESIGN Y DAN PREVIEW DOKUMEN SUDAH ADA

    //                     if ($template->need_approval == 'Y' && $template->need_esign == 'Y' && empty($proses_aktif->selesai) && empty($datDokumen->esign_nip)) {
    //                         //UPDATE SETELAH APPROVAL
    //                         self::whereRaw("status_aktif=1 AND id_pelayanan=$id")->update(['nip_petugas' => \Auth::user()->nip_pegawai]);
    //                     } else if ($template->need_esign == 'Y' && !empty($datDokumen->esign_nip)) {
    //                         //UPDATE SETELAH TTE
    //                         self::whereRaw("status_aktif=1 AND id_pelayanan=$id")->update($data);
    //                         self::whereRaw("urutan=$urutan AND id_pelayanan=$id")->update($data2);
    //                     } else if ($template->need_esign == 'Y' && $datDokumen->esign_status == 'N') {
    //                         self::whereRaw("status_aktif=1 AND id_pelayanan=$id")->update($data);
    //                         self::whereRaw("urutan=$urutan AND id_pelayanan=$id")->update($data2);
    //                     } else if ($template->need_approval == 'Y' && !empty($proses_aktif->nip_petugas)) {
    //                         //UPDATE PROSES SELANJUTNYA DENGAN STATUS APPROVAL
    //                         self::whereRaw("status_aktif=1 AND id_pelayanan=$id")->update($data);
    //                         self::whereRaw("urutan=$urutan AND id_pelayanan=$id")->update($data2);
    //                     }

                        
    //                 } else { //JIKA REF SETTING ESIGN MANUAL Y, APPROVAL Y

    //                     self::whereRaw("status_aktif=1 AND id_pelayanan=$id")->update(['nip_petugas' => \Auth::user()->nip_pegawai]);
                        
    //                 }
    //             }
    //         }

    //         self::updateStatus($pelayanan->id_pelayanan);
    //     }

        
}