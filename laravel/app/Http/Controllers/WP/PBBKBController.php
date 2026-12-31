<?php

namespace App\Http\Controllers\wp;

use Illuminate\Http\Request;

use App\Http\Requests\ValidateAddSetoranMasa;
use App\Http\Requests\ValidatePelaporan;
use App\Http\Controllers\Controller;

use App\Model\BillSP2D;
use App\Model\BillSp2dNtpd;
use App\Model\PdkgSPTPDSP2D;
use App\Model\PdkgSPTPDSP2DHist;
use App\Model\RefSP2D;
use App\Model\RefSPTPDPBBKB;
use App\Model\InfoSPTPDSP2D;
use App\Model\InfoSPTPDSP2DHist;
use App\Model\PembayaranSP2D;
use App\Model\CaraBayar;
use App\Model\MBayarPajak;
use App\Model\DBayarPajak;
use App\Model\MSSPD;
use App\Model\DSSPD;
use App\Model\DBayarSPTPDPBBKB;
use App\Model\DBayarSPTPDPBBKBHist;
use App\Model\DBayarSPTPDSP2D;
use App\Model\DBayarSPTPDSP2DHist;
use App\Model\MSPTPDBulk;
use App\Model\MSPTPDSP2D;
use App\Model\MSPTPDSP2DHist;
use App\Model\Fasilitas;

use App\Model\RefPDKGSPTPD;
use App\Exports\PbbkbExport;

use Auth, DB, PDF, Zip, Validator, Importer;

class PBBKBController extends Controller
{
    const JENISPAJAK="PBB-KB";
    const KODEJENISPAJAKSP2D="03";
    const KODEJENISPAJAKREF="09";

    public function __construct()
    {
        $this->middleware('auth:web');
    }

    public function kodebayar($nop, $kode)
    {
        $object = ref_sp2d($nop);
        $bill_sp2d = bill_sp2d($nop, $kode);
        if (checkmpajak($kode)) {
            abort(404);
        }
        return view('wp/pbbkb/kodebayar', compact('object', 'bill_sp2d'));
    }

    public function bayar(Request $request, $nop, $kode)
    {
        $jenispajak = self::KODEJENISPAJAKSP2D;
        $object = ref_sp2d($nop);
        $billSp2d = bill_sp2d($nop, $kode);
        if (checkmpajak($kode)) {
            return abort('404');
        }

        $mbayarpajak = new MBayarPajak;
        $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
        $mbayarpajak->kodebayar = kodebayar($jenispajak);
        $mbayarpajak->kode = $kode;
        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
        $mbayarpajak->userid = auth()->user()->userid;
        $mbayarpajak->carabayarid = $request->bank;
        $mbayarpajak->status = 0;
        $mbayarpajak->sspd_input = 'WP';

        if ($mbayarpajak->save()) {

            $total = $billSp2d->pokok + $billSp2d->bunga + $billSp2d->denda + $billSp2d->sanksi;

            $dbayarpajak = new DBayarPajak;
            $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
            $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
            $dbayarpajak->pajakuserid = auth()->user()->userid;
            $dbayarpajak->nilai = $total;
            $dbayarpajak->thnpajak = $billSp2d->pembayaranSP2D->tahunpajak;
            $dbayarpajak->masapajak = $billSp2d->pembayaranSP2D->masapajak;
            $dbayarpajak->tanggal = date('Ymd');
            $dbayarpajak->pokok = $billSp2d->pokok;
            $dbayarpajak->bunga = $billSp2d->bunga;
            $dbayarpajak->denda = $billSp2d->denda;
            $dbayarpajak->sanksi = $billSp2d->kenaikan;
            $dbayarpajak->nopd = $nop;
            $dbayarpajak->npwpd = $object->npwp;
            $dbayarpajak->no_skpd = $kode;
            $dbayarpajak->kd_rekening = $object->kodejenis->kd_rekening;
            $dbayarpajak->kd_bunga = $object->kodejenis->kd_bunga;
            $dbayarpajak->kd_denda = $object->kodejenis->kd_denda;
            $dbayarpajak->kd_sanksi = $object->kodejenis->kd_sanksi;
            $dbayarpajak->nama_objek = $object->nama_op;
            $dbayarpajak->alamat_objek = $object->alamat_op;

            if ($dbayarpajak->save()) {
                return redirect('wp/pbbkb/cetak_kodebayar/'.$mbayarpajak->kodebayar);
            } else {
                session()->flash('error', 'Pembayaran PBB-KB gagal.');
            }
        } else {
                session()->flash('error', 'Pembayaran PBB-KB gagal.');
        }
    }

    // public function cetakKodebayar($kodebayar)
    // {
    //     $mbayarpajak = MBayarPajak::where('kodebayar', $kodebayar)->firstOrFail();
    //
    //     $object = ref_sp2d($mbayarpajak->dbayarpajak->nopd);
    //
    //     return view('wp/pbbkb/cetak_kodebayar_print', compact('object', 'mbayarpajak'));
    // }
    //
    // public function cetakKodebayarPdf($kodebayar)
    // {
    //     $mbayarpajak = MBayarPajak::where('kodebayar', $kodebayar)->firstOrFail();
    //
    //     $object = ref_sp2d($mbayarpajak->dbayarpajak->nopd);
    //
    //     $pdf = PDF::loadView('wp/pbbkb/cetak_kodebayar_print_to_pdf', compact('object', 'mbayarpajak'));
    //     return $pdf->stream('cetak_kodebayar_print_to_pdf.pdf');
    // }

    public function input_setoran_masa($nop)
    {
        $jenispajak = self::KODEJENISPAJAKSP2D;
        $object = ref_sp2d($nop);
        $duedate = false;
        if (date('d') > 15) {
            $workDay = checkHolidayDate(date('15mY'));
            if (date('Y-m-d') > $workDay) {
                $duedate = true;
            }
        }
        $jenissetoran = jenisSetoran($jenispajak);

        return view('wp/pbbkb/page_input_setoran_masa', compact('object', 'duedate', 'jenissetoran'));
    }

    public function page_setoran_masa_print_to_pdf($nop, $id, $jenissetoran, $masapajak, $tahunpajak, $pokok, $kenaikan, $bunga, $denda)
    {
        $pbbkb = $this->ref_sp2d($nop);

        $mbayarpajak =  MBayarPajak::where('bayarpajakid', $id)->first();

        $pdf = PDF::loadView('wp/pbbkb/page_setoran_masa_print_to_pdf', compact('pbbkb', 'mbayarpajak', 'nop', 'kode', 'jenissetoran', 'masapajak', 'tahunpajak', 'pokok', 'kenaikan', 'bunga', 'denda'));
        return $pdf->stream('page_setoran_masa_print_to_pdf.pdf');
    }

    public function page_pembayaran_setoran_masa(ValidateAddSetoranMasa $request, $nop)
    {
        $object = $this->ref_sp2d($nop);

        $sp2d = PembayaranSP2D::where('kodeobjek', $nop)->first();

        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();

        $masapajak = ltrim($request->masapajak, '0');
        $tahunpajak = $request->tahunpajak;

        $pokok = $request->pokok;
        $denda = $request->denda;
        $bunga = $request->bunga;
        $kenaikan = $request->kenaikan;
        $jumlah = $request->jumlah;

        $title = "PBB-KB";
        $url = "pbbkb";

        return view('wp/global/page_pembayaran_setoran_masa', compact('object', 'title', 'url', 'sp2d', 'carabayar', 'tahunpajak', 'masapajak', 'pokok', 'denda', 'bunga', 'kenaikan', 'jumlah'));
    }

