<?php

// Berisi fungsi yang sering digunakan dalam aplikasi

use App\Helpers\HCPHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

function terbilang_lama($num, $suffix = '')
{
    $ones = array(
        "", "satu ", "dua ", "tiga ", "empat ", "lima ",
        "enam ", "tujuh ", "delapan ", "sembilan ",
        "satu " => "se",
    );

    $tens = array(
        "sepuluh ", "sebelas ", "dua belas ", "tiga belas ", "empat belas ", "lima belas ",
        "enam belas ", "tujuh belas ", "delapan belas ", "sembilan belas "
    );

    $twenties = array(
        "", "sepuluh ", "dua puluh ", "tiga puluh ", "empat puluh ", "lima puluh ",
        "enam puluh ", "tujuh puluh ", "delapan puluh ", "sembila       n puluh ",
    );

    $thousands = array(
        "", "ribu ", "juta ", "miliar ", "triliun ", "dwiyar ", "trita ",
        "sektiliun ", "septiliun ", "oktiliun ", "noniliun ", "desiliun ",
        "undesiliun ", "duodesiliun ", "tredesiliun ", "quatordesiliun ",
        "quindesiliun ", "sekdesiliun ", "septendesiliun ", "oktodesiliun ",
        "novemdesiliun ", "vigintiliun ", "centiliun ",
    );

    $n3 = array();
    $ns = (string) sprintf('%33.0f', $num);

    for ($i = 3; $i < 34; $i += 3) {
        $r = substr($ns, -$i);
        $q = strlen($ns) - $i;

        if ($q < -2) break;
        else {
            if ($q >= 0) $n3[] = (float) substr($r, 0, 3);
            elseif ($q >= -1) $n3[] = (float) substr($r, 0, 2);
            elseif ($q >= -2) $n3[] = (float) substr($r, 0, 1);
        }
    }

    $nw = '';
    foreach ($n3 as $i => $x) {
        $d1 = floor($x % 10);
        $d2 = floor(($x % 100) / 10);
        $d3 = floor(($x % 1000) / 100);

        if ($x == 0) continue;
        else $t = $thousands[$i];

        if ($d2 == 0) $nw = sprintf(
            '%s%s%s',
            ((isset($ones[$ones[$d1]]) and $i < 2) ? $ones[$ones[$d1]] : $ones[$d1]),
            $t,
            $nw
        );

        elseif ($d2 == 1) $nw = sprintf('%s%s%s', $tens[$d1], $t, $nw);
        elseif ($d2 > 1) $nw = sprintf(
            '%s%s%s%s',
            $twenties[$d2],
            ((isset($ones[$ones[$d1]]) and $i < 2) ? $ones[$ones[$d1]] : $ones[$d1]),
            $t,
            $nw
        );

        if ($d3 > 0) $nw = sprintf(
            '%s%s%s',
            ((isset($ones[$ones[$d3]])) ? $ones[$ones[$d3]] : $ones[$d3]),
            'ratus ',
            $nw
        );
    }

    return strtoupper($nw . $suffix);
}

function terbilang($nilai, $suffix = '')
{
    if ($nilai == 0) {
        $hasil = "nol" . $suffix;
    } else {
        $hasil = trim(penyebut($nilai, $suffix));
    }
    return $hasil;
}

function penyebut($nilai, $suffix = '')
{
    $nilai = abs($nilai);
    $huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
    $temp = "";
    if ($nilai < 12) {
        $temp = " " . $huruf[$nilai];
    } else if ($nilai < 20) {
        $temp = penyebut($nilai - 10) . " belas";
    } else if ($nilai < 100) {
        $temp = penyebut($nilai / 10) . " puluh" . penyebut($nilai % 10);
    } else if ($nilai < 200) {
        $temp = " seratus" . penyebut($nilai - 100);
    } else if ($nilai < 1000) {
        $temp = penyebut($nilai / 100) . " ratus" . penyebut($nilai % 100);
    } else if ($nilai < 2000) {
        $temp = " seribu" . penyebut($nilai - 1000);
    } else if ($nilai < 1000000) {
        $temp = penyebut($nilai / 1000) . " ribu" . penyebut($nilai % 1000);
    } else if ($nilai < 1000000000) {
        $temp = penyebut($nilai / 1000000) . " juta" . penyebut($nilai % 1000000);
    } else if ($nilai < 1000000000000) {
        $temp = penyebut($nilai / 1000000000) . " milyar" . penyebut(fmod($nilai, 1000000000));
    } else if ($nilai < 1000000000000000) {
        $temp = penyebut($nilai / 1000000000000) . " trilyun" . penyebut(fmod($nilai, 1000000000000));
    }
    return $temp . $suffix;
}

function fnumber($number)
{
    if ($number > 0)
        return number_format($number, 0, ',', '.');
    return 0;
}

function fdate($date)
{
    if (!empty($date)) {
        setlocale(LC_ALL, 'id_ID.UTF8', 'id_ID.UTF-8', 'id_ID.8859-1', 'id_ID', 'IND.UTF8', 'IND.UTF-8', 'IND.8859-1', 'IND', 'Indonesian.UTF8', 'Indonesian.UTF-8', 'Indonesian.8859-1', 'Indonesian', 'Indonesia', 'id', 'ID', 'en_US.UTF8', 'en_US.UTF-8', 'en_US.8859-1', 'en_US', 'American', 'ENG', 'English');
        return strftime('%d %B %Y', strtotime($date));
    }
    return '';
}

function jeniswp($key = null)
{
    $jeniswp = [1 => 'Pemilik / Penanggung Pajak', 2 => 'Badan Hukum'];
    if (!empty($key)) {
        return $jeniswp[$key];
    }
    return $jeniswp;
}

function jenisPerolehan($key = null)
{
    $jenisPerolehan = App\Model\JenisPerolehanBPHTB::pluck('jenisperolehan', 'jnsperolehanid');
    if (!empty($key)) {
        return $jenisPerolehan[$key];
    }
    return $jenisPerolehan;
}

