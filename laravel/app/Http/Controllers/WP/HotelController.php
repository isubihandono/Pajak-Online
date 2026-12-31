<?php

namespace App\Http\Controllers\wp;

use Illuminate\Http\Request;

use App\Http\Requests\ValidateAddSetoranMasa;
use App\Http\Requests\ValidatePelaporan;

use App\Http\Controllers\Controller;

use App\Model\CaraBayar;
use App\Model\MBayarPajak;
use App\Model\DBayarPajak;
use App\Model\BillSP2D;
use App\Model\MSPTPDSP2D;
use App\Model\InfoSPTPDSP2D;
use App\Model\DBayarSPTPDSP2D;
use App\Model\PdkgSPTPDSP2D;
use App\Model\PNAListPenerima;
use App\Model\Fasilitas;
use App\Model\PembayaranSP2D;
use App\Model\MSPTPDBulk;
use App\Model\RefSP2D;
use App\Model\RefPDKGSPTPD;
use App\Model\DSSPD;
use App\Model\MSSPD;

use Auth, DB, PDF, Validator, Importer, Zipper, Zip;
use App\Exports\TemplateExport;

class HotelController extends Controller
{
    // const JENISPAJAK="Hotel";
    // const KODEJENISPAJAKSP2D="04";
    // const KODEJENISPAJAKREF="05";
    //
    // private $title;
    // private $slug;