    public function addDetailPelaporan($nop)
    {
        $jenispajak = self::KODEJENISPAJAKSP2D;

        $object = ref_sp2d($nop);

        $klasifikasis = klasifikasi($jenispajak);

        $infosptpd = infosptpd($jenispajak);

        $data_pembayarans = fasilitas($jenispajak);

        $tarif_pajak = tarifpajak($object->kdklasifikasi);

        $pendukungs = pendukung($jenispajak);

        $refSptpdPbbkbs = DB::table("TBL_REF_SPTPD_PBBKB")->orderBy('id')->get();

        return view('wp/pbbkb/add_pelaporan', compact('object','klasifikasis', 'refSptpdPbbkbs', 'infosptpd','tarif_pajak','data_pembayarans', 'pendukungs'));
    }

    public function storePelaporan(ValidatePelaporan $request, $nop)
    {
        $jenispajak = self::KODEJENISPAJAKSP2D;

        $object = ref_sp2d($nop);
        $msptpdsp2d = new MSPTPDSP2D;
        $msptpdsp2d->npwpd = $object->npwp;
        $msptpdsp2d->jenispajak = $jenispajak;
        $msptpdsp2d->idklasifikasi = $request->klasifikasiusaha;
        $msptpdsp2d->nopd = $nop;
        $msptpdsp2d->sanksiadministrasi = 0;
        $msptpdsp2d->pajaksudahbayar = 0;
        $msptpdsp2d->pajaklebihbayar = 0;
        $msptpdsp2d->pajakkurangbayar = 0;
        $msptpdsp2d->dpp = 0;
        $msptpdsp2d->jumlahcetak = 0;
        $msptpdsp2d->tarifpajak = 0;
        $msptpdsp2d->entriby = auth()->user()->userid;
        $msptpdsp2d->masapajak = ltrim($request->masapajak, '0');
        $msptpdsp2d->tahunpajak = $request->tahunpajak;

        $msptpdsp2d->save();

        $data_pembayarans = DB::select("SELECT ROWNUM, KDFASILITAS, NAMA FROM VW_REF_FASILITAS WHERE KDJENISPAJAK=$jenispajak ORDER BY KDFASILITAS ASC");

        $refSptpdPbbkbs = DB::table("TBL_REF_SPTPD_PBBKB")->orderBy('id')->get();

        foreach ($refSptpdPbbkbs as $refSptpdPbbkb) {
            foreach ($data_pembayarans as $data_pembayaran) {
                    $volume = "volume".$refSptpdPbbkb->id.$data_pembayaran->rownum;
                    $dpp = "dpp".$refSptpdPbbkb->id.$data_pembayaran->rownum;
                    $pbbkb = "pbbkb".$refSptpdPbbkb->id.$data_pembayaran->rownum;
                if(!empty($request->$volume) && !empty($request->$dpp)) {
                    $d_bayar_sptpd_pbbkb = new DBayarSptpdPbbkb;
                    $d_bayar_sptpd_pbbkb->idsptpd = $msptpdsp2d->id;
                    $d_bayar_sptpd_pbbkb->idfasilitas = $data_pembayaran->kdfasilitas;
                    $d_bayar_sptpd_pbbkb->fasilitaslain = 0;
                    $d_bayar_sptpd_pbbkb->idjenispbbkb = $refSptpdPbbkb->id;
                    $d_bayar_sptpd_pbbkb->volume = preg_replace("/[^0-9]/", "", $request->$volume);
                    $d_bayar_sptpd_pbbkb->dpp = preg_replace("/[^0-9]/", "", $request->$dpp);
                    $d_bayar_sptpd_pbbkb->pbbkb = preg_replace("/[^0-9]/", "", $request->$pbbkb);
                    $d_bayar_sptpd_pbbkb->save();
                }
            }
        }

        foreach (pendukung($jenispajak) as $data_pendukung) {
            if(!empty($request->file('imagedokumenpendukung'.$data_pendukung->idpendukung))) {
                if($request->hasFile('imagedokumenpendukung'.$data_pendukung->idpendukung)) {
                    $dokumen = $request->file('imagedokumenpendukung'.$data_pendukung->idpendukung);
                    $folder = auth()->user()->nik_npwp_nokehakiman.'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $destination = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
                    $filename = str_replace('/', '_', $data_pendukung->deskripsi).date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    $dokumen->move($destination, $filename);
                }
                if($request->hasFile('imagedokumenpendukung')) {
                    $dokumen = $request->file('imagedokumenpendukung');
                    $folder = auth()->user()->nik_npwp_nokehakiman.'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $destination = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
                    $filename = str_replace('/', '_', $data_pendukung->deskripsi).date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    $dokumen->move($destination, $filename);
                }
                $sptpd_sp2d = new PdkgSPTPDSP2D;
                $sptpd_sp2d->idsptpd = $msptpdsp2d->id;
                $sptpd_sp2d->idpendukung = $data_pendukung->idpendukung;
                $sptpd_sp2d->islampiran = "0";
                $sptpd_sp2d->pdkglain = "0";
                $sptpd_sp2d->filelampiran = $filename;
                $sptpd_sp2d->filetype = $dokumen->getClientOriginalExtension();
                $sptpd_sp2d->save();
            }
        }

        foreach (infosptpd($jenispajak) as $fasilitas_object)
        {
            $v_fasilitas = "kodeinfo".$fasilitas_object->id;
            $info_sptpd = new InfoSPTPDSP2D;
            $info_sptpd->idsptpd  = $msptpdsp2d->id;
            $info_sptpd->kodeinfo = $fasilitas_object->kodeinfo;
            if($fasilitas_object->tipe == "NUMBER") {
                $info_sptpd->nilai = intval(str_replace(".","",$request->$v_fasilitas));
            } else {
                $info_sptpd->nilai = $request->$v_fasilitas;
            }
            $info_sptpd->save();
        }

        session()->flash('success', 'Berhasil menambahkan pelaporan!');

        return redirect('/wp/pbbkb');

    }