function statusBPHTB($key = null)
{
    $status = App\Model\StatusBPHTB::pluck('keterangan', 'id');
    if (!empty($key)) {
        return $status[$key];
    }
    return $status;
}

function jenisPerolehanAll()
{
    return App\Model\JenisPerolehanBPHTB::all();
}

function JenisTransaksiBPHTB($key = null)
{
    $JenisTransaksiBPHTB = App\Model\JenisTransaksiBPHTB::pluck('jenistransaksi', 'jenistransaksiid');
    if (!empty($key)) {
        return $JenisTransaksiBPHTB[$key];
    }
    return $JenisTransaksiBPHTB;
}

function pengenaan($key = null)
{
    $pengenaan = App\Model\Pengenaan::pluck('jenispengenaan', 'pengenaanid');
    if (!empty($key)) {
        return $pengenaan[$key];
    }
    return $pengenaan;
}

function dokumen_uploads($persyaratanid)
{
    return DB::select("SELECT c.DOKUMENID, c.DOKUMEN, b.MANDATORY
                        FROM TBL_M_PERSYARATAN a
                        JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
                        JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
                        WHERE a.PERSYARATANID ='" . $persyaratanid . "' ORDER BY b.MANDATORY DESC");
}

function kota($id)
{
    return App\Model\Kota::where('kd_dati2', $id)->first()->nm_dati2;
}

function kecamatan($dtid, $kcid)
{
    return App\Model\Kecamatan::where('kd_dati2', $dtid)->where('kd_kecamatan', $kcid)->first()->nm_kecamatan;
}

function kelurahan($dtid, $kcid, $klid)
{
    return App\Model\Kelurahan::where('kd_dati2', $dtid)->where('kd_kecamatan', $kcid)->where('kd_kelurahan', $klid)->first()->nm_kelurahan;
}

function list_kota()
{
    return App\Model\Kota::pluck('nm_dati2', 'kd_dati2')->toArray();
}

function list_kecamatan($dtid)
{
    return App\Model\Kecamatan::where('kd_dati2', $dtid)->pluck('nm_kecamatan', 'kd_kecamatan')->toArray();
}

function list_kelurahan($dtid, $kcid)
{
    return App\Model\Kelurahan::where('kd_dati2', $dtid)->where('kd_kecamatan', $kcid)->pluck('nm_kelurahan', 'kd_kelurahan')->toArray();
}

function pick_kota($dtid)
{
    return App\Model\Kota::where('kd_dati2', $dtid)->pluck('nm_dati2', 'kd_dati2')->toArray();
}

function pick_kecamatan($dtid, $kcid)
{
    return App\Model\Kecamatan::where('kd_dati2', $dtid)->where('kd_kecamatan', $kcid)->pluck('nm_kecamatan', 'kd_kecamatan')->toArray();
}

function pick_kelurahan($dtid, $kcid, $klid)
{
    return App\Model\Kelurahan::where('kd_dati2', $dtid)->where('kd_kecamatan', $kcid)->where('kd_kelurahan', $klid)->pluck('nm_kelurahan', 'kd_kelurahan')->toArray();
}

//coretax
function pick_kota_coretax($dtid)
{
    return App\Model\RefDati2::where('kd_propinsi', $dtid)->pluck('nm_dati2', 'kd_dati2')->toArray();
}

function pick_kecamatan_coretax($kdpropinsi,$kddati2)
{
    return App\Model\RefKecamatan::where('kd_dati2', $kddati2)->where('kd_propinsi', $kdpropinsi)->pluck('nm_kecamatan', 'kd_kecamatan')->toArray();
}

function pick_kelurahan_coretax($kdpropinsi, $kddati2, $kckecamatan)
{
    return App\Model\RefKelurahan::where('kd_propinsi', $kdpropinsi)->where('kd_dati2', $kddati2)->where('kd_kecamatan', $kckecamatan)->pluck('nm_kelurahan', 'kd_kelurahan')->toArray();
}
//end coretax

function get_dokumen_info($objekpajakid, $dokumenid, $folder, $jeniswp = 'WP')
{
    $info = App\Model\DokumenPendukung::where('objekpajakid', $objekpajakid)->where('dokumenid', $dokumenid)->orderBy('tanggalupload', 'desc')->first();
    if ($info) {
        if ($info->dokumen) {
            $exploded = explode('.', $info->dokumen);
            $info->ext = end($exploded);
            if ($jeniswp == 'WP') {
                $info->src = $info->ext == 'pdf' ? asset('images/pdf.png') : url('images/WP/' . $folder . '/' . $info->dokumen);
            } else if ($jeniswp == 'PPAT') {
                $info->src = $info->ext == 'pdf' ? asset('images/pdf.png') : url('images/PPAT/' . $folder . '/' . $info->dokumen);
            }
        } else {
            $info = new App\Model\DokumenPendukung;
            $info->src = asset('images/no-image.jpg');
            $info->dokumen = 'no-image.jpg';
        }
    } else {
        $info = new App\Model\DokumenPendukung;
        $info->src = asset('images/no-image.jpg');
        $info->dokumen = 'no-image.jpg';
    }
    return $info;
}



function pelayanan($key = null)
{
    $pelayanan = App\Model\Pelayanan::pluck('pelayanan', 'pelayananid')->toArray();
    if ($key)
        return $pelayanan[$key];
    return $pelayanan;
}

function kantor_bphtb($dtid, $kcid)
{
    return App\Model\Kantor::where('kd_dati2', $dtid)->where('kd_kecamatan', $kcid)->first();
}

function buktibayar_rangkap()
{
    return [
        'Lembar 1' => 'Untuk Wajib Pajak',
        'Lembar 2' => 'Untuk PPAT/Notaris sebagai arsip',
        'Lembar 3' => 'Untuk Kepala Kantor Badan Pertanahan',
        'Lembar 4' => 'Badan Pendapatan Daerah',
        'Lembar 5' => 'Untuk Bank yang ditunjuk/Bendahara Penerimaan BPKD sebagai arsip',
        'Lembar 6' => 'Untuk Bank yang ditunjuk/Bendahara Penerimaan BPKD sebagai Laporan kepada Fungsi Pembukuan/Pelaporan',
    ];
}

function jenispelayanan($jenispajakid)
{
    $jenispajak = App\Model\JenisPajak::where('jenispajakid', $jenispajakid)->first();
    $listPelayanan = '';
    foreach ($jenispajak->persyaratans as $persyaratan) {
        if ($persyaratan->pelayanan->statusaktif == '1') {
            $listPelayanan .= '<option value="' . $persyaratan->pelayanan->pelayananid . '">' . $persyaratan->pelayanan->pelayanan . '</option>';
        }
    }
    return $listPelayanan;
}

function jenispajakumum($jenispajakid)
{
    $jenispajak = App\Model\JenisPajak::where('jenispajakid', $jenispajakid)->first();
    return $listPelayanan;
}

function jenispajak($key = null)
{
    $jenispajak = App\Model\JenisPajak::pluck('jenispajak', 'jenispajakid')->toArray();
    if ($key)
        return $jenispajak[$key];
    return $jenispajak;
}


function bulan($key = null)
{
    $bulans = [
        1  => 'Januari',
        2  => 'Februari',
        3  => 'Maret',
        4  => 'April',
        5  => 'Mei',
        6  => 'Juni',
        7  => 'Juli',
        8  => 'Agustus',
        9  => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];
    if ($key)
        return $bulans[$key];
    return $bulans;
}

function bulanShort($key = null)
{
    $bulans = [
        '01'  => 'januari',
        '02'  => 'februari',
        '03'  => 'maret',
        '04'  => 'april',
        '05'  => 'mei',
        '06'  => 'juni',
        '07'  => 'juli',
        '08'  => 'agustus',
        '09'  => 'september',
        '10' => 'oktober',
        '11' => 'november',
        '12' => 'desember',
    ];
    if ($key)
        return $bulans[$key];
    return $bulans;
}

function getIpAddress()
{
    return $_SERVER['REMOTE_ADDR'] ?: ($_SERVER['HTTP_X_FORWARDED_FOR'] ?: $_SERVER['HTTP_CLIENT_IP']);
}

function kodebayar($kode)
{
    return DB::select('select PEMBAYARAN.GENERATE_KODE_BAYAR(' . $kode . ') as KODE FROM DUAL')[0]->kode;
}

function kdklasifikasi($kode)
{
    return DB::select("SELECT * FROM vw_ref_tarifpajak WHERE kode=$kode")[0];
}

function sequences($table)
{
    return DB::select('select ' . $table . '.nextval from dual')[0]->nextval;
}

function checkHolidayDate($date)
{
    return DB::select("SELECT CEK_TGL_LIBUR_DBLINK('$date') AS holiday FROM DUAL")[0]->holiday;
}

function err($val)
{
    if ($val == 1) {
        $eror = "Nama Tidak Sesuai Dengan SPPT Tahun Lalu";
    } else if ($val == 2) {
        $eror = "Luas Bumi Tidak Sesuai Dengan SPPT Tahun Lalu";
    } else if ($val == 3) {
        $eror = "Luas Bangunan Tidak Sesuai Dengan SPPT Tahun Lalu";
    } else if ($val == 4) {
        $eror = "Nominal Bayar Tidak Sesuai Dengan SPPT Tahun Lalu";
    } else if ($val == 5) {
        $eror = "Nilai Total NJOP Tidak Sesuai Dengan SPPT Tahun Lalu";
    } else if ($val == 0) {
        $eror = "NOP tidak terdaftar / Salah";
    } else if ($val == 17) {
        $eror = "Registrasi Sukses, silakan anda cek email!";
    } else {
        $eror = "<h4>Perhatian - Mohon di Cek Perhatikan!!!</h4>";
    }
    return $eror;
}

function ref_sp2d($nop, $withUser = true)
{
    $user = Auth::user();
    $ref_sp2d = App\Model\RefSP2D::where('nop', $nop);
    if ($withUser){
        $ref_sp2d->where('no_ktp', $user->nik_npwp_nokehakiman);
    }
    $ref_sp2d = $ref_sp2d->first();

    if (!$ref_sp2d)
        abort(404);
    return $ref_sp2d;
}

function ref_sp2d_nop($nop)
{
    // $user = Auth::user();
    // echo $nop;
    $ref_sp2d = App\Model\RefSP2D::where('nop', $nop)->orWhere('nopd_new', $nop)->first();
    if (!$ref_sp2d) {
        return 'not';
    } else {
        return $ref_sp2d;
    }
}

function remove_mask($val)
{
    $isi = str_replace(".", "", $val);
    $lapis = str_replace(",", "", $isi);
    return $lapis;
}

function bill_sp2d($nop, $kode)
{
    $bill_sp2d = App\Model\BillSP2D::where('kodeobjek', $nop)->where('kode', $kode)->first();
    if (!$bill_sp2d)
        abort(404);
    return $bill_sp2d;
}

function checkmpajak($kode)
{
    return App\Model\MBayarPajak::where('kode', $kode)->first();
}

function carabayar()
{
    return App\Model\CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
}

function jenisSetoran($kode)
{
    return App\Model\RefJenisSetoran::where('jenispajakid', $kode)->get();
}

function klasifikasi($kode)
{
    return App\Model\RefKlasifikasi::where('kdjenispajak', $kode)->get();
}

function fasilitas($kode)
{
    return App\Model\RefFasilitas::selectRaw('rownum, kdjenispajak, kdfasilitas, namajenis, nama, tarif')->where('kdjenispajak', $kode)->get();
}

function infosptpd($kode)
{
    return App\Model\RefInfoSPTPD::where('jenispajak', $kode)->get();
}

function pendukung($kode, $idsptpd = null)
{
    if ($idsptpd) {
        return DB::select("SELECT r.*, d.filelampiran, d.filetype FROM (SELECT * FROM TBL_REF_PDKG_SPTPD WHERE JENISPAJAK = $kode) r LEFT JOIN (SELECT * FROM TBL_D_PDKG_SPTPD_SP2D WHERE IDSPTPD = $idsptpd) d ON r.idpendukung = d.IDPENDUKUNG ORDER BY r.URUTAN");
    } else {
        return App\Model\RefPDKGSPTPD::where('jenispajak', $kode)->orderBy('urutan')->get();
    }
}

function tarifpajak($kode)
{
    return App\Model\RefTarifPajak::where('kode', $kode)->first();
}

function refJenisPajakSP2D($kode = null)
{
    $jenispajak = [
        '03' => 'PBBKB',
        '04' => 'Hotel',
        '05' => 'Restoran',
        '06' => 'Hiburan',
        '11' => 'Parkir',
        '08' => 'Penerangan Jalan'
    ];
    if ($kode)
        return $jenispajak[$kode];
    return $jenispajak;
}

function convertJenisPajak($kode)
{
    $jp = [
        '03' => '03',
        '04' => '05',
        '05' => '06',
        '06' => '07',
        '11' => '10',
        '08' => '09',
    ];
    return $jp[$kode];
}

function generateKodeVerifikasi($length = 10)
{
    //return substr(str_shuffle(str_repeat($x='0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil($length/strlen($x)) )),1,$length);
    return substr(str_shuffle(str_repeat($x = '0123456789', ceil($length / strlen($x)))), 1, $length);
}

function notifPetugas($user)
{
    $data = [];
    $kantor = App\Model\Kantor::where('id', $user->kantorid)->first();
    $pelaporan = App\Model\MSPTPDSP2D::with('refSP2D')
        ->whereHas('refSP2D', function ($query) use ($kantor) {
            $query->where('kodeunit', $kantor->kodeunit_sp2d);
        })->whereIn('status', [2])
        ->count();
    if ($pelaporan > 0) {
        $data[] = 'Anda memiliki ' . $pelaporan . ' data pelaporan untuk diverifikasi';
    }

    $pelayanan = App\Model\MasterPelayanan::with('pelayananreklame')
        ->whereHas('pelayananreklame', function ($query) use ($kantor) {
            $query->where('unit_kewenangan', $kantor->unit_kewenangan_reklame);
        })
        ->whereHas('pelayanan', function ($query) {
            $query->where('statusaktif', 1);
        })
        ->whereIn('status', [2, 3])
        ->count();
    if ($pelayanan > 0) {
        $data[] = 'Anda memiliki ' . $pelayanan . ' data pelayanan reklame untuk diverifikasi';
    }

    return $data;
}

function notifikasiPetugas($user)
{
    $count = App\Model\VPermohonanPelayanan::where('UNIT', $user->kantorid)->count();
    $notifikasi = App\Model\VPermohonanPelayanan::where('UNIT', $user->kantorid)->limit(10)->get();
    return [$count, $notifikasi];
}

function notifikasiSuratPetugas($user)
{
    $query1 = 'SELECT COUNT(*) jml FROM K_M_DATA_SURAT WHERE NIP_PEMBUAT_SURAT = ? AND STATUS_SURAT_ID IN (2,4)';
    $query2 = 'SELECT COUNT(*) jml FROM K_M_DATA_SURAT A, K_SURAT_PEMARAF B WHERE B.M_SURAT_ID = A.M_SURAT_ID AND STATUS_SURAT_ID = 1 AND STATUS_PARAF IS NULL AND NIP_PEMARAF = ? ';
    $query3 = 'SELECT COUNT(*) jml FROM K_M_DATA_SURAT A WHERE (A.TGL_APPROVE IS NULL OR A.TGL_REJECT IS NULL) AND NIP_TTDE = ? AND STATUS_SURAT_ID = 3';

    $surat_buat     = DB::selectOne($query1, [$user->nik])->jml;
    $surat_paraf    = DB::selectOne($query2, [$user->nik])->jml;
    $surat_tte      = DB::selectOne($query3, [$user->nik])->jml;

    $count = $surat_buat + $surat_paraf + $surat_tte;

    $query1 = 'SELECT M_SURAT_ID, NOMOR_SURAT FROM K_M_DATA_SURAT WHERE NIP_PEMBUAT_SURAT = ? AND STATUS_SURAT_ID IN (2,4)';
    $query2 = 'SELECT A.M_SURAT_ID, A.NOMOR_SURAT FROM K_M_DATA_SURAT A, K_SURAT_PEMARAF B WHERE B.M_SURAT_ID = A.M_SURAT_ID AND STATUS_SURAT_ID = 1 AND STATUS_PARAF IS NULL AND NIP_PEMARAF = ? ';
    $query3 = 'SELECT A.M_SURAT_ID, A.NOMOR_SURAT FROM K_M_DATA_SURAT A WHERE (A.TGL_APPROVE IS NULL OR A.TGL_REJECT IS NULL) AND NIP_TTDE = ? AND STATUS_SURAT_ID = 3';

    $surat_buat     = DB::select($query1, [$user->nik]);
    $surat_paraf    = DB::select($query2, [$user->nik]);
    $surat_tte      = DB::select($query3, [$user->nik]);

    return [$count, array_merge($surat_paraf, $surat_tte, $surat_tte)];
}

function smsMessage($no_ponsel, $pesan)
{
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://103.252.163.164/api/apicall.php?msisdn=$no_ponsel&senderid=PAJAK+DKI&user=PAJAK%20DKI&password=pajakdki&message=$pesan&request_by=INFOMEDIA",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_HTTPHEADER => array(
            "content-type: application/x-www-form-urlencoded",
        ),
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);
    $objects = json_decode($response, true);

    dd($response, $err);

    return $objects;
}

