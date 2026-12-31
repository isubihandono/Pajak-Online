<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Lava;

class DatSubjek extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_SUBJEK';

    public $timestamps = false;

    protected $primaryKey = 'id_npwpd';

    protected $guarded = [];

    public function jenisIdentitas()
    {
        return $this->hasOne(\App\Models\RefParam::class, 'id_param', 'id_kategori');
    }
    public function subjekPribadi()
    {
        return $this->hasOne(\App\Model\DatSubjekPribadi::class, 'id_npwpd', 'id_npwpd');
    }
    public function subjekBadan()
    {
        return $this->hasOne(\App\Model\DatSubjekBadan::class, 'id_npwpd', 'id_npwpd');
    }
    public function getKategoriAttribute()
    {
        return RefParam::where('id_param', $this->subjekBadan->kategori)->first();
    }
    public function getstatusPusatCabangAttribute()
    {
        return RefParam::where('id_param', $this->subjekBadan->status_pusat_cabang)->first();
    }
    public function getbentukBadanAttribute()
    {
        return RefParam::where('id_param', $this->subjekBadan->bentuk_badan)->first();
    }
    public function getpermodalanKepemilikanAttribute()
    {
        return RefParam::where('id_param', $this->subjekBadan->permodalan_kepemilikan)->first();
    }

    public static function rekapPenetapanPerjenisPajak($id)
    {
        // $result = DB::table('ref_jenis_pajak as P')->selectRaw("P.ID_JENIS_PAJAK, NAMA_PAJAK, (select COUNT(*) from dat_ketetapan where id_npwpd= $id AND ID_JENIS_PAJAK = P.ID_JENIS_PAJAK) AS JUMLAH")
        //     ->orderBy('P.id_jenis_pajak', 'ASC')->get();
        $result = DB::table('dat_ketetapan as a')
            ->join('ref_jenis_pajak as p', 'p.id_jenis_pajak', '=', 'a.id_jenis_pajak', 'left')
            ->selectRaw("p.id_jenis_pajak, p.nama_pajak, sum(1) as jumlah")
            ->where('a.id_npwpd', $id)
            ->groupByRaw('p.id_jenis_pajak, p.nama_pajak')
            ->orderBy('p.id_jenis_pajak', 'ASC')
            ->get();

        return $result;
    }

    public static function rekapPelayananPerjenisPajak($id)
    {
        $result = DB::table('dat_pelayanan as a')
            ->join('ref_jenis_pajak as p', 'p.id_jenis_pajak', '=', 'a.id_jenis_pajak', 'left')
            ->selectRaw("p.id_jenis_pajak, p.nama_pajak, sum(1) as jumlah")
            ->where('a.id_npwpd', $id)
            ->groupByRaw('p.id_jenis_pajak, p.nama_pajak')
            ->orderBy('p.id_jenis_pajak', 'ASC')
            ->get();
        return $result;
    }

    public static function rekapPembayaranPerjenisPajak($id)
    {
        $result = DB::table('dat_pembayaran as a')
            ->join('ref_jenis_pajak as p', 'p.id_jenis_pajak', '=', 'a.id_jenis_pajak', 'left')
            ->selectRaw("p.id_jenis_pajak, p.nama_pajak, sum(1) as jumlah")
            ->where('a.id_npwpd', $id)
            ->groupByRaw('p.id_jenis_pajak, p.nama_pajak')
            ->orderBy('p.id_jenis_pajak', 'ASC')
            ->get();
        return $result;
    }

    public static function rekapObjek($id)
    {
        // $result = DB::table('ref_jenis_pajak as P')->selectRaw("P.ID_JENIS_PAJAK, NAMA_PAJAK, (select COUNT(*) from dat_objek where id_npwpd= $id AND ID_JNS_PAJAK = P.ID_JENIS_PAJAK) AS JUMLAH")
        //     ->orderBy('P.id_jenis_pajak', 'ASC')->get();
        $result = DB::table('dat_objek as a')
            ->join('ref_jenis_pajak as p', 'p.id_jenis_pajak', '=', 'a.id_jns_pajak', 'left')
            ->selectRaw("p.id_jenis_pajak, p.nama_pajak, sum(1) as jumlah, 0 DALAM_PROSES, 0 SELESAI_PROSES")
            ->where('a.id_npwpd', $id)
            ->groupByRaw('p.id_jenis_pajak, p.nama_pajak')
            ->orderBy('p.id_jenis_pajak', 'ASC')
            ->get();
        return $result;
    }

    public static function rekapPenagihanPerjenisPajak($id, $scenario = null)
    {

        if ($scenario) {
            $result = DB::table('dat_penagihan as a')
                ->join('dat_ketetapan as k', 'a.id_ketetapan', '=', 'k.id_ketetapan', 'left')
                ->join('ref_jenis_pajak as p', 'p.id_jenis_pajak', '=', 'k.id_jenis_pajak', 'left')
                ->selectRaw("p.id_jenis_pajak, p.nama_pajak")
                ->where('k.id_npwpd', $id)->count();
        } else {
            $result = DB::table('dat_penagihan as a')
                ->join('dat_ketetapan as k', 'a.id_ketetapan', '=', 'k.id_ketetapan', 'left')
                ->join('ref_jenis_pajak as p', 'p.id_jenis_pajak', '=', 'k.id_jenis_pajak', 'left')
                ->selectRaw("p.id_jenis_pajak, p.nama_pajak, sum(1) as jumlah")
                ->where('k.id_npwpd', $id)
                ->groupByRaw('p.id_jenis_pajak, p.nama_pajak')
                ->orderBy('p.id_jenis_pajak', 'ASC')
                ->get();
        }
        return $result;
    }

    public static function rekapPemeriksaanPerjenisPajak($id, $scenario = null)
    {
        if ($scenario) {
            $result = DB::table('dat_pemeriksaan as d')
                ->join('dat_objek_pemeriksa as a', 'a.id_pemeriksaan', '=', 'd.id_pemeriksaan', 'left')
                ->join('dat_objek as o', 'a.id_nopd', '=', 'o.id_nopd', 'left')
                ->join('ref_jenis_pajak as p', 'p.id_jenis_pajak', '=', 'd.id_jenis_pajak', 'left')
                ->selectRaw("p.id_jenis_pajak, p.nama_pajak")
                ->where('o.id_npwpd', $id)
                ->count();
        } else {
            $result = DB::table('dat_pemeriksaan as d')
                ->join('dat_objek_pemeriksa as a', 'a.id_pemeriksaan', '=', 'd.id_pemeriksaan', 'left')
                ->join('dat_objek as o', 'o.id_nopd', '=', 'a.id_nopd', 'left')
                ->join('ref_jenis_pajak as p', 'p.id_jenis_pajak', '=', 'd.id_jenis_pajak', 'left')
                ->selectRaw("p.id_jenis_pajak, p.nama_pajak, sum(1) as jumlah")
                ->where('o.id_npwpd', $id)
                ->groupByRaw('p.id_jenis_pajak, p.nama_pajak')
                ->orderBy('p.id_jenis_pajak', 'ASC')
                ->get();
        }

        return $result;
    }

    public static function rekapPelayananPerproses($id)
    {
        $result = DB::select("SELECT P.ID_JENIS_PAJAK,P.NAMA_PAJAK,SUM(1)JUMLAH,SUM(DALAM_PROSES) DALAM_PROSES,SUM(SELESAI_PROSES) SELESAI_PROSES
        FROM
            ( 
                SELECT ID_JENIS_PAJAK,
                (CASE WHEN SELESAI IS NULL THEN 1 ELSE 0 END) DALAM_PROSES, 
                (CASE WHEN SELESAI IS NOT NULL THEN 1 ELSE 0 END) SELESAI_PROSES
                FROM
                (
                    -- PELAYANAN
                    SELECT A.ID_JENIS_PAJAK,(SELECT SELESAI FROM DAT_PELAYANAN_PROSES WHERE ID_PELAYANAN=A.ID_PELAYANAN ORDER BY URUTAN DESC fetch first 1 rows only) SELESAI
                    FROM DAT_PELAYANAN A WHERE A.ID_NPWPD = $id
                    
                ) X
            ) Z 
        LEFT JOIN REF_JENIS_PAJAK P ON P.ID_JENIS_PAJAK = Z.ID_JENIS_PAJAK
        GROUP BY P.ID_JENIS_PAJAK,P.NAMA_PAJAK ORDER BY P.ID_JENIS_PAJAK ASC");
        return $result;
    }

    public static function rekapPemeriksaanPerproses($id)
    {
        $result = DB::select("SELECT P.ID_JENIS_PAJAK,P.NAMA_PAJAK,SUM(1)JUMLAH,SUM(DALAM_PROSES) DALAM_PROSES,SUM(SELESAI_PROSES) SELESAI_PROSES
        FROM
            ( 
                SELECT ID_JENIS_PAJAK,
                (CASE WHEN SELESAI IS NULL THEN 1 ELSE 0 END) DALAM_PROSES, 
                (CASE WHEN SELESAI IS NOT NULL THEN 1 ELSE 0 END) SELESAI_PROSES
                FROM
                (
                --PEMERIKSAAN
                    SELECT A.ID_JENIS_PAJAK,(SELECT SELESAI FROM DAT_PEMERIKSAAN_PROSES WHERE ID_PEMERIKSAAN=A.ID_PEMERIKSAAN ORDER BY URUTAN DESC fetch first 1 rows only) SELESAI
                    FROM DAT_PEMERIKSAAN A
                        LEFT JOIN DAT_OBJEK_PEMERIKSA C ON C.ID_PEMERIKSAAN=A.ID_PEMERIKSAAN
                        LEFT JOIN DAT_OBJEK B ON B.ID_NOPD=C.ID_NOPD WHERE B.ID_NPWPD=$id
                    
                ) X
            ) Z 
        LEFT JOIN REF_JENIS_PAJAK P ON P.ID_JENIS_PAJAK = Z.ID_JENIS_PAJAK
        GROUP BY P.ID_JENIS_PAJAK,P.NAMA_PAJAK ORDER BY P.ID_JENIS_PAJAK ASC");
        return $result;
    }

    public static function rekapPenagihanPerproses($id)
    {
        $result = DB::select("SELECT P.ID_JENIS_PAJAK,P.NAMA_PAJAK,SUM(1)JUMLAH,SUM(DALAM_PROSES) DALAM_PROSES,SUM(SELESAI_PROSES) SELESAI_PROSES
        FROM
            ( 
                SELECT ID_JENIS_PAJAK,
                (CASE WHEN SELESAI IS NULL THEN 1 ELSE 0 END) DALAM_PROSES, 
                (CASE WHEN SELESAI IS NOT NULL THEN 1 ELSE 0 END) SELESAI_PROSES
                FROM
                (
                --PENAGIHAN
                    SELECT A.ID_JENIS_PAJAK,(SELECT SELESAI FROM DAT_PENAGIHAN_PROSES WHERE ID_PENAGIHAN=A.ID_PENAGIHAN ORDER BY URUTAN DESC fetch first 1 rows only) SELESAI
                    FROM DAT_PENAGIHAN A
                        LEFT JOIN DAT_KETETAPAN B ON B.ID_KETETAPAN=A.ID_KETETAPAN WHERE B.ID_NPWPD=$id
                ) X
            ) Z 
        LEFT JOIN REF_JENIS_PAJAK P ON P.ID_JENIS_PAJAK = Z.ID_JENIS_PAJAK
        GROUP BY P.ID_JENIS_PAJAK,P.NAMA_PAJAK ORDER BY P.ID_JENIS_PAJAK ASC");
        return $result;
    }

    public static function rekapPenetapanPerproses($id)
    {
        $result = DB::select("SELECT P.ID_JENIS_PAJAK,P.NAMA_PAJAK,SUM(1)JUMLAH,SUM(DALAM_PROSES) DALAM_PROSES,SUM(SELESAI_PROSES) SELESAI_PROSES
        FROM
            ( 
                SELECT ID_JENIS_PAJAK,
                (CASE WHEN SELESAI IS NULL THEN 1 ELSE 0 END) DALAM_PROSES, 
                (CASE WHEN SELESAI IS NOT NULL THEN 1 ELSE 0 END) SELESAI_PROSES
                FROM
                (
                 -- --PENAGIHAN
                    SELECT A.ID_JENIS_PAJAK,(SELECT SELESAI FROM DAT_PENETAPAN_PROSES WHERE ID_PENETAPAN=A.ID_PENETAPAN ORDER BY URUTAN DESC fetch first 1 rows only) SELESAI
                    FROM DAT_PENETAPAN A
                        LEFT JOIN DAT_KETETAPAN B ON B.ID_KETETAPAN=A.ID_KETETAPAN WHERE B.ID_NPWPD=$id AND A.ID_KETETAPAN IS NOT NULL
                ) X
            ) Z 
        LEFT JOIN REF_JENIS_PAJAK P ON P.ID_JENIS_PAJAK = Z.ID_JENIS_PAJAK
        GROUP BY P.ID_JENIS_PAJAK,P.NAMA_PAJAK ORDER BY P.ID_JENIS_PAJAK ASC");
        return $result;
    }

    public static function rekapPelayananPerbulan($id)
    {
        $result = DB::select("SELECT BULAN, SUM(1)TOTAL,SUM(DALAM_PROSES) DALAM_PROSES,SUM(SELESAI_PROSES) SELESAI_PROSES
        FROM
            ( 
            SELECT BULAN,
            (CASE WHEN SELESAI IS NULL THEN 1 ELSE 0 END) DALAM_PROSES, 
            (CASE WHEN SELESAI IS NOT NULL THEN 1 ELSE 0 END) SELESAI_PROSES
            FROM
            (
        SELECT 
            TO_CHAR(TGL_PELAYANAN,'MM') BULAN, 
            (SELECT SELESAI FROM DAT_PELAYANAN_PROSES WHERE ID_PELAYANAN=A.ID_PELAYANAN ORDER BY URUTAN DESC fetch first 1 rows only) SELESAI
        FROM DAT_PELAYANAN A 
            WHERE A.ID_NPWPD=$id AND TO_CHAR(TGL_PELAYANAN,'YYYY')= TO_CHAR(SYSDATE,'YYYY')
            )X
        ) Z 
        GROUP BY BULAN ORDER BY BULAN ASC");
        return $result;
    }

    public static function rekapPemeriksaanPerbulan($id)
    {
        $result = DB::select("SELECT BULAN, SUM(1)TOTAL,SUM(DALAM_PROSES) DALAM_PROSES,SUM(SELESAI_PROSES) SELESAI_PROSES
        FROM
            ( 
            SELECT BULAN,
            (CASE WHEN SELESAI IS NULL THEN 1 ELSE 0 END) DALAM_PROSES, 
            (CASE WHEN SELESAI IS NOT NULL THEN 1 ELSE 0 END) SELESAI_PROSES
            FROM
            (
        SELECT 
            TO_CHAR(A.TANGGAL_TERBIT,'MM') BULAN, 
            (SELECT SELESAI FROM DAT_PEMERIKSAAN_PROSES WHERE ID_PEMERIKSAAN=A.ID_PEMERIKSAAN ORDER BY URUTAN DESC fetch first 1 rows only) SELESAI
            FROM DAT_PEMERIKSAAN A 
                LEFT JOIN DAT_OBJEK_PEMERIKSA C ON C.ID_PEMERIKSAAN=A.ID_PEMERIKSAAN
                LEFT JOIN DAT_OBJEK B ON B.ID_NOPD=C.ID_NOPD 
            WHERE B.ID_NPWPD=$id AND TO_CHAR(A.TANGGAL_TERBIT,'YYYY')= TO_CHAR(SYSDATE,'YYYY')
            )X
        ) Z 
        GROUP BY BULAN ORDER BY BULAN ASC");
        return $result;
    }

    public static function rekapPenagihanPerbulan($id)
    {
        $result = DB::select("SELECT BULAN, SUM(1)TOTAL,SUM(DALAM_PROSES) DALAM_PROSES,SUM(SELESAI_PROSES) SELESAI_PROSES
        FROM
            ( 
            SELECT BULAN,
            (CASE WHEN SELESAI IS NULL THEN 1 ELSE 0 END) DALAM_PROSES, 
            (CASE WHEN SELESAI IS NOT NULL THEN 1 ELSE 0 END) SELESAI_PROSES
            FROM
            (
        SELECT 
            TO_CHAR(A.TANGGAL_TERBIT,'MM') BULAN, 
            (SELECT SELESAI FROM DAT_PENAGIHAN_PROSES WHERE ID_PENAGIHAN=A.ID_PENAGIHAN ORDER BY URUTAN DESC fetch first 1 rows only) SELESAI
            FROM DAT_PENAGIHAN A 
                LEFT JOIN DAT_KETETAPAN B ON B.ID_KETETAPAN=A.ID_KETETAPAN
            WHERE B.ID_NPWPD=$id AND TO_CHAR(A.TANGGAL_TERBIT,'YYYY')= TO_CHAR(SYSDATE,'YYYY') 
            )X
        ) Z 
        
        GROUP BY BULAN ORDER BY BULAN ASC");
        return $result;
    }

    public static function rekapPenetapanPerbulan($id)
    {
        $result = DB::select("SELECT BULAN, SUM(1)TOTAL,SUM(DALAM_PROSES) DALAM_PROSES,SUM(SELESAI_PROSES) SELESAI_PROSES
        FROM
            ( 
            SELECT BULAN,
            (CASE WHEN SELESAI IS NULL THEN 1 ELSE 0 END) DALAM_PROSES, 
            (CASE WHEN SELESAI IS NOT NULL THEN 1 ELSE 0 END) SELESAI_PROSES
            FROM
            (
        SELECT 
            TO_CHAR(A.TANGGAL_TERBIT,'MM') BULAN, 
            (SELECT SELESAI FROM DAT_PENETAPAN_PROSES WHERE ID_PENETAPAN=A.ID_PENETAPAN ORDER BY URUTAN DESC fetch first 1 rows only) SELESAI
            FROM DAT_PENETAPAN A 
                LEFT JOIN DAT_KETETAPAN B ON B.ID_KETETAPAN=A.ID_KETETAPAN
            WHERE B.ID_NPWPD=$id AND TO_CHAR(A.TANGGAL_TERBIT,'YYYY')= TO_CHAR(SYSDATE,'YYYY') AND A.ID_KETETAPAN IS NOT NULL
            )X
        ) Z 
        
        GROUP BY BULAN ORDER BY BULAN ASC");
        return $result;
    }

    public static function chart($subjek, $scenario)
    {
        $id = $subjek->id_npwpd;
        $dataPerjenisPajak = array();
        $dataProses = array();
        $dataPerbulan = array();
        $nama_pajak = 'No Data';
        $nama_chart = '';
        $jml = 0;
        $tahun = date('Y');
        if ($scenario == 'pelayanan') {
            $dataPerjenisPajak = DatSubjek::rekapPelayananPerjenisPajak($id);
            $dataProses = DatSubjek::rekapPelayananPerproses($id);
            $dataPerbulan = DatSubjek::rekapPelayananPerbulan($id);
            $nama_chart = 'chart_pelayanan';
        } else if ($scenario == 'objek') {
            $dataPerjenisPajak = DatSubjek::rekapObjek($id);
            $dataProses = DatSubjek::rekapObjek($id);
            $nama_chart = 'chart_objek';
        } else if ($scenario == 'pemeriksaan') {
            $dataPerjenisPajak = DatSubjek::rekapPemeriksaanPerjenisPajak($id);
            $dataProses = DatSubjek::rekapPemeriksaanPerproses($id);
            $dataPerbulan = DatSubjek::rekapPemeriksaanPerbulan($id);
            $nama_chart = 'chart_pemeriksaan';
        } else if ($scenario == 'pembayaran') {
            $dataPerjenisPajak = DatSubjek::rekapPembayaranPerjenisPajak($id);
            $nama_chart = 'chart_pembayaran';
        } else if ($scenario == 'penetapan') {
            $dataPerjenisPajak = DatSubjek::rekapPenetapanPerjenisPajak($id);
            $dataProses = DatSubjek::rekapPenetapanPerproses($id);
            $dataPerbulan = DatSubjek::rekapPenetapanPerbulan($id);
            $nama_chart = 'chart_penetapan';
        } else if ($scenario == 'penagihan') {
            $dataPerjenisPajak = DatSubjek::rekapPenagihanPerjenisPajak($id);
            $dataProses = DatSubjek::rekapPenagihanPerproses($id);
            $dataPerbulan = DatSubjek::rekapPenagihanPerbulan($id);
            $nama_chart = 'chart_penagihan';
        }
        // PIE
        $pie = Lava::DataTable();
        $pie->addStringColumn('Reasons')
            ->addNumberColumn('Percent');
        foreach ($dataPerjenisPajak as $rkp) {
            if (!empty($rkp)) {
                $jml = $rkp->jumlah * 1;
                $nama_pajak = $rkp->nama_pajak . " ($jml)";
            }
            $pie->addRow([$nama_pajak, $jml]);
        }

        Lava::PieChart($nama_chart, $pie, [
            'title'  => '',
            'height' => '500',
            // 'width' => '1000',
            'is3D'   => true,
            'slices' => [
                ['offset' => 0.1],
                ['offset' => 0.1],
                ['offset' => 0.1]
            ]
        ]);

        // COLUMN
        $dalam_proses = 0;
        $selesai_proses = 0;
        $bar = Lava::DataTable();
        $bar->addStringColumn('Year');
        $bar->addNumberColumn('Berkas Masuk');
        $bar->addNumberColumn('Dalam Proses');
        $bar->addNumberColumn('Selesai');
        $pajaks = RefJenisPajak::orderBy('id_jenis_pajak')->get();

        foreach ($dataProses as $pajak) {
            if ($pajak) {
                if ($pajak->dalam_proses || $pajak->selesai_proses) {
                    $dalam_proses = $pajak->dalam_proses;
                    $selesai_proses = $pajak->selesai_proses;
                }
            }
            $bar->addRow([$pajak->nama_pajak, $pajak->jumlah, $dalam_proses, $selesai_proses]);
        }

        Lava::ColumnChart($nama_chart, $bar, [
            'title' => "Statistik " . ucwords($scenario) . " Pajak $tahun",
            // 'width' => '1000',

            'titleTextStyle' => [
                'color'    => '#eb6b2c',
                'fontSize' => 14
            ],
        ]);

        // LINE
        $bulan = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");

        $bar = Lava::DataTable();
        $bar->addStringColumn('Year');
        $bar->addNumberColumn('Berkas Masuk');
        $bar->addNumberColumn('Dalam Proses');
        $bar->addNumberColumn('Selesai');
        $total = 0;
        $dalam_proses = 0;
        $selesai_proses = 0;
        for ($i = 1; $i <= 12; $i++) {
            foreach ($dataPerbulan  as $key => $val) {
                if ((int)$val->bulan - 1 == $i - 1) {
                    $total = $val->total;
                    $dalam_proses = $val->dalam_proses;
                    $selesai_proses = $val->selesai_proses;
                } else {
                    $total = 0;
                    $dalam_proses = 0;
                    $selesai_proses = 0;
                }
            }
            $bar->addRow([$bulan[$i - 1], $total, $dalam_proses, $selesai_proses]);
        }

        Lava::LineChart($nama_chart, $bar, [
            'title' => "Statistik " . ucwords($scenario) . " Pajak $tahun",
            // 'width' => '1000',

            'titleTextStyle' => [
                'color'    => '#eb6b2c',
                'fontSize' => 14
            ],
        ]);
    }
}
