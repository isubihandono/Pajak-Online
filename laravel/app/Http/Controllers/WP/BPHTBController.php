<?php

namespace App\Http\Controllers\wp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Model\BPHTB;
use App\Model\PPAT;
use App\Model\BPHTBHistory;
use App\Model\DokumenPendukung;
use App\Model\StatusBPHTB;
use App\Model\PajakUser;
use App\Model\CaraBayar;
use App\Model\MBayarPajak;
use App\Model\DBayarPajak;
use App\Model\MBayarPajakHistory;
use App\Model\DBayarPajakHistory;
use App\Model\PembayaranKodeBayar;
use App\Model\MDokumen;
use App\Model\Kantor;

use App\Mail\BPHTBInvoice;
use App\Mail\BPHTBOTP;
use App\Model\Thread;
use Auth;
use Mail;
use PDF;
use DB;

class BPHTBController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:web');
    }

    public function index()
    {
        $user = Auth::User();
        $objeks = BPHTB::where(DB::raw("TRIM(sspd_input)"),'WP')->where('userid', $user->userid)->orderBy('tgl_rekam', 'DESC')->get();
        $bayars = BPHTB::where(DB::raw("TRIM(sspd_input)"),'WP')->where('userid', $user->userid)->whereIn('status', [2, 4, 5, 6, 7, 8, 9])->get();
        return view('wp.bphtb.index', compact('objeks', 'bayars'));
    }

    public function detail(Request $request)
    {
        $user = Auth::User();
        $bphtb = BPHTB::where('sspdbphtbid', $request->id)->where('userid', $user->userid)->where(DB::raw("TRIM(sspd_input)"),'WP')->first();
        if (!empty($bphtb->rtwp && !empty($bphtb->rwwp))) {
            $kdposwp = !empty($bphtb->kdposwp) ? ' KODEPOS '.$bphtb->kdposwp : '';
            $bphtb->alamatwp = $bphtb->alamatwp.' RT. '.$bphtb->rtwp.' RW. '.$bphtb->rwwp.$kdposwp;
        }
        if (!empty($bphtb->rtop && !empty($bphtb->rwop))) {
            $kdposop = !empty($bphtb->kdposop) ? ' KODEPOS '.$bphtb->kdposop : '';
            $bphtb->alamatop = $bphtb->alamatop.' RT. '.$bphtb->rtop.' RW. '.$bphtb->rwop.$kdposop;
        }
        $bphtb->jenisperolehan = $bphtb->jenisPerolehan->jenisperolehan;
        $luasnjoptanah = $bphtb->njoptanah * $bphtb->luastanah;
        $luasnjopbangunan = $bphtb->njopbangunan * $bphtb->luasbangunan;
        $bphtb->luastanah = fnumber($bphtb->luastanah);
        $bphtb->luasbangunan = fnumber($bphtb->luasbangunan);
        $bphtb->njoptanah = fnumber($bphtb->njoptanah);
        $bphtb->njopbangunan = fnumber($bphtb->njopbangunan);
        $bphtb->luasnjoptanah = fnumber($luasnjoptanah);
        $bphtb->luasnjopbangunan = fnumber($luasnjopbangunan);
        $bphtb->njoptotal = fnumber($bphtb->njoptotal);
        $bphtb->nilaipasar = fnumber($bphtb->nilaipasar);
        $bphtb->npop = fnumber($bphtb->npop);
        $bphtb->npopkp = fnumber($bphtb->npopkp);
        $bphtb->npoptkp = fnumber($bphtb->npoptkp);
        $bphtb->bphtb_terutang = fnumber($bphtb->bphtb_terutang);
        $bphtb->nilai_pengenaan = fnumber($bphtb->nilai_pengenaan);
        $bphtb->terbilangbphtb = strtoupper(terbilang($bphtb->nilaibphtb,' rupiah'));
        $bphtb->nilaibphtb = fnumber($bphtb->nilaibphtb);
        $bphtb->propinsiop = 'DKI JAKARTA';
        $bphtb->kotaop = kota($bphtb->kddati2op);
        $bphtb->kecamatanop = kecamatan($bphtb->kddati2op, $bphtb->kdkecamatanop);
        $bphtb->kelurahanop = kelurahan($bphtb->kddati2op, $bphtb->kdkecamatanop, $bphtb->kdkelurahanop);
        $bphtb->telpwp = $bphtb->telpwp;
        $html = '';
        foreach (dokumen_uploads(44) as $dokumen) {
            $folder = $user->nik_npwp_nokehakiman.'depepe';
            $info = get_dokumen_info($bphtb->sspdbphtbid, $dokumen->dokumenid, $folder);
            $html .= '<div class="row clearfix">
                        <div class="col-xs-12">
                            <div style="width: 100px; float: left; margin-right: 15px;">
                                <img src="'.$info->src.'" class="img-responsive thumbnail" id="dokumen_photo'.$dokumen->dokumenid.'" style="max-width: 100%; max-height: 100px;">
                            </div>
                            <div style="float: left;">
                                <strong>'.$dokumen->dokumen.'</strong><br>
                                <span id="filename_dokumen'.$dokumen->dokumenid.'"><a href="'.url('images/WP/'.$folder.'/'.$info->dokumen).'" target="_blank">'.$info->dokumen.'</a></span>
                            </div>
                        </div>
                    </div>';
        }
        $bphtb->dokumen = $html;
        return json_encode($bphtb);
    }

    public function check(Request $request)
    {
        $pajaks = [];
        $data = [];
        $data['nop'] = '';
        $data['status'] = '';
        if ($request->nop) {
            $nop = preg_replace("/[^0-9]/", "", $request->nop);
            $data['nop'] = substr($nop, 0, 18);
            $pajaks = DB::select("SELECT
                                    TO_CHAR(TGL_JATUH_TEMPO_SPPT,'DD FMMONTH YYYY','nls_date_language = INDONESIAN') TGL_JATUH_TEMPO, 
                                    CASE
                                        WHEN TOT_PIUTANG = 0 THEN 'LUNAS'
                                        ELSE 'BELUM LUNAS' 
                                    END STATUS_PEMBAYARAN,
                                    THN_PAJAK_SPPT, 
                                    PBB_YG_HARUS_DIBAYAR_SPPT, 
                                    TOT_PIUTANG PIUTANG_POKOK
                                    FROM V_PIUTANG_PBB@DBLINK_PBB_NEW
                                    WHERE 
                                        KD_PROPINSI=SUBSTR('".$data['nop']."', 1, 2) AND
                                        KD_DATI2=SUBSTR('".$data['nop']."', 3, 2) AND
                                        KD_KECAMATAN=SUBSTR('".$data['nop']."', 5, 3) AND
                                        KD_KELURAHAN=SUBSTR('".$data['nop']."', 8, 3) AND
                                        KD_BLOK=SUBSTR('".$data['nop']."', 11, 3) AND
                                        NO_URUT=SUBSTR('".$data['nop']."', 14, 4) AND
                                        KD_JNS_OP=SUBSTR('".$data['nop']."', 18, 1) 
                                    ORDER BY THN_PAJAK_SPPT DESC");
            if (!$pajaks) {
                $data['status'] = '- <strong>NOP tidak ditemukan!!</strong>';
            } else {
                $tunggakan = $this->tunggakan($nop);
                $data['lunas'] = $tunggakan == 0 ? true : false;
            }
        }
        return view('wp.bphtb.check', compact('pajaks', 'data'));
    }

    public function add(Request $request)
    {
        $nop = $request->nop;
        $tunggakan = $this->tunggakan($nop);
        if ($tunggakan > 0 || empty($nop)) {
            return redirect('bphtb');
        }
        $user = Auth::User();
        if (!empty($user->rt && !empty($user->rw))) {
            $kdpos = !empty($user->kdpos) ? ' Kode Pos '.$user->kdpos : '';
            $user->alamat = $user->alamat.' RT. '.$user->rt.' RW. '.$user->rw.$kdpos;
        }
        $objekpajak = $this->objekpajak($nop);
        if (!empty($objekpajak->rt_op && !empty($objekpajak->rw_op))) {
            $objekpajak->jalan_op = $objekpajak->jalan_op.' RT. '.$objekpajak->rt_op.' RW. '.$objekpajak->rw_op;
        }
        $objekpajak->njopbumi = $objekpajak->total_luas_bumi > 0 ? $objekpajak->njop_bumi / $objekpajak->total_luas_bumi : 0;
        $objekpajak->njopbangunan = $objekpajak->total_luas_bng > 0 ? $objekpajak->njop_bng / $objekpajak->total_luas_bng : 0;
        return view('wp.bphtb.add', compact('user', 'objekpajak', 'nop'));
    }

    protected function tunggakan($nop)
    {
        $tunggakan = DB::select("SELECT SUM(PIUTANG_POKOK) PIUTANG_POKOK FROM (SELECT
            TO_CHAR(TGL_JATUH_TEMPO_SPPT,'DD FMMONTH YYYY','nls_date_language = INDONESIAN') TGL_JATUH_TEMPO, 
            CASE
                WHEN TOT_PIUTANG = 0 THEN 'LUNAS'
                ELSE 'BELUM LUNAS' 
            END STATUS_PEMBAYARAN,
            THN_PAJAK_SPPT, 
            PBB_YG_HARUS_DIBAYAR_SPPT, 
            TOT_PIUTANG PIUTANG_POKOK
            FROM V_PIUTANG_PBB@DBLINK_PBB_NEW
            WHERE 
                KD_PROPINSI=SUBSTR('".$nop."', 1, 2) AND
                KD_DATI2=SUBSTR('".$nop."', 3, 2) AND
                KD_KECAMATAN=SUBSTR('".$nop."', 5, 3) AND
                KD_KELURAHAN=SUBSTR('".$nop."', 8, 3) AND
                KD_BLOK=SUBSTR('".$nop."', 11, 3) AND
                NO_URUT=SUBSTR('".$nop."', 14, 4) AND
                KD_JNS_OP=SUBSTR('".$nop."', 18, 1) 
            ORDER BY THN_PAJAK_SPPT DESC)");
        return $tunggakan[0]->piutang_pokok;
    }

    protected function objekpajak($nop)
    {
        $objekpajak = DB::select("SELECT a.*,
            (SELECT x.NM_DATI2 FROM VW_REF_DATI2 x WHERE
            x.KD_DATI2 = a.KD_DATI2) NM_DATI2,
            (SELECT x.NM_KECAMATAN FROM VW_REF_KECAMATAN x WHERE
            x.KD_KECAMATAN = a.KD_KECAMATAN AND x.KD_DATI2 = a.KD_DATI2) NM_KECAMATAN,
            (SELECT x.NM_KELURAHAN FROM VW_REF_KELURAHAN x WHERE
            x.KD_KELURAHAN = a.KD_KELURAHAN AND x.KD_DATI2 = a.KD_DATI2 AND x.KD_KECAMATAN =
            a.KD_KECAMATAN) NM_KELURAHAN
            FROM VW_REF_PBB a
            WHERE a.KD_PROPINSI=SUBSTR('".$nop."', 1, 2) AND
            a.KD_DATI2=SUBSTR('".$nop."', 3, 2) AND
            a.KD_KECAMATAN=SUBSTR('".$nop."', 5, 3) AND
            a.KD_KELURAHAN=SUBSTR('".$nop."', 8, 3) AND
            a.KD_BLOK=SUBSTR('".$nop."', 11, 3) AND
            a.NO_URUT=SUBSTR('".$nop."', 14, 4) AND
            a.KD_JNS_OP=SUBSTR('".$nop."', 18, 1)");
        return $objekpajak[0];
    }

    public function create(Request $request)
    {
        $user = Auth::User();
        // BPHTB
        $dual = DB::select('SELECT SEQ_TMP_SSPD_BPHTB.NEXTVAL AS NEXTID FROM DUAL')[0];
        $id = $dual->nextid;
        $kantor = Kantor::where('kd_dati2', $request->kddati2op)->where('kd_kecamatan', $request->kdkecamatanop)->first();
        $bphtb = new BPHTB;
        $bphtb->sspdbphtbid = $id;
        $bphtb->pajakuserid = $id;
        $bphtb->namawp = $user->nama;
        $bphtb->statuswp = $user->jeniswp;
        $bphtb->nikwp = $user->nik_npwp_nokehakiman;
        $bphtb->npwpwp = $user->npwp;
        $bphtb->alamatwp = $user->alamat;
        $bphtb->rtwp = $user->rt;
        $bphtb->rwwp = $user->rw;
        $bphtb->propinsiwp = $user->provinsi;
        $bphtb->kotawp = $user->kabkot;
        $bphtb->kecamatanwp = $user->kecamatan;
        $bphtb->kelurahanwp = $user->kelurahan;
        $bphtb->kdposwp = $user->kdposwp;
        $bphtb->telpwp = $user->telp;
        $bphtb->nop = $request->nop;
        $bphtb->luastanah = preg_replace("/[^0-9]/", "", $request->luastanah);
        $bphtb->luasbangunan = preg_replace("/[^0-9]/", "", $request->luasbangunan);
        $bphtb->njoptanah = preg_replace("/[^0-9]/", "", $request->njoptanah);
        $bphtb->njopbangunan = preg_replace("/[^0-9]/", "", $request->njopbangunan);
        $bphtb->njoptotal = preg_replace("/[^0-9]/", "", $request->njoptotal);
        $bphtb->jenisperolehanbphtbid = $request->jenisperolehanbphtbid;
        $bphtb->nilaipasar = preg_replace("/[^0-9]/", "", $request->nilaipasar);
        $bphtb->nosertifikat = $request->nosertifikat;
        $bphtb->tglsertifikat = $request->tglsertifikat;
        $bphtb->npop = preg_replace("/[^0-9]/", "", $request->npop);
        $bphtb->alamatop = $request->alamatop;
        $bphtb->rtop = $request->rtop;
        $bphtb->rwop = $request->rwop;
        $bphtb->kdpropinsiop = $request->kdpropinsiop;
        $bphtb->kddati2op = $request->kddati2op;
        $bphtb->kdkecamatanop = $request->kdkecamatanop;
        $bphtb->kdkelurahanop = $request->kdkelurahanop;
        $bphtb->kdposop = $request->kdposop;
        $bphtb->kantorid = !empty($kantor->id) ? $kantor->id : '';
        $bphtb->npoptkp = preg_replace("/[^0-9]/", "", $request->npoptkp);
        $bphtb->npopkp = preg_replace("/[^0-9]/", "", $request->npopkp);
        $bphtb->bphtb_terutang = preg_replace("/[^0-9]/", "", $request->bphtbutang);
        $bphtb->nilai_pengenaan = preg_replace("/[^0-9]/", "", $request->pengenaan);
        $bphtb->nilaibphtb = preg_replace("/[^0-9]/", "", $request->bphtbbayar);
        $bphtb->kodedaftar = 'POBPHTB'.date('dmy').$id;
        // $bphtb->ppat = $request->ppat;
        if (!empty($request->ppat)) {
            $ppat = explode(' ]===[ ', $request->ppat);
            $bphtb->no_sk_ppat = $ppat[0];
            $bphtb->nm_ppat = strtoupper($ppat[1]);
        }
        $bphtb->status = 0;
        $bphtb->namapenjual = $request->namapenjual;
        $bphtb->alamatpenjual = $request->alamatpenjual;
        $bphtb->nikpenjual = $request->nikpenjual;
        $bphtb->npwppenjual = preg_replace("/[^0-9]/", "", $request->npwppenjual);
        $bphtb->jenistransaksi = $request->jenistransaksi;
        $bphtb->jenispengenaan = $request->jenispengenaan;
        $bphtb->dasarsetoran = 1;
        $bphtb->flag_balik_pbb = $request->flag_balik_pbb;
        $bphtb->sspd_input = 'WP';
        $bphtb->userid = $user->userid;
        if ($bphtb->save()) {
            // Dokumen
            foreach (dokumen_uploads(44) as $dok) {
                $dual = DB::select('SELECT SEQ_TBL_D_DOKUMEN_PENDUKUNG.NEXTVAL AS NEXTID FROM DUAL')[0];
                $dokumendb = new DokumenPendukung;
                $dokumendb->dokumenpendukungid = $dual->nextid;
                $dokumendb->jenispajakid = 11;
                $dokumendb->nomorobjekpajak = $bphtb->kodedaftar;
                $dokumendb->objekpajakid = $id;
                $dokumendb->jenisdokumen = $dok->dokumen;
                $dokumendb->status = 0;
                $dokumendb->jenispendaftaran = 'BARU';
                $dokumendb->tanggalupload = date('Y-m-d H:i:s');
                $dokumendb->jenispelayananid = 18;
                $dokumendb->dokumenid = $dok->dokumenid;
                $upload = false;
                if ($request->hasFile('dokumen'.$dok->dokumenid)) {
                    $dokumen = $request->file('dokumen'.$dok->dokumenid);
                    $folder = $user->nik_npwp_nokehakiman.'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $destination = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
                    $filename = str_replace('/', '_', $dok->dokumen).date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    if ($dokumen->isValid()) {
                        $dokumen->move($destination, $filename);
                        $dokumendb->dokumen = $filename;
                        $upload = true;
                    } else {
                        $upload = false;
                    }
                }
                if ($upload) {
                    $dokumendb->save();
                }
            }
            session()->flash('success', 'Data BPHTB berhasil ditambahkan.');
            return redirect('wp/bphtb');
        } else {
            session()->flash('error', 'Data BPHTB gagal ditambahkan.');
            return redirect('wp/bphtb/add?nop='.$request->nop);
        }
    }

    public function update_status($sspdbphtbid)
    {
        $user = Auth::User();
        $bphtb = BPHTB::where('sspdbphtbid', $sspdbphtbid)->where('userid', $user->userid)->where(DB::raw("TRIM(sspd_input)"),'WP')->first();
        $bphtb->status = 1;
        if ($bphtb->save()) {
            session()->flash('success', 'Status BPHTB berhasil diperbaharui. Dokumen Akan diverifikasi oleh Petugas.');
        } else {
            session()->flash('error', 'Status BPHTB gagal diperbaharui. Ada kesalahan database.');
        }
        return redirect('wp/bphtb');
    }

    public function edit($sspdbphtbid)
    {
        $user = Auth::User();
        $bphtb = BPHTB::where('sspdbphtbid', $sspdbphtbid)->where('userid', $user->userid)->where(DB::raw("TRIM(sspd_input)"),'WP')->first();
        if (!$bphtb) {
            redirect('wp/bphtb');
        }
        if (!empty($bphtb->rtwp && !empty($bphtb->rwwp))) {
            $kdposwp = !empty($bphtb->kdposwp) ? ' Kode Pos '.$bphtb->kdposwp : '';
            $bphtb->alamatwp = $bphtb->alamatwp.' RT. '.$bphtb->rtwp.' RW. '.$bphtb->rwwp.$kdposwp;
        }
        if (!empty($bphtb->rtop && !empty($bphtb->rwop))) {
            $kdposop = !empty($bphtb->kdposop) ? ' Kode Pos '.$bphtb->kdposop : '';
            $bphtb->alamatop = $bphtb->alamatop.' RT. '.$bphtb->rtop.' RW. '.$bphtb->rwop.$kdposop;
        }
        return view('wp.bphtb.edit', compact('bphtb'));
    }

    public function update(Request $request, $sspdbphtbid)
    {
        $user = Auth::User();
        $bphtb = BPHTB::where('sspdbphtbid', $sspdbphtbid)->where('userid', $user->userid)->where(DB::raw("TRIM(sspd_input)"),'WP')->first();
        $bphtb->luastanah = preg_replace("/[^0-9]/", "", $request->luastanah);
        $bphtb->luasbangunan = preg_replace("/[^0-9]/", "", $request->luasbangunan);
        $bphtb->njoptanah = preg_replace("/[^0-9]/", "", $request->njoptanah);
        $bphtb->njopbangunan = preg_replace("/[^0-9]/", "", $request->njopbangunan);
        $bphtb->njoptotal = preg_replace("/[^0-9]/", "", $request->njoptotal);
        $bphtb->jenisperolehanbphtbid = $request->jenisperolehanbphtbid;
        $bphtb->nilaipasar = preg_replace("/[^0-9]/", "", $request->nilaipasar);
        $bphtb->nosertifikat = $request->nosertifikat;
        $bphtb->tglsertifikat = $request->tglsertifikat;
        $bphtb->npop = preg_replace("/[^0-9]/", "", $request->npop);
        $bphtb->kdposop = $request->kdposop;
        $bphtb->npoptkp = preg_replace("/[^0-9]/", "", $request->npoptkp);
        $bphtb->npopkp = preg_replace("/[^0-9]/", "", $request->npopkp);
        $bphtb->bphtb_terutang = preg_replace("/[^0-9]/", "", $request->bphtbutang);
        $bphtb->nilai_pengenaan = preg_replace("/[^0-9]/", "", $request->pengenaan);
        $bphtb->nilaibphtb = preg_replace("/[^0-9]/", "", $request->bphtbbayar);
        // $bphtb->ppat = $request->ppat;
        if (!empty($request->ppat)) {
            $ppat = explode(' ]===[ ', $request->ppat);
            $bphtb->no_sk_ppat = $ppat[0];
            $bphtb->nm_ppat = strtoupper($ppat[1]);
        }
        $bphtb->namapenjual = $request->namapenjual;
        $bphtb->alamatpenjual = $request->alamatpenjual;
        $bphtb->nikpenjual = $request->nikpenjual;
        $bphtb->npwppenjual = preg_replace("/[^0-9]/", "", $request->npwppenjual);
        $bphtb->jenistransaksi = $request->jenistransaksi;
        $bphtb->jenispengenaan = $request->jenispengenaan;
        $bphtb->flag_balik_pbb = $request->flag_balik_pbb;
        if ($bphtb->status == 3) {
            $bphtb->status = 1;
        }

        if ($bphtb->save()) {
            // Dokumen
            foreach (dokumen_uploads(44) as $dok) {
                if ($request->hasFile('dokumen'.$dok->dokumenid)) {
                    $dual = DB::select('SELECT SEQ_TBL_D_DOKUMEN_PENDUKUNG.NEXTVAL AS NEXTID FROM DUAL')[0];
                    $dokumendb = new DokumenPendukung;
                    $dokumendb->dokumenpendukungid = $dual->nextid;
                    $dokumendb->jenispajakid = 11;
                    $dokumendb->nomorobjekpajak = $bphtb->kodedaftar;
                    $dokumendb->objekpajakid = $bphtb->sspdbphtbid;
                    $dokumendb->jenisdokumen = $dok->dokumen;
                    $dokumendb->status = 0;
                    $dokumendb->jenispendaftaran = 'BARU';
                    $dokumendb->tanggalupload = date('Y-m-d H:i:s');
                    $dokumendb->jenispelayananid = 18;
                    $dokumendb->dokumenid = $dok->dokumenid;
                    $dokumen = $request->file('dokumen'.$dok->dokumenid);
                    $folder = $user->nik_npwp_nokehakiman.'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $destination = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
                    $filename = str_replace('/', '_', $dok->dokumen).date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    if ($dokumen->isValid()) {
                        $dokumen->move($destination, $filename);
                        $dokumendb->dokumen = $filename;
                        $dokumendb->save();
                    }
                }
            }
            session()->flash('success', 'Data BPHTB berhasil diperbaharui.');
        } else {
            session()->flash('error', 'Data BPHTB gagal diperbaharui.');
        }
        return redirect('wp/bphtb');
    }

    public function edit_berkas($sspdbphtbid)
    {
        $bphtb = BPHTB::where('sspdbphtbid', $sspdbphtbid)->where('userid', $user->userid)->where(DB::raw("TRIM(sspd_input)"),'WP')->first();
        if (!$bphtb) {
            redirect('wp/bphtb');
        }
        return view('wp.bphtb.edit_berkas', compact('bphtb'));
    }

    public function update_berkas(Request $request, $sspdbphtbid)
    {
        $user = Auth::User();
        $bphtb = BPHTB::where('sspdbphtbid', $sspdbphtbid)->where('userid', $user->userid)->where(DB::raw("TRIM(sspd_input)"),'WP')->first();
        $bphtb->status = 1;
        if ($bphtb->save()) {
            foreach (dokumen_uploads(44) as $dok) {
                if ($request->hasFile('dokumen'.$dok->dokumenid)) {
                    $dual = DB::select('SELECT SEQ_TBL_D_DOKUMEN_PENDUKUNG.NEXTVAL AS NEXTID FROM DUAL')[0];
                    $dokumendb = new DokumenPendukung;
                    $dokumendb->dokumenpendukungid = $dual->nextid;
                    $dokumendb->jenispajakid = 11;
                    $dokumendb->nomorobjekpajak = $bphtb->kodedaftar;
                    $dokumendb->objekpajakid = $bphtb->sspdbphtbid;
                    $dokumendb->jenisdokumen = $dok->dokumen;
                    $dokumendb->status = 0;
                    $dokumendb->jenispendaftaran = 'BARU';
                    $dokumendb->tanggalupload = date('Y-m-d H:i:s');
                    $dokumendb->jenispelayananid = 18;
                    $dokumendb->dokumenid = $dok->dokumenid;
                    $dokumen = $request->file('dokumen'.$dok->dokumenid);
                    $folder = $user->nik_npwp_nokehakiman.'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $destination = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
                    $filename = str_replace('/', '_', $dok->dokumen).date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    if ($dokumen->isValid()) {
                        $dokumen->move($destination, $filename);
                        $dokumendb->dokumen = $filename;
                        $dokumendb->save();
                    }
                }
            }
            session()->flash('success', 'Berkas BPHTB berhasil diperbaharui.');
            return redirect('wp/bphtb');
        } else {
            session()->flash('error', 'Berkas BPHTB gagal diperbaharui.');
            return redirect('wp/bphtb');
        }
    }

    public function delete($sspdbphtbid)
    {
        $success = false;
        $user = Auth::User();
        $bphtb = BPHTB::where('sspdbphtbid', $sspdbphtbid)->where('userid', $user->userid)->where(DB::raw("TRIM(sspd_input)"),'WP')->first();
        if ($bphtb) {
            if(BPHTBHistory::create($bphtb->toArray())) {
                if ($bphtb->delete()) {
                    $success = true;
                }
            }
        }
        if ($success) {
            session()->flash('success', 'Data BPHTB berhasil dihapus.');
            return redirect('wp/bphtb');
        } else {
            session()->flash('error', 'Data BPHTB gagal dihapus.');
            return redirect('wp/bphtb');
        }
    }

    // =========== PEMBAYARAN =========== //

    public function kodebayar($kodedaftar)
    {
        $user = Auth::User();
        $bphtb = BPHTB::where(DB::raw("TRIM(sspd_input)"),'WP')->where('userid', $user->userid)->where('status', 2)->where('kodedaftar', $kodedaftar)->first();
        if (!$bphtb) {
            return redirect('wp/bphtb');
        }
        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
        return view('wp.bphtb.kodebayar', compact('bphtb', 'carabayar'));
    }

    public function bayar(Request $request, $kodedaftar)
    {
        $user = Auth::User();
        $bphtb = BPHTB::where(DB::raw("TRIM(sspd_input)"),'WP')->where('userid', $user->userid)->where('status', 2)->where('kodedaftar', $kodedaftar)->first();
        if (!$bphtb) {
            return redirect('wp/bphtb');
        }
        $kodebayar = DB::select('select PEMBAYARAN.GENERATE_KODE_BAYAR(11) as KODE FROM DUAL')[0];
        $dual_m = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
        $mbayarpajak = new MBayarPajak;
        $mbayarpajak->bayarpajakid = $dual_m->nextid;
        $mbayarpajak->kodebayar = $kodebayar->kode;
        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
        $mbayarpajak->userid = $user->userid;
        $mbayarpajak->carabayarid = $request->bank;
        $mbayarpajak->status = 0;
        $mbayarpajak->kode = $kodedaftar;
        $mbayarpajak->sspd_input = 'WP';
        if ($mbayarpajak->save()) {
            $dual_d = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
            $dbayarpajak = new DBayarPajak;
            $dbayarpajak->bayarpajakdetilid = $dual_d->nextid;
            $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
            $dbayarpajak->pajakuserid = $user->userid;
            $dbayarpajak->nilai = $bphtb->nilaibphtb;
            $dbayarpajak->thnpajak = date('Y');
            $dbayarpajak->masapajak = date('n');
            $dbayarpajak->tanggal = date('Ymd');
            $dbayarpajak->tanggal = date('Ymd');
            $dbayarpajak->pokok = $bphtb->nilaibphtb;
            $dbayarpajak->bunga = 0;
            $dbayarpajak->denda = 0;
            $dbayarpajak->sanksi = 0;
            $dbayarpajak->nopd = $kodedaftar;
            $dbayarpajak->npwpd = 0;
            $dbayarpajak->no_skpd = 0;
            $dbayarpajak->kd_rekening = 4111101;
            $dbayarpajak->kd_bunga = 4149712001;
            $dbayarpajak->kd_denda = 4149712002;
            $dbayarpajak->kd_sanksi = 4149712003;
            $dbayarpajak->nama_objek = $bphtb->nop;
            $alamat = $bphtb->alamatop;
            if (!empty($bphtb->rtop && !empty($bphtb->rwop))) {
                $alamat = $bphtb->alamatop.' RT. '.$bphtb->rtop.' RW. '.$bphtb->rwop;
            }
            $dbayarpajak->alamat_objek = $alamat;
            if ($dbayarpajak->save()) {
                $bphtb->status = 4;
                $bphtb->save();
                $pdf = PDF::loadView('wp.bphtb.invoice_preview', compact('mbayarpajak'));
                $folder = $user->nik_npwp_nokehakiman.'depepe';
                $pajakonlinefiles = config('bprd.pajakonlinefiles');
                $bphtb->path = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
                $pdf->save($bphtb->path.'/invoice_'.$kodedaftar.'.pdf');
                Mail::to($user->alamatemail)->send(new BPHTBInvoice($bphtb));
                return redirect('wp/bphtb/invoice/'.$kodedaftar);
            } else {
                session()->flash('error', 'Pembayaran BPHTB gagal.');
                return redirect('wp/bphtb');
            }
        } else {
            session()->flash('error', 'Pembayaran BPHTB gagal.');
            return redirect('wp/bphtb');
        }
    }

    public function invoice($kodedaftar)
    {
        $user = Auth::User();
        $mbayarpajak = MBayarPajak::where(DB::raw("TRIM(sspd_input)"),'WP')->where('kode', $kodedaftar)->where('userid', $user->userid)->first();
        if (!$mbayarpajak) {
            session()->flash('error', 'Invoice tidak ditemukan.');
            return redirect('wp/bphtb');
        }
        return view('wp.bphtb.invoice', compact('mbayarpajak'));
    }

    public function invoice_pdf($kodedaftar)
    {
        $user = Auth::User();
        $mbayarpajak = MBayarPajak::where(DB::raw("TRIM(sspd_input)"),'WP')->where('kode', $kodedaftar)->where('userid', $user->userid)->first();
        if (!$mbayarpajak) {
            session()->flash('error', 'Invoice tidak ditemukan.');
            return redirect('wp/bphtb');
        }
        $pdf = PDF::loadView('wp.bphtb.invoice_preview', compact('mbayarpajak'));
        $folder = $user->nik_npwp_nokehakiman.'depepe';
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $destination = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
        return $pdf->stream($destination.'/invoice_'.$kodedaftar.'.pdf');
    }

    public function buktibayar($kodedaftar)
    {
        $user = Auth::User();
        $mbayarpajak = MBayarPajakHistory::where(DB::raw("TRIM(sspd_input)"),'WP')->where('kode', $kodedaftar)->where('userid', $user->userid)->first();
        if (!$mbayarpajak) {
            return redirect('wp/bphtb');
        }
        $folder = $user->nik_npwp_nokehakiman.'depepe';
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $destination = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
        header('Content-type: application/pdf');
        if (file_exists($destination.'/buktibayar_'.$kodedaftar.'.pdf')) {
            return response()->file($destination.'/buktibayar_'.$kodedaftar.'.pdf');
        } else {
            session()->flash('error', 'File tidak ditemukan.');
            return redirect('wp/bphtb');
        }
    }

    public function cekpembayaran(Request $request)
    {
        $data = [
            'valid'=>false,
            'message'=>'Data Pembayaran tidak ditemukan, silahkan coba kembali beberapa saat lagi!',
        ];
        $user = Auth::User();
        $pembayaran = PembayaranKodeBayar::whereNull('rev_flag')->whereNull('tgl_rev')->whereHas('mbayarpajak', function($query) use ($request, $user) {
            $query->where('kode', $request->kodedaftar)->where('userid', $user->userid)->where(DB::raw("TRIM(sspd_input)"),'WP');
        })->first();
        if ($pembayaran) {
            $bphtb = BPHTB::where(DB::raw("TRIM(sspd_input)"),'WP')->where('userid', $user->userid)->where('kodedaftar', $request->kodedaftar)->first();
            if ($bphtb) {
                $bphtb->status = 5;
                if ($bphtb->save()) {                   
                    $data = [
                        'valid'=>true,
                        'message'=>'Pembayaran Berhasil.',
                    ];
                } else {
                    $data = [
                        'valid'=>false,
                        'message'=>'Pembayaran Gagal.',
                    ];
                }
            }
        }
        return json_encode($data);
    }

    public function update_ajb(Request $request) {
        $bphtb = BPHTB::find($request->sspdbphtbid);
        if ($request->ppat) {
            $bphtb->ppat = null;
            $ppat = explode(' ]===[ ', $request->ppat);
            $bphtb->no_sk_ppat = $ppat[0];
            $bphtb->nm_ppat = strtoupper($ppat[1]);
        }
        $bphtb->nosertifikat = $request->nosertifikat;
        $bphtb->tglsertifikat = $request->tglsertifikat;
        if ($bphtb->save()) {
            if ($request->hasFile('dokumen156')) {
                $dual = DB::select('SELECT SEQ_TBL_D_DOKUMEN_PENDUKUNG.NEXTVAL AS NEXTID FROM DUAL')[0];
                $dokumendb = new DokumenPendukung;
                $dokumendb->dokumenpendukungid = $dual->nextid;
                $dokumendb->jenispajakid = 11;
                $dokumendb->nomorobjekpajak = $bphtb->kodedaftar;
                $dokumendb->objekpajakid = $bphtb->sspdbphtbid;
                $dokumendb->jenisdokumen = 'FC AJB/ Risalah lelang/ Aka Hibah/ Akta Pengalihan';
                $dokumendb->status = 0;
                $dokumendb->jenispendaftaran = 'BARU';
                $dokumendb->tanggalupload = date('Y-m-d H:i:s');
                $dokumendb->jenispelayananid = 18;
                $dokumendb->dokumenid = 156;
                $dokumen = $request->file('dokumen156');
                $user = Auth::User();
                $folder = $user->nik_npwp_nokehakiman.'depepe';
                $pajakonlinefiles = config('bprd.pajakonlinefiles');
                $destination = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
                $filename = str_replace('/', '_', 'FC AJB/ Risalah lelang/ Aka Hibah/ Akta Pengalihan').date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                if ($dokumen->isValid()) {
                    $dokumen->move($destination, $filename);
                    $dokumendb->dokumen = $filename;
                    $dokumendb->save();
                }
            }
            session()->flash('success', 'Data PPAT dan AJB berhasil diperbaharui.');
            return redirect('wp/bphtb');
        } else {
            session()->flash('error', 'Data PPAT dan AJB gagal diperbaharui.');
            return redirect('wp/bphtb');
        }
    }

    public function kirim_berkas($id)
    {
        $bphtb = BPHTB::find($id);
        $bphtb->status = 6;
        $bphtb->tglkirimkode = date('Y-m-d H:i:s');
        $bphtb->kodeverifikasi = generateKodeVerifikasi(5);
        if ($bphtb->save()) {
            $user = Auth::User();

            $message = "
            Kode Verifikasi untuk SSPD BPHTB Anda dengan NOP $bphtb->nopd, Nama Wajib Pajak $bphtb->namawp yang beralamat di $bphtb->alamatop RT. $bphtb->rtop RW. $bphtb->rwop Kode POS $bphtb->kdposop adalah <br><br><strong>$bphtb->kodeverifikasi</strong><br><br>Silahkan input kode ini di menu pembayaran.<br>
            Kode ini berlaku selama 5 menit setelah $bphtb->tglkirimkode
            <br /><br />
            Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.";
            
            Thread::generateMessageBySystem($message); 

            Mail::to($user->alamatemail)->send(new BPHTBOTP($bphtb));
            session()->flash('success', 'Berkas berhasil dikirim. Cek email Anda/ halaman pesan untuk melihat Kode Verifikasi!');
            return redirect('wp/bphtb');
        } else {
            session()->flash('error', 'Kode Verifikasi gagal dikirim!');
            return redirect('wp/bphtb');
        }
    }

    public function input_kode(Request $request, $id)
    {
        $bphtb = BPHTB::where('sspdbphtbid', $id)->where('kodeverifikasi', $request->kodeverifikasi)->first();
        if ($bphtb) {
            $expired = strtotime("+5 minutes", strtotime($bphtb->tglkirimkode));
            $now = strtotime(date('Y-m-d H:i:s'));
            if ($now > $expired) {
                session()->flash('error', 'Kode Verifikasi sudah kadaluarsa, silahkan Kirim Ulang Kode Verifikasi!');
            } else {
                session()->flash('success', 'Verifikasi Kode berhasil, silahkan mengajukan TTE untuk melanjutkan di menu Pembayaran!');
                $bphtb->status = 7;
                $bphtb->save();
            }
        } else {
            session()->flash('error', 'Kode Verifikasi anda tidak cocok!');
        }
        return redirect('wp/bphtb');
    }

    public function ajukan_tte($sspdbphtbid) {
        $bphtb = BPHTB::find($sspdbphtbid);
        $bphtb->status = 8;
        if ($bphtb->save()) {
            $user = Auth::User();
            $mbayarpajak = MBayarPajakHistory::where(DB::raw("TRIM(sspd_input)"),'WP')->where('kode', $bphtb->kodedaftar)->where('userid', $user->userid)->first();
            if (!$mbayarpajak) {
                return redirect('wp/bphtb');
            }
            // $pdf = PDF::loadView('wp.bphtb.buktibayar', compact('mbayarpajak'));
            // $folder = $user->nik_npwp_nokehakiman.'depepe';
            // $pajakonlinefiles = config('bprd.pajakonlinefiles');
            // $destination = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
            // $pdf->save($destination.'/buktibayar_'.$bphtb->kodedaftar.'.pdf');
            session()->flash('success', 'TTE berhasil diajukan.');
            return redirect('wp/bphtb');
        } else {
            session()->flash('error', 'TTE gagal diajukan.');
            return redirect('wp/bphtb');
        }
    }

    public function get_dokumen_ajb(Request $request) 
    {
        $user = Auth::User();
        $folder = $user->nik_npwp_nokehakiman.'depepe';
        $info = get_dokumen_info($request->id, '156', $folder);
        $info->url = url('images/WP/'.$folder.'/'.$info->dokumen);
        $info->dokumen_name = MDokumen::find('156')->dokumen;
        return json_encode($info);
    }
}