    public function updatePelaporan(Request $request, $id)
    {
        $jenispajak = self::KODEJENISPAJAKSP2D;

        $data_pembayarans = DB::select("SELECT ROWNUM, KDFASILITAS, NAMA FROM VW_REF_FASILITAS WHERE KDJENISPAJAK=$jenispajak ORDER BY KDFASILITAS ASC");

        $refSptpdPbbkbs = DB::table("TBL_REF_SPTPD_PBBKB")->orderBy('id')->get();

        foreach ($refSptpdPbbkbs as $refSptpdPbbkb) {
            foreach ($data_pembayarans as $data_pembayaran) {
                    $volume = "volume".$refSptpdPbbkb->id.$data_pembayaran->rownum;
                    $dpp = "dpp".$refSptpdPbbkb->id.$data_pembayaran->rownum;
                    $pbbkb = "pbbkb".$refSptpdPbbkb->id.$data_pembayaran->rownum;

                if(!empty($request->$volume) && !empty($request->$dpp)) {
                    if(DBayarSptpdPbbkb::where('idsptpd', $id)->where('idfasilitas', $data_pembayaran->kdfasilitas)->where('idjenispbbkb', $refSptpdPbbkb->id)->count() > 0) {
                        $d_bayar_sptpd_pbbkb = DBayarSptpdPbbkb::where('idsptpd', $id)->where('idfasilitas', $data_pembayaran->kdfasilitas)->where('idjenispbbkb', $refSptpdPbbkb->id)->first();
                        $d_bayar_sptpd_pbbkb->volume = preg_replace("/[^0-9]/", "", $request->$volume);
                        $d_bayar_sptpd_pbbkb->dpp =  preg_replace("/[^0-9]/", "", $request->$dpp);
                        $d_bayar_sptpd_pbbkb->pbbkb = preg_replace("/[^0-9]/", "", $request->$pbbkb);
                        $d_bayar_sptpd_pbbkb->save();
                    } else {
                        $d_bayar_sptpd_pbbkb = new DBayarSptpdPbbkb;
                        $d_bayar_sptpd_pbbkb->idsptpd = $id;
                        $d_bayar_sptpd_pbbkb->idjenispbbkb = $refSptpdPbbkb->id;
                        $d_bayar_sptpd_pbbkb->idfasilitas = $data_pembayaran->kdfasilitas;
                        $d_bayar_sptpd_pbbkb->fasilitaslain = 0;
                        $d_bayar_sptpd_pbbkb->volume = preg_replace("/[^0-9]/", "", $request->$volume);
                        $d_bayar_sptpd_pbbkb->dpp = preg_replace("/[^0-9]/", "", $request->$dpp);
                        $d_bayar_sptpd_pbbkb->pbbkb = preg_replace("/[^0-9]/", "", $request->$pbbkb);
                        $d_bayar_sptpd_pbbkb->save();
                    }
                } else {
                    if(DBayarSptpdPbbkb::where('idsptpd', $id)->where('idfasilitas', $data_pembayaran->kdfasilitas)->where('idjenispbbkb', $refSptpdPbbkb->id)->count() > 0) {
                        $d_bayar_sptpd_pbbkb = DBayarSptpdPbbkb::where('idsptpd', $id)->where('idfasilitas', $data_pembayaran->kdfasilitas)->where('idjenispbbkb', $refSptpdPbbkb->id)->first();
                        $d_bayar_sptpd_pbbkb->volume = preg_replace("/[^0-9]/", "", $request->$volume);
                        $d_bayar_sptpd_pbbkb->dpp = preg_replace("/[^0-9]/", "", $request->$dpp);
                        $d_bayar_sptpd_pbbkb->pbbkb =  preg_replace("/[^0-9]/", "", $request->$pbbkb);
                        $d_bayar_sptpd_pbbkb->save();
                    }
                }
            }
        }

        foreach (pendukung($jenispajak) as $data_pendukung) {
            if(!empty($request->file('imagedokumenpendukung'.$data_pendukung->idpendukung))) {
                $dokumen = $request->file('imagedokumenpendukung'.$data_pendukung->idpendukung);
                $folder = auth()->user()->nik_npwp_nokehakiman.'depepe';
                $pajakonlinefiles = config('bprd.pajakonlinefiles');
                $destination = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
                $filename = str_replace('/', '_', $data_pendukung->deskripsi).date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                $dokumen->move($destination, $filename);

                $sptpd_sp2d = PdkgSPTPDSP2D::where('idsptpd', $id)->where('idpendukung', $data_pendukung->idpendukung)->first();
                if(empty($sptpd_sp2d)) {
                    $sptpd_sp2d = new PdkgSPTPDSP2D;
                }

                $sptpd_sp2d->idsptpd = $id;
                $sptpd_sp2d->idpendukung = $data_pendukung->idpendukung;
                $sptpd_sp2d->islampiran = "0";
                $sptpd_sp2d->pdkglain = "0";
                $sptpd_sp2d->filelampiran = $filename;
                $sptpd_sp2d->filetype = $dokumen->getClientOriginalExtension();
                $sptpd_sp2d->save();
            }
        }

        foreach (infosptpd($jenispajak) as $fasilitas_object) {
            $v_fasilitas = "kodeinfo".$fasilitas_object->id;
            $info_sptpd = InfoSPTPDSP2D::where('idsptpd', $id)->where('kodeinfo', $fasilitas_object->kodeinfo)->first();
            if($fasilitas_object->tipe == "NUMBER") {
                $info_sptpd->nilai = intval(str_replace(".","",$request->$v_fasilitas));
            } else {
                $info_sptpd->nilai = $request->$v_fasilitas;
            }
            $info_sptpd->save();
        }

        session()->flash('success', 'Berhasil mengubah pelaporan!');

        return redirect('/wp/pbbkb');

    }

