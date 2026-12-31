<?php

namespace App\Http\Controllers\wp;

use App\Exports\TemplateExport;
use App\Helpers\HCPHelper;
use App\Http\Controllers\Controller;
use App\Imports\CollectionImport;
use App\Mail\SPTPDOTP;
use App\Model\BillSP2D;
use App\Model\BillSp2dNtpd;
use App\Model\CaraBayar;
use App\Model\DBayarPajak;
use App\Model\DBayarSPTPDSP2D;
use App\Model\DBayarSPTPDSP2DHist;
use App\Model\DSSPD;
use App\Model\Fasilitas;
use App\Model\InfoSPTPDSP2D;
use App\Model\InfoSPTPDSP2DHist;
use App\Model\MBayarPajak;
use App\Model\MSPTPDBulk;
use App\Model\MSPTPDSP2D;
use App\Model\MSPTPDSP2DHist;
use App\Model\MSSPD;
use App\Model\PdkgSPTPDSP2D;
use App\Model\PdkgSPTPDSP2DHist;
use App\Model\PembayaranSP2D;
use App\Model\RefPDKGSPTPD;
use App\Model\RefSP2D;
use App\Model\SPTPDPetugas;
use App\Model\DBayarSPTPDPenerangan;
use App\Model\DBayarSPTPDPeneranganHist;

//Bonbill Sp2d
use App\Model\Kantor;
use App\Model\RefJenisPajakCT;
use App\Model\RefJenisPelayananCT;
use App\Model\RefJenisPelayananDetailCT;
use App\Model\DatPenomoran;
use App\Model\DatPelayanan;
use App\Model\DatPelayananDetail;
use App\Model\DatPelayananLampiran;
use App\Model\DatPelayananProses;
use App\Model\DokumenPendukungCoreTax;
use App\Model\DatObjek;
use App\Model\DatSubjek;
use App\Model\RefWil;
use App\Model\RefUnit;
use App\Model\RefParam;
use App\Model\RefTemplateDokumenPelayanan;
use App\Model\TmpReg;
use App\Model\TmpRegDetail;
use App\Model\TmpRegProses;

use App\Model\Thread;

// model dan helper VA
use App\Model\JenisPajak;
use App\Model\RefCaraBayar;
use App\Model\RefPetunjukBayar;
use App\Helpers\VirtualAccountHelper;
// pelayanan sp2d
use App\Model\MPermohonanPelayanan;
use App\Model\DPermohonanPelayanan;
use App\Model\PermohonanPetugas;
use App\Model\MPermohonanPelayananHistory;
use App\Model\DPermohonanPelayananHistory;
use App\Model\RefPropinsi;
use App\Model\RefDati2;
use App\Model\RefKecamatan;
use App\Model\RefKelurahan;
use App\Model\DatSubjekPribadi;
use App\Model\DatSubjekBadan;
use Illuminate\Support\Facades\Log;

use Auth;
use DB;
use Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Mail;
use PDF;
use Validator;
use Zip;
use File;
use Response;
use Carbon\Carbon;

class SP2DController extends Controller
{
    const BERDASARKAN_SKPD = 'skpd';
    const BERDASARKAN_KODEBAYAR = 'kodebayar';
    const STATUS_BLM_TERBAYARKAN = 'Belum Terbayarkan';
    const STATUS_TAGIHAN_BELUM_DIBAYAR = 'Tagihan Belum Dibayar';
    const JENIS_PEMBAYARAN_KODE_BAYAR = 'KODE BAYAR';

    private $slug;
    private $jenispajak;
    private $kodejenispajaksp2d;
    private $kodejenispajakref;

    public function __construct()
    {
        $this->middleware('auth:web');
        $this->slug = request()->segment(2);
        $this->jenispajak = strtoupper($this->slug);
        if ($this->slug == 'hotel') {
            $this->kodejenispajaksp2d = '04';
            $this->kodejenispajakref = '05';
            $this->pajak_sp2d = 'PBJT JASA PERHOTELAN';
        } else if ($this->slug == 'restoran') {
            $this->kodejenispajaksp2d = '05';
            $this->kodejenispajakref = '06';
            $this->pajak_sp2d = 'PBJT JASA MAKANAN/MINUMAN';
        } else if ($this->slug == 'hiburan') {
            $this->kodejenispajaksp2d = '06';
            $this->kodejenispajakref = '07';
            $this->pajak_sp2d = 'PBJT JASA KESENIAN DAN HIBURAN';
        } else if ($this->slug == 'parkir') {
            $this->kodejenispajaksp2d = '11';
            $this->kodejenispajakref = '10';
            $this->pajak_sp2d = 'PBJT JASA PARKIR';
        } else if ($this->slug == 'penerangan') {
            $this->kodejenispajaksp2d = '08';
            $this->kodejenispajakref = '09';
            $this->pajak_sp2d = 'PBJT JASA TENAGA LISTRIK';
        } else if ($this->slug == 'pbbkb') {
            $this->kodejenispajaksp2d = '03';
            $this->kodejenispajakref = '03';
            $this->pajak_sp2d = 'PBBKB';
        }
    }