function custom_date_diff($startDate, $endDate, $diffIn)
{
    $start_date = $startDate;
    $since_start = $start_date->diff($endDate);

    if ($diffIn == 'hours') {
        $hours = $since_start->days * 24;
        $hours += $since_start->h;
        return $hours;
    } else if ($diffIn == 'minutes') {
        $minutes = $since_start->days * 24 * 60;
        $minutes += $since_start->h * 60;
        $minutes += $since_start->i;
        return $minutes;
    } else if ($diffIn == 'seconds') {
        $seconds = $since_start->days * 24 * 60 * 60;
        $seconds += $since_start->h * 60 * 60;
        $seconds += $since_start->i * 60;
        $seconds += $since_start->s;
        return $seconds;
    }

    return -1;
}

function getQris($processing_code, $kode_produk, $nop_skpd_kdbayar, $qrExpiry, $userid, $thn_pajak)
{
    // Generate Sequence for STAN
    $sequence = DB::SELECT("SELECT SEQ_QRIS_STAN.NEXTVAL FROM DUAL")[0];
    $stan = substr('000000' . $sequence->nextval, -6);

    // Build field 48
    if ($kode_produk == '100085') {
        $field48 = $kode_produk . ";QR;" . $nop_skpd_kdbayar . ";" . $thn_pajak;
    }

    // Get QRIS
    $curl = curl_init();
    $payload = json_encode(
        array(
            "0" => "0200",
            "3" => $processing_code,
            "7" => date("mdGis"),
            "11" => $stan,
            "12" => date("Gis"),
            "13" => date("md"),
            "41" => "07630409",
            "42" => "000156001007000",
            "43" => "PT. BANK DKI",
            "48" => $field48,
            //"62" => "000028",
            120 => $qrExpiry
        )
    );
    curl_setopt_array($curl, array(
        CURLOPT_URL => config('services.api_qris_bdki'),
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
            'status' => 'error',
            'message' => $err
        ];
    } else {
        $qrisResponse = json_decode($response, true);

        // Save QRIS Result to Database
        DB::table('TBL_M_QRIS')->insert([
            [
                'PROCESSING_CODE' => $qrisResponse['3'],
                'NO_SKPD_SPPT' => $nop_skpd_kdbayar,
                'PRODUCT_CODE' => $field48,
                'STAN' => $stan,
                'CODE_TERIMNAL_ID' => $qrisResponse['41'],
                'CODE_MERCHANT_ID' => $qrisResponse['42'],
                'MERCHANT_NAME' => $qrisResponse['43'],
                'QR_EXPIRY_MINUTES' => $qrExpiry,
                'TRANSACTION_DT' => $qrisResponse['13'],
                'TRANSACTION_TIME' => $qrisResponse['12'],
                'QRIS_RESULT' => json_encode($qrisResponse),
                'CREATED_DT' => new DateTime(),
                'UPDATED_DT' => new DateTime(),
                'UPDATE_UID' => $userid
            ]
        ]);

        return $qrisResponse;
    }
}