    public function getJumlahPajakYangTelahDibayar($nop, $masapajak, $tahunpajak)
    {
        $jumlahPajakYangTelahDibayar = DB::select("SELECT sum(pokok+kenaikan+denda+bunga) jumlahbayar FROM vw_bill_sp2d WHERE kodeobjek='".$nop."'
                                                   AND substr(periode,2,4)=$tahunpajak AND substr(periode,6,2)=$masapajak
                                                   AND status='SUDAH BAYAR'")[0];
        return json_encode($jumlahPajakYangTelahDibayar);
    }


    public function kirimBerkas($id)
    {
        $m_sptpd_sp2d = MSPTPDSP2D::findOrFail($id);
        $m_sptpd_sp2d->status = 1;
        $m_sptpd_sp2d->save();

        return json_encode([
            "message" => "sukses kirim!"
        ]);
    }

    public function destroyPelaporan($id)
    {
        $msptpdsp2d = MSPTPDSP2D::find($id);
        $object = ref_sp2d($msptpdsp2d->nopd);

        $infos = InfoSPTPDSP2D::where('idsptpd', $id)->get();
        if ($infos) {
            foreach ($infos as $info) {
                InfoSPTPDSP2DHist::create($info->toArray());
                $info->delete();
            }
        }
        $pdkgs = PdkgSPTPDSP2D::where('idsptpd', $id)->get();
        if ($pdkgs) {
            foreach ($pdkgs as $pdkg) {
                PdkgSPTPDSP2DHist::create($pdkg->toArray());
                $pdkg->delete();
            }
        }
        $dbayars = DBayarSPTPDPBBKB::where('idsptpd',$id)->get();
        if ($dbayars) {
            foreach ($dbayars as $dbayar) {
                DBayarSPTPDPBBKBHist::create($dbayar->toArray());
                $dbayar->delete();
            }
        }
        MSPTPDSP2DHist::create($msptpdsp2d->toArray());
        $msptpdsp2d->delete();

        return json_encode([
            "message" => "sukses menghapus laporan!"
        ]);
    }

    public function get_detail_objects_pelaporan($nop)
    {
        $detail_objects_pelaporans = DB::select("SELECT A.*, B.KETERANGAN  FROM TBL_M_SPTPD_SP2D A
            LEFT JOIN TBL_REF_STATUS_SPTPD B ON B.ID=A.STATUS WHERE NOPD= '".$nop."'");

        return response()->json([
            "detailObjectLaporan" => $detail_objects_pelaporans
        ]);
    }

    public function cetakPelaporanSptpd($id)
    {
        $jenispajak = self::KODEJENISPAJAKSP2D;

        $msptpdsp2d = MSPTPDSP2D::find($id);
        $object = ref_sp2d($msptpdsp2d->nopd);

        $refSptpdPbbkbs = DB::table("TBL_REF_SPTPD_PBBKB")->orderBy('id')->get();

        $array_pembayarans = [];

        foreach ($refSptpdPbbkbs as $refSptpdPbbkb) {
            $array_pembayarans[$refSptpdPbbkb->id] = DB::select("SELECT ROWNUM,C.* FROM (SELECT KDFASILITAS, NAMA, B.IDJENISPBBKB, NVL(B.VOLUME,0) VOLUME, NVL(B.DPP,0) DPP, NVL(B.PBBKB,0) PBBKB FROM VW_REF_FASILITAS
                                          INNER JOIN
                                          TBL_D_BAYAR_SPTPD_PBBKB B ON B.IDFASILITAS=KDFASILITAS AND B.IDJENISPBBKB=$refSptpdPbbkb->id
                                          AND B.DPP > 0 AND B.IDSPTPD IN (
                                          SELECT ID FROM TBL_M_SPTPD_SP2D WHERE id=$id)
                                          WHERE KDJENISPAJAK=$jenispajak ORDER BY KDFASILITAS )C");
        }

        $trCollapse = "";

        $grandTotalPembayaranPbbkb = 0;
        $idIncrementPbbkb = "(";

        foreach ($refSptpdPbbkbs as $refSptpdPbbkb) {
            $trPembayaran = "";
            $total_volume = 0;
            $total_pembayaran_dpp = 0;
            $total_pembayaran_pbbkb = 0;

            $fNumberTotalVolume = "";
            $fNumberTotalDpp = "";
            $fNumberTotalPbbkb = "";

            $idIncrementPbbkb .= $refSptpdPbbkb->id;

            foreach ($array_pembayarans[$refSptpdPbbkb->id] as $data_pembayaran) {
                $total_volume += $data_pembayaran->volume;
                $total_pembayaran_dpp += $data_pembayaran->dpp;
                $total_pembayaran_pbbkb += $data_pembayaran->pbbkb;
                $grandTotalPembayaranPbbkb += $data_pembayaran->pbbkb;

                $fNumberVolume = fnumber($data_pembayaran->volume);
                $fNumberDpp = fnumber($data_pembayaran->dpp);
                $fNumberPbbkb = fnumber($data_pembayaran->pbbkb);

                $fNumberTotalVolume = fnumber($total_volume);
                $fNumberTotalDpp = fnumber($total_pembayaran_dpp);
                $fNumberTotal = fnumber($total_pembayaran_pbbkb);

                $trPembayaran .= "<tr>
                                    <td style='border: 1px solid black; width: 10%;'>$data_pembayaran->rownum</td>
                                    <td style='border: 1px solid black; width: 30%;'>$data_pembayaran->nama</td>
                                    <td style='border: 1px solid black; width: 20%; text-align: right;'>$fNumberVolume</td>
                                    <td style='border: 1px solid black; width: 20%; text-align: right;'>$fNumberDpp</td>
                                    <td style='border: 1px solid black; width: 20%; text-align: right;'>$fNumberPbbkb</td>
                                 </tr>";
            }

                $trCollapse .= "<table style='width: 100%; padding: 10px; border: 1px solid #000;'>
                                    <tr>
                                        <td>$refSptpdPbbkb->id. $refSptpdPbbkb->deskripsi</td>
                                    </tr>
                                </table>
                                <table style='width: 100%;  border: 1px solid #000;'>
                                    <tr>
                                        <td style='border: 1px solid black; width: 10%;'>No</td>
                                        <td style='border: 1px solid black; width: 30%;'>Nama Produk</td>
                                        <td style='border: 1px solid black; width: 20%;'>Volume(Lt)</td>
                                        <td style='border: 1px solid black; width: 20%;'>DPP(Rupiah)</td>
                                        <td style='border: 1px solid black; width: 20%;'>PBBKB(Rupiah)</td>
                                    </tr>
                                    $trPembayaran
                                </table>
                                ";
            }

            $idIncrementPbbkb .= ")";

        $data_pendukungs = DB::select("SELECT * FROM TBL_REF_PDKG_SPTPD R LEFT JOIN (SELECT IDPENDUKUNG, FILELAMPIRAN, ROWNUM FROM TBL_D_PDKG_SPTPD_SP2D WHERE IDSPTPD IN (SELECT ID FROM TBL_M_SPTPD_SP2D WHERE id=$id)) D ON R.IDPENDUKUNG = D.IDPENDUKUNG WHERE R.JENISPAJAK=$jenispajak ORDER BY R.IDPENDUKUNG");

        $pdf = PDF::loadView('wp/pbbkb/cetak_laporan_sptpd', compact('object', 'msptpdsp2d', 'data_pendukungs', 'trCollapse', 'trPembayaran', 'grandTotalPembayaranPbbkb', 'idIncrementPbbkb'));
        return $pdf->stream('wp/pbbkb/cetak_laporan_sptpd.pdf');
    }


    public function detailPelaporan($nop, $id, $masapajak, $tahunpajak)
    {
        $jenispajak = self::KODEJENISPAJAKSP2D;

        $refSptpdPbbkbs = DB::table("TBL_REF_SPTPD_PBBKB")->orderBy('id')->get();

        $array_pembayarans = [];

        foreach ($refSptpdPbbkbs as $refSptpdPbbkb) {

            $array_pembayarans[$refSptpdPbbkb->id] = DB::select("SELECT ROWNUM,C.* FROM (SELECT KDFASILITAS, NAMA, B.IDJENISPBBKB, NVL(B.VOLUME,0) VOLUME, NVL(B.DPP,0) DPP, NVL(B.PBBKB,0) PBBKB FROM VW_REF_FASILITAS
                                          INNER JOIN
                                          TBL_D_BAYAR_SPTPD_PBBKB B ON B.IDFASILITAS=KDFASILITAS AND B.IDJENISPBBKB=$refSptpdPbbkb->id
                                          AND B.DPP > 0 AND B.IDSPTPD IN (
                                          SELECT ID FROM TBL_M_SPTPD_SP2D WHERE id=$id)
                                          WHERE KDJENISPAJAK=$jenispajak ORDER BY KDFASILITAS )C");
        }

        $trFasilitas = "";

        $fasilitas = DB::select("SELECT * FROM tbl_ref_info_sptpd WHERE JENISPAJAK=$jenispajak");

        foreach ($fasilitas as $vFasilitas) {
            if ($vFasilitas->tipe == "TEXT") {
                    $vNilai = $vFasilitas->nilai;
            } else {
                    $vNilai = fnumber($vFasilitas->nilai);
            }
            $trFasilitas .= "<tr>".
                                "<td>". $vFasilitas->nama ."</td>".
                                "<td>". $vNilai ."</td>".
                                "<td>". $vFasilitas->satuan ."</td>".
                            "</tr>";
        }

        $trCollapse = "";

        $grandTotalPembayaranPbbkb = 0;

            foreach ($refSptpdPbbkbs as $refSptpdPbbkb) {
                $trPembayaran ="";
                $total_volume = 0;
                $total_pembayaran_dpp = 0;
                $total_pembayaran_pbbkb = 0;

                $fNumberTotalVolume = "";
                $fNumberTotalDpp = "";
                $fNumberTotalPbbkb = "";
                foreach ($array_pembayarans[$refSptpdPbbkb->id] as $data_pembayaran) {
                    $total_volume += $data_pembayaran->volume;
                    $total_pembayaran_dpp += $data_pembayaran->dpp;
                    $total_pembayaran_pbbkb += $data_pembayaran->pbbkb;
                    $grandTotalPembayaranPbbkb += $data_pembayaran->pbbkb;

                    $fNumberVolume = fnumber($data_pembayaran->volume);
                    $fNumberDpp = fnumber($data_pembayaran->dpp);
                    $fNumberPbbkb = fnumber($data_pembayaran->pbbkb);

                    $fNumberTotalVolume = fnumber($total_volume);
                    $fNumberTotalDpp = fnumber($total_pembayaran_dpp);
                    $fNumberTotalPbbkb = fnumber($total_pembayaran_pbbkb);

                    $trPembayaran .= "<tr>
                                        <td>$data_pembayaran->rownum ) $data_pembayaran->nama</td>
                                        <td class='text-right'>$fNumberVolume</td>
                                        <td class='text-right'>$fNumberDpp</td>
                                        <td class='text-right'>$fNumberPbbkb</td>
                                    </tr>";
                }
                    $trPembayaran .= "<tr>
                                        <td> Total </td>
                                        <td class='text-right'>$fNumberTotalVolume</td>
                                        <td class='text-right'>$fNumberTotalDpp</td>
                                        <td class='text-right'>$fNumberTotalPbbkb</td>
                                    </tr>";

                $trCollapse .= "<div class='panel-group' id='pbbkb_accordion_$refSptpdPbbkb->id' role='tablist' aria-multiselectable='true'>
                        <div class='panel panel-primary'>
                            <div class='panel-heading' role='tab' id='pbbkb_heading_$refSptpdPbbkb->id'>
                               <h4 class='panel-title'>
                                    <a role='button' data-toggle='collapse' data-parent='#pbbkb_accordion_'.$refSptpdPbbkb->id href='#pbbkb_collapse_$refSptpdPbbkb->id' aria-expanded='false' aria-controls='#pbbkb_collapse_$refSptpdPbbkb->id'>
                                        $refSptpdPbbkb->deskripsi
                                    </a>
                               </h4>
                            </div>
                            <div id='pbbkb_collapse_$refSptpdPbbkb->id' class='panel-collapse collapse' role='tabpanel' aria-labelledby='pbbkb_heading_$refSptpdPbbkb->id'>
                                <div class='panel-body'>
                                    <span class='font-italic'>Tarif Pajak PBBKB $refSptpdPbbkb->tarifpajak %</span>
                                    <table class='table table-bordered table-striped table-hover' style='width: 80%; margin-left: 13%;'>
                                        <tr>
                                            <th width='300'>Pembayaran Dari :</th>
                                            <th>Volume (Lt)</th>
                                            <th>DPP (Rupiah)</th>
                                            <th>PBBKB (Rupiah)</th>
                                        </tr>
                                        $trPembayaran
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    ";
            }

            $folder = auth()->user()->nik_npwp_nokehakiman.'depepe';

            $dataPendukungs = DB::select("SELECT * FROM TBL_REF_PDKG_SPTPD R LEFT JOIN (SELECT IDPENDUKUNG, FILELAMPIRAN, ROWNUM FROM TBL_D_PDKG_SPTPD_SP2D WHERE IDSPTPD IN (SELECT ID FROM TBL_M_SPTPD_SP2D WHERE id=$id AND NOPD='".$nop."' AND MASAPAJAK=$masapajak AND TAHUNPAJAK=$tahunpajak)) D ON R.IDPENDUKUNG = D.IDPENDUKUNG WHERE R.JENISPAJAK = $jenispajak ORDER BY R.IDPENDUKUNG");

            $divDataPendukung = "";

            foreach ($dataPendukungs as $dataPendukung)
            {
               if ($dataPendukung->filelampiran) {
                    $filelampiran ='<a href="'.url('/images/WP/'.$folder.'/'.$dataPendukung->filelampiran).'" target="_blank">  <img src="'.url('/images/WP/'.$folder.'/'.$dataPendukung->filelampiran).'" class="img-responsive thumbnail" id="display-image-dokumen-pendukung'.$dataPendukung->id.'" style="max-width: 80%; max-height: 80px; cursor: pointer;"></a>';
               } else {
                    $filelampiran ='<img src="'.asset('/images/no-image.jpg').'" class="img-responsive thumbnail" id="display-image-dokumen-pendukung'.$dataPendukung->id.'" style="max-width: 80%; max-height: 80px; cursor: pointer;" onclick="upload_dokumen_pendukung('.$dataPendukung->id.')">';
               }

               $divDataPendukung .=
                '<div class="row clearfix data-pendukung">'.
                    '<div class="col-xs-3">'.
                        $filelampiran.
                        '<input type="file" name="imagedokumenpendukung'.$dataPendukung->id.'" id="imagedokumenpendukung'.$dataPendukung->id.'" style="display: none;" accept="image/*;capture=camera" />'.
                    '</div>'.
                    '<div class="col-xs-9">'
                        .'<p class="m-b-10 font-bold">'. $dataPendukung->deskripsi .'</p>'.
                        '<p>'.$dataPendukung->filelampiran.'</p>'.
                        '<span id="filename-dokumen-pendukung'.$dataPendukung->idpendukung.'">'.'</span>'.
                    '</div>'.
                '</div>';
            }
            $mSptpdSp2d = MSPTPDSP2D::with('refSP2D.kantor')->find($id);

            $object = ref_sp2d($nop);

            $klasifikasis = DB::select("SELECT ROWNUM, A .*FROM (SELECT KDKLASIFIKASI, NAMA FROM VW_REF_KLASIFIKASI WHERE KDJENISPAJAK = '03' ORDER BY KDKLASIFIKASI, NAMA ASC) A ORDER BY KDKLASIFIKASI");

            $tarifPajak = DB::select("SELECT * FROM vw_ref_tarifpajak WHERE kode IN (
                                         SELECT kdklasifikasi FROM vw_ref_sp2d WHERE nop='".$nop."')")[0];

            $pemungutanPbbkb = fnumber($grandTotalPembayaranPbbkb);

            return response()->json([
                "object" => $object,
                "klasifikasis" => $klasifikasis,
                "checkFasilitas" => $fasilitas,
                "trFasilitas" => $trFasilitas,
                "dataPembayarans" => $trCollapse,
                "pemungutanPbbkb" => $pemungutanPbbkb,
                "msptpdsp2d" => $mSptpdSp2d,
                "dataPendukungs" => $divDataPendukung,
                "tarifPajak" => $tarifPajak
            ]);
    }

    public function pbbkbDataTablePelaporan(Request $request, $nop)
    {
        $columns = [
            0 => 'no',
            1 => 'tglentri',
            2 => 'nopd',
            3 => 'masapajak',
            4 => 'tahunpajak',
            5 => 'status',
            6 => 'keterangan'
        ];

        $model = MSPTPDSP2D::where('nopd', $nop);

        $totalPelaporan = $model->count();
        $totalFiltered = $totalPelaporan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $search = $request->input('search.value');

        if (empty($search)) {
            if ($order == 'no') {
                $pelaporans = $model
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy('tahunpajak', 'desc')
                    ->orderBy('masapajak', 'desc')
                    ->get();
            } else {
                $pelaporans = $model
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();
            }
        }   else {
            $pelaporan = $model
                ->where(function ($query) use ($search) {
                    $query->whereRaw('lower(tanggalinput) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(nomorobjekpajak) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(masapajak) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tahunpajak) LIKE (?)', "%{$search}%");
            });

            $totalFiltered = $pelaporan->count();

            if ($order == 'no') {
                $pelaporans = $pelaporan
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy('tahunpajak', 'desc')
                    ->orderBy('masapajak', 'desc')
                    ->get();
            } else {
                $pelaporans = $pelaporan
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();
            }
        }

        $nopHasQoute = '\''.$nop.'\'';

        $data = [];
        if (!empty($pelaporans)) {
            foreach ($pelaporans as $pelaporan) {
                $nestedData['tglentri'] = $pelaporan->tglentri;
                $nestedData['nopd'] = $pelaporan->nopd;
                $nestedData['masapajak'] = bulan($pelaporan->masapajak);
                $nestedData['tahunpajak'] = $pelaporan->tahunpajak;
                $nestedData['status'] = $pelaporan->statusPelaporan->keterangan;
                $nestedData['keterangan'] =
                                '<a href="javascript:void(0)" onclick="detailPelaporan('.$nopHasQoute.','.$pelaporan->id.','.$pelaporan->masapajak.','.$pelaporan->tahunpajak.');" title="Detail Pelaporan"  id="waitingStateDetailPelaporan-'.$pelaporan->id.'"><i class="glyphicon glyphicon-th-list"></i></a>
                                <img src="/images/loads.gif" alt="Loading" style="display:none;" id="loadingStateDetailPelaporan-'.$pelaporan->id.'">';
                if ($pelaporan->status == 0) {
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="kirimBerkas('.$pelaporan->id.');" title="Kirim Data Pelaporan"><i class="glyphicon glyphicon-send"></i></a>';
                }
                if ($pelaporan->status == 1) {
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="kirimUlangKode('.$pelaporan->id.');" title="Kirim Ulang Kode Verifikasi"><i class="glyphicon glyphicon-repeat"></i></a>';
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="inputKode('.$pelaporan->id.');" title="Input Kode Verifikasi"><i class="glyphicon glyphicon-open"></i></a>';
                }
                if (in_array($pelaporan->status, [0, 3])) {
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="'.url('/wp/pbbkb/edit-pelaporan/'.$pelaporan->id).'"  title="Edit Pelaporan"><i class="glyphicon glyphicon-edit"></i></a>';
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" title="Hapus Pelaporan" onclick="hapusPelaporan('.$pelaporan->id.');"><i class="glyphicon glyphicon-trash"></i></a>';
                }
                if ($pelaporan->status == 4) {
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="'.url('/wp/pbbkb/cetak-pelaporan-sptpd/'.$pelaporan->id).'"  title="Cetak SPTPD" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
                }
                $nestedData['keterangan'] .= '</div>';

                $data[] = $nestedData;
            }
        }

        $jsonData = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPelaporan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );

        return response()->json($jsonData);
    }

