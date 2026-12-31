<?php

namespace App\Http\Controllers\BPHTB;

use App\Helpers\HCPHelper;
use App\Http\Controllers\ppat\BPHTBController;
use App\Model\BPHTBNEW;
use App\Model\CaraBayar;
use App\Model\DatLhpBphtb;
use App\Model\DatObjek;
use App\Model\DatObjekBphtb;
use App\Model\DatPelayanan;
use App\Model\DatPelayananDetail;
use App\Model\DatPelayananLampiran;
use App\Model\DatPelayananProses;
use App\Model\DatPembayaran;
use App\Model\DatPenomoran;
use App\Model\DatSubjek;
use App\Model\DatSubjekBphtb;
use App\Model\DBayarPajak;
use App\Model\DokumenPendukungCoreTax;
use App\Model\Kantor;
use App\Model\KodeBayarHistory;
use App\Model\MBayarPajak;
use App\Model\MBayarPajakNew;
use App\Model\PembetulanBphtb;
use App\Model\RefJenisPajakCT;
use App\Model\RefJenisPelayananCT;
use App\Model\RefParam;
use App\Model\TmpRegDetail;
use App\Model\DatLhpFormil;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use PDF;
use Throwable, Exception;

class PembetulanController extends BPHTBController
{

    protected $_routePath = 'ppat';