function status_paraf($kode)
{
    $status = [
        1 => 'Approved',
        0 => 'Rejected'
    ];
    return $status[$kode];
}

// function belum_paraf($nip, $surat_id)
// {
//     $paraf = App\Model\Pemaraf::where('m_surat_id', $surat_id)->where('nip_pemaraf', $nip)->whereNull('status_paraf')->first();
//     return $paraf ? true : false;
// }

function belum_paraf($username_pemaraf, $surat_id)
{
    $paraf = App\Model\Pemaraf::where('m_surat_id', $surat_id)->where('username_pemaraf', $username_pemaraf)->whereNull('status_paraf')->first();
    return $paraf ? true : false;
}


function hitOcr($permohonan, $urutan)
{

    try {
        $pendukungs = DB::select("select a.id_template_dok_pel, a.id_jns_pajak, a.urut_pelayanan, nama_pelayanan, f.urut_detail_pelayanan, f.nm_pelayanan_detail,
        a.urut_dokumen, a.lampiran_dokumen|| ' ' ||a.nm_sub_detail syarat, a.ket_optional, a.urut_sub_detail, a.nm_sub_detail, id_jenis_dokumen, c.nama
        ,d_permohonan_id, d.m_permohonan_id, d.id_template_dok_pel, d.id_jenis_pajak,
        nama_file, path_file, e.unitkerja,  d.lampiran_dokumen,b.no_pelayanan,
        filetype from ref_template_dokumen_pel_new a, tbl_m_permohonan_pelayanan b,
        ref_jenis_pelayanan_new c, tbl_d_permohonan_pelayanan d
        ,tbl_ref_kantor e, ref_jenis_pelayanan_detail_new f
        where a.id_jns_pajak = b.id_jenis_pajak
        and a.id_jns_pajak = c.id_jns_pajak
         and a.id_template_dok_pel = d.id_template_dok_pel
        and d.urut_dokumen = a.urut_dokumen
        and c.id_jns_pelayanan = b.id_jenis_pelayanan
        and c.urut = a.urut_pelayanan
        and  A.urut_detail_pelayanan = f.urut_detail_pelayanan
        and b.m_permohonan_id = $permohonan->m_permohonan_id
        and b.m_permohonan_id = d.m_permohonan_id
        and e.id = b.unit_kewenangan
        and c.id_jns_pelayanan = f.id_jns_pelayanan
        and c.id_jns_pajak = $permohonan->id_jenis_pajak
        and f.urut_detail_pelayanan =$permohonan->urut_sub_detail
        and a.urut_dokumen = $urutan
        order by  urut_dokumen
         ");

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);
        $filename = $pendukungs[0]->nama_file;

        $filename = str_replace("HCP://", "", $filename);
        $nik = $permohonan->nik_npwp_m_user;
        $jenisPajakId= $permohonan->id_jenis_pajak;

        $URL = env('URL_API_OCR','https://kta-web/TotalAgility/Services/Sdk/JobService.svc/json/CreateJobWithDocuments');
        $hcpfile = $hcp->getHCPFileNew($filename, $nik, $jenisPajakId);

        $type = "application/pdf";
        $base64Doc = base64_encode($hcpfile->getContent());
    } catch (\Exception $e) {

    }

    $data = array(
        "sessionId" => "D44AE68329D8C74CABB72F4B18BD40A9",
        "jobWithDocsInitialization" => array(
            "InputVariables" => array(
                array(
                    "Id" => "NOP",
                    "Value" => $permohonan->nopd_pemohon
                ),
                array(
                    "Id" => "NOPEL",
                    "Value" => $permohonan->no_pelayanan
                ),
                array(
                    "Id" => "JENISAPLIKASI",
                    "Value" => "MUTASI"
                ),
                array(
                    "Id" => "JENISDOKUMEN",
                    "Value" => $permohonan->jenis_dokumen
                ),
                array(
                    "Id" => "KDWIL",
                    "Value" => $permohonan->kode_wilayah
                )
            ),
            "RuntimeDocumentCollection" => array(
                array(
                    "Base64Data" => $base64Doc,
                    "Data" => null,
                    "DeleteDocument" => false,
                    "DocumentGroup" => null,
                    "DocumentTypeId" => null,
                    "DocumentTypeName" => null,
                    "FieldsToReturn" => array(),
                    "FilePath" => null,
                    "FolderId" => null,
                    "FolderTypeId" => null,
                    "MimeType" => "application/pdf",
                    "PageDataList" => array(),
                    "PageImages" => array(),
                    "ReturnAllFields" => false,
                    "RuntimeFields" => array()
                )
            ),
            "StartDate" => null
        ),
        "processIdentity" => array(
            "Id" => "0EF2E6817502A34CF7262655207D42D7",
            "Name" => "PemecahanPBB",
            "Version" => 0.0
        )
    );

    $json = json_encode($data);
    $ch = curl_init();
    curl_setopt_array(
        $ch, array(
            CURLOPT_URL => $URL,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $json,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            ),
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false
        )
    );
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    Log::info('OCR '. $URL);
    Log::info('Response Http Code '.$httpCode);
    Log::info('Response Body '.$response);

    curl_close($ch);

    return true;
}