    public function kirimBerkasPelaporan($id)
    {
        $msptpdsp2d = MSPTPDSP2D::findOrFail($id);
        $object = ref_sp2d($msptpdsp2d->nopd);
        $msptpdsp2d->status = 1;
        $msptpdsp2d->save();

        return json_encode([
            "message" => "sukses kirim!"
        ]);
    }

    public function editPelaporan($id)
    {
        $jenispajak = self::KODEJENISPAJAKSP2D;

        $m_sptpd_sp2d = MSPTPDSP2D::find($id);

        $fasilitas = InfoSPTPDSP2D::where('idsptpd', $id)->first();

        $refSptpdPbbkbs = RefSPTPDPBBKB::orderBy('id')->get();

        $data_pembayarans = fasilitas($jenispajak);

        $object = ref_sp2d($m_sptpd_sp2d->nopd);

        $klasifikasis = klasifikasi($jenispajak);

        $array_pembayarans = [];

        foreach ($refSptpdPbbkbs as $refSptpdPbbkb) {
            $array_pembayarans[$refSptpdPbbkb->id] = DB::select("SELECT ROWNUM,C.* FROM (SELECT KDFASILITAS, NAMA, B.IDJENISPBBKB, NVL(B.VOLUME,0) VOLUME, NVL(B.DPP,0) DPP, NVL(B.PBBKB,0) PBBKB FROM VW_REF_FASILITAS
                                            LEFT JOIN
                                            TBL_D_BAYAR_SPTPD_PBBKB B ON B.IDFASILITAS=KDFASILITAS AND B.IDJENISPBBKB=$refSptpdPbbkb->id
                                            AND B.IDSPTPD IN (
                                            SELECT ID FROM TBL_M_SPTPD_SP2D WHERE id=$id)
                                            WHERE KDJENISPAJAK=$jenispajak ORDER BY KDFASILITAS )C");

        }

        $pendukungs = pendukung($jenispajak, $id);

        $tarif_pajak = tarifpajak($object->kdklasifikasi);

        return view('wp/pbbkb/edit_pelaporan', compact("m_sptpd_sp2d", "refSptpdPbbkbs", "object", "klasifikasis", "fasilitas","array_pembayarans", "data_pembayarans", "pendukungs", "tarif_pajak"));
    }