    protected $routeHome = 'ppat/objekpajak/bphtbv2';
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:web_ppat');
    }


    public static function isUserPpat(){
        if (Auth::user() instanceof \App\Model\PPAT){
            return true;
        }

        return false;
    }

    private function _getPembetulanAktif($id_nopd){
        return PembetulanBphtb::getPembetulanAktif($id_nopd);
    }

    private function _getStatus($pembetulanAktif){
        return PembetulanBphtb::getStatusPembetulan($pembetulanAktif);
    }

    private function _generateMessageKurangBayar($id_nopd){
        $dataNilaiKurangBayar = self::getNilaiKurangBayar($id_nopd, true);
        $string = 'Terdapat kekurangan pembayaran pada pelaporan BPHTB sebelumnya.';
        if ($dataNilaiKurangBayar && $infoLhp = $dataNilaiKurangBayar->lhp){
            $string = 'Berdasarkan penelitian petugas terdapat selisih sebagai berikut: <br/>';
            $string .= '<table class="table table-bordered" style="font-size:12px;margin-top:10px;margin-bottom:10px;">';
            $string .= '<tr><th><center>URAIAN</center></th><th><center>HASIL PENELITIAN</center></th></tr>';
            $string .= '<tr><td>Luas Tanah </td><td align="right">'.number_format($infoLhp->luas_bumi ? $infoLhp->luas_bumi : 0, 2, ',', '.').'m<sup>2</sup></td></tr>';
            $string .= '<tr><td>NJOP Tanah/m2 </td><td align="right">Rp. '.number_format($infoLhp->njopbumim2 ? $infoLhp->njopbumim2 : 0, 2, ',', '.').'</td></tr>';
            $string .= '<tr><td>Total NJOP Tanah </td><td align="right">Rp. '.number_format($infoLhp->njopbumi ? $infoLhp->njopbumi : 0, 2, ',', '.').'</td></tr>';
            $string .= '<tr><td>Luas Bangunan</td><td align="right">'.number_format($infoLhp->luasbangunan ? $infoLhp->luasbangunan : 0, 2, ',', '.').'m<sup>2</sup></td></tr>';
            $string .= '<tr><td>NJOP Bangunan/m2 </td><td align="right">'.number_format($infoLhp->njopbangunanm2 ? $infoLhp->njopbangunanm2 : 0, 2, ',', '.').'</td></tr>';
            $string .= '<tr><td>Total NJOP Bangunan </td><td align="right">Rp. '.number_format($infoLhp->njopbangunan ? $infoLhp->njopbangunan : 0, 2, ',', '.').'</td></tr>';
            $string .= '<tr><td>Total NJOP Tanah Bersama </td><td align="right">Rp. '.number_format($infoLhp->njopbumibersama ? $infoLhp->njopbumibersama : 0, 2, ',', '.').'</td></tr>';
            $string .= '<tr><td>Total NJOP Tanah dan Bangunan</td><td align="right">Rp. '.number_format($infoLhp->njop_total ? $infoLhp->njop_total : 0, 2, ',', '.').'</td></tr>';
            $string .= '</table>';
        }

        return $string;
    }

    public function getInfo($id_nopd){
        $path = $this->_routePath;
        if ($this->_isValidPembetulan($id_nopd)){
            $pembetulanAktif = $this->_getPembetulanAktif($id_nopd);
            $nilaiKurangBayar = self::getNilaiKurangBayar($id_nopd);
            $status = $this->_getStatus($pembetulanAktif);

            if($status == PembetulanBphtb::STATUS_KIRIM_BERKAS){
                $pelayanan = DatPelayanan::where('no_pelayanan', $pembetulanAktif->no_pelayanan)->first();
                if ($status != PembetulanBphtb::STATUS_SELESAI && $pelayanan->id_status == 90025015){
                    $status = PembetulanBphtb::STATUS_SELESAI;
                    $pembetulanAktif->update([
                        'status' => PembetulanBphtb::STATUS_SELESAI
                    ]);
                }
            }

            $pembayaran_stpd = DB::connection('coretax')
                    ->table('DAT_PELAYANAN_DETAIL A')
                    ->join('DAT_PENAGIHAN B', 'B.ID_PELAYANAN', '=', 'A.ID_PELAYANAN')
                    ->join('DAT_STPD C', 'C.ID_PENAGIHAN', '=', 'B.ID_PENAGIHAN')
                    ->join('DAT_PEMBAYARAN D', 'D.ID_STPD', '=', 'C.ID_STPD')
                    ->where('A.ID_NOPD', '=', $id_nopd)
                    ->first();

            // Jika Kode Bayar Sudah Expire/Tidak Ditemukan, Buat Kode Bayar Baru;
            if ($status == PembetulanBphtb::STATUS_SUDAH_BUAT_KODEBAYAR){
                if ($this->_isValidBuatKodeBayarPembetulan($id_nopd, true)){
                    $status = 0;
                }
            } else if(isset($pembayaran_stpd)) { // Jika Sudah Bayar Menggunakan STPD
                if ($this->_isValidBuatKodeBayarPembetulan($id_nopd, true)){
                    $status = 2;
                }
            }

            $statusMessage = PembetulanBphtb::statusPembetulan($status, $id_nopd);
            if ($status == 0){
                $statusMessage = $this->_generateMessageKurangBayar($id_nopd);
            }

            return view('bphtb.pembetulan.info-kurangbayar', compact('nilaiKurangBayar', 'id_nopd', 'status', 'statusMessage', 'path'));
        }

        abort(404);
    }

    public function getSspd($id_nopd){
        if ($this->_isValidPembetulan($id_nopd)){
            $pembetulanAktif = $this->_getPembetulanAktif($id_nopd);
            $status = $this->_getStatus($pembetulanAktif);
            $pelayanan = DatPelayanan::where('no_pelayanan', $pembetulanAktif->no_pelayanan)->first();
            $datpel = DatPelayananProses::where('id_pelayanan', $pelayanan->id_pelayanan)->select('id_pelayanan_proses')->latest('urutan')->first();
            $datdok = DokumenPendukungCoreTax::whereRaw("id_pelayanan_proses=? AND ID_JENIS_DOKUMEN= '90035146'", [$datpel->id_pelayanan_proses])->orderBy('id_dokumen', 'DESC')->first();
            if ($status == PembetulanBphtb::STATUS_SELESAI){
                $hcp = new HCPHelper([
                    'base_url' => config('bprd.hcp.coretax.api_url'),
                    'username' => config('bprd.hcp.coretax.api_username'),
                    'password' => config('bprd.hcp.coretax.api_password'),
                    'path' => config('bprd.hcp.coretax.api_path'),
                    'auth' => config('bprd.hcp.coretax.api_auth')
                ]);

                $hcpShow = $hcp->showFile($datdok->file_name, $datdok->path_dokumen);

                if (is_array($hcpShow)) {
                    session()->flash('error', 'Gagal Cetak SSPD BPHTB.');
                    return $hcpShow;
                } else {
                    return $hcpShow;
                }
            }

        }
    }

    public static function getNilaiKurangBayar($id_nopd, $infoLhp = false){
        $user = Auth::User();

        $lhp_formil = DatLhpFormil::where('id_nopd', $id_nopd)->first();

        if(empty($lhp_formil->id_lhp_formil)) {
            $query = BPHTBNEW::select('TMP_DAT_SSPD_BPHTB.*')
                            ->join('TBL_REF_STATUS_BPHTB', 'TMP_DAT_SSPD_BPHTB.id_status_sspd', '=', 'TBL_REF_STATUS_BPHTB.id')
                            ->leftjoin('TMP_REG_DETAIL', 'TMP_REG_DETAIL.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->where('TMP_DAT_SSPD_BPHTB.id_nopd', $id_nopd)
                            ->where('TMP_DAT_SSPD_BPHTB.id_jenis_objek', 1)
                            ->where('TMP_DAT_SSPD_BPHTB.id_status_sspd', 9);
        } else {
            $query = BPHTBNEW::select('TMP_DAT_SSPD_BPHTB.*', 'BPHTB_TBL_DAT_LHP_FORMIL.id_lhp_formil', 'BPHTB_TBL_DAT_PELAYANAN.ID_STATUS')
                            ->join('TBL_REF_STATUS_BPHTB', 'TMP_DAT_SSPD_BPHTB.id_status_sspd', '=', 'TBL_REF_STATUS_BPHTB.id')
                            ->leftjoin('TMP_REG_DETAIL', 'TMP_REG_DETAIL.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->leftjoin('BPHTB_TBL_DAT_LHP_FORMIL', 'BPHTB_TBL_DAT_LHP_FORMIL.ID_NOPD', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->leftjoin('BPHTB_TBL_DAT_PELAYANAN_DETAIL', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->leftjoin('BPHTB_TBL_DAT_PELAYANAN', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.id_pelayanan', '=', 'BPHTB_TBL_DAT_PELAYANAN.id_pelayanan')
                            ->where('TMP_DAT_SSPD_BPHTB.id_nopd', $id_nopd)
                            ->where('BPHTB_TBL_DAT_PELAYANAN.id_status', 90025015);
                            // ->where('TMP_DAT_SSPD_BPHTB.id_jenis_objek', 1)
                            // ->where('TMP_DAT_SSPD_BPHTB.id_status_sspd', 9);
        }

        if (self::isUserPpat()){
            $query = $query->where('TMP_DAT_SSPD_BPHTB.nik_ppat', $user->nik)
                        ->where('TMP_DAT_SSPD_BPHTB.sspd_input', 'PPAT');
        } else {
            $query = $query->where('TMP_DAT_SSPD_BPHTB.nik_wp', $user->nik_npwp_nokehakiman)
                    ->where('TMP_DAT_SSPD_BPHTB.sspd_input', 'WP');
        }

        $bphtb = $query->orderBy('TMP_DAT_SSPD_BPHTB.TGL_REKAM', 'desc')
                            ->orderBy('TMP_DAT_SSPD_BPHTB.id_status_sspd', 'asc')
                            ->first();

        $nilai_kurang_bayar = PembetulanBphtb::getNilaiKurangBayar($bphtb, $infoLhp);

        return $nilai_kurang_bayar;
    }

    private function _isValidPembetulan($id_nopd){
        return self::getNilaiKurangBayar($id_nopd) > 0;
    }

    public function getKodebayar($id_nopd)
    {
        $this->_isValidBuatKodeBayarPembetulan($id_nopd);
        $path = $this->_routePath;

        $user = Auth::User();
        $bphtb = DB::selectOne("SELECT a.*,
                                (SELECT x.NOP FROM BPHTB_VW_BPHTB_V_DAT_NJOP x WHERE
                                x.NOP = a.NOP_PBB) NOP,
                                (SELECT x.ID_NPWPD FROM BPHTB_TBL_DAT_SUBJEK x WHERE
                                x.ID_NPWPD = a.ID_NPWPD) ID_NPWPD,
                                (SELECT x.NPWPD FROM BPHTB_TBL_DAT_SUBJEK x WHERE
                                x.ID_NPWPD = a.ID_NPWPD) NPWPD,
                                (SELECT x.NAMA FROM BPHTB_TBL_DAT_SUBJEK x WHERE
                                x.ID_NPWPD = a.ID_NPWPD) NAMAWP,
                                (SELECT x.ALAMAT FROM BPHTB_TBL_DAT_SUBJEK x WHERE
                                x.ID_NPWPD = a.ID_NPWPD) ALAMATWP,
                                b.*
                                FROM BPHTB_TBL_DAT_OBJEK a
                                JOIN TMP_DAT_SSPD_BPHTB b ON a.ID_NOPD = b.ID_NOPD
                                WHERE a.ID_NOPD = ?", [$id_nopd]);

        if (!$bphtb) {
            return redirect($this->routeHome);
        }
        $listSubjek = $this->_getListNamaSubjekBphtb($bphtb->id_nopd);
        if (isset($listSubjek['listnama'], $listSubjek['listnpwpd'])){
            $bphtb->namawp = $listSubjek['listnama'];
            $bphtb->npwpd = $listSubjek['listnpwpd'];
        }
        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();

        $dataKurangBayar = self::getNilaiKurangBayar($id_nopd, true);
        $infoLhp = $dataKurangBayar->lhp;
        $jumlahYangHarusDibayar = $dataKurangBayar->nilai;

        return view('bphtb.pembetulan.kodebayar', compact('bphtb', 'carabayar', 'jumlahYangHarusDibayar', 'infoLhp', 'path'));
    }

    private function _validasiBuatKodeBayar($request){
        $listBank = CaraBayar::where('isaktif', 1)->where('isaktif', 1)->get()->pluck('carabayarid');
        $validator = Validator::make($request->all(), [
            'bank' => ['required', Rule::in($listBank)],
        ], ['bank.in' => 'Metode Pembayaran Tidak Ditemukan.']);

        $validator->validate();
    }

    /** validasi buat kode bayar
     * $id_nopd integer
     * $isReturn boolean jika ingin return berupa boolean
     */
    private function _isValidBuatKodeBayarPembetulan($id_nopd, $isReturn = false){
        $pembetulanAktif = $this->_getPembetulanAktif($id_nopd);
        $statusPembetulan = $this->_getStatus($pembetulanAktif);
        if ($pembetulanAktif){
            $kodebayar = MBayarPajakNew::where('kodebayar', $pembetulanAktif->kodebayar)->first();
            // Cek apabila ada kodebayar aktif
            if ($kodebayar){
                $pembayaran = DatPembayaran::where('kode_bayar', $kodebayar->kodebayar)->count();
                $tglExpired = Carbon::createFromFormat('Y-m-d H:i:s', $kodebayar->tglpermohonan)->addDays(config('bprd.kode_bayar_expiry_after'));
                // apabila belum dibayar dan sudah lewat tanggal expired atau kodebayar sudah dibayar
                if ($pembayaran == 0 && Carbon::now()->lt($tglExpired) || $pembayaran > 0) {
                    if ($isReturn) return false;
                    Log::error('Gagal Buat kode bayar pembetulan, Terdapat Kodebayar yg masih aktif', ['context' => 'ebphtb-pembetulan', 'id_nopd' => $id_nopd]);
                    abort(redirect($this->routeHome)->with('error', 'Kodebayar BPHTB gagal dibuat, terdapat kodebayar yang masih aktif.'));
                }
            }
        }

        if (!$this->_isValidPembetulan($id_nopd) || !in_array($statusPembetulan, [PembetulanBphtb::STATUS_BELUM_BUAT_KODEBAYAR, PembetulanBphtb::STATUS_SUDAH_BUAT_KODEBAYAR])){
            if ($isReturn) return false;
            Log::error("Tidak Ditemukan Kodebayar pembetulan ", ['id_nopd' => $id_nopd, 'context' => 'ebphtb-pembetulan']);
            abort(redirect($this->routeHome)->with('error', 'Kodebayar BPHTB gagal dibuat data tidak ditemukan.'));
        }

        return true;
    }

    public function postKodebayar(Request $request, $id_nopd)
    {
        $this->_validasiBuatKodeBayar($request);
        $this->_isValidBuatKodeBayarPembetulan($id_nopd);

        $user = Auth::User();

        $lhp_formil = DatLhpFormil::where('id_nopd', $id_nopd)->first();

        if(empty($lhp_formil->id_lhp_formil)) {
            $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->join('BPHTB_TBL_DAT_SUBJEK_PRIBADI', 'BPHTB_TBL_DAT_SUBJEK_PRIBADI.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                            // ->join('BPHTB_VW_BPHTB_V_DAT_NJOP', 'BPHTB_TBL_DAT_OBJEK.nop_pbb', '=', 'BPHTB_VW_BPHTB_V_DAT_NJOP.nop')
                            ->join('TBL_REF_STATUS_BPHTB', 'TMP_DAT_SSPD_BPHTB.id_status_sspd', '=', 'TBL_REF_STATUS_BPHTB.id')
                            ->where('TMP_DAT_SSPD_BPHTB.id_nopd', $id_nopd)
                            ->where('TMP_DAT_SSPD_BPHTB.id_status_sspd', 9)
                            // ->where('TMP_DAT_SSPD_BPHTB.nip_petugas', $user->nik)
                            ->where('TMP_DAT_SSPD_BPHTB.id_jenis_objek',1)
                            ->first();

            if (!$bphtb) {
                // return redirect('ppat/objekpajak/bphtb');
                $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->join('BPHTB_TBL_DAT_SUBJEK_BADAN', 'BPHTB_TBL_DAT_SUBJEK_BADAN.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                            // ->join('BPHTB_VW_BPHTB_V_DAT_NJOP', 'BPHTB_TBL_DAT_OBJEK.nop_pbb', '=', 'BPHTB_VW_BPHTB_V_DAT_NJOP.nop')
                            ->join('TBL_REF_STATUS_BPHTB', 'TMP_DAT_SSPD_BPHTB.id_status_sspd', '=', 'TBL_REF_STATUS_BPHTB.id')
                            ->where('TMP_DAT_SSPD_BPHTB.id_nopd', $id_nopd)
                            ->where('TMP_DAT_SSPD_BPHTB.id_status_sspd', 9)
                            // ->where('TMP_DAT_SSPD_BPHTB.nip_petugas', $user->nik)
                            ->where('TMP_DAT_SSPD_BPHTB.id_jenis_objek', 1)
                            ->first();
            }
        } else {
            $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->join('BPHTB_TBL_DAT_SUBJEK_PRIBADI', 'BPHTB_TBL_DAT_SUBJEK_PRIBADI.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                            // ->join('BPHTB_VW_BPHTB_V_DAT_NJOP', 'BPHTB_TBL_DAT_OBJEK.nop_pbb', '=', 'BPHTB_VW_BPHTB_V_DAT_NJOP.nop')
                            ->join('TBL_REF_STATUS_BPHTB', 'TMP_DAT_SSPD_BPHTB.id_status_sspd', '=', 'TBL_REF_STATUS_BPHTB.id')
                            ->leftjoin('BPHTB_TBL_DAT_LHP_FORMIL', 'BPHTB_TBL_DAT_LHP_FORMIL.ID_NOPD', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->leftjoin('BPHTB_TBL_DAT_PELAYANAN_DETAIL', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->leftjoin('BPHTB_TBL_DAT_PELAYANAN', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.id_pelayanan', '=', 'BPHTB_TBL_DAT_PELAYANAN.id_pelayanan')
                            ->where('TMP_DAT_SSPD_BPHTB.id_nopd', $id_nopd)
                            ->where('BPHTB_TBL_DAT_PELAYANAN.id_status', 90025015)
                            // ->where('TMP_DAT_SSPD_BPHTB.id_status_sspd', 9)
                            // ->where('TMP_DAT_SSPD_BPHTB.nip_petugas', $user->nik)
                            // ->where('TMP_DAT_SSPD_BPHTB.id_jenis_objek',1)
                            ->first();

            if (!$bphtb) {
                // return redirect('ppat/objekpajak/bphtb');
                $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->join('BPHTB_TBL_DAT_SUBJEK_BADAN', 'BPHTB_TBL_DAT_SUBJEK_BADAN.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                            // ->join('BPHTB_VW_BPHTB_V_DAT_NJOP', 'BPHTB_TBL_DAT_OBJEK.nop_pbb', '=', 'BPHTB_VW_BPHTB_V_DAT_NJOP.nop')
                            ->join('TBL_REF_STATUS_BPHTB', 'TMP_DAT_SSPD_BPHTB.id_status_sspd', '=', 'TBL_REF_STATUS_BPHTB.id')
                            ->leftjoin('BPHTB_TBL_DAT_LHP_FORMIL', 'BPHTB_TBL_DAT_LHP_FORMIL.ID_NOPD', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->leftjoin('BPHTB_TBL_DAT_PELAYANAN_DETAIL', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->leftjoin('BPHTB_TBL_DAT_PELAYANAN', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.id_pelayanan', '=', 'BPHTB_TBL_DAT_PELAYANAN.id_pelayanan')
                            ->where('TMP_DAT_SSPD_BPHTB.id_nopd', $id_nopd)
                            ->where('BPHTB_TBL_DAT_PELAYANAN.id_status', 90025015)
                            // ->where('TMP_DAT_SSPD_BPHTB.id_status_sspd', 9)
                            // ->where('TMP_DAT_SSPD_BPHTB.nip_petugas', $user->nik)
                            // ->where('TMP_DAT_SSPD_BPHTB.id_jenis_objek', 1)
                            ->first();
            }
        }
        if (!$bphtb) {
            return redirect($this->routeHome);
        }

        $dataKurangBayar = self::getNilaiKurangBayar($id_nopd, true);
        $totalKurangBayar = $dataKurangBayar->nilai;
        $infoLhp = $dataKurangBayar->lhp;

        $kodebayar = DB::selectOne('select PEMBAYARAN.GENERATE_KODE_BAYAR(11) as KODE FROM DUAL');
        $dual_m = DB::selectOne('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL');
        try {
            DB::beginTransaction();
            $mbayarpajak = new MBayarPajak;
            $mbayarpajak->bayarpajakid = $dual_m->nextid;
            $mbayarpajak->kodebayar = $kodebayar->kode;
            $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
            $mbayarpajak->userid = $user->userid;
            $mbayarpajak->carabayarid = $request->bank;
            $mbayarpajak->status = 0;
            $mbayarpajak->kode = $id_nopd;
            $mbayarpajak->sspd_input = self::isUserPpat() ? 'PPAT' : 'WP';
            $sukses = $mbayarpajak->save();

            if ($sukses) {
                $dual_d = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
                $dbayarpajak = new DBayarPajak;
                $dbayarpajak->bayarpajakdetilid = $dual_d->nextid;
                $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                $dbayarpajak->pajakuserid = $user->userid;
                $dbayarpajak->nilai = $totalKurangBayar;
                $dbayarpajak->thnpajak = date('Y');
                $dbayarpajak->masapajak = date('n');
                $dbayarpajak->tanggal = date('Ymd');
                $dbayarpajak->tanggal = date('Ymd');
                $dbayarpajak->pokok = $infoLhp->nilai_kurang_bayar;
                $dbayarpajak->bunga = $infoLhp->bunga_kurang_bayar;
                $dbayarpajak->denda = $infoLhp->denda_kurang_bayar;
                $dbayarpajak->sanksi = $infoLhp->sanksi_kurang_bayar;
                $dbayarpajak->nopd = $id_nopd;
                $dbayarpajak->npwpd = 0;
                $dbayarpajak->no_skpd = 0;
                $dbayarpajak->kd_rekening = 4111101;
                $dbayarpajak->kd_bunga = 4149712001;
                $dbayarpajak->kd_denda = 4149712002;
                $dbayarpajak->kd_sanksi = 4149712003;
                $dbayarpajak->nama_objek = $bphtb->nama_wp.'NOP :'.$bphtb->nop;

                $objekpajak = $this->objekpajaknew($bphtb->nop);
                if (!empty($objekpajak->rt_op && !empty($objekpajak->rw_op))) {
                    $objekpajak->jalan_op = $objekpajak->jalan_op.' RT. '.$objekpajak->rt_op.' RW. '.$objekpajak->rw_op;
                }

                $dbayarpajak->alamat_objek = $objekpajak->jalan_op;
                $sukses = $sukses && $dbayarpajak->save();

                if ($sukses) {
                    $pembetulanAktif = $this->_getPembetulanAktif($id_nopd);
                    if (!$pembetulanAktif){
                        $user = Auth::User();
                        $pembetulanAktif = new PembetulanBphtb([
                            'id_nopd' => $id_nopd,
                            'jumlah_kurang_bayar' => $totalKurangBayar,
                            'status' => PembetulanBphtb::STATUS_SUDAH_BUAT_KODEBAYAR,
                            'kodebayar' => $mbayarpajak->kodebayar,
                        ]);

                        if (self::isUserPpat()){
                            $pembetulanAktif->user_id_ppat = $user->userid;
                        } else {
                            $pembetulanAktif->user_id = $user->userid;
                        }

                        $sukses = $sukses && $pembetulanAktif->save();
                    } else {
                        $sukses = $sukses && $pembetulanAktif->update([
                            'id_nopd' => $id_nopd,
                            'jumlah_kurang_bayar' => $totalKurangBayar,
                            'status' => PembetulanBphtb::STATUS_SUDAH_BUAT_KODEBAYAR,
                            'kodebayar' => $mbayarpajak->kodebayar,
                        ]);
                    }
                    $pdf = PDF::loadView('ppat.bphtb.invoice_preview_new', compact('mbayarpajak'));
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    if (self::isUserPpat()){
                        $folder = $user->nik.'depepe';
                        $bphtb->path = $pajakonlinefiles.'/Data-PPAT/'.$folder;
                    }else{
                        $folder = $user->nik_npwp_nokehakiman.'depepe';
                        $bphtb->path = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
                    }
                    // $pdf->save($bphtb->path.'/invoice_'.$id_nopd.'.pdf');
                }
            }

            if ($sukses){
                DB::commit();
                return redirect($this->_routePath.'/pembayaran/bphtb/pembetulan/invoice/'.$id_nopd);
            } else {
                throw new Exception('Gagal Buat kode bayar pembetulan');
            }
        } catch (Throwable $e) {
            DB::rollback();
            Log::error('Gagal Buat kode bayar pembetulan', ['context' => 'ebphtb-pembetulan', 'e' => $e ]);
            return redirect()->back()->withErrors(["Gagal membuat kode bayar kurang bayar, silahkan hubungi administrator."]);
        }
    }

    private function _getListNamaSubjekBphtb($id_nopd){
        $listSubjekBphtb = DatSubjekBphtb::with(['subjek'])->where('id_nopd', $id_nopd)->orderBy('id_subjek_bphtb')->get();
        if($listSubjekBphtb->count() > 0){
            $listSubjek = [
                'listnama' => $listSubjekBphtb->implode('subjek.nama'),
                'listnpwpd' => $listSubjekBphtb->implode('subjek.npwpd'),
            ];
            return $listSubjek;
        }

        return false;
    }

    public function getInvoice($id_nopd, $isPdf = false)
    {
        $path = $this->_routePath;
        $routeHome = $this->routeHome;
        $pembetulanAktif = $this->_getPembetulanAktif($id_nopd);

        $user = Auth::User();
        $mbayarpajak = MBayarPajakNew::join('VW_D_BAYAR_PAJAK', function($join) {
                $join->on('VW_D_BAYAR_PAJAK.NOPD', '=', 'VW_M_BAYAR_PAJAK.KODE');
                $join->on('VW_D_BAYAR_PAJAK.BAYARPAJAKID', '=', 'VW_M_BAYAR_PAJAK.BAYARPAJAKID');
            })
            ->where('kode', $id_nopd)
            ->where('kodebayar', $pembetulanAktif->kodebayar)
            ->where('userid', $user->userid);

        if (self::isUserPpat()){
            $mbayarpajak = $mbayarpajak->where(DB::raw("TRIM(sspd_input)"),'PPAT');
        } else {
            $mbayarpajak = $mbayarpajak->where(DB::raw("TRIM(sspd_input)"),'WP');
        }
        $mbayarpajak = $mbayarpajak->firstOrFail();

        $objek_pajak = DatObjek::join('DAT_SUBJEK', 'DAT_OBJEK.ID_NPWPD', '=', 'DAT_SUBJEK.ID_NPWPD')
                                ->join('DAT_SUBJEK_PRIBADI', 'DAT_SUBJEK.ID_NPWPD', '=', 'DAT_SUBJEK_PRIBADI.ID_NPWPD')
                                ->where('id_nopd', $id_nopd)->first();
                                $wwp = 1;
        if(!$objek_pajak){
            $objek_pajak = DatObjek::join('DAT_SUBJEK', 'DAT_OBJEK.ID_NPWPD', '=', 'DAT_SUBJEK.ID_NPWPD')
                                ->join('DAT_SUBJEK_BADAN', 'DAT_SUBJEK.ID_NPWPD', '=', 'DAT_SUBJEK_BADAN.ID_NPWPD')
                                ->where('id_nopd', $id_nopd)->first();
                                $wwp = 2;
        }

        $subjek_pajak = DatSubjek::where('id_npwpd', '=', $objek_pajak->id_npwpd)->first();

        $querys = BPHTBNEW::select('TMP_DAT_SSPD_BPHTB.*')->where('TMP_DAT_SSPD_BPHTB.id_nopd', $id_nopd)->first();

        $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                           ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                           ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $id_nopd)->first();

        if($bphtb->id_jenis_objek == 2){
            $ref_jenis_non = RefParam::select('id_param', 'lookup_id', 'nm_lookup', 'nom')->where('id_param', $bphtb->kd_perolehan)->where('status_aktif', 'Y')->first();
                if(isset($ref_jenis_non->nm_lookup)){
                    $bphtb->jenisperolehan = $ref_jenis_non->nm_lookup;
                }else{
                    $bphtb->jenisperolehan = "-";
                }
        } else if($bphtb->id_jenis_objek == 1){
            $ref_jenis = RefParam::select('id_param', 'lookup_id', 'nm_lookup', 'nom')->where('id_param', $bphtb->kd_perolehan)->where('status_aktif', 'Y')->first();
                if(isset($ref_jenis->nm_lookup)){
                    $bphtb->jenisperolehan = $ref_jenis->nm_lookup;
                }else{
                    $bphtb->jenisperolehan = "-";
                }
        }
        $tanggal = $mbayarpajak->tglpermohonan;
        $minggu_depan = date('d-m-Y H:i:s', strtotime('+2 week', strtotime($tanggal)));

        $listSubjek = $this->_getListNamaSubjekBphtb($id_nopd);
        if (isset($listSubjek['listnama'], $listSubjek['listnpwpd'])){
            $objek_pajak->nama = $listSubjek['listnama'];
        }

        if (!$mbayarpajak) {
            return redirect($routeHome);
        }

        if ($isPdf){
            $pdf = PDF::loadView('bphtb.pembetulan.invoice-pdf',compact('wwp','mbayarpajak', 'objek_pajak', 'querys', 'bphtb', 'minggu_depan', 'subjek_pajak','path'));
            return $pdf->stream('Cetak_Invoice_BPHTB_PPAT.pdf');
        }
        return view('bphtb.pembetulan.invoice', compact('wwp','mbayarpajak', 'objek_pajak', 'querys', 'bphtb', 'minggu_depan', 'subjek_pajak', 'path', 'routeHome'));
    }

    public function getInvoicePdf($id_nopd){
        return $this->getInvoice($id_nopd, true);
    }

    public function getCekPembayaran($id_nopd)
    {
        $data = [
            'valid'=>false,
            'message'=>'Data Pembayaran tidak ditemukan, silahkan coba kembali beberapa saat lagi!',
        ];

        $user = Auth::User();

        $pembetulanAktif = $this->_getPembetulanAktif($id_nopd);
        if ($pembetulanAktif){
            $mbayarpajak = MBayarPajakNew::where('kode', $id_nopd)
                ->where('kodebayar', $pembetulanAktif->kodebayar)
                ->where('userid', $user->userid);
            if (self::isUserPpat()){
                $mbayarpajak = $mbayarpajak->where(DB::raw("TRIM(sspd_input)"),'PPAT');
            } else {
                $mbayarpajak = $mbayarpajak->where(DB::raw("TRIM(sspd_input)"),'WP');
            }
            $mbayarpajak = $mbayarpajak->first();
            $pembayaran = $mbayarpajak ? DatPembayaran::where('kode_bayar', $mbayarpajak->kodebayar)->first() : null;
            if ($pembayaran && !empty($pembayaran->kode_bayar)) {
                if ($this->_getStatus($pembetulanAktif) == PembetulanBphtb::STATUS_SUDAH_BUAT_KODEBAYAR) {
                    $pembetulanAktif->update([
                        'status' => PembetulanBphtb::STATUS_SUDAH_BAYAR,
                    ]);
                    $data = [
                        'valid' => true,
                        'message' => 'Pembayaran Berhasil.',
                    ];
                }
            }
        }
        return json_encode($data);
    }

    private function _createBayarDummy($id_nopd)
    {
        $user = Auth::user();
        $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                           ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                           ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $id_nopd)->first();
        $dataKurangBayar = self::getNilaiKurangBayar($id_nopd, true);
        $kodebayar = MBayarPajak::where("kode", (string)$id_nopd)->first();

        if (isset($bphtb->id_nopd)) {
            $pembayaran = new DatPembayaran();
            $pembayaran->tahun_pajak = date('Y');
            $pembayaran->tgl_pembayaran = date('Y-m-d H:i:s');
            $pembayaran->id_jenis_pajak = $bphtb->id_jns_pajak;
            $pembayaran->id_tempat_pembayaran = 90022014;
            $pembayaran->id_jenis_setoran = $bphtb->id_jenis_setoran;
            $pembayaran->id_npwpd = $bphtb->id_npwpd;
            $pembayaran->id_nopd = $bphtb->id_nopd;
            $pembayaran->kd_pengesahan = $this->generateNTpd();
            $pembayaran->npwpd = $bphtb->npwpd;
            $pembayaran->nopd = $bphtb->nopd;
            $pembayaran->nama_wp = $bphtb->nama;
            $pembayaran->alamat_wp = $bphtb->alamat;
            $pembayaran->jml_yg_dibayar = $dataKurangBayar->nilai;
            $pembayaran->jml_pokok = $dataKurangBayar->lhp->nilai_kurang_bayar;
            $pembayaran->jml_sanksi = $dataKurangBayar->lhp->sanksi_kurang_bayar;
            $pembayaran->jml_denda = $dataKurangBayar->lhp->denda_kurang_bayar;
            $pembayaran->jml_bunga = $dataKurangBayar->lhp->bunga_kurang_bayar;
            $pembayaran->nip_petugas = $user->nik;
            $pembayaran->kode_bayar = $kodebayar->kodebayar;
            $pembayaran->save();

            return $pembayaran;
        } else {
            return Redirect::to('ppat/objekpajak/bphtb')->with('error', 'Pembayaran BPHTB Gagal.');
        }

    }

    private function _generateNomorPelayanan(){
        $unit_id = str_pad(Auth::user()->kantorid, 4, 0, STR_PAD_LEFT); // 4
        $jenispajak = str_pad(11, 2, 0, STR_PAD_LEFT); //2
        $jenispelayanan = str_pad(1, 2, 0, STR_PAD_LEFT); //2
        $tahunbulan = date('ym');
        $format = "$unit_id$jenispajak$jenispelayanan$tahunbulan";
        $nopel = DatPenomoran::generateNomor('NOPEL', $format, 4);

        return $nopel;
    }

    public function getUploadBerkas($id_nopd)
    {
        $path = $this->_routePath;
        $this->_isValidUploadBerkas($id_nopd);

        $user = Auth::User();

        $data_tmp = DB::table('BPHTB_TBL_DAT_OBJEK AS dat_objek')
        ->join('BPHTB_TBL_DAT_SUBJEK as dat_subjek', 'dat_subjek.ID_NPWPD', '=', 'dat_objek.ID_NPWPD')
        ->join('TMP_DAT_SSPD_BPHTB as bphtb', 'bphtb.ID_NOPD', '=', 'dat_objek.ID_NOPD')
        ->where('dat_objek.ID_NOPD', $id_nopd)
        ->first();

        $dtaktap = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB')->where('id_nopd', $id_nopd)->first();

        $dtakta = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB as a')
            ->join('BPHTB_TBL_REF_PARAM as b', 'b.id_param', '=', 'a.id_akta')->where('a.id_nopd', $id_nopd)->first();

        $dtsertifikat = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB as a')
            ->join('BPHTB_TBL_REF_PARAM as b', 'b.id_param', '=', 'a.id_sertipikat')->where('a.id_nopd', $id_nopd)->first();
        $objek_pajak = $this->objekpajaknew($data_tmp->nop_pbb);

        $ref_jenis = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '3' AND status_aktif = 'Y'");
        $ref_akta = DB::select("SELECT id_param, lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '2' AND status_aktif = 'Y'");
        $ref_hak = DB::select("SELECT id_param, lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '4' AND status_aktif = 'Y'");
        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->whereIn('id_jenis_pajak', array('11'))->get();
        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();

        $pembetulanAktif = $this->_getPembetulanAktif($id_nopd);

        // $detailpembayaran = DatPembayaran::where('kode_bayar', $pembetulanAktif->kodebayar)->firstOrFail();
        // $detailpembayaran = DatPembayaran::whereRaw("COALESCE(kode_bayar,kd_pengesahan) = '".$pembetulanAktif->kodebayar."'")->firstOrFail();
        $detailpembayaran = DatPembayaran::whereRaw("COALESCE(kode_bayar,kd_pengesahan) = '".$pembetulanAktif->kodebayar."'")->first();
        if(empty($detailpembayaran)) {
            $detailpembayaran = DatPembayaran::where("kd_pengesahan", $pembetulanAktif->kodebayar)->first();
            if(empty($detailpembayaran)) {
                $detailpembayaran = DatPembayaran::where("id_nopd", $id_nopd)->orderBy('id_bayar', 'DESC')->first();
            }
        }
        $detailpembayaran->tgl_pembayaran = date('d/m/Y', strtotime($detailpembayaran->tgl_pembayaran));
        $datepem = str_replace('/', '-', $detailpembayaran->tgl_pembayaran);
        $detailpembayaran->tgl_pembayaran_new = date('Y-m-d', strtotime($datepem));
        $generate_ntpd = $detailpembayaran->kd_pengesahan;
        $tempat_pembayaran = RefParam::where("id_param", $detailpembayaran->id_tempat_pembayaran)->first();

        $nopel = $this->_generateNomorPelayanan();
        $tgl_pelayanan = date("d/m/Y");

        $datpelayanan = $this->_getJenisPelayanan();
        $jenis_pelayanan = $datpelayanan->pluck('nama', 'id_jns_pelayanan')->toArray();

        $jenis_pelayanan_detail = [];
        $firstPelayanan = $datpelayanan->first();
        if ($firstPelayanan){
            $jenis_pelayanan_detail = $this->_getJenisPelayananDetail($firstPelayanan->id_jns_pelayanan)
                ->pluck('nm_pelayanan_detail', 'id_jns_pelayanan_det')
                ->toArray();
        }

        $selectedID = 71;
        $kd_kec = '031';
        $kd_kel = '001';

        return view('bphtb.pembetulan.upload-berkas', compact('kd_kec','kd_kel','selectedID','user','jenisPajak','jeniskantor', 'objek_pajak', 'data_tmp','ref_jenis', 'ref_akta', 'ref_hak', 'generate_ntpd', 'nopel', 'detailpembayaran', 'id_nopd', 'tgl_pelayanan', 'jenis_pelayanan', 'jenis_pelayanan_detail', 'tempat_pembayaran', 'dtaktap', 'dtakta' , 'dtsertifikat', 'path'));
    }

    private function _getJenisPelayanan(){
        return RefJenisPelayananCT::where('id_jns_pajak', 11)->where('status_aktif', 'Y')->where('urut', 2)->get();
    }

    private function _getJenisPelayananDetail($idJenisPelayanan){
        if ($idJenisPelayanan)
            return  DB::table('REF_JENIS_PELAYANAN_DETAIL_CORE')
                ->where('id_jns_pelayanan', $idJenisPelayanan)
                ->where('id_jns_pelayanan_det', '1100200')
                ->where('status_aktif', 'Y')
                ->orderBy('urut', 'asc')
                ->orderBy('urut_detail_pelayanan', 'asc')->get();
        return null;
    }

    private function _getDokumenTemplate($jenis_pelayanan_detail){
        $template =  DB::selectOne('SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL WHERE ID_JNS_PAJAK = 11 AND URUT_PELAYANAN = ? AND URUT_DETAIL_PELAYANAN = ?', [$jenis_pelayanan_detail->urut, $jenis_pelayanan_detail->urut_detail_pelayanan]);
        return collect([$template])->map(function($template, $key) {
            $template->ket_optional = $key == 0 ? 0 : 0;
            return $template;
        });
    }

    public function getListDokumen(Request $request) {
        $pelayanan = $request->pelayanan;
        $pelayananDetail = $request->detail;

        $jenis_pelayanan_detail = DB::table('REF_JENIS_PELAYANAN_DETAIL_CORE')
            ->where('id_jns_pelayanan', $pelayanan)
            ->where('id_jns_pelayanan_det', $pelayananDetail)
            ->where('status_aktif', 'Y')
            ->orderBy('urut', 'asc')
            ->orderBy('urut_detail_pelayanan', 'asc')->first();

        $html = '';
        $dokpel = $this->_getDokumenTemplate($jenis_pelayanan_detail);
        foreach ($dokpel as $dokumen) {
            $required = $dokumen->ket_optional == '1' ? 'required = "required"' : '';
            $required_span = $dokumen->ket_optional == '1' ? '<span class="col-red">*</span>' : '';

            $html .= '<div class="row clearfix">
                            <div class="col-xs-12">
                                <div style="width: 100px; float: left; margin-right: 15px;">
                                    <img src="" class="img-responsive thumbnail" id="dokumen_photo'.$dokumen->id_template_dok_pel.'" style="width: 100px; cursor: pointer;" onclick="upload_dokumen('.$dokumen->id_template_dok_pel.');">
                                    <input type="file" name="dokumen['.$dokumen->id_template_dok_pel.']" id="dokumen'.$dokumen->id_template_dok_pel.'"
                                    style="display: none;"  '.$required.' />
                                </div>
                                <div style="float: left;">
                                    <a href="javascript:void(0);" onclick="upload_dokumen('.$dokumen->id_template_dok_pel.');"><strong>'.$dokumen->lampiran_dokumen. ' ' . $dokumen->nm_sub_detail .'</strong></a> '. $required_span .'<br>
                                    <span id="filename_dokumen'.$dokumen->id_template_dok_pel.'"></span>
                                </div>
                            </div>
                        </div>';
        }
        $data['html'] = $html;
        return json_encode($data);
    }

    private function _validasiUploadBerkas(Request $request){
        $jenisPelayanan = $this->_getJenisPelayanan()->pluck('id_jns_pelayanan');
        $jenisPelayananDetail = $this->_getJenisPelayananDetail($request->pelayananid);

        $jenisPelayananDetailPilihan = $jenisPelayananDetail->where('id_jns_pelayanan_det', '=', $request->pelayanansubid)->first();
        $rules = [
            'pelayananid' => ['required', Rule::in($jenisPelayanan)],
            'pelayanansubid' => ['required', Rule::in($jenisPelayananDetail->pluck('id_jns_pelayanan_det'))],
        ];
        $messageAttributes = [
            'pelayananid' => 'Jenis Pelayanan',
            'pelayanansubid' => 'Jenis Sub Pelayanan',
        ];
        $listDokumen = $this->_getDokumenTemplate($jenisPelayananDetailPilihan);

        foreach ($listDokumen as $dokumen){
            $rules['dokumen.'.$dokumen->id_template_dok_pel] = [$dokumen->ket_optional == 0 ? '' : 'required', 'mimes:jpg,jpeg,png,pdf','max:3000'];
            $messageAttributes['dokumen.'.$dokumen->id_template_dok_pel] = 'Dokumen '.$dokumen->lampiran_dokumen. ' ' . $dokumen->nm_sub_detail ;
        }

        $validator = Validator::make($request->all(),
        $rules,
        [
            'mimes' => ':attribute harus file dengan tipe: :values.',
            'max' => ':attribute tidak boleh lebih besar :max kilobytes.'
        ],
        $messageAttributes);

        $validator->validate();
    }

    private function _isValidUploadBerkas($id_nopd){
        if (!$this->_isValidPembetulan($id_nopd) || $this->_getStatus($this->_getPembetulanAktif($id_nopd)) != PembetulanBphtb::STATUS_SUDAH_BAYAR){
            Log::error("Upload Berkas Pembetulan tidak ditemukan.", ['id_nopd' => $id_nopd, 'context' => 'ebphtb-pembetulan-upload-berkas']);
            return abort(redirect()->to('ppat/objekpajak/bphtb')
                ->with('error', 'Upload Berkas Pembetulan tidak ditemukan.'));
        }
    }

    public function postUploadBerkas(Request $request, $id_nopd){

        $this->_validasiUploadBerkas($request);

        $this->_isValidUploadBerkas($id_nopd);

        if ($this->_insertToCoretax($request, $id_nopd)){
            return redirect($this->routeHome)->with('success', 'Data BPHTB berhasil ditambahkan.');
        }

        return redirect($this->_routePath.'/pelayanan/bphtb/pembetulan/upload-berkas/'.$id_nopd)->with('error', 'Gagal Simpan Pelayanan Pembetulan.');
    }

    private function _insertToCoretax(Request $request, $id_nopd)
    {
        $lhp_formil = DatLhpFormil::where('id_nopd', $id_nopd)->first();

        if(!empty($lhp_formil->id_lhp_formil)) {
            $objekPelaporanSebelumnya = DatObjekBphtb::where('id_nopd', $id_nopd)
                ->join('dat_pelayanan', 'dat_pelayanan.id_pelayanan', 'dat_objek_bphtb.id_pelayanan')
                ->where('id_jenis_pelayanan_det', '1100102')
                ->orderBy('id_nopd_bphtb', 'desc')->first();
        } else {
            $objekPelaporanSebelumnya = DatObjekBphtb::where('id_nopd', $id_nopd)
                ->join('dat_pelayanan', 'dat_pelayanan.id_pelayanan', 'dat_objek_bphtb.id_pelayanan')
                ->where('id_jenis_pelayanan_det', '1100100')
                ->orderBy('id_nopd_bphtb', 'desc')->first();
        }

        $nilaiKurangBayar = self::getNilaiKurangBayar($id_nopd);
        $pembetulan = $this->_getPembetulanAktif($id_nopd);

        $pelayanan = DatPelayanan::where('id_pelayanan', $objekPelaporanSebelumnya->id_pelayanan)->first();
        $pelayananDetail = DatPelayananDetail::where('id_pelayanan', $objekPelaporanSebelumnya->id_pelayanan)->first();

        $idJenisPelayanan = $request->input('pelayananid');
        $idJenisPelayananDet = $request->input('pelayanansubid');
        $tglPelayanan = date("Y-m-d");
        $tglPerkiraanSelesai = DatPelayanan::getDurasi($tglPelayanan, $pelayanan->id_jenis_pajak, $idJenisPelayananDet);
        $noPelayanan = $this->_generateNomorPelayanan();

        $jenisPelayananDetail = DB::table('REF_JENIS_PELAYANAN_DETAIL_CORE')
            ->where('id_jns_pelayanan', $idJenisPelayanan)
            ->where('id_jns_pelayanan_det', $idJenisPelayananDet)
            ->where('status_aktif', 'Y')
            ->orderBy('urut', 'asc')
            ->orderBy('urut_detail_pelayanan', 'asc')->first();

        try{
            DB::connection('coretax')->beginTransaction();
            $pelayananBaru = new DatPelayanan([
                "id_npwpd" => $pelayanan->id_npwpd,
                "id_jenis_pajak" => $pelayanan->id_jenis_pajak,
                "id_unit" => $pelayanan->id_unit,
                "no_pelayanan" => $noPelayanan,
                "tgl_pelayanan" => $tglPelayanan,
                "no_srt_permohonan" => null,
                "tgl_surat_permohonan" => $tglPelayanan,
                "nama_pemohon" => $pelayanan->nama_pemohon,
                "alamat_pemohon" => $pelayanan->alamat_pemohon,
                "keterangan" => null,
                "catatan_pelayanan" => $request->catatan,
                "id_kolektif" => $pelayanan->id_kolektif,
                "tgl_terima_dokumen_wp" => $tglPelayanan,
                "tgl_perkiraan_selesai" => $tglPerkiraanSelesai,
                "id_jenis_perolehan" => $pelayanan->id_jenis_perolehan,
                // "id_status" => '',
                "tgl_rekam" => date('Y-m-d H:i:s'),
                "tgl_upd" => null,
                "nip_petugas" => 'eBPHTB',
                "id_jenis_pelayanan" => $idJenisPelayanan,
                "id_jenis_pelayanan_det" => $idJenisPelayananDet,
                // "status_kirim" => $pelayanan->status_kirim,
                // "source_pajak" => $pelayanan->source_pajak,
                "asal_permohonan" => $pelayanan->asal_permohonan,
                "email_pemohon" => $pelayanan->email_pemohon,
                // "source_pelayanan" => $pelayanan->source_pelayanan,
                "nohp_pemohon" => $pelayanan->nohp_pemohon,
            ]);

            $success = $pelayananBaru->save();
            $success = $success && $pelayananBaru->ID_PELAYANAN;

            $pelayananDetailBaru = new DatPelayananDetail([
                "id_pelayanan" => $pelayananBaru->ID_PELAYANAN,
                "id_nopd" => $pelayananDetail->id_nopd,
                "id_npwpd" => $pelayananDetail->id_npwpd,
                "id_jenis_pajak" => $pelayananDetail->id_jenis_pajak,
                "id_jenis_pelayanan" => $idJenisPelayanan,
                "id_unit" => $pelayananDetail->id_unit,
                "id_wil" => $pelayananDetail->id_wil,
                "no_pelayanan" => $pelayananBaru->no_pelayanan,
                "no_pelayanan_old" => null,
                "nopd" => $pelayananDetail->nopd,
                "nopd_new" => $pelayananDetail->nopd_new,
                "nop_pbb" => $pelayananDetail->nop_pbb,
                "tahun_pajak" => $pelayananDetail->tahun_pajak,
                "masa_pajak_awal" => $pelayananDetail->masa_pajak_awal,
                "masa_pajak_akhir" => $pelayananDetail->masa_pajak_akhir,
                "id_lhp" => $pelayananDetail->id_lhp,
                "tgl_rekam" => $tglPelayanan,
                "tgl_upd" => $tglPelayanan,
                "nip_petugas" => "eBPHTB",
                "id_jenis_pelayanan_det" => $idJenisPelayananDet,
                "id_stpd" => null,
                "lama_angsuran" => null,
                "id_angsuran" => null,
                "source_pajak" => null,
            ]);

            $success = $success && $pelayananDetailBaru->save();

            $dataPelayananProses = DB::select("SELECT ? as ID_JENIS_PELAYANAN_DET ,(CASE WHEN URUTAN=1 OR URUTAN=2 THEN ? ELSE NULL END) NIP_PETUGAS,? as ID_PELAYANAN,? as ID_JENIS_PAJAK,? as ID_JENIS_PELAYANAN, URUTAN,NAMA as NAMA_SOP,DESKRIPSI as DESKRIPSI_SOP, '90025001' as ID_STATUS,(CASE WHEN URUTAN=1 OR URUTAN=2 OR URUTAN =3 THEN SYSDATE ELSE NULL END) MULAI,(CASE WHEN URUTAN=1 OR URUTAN=2 THEN SYSDATE ELSE NULL END) SELESAI,(CASE WHEN URUTAN=1 OR URUTAN =2 THEN 0 ELSE NULL END) DURASI,(CASE WHEN URUTAN=3 THEN 1 ELSE 0 END) STATUS_AKTIF
                FROM BPHTB_TBL_REF_TEMPLATE_PELAYANAN WHERE ID_JNS_PELAYANAN_DET=?", [$idJenisPelayananDet, 'eBPHTB', $pelayananDetailBaru->id_pelayanan, $pelayananDetailBaru->id_jenis_pajak, $idJenisPelayanan, $idJenisPelayananDet]);

            $dataPelayananProses = array_map(function ($value) {
                return (array)$value;
            }, $dataPelayananProses);

            $success = $success && DatPelayananProses::insert($dataPelayananProses);

            // $hcp = new HCPHelper([
            //     'base_url' => config('bprd.hcp.coretax.api_url'),
            //     'username' => config('bprd.hcp.coretax.api_username'),
            //     'password' => config('bprd.hcp.coretax.api_password'),
            //     'path' => config('bprd.hcp.coretax.api_path'),
            //     'auth' => config('bprd.hcp.coretax.api_auth')
            // ]);

            // foreach ($this->_getDokumenTemplate($jenisPelayananDetail) as $dok) {
            //     if ($request->hasFile('dokumen.'.$dok->id_template_dok_pel)) {
            //         $dokumen = $request->file('dokumen.'.$dok->id_template_dok_pel);
            //         $ext = $dokumen->getClientOriginalExtension();
            //         $detail = $dok->nm_sub_detail ? " ($dok->nm_sub_detail)" : "";
            //         $ext = $ext == 'bin' ? 'pdf' : $ext;
            //         $contentType = $ext == 'bin' ? "application/pdf" :  $dokumen->getMimeType();
            //         $filename = str_replace(" ", "_", "Unggah " . preg_replace("/[^A-Za-z0-9 -]/", "", $dok->lampiran_dokumen . $detail)) . ".$ext";
            //         $pathHcp = "/" . $pelayananDetailBaru->nopd_new . "/PELAYANAN/" . $pelayananBaru->no_pelayanan;
            //         $pathHcp_filename = $pathHcp . '/' . $filename;

            //         //upload file
            //         $response = $hcp->putFile($dokumen, $pathHcp, $filename);
            //         if ($response['error']) {
            //             Log::error($response, ['context' => 'ebphtb-upload-dokumen']);
            //             $success = false;
            //             break;
            //         }

            //         $pelayanan_lampiran = array(
            //             'id_pelayanan' => $pelayananDetailBaru->id_pelayanan,
            //             'id_pelayanan_detail' => $pelayananDetailBaru->id_pelayanan_detail,
            //             'id_template_dok_pel' => $dok->id_template_dok_pel,
            //             'id_jenis_dokumen' => $dok->id_jenis_dokumen,
            //             'no_pelayanan' => $pelayananBaru->no_pelayanan,
            //             'nip_petugas' => 'eBPHTB',
            //             'file_name' => $filename,
            //             'path_file' => $pathHcp_filename,
            //             'file_name' => $filename,
            //             'flag_upload' => 'Y',
            //         );
            //         $success = $success && DatPelayananLampiran::insert($pelayanan_lampiran);

            //         if (!$success){
            //             break;
            //         }
            //     }
            // }

            $verifikasiObjekSebelumnya = $pelayanan->lhpBphtb;

            // $pembayaran = DatPembayaran::where('kode_bayar' , $pembetulan->kodebayar)->first();
            $pembayaran = DatPembayaran::whereRaw("COALESCE(kode_bayar,kd_pengesahan) = '".$pembetulan->kodebayar."'")->first();
            if(empty($pembayaran)) {
                $pembayaran = DatPembayaran::where("kd_pengesahan", $pembetulan->kodebayar)->first();
                if(empty($pembayaran)) {
                    $pembayaran = DatPembayaran::where("id_nopd", $pelayananDetailBaru->id_nopd)->orderBy('id_bayar', 'DESC')->first();
                }
            }

            if (!empty($pembayaran->id_nopd) && $pembayaran->id_nopd != $pelayananDetailBaru->id_nopd){
                $success = false;
                throw new Exception("Data Pembayaran untuk Kodebayar tidak sesuai dengan NOPD yang terdaftar.");
            }

            $success = $success && $pembayaran->update([
                // 'id_npwpd' => $pelayananDetailBaru->id_npwpd,
                'id_nopd' => $pelayananDetailBaru->id_nopd,
                // 'npwpd' => $this->subjek->npwpd_new,
                // 'id_unit' => $pelayananDetailBaru->id_unit,
            ]);

            $nilaiBayarSblmnya = DatObjekBphtb::selectRaw('SUM(NILAI_TOTAL_DIBAYAR) as TOTAL,SUM(NILAI_POKOK) as POKOK
                        ,SUM(NILAI_BUNGA) AS BUNGA,SUM(NILAI_DENDA) as DENDA,SUM(NILAI_SANKSI) as SANKSI')->where('id_nopd', $objekPelaporanSebelumnya->id_nopd)->first();

            $sspdke = 1;
            if(!empty($objekPelaporanSebelumnya->sspd_ke)){
                $sspdke = $objekPelaporanSebelumnya->sspd_ke;
            }
            $sspdke++;

            $objekPelaporanBaru = new DatObjekBphtb([
                "id_nopd" => $objekPelaporanSebelumnya->id_nopd,
                "id_wil" => $objekPelaporanSebelumnya->id_wil,
                "hrgtransaksi" => $verifikasiObjekSebelumnya->hrgtransaksi,
                "npop" => $verifikasiObjekSebelumnya->npop,
                "npoptkp" => $verifikasiObjekSebelumnya->npoptkp,
                "npopkp" => $verifikasiObjekSebelumnya->npopkp,
                "luasbangunan" => $verifikasiObjekSebelumnya->luasbangunan,
                "njopbangunanm2" => $verifikasiObjekSebelumnya->njopbangunanm2,
                "njopbangunan" => $verifikasiObjekSebelumnya->njopbangunan,
                "no_form_sspd" => $noPelayanan,
                "nourut" => null,
                "tgl_akta" =>  $objekPelaporanSebelumnya->tgl_akta,
                "sspd_ke" => $sspdke,
                // "tgl_rekam" => "2022-09-26 08:26:51 +07:00",
                // "tgl_upd" => "2022-09-26 08:26:51 +07:00",
                "kd_perolehan" => $objekPelaporanSebelumnya->kd_perolehan, // Perhitungan Sendiri
                "no_register" => $noPelayanan,
                "tgl_register" => $tglPelayanan,
                "tgl_sspd" => $tglPelayanan,
                "id_nilai_transaksi" => $verifikasiObjekSebelumnya->id_nilai_transaksi,
                "id_akta" => $objekPelaporanSebelumnya->id_akta,
                "no_akta" => $objekPelaporanSebelumnya->no_akta,
                "tgl_terima_akta" => $objekPelaporanSebelumnya->tgl_terima_akta,
                "id_sertipikat" => $objekPelaporanSebelumnya->id_sertipikat,
                "tgl_sertipikat" => $objekPelaporanSebelumnya->tgl_sertipikat,
                "no_sertipikat" => $objekPelaporanSebelumnya->no_sertipikat,
                "id_aphb" => $objekPelaporanSebelumnya->id_aphb,
                "pembagi_aphb" => $objekPelaporanSebelumnya->pembagi_aphb,
                "nilai_aphb" => $objekPelaporanSebelumnya->nilai_aphb,
                "id_transaksi_lelang" => $verifikasiObjekSebelumnya->id_transaksi_lelang,
                "no_risalah_lelang" => $objekPelaporanSebelumnya->no_risalah_lelang,
                "tgl_risalah_lelang" => $objekPelaporanSebelumnya->tgl_risalah_lelang,
                "nilai_lelang" => $verifikasiObjekSebelumnya->nilai_lelang,
                "luas_bumi" => $verifikasiObjekSebelumnya->luas_bumi,
                "njopbumim2" => $verifikasiObjekSebelumnya->njopbumim2,
                "njopbumi" => $verifikasiObjekSebelumnya->njopbumi,
                "luasbumibersama" => $verifikasiObjekSebelumnya->luasbumibersama,
                "njopbumibersamam2" => $verifikasiObjekSebelumnya->njopbumibersamam2,
                "njopbumibersama" => $verifikasiObjekSebelumnya->njopbumibersama,
                "luasbangunanbersama" => $verifikasiObjekSebelumnya->luasbangunanbersama,
                "njopbangunanbersamam2" => $verifikasiObjekSebelumnya->njopbangunanbersamam2,
                "njopbangunanbersama" => $verifikasiObjekSebelumnya->njopbangunanbersama,
                "id_jenis_njop" => $verifikasiObjekSebelumnya->id_jenis_njop,
                "no_sk_njop" => $verifikasiObjekSebelumnya->no_sk_njop,
                "tahun_njop" => $verifikasiObjekSebelumnya->tahun_njop,
                "njop_total" => $verifikasiObjekSebelumnya->njop_total,
                "id_jenis_penjual" => $objekPelaporanSebelumnya->id_jenis_penjual,
                "nik_penjual" => $objekPelaporanSebelumnya->nik_penjual,
                "npwp_penjual" => $objekPelaporanSebelumnya->npwp_penjual,
                "nama_penjual" => $objekPelaporanSebelumnya->nama_penjual,
                "alamat_penjual" => $objekPelaporanSebelumnya->alamat_penjual,
                "dpp" => $verifikasiObjekSebelumnya->dpp,
                "tarif" => $verifikasiObjekSebelumnya->tarif,
                "bphtb_terutang" => $verifikasiObjekSebelumnya->bphtb_terutang,
                "id_pengenaan_sspd" => $verifikasiObjekSebelumnya->id_pengenaan_sspd,
                "persen_pengenaan_sspd" => $verifikasiObjekSebelumnya->persen_pengenaan_sspd,
                "nilai_pengenaan_sspd" => $verifikasiObjekSebelumnya->nilai_pengenaan_sspd,
                "bphtb_harus_dibayar_sspd" => $verifikasiObjekSebelumnya->nilai_kurang_bayar,
                "nik_ppat" => $objekPelaporanSebelumnya->nik_ppat,
                "nama_ppat" => $objekPelaporanSebelumnya->nama_ppat,
                "id_jenis_setoran" => $objekPelaporanSebelumnya->id_jenis_setoran,
                "ntpd" => $pembayaran->kd_pengesahan,
                "bank" => $pembayaran->id_tempat_pembayaran,
                "tgl_bayar" => $pembayaran->tgl_pembayaran,
                "nilai_total_dibayar" => $pembayaran->jml_yg_dibayar,
                "nilai_pokok" => $pembayaran->jml_pokok,
                "nilai_bunga" => $pembayaran->jml_bunga,
                "nilai_sanksi" => $pembayaran->jml_sanksi,
                "nilai_denda" => $pembayaran->jml_denda,
                "no_ketetapan" => $verifikasiObjekSebelumnya->no_ketetapan,
                "tgl_ketetapan" => $verifikasiObjekSebelumnya->tgl_ketetapan,
                "nilai_ketetapan" => $verifikasiObjekSebelumnya->nilai_ketetapan,
                "persen_pengurangan" => $verifikasiObjekSebelumnya->persen_pengurangan,
                "nilai_pengurangan" => $verifikasiObjekSebelumnya->nilai_pengurangan,
                "alasan_pengurangan" => $verifikasiObjekSebelumnya->alasan_pengurangan,
                "id_status_sspd" => $verifikasiObjekSebelumnya->id_status_sspd,
                "nip_petugas" => "eBPHTB",
                "lat_objek" => $verifikasiObjekSebelumnya->lat,
                "long_objek" => $verifikasiObjekSebelumnya->longt,
                "keterangan_tambahan" => $objekPelaporanSebelumnya->keterangan_tambahan,
                "npwp_ppat" => $objekPelaporanSebelumnya->npwp_ppat,
                "id_pelayanan" => $pelayananDetailBaru->id_pelayanan,
                "no_sk_ppat" => $objekPelaporanSebelumnya->no_sk_ppat,
                "nilai_total_dibayar_sebelumnya" => $nilaiBayarSblmnya->total,
                "nilai_pokok_sebelumnya" => $nilaiBayarSblmnya->pokok,
                "nilai_bunga_sebelumnya" => $nilaiBayarSblmnya->bunga,
                "nilai_sanksi_sebelumnya" => $nilaiBayarSblmnya->sanksi,
                "nilai_denda_sebelumnya" => $nilaiBayarSblmnya->denda,
                "id_jenis_keringanan" => $verifikasiObjekSebelumnya->id_jenis_keringanan,
                "persen_keringanan" => $verifikasiObjekSebelumnya->persen_keringanan,
                "nilai_keringanan" => $verifikasiObjekSebelumnya->nilai_keringanan,
                "source_pajak" => $verifikasiObjekSebelumnya->source_pajak,
            ]);
            $success = $success && $objekPelaporanBaru->save();

            if ($success){
                $success = $success && $pembetulan->update([
                    'status' => PembetulanBphtb::STATUS_KIRIM_BERKAS,
                    'no_pelayanan' => $pelayananBaru->no_pelayanan,
                ]);

                DB::connection('coretax')->commit();
                return true;
            } else {
                throw new Exception("Proses Simpan Pelayanan Gagal.");
            }
        } catch (Exception $e){
            Log::error($e, ['context' => 'pembetulan-ebphtb']);
            DB::connection('coretax')->rollBack();
        }

        return false;
    }

    public static function getDetail($id_nopd){

        $dataKurangBayar = self::getNilaiKurangBayar($id_nopd, true);
        if ($dataKurangBayar && $infoLhp = $dataKurangBayar->lhp){
            $bphtb = (object) [];
            $bphtb->luas_bumi = fnumber($infoLhp->luas_bumi);
            $bphtb->luasbangunan = fnumber($infoLhp->luasbangunan);
            $bphtb->luas_bumi_bersama = fnumber($infoLhp->luasbumibersama);
            $bphtb->luasbangunanbersama = fnumber($infoLhp->luasbangunanbersama);
            $bphtb->njopbumi = fnumber($infoLhp->njopbumi);
            $bphtb->njopbangunan = fnumber($infoLhp->njopbangunan);
            $bphtb->njopbumibersama = fnumber($infoLhp->njopbumibersama);
            $bphtb->njopbangunanbersama = fnumber($infoLhp->njopbangunanbersama);
            $bphtb->njopbumim2 = fnumber($infoLhp->njopbumim2);
            $bphtb->njopbangunanm2 = fnumber($infoLhp->njopbangunanm2);
            $bphtb->njopbumibersamam2 = fnumber($infoLhp->njopbumibersamam2);
            $bphtb->njopbangunanbersamam2 = fnumber($infoLhp->njopbangunanbersamam2);
            $bphtb->njop_total = fnumber($infoLhp->njop_total);
            $bphtb->hrgtransaksi = fnumber($infoLhp->hrgtransaksi);
            $bphtb->id_aphb = $infoLhp->id_aphb;
            $bphtb->pembagi_aphb = $infoLhp->pembagi_aphb;
            $bphtb->nilai_aphb = fnumber($infoLhp->nilai_aphb);
            $bphtb->npop = fnumber($infoLhp->npop);
            $bphtb->npopkp = fnumber($infoLhp->npopkp);
            $bphtb->npoptkp = fnumber($infoLhp->npoptkp);
            $bphtb->bphtb_terutang = fnumber($infoLhp->bphtb_terutang);
            $bphtb->nilai_pengenaan_sspd = fnumber($infoLhp->nilai_pengenaan_sspd);
            $bphtb->terbilangbphtb = strtoupper(terbilang($dataKurangBayar->nilai,' rupiah'));
            $bphtb->bphtb_harus_dibayar_sspd = fnumber($dataKurangBayar->nilai);
            $bphtb->persen_pengurangan = fnumber($infoLhp->persen_pengurangan);
            $bphtb->nilai_pengurangan = fnumber($infoLhp->nilai_pengurangan);

            $ref_jenis_aphb = RefParam::select('id_param','lookup_id','nm_lookup', 'nom')->where('id_param', $bphtb->id_aphb)->where('jenis_id', 11)->where('group_id', '1')->where('status_aktif', 'Y')->first();
            if(isset($ref_jenis_aphb->nm_lookup)){
                $bphtb->aphb = $ref_jenis_aphb->nm_lookup;
            }else{
                $bphtb->aphb = "-";
            }

            if ($dataKurangBayar->pembetulanAktif){
                $path = self::isUserPpat() ? 'ppat' : 'wp';
                $pelayananLampiran = DatPelayananLampiran::with('refTemplateDokumenPel')->where('no_pelayanan', $dataKurangBayar->pembetulanAktif->no_pelayanan)->get();
                $html = '';
                foreach ($pelayananLampiran as $lampiran){
                    $html .= '<div class="row clearfix">
                        <div class="col-xs-12">
                            <div style="width: 100px; float: left; margin-right: 15px;">
                                <img src="/assets/LOGO%20BAPENDA-01.png" class="img-responsive thumbnail" id="dokumen_photo'.$lampiran->id_template_dok_pel.'" style="max-width: 100%; max-height: 100px;">
                            </div>
                            <div style="float: left;">
                                <strong>'.$lampiran->refTemplateDokumenPel->lampiran_dokumen.'</strong><br>
                                <span id="filename_dokumen'.$lampiran->id_template_dok_pel.'"><a href="'.url($path.'/pelayanan/bphtb/pembetulan/cetak-lampiran', [$id_nopd, $lampiran->id_pelayanan_lampiran]).'" target="_blank">'.$lampiran->file_name.'</a></span>
                            </div>
                        </div>
                    </div>';
                }

                $bphtb->dokumen = $html;
            }


            return $bphtb;
        }

        return false;
    }

    public function getLampiran($id_nopd, $id_lampiran){
        $pembetulanAktif = $this->_getPembetulanAktif($id_nopd);
        if ($pembetulanAktif){
            $pelayananLampiran = DatPelayananLampiran::where('id_pelayanan_lampiran', $id_lampiran)->firstOrFail();
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.coretax.api_url'),
                'username' => config('bprd.hcp.coretax.api_username'),
                'password' => config('bprd.hcp.coretax.api_password'),
                'path' => config('bprd.hcp.coretax.api_path'),
                'auth' => config('bprd.hcp.coretax.api_auth')
            ]);

            $hcpShow = $hcp->showFile($pelayananLampiran->file_name, $pelayananLampiran->path_file);

            if (is_array($hcpShow)) {
                session()->flash('error', 'Gagal Cetak Lampiran SSPD BPHTB.');
                return $hcpShow;
            } else {
                return $hcpShow;
            }
        }

        abort(404);
    }
}