function statusvalidsurat($key = null)
{
    $status = [
        0 => 'Valid',
        1 => 'Tidak Valid'
    ];

    if ($key)
        return $status[$key];
    return $status;
}

function statussurat($key = null)
{
    $status = App\Model\StatusSurat::pluck('nama_status', 'status_surat_id')->toArray();
    if ($key)
        return $status[$key];
    return $status;
}

function statustlsurat($key = null)
{
    $status = App\Model\StatusTlSurat::pluck('nama_status', 'status_surat_id')->toArray();
    if ($key)
        return $status[$key];
    return $status;
}

function kategorisurat($key = null)
{
    $kategorisurat = App\Model\KategoriSurat::where('BELONG', 1)->pluck('keterangan_kategori', 'kategori_surat_id')->toArray();
    if ($key)
        return $kategorisurat[$key];
    return $kategorisurat;
}

function kategorisurat_wp($key = null)
{
    $kategorisurat = App\Model\KategoriSurat::where('BELONG', 2)->pluck('keterangan_kategori', 'kategori_surat_id')->toArray();
    if ($key)
        return $kategorisurat[$key];
    return $kategorisurat;
}

function get_kategorisurat($key)
{
    $kategorisurat = App\Model\KategoriSurat::where('kategori_surat_id', $key)->first();
    return $kategorisurat;
}