    public function buktibayar($kode, $jenissetoran)
    {
        $buktibayar = BillSP2D::where('kode', $kode)->where('jenis', $jenissetoran)->firstOrFail();
        $masapajak = substr($buktibayar->periode, 5, 2);
        $tahunpajak = substr($buktibayar->periode, 1, 4);

        $checkMsspd =  MSSPD::where('noobjekpajak', $buktibayar->kodeobjek)->where('masapajak',$masapajak)->where('tahunpajak', $tahunpajak)->count();

        if($checkMsspd == 0) {
            $msspd_sspdid = 0;
        } else {
            $msspd = MSSPD::where('noobjekpajak', $buktibayar->kodeobjek)->where('masapajak',$masapajak)->where('tahunpajak', $tahunpajak)->first();
            $msspd_sspdid = $msspd->sspdid;
        }

        $mbayarpajak = MBayarPajak::where('kode', $msspd_sspdid)->first();

    	$buktibayar->tahunpajak = substr($buktibayar->periode, 1, 4);
    	$buktibayar->masapajak = intval(substr($buktibayar->periode, 5, 2));
    	$object = ref_sp2d($buktibayar->kodeobjek);

        $buktibayar->tahunpajak = substr($buktibayar->periode, 1, 4);
        $buktibayar->masapajak = intval(substr($buktibayar->periode, 5, 2));
        $object = ref_sp2d($buktibayar->kodeobjek);

        if($buktibayar->i_skpd == 0){
            $periode = trim($buktibayar->periode, 'B');
            $tahun = substr($periode, 0, 4);
            $bulan = substr($periode, 4, 6);
            $dataNTPD = BillSp2dNtpd::where('nopd', $buktibayar->kodeobjek)->where('jenis', $buktibayar->jenis)->where('bulan', $bulan)->where('tahun_pajak', $tahun)->get();
            $pdf = PDF::loadView('pdf.bukti_pembayaran', compact('buktibayar', 'object', 'tahun', 'bulan', 'dataNTPD'));

        } else{
            $dataNTPD = BillSp2dNtpd::where('no_ketetapan', $buktibayar->kode)->get();
            $pdf = PDF::loadView('pdf.bukti_pembayaran', compact('buktibayar', 'object', 'dataNTPD'));
        }



        return $pdf->stream('bukti_pembayaran.pdf');
    }

    public function pembayaran_setoran_masa(Request $request)
    {
        $jenispajak = self::KODEJENISPAJAKSP2D;

        $object = ref_sp2d($request->nop);
        $jenissetoran = jenisSetoran($jenispajak);

        $data['masapajak'] = $request->masapajak;
        $data['tahunpajak'] = $request->tahunpajak;
        $data['jumlah'] = preg_replace("/[^0-9]/", "", $request->jumlah);
        $data['terbilang'] = terbilang($data['jumlah']);
        foreach ($jenissetoran as $jenis) {
            $setoran = 'setoran'.$jenis->jenissetoranid;
            $data['setoran'.$jenis->jenissetoranid] = preg_replace("/[^0-9]/", "", $request->$setoran);
        }

        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();

        return view('wp/pbbkb/page_pembayaran_setoran_masa', compact('object', 'carabayar', 'jenissetoran', 'data'));
    }

    public function simpan_setoran_masa(Request $request)
    {
        $jenispajak = self::KODEJENISPAJAKSP2D;
        $object = ref_sp2d($request->nop);
        $msspd = new MSSPD;
        $msspd->sspdid = sequences('SEQ_SSPD');
        $msspd->pajakuserid = $msspd->sspdid;
        $msspd->masapajak = $request->masapajak;
        $msspd->tahunpajak = $request->tahunpajak;
        $msspd->ipaddress = $request->ip();
        $msspd->noobjekpajak = $request->nop;
        if ($msspd->save()) {
            $pokok = 0;
            $bunga = 0;
            $denda = 0;
            $sanksi = 0;
            $jenissetoran = jenisSetoran($jenispajak);
            foreach ($jenissetoran as $jenis)
            {
                $setoran = 'setoran'.$jenis->jenissetoranid;
                $dsspd = new DSSPD;
                $dsspd->id = sequences('SEQ_SSPD_DETAIL');
                $dsspd->sspdid = $msspd->sspdid;
                $dsspd->jenissetoranid = $jenis->jenissetoranid;
                $dsspd->norekening = $object->kodejenis->kd_rekening;
                $dsspd->jumlah = $request->$setoran;
                $dsspd->save();
                if ($jenis->jenissetoran == 'pokok')
                    $pokok += $dsspd->jumlah;
                if ($jenis->jenissetoran == 'bunga')
                    $bunga += $dsspd->jumlah;
                if ($jenis->jenissetoran == 'denda')
                    $denda += $dsspd->jumlah;
                if ($jenis->jenissetoran == 'sanksi')
                    $sanksi += $dsspd->jumlah;
            }
            $mbayarpajak = new MBayarPajak;
            $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
            $mbayarpajak->kodebayar = kodebayar($jenispajak);
            $mbayarpajak->kode = $msspd->sspdid;
            $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
            $mbayarpajak->userid = auth()->user()->userid;
            $mbayarpajak->carabayarid = $request->bank;
            $mbayarpajak->status = 0;
            $mbayarpajak->sspd_input = 'WP';
            if ($mbayarpajak->save()) {
                $dbayarpajak = new DBayarPajak;
                $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
                $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                $dbayarpajak->pajakuserid = auth()->user()->userid;
                $dbayarpajak->nilai = $request->jumlah;
                $dbayarpajak->thnpajak = $request->tahunpajak;
                $dbayarpajak->masapajak = $request->masapajak;
                $dbayarpajak->tanggal = date('Ymd');
                $dbayarpajak->pokok = $pokok;
                $dbayarpajak->bunga = $bunga;
                $dbayarpajak->denda = $denda;
                $dbayarpajak->sanksi = $sanksi;
                $dbayarpajak->nopd = $object->nop;
                $dbayarpajak->npwpd = $object->npwp;
                $dbayarpajak->no_skpd = 0;
                $dbayarpajak->kd_rekening = $object->kodejenis->kd_rekening;
                $dbayarpajak->kd_bunga = $object->kodejenis->kd_bunga;
                $dbayarpajak->kd_denda = $object->kodejenis->kd_denda;
                $dbayarpajak->kd_sanksi = $object->kodejenis->kd_sanksi;
                $dbayarpajak->nama_objek = $object->nama_op;
                $dbayarpajak->alamat_objek = $object->alamat_op;
                if ($dbayarpajak->save()) {
                    return redirect('/wp/pbbkb/cetak_kodebayar/'.$mbayarpajak->kodebayar);
                } else {
                    session()->flash('error', 'Pembayaran PBB-KB gagal.');
                }
            } else {
                    session()->flash('error', 'Pembayaran PBB-KB gagal.');
            }
        }
    }

