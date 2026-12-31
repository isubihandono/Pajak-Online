<?php

namespace App\Http\Controllers\wp;

use App\Http\Controllers\Controller;

use App\Http\Requests\ValidateAddSetoranMasa;
use App\Http\Requests\ValidatePelaporan;
use Illuminate\Http\Request;

use App\Model\CaraBayar;
use App\Model\MBayarPajak;
use App\Model\DBayarPajak;
use App\Model\InfoSPTPDSP2D;
use App\Model\MSPTPDSP2D;
use App\Model\DBayarSPTPDSP2D;
use App\Model\PdkgSPTPDSP2D;
use App\Model\MSPTPDBulk;
use App\Model\Fasilitas;
use App\Model\PembayaranSP2D;
use App\Model\RefSP2D;
use App\Model\BillSP2D;

use App\Model\RefPDKGSPTPD;

use App\Exports\TemplateExport;

use DB, Auth, PDF, Zip, Validator, Importer;

class ParkirController extends Controller
{
    // const JENISPAJAK="Parkir";
    // const KODEJENISPAJAKSP2D="11";
    // const KODEJENISPAJAKREF="10";
    //
    // public function __construct()
    // {
    //     $this->middleware('auth:web');
    // }
    //
    // public function index()
    // {
    //     $user = Auth::User();
    //     $title = 'PARKIR';
    //     $slug = 'parkir';
    //     $objects = RefSP2D::where('kdjenispajak', self::KODEJENISPAJAKSP2D)->where('no_ktp', $user->nik_npwp_nokehakiman)->get();
    //
    //     return view('wp/global/index', compact('objects', 'user', 'title', 'slug'));
    // }
    //
    // public function kodebayar($nop, $kode, $jenissetoran, $masapajak, $tahunpajak)
    // {
    //     $parkir = $this->ref_sp2d($nop);
    //
    //     if ($jenissetoran == "SETORAN MASA") {
    //         $parkir_bill_sp2d = DB::select("SELECT
    //                              POKOK,
    //                              BUNGA,
    //                              DENDA,
    //                              KENAIKAN SANKSI
    //                              FROM
    //                              VW_BILL_SP2D
    //                              WHERE
    //                              KODEOBJEK = '".$nop."'
    //                              AND SUBSTR(PERIODE,2,4)='".$tahunpajak."'
    //                              AND SUBSTR(PERIODE,6,2)='".$masapajak."'")[0];
    //     } else {
    //         $parkir_bill_sp2d = DB::select("SELECT
    //                             POKOK,
    //                             BUNGA,
    //                             DENDA,
    //                             KENAIKAN SANKSI
    //                             FROM
    //                             VW_BILL_SP2D
    //                             WHERE
    //                             KODEOBJEK = '".$nop."'
    //                             AND KODE = '".$kode."'")[0];
    //     }
    //
    //     $carabayar = CaraBayar::where('isparent', 1)->get();
    //
    //     return view('wp/parkir/kodebayar', compact('parkir', 'parkir_bill_sp2d', 'carabayar', 'jenissetoran', 'kode', 'masapajak', 'tahunpajak'));
    // }
    //
    // public function kodebayar_without_masa_tahun_pajak($nop, $kode, $jenissetoran)
    // {
    //    $parkir = $this->ref_sp2d($nop);
    //
    //    $parkir_bill_sp2d = DB::select("SELECT
    //               POKOK,
    //               BUNGA,
    //               DENDA,
    //               KENAIKAN SANKSI
    //               FROM
    //               VW_BILL_SP2D
    //               WHERE
    //               KODEOBJEK = '".$nop."'
    //               AND KODE = '".$kode."'")[0];
    //
    //     $carabayar = CaraBayar::where('isparent', 1)->get();
    //
    //     return view('wp/parkir/kodebayar', compact('parkir', 'parkir_bill_sp2d', 'carabayar', 'jenissetoran', 'kode'));
    // }
    //
    // public function bayar(Request $request, $jenissetoran, $nop, $kode, $masapajak, $tahunpajak)
    // {
    //     $noSkpd = 0;
    //
    //     if($jenissetoran != "SETORAN MASA" || $jenissetoran != "SETORAN PERBAIKAN") {
    //         $noSkpd = $kode;
    //     }
    //
    //     $user = Auth::User();
    //
    //     $object = $this->ref_sp2d($nop);
    //
    //     if ($jenissetoran == "SETORAN MASA") {
    //         $object_bill_sp2d = DB::select("SELECT
    //                             POKOK,
    //                             BUNGA,
    //                             DENDA,
    //                             KENAIKAN SANKSI
    //                             FROM
    //                             VW_BILL_SP2D
    //                             WHERE
    //                             KODEOBJEK = '".$nop."'
    //                             AND SUBSTR(PERIODE,2,4)='".$tahunpajak."'
    //                             AND SUBSTR(PERIODE,6,2)='".$masapajak."'")[0];
    //     } else {
    //         $object_bill_sp2d = DB::select("SELECT
    //                             POKOK,
    //                             BUNGA,
    //                             DENDA,
    //                             KENAIKAN SANKSI
    //                             FROM
    //                             VW_BILL_SP2D
    //                             WHERE
    //                             KODEOBJEK = '".$nop."'
    //                             AND KODE = '".$kode."'")[0];
    //     }
    //
    //     $rekening = DB::select("SELECT
    //                 a.NPWP, a.NAMA_OP NAMA, a.ALAMAT_OP ALAMAT,
    //                 b.KD_REKENING, b.KD_SANKSI, b.KD_BUNGA, b.KD_DENDA
    //                 FROM VW_REF_SP2D a LEFT JOIN VW_REF_KODE_JENIS b
    //                 ON a.KDKLASIFIKASI = b.KD_PAJAK
    //                 WHERE a.NOP = '".$nop."'")[0];
    //
    //     $kodebayar = DB::select('select PEMBAYARAN.GENERATE_KODE_BAYAR(10) as KODE FROM DUAL')[0];
    //
    //     $dual_m = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
    //
    //     $mbayarpajak = new MBayarPajak;
    //     $mbayarpajak->bayarpajakid = $dual_m->nextid;
    //     $mbayarpajak->kodebayar = $kodebayar->kode;
    //     $mbayarpajak->kode = $kode;
    //     $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
    //     $mbayarpajak->userid = $user->userid;
    //     $mbayarpajak->carabayarid = $request->bank;
    //     $mbayarpajak->status = 0;
    //     $mbayarpajak->sspd_input = 'WP';
    //     if ($mbayarpajak->save()) {
    //
    //         $total = $object_bill_sp2d->pokok+$object_bill_sp2d->bunga+$object_bill_sp2d->denda+$object_bill_sp2d->sanksi;
    //
    //         $dual_d = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
    //         $dbayarpajak = new DBayarPajak;
    //         $dbayarpajak->bayarpajakdetilid = $dual_d->nextid;
    //         $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
    //         $dbayarpajak->pajakuserid = $user->userid;
    //         $dbayarpajak->nilai = $total;
    //         $dbayarpajak->thnpajak = $tahunpajak;
    //         $dbayarpajak->masapajak = ltrim($masapajak, '0');
    //         $dbayarpajak->tanggal = date('Ymd');
    //         $dbayarpajak->pokok = $total;
    //         $dbayarpajak->bunga = $object_bill_sp2d->bunga;
    //         $dbayarpajak->denda = $object_bill_sp2d->denda;
    //         $dbayarpajak->sanksi = $object_bill_sp2d->sanksi;
    //         $dbayarpajak->nopd = $nop;
    //         $dbayarpajak->npwpd = $object->npwp;
    //         $dbayarpajak->no_skpd = $noSkpd;
    //         $dbayarpajak->kd_rekening = $rekening->kd_rekening;
    //         $dbayarpajak->kd_bunga = $rekening->kd_bunga;
    //         $dbayarpajak->kd_denda = $rekening->kd_denda;
    //         $dbayarpajak->kd_sanksi = $rekening->kd_sanksi;
    //         $dbayarpajak->nama_objek = $object->nama_op;
    //         $dbayarpajak->alamat_objek = $object->alamat_op;
    //
    //         $title = "Parkir";
    //         $url = request()->segment(2);
    //
    //         if ($dbayarpajak->save()) {
    //             $pdf = PDF::loadView('wp/global/cetak_kodebayar_print_to_pdf', compact('object', 'object_bill_sp2d', 'mbayarpajak', 'kode','jenissetoran','title','url'));
    //             return $pdf->stream('cetak_kodebayar_print_to_pdf.pdf');
    //         } else {
    //             session()->flash('error', 'Pembayaran PARKIR gagal.');
    //         }
    //     } else {
    //         session()->flash('error', 'Pembayaran PARKIR gagal.');
    //     }
    // }
    //
    // public function bayar_without_masa_tahun_pajak(Request $request, $jenissetoran, $nop, $kode)
    // {
    //     $user = Auth::User();
    //
    //     $object = $this->ref_sp2d($nop);
    //
    //     $object_bill_sp2d = DB::select("SELECT
    //                         POKOK,
    //                         BUNGA,
    //                         DENDA,
    //                         KENAIKAN SANKSI
    //                         FROM
    //                         VW_BILL_SP2D
    //                         WHERE
    //                         KODEOBJEK = '".$nop."'
    //                         AND KODE = '".$kode."'")[0];
    //
    //     $rekening = DB::select("SELECT
    //                 a.NPWP, a.NAMA_OP NAMA, a.ALAMAT_OP ALAMAT,
    //                 b.KD_REKENING, b.KD_SANKSI, b.KD_BUNGA, b.KD_DENDA
    //                 FROM VW_REF_SP2D a LEFT JOIN VW_REF_KODE_JENIS b
    //                 ON a.KDKLASIFIKASI = b.KD_PAJAK
    //                 WHERE a.NOP = '".$nop."'")[0];
    //
    //     $kodebayar = DB::select('select PEMBAYARAN.GENERATE_KODE_BAYAR(10) as KODE FROM DUAL')[0];
    //
    //     $dual_m = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
    //
    //     $mbayarpajak = new MBayarPajak;
    //     $mbayarpajak->bayarpajakid = $dual_m->nextid;
    //     $mbayarpajak->kodebayar = $kodebayar->kode;
    //     $mbayarpajak->kode = $kode;
    //     $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
    //     $mbayarpajak->userid = $user->userid;
    //     $mbayarpajak->carabayarid = $request->bank;
    //     $mbayarpajak->status = 0;
    //     $mbayarpajak->sspd_input = 'WP';
    //     if ($mbayarpajak->save()) {
    //         $dual_d = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
    //         $dbayarpajak = new DBayarPajak;
    //         $dbayarpajak->bayarpajakdetilid = $dual_d->nextid;
    //         $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
    //         $dbayarpajak->pajakuserid = $user->userid;
    //         $dbayarpajak->nilai = $object_bill_sp2d->pokok;
    //         $dbayarpajak->tanggal = date('Ymd');
    //         $dbayarpajak->pokok = $object_bill_sp2d->pokok;
    //         $dbayarpajak->bunga = $object_bill_sp2d->bunga;
    //         $dbayarpajak->denda = $object_bill_sp2d->denda;
    //         $dbayarpajak->sanksi = $object_bill_sp2d->sanksi;
    //         $dbayarpajak->nopd = $nop;
    //         $dbayarpajak->npwpd = $object->npwp;
    //         $dbayarpajak->no_skpd = $kode;
    //         $dbayarpajak->kd_rekening = $rekening->kd_rekening;
    //         $dbayarpajak->kd_bunga = $rekening->kd_bunga;
    //         $dbayarpajak->kd_denda = $rekening->kd_denda;
    //         $dbayarpajak->kd_sanksi = $rekening->kd_sanksi;
    //         $dbayarpajak->nama_objek = $object->nama_op;
    //         $dbayarpajak->alamat_objek = $object->alamat_op;
    //
    //         $title = "Parkir";
    //         $url = request()->segment(2);
    //
    //         if ($dbayarpajak->save()) {
    //             $pdf = PDF::loadView('wp/global/cetak_kodebayar_print_to_pdf', compact('object', 'object_bill_sp2d', 'mbayarpajak', 'title', 'url'));
    //             return $pdf->stream('cetak_kodebayar_print_to_pdf.pdf');
    //         } else {
    //             session()->flash('error', 'Pembayaran PARKIR gagal.');
    //         }
    //     } else {
    //         session()->flash('error', 'Pembayaran PARKIR gagal.');
    //     }
    // }
    //
    // public function cetak_kode_bayar($kodebayar, $nop, $kode, $jenissetoran, $masapajak, $tahunpajak)
    // {
    //     $object = $this->ref_sp2d($nop);
    //
    //     $object_bill_sp2d = DB::select("SELECT pokok, bunga, denda, sanksi FROM tbl_d_bayar_pajak WHERE bayarpajakid = (SELECT bayarpajakid FROM tbl_m_bayar_pajak WHERE kodebayar='".$kodebayar."')")[0];
    //
    //     $mbayarpajak =  MBayarPajak::where('kode', $kode)->first();
    //
    //     $title = "PARKIR";
    //     $url = request()->segment(2);
    //
    //     return view('wp/global/cetak_kodebayar_print', compact('object', 'object_bill_sp2d', 'mbayarpajak', 'nop', 'kode', 'jenissetoran', 'masapajak', 'tahunpajak', 'kodebayar', 'title', 'url'));
    // }
    //
    // public function cetak($kodebayar, $nop, $kode, $jenissetoran, $masapajak, $tahunpajak)
    // {
    //     $object = $this->ref_sp2d($nop);
    //
    //     $object_bill_sp2d = DB::select("SELECT pokok, bunga, denda, sanksi FROM tbl_d_bayar_pajak WHERE bayarpajakid = (SELECT bayarpajakid FROM tbl_m_bayar_pajak WHERE kodebayar='".$kodebayar."')")[0];
    //
    //     $mbayarpajak =  MBayarPajak::where('kode', $kode)->first();
    //
    //     $pdf = PDF::loadView('wp/global/cetak_kodebayar_print_to_pdf', compact('object', 'object_bill_sp2d', 'mbayarpajak', 'nop', 'kode', 'jenissetoran', 'masapajak', 'tahunpajak'));
    //     return $pdf->stream('cetak_kodebayar_print_to_pdf.pdf');
    // }
    //
    // public function page_setoran_masa_print(Request $request, $nop, $kode, $masapajak, $tahunpajak, $pokok, $kenaikan, $bunga, $denda, $jumlah)
    // {
    //     $user = Auth::User();
    //
    //     $parkir = $this->ref_sp2d($nop);
    //
    //     $rekening = DB::select("SELECT
    //                a.NPWP, a.NAMA_OP NAMA, a.ALAMAT_OP ALAMAT,
    //                b.KD_REKENING, b.KD_SANKSI, b.KD_BUNGA, b.KD_DENDA
    //                FROM VW_REF_SP2D a LEFT JOIN VW_REF_KODE_JENIS b
    //                ON a.KDKLASIFIKASI = b.KD_PAJAK
    //                WHERE a.NOP = '".$nop."'")[0];
    //
    //     $sspdids = DB::select("SELECT SEQ_SSPD.NEXTVAL ID FROM DUAL");
    //
    //     $id = '';
    //
    //     foreach ($sspdids as $sspdid) {
    //         $id = $sspdid->id;
    //     }
    //
    //     DB::table('TBL_M_SSPD')->insert([
    //         "sspdid" => $id,
    //         "pajakuserid" => $id,
    //         "masapajak" => ltrim($masapajak, '0'),
    //         "tahunpajak" => $tahunpajak,
    //         "ipaddress" => getIpAddress(),
    //         "noobjekpajak"=> $nop,
    //     ]);
    //
    //     if ($pokok > 0) {
    //         $sspd_details = DB::select("SELECT SEQ_SSPD_DETAIL.NEXTVAL ID from DUAL");
    //
    //         $id_sspd_detail = '';
    //
    //         foreach ($sspd_details as $sspd_detail) {
    //             $id_sspd_detail = $sspd_detail->id;
    //         }
    //
    //         $jenissetorans = DB::select("SELECT jenissetoranid FROM TBL_REF_JENIS_SETORAN where jenispajakid=".self::KODEJENISPAJAKREF." and deskripsi='Pokok' ");
    //
    //         $id_jenissetoran = '';
    //
    //         foreach ($jenissetorans as $jenissetoran) {
    //             $id_jenissetoran = $jenissetoran->jenissetoranid;
    //         }
    //
    //         DB::table('TBL_D_SSPD')->insert([
    //             "id" => $id_sspd_detail,
    //             "sspdid" => $id,
    //             "jenissetoranid" => $id_jenissetoran,
    //             "norekening" => $rekening->kd_rekening,
    //             "jumlah" => intval(str_replace(".", "", $pokok)),
    //         ]);
    //     }
    //
    //     if ($bunga > 0) {
    //         $sspd_details = DB::select("SELECT SEQ_SSPD_DETAIL.NEXTVAL ID from DUAL");
    //
    //         $id_sspd_detail = '';
    //
    //         foreach ($sspd_details as $sspd_detail) {
    //             $id_sspd_detail = $sspd_detail->id;
    //         }
    //
    //         $jenissetorans = DB::select("SELECT jenissetoranid FROM TBL_REF_JENIS_SETORAN where jenispajakid=".self::KODEJENISPAJAKREF." and deskripsi='Bunga' ");
    //
    //         $id_jenissetoran = '';
    //
    //         foreach ($jenissetorans as $jenissetoran) {
    //             $id_jenissetoran = $jenissetoran->jenissetoranid;
    //         }
    //
    //         DB::table('TBL_D_SSPD')->insert([
    //             "id" => $id_sspd_detail,
    //             "sspdid" => $id,
    //             "jenissetoranid" => $id_jenissetoran,
    //             "norekening" => $rekening->kd_bunga,
    //             "jumlah" => intval(str_replace(".", "", $bunga)),
    //         ]);
    //     }
    //
    //     if ($kenaikan > 0) {
    //         $sspd_details = DB::select("SELECT SEQ_SSPD_DETAIL.NEXTVAL ID from DUAL");
    //
    //         $id_sspd_detail = '';
    //
    //         foreach ($sspd_details as $sspd_detail) {
    //             $id_sspd_detail = $sspd_detail->id;
    //         }
    //
    //         $jenissetorans = DB::select("SELECT jenissetoranid FROM TBL_REF_JENIS_SETORAN where jenispajakid=".self::KODEJENISPAJAKREF." and deskripsi='Kenaikan' ");
    //
    //         $id_jenissetoran = '';
    //
    //         foreach ($jenissetorans as $jenissetoran) {
    //             $id_jenissetoran = $jenissetoran->jenissetoranid;
    //         }
    //
    //         DB::table('TBL_D_SSPD')->insert([
    //             "id" => $id_sspd_detail,
    //             "sspdid" => $id,
    //             "jenissetoranid" => $id_jenissetoran,
    //             "norekening" => $rekening->kd_sanksi,
    //             "jumlah" => intval(str_replace(".", "", $kenaikan)),
    //         ]);
    //     }
    //
    //     if ($denda > 0) {
    //         $sspd_details = DB::select("SELECT SEQ_SSPD_DETAIL.NEXTVAL ID from DUAL");
    //
    //         $id_sspd_detail = '';
    //
    //         foreach ($sspd_details as $sspd_detail) {
    //             $id_sspd_detail = $sspd_detail->id;
    //         }
    //
    //         $jenissetorans = DB::select("SELECT jenissetoranid FROM TBL_REF_JENIS_SETORAN where jenispajakid=".self::KODEJENISPAJAKREF." and deskripsi='Denda' ");
    //
    //         $id_jenissetoran = '';
    //
    //         foreach ($jenissetorans as $jenissetoran) {
    //             $id_jenissetoran = $jenissetoran->jenissetoranid;
    //         }
    //
    //         DB::table('TBL_D_SSPD')->insert([
    //             "id" => $id_sspd_detail,
    //             "sspdid" => $id,
    //             "jenissetoranid" => $id_jenissetoran,
    //             "norekening" => $rekening->kd_denda,
    //             "jumlah" => intval(str_replace(".", "", $denda)),
    //         ]);
    //     }
    //
    //     $kodebayar = DB::select('SELECT PEMBAYARAN.GENERATE_KODE_BAYAR(10) as KODE FROM DUAL')[0];
    //
    //     $dual_m = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
    //
    //     $mbayarpajak = new MBayarPajak;
    //     $mbayarpajak->bayarpajakid = $dual_m->nextid;
    //     $mbayarpajak->kodebayar = $kodebayar->kode;
    //     $mbayarpajak->kode = $id;
    //     $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
    //     $mbayarpajak->userid = $user->userid;
    //     $mbayarpajak->carabayarid = $request->bank;
    //     $mbayarpajak->status = 0;
    //     $mbayarpajak->sspd_input = 'WP';
    //     if ($mbayarpajak->save()) {
    //         $dual_d = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
    //         $dbayarpajak = new DBayarPajak;
    //         $dbayarpajak->bayarpajakdetilid = $dual_d->nextid;
    //         $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
    //         $dbayarpajak->pajakuserid = $user->userid;
    //         $dbayarpajak->nilai = $request->jumlah;
    //         $dbayarpajak->thnpajak = $request->tahunpajak;
    //         $dbayarpajak->masapajak = ltrim($request->masapajak, '0');
    //         $dbayarpajak->tanggal = date('Ymd');
    //         $dbayarpajak->pokok = $request->pokok;
    //         $dbayarpajak->bunga = $request->bunga;
    //         $dbayarpajak->denda = $request->denda;
    //         $dbayarpajak->sanksi = $request->kenaikan;
    //         $dbayarpajak->nopd = $nop;
    //         $dbayarpajak->npwpd = $parkir->npwp;
    //         $dbayarpajak->no_skpd = 0;
    //         $dbayarpajak->kd_rekening = $rekening->kd_rekening;
    //         $dbayarpajak->kd_bunga = $rekening->kd_bunga;
    //         $dbayarpajak->kd_denda = $rekening->kd_denda;
    //         $dbayarpajak->kd_sanksi = $rekening->kd_sanksi;
    //         $dbayarpajak->nama_objek = $parkir->nama_op;
    //         $dbayarpajak->alamat_objek = $parkir->alamat_op;
    //
    //         $mbayarpajak_first = MBayarPajak::where('bayarpajakid', $dual_m->nextid)->first();
    //
    //         if ($dbayarpajak->save()) {
    //             return view('wp/parkir/page_setoran_masa_print', compact('parkir', 'mbayarpajak_first', 'pokok', 'kenaikan', 'bunga', 'denda', 'jumlah', 'nop', 'kode', 'jenissetoran', 'masapajak', 'tahunpajak'));
    //         } else {
    //             session()->flash('error', 'Pembayaran PARKIR gagal.');
    //         }
    //     } else {
    //         session()->flash('error', 'Pembayaran PARKIR gagal.');
    //     }
    // }
    //
    // public function page_setoran_masa_print_to_pdf($nop, $id, $jenissetoran, $masapajak, $tahunpajak, $pokok, $kenaikan, $bunga, $denda)
    // {
    //     $parkir = $this->ref_sp2d($nop);
    //
    //     $mbayarpajak =  MBayarPajak::where('bayarpajakid', $id)->first();
    //
    //     $pdf = PDF::loadView('wp/parkir/page_setoran_masa_print_to_pdf', compact('parkir', 'mbayarpajak', 'nop', 'kode', 'jenissetoran', 'masapajak', 'tahunpajak', 'pokok', 'kenaikan', 'bunga', 'denda'));
    //     return $pdf->stream('page_setoran_masa_print_to_pdf.pdf');
    // }
    //
    // public function page_input_setoran_masa($nop)
    // {
    //     $url = request()->segment(2);
    //
    //     $object = $this->ref_sp2d($nop);
    //     $duedate = false;
    //     if (date('d') > 15) {
    //         $workDay = checkHolidayDate(date('15mY'));
    //         if (date('Y-m-d') > $workDay) {
    //             $duedate = true;
    //         }
    //     }
    //
    //     return view('wp/global/page_input_setoran_masa', compact('object','url', 'duedate'));
    // }
    //
    // public function page_pembayaran_setoran_masa(ValidateAddSetoranMasa $request, $nop)
    // {
    //     $object = $this->ref_sp2d($nop);
    //
    //     $sp2d = PembayaranSP2D::where('kodeobjek', $nop)->first();
    //
    //     $carabayar = CaraBayar::where('isparent', 1)->get();
    //
    //     $masapajak = ltrim($request->masapajak, '0');
    //     $tahunpajak = $request->tahunpajak;
    //
    //     $pokok = $request->pokok;
    //     $denda = $request->denda;
    //     $bunga = $request->bunga;
    //     $kenaikan = $request->kenaikan;
    //     $jumlah = $request->jumlah;
    //
    //     $title = "PARKIR";
    //     $url = "parkir";
    //
    //     return view('wp/global/page_pembayaran_setoran_masa', compact('object', 'title', 'url', 'sp2d', 'carabayar', 'tahunpajak', 'masapajak', 'pokok', 'denda', 'bunga', 'kenaikan', 'jumlah'));
    // }
    //
    // public function add_detail_pelaporan($nop)
    // {
    //     $user = Auth::user();
    //
    //     $title = 'PARKIR';
    //     $slug = 'Parkir';
    //     $url = 'parkir';
    //
    //     $klasifikasis = DB::select("SELECT ROWNUM, A .*FROM (SELECT KDKLASIFIKASI, NAMA FROM VW_REF_KLASIFIKASI WHERE KDJENISPAJAK = '11' ORDER BY KDKLASIFIKASI, NAMA ASC) A ORDER BY KDKLASIFIKASI");
    //
    //     $fasilitas = DB::select("SELECT B.*,  (SUBSTR (SATUAN,1,INSTR (SATUAN, '/', 1)-1 )) KODE
    //                              FROM TBL_REF_INFO_SPTPD B
    //                              WHERE JENISPAJAK=10");
    //
    //     $data_pembayarans = DB::select("SELECT ROWNUM, KDFASILITAS, NAMA FROM VW_REF_FASILITAS WHERE KDJENISPAJAK='11' ORDER BY KDFASILITAS ASC");
    //
    //     $data_pendukungs = DB::select("SELECT ROWNUM, ID, DESKRIPSI, ISEDIT, IDPENDUKUNG FROM TBL_REF_PDKG_SPTPD WHERE jenispajak='10' ORDER BY ID ASC");
    //
    //     $object = DB::select("SELECT p.USERID, p.DOKUMEN, k.UNITKERJA UNITKERJA,
    //                 v.* FROM VW_REF_SP2D v
    //                 LEFT JOIN TBL_D_PAJAK_USER p ON v.NOP = p.NOOBJEKPAJAK
    //                 LEFT JOIN TBL_REF_KANTOR k ON v.KODEUNIT = k.KODEUNIT_SP2D
    //                 WHERE v.NOP = '".$nop."' AND NO_KTP = $user->nik_npwp_nokehakiman ");
    //
    //     if ($object) {
    //         $object = $object[0];
    //     } else {
    //         abort(404);
    //     }
    //
    //     $tarif_pajak = DB::select("SELECT * FROM vw_ref_tarifpajak WHERE kode IN (
    //                        SELECT kdklasifikasi FROM vw_ref_sp2d WHERE nop='".$nop."')")[0];
    //
    //
    //     return view('wp/global/add_detail_pelaporan', compact('title', 'slug', 'url', 'object','klasifikasis', 'fasilitas','tarif_pajak','data_pembayarans', 'data_pendukungs'));
    // }
    //
    // public function store_pelaporan(ValidatePelaporan $request, $nop)
    // {
    //
    //     $jenispajak = "11"; // PARKIR
    //
    //     $seq_m_sptpd = DB::select("SELECT SEQ_M_SPTPD_SP2D.nextval AS vidsptpd FROM dual")[0];
    //
    //     $m_sptpd_sp2d = new MSPTPDSP2D;
    //     $m_sptpd_sp2d->id = $seq_m_sptpd->vidsptpd;
    //     $m_sptpd_sp2d->npwpd = 0;
    //     $m_sptpd_sp2d->jenispajak = $jenispajak;
    //     $m_sptpd_sp2d->idklasifikasi = $request->klasifikasiusaha;
    //     $m_sptpd_sp2d->sanksiadministrasi = intval(str_replace(".", "", $request->sanksiadministrasi));
    //     $m_sptpd_sp2d->pajaksudahbayar = intval(str_replace(".", "", $request->jumlahpajakyangtelahdibayar));
    //     $m_sptpd_sp2d->pajaklebihbayar = intval(str_replace(".", "", $request->pajaklebihbayar));
    //     $m_sptpd_sp2d->pajakkurangbayar = intval(str_replace(".", "", $request->pajakkurangbayar));
    //     $m_sptpd_sp2d->nopd = $nop;
    //     $m_sptpd_sp2d->masapajak = ltrim($request->masapajak, '0');
    //     $m_sptpd_sp2d->tahunpajak = $request->tahunpajak;
    //     $m_sptpd_sp2d->jumlahcetak = 0;
    //     $m_sptpd_sp2d->dpp = intval(str_replace(".", "", $request->dasarpengenaanpajak));
    //     $m_sptpd_sp2d->tarifpajak = $request->tarifpajak;
    //
    //     $m_sptpd_sp2d->save();
    //
    //     $data_pembayarans = DB::select("SELECT ROWNUM, KDFASILITAS, NAMA FROM VW_REF_FASILITAS WHERE KDJENISPAJAK='11' ORDER BY KDFASILITAS ASC");
    //
    //     foreach ($data_pembayarans as $data_pembayaran) {
    //             $v_pembayaran = "datapembayaran".$data_pembayaran->rownum;
    //         if(!empty($request->$v_pembayaran) || $request->$v_pembayaran > 0) {
    //             $seq_d_sptpd = DB::select("SELECT SEQ_D_BAYAR_SPTPD_SP2D.nextval AS vdsptpd FROM dual")[0];
    //             $d_bayar_sptpd_sp2d = new DBayarSPTPDSP2D;
    //             $d_bayar_sptpd_sp2d->id = $seq_d_sptpd->vdsptpd;
    //             $d_bayar_sptpd_sp2d->idsptpd = $seq_m_sptpd->vidsptpd;
    //             $d_bayar_sptpd_sp2d->idfasilitas = $data_pembayaran->kdfasilitas;
    //             $d_bayar_sptpd_sp2d->fasilitaslain = 0;
    //             $d_bayar_sptpd_sp2d->jumlah = intval(str_replace(".","",$request->$v_pembayaran));
    //             $d_bayar_sptpd_sp2d->save();
    //         }
    //     }
    //
    //     $data_pendukungs = DB::select("SELECT ROWNUM, ID, DESKRIPSI, ISEDIT, IDPENDUKUNG FROM TBL_REF_PDKG_SPTPD WHERE jenispajak='10' ORDER BY ID ASC");
    //
    //     foreach ($data_pendukungs as $data_pendukung) {
    //
    //       if(!empty($request->file('imagedokumenpendukung'.$data_pendukung->idpendukung))) {
    //         if($request->hasFile('imagedokumenpendukung'.$data_pendukung->idpendukung)) {
    //             $dokumen = $request->file('imagedokumenpendukung'.$data_pendukung->idpendukung);
    //             $folder = auth()->user()->nik_npwp_nokehakiman.'depepe';
    //             $pajakonlinefiles = config('bprd.pajakonlinefiles');
    //             $destination = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
    //             $filename = str_replace('/', '_', $data_pendukung->deskripsi).date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
    //             $dokumen->move($destination, $filename);
    //         }
    //             // $seq_d_pdkg_ptpd = DB::select("SELECT SEQ_D_PDKG_SPTPD_SP2D.nextval AS vpdkgsptpd FROM dual")[0];
    //             $sptpd_sp2d = new PdkgSPTPDSP2D;
    //             // $sptpd_sp2d->id = $seq_d_pdkg_ptpd->vpdkgsptpd;
    //             $sptpd_sp2d->idsptpd = $seq_m_sptpd->vidsptpd;
    //             $sptpd_sp2d->idpendukung = $data_pendukung->idpendukung;
    //             $sptpd_sp2d->islampiran = "0";
    //             $sptpd_sp2d->pdkglain = "0";
    //             $sptpd_sp2d->filelampiran = $filename;
    //             $sptpd_sp2d->filetype = $dokumen->getClientOriginalExtension();
    //             $sptpd_sp2d->save();
    //         }
    //
    //      }
    //
    //      $fasilitas = DB::select("SELECT * FROM tbl_ref_info_sptpd WHERE JENISPAJAK='10'");
    //
    //      foreach ($fasilitas as $fasilitas_object) {
    //              $v_fasilitas = "kodeinfo".$fasilitas_object->id;
    //              // $seq_vinfosptpd = DB::select("SELECT SEQ_TBL_INFO_SPTPD_SP2D.nextval AS VINFOSPTPD FROM dual")[0];
    //              $info_sptpd = new InfoSPTPDSP2D;
    //              // $info_sptpd->id = $seq_vinfosptpd->vinfosptpd;
    //              $info_sptpd->idsptpd  = $seq_m_sptpd->vidsptpd;
    //              $info_sptpd->kodeinfo = $fasilitas_object->kodeinfo;
    //              if($fasilitas_object->tipe == "NUMBER") {
    //                  $info_sptpd->nilai = intval(str_replace(".","",$request->$v_fasilitas));
    //              } else {
    //                  $info_sptpd->nilai = $request->$v_fasilitas;
    //              }
    //              $info_sptpd->save();
    //      }
    //
    //
    //      session()->flash('success', 'Berhasil menambahkan pelaporan!');
    //
    //      return redirect('/wp/parkir');
    //
    // }
    //
    //
    // public function kirimBerkas($id)
    // {
    //     $m_sptpd_sp2d = MSPTPDSP2D::findOrFail($id);
    //     $m_sptpd_sp2d->status = 1;
    //     $m_sptpd_sp2d->save();
    //
    //     return json_encode([
    //         "message" => "sukses kirim!"
    //     ]);
    // }
    //
    // public function hapusPelaporan($id)
    // {
    //     PdkgSPTPDSP2D::where('idsptpd', $id)->delete();
    //
    //     MSPTPDSP2D::findOrFail($id)->delete();
    //
    //     DBayarSPTPDSP2D::where('idsptpd',$id)->delete();
    //
    //     InfoSPTPDSP2D::where('idsptpd', $id)->delete();
    //
    //     return json_encode([
    //         "message" => "sukses menghapus laporan!"
    //     ]);
    // }
    //
    // public function update_pelaporan(ValidatePelaporan $request, $id, $nop, $masapajak, $tahunpajak)
    // {
    //
    //     $jenispajak = "11"; // PARKIR
    //
    //     $m_sptpd_sp2d = MSPTPDSP2D::where('id', $id)->first();
    //     $m_sptpd_sp2d->npwpd = 0;
    //     $m_sptpd_sp2d->jenispajak = $jenispajak;
    //     $m_sptpd_sp2d->idklasifikasi = $request->klasifikasiusaha;
    //     $m_sptpd_sp2d->sanksiadministrasi = intval(str_replace(".", "", $request->sanksiadministrasi));
    //     $m_sptpd_sp2d->pajaksudahbayar = intval(str_replace(".", "", $request->jumlahpajakyangtelahdibayar));
    //     $m_sptpd_sp2d->pajaklebihbayar = intval(str_replace(".", "", $request->pajaklebihbayar));
    //     $m_sptpd_sp2d->pajakkurangbayar = intval(str_replace(".", "", $request->pajakkurangbayar));
    //     $m_sptpd_sp2d->nopd = $nop;
    //     $m_sptpd_sp2d->masapajak = ltrim($masapajak, '0');
    //     $m_sptpd_sp2d->tahunpajak = $tahunpajak;
    //     $m_sptpd_sp2d->jumlahcetak = 0;
    //     $m_sptpd_sp2d->dpp = intval(str_replace(".", "", $request->dasarpengenaanpajak));
    //     $m_sptpd_sp2d->tarifpajak = $request->tarifpajak;
    //
    //     $m_sptpd_sp2d->save();
    //
    //     $data_pembayarans = DB::select("SELECT ROWNUM, KDFASILITAS, NAMA FROM VW_REF_FASILITAS WHERE KDJENISPAJAK='11' ORDER BY KDFASILITAS ASC");
    //
    //     foreach ($data_pembayarans as $data_pembayaran) {
    //             $v_pembayaran = "datapembayaran".$data_pembayaran->rownum;
    //         if(!empty($request->$v_pembayaran) || $request->$v_pembayaran > 0) {
    //             if(DBayarSPTPDSP2D::where('idsptpd', $id)->where('idfasilitas', $data_pembayaran->kdfasilitas)->count() > 0) {
    //                 $d_bayar_sptpd_sp2d = DBayarSPTPDSP2D::where('idsptpd', $id)->where('idfasilitas', $data_pembayaran->kdfasilitas)->first();
    //                 $d_bayar_sptpd_sp2d->jumlah = intval(str_replace(".","",$request->$v_pembayaran));
    //                 $d_bayar_sptpd_sp2d->save();
    //             } else {
    //                 // $seq_d_sptpd = DB::select("SELECT SEQ_D_BAYAR_SPTPD_SP2D.nextval AS vdsptpd FROM dual")[0];
    //                 $d_bayar_sptpd_sp2d = new DBayarSPTPDSP2D;
    //                 // $d_bayar_sptpd_sp2d->id = $seq_d_sptpd->vdsptpd;
    //                 $d_bayar_sptpd_sp2d->idsptpd = $id;
    //                 $d_bayar_sptpd_sp2d->idfasilitas = $data_pembayaran->kdfasilitas;
    //                 $d_bayar_sptpd_sp2d->fasilitaslain = 0;
    //                 $d_bayar_sptpd_sp2d->jumlah = intval(str_replace(".","",$request->$v_pembayaran));
    //                 $d_bayar_sptpd_sp2d->save();
    //             }
    //         } else {
    //             if(DBayarSPTPDSP2D::where('idsptpd', $id)->where('idfasilitas', $data_pembayaran->kdfasilitas)->count() > 0) {
    //                $d_bayar_sptpd_sp2d = DBayarSPTPDSP2D::where('idsptpd', $id)->where('idfasilitas', $data_pembayaran->kdfasilitas)->first();
    //                $d_bayar_sptpd_sp2d->jumlah = intval(str_replace(".","",$request->$v_pembayaran));
    //                $d_bayar_sptpd_sp2d->save();
    //             }
    //         }
    //     }
    //
    //     $data_pendukungs = DB::select("SELECT ROWNUM, ID, DESKRIPSI, ISEDIT, IDPENDUKUNG FROM TBL_REF_PDKG_SPTPD WHERE jenispajak='10' ORDER BY ID ASC");
    //
    //     foreach ($data_pendukungs as $data_pendukung) {
    //
    //       if(!empty($request->file('imagedokumenpendukung'.$data_pendukung->id))) {
    //         if($request->hasFile('imagedokumenpendukung'.$data_pendukung->id)) {
    //             $dokumen = $request->file('imagedokumenpendukung'.$data_pendukung->id);
    //             $folder = auth()->user()->nik_npwp_nokehakiman.'depepe';
    //             $pajakonlinefiles = config('bprd.pajakonlinefiles');
    //             $destination = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
    //             $filename = str_replace('/', '_', $data_pendukung->deskripsi).date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
    //             $dokumen->move($destination, $filename);
    //          }
    //            if(PdkgSPTPDSP2D::where('idsptpd', $id)->where('idpendukung', $data_pendukung->idpendukung)->count() > 0) {
    //             $sptpd_sp2d = PdkgSPTPDSP2D::where('idsptpd', $id)->where('idpendukung', $data_pendukung->idpendukung)->first();
    //             $sptpd_sp2d->idpendukung = $data_pendukung->idpendukung;
    //             $sptpd_sp2d->islampiran = "0";
    //             $sptpd_sp2d->pdkglain = "0";
    //             $sptpd_sp2d->filelampiran = $filename;
    //             $sptpd_sp2d->filetype = $dokumen->getClientOriginalExtension();
    //             $sptpd_sp2d->save();
    //             } else {
    //             // $seq_d_pdkg_ptpd = DB::select("SELECT SEQ_D_PDKG_SPTPD_SP2D.nextval AS vpdkgsptpd FROM dual")[0];
    //             $sptpd_sp2d = new PdkgSPTPDSP2D;
    //             // $sptpd_sp2d->id = $seq_d_pdkg_ptpd->vpdkgsptpd;
    //             $sptpd_sp2d->idsptpd = $id;
    //             $sptpd_sp2d->idpendukung = $data_pendukung->idpendukung;
    //             $sptpd_sp2d->islampiran = "0";
    //             $sptpd_sp2d->pdkglain = "0";
    //             $sptpd_sp2d->filelampiran = $filename;
    //             $sptpd_sp2d->filetype = $dokumen->getClientOriginalExtension();
    //             $sptpd_sp2d->save();
    //             }
    //         }
    //
    //
    //          session()->flash('success', 'Berhasil mengubah pelaporan!');
    //
    //          return redirect('/wp/parkir');
    //
    //      }
    //
    //
    //
    //     $fasilitas = DB::select("SELECT * FROM TBL_REF_INFO_SPTPD WHERE JENISPAJAK='10'");
    //
    //     foreach ($fasilitas as $fasilitas_object) {
    //           $v_fasilitas = "kodeinfo".$fasilitas_object->id;
    //           $info_sptpd = InfoSPTPDSP2D::where('idsptpd', $id)->first();
    //           $info_sptpd->kodeinfo = $fasilitas_object->kodeinfo;
    //           $info_sptpd->nilai = $request->$v_fasilitas;
    //
    //               if($fasilitas_object->tipe == "NUMBER") {
    //                 $info_sptpd->nilai = intval(str_replace(".","",$request->$v_fasilitas));
    //               } else {
    //                 $info_sptpd->nilai = $request->$v_fasilitas;
    //               }
    //
    //           $info_sptpd->save();
    //      }
    //
    // }
    //
    // public function getJumlahPajakYangTelahDibayar($nop, $masapajak, $tahunpajak)
    // {
    //     $jumlahPajakYangTelahDibayar = DB::select("SELECT sum(pokok+kenaikan+denda+bunga) jumlahbayar FROM vw_bill_sp2d WHERE kodeobjek='".$nop."'
    //                                                AND substr(periode,2,4)=$tahunpajak AND substr(periode,6,2)=$masapajak
    //                                                AND status='SUDAH BAYAR'")[0];
    //     return json_encode($jumlahPajakYangTelahDibayar);
    // }
    //
    // public function validate_masa_pajak($nop, $masapajak, $tahunpajak)
    // {
    //     $validate_masa_pajak = DB::select("SELECT count(*) AS laporan FROM tbl_m_sptpd_sp2d WHERE nopd='".$nop."' and masapajak=$masapajak AND tahunpajak=$tahunpajak")[0];
    //
    //     return json_encode($validate_masa_pajak);
    // }
    //
    // public function cetak_pelaporan_sptpd($id, $nop, $masapajak, $tahunpajak)
    // {
    //     $object = $this->ref_sp2d($nop);
    //
    //     $get_detail_objects_pelaporan = DB::select("SELECT a.*, b.*, C.NAMA FROM
    //                                                  tbl_d_bayar_sptpd_sp2d a,
    //                                                  tbl_m_sptpd_sp2d b,
    //                                                  VW_REF_FASILITAS c
    //                                                  WHERE A.IDSPTPD=B.ID
    //                                                  AND A.IDFASILITAS=C.KDFASILITAS
    //                                                  AND B.ID = $id
    //                                                  AND B.NOPD='".$nop."'
    //                                                  AND B.TAHUNPAJAK=$tahunpajak
    //                                                  AND B.MASAPAJAK=$masapajak");
    //     $title = "Parkir";
    //
    //     $data_pembayaran = DB::select("SELECT * FROM tbl_m_sptpd_sp2d WHERE nopd='".$nop."' AND masapajak=$masapajak AND tahunpajak=$tahunpajak");
    //
    //     if($data_pembayaran) {
    //         $data_pembayaran = $data_pembayaran[0];
    //     } else {
    //         abort(404);
    //     }
    //
    //     $data_pendukungs = DB::select("SELECT * FROM TBL_REF_PDKG_SPTPD R LEFT JOIN (SELECT IDPENDUKUNG, FILELAMPIRAN, ROWNUM FROM TBL_D_PDKG_SPTPD_SP2D WHERE IDSPTPD IN (SELECT ID FROM TBL_M_SPTPD_SP2D WHERE id=$id AND NOPD='".$nop."' AND MASAPAJAK=$masapajak AND TAHUNPAJAK=$tahunpajak)) D ON R.IDPENDUKUNG = D.IDPENDUKUNG WHERE R.JENISPAJAK = '10' ORDER BY R.IDPENDUKUNG");
    //
    //     $tarif_pajak = DB::select("SELECT * FROM vw_ref_tarifpajak WHERE kode IN (
    //                                SELECT kdklasifikasi FROM vw_ref_sp2d WHERE nop='".$nop."')")[0];
    //
    //     $pdf = PDF::loadView('pdf/cetak_laporan_sptpd', compact('object', 'title','get_detail_objects_pelaporan', 'data_pembayaran', 'data_pendukungs', 'tarif_pajak', 'masapajak', 'tahunpajak'));
    //     return $pdf->stream('pdf/cetak_laporan_sptpd.pdf');
    // }
    //
    // public function get_detail_objects_pelaporan($nop)
    // {
    //     $detail_objects_pelaporans = DB::select("SELECT A.*, B.KETERANGAN  FROM TBL_M_SPTPD_SP2D A
    //         LEFT JOIN TBL_REF_STATUS_SPTPD B ON B.ID=A.STATUS WHERE NOPD= '".$nop."'");
    //
    //     return response()->json([
    //         "detailObjectLaporan" => $detail_objects_pelaporans
    //     ]);
    // }
    //
    // public function detail_pelaporan_modal($nop, $id, $masapajak, $tahunpajak)
    // {
    //
    //         $object = $this->ref_sp2d($nop);
    //
    //         $klasifikasis = DB::select("SELECT ROWNUM, A .*FROM (SELECT KDKLASIFIKASI, NAMA FROM VW_REF_KLASIFIKASI WHERE KDJENISPAJAK = '11' ORDER BY KDKLASIFIKASI, NAMA ASC) A ORDER BY KDKLASIFIKASI");
    //
    //         $fasilitas = DB::select("SELECT * from tbl_ref_info_sptpd a
    //                                 left join TBL_INFO_SPTPD_SP2D b on B.KODEINFO =A.KODEINFO and b.idsptpd=$id order by a.kodeinfo");
    //
    //
    //         $data_pembayarans = DB::select("SELECT ROWNUM,C.* FROM (SELECT KDFASILITAS, NAMA, NVL(B.JUMLAH,0) AS JUMLAH FROM VW_REF_FASILITAS
    //                                         LEFT JOIN
    //                                         TBL_D_BAYAR_SPTPD_SP2D B ON B.IDFASILITAS=KDFASILITAS
    //                                         AND B.IDSPTPD IN (
    //                                         SELECT ID FROM TBL_M_SPTPD_SP2D WHERE id=$id AND NOPD='".$nop."'
    //                                         AND MASAPAJAK=$masapajak AND TAHUNPAJAK=$tahunpajak)
    //                                         WHERE KDJENISPAJAK='11' ORDER BY KDFASILITAS )C");
    //
    //         $trFasilitas = "";
    //
    //         foreach ($fasilitas as $key => $fasilitas_object) {
    //
    //             if ($fasilitas_object->tipe == "TEXT") {
    //                 $nilaiFasilitas = $fasilitas_object->nilai;
    //             } else {
    //                 $nilaiFasilitas = fnumber($fasilitas_object->nilai);
    //             }
    //
    //             $trFasilitas .= "<tr>".
    //                                 "<td>". $fasilitas_object->nama ."</td>".
    //                                 "<td style='text-align:right;'>". $nilaiFasilitas ."</td>".
    //                                 "<td>". $fasilitas_object->satuan ."</td>".
    //                             "</tr>";
    //         }
    //
    //         $tr = "";
    //
    //         foreach ($data_pembayarans as $data_pembayaran) {
    //             $tr .=  "<tr>".
    //                         "<td>". $data_pembayaran->rownum .' ) '. $data_pembayaran->nama ."</td>".
    //                         "<td style='text-align: right;' class='data-pembayaran'>". fnumber($data_pembayaran->jumlah) ."</td>".
    //                     "</tr>";
    //         }
    //
    //         $div = "";
    //
    //         $folder = auth()->user()->nik_npwp_nokehakiman.'depepe';
    //
    //         $data_pendukungs = DB::select("SELECT * FROM TBL_REF_PDKG_SPTPD R LEFT JOIN (SELECT IDPENDUKUNG, FILELAMPIRAN, ROWNUM FROM TBL_D_PDKG_SPTPD_SP2D WHERE IDSPTPD IN (SELECT ID FROM TBL_M_SPTPD_SP2D WHERE id=$id AND NOPD='".$nop."' AND MASAPAJAK=$masapajak AND TAHUNPAJAK=$tahunpajak)) D ON R.IDPENDUKUNG = D.IDPENDUKUNG WHERE R.JENISPAJAK = '05' ORDER BY R.IDPENDUKUNG");
    //
    //         foreach ($data_pendukungs as $data_pendukung) {
    //
    //             if ($data_pendukung->filelampiran) {
    //                 $filelampiran = '<a href="'.url('/images/WP/'.$folder.'/'.$data_pendukung->filelampiran).'" target="_blank">  <img src="'.url('/images/WP/'.$folder.'/'.$data_pendukung->filelampiran).'" class="img-responsive thumbnail" id="display-image-dokumen-pendukung'.$data_pendukung->id.'" style="max-width: 80%; max-height: 80px; cursor: pointer;"></a>';
    //             } else {
    //                 $filelampiran ='<img src="'.asset('/images/no-image.jpg').'" class="img-responsive thumbnail" id="display-image-dokumen-pendukung'.$data_pendukung->id.'" style="max-width: 80%; max-height: 80px; cursor: pointer;" onclick="upload_dokumen_pendukung('.$data_pendukung->id.')">';
    //             }
    //
    //             $div .= '<div class="row clearfix data-pendukung">'.
    //                 '<div class="col-xs-3">'.
    //                      $filelampiran.
    //                     '<input type="file" name="imagedokumenpendukung'.$data_pendukung->id.'" id="imagedokumenpendukung'.$data_pendukung->id.'" style="display: none;" accept="image/*;capture=camera" />'.
    //                '</div>'.
    //                 '<div class="col-xs-9">'
    //                     .'<p class="m-b-10 font-bold">'. $data_pendukung->deskripsi .'</p>'.
    //                      '<p>'.$data_pendukung->filelampiran.'</p>'.
    //                     '<span id="filename-dokumen-pendukung'.$data_pendukung->idpendukung.'">'.'</span>'.
    //                 '</div>'.
    //             '</div>';
    //         }
    //
    //
    //         $tarif_pajak = DB::select("SELECT * FROM vw_ref_tarifpajak WHERE kode IN (
    //                                    SELECT kdklasifikasi FROM vw_ref_sp2d WHERE nop='".$nop."')")[0];
    //
    //
    //         $m_sptpd_sp2d = DB::select("SELECT * FROM TBL_M_SPTPD_SP2D WHERE id=$id AND NOPD='".$nop."' AND MASAPAJAK=$masapajak AND TAHUNPAJAK=$tahunpajak")[0];
    //         $m_sptpd_sp2d->pajakterutang = fnumber(($m_sptpd_sp2d->dpp*$tarif_pajak->tarifpajak/100));
    //         $m_sptpd_sp2d->dpp = fnumber($m_sptpd_sp2d->dpp);
    //         $m_sptpd_sp2d->sanksiadministrasi = fnumber($m_sptpd_sp2d->sanksiadministrasi);
    //         $m_sptpd_sp2d->pajaksudahbayar = fnumber($m_sptpd_sp2d->pajaksudahbayar);
    //         $m_sptpd_sp2d->pajakkurangbayar = fnumber($m_sptpd_sp2d->pajakkurangbayar);
    //         $m_sptpd_sp2d->pajaklebihbayar = fnumber($m_sptpd_sp2d->pajaklebihbayar);
    //
    //         return response()->json([
    //             "object" => $object,
    //             "klasifikasis" => $klasifikasis,
    //             "trFasilitas"  => $trFasilitas,
    //             "checkFasilitas" => $fasilitas,
    //             "dataPembayarans" => $tr,
    //             "MSPTPDSP2D" => $m_sptpd_sp2d,
    //             "dataPendukungs" => $div,
    //             "tarifPajak" => $tarif_pajak
    //         ]);
    //
    //
    // }
    //
    // protected function ref_sp2d($nop)
    // {
    //
    //     $user = Auth::user();
    //
    //     $ref_sp2d =  DB::select("SELECT p.USERID, p.DOKUMEN, k.UNITKERJA UNITKERJA,
    //                         v.* FROM VW_REF_SP2D v
    //                         LEFT JOIN TBL_D_PAJAK_USER p ON v.NOP = p.NOOBJEKPAJAK
    //                         LEFT JOIN TBL_REF_KANTOR k ON v.KODEUNIT = k.KODEUNIT_SP2D
    //                         WHERE v.NOP = '".$nop."' AND NO_KTP = $user->nik_npwp_nokehakiman");
    //
    //     if($ref_sp2d) {
    //         return $ref_sp2d = $ref_sp2d[0];
    //     } else {
    //        abort(404);
    //     }
    //
    // }
    //
    //
    // public function edit_pelaporan_sptpd($nop, $id, $masapajak, $tahunpajak)
    // {
    //     $title = 'PARKIR';
    //     $slug = 'Parkir';
    //     $url = 'parkir';
    //
    //     $object = $this->ref_sp2d($nop);
    //
    //     $klasifikasis = DB::select("SELECT ROWNUM, A .*FROM (SELECT KDKLASIFIKASI, NAMA FROM VW_REF_KLASIFIKASI WHERE KDJENISPAJAK = '11' ORDER BY KDKLASIFIKASI, NAMA ASC) A ORDER BY KDKLASIFIKASI");
    //
    //     $fasilitas = DB::select("SELECT a.*, B.NAMA, B.SATUAN, B.TIPE FROM TBL_INFO_SPTPD_SP2D a
    //                              LEFT JOIN tbl_ref_info_sptpd b ON B.KODEINFO=A.KODEINFO
    //                              WHERE idsptpd IN
    //                             (SELECT ID FROM tbl_m_sptpd_sp2d WHERE id=$id AND NOPD='".$nop."' AND tahunpajak=$tahunpajak AND masapajak=$masapajak)");
    //
    //     $data_pembayarans = DB::select("SELECT ROWNUM,C.* FROM (SELECT KDFASILITAS, NAMA, NVL(B.JUMLAH,0) AS JUMLAH FROM VW_REF_FASILITAS
    //                             LEFT JOIN
    //                             TBL_D_BAYAR_SPTPD_SP2D B ON B.IDFASILITAS=KDFASILITAS
    //                             AND B.IDSPTPD IN (
    //                             SELECT ID FROM TBL_M_SPTPD_SP2D WHERE id=$id AND NOPD='".$nop."'
    //                             AND MASAPAJAK=$masapajak AND TAHUNPAJAK=$tahunpajak)
    //                             WHERE KDJENISPAJAK='11' ORDER BY KDFASILITAS )C");
    //
    //     $m_sptpd_sp2d = DB::select("SELECT * FROM TBL_M_SPTPD_SP2D WHERE id=$id AND NOPD='".$nop."' AND MASAPAJAK=$masapajak AND TAHUNPAJAK=$tahunpajak");
    //
    //     if($m_sptpd_sp2d) {
    //       $m_sptpd_sp2d = $m_sptpd_sp2d[0];
    //     } else {
    //       abort(404);
    //     }
    //
    //     $data_pendukungs = DB::select("SELECT * FROM TBL_REF_PDKG_SPTPD R LEFT JOIN (SELECT IDPENDUKUNG, FILELAMPIRAN, ROWNUM FROM TBL_D_PDKG_SPTPD_SP2D WHERE IDSPTPD IN (SELECT ID FROM TBL_M_SPTPD_SP2D WHERE id=$id AND NOPD='".$nop."' AND MASAPAJAK=$masapajak AND TAHUNPAJAK=$tahunpajak)) D ON R.IDPENDUKUNG = D.IDPENDUKUNG WHERE R.JENISPAJAK = '10' ORDER BY R.IDPENDUKUNG");
    //
    //     $tarif_pajak = DB::select("SELECT * FROM vw_ref_tarifpajak WHERE kode IN (
    //                                SELECT kdklasifikasi FROM vw_ref_sp2d WHERE nop='".$nop."')")[0];
    //
    //     return view('wp/global/edit_detail_pelaporan', compact("m_sptpd_sp2d","url","title","slug", "object", "klasifikasis", "fasilitas","data_pembayarans", "data_pendukungs", "data_pendukung_images", "tarif_pajak", "tahunpajak", "masapajak"));
    // }
    //
    // public function mass_insert() {
    //     $title = 'PARKIR';
    //     $url = 'parkir';
    //     $kode = self::KODEJENISPAJAKREF;
    //     $objects= MSPTPDBulk::where('entriby', Auth::user()->nik_npwp_nokehakiman)->get();
    //     return view('wp.global.mass_insert',compact('title','url','objects', 'kode'));
    // }
    //
    // public function template(){
    //     $pendukungs = RefPDKGSPTPD::where('jenispajak',self::KODEJENISPAJAKREF)->orderBy('idpendukung','asc')->get();
    //     $details = Fasilitas::where('kdjenispajak', self::KODEJENISPAJAKSP2D)->orderBy('kdfasilitas','asc')->get();
    //     return (new TemplateExport($pendukungs, $details))->download('Template SP2D - '.self::JENISPAJAK.'.xlsx');
    // }

}