function listpetugas($kantorid = null)
{
    $petugas = new App\Model\Petugas;

    if ($kantorid) {
        $petugas = $petugas->where('kantorid', $kantorid);
    }

    $petugas = $petugas->where('aktif', 1)->join('tbl_ref_petugas_role', 'tbl_m_user_petugas.role_jabatan', '=', 'tbl_ref_petugas_role.id')->select(DB::RAW("CONCAT(CONCAT(tbl_m_user_petugas.nama, ' - ') ,tbl_ref_petugas_role.keterangan) nama_w_role "), 'tbl_m_user_petugas.username');

    return $petugas->pluck('nama_w_role', 'tbl_m_user_petugas.username')->toArray();
    //return $petugas->pluck('nama', 'nik')->toArray();
}

function tipepenerimasurat($key = null)
{
    $tipepenerima = App\Model\TipePenerimaSurat::pluck('keterangan_penerima', 'tipe_penerima_id')->toArray();
    if ($key)
        return $tipepenerima[$key];
    return $tipepenerima;
}

function getWilayahByLatLong($lat = '', $long = '')
{
    $url = "https://gis.dukcapil.kemendagri.go.id/arcgis/rest/services/Data_baru_18072017/MapServer/3/query?where=&text=&objectIds=&time=&geometry=$long,$lat&geometryType=esriGeometryPoint&inSR=4326&spatialRel=esriSpatialRelIntersects&relationParam=&outFields=giskemendagri.gisadmin.Desa_Spasial_07072017.provinsi,giskemendagri.gisadmin.Kelurahan_Tabel_06072017.nama_kab_s,giskemendagri.gisadmin.Kelurahan_Tabel_06072017.nama_kec_s,giskemendagri.gisadmin.Kelurahan_Tabel_06072017.nama_kel_s&returnGeometry=false&returnTrueCurves=false&maxAllowableOffset=&geometryPrecision=&outSR=&returnIdsOnly=false&returnCountOnly=false&orderByFields=&groupByFieldsForStatistics=&outStatistics=&returnZ=false&returnM=false&gdbVersion=&returnDistinctValues=false&resultOffset=&resultRecordCount=&queryByDistance=&returnExtentsOnly=false&datumTransformation=&parameterValues=&rangeValues=&f=pjson";

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_HTTPHEADER => array(
            "content-type: application/x-www-form-urlencoded",
        ),
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if ($err) {
        throw new Exception($err);
    }

    $json = json_decode($response, true);

    $result = [
        "kecamatan" => "",
        "kelurahan" => "",
        "dati2" => "",
    ];

    if (isset($json["features"]) && count($json["features"]) > 0) {
        $result = [
            "dati2" => $json["features"][0]["attributes"]["giskemendagri.gisadmin.Kelurahan_Tabel_06072017.nama_kab_s"],
            "kecamatan" => $json["features"][0]["attributes"]["giskemendagri.gisadmin.Kelurahan_Tabel_06072017.nama_kec_s"],
            "kelurahan" => $json["features"][0]["attributes"]["giskemendagri.gisadmin.Kelurahan_Tabel_06072017.nama_kel_s"],
        ];
    }
    return $result;
}

function getFileSpptName($dataSppt){
    $nop = trim($dataSppt['nop']);
    $thn_pajak = trim($dataSppt['thn_pajak']);
    $versi_cetakan = trim($dataSppt['versi_cetakan']);
    return "ESPPT_{$nop}_{$thn_pajak}_{$versi_cetakan}.pdf";
}