    public function kirim_ulang_kode_pelaporan($id)
    {
        $msptpdsp2d = MSPTPDSP2D::findOrFail($id);
        $object = ref_sp2d($msptpdsp2d->nopd);
        $msptpdsp2d->tglkirimkode = date('Y-m-d H:i:s');
        $msptpdsp2d->kodeverifikasi = bcrypt($id.$msptpdsp2d->tglkirimkode);
        $msptpdsp2d->save();
        $user = Auth::User();
        Mail::to($user->alamatemail)->send(new SPTPDOTP($msptpdsp2d));

        return json_encode([
            "message" => "Kode Verifikasi sudah dikirim, silahkan cek email Anda!"
        ]);
    }

    public function input_kode_verifikasi_pelaporan($id)
    {
        $msptpdsp2d = MSPTPDSP2D::findOrFail($id);
        $object = ref_sp2d($msptpdsp2d->nopd);
        $expired = strtotime("+15 minutes", strtotime($msptpdsp2d->tglkirimkode));
        $now = date('Y-m-d H:i:s');
        if ($now > $expired) {
            $data['status'] = 'error';
            $data['message'] = 'Kode sudah tidak berlaku! Silahkan kirim ulang Kode Verifikasi!';
        } else {
            $data['status'] = 'success';
            $data['message'] = 'Berhasil! SPTPD Akan diverifikasi oleh Petugas!';
            $msptpdsp2d->status = 2;
            $msptpdsp2d->save();
        }

        return json_encode($data);
    }