    // public function __construct()
    // {
    //     $this->middleware('auth:web');
    //     $this->title = 'HOTEL';
    //     $this->slug = strtolower($this->title);
    // }
    //
    // public function index()
    // {
    //     $user = Auth::User();
    //     $title = $this->title;
    //     $slug = $this->slug;
    //     $objects = RefSP2D::where('kdjenispajak', self::KODEJENISPAJAKSP2D)->where('no_ktp', $user->nik_npwp_nokehakiman)->get();
    //
    //     dd('test');
    //
    //     return view('wp/global/index', compact('objects', 'user', 'title', 'slug'));
    // }
    //
    // public function kodebayar($nop, $kode)
    // {
    //     dd('test');
    //
    //     $title = $this->title;
    //     $slug = $this->slug;
    //     $object = ref_sp2d($nop);
    //     $bill_sp2d = bill_sp2d($nop, $kode);
    //     if (checkmpajak($kode)) {
    //         abort(404);
    //     }
    //
    //     return view('wp/hotel/kodebayar', compact('title', 'slug', 'object', 'bill_sp2d'));
    // }
    //
    // public function bayar(Request $request, $nop, $kode)
    // {
    //     dd('test');
    //
    //     $title = $this->title;
    //     $slug = $this->slug;
    //     $user = Auth::User();
    //     $object = ref_sp2d($nop);
    //     $bill_sp2d = bill_sp2d($nop, $kode);
    //     if (checkmpajak($kode)) {
    //         return redirect('404');
    //     }
    //
    //     $mbayarpajak = new MBayarPajak;
    //     $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
    //     $mbayarpajak->kodebayar = kodebayar(self::KODEJENISPAJAKREF);
    //     $mbayarpajak->kode = $kode;
    //     $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
    //     $mbayarpajak->userid = $user->userid;
    //     $mbayarpajak->carabayarid = $request->bank;
    //     $mbayarpajak->status = 0;
    //     $mbayarpajak->sspd_input = 'WP';
    //
    //     if ($mbayarpajak->save()) {
    //         $total = $bill_sp2d->pokok+$bill_sp2d->bunga+$bill_sp2d->denda+$bill_sp2d->sanksi;
    //         $dbayarpajak = new DBayarPajak;
    //         $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
    //         $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
    //         $dbayarpajak->pajakuserid = $user->userid;
    //         $dbayarpajak->nilai = $total;
    //         $dbayarpajak->thnpajak = $bill_sp2d->pembayaranSP2D->tahunpajak;
    //         $dbayarpajak->masapajak = $bill_sp2d->pembayaranSP2D->masapajak;
    //         $dbayarpajak->tanggal = date('Ymd');
    //         $dbayarpajak->pokok = $bill_sp2d->pokok;
    //         $dbayarpajak->bunga = $bill_sp2d->bunga;
    //         $dbayarpajak->denda = $bill_sp2d->denda;
    //         $dbayarpajak->sanksi = $bill_sp2d->sanksi;
    //         $dbayarpajak->nopd = $nop;
    //         $dbayarpajak->npwpd = $object->npwp;
    //         $dbayarpajak->no_skpd = $kode;
    //         $dbayarpajak->kd_rekening = $object->kodejenis->kd_rekening;
    //         $dbayarpajak->kd_bunga = $object->kodejenis->kd_bunga;
    //         $dbayarpajak->kd_denda = $object->kodejenis->kd_denda;
    //         $dbayarpajak->kd_sanksi = $object->kodejenis->kd_sanksi;
    //         $dbayarpajak->nama_objek = $object->nama_op;
    //         $dbayarpajak->alamat_objek = $object->alamat_op;
    //
    //         $url = request()->segment(2);
    //
    //         if ($dbayarpajak->save()) {
    //             return redirect('wp/'.$slug.'/cetak_kodebayar/'.$mbayarpajak->kodebayar);
    //         } else {
    //             session()->flash('error', 'Pembayaran '.$title.' gagal.');
    //         }
    //     } else {
    //         session()->flash('error', 'Pembayaran '.$title.' gagal.');
    //     }
    // }
    //
    // public function cetak_kodebayar($kodebayar)
    // {
    //     dd('test');
    //
    //     $title = $this->title;
    //     $slug = $this->slug;
    //     $mbayarpajak = MBayarPajak::where('kodebayar', $kodebayar)->first();
    //     if (!$mbayarpajak) {
    //         abort(404);
    //     }
    //
    //
    //     $object = ref_sp2d($mbayarpajak->dbayarpajak->nopd);
    //
    //     return view('wp.global.cetak_kodebayar_print', compact('title', 'slug', 'object', 'mbayarpajak'));
    // }
    //
    // public function cetak_kodebayar_pdf($kodebayar)
    // {
    //     dd('test');
    //
    //     $title = $this->title;
    //     $slug = $this->slug;
    //     $mbayarpajak = MBayarPajak::where('kodebayar', $kodebayar)->first();
    //     if (!$mbayarpajak) {
    //         abort(404);
    //     }
    //
    //     $object = ref_sp2d($mbayarpajak->dbayarpajak->nopd);
    //
    //     $pdf = PDF::loadView('wp/global/cetak_kodebayar_print_to_pdf', compact('title', 'object', 'mbayarpajak'));
    //     return $pdf->stream('cetak_kodebayar_print_to_pdf.pdf');
    // }
    //
    // public function input_setoran_masa($nop)
    // {
    //     dd('test');
    //
    //     $url = request()->segment(2);
    //     $object = ref_sp2d($nop);
    //     $duedate = false;
    //     if (date('d') > 15) {
    //         $workDay = checkHolidayDate(date('15mY'));
    //         if (date('Y-m-d') > $workDay) {
    //             $duedate = true;
    //         }
    //     }
    //     $jenissetoran = jenisSetoran(self::KODEJENISPAJAKREF);
    //
    //     return view('wp/global/page_input_setoran_masa', compact('object', 'url', 'duedate', 'jenissetoran'));
    // }
    //
    // public function pembayaran_setoran_masa(Request $request)
    // {
    //
    //     dd('test');
    //
    //     $title = $this->title;
    //     $slug = $this->slug;
    //     $object = ref_sp2d($request->nop);
    //     $jenissetoran = jenisSetoran(self::KODEJENISPAJAKREF);
    //
    //     $data['masapajak'] = $request->masapajak;
    //     $data['tahunpajak'] = $request->tahunpajak;
    //     $data['jumlah'] = preg_replace("/[^0-9]/", "", $request->jumlah);
    //     $data['terbilang'] = terbilang($data['jumlah']);
    //     foreach ($jenissetoran as $jenis) {
    //         $setoran = 'setoran'.$jenis->jenissetoranid;
    //         $data['setoran'.$jenis->jenissetoranid] = preg_replace("/[^0-9]/", "", $request->$setoran);
    //     }
    //
    //     $carabayar = CaraBayar::where('isparent', 1)->get();
    //
    //     return view('wp/global/page_pembayaran_setoran_masa', compact('object', 'title', 'slug', 'carabayar', 'jenissetoran', 'data'));
    // }
    //
    // public function simpan_setoran_masa(Request $request)
    // {
    //
    //     dd('test');
    //
    //     $title = $this->title;
    //     $slug = $this->slug;
    //     $user = Auth::User();
    //     $object = ref_sp2d($request->nop);
    //     $msspd = new MSSPD;
    //     $msspd->sspdid = sequences('SEQ_SSPD');
    //     $msspd->pajakuserid = $msspd->sspdid;
    //     $msspd->masapajak = $request->masapajak;
    //     $msspd->tahunpajak = $request->tahunpajak;
    //     $msspd->ipaddress = $request->ip();
    //     $msspd->noobjekpajak = $request->nop;
    //     if ($msspd->save()) {
    //         $pokok = 0;
    //         $bunga = 0;
    //         $denda = 0;
    //         $sanksi = 0;
    //         $jenissetoran = jenisSetoran(self::KODEJENISPAJAKREF);
    //         foreach ($jenissetoran as $jenis) {
    //             $setoran = 'setoran'.$jenis->jenissetoranid;
    //             $dsspd = new DSSPD;
    //             $dsspd->id = sequences('SEQ_SSPD_DETAIL');
    //             $dsspd->sspdid = $msspd->sspdid;
    //             $dsspd->jenissetoranid = $jenis->jenissetoranid;
    //             $dsspd->norekening = $object->kodejenis->kd_rekening;
    //             $dsspd->jumlah = $request->$setoran;
    //             $dsspd->save();
    //             if ($jenis->jenissetoran == 'pokok')
    //                 $pokok += $dsspd->jumlah;
    //             if ($jenis->jenissetoran == 'bunga')
    //                 $bunga += $dsspd->jumlah;
    //             if ($jenis->jenissetoran == 'denda')
    //                 $denda += $dsspd->jumlah;
    //             if ($jenis->jenissetoran == 'sanksi')
    //                 $sanksi += $dsspd->jumlah;
    //         }
    //
    //         $mbayarpajak = new MBayarPajak;
    //         $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
    //         $mbayarpajak->kodebayar = kodebayar(self::KODEJENISPAJAKREF);
    //         $mbayarpajak->kode = $msspd->sspdid;
    //         $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
    //         $mbayarpajak->userid = $user->userid;
    //         $mbayarpajak->carabayarid = $request->bank;
    //         $mbayarpajak->status = 0;
    //         $mbayarpajak->sspd_input = 'WP';
    //         if ($mbayarpajak->save()) {
    //             $dbayarpajak = new DBayarPajak;
    //             $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
    //             $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
    //             $dbayarpajak->pajakuserid = $user->userid;
    //             $dbayarpajak->nilai = $request->jumlah;
    //             $dbayarpajak->thnpajak = $request->tahunpajak;
    //             $dbayarpajak->masapajak = $request->masapajak;
    //             $dbayarpajak->tanggal = date('Ymd');
    //             $dbayarpajak->pokok = $pokok;
    //             $dbayarpajak->bunga = $bunga;
    //             $dbayarpajak->denda = $denda;
    //             $dbayarpajak->sanksi = $sanksi;
    //             $dbayarpajak->nopd = $object->nop;
    //             $dbayarpajak->npwpd = $object->npwp;
    //             $dbayarpajak->no_skpd = 0;
    //             $dbayarpajak->kd_rekening = $object->kodejenis->kd_rekening;
    //             $dbayarpajak->kd_bunga = $object->kodejenis->kd_bunga;
    //             $dbayarpajak->kd_denda = $object->kodejenis->kd_denda;
    //             $dbayarpajak->kd_sanksi = $object->kodejenis->kd_sanksi;
    //             $dbayarpajak->nama_objek = $object->nama_op;
    //             $dbayarpajak->alamat_objek = $object->alamat_op;
    //             if ($dbayarpajak->save()) {
    //                 return redirect('wp/'.$slug.'/cetak_kodebayar/'.$mbayarpajak->kodebayar);
    //             } else {
    //                 session()->flash('error', 'Pembayaran '.$title.' gagal.');
    //             }
    //         } else {
    //             session()->flash('error', 'Pembayaran '.$title.' gagal.');
    //         }
    //     }
    // }
    //
    // public function add_detail_pelaporan($nop)
    // {
    //
    //     dd('test');
    //
    //     $title = $this->title;
    //     $slug = $this->slug;
    //     $user = Auth::User();
    //
    //     $klasifikasis = DB::select("SELECT ROWNUM, A .*FROM (SELECT KDKLASIFIKASI, NAMA FROM VW_REF_KLASIFIKASI WHERE KDJENISPAJAK = '04' ORDER BY KDKLASIFIKASI, NAMA ASC) A ORDER BY KDKLASIFIKASI");
    //
    //     $fasilitas = DB::select("SELECT B.*,  (SUBSTR (SATUAN,1,INSTR (SATUAN, '/', 1)-1 )) KODE
    //                              FROM TBL_REF_INFO_SPTPD B
    //                              WHERE JENISPAJAK=05");
    //
    //     $data_pembayarans = DB::select("SELECT ROWNUM, KDFASILITAS, NAMA FROM VW_REF_FASILITAS WHERE KDJENISPAJAK='04' ORDER BY KDFASILITAS ASC");
    //
    //     $data_pendukungs = DB::select("SELECT ROWNUM, ID, DESKRIPSI, ISEDIT, IDPENDUKUNG FROM TBL_REF_PDKG_SPTPD WHERE jenispajak='05' ORDER BY ID ASC");
    //
    //     $object = ref_sp2d($nop);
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
    //     dd('test');
    //
    //     $jenispajak = "04"; // HOTEL
    //
    //     $hotel = ref_sp2d($nop);
    //
    //     $seq_m_sptpd_sp2d = sequences("SEQ_M_SPTPD_SP2D");
    //
    //     $m_sptpd_sp2d = new MSPTPDSP2D;
    //     $m_sptpd_sp2d->id = $seq_m_sptpd_sp2d;
    //     $m_sptpd_sp2d->npwpd = $hotel->npwp;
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
    //     $data_pembayarans = DB::select("SELECT ROWNUM, KDFASILITAS, NAMA FROM VW_REF_FASILITAS WHERE KDJENISPAJAK='04' ORDER BY KDFASILITAS ASC");
    //
    //     foreach ($data_pembayarans as $data_pembayaran) {
    //             $v_pembayaran = "datapembayaran".$data_pembayaran->rownum;
    //         if(!empty($request->$v_pembayaran) || $request->$v_pembayaran > 0) {
    //             // $seq_d_bayar_sptpd_sp2d = sequences('SEQ_D_BAYAR_SPTPD_SP2D');
    //             $d_bayar_sptpd_sp2d = new DBayarSPTPDSP2D;
    //             // $d_bayar_sptpd_sp2d->id = $seq_d_bayar_sptpd_sp2d;
    //             $d_bayar_sptpd_sp2d->idsptpd = $seq_m_sptpd_sp2d;
    //             $d_bayar_sptpd_sp2d->idfasilitas = $data_pembayaran->kdfasilitas;
    //             $d_bayar_sptpd_sp2d->fasilitaslain = 0;
    //             $d_bayar_sptpd_sp2d->jumlah = intval(str_replace(".","",$request->$v_pembayaran));
    //             $d_bayar_sptpd_sp2d->save();
    //         }
    //     }
    //
    //     $data_pendukungs = DB::select("SELECT ROWNUM, ID, DESKRIPSI, ISEDIT, IDPENDUKUNG FROM TBL_REF_PDKG_SPTPD WHERE jenispajak='05' ORDER BY ID ASC");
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
    //             // $seq_d_pdkg_sptpd_sp2d = sequences('SEQ_D_PDKG_SPTPD_SP2D');
    //             $sptpd_sp2d = new PdkgSPTPDSP2D;
    //             // $sptpd_sp2d->id = $seq_d_pdkg_sptpd_sp2d;
    //             $sptpd_sp2d->idsptpd = $seq_m_sptpd_sp2d;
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
    //      $fasilitas = DB::select("SELECT * FROM tbl_ref_info_sptpd WHERE JENISPAJAK='05'");
    //
    //      foreach ($fasilitas as $fasilitas_object) {
    //              $v_fasilitas = "kodeinfo".$fasilitas_object->id;
    //              // $seq_tbl_info_sptpd_sp2d = sequences("SEQ_TBL_INFO_SPTPD_SP2D");
    //              $info_sptpd = new InfoSPTPDSP2D;
    //              // $info_sptpd->id = $seq_tbl_info_sptpd_sp2d;
    //              $info_sptpd->idsptpd  = $seq_m_sptpd_sp2d;
    //              $info_sptpd->kodeinfo = $fasilitas_object->kodeinfo;
    //              if($fasilitas_object->tipe == "NUMBER") {
    //                  $info_sptpd->nilai = intval(str_replace(".","",$request->$v_fasilitas));
    //              } else {
    //                  $info_sptpd->nilai = $request->$v_fasilitas;
    //              }
    //              $info_sptpd->save();
    //      }
    //
    //      session()->flash('success', 'Berhasil menambahkan pelaporan!');
    //
    //      return redirect('/wp/hotel')->withErrors(['storePelaporan' => 'Berhasil menambahkan pelaporan!']);
    // }
    //
    // public function update_pelaporan(ValidatePelaporan $request, $id, $nop, $masapajak, $tahunpajak)
    // {
    //     dd('test');
    //
    //     $jenispajak = "04"; // HOTEL
    //
    //     $hotel = ref_sp2d($nop);
    //
    //     $m_sptpd_sp2d = MSPTPDSP2D::where('id', $id)->first();
    //     $m_sptpd_sp2d->npwpd = $hotel->npwp;
    //     $m_sptpd_sp2d->jenispajak = $jenispajak;
    //     $m_sptpd_sp2d->idklasifikasi = $request->klasifikasiusaha;
    //     $m_sptpd_sp2d->sanksiadministrasi = intval(str_replace(".", "", $request->sanksiadministrasi));
    //     $m_sptpd_sp2d->pajaksudahbayar = intval(str_replace(".", "", $request->jumlahpajakyangtelahdibayar));
    //     $m_sptpd_sp2d->pajaklebihbayar = intval(str_replace(".", "", $request->pajaklebihbayar));
    //     $m_sptpd_sp2d->pajakkurangbayar = intval(str_replace(".", "", $request->pajakkurangbayar));
    //     $m_sptpd_sp2d->nopd = $nop;
    //     $m_sptpd_sp2d->masapajak = ltrim($masapajak, "0");
    //     $m_sptpd_sp2d->tahunpajak = $tahunpajak;
    //     $m_sptpd_sp2d->jumlahcetak = 0;
    //     $m_sptpd_sp2d->dpp = intval(str_replace(".", "", $request->dasarpengenaanpajak));
    //     $m_sptpd_sp2d->tarifpajak = $request->tarifpajak;
    //
    //     $m_sptpd_sp2d->save();
    //
    //     $data_pembayarans = DB::select("SELECT ROWNUM, KDFASILITAS, NAMA FROM VW_REF_FASILITAS WHERE KDJENISPAJAK='04' ORDER BY KDFASILITAS ASC");
    //
    //     foreach ($data_pembayarans as $data_pembayaran) {
    //             $v_pembayaran = "datapembayaran".$data_pembayaran->rownum;
    //         if(!empty($request->$v_pembayaran) || $request->$v_pembayaran > 0) {
    //             if(DBayarSPTPDSP2D::where('idsptpd', $id)->where('idfasilitas', $data_pembayaran->kdfasilitas)->count() > 0) {
    //                 $d_bayar_sptpd_sp2d = DBayarSPTPDSP2D::where('idsptpd', $id)->where('idfasilitas', $data_pembayaran->kdfasilitas)->first();
    //                 $d_bayar_sptpd_sp2d->jumlah = intval(str_replace(".","",$request->$v_pembayaran));
    //                 $d_bayar_sptpd_sp2d->save();
    //             } else {
    //                 // $seq_d_bayar_sptpd_sp2d = sequences('SEQ_D_BAYAR_SPTPD_SP2D');
    //                 $d_bayar_sptpd_sp2d = new DBayarSPTPDSP2D;
    //                 // $d_bayar_sptpd_sp2d->id = $seq_d_bayar_sptpd_sp2d;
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
    //     $data_pendukungs = DB::select("SELECT ROWNUM, ID, DESKRIPSI, ISEDIT, IDPENDUKUNG FROM TBL_REF_PDKG_SPTPD WHERE jenispajak='05' ORDER BY ID ASC");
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
    //             // $seq_d_pdkg_sptpd_sp2d = sequences('SEQ_D_PDKG_SPTPD_SP2D');
    //             $sptpd_sp2d = new PdkgSPTPDSP2D;
    //             // $sptpd_sp2d->id = $seq_d_pdkg_sptpd_sp2d;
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
    //      }
    //
    //      $fasilitas = DB::select("SELECT * FROM TBL_REF_INFO_SPTPD WHERE JENISPAJAK='05'");
    //
    //      foreach ($fasilitas as $fasilitas_object) {
    //            $v_fasilitas = "kodeinfo".$fasilitas_object->id;
    //            $info_sptpd = InfoSPTPDSP2D::where('idsptpd', $id)->first();
    //            $info_sptpd->kodeinfo = $fasilitas_object->kodeinfo;
    //            $info_sptpd->nilai = $request->$v_fasilitas;
    //
    //                if($fasilitas_object->tipe == "NUMBER") {
    //                  $info_sptpd->nilai = intval(str_replace(".","",$request->$v_fasilitas));
    //                } else {
    //                  $info_sptpd->nilai = $request->$v_fasilitas;
    //                }
    //
    //            $info_sptpd->save();
    //       }
    //
    //        session()->flash('success', 'Berhasil mengubah pelaporan!');
    //
    //        return redirect('/wp/hotel');
    // }
    //
    // public function get_detail_objects_pelaporan($nop)
    // {
    //     dd('test');
    //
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
    //     dd('test');
    //
    //     $object = ref_sp2d($nop);
    //
    //     $klasifikasis = DB::select("SELECT ROWNUM, A .*FROM (SELECT KDKLASIFIKASI, NAMA FROM VW_REF_KLASIFIKASI WHERE KDJENISPAJAK = '04' ORDER BY KDKLASIFIKASI, NAMA ASC) A ORDER BY KDKLASIFIKASI");
    //
    //     $fasilitas = DB::select("SELECT a.*, B.NAMA, B.SATUAN, B.TIPE FROM TBL_INFO_SPTPD_SP2D a
    //                              LEFT JOIN tbl_ref_info_sptpd b ON B.KODEINFO=A.KODEINFO
    //                              WHERE idsptpd IN
    //                             (SELECT ID FROM tbl_m_sptpd_sp2d WHERE id=$id AND NOPD='".$nop."' AND tahunpajak=$tahunpajak AND masapajak=$masapajak)");
    //
    //     $data_pembayarans = DB::select("SELECT ROWNUM,C.* FROM (SELECT KDFASILITAS, NAMA, NVL(B.JUMLAH,0) AS JUMLAH FROM VW_REF_FASILITAS
    //                                     LEFT JOIN
    //                                     TBL_D_BAYAR_SPTPD_SP2D B ON B.IDFASILITAS=KDFASILITAS
    //                                     AND B.IDSPTPD IN (
    //                                     SELECT ID FROM TBL_M_SPTPD_SP2D WHERE id=$id AND NOPD='".$nop."'
    //                                     AND MASAPAJAK=$masapajak AND TAHUNPAJAK=$tahunpajak)
    //                                     WHERE KDJENISPAJAK='04' AND NVL(B.JUMLAH,0)>0 ORDER BY KDFASILITAS )C");
    //
    //     $trFasilitas = "";
    //
    //     foreach ($fasilitas as $key => $fasilitas_object) {
    //
    //         if ($fasilitas_object->tipe == "TEXT") {
    //             $nilaiFasilitas = $fasilitas_object->nilai;
    //         } else {
    //             $nilaiFasilitas = $fasilitas_object->nilai;
    //         }
    //
    //         $trFasilitas .= "<tr>".
    //                             "<td>". $fasilitas_object->nama ."</td>".
    //                             "<td>". fnumber($nilaiFasilitas) ."</td>".
    //                             "<td>". $fasilitas_object->satuan ."</td>".
    //                         "</tr>";
    //     }
    //
    //     $tr = "";
    //
    //     foreach ($data_pembayarans as $data_pembayaran) {
    //            $tr .=  "<tr>".
    //                       "<td>". $data_pembayaran->rownum .' ) '. $data_pembayaran->nama ."</td>".
    //                       "<td style='text-align: right;' class='data-pembayaran'>". fnumber($data_pembayaran->jumlah) ."</td>".
    //                    "</tr>";
    //     }
    //
    //     $div = "";
    //
    //     $folder = auth()->user()->nik_npwp_nokehakiman.'depepe';
    //
    //     $data_pendukungs = DB::select("SELECT * FROM TBL_REF_PDKG_SPTPD R LEFT JOIN (SELECT IDPENDUKUNG, FILELAMPIRAN, ROWNUM FROM TBL_D_PDKG_SPTPD_SP2D WHERE IDSPTPD IN (SELECT ID FROM TBL_M_SPTPD_SP2D WHERE id=$id AND NOPD='".$nop."' AND MASAPAJAK=$masapajak AND TAHUNPAJAK=$tahunpajak)) D ON R.IDPENDUKUNG = D.IDPENDUKUNG WHERE R.JENISPAJAK = '05' ORDER BY R.IDPENDUKUNG");
    //
    //     foreach ($data_pendukungs as $data_pendukung) {
    //         if ($data_pendukung->filelampiran) {
    //             $filelampiran ='<a href="'.url('/images/WP/'.$folder.'/'.$data_pendukung->filelampiran).'" target="_blank">  <img src="'.url('/images/WP/'.$folder.'/'.$data_pendukung->filelampiran).'" class="img-responsive thumbnail" id="display-image-dokumen-pendukung'.$data_pendukung->id.'" style="max-width: 80%; max-height: 80px; cursor: pointer;"></a>';
    //         } else {
    //             $filelampiran ='<img src="'.asset('/images/no-image.jpg').'" class="img-responsive thumbnail" id="display-image-dokumen-pendukung'.$data_pendukung->id.'" style="max-width: 80%; max-height: 80px; cursor: pointer;" onclick="upload_dokumen_pendukung('.$data_pendukung->id.')">';
    //         }
    //
    //         $div .= '<div class="row clearfix data-pendukung">'.
    //             '<div class="col-xs-3">'.
    //                  $filelampiran.
    //                 '<input type="file" name="imagedokumenpendukung'.$data_pendukung->id.'" id="imagedokumenpendukung'.$data_pendukung->id.'" style="display: none;" accept="image/*;capture=camera" />'.
    //             '</div>'.
    //             '<div class="col-xs-9">'
    //                 .'<p class="m-b-10 font-bold">'. $data_pendukung->deskripsi .'</p>'.
    //                  '<p>'.$data_pendukung->filelampiran.'</p>'.
    //                 '<span id="filename-dokumen-pendukung'.$data_pendukung->idpendukung.'">'.'</span>'.
    //             '</div>'.
    //         '</div>';
    //     }
    //
    //
    //     $tarif_pajak = DB::select("SELECT * FROM vw_ref_tarifpajak WHERE kode IN (
    //                                SELECT kdklasifikasi FROM vw_ref_sp2d WHERE nop='".$nop."')")[0];
    //
    //
    //     $m_sptpd_sp2d = DB::select("SELECT * FROM TBL_M_SPTPD_SP2D WHERE id=$id AND NOPD='".$nop."' AND MASAPAJAK=$masapajak AND TAHUNPAJAK=$tahunpajak")[0];
    //     $m_sptpd_sp2d->pajakterutang = fnumber(($m_sptpd_sp2d->dpp*$tarif_pajak->tarifpajak/100));
    //     $m_sptpd_sp2d->dpp = fnumber($m_sptpd_sp2d->dpp);
    //     $m_sptpd_sp2d->sanksiadministrasi = fnumber($m_sptpd_sp2d->sanksiadministrasi);
    //     $m_sptpd_sp2d->pajaksudahbayar = fnumber($m_sptpd_sp2d->pajaksudahbayar);
    //     $m_sptpd_sp2d->pajakkurangbayar = fnumber($m_sptpd_sp2d->pajakkurangbayar);
    //     $m_sptpd_sp2d->pajaklebihbayar = fnumber($m_sptpd_sp2d->pajaklebihbayar);
    //
    //     return response()->json([
    //         "object" => $object,
    //         "klasifikasis" => $klasifikasis,
    //         "trFasilitas"  => $trFasilitas,
    //         "checkFasilitas" => $fasilitas,
    //         "dataPembayarans" => $tr,
    //         "MSPTPDSP2D" => $m_sptpd_sp2d,
    //         "dataPendukungs" => $div,
    //         "tarifPajak" => $tarif_pajak
    //     ]);
    //
    // }
    //
    // public function kirimBerkas($id)
    // {
    //     dd('test');
    //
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
    //     dd('test');
    //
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
    // public function validate_masa_pajak($nop, $masapajak, $tahunpajak)
    // {
    //     dd('test');
    //     $validate_masa_pajak = DB::select("SELECT count(*) AS laporan FROM tbl_m_sptpd_sp2d WHERE nopd='".$nop."' and masapajak=$masapajak AND tahunpajak=$tahunpajak")[0];
    //
    //     return json_encode($validate_masa_pajak);
    // }
    //
    // public function cetak_pelaporan_sptpd($nop, $masapajak, $tahunpajak)
    // {
    //     dd('test');
    //     $object = ref_sp2d($nop);
    //
    //     $get_detail_objects_pelaporan = DB::select("SELECT a.*, b.*, C.NAMA FROM
    //                                                  tbl_d_bayar_sptpd_sp2d a,
    //                                                  tbl_m_sptpd_sp2d b,
    //                                                  VW_REF_FASILITAS c
    //                                                  WHERE A.IDSPTPD=B.ID
    //                                                  AND A.IDFASILITAS=C.KDFASILITAS
    //                                                  AND B.NOPD='".$nop."'
    //                                                  AND B.TAHUNPAJAK=$tahunpajak
    //                                                  AND B.MASAPAJAK=$masapajak");
    //
    //     $title = "Hotel";
    //
    //     $data_pembayaran = DB::select("SELECT * FROM tbl_m_sptpd_sp2d WHERE nopd='".$nop."' AND masapajak=$masapajak AND tahunpajak=$tahunpajak");
    //
    //     if($data_pembayaran) {
    //         $data_pembayaran = $data_pembayaran[0];
    //     } else {
    //         abort(404);
    //     }
    //
    //     $data_pendukungs = DB::select("SELECT * FROM TBL_REF_PDKG_SPTPD R LEFT JOIN (SELECT IDPENDUKUNG, FILELAMPIRAN, ROWNUM FROM TBL_D_PDKG_SPTPD_SP2D WHERE IDSPTPD IN (SELECT ID FROM TBL_M_SPTPD_SP2D WHERE NOPD='".$nop."' AND MASAPAJAK=$masapajak AND TAHUNPAJAK=$tahunpajak)) D ON R.IDPENDUKUNG = D.IDPENDUKUNG WHERE R.JENISPAJAK = '05' ORDER BY R.IDPENDUKUNG");
    //
    //     $tarif_pajak = DB::select("SELECT * FROM vw_ref_tarifpajak WHERE kode IN (
    //                                SELECT kdklasifikasi FROM vw_ref_sp2d WHERE nop='".$nop."')")[0];
    //
    //     $pdf = PDF::loadView('pdf/cetak_laporan_sptpd', compact('object', 'title','get_detail_objects_pelaporan', 'data_pendukungs', 'data_pembayaran', 'tarif_pajak', 'masapajak', 'tahunpajak'));
    //     return $pdf->stream('pdf/cetak_laporan_sptpd.pdf');
    // }
    //
    // public function getJumlahPajakYangTelahDibayar($nop, $masapajak, $tahunpajak)
    // {
    //     dd('test');
    //     $jumlahPajakYangTelahDibayar = DB::select("SELECT sum(pokok+kenaikan+denda+bunga) jumlahbayar FROM vw_bill_sp2d WHERE kodeobjek='".$nop."'
    //                                                AND substr(periode,2,4)=$tahunpajak AND substr(periode,6,2)=$masapajak
    //                                                AND status='SUDAH BAYAR'")[0];
    //     return json_encode($jumlahPajakYangTelahDibayar);
    // }
    //
    // public function edit_pelaporan_sptpd($nop, $id, $masapajak, $tahunpajak)
    // {
    //     dd('test');
    //     $title = 'HOTEL';
    //     $slug = 'Hotel';
    //     $url = 'hotel';
    //
    //     $object = ref_sp2d($nop);
    //
    //     $klasifikasis = DB::select("SELECT ROWNUM, A .*FROM (SELECT KDKLASIFIKASI, NAMA FROM VW_REF_KLASIFIKASI WHERE KDJENISPAJAK = '04' ORDER BY KDKLASIFIKASI, NAMA ASC) A ORDER BY KDKLASIFIKASI");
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
    //                             WHERE KDJENISPAJAK='04' ORDER BY KDFASILITAS )C");
    //
    //     $m_sptpd_sp2d = DB::select("SELECT * FROM TBL_M_SPTPD_SP2D WHERE id=$id AND NOPD='".$nop."' AND MASAPAJAK=$masapajak AND TAHUNPAJAK=$tahunpajak");
    //
    //     if($m_sptpd_sp2d) {
    //       $m_sptpd_sp2d = $m_sptpd_sp2d[0];
    //     } else {
    //       abort(404);
    //     }
    //
    //     $data_pendukungs = DB::select("SELECT * FROM TBL_REF_PDKG_SPTPD R LEFT JOIN (SELECT IDPENDUKUNG, FILELAMPIRAN, ROWNUM FROM TBL_D_PDKG_SPTPD_SP2D WHERE IDSPTPD IN (SELECT ID FROM TBL_M_SPTPD_SP2D WHERE id=$id AND NOPD='".$nop."' AND MASAPAJAK=$masapajak AND TAHUNPAJAK=$tahunpajak)) D ON R.IDPENDUKUNG = D.IDPENDUKUNG WHERE R.JENISPAJAK = '05' ORDER BY R.IDPENDUKUNG");
    //
    //     $tarif_pajak = DB::select("SELECT * FROM vw_ref_tarifpajak WHERE kode IN (
    //                                SELECT kdklasifikasi FROM vw_ref_sp2d WHERE nop='".$nop."')")[0];
    //
    //     return view('wp/global/edit_detail_pelaporan', compact('m_sptpd_sp2d','url','title','slug', 'object', 'klasifikasis', 'fasilitas','data_pembayarans', 'data_pendukungs', 'data_pendukung_images', 'tarif_pajak', 'tahunpajak', 'masapajak'));
    // }

