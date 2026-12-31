<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Exception;

class CariSpptGagal extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'esppt:gagal {unit : Unit yang akan di proses} {tahun? : Tahun esppt yang akan digenerate default tahun berjalan}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cari Esppt yang tidak terproses ke db';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $unit = $this->argument('unit');
        $tahun = $this->argument('tahun');

        if (!$tahun) {
            $tahun = date('Y');
        }

        $result = "Proses Gagal. Silahkan cek log laravel";

        // $query = "select spt.kd_kelurahan, spt.tarif, mce.versi_cetak, spt.nop FROM PBB.SPPT@DBLINK_PBBMONITOR spt
        // LEFT JOIN TBL_REF_KANTOR trk ON trk.KD_DATI2 = spt.KD_DATI2 AND trk.KD_KECAMATAN = spt.KD_KECAMATAN
        // JOIN (SELECT UNiT_id, THN_PAJAK, KD_KELUrahan, tarif, max(versi_cetakan)  AS versi_cetak FROM M_CETAK_ESPPT mce  GROUP BY UNiT_id, THN_PAJAK, KD_KELUrahan, tarif) mce ON
        // trk.ID = mce.UNIT_Id AND mce.THN_PAJAK = spt.THN_PAJAK_SPPT AND spt.tarif = mce.tarif and
        // spt.kd_kelurahan = mce.kd_kelurahan
        // WHERE trk.ID = :unit_id AND spt.THN_PAJAK_SPPT = :thn_pajak AND spt.NOP NOT IN (SELECT NOP FROM (
        // SELECT NOP, THN_PAJAK, MAX(VERSI_CETAKAN) AS cetakan FROM (
        // SELECT NOP, THN_PAJAK , VERSI_CETAKAN FROM D_CETAK_ESPPT WHERE UNIT_ID = :unit_id AND THN_PAJAK  = :thn_pajak GROUP BY NOP, THN_PAJAK , VERSI_CETAKAN
        // UNION ALL
        // SELECT NOP, THN_PAJAK , VERSI_CETAKAN FROM D_GAGAL_CETAK_ESPPT WHERE UNIT_ID = :unit_id AND THN_PAJAK = :thn_pajak GROUP BY NOP, THN_PAJAK , VERSI_CETAKAN )
        // GROUP BY NOP, THN_PAJAK)) and rownum <= 5000";

        // $query = "select spt.kd_kelurahan, spt.tarif, mce.versi_cetak, spt.KD_PROPINSI || spt.KD_DATI2 || spt.KD_KECAMATAN || spt.KD_KELURAHAN || spt.KD_BLOK || spt.NO_URUT || spt.KD_JNS_OP NOP
        // FROM PBB.SPPT_CETAK_MASSAL@DBLINK_PBBMONITOR spt
        //     LEFT JOIN TBL_REF_KANTOR trk ON trk.KD_DATI2 = spt.KD_DATI2 AND trk.KD_KECAMATAN = spt.KD_KECAMATAN
        //     JOIN (SELECT UNiT_id, THN_PAJAK, KD_KELUrahan, tarif, max(versi_cetakan)  AS versi_cetak FROM M_CETAK_ESPPT mce  GROUP BY UNiT_id, THN_PAJAK, KD_KELUrahan, tarif) mce ON
        //     trk.ID = mce.UNIT_Id AND mce.THN_PAJAK = spt.THN_PAJAK_SPPT AND spt.tarif = mce.tarif and
        //     spt.kd_kelurahan = mce.kd_kelurahan
        //     WHERE trk.ID = :unit_id AND spt.THN_PAJAK_SPPT = :thn_pajak AND spt.KD_PROPINSI || spt.KD_DATI2 || spt.KD_KECAMATAN || spt.KD_KELURAHAN || spt.KD_BLOK || spt.NO_URUT || spt.KD_JNS_OP NOT IN (SELECT NOP FROM (
        //     SELECT NOP, THN_PAJAK, MAX(VERSI_CETAKAN) AS cetakan FROM (
        //     SELECT NOP, THN_PAJAK , VERSI_CETAKAN FROM D_CETAK_ESPPT WHERE UNIT_ID = :unit_id AND THN_PAJAK  = :thn_pajak GROUP BY NOP, THN_PAJAK , VERSI_CETAKAN
        //     UNION ALL
        //     SELECT NOP, THN_PAJAK , VERSI_CETAKAN FROM D_GAGAL_CETAK_ESPPT  WHERE UNIT_ID = :unit_id AND THN_PAJAK = :thn_pajak GROUP BY NOP, THN_PAJAK , VERSI_CETAKAN )
        //     GROUP BY NOP, THN_PAJAK)) and rownum <= 5000";

        $query = "select spt.kd_kelurahan, spt.tarif, mce.versi_cetak, spt.KD_PROPINSI || spt.KD_DATI2 || spt.KD_KECAMATAN || spt.KD_KELURAHAN || spt.KD_BLOK || spt.NO_URUT || spt.KD_JNS_OP NOP
        FROM PBB.SPPT_CETAK_MASSAL@DBLINK_PBBMONITOR spt
            LEFT JOIN TBL_REF_KANTOR trk ON trk.KD_DATI2 = spt.KD_DATI2 AND trk.KD_KECAMATAN = spt.KD_KECAMATAN
            JOIN (SELECT UNiT_id, THN_PAJAK, KD_KELUrahan, tarif, max(versi_cetakan)  AS versi_cetak FROM M_CETAK_ESPPT mce  GROUP BY UNiT_id, THN_PAJAK, KD_KELUrahan, tarif) mce ON
            trk.ID = mce.UNIT_Id AND mce.THN_PAJAK = spt.THN_PAJAK_SPPT AND spt.tarif = mce.tarif and
            spt.kd_kelurahan = mce.kd_kelurahan
            WHERE trk.ID = :unit_id AND spt.THN_PAJAK_SPPT = :thn_pajak AND spt.KD_PROPINSI || spt.KD_DATI2 || spt.KD_KECAMATAN || spt.KD_KELURAHAN || spt.KD_BLOK || spt.NO_URUT || spt.KD_JNS_OP || mce.versi_cetak
            NOT IN (
            SELECT NOP||cetakan FROM (
            SELECT NOP, THN_PAJAK, MAX(VERSI_CETAKAN) AS cetakan FROM (
            SELECT NOP, THN_PAJAK , max(VERSI_CETAKAN) VERSI_CETAKAN FROM D_CETAK_ESPPT WHERE UNIT_ID = :unit_id AND THN_PAJAK  = :thn_pajak GROUP BY NOP, THN_PAJAK , VERSI_CETAKAN
            UNION ALL
            SELECT NOP, THN_PAJAK , max(VERSI_CETAKAN) FROM D_GAGAL_CETAK_ESPPT  WHERE UNIT_ID = :unit_id AND THN_PAJAK = :thn_pajak GROUP BY NOP, THN_PAJAK , VERSI_CETAKAN )
            GROUP BY NOP, THN_PAJAK)
            ) and rownum <= 5000";

        $listTidakTerproses = DB::SELECT($query, ['unit_id' => $unit,'thn_pajak' => $tahun]);

        try {
            $jumlahYangTidakTerproses = count($listTidakTerproses) ;

            if ($jumlahYangTidakTerproses > 0){
                $bulkData = [];
                $listNOP = [];
                foreach ($listTidakTerproses as $data) {
                    $bulkData[] = [
                        'unit_id' => $unit,
                        'thn_pajak' => $tahun,
                        'kd_kelurahan' => $data->kd_kelurahan,
                        'tarif' => $data->tarif,
                        'versi_cetakan' => $data->versi_cetak,
                        'nop' => $data->nop,
                        'insert_date' => date('Y-m-d H:i:s'),
                        'reason' => 'gagal generate pdf',
                    ];
                    $listNOP[] = $data->nop;
                }

                DB::table('d_gagal_cetak_esppt')->insert($bulkData);
            }

            $result = "Proses ".$jumlahYangTidakTerproses." Esppt Berhasil.";
            Log::info($result, [implode($listNOP)]);
        } catch (Exception $ex) {
            Log::error("gagal insert esppt tidak terproses", [$ex]);
        }

        echo $result."\n";
    }
}