    public function import(Request $request) {
        $rules = [
            'dataLaporan' => 'required|file|mimes:xlx,xlsx',
            'dataLampiran'=> 'required|file|mimes:zip'];
        $messages = [
            'dataLaporan.required' => 'Data Laporan tidak boleh kosong!',
            'dataLampiran.required' => 'Data Lampiran tidak boleh kosong!',
            'dataLaporan.mimes' => 'Data Laporan yang di upload hanya boleh dengan extensi xlx,xlsx',
            'dataLampiran.mimes' => 'Data Lampiran yang di upload hanya boleh dengan extensi zip',
        ];
        $validator = Validator::make($request->all(), $rules, $messages)->validate();

        $fileLaporan = $request->dataLaporan;
        $fileLampiran = $request->dataLampiran;

        $zip = Zip::open($fileLampiran);
        $zipFiles = $zip->listFiles();

        foreach($zipFiles as $zipFile) {
            $zipExt = substr(strrchr($zipFile, '.'), 1);
            if($zipExt != 'jpeg' && $zipExt != 'jpg' && $zipExt != 'png' && $zipExt != 'pdf'){
                session()->flash('error', "Maaf isi file zip hanya boleh berekstensi .jpeg, .jpg, .png, .pdf");
                return redirect('wp/pbbkb/mass_insert');
            }
        }

        // Unload data persheet
        $data = Importer::make('Excel');
        $data->load($fileLaporan)->hasHeader(true);
        $data->setSheet(1);
        $dataDetail = $data->getCollection();
        $data->setSheet(2);
        $dataPendukung = $data->getCollection();

        // Validate the nopd if exist
        unset($dataDetail[0], $dataPendukung[0]);
        $nopd = [];
        $tarifPajakArray = [];
        foreach (RefSPTPDPBBKB::orderBy('id')->get() as $refSptpdPbbkb) {
            $tarifPajakArray[$refSptpdPbbkb->id] = $refSptpdPbbkb->tarifpajak;
        }

        foreach($dataDetail as $detail) {
            $findNopdDetail = RefSP2D::where('nop', $detail['nopd'])->count();
            if($findNopdDetail == 1) {
                if(is_numeric($detail['volume']) && is_numeric($detail['dpp'])){
                    if(!empty($detail['nopd']) && !empty($detail['masapajak']) && !empty($detail['tahunpajak']) && !empty($detail['idfasilitas'])){
                        $nopd['detail'][] = $detail['nopd'];
                        $collection[$detail['nopd']."-".$detail['masapajak']."-".$detail['tahunpajak']]['nopd'] = $detail['nopd'];
                        $collection[$detail['nopd']."-".$detail['masapajak']."-".$detail['tahunpajak']]['masapajak'] = $detail['masapajak'];
                        $collection[$detail['nopd']."-".$detail['masapajak']."-".$detail['tahunpajak']]['tahunpajak'] = $detail['tahunpajak'];
                        $collection[$detail['nopd']."-".$detail['masapajak']."-".$detail['tahunpajak']]['dataDetail'][] = $detail;
                    }
                } else{
                    session()->flash('error', "Maaf Data tidak valid!");
                    return redirect('wp/pbbkb/mass_insert');
                }
            } else{
                session()->flash('error', "Maaf NOPD ".$detail['nopd']." yang anda masukan di Sheet Detail tidak valid!");
                return redirect('wp/pbbkb/mass_insert');
            }
        }

        foreach($dataPendukung as $pendukung) {
            $findNopdPendukung = RefSP2D::where('nop', $pendukung['nopd'])->count();
            if($findNopdPendukung == 1) {
                if(!empty($pendukung['nopd']) && !empty($pendukung['masapajak']) && !empty($pendukung['tahunpajak']) && !empty($pendukung['idpendukung'])) {
                    if(in_array($pendukung['namafile'], $listFiles)) {
                        $findIdPendukung = RefPDKGSPTPD::where('idpendukung',$pendukung['idpendukung'])->where('jenispajak',$request->koderef)->first();
                        if(!empty($findIdPendukung)) {
                            $nopd['pendukung'][] = $pendukung['nopd'];
                            $collection[$pendukung['nopd']."-".$pendukung['masapajak']."-".$pendukung['tahunpajak']]['nopd'] = $pendukung['nopd'];
                            $collection[$pendukung['nopd']."-".$pendukung['masapajak']."-".$pendukung['tahunpajak']]['masapajak'] = $pendukung['masapajak'];
                            $collection[$pendukung['nopd']."-".$pendukung['masapajak']."-".$pendukung['tahunpajak']]['tahunpajak'] = $pendukung['tahunpajak'];
                            $collection[$pendukung['nopd']."-".$pendukung['masapajak']."-".$pendukung['tahunpajak']]['dataPendukung'][] = $pendukung;
                        }else{
                            session()->flash('error', "Maaf ID Pendukung ".$pendukung['idpendukung']." yang anda masukan di Sheet Pendukung tidak valid/tidak ditemukan!");
                            return redirect('wp/'.$request->segment(2).'/mass_insert');
                        }
                    }
                }
            }else{
                session()->flash('error', "Maaf NOPD ".$pendukung['nopd']." yang anda masukan di Sheet Pendukung tidak valid!");
                return redirect('wp/pbbkb/mass_insert');
            }
        }

        $generatedSequence = sequences('SEQ_M_SPTPD_BULK');

        // Staging process
        // if(!empty($collection)) {

         foreach($collection as $keyLaporan => $data) {

            $objek= RefSp2d::select('npwp','kdjenispajak','kdklasifikasi','nama_op','alamat_op')
                ->where('nop',$data['nopd'])->first();

            $BillSP2D = BillSP2D::selectRaw("SUM(pokok)+SUM(kenaikan)+SUM(denda)+SUM(bunga) AS jumlah_telah_dibayar")
                ->where("kodeobjek", $data['nopd'])
                ->whereRaw("substr(periode,2,4) = '".$data['tahunpajak']."'")
                ->whereRaw("substr(periode,6,2) = '".$data['masapajak']."'")
                ->where("status", "SUDAH BAYAR")
                ->where("jenis","SETORAN MASA")
                ->first();

            $getTarif = DB::select("select tarifpajak from vw_ref_tarifpajak where kode in (select kdklasifikasi from vw_ref_sp2d where nop='".$data['nopd']."')")[0]->tarifpajak;
            $tarif = $getTarif/100;

            $laporanDB[$keyLaporan]['npwpd'] = $objek['npwp'];
            $laporanDB[$keyLaporan]['jenispajak'] = $objek['kdjenispajak'];
            $laporanDB[$keyLaporan]['idklasifikasi'] = $objek['kdklasifikasi'];
            $laporanDB[$keyLaporan]['nopd'] = $data['nopd'];
            $laporanDB[$keyLaporan]['masapajak'] = $data['masapajak'];
            $laporanDB[$keyLaporan]['tahunpajak'] = $data['tahunpajak'];
            $laporanDB[$keyLaporan]['jumlahcetak'] = 0;

            // $jumlahOmset[$keyLaporan] = 0;
            if(isset($data['dataDetail'])) {
                foreach($data['dataDetail'] as $keyDetail => $detail) {

                    // $test = $detail['dpp'] * 86 / 100;
                    // ($test);

                    $findIdFasilitas = Fasilitas::where('kdfasilitas', $detail['idfasilitas'])->count();
                    if($findIdFasilitas == 1) {
                        if(preg_match("/\d{2}.\d{2}/", $detail['idfasilitas']) && is_numeric($detail['idfasilitas']) ) {
                            $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['idfasilitas'] = $detail['idfasilitas'];
                            $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['fasilitaslain'] = 0;
                            $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['idjenispbbkb'] = $detail['idjenispbbkb'];
                            $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['volume'] = $detail['volume'];
                            $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['dpp'] = $detail['dpp'];

                            // JIKA PAKAI TARIF PAJAK
                            $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['pbbkb'] = $detail['dpp'] * $tarifPajakArray[$detail['idjenispbbkb']] / 100;
                            // JIKA TIDAK PAKAI TARIF PAJAK
                            // $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['pbbkb'] = $detail['pbbkb'];

                            // $jumlahOmset[$keyLaporan] += $detail['pbbkb'];
                        } else {
                            session()->flash('error', "Format ID Fasilitas tidak sesuai!");
                            return redirect('wp/pbbkb/mass_insert');
                        }
                    } else {
                    session()->flash('error',"Maaf ID Fasilitas ".$detail['idfasilitas']." yang anda masukan di Sheet Pendukung tidak valid!");
                    return redirect('wp/pbbkb/mass_insert');
                    }
                }
            }

            // $pajakTerutang = $jumlahOmset[$keyLaporan] * $tarif;

            $laporanDB[$keyLaporan]['status'] = 0;
            $laporanDB[$keyLaporan]['entriby'] = "BULK".$generatedSequence;
            if(isset($data['dataPendukung'])){
                foreach($data['dataPendukung'] as $keyPendukung => $pendukung){
                    $explodeExt = explode('.',$pendukung['namafile']);
                    $ext = end($explodeExt);
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['idpendukung'] = $pendukung['idpendukung'];
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['islampiran'] = "0";
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['pdkglain'] = "0";
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['filetype'] = $ext;
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['filelampiran'] = $pendukung['namafile'];
                }
            }
        }
        // } else {
        //     session()->flash('error', 'Sheet pada Excel tidak boleh kosong!');
        //     return redirect('wp/pbbkb/mass_insert');
        // }

        $folder = Auth::user()->nik_npwp_nokehakiman."depepe";
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $destination = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
        // Saving process
        foreach($laporanDB as $laporan) {
            $dblaporan = $laporan;
            unset($dblaporan['detail'], $dblaporan['pendukung']);
            $msptpd = MSPTPDSP2D::create($dblaporan);
            if (isset($laporan['detail'])) {
                foreach ($laporan['detail'] as $detail) {
                    $detail['idsptpd'] = $msptpd->id;
                    DBayarSPTPDPBBKB::create($detail);
                }
            }
            if (isset($laporan['pendukung'])) {
                foreach ($laporan['pendukung'] as $pendukung) {
                    $pendukung['idsptpd'] = $msptpd->id;
                    $zip->extract($destination, $pendukung['filelampiran']);
                    $ref = RefPDKGSPTPD::where('idpendukung', $pendukung['idpendukung'])->where('jenispajak', $request->koderef)->first();
                    $oldName = $destination."/".$pendukung['filelampiran'];
                    $newFileName = str_replace('/', '_', $ref->deskripsi).date('dmyhis').'.'.$pendukung['filetype'];
                    $newPath = $destination."/".$newFileName;
                    $rename = rename($oldName, $newPath);
                    if($rename){
                        $pendukung['filelampiran'] = $newFileName;
                    }
                    PdkgSPTPDSP2D::create($pendukung);
                }
            }
        }

        $laporanNameFile = "Laporan-".$generatedSequence.".".$fileLaporan->extension();
        $lampiranNameFile = "Laporan-".$generatedSequence.".".$fileLampiran->extension();
        $fileLaporan->move($destination."/berkas/", $laporanNameFile);
        $fileLampiran->move($destination."/berkas/", $lampiranNameFile);

        $msptpd = new MSPTPDBulk;
        $msptpd->id = $generatedSequence;
        $msptpd->entriby = Auth::user()->nik_npwp_nokehakiman;
        $msptpd->filelaporan = $laporanNameFile;
        $msptpd->filependukung = $lampiranNameFile;
        $msptpd->status = 1;
        $msptpd->keterangan = "Mass Insert telah berhasil.";
        $msptpd->save();

        session()->flash('success', "Mass Insert telah berhasil.");
        return redirect('wp/pbbkb/mass_insert');
    }

    public function mass_insert()
    {
        $objects= MSPTPDBulk::where('entriby', Auth::user()->nik_npwp_nokehakiman)->get();
        $kode = self::KODEJENISPAJAKREF;
        return view('wp.pbbkb.mass_insert', compact('objects', 'kode'));
    }

    public function template()
    {
        $pendukungs = RefPDKGSPTPD::where('jenispajak',self::KODEJENISPAJAKREF)->orderBy('idpendukung','asc')->get();
        $details = Fasilitas::where('kdjenispajak', self::KODEJENISPAJAKSP2D)->orderBy('kdfasilitas','asc')->get();
        $pbbkbjenispajak = DB::table('TBL_REF_SPTPD_PBBKB')->orderBy('id','asc')->get();
        return (new PbbkbExport($pendukungs, $details, $pbbkbjenispajak))->download('Template SP2D - '.self::JENISPAJAK.'.xlsx');
    }

    public function detailBulking(Request $request)
    {
        $master = MSPTPDSP2D::where('entriby', "BULK".$request->id)->get();
        if(!$master->isEmpty()) {
            foreach($master as $mbayar) {
                $detail[] = DBayarSPTPDPBBKB::where('idsptpd', $mbayar->id)->with('msptpd')->get();
                $pendukung[] = PdkgSPTPDSP2D::where('idsptpd', $mbayar->id)->with('msptpd')->get();
            }
            $data = [
                'master' => $master,
                'detail' => $detail,
                'pendukung' => $pendukung
            ];
            return json_encode($data);
        }
        return redirect()->back()->with('alert','Maaf kami tidak menemukan data.');
    }

}