    // public function mass_insert() {
    //
    //     $title = 'HOTEL';
    //     $url = 'hotel';
    //     $kode = self::KODEJENISPAJAKREF;
    //     $folder= Auth::user()->nik_npwp_nokehakiman."depepe/berkas/";
    //     $pajakonlinefiles = config('bprd.pajakonlinefiles');
    //     $destination = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
    //     $objects= MSPTPDBulk::where('entriby', Auth::user()->nik_npwp_nokehakiman)->get();
    //     foreach($objects as $object){
    //         $object->filelaporan = '<a href="'.$destination.$object->filelaporan.'" title="bukti" target="_blank">'.$object->filelaporan.'</a>';
    //     }
    //
    //     return view('wp.global.mass_insert',compact('title','url','objects', 'kode'));
    //
    // }

    // public function template() {
    //
    //     $pendukungs = RefPDKGSPTPD::where('jenispajak',self::KODEJENISPAJAKREF)->orderBy('idpendukung','asc')->get();
    //     $details = Fasilitas::where('kdjenispajak', self::KODEJENISPAJAKSP2D)->orderBy('kdfasilitas','asc')->get();
    //     return (new TemplateExport($pendukungs, $details))->download('Template SP2D - '.self::JENISPAJAK.'.xlsx');
    //
    // }

}