function getHcpEspptPath($dataSppt){
    $thn_pajak = trim($dataSppt['thn_pajak']);
    $filename = getFileSpptName($dataSppt);
    return "{$thn_pajak}/{$filename}";
}

function jenisDokumen($key = null){
   $list = ['1' => 'Upload Dokumen', '2' => 'Kurir'];
   if (isset($list[$key])){
       return $list[$key];
   }
   return $list;
}

function getTahunBerjalan(){
    $Param = App\Model\MParameter::find('1');
    return empty($Param) ? date('Y') : $Param->param_value;
    // return date('Y');
}

function getStatusTTE($item){
    $status = " - ";
    if (($item->total > 0 && $item->cetakan > 0 && $item->berhasil == 0 && $item->gagal == 0)){
        $status = 'On Progress';
    }
    if ($item->berhasil != 0 || $item->gagal != 0){
        $status = $item->berhasil + $item->gagal == $item->total ? "Selesai" : "On Progress";
    }
    return $status;
}

function formatTanggalWithTz($tanggal)
{
    return date('Y-m-d', strtotime($tanggal));
}

function safelyDecryptId($data)
{
    try {
        return decrypt($data);
        // return utf8_decode(base64_decode($data));
    } catch (\Throwable $th) {
        abort(403);
    }
}

