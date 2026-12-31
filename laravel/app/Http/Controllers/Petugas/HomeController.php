<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Model\BPHTB;
use App\Model\MPermohonanPelayanan;
use App\Model\PetugasPasswordHistory;
use App\Model\VPermohonanPelayanan;
use Illuminate\Http\Request;

use DB, Carbon\Carbon;
use Auth;
use stdClass;

class HomeController extends Controller {

    public function __construct() {

        $this->middleware('auth:web_petugas');

    }

    public function index() {

        $user = auth()->user();
        // dd($user);
        $nik = '\''.$user->nik.'\'';

        //TTE
        $query1 = 'SELECT COUNT(*) JML_SURAT FROM K_M_DATA_SURAT WHERE NIP_PEMBUAT_SURAT = '.$nik.' AND KANTORID = '.$user->kantorid.' AND STATUS_SURAT_ID = 3';
        $query2 = 'SELECT COUNT(*) JML_PARAF FROM K_M_DATA_SURAT A, K_SURAT_PEMARAF B WHERE B.M_SURAT_ID = A.M_SURAT_ID AND (B.TGL_PARAF IS NULL OR B.TGL_REJECT IS NULL) AND STATUS_PARAF IS NULL AND NIP_PEMARAF = '.$nik.' AND KANTORID = '.$user->kantorid.' AND STATUS_SURAT_ID = 1';
        $query3 = 'SELECT COUNT(*) JML_TTE FROM K_M_DATA_SURAT A WHERE (A.TGL_APPROVE IS NULL OR A.TGL_REJECT IS NULL) AND NIP_TTDE = '.$nik.' AND KANTORID = '.$user->kantorid.' AND STATUS_SURAT_ID = 3' ;
        $query4 = 'SELECT COUNT(*) JML_SELESAI FROM K_M_DATA_SURAT WHERE STATUS_SURAT_ID = 5 AND NIP_TTDE = '.$nik.' AND KANTORID = '.$user->kantorid.'';
        $surat_buat     = DB::select($query1)[0];
        $surat_paraf    = DB::select($query2)[0];
        $surat_tte      = DB::select($query3)[0];
        $surat_selesai  = DB::select($query4)[0];

        // //EBPHTB
        // $bphtb1 = 'SELECT COUNT(*) EBPHTB1 FROM TMP_SSPD_BPHTB WHERE STATUS = 1 AND KANTORID = '.$user->kantorid;
        // $bphtb2 = 'SELECT COUNT(*) EBPHTB2 FROM TMP_SSPD_BPHTB WHERE STATUS = 7 AND KANTORID = '.$user->kantorid;
        // $bphtb3 = 'SELECT COUNT(*) EBPHTB3 FROM TMP_SSPD_BPHTB WHERE STATUS = 8 AND KANTORID = '.$user->kantorid;
        // $bphtb4 = 'SELECT COUNT(*) EBPHTB4 FROM TMP_SSPD_BPHTB WHERE STATUS = 9 AND KANTORID = '.$user->kantorid;
        // $bphtb1 = DB::select($bphtb1)[0];
        // $bphtb2 = DB::select($bphtb2)[0];
        // $bphtb3 = DB::select($bphtb3)[0];
        // $bphtb4 = DB::select($bphtb4)[0];

        // //SPTPD ONLINE
        // $pbbkb      = 'SELECT COUNT(*) pbbkb FROM TBL_M_SPTPD_SP2D A, VW_REF_SP2D B, TBL_REF_KANTOR C WHERE A.NOPD = B.NOP AND B.KODEUNIT = C.KODEUNIT_SP2D AND STATUS = 2 AND A.JENISPAJAK = \'03\' AND  C.ID = '.$user->kantorid;
        // $hotel      = 'SELECT COUNT(*) hotel FROM TBL_M_SPTPD_SP2D A, VW_REF_SP2D B, TBL_REF_KANTOR C WHERE A.NOPD = B.NOP AND B.KODEUNIT = C.KODEUNIT_SP2D AND STATUS = 2 AND A.JENISPAJAK = \'04\' AND  C.ID = '.$user->kantorid;
        // $resto      = 'SELECT COUNT(*) resto FROM TBL_M_SPTPD_SP2D A, VW_REF_SP2D B, TBL_REF_KANTOR C WHERE A.NOPD = B.NOP AND B.KODEUNIT = C.KODEUNIT_SP2D AND STATUS = 2 AND A.JENISPAJAK = \'05\' AND  C.ID = '.$user->kantorid;
        // $hiburan    = 'SELECT COUNT(*) hiburan FROM TBL_M_SPTPD_SP2D A, VW_REF_SP2D B, TBL_REF_KANTOR C WHERE A.NOPD = B.NOP AND B.KODEUNIT = C.KODEUNIT_SP2D AND STATUS = 2 AND A.JENISPAJAK = \'06\' AND  C.ID = '.$user->kantorid;
        // $ppj        = 'SELECT COUNT(*) ppj FROM TBL_M_SPTPD_SP2D A, VW_REF_SP2D B, TBL_REF_KANTOR C WHERE A.NOPD = B.NOP AND B.KODEUNIT = C.KODEUNIT_SP2D AND STATUS = 2 AND A.JENISPAJAK = \'08\' AND  C.ID = '.$user->kantorid;
        // $parkir     = 'SELECT COUNT(*) parkir FROM TBL_M_SPTPD_SP2D A, VW_REF_SP2D B, TBL_REF_KANTOR C WHERE A.NOPD = B.NOP AND B.KODEUNIT = C.KODEUNIT_SP2D AND STATUS = 2 AND A.JENISPAJAK = \'11\' AND  C.ID = '.$user->kantorid;
        // $pbbkb      = DB::select($pbbkb)[0];
        // $hotel      = DB::select($hotel)[0];
        // $resto      = DB::select($resto)[0];
        // $hiburan    = DB::select($hiburan)[0];
        // $ppj        = DB::select($ppj)[0];
        // $parkir     = DB::select($parkir)[0];

        //PELAYANAN KHUSUS
        $reklamepanjang = 'SELECT COUNT(*) reklamepanjang FROM TBL_MASTER_PELAYANAN A, TBL_D_PELAYANAN_REKLAME B, TBL_REF_KANTOR C WHERE A.ID_PELAYANAN = 26 AND JENISPAJAK = 8 AND A.ID = B.IDMPELAYANAN AND B.UNIT_KEWENANGAN = C.UNIT_KEWENANGAN_REKLAME AND A.STATUS = 2 AND C.ID = '.$user->kantorid;
        $pkbblokir1     = 'SELECT COUNT(*) pkbblokir1 FROM TBL_MASTER_PELAYANAN A, TBL_D_PELAYANAN_LAPORJUAL B, TBL_REF_KANTOR C WHERE A.ID_PELAYANAN = 155 AND JENISPAJAK = 1 AND A.ID = B.MASTERPELAYANANID AND B.DATI2_PELAPOR = C.KODEUNIT_SAMSAT AND A.STATUS = 2 AND C.ID = '.$user->kantorid;
        $pkbblokir2     = 'SELECT COUNT(*) pkbblokir2 FROM TBL_MASTER_PELAYANAN A, TBL_D_PELAYANAN_LAPORJUAL B, TBL_REF_KANTOR C WHERE A.ID_PELAYANAN = 155 AND JENISPAJAK = 1 AND A.ID = B.MASTERPELAYANANID AND B.DATI2_PELAPOR = C.KODEUNIT_SAMSAT AND A.STATUS = 4 AND C.ID = '.$user->kantorid;
        $reklamepanjang = DB::select($reklamepanjang)[0];
        $pkbblokir1     = DB::select($pkbblokir1)[0];
        $pkbblokir2     = DB::select($pkbblokir2)[0];

        $user = auth()->user();

        // $qBphtb = BPHTB::where('kdpropinsiop', 31)
        // ->where('kddati2op', $user->kantor->kd_dati2)
        // ->where('kdkecamatanop', $user->kantor->kd_kecamatan);

        // $listPajak = [
        //     "PKB" => 1, "BBNKB" => 2, "PBBKB" => 3, "PAT" => 4, "HOTEL" => 5, "RESTORAN" => 6, "HIBURAN" => 7, "REKLAME" => 8,
        //     "PPJ" => 9, "PARKIR" => 10,
        //     // "BPHTB" => 11,
        //      "PAP" => 12, "ROKOK" => 13, "PBB" => 14
        // ];
        // $umum = new stdClass;
        // foreach ($listPajak as $name => $value) {
        //     $umum->{$name."_verifikasi"} = MPermohonanPelayanan::where('unit_kewenangan', $user->kantorid)->where('id_jenis_pajak', $value)->where('status_permohonan', 3)->count();
        //     $umum->{$name."_disposisi"} = MPermohonanPelayanan::where('unit_kewenangan', $user->kantorid)->where('id_jenis_pajak', $value)->where('status_permohonan', 5)->count();
        //     $umum->{$name."_proses_input"} = MPermohonanPelayanan::where('unit_kewenangan', $user->kantorid)->where('id_jenis_pajak', $value)->where('status_permohonan', 7)->count();
        // }

        $pesan = auth()->user()->unreadMessageCounter();
        // dd($pesan);

        return view('petugas.homepetugas', compact('surat_buat', 'surat_paraf', 'surat_tte', 'surat_selesai',  'reklamepanjang', 'pkbblokir1', 'pkbblokir2', 'pesan'));

    }