    public function index()
    {
        $user = Auth::User();
        $title = $this->jenispajak;
        $slug = $this->slug;
        $id_jenis_pajak = '';

        if ($this->slug == 'hotel') {
           $id_jenis_pajak = '5';
        } else if ($this->slug == 'restoran') {
            $id_jenis_pajak = '6';
        } else if ($this->slug == 'hiburan') {
            $id_jenis_pajak = '7';
        }

        $bulan = array(
            '00' => '-- Pilih --',
            '01' => 'JANUARI',
            '02' => 'FEBRUARI',
            '03' => 'MARET',
            '04' => 'APRIL',
            '05' => 'MEI',
            '06' => 'JUNI',
            '07' => 'JULI',
            '08' => 'AGUSTUS',
            '09' => 'SEPTEMBER',
            '10' => 'OKTOBER',
            '11' => 'NOVEMBER',
            '12' => 'DESEMBER',
        );

        $ref_bulan = $bulan;

        $objects = RefSP2D::where('kdjenispajak', $this->kodejenispajaksp2d)->where('no_ktp', $user->nik_npwp_nokehakiman)->get();

        $dat_bonbill_sp2d = DB::connection('coretax')->select("SELECT A.NOPD, A.MASA_PAJAK, A.TAHUN_PAJAK,
                                                                      B.NAMA_OP, B.ALAMAT_OP,
                                                                      C.ID_PELAYANAN, C.NO_PELAYANAN, C.ID_STATUS, TO_CHAR(C.TGL_PELAYANAN, 'DD-MM-YYYY') AS TGL_PELAYANAN,
                                                                      D.NM_LOOKUP
                                                                    FROM CORETAX_NG.DAT_BONBIL A
                                                                    INNER JOIN CORETAX_NG.DAT_OBJEK B
                                                                    ON B.NOPD_NEW = A.NOPD
                                                                    INNER JOIN CORETAX_NG.DAT_PELAYANAN C
                                                                    ON C.ID_PELAYANAN = A.ID_PELAYANAN
                                                                    INNER JOIN CORETAX_NG.REF_PARAM D
                                                                    ON D.ID_PARAM = C.ID_STATUS
                                                                    WHERE
                                                                        A.USERID_PAJOL =  '$user->userid' AND
                                                                        C.ID_JENIS_PAJAK =  '$id_jenis_pajak'
                                                                    ORDER BY C.TGL_REKAM DESC ");

        $session_pln = session()->has('pln');

        $pna_list_penerima = DB::select(
            "SELECT
                ROWNUM,
                A.IDLIST,
                B.NAMANEGARA,
                UPPER( A.NAMAPNA ) NAMAPNA,
                A.NOIDCARD,
                A.JABATANPNA,
                A.URLPDF ,
                A.M_SURAT_ID,
                surat.FILE_PATH,
                surat.NAMA_FILE
            FROM
                PNA_LIST_PENERIMA A,
                PNA_REF_KDNEGARA B,
                K_M_DATA_SURAT surat
            WHERE
                A.KDNEGARA = B.KODENEGARA
                AND A.M_SURAT_ID = surat.M_SURAT_ID
                AND A.ISVALID = 'Y'"
        );

        return view('wp/global/index', compact('objects', 'user', 'title', 'slug', 'pna_list_penerima', 'session_pln', 'dat_bonbill_sp2d', 'ref_bulan'));
    }

    public function kodebayar($nop, $kode)
    {
        $title = $this->jenispajak;
        $slug = $this->slug;
        $object = ref_sp2d($nop);
        $bill_sp2d = bill_sp2d($nop, $kode);
        if (checkmpajak($kode)) {
            // abort(404);
            session()->flash('error', 'Terdapat kesalahan pada Data Kode Bayar');
            return redirect()->back()->withErrors(["Terdapat kesalahan pada Data Kode Bayar"]);
        }

        return view('wp/global/kodebayar', compact('title', 'slug', 'object', 'bill_sp2d'));
    }

    public function bayar(Request $request, $nop, $kode)
    {
        $title = $this->jenispajak;
        $slug = $this->slug;
        $user = Auth::User();
        $object = ref_sp2d($nop);
        $bill_sp2d = bill_sp2d($nop, $kode);
        if (checkmpajak($kode)) {
            return redirect('404');
        }

        $mbayarpajak = new MBayarPajak;
        $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
        $mbayarpajak->kodebayar = kodebayar($this->kodejenispajakref);
        $mbayarpajak->kode = $kode;
        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
        $mbayarpajak->userid = $user->userid;
        $mbayarpajak->carabayarid = $request->bank;
        $mbayarpajak->status = 0;
        $mbayarpajak->sspd_input = 'WP';

        if ($mbayarpajak->save()) {
            $total = $bill_sp2d->pokok + $bill_sp2d->bunga + $bill_sp2d->denda + $bill_sp2d->kenaikan;
            $dbayarpajak = new DBayarPajak;
            $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
            $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
            $dbayarpajak->pajakuserid = $user->userid;
            $dbayarpajak->nilai = $total;
            $dbayarpajak->thnpajak = $bill_sp2d->pembayaranSP2D->tahunpajak;
            $dbayarpajak->masapajak = $bill_sp2d->pembayaranSP2D->masapajak;
            $dbayarpajak->tanggal = date('Ymd');
            $dbayarpajak->pokok = $bill_sp2d->pokok;
            $dbayarpajak->bunga = $bill_sp2d->bunga;
            $dbayarpajak->denda = $bill_sp2d->denda;
            $dbayarpajak->sanksi = $bill_sp2d->kenaikan;
            $dbayarpajak->nopd = $nop;
            $dbayarpajak->npwpd = $object->npwp;
            $dbayarpajak->no_skpd = $kode;
            $dbayarpajak->kd_rekening = $object->kodejenis->kd_rekening;
            $dbayarpajak->kd_bunga = $object->kodejenis->kd_bunga;
            $dbayarpajak->kd_denda = $object->kodejenis->kd_denda;
            $dbayarpajak->kd_sanksi = $object->kodejenis->kd_sanksi;
            $dbayarpajak->nama_objek = $object->nama_op;
            $dbayarpajak->alamat_objek = $object->alamat_op;

            $url = request()->segment(2);

            if ($dbayarpajak->save()) {
                return redirect('wp/' . $slug . '/cetak_kodebayar/' . $mbayarpajak->kodebayar);
            } else {
                session()->flash('error', 'Pembayaran ' . $title . ' gagal.');
            }
        } else {
            session()->flash('error', 'Pembayaran ' . $title . ' gagal.');
        }
    }

    public function cetak_kodebayar($kodebayar)
    {
        $title = $this->jenispajak;
        $slug = $this->slug;
        $is_pln = false;
        $mbayarpajak = MBayarPajak::where('kodebayar', $kodebayar)->first();
        if (!$mbayarpajak) {
            abort(404);
        }

        $object = ref_sp2d($mbayarpajak->dbayarpajak->nopd);

        if ($slug == "penerangan") {
            $is_pln = true;
        }

        $check_jenis_setoran = PembayaranSP2D::where('sspdid', $mbayarpajak->kode)->first();

        if($mbayarpajak->carabayarid == 84) {
            $petunjukbayarvirtual1 = RefPetunjukBayar::where('carabayarid', 2)->where('parentid', 1)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual2 = RefPetunjukBayar::where('carabayarid', 2)->where('parentid', 9)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual3 = RefPetunjukBayar::where('carabayarid', 3)->where('parentid', 16)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual4 = RefPetunjukBayar::where('carabayarid', 4)->where('parentid', 24)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual5 = RefPetunjukBayar::where('carabayarid', 4)->where('parentid', 31)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual6 = RefPetunjukBayar::where('carabayarid', 3)->where('parentid', 35)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual7 = RefPetunjukBayar::where('carabayarid', 3)->where('parentid', 42)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual8 = RefPetunjukBayar::where('carabayarid', 5)->where('parentid', 51)->orderBy('nomor', 'ASC')->get();
            $carabayar1 = RefPetunjukBayar::where('carabayarid', 2)->where('petunjukbayarid', 1)->get();
            $carabayar2 = RefPetunjukBayar::where('carabayarid', 2)->where('petunjukbayarid', 9)->get();
            $carabayar3 = RefPetunjukBayar::where('carabayarid', 3)->where('petunjukbayarid', 16)->get();
            $carabayar4 = RefPetunjukBayar::where('carabayarid', 4)->where('petunjukbayarid', 24)->get();
            $carabayar5 = RefPetunjukBayar::where('carabayarid', 4)->where('petunjukbayarid', 31)->get();
            $carabayar6 = RefPetunjukBayar::where('carabayarid', 3)->where('petunjukbayarid', 35)->get();
            $carabayar7 = RefPetunjukBayar::where('carabayarid', 3)->where('petunjukbayarid', 42)->get();
            $carabayar8 = RefPetunjukBayar::where('carabayarid', 5)->where('petunjukbayarid', 51)->get();

            $history_va = $this->_getListActiveAndHistory()['history'][0];

            if ($mbayarpajak->kodebayar == $history_va['dataSet'][0]['kodebayar']) {
                $history_va['noVa'];
            } else {
                $history_va['noVa'];
            }
        } else {
            $history_va['noVa'] = '-';
        }

        if($mbayarpajak->carabayarid == 84) {
            return view('wp.global.cetak_kodebayar_print', compact('title', 'slug', 'object', 'mbayarpajak', 'check_jenis_setoran', 'is_pln', 'petunjukbayarvirtual1', 'petunjukbayarvirtual2', 'petunjukbayarvirtual3', 'petunjukbayarvirtual4', 'petunjukbayarvirtual5', 'petunjukbayarvirtual6', 'petunjukbayarvirtual7', 'petunjukbayarvirtual8', 'carabayar1', 'carabayar2', 'carabayar3', 'carabayar4', 'carabayar5', 'carabayar6', 'carabayar7', 'carabayar8', 'history_va'));
        } else {
            return view('wp.global.cetak_kodebayar_print', compact('title', 'slug', 'object', 'mbayarpajak', 'check_jenis_setoran', 'is_pln', 'history_va'));
        }
    }

    public function cetak_kodebayar_pdf($kodebayar)
    {
        $title = $this->jenispajak;
        $slug = $this->slug;
        $is_pln = false;
        $mbayarpajak = MBayarPajak::where('kodebayar', $kodebayar)->first();
        if (!$mbayarpajak) {
            abort(404);
        }

        $object = ref_sp2d($mbayarpajak->dbayarpajak->nopd);

        if (request()->segment(2) == "pbbkb") {
            $check_jenis_setoran = PembayaranSP2D::where('sspdid', $mbayarpajak->kode)->first();
            $pdf = PDF::loadView('wp/pbbkb/cetak_kodebayar_print_to_pdf', compact('object', 'mbayarpajak', 'check_jenis_setoran', 'is_pln'));
            return $pdf->stream('cetak_kodebayar_print_to_pdf.pdf');
        }
        if ($slug == "penerangan") {
            $is_pln = true;
        }

        if($mbayarpajak->carabayarid == 84) {
            $petunjukbayarvirtual1 = RefPetunjukBayar::where('carabayarid', 2)->where('parentid', 1)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual2 = RefPetunjukBayar::where('carabayarid', 2)->where('parentid', 9)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual3 = RefPetunjukBayar::where('carabayarid', 3)->where('parentid', 16)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual4 = RefPetunjukBayar::where('carabayarid', 4)->where('parentid', 24)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual5 = RefPetunjukBayar::where('carabayarid', 4)->where('parentid', 31)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual6 = RefPetunjukBayar::where('carabayarid', 3)->where('parentid', 35)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual7 = RefPetunjukBayar::where('carabayarid', 3)->where('parentid', 42)->orderBy('nomor', 'ASC')->get();
            $petunjukbayarvirtual8 = RefPetunjukBayar::where('carabayarid', 5)->where('parentid', 51)->orderBy('nomor', 'ASC')->get();
            $carabayar1 = RefPetunjukBayar::where('carabayarid', 2)->where('petunjukbayarid', 1)->get();
            $carabayar2 = RefPetunjukBayar::where('carabayarid', 2)->where('petunjukbayarid', 9)->get();
            $carabayar3 = RefPetunjukBayar::where('carabayarid', 3)->where('petunjukbayarid', 16)->get();
            $carabayar4 = RefPetunjukBayar::where('carabayarid', 4)->where('petunjukbayarid', 24)->get();
            $carabayar5 = RefPetunjukBayar::where('carabayarid', 4)->where('petunjukbayarid', 31)->get();
            $carabayar6 = RefPetunjukBayar::where('carabayarid', 3)->where('petunjukbayarid', 35)->get();
            $carabayar7 = RefPetunjukBayar::where('carabayarid', 3)->where('petunjukbayarid', 42)->get();
            $carabayar8 = RefPetunjukBayar::where('carabayarid', 5)->where('petunjukbayarid', 51)->get();

            $history_va = $this->_getListActiveAndHistory()['history'][0];

            if ($mbayarpajak->kodebayar == $history_va['dataSet'][0]['kodebayar']) {
                $history_va['noVa'];
            } else {
                $history_va['noVa'];
            }
        } else {
            $history_va['noVa'] = '-';
        }

        if($mbayarpajak->carabayarid == 84) {
            $pdf = PDF::loadView('wp/global/cetak_kodebayar_print_to_pdf', compact('title', 'object', 'mbayarpajak', 'is_pln', 'petunjukbayarvirtual1', 'petunjukbayarvirtual2', 'petunjukbayarvirtual3', 'petunjukbayarvirtual4', 'petunjukbayarvirtual5', 'petunjukbayarvirtual6', 'petunjukbayarvirtual7', 'petunjukbayarvirtual8', 'carabayar1', 'carabayar2', 'carabayar3', 'carabayar4', 'carabayar5', 'carabayar6', 'carabayar7', 'carabayar8', 'history_va'));
        } else {
            $pdf = PDF::loadView('wp/global/cetak_kodebayar_print_to_pdf', compact('title', 'object', 'mbayarpajak', 'is_pln', 'history_va'));
        }
        return $pdf->stream('cetak_kodebayar_print_to_pdf.pdf');
    }

    public function input_setoran_masa($nop)
    {
        $url = request()->segment(2);
        $object = ref_sp2d($nop);
        $duedate = false;

        if ($this->slug == "penerangan") {
            if (date('d') > 30) {
                $workDay = checkHolidayDate(date('30mY'));
                if (date('Y-m-d') > $workDay) {
                    $duedate = true;
                }
            }
        } else {
            if (date('d') > 15) {
                $workDay = checkHolidayDate(date('15mY'));
                if (date('Y-m-d') > $workDay) {
                    $duedate = true;
                }
            }
        }

        $jenissetoran = jenisSetoran($this->kodejenispajakref);

        return view('wp/global/page_input_setoran_masa', compact('object', 'url', 'duedate', 'jenissetoran'));
    }

    public function pembayaran_setoran_masa(Request $request)
    {
        $title = $this->jenispajak;
        $slug = $this->slug;
        $object = ref_sp2d($request->nop);
        $jenissetoran = jenisSetoran($this->kodejenispajakref);

        $data['masapajak'] = $request->masapajak;
        $data['tahunpajak'] = $request->tahunpajak;
        $data['jumlah'] = preg_replace("/[^0-9]/", "", $request->jumlah);
        $data['terbilang'] = terbilang($data['jumlah']);
        foreach ($jenissetoran as $jenis) {
            $setoran = 'setoran' . $jenis->jenissetoranid;
            $data['setoran' . $jenis->jenissetoranid] = preg_replace("/[^0-9]/", "", $request->$setoran);
        }

        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();

        return view('wp/global/page_pembayaran_setoran_masa', compact('object', 'title', 'slug', 'carabayar', 'jenissetoran', 'data'));
    }

    public function simpan_setoran_masa(Request $request)
    {
        $title = $this->jenispajak;
        $slug = $this->slug;
        $user = Auth::User();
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
            $jenissetoran = jenisSetoran($this->kodejenispajakref);
            foreach ($jenissetoran as $jenis) {
                $setoran = 'setoran' . $jenis->jenissetoranid;
                $dsspd = new DSSPD;
                $dsspd->id = sequences('SEQ_SSPD_DETAIL');
                $dsspd->sspdid = $msspd->sspdid;
                $dsspd->jenissetoranid = $jenis->jenissetoranid;
                $dsspd->norekening = $object->kodejenis->kd_rekening;
                $dsspd->jumlah = $request->$setoran;
                $dsspd->save();
                if ($jenis->jenissetoran == 'pokok') {
                    $pokok += $dsspd->jumlah;
                }

                if ($jenis->jenissetoran == 'bunga') {
                    $bunga += $dsspd->jumlah;
                }

                if ($jenis->jenissetoran == 'denda') {
                    $denda += $dsspd->jumlah;
                }

                if ($jenis->jenissetoran == 'sanksi') {
                    $sanksi += $dsspd->jumlah;
                }

            }

            $mbayarpajak = new MBayarPajak;
            $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
            $mbayarpajak->kodebayar = kodebayar($this->kodejenispajakref);
            $mbayarpajak->kode = $msspd->sspdid;
            $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
            $mbayarpajak->userid = $user->userid;
            $mbayarpajak->carabayarid = $request->bank;
            if($request->bank == 84) {
                $mbayarpajak->status = 3;
            }
            $mbayarpajak->status = 0;
            $mbayarpajak->sspd_input = 'WP';
            if ($mbayarpajak->save()) {
                $dbayarpajak = new DBayarPajak;
                $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
                $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                $dbayarpajak->pajakuserid = $user->userid;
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
                    if($request->bank == 84) {
                        if(!empty($object)) {
                            $tanggal = date("Y-m-d");
                            $tgl_jth_tempo = date('Y-m-d', strtotime('+14 day', strtotime($tanggal)));
                            $no_skpd = '-';

                            DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_SPOPD_DEV.BAPENDA.JAKARTA.GO.ID
                            (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, npwpd, nopd, no_skpd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                            [$mbayarpajak->kodebayar, substr($object->nama_op, 0, 30), $tgl_jth_tempo, intval($request->jumlah), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($object->alamat_op, 0, 45), $dbayarpajak->pokok, $dbayarpajak->bunga, $dbayarpajak->denda, str_replace(".", "", $object->npwp), str_replace(".", "", $dbayarpajak->nopd), $no_skpd, $dbayarpajak->thnpajak, $dbayarpajak->masapajak]);

                            $int = array(
                                "nama_bank" => 'DKI',
                                "tanggal_request" => date("Y-m-d"),
                                "user_id" => $this->_getUserId(),
                                "total_amount" => intval($request->jumlah),
                                "data_billing" => [[
                                    "kode_payment" => "2000",
                                    "kode_billing" => $mbayarpajak->kodebayar,
                                    "kd_jenis_pajak" => $this->kodejenispajakref,
                                    "nama_jenis_pajak" => $object->jenis_pajak,
                                    "tanggal_jatuh_tempo" => $tgl_jth_tempo,
                                    "nominal" => intval($request->jumlah),
                                    "nop" => str_replace(".", "", $object->nop),
                                    "no_skpd" => $no_skpd
                                ]]
                            );
                            $res = $this->create_va($int);
                        } else {
                            return redirect('wp/' .$slug. '')->withErrors(["generate_fail" => "generate nomor virtual account gagal"]);
                        }
                    }
                    return redirect('wp/' . $slug . '/cetak_kodebayar/' . $mbayarpajak->kodebayar);
                } else {
                    session()->flash('error', 'Pembayaran ' . $title . ' gagal.');
                }
            } else {
                session()->flash('error', 'Pembayaran ' . $title . ' gagal.');
            }
        }
    }

    public function buktibayar($kode, $jenissetoran)
    {
        $buktibayar = BillSP2D::where('kode', $kode)->where('jenis', $jenissetoran)->first();
        if (!$buktibayar) {
            abort(404);
        }

        $object = ref_sp2d($buktibayar->kodeobjek);
        if ($buktibayar->i_skpd == 0) {
            $periode = trim($buktibayar->periode, 'B');
            $tahun = substr($periode, 0, 4);
            $bulan = substr($periode, 4, 6);
            $dataNTPD = BillSp2dNtpd::where('nopd', $buktibayar->kodeobjek)->where('jenis', $buktibayar->jenis)->where('bulan', $bulan)->where('tahun_pajak', $tahun)->get();
            $pdf = PDF::loadView('pdf.bukti_pembayaran', compact('buktibayar', 'object', 'tahun', 'bulan', 'dataNTPD'));

        } else {
            $dataNTPD = BillSp2dNtpd::where('no_ketetapan', $buktibayar->kode)->get();
            $pdf = PDF::loadView('pdf.bukti_pembayaran', compact('buktibayar', 'object', 'dataNTPD'));
        }

        return $pdf->stream('bukti_pembayaran.pdf');
    }

    public function getDataTablePelaporan(Request $request, $slug, $nop)
    {
        $columns = array(
            0 => 'no',
            1 => 'tglentri',
            2 => 'nopd',
            3 => 'masapajak',
            4 => 'tahunpajak',
            5 => 'status',
            6 => 'keterangan',
        );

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
                    ->orderBy('tglentri', 'desc')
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
        } else {
            $pelaporan = $model
                ->where(function ($query) use ($search) {
                    $query->whereRaw('lower(tglentri) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(nopd) LIKE (?)', "%{$search}%")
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

        $data = array();
        if (!empty($pelaporans)) {
            foreach ($pelaporans as $pelaporan) {
                $nestedData['tglentri'] = $pelaporan->tglentri;
                $nestedData['nopd'] = $pelaporan->nopd;
                $nestedData['masapajak'] = bulan($pelaporan->masapajak);
                $nestedData['tahunpajak'] = $pelaporan->tahunpajak;
                $nestedData['status'] = $pelaporan->statusPelaporan->keterangan;
                $nestedData['keterangan'] = '<div id="loader' . $pelaporan->id . '" style="display: none;">
                                    <img src="' . asset('images/loads.gif') . '">
                                </div>
                                <div id="action' . $pelaporan->id . '">
                                <a href="javascript:void(0)" onclick="detailPelaporan(' . $pelaporan->id . ');" title="Detail Pelaporan"><i class="glyphicon glyphicon-th-list"></i></a>';
                // if ($pelaporan->status == 2) {
                //     $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="kirimBerkas('.$pelaporan->id.');" title="Kirim Berkas"><i class="glyphicon glyphicon-ok"></i></a>';
                // }
                if ($pelaporan->status == 0) {
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="kirimPelaporan(' . $pelaporan->id . ');" title="Kirim Data Pelaporan"><i class="glyphicon glyphicon-send"></i></a>';
                }
                if ($pelaporan->status == 3) {
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="kirimBerkas(' . $pelaporan->id . ');" title="Kirim Berkas"><i class="glyphicon glyphicon-ok"></i></a>&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Detail Info" onclick="detail_info(\'' . $pelaporan->id . '\')"><i class="glyphicon glyphicon-envelope"></i></a>';
					$nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $pelaporan->id . ', \' pelaporan sptpd\')"><i class="glyphicon glyphicon-comment"></i></a>';
                }
                if ($pelaporan->status == 2) {
					$nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $pelaporan->id . ', \' pelaporan sptpd\')"><i class="glyphicon glyphicon-comment"></i></a>';
                }
                if ($pelaporan->status == 1) {
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="kirimUlangKode(' . $pelaporan->id . ');" title="Kirim Ulang Kode Verifikasi"><i class="glyphicon glyphicon-repeat"></i></a>';
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="inputKode(' . $pelaporan->id . ');" title="Input Kode Verifikasi"><i class="glyphicon glyphicon-open"></i></a>';
                }
                if (in_array($pelaporan->status, [0, 3])) {
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url('wp/' . $slug . '/edit_pelaporan/' . $pelaporan->id) . '"  title="Edit Pelaporan"><i class="glyphicon glyphicon-edit"></i></a>';
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)"  title="Hapus Pelaporan" onclick="hapusPelaporan(' . $pelaporan->id . ');"><i class="glyphicon glyphicon-trash"></i></a>';
                }


                if ($pelaporan->status == 4) {
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url('wp/' . $slug . '/cetak_pelaporan_sptpd/' . $pelaporan->id) . '"  title="Cetak SPTPD" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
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

    public function kirim_berkas_pelaporan($id)
    {
        $msptpdsp2d = MSPTPDSP2D::findOrFail($id);
        $object = ref_sp2d($msptpdsp2d->nopd);
        $msptpdsp2d->status = 2;
        $msptpdsp2d->save();

        return json_encode([
            "message" => "sukses kirim!",
        ]);
    }

    public function kirim_data_pelaporan($id)
    {
        $msptpdsp2d = MSPTPDSP2D::findOrFail($id);
        $object = ref_sp2d($msptpdsp2d->nopd);
        $msptpdsp2d->status = 1;
        $msptpdsp2d->tglpelaporan = date('Y-m-d H:i:s');
        $msptpdsp2d->tglkirimkode = date('Y-m-d H:i:s');
        $msptpdsp2d->kodeverifikasi = generateKodeVerifikasi(5);
        $msptpdsp2d->save();

        $message = "
        Kode Verifikasi untuk SPTPD ".refJenisPajakSP2D($msptpdsp2d->jenispajak)." Anda dengan NOP $msptpdsp2d->nopd, Nama Objek ".$msptpdsp2d->refSP2D->nama_op." yang beralamat di ".$msptpdsp2d->refSP2D->alamat_op." Periode Bulan bulan($msptpdsp2d->masapajak) Tahun $msptpdsp2d->tahunpajak adalah <br><br><strong>$msptpdsp2d->kodeverifikasi</strong><br><br>Silahkan input kode ini di menu pelaporan.<br>
        Kode ini berlaku selama 5 menit setelah $msptpdsp2d->tglkirimkode
        <br /><br />
        Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.";
        Thread::generateMessageBySystem($message);
        $user = Auth::User();
        Mail::to($user->alamatemail)->send(new SPTPDOTP($msptpdsp2d));

        return json_encode([
            "message" => "Kode Verifikasi sudah dikirim, silahkan cek email Anda!",
        ]);
    }

    public function kirim_ulang_kode_pelaporan($id)
    {
        $msptpdsp2d = MSPTPDSP2D::findOrFail($id);
        $object = ref_sp2d($msptpdsp2d->nopd);
        $msptpdsp2d->tglkirimkode = date('Y-m-d H:i:s');
        $msptpdsp2d->kodeverifikasi = generateKodeVerifikasi(5);
        $msptpdsp2d->save();
        $user = Auth::User();

        $message = "
        Kode Verifikasi untuk SPTPD ".refJenisPajakSP2D($msptpdsp2d->jenispajak)." Anda dengan NOP $msptpdsp2d->nopd, Nama Objek ".$msptpdsp2d->refSP2D->nama_op." yang beralamat di ".$msptpdsp2d->refSP2D->alamat_op." Periode Bulan bulan($msptpdsp2d->masapajak) Tahun $msptpdsp2d->tahunpajak adalah <br><br><strong>$msptpdsp2d->kodeverifikasi</strong><br><br>Silahkan input kode ini di menu pelaporan.<br>
        Kode ini berlaku selama 5 menit setelah $msptpdsp2d->tglkirimkode
        <br /><br />
        Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.";
        Thread::generateMessageBySystem($message);
        Mail::to($user->alamatemail)->send(new SPTPDOTP($msptpdsp2d));

        return json_encode([
            "message" => "Kode Verifikasi sudah dikirim, silahkan cek email Anda!",
        ]);
    }

    public function input_kode_verifikasi_pelaporan(Request $request, $id)
    {
        $msptpdsp2d = MSPTPDSP2D::where('id', $id)->where('kodeverifikasi', $request->kodeverifikasi)->first();
        if ($msptpdsp2d) {
            $object = ref_sp2d($msptpdsp2d->nopd);
            $expired = strtotime("+5 minutes", strtotime($msptpdsp2d->tglkirimkode));
            $now = strtotime(date('Y-m-d H:i:s'));
            if ($now > $expired) {
                $data['status'] = 'error';
                $data['message'] = 'Kode sudah tidak berlaku! Silahkan kirim ulang Kode Verifikasi!';
            } else {
                $data['status'] = 'success';
                $data['message'] = 'Berhasil! SPTPD Akan diverifikasi oleh Petugas!';
                $msptpdsp2d->status = 2;
                $msptpdsp2d->save();
            }
        } else {
            $data['status'] = 'error';
            $data['message'] = 'Kode Verifikasi anda tidak cocok!';
        }

        return json_encode($data);
    }

    public function detail_pelaporan($id)
    {
        $user = Auth::User();
        $msptpdsp2d = MSPTPDSP2D::find($id);
        $object = ref_sp2d($msptpdsp2d->nopd);
        $msptpdsp2d->pajakterutang = fnumber(($msptpdsp2d->dpp * $object->tarifpajak->tarifpajak / 100));
        $msptpdsp2d->dpp = fnumber($msptpdsp2d->dpp);
        $msptpdsp2d->sanksiadministrasi = fnumber($msptpdsp2d->sanksiadministrasi);
        $msptpdsp2d->pajaksudahbayar = fnumber($msptpdsp2d->pajaksudahbayar);
        $msptpdsp2d->pajakkurangbayar = fnumber($msptpdsp2d->pajakkurangbayar);
        $msptpdsp2d->pajaklebihbayar = fnumber($msptpdsp2d->pajaklebihbayar);

        $fasilitas = InfoSPTPDSP2D::where('idsptpd', $id)->get();

        $sumPajakTerutangPPJ = 0;
        if($this->slug == 'penerangan'){
            $data_pembayarans = DBayarSPTPDPenerangan::where('idsptpd', $id)->get();
            foreach($data_pembayarans as $bayar){
                $sumPajakTerutangPPJ += $bayar->volume * $bayar->harga_jual * $bayar->tarif / 100;
            }
        }else{
            $data_pembayarans = DBayarSPTPDSP2D::where('idsptpd', $id)->get();
        }

        $tr = "";
        $key = 1;
        if($this->slug == 'penerangan'){
            foreach ($data_pembayarans as $data_pembayaran) {
                $tr .= "<tr>" .
                "<td>" . $key . ' ) ' . $data_pembayaran->fasilitas->nama . "</td>" .
                "<td style='text-align: center'>" . $data_pembayaran->volume . "</td>" .
                "<td style='text-align: center'>" . fnumber($data_pembayaran->harga_jual) . "</td>" .
                "<td style='text-align: center'>" . $data_pembayaran->tarif .' %'. "</td>" .
                "<td style='text-align: right;' class='data-pembayaran'>" . fnumber($data_pembayaran->volume * $data_pembayaran->harga_jual * $data_pembayaran->tarif /100) . "</td>" .
                // "<td style='text-align: right;' class='data-pembayaran'>" . fnumber($data_pembayaran->volume * $data_pembayaran->harga_jual) . "</td>" .
                    "</tr>";
                $key++;
            }
        }else{
            foreach ($data_pembayarans as $data_pembayaran) {
                $tr .= "<tr>" .
                "<td>" . $key . ' ) ' . $data_pembayaran->fasilitas->nama . "</td>" .
                "<td style='text-align: right;' class='data-pembayaran'>" . fnumber($data_pembayaran->jumlah) . "</td>" .
                    "</tr>";
                $key++;
            }
        }



        $trFasilitas = '';
        foreach ($fasilitas as $fasilitas_object) {
            if ($fasilitas_object->refInfo->tipe == "TEXT") {
                $nilaiFasilitas = $fasilitas_object->nilai;
            } else {
                $nilaiFasilitas = fnumber($fasilitas_object->nilai);
            }
            $trFasilitas .= "<tr>" .
            "<td>" . $fasilitas_object->refInfo->nama . "</td>" .
            "<td>" . $nilaiFasilitas . "</td>" .
            "<td>" . $fasilitas_object->refInfo->satuan . "</td>" .
                "</tr>";
        }

        $pendukungs = pendukung($this->kodejenispajakref, $id);

        $div = '';
        $folder = $user->nik_npwp_nokehakiman . 'depepe';
        foreach ($pendukungs as $pendukung) {
            $href = 'javascript:void(0);';
            if ($pendukung->filelampiran) {
                if ($pendukung->filetype == 'pdf') {
                    $src = url('images/pdf.png');
                    $href = url('images/WP/' . $folder . '/' . $pendukung->filelampiran);
                } else if ($pendukung->filetype == 'xls' || $pendukung->filetype == 'xlsx') {
                    $src = url('images/excel.png');
                    $href = url('images/WP/' . $folder . '/' . $pendukung->filelampiran);
                } else {
                    $src = $href = url('images/WP/' . $folder . '/' . $pendukung->filelampiran);
                }
                $filelampiran = '<a href="' . $href . '" target="_blank"><img src="' . $src . '" class="img-responsive thumbnail" id="display-image-dokumen-pendukung' . $pendukung->id . '" style="max-width: 80%; max-height: 80px; cursor: pointer;"></a>';
            } else {
                $filelampiran = '<img src="' . asset('/images/no-image.jpg') . '" class="img-responsive thumbnail" style="max-width: 80%; max-height: 80px;">';
            }

            $div .= '<div class="row clearfix data-pendukung">' .
            '<div class="col-xs-3">' .
            $filelampiran .
            '<input type="file" name="imagedokumenpendukung' . $pendukung->id . '" id="imagedokumenpendukung' . $pendukung->id . '" style="display: none;" accept="image/*;capture=camera" />' .
            '</div>' .
            '<div class="col-xs-9">' .
            '<p class="m-b-10 font-bold">' . $pendukung->deskripsi . '</p>' .
            '<span id="filename-dokumen-pendukung' . $pendukung->idpendukung . '"><a href="' . $href . '" target="_blank">' . $pendukung->filelampiran . '</a></span>' .
                '</div>' .
                '</div>';
        }

        return response()->json([
            "object" => $object,
            "klasifikasis" => klasifikasi($this->kodejenispajaksp2d),
            "trFasilitas" => $trFasilitas,
            "checkFasilitas" => $fasilitas,
            "dataPembayarans" => $tr,
            "msptpdsp2d" => $msptpdsp2d,
            "dataPendukungs" => $div,
            "tarifPajak" => $object->tarifpajak->tarifpajak,
            "pajakTerutangPPJ" => fnumber((int)$sumPajakTerutangPPJ),
        ]);
    }

    public function hapus_pelaporan($id)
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

        $dbayarPenerangans = DBayarSPTPDPenerangan::where('idsptpd', $id)->get();
        if ($dbayarPenerangans) {
            foreach ($dbayarPenerangans as $dbayarPenerangan) {
                DBayarSPTPDPeneranganHist::create($dbayarPenerangan->toArray());
                $dbayarPenerangan->delete();
            }
        }

        $dbayars = DBayarSPTPDSP2D::where('idsptpd', $id)->get();
        if ($dbayars) {
            foreach ($dbayars as $dbayar) {
                DBayarSPTPDSP2DHist::create($dbayar->toArray());
                $dbayar->delete();
            }
        }

        MSPTPDSP2DHist::create($msptpdsp2d->toArray());
        $msptpdsp2d->delete();

        return json_encode([
            "message" => "sukses menghapus laporan!",
        ]);
    }

    public function add_detail_pelaporan($nop)
    {
        $title = $this->jenispajak;
        $slug = $this->slug;

        $object = ref_sp2d($nop);
        $klasifikasis = klasifikasi($this->kodejenispajaksp2d);
        $infosptpd = infosptpd($this->kodejenispajakref);
        $fasilitases = fasilitas($this->kodejenispajaksp2d);
        $tarifpajak = tarifpajak($object->kdklasifikasi);
        $pendukungs = pendukung($this->kodejenispajakref);

      //dd($fasilitases);
     // die();

        if($this->slug == 'penerangan'){
            return view('wp/global/add_detail_pelaporan_ppj', compact('title', 'slug', 'object', 'klasifikasis', 'infosptpd', 'fasilitases', 'tarifpajak', 'pendukungs'));
        }

        return view('wp/global/add_detail_pelaporan', compact('title', 'slug', 'object', 'klasifikasis', 'infosptpd', 'fasilitases', 'tarifpajak', 'pendukungs'));
    }

    public function store_pelaporan(Request $request, $nop)
    {
        $user = Auth::User();
        $object = ref_sp2d($nop);
        $msptpdsp2d = new MSPTPDSP2D;
        $msptpdsp2d->npwpd = $object->npwp;
        $msptpdsp2d->jenispajak = $this->kodejenispajaksp2d;
        $msptpdsp2d->idklasifikasi = $request->klasifikasiusaha;
        $msptpdsp2d->sanksiadministrasi = preg_replace("/[^0-9]/", "", $request->sanksiadministrasi);
        $msptpdsp2d->pajaksudahbayar = preg_replace("/[^0-9]/", "", $request->jumlahpajakyangtelahdibayar);
        $msptpdsp2d->pajaklebihbayar = preg_replace("/[^0-9]/", "", $request->pajaklebihbayar);
        $msptpdsp2d->pajakkurangbayar = preg_replace("/[^0-9]/", "", $request->pajakkurangbayar);
        $msptpdsp2d->nopd = $nop;
        $msptpdsp2d->masapajak = $request->masapajak;
        $msptpdsp2d->tahunpajak = $request->tahunpajak;
        $msptpdsp2d->jumlahcetak = 0;
        $msptpdsp2d->entriby = $user->id;
        $msptpdsp2d->dpp = preg_replace("/[^0-9]/", "", $request->dasarpengenaanpajak);
        $msptpdsp2d->tarifpajak = $request->tarifpajak;
        $msptpdsp2d->save();

        if ($msptpdsp2d->save()) {

            if($this->slug == 'penerangan'){


                foreach (fasilitas($this->kodejenispajaksp2d) as $data_pembayaran) {
                    $v_pembayaran_volume = "datapembayaran_volume" . str_replace('.', '_', $data_pembayaran->kdfasilitas);
                    $v_pembayaran_harga_jual = "datapembayaran_harga_jual" . str_replace('.', '_', $data_pembayaran->kdfasilitas);
                    $v_pembayaran_tarif = "datapembayaran_tarif" . str_replace('.', '_', $data_pembayaran->kdfasilitas);

                    $d_bayar_sptpd_penerangan = new DBayarSPTPDPenerangan;
                    $d_bayar_sptpd_penerangan->idsptpd = $msptpdsp2d->id;
                    $d_bayar_sptpd_penerangan->idfasilitas = $data_pembayaran->kdfasilitas;

                    $d_bayar_sptpd_penerangan->volume = preg_replace("/[^0-9]/", "", $request->$v_pembayaran_volume);
                    $d_bayar_sptpd_penerangan->harga_jual = preg_replace("/[^0-9]/", "", $request->$v_pembayaran_harga_jual);
                    $d_bayar_sptpd_penerangan->tarif = floatval(str_replace("%", "", $request->$v_pembayaran_tarif));
                    $d_bayar_sptpd_penerangan->save();
                }

            }else{
                foreach (fasilitas($this->kodejenispajaksp2d) as $data_pembayaran) {
                    $v_pembayaran = "datapembayaran" . str_replace('.', '_', $data_pembayaran->kdfasilitas);
                    $d_bayar_sptpd_sp2d = new DBayarSPTPDSP2D;
                    $d_bayar_sptpd_sp2d->idsptpd = $msptpdsp2d->id;
                    $d_bayar_sptpd_sp2d->idfasilitas = $data_pembayaran->kdfasilitas;
                    $d_bayar_sptpd_sp2d->fasilitaslain = 0;
                    $d_bayar_sptpd_sp2d->jumlah = preg_replace("/[^0-9]/", "", $request->$v_pembayaran);
                    $d_bayar_sptpd_sp2d->save();
                }
            }

            foreach (pendukung($this->kodejenispajakref) as $data_pendukung) {
                if (!empty($request->file('imagedokumenpendukung' . $data_pendukung->idpendukung))) {
                    if ($request->hasFile('imagedokumenpendukung' . $data_pendukung->idpendukung)) {
                        $dokumen = $request->file('imagedokumenpendukung' . $data_pendukung->idpendukung);
                        $folder = $user->nik_npwp_nokehakiman . 'depepe';
                        $pajakonlinefiles = config('bprd.pajakonlinefiles');
                        $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
                        $filename = str_replace('/', '_', $data_pendukung->deskripsi) . date('dmyhis') . '.' . $dokumen->getClientOriginalExtension();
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

            foreach (infosptpd($this->kodejenispajakref) as $fasilitas_object) {
                $v_fasilitas = "kodeinfo" . $fasilitas_object->id;
                $info_sptpd = new InfoSPTPDSP2D;
                $info_sptpd->idsptpd = $msptpdsp2d->id;
                $info_sptpd->kodeinfo = $fasilitas_object->kodeinfo;
                if ($fasilitas_object->tipe == "NUMBER") {
                    $info_sptpd->nilai = intval(str_replace(".", "", $request->$v_fasilitas));
                } else {
                    $info_sptpd->nilai = $request->$v_fasilitas;
                }
                $info_sptpd->save();
            }
            session()->flash('success', 'Berhasil menambahkan Pelaporan!');
            return redirect('/wp/' . $this->slug);
        }
    }

    public function edit_pelaporan($id)
    {
        // dd('here');
        $title = $this->jenispajak;
        $slug = $this->slug;
        $user = Auth::User();
        $m_sptpd_sp2d = MSPTPDSP2D::find($id);
        $object = ref_sp2d($m_sptpd_sp2d->nopd);
        $klasifikasis = klasifikasi($this->kodejenispajaksp2d);
        $fasilitases = InfoSPTPDSP2D::where('idsptpd', $id)->first();

        if($this->slug == 'penerangan'){
            $data_pembayarans = DBayarSPTPDPenerangan::where('idsptpd', $id)->get();
        }else{
            $data_pembayarans = DBayarSPTPDSP2D::where('idsptpd', $id)->get();
        }

        $tarifpajak = tarifpajak($object->kdklasifikasi);
        $msptpdsp2d = MSPTPDSP2D::find($id);
        $klasifikasis = klasifikasi($this->kodejenispajaksp2d);
        $infosptpds = InfoSPTPDSP2D::where('idsptpd', $id)->get();
        $fasilitases = fasilitas($this->kodejenispajaksp2d);
        $tarifpajak = tarifpajak($object->kdklasifikasi);
        $pendukungs = pendukung($this->kodejenispajakref, $id);

    //    dd($data_pembayarans);
       //die();

        if($this->slug == 'penerangan'){
            return view('wp/global/edit_pelaporan_ppj', compact('title', 'slug', 'object', 'klasifikasis', 'infosptpds', 'fasilitases', 'tarifpajak', 'pendukungs', 'm_sptpd_sp2d', 'data_pembayarans'));
        }else{
            return view('wp/global/edit_pelaporan', compact('title', 'slug', 'object', 'klasifikasis', 'infosptpds', 'fasilitases', 'tarifpajak', 'pendukungs', 'm_sptpd_sp2d', 'data_pembayarans'));
        }
    }

    public function update_pelaporan(Request $request, $id)
    {

        $user = Auth::User();
        $m_sptpd_sp2d = MSPTPDSP2D::find($id);


        $object = ref_sp2d($m_sptpd_sp2d->nopd);
        $m_sptpd_sp2d->npwpd = $object->npwp;
        $m_sptpd_sp2d->jenispajak = $this->kodejenispajaksp2d;
        $m_sptpd_sp2d->idklasifikasi = $request->klasifikasiusaha;
        $m_sptpd_sp2d->sanksiadministrasi = preg_replace("/[^0-9]/", "", $request->sanksiadministrasi);
        $m_sptpd_sp2d->pajaksudahbayar = preg_replace("/[^0-9]/", "", $request->jumlahpajakyangtelahdibayar);
        $m_sptpd_sp2d->pajaklebihbayar = preg_replace("/[^0-9]/", "", $request->pajaklebihbayar);
        $m_sptpd_sp2d->pajakkurangbayar = preg_replace("/[^0-9]/", "", $request->pajakkurangbayar);
        $m_sptpd_sp2d->masapajak = $request->masapajak;
        $m_sptpd_sp2d->tahunpajak = $request->tahunpajak;
        $m_sptpd_sp2d->jumlahcetak = 0;
        $m_sptpd_sp2d->dpp = preg_replace("/[^0-9]/", "", $request->dasarpengenaanpajak);
        $m_sptpd_sp2d->tarifpajak = $request->tarifpajak;
        $m_sptpd_sp2d->save();

        if ($m_sptpd_sp2d->save()) {

            if($this->slug == 'penerangan'){

                foreach (fasilitas($this->kodejenispajaksp2d) as $data_pembayaran) {

                    $v_pembayaran_volume = "datapembayaran_volume" . str_replace('.', '_', $data_pembayaran->kdfasilitas);
                    $v_pembayaran_harga_jual = "datapembayaran_harga_jual" . str_replace('.', '_', $data_pembayaran->kdfasilitas);
                    $v_pembayaran_tarif = "datapembayaran_tarif" . str_replace('.', '_', $data_pembayaran->kdfasilitas);

                    $d_bayar_sptpd_penerangan = DBayarSPTPDPenerangan::where('idsptpd', $id)->where('idfasilitas', $data_pembayaran->kdfasilitas)->first();

                    if($d_bayar_sptpd_penerangan){
                        $d_bayar_sptpd_penerangan->volume = preg_replace("/[^0-9]/", "", $request->$v_pembayaran_volume);
                        $d_bayar_sptpd_penerangan->harga_jual = preg_replace("/[^0-9]/", "", $request->$v_pembayaran_harga_jual);
                        $d_bayar_sptpd_penerangan->tarif = floatval(str_replace("%", "", $request->$v_pembayaran_tarif));
                        $d_bayar_sptpd_penerangan->save();
                    }
                }

            }else{
                foreach (fasilitas($this->kodejenispajaksp2d) as $data_pembayaran) {
                    $v_pembayaran = "datapembayaran" . str_replace('.', '_', $data_pembayaran->kdfasilitas);
                    $d_bayar_sptpd_sp2d = DBayarSPTPDSP2D::where('idsptpd', $id)->where('idfasilitas', $data_pembayaran->kdfasilitas)->first();
                    if($d_bayar_sptpd_sp2d){
                        $d_bayar_sptpd_sp2d->idfasilitas = $data_pembayaran->kdfasilitas;
                        $d_bayar_sptpd_sp2d->fasilitaslain = 0;
                        $d_bayar_sptpd_sp2d->jumlah = preg_replace("/[^0-9]/", "", $request->$v_pembayaran);
                        $d_bayar_sptpd_sp2d->save();
                    }
                }
            }

            foreach (pendukung($this->kodejenispajakref) as $data_pendukung) {
                if (!empty($request->file('imagedokumenpendukung' . $data_pendukung->idpendukung))) {
                    $dokumen = $request->file('imagedokumenpendukung' . $data_pendukung->idpendukung);
                    $folder = $user->nik_npwp_nokehakiman . 'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
                    $filename = str_replace('/', '_', $data_pendukung->deskripsi) . date('dmyhis') . '.' . $dokumen->getClientOriginalExtension();
                    $dokumen->move($destination, $filename);

                    $sptpd_sp2d = PdkgSPTPDSP2D::where('idsptpd', $id)->where('idpendukung', $data_pendukung->idpendukung)->first();
                    if (empty($sptpd_sp2d)) {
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

            foreach (infosptpd($this->kodejenispajakref) as $fasilitas_object) {
                $v_fasilitas = "kodeinfo" . $fasilitas_object->id;
                $info_sptpd = InfoSPTPDSP2D::where('idsptpd', $id)->where('kodeinfo', $fasilitas_object->kodeinfo)->first();
                if ($fasilitas_object->tipe == "NUMBER") {
                    $info_sptpd->nilai = intval(str_replace(".", "", $request->$v_fasilitas));
                } else {
                    $info_sptpd->nilai = $request->$v_fasilitas;
                }
                $info_sptpd->save();
            }
        }

        session()->flash('success', 'Berhasil mengubah Pelaporan!');
        return redirect('/wp/' . $this->slug);
    }

    public function cetak_pelaporan_sptpd($id)
    {
        $title = $this->jenispajak;
        $msptpdsp2d = MSPTPDSP2D::find($id);
        $object = ref_sp2d($msptpdsp2d->nopd);
        $fasilitases = fasilitas($this->kodejenispajaksp2d);
        $user = Auth::User();
        $petugas = SPTPDPetugas::where('idsptpd', $id)->orderBy('id', 'desc')->first();
        $bayars = DBayarSPTPDPenerangan::where('idsptpd', $id)->get();


        $data_pendukungs = DB::select("SELECT * FROM TBL_REF_PDKG_SPTPD R LEFT JOIN (SELECT IDPENDUKUNG, FILELAMPIRAN, ROWNUM FROM TBL_D_PDKG_SPTPD_SP2D WHERE IDSPTPD = $id) D ON R.IDPENDUKUNG = D.IDPENDUKUNG WHERE R.JENISPAJAK = $this->kodejenispajakref ORDER BY R.IDPENDUKUNG");

        if($this->slug == 'penerangan'){
            $pdf = PDF::loadView('pdf/cetak_laporan_sptpd_ppj', compact('object', 'petugas', 'user', 'title', 'data_pendukungs', 'msptpdsp2d', 'bayars', 'fasilitases'));
            return $pdf->stream('pdf/cetak_laporan_sptpd_ppj.pdf');
        }else{
            $pdf = PDF::loadView('pdf/cetak_laporan_sptpd', compact('object', 'petugas', 'user', 'title', 'data_pendukungs', 'msptpdsp2d'));
            return $pdf->stream('pdf/cetak_laporan_sptpd.pdf');
        }

    }

    public function detailMessage(Request $request)
    {
        $data = SPTPDPetugas::where('idsptpd', $request->id)->orderBy('id', 'desc')->first();
        return json_encode($data);
    }

    public function mass_insert()
    {

        $title = $this->slug;
        $url = $this->slug;
        $kode = $this->kodejenispajakref;
        $path = Auth::user()->nik_npwp_nokehakiman . "depepe";
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $path;
        $objects = MSPTPDBulk::where('entriby', Auth::user()->nik_npwp_nokehakiman)->get();
        foreach ($objects as $object) {
            $object->filelaporan = '<a href="' . url('images/WP/' . $path . "/" . $object->filelaporan) . '" title="File Laporan">' . $object->filelaporan . '</a>';
            $object->filependukung = '<a href="' . url('images/WP/' . $path . "/" . $object->filependukung) . '" title="File Laporan">' . $object->filependukung . '</a>';
        }

        return view('wp.global.mass_insert', compact('title', 'url', 'objects', 'kode'));

    }

    public function template()
    {
        $pendukungs = RefPDKGSPTPD::where('jenispajak', $this->kodejenispajakref)->orderBy('idpendukung', 'asc')->get();
        $details = Fasilitas::where('kdjenispajak', $this->kodejenispajaksp2d)->orderBy('kdfasilitas', 'asc')->get();

        return (new TemplateExport($pendukungs, $details))->download('Template SP2D - ' . $this->jenispajak . '.xlsx');
    }

    public function import(Request $request)
    {
        set_time_limit(0); //Menghapus limit execution time saat function berjalan
        $rules = [
            'dataLaporan' => 'required|file|mimes:xls,xlsx|max:3000',
            'dataLampiran' => 'required|file|mimes:zip|max:3000'];
        $messages = [
            'dataLaporan.required' => 'Data Laporan tidak boleh kosong!',
            'dataLampiran.required' => 'Data Lampiran tidak boleh kosong!',
            'dataLaporan.file' => 'Data Lampiran bukan sebuah file!',
            'dataLampiran.file' => 'Data Lampiran bukan sebuah file!',
            'dataLaporan.mimes' => 'Data Laporan yang di upload hanya boleh dengan extensi xlx,xlsx',
            'dataLampiran.mimes' => 'Data Lampiran yang di upload hanya boleh dengan extensi zip',
            'dataLaporan.max' => 'Data yang di upload maximal berukuran 3 Mb',
            'dataLampiran.max' => 'Data yang di upload maximal berukuran 3 Mb',
        ];
        Validator::make($request->all(), $rules, $messages)->validate();
        $fileLaporan = $request->dataLaporan;
        $fileLampiran = $request->dataLampiran;
        $zipContent = Zip::open($fileLampiran);
        $listFiles = $zipContent->listFiles();

        foreach ($listFiles as $content) {
            $contentExtension = substr(strrchr($content, '.'), 1);
            if (!in_array($contentExtension, ['jpeg', 'jpg', 'png', 'pdf'])) {
                session()->flash('error', "Maaf isi file zip hanya boleh berekstensi .jpeg, .jpg, .png, .pdf");
                return redirect('wp/' . $request->segment(2) . '/mass_insert');
            }
        }

        // Unload data persheet
        $getDataExcel = Excel::toCollection(new CollectionImport, $fileLaporan);
        if (isset($getDataExcel[1])) {
            if ((count($getDataExcel[0][0]) != 5) || (count($getDataExcel[1][0]) != 5)) {
                session()->flash('error', "Ada masalah dengan file excel Anda, silahkan download dan gunakan template excel yang baru!");
                return redirect('wp/' . $request->segment(2) . '/mass_insert');
            }
        } else {
            session()->flash('error', "Ada masalah dengan file excel Anda, silahkan download dan gunakan template excel yang baru!");
            return redirect('wp/' . $request->segment(2) . '/mass_insert');
        }

        $this->extractImportData($getDataExcel[0]);
        $dataDetail = $this->importData;
        $this->extractImportData($getDataExcel[1]);
        $dataPendukung = $this->importData;

        foreach ($dataDetail as $detail) {
            if (empty($detail['nopd'])) {
                continue;
            }
            $findNopdDetail = RefSP2D::select('nop')->where('nop', $detail['nopd'])->count();
            if ($findNopdDetail < 1) {
                session()->flash('error', "Maaf NOPD " . $detail['nopd'] . " yang anda masukan di Sheet Detail tidak valid!");
                return redirect('wp/' . $this->slug . '/mass_insert');
            }
            if (!is_numeric($detail['jumlahbayar'])) {
                session()->flash('error', "Maaf Jumlah bayar " . $detail['jumlahbayar'] . " tidak valid!");
                return redirect('wp/' . $this->slug . '/mass_insert');
            }
            if (!empty($detail['nopd']) && !empty($detail['masapajak']) && !empty($detail['tahunpajak']) && !empty($detail['idfasilitas'])) {
                $nopd['detail'][] = $detail['nopd'];
                $collection[$detail['nopd'] . "-" . $detail['masapajak'] . "-" . $detail['tahunpajak']]['nopd'] = $detail['nopd'];
                $collection[$detail['nopd'] . "-" . $detail['masapajak'] . "-" . $detail['tahunpajak']]['masapajak'] = $detail['masapajak'];
                $collection[$detail['nopd'] . "-" . $detail['masapajak'] . "-" . $detail['tahunpajak']]['tahunpajak'] = $detail['tahunpajak'];
                $collection[$detail['nopd'] . "-" . $detail['masapajak'] . "-" . $detail['tahunpajak']]['dataDetail'][] = $detail;
            }
        }
        foreach ($dataPendukung as $pendukung) {
            if (empty($pendukung['nopd'])) {
                continue;
            }

            $findNopdPendukung = RefSP2D::select('nop')->where('nop', $pendukung['nopd'])->count();
            if ($findNopdPendukung < 1) {
                session()->flash('error', "Maaf NOPD " . $pendukung['nopd'] . " yang anda masukan di Sheet Pendukung tidak valid!");
                return redirect('wp/' . $this->slug . '/mass_insert');
            }
            if (!empty($pendukung['nopd']) && !empty($pendukung['masapajak']) && !empty($pendukung['tahunpajak']) && !empty($pendukung['idpendukung'])) {
                if (!in_array($pendukung['namafile'], $listFiles)) {
                    continue;
                }
                $findIdPendukung = RefPDKGSPTPD::select(['idpendukung'])->where('idpendukung', $pendukung['idpendukung'])->where('jenispajak', $request->koderef)->first();
                if (empty($findIdPendukung)) {
                    session()->flash('error', "Maaf ID Pendukung " . $pendukung['idpendukung'] . " yang anda masukan di Sheet Pendukung tidak valid/tidak ditemukan!");
                    return redirect('wp/' . $this->slug . '/mass_insert');
                }
                $nopd['pendukung'][] = $pendukung['nopd'];
                $collection[$pendukung['nopd'] . "-" . $pendukung['masapajak'] . "-" . $pendukung['tahunpajak']]['nopd'] = $pendukung['nopd'];
                $collection[$pendukung['nopd'] . "-" . $pendukung['masapajak'] . "-" . $pendukung['tahunpajak']]['masapajak'] = $pendukung['masapajak'];
                $collection[$pendukung['nopd'] . "-" . $pendukung['masapajak'] . "-" . $pendukung['tahunpajak']]['tahunpajak'] = $pendukung['tahunpajak'];
                $collection[$pendukung['nopd'] . "-" . $pendukung['masapajak'] . "-" . $pendukung['tahunpajak']]['dataPendukung'][] = $pendukung;
            }
        }
        $generatedSequence = sequences('SEQ_M_SPTPD_BULK');

        // Staging process
        foreach ($collection as $keyLaporan => $data) {
            $objek = RefSp2d::select('npwp', 'kdjenispajak', 'kdklasifikasi', 'nama_op', 'alamat_op')
                ->with(['tarifpajak'])
                ->where('nop', $data['nopd'])->first();

            $BillSP2D = BillSP2D::selectRaw("SUM(pokok)+SUM(kenaikan)+SUM(denda)+SUM(bunga) AS jumlah_telah_dibayar, SUM(bunga) AS jumlah_sanksi")
                ->where("kodeobjek", $data['nopd'])
                ->whereRaw("substr(periode,2,4) = '" . $data['tahunpajak'] . "'")
                ->whereRaw("substr(periode,6,2) = LPAD('" . $data['masapajak'] . "',2,0)")
                ->where("status", "SUDAH BAYAR")
                ->where("jenis", "SETORAN MASA")
                ->first();

            $tarif = $objek->tarifpajak->tarifpajak / 100;

            $laporanDB[$keyLaporan]['npwpd'] = $objek['npwp'];
            $laporanDB[$keyLaporan]['jenispajak'] = $objek['kdjenispajak'];
            $laporanDB[$keyLaporan]['idklasifikasi'] = $objek['kdklasifikasi'];
            $laporanDB[$keyLaporan]['sanksiadministrasi'] = $BillSP2D->jumlah_sanksi;
            $laporanDB[$keyLaporan]['pajaksudahbayar'] = $BillSP2D->jumlah_telah_dibayar;
            $laporanDB[$keyLaporan]['nopd'] = $data['nopd'];
            $laporanDB[$keyLaporan]['masapajak'] = $data['masapajak'];
            $laporanDB[$keyLaporan]['tahunpajak'] = $data['tahunpajak'];
            $laporanDB[$keyLaporan]['jumlahcetak'] = 0;

            $jumlahOmset[$keyLaporan] = 0;
            if (isset($data['dataDetail'])) {
                foreach ($data['dataDetail'] as $detail) {
                    $findIdFasilitas = Fasilitas::select(['kdfasilitas'])->where('kdfasilitas', $detail['idfasilitas'])->count();
                    if ($findIdFasilitas < 1) {
                        session()->flash('error', "Maaf ID Fasilitas yang anda masukan di Sheet Pendukung tidak valid!");
                        return redirect('wp/' . $request->segment(2) . '/mass_insert');
                    }
                    $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['idfasilitas'] = $detail['idfasilitas'];
                    $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['fasilitaslain'] = 0;
                    $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['jumlah'] = $detail['jumlahbayar'];
                    $jumlahOmset[$keyLaporan] += $detail['jumlahbayar'];
                }
            }

            $pajakTerutang = $jumlahOmset[$keyLaporan] * $tarif;
            $pajakLebihBayar = (intval($laporanDB[$keyLaporan]['pajaksudahbayar']) - (intval($pajakTerutang) + intval($laporanDB[$keyLaporan]['sanksiadministrasi'])));
            $pajakKurangBayar = (intval($pajakTerutang) + intval($laporanDB[$keyLaporan]['sanksiadministrasi'])) - intval($laporanDB[$keyLaporan]['pajaksudahbayar']);
            $laporanDB[$keyLaporan]['pajaklebihbayar'] = max(0, $pajakLebihBayar);
            $laporanDB[$keyLaporan]['pajakkurangbayar'] = max(0, $pajakKurangBayar);
            $laporanDB[$keyLaporan]['dpp'] = $jumlahOmset[$keyLaporan];
            $laporanDB[$keyLaporan]['tarifpajak'] = $objek->tarifpajak->tarifpajak;
            $laporanDB[$keyLaporan]['status'] = 0;
            $laporanDB[$keyLaporan]['entriby'] = "BULK" . $generatedSequence;
            if (isset($data['dataPendukung'])) {
                foreach ($data['dataPendukung'] as $pendukung) {
                    $explodeExt = explode('.', $pendukung['namafile']);
                    $ext = end($explodeExt);
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['idpendukung'] = $pendukung['idpendukung'];
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['islampiran'] = "0";
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['pdkglain'] = "0";
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['filetype'] = $ext;
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['filelampiran'] = $pendukung['namafile'];
                }
            }
        }

        $folder = Auth::user()->nik_npwp_nokehakiman . "depepe";
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
        // Saving process
        foreach ($laporanDB as $laporan) {
            $dblaporan = $laporan;
            unset($dblaporan['detail'], $dblaporan['pendukung']);
            $msptpd = MSPTPDSP2D::create($dblaporan);
            if (isset($laporan['detail'])) {
                foreach ($laporan['detail'] as $detail) {
                    $detail['idsptpd'] = $msptpd->id;
                    DBayarSPTPDSP2D::create($detail);
                }
            }
            if (isset($laporan['pendukung'])) {
                foreach ($laporan['pendukung'] as $pendukung) {
                    $pendukung['idsptpd'] = $msptpd->id;
                    $zipContent->extract($destination, $pendukung['filelampiran']);
                    $ref = RefPDKGSPTPD::where('idpendukung', $pendukung['idpendukung'])->where('jenispajak', $request->koderef)->first();
                    $oldName = $destination . "/" . $pendukung['filelampiran'];
                    $newFileName = str_replace('/', '_', $ref->deskripsi) . date('dmyhis') . $laporan['nopd'] . $laporan['tahunpajak'] . $laporan['masapajak'] . '.' . $pendukung['filetype'];
                    $newPath = $destination . "/" . $newFileName;
                    $rename = rename($oldName, $newPath);
                    if ($rename) {
                        $pendukung['filelampiran'] = $newFileName;
                    }
                    PdkgSPTPDSP2D::create($pendukung);
                }
            }
        }

        $laporanNameFile = "Laporan-" . $generatedSequence . "." . $fileLaporan->extension();
        $lampiranNameFile = "Laporan-" . $generatedSequence . "." . $fileLampiran->extension();
        $fileLaporan->move($destination, $laporanNameFile);
        $fileLampiran->move($destination, $lampiranNameFile);

        $msptpd = new MSPTPDBulk;
        $msptpd->id = $generatedSequence;
        $msptpd->entriby = Auth::user()->nik_npwp_nokehakiman;
        $msptpd->filelaporan = $laporanNameFile;
        $msptpd->filependukung = $lampiranNameFile;
        $msptpd->status = 1;
        $msptpd->keterangan = "Mass Insert telah berhasil.";
        $msptpd->save();

        session()->flash('success', "Mass Insert telah berhasil");
        return redirect('wp/' . $request->segment(2) . '/mass_insert');

    }

    private $importData;
    public function extractImportData($data)
    {
        $header = Arr::get($data, '0');
        $data = Arr::except($data, ['0', '1']);
        foreach ($data as $parentKey => $val) {
            foreach ($val as $key => $detail) {
                $result[$parentKey][$header[$key]] = $detail;
            }
        }

        // kalo pake return, key nya hilang
        $this->importData = collect($result)->toArray();
    }

    public function validate_masa_pajak($nop, $masapajak, $tahunpajak)
    {
        $validate_masa_pajak = DB::select("SELECT count(*) AS LAPORAN FROM TBL_M_SPTPD_SP2D WHERE nopd='" . $nop . "' AND masapajak=$masapajak AND tahunpajak=$tahunpajak")[0];

        return json_encode($validate_masa_pajak);
        // return json_encode((object)array(
        //     'laporan' => 0
        // ));
    }

    public function jumlah_pajak_telah_dibayar($nop, $masapajak, $tahunpajak)
    {
        $jumlah_pajak_telah_dibayar = DB::select("SELECT sum(pokok_dibayar+kenaikan_dibayar+denda_dibayar+bunga_dibayar) jumlahbayar, sum(bunga_dibayar) jumlahbunga FROM vw_bill_sp2d
                                                   WHERE kodeobjek='" . $nop . "'
                                                   AND substr(periode,2,4)=$tahunpajak AND substr(periode,6,2)=$masapajak
                                                   AND status='SUDAH BAYAR'")[0];
        return json_encode($jumlah_pajak_telah_dibayar);
    }

    public function tambah_bonbill()
    {
        $user = Auth::User();
        $nama_jenis_pajak = request()->segment(2);

        switch ($nama_jenis_pajak) {
            case 'hotel':
                $id_jenis_pajak = '5';
                $id_jenis_pelayanan = '5018';
                break;
            case 'restoran':
                $id_jenis_pajak = '6';
                $id_jenis_pelayanan = '6018';
                break;
            case 'hiburan':
                $id_jenis_pajak = '7';
                $id_jenis_pelayanan = '7018';
                break;
            default:
                $id_jenis_pajak =  "";
                $id_jenis_pelayanan = "";

        }

        $bulan = array(
            '00' => '-- Pilih --',
            '01' => 'JANUARI',
            '02' => 'FEBRUARI',
            '03' => 'MARET',
            '04' => 'APRIL',
            '05' => 'MEI',
            '06' => 'JUNI',
            '07' => 'JULI',
            '08' => 'AGUSTUS',
            '09' => 'SEPTEMBER',
            '10' => 'OKTOBER',
            '11' => 'NOVEMBER',
            '12' => 'DESEMBER',
        );

        $ref_bulan = $bulan;


        $return = array();
        $tahun_awal = date('Y');
        $tahun_akhir = date('Y') + 5;

        for ($tahun = $tahun_awal; $tahun <= $tahun_akhir; $tahun++) {
            $return[$tahun] = "$tahun";
        }

        $ref_tahun = $return;
        $ref_jns_permohonan = RefParam::whereRaw("GROUP_ID=3 and JENIS_ID=14 AND STATUS_AKTIF='Y' AND ID_PARAM = '14003001'")->pluck('nm_lookup', 'id_param');
        $ref_jns_identitas = RefParam::whereRaw("GROUP_ID=8 and JENIS_ID=90AND LOOKUP_ID < 3 AND STATUS_AKTIF='Y' ")->pluck('nm_lookup', 'id_param');
        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->where('id_jenis_pajak', $id_jenis_pajak)->get();
        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();

        $selectedID = 71;
        $kd_kec = '031';
        $kd_kel = '001';

        $jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $id_jenis_pajak)->where('id_jns_pelayanan', $id_jenis_pelayanan);
        $jenis_pelayanan = $jenis_pelayanan->where('status_aktif', 'Y');

        $jenis_pelayanan = $jenis_pelayanan->orderBy('urut', 'asc')->get();

        return view('wp.global.add_bonbill_sp2d', compact('kd_kec','kd_kel','selectedID','user','jenisPajak','jeniskantor', 'jenis_pelayanan', 'ref_bulan', 'ref_tahun', 'ref_jns_permohonan', 'ref_jns_identitas'));

    }

    public function check_npwp($npwp) {
        $response = ['valid' => true, 'message' => ""];
        $message = '';

        $CheckNpwp = DB::table("TBL_M_USER")->where('NIK_NPWP_NOKEHAKIMAN',$this->removeMask($npwp))->first();

        return response()->json($CheckNpwp);
    }

    public function check_nopd($nopd) {
        $response = ['valid' => true, 'message' => ""];
        $message = '';

        // $CheckNopd = DB::table("VW_OBJEK_PAJAK_SP2D")->where('NOP',$nopd)->first();
        $CheckNopd = DatObjek::select( 'DAT_OBJEK.*', 'DAT_SUBJEK.npwpd_new', 'DAT_SUBJEK.nama', 'DAT_SUBJEK.alamat',  'REF_PARAM.nm_lookup', 'REF_JENIS_PAJAK.jns_pajak')
                           ->join('DAT_SUBJEK', 'DAT_SUBJEK.id_npwpd', '=', 'DAT_OBJEK.id_npwpd')
                           ->join('REF_PARAM', 'REF_PARAM.id_param', '=', 'DAT_OBJEK.id_status')
                           ->join('REF_JENIS_PAJAK', 'REF_JENIS_PAJAK.jns_pajak', '=', 'DAT_OBJEK.id_jns_pajak')
                           ->where('DAT_OBJEK.nopd_new', $this->removeMask($nopd))->first();

        return response()->json($CheckNopd);
    }

    public function store_bonbill(Request $request)
    {
        // dd($request->all());


        $this->validate($request, [
            'permintaan_no' => 'required|numeric|min:1|max:1000000',
        ]);


        $user = Auth::User();
        $nama_jenis_pajak = request()->segment(2);


        $subpel = explode('|',$request->pelayanansubid);
        $plynan = explode('|',$request->pelayananid);
        $datapajak = explode('|',$request->pelayanansubid);

        $id_jenis_pelayanan = intval($datapajak[0]);
        $urut_detail_pelayanan = intval($datapajak[1]);
        $jenis_pajak_id = intval($datapajak[2]);
        $urut_jns_pelayanan = intval($datapajak[3]);
        $id_jns_pelayanan_det = intval($datapajak[4]);


        // GENERATE NO PELAYANAN
        $unit_id = str_pad(\Auth::user()->kantorid, 4, 0, STR_PAD_LEFT); // 4
        $jenispajak = str_pad($jenis_pajak_id, 2, 0, STR_PAD_LEFT); //2
        $jenispelayanan = str_pad($urut_detail_pelayanan, 2, 0, STR_PAD_LEFT); //2
        $tahunbulan = date('ym');
        $format = "$unit_id$jenispajak$jenispelayanan$tahunbulan";
        $nopel = DatPenomoran::generateNomor('NOPEL', $format, 4);


        $folder = $user->nik.'depepe';
        $nik_npwp_kehakiman = $user->nik_npwp_nokehakiman;
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $destination = $pajakonlinefiles.'/Data-Bonbill-sp2d/'.$folder;
        $nopd =  $this->removeMask($request->nopd);

        $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan_det',$id_jns_pelayanan_det)->first();


        $DatObjek = DatObjek::select( 'DAT_OBJEK.*', 'DAT_SUBJEK.nama', 'DAT_SUBJEK.alamat', 'REF_PARAM.nm_lookup')
                                ->join('DAT_SUBJEK', 'DAT_SUBJEK.id_npwpd', '=', 'DAT_OBJEK.id_npwpd')
                                ->join('REF_PARAM', 'REF_PARAM.id_param', '=', 'DAT_OBJEK.id_status')
                                ->where('DAT_OBJEK.nopd_new', $nopd)->first();

        $DatSubjek = DatSubjek::where('id_npwpd', $DatObjek->id_npwpd)->first();

        // data pelayanan
        $pelayanan = array(

            'id_npwpd' => $DatObjek->id_npwpd,
            'id_unit' => $DatObjek->id_unit,
            'id_jenis_pajak' =>  $jenis_pajak_id,
            'id_jenis_pelayanan' =>  $id_jenis_pelayanan ,
            'id_jenis_pelayanan_det' => $id_jns_pelayanan_det,
            'no_pelayanan' => $nopel,
            'nip_petugas' => $user->nik_npwp_nokehakiman,
            'tgl_pelayanan' => date('Y-m-d'),
            'tgl_surat_permohonan' => date('Y-m-d'),
            'no_srt_permohonan' => '',
            'keterangan' => '',
            'catatan_pelayanan' => '',
            'nama_pemohon' => $DatSubjek->nama,
            'alamat_pemohon' => $DatSubjek->alamat,
            'asal_permohonan' => 2, // kd 2 Pajak Online untuk data table di coretax
            'email_pemohon' => $DatSubjek->email,
            'nohp_pemohon' => $DatSubjek->no_hp,
            'id_kolektif' => '14003001',
        );
        // data pelayanan detail
        $pelayanan_detail = array(
            'id_npwpd' => $DatObjek->id_npwpd,
            'id_unit' => $DatObjek->id_unit,
            'id_jenis_pajak' =>  $jenis_pajak_id,
            'id_jenis_pelayanan' =>  $id_jenis_pelayanan ,
            'id_jenis_pelayanan_det' => $id_jns_pelayanan_det,
            'no_pelayanan' => $nopel,
            'nip_petugas' => $user->nik_npwp_nokehakiman,
            'nopd' => $nopd,
            'nopd_new' => $nopd,
            'nop_pbb' => '',
        );

        try {
            \DB::beginTransaction();
            \DB::connection('coretax')->beginTransaction();
            // $DatPelayananTmp = TmpReg::firstOrCreate($pelayanan);
            $DatPelayanan = DatPelayanan::firstOrCreate($pelayanan);

            // pelayanan detail
            $pelayanan_detail = array_merge($pelayanan_detail, array('id_pelayanan' => $DatPelayanan->ID_PELAYANAN, 'id_nopd' => $DatObjek->id_nopd));
            // $DatPelayananDetail = TmpRegDetail::firstOrCreate($pelayanan_detail);
            $DatPelayananDetail = DatPelayananDetail::firstOrCreate($pelayanan_detail);
            // pelayanan proses
            $ID_JENIS_PELAYANAN_DET = $id_jns_pelayanan_det;
            $ID_PEL = $DatPelayanan->ID_PELAYANAN;
            $ID_JENIS_PAJAK = $jenis_pajak_id;
            $ID_JENIS_PELAYANAN = $id_jenis_pelayanan;

            $pelayanan_proses = "INSERT INTO DAT_PELAYANAN_PROSES  (ID_JENIS_PELAYANAN_DET,NIP_PETUGAS,ID_PELAYANAN,ID_JENIS_PAJAK,ID_JENIS_PELAYANAN,URUTAN,NAMA_SOP,DESKRIPSI_SOP,ID_STATUS,MULAI,SELESAI,DURASI,STATUS_AKTIF)
            SELECT $ID_JENIS_PELAYANAN_DET,(CASE WHEN URUTAN=1 THEN '$user->nik_npwp_nokehakiman' ELSE NULL END) NIP,$ID_PEL,$ID_JENIS_PAJAK,$ID_JENIS_PELAYANAN,URUTAN,NAMA,DESKRIPSI,'90025001',(CASE WHEN URUTAN=1 THEN SYSDATE ELSE NULL END) MULAI,NULL SELESAI,NULL DURASI,(CASE WHEN URUTAN=1 THEN 1 ELSE 0 END) AKTIF
            FROM REF_TEMPLATE_PELAYANAN WHERE ID_JNS_PELAYANAN_DET=$ID_JENIS_PELAYANAN_DET";

            DB::connection('coretax')->statement($pelayanan_proses);
            // \DB::statement($pelayanan_proses);

            $dokpel =  DB::connection('coretax')->select("SELECT * FROM REF_TEMPLATE_DOKUMEN_PEL WHERE ID_JNS_PAJAK =  '$ID_JENIS_PAJAK' AND URUT_PELAYANAN = 18");

            //pelayanan lampiran
            if (!empty($dokpel)) {
                ksort($dokpel);
                foreach ($dokpel as $key => $val) {

                    $templatePel = RefTemplateDokumenPelayanan::find($val->id_template_dok_pel);
                    if ($templatePel) {
                        $detail = $templatePel->nm_sub_detail ? " ($templatePel->nm_sub_detail)" : "";
                        $filename = str_replace(" ", "_", "Unggah " . preg_replace("/[^A-Za-z0-9 -]/", "", $templatePel->lampiran_dokumen . $detail)) . ".jpg";
                        $path_file = "/" . $DatObjek->nopd_new . "/PELAYANAN/$DatPelayanan->no_pelayanan/$filename";

                        $pelayanan_lampiran = array(
                            'id_pelayanan' => $DatPelayanan->ID_PELAYANAN,
                            'id_pelayanan_detail' => $DatPelayananDetail->id_pelayanan_detail,
                            'id_template_dok_pel' => $val->id_template_dok_pel,
                            'id_jenis_dokumen' => $templatePel->id_jenis_dokumen,
                            'no_pelayanan' => $nopel,
                            'file_name' => $filename,
                            'path_file' => $path_file,
                            'nip_petugas' => $user->nik_npwp_nokehakiman,
                        );
                        DatPelayananLampiran::firstOrCreate($pelayanan_lampiran); //store
                    }
                }
            }



            //pelayanan lampiran file

            if (!empty($dokpel)) {
                ksort($dokpel);

                foreach ($dokpel as $key => $val ) {

                    if($request->hasFile('imagedokumenpendukung'.$val->id_template_dok_pel)) {

                        $templatePel = RefTemplateDokumenPelayanan::find($val->id_template_dok_pel);
                        $dokumen = $request->file('imagedokumenpendukung'.$val->id_template_dok_pel);
                        $ext = $dokumen->getClientOriginalExtension();

                        $detail = $templatePel->nm_sub_detail ? " ($templatePel->nm_sub_detail)" : "";
                        // SAVE FILE TO HCP STORAGE
                        $ext = $ext == 'bin' ? 'pdf' : $ext;
                        // $contentType = $ext == 'bin' ? "application/pdf" :  $dokumen->getMimeType();
                        $pathLocal = $dokumen->getRealPath();
                        $filename = str_replace(" ", "_", "Unggah " . preg_replace("/[^A-Za-z0-9 -]/", "", $templatePel->lampiran_dokumen . $detail)) . ".$ext";
                        $pathHcp = "/" . $DatObjek->nopd_new . "/PELAYANAN/" . $DatPelayanan->no_pelayanan;
                        $pathHcp_filename = $pathHcp . '/' . $filename;

                        $hcp = new HCPHelper([
                            'base_url' => config('bprd.hcp.coretax.api_url'),
                            'username' => config('bprd.hcp.coretax.api_username'),
                            'password' => config('bprd.hcp.coretax.api_password'),
                            'path' => config('bprd.hcp.coretax.api_path'),
                            'auth' => config('bprd.hcp.coretax.api_auth')
                        ]);

                        $upload = false;

                        if ($dokumen->isValid()) {
                            $hcp->putFile($dokumen, $pathHcp, $filename);
                            $upload = true;
                        }

                        if(isset($upload)) {
                            $lampiran = array(
                                    'path_file' => $pathHcp_filename,
                                    'file_name' => $filename,
                                    'flag_upload' => 'Y',
                                );
                            DatPelayananLampiran::where('id_template_dok_pel', $val->id_template_dok_pel)
                                ->where('id_pelayanan', $DatPelayanan->ID_PELAYANAN)
                                ->update($lampiran);
                        }

                    }
                }
            }

            $permintaan_no =  (int) $this->removeMask($request->permintaan_no);
            $id_pelayanan =  $DatPelayanan->ID_PELAYANAN;
            $nip_petugas =  $user->nik_npwp_nokehakiman;
            $masa_pajak =  date('m');
            $tahun_pajak =  date('Y');
            $no_seri = $this->genKdSeri('create', $nopd, $permintaan_no);

            DB::connection('coretax')->insert('INSERT INTO DAT_BONBIL
            (no_seri, id_pelayanan, nopd, permintaan_no, nip_petugas, masa_pajak, tahun_pajak, userid_pajol) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$no_seri, $id_pelayanan,  $nopd, $permintaan_no, $nip_petugas, $masa_pajak, $tahun_pajak, $user->userid]);

            $ref_bonbil  = DB::connection('coretax')->select("SELECT * FROM REF_PERMOHONAN_BONBIL WHERE nopd =  '$nopd'");

            if(empty($ref_bonbil)){
                DB::connection('coretax')->insert('INSERT INTO REF_PERMOHONAN_BONBIL
                (nopd, kd_seri_bonbil) VALUES (?, ?)',
                [$nopd, substr($no_seri, 0, 4) ]);
            }

            DatPelayananProses::nextProsesBonbillsp2d($DatPelayanan);
            // dd('Tes');

            \DB::commit();
            \DB::connection('coretax')->commit();

        } catch (Throwable $e) {
            \DB::rollback();
            \DB::connection('coretax')->rollback();
            return redirect('wp/'.$nama_jenis_pajak.'/tambah-bonbill/');
        }

        session()->flash('success', "Pelayanan telah berhasil ditambahkan!");
        return redirect('wp/'.$nama_jenis_pajak);

    }

    public function removeMask($str)
    {
        $result = null;
        if ($str) {
            $result = str_replace(str_split('-_.,'), '', $str);
        }

        return $result;
    }

    protected function genKdSeri($scenario, $nopd, $permintaan_no, $id_pelayanan = null){

        $ref_bonbil  = DB::connection('coretax')->select("SELECT * FROM REF_PERMOHONAN_BONBIL WHERE nopd =  '$nopd'");

        // Get 4 digit pertama
        if(empty($ref_bonbil) &&  $scenario == 'create'){

            $ref_bonbil  = DB::connection('coretax')->select("SELECT *
                                                            FROM CORETAX_NG.REF_PERMOHONAN_BONBIL
                                                            WHERE to_char(tgl_rekam,'yyyy-mm-dd hh24:mi:ss.FF') = (SELECT   max( to_char(tgl_rekam,'yyyy-mm-dd hh24:mi:ss.FF')) FROM CORETAX_NG.REF_PERMOHONAN_BONBIL)
                                                        ");


            $kd_seri = trim($ref_bonbil[0]->kd_seri_bonbil);

            $digit1 = $kd_seri[0];
            $digit2 = $kd_seri[1];
            $digit3 = $kd_seri[2];
            $digit4 = $kd_seri[3];

            $arr_alfhabet = range('A', 'Z');
            $arr_angka = range('0', '9');
            $arr_alfa_numeric = array_merge($arr_alfhabet, $arr_angka);

            $key_digit_1 = array_search($digit1, $arr_alfa_numeric);
            $key_digit_2 = array_search($digit2, $arr_alfa_numeric);
            $key_digit_3 = array_search($digit3, $arr_alfa_numeric);
            $key_digit_4 = array_search($digit4, $arr_alfa_numeric);

            if($digit4 == '9'){
                $digit4 = 'A';
                if($digit3 == '9'){
                    $digit3 = 'A';
                    if($digit2 == '9'){
                        $digit2 = 'A';
                        if($digit1 == '9'){
                            $digit1 = '' ; // digit1 melebihi alfanumeric [a - 9]
                        } else {
                            $digit1 =  $arr_alfa_numeric[$key_digit_1 + 1];
                        }
                    } else {
                        $digit2 =  $arr_alfa_numeric[$key_digit_2 + 1];
                    }
                } else {
                    $digit3 =  $arr_alfa_numeric[$key_digit_3 + 1];
                }
            } else {
                $digit4 =  $arr_alfa_numeric[$key_digit_4 + 1];
            }

            $kd_seri_bonbil = $digit1.$digit2.$digit3.$digit4;
        } else {
            $kd_seri_bonbil = $ref_bonbil[0]->kd_seri_bonbil;
        }

        $masa_pajak = date('m');
        $tahun_pajak = date('Y');

        if($scenario == 'create'){
            $dat_bonbil  = DB::connection('coretax')->select("SELECT D_BONBIL.* FROM (
                SELECT * FROM DAT_BONBIL D_BONBIL
                            WHERE nopd =  '$nopd'
                            AND masa_pajak = '$masa_pajak'
                            AND tahun_pajak = '$tahun_pajak'
                            order by tgl_rekam DESC ) D_BONBIL
                WHERE ROWNUM <= 1
                ");
        }else{
            $dat_bonbil  = DB::connection('coretax')->select("SELECT * FROM DAT_BONBIL WHERE id_pelayanan =  '$id_pelayanan'");
        }

        if(!empty($dat_bonbil)){
            $no_seri = $dat_bonbil[0]->no_seri;
            $tahun_pajak = substr($tahun_pajak, -2);
            $permintaan_no =  substr('00000'.$permintaan_no, -5);
            $alfa_numeric = substr($dat_bonbil[0]->no_seri, 8, 2);

            if($scenario == 'create'){
                $permintaan_no = (int)substr($no_seri, -5) + $permintaan_no ;
            } else {
                $permintaan_no = (int)substr($no_seri, -5) - $dat_bonbil[0]->permintaan_no + $permintaan_no ;
            }

            if($permintaan_no >= 99999){

                $hasil_bagi = (int) floor($permintaan_no / 99999);
                $sisa_bagi = $permintaan_no % 99999;

                $alfa_numeric1 = $alfa_numeric[0];
                $alfa_numeric2 = $alfa_numeric[1];

                $arr_alfhabet = range('A', 'Z');
                $arr_angka = range('0', '9');
                $arr_alfa_numeric = array_merge($arr_alfhabet, $arr_angka);

                $key_digit_1 = array_search($alfa_numeric1, $arr_alfa_numeric);
                $key_digit_2 = array_search($alfa_numeric2, $arr_alfa_numeric);

                $digit1 = $key_digit_1;
                $digit2 = $key_digit_2 +  $hasil_bagi;
                $alfa_numeric2 =  $arr_alfa_numeric[$digit2];


                if($alfa_numeric2 == '9'){
                    $alfa_numeric1 =  $arr_alfa_numeric[$digit1 + 1];
                }

                $remove_prefik = substr('00000'.$sisa_bagi, -5);
                $alfa_numeric = $alfa_numeric1.$alfa_numeric2;

                $permintaan_no =  $remove_prefik;


            }else{
                $remove_prefik = substr('00000'.$permintaan_no, -5);
                $permintaan_no =  $remove_prefik;
            }

            $permintaan_no =  $remove_prefik;

        } else {

            $tahun_pajak = substr($tahun_pajak, -2);
            $alfa_numeric = 'AA';

            $permintaan_no = $permintaan_no;
            if($permintaan_no > 99999){

                $arr_alfhabet = range('A', 'Z');
                $arr_angka = range('0', '9');
                $arr_alfa_numeric = array_merge($arr_alfhabet, $arr_angka);

                $hasil_bagi = (int) floor($permintaan_no / 99999);
                $sisa_bagi = $permintaan_no % 99999;

                $alfa_numeric1 = $alfa_numeric[0];
                $alfa_numeric2 = $alfa_numeric[1];
                $alfa_numeric2 = $arr_alfa_numeric[$hasil_bagi];

                $alfa_numeric = $alfa_numeric1.$alfa_numeric2;

                $permintaan_no = substr('00000'.$sisa_bagi, -5) ;

            } else {
                $permintaan_no = substr('00000'.$permintaan_no, -5) ;
            }

        }

        if($scenario == 'create'){
            $kd_seri = $kd_seri_bonbil.$masa_pajak.$tahun_pajak.$alfa_numeric.$permintaan_no;
        }else{
            $kd_seri = $ref_bonbil[0]->kd_seri_bonbil.$masa_pajak.$tahun_pajak.$alfa_numeric.$permintaan_no;
        }

        return $kd_seri;

    }

    public function detailBonbill(Request $request)
    {

        $user = Auth::User();
        $dat_bonbill = DB::connection('coretax')->select("SELECT A.NOPD, A.PERMINTAAN_NO, A.MASA_PAJAK, A.TAHUN_PAJAK, A.NO_SERI, A.TGL_REKAM AS             TGL_REKAM_BONBILL,
                                                                B.NOPD_NEW, B.NAMA_OP, B.ALAMAT_OP,
                                                                C.NO_PELAYANAN, C.TGL_REKAM,
                                                                D.NM_LOOKUP,
                                                                E.NPWPD_NEW,  E.NAMA, E.ALAMAT,
                                                                F.NAMA_PAJAK
                                                        FROM CORETAX_NG.DAT_BONBIL A
                                                            INNER JOIN CORETAX_NG.DAT_OBJEK B
                                                            ON B.NOPD_NEW = A.NOPD
                                                            INNER JOIN CORETAX_NG.DAT_PELAYANAN C
                                                            ON C.ID_PELAYANAN = A.ID_PELAYANAN
                                                            INNER JOIN CORETAX_NG.REF_PARAM D
                                                            ON D.ID_PARAM = C.ID_STATUS
                                                            INNER JOIN CORETAX_NG.DAT_SUBJEK E
                                                            ON E.ID_NPWPD = C.ID_NPWPD
                                                            INNER JOIN CORETAX_NG.REF_JENIS_PAJAK F
                                                            ON F.ID_JENIS_PAJAK = C.ID_JENIS_PAJAK
                                                        WHERE A.USERID_PAJOL =  '$user->userid'
                                                            AND C.NO_PELAYANAN =  '$request->nopel'
                                                        ORDER BY C.TGL_REKAM DESC ")[0];


         $cek_data_Bonbil = DB::connection('coretax')->select("SELECT * FROM CORETAX_NG.DAT_BONBIL
                                                            WHERE NOPD =  '$dat_bonbill->nopd'
                                                            AND MASA_PAJAK = '$dat_bonbill->masa_pajak'
                                                            AND TAHUN_PAJAK = '$dat_bonbill->tahun_pajak'
                                                            ORDER BY TGL_REKAM DESC");


        $strtotime_tgl_rekam = strtotime($dat_bonbill->tgl_rekam_bonbill);
        $tgl_rekam_bonbill = date("Y-m-d H:i:s", $strtotime_tgl_rekam);

        if(count($cek_data_Bonbil) > 1){

            $datBonbilSebelum =  DB::connection('coretax')->select("SELECT D_BONBIL.* FROM (
                                                                        SELECT * FROM CORETAX_NG.DAT_BONBIL
                                                                        WHERE NOPD =  '$dat_bonbill->nopd'
                                                                        AND MASA_PAJAK = '$dat_bonbill->masa_pajak'
                                                                        AND TAHUN_PAJAK = '$dat_bonbill->tahun_pajak'
                                                                        AND TGL_REKAM  <=  TO_TIMESTAMP('$tgl_rekam_bonbill','YYYY-MM-DD HH24:MI:SS')
                                                                        ORDER BY TGL_REKAM DESC) D_BONBIL
                                                                    WHERE ROWNUM <= 2 ");

            if(count($datBonbilSebelum) > 0 ){
                $permintaan_no_sebelum = (int)substr($datBonbilSebelum[0]->no_seri, -5) + 1 ;
                $no_seri_sebelum = substr($cek_data_Bonbil[0]->no_seri, 0, -5). substr('00000'.$permintaan_no_sebelum, -5);
            }else{
                $no_seri_sebelum = substr($cek_data_Bonbil[0]->no_seri, 0, -7).'AA00001';
            }

        }else{
            $no_seri_sebelum = substr($cek_data_Bonbil[0]->no_seri, 0, -7).'AA00001';
        }

        $arr_no_seri_sebelum = array('no_seri_sebelum' => $no_seri_sebelum);
        $arr_dat_bonbill = (array) $dat_bonbill;
        $arr_merge = array_merge($arr_no_seri_sebelum,  $arr_dat_bonbill);

        return json_encode($arr_merge);
    }

    public function cetak_permohonan_bonbill(Request $request)
    {

        $id_pelayanan =  request()->segment(3);
        $datpel = DatPelayananProses::where('id_pelayanan', $id_pelayanan)->where('urutan', 2)->select('id_pelayanan_proses')->latest('id_pelayanan_proses')->first();
        $datdok = DokumenPendukungCoreTax::whereRaw("id_pelayanan_proses=$datpel->id_pelayanan_proses AND ID_JENIS_DOKUMEN= '90035167'")->orderBy('id_dokumen', 'DESC')->first();

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.coretax.api_url'),
            'username' => config('bprd.hcp.coretax.api_username'),
            'password' => config('bprd.hcp.coretax.api_password'),
            'path' => config('bprd.hcp.coretax.api_path'),
            'auth' => config('bprd.hcp.coretax.api_auth')
        ]);

        $hcpShow = $hcp->showFile($datdok->file_name,$datdok->path_dokumen);

        if (is_array($hcpShow)) {
            session()->flash('error', 'Gagal Permohonan Bonbill.');
            return $hcpShow;
        } else {
            return $hcpShow;
        }
    }

    /**
     * Buat Virtual Account
     */
    public function create_va($int){
        // $this->_validasiCreate($int);

        $response = [
            'status' => false,
            'message' => ["Gagal Menyimpan Virtual Account."]
        ];

        try{
            $result = VirtualAccountHelper::createBilling($int);

            if ($result['error'] == false){
                $history = $this->_getListActiveAndHistory();
                $response = [
                    'status' => true,
                    'message' => 'Virtual Account Berhasil disimpan.',
                    'active' => $history['active'],
                    'history' => $history['history'],
                ];
                session()->flash('success', 'Virtual Account Berhasil disimpan.');
            } else {
                $response['message']  = $result["response"];
                Log::error('Gagal Simpan Virtual Account', $result);
            }
        }catch(Throwable $ex){
            Log::error($ex);
        }

        return json_encode($response);
    }

    private function _getListActiveAndHistory(){
        $userId = $this->_getUserId();
        $params = [
            "user_id" => $userId,
        ];
        $response = VirtualAccountHelper::getHistory($params);

        $history = [];
        $active = [
            "dataSet" => [],
            "totalObjek" => 0,
            "maxObjek" => 10,
            "totalTagihan" => 0,
            "noVa" => '',
            "caraBayar" => [],
        ];

        if ($response['error'] == false){
            $history = collect($response['content']->history)->map(function($item){
                return [
                    'id' => $item->id_dat_va,
                    'noVa' => $item->no_va,
                    'namaBank' => $item->nama_bank,
                    'totalObjek' => $item->total_data,
                    'totalTagihan' => $this->_formatCurrency($item->total_tagihan),
                    'tanggalBayar' => isset($item->tanggal_transaksi) ? VirtualAccountHelper::formatTanggalIndo($item->tanggal_transaksi) : '',
                    'channel' => isset($item->terminal_name) ? $item->terminal_name : '',
                    'status' => $item->status,
                    'masaBerlaku' => $item->expired_date,
                    'dataSet' => property_exists($item, 'details_va') ? $this->_parseDetailTagihanVa($item->details_va): [],
                ];
            });

            $tagihanPertama = $history->first();
            if ($tagihanPertama['status'] == self::STATUS_TAGIHAN_BELUM_DIBAYAR){
                $active = array_merge($active, $tagihanPertama);
                $active['caraBayar'] = $this->_getListCaraBayar($active['namaBank']);
            }
        }

        return [
            'history' => $history,
            'active' => $active
        ];
    }

    private function _getListCaraBayar($namaBank = null){
        $list = RefCaraBayar::where(['isparent' => 0, 'isaktif' => 1, 'type' => RefCaraBayar::TYPE_VIRTUAL_ACCOUNT ])
            ->with('petunjukBayar')
            ->get();

        $list = $list->map(function($item) {
            $child = $item->petunjukBayar->groupBy('parentid');
            $content = [];
            if ($child->get(""))
                $content = $child->get("")->map(function($item) use ($child) {
                    return [
                        'id' => $item->petunjukbayarid,
                        'name' => $item->deskripsi,
                        'content' => $child->get($item->petunjukbayarid)
                    ];
                });

            return [
                'id' => $item->carabayarid,
                'name' => $item->deskripsi,
                'unique_key' => $item->unique_key,
                'child' => $content,
            ];
        })->groupBy('unique_key');

        if (isset($list[$namaBank])){
            return $list[$namaBank];
        }
        return $list;
    }

    private function _parseDetailTagihanVa($details){
        $allJenisPajak = JenisPajak::all()->mapWithKeys(function($item) {
            return [$item['pajakrefid'] => $item['jenispajakid']];
        });

        return collect($details)->map(function($detail) use ($allJenisPajak) {
            $result =[
                "jenispajakid" => isset($allJenisPajak, $allJenisPajak[$detail->kd_jenis_pajak]) ? $allJenisPajak[$detail->kd_jenis_pajak] : '' ,
                "kodebayar" => empty($detail->kode_bayar) ? '-' : $detail->kode_bayar,
                "nopd" => $detail->nop,
                "jenispajak" => $detail->jenis_pajak,
                "noskpd" => empty($detail->no_skpd) ? '-' : $detail->no_skpd,
                "nilai" => $detail->jumlah_tagihan,
                "jumlah" => $this->_formatCurrency($detail->jumlah_tagihan),
                "status" => $detail->status,
                'berdasarkan' => $detail->jenis_pembayaran == strtoupper(self::JENIS_PEMBAYARAN_KODE_BAYAR) ? self::BERDASARKAN_KODEBAYAR : self::BERDASARKAN_SKPD ,
                "jatuh_tempo" => $detail->tanggal_jatuh_tempo,
            ];

            $result['id'] = $this->generateId($result);

            return $result;
        });
    }

    private function _getUserId(){
        return Auth::user()->userid;
    }

    /**
     * generate key identifier
     */
    private function generateId($params){
        return  $params['jenispajakid'].'-'.$params['nopd'].'-'.$params['kodebayar'].'-'.$params['noskpd'];
    }

    /**
     * Format indonesia currency
     */
    private function _formatCurrency($amount){
        return 'Rp. '.fnumber($amount);
    }

    public function index_sp2d()
    {
        $user = Auth::User();
        // $title = 'Pelayanan '.$this->jenispajak;
        $title = $this->pajak_sp2d;
        $slug = $this->slug;
        $global = $this->kodejenispajakref;

        $jenisPajak = RefJenisPajakCT::with(['jenis_pelayanan'])->where('id_jenis_pajak', $global)->get();

        $jenisPajak = $jenisPajak->filter(function ($value, $key) {
            return $value->jenis_pelayanan->count() > 0;
        });

        $jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $global);
        if(request()->has('addMode')) { // check if the query string has addMode which is from tambah_pelayanan only
            $jenis_pelayanan = $jenis_pelayanan->where('status_aktif', 'Y');
        }

        //$jenis_pelayanan = $jenis_pelayanan->orderBy('urut', 'asc')->first();
        $jenis_pelayanan = $jenis_pelayanan->where('urut', 1)->orderBy('urut', 'asc')->get();
        $allOption = new \stdClass;
        $allOption->id_jns_pelayanan = 'ALL';
        $allOption->nama = 'Semua Jenis Pelayanan';
        // $jenis_pelayanan = collect([$jenis_pelayanan])->prepend($allOption);
        $jenis_pelayanan->prepend($allOption);

        foreach ($jenis_pelayanan as $key => $value) {
            if ($key == 0) {
                $jenis_pelayanan[$key]->nama = 'Semua Jenis Pelayanan';
            } else {
                $nama = explode(':', $value->nama);
                $jenis_pelayanan[$key]->nama = count($nama) > 1 ? trim($nama[1]) : $value->nama;
            }
        }

        return view('wp.global/index_sp2d', compact('user', 'title', 'jenisPajak', 'jenis_pelayanan', 'slug'));
    }

    public function tambah_pelayanan_sp2d()
    {
        $user = Auth::User();


        // $title = 'Pelayanan '.$this->jenispajak;
        $title = $this->pajak_sp2d;
        $slug = $this->slug;
        $global = $this->kodejenispajakref;

        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->where('id_jenis_pajak', $global)->get();
        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();

        $ref_kategori = RefParam::select('id_param', 'lookup_id','nm_lookup', 'nom')->whereRaw("GROUP_ID=8 and JENIS_ID=90")->get();
        $ref_status_cabang = RefParam::select('id_param', 'lookup_id','nm_lookup', 'nom')->whereRaw("GROUP_ID=9 and JENIS_ID=90")->get();
        $ref_bentuk_badan = RefParam::select('id_param', 'lookup_id','nm_lookup', 'nom')->whereRaw("GROUP_ID=10 and JENIS_ID=90")->get();
        $ref_permodalan_pemilikan = RefParam::select('id_param', 'lookup_id','nm_lookup', 'nom')->whereRaw("GROUP_ID=11 and JENIS_ID=90")->get();

        $ref_propinsi = RefPropinsi::select('kd_propinsi', 'nm_propinsi')->orderBy('nm_propinsi', 'asc')->get();
        $ref_dati2 = RefDati2::select('kd_propinsi','kd_dati2', 'nm_dati2')->orderBy('nm_dati2', 'asc')->get();
        $ref_kecamatan = RefKecamatan::select('kd_kecamatan', 'nm_kecamatan')->orderBy('nm_kecamatan', 'asc')->get();
        $ref_kelurahan = RefKelurahan::select('kd_kelurahan', 'nm_kelurahan')->orderBy('nm_kelurahan', 'asc')->get();

        $selectedID = 71;
        $kd_kec = '031';
        $kd_kel = '001';

        //$jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $global)->where('urut', 1)->orderBy('urut', 'asc')->get();

        $jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $global)
            ->where('urut', 1)
            ->orderBy('urut', 'asc')
            ->get();

        return view('wp.global.add_pelayanan_sp2d', compact('kd_kec','kd_kel','selectedID','user','jenisPajak','jeniskantor', 'jenis_pelayanan', 'slug', 'ref_kategori', 'ref_status_cabang', 'ref_bentuk_badan', 'ref_permodalan_pemilikan', 'ref_propinsi', 'ref_dati2', 'ref_kecamatan', 'ref_kelurahan'));

    }

    // Get Jenis Sub Pelayanan SP2D
    public function get_jenis_sub_pelayanan_sp2d($jenis_pelayanan_id) {

        try {

        	$data = explode('|',$jenis_pelayanan_id);

            $id_jns_pajak = intval($data[0]);
            $urut = intval($data[1]);
            $id_jns_pelayanan = intval($data[2]);
            $jenis_sub_pelayanan = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $id_jns_pelayanan)
            ->where('status_aktif', 'Y')
            ->orderBy('nm_pelayanan_detail', 'asc')
            ->get();

            echo json_encode($jenis_sub_pelayanan);
        } catch(Execption $e) {
            echo json_encode($e);
        }
    }

    public function get_dtpelayanan_sp2d(Request $request)
    {
        $columns = array(
            0 => 'no',
            1 => 'no_pelayanan',
            2 => 'nopd_pelayanan',
            3 => 'nama_pemohon',
            4 => 'tgl_rekam',
            5 => 'unit_kewenangan',
            6 => 'status_pelayanan',
            7 => 'keterangan'
        );

        $user = Auth::user();
        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $pelayanan_id = $request->input('pelayanan_id');
        $pelayanan_detail_id = $request->input('pelayanan_detail_id');
        $jenis_pajak_id = $request->input('jenis_pajak_id');
        $slug = $this->slug;

        if($jenis_pajak_id == 10) {
            $jenis_pajak_id = $request->input('jenis_pajak_id');
        } else{
            $jenis_pajak_id = substr($request->input('jenis_pajak_id'), 1, 2);
        }

        if ($order == 'no') {
            $order = 'tgl_rekam';
            $dir = 'desc';
        }

        if (empty($request->input('search.value'))) {
            $permohonan = DatPelayanan::with([
                    "nopd_pelayanan" => function($q) use($order, $dir) {
                        if($order == 'id_pelayanan')  $q->orderBy('id_pelayanan', $dir);
                    },
                    "status_pelayanan" => function($q) use($order, $dir) {
                        if($order == 'status_pelayanan')  $q->orderBy('nm_lookup', $dir);
                    },
                    "unit_kewenangan" => function($q) use($order, $dir) {
                        if($order == 'id_unit')  $q->orderBy('nm_unit', $dir);
                    }
                ])
                ->when($jenis_pajak_id != 'ALL', function($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id == 'ALL'), function($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', 'like', '%' .$pelayanan_id .'%');
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function($q) use ($pelayanan_id, $pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_id)->where('id_jenis_pelayanan_det', $pelayanan_detail_id);
                })
                ->where('user_created', $user->userid)
                ->whereIn('asal_permohonan', ['2'])
                ->offset($start)
                ->limit($limit);

            if($order != 'status_pelayanan' && $order != 'unit_kewenangan') $permohonan = $permohonan->orderBy($order, $dir)->get();
            else $permohonan = $permohonan->get();

            $totalPermohonan = DatPelayanan::where('user_created', $user->userid)
                ->when($jenis_pajak_id != 'ALL', function($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id == 'ALL'), function($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', 'like', '%' .$pelayanan_id .'%');
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function($q) use ($pelayanan_id, $pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_id)->where('id_jenis_pelayanan_det', $pelayanan_detail_id, -2);
                })
                ->whereIn('asal_permohonan', ['2'])
                ->count();

            $totalFiltered = $totalPermohonan;
        } else {
            $search = strtolower($request->input('search.value'));
            $permohonan = DatPelayanan::with([
                    "nopd_pelayanan" => function($q) use($order, $dir) {
                        if($order == 'id_pelayanan')  $q->orderBy('id_pelayanan', $dir);
                    },
                    "status_pelayanan" => function($q) use($order, $dir) {
                        if($order == 'status_pelayanan')  $q->orderBy('nm_lookup', $dir);
                    },
                    "unit_kewenangan" => function($q) use($order, $dir) {
                        if($order == 'id_unit')  $q->orderBy('nm_unit', $dir);
                    }
                 ])
                ->where(function($query) use ($search, $jenis_pajak_id, $pelayanan_id) {
                    $query->whereRaw('lower(no_pelayanan) LIKE (?)', "%{$search}%");
                    $query->orWhereRaw('lower(nama_pemohon) LIKE (?)', "%{$search}%");
                })
                ->when($jenis_pajak_id != 'ALL', function($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id == 'ALL'), function($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', 'like', '%' .$pelayanan_id .'%');
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function($q) use ($pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_detail_id);
                })
                ->orWhereHas('status_pelayanan', function($q) use ($search) {
                    $q->whereRaw('lower(nm_lookup) LIKE (?)', "%{$search}%");
                })
                ->orWhereHas('nopd_pelayanan', function($q) use ($search) {
                    $q->whereRaw('lower(nopd) LIKE (?)', "%{$search}%");
                })
                ->where('user_created', $user->userid)
                ->whereIn('asal_permohonan', ['2'])
                ->offset($start)
                ->limit($limit);

            if($order != 'status_pelayanan' && $order != 'unit_kewenangan') $permohonan = $permohonan->orderBy($order, $dir)->get();

            else $permohonan = $permohonan->get();

            $totalPermohonan = DatPelayanan::with([
                    "nopd_pelayanan" => function($q) use($order, $dir) {
                        if($order == 'id_pelayanan')  $q->orderBy('id_pelayanan', $dir);
                    },
                    "status_pelayanan" => function($q) use($order, $dir) {
                        if($order == 'status_pelayanan')  $q->orderBy('nm_lookup', $dir);
                    },
                    "unit_kewenangan" => function($q) use($order, $dir) {
                        if($order == 'id_unit')  $q->orderBy('nm_unit', $dir);
                    }
                ])
                ->where(function($query) use ($search, $jenis_pajak_id, $pelayanan_id) {
                    $query->whereRaw('lower(no_pelayanan) LIKE (?)', "%{$search}%");
                    $query->orWhereRaw('lower(nama_pemohon) LIKE (?)', "%{$search}%");
                })
                ->when($jenis_pajak_id != 'ALL', function($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id == 'ALL'), function($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', 'like', '%' .$pelayanan_id .'%');
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function($q) use ($pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_detail_id);
                })
                ->orWhereHas('status_pelayanan', function($q) use ($search) {
                    $q->whereRaw('lower(nm_lookup) LIKE (?)', "%{$search}%");
                })
                ->orWhereHas('nopd_pelayanan', function($q) use ($search) {
                    $q->whereRaw('lower(nopd) LIKE (?)', "%{$search}%");
                })
                ->where('user_created', $user->userid)
                ->whereIn('asal_permohonan', ['2'])
                ->count();

            $totalFiltered = $totalPermohonan;

        }

        // Setup keterangan field
        foreach($permohonan as $object) {
            $id_pel_detail = $object['nopd_pelayanan']['id_pelayanan_detail'];
            $object->keterangan .=
                '<div id="loader'.$object->id_pelayanan.'" style="display: none;"> <img src="'.asset('images/loads.gif').'">
                </div>
                <div id="action'.$object->id_pelayanan.'">';
            $encryptedId = encrypt($object->id_pelayanan);

            // New Visual
            $sts_permohonan = $object->id_status;
            $btn_disbled = 'style="color:grey;opacity:0.25"';

            // Detail
            $btn_dtl = '<td><a href="'.url('wp/'.$slug.'/details_pelayanan_sp2d/' . $encryptedId).'" title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a></td>';
            $btn_srt = '<td><a href="'.url('wp/'.$slug.'/cetak_tanda_terima/'.$id_pel_detail.'').'" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-envelope"></i></a>';

            $btn_edt = '<td><a href="javascript:void(0)" title="Edit Pelayanan"><i class="glyphicon glyphicon-edit" '.$btn_disbled.'></i></a></td>';
            $btn_del = '<td><a href="javascript:void(0)" title="Hapus Pelayanan"><i class="glyphicon glyphicon-trash" '.$btn_disbled.'></i></a></td>';
            // $btn_srt = '<td><a href="javascript:void(0)" title="Lihat SK"><i class="glyphicon glyphicon-file" '.$btn_disbled.'></i></a></td>';
            $btn_ttd = '<td><a href="javascript:void(0)" title="Cetak Surat Pengukuhan"><i class="glyphicon glyphicon-print" '.$btn_disbled.'></i></a></td>';
            $btn_nopd = '<td><a href="javascript:void(0)" title="Cetak NOPD"><i class="glyphicon glyphicon-download-alt" '.$btn_disbled.'></i></a></td>';
            $btn_npwpd = '<td><a href="javascript:void(0)" title="Cetak NPWPD"><i class="glyphicon glyphicon-floppy-save" '.$btn_disbled.'></i></a></td>';
            $btn_psn = '<td><a href="javascript:void(0)" title="Pesan Petugas"><i class="glyphicon glyphicon-comment" '.$btn_disbled.'></i></a></td>';
            // $btn_psn = '<td><a href="javascript:void(0)" title="Kirim Pesan"><i class="glyphicon glyphicon-comment" '.$btn_disbled.'></i></a></td>';
            // $btn_ket = '<td><a href="javascript:void(0)" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope" '.$btn_disbled.'></i></a></td>';

            if ($sts_permohonan == 90025014){
                //Edit
                $btn_edt = '<td><a href="'.url('wp/'.$slug.'/edit_pelayanan_sp2d/' . $encryptedId).'" title="Edit Pelayanan" target="_blank"><i class="glyphicon glyphicon-edit"></i></a></td>';
                // Pesan
                $btn_psn = '<td><a href="javascript:void(0);" onclick="message_petugas('.$object->id_pelayanan.')" title="Pesan Petugas"><i class="glyphicon glyphicon-comment"></i></a></td>';
                 //Hapus
                // $btn_del = '<td><a href="javascript:void(0)" onclick="return delete_pelayanan('.$object->id_pelayanan.')" title="Hapus Pelayanan"><i class="glyphicon glyphicon-trash"></i></a></td>';
            }

            // if ($sts_permohonan == 6){
            //      //Download SK
            //      $btn_srt = '<td><a  href="javascript:void(0)" onclick="detail_foto('.$object->id_pelayanan.')" title="Lihat SK"><i class="glyphicon glyphicon-file"></i></a></td>';
            //     //  $btn_srt = '<td><a href="'.url("/wp/pelayanan/cetak_permohonan_pelayanan/$object->m_permohonan_id").'" title="Lihat SK" target="_blank"><i class="glyphicon glyphicon-file"></i></a>';
            // }

            if ($sts_permohonan == 90025005){
                $id_jenis_pelayanan = $object->id_jenis_pelayanan_det;
                $PelayananMutasiSP2D = in_array($id_jenis_pelayanan, [500200, 600200, 700200, 300200, 1000200]);
                if($PelayananMutasiSP2D) {
                    //jika dia mutasi perubahan npwpd sp2d
                    $btn_nopd = '<td><a href="'.url('wp/'.$slug.'/cetak_nopd/'.$id_pel_detail.'').'" title="Cetak SPOPD" target="_blank"><i class="glyphicon glyphicon-download-alt"></i></a>';
                }
                else {
                    //Cetak Surat Pengukuhan dll
                    $btn_ttd = '<td><a href="'.url('wp/'.$slug.'/cetak_surat_pengukuhan/'.$id_pel_detail.'').'" title="Cetak Surat Pengukuhan" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';$btn_ttd = '<td><a href="'.url('wp/'.$slug.'/cetak_surat_pengukuhan/'.$id_pel_detail.'').'" title="Cetak Surat Pengukuhan" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
                    $btn_nopd = '<td><a href="'.url('wp/'.$slug.'/cetak_nopd/'.$id_pel_detail.'').'" title="Cetak NOPD" target="_blank"><i class="glyphicon glyphicon-download-alt"></i></a>';
                    $btn_npwpd = '<td><a href="'.url('wp/'.$slug.'/cetak_npwpd/'.$id_pel_detail.'').'" title="Cetak NPWPD" target="_blank"><i class="glyphicon glyphicon-floppy-save"></i></a>';
                }
            }

            // if ($sts_permohonan == 4 || $sts_permohonan == 5 || $sts_permohonan == 6 || $sts_permohonan == 7 ){
            //     //Chat
            //     $btn_psn = '<td><a  href="javascript:void(0)" onclick="sendChat('.$object->id_pelayanan. ', \' pbb\')" title="Kirim Pesan"><i class="glyphicon glyphicon-comment"></i></a></td>';
            //      //Keterangan Petugas
            //     $btn_ket = '<td><a  href="javascript:void(0)" onclick="get_pesan_petugas('.$object->id_pelayanan.')" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope"></i></a></td>';
            // }

            $btn_row1 =  $btn_dtl.$btn_srt.$btn_edt.$btn_del;
            $btn_row2 =  $btn_ttd.$btn_nopd.$btn_npwpd.$btn_psn;
            // $btn_row2 =  $btn_psn.$btn_ket.$btn_srt;

            $object->keterangan .=
                '<center>
                    <table border="0" cellpadding="0" cellspacing="0">
                        <tr>
                            '.$btn_row1.'
                        </tr>
                        <tr>
                            '.$btn_row2.'
                        </tr>
                    </table>
                </center>';
            $object->keterangan .= '</div>';
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPermohonan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $permohonan,
        );

        echo json_encode($json_data);
    }

    public function create_pelayanan_sp2d(Request $request)
    {
        $user = auth()->user();
        $slug = $this->slug;
        $datapajak = explode('|',$request->pelayanansubid);

        $subpel = explode('|',$request->pelayanansubid);
        $plynan = explode('|',$request->pelayananid);

        $urut_detail_pelayanan = intval($datapajak[1]);
        $jenis_pajak_id = intval($datapajak[2]);
        $urut_jns_pelayanan = intval($datapajak[3]);

        $dokNibOcr = false;
        $dokSpopOcr = false;
        $jsonNib = "{}";
        $jsonSpop = "{}";
        $nopel = "";
        $nopd = "";

        $mutasi_plynan = intval($subpel[4]);
        $PelayananMutasiDetSP2D = in_array($mutasi_plynan, [500200, 600200, 700200, 300200, 1000200]);
        $global = $this->kodejenispajakref;
        $dual = DB::select('SELECT SEQ_TMP_DAT_SSPD_BPHTB.NEXTVAL AS NEXTID FROM DUAL')[0];
        $dual_o = DB::select('SELECT BPHTB_SEQ_DAT_OBJEK_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];
        $id = $dual->nextid;
        if ($PelayananMutasiDetSP2D){
            $nopd = $request->nopd;
            $dataMutasi = DatObjek::where('nopd_new', $nopd)->first();
            $kantorMutasi = RefUnit::where('id_unit', $dataMutasi['id_unit'])->where('thn_akhir', 9999)->first();
        }
        else {
            $kantor = Kantor::where('kd_dati2', $request->kabkot)->where('kd_kecamatan', $request->kecamatan)->first();
            $format = str_pad($global, 2, 0, STR_PAD_LEFT) . $request->kabkot . $request->kecamatan . $request->kelurahan . date('ym');
            $nopd = DatPenomoran::generateNomor('NOPD', $format, 4);
        }
        // $objek_pajak = $this->objekpajaknew($request->nop_objek);
        foreach($request->input('identitas') as $identitas){
            if ($request->statuswp == 2) {
                $alamat_subjek = $identitas['alamat_badan'];
            } else {
                $alamat_subjek = $identitas['alamat_wp'];
            }
        }
        $data_subjek = null;
        $isPerorangan = $request->statuswp == 1;
        try{
            \DB::connection('coretax')->beginTransaction();
            $listSubjek = [];
            foreach($request->input('identitas') as $identitas){
                $id_jenis_nik = '90049002';

                if ($isPerorangan) {
                    if(strtoupper($identitas['provinsi_penjual_ktp']) == 'DKI JAKARTA'){
                        $id_jenis_nik = '90049001';
                    }
                    if ($PelayananMutasiDetSP2D) {
                        $subjek = array(
                            'id_kategori' => '90008001',
                            'npwpd' => $identitas['nik_wp'],
                            'nama' => strtoupper($identitas['nm_wp']),
                            'alamat' => strtoupper($identitas['alamat_wp']),
                            'nip_petugas' => 'eBPHTB',
                            'id_status' => '90025001',
                            'id_jenis_nik' => $id_jenis_nik,
                            'telepon' => $identitas['telp_wp'],
                            'no_hp' => $identitas['hp_wp'],
                            'email' => $identitas['email_wp'],
                            'npwpd_new' => $nopd,
                        );
                    }
                    else {
                        $subjek = array(
                            'id_kategori' => '90008001',
                            'npwpd' => $identitas['nik_wp'],
                            'nama' => strtoupper($identitas['nm_wp']),
                            'alamat' => strtoupper($identitas['alamat_wp']),
                            'nip_petugas' => 'eBPHTB',
                            'id_status' => '90025001',
                            'id_jenis_nik' => $id_jenis_nik,
                            'telepon' => $identitas['telp_wp'],
                            'no_hp' => $identitas['hp_wp'],
                            'email' => $identitas['email_wp'],
                            'npwpd_new' => $identitas['nik_wp'],
                        );
                    }
                } else {
                    if(strtoupper($identitas['provinsi']) == '31'){
                        $id_jenis_nik = '90049001';
                    }
                    $prov = RefPropinsi::where('kd_propinsi', $identitas['kd_provinsi'])->first();
                    $kota = RefDati2::where('kd_dati2', $identitas['kd_kota_wp_badan'])->where('kd_propinsi', $identitas['kd_provinsi'])->first();
                    $kec = RefKecamatan::where('kd_dati2', $identitas['kd_kota_wp_badan'])->where('kd_propinsi', $identitas['kd_provinsi'])->where('kd_kecamatan', $identitas['kd_kecamatan_wp_badan'])->first();
                    $kel = RefKelurahan::where('kd_dati2', $identitas['kd_kota_wp_badan'])->where('kd_propinsi', $identitas['kd_provinsi'])->where('kd_kecamatan', $identitas['kd_kecamatan_wp_badan'])->where('kd_kelurahan', $identitas['kd_kelurahan_wp_badan'])->first();

                    $nama_prov = strtoupper($prov['nm_propinsi']);
                    $nama_kota = strtoupper($kota['nm_dati2']);
                    $nama_kec = strtoupper($kec['nm_kecamatan']);
                    $nama_kel = strtoupper($kel['nm_kelurahan']);

                    if ($PelayananMutasiDetSP2D) {
                        $subjek = array(
                            'id_kategori' => '90008002',
                            'npwpd' => preg_replace("/[^0-9]/", "", $identitas['npwpwp']),
                            'nama' => strtoupper($identitas['nama_badan']),
                            'alamat' => strtoupper($identitas['alamat_badan']),
                            'nip_petugas' => 'eBPHTB',
                            'id_jenis_nik' => $id_jenis_nik,
                            'telepon' => $identitas['tlp_wp_badan'],
                            'no_hp' => $identitas['hp_wp_badan'],
                            'email' => $identitas['email_wp_badan'],
                            'npwpd_new' =>$nopd,
                            'id_status' => '90025001',
                        );
                    }
                    else {
                        $subjek = array(
                            'id_kategori' => '90008002',
                            'npwpd' => preg_replace("/[^0-9]/", "", $identitas['npwpwp']),
                            'nama' => strtoupper($identitas['nama_badan']),
                            'alamat' => strtoupper($identitas['alamat_badan']),
                            'nip_petugas' => 'eBPHTB',
                            'id_jenis_nik' => $id_jenis_nik,
                            'telepon' => $identitas['tlp_wp_badan'],
                            'no_hp' => $identitas['hp_wp_badan'],
                            'email' => $identitas['email_wp_badan'],
                            'npwpd_new' =>preg_replace("/[^0-9]/", "", $identitas['npwpwp']),
                            'id_status' => '90025001',
                        );
                    }
                }
                $dataSubjek = DatSubjek::whereRaw("(npwpd = '".$subjek["npwpd"]."' OR npwpd_new = '".$subjek["npwpd_new"]."')")->first();
                $tgl_lahir = null;

                if (!$dataSubjek) { //NEW
                    $dataSubjek = DatSubjek::create($subjek);
                    if ($isPerorangan){
                        $orderdate = explode('-', $identitas['tgl_lahir']);
                        $tgl_lahir = $orderdate[2].'-'.$orderdate[1].'-'.$orderdate[0];
                        if($identitas['kebangsaan_wp'] == '90002002'){ //ASING
                            $subjek_pribadi = array(
                                'id_npwpd' => $dataSubjek['id_npwpd'],
                                'npwpd' => $identitas['nik_wp'],
                                'id_jns_daftar' => 90007001,
                                'nik' => $identitas['nik_wp'],
                                'id_kategori' => '90008001',
                                'nama_wp' => strtoupper($identitas['nm_wp']),
                                'tempat_lahir' => strtoupper($identitas['tempat_lahir']),
                                'tgl_lahir' => Carbon::parse($identitas['tgl_lahir']),
                                'kebangsaan' => 90002002,
                                'negara_asal' => strtoupper($identitas['negara_asal']),
                                'no_paspor' => strtoupper($identitas['no_paspor']),
                                'jalan_huni' => strtoupper($identitas['alamat_wp']),
                                'rt_huni' => $identitas['rt_penjual_ktp'],
                                'rw_huni' => $identitas['rw_penjual_ktp'],
                                'kelurahan_huni' => strtoupper($identitas['kelurahan_penjual_ktp']),
                                'kecamatan_huni' => strtoupper($identitas['kecamatan_penjual_ktp']),
                                'kota_huni' => strtoupper($identitas['kabkot_penjual_ktp']),
                                'propinsi_huni' => strtoupper($identitas['provinsi_penjual_ktp']),
                                'kode_pos_huni' => $identitas['kdpos_penjual_ktp'],
                                'jalan_domisili' => strtoupper($identitas['alamat_wp']),
                                'rt_domisili' => $identitas['rt_penjual_ktp'],
                                'rw_domisili' => $identitas['rw_penjual_ktp'],
                                'kelurahan_domisili' => strtoupper($identitas['kelurahan_penjual_ktp']),
                                'kecamatan_domisili' => strtoupper($identitas['kecamatan_penjual_ktp']),
                                'kota_domisili' => strtoupper($identitas['kabkot_penjual_ktp']),
                                'propinsi_domisili' => strtoupper($identitas['provinsi_penjual_ktp']),
                                'kode_pos_domisili' => $identitas['kdpos_penjual_ktp'],
                                'nip_petugas' => 'eBPHTB',
                                'id_status' => '90025001',
                                'id_kawin' => (!empty($identitas['status_perkawinan_wp'])) ? $identitas['status_perkawinan_wp']: '90001001',                            );
                                $cek_dat_subjek_pribadi = DatSubjekPribadi::whereRaw("(id_npwpd = '".$subjek_pribadi["id_npwpd"]."' OR npwpd = '".$subjek_pribadi["npwpd"]."')")->first();
                            if (isset($cek_dat_subjek_pribadi["id_npwpd"])) {
                                $data_subjek_pribadi = $cek_dat_subjek_pribadi;
                            } else {
                                $data_subjek_pribadi= DatSubjekPribadi::firstOrCreate($subjek_pribadi);
                            }
                        } else{ //INDO
                            $subjek_pribadi = array(
                                'id_npwpd' => $dataSubjek['id_npwpd'],
                                'npwpd' => $identitas['nik_wp'],
                                'id_jns_daftar' => 90007001,
                                'nik' => $identitas['nik_wp'],
                                'id_kategori' => '90008001',
                                'nama_wp' => strtoupper($identitas['nm_wp']),
                                'tempat_lahir' => strtoupper($identitas['tempat_lahir']),
                                'tgl_lahir' => Carbon::parse($identitas['tgl_lahir']),
                                'kebangsaan' => 90002001,
                                'negara_asal' => strtoupper($identitas['negara_asal']),
                                'no_paspor' => strtoupper($identitas['no_paspor']),
                                'jalan_huni' => strtoupper($identitas['alamat_wp']),
                                'rt_huni' => $identitas['rt_penjual_ktp'],
                                'rw_huni' => $identitas['rw_penjual_ktp'],
                                'kelurahan_huni' => strtoupper($identitas['kelurahan_penjual_ktp']),
                                'kecamatan_huni' => strtoupper($identitas['kecamatan_penjual_ktp']),
                                'kota_huni' => strtoupper($identitas['kabkot_penjual_ktp']),
                                'propinsi_huni' => strtoupper($identitas['provinsi_penjual_ktp']),
                                'kode_pos_huni' => $identitas['kdpos_penjual_ktp'],
                                'jalan_domisili' => strtoupper($identitas['alamat_wp']),
                                'rt_domisili' => $identitas['rt_penjual_ktp'],
                                'rw_domisili' => $identitas['rw_penjual_ktp'],
                                'kelurahan_domisili' => strtoupper($identitas['kelurahan_penjual_ktp']),
                                'kecamatan_domisili' => strtoupper($identitas['kecamatan_penjual_ktp']),
                                'kota_domisili' => strtoupper($identitas['kabkot_penjual_ktp']),
                                'propinsi_domisili' => strtoupper($identitas['provinsi_penjual_ktp']),
                                'kode_pos_domisili' => $identitas['kdpos_penjual_ktp'],
                                'nip_petugas' => 'eBPHTB',
                                'id_status' => '90025001',
                                'id_kawin' => (!empty($identitas['status_perkawinan_wp'])) ? $identitas['status_perkawinan_wp']: '90001001',
                            );
                            $cek_dat_subjek_pribadi = DatSubjekPribadi::whereRaw("(id_npwpd = '".$subjek_pribadi["id_npwpd"]."' OR npwpd = '".$subjek_pribadi["npwpd"]."')")->first();
                            if (isset($cek_dat_subjek_pribadi["id_npwpd"])) {
                                $data_subjek_pribadi = $cek_dat_subjek_pribadi;
                            } else {
                                $data_subjek_pribadi= DatSubjekPribadi::firstOrCreate($subjek_pribadi);
                            }
                        }
                         //SAVE LOG PRIBADI
                         $data_log = array(
                            'id_npwpd' => $dataSubjek['id_npwpd'],
                            'npwpd' => $identitas['nik_wp'],
                            'id_jns_daftar' => 90007001,
                            'nik' => $identitas['nik_wp'],
                            'nama_wp' => strtoupper($identitas['nm_wp']),
                            'tempat_lahir' => strtoupper($identitas['tempat_lahir']),
                            'tgl_lahir' => Carbon::parse($identitas['tgl_lahir']),
                            'kebangsaan' =>  $identitas['kebangsaan_wp'],
                            'negara_asal' => strtoupper($identitas['negara_asal']),
                            'no_paspor' => strtoupper($identitas['no_paspor']),
                            'alamat' => strtoupper($identitas['alamat_wp']),
                            'rt' => $identitas['rt_penjual_ktp'],
                            'rw' => $identitas['rw_penjual_ktp'],
                            'kelurahan' => strtoupper($identitas['kelurahan_penjual_ktp']),
                            'kecamatan' => strtoupper($identitas['kecamatan_penjual_ktp']),
                            'kota' => strtoupper($identitas['kabkot_penjual_ktp']),
                            'propinsi' => strtoupper($identitas['provinsi_penjual_ktp']),
                            'kode_pos' => $identitas['kdpos_penjual_ktp'],
                            'telepon' => $identitas['telp_wp'],
                            'hp' => $identitas['hp_wp'],
                            'email' => $identitas['email_wp'],
                            'npwpd_new' => $identitas['nik_wp'],
                            'kategori' => 'ORANG PRIBADI',
                            'status_data' => 'NEW',
                            'created_at' => date('Y-m-d H:i:s'),
                            'created_by' => $user->nik,
                            'id_kawin' => (!empty($identitas['status_perkawinan_wp'])) ? $identitas['status_perkawinan_wp']: '90001001',
                        );
                    } else { //BADAN
                        $subjek_badan = array(
                            'id_npwpd' => $dataSubjek['id_npwpd'],
                            'npwpd' => preg_replace("/[^0-9]/", "", $identitas['npwpwp']),
                            'id_jns_daftar' => 90007001,
                            'kategori' => $identitas['kategori_badan'],
                            'status_pusat_cabang' => $identitas['status_badan'],
                            'bentuk_badan' => $identitas['bentuk_badan'],
                            'permodalan_kepemilikan' => $identitas['status_kepemilikan'],
                            'nama_wp' => strtoupper($identitas['nama_badan']),
                            'jalan_badan' => strtoupper($identitas['alamat_badan']),
                            'blok_badan' => strtoupper($identitas['blok_wp_badan']),
                            'nomor_badan' => strtoupper($identitas['no_wp_badan']),
                            'rt_badan' => $identitas['rt_wp_badan'],
                            'rw_badan' => $identitas['rw_wp_badan'],
                            'kelurahan_badan' => $nama_kel,
                            'kecamatan_badan' => $nama_kec,
                            'kota_badan' => $nama_kota,
                            'propinsi_badan' => $nama_prov,
                            'kode_pos_badan' => $identitas['kodepos_wp_badan'],
                            'telp_badan' => $identitas['tlp_wp_badan'],
                            'hp_direksi' => $identitas['hp_wp_badan'],
                            'fax_badan' => $identitas['fax_wp_badan'],
                            'email_badan' => $identitas['email_wp_badan'],
                            'nip_petugas' => 'eBPHTB',
                        );
                        $cek_dat_subjek_badan = DatSubjekBadan::whereRaw("(id_npwpd = '".$subjek_badan["id_npwpd"]."' OR npwpd = '".$subjek_badan["npwpd"]."')")->first();
                        if (isset($cek_dat_subjek_badan["id_npwpd"])) {
                            $data_subjek_badan = $cek_dat_subjek_badan;
                        } else {
                            $data_subjek_badan= DatSubjekBadan::firstOrCreate($subjek_badan);
                        }

                        //SAVE LOG
                        $data_log = array(
                            'id_npwpd' => $dataSubjek['id_npwpd'],
                            'npwpd' => $identitas['npwpwp'],
                            'id_jns_daftar' => 90007001,
                            'nik' => $identitas['npwpwp'],
                            'nama_wp' => strtoupper($identitas['nama_badan']),
                            'alamat' => strtoupper($identitas['alamat_badan']),
                            'rt' => $identitas['rt_wp_badan'],
                            'rw' => $identitas['rw_wp_badan'],
                            'kelurahan' => $nama_kel,
                            'kecamatan' => $nama_kec,
                            'kota' => $nama_kota,
                            'propinsi' => $nama_prov,
                            'telepon' => $identitas['tlp_wp_badan'],
                            'hp' => $identitas['hp_wp_badan'],
                            'email' => $identitas['email_wp_badan'],
                            'npwpd_new' => $identitas['npwpwp'],
                            'kategori' => 'BADAN',
                            'status_data' => 'NEW',
                            'created_at' => date('Y-m-d H:i:s'),
                            'created_by' => $user->nik,
                        );
                    }
                }else{ //UPDATE
                     $tgl_lahir = null ;
                     if ($isPerorangan){
                        DatSubjek::where('npwpd_new', $dataSubjek['npwpd_new'])
                        ->update([
                            'nama' => strtoupper($identitas['nm_wp']),
                            'alamat' => strtoupper($identitas['alamat_wp']),
                            'telepon' => $identitas['telp_wp'],
                            'no_hp' => $identitas['hp_wp'],
                            'email' => $identitas['email_wp'],
                            'id_jenis_nik' => $id_jenis_nik,
                        ]);

                        $orderdate = explode('-', $identitas['tgl_lahir']);
                        $tgl_lahir = $orderdate[2].'-'.$orderdate[1].'-'.$orderdate[0];

                        DatSubjekPribadi::where('id_npwpd', $dataSubjek['id_npwpd'])
                        ->update([
                            'npwpd' => $identitas['nik_wp'],
                            'id_jns_daftar' => 90007001,
                            'nik' => $identitas['nik_wp'],
                            'id_kategori' => '90008001',
                            'nama_wp' => strtoupper($identitas['nm_wp']),
                            'tempat_lahir' => strtoupper($identitas['tempat_lahir']),
                            'tgl_lahir' => $tgl_lahir,
                            'kebangsaan' => strtoupper($identitas['kebangsaan_wp']),
                            'negara_asal' => (!empty($identitas['negara_asal'])) ? strtoupper($identitas['negara_asal']): 'INDONESIA',
                            'id_kawin' => (!empty($identitas['status_perkawinan_wp'])) ? $identitas['status_perkawinan_wp']: '90001001',
                            'blok_huni' => strtoupper($identitas['blok_wp']),
                            'email_huni' => $identitas['email_wp'],
                            'no_paspor' => strtoupper($identitas['no_paspor']),
                            'jalan_huni' => strtoupper($identitas['alamat_wp']),
                            'rt_huni' => $identitas['rt_penjual_ktp'],
                            'rw_huni' => $identitas['rw_penjual_ktp'],
                            'kelurahan_huni' => strtoupper($identitas['kelurahan_penjual_ktp']),
                            'kecamatan_huni' => strtoupper($identitas['kecamatan_penjual_ktp']),
                            'kota_huni' => strtoupper($identitas['kabkot_penjual_ktp']),
                            'propinsi_huni' => strtoupper($identitas['provinsi_penjual_ktp']),
                            'kode_pos_huni' => $identitas['kdpos_penjual_ktp'],
                            'jalan_domisili' => strtoupper($identitas['alamat_wp']),
                            'rt_domisili' => $identitas['rt_penjual_ktp'],
                            'rw_domisili' => $identitas['rw_penjual_ktp'],
                            'kelurahan_domisili' => strtoupper($identitas['kelurahan_penjual_ktp']),
                            'kecamatan_domisili' => strtoupper($identitas['kecamatan_penjual_ktp']),
                            'kota_domisili' => strtoupper($identitas['kabkot_penjual_ktp']),
                            'propinsi_domisili' => strtoupper($identitas['provinsi_penjual_ktp']),
                            'kode_pos_domisili' => $identitas['kdpos_penjual_ktp'],
                            //'tgl_upd' => date('Y-m-d H:i:s'),
                            'nip_petugas' => 'eBPHTB',
                            'id_status' => '90025001',
                        ]);


                        //SAVE LOG
                        $data_log = array(
                            'id_npwpd' => $dataSubjek['id_npwpd'],
                            'npwpd' => $identitas['nik_wp'],
                            'id_jns_daftar' => 90007001,
                            'nik' => $identitas['nik_wp'],
                            'nama_wp' => strtoupper($identitas['nm_wp']),
                            'tempat_lahir' => strtoupper($identitas['tempat_lahir']),
                            'tgl_lahir' => $tgl_lahir,
                            'kebangsaan' =>  $identitas['kebangsaan_wp'],
                            'negara_asal' => strtoupper($identitas['negara_asal']),
                            'no_paspor' => strtoupper($identitas['no_paspor']),
                            'alamat' => strtoupper($identitas['alamat_wp']),
                            'rt' => $identitas['rt_penjual_ktp'],
                            'rw' => $identitas['rw_penjual_ktp'],
                            'kelurahan' => strtoupper($identitas['kelurahan_penjual_ktp']),
                            'kecamatan' => strtoupper($identitas['kecamatan_penjual_ktp']),
                            'kota' => strtoupper($identitas['kabkot_penjual_ktp']),
                            'propinsi' => strtoupper($identitas['provinsi_penjual_ktp']),
                            'kode_pos' => $identitas['kdpos_penjual_ktp'],
                            'telepon' => $identitas['telp_wp'],
                            'hp' => $identitas['hp_wp'],
                            'email' => $identitas['email_wp'],
                            'npwpd_new' => $identitas['nik_wp'],
                            'kategori' => 'ORANG PRIBADI',
                            'status_data' => 'EDIT',
                            'created_at' => date('Y-m-d H:i:s'),
                            'created_by' => $user->nik,
                            'id_kawin' => (!empty($identitas['status_perkawinan_wp'])) ? $identitas['status_perkawinan_wp']: '90001001',
                        );

                    }else{
                       DatSubjek::where('npwpd_new', $dataSubjek['npwpd_new'])
                        ->update([
                            'nama' => strtoupper($identitas['nama_badan']),
                            'alamat' => strtoupper($identitas['alamat_badan']),
                            'telepon' => $identitas['tlp_wp_badan'],
                            'no_hp' => $identitas['hp_wp_badan'],
                            'email' => $identitas['email_wp_badan'],
                            'id_jenis_nik' => $id_jenis_nik,
                        ]);

                        DatSubjekBadan::where('npwpd', $dataSubjek['npwpd_new'])
                        ->update([
                            'npwpd' => preg_replace("/[^0-9]/", "", $identitas['npwpwp']),
                            'id_jns_daftar' => 90007001,
                            'kategori' => $identitas['kategori_badan'],
                            'status_pusat_cabang' => $identitas['status_badan'],
                            'bentuk_badan' => $identitas['bentuk_badan'],
                            'permodalan_kepemilikan' => $identitas['status_kepemilikan'],
                            'nama_wp' => strtoupper($identitas['nama_badan']),
                            'jalan_badan' => strtoupper($identitas['alamat_badan']),
                            'blok_badan' => strtoupper($identitas['blok_wp_badan']),
                            'nomor_badan' => strtoupper($identitas['no_wp_badan']),
                            'rt_badan' => $identitas['rt_wp_badan'],
                            'rw_badan' => $identitas['rw_wp_badan'],
                            'kelurahan_badan' => $nama_kel,
                            'kecamatan_badan' => $nama_kec,
                            'kota_badan' => $nama_kota,
                            'propinsi_badan' => $nama_prov,
                            'kode_pos_badan' => $identitas['kodepos_wp_badan'],
                            'telp_badan' => $identitas['tlp_wp_badan'],
                            'hp_direksi' => $identitas['hp_wp_badan'],
                            'fax_badan' => $identitas['fax_wp_badan'],
                            'email_badan' => $identitas['email_wp_badan'],
                            'nip_petugas' => 'eBPHTB',
                        ]);
                        //SAVE LOG
                        $data_log = array(
                            'id_npwpd' => $dataSubjek['id_npwpd'],
                            'npwpd' => $identitas['npwpwp'],
                            'id_jns_daftar' => 90007001,
                            'nik' => $identitas['npwpwp'],
                            'nama_wp' => strtoupper($identitas['nama_badan']),
                            'alamat' => strtoupper($identitas['alamat_badan']),
                            'rt' => $identitas['rt_wp_badan'],
                            'rw' => $identitas['rw_wp_badan'],
                            'kelurahan' => $nama_kel,
                            'kecamatan' => $nama_kec,
                            'kota' => $nama_kota,
                            'propinsi' => $nama_prov,
                            'telepon' => $identitas['tlp_wp_badan'],
                            'hp' => $identitas['hp_wp_badan'],
                            'email' => $identitas['email_wp_badan'],
                            'npwpd_new' => $identitas['npwpwp'],
                            'kategori' => 'BADAN',
                            'status_data' => 'EDIT',
                            'created_at' => date('Y-m-d H:i:s'),
                            'created_by' => $user->nik,
                        );
                    }
                }

                if ($data_subjek == null){
                    $data_subjek = $dataSubjek;
                }

                $listSubjek[$dataSubjek->id_npwpd] = $dataSubjek->id_npwpd;
            }

            // Get CORETAX_NG Ref Unit
            //jika dia mutasi perubahan npwpd
            if ($PelayananMutasiDetSP2D) {
                $unit = RefUnit::where('id_unit', $dataMutasi['id_unit'])->first();
                $data_objek = new DatObjek;
                $data_objek->id_nopd = strval($dataMutasi['id_nopd']);
                $data_objek->id_unit = $unit->id_unit;
                $data_objek->nopd =  $dataMutasi['nopd'];
                $data_objek->nopd_new = $dataMutasi['nopd_new'];
                $data_objek->nama_op = $dataMutasi['nama_op'];
                $data_objek->alamat_op = $request->jalan;
                $data_objek->id_jns_pajak = $global;
                $data_objek->id_npwpd = $data_subjek->id_npwpd;
                $data_objek->id_status = 90025001;
                $data_objek->nop_pbb =  $request->nop_objek;
                $data_objek->kawasan = $request->kawasan;
                $data_objek->jalan = $dataMutasi['alamat_op'];
                $data_objek->blok_no = $dataMutasi['blok_no'];
                $data_objek->rt = $dataMutasi['rt'];
                $data_objek->rw = $dataMutasi['rw'];
                $data_objek->kota = $dataMutasi['kota'];
                $data_objek->kecamatan = $dataMutasi['kecamatan'];
                $data_objek->kelurahan = $dataMutasi['kelurahan'];
                $data_objek->propinsi = 'DKI JAKARTA';
                $data_objek->id_wil = $unit->id_wil;
                $data_objek->nip_petugas = 'PajakOnline';
                $data_objek->lon = $request->longitude;
                $data_objek->lat = $request->latitude;
            }
            else {
                $unit = RefUnit::where("id_kantor_pajol", $kantor->id)->where('thn_akhir', 9999)->first();
                $wil = RefWil::where('kd_kelurahan', $request->kelurahan)->where('kd_kecamatan', $request->kecamatan)->where('kd_dati2', $request->kabkot)->first();
                $ref_dati2 = RefDati2::select('kd_propinsi','kd_dati2', 'nm_dati2')->where('kd_propinsi', 31)->where('kd_dati2', $request->kabkot)->orderBy('nm_dati2', 'asc')->first();
                $ref_kecamatan = RefKecamatan::select('kd_propinsi','kd_dati2', 'kd_kecamatan', 'nm_kecamatan')->where('kd_propinsi', 31)->where('kd_dati2', $request->kabkot)->where('kd_kecamatan', $request->kecamatan)->orderBy('nm_kecamatan', 'asc')->first();
                $ref_kelurahan = RefKelurahan::select('kd_propinsi','kd_dati2', 'kd_kecamatan', 'kd_kelurahan', 'nm_kelurahan')->where('kd_propinsi', 31)->where('kd_dati2', $request->kabkot)->where('kd_kecamatan', $request->kecamatan)->where('kd_kelurahan', $request->kelurahan)->orderBy('nm_kelurahan', 'asc')->first();
                $data_objek = new DatObjek;
                $data_objek->id_nopd = $dual_o->nextid;
                $data_objek->id_unit = $unit->id_unit;
                $data_objek->nopd = $nopd;
                $data_objek->nopd_new = $nopd;
                $data_objek->nama_op = $request->nama_op;
                $data_objek->alamat_op = $request->jalan;
                $data_objek->id_jns_pajak = $global;
                $data_objek->id_npwpd = $data_subjek->id_npwpd;
                $data_objek->id_status = 90025001;
                $data_objek->nop_pbb =  $request->nop_objek;
                $data_objek->kawasan = $request->kawasan;
                $data_objek->jalan = $request->jalan;
                $data_objek->blok_no = $request->blok_objek;
                $data_objek->rt = $request->rtwp;
                $data_objek->rw = $request->rwwp;
                $data_objek->kota = $ref_dati2->nm_dati2;
                $data_objek->kecamatan = $ref_kecamatan->nm_kecamatan;
                $data_objek->kelurahan = $ref_kelurahan->nm_kelurahan;
                $data_objek->propinsi = 'DKI JAKARTA';
                $data_objek->id_wil = $wil->id_wil;
                $data_objek->nip_petugas = 'PajakOnline';
                $data_objek->lon = $request->longitude;
                $data_objek->lat = $request->latitude;
            }

            if ($PelayananMutasiDetSP2D) {
                $success = true;
            }
            else {
                $success = $data_objek->save();
            }

            if($success) {
                $dual_s = DB::connection('coretax')->select('SELECT DAT_PELAYANAN_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];
                // $nopel = $this->get_nopel($unit->unit_id,$jenis_pajak_id,$urut_jns_pelayanan);
                // Generate Nopel
                $jenispajak = str_pad($jenis_pajak_id, 2, 0, STR_PAD_LEFT); //2
                $jenispelayanan = str_pad($urut_jns_pelayanan, 2, 0, STR_PAD_LEFT); //2
                $tahunbulan = date('ym');
                $format = "$unit->unit_id$jenispajak$jenispelayanan$tahunbulan";
                $nopel = DatPenomoran::generateNomor('NOPEL', $format, 4);
                $DatPelayanan = new DatPelayanan;
                $DatPelayanan->id_pelayanan = $dual_s->nextid;
                $DatPelayanan->tgl_perkiraan_selesai = date('Y-m-d');
                $DatPelayanan->id_npwpd = $data_subjek->id_npwpd;
                $DatPelayanan->id_unit = $unit->id_unit;
                $DatPelayanan->id_jenis_pajak = $global;
                $DatPelayanan->id_jenis_pelayanan = intval($plynan[2]);
                $DatPelayanan->id_jenis_pelayanan_det = intval($subpel[4]);
                $DatPelayanan->no_pelayanan = $nopel;
                $DatPelayanan->nip_petugas = 'PajakOnline';
                $DatPelayanan->tgl_pelayanan = date('Y-m-d');
                $DatPelayanan->tgl_surat_permohonan = date('Y-m-d');
                // $DatPelayanan->no_srt_permohonan = '-';
                // $DatPelayanan->keterangan = '-';
                // $DatPelayanan->catatan_pelayanan = '-';
                $DatPelayanan->nama_pemohon = $data_subjek->nama;
                if ($PelayananMutasiDetSP2D) {
                    $DatPelayanan->alamat_pemohon = $alamat_subjek;
                }
                else {
                    $DatPelayanan->alamat_pemohon = $request->jalan;
                }
                $DatPelayanan->id_kolektif = 14003001;
                $DatPelayanan->email_pemohon = $data_subjek->email;
                $DatPelayanan->nohp_pemohon = $data_subjek->no_hp;
                $DatPelayanan->user_created = $user->userid;
                $DatPelayanan->asal_permohonan = 2;

                if ($DatPelayanan->save()) {
                    $DatPelayananDetail = new DatPelayananDetail;
                    $DatPelayananDetail->id_pelayanan = $DatPelayanan->id_pelayanan;
                    $DatPelayananDetail->id_npwpd = $DatPelayanan->id_npwpd;
                    $DatPelayananDetail->id_unit = $unit->id_unit;
                    $DatPelayananDetail->id_wil = $wil->id_wil;
                    $DatPelayananDetail->id_nopd = $data_objek->id_nopd;
                    $DatPelayananDetail->id_pelayanan = $dual_s->nextid;
                    $DatPelayananDetail->id_jenis_pajak = $global;
                    $DatPelayananDetail->id_jenis_pelayanan = intval($plynan[2]);
                    $DatPelayananDetail->id_jenis_pelayanan_det = intval($subpel[4]);
                    $DatPelayananDetail->no_pelayanan = $nopel;
                    $DatPelayananDetail->nip_petugas = 'PajakOnline';
                    if ($PelayananMutasiDetSP2D) {
                        $DatPelayananDetail->nopd = $data_objek->nopd;
                        $DatPelayananDetail->nopd_new = $data_objek->nopd_new;
                    }
                    else {
                        $DatPelayananDetail->nopd = $nopd;
                        $DatPelayananDetail->nopd_new = $nopd;
                    }
                    $DatPelayananDetail->nop_pbb = $data_objek->nop_pbb;

                    $pelayanan_proses = DB::connection('coretax')->insert("INSERT INTO DAT_PELAYANAN_PROSES (ID_JENIS_PELAYANAN_DET,NIP_PETUGAS,ID_PELAYANAN,ID_JENIS_PAJAK,ID_JENIS_PELAYANAN,URUTAN,NAMA_SOP,DESKRIPSI_SOP,ID_STATUS,MULAI,SELESAI,DURASI,STATUS_AKTIF)
                    SELECT $DatPelayanan->id_jenis_pelayanan_det,(CASE WHEN URUTAN=1 THEN '0' ELSE NULL END) NIP,$DatPelayanan->id_pelayanan,$global,$DatPelayanan->id_jenis_pelayanan,URUTAN,NAMA,DESKRIPSI,'90025001',(CASE WHEN URUTAN=1 OR URUTAN=2 THEN SYSDATE ELSE NULL END) MULAI,(CASE WHEN URUTAN=1 THEN SYSDATE ELSE NULL END) SELESAI,(CASE WHEN URUTAN=1 THEN 0 ELSE NULL END) DURASI,(CASE WHEN URUTAN=2 THEN 1 ELSE 0 END) AKTIF
                    FROM REF_TEMPLATE_PELAYANAN WHERE ID_JNS_PELAYANAN_DET=$DatPelayanan->id_jenis_pelayanan_det");

                    if($DatPelayananDetail->save()) {
                        //HCP
                        if($isPerorangan) {
                            $folder = $identitas['nik_wp'].'depepe';
                            $nik_npwp_kehakiman = $identitas['nik_wp'];
                        } else {
                            $folder = preg_replace("/[^0-9]/", "", $identitas['npwpwp']).'depepe';
                            $nik_npwp_kehakiman = preg_replace("/[^0-9]/", "", $identitas['npwpwp']);
                        }
                        $jenis_pajak_id = $global;
                        $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
                        $destination = $pajakonlinefiles.'/'.$folder;
                        $id_nopd = $data_objek->id_nopd;
                        $tgl_rekam = date('Y-m-d H:i:s');
                        $hcp = new HCPHelper([
                            'base_url' => config('bprd.hcp.pajakonline.api_url'),
                            'username' => config('bprd.hcp.pajakonline.api_username'),
                            'password' => config('bprd.hcp.pajakonline.api_password'),
                            'path' => config('bprd.hcp.pajakonline.api_path')
                        ]);

                        $dokpel = DB::select("SELECT
                            A.ID_TEMPLATE_DOK_PEL,
                            A.LAMPIRAN_DOKUMEN,
                            A.NM_SUB_DETAIL,
                            A.URUT_PELAYANAN PERSYARATANID,
                            A.URUT_DOKUMEN,
                            A.KET_OPTIONAL,
                            '' LINK_DOKUMEN,
                            '' KETERANGAN_DOKUMEN,
                            A.FLAG_DOWNLOAD,
                            A.FILE_DOWNLOAD,
                            A.ID_JENIS_DOKUMEN,
                            D.ID_JNS_PELAYANAN, D.NM_PELAYANAN_DETAIL
                            FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A,
                            REF_JENIS_PELAYANAN_NEW C,
                            REF_JENIS_PELAYANAN_DETAIL_NEW D
                            WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
                            AND C.URUT = A.URUT_PELAYANAN
                            AND D.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
                            AND A.URUT_DETAIL_PELAYANAN = D.URUT_DETAIL_PELAYANAN
                            AND C.ID_JNS_PAJAK = $global
                            AND C.URUT = $urut_jns_pelayanan
                            AND D.URUT_DETAIL_PELAYANAN = $urut_detail_pelayanan
                            ORDER BY  A.URUT_DOKUMEN ");

                        foreach ($dokpel as $dok) {
                            if ($request->hasFile('imagedokumenpendukung'.$dok->id_template_dok_pel)) {
                                $dokumen = $request->file('imagedokumenpendukung'.$dok->id_template_dok_pel);
                                $id_jenis_dokumen = $dok->id_jenis_dokumen;
                                $filedok = str_replace(' ', '_', $dok->lampiran_dokumen . $dok->nm_sub_detail);
                                $filedok = substr($filedok, 0, 100);
                                $filedok = str_replace('%', '', $filedok);
                                $file_name = $id_nopd.'_'.str_replace('/', '', $filedok).'_'.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                                $path_dokumen = $destination.'/'.$jenis_pajak_id.'/'.$file_name;
                                if ($dokumen->isValid()) {
                                    if (!config('bprd.hcp_upload')) {
                                        $dokumen->move($destination, $file_name);
                                        $upload = true;
                                    } else {
                                        // HCP upload
                                        $hcp->uploadHCPFileNewPPAT($dokumen, $file_name, $nik_npwp_kehakiman, $jenis_pajak_id);
                                        $upload = true;
                                    }
                                    if($dok->ket_optional == 1){
                                        $flag_upload = 'Y';
                                    }else{
                                        $flag_upload = 'N';
                                    }

                                    //$idDocSpops = env('SPOP_SP2D_IDDOC','');
                                    $idDocSpops = explode(",",env('SPOP_SP2D_IDDOC',''));
                                    if (in_array($dok->id_template_dok_pel, $idDocSpops)) {
                                        $pdfContent = file_get_contents($dokumen->getRealPath());
                                        $base64 = base64_encode($pdfContent);
                                        $jsonSpop = constructPayloadOcr(
                                            $nopd, $nopel,
                                            '',
                                            $dok->id_template_dok_pel, '', $base64, ''
                                        );
                                        $dokSpopOcr = true;
                                    }

//                                    /$idDocNib = env('NIB_SP2D_IDDOC','');
                                    $idDocNib = explode(",",env('NIB_SP2D_IDDOC',''));
                                    if (in_array($dok->id_template_dok_pel, $idDocNib)) {
                                        $pdfContent = file_get_contents($dokumen->getRealPath());
                                        $base64 = base64_encode($pdfContent);
                                        $jsonNib = constructPayloadOcr(
                                            $nopd, $nopel,
                                            '',
                                            $dok->id_template_dok_pel, '', $base64, ''
                                        );
                                        $dokNibOcr = true;
                                    }


                                    $insFileCore = new DatPelayananLampiran;
                                    $insFileCore->id_pelayanan_detail = $DatPelayananDetail->id_pelayanan_detail;
                                    $insFileCore->id_pelayanan = $DatPelayanan->id_pelayanan;
                                    $insFileCore->id_jenis_dokumen = $id_jenis_dokumen;
                                    $insFileCore->no_pelayanan = $DatPelayananDetail->no_pelayanan;
                                    $insFileCore->path_file = $path_dokumen;
                                    $insFileCore->file_name = str_replace("HCP://", "", $file_name);
                                    $insFileCore->nip_petugas = 'PajakOnline';
                                    $insFileCore->id_template_dok_pel = $dok->id_template_dok_pel;
                                    $insFileCore->flag_upload = $flag_upload;
                                    $success = $insFileCore->save();
                                }
                            }
                        }
                    }
                }
            }

            if ($success){
                \DB::connection('coretax')->commit();
                session()->flash('success', 'Data berhasil ditambahkan.');

                try {
                    if ($dokSpopOcr) {
                        hitOcrSp2d($jsonSpop);
                    }

                    if ($dokNibOcr) {
                        hitOcrSp2d($jsonNib);
                    }

                } catch (\Exception $e) {
                    Log::info('Gagal Proses OCR SP2D');
                    Log::info($e->getMessage());
                }


                // hit ocr
                return redirect('wp/'.$slug.'/index_sp2d');
            } else {
                \DB::connection('coretax')->rollBack();
                session()->flash('error', 'Data gagal ditambahkan.');
                return redirect('wp/'.$slug.'/index_sp2d')->withErrors(["Data gagal ditambahkan."]);
            }

        }catch(\Exception $ex){
            Log::info($ex->getMessage());
            session()->flash('error', 'Data gagal ditambahkan.');
            return redirect('wp/'.$slug.'/index_sp2d')->withErrors(["Data gagal ditambahkan."]);
        }
    }

    private function objekpajaknew($nop)
    {
        $objekpajaknew = DB::connection('coretax')->select("SELECT a.*,
                                        b.NM_DATI2,
                                        b.NM_KECAMATAN,
                                        b.NM_KELURAHAN,
                                        b.ID_WIL,
                                        b.ID_UNIT,
                                        c.KOORDINAT
                                    FROM V_DAT_NJOP  a
                                        LEFT JOIN REF_WIL b
                                            ON     b.KD_KELURAHAN = a.KD_KELURAHAN
                                                AND b.KD_DATI2 = a.KD_DATI2
                                                AND b.KD_KECAMATAN = a.KD_KECAMATAN
                                                AND b.KD_PROPINSI = a.KD_PROPINSI
                                        LEFT JOIN REF_UNIT c
                                            ON c.id_unit = b.id_unit
                                    WHERE     a.KD_PROPINSI = SUBSTR ('".$nop."', 1, 2)
                                        AND a.KD_DATI2 = SUBSTR ('".$nop."', 3, 2)
                                        AND a.KD_KECAMATAN = SUBSTR ('".$nop."', 5, 3)
                                        AND a.KD_KELURAHAN = SUBSTR ('".$nop."', 8, 3)
                                        AND a.KD_BLOK = SUBSTR ('".$nop."', 11, 3)
                                        AND a.NO_URUT = SUBSTR ('".$nop."', 14, 4)
                                        AND a.KD_JNS_OP = SUBSTR ('".$nop."', 18, 1)");
        return $objekpajaknew[0];
    }

    public function set_alamat(Request $request){
        $nopd = $request->nop_objek;
        // $tahun_pbb = $request->tahun;
        $alamat = [];
        // if (!empty($nopd) && !empty($tahun_pbb)){
        //     $alamat = DB::table('VW_REF_SAL_SPPT_PBB')
        //     ->where('nop', $nopd)
        //     ->where('thn_pajak_sppt', $tahun_pbb)->first();
        //     if (empty($alamat)){
        //         $alamat = DB::table('VW_REF_SAL_SPPT_PBB')
        //         ->where('nop', $nopd)
        //         ->orderby('thn_pajak_sppt', 'desc')
        //         ->first();
        //     }
        $alamat = DB::connection('coretax')->select("SELECT a.*,
                                        b.NM_DATI2,
                                        b.NM_KECAMATAN,
                                        b.NM_KELURAHAN,
                                        b.ID_WIL,
                                        b.ID_UNIT,
                                        c.KOORDINAT
                                    FROM V_DAT_NJOP  a
                                        LEFT JOIN REF_WIL b
                                            ON     b.KD_KELURAHAN = a.KD_KELURAHAN
                                                AND b.KD_DATI2 = a.KD_DATI2
                                                AND b.KD_KECAMATAN = a.KD_KECAMATAN
                                                AND b.KD_PROPINSI = a.KD_PROPINSI
                                        LEFT JOIN REF_UNIT c
                                            ON c.id_unit = b.id_unit
                                    WHERE     a.KD_PROPINSI = SUBSTR ('".$nopd."', 1, 2)
                                        AND a.KD_DATI2 = SUBSTR ('".$nopd."', 3, 2)
                                        AND a.KD_KECAMATAN = SUBSTR ('".$nopd."', 5, 3)
                                        AND a.KD_KELURAHAN = SUBSTR ('".$nopd."', 8, 3)
                                        AND a.KD_BLOK = SUBSTR ('".$nopd."', 11, 3)
                                        AND a.NO_URUT = SUBSTR ('".$nopd."', 14, 4)
                                        AND a.KD_JNS_OP = SUBSTR ('".$nopd."', 18, 1)");

        $hasil = [];
        if ( !empty($alamat) ) {
            // $dati = DB::table('VW_REF_DATI2')->where('kd_dati2', $alamat->kd_dati2)->first();
            // $kecamatan = DB::table('VW_REF_KECAMATAN')->where('kd_dati2', $alamat->kd_dati2)->where('kd_kecamatan', $alamat->kd_kecamatan)->first();
            // $kelurahan = DB::table('VW_REF_KELURAHAN')->where('kd_dati2', $alamat->kd_dati2)->where('kd_kecamatan', $alamat->kd_kecamatan)->where('kd_kelurahan', $alamat->kd_kelurahan)->first();

            //  // $alamat = Alamat::select('jalan_op', 'blok_kav_no_op', 'rt_op', 'rw_op')->where('nop', $nopd)->first();
            // $hasil[0] = '<option value="'.$dati->kd_dati2.'" selected>'.$dati->nm_dati2.'</option>';
            // $hasil[1] = '<option value="'.$kecamatan->kd_kecamatan.'" selected>'.$kecamatan->nm_kecamatan.'</option>';
            // $hasil[2] = '<option value="'.$kelurahan->kd_kelurahan.'" selected>'.$kelurahan->nm_kelurahan.'</option>';

            foreach ($alamat as $alamat_encode) {
                $hasil[0] = '<option value="'.$alamat_encode->kd_dati2.' || '.$alamat_encode->nm_dati2.'" selected>'.$alamat_encode->nm_dati2.'</option>';
                $hasil[1] = '<option value="'.$alamat_encode->kd_kecamatan.' || '.$alamat_encode->nm_kecamatan.'" selected>'.$alamat_encode->nm_kecamatan.'</option>';
                $hasil[2] = '<option value="'.$alamat_encode->kd_kelurahan.' || '.$alamat_encode->nm_kelurahan.'" selected>'.$alamat_encode->nm_kelurahan.'</option>';
                $hasil[3] = $alamat_encode->jalan_op;
                $hasil[4] = $alamat_encode->rt_op;
                $hasil[5] = $alamat_encode->rw_op;
                $hasil[6] = $alamat_encode->blok_kav_no_op;
            }
        } else {
            $hasil[0] = '<option value="" selected>'.'--Pilih Kabupaten/Kota--'.'</option>';
            $hasil[1] = '<option value="" selected>'.'--Pilih Kecamatan--'.'</option>';
            $hasil[2] = '<option value="" selected>'.'--Pilih kelurahan--'.'</option>';
            $hasil[3] = '';
            $hasil[4] = '';
            $hasil[5] = '';
        }


        echo json_encode($hasil);
    }

    public function set_nopd(Request $request){
        $nopd = $request->nopd;
        $alamat = [];
        $alamat = DatObjek::where('nopd_new', $nopd)->first();

        $hasil = [];
        if ( !empty($alamat) ) {
            //milik nopd
            // $hasil[0] = '<option value="'.$kantorMutasi->kota.'" selected>'.$alamat->kota.'</option>';
            // $hasil[1] = '<option value="'.$alamat->kecamatan.'" selected>'.$alamat->kecamatan.'</option>';
            // $hasil[2] = '<option value="'.$alamat->kelurahan.'" selected>'.$alamat->kelurahan.'</option>';
            $hasil[3] = $alamat->jalan;
            $hasil[4] = $alamat->rt;
            $hasil[5] = $alamat->rw;
            $hasil[6] = $alamat->blok_no;
            $hasil[7] = $alamat->nama_op;
            $hasil[8] = $alamat->kawasan;
        } else {
            $hasil[0] = '<option value="" selected>'.'--Pilih Kabupaten/Kota--'.'</option>';
            $hasil[1] = '<option value="" selected>'.'--Pilih Kecamatan--'.'</option>';
            $hasil[2] = '<option value="" selected>'.'--Pilih kelurahan--'.'</option>';
            $hasil[3] = '';
            $hasil[4] = '';
            $hasil[5] = '';
            $hasil[7] = '';
            $hasil[8] = '';
        }

        echo json_encode($hasil);
    }

    public function get_nopel($x_unit_id,$x_jenis_pajak_id,$x_jenis_pelayanan_id)
    {
        $x_unit_id = $x_unit_id;
        $x_jenis_pajak_id = $x_jenis_pajak_id;
        $x_jenis_pelayanan_id = $x_jenis_pelayanan_id;

        $count_urut_nopel = DB::select("SELECT count(1) as con
        FROM TBL_REF_PERMOHONAN_NOPEL
        WHERE UNIT_ID = $x_unit_id and
        JENIS_PAJAK_ID = $x_jenis_pajak_id and
        JENIS_PELAYANAN_ID = $x_jenis_pelayanan_id and
        TAHUN_PELAYANAN = to_char(sysdate,'YY') and
        BULAN_PELAYANAN = to_char(sysdate,'MM') ");
        $hasil_count = $count_urut_nopel[0]->con;

        // dd($hasil_count);

        $aksi = '';

        if ($hasil_count <=0){
            $aksi = DB::statement(" INSERT INTO TBL_REF_PERMOHONAN_NOPEL(UNIT_ID, JENIS_PAJAK_ID, JENIS_PELAYANAN_ID, TAHUN_PELAYANAN, BULAN_PELAYANAN, NOURUT)
            VALUES ('$x_unit_id', $x_jenis_pajak_id, $x_jenis_pelayanan_id, to_char(sysdate,'YY'), to_char(sysdate,'MM'), 1)
            ");
        } else {
            $aksi = DB::statement(" UPDATE TBL_REF_PERMOHONAN_NOPEL
            SET NOURUT = NOURUT + 1
            WHERE UNIT_ID = $x_unit_id and
                    JENIS_PAJAK_ID = $x_jenis_pajak_id and
                    JENIS_PELAYANAN_ID = $x_jenis_pelayanan_id and
                    TAHUN_PELAYANAN = to_char(sysdate,'YY') and
                    BULAN_PELAYANAN = to_char(sysdate,'MM')
                    ");
            // $aksi='gagal';
        }

        // dd($aksi);

        if ($aksi=='true') {
            $nopel = DB::select(" SELECT lpad(UNIT_ID,4,'0') || lpad(JENIS_PAJAK_ID,2,'0') || lpad(JENIS_PELAYANAN_ID,2,'0') || lpad(TAHUN_PELAYANAN,2,'0') || lpad(BULAN_PELAYANAN,2,'0') || lpad(NOURUT,4,'0')
            as xNOPEL
            FROM TBL_REF_PERMOHONAN_NOPEL
                WHERE UNIT_ID = $x_unit_id and
                      JENIS_PAJAK_ID = $x_jenis_pajak_id and
                      JENIS_PELAYANAN_ID = $x_jenis_pelayanan_id and
                      TAHUN_PELAYANAN = to_char(sysdate,'YY') and
                      BULAN_PELAYANAN = to_char(sysdate,'MM')
                      ");
            // dd(count($nopel));
            if((count($nopel))==1){
                $nopel = $nopel[0]->xnopel;
                return $nopel;
            }else{
                session()->flash('error', "Nomor Pelayanan Ganda");
                return redirect('wp/pelayanan');
            }
        }else{
            session()->flash('error', "Gagal mendapatkan Nomor Pelayanan");
            return redirect('wp/pelayanan');
        }

    }

     public function details_pelayanan_sp2d($encryptedId)
    {
        $id_pelayanan = safelyDecryptId($encryptedId);
        $user = Auth::User();


        $dataMPelayanan  = DB::table('BPHTB_TBL_DAT_PELAYANAN')
                            ->join('BPHTB_TBL_DAT_PELAYANAN_DETAIL', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.ID_PELAYANAN', '=', 'BPHTB_TBL_DAT_PELAYANAN.ID_PELAYANAN')
                            ->join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.ID_NOPD', '=', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.ID_NOPD')
                            ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.ID_NPWPD', '=', 'BPHTB_TBL_DAT_OBJEK.ID_NPWPD')
                            ->join('BPHTB_TBL_DAT_SUBJEK_PRIBADI', 'BPHTB_TBL_DAT_SUBJEK_PRIBADI.ID_NPWPD', '=', 'BPHTB_TBL_DAT_SUBJEK.ID_NPWPD')
                            ->where('BPHTB_TBL_DAT_PELAYANAN.ID_PELAYANAN', $id_pelayanan)->first();

        if(empty($dataMPelayanan->id_npwpd_op)) {
            $dataMPelayanan  = DB::table('BPHTB_TBL_DAT_PELAYANAN')
                            ->join('BPHTB_TBL_DAT_PELAYANAN_DETAIL', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.ID_PELAYANAN', '=', 'BPHTB_TBL_DAT_PELAYANAN.ID_PELAYANAN')
                            ->join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.ID_NOPD', '=', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.ID_NOPD')
                            ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.ID_NPWPD', '=', 'BPHTB_TBL_DAT_OBJEK.ID_NPWPD')
                            ->join('BPHTB_TBL_DAT_SUBJEK_BADAN', 'BPHTB_TBL_DAT_SUBJEK_BADAN.ID_NPWPD', '=', 'BPHTB_TBL_DAT_SUBJEK.ID_NPWPD')
                            ->where('BPHTB_TBL_DAT_PELAYANAN.ID_PELAYANAN', $id_pelayanan)->first();
        }

        $slug = $this->slug;

        $checkNikNpwp = strlen($dataMPelayanan->npwpd_new);
        if($checkNikNpwp == 16){
            $showNik = true;
        } else{
            $showNik = false;
        }
        abort_if($dataMPelayanan->user_created != auth()->id(), 403);
        $global = $this->kodejenispajakref;

        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->where('id_jenis_pajak', $global)->get();

        $pelayanan = DatPelayanan::where('id_pelayanan', $id_pelayanan)->first();
        $id_jenis_pelayanan = $pelayanan->id_jenis_pelayanan;
        $PelayananMutasiSP2D = in_array($id_jenis_pelayanan, [5002, 6002, 7002, 3002, 10002]);

        //dd($dataMPelayanan);
        if($PelayananMutasiSP2D){
            $dataPelayananDetail = DatPelayananDetail::where('id_pelayanan', $pelayanan->id_pelayanan)->first();
            $dataSubjek = DatSubjek::where('id_npwpd', $dataPelayananDetail->id_npwpd)->first();
            $nik_npwp_kehakiman = $dataSubjek->npwpd_new;
        }
        else {
            $nik_npwp_kehakiman = $dataMPelayanan->npwpd_new;
        }

        if ($PelayananMutasiSP2D){
            $dataPendukung = DatPelayananLampiran::where('id_pelayanan', $pelayanan->id_pelayanan)->get();
        }
        else {
            $dataPendukung = DB::select("SELECT
                                A.ID_TEMPLATE_DOK_PEL,
                                A.LAMPIRAN_DOKUMEN,
                                A.NM_SUB_DETAIL,
                                A.URUT_PELAYANAN PERSYARATANID,
                                A.URUT_DOKUMEN,
                                A.KET_OPTIONAL,
                                '' LINK_DOKUMEN,
                                '' KETERANGAN_DOKUMEN,
                                A.FLAG_DOWNLOAD,
                                A.FILE_DOWNLOAD,
                                A.ID_JENIS_DOKUMEN,
                                D.ID_JNS_PELAYANAN, D.NM_PELAYANAN_DETAIL, E.ID_PELAYANAN, E.NO_PELAYANAN, F.*, SUBSTR(F.FILE_NAME, -4) AS EXT
                                FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A
                                JOIN REF_JENIS_PELAYANAN_NEW C ON C.URUT = A.URUT_PELAYANAN
                                JOIN REF_JENIS_PELAYANAN_DETAIL_NEW D ON D.URUT_DETAIL_PELAYANAN = A.URUT_DETAIL_PELAYANAN
                                JOIN BPHTB_TBL_DAT_PELAYANAN_LAMPIRAN F ON F.ID_TEMPLATE_DOK_PEL = A.ID_TEMPLATE_DOK_PEL
                                JOIN BPHTB_TBL_DAT_PELAYANAN E ON E.ID_PELAYANAN = F.ID_PELAYANAN
                                WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
                                AND C.URUT = A.URUT_PELAYANAN
                                AND D.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
                                AND A.URUT_DETAIL_PELAYANAN = D.URUT_DETAIL_PELAYANAN
                                AND C.ID_JNS_PAJAK = $global
                                AND C.URUT = 1
                                AND D.URUT_DETAIL_PELAYANAN = 0
                                AND F.ID_JENIS_DOKUMEN = A.ID_JENIS_DOKUMEN
                                AND E.ID_PELAYANAN = $id_pelayanan
                                AND F.ID_TEMPLATE_DOK_PEL = A.ID_TEMPLATE_DOK_PEL
                                ORDER BY  A.URUT_DOKUMEN");
        }
        if ($PelayananMutasiSP2D){
            $jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $global)->where('urut', 2)->orderBy('urut', 'asc')->get();
        }
        else {
            $jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $global)->where('urut', 1)->orderBy('urut', 'asc')->get();
        }

        $jenis_sub_pelayanan = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $jenis_pelayanan[0]['id_jns_pelayanan'])->where('status_aktif', 'Y')->orderBy('nm_pelayanan_detail', 'asc')->get();
        $dataPelayananDetail = DatPelayananDetail::where('id_pelayanan', $id_pelayanan)->first();
        $dataObjekSP2D = DatObjek::where('id_nopd', $dataPelayananDetail->id_nopd)->first();
        if (!empty($dataPendukung)) {
            $ext = substr($dataPendukung[0]->file_name, -4);
        }

        return view('wp.global.details_pelayanan_sp2d', compact('showNik', 'dataMPelayanan','jenisPajak','jenis_pelayanan', 'dataPendukung','jenis_sub_pelayanan', 'nik_npwp_kehakiman', 'global', 'slug', 'PelayananMutasiSP2D', 'pelayanan', 'dataObjekSP2D', 'ext'));
    }

    public function edit_pelayanan_sp2d($encryptedId)
    {
        $id_pelayanan = safelyDecryptId($encryptedId);
        $user = Auth::User();

        $dataMPelayanan  = DB::table('BPHTB_TBL_DAT_PELAYANAN')
                            ->join('BPHTB_TBL_DAT_PELAYANAN_DETAIL', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.ID_PELAYANAN', '=', 'BPHTB_TBL_DAT_PELAYANAN.ID_PELAYANAN')
                            ->join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.ID_NOPD', '=', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.ID_NOPD')
                            ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.ID_NPWPD', '=', 'BPHTB_TBL_DAT_OBJEK.ID_NPWPD')
                            ->join('BPHTB_TBL_DAT_SUBJEK_PRIBADI', 'BPHTB_TBL_DAT_SUBJEK_PRIBADI.ID_NPWPD', '=', 'BPHTB_TBL_DAT_SUBJEK.ID_NPWPD')
                            ->where('BPHTB_TBL_DAT_PELAYANAN.ID_PELAYANAN', $id_pelayanan)->first();

        if(empty($dataMPelayanan->id_npwpd_op)) {
            $dataMPelayanan  = DB::table('BPHTB_TBL_DAT_PELAYANAN')
                            ->join('BPHTB_TBL_DAT_PELAYANAN_DETAIL', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.ID_PELAYANAN', '=', 'BPHTB_TBL_DAT_PELAYANAN.ID_PELAYANAN')
                            ->join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.ID_NOPD', '=', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.ID_NOPD')
                            ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.ID_NPWPD', '=', 'BPHTB_TBL_DAT_OBJEK.ID_NPWPD')
                            ->join('BPHTB_TBL_DAT_SUBJEK_BADAN', 'BPHTB_TBL_DAT_SUBJEK_BADAN.ID_NPWPD', '=', 'BPHTB_TBL_DAT_SUBJEK.ID_NPWPD')
                            ->where('BPHTB_TBL_DAT_PELAYANAN.ID_PELAYANAN', $id_pelayanan)->first();
        }

        $slug = $this->slug;

        $checkNikNpwp = strlen($dataMPelayanan->npwpd_new);
        if($checkNikNpwp == 16){
            $showNik = true;
        } else{
            $showNik = false;
        }
        abort_if($dataMPelayanan->user_created != auth()->id(), 403);
        $global = $this->kodejenispajakref;

        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->where('id_jenis_pajak', $global)->get();

        $pelayanan = DatPelayanan::where('id_pelayanan', $id_pelayanan)->first();
        $id_jenis_pelayanan = $pelayanan->id_jenis_pelayanan;
        $PelayananMutasiSP2D = in_array($id_jenis_pelayanan, [5002, 6002, 7002, 3002, 10002]);

        if($PelayananMutasiSP2D){
            $dataPelayananDetail = DatPelayananDetail::where('id_pelayanan', $pelayanan->id_pelayanan)->first();
            $dataSubjek = DatSubjek::where('id_npwpd', $dataPelayananDetail->id_npwpd)->first();
            $nik_npwp_kehakiman = $dataSubjek->npwpd_new;
        }
        else {
            $nik_npwp_kehakiman = $dataMPelayanan->npwpd_new;
        }

        if ($PelayananMutasiSP2D){
            $dataPendukung = DatPelayananLampiran::where('id_pelayanan', $pelayanan->id_pelayanan)->get();
        }
        else {
            $dataPendukung = DB::select("SELECT
                                A.ID_TEMPLATE_DOK_PEL,
                                A.LAMPIRAN_DOKUMEN,
                                A.NM_SUB_DETAIL,
                                A.URUT_PELAYANAN PERSYARATANID,
                                A.URUT_DOKUMEN,
                                A.KET_OPTIONAL,
                                '' LINK_DOKUMEN,
                                '' KETERANGAN_DOKUMEN,
                                A.FLAG_DOWNLOAD,
                                A.FILE_DOWNLOAD,
                                A.ID_JENIS_DOKUMEN,
                                D.ID_JNS_PELAYANAN, D.NM_PELAYANAN_DETAIL, E.ID_PELAYANAN, E.NO_PELAYANAN, F.*, SUBSTR(F.FILE_NAME, -4) AS EXT
                                FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A
                                JOIN REF_JENIS_PELAYANAN_NEW C ON C.URUT = A.URUT_PELAYANAN
                                JOIN REF_JENIS_PELAYANAN_DETAIL_NEW D ON D.URUT_DETAIL_PELAYANAN = A.URUT_DETAIL_PELAYANAN
                                JOIN BPHTB_TBL_DAT_PELAYANAN_LAMPIRAN F ON F.ID_TEMPLATE_DOK_PEL = A.ID_TEMPLATE_DOK_PEL
                                JOIN BPHTB_TBL_DAT_PELAYANAN E ON E.ID_PELAYANAN = F.ID_PELAYANAN
                                WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
                                AND C.URUT = A.URUT_PELAYANAN
                                AND D.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
                                AND A.URUT_DETAIL_PELAYANAN = D.URUT_DETAIL_PELAYANAN
                                AND C.ID_JNS_PAJAK = $global
                                AND C.URUT = 1
                                AND D.URUT_DETAIL_PELAYANAN = 0
                                AND F.ID_JENIS_DOKUMEN = A.ID_JENIS_DOKUMEN
                                AND E.ID_PELAYANAN = $id_pelayanan
                                AND F.ID_TEMPLATE_DOK_PEL = A.ID_TEMPLATE_DOK_PEL
                                ORDER BY  A.URUT_DOKUMEN");
        }
        if ($PelayananMutasiSP2D){
            $jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $global)->where('urut', 2)->orderBy('urut', 'asc')->get();
        }
        else {
            $jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $global)->where('urut', 1)->orderBy('urut', 'asc')->get();
        }

        $jenis_sub_pelayanan = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $jenis_pelayanan[0]['id_jns_pelayanan'])->where('status_aktif', 'Y')->orderBy('nm_pelayanan_detail', 'asc')->get();
        $dataPelayananDetail = DatPelayananDetail::where('id_pelayanan', $id_pelayanan)->first();
        $dataObjekSP2D = DatObjek::where('id_nopd', $dataPelayananDetail->id_nopd)->first();
        if(!empty($dataPendukung)) {
            $ext = substr($dataPendukung[0]->file_name, -4);
        }

        $ref_dati2 = RefDati2::select('kd_propinsi','kd_dati2', 'nm_dati2')->where('nm_dati2', $dataMPelayanan->kota)->orderBy('nm_dati2', 'asc')->first();
        $ref_kecamatan = RefKecamatan::select('kd_kecamatan', 'nm_kecamatan')->where('nm_kecamatan', $dataMPelayanan->kecamatan)->orderBy('nm_kecamatan', 'asc')->first();
        $ref_kelurahan = RefKelurahan::select('kd_kelurahan', 'nm_kelurahan')->where('nm_kelurahan', $dataMPelayanan->kelurahan)->orderBy('nm_kelurahan', 'asc')->first();

        return view('wp.global.edit_pelayanan_sp2d', compact('showNik', 'dataMPelayanan','jenisPajak','jenis_pelayanan', 'dataPendukung','jenis_sub_pelayanan', 'nik_npwp_kehakiman', 'global', 'slug', 'PelayananMutasiSP2D', 'pelayanan', 'dataObjekSP2D', 'ext', 'ref_dati2', 'ref_kecamatan', 'ref_kelurahan'));
    }

    public function update_pelayanan_sp2d(Request $request)
    {
        $user = auth()->user();
        $slug = $this->slug;

        $datapajak = explode('|',$request->pelayanansubid);
        $urut_detail_pelayanan = intval($datapajak[1]);
        $jenis_pajak_id = intval($datapajak[2]);
        $urut_jns_pelayanan = intval($datapajak[3]);
        $global = $this->kodejenispajakref;

        $jsonSpop = "{}";
        $jsonNib = "{}";
        $nopel = "";
        $nopd = "";
        $dokSpopOcr = false;
        $dokNibOcr = false;

        try{
            \DB::connection('coretax')->beginTransaction();

            $nopd = $request->nopd;

            $dataMPelayanan  = DB::table('BPHTB_TBL_DAT_PELAYANAN')
                            ->join('BPHTB_TBL_DAT_PELAYANAN_DETAIL', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.ID_PELAYANAN', '=', 'BPHTB_TBL_DAT_PELAYANAN.ID_PELAYANAN')
                            ->join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.ID_NOPD', '=', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.ID_NOPD')
                            ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.ID_NPWPD', '=', 'BPHTB_TBL_DAT_OBJEK.ID_NPWPD')
                            ->join('BPHTB_TBL_DAT_SUBJEK_PRIBADI', 'BPHTB_TBL_DAT_SUBJEK_PRIBADI.ID_NPWPD', '=', 'BPHTB_TBL_DAT_SUBJEK.ID_NPWPD')
                            ->where('BPHTB_TBL_DAT_PELAYANAN.ID_PELAYANAN', $request->id_pelayanan)->first();

            if(empty($dataMPelayanan->id_npwpd_op)) {
                $dataMPelayanan  = DB::table('BPHTB_TBL_DAT_PELAYANAN')
                                ->join('BPHTB_TBL_DAT_PELAYANAN_DETAIL', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.ID_PELAYANAN', '=', 'BPHTB_TBL_DAT_PELAYANAN.ID_PELAYANAN')
                                ->join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.ID_NOPD', '=', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.ID_NOPD')
                                ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.ID_NPWPD', '=', 'BPHTB_TBL_DAT_OBJEK.ID_NPWPD')
                                ->join('BPHTB_TBL_DAT_SUBJEK_BADAN', 'BPHTB_TBL_DAT_SUBJEK_BADAN.ID_NPWPD', '=', 'BPHTB_TBL_DAT_SUBJEK.ID_NPWPD')
                                ->where('BPHTB_TBL_DAT_PELAYANAN.ID_PELAYANAN', $request->id_pelayanan)->first();
            }

            $DatObjek = DatObjek::where('id_nopd', $dataMPelayanan->id_nopd)->update([
                                "nama_op" => $request->nama_op,
                                "alamat_op" => $request->jalan,
                                "kawasan" => $request->kawasan,
                                "blok_no" => $request->blok_objek,
                                "rt" => $request->rtwp,
                                "rw" => $request->rwwp,
                            ]);

            $DatPelayanan = DatPelayanan::where('id_pelayanan', $request->id_pelayanan)->update([
                                "id_status" => 90025001
                            ]);

            $dataNopel  = DatPelayanan::where('id_pelayanan', $request->id_pelayanan)->first();
            $nopel = $dataNopel->no_pelayanan;

            //HCP
            $folder = $dataMPelayanan->npwpd_new.'depepe';
            $nik_npwp_kehakiman = $dataMPelayanan->npwpd_new;

            $jenis_pajak_id = $global;
            $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
            $destination = $pajakonlinefiles.'/'.$folder;
            $id_nopd = $dataMPelayanan->id_nopd;
            $tgl_rekam = date('Y-m-d H:i:s');
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);

            $dokpel = DB::select("SELECT
                A.ID_TEMPLATE_DOK_PEL,
                A.LAMPIRAN_DOKUMEN,
                A.NM_SUB_DETAIL,
                A.URUT_PELAYANAN PERSYARATANID,
                A.URUT_DOKUMEN,
                A.KET_OPTIONAL,
                '' LINK_DOKUMEN,
                '' KETERANGAN_DOKUMEN,
                A.FLAG_DOWNLOAD,
                A.FILE_DOWNLOAD,
                A.ID_JENIS_DOKUMEN,
                D.ID_JNS_PELAYANAN, D.NM_PELAYANAN_DETAIL
                FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A,
                REF_JENIS_PELAYANAN_NEW C,
                REF_JENIS_PELAYANAN_DETAIL_NEW D
                WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
                AND C.URUT = A.URUT_PELAYANAN
                AND D.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
                AND A.URUT_DETAIL_PELAYANAN = D.URUT_DETAIL_PELAYANAN
                AND C.ID_JNS_PAJAK = $global
                AND C.URUT = $urut_jns_pelayanan
                AND D.URUT_DETAIL_PELAYANAN = $urut_detail_pelayanan
                ORDER BY  A.URUT_DOKUMEN ");

            foreach ($dokpel as $dok) {
                if ($request->hasFile('imagedokumenpendukung'.$dok->id_template_dok_pel)) {
                    $dokumen = $request->file('imagedokumenpendukung'.$dok->id_template_dok_pel);
                    $id_jenis_dokumen = $dok->id_jenis_dokumen;
                    $filedok = str_replace(' ', '_', $dok->lampiran_dokumen . $dok->nm_sub_detail);
                    $filedok = substr($filedok, 0, 100);
                    $filedok = str_replace('%', '', $filedok);
                    $dataOld = DatPelayananLampiran::where('id_pelayanan', $dataMPelayanan->id_pelayanan)->where('id_jenis_dokumen', $id_jenis_dokumen)->first();
                    if(!empty($dataOld)) {
                        $oldFileName = $dataOld->file_name;
                        $hcp->deleteHCPFileSP2D($nik_npwp_kehakiman.'depepe', $oldFileName);
                    }
                    $file_name = $id_nopd.'_'.str_replace('/', '', $filedok).'_'.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    $path_dokumen = $destination.'/'.$jenis_pajak_id.'/'.$file_name;

                    if ($dokumen->isValid()) {
                        if (!config('bprd.hcp_upload')) {
                            $dokumen->move($destination, $file_name);
                            $upload = true;
                        } else {
                            // HCP upload
                            $hcp->uploadHCPFileNewPPAT($dokumen, $file_name, $nik_npwp_kehakiman, $jenis_pajak_id);
                            $upload = true;
                        }
                        if($dok->ket_optional == 1){
                            $flag_upload = 'Y';
                        }else{
                            $flag_upload = 'N';
                        }

                        //$idDocSpops = ['50100010', '60100010', '70100010', '100100010', '30100010'];
                        //$idDocSpops = env('SPOP_SP2D_IDDOC','');
                        $idDocSpops = explode(",",env('SPOP_SP2D_IDDOC',''));
                        if (in_array($dok->id_template_dok_pel, $idDocSpops)) {
                            $pdfContent = file_get_contents($dokumen->getRealPath());
                            $base64 = base64_encode($pdfContent);
                            $jsonSpop = constructPayloadOcr(
                                $nopd, $nopel,
                                '',
                                $dok->id_template_dok_pel, '', $base64, ''
                            );
                            $dokSpopOcr = true;
                        }

                        //$idDocNib = env('NIB_SP2D_IDDOC','');
                        $idDocNib = explode(",",env('NIB_SP2D_IDDOC',''));
                        if (in_array($dok->id_template_dok_pel, $idDocNib)) {
                            $pdfContent = file_get_contents($dokumen->getRealPath());
                            $base64 = base64_encode($pdfContent);
                            $jsonNib = constructPayloadOcr(
                                $nopd, $nopel,
                                '',
                                $dok->id_template_dok_pel, '', $base64, ''
                            );
                            $dokNibOcr = true;
                        }
                        $datPelLampiran = DB::select("SELECT
                                    A.ID_TEMPLATE_DOK_PEL DOKUMENID,
                                    A.LAMPIRAN_DOKUMEN|| ' ' || nm_sub_detail DOKUMEN,
                                    A.URUT_PELAYANAN PERSYARATANID,
                                    A.URUT_DOKUMEN,
                                    A.KET_OPTIONAL MANDATORY,
                                    '' LINK_DOKUMEN,
                                    '' KETERANGAN_DOKUMEN,
                                    A.FLAG_DOWNLOAD,
                                    A.FILE_DOWNLOAD,
                                    A.ID_JENIS_DOKUMEN,
                                    D.ID_JNS_PELAYANAN, D.NM_PELAYANAN_DETAIL, F.*, SUBSTR(F.FILE_NAME, -4) AS EXT
                                    FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A
                                    JOIN REF_JENIS_PELAYANAN_NEW C ON C.URUT = A.URUT_PELAYANAN
                                    JOIN REF_JENIS_PELAYANAN_DETAIL_NEW D ON D.URUT_DETAIL_PELAYANAN = A.URUT_DETAIL_PELAYANAN
                                    LEFT JOIN BPHTB_TBL_DAT_PELAYANAN_LAMPIRAN F
                                        ON F.ID_TEMPLATE_DOK_PEL = A.ID_TEMPLATE_DOK_PEL
                                        AND F.ID_JENIS_DOKUMEN = A.ID_JENIS_DOKUMEN
                                        AND F.ID_PELAYANAN = $dataMPelayanan->id_pelayanan
                                    WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
                                    AND C.URUT = A.URUT_PELAYANAN
                                    AND D.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
                                    AND A.URUT_DETAIL_PELAYANAN = D.URUT_DETAIL_PELAYANAN
                                    AND C.ID_JNS_PAJAK = $global
                                    AND C.URUT = 1
                                    AND D.URUT_DETAIL_PELAYANAN = 0
                                    ORDER BY  A.URUT_DOKUMEN");

                        foreach ($datPelLampiran as $dok_pel) {
                            if(!empty($dok_pel->id_pelayanan_lampiran)) {
                                $success = DB::connection('coretax')->update("UPDATE DAT_PELAYANAN_LAMPIRAN
                                SET path_file = ?, file_name = ?
                                WHERE id_pelayanan = ?
                                AND id_jenis_dokumen
                                IN (".$id_jenis_dokumen.")", [$path_dokumen, $file_name, $dataMPelayanan->id_pelayanan]);
                            } else {
                                $success1 = DB::connection('coretax')->insert("INSERT INTO DAT_PELAYANAN_LAMPIRAN
                                (id_pelayanan_detail, id_pelayanan, id_jenis_dokumen, no_pelayanan, path_file, file_name, nip_petugas, id_template_dok_pel, flag_upload, status_penelitian_formil)
                                SELECT ?, ?, ?, ?, ?, ?, ?, ?, ?, ? FROM DUAL
                                WHERE NOT EXISTS (SELECT * FROM DAT_PELAYANAN_LAMPIRAN WHERE id_pelayanan = ? AND id_jenis_dokumen = ?)",
                                [$dataMPelayanan->id_pelayanan_detail, $dataMPelayanan->id_pelayanan, $id_jenis_dokumen, $dataMPelayanan->no_pelayanan, $path_dokumen, $file_name, 'PajakOnline', $dok->id_template_dok_pel, $flag_upload, 'N', $dataMPelayanan->id_pelayanan, $id_jenis_dokumen]);
                            }
                        }
                    }
                } else {
                    $success = true;
                    $success1 = true;
                }
            }
            if ($success || $success1){
                \DB::connection('coretax')->commit();
                session()->flash('success', 'Data berhasil diedit.');

                try {
                    if ($dokSpopOcr) {
                        hitOcrSp2d($jsonSpop);
                    }

                    if ($dokNibOcr) {
                        hitOcrSp2d($jsonNib);
                    }

                } catch (\Exception $e) {
                    Log::info('Gagal Proses OCR SP2D');
                    Log::info($e->getMessage());
                }
                return redirect('wp/'.$slug.'/index_sp2d');
            } else {
                \DB::connection('coretax')->rollBack();
                session()->flash('error', 'Data gagal diedit.');
                return redirect('wp/'.$slug.'/index_sp2d')->withErrors(["Data gagal diedit."]);
            }
        }catch(\Exception $ex){
            Log::info($ex->getMessage());
            session()->flash('error', 'Data gagal diedit.');
            return redirect('wp/'.$slug.'/index_sp2d')->withErrors(["Data gagal diedit."]);
        }
    }

    public function downloadMutasi($filenames, $nik_npwp_kehakiman, $id_jenis_pajak)
    {
        $global = $this->kodejenispajakref;
        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);
        return $hcp->getHCPFileNewPPAT($filenames, $nik_npwp_kehakiman , $id_jenis_pajak, $global);
    }

    public function cetak_tanda_terima($id_pel_detail)
    {
        $datdok = DokumenPendukungCoreTax::whereRaw("id_pelayanan_detail=$id_pel_detail AND ID_JENIS_DOKUMEN= '90035118'")->orderBy('id_dokumen', 'DESC')->first();

        if(empty($datdok)) {
            abort(404);
        }

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.coretax.api_url'),
            'username' => config('bprd.hcp.coretax.api_username'),
            'password' => config('bprd.hcp.coretax.api_password'),
            'path' => config('bprd.hcp.coretax.api_path'),
            'auth' => config('bprd.hcp.coretax.api_auth')
        ]);

        $hcpShow = $hcp->showFile($datdok->file_name,$datdok->path_dokumen);
        if (is_array($hcpShow)) {
            session()->flash('error', 'Gagal Cetak Tanda Terima.');
            return $hcpShow;
        } else {

            return $hcpShow;
        }
    }

    public function cetak_surat_pengukuhan($id_pel_detail)
    {
        $datdok = DokumenPendukungCoreTax::whereRaw("id_pelayanan_detail=$id_pel_detail AND ID_JENIS_DOKUMEN= '90035147'")->orderBy('id_dokumen', 'DESC')->first();

        if(empty($datdok)) {
            abort(404);
        }

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.coretax.api_url'),
            'username' => config('bprd.hcp.coretax.api_username'),
            'password' => config('bprd.hcp.coretax.api_password'),
            'path' => config('bprd.hcp.coretax.api_path'),
            'auth' => config('bprd.hcp.coretax.api_auth')
        ]);

        $hcpShow = $hcp->showFile($datdok->file_name,$datdok->path_dokumen);
        if (is_array($hcpShow)) {
            session()->flash('error', 'Gagal Cetak Surat Pengukuhan.');
            return $hcpShow;
        } else {

            return $hcpShow;
        }
    }

    public function cetak_nopd($id_pel_detail)
    {
        $dataPelayananDetail = DatPelayananDetail::whereRaw("id_pelayanan_detail=$id_pel_detail")->first();
        $id_jenis_pelayanan = $dataPelayananDetail->id_jenis_pelayanan;
        $PelayananMutasiSP2D = in_array($id_jenis_pelayanan, [5002, 6002, 7002, 3002, 10002]);
        if ($PelayananMutasiSP2D){
            //jika dia mutasi perubahan npwpd sp2d
            $datdok = DokumenPendukungCoreTax::whereRaw("id_pelayanan_detail=$id_pel_detail AND ID_JENIS_DOKUMEN= '90035143'")->orderBy('id_dokumen', 'DESC')->first();
        }
        else {
            $datdok = DokumenPendukungCoreTax::whereRaw("id_pelayanan_detail=$id_pel_detail AND ID_JENIS_DOKUMEN= '90026009' AND SUBSTR(file_name, INSTR(file_name, '_NOPD_') + 1, 4) = 'NOPD'")->orderBy('id_dokumen', 'DESC')->first();
        }

        if(empty($datdok)) {
            abort(404);
        }

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.coretax.api_url'),
            'username' => config('bprd.hcp.coretax.api_username'),
            'password' => config('bprd.hcp.coretax.api_password'),
            'path' => config('bprd.hcp.coretax.api_path'),
            'auth' => config('bprd.hcp.coretax.api_auth')
        ]);

        $hcpShow = $hcp->showFile($datdok->file_name,$datdok->path_dokumen);
        if (is_array($hcpShow)) {
            session()->flash('error', 'Gagal Cetak NOPD.');
            return $hcpShow;
        } else {

            return $hcpShow;
        }
    }

    public function cetak_npwpd($id_pel_detail)
    {
        $datdok = DokumenPendukungCoreTax::whereRaw("id_pelayanan_detail=$id_pel_detail AND ID_JENIS_DOKUMEN= '90026009' AND SUBSTR(file_name, INSTR(file_name, '_NPWPD_') + 1, 5) = 'NPWPD'")->orderBy('id_dokumen', 'DESC')->first();

        if(empty($datdok)) {
            abort(404);
        }

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.coretax.api_url'),
            'username' => config('bprd.hcp.coretax.api_username'),
            'password' => config('bprd.hcp.coretax.api_password'),
            'path' => config('bprd.hcp.coretax.api_path'),
            'auth' => config('bprd.hcp.coretax.api_auth')
        ]);

        $hcpShow = $hcp->showFile($datdok->file_name,$datdok->path_dokumen);
        if (is_array($hcpShow)) {
            session()->flash('error', 'Gagal Cetak NPWPD.');
            return $hcpShow;
        } else {

            return $hcpShow;
        }
    }

    public function download_dokumen_sp2d($filenames, $nik_npwp_kehakiman, $id_jenis_pajak) {
        $filename = str_replace('+', '/', $filenames);
        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);
        return $hcp->getHCPFileNewPPAT($filename, $nik_npwp_kehakiman, $id_jenis_pajak);
    }

    public function get_jenis_dokumen_sp2d($pelayanan_id, $id_pelayanan) {
        try {
            $id_pelayanan = $id_pelayanan;
            $global = $this->kodejenispajakref;
            $data = explode('|',$pelayanan_id);
            $id_jns_pelayanan = intval($data[0]);
            $urut_detail_pelayanan = intval($data[1]);
            $id_jns_pajak = intval($data[2]);
            $urut_jns_pelayanan = intval($data[3]);

            $pendukungs = DB::select("SELECT
                                    A.ID_TEMPLATE_DOK_PEL DOKUMENID,
                                    A.LAMPIRAN_DOKUMEN|| ' ' || nm_sub_detail DOKUMEN,
                                    A.URUT_PELAYANAN PERSYARATANID,
                                    A.URUT_DOKUMEN,
                                    A.KET_OPTIONAL MANDATORY,
                                    '' LINK_DOKUMEN,
                                    '' KETERANGAN_DOKUMEN,
                                    A.FLAG_DOWNLOAD,
                                    A.FILE_DOWNLOAD,
                                    A.ID_JENIS_DOKUMEN,
                                    D.ID_JNS_PELAYANAN, D.NM_PELAYANAN_DETAIL, F.*, SUBSTR(F.FILE_NAME, -4) AS EXT
                                    FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A
                                    JOIN REF_JENIS_PELAYANAN_NEW C ON C.URUT = A.URUT_PELAYANAN
                                    JOIN REF_JENIS_PELAYANAN_DETAIL_NEW D ON D.URUT_DETAIL_PELAYANAN = A.URUT_DETAIL_PELAYANAN
                                    LEFT JOIN BPHTB_TBL_DAT_PELAYANAN_LAMPIRAN F
                                        ON F.ID_TEMPLATE_DOK_PEL = A.ID_TEMPLATE_DOK_PEL
                                        AND F.ID_JENIS_DOKUMEN = A.ID_JENIS_DOKUMEN
                                        AND F.ID_PELAYANAN = $id_pelayanan
                                    WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
                                    AND C.URUT = A.URUT_PELAYANAN
                                    AND D.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
                                    AND A.URUT_DETAIL_PELAYANAN = D.URUT_DETAIL_PELAYANAN
                                    AND C.ID_JNS_PAJAK = $global
                                    AND C.URUT = 1
                                    AND D.URUT_DETAIL_PELAYANAN = 0
                                    ORDER BY  A.URUT_DOKUMEN");
            // get last submitted Pelayanan
            $user = Auth::User();
            $dataMPelayanan  = MPermohonanPelayanan::where('m_user_id', $user->userid) //$user->userid
            ->where('id_jenis_pajak', $id_jns_pajak)
            ->where('id_jenis_pelayanan', $id_jns_pelayanan)
            ->orderBy('tgl_permohonan', 'desc')
            ->first();
            // get last data pendukung

            if (!empty($dataMPelayanan)) {
                $no_pelayanan = $dataMPelayanan->no_pelayanan;
            } else {
                $no_pelayanan = 0;
            }
            $prevDataPendukung = NULL;
            if ($dataMPelayanan !== NULL) {
                $prevDataPendukung = DB::select("
                SELECT
                A.ID_TEMPLATE_DOK_PEL DOKUMENID,
                A.LAMPIRAN_DOKUMEN DOKUMEN,
                A.URUT_PELAYANAN PERSYARATANID,
                A.URUT_DOKUMEN,
                A.KET_OPTIONAL MANDATORY,
                '' LINK_DOKUMEN,
                '' KETERANGAN_DOKUMEN,
                $id_jns_pajak  ID_JENIS_PELAYANAN,
                B.PATH_FILE,
                B.NAMA_FILE LAMPIRAN_DOKUMEN,
                B.FILETYPE
                FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A, REF_JENIS_PELAYANAN_NEW C
                ,TBL_D_PERMOHONAN_PELAYANAN B, TBL_M_PERMOHONAN_PELAYANAN D
                , REF_JENIS_PELAYANAN_DETAIL_NEW E
                WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
                AND C.URUT = A.URUT_PELAYANAN
                AND B.ID_TEMPLATE_DOK_PEL = A.ID_TEMPLATE_DOK_PEL
                AND C.ID_JNS_PAJAK = B.ID_JENIS_PAJAK
                AND C.URUT = B.URUT_PELAYANAN
                AND D.M_PERMOHONAN_ID = B.M_PERMOHONAN_ID
                AND E.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
                AND B.M_PERMOHONAN_ID = $dataMPelayanan->m_permohonan_id
                AND C.ID_JNS_PAJAK = $id_jns_pajak
                AND C.URUT = $urut_jns_pelayanan
                AND E.URUT_DETAIL_PELAYANAN = $urut_detail_pelayanan
                ORDER BY A.KET_OPTIONAL ASC"
                );
            }
            $data = [
                'pendukung' => $pendukungs,
                'prevDataPendukung' => $prevDataPendukung,
                'prevNoPermohonan' => $no_pelayanan,
                'noUser' => $user->nik_npwp_nokehakiman
            ];
            echo json_encode($data);
        } catch(Execption $e) {
            echo json_encode($e);
        }
    }

    public function get_jenis_dokumen_sp2d_insert($pelayanan_id) {
        try {
            $data = explode('|',$pelayanan_id);
            $id_jns_pelayanan = intval($data[0]);
            $urut_detail_pelayanan = intval($data[1]);
            $id_jns_pajak = intval($data[2]);
            $urut_jns_pelayanan = intval($data[3]);


            $pendukungs = DB::select("SELECT
            A.ID_TEMPLATE_DOK_PEL DOKUMENID,
            A.LAMPIRAN_DOKUMEN|| ' ' || nm_sub_detail DOKUMEN,
            A.URUT_PELAYANAN PERSYARATANID,
            A.URUT_DOKUMEN,
            A.KET_OPTIONAL MANDATORY,
            '' LINK_DOKUMEN,
            '' KETERANGAN_DOKUMEN,
            A.FLAG_DOWNLOAD,
            A.FILE_DOWNLOAD,
             D.ID_JNS_PELAYANAN, D.NM_PELAYANAN_DETAIL
            FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A,
            REF_JENIS_PELAYANAN_NEW C,
            REF_JENIS_PELAYANAN_DETAIL_NEW D
            WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
            AND C.URUT = A.URUT_PELAYANAN
            AND D.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
            AND A.URUT_DETAIL_PELAYANAN = D.URUT_DETAIL_PELAYANAN
            AND C.ID_JNS_PAJAK = $id_jns_pajak
            AND C.URUT = $urut_jns_pelayanan
            AND D.URUT_DETAIL_PELAYANAN = $urut_detail_pelayanan
            ORDER BY  A.KET_OPTIONAL ASC");

            // get last submitted Pelayanan
            $user = Auth::User();
            $dataMPelayanan  = MPermohonanPelayanan::where('m_user_id', $user->userid) //$user->userid
            ->where('id_jenis_pajak', $id_jns_pajak)
            ->where('id_jenis_pelayanan', $id_jns_pelayanan)
            ->orderBy('tgl_permohonan', 'desc')
            ->first();
            // get last data pendukung

            if (!empty($dataMPelayanan)) {
                $no_pelayanan = $dataMPelayanan->no_pelayanan;
            } else {
                $no_pelayanan = 0;
            }
            $prevDataPendukung = NULL;
            if ($dataMPelayanan !== NULL) {
                $prevDataPendukung = DB::select("
                SELECT
                A.ID_TEMPLATE_DOK_PEL DOKUMENID,
                A.LAMPIRAN_DOKUMEN DOKUMEN,
                A.URUT_PELAYANAN PERSYARATANID,
                A.URUT_DOKUMEN,
                A.KET_OPTIONAL MANDATORY,
                '' LINK_DOKUMEN,
                '' KETERANGAN_DOKUMEN,
                $id_jns_pajak  ID_JENIS_PELAYANAN,
                B.PATH_FILE,
                B.NAMA_FILE LAMPIRAN_DOKUMEN,
                B.FILETYPE
                FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A, REF_JENIS_PELAYANAN_NEW C
                ,TBL_D_PERMOHONAN_PELAYANAN B, TBL_M_PERMOHONAN_PELAYANAN D
                , REF_JENIS_PELAYANAN_DETAIL_NEW E
                WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
                AND C.URUT = A.URUT_PELAYANAN
                AND B.ID_TEMPLATE_DOK_PEL = A.ID_TEMPLATE_DOK_PEL
                AND C.ID_JNS_PAJAK = B.ID_JENIS_PAJAK
                AND C.URUT = B.URUT_PELAYANAN
                AND D.M_PERMOHONAN_ID = B.M_PERMOHONAN_ID
                AND E.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
                AND B.M_PERMOHONAN_ID = $dataMPelayanan->m_permohonan_id
                AND C.ID_JNS_PAJAK = $id_jns_pajak
                AND C.URUT = $urut_jns_pelayanan
                AND E.URUT_DETAIL_PELAYANAN = $urut_detail_pelayanan
                ORDER BY A.KET_OPTIONAL ASC"
                );
            }
            $data = [
                'pendukung' => $pendukungs,
                'prevDataPendukung' => $prevDataPendukung,
                'prevNoPermohonan' => $no_pelayanan,
                'noUser' => $user->nik_npwp_nokehakiman
            ];
            echo json_encode($data);
        } catch(Execption $e) {
            echo json_encode($e);
        }
    }


    public function download_template_spop($fileName) {
        return response()->download(
            public_path('documents/'.$fileName)
        );
    }
    public function message_petugas(Request $request)
    {
        $data = DB::connection('coretax')->table('dat_pelayanan')->where('id_pelayanan', $request->id)->first();
        return json_encode($data);
    }
}