/**
 * format tgl jatuh tempo sp2d ke format generic
 * $list = [
        '06-DEC-14' => '2014-12-06'
    ];
*/
function formatTanggalJatuhTempoSkpdSp2d($tanggal){
    return Carbon::createFromFormat('d-M-y', $tanggal)->toDateString();
}
function dokumen_uploads_coretax($urut_pelayanan = 1, $urut_pelayanan_detail = 0) {
    return App\Model\RefTemplateDokumenPelayanan::where('id_jns_pajak', 11)->where('urut_pelayanan', $urut_pelayanan)->where('urut_detail_pelayanan', $urut_pelayanan_detail)->get();
}
function getQris_skpd($processing_code, $kode_produk, $nop_skpd_kdbayar, $qrExpiry, $userid, $thn_pajak, $kdbayar, $status_qris)
{

    // Generate Sequence for STAN
    $sequence = DB::SELECT("SELECT SEQ_QRIS_STAN.NEXTVAL FROM DUAL")[0];
    $stan = substr('000000' . $sequence->nextval, -6);


    // Get QRIS
    $curl = curl_init();
    if($status_qris != 'skpd'){
        // Build field 48
        $field48 = '100086' . ";QR;" . $nop_skpd_kdbayar;
        // $field48 = '100086' . ";QR;" . "006004022306000014";

        $data = array(
            "0" => "0200",
            "3" => "913304",
            "7" => date("mdGis"),
            "11" => $stan,
            "12" => date("Gis"),
            "13" => date("md"),
            "41" => "07630409",
            "42" => "000156001007000",
            "43" => "PT. BANK DKI",
            "48" => $field48,
            "62" => "000028"

            // "0" => "0210",
            // "11" => "038610",
            // "12" => "103953",
            // "13" => "0607",
            // "3" => "913304",
            // "48" => "100085;QR;312306070510390016;2023",
            // "7" => "0607103953",
            // "41" => "07630409",
            // "42" => "000156001007000",
            // "43" => "PT. BANK DKI",
            // "120" => "31040",
            // "39" => "00",
            // "60" => "UNPAID",
            // "61" => "OHnDoLzQCok5;00020101021226620017WWW.BANKDKI.CO.ID01189360011100000019260208000019260303UMI51400017WWW.BANKDKI.CO.ID0208000019260303UMI520454995303360540710850005802ID596500001926|PBB DKI JAKARTA|PBB- 108 HOTEL- 312306070510390016- 20236013jakarta pusat61051219062300112OHnDoLzQCok5021008834423346304005E;2023",
            // "62" => "000028"

            // "0" => "0200",
            // "3" => $processing_code,
            // "7" => date("mdGis"),
            // "11" => $stan,x
            // "12" => date("Gis"),
            // "13" => date("md"),
            // "41" => "07630409",
            // "42" => "000156001007000",
            // "43" => "PT. BANK DKI",
            // "48" => $field48,
            // "62" => "000028",
            // 120 => $qrExpiry
        );
    } else {
        // Build field 48
        $field48 = '100085' . ";QR;" . $kdbayar . ";" . $thn_pajak;
        // $field48 = '100085' . ";QR;" . "312306190814540101;" . "2023";
        $data = array(
            "0" => "0200",
            "3" => "913304",
            "7" => date("mdGis"),
            "11" => $stan,
            "12" => date("Gis"),
            "13" => date("md"),
            "41" => "07630409",
            "42" => "000156001007000",
            "43" => "PT. BANK DKI",
            "48" => $field48,
            // "48" => "100085;QR;312306190414080083;2023",
            "62" => "000028"

            // "0" => "0210",
            // "11" => "038610",
            // "12" => "103953",
            // "13" => "0607",
            // "3" => "913304",
            // "48" => "100085;QR;312306070510390016;2023",
            // "7" => "0607103953",
            // "41" => "07630409",
            // "42" => "000156001007000",
            // "43" => "PT. BANK DKI",
            // "120" => "31040",
            // "39" => "00",
            // "60" => "UNPAID",
            // "61" => "OHnDoLzQCok5;00020101021226620017WWW.BANKDKI.CO.ID01189360011100000019260208000019260303UMI51400017WWW.BANKDKI.CO.ID0208000019260303UMI520454995303360540710850005802ID596500001926|PBB DKI JAKARTA|PBB- 108 HOTEL- 312306070510390016- 20236013jakarta pusat61051219062300112OHnDoLzQCok5021008834423346304005E;2023",
            // "62" => "000028"

            // "0" => "0200",
            // "3" => $processing_code,
            // "7" => date("mdGis"),
            // "11" => $stan,x
            // "12" => date("Gis"),
            // "13" => date("md"),
            // "41" => "07630409",
            // "42" => "000156001007000",
            // "43" => "PT. BANK DKI",
            // "48" => $field48,
            // "62" => "000028",
            // 120 => $qrExpiry
        );
    }
    $payload = json_encode($data);


    curl_setopt_array($curl, array(
        CURLOPT_URL => env('API_QRIS_BDKI'),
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
    $qrisResponse = json_decode($response, true);

    curl_close($curl);
    if ($err) {
        return [
            'status' => 'error',
            'message' => $err
        ];
    } else {
        $qrisResponse = json_decode($response, true);
        if (isset($qrisResponse) && is_array($qrisResponse) && array_key_exists("39", $qrisResponse)) {
            // Save QRIS Result to Database
            DB::table('TBL_M_QRIS')->insert([
                [
                    'PROCESSING_CODE' => $qrisResponse['3'],
                    'NO_SKPD_SPPT' => $nop_skpd_kdbayar,
                    'PRODUCT_CODE' => $field48,
                    'STAN' => $stan,
                    'CODE_TERIMNAL_ID' => $qrisResponse['41'],
                    'CODE_MERCHANT_ID' => $qrisResponse['42'],
                    'MERCHANT_NAME' => $qrisResponse['43'],
                    'QR_EXPIRY_MINUTES' => $qrExpiry,
                    'TRANSACTION_DT' => $qrisResponse['13'],
                    'TRANSACTION_TIME' => $qrisResponse['12'],
                    'QRIS_RESULT' => json_encode($qrisResponse),
                    'CREATED_DT' => new DateTime(),
                    'UPDATED_DT' => new DateTime(),
                    'UPDATE_UID' => $userid
                ]
            ]);
        } else {
            $qrisResponse = [
                'status' => false,
                '48' => $field48,
                '62' => '000028'
            ];
        }
        return $qrisResponse;
    }
}


function mst_kota($id)
{
    return App\Model\MstDati::where('kd_dati2', $id)->first()->nm_dati2;
}

function mst_kecamatan($dtid, $kcid)
{
    return App\Model\MstKecamatan::where('kd_dati2', $dtid)->where('kd_kecamatan', $kcid)->first()->nm_kecamatan;
}

function mst_kelurahan($dtid, $kcid, $klid)
{
    return App\Model\MstKelurahan::where('kd_dati2', $dtid)->where('kd_kecamatan', $kcid)->where('kd_kelurahan', $klid)->first()->nm_kelurahan;
}

function list_mst_kota()
{
    return App\Model\MstDati::where('kd_propinsi','31')->pluck('nm_dati2', 'kd_dati2')->toArray();
}

function list_mst_kecamatan($dtid)
{
    return App\Model\MstKecamatan::where('kd_dati2', $dtid)->where('kd_propinsi','31')->pluck('nm_kecamatan', 'kd_kecamatan')->toArray();
}

function list_mst_kelurahan($dtid, $kcid)
{
    return App\Model\MstKelurahan::where('kd_dati2', $dtid)->where('kd_kecamatan', $kcid)->where('kd_propinsi','31')->pluck('nm_kelurahan', 'kd_kelurahan')->toArray();
}

function pick_mst_kota($dtid)
{
    return App\Model\MstDati::where('kd_dati2', $dtid)->pluck('nm_dati2', 'kd_dati2')->toArray();
}

function pick_mst_kecamatan($dtid, $kcid)
{
    return App\Model\MstKecamatan::where('kd_dati2', $dtid)->where('kd_kecamatan', $kcid)->pluck('nm_kecamatan', 'kd_kecamatan')->toArray();
}

function pick_mst_kelurahan($dtid, $kcid, $klid)
{
    return App\Model\MstKelurahan::where('kd_dati2', $dtid)->where('kd_kecamatan', $kcid)->where('kd_kelurahan', $klid)->pluck('nm_kelurahan', 'kd_kelurahan')->toArray();
}

function hitOcrSp2d($payloadJson) {
    $json = $payloadJson;
    $ch = curl_init();
    $urlKofax = env('URL_API_OCR','http://10.15.90.49/TotalAgility/Services/Sdk/JobService.svc/json/CreateJobWithDocuments');
    curl_setopt_array(
        $ch, array(
            CURLOPT_URL => $urlKofax,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $json,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            ),
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false
        )
    );
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    Log::info('OCR '. $urlKofax);
    Log::info('Response Http Code '.$httpCode);
    Log::info('Response Body '.$response);

    curl_close($ch);

    return true;
}

function constructPayloadOcr ($nopd, $noPelayanan,
                              $jenisApplikasi,
                              $jenisDokumen, $kodeWilayah, $doc, $name) {
    $sessionId = "D44AE68329D8C74CABB72F4B18BD40A9";
    $processId = "AD732B2356EC17AAAC94A2CFF603B673";
    $processName = "ProcessSP2D";
    if ($jenisDokumen == '30100010') {
        $processId = "815DECCEA47843C3A54BC24830801382";
        $processName = "ProcessSP2DPBBKB";
    }
    $data = array(
        "sessionId" => $sessionId,
        "jobWithDocsInitialization" => array(
            "InputVariables" => array(
                array(
                    "Id" => "NOPEL",
                    "Value" => $noPelayanan
                )
            ),
            "RuntimeDocumentCollection" => array(
                array(
                    "Base64Data" => $doc,
                    "Data" => null,
                    "DeleteDocument" => false,
                    "DocumentGroup" => null,
                    "DocumentTypeId" => null,
                    "DocumentTypeName" => null,
                    "FieldsToReturn" => array(),
                    "FilePath" => null,
                    "FolderId" => null,
                    "FolderTypeId" => null,
                    "MimeType" => "application/pdf",
                    "PageDataList" => array(),
                    "PageImages" => array(),
                    "ReturnAllFields" => false,
                    "RuntimeFields" => array()
                )
            ),
            "StartDate" => null
        ),
        "processIdentity" => array(
            "Id" => $processId,
            "Name" => $processName,
            "Version" => 0.0
        )
    );

    return json_encode($data);
}