    public function privacy() {

        return view('petugas.privacy');

    }

    public function filter_all() {

        $last_week = date("Y-m-d", strtotime("-7 days"));
        $current_week = date("Y-m-d");

        $last_week_has_qoute = '\''.$last_week.'\'';
        $current_week_has_qoute = '\''.$current_week.'\'';

        $db = DB::select('SELECT tgl_pembayaran_sppt, substr(kd_bayar,9,2) kdjenispajak, count(*) jumlah, sum(jml_pokok+jml_sanksi+jml_denda+jml_bunga) total, sum(jml_pokok) pokok, sum(jml_sanksi) sanksi, sum(jml_denda) denda, sum (jml_bunga) bunga
                        FROM PEMBAYARAN_KODE_BAYAR_DBLINK
                        WHERE tgl_pembayaran_sppt >= '.$last_week_has_qoute.' and tgl_pembayaran_sppt <= '.$current_week_has_qoute.' and rev_flag is null
                        group by tgl_pembayaran_sppt, substr(kd_bayar,9,2)');

        $exists = true;

        if($db) {
            $exists = true;
        } else {
            $exists = false;
        }

        $tr = '';

        $jml_pokok = 0;
        $jml_bunga = 0;
        $jml_denda = 0;
        $jml_total = 0;

        $jml_transaksi = 0;

        $data_statistik_1 = [];

        foreach ($db as $val) {
            $jml_pokok += $val->pokok;
            $jml_bunga += $val->bunga;
            $jml_denda += $val->denda;
            $jml_total += $val->total;

            $jml_transaksi += $val->jumlah;

            $data_statistik_1[] = [
                "tanggal" => $val->tgl_pembayaran_sppt,
                "pokok" => $val->pokok,
                "bunga" => $val->bunga,
                "denda" => $val->denda,
                "total" => $val->total,
            ];
        }

        $data_statistik_array_json = json_encode($data_statistik_1);

        $data_statistik_2 = [];

        $jml_total_dilaporkan = 0;

        $db_mstpd_sp2d = DB::select('SELECT trunc(tglentri) tglentri, jenispajak, count(*) jumlah
                                    FROM tbl_m_sptpd_sp2d WHERE tglentri >='.$last_week_has_qoute.' and tglentri <='.$current_week_has_qoute.'
                                    group by trunc(tglentri), jenispajak');

        foreach ($db_mstpd_sp2d as $val) {
            $jml_total_dilaporkan += $val->jumlah;

            $data_statistik_2[] = [
                "tanggal" => $val->tglentri,
                "jumlah" => $val->jumlah,
            ];
        }

        $data_statistik_msptpd_sp2d_array_json = json_encode($data_statistik_2);

        $db_tbl_master_pelayanan = DB::select('SELECT trunc(tgl_entri) tgl_entri,jenispajak,status, count(*) jml
                        FROM tbl_master_pelayanan
                        GROUP BY trunc(tgl_entri),jenispajak,status');

        $jml_total_pelayanan_selesai = 0;

        foreach ($db_tbl_master_pelayanan as $val) {
            $jml_total_pelayanan_selesai += $val->jml;
        }

        $db_tbl_master_pelayanan_belum_selesai = DB::select("SELECT trunc(tgl_entri) tgl_entri,jenispajak, status, count(*) jml
                        FROM tbl_master_pelayanan WHERE status = 7
                        GROUP BY trunc(tgl_entri),jenispajak,status");

        $jml_total_pelayanan_belum_selesai = 0;

        foreach ($db_tbl_master_pelayanan_belum_selesai as $val) {
            $jml_total_pelayanan_belum_selesai += $val->jml;
        }

        $tr .=  '<tr>
                    <td>Pokok</td>
                    <td style="text-align: right;">'.fnumber($jml_pokok).'</td>
                </tr>';
        $tr .=  '<tr>
                    <td>Bunga</td>
                    <td style="text-align: right;">'.fnumber($jml_bunga).'</td>
                </tr>';
        $tr .=  '<tr>
                    <td>Denda</td>
                    <td style="text-align: right;">'.fnumber($jml_denda).'</td>
                </tr>';
        $tr .=  '<tr>
                    <td>Total</td>
                    <td style="text-align: right;">'.fnumber($jml_total).'</td>
                </tr>';

        return response()->json([
            "data" => $db,
            "exists" => $exists,
            "tr" => $tr,
            "total_pembayaran" => fnumber($jml_total),
            "total_dilaporkan" => fnumber($jml_total_dilaporkan),
            "total_transaksi" => fnumber($jml_transaksi),
            "total_pelayanan_selesai" => fnumber($jml_total_pelayanan_selesai),
            "total_pelayanan_belum_selesai" => fnumber($jml_total_pelayanan_belum_selesai),
            "data_statistik_msptpd_sp2d_array_json" => $data_statistik_msptpd_sp2d_array_json,
            "data_statistik_array_json" => $data_statistik_array_json,
        ]);

    }

    public function filter_awal_akhir_tanggal(Request $request) {

        $awal_tanggal_semua_jenis_pajak = '\''.$request->awal_tanggal_semua_jenis_pajak.'\'';
        $akhir_tanggal_semua_jenis_pajak = '\''.$request->akhir_tanggal_semua_jenis_pajak.'\'';

        $tggl_awal_has_qoute  = '\''.$request->awal_tanggal.'\'';
        $tggl_akhir_has_qoute =  '\''.$request->akhir_tanggal.'\'';

        $jenis_pajak = $request->jenis_pajak;

        // ISSUES DATE FORMAT LARAVEL ORACLE
        // DB::setDateFormat('DD-MON-YYYY');

        $query = 'SELECT tgl_pembayaran_sppt, substr(kd_bayar,9,2) kdjenispajak, count(*) jumlah, sum(jml_pokok+jml_sanksi+jml_denda+jml_bunga) total, sum(jml_pokok) pokok, sum(jml_sanksi) sanksi, sum(jml_denda) denda, sum (jml_bunga) bunga
            FROM PEMBAYARAN_KODE_BAYAR_DBLINK
            WHERE tgl_pembayaran_sppt >= '.$tggl_awal_has_qoute.' and tgl_pembayaran_sppt <= '.$tggl_akhir_has_qoute.' and rev_flag is null and substr(kd_bayar,9,2)='.$jenis_pajak.'
            group by tgl_pembayaran_sppt, substr(kd_bayar,9,2)';

        if($jenis_pajak == "all") {
            $query = 'SELECT tgl_pembayaran_sppt, substr(kd_bayar,9,2) kdjenispajak, count(*) jumlah, sum(jml_pokok+jml_sanksi+jml_denda+jml_bunga) total, sum(jml_pokok) pokok, sum(jml_sanksi) sanksi, sum(jml_denda) denda, sum (jml_bunga) bunga
            FROM PEMBAYARAN_KODE_BAYAR_DBLINK
            WHERE tgl_pembayaran_sppt >= '.$awal_tanggal_semua_jenis_pajak.' and tgl_pembayaran_sppt <= '.$akhir_tanggal_semua_jenis_pajak.' and rev_flag is null
            group by tgl_pembayaran_sppt, substr(kd_bayar,9,2)';
        }

        $db = DB::select($query);

        $exists = true;

        if($db) {
            $exists = true;
        } else {
            $exists = false;
        }

        $tr = '';

        $jml_pokok = 0;
        $jml_bunga = 0;
        $jml_denda = 0;
        $jml_total = 0;

        $jml_transaksi = 0;

        $data_statistik_1 = [];

        foreach ($db as $val) {
            $jml_pokok += $val->pokok;
            $jml_bunga += $val->bunga;
            $jml_denda += $val->denda;
            $jml_total += $val->total;

            $jml_transaksi += $val->jumlah;

            $data_statistik_1[] = [
                "tanggal" => $val->tgl_pembayaran_sppt,
                "pokok" => $val->pokok,
                "bunga" => $val->bunga,
                "denda" => $val->denda,
                "total" => $val->total,
            ];
        }

        $data_statistik_array_json = json_encode($data_statistik_1);

        $data_statistik_2 = [];

        $jml_total_dilaporkan = 0;

        $db_mstpd_sp2d = DB::select('SELECT trunc(tglentri) tglentri, jenispajak, count(*) jumlah
                        from tbl_m_sptpd_sp2d where tglentri >='.$awal_tanggal_semua_jenis_pajak.' and tglentri <='.$akhir_tanggal_semua_jenis_pajak.'
                        group by trunc(tglentri), jenispajak');

        foreach ($db_mstpd_sp2d as $val) {
            $jml_total_dilaporkan += $val->jumlah;

            $data_statistik_2[] = [
                "tanggal" => $val->tglentri,
                "jumlah" => $val->jumlah,
            ];
        }

        $data_statistik_msptpd_sp2d_array_json = json_encode($data_statistik_2);

        $db_tbl_master_pelayanan = DB::select('SELECT trunc(tgl_entri) tgl_entri,jenispajak,status, count(*) jml
                        FROM tbl_master_pelayanan
                        GROUP BY trunc(tgl_entri),jenispajak,status');

        $jml_total_pelayanan_selesai = 0;

        foreach ($db_tbl_master_pelayanan as $val)  {
            $jml_total_pelayanan_selesai += $val->jml;
        }

        $db_tbl_master_pelayanan_belum_selesai = DB::select("SELECT trunc(tgl_entri) tgl_entri,jenispajak, status, count(*) jml
                        FROM tbl_master_pelayanan WHERE status = 7
                        GROUP BY trunc(tgl_entri),jenispajak,status");

        $jml_total_pelayanan_belum_selesai = 0;

        foreach ($db_tbl_master_pelayanan_belum_selesai as $val) {
            $jml_total_pelayanan_belum_selesai += $val->jml;
        }

        $tr .=  '<tr>
                    <td>Pokok</td>
                    <td style="text-align: right;">'.fnumber($jml_pokok).'</td>
                </tr>';
        $tr .=  '<tr>
                    <td>Bunga</td>
                    <td style="text-align: right;">'.fnumber($jml_bunga).'</td>
                </tr>';
        $tr .=  '<tr>
                    <td>Denda</td>
                    <td style="text-align: right;">'.fnumber($jml_denda).'</td>
                </tr>';
        $tr .=  '<tr>
                    <td>Total</td>
                    <td style="text-align: right;">'.fnumber($jml_total).'</td>
                </tr>';

        return response()->json([
            "data" => $db,
            "exists" => $exists,
            "tr" => $tr,
            "total_pembayaran" => fnumber($jml_total),
            "total_dilaporkan" => fnumber($jml_total_dilaporkan),
            "total_transaksi" => fnumber($jml_transaksi),
            "total_pelayanan_selesai" => fnumber($jml_total_pelayanan_selesai),
            "total_pelayanan_belum_selesai" => fnumber($jml_total_pelayanan_belum_selesai),
            "data_statistik_msptpd_sp2d_array_json" => $data_statistik_msptpd_sp2d_array_json,
            "data_statistik_array_json" => $data_statistik_array_json,
        ]);

    }

    public function verifikasi() {

        return view('petugas.verifikasi-pendaftaran-objek');

    }

    public function profil() {
        return view('petugas.profil', ["user" =>  auth()->user()]);
    }

    public function profil_update(Request $request, $userid) {

        $user = auth()->user()->where('userid', $userid)->first();

        $kantor = \App\Model\Kantor::where('id', $user->kantorid)->first();
        $kantor->unitkerja = $request->unitkerja;

        $user->nama = $request->nama;
        $user->alamatemail = $request->alamatemail;
        $user->nik = $request->nik;
        $user->nohp = $request->nohp;
        $user->noktp = $request->noktp;

        if ($user->save() || $kantor->save()) {
            session()->flash('success', 'Data Profile berhasil diupdate.');
            return redirect('/petugas/profil');
        } else {
            session()->flash('error', 'Data Profile gagal diupdate.');
            return redirect('/petugas/profil');
        }

    }

    public function profil_password_update(Request $request) {

        if (crypt($request->old_password, auth()->user()->password) == auth()->user()->password) {
            if ($request->old_password != $request->new_password) {
                auth()->user()->password = crypt($request->new_password, '');
                try {
                    if (!is_null(auth()->user()->kantorid) || !empty(auth()->user()->kantorid)) {
                        // petugas
                        auth()->user()->last_password_update_date = Carbon::now();
                        $passwordHistory = new PetugasPasswordHistory;
                        $passwordHistory->id = auth()->user()->userid;
                        // https://www.php.net/manual/en/function.crypt.php, SHA-512
                        $passwordHistory->password = crypt($request->new_password, '$6$rounds=5000' . config("app.key"));
                        if ($passwordHistory->save()) {
                            if (auth()->user()->save()) {
                                $data['success'] = true;
                                $data['message'] = "Password berhasil diganti!";
                            } else {
                                $data['success'] = false;
                                $data['message'] = "Password gagal diganti! Tidak bisa menggunakan 3 password terakhir yang sama.";
                            }
                        } else {
                            $data['success'] = false;
                            $data['message'] = "Password gagal diganti! Tidak bisa menggunakan 3 password terakhir yang sama.";
                        }
                    } else {
                        if (auth()->user()->save()) {
                            $data['success'] = true;
                            $data['message'] = "Password berhasil diganti!";
                        } else {
                            $data['success'] = false;
                            $data['message'] = "Password gagal diganti!";
                        }
                    }
                } catch (\Exception $e) {
                    $data['success'] = false;
                    $data['message'] = "Password gagal diganti! Tidak bisa menggunakan 3 password terakhir yang sama.";
                }
            } else {
                $data['success'] = false;
                $data['message'] = "Password baru tidak boleh sama dengan password sebelumnya.";
            }
        } else {
            $data['success'] = false;
            $data['message'] = "Password lama tidak sesuai!";
        }
        echo json_encode($data);
    }


}
