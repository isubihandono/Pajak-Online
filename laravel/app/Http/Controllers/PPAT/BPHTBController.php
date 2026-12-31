<?php

namespace App\Http\Controllers\ppat;

use Illuminate\Http\Request;
use App\Helpers\HCPHelper;
use App\Http\Controllers\Controller;
use App\Http\Controllers\BPHTB\PembetulanController;
use Illuminate\Support\Facades\Redirect;

use App\Model\BPHTB;
use App\Model\BPHTBNEW;
use App\Model\BPHTBHistory;
use App\Model\DokumenPendukung;
use App\Model\StatusBPHTB;
use App\Model\User;
use App\Model\CaraBayar;
use App\Model\MBayarPajak;
use App\Model\MBayarPajakNew;
use App\Model\DBayarPajak;
use App\Model\MBayarPajakHistory;
use App\Model\PembetulanBphtb;
use App\Model\DBayarPajakHistory;
use App\Model\PembayaranKodeBayar;

use App\Model\DatObjek;
use App\Model\DatPembayaran;
use App\Model\DatPenomoran;
use App\Model\DatSubjek;
use App\Model\DatSubjekPribadi;
use App\Model\DatSubjekBadan;
use App\Model\DatNjop;
use App\Model\RefWil;

// model pelayanan
use App\Model\RefJenisPajakCT;
use App\Model\MPermohonanPelayanan;
use App\Model\RefJenisPelayananCT;
use App\Model\RefJenisPelayananDetailCT;


use App\Model\MDokumen;
use App\Model\Kantor;

use App\Exports\BPHTBExport;

use App\Mail\BPHTBInvoice;
use App\Mail\BPHTBOTP;

//model TMP Reg
use App\Model\TmpReg;
use App\Model\TmpRegDetail;
use App\Model\TmpRegProses;
use App\Model\DatPelayanan;
use App\Model\DatSubjekBphtb;
use App\Model\DatObjekBphtb;
use App\Model\DatPelayananProses;
use App\Model\DatPelayananDetail;
use App\Model\DatLhpBphtb;
use App\Model\DatPelayananLampiran;
use App\Model\DatPengenaan;
use App\Model\DokumenPendukungCoreTax;
use App\Model\RefParam;
use App\Model\RefPegawai;
use App\Model\RefUnit;
use App\Model\DatPengurangan;
use App\Model\DatPenguranganBphtb;
use App\Model\DatPembebasan;
use App\Model\DatPembebasanBphtb;
use App\Model\DatPembatalan;
use App\Model\SSPDBPHTBPetugas;
use App\Model\RefPropinsi;
use App\Model\RefDati2;
use App\Model\RefKecamatan;
use App\Model\RefKelurahan;
use App\Model\LogSubjek;

// model dan helper VA
use App\Model\JenisPajak;
use App\Model\RefCaraBayar;
use App\Model\RefPetunjukBayar;
use App\Helpers\VirtualAccountHelper;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

use Auth;
use Carbon\Carbon;
use DB;
use Excel;
use Mail;
use PDF;

class BPHTBController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    const BERDASARKAN_SKPD = 'skpd';
    const BERDASARKAN_KODEBAYAR = 'kodebayar';
    const STATUS_BLM_TERBAYARKAN = 'Belum Terbayarkan';
    const STATUS_TAGIHAN_BELUM_DIBAYAR = 'Tagihan Belum Dibayar';
    const JENIS_PEMBAYARAN_KODE_BAYAR = 'KODE BAYAR';

    public function __construct()
    {
        $this->middleware('auth:web_ppat');
    }

    // ============ OBJEK PAJAK ============ //

    public function index()
    {
        return view('ppat.bphtb.index');
    }

    public function dataPelaporan(Request $request){

        $user = Auth::User();
        $search = $request->get('search'); // Input pencarian
        $perPage = $request->get('length', 10);
        $start = $request->get('start');
        $order = $request->get('order');

        $page = ($start / $perPage) + 1;
        $orderColumn = 'tgl_rekam';
        $orderDirection = 'asc';

        $listColumn = [
            '0' => 'TMP_DAT_SSPD_BPHTB.tgl_rekam',
            '1' => 'BPHTB_TBL_DAT_OBJEK.nopd',
            '2' => 'TMP_DAT_SSPD_BPHTB.nop',
            '3' => 'BPHTB_TBL_DAT_OBJEK.alamat_op',
            '4' => 'TMP_DAT_SSPD_BPHTB.id_status_sspd',
        ];

        if (isset($order[0], $listColumn[$order[0]['column']])){
            $listDirection = ['asc', 'desc'];
            $orderColumn = ($listColumn[$order[0]['column']]);
            if (isset($order[0]['dir']) && in_array($order[0]['dir'], $listDirection)){
                $orderDirection = $order[0]['dir'];
            }
        }

        $querys = BPHTBNEW::select('TMP_DAT_SSPD_BPHTB.id_nopd_bphtb', 'TMP_DAT_SSPD_BPHTB.TGL_REKAM', 'TMP_DAT_SSPD_BPHTB.is_pengurangan', 'TMP_DAT_SSPD_BPHTB.is_pembebasan', 'TMP_DAT_SSPD_BPHTB.id_jenis_objek', 'TMP_DAT_SSPD_BPHTB.NOP', 'TMP_DAT_SSPD_BPHTB.ID_NOPD', 'TMP_DAT_SSPD_BPHTB.ID_STATUS_SSPD', 'TMP_DAT_SSPD_BPHTB.BPHTB_TERUTANG', 'BPHTB_TBL_DAT_OBJEK.NOPD', 'BPHTB_TBL_DAT_OBJEK.ALAMAT_OP', 'BPHTB_TBL_DAT_OBJEK.nop_pbb', 'TBL_REF_STATUS_BPHTB.KETERANGAN', 'VW_M_BAYAR_PAJAK.*', 'BPHTB_TBL_DAT_SUBJEK.NAMA', 'BPHTB_TBL_DAT_PELAYANAN.TGL_PELAYANAN')->join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            // ->join('CORETAX_NG.V_DAT_NJOP', 'CORETAX_NG.DAT_OBJEK.nop_pbb', '=', 'CORETAX_NG.V_DAT_NJOP.nop')
                            ->join('TBL_REF_STATUS_BPHTB', 'TMP_DAT_SSPD_BPHTB.id_status_sspd', '=', 'TBL_REF_STATUS_BPHTB.id')
                            ->leftjoin('VW_M_BAYAR_PAJAK', 'VW_M_BAYAR_PAJAK.kode', '=', DB::raw('TO_CHAR(TMP_DAT_SSPD_BPHTB.id_nopd)'))
                            ->leftjoin('TMP_REG_DETAIL', 'TMP_REG_DETAIL.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.ID_NPWPD',  '=', 'BPHTB_TBL_DAT_OBJEK.ID_NPWPD')
                            ->leftjoin('BPHTB_TBL_DAT_PELAYANAN_DETAIL', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.ID_NOPD', '=', 'TMP_DAT_SSPD_BPHTB.ID_NOPD')
                            ->leftjoin('BPHTB_TBL_DAT_PELAYANAN', 'BPHTB_TBL_DAT_PELAYANAN.ID_PELAYANAN', '=', 'BPHTB_TBL_DAT_PELAYANAN_DETAIL.ID_PELAYANAN')
                            ->where('TMP_DAT_SSPD_BPHTB.nik_ppat', $user->nik)
                            ->where('TMP_DAT_SSPD_BPHTB.sspd_input', 'PPAT')
                            ->whereIn('TMP_DAT_SSPD_BPHTB.id_jenis_objek', [1,2])
                            // ->whereRaw("TO_CHAR(TMP_DAT_SSPD_BPHTB.TGL_REKAM,'YYYYMMDD') >= '20221027' ") // Untuk test
                            ->orderBy($orderColumn, $orderDirection)
                            ->orderBy('TMP_DAT_SSPD_BPHTB.id_status_sspd', 'asc');

        if ($search && $search['value'] != "") {
            $value = $search['value'];
            $querys->where(function ($query) use ($value) {
            $query->where('TMP_DAT_SSPD_BPHTB.NOP', 'LIKE', '%' . $value . '%')
                ->orWhere('BPHTB_TBL_DAT_OBJEK.NOPD_NEW', 'LIKE', '%' . $value . '%')
                ->orWhere('BPHTB_TBL_DAT_OBJEK.ALAMAT_OP', 'LIKE', '%' . $value . '%')
                ->orWhere('BPHTB_TBL_DAT_OBJEK.nop_pbb', 'LIKE', '%' . $value . '%');
            });
        }

        $bphtbs = $querys->paginate($perPage, ['*'], 'page', $page);
        $total = $bphtbs->total();

        $newArr = [];
        foreach ($bphtbs as $key => $value) {
            $toJson = json_encode($value);
            $toArray = json_decode($toJson, true);
            if($toArray['id_status_sspd'] == 99){
                $datobj = DatObjekBphtb::where('id_nopd', $toArray['id_nopd'])->latest('id_pelayanan')->first();
                if(isset($datobj['id_pelayanan'])){
                    $datpelcore = DatPelayanan::where('id_pelayanan', $datobj['id_pelayanan'])->where('id_status', '=', 90025005)->first();
                    if($datpelcore) {
                        $datpel = DatPelayananProses::where('id_pelayanan', $datpelcore->id_pelayanan)->latest('urutan')->first();
                        if ($datpel){
                            $datdok = DokumenPendukungCoreTax::whereRaw("id_pelayanan_proses=$datpel->id_pelayanan_proses AND ID_JENIS_DOKUMEN= '90035146'")->orderBy('id_dokumen', 'DESC')->first();
                            if(isset($datdok->path_dokumen)){
                                $updateStats = BPHTBNEW::where('id_nopd', $toArray['id_nopd'])->update([
                                    "id_status_sspd" => 9
                                ]);
                                // $updateStats = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB')->where('id_nopd', $toArray['id_nopd'])->update([
                                //     "id_status_sspd" => 9
                                // ]);
                                $toArray['id_status_sspd'] = 9;
                                $toArray['keterangan'] = 'SSPD DAPAT DICETAK';
                            }
                        }
                    }
                }
            }

            if($toArray['id_status_sspd'] == 3 || $toArray['id_status_sspd'] == 99 || $toArray['id_status_sspd'] == 9 ){
                $datobj = DatObjekBphtb::where('id_nopd', $toArray['id_nopd'])->latest('id_pelayanan')->first();
                if(isset($datobj['id_pelayanan'])){
                    $datpelayanan = DatPelayanan::where('id_pelayanan', $datobj['id_pelayanan'])->first();
                    if($datpelayanan){
                        if($datpelayanan['id_status'] == 90025003){
                            $updateStats = BPHTBNEW::where('id_nopd', $toArray['id_nopd'])->update([
                                "id_status_sspd" => 88
                            ]);
                        }
                    }
                }

                if($toArray['is_pembebasan'] == 1) {
                    $datobj = DatObjekBphtb::where('id_nopd', $toArray['id_nopd'])->latest('id_pelayanan')->first();
                    if(isset($datobj['id_pelayanan'])){
                        $datpengenaan = DatPengenaan::where('id_pelayanan', $datobj['id_pelayanan'])->first();
                        $datpelayanan = DatPelayanan::where('id_pelayanan', $datobj['id_pelayanan'])->first();
                        if($datpengenaan && $datpelayanan) {
                            if($datpengenaan['status_terima'] == 90040002 && $datpelayanan['id_status'] == 90025005){
                                $updateStats = BPHTBNEW::where('id_nopd', $toArray['id_nopd'])->update([
                                    "id_status_sspd" => 88
                                ]);
                            }
                        }
                    }
                }
            }

            $toArray['kurang_bayar'] = PembetulanBphtb::getNilaiKurangBayar($toArray, true);
            array_push($newArr, $toArray);
        }
        $bphtbs = $this->remDupArray($newArr);

        $response = [];
        foreach($bphtbs as $key => $bphtb){
            $result = [
                "tanggal_input" => fdate($bphtb->tgl_rekam),
                "tanggal_pelaporan" => fdate($bphtb->tgl_pelayanan) != null ? fdate($bphtb->tgl_pelayanan) : "-",
                "nopd" => $bphtb->nopd,
                "nop" => $bphtb->nop,
                "nama_wp" => $bphtb->nama,
                "alamat_op" => $bphtb->alamat_op,
                "status" => $bphtb->keterangan,
                "detail" => '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="detail" onclick="detail_bphtb('.$bphtb->id_nopd.');"><i class="glyphicon glyphicon-th-list"></i></a>',
                "aksi" => ''
            ];

            if(isset($bphtb->id_nopd)){
                $result['aksi'] = '<div class="loader'.$bphtb->id_nopd.'" style="display: none;"><img src="'.asset('images/loads.gif').'"></div>';
            }

            if (!empty($bphtb->kurang_bayar) && $bphtb->kurang_bayar->pelayanan){
                $result['status'] = $bphtb->kurang_bayar->status;
                $result['aksi'] .= '<a href="'.url($bphtb->kurang_bayar->path.'/pelayanan/cetak_sspd_bphtb?q='.$bphtb->id_nopd).'" class="btn btn-success btn-block">Cetak SSPD terverifikasi</a>';
                if ($bphtb->kurang_bayar->isSelesai){
                    $result['aksi'] .= '<a href="'. url($bphtb->kurang_bayar->path.'/pelayanan/bphtb/pembetulan/cetak-sspd', [$bphtb->id_nopd]) .'" target="_blank" class="btn btn-success btn-block">Cetak SSPD Pembetulan</a>';
                } else {
                    $result['aksi'] .= '<a href="javascript:void(0);" title="detail" x-url="'.url($bphtb->kurang_bayar->path.'/pelayanan/bphtb/pembetulan/get-detail', [$bphtb->id_nopd]).'" onclick="detail_kurang_bayar(this); return false;" class="btn btn-warning btn-block">SSPD Kurang bayar</a>';
                }
            } else {
                $result['aksi'] .= '<div class="action'.$bphtb->id_nopd_bphtb.'">';
                if($bphtb->id_status_sspd == 2){
                    if($bphtb->is_pembebasan != 1 && $bphtb->id_jenis_objek == 1 && $bphtb->id_status_sspd == 2 && $bphtb->bphtb_terutang > 0){
                        $result['aksi'] .= '<a href="'.url('ppat/pembayaran/bphtb/kodebayarnew/'.$bphtb->id_nopd).'" class="btn btn-danger btn-block">Buat Kode Bayar</a>'
                            .'<a href="javascript:void(0);" id="delete_bphtb" onclick="delete_bphtb(\''. $bphtb->id_nopd .'\');" class="btn btn-danger btn-block">Pembatalan Permohonan</a>';
                    } elseif($bphtb->is_pembebasan == 1 && $bphtb->id_status_sspd == 2){
                        $result['aksi'] .= '<a href="javascript:void(0);" id="delete_bphtb" onclick="delete_bphtb(\''. $bphtb->id_nopd .'\');" class="btn btn-danger btn-block">Pembatalan Permohonan</a>'
                        .'<a href="'.url('ppat/pelayanan/tambah_bphtb_pembebasan?q='.$bphtb->id_nopd).'" class="btn btn-warning btn-block">Kirim Berkas</a>'
                        .'<form id="kirim_berkas'.$bphtb->id_nopd.'" method="post" action="#" style="display: none;">@csrf</form>';
                    } elseif($bphtb->bphtb_terutang == 0 || $bphtb->id_jenis_objek == 2 && $bphtb->id_status_sspd == 2){
                        $result['aksi'] .= '<a href="javascript:void(0);" id="delete_bphtb" onclick="delete_bphtb(\''. $bphtb->id_nopd .'\');" class="btn btn-danger btn-block">Pembatalan Permohonan</a>'
                        .'<a href="'.url('ppat/pelayanan/tambah_bphtb?q='.$bphtb->id_nopd).'" class="btn btn-warning btn-block">Kirim Berkas</a>'
                        .'<form id="kirim_berkas'.$bphtb->id_nopd.'" method="post" action="#" style="display: none;">@csrf</form>';
                    }
                } elseif ($bphtb->id_status_sspd == 3){
                    if($bphtb->is_pengurangan == 1){
                        $result['aksi'] .= '<a href="'.url('ppat/pelayanan/edit_bphtb_pengurangan?q='.$bphtb->id_nopd).'" class="btn btn-warning btn-block">Perbaiki Data/Berkas</a>';
                    }
                    elseif($bphtb->is_pembebasan == 2){
                        $result['aksi'] .= '<a href="'.url('ppat/pelayanan/edit_pelayanan_bphtb_pembebasan_103?q='.$bphtb->id_nopd).'" class="btn btn-warning btn-block">Perbaiki Data/Berkas</a>';
                    }else{
                        $result['aksi'] .= '<a href="'.url('ppat/pelayanan/edit_bphtb?q='.$bphtb->id_nopd).'" class="btn btn-warning btn-block">Perbaiki Data/Berkas</a>';
                    }
                } elseif($bphtb->id_status_sspd == 4){
                    $result['aksi'] .= '<a href="'.url('ppat/pembayaran/bphtb/invoice_new/'.$bphtb->id_nopd).'" class="btn btn-warning btn-block">Lihat Kode Bayar</a>'
                        .'<a href="javascript:void(0);" onclick="cekpembayaran(\''.$bphtb->id_nopd.'\', \''.$bphtb->kodebayar.'\', \''.$bphtb->is_pengurangan.'\', \''.$bphtb->is_pembebasan.'\');" class="btn btn-info btn-block">Cek Pembayaran</a>'
                        .'<a href="javascript:void(0);" id="delete_bphtb" onclick="delete_bphtb(\''. $bphtb->id_nopd .'\');" class="btn btn-danger btn-block">Pembatalan Permohonan</a>';
                }
                elseif($bphtb->id_status_sspd == 5) {
                    if($bphtb->is_pengurangan == 1){
                        $result['aksi'] .= '<a href="'.url('ppat/pelayanan/tambah_bphtb_pengurangan?q='.$bphtb->id_nopd).'" class="btn btn-warning btn-block">Kirim Berkas</a>'
                            .'<form id="kirim_berkas'.$bphtb->id_nopd.'" method="post" action="#" style="display: none;">@csrf</form>';
                    } elseif($bphtb->is_pembebasan == 1) {
                        $result['aksi'] .= '<a href="'.url('ppat/pelayanan/tambah_bphtb_pembebasan?q='.$bphtb->id_nopd).'" class="btn btn-warning btn-block">Kirim Berkas</a>'
                            .'<form id="kirim_berkas'.$bphtb->id_nopd.'" method="post" action="#" style="display: none;">@csrf</form>';
                    } elseif($bphtb->is_pembebasan == 2) {
                        $result['aksi'] .= '<a href="'.url('ppat/pelayanan/tambah_bphtb_pembebasan_103?q='.$bphtb->id_nopd).'" class="btn btn-warning btn-block">Kirim Berkas</a>'
                            .'<form id="kirim_berkas'.$bphtb->id_nopd.'" method="post" action="#" style="display: none;">@csrf</form>';
                    } else {
                        $result['aksi'] .= '<a href="'.url('ppat/pelayanan/tambah_bphtb?q='.$bphtb->id_nopd).'" class="btn btn-warning btn-block">Kirim Berkas</a>'
                            .'<form id="kirim_berkas'.$bphtb->id_nopd.'" method="post" action="#" style="display: none;">@csrf</form>';
                    }
                } elseif($bphtb->id_status_sspd == 99) {
                    if($bphtb->is_pembebasan == 1) {
                        $result['aksi'] .= '<a href="'.url('ppat/pelayanan/cetak_sspd_bphtb_unverified_pengenaan/'.$bphtb->id_nopd).'" class="btn btn-danger btn-block">Cetak SSPD terlaporkan</a>';
                    } else {
                        $result['aksi'] .= '<a href="'.url('ppat/pelayanan/cetak_sspd_bphtb_unverified/'.$bphtb->id_nopd).'" class="btn btn-danger btn-block">Cetak SSPD terlaporkan</a>';
                    }
                } elseif($bphtb->id_status_sspd == 9) {
                    if($bphtb->is_pengurangan == 1){
                        $result['aksi'] .= '<a href="'.url('ppat/pelayanan/show_verifikasi_sspd?q='.$bphtb->id_nopd).'" class="btn btn-info btn-block">View</a>'
                            .'<a href="'.url('ppat/pelayanan/cetak_sspd_bphtb?q='.$bphtb->id_nopd).'" class="btn btn-success btn-block">Cetak SSPD Verified</a>'
                            .'<a href="'.url('ppat/pelayanan/cetak_sk_pengurangan?q='.$bphtb->id_nopd).'" class="btn btn-success btn-block">Cetak SK Pengurangan</a>';
                    }elseif($bphtb->is_pembebasan == 1){
                        $result['aksi'] .= '<a href="'.url('ppat/pelayanan/show_verifikasi_sspd?q='.$bphtb->id_nopd).'" class="btn btn-info btn-block">View</a>'
                            .'<a href="'.url('ppat/pelayanan/cetak_sspd_bphtb?q='.$bphtb->id_nopd).'" class="btn btn-success btn-block">Cetak SSPD Verified</a>'
                            .'<a href="'.url('ppat/pelayanan/cetak_suket_nihil?q='.$bphtb->id_nopd).'" class="btn btn-success btn-block">Cetak Suket Nihil</a>';
                    }elseif($bphtb->is_pembebasan == 2){
                        $result['aksi'] .= '<a href="'.url('ppat/pelayanan/show_verifikasi_sspd?q='.$bphtb->id_nopd).'" class="btn btn-info btn-block">View</a>'
                            .'<a href="'.url('ppat/pelayanan/cetak_sspd_bphtb?q='.$bphtb->id_nopd).'" class="btn btn-success btn-block">Cetak SSPD Verified</a>'
                            .'<a href="'.url('ppat/pelayanan/cetak_sk_pembebasan_103?q='.$bphtb->id_nopd).'" class="btn btn-success btn-block">Cetak SK Pembebasan 103</a>';
                    }elseif($bphtb->bphtb_terutang == 0){
                        $result['aksi'] .= '<a href="'.url('ppat/pelayanan/show_verifikasi_sspd?q='.$bphtb->id_nopd).'" class="btn btn-info btn-block">View</a>'
                            .'<a href="'.url('ppat/pelayanan/cetak_sspd_bphtb?q='.$bphtb->id_nopd).'" class="btn btn-success btn-block">Cetak SSPD Verified</a>'
                            .'<a href="'.url('ppat/pelayanan/cetak_suket_nihil_no_pengenaan?q='.$bphtb->id_nopd).'" class="btn btn-success btn-block">Cetak Suket Nihil</a>';
                    }elseif($bphtb->id_jenis_objek == 1){
                        $result['aksi'] .= '<a href="'.url('ppat/pelayanan/show_verifikasi_sspd?q='.$bphtb->id_nopd).'" class="btn btn-info btn-block">View</a>'
                            .'<a href="'.url('ppat/pelayanan/cetak_sspd_bphtb?q='.$bphtb->id_nopd).'" class="btn btn-success btn-block">Cetak SSPD Verified</a>';
                    }elseif($bphtb->id_jenis_objek == 2){
                        $result['aksi'] .= '<a href="'.url('ppat/pelayanan/show_verifikasi_sspd?q='.$bphtb->id_nopd).'" class="btn btn-info btn-block">View</a>'
                            .'<a href="'.url('ppat/pelayanan/cetak_sspd_bphtb?q='.$bphtb->id_nopd).'" class="btn btn-success btn-block">Cetak SSPD Verified</a>'
                            .'<a href="'.url('ppat/pelayanan/cetak_suket_nihil_no_pengenaan?q='.$bphtb->id_nopd).'" class="btn btn-success btn-block">Cetak Suket Nihil</a>';
                    }
                } elseif($bphtb->id_status_sspd == 90){
                    if($bphtb->is_pengurangan == 1 || $bphtb->is_pembebasan == 2){
                        $result['aksi'] .= '<a href="'.url('ppat/pelayanan/edit_bphtb?q='.$bphtb->id_nopd).'" class="btn btn-warning btn-block">Perbaiki Data/Berkas</a>';
                    }
                }
                $result['aksi'] .= '</div>';
            }

            $response[] = $result;
        }

        return response()->json([
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($total),
            "recordsFiltered" => intval($total),
            "data" => $response,
        ]);
    }

    private static function prettyDump($data){
        echo '<pre>';
        var_dump($data);
        echo '</pre>';
        die();
    }

    public function remDupArray($array)
    {
        $newArr = [];
        $dupId = [];
        foreach ($array as $key => $value) {
            if (!in_array($value["id_nopd_bphtb"], $dupId)) {
                $dupId[] = $value["id_nopd_bphtb"];
                $newArr[$key] = $value;
            }
        }
        $array = $newArr;
        $newArr = NULL;
        $dupId = NULL;
        $result = [];
        foreach ($array as $keys => $values) {
            array_push($result, $values);
        }
        $toJson = json_encode($result);
        $toObject = json_decode($toJson);
        return $toObject;
    }

    public function detail_old(Request $request)
    {
        $user = Auth::User();
        $bphtb = BPHTB::where('sspdbphtbid', $request->id)->where('userid', $user->userid)->where(DB::raw("TRIM(sspd_input)"),'PPAT')->first();
        if (!empty($bphtb->rtwp && !empty($bphtb->rwwp))) {
            $kdposwp = !empty($bphtb->kdposwp) ? ' Kode Pos '.$bphtb->kdposwp : '';
            $bphtb->alamatwp = $bphtb->alamatwp.' RT. '.$bphtb->rtwp.' RW. '.$bphtb->rwwp.$kdposwp;
        }
        if (!empty($bphtb->rtop && !empty($bphtb->rwop))) {
            $kdposop = !empty($bphtb->kdposop) ? ' Kode Pos '.$bphtb->kdposop : '';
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
        $html = '';
        foreach (dokumen_uploads(44) as $dokumen) {
            $folder = $user->nik.'depepe';
            $info = get_dokumen_info($bphtb->sspdbphtbid, $dokumen->dokumenid, $folder, 'PPAT');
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

    public function download_dokumen_bphtb($filenames, $nik_npwp_kehakiman, $id_jenis_pajak) {

        $filename = str_replace('+', '/', $filenames);

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);

        return $hcp->getHCPFileNewPPAT($filename, $nik_npwp_kehakiman, $id_jenis_pajak);
    }

    public function detail(Request $request)
    {
        $user = Auth::User();
        $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                           ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                           ->join('BPHTB_TBL_DAT_SUBJEK_PRIBADI', 'BPHTB_TBL_DAT_SUBJEK_PRIBADI.id_npwpd', '=', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd')
                           ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $request->id)->first();
        if(!$bphtb){
            $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                           ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                           ->join('BPHTB_TBL_DAT_SUBJEK_BADAN', 'BPHTB_TBL_DAT_SUBJEK_BADAN.id_npwpd', '=', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd')
                           ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $request->id)->first();
        }
        if($bphtb->is_pengurangan == 1 || $bphtb->is_pembebasan == 2){
            if($bphtb->id_status_sspd == 2 || $bphtb->id_status_sspd == 4 || $bphtb->id_status_sspd == 5) {
                $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                           ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                           ->join('BPHTB_TBL_DAT_SUBJEK_PRIBADI', 'BPHTB_TBL_DAT_SUBJEK_PRIBADI.id_npwpd', '=', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd')
                           ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $request->id)->first();
                if(!$bphtb){
                $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                            ->join('BPHTB_TBL_DAT_SUBJEK_BADAN', 'BPHTB_TBL_DAT_SUBJEK_BADAN.id_npwpd', '=', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd')
                            ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $request->id)->first();
                }
            } else {
                $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->leftjoin('TMP_REG_DETAIL', 'TMP_REG_DETAIL.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                            ->join('BPHTB_TBL_DAT_SUBJEK_PRIBADI', 'BPHTB_TBL_DAT_SUBJEK_PRIBADI.id_npwpd', '=', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd')
                            ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $request->id)->orderBy('TMP_REG_DETAIL.id_pelayanan_detail', 'ASC')->first();
                if(!$bphtb){
                $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->leftjoin('TMP_REG_DETAIL', 'TMP_REG_DETAIL.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                            ->join('BPHTB_TBL_DAT_SUBJEK_BADAN', 'BPHTB_TBL_DAT_SUBJEK_BADAN.id_npwpd', '=', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd')
                            ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $request->id)->orderBy('TMP_REG_DETAIL.id_pelayanan_detail', 'ASC')->first();
                }
            }
        }
        if($bphtb->id_status_sspd == 3){
            $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                           ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                           ->join('BPHTB_TBL_DAT_SUBJEK_PRIBADI', 'BPHTB_TBL_DAT_SUBJEK_PRIBADI.id_npwpd', '=', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd')
                           ->leftjoin('TBL_SSPD_BPHTB_PETUGAS', 'TBL_SSPD_BPHTB_PETUGAS.IDSSPDBPHTB', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                           ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $request->id)->latest('TBL_SSPD_BPHTB_PETUGAS.tgl')->first();
            if(!$bphtb){
                $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                           ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                           ->join('BPHTB_TBL_DAT_SUBJEK_BADAN', 'BPHTB_TBL_DAT_SUBJEK_BADAN.id_npwpd', '=', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd')
                           ->leftjoin('TBL_SSPD_BPHTB_PETUGAS', 'TBL_SSPD_BPHTB_PETUGAS.IDSSPDBPHTB', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                           ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $request->id)->latest('TBL_SSPD_BPHTB_PETUGAS.tgl')->first();
            }
        }
        //dd($bphtb);
        if (!empty($bphtb->rt && !empty($bphtb->rw))) {
            $kdposwp = !empty($bphtb->kd_pos) ? ' Kode Pos '.$bphtb->kd_pos : '';
            $bphtb->alamat = $bphtb->alamat.' '.$bphtb->rwwp.$kdposwp;
        }
        if (!empty($bphtb->rt && !empty($bphtb->rw))) {
            $kdposop = !empty($bphtb->kd_pos) ? ' Kode Pos '.$bphtb->kd_pos : '';
            $bphtb->alamat = $bphtb->alamat.' '.$bphtb->rwop.$kdposop;
        }
        $bphtb->kd_perolehan = $bphtb->kd_perolehan;
        $bphtb->telpwp = $bphtb->telepon;
        $bphtb->emailwp = $bphtb->email;
        $bphtb->kebangsaan = $bphtb->kebangsaan;
        $ref_kebangsaan = RefParam::select('id_param', 'lookup_id', 'nm_lookup', 'nom')->where('id_param', $bphtb->kebangsaan)->where('status_aktif', 'Y')->first();
        if(isset($ref_kebangsaan->nm_lookup)){
            $bphtb->kebangsaan = $ref_kebangsaan->nm_lookup;
        }else{
            $bphtb->kebangsaan = "-";
        }
        if(isset($bphtb->negara_asal)){
            $bphtb->negara_asal = $bphtb->negara_asal;
        }else{
            $bphtb->negara_asal = "-";
        }
        if(isset($bphtb->no_paspor)){
            $bphtb->no_paspor = $bphtb->no_paspor;
        }else{
            $bphtb->no_paspor = "-";
        }
        // $luasnjoptanah = $bphtb->njopbumi * $bphtb->luas_bumi;
        // $luasnjopbangunan = $bphtb->njopbangunan * $bphtb->luasbangunan;
        $bphtb->luas_bumi = fnumber($bphtb->luas_bumi);
        $bphtb->luasbangunan = fnumber($bphtb->luasbangunan);
        $bphtb->luas_bumi_bersama = fnumber($bphtb->luasbumibersama);
        $bphtb->luasbangunanbersama = fnumber($bphtb->luasbangunanbersama);
        $bphtb->njopbumi = fnumber($bphtb->njopbumi);
        $bphtb->njopbangunan = fnumber($bphtb->njopbangunan);
        $bphtb->njopbumibersama = fnumber($bphtb->njopbumibersama);
        $bphtb->njopbangunanbersama = fnumber($bphtb->njopbangunanbersama);
        $bphtb->njopbumim2 = fnumber($bphtb->njopbumim2);
        $bphtb->njopbangunanm2 = fnumber($bphtb->njopbangunanm2);
        $bphtb->njopbumibersamam2 = fnumber($bphtb->njopbumibersamam2);
        $bphtb->njopbangunanbersamam2 = fnumber($bphtb->njopbangunanbersamam2);
        $bphtb->njop_total = fnumber($bphtb->njop_total);
        $bphtb->hrgtransaksi = fnumber($bphtb->hrgtransaksi);
        $bphtb->id_aphb = $bphtb->id_aphb;
        $bphtb->pembagi_aphb = $bphtb->pembagi_aphb;
        $bphtb->nilai_aphb = fnumber($bphtb->nilai_aphb);
        $bphtb->npop = fnumber($bphtb->npop);
        $bphtb->npopkp = fnumber($bphtb->npopkp);
        $bphtb->npoptkp = fnumber($bphtb->npoptkp);
        $bphtb->bphtb_terutang = fnumber($bphtb->bphtb_terutang);
        $bphtb->nilai_pengenaan_sspd = fnumber($bphtb->nilai_pengenaan_sspd);
        $bphtb->terbilangbphtb = strtoupper(terbilang($bphtb->bphtb_harus_dibayar_sspd,' rupiah'));
        $bphtb->bphtb_harus_dibayar_sspd = fnumber($bphtb->bphtb_harus_dibayar_sspd);
        $bphtb->persen_pengurangan = fnumber($bphtb->persen_pengurangan);
        $bphtb->nilai_pengurangan = fnumber($bphtb->nilai_pengurangan);
        $bphtb->persen_pembebasan = fnumber($bphtb->persen_pembebasan);
        $bphtb->nilai_pembebasan = fnumber($bphtb->nilai_pembebasan);
        $bphtb->propinsiop = 'DKI JAKARTA';
        $bphtb->kota = $bphtb->kota;
        $bphtb->kecamatan = $bphtb->kecamatan;
        $bphtb->kelurahan = $bphtb->kelurahan;
        $html = '';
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
        $ref_jenis_aphb = RefParam::select('id_param','lookup_id','nm_lookup', 'nom')->where('id_param', $bphtb->id_aphb)->where('jenis_id', 11)->where('group_id', '1')->where('status_aktif', 'Y')->first();
        if(isset($ref_jenis_aphb->nm_lookup)){
            $bphtb->aphb = $ref_jenis_aphb->nm_lookup;
        }else{
            $bphtb->aphb = "-";
        }

        $folder = $bphtb->nik_ppat.'depepe';
        $nik_npwp_kehakiman = $bphtb->nik_ppat;
        $jenis_pajak_id = '11';
        $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
        $destination = $pajakonlinefiles.'/data-ppat/'.$folder;

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);

        $html = '';
        $i = 0;
        $no_urut = 1;
        if ($bphtb->is_pembebasan == 1) {
            $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
            WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 18
            AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 0 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            // $no_urut = 18;
        } elseif ($bphtb->is_pengurangan == 1) {
            if($bphtb->id_jenis_pelayanan_det == 1100700){
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 0 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            } elseif($bphtb->id_jenis_pelayanan_det == 1100701){
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 1 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            } elseif($bphtb->id_jenis_pelayanan_det == 1100702){
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 2 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            } elseif($bphtb->id_jenis_pelayanan_det == 1100703){
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 3 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            } elseif($bphtb->id_jenis_pelayanan_det == 1100704){
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 4 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            // } elseif($bphtb->id_jenis_pelayanan_det == 1100705){
            // $dokpel =  DB::select('SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL WHERE ID_JNS_PAJAK = 11 AND URUT_PELAYANAN = 7 AND URUT_DETAIL_PELAYANAN = 2');
            // } elseif($bphtb->id_jenis_pelayanan_det == 1100706){
            // $dokpel =  DB::select('SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL WHERE ID_JNS_PAJAK = 11 AND URUT_PELAYANAN = 7 AND URUT_DETAIL_PELAYANAN = 2');
            }elseif($bphtb->id_jenis_pelayanan_det == 1100707){
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 7 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            }elseif($bphtb->id_jenis_pelayanan_det == 1100708){
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 8 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            }elseif($bphtb->id_jenis_pelayanan_det == 1100709){
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 9 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            }else{
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 99 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            }
            // $no_urut = 7;
        } elseif($bphtb->is_pembebasan == 2) {
            if($bphtb->id_jenis_pelayanan_det == 1101501) {
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 15
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 1 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            } elseif($bphtb->id_jenis_pelayanan_det == 1101502) {
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 15
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 2 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            } elseif($bphtb->id_jenis_pelayanan_det == 1101503) {
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 15
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 3 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            } elseif($bphtb->id_jenis_pelayanan_det == 1101504) {
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 15
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 4 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            } else {
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 15
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 99 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            }
        } else {
            $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
            WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 1
            AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 0 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            // $no_urut = 1;
        }
        foreach ($dokpel as $dokumen) {
            $datDokumen = DokumenPendukungCoreTax::where("ID_NOPD",$request->id)
            ->where('id_jenis_dokumen', $dokumen->id_jenis_dokumen)->latest('tgl_rekam')->get();
            $caption_dok = $dokumen->nm_sub_detail ? $dokumen->lampiran_dokumen .' ('.$dokumen->nm_sub_detail.')' : $dokumen->lampiran_dokumen;

            if(isset($datDokumen[0]->file_name)){

                if($dokumen->id_jenis_dokumen == 90035034){

                    if(isset($datDokumen[$i]->file_name)){

                        $filename = str_replace("HCP://", "", $datDokumen[$i]->file_name);
                        $href = url('ppat/pelayanan/download_dokumen_bphtb/'. str_replace('/', '+', $filename)."/".$nik_npwp_kehakiman."/".$jenis_pajak_id);
                        $src = "http://10.15.90.96/assets/LOGO%20BAPENDA-01.png";
                        $blank = $filename;
                    } else{
                        $filename = $dokumen->lampiran_dokumen;
                        $href = url('images/PPAT/no-image.jpg');
                        $src = asset('images/no-image.jpg');
                        $blank = "no-image.jpg";
                    }
                    $i++;
                } else{
                    $filename = str_replace("HCP://", "", $datDokumen[0]->file_name);
                    $href = url('ppat/pelayanan/download_dokumen_bphtb/'. str_replace('/', '+', $filename)."/".$nik_npwp_kehakiman."/".$jenis_pajak_id);
                    $src = "http://10.15.90.96/assets/LOGO%20BAPENDA-01.png";
                    $blank = $filename;

                }
                $html .= '<div class="row clearfix">
                            <div class="col-xs-12">
                                <div style="width: 100px; float: left; margin-right: 15px;">
                                    <img src="'.$src.'" class="img-responsive thumbnail" id="dokumen_photo'.$filename.'" style="max-width: 100%; max-height: 100px;">
                                </div>
                                <div style="float: left;">
                                    <strong>'.$caption_dok.'</strong><br>
                                    <span id="filename_dokumen'.$filename.'"><a href="'.$href.'" target="_blank">'.$blank.'</a></span>
                                </div>
                            </div>
                        </div>';
            } else{
                $folder = $user->nik.'depepe';
                $info = get_dokumen_info($bphtb->id_nopd, $dokumen->id_template_dok_pel, $folder, 'PPAT');
                $html .= '<div class="row clearfix">
                            <div class="col-xs-12">
                                <div style="width: 100px; float: left; margin-right: 15px;">
                                    <img src="'.$info->src.'" class="img-responsive thumbnail" id="dokumen_photo'.$dokumen->id_template_dok_pel.'" style="max-width: 100%; max-height: 100px;">
                                </div>
                                <div style="float: left;">
                                    <strong>'.$caption_dok.'</strong><br>
                                    <span id="filename_dokumen'.$dokumen->id_template_dok_pel.'"><a href="'.url('images/PPAT/'.$folder.'/'.$info->lampiran_dokumen).'" target="_blank">'.$info->dokumen.'</a></span>
                                </div>
                            </div>
                        </div>';
            }
        }
        if($bphtb->is_pengurangan == 1){
            $html.= '<h4>G. Dokumen Pendukung Pelaporan</h4>
                <hr>';
            $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
            WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 1
            AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 0 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            foreach ($dokpel as $dokumen) {
                $datDokumen = DokumenPendukungCoreTax::where('id_nopd', $request->id)->where('id_jenis_dokumen', $dokumen->id_jenis_dokumen)->latest('tgl_rekam')->get();
                $caption_dok = $dokumen->nm_sub_detail ? $dokumen->lampiran_dokumen .' ('.$dokumen->nm_sub_detail.')' : $dokumen->lampiran_dokumen;
                if(isset($datDokumen[0]->file_name)){

                    if($dokumen->id_jenis_dokumen == 90035034){

                        if(isset($datDokumen[$i]->file_name)){

                            $filename = str_replace("HCP://", "", $datDokumen[$i]->file_name);
                            $href = url('ppat/pelayanan/download_dokumen_bphtb/'. str_replace('/', '+', $filename)."/".$nik_npwp_kehakiman."/".$jenis_pajak_id);
                            $src = "http://10.15.90.96/assets/LOGO%20BAPENDA-01.png";
                            $blank = $filename;
                        } else{
                            $filename = $dokumen->lampiran_dokumen;
                            $href = url('images/PPAT/no-image.jpg');
                            $src = asset('images/no-image.jpg');
                            $blank = "no-image.jpg";
                        }
                        $i++;
                    } else{
                        $filename = str_replace("HCP://", "", $datDokumen[0]->file_name);
                        $href = url('ppat/pelayanan/download_dokumen_bphtb/'. str_replace('/', '+', $filename)."/".$nik_npwp_kehakiman."/".$jenis_pajak_id);
                        $src = "http://10.15.90.96/assets/LOGO%20BAPENDA-01.png";
                        $blank = $filename;

                    }
                    $html .= '<div class="row clearfix">
                                <div class="col-xs-12">
                                    <div style="width: 100px; float: left; margin-right: 15px;">
                                        <img src="'.$src.'" class="img-responsive thumbnail" id="dokumen_photo'.$filename.'" style="max-width: 100%; max-height: 100px;">
                                    </div>
                                    <div style="float: left;">
                                        <strong>'.$caption_dok.'</strong><br>
                                        <span id="filename_dokumen'.$filename.'"><a href="'.$href.'" target="_blank">'.$blank.'</a></span>
                                    </div>
                                </div>
                            </div>';
                } else{
                    $folder = $user->nik.'depepe';
                    $info = get_dokumen_info($bphtb->id_nopd, $dokumen->id_template_dok_pel, $folder, 'PPAT');
                    // dd($info);die;
                    $html .= '<div class="row clearfix">
                                <div class="col-xs-12">
                                    <div style="width: 100px; float: left; margin-right: 15px;">
                                        <img src="'.$info->src.'" class="img-responsive thumbnail" id="dokumen_photo'.$dokumen->id_template_dok_pel.'" style="max-width: 100%; max-height: 100px;">
                                    </div>
                                    <div style="float: left;">
                                        <strong>'.$caption_dok.'</strong><br>
                                        <span id="filename_dokumen'.$dokumen->id_template_dok_pel.'"><a href="'.url('images/PPAT/'.$folder.'/'.$info->lampiran_dokumen).'" target="_blank">'.$info->dokumen.'</a></span>
                                    </div>
                                </div>
                            </div>';
                }
            }
        } elseif($bphtb->is_pembebasan == 2) {
            $html.= '<h4>G. Dokumen Pendukung Pelaporan</h4>
                <hr>';
            $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
            WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 1
            AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 0 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            foreach ($dokpel as $dokumen) {
                $datDokumen = DokumenPendukungCoreTax::where('id_nopd', $request->id)->where('id_jenis_dokumen', $dokumen->id_jenis_dokumen)->latest('tgl_rekam')->get();
                $caption_dok = $dokumen->nm_sub_detail ? $dokumen->lampiran_dokumen .' ('.$dokumen->nm_sub_detail.')' : $dokumen->lampiran_dokumen;
                if(isset($datDokumen[0]->file_name)){

                    if($dokumen->id_jenis_dokumen == 90035034){

                        if(isset($datDokumen[$i]->file_name)){

                            $filename = str_replace("HCP://", "", $datDokumen[$i]->file_name);
                            $href = url('ppat/pelayanan/download_dokumen_bphtb/'. str_replace('/', '+', $filename)."/".$nik_npwp_kehakiman."/".$jenis_pajak_id);
                            $src = "http://10.15.90.96/assets/LOGO%20BAPENDA-01.png";
                            $blank = $filename;
                        } else{
                            $filename = $dokumen->lampiran_dokumen;
                            $href = url('images/PPAT/no-image.jpg');
                            $src = asset('images/no-image.jpg');
                            $blank = "no-image.jpg";
                        }
                        $i++;
                    } else{
                        $filename = str_replace("HCP://", "", $datDokumen[0]->file_name);
                        $href = url('ppat/pelayanan/download_dokumen_bphtb/'. str_replace('/', '+', $filename)."/".$nik_npwp_kehakiman."/".$jenis_pajak_id);
                        $src = "http://10.15.90.96/assets/LOGO%20BAPENDA-01.png";
                        $blank = $filename;

                    }
                    $html .= '<div class="row clearfix">
                                <div class="col-xs-12">
                                    <div style="width: 100px; float: left; margin-right: 15px;">
                                        <img src="'.$src.'" class="img-responsive thumbnail" id="dokumen_photo'.$filename.'" style="max-width: 100%; max-height: 100px;">
                                    </div>
                                    <div style="float: left;">
                                        <strong>'.$caption_dok.'</strong><br>
                                        <span id="filename_dokumen'.$filename.'"><a href="'.$href.'" target="_blank">'.$blank.'</a></span>
                                    </div>
                                </div>
                            </div>';
                } else{
                    $folder = $user->nik.'depepe';
                    $info = get_dokumen_info($bphtb->id_nopd, $dokumen->id_template_dok_pel, $folder, 'PPAT');
                    // dd($info);die;
                    $html .= '<div class="row clearfix">
                                <div class="col-xs-12">
                                    <div style="width: 100px; float: left; margin-right: 15px;">
                                        <img src="'.$info->src.'" class="img-responsive thumbnail" id="dokumen_photo'.$dokumen->id_template_dok_pel.'" style="max-width: 100%; max-height: 100px;">
                                    </div>
                                    <div style="float: left;">
                                        <strong>'.$caption_dok.'</strong><br>
                                        <span id="filename_dokumen'.$dokumen->id_template_dok_pel.'"><a href="'.url('images/PPAT/'.$folder.'/'.$info->lampiran_dokumen).'" target="_blank">'.$info->dokumen.'</a></span>
                                    </div>
                                </div>
                            </div>';
                }
            }
        }

        $bphtb->pembetulan = PembetulanController::getDetail($bphtb->id_nopd);
        $bphtb->dokumen = $html;
        $listSubjek = $this->_getListNamaSubjekBphtb($bphtb->id_nopd);
        if (isset($listSubjek['listnama'], $listSubjek['listnpwpd'])){
            $bphtb->nama = $listSubjek['listnama'];
            $bphtb->npwpd = $listSubjek['listnpwpd'];
        }

        return json_encode($bphtb);
    }

    private function _getListNamaSubjekBphtb($id_nopd){
        $listSubjekBphtb = DatSubjekBphtb::with(['subjek'])->where('id_nopd', $id_nopd)->orderBy('id_subjek_bphtb')->get();
        if($listSubjekBphtb->count() > 0){
            $listSubjek = [
                'listnama' => [],
                'listnpwpd' => [],
            ];
            foreach ($listSubjekBphtb as $subjekBphtb){
                if ($subjekBphtb->subjek != null && !empty($subjekBphtb->subjek->nama))
                    $listSubjek['listnama'][] = $subjekBphtb->subjek->nama;
                if ($subjekBphtb->subjek != null && !empty($subjekBphtb->subjek->npwpd_new))
                    $listSubjek['listnpwpd'][] = $subjekBphtb->subjek->npwpd_new;
            }

            $listSubjek['listnama'] = implode(', ', $listSubjek['listnama']);
            $listSubjek['listnpwpd'] = implode(', ', $listSubjek['listnpwpd']);

            return $listSubjek;
        }

        return false;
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

            $checkNopExist = DB::table('BPHTB_VW_V_DAT_NJOP')->where(
                                'NOP', $nop
                            )->first();
            if (empty($checkNopExist)) {
                $data['status'] = '- <strong>NOP tidak ditemukan!!</strong>';
            }else{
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
                                        (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) = '".$data['nop']."'
                                    ORDER BY THN_PAJAK_SPPT DESC
                                    FETCH NEXT 5 ROWS ONLY");
                // if (!$pajaks) {
                //     $data['status'] = '- <strong>NOP tidak ditemukan!!</strong>';
                // } else {
                    $tunggakan = $this->tunggakan($nop);
                    $data['lunas'] = $tunggakan == 0 ? true : false;
                // }
            }
        }
        return view('ppat.bphtb.check', compact('pajaks', 'data'));
    }

    public function add(Request $request)
    {
        $nop = $request->nop;
        $tunggakan = $this->tunggakan($nop);
        if ($tunggakan > 0 || empty($nop)) {
            return redirect('ppat/objekpajak/bphtb');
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
        return view('ppat.bphtb.add', compact('user', 'objekpajak', 'nop'));
    }

    public function add_new(Request $request)
    {
        $nop = $request->nop;
        $tunggakan = $this->tunggakan($nop);
        if ($tunggakan > 0 || empty($nop)) {
            return redirect('ppat/objekpajak/bphtb');
        }
        $user = Auth::User();
        if (!empty($user->rt && !empty($user->rw))) {
            $kdpos = !empty($user->kdpos) ? ' Kode Pos '.$user->kdpos : '';
            $user->alamat = $user->alamat.' RT. '.$user->rt.' RW. '.$user->rw.$kdpos;
        }
        //$objekpajak = DatNjop::where('nop', $nop)->first();

        $objekpajak = $this->objekpajaknew($nop);

        //dd($objekpajak);
        if (!empty($objekpajak->rt_op && !empty($objekpajak->rw_op))) {
            $objekpajak->jalan_op = $objekpajak->jalan_op.' RT. '.$objekpajak->rt_op.' RW. '.$objekpajak->rw_op;
        }

        // dd($objekpajak);

        $ref_jenis = RefParam::select('id_param','lookup_id','nm_lookup', 'nom')->where('jenis_id', 11)->where('group_id', '3')->where('status_aktif', 'Y')->orderBy('nm_lookup')->get();
        $ref_jenis_non = RefParam::select('id_param','lookup_id','nm_lookup', 'nom')->where('jenis_id', 11)->where('group_id', '14')->where('status_aktif', 'Y')->orderBy('nm_lookup')->get();
        $ref_akta = RefParam::select('lookup_id','nm_lookup')->where('jenis_id', 11)->where('group_id', '3')->where('status_aktif', 'Y')->get();
        $ref_hak = RefParam::select('lookup_id','nm_lookup')->where('jenis_id', 11)->where('group_id', '4')->where('status_aktif', 'Y')->get();
        $ref_jenis_penjual = RefParam::select('id_param', 'lookup_id','nm_lookup', 'nom')->where('jenis_id', 11)->where('group_id', '10')->where('status_aktif', 'Y')->get();
        $ref_jns_daftar = RefParam::select('id_param', 'lookup_id','nm_lookup', 'nom')->whereRaw("GROUP_ID=7 and JENIS_ID=90")->get();
        $ref_kategori = RefParam::select('id_param', 'lookup_id','nm_lookup', 'nom')->whereRaw("GROUP_ID=8 and JENIS_ID=90")->get();
        $ref_status_cabang = RefParam::select('id_param', 'lookup_id','nm_lookup', 'nom')->whereRaw("GROUP_ID=9 and JENIS_ID=90")->get();
        $ref_bentuk_badan = RefParam::select('id_param', 'lookup_id','nm_lookup', 'nom')->whereRaw("GROUP_ID=10 and JENIS_ID=90")->get();
        $ref_permodalan_pemilikan = RefParam::select('id_param', 'lookup_id','nm_lookup', 'nom')->whereRaw("GROUP_ID=11 and JENIS_ID=90")->get();
        // dd($ref_hak);
        $objekpajak->njop_bumi = $objekpajak->total_luas_bumi > 0 ? $objekpajak->njop_bumi / $objekpajak->total_luas_bumi : 0;
        $objekpajak->njop_bng = $objekpajak->total_luas_bng > 0 ? $objekpajak->njop_bng / $objekpajak->total_luas_bng : 0;
        $objekpajak->njop_bumi_bersama = $objekpajak->total_luas_bumi_bersama > 0 ? $objekpajak->njop_bumi_bersama / $objekpajak->total_luas_bumi_bersama : 0;
        $objekpajak->njop_bng_bersama = $objekpajak->total_luas_bng_bersama > 0 ? $objekpajak->njop_bng_bersama / $objekpajak->total_luas_bng_bersama : 0;

        if (!empty(explode(",", $objekpajak->koordinat)) ) {
            $koordinat = explode(",", $objekpajak->koordinat);
            $latitude = !empty($koordinat[0]) ? $koordinat[0] : '-0';
            $longitude = !empty($koordinat[1]) ? $koordinat[1] : '0';

            $latitude = is_numeric($latitude) ? $latitude : '-0';
            $longitude = is_numeric($longitude) ? $longitude : '0';
        } else {
            $latitude = '-0';
            $longitude = '0';
        }

        $ref_propinsi = RefPropinsi::select('kd_propinsi', 'nm_propinsi')->orderBy('nm_propinsi', 'asc')->get();
        $ref_dati2 = RefDati2::select('kd_propinsi','kd_dati2', 'nm_dati2')->orderBy('nm_dati2', 'asc')->get();
        $ref_kecamatan = RefKecamatan::select('kd_kecamatan', 'nm_kecamatan')->orderBy('nm_kecamatan', 'asc')->get();
        $ref_kelurahan = RefKelurahan::select('kd_kelurahan', 'nm_kelurahan')->orderBy('nm_kelurahan', 'asc')->get();
        $selectedID = 71;
        $kd_kec = '031';
        $kd_kel = '001';

        return view('ppat.bphtb.add_new', compact('user', 'selectedID', 'kd_kec', 'kd_kel', 'objekpajak', 'nop', 'ref_jenis', 'ref_jenis_non', 'ref_akta', 'ref_hak', 'ref_jenis_penjual', 'ref_jns_daftar', 'ref_kategori', 'ref_status_cabang', 'ref_bentuk_badan', 'ref_permodalan_pemilikan','ref_propinsi','ref_dati2','ref_kecamatan','ref_kelurahan', 'latitude', 'longitude'));
    }

    protected function tunggakan($nop)
    {
        // $tunggakan = DB::select("SELECT SUM(PIUTANG_POKOK) PIUTANG_POKOK FROM (SELECT
        //     TO_CHAR(TGL_JATUH_TEMPO_SPPT,'DD FMMONTH YYYY','nls_date_language = INDONESIAN') TGL_JATUH_TEMPO,
        //     CASE
        //         WHEN TOT_PIUTANG = 0 THEN 'LUNAS'
        //         ELSE 'BELUM LUNAS'
        //     END STATUS_PEMBAYARAN,
        //     THN_PAJAK_SPPT,
        //     PBB_YG_HARUS_DIBAYAR_SPPT,
        //     TOT_PIUTANG PIUTANG_POKOK
        //     FROM V_PIUTANG_PBB@DBLINK_PBB_NEW
        //     WHERE
        //         KD_PROPINSI=SUBSTR('".$nop."', 1, 2) AND
        //         KD_DATI2=SUBSTR('".$nop."', 3, 2) AND
        //         KD_KECAMATAN=SUBSTR('".$nop."', 5, 3) AND
        //         KD_KELURAHAN=SUBSTR('".$nop."', 8, 3) AND
        //         KD_BLOK=SUBSTR('".$nop."', 11, 3) AND
        //         NO_URUT=SUBSTR('".$nop."', 14, 4) AND
        //         KD_JNS_OP=SUBSTR('".$nop."', 18, 1)
        //     ORDER BY THN_PAJAK_SPPT DESC)");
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
                (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) = '".$nop."'
            ORDER BY THN_PAJAK_SPPT DESC
            FETCH NEXT 5 ROWS ONLY)");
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

    protected function objekpajaknew($nop)
    {
        /*
        $objekpajaknew = DB::select("SELECT a.*,
            (SELECT x.NM_DATI2 FROM BPHTB_TBL_REF_DATI2 x WHERE
            x.KD_DATI2 = a.KD_DATI2 AND x.KD_PROPINSI = a.KD_PROPINSI) NM_DATI2,
            (SELECT x.NM_KECAMATAN FROM BPHTB_TBL_REF_KECAMATAN x WHERE
            x.KD_KECAMATAN = a.KD_KECAMATAN AND x.KD_DATI2 = a.KD_DATI2 AND x.KD_PROPINSI = a.KD_PROPINSI) NM_KECAMATAN,
            (SELECT x.NM_KELURAHAN FROM BPHTB_TBL_REF_KELURAHAN x WHERE
            x.KD_KELURAHAN = a.KD_KELURAHAN AND x.KD_DATI2 = a.KD_DATI2 AND x.KD_KECAMATAN =
            a.KD_KECAMATAN AND x.KD_PROPINSI = a.KD_PROPINSI) NM_KELURAHAN
            FROM BPHTB_VW_V_DAT_NJOP a
            WHERE a.KD_PROPINSI=SUBSTR('".$nop."', 1, 2) AND
            a.KD_DATI2=SUBSTR('".$nop."', 3, 2) AND
            a.KD_KECAMATAN=SUBSTR('".$nop."', 5, 3) AND
            a.KD_KELURAHAN=SUBSTR('".$nop."', 8, 3) AND
            a.KD_BLOK=SUBSTR('".$nop."', 11, 3) AND
            a.NO_URUT=SUBSTR('".$nop."', 14, 4) AND
            a.KD_JNS_OP=SUBSTR('".$nop."', 18, 1)");
        */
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
        $bphtb->namawp = $request->namawp;
        $bphtb->statuswp = $request->statuswp;
        $bphtb->nikwp = $request->nikwp;
        $bphtb->npwpwp = preg_replace("/[^0-9]/", "", $request->npwpwp);
        $bphtb->alamatwp = $request->alamatwp;
        $bphtb->rtwp = $request->rtwp;
        $bphtb->rwwp = $request->rwwp;
        $bphtb->propinsiwp = $request->propinsiwp;
        $bphtb->kotawp = $request->kotawp;
        $bphtb->kecamatanwp = $request->kecamatanwp;
        $bphtb->kelurahanwp = $request->kelurahanwp;
        $bphtb->kdposwp = $request->kdposwp;
        $bphtb->telpwp = $request->telpwp;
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
        $bphtb->ppat = $user->userid;
        $bphtb->nm_ppat = strtoupper($user->nama_bpn);
        $bphtb->no_sk_ppat = $user->no_sk;
        $bphtb->status = 0;
        $bphtb->namapenjual = $request->namapenjual;
        $bphtb->alamatpenjual = $request->alamatpenjual;
        $bphtb->nikpenjual = $request->nikpenjual;
        $bphtb->npwppenjual = preg_replace("/[^0-9]/", "", $request->npwppenjual);
        $bphtb->jenistransaksi = $request->jenistransaksi;
        $bphtb->jenispengenaan = $request->jenispengenaan;
        $bphtb->dasarsetoran = 1;
        $bphtb->flag_balik_pbb = $request->flag_balik_pbb;
        $bphtb->sspd_input = 'PPAT';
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
                if ($request->hasFile('dokumen'.$dok->dokumenid)) {
                    $dokumen = $request->file('dokumen'.$dok->dokumenid);
                    $folder = $user->nik.'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $destination = $pajakonlinefiles.'/Data-PPAT/'.$folder;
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
            return redirect('ppat/objekpajak/bphtb');
        } else {
            session()->flash('error', 'Data BPHTB gagal ditambahkan.');
            return redirect('ppat/objekpajak/bphtb/add?nop='.$request->nop);
        }
    }

    protected function replace($n)
    {
        if ($n) {
            return str_replace(",", ".", str_replace(".", "", "$n"));
        }
    }

    public function create_new(Request $request)
    {
        Log::info($request->all());
        $user = Auth::User();
        // BPHTB
        $dual = DB::select('SELECT SEQ_TMP_DAT_SSPD_BPHTB.NEXTVAL AS NEXTID FROM DUAL')[0];
        // $dual_s = DB::select('SELECT CORETAX_NG.DAT_SUBJEK_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];
        $dual_o = DB::select('SELECT BPHTB_SEQ_DAT_OBJEK_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];
        $id = $dual->nextid;
        $kantor = Kantor::where('kd_dati2', $request->kddati2op)->where('kd_kecamatan', $request->kdkecamatanop)->first();
        $format = str_pad(11, 2, 0, STR_PAD_LEFT) . $request->kddati2op . $request->kdkecamatanop . $request->kdkelurahanop . date('ym');
        $nopd = DatPenomoran::generateNomor('NOPD', $format, 4);
        $objek_pajak = $this->objekpajaknew($request->nop_objek);
        if($request->jenis_transaksi == "HARGA TRANSAKSI"){
            $jenis_transaksi =11011001;
        }else if($request->jenis_transaksi == "NILAI PASAR"){
            $jenis_transaksi =11011002;
        }else{
            $jenis_transaksi =11011003;
        }

        if($request->jenis_transaksi_lelang == "BUKAN LELANG"){
            $jenis_transaksi_lelang = 11006001;
        }else{
            $jenis_transaksi_lelang = 11006002;
        }
        $data_subjek = null;
        $isPerorangan = $request->statuswp == 1;

        try{
            \DB::connection('coretax')->beginTransaction();
            $listSubjek = [];
            $cek_pengenaan = false;
            foreach($request->input('identitas') as $identitas){
                $id_jenis_nik = '90049002';

                if ($isPerorangan) {
                    if(strtoupper($identitas['provinsi_penjual_ktp']) == 'DKI JAKARTA'){
                        $id_jenis_nik = '90049001';
                        $cek_pengenaan = true;
                    }

                    $dati2 = RefDati2::where('nm_dati2', $identitas['kabkot_penjual_ktp'])->first();
                    if(!empty($dati2)){
                        $id_prov =(empty($dati2)) ? null :  $dati2->kd_propinsi;
                        $id_dati2 = (empty($dati2)) ? null :  $dati2->kd_dati2;
                        $kd_wilayah_huni_domisili = (empty($dati2)) ? null : ($id_prov . $id_dati2 . $identitas['kd_kecamatan_penjual_ktp'] .  $identitas['kd_kelurahan_penjual_ktp']);
                    }else{
                        $kd_wilayah_huni_domisili = null;
                        $identitas['kelurahan_penjual_ktp'] = null;
                        $identitas['kecamatan_penjual_ktp'] = null;
                        $identitas['kabkot_penjual_ktp'] = null;
                        $identitas['provinsi_penjual_ktp'] = null;
                    }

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
                } else {
                    if(strtoupper($identitas['kd_provinsi']) == '31'){
                        $id_jenis_nik = '90049001';
                    }

                    $prov = RefPropinsi::where('kd_propinsi', $identitas['kd_provinsi'])->first();
                    if(!empty($prov)){
                        $kota = RefDati2::where('kd_dati2', $identitas['kd_kota_wp_badan'])->where('kd_propinsi', $identitas['kd_provinsi'])->first();
                        if(!empty($kota)){
                            $kec = RefKecamatan::where('kd_dati2', $identitas['kd_kota_wp_badan'])->where('kd_propinsi', $identitas['kd_provinsi'])->where('kd_kecamatan', $identitas['kd_kecamatan_wp_badan'])->first();
                            if(!empty($kec)){
                                $kel = RefKelurahan::where('kd_dati2', $identitas['kd_kota_wp_badan'])->where('kd_propinsi', $identitas['kd_provinsi'])->where('kd_kecamatan', $identitas['kd_kecamatan_wp_badan'])->where('kd_kelurahan', $identitas['kd_kelurahan_wp_badan'])->first();
                                $nama_prov = (empty($prov)) ? null : strtoupper($prov['nm_propinsi']);
                                $nama_kota = (empty($kota)) ? null :  strtoupper($kota['nm_dati2']);
                                $nama_kec = (empty($kec)) ? null :  strtoupper($kec['nm_kecamatan']);
                                $nama_kel = (empty($kel)) ? null : strtoupper($kel['nm_kelurahan']);
                                $kd_wilayah_huni_domisili_badan =  $identitas['kd_provinsi'] .  $identitas['kd_kota_wp_badan'] . $identitas['kd_kecamatan_wp_badan'] .  $identitas['kd_kelurahan_wp_badan'];
                            }else{
                                $nama_prov = null;
                                $nama_kota = null;
                                $nama_kec = null;
                                $nama_kel = null;
                                $kd_wilayah_huni_domisili_badan = null;
                            }
                        }else{
                            $nama_prov = null;
                            $nama_kota = null;
                            $nama_kec = null;
                            $nama_kel = null;
                            $kd_wilayah_huni_domisili_badan = null;
                        }
                    }else{
                        $nama_prov = null;
                        $nama_kota = null;
                        $nama_kec = null;
                        $nama_kel = null;
                        $kd_wilayah_huni_domisili_badan = null;
                    }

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

                $dataSubjek = DatSubjek::whereRaw("(npwpd = '".$subjek["npwpd"]."' OR npwpd_new = '".$subjek["npwpd_new"]."')")->first();

                $tgl_lahir = null;
                if (!$dataSubjek) { //NEW
                    $dataSubjek = DatSubjek::create($subjek);
                    if ($isPerorangan){ //PRIBADI
                        $orderdate = explode('-', $identitas['tgl_lahir']);
                        $tgl_lahir = $orderdate[2].'-'.$orderdate[1].'-'.$orderdate[0];
                        if($identitas['kebangsaan_wp'] == '90002002'){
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
                                //'tgl_upd' => date('Y-m-d H:i;s'),
                                'nip_petugas' => 'eBPHTB',
                                'id_status' => '90025001',
                                'id_kawin' => (!empty($identitas['status_perkawinan_wp'])) ? $identitas['status_perkawinan_wp']: '90001001',
                                'kd_wilayah_huni' => $kd_wilayah_huni_domisili,
                                'kd_wilayah_domisili' => $kd_wilayah_huni_domisili,
                            );
                            $cek_dat_subjek_pribadi = DatSubjekPribadi::whereRaw("(id_npwpd = '".$subjek_pribadi["id_npwpd"]."' OR npwpd = '".$subjek_pribadi["npwpd"]."')")->first();
                            if (isset($cek_dat_subjek_pribadi["id_npwpd"])) {
                                $data_subjek_pribadi = $cek_dat_subjek_pribadi;
                            } else {
                                $data_subjek_pribadi= DatSubjekPribadi::firstOrCreate($subjek_pribadi);
                            }
                        } else{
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
                                //'tgl_upd' => date('Y-m-d H:i;s'),
                                'nip_petugas' => 'eBPHTB',
                                'id_status' => '90025001',
                                'id_kawin' => (!empty($identitas['status_perkawinan_wp'])) ? $identitas['status_perkawinan_wp']: '90001001',
                                'kd_wilayah_huni' => $kd_wilayah_huni_domisili,
                                'kd_wilayah_domisili' => $kd_wilayah_huni_domisili,
                            );
                            $cek_dat_subjek_pribadi = DatSubjekPribadi::whereRaw("(id_npwpd = '".$subjek_pribadi["id_npwpd"]."' OR npwpd = '".$subjek_pribadi["npwpd"]."')")->first();
                            if (isset($cek_dat_subjek_pribadi["id_npwpd"])) {
                                $data_subjek_pribadi = $cek_dat_subjek_pribadi;
                            } else {
                                $data_subjek_pribadi= DatSubjekPribadi::firstOrCreate($subjek_pribadi);
                            }
                        }
                         //SAVE LOG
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
                            'fax_badan' => $identitas['fax_wp_badan'],
                            'email_badan' => $identitas['email_wp_badan'],
                            //'tgl_upd' => date('Y-m-d H:i;s'),
                            'nip_petugas' => 'eBPHTB',
                            'kd_wilayah_badan' => $kd_wilayah_huni_domisili_badan,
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
                    $tgl_lahir = null;
                    if ($isPerorangan){ //PRIBADI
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
                            'kebangsaan' => $identitas['kebangsaan_wp'],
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
                            //'tgl_upd' => date('Y-m-d H:i;s'),
                            'nip_petugas' => 'eBPHTB',
                            'id_status' => '90025001',
                            'kd_wilayah_huni' => $kd_wilayah_huni_domisili,
                            'kd_wilayah_domisili' => $kd_wilayah_huni_domisili,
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

                    }else{ //BADAN
                        DatSubjek::where('npwpd_new', $dataSubjek['npwpd_new'])
                        ->update([
                            'nama' => strtoupper($identitas['nama_badan']),
                            'alamat' => strtoupper($identitas['alamat_badan']),
                            'telepon' => $identitas['tlp_wp_badan'],
                            'no_hp' => $identitas['hp_wp_badan'],
                            'email' => $identitas['email_wp_badan'],
                            'id_jenis_nik' => $id_jenis_nik,
                        ]);

                        DatSubjekBadan::where('id_npwpd', $dataSubjek['id_npwpd'])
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
                            'fax_badan' => $identitas['fax_wp_badan'],
                            'email_badan' => $identitas['email_wp_badan'],
                            // 'tgl_upd' => date('Y-m-d H:i;s'),
                            'nip_petugas' => 'eBPHTB',
                            'kd_wilayah_badan' => $kd_wilayah_huni_domisili_badan,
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

            if($cek_pengenaan == false && $request->bphtb_pembebasan == '1') {
                return Redirect::back()->with('cek_pengenaan', 'false')->with('bphtb_pembebasan', '1');
            }
            // Get CORETAX_NG Ref Unit
            $unit = RefUnit::where("id_kantor_pajol", $kantor->id)->where('thn_akhir', 9999)->first();

            $data_objek = new DatObjek;
            $data_objek->id_nopd = $dual_o->nextid;
            $data_objek->id_unit = $objek_pajak->id_unit;
            $data_objek->nopd = $nopd;
            $data_objek->nopd_new = $nopd;
            // $data_objek->alamat_op = $request->kawasan." ".$request->alamat_wp;
            $data_objek->alamat_op = $request->jalan;
            $data_objek->nama_op = $data_subjek->nama;
            $data_objek->id_jns_pajak = 11;
            $data_objek->id_npwpd = $data_subjek->id_npwpd;
            $data_objek->id_status = 90025001;
            $data_objek->nop_pbb =  $request->nop_objek;
            $data_objek->kawasan = $request->kawasan;
            $data_objek->jalan = $request->jalan;
            $data_objek->blok_no = $request->blok_objek;
            $data_objek->rt = $request->rtwp;
            $data_objek->rw = $request->rwwp;
            $data_objek->kota = $request->kabupaten;
            $data_objek->kecamatan = $request->kecamatan;
            $data_objek->kelurahan = $request->kelurahan;
            $data_objek->propinsi = 'DKI JAKARTA';
            // $data_objek->id_wil = !empty($kantor->id) ? $kantor->id : '';
            $data_objek->id_wil = $objek_pajak->id_wil;
            $data_objek->nip_petugas = 'eBPHTB';
            $data_objek->lon = $request->longitude;
            $data_objek->lat = $request->latitude;

            $success = $data_objek->save();

            foreach ($listSubjek as $value){
                $subjekBphtb = new DatSubjekBphtb();
                $subjekBphtb->id_nopd = $data_objek->id_nopd;
                $subjekBphtb->id_npwpd = $value;
                $subjekBphtb->source_pajak = 'eBPHTB';
                $success = $success && $subjekBphtb->save();
            }

            if ($success){
                \DB::commit();
                \DB::connection('coretax')->commit();
            } else {
                return redirect()->back()->withErrors(["Data Subjek BPHTB gagal ditambahkan."]);
                \DB::connection('coretax')->rollBack();
            }
        }catch(\Exception $ex){
            Log::info($ex->getMessage());
            return redirect()->back()->withErrors(["Data Subjek BPHTB gagal ditambahkan."]);
        }

        //SAVE LOG
        LogSubjek::create($data_log);

        $kd_perolehan = explode(' ', $request->jenis_hak_tanah);

        $bphtb = new BPHTBNEW;
        $bphtb->id_nopd_bphtb =$dual->nextid;
        $bphtb->id_nopd =  $data_objek->id_nopd;
        $bphtb->nop = $request->nop_objek;
        $bphtb->hrgtransaksi = $this->replace($request->nilai_jenis_transaksi);
        // $bphtb->id_wil = !empty($kantor->id) ? $kantor->id : '';
        $bphtb->id_wil = $objek_pajak->id_wil;
        $bphtb->npop = $this->replace($request->npop_bphtb);
        $bphtb->npoptkp = $this->replace($request->npoptkp_bphtb);
        $bphtb->npopkp = $this->replace($request->npopkp_bphtb);
        $bphtb->luasbangunan = $this->replace($request->luasbangunan);
        $bphtb->njopbangunanm2 = $this->replace($request->njopbangunan);
        $bphtb->njopbangunan = $this->replace($request->luasnjopbangunan);
        $bphtb->kd_perolehan = $kd_perolehan[0];
        $bphtb->id_nilai_transaksi = $jenis_transaksi;
        $bphtb->id_status_sspd = 2;
        $bphtb->id_sertipikat = $request->jenis_hak;
        $bphtb->tgl_sertipikat = $request->tanggal_surat_hak;
        $bphtb->tgl_terima_akta = $request->tanggal_akta;
        $bphtb->no_sertipikat = $request->nomor_surat_hak;
        $bphtb->id_aphb = $request->jenis_aphb;
        $bphtb->pembagi_aphb = $request->nilai_aphb;
        $bphtb->nilai_aphb = $this->replace($request->nilai_aphb_awal);
        $bphtb->id_transaksi_lelang = $jenis_transaksi_lelang;
        $bphtb->luas_bumi = $this->replace($request->luastanah);
        $bphtb->njopbumim2 = $this->replace($request->njoptanah);
        $bphtb->njopbumi = $this->replace($request->luasnjoptanah);
        $bphtb->luasbumibersama = $this->replace($request->luas_tanah_bersama);
        $bphtb->njopbumibersamam2 = $this->replace($request->njop_tanah_bersama);
        $bphtb->njopbumibersama = $this->replace($request->luas_njop_tanah_bersama);
        $bphtb->luasbangunanbersama = $this->replace($request->luas_bangunan_bersama);
        $bphtb->njopbangunanbersamam2 = $this->replace($request->njop_bangunan_bersama);
        $bphtb->njopbangunanbersama = $this->replace($request->luas_njop_bangunan_bersama);
        $bphtb->id_jenis_objek = $request->jenis_obj;

        $bphtb->id_jenis_njop = $request->jenis_njop;
        $bphtb->no_sk_njop = $request->no_sk_njop;
        $bphtb->tahun_njop = $request->tahun_njop;
        $bphtb->njop_total =  $this->replace($request->njoptotal);

        $jns_pnj = $request->jenis_penjual;
        if(empty($jns_pnj)){
            $jns_pnj = $request->jenis_penjual2;
        }
        $bphtb->id_jenis_penjual = $jns_pnj;

        $nm_penjual = $request->nama_penjual;
        if(empty($nm_penjual)){
            $nm_penjual = $request->nama_penjual2;
        }
        $bphtb->nama_penjual = $nm_penjual;

        $alamat_pnj = $request->alamat_penjual;
        if(empty($alamat_pnj)){
            $alamat_pnj = $request->alamat_penjual2;
        }
        $bphtb->alamat_penjual = $alamat_pnj;
        $bphtb->dpp = $this->replace($request->dpp_bphtb);
        $bphtb->tarif = $this->replace($request->tarif_bphtb);
        $bphtb->bphtb_terutang = $this->replace($request->bphtb_terhutang);
        $bphtb->id_pengenaan_sspd = $this->replace($request->select_pengenaan);
        $bphtb->persen_pengenaan_sspd = $this->replace($request->persentase_pengenaan);
        $bphtb->nilai_pengenaan_sspd =  $this->replace($request->pengenaan_bphtb);
        $bphtb->persen_pengurangan = $this->replace($request->input('persentase-pengurangan'));
        $bphtb->nilai_pengurangan = $this->replace($request->input('jumlah-pengurangan'));

        if($request->input('pemotongan-radio-group') == "pengurangan"){
            $bphtb->is_pengurangan = 1;
        }

        if($request->jenis_obj == "2") {
            $bphtb->bank = 90022000;
            $bphtb->id_jenis_setoran = 11009001;
            $bphtb->tgl_bayar = date('Y-m-d H:i;s');
            $kd_perolehan = explode(' ', $request->jenis_hak_tanah_non);
        } elseif($request->bphtb_pembebasan == "1"){
            $bphtb->bank = 90022000;
            $bphtb->id_jenis_setoran = 11009001;
            $bphtb->tgl_bayar = date('Y-m-d H:i;s');
        } elseif($request->bphtb_dibayar == 0 || $request->status_sspd == 'SSPD NIHIL'){
            $bphtb->bank = 90022000;
            $bphtb->id_jenis_setoran = 11009001;
            $bphtb->tgl_bayar = date('Y-m-d H:i;s');
        } else {
            $kd_perolehan = explode(' ', $request->jenis_hak_tanah);
        }
        $bphtb->kd_perolehan = $kd_perolehan[0];

        $bphtb->bphtb_harus_dibayar_sspd = $this->replace($request->bphtb_dibayar);
        $bphtb->nik_ppat = $user->nik;
        $bphtb->nama_ppat = $user->nama;
        $bphtb->npwp_ppat = $user->npwp;
        $bphtb->nip_petugas = $user->nik;
        $bphtb->lat_objek = $request->latitude;
        $bphtb->long_objek = $request->longitude;

        $npwp_pnj = str_replace(".", "", "$request->npwp_penjual");
        if(empty($npwp_pnj)){
            $npwp_pnj = str_replace(".", "", "$request->npwp_penjual2");
        }
        $bphtb->npwp_penjual = $npwp_pnj;

        $nik_pnj = str_replace(".", "", "$request->nik_penjual");
        if(empty($nik_pnj)){
            $nik_pnj = str_replace(".", "", "$request->nik_penjual");
        }
        $bphtb->nik_penjual = $nik_pnj;

        $bphtb->sspd_input = 'PPAT';

        $bphtb->is_pembebasan = 0;
        if ($request->bphtb_pembebasan == 1) {
            $bphtb->is_pembebasan = 1;
        }

        $bphtb->persen_pembebasan = 0;
        $bphtb->nilai_pembebasan = 0;
        if($request->input('pembebasan103-checkbox')){
            $bphtb->is_pembebasan = 2;
            $bphtb->persen_pembebasan = $request->persentase_pembebasan103;
            $bphtb->nilai_pembebasan = $this->replace($request->nilai_pembebasan_103);
        }
        $bphtb->bphtb_sudah_dibayar = $this->replace($request->bphtb_sudah_dibayar);

        //var_dump($bphtb->hrgtransaksi);die();
        // Log Insert #01
        if ($bphtb->save()) {
            if($isPerorangan){
                if($request->bphtb_pembebasan == "1") {
                    $pembayaran = new DatPembayaran();
                    $pembayaran->tahun_pajak = date('Y');
                    $pembayaran->tgl_pembayaran = date('Y-m-d H:i;s');
                    $pembayaran->id_jenis_pajak = 11;
                    $pembayaran->id_tempat_pembayaran = 90022000;
                    $pembayaran->id_jenis_setoran = 11009001;
                    $pembayaran->id_npwpd =  $data_subjek->id_npwpd;
                    $pembayaran->id_nopd =  $data_objek->id_nopd;
                    $pembayaran->kd_pengesahan =  $this->generateNTpd();
                    $pembayaran->npwpd =  $data_subjek->npwpd;
                    $pembayaran->nopd =  $request->nop_objek;
                    $pembayaran->nama_wp =  strtoupper($data_subjek->nama);
                    $pembayaran->alamat_wp =  strtoupper($data_subjek->alamat);
                    $pembayaran->jml_yg_dibayar = 0;
                    $pembayaran->jml_pokok = 0;
                    $pembayaran->jml_sanksi = 0;
                    $pembayaran->jml_denda = 0;
                    $pembayaran->jml_bunga = 0;
                    $pembayaran->nip_petugas = $user->nik;
                    $pembayaran->id_status = 90025001;
                    // $pembayaran->save();
                    // Log Update #01
                    if ($pembayaran->save()) {
                        // Log Delete
                        session()->flash('success', 'Data BPHTB berhasil ditambahkan.');
                        return redirect('ppat/pelayanan/tambah_bphtb_pembebasan?q='.$bphtb->id_nopd);
                    } else {
                        return redirect('ppat/objekpajak/bphtb');
                    }
                } elseif($request->jenis_obj == "2") {
                    $pembayaran = new DatPembayaran();
                    $pembayaran->tahun_pajak = date('Y');
                    $pembayaran->tgl_pembayaran = date('Y-m-d H:i;s');
                    $pembayaran->id_jenis_pajak = 11;
                    $pembayaran->id_tempat_pembayaran = 90022000;
                    $pembayaran->id_jenis_setoran = 11009001;
                    $pembayaran->id_npwpd =  $data_subjek->id_npwpd;
                    $pembayaran->id_nopd =  $data_objek->id_nopd;
                    $pembayaran->kd_pengesahan =  $this->generateNTpd();
                    $pembayaran->npwpd =  $data_subjek->npwpd;
                    $pembayaran->nopd =  $request->nop_objek;
                    $pembayaran->nama_wp =  strtoupper($data_subjek->nama);
                    $pembayaran->alamat_wp =  strtoupper($data_subjek->alamat);
                    $pembayaran->jml_yg_dibayar = 0;
                    $pembayaran->jml_pokok = 0;
                    $pembayaran->jml_sanksi = 0;
                    $pembayaran->jml_denda = 0;
                    $pembayaran->jml_bunga = 0;
                    $pembayaran->nip_petugas = $user->nik;
                    $pembayaran->id_status = 90025001;
                    // $pembayaran->save();
                    // Log Update #02
                    if ($pembayaran->save()) {
                        // Log Delete
                        session()->flash('success', 'Data BPHTB berhasil ditambahkan.');
                        return redirect('ppat/pelayanan/tambah_bphtb?q='.$bphtb->id_nopd);
                    } else {
                        return redirect('ppat/objekpajak/bphtb');
                    }

                } elseif($request->persentase_pembebasan103 == 100) {
                    $pembayaran = new DatPembayaran();
                    $pembayaran->tahun_pajak = date('Y');
                    $pembayaran->tgl_pembayaran = date('Y-m-d H:i;s');
                    $pembayaran->id_jenis_pajak = 11;
                    $pembayaran->id_tempat_pembayaran = 90022000;
                    $pembayaran->id_jenis_setoran = 11009001;
                    $pembayaran->id_npwpd =  $data_subjek->id_npwpd;
                    $pembayaran->id_nopd =  $data_objek->id_nopd;
                    $pembayaran->kd_pengesahan =  $this->generateNTpd();
                    $pembayaran->npwpd =  $identitas['nik_wp'];
                    $pembayaran->nopd =  $request->nop_objek;
                    $pembayaran->nama_wp =  strtoupper($identitas['nm_wp']);
                    $pembayaran->alamat_wp =  strtoupper($identitas['alamat_wp']);
                    $pembayaran->jml_yg_dibayar = 0;
                    $pembayaran->jml_pokok = 0;
                    $pembayaran->jml_sanksi = 0;
                    $pembayaran->jml_denda = 0;
                    $pembayaran->jml_bunga = 0;
                    $pembayaran->nip_petugas = $user->nik;
                    $pembayaran->id_status = 90025001;
                    // $pembayaran->save();
                    // Log Update #02
                    if ($pembayaran->save()) {
                        // Log Delete
                        session()->flash('success', 'Data BPHTB berhasil ditambahkan.');
                        return redirect('ppat/pelayanan/tambah_bphtb_pembebasan_103?q='.$bphtb->id_nopd);
                    } else {
                        return redirect('ppat/objekpajak/bphtb');
                    }
                } elseif($request->bphtb_dibayar == 0 || $request->status_sspd == 'SSPD NIHIL'){
                    $pembayaran = new DatPembayaran();
                    $pembayaran->tahun_pajak = date('Y');
                    $pembayaran->tgl_pembayaran = date('Y-m-d H:i;s');
                    $pembayaran->id_jenis_pajak = 11;
                    $pembayaran->id_tempat_pembayaran = 90022000;
                    $pembayaran->id_jenis_setoran = 11009001;
                    $pembayaran->id_npwpd =  $data_subjek->id_npwpd;
                    $pembayaran->id_nopd =  $data_objek->id_nopd;
                    $pembayaran->kd_pengesahan =  $this->generateNTpd();
                    $pembayaran->npwpd =  $data_subjek->npwpd;
                    $pembayaran->nopd =  $request->nop_objek;
                    $pembayaran->nama_wp =  strtoupper($data_subjek->nama);
                    $pembayaran->alamat_wp =  strtoupper($data_subjek->alamat);
                    $pembayaran->jml_yg_dibayar = 0;
                    $pembayaran->jml_pokok = 0;
                    $pembayaran->jml_sanksi = 0;
                    $pembayaran->jml_denda = 0;
                    $pembayaran->jml_bunga = 0;
                    $pembayaran->nip_petugas = $user->nik;
                    $pembayaran->id_status = 90025001;
                    // $pembayaran->save();
                    // Log Update #03
                    if ($pembayaran->save()) {
                        // Log Delete
                        session()->flash('success', 'Data BPHTB berhasil ditambahkan.');
                        return redirect('ppat/pelayanan/tambah_bphtb?q='.$bphtb->id_nopd);
                    } else {
                        return redirect('ppat/objekpajak/bphtb');
                    }
                } else {
                    if($request->bphtb_pembebasan == "1" || $request->input('pemotongan-radio-group') == "pengenaan") {
                        $pembayaran = new DatPembayaran();
                        $pembayaran->tahun_pajak = date('Y');
                        $pembayaran->tgl_pembayaran = date('Y-m-d H:i;s');
                        $pembayaran->id_jenis_pajak = 11;
                        $pembayaran->id_tempat_pembayaran = 90022000;
                        $pembayaran->id_jenis_setoran = 11009001;
                        $pembayaran->id_npwpd =  $data_subjek->id_npwpd;
                        $pembayaran->id_nopd =  $data_objek->id_nopd;
                        $pembayaran->kd_pengesahan =  $this->generateNTpd();
                        $pembayaran->npwpd =  $data_subjek->npwpd;
                        $pembayaran->nopd =   $request->nop_objek;
                        $pembayaran->nama_wp =  strtoupper($data_subjek->nama);
                        $pembayaran->alamat_wp =  strtoupper($data_subjek->alamat);
                        $pembayaran->jml_yg_dibayar = 0;
                        $pembayaran->jml_pokok = 0;
                        $pembayaran->jml_sanksi = 0;
                        $pembayaran->jml_denda = 0;
                        $pembayaran->jml_bunga = 0;
                        $pembayaran->nip_petugas = $user->nik;
                        $pembayaran->id_status = 90025001;
                        // $pembayaran->save();
                        // Log Update #04
                        if ($pembayaran->save()) {
                            // Log Delete
                            session()->flash('success', 'Data BPHTB berhasil ditambahkan.');
                            return Redirect::to('ppat/pelayanan/tambah_bphtb_pembebasan?q='.$bphtb->id_nopd);
                        } else {
                            return redirect('ppat/objekpajak/bphtb');
                        }
                    } else {
                        return Redirect::back()->with('id_nopd', $bphtb->id_nopd);
                    }
                }
            } else{
                if($request->bphtb_pembebasan == "1") {
                    $pembayaran = new DatPembayaran();
                    $pembayaran->tahun_pajak = date('Y');
                    $pembayaran->tgl_pembayaran = date('Y-m-d H:i;s');
                    $pembayaran->id_jenis_pajak = 11;
                    $pembayaran->id_tempat_pembayaran = 90022000;
                    $pembayaran->id_jenis_setoran = 11009001;
                    $pembayaran->id_npwpd =  $data_subjek->id_npwpd;
                    $pembayaran->id_nopd =  $data_objek->id_nopd;
                    $pembayaran->kd_pengesahan =  $this->generateNTpd();
                    $pembayaran->npwpd =  preg_replace("/[^0-9]/", "", $data_subjek->npwpd);
                    $pembayaran->nopd =  $request->nop_objek;
                    $pembayaran->nama_wp =  strtoupper($data_subjek->nama);
                    $pembayaran->alamat_wp =  strtoupper($data_subjek->alamat);
                    $pembayaran->jml_yg_dibayar = 0;
                    $pembayaran->jml_pokok = 0;
                    $pembayaran->jml_sanksi = 0;
                    $pembayaran->jml_denda = 0;
                    $pembayaran->jml_bunga = 0;
                    $pembayaran->nip_petugas = $request->nik_ppat;
                    $pembayaran->id_status = 90025001;
                    // $pembayaran->save();
                    // Log Update #05
                    if ($pembayaran->save()) {
                        // Log Delete
                        session()->flash('success', 'Data BPHTB berhasil ditambahkan.');
                        return redirect('ppat/pelayanan/tambah_bphtb_pembebasan?q='.$bphtb->id_nopd);
                    } else {
                        return redirect('ppat/objekpajak/bphtb');
                    }
                } elseif($request->jenis_obj == "2") {
                    $pembayaran = new DatPembayaran();
                    $pembayaran->tahun_pajak = date('Y');
                    $pembayaran->tgl_pembayaran = date('Y-m-d H:i;s');
                    $pembayaran->id_jenis_pajak = 11;
                    $pembayaran->id_tempat_pembayaran = 90022000;
                    $pembayaran->id_jenis_setoran = 11009001;
                    $pembayaran->id_npwpd =  $data_subjek->id_npwpd;
                    $pembayaran->id_nopd =  $data_objek->id_nopd;
                    $pembayaran->kd_pengesahan =  $this->generateNTpd();
                    $pembayaran->npwpd =  preg_replace("/[^0-9]/", "", $data_subjek->npwpd);
                    $pembayaran->nopd =  $request->nop_objek;
                    $pembayaran->nama_wp =  strtoupper($data_subjek->nama);
                    $pembayaran->alamat_wp =  strtoupper($data_subjek->alamat);
                    $pembayaran->jml_yg_dibayar = 0;
                    $pembayaran->jml_pokok = 0;
                    $pembayaran->jml_sanksi = 0;
                    $pembayaran->jml_denda = 0;
                    $pembayaran->jml_bunga = 0;
                    $pembayaran->nip_petugas = $request->nik_ppat;
                    $pembayaran->id_status = 90025001;
                    // $pembayaran->save();
                    // Log Update #06
                    if ($pembayaran->save()) {
                        // Log Delete
                        session()->flash('success', 'Data BPHTB berhasil ditambahkan.');
                        return redirect('ppat/pelayanan/tambah_bphtb?q='.$bphtb->id_nopd);
                    } else {
                        return redirect('ppat/objekpajak/bphtb');
                    }

                } elseif($request->bphtb_dibayar == 0 || $request->status_sspd == 'SSPD NIHIL'){
                    $pembayaran = new DatPembayaran();
                    $pembayaran->tahun_pajak = date('Y');
                    $pembayaran->tgl_pembayaran = date('Y-m-d H:i;s');
                    $pembayaran->id_jenis_pajak = 11;
                    $pembayaran->id_tempat_pembayaran = 90022000;
                    $pembayaran->id_jenis_setoran = 11009001;
                    $pembayaran->id_npwpd =  $data_subjek->id_npwpd;
                    $pembayaran->id_nopd =  $data_objek->id_nopd;
                    $pembayaran->kd_pengesahan =  $this->generateNTpd();
                    $pembayaran->npwpd =  preg_replace("/[^0-9]/", "", $data_subjek->npwpd);
                    $pembayaran->nopd =  $request->nop_objek;
                    $pembayaran->nama_wp =  strtoupper($data_subjek->nama);
                    $pembayaran->alamat_wp =  strtoupper($data_subjek->alamat);
                    $pembayaran->jml_yg_dibayar = 0;
                    $pembayaran->jml_pokok = 0;
                    $pembayaran->jml_sanksi = 0;
                    $pembayaran->jml_denda = 0;
                    $pembayaran->jml_bunga = 0;
                    $pembayaran->nip_petugas = $request->nik_ppat;
                    $pembayaran->id_status = 90025001;
                    // $pembayaran->save();
                    // Log Update #07
                    if ($pembayaran->save()) {
                        // Log Delete
                        session()->flash('success', 'Data BPHTB berhasil ditambahkan.');
                        return redirect('ppat/pelayanan/tambah_bphtb?q='.$bphtb->id_nopd);
                    } else {
                        return redirect('ppat/objekpajak/bphtb');
                    }
                } else {
                    if($request->bphtb_pembebasan == "1" || $request->input('pemotongan-radio-group') == "pengenaan") {
                        $pembayaran = new DatPembayaran();
                        $pembayaran->tahun_pajak = date('Y');
                        $pembayaran->tgl_pembayaran = date('Y-m-d H:i;s');
                        $pembayaran->id_jenis_pajak = 11;
                        $pembayaran->id_tempat_pembayaran = 90022000;
                        $pembayaran->id_jenis_setoran = 11009001;
                        $pembayaran->id_npwpd =  $data_subjek->id_npwpd;
                        $pembayaran->id_nopd =  $data_objek->id_nopd;
                        $pembayaran->kd_pengesahan =  $this->generateNTpd();
                        $pembayaran->npwpd =  preg_replace("/[^0-9]/", "", $data_subjek->npwpd);
                        $pembayaran->nopd =  $request->nop_objek;
                        $pembayaran->nama_wp =  strtoupper($data_subjek->nama);
                        $pembayaran->alamat_wp =  strtoupper($data_subjek->alamat);
                        $pembayaran->jml_yg_dibayar = 0;
                        $pembayaran->jml_pokok = 0;
                        $pembayaran->jml_sanksi = 0;
                        $pembayaran->jml_denda = 0;
                        $pembayaran->jml_bunga = 0;
                        $pembayaran->nip_petugas = $request->nik_ppat;
                        $pembayaran->id_status = 90025001;
                        // $pembayaran->save();
                        // Log Update #08
                        if ($pembayaran->save()) {
                            // Log Delete
                            session()->flash('success', 'Data BPHTB berhasil ditambahkan.');
                            return Redirect::to('ppat/pelayanan/tambah_bphtb_pembebasan?q='.$bphtb->id_nopd);
                        } else {
                            return redirect('ppat/objekpajak/bphtb');
                        }
                    } else {
                        return Redirect::back()->with('id_nopd', $bphtb->id_nopd);
                    }
                }
            }
        } else {
            session()->flash('error', 'Data BPHTB gagal ditambahkan.');
            return redirect('ppat/objekpajak/bphtb/add?nop='.$request->nop);
        }
    }

    public function create_new_dokumen(Request $request)
    {
        // dd($request->hasFile());
        $user = Auth::User();
        $folder = $user->nik.'depepe';
        $nik_npwp_kehakiman = $user->nik;
        $jenis_pajak_id = '11';
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $destination = $pajakonlinefiles.'/Data-PPAT/'.$folder;
        $id_nopd = $request->id_nopd;
        $tgl_rekam = date('Y-m-d H:i:s');

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);

        foreach (dokumen_uploads_coretax() as $dok) {
            // dd($dok);
            if ($request->hasFile('dokumen'.$dok->id_template_dok_pel)) {
                $dokumen = $request->file('dokumen'.$dok->id_template_dok_pel);
                $id_jenis_dokumen = $dok->id_jenis_dokumen;
                $path_dokumen = $destination.'/'.$id_jenis_dokumen.'_'.str_replace(' ', '_', $dok->lampiran_dokumen).'_'.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                $file_name = $id_nopd.'_'.str_replace(' ', '_', $dok->lampiran_dokumen).'_'.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();

                if ($dokumen->isValid()) {
                    if (!config('bprd.hcp_upload')) {
                        $dokumen->move($destination, $file_name);
                        $upload = true;
                    } else {
                        // HCP upload
                        $hcp->uploadHCPFileNew($dokumen, $file_name, $nik_npwp_kehakiman, $jenis_pajak_id);
                        $file_name = 'HCP://' . $file_name;
                        $upload = true;
                    }
                    DB::insert('INSERT INTO BPHTB_TBL_DAT_DOKUMEN
                    (id_nopd, id_jenis_dokumen, path_dokumen, tgl_rekam, file_name) VALUES (?, ?, ?, ?, ?)',
                    [$id_nopd, $id_jenis_dokumen, $path_dokumen, $tgl_rekam, $file_name]);
                }
            }
        }

        if(isset($upload)) {
            BPHTBNEW::where('id_nopd', $id_nopd)
                ->update(['id_status_sspd' => 1]
                        );
            session()->flash('success', 'Data BPHTB berhasil ditambahkan.');
            return redirect('ppat/pelayanan/tambah_bphtb?q='.$id_nopd);
        } else {
            session()->flash('error', 'Data BPHTB gagal ditambahkan.');
            return Redirect::to('ppat/objekpajak/bphtb/upload_dokumen?q='.$id_nopd);
        }

    }

    public function tambah_pelayanan_bphtb(Request $request)
    {
        // dd($generate_ntpd);
        $user = Auth::User();
        $id_nopd = $request->query->get('q');

        $rawData = DB::table('BPHTB_TBL_DAT_OBJEK AS dat_objek')
        ->join('BPHTB_TBL_DAT_SUBJEK as dat_subjek', 'dat_subjek.ID_NPWPD', '=', 'dat_objek.ID_NPWPD')
        ->join('TMP_DAT_SSPD_BPHTB as bphtb', 'bphtb.ID_NOPD', '=', 'dat_objek.ID_NOPD')
        ->where('dat_objek.ID_NOPD', $id_nopd)
        ->get();
        $data_tmp = $rawData[0];

        $dtaktap = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB')->where('id_nopd', $id_nopd)->first();

        $dtakta = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB as a')
        ->join('BPHTB_TBL_REF_PARAM as b', 'b.id_param', '=', 'a.id_akta')->where('a.id_nopd', $id_nopd)->first();

        $dtsertifikat = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB as a')
        ->join('BPHTB_TBL_REF_PARAM as b', 'b.id_param', '=', 'a.id_sertipikat')->where('a.id_nopd', $id_nopd)->first();
        $objek_pajak = $this->objekpajaknew($data_tmp->nop_pbb);
        // dd($data_tmp);

        $ref_jenis = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '3' AND status_aktif = 'Y'");
        $ref_akta = DB::select("SELECT id_param, lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '2' AND status_aktif = 'Y'");
        $ref_hak = DB::select("SELECT id_param, lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '4' AND status_aktif = 'Y'");
        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->whereIn('id_jenis_pajak', array('11'))->get();
        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();
        if($dtaktap->id_jenis_objek == 2 || $dtaktap->bphtb_terutang == 0){
            $detailpembayaran = DatPembayaran::where('id_nopd', $id_nopd)->first();
        } else{
            // $mbayarpajak = MBayarPajak::where('kode', $id_nopd)->first();
            // $detailpembayaran = DatPembayaran::where('kode_bayar', $mbayarpajak->kodebayar)->first();
            $detailpembayaran = DatPembayaran::where('id_nopd', $id_nopd)->first();
        }
        $detailpembayaran->tgl_pembayaran = date('d/m/Y', strtotime($detailpembayaran->tgl_pembayaran));
        $datepem = str_replace('/', '-', $detailpembayaran->tgl_pembayaran);
        $detailpembayaran->tgl_pembayaran_new = date('Y-m-d', strtotime($datepem));
        $generate_ntpd = $detailpembayaran->kd_pengesahan;
        $tempat_pembayaran = RefParam::where("id_param", $detailpembayaran->id_tempat_pembayaran)->first();

        $unit_id = str_pad(\Auth::user()->kantorid, 4, 0, STR_PAD_LEFT); // 4
        $jenispajak = str_pad(11, 2, 0, STR_PAD_LEFT); //2
        $jenispelayanan = str_pad(1, 2, 0, STR_PAD_LEFT); //2
        $tahunbulan = date('ym');
        $format = "$unit_id$jenispajak$jenispelayanan$tahunbulan";
        $nopel = DatPenomoran::generateNomor('NOPEL', $format, 4);
        $tgl_pelayanan = date("d/m/Y");

        $datpelayanan = RefJenisPelayananCT::where('id_jns_pajak', 11)->where('status_aktif', 'Y')->where('urut', 1)->get();
        $jenis_pelayanan = $datpelayanan->pluck('nama', 'id_jns_pelayanan')->toArray();

        $jenis_pelayanan_detail = DB::table('REF_JENIS_PELAYANAN_DETAIL_CORE')
            ->where('id_jns_pelayanan', $datpelayanan[0]->id_jns_pelayanan)
            ->where('status_aktif', 'Y')
            ->orderBy('urut', 'asc')
            ->orderBy('urut_detail_pelayanan', 'asc');

        if($dtaktap->id_jenis_objek == 2){
            $jenis_pelayanan_detail->where('id_jns_pelayanan_det', '1100101');
        } else {
            $jenis_pelayanan_detail->where('id_jns_pelayanan_det', '1100100');
        }

        $jenis_pelayanan_detail = $jenis_pelayanan_detail->get()
            ->pluck('nm_pelayanan_detail', 'id_jns_pelayanan_det')
            ->toArray();

        // if ($data_tmp->is_pengurangan == 1) {
        //     $datpelayanan = RefJenisPelayananCT::where('id_jns_pajak', 11)->where('status_aktif', 'Y')->where('urut', 7)->get();
        //     $jenis_pelayanan = $datpelayanan->pluck('nama', 'id_jns_pelayanan')->toArray();
        //     $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $datpelayanan[0]->id_jns_pelayanan)->where('status_aktif', 'Y')->orderBy('urut', 'asc')->orderBy('urut_detail_pelayanan', 'asc')->get()->pluck('nm_pelayanan_detail', 'id_jns_pelayanan_det')->toArray();
        // } else {
        //     $datpelayanan = RefJenisPelayananCT::where('id_jns_pajak', 11)->where('status_aktif', 'Y')->where('urut', 1)->get();
        //     $jenis_pelayanan = $datpelayanan->pluck('nama', 'id_jns_pelayanan')->toArray();
        //     $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $datpelayanan[0]->id_jns_pelayanan)->where('status_aktif', 'Y')->orderBy('urut', 'asc')->orderBy('urut_detail_pelayanan', 'asc')->get()->pluck('nm_pelayanan_detail', 'id_jns_pelayanan_det')->toArray();
        // }
        $pelayanan = $datpelayanan[0]->urut;
        $selectedID = 71;
        $kd_kec = '031';
        $kd_kel = '001';

        return view('ppat.bphtb.add_pelayanan_bphtb', compact('kd_kec','kd_kel','selectedID','user','jenisPajak','jeniskantor', 'objek_pajak', 'data_tmp','ref_jenis', 'ref_akta', 'ref_hak', 'generate_ntpd', 'nopel', 'detailpembayaran', 'id_nopd', 'tgl_pelayanan', 'jenis_pelayanan', 'jenis_pelayanan_detail', 'pelayanan', 'tempat_pembayaran', 'dtaktap', 'dtakta' , 'dtsertifikat'));
    }

    //TODO Farouk
    public function tambah_pelayanan_bphtb_pengurangan(Request $request)
    {
        // dd($generate_ntpd);
        $user = Auth::User();
        $id_nopd = $request->query->get('q');

        $rawData = DB::table('BPHTB_TBL_DAT_OBJEK AS dat_objek')
        ->join('BPHTB_TBL_DAT_SUBJEK as dat_subjek', 'dat_subjek.ID_NPWPD', '=', 'dat_objek.ID_NPWPD')
        ->join('TMP_DAT_SSPD_BPHTB as bphtb', 'bphtb.ID_NOPD', '=', 'dat_objek.ID_NOPD')
        ->where('dat_objek.ID_NOPD', $id_nopd)
        ->get();
        $data_tmp = $rawData[0];

        $objek_pajak = $this->objekpajaknew($data_tmp->nop_pbb);
        // dd($data_tmp);

        $ref_jenis = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '3' AND status_aktif = 'Y'");
        $ref_akta = DB::select("SELECT id_param, lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '2' AND status_aktif = 'Y'");
        $ref_hak = DB::select("SELECT id_param, lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '4' AND status_aktif = 'Y'");
        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->whereIn('id_jenis_pajak', array('11'))->get();
        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();
        $detailpembayaran = DatPembayaran::where('id_nopd', $id_nopd)->first();
        $detailpembayaran->tgl_pembayaran = date('d/m/Y', strtotime($detailpembayaran->tgl_pembayaran));
        $datepem = str_replace('/', '-', $detailpembayaran->tgl_pembayaran);
        $detailpembayaran->tgl_pembayaran_new = date('Y-m-d', strtotime($datepem));
        $generate_ntpd = $detailpembayaran->kd_pengesahan;
        $tempat_pembayaran = RefParam::where("id_param", $detailpembayaran->id_tempat_pembayaran)->first();

        $unit_id = str_pad(\Auth::user()->kantorid, 4, 0, STR_PAD_LEFT); // 4
        $jenispajak = str_pad(11, 2, 0, STR_PAD_LEFT); //2
        $jenispelayanan = str_pad(1, 2, 0, STR_PAD_LEFT); //2
        $tahunbulan = date('ym');
        $format = "$unit_id$jenispajak$jenispelayanan$tahunbulan";
        $nopel = DatPenomoran::generateNomor('NOPEL', $format, 4);
        $tgl_pelayanan = date("d/m/Y");

        if ($data_tmp->is_pengurangan == 1) {
            $datpelayanan = RefJenisPelayananCT::where('id_jns_pajak', 11)->where('status_aktif', 'Y')->where('urut', 7)->get();
            $jenis_pelayanan = $datpelayanan->pluck('nama', 'id_jns_pelayanan')->toArray();
            $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $datpelayanan[0]->id_jns_pelayanan)->where('status_aktif', 'Y')->orderBy('urut', 'asc')->orderBy('urut_detail_pelayanan', 'asc')->get()->pluck('nm_pelayanan_detail', 'id_jns_pelayanan_det')->toArray();
        } else {
            $datpelayanan = RefJenisPelayananCT::where('id_jns_pajak', 11)->where('status_aktif', 'Y')->where('urut', 1)->get();
            $jenis_pelayanan = $datpelayanan->pluck('nama', 'id_jns_pelayanan')->toArray();
            $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $datpelayanan[0]->id_jns_pelayanan)->where('status_aktif', 'Y')->orderBy('urut', 'asc')->orderBy('urut_detail_pelayanan', 'asc')->get()->pluck('nm_pelayanan_detail', 'id_jns_pelayanan_det')->toArray();
        }
        $pelayanan = $datpelayanan[0]->urut;
        $selectedID = 71;
        $kd_kec = '031';
        $kd_kel = '001';

        return view('ppat.bphtb.add_pelayanan_bphtb_pengurangan', compact('kd_kec','kd_kel','selectedID','user','jenisPajak','jeniskantor', 'objek_pajak', 'data_tmp','ref_jenis', 'ref_akta', 'ref_hak', 'generate_ntpd', 'nopel', 'detailpembayaran', 'id_nopd', 'tgl_pelayanan', 'jenis_pelayanan', 'jenis_pelayanan_detail', 'pelayanan', 'tempat_pembayaran'));
    }

    public function tambah_pelayanan_bphtb_pembebasan(Request $request)
    {
        $generate_ntpd = $this->generateNTpd();
        // dd($generate_ntpd);
        $user = Auth::User();
        $id_nopd = $request->query->get('q');

        $rawData = DB::table('BPHTB_TBL_DAT_OBJEK AS dat_objek')
                    ->join('BPHTB_TBL_DAT_SUBJEK as dat_subjek', 'dat_subjek.ID_NPWPD', '=', 'dat_objek.ID_NPWPD')
                    ->join('TMP_DAT_SSPD_BPHTB as bphtb', 'bphtb.ID_NOPD', '=', 'dat_objek.ID_NOPD')
                    ->where('dat_objek.ID_NOPD', $id_nopd)
                    ->get();
        $data_tmp = $rawData[0];
        // dd($data_tmp);
        $objek_pajak = $this->objekpajaknew($data_tmp->nop_pbb);
        // dd($data_tmp);

        $ref_jenis = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '3' AND status_aktif = 'Y'");
        $ref_akta = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '2' AND status_aktif = 'Y'");
        $ref_hak = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '4' AND status_aktif = 'Y'");
        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->whereIn('id_jenis_pajak', array('11'))->get();
        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();

        $unit_id = str_pad(\Auth::user()->kantorid, 4, 0, STR_PAD_LEFT); // 4
        $jenispajak = str_pad(11, 2, 0, STR_PAD_LEFT); //2
        $jenispelayanan = str_pad(1, 2, 0, STR_PAD_LEFT); //2
        $tahunbulan = date('ym');
        $format = "$unit_id$jenispajak$jenispelayanan$tahunbulan";
        $nopel = DatPenomoran::generateNomor('NOPEL', $format, 4);

        $selectedID = 71;
        $kd_kec = '031';
        $kd_kel = '001';

        return view('ppat.bphtb.add_pelayanan_bphtb_pembebasan', compact('kd_kec','kd_kel','selectedID','user','jenisPajak','jeniskantor', 'objek_pajak', 'data_tmp','ref_jenis', 'ref_akta', 'ref_hak', 'generate_ntpd', 'nopel', 'id_nopd'));
    }

    public function tambah_pelayanan_bphtb_pembebasan_103(Request $request)
    {
        // dd($generate_ntpd);
        $user = Auth::User();
        $id_nopd = $request->query->get('q');

        $rawData = DB::table('BPHTB_TBL_DAT_OBJEK AS dat_objek')
        ->join('BPHTB_TBL_DAT_SUBJEK as dat_subjek', 'dat_subjek.ID_NPWPD', '=', 'dat_objek.ID_NPWPD')
        ->join('TMP_DAT_SSPD_BPHTB as bphtb', 'bphtb.ID_NOPD', '=', 'dat_objek.ID_NOPD')
        ->where('dat_objek.ID_NOPD', $id_nopd)
        ->get();
        $data_tmp = $rawData[0];

        $objek_pajak = $this->objekpajaknew($data_tmp->nop_pbb);
        // dd($data_tmp);

        $ref_jenis = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '3' AND status_aktif = 'Y'");
        $ref_akta = DB::select("SELECT id_param, lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '2' AND status_aktif = 'Y'");
        $ref_hak = DB::select("SELECT id_param, lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '4' AND status_aktif = 'Y'");
        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->whereIn('id_jenis_pajak', array('11'))->get();
        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();
        $detailpembayaran = DatPembayaran::where('id_nopd', $id_nopd)->first();
        $detailpembayaran->tgl_pembayaran = date('d/m/Y', strtotime($detailpembayaran->tgl_pembayaran));
        $datepem = str_replace('/', '-', $detailpembayaran->tgl_pembayaran);
        $detailpembayaran->tgl_pembayaran_new = date('Y-m-d', strtotime($datepem));
        $generate_ntpd = $detailpembayaran->kd_pengesahan;
        $tempat_pembayaran = RefParam::where("id_param", $detailpembayaran->id_tempat_pembayaran)->first();

        $unit_id = str_pad(\Auth::user()->kantorid, 4, 0, STR_PAD_LEFT); // 4
        $jenispajak = str_pad(11, 2, 0, STR_PAD_LEFT); //2
        $jenispelayanan = str_pad(1, 2, 0, STR_PAD_LEFT); //2
        $tahunbulan = date('ym');
        $format = "$unit_id$jenispajak$jenispelayanan$tahunbulan";
        $nopel = DatPenomoran::generateNomor('NOPEL', $format, 4);
        $tgl_pelayanan = date("d/m/Y");

        if ($data_tmp->is_pembebasan == 2) {
            if($data_tmp->persen_pembebasan == 75 ){
                $datpelayanan = RefJenisPelayananCT::where('id_jns_pajak', 11)->where('status_aktif', 'Y')->where('urut', 15)->get();
                $jenis_pelayanan = $datpelayanan->pluck('nama', 'id_jns_pelayanan')->toArray();
                $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $datpelayanan[0]->id_jns_pelayanan)->whereIn('id_jns_pelayanan_det', [1101501,1101502])->where('status_aktif', 'Y')->orderBy('urut', 'asc')->orderBy('urut_detail_pelayanan', 'asc')->get()->pluck('nm_pelayanan_detail', 'id_jns_pelayanan_det')->toArray();
            } else {
                $datpelayanan = RefJenisPelayananCT::where('id_jns_pajak', 11)->where('status_aktif', 'Y')->where('urut', 15)->get();
                $jenis_pelayanan = $datpelayanan->pluck('nama', 'id_jns_pelayanan')->toArray();
                $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $datpelayanan[0]->id_jns_pelayanan)->whereIn('id_jns_pelayanan_det', [1101503,1101504])->where('status_aktif', 'Y')->orderBy('urut', 'asc')->orderBy('urut_detail_pelayanan', 'asc')->get()->pluck('nm_pelayanan_detail', 'id_jns_pelayanan_det')->toArray();
            }
        } else {
            $datpelayanan = RefJenisPelayananCT::where('id_jns_pajak', 11)->where('status_aktif', 'Y')->where('urut', 1)->get();
            $jenis_pelayanan = $datpelayanan->pluck('nama', 'id_jns_pelayanan')->toArray();
            $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $datpelayanan[0]->id_jns_pelayanan)->where('status_aktif', 'Y')->orderBy('urut', 'asc')->orderBy('urut_detail_pelayanan', 'asc')->get()->pluck('nm_pelayanan_detail', 'id_jns_pelayanan_det')->toArray();
        }
        $pelayanan = $datpelayanan[0]->urut;
        $selectedID = 71;
        $kd_kec = '031';
        $kd_kel = '001';

        return view('ppat.bphtb.add_pelayanan_bphtb_pembebasan_103', compact('kd_kec','kd_kel','selectedID','user','jenisPajak','jeniskantor', 'objek_pajak', 'data_tmp','ref_jenis', 'ref_akta', 'ref_hak', 'generate_ntpd', 'nopel', 'detailpembayaran', 'id_nopd', 'tgl_pelayanan', 'jenis_pelayanan', 'jenis_pelayanan_detail', 'pelayanan', 'tempat_pembayaran'));
    }

    public function edit_pelayanan_bphtb(Request $request)
    {
        $user = Auth::User();
        $id_nopd = $request->query->get('q');

        // $data_tmp = DB::select('SELECT * FROM CORETAX_NG.DAT_OBJEK JOIN CORETAX_NG.DAT_SUBJEK ON CORETAX_NG.DAT_SUBJEK.ID_NPWPD = CORETAX_NG.DAT_OBJEK.ID_NPWPD JOIN TMP_DAT_SSPD_BPHTB ON CORETAX_NG.DAT_OBJEK.ID_NOPD = ?', [$id_nopd ])[0];
        $rawData = DB::table('BPHTB_TBL_DAT_OBJEK AS dat_objek')
                    ->join('BPHTB_TBL_DAT_SUBJEK as dat_subjek', 'dat_subjek.ID_NPWPD', '=', 'dat_objek.ID_NPWPD')
                    ->join('TMP_DAT_SSPD_BPHTB as bphtb', 'bphtb.ID_NOPD', '=', 'dat_objek.ID_NOPD')
                    ->where('dat_objek.ID_NOPD', $id_nopd)
                    ->get();
        $data_tmp = $rawData[0];
        if($data_tmp->is_pengurangan == 1 || $data_tmp->is_pembebasan == 2) {
            $id_jenis_pelayanan = 11001;
            $id_jenis_pelayanan_det = 1100100;
            $this->inject_tmp_reg_2($id_nopd, $id_jenis_pelayanan, $id_jenis_pelayanan_det);
        } elseif($data_tmp->is_pembebasan == 1) {
            $id_jenis_pelayanan = 11018;
        } else {
            $id_jenis_pelayanan = 11001;
        }

        $objek_pajak = $this->objekpajaknew($data_tmp->nop_pbb);

        $dtakta = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB as a')
        ->join('BPHTB_TBL_REF_PARAM as b', 'b.id_param', '=', 'a.id_akta')->where('a.id_nopd', $id_nopd)->first();

        $dtsertifikat = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB as a')
        ->join('BPHTB_TBL_REF_PARAM as b', 'b.id_param', '=', 'a.id_sertipikat')->where('a.id_nopd', $id_nopd)->first();

        $ref_jenis = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '3' AND status_aktif = 'Y'");
        $ref_akta = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '2' AND status_aktif = 'Y'");
        $ref_hak = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '4' AND status_aktif = 'Y'");
        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->whereIn('id_jenis_pajak', array('11'))->get();
        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();


        $tmp_reg_detail = TmpRegDetail::where("ID_NOPD", $id_nopd)->where('id_jenis_pelayanan', $id_jenis_pelayanan)->first();
        // $tmp_reg_detail = TmpRegDetail::where("ID_NOPD", $id_nopd)->orderBy('no_pelayanan', 'DESC')->first();
        $nopel = $tmp_reg_detail->no_pelayanan;
        $tmp_reg = TmpReg::where("id_pelayanan", $tmp_reg_detail->id_pelayanan)->first();

        if ($data_tmp->is_pembebasan != 1) {
            $detailpembayaran = DatPembayaran::where('id_nopd', $id_nopd)->first();
            $detailpembayaran->tgl_pembayaran = date('d/m/Y', strtotime($detailpembayaran->tgl_pembayaran));
            $generate_ntpd = $detailpembayaran->kd_pengesahan;
            $tempat_pembayaran = RefParam::where("id_param", $detailpembayaran->id_tempat_pembayaran)->first();
        }

        $unit_id = str_pad(\Auth::user()->kantorid, 4, 0, STR_PAD_LEFT); // 4
        $jenispajak = str_pad(11, 2, 0, STR_PAD_LEFT); //2
        $jenispelayanan = str_pad(1, 2, 0, STR_PAD_LEFT); //2
        $tahunbulan = date('ym');

        $datpelayanan = RefJenisPelayananCT::where('id_jns_pajak', 11)->where('status_aktif', 'Y')->where('urut', 1)->get();
        $jenis_pelayanan = $datpelayanan->pluck('nama', 'id_jns_pelayanan')->toArray();
        // $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $datpelayanan[0]->id_jns_pelayanan)->where('status_aktif', 'Y')->orderBy('urut', 'asc')->orderBy('urut_detail_pelayanan', 'asc')->get()->pluck('nm_pelayanan_detail', 'id_jns_pelayanan_det')->toArray();

        $dtaktap = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB')->where('id_nopd', $id_nopd)->first();

        $jenis_pelayanan_detail = DB::table('REF_JENIS_PELAYANAN_DETAIL_CORE')
            ->where('id_jns_pelayanan', $datpelayanan[0]->id_jns_pelayanan)
            ->where('status_aktif', 'Y')
            ->orderBy('urut', 'asc')
            ->orderBy('urut_detail_pelayanan', 'asc');

        if($dtaktap->id_jenis_objek == 2){
            $jenis_pelayanan_detail->where('id_jns_pelayanan_det', '1100101');
        } else {
            $jenis_pelayanan_detail->where('id_jns_pelayanan_det', '1100100');
        }

        $jenis_pelayanan_detail = $jenis_pelayanan_detail->get()
            ->pluck('nm_pelayanan_detail', 'id_jns_pelayanan_det')
            ->toArray();

        $pelayanan = $datpelayanan[0]->urut;

        $selectedID = 71;
        $kd_kec = '031';
        $kd_kel = '001';

        if ($data_tmp->is_pembebasan == 1) {
            return view('ppat.bphtb.edit_pelayanan_bphtb_pembebasan', compact('data_tmp', 'nopel', 'id_nopd', 'tmp_reg', 'tmp_reg_detail', 'dtakta', 'dtsertifikat', 'user'));
        } else {
            return view('ppat.bphtb.edit_pelayanan_bphtb', compact('kd_kec','kd_kel','selectedID','user','jenisPajak','jeniskantor', 'objek_pajak', 'data_tmp','ref_jenis', 'ref_akta', 'ref_hak', 'generate_ntpd', 'nopel', 'detailpembayaran', 'id_nopd', 'datpelayanan', 'jenis_pelayanan', 'jenis_pelayanan_detail', 'pelayanan', 'dtakta', 'dtsertifikat', 'tempat_pembayaran', 'tmp_reg', 'tmp_reg_detail'));
        }
    }

    public function edit_pelayanan_bphtb_pengurangan(Request $request)
    {
        $user = Auth::User();
        $id_nopd = $request->query->get('q');
        // $data_tmp = DB::select('SELECT * FROM CORETAX_NG.DAT_OBJEK JOIN CORETAX_NG.DAT_SUBJEK ON CORETAX_NG.DAT_SUBJEK.ID_NPWPD = CORETAX_NG.DAT_OBJEK.ID_NPWPD JOIN TMP_DAT_SSPD_BPHTB ON CORETAX_NG.DAT_OBJEK.ID_NOPD = ?', [$id_nopd ])[0];
        $rawData = DB::table('BPHTB_TBL_DAT_OBJEK AS dat_objek')
                    ->join('BPHTB_TBL_DAT_SUBJEK as dat_subjek', 'dat_subjek.ID_NPWPD', '=', 'dat_objek.ID_NPWPD')
                    ->join('TMP_DAT_SSPD_BPHTB as bphtb', 'bphtb.ID_NOPD', '=', 'dat_objek.ID_NOPD')
                    ->where('dat_objek.ID_NOPD', $id_nopd)
                    ->get();
        $data_tmp = $rawData[0];
        $id_jenis_pelayanan = 11007;
        $id_jenis_pelayanan_det = 1100700;
        $this->inject_tmp_reg_2($id_nopd, $id_jenis_pelayanan, $id_jenis_pelayanan_det);

        $objek_pajak = $this->objekpajaknew($data_tmp->nop_pbb);
        $dtakta = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB as a')
        ->join('BPHTB_TBL_REF_PARAM as b', 'b.id_param', '=', 'a.id_akta')->where('a.id_nopd', $id_nopd)->first();

        $dtsertifikat = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB as a')
        ->join('BPHTB_TBL_REF_PARAM as b', 'b.id_param', '=', 'a.id_sertipikat')->where('a.id_nopd', $id_nopd)->first();

        $ref_jenis = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '3' AND status_aktif = 'Y'");
        $ref_akta = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '2' AND status_aktif = 'Y'");
        $ref_hak = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '4' AND status_aktif = 'Y'");
        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->whereIn('id_jenis_pajak', array('11'))->get();
        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();
        $tmp_reg_detail = TmpRegDetail::where("ID_NOPD", $id_nopd)->where('id_jenis_pelayanan', $id_jenis_pelayanan)->first();
        // $tmp_reg_detail = TmpRegDetail::where("ID_NOPD", $id_nopd)->orderBy('no_pelayanan', 'ASC')->first();
        $nopel = $tmp_reg_detail->no_pelayanan;
        $tmp_reg = TmpReg::where("id_pelayanan", $tmp_reg_detail->id_pelayanan)->first();
        if ($data_tmp->is_pembebasan != 1) {
            $detailpembayaran = DatPembayaran::where('id_nopd', $id_nopd)->first();
            $detailpembayaran->tgl_pembayaran = date('d/m/Y', strtotime($detailpembayaran->tgl_pembayaran));
            $generate_ntpd = $detailpembayaran->kd_pengesahan;
            $tempat_pembayaran = RefParam::where("id_param", $detailpembayaran->id_tempat_pembayaran)->first();
        }

        $unit_id = str_pad(\Auth::user()->kantorid, 4, 0, STR_PAD_LEFT); // 4
        $jenispajak = str_pad(11, 2, 0, STR_PAD_LEFT); //2
        $jenispelayanan = str_pad(1, 2, 0, STR_PAD_LEFT); //2
        $tahunbulan = date('ym');
        $datpelayanan = RefJenisPelayananCT::where('id_jns_pajak', 11)->where('status_aktif', 'Y')->where('urut', 1)->get();

        if ($data_tmp->is_pengurangan == 1) {
            $datpelayanan = RefJenisPelayananCT::where('id_jns_pajak', 11)->where('status_aktif', 'Y')->where('urut', 7)->get();
            $jenis_pelayanan = $datpelayanan->pluck('nama', 'id_jns_pelayanan')->toArray();
            $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $datpelayanan[0]->id_jns_pelayanan)->where('status_aktif', 'Y')->orderBy('urut', 'asc')->orderBy('urut_detail_pelayanan', 'asc')->get()->pluck('nm_pelayanan_detail', 'id_jns_pelayanan_det')->toArray();
        } else {
            $datpelayanan = RefJenisPelayananCT::where('id_jns_pajak', 11)->where('status_aktif', 'Y')->where('urut', 1)->get();
            $jenis_pelayanan = $datpelayanan->pluck('nama', 'id_jns_pelayanan')->toArray();
            $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $datpelayanan[0]->id_jns_pelayanan)->where('status_aktif', 'Y')->orderBy('urut', 'asc')->orderBy('urut_detail_pelayanan', 'asc')->get()->pluck('nm_pelayanan_detail', 'id_jns_pelayanan_det')->toArray();
        }

        $pelayanan = $datpelayanan[0]->urut;
        $selectedID = 71;
        $kd_kec = '031';
        $kd_kel = '001';

        return view('ppat.bphtb.edit_pelayanan_bphtb_pengurangan', compact('kd_kec','kd_kel','selectedID','user','jenisPajak','jeniskantor', 'objek_pajak', 'data_tmp','ref_jenis', 'ref_akta', 'ref_hak', 'generate_ntpd', 'nopel', 'detailpembayaran', 'id_nopd', 'datpelayanan', 'jenis_pelayanan', 'jenis_pelayanan_detail', 'pelayanan', 'dtakta', 'dtsertifikat', 'tempat_pembayaran', 'tmp_reg', 'tmp_reg_detail'));
    }

    public function edit_pelayanan_bphtb_pembebasan_103(Request $request)
    {
        $user = Auth::User();
        $id_nopd = $request->query->get('q');
        // $data_tmp = DB::select('SELECT * FROM CORETAX_NG.DAT_OBJEK JOIN CORETAX_NG.DAT_SUBJEK ON CORETAX_NG.DAT_SUBJEK.ID_NPWPD = CORETAX_NG.DAT_OBJEK.ID_NPWPD JOIN TMP_DAT_SSPD_BPHTB ON CORETAX_NG.DAT_OBJEK.ID_NOPD = ?', [$id_nopd ])[0];
        $rawData = DB::table('BPHTB_TBL_DAT_OBJEK AS dat_objek')
                    ->join('BPHTB_TBL_DAT_SUBJEK as dat_subjek', 'dat_subjek.ID_NPWPD', '=', 'dat_objek.ID_NPWPD')
                    ->join('TMP_DAT_SSPD_BPHTB as bphtb', 'bphtb.ID_NOPD', '=', 'dat_objek.ID_NOPD')
                    ->where('dat_objek.ID_NOPD', $id_nopd)
                    ->get();
        $data_tmp = $rawData[0];
        $id_jenis_pelayanan = 11015;
        $id_jenis_pelayanan_det = 1101501;
        $this->inject_tmp_reg_2($id_nopd, $id_jenis_pelayanan, $id_jenis_pelayanan_det);

        $objek_pajak = $this->objekpajaknew($data_tmp->nop_pbb);
        $dtakta = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB as a')
        ->join('BPHTB_TBL_REF_PARAM as b', 'b.id_param', '=', 'a.id_akta')->where('a.id_nopd', $id_nopd)->first();

        $dtsertifikat = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB as a')
        ->join('BPHTB_TBL_REF_PARAM as b', 'b.id_param', '=', 'a.id_sertipikat')->where('a.id_nopd', $id_nopd)->first();

        $ref_jenis = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '3' AND status_aktif = 'Y'");
        $ref_akta = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '2' AND status_aktif = 'Y'");
        $ref_hak = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '4' AND status_aktif = 'Y'");
        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->whereIn('id_jenis_pajak', array('11'))->get();
        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();
        $tmp_reg_detail = TmpRegDetail::where("ID_NOPD", $id_nopd)->where('id_jenis_pelayanan', $id_jenis_pelayanan)->first();
        // $tmp_reg_detail = TmpRegDetail::where("ID_NOPD", $id_nopd)->orderBy('no_pelayanan', 'ASC')->first();
        $nopel = $tmp_reg_detail->no_pelayanan;
        $tmp_reg = TmpReg::where("id_pelayanan", $tmp_reg_detail->id_pelayanan)->first();
        if ($data_tmp->is_pembebasan != 1) {
            $detailpembayaran = DatPembayaran::where('id_nopd', $id_nopd)->first();
            $detailpembayaran->tgl_pembayaran = date('d/m/Y', strtotime($detailpembayaran->tgl_pembayaran));
            $generate_ntpd = $detailpembayaran->kd_pengesahan;
            $tempat_pembayaran = RefParam::where("id_param", $detailpembayaran->id_tempat_pembayaran)->first();
        }

        $unit_id = str_pad(\Auth::user()->kantorid, 4, 0, STR_PAD_LEFT); // 4
        $jenispajak = str_pad(11, 2, 0, STR_PAD_LEFT); //2
        $jenispelayanan = str_pad(1, 2, 0, STR_PAD_LEFT); //2
        $tahunbulan = date('ym');
        $datpelayanan = RefJenisPelayananCT::where('id_jns_pajak', 11)->where('status_aktif', 'Y')->where('urut', 1)->get();

        if ($data_tmp->is_pembebasan == 2) {
            if($data_tmp->persen_pembebasan == 75 ){
                $datpelayanan = RefJenisPelayananCT::where('id_jns_pajak', 11)->where('status_aktif', 'Y')->where('urut', 15)->get();
                $jenis_pelayanan = $datpelayanan->pluck('nama', 'id_jns_pelayanan')->toArray();
                $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $datpelayanan[0]->id_jns_pelayanan)->whereIn('id_jns_pelayanan_det', [1101501,1101502])->where('status_aktif', 'Y')->orderBy('urut', 'asc')->orderBy('urut_detail_pelayanan', 'asc')->get()->pluck('nm_pelayanan_detail', 'id_jns_pelayanan_det')->toArray();
            } else {
                $datpelayanan = RefJenisPelayananCT::where('id_jns_pajak', 11)->where('status_aktif', 'Y')->where('urut', 15)->get();
                $jenis_pelayanan = $datpelayanan->pluck('nama', 'id_jns_pelayanan')->toArray();
                $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $datpelayanan[0]->id_jns_pelayanan)->whereIn('id_jns_pelayanan_det', [1101503,1101504])->where('status_aktif', 'Y')->orderBy('urut', 'asc')->orderBy('urut_detail_pelayanan', 'asc')->get()->pluck('nm_pelayanan_detail', 'id_jns_pelayanan_det')->toArray();
            }
        } else {
            $datpelayanan = RefJenisPelayananCT::where('id_jns_pajak', 11)->where('status_aktif', 'Y')->where('urut', 1)->get();
            $jenis_pelayanan = $datpelayanan->pluck('nama', 'id_jns_pelayanan')->toArray();
            $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $datpelayanan[0]->id_jns_pelayanan)->where('status_aktif', 'Y')->orderBy('urut', 'asc')->orderBy('urut_detail_pelayanan', 'asc')->get()->pluck('nm_pelayanan_detail', 'id_jns_pelayanan_det')->toArray();
        }

        $pelayanan = $datpelayanan[0]->urut;
        $selectedID = 71;
        $kd_kec = '031';
        $kd_kel = '001';

        return view('ppat.bphtb.edit_pelayanan_bphtb_pembebasan_103', compact('kd_kec','kd_kel','selectedID','user','jenisPajak','jeniskantor', 'objek_pajak', 'data_tmp','ref_jenis', 'ref_akta', 'ref_hak', 'generate_ntpd', 'nopel', 'detailpembayaran', 'id_nopd', 'datpelayanan', 'jenis_pelayanan', 'jenis_pelayanan_detail', 'pelayanan', 'dtakta', 'dtsertifikat', 'tempat_pembayaran', 'tmp_reg', 'tmp_reg_detail'));
    }

    protected function generateNTpd()
    {
        $result = null;
        $data = \DB::table('DUAL')
            ->selectRaw("spopd.f_acak@DBLINK_POS(to_char(sysdate,'YYMMDDHH24MISS')||00, 'en') AS ntpd")
            ->first();
        if ($data) {
            $result = $data->ntpd;
        }

        return $result;
    }

    public function update_status($sspdbphtbid)
    {
        $user = Auth::User();
        $bphtb = BPHTB::where('sspdbphtbid', $sspdbphtbid)->where('userid', $user->userid)->where(DB::raw("TRIM(sspd_input)"),'PPAT')->first();
        $bphtb->status = 1;
        if ($bphtb->save()) {
            session()->flash('success', 'Status BPHTB berhasil diperbaharui. Dokumen Akan diverifikasi oleh Petugas.');
        } else {
            session()->flash('error', 'Status BPHTB gagal diperbaharui. Ada kesalahan database.');
        }
        return redirect('ppat/objekpajak/bphtb');
    }

    public function edit($sspdbphtbid)
    {
        $user = Auth::User();
        $bphtb = BPHTB::where('sspdbphtbid', $sspdbphtbid)->where('userid', $user->userid)->where(DB::raw("TRIM(sspd_input)"),'PPAT')->first();
        if (!$bphtb) {
            session()->flash('error', 'Data BPHTB tidak ditemukan.');
            return redirect('ppat/objekpajak/bphtb');
        }
        return view('ppat.bphtb.edit', compact('bphtb'));
    }

    public function update(Request $request, $sspdbphtbid)
    {
        $user = Auth::User();
        $bphtb = BPHTB::where('sspdbphtbid', $sspdbphtbid)->where('userid', $user->userid)->where(DB::raw("TRIM(sspd_input)"),'PPAT')->first();
        $bphtb->namawp = $request->namawp;
        $bphtb->statuswp = $request->statuswp;
        $bphtb->nikwp = $request->nikwp;
        $bphtb->npwpwp = preg_replace("/[^0-9]/", "", $request->npwpwp);
        $bphtb->alamatwp = $request->alamatwp;
        $bphtb->rtwp = $request->rtwp;
        $bphtb->rwwp = $request->rwwp;
        $bphtb->propinsiwp = $request->propinsiwp;
        $bphtb->kotawp = $request->kotawp;
        $bphtb->kecamatanwp = $request->kecamatanwp;
        $bphtb->kelurahanwp = $request->kelurahanwp;
        $bphtb->kdposwp = $request->kdposwp;
        $bphtb->telpwp = $request->telpwp;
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
                    $folder = $user->nik.'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $destination = $pajakonlinefiles.'/Data-PPAT/'.$folder;
                    $filename = str_replace('/', '_', $dok->dokumen).date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    if ($dokumen->isValid()) {
                        $dokumen->move($destination, $filename);
                        $dokumendb->dokumen = $filename;
                        $upload = true;
                        $dokumendb->save();
                    }
                }
            }
            session()->flash('success', 'Data BPHTB berhasil diperbaharui.');
        } else {
            session()->flash('error', 'Data BPHTB gagal diperbaharui.');
        }
        return redirect('ppat/objekpajak/bphtb');
    }

    public function edit_berkas($sspdbphtbid)
    {
        $user = Auth::User();
        $bphtb = BPHTB::where('sspdbphtbid', $sspdbphtbid)->where('userid', $user->userid)->where(DB::raw("TRIM(sspd_input)"),'PPAT')->first();
        if (!$bphtb) {
            session()->flash('error', 'Data BPHTB tidak ditemukan.');
            return redirect('ppat/objekpajak/bphtb');
        }
        return view('ppat.bphtb.edit_berkas', compact('bphtb'));
    }

    public function update_berkas(Request $request, $sspdbphtbid)
    {
        $user = Auth::User();
        $bphtb = BPHTB::where('sspdbphtbid', $sspdbphtbid)->where('userid', $user->userid)->where(DB::raw("TRIM(sspd_input)"),'PPAT')->first();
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
                    $folder = $user->nik.'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $destination = $pajakonlinefiles.'/Data-PPAT/'.$folder;
                    $filename = str_replace('/', '_', $dok->dokumen).date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    if ($dokumen->isValid()) {
                        $dokumen->move($destination, $filename);
                        // open file a image resource
                        // $img = Image::make($destination.$filename);
                        // crop image
                        // $img->resize(null, 100, function ($constraint) {
                        //     $constraint->aspectRatio();
                        // })->save($destination.'fit_'.$filename);
                        $dokumendb->dokumen = $filename;
                        $upload = true;
                        $dokumendb->save();
                    }
                }
            }
            session()->flash('success', 'Berkas BPHTB berhasil diperbaharui.');
        } else {
            session()->flash('error', 'Berkas BPHTB gagal diperbaharui.');
        }
        return redirect('ppat/objekpajak/bphtb');
    }

    public function delete($sspdbphtbid)
    {
        $success = false;
        $user = Auth::User();
        $bphtb = BPHTB::where('sspdbphtbid', $sspdbphtbid)->where('userid', $user->userid)->where(DB::raw("TRIM(sspd_input)"),'PPAT')->first();
        if ($bphtb) {
            if(BPHTBHistory::create($bphtb->toArray())) {
                if ($bphtb->delete()) {
                    $success = true;
                }
            }
        }
        if ($success) {
            session()->flash('success', 'Data BPHTB berhasil dihapus.');
            return redirect('ppat/objekpajak/bphtb');
        } else {
            session()->flash('error', 'Data BPHTB gagal dihapus.');
            return redirect('ppat/objekpajak/bphtb');
        }
    }

    // ============ OBJEK PAJAK PELAYANAN BPHTB ========= //

    public function pelayanan_bphtb_index()
    {
        $user = Auth::User();
        $title = 'Pelayanan Perpajakan';

        $jenisPajak = RefJenisPajakCT::with(['jenis_pelayanan'])
        ->where('id_jenis_pajak', 11)
        ->get();

        $jenisPajak = $jenisPajak->filter(function ($value, $key) {
            return $value->jenis_pelayanan->count() > 0;
        });

        $allOption = new \stdClass;
        $allOption->jns_pajak = 'ALL';
        $allOption->nama_pajak = 'Permohonan';
        $jenisPajak->prepend($allOption);

        return view('ppat.bphtb.pelayanan_index', compact('user', 'title', 'jenisPajak'));
    }

    public function get_dtpelayanan(Request $request)
    {
        $columns = array(
            0 => 'no',
            1 => 'no_pelayanan',
            2 => 'tgl_rekam',
            3 => 'tgl_kirim',
            4 => 'tgl_approve',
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


        if ($order == 'no') {
            $order = 'tgl_rekam';
            $dir = 'desc';
        }

        if (empty($request->input('search.value'))) {
            $permohonan = MpermohonanPelayanan::with([
                    "status_pelayanan" => function($q) use($order, $dir) {
                        if($order == 'status_pelayanan')  $q->orderBy('keterangan_id', $dir);
                    },
                    "unit_kewenangan" => function($q) use($order, $dir) {
                        if($order == 'unit_kewenangan')  $q->orderBy('unitkerja', $dir);
                    }
                ])
                ->when($jenis_pajak_id != 'ALL', function($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id == 'ALL'), function($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', 'like', '%' .$pelayanan_id .'%');
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function($q) use ($pelayanan_id, $pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_id)->where('urut_sub_detail', intval(substr($pelayanan_detail_id, -2)));
                })
                ->where('ID_JENIS_PAJAK', 11)
                ->where('m_user_id', 77466)//$user->userid
                ->offset($start)
                ->limit($limit);

            if($order != 'status_pelayanan' && $order != 'unit_kewenangan') $permohonan = $permohonan->orderBy($order, $dir)->get();
            else $permohonan = $permohonan->get();

            $totalPermohonan = MpermohonanPelayanan::where('m_user_id', $user->userid)
                ->when($jenis_pajak_id != 'ALL', function($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id == 'ALL'), function($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', 'like', '%' .$pelayanan_id .'%');
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function($q) use ($pelayanan_id, $pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_id)->where('urut_sub_detail', intval(substr($pelayanan_detail_id, -2)));
                })
                ->count();

            $totalFiltered = $totalPermohonan;
        } else {
            $search = strtolower($request->input('search.value'));
            $permohonan = MpermohonanPelayanan::with([
                    "status_pelayanan" => function($q) use($order, $dir) {
                        if($order == 'status_pelayanan')  $q->orderBy('keterangan_id', $dir);
                    },
                    "unit_kewenangan" => function($q) use($order, $dir) {
                        if($order == 'unit_kewenangan')  $q->orderBy('unitkerja', $dir);
                    }
                 ])
                ->where(function($query) use ($search, $jenis_pajak_id, $pelayanan_id, $user) {
                    $query->whereRaw('lower(no_pelayanan) LIKE (?)', "%{$search}%");
                    $query->where('m_user_id', $user->userid);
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
                    $q->whereRaw('lower(keterangan_id) LIKE (?)', "%{$search}%");
                })
                ->offset($start)
                ->limit($limit);

            if($order != 'status_pelayanan' && $order != 'unit_kewenangan') $permohonan = $permohonan->orderBy($order, $dir)->get();

            else $permohonan = $permohonan->get();

            $totalPermohonan = MpermohonanPelayanan::with([
                    "status_pelayanan" => function($q) use($order, $dir) {
                        if($order == 'status_pelayanan')  $q->orderBy('keterangan_id', $dir);
                    },
                    "unit_kewenangan" => function($q) use($order, $dir) {
                        if($order == 'unit_kewenangan')  $q->orderBy('unitkerja', $dir);
                    }
                ])
                ->where(function($query) use ($search, $jenis_pajak_id, $pelayanan_id, $user) {
                    $query->whereRaw('lower(no_pelayanan) LIKE (?)', "%{$search}%");
                    $query->where('m_user_id', $user->userid);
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
                    $q->whereRaw('lower(keterangan_id) LIKE (?)', "%{$search}%");
                })
                ->count();

            $totalFiltered = $totalPermohonan;

        }

        // Setup keterangan field
        foreach($permohonan as $object) {
            $object->keterangan .= '<div id="loader'.$object->m_permohonan_id.'" style="display: none;">
                <img src="'.asset('images/loads.gif').'">
                </div>
                <div id="action'.$object->m_permohonan_id.'">';

            if($object->status_permohonan == 1) {
                // Detail
                //  $object->keterangan .= '<a href="javascript:void(0);" title="Info Detil" onclick="detail_pelaporan(\''.$object->m_permohonan_id.'\');"><i class="glyphicon glyphicon-th-list"></i></a>';
                 $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('ppat/pelayanan/details_pelayanan/'.$object->m_permohonan_id).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';

                // Edit
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('ppat/pelayanan/edit_pelayanan/'.$object->m_permohonan_id).'"  title="Edit Pelayanan"><i class="glyphicon glyphicon-edit"></i></a>';

                // Kirim
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="request_otp('.$object->m_permohonan_id.')" title="Kirim Permohonan"><i class="glyphicon glyphicon-send"></i></a>';

                // Hapus
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return delete_pelayanan('.$object->m_permohonan_id.');" title="Hapus Permohonan"><i class="glyphicon glyphicon-trash"></i></a>';
            } else if($object->status_permohonan == 2 || $object->status_permohonan == 3) {
                // Detail
                //  $object->keterangan .= '<a href="javascript:void(0);" title="Info Detil" onclick="detail_pelaporan(\''.$object->m_permohonan_id.'\');"><i class="glyphicon glyphicon-th-list"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('ppat/pelayanan/details_pelayanan/'.$object->m_permohonan_id).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';


                if($object->status_permohonan == 2) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="resend_otp('.$object->m_permohonan_id.')" title="Kirim Ulang Kode Verifikasi"><i class="glyphicon glyphicon-repeat"></i></a>';
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="input_kode_otp('.$object->m_permohonan_id.')" title="Input Kode Verifikasi"><i class="glyphicon glyphicon-open"></i></a>';
                }



            } else if($object->status_permohonan == 4) {
               // Detail
               $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('ppat/pelayanan/details_pelayanan/'.$object->m_permohonan_id).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';


               $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('ppat/pelayanan/edit_pelayanan/'.$object->m_permohonan_id).'"  title="Edit Pelayanan"><i class="glyphicon glyphicon-edit"></i></a>';

            //    // Kirim
            //    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="request_otp('.$object->m_permohonan_id.')" title="Kirim Permohonan"><i class="glyphicon glyphicon-send"></i></a>';

               // Hapus
               $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return delete_pelayanan('.$object->m_permohonan_id.');" title="Hapus Permohonan"><i class="glyphicon glyphicon-trash"></i></a>';

               // Keterangan Petugas
               $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope" onclick="get_pesan_petugas('.$object->m_permohonan_id.')"></i></a>';
            } else if($object->status_permohonan == 5) {
                // Detail
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('ppat/pelayanan/details_pelayanan/'.$object->m_permohonan_id).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';

                // Keterangan Petugas
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope" onclick="get_pesan_petugas('.$object->m_permohonan_id.')"></i></a>';

                // Cetak Tanda Permohonan
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url("/ppat/pelayanan/cetak_permohonan_pelayanan/$object->m_permohonan_id").'" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';

            } else if($object->status_permohonan == 6) {
                // Detail
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('ppat/pelayanan/details_pelayanan/'.$object->m_permohonan_id).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';

                // Keterangan Petugas
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope" onclick="get_pesan_petugas('.$object->m_permohonan_id.')"></i></a>';

                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url("/ppat/pelayanan/cetak_permohonan_pelayanan/$object->m_permohonan_id").'" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';

                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Cetak SK" onclick="detail_foto(\''.$object->m_permohonan_id.'\');"><i class="glyphicon glyphicon-file"></i></a>';
            }

            $object->keterangan .= '</div>';
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPermohonan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $permohonan,
        );

        echo json_encode($json_data);
        // echo 'lala' .($pelayanan_id != null) .'lala';
    }

    public function get_jenis_pelayanan_detail($jenis_pelayanan_id) {
        try {
            $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $jenis_pelayanan_id)->orderBy('urut', 'asc')->orderBy('urut_detail_pelayanan', 'asc')->get();

            // $allOption = new \stdClass;
            // $allOption->id_jns_pelayanan_det = 'ALL';
            // $allOption->nama = 'Semua Jenis Sub Pelayanan';
            // $jenis_pelayanan_detail->prepend($allOption);

            return response()->json($jenis_pelayanan_detail);
        } catch(Exception $e) {
            echo json_encode($e);
        }
    }

    public function get_jenis_pelayanan($jenis_pajak_id) {

        try {
            $jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $jenis_pajak_id)
                ->where('status_aktif', 'Y')
                ->orderBy('urut', 'asc')->get();


            $allOption = new \stdClass;
            $allOption->id_jns_pelayanan = 'ALL';
            $allOption->nama = 'Semua Jenis Pelayanan';
            $jenis_pelayanan->prepend($allOption);

            echo json_encode($jenis_pelayanan);
        } catch(Execption $e) {
            echo json_encode($e);
        }
    }

    public function tambah_pelayanan()
    {
        $user = Auth::User();

        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->whereIn('id_jenis_pajak', array('11'))->get();
        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();


        $selectedID = 71;
        $kd_kec = '031';
        $kd_kel = '001';


        return view('ppat.bphtb.add_pelayanan', compact('kd_kec','kd_kel','selectedID','user','jenisPajak','jeniskantor'));

    }

    public function get_jenis_sub_pelayanan($jenis_pelayanan_id) {

        try {

        	$data = explode('|',$jenis_pelayanan_id);
        	//print_r($data);die();

            $id_jns_pajak = intval($data[0]);
            $urut = intval($data[1]);
            $id_jns_pelayanan = intval($data[2]);
            $jenis_sub_pelayanan = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $id_jns_pelayanan)->orderBy('urut', 'asc')->get();



            echo json_encode($jenis_sub_pelayanan);
        } catch(Execption $e) {
            echo json_encode($e);
        }
    }

    public function get_jenis_dokumen($pelayanan_id) {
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
            ORDER BY  A.URUT_DOKUMEN ");

            // get last submitted Pelayanan
            $user = Auth::User();
            $dataMPelayanan  = MPermohonanPelayanan::where('m_user_id', 77466) //$user->userid
            ->where('id_jenis_pajak', $id_jns_pajak)
            ->where('id_jenis_pelayanan', $id_jns_pelayanan)
            ->orderBy('tgl_permohonan', 'desc')
            ->first();

            // get last data pendukung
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
                ORDER BY A.URUT_DOKUMEN"
                );
            }

            $data = [
                'pendukung' => $pendukungs,
                'prevDataPendukung' => $prevDataPendukung,
                'prevNoPermohonan' => $dataMPelayanan->no_pelayanan,
                'noUser' => $user->nik_npwp_nokehakiman
            ];

            echo json_encode($data);
        } catch(Execption $e) {
            echo json_encode($e);
        }
    }

    public function get_kantor_pelayanan(Request $request) {
        $kantor = DB::select("SELECT * from TBL_REF_KANTOR trk JOIN VW_REF_KELURAHAN k ON k.KD_DATI2 = trk.KD_DATI2 AND k.KD_KECAMATAN = trk.KD_KECAMATAN
        WHERE trk.KD_DATI2 ='$request->kabkota' AND trk.KD_KECAMATAN = '$request->kecamatan' AND k.KD_KELURAHAN = '$request->kelurahan'")[0];
        echo json_encode($kantor);
    }

    public function create_pelayanan_old(Request $request)
    {

        $user = auth()->user();
        $datapajak = explode('|',$request->pelayanansubid);
        $jenisDokumen = intval($request->jenis_dokumen);

        $id_jenis_pelayanan = intval($datapajak[0]);
        $urut_detail_pelayanan = intval($datapajak[1]);
        $jenis_pajak_id = intval($datapajak[2]);
        $urut_jns_pelayanan = intval($datapajak[3]);
        $id_jns_pelayanan_det = intval($datapajak[4]);

        $MPermohonanPelayanan = new MPermohonanPelayanan;
        $MPermohonanPelayanan->id_jenis_pajak = $jenis_pajak_id;
        $MPermohonanPelayanan->id_jenis_pelayanan = $id_jenis_pelayanan;
        $searchVal = array(".", "-");
        if ($request->kriteria_wp==0){
            $nik =str_replace($searchVal, '', $request->nikpemohon);
            $MPermohonanPelayanan->nik_npwp_pemohon = $nik;
        }else{
            $npwp = str_replace($searchVal, '', $request->npwppemohon);
            $MPermohonanPelayanan->nik_npwp_pemohon = $npwp;
        }

        $MPermohonanPelayanan->status_permohonan = 1;
        $MPermohonanPelayanan->jenis_dokumen = $jenisDokumen;
        $MPermohonanPelayanan->tgl_permohonan = date("Y-m-d H:i:s");
        $MPermohonanPelayanan->nama_pemohon = strtoupper($request->nama);
        $MPermohonanPelayanan->alamat_pemohon = strtoupper($request->alamat);
        $MPermohonanPelayanan->rt_pemohon = strtoupper($request->rt);
        $MPermohonanPelayanan->rw_pemohon = strtoupper($request->rw);
        $MPermohonanPelayanan->kel_pemohon = strtoupper($request->kelurahan_wp);
        $MPermohonanPelayanan->kec_pemohon = strtoupper($request->kecamatan_wp);
        $MPermohonanPelayanan->dati2_pemohon = strtoupper($request->kabkot_wp);
        $MPermohonanPelayanan->prop_pemohon = strtoupper($request->propinsi_wp);
        $MPermohonanPelayanan->npwpd_pemohon = strtoupper($request->npwpd);
        $MPermohonanPelayanan->nopd_pemohon = strtoupper($request->nopd);
        $MPermohonanPelayanan->no_ketetapan_pemohon = strtoupper($request->no_ketetapan);


        $MPermohonanPelayanan->kd_prop_op = $request->provinsi;
        $MPermohonanPelayanan->kd_dati2_op = $request->kabkot;
        $MPermohonanPelayanan->kd_kec_op = $request->kecamatan;
        $MPermohonanPelayanan->kd_kel_op = $request->kelurahan;

        $MPermohonanPelayanan->kode_wilayah = $request->provinsi.''.$request->kabkot.''.$request->kecamatan.''.$request->kelurahan;
        //$MPermohonanPelayanan->alamat_objek = strtoupper($request->alamat_objek).' RT '.strtoupper($request->rt_objek).' RW '.strtoupper($request->rw_objek);
        $MPermohonanPelayanan->alamat_objek = strtoupper($request->alamat_objek);
        $MPermohonanPelayanan->rt_op = strtoupper($request->rt_objek);
        $MPermohonanPelayanan->rw_op = strtoupper($request->rw_objek);


        $MPermohonanPelayanan->dati2_objek = kota($request->kabkot);
        $MPermohonanPelayanan->kec_objek = kecamatan($request->kabkot, $request->kecamatan);
        $MPermohonanPelayanan->kel_objek = kelurahan($request->kabkot, $request->kecamatan, $request->kelurahan);

        $MPermohonanPelayanan->nama_op = strtoupper($request->nama_objek);
        $MPermohonanPelayanan->jenis_pemohon = $request->kriteria_wp;
        $MPermohonanPelayanan->nik_npwp_m_user = $user->nik_npwp_nokehakiman;
        $MPermohonanPelayanan->m_user_id = $user->userid;
        $kabkota = $request->kabkot;
        $kecamatan = $request->kecamatan;
        $namakantor=DB::select("SELECT ID from TBL_REF_KANTOR
        WHERE KD_DATI2 ='$kabkota' AND  KD_KECAMATAN = '$kecamatan'")[0];
        $idkantor = $namakantor->id;

        $MPermohonanPelayanan->unit_kewenangan =$idkantor;

        $nopel = $this->get_nopel($idkantor,$jenis_pajak_id,$urut_jns_pelayanan);
        $MPermohonanPelayanan->no_pelayanan = $nopel;
        $MPermohonanPelayanan->urut_sub_detail = $urut_detail_pelayanan;

        //prev layanan, need execute before $MPermohonanPelayanan->save() below
        $dataMPelayanan  = MPermohonanPelayanan::where('m_user_id', $user->userid)
        ->where('id_jenis_pajak', $jenis_pajak_id)
        ->where('id_jenis_pelayanan', $id_jenis_pelayanan)
        ->orderBy('tgl_permohonan', 'desc')
        ->first();

        // get last data pendukung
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
            $jenis_pajak_id  ID_JENIS_PELAYANAN,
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
            AND C.ID_JNS_PAJAK = $jenis_pajak_id
            AND C.URUT = $urut_jns_pelayanan
            AND E.URUT_DETAIL_PELAYANAN = $urut_detail_pelayanan
            ORDER BY A.URUT_DOKUMEN"
            );
        }

        // dd($user);
        if($MPermohonanPelayanan->save()) {

            $dataPendukung = DB::select("SELECT
            A.ID_TEMPLATE_DOK_PEL DOKUMENID,
            A.LAMPIRAN_DOKUMEN|| ' ' || nm_sub_detail DOKUMEN,
            A.URUT_PELAYANAN PERSYARATANID,
            A.URUT_DOKUMEN,
            A.KET_OPTIONAL MANDATORY,
            '' LINK_DOKUMEN,
            '' KETERANGAN_DOKUMEN,
             D.ID_JNS_PELAYANAN, D.NM_PELAYANAN_DETAIL,D.URUT_DETAIL_PELAYANAN
            FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A,
            REF_JENIS_PELAYANAN_NEW C,
            REF_JENIS_PELAYANAN_DETAIL_NEW D
            WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
            AND C.URUT = A.URUT_PELAYANAN
            AND D.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
            AND A.URUT_DETAIL_PELAYANAN = D.URUT_DETAIL_PELAYANAN
            AND C.ID_JNS_PAJAK = $jenis_pajak_id
            AND C.URUT = $urut_jns_pelayanan
            AND D.URUT_DETAIL_PELAYANAN = $urut_detail_pelayanan
            ORDER BY  A.URUT_DOKUMEN");

            // should inside if condition?
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);

            foreach($dataPendukung as $pendukung){
                if($request->hasFile('imagedokumenpendukung'.$pendukung->dokumenid)) {
                    $dokumen = $request->file('imagedokumenpendukung'.$pendukung->dokumenid);
                    $folder = $user->nik_npwp_nokehakiman.'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $destination = $pajakonlinefiles.'/pelayanan_general/'.$folder.'/'.$nopel;
                    //$filename = str_replace('/', '_', $pendukung->dokumen).date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    $filename = 'add'.$pendukung->dokumenid.$pendukung->urut_detail_pelayanan.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    if (!config('bprd.hcp_upload')) {
                        $dokumen->move($destination, $filename);
                    } else {
                        // HCP upload
                        $hcp->uploadHCPFile($dokumen, $filename);
                        $filename = 'HCP://' . $filename;
                    }

                    $dPendukung = new DPermohonanPelayanan;
                    $dPendukung->m_permohonan_id = $MPermohonanPelayanan->m_permohonan_id;
                    $dPendukung->id_template_dok_pel = $pendukung->dokumenid;
                    $dPendukung->id_jenis_pajak = $jenis_pajak_id;
                    $dPendukung->urut_pelayanan = $urut_jns_pelayanan;
                    $dPendukung->urut_dokumen = $pendukung->urut_dokumen;
                    $dPendukung->lampiran_dokumen = $pendukung->dokumen;
                    // Urut Detail Pelayanan
                    $dPendukung->urut_sub_detail  = $pendukung->urut_detail_pelayanan;
                    //$dPendukung->

                    $dPendukung->ket_optional = $pendukung->mandatory;
                    $dPendukung->nama_file = $filename;
                    $dPendukung->path_file = $destination;
                    $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                    $dPendukung->save();
                } else {
                    $nama_file = 'NULL';
                    $path_file = NULL;
                    $filetype = NULL;

                    foreach($prevDataPendukung as $prevDocs) {
                        if ($prevDocs->dokumenid == $pendukung->dokumenid) {
                            $nama_file = $prevDocs->lampiran_dokumen;
                            $path_file = $prevDocs->path_file;
                            $filetype = $prevDocs->filetype;
                            break;
                        }
                    }

                    $dPendukung = new DPermohonanPelayanan;
                    $dPendukung->m_permohonan_id = $MPermohonanPelayanan->m_permohonan_id;
                    $dPendukung->id_template_dok_pel = $pendukung->dokumenid;
                    $dPendukung->id_jenis_pajak = $jenis_pajak_id;
                    $dPendukung->urut_pelayanan = $urut_jns_pelayanan;
                    $dPendukung->urut_dokumen = $pendukung->urut_dokumen;
                    $dPendukung->lampiran_dokumen = $pendukung->dokumen;
                    $dPendukung->ket_optional = $pendukung->mandatory;
                    $dPendukung->nama_file = $nama_file;
                    $dPendukung->path_file = $path_file;
                    $dPendukung->filetype = $filetype;
                    $dPendukung->save();
                }
            }
        }else{
            session()->flash('error', "Permohonan gagal ditambahkan.");
            return redirect('wp/pelayanan');
        }

        session()->flash('success', "Permohonan telah berhasil ditambahkan. Jangan lupa tekan tombol kirim ya!");
        return redirect('wp/pelayanan');
    }

    public function create_pelayanan(Request $request)
    {
        $bphtb = BPHTBNEW::where("id_nopd", $request->id_nopd)->first();
        $cek_tmp_reg_detail = TmpRegDetail::where("id_nopd", $request->id_nopd)->first();

        if (!empty($cek_tmp_reg_detail) && !$bphtb->is_pengurangan == 1 && !$bphtb->is_pembebasan == 2) {
            return redirect('ppat/objekpajak/bphtb');
        }
        if($bphtb->is_pengurangan == 1){
            $cek_tmp_reg_detail_pengurangan = TmpRegDetail::where("id_nopd", $request->id_nopd)->get();
            if(sizeof($cek_tmp_reg_detail_pengurangan) == 2){
                return redirect('ppat/objekpajak/bphtb');
            }
        } elseif($bphtb->is_pembebasan == 2){
            $cek_tmp_reg_detail_pembebasan = TmpRegDetail::where("id_nopd", $request->id_nopd)->get();
            if(sizeof($cek_tmp_reg_detail_pembebasan) == 2){
                return redirect('ppat/objekpajak/bphtb');
            }
        }

        $user = Auth::User();
        // dd($request);die;
        $id_jenis_pelayanan = $request->pelayananid;
        if($request->pelayanansubid == 1100101){
            $urut_detail_pelayanan = 1;
        } else{
            $urut_detail_pelayanan = 0;
        }

        $jnsplyn = (int)substr($request->pelayananid, strlen($request->pelayananid) - 1, strlen($request->pelayananid));
        $jnsplyndtl = (int)substr($request->pelayanansubid, strlen($request->pelayanansubid) - 1, strlen($request->pelayanansubid));
        $jenis_pajak_id = 11;
        $urut_jns_pelayanan = 1;

        $nopel = $request->nopel;

        $jenis_pelayanan_detail=RefJenisPelayananDetailCT::where('id_jns_pelayanan_det',$request->pelayanansubid)->first();
        $tgl_perkiraan_selesai=DatPelayanan::getDurasi($request->tgl_pelayanan,$jenis_pajak_id,$request->pelayanansubid);

        $alamat_op =$request->kawasan_object?$request->kawasan_object." ":"";
        $alamat_op .=$request->jalan_objek;
        $alamat_op .=$request->blok_objek?" BLOK/NO ".$request->blok_objek:"";
        $alamat_op .=$request->rt_objek?" RT ".$request->rt_objek." ":"";
        $alamat_op .=$request->rw_objek?" RW ".$request->rw_objek:"";

        $nopd=str_replace("-","",$request->nopd_objek);

        // data pelayanan
        $pelayanan = array(
            // 'id_pelayanan' => $dual_s->nextid,
            'tgl_perkiraan_selesai' => $tgl_perkiraan_selesai,
            'id_npwpd' => $request->id_npwpd,
            'id_unit' => 61,
            'id_jenis_pajak' => $jenis_pajak_id,
            'id_jenis_pelayanan' => $id_jenis_pelayanan,
            'id_jenis_pelayanan_det' => $request->pelayanansubid,
            'no_pelayanan' => $nopel,
            'nip_petugas' => $user->nik,
            'tgl_pelayanan' => $request->tgl_pelayanan,
            'tgl_surat_permohonan' => $request->tgl_permohonan,
            'no_srt_permohonan' => "0",
            'keterangan' => "-",
            'catatan_pelayanan' => $request->catatan,
            'nama_pemohon' => $request->nama_subjek,
            'alamat_pemohon' => $request->alamat_subjek,
            'id_kolektif' => $request->jenis_permohonan,
        );

        // data pelayanan detail
        $pelayanan_detail = array(
            'id_npwpd' => $request->id_npwpd,
            'id_unit' => 61,
            // 'id_pelayanan' => $dual_s->nextid,
            'id_jenis_pajak' => $jenis_pajak_id,
            'id_jenis_pelayanan' => $id_jenis_pelayanan,
            'id_jenis_pelayanan_det' => $request->pelayanansubid,
            'no_pelayanan' => $nopel,
            'nip_petugas' => $user->nik,
            'nopd' => $nopd,
            'nopd_new' => $nopd,
            'nop_pbb' => $request->nop_pbb,
        );

        try {

            \DB::beginTransaction();
            \DB::connection('coretax')->beginTransaction();
            $DatPel=DatPelayanan::where('no_pelayanan', $nopel)->first();

            if($DatPel != null || !empty($DatPel)){
                $DatDokSel=DB::connection('coretax')->table('DAT_DOKUMEN')
                    ->join("REF_TEMPLATE_DOKUMEN_PEL", "REF_TEMPLATE_DOKUMEN_PEL.id_jenis_dokumen","=","DAT_DOKUMEN.id_jenis_dokumen")
                    ->where("REF_TEMPLATE_DOKUMEN_PEL.id_jns_pajak","=", 11)
                    ->where("REF_TEMPLATE_DOKUMEN_PEL.urut_pelayanan", "=", 1)
                    ->where('DAT_DOKUMEN.id_nopd', $request->id_nopd)->get()->pluck('id_dokumen');
                $DatDokDel=DB::connection('coretax')->table('DAT_DOKUMEN')->where('id_nopd', $request->id_nopd)->whereIn('id_dokumen', $DatDokSel)->delete();
                $DatPelayananProses=DatPelayananProses::where('id_pelayanan', $DatPel->id_pelayanan)->delete();
                $DatPelayananDetail=DatPelayananDetail::where('no_pelayanan', $nopel)->delete();
                $DatPelayanan=DatPelayanan::where('no_pelayanan', $nopel)->delete();
                $DatObjek=DatObjekBphtb::where('id_nopd', $request->id_nopd)->delete();
                \DB::connection('coretax')->commit();
            }// dikondisikan, sory ndra wahahah

            // $DatPelayananTmpDel=TmpReg::where('no_pelayanan', $nopel)->where('id_jenis_pelayanan', '=', $id_jenis_pelayanan)->delete();
            // $DatPelayananTmpdetDel=TmpRegDetail::where('no_pelayanan', $nopel)->where('id_jenis_pelayanan', '=', $id_jenis_pelayanan)->delete();

            $data_tmp_reg = TmpRegDetail::where('id_nopd', $request->id_nopd)->where('no_pelayanan', $nopel)->first();
            if($data_tmp_reg) {
                $DatPelayananTmpDel=TmpReg::where('no_pelayanan', $nopel)->where('id_pelayanan', $data_tmp_reg->id_pelayanan)->where('id_jenis_pelayanan', '=', $id_jenis_pelayanan)->delete();
                $DatPelayananTmpdetDel=TmpRegDetail::where('no_pelayanan', $nopel)->where('id_pelayanan', $data_tmp_reg->id_pelayanan)->where('id_nopd', $request->id_nopd)->where('id_jenis_pelayanan', '=', $id_jenis_pelayanan)->delete();
                $DatPelayananTmpProsesDel=TmpRegProses::where('id_pelayanan', $data_tmp_reg->id_pelayanan);
            }

            // $DatPelayanan=DatPelayanan::firstOrCreate($pelayanan);
            $DatPelayananTmp=TmpReg::firstOrCreate($pelayanan);
            // Log Insert #01
            //insert ke objek
            // $DatObjek=DatObjek::firstOrCreate($data_objek);
            // if($jenis_pelayanan_detail->urut==1){ //jika urut 1 (BARU)
            //     //subjek BPHTB
            //     if($request->id_jenis_pajak=='11'){
            //         $subjek_bphtb = [
            //             'id_npwpd' => $request->id_npwpd,
            //             'id_nopd' => $request->id_nopd,
            //         ];
            //         DatSubjekBphtb::firstOrCreate($subjek_bphtb);
            //         // Log Update #01
            //     }
            // }

            // pelayanan detail
            $pelayanan_detail=array_merge($pelayanan_detail,array('id_pelayanan'=>$DatPelayananTmp->id_pelayanan,'id_nopd'=>$request->id_nopd));
            $DatPelayananDetail=TmpRegDetail::firstOrCreate($pelayanan_detail);

            // pelayanan proses
            $ID_JENIS_PELAYANAN_DET=$request->pelayanansubid;
            $ID_PEL=$DatPelayananTmp->id_pelayanan;
            $ID_JENIS_PAJAK=$jenis_pajak_id;
            $ID_JENIS_PELAYANAN=$id_jenis_pelayanan;
            $pelayanan_proses = "INSERT INTO TMP_REG_PROSES (ID_JENIS_PELAYANAN_DET,NIP_PETUGAS,ID_PELAYANAN,ID_JENIS_PAJAK,ID_JENIS_PELAYANAN,URUTAN,NAMA_SOP,DESKRIPSI_SOP,ID_STATUS,MULAI,SELESAI,DURASI,STATUS_AKTIF)
            SELECT $ID_JENIS_PELAYANAN_DET,(CASE WHEN URUTAN=1 THEN '$user->nik' ELSE NULL END) NIP,$ID_PEL,$ID_JENIS_PAJAK,$ID_JENIS_PELAYANAN,URUTAN,NAMA,DESKRIPSI,'90025001',(CASE WHEN URUTAN=1 OR URUTAN=2 THEN SYSDATE ELSE NULL END) MULAI,(CASE WHEN URUTAN=1 THEN SYSDATE ELSE NULL END) SELESAI,(CASE WHEN URUTAN=1 THEN 0 ELSE NULL END) DURASI,(CASE WHEN URUTAN=2 THEN 1 ELSE 0 END) AKTIF
            FROM BPHTB_TBL_REF_TEMPLATE_PELAYANAN WHERE ID_JNS_PELAYANAN_DET=$ID_JENIS_PELAYANAN_DET";
            \DB::statement($pelayanan_proses);

            //pelayanan lampiran
            $folder = $user->nik.'depepe';
            $nik_npwp_kehakiman = $user->nik;
            $jenis_pajak_id = '11';
            $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
            $destination = $pajakonlinefiles.'/'.$folder;
            $id_nopd = $request->id_nopd;
            $tgl_rekam = date('Y-m-d H:i:s');

            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);
            // $dokpel =  DB::connection('coretax')->select('SELECT * FROM REF_TEMPLATE_DOKUMEN_PEL WHERE ID_JNS_PAJAK = 11 AND URUT_PELAYANAN = 1 AND URUT_DETAIL_PELAYANAN = 0');

            if($bphtb->id_jenis_objek == 1) {
                $dokpel = DB::connection('coretax')->select('SELECT  A.id_template_dok_pel,A.ket_optional, A.lampiran_dokumen, A.nm_sub_detail, A.id_jenis_dokumen
                                    FROM    REF_TEMPLATE_DOKUMEN_PEL A
                                            INNER JOIN REF_TEMPLATE_DOKUMEN_PEROLEHAN B
                                                    ON B.ID_JNS_PAJAK = A.ID_JNS_PAJAK
                                                    AND B.URUT_PELAYANAN = A.URUT_PELAYANAN
                                                    AND B.URUT_DETAIL_PELAYANAN = A.URUT_DETAIL_PELAYANAN
                                                    AND B.URUT_DOKUMEN = A.URUT_DOKUMEN
                                    WHERE   A.ID_JNS_PAJAK = 11
                                    AND     A.URUT_PELAYANAN = 1
                                    AND     A.URUT_DETAIL_PELAYANAN = 0
                                    AND     B.ID_PEROLEHAN = ' . $bphtb->kd_perolehan . '
                                    ORDER BY A.URUT_DOKUMEN ASC');
            } else {
                $dokpel =  DB::connection('coretax')->select('SELECT * FROM REF_TEMPLATE_DOKUMEN_PEL WHERE ID_JNS_PAJAK = 11 AND URUT_PELAYANAN = 1 AND URUT_DETAIL_PELAYANAN = 1');
            }

            foreach ($dokpel as $dok) {
                // dd($dok);
                if ($request->hasFile('dokumen'.$dok->id_template_dok_pel)) {
                    $dokumen = $request->file('dokumen'.$dok->id_template_dok_pel);
                    $id_jenis_dokumen = $dok->id_jenis_dokumen;
                    $filedok = str_replace(' ', '_', $dok->lampiran_dokumen . $dok->nm_sub_detail);
                    $filedok = substr($filedok, 0, 100);
                    $filedok = str_replace('%', '', $filedok);
                    $file_name = $id_nopd.'_'.str_replace('/', '', $filedok).'_'.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    $path_dokumen = $destination.'/'.$jenis_pajak_id.'/'.$file_name;
                    // $file_name = str_replace(" ", "_", "Unggah " . preg_replace("/[^A-Za-z0-9 -]/", "", $dok->lampiran_dokumen)).'.'.$dokumen->getClientOriginalExtension();
                    // $path_dokumen = "/" . $nopd . "/PELAYANAN/$nopel/$file_name";
                    // Log Update #02
                    if ($dokumen->isValid()) {
                        if (!config('bprd.hcp_upload')) {
                            $dokumen->move($destination, $file_name);
                            $upload = true;
                        } else {
                            // HCP upload
                            $hcp->uploadHCPFileNewPPAT($dokumen, $file_name, $nik_npwp_kehakiman, $jenis_pajak_id);
                            // $file_name = 'HCP://' . $file_name;
                            $upload = true;
                        }
                        DB::connection('coretax')->insert('INSERT INTO DAT_DOKUMEN
                        (id_nopd, id_jenis_dokumen, path_dokumen, tgl_rekam, file_name) VALUES (?, ?, ?, ?, ?)',
                        [$id_nopd, $id_jenis_dokumen, $path_dokumen, $tgl_rekam, $file_name]);
                    }
                }
            }

            if(isset($upload)) {
                BPHTBNEW::where('id_nopd', $id_nopd)
                    ->update([
                        'id_akta' => $request->jenis_akta,
                        'no_akta' => $request->nomor_akta,
                        'tgl_terima_akta' => $request->tanggal_akta,
                        'id_sertipikat' => $request->jenis_hak,
                        'tgl_sertipikat' => $request->tanggal_surat_hak,
                        'no_sertipikat' => $request->nomor_surat_hak,
                        'nik_ppat' => $user->nik,
                        'nama_ppat' => $user->nama,
                        'npwp_ppat' =>  $user->npwp,
                        'nip_petugas' => $user->nik,
                ]);

                // Log Update #03
                if($bphtb->is_pengurangan == 1){
                    $cek_tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd)->get();
                    $ins_to_coretax_pengurangan = $this->ins_to_coretax_pengurangan($cek_tmp_reg_detail);
                    $ins_to_coretax_pembebasan_103 = true;
                } elseif($bphtb->is_pembebasan == 2){
                    $cek_tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd)->get();
                    $ins_to_coretax_pembebasan_103 = $this->ins_to_coretax_pembebasan_103($cek_tmp_reg_detail);
                    $ins_to_coretax_pengurangan = true;
                } else{
                    $ins_to_coretax_pengurangan = true;
                    $ins_to_coretax_pembebasan_103 = true;
                }

                $ins_to_coretax = $this->ins_to_coretax($id_nopd);
                if($ins_to_coretax && $ins_to_coretax_pengurangan && $ins_to_coretax_pembebasan_103){
                    $status_sspd = 99;
                    $msg = 'Permohonan telah berhasil ditambahkan!';
                    $msg_icon = 'success';
                } else{
                    $status_sspd = 3;
                    $msg = 'Upload berkas gagal.';
                    $msg_icon = 'error';
                }

                BPHTBNEW::where('id_nopd', $id_nopd)
                    ->update([
                        'id_status_sspd' => $status_sspd,
                ]);
                \DB::commit();
                \DB::connection('coretax')->commit();
                // Log Delete

                session()->flash($msg_icon, $msg);
                return redirect('ppat/objekpajak/bphtb');

            } else {
                \DB::rollback();
                \DB::connection('coretax')->rollback();

                // Log Update #28
                session()->flash('error', 'Data BPHTB gagal ditambahkan.');
                return redirect('ppat/pelayanan/tambah_bphtb?q='.$id_nopd);
            }

        } catch (Throwable $e) {
            // Log Update #29
            \DB::rollback();
            \DB::connection('coretax')->rollback();
            return redirect('ppat/pelayanan/tambah_bphtb?q='.$id_nopd);
        }

        session()->flash('success', "Permohonan telah berhasil ditambahkan!");
    }

    public function create_pelayanan_pembebasan(Request $request)
    {
        $bphtb = BPHTBNEW::where('id_nopd', $request->id_nopd)->first();

        $cek_tmp_reg_detail = TmpRegDetail::where("id_nopd", $request->id_nopd)->first();

        if (!empty($cek_tmp_reg_detail) && !$bphtb->is_pengurangan) {
            return Redirect::to('ppat/pelayanan/pengenaan?q=' . $request->id_nopd);
        }

        $user = Auth::User();
        // $dual_s = DB::select('SELECT CORETAX_NG.DAT_PELAYANAN_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];

        // GENERATE NO PELAYANAN
        $unit_id = str_pad(\Auth::user()->kantorid, 4, 0, STR_PAD_LEFT); // 4
        $jenispajak = str_pad(11, 2, 0, STR_PAD_LEFT); //2
        $jenispelayanan = str_pad(1, 2, 0, STR_PAD_LEFT); //2
        $tahunbulan = date('ym');
        $format = "$unit_id$jenispajak$jenispelayanan$tahunbulan";
        $nopel = DatPenomoran::generateNomor('NOPEL', $format, 4);

        $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan_det', $request->id_jenis_pelayanan_det)->first();
        $tgl_perkiraan_selesai = DatPelayanan::getDurasi($request->tgl_pelayanan, $request->id_jenis_pajak, $request->id_jenis_pelayanan_det);
        if ($request->jenis_permohonan == "14003001") { // jika individu
            $alamat_op = $request->kawasan_object ? $request->kawasan_object . " " : "";
            $alamat_op .= $request->jalan_objek;
            $alamat_op .= $request->blok_objek ? " BLOK/NO " . $request->blok_objek : "";
            $alamat_op .= $request->rt_objek ? " RT " . $request->rt_objek . " " : "";
            $alamat_op .= $request->rw_objek ? " RW " . $request->rw_objek : "";

            $nopd = str_replace("-", "", $request->nopd_objek);

            // data pelayanan
            $pelayanan = array(
                // 'id_pelayanan' => $dual_s->nextid,
                'tgl_perkiraan_selesai' => $tgl_perkiraan_selesai,
                'id_npwpd' => $request->id_npwpd,
                'id_unit' => 61,
                'id_jenis_pajak' => $request->id_jenis_pajak,
                'id_jenis_pelayanan' => $request->id_jenis_pelayanan,
                'id_jenis_pelayanan_det' => $request->id_jenis_pelayanan_det,
                'no_pelayanan' => $nopel,
                'nip_petugas' => $user->nik,
                'tgl_pelayanan' => $request->tgl_pelayanan,
                'tgl_surat_permohonan' => $request->tgl_permohonan,
                'no_srt_permohonan' => $request->no_surat,
                'keterangan' => $request->keterangan,
                'catatan_pelayanan' => $request->catatan,
                'nama_pemohon' => $request->nama_subjek,
                'alamat_pemohon' => $request->alamat_subjek,
                'id_kolektif' => $request->jenis_permohonan,
            );

            // data pelayanan detail
            $pelayanan_detail = array(
                'id_npwpd' => $request->id_npwpd,
                'id_unit' => 61,
                // 'id_pelayanan' => $dual_s->nextid,
                'id_jenis_pajak' => $request->id_jenis_pajak,
                'id_jenis_pelayanan' => $request->id_jenis_pelayanan,
                'id_jenis_pelayanan_det' => $request->id_jenis_pelayanan_det,
                'no_pelayanan' => $nopel,
                'nip_petugas' => $user->nik,
                'nopd' => $nopd,
                'nopd_new' => $nopd,
                'nop_pbb' => $request->nop_pbb,
            );

        } elseif ($request->jenis_permohonan == "14003002") { // jika kolektif
            // data pelayanan
            $pelayanan = array(
                // 'id_pelayanan' => $dual_s->nextid,
                'tgl_perkiraan_selesai' => $tgl_perkiraan_selesai,
                'id_npwpd' => $request->id_npwpd,
                'id_unit' => 61,
                'id_jenis_pajak' => $request->id_jenis_pajak,
                'id_jenis_pelayanan' => $request->id_jenis_pelayanan,
                'id_jenis_pelayanan_det' => $request->id_jenis_pelayanan_det,
                'no_pelayanan' => $nopel,
                'nip_petugas' => $nip_petugas,
                'tgl_pelayanan' => $request->tgl_pelayanan,
                'tgl_surat_permohonan' => $request->tgl_permohonan,
                'no_srt_permohonan' => $request->no_surat,
                'keterangan' => $request->keterangan,
                'catatan_pelayanan' => $request->catatan,
                'nama_pemohon' => $request->nama_kuasa,
                'alamat_pemohon' => $request->alamat_kuasa,
                'id_kolektif' => $request->jenis_permohonan,
            );

            // data pelayanan detail
            $pelayanan_detail = array(
                'id_pelayanan' => $dual_s->nextid,
                'id_npwpd' => $request->id_npwpd,
                'id_unit' => 61,
                'id_jenis_pajak' => $request->id_jenis_pajak,
                'id_jenis_pelayanan' => $request->id_jenis_pelayanan,
                'id_jenis_pelayanan_det' => $request->id_jenis_pelayanan_det,
                'no_pelayanan' => $nopel,
                'nip_petugas' => $user->nik,
                'nopd' => str_replace("-", "", $request->nopd),
                'nopd_new' => str_replace("-", "", $request->nopd),
                'nop_pbb' => $request->nop_pbb,
            );
        } else {
            $pelayanan = array();
            $pelayanan_detail = array();
        }

        try {

            \DB::beginTransaction();

            // $DatPelayanan=DatPelayanan::firstOrCreate($pelayanan);
            $DatPelayananTmp = TmpReg::firstOrCreate($pelayanan);
            // if ($request->jenis_permohonan == "14003001") { //individu
            //     if ($jenis_pelayanan_detail->urut == 1) { //jika urut 1 (BARU)
            //         //subjek BPHTB
            //         if ($request->id_jenis_pajak == '11') {
                        $subjek_bphtb = [
                            'id_npwpd' => $request->id_npwpd,
                            'id_nopd' => $request->id_nopd,
                        ];
                        DatSubjekBphtb::firstOrCreate($subjek_bphtb);
                //     }
                // }

                // pelayanan detail
                $pelayanan_detail = array_merge($pelayanan_detail, array('id_pelayanan' => $DatPelayananTmp->id_pelayanan, 'id_nopd' => $request->id_nopd));
                $DatPelayananDetail = TmpRegDetail::firstOrCreate($pelayanan_detail);

                // pelayanan proses
                $ID_JENIS_PELAYANAN_DET = $request->id_jenis_pelayanan_det;
                $ID_PEL = $DatPelayananTmp->id_pelayanan;
                $ID_JENIS_PAJAK = $request->id_jenis_pajak;
                $ID_JENIS_PELAYANAN = $request->id_jenis_pelayanan;
                $pelayanan_proses = "INSERT INTO TMP_REG_PROSES (ID_JENIS_PELAYANAN_DET,NIP_PETUGAS,ID_PELAYANAN,ID_JENIS_PAJAK,ID_JENIS_PELAYANAN,URUTAN,NAMA_SOP,DESKRIPSI_SOP,ID_STATUS,MULAI,SELESAI,DURASI,STATUS_AKTIF)
                SELECT $ID_JENIS_PELAYANAN_DET,(CASE WHEN URUTAN=1 THEN '$user->nik' ELSE NULL END) NIP,$ID_PEL,$ID_JENIS_PAJAK,$ID_JENIS_PELAYANAN,URUTAN,NAMA,DESKRIPSI,'90025001',(CASE WHEN URUTAN=1 OR URUTAN=2 THEN SYSDATE ELSE NULL END) MULAI,(CASE WHEN URUTAN=1 THEN SYSDATE ELSE NULL END) SELESAI,(CASE WHEN URUTAN=1 THEN 0 ELSE NULL END) DURASI,(CASE WHEN URUTAN=2 THEN 1 ELSE 0 END) AKTIF
                FROM BPHTB_TBL_REF_TEMPLATE_PELAYANAN WHERE ID_JNS_PELAYANAN_DET=$ID_JENIS_PELAYANAN_DET";
                \DB::statement($pelayanan_proses);

            // } else if ($this->jenis_permohonan == "14003002") { //kolektif

            // }

            BPHTBNEW::where('id_nopd', $request->id_nopd)
                ->update([
                    'nik_ppat' => $user->nik,
                    'nama_ppat' => $user->nama,
                    'npwp_ppat' =>  $user->npwp,
                    'nip_petugas' => $user->nik,
            ]);

            \DB::commit();
        } catch (Throwable $e) {
            \DB::rollback();
            return Redirect::to('ppat/pelayanan/tambah_bphtb_pembebasan?q=' . $request->id_nopd);
        }

        return Redirect::to('ppat/pelayanan/pengenaan?q=' . $request->id_nopd);
    }

    public function create_pelayanan_pengurangan(Request $request)
    {
        $cek_tmp_reg_detail = TmpRegDetail::where("id_nopd", $request->id_nopd)->first();

        if (!empty($cek_tmp_reg_detail)) {
            return redirect('ppat/pelayanan/tambah_bphtb?q='.$request->id_nopd);
        }
        $user = Auth::User();
        // dd($request);die;
        $id_jenis_pelayanan = $request->pelayananid;
        if($request->pelayanansubid == 1100101){
            $urut_detail_pelayanan = 1;
        } else{
            $urut_detail_pelayanan = 0;
        }

        $jnsplyn = (int)substr($request->pelayananid, strlen($request->pelayananid) - 1, strlen($request->pelayananid));
        $jnsplyndtl = (int)substr($request->pelayanansubid, strlen($request->pelayanansubid) - 1, strlen($request->pelayanansubid));
        $jenis_pajak_id = 11;
        $urut_jns_pelayanan = 1;

        $nopel = $request->nopel;

        $jenis_pelayanan_detail=RefJenisPelayananDetailCT::where('id_jns_pelayanan_det',$request->pelayanansubid)->first();
        $tgl_perkiraan_selesai=DatPelayanan::getDurasi($request->tgl_pelayanan,$jenis_pajak_id,$request->pelayanansubid);

        $alamat_op =$request->kawasan_object?$request->kawasan_object." ":"";
        $alamat_op .=$request->jalan_objek;
        $alamat_op .=$request->blok_objek?" BLOK/NO ".$request->blok_objek:"";
        $alamat_op .=$request->rt_objek?" RT ".$request->rt_objek." ":"";
        $alamat_op .=$request->rw_objek?" RW ".$request->rw_objek:"";

        $nopd=str_replace("-","",$request->nopd_objek);

        // data pelayanan
        $pelayanan = array(
            // 'id_pelayanan' => $dual_s->nextid,
            'tgl_perkiraan_selesai' => $tgl_perkiraan_selesai,
            'id_npwpd' => $request->id_npwpd,
            'id_unit' => 61,
            'id_jenis_pajak' => $jenis_pajak_id,
            'id_jenis_pelayanan' => $id_jenis_pelayanan,
            'id_jenis_pelayanan_det' => $request->pelayanansubid,
            'no_pelayanan' => $nopel,
            'nip_petugas' => $user->nik,
            'tgl_pelayanan' => $request->tgl_pelayanan,
            'tgl_surat_permohonan' => $request->tgl_permohonan,
            'no_srt_permohonan' => "0",
            'keterangan' => "-",
            'catatan_pelayanan' => $request->catatan,
            'nama_pemohon' => $request->nama_subjek,
            'alamat_pemohon' => $request->alamat_subjek,
            'id_kolektif' => $request->jenis_permohonan,
        );

        // data pelayanan detail
        $pelayanan_detail = array(
            'id_npwpd' => $request->id_npwpd,
            'id_unit' => 61,
            // 'id_pelayanan' => $dual_s->nextid,
            'id_jenis_pajak' => $jenis_pajak_id,
            'id_jenis_pelayanan' => $id_jenis_pelayanan,
            'id_jenis_pelayanan_det' => $request->pelayanansubid,
            'no_pelayanan' => $nopel,
            'nip_petugas' => $user->nik,
            'nopd' => $nopd,
            'nopd_new' => $nopd,
            'nop_pbb' => $request->nop_pbb,
        );

        try {
            \DB::beginTransaction();
            \DB::connection('coretax')->beginTransaction();
            // $DatPelayanan=DatPelayanan::firstOrCreate($pelayanan);
            $DatPelayananTmp=TmpReg::firstOrCreate($pelayanan);

            //insert ke objek
            // $DatObjek=DatObjek::firstOrCreate($data_objek);
            // if($jenis_pelayanan_detail->urut==1){ //jika urut 1 (BARU)
            //     //subjek BPHTB
            //     if($request->id_jenis_pajak=='11'){
                    // $subjek_bphtb = [
                    //     'id_npwpd' => $request->id_npwpd,
                    //     'id_nopd' => $request->id_nopd,
                    // ];
                    // DatSubjekBphtb::firstOrCreate($subjek_bphtb);
                // }
            // }

            // pelayanan detail
            $pelayanan_detail=array_merge($pelayanan_detail,array('id_pelayanan'=>$DatPelayananTmp->id_pelayanan,'id_nopd'=>$request->id_nopd));
            $DatPelayananDetail=TmpRegDetail::firstOrCreate($pelayanan_detail);

            // pelayanan proses
            $ID_JENIS_PELAYANAN_DET=$request->pelayanansubid;
            $ID_PEL=$DatPelayananTmp->id_pelayanan;
            $ID_JENIS_PAJAK=$jenis_pajak_id;
            $ID_JENIS_PELAYANAN=$id_jenis_pelayanan;
            $pelayanan_proses = "INSERT INTO TMP_REG_PROSES (ID_JENIS_PELAYANAN_DET,NIP_PETUGAS,ID_PELAYANAN,ID_JENIS_PAJAK,ID_JENIS_PELAYANAN,URUTAN,NAMA_SOP,DESKRIPSI_SOP,ID_STATUS,MULAI,SELESAI,DURASI,STATUS_AKTIF)
            SELECT $ID_JENIS_PELAYANAN_DET,(CASE WHEN URUTAN=1 THEN '$user->nik' ELSE NULL END) NIP,$ID_PEL,$ID_JENIS_PAJAK,$ID_JENIS_PELAYANAN,URUTAN,NAMA,DESKRIPSI,'90025001',(CASE WHEN URUTAN=1 OR URUTAN=2 THEN SYSDATE ELSE NULL END) MULAI,(CASE WHEN URUTAN=1 THEN SYSDATE ELSE NULL END) SELESAI,(CASE WHEN URUTAN=1 THEN 0 ELSE NULL END) DURASI,(CASE WHEN URUTAN=2 THEN 1 ELSE 0 END) AKTIF
            FROM BPHTB_TBL_REF_TEMPLATE_PELAYANAN WHERE ID_JNS_PELAYANAN_DET=$ID_JENIS_PELAYANAN_DET";
            \DB::statement($pelayanan_proses);

            //pelayanan lampiran
            $folder = $user->nik.'depepe';
            $nik_npwp_kehakiman = $user->nik;
            $jenis_pajak_id = '11';
            $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
            $destination = $pajakonlinefiles.'/'.$folder;
            $id_nopd = $request->id_nopd;
            $tgl_rekam = date('Y-m-d H:i:s');

            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);

            $dokpel =  DB::connection('coretax')->select('SELECT * FROM REF_TEMPLATE_DOKUMEN_PEL WHERE ID_JNS_PAJAK = 11 AND URUT_PELAYANAN = 7');
            // foreach (dokumen_uploads_coretax($jnsplyn, $jnsplyndtl) as $dok) {
                foreach ($dokpel as $dok) {
                // dd($dok);
                if ($request->hasFile('dokumen'.$dok->id_template_dok_pel)) {
                    $dokumen = $request->file('dokumen'.$dok->id_template_dok_pel);
                    $id_jenis_dokumen = $dok->id_jenis_dokumen;
                    $filedok = str_replace(' ', '_', $dok->lampiran_dokumen);
                    $filedok = substr($filedok, 0, 100);
                    $filedok = str_replace('%', '', $filedok);
                    $file_name = $id_nopd.'_'.str_replace('/', '', $filedok).'_'.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    $path_dokumen = $destination.'/'.$jenis_pajak_id.'/'.$file_name;
                    // $file_name = str_replace(" ", "_", "Unggah " . preg_replace("/[^A-Za-z0-9 -]/", "", $dok->lampiran_dokumen)).'.'.$dokumen->getClientOriginalExtension();
                    // $path_dokumen = "/" . $nopd . "/PELAYANAN/$nopel/$file_name";

                    if ($dokumen->isValid()) {
                        if (!config('bprd.hcp_upload')) {
                            $dokumen->move($destination, $file_name);
                            $upload = true;
                        } else {
                            // HCP upload
                            $hcp->uploadHCPFileNewPPAT($dokumen, $file_name, $nik_npwp_kehakiman, $jenis_pajak_id);
                            // $file_name = 'HCP://' . $file_name;
                            $upload = true;
                        }
                        DB::connection('coretax')->insert('INSERT INTO DAT_DOKUMEN
                        (id_nopd, id_jenis_dokumen, path_dokumen, tgl_rekam, file_name) VALUES (?, ?, ?, ?, ?)',
                        [$id_nopd, $id_jenis_dokumen, $path_dokumen, $tgl_rekam, $file_name]);
                    }
                }
            }

            if(isset($upload)) {
                BPHTBNEW::where('id_nopd', $id_nopd)
                    ->update([
                        'id_status_sspd' => 90,
                        'id_akta' => $request->jenis_akta,
                        'no_akta' => $request->nomor_akta,
                        'tgl_terima_akta' => $request->tanggal_akta,
                        'id_sertipikat' => $request->jenis_hak,
                        'tgl_sertipikat' => $request->tanggal_surat_hak,
                        'no_sertipikat' => $request->nomor_surat_hak,
                        'nik_ppat' => $user->nik,
                        'nama_ppat' => $user->nama,
                        'npwp_ppat' =>  $user->npwp,
                        'nip_petugas' => $user->nik,
                ]);
                \DB::connection('coretax')->commit();
                \DB::commit();

                // $cek_tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd)->get();
                // $ins_to_coretax_pengurangan = $this->ins_to_coretax_pengurangan($cek_tmp_reg_detail);
                // if($ins_to_coretax_pengurangan){
                //     $status_sspd = 99;
                //     $msg = 'Permohonan telah berhasil ditambahkan!';
                //     $msg_icon = 'success';
                // } else{
                //     $status_sspd = 3;
                //     $msg = 'Upload berkas gagal.';
                //     $msg_icon = 'error';
                // }

                // BPHTBNEW::where('id_nopd', $id_nopd)
                //     ->update([
                //         'id_status_sspd' => $status_sspd,
                // ]);
                // \DB::commit();

                // session()->flash($msg_icon, $msg);
                session()->flash('success', "Permohonan telah berhasil ditambahkan!");
                return redirect('ppat/pelayanan/tambah_bphtb?q='.$id_nopd);

            } else {
                \DB::connection('coretax')->rollback();
                \DB::rollback();
                session()->flash('error', 'Data BPHTB gagal ditambahkan.');
                return redirect('ppat/pelayanan/tambah_bphtb_pengurangan?q='.$id_nopd);
            }

        } catch (Throwable $e) {
            \DB::connection('coretax')->rollback();
            \DB::rollback();
            return redirect('ppat/pelayanan/tambah_bphtb_pengurangan?q='.$id_nopd);
        }

        session()->flash('success', "Permohonan telah berhasil ditambahkan!");
    }

    public function create_pelayanan_pembebasan_103(Request $request)
    {
        $cek_tmp_reg_detail = TmpRegDetail::where("id_nopd", $request->id_nopd)->first();

        if (!empty($cek_tmp_reg_detail)) {
            return redirect('ppat/pelayanan/tambah_bphtb?q='.$request->id_nopd);
        }
        $user = Auth::User();
        // dd($request);die;
        $id_jenis_pelayanan = $request->pelayananid;
        if($request->pelayanansubid == 1100101){
            $urut_detail_pelayanan = 1;
        } else{
            $urut_detail_pelayanan = 0;
        }

        $jnsplyn = (int)substr($request->pelayananid, strlen($request->pelayananid) - 1, strlen($request->pelayananid));
        $jnsplyndtl = (int)substr($request->pelayanansubid, strlen($request->pelayanansubid) - 1, strlen($request->pelayanansubid));
        $jenis_pajak_id = 11;
        $urut_jns_pelayanan = 1;

        $nopel = $request->nopel;

        $jenis_pelayanan_detail=RefJenisPelayananDetailCT::where('id_jns_pelayanan_det',$request->pelayanansubid)->first();
        $tgl_perkiraan_selesai=DatPelayanan::getDurasi($request->tgl_pelayanan,$jenis_pajak_id,$request->pelayanansubid);

        $alamat_op =$request->kawasan_object?$request->kawasan_object." ":"";
        $alamat_op .=$request->jalan_objek;
        $alamat_op .=$request->blok_objek?" BLOK/NO ".$request->blok_objek:"";
        $alamat_op .=$request->rt_objek?" RT ".$request->rt_objek." ":"";
        $alamat_op .=$request->rw_objek?" RW ".$request->rw_objek:"";

        $nopd=str_replace("-","",$request->nopd_objek);

        // data pelayanan
        $pelayanan = array(
            // 'id_pelayanan' => $dual_s->nextid,
            'tgl_perkiraan_selesai' => $tgl_perkiraan_selesai,
            'id_npwpd' => $request->id_npwpd,
            'id_unit' => 61,
            'id_jenis_pajak' => $jenis_pajak_id,
            'id_jenis_pelayanan' => $id_jenis_pelayanan,
            'id_jenis_pelayanan_det' => $request->pelayanansubid,
            'no_pelayanan' => $nopel,
            'nip_petugas' => $user->nik,
            'tgl_pelayanan' => $request->tgl_pelayanan,
            'tgl_surat_permohonan' => $request->tgl_permohonan,
            'no_srt_permohonan' => "0",
            'keterangan' => "-",
            'catatan_pelayanan' => $request->catatan,
            'nama_pemohon' => $request->nama_subjek,
            'alamat_pemohon' => $request->alamat_subjek,
            'id_kolektif' => $request->jenis_permohonan,
        );

        // data pelayanan detail
        $pelayanan_detail = array(
            'id_npwpd' => $request->id_npwpd,
            'id_unit' => 61,
            // 'id_pelayanan' => $dual_s->nextid,
            'id_jenis_pajak' => $jenis_pajak_id,
            'id_jenis_pelayanan' => $id_jenis_pelayanan,
            'id_jenis_pelayanan_det' => $request->pelayanansubid,
            'no_pelayanan' => $nopel,
            'nip_petugas' => $user->nik,
            'nopd' => $nopd,
            'nopd_new' => $nopd,
            'nop_pbb' => $request->nop_pbb,
        );

        try {
            \DB::beginTransaction();
            // \DB::connection('coretax')->beginTransaction();
            // $DatPelayanan=DatPelayanan::firstOrCreate($pelayanan);
            $DatPelayananTmp=TmpReg::firstOrCreate($pelayanan);

            //insert ke objek
            // $DatObjek=DatObjek::firstOrCreate($data_objek);
            // if($jenis_pelayanan_detail->urut==1){ //jika urut 1 (BARU)
            //     //subjek BPHTB
            //     if($request->id_jenis_pajak=='11'){
                    $subjek_bphtb = [
                        'id_npwpd' => $request->id_npwpd,
                        'id_nopd' => $request->id_nopd,
                    ];
                    // DatSubjekBphtb::firstOrCreate($subjek_bphtb);
                // }
            // }

            // pelayanan detail
            $pelayanan_detail=array_merge($pelayanan_detail,array('id_pelayanan'=>$DatPelayananTmp->id_pelayanan,'id_nopd'=>$request->id_nopd));
            $DatPelayananDetail=TmpRegDetail::firstOrCreate($pelayanan_detail);

            // pelayanan proses
            $ID_JENIS_PELAYANAN_DET=$request->pelayanansubid;
            $ID_PEL=$DatPelayananTmp->id_pelayanan;
            $ID_JENIS_PAJAK=$jenis_pajak_id;
            $ID_JENIS_PELAYANAN=$id_jenis_pelayanan;
            $pelayanan_proses = "INSERT INTO TMP_REG_PROSES (ID_JENIS_PELAYANAN_DET,NIP_PETUGAS,ID_PELAYANAN,ID_JENIS_PAJAK,ID_JENIS_PELAYANAN,URUTAN,NAMA_SOP,DESKRIPSI_SOP,ID_STATUS,MULAI,SELESAI,DURASI,STATUS_AKTIF)
            SELECT $ID_JENIS_PELAYANAN_DET,(CASE WHEN URUTAN=1 THEN '$user->nik' ELSE NULL END) NIP,$ID_PEL,$ID_JENIS_PAJAK,$ID_JENIS_PELAYANAN,URUTAN,NAMA,DESKRIPSI,'90025001',(CASE WHEN URUTAN=1 OR URUTAN=2 THEN SYSDATE ELSE NULL END) MULAI,(CASE WHEN URUTAN=1 THEN SYSDATE ELSE NULL END) SELESAI,(CASE WHEN URUTAN=1 THEN 0 ELSE NULL END) DURASI,(CASE WHEN URUTAN=2 THEN 1 ELSE 0 END) AKTIF
            FROM BPHTB_TBL_REF_TEMPLATE_PELAYANAN WHERE ID_JNS_PELAYANAN_DET=$ID_JENIS_PELAYANAN_DET";
            \DB::statement($pelayanan_proses);

            //pelayanan lampiran
            $folder = $user->nik.'depepe';
            $nik_npwp_kehakiman = $user->nik;
            $jenis_pajak_id = '11';
            $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
            $destination = $pajakonlinefiles.'/'.$folder;
            $id_nopd = $request->id_nopd;
            $tgl_rekam = date('Y-m-d H:i:s');

            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);

            $dokpel =  DB::connection('coretax')->select('SELECT * FROM REF_TEMPLATE_DOKUMEN_PEL WHERE ID_JNS_PAJAK = 11 AND URUT_PELAYANAN = 15');
            // foreach (dokumen_uploads_coretax($jnsplyn, $jnsplyndtl) as $dok) {
                foreach ($dokpel as $dok) {
                // dd($dok);
                if ($request->hasFile('dokumen'.$dok->id_template_dok_pel)) {
                    $dokumen = $request->file('dokumen'.$dok->id_template_dok_pel);
                    $id_jenis_dokumen = $dok->id_jenis_dokumen;
                    $filedok = str_replace(' ', '_', $dok->lampiran_dokumen);
                    $filedok = substr($filedok, 0, 100);
                    $filedok = str_replace('%', '', $filedok);
                    $file_name = $id_nopd.'_'.str_replace('/', '', $filedok).'_'.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    $path_dokumen = $destination.'/'.$jenis_pajak_id.'/'.$file_name;
                    // $file_name = str_replace(" ", "_", "Unggah " . preg_replace("/[^A-Za-z0-9 -]/", "", $dok->lampiran_dokumen)).'.'.$dokumen->getClientOriginalExtension();
                    // $path_dokumen = "/" . $nopd . "/PELAYANAN/$nopel/$file_name";

                    if ($dokumen->isValid()) {
                        if (!config('bprd.hcp_upload')) {
                            $dokumen->move($destination, $file_name);
                            $upload = true;
                        } else {
                            // HCP upload
                            $hcp->uploadHCPFileNewPPAT($dokumen, $file_name, $nik_npwp_kehakiman, $jenis_pajak_id);
                            // $file_name = 'HCP://' . $file_name;
                            $upload = true;
                        }
                        DB::connection('coretax')->insert('INSERT INTO DAT_DOKUMEN
                        (id_nopd, id_jenis_dokumen, path_dokumen, tgl_rekam, file_name) VALUES (?, ?, ?, ?, ?)',
                        [$id_nopd, $id_jenis_dokumen, $path_dokumen, $tgl_rekam, $file_name]);
                    }
                }
            }

            if(isset($upload)) {
                BPHTBNEW::where('id_nopd', $id_nopd)
                    ->update([
                        'id_status_sspd' => 90,
                        'id_akta' => $request->jenis_akta,
                        'no_akta' => $request->nomor_akta,
                        'tgl_terima_akta' => $request->tanggal_akta,
                        'id_sertipikat' => $request->jenis_hak,
                        'tgl_sertipikat' => $request->tanggal_surat_hak,
                        'no_sertipikat' => $request->nomor_surat_hak,
                        'nik_ppat' => $user->nik,
                        'nama_ppat' => $user->nama,
                        'npwp_ppat' =>  $user->npwp,
                        'nip_petugas' => $user->nik,
                ]);
                // \DB::connection('coretax')->commit();
                \DB::commit();

                // $cek_tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd)->get();
                // $ins_to_coretax_pengurangan = $this->ins_to_coretax_pengurangan($cek_tmp_reg_detail);
                // if($ins_to_coretax_pengurangan){
                //     $status_sspd = 99;
                //     $msg = 'Permohonan telah berhasil ditambahkan!';
                //     $msg_icon = 'success';
                // } else{
                //     $status_sspd = 3;
                //     $msg = 'Upload berkas gagal.';
                //     $msg_icon = 'error';
                // }

                // BPHTBNEW::where('id_nopd', $id_nopd)
                //     ->update([
                //         'id_status_sspd' => $status_sspd,
                // ]);
                // \DB::commit();

                // session()->flash($msg_icon, $msg);
                session()->flash('success', "Permohonan telah berhasil ditambahkan!");
                return redirect('ppat/pelayanan/tambah_bphtb?q='.$id_nopd);

            } else {
                \DB::connection('coretax')->rollback();
                \DB::rollback();
                session()->flash('error', 'Data BPHTB gagal ditambahkan.');
                return redirect('ppat/pelayanan/tambah_bphtb_pembebasan_103?q='.$id_nopd);
            }

        } catch (Throwable $e) {
            \DB::connection('coretax')->rollback();
            \DB::rollback();
            return redirect('ppat/pelayanan/tambah_bphtb_pembebasan_103?q='.$id_nopd);
        }

        session()->flash('success', "Permohonan telah berhasil ditambahkan!");
    }

    // ============ PEMBAYARAN ============= //

    public function pembayaran()
    {
        $user = Auth::User();
        $bphtbs = BPHTB::where(DB::raw("TRIM(sspd_input)"),'PPAT')->where('ppat', $user->userid)->whereIn('status', [2, 4, 5, 6, 7, 8, 9])->get();
        return view('ppat.bphtb.bayar', compact('bphtbs'));
    }

    public function pembayarannew()
    {
        $user = Auth::User();
        $bphtbs = BPHTBNEW::where('nip_petugas', $user->nik)->get();
        return view('ppat.bphtb.bayarnew', compact('bphtbs'));
    }

    public function kodebayar($kodedaftar)
    {
        $user = Auth::User();
        $bphtb = BPHTB::where(DB::raw("TRIM(sspd_input)"),'PPAT')->where('ppat', $user->userid)->where('status', 2)->where('kodedaftar', $kodedaftar)->first();
        if (!$bphtb) {
            return redirect('ppat/pembayaran/bphtb');
        }
        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
        return view('ppat.bphtb.kodebayar', compact('bphtb', 'carabayar'));
    }

    public function kodebayarnew($id_nopd)
    {
        $user = Auth::User();
        $bphtb = DB::select("SELECT a.*,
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
                                WHERE a.ID_NOPD = '".$id_nopd."'")[0];
                            //dd($bphtb->nop_pbb);
        if (!$bphtb) {
            return redirect('ppat/pembayarannew/bphtb');
        }
        $listSubjek = $this->_getListNamaSubjekBphtb($bphtb->id_nopd);
        if (isset($listSubjek['listnama'], $listSubjek['listnpwpd'])){
            $bphtb->namawp = $listSubjek['listnama'];
            $bphtb->npwpd = $listSubjek['listnpwpd'];
        }
        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
        // dd($bphtb);
        return view('ppat.bphtb.kodebayarnew', compact('bphtb', 'carabayar'));
    }

    public function kodebayarnewpopup($id_nopd)
    {
        $user = Auth::User();
        $bphtb = DB::select("SELECT a.*,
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
                                WHERE a.ID_NOPD = '".$id_nopd."'")[0];
                            //dd($bphtb->nop_pbb);
        if (!$bphtb) {
            return redirect('ppat/pembayarannew/bphtb');
        }
        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();

        $data = [
            "bphtb" => $bphtb,
            "carabayar" => $carabayar,
        ];
        return $data;
    }

    public function bayar(Request $request, $kodedaftar)
    {
        $user = Auth::User();
        $bphtb = BPHTB::where(DB::raw("TRIM(sspd_input)"),'PPAT')->where('ppat', $user->userid)->where('status', 2)->where('kodedaftar', $kodedaftar)->first();
        if (!$bphtb) {
            return redirect('ppat/pembayaran/bphtb');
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
        $mbayarpajak->sspd_input = 'PPAT';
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
                $pdf = PDF::loadView('ppat.bphtb.invoice_preview', compact('mbayarpajak'));
                $folder = $user->nik.'depepe';
                $pajakonlinefiles = config('bprd.pajakonlinefiles');
                $bphtb->path = $pajakonlinefiles.'/Data-PPAT/'.$folder;
                $pdf->save($bphtb->path.'/invoice_'.$kodedaftar.'.pdf');
                Mail::to($user->alamatemail)->send(new BPHTBInvoice($bphtb));
                return redirect('ppat/pembayaran/bphtb/invoice/'.$kodedaftar);
            } else {
                session()->flash('error', 'Pembayaran BPHTB gagal.');
                return redirect('ppat/pembayaran/bphtb');
            }
        } else {
            session()->flash('error', 'Pembayaran BPHTB gagal.');
            return redirect('ppat/pembayaran/bphtb');
        }
    }

    public function bayarnew(Request $request, $id_nopd)
    {
        $cek_kodebyar = DB::select("SELECT BAYARPAJAKID FROM TBL_M_BAYAR_PAJAK WHERE KODE = '$id_nopd'");
        if ($cek_kodebyar) {
            return redirect('ppat/pembayaran/bphtb/invoice_new/'.$id_nopd);
        }

        $user = Auth::User();
        $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->join('BPHTB_TBL_DAT_SUBJEK_PRIBADI', 'BPHTB_TBL_DAT_SUBJEK_PRIBADI.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                            ->join('BPHTB_VW_BPHTB_V_DAT_NJOP', 'BPHTB_TBL_DAT_OBJEK.nop_pbb', '=', 'BPHTB_VW_BPHTB_V_DAT_NJOP.nop')
                            ->join('TBL_REF_STATUS_BPHTB', 'TMP_DAT_SSPD_BPHTB.id_status_sspd', '=', 'TBL_REF_STATUS_BPHTB.id')
                            ->where('TMP_DAT_SSPD_BPHTB.id_nopd', $id_nopd)
                            ->where('TMP_DAT_SSPD_BPHTB.id_status_sspd', 2)
                            ->where('TMP_DAT_SSPD_BPHTB.nip_petugas', $user->nik)
                            ->where('TMP_DAT_SSPD_BPHTB.id_jenis_objek',1)
                            ->first();
        //dd($bphtb);
        if (!$bphtb) {
            // return redirect('ppat/objekpajak/bphtb');
            $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->join('BPHTB_TBL_DAT_SUBJEK_BADAN', 'BPHTB_TBL_DAT_SUBJEK_BADAN.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                            ->join('BPHTB_VW_BPHTB_V_DAT_NJOP', 'BPHTB_TBL_DAT_OBJEK.nop_pbb', '=', 'BPHTB_VW_BPHTB_V_DAT_NJOP.nop')
                            ->join('TBL_REF_STATUS_BPHTB', 'TMP_DAT_SSPD_BPHTB.id_status_sspd', '=', 'TBL_REF_STATUS_BPHTB.id')
                            ->where('TMP_DAT_SSPD_BPHTB.id_nopd', $id_nopd)
                            ->where('TMP_DAT_SSPD_BPHTB.id_status_sspd', 2)
                            ->where('TMP_DAT_SSPD_BPHTB.nip_petugas', $user->nik)
                            ->where('TMP_DAT_SSPD_BPHTB.id_jenis_objek',1)
                            ->first();
        }
        if (!$bphtb) {
            return redirect('ppat/objekpajak/bphtb');
        }
        $kodebayar = DB::select('select PEMBAYARAN.GENERATE_KODE_BAYAR(11) as KODE FROM DUAL')[0];
        $dual_m = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
        try {
            \DB::beginTransaction();
            $mbayarpajak = new MBayarPajak;
            $mbayarpajak->bayarpajakid = $dual_m->nextid;
            $mbayarpajak->kodebayar = $kodebayar->kode;
            $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
            $mbayarpajak->userid = $user->userid;
            $mbayarpajak->carabayarid = $request->bank;
            if($request->bank == 84) {
                $mbayarpajak->status = 3;
            } else {
                $mbayarpajak->status = 0;
            }
            $mbayarpajak->kode = $id_nopd;
            $mbayarpajak->sspd_input = 'PPAT';
            $sukses = $mbayarpajak->save();

            if ($sukses) {
                $dual_d = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
                $dbayarpajak = new DBayarPajak;
                $dbayarpajak->bayarpajakdetilid = $dual_d->nextid;
                $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                $dbayarpajak->pajakuserid = $user->userid;
                $dbayarpajak->nilai = $bphtb->bphtb_harus_dibayar_sspd;
                $dbayarpajak->thnpajak = date('Y');
                $dbayarpajak->masapajak = date('n');
                $dbayarpajak->tanggal = date('Ymd');
                $dbayarpajak->tanggal = date('Ymd');
                $dbayarpajak->pokok = $bphtb->bphtb_harus_dibayar_sspd;
                $dbayarpajak->bunga = 0;
                $dbayarpajak->denda = 0;
                $dbayarpajak->sanksi = 0;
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
                $sukses = $dbayarpajak->save();

                if ($sukses) {
                    // $bayar_dummy = $this->create_bayar_dummy($id_nopd);
                    // if (!empty($bayar_dummy)) {
                    //     BPHTBNEW::where('id_nopd', $id_nopd)
                    //     ->update([
                    //         'id_status_sspd' => 4,
                    //         'bank' => $bayar_dummy->id_tempat_pembayaran,
                    //         'tgl_bayar' => $bayar_dummy->tgl_pembayaran,
                    //     ]);
                    //     $pdf = PDF::loadView('ppat.bphtb.invoice_preview_new', compact('mbayarpajak'));
                    //     $folder = $user->nik.'depepe';
                    //     $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    //     $bphtb->path = $pajakonlinefiles.'/Data-PPAT/'.$folder;
                    //     $pdf->save($bphtb->path.'/invoice_'.$id_nopd.'.pdf');
                    //     return redirect('ppat/pembayaran/bphtb/invoice_new/'.$id_nopd);
                    //     //Mail::to($user->alamatemail)->send(new BPHTBInvoice($bphtb));
                    //     //return redirect('ppat/objekpajak/bphtb');
                    // } else {
                    //     session()->flash('error', 'Pembayaran BPHTB gagal.');
                    //     return redirect('ppat/objekpajak/bphtb');
                    // }
                    BPHTBNEW::where('id_nopd', $id_nopd)
                    ->update(['id_status_sspd' => 4]
                            );
                    // $pdf = PDF::loadView('ppat.bphtb.invoice_preview_new', compact('mbayarpajak'));
                    $folder = $user->nik.'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $bphtb->path = $pajakonlinefiles.'/Data-PPAT/'.$folder;
                    // $pdf->save($bphtb->path.'/invoice_'.$id_nopd.'.pdf');
                    // return redirect('ppat/pembayaran/bphtb/invoice_new/'.$id_nopd);
                    // Mail::to($user->alamatemail)->send(new BPHTBInvoice($bphtb));
                    // return redirect('ppat/objekpajak/bphtb');
                // } else {
                //     session()->flash('error', 'Pembayaran BPHTB gagal.');
                //     return redirect('ppat/objekpajak/bphtb');
                }
            }

            if ($sukses){
                \DB::commit();

                if($request->bank == 84) {
                    if(!empty($bphtb)) {
                        $tanggal = date("Y-m-d");
                        $tgl_jth_tempo = date('Y-m-d', strtotime('+14 day', strtotime($tanggal)));
                        $no_skpd = 0;

                        // DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_SPOPD_DEV.BAPENDA.JAKARTA.GO.ID
                        // (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, npwpd, nopd, no_skpd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                        // [$mbayarpajak->kodebayar, substr($bphtb->nama_op, 0, 30), $tgl_jth_tempo, intval($bphtb->bphtb_harus_dibayar_sspd), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($bphtb->alamat_op, 0, 45), $dbayarpajak->pokok, $dbayarpajak->bunga, $dbayarpajak->denda, str_replace(".", "", $bphtb->npwp), str_replace(".", "", $bphtb->nop), $no_skpd, $dbayarpajak->thnpajak, $dbayarpajak->masapajak]);

                        DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                        (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                        [$mbayarpajak->kodebayar, substr($bphtb->nama_op, 0, 30), $tgl_jth_tempo, intval($bphtb->bphtb_harus_dibayar_sspd), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($bphtb->alamat_op, 0, 45), $dbayarpajak->pokok, $dbayarpajak->bunga, $dbayarpajak->denda, $dbayarpajak->sanksi, str_replace(".", "", $bphtb->npwpd), str_replace(".", "", $bphtb->nop), $dbayarpajak->thnpajak, $dbayarpajak->masapajak]);

                        $int = array(
                            "nama_bank" => 'DKI',
                            "tanggal_request" => date("Y-m-d"),
                            "user_id" => $this->_getUserId(),
                            "total_amount" => intval($bphtb->bphtb_harus_dibayar_sspd),
                            "data_billing" => [[
                                "kode_payment" => "2000",
                                "kode_billing" => $mbayarpajak->kodebayar,
                                "kd_jenis_pajak" => '11',
                                "nama_jenis_pajak" => 'BPHTB',
                                "tanggal_jatuh_tempo" => $tgl_jth_tempo,
                                "nominal" => intval($bphtb->bphtb_harus_dibayar_sspd),
                                "nop" => str_replace(".", "", $bphtb->nop),
                                "no_skpd" => "0"
                            ]]
                        );
                        $res = $this->create_va($int);
                    } else {
                        session()->flash('error', 'Pembayaran BPHTB gagal.');
                        return redirect('ppat/objekpajak/bphtb');
                    }
                }

                return redirect('ppat/pembayaran/bphtb/invoice_new/'.$id_nopd);
            } else {
                \DB::rollback();
                return redirect('ppat/pembayaran/bphtb/kodebayarnew');
            }
        } catch (Throwable $e) {
            \DB::rollback();
                return redirect('ppat/pembayaran/bphtb/kodebayarnew');
        }
    }
    public function invoice($kodedaftar)
    {
        $user = Auth::User();
        $mbayarpajak = MBayarPajak::where(DB::raw("TRIM(sspd_input)"),'PPAT')->where('kode', $kodedaftar)->where('userid', $user->userid)->first();
        if (!$mbayarpajak) {
            return redirect('ppat/pembayaran/bphtb');
        }
        return view('ppat.bphtb.invoice', compact('mbayarpajak'));
    }

    public function invoice_pdf($kodedaftar)
    {
        $user = Auth::User();
        $mbayarpajak = MBayarPajak::where(DB::raw("TRIM(sspd_input)"),'PPAT')->where('kode', $kodedaftar)->where('userid', $user->userid)->first();
        if (!$mbayarpajak) {
            return redirect('ppat/pembayaran/bphtb');
        }
        $pdf = PDF::loadView('ppat.bphtb.invoice_preview', compact('mbayarpajak'));
        $folder = $user->nik.'depepe';
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $destination = $pajakonlinefiles.'/Data-PPAT/'.$folder;
        return $pdf->stream($destination.'/invoice_'.$kodedaftar.'.pdf');
    }

    public function invoice_new($id_nopd)
    {
        $user = Auth::User();
        $mbayarpajak = MBayarPajakNew::join('VW_D_BAYAR_PAJAK', 'VW_D_BAYAR_PAJAK.NOPD', '=', 'VW_M_BAYAR_PAJAK.KODE')->where(DB::raw("TRIM(sspd_input)"),'PPAT')->where('kode', $id_nopd)->where('userid', $user->userid)->first();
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
            return redirect('ppat/objekpajak/bphtb');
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

            // $history_va = $this->_getListActiveAndHistory()['history'][0];
            $history_va = $this->_getListActiveAndHistory()['active'];

            if ($mbayarpajak->kodebayar == $history_va['dataSet'][0]['kodebayar']) {
                $history_va['noVa'];
            } else {
                $history_va['noVa'];
            }
            $adminFee = config('bprd.bayar.va.adminfee');
        } else {
            $history_va['noVa'] = '-';
        }

        if($mbayarpajak->carabayarid == 84) {
            return view('ppat.bphtb.invoice_new', compact('wwp','mbayarpajak', 'objek_pajak', 'querys', 'bphtb', 'minggu_depan', 'subjek_pajak', 'petunjukbayarvirtual1', 'petunjukbayarvirtual2', 'petunjukbayarvirtual3', 'petunjukbayarvirtual4', 'petunjukbayarvirtual5', 'petunjukbayarvirtual6', 'petunjukbayarvirtual7', 'petunjukbayarvirtual8', 'carabayar1', 'carabayar2', 'carabayar3', 'carabayar4', 'carabayar5', 'carabayar6', 'carabayar7', 'carabayar8', 'history_va', 'adminFee'));
        } else {
            return view('ppat.bphtb.invoice_new', compact('wwp','mbayarpajak', 'objek_pajak', 'querys', 'bphtb', 'minggu_depan', 'subjek_pajak', 'history_va'));
        }
    }

    public function invoice_pdf_new($id_nopd)
    {
        $user = Auth::User();
        $mbayarpajak = MBayarPajak::where(DB::raw("TRIM(sspd_input)"),'PPAT')->where('id_nopd', $id_nopd)->where('userid', $user->userid)->first();

        if (!$mbayarpajak) {
            return redirect('ppat/objekpajak/bphtb');
        }
        $pdf = PDF::loadView('ppat.bphtb.invoice_preview', compact('mbayarpajak'));
        $folder = $user->nik.'depepe';
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $destination = $pajakonlinefiles.'/Data-PPAT/'.$folder;
        return $pdf->stream($destination.'/invoice_'.$kodedaftar.'.pdf');

    }

    public function invoice_bphtb($id_nopd)
    {
        $user = Auth::User();
        $mbayarpajak = MBayarPajakNew::join('TBL_D_BAYAR_PAJAK', 'TBL_D_BAYAR_PAJAK.NOPD', '=', 'VW_M_BAYAR_PAJAK.KODE')->where(DB::raw("TRIM(sspd_input)"),'PPAT')->where('kode', $id_nopd)->where('userid', $user->userid)->first();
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
            return redirect('ppat/objekpajak/bphtb');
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

            // $history_va = $this->_getListActiveAndHistory()['history'][0];
            $history_va = $this->_getListActiveAndHistory()['active'];

            if ($mbayarpajak->kodebayar == $history_va['dataSet'][0]['kodebayar']) {
                $history_va['noVa'];
            } else {
                $history_va['noVa'];
            }
            $adminFee = config('bprd.bayar.va.adminfee');
        } else {
            $history_va['noVa'] = '-';
        }
        // return view('ppat.bphtb.invoice_new', compact('wwp','mbayarpajak', 'objek_pajak', 'querys', 'bphtb', 'minggu_depan', 'subjek_pajak'));
        if($mbayarpajak->carabayarid == 84) {
            $pdf = PDF::loadView('pdf.invoice_bphtb_ppat',compact('wwp','mbayarpajak', 'objek_pajak', 'querys', 'bphtb', 'minggu_depan', 'subjek_pajak', 'petunjukbayarvirtual1', 'petunjukbayarvirtual2', 'petunjukbayarvirtual3', 'petunjukbayarvirtual4', 'petunjukbayarvirtual5', 'petunjukbayarvirtual6', 'petunjukbayarvirtual7', 'petunjukbayarvirtual8', 'carabayar1', 'carabayar2', 'carabayar3', 'carabayar4', 'carabayar5', 'carabayar6', 'carabayar7', 'carabayar8', 'history_va', 'adminFee'));
        } else {
            $pdf = PDF::loadView('pdf.invoice_bphtb_ppat',compact('wwp','mbayarpajak', 'objek_pajak', 'querys', 'bphtb', 'minggu_depan', 'subjek_pajak', 'history_va'));
        }
        return $pdf->stream('Cetak_Invoice_BPHTB_PPAT.pdf');
    }

    public function buktibayar($kodedaftar)
    {
        $user = Auth::User();
        $mbayarpajak = MBayarPajakHistory::where(DB::raw("TRIM(sspd_input)"),'PPAT')->where('kode', $kodedaftar)->where('userid', $user->userid)->first();
        if (!$mbayarpajak) {
            return redirect('ppat/pembayaran/bphtb');
        }
        // dd($mbayarpajak->bphtb);
        if ($mbayarpajak->bphtb->statuswp == 1){
            $folder = $mbayarpajak->bphtb->nikwp.'depepe';
        } else {
            $folder = $mbayarpajak->bphtb->npwpwp.'depepe';
        }
        // $folder = $user->nik.'depepe';
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        // $destination = $pajakonlinefiles.'/Data-PPAT/'.$folder;
        $destination = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
        header('Content-type: application/pdf');
        if (file_exists($destination.'/buktibayar_'.$kodedaftar.'.pdf')) {
            return response()->file($destination.'/buktibayar_'.$kodedaftar.'.pdf');
        } else {
            session()->flash('error', 'File tidak ditemukan.');
            return redirect('ppat/pembayaran/bphtb');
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
            $query->where('kode', $request->kodedaftar)->where('userid', $user->userid)->where(DB::raw("TRIM(sspd_input)"),'PPAT');
        })->first();
        if ($pembayaran) {
            $bphtb = BPHTB::where(DB::raw("TRIM(sspd_input)"),'PPAT')->where('ppat', $user->userid)->where('kodedaftar', $request->kodedaftar)->first();
            if ($bphtb) {
                $bphtb->status = 5;
                $bphtb->save();
                $data = [
                    'valid'=>true,
                    'message'=>'Pembayaran Berhasil.',
                ];
            }
        }
        return json_encode($data);
    }

    public function cekpembayarannew(Request $request)
    {
        $data = [
            'valid'=>false,
            'message'=>'Data Pembayaran tidak ditemukan, silahkan coba kembali beberapa saat lagi!',
        ];
        $user = Auth::User();
        $pembayaran = DatPembayaran::where('kode_bayar', $request->kode_bayar)->first();
        // $mbayarpajak = MBayarPajak::where('kodebayar', $pembayaran->kode_bayar)->first();
        if ($pembayaran) {
            $bphtb = BPHTBNEW::where('id_nopd', $pembayaran->id_nopd)->first();
            if ($bphtb) {
                BPHTBNEW::where('id_nopd', $pembayaran->id_nopd)
                ->update([
                    'id_status_sspd' => 5,
                    'id_jenis_setoran' => 11009001,
                    'bank' => $pembayaran->id_tempat_pembayaran,
                    'tgl_bayar' => $pembayaran->tgl_pembayaran,
                ]);

                $data = [
                    'is_pengurangan' => $bphtb->is_pengurangan,
                    'valid' => true,
                    'message' => 'Pembayaran Berhasil.',
                ];

                if($bphtb->is_pembebasan == 2) {
                    $data = [
                        'is_pembebasan' => $bphtb->is_pembebasan,
                        'valid' => true,
                        'message' => 'Pembayaran Berhasil.',
                    ];
                }
            }
        }
        return json_encode($data);
    }

    public function cekpembayaranrtgs(Request $request)
    {
        $data = [
            'valid'=>false,
            'message'=>'Data Pembayaran tidak ditemukan, silahkan coba kembali beberapa saat lagi!',
        ];
        $user = Auth::User();
        $bphtb = BPHTB::find($request->sspdbphtbid);
        $kd_propinsi = substr($bphtb->nop, 0, 2);
        $kd_dati2 = substr($bphtb->nop, 2, 2);
        $kd_kecamatan = substr($bphtb->nop, 4, 3);
        $kd_kelurahan = substr($bphtb->nop, 7, 3);
        $kd_blok = substr($bphtb->nop, 10, 3);
        $no_urut = substr($bphtb->nop, 13, 4);
        $cek = MBayarPajak::where('ntpd', $request->ntpd)->first();
        if ($cek) {
            $data = [
                'valid'=>false,
                'message'=>'NTPD sudah digunakan!',
            ];
        } else {
            $bphtb = BPHTB::where(DB::raw("TRIM(sspd_input)"),'PPAT')->where('userid', $user->userid)->where('sspdbphtbid', $request->sspdbphtbid)->first();
            $pembayaran = PembayaranSSPDBPHTB::where('kd_propinsi', $kd_propinsi)->where('kd_dati2', $kd_dati2)->where('kd_kecamatan', $kd_kecamatan)->where('kd_kelurahan', $kd_kelurahan)->where('kd_blok', $kd_blok)->where('no_urut', $no_urut)->where('kd_pengesahan', $request->ntpd)->where('jml_bphtb_yg_dibayar', $bphtb->nilaibphtb)->first();
            if ($pembayaran) {
                if ($bphtb) {
                    $bphtb->status = 5;
                    $bphtb->mbayarpajak->ntpd = $request->ntpd;
                    if ($bphtb->save() && $bphtb->mbayarpajak->save()) {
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
        }
        return json_encode($data);
    }

    public function update_ajb(Request $request)
    {
        $bphtb = BPHTB::find($request->sspdbphtbid);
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
                $folder = $user->nik.'depepe';
                $pajakonlinefiles = config('bprd.pajakonlinefiles');
                $destination = $pajakonlinefiles.'/Data-PPAT/'.$folder;
                $filename = str_replace('/', '_', 'FC AJB/ Risalah lelang/ Aka Hibah/ Akta Pengalihan').date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                if ($dokumen->isValid()) {
                    $dokumen->move($destination, $filename);
                    $dokumendb->dokumen = $filename;
                    $dokumendb->save();
                }
            }
            session()->flash('success', 'Data AJB berhasil diperbaharui.');
            return redirect('ppat/pembayaran/bphtb');
        } else {
            session()->flash('error', 'Data PPAT dan AJB gagal diperbaharui.');
            return redirect('ppat/pembayaran/bphtb');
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
            Mail::to($user->alamatemail)->send(new BPHTBOTP($bphtb));
            session()->flash('success', 'Berkas berhasil dikirim. Cek email Anda untuk melihat Kode Verifikasi!');
            return redirect('ppat/pembayaran/bphtb');
        } else {
            session()->flash('error', 'Kode Verifikasi gagal dikirim!');
            return redirect('ppat/pembayaran/bphtb');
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
        return redirect('ppat/pembayaran/bphtb');
    }

    public function ajukan_tte($sspdbphtbid) {
        $bphtb = BPHTB::find($sspdbphtbid);
        $bphtb->status = 8;
        DB::enableQueryLog();
        if ($bphtb->save()) {
            $user = Auth::User();
            $mbayarpajak = MBayarPajakHistory::where(DB::raw("TRIM(sspd_input)"),'PPAT')->where('kode', $bphtb->kodedaftar)->where('userid', $user->userid)->first();
            // $mbayarpajak->get();
            // dd(DB::getQueryLog());
            if (!$mbayarpajak) {
                return redirect('ppat/pembayaran/bphtb');
            }
            // $pdf = PDF::loadView('wp.bphtb.buktibayar', compact('mbayarpajak'));
            // $folder = $user->nik.'depepe';
            // $pajakonlinefiles = config('bprd.pajakonlinefiles');
            // $destination = $pajakonlinefiles.'/Data-PPAT/'.$folder;
            // $pdf->save($destination.'/buktibayar_'.$bphtb->kodedaftar.'.pdf');
            session()->flash('success', 'TTE berhasil diajukan.');
            return redirect('ppat/pembayaran/bphtb');
        } else {
            session()->flash('error', 'TTE gagal diajukan.');
            return redirect('ppat/pembayaran/bphtb');
        }
    }

    public function simpan_bphtb($sspdbphtbid) {
        $bphtb = BPHTB::find($sspdbphtbid);
        $bphtb->status = 7;
        if ($bphtb->save()) {
            $user = Auth::User();
            $mbayarpajak = MBayarPajak::where(DB::raw("TRIM(sspd_input)"),'PPAT')->where('kode', $bphtb->kodedaftar)->where('userid', $user->userid)->first();
            if (!$mbayarpajak) {
                return redirect('ppat/pembayaran/bphtb');
            }
            $pdf = PDF::loadView('wp.bphtb_buktibayar', compact('mbayarpajak'));
            $folder = $user->nik.'depepe';
            $pajakonlinefiles = config('bprd.pajakonlinefiles');
            $destination = $pajakonlinefiles.'/Data-PPAT/'.$folder;
            $pdf->save($destination.'/buktibayar_'.$bphtb->kodedaftar.'.pdf');
            session()->flash('success', 'Data BPHTB berhasil disimpan.');
            return redirect('ppat/pembayaran/bphtb');
        } else {
            session()->flash('error', 'Data BPHTB gagal disimpan.');
            return redirect('ppat/pembayaran/bphtb');
        }
    }

    public function get_dokumen_ajb(Request $request)
    {
        $user = Auth::User();
        $folder = $user->nik.'depepe';
        $info = get_dokumen_info($request->id, '156', $folder, 'PPAT');
        $info->url = url('images/PPAT/'.$folder.'/'.$info->dokumen);
        $info->dokumen_name = MDokumen::find('156')->dokumen;
        return json_encode($info);
    }

    // =========== LAPORAN =========== //

    public function laporan()
    {
        $user = Auth::User();
        $bphtbs = BPHTB::where(DB::raw("TRIM(sspd_input)"),'PPAT')->where('ppat', $user->userid)->orderBy('tgl_rekam', 'desc')->get();
        return view('ppat.bphtb.laporan', compact('bphtbs'));
    }

    public function export($status)
    {
        $user = Auth::User();
    	return Excel::download(new BPHTBExport('ppat', $status), 'BPHTB PPAT '.$user->nama_bpn.' '.date('YmdHis').'.xlsx');
    }

    public function ins_to_coretax_old(Request $request, $id_nopd)
    {
        $user = Auth::User();
        $tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd)
        ->where("nip_petugas", $user->nik)
        ->first();

        if (!$tmp_reg_detail) {
            return redirect("ppat/objekpajak/bphtb");
        } else {
            $tmp_reg = TmpReg::where("id_pelayanan", $tmp_reg_detail->id_pelayanan)
            ->where("nip_petugas", $user->nik)
            ->first();
        }

        $dat_pelayanan = DB::select('SELECT * FROM BPHTB_TBL_DAT_PELAYANAN x WHERE x.NO_PELAYANAN = "$tmp_reg_detail->no_pelayanan"')[0];

        if (!$dat_pelayanan) {
            $dual_s = DB::select('SELECT BPHTB_SEQ_DAT_PELAYANAN_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];

            // data pelayanan
            $pelayanan = array(
                'id_pelayanan' => $dual_s->nextid,
                'tgl_perkiraan_selesai' => $tmp_reg->tgl_perkiraan_selesai,
                'id_npwpd' => $tmp_reg->id_npwpd,
                'id_unit' => 61,
                'id_jenis_pajak' => $tmp_reg->jenis_pajak_id,
                'id_jenis_pelayanan' => $tmp_reg->id_jenis_pelayanan,
                'id_jenis_pelayanan_det' => $tmp_reg->id_jenis_pelayanan_det,
                'no_pelayanan' => $tmp_reg_detail->no_pelayanan,
                'nip_petugas' => $user->nik,
                'tgl_pelayanan' => $tmp_reg->tgl_pelayanan,
                'tgl_surat_permohonan' => $tmp_reg->tgl_permohonan,
                'no_srt_permohonan' => $tmp_reg->no_srt_permohonan,
                'keterangan' => $tmp_reg->keterangan,
                'catatan_pelayanan' => $tmp_reg->catatan_pelayanan,
                'nama_pemohon' => $tmp_reg->nama_pemohon,
                'alamat_pemohon' => $tmp_reg->alamat_pemohon,
                'id_kolektif' => $tmp_reg->id_kolektif,
            );

            // data pelayanan detail
            $pelayanan_detail = array(
                'id_npwpd' => $tmp_reg_detail->id_npwpd,
                'id_unit' => 61,
                'id_nopd' => $tmp_reg_detail->id_nopd,
                'id_pelayanan' => $dual_s->nextid,
                'id_jenis_pajak' => $tmp_reg_detail->jenis_pajak_id,
                'id_jenis_pelayanan' => $tmp_reg_detail->id_jenis_pelayanan,
                'id_jenis_pelayanan_det' => $tmp_reg_detail->id_jenis_pelayanan_det,
                'no_pelayanan' => $tmp_reg_detail->no_pelayanan,
                'nip_petugas' => $user->nik,
                'nopd' => $tmp_reg_detail->nopd,
                'nopd_new' => $tmp_reg_detail->nopd_new
            );

            //objek
            // $data_objek = DatObjek::where("id_nopd", $tmp_reg_detail->id_nopd)->first();

            try {

                \DB::beginTransaction();

                $DatPelayanan = DatPelayanan::firstOrCreate($pelayanan);

                // pelayanan detail
                $pelayanan_detail = array_merge($pelayanan_detail,array('id_pelayanan' => $DatPelayanan->id_pelayanan,'id_nopd' => $tmp_reg_detail->id_nopd));
                $DatPelayananDetail = DatPelayananDetail::firstOrCreate($pelayanan_detail);

                // pelayanan proses
                $ID_JENIS_PELAYANAN_DET = $tmp_reg->id_jenis_pelayanan_det;
                $ID_PEL = $dual_s->nextid;
                $ID_JENIS_PAJAK = $tmp_reg->jenis_pajak_id;
                $ID_JENIS_PELAYANAN = $tmp_reg->id_jenis_pelayanan;
                $pelayanan_proses = "INSERT INTO DAT_PELAYANAN_PROSES (ID_JENIS_PELAYANAN_DET,NIP_PETUGAS,ID_PELAYANAN,ID_JENIS_PAJAK,ID_JENIS_PELAYANAN,URUTAN,NAMA_SOP,DESKRIPSI_SOP,ID_STATUS,MULAI,SELESAI,DURASI,STATUS_AKTIF)
                SELECT $ID_JENIS_PELAYANAN_DET,(CASE WHEN URUTAN=1 THEN '$user->nik' ELSE NULL END) NIP,$ID_PEL,$ID_JENIS_PAJAK,$ID_JENIS_PELAYANAN,URUTAN,NAMA,DESKRIPSI,'90025001',(CASE WHEN URUTAN=1 OR URUTAN=2 THEN SYSDATE ELSE NULL END) MULAI,(CASE WHEN URUTAN=1 THEN SYSDATE ELSE NULL END) SELESAI,(CASE WHEN URUTAN=1 THEN 0 ELSE NULL END) DURASI,(CASE WHEN URUTAN=2 THEN 1 ELSE 0 END) AKTIF
                FROM BPHTB_TBL_REF_TEMPLATE_PELAYANAN WHERE ID_JNS_PELAYANAN_DET=$ID_JENIS_PELAYANAN_DET";
                \DB::statement($pelayanan_proses);

                return redirect('ppat/pelayanan');
            } catch (Throwable $e) {
                \DB::rollback();
                return redirect('ppat/pelayanan/tambah_bphtb?q='.$id_nopd);
            }
        }
    }

    private function _checkNikNpwpJakarta($params){
        $nik = strtoupper($params['id']);
        $params['no_prop'] = substr($nik, 0, 2);
        $response = app('App\Http\Controllers\FrontController')->checkDataPenjualBPHTBPengenaan(request()->merge($params));
        // $response = app('App\Http\Controllers\FrontController')->checkDataPenjualBPHTB(request()->merge($params));
        if ($response){
            $decodedResonse = json_decode($response);
            if ($decodedResonse->valid)
                return $decodedResonse->NO_PROP == '31';
        }

        return false;
    }

    private function _isValidPengenaan($id_nopd){
        $listSubjekBphtb = DatSubjekBphtb::where('id_nopd', $id_nopd)->get()->pluck('id_npwpd');
        $datSubjek = DatSubjek::whereIn('id_npwpd', $listSubjekBphtb)->get();
        $datSubjekfirst = DatSubjek::join('DAT_SUBJEK_BPHTB', 'DAT_SUBJEK_BPHTB.id_npwpd', '=', 'DAT_SUBJEK.id_npwpd')->where('DAT_SUBJEK_BPHTB.id_nopd', $id_nopd)->orderBy('DAT_SUBJEK_BPHTB.id_subjek_bphtb', 'ASC')->first();
        $result = true;
        // foreach ($datSubjek as $subjek){
            if ($datSubjekfirst && $datSubjekfirst->id_kategori == '90008001'){
                $result = $result && $this->_checkNikNpwpJakarta(['id' => $datSubjekfirst->npwpd, 'nama'=> $datSubjekfirst->nama, 'type' => 'nik']);
                if ($result == false){
                    return false;
                }
            }
        // }

        // $user = Auth::User();
        // $tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd)
        //     ->where("nip_petugas", $user->nik)
        //     ->first();

        // if (!$tmp_reg_detail) {
        //     return redirect("ppat/objekpajak/bphtb");
        // } else {
        //     $tmp_reg = TmpReg::where("id_pelayanan", $tmp_reg_detail->id_pelayanan)
        //         ->where("nip_petugas", $user->nik)
        //         ->first();
        // }

        // $data_tmp = DB::table('BPHTB_TBL_DAT_OBJEK AS dat_objek')
        //             ->join('BPHTB_TBL_DAT_SUBJEK as dat_subjek', 'dat_subjek.ID_NPWPD', '=', 'dat_objek.ID_NPWPD')
        //             ->join('TMP_DAT_SSPD_BPHTB as bphtb', 'bphtb.ID_NOPD', '=', 'dat_objek.ID_NOPD')
        //             ->where('dat_objek.ID_NOPD', $id_nopd)->first();

        // $jumlahTransaksi = DatObjek::leftJoin('DAT_OBJEK_BPHTB as objekBphtb', 'objekBphtb.ID_NOPD', '=', 'DAT_OBJEK.ID_NOPD')
        //                     ->leftJoin('DAT_SUBJEK as dat_subjek', 'dat_subjek.ID_NPWPD', '=', 'DAT_OBJEK.ID_NPWPD')
        //                     // ->where('CORETAX_NG.DAT_OBJEK.ID_NPWPD', $data_tmp->id_npwpd)
        //                     ->where('DAT_SUBJEK.NPWPD', $data_tmp->npwpd)
        //                     ->where('DAT_OBJEK.ID_JNS_PAJAK', $tmp_reg->id_jenis_pajak)
        //                     ->where('DAT_OBJEK.ID_NOPD', '<>', $id_nopd)
        //                     ->whereNotNull('DAT_OBJEK.NOP_PBB')->count();

        // return $jumlahTransaksi == 0;
        return $result;
    }

    public function pelayanan_pengenaan(Request $request)
    {
        $user = Auth::User();
        $id_nopd = $request->query->get('q');
        $bphtb = BPHTBNEW::where('id_nopd', $id_nopd)->first();
        $tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd)
            ->where("nip_petugas", $user->nik)
            ->first();
        $nopel = $tmp_reg_detail->no_pelayanan;
        $tgl_rekam = date('Y-m-d');

        if (!$tmp_reg_detail) {
            return redirect("ppat/objekpajak/bphtb");
        } else {
            $tmp_reg = TmpReg::where("id_pelayanan", $tmp_reg_detail->id_pelayanan)
                ->where("nip_petugas", $user->nik)
                ->first();
        }
        // $data_tmp = DB::select('SELECT * FROM CORETAX_NG.DAT_OBJEK JOIN CORETAX_NG.DAT_SUBJEK ON CORETAX_NG.DAT_SUBJEK.ID_NPWPD = CORETAX_NG.DAT_OBJEK.ID_NPWPD JOIN TMP_DAT_SSPD_BPHTB ON CORETAX_NG.DAT_OBJEK.ID_NOPD = ?', [$id_nopd])[0];
        $rawData = DB::table('BPHTB_TBL_DAT_OBJEK AS dat_objek')
                    ->join('BPHTB_TBL_DAT_SUBJEK as dat_subjek', 'dat_subjek.ID_NPWPD', '=', 'dat_objek.ID_NPWPD')
                    ->join('TMP_DAT_SSPD_BPHTB as bphtb', 'bphtb.ID_NOPD', '=', 'dat_objek.ID_NOPD')
                    ->where('dat_objek.ID_NOPD', $id_nopd)
                    ->get();
        $data_tmp = $rawData[0];
        // dd($data_tmp);

        $daftarTransaksi = DatObjek::leftJoin('DAT_OBJEK_BPHTB as objekBphtb', 'objekBphtb.ID_NOPD', '=', 'DAT_OBJEK.ID_NOPD')
                            ->leftJoin('DAT_SUBJEK as dat_subjek', 'dat_subjek.ID_NPWPD', '=', 'DAT_OBJEK.ID_NPWPD')
                            // ->where('CORETAX_NG.DAT_OBJEK.ID_NPWPD', $data_tmp->id_npwpd)
                            ->where('DAT_SUBJEK.NPWPD', $data_tmp->npwpd)
                            ->where('DAT_OBJEK.ID_JNS_PAJAK', $tmp_reg->id_jenis_pajak)
                            ->where('DAT_OBJEK.ID_NOPD', '<>', $id_nopd)
                            ->where('DAT_OBJEK.ID_STATUS', '90025001')
                            ->whereNotNull('DAT_OBJEK.NOP_PBB')->get();
                            // dd($daftarTransaksi);
        $cnt = count($daftarTransaksi);
        // $ktp_dki = $this->_isValidPengenaan($id_nopd);
        $jenis_perolehan = BPHTBNEW::join('BPHTB_TBL_REF_PARAM', 'BPHTB_TBL_REF_PARAM.id_param', '=', 'TMP_DAT_SSPD_BPHTB.kd_perolehan')->where('BPHTB_TBL_REF_PARAM.jenis_id', '11')
                                    ->where('BPHTB_TBL_REF_PARAM.group_id', '3')->where('TMP_DAT_SSPD_BPHTB.id_nopd', $id_nopd)->first();
        // if ($request->get('type') == 'edit') {
        if ($bphtb->id_status_sspd == 3) {
            return view('ppat.bphtb.edit_registrasi_pelayanan', compact('tmp_reg', 'tmp_reg_detail', 'tgl_rekam', 'nopel', 'user', 'data_tmp', 'daftarTransaksi', 'jenis_perolehan'));
        }
        return view('ppat.bphtb.add_registrasi_pelayanan', compact('tmp_reg', 'tmp_reg_detail', 'tgl_rekam', 'nopel', 'user', 'data_tmp', 'daftarTransaksi', 'cnt', 'jenis_perolehan'));
    }

    public function simpan_pelayanan_pengenaan(Request $request)
    {
        // if (!$this->_isValidPengenaan($request->id_nopd)){
        //     abort(404);
        // }
        $user = Auth::User();
        //pelayanan lampiran
        $bphtb = BPHTBNEW::where('id_nopd', $request->id_nopd)->first();
        $folder = $user->nik.'depepe';
        $nik_npwp_kehakiman = $user->nik;
        $jenis_pajak_id = '11';
        $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
        $destination = $pajakonlinefiles.'/'.$folder;
        $id_nopd = $request->id_nopd;
        $tgl_rekam = date('Y-m-d H:i:s');
        $tmp_reg_detail = TmpRegDetail::where("id_nopd", $request->id_nopd)
            ->where("nip_petugas", $user->nik)
            ->first();
        $nopel = $tmp_reg_detail->no_pelayanan;
        $nopd = $tmp_reg_detail->nopd;
        $hcp = new HCPHelper([
                    'base_url' => config('bprd.hcp.pajakonline.api_url'),
                    'username' => config('bprd.hcp.pajakonline.api_username'),
                    'password' => config('bprd.hcp.pajakonline.api_password'),
                    'path' => config('bprd.hcp.pajakonline.api_path')
                ]);

        // $dokpel =  DB::select('SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL WHERE ID_JNS_PAJAK = 11 AND URUT_PELAYANAN = 18 AND URUT_DETAIL_PELAYANAN = 0');

        $dokpel = DB::connection('coretax')->select('SELECT  A.id_template_dok_pel,A.ket_optional, A.lampiran_dokumen, A.nm_sub_detail, A.id_jenis_dokumen
                                FROM REF_TEMPLATE_DOKUMEN_PEL A
                                INNER JOIN REF_TEMPLATE_DOKUMEN_PEROLEHAN B
                                    ON B.ID_JNS_PAJAK = A.ID_JNS_PAJAK
                                    AND B.URUT_PELAYANAN = A.URUT_PELAYANAN
                                    AND B.URUT_DETAIL_PELAYANAN = A.URUT_DETAIL_PELAYANAN
                                    AND B.URUT_DOKUMEN = A.URUT_DOKUMEN
                                WHERE   A.ID_JNS_PAJAK = 11
                                AND     A.URUT_PELAYANAN = 18
                                AND     A.URUT_DETAIL_PELAYANAN = 0
                                AND     B.ID_PEROLEHAN = ' . $bphtb->kd_perolehan . '
                                ORDER BY A.URUT_DOKUMEN ASC');

        \DB::connection('coretax')->beginTransaction();
        foreach ($dokpel as $dok) {
        // dd($dok);
            if ($request->hasFile('dokumen'.$dok->id_template_dok_pel)) {
                $dokumen = $request->file('dokumen'.$dok->id_template_dok_pel);
                $id_jenis_dokumen = $dok->id_jenis_dokumen;
                $filedok = str_replace(' ', '_', $dok->lampiran_dokumen);
                $filedok = substr($filedok, 0, 100);
                $filedok = str_replace('%', '', $filedok);
                $file_name = $id_nopd.'_'.str_replace('/', '', $filedok).'_'.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                $path_dokumen = $destination.'/'.$jenis_pajak_id.'/'.$file_name;
                // $file_name = str_replace(" ", "_", "Unggah " . preg_replace("/[^A-Za-z0-9 -]/", "", $dok->lampiran_dokumen)).'.'.$dokumen->getClientOriginalExtension();
                // $path_dokumen = "/" . $nopd . "/PELAYANAN/$nopel/$file_name";
                if ($dokumen->isValid()) {
                    if (!config('bprd.hcp_upload')) {
                        $dokumen->move($destination, $file_name);
                        $upload = true;
                    } else {
                        // HCP upload
                        $hcp->uploadHCPFileNewPPAT($dokumen, $file_name, $nik_npwp_kehakiman, $jenis_pajak_id);
                        // $file_name = 'HCP://' . $file_name;
                        $upload = true;
                    }
                    DB::connection('coretax')->insert('INSERT INTO DAT_DOKUMEN (id_nopd, id_jenis_dokumen, path_dokumen, tgl_rekam, file_name) VALUES (?, ?, ?, ?, ?)',[$id_nopd, $id_jenis_dokumen, $path_dokumen, $tgl_rekam, $file_name]);
                }
            }
        }
        if(isset($upload)) {
            // BPHTBNEW::where('id_nopd', $id_nopd)->update(['id_status_sspd' => 3]);
            // \DB::commit();
            $ins_to_coretax = $this->ins_to_coretax($id_nopd);
            if($ins_to_coretax = true){
                $status_sspd = 99;
                $msg = 'Permohonan telah berhasil ditambahkan!';
                $msg_icon = 'success';
            } else{
                $status_sspd = 3;
                $msg = 'Upload berkas gagal.';
                $msg_icon = 'error';
            }
            BPHTBNEW::where('id_nopd', $id_nopd)->update(['id_status_sspd' => $status_sspd ]);
            \DB::connection('coretax')->commit();
            \DB::commit();

            session()->flash($msg_icon, $msg);

            // session()->flash('success', "Permohonan telah berhasil ditambahkan!");
            return redirect('ppat/objekpajak/bphtb');

        } else {
            session()->flash('error', 'Data BPHTB gagal ditambahkan.');
            return redirect('/ppat/pelayanan/pengenaan?q='.$id_nopd);
        }
    }

    public function edit_pelayanan_pengenaan(Request $request)
    {
        $user = Auth::User();
        //pelayanan lampiran
        $bphtb = BPHTBNEW::where('id_nopd', $request->id_nopd)->first();
        $folder = $user->nik.'depepe';
        $nik_npwp_kehakiman = $user->nik;
        $jenis_pajak_id = '11';
        $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
        // $destination = $pajakonlinefiles.'/data-ppat/'.$folder;
        $destination = $pajakonlinefiles.'/'.$folder;
        $id_nopd = $request->id_nopd;
        $tgl_rekam = date('Y-m-d H:i:s');

        $hcp = new HCPHelper([
                    'base_url' => config('bprd.hcp.pajakonline.api_url'),
                    'username' => config('bprd.hcp.pajakonline.api_username'),
                    'password' => config('bprd.hcp.pajakonline.api_password'),
                    'path' => config('bprd.hcp.pajakonline.api_path')
                ]);
        // $dokpel =  DB::connection('coretax')->select('SELECT * FROM REF_TEMPLATE_DOKUMEN_PEL WHERE ID_JNS_PAJAK = 11 AND URUT_PELAYANAN = 18 AND URUT_DETAIL_PELAYANAN = 0');

        $dokpel = DB::connection('coretax')->select('SELECT  A.id_template_dok_pel,A.ket_optional, A.lampiran_dokumen, A.nm_sub_detail, A.id_jenis_dokumen
                                FROM REF_TEMPLATE_DOKUMEN_PEL A
                                INNER JOIN REF_TEMPLATE_DOKUMEN_PEROLEHAN B
                                    ON B.ID_JNS_PAJAK = A.ID_JNS_PAJAK
                                    AND B.URUT_PELAYANAN = A.URUT_PELAYANAN
                                    AND B.URUT_DETAIL_PELAYANAN = A.URUT_DETAIL_PELAYANAN
                                    AND B.URUT_DOKUMEN = A.URUT_DOKUMEN
                                WHERE   A.ID_JNS_PAJAK = 11
                                AND     A.URUT_PELAYANAN = 18
                                AND     A.URUT_DETAIL_PELAYANAN = 0
                                AND     B.ID_PEROLEHAN = ' . $bphtb->kd_perolehan . '
                                ORDER BY A.URUT_DOKUMEN ASC');

        \DB::connection('coretax')->beginTransaction();
        foreach ($dokpel as $dok) {
        // foreach (dokumen_uploads_coretax(18) as $dok) {
        // dd($dok);
            if ($request->hasFile('dokumen'.$dok->id_template_dok_pel)) {
                $dokumen = $request->file('dokumen'.$dok->id_template_dok_pel);
                $id_jenis_dokumen = $dok->id_jenis_dokumen;
                // $path_dokumen = $destination.'/'.$id_jenis_dokumen.'_'.str_replace(' ', '_', $dok->lampiran_dokumen).'_'.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                // $file_name = $id_nopd.'_'.str_replace(' ', '_', $dok->lampiran_dokumen).'_'.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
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
                        $file_name = 'HCP://' . $file_name;
                        $upload = true;
                    }
                    // DB::table('CORETAX_NG.DAT_DOKUMEN')->where('id_nopd', $id_nopd)->update([
                    // DokumenPendukungCoreTax::where('id_nopd', $id_nopd)->update([
                    //     "id_jenis_dokumen" => $id_jenis_dokumen,
                    //     "path_dokumen" => $path_dokumen,
                    //     "tgl_rekam" => $tgl_rekam,
                    //     "file_name" => $file_name,
                    // ]);
                    // \DB::commit();
                    DB::connection('coretax')->insert('INSERT INTO DAT_DOKUMEN
                    (id_nopd, id_jenis_dokumen, path_dokumen, tgl_rekam, file_name) VALUES (?, ?, ?, ?, ?)',
                    [$id_nopd, $id_jenis_dokumen, $path_dokumen, $tgl_rekam, $file_name]);
                    // DB::insert('INSERT INTO CORETAX_NG.DAT_DOKUMEN (id_nopd, id_jenis_dokumen, path_dokumen, tgl_rekam, file_name) VALUES (?, ?, ?, ?, ?)',[$id_nopd, $id_jenis_dokumen, $path_dokumen, $tgl_rekam, $file_name]);
                }
            }
        }
        if(isset($upload)) {
            // BPHTBNEW::where('id_nopd', $id_nopd)->update(['id_status_sspd' => 99]);
            // \DB::commit();
            // $edit_to_coretax = $this->edit_to_coretax($id_nopd);

            // session()->flash('success', "Permohonan telah berhasil ditambahkan!");
            $ins_to_coretax = $this->ins_to_coretax($id_nopd);
            if($ins_to_coretax){
            // $edit_to_coretax = $this->edit_to_coretax($id_nopd);
            // if($edit_to_coretax){
                $status_sspd = 99;
                $msg = 'Permohonan telah berhasil ditambahkan!';
                $msg_icon = 'success';
            } else{
                $status_sspd = 3;
                $msg = 'Upload berkas gagal.';
                $msg_icon = 'error';
            }

            BPHTBNEW::where('id_nopd', $id_nopd)
                ->update([
                    'id_status_sspd' => $status_sspd,
            ]);
            \DB::connection('coretax')->commit();
            \DB::commit();

            session()->flash($msg_icon, $msg);
            return redirect('ppat/objekpajak/bphtb');

        } else {
            session()->flash('error', 'Data BPHTB gagal ditambahkan.');
            return Redirect::to('ppat/pelayanan/pengenaan?q=' . $request->id_nopd . '&type=edit');
        }
    }

    public function delete_pelayanan_pengenaan($id_nopd) {
        $bphtb = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB')->where('id_nopd', $id_nopd);
        if ($bphtb->delete()){
            DB::table('BPHTB_TBL_DAT_OBJEK')->where('id_nopd', $id_nopd)->update(['id_status' => 90025002]);
            DB::commit();
        } else {
            DB::rollback();
        }

        session()->flash('error', 'Pengajuan permohonan dibatalkan dikarenakan anda sudah melakukan permohonan sebelumnya, hal ini sesuai dengan PERGUB 126 TAHUN 2017!');
        return redirect('ppat/objekpajak/bphtb');
    }

    public function delete_bphtb(Request $request) {
        // $bphtb = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB')->where('id_nopd', $request->id_nopd);
        //     if($bphtb->delete()){
        //         // $tmp_reg_detail = DB::table('TMP_REG_DETAIL')->where('id_nopd', $bphtb->id_nopd);
        //         // if($tmp_reg_detail->delete()){
        //         //     DB::table('TMP_REG')->where('id_npwpd', $tmp_reg_detail->id_npwpd)->delete();
        //         // } else{
        //         //     DB::rollback();
        //         // }
        //         $data_objek = DB::table('BPHTB_TBL_DAT_OBJEK')->where('id_nopd', $request->id_nopd);
        //         if($data_objek->update(['id_status' => 90025002])){

        //             $objek = $data_objek->first();

        //             $dat_pembatalan = new DatPembatalan;
        //             $dat_pembatalan->id_jenis_pajak = '11';
        //             $dat_pembatalan->id_nopd = $objek->id_nopd;
        //             $dat_pembatalan->id_npwpd = $objek->id_npwpd;
        //             $dat_pembatalan->tgl_pembatalan = date('Y-m-d H:i:s');
        //             $dat_pembatalan->nip_approve = 'eBPHTB';
        //             $dat_pembatalan->jabatan = 'PajakOnline';
        //             $dat_pembatalan->alasan = 'Pembatalan oleh WP/PPAT';
        //             $dat_pembatalan->keterangan = 'PajakOnline';
        //             if ($dat_pembatalan->save()) {
        //                 DB::commit();
        //             } else {
        //                 DB::rollback();
        //             };

        //         }
        //     } else{
        //         DB::rollback();
        //     }

        // session()->flash('success', 'Pengajuan permohonan berhasil dibatalkan!');
        // return redirect('ppat/objekpajak/bphtb');
        \DB::beginTransaction();
        try {
            $bphtb = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB')->where('id_nopd', $request->id_nopd);
            $data_bphtb = $bphtb->first();
            //check sspd sudah terbayar atau belum
            if ($data_bphtb->id_status_sspd == 4) {
                $cek_pembayaran = DB::table('BPHTB_TBL_DAT_PEMBAYARAN')
                                     ->join('VW_M_BAYAR_PAJAK', 'BPHTB_TBL_DAT_PEMBAYARAN.KODE_BAYAR', '=', 'VW_M_BAYAR_PAJAK.KODEBAYAR')
                                     ->where('VW_M_BAYAR_PAJAK.KODE', DB::RAW('TO_CHAR('.$request->id_nopd.')'))
                                     ->first();
                // return json_encode($cek_pembayaran);
                if (!empty($cek_pembayaran)) {
                    return response()->json(array(
                        'status' => 500,
                        'message' => 'Pembayaran sudah dilakukan, silahkan klik tombol cek pembayaran'
                    ));
                }
            }
            if($bphtb->delete()){
                // $tmp_reg_detail = DB::table('TMP_REG_DETAIL')->where('id_nopd', $bphtb->id_nopd);
                // if($tmp_reg_detail->delete()){
                //     DB::table('TMP_REG')->where('id_npwpd', $tmp_reg_detail->id_npwpd)->delete();
                // } else{
                //     DB::rollback();
                // }
                $data_objek = DB::table('BPHTB_TBL_DAT_OBJEK')->where('id_nopd', $request->id_nopd);
                if($data_objek->update(['id_status' => 90025002])){

                    $objek = $data_objek->first();

                    $dat_pembatalan = new DatPembatalan;
                    $dat_pembatalan->id_jenis_pajak = '11';
                    $dat_pembatalan->id_nopd = $objek->id_nopd;
                    $dat_pembatalan->id_npwpd = $objek->id_npwpd;
                    $dat_pembatalan->tgl_pembatalan = date('Y-m-d H:i:s');
                    $dat_pembatalan->nip_approve = 'eBPHTB';
                    $dat_pembatalan->jabatan = 'PajakOnline';
                    $dat_pembatalan->alasan = 'Pembatalan oleh WP/PPAT';
                    $dat_pembatalan->keterangan = 'PajakOnline';
                    // if (
                    $dat_pembatalan->save();
                        // ) {
                    //     DB::commit();
                    // } else {
                    //     DB::rollback();
                    // };

                }
            }
            DB::commit();
            session()->flash('success', 'Pengajuan permohonan berhasil dibatalkan!');
            return response()->json(array(
                'status' => 200,
                'message' => 'Pengajuan permohonan berhasil dibatalkan!'
            ));

        } catch (\Exception $e) {
            //throw $th;
            DB::rollback();
            session()->flash('error', 'Terjadi kesalahan');
            return response()->json(array(
                'status' => 500,
                'message' => 'Terjadi kesalahan'
            ));

        }
        return redirect('ppat/objekpajak/bphtb');
    }

    public function edit_pelayanan(Request $request)
    {

        $user = Auth::User();
        $bphtb = BPHTBNEW::where('id_nopd', $request->id_nopd)->first();
        // dd($request);die;
        $id_jenis_pelayanan = $request->pelayananid;
        if($request->pelayanansubid == 1100101){
            $urut_detail_pelayanan = 1;
        } else{
            $urut_detail_pelayanan = 0;
        }
        $jenis_pajak_id = 11;
        $urut_jns_pelayanan = 1;

        // $dual_s = DB::select('SELECT CORETAX_NG.DAT_PELAYANAN_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];

        // GENERATE NO PELAYANAN
        $nopel = $request->nopel;

        $jenis_pelayanan_detail=RefJenisPelayananDetailCT::where('id_jns_pelayanan_det',$request->pelayanansubid)->first();
        $tgl_perkiraan_selesai=DatPelayanan::getDurasi($request->tgl_pelayanan,$jenis_pajak_id,$request->pelayanansubid);

        $alamat_op =$request->kawasan_object?$request->kawasan_object." ":"";
        $alamat_op .=$request->jalan_objek;
        $alamat_op .=$request->blok_objek?" BLOK/NO ".$request->blok_objek:"";
        $alamat_op .=$request->rt_objek?" RT ".$request->rt_objek." ":"";
        $alamat_op .=$request->rw_objek?" RW ".$request->rw_objek:"";

        $nopd=str_replace("-","",$request->nopd_objek);

        // data pelayanan
        /*
        $pelayanan = array(
            // 'id_pelayanan' => $dual_s->nextid,
            'tgl_perkiraan_selesai' => $tgl_perkiraan_selesai,
            'id_npwpd' => $request->id_npwpd,
            'id_unit' => 61,
            'id_jenis_pajak' => $jenis_pajak_id,
            'id_jenis_pelayanan' => $id_jenis_pelayanan,
            'id_jenis_pelayanan_det' => $request->pelayanansubid,
            'no_pelayanan' => $nopel,
            'nip_petugas' => $user->nik,
            'tgl_pelayanan' => $request->tgl_pelayanan,
            'tgl_surat_permohonan' => $request->tgl_permohonan,
            'no_srt_permohonan' => $request->no_surat,
            'keterangan' => $request->keterangan,
            'catatan_pelayanan' => $request->catatan,
            'nama_pemohon' => $request->nama_subjek,
            'alamat_pemohon' => $request->alamat_subjek,
            'id_kolektif' => $request->jenis_permohonan,
        );

        // data pelayanan detail
        $pelayanan_detail = array(
            'id_npwpd' => $request->id_npwpd,
            'id_unit' => 61,
            // 'id_pelayanan' => $dual_s->nextid,
            'id_jenis_pajak' => $jenis_pajak_id,
            'id_jenis_pelayanan' => $id_jenis_pelayanan,
            'id_jenis_pelayanan_det' => $request->pelayanansubid,
            'no_pelayanan' => $nopel,
            'nip_petugas' => $user->nik,
            'nopd' => $nopd,
            'nopd_new' => $nopd
        );
        */

        try {
            \DB::beginTransaction();
            \DB::connection('coretax')->beginTransaction();
            $DatPel=DatPelayananDetail::where('no_pelayanan', $nopel)->where('id_nopd', $request->id_nopd)->first();

            if($DatPel != null || !empty($DatPel)){
                if($bphtb->id_jenis_objek == 2) {
                    $DatDokSel=DB::connection('coretax')->table('DAT_DOKUMEN')
                    ->join("REF_TEMPLATE_DOKUMEN_PEL", "REF_TEMPLATE_DOKUMEN_PEL.id_jenis_dokumen","=","DAT_DOKUMEN.id_jenis_dokumen")
                    ->where("REF_TEMPLATE_DOKUMEN_PEL.id_jns_pajak","=", 11)
                    ->where("REF_TEMPLATE_DOKUMEN_PEL.urut_pelayanan", "=", 1)
                    ->where("REF_TEMPLATE_DOKUMEN_PEL.urut_detail_pelayanan", "=", 1)
                    ->where('DAT_DOKUMEN.id_nopd', $request->id_nopd)->get()->pluck('id_dokumen');
                } else {
                    $DatDokSel=DB::connection('coretax')->table('DAT_DOKUMEN')
                    ->join("REF_TEMPLATE_DOKUMEN_PEL", "REF_TEMPLATE_DOKUMEN_PEL.id_jenis_dokumen","=","DAT_DOKUMEN.id_jenis_dokumen")
                    ->join("REF_TEMPLATE_DOKUMEN_PEROLEHAN", function($join){
                        $join->on('REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK', '=', 'REF_TEMPLATE_DOKUMEN_PEROLEHAN.ID_JNS_PAJAK');
                        $join->on('REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN', '=', 'REF_TEMPLATE_DOKUMEN_PEROLEHAN.URUT_PELAYANAN');
                        $join->on('REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN', '=', 'REF_TEMPLATE_DOKUMEN_PEROLEHAN.URUT_DETAIL_PELAYANAN');
                        $join->on('REF_TEMPLATE_DOKUMEN_PEL.URUT_DOKUMEN', '=', 'REF_TEMPLATE_DOKUMEN_PEROLEHAN.URUT_DOKUMEN');
                    })
                    ->where("REF_TEMPLATE_DOKUMEN_PEL.id_jns_pajak","=", 11)
                    ->where("REF_TEMPLATE_DOKUMEN_PEL.urut_pelayanan", "=", 1)
                    ->where("REF_TEMPLATE_DOKUMEN_PEL.urut_detail_pelayanan", "=", 0)
                    ->where("REF_TEMPLATE_DOKUMEN_PEROLEHAN.ID_PEROLEHAN", "=", $bphtb->kd_perolehan)
                    ->where('DAT_DOKUMEN.id_nopd', $request->id_nopd)->get()->pluck('id_dokumen');
                }
                $DatDokDel=DB::connection('coretax')->table('DAT_DOKUMEN')->where('id_nopd', $request->id_nopd)->whereIn('id_dokumen', $DatDokSel)->delete();
                $DatPelayananProses=DatPelayananProses::where('id_pelayanan', $DatPel->id_pelayanan)->delete();
                $DatPelayananDetail=DatPelayananDetail::where('id_pelayanan', $DatPel->id_pelayanan)->delete();
                $DatPelayananLampiran=DatPelayananLampiran::where('id_pelayanan', $DatPel->id_pelayanan)->delete();
                $DatPelayanan=DatPelayanan::where('id_pelayanan', $DatPel->id_pelayanan)->delete();
                $DatObjek=DatObjekBphtb::where('id_nopd', $request->id_nopd)->delete();
                \DB::connection('coretax')->commit();
            }// dikondisikan, sory ndra wahahah

            $tmp_reg_detail = TmpRegDetail::where('id_nopd', $request->id_nopd)->where('id_jenis_pelayanan', 11001)->first();
            $tmp_reg = TmpReg::where('id_pelayanan', $tmp_reg_detail->id_pelayanan)->first();

            if($tmp_reg != null || !empty($tmp_reg)) {
                TmpReg::where('id_pelayanan', $tmp_reg_detail->id_pelayanan)
                    ->update([
                        'tgl_pelayanan' => $request->tgl_pelayanan,
                        'tgl_surat_permohonan' => $request->tgl_permohonan,
                        'tgl_perkiraan_selesai' => $tgl_perkiraan_selesai,
                ]);
            }
            /*
            $DatPelayananTmpDel=TmpReg::where('no_pelayanan', $nopel)->delete();
            $DatPelayananTmpdetDel=TmpRegDetail::where('id_nopd', $request->id_nopd)->where('id_jenis_pelayanan', '=', 11001)->delete();

            // DatPelayanan::where('no_pelayanan', $nopel)
            //     ->update([
            //         'status_petugas' => 'Berkas sudah diperbaiki',
            //     ]);

            // $DatPelayanan=DatPelayanan::firstOrCreate($pelayanan);
            $DatPelayananTmp=TmpReg::firstOrCreate($pelayanan);

            //insert ke objek
            // $DatObjek=DatObjek::firstOrCreate($data_objek);
            // if($jenis_pelayanan_detail->urut==1){ //jika urut 1 (BARU)
            //     //subjek BPHTB
            //     if($request->id_jenis_pajak=='11'){
            //         $subjek_bphtb = [
            //             'id_npwpd' => $request->id_npwpd,
            //             'id_nopd' => $request->id_nopd,
            //         ];
            //         DatSubjekBphtb::firstOrCreate($subjek_bphtb);
            //     }
            // }

            // pelayanan detail
            $pelayanan_detail=array_merge($pelayanan_detail,array('id_pelayanan'=>$DatPelayananTmp->id_pelayanan,'id_nopd'=>$request->id_nopd));
            $DatPelayananDetail=TmpRegDetail::firstOrCreate($pelayanan_detail);

            // pelayanan proses
            $ID_JENIS_PELAYANAN_DET=$request->pelayanansubid;
            $ID_PEL=$DatPelayananTmp->id_pelayanan;
            $ID_JENIS_PAJAK=$jenis_pajak_id;
            $ID_JENIS_PELAYANAN=$id_jenis_pelayanan;
            $pelayanan_proses = "INSERT INTO TMP_REG_PROSES (ID_JENIS_PELAYANAN_DET,NIP_PETUGAS,ID_PELAYANAN,ID_JENIS_PAJAK,ID_JENIS_PELAYANAN,URUTAN,NAMA_SOP,DESKRIPSI_SOP,ID_STATUS,MULAI,SELESAI,DURASI,STATUS_AKTIF)
            SELECT $ID_JENIS_PELAYANAN_DET,(CASE WHEN URUTAN=1 THEN '$user->nik' ELSE NULL END) NIP,$ID_PEL,$ID_JENIS_PAJAK,$ID_JENIS_PELAYANAN,URUTAN,NAMA,DESKRIPSI,'90025001',(CASE WHEN URUTAN=1 OR URUTAN=2 THEN SYSDATE ELSE NULL END) MULAI,(CASE WHEN URUTAN=1 THEN SYSDATE ELSE NULL END) SELESAI,(CASE WHEN URUTAN=1 THEN 0 ELSE NULL END) DURASI,(CASE WHEN URUTAN=2 THEN 1 ELSE 0 END) AKTIF
            FROM BPHTB_TBL_REF_TEMPLATE_PELAYANAN WHERE ID_JNS_PELAYANAN_DET=$ID_JENIS_PELAYANAN_DET";
            \DB::statement($pelayanan_proses);
            */

            //pelayanan lampiran
            $folder = $user->nik.'depepe';
            $nik_npwp_kehakiman = $user->nik;
            $jenis_pajak_id = '11';
            $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
            $destination = $pajakonlinefiles.'/'.$folder;
            $id_nopd = $request->id_nopd;
            $tgl_rekam = date('Y-m-d H:i:s');

            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);

            // $dokpel =  DB::connection('coretax')->select('SELECT * FROM REF_TEMPLATE_DOKUMEN_PEL WHERE ID_JNS_PAJAK = 11 AND URUT_PELAYANAN = 1 AND URUT_DETAIL_PELAYANAN = 0');

            if($bphtb->id_jenis_objek == 1) {
                $dokpel = DB::connection('coretax')->select('SELECT  A.id_template_dok_pel,A.ket_optional, A.lampiran_dokumen, A.nm_sub_detail, A.id_jenis_dokumen
                                    FROM    REF_TEMPLATE_DOKUMEN_PEL A
                                            INNER JOIN REF_TEMPLATE_DOKUMEN_PEROLEHAN B
                                                    ON B.ID_JNS_PAJAK = A.ID_JNS_PAJAK
                                                    AND B.URUT_PELAYANAN = A.URUT_PELAYANAN
                                                    AND B.URUT_DETAIL_PELAYANAN = A.URUT_DETAIL_PELAYANAN
                                                    AND B.URUT_DOKUMEN = A.URUT_DOKUMEN
                                    WHERE   A.ID_JNS_PAJAK = 11
                                    AND     A.URUT_PELAYANAN = 1
                                    AND     A.URUT_DETAIL_PELAYANAN = 0
                                    AND     B.ID_PEROLEHAN = ' . $bphtb->kd_perolehan . '
                                    ORDER BY A.URUT_DOKUMEN ASC');
            } else {
                $dokpel =  DB::connection('coretax')->select('SELECT * FROM REF_TEMPLATE_DOKUMEN_PEL WHERE ID_JNS_PAJAK = 11 AND URUT_PELAYANAN = 1 AND URUT_DETAIL_PELAYANAN = 1');
            }

            foreach ($dokpel as $dok) {
                if ($request->hasFile('dokumen'.$dok->id_template_dok_pel)) {
                    $dokumen = $request->file('dokumen'.$dok->id_template_dok_pel);
                    $id_jenis_dokumen = $dok->id_jenis_dokumen;
                    // $path_dokumen = $destination.'/'.$id_jenis_dokumen.'_'.str_replace(' ', '_', $dok->lampiran_dokumen).'_'.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    // $file_name = $id_nopd.'_'.str_replace(' ', '_', $dok->lampiran_dokumen).'_'.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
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
                            $file_name = 'HCP://' . $file_name;
                            $upload = true;
                        }
                        DB::connection('coretax')->insert('INSERT INTO DAT_DOKUMEN
                        (id_nopd, id_jenis_dokumen, path_dokumen, tgl_rekam, file_name) VALUES (?, ?, ?, ?, ?)',
                        [$id_nopd, $id_jenis_dokumen, $path_dokumen, $tgl_rekam, $file_name]);
                    }
                }
            }

            if(isset($upload)) {
                $ins_to_coretax_pengurangan = false;
                if($bphtb->is_pengurangan == 1){
                    $cek_tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd)->where('id_jenis_pelayanan', '=', 11007)->get();
                    $ins_to_coretax_pengurangan = $this->ins_to_coretax_pengurangan($cek_tmp_reg_detail);
                    $ins_to_coretax_pembebasan_103 = true;
                } elseif($bphtb->is_pembebasan == 2){
                    $cek_tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd)->where('id_jenis_pelayanan', '=', 11015)->get();
                    $ins_to_coretax_pembebasan_103 = $this->ins_to_coretax_pembebasan_103($cek_tmp_reg_detail);
                    $ins_to_coretax_pengurangan = true;
                } else{
                    $ins_to_coretax_pengurangan = true;
                    $ins_to_coretax_pembebasan_103 = true;
                }

                $ins_to_coretax = $this->ins_to_coretax($id_nopd);
                if($ins_to_coretax && $ins_to_coretax_pengurangan && $ins_to_coretax_pembebasan_103){
                    $status_sspd = 99;
                    $msg = 'Permohonan telah berhasil ditambahkan!';
                    $msg_icon = 'success';
                } else{
                    $status_sspd = 3;
                    $msg = 'Upload berkas gagal.';
                    $msg_icon = 'error';
                }

                BPHTBNEW::where('id_nopd', $id_nopd)
                    ->update([
                        'id_status_sspd' => $status_sspd,
                        'nik_ppat' => $user->nik,
                        'nama_ppat' => $user->nama,
                        'npwp_ppat' =>  $user->npwp,
                        'nip_petugas' => $user->nik,
                ]);

                \DB::connection('coretax')->commit();
                \DB::commit();
                session()->flash($msg_icon, $msg);
                return redirect('ppat/objekpajak/bphtb');

            } else {
                session()->flash('error', 'Data BPHTB gagal ditambahkan.');
                return redirect('ppat/pelayanan/tambah_bphtb?q='.$id_nopd);
            }

        } catch (Throwable $e) {
            \DB::connection('coretax')->rollback();
            \DB::rollback();
            return redirect('ppat/pelayanan/tambah_bphtb?q='.$id_nopd);
        }

        session()->flash('success', "Permohonan telah berhasil ditambahkan!");
    }

    public function edit_pelayanan_pembebasan(Request $request)
    {
        $user = Auth::User();
        $bphtb = BPHTBNEW::where('id_nopd', $request->id_nopd)->first();
        // GENERATE NO PELAYANAN

        $nopel = $request->nopel;

        $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan_det', $request->id_jenis_pelayanan_det)->first();
        $tgl_perkiraan_selesai = DatPelayanan::getDurasi($request->tgl_pelayanan, $request->id_jenis_pajak, $request->id_jenis_pelayanan_det);
        // if ($request->jenis_permohonan == "14003001") { // jika individu
            $alamat_op = $request->kawasan_object ? $request->kawasan_object . " " : "";
            $alamat_op .= $request->jalan_objek;
            $alamat_op .= $request->blok_objek ? " BLOK/NO " . $request->blok_objek : "";
            $alamat_op .= $request->rt_objek ? " RT " . $request->rt_objek . " " : "";
            $alamat_op .= $request->rw_objek ? " RW " . $request->rw_objek : "";

            $nopd = str_replace("-", "", $request->nopd_objek);

            // data pelayanan
            /*
            $pelayanan = array(
                // 'id_pelayanan' => $request->id_pelayanan,
                'tgl_perkiraan_selesai' => $tgl_perkiraan_selesai,
                'id_npwpd' => $request->id_npwpd,
                'id_unit' => 61,
                'id_jenis_pajak' => $request->id_jenis_pajak,
                'id_jenis_pelayanan' => $request->id_jenis_pelayanan,
                'id_jenis_pelayanan_det' => $request->id_jenis_pelayanan_det,
                'no_pelayanan' => $request->nopel,
                'nip_petugas' => $user->nik,
                'tgl_pelayanan' => $request->tgl_pelayanan,
                'tgl_surat_permohonan' => $request->tgl_permohonan,
                'no_srt_permohonan' => $request->no_surat,
                'keterangan' => $request->keterangan,
                'catatan_pelayanan' => $request->catatan,
                'nama_pemohon' => $request->nama_subjek,
                'alamat_pemohon' => $request->alamat_subjek,
                'id_kolektif' => $request->jenis_permohonan,
            );
            // dd($pelayanan);
            // data pelayanan detail
            $pelayanan_detail = array(
                'id_pelayanan_detail' => $request->id_pelayanan_detail,
                // 'id_pelayanan' => $request->id_pelayanan,
                'id_npwpd' => $request->id_npwpd,
                'id_unit' => 61,
                'id_jenis_pajak' => $request->id_jenis_pajak,
                'id_jenis_pelayanan' => $request->id_jenis_pelayanan,
                'id_jenis_pelayanan_det' => $request->id_jenis_pelayanan_det,
                'no_pelayanan' => $request->nopel,
                'nip_petugas' => $user->nik,
                'nopd' => $nopd,
                'nopd_new' => $nopd,
            );
            */

        // } elseif ($request->jenis_permohonan == "14003002") { // jika kolektif
        //     // data pelayanan
        //     $pelayanan = array(
        //         'id_pelayanan' => $request->id_pelayanan,
        //         'tgl_perkiraan_selesai' => $tgl_perkiraan_selesai,
        //         'id_npwpd' => $request->id_npwpd,
        //         'id_unit' => 61,
        //         'id_jenis_pajak' => $request->id_jenis_pajak,
        //         'id_jenis_pelayanan' => $request->id_jenis_pelayanan,
        //         'id_jenis_pelayanan_det' => $request->id_jenis_pelayanan_det,
        //         'no_pelayanan' => $request->nopel,
        //         'nip_petugas' => $nip_petugas,
        //         'tgl_pelayanan' => $request->tgl_pelayanan,
        //         'tgl_surat_permohonan' => $request->tgl_permohonan,
        //         'no_srt_permohonan' => $request->no_surat,
        //         'keterangan' => $request->keterangan,
        //         'catatan_pelayanan' => $request->catatan,
        //         'nama_pemohon' => $request->nama_kuasa,
        //         'alamat_pemohon' => $request->alamat_kuasa,
        //         'id_kolektif' => $request->jenis_permohonan,
        //     );

        //     // data pelayanan detail
        //     $pelayanan_detail = array(
        //         'id_pelayanan_detail' => $request->id_pelayanan_detail,
        //         'id_pelayanan' => $request->id_pelayanan,
        //         'id_npwpd' => $request->id_npwpd,
        //         'id_unit' => 61,
        //         'id_jenis_pajak' => $request->id_jenis_pajak,
        //         'id_jenis_pelayanan' => $request->id_jenis_pelayanan,
        //         'id_jenis_pelayanan_det' => $request->id_jenis_pelayanan_det,
        //         'no_pelayanan' => $request->nopel,
        //         'nip_petugas' => $user->nik,
        //         'nopd' => str_replace("-", "", $request->nopd),
        //         'nopd_new' => str_replace("-", "", $request->nopd),
        //     );
        // } else {
        //     $pelayanan = array();
        //     $pelayanan_detail = array();
        // }

        try {

            \DB::beginTransaction();
            \DB::connection('coretax')->beginTransaction();

            // $DatPelayananTmp = TmpReg::where('id_pelayanan', $request->id_pelayanan)->update($pelayanan);
            $DatPel=DatPelayananDetail::where('no_pelayanan', $nopel)->where('id_nopd', $request->id_nopd)->first();
            if($DatPel){
                $DatDokSel=DB::connection('coretax')->table('DAT_DOKUMEN')
                ->join("REF_TEMPLATE_DOKUMEN_PEL", "REF_TEMPLATE_DOKUMEN_PEL.id_jenis_dokumen","=","DAT_DOKUMEN.id_jenis_dokumen")
                ->join("REF_TEMPLATE_DOKUMEN_PEROLEHAN", function($join){
                    $join->on('REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK', '=', 'REF_TEMPLATE_DOKUMEN_PEROLEHAN.ID_JNS_PAJAK');
                    $join->on('REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN', '=', 'REF_TEMPLATE_DOKUMEN_PEROLEHAN.URUT_PELAYANAN');
                    $join->on('REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN', '=', 'REF_TEMPLATE_DOKUMEN_PEROLEHAN.URUT_DETAIL_PELAYANAN');
                    $join->on('REF_TEMPLATE_DOKUMEN_PEL.URUT_DOKUMEN', '=', 'REF_TEMPLATE_DOKUMEN_PEROLEHAN.URUT_DOKUMEN');
                })
                ->where("REF_TEMPLATE_DOKUMEN_PEL.id_jns_pajak","=", 11)
                ->where("REF_TEMPLATE_DOKUMEN_PEL.urut_pelayanan", "=", 18)
                ->where("REF_TEMPLATE_DOKUMEN_PEROLEHAN.ID_PEROLEHAN", "=", $bphtb->kd_perolehan)
                ->where('DAT_DOKUMEN.id_nopd', $request->id_nopd)->get()->pluck('id_dokumen');
                $DatDokDel=DB::connection('coretax')->table('DAT_DOKUMEN')->where('id_nopd', $request->id_nopd)->whereIn('id_dokumen', $DatDokSel)->delete();
                $DatPelayananProses=DatPelayananProses::where('id_pelayanan', $DatPel->id_pelayanan)->delete();
                $DatPelayananDetail=DatPelayananDetail::where('id_pelayanan', $DatPel->id_pelayanan)->delete();
                $DatPelayananLampiran=DatPelayananLampiran::where('id_pelayanan', $DatPel->id_pelayanan)->delete();
                $DatPelayanan=DatPelayanan::where('id_pelayanan', $DatPel->id_pelayanan)->delete();
                $DatObjek=DatObjekBphtb::where('id_nopd', $request->id_nopd)->delete();
            }

            $tmp_reg_detail = TmpRegDetail::where('id_nopd', $request->id_nopd)->where('id_jenis_pelayanan', 11018)->first();
            $tmp_reg = TmpReg::where('id_pelayanan', $tmp_reg_detail->id_pelayanan)->first();

            if($tmp_reg != null || !empty($tmp_reg)) {
                TmpReg::where('id_pelayanan', $tmp_reg_detail->id_pelayanan)
                    ->update([
                        'tgl_pelayanan' => $request->tgl_pelayanan,
                        'tgl_surat_permohonan' => $request->tgl_permohonan,
                ]);
            }
            /*
            $DatPelayananTmpDel=TmpReg::where('no_pelayanan', $nopel)->delete();
            $DatSubjekTmpDel=DatSubjekBphtb::where('id_nopd', $request->id_nopd)->delete();
            $DatPelayananTmpdetDel=TmpRegDetail::where('id_nopd', $request->id_nopd)->delete();

            // DatPelayanan::where('no_pelayanan', $nopel)
            //     ->update([
            //         'status_petugas' => 'Berkas sudah diperbaiki',
            //     ]);

            $DatPelayananTmp=TmpReg::firstOrCreate($pelayanan);
            */

            // if ($request->jenis_permohonan == "14003001") { //individu
                // if ($jenis_pelayanan_detail->urut == 1) { //jika urut 1 (BARU)
                    //subjek BPHTB
                    if ($request->id_jenis_pajak == '11') {
                        $subjek_bphtb = [
                            'id_npwpd' => $request->id_npwpd,
                            'id_nopd' => $request->id_nopd,
                        ];
                        DatSubjekBphtb::firstOrCreate($subjek_bphtb);
                    }
                // }

                // pelayanan detail
                // $pelayanan_detail = array_merge($pelayanan_detail, array('id_pelayanan' => $request->id_pelayanan, 'id_nopd' => $request->id_nopd));
                // $DatPelayananDetail = TmpRegDetail::where('id_pelayanan_detail', $request->id_pelayanan_detail)->update($pelayanan_detail);

                /*
                $pelayanan_detail=array_merge($pelayanan_detail,array('id_pelayanan'=>$DatPelayananTmp->id_pelayanan,'id_nopd'=>$request->id_nopd));
                $DatPelayananDetail=TmpRegDetail::firstOrCreate($pelayanan_detail);

                // pelayanan proses
                $ID_JENIS_PELAYANAN_DET = $request->id_jenis_pelayanan_det;
                $ID_PEL = $DatPelayananTmp->id_pelayanan;
                $ID_JENIS_PAJAK = $request->id_jenis_pajak;
                $ID_JENIS_PELAYANAN = $request->id_jenis_pelayanan;
                $pelayanan_proses = "INSERT INTO TMP_REG_PROSES (ID_JENIS_PELAYANAN_DET,NIP_PETUGAS,ID_PELAYANAN,ID_JENIS_PAJAK,ID_JENIS_PELAYANAN,URUTAN,NAMA_SOP,DESKRIPSI_SOP,ID_STATUS,MULAI,SELESAI,DURASI,STATUS_AKTIF)
                SELECT $ID_JENIS_PELAYANAN_DET,(CASE WHEN URUTAN=1 THEN '$user->nik' ELSE NULL END) NIP,$ID_PEL,$ID_JENIS_PAJAK,$ID_JENIS_PELAYANAN,URUTAN,NAMA,DESKRIPSI,'90025001',(CASE WHEN URUTAN=1 OR URUTAN=2 THEN SYSDATE ELSE NULL END) MULAI,(CASE WHEN URUTAN=1 THEN SYSDATE ELSE NULL END) SELESAI,(CASE WHEN URUTAN=1 THEN 0 ELSE NULL END) DURASI,(CASE WHEN URUTAN=2 THEN 1 ELSE 0 END) AKTIF
                FROM BPHTB_TBL_REF_TEMPLATE_PELAYANAN WHERE ID_JNS_PELAYANAN_DET=$ID_JENIS_PELAYANAN_DET";
                \DB::statement($pelayanan_proses);
                */

            // } else if ($this->jenis_permohonan == "14003002") { //kolektif

            // }

            BPHTBNEW::where('id_nopd', $request->id_nopd)
                ->update([
                    'nik_ppat' => $user->nik,
                    'nama_ppat' => $user->nama,
                    'npwp_ppat' =>  $user->npwp,
                    'nip_petugas' => $user->nik,
            ]);

            \DB::connection('coretax')->commit();
            \DB::commit();
        } catch (Throwable $e) {
            \DB::rollback();
            return Redirect::to('ppat/pelayanan/edit_bphtb?q=' . $request->id_nopd);
        }
        return Redirect::to('ppat/pelayanan/pengenaan?type=edit&q=' . $request->id_nopd);
    }

    public function edit_pelayanan_pengurangan(Request $request)
    {
        $user = Auth::User();
        $bphtb = BPHTBNEW::where('id_nopd', $request->id_nopd)->first();
        // dd($request);die;
        $id_jenis_pelayanan = $request->pelayananid;
        if($request->pelayanansubid == 1100101){
            $urut_detail_pelayanan = 1;
        } else{
            $urut_detail_pelayanan = 0;
        }
        $jenis_pajak_id = 11;
        $urut_jns_pelayanan = 1;
        // $dual_s = DB::select('SELECT CORETAX_NG.DAT_PELAYANAN_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];
        // GENERATE NO PELAYANAN
        $nopel = $request->nopel;
        $jenis_pelayanan_detail=RefJenisPelayananDetailCT::where('id_jns_pelayanan_det',$request->pelayanansubid)->first();
        $tgl_perkiraan_selesai=DatPelayanan::getDurasi($request->tgl_pelayanan,$jenis_pajak_id,$request->pelayanansubid);

        $alamat_op =$request->kawasan_object?$request->kawasan_object." ":"";
        $alamat_op .=$request->jalan_objek;
        $alamat_op .=$request->blok_objek?" BLOK/NO ".$request->blok_objek:"";
        $alamat_op .=$request->rt_objek?" RT ".$request->rt_objek." ":"";
        $alamat_op .=$request->rw_objek?" RW ".$request->rw_objek:"";
        $nopd=str_replace("-","",$request->nopd_objek);
        // data pelayanan
        /*
        $pelayanan = array(
            // 'id_pelayanan' => $dual_s->nextid,
            'tgl_perkiraan_selesai' => $tgl_perkiraan_selesai,
            'id_npwpd' => $request->id_npwpd,
            'id_unit' => 61,
            'id_jenis_pajak' => $jenis_pajak_id,
            'id_jenis_pelayanan' => $id_jenis_pelayanan,
            'id_jenis_pelayanan_det' => $request->pelayanansubid,
            'no_pelayanan' => $nopel,
            'nip_petugas' => $bphtb->nik_ppat,
            'tgl_pelayanan' => $request->tgl_pelayanan,
            'tgl_surat_permohonan' => $request->tgl_permohonan,
            'no_srt_permohonan' => $request->no_surat,
            'keterangan' => $request->keterangan,
            'catatan_pelayanan' => $request->catatan,
            'nama_pemohon' => $request->nama_subjek,
            'alamat_pemohon' => $request->alamat_subjek,
            'id_kolektif' => $request->jenis_permohonan,
        );
        // data pelayanan detail
        $pelayanan_detail = array(
            'id_npwpd' => $request->id_npwpd,
            'id_unit' => 61,
            // 'id_pelayanan' => $dual_s->nextid,
            'id_jenis_pajak' => $jenis_pajak_id,
            'id_jenis_pelayanan' => $id_jenis_pelayanan,
            'id_jenis_pelayanan_det' => $request->pelayanansubid,
            'no_pelayanan' => $nopel,
            'nip_petugas' => $bphtb->nik_ppat,
            'nopd' => $nopd,
            'nopd_new' => $nopd
        );
        */
        try {
            \DB::beginTransaction();
            \DB::connection('coretax')->beginTransaction();
            $DatPel=DatPelayananDetail::where('no_pelayanan', $nopel)->where('id_nopd', $request->id_nopd)->first();
            if($DatPel){
                $DatDokSel=DB::connection('coretax')->table('DAT_DOKUMEN')
                    ->join("REF_TEMPLATE_DOKUMEN_PEL", "REF_TEMPLATE_DOKUMEN_PEL.id_jenis_dokumen","=","DAT_DOKUMEN.id_jenis_dokumen")
                    ->where("REF_TEMPLATE_DOKUMEN_PEL.id_jns_pajak","=", 11)
                    ->where("REF_TEMPLATE_DOKUMEN_PEL.urut_pelayanan", "=", 7)
                    ->where('DAT_DOKUMEN.id_nopd', $request->id_nopd)->get()->pluck('id_dokumen');
                $DatDokDel=DB::connection('coretax')->table('DAT_DOKUMEN')->where('id_nopd', $request->id_nopd)->whereIn('id_dokumen', $DatDokSel)->delete();
                $DatPelayananProses=DatPelayananProses::where('id_pelayanan', $DatPel->id_pelayanan)->delete();
                $DatPelayananDetail=DatPelayananDetail::where('id_pelayanan', $DatPel->id_pelayanan)->delete();
                $DatPelayananLampiran=DatPelayananLampiran::where('id_pelayanan', $DatPel->id_pelayanan)->delete();
                $DatPelayanan=DatPelayanan::where('id_pelayanan', $DatPel->id_pelayanan)->delete();
                $DatObjek=DatObjekBphtb::where('id_nopd', $request->id_nopd)->delete();
                $DatPengurangan=DatPengurangan::where('id_nopd', $request->id_nopd)->delete();
            }

            $tmp_reg_detail = TmpRegDetail::where('id_nopd', $request->id_nopd)->where('id_jenis_pelayanan', 11007)->first();
            $tmp_reg = TmpReg::where('id_pelayanan', $tmp_reg_detail->id_pelayanan)->first();

            if($tmp_reg != null || !empty($tmp_reg)) {
                TmpReg::where('id_pelayanan', $tmp_reg_detail->id_pelayanan)
                    ->update([
                        'tgl_pelayanan' => $request->tgl_pelayanan,
                        'tgl_surat_permohonan' => $request->tgl_permohonan,
                ]);
            }
            /*
            $DatPelayananTmpDel=TmpReg::where('no_pelayanan', $nopel)->delete();
            $DatSubjekTmpDel=DatSubjekBphtb::where('id_nopd', $request->id_nopd)->delete();
            $DatPelayananTmpdetDel=TmpRegDetail::where('id_nopd', $request->id_nopd)->where('id_jenis_pelayanan', '=', 11007)->delete();

            // DatPelayanan::where('no_pelayanan', $nopel)
            //     ->update([
            //         'status_petugas' => 'Berkas sudah diperbaiki',
            //     ]);

            // $DatPelayanan=DatPelayanan::firstOrCreate($pelayanan);
            $DatPelayananTmp=TmpReg::firstOrCreate($pelayanan);
            */
            //insert ke objek
            // $DatObjek=DatObjek::firstOrCreate($data_objek);
            if($jenis_pelayanan_detail->urut==1){ //jika urut 1 (BARU)
                //subjek BPHTB
                if($request->id_jenis_pajak=='11'){
                    $subjek_bphtb = [
                        'id_npwpd' => $request->id_npwpd,
                        'id_nopd' => $request->id_nopd,
                    ];
                    DatSubjekBphtb::firstOrCreate($subjek_bphtb);
                }
            }
            // pelayanan detail
            /*
            $pelayanan_detail=array_merge($pelayanan_detail,array('id_pelayanan'=>$DatPelayananTmp->id_pelayanan,'id_nopd'=>$request->id_nopd));
            $DatPelayananDetail=TmpRegDetail::firstOrCreate($pelayanan_detail);
            // pelayanan proses
            $ID_JENIS_PELAYANAN_DET=$request->pelayanansubid;
            $ID_PEL=$DatPelayananTmp->id_pelayanan;
            $ID_JENIS_PAJAK=$jenis_pajak_id;
            $ID_JENIS_PELAYANAN=$id_jenis_pelayanan;
            $pelayanan_proses = "INSERT INTO TMP_REG_PROSES (ID_JENIS_PELAYANAN_DET,NIP_PETUGAS,ID_PELAYANAN,ID_JENIS_PAJAK,ID_JENIS_PELAYANAN,URUTAN,NAMA_SOP,DESKRIPSI_SOP,ID_STATUS,MULAI,SELESAI,DURASI,STATUS_AKTIF)
            SELECT $ID_JENIS_PELAYANAN_DET,(CASE WHEN URUTAN=1 THEN '$user->nik' ELSE NULL END) NIP,$ID_PEL,$ID_JENIS_PAJAK,$ID_JENIS_PELAYANAN,URUTAN,NAMA,DESKRIPSI,'90025001',(CASE WHEN URUTAN=1 OR URUTAN=2 THEN SYSDATE ELSE NULL END) MULAI,(CASE WHEN URUTAN=1 THEN SYSDATE ELSE NULL END) SELESAI,(CASE WHEN URUTAN=1 THEN 0 ELSE NULL END) DURASI,(CASE WHEN URUTAN=2 THEN 1 ELSE 0 END) AKTIF
            FROM BPHTB_TBL_REF_TEMPLATE_PELAYANAN WHERE ID_JNS_PELAYANAN_DET=$ID_JENIS_PELAYANAN_DET";
            \DB::statement($pelayanan_proses);
            */
            //pelayanan lampiran
            $folder = $bphtb->nik_ppat.'depepe';
            $nik_npwp_kehakiman = $bphtb->nik_ppat;
            $jenis_pajak_id = '11';
            $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
            // $destination = $pajakonlinefiles.'/development/pajakonline/'.$folder;
            $destination = $pajakonlinefiles.'/'.$folder;
            $id_nopd = $request->id_nopd;
            $tgl_rekam = date('Y-m-d H:i:s');
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);
            $dokpel =  DB::connection('coretax')->select('SELECT * FROM REF_TEMPLATE_DOKUMEN_PEL WHERE ID_JNS_PAJAK = 11 AND URUT_PELAYANAN = 7');

            foreach ($dokpel as $dok) {
            // foreach (dokumen_uploads_coretax() as $dok) {
                // dd($dok);
                if ($request->hasFile('dokumen'.$dok->id_template_dok_pel)) {
                    $dokumen = $request->file('dokumen'.$dok->id_template_dok_pel);
                    $id_jenis_dokumen = $dok->id_jenis_dokumen;
                    // $path_dokumen = $destination.'/'.$id_jenis_dokumen.'_'.str_replace(' ', '_', $dok->lampiran_dokumen).'_'.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    // $file_name = $id_nopd.'_'.str_replace(' ', '_', $dok->lampiran_dokumen).'_'.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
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
                            $file_name = 'HCP://' . $file_name;
                            $upload = true;
                        }
                        DB::connection('coretax')->insert('INSERT INTO DAT_DOKUMEN
                        (id_nopd, id_jenis_dokumen, path_dokumen, tgl_rekam, file_name) VALUES (?, ?, ?, ?, ?)',
                        [$id_nopd, $id_jenis_dokumen, $path_dokumen, $tgl_rekam, $file_name]);
                    }
                }
            }
            if(isset($upload)) {
                BPHTBNEW::where('id_nopd', $id_nopd)
                    ->update([
                        'id_status_sspd' => 90,
                        'nik_ppat' => $user->nik,
                        'nama_ppat' => $user->nama,
                        'npwp_ppat' =>  $user->npwp,
                        'nip_petugas' => $user->nik,
                ]);
                \DB::connection('coretax')->commit();
                \DB::commit();
                // $cek_tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd)->where('id_jenis_pelayanan', '=', 11007)->get();
                // $ins_to_coretax_pengurangan = $this->ins_to_coretax_pengurangan($cek_tmp_reg_detail);
                // if($ins_to_coretax_pengurangan){
                //     $status_sspd = 99;
                //     $msg = 'Permohonan telah berhasil ditambahkan!';
                //     $msg_icon = 'success';
                // } else{
                //     $status_sspd = 3;
                //     $msg = 'Upload berkas gagal.';
                //     $msg_icon = 'error';
                // }

                // BPHTBNEW::where('id_nopd', $id_nopd)
                //     ->update([
                //         'id_status_sspd' => $status_sspd,
                // ]);
                // \DB::commit();

                // session()->flash($msg_icon, $msg);
                session()->flash('success', "Permohonan telah berhasil ditambahkan!");
                return Redirect::to('ppat/pelayanan/edit_bphtb?q=' . $request->id_nopd);
                // return redirect('wp/objekpajak/bphtbnew');
            } else {
                session()->flash('error', 'Data BPHTB gagal ditambahkan.');
                return redirect('ppat/pelayanan/tambah_bphtb?q='.$id_nopd);
            }
        } catch (Throwable $e) {
            \DB::rollback();
            return redirect('ppat/pelayanan/tambah_bphtb?q='.$id_nopd);
        }
        session()->flash('success', "Permohonan telah berhasil ditambahkan!");
    }

    public function edit_pelayanan_pembebasan_103(Request $request)
    {
        $user = Auth::User();
        $bphtb = BPHTBNEW::where('id_nopd', $request->id_nopd)->first();
        // dd($request);die;
        $id_jenis_pelayanan = $request->pelayananid;
        if($request->pelayanansubid == 1100101){
            $urut_detail_pelayanan = 1;
        } else{
            $urut_detail_pelayanan = 0;
        }
        $jenis_pajak_id = 11;
        $urut_jns_pelayanan = 1;
        // $dual_s = DB::select('SELECT CORETAX_NG.DAT_PELAYANAN_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];
        // GENERATE NO PELAYANAN
        $nopel = $request->nopel;
        $jenis_pelayanan_detail=RefJenisPelayananDetailCT::where('id_jns_pelayanan_det',$request->pelayanansubid)->first();
        $tgl_perkiraan_selesai=DatPelayanan::getDurasi($request->tgl_pelayanan,$jenis_pajak_id,$request->pelayanansubid);

        $alamat_op =$request->kawasan_object?$request->kawasan_object." ":"";
        $alamat_op .=$request->jalan_objek;
        $alamat_op .=$request->blok_objek?" BLOK/NO ".$request->blok_objek:"";
        $alamat_op .=$request->rt_objek?" RT ".$request->rt_objek." ":"";
        $alamat_op .=$request->rw_objek?" RW ".$request->rw_objek:"";
        $nopd=str_replace("-","",$request->nopd_objek);
        // data pelayanan
        /*
        $pelayanan = array(
            // 'id_pelayanan' => $dual_s->nextid,
            'tgl_perkiraan_selesai' => $tgl_perkiraan_selesai,
            'id_npwpd' => $request->id_npwpd,
            'id_unit' => 61,
            'id_jenis_pajak' => $jenis_pajak_id,
            'id_jenis_pelayanan' => $id_jenis_pelayanan,
            'id_jenis_pelayanan_det' => $request->pelayanansubid,
            'no_pelayanan' => $nopel,
            'nip_petugas' => $bphtb->nik_ppat,
            'tgl_pelayanan' => $request->tgl_pelayanan,
            'tgl_surat_permohonan' => $request->tgl_permohonan,
            'no_srt_permohonan' => $request->no_surat,
            'keterangan' => $request->keterangan,
            'catatan_pelayanan' => $request->catatan,
            'nama_pemohon' => $request->nama_subjek,
            'alamat_pemohon' => $request->alamat_subjek,
            'id_kolektif' => $request->jenis_permohonan,
        );
        // data pelayanan detail
        $pelayanan_detail = array(
            'id_npwpd' => $request->id_npwpd,
            'id_unit' => 61,
            // 'id_pelayanan' => $dual_s->nextid,
            'id_jenis_pajak' => $jenis_pajak_id,
            'id_jenis_pelayanan' => $id_jenis_pelayanan,
            'id_jenis_pelayanan_det' => $request->pelayanansubid,
            'no_pelayanan' => $nopel,
            'nip_petugas' => $bphtb->nik_ppat,
            'nopd' => $nopd,
            'nopd_new' => $nopd
        );
        */
        try {
            \DB::beginTransaction();
            \DB::connection('coretax')->beginTransaction();

            $DatPel=DatPelayananDetail::where('no_pelayanan', $nopel)->where('id_nopd', $request->id_nopd)->first();

            if($DatPel != null || !empty($DatPel)){
                $DatDokSel=DB::connection('coretax')->table('DAT_DOKUMEN')
                    ->join("REF_TEMPLATE_DOKUMEN_PEL", "REF_TEMPLATE_DOKUMEN_PEL.id_jenis_dokumen","=","DAT_DOKUMEN.id_jenis_dokumen")
                    ->where("REF_TEMPLATE_DOKUMEN_PEL.id_jns_pajak","=", 11)
                    ->where("REF_TEMPLATE_DOKUMEN_PEL.urut_pelayanan", "=", 15)
                    ->where('DAT_DOKUMEN.id_nopd', $request->id_nopd)->get()->pluck('id_dokumen');
                $DatDokDel=DB::connection('coretax')->table('DAT_DOKUMEN')->where('id_nopd', $request->id_nopd)->whereIn('id_dokumen', $DatDokSel)->delete();
                $DatPelayananProses=DatPelayananProses::where('id_pelayanan', $DatPel->id_pelayanan)->delete();
                $DatPelayananDetail=DatPelayananDetail::where('id_pelayanan', $DatPel->id_pelayanan)->delete();
                $DatPelayananLampiran=DatPelayananLampiran::where('id_pelayanan', $DatPel->id_pelayanan)->delete();
                $DatPelayanan=DatPelayanan::where('id_pelayanan', $DatPel->id_pelayanan)->delete();
                $DatObjek=DatObjekBphtb::where('id_nopd', $request->id_nopd)->delete();
                $DatPembebasan=DatPembebasan::where('id_nopd', $request->id_nopd)->delete();
                $DatPembebasanBphtb=DatPembebasanBphtb::where('id_pelayanan', $DatPel->id_pelayanan)->delete();
                \DB::connection('coretax')->commit();
            }

            $tmp_reg_detail = TmpRegDetail::where('id_nopd', $request->id_nopd)->where('id_jenis_pelayanan', 11015)->first();
            $tmp_reg = TmpReg::where('id_pelayanan', $tmp_reg_detail->id_pelayanan)->first();

            if($tmp_reg != null || !empty($tmp_reg)) {
                TmpReg::where('id_pelayanan', $tmp_reg_detail->id_pelayanan)
                    ->update([
                        'tgl_pelayanan' => $request->tgl_pelayanan,
                        'tgl_surat_permohonan' => $request->tgl_permohonan,
                ]);
            }
            /*
            $DatPelayananTmpDel=TmpReg::where('no_pelayanan', $nopel)->delete();
            $DatSubjekTmpDel=DatSubjekBphtb::where('id_nopd', $request->id_nopd)->delete();
            $DatPelayananTmpdetDel=TmpRegDetail::where('id_nopd', $request->id_nopd)->where('id_jenis_pelayanan', '=', 11015)->delete();

            // $DatPelayanan=DatPelayanan::firstOrCreate($pelayanan);
            $DatPelayananTmp=TmpReg::firstOrCreate($pelayanan);
            */
            //insert ke objek
            // $DatObjek=DatObjek::firstOrCreate($data_objek);
            // if($jenis_pelayanan_detail->urut==1){ //jika urut 1 (BARU)
                //subjek BPHTB
                // if($request->id_jenis_pajak=='11'){
                    $subjek_bphtb = [
                        'id_npwpd' => $request->id_npwpd,
                        'id_nopd' => $request->id_nopd,
                    ];
                    DatSubjekBphtb::firstOrCreate($subjek_bphtb);
            //     }
            // }
            // pelayanan detail
            /*
            $pelayanan_detail=array_merge($pelayanan_detail,array('id_pelayanan'=>$DatPelayananTmp->id_pelayanan,'id_nopd'=>$request->id_nopd));
            $DatPelayananDetail=TmpRegDetail::firstOrCreate($pelayanan_detail);
            // pelayanan proses
            $ID_JENIS_PELAYANAN_DET=$request->pelayanansubid;
            $ID_PEL=$DatPelayananTmp->id_pelayanan;
            $ID_JENIS_PAJAK=$jenis_pajak_id;
            $ID_JENIS_PELAYANAN=$id_jenis_pelayanan;
            $pelayanan_proses = "INSERT INTO TMP_REG_PROSES (ID_JENIS_PELAYANAN_DET,NIP_PETUGAS,ID_PELAYANAN,ID_JENIS_PAJAK,ID_JENIS_PELAYANAN,URUTAN,NAMA_SOP,DESKRIPSI_SOP,ID_STATUS,MULAI,SELESAI,DURASI,STATUS_AKTIF)
            SELECT $ID_JENIS_PELAYANAN_DET,(CASE WHEN URUTAN=1 THEN '$user->nik' ELSE NULL END) NIP,$ID_PEL,$ID_JENIS_PAJAK,$ID_JENIS_PELAYANAN,URUTAN,NAMA,DESKRIPSI,'90025001',(CASE WHEN URUTAN=1 OR URUTAN=2 THEN SYSDATE ELSE NULL END) MULAI,(CASE WHEN URUTAN=1 THEN SYSDATE ELSE NULL END) SELESAI,(CASE WHEN URUTAN=1 THEN 0 ELSE NULL END) DURASI,(CASE WHEN URUTAN=2 THEN 1 ELSE 0 END) AKTIF
            FROM BPHTB_TBL_REF_TEMPLATE_PELAYANAN WHERE ID_JNS_PELAYANAN_DET=$ID_JENIS_PELAYANAN_DET";
            \DB::statement($pelayanan_proses);
            */
            //pelayanan lampiran
            $folder = $bphtb->nik_ppat.'depepe';
            $nik_npwp_kehakiman = $bphtb->nik_ppat;
            $jenis_pajak_id = '11';
            $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
            // $destination = $pajakonlinefiles.'/development/pajakonline/'.$folder;
            $destination = $pajakonlinefiles.'/'.$folder;
            $id_nopd = $request->id_nopd;
            $tgl_rekam = date('Y-m-d H:i:s');
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);

            $dokpel =  DB::connection('coretax')->select('SELECT * FROM REF_TEMPLATE_DOKUMEN_PEL WHERE ID_JNS_PAJAK = 11 AND URUT_PELAYANAN = 15');

            foreach ($dokpel as $dok) {
            // foreach (dokumen_uploads_coretax() as $dok) {
                // dd($dok);
                if ($request->hasFile('dokumen'.$dok->id_template_dok_pel)) {
                    $dokumen = $request->file('dokumen'.$dok->id_template_dok_pel);
                    $id_jenis_dokumen = $dok->id_jenis_dokumen;
                    // $path_dokumen = $destination.'/'.$id_jenis_dokumen.'_'.str_replace(' ', '_', $dok->lampiran_dokumen).'_'.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                    // $file_name = $id_nopd.'_'.str_replace(' ', '_', $dok->lampiran_dokumen).'_'.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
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
                            $file_name = 'HCP://' . $file_name;
                            $upload = true;
                        }
                        DB::connection('coretax')->insert('INSERT INTO DAT_DOKUMEN
                        (id_nopd, id_jenis_dokumen, path_dokumen, tgl_rekam, file_name) VALUES (?, ?, ?, ?, ?)',
                        [$id_nopd, $id_jenis_dokumen, $path_dokumen, $tgl_rekam, $file_name]);
                    }
                }
            }
            if(isset($upload)) {
                BPHTBNEW::where('id_nopd', $id_nopd)
                    ->update([
                        'id_status_sspd' => 90,
                        'nik_ppat' => $user->nik,
                        'nama_ppat' => $user->nama,
                        'npwp_ppat' =>  $user->npwp,
                        'nip_petugas' => $user->nik,
                ]);
                \DB::connection('coretax')->commit();
                \DB::commit();
                // $cek_tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd)->where('id_jenis_pelayanan', '=', 11007)->get();
                // $ins_to_coretax_pengurangan = $this->ins_to_coretax_pengurangan($cek_tmp_reg_detail);
                // if($ins_to_coretax_pengurangan){
                //     $status_sspd = 99;
                //     $msg = 'Permohonan telah berhasil ditambahkan!';
                //     $msg_icon = 'success';
                // } else{
                //     $status_sspd = 3;
                //     $msg = 'Upload berkas gagal.';
                //     $msg_icon = 'error';
                // }

                // BPHTBNEW::where('id_nopd', $id_nopd)
                //     ->update([
                //         'id_status_sspd' => $status_sspd,
                // ]);
                // \DB::commit();

                // session()->flash($msg_icon, $msg);
                session()->flash('success', "Permohonan telah berhasil ditambahkan!");
                return Redirect::to('ppat/pelayanan/edit_bphtb?q=' . $request->id_nopd);
                // return redirect('wp/objekpajak/bphtbnew');
            } else {
                session()->flash('error', 'Data BPHTB gagal ditambahkan.');
                return redirect('ppat/pelayanan/tambah_bphtb?q='.$id_nopd);
            }
        } catch (Throwable $e) {
            \DB::connection('coretax')->rollback();
            \DB::rollback();
            return redirect('ppat/pelayanan/tambah_bphtb?q='.$id_nopd);
        }
        session()->flash('success', "Permohonan telah berhasil ditambahkan!");
    }

    public function get_list_dokumen_coretax(Request $request) {
        $urut_pelayanan = $request->pelayanan;
        $urut_pelayanan_detail = $request->detail;

        if($urut_pelayanan == 1 && $urut_pelayanan_detail == 0) {
            $id_nopd = $request->id;
            $kd_perolehan = BPHTBNEW::where('id_nopd', $id_nopd)->select('kd_perolehan')->first();
            $dokpel = DB::select('SELECT  A.id_template_dok_pel,A.ket_optional, A.lampiran_dokumen, A.nm_sub_detail
                                    FROM    BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL A
                                            INNER JOIN BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEROLEHAN B
                                                    ON B.ID_JNS_PAJAK = A.ID_JNS_PAJAK
                                                    AND B.URUT_PELAYANAN = A.URUT_PELAYANAN
                                                    AND B.URUT_DETAIL_PELAYANAN = A.URUT_DETAIL_PELAYANAN
                                                    AND B.URUT_DOKUMEN = A.URUT_DOKUMEN
                                    WHERE   A.ID_JNS_PAJAK = 11
                                    AND     A.URUT_PELAYANAN = '. $urut_pelayanan . '
                                    AND     A.URUT_DETAIL_PELAYANAN = ' . $urut_pelayanan_detail . '
                                    AND     B.ID_PEROLEHAN = ' . $kd_perolehan->kd_perolehan . '
                                    ORDER BY A.URUT_DOKUMEN ASC');
        } else {
            $dokpel =  DB::select('SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL WHERE ID_JNS_PAJAK = 11 AND URUT_PELAYANAN = ' . $urut_pelayanan . ' AND URUT_DETAIL_PELAYANAN = ' . $urut_pelayanan_detail);
        }

        $html = '';
        foreach ($dokpel as $dokumen) {
            $required = $dokumen->ket_optional == '1' ? 'required = "required"' : '';
            $required_span = $dokumen->ket_optional == '1' ? '<span class="col-red">*</span>' : '';
            $html .= '<div class="row clearfix">
                            <div class="col-xs-12">
                                <div style="width: 100px; float: left; margin-right: 15px;">
                                    <img src="" class="img-responsive thumbnail" id="dokumen_photo'.$dokumen->id_template_dok_pel.'" style="width: 100px; cursor: pointer;" onclick="upload_dokumen('.$dokumen->id_template_dok_pel.');">
                                    <input type="file" name="dokumen'.$dokumen->id_template_dok_pel.'" id="dokumen'.$dokumen->id_template_dok_pel.'"
                                    style="display: none;" accept="image/*;capture=camera" '.$required.' />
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

    public function create_bayar_dummy($id_nopd)
    {
        $user = Auth::user();
        $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                           ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                           ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $id_nopd)->first();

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
            $pembayaran->jml_yg_dibayar = $bphtb->bphtb_harus_dibayar_sspd;
            $pembayaran->jml_pokok = $bphtb->bphtb_harus_dibayar_sspd;
            $pembayaran->jml_sanksi = 0;
            $pembayaran->jml_denda = 0;
            $pembayaran->jml_bunga = 0;
            $pembayaran->nip_petugas = $user->nik;
            $pembayaran->kode_bayar = $kodebayar->kodebayar;
            $pembayaran->save();

            return $pembayaran;
        } else {
            session()->flash('error', 'Pembayaran BPHTB Gagal.');
            return Redirect::to('ppat/objekpajak/bphtb');
        }

    }

    public function cetak_sspd_bphtb(Request $request)
    {
        $id_nopd = $request->query->get('q');

        $datobj = DatObjekBphtb::where('id_nopd', $id_nopd)->select('id_pelayanan')->orderby('id_pelayanan', 'ASC')->first();
        // $datobj = DB::table('CORETAX_NG.DAT_OBJEK_BPHTB')->where('id_nopd', $id_nopd)->select('id_pelayanan')->first();
        $datpel = DatPelayananProses::where('id_pelayanan', $datobj->id_pelayanan)->select('id_pelayanan_proses')->latest('urutan')->first();
        $datdok = DokumenPendukungCoreTax::whereRaw("id_pelayanan_proses=$datpel->id_pelayanan_proses AND ID_JENIS_DOKUMEN= '90035146'")->orderBy('id_dokumen', 'DESC')->first();

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.coretax.api_url'),
            'username' => config('bprd.hcp.coretax.api_username'),
            'password' => config('bprd.hcp.coretax.api_password'),
            'path' => config('bprd.hcp.coretax.api_path'),
            'auth' => config('bprd.hcp.coretax.api_auth')
        ]);

        $hcpShow = $hcp->showFile($datdok->file_name,$datdok->path_dokumen);

        if (is_array($hcpShow)) {
            session()->flash('error', 'Gagal Cetak SSPD BPHTB.');
            return $hcpShow;
        } else {

            return $hcpShow;
        }
    }

    public function cetak_sspd_bphtb_unverified($id_nopd)
    {
        // $id_nopd = $request->query->get('q');

        $datobj = DatObjekBphtb::where('id_nopd', $id_nopd)->select('id_pelayanan')->latest('tgl_rekam')->first();
        // $datobj = DB::table('CORETAX_NG.DAT_OBJEK_BPHTB')->where('id_nopd', $id_nopd)->select('id_pelayanan')->first();
        $datpel = DatPelayananProses::where('id_pelayanan', $datobj->id_pelayanan)->where('urutan', 2)->select('id_pelayanan_proses')->first();
        $datdok = DokumenPendukungCoreTax::whereRaw("id_pelayanan_proses=$datpel->id_pelayanan_proses AND ID_JENIS_DOKUMEN= '90035146'")->orderBy('id_dokumen', 'DESC')->first();

        $tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd)->where('id_jenis_pelayanan', 11001)->orderByRaw('to_number(no_pelayanan) DESC')->first();
        if(empty($datdok)){
            $cetak_dokumen_bphtb = $this->cetak_dokumen_bphtb($tmp_reg_detail->no_pelayanan);
            $datdok = DokumenPendukungCoreTax::whereRaw("id_pelayanan_proses=$datpel->id_pelayanan_proses AND ID_JENIS_DOKUMEN= '90035146'")->orderBy('id_dokumen', 'DESC')->first();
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
            session()->flash('error', 'Gagal Cetak SSPD BPHTB.');
            return $hcpShow;
        } else {

            return $hcpShow;
        }
    }

    public function cetak_sspd_bphtb_unverified_pengenaan($id_nopd)
    {
        // $id_nopd = $request->query->get('q');

        $datobj = DatObjekBphtb::where('id_nopd', $id_nopd)->select('id_pelayanan')->latest('id_pelayanan')->first();
        // $datobj = DB::table('CORETAX_NG.DAT_OBJEK_BPHTB')->where('id_nopd', $id_nopd)->select('id_pelayanan')->first();
        // $datpel = DatPelayananProses::where('id_pelayanan', $datobj->id_pelayanan)->where('urutan', 2)->select('id_pelayanan_proses')->first();
        $datdok = DokumenPendukungCoreTax::whereRaw("id_nopd = $id_nopd AND ID_JENIS_DOKUMEN= '90035119'")->orderBy('id_dokumen', 'DESC')->first();
        if(empty($datdok)) {
            $datdok = DokumenPendukungCoreTax::whereRaw("id_nopd = $id_nopd AND ID_JENIS_DOKUMEN= '90035146'")->orderBy('id_dokumen', 'DESC')->first();
        }

        $tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd)->orderByRaw('to_number(no_pelayanan) DESC')->first();
        if(empty($datdok)){
            $cetak_dokumen_bphtb = $this->cetak_dokumen_bphtb($tmp_reg_detail->no_pelayanan);
            $datdok = DokumenPendukungCoreTax::whereRaw("id_nopd = $id_nopd AND ID_JENIS_DOKUMEN= '90035119'")->orderBy('id_dokumen', 'DESC')->first();
            if(empty($datdok)) {
                $datdok = DokumenPendukungCoreTax::whereRaw("id_nopd = $id_nopd AND ID_JENIS_DOKUMEN= '90035146'")->orderBy('id_dokumen', 'DESC')->first();
            }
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
            session()->flash('error', 'Gagal Cetak SSPD BPHTB.');
            return $hcpShow;
        } else {

            return $hcpShow;
        }
    }

    public function cetak_sk_pengurangan(Request $request)
    {
        $id_nopd = $request->query->get('q');


        $tmp_reg_detail = TmpRegDetail::where('id_nopd', $id_nopd)->orderByRaw('to_number(no_pelayanan) ASC')->first();
        $datpelayanan = DatPelayanan::where('no_pelayanan', $tmp_reg_detail->no_pelayanan)->first();
        $datpel = DatPelayananProses::where('id_pelayanan', $datpelayanan->id_pelayanan)->select('id_pelayanan_proses')->latest('urutan')->first();

        // $datobj = DatObjekBphtb::where('id_nopd', $id_nopd)->select('id_pelayanan')->first();
        // $datobj = DatObjekBphtb::where('id_nopd', $id_nopd)->select('id_pelayanan')->orderBy('id_pelayanan', 'ASC')->get();
        // // $datobj = DB::table('CORETAX_NG.DAT_OBJEK_BPHTB')->where('id_nopd', $id_nopd)->select('id_pelayanan')->orderBy('id_pelayanan', 'DESC')->first();
        // $datpel = DatPelayananProses::where('id_pelayanan', $datobj->id_pelayanan)->select('id_pelayanan_proses')->latest('id_pelayanan_proses')->first();
        $datdok = DokumenPendukungCoreTax::whereRaw("id_pelayanan_proses=$datpel->id_pelayanan_proses AND ID_JENIS_DOKUMEN= '90035127'")->orderBy('id_dokumen', 'DESC')->first();
        // return json_encode($datdok);

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.coretax.api_url'),
            'username' => config('bprd.hcp.coretax.api_username'),
            'password' => config('bprd.hcp.coretax.api_password'),
            'path' => config('bprd.hcp.coretax.api_path'),
            'auth' => config('bprd.hcp.coretax.api_auth')
        ]);

        $hcpShow = $hcp->showFile($datdok->file_name,$datdok->path_dokumen);

        if (is_array($hcpShow)) {
            session()->flash('error', 'Gagal Cetak SK Pengurangan.');
            return $hcpShow;
        } else {

            return $hcpShow;
        }
    }

    public function cetak_sk_pembebasan_103(Request $request)
    {
        $id_nopd = $request->query->get('q');

         $tmp_reg_detail = TmpRegDetail::where('id_nopd', $id_nopd)->orderByRaw('to_number(no_pelayanan) ASC')->first();
        // $datobj = DatObjekBphtb::where('id_nopd', $id_nopd)->select('id_pelayanan')->first();
        // $datobj = DatObjekBphtb::where('id_nopd', $id_nopd)->select('id_pelayanan')->orderBy('id_pelayanan', 'ASC')->first();
        // $datobj = DB::table('CORETAX_NG.DAT_OBJEK_BPHTB')->where('id_nopd', $id_nopd)->select('id_pelayanan')->orderBy('id_pelayanan', 'DESC')->first();
        $datpelayanan = DatPelayanan::where('no_pelayanan', $tmp_reg_detail->no_pelayanan)->first();
        $datpel = DatPelayananProses::where('id_pelayanan', $datpelayanan->id_pelayanan)->select('id_pelayanan_proses')->latest('urutan')->first();
        $datdok = DokumenPendukungCoreTax::whereRaw("id_pelayanan_proses=$datpel->id_pelayanan_proses AND ID_JENIS_DOKUMEN= '90035135'")->orderBy('id_dokumen', 'DESC')->first();

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.coretax.api_url'),
            'username' => config('bprd.hcp.coretax.api_username'),
            'password' => config('bprd.hcp.coretax.api_password'),
            'path' => config('bprd.hcp.coretax.api_path'),
            'auth' => config('bprd.hcp.coretax.api_auth')
        ]);

        $hcpShow = $hcp->showFile($datdok->file_name,$datdok->path_dokumen);

        if (is_array($hcpShow)) {
            session()->flash('error', 'Gagal Cetak SK Pembebasan Pergub 103.');
            return $hcpShow;
        } else {

            return $hcpShow;
        }
    }

    public function show_verifikasi_sspd(Request $request)
    {
        $id_nopd = $request->query->get('q');
        $user = Auth::User();
        $datobj = DatObjekBphtb::where('id_nopd', $id_nopd)->latest('id_pelayanan')->first();
        // $datobj = DB::table('CORETAX_NG.DAT_OBJEK_BPHTB')->where('id_nopd', $id_nopd)->first();
        $lhpbphtb = DatLhpBphtb::where('id_pelayanan', $datobj->id_pelayanan)->first();

        $lhpbphtb->tgl_verifikasi = date('d F Y', strtotime($lhpbphtb->tgl_verifikasi));

        // $data_tmp = DB::select('SELECT * FROM CORETAX_NG.DAT_OBJEK JOIN CORETAX_NG.DAT_SUBJEK ON CORETAX_NG.DAT_SUBJEK.ID_NPWPD = CORETAX_NG.DAT_OBJEK.ID_NPWPD JOIN TMP_DAT_SSPD_BPHTB ON CORETAX_NG.DAT_OBJEK.ID_NOPD = ?', [$id_nopd ])[0];
        $rawData = DB::table('BPHTB_TBL_DAT_OBJEK AS dat_objek')
                    ->join('BPHTB_TBL_DAT_SUBJEK as dat_subjek', 'dat_subjek.ID_NPWPD', '=', 'dat_objek.ID_NPWPD')
                    ->join('TMP_DAT_SSPD_BPHTB as bphtb', 'bphtb.ID_NOPD', '=', 'dat_objek.ID_NOPD')
                    ->where('dat_objek.ID_NOPD', $id_nopd)
                    ->get();
        $data_tmp = $rawData[0];

        $objek_pajak = $this->objekpajaknew($data_tmp->nop_pbb);

        $ref_jenis = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '3' AND status_aktif = 'Y'");
        $ref_akta = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '2' AND status_aktif = 'Y'");
        $ref_hak = DB::select("SELECT lookup_id, nm_lookup FROM BPHTB_TBL_REF_PARAM WHERE jenis_id = '11' AND group_id = '4' AND status_aktif = 'Y'");
        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->whereIn('id_jenis_pajak', array('11'))->get();
        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();

        $tmp_reg_detail = TmpRegDetail::where("ID_NOPD", $id_nopd)->first();
        $nopel = $tmp_reg_detail->no_pelayanan;
        $tmp_reg = TmpReg::where("id_pelayanan", $tmp_reg_detail->id_pelayanan)->first();

        if ($data_tmp->is_pembebasan = 1) {
            $detailpembayaran = DatPembayaran::where('id_nopd', $id_nopd)->orderBy('id_bayar', 'ASC')->first();
            $detailpembayaran->tgl_pembayaran = date('d/m/Y', strtotime($detailpembayaran->tgl_pembayaran));
            $generate_ntpd = $detailpembayaran->kd_pengesahan;
            $tempat_pembayaran = RefParam::where("id_param", $detailpembayaran->id_tempat_pembayaran)->first();
        }

        $detailpembayaran = DatPembayaran::where('id_nopd', $id_nopd)->first();
        $tempat_pembayaran = RefParam::where("id_param", $detailpembayaran->id_tempat_pembayaran)->first();

        $unit_id = str_pad(\Auth::user()->kantorid, 4, 0, STR_PAD_LEFT); // 4
        $jenispajak = str_pad(11, 2, 0, STR_PAD_LEFT); //2
        $jenispelayanan = str_pad(1, 2, 0, STR_PAD_LEFT); //2
        $tahunbulan = date('ym');

        $selectedID = 71;
        $kd_kec = '031';
        $kd_kel = '001';

        // if ($data_tmp->is_pembebasan == 1) {
        //     return view('ppat.bphtb.view_pelayanan_bphtb_pembebasan', compact('data_tmp', 'nopel', 'id_nopd', 'tmp_reg', 'tmp_reg_detail'));
        // } else {
            return view('ppat.bphtb.view_pelayanan_bphtb', compact('lhpbphtb','kd_kec','kd_kel','selectedID','user','jenisPajak','jeniskantor', 'objek_pajak', 'data_tmp','ref_jenis', 'ref_akta', 'ref_hak', 'generate_ntpd', 'nopel', 'detailpembayaran', 'id_nopd', 'tempat_pembayaran'));
        // }
    }

    public function cetak_suket_nihil(Request $request)
    {
        $id_nopd = $request->query->get('q');

        $datobj = DatObjekBphtb::where('id_nopd', $id_nopd)->select('id_pelayanan')->first();
        $datpel = DatPelayananProses::where('id_pelayanan', $datobj->id_pelayanan)->where('urutan', 7)->select('id_pelayanan_proses')->latest('id_pelayanan_proses')->first();
        $datdok = DokumenPendukungCoreTax::whereRaw("id_pelayanan_proses=$datpel->id_pelayanan_proses AND ID_JENIS_DOKUMEN= '90035130'")->orderBy('id_dokumen', 'DESC')->first();;

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.coretax.api_url'),
            'username' => config('bprd.hcp.coretax.api_username'),
            'password' => config('bprd.hcp.coretax.api_password'),
            'path' => config('bprd.hcp.coretax.api_path'),
            'auth' => config('bprd.hcp.coretax.api_auth')
        ]);

        $hcpShow = $hcp->showFile($datdok->file_name,$datdok->path_dokumen);

        if (is_array($hcpShow)) {
            session()->flash('error', 'Gagal Cetak SSPD BPHTB.');
            return $hcpShow;
        } else {

            return $hcpShow;
        }
    }

    public function cetak_suket_nihil_no_pengenaan(Request $request)
    {
        $id_nopd = $request->query->get('q');

        $datobj = DatObjekBphtb::where('id_nopd', $id_nopd)->select('id_pelayanan')->first();
        $datpel = DatPelayananProses::where('id_pelayanan', $datobj->id_pelayanan)->where('urutan', 6)->select('id_pelayanan_proses')->latest('id_pelayanan_proses')->first();
        $datdok = DokumenPendukungCoreTax::whereRaw("id_pelayanan_proses=$datpel->id_pelayanan_proses AND ID_JENIS_DOKUMEN= '90035130'")->orderBy('id_dokumen', 'DESC')->first();;

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.coretax.api_url'),
            'username' => config('bprd.hcp.coretax.api_username'),
            'password' => config('bprd.hcp.coretax.api_password'),
            'path' => config('bprd.hcp.coretax.api_path'),
            'auth' => config('bprd.hcp.coretax.api_auth')
        ]);

        $hcpShow = $hcp->showFile($datdok->file_name,$datdok->path_dokumen);

        if (is_array($hcpShow)) {
            session()->flash('error', 'Gagal Cetak SSPD BPHTB.');
            return $hcpShow;
        } else {

            return $hcpShow;
        }
    }

    public function ins_to_coretax($id_nopd)
    {
        $user = Auth::User();

            $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                               ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                               ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $id_nopd)->first();

            if($bphtb->is_pembebasan == 1) {
                $tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd)->where('id_jenis_pelayanan', 11018)->orderByRaw('to_number(no_pelayanan) DESC')->first();
            } else {
                $tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd)->where('id_jenis_pelayanan', 11001)->orderByRaw('to_number(no_pelayanan) DESC')->first();
            }
            if (!$tmp_reg_detail) {
                return response()->json([
                    "message" => "Data TMP Reg Detail dengan ID NOPD ini tidak ada!",
                ]);
            } else {
                $tmp_reg = TmpReg::where("id_pelayanan", $tmp_reg_detail->id_pelayanan)
                ->first();
            }

            // First Update TMP REG Proses
            $dat_pelayanan = DB::connection('coretax')->select("SELECT * FROM DAT_PELAYANAN x WHERE x.NO_PELAYANAN = '".$tmp_reg_detail->no_pelayanan."'");

            // if($bphtb->id_jenis_objek == 2 || $bphtb->bphtb_harus_dibayar_sspd == 0){
            //     $banks = DatPembayaran::where("id_nopd", $id_nopd)->first();
            // } elseif($bphtb->is_pembebasan == 1){
            //     $banks = DatPembayaran::where("id_nopd", $id_nopd)->first();
            // } else{
                // $mbayarpajak = MBayarPajak::where('kode', $id_nopd)->first();
                // $banks = DatPembayaran::where("kode_bayar", $mbayarpajak->kodebayar)->first();
                $banks = DatPembayaran::where("id_nopd", $id_nopd)->where('id_status', 90025001)->first();
            // }

            // // Get CORETAX_NG Ref Unit
            // $unit = RefUnit::where("id_kantor_pajol", $bphtb->id_wil)->where('thn_akhir', 9999)->first();
            // // Get CORETAX_NG Ref Wil
            // $wil = RefWil::where("id_unit", $unit->id_unit)->where('nm_kelurahan', $bphtb->kelurahan)->first();
            if (empty($dat_pelayanan) || is_null($dat_pelayanan)) {
                $dual_s = DB::connection('coretax')->select('SELECT DAT_PELAYANAN_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];

                try {
                    $pelayanan_proses = [];

                    $DatPelayanan = new DatPelayanan;
                    $DatPelayanan->id_pelayanan = $dual_s->nextid;
                    $DatPelayanan->tgl_perkiraan_selesai = $tmp_reg->tgl_perkiraan_selesai;
                    $DatPelayanan->id_npwpd = $tmp_reg->id_npwpd;
                    $DatPelayanan->id_unit = $bphtb->id_unit;
                    $DatPelayanan->id_jenis_pajak = $tmp_reg->id_jenis_pajak;
                    $DatPelayanan->id_jenis_pelayanan = $tmp_reg->id_jenis_pelayanan;
                    $DatPelayanan->id_jenis_pelayanan_det = $tmp_reg->id_jenis_pelayanan_det;
                    $DatPelayanan->no_pelayanan = $tmp_reg_detail->no_pelayanan;
                    $DatPelayanan->nip_petugas = 'eBPHTB';
                    $DatPelayanan->tgl_pelayanan = $tmp_reg->tgl_pelayanan;
                    $DatPelayanan->tgl_surat_permohonan = $tmp_reg->tgl_surat_permohonan;
                    $DatPelayanan->no_srt_permohonan = $tmp_reg->no_srt_permohonan;
                    $DatPelayanan->keterangan = $tmp_reg->keterangan;
                    $DatPelayanan->catatan_pelayanan = $tmp_reg->catatan_pelayanan;
                    $DatPelayanan->nama_pemohon = $tmp_reg->nama_pemohon;
                    $DatPelayanan->alamat_pemohon = $tmp_reg->alamat_pemohon;
                    $DatPelayanan->id_kolektif = $tmp_reg->id_kolektif;
                    if(!empty($bphtb->email)){
                        $DatPelayanan->email_pemohon = $bphtb->email;
                    } else{
                        $DatPelayanan->email_pemohon = $user->alamatemail;
                    }
                    $DatPelayanan->asal_permohonan = 1;
                    if(!empty($bphtb->no_hp)){
                        $DatPelayanan->nohp_pemohon = $bphtb->no_hp;
                    } else{
                        $DatPelayanan->nohp_pemohon = $user->nohp;
                    }
                    $DatPelayanan->id_jenis_perolehan = $bphtb->kd_perolehan;
                    // Log Update #16
                    if ($DatPelayanan->save()) {
                        $DatPelayananDetail = new DatPelayananDetail;
                        $DatPelayananDetail->id_pelayanan = $DatPelayanan->id_pelayanan;
                        $DatPelayananDetail->id_npwpd = $DatPelayanan->id_npwpd;
                        $DatPelayananDetail->id_unit = $bphtb->id_unit;
                        $DatPelayananDetail->id_wil = $bphtb->id_wil;
                        $DatPelayananDetail->id_nopd = $tmp_reg_detail->id_nopd;
                        $DatPelayananDetail->id_pelayanan = $dual_s->nextid;
                        $DatPelayananDetail->id_jenis_pajak = $tmp_reg_detail->id_jenis_pajak;
                        $DatPelayananDetail->id_jenis_pelayanan = $tmp_reg_detail->id_jenis_pelayanan;
                        $DatPelayananDetail->id_jenis_pelayanan_det = $tmp_reg_detail->id_jenis_pelayanan_det;
                        $DatPelayananDetail->no_pelayanan = $tmp_reg_detail->no_pelayanan;
                        $DatPelayananDetail->nip_petugas = 'eBPHTB';
                        $DatPelayananDetail->nopd = $tmp_reg_detail->nopd;
                        $DatPelayananDetail->nopd_new = $tmp_reg_detail->nopd_new;
                        $DatPelayananDetail->nop_pbb = $tmp_reg_detail->nop_pbb;
                        // Log Update #17
                        if ($DatPelayananDetail->save()) {
                            $jnsplyn = (int)substr($tmp_reg_detail->id_jenis_pelayanan, strlen($tmp_reg_detail->id_jenis_pelayanan) - 1, strlen($tmp_reg_detail->id_jenis_pelayanan));
                            $jnsplyndtl = (int)substr($tmp_reg_detail->id_jenis_pelayanan_det, strlen($tmp_reg_detail->id_jenis_pelayanan_det) - 1, strlen($tmp_reg_detail->id_jenis_pelayanan_det));
                            // $dokpel =  DB::select('SELECT * FROM CORETAX_NG.REF_TEMPLATE_DOKUMEN_PEL WHERE ID_JNS_PAJAK = 11 AND URUT_PELAYANAN = 1 AND URUT_DETAIL_PELAYANAN = 0');
                            if ($bphtb->is_pembebasan == 1) {
                                $dokpel =  DB::connection('coretax')->select('SELECT * FROM REF_TEMPLATE_DOKUMEN_PEL
                                JOIN DAT_DOKUMEN ON DAT_DOKUMEN.ID_JENIS_DOKUMEN = REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                                WHERE REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 18
                                AND REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 0 AND DAT_DOKUMEN.ID_NOPD = '.$id_nopd);
                            } else {
                                $dokpel =  DB::connection('coretax')->select('SELECT * FROM REF_TEMPLATE_DOKUMEN_PEL
                                JOIN DAT_DOKUMEN ON DAT_DOKUMEN.ID_JENIS_DOKUMEN = REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                                WHERE REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 1
                                AND REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 0 AND DAT_DOKUMEN.ID_NOPD = '.$id_nopd);
                            }

                            foreach ($dokpel as $dok) {
                                $id_jenis_dokumen = $dok->id_jenis_dokumen;
                                $id_template_dok_pel = $dok->id_template_dok_pel;
                                if($dok->ket_optional == 1){
                                    $flag_upload = 'Y';
                                }else{
                                    $flag_upload = 'N';
                                }
                                $getFile = DokumenPendukungCoreTax::where('id_nopd', $id_nopd)->where('id_jenis_dokumen', $id_jenis_dokumen)->first();
                                // if(isset($getFile->path_dokumen)
                                $path_file = $getFile->path_dokumen ?? "-";
                                $file_name = $getFile->file_name ?? "-";

                                $insFileCore = new DatPelayananLampiran;
                                $insFileCore->id_pelayanan_detail = $DatPelayananDetail->id_pelayanan_detail;
                                $insFileCore->id_pelayanan = $DatPelayananDetail->id_pelayanan;
                                $insFileCore->id_jenis_dokumen = $id_jenis_dokumen;
                                $insFileCore->no_pelayanan = $DatPelayananDetail->no_pelayanan;
                                $insFileCore->path_file = $path_file;
                                $insFileCore->file_name = str_replace("HCP://", "", $file_name);
                                $insFileCore->nip_petugas = 'eBPHTB';
                                $insFileCore->id_template_dok_pel = $id_template_dok_pel;
                                $insFileCore->flag_upload = $flag_upload;
                                // Log Update #18
                                $insFileCore->save();
                            }

                            $tmp_reg_proses_before_update = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->get();

                            $status_tmp_reg = 0;
                            if (sizeof($tmp_reg_proses_before_update) > 0) {
                                $get_tmp_reg_proses_pertama = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 2)->first();
                                $mulai = new \DateTime($get_tmp_reg_proses_pertama->mulai);
                                $selesai = new \DateTime;
                                $calcTime = date_diff($mulai, $selesai);

                                $data_tmp_reg_proses_pertama = [
                                    "selesai" => date("Y-m-d H:i:s"),
                                    "durasi" => $calcTime->d." Hari ".$calcTime->h." Jam ".$calcTime->i." Menit",
                                    "status_aktif" => 0,
                                ];
                                $upd_tmp_reg_proses_pertama = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 2)->update($data_tmp_reg_proses_pertama);
                                if ($upd_tmp_reg_proses_pertama == 1) {
                                    $data_tmp_reg_proses_kedua = [
                                        "mulai" => date("Y-m-d H:i:s"),
                                        "status_aktif" => 1,
                                    ];
                                    $upd_tmp_reg_proses_kedua = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 3)->update($data_tmp_reg_proses_kedua);
                                    $status_tmp_reg = $upd_tmp_reg_proses_kedua;
                                }
                            }

                            // pelayanan proses
                            $ID_JENIS_PELAYANAN_DET = $tmp_reg->id_jenis_pelayanan_det;
                            $ID_PEL = $DatPelayanan->id_pelayanan;
                            $ID_JENIS_PAJAK = $tmp_reg->id_jenis_pajak;
                            $ID_JENIS_PELAYANAN = $tmp_reg->id_jenis_pelayanan;

                            if ($banks->jml_yg_dibayar > 0) {
                                $id_status_sspd = '11005001';
                            } else {
                                $id_status_sspd = '11005002';
                            }

                            $dual_ob = DB::connection('coretax')->select('SELECT DAT_OBJEK_BPHTB_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];

                            $id_akta = RefParam::where("jenis_id", "=", 11)->where("group_id", "=", 2)->where("lookup_id", $bphtb->id_akta)->first();
                            // $id_sertipikat = RefParam::where("jenis_id", "=", 11)->where("group_id", "=", 4)->where("lookup_id", $bphtb->id_sertipikat)->first();


                            $DatObjekBphtb = new DatObjekBphtb;
                            $DatObjekBphtb->id_nopd_bphtb = $dual_ob->nextid;
                            $DatObjekBphtb->id_nopd =  $bphtb->id_nopd;
                            // $DatObjekBphtb->nop = $bphtb->nop;
                            $DatObjekBphtb->hrgtransaksi = $bphtb->hrgtransaksi;
                            $DatObjekBphtb->id_wil = $bphtb->id_wil;
                            $DatObjekBphtb->npop = $bphtb->npop;
                            $DatObjekBphtb->npoptkp = $bphtb->npoptkp;
                            $DatObjekBphtb->npopkp = $bphtb->npopkp;
                            $DatObjekBphtb->luasbangunan = $bphtb->luasbangunan;
                            $DatObjekBphtb->njopbangunanm2 = $bphtb->njopbangunanm2;
                            $DatObjekBphtb->njopbangunan = $bphtb->njopbangunan;
                            $DatObjekBphtb->tgl_akta = $bphtb->tgl_terima_akta;
                            $DatObjekBphtb->no_akta = $bphtb->no_akta;
                            // $DatObjekBphtb->id_akta = isset($id_akta->id_param) ? $id_akta->id_param : null;
                            $DatObjekBphtb->id_akta = $bphtb->id_akta;
                            $DatObjekBphtb->tgl_terima_akta = $bphtb->tgl_terima_akta;
                            $DatObjekBphtb->kd_perolehan = $bphtb->kd_perolehan;
                            $DatObjekBphtb->id_nilai_transaksi = $bphtb->id_nilai_transaksi;
                            $DatObjekBphtb->id_status_sspd = $id_status_sspd;
                            $DatObjekBphtb->id_sertipikat = $bphtb->id_sertipikat;
                            $DatObjekBphtb->tgl_sertipikat = $bphtb->tgl_sertipikat;
                            $DatObjekBphtb->no_sertipikat = $bphtb->no_sertipikat;
                            $DatObjekBphtb->id_aphb = $bphtb->id_aphb;
                            $DatObjekBphtb->pembagi_aphb = $bphtb->pembagi_aphb;
                            $DatObjekBphtb->nilai_aphb = $bphtb->nilai_aphb;
                            $DatObjekBphtb->id_transaksi_lelang = $bphtb->id_transaksi_lelang;
                            if($bphtb->id_transaksi_lelang == 11006002) {
                                $DatObjekBphtb->nilai_lelang = $bphtb->hrgtransaksi;
                            }
                            $DatObjekBphtb->luas_bumi = $bphtb->luas_bumi;
                            $DatObjekBphtb->njopbumim2 = $bphtb->njopbumim2;
                            $DatObjekBphtb->njopbumi = $bphtb->njopbumi;
                            $DatObjekBphtb->luasbumibersama = $bphtb->luasbumibersama;
                            $DatObjekBphtb->njopbumibersamam2 = $bphtb->njopbumibersamam2;
                            $DatObjekBphtb->njopbumibersama = $bphtb->njopbumibersama;
                            $DatObjekBphtb->luasbangunanbersama = $bphtb->luasbangunanbersama;
                            $DatObjekBphtb->njopbangunanbersamam2 = $bphtb->njopbangunanbersamam2;
                            $DatObjekBphtb->njopbangunanbersama = $bphtb->njopbangunanbersama;
                            // $DatObjekBphtb->id_jenis_objek = $bphtb->id_jenis_objek;

                            $DatObjekBphtb->id_jenis_njop = $bphtb->id_jenis_njop;
                            $DatObjekBphtb->no_sk_njop = $bphtb->no_sk_njop;
                            $DatObjekBphtb->tahun_njop = $bphtb->tahun_njop;
                            $DatObjekBphtb->njop_total = $bphtb->njop_total;

                            $DatObjekBphtb->id_jenis_penjual = $bphtb->id_jenis_penjual;
                            $DatObjekBphtb->nik_penjual = $bphtb->nik_penjual;
                            $DatObjekBphtb->npwp_penjual = $bphtb->npwp_penjual;
                            $DatObjekBphtb->nama_penjual = $bphtb->nama_penjual;
                            $DatObjekBphtb->alamat_penjual = $bphtb->alamat_penjual;
                            $DatObjekBphtb->dpp = $bphtb->dpp;
                            $DatObjekBphtb->tarif = $bphtb->tarif;
                            $DatObjekBphtb->bphtb_terutang = $bphtb->bphtb_terutang;

                            if ($bphtb->is_pembebasan == 1) {
                                $DatObjekBphtb->id_pengenaan_sspd = 11007004;
                                $DatObjekBphtb->persen_pengenaan_sspd = 0;
                                $DatObjekBphtb->nilai_pengenaan_sspd = $bphtb->bphtb_terutang;
                            } else {
                                $DatObjekBphtb->id_pengenaan_sspd = $bphtb->id_pengenaan_sspd;
                                $DatObjekBphtb->persen_pengenaan_sspd = $bphtb->persen_pengenaan_sspd;
                                $DatObjekBphtb->nilai_pengenaan_sspd = $bphtb->nilai_pengenaan_sspd;
                            }

                            if($bphtb->is_pembebasan == 2) {
                                $DatObjekBphtb->persen_pengurangan = $bphtb->persen_pembebasan;
                                $DatObjekBphtb->nilai_pengurangan = $bphtb->nilai_pembebasan;
                            } else {
                                $DatObjekBphtb->persen_pengurangan = $bphtb->persen_pengurangan;
                                $DatObjekBphtb->nilai_pengurangan = $bphtb->nilai_pengurangan;
                            }

                            $DatObjekBphtb->bphtb_harus_dibayar_sspd = $bphtb->bphtb_harus_dibayar_sspd;
                            $DatObjekBphtb->nik_ppat = $bphtb->nik_ppat;
                            $DatObjekBphtb->nama_ppat = $bphtb->nama_ppat;
                            $DatObjekBphtb->npwp_ppat = $bphtb->npwp_ppat;
                            $DatObjekBphtb->nip_petugas = 'eBPHTB';
                            $DatObjekBphtb->lat_objek = $bphtb->lat_objek;
                            $DatObjekBphtb->long_objek = $bphtb->long_objek;
                            $DatObjekBphtb->npwp_penjual = $bphtb->npwp_penjual;
                            $DatObjekBphtb->nik_penjual = $bphtb->nik_penjual;
                            $DatObjekBphtb->id_pelayanan = $ID_PEL;
                            if ($bphtb->is_pengurangan == 1 || $bphtb->is_pembebasan == 2) {
                                $DatObjekBphtb->id_jenis_setoran = 11009005;
                            } else {
                                $DatObjekBphtb->id_jenis_setoran = $bphtb->id_jenis_setoran;
                            }
                            //from DAT_PEMBAYARAN
                            if(empty($banks->kd_pengesahan) || is_null($banks->kd_pengesahan)){
                                Log::info('ntpd : '. $banks);
                            }
                            $DatObjekBphtb->ntpd = $banks->kd_pengesahan;
                            $DatObjekBphtb->nilai_total_dibayar = $banks->jml_yg_dibayar;
                            $DatObjekBphtb->nilai_pokok = $banks->jml_pokok;
                            $DatObjekBphtb->nilai_bunga = $banks->jml_bunga;
                            $DatObjekBphtb->nilai_sanksi = $banks->jml_sanksi;
                            $DatObjekBphtb->nilai_denda = $banks->jml_denda;
                            //to this
                            $DatObjekBphtb->bank = $bphtb->bank;
                            $DatObjekBphtb->tgl_bayar = $bphtb->tgl_bayar;

                            //add by indra
                            $DatObjekBphtb->tgl_register = date('Y-m-d H:i;s');
                            $DatObjekBphtb->no_register = $tmp_reg_detail->no_pelayanan;
                            $DatObjekBphtb->tgl_sspd = date('Y-m-d H:i;s');
                            $DatObjekBphtb->no_form_sspd = $tmp_reg_detail->no_pelayanan;
                            $DatObjekBphtb->sspd_ke = 1;
                            $DatObjekBphtb->nilai_total_dibayar_sebelumnya = $bphtb->bphtb_sudah_dibayar;
                            //end

                            //tracking null
                            $DatObjekBphtb->log_pajol_ntpd = $banks->kd_pengesahan;
                            $DatObjekBphtb->log_pajol_tgl_bayar = $banks->tgl_pembayaran;
                            // Log Update #19
                            if ($DatObjekBphtb->save()) {
                                if ($status_tmp_reg == 1) {
                                    $tmp_reg_proses = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->get();

                                    foreach ($tmp_reg_proses as $key => $proses) {
                                        $DatPelayananProses = new DatPelayananProses;
                                        $DatPelayananProses->id_pelayanan = $ID_PEL;
                                        $DatPelayananProses->id_jenis_pajak = $ID_JENIS_PAJAK;
                                        $DatPelayananProses->id_jenis_pelayanan = $ID_JENIS_PELAYANAN;
                                        $DatPelayananProses->urutan = $proses->urutan;
                                        $DatPelayananProses->nama_sop = $proses->nama_sop;
                                        $DatPelayananProses->deskripsi_sop = $proses->deskripsi_sop;
                                        $DatPelayananProses->mulai = $proses->mulai ? date('Y-m-d H:i:s', strtotime($proses->mulai)):null;
                                        $DatPelayananProses->selesai = $proses->selesai ? date('Y-m-d H:i:s', strtotime($proses->selesai)):null;
                                        $DatPelayananProses->durasi = $proses->durasi;
                                        $DatPelayananProses->keterangan = $proses->keterangan;
                                        $DatPelayananProses->id_status = $proses->id_status;
                                        // $DatPelayananProses->tgl_rekam = $proses->tgl_rekam;
                                        // $DatPelayananProses->tgl_upd = $proses->tgl_upd;
                                        if($proses->urutan < 3){
                                            $DatPelayananProses->nip_petugas = 'eBPHTB';
                                        }
                                        $DatPelayananProses->status_aktif = $proses->status_aktif;
                                        $DatPelayananProses->id_jenis_pelayanan_det = $ID_JENIS_PELAYANAN_DET;
                                        $DatPelayananProses->tampilkan = 'Y';
                                        $DatPelayananProses->id_role = $proses->id_role;
                                        $DatPelayananProses->nip_ttd = $proses->nip_ttd;
                                        $DatPelayananProses->ket_ttd = $proses->ket_ttd;
                                        $DatPelayananProses->jabatan_ttd = $proses->jabatan_ttd;
                                        // Log Update #20
                                        if ($DatPelayananProses->save()) {
                                            array_push($pelayanan_proses, $DatPelayananProses);
                                        } else {
                                            // dd('Lewat 1');
                                            // Log Update #21
                                            \DB::connection('coretax')->rollBack();
                                            return false;
                                            // return redirect("ppat/objekpajak/bphtb");
                                        }
                                    }
                                }
                                //SEND EMAIL
                                if (in_array($DatPelayanan->id_jenis_pajak, [4, 11])) {
                                    if (!empty($this->email)) {
                                        // Log Update #22
                                        $pelayanan_proses = DatPelayananProses::where('id_pelayanan', $DatPelayanan->id_pelayanan)->where('urutan', 1)->first();
                                            // Mail::to(trim($this->email))
                                            Mail::to(trim($bphtb->email))
                                            ->send(new BPHTBNEWApproved($pelayanan_proses));
                                    }
                                }
                            } else {
                                // dd('Lewat 2');
                                // Log Update #23
                                $errs = [];
                                \DB::connection('coretax')->rollBack();
                                return false;
                            }
                        } else {
                            dd('Lewat 3');
                            // Log Update #24
                            $errs = [];
                            \DB::connection('coretax')->rollBack();
                            return false;
                        }
                        $cetak_dokumen_bphtb = $this->cetak_dokumen_bphtb($tmp_reg_detail->no_pelayanan);
                    }
                    // BPHTBNEW::where('id_nopd', $id_nopd)->update([
                    //     'id_status_sspd' => 99,
                    // ]);
                    // Log Update #25
                    // \DB::connection('coretax')->commit();
                    return true;
                } catch (Throwable $e) {
                    // dd('Lewat 4');
                    // Log Update #26
                    $errs = [];
                    \DB::connection('coretax')->rollBack();
                    return false;
                }
            } else {
                // dd('Lewat 5');
                // Log Update #27
                $errs = [];
                \DB::connection('coretax')->rollBack();
                return false;
            }

    }

    public function ins_to_coretax_pengurangan($data_pengurangan)
    {
        $user = Auth::User();

        $pelayanan_proses = [];
        $pelayanan_data = [];

        try {
            foreach ($data_pengurangan as $key => $pengurangan) {
                $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                               ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                               ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $pengurangan->id_nopd)->first();

                $tmp_reg = TmpReg::where("id_pelayanan", $pengurangan->id_pelayanan)->first();

                $tmp_reg_detail = TmpRegDetail::where("id_nopd", $pengurangan->id_nopd)->where('id_jenis_pelayanan', 11007)->orderByRaw('to_number(no_pelayanan) ASC')->first();

                // First Update TMP REG Proses
                $dat_pelayanan = DB::connection('coretax')->select("SELECT no_pelayanan FROM DAT_PELAYANAN x WHERE x.NO_PELAYANAN = '".$pengurangan->no_pelayanan."' AND x.ID_JENIS_PELAYANAN = '11007'");

                $banks = DatPembayaran::where("id_nopd", $pengurangan->id_nopd)->first();

                $tmp_reg_proses_before_update = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->get();

                $status_tmp_reg = 0;
                if (sizeof($tmp_reg_proses_before_update) > 0) {
                    foreach ($tmp_reg_proses_before_update as $keys => $tmpreg) {
                        if ($tmpreg->nama_sop != "PENGURANGAN POKOK") {
                            $get_tmp_reg_proses_pertama = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 2)->first();

                            $mulai = new \DateTime($get_tmp_reg_proses_pertama->mulai);
                            $selesai = new \DateTime;
                            $calcTime = date_diff($mulai, $selesai);

                            $data_tmp_reg_proses_pertama = [
                                "selesai" => date("Y-m-d H:i:s"),
                                "durasi" => $calcTime->d." Hari ".$calcTime->h." Jam ".$calcTime->i." Menit",
                                "status_aktif" => 0,
                            ];
                            $upd_tmp_reg_proses_pertama = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 2)->update($data_tmp_reg_proses_pertama);
                            if ($upd_tmp_reg_proses_pertama == 1) {
                                $data_tmp_reg_proses_kedua = [
                                    "mulai" => date("Y-m-d H:i:s"),
                                    "status_aktif" => 1,
                                ];
                                $upd_tmp_reg_proses_kedua = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 3)->update($data_tmp_reg_proses_kedua);
                                $status_tmp_reg = $upd_tmp_reg_proses_kedua;
                            }
                        } else {
                            $get_tmp_reg_proses_pertama_pengurangan = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 1)->first();

                            $mulai_pengurangan = new \DateTime($get_tmp_reg_proses_pertama_pengurangan->mulai);
                            $selesai_pengurangan = new \DateTime;
                            $calcTime_pengurangan = date_diff($mulai_pengurangan, $selesai_pengurangan);

                            $data_tmp_reg_proses_pertama_pengurangan = [
                                "selesai" => date("Y-m-d H:i:s"),
                                "durasi" => $calcTime_pengurangan->d." Hari ".$calcTime_pengurangan->h." Jam ".$calcTime_pengurangan->i." Menit",
                                "status_aktif" => 0,
                            ];
                            $upd_tmp_reg_proses_pertama_pengurangan = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 1)->update($data_tmp_reg_proses_pertama_pengurangan);
                            if ($upd_tmp_reg_proses_pertama_pengurangan == 1) {
                                $data_tmp_reg_proses_kedua_pengurangan = [
                                    "mulai" => date("Y-m-d H:i:s"),
                                    "status_aktif" => 1,
                                ];
                                $upd_tmp_reg_proses_kedua_pengurangan = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 2)->update($data_tmp_reg_proses_kedua_pengurangan);
                                $status_tmp_reg = $upd_tmp_reg_proses_kedua_pengurangan;
                            }
                        }
                    }
                }

                // // Get CORETAX_NG Ref Unit
                // $unit = RefUnit::where("id_kantor_pajol", $bphtb->id_wil)->where('thn_akhir', 9999)->first();
                // // Get CORETAX_NG Ref Wil
                // // $wil = RefWil::where("id_unit", $unit->id_unit)->first();
                // $wil = RefWil::where("id_unit", $unit->id_unit)->where('nm_kelurahan', $bphtb->kelurahan)->first();

                if (empty($dat_pelayanan) || is_null($dat_pelayanan)) {
                    $dual_s = DB::connection('coretax')->select('SELECT DAT_PELAYANAN_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];

                    // \DB::connection('coretax')->beginTransaction();

                    $DatPelayanan = new DatPelayanan;
                    $DatPelayanan->id_pelayanan = $dual_s->nextid;
                    $DatPelayanan->tgl_perkiraan_selesai = $tmp_reg->tgl_perkiraan_selesai;
                    $DatPelayanan->id_npwpd = $tmp_reg->id_npwpd;
                    $DatPelayanan->id_unit = $bphtb->id_unit;
                    $DatPelayanan->id_jenis_pajak = $tmp_reg->id_jenis_pajak;
                    $DatPelayanan->id_jenis_pelayanan = $tmp_reg->id_jenis_pelayanan;
                    $DatPelayanan->id_jenis_pelayanan_det = $tmp_reg->id_jenis_pelayanan_det;
                    $DatPelayanan->no_pelayanan = $pengurangan->no_pelayanan;
                    $DatPelayanan->nip_petugas = 'eBPHTB';
                    $DatPelayanan->tgl_pelayanan = $tmp_reg->tgl_pelayanan;
                    $DatPelayanan->tgl_surat_permohonan = $tmp_reg->tgl_surat_permohonan;
                    $DatPelayanan->no_srt_permohonan = $tmp_reg->no_srt_permohonan;
                    $DatPelayanan->keterangan = $tmp_reg->keterangan;
                    $DatPelayanan->catatan_pelayanan = $tmp_reg->catatan_pelayanan;
                    $DatPelayanan->nama_pemohon = $tmp_reg->nama_pemohon;
                    $DatPelayanan->alamat_pemohon = $tmp_reg->alamat_pemohon;
                    $DatPelayanan->id_kolektif = $tmp_reg->id_kolektif;
                    if(!empty($bphtb->email)){
                        $DatPelayanan->email_pemohon = $bphtb->email;
                    } else{
                        $DatPelayanan->email_pemohon = $user->alamatemail;
                    }
                    $DatPelayanan->asal_permohonan = 1;
                    if(!empty($bphtb->no_hp)){
                        $DatPelayanan->nohp_pemohon = $bphtb->no_hp;
                    } else{
                        $DatPelayanan->nohp_pemohon = $user->nohp;
                    }
                    $DatPelayanan->id_jenis_perolehan = $bphtb->kd_perolehan;
                    // Log Update #04
                    if ($DatPelayanan->save()) {
                        $DatPelayananDetail = new DatPelayananDetail;
                        $DatPelayananDetail->id_pelayanan = $DatPelayanan->id_pelayanan;
                        $DatPelayananDetail->id_npwpd = $DatPelayanan->id_npwpd;
                        $DatPelayananDetail->id_unit = $bphtb->id_unit;
                        $DatPelayananDetail->id_wil = $bphtb->id_wil;
                        $DatPelayananDetail->id_nopd = $pengurangan->id_nopd;
                        $DatPelayananDetail->id_pelayanan = $dual_s->nextid;
                        $DatPelayananDetail->id_jenis_pajak = $pengurangan->id_jenis_pajak;
                        $DatPelayananDetail->id_jenis_pelayanan = $pengurangan->id_jenis_pelayanan;
                        $DatPelayananDetail->id_jenis_pelayanan_det = $pengurangan->id_jenis_pelayanan_det;
                        $DatPelayananDetail->no_pelayanan = $pengurangan->no_pelayanan;
                        $DatPelayananDetail->nip_petugas = 'eBPHTB';
                        $DatPelayananDetail->nopd = $pengurangan->nopd;
                        $DatPelayananDetail->nopd_new = $pengurangan->nopd_new;
                        $DatPelayananDetail->nop_pbb = $pengurangan->nop_pbb;
                        // Log Update #05
                        if ($DatPelayananDetail->save()) {
                            $jnsplyn = (int)substr($pengurangan->id_jenis_pelayanan, strlen($pengurangan->id_jenis_pelayanan) - 1, strlen($pengurangan->id_jenis_pelayanan));
                            $jnsplyndtl = (int)substr($pengurangan->id_jenis_pelayanan_det, strlen($pengurangan->id_jenis_pelayanan_det) - 1, strlen($pengurangan->id_jenis_pelayanan_det));

                            $dokpel =  DB::connection('coretax')->select('SELECT * FROM REF_TEMPLATE_DOKUMEN_PEL
                            JOIN DAT_DOKUMEN ON DAT_DOKUMEN.ID_JENIS_DOKUMEN = REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                            WHERE REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7 AND REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = '. $jnsplyndtl .'
                            AND DAT_DOKUMEN.ID_NOPD = '.$pengurangan->id_nopd);

                            foreach ($dokpel as $dok) {
                                $id_jenis_dokumen = $dok->id_jenis_dokumen;
                                $id_template_dok_pel = $dok->id_template_dok_pel;
                                if($dok->ket_optional == 1){
                                    $flag_upload = 'Y';
                                }else{
                                    $flag_upload = 'N';
                                }
                                $getFile = DokumenPendukungCoreTax::where('id_nopd', $pengurangan->id_nopd)->where('id_jenis_dokumen', $id_jenis_dokumen)->first();
                                // if(isset($getFile->path_dokumen)
                                $path_file = $getFile->path_dokumen ?? "-";
                                $file_name = $getFile->file_name ?? "-";

                                $insFileCore = new DatPelayananLampiran;
                                $insFileCore->id_pelayanan_detail = $DatPelayananDetail->id_pelayanan_detail;
                                $insFileCore->id_pelayanan = $DatPelayananDetail->id_pelayanan;
                                $insFileCore->id_jenis_dokumen = $id_jenis_dokumen;
                                $insFileCore->no_pelayanan = $DatPelayananDetail->no_pelayanan;
                                $insFileCore->path_file = $path_file;
                                $insFileCore->file_name = str_replace("HCP://", "", $file_name);
                                $insFileCore->nip_petugas = 'eBPHTB';
                                $insFileCore->id_template_dok_pel = $id_template_dok_pel;
                                $insFileCore->flag_upload = $flag_upload;
                                // Log Update #06
                                $insFileCore->save();
                            }

                            // pelayanan proses
                            $ID_JENIS_PELAYANAN_DET = $tmp_reg->id_jenis_pelayanan_det;
                            $ID_PEL = $DatPelayanan->id_pelayanan;
                            $ID_JENIS_PAJAK = $tmp_reg->id_jenis_pajak;
                            $ID_JENIS_PELAYANAN = $tmp_reg->id_jenis_pelayanan;

                            if ($banks->jml_yg_dibayar > 0) {
                                $id_status_sspd = '11005001';
                            } else {
                                $id_status_sspd = '11005002';
                            }

                            $dual_ob = DB::connection('coretax')->select('SELECT DAT_OBJEK_BPHTB_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];

                            $id_akta = RefParam::where("jenis_id", "=", 11)->where("group_id", "=", 2)->where("lookup_id", $bphtb->id_akta)->first();
                            // $id_sertipikat = RefParam::where("jenis_id", "=", 11)->where("group_id", "=", 4)->where("lookup_id", $bphtb->id_sertipikat)->first();

                            if ($bphtb->is_pengurangan == 1 || $bphtb->is_pengurangan == "1") {
                                $dat_reg = [
                                    "id_pelayanan" => $ID_PEL,
                                ];
                                $gen_no_reg = $this->generate_no_reg_pengurangan($dat_reg);

                                $DatPengurangan = new DatPengurangan;
                                $DatPengurangan->id_jenis_pajak = $ID_JENIS_PAJAK;
                                $DatPengurangan->id_nopd = $bphtb->id_nopd;
                                $DatPengurangan->id_npwpd = $bphtb->id_npwpd;
                                // $DatPengurangan->no_sk_pengurangan = ;
                                // $DatPengurangan->tanggal_terbit = $bphtb->tgl_terima_akta;
                                // $DatPengurangan->tanggal_jatuh_tempo = date("Y-m-d H:i:s");
                                $DatPengurangan->tahun_pajak = date("Y");
                                $DatPengurangan->pengurangan_pokok = $banks->jml_pokok;
                                $DatPengurangan->pengurangan_bunga = $banks->jml_bunga;
                                $DatPengurangan->pengurangan_denda = $banks->jml_denda;
                                // $DatPengurangan->pengurangan_kenaikan = 0;
                                $DatPengurangan->total_pengurangan = $bphtb->nilai_pengurangan;
                                $DatPengurangan->id_status = 90025001;
                                $DatPengurangan->tgl_rekam = $bphtb->tgl_rekam;
                                $DatPengurangan->tgl_upd = $bphtb->tgl_upd;
                                $DatPengurangan->nip_petugas = 'eBPHTB';
                                $DatPengurangan->id_pelayanan = $ID_PEL;
                                $DatPengurangan->persen_pengurangan_pokok = 0;
                                $DatPengurangan->persen_pengurangan_bunga = 0;
                                $DatPengurangan->persen_pengurangan_denda = 0;
                                $DatPengurangan->persen_pengurangan_kenaikan = 0;
                                $DatPengurangan->total_persen_pengurangan = $bphtb->persen_pengurangan;
                                $DatPengurangan->persen_yg_dimohonkan = $bphtb->persen_pengurangan;
                                // $DatPengurangan->tanggal_sk = ;
                                $DatPengurangan->no_register = $gen_no_reg;
                                $DatPengurangan->nop_pbb = $pengurangan->nop_pbb;
                                $DatPengurangan->id_unit = $bphtb->id_unit;
                                $DatPengurangan->source_pajak = "BPHTB";
                                // Log Update #07
                                // $DatPengurangan->save();
                            }

                            if ($DatPengurangan->save()) {
                                // Log Update #08
                                if ($status_tmp_reg == 1) {
                                    $tmp_reg_proses = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->get();

                                    foreach ($tmp_reg_proses as $key => $proses) {
                                        $DatPelayananProses = new DatPelayananProses;
                                        $DatPelayananProses->id_pelayanan = $ID_PEL;
                                        $DatPelayananProses->id_jenis_pajak = $ID_JENIS_PAJAK;
                                        $DatPelayananProses->id_jenis_pelayanan = $ID_JENIS_PELAYANAN;
                                        $DatPelayananProses->urutan = $proses->urutan;
                                        $DatPelayananProses->nama_sop = $proses->nama_sop;
                                        $DatPelayananProses->deskripsi_sop = $proses->deskripsi_sop;
                                        $DatPelayananProses->mulai = $proses->mulai ? date('Y-m-d H:i:s', strtotime($proses->mulai)):null;
                                        $DatPelayananProses->selesai = $proses->selesai ? date('Y-m-d H:i:s', strtotime($proses->selesai)):null;
                                        $DatPelayananProses->durasi = $proses->durasi;
                                        $DatPelayananProses->keterangan = $proses->keterangan;
                                        $DatPelayananProses->id_status = $proses->id_status;
                                        // $DatPelayananProses->tgl_rekam = $proses->tgl_rekam;
                                        // $DatPelayananProses->tgl_upd = $proses->tgl_upd;
                                        if($proses->urutan < 3){
                                            $DatPelayananProses->nip_petugas = 'eBPHTB';
                                        }
                                        $DatPelayananProses->status_aktif = $proses->status_aktif;
                                        $DatPelayananProses->id_jenis_pelayanan_det = $ID_JENIS_PELAYANAN_DET;
                                        $DatPelayananProses->tampilkan = 'Y';
                                        $DatPelayananProses->id_role = $proses->id_role;
                                        $DatPelayananProses->nip_ttd = $proses->nip_ttd;
                                        $DatPelayananProses->ket_ttd = $proses->ket_ttd;
                                        $DatPelayananProses->jabatan_ttd = $proses->jabatan_ttd;

                                        if ($DatPelayananProses->save()) {
                                            // Log Update #09
                                            array_push($pelayanan_proses, $DatPelayananProses);
                                        } else {
                                            // dd('Lewat 1');
                                            // Log Update #10
                                            \DB::connection('coretax')->rollBack();
                                            return false;
                                            // return redirect("petugas/pelayanan");
                                        }
                                    }
                                }
                            } else {
                                // dd('Lewat 2');
                                // Log Update #11
                                $errs = [];
                                \DB::connection('coretax')->rollBack();
                                return false;
                            }
                        } else {
                            // dd('Lewat 3');
                            // Log Update #12
                            $errs = [];
                            \DB::connection('coretax')->rollBack();
                            return false;
                        }
                    }
                    // Log Update #13
                    // \DB::connection('coretax')->commit();
                    return true;
                    // $cetak_dokumen_bphtb = $this->cetak_dokumen_bphtb($tmp_reg_detail->no_pelayanan);
                    array_push($pelayanan_data, $DatPelayanan);
                } else {
                    // dd('Lewat 4');
                    // Log Update #14
                    $errs = [];
                    \DB::connection('coretax')->rollBack();
                    return false;
                }
            }
            /*
            if (sizeof($pelayanan_data) == 2) {
                // $update_status_bphtb = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB')->where('id_nopd', $data_pengurangan[0]->id_nopd)->update([
                //     'id_status_sspd' => 99,
                // ]);
                // $update_status_bphtb = BPHTBNEW::where('id_nopd', $data_pengurangan[0]->id_nopd)->update([
                //     'id_status_sspd' => 99,
                // ]);

                // if ($update_status_bphtb == 1) {
                    \DB::connection('coretax')->commit();

                    return true;
                // } else {
                //     $errs = [];
                //     DB::rollback();
                //     return $errs;
                // }
            } else {
                $errs = [];
                \DB::connection('coretax')->rollBack();
                return false;
            }*/
        } catch (Throwable $e) {
            // dd('Lewat 5');
            // Log Update #15
            $errs = [];
            \DB::connection('coretax')->rollBack();
            return false;
        }
    }

    public function ins_to_coretax_pembebasan_103($data_pembebasan)
    {
        $user = Auth::User();

        $pelayanan_proses = [];
        $pelayanan_data = [];

        try {
            foreach ($data_pembebasan as $key => $pembebasan) {
                $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                               ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                               ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $pembebasan->id_nopd)->first();

                $tmp_reg = TmpReg::where("id_pelayanan", $pembebasan->id_pelayanan)->first();

                $tmp_reg_detail = TmpRegDetail::where("id_nopd", $pembebasan->id_nopd)->where('id_jenis_pelayanan', 11015)->orderByRaw('to_number(no_pelayanan) ASC')->first();

                // First Update TMP REG Proses
                $dat_pelayanan = DB::connection('coretax')->select("SELECT no_pelayanan FROM DAT_PELAYANAN x WHERE x.NO_PELAYANAN = '".$pembebasan->no_pelayanan."' AND x.ID_JENIS_PELAYANAN = '11015'");

                $banks = DatPembayaran::where("id_nopd", $pembebasan->id_nopd)->first();

                $tmp_reg_proses_before_update = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->get();

                $status_tmp_reg = 0;
                if (sizeof($tmp_reg_proses_before_update) > 0) {
                    foreach ($tmp_reg_proses_before_update as $keys => $tmpreg) {
                        if ($tmpreg->nama_sop != "PEMBEBASAN (PERGUB 103 TAHUN 2011)") {
                            $get_tmp_reg_proses_pertama = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 2)->first();

                            $mulai = new \DateTime($get_tmp_reg_proses_pertama->mulai);
                            $selesai = new \DateTime;
                            $calcTime = date_diff($mulai, $selesai);

                            $data_tmp_reg_proses_pertama = [
                                "selesai" => date("Y-m-d H:i:s"),
                                "durasi" => $calcTime->d." Hari ".$calcTime->h." Jam ".$calcTime->i." Menit",
                                "status_aktif" => 0,
                            ];
                            $upd_tmp_reg_proses_pertama = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 2)->update($data_tmp_reg_proses_pertama);
                            if ($upd_tmp_reg_proses_pertama == 1) {
                                $data_tmp_reg_proses_kedua = [
                                    "mulai" => date("Y-m-d H:i:s"),
                                    "status_aktif" => 1,
                                ];
                                $upd_tmp_reg_proses_kedua = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 3)->update($data_tmp_reg_proses_kedua);
                                $status_tmp_reg = $upd_tmp_reg_proses_kedua;
                            }
                        } else {
                            $get_tmp_reg_proses_pertama_pembebasan = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 1)->first();

                            $mulai_pembebasan = new \DateTime($get_tmp_reg_proses_pertama_pembebasan->mulai);
                            $selesai_pembebasan = new \DateTime;
                            $calcTime_pembebasan = date_diff($mulai_pembebasan, $selesai_pembebasan);

                            $data_tmp_reg_proses_pertama_pembebasan = [
                                "selesai" => date("Y-m-d H:i:s"),
                                "durasi" => $calcTime_pembebasan->d." Hari ".$calcTime_pembebasan->h." Jam ".$calcTime_pembebasan->i." Menit",
                                "status_aktif" => 0,
                            ];
                            $upd_tmp_reg_proses_pertama_pembebasan = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 1)->update($data_tmp_reg_proses_pertama_pembebasan);
                            if ($upd_tmp_reg_proses_pertama_pembebasan == 1) {
                                $data_tmp_reg_proses_kedua_pembebasan = [
                                    "mulai" => date("Y-m-d H:i:s"),
                                    "status_aktif" => 1,
                                ];
                                $upd_tmp_reg_proses_kedua_pembebasan = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 2)->update($data_tmp_reg_proses_kedua_pembebasan);
                                $status_tmp_reg = $upd_tmp_reg_proses_kedua_pembebasan;
                            }
                        }
                    }
                }

                // // Get CORETAX_NG Ref Unit
                // $unit = RefUnit::where("id_kantor_pajol", $bphtb->id_wil)->where('thn_akhir', 9999)->first();
                // // Get CORETAX_NG Ref Wil
                // // $wil = RefWil::where("id_unit", $unit->id_unit)->first();
                // $wil = RefWil::where("id_unit", $unit->id_unit)->where('nm_kelurahan', $bphtb->kelurahan)->first();

                if (empty($dat_pelayanan) || is_null($dat_pelayanan)) {
                    $dual_s = DB::connection('coretax')->select('SELECT DAT_PELAYANAN_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];

                    \DB::connection('coretax')->beginTransaction();

                    $DatPelayanan = new DatPelayanan;
                    $DatPelayanan->id_pelayanan = $dual_s->nextid;
                    $DatPelayanan->tgl_perkiraan_selesai = $tmp_reg->tgl_perkiraan_selesai;
                    $DatPelayanan->id_npwpd = $tmp_reg->id_npwpd;
                    $DatPelayanan->id_unit = $bphtb->id_unit;
                    $DatPelayanan->id_jenis_pajak = $tmp_reg->id_jenis_pajak;
                    $DatPelayanan->id_jenis_pelayanan = $tmp_reg->id_jenis_pelayanan;
                    $DatPelayanan->id_jenis_pelayanan_det = $tmp_reg->id_jenis_pelayanan_det;
                    $DatPelayanan->no_pelayanan = $pembebasan->no_pelayanan;
                    $DatPelayanan->nip_petugas = 'eBPHTB';
                    $DatPelayanan->tgl_pelayanan = $tmp_reg->tgl_pelayanan;
                    $DatPelayanan->tgl_surat_permohonan = $tmp_reg->tgl_surat_permohonan;
                    $DatPelayanan->no_srt_permohonan = $tmp_reg->no_srt_permohonan;
                    $DatPelayanan->keterangan = $tmp_reg->keterangan;
                    $DatPelayanan->catatan_pelayanan = $tmp_reg->catatan_pelayanan;
                    $DatPelayanan->nama_pemohon = $tmp_reg->nama_pemohon;
                    $DatPelayanan->alamat_pemohon = $tmp_reg->alamat_pemohon;
                    $DatPelayanan->id_kolektif = $tmp_reg->id_kolektif;
                    if(!empty($bphtb->email)){
                        $DatPelayanan->email_pemohon = $bphtb->email;
                    } else{
                        $DatPelayanan->email_pemohon = $user->alamatemail;
                    }
                    $DatPelayanan->asal_permohonan = 1;
                    if(!empty($bphtb->no_hp)){
                        $DatPelayanan->nohp_pemohon = $bphtb->no_hp;
                    } else{
                        $DatPelayanan->nohp_pemohon = $user->nohp;
                    }
                    // $DatPelayanan->id_jenis_perolehan = $bphtb->kd_perolehan;
                    // Log Update #04
                    if ($DatPelayanan->save()) {
                        $DatPelayananDetail = new DatPelayananDetail;
                        $DatPelayananDetail->id_pelayanan = $DatPelayanan->id_pelayanan;
                        $DatPelayananDetail->id_npwpd = $DatPelayanan->id_npwpd;
                        $DatPelayananDetail->id_unit = $bphtb->id_unit;
                        $DatPelayananDetail->id_wil = $bphtb->id_wil;
                        $DatPelayananDetail->id_nopd = $pembebasan->id_nopd;
                        $DatPelayananDetail->id_pelayanan = $dual_s->nextid;
                        $DatPelayananDetail->id_jenis_pajak = $pembebasan->id_jenis_pajak;
                        $DatPelayananDetail->id_jenis_pelayanan = $pembebasan->id_jenis_pelayanan;
                        $DatPelayananDetail->id_jenis_pelayanan_det = $pembebasan->id_jenis_pelayanan_det;
                        $DatPelayananDetail->no_pelayanan = $pembebasan->no_pelayanan;
                        $DatPelayananDetail->nip_petugas = 'eBPHTB';
                        $DatPelayananDetail->nopd = $pembebasan->nopd;
                        $DatPelayananDetail->nopd_new = $pembebasan->nopd_new;
                        $DatPelayananDetail->nop_pbb = $pembebasan->nop_pbb;
                        // Log Update #05
                        if ($DatPelayananDetail->save()) {
                            $jnsplyn = (int)substr($pembebasan->id_jenis_pelayanan, strlen($pembebasan->id_jenis_pelayanan) - 1, strlen($pembebasan->id_jenis_pelayanan));
                            $jnsplyndtl = (int)substr($pembebasan->id_jenis_pelayanan_det, strlen($pembebasan->id_jenis_pelayanan_det) - 1, strlen($pembebasan->id_jenis_pelayanan_det));

                            $dokpel =  DB::connection('coretax')->select('SELECT * FROM REF_TEMPLATE_DOKUMEN_PEL
                            JOIN DAT_DOKUMEN ON DAT_DOKUMEN.ID_JENIS_DOKUMEN = REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                            WHERE REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 15 AND REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = '. $jnsplyndtl .'
                            AND DAT_DOKUMEN.ID_NOPD = '.$pembebasan->id_nopd);

                            foreach ($dokpel as $dok) {
                                $id_jenis_dokumen = $dok->id_jenis_dokumen;
                                $id_template_dok_pel = $dok->id_template_dok_pel;
                                if($dok->ket_optional == 1){
                                    $flag_upload = 'Y';
                                }else{
                                    $flag_upload = 'N';
                                }
                                $getFile = DokumenPendukungCoreTax::where('id_nopd', $pembebasan->id_nopd)->where('id_jenis_dokumen', $id_jenis_dokumen)->first();
                                // if(isset($getFile->path_dokumen)
                                $path_file = $getFile->path_dokumen ?? "-";
                                $file_name = $getFile->file_name ?? "-";

                                $insFileCore = new DatPelayananLampiran;
                                $insFileCore->id_pelayanan_detail = $DatPelayananDetail->id_pelayanan_detail;
                                $insFileCore->id_pelayanan = $DatPelayananDetail->id_pelayanan;
                                $insFileCore->id_jenis_dokumen = $id_jenis_dokumen;
                                $insFileCore->no_pelayanan = $DatPelayananDetail->no_pelayanan;
                                $insFileCore->path_file = $path_file;
                                $insFileCore->file_name = str_replace("HCP://", "", $file_name);
                                $insFileCore->nip_petugas = 'eBPHTB';
                                $insFileCore->id_template_dok_pel = $id_template_dok_pel;
                                $insFileCore->flag_upload = $flag_upload;
                                // Log Update #06
                                $insFileCore->save();
                            }

                            // pelayanan proses
                            $ID_JENIS_PELAYANAN_DET = $tmp_reg->id_jenis_pelayanan_det;
                            $ID_PEL = $DatPelayanan->id_pelayanan;
                            $ID_JENIS_PAJAK = $tmp_reg->id_jenis_pajak;
                            $ID_JENIS_PELAYANAN = $tmp_reg->id_jenis_pelayanan;

                            if ($banks->jml_yg_dibayar > 0) {
                                $id_status_sspd = '11005001';
                            } else {
                                $id_status_sspd = '11005002';
                            }

                            $dual_ob = DB::connection('coretax')->select('SELECT DAT_OBJEK_BPHTB_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];

                            $id_akta = RefParam::where("jenis_id", "=", 11)->where("group_id", "=", 2)->where("lookup_id", $bphtb->id_akta)->first();
                            // $id_sertipikat = RefParam::where("jenis_id", "=", 11)->where("group_id", "=", 4)->where("lookup_id", $bphtb->id_sertipikat)->first();

                            if ($bphtb->is_pembebasan == 2 || $bphtb->is_pembebasan == "2") {
                                $dat_reg = [
                                    "id_pelayanan" => $ID_PEL,
                                ];
                                $gen_no_reg = $this->generate_no_reg_pengurangan($dat_reg);

                                $DatPembebasan = new DatPembebasan;
                                $DatPembebasan->id_jenis_pajak = $ID_JENIS_PAJAK;
                                $DatPembebasan->id_nopd = $bphtb->id_nopd;
                                $DatPembebasan->id_npwpd = $bphtb->id_npwpd;
                                $DatPembebasan->no_sk_pembebasan = '';
                                $DatPembebasan->nama_wp = $bphtb->nama;
                                $DatPembebasan->alamat_wp = $bphtb->alamat;
                                $DatPembebasan->nama_op = $bphtb->nama_op;
                                $DatPembebasan->alamat_op = $bphtb->alamat_op;
                                $DatPembebasan->tanggal_terbit = date('Y-m-d H:i;s');
                                $DatPembebasan->tanggal_jatuh_tempo = date('Y-m-d H:i;s');
                                $DatPembebasan->pembebasan_pokok = $banks->jml_pokok;
                                $DatPembebasan->pembebasan_bunga = $banks->jml_bunga;
                                $DatPembebasan->pembebasan_denda = $banks->jml_denda;
                                $DatPembebasan->total_pembebasan = $bphtb->nilai_pembebasan;
                                $DatPembebasan->id_status = 90025001;
                                $DatPembebasan->tgl_rekam = $bphtb->tgl_rekam;
                                $DatPembebasan->tgl_upd = $bphtb->tgl_upd;
                                $DatPembebasan->nip_petugas = 'eBPHTB';
                                $DatPembebasan->id_pelayanan = $ID_PEL;
                                $DatPembebasan->id_unit = $bphtb->id_unit;
                                $DatPembebasan->persen_pembebasan_pokok = $bphtb->persen_pembebasan;
                                $DatPembebasan->persen_pembebasan_bunga = 0;
                                $DatPembebasan->persen_pembebasan_denda = 0;
                                $DatPembebasan->persen_pembebasan_kenaikan = 0;
                                $DatPembebasan->total_persen_pembebasan = $bphtb->persen_pembebasan;
                                $DatPembebasan->persen_yg_dimohonkan = $bphtb->persen_pembebasan;
                                // $DatPengurangan->tanggal_sk = ;
                                $DatPembebasan->no_register = '';
                                $DatPembebasan->nop_pbb = $pembebasan->nop_pbb;
                                // $DatPembebasan->source_pajak = "BPHTB";
                                // Log Update #07
                                // $DatPembebasan->save();

                                if($DatPembebasan->save()) {
                                    $DatPembebasanBphtb = new DatPembebasanBphtb;
                                    $DatPembebasanBphtb->id_pembebasan = $DatPembebasan->id_pembebasan;
                                    $DatPembebasanBphtb->id_pelayanan = $ID_PEL;
                                    $DatPembebasanBphtb->tgl_jth_tempo_bayar = date('Y-m-d H:i;s');
                                    $DatPembebasanBphtb->id_lhp = '';
                                    $DatPembebasanBphtb->permohonan_nomor = '';
                                    $DatPembebasanBphtb->permohonan_tgl = date('Y-m-d H:i;s');
                                    $DatPembebasanBphtb->lhp_tanggal = date('Y-m-d H:i;s');
                                    $DatPembebasanBphtb->id_status = 90025001;
                                    $DatPembebasanBphtb->nip_petugas = 'eBPHTB';
                                    $DatPembebasanBphtb->tgl_rekam = $bphtb->tgl_rekam;
                                    $DatPembebasanBphtb->tgl_upd = $bphtb->tgl_upd;
                                    $DatPembebasanBphtb->luas_bumi = $bphtb->luas_bumi;
                                    $DatPembebasanBphtb->njopbumim2 = $bphtb->njopbumim2;
                                    $DatPembebasanBphtb->njopbumi = $bphtb->njopbumi;
                                    $DatPembebasanBphtb->luasbangunan = $bphtb->luasbangunan;
                                    $DatPembebasanBphtb->njopbangunanm2 = $bphtb->njopbangunanm2;
                                    $DatPembebasanBphtb->njopbangunan = $bphtb->njopbangunan;
                                    $DatPembebasanBphtb->npop = $bphtb->npop;
                                    $DatPembebasanBphtb->npoptkp = $bphtb->npoptkp;
                                    $DatPembebasanBphtb->npopkp = $bphtb->npopkp;
                                    $DatPembebasanBphtb->bphtb_terutang = $bphtb->bphtb_terutang;
                                    $DatPembebasanBphtb->bphtb_harus_dibayar_sspd = $bphtb->bphtb_harus_dibayar_sspd;
                                    $DatPembebasanBphtb->luasbumibersama = $bphtb->luasbumibersama;
                                    $DatPembebasanBphtb->njopbumibersamam2 = $bphtb->njopbumibersama;
                                    $DatPembebasanBphtb->njopbumibersama = $bphtb->njopbumibersama;
                                    $DatPembebasanBphtb->luasbangunanbersama = $bphtb->luasbangunanbersama;
                                    $DatPembebasanBphtb->njopbangunanbersamam2 = $bphtb->njopbangunanbersamam2;
                                    $DatPembebasanBphtb->njopbangunanbersama = $bphtb->njopbangunanbersama;
                                    $DatPembebasanBphtb->njop_total = $bphtb->njop_total;
                                    $DatPembebasanBphtb->tarif = $bphtb->tarif;
                                    $DatPembebasanBphtb->id_pengenaan_sspd = $bphtb->id_pengenaan_sspd;
                                    $DatPembebasanBphtb->persen_pengenaan_sspd = $bphtb->persen_pengenaan_sspd;
                                    $DatPembebasanBphtb->nilai_pengenaan_sspd = $bphtb->nilai_pengenaan_sspd;
                                    // $DatPembebasanBphtb->save();
                                }
                            }

                            if ($DatPembebasanBphtb->save()) {
                                // Log Update #08
                                if ($status_tmp_reg == 1) {
                                    $tmp_reg_proses = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->get();

                                    foreach ($tmp_reg_proses as $key => $proses) {
                                        $DatPelayananProses = new DatPelayananProses;
                                        $DatPelayananProses->id_pelayanan = $ID_PEL;
                                        $DatPelayananProses->id_jenis_pajak = $ID_JENIS_PAJAK;
                                        $DatPelayananProses->id_jenis_pelayanan = $ID_JENIS_PELAYANAN;
                                        $DatPelayananProses->urutan = $proses->urutan;
                                        $DatPelayananProses->nama_sop = $proses->nama_sop;
                                        $DatPelayananProses->deskripsi_sop = $proses->deskripsi_sop;
                                        $DatPelayananProses->mulai = $proses->mulai ? date('Y-m-d H:i:s', strtotime($proses->mulai)):null;
                                        $DatPelayananProses->selesai = $proses->selesai ? date('Y-m-d H:i:s', strtotime($proses->selesai)):null;
                                        $DatPelayananProses->durasi = $proses->durasi;
                                        $DatPelayananProses->keterangan = $proses->keterangan;
                                        $DatPelayananProses->id_status = $proses->id_status;
                                        // $DatPelayananProses->tgl_rekam = $proses->tgl_rekam;
                                        // $DatPelayananProses->tgl_upd = $proses->tgl_upd;
                                        if($proses->urutan < 3){
                                            $DatPelayananProses->nip_petugas = 'eBPHTB';
                                        }
                                        $DatPelayananProses->status_aktif = $proses->status_aktif;
                                        $DatPelayananProses->id_jenis_pelayanan_det = $ID_JENIS_PELAYANAN_DET;
                                        $DatPelayananProses->tampilkan = 'Y';
                                        $DatPelayananProses->id_role = $proses->id_role;
                                        $DatPelayananProses->nip_ttd = $proses->nip_ttd;
                                        $DatPelayananProses->ket_ttd = $proses->ket_ttd;
                                        $DatPelayananProses->jabatan_ttd = $proses->jabatan_ttd;

                                        if ($DatPelayananProses->save()) {
                                            // Log Update #09
                                            array_push($pelayanan_proses, $DatPelayananProses);
                                        } else {
                                            // Log Update #10
                                            \DB::connection('coretax')->rollBack();
                                            return false;
                                            // return redirect("petugas/pelayanan");
                                        }
                                    }
                                }
                            } else {
                                // Log Update #11
                                $errs = [];
                                \DB::connection('coretax')->rollBack();
                                return false;
                            }
                        } else {
                            // Log Update #12
                            $errs = [];
                            \DB::connection('coretax')->rollBack();
                            return false;
                        }
                    }
                    // Log Update #13
                    \DB::connection('coretax')->commit();
                    return true;
                    // $cetak_dokumen_bphtb = $this->cetak_dokumen_bphtb($tmp_reg_detail->no_pelayanan);
                    array_push($pelayanan_data, $DatPelayanan);
                } else {
                    // Log Update #14
                    $errs = [];
                    \DB::connection('coretax')->rollBack();
                    return false;
                }
            }
            /*
            if (sizeof($pelayanan_data) == 2) {
                // $update_status_bphtb = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB')->where('id_nopd', $data_pengurangan[0]->id_nopd)->update([
                //     'id_status_sspd' => 99,
                // ]);
                // $update_status_bphtb = BPHTBNEW::where('id_nopd', $data_pengurangan[0]->id_nopd)->update([
                //     'id_status_sspd' => 99,
                // ]);

                // if ($update_status_bphtb == 1) {
                    \DB::connection('coretax')->commit();

                    return true;
                // } else {
                //     $errs = [];
                //     DB::rollback();
                //     return $errs;
                // }
            } else {
                $errs = [];
                \DB::connection('coretax')->rollBack();
                return false;
            }*/
        } catch (Throwable $e) {
            // Log Update #15
            $errs = [];
            \DB::connection('coretax')->rollBack();
            return false;
        }
    }

    public function generate_no_reg_pengurangan($data)
    {
        $generated = "SK/PENG/".$data["id_pelayanan"]."/".date("Y-m-d");
        return $generated;
    }

    public function edit_to_coretax($id_nopd)
    {
        $user = Auth::User();

        $tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd)->orderBy('no_pelayanan', 'DESC')->first();
        if (!$tmp_reg_detail) {
            return response()->json([
                "message" => "Data TMP Reg Detail dengan ID NOPD ini tidak ada!",
            ]);
        } else {
            $tmp_reg = TmpReg::where("id_pelayanan", $tmp_reg_detail->id_pelayanan)
            ->first();
        }

        $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                            ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $id_nopd)->first();

            // First Update TMP REG Proses
            $dat_pelayanan = DB::select("SELECT * FROM BPHTB_TBL_DAT_PELAYANAN x WHERE x.NO_PELAYANAN = '".$tmp_reg_detail->no_pelayanan."'");

            // if($bphtb->id_jenis_objek == 2 || $bphtb->bphtb_harus_dibayar_sspd == 0){
            //     $banks = DatPembayaran::where("id_nopd", $id_nopd)->first();
            // } elseif($bphtb->is_pembebasan == 1){
            //     $banks = DatPembayaran::where("id_nopd", $id_nopd)->first();
            // } else{
                // $mbayarpajak = MBayarPajak::where('kode', $id_nopd)->first();
                // $banks = DatPembayaran::where("kode_bayar", $mbayarpajak->kodebayar)->first();
                $banks = DatPembayaran::where("id_nopd", $id_nopd)->first();
            // }

                $dual_s = DB::connection('coretax')->select('SELECT DAT_PELAYANAN_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];

                $jnsplyndtl = (int)substr($bphtb->id_jenis_pelayanan_det, strlen($bphtb->id_jenis_pelayanan_det) - 1, strlen($bphtb->id_jenis_pelayanan_det));

                if ($bphtb->is_pembebasan == 1) {
                    $dokpel =  DB::connection('coretax')->select('SELECT * FROM REF_TEMPLATE_DOKUMEN_PEL
                    JOIN DAT_DOKUMEN ON DAT_DOKUMEN.ID_JENIS_DOKUMEN = REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                    WHERE REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 18
                    AND REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 0 AND DAT_DOKUMEN.ID_NOPD = '.$id_nopd);
                } elseif($bphtb->id_jenis_objek == 2) {
                    $dokpel =  DB::connection('coretax')->select('SELECT * FROM REF_TEMPLATE_DOKUMEN_PEL
                    JOIN DAT_DOKUMEN ON DAT_DOKUMEN.ID_JENIS_DOKUMEN = REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                    WHERE REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 1
                    AND REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 1 AND DAT_DOKUMEN.ID_NOPD = '.$id_nopd);
                } else {
                    $dokpel =  DB::connection('coretax')->select('SELECT * FROM REF_TEMPLATE_DOKUMEN_PEL
                    JOIN DAT_DOKUMEN ON DAT_DOKUMEN.ID_JENIS_DOKUMEN = REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                    WHERE REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 1
                    AND REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 0 AND DAT_DOKUMEN.ID_NOPD = '.$id_nopd);
                }

                foreach ($dokpel as $dok) {
                    $id_jenis_dokumen = $dok->id_jenis_dokumen;
                    $id_template_dok_pel = $dok->id_template_dok_pel;
                    if($dok->ket_optional == 1){
                        $flag_upload = 'Y';
                    }else{
                        $flag_upload = 'N';
                    }
                    $getFile = DokumenPendukungCoreTax::where('id_nopd', $id_nopd)->where('id_jenis_dokumen', $id_jenis_dokumen)->first();
                    // if(isset($getFile->path_dokumen)
                    $path_file = $getFile->path_dokumen ?? "-";
                    $file_name = $getFile->file_name ?? "-";
                    $tgl_rekam = date('Y-m-d H:i:s');
                    $no_pelayanan = $tmp_reg_detail->no_pelayanan;
                    $DatPelayanan = DatPelayanan::where("no_pelayanan", $no_pelayanan)->first();
                    $DatPelayananDetail = DatPelayananDetail::where("no_pelayanan", $no_pelayanan)->first();

                    // DatPelayananLampiran::where('id_pelayanan', $DatPelayanan->id_pelayanan)->where('id_jenis_dokumen', $id_jenis_dokumen)->update([
                    //     "path_file" => $path_file,
                    //     "file_name" => str_replace("HCP://", "", $file_name),
                    //     "tgl_rekam" => $tgl_rekam,
                    // ]);
                    // \DB::connection('coretax')->commit();

                    $insFileCore = new DatPelayananLampiran;
                    $insFileCore->id_pelayanan_detail = $DatPelayananDetail->id_pelayanan_detail;
                    $insFileCore->id_pelayanan = $DatPelayananDetail->id_pelayanan;
                    $insFileCore->id_jenis_dokumen = $id_jenis_dokumen;
                    $insFileCore->no_pelayanan = $DatPelayananDetail->no_pelayanan;
                    $insFileCore->path_file = $path_file;
                    $insFileCore->file_name = str_replace("HCP://", "", $file_name);
                    $insFileCore->nip_petugas = 'eBPHTB';
                    $insFileCore->id_template_dok_pel = $id_template_dok_pel;
                    $insFileCore->flag_upload = $flag_upload;
                    $sukses = $insFileCore->save();
                }

                if($sukses) {
                    return true;
                } else {
                    return false;
                }
                $cetak_dokumen_bphtb = $this->cetak_dokumen_bphtb($tmp_reg_detail->no_pelayanan);
    }

    public function edit_to_coretax_pengurangan($id_nopd)
    {
        $user = Auth::User();
        $tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd[0]->id_nopd)->where('id_jenis_pelayanan', 11007)->first();
        if (!$tmp_reg_detail) {
            return response()->json([
                "message" => "Data TMP Reg Detail dengan ID NOPD ini tidak ada!",
            ]);
        } else {
            $tmp_reg = TmpReg::where("id_pelayanan", $tmp_reg_detail->id_pelayanan)
            ->first();
        }

        $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                            ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                            ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $id_nopd[0]->id_nopd)->first();

            // First Update TMP REG Proses
            $dat_pelayanan = DB::select("SELECT * FROM BPHTB_TBL_DAT_PELAYANAN x WHERE x.NO_PELAYANAN = '".$tmp_reg_detail->no_pelayanan."'");

                $dual_s = DB::connection('coretax')->select('SELECT DAT_PELAYANAN_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];

                $jnsplyndtl = (int)substr($bphtb->id_jenis_pelayanan_det, strlen($bphtb->id_jenis_pelayanan_det) - 1, strlen($bphtb->id_jenis_pelayanan_det));

                if($bphtb->is_pengurangan == 1) {
                    $dokpel =  DB::connection('coretax')->select('SELECT * FROM REF_TEMPLATE_DOKUMEN_PEL
                    JOIN DAT_DOKUMEN ON DAT_DOKUMEN.ID_JENIS_DOKUMEN = REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                    WHERE REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7 AND REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = '. $jnsplyndtl .'
                    AND DAT_DOKUMEN.ID_NOPD = '.$id_nopd[0]->id_nopd);
                }

                foreach ($dokpel as $dok) {
                    $id_jenis_dokumen = $dok->id_jenis_dokumen;
                    $id_template_dok_pel = $dok->id_template_dok_pel;
                    if($dok->ket_optional == 1){
                        $flag_upload = 'Y';
                    }else{
                        $flag_upload = 'N';
                    }
                    $getFile = DokumenPendukungCoreTax::where('id_nopd', $id_nopd[0]->id_nopd)->where('id_jenis_dokumen', $id_jenis_dokumen)->first();
                    // if(isset($getFile->path_dokumen)
                    $path_file = $getFile->path_dokumen ?? "-";
                    $file_name = $getFile->file_name ?? "-";
                    $tgl_rekam = date('Y-m-d H:i:s');
                    $no_pelayanan = $tmp_reg_detail->no_pelayanan;
                    $DatPelayanan = DatPelayanan::where("no_pelayanan", $no_pelayanan)->first();
                    $DatPelayananDetail = DatPelayananDetail::where("no_pelayanan", $no_pelayanan)->first();

                    $insFileCore = new DatPelayananLampiran;
                    $insFileCore->id_pelayanan_detail = $DatPelayananDetail->id_pelayanan_detail;
                    $insFileCore->id_pelayanan = $DatPelayananDetail->id_pelayanan;
                    $insFileCore->id_jenis_dokumen = $id_jenis_dokumen;
                    $insFileCore->no_pelayanan = $DatPelayananDetail->no_pelayanan;
                    $insFileCore->path_file = $path_file;
                    $insFileCore->file_name = str_replace("HCP://", "", $file_name);
                    $insFileCore->nip_petugas = 'eBPHTB';
                    $insFileCore->id_template_dok_pel = $id_template_dok_pel;
                    $insFileCore->flag_upload = $flag_upload;
                    $sukses = $insFileCore->save();
                }

                if($sukses) {
                    return true;
                } else {
                    return false;
                }
    }

    private function cetak_dokumen_bphtb($no_pelayanan) {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            // CURLOPT_URL => "http://10.15.90.117/api/v1/bphtb/cetak-dokumen?no_pelayanan=" .$no_pelayanan,
            // CURLOPT_URL => "http://10.15.90.21:8082/app-staging/api/v1/bphtb/cetak-dokumen?no_pelayanan=" .$no_pelayanan,
             CURLOPT_URL => "https://coretax.jakarta.go.id/app/api/v1/bphtb/cetak-dokumen?no_pelayanan=" .$no_pelayanan,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                "cache-control: no-cache",
                "content-type: application/x-www-form-urlencoded",
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);
        $objects = json_decode($response, true);

        return $objects;
    }

    public function inject_tmp_reg_2($id_nopd, $id_jenis_pelayanan, $id_jenis_pelayanan_det) {

        $user = Auth::User();
        $bphtb = BPHTBNEW::where('id_nopd', $id_nopd)->first();

        $tmp_reg_detail = TmpRegDetail::where("ID_NOPD", $id_nopd)->where('id_jenis_pelayanan', '=', $id_jenis_pelayanan)->first();


        try{
            \DB::beginTransaction();

            if($tmp_reg_detail == null) {

                $tmp_reg_detail = TmpRegDetail::where("ID_NOPD", $id_nopd)->first();
                $tmp_reg = TmpReg::where("id_pelayanan", $tmp_reg_detail->id_pelayanan)->first();

                $dual_tmp_reg = DB::select('SELECT SEQ_TMP_REG.NEXTVAL AS NEXTID FROM DUAL')[0];

                $pelayanan = array(
                    'id_pelayanan' => $dual_tmp_reg->nextid,
                    'tgl_perkiraan_selesai' => $tmp_reg->tgl_perkiraan_selesai,
                    'id_npwpd' => $tmp_reg->id_npwpd,
                    'id_unit' => 61,
                    'id_jenis_pajak' => $tmp_reg->id_jenis_pajak,
                    'id_jenis_pelayanan' => $tmp_reg_detail->id_jenis_pelayanan,
                    'id_jenis_pelayanan_det' => $tmp_reg_detail->id_jenis_pelayanan_det,
                    'no_pelayanan' => $tmp_reg_detail->no_pelayanan,
                    'nip_petugas' => $bphtb->nik_ppat,
                    'tgl_pelayanan' => $tmp_reg->tgl_pelayanan,
                    'tgl_surat_permohonan' => $tmp_reg->tgl_surat_permohonan,
                    'no_srt_permohonan' => $tmp_reg->no_srt_permohonan,
                    'keterangan' => $tmp_reg->keterangan,
                    'catatan_pelayanan' => $tmp_reg->catatan_pelayanan,
                    'nama_pemohon' => $tmp_reg->nama_pemohon,
                    'alamat_pemohon' => $tmp_reg->alamat_pemohon,
                    'id_kolektif' => $tmp_reg->id_kolektif,
                );
                // dd($pelayanan);
                $pelayanan_detail = array(
                    'id_npwpd' => $tmp_reg_detail->id_npwpd,
                    'id_unit' => 61,
                    // 'id_pelayanan' => $pelayanan->id_pelayanan,
                    'id_jenis_pajak' => $tmp_reg_detail->id_jenis_pajak,
                    'id_jenis_pelayanan' => $tmp_reg_detail->id_jenis_pelayanan,
                    'id_jenis_pelayanan_det' => $tmp_reg_detail->id_jenis_pelayanan_det,
                    'no_pelayanan' => $tmp_reg_detail->no_pelayanan,
                    'nip_petugas' => $bphtb->nik_ppat,
                    'nopd' => $tmp_reg_detail->nopd,
                    'nopd_new' => $tmp_reg_detail->nopd_new,
                    'nop_pbb' => $tmp_reg_detail->nop_pbb,
                );

                $DatPelayananTmp = TmpReg::firstOrCreate($pelayanan);

                $pelayanan_detail = array_merge($pelayanan_detail, array('id_pelayanan' => $DatPelayananTmp->id_pelayanan, 'id_nopd' => $id_nopd));

                $DatPelayananDetail = TmpRegDetail::firstOrCreate($pelayanan_detail);

                $unit_id = str_pad(\Auth::user()->kantorid, 4, 0, STR_PAD_LEFT); // 4
                $jenispajak = str_pad(11, 2, 0, STR_PAD_LEFT); //2
                $jenispelayanan = str_pad(1, 2, 0, STR_PAD_LEFT); //2
                $tahunbulan = date('ym');
                $format = "$unit_id$jenispajak$jenispelayanan$tahunbulan";
                $nopel = DatPenomoran::generateNomor('NOPEL', $format, 4);

                if ($DatPelayananTmp->id_jenis_pelayanan == 11001) {
                    TmpRegDetail::where('id_nopd', $id_nopd)->where('id_jenis_pelayanan', $DatPelayananTmp->id_jenis_pelayanan)
                        ->update([
                            'no_pelayanan' => $tmp_reg_detail->no_pelayanan,
                            'id_jenis_pelayanan' => $id_jenis_pelayanan,
                            'id_jenis_pelayanan_det' => $id_jenis_pelayanan_det,
                    ]);

                    TmpRegDetail::where('id_nopd', $id_nopd)->where('id_pelayanan', $DatPelayananTmp->id_pelayanan)
                        ->update([
                            'no_pelayanan' => $nopel,
                            'id_jenis_pelayanan' => 11001,
                            'id_jenis_pelayanan_det' => 1100100,
                    ]);

                    TmpReg::where('id_pelayanan', $tmp_reg->id_pelayanan)->where('id_jenis_pelayanan', $DatPelayananTmp->id_jenis_pelayanan)
                        ->update([
                            'no_pelayanan' => $tmp_reg_detail->no_pelayanan,
                            'id_jenis_pelayanan' => $id_jenis_pelayanan,
                            'id_jenis_pelayanan_det' => $id_jenis_pelayanan_det,
                    ]);

                    TmpReg::where('id_pelayanan', $DatPelayananTmp->id_pelayanan)
                        ->update([
                            'no_pelayanan' => $nopel,
                            'id_jenis_pelayanan' => 11001,
                            'id_jenis_pelayanan_det' => 1100100,
                    ]);

                } elseif ($DatPelayananTmp->id_jenis_pelayanan == 11007) {
                    TmpRegDetail::where('id_nopd', $id_nopd)->where('id_pelayanan', $DatPelayananTmp->id_pelayanan)
                        ->update([
                            'no_pelayanan' => $nopel,
                            'id_jenis_pelayanan' => 11001,
                            'id_jenis_pelayanan_det' => 1100100,
                    ]);

                    TmpReg::where('no_pelayanan', $tmp_reg->no_pelayanan)->where('id_pelayanan', $DatPelayananTmp->id_pelayanan)
                        ->update([
                            'no_pelayanan' => $nopel,
                            'id_jenis_pelayanan' => 11001,
                            'id_jenis_pelayanan_det' => 1100100,
                    ]);
                } elseif ($DatPelayananTmp->id_jenis_pelayanan == 11015) {
                    TmpRegDetail::where('id_nopd', $id_nopd)->where('id_pelayanan', $DatPelayananTmp->id_pelayanan)
                        ->update([
                            'no_pelayanan' => $nopel,
                            'id_jenis_pelayanan' => 11001,
                            'id_jenis_pelayanan_det' => 1100100,
                    ]);

                    TmpReg::where('no_pelayanan', $tmp_reg->no_pelayanan)->where('id_pelayanan', $DatPelayananTmp->id_pelayanan)
                        ->update([
                            'no_pelayanan' => $nopel,
                            'id_jenis_pelayanan' => 11001,
                            'id_jenis_pelayanan_det' => 1100100,
                    ]);
                }
            }

            $tmp_reg_detail = TmpRegDetail::where("ID_NOPD", $id_nopd)->where('id_jenis_pelayanan', '=', $id_jenis_pelayanan)->first();

            $tmp_reg = TmpReg::where("id_pelayanan", $tmp_reg_detail->id_pelayanan)->first();

            if($tmp_reg == null) {
                if($id_jenis_pelayanan == 11001) {
                    if($bphtb->is_pengurangan == 1){
                        $tmp_reg_detail_pengurangan = TmpRegDetail::where("ID_NOPD", $id_nopd)->where('id_jenis_pelayanan', '=', 11007)->first();
                        $tmp_reg_pengurangan = TmpReg::where("id_pelayanan", $tmp_reg_detail_pengurangan->id_pelayanan)->first();
                    } elseif($bphtb->is_pembebasan == 2) {
                        $tmp_reg_detail_pengurangan = TmpRegDetail::where("ID_NOPD", $id_nopd)->where('id_jenis_pelayanan', '=', 11015)->first();
                        $tmp_reg_pengurangan = TmpReg::where("id_pelayanan", $tmp_reg_detail_pengurangan->id_pelayanan)->first();
                    }
                } else {
                    $tmp_reg_detail_pengurangan = TmpRegDetail::where("ID_NOPD", $id_nopd)->where('id_jenis_pelayanan', '=', 11001)->first();
                    $tmp_reg_pengurangan = TmpReg::where("id_pelayanan", $tmp_reg_detail_pengurangan->id_pelayanan)->first();
                }
                // dd($tmp_reg_detail_pengurangan);
                $pelayanan = array(
                    'id_pelayanan' => $tmp_reg_detail->id_pelayanan,
                    'tgl_perkiraan_selesai' => $tmp_reg_pengurangan->tgl_perkiraan_selesai,
                    'id_npwpd' => $tmp_reg_detail_pengurangan->id_npwpd,
                    'id_unit' => 61,
                    'id_jenis_pajak' => $tmp_reg_detail->id_jenis_pajak,
                    'id_jenis_pelayanan' => $id_jenis_pelayanan,
                    'id_jenis_pelayanan_det' => $tmp_reg_detail->id_jenis_pelayanan_det,
                    'no_pelayanan' => $tmp_reg_detail->no_pelayanan,
                    'nip_petugas' => $bphtb->nik_ppat,
                    'tgl_pelayanan' => $tmp_reg_pengurangan->tgl_pelayanan,
                    'tgl_surat_permohonan' => $tmp_reg_pengurangan->tgl_surat_permohonan,
                    'no_srt_permohonan' => "0",
                    'keterangan' => "-",
                    'catatan_pelayanan' => $tmp_reg_pengurangan->catatan_pelayanan,
                    'nama_pemohon' => $tmp_reg_pengurangan->nama_pemohon,
                    'alamat_pemohon' => $tmp_reg_pengurangan->alamat_pemohon,
                    'id_kolektif' => $tmp_reg_pengurangan->id_kolektif,
                );
                $DatPelayananTmp=TmpReg::firstOrCreate($pelayanan);
            }

            \DB::commit();
        } catch (Throwable $e) {
            \DB::rollBack();
        }
    }

    public function inject_tmp_reg($id_nopd, $id_jenis_pelayanan) {
        $user = Auth::User();

        if($id_jenis_pelayanan == 11001) {
            $tmp_reg_detail = TmpRegDetail::where("ID_NOPD", $id_nopd)->where('id_jenis_pelayanan', '=', 11001)->first();
            $tmp_reg = TmpReg::where("id_pelayanan", $tmp_reg_detail->id_pelayanan)->first();
        } else {
            $tmp_reg_detail = TmpRegDetail::where("ID_NOPD", $id_nopd)->where('id_jenis_pelayanan', '=', 11007)->first();
            $tmp_reg = TmpReg::where("id_pelayanan", $tmp_reg_detail->id_pelayanan)->first();
        }

        if($tmp_reg == null) {
            if($id_jenis_pelayanan == 11001) {
                $tmp_reg_detail_pengurangan = TmpRegDetail::where("ID_NOPD", $id_nopd)->where('id_jenis_pelayanan', '=', 11007)->first();
                $tmp_reg_pengurangan = TmpReg::where("id_pelayanan", $tmp_reg_detail_pengurangan->id_pelayanan)->first();
            } else {
                $tmp_reg_detail_pengurangan = TmpRegDetail::where("ID_NOPD", $id_nopd)->where('id_jenis_pelayanan', '=', 11001)->first();
                $tmp_reg_pengurangan = TmpReg::where("id_pelayanan", $tmp_reg_detail_pengurangan->id_pelayanan)->first();
            }
            // dd($tmp_reg_detail_pengurangan);
            $pelayanan = array(
                'id_pelayanan' => $tmp_reg_detail->id_pelayanan,
                'tgl_perkiraan_selesai' => $tmp_reg_pengurangan->tgl_perkiraan_selesai,
                'id_npwpd' => $tmp_reg_detail_pengurangan->id_npwpd,
                'id_unit' => 61,
                'id_jenis_pajak' => $tmp_reg_detail->id_jenis_pajak,
                'id_jenis_pelayanan' => $id_jenis_pelayanan,
                'id_jenis_pelayanan_det' => $tmp_reg_detail->id_jenis_pelayanan_det,
                'no_pelayanan' => $tmp_reg_detail->no_pelayanan,
                'nip_petugas' => $user->nik,
                'tgl_pelayanan' => $tmp_reg_pengurangan->tgl_pelayanan,
                'tgl_surat_permohonan' => $tmp_reg_pengurangan->tgl_surat_permohonan,
                'no_srt_permohonan' => "0",
                'keterangan' => "-",
                'catatan_pelayanan' => $tmp_reg_pengurangan->catatan_pelayanan,
                'nama_pemohon' => $tmp_reg_pengurangan->nama_pemohon,
                'alamat_pemohon' => $tmp_reg_pengurangan->alamat_pemohon,
                'id_kolektif' => $tmp_reg_pengurangan->id_kolektif,
            );
            $DatPelayananTmp=TmpReg::firstOrCreate($pelayanan);
            \DB::commit();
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
}
