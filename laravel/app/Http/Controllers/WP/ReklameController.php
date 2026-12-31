<?php

namespace App\Http\Controllers\WP;

use App\Exports\RekapObjekPajak;
use App\Helpers\HCPHelper;
use App\Helpers\MyHelper as HelpersMyHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\BillReklame;
use App\Model\CaraBayar;
use App\Model\MBayarPajak;
use App\Model\DBayarPajak;
use App\Model\RefReklJenis;
use App\Model\RefStatusLokasi;
use App\Model\RefReklTipe;
use App\Model\Pelayanan;
use App\Model\RefReklame;
use App\Model\RekDetailPerpanjangan;
use App\Model\RefReklameObj;
use App\Model\RefLetakReklame;
use App\Model\RefBiroReklame;
use App\Model\PelayananPetugas;
// use Illuminate\Support\Facades\Crypt;
use App\Model\MasterPelayanan;
use App\Model\MasterPelayananHistory;
use App\Model\DPelayananReklame;
use App\Model\DPelayananReklameHistory;
use App\Model\DPendukungPelayanan;
use App\Model\RefWilayahPbb;
use App\Model\RefStsPelayanan;
use App\Model\RekStandarNK;
use App\Mail\PelayananOTP;
use App\Model\Kantor;
use App\Model\RefReklameSkpdAkhir;
use App\Model\Thread;
use Illuminate\Support\Facades\Validator;

// model dan helper VA
use App\Model\JenisPajak;
use App\Model\RefCaraBayar;
use App\Model\RefPetunjukBayar;
use App\Helpers\VirtualAccountHelper;
use App\Model\DPelayananReklameBiro;
use App\Model\Reklame\RefLebihBayar;
use App\Model\Reklame\RefReklameSkpdLb;
use App\Model\Reklame\RefReklameWilayahPbb;
use App\Model\Reklame\RefReklWilayahPbb;
use App\Model\Reklame\RefWpPemilik;
use App\Model\SimulasiPajakReklame;
use Auth, DB, PDF, Mail, QrCode, DateTime;
use Exception;
use LDAP\Result;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
use App\Model\SurveiLayanan;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Carbon\Carbon;
use Illuminate\Support\Str;
use PhpParser\Node\Stmt\Return_;
use Yajra\DataTables\Facades\DataTables;

use MyHelper;

class ReklameController extends Controller
{
    const KDJENISREF = 8;
    const BERDASARKAN_SKPD = 'skpd';
    const BERDASARKAN_KODEBAYAR = 'kodebayar';
    const STATUS_BLM_TERBAYARKAN = 'Belum Terbayarkan';
    const STATUS_TAGIHAN_BELUM_DIBAYAR = 'Tagihan Belum Dibayar';
    const JENIS_PEMBAYARAN_KODE_BAYAR = 'KODE BAYAR';

    public function __construct()
    {
        $this->middleware('auth:web');
    }

    public function index()
    {
        $user = Auth::User();

        $title = 'Pajak Reklame';
        $objects = RefReklameObj::select('vw_ref_reklame_obj.nopd', 'vw_ref_reklame_obj.luas', 'vw_ref_reklame_obj.alamat_pasang', 'vw_ref_reklame_obj.teks', 'vw_ref_reklame_obj.pemilik', 'vw_ref_reklame_obj.akhirpasang')
            // ->join('vw_ref_reklame_skpd_akhir', 'vw_ref_reklame_obj.nopd', '=', 'vw_ref_reklame_skpd_akhir.nopd')
            ->whereRaw("(vw_ref_reklame_obj.NO_KTP='$user->nik_npwp_nokehakiman' OR vw_ref_reklame_obj.NPWP_PUSAT='$user->nik_npwp_nokehakiman')")
            ->orderBy('vw_ref_reklame_obj.akhirpasang', 'asc')
            // ->where('vw_ref_rekl.rn', '=', 1)
            ->get();
        // $objects = null;
        // dd(json_encode($objects));
        $jenisPelayanan = Pelayanan::where('statusaktif', 1)->whereHas('persyaratans', function ($q) {
            $q->where('jenispersyaratan', self::KDJENISREF);
        })->select('pelayananid', 'pelayanan')->orderBy('pelayananid')->get();

        return view('wp.reklame.index', compact('user', 'title', 'jenisPelayanan', 'objects'));
    }

    public function get_objek_pajak(Request $request)
    {
        $columns = array(
            0 => 'no',
            1 => 'nopd',
            2 => 'luas',
            3 => 'alamat_pasang',
            4 => 'teks',
            5 => 'pasang_akhir',
            6 => 'status',
        );
        $user = Auth::User();

        // $query = RefReklameObj::select('vw_ref_reklame_obj.nopd', 'vw_ref_reklame_obj.luas', 'vw_ref_reklame_obj.alamat_pasang', 'vw_ref_reklame_obj.teks', 'vw_ref_reklame_obj.pemilik', 'vw_ref_reklame_obj.akhirpasang', 'vw_ref_reklame_skpd_akhir.nomorpenetapan' )
        //         ->join('vw_ref_reklame_skpd_akhir', 'vw_ref_reklame_obj.nopd', '=', 'vw_ref_reklame_skpd_akhir.nopd')
        //         ->whereRaw("(vw_ref_reklame_obj.NO_KTP='$user->nik_npwp_nokehakiman' OR vw_ref_reklame_obj.NPWP_PUSAT='$user->nik_npwp_nokehakiman')");

        $query = RefReklameSkpdAkhir::select('vw_ref_reklame_skpd_akhir.nopd', 'vw_ref_reklame_skpd_akhir.luas', 'vw_ref_reklame_skpd_akhir.alamat_pasang', 'vw_ref_reklame_skpd_akhir.teks', 'vw_ref_reklame_skpd_akhir.pemilik', 'vw_ref_reklame_skpd_akhir.pasang_akhir', 'vw_ref_reklame_skpd_akhir.nomorpenetapan')
            // ->join('vw_ref_reklame_skpd_akhir', 'vw_ref_reklame_obj.nopd', '=', 'vw_ref_reklame_skpd_akhir.nopd')
            ->whereRaw("(vw_ref_reklame_skpd_akhir.NO_KTP='$user->nik_npwp_nokehakiman' OR vw_ref_reklame_skpd_akhir.NPWP_PUSAT='$user->nik_npwp_nokehakiman')")
            ->where('vw_ref_reklame_skpd_akhir.status_reklame', 'T');

        if (!empty($request->type)) {
            $search = $request->filter;
            if (!empty($request->filter['filter_nopd'])) {
                $query = $query->where('vw_ref_reklame_skpd_akhir.nopd', $request->filter['filter_nopd']);
            }
            if (!empty($request->filter['filter_skpd'])) {
                $query = $query->where('vw_ref_reklame_skpd_akhir.nomorpenetapan', $request->filter['filter_skpd']);
            }
            if (!empty($request->filter['filter_alamatpasang'])) {
                $query = $query->where('vw_ref_reklame_skpd_akhir.alamat_pasang', 'like', "%{$request->filter['filter_alamatpasang']}%");
            }
            if (!empty($request->filter['filter_teks'])) {
                $query = $query->where('vw_ref_reklame_skpd_akhir.teks', 'like', "%{$request->filter['filter_teks']}%");
            }

            if (!empty($request->filter['filter_date_start']) && !empty($request->filter['filter_date_end'])) {
                $query = $query->whereBetween('vw_ref_reklame_skpd_akhir.pasang_akhir', [Carbon::parse($request->filter['filter_date_start']), Carbon::parse($request->filter['filter_date_end'])]);
            }

            // if (!empty($request->filter['filter_keterlambatan_1'])) {
            //     $query = $query->whereRaw('trunc(months_between(sysdate,vw_ref_reklame_skpd_akhir.pasang_akhir)) >= 1 AND trunc(months_between(sysdate,vw_ref_reklame_skpd_akhir.pasang_akhir)) < 2');
            // } else {
            //     if (!empty($request->filter['filter_keterlambatan_2'])) {
            //         if (empty($request->filter['filter_keterlambatan_3'])) {
            //             $query = $query->whereRaw('trunc(months_between(sysdate,vw_ref_reklame_skpd_akhir.pasang_akhir)) >= 2 AND trunc(months_between(sysdate,vw_ref_reklame_skpd_akhir.pasang_akhir)) < 3');
            //         } else {
            //             $query = $query->whereRaw('trunc(months_between(sysdate,vw_ref_reklame_skpd_akhir.pasang_akhir)) >= 2');
            //         }
            //     } else {
            //         $query = $query->whereRaw('trunc(months_between(sysdate,vw_ref_reklame_skpd_akhir.pasang_akhir)) >= 3');
            //     }
            // }

            if (!empty($request->filter['filter_keterlambatan'])) {
                if ($request->filter['filter_keterlambatan'] == 'bdu') {
                    $query = $query->whereRaw('vw_ref_reklame_skpd_akhir.pasang_akhir <= sysdate');
                }else if ($request->filter['filter_keterlambatan'] == '1') {
                    $query = $query->where('vw_ref_reklame_skpd_akhir.pasang_akhir', '<=', Carbon::now()->addMonth())
                                    ->where('vw_ref_reklame_skpd_akhir.pasang_akhir', '>', Carbon::now());
                }else if($request->filter['filter_keterlambatan'] == '2') {
                    $query = $query->where('vw_ref_reklame_skpd_akhir.pasang_akhir', '<=', Carbon::now()->addMonth(2))
                                   ->where('vw_ref_reklame_skpd_akhir.pasang_akhir', '>', Carbon::now());
                }
            }
        } else {
            if (!empty($request->input('search.value'))) {
                $search = strtolower($request->input('search.value'));
                $query = $query->where(function ($query) use ($search) {
                    $query->whereRaw('lower(vw_ref_reklame_skpd_akhir.nopd) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(vw_ref_reklame_skpd_akhir.luas) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(vw_ref_reklame_skpd_akhir.alamat_pasang) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(vw_ref_reklame_skpd_akhir.teks) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(vw_ref_reklame_skpd_akhir.pemilik) LIKE (?)', "%{$search}%")
                        ->orWhereRaw("lower(vw_ref_reklame_skpd_akhir.nomorpenetapan) LIKE (?)", "%{$search}%")
                        ->orWhereRaw("lower(vw_ref_reklame_skpd_akhir.pasang_akhir) LIKE (?)", "%{$search}%");
                    // ->orWhereRaw("lower(d_pel_rek.nopolreklame) LIKE (?)", "%{$search}%")
                    // ->orWhereRaw("lower(d_pel_rek.nokavpasang) LIKE (?)", "%{$search}%")
                    // ->orWhereRaw("lower(d_pel_rek.keteranganreklame) LIKE (?)", "%{$search}%");
                });
            }
        }


        $total_record = $query->count();

        $limit = (empty($request->input('length'))) ? 0 : $request->input('length');
        $start = (empty($request->input('start'))) ? 0 : $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if ($order == 'no') {
            $order = 'pasang_akhir';
            $dir = 'asc';
        }

        $query = $query
            ->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir);

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($total_record),
            "recordsFiltered" => intval($total_record),
            "data" => $query->get(),
        );
        echo json_encode($json_data);
    }

    public function reklame_detail(Request $request)
    {
        $nopd = $request->nopd;
        $user = Auth::User();
        $object = RefReklameObj::select('nopd', 'luas', 'alamat_pasang', 'teks', 'pemilik', 'jenis', 'desc_streklame', 'unit_kewenangan')
            ->with('kantor')
            ->whereRaw("(NO_KTP='$user->nik_npwp_nokehakiman' OR NPWP_PUSAT='$user->nik_npwp_nokehakiman')")
            ->where('nopd', $nopd)
            ->first();
        $objectHistori = DB::select("SELECT A.*,
        (SELECT B.UNITKERJA FROM  TBL_REF_KANTOR B WHERE B.UNIT_KEWENANGAN_REKLAME=A.UNIT_KEWENANGAN ) UNITKERJA,
        (SELECT NAMAJENIS FROM  TBL_REF_KODE_JENIS_REKLAME C WHERE C.KDJNS=A.KDJENIS ) NAMAJENIS
        FROM VW_REF_REKLAME A WHERE A.nopd='$nopd'");

        // foreach ($objectHistori as $obj) {
        //     $obj->pasang_awal = fdate($obj->pasang_awal);
        //     $obj->pasang_akhir = fdate($obj->pasang_akhir);
        // }

        $data = [$object, $objectHistori, $nopd];
        return json_encode($data);
    }

    public function get_dtpembayaran(Request $request, $nopd = null)
    {
        $columns = array(
            0 => 'no',
            1 => 'no_skpd',
            2 => 'teks',
            3 => 'alamat_pasang',
            4 => 'luas',
            5 => 'keterangan',
        );

        // $totalPembayaran = BillReklame::with('mbayarpajak')->where('nopd', $nopd)->count();
        $totalPembayaran = BillReklame::leftJoin('tbl_m_bayar_pajak', 'vw_bill_reklame.no_skpd', '=', 'tbl_m_bayar_pajak.kode')->where('nopd', $nopd)->count();

        $totalFiltered = $totalPembayaran;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        if ($order == 'no') {
            $order = 'no_skpd';
            $dir = 'asc';
        }
        if (empty($request->input('search.value'))) {
            $pembayarans = BillReklame::leftJoin('tbl_m_bayar_pajak', 'vw_bill_reklame.no_skpd', '=', 'tbl_m_bayar_pajak.kode')->where('nopd', $nopd)
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $pembayaran = BillReklame::leftJoin('tbl_m_bayar_pajak', 'vw_bill_reklame.no_skpd', '=', 'tbl_m_bayar_pajak.kode')->where('nopd', $nopd)->where(function ($query) use ($search) {
                $query->whereRaw('lower(no_skpd) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(teks) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(alamat_pasang) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(luas) LIKE (?)', "%{$search}%");
            });
            $pembayarans = $pembayaran
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $totalFiltered = $pembayaran->count();
        }
        $data = array();
        foreach ($pembayarans as $object) {
            $object->total_bayar = "Rp. " . fnumber($object->total_bayar);
            if ($object->status_bayar == "SUDAH DIBAYAR") {
                $object->keterangan =
                    '<a href="/wp/reklame/get/bukti_pembayaran/' . $object->no_skpd . '" title="bukti" target="_blank" class="btn btn-block btn-success"> BUKTI LUNAS
                </a>';
            } else if ($object->status_bayar == "BELUM DIBAYAR" && !empty($object->mbayarpajak['kodebayar'])) {
                $object->keterangan =
                    '<a target="_blank" href="/wp/reklame/faktur/' . $object->no_skpd . '/' . $object->mbayarpajak['kodebayar'] . '" title="bukti" class="btn btn-block btn-warning"> Cetak Kode Bayar
                </a>';
            } else {
                $object->keterangan = '<a target="_blank" href="/wp/reklame/kodebayar/' . $object->nopd . '/' . $object->no_skpd . '" title="kodebayar" class="btn btn-block btn-primary">Buat Kode Bayar</a>';
            }
        }
        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPembayaran),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $pembayarans,
        );
        echo json_encode($json_data);
    }

    public function kodebayar($nopd, $no_skpd)
    {

        //$billReklame = BillReklame::where('no_skpd', $no_skpd)->first();

        $billReklame = DB::select("SELECT
        (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)+total_bayar) total_bayar, tambahan_denda, total_pajak, (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)) bunga_tlb, no_skpd_penetapan, jenis_surat, no_skpd FROM VW_BILL_REKLAME WHERE NO_SKPD='$no_skpd'")[0];



        if ($billReklame->jenis_surat == "STPD") {
            $dataWp = RefReklame::where('nomorpenetapan', $billReklame->no_skpd_penetapan)->first();
            $detailPembayaran = RefReklame::with('kodejenis')->where('nomorpenetapan', $billReklame->no_skpd_penetapan)->first();

            $vw_bill = new \StdClass;
            $vw_bill->total_bayar = $billReklame->total_bayar;
            $vw_bill->no_skpd = $billReklame->no_skpd;
            $vw_bill->jenis_surat = $billReklame->jenis_surat;
            $vw_bill->tambahan_denda = $billReklame->tambahan_denda;
            $vw_bill->total_pajak = $billReklame->total_pajak;
            $vw_bill->bunga_tlb = $billReklame->bunga_tlb;
        } else {
            $dataWp = RefReklame::where('nomorpenetapan', $no_skpd)->first();
            $detailPembayaran = RefReklame::with('kodejenis')->where('nomorpenetapan', $no_skpd)->first();

            $vw_bill = DB::select("SELECT
            (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)+total_bayar) total_bayar, tambahan_denda, total_pajak, (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)) bunga_tlb FROM VW_BILL_REKLAME WHERE NO_SKPD='$no_skpd'")[0];


            //pemghapusan krn covid19
            //$vw_bill = DB::select("SELECT total_pajak total_bayar FROM VW_BILL_REKLAME WHERE NO_SKPD='$no_skpd'")[0];
        }

        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();

        return view('wp.reklame.kodebayar', compact('dataWp', 'detailPembayaran', 'carabayar', 'vw_bill'));
    }

    public function generateKodeBayar(Request $request, $nopd, $no_skpd)
    {
        $user = auth()->user();
        $jenis_surat = $request->input('jenis_surat');
        $adminFee = config('bprd.bayar.va.adminfee');
        if ($jenis_surat == "STPD") {
            // $vw_bill = BillReklame::where('no_skpd', $no_skpd)
            //     ->where('status_bayar', 'BELUM DIBAYAR')
            //     ->where('jenis_surat', "STPD")
            //     ->first();

            $vw_bill = DB::select("SELECT
            (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)+total_bayar) total_bayar, tambahan_denda, total_pajak, (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)) bunga_tlb, no_skpd_penetapan FROM VW_BILL_REKLAME WHERE NO_SKPD='$no_skpd'")[0];

            $detailPembayaran = RefReklame::with('kodejenis')->where('nomorpenetapan', $vw_bill->no_skpd_penetapan)->first();
            $dataWp = RefReklame::where('nomorpenetapan', $vw_bill->no_skpd_penetapan)->first();

            $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();

            $kodebayar = kodebayar("8");

            $mbayarpajak = new MBayarPajak;
            $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
            $mbayarpajak->kodebayar = $kodebayar;
            $mbayarpajak->kode = $no_skpd;
            $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
            $mbayarpajak->userid = $user->userid;
            $mbayarpajak->carabayarid = $request->bank;
            $mbayarpajak->status = 0;
            $mbayarpajak->sspd_input = 'WP';
            if ($mbayarpajak->save()) {
                $dbayarpajak = new DBayarPajak;
                $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
                $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                $dbayarpajak->pajakuserid = $user->userid;
                $dbayarpajak->nilai = $vw_bill->total_bayar;
                $dbayarpajak->thnpajak = date("Y", strtotime($detailPembayaran->pasang_akhir));
                $dbayarpajak->masapajak = date("m", strtotime($detailPembayaran->pasang_akhir));
                $dbayarpajak->tanggal = date('Ymd');
                $dbayarpajak->pokok = $vw_bill->total_pajak;
                $dbayarpajak->bunga = $vw_bill->tambahan_denda;
                $dbayarpajak->denda = $vw_bill->bunga_tlb;
                $dbayarpajak->sanksi = 0;
                $dbayarpajak->nopd = $nopd;
                $dbayarpajak->npwpd = $detailPembayaran->npwpd;
                $dbayarpajak->no_skpd = $no_skpd;
                $dbayarpajak->kd_rekening = $detailPembayaran->kodejenis->kd_rekening;
                $dbayarpajak->kd_bunga = $detailPembayaran->kodejenis->kd_bunga;
                $dbayarpajak->kd_denda = $detailPembayaran->kodejenis->kd_denda;
                $dbayarpajak->kd_sanksi = $detailPembayaran->kodejenis->kd_sanksi;
                $dbayarpajak->nama_objek = $detailPembayaran->pemilik;
                $dbayarpajak->alamat_objek = $detailPembayaran->alamat_pemilik;
                if ($dbayarpajak->save()) {
                    $pdf = PDF::loadView('wp.reklame.invoice', compact('dataWp', 'dbayarpajak', 'mbayarpajak', 'vw_bill'));
                    return $pdf->stream('invoice_preview.pdf', ['Attachment' => 0]);
                } else {
                    session()->flash('error', 'Generate Kode Bayar Reklame gagal.');
                }
            }

            return;
        }

        $detailPembayaran = RefReklame::with('kodejenis')->where('nomorpenetapan', $no_skpd)->first();

        $dataWp = RefReklame::where('nomorpenetapan', $no_skpd)->first();

        //--perbaikan denda tlb yang selisih---- 18 Mar 2020
        // $vw_bill = DB::select("SELECT
        // (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)+total_bayar) total_bayar, tambahan_denda, total_pajak FROM VW_BILL_REKLAME WHERE NO_SKPD='$no_skpd'")[0];

        $vw_bill = DB::select("SELECT (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)+total_bayar) total_bayar, tambahan_denda, total_pajak, (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)) bunga_tlb FROM VW_BILL_REKLAME WHERE NO_SKPD='$no_skpd'")[0];

        //penghapusan sanksi adm krn covid19
        // $vw_bill = DB::select("SELECT total_pajak total_bayar, 0 tambahan_denda, total_pajak, 0 bunga_tlb FROM VW_BILL_REKLAME WHERE NO_SKPD='$no_skpd'")[0];

        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();

        $kodebayar = kodebayar("8");

        $env = config('app.env');

        $mbayarpajak = new MBayarPajak;
        $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
        $mbayarpajak->kodebayar = $kodebayar;
        $mbayarpajak->kode = $no_skpd;
        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
        $mbayarpajak->userid = $user->userid;
        $mbayarpajak->carabayarid = $request->bank;
        $mbayarpajak->status = 0;
        if($request->bank == 84 || $request->bank == 83) {
            $mbayarpajak->status = 3;
        }
        //
        $mbayarpajak->sspd_input = 'WP';
        if ($mbayarpajak->save()) {
            $dbayarpajak = new DBayarPajak;
            $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
            $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
            $dbayarpajak->pajakuserid = $user->userid;
            $dbayarpajak->nilai = $vw_bill->total_bayar;
            $dbayarpajak->thnpajak = date("Y", strtotime($detailPembayaran->pasang_akhir));
            $dbayarpajak->masapajak = date("m", strtotime($detailPembayaran->pasang_akhir));
            $dbayarpajak->tanggal = date('Ymd');
            $dbayarpajak->pokok = $vw_bill->total_pajak;
            $dbayarpajak->bunga = $vw_bill->tambahan_denda;
            $dbayarpajak->denda = $vw_bill->bunga_tlb;
            $dbayarpajak->sanksi = 0;
            $dbayarpajak->nopd = $nopd;
            $dbayarpajak->npwpd = $detailPembayaran->npwpd;
            $dbayarpajak->no_skpd = $no_skpd;
            $dbayarpajak->kd_rekening = $detailPembayaran->kodejenis->kd_rekening;
            $dbayarpajak->kd_bunga = $detailPembayaran->kodejenis->kd_bunga;
            $dbayarpajak->kd_denda = $detailPembayaran->kodejenis->kd_denda;
            $dbayarpajak->kd_sanksi = $detailPembayaran->kodejenis->kd_sanksi;
            $dbayarpajak->nama_objek = $detailPembayaran->pemilik;
            $dbayarpajak->alamat_objek = $detailPembayaran->alamat_pemilik;
            if ($dbayarpajak->save()) {
                if($request->bank == 84) {
                    if(!empty($dataWp) || !empty($vw_bill)) {
                        $tanggal = date("Y-m-d");
                        $tgl_jth_tempo = date('Y-m-d', strtotime('+14 day', strtotime($tanggal)));
                        // $no_skpd = '-';

                        // DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                        // (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                        // [$mbayarpajak->kodebayar, substr($dataWp->pemilik, 0, 30), $tgl_jth_tempo, intval($vw_bill->total_bayar), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($dataWp->alamat_pemilik, 0, 45), $dbayarpajak->pokok, $dbayarpajak->bunga, $dbayarpajak->denda, $dbayarpajak->sanksi, str_replace(".", "", $dataWp->npwpd), str_replace(".", "", $dbayarpajak->nopd), $no_skpd, $dbayarpajak->thnpajak, $dbayarpajak->masapajak]);

                        if($env == 'production' || $env == 'staging') {
                            DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                            (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak)
                            VALUES
                            (:kode_bayar, :nm_wp, :tgl_jatuh_tempo, :pajak_yg_harus_dibayar, :kd_rekening, :kd_sanksi, :kd_bunga, :kd_denda, :alamat_wp, :nilai_pokok, :nilai_bunga, :nilai_denda, :nilai_sanksi, :npwpd, :nopd, :no_skpd, :thnpajak, :masapajak)',
                            [
                                ':kode_bayar' => $mbayarpajak->kodebayar,
                                ':nm_wp' => substr($dataWp->pemilik, 0, 30),
                                ':tgl_jatuh_tempo' => $tgl_jth_tempo,
                                ':pajak_yg_harus_dibayar' => intval($vw_bill->total_bayar),
                                ':kd_rekening' => $dbayarpajak->kd_rekening,
                                ':kd_sanksi' => $dbayarpajak->kd_sanksi,
                                ':kd_bunga' => $dbayarpajak->kd_bunga,
                                ':kd_denda' => $dbayarpajak->kd_denda,
                                ':alamat_wp' => substr($dataWp->alamat_pemilik, 0, 45),
                                ':nilai_pokok' => $dbayarpajak->pokok,
                                ':nilai_bunga' => $dbayarpajak->bunga,
                                ':nilai_denda' => $dbayarpajak->denda,
                                ':nilai_sanksi' => $dbayarpajak->sanksi,
                                ':npwpd' => str_replace(".", "", $dataWp->npwpd),
                                ':nopd' => str_replace(".", "", $dbayarpajak->nopd),
                                ':no_skpd' => $no_skpd,
                                ':thnpajak' => $dbayarpajak->thnpajak,
                                ':masapajak' => $dbayarpajak->masapajak
                            ]);
                        } else {
                            DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_SPOPD_DEV.BAPENDA.JAKARTA.GO.ID
                            (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                            [$mbayarpajak->kodebayar, substr($dataWp->pemilik, 0, 30), $tgl_jth_tempo, intval($vw_bill->total_bayar), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($dataWp->alamat_pemilik, 0, 45), $dbayarpajak->pokok, $dbayarpajak->bunga, $dbayarpajak->denda, $dbayarpajak->sanksi, str_replace(".", "", $dataWp->npwpd), str_replace(".", "", $dbayarpajak->nopd), $no_skpd, $dbayarpajak->thnpajak, $dbayarpajak->masapajak]);
                        }

                        $int = array(
                            "nama_bank" => 'DKI',
                            "tanggal_request" => date("Y-m-d"),
                            "user_id" => $this->_getUserId(),
                            "total_amount" => intval($vw_bill->total_bayar),
                            "data_billing" => [[
                                "kode_payment" => "2000",
                                "kode_billing" => $mbayarpajak->kodebayar,
                                "kd_jenis_pajak" => '08',
                                "nama_jenis_pajak" => 'Pajak Reklame',
                                "tanggal_jatuh_tempo" => $tgl_jth_tempo,
                                "nominal" => intval($vw_bill->total_bayar),
                                "nop" => str_replace(".", "", $nopd),
                                "no_skpd" => $no_skpd
                            ]]
                        );
                        $res = $this->create_va($int);
                        $json = json_decode($res, true);
                    } else {
                        return redirect('wp/reklame')->withErrors(["generate_fail" => "generate nomor virtual account gagal"]);
                    }
                }
                else if($request->bank == 83) {
                    $qrisResponse = null;
                    $status_qris = null;
                    $tanggal = date("Y-m-d");
                    $tgl_jth_tempo = date('Y-m-d', strtotime('+14 day', strtotime($tanggal)));
                    // $thn_pajak = substr($detailPembayaran->periode, 1, 4)


                    $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$no_skpd;$dbayarpajak->thnpajak' ORDER BY CREATED_DT DESC");
                    $dataWp= Auth::user();
                    $adminFee = config('bprd.bayar.qris.adminfee');
                    $limitQris = config('bprd.bayar.qris.limit');
                    $qrisResponse;

                    // DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_SPOPD_DEV.BAPENDA.JAKARTA.GO.ID
                    // (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, npwpd, nopd, no_skpd, thnpajak, masapajak) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    // [$mbayarpajak->kodebayar, substr($detailPembayaran->nama_op, 0, 30), date('Y-m-d', strtotime($detailPembayaran->d_jatuh_tempo)), intval($dbayarpajak->nilai), $dbayarpajak->kd_rekening, $dbayarpajak->kd_sanksi, $dbayarpajak->kd_bunga, $dbayarpajak->kd_denda, substr($detailPembayaran->alamat_op, 0, 45), $dbayarpajak->pokok, $dbayarpajak->bunga, $dbayarpajak->denda, str_replace(".", "", $detailPembayaran->npwp), str_replace(".", "", $detailPembayaran->nop), $no_skpd, $dbayarpajak->thnpajak, $dbayarpajak->masapajak]);

                    DB::insert('INSERT INTO SPOPD.KODE_BAYAR@DBLINK_POS
                    (kode_bayar, nm_wp, tgl_jatuh_tempo, pajak_yg_harus_dibayar, kd_rekening, kd_sanksi, kd_bunga, kd_denda, alamat_wp, nilai_pokok, nilai_bunga, nilai_denda, nilai_sanksi, npwpd, nopd, no_skpd, thnpajak, masapajak)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        $mbayarpajak->kodebayar,
                        substr($dataWp->pemilik, 0, 30),
                        $tgl_jth_tempo,
                        intval($vw_bill->total_bayar),
                        $dbayarpajak->kd_rekening,
                        $dbayarpajak->kd_sanksi,
                        $dbayarpajak->kd_bunga,
                        $dbayarpajak->kd_denda,
                        substr($dataWp->alamat_pemilik, 0, 45),
                        $dbayarpajak->pokok,
                        $dbayarpajak->bunga,
                        $dbayarpajak->denda,
                        $dbayarpajak->sanksi,
                        str_replace(".", "", $dataWp->npwpd),
                        str_replace(".", "", $dbayarpajak->nopd),
                        $dbayarpajak->no_skpd,
                        $dbayarpajak->thnpajak,
                        $dbayarpajak->masapajak
                    ]
                );

                    $tgl_jth_tempo= (new DateTime($tgl_jth_tempo))->setTime('23', '59', '59');

                    $is_tgl_jth_tempo = $tgl_jth_tempo < new DateTime();
                    $qrExpiry =  custom_date_diff(new DateTime(), $tgl_jth_tempo, 'minutes');
                    $penjumlahan = $dbayarpajak->pokok + $dbayarpajak->sanksi + $dbayarpajak->denda + $dbayarpajak->bunga;
                    if($is_tgl_jth_tempo == false && ($penjumlahan+$adminFee) <= $limitQris) {
                        $status_qris = 'skpd';
                        if(count($qrisData) > 0) {
                            $qrisResponse = json_decode($qrisData[0]->qris_result, true);

                            // Retry to get newer QR when bit 39 response != sukses
                            if(array_key_exists("39", $qrisResponse) && $qrisResponse["39"] != "00") {
                                $qrisResponse = getQris_skpd('913304', '100085', $no_skpd, $qrExpiry, $dataWp->userid, $dbayarpajak->thnpajak, $mbayarpajak->kodebayar, $status_qris);
                            }
                        } else if(count($qrisData) < 1) {
                            $qrisResponse = getQris_skpd('913304', '100085', $no_skpd, $qrExpiry, $dataWp->userid, $dbayarpajak->thnpajak, $mbayarpajak->kodebayar, $status_qris);
                            if(array_key_exists("status", $qrisResponse) && $qrisResponse["status"] == "error") return $qrisResponse;
                        }
                        if(array_key_exists("39", $qrisResponse)) {
                            if($qrisResponse["39"] == "00") {
                                $pdf = PDF::loadView('wp.reklame.invoice', compact('dataWp', 'dbayarpajak', 'mbayarpajak', 'vw_bill', 'qrisResponse'));
                                return $pdf->stream('invoice_preview.pdf', ['Attachment' => 0]);
                            } else {
                                Log::info('Gagal Generate QRIS');
                                Log::info($qrisResponse["39"]);
                                $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                                $mbayarpajak->kodebayar);
                                if($hapus){
                                    session()->flash('error', 'Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran');
                                } else {
                                    session()->flash('error', 'Kode Bayar Qris gagal dibuat');
                                }
                            }
                        }
                    } else {
                        $hapus = $this->deleteKodeBayar($mbayarpajak->bayarpajakid,
                        $mbayarpajak->kodebayar);
                        if($hapus){
                            session()->flash('error', 'Kode Bayar Qris gagal dibuat, silahkan coba lagi atau ubah metode pembayaran');
                        } else {
                            session()->flash('error', 'Kode Bayar Qris gagal dibuat');
                        }
                        session()->flash('error', 'Tagihan sudah jatuh tempo, sudah dibayar atau tagihan lebih dari Rp. 10.000.000,-');
                    }
                }

                // $history_va = $this->_getListActiveAndHistory()['history'][0];
                $history_va = $this->_getListActiveAndHistory()['active'];

                //ini di pindah karena ada bbrp bugs Undefined variable: carabayar utk carabayarid == 84
                //cek log tanggal 2023-07-31
                //contoh : 012307240802080
                $petunjukbayarvirtual1 = RefPetunjukBayar::where('carabayarid', 2)->where('parentid', 1)->orderBy('nomor', 'ASC')->get();
                $petunjukbayarvirtual2 = RefPetunjukBayar::where('carabayarid', 2)->where('parentid', 9)->orderBy('nomor', 'ASC')->get();
                $petunjukbayarvirtual3 = RefPetunjukBayar::where('carabayarid', 3)->where('parentid', 16)->orderBy('nomor', 'ASC')->get();
                $petunjukbayarvirtual4 = RefPetunjukBayar::where('carabayarid', 4)->where('parentid', 24)->orderBy('nomor', 'ASC')->get();
                $petunjukbayarvirtual5 = RefPetunjukBayar::where('carabayarid', 4)->where('parentid', 28)->orderBy('nomor', 'ASC')->get();
                $carabayar1 = RefPetunjukBayar::where('carabayarid', 2)->where('petunjukbayarid', 1)->get();
                $carabayar2 = RefPetunjukBayar::where('carabayarid', 2)->where('petunjukbayarid', 9)->get();
                $carabayar3 = RefPetunjukBayar::where('carabayarid', 3)->where('petunjukbayarid', 16)->get();
                $carabayar4 = RefPetunjukBayar::where('carabayarid', 4)->where('petunjukbayarid', 24)->get();
                $carabayar5 = RefPetunjukBayar::where('carabayarid', 4)->where('petunjukbayarid', 28)->get();
                if($mbayarpajak->carabayarid == 82) {


                    if ($mbayarpajak->kodebayar == $history_va['dataSet'][0]['kodebayar']) {
                        $history_va['noVa'];
                    } else {
                        $history_va['noVa'];
                    }

                    if($json['status'] == false) {
                        session()->flash('error', 'Pembayaran Reklame gagal.');
                        return redirect('wp/reklame');
                    } else {
                        $pdf = PDF::loadView('wp.reklame.invoice', compact('dataWp', 'dbayarpajak', 'mbayarpajak', 'vw_bill', 'petunjukbayarvirtual1', 'petunjukbayarvirtual2', 'petunjukbayarvirtual3', 'petunjukbayarvirtual4', 'petunjukbayarvirtual5', 'carabayar1', 'carabayar2', 'carabayar3', 'carabayar4', 'carabayar5', 'history_va', 'adminFee'));
                    }
                } else {
                    $history_va['noVa'] = '-';
                    $pdf = PDF::loadView('wp.reklame.invoice', compact('dataWp', 'dbayarpajak', 'mbayarpajak', 'vw_bill', 'history_va', 'adminFee', 'petunjukbayarvirtual1', 'petunjukbayarvirtual2', 'petunjukbayarvirtual3', 'petunjukbayarvirtual4', 'petunjukbayarvirtual5', 'carabayar1', 'carabayar2', 'carabayar3', 'carabayar4', 'carabayar5', 'history_va', 'adminFee'));
                }
                // $pdf = PDF::loadView('wp.reklame.invoice', compact('dataWp', 'dbayarpajak', 'mbayarpajak', 'vw_bill'));
                if ($request->bank != 83) {
                    return $pdf->stream('invoice_preview.pdf', ['Attachment' => 0]);
                }
            } else {
                session()->flash('error', 'Generate Kode Bayar Reklame gagal.');
            }
        }
    }

    public function deleteKodeBayar($mbayarpajakid, $kodebayar) {
        try {
            DB::beginTransaction();

            $mbayarpajak = MBayarPajak::where('bayarpajakid', $mbayarpajakid)->delete();
            $dbayarpajak = DBayarPajak::where('bayarpajakid', $mbayarpajakid)->delete();
            $kodebayar = DB::delete("DELETE FROM SPOPD.KODE_BAYAR@DBLINK_POS WHERE KODE_BAYAR='$kodebayar'");

            DB::commit();

            return "Rekaman berhasil dihapus";
        } catch (\Exception $e) {
            DB::rollback();
            return "Error: " . $e->getMessage();
        }
    }

    public function getInvoice($no_skpd, $kodebayar)
    {
        $billReklame = BillReklame::where('no_skpd', $no_skpd)->first();

        if ($billReklame->jenis_surat == "SKPD") $dataWp = RefReklame::where('nomorpenetapan', $no_skpd)->first();
        else if ($billReklame->jenis_surat == "STPD") $dataWp = RefReklame::where('nomorpenetapan', $billReklame->no_skpd_penetapan)->first();

        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
        $mbayarpajak = MBayarPajak::where('kodebayar', $kodebayar)->first();
        $dbayarpajak = DBayarPajak::where('bayarpajakid', $mbayarpajak->bayarpajakid)->first();

        return [
            'dataWp' => $dataWp,
            'carabayar' => $carabayar,
            'mbayarpajak' => $mbayarpajak,
            'dbayarpajak' => $dbayarpajak,
            'billReklame' => $billReklame
        ];
    }

    public function faktur($no_skpd, $kodebayar)
    {
        $dataInvoice = $this->getInvoice($no_skpd, $kodebayar);
        if($dataInvoice['mbayarpajak']['carabayarid'] == 84) {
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
            if(empty($history_va['dataSet'])){
                $history_va = $this->_getListActiveAndHistory()['history'][0];
            }
            // return json_encode($history_va['dataSet']);
            if (!empty($history_va['dataSet']) && ($dataInvoice['mbayarpajak']['kodebayar'] == $history_va['dataSet'][0]['kodebayar'])) {
                $history_va['noVa'];
            } else {
                $history_va['noVa'];
            }
            $adminFee = config('bprd.bayar.va.adminfee');
        } else {
            $history_va['noVa'] = '-';
        }
        if($dataInvoice['mbayarpajak']['carabayarid'] == 84) {
            return view('wp.reklame.faktur', [
                'dataWp'        => $dataInvoice['dataWp'],
                'carabayar'     => $dataInvoice['carabayar'],
                'mbayarpajak'   => $dataInvoice['mbayarpajak'],
                'dbayarpajak'   => $dataInvoice['dbayarpajak'],
                'petunjukbayarvirtual1' =>$petunjukbayarvirtual1,
                'petunjukbayarvirtual2' =>$petunjukbayarvirtual2,
                'petunjukbayarvirtual3' =>$petunjukbayarvirtual3,
                'petunjukbayarvirtual4' =>$petunjukbayarvirtual4,
                'petunjukbayarvirtual5' =>$petunjukbayarvirtual5,
                'petunjukbayarvirtual6' =>$petunjukbayarvirtual6,
                'petunjukbayarvirtual7' =>$petunjukbayarvirtual7,
                'petunjukbayarvirtual8' =>$petunjukbayarvirtual8,
                'carabayar1'            =>$carabayar1,
                'carabayar2'            =>$carabayar2,
                'carabayar3'            =>$carabayar3,
                'carabayar4'            =>$carabayar4,
                'carabayar5'            =>$carabayar5,
                'carabayar6'            =>$carabayar6,
                'carabayar7'            =>$carabayar7,
                'carabayar8'            =>$carabayar8,
                'history_va'            =>$history_va,
                'adminFee'              =>$adminFee
            ]);
        } else {
            return view('wp.reklame.faktur', [
                'dataWp'        => $dataInvoice['dataWp'],
                'carabayar'     => $dataInvoice['carabayar'],
                'mbayarpajak'   => $dataInvoice['mbayarpajak'],
                'dbayarpajak'   => $dataInvoice['dbayarpajak'],
                'history_va'    => $history_va
            ]);
        }
    }

    public function cetak($no_skpd, $kodebayar)
    {
        $dataInvoice = $this->getInvoice($no_skpd, $kodebayar);

        if($dataInvoice['mbayarpajak']['carabayarid'] == 84) {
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
            if(empty($history_va['dataSet'])){
                $history_va = $this->_getListActiveAndHistory()['history'][0];
            }

            if ($dataInvoice['mbayarpajak']['kodebayar'] == $history_va['dataSet'][0]['kodebayar']) {
                $history_va['noVa'];
            } else {
                $history_va['noVa'];
            }
            $adminFee = config('bprd.bayar.va.adminfee');
        } elseif ($dataInvoice['mbayarpajak']['carabayarid'] == 83) {
            $thnpajak = $dataInvoice['dbayarpajak']['thnpajak'];
            $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$kodebayar;$thnpajak' ORDER BY CREATED_DT DESC");
            $dataWp= Auth::user();
            $dbayarpajak = DBayarPajak::where('bayarpajakid', $dataInvoice['mbayarpajak']['bayarpajakid'])->first();
            $mbayarpajak = MBayarPajak::where('bayarpajakid', $dataInvoice['mbayarpajak']['bayarpajakid'])->first();
            $vw_bill = BillReklame::where('no_skpd', $no_skpd)->first();

            $qrisResponse = json_decode($qrisData[0]->qris_result, true);

            $pdf = PDF::loadView('wp.reklame.invoice', compact('dataWp', 'dbayarpajak', 'mbayarpajak', 'vw_bill', 'qrisResponse'));
            return $pdf->stream('invoice_preview.pdf', ['Attachment' => 0]);

        }
        else {
            $history_va['noVa'] = '-';
        }

        if($dataInvoice['mbayarpajak']['carabayarid'] == 84) {
            $pdf = PDF::loadView('wp.reklame.invoice', [
                'dataWp'        => $dataInvoice['dataWp'],
                'carabayar'     => $dataInvoice['carabayar'],
                'mbayarpajak'   => $dataInvoice['mbayarpajak'],
                'dbayarpajak'   => $dataInvoice['dbayarpajak'],
                'petunjukbayarvirtual1' =>$petunjukbayarvirtual1,
                'petunjukbayarvirtual2' =>$petunjukbayarvirtual2,
                'petunjukbayarvirtual3' =>$petunjukbayarvirtual3,
                'petunjukbayarvirtual4' =>$petunjukbayarvirtual4,
                'petunjukbayarvirtual5' =>$petunjukbayarvirtual5,
                'petunjukbayarvirtual6' =>$petunjukbayarvirtual6,
                'petunjukbayarvirtual7' =>$petunjukbayarvirtual7,
                'petunjukbayarvirtual8' =>$petunjukbayarvirtual8,
                'carabayar1'            =>$carabayar1,
                'carabayar2'            =>$carabayar2,
                'carabayar3'            =>$carabayar3,
                'carabayar4'            =>$carabayar4,
                'carabayar5'            =>$carabayar5,
                'carabayar6'            =>$carabayar6,
                'carabayar7'            =>$carabayar7,
                'carabayar8'            =>$carabayar8,
                'history_va'            =>$history_va,
                'adminFee'              =>$adminFee,
                'vw_bill'               => $dataInvoice['billReklame']
            ]);
        } else {
            $pdf = PDF::loadView('wp.reklame.invoice', [
                'dataWp'        => $dataInvoice['dataWp'],
                'carabayar'     => $dataInvoice['carabayar'],
                'mbayarpajak'   => $dataInvoice['mbayarpajak'],
                'dbayarpajak'   => $dataInvoice['dbayarpajak'],
                'history_va'    =>$history_va,
                'vw_bill'               => $dataInvoice['billReklame']
            ]);
        }
        return $pdf->stream('invoice_preview.pdf', ['Attachment' => 0]);
    }

    public function buktibayar($no_skpd)
    {
        $billReklame = BillReklame::where('no_skpd', $no_skpd)->first();

        if ($billReklame->jenis_surat == "SKPD") {
            $dataWp = RefReklame::where('nomorpenetapan', $no_skpd)->first();
            $dataBill = BillReklame::where('no_skpd', $dataWp->nomorpenetapan)->get();
        } else if ($billReklame->jenis_surat == "STPD") {
            $dataWp = RefReklame::where('nomorpenetapan', $billReklame->no_skpd_penetapan)->first();
            $dataBill = BillReklame::where('no_skpd', $billReklame->no_skpd_penetapan)->get();
        }

        $buktibayar = DB::select("SELECT
        bayar as total_bayar, pemilik, alamat_pemilik FROM VW_BILL_REKLAME WHERE NO_SKPD='$no_skpd'")[0];
        $pdf = PDF::loadView('wp.reklame.bukti_pembayaran', compact('dataWp', 'buktibayar', 'dataBill'));

        return $pdf->stream('bukti_pembayaran.pdf');
    }

    public function get_dtpelayanan($pelayananid, Request $request)
    {

        $survei = SurveiLayanan::getActive();
        $survei_link = $survei->link ?? "#";

        $columns = array(
            0 => 'no',
            1 => 'no_ketetapan_lama',
            2 => 'no_ketetapan_baru',
            3 => 'entri_by',
            4 => 'jenispermohonan',
            5 => 'status',
            6 => 'status',
        );
        $user = Auth::User();

        if($pelayananid !==34) {

        $totalPelayanans = MasterPelayanan::leftJoin('vw_reklame_detail_perpanjangan vw_detail', 'tbl_master_pelayanan.no_ketetapan_lama', '=', 'vw_detail.nomorpenetapan')
            ->select('tbl_master_pelayanan.*', DB::RAW("(VW_DETAIL.NAMAJALAN || ' ' || VW_DETAIL.NOPOL || ' ' || VW_DETAIL.NOKAV || ' ' ||  VW_DETAIL.KETERANGAN) as LOKASI"))
            ->where('tbl_master_pelayanan.id_pelayanan', $pelayananid)->where('tbl_master_pelayanan.entri_by', $user->nik_npwp_nokehakiman)->count();
        }else{
        $totalPelayanans = SimulasiPajakReklame::where('TBl_D_SIMULASI_REKLAME.id', '!=', null)->count();
        }

        $totalFiltered = $totalPelayanans;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        if ($order == 'no') {
            $order = 'tgl_entri';
            $dir = 'desc';
        }
        //need check VW_BILL is 0
        if (empty($request->input('search.value'))) {

            if (in_array($pelayananid, [34, 32, 33])) {
                $pelayanan = MasterPelayanan::join('tbl_d_pelayanan_reklame_biro d_pel_biro', 'tbl_master_pelayanan.id', '=', 'd_pel_biro.idmpelayanan')
                ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) surat"), function ($join) {
                    $join->on('tbl_master_pelayanan.no_ketetapan_baru', '=', 'surat.nomor_surat');
                })
                ->leftJoin(DB::RAW("(SELECT tgl, petugas, idnopelayanan FROM TBL_PELAYANAN_PETUGAS WHERE STATUS = 4) petugas_approval"), function ($join) {
                    $join->on('tbl_master_pelayanan.id', '=', 'petugas_approval.idnopelayanan');
                })
                ->leftJoin(DB::RAW("(SELECT STATUS_BAYAR, NO_SKPD FROM VW_BILL_REKLAME) VW_BILL_REKLAME"), function ($join) {
                    $join->on('TBL_MASTER_PELAYANAN.NO_KETETAPAN_BARU', '=', 'VW_BILL_REKLAME.NO_SKPD');
                })
                ->leftJoin(DB::RAW("(SELECT NOMOR_SURAT AS NS FROM K_M_DATA_SURAT) KMDS"), function ($join) {
                    $join->on('TBL_MASTER_PELAYANAN.NO_KETETAPAN_BARU', '=', 'KMDS.NS');
                })
                ->select('tbl_master_pelayanan.*', 'd_pel_biro.nib', 'surat.status_surat_id', 'surat.nama_file', 'petugas_approval.tgl as tgl_approval', 'd_pel_biro.tglkirimkode', 'd_pel_biro.namapemilik as wajib_pajak', 'd_pel_biro.namabiro', 'd_pel_biro.alamatbiro', 'd_pel_biro.tmtawal', 'd_pel_biro.tmtakhir', 'vw_bill_reklame.status_bayar as sts_epeneng', 'kmds.ns')
                ->where('tbl_master_pelayanan.id_pelayanan', $pelayananid)->where('tbl_master_pelayanan.entri_by', $user->nik_npwp_nokehakiman)
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->orderBy('tbl_master_pelayanan.status', 'asc')->distinct();
            }else{
                $pelayanan = MasterPelayanan::join('tbl_d_pelayanan_reklame d_pel_rek', 'tbl_master_pelayanan.id', '=', 'd_pel_rek.idmpelayanan')
                    ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) surat"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_ketetapan_baru', '=', 'surat.nomor_surat');
                    })
                    ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) surat_stpd"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_stpd', '=', 'surat_stpd.nomor_surat');
                    })
                    ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) surat_pbk"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_pbk', '=', 'surat_pbk.nomor_surat');
                    })
                    ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) sk_pembetulan"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_sk_pembetulan', '=', 'sk_pembetulan.nomor_surat');
                    })
                    ->leftJoin(DB::RAW("(SELECT * FROM VW_BILL_REKLAME WHERE NO_SKPD != '0') bill_reklame"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_ketetapan_baru', '=', 'bill_reklame.no_skpd');
                    })
                    ->leftJoin(DB::RAW("(SELECT tgl, petugas, idnopelayanan FROM TBL_PELAYANAN_PETUGAS WHERE STATUS = 4) petugas_approval"), function ($join) {
                        $join->on('tbl_master_pelayanan.id', '=', 'petugas_approval.idnopelayanan');
                    })
                    ->leftJoin(DB::RAW("(SELECT STATUS_BAYAR, NO_SKPD FROM VW_BILL_REKLAME) VW_BILL_REKLAME"), function ($join) {
                        $join->on('TBL_MASTER_PELAYANAN.NO_KETETAPAN_BARU', '=', 'VW_BILL_REKLAME.NO_SKPD');
                    })
                    ->leftJoin(DB::RAW("(SELECT NOMOR_SURAT AS NS FROM K_M_DATA_SURAT) KMDS"), function ($join) {
                        $join->on('TBL_MASTER_PELAYANAN.NO_KETETAPAN_BARU', '=', 'KMDS.NS');
                    })
                    // ->leftJoin('VW_BILL_REKLAME', 'tbl_master_pelayanan.no_ketetapan_baru', '=', 'vw_bill_reklame.no_skpd')
                    ->select('tbl_master_pelayanan.*',  DB::RAW("d_pel_rek.alamatpasang || ' ' || d_pel_rek.nokavpasang as LOKASI"),  'surat.status_surat_id', 'surat.nama_file', 'bill_reklame.status_bayar', 'surat_stpd.nama_file as stpd_nama_file', 'surat_stpd.status_surat_id as stpd_status_surat', 'petugas_approval.tgl as tgl_approval', 'd_pel_rek.namawpreklame as wajib_pajak', 'd_pel_rek.teksreklame', 'd_pel_rek.keteranganreklame', 'surat_pbk.nama_file as pbk_nama_file', 'surat_pbk.status_surat_id as pbk_status_surat', 'sk_pembetulan.nama_file as sk_nama_file', 'sk_pembetulan.status_surat_id as sk_status_surat', 'd_pel_rek.tglkirimkode', 'vw_bill_reklame.status_bayar as sts_epeneng', 'kmds.ns')
                    ->where('tbl_master_pelayanan.id_pelayanan', $pelayananid)->where('tbl_master_pelayanan.entri_by', $user->nik_npwp_nokehakiman)
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->orderBy('tbl_master_pelayanan.status', 'asc')->distinct();
            }


            $pelayanans = $pelayanan->get();
        } else {
            $search = strtolower($request->input('search.value'));
            if (in_array($pelayananid, [32, 33])) {
                $pelayanan = MasterPelayanan::join('tbl_d_pelayanan_reklame_biro d_pel_biro', 'tbl_master_pelayanan.id', '=', 'd_pel_biro.idmpelayanan')
                ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) surat"), function ($join) {
                    $join->on('tbl_master_pelayanan.no_ketetapan_baru', '=', 'surat.nomor_surat');
                })
                ->leftJoin(DB::RAW("(SELECT tgl, petugas, idnopelayanan FROM TBL_PELAYANAN_PETUGAS WHERE STATUS = 4) petugas_approval"), function ($join) {
                    $join->on('tbl_master_pelayanan.id', '=', 'petugas_approval.idnopelayanan');
                })
                ->leftJoin(DB::RAW("(SELECT STATUS_BAYAR, NO_SKPD FROM VW_BILL_REKLAME) VW_BILL_REKLAME"), function ($join) {
                    $join->on('TBL_MASTER_PELAYANAN.NO_KETETAPAN_BARU', '=', 'VW_BILL_REKLAME.NO_SKPD');
                })
                ->leftJoin(DB::RAW("(SELECT NOMOR_SURAT AS NS FROM K_M_DATA_SURAT) KMDS"), function ($join) {
                    $join->on('TBL_MASTER_PELAYANAN.NO_KETETAPAN_BARU', '=', 'KMDS.NS');
                })
                ->select('tbl_master_pelayanan.*', 'd_pel_biro.nib', 'surat.status_surat_id', 'surat.nama_file', 'petugas_approval.tgl as tgl_approval', 'd_pel_biro.tglkirimkode', 'd_pel_biro.namapemilik as wajib_pajak', 'd_pel_biro.namabiro', 'd_pel_biro.alamatbiro', 'd_pel_biro.tmtawal', 'd_pel_biro.tmtakhir', 'vw_bill_reklame.status_bayar as sts_epeneng', 'kmds.ns')
                ->where('tbl_master_pelayanan.id_pelayanan', $pelayananid)->where('tbl_master_pelayanan.entri_by', $user->nik_npwp_nokehakiman)
                ->where(function ($query) use ($search) {
                    $query->whereRaw('lower(d_pel_biro.nib) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(d_pel_biro.namabiro) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(d_pel_biro.namapemilik) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tbl_master_pelayanan.status) LIKE (?)', "%{$search}%")
                        ->orWhereRaw("lower(tbl_master_pelayanan.tgl_entri) LIKE (?)", "%{$search}%");
                })->distinct();
            }else{
                $pelayanan = MasterPelayanan::join('tbl_d_pelayanan_reklame d_pel_rek', 'tbl_master_pelayanan.id', '=', 'd_pel_rek.idmpelayanan')
                    ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) surat"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_ketetapan_baru', '=', 'surat.nomor_surat');
                    })
                    ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) surat_stpd"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_stpd', '=', 'surat_stpd.nomor_surat');
                    })
                    ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) surat_pbk"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_pbk', '=', 'surat_pbk.nomor_surat');
                    })
                    ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) sk_pembetulan"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_sk_pembetulan', '=', 'sk_pembetulan.nomor_surat');
                    })
                    ->leftJoin(DB::RAW("(SELECT * FROM VW_BILL_REKLAME WHERE NO_SKPD != '0') bill_reklame"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_ketetapan_baru', '=', 'bill_reklame.no_skpd');
                    })
                    ->leftJoin(DB::RAW("(SELECT tgl, petugas, idnopelayanan FROM TBL_PELAYANAN_PETUGAS WHERE STATUS = 4) petugas_approval"), function ($join) {
                        $join->on('tbl_master_pelayanan.id', '=', 'petugas_approval.idnopelayanan');
                    })
                    ->leftJoin(DB::RAW("(SELECT STATUS_BAYAR, NO_SKPD FROM VW_BILL_REKLAME) VW_BILL_REKLAME"), function ($join) {
                        $join->on('TBL_MASTER_PELAYANAN.NO_KETETAPAN_BARU', '=', 'VW_BILL_REKLAME.NO_SKPD');
                    })
                    ->leftJoin(DB::RAW("(SELECT NOMOR_SURAT AS NS FROM K_M_DATA_SURAT) KMDS"), function ($join) {
                        $join->on('TBL_MASTER_PELAYANAN.NO_KETETAPAN_BARU', '=', 'KMDS.NS');
                    })
                    ->select('tbl_master_pelayanan.*',  DB::RAW("d_pel_rek.alamatpasang || ' ' || d_pel_rek.nokavpasang as LOKASI"),  'surat.status_surat_id', 'surat.nama_file', 'bill_reklame.status_bayar', 'surat_stpd.nama_file as stpd_nama_file', 'surat_stpd.status_surat_id as stpd_status_surat', 'petugas_approval.tgl as tgl_approval', 'd_pel_rek.namawpreklame as wajib_pajak', 'd_pel_rek.teksreklame', 'd_pel_rek.keteranganreklame', 'surat_pbk.nama_file as pbk_nama_file', 'surat_pbk.status_surat_id as pbk_status_surat', 'sk_pembetulan.nama_file as sk_nama_file', 'sk_pembetulan.status_surat_id as sk_status_surat', 'd_pel_rek.tglkirimkode', 'vw_bill_reklame.status_bayar as sts_epeneng', 'kmds.ns')
                    ->where('tbl_master_pelayanan.id_pelayanan', $pelayananid)->where('tbl_master_pelayanan.entri_by', $user->nik_npwp_nokehakiman)
                    ->where(function ($query) use ($search) {
                        // $query->whereRaw('lower(tbl_master_pelayanan.nop) LIKE (?)', "%{$search}%")
                        $query->whereRaw('lower(tbl_master_pelayanan.no_ketetapan_lama) LIKE (?)', "%{$search}%")
                            ->orWhereRaw('lower(tbl_master_pelayanan.no_ketetapan_baru) LIKE (?)', "%{$search}%")
                            // ->orWhereRaw('lower(tbl_master_pelayanan.entri_by) LIKE (?)', "%{$search}%")
                            ->orWhereRaw('lower(d_pel_rek.namawpreklame) LIKE (?)', "%{$search}%")

                            // ->orWhereRaw('lower(tbl_master_pelayanan.jenispermohonan) LIKE (?)', "%{$search}%")
                            ->orWhereRaw('lower(tbl_master_pelayanan.status) LIKE (?)', "%{$search}%")
                            // ->orWhereRaw("lower(v_rek_jalan.namajalan) LIKE (?)", "%{$search}%")
                            ->orWhereRaw("lower(d_pel_rek.alamatpasang || ' ' || d_pel_rek.nokavpasang) LIKE (?)", "%{$search}%")
                            // ->orWhereRaw("lower(d_pel_rek.nopolreklame) LIKE (?)", "%{$search}%")
                            // ->orWhereRaw("lower(d_pel_rek.nokavpasang) LIKE (?)", "%{$search}%")
                            ->orWhereRaw("lower(d_pel_rek.keteranganreklame) LIKE (?)", "%{$search}%")
                            ->orWhereRaw("lower(d_pel_rek.teksreklame) LIKE (?)", "%{$search}%")
                            ->orWhereRaw("lower(petugas_approval.tgl) LIKE (?)", "%{$search}%")
                            ->orWhereRaw("lower(tbl_master_pelayanan.tgl_entri) LIKE (?)", "%{$search}%");
                    })
                    ->distinct();

            }


            $pelayanans = $pelayanan
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->orderBy('tbl_master_pelayanan.status', 'asc')
                ->get()
                ;

            $totalFiltered = $pelayanan->count();
        }


        $json_data = array();
        if (!empty($pelayanans)) {
            foreach ($pelayanans as $object) {
                $object->keterangan =  "
                    <a href='" . ((in_array($pelayananid, [32, 33])) ? url('wp/reklame/biro/pelayanan/' . base64_encode($object->id).'/detil') : url('wp/reklame/detailpelayanan/' . $object->no_ketetapan_lama . '/' . $object->id)) . "' target='_blank' title='Detil Pelayanan' id='waitingPelayananState-" . $object->no_ketetapan_lama . "' ><i class='glyphicon glyphicon-th-list'></i></a>
                ";
                if (in_array($object->status, [0, 3])) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href=' . ((in_array($pelayananid, [32, 33])) ? url('wp/reklame/biro/pelayanan/' . base64_encode($object->id).'/edit') : url('wp/reklame/perpanjangan/edit/' . $object->no_ketetapan_lama . '/' . $object->id_pelayanan . '/' . $object->id)) . ' title="Edit Perpanjangan" target="_blank"><i class="glyphicon glyphicon-edit"></i></a>';
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return approveBerkas(' . $object->id . ', '.$object->id_pelayanan.');" title="Approve Berkas"><i class="glyphicon glyphicon-send"></i></a>';
                }

                if ($object->status == 1) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="kirimUlangKode(' . $object->id . ');" title="Kirim Ulang Kode Verifikasi"><i class="glyphicon glyphicon-repeat"></i></a>';
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="inputKode(' . $object->id . ');" title="Input Kode Verifikasi"><i class="glyphicon glyphicon-open"></i></a>';
                }
                if ($object->status == 4) {

                        $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="' . ((in_array($pelayananid, [32, 33])) ? url('wp/reklame/biro/cetak/' . base64_encode($object->id)) : url('wp/reklame/perpanjangan/cetak/' . base64_encode($object->id))) . '"  title="Cetak SPOPD" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';

                    if ((in_array($pelayananid, [32, 33]))) {
                        $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="' .  url('wp/reklame/biro/cetak/' . base64_encode($object->id))  . '/permohonan"  title="Cetak Surat Permohonan" target="_blank"><i class="fa fa-print"></i></a>';
                        $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="' .  url('wp/reklame/biro/cetak/' . base64_encode($object->id))  . '/pernyataan"  title="Cetak Surat Pernyataan" target="_blank"><i class="fa fa-file-pdf"></i></a>';
                    }

                }
                if (in_array($object->status, [0, 1, 3])) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return deleteBerkas(' . $object->id . ', `'.(in_array($pelayananid, [32, 33]) ? 'biro' : 'reklame').'`);" title="Hapus Berkas"><i class="glyphicon glyphicon-trash"></i></a>';
                }
                if (in_array($object->status, [3, 4])) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Detail Info" onclick="master_message(' . $object->id . ')"><i class="glyphicon glyphicon-envelope"></i></a>';
                }
                if ($object->status_surat_id == '5') {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href=' . url('wp/pelayanan/download_dokumen_hcp/' . $object->nama_file) . ' title="Unduh SKPD" target="_blank"><i class="glyphicon glyphicon-file"></i></a>';
                }
                if ((!empty($object->stpd_nama_file) && ($object->stpd_status_surat == '5'))) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href=' . url('wp/pelayanan/download_dokumen_hcp/' . $object->stpd_nama_file) . ' title="Unduh STPD" target="_blank"><i class="glyphicon glyphicon-open-file"></i></a>';
                }
                if ((!empty($object->pbk_nama_file) && ($object->pbk_status_surat == '5'))) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href=' . url('wp/pelayanan/download_dokumen_hcp/' . $object->pbk_nama_file) . ' title="Unduh PBK" target="_blank"><i class="fa fa-book"></i></a>';
                }
                if ((!empty($object->sk_nama_file) && ($object->sk_status_surat == '5'))) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href=' . url('wp/pelayanan/download_dokumen_hcp/' . $object->sk_nama_file) . ' title="Unduh SK Pembetulan" target="_blank"><i class="glyphicon glyphicon-open-file"></i></a>';
                }
                if ($object->status_bayar == 'SUDAH DIBAYAR') {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href=' . url('wp/reklame/epenneg/generate/' . base64_encode($object->no_ketetapan_baru)) . ' title="Unduh E-Penneng" target="_blank"><i class="glyphicon glyphicon-qrcode"></i></a>';
                }
                $object->tglpasangbaru = '';
                if (isset($object->pelayananreklame)) {
                    $object->tglpasangbaru = date('d-m-Y', strtotime($object->pelayananreklame->tglawalbaru)) . " s/d " . date('d-m-Y', strtotime($object->pelayananreklame->tglakhirbaru));
                }

                $object->survei = "";
                if(in_array($pelayananid, [25, 26]) && ($object->sts_epeneng == "SUDAH DIBAYAR" || $object->ns == $object->no_ketetapan_baru) ){
                    $object->survei = '<div class="text-center"><a target="_blank" href="'.$survei_link.'" title="Survei"><i class="fas fa-poll"></i></a></div>';
                }

                if (!empty($object->statuspelayanan)) {
                    $object->status = $object->statuspelayanan->keterangan;
                } else {
                    $object->status = "Not Found.";
                }

                unset($object->statuspelayanan);
                unset($object->pelayananreklame);
            }
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPelayanans),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $pelayanans,
        );
        echo json_encode($json_data);
    }

    public function perpanjangan($nomorpenetapan, $pelayananid)
    {
        $nomorpenetapan = base64_decode($nomorpenetapan);
        $check_if_nopd = explode('_', $nomorpenetapan);

        if (end($check_if_nopd) == 'nopd') {
            $dataDetail = RefReklameSkpdAkhir::where('nopd', '=', $check_if_nopd[0])->first();
            if (empty($dataDetail)) {
                session()->flash('error', 'Data penetapan terkahir tidak ditemukan');
                return redirect('wp/reklame');
            }
        } else {
            $dataDetail = RefReklameSkpdAkhir::where('nomorpenetapan', '=', $nomorpenetapan)->first();
        }
        // return json_encode($dataDetail);
        $dataJenis = RefReklJenis::all();
        $dataStatus = RefStatusLokasi::all();
        $dataTipe = RefReklTipe::get();
        // $dataDetail = RekDetailPerpanjangan::where('nomorpenetapan', $nomorpenetapan)->first();
        // return json_encode($getLastPenetapan);
        $dataLetak = RefLetakReklame::all();
        $dataBiro = RefBiroReklame::select('no', 'nama')->where('tmt_akhir', '>', Carbon::today())->get();
        //check if exist permohonan pelayanan sebelumnya;
        // return json_encode($dataDetail);
        $pelayananExist = DPelayananReklame::where('nomorskpdlama', $nomorpenetapan)->orderBy('tglakhirbaru', 'desc')->first();

        $user = auth()->user();
        $akhirpasang = new Carbon($dataDetail->pasang_akhir);
        $awalpasang = new Carbon($dataDetail->pasang_awal);
        $detailPelayanan = null;
        $masapajak = null;
        $max_keterlambatan = $akhirpasang->diffInYears(Carbon::now()) - 1;

        if (!empty($pelayananExist)) {
            $akhirpasang = new Carbon($pelayananExist->tglakhirbaru);
            $max_keterlambatan = $akhirpasang->diffInYears(Carbon::now()) - 1;
        }


        $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID WHERE A.PELAYANANID ='$pelayananid' order by dokumenid");

        // $dataDetail->namajenis ="L E D  (LARGE ELECTRONIC DISPLAY)";
        return view('wp.reklame.perpanjangan', compact('dataJenis', 'dataStatus', 'dataTipe', 'dataDetail', 'dataLetak', 'dataPendukung', 'dataBiro', 'detailPelayanan', 'user', 'masapajak', 'pelayananid', 'max_keterlambatan'));
    }

    public function editperpanjangan($nomorpenetapan, $pelayananid, $id)
    {
        $dataJenis = RefReklJenis::all();
        $dataStatus = RefStatusLokasi::all();
        $dataTipe = RefReklTipe::get();
        $masterPelayanan = MasterPelayanan::where([
            ['no_ketetapan_lama', '=', $nomorpenetapan],
            ['id', '=', $id]
        ])->first();
        // $dataDetail = RekDetailPerpanjangan::where('nomorpenetapan', $nomorpenetapan)->first();
        // $dataDetail = ($masterPelayanan->id_pelayanan == 26) ? RekDetailPerpanjangan::where('nomorpenetapan', $nomorpenetapan)->first() : DPelayananReklame::where('idmpelayanan', $id)->join('REF_REKL_JENIS', 'tbl_d_pelayanan_reklame.kodejenisreklame', '=', 'ref_rekl_jenis.kode')
        //     ->join('vw_ref_kelurahan', function ($join) {
        //         $join->on('tbl_d_pelayanan_reklame.kodekelpasang', '=', 'vw_ref_kelurahan.kd_kelurahan')
        //             ->on('tbl_d_pelayanan_reklame.kodekecpasang', '=', 'vw_ref_kelurahan.kd_kecamatan');
        //     })
        //     ->leftJoin('vw_reklame_kelas_jalan_pergub27_2021', function ($join) {
        //         $join->on('tbl_d_pelayanan_reklame.kodekelasjalan', '=', 'vw_reklame_kelas_jalan_pergub27_2021.kelasjalan')
        //             ->on('tbl_d_pelayanan_reklame.kodejenisreklame', '=', 'vw_reklame_kelas_jalan_pergub27_2021.kdjns');
        //     })
        //     ->first();

        $dataDetail = DPelayananReklame::where('idmpelayanan', $id)
            ->leftJoin('REF_REKL_JENIS', 'tbl_d_pelayanan_reklame.kodejenisreklame', '=', 'ref_rekl_jenis.kode')
            ->leftJoin('dmp_vw_ref_kelurahan', function ($join) {
                $join->on('tbl_d_pelayanan_reklame.kodekelpasang', '=', 'dmp_vw_ref_kelurahan.kd_kelurahan')
                    ->on('tbl_d_pelayanan_reklame.kodekecpasang', '=', 'dmp_vw_ref_kelurahan.kd_kecamatan');
            })
            ->leftJoin('vw_reklame_kelas_jalan_pergub27_2021', function ($join) {
                $join->on('tbl_d_pelayanan_reklame.kodekelasjalan', '=', 'vw_reklame_kelas_jalan_pergub27_2021.kelasjalan')
                    ->on('tbl_d_pelayanan_reklame.kodejenisreklame', '=', 'vw_reklame_kelas_jalan_pergub27_2021.kdjns');
            })
            ->first();

        $dataBiro = RefBiroReklame::select('no', 'nama')->where('tmt_akhir', '>', Carbon::today())->get();
        // $masterPelayanan = MasterPelayanan::find($id);
        $detailPelayanan = $masterPelayanan->pelayananreklame;
        // return json_encode($dataDetail);
        $pendukungPelayanan = $masterPelayanan->pendukungreklame;

        $user = auth()->user();
        $akhirpasang = (!empty($dataDetail->akhirpasang)) ? new Carbon($dataDetail->akhirpasang) : null;
        $awalpasang = (!empty($dataDetail->awalpasang)) ?  new Carbon($dataDetail->awalpasang) : null;
        $awalpasangbaru = date('Y-m-d', strtotime($detailPelayanan->tglawalbaru));
        $akhirpasangbaru = date('Y-m-d', strtotime($detailPelayanan->tglakhirbaru));
        $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID
        FROM TBL_M_PERSYARATAN a
        JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
        JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
        WHERE A.PELAYANANID ='$pelayananid'
        order by dokumenid");


        // return json_encode($dataDetail);

        $isReadonly = $pelayananid == 26 ? 'readonly' : '';
        // $dataDetail->namajenis ="L E D  (LARGE ELECTRONIC DISPLAY)";
        return view('wp.reklame.edit_perpanjangan', compact('dataJenis', 'dataStatus', 'dataTipe', 'dataDetail', 'dataPendukung', 'dataBiro', 'user', 'pelayananid', 'masterPelayanan', 'detailPelayanan', 'akhirpasangbaru', 'awalpasangbaru', 'pendukungPelayanan', 'isReadonly'));
    }

    public function createPelayananMultiple(Request $request)
    {
        // return json_encode($request->all());
        $user = auth()->user();
        // return json_encode($user);
        DB::beginTransaction();
        try {
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);

            for ($i = 0; $i < $request->form_multiple; $i++) {
                $pelayananExist = DPelayananReklame::where('nomorskpdlama', $request->nomorskpdlama[$i])->orderBy('tglakhirbaru', 'desc')->first();
                $jenispermohonan = ucfirst($request->jenispermohonan[$i]);
                $masterPelayanan = new MasterPelayanan;
                if (!empty($request->no_skpd_lb[$i])) {
                    // $cek_skpdlb = RefReklameSkpdLb::where('no_skpd', $request->no_skpd_lb[$i])->first();
                    // $cek_skpdlb = RefLebihBayar::where('nomorpenetapan', $request->no_skpd_lb[$i])->where('sisa', '>', 0)->first();
                    // if (!empty($cek_skpdlb)) {
                    //     $masterPelayanan->no_skpdlb = $request->no_skpd_lb[$i];
                    // }

                    $cek_skpdlb = RefLebihBayar::where('nomorpenetapan', $request->no_skpd_lb[$i])->first();
                    if (!empty($cek_skpdlb) && (empty($cek_skpdlb->sisa) || $cek_skpdlb->sisa > 0)) {
                        $masterPelayanan->no_skpdlb = $request->no_skpd_lb[$i];
                    }
                }

                $masterPelayanan->id_pelayanan = $request->id_pelayanan[$i];
                $masterPelayanan->jenispermohonan = $jenispermohonan;
                $masterPelayanan->jenispajak = self::KDJENISREF;
                $masterPelayanan->nop =  $request->nopdreklame[$i];
                $masterPelayanan->no_ketetapan_lama =  $request->nomorskpdlama[$i];
                $masterPelayanan->no_ketetapan_baru =  0;
                $masterPelayanan->entri_by =  $user->nik_npwp_nokehakiman;
                // $masterPelayanan->status = 4;

                $refPbb = RefWilayahPbb::where('unit_kewenangan', $request->unit_kewenangan[$i])
                    ->where('namakelurahan', $request->kelurahanpemasangan[$i])
                    ->where('namakecamatan', $request->kecamatanpemasangan[$i])
                    ->where('namawilayah', $request->kabkotpemasangan[$i])
                    ->first();
                // return json_encode($refPbb);
                if ($masterPelayanan->save()) {
                    $dPelayanan = new DPelayananReklame;
                    // KUASA
                    $dPelayanan->idmpelayanan = $masterPelayanan->id;
                    $dPelayanan->unit_kewenangan = $request->unitkewenanganreklame[$i];
                    $dPelayanan->nomorskpdlama = $request->nomorskpdlama[$i];
                    $dPelayanan->nopdreklame = $request->nopdreklame[$i];
                    $dPelayanan->jeniswp = (!empty($request->jeniswp[$i])) ? $request->jeniswp[$i] : null;

                    $dPelayanan->jeniskuasa = (!empty($request->jeniskuasa[$i]) ? $request->jeniskuasa[$i] : null);
                    $dPelayanan->niknpwpkuasa = $request->niknpwpkuasa[$i];

                    $dPelayanan->namakuasa = $request->namakuasa[$i];
                    $dPelayanan->alamatkuasa = $request->alamatkuasa[$i];
                    $dPelayanan->rtkuasa = $request->rtkuasa[$i];
                    $dPelayanan->rwkuasa = $request->rwkuasa[$i];
                    $dPelayanan->kodeposkuasa = $request->kodeposkuasa[$i];
                    $dPelayanan->kelurahankuasa = $request->kelurahankuasa[$i];
                    $dPelayanan->kecamatankuasa = $request->kecamatankuasa[$i];
                    $dPelayanan->kabkotkuasa = $request->kabkotkuasa[$i];
                    $dPelayanan->provinsikuasa = $request->provinsikuasa[$i];
                    $dPelayanan->nomortelpkuasa = $request->nomortelpkuasa[$i];
                    $dPelayanan->emailkuasa = $request->emailkuasa[$i];

                    // PEMILIK TIANG
                    // $npwptiang = (!empty($request->niktiang[$i]) ? $request->niktiang[$i] : $request->npwptiang[$i]);
                    // if ($request->niktiang == null) {
                    //     $npwptiang = $request->npwptiang[$i];
                    // }

                    // $dPelayanan->niknpwppemilik = $npwptiang;
                    // $dPelayanan->namapemilik = $request->namapemilik[$i];
                    // $dPelayanan->alamatpemilik = $request->alamattiang[$i];
                    // $dPelayanan->rtpemilik = $request->rttiang[$i];
                    // $dPelayanan->rwpemilik = $request->rwtiang[$i];
                    // $dPelayanan->kodepospemilik = $request->kdpostiang[$i];
                    // $dPelayanan->kodekelpemilik = (!empty($request->kodekeltiang[$i]) ? $request->kodekeltiang[$i] : null );
                    // $dPelayanan->kelpemilik = $request->kelurahantiang[$i];
                    // $dPelayanan->kodekecpemilik = (!empty($request->kodekectiang[$i]) ? $request->kodekectiang[$i] : null );
                    // $dPelayanan->kecpemilik = $request->kecamatantiang[$i];
                    // $dPelayanan->kodedati2pemilik = (!empty($request->kodedati2tiang[$i]) ? $request->kodedati2tiang[$i] : null );
                    // $dPelayanan->dati2pemilik = $request->kabkottiang[$i];
                    // $dPelayanan->telppemilik = (!empty($request->telppemilik[$i]) ? $request->telppemilik[$i] : null);
                    // return json_encode('here');
                    // PEMILIK PRODUK
                    $npwpproduk = (!empty($request->nikproduk[$i]) ? $request->nikproduk[$i] : $request->npwpproduk[$i]);
                    // if ($request->nikproduk == null) {
                    //     $npwpproduk = $request->npwpproduk;
                    // }

                    $dPelayanan->niknpwppemilikprod = $npwpproduk;
                    $dPelayanan->namapemilikprod = $request->namapemilikprod[$i];
                    $dPelayanan->alamatpemilikprod = $request->alamatprod[$i];
                    $dPelayanan->rtpemilikprod = $request->rtprod[$i];
                    $dPelayanan->rwpemilikprod = $request->rwprod[$i];
                    $dPelayanan->kodepospemilikprod = $request->kdposprod[$i];
                    $dPelayanan->kelpemilikprod = $request->kelurahanprod[$i];
                    $dPelayanan->kodekelpemilikprod = (!empty($request->kodekelpemilikprod[$i]) ? $request->kodekelpemilikprod[$i] : null);
                    $dPelayanan->kecpemilikprod = $request->kecamatanprod[$i];
                    $dPelayanan->kodekecpemilikprod = (!empty($request->kodekecpemilikprod[$i]) ? $request->kodekecpemilikprod[$i] : null);
                    $dPelayanan->dati2pemilikprod = $request->kabkotprod[$i];
                    $dPelayanan->kodedati2pemilikprod = (!empty($request->kodedati2pemilikprod[$i]) ? $request->kodedati2pemilikprod[$i] : null);
                    $dPelayanan->telppemilikprod = $request->notelpprod[$i];
                    $dPelayanan->jenispemilikprod = $request->wilayahproduk[$i];

                    // WP
                    $npwpwp = (!empty($request->nikwp[$i]) ? $request->nikwp[$i] : $request->npwpwp[$i]);
                    // if ($request->nikwp == null) {
                    //     $npwpwp = $request->npwpwp;
                    // }
                    $dPelayanan->domisiliwp = $request->domisiliwp[$i];
                    $dPelayanan->niknpwpwp = $npwpwp;
                    $dPelayanan->namawpreklame = $request->namawpreklame[$i];
                    $dPelayanan->alamatwpreklame = $request->alamatreklame[$i];
                    $dPelayanan->namawp = $request->namawp[$i];
                    $dPelayanan->alamatwp = $request->alamatwp[$i];
                    $dPelayanan->rtwp = $request->rtwp[$i];
                    $dPelayanan->rwwp = $request->rwwp[$i];
                    $dPelayanan->kodeposwp = $request->kdposwp[$i];
                    $dPelayanan->kodekelwp = (!empty($request->kodekelwp[$i]) ? $request->kodekelwp[$i] : $user->kdkelurahan);
                    $dPelayanan->kelwp = $request->kelurahanwp[$i];
                    $dPelayanan->kecwp = $request->kecamatanwp[$i];
                    $dPelayanan->kodekecwp = (!empty($request->kodekecwp[$i]) ? $request->kodekecwp[$i] : $user->kdkecamatan);
                    $dPelayanan->dati2wp = (!empty($request->kabkotwp[$i]) ? $request->kabkotwp[$i] : $user->kddati2);
                    $dPelayanan->telpwp = (!empty($request->notelpwp[$i])) ? $request->notelpwp[$i] : $user->telp;
                    $dPelayanan->emailwp = (!empty($request->emailwp[$i])) ? $request->emailwp[$i] : $user->alamatemail;

                    $dPelayanan->kodejenisperhitungan = $request->kodejenisperhitungan[$i];

                    $dPelayanan->idbiro = $request->idbiro[$i];
                    $dPelayanan->noskbiro = (!empty($request->noskbiro[$i]) ? $request->noskbiro[$i] : null);
                    $dPelayanan->nilai_kontrak = (!empty($request->nilai_kontrak[$i]) ?  preg_replace("/[^0-9]/", "", $request->nilai_kontrak[$i]) : null);

                    // REKLAME
                    $dPelayanan->nomorizinptsp = (!empty($request->nomorizinptsp[$i])) ? $request->nomorizinptsp[$i] : null;
                    $dPelayanan->teksreklame = $request->teks;
                    $dPelayanan->kodejenisreklame = $request->kodejenisreklame[$i];
                    $dPelayanan->masadetikperhari = $request->masadetik[$i];
                    $dPelayanan->tempatpasang = $request->tempatpasang[$i];
                    $dPelayanan->alamatpasang = $request->alamatpasang[$i];
                    $dPelayanan->nokavpasang = $request->nokavpasang[$i];
                    $dPelayanan->rtpasang = (!empty($request->rtpasang[$i]) ? $request->rtpasang[$i] : null);
                    $dPelayanan->rwpasang = (!empty($request->rwpasang[$i]) ?  $request->rwpasang[$i] : null);
                    $dPelayanan->kodepospasang = (!empty($refPbb->kd_pos_kelurahan) ? $refPbb->kd_pos_kelurahan : null);
                    $dPelayanan->kodekelpasang = $request->kodekelpasang[$i];
                    $dPelayanan->kodekecpasang =  $request->kodekecpasang[$i];
                    $dPelayanan->kodedati2pasang =  $request->kodedati2pasang[$i];
                    $dPelayanan->kodejalan = $request->kodekelasjalan[$i];
                    $dPelayanan->kelpasang = $request->kelurahanpemasangan[$i];
                    $dPelayanan->kecpasang = $request->kecamatanpemasangan[$i];
                    $dPelayanan->dati2pasang = $request->kabkotpemasangan[$i];
                    $dPelayanan->keterangan_objek = $request->keterangan_objek[$i];
                    // $dPelayanan->noppbbreklame = preg_replace("/[^0-9]/", "", $request->noppbbreklame[$i]);

                    $dPelayanan->nopolreklame = (!empty($request->nopol[$i])) ? $request->nopol[$i] : null;
                    $dPelayanan->keteranganreklame = $request->keteranganreklame[$i];
                    $dPelayanan->kodestatusreklame = $request->kodestatusreklame[$i];
                    // $dPelayanan->kodelokasipemasangan = $request->kodelokasipemasangan[$i];
                    $dPelayanan->kodelokasipemasangan = 'N';

                    $dPelayanan->kodekelasjalan = $request->kelasjalan[$i];
                    // $dPelayanan->namakelas = $request->namakelasjalan[$i];

                    $dPelayanan->kodeletakreklame = $request->kodeletakreklame[$i];

                    $dPelayanan->panjang1 = $request->panjang1[$i];
                    $dPelayanan->lebar1 = $request->lebar1[$i];
                    $dPelayanan->panjang2 = $request->panjang2[$i];
                    $dPelayanan->lebar2 = $request->lebar2[$i];
                    $dPelayanan->panjang3 = $request->panjang3[$i];
                    $dPelayanan->lebar3 = $request->lebar3[$i];
                    $dPelayanan->panjang4 = $request->panjang4[$i];
                    $dPelayanan->lebar4 = $request->lebar4[$i];
                    $dPelayanan->luasreklame = round($request->luasreklame[$i], 2);
                    // $dPelayanan->tinggireklame = $request->tinggireklame[$i];
                    $dPelayanan->ketinggianreklame = round($request->ketinggianreklame[$i], 2);

                    // data lama
                    $dPelayanan->panjang1_lama = $request->panjang1_lama[$i];
                    $dPelayanan->lebar1_lama = $request->lebar1_lama[$i];
                    $dPelayanan->panjang2_lama = $request->panjang2_lama[$i];
                    $dPelayanan->lebar2_lama = $request->lebar2_lama[$i];
                    $dPelayanan->panjang3_lama = $request->panjang3_lama[$i];
                    $dPelayanan->lebar3_lama = $request->lebar3_lama[$i];
                    $dPelayanan->panjang4_lama = $request->panjang4_lama[$i];
                    $dPelayanan->lebar4_lama = $request->lebar4_lama[$i];

                    $dPelayanan->luasreklame_lama = round($request->luasreklame_lama[$i], 2);
                    // $dPelayanan->tinggireklame_lama = $request->tinggireklame_lama[$i];
                    $dPelayanan->ketinggianreklame_lama = $request->ketinggianreklame_lama[$i];

                    // $dPelayanan->lebihsempadan = $request->lebihsempadan[$i];
                    // $dPelayanan->jumlahmuka = $request->jumlahmuka[$i];
                    $dPelayanan->jumlahpemasangan = $request->jumlahpemasangan[$i];
                    $dPelayanan->masapajak = $request->masapajak[$i];
                    $dPelayanan->tglawal = $request->tglawal[$i];
                    $dPelayanan->tglakhir = $request->tglakhir[$i];
                    $dPelayanan->tglawalbaru = $request->tglawalbaru[$i];
                    $dPelayanan->tglakhirbaru = $request->tglakhirbaru[$i];
                    $dPelayanan->kodejenisproduk = $request->kodejenisproduk[$i];

                    $dPelayanan->kodeprodukreklame = $request->kodeprodukreklame[$i];
                    $dPelayanan->keterangan = $request->keterangan[$i];
                    $dPelayanan->flagstatuspelayanan = 0;

                    // $dPelayanan->pengenal = $request->pengenal[$i];
                    $dPelayanan->longitude = $request->longitude[$i];
                    $dPelayanan->latitude = $request->latitude[$i];

                    $id_pelayanan = $request->id_pelayanan[$i];

                    if ($dPelayanan->save()) {
                        $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID WHERE A.PELAYANANID ='$id_pelayanan' order by dokumenid");

                        foreach ($dataPendukung as $pendukung) {
                            if (!empty($request->use_last_document[0][$pendukung->dokumenid])) {
                                $dPendukung = new DPendukungPelayanan;
                                $extention = explode('.', $request->use_last_document[0][$pendukung->dokumenid]);
                                $dPendukung->idmpelayanan = $masterPelayanan->id;
                                $dPendukung->dokumenid = $pendukung->dokumenid;
                                $dPendukung->filelampiran = $request->use_last_document[0][$pendukung->dokumenid];
                                $dPendukung->filetype = end($extention);
                                $dPendukung->save();
                            } else
                            if ($request->hasFile('imagedokumenpendukung' . $pendukung->dokumenid)) {
                                $dokumen = $request->file('imagedokumenpendukung' . $pendukung->dokumenid);
                                if (!empty($dokumen[0])) {
                                    $dokumen = $dokumen[0];

                                    if ($request->form_multiple > 1) {
                                        $filename = str_replace('/', '_', $pendukung->dokumen) . '_' . $user->nik_npwp_nokehakiman . '_' . $id_pelayanan . '.' . $dokumen->getClientOriginalExtension();
                                    } else {
                                        $filename = str_replace('/', '_', $pendukung->dokumen) . '_' . $masterPelayanan->id . '.' . $dokumen->getClientOriginalExtension();
                                    }


                                    $upload_hcp = $hcp->uploadHCPFileNew($dokumen, str_replace(' ', '_', $filename), $user->nik_npwp_nokehakiman, self::KDJENISREF);
                                    $filename = 'HCP://' . $filename;
                                    if (in_array($upload_hcp['code'], array('200', '201', '409'))) {
                                        $dPendukung = new DPendukungPelayanan;
                                        $dPendukung->idmpelayanan = $masterPelayanan->id;
                                        $dPendukung->dokumenid = $pendukung->dokumenid;
                                        $dPendukung->filelampiran =  $filename;
                                        $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                                        $dPendukung->save();
                                    } else {
                                        throw new Exception("gagal memproses dokumen ke HCP");
                                    }
                                    // $pajakonlinefiles = config('bprd.pajakonlinefiles');
                                    // $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;

                                    // $dokumen->move($destination, $filename);

                                }
                            }
                        }
                    }
                }
            }
            // return json_encode('here');
            // return json_encode($request->all());
            DB::commit();
            session()->flash('success', "Pelaporan pelayanan berhasil dibuat");
            // return redirect('wp/reklame');
            return response()->json(array(
                'code' => 200,
                'message' => 'Pelaporan pelayanan berhasil dibuat'
            ));
        } catch (\Exception $e) {
            Log::error('Error Permohonan Perpanjangan Reklame');
            Log::error($request->all());
            Log::error($e->getMessage());
            Log::error($e);
            DB::rollBack();
            return response()->json(array(
                'code' => 500,
                'message' => 'Terjadi kesalahan saat memproses data. Silahkan hubungi UPPD terkait.'
            ));
            //     // return redirect()->back();
        }
    }

    // public function validasiPelayanan(Request $request)
    // {
    //     //validasi nomor ketetapan
    //     $response = [
    //         'exist' => false,
    //         'valid' => false,
    //         'perpanjang' => false,
    //         'message' => null,
    //         'nomorketetapan' => $request->encode ? base64_encode($request->nomorpenetapan) : $request->nomorpenetapan
    //     ];
    //     $nopd = RefReklame::select('nomorpenetapan', 'nopd')->where('nomorpenetapan', $request->nomorpenetapan)->first();

    //     if (empty($nopd)) {
    //         $response['message'] = 'Nomor SKPD yang anda input tidak ditemukan';
    //     } else{
    //         $validasi = DB::select("select * from (SELECT A.*, RANK () OVER (PARTITION BY NOPD ORDER BY PASANG_AKHIR DESC) rnk
    //         FROM VW_REF_REKLAME A where nopd=?) where rnk=1", [$nopd->nopd]);

    //         if ($validasi) {
    //             $validasi = $validasi[0];
    //             $akhirpasang = new Carbon($validasi->pasang_akhir);
    //             $max_keterlambatan = $akhirpasang->diffInYears(Carbon::now());
    //             if ($request->nomorpenetapan == $validasi->nomorpenetapan) {
    //                 $response['valid'] = true;
    //                 // if ($request->pelayananid == 26) {
    //                 //     $exist = DPelayananReklame::where('nomorskpdlama', $request->nomorpenetapan)->count();
    //                 //     // dd(now()->diffInDays(Carbon::parse($validasi->pasang_akhir), false));
    //                 //     if (now()->diffInDays(Carbon::parse($validasi->pasang_akhir), false) > 40) {
    //                 //         $response['exist'] = true;
    //                 //         $response['perpanjang'] = true;
    //                 //         $response['message'] = "Nomor SKPD masih dalam masa aktif pemasangan. Perpanjangan dapat dilakukan H-40 BDU";
    //                 //     } else if ($exist > 0 && ($exist >= $max_keterlambatan)) {
    //                 //         $response['exist'] = true;
    //                 //         $response['perpanjang'] = true;
    //                 //         $response['message'] = "Nomor SKPD Sudah di lakukan proses perpanjangan, melalui Pajak Online!";

    //                 //         // return json_encode($response);
    //                 //     } else {

    //                 //         $response['exist'] = false;
    //                 //         $response['perpanjang'] = true;
    //                 //         $response['message'] = "Nomor SKPD valid!";
    //                 $exist = DPelayananReklame::where('nomorskpdlama', $request->nomorpenetapan)->count();
    //                 // dd(now()->diffInDays(Carbon::parse($validasi->pasang_akhir), false));
    //                 if (now()->diffInDays(Carbon::parse($validasi->pasang_akhir), false) > 40) {
    //                     $response['exist'] = true;
    //                     $response['perpanjang'] = true;
    //                     $response['message'] = "Nomor SKPD masih dalam masa aktif pemasangan. Perpanjangan dapat dilakukan H-40 BDU";
    //                 } else if ($exist > 0 && ($exist >= $max_keterlambatan)) {
    //                     $response['exist'] = true;
    //                     $response['perpanjang'] = true;
    //                     $response['message'] = "Nomor SKPD Sudah di lakukan proses perpanjangan, melalui Pajak Online!";

    //                     // return json_encode($response);
    //                 } else {
    //                     //check sudah di bayar
    //                     $cek_bill = BillReklame::where([
    //                         'nomorpenetapan','=',$request->nomorpenetapan
    //                     ])->first();

    //                     // if (!empty($cek_bill) && $cek_bill->STATUS_DIBAYAR != 'SUDAH DIBAYAR') {
    //                     //     $response['valid'] = false;
    //                     //     $response['exist'] = true;
    //                     //     $response['perpanjang'] = false;
    //                     //     $response['message'] = "Nomor SKPD yang di input belum di lakukan pembayaran, tidak dapat dilakukan permohonan pelayanan dgn SKPD tersebut";
    //                     // } else {
    //                         $response['exist'] = false;
    //                         $response['perpanjang'] = true;
    //                         $response['message'] = "Nomor SKPD valid!";
    //                     // }


    //                         //cek skpd sudah di bayar apa belum
    //                         $billPembayaran = BillReklame::where([
    //                             'NO_SKPD' => $request->nomorpenetapan
    //                         ])->first();

    //                         if (!empty($billPembayaran) && $billPembayaran->status_bayar != 'SUDAH DIBAYAR') {
    //                             $response['valid'] = false;
    //                             $response['exist'] = true;
    //                             $response['perpanjang'] = false;
    //                             $response['message'] = "Nomor SKPD belum di lakukan pembayaran, tidak dapat dilakukan permohonan pelayanan.";
    //                         }
    //                         return json_encode($response);
    //                     }
    //                 } else if ($request->pelayananid == 27) {
    //                     $check_exist = MasterPelayanan::where([
    //                         ['no_ketetapan_lama', '=', $request->nomorpenetapan],
    //                         ['status', '!=', 4],
    //                         ['id_pelayanan', '=', $request->pelayananid]
    //                     ])->first();

    //                     if (!empty($check_exist)) {
    //                         $response['exist'] = true;
    //                         $response['message'] = "Masih terdapat permohonan pelayanan pembetulan yang aktif, untuk No. SKPD tersebut";
    //                     } else {
    //                         $response['exist'] = false;
    //                         $response['perpanjang'] = true;
    //                         $response['message'] = "Nomor SKPD valid!";
    //                     }
    //                 }
    //             } else {
    //                 $response['message'] = 'Nomor SKPD yang anda input bukan skpd terakhir. SKPD terkahir anda ['.$validasi->nomorpenetapan.' ] '.Carbon::parse($validasi->pasang_awal)->format('d-M-Y').' - '.Carbon::parse($validasi->pasang_akhir)->format('d-M-Y') ;
    //                 // return json_encode($response);
    //             }
    //         }
    //     }


    //     return json_encode($response);
    // }

    public function validasiPelayanan(Request $request)
    {
        //validasi nomor ketetapan
        $response = [
            'exist' => false,
            'valid' => false,
            'perpanjang' => false,
            'message' => null,
            'nomorketetapan' => $request->encode ? base64_encode($request->nomorpenetapan) : $request->nomorpenetapan
        ];
        $nopd = RefReklame::select('nomorpenetapan', 'nopd')->where('nomorpenetapan', $request->nomorpenetapan)->first();

        if (empty($nopd)) {
            $response['message'] = 'Nomor SKPD yang anda input tidak ditemukan';
        } else{
            $validasi = DB::select("select * from (SELECT A.*, RANK () OVER (PARTITION BY NOPD ORDER BY PASANG_AKHIR DESC) rnk
            FROM VW_REF_REKLAME A where nopd=?) where rnk=1", [$nopd->nopd]);

            if ($validasi) {
                $validasi = $validasi[0];
                $akhirpasang = new Carbon($validasi->pasang_akhir);
                $max_keterlambatan = $akhirpasang->diffInYears(Carbon::now());
                if ($request->nomorpenetapan == $validasi->nomorpenetapan) {
                    $response['valid'] = true;
                    if ($request->pelayananid == 26) {
                        $exist = DPelayananReklame::join('tbl_master_pelayanan', 'tbl_d_pelayanan_reklame.idmpelayanan', '=', 'tbl_master_pelayanan.id')->where('tbl_master_pelayanan.id_pelayanan', '26')->where('nomorskpdlama', $request->nomorpenetapan)->count();
                        // dd(now()->diffInDays(Carbon::parse($validasi->pasang_akhir), false));
                        if (now()->diffInDays(Carbon::parse($validasi->pasang_akhir), false) > 40) {
                            $response['exist'] = true;
                            $response['perpanjang'] = true;
                            $response['message'] = "Nomor SKPD masih dalam masa aktif pemasangan. Perpanjangan dapat dilakukan H-40 BDU";
                        } else if ($exist > 0 && ($exist >= $max_keterlambatan)) {
                            $response['exist'] = true;
                            $response['perpanjang'] = true;
                            $response['message'] = "Nomor SKPD Sudah di lakukan proses perpanjangan, melalui Pajak Online!";

                            // return json_encode($response);
                        } else {

                            $response['exist'] = false;
                            $response['perpanjang'] = true;
                            $response['message'] = "Nomor SKPD valid!";

                            //cek skpd sudah di bayar apa belum
                            // $billPembayaran = BillReklame::where([
                            //     'NO_SKPD' => $request->nomorpenetapan
                            // ])->first();

                            // if (!empty($billPembayaran) && $billPembayaran->status_bayar != 'SUDAH DIBAYAR') {
                            //     $response['valid'] = false;
                            //     $response['exist'] = true;
                            //     $response['perpanjang'] = false;
                            //     $response['message'] = "Nomor SKPD belum di lakukan pembayaran, tidak dapat dilakukan permohonan pelayanan.";
                            // }
                            return json_encode($response);
                        }
                    } else if ($request->pelayananid == 27) {
                        $check_exist = MasterPelayanan::where([
                            ['no_ketetapan_lama', '=', $request->nomorpenetapan],
                            ['status', '!=', 4],
                            ['id_pelayanan', '=', $request->pelayananid]
                        ])->first();

                        if (!empty($check_exist)) {
                            $response['exist'] = true;
                            $response['message'] = "Masih terdapat permohonan pelayanan pembetulan yang aktif, untuk No. SKPD tersebut";
                        } else {
                            $response['exist'] = false;
                            $response['perpanjang'] = true;
                            $response['message'] = "Nomor SKPD valid!";
                        }
                    }
                } else {
                    $response['message'] = 'Nomor SKPD yang anda input bukan skpd terakhir. SKPD terkahir anda ['.$validasi->nomorpenetapan.' ] '.Carbon::parse($validasi->pasang_awal)->format('d-M-Y').' - '.Carbon::parse($validasi->pasang_akhir)->format('d-M-Y') ;
                    // return json_encode($response);
                }
            }
        }


        return json_encode($response);
    }

    public function checkNK(Request $request)
    {
        $rekDetail = RekDetailPerpanjangan::where('nomorpenetapan', $request->nomorpenetapan)->first();
        $standarNK = RekStandarNK::where('jenis', $rekDetail->jenis)->where('pemda', $rekDetail->lokasi_reklame)->where('kelas', $rekDetail->kelasjalan)->first();
        $tglawal = new Carbon($rekDetail->awalpasang);
        $tglawal->addDays(1);
        $date1 = strtotime($tglawal);
        $date2 = strtotime(date("Y-m-d", $date1) . " + 1 year");
        $days = $date2 - $date1;
        $days = round($days / (60 * 60 * 24)) + 1;
        $snkHarian = round($standarNK->standar / $days);
        $snk = $snkHarian * $request->masapajak * $request->luas;
        return $snk;
    }

    public function checkNK2($request)
    {
        $rekDetail = RekDetailPerpanjangan::where('nomorpenetapan', $request->nomorpenetapan)->first();
        $standarNK = RekStandarNK::where('jenis', $rekDetail->jenis)->where('pemda', $rekDetail->lokasi_reklame)->where('kelas', $rekDetail->kelasjalan)->first();

        // return $standarNK;
        $tglawal = new Carbon($rekDetail->awalpasang);
        $tglawal->addDays(1);
        $tglawal->addYears($request->formid);
        $date1 = strtotime($tglawal);
        $date2 = strtotime(date("Y-m-d", $date1) . " + 1 year");
        $days = $date2 - $date1;
        $days = round($days / (60 * 60 * 24)) + 1;
        $snkHarian = (!empty($standarNK) ? round($standarNK->standar / $days) : 0);
        $snk = $snkHarian * $request->masapajak * $request->luas;
        return $snk;
    }

    public function updatePelayanan(Request $request)
    {
        // $refPbb = RefWilayahPbb::where('unit_kewenangan', $request->unit_kewenangan)
        //     ->where('namakelurahan', $request->kelurahanpemasangan)
        //     ->where('namakecamatan', $request->kecamatanpemasangan)
        //     ->where('namawilayah', $request->kabkotpemasangan)
        //     ->first();
        // return json_encode($refPbb);
        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);
        DB::beginTransaction();
        try {
            // MasterPelayanan::where('id', $request->id_table_dpelayanan)->update(array(
            //     'no_skpdlb' => empty($request->no_skpdlb) ? null : $request->no_skpdlb
            // ));
            $kantor_wewenang = Kantor::where([
                ['KD_DATI2', '=', $request->kabkotpemasangan],
                ['KD_KECAMATAN', '=', $request->kecamatanpemasangan]
            ])->first();
            if (!empty($request->no_skpd_lb)) {
                // $cek_skpdlb = RefReklameSkpdLb::where('no_skpd', $request->no_skpdlb)->first();
                // $cek_skpdlb = RefLebihBayar::where('nomorpenetapan', $request->no_skpdlb)->where('sisa', '>', 0)->first();

                $cek_skpdlb = RefLebihBayar::where('nomorpenetapan', $request->no_skpd_lb)->first();

                // if (!empty($cek_skpdlb) && (empty($cek_skpdlb->sisa) || $cek_skpdlb->sisa > 0)) {
                //     $masterPelayanan->no_skpdlb = $request->no_skpdlb;
                // }

                if (!empty($cek_skpdlb)) {
                // return json_encode($cek_skpdlb);

                    MasterPelayanan::where('id', $request->id_table_mpelayanan)->update(array(
                        'no_skpdlb' =>  ((empty($cek_skpdlb->sisa) || $cek_skpdlb->sisa > 0)) ? $request->no_skpd_lb : NULL
                    ));
                }
            }else{
                MasterPelayanan::where('id', $request->id_table_mpelayanan)->update(array(
                    'no_skpdlb' =>  NULL
                ));
            }

            // return json_encode($request->all());

            $dPelayanan = DPelayananReklame::find($request->id_table_dpelayanan);

            // KUASA
            $dPelayanan->idmpelayanan = $request->id_table_mpelayanan;
            // $dPelayanan->nomorskpdlama = $request->nomorskpdlama;
            // $dPelayanan->nopdreklame = $request->nopdreklame;
            $dPelayanan->jeniswp = $request->jeniswp;
            $dPelayanan->jeniskuasa = $request->jeniskuasa;
            $dPelayanan->namakuasa = $request->namakuasa;
            $dPelayanan->alamatkuasa = $request->alamatkuasa;
            $dPelayanan->rtkuasa = $request->rtkuasa;
            $dPelayanan->rwkuasa = $request->rwkuasa;
            $dPelayanan->kodeposkuasa = $request->kdposkuasa;
            $dPelayanan->kelurahankuasa = $request->kelurahankuasa;
            $dPelayanan->kecamatankuasa = $request->kecamatankuasa;
            $dPelayanan->kabkotkuasa = $request->kabkotkuasa;
            $dPelayanan->provinsikuasa = $request->provinsikuasa;
            $dPelayanan->nomortelpkuasa = $request->nomortelpkuasa;
            $dPelayanan->emailkuasa = $request->emailkuasa;

            // PEMILIK TIANG
            $npwptiang = $request->niktiang;
            if ($request->niktiang == null) {
                $npwptiang = $request->npwptiang;
            }
            $dPelayanan->niknpwppemilik = $npwptiang;
            $dPelayanan->namapemilik = $request->namapemilik;
            $dPelayanan->alamatpemilik = $request->alamattiang;
            $dPelayanan->rtpemilik = $request->rttiang;
            $dPelayanan->rwpemilik = $request->rwtiang;
            $dPelayanan->kodepospemilik = $request->kdpostiang;
            $dPelayanan->kodekelpemilik = $request->kodekeltiang;
            $dPelayanan->kelpemilik = $request->kelurahantiang;
            $dPelayanan->kodekecpemilik = $request->kodekectiang;
            $dPelayanan->kecpemilik = $request->kecamatantiang;
            $dPelayanan->kodedati2pemilik = $request->kodedati2tiang;
            $dPelayanan->dati2pemilik = $request->kabkottiang;
            $dPelayanan->telppemilik = $request->telppemilik;

            // PEMILIK PRODUK
            $npwpproduk = $request->nikproduk;
            if ($request->nikproduk == null) {
                $npwpproduk = $request->npwpproduk;
            }
            $dPelayanan->niknpwppemilikprod = $npwpproduk;
            $dPelayanan->namapemilikprod = $request->namapemilikprod;
            $dPelayanan->alamatpemilikprod = $request->alamatprod;
            $dPelayanan->rtpemilikprod = $request->rtprod;
            $dPelayanan->rwpemilikprod = $request->rwprod;
            $dPelayanan->kodepospemilikprod = $request->kdposprod;
            $dPelayanan->kelpemilikprod = $request->kelurahanprod;
            $dPelayanan->kodekelpemilikprod = $request->kodekelpemilikprod;
            $dPelayanan->kecpemilikprod = $request->kecamatanprod;
            $dPelayanan->kodekecpemilikprod = $request->kodekecpemilikprod;
            $dPelayanan->dati2pemilikprod = $request->kabkotprod;
            $dPelayanan->kodedati2pemilikprod = $request->kodedati2pemilikprod;
            $dPelayanan->telppemilikprod = $request->notelpprod;

            // WP
            $npwpwp = $request->nikwp;
            if ($request->nikwp == null) {
                $npwpwp = $request->npwpwp;
            }
            $dPelayanan->domisiliwp = $request->domisiliwp;
            $dPelayanan->niknpwpwp = $npwpwp;
            $dPelayanan->namawpreklame = $request->namawpreklame;
            $dPelayanan->alamatwpreklame = $request->alamatreklame;
            $dPelayanan->namawp = $request->namawp;
            $dPelayanan->alamatwp = $request->alamatwp;
            $dPelayanan->rtwp = $request->rtwp;
            $dPelayanan->rwwp = $request->rwwp;
            $dPelayanan->kodeposwp = $request->kdposwp;
            $dPelayanan->kodekelwp = $request->kodekelwp;
            $dPelayanan->kelwp = $request->kelurahanwp;
            $dPelayanan->kecwp = $request->kecamatanwp;
            $dPelayanan->kodekecwp = $request->kodekecwp;
            $dPelayanan->dati2wp = $request->kabkotwp;
            $dPelayanan->telpwp = $request->notelpwp;
            $dPelayanan->emailwp = $request->emailwp;

            $dPelayanan->idbiro = $request->idbiro;
            $dPelayanan->noskbiro = $request->noskbiro;
            $dPelayanan->nilai_kontrak = preg_replace("/[^0-9]/", "", $request->nilai_kontrak);

            $dPelayanan->kodejenisperhitungan = $request->kodejenisperhitungan;
            if ($request->id_pelayanan != 26) {
                $dPelayanan->tempatpasang = $request->tempatpasang;
                $dPelayanan->alamatpasang = $request->alamatpasang;
                $dPelayanan->nokavpasang = $request->nokavpasang;
                $dPelayanan->kodekelpasang = $request->kelurahanpemasangan;
                $dPelayanan->kodekecpasang = $request->kecamatanpemasangan;
                $dPelayanan->kodedati2pasang = $request->kabkotpemasangan;

                $dPelayanan->kelpasang = $request->nmkelurahanpemasangan;
                $dPelayanan->kecpasang = $request->nmkecamatanpemasangan;
                $dPelayanan->dati2pasang = $request->nmkabkotpemasangan;
                $dPelayanan->kodekelasjalan = $request->kodekelasjalan;
                $dPelayanan->kodejalan = $request->kodejalan;
                $dPelayanan->unit_kewenangan = $kantor_wewenang->unit_kewenangan_reklame;

            }

            $dPelayanan->longitude = $request->longitude;
            $dPelayanan->latitude = $request->latitude;
            // REKLAME
            $dPelayanan->nomorizinptsp = $request->nomorizinptsp;
            $dPelayanan->teksreklame = $request->teksreklame;
            $dPelayanan->kodejenisreklame = $request->kodejenisreklame;
            $dPelayanan->masadetikperhari = $request->masadetik;

            $dPelayanan->rtpasang = $request->rtpasang;
            $dPelayanan->rwpasang = $request->rwpasang;
            $dPelayanan->kodepospasang = $request->kodepospasang;


            // $dPelayanan->noppbbreklame = preg_replace("/[^0-9]/", "", $request->noppbbreklame);
            $dPelayanan->nopolreklame = $request->nopol;
            $dPelayanan->keteranganreklame = $request->keteranganreklame;
            if (!empty($request->kodestatusreklame)) {
                $dPelayanan->kodestatusreklame = $request->kodestatusreklame;
            }
            $dPelayanan->kodelokasipemasangan = $request->kodelokasipemasangan;


            $dPelayanan->kodeletakreklame = $request->kodeletakreklame;
            $dPelayanan->panjang1 = $request->panjang1;
            $dPelayanan->lebar1 = $request->lebar1;
            $dPelayanan->panjang2 = $request->panjang2;
            $dPelayanan->lebar2 = $request->lebar2;
            $dPelayanan->panjang3 = $request->panjang3;
            $dPelayanan->lebar3 = $request->lebar3;
            $dPelayanan->panjang4 = $request->panjang4;
            $dPelayanan->lebar4 = $request->lebar4;
            $dPelayanan->luasreklame = $request->luasreklame;
            $dPelayanan->tinggireklame = $request->tinggireklame;
            $dPelayanan->ketinggianreklame = $request->ketinggianreklame;
            $dPelayanan->lebihsempadan = $request->lebihsempadan;
            $dPelayanan->jumlahmuka = $request->jumlahmuka;
            $dPelayanan->jumlahpemasangan = $request->jumlahpemasangan;
            $dPelayanan->masapajak = $request->masapajak;
            $dPelayanan->tglawal = $request->tglawal;
            $dPelayanan->tglakhir = $request->tglakhir;
            $dPelayanan->tglawalbaru = $request->tglawalbaru;
            $dPelayanan->tglakhirbaru = $request->tglakhirbaru;
            $dPelayanan->kodejenisproduk = $request->kodejenisproduk;
            $dPelayanan->kodeprodukreklame = $request->kodeprodukreklame;
            $dPelayanan->keterangan = $request->keterangan;
            $dPelayanan->flagstatuspelayanan = 0;
            if ($dPelayanan->save())
                $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID
                    FROM TBL_M_PERSYARATAN a
                    JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
                    JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
                    WHERE A.PELAYANANID ='$request->id_pelayanan'
                    order by dokumenid");

            $list_hapus_dokumen = json_decode($request->list_hapus_dokumen);

            if (!empty($list_hapus_dokumen) && count($list_hapus_dokumen) > 0){
                foreach ($list_hapus_dokumen as $doc) {
                    $data_pendukung = DPendukungPelayanan::where('idmpelayanan', $doc->id_mpelayanan)->where('dokumenid', $doc->doc_id)->first();
                    $filename = str_replace('HCP://', '',  $data_pendukung->filelampiran);

                    $path =  "/Data-Wajib-Pajak" ."/".auth()->user()->nik_npwp_nokehakiman."depepe"."/".self::KDJENISREF."/".str_replace(' ', '_', $filename);
                    $response = $hcp->deleteHCPFileNew($path);
                    // if ($response['error'] == false) {
                        DPendukungPelayanan::where('idmpelayanan', $doc->id_mpelayanan)->where('dokumenid', $doc->doc_id)->delete();
                    // }else{
                        // throw new Exception("gagal menghapus dokumen");
                    // }
                }
            }

            foreach ($dataPendukung as $pendukung) {
                $pendukungPelayanan = null;
                if (!empty($request->file('imagedokumenpendukung' . $pendukung->dokumenid))) {
                    // $dokumen = $request->file('imagedokumenpendukung' . $pendukung->dokumenid);
                    // $folder = auth()->user()->nik_npwp_nokehakiman . 'depepe';
                    // $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    // $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
                    // $filename = str_replace('/', '_', $pendukung->dokumen) . date('dmyhis') . '.' . $dokumen->getClientOriginalExtension();
                    // $dokumen->move($destination, $filename);

                    // $pendukungPelayanan = DPendukungPelayanan::where('idmpelayanan', $request->id_table_mpelayanan)->where('dokumenid', $pendukung->dokumenid)->first();
                    // if (empty($pendukungPelayanan)) {
                    //     $pendukungPelayanan = new DPendukungPelayanan;
                    // }
                    // $pendukungPelayanan->idmpelayanan = $request->id_table_mpelayanan;
                    // $pendukungPelayanan->dokumenid = $pendukung->dokumenid;
                    // $pendukungPelayanan->filetype = $dokumen->getClientOriginalExtension();
                    // $pendukungPelayanan->filelampiran = $filename;
                    // $pendukungPelayanan->save();
                    $dokumen = $request->file('imagedokumenpendukung' . $pendukung->dokumenid);
                    if (!empty($dokumen)) {
                        $filename = str_replace('/', '_', $pendukung->dokumen) . '_' . $request->id_table_mpelayanan . '.' . $dokumen->getClientOriginalExtension();
                        $upload_hcp = $hcp->uploadHCPFileNew($dokumen, str_replace(' ', '_', $filename), auth()->user()->nik_npwp_nokehakiman, self::KDJENISREF);
                        $filename = 'HCP://' . $filename;
                        if (in_array($upload_hcp['code'], array('200', '201', '409'))) {
                            //
                            $dPendukung = DPendukungPelayanan::where('idmpelayanan', $request->id_table_mpelayanan)->where('dokumenid', $pendukung->dokumenid)->first();
                            if(empty($dPendukung)) {
                                $dPendukung = new DPendukungPelayanan;
                            }
                            $dPendukung->idmpelayanan = $request->id_table_mpelayanan;
                            $dPendukung->dokumenid = $pendukung->dokumenid;
                            $dPendukung->filelampiran = $filename;
                            $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                            $dPendukung->save();
                        } else {
                            // throw new Exception("gagal memproses dokumen ke server");
                            Log::error('file upload failed perubahan reklame');
                            Log::error($filename);
                            Log::error($upload_hcp);
                        }
                        // $pajakonlinefiles = config('bprd.pajakonlinefiles');
                        // $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;

                        // $dokumen->move($destination, $filename);

                    }
                }


            }

            DB::commit();
            session()->flash('success', "Edit pelayanan telah berhasil");
            // return redirect('wp/reklame');
            return response()->json(array(
                'code' => 200,
                'message' => 'Berhasil melakukan perubahan'
            ));
        } catch (\Exception $e) {
            // // //     //throw $th;
            Log::error($e->getMessage());
            Log::error($e);
            Log::error('Gagal proses perubahan Reklame IDMPELAYANAN'.$request->id_table_mpelayanan);
            Log::error($request->all());
            DB::rollBack();
            return response()->json(array(
                'code' => 500,
                'message' => 'Terjadi kesalahan saat memproses data.'
            ));
                // return redirect()->back();
        }
    }

    public function detailPelayanan($nomorpenetapan, $id)
    {
        $dataJenis = RefReklJenis::all();
        $dataStatus = RefStatusLokasi::all();
        $dataTipe = RefReklTipe::get();
        $masterPelayanan = MasterPelayanan::where([
            ['no_ketetapan_lama', '=', $nomorpenetapan],
            ['id', '=', $id]
        ])->first();
        // return json_encode($masterPelayanan);
        $dataDetail = DPelayananReklame::where('idmpelayanan', $id)
            ->join('REF_REKL_JENIS', 'tbl_d_pelayanan_reklame.kodejenisreklame', '=', 'ref_rekl_jenis.kode')
            ->join('dmp_vw_ref_kelurahan', function ($join) {
                $join->on('tbl_d_pelayanan_reklame.kodekelpasang', '=', 'dmp_vw_ref_kelurahan.kd_kelurahan')
                    ->on('tbl_d_pelayanan_reklame.kodekecpasang', '=', 'dmp_vw_ref_kelurahan.kd_kecamatan')
                    ->on('tbl_d_pelayanan_reklame.kodedati2pasang', '=', 'dmp_vw_ref_kelurahan.kd_dati2');
            })
            ->leftJoin('dmp_vw_ref_kelurahan domisili_wp', function ($join) {
                $join->on('tbl_d_pelayanan_reklame.kodekelwp', '=', 'domisili_wp.kd_kelurahan')
                    ->on('tbl_d_pelayanan_reklame.kodekecwp', '=', 'domisili_wp.kd_kecamatan')
                    ->on('tbl_d_pelayanan_reklame.dati2wp', '=', 'domisili_wp.kd_dati2');
            })
            ->leftJoin('vw_reklame_kelas_jalan_pergub27_2021', function ($join) {
                $join->on('tbl_d_pelayanan_reklame.kodekelasjalan', '=', 'vw_reklame_kelas_jalan_pergub27_2021.kelasjalan')
                    ->on('tbl_d_pelayanan_reklame.kodejenisreklame', '=', 'vw_reklame_kelas_jalan_pergub27_2021.kdjns');
            })
            ->select('tbl_d_pelayanan_reklame.*', 'REF_REKL_JENIS.namajenis', 'domisili_wp.nm_kecamatan as domisiliwp_namakec', 'domisili_wp.nm_kelurahan as domisiliwp_namakel', 'vw_reklame_kelas_jalan_pergub27_2021.namakelas')
            ->first();
        // return json_encode($dataDetail);
        $dataBiro = RefBiroReklame::select('no', 'nama')->where('tmt_akhir', '>', Carbon::today())->get();


        $detailPelayanan = $masterPelayanan->pelayananreklame;
        $pendukungPelayanan = $masterPelayanan->pendukungreklame;

        $user = auth()->user();
        $akhirpasang = (!empty($dataDetail->akhirpasang)) ? new Carbon($dataDetail->akhirpasang) : null;
        $awalpasang = (!empty($dataDetail->awalpasang)) ?  new Carbon($dataDetail->awalpasang) : null;
        $akhirpasangbaru = date('d-m-Y', strtotime($detailPelayanan->tglakhirbaru));
        $dataLetak = null;
        $masapajak = null;
        $pelayananid = null;
        $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID
        FROM TBL_M_PERSYARATAN a
        JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
        JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
        WHERE A.PELAYANANID ='$masterPelayanan->id_pelayanan'
        order by dokumenid");

        return view('wp.reklame.detail_pelayanan', compact('dataJenis', 'dataStatus', 'dataTipe', 'dataDetail', 'dataLetak', 'dataPendukung', 'dataBiro', 'user', 'masapajak', 'pelayananid', 'masterPelayanan', 'detailPelayanan', 'akhirpasangbaru', 'pendukungPelayanan'));
    }

    public function approveBerkas_old(Request $request)
    {
        $MPelayanan = MasterPelayanan::find($request->id);
        $DPelayanan = DPelayananReklame::where('idmpelayanan', $MPelayanan->id)->first();
        if ($MPelayanan->status != 3) {
            $MPelayanan->status = 1;
            // $DPelayanan = $MPelayanan->pelayananreklame;
            $DPelayanan->tglkirimkode = date('Y-m-d H:i:s');
            $DPelayanan->kodeverifikasi = generateKodeVerifikasi(5);
            $user = Auth::User();

            $message = "
            Kode Verifikasi untuk Pelayanan Perpanjangan Reklame Anda dengan Nomor Ketetapan $DPelayanan->nomorskpdlama, yang beralamat di $DPelayanan->alamatwpreklame adalah <br><br><strong>$DPelayanan->kodeverifikasi</strong><br><br>Silahkan input kode ini di menu pelayanan perpanjangan reklame.<br>
            Kode ini berlaku selama 5 menit setelah $DPelayanan->tglkirimkode
            <br /><br />
            Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.";
            Thread::generateMessageBySystem($message);
            Mail::to($user->alamatemail)->send(new PelayananOTP($DPelayanan));
        } else {
            $MPelayanan->status = 2;
        }

        $response['text'] = "Data gagal di approve. silakan kontak administrator!";
        $response['type'] = "error";
        if ($MPelayanan->save()) {
            $response['text'] = "Data berhasil di approve!";
            if ($MPelayanan->status == 1) {
                $DPelayanan->save();
                $response['text'] = "Data berhasil di approve, silahkan cek email/ halaman pesan anda untuk kode OTP!";
            }
            $response['type'] = "success";
        }

        echo json_encode($response);
    }

    public function deleteBerkas(Request $request)
    {
        $MPelayanan = MasterPelayanan::find($request->id);
        $DPelayanan = $request->type == 'reklame' ? DPelayananReklame::where('idmpelayanan', $MPelayanan->id)->first() : DPelayananReklameBiro::where('idmpelayanan', $MPelayanan->id)->first();

        $response['text'] = "Data gagal di approve. silakan kontak administrator!";
        $response['type'] = "error";
        $MPHistory = new MasterPelayananHistory;
        $MPHistory->id = $MPelayanan->id;
        $MPHistory->id_pelayanan = $MPelayanan->id_pelayanan;
        $MPHistory->jenispermohonan = $MPelayanan->jenispermohonan;
        $MPHistory->jenispajak = $MPelayanan->jenispajak;
        $MPHistory->tgl_entri = $MPelayanan->tgl_entri;
        $MPHistory->nop =  $MPelayanan->nop;
        $MPHistory->status =  $MPelayanan->status;
        $MPHistory->keterangan =  $MPelayanan->keterangan;
        $MPHistory->no_ketetapan_lama =  $MPelayanan->no_ketetapan_lama;
        $MPHistory->no_ketetapan_baru =  $MPelayanan->no_ketetapan_baru;
        $MPHistory->entri_by =  $MPelayanan->entri_by;
        if ($MPHistory->save()) {
            $DPHistory = new DPelayananReklameHistory;
            // KUASA
            $DPHistory->id = $DPelayanan->id;
            $DPHistory->idmpelayanan = $DPelayanan->idmpelayanan;
            $DPHistory->unit_kewenangan = $DPelayanan->unit_kewenangan;
            $DPHistory->nomorskpdlama = $DPelayanan->nomorskpdlama;
            $DPHistory->nopdreklame = $DPelayanan->nopdreklame;
            $DPHistory->jeniswp = $DPelayanan->jeniswp;
            $DPHistory->jeniskuasa = $DPelayanan->jeniskuasa;
            $DPHistory->niknpwpkuasa = $DPelayanan->niknpwpkuasa;
            $DPHistory->namakuasa = $DPelayanan->namakuasa;
            $DPHistory->alamatkuasa = $DPelayanan->alamatkuasa;
            $DPHistory->rtkuasa = $DPelayanan->rtkuasa;
            $DPHistory->rwkuasa = $DPelayanan->rwkuasa;
            $DPHistory->kodeposkuasa = $DPelayanan->kodeposkuasa;
            $DPHistory->kelurahankuasa = $DPelayanan->kelurahankuasa;
            $DPHistory->kecamatankuasa = $DPelayanan->kecamatankuasa;
            $DPHistory->kabkotkuasa = $DPelayanan->kabkotkuasa;
            $DPHistory->provinsikuasa = $DPelayanan->provinsikuasa;
            $DPHistory->nomortelpkuasa = $DPelayanan->nomortelpkuasa;
            $DPHistory->emailkuasa = $DPelayanan->emailkuasa;

            // PEMILIK TIANG
            $DPHistory->niknpwppemilik = $DPelayanan->niknpwppemilik;
            $DPHistory->namapemilik = $DPelayanan->namapemilik;
            $DPHistory->alamatpemilik = $DPelayanan->alamatpemilik;
            $DPHistory->rtpemilik = $DPelayanan->rtpemilik;
            $DPHistory->rwpemilik = $DPelayanan->rwpemilik;
            $DPHistory->kodepospemilik = $DPelayanan->kodepospemilik;
            $DPHistory->kodekelpemilik = $DPelayanan->kodekelpemilik;
            $DPHistory->kelpemilik = $DPelayanan->kelpemilik;
            $DPHistory->kodekecpemilik = $DPelayanan->kodekecpemilik;
            $DPHistory->kecpemilik = $DPelayanan->kecpemilik;
            $DPHistory->kodedati2pemilik = $DPelayanan->kodedati2pemilik;
            $DPHistory->dati2pemilik = $DPelayanan->dati2pemilik;
            $DPHistory->telppemilik = $DPelayanan->telppemilik;

            // PEMILIK PRODUK
            $DPHistory->niknpwppemilikprod = $DPelayanan->niknpwppemilikprod;
            $DPHistory->namapemilikprod = $DPelayanan->namapemilikprod;
            $DPHistory->alamatpemilikprod = $DPelayanan->alamatpemilikprod;
            $DPHistory->rtpemilikprod = $DPelayanan->rtpemilikprod;
            $DPHistory->rwpemilikprod = $DPelayanan->rwpemilikprod;
            $DPHistory->kodepospemilikprod = $DPelayanan->kodepospemilikprod;
            $DPHistory->kelpemilikprod = $DPelayanan->kelpemilikprod;
            $DPHistory->kodekelpemilikprod = $DPelayanan->kodekelpemilikprod;
            $DPHistory->kecpemilikprod = $DPelayanan->kecpemilikprod;
            $DPHistory->kodekecpemilikprod = $DPelayanan->kodekecpemilikprod;
            $DPHistory->dati2pemilikprod = $DPelayanan->dati2pemilikprod;
            $DPHistory->kodedati2pemilikprod = $DPelayanan->kodedati2pemilikprod;
            $DPHistory->telppemilikprod = $DPelayanan->telppemilikprod;

            // WP
            $DPHistory->domisiliwp = $DPelayanan->domisiliwp;
            $DPHistory->niknpwpwp = $DPelayanan->niknpwpwp;
            $DPHistory->namawpreklame = $DPelayanan->namawpreklame;
            $DPHistory->alamatwpreklame = $DPelayanan->alamatwpreklame;
            $DPHistory->namawp = $DPelayanan->namawp;
            $DPHistory->alamatwp = $DPelayanan->alamatwp;
            $DPHistory->rtwp = $DPelayanan->rtwp;
            $DPHistory->rwwp = $DPelayanan->rwwp;
            $DPHistory->kodeposwp = $DPelayanan->kodeposwp;
            $DPHistory->kodekelwp = $DPelayanan->kodekelwp;
            $DPHistory->kelwp = $DPelayanan->kelwp;
            $DPHistory->kecwp = $DPelayanan->kecwp;
            $DPHistory->kodekecwp = $DPelayanan->kodekecwp;
            $DPHistory->dati2wp = $DPelayanan->dati2wp;
            $DPHistory->telpwp = $DPelayanan->telpwp;
            $DPHistory->emailwp = $DPelayanan->emailwp;

            $DPHistory->idbiro = $DPelayanan->idbiro;
            $DPHistory->noskbiro = $DPelayanan->noskbiro;
            $DPHistory->nilai_kontrak = $DPelayanan->nilai_kontrak;

            $DPHistory->kodejenisperhitungan = $DPelayanan->kodejenisperhitungan;

            // REKLAME
            $DPHistory->nomorizinptsp = $DPelayanan->nomorizinptsp;
            $DPHistory->teksreklame = $DPelayanan->teksreklame;
            $DPHistory->kodejenisreklame = $DPelayanan->kodejenisreklame;
            $DPHistory->masadetikperhari = $DPelayanan->masadetikperhari;
            $DPHistory->tempatpasang = $DPelayanan->tempatpasang;
            $DPHistory->alamatpasang = $DPelayanan->alamatpasang;
            $DPHistory->nokavpasang = $DPelayanan->nokavpasang;
            $DPHistory->rtpasang = $DPelayanan->rtpasang;
            $DPHistory->rwpasang = $DPelayanan->rwpasang;
            $DPHistory->kodepospasang = $DPelayanan->kodepospasang;
            $DPHistory->kodekelpasang = $DPelayanan->kodekelpasang;
            $DPHistory->kelpasang = $DPelayanan->kelpasang;
            $DPHistory->kecpasang = $DPelayanan->kecpasang;
            $DPHistory->dati2pasang = $DPelayanan->dati2pasang;
            $DPHistory->noppbbreklame = $DPelayanan->noppbbreklame;
            $DPHistory->nopolreklame = $DPelayanan->nopolreklame;
            $DPHistory->keteranganreklame = $DPelayanan->keteranganreklame;
            $DPHistory->kodestatusreklame = $DPelayanan->kodestatusreklame;
            $DPHistory->kodelokasipemasangan = $DPelayanan->kodelokasipemasangan;
            $DPHistory->kodekelasjalan = $DPelayanan->kodekelasjalan;
            $DPHistory->kodeletakreklame = $DPelayanan->kodeletakreklame;
            $DPHistory->panjang1 = $DPelayanan->panjang1;
            $DPHistory->lebar1 = $DPelayanan->lebar1;
            $DPHistory->panjang2 = $DPelayanan->panjang2;
            $DPHistory->lebar2 = $DPelayanan->lebar2;
            $DPHistory->panjang3 = $DPelayanan->panjang3;
            $DPHistory->lebar3 = $DPelayanan->lebar3;
            $DPHistory->panjang4 = $DPelayanan->panjang4;
            $DPHistory->lebar4 = $DPelayanan->lebar4;
            $DPHistory->luasreklame = $DPelayanan->luasreklame;
            $DPHistory->tinggireklame = $DPelayanan->tinggireklame;
            $DPHistory->ketinggianreklame = $DPelayanan->ketinggianreklame;
            // data lama
            $DPHistory->panjang1_lama = $DPelayanan->panjang1_lama;
            $DPHistory->lebar1_lama = $DPelayanan->lebar1_lama;
            $DPHistory->panjang2_lama = $DPelayanan->panjang2_lama;
            $DPHistory->lebar2_lama = $DPelayanan->lebar2_lama;
            $DPHistory->panjang3_lama = $DPelayanan->panjang3_lama;
            $DPHistory->lebar3_lama = $DPelayanan->lebar3_lama;
            $DPHistory->panjang4_lama = $DPelayanan->panjang4_lama;
            $DPHistory->lebar4_lama = $DPelayanan->lebar4_lama;
            $DPHistory->luasreklame_lama = $DPelayanan->luasreklame_lama;
            $DPHistory->tinggireklame_lama = $DPelayanan->tinggireklame_lama;
            $DPHistory->ketinggianreklame_lama = $DPelayanan->ketinggianreklame_lama;
            $DPHistory->lebihsempadan = $DPelayanan->lebihsempadan;
            $DPHistory->jumlahmuka = $DPelayanan->jumlahmuka;
            $DPHistory->jumlahpemasangan = $DPelayanan->jumlahpemasangan;
            $DPHistory->masapajak = $DPelayanan->masapajak;
            $DPHistory->tglawal = $DPelayanan->tglawal;
            $DPHistory->tglakhir = $DPelayanan->tglakhir;
            $DPHistory->tglawalbaru = $DPelayanan->tglawalbaru;
            $DPHistory->tglakhirbaru = $DPelayanan->tglakhirbaru;
            $DPHistory->kodejenisproduk = $DPelayanan->kodejenisproduk;
            $DPHistory->kodeprodukreklame = $DPelayanan->kodeprodukreklame;
            $DPHistory->keterangan = $DPelayanan->keterangan;
            $DPHistory->flagstatuspelayanan = $DPelayanan->flagstatuspelayanan;
            if ($DPHistory->save()) {
                if ($DPelayanan->delete()) {
                    if ($MPelayanan->delete()) {
                        $response['text'] = "Data berhasil di hapus!";
                        $response['type'] = "success";
                    }
                }
            }
        }

        echo json_encode($response);
    }

    public function kirimUlangKode(Request $request)
    {
        $MPelayanan = MasterPelayanan::findOrFail($request->id);
        $DPelayanan = $MPelayanan->pelayananreklame;
        $DPelayanan->tglkirimkode = date('Y-m-d H:i:s');
        $DPelayanan->kodeverifikasi = generateKodeVerifikasi(5);
        $DPelayanan->save();
        $user = Auth::User();

        $message = "
        Kode Verifikasi untuk Pelayanan Perpanjangan Reklame Anda dengan Nomor Ketetapan $DPelayanan->nomorskpdlama, yang beralamat di $DPelayanan->alamatwpreklame adalah <br><br><strong>$DPelayanan->kodeverifikasi</strong><br><br>Silahkan input kode ini di menu pelayanan perpanjangan reklame.<br>
        Kode ini berlaku selama 5 menit setelah $DPelayanan->tglkirimkode
        <br /><br />
        Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.";
        Thread::generateMessageBySystem($message);

        Mail::to($user->alamatemail)->send(new PelayananOTP($DPelayanan));

        return json_encode([
            "message" => "Kode Verifikasi sudah dikirim, silahkan cek email/ halaman pesan Anda!"
        ]);
    }

    public function inputKode(Request $request)
    {
        $MPelayanan = MasterPelayanan::with('pelayananreklame')
            ->where('id', $request->id)
            ->whereHas('pelayananreklame', function ($query) use ($request) {
                $query->where('kodeverifikasi', $request->kodeverifikasi);
            })->first();
        if ($MPelayanan) {
            $expired = strtotime("+5 minutes", strtotime($MPelayanan->pelayananreklame->tglkirimkode));
            $now = strtotime(date('Y-m-d H:i:s'));
            if ($now > $expired) {
                $data['status'] = 'error';
                $data['message'] = 'Kode sudah tidak berlaku! Silahkan kirim ulang Kode Verifikasi!';
            } else {
                $data['status'] = 'success';
                $data['message'] = 'Berhasil! berkas Akan diverifikasi oleh Petugas!';
                $MPelayanan->status = 2;
                $MPelayanan->save();
            }
        } else {
            $data['status'] = 'error';
            $data['message'] = 'Kode Verifikasi anda tidak cocok!';
        }

        return json_encode($data);
    }

    public function cetakSpopd($nomorpenetapan)
    {
        $dataJenis = RefReklJenis::all()->toArray();
        $dataJenis = array_chunk($dataJenis, 2);
        $nomorpenetapan = base64_decode($nomorpenetapan);
        $masterPelayanan = MasterPelayanan::where([
            ['id', '=', $nomorpenetapan]
        ])
        ->join('tbl_m_user', 'tbl_master_pelayanan.entri_by', '=', 'tbl_m_user.nik_npwp_nokehakiman')
        ->select('tbl_master_pelayanan.*', 'tbl_m_user.nama as namawp')->first();

        if (empty($masterPelayanan))
            return redirect()->back();
        $data = DPelayananReklame::where('idmpelayanan', $nomorpenetapan)
            ->join('REF_REKL_JENIS', 'tbl_d_pelayanan_reklame.kodejenisreklame', '=', 'ref_rekl_jenis.kode')
            ->join('tbl_master_pelayanan', 'tbl_d_pelayanan_reklame.idmpelayanan', '=', 'tbl_master_pelayanan.id')
            ->leftJoin('dmp_vw_ref_kelurahan', function ($join) {
                $join->on('tbl_d_pelayanan_reklame.kodekelpasang', '=', 'dmp_vw_ref_kelurahan.kd_kelurahan')
                    ->on('tbl_d_pelayanan_reklame.kodekecpasang', '=', 'dmp_vw_ref_kelurahan.kd_kecamatan');
            })
            ->leftJoin('vw_reklame_kelas_jalan_pergub27_2021', function ($join) {
                $join->on('tbl_d_pelayanan_reklame.kodekelasjalan', '=', 'vw_reklame_kelas_jalan_pergub27_2021.kelasjalan')
                    ->on('tbl_d_pelayanan_reklame.kodejenisreklame', '=', 'vw_reklame_kelas_jalan_pergub27_2021.kdjns');
            })
            ->first();

            $no_poreklame = DPelayananReklame::where('idmpelayanan', $nomorpenetapan)->select('id')->first();
            $petugasApproval = PelayananPetugas::where([
                ['idnopelayanan', '=', $nomorpenetapan],
                ['status', '=', 4]
            ])
            ->join('tbl_m_user_petugas', 'tbl_pelayanan_petugas.petugas', '=', 'tbl_m_user_petugas.username')
            ->first();

            $skpdlb = null;
            if (!empty($data->no_skpdlb)) {
                // $skpdlb = RefReklameSkpdLb::where('no_skpd', $data->no_skpdlb)->select('tgl_daftar')->first();
                $skpdlb = RefReklame::where('nomorpenetapan', $data->no_skpdlb)->select('tglterbit')->first();
            }

            // return json_encode($skpdlb);
            // $masterPelayanan =
            // return json_encode($masterPelayanan);
        // $data = DPelayananReklame::join('tbl_master_pelayanan', 'tbl_d_pelayanan_reklame.idmpelayanan', '=', 'tbl_master_pelayanan.id')
        //         ->join('REF_REKL_JENIS', 'tbl_d_pelayanan_reklame.kodejenisreklame', '=', 'ref_rekl_jenis.kode')
        //          ->join('REKL_REF_TIPE_REKLAME', 'tbl_d_pelayanan_reklame.kodejenisproduk', '=', 'REKL_REF_TIPE_REKLAME.kodetipe')
        //         ->join('vw_ref_kelurahan', function ($join) {
        //             $join->on('tbl_d_pelayanan_reklame.kodekelpasang', '=', 'vw_ref_kelurahan.kd_kelurahan')
        //                 ->on('tbl_d_pelayanan_reklame.kodekecpasang', '=', 'vw_ref_kelurahan.kd_kecamatan');
        //         })
        //         ->leftJoin('vw_reklame_kelas_jalan_pergub27_2021', function ($join) {
        //             $join->on('tbl_d_pelayanan_reklame.kodekelasjalan', '=', 'vw_reklame_kelas_jalan_pergub27_2021.kelasjalan')
        //                 ->on('tbl_d_pelayanan_reklame.kodejenisreklame', '=', 'vw_reklame_kelas_jalan_pergub27_2021.kdjns');
        //         })
        //         ->where('tbl_d_pelayanan_reklame.idmpelayanan', $nomorpenetapan)
        //         ->first();
        // return json_encode($data);
        // $dataDetail = ($data->id_pelayanan == 26) ? RekDetailPerpanjangan::where('nomorpenetapan', $data->no_ketetapan_lama)->first() : null;
        // $jenisPerhitungan = "NILAI KONTRAK";
        // if ($data->kodejenisperhitungan == "N") {
        //     $jenisPerhitungan = "NILAI SEWA REKLAME";
        // }
        // return json_encode($data)
        $qrcodeApproval = null;
        if (!empty($petugasApproval)) {
            $qrcodeApproval = QrCode::format('png')
                // ->size(100)
                ->errorCorrection('H')
                ->generate($petugasApproval->username.' '.$petugasApproval->nama.' @ '.$petugasApproval->tgl);
        }

        $qrcodeWp = QrCode::format('png')
            // ->size(100)
            ->errorCorrection('H')
            ->generate($masterPelayanan->entri_by.' '.$masterPelayanan->namawp.' @ '.$masterPelayanan->tgl_entri);

        $pdf = PDF::loadView('pdf/spopd_pajak_reklame', compact('dataJenis', 'data', 'petugasApproval', 'no_poreklame', 'skpdlb', 'qrcodeApproval', 'qrcodeWp'));
        return $pdf->stream('spopd_pajak_reklame.pdf');
    }

    public function message(Request $request)
    {
        $data = PelayananPetugas::where('idnopelayanan', $request->id)->orderBy('id', 'desc')->first();
        return json_encode($data);
    }

    public function formSpopd(Request $request)
    {
        $nomorpenetapan = $request->nomor_penetapan;
        $pelayananid = $request->id_pelayanan;
        $formid = $request->id;

        $dataJenis = RefReklJenis::all();
        $dataStatus = RefStatusLokasi::all();
        $dataTipe = RefReklTipe::get();
        $dataDetail = RekDetailPerpanjangan::where('nomorpenetapan', $nomorpenetapan)->first();
        // return json_encode($dataDetail);
        // $dataDetail = RefReklameSkpdAkhir::where('nomorpenetapan', '=', $nomorpenetapan)->first();
        $wilayah_reklame = RefReklameWilayahPbb::where([
            ['kodewilayah', '=', $dataDetail->kodewilayah],
            ['kodekelurahan', '=', $dataDetail->kodekelurahan]
        ])->first();
        // return json_encode($dataDetail);
        $dataLetak = RefLetakReklame::all();
        $dataBiro = RefBiroReklame::select('no', 'nama')->where('tmt_akhir', '>', Carbon::today())->orderBy('no','asc')->get();
        $statusHistory = 'SIMR';
        $pelayananExist = DPelayananReklame::join('tbl_master_pelayanan', 'tbl_d_pelayanan_reklame.idmpelayanan', '=', 'tbl_master_pelayanan.id')->where('tbl_master_pelayanan.no_ketetapan_baru', $nomorpenetapan)->orderBy('tglakhirbaru', 'desc')->first();

        $user = auth()->user();
        $akhirpasang = new Carbon($dataDetail->akhirpasang);
        $awalpasang = new Carbon($dataDetail->awalpasang);
        // return json_encode(array(
        //     'awal_pasang' => $awalpasang->format('Y-m-d'),
        //     'akhir_pasang' => $akhirpasang->format('Y-m-d')
        // ));
        if ($formid != 0) {
            $akhirpasang->addYear($formid);
            $awalpasang->addYear($formid);
        }



        $detailPelayanan = null;
        $masapajak = null;
        //perlu penyesuaian jika penetapan dilakukan pembetulan via sim-r
        // if (!empty($pelayananExist)) {
        //     $akhirpasang = new Carbon($pelayananExist->tglakhirbaru);
        //     $awalpasang = new Carbon($pelayananExist->tglawalbaru);
        //     $statusHistory = 'PAJOL';
        //     if ($formid != 0) {
        //         $akhirpasang->addYear($formid);
        //         $awalpasang->addYear($formid);
        //     }
        // }



        $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID, NVL(prevDoc.FILELAMPIRAN,'') FILELAMPIRAN, b.MANDATORY FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID LEFT JOIN (SELECT DOKUMENID, FILELAMPIRAN FROM TBL_D_PDKG_PELAYANAN WHERE IDMPELAYANAN = " . (empty($pelayananExist) ? '0' : $pelayananExist->idmpelayanan) . ") prevDoc ON c.DOKUMENID = prevDoc.DOKUMENID WHERE A.PELAYANANID ='$pelayananid' order by dokumenid");

        return view('wp.reklame.form_spopd', compact('dataJenis', 'dataStatus', 'dataTipe', 'dataDetail', 'dataLetak', 'dataPendukung', 'dataBiro', 'detailPelayanan', 'user', 'masapajak', 'pelayananid', 'formid', 'akhirpasang', 'awalpasang', 'pelayananExist', 'statusHistory', 'wilayah_reklame'));
    }

    public function calculateNSR($request)
    {
        return $request;
    }

    public function generateEpenneng(Request $request)
    {
        // $dataDetail = DB::table('vw_bill_reklame')->join('tbl_master_pelayanan tmp', 'vw_bill_reklame.no_skpd', '=', 'tmp.no_ketetapan_baru')
        //                 ->join('tbl_d_pelayanan_reklame tdpr', 'tmp.id', '=' ,'tdpr.idmpelayanan')
        //                 ->select('vw_bill_reklame.no_skpd', 'vw_bill_reklame.alamat_pasang','vw_bill_reklame.namakelurahan','vw_bill_reklame.namakecamatan','vw_bill_reklame.namawilayah', 'vw_bill_reklame.pasang_awal','vw_bill_reklame.pasang_akhir','vw_bill_reklame.teks','vw_bill_reklame.luas', 'vw_bill_reklame.status_bayar', 'tdpr.longitude', 'tdpr.latitude')
        //                 ->where('vw_bill_reklame.no_skpd', $request->no_skpd)->first();
        $no_skpd = base64_decode($request->no_skpd);
        $dataDetail = DB::table('tbl_master_pelayanan tmp')
            ->join('tbl_d_pelayanan_reklame tdpr', 'tmp.id', '=', 'tdpr.idmpelayanan')
            ->join('vw_bill_reklame', 'tmp.no_ketetapan_baru', '=', 'vw_bill_reklame.no_skpd')
            ->select('vw_bill_reklame.no_skpd', 'vw_bill_reklame.alamat_pasang', 'vw_bill_reklame.namakelurahan', 'vw_bill_reklame.namakecamatan', 'vw_bill_reklame.namawilayah', 'vw_bill_reklame.pasang_awal', 'vw_bill_reklame.pasang_akhir', 'vw_bill_reklame.teks', 'vw_bill_reklame.luas', 'vw_bill_reklame.status_bayar', 'tdpr.longitude', 'tdpr.latitude', 'tmp.nop', 'vw_bill_reklame.masapajak')
            ->where('vw_bill_reklame.no_skpd', $no_skpd)->first();

        if (empty($dataDetail)) {
            return abort(404);
        }
        // $listPenetapan = RefReklame::with(['kantor', 'kodejenis'])
        //                  ->where('vw_ref_reklame.nopd', '=', $dataDetail->nop)
        //                  ->get();
        // return json_encode($dataDetail);
        $url = "https://pajakonline.jakarta.go.id";
        // $url = "https://pajol.bapenda";
        $qrcode = QrCode::format('png')
            ->merge(public_path('images/icon.png'), 0.5, true)->size(400)
            ->errorCorrection('H')
            // ->eye('circle')
            ->generate($url . '/reklame/informasi_qr/' . base64_encode($dataDetail->nop));
        // return json_encode($dataDetail);
        $dateDiff = Carbon::now()->diffInDays(Carbon::parse($dataDetail->pasang_akhir), false);
        $pdf = PDF::loadView('pdf.e_penneng', compact('dataDetail', 'qrcode', 'dateDiff'), [], [
            'title' => 'GENERATE_E_PENNENG',
            'format' => [170, 200]
        ]);
        return $pdf->stream();
        // return view('pdf.e_penneng', compact('dataDetail', 'qrcode'));


        // return response()->download(public_path('images/qrcode_'.$request->no_skpd.'.png'));
        // return view('qrCode');
    }

    public function objekbaruForm($pelayananid)
    {
        $dataJenis = RefReklJenis::all();
        $dataStatus = RefStatusLokasi::all();
        $dataTipe = RefReklTipe::get();
        $dataLetak = RefLetakReklame::all();
        $dataBiro = RefBiroReklame::select('no', 'nama')->where('tmt_akhir', '>', Carbon::today())->get();
        //check if exist permohonan pelayanan sebelumnya;

        $user = auth()->user();
        $detailPelayanan = null;
        $masapajak = null;
        // return json_encode($user);
        $pelayananExist = DPelayananReklame::leftJoin('tbl_master_pelayanan', 'tbl_d_pelayanan_reklame.idmpelayanan', '=', 'tbl_master_pelayanan.id')->where('tbl_master_pelayanan.id_pelayanan', $pelayananid)->where('tbl_master_pelayanan.entri_by', $user->nik_npwp_nokehakiman )->orderBy('tglakhirbaru', 'desc')->first();

        // $pelayananExist = DPelayananReklame::leftJoin('tbl_master_pelayanan', 'tbl_d_pelayanan_reklame.idmpelayanan', '=', 'tbl_master_pelayanan.id')->where('tbl_master_pelayanan.id_pelayanan', $pelayananid)->where('tbl_master_pelayanan.entri_by', $user->nik_npwp_nokehakiman )->orderBy('tglakhirbaru', 'desc')->first();

        // $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID WHERE A.PELAYANANID ='$pelayananid' order by dokumenid");

        $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID, NVL(prevDoc.FILELAMPIRAN,'') FILELAMPIRAN, b.MANDATORY FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID LEFT JOIN (SELECT DOKUMENID, FILELAMPIRAN FROM TBL_D_PDKG_PELAYANAN WHERE IDMPELAYANAN = " . (empty($pelayananExist) ? '0' : $pelayananExist->idmpelayanan) . ") prevDoc ON c.DOKUMENID = prevDoc.DOKUMENID WHERE A.PELAYANANID ='$pelayananid' order by dokumenid");
        // $dataDetail->namajenis ="L E D  (LARGE ELECTRONIC DISPLAY)";
        return view('wp.reklame.objekbaru', compact('dataJenis', 'dataStatus', 'dataTipe', 'dataLetak', 'dataPendukung', 'dataBiro', 'detailPelayanan', 'user', 'masapajak', 'pelayananid'));
    }

    public function getAlamatPemasangan(Request $request)
    {
        $list_alamat = DB::table('VW_REF_REKL_JALAN')->where([
            ['kodewilayah', '=', $request->kd_kecamatan],
            ['kodekota', '=', $request->kd_dati2]
        ])->pluck('namajalan', 'kodejalan')->toArray();
        $list_alamat_pasang = '<option value="">--Pilih tempat pasang--</option>';
        foreach ($list_alamat as $kd_alamat => $alamat) {
            $list_alamat_pasang  .= '<option value="' . $kd_alamat . '">' . $alamat . '</option>';
        }
        return $list_alamat_pasang;
    }

    public function getKodeJalan(Request $request)
    {
        $list_kelas_jalan = DB::table('VW_REF_REKL_JALAN')->join('VW_REKLAME_KELAS_JALAN_PERGUB27_2021', 'VW_REF_REKL_JALAN.KELASJALAN', '=', 'VW_REKLAME_KELAS_JALAN_PERGUB27_2021.KELASJALAN')->where([
            ['VW_REF_REKL_JALAN.KODEJALAN', '=', $request->kelas_jalan],
            ['VW_REKLAME_KELAS_JALAN_PERGUB27_2021.KDJNS', '=', $request->jenis_reklame]
        ])->first();
        return json_encode($list_kelas_jalan);
    }

    public function createPelayanan(Request $request)
    {
        // return json_encode($request->all());
        $user = auth()->user();
        DB::beginTransaction();
        try {
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);

            // $pelayananExist = DPelayananReklame::where('nomorskpdlama', $request->nomorskpdlama)->orderBy('tglakhirbaru', 'desc')->first();
            $kantor_wewenang = Kantor::where([
                ['KD_DATI2', '=', $request->kabkotpemasangan],
                ['KD_KECAMATAN', '=', $request->kecamatanpemasangan]
            ])->first();

            $kelas_jalan = DB::table('vw_ref_rekl_jalan')->where(
                [
                    ['kodejalan', '=', $request->alamatpemasangan],
                    ['kodewilayah', '=', $request->kecamatanpemasangan],
                    ['kodekota', '=', $request->kabkotpemasangan]
                ]
            )->first();

            // return json_encode($kantor_wewenang);
            $jenispermohonan = ucfirst($request->jenispermohonan);
            $masterPelayanan = new MasterPelayanan;

            if (!empty($request->no_skpdlb)) {
                // $cek_skpdlb = RefReklameSkpdLb::where('no_skpd', $request->no_skpdlb)->first();
                $cek_skpdlb = RefLebihBayar::where('nomorpenetapan', $request->no_skpdlb)->first();

                // return json_encode($cek_skpdlb);
                if (!empty($cek_skpdlb) && (empty($cek_skpdlb->sisa) || $cek_skpdlb->sisa > 0)) {
                    $masterPelayanan->no_skpdlb = $request->no_skpdlb;
                }
            }

            $masterPelayanan->id_pelayanan = $request->id_pelayanan;
            $masterPelayanan->jenispermohonan = $jenispermohonan;
            $masterPelayanan->jenispajak = self::KDJENISREF;
            $masterPelayanan->nop =  $request->nopdreklame;
            $masterPelayanan->no_ketetapan_lama = 0;
            $masterPelayanan->no_ketetapan_baru = 0;
            // $masterPelayanan->no_skpdlb = empty($request->no_skpdlb) ? null : $request->no_skpdlb;
            // $masterPelayanan->status = 2;
            $masterPelayanan->entri_by = $user->nik_npwp_nokehakiman;

            // $refPbb = RefWilayahPbb::where('unit_kewenangan', $request->unit_kewenangan)
            //     ->where('namakelurahan', $request->kelurahanpemasangan)
            //     ->where('namakecamatan', $request->kecamatanpemasangan)
            //     ->where('namawilayah', $request->kabkotpemasangan)
            //     ->first();

            // $refPbb = DB::table('DMP_VW_REF_DATI2')
            //             ->join('DMP_VW_REF_KECAMATAN', function ($join) {
            //                 $join->on('DMP_VW_REF_DATI2.KD_PROPINSI', '=', 'DMP_VW_REF_KECAMATAN.KD_PROPINSI')
            //                     ->on('DMP_VW_REF_DATI2.KD_DATI2', '=', 'DMP_VW_REF_KECAMATAN.KD_DATI2');
            //             })
            //             ->join('DMP_VW_REF_KELURAHAN', function ($join) {
            //                 $join->on('DMP_VW_REF_KECAMATAN.KD_DATI2', '=', 'DMP_VW_REF_KELURAHAN.KD_DATI2')
            //                 ->on('DMP_VW_REF_KECAMATAN.KD_KECAMATAN', '=', 'DMP_VW_REF_KECAMATAN.KD_KECAMATAN');
            //             })
            //             ->where(function($query) use ($request) {
            //                 $query->where('DMP_VW_REF_DATI2.KD_PROPINSI','=','31')
            //                     ->where(DB::RAW('TRIM(DMP_VW_REF_DATI2.KD_DATI2)'),'=',trim($request->kabkotpemasangan))
            //                     ->where(DB::RAW('TRIM(DMP_VW_REF_KECAMATAN.KD_KECAMATAN)'),'=',trim($request->kecamatanpemasangan))
            //                     ->where(DB::RAW('TRIM(DMP_VW_REF_KELURAHAN.KD_KELURAHAN)'),'=',trim($request->kelurahanpemasangan))
            //                     ;
            //             })->first();
            // return json_encode($refPbb);

            if ($masterPelayanan->save()) {
                $dPelayanan = new DPelayananReklame;
                // KUASA
                $dPelayanan->idmpelayanan = $masterPelayanan->id;
                $dPelayanan->unit_kewenangan = $kantor_wewenang->unit_kewenangan_reklame;
                $dPelayanan->nomorskpdlama = $request->nomorskpdlama;
                $dPelayanan->nopdreklame = $request->nopdreklame;
                $dPelayanan->jeniswp = $request->jeniswp;
                $dPelayanan->jeniskuasa = (!empty($request->jeniskuasa) ? $request->jeniskuasa : null);
                $dPelayanan->niknpwpkuasa = $request->niknpwpkuasa;
                $dPelayanan->namakuasa = $request->namakuasa;
                $dPelayanan->alamatkuasa = $request->alamatkuasa;
                $dPelayanan->rtkuasa = $request->rtkuasa;
                $dPelayanan->rwkuasa = $request->rwkuasa;
                $dPelayanan->kodeposkuasa = $request->kodeposkuasa;
                $dPelayanan->kelurahankuasa = $request->kelurahankuasa;
                $dPelayanan->kecamatankuasa = $request->kecamatankuasa;
                $dPelayanan->kabkotkuasa = $request->kabkotkuasa;
                $dPelayanan->provinsikuasa = $request->provinsikuasa;
                $dPelayanan->nomortelpkuasa = $request->nomortelpkuasa;
                $dPelayanan->emailkuasa = $request->emailkuasa;

                // PEMILIK TIANG
                // $npwptiang = (!empty($request->niktiang) ? $request->niktiang : $request->npwptiang);
                // // if ($request->niktiang == null) {
                // //     $npwptiang = $request->npwptiang;
                // // }

                // $dPelayanan->niknpwppemilik = $npwptiang;
                // $dPelayanan->namapemilik = $request->namapemilik;
                // $dPelayanan->alamatpemilik = $request->alamattiang;
                // $dPelayanan->rtpemilik = $request->rttiang;
                // $dPelayanan->rwpemilik = $request->rwtiang;
                // $dPelayanan->kodepospemilik = $request->kdpostiang;
                // $dPelayanan->kodekelpemilik = (!empty($request->kodekeltiang) ? $request->kodekeltiang : null );
                // $dPelayanan->kelpemilik = $request->kelurahantiang;
                // $dPelayanan->kodekecpemilik = (!empty($request->kodekectiang) ? $request->kodekectiang : null );
                // $dPelayanan->kecpemilik = $request->kecamatantiang;
                // $dPelayanan->kodedati2pemilik = (!empty($request->kodedati2tiang) ? $request->kodedati2tiang : null );
                // $dPelayanan->dati2pemilik = $request->kabkottiang;
                // $dPelayanan->telppemilik = (!empty($request->telppemilik) ? $request->telppemilik : null);

                // PEMILIK PRODUK
                $npwpproduk = (!empty($request->nikproduk) ? $request->nikproduk : $request->npwpproduk);
                // if ($request->nikproduk == null) {
                //     $npwpproduk = $request->npwpproduk;
                // }
                $dPelayanan->niknpwppemilikprod = $npwpproduk;
                $dPelayanan->namapemilikprod = $request->namapemilikprod;
                $dPelayanan->alamatpemilikprod = $request->alamatprod;
                $dPelayanan->rtpemilikprod = $request->rtprod;
                $dPelayanan->rwpemilikprod = $request->rwprod;
                $dPelayanan->kodepospemilikprod = $request->kdposprod;
                $dPelayanan->kelpemilikprod = $request->kelurahanprod;
                $dPelayanan->kodekelpemilikprod = (!empty($request->kodekelpemilikprod) ? $request->kodekelpemilikprod : null);
                $dPelayanan->kecpemilikprod = $request->kecamatanprod;
                $dPelayanan->kodekecpemilikprod = (!empty($request->kodekecpemilikprod) ? $request->kodekecpemilikprod : null);
                $dPelayanan->dati2pemilikprod = $request->kabkotprod;
                $dPelayanan->kodedati2pemilikprod = (!empty($request->kodedati2pemilikprod) ? $request->kodedati2pemilikprod : null);
                $dPelayanan->telppemilikprod = $request->notelpprod;
                $dPelayanan->emailpemilikprod = $request->emailprod;

                // WP
                $npwpwp = (!empty($request->nikwp) ? $request->nikwp : $request->npwpwp);
                // if ($request->nikwp == null) {
                //     $npwpwp = $request->npwpwp;
                // }
                $dPelayanan->domisiliwp = ($request->jeniswp == 'PRIBADI') ? $request->wilayah : $request->domisiliwp;
                $dPelayanan->niknpwpwp = ($request->jeniswp == 'PRIBADI') ? $npwpproduk : $npwpwp;
                $dPelayanan->namawpreklame = ($request->jeniswp == 'PRIBADI') ? $request->namapemilikprod : $request->namawpreklame;
                $dPelayanan->alamatwpreklame = ($request->jeniswp == 'PRIBADI') ? $request->alamatprod : $request->alamatreklame;
                $dPelayanan->namawp = ($request->jeniswp == 'PRIBADI') ? $request->namapemilikprod : $request->namawp;
                $dPelayanan->alamatwp = ($request->jeniswp == 'PRIBADI') ? $request->alamatprod : $request->alamatwp;
                $dPelayanan->rtwp = ($request->jeniswp == 'PRIBADI') ? $request->rtprod : $request->rtwp;
                $dPelayanan->rwwp = ($request->jeniswp == 'PRIBADI') ? $request->rwprod : $request->rwwp;
                $dPelayanan->kodeposwp = ($request->jeniswp == 'PRIBADI') ? $request->kdposprod : $request->kdposwp;
                $dPelayanan->kodekelwp = ($request->jeniswp == 'PRIBADI') ? (!empty($request->kodekelpemilikprod) ? $request->kodekelpemilikprod : null) : (!empty($request->kodekelwp) ? $request->kodekelwp : null);
                $dPelayanan->kelwp = ($request->jeniswp == 'PRIBADI') ? $request->kelurahanprod : $request->kelurahanwp;
                $dPelayanan->kecwp = ($request->jeniswp == 'PRIBADI') ? $request->kecamatanprod : $request->kecamatanwp;
                $dPelayanan->kodekecwp = ($request->jeniswp == 'PRIBADI') ? (!empty($request->kodekecpemilikprod) ? $request->kodekecpemilikprod : null) : (!empty($request->kodekecwp) ? $request->kodekecwp : null);
                $dPelayanan->dati2wp = ($request->jeniswp == 'PRIBADI') ? $request->kabkotprod : $request->kabkotwp;
                $dPelayanan->telpwp = ($request->jeniswp == 'PRIBADI') ? $request->notelpprod : $request->notelpwp;
                $dPelayanan->emailwp = empty($request->emailwp) ? $user->alamatemail : $request->emailwp;

                $dPelayanan->kodejenisperhitungan = $request->kodejenisperhitungan;

                $dPelayanan->idbiro = $request->idbiro;
                $dPelayanan->noskbiro = (!empty($request->noskbiro) ? $request->noskbiro : null);
                $dPelayanan->nilai_kontrak = (!empty($request->nilai_kontrak) ?  preg_replace("/[^0-9]/", "", $request->nilai_kontrak) : null);

                // REKLAME
                $dPelayanan->nomorizinptsp = $request->nomorizinptsp;
                $dPelayanan->teksreklame = $request->teks;
                $dPelayanan->kodejenisreklame = $request->kodejenisreklame;
                $dPelayanan->masadetikperhari = $request->masadetik;
                $dPelayanan->tempatpasang = $request->tempatpasang;
                $dPelayanan->alamatpasang = $request->alamatpasang;
                $dPelayanan->nokavpasang = $request->nokavpasang;
                $dPelayanan->rtpasang = (!empty($request->rtpasang) ? $request->rtpasang : null);
                $dPelayanan->rwpasang = (!empty($request->rwpasang) ?  $request->rwpasang : null);
                $dPelayanan->kodepospasang = (!empty($request->rwpasang) ? $request->kodepospasang : null);
                $dPelayanan->kodekelpasang =  $request->kelurahanpemasangan;
                $dPelayanan->kodekecpasang = $request->kecamatanpemasangan;
                $dPelayanan->kodedati2pasang = $request->kabkotpemasangan;
                $dPelayanan->kodejalan = $request->alamatpemasangan;
                $dPelayanan->alamatpasang = $request->alamatpasang;
                $dPelayanan->kelpasang = $request->nmkelurahanpemasangan;
                $dPelayanan->kecpasang = $request->nmkecamatanpemasangan;
                $dPelayanan->dati2pasang = $request->nmkabkotpemasangan;
                $dPelayanan->keterangan_objek = $request->keterangan_objek;
                // $dPelayanan->noppbbreklame = preg_replace("/[^0-9]/", "", $request->noppbbreklame);
                $dPelayanan->noppbbreklame = null;
                $dPelayanan->nopolreklame = $request->nopol;
                $dPelayanan->keteranganreklame = $request->keterangan;
                $dPelayanan->kodestatusreklame = $request->kodestatusreklame;
                $dPelayanan->kodelokasipemasangan = $request->kodelokasipemasangan;
                $dPelayanan->kodekelasjalan = $request->kodekelasjalan ?? $kelas_jalan->kelasjalan;
                $dPelayanan->kodeletakreklame = $request->kodeletakreklame;

                $dPelayanan->panjang1 = $request->panjang1;
                $dPelayanan->lebar1 = $request->lebar1;
                $dPelayanan->panjang2 = $request->panjang2;
                $dPelayanan->lebar2 = $request->lebar2;
                $dPelayanan->panjang3 = $request->panjang3;
                $dPelayanan->lebar3 = $request->lebar3;
                $dPelayanan->panjang4 = $request->panjang4;
                $dPelayanan->lebar4 = $request->lebar4;
                $dPelayanan->luasreklame = $request->luasreklame;
                $dPelayanan->tinggireklame = $request->tinggireklame;
                $dPelayanan->ketinggianreklame = $request->ketinggianreklame;

                // data lama
                $dPelayanan->panjang1_lama = $request->panjang1_lama;
                $dPelayanan->lebar1_lama = $request->lebar1_lama;
                $dPelayanan->panjang2_lama = $request->panjang2_lama;
                $dPelayanan->lebar2_lama = $request->lebar2_lama;
                $dPelayanan->panjang3_lama = $request->panjang3_lama;
                $dPelayanan->lebar3_lama = $request->lebar3_lama;
                $dPelayanan->panjang4_lama = $request->panjang4_lama;
                $dPelayanan->lebar4_lama = $request->lebar4_lama;
                $dPelayanan->luasreklame_lama = $request->luasreklame_lama;
                $dPelayanan->tinggireklame_lama = $request->tinggireklame_lama;
                $dPelayanan->ketinggianreklame_lama = $request->ketinggianreklame_lama;
                $dPelayanan->lebihsempadan = $request->lebihsempadan;
                $dPelayanan->jumlahmuka = 1;
                $dPelayanan->jumlahpemasangan = $request->jumlahpemasangan;
                $dPelayanan->masapajak = $request->masapajak;
                $dPelayanan->tglawal = $request->tglawal;
                $dPelayanan->tglakhir = $request->tglakhir;
                $dPelayanan->tglawalbaru = $request->tglawalbaru;
                $dPelayanan->tglakhirbaru = $request->tglakhirbaru;
                $dPelayanan->kodejenisproduk = $request->kodejenisproduk;
                $dPelayanan->kodeprodukreklame = $request->kodeprodukreklame;
                $dPelayanan->keterangan = $request->keterangan;
                $dPelayanan->flagstatuspelayanan = 0;

                $dPelayanan->pengenal = $request->pengenal;
                $dPelayanan->longitude = $request->longitude;
                $dPelayanan->latitude = $request->latitude;



                $id_pelayanan = $request->id_pelayanan;

                if ($dPelayanan->save()) {
                    $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID WHERE A.PELAYANANID ='$id_pelayanan' order by dokumenid");

                    foreach ($dataPendukung as $pendukung) {
                        if (!empty($request->use_last_document[$pendukung->dokumenid])) {
                            $dPendukung = new DPendukungPelayanan;
                            $extention = explode('.', $request->use_last_document[$pendukung->dokumenid]);
                            $dPendukung->idmpelayanan = $masterPelayanan->id;
                            $dPendukung->dokumenid = $pendukung->dokumenid;
                            $dPendukung->filelampiran = $request->use_last_document[$pendukung->dokumenid];
                            $dPendukung->filetype = end($extention);
                            $dPendukung->save();
                        } else
                                if ($request->hasFile('imagedokumenpendukung' . $pendukung->dokumenid)) {
                            $dokumen = $request->file('imagedokumenpendukung' . $pendukung->dokumenid);
                            if (!empty($dokumen)) {
                                $dokumen = $dokumen;

                                $filename = str_replace('/', '_', $pendukung->dokumen) . '_' . $masterPelayanan->id . '.' . $dokumen->getClientOriginalExtension();

                                $upload_hcp = $hcp->uploadHCPFileNew($dokumen, str_replace(' ', '_', $filename), $user->nik_npwp_nokehakiman, self::KDJENISREF);
                                $filename = 'HCP://' . $filename;
                                if (in_array($upload_hcp['code'], array('200', '201', '409'))) {
                                    $dPendukung = new DPendukungPelayanan;
                                    $dPendukung->idmpelayanan = $masterPelayanan->id;
                                    $dPendukung->dokumenid = $pendukung->dokumenid;
                                    $dPendukung->filelampiran = $filename;
                                    $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                                    $dPendukung->save();
                                } else {
                                    throw new Exception("gagal memproses dokumen ke HCP");
                                }
                                // $pajakonlinefiles = config('bprd.pajakonlinefiles');
                                // $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;

                                // $dokumen->move($destination, $filename);

                            }
                        }
                    }
                }
            }

            // return json_encode($request->all());
            DB::commit();
            session()->flash('success', "Pelaporan pelayanan berhasil dibuat");
            // return redirect('wp/reklame');
            return response()->json(array(
                'code' => 200,
                'message' => 'Pelaporan pelayanan berhasil dibuat'
            ));
        } catch (\Exception $e) {
            Log::error('Error Permohonan Baru Reklame');
            Log::error($request->all());
            Log::error($e->getMessage());
            DB::rollBack();
            return response()->json(array(
                'code' => 500,
                'message' => 'Terjadi kesalahan saat memproses data. Silahkan hubungi UPPD terkait.'
            ));
        }
    }

    public function approveBerkas(Request $request)
    {
        // $MPelayanan = MasterPelayanan::find($request->id);
        // if ($MPelayanan->status != 3) {
        //     $MPelayanan->status = 1;
        //     $DPelayanan = $MPelayanan->pelayananreklame;
        //     $DPelayanan->tglkirimkode = date('Y-m-d H:i:s');
        //     $DPelayanan->kodeverifikasi = generateKodeVerifikasi(5);
        //     $user = Auth::User();

        //     $message = "
        //     Kode Verifikasi untuk Pelayanan Perpanjangan Reklame Anda dengan Nomor Ketetapan $DPelayanan->nomorskpdlama, yang beralamat di $DPelayanan->alamatwpreklame adalah <br><br><strong>$DPelayanan->kodeverifikasi</strong><br><br>Silahkan input kode ini di menu pelayanan perpanjangan reklame.<br>
        //     Kode ini berlaku selama 5 menit setelah $DPelayanan->tglkirimkode
        //     <br /><br />
        //     Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.";
        //     Thread::generateMessageBySystem($message);
        //     Mail::to($user->alamatemail)->send(new PelayananOTP($DPelayanan));
        // } else {
        //     $MPelayanan->status = 2;
        // }

        // $response['text'] = "Data gagal di approve. silakan kontak administrator!";
        // $response['type'] = "error";
        // if ($MPelayanan->save()) {
        //     $response['text'] = "Data berhasil di approve!";
        //     if ($MPelayanan->status == 1) {
        //         $DPelayanan->save();
        //         $response['text'] = "Data berhasil di approve, silahkan cek email/ halaman pesan anda untuk kode OTP!";
        //     }
        //     $response['type'] = "success";
        // }

        // echo json_encode($response);

        $MPelayanan = MasterPelayanan::find($request->id);
        if ($MPelayanan) {
            // $expired = strtotime("+5 minutes", strtotime($MPelayanan->pelayananreklame->tglkirimkode));
            // $now = strtotime(date('Y-m-d H:i:s'));
            // if ($now > $expired) {
            //     $data['status'] = 'error';
            //     $data['message'] = 'Kode sudah tidak berlaku! Silahkan kirim ulang Kode Verifikasi!';
            // } else {
            $DPelayanan = (!empty($request->pelayanan) &&  in_array($request->pelayanan, array(32,33))) ? $MPelayanan->pelayananbiro : $MPelayanan->pelayananreklame;
            $DPelayanan->tglkirimkode = date('Y-m-d H:i:s');

            $data['type'] = 'success';
            $data['text'] = 'Berhasil! berkas Akan diverifikasi oleh Petugas!';
            $MPelayanan->status = 2;
            $MPelayanan->save();
            $DPelayanan->save();
            // }
        } else {
            $data['type'] = 'error';
            $data['text'] = 'Permohonan pelayanan tidak ditemukan';
        }

        echo json_encode($data);
    }

    public function cekBdu(Request $request)
    {
        //cek bdu 7 hari sebelum jatuh tempo
        $user = Auth::User();
        $getListWP = RefReklameObj::select('tbl_m_user.nik_npwp_nokehakiman', 'tbl_m_user.nama', 'tbl_m_user.alamatemail')
            ->join('tbl_m_user', function ($join) {
                $join->on('vw_ref_reklame_obj.no_ktp', '=', 'tbl_m_user.nik_npwp_nokehakiman')
                    ->orOn('vw_ref_reklame_obj.npwp_pusat', '=', 'tbl_m_user.nik_npwp_nokehakiman');
            })
            ->where(DB::RAW('(akhirpasang - 7)'), '=', Carbon::now()->startOfDay())
            ->groupBy('tbl_m_user.nik_npwp_nokehakiman', 'tbl_m_user.nama', 'tbl_m_user.alamatemail')
            ->get()
            ->toArray();

        return json_encode($getListWP);
        $getListObjekBaru = RefReklameObj::select(DB::RAW("(nopd || ' - ' || teks || ' ('|| to_char(akhirpasang, 'DD Mon YYYY') || ')') object_reklame"))
            //  ->whereRaw("(NO_KTP='022483861039000' OR NPWP_PUSAT='022483861039000')")
            ->where(DB::RAW('(akhirpasang - 7)'), '=', Carbon::now()->startOfDay())
            ->orderBy('akhirpasang', 'asc')
            ->get()
            ->toArray();
        return json_encode($getListObjekBaru);
        // // Carbon::now()->addDay(7);
        // if (!empty($getListObjekBaru)) {
        //     $list_object = array_column($getListObjekBaru, 'object_reklame');
        //     $html = '<ul><li>'.implode('</li><li>', $list_object).'</li></ul>' ;

        //     return $html;
        // }else{
        //     return 'No object will exp on 7 next days';
        // }

    }

    public function exportObject(Request $request)
    {
        // return json_encode($request->all());
        ini_set('memory_limit', '1024M');
        $user = Auth::User();
        try {
            // $query = RefReklameObj::select('vw_ref_reklame_obj.nopd', 'vw_ref_reklame_obj.luas', 'vw_ref_reklame_obj.alamat_pasang', 'vw_ref_reklame_obj.teks', 'vw_ref_reklame_obj.pemilik', 'vw_ref_reklame_obj.akhirpasang', 'vw_ref_reklame_skpd_akhir.nomorpenetapan' )
            //         ->join('vw_ref_reklame_skpd_akhir', 'vw_ref_reklame_obj.nopd', '=', 'vw_ref_reklame_skpd_akhir.nopd')
            //         ->whereRaw("(vw_ref_reklame_obj.NO_KTP='$user->nik_npwp_nokehakiman' OR vw_ref_reklame_obj.NPWP_PUSAT='$user->nik_npwp_nokehakiman')");

            $query = RefReklameSkpdAkhir::select('vw_ref_reklame_skpd_akhir.nopd', 'vw_ref_reklame_skpd_akhir.luas', 'vw_ref_reklame_skpd_akhir.alamat_pasang', 'vw_ref_reklame_skpd_akhir.teks', 'vw_ref_reklame_skpd_akhir.pemilik', 'vw_ref_reklame_skpd_akhir.pasang_akhir', 'vw_ref_reklame_skpd_akhir.nomorpenetapan')
                // ->join('vw_ref_reklame_skpd_akhir', 'vw_ref_reklame_obj.nopd', '=', 'vw_ref_reklame_skpd_akhir.nopd')
                ->whereRaw("(vw_ref_reklame_skpd_akhir.NO_KTP='$user->nik_npwp_nokehakiman' OR vw_ref_reklame_skpd_akhir.NPWP_PUSAT='$user->nik_npwp_nokehakiman')");

            if (!empty($request->filter['filter_nopd'])) {
                $query = $query->where('vw_ref_reklame_skpd_akhir.nopd', $request->filter['filter_nopd']);
            }
            if (!empty($request->filter['filter_skpd'])) {
                $query = $query->where('vw_ref_reklame_skpd_akhir.nomorpenetapan', $request->filter['filter_skpd']);
            }
            if (!empty($request->filter['filter_alamatpasang'])) {
                $query = $query->where('vw_ref_reklame_skpd_akhir.alamat_pasang', 'like', "%{$request->filter['filter_alamatpasang']}%");
            }
            if (!empty($request->filter['filter_teks'])) {
                $query = $query->where('vw_ref_reklame_skpd_akhir.teks', 'like', "%{$request->filter['filter_teks']}%");
            }

            if (!empty($request->filter['filter_date_start']) && !empty($request->filter['filter_date_end'])) {
                $query = $query->whereBetween('vw_ref_reklame_skpd_akhir.pasang_akhir', [Carbon::parse($request->filter['filter_date_start']), Carbon::parse($request->filter['filter_date_end'])]);
            }


            if (!empty($request->filter['filter_keterlambatan_1'])) {
                $query = $query->whereRaw('trunc(months_between(sysdate,vw_ref_reklame_skpd_akhir.pasang_akhir)) >= 1 AND trunc(months_between(sysdate,vw_ref_reklame_skpd_akhir.pasang_akhir)) < 2');
            } else {
                if (!empty($request->filter['filter_keterlambatan_2'])) {
                    if (empty($request->filter['filter_keterlambatan_3'])) {
                        $query = $query->whereRaw('trunc(months_between(sysdate,vw_ref_reklame_skpd_akhir.pasang_akhir)) >= 2 AND trunc(months_between(sysdate,vw_ref_reklame_skpd_akhir.pasang_akhir)) < 3');
                    } else {
                        $query = $query->whereRaw('trunc(months_between(sysdate,vw_ref_reklame_skpd_akhir.pasang_akhir)) >= 2');
                    }
                } else {
                    $query = $query->whereRaw('trunc(months_between(sysdate,vw_ref_reklame_skpd_akhir.pasang_akhir)) >= 3');
                }
            }

            if (!empty($request->search)) {
                $search = strtolower($request->search);
                $query = $query->where(function ($query) use ($search) {
                    $query->whereRaw('lower(vw_ref_reklame_skpd_akhir.nopd) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(vw_ref_reklame_skpd_akhir.luas) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(vw_ref_reklame_skpd_akhir.alamat_pasang) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(vw_ref_reklame_skpd_akhir.teks) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(vw_ref_reklame_skpd_akhir.pemilik) LIKE (?)', "%{$search}%")
                        ->orWhereRaw("lower(vw_ref_reklame_skpd_akhir.nomorpenetapan) LIKE (?)", "%{$search}%")
                        ->orWhereRaw("lower(vw_ref_reklame_skpd_akhir.pasang_akhir) LIKE (?)", "%{$search}%");
                });
            }

            ob_end_clean();
            ob_start();
            // return json_encode($query->get());
            // return (new RekapObjekPajak($query->get()))->download("Rekapitulasi-Objek-Pajak.xlsx", \Maatwebsite\Excel\Excel::XLSX);
            return Excel::download(new RekapObjekPajak($query->get()), 'Rekap-Objek-Pajak-'.date('Ymd').'.xlsx');
        } catch (\Exception $e) {
            //throw $th;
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

    public function removeDokumenPelayanan(Request $request){
        $hcp = new HCPHelper([
            'base_url' => str_replace('/rest', '',config('bprd.hcp.pajakonline.api_url')),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);
        $response = [
            'error' => true,
            'response' => "File failed to delete"
        ];

        try {
            $data_pendukung = DPendukungPelayanan::where('idmpelayanan', $request->id_mpelayanan)->where('dokumenid', $request->doc_id)->first();

        // dd($data_pendukung->m_permohonan_id);
        if($data_pendukung) {
            $Master_pelayanan = DB::table('TBL_MASTER_PELAYANAN')
            ->where('id', $request->id_mpelayanan)
            ->first();
            // dd($Master_pelayanan);
            // dd($Mpermohonan_pelayanan);
            $id_jenis_pajak = $Master_pelayanan->jenispajak;
            // // $m_user_id = $Mpermohonan_pelayanan->m_user_id;
            $nik_npwp_kehakiman = $Master_pelayanan->entri_by;
          // }
            $filename = str_replace('HCP://', '',  $data_pendukung->filelampiran);
            $path =  "/Data-Wajib-Pajak" ."/$nik_npwp_kehakiman"."depepe"."/$id_jenis_pajak" ."/".str_replace(' ', '_', $filename);
            $response = $hcp->deleteFile($path);
            // return json_encode($response);
            if ($response['error'] == false) {
                DPendukungPelayanan::where('idmpelayanan', $request->id_mpelayanan)->where('dokumenid', $request->doc_id)->delete();
            }
        }
        } catch (\Exception $e) {
            $response = [
                'error' => true,
                'response' => $e->getMessage()
            ];
        }


        // dd($hcp);
        // return $hcp->deleteFile();
        return json_encode($response);
    }

    public function checkSkpdlb(Request $request){
        // $skpdlb = RefReklameSkpdLb::where('no_skpd', $request->skpd_lb)->first();
        $skpdlb = RefLebihBayar::where('nomorpenetapan', $request->skpd_lb)->first();
        if (empty($skpdlb)) {
            return response()->json(array(
                'status' => false,
                'message' => 'SKPD yang anda inputkan tidak masuk dalam kategori penerima kompensasi'
            ),400);
        }

        if (!empty($skpdlb->sisa) && $skpdlb->sisa == 0) {
            return response()->json(array(
                'status' => false,
                'message' => 'SKPD yang anda inputkan sudah tidak memiliki saldo lebih bayar'
            ),400);
        }

        return response()->json(array(
            'status' => true,
            'message' => 'SKPD yang anda inputkan dapat dikompensasikan',
            'data' => $skpdlb
        ),200);
    }


    public function pembetulan(Request $request)
    {
        $user = auth()->user();
        $nomorpenetapan = base64_decode($request->nomorpenetapan);
        // $nomorpenetapan = $request->nomorpenetapan;
        $pelayananid = $request->pelayananid;

        $dataStatus = RefStatusLokasi::all();
        $dataTipe = RefReklTipe::get();
        $dataDetail = RekDetailPerpanjangan::where('nomorpenetapan', $nomorpenetapan)->first();
        // $dataDetail = RefReklameSkpdAkhir::where('nomorpenetapan', '=', $nomorpenetapan)->first();
        // return json_encode($dataDetail);
        $wp_pemilik = empty($dataDetail->noppen) ? null : RefWpPemilik::select('*')->where('noppen', '=', $dataDetail->noppen)->where(function($query) use ($dataDetail)
                        {
                            $query->where('npwpd', '=', $dataDetail->npwpd)
                                ->where('npwp_pusat', '-', $dataDetail->npwp_pusat);
                        })->first();

        $wilayah_reklame = RefReklWilayahPbb::where([
            ['kodewilayah', '=', $dataDetail->kodewilayah],
            ['kodekelurahan', '=', $dataDetail->kodekelurahan]
        ])->first();
        $dataJenis = RefReklJenis::where('kode', $dataDetail->jenis)->get();

        // return json_encode($dataJenis);
        $dataLetak = RefLetakReklame::all();
        $dataBiro = RefBiroReklame::select('no', 'nama')->where('tmt_akhir', '>', Carbon::today())->get();
        $statusHistory = 'SIMR';
        $pelayananExist = DPelayananReklame::join('tbl_master_pelayanan', 'tbl_d_pelayanan_reklame.idmpelayanan', '=', 'tbl_master_pelayanan.id')->where([
            ['tbl_master_pelayanan.entri_by', '=', $user->nik_npwp_nokehakiman],
            ['tbl_master_pelayanan.id_pelayanan', '=', 27]
        ])->orderBy('tglakhirbaru', 'desc')->first();
        // return json_encode($dataDetail);

        $akhirpasang = new Carbon($dataDetail->akhirpasang);
        $awalpasang = new Carbon($dataDetail->awalpasang);
        $status_wp = ((empty($dataDetail->npwp_pusat)) || ($dataDetail->npwp_pusat == '-') || ($dataDetail->npwp_pusat == '0')) ? 'pribadi' : 'badan';
        $detailPelayanan = null;
        $masapajak = null;

        // if (!empty($pelayananExist)) {
        //     $akhirpasang = new Carbon($pelayananExist->tglakhirbaru);
        //     $awalpasang = new Carbon($pelayananExist->tglawalbaru);
        //     $statusHistory = 'PAJOL';
        //     if ($formid != 0) {
        //         $akhirpasang->addYear($formid);
        //         $awalpasang->addYear($formid);
        //     }
        // }

        // return json_encode($awalpasang->format('Y-m-d'));

        $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID, NVL(prevDoc.FILELAMPIRAN,'') FILELAMPIRAN FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID LEFT JOIN (SELECT DOKUMENID, FILELAMPIRAN FROM TBL_D_PDKG_PELAYANAN WHERE IDMPELAYANAN = " . (empty($pelayananExist) ? '0' : $pelayananExist->idmpelayanan) . ") prevDoc ON c.DOKUMENID = prevDoc.DOKUMENID WHERE A.PELAYANANID ='$pelayananid' order by dokumenid");


        return view('wp.reklame.pembetulan', compact('dataJenis', 'dataStatus', 'dataTipe', 'dataDetail', 'dataLetak', 'dataPendukung', 'dataBiro', 'detailPelayanan', 'user', 'masapajak', 'pelayananid', 'akhirpasang', 'awalpasang', 'pelayananExist', 'statusHistory', 'wilayah_reklame', 'wp_pemilik', 'status_wp'));
    }

    public function createPelayananPembetulan(Request $request)
    {
        // return json_encode($request->all());
        $user = auth()->user();
        DB::beginTransaction();
        try {
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);

            // $pelayananExist = DPelayananReklame::where('nomorskpdlama', $request->nomorskpdlama)->orderBy('tglakhirbaru', 'desc')->first();
            $kantor_wewenang = Kantor::where([
                ['KD_DATI2', '=', $request->kodedati2pasang],
                ['KD_KECAMATAN', '=', $request->kodekecpasang]
            ])->first();

            // return json_encode($kantor_wewenang);
            $jenispermohonan = ucfirst($request->jenispermohonan);
            $masterPelayanan = new MasterPelayanan;

            // if (!empty($request->no_skpdlb)) {
            //     $cek_skpdlb = RefReklameSkpdLb::where('no_skpd', $request->no_skpdlb)->first();
            //     if (!empty($cek_skpdlb)) {
            //         $masterPelayanan->no_skpdlb = $request->no_skpdlb;
            //     }
            // }

            $masterPelayanan->id_pelayanan = $request->id_pelayanan;
            $masterPelayanan->jenispermohonan = $jenispermohonan;
            $masterPelayanan->jenispajak = self::KDJENISREF;
            $masterPelayanan->nop =  $request->nopdreklame;
            $masterPelayanan->no_ketetapan_lama = $request->nomorskpdlama;
            $masterPelayanan->no_ketetapan_baru = 0;
            // $masterPelayanan->no_skpdlb = empty($request->no_skpdlb) ? null : $request->no_skpdlb;
            // $masterPelayanan->status = 2;
            $masterPelayanan->entri_by = $user->nik_npwp_nokehakiman;

            // $refPbb = RefWilayahPbb::where('unit_kewenangan', $request->unit_kewenangan)
            //     ->where('namakelurahan', $request->kelurahanpemasangan)
            //     ->where('namakecamatan', $request->kecamatanpemasangan)
            //     ->where('namawilayah', $request->kabkotpemasangan)
            //     ->first();

            if ($masterPelayanan->save()) {
                $dPelayanan = new DPelayananReklame;
                // KUASA
                $dPelayanan->idmpelayanan = $masterPelayanan->id;
                $dPelayanan->unit_kewenangan = $kantor_wewenang->unit_kewenangan_reklame;
                $dPelayanan->nomorskpdlama = $request->nomorskpdlama;
                $dPelayanan->nopdreklame = $request->nopdreklame;
                $dPelayanan->jeniswp = $request->jeniswp;
                $dPelayanan->jeniskuasa = (!empty($request->jeniskuasa) ? $request->jeniskuasa : null);
                $dPelayanan->niknpwpkuasa = $request->niknpwpkuasa;
                $dPelayanan->namakuasa = $request->namakuasa;
                $dPelayanan->alamatkuasa = $request->alamatkuasa;
                $dPelayanan->rtkuasa = $request->rtkuasa;
                $dPelayanan->rwkuasa = $request->rwkuasa;
                $dPelayanan->kodeposkuasa = $request->kodeposkuasa;
                $dPelayanan->kelurahankuasa = $request->kelurahankuasa;
                $dPelayanan->kecamatankuasa = $request->kecamatankuasa;
                $dPelayanan->kabkotkuasa = $request->kabkotkuasa;
                $dPelayanan->provinsikuasa = $request->provinsikuasa;
                $dPelayanan->nomortelpkuasa = $request->nomortelpkuasa;
                $dPelayanan->emailkuasa = $request->emailkuasa;

                // PEMILIK TIANG
                // $npwptiang = (!empty($request->niktiang) ? $request->niktiang : $request->npwptiang);
                // // if ($request->niktiang == null) {
                // //     $npwptiang = $request->npwptiang;
                // // }

                // $dPelayanan->niknpwppemilik = $npwptiang;
                // $dPelayanan->namapemilik = $request->namapemilik;
                // $dPelayanan->alamatpemilik = $request->alamattiang;
                // $dPelayanan->rtpemilik = $request->rttiang;
                // $dPelayanan->rwpemilik = $request->rwtiang;
                // $dPelayanan->kodepospemilik = $request->kdpostiang;
                // $dPelayanan->kodekelpemilik = (!empty($request->kodekeltiang) ? $request->kodekeltiang : null );
                // $dPelayanan->kelpemilik = $request->kelurahantiang;
                // $dPelayanan->kodekecpemilik = (!empty($request->kodekectiang) ? $request->kodekectiang : null );
                // $dPelayanan->kecpemilik = $request->kecamatantiang;
                // $dPelayanan->kodedati2pemilik = (!empty($request->kodedati2tiang) ? $request->kodedati2tiang : null );
                // $dPelayanan->dati2pemilik = $request->kabkottiang;
                // $dPelayanan->telppemilik = (!empty($request->telppemilik) ? $request->telppemilik : null);

                // PEMILIK PRODUK
                $npwpproduk = (!empty($request->nikproduk) ? $request->nikproduk : $request->npwpproduk);
                // if ($request->nikproduk == null) {
                //     $npwpproduk = $request->npwpproduk;
                // }
                $dPelayanan->niknpwppemilikprod = $npwpproduk;
                $dPelayanan->namapemilikprod = $request->namapemilikprod;
                $dPelayanan->alamatpemilikprod = $request->alamatprod;
                $dPelayanan->rtpemilikprod = $request->rtprod;
                $dPelayanan->rwpemilikprod = $request->rwprod;
                $dPelayanan->kodepospemilikprod = $request->kdposprod;
                $dPelayanan->kelpemilikprod = $request->kelurahanprod;
                $dPelayanan->kodekelpemilikprod = (!empty($request->kodekelpemilikprod) ? $request->kodekelpemilikprod : null);
                $dPelayanan->kecpemilikprod = $request->kecamatanprod;
                $dPelayanan->kodekecpemilikprod = (!empty($request->kodekecpemilikprod) ? $request->kodekecpemilikprod : null);
                $dPelayanan->dati2pemilikprod = $request->kabkotprod;
                $dPelayanan->kodedati2pemilikprod = (!empty($request->kodedati2pemilikprod) ? $request->kodedati2pemilikprod : null);
                $dPelayanan->telppemilikprod = $request->notelpprod;

                // WP
                $npwpwp = (!empty($request->nikwp) ? $request->nikwp : $request->npwpwp);
                // if ($request->nikwp == null) {
                //     $npwpwp = $request->npwpwp;
                // }
                $dPelayanan->domisiliwp = ($request->jeniswp == 'PRIBADI') ? $request->wilayah : $request->domisiliwp;
                $dPelayanan->niknpwpwp = ($request->jeniswp == 'PRIBADI') ? $npwpproduk : $npwpwp;
                $dPelayanan->namawpreklame = ($request->jeniswp == 'PRIBADI') ? $request->namapemilikprod : $request->namawpreklame;
                $dPelayanan->alamatwpreklame = ($request->jeniswp == 'PRIBADI') ? $request->alamatprod : $request->alamatreklame;
                $dPelayanan->namawp = ($request->jeniswp == 'PRIBADI') ? $request->namapemilikprod : $request->namawp;
                $dPelayanan->alamatwp = ($request->jeniswp == 'PRIBADI') ? $request->alamatprod : $request->alamatwp;
                $dPelayanan->rtwp = ($request->jeniswp == 'PRIBADI') ? $request->rtprod : $request->rtwp;
                $dPelayanan->rwwp = ($request->jeniswp == 'PRIBADI') ? $request->rwprod : $request->rwwp;
                $dPelayanan->kodeposwp = ($request->jeniswp == 'PRIBADI') ? $request->kdposprod : $request->kdposwp;
                $dPelayanan->kodekelwp = ($request->jeniswp == 'PRIBADI') ? (!empty($request->kodekelpemilikprod) ? $request->kodekelpemilikprod : null) : (!empty($request->kodekelwp) ? $request->kodekelwp : null);
                $dPelayanan->kelwp = ($request->jeniswp == 'PRIBADI') ? $request->kelurahanprod : $request->kelurahanwp;
                $dPelayanan->kecwp = ($request->jeniswp == 'PRIBADI') ? $request->kecamatanprod : $request->kecamatanwp;
                $dPelayanan->kodekecwp = ($request->jeniswp == 'PRIBADI') ? (!empty($request->kodekecpemilikprod) ? $request->kodekecpemilikprod : null) : (!empty($request->kodekecwp) ? $request->kodekecwp : null);
                $dPelayanan->dati2wp = ($request->jeniswp == 'PRIBADI') ? $request->kabkotprod : $request->kabkotwp;
                $dPelayanan->telpwp = ($request->jeniswp == 'PRIBADI') ? $request->notelpprod : $request->notelpwp;
                $dPelayanan->emailwp = empty($request->emailwp) ? $user->alamatemail : $request->emailwp;

                $dPelayanan->kodejenisperhitungan = $request->kodejenisperhitungan;

                $dPelayanan->idbiro = $request->idbiro;
                $dPelayanan->noskbiro = (!empty($request->noskbiro) ? $request->noskbiro : null);
                $dPelayanan->nilai_kontrak = (!empty($request->nilai_kontrak) ?  preg_replace("/[^0-9]/", "", $request->nilai_kontrak) : null);

                // REKLAME
                $dPelayanan->nomorizinptsp = $request->nomorizinptsp;
                $dPelayanan->teksreklame = $request->teks;
                $dPelayanan->kodejenisreklame = $request->kodejenisreklame;
                $dPelayanan->masadetikperhari = $request->masadetik;
                $dPelayanan->tempatpasang = $request->tempatpasang;
                $dPelayanan->alamatpasang = $request->alamatpasang;
                $dPelayanan->nokavpasang = $request->nokavpasang;
                $dPelayanan->rtpasang = (!empty($request->rtpasang) ? $request->rtpasang : null);
                $dPelayanan->rwpasang = (!empty($request->rwpasang) ?  $request->rwpasang : null);
                $dPelayanan->kodepospasang = (!empty($request->rwpasang) ? $request->kodepospasang : null);
                $dPelayanan->kodekelpasang = $request->kodekelpasang;
                $dPelayanan->kodekecpasang = $request->kodekecpasang;
                $dPelayanan->kodedati2pasang = $request->kodedati2pasang;
                $dPelayanan->kodejalan = $request->kodekelasjalan;
                $dPelayanan->alamatpasang = $request->alamatpasang;
                $dPelayanan->kelpasang = $request->kelpasang;
                $dPelayanan->kecpasang = $request->kecpasang;
                $dPelayanan->dati2pasang = $request->dati2pasang;
                $dPelayanan->keterangan_objek = $request->keterangan_objek;
                // $dPelayanan->noppbbreklame = preg_replace("/[^0-9]/", "", $request->noppbbreklame);
                $dPelayanan->noppbbreklame = null;
                $dPelayanan->nopolreklame = $request->nopol;
                $dPelayanan->keteranganreklame = $request->keterangan;
                $dPelayanan->kodestatusreklame = $request->kodestatusreklame;
                $dPelayanan->kodelokasipemasangan = $request->kodelokasipemasangan;
                $dPelayanan->kodekelasjalan = $request->kelasjalan;
                $dPelayanan->kodeletakreklame = $request->kodeletakreklame;
                $dPelayanan->panjang1 = $request->panjang1;
                $dPelayanan->lebar1 = $request->lebar1;
                $dPelayanan->panjang2 = $request->panjang2;
                $dPelayanan->lebar2 = $request->lebar2;
                $dPelayanan->panjang3 = $request->panjang3;
                $dPelayanan->lebar3 = $request->lebar3;
                $dPelayanan->panjang4 = $request->panjang4;
                $dPelayanan->lebar4 = $request->lebar4;
                $dPelayanan->luasreklame = $request->luasreklame;
                $dPelayanan->tinggireklame = $request->tinggireklame;
                $dPelayanan->ketinggianreklame = $request->ketinggianreklame;
                $dPelayanan->npwpd = $request->npwpd;

                // data lama
                $dPelayanan->panjang1_lama = $request->panjang1_lama;
                $dPelayanan->lebar1_lama = $request->lebar1_lama;
                $dPelayanan->panjang2_lama = $request->panjang2_lama;
                $dPelayanan->lebar2_lama = $request->lebar2_lama;
                $dPelayanan->panjang3_lama = $request->panjang3_lama;
                $dPelayanan->lebar3_lama = $request->lebar3_lama;
                $dPelayanan->panjang4_lama = $request->panjang4_lama;
                $dPelayanan->lebar4_lama = $request->lebar4_lama;
                $dPelayanan->luasreklame_lama = $request->luasreklame_lama;
                $dPelayanan->tinggireklame_lama = $request->tinggireklame_lama;
                $dPelayanan->ketinggianreklame_lama = $request->ketinggianreklame_lama;
                $dPelayanan->lebihsempadan = $request->lebihsempadan;
                $dPelayanan->jumlahmuka = 1;
                $dPelayanan->jumlahpemasangan = $request->jumlahpemasangan;
                $dPelayanan->masapajak = $request->masapajak;
                $dPelayanan->tglawal = $request->tglawal;
                $dPelayanan->tglakhir = $request->tglakhir;
                $dPelayanan->tglawalbaru = $request->tglawalbaru;
                $dPelayanan->tglakhirbaru = $request->tglakhirbaru;
                $dPelayanan->kodejenisproduk = $request->kodejenisproduk;
                $dPelayanan->kodeprodukreklame = $request->kodeprodukreklame;
                $dPelayanan->keterangan = $request->keterangan;
                $dPelayanan->flagstatuspelayanan = 0;

                $dPelayanan->pengenal = $request->pengenal;
                $dPelayanan->longitude = $request->longitude;
                $dPelayanan->latitude = $request->latitude;



                $id_pelayanan = $request->id_pelayanan;

                if ($dPelayanan->save()) {
                    $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID WHERE A.PELAYANANID ='$id_pelayanan' order by dokumenid");

                    foreach ($dataPendukung as $pendukung) {
                        if (!empty($request->use_last_document[$pendukung->dokumenid])) {
                            $dPendukung = new DPendukungPelayanan;
                            $extention = explode('.', $request->use_last_document[$pendukung->dokumenid]);
                            $dPendukung->idmpelayanan = $masterPelayanan->id;
                            $dPendukung->dokumenid = $pendukung->dokumenid;
                            $dPendukung->filelampiran = $request->use_last_document[$pendukung->dokumenid];
                            $dPendukung->filetype = end($extention);
                            $dPendukung->save();
                        } else
                                if ($request->hasFile('imagedokumenpendukung' . $pendukung->dokumenid)) {
                            $dokumen = $request->file('imagedokumenpendukung' . $pendukung->dokumenid);
                            if (!empty($dokumen)) {
                                $dokumen = $dokumen;

                                $filename = str_replace('/', '_', $pendukung->dokumen) . '_' . $masterPelayanan->id . '.' . $dokumen->getClientOriginalExtension();

                                $upload_hcp = $hcp->uploadHCPFileNew($dokumen, str_replace(' ', '_', $filename), $user->nik_npwp_nokehakiman, self::KDJENISREF);
                                $filename = 'HCP://' . $filename;
                                if (in_array($upload_hcp['code'], array('200', '201', '409'))) {
                                    $dPendukung = new DPendukungPelayanan;
                                    $dPendukung->idmpelayanan = $masterPelayanan->id;
                                    $dPendukung->dokumenid = $pendukung->dokumenid;
                                    $dPendukung->filelampiran = $filename;
                                    $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                                    $dPendukung->save();
                                } else {
                                    throw new Exception("gagal memproses dokumen ke HCP");
                                }
                                // $pajakonlinefiles = config('bprd.pajakonlinefiles');
                                // $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;

                                // $dokumen->move($destination, $filename);

                            }
                        }
                    }
                }
            }

            // return json_encode($request->all());
            DB::commit();
            session()->flash('success', "Pelaporan pelayanan berhasil dibuat");
            // return redirect('wp/reklame');
            return response()->json(array(
                'code' => 200,
                'message' => 'Pelaporan pelayanan berhasil dibuat'
            ));
        } catch (\Exception $e) {
            Log::error('Error Permohonan Pembetulan Reklame');
            Log::error($request->all());
            Log::error($e->getMessage());
            DB::rollBack();
            return response()->json(array(
                'code' => 500,
                'message' => 'Terjadi kesalahan saat memproses data. Silahkan hubungi UPPD terkait.'
            ));
        }
    }

    public function biroBaruForm(Request $request)
    {
        //check if exist permohonan pelayanan sebelumnya;
        $pelayananid = !empty($request->nomorbiro) ? '33' : '32';
        $user = auth()->user();
        $detailPelayanan = null;
        $biro = !empty($request->nomorbiro) ? RefBiroReklame::where('no', base64_decode($request->nomorbiro))
                // ->leftJoin('VW_REF_WILAYAH_PBB_DBLINK', function ($join) {
                //     // $join->on('VW_REF_BIRO_REKLAME.unit', '=', 'VW_REF_WILAYAH_PBB_DBLINK.UNIT_KEWENANGAN')
                //     //     ->on('VW_REF_BIRO_REKLAME.kodepos', '=', 'VW_REF_WILAYAH_PBB_DBLINK.kd_pos_kelurahan');
                //     $join->on('VW_REF_BIRO_REKLAME.kodepos', '=', 'VW_REF_WILAYAH_PBB_DBLINK.kd_pos_kelurahan');
                // })
                ->join('TBL_REF_KANTOR', function ($join) {
                    $join->on('VW_REF_BIRO_REKLAME.unit', '=', 'TBL_REF_KANTOR.UNIT_KEWENANGAN_REKLAME');
                })
                ->select('VW_REF_BIRO_REKLAME.*', 'TBL_REF_KANTOR.kd_dati2', 'TBL_REF_KANTOR.kd_kecamatan', 'TBL_REF_KANTOR.unitkerja')
                ->first() : null;
        $masapajak = null;
        // return json_encode($biro);
        $pelayananExist = DPelayananReklameBiro::join('tbl_master_pelayanan', 'tbl_d_pelayanan_reklame_biro.idmpelayanan', '=', 'tbl_master_pelayanan.id')->where('tbl_master_pelayanan.id_pelayanan', $pelayananid)->where('tbl_master_pelayanan.entri_by', $user->nik_npwp_nokehakiman )->orderBy('tgl_entri', 'desc')->first();

        // $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID WHERE A.PELAYANANID ='$pelayananid' order by dokumenid");

        $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID, NVL(prevDoc.FILELAMPIRAN,'') FILELAMPIRAN FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID LEFT JOIN (SELECT DOKUMENID, FILELAMPIRAN FROM TBL_D_PDKG_PELAYANAN WHERE IDMPELAYANAN = " . (empty($pelayananExist) ? '0' : $pelayananExist->idmpelayanan) . ") prevDoc ON c.DOKUMENID = prevDoc.DOKUMENID WHERE A.PELAYANANID ='".$pelayananid."' order by dokumenid");

        // $dataDetail->namajenis ="L E D  (LARGE ELECTRONIC DISPLAY)";
        return view('wp.reklame.birobaru', compact('dataPendukung', 'detailPelayanan', 'user', 'masapajak', 'pelayananid', 'biro'));
    }



    public function get_simulasi(Request $request)
    {

        $survei = SurveiLayanan::getActive();
        $survei_link = $survei->link ?? "#";

        $columns = array(
            0 => 'no',
            1 => 'no_ketetapan_lama',
            2 => 'no_ketetapan_baru',
            3 => 'entri_by',
            4 => 'jenispermohonan',
            5 => 'status',
            6 => 'status',
        );
        $user = Auth::User();
        $totalPelayanans = MasterPelayanan::leftJoin('vw_reklame_detail_perpanjangan vw_detail', 'tbl_master_pelayanan.no_ketetapan_lama', '=', 'vw_detail.nomorpenetapan')
            ->select('tbl_master_pelayanan.*', DB::RAW("(VW_DETAIL.NAMAJALAN || ' ' || VW_DETAIL.NOPOL || ' ' || VW_DETAIL.NOKAV || ' ' ||  VW_DETAIL.KETERANGAN) as LOKASI"))
            ->where('tbl_master_pelayanan.id_pelayanan', $pelayananid)->where('tbl_master_pelayanan.entri_by', $user->nik_npwp_nokehakiman)->count();
        $totalFiltered = $totalPelayanans;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        if ($order == 'no') {
            $order = 'tgl_entri';
            $dir = 'desc';
        }
        //need check VW_BILL is 0
        if (empty($request->input('search.value'))) {

            if (in_array($pelayananid, [32, 33])) {
                $pelayanan = MasterPelayanan::join('tbl_d_pelayanan_reklame_biro d_pel_biro', 'tbl_master_pelayanan.id', '=', 'd_pel_biro.idmpelayanan')
                ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) surat"), function ($join) {
                    $join->on('tbl_master_pelayanan.no_ketetapan_baru', '=', 'surat.nomor_surat');
                })
                ->leftJoin(DB::RAW("(SELECT tgl, petugas, idnopelayanan FROM TBL_PELAYANAN_PETUGAS WHERE STATUS = 4) petugas_approval"), function ($join) {
                    $join->on('tbl_master_pelayanan.id', '=', 'petugas_approval.idnopelayanan');
                })
                ->leftJoin(DB::RAW("(SELECT STATUS_BAYAR, NO_SKPD FROM VW_BILL_REKLAME) VW_BILL_REKLAME"), function ($join) {
                    $join->on('TBL_MASTER_PELAYANAN.NO_KETETAPAN_BARU', '=', 'VW_BILL_REKLAME.NO_SKPD');
                })
                ->leftJoin(DB::RAW("(SELECT NOMOR_SURAT AS NS FROM K_M_DATA_SURAT) KMDS"), function ($join) {
                    $join->on('TBL_MASTER_PELAYANAN.NO_KETETAPAN_BARU', '=', 'KMDS.NS');
                })
                ->select('tbl_master_pelayanan.*', 'd_pel_biro.nib', 'surat.status_surat_id', 'surat.nama_file', 'petugas_approval.tgl as tgl_approval', 'd_pel_biro.tglkirimkode', 'd_pel_biro.namapemilik as wajib_pajak', 'd_pel_biro.namabiro', 'd_pel_biro.alamatbiro', 'd_pel_biro.tmtawal', 'd_pel_biro.tmtakhir', 'vw_bill_reklame.status_bayar as sts_epeneng', 'kmds.ns')
                ->where('tbl_master_pelayanan.id_pelayanan', $pelayananid)->where('tbl_master_pelayanan.entri_by', $user->nik_npwp_nokehakiman)
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->orderBy('tbl_master_pelayanan.status', 'asc')->distinct();
            }else{
                $pelayanan = MasterPelayanan::join('tbl_d_pelayanan_reklame d_pel_rek', 'tbl_master_pelayanan.id', '=', 'd_pel_rek.idmpelayanan')
                    ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) surat"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_ketetapan_baru', '=', 'surat.nomor_surat');
                    })
                    ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) surat_stpd"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_stpd', '=', 'surat_stpd.nomor_surat');
                    })
                    ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) surat_pbk"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_pbk', '=', 'surat_pbk.nomor_surat');
                    })
                    ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) sk_pembetulan"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_sk_pembetulan', '=', 'sk_pembetulan.nomor_surat');
                    })
                    ->leftJoin(DB::RAW("(SELECT * FROM VW_BILL_REKLAME WHERE NO_SKPD != '0') bill_reklame"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_ketetapan_baru', '=', 'bill_reklame.no_skpd');
                    })
                    ->leftJoin(DB::RAW("(SELECT tgl, petugas, idnopelayanan FROM TBL_PELAYANAN_PETUGAS WHERE STATUS = 4) petugas_approval"), function ($join) {
                        $join->on('tbl_master_pelayanan.id', '=', 'petugas_approval.idnopelayanan');
                    })
                    ->leftJoin(DB::RAW("(SELECT STATUS_BAYAR, NO_SKPD FROM VW_BILL_REKLAME) VW_BILL_REKLAME"), function ($join) {
                        $join->on('TBL_MASTER_PELAYANAN.NO_KETETAPAN_BARU', '=', 'VW_BILL_REKLAME.NO_SKPD');
                    })
                    ->leftJoin(DB::RAW("(SELECT NOMOR_SURAT AS NS FROM K_M_DATA_SURAT) KMDS"), function ($join) {
                        $join->on('TBL_MASTER_PELAYANAN.NO_KETETAPAN_BARU', '=', 'KMDS.NS');
                    })
                    // ->leftJoin('VW_BILL_REKLAME', 'tbl_master_pelayanan.no_ketetapan_baru', '=', 'vw_bill_reklame.no_skpd')
                    ->select('tbl_master_pelayanan.*',  DB::RAW("d_pel_rek.alamatpasang || ' ' || d_pel_rek.nokavpasang as LOKASI"),  'surat.status_surat_id', 'surat.nama_file', 'bill_reklame.status_bayar', 'surat_stpd.nama_file as stpd_nama_file', 'surat_stpd.status_surat_id as stpd_status_surat', 'petugas_approval.tgl as tgl_approval', 'd_pel_rek.namawpreklame as wajib_pajak', 'd_pel_rek.teksreklame', 'd_pel_rek.keteranganreklame', 'surat_pbk.nama_file as pbk_nama_file', 'surat_pbk.status_surat_id as pbk_status_surat', 'sk_pembetulan.nama_file as sk_nama_file', 'sk_pembetulan.status_surat_id as sk_status_surat', 'd_pel_rek.tglkirimkode', 'vw_bill_reklame.status_bayar as sts_epeneng', 'kmds.ns')
                    ->where('tbl_master_pelayanan.id_pelayanan', $pelayananid)->where('tbl_master_pelayanan.entri_by', $user->nik_npwp_nokehakiman)
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->orderBy('tbl_master_pelayanan.status', 'asc')->distinct();
            }


            $pelayanans = $pelayanan->get();
        } else {
            $search = strtolower($request->input('search.value'));
            if (in_array($pelayananid, [32, 33])) {
                $pelayanan = MasterPelayanan::join('tbl_d_pelayanan_reklame_biro d_pel_biro', 'tbl_master_pelayanan.id', '=', 'd_pel_biro.idmpelayanan')
                ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) surat"), function ($join) {
                    $join->on('tbl_master_pelayanan.no_ketetapan_baru', '=', 'surat.nomor_surat');
                })
                ->leftJoin(DB::RAW("(SELECT tgl, petugas, idnopelayanan FROM TBL_PELAYANAN_PETUGAS WHERE STATUS = 4) petugas_approval"), function ($join) {
                    $join->on('tbl_master_pelayanan.id', '=', 'petugas_approval.idnopelayanan');
                })
                ->leftJoin(DB::RAW("(SELECT STATUS_BAYAR, NO_SKPD FROM VW_BILL_REKLAME) VW_BILL_REKLAME"), function ($join) {
                    $join->on('TBL_MASTER_PELAYANAN.NO_KETETAPAN_BARU', '=', 'VW_BILL_REKLAME.NO_SKPD');
                })
                ->leftJoin(DB::RAW("(SELECT NOMOR_SURAT AS NS FROM K_M_DATA_SURAT) KMDS"), function ($join) {
                    $join->on('TBL_MASTER_PELAYANAN.NO_KETETAPAN_BARU', '=', 'KMDS.NS');
                })
                ->select('tbl_master_pelayanan.*', 'd_pel_biro.nib', 'surat.status_surat_id', 'surat.nama_file', 'petugas_approval.tgl as tgl_approval', 'd_pel_biro.tglkirimkode', 'd_pel_biro.namapemilik as wajib_pajak', 'd_pel_biro.namabiro', 'd_pel_biro.alamatbiro', 'd_pel_biro.tmtawal', 'd_pel_biro.tmtakhir', 'vw_bill_reklame.status_bayar as sts_epeneng', 'kmds.ns')
                ->where('tbl_master_pelayanan.id_pelayanan', $pelayananid)->where('tbl_master_pelayanan.entri_by', $user->nik_npwp_nokehakiman)
                ->where(function ($query) use ($search) {
                    $query->whereRaw('lower(d_pel_biro.nib) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(d_pel_biro.namabiro) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(d_pel_biro.namapemilik) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tbl_master_pelayanan.status) LIKE (?)', "%{$search}%")
                        ->orWhereRaw("lower(tbl_master_pelayanan.tgl_entri) LIKE (?)", "%{$search}%");
                })->distinct();
            }else{
                $pelayanan = MasterPelayanan::join('tbl_d_pelayanan_reklame d_pel_rek', 'tbl_master_pelayanan.id', '=', 'd_pel_rek.idmpelayanan')
                    ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) surat"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_ketetapan_baru', '=', 'surat.nomor_surat');
                    })
                    ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) surat_stpd"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_stpd', '=', 'surat_stpd.nomor_surat');
                    })
                    ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) surat_pbk"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_pbk', '=', 'surat_pbk.nomor_surat');
                    })
                    ->leftJoin(DB::RAW("(SELECT * FROM k_m_data_surat WHERE nomor_surat != '0' AND jenis_pajakid = 8) sk_pembetulan"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_sk_pembetulan', '=', 'sk_pembetulan.nomor_surat');
                    })
                    ->leftJoin(DB::RAW("(SELECT * FROM VW_BILL_REKLAME WHERE NO_SKPD != '0') bill_reklame"), function ($join) {
                        $join->on('tbl_master_pelayanan.no_ketetapan_baru', '=', 'bill_reklame.no_skpd');
                    })
                    ->leftJoin(DB::RAW("(SELECT tgl, petugas, idnopelayanan FROM TBL_PELAYANAN_PETUGAS WHERE STATUS = 4) petugas_approval"), function ($join) {
                        $join->on('tbl_master_pelayanan.id', '=', 'petugas_approval.idnopelayanan');
                    })
                    ->leftJoin(DB::RAW("(SELECT STATUS_BAYAR, NO_SKPD FROM VW_BILL_REKLAME) VW_BILL_REKLAME"), function ($join) {
                        $join->on('TBL_MASTER_PELAYANAN.NO_KETETAPAN_BARU', '=', 'VW_BILL_REKLAME.NO_SKPD');
                    })
                    ->leftJoin(DB::RAW("(SELECT NOMOR_SURAT AS NS FROM K_M_DATA_SURAT) KMDS"), function ($join) {
                        $join->on('TBL_MASTER_PELAYANAN.NO_KETETAPAN_BARU', '=', 'KMDS.NS');
                    })
                    ->select('tbl_master_pelayanan.*',  DB::RAW("d_pel_rek.alamatpasang || ' ' || d_pel_rek.nokavpasang as LOKASI"),  'surat.status_surat_id', 'surat.nama_file', 'bill_reklame.status_bayar', 'surat_stpd.nama_file as stpd_nama_file', 'surat_stpd.status_surat_id as stpd_status_surat', 'petugas_approval.tgl as tgl_approval', 'd_pel_rek.namawpreklame as wajib_pajak', 'd_pel_rek.teksreklame', 'd_pel_rek.keteranganreklame', 'surat_pbk.nama_file as pbk_nama_file', 'surat_pbk.status_surat_id as pbk_status_surat', 'sk_pembetulan.nama_file as sk_nama_file', 'sk_pembetulan.status_surat_id as sk_status_surat', 'd_pel_rek.tglkirimkode', 'vw_bill_reklame.status_bayar as sts_epeneng', 'kmds.ns')
                    ->where('tbl_master_pelayanan.id_pelayanan', $pelayananid)->where('tbl_master_pelayanan.entri_by', $user->nik_npwp_nokehakiman)
                    ->where(function ($query) use ($search) {
                        // $query->whereRaw('lower(tbl_master_pelayanan.nop) LIKE (?)', "%{$search}%")
                        $query->whereRaw('lower(tbl_master_pelayanan.no_ketetapan_lama) LIKE (?)', "%{$search}%")
                            ->orWhereRaw('lower(tbl_master_pelayanan.no_ketetapan_baru) LIKE (?)', "%{$search}%")
                            // ->orWhereRaw('lower(tbl_master_pelayanan.entri_by) LIKE (?)', "%{$search}%")
                            ->orWhereRaw('lower(d_pel_rek.namawpreklame) LIKE (?)', "%{$search}%")

                            // ->orWhereRaw('lower(tbl_master_pelayanan.jenispermohonan) LIKE (?)', "%{$search}%")
                            ->orWhereRaw('lower(tbl_master_pelayanan.status) LIKE (?)', "%{$search}%")
                            // ->orWhereRaw("lower(v_rek_jalan.namajalan) LIKE (?)", "%{$search}%")
                            ->orWhereRaw("lower(d_pel_rek.alamatpasang || ' ' || d_pel_rek.nokavpasang) LIKE (?)", "%{$search}%")
                            // ->orWhereRaw("lower(d_pel_rek.nopolreklame) LIKE (?)", "%{$search}%")
                            // ->orWhereRaw("lower(d_pel_rek.nokavpasang) LIKE (?)", "%{$search}%")
                            ->orWhereRaw("lower(d_pel_rek.keteranganreklame) LIKE (?)", "%{$search}%")
                            ->orWhereRaw("lower(d_pel_rek.teksreklame) LIKE (?)", "%{$search}%")
                            ->orWhereRaw("lower(petugas_approval.tgl) LIKE (?)", "%{$search}%")
                            ->orWhereRaw("lower(tbl_master_pelayanan.tgl_entri) LIKE (?)", "%{$search}%");
                    })
                    ->distinct();

            }
            $pelayanans = $pelayanan
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->orderBy('tbl_master_pelayanan.status', 'asc')
                ->get();

            $totalFiltered = $pelayanan->count();
        }
        $json_data = array();
        if (!empty($pelayanans)) {
            foreach ($pelayanans as $object) {
                $object->keterangan =  "
                    <a href='" . ((in_array($pelayananid, [32, 33])) ? url('wp/reklame/biro/pelayanan/' . base64_encode($object->id).'/detil') : url('wp/reklame/detailpelayanan/' . $object->no_ketetapan_lama . '/' . $object->id)) . "' target='_blank' title='Detil Pelayanan' id='waitingPelayananState-" . $object->no_ketetapan_lama . "' ><i class='glyphicon glyphicon-th-list'></i></a>
                ";
                if (in_array($object->status, [0, 3])) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href=' . ((in_array($pelayananid, [32, 33])) ? url('wp/reklame/biro/pelayanan/' . base64_encode($object->id).'/edit') : url('wp/reklame/perpanjangan/edit/' . $object->no_ketetapan_lama . '/' . $object->id_pelayanan . '/' . $object->id)) . ' title="Edit Perpanjangan" target="_blank"><i class="glyphicon glyphicon-edit"></i></a>';
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return approveBerkas(' . $object->id . ', '.$object->id_pelayanan.');" title="Approve Berkas"><i class="glyphicon glyphicon-send"></i></a>';
                }

                if ($object->status == 1) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="kirimUlangKode(' . $object->id . ');" title="Kirim Ulang Kode Verifikasi"><i class="glyphicon glyphicon-repeat"></i></a>';
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="inputKode(' . $object->id . ');" title="Input Kode Verifikasi"><i class="glyphicon glyphicon-open"></i></a>';
                }
                if ($object->status == 4) {

                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="' . ((in_array($pelayananid, [32, 33])) ? url('wp/reklame/biro/cetak/' . base64_encode($object->id)) : url('wp/reklame/perpanjangan/cetak/' . base64_encode($object->id))) . '"  title="Cetak SPOPD" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';

                    if ((in_array($pelayananid, [32, 33]))) {
                        $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="' .  url('wp/reklame/biro/cetak/' . base64_encode($object->id))  . '/permohonan"  title="Cetak Surat Permohonan" target="_blank"><i class="fa fa-print"></i></a>';
                        $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="' .  url('wp/reklame/biro/cetak/' . base64_encode($object->id))  . '/pernyataan"  title="Cetak Surat Pernyataan" target="_blank"><i class="fa fa-file-pdf"></i></a>';
                    }

                }
                if (in_array($object->status, [0, 1, 3])) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return deleteBerkas(' . $object->id . ', `'.(in_array($pelayananid, [32, 33]) ? 'biro' : 'reklame').'`);" title="Hapus Berkas"><i class="glyphicon glyphicon-trash"></i></a>';
                }
                if (in_array($object->status, [3, 4])) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Detail Info" onclick="master_message(' . $object->id . ')"><i class="glyphicon glyphicon-envelope"></i></a>';
                }
                if ($object->status_surat_id == '5') {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href=' . url('wp/pelayanan/download_dokumen_hcp/' . $object->nama_file) . ' title="Unduh SKPD" target="_blank"><i class="glyphicon glyphicon-file"></i></a>';
                }
                if ((!empty($object->stpd_nama_file) && ($object->stpd_status_surat == '5'))) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href=' . url('wp/pelayanan/download_dokumen_hcp/' . $object->stpd_nama_file) . ' title="Unduh STPD" target="_blank"><i class="glyphicon glyphicon-open-file"></i></a>';
                }
                if ((!empty($object->pbk_nama_file) && ($object->pbk_status_surat == '5'))) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href=' . url('wp/pelayanan/download_dokumen_hcp/' . $object->pbk_nama_file) . ' title="Unduh PBK" target="_blank"><i class="fa fa-book"></i></a>';
                }
                if ((!empty($object->sk_nama_file) && ($object->sk_status_surat == '5'))) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href=' . url('wp/pelayanan/download_dokumen_hcp/' . $object->sk_nama_file) . ' title="Unduh SK Pembetulan" target="_blank"><i class="glyphicon glyphicon-open-file"></i></a>';
                }
                if ($object->status_bayar == 'SUDAH DIBAYAR') {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href=' . url('wp/reklame/epenneg/generate/' . base64_encode($object->no_ketetapan_baru)) . ' title="Unduh E-Penneng" target="_blank"><i class="glyphicon glyphicon-qrcode"></i></a>';
                }
                $object->tglpasangbaru = '';
                if (isset($object->pelayananreklame)) {
                    $object->tglpasangbaru = date('d-m-Y', strtotime($object->pelayananreklame->tglawalbaru)) . " s/d " . date('d-m-Y', strtotime($object->pelayananreklame->tglakhirbaru));
                }

                $object->survei = "";
                if(in_array($pelayananid, [25, 26]) && ($object->sts_epeneng == "SUDAH DIBAYAR" || $object->ns == $object->no_ketetapan_baru) ){
                    $object->survei = '<div class="text-center"><a target="_blank" href="'.$survei_link.'" title="Survei"><i class="fas fa-poll"></i></a></div>';
                }

                if (!empty($object->statuspelayanan)) {
                    $object->status = $object->statuspelayanan->keterangan;
                } else {
                    $object->status = "Not Found.";
                }

                unset($object->statuspelayanan);
                unset($object->pelayananreklame);
            }
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPelayanans),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $pelayanans,
        );
        echo json_encode($json_data);
    }

    public function biroSubmit(Request $request)
    {
        $user = auth()->user();
        // return json_encode($request->all());
        DB::beginTransaction();
        try {
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);

            if (!empty($request->idpermohonan)) {
                $dPelayananBiro = DPelayananReklameBiro::find($request->idpermohonan);
                    $dPelayananBiro->nikpemilik = $request->nikpemilik;
                    $dPelayananBiro->namapemilik = $request->namapemilik;
                    $dPelayananBiro->alamatpemilik = $request->alamatpemilik;
                    $dPelayananBiro->kelkodepemilik = (!empty($request->kelkodepemilik)) ? $request->kelkodepemilik : null;
                    $dPelayananBiro->kelnamapemilik = (!empty($request->kelurahanpemilik)) ? $request->kelurahanpemilik : null;
                    $dPelayananBiro->keckodepemilik = (!empty($request->keckodepemilik)) ? $request->keckodepemilik : null;
                    $dPelayananBiro->kecnamapemilik = (!empty($request->kecamatanpemilik)) ? $request->kecamatanpemilik : null;
                    $dPelayananBiro->datikodepemilik = (!empty($request->kabkotakodepemilik)) ? $request->kabkotakodepemilik : null;
                    $dPelayananBiro->datinamapemilik = (!empty($request->kabkotapemilik)) ? $request->kabkotapemilik : null;
                    $dPelayananBiro->rtpemilik = (!empty($request->rtpemilik)) ? $request->rtpemilik : null;
                    $dPelayananBiro->rwpemilik = (!empty($request->rwpemilik)) ? $request->rwpemilik : null ;
                    $dPelayananBiro->kodepospemilik = (!empty($request->kodepospemilik)) ? $request->kodepospemilik : null;
                    $dPelayananBiro->telppemilik = (!empty($request->telppemilik)) ? $request->telppemilik : null;

                    $dPelayananBiro->nib = $request->nib;
                    $dPelayananBiro->tmtawal = $request->tmtawal;
                    $dPelayananBiro->tmtakhir = $request->tmtakhir;

                    $dPelayananBiro->domisilibiro = $request->domisilibiro;
                    $dPelayananBiro->npwpbiro = $request->npwpbiro;
                    $dPelayananBiro->namabiro = $request->namabiro;
                    $dPelayananBiro->alamatbiro = $request->alamatbiro;
                    $dPelayananBiro->kelkodebiro = $request->domisilibiro == 'DKI' ? $request->kodekelbiro : null;
                    $dPelayananBiro->kelnamabiro = (!empty($request->kelbiro)) ?  $request->kelbiro : null;
                    $dPelayananBiro->keckodebiro = $request->domisilibiro == 'DKI' ? $request->kodekecbiro : null;
                    $dPelayananBiro->kecnamabiro = (!empty($request->kecbiro)) ?  $request->kecbiro : null;
                    $dPelayananBiro->datikodebiro = $request->domisilibiro == 'DKI' ? $request->kodekabkotabiro : null;
                    $dPelayananBiro->datinamabiro = (!empty($request->kabkotabiro)) ?  $request->kabkotabiro : null;
                    $dPelayananBiro->provkodebiro = $request->domisilibiro == 'DKI' ? '31' : null;
                    $dPelayananBiro->provnamabiro = (!empty($request->provinsibiro)) ?  $request->provinsibiro : null;
                    $dPelayananBiro->rtbiro = (!empty($request->rtbiro)) ?$request->rtbiro : null;
                    $dPelayananBiro->rwbiro = (!empty($request->rwbiro)) ? $request->rwbiro : null;
                    $dPelayananBiro->kodeposbiro = (!empty($request->kodeposbiro)) ? $request->kodeposbiro : null;
                    $dPelayananBiro->telpbiro = (!empty($request->telpbiro)) ? $request->telpbiro : null;
                    $dPelayananBiro->emailbiro = (!empty($request->emailbiro)) ? $request->emailbiro : null;
                    $dPelayananBiro->jeniskuasa = $request->jeniskuasa;
                    // if ($request->domisilibiro != 'DKI') {
                    if (empty($request->unitkewenanganreklame)) {
                        $kantor_wewenang = Kantor::where([
                            ['KD_DATI2', '=', ($request->domisilibiro == 'DKI' ? $request->kodekabkotabiro : $request->kabkotaupppd)],
                            ['KD_KECAMATAN', '=', ($request->domisilibiro == 'DKI' ? $request->kodekecbiro : $request->kecamatanupppd)]
                        ])->first();
                        // return json_encode($kantor_wewenang);
                        $dPelayananBiro->unitkewenangan = (!empty($kantor_wewenang)) ? $kantor_wewenang->unit_kewenangan_reklame :  NULL ;
                    }else{
                        $dPelayananBiro->unitkewenangan = $request->unitkewenanganreklame ;
                    }

                    // }

                    if ($request->jeniskuasa == 'DIKUASAKAN') {
                        $dPelayananBiro->nikkuasa = $request->niknpwpkuasa;
                        $dPelayananBiro->namakuasa = $request->namakuasa;
                        $dPelayananBiro->alamatkuasa = $request->alamatkuasa;
                        $dPelayananBiro->kelkodekuasa = (!empty($request->kelkodekuasa)) ? $request->kelkodekuasa : null;
                        $dPelayananBiro->kelnamakuasa = $request->kelurahankuasa;
                        $dPelayananBiro->keckodekuasa = (!empty($request->keckodekuasa)) ? $request->keckodekuasa : null;
                        $dPelayananBiro->kecnamakuasa = $request->kecamatankuasa;
                        $dPelayananBiro->datikodekuasa = (!empty($request->kabkotakodekuasa)) ? $request->kabkotakodekuasa : null;
                        $dPelayananBiro->datinamakuasa = $request->kabkotkuasa;
                        $dPelayananBiro->rtkuasa = $request->rtkuasa;
                        $dPelayananBiro->rwkuasa = $request->rwkuasa;
                        $dPelayananBiro->kodeposkuasa = $request->kodeposkuasa;
                        $dPelayananBiro->telpkuasa = $request->nomortelpkuasa;
                        $dPelayananBiro->emailkuasa = $request->emailkuasa;
                    }

                    $dPelayananBiro->keterangan = $request->keterangan;
                $dPelayananBiro->save();

                $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID WHERE A.PELAYANANID ='$request->id_pelayanan' order by dokumenid");

                foreach ($dataPendukung as $pendukung) {
                    $pendukungPelayanan = null;
                    if (!empty($request->file('imagedokumenpendukung' . $pendukung->dokumenid))) {
                        $dokumen = $request->file('imagedokumenpendukung' . $pendukung->dokumenid);
                        if (!empty($dokumen)) {
                            $filename = str_replace('/', '_', $pendukung->dokumen) . '_' . $request->id_table_mpelayanan . '.' . $dokumen->getClientOriginalExtension();
                            $upload_hcp = $hcp->uploadHCPFileNew($dokumen, str_replace(' ', '_', $filename), auth()->user()->nik_npwp_nokehakiman, self::KDJENISREF);
                            $filename = 'HCP://' . $filename;
                            if (in_array($upload_hcp['code'], array('200', '201', '409'))) {
                                //
                                $dPendukung = DPendukungPelayanan::where('idmpelayanan', $request->id_table_mpelayanan)->where('dokumenid', $pendukung->dokumenid)->first();
                                if(empty($dPendukung)) {
                                    $dPendukung = new DPendukungPelayanan;
                                }
                                $dPendukung->idmpelayanan = $request->id_table_mpelayanan;
                                $dPendukung->dokumenid = $pendukung->dokumenid;
                                $dPendukung->filelampiran = $filename;
                                $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                                $dPendukung->save();
                            } else {
                                throw new Exception("gagal memproses dokumen ke server");
                            }

                        }
                    }


                }
            }else{
                //case new permohonan
                $masterPelayanan = new MasterPelayanan;

                $masterPelayanan->id_pelayanan = $request->id_pelayanan;
                $masterPelayanan->jenispermohonan = $request->jenispermohonan;
                $masterPelayanan->jenispajak = self::KDJENISREF;
                $masterPelayanan->nop =  0;
                $masterPelayanan->no_ketetapan_lama = $request->id_pelayanan == '32' ? 0 : $request->nomorbiro;
                $masterPelayanan->no_ketetapan_baru = 0;
                // $masterPelayanan->status = 2;
                $masterPelayanan->entri_by = $user->nik_npwp_nokehakiman;

                if ($masterPelayanan->save()) {
                    $dPelayananBiro = new DPelayananReklameBiro;
                    $dPelayananBiro->idmpelayanan = $masterPelayanan->id;
                    $dPelayananBiro->nikpemilik = $request->nikpemilik;
                    $dPelayananBiro->namapemilik = $request->namapemilik;
                    $dPelayananBiro->alamatpemilik = $request->alamatpemilik;
                    $dPelayananBiro->kelkodepemilik = (!empty($request->kelkodepemilik)) ? $request->kelkodepemilik : null;
                    $dPelayananBiro->kelnamapemilik = (!empty($request->kelurahanpemilik)) ? $request->kelurahanpemilik : null;
                    $dPelayananBiro->keckodepemilik = (!empty($request->keckodepemilik)) ? $request->keckodepemilik : null;
                    $dPelayananBiro->kecnamapemilik = (!empty($request->kecamatanpemilik)) ? $request->kecamatanpemilik : null;
                    $dPelayananBiro->datikodepemilik = (!empty($request->kabkotakodepemilik)) ? $request->kabkotakodepemilik : null;
                    $dPelayananBiro->datinamapemilik = (!empty($request->kabkotapemilik)) ? $request->kabkotapemilik : null;
                    $dPelayananBiro->rtpemilik = (!empty($request->rtpemilik)) ? $request->rtpemilik : null;
                    $dPelayananBiro->rwpemilik = (!empty($request->rwpemilik)) ? $request->rwpemilik : null ;
                    $dPelayananBiro->kodepospemilik = (!empty($request->kodepospemilik)) ? $request->kodepospemilik : null;
                    $dPelayananBiro->telppemilik = (!empty($request->telppemilik)) ? $request->telppemilik : null;

                    $dPelayananBiro->nib = $request->nib;
                    $dPelayananBiro->tmtawal = $request->tmtawal;
                    $dPelayananBiro->tmtakhir = $request->tmtakhir;

                    $dPelayananBiro->domisilibiro = $request->domisilibiro;
                    $dPelayananBiro->npwpbiro = $request->npwpbiro;
                    $dPelayananBiro->namabiro = $request->namabiro;
                    $dPelayananBiro->alamatbiro = $request->alamatbiro;
                    $dPelayananBiro->kelkodebiro = $request->domisilibiro == 'DKI' ? $request->kelurahanupppd : null;
                    $dPelayananBiro->kelnamabiro = $request->domisilibiro == 'DKI' ? $request->nmkelurahanpemasangan :( (!empty($request->kelbiro)) ?  $request->kelbiro : null);
                    $dPelayananBiro->keckodebiro = $request->domisilibiro == 'DKI' ? $request->kecamatanupppd : null;
                    $dPelayananBiro->kecnamabiro = $request->domisilibiro == 'DKI' ? $request->nmkecamatanpemasangan : ((!empty($request->kecbiro)) ?  $request->kecbiro : null);
                    $dPelayananBiro->datikodebiro = $request->domisilibiro == 'DKI' ? $request->kabkotaupppd : null;
                    $dPelayananBiro->datinamabiro = $request->domisilibiro == 'DKI' ? $request->nmkelurahanpemasangan : ((!empty($request->kabkotabiro)) ?  $request->kabkotabiro : null);
                    $dPelayananBiro->provkodebiro = $request->domisilibiro == 'DKI' ? '31' : null;
                    $dPelayananBiro->provnamabiro = $request->domisilibiro == 'DKI' ? 'DKI JAKARTA' : ((!empty($request->provinsibiro)) ?  $request->provinsibiro : null);
                    $dPelayananBiro->rtbiro = (!empty($request->rtbiro)) ?$request->rtbiro : null;
                    $dPelayananBiro->rwbiro = (!empty($request->rwbiro)) ? $request->rwbiro : null;
                    $dPelayananBiro->kodeposbiro = (!empty($request->kodeposbiro)) ? $request->kodeposbiro : null;
                    $dPelayananBiro->telpbiro = (!empty($request->telpbiro)) ? $request->telpbiro : null;
                    $dPelayananBiro->emailbiro = (!empty($request->emailbiro)) ? $request->emailbiro : null;
                    $dPelayananBiro->jeniskuasa = $request->jeniskuasa;
                    // if ($request->domisilibiro != 'DKI') {
                    if (empty($request->unitkewenanganreklame)) {
                        $kantor_wewenang = Kantor::where([
                            ['KD_DATI2', '=',  $request->kabkotaupppd],
                            ['KD_KECAMATAN', '=', $request->kecamatanupppd]
                        ])->first();
                        // return json_encode($kantor_wewenang);
                        $dPelayananBiro->unitkewenangan = (!empty($kantor_wewenang)) ? $kantor_wewenang->unit_kewenangan_reklame :  NULL ;
                    }else{
                        $dPelayananBiro->unitkewenangan = $request->unitkewenanganreklame ;
                    }

                    // }

                    if ($request->jeniskuasa == 'DIKUASAKAN') {
                        $dPelayananBiro->nikkuasa = $request->niknpwpkuasa;
                        $dPelayananBiro->namakuasa = $request->namakuasa;
                        $dPelayananBiro->alamatkuasa = $request->alamatkuasa;
                        $dPelayananBiro->kelkodekuasa = (!empty($request->kelkodekuasa)) ? $request->kelkodekuasa : null;
                        $dPelayananBiro->kelnamakuasa = $request->kelurahankuasa;
                        $dPelayananBiro->keckodekuasa = (!empty($request->keckodekuasa)) ? $request->keckodekuasa : null;
                        $dPelayananBiro->kecnamakuasa = $request->kecamatankuasa;
                        $dPelayananBiro->datikodekuasa = (!empty($request->kabkotakodekuasa)) ? $request->kabkotakodekuasa : null;
                        $dPelayananBiro->datinamakuasa = $request->kabkotkuasa;
                        $dPelayananBiro->rtkuasa = $request->rtkuasa;
                        $dPelayananBiro->rwkuasa = $request->rwkuasa;
                        $dPelayananBiro->kodeposkuasa = $request->kodeposkuasa;
                        $dPelayananBiro->telpkuasa = $request->nomortelpkuasa;
                        $dPelayananBiro->emailkuasa = $request->emailkuasa;
                    }

                    $dPelayananBiro->keterangan = $request->keterangan;
                    $dPelayananBiro->save();

                    $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID WHERE A.PELAYANANID ='$request->id_pelayanan' order by dokumenid");

                    foreach ($dataPendukung as $pendukung) {
                        if (!empty($request->use_last_document[$pendukung->dokumenid])) {
                            $dPendukung = new DPendukungPelayanan;
                            $extention = explode('.', $request->use_last_document[$pendukung->dokumenid]);
                            $dPendukung->idmpelayanan = $masterPelayanan->id;
                            $dPendukung->dokumenid = $pendukung->dokumenid;
                            $dPendukung->filelampiran = $request->use_last_document[$pendukung->dokumenid];
                            $dPendukung->filetype = end($extention);
                            $dPendukung->save();
                        } else
                                if ($request->hasFile('imagedokumenpendukung' . $pendukung->dokumenid)) {
                            $dokumen = $request->file('imagedokumenpendukung' . $pendukung->dokumenid);
                            if (!empty($dokumen)) {
                                $dokumen = $dokumen;

                                $filename = str_replace('/', '_', $pendukung->dokumen) . '_' . $masterPelayanan->id . '.' . $dokumen->getClientOriginalExtension();

                                $upload_hcp = $hcp->uploadHCPFileNew($dokumen, str_replace(' ', '_', $filename), $user->nik_npwp_nokehakiman, self::KDJENISREF);
                                $filename = 'HCP://' . $filename;
                                if (in_array($upload_hcp['code'], array('200', '201', '409'))) {
                                    $dPendukung = new DPendukungPelayanan;
                                    $dPendukung->idmpelayanan = $masterPelayanan->id;
                                    $dPendukung->dokumenid = $pendukung->dokumenid;
                                    $dPendukung->filelampiran = $filename;
                                    $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                                    $dPendukung->save();
                                } else {
                                    throw new Exception("gagal memproses dokumen ke HCP");
                                }
                                // $pajakonlinefiles = config('bprd.pajakonlinefiles');
                                // $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;

                                // $dokumen->move($destination, $filename);

                            }
                        }
                    }
                }
            }


            DB::commit();
            session()->flash('success', "Pelaporan pelayanan berhasil dibuat");
            // return redirect('wp/reklame');
            return response()->json(array(
                'code' => 200,
                'message' => 'Pelaporan pelayanan berhasil dibuat'
            ));
        }catch (\Exception $e) {
            Log::error('Error Permohonan Pembetulan Reklame');
            Log::error($request->all());
            Log::error($e->getMessage());
            DB::rollBack();
            return response()->json(array(
                'code' => 500,
                'message' => 'Terjadi kesalahan saat memproses data. Silahkan hubungi UPPD terkait.'
            ));
        }
        // return json_encode($request->all());
    }

    public function biroValidasi(Request $request)
    {
        //validasi nomor ketetapan
        $response = [
            'valid' => false,
            'message' => null,
            'nomorbiro' => $request->encode ? base64_encode($request->bironomor) : $request->bironomor
        ];

        $biro = RefBiroReklame::where('no', $request->bironomor)->first();

        if (empty($biro)) {
            $response['message'] = 'Nomor biro yang anda input tidak ditemukan';
        } else{
            // if (!empty($biro->source) && ($biro->source == 'SK Biro')) {
                $response['valid'] = true;
                $response['message'] = "Nomor biro ditemukan!";
            // } else {
            //     $response['message'] = 'Nomor biro yang anda masukan tidak dapat dilakukan perpanjangan terkait perubahan peraturan. Silahkan lakukan proses pendaftaran ulang / hubungi UPPPD terdekat ';
            //     // return json_encode($response);
            // }
        }


        return json_encode($response);
    }

    public function cetakSpopdBiro($nomorpenetapan, $type = null)
    {
        $nomorpenetapan = base64_decode($nomorpenetapan);
        $masterPelayanan = MasterPelayanan::where([
            ['id', '=', $nomorpenetapan]
        ])
        ->join('tbl_m_user', 'tbl_master_pelayanan.entri_by', '=', 'tbl_m_user.nik_npwp_nokehakiman')
        ->select('tbl_master_pelayanan.*', 'tbl_m_user.nama as namawp')->first();

        if (empty($masterPelayanan))
            return redirect()->back();

        $data = DPelayananReklameBiro::where('idmpelayanan', $nomorpenetapan)
            ->join('tbl_ref_kantor', 'tbl_d_pelayanan_reklame_biro.unitkewenangan', '=', 'tbl_ref_kantor.unit_kewenangan_reklame')
            ->join('tbl_master_pelayanan', 'tbl_d_pelayanan_reklame_biro.idmpelayanan', '=', 'tbl_master_pelayanan.id')
            ->select('tbl_d_pelayanan_reklame_biro.*', 'tbl_master_pelayanan.id_pelayanan', 'tbl_master_pelayanan.tgl_entri', 'tbl_ref_kantor.unitkerja', 'tbl_ref_kantor.alamat', 'tbl_ref_kantor.telp', 'tbl_ref_kantor.fax', 'tbl_ref_kantor.email', 'tbl_master_pelayanan.no_ketetapan_lama')
            ->first();

        // $no_poreklame = DPelayananReklame::where('idmpelayanan', $nomorpenetapan)->select('id')->first();
        $petugasApproval = PelayananPetugas::where([
            ['idnopelayanan', '=', $nomorpenetapan],
            ['status', '=', 4]
        ])
        ->join('tbl_m_user_petugas', 'tbl_pelayanan_petugas.petugas', '=', 'tbl_m_user_petugas.username')
        ->first();

        $docPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN, A.PERSYARATANID FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID WHERE A.PELAYANANID ='".$masterPelayanan->id_pelayanan."' order by dokumenid");


        $qrcodeApproval = null;
        if (!empty($petugasApproval)) {
            $qrcodeApproval = QrCode::format('png')
                // ->size(100)
                ->errorCorrection('H')
                ->generate($petugasApproval->username.' '.$petugasApproval->nama.' @ '.$petugasApproval->tgl);
        }

        $qrcodeWp = QrCode::format('png')
            // ->size(100)
            ->errorCorrection('H')
            ->generate($masterPelayanan->entri_by.' '.$masterPelayanan->namawp.' @ '.$masterPelayanan->tgl_entri);
        if ($type == 'permohonan') {
            $pdf = PDF::loadView('pdf/surat_permohonan_reklame_biro', compact('data', 'petugasApproval', 'qrcodeApproval', 'qrcodeWp', 'docPendukung'));
            return $pdf->stream('surat_permohonan_reklame_biro.pdf');
        }else if ($type == 'pernyataan') {
            $pdf = PDF::loadView('pdf/surat_pernyataan_reklame_biro', compact('data', 'petugasApproval', 'qrcodeApproval', 'qrcodeWp', 'docPendukung'));
            return $pdf->stream('surat_pernyataan_reklame_biro.pdf');
        }else{
            $pdf = PDF::loadView('pdf/spopd_pajak_reklame_biro', compact('data', 'petugasApproval', 'qrcodeApproval', 'qrcodeWp', 'docPendukung'));
            return $pdf->stream('spopd_pajak_reklame_biro.pdf');
        }

    }

    public function biroDetail(Request $request)
    {
        //check if exist permohonan pelayanan sebelumnya;
        $nomorpenetapan = base64_decode($request->nomorpenetapan);
        $pelayanan = MasterPelayanan::find($nomorpenetapan);
        // return json_encode($pendukungPelayanan);
        if ($request->type == 'edit' && !(in_array($pelayanan->status, array(0,3)))  ) {
            return redirect()->back();
        }

        $pelayananid = $pelayanan->id_pelayanan;
        $user = auth()->user();
        $user = auth()->user();
        $detailPelayanan = null;
        $biro = $pelayanan->pelayananbiro;
        $pendukungPelayanan = $pelayanan->pendukungreklame;
        $upppd_tujuan = Kantor::join('DMP_VW_REF_KECAMATAN', function($join){
            $join->on('TBL_REF_KANTOR.KD_DATI2', '=', 'DMP_VW_REF_KECAMATAN.KD_DATI2')
                 ->on('DMP_VW_REF_KECAMATAN.KD_PROPINSI', '=', 31)
                 ->on('TBL_REF_KANTOR.KD_KECAMATAN', '=', 'DMP_VW_REF_KECAMATAN.KD_KECAMATAN');
        })->where('TBL_REF_KANTOR.UNIT_KEWENANGAN_REKLAME', $biro->unitkewenangan)
        ->select('DMP_VW_REF_KECAMATAN.NM_KECAMATAN')->first();
        $type = $request->type;
        $masapajak = null;
        // return json_encode($biro);
        $pelayananExist = DPelayananReklameBiro::join('tbl_master_pelayanan', 'tbl_d_pelayanan_reklame_biro.idmpelayanan', '=', 'tbl_master_pelayanan.id')->where('tbl_master_pelayanan.id_pelayanan', $pelayananid)->where('tbl_master_pelayanan.entri_by', $user->nik_npwp_nokehakiman )->orderBy('tgl_entri', 'desc')->first();

        // $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID WHERE A.PELAYANANID ='$pelayananid' order by dokumenid");

        $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID, NVL(prevDoc.FILELAMPIRAN,'') FILELAMPIRAN, NVL(existDoc.FILELAMPIRAN,'') FILELAMPIRAN_exist, NVL(existDoc.FILETYPE,'') FILETYPE_EXIST, NVL(existDoc.IDMPELAYANAN,'') IDMPELAYANAN_EXIST  FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID LEFT JOIN (SELECT DOKUMENID, FILELAMPIRAN FROM TBL_D_PDKG_PELAYANAN WHERE IDMPELAYANAN = " . (empty($pelayananExist) ? '0' : $pelayananExist->idmpelayanan) . ") prevDoc ON c.DOKUMENID = prevDoc.DOKUMENID LEFT JOIN (SELECT DOKUMENID, FILELAMPIRAN, FILETYPE, IDMPELAYANAN FROM TBL_D_PDKG_PELAYANAN WHERE IDMPELAYANAN = '".$pelayananExist->idmpelayanan."' ) existDoc ON c.DOKUMENID = existDoc.DOKUMENID WHERE A.PELAYANANID ='".$pelayananid."' order by dokumenid");

        // $dataDetail->namajenis ="L E D  (LARGE ELECTRONIC DISPLAY)";
        return view('wp.reklame.biro_detail', compact('pelayanan', 'dataPendukung', 'detailPelayanan', 'user', 'masapajak', 'pelayananid', 'biro', 'pendukungPelayanan', 'type', 'upppd_tujuan'));
    }


    //===================================== fungsi simulasi nota hitung reklame========================//


    public function simulasiPajakReklame(Request $request)
    {
        //check if exist permohonan pelayanan sebelumnya;
        $pelayananid = !empty($request->nomorbiro) ? '34' : '32';
        $user = auth()->user();
        $detailPelayanan = null;
        $dataJenis = RefReklJenis::all();
        $dataBiro = RefBiroReklame::select('no', 'nama')->where('tmt_akhir', '>', Carbon::today())->get();
        $biro = !empty($request->nomorbiro) ? RefBiroReklame::where('no', base64_decode($request->nomorbiro))
                // ->leftJoin('VW_REF_WILAYAH_PBB_DBLINK', function ($join) {
                //     // $join->on('VW_REF_BIRO_REKLAME.unit', '=', 'VW_REF_WILAYAH_PBB_DBLINK.UNIT_KEWENANGAN')
                //     //     ->on('VW_REF_BIRO_REKLAME.kodepos', '=', 'VW_REF_WILAYAH_PBB_DBLINK.kd_pos_kelurahan');
                //     $join->on('VW_REF_BIRO_REKLAME.kodepos', '=', 'VW_REF_WILAYAH_PBB_DBLINK.kd_pos_kelurahan');
                // })
                ->join('TBL_REF_KANTOR', function ($join) {
                    $join->on('VW_REF_BIRO_REKLAME.unit', '=', 'TBL_REF_KANTOR.UNIT_KEWENANGAN_REKLAME');
                })
                ->select('VW_REF_BIRO_REKLAME.*', 'TBL_REF_KANTOR.kd_dati2', 'TBL_REF_KANTOR.kd_kecamatan', 'TBL_REF_KANTOR.unitkerja')
                ->first() : null;
        $masapajak = null;
        // return json_encode($biro);
        $pelayananExist = DPelayananReklameBiro::join('tbl_master_pelayanan', 'tbl_d_pelayanan_reklame_biro.idmpelayanan', '=', 'tbl_master_pelayanan.id')->where('tbl_master_pelayanan.id_pelayanan', $pelayananid)->where('tbl_master_pelayanan.entri_by', $user->nik_npwp_nokehakiman )->orderBy('tgl_entri', 'desc')->first();

        // $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID WHERE A.PELAYANANID ='$pelayananid' order by dokumenid");

        $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID, NVL(prevDoc.FILELAMPIRAN,'') FILELAMPIRAN FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID LEFT JOIN (SELECT DOKUMENID, FILELAMPIRAN FROM TBL_D_PDKG_PELAYANAN WHERE IDMPELAYANAN = " . (empty($pelayananExist) ? '0' : $pelayananExist->idmpelayanan) . ") prevDoc ON c.DOKUMENID = prevDoc.DOKUMENID WHERE A.PELAYANANID ='".$pelayananid."' order by dokumenid");

        // $dataDetail->namajenis ="L E D  (LARGE ELECTRONIC DISPLAY)";
        return view('wp.reklame.simulasipajakreklame', compact('dataJenis', 'dataBiro', 'dataPendukung', 'detailPelayanan', 'user', 'masapajak', 'pelayananid', 'biro'));
    }



    public function simulasiNotaHitung(Request $request){

        $password = env('SIMULASI_NOTA_HITUNG_SECRET', '');

        $today = Carbon::now()->format('Y-m-d');
        $todayakses = Carbon::now()->format('Ym');


        // $accessKey = CryptoJS.SHA512($today).toString();
        $hashakses = hash('SHA512', $todayakses);
        // $hash = hash('sha256', $pwd);
        // Concatenate the password with the current date
        $pwd = $password . $today;

        // Calculate the SHA256 hash
        $hash = hash('sha256', $pwd);


        // // If you need to store the hash in an encrypted format using Laravel's encryption feature
        // $encryptedHash = Crypt::encryptString($hash);
        $kontrak = str_replace('.','',$request->kontrak);
        $radios = $request->isimateri;
            if ($radios === 'is_rokok') {
                $is_rokok_req = 1;
                $is_alkohol_req = 0;
            }elseif ($radios === 'is_alkohol') {
                $is_rokok_req = 0;
                $is_alkohol_req = 1;
            }else{
                $is_rokok_req = 0;
                $is_alkohol_req = 0;
            }
            $is_rokok = $is_rokok_req;
            $is_alkohol = $is_alkohol_req;



            $client = new Client();
            $url = "http://10.15.90.119/reklame/index.php/api/hitungNota";
            // $hash =
            $response = $client->request('POST','http://10.15.90.119/reklame/index.php/api/hitungNota', [
                'headers' => [
                    'Content-type' => 'application/x-www-form-urlencoded',
                    'X-AccessKey' => $hashakses,
                ],
                'auth' => [
                    'pajakonline',
                    $hash

                ],
                'form_params' => $body = [
                    'tgldaftar' =>  $request->tgldaftar,
                    'awalpasang' => $request->awalpasang,
                    'akhirpasang' => $request->akhirpasang,
                    'tinggi' => $request->tinggi,
                    'luas' => $request->luas,
                    'letak' => $request->letak,
                    'perhitungan' => $request->perhitungan_hasil,
                    'kontrak' => $kontrak,
                    'kdjenis' => $request->kdjenis,
                    'kdobjek' =>  $request->kdobjek,
                    'kdjalan' => $request->alamatpemasangan,
                    'jmlpasang' => $request->jmlpasang,
                    'masadetik' => $request->masadetik,
                    'pengenal' => $request->pengenal_kirim,
                    'pemda' => $request->pemda,
                    'is_rokok' => $is_rokok,
                    'is_alkohol' => $is_alkohol,

                ]
            ]);

           $res = json_decode($response->getBody()->getContents(), true);
           $log = [
                'URI' => $request->getUri(),
                'METHOD' => $request->getMethod(),
                'REQUEST_BODY' => $request->all(),
                'RESPONE' => $res,
                'REQUEST' => $body

            ];

            Log::info(json_encode($log));

            return response()->json([
                'type' => 'success',
                'message' => 'oke',
                'data' => $res
            ], 200);

        }

        public function SimpansimulasiNotaHitung(Request $request)
        {
            $useraut = auth()->user()->userid;

            $tgldaftar =  Carbon::parse($request->tgldaftar)->format('Y/m/d');

            $initial = "SI";
            $random = mt_rand(100000000000000, 999999999999999);
            $code = $initial.$random;

            $totalpokokpajak_sebelum_pengenaan = (int) filter_var($request->totalpokokpajak_sebelum_pengenaan, FILTER_SANITIZE_NUMBER_INT);
            $nsr_akhir = (int) filter_var($request->nsr_akhir, FILTER_SANITIZE_NUMBER_INT);

            $kontrak = str_replace('.','',$request->kontrak);
            $radios = $request->isimateri;
            if ($radios === 'is_rokok') {
                $is_rokok_req = 1;
                $is_alkohol_req = 0;
            }elseif ($radios === 'is_alkohol') {
                $is_rokok_req = 0;
                $is_alkohol_req = 1;
            }else{
                $is_rokok_req = 0;
                $is_alkohol_req = 0;
            }
            $is_rokok = $is_rokok_req;
            $is_alkohol = $is_alkohol_req;


            $jenisPenyelenggara = $request->jenisPenyelenggara;
            if ($jenisPenyelenggara === 'sendiri') {
                $jenisPenyelenggara1 = "pribadi";
            }else {
                $jenisPenyelenggara1 = "biro";
            }

            $kdjenis = $request->kdjenis;
            $list_kelas_jalan = DB::table('VW_REF_REKL_JALAN')->join('VW_REKLAME_KELAS_JALAN_PERGUB27_2021', 'VW_REF_REKL_JALAN.KELASJALAN', '=', 'VW_REKLAME_KELAS_JALAN_PERGUB27_2021.KELASJALAN')->where([
                ['VW_REF_REKL_JALAN.KODEJALAN', '=', $request->alamatpemasangan],
                ['VW_REKLAME_KELAS_JALAN_PERGUB27_2021.KDJNS', '=', $request->kdjenis]
            ])->first();


            $namakelas = $list_kelas_jalan->namakelas;

            $dataSimulasiReklame = SimulasiPajakReklame::all();



            $save = new SimulasiPajakReklame;
            $save->idbiro = $request->idbiro;
            $save->tgldaftar =  $tgldaftar;
            $save->awalpasang = Carbon::parse($request->awalpasang)->format('Y/m/d');
            $save->akhirpasang = Carbon::parse($request->akhirpasang)->format('Y/m/d');
            $save->tempatpasang = $request->tempatpasang;
            $save->pengenal = $request->pengenal_kirim;
            $save->masapajak = $request->masapajak;
            $save->jenisPenyelenggara = $jenisPenyelenggara1;
            $save->kabkotpemasangan = $request->kota;
            $save->kecamatanpemasangan = $request->kecamatan;
            $save->kelurahanpemasangan = $request->kelurahan;
            $save->alamatpemasangan = $request->alamatjalan;
            $save->nokavpasang = $request->nokavpasang;
            $save->keterangan_objek = $request->keterangan_objek;
            $save->alamat_titik_pasang = $request->alamat_titik_pasang;
            $save->longitude = $request->longitude;
            $save->latitude = $request->latitude;
            $save->namakelas = $namakelas;
            $save->ketinggianreklame = $request->tinggi;
            $save->luasreklame = $request->luas;
            $save->kodeletakreklame = $request->letak;
            $save->kodejenisperhitungan = $request->perhitungan_hasil;
            $save->kontrak = $kontrak;
            $save->kdjenis = $kdjenis;
            $save->kdobjek = $request->kdobjek;
            $save->kdjalan = $request->alamatpemasangan;
            $save->jmlpasang = $request->jmlpasang;
            $save->masadetik = $request->masadetik;
            $save->pemda = $request->pemda;
            $save->is_rokok = $is_rokok;
            $save->is_alkohol = $is_alkohol;
            $save->tampil_nsr_awal = $request->tampil_nsr_awal;
            $save->persen_pengenaan = $request->persen_pengenaan;
            $save->keterangan = $request->keterangan;
            $save->pajakrokok = $request->pajakrokok;
            $save->dpp = $request->dpp;
            $save->pajakketinggian = $request->pajakketinggian;
            $save->pokokpajak = $request->pajakrokok;
            $save->pajakled100m = $request->pajakLED100m;
            $save->denda = $request->denda;
            $save->totalpokokpajak_sebelum_pengenaan = $totalpokokpajak_sebelum_pengenaan;
            $save->grand_totalpokokpajak = $request->grand_totalpokokpajak;
            $save->totalpokokpajak = $request->totalpokokpajak;
            $save->jambong = $request->jambong;
            $save->kodeobjek = $request->kodeobjek;
            $save->tampilnsr = $request->tampilnsr;
            $save->nsr = $request->nsr;
            $save->nsr_awal = $request->nsr_awal;
            $save->nsr_akhir = $nsr_akhir;
            $save->pengenal_hasil = $request->pengenal;
            $save->pengurangan_pengenal = $request->pengurangan_pengenal;
            $save->status_pengenal_jalan = $request->status_pengenal_jalan;
            $save->pengurangan_pengenal_jalan = $request->pengurangan_pengenal_jalan;
            $save->satuan = $request->satuan;
            $save->kelasjalan = $request->kelasjalan;
            $save->today = Carbon::parse($request->awalpasang)->format('Y/m/d');
            $save->masatayang = $request->masatayang;
            $save->perda = $request->perda;
            $save->faktor_pengurangan = $request->faktor_pengurangan;
            $save->nilai_setelah_pengenaan = $request->nilai_setelah_pengenaan;
            $save->snk_harian = $request->snk_harian;
            $save->nk_standar_wp = $request->nk_standar_wp;
            $save->panjang1 = $request->panjang1;
            $save->lebar1 = $request->lebar1;
            $save->lebar1_lama = $request->lebar1_lama;
            $save->panjang2 = $request->panjang2;
            $save->panjang2_lama = $request->panjang2_lama;
            $save->lebar2 = $request->lebar2;
            $save->lebar2_lama = $request->lebar2_lama;
            $save->panjang3 = $request->panjang3;
            $save->panjang3_lama = $request->panjang3_lama;
            $save->lebar3 = $request->lebar3;
            $save->lebar3_lama = $request->lebar3_lama;
            $save->panjang4 = $request->panjang4;
            $save->lebar4 = $request->lebar4;
            $save->luasreklame_lama = $request->luasreklame_lama;
            $save->id_pelayanan = '34';
            $save->code = $code;
            $save->kode_kecamatan = $request->kode_kecamatan;
            $save->kode_dati2 = $request->kode_dati2;
            $save->id_user = $useraut;
            $save->save();


            return response()->json(array(
                'code' => 200,
                'message' => 'Simulasi Perhitungan berhasil disimpan'
            ));


        }


        public function getSimulasiIndex($pelayananid, Request $request)
        {
         $survei = SurveiLayanan::getActive();
        $survei_link = $survei->link ?? "#";



            $columns = array(
                0 => 'no',
                1 => 'code',
                2 => 'tgldaftar',
                3 => 'awalpasang',
                4 => 'akhirpasang',
                5 => 'kabkotpemasangan',
                6 => 'kecamatanpemasangan',
                7 => 'kelurahanpemasangan',
                8 => 'alamatpemasangan',
                9 => 'keterangan',
            );
            $user = auth()->user();
            $totalPelayanans = SimulasiPajakReklame::where('tbl_d_simulasi_reklame.id', '!=', NULL)->where('tbl_d_simulasi_reklame.is_delete', 1)
            ->where('tbl_d_simulasi_reklame.id_user', $user->userid)->count();
            $query1 = SimulasiPajakReklame::where('tbl_d_simulasi_reklame.id', '!=', NULL)->where('tbl_d_simulasi_reklame.is_delete', 1)
            ->where('tbl_d_simulasi_reklame.id_user', $user->userid)->get();

            $totalFiltered = $totalPelayanans;

            $limit = $request->input('length');
            $start = $request->input('start');
            $order = $columns[$request->input('order.0.column')];
            $dir = $request->input('order.0.dir');
            if ($order == 'no') {
                $order = 'tgldaftar';
                $dir = 'desc';
            }
            //need check VW_BILL is 0
            if (empty($request->input('search.value'))) {

                if (in_array($pelayananid, [34])) {
                    $pelayanan = SimulasiPajakReklame::where('tbl_d_simulasi_reklame.id_pelayanan', $pelayananid)
                    ->where('tbl_d_simulasi_reklame.is_delete', 1)
                    ->where('tbl_d_simulasi_reklame.id_user', $user->userid);
                //     ->offset($start)
                //     ->limit($limit)
                //     ->orderBy($order, $dir)
                //     ->orderBy('tbl_d_simulasi_reklame.id', 'asc');
                //     // ->distinct();
                //     return DataTables::of($pelayanan)
                // ->addIndexColumn()
                // ->addColumn('action', function($row){
                //     $btn = '<button class="btn btn-sm hapusPelatihan" data-id="'.$row->id.'" onclick="deleteSimulasiReklame('.$row->id.')"><i class="fa fa-trash"></i></button> &nbsp; <a href="reklame/generate/simulasi-pdf/'.$row->id.'" class="btn btn-sm"><i class="fa fa-print"><i></a>';
                //     return $btn;
                // })
                // ->rawColumns(['action'])
                // ->make(true);
                }
            } else {
                $search = strtolower($request->input('search.value'));
                if (in_array($pelayananid, [34])) {
                    // return strtolower($request->input('search.value'));
                    // die();
                    $pelayanan = SimulasiPajakReklame::where('tbl_d_simulasi_reklame.is_delete', 1)
                    ->where('tbl_d_simulasi_reklame.id_user', $user->userid)
                    ->where(function ($query1) use ($search) {
                        $query1->whereRaw('lower(tbl_d_simulasi_reklame.code) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tbl_d_simulasi_reklame.tgldaftar) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tbl_d_simulasi_reklame.awalpasang) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tbl_d_simulasi_reklame.akhirpasang) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tbl_d_simulasi_reklame.kabkotpemasangan) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tbl_d_simulasi_reklame.kecamatanpemasangan) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tbl_d_simulasi_reklame.kelurahanpemasangan) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tbl_d_simulasi_reklame.alamatpemasangan) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tbl_d_simulasi_reklame.keterangan) LIKE (?)', "%{$search}%");
                    })->distinct();


                }else{
                    $pelayanan = SimulasiPajakReklame::where('tbl_d_simulasi_reklame.is_delete', 1)
                        ->where('tbl_d_simulasi_reklame.id_user', $user->userid)
                        ->where(function ($query1) use ($search) {
                            // $query->whereRaw('lower(tbl_master_pelayanan.nop) LIKE (?)', "%{$search}%")
                            $query1->whereRaw('lower(tbl_d_simulasi_reklame.code) LIKE (?)', "%{$search}%")
                                ->orWhereRaw('lower(tbl_d_simulasi_reklame.tgldaftar) LIKE (?)', "%{$search}%")
                                ->orWhereRaw('lower(tbl_d_simulasi_reklame.awalpasang) LIKE (?)', "%{$search}%")
                                ->orWhereRaw("lower(tbl_d_simulasi_reklame.akhirpasang) LIKE (?)", "%{$search}%")
                                ->orWhereRaw("lower(tbl_d_simulasi_reklame.kabkotpemasangan) LIKE (?)", "%{$search}%")
                                ->orWhereRaw("lower(tbl_d_simulasi_reklame.kecamatanpemasangan) LIKE (?)", "%{$search}%")
                                ->orWhereRaw("lower(tbl_d_simulasi_reklame.kelurahanpemasangan) LIKE (?)", "%{$search}%")
                                ->orWhereRaw("lower(tbl_d_simulasi_reklame.alamatpemasangan) LIKE (?)", "%{$search}%")
                                ->orWhereRaw("lower(tbl_d_simulasi_reklame.keterangan) LIKE (?)", "%{$search}%");
                        })->distinct();

                }
                // return dd($pelayanan);
                // die();

                // $pelayanans = $pelayanan
                //     ->offset($start)
                //     ->limit($limit)
                //     ->orderBy($order, $dir)
                //     ->orderBy('tbl_d_simulasi_reklame.id', 'asc')
                //     ->get()
                //     ;


                $totalFiltered = $pelayanan->count();


            }

            $pelayanans = $pelayanan->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir)
            ->orderBy('tbl_d_simulasi_reklame.id', 'asc');
            // ->distinct();
            return DataTables::of($pelayanan)
        ->addIndexColumn()
        ->addColumn('action', function($row){
            $ids = HelpersMyHelper::generateRandomString(20).bin2hex($row->id);
            $btn = '<button class="btn btn-sm hapusPelatihan" data-id="'.$row->id.'" onclick="deleteSimulasiReklame('.$row->id.')"><i class="fa fa-trash"></i></button> &nbsp; <a href="reklame/generate/simulasi-pdf/'.$ids.'" class="btn btn-sm"><i class="fa fa-print"><i></a>';
            return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);



            $json_data = array(
                "draw" => intval($request->input('draw')),
                "recordsTotal" => intval($totalPelayanans),
                "recordsFiltered" => intval($totalFiltered),
                "data" => $pelayanans,
            );
            echo json_encode($json_data);
        }


        //generate pdf
        public function generateSimulasiPdf(Request $request, $id)
        {
            // $newCollection = $dataSimulasiReklame->map(function ($item) {
            //     // return [$item['idbiro']];
            //     return ['idbiro' => $item['idbiro']];
            // })->values();

        $id = HelpersMyHelper::decodeId($id);
        if($id == null){
            abort(403, 'Maaf Halaman Tidak ditemukan');



        }else{
        $dataSimulasiReklame = SimulasiPajakReklame::where('id', $id)->get();
        $result = DB::table('TBl_D_SIMULASI_REKLAME')->select('JENISPENYELENGGARA', 'awalpasang', 'tgldaftar', 'akhirpasang', 'kode_kecamatan', 'kode_dati2')->where('id', $id)->first();
        $result1= $result->jenispenyelenggara;
        // return $dataSimulasiReklame->tglawal;
        // $jatuhtempo1 = date('d-m-Y', strtotime('+30 days', strtotime($result->tgldaftar));
        // $jatuhtempo1 =  Carbon::parse($result->tgldaftar)->addMonth();

        // $awalpasang = new  \Carbon\Carbon($result->awalpasang);
        // $tgldaftar = new  \Carbon\Carbon($result->tgldaftar);
        // $akhirpasang = new  \Carbon\Carbon($result->akhirpasang);
        // $jatuhtempo = new  \Carbon\Carbon($jatuhtempo1);

        $tgl = $result->awalpasang;
        $formatted_tgl = date('d-m-Y', strtotime($tgl));
        setlocale(LC_TIME, 'id_ID.utf8');
        // $tgl_permohonan = strftime("%e %b %Y", $timestamp);
        $tgl = $formatted_tgl;
        $tgl_arr = explode("-", $tgl);
        $tanggal = $tgl_arr[0];  // tgl
        $bulans = $tgl_arr[1];    // bulan
        $tahun = $tgl_arr[2];    //tahun
        $bulan = bulanShort($bulans);
        $bulan = ucfirst($bulan);
        $awalpasang = $tanggal." ".$bulan." ".$tahun;

        $tgl1 = $result->tgldaftar;
        $formatted_tgl1 = date('d-m-Y', strtotime($tgl1));
        setlocale(LC_TIME, 'id_ID.utf8');
        // $tgl_permohonan = strftime("%e %b %Y", $timestamp);
        $tgl1 = $formatted_tgl1;
        $tgl_arr1 = explode("-", $tgl1);
        $tanggal1 = $tgl_arr1[0];  // tgl
        $bulans1 = $tgl_arr1[1];    // bulan
        $tahun1 = $tgl_arr1[2];    //tahun
        $bulan1 = bulanShort($bulans1);
        $bulan1 = ucfirst($bulan1);
        $tgldaftar = $tanggal1." ".$bulan1." ".$tahun1;

        $tgl2 = $result->akhirpasang;
        $formatted_tgl2 = date('d-m-Y', strtotime($tgl2));
        setlocale(LC_TIME, 'id_ID.utf8');
        // $tgl_permohonan = strftime("%e %b %Y", $timestamp);
        $tgl2 = $formatted_tgl2;
        $tgl_arr2 = explode("-", $tgl2);
        $tanggal2 = $tgl_arr2[0];  // tgl
        $bulans2 = $tgl_arr2[1];    // bulan
        $tahun2 = $tgl_arr2[2];    //tahun
        $bulan2 = bulanShort($bulans2);
        $bulan2 = ucfirst($bulan2);
        $akhirpasang = $tanggal2." ".$bulan2." ".$tahun2;


        $tgl4 = $result->tgldaftar;
        $formatted_tgl4 = date('d-m-Y', strtotime('+30 days', strtotime($result->tgldaftar)));
        // $formatted_tgl1 = date('d-m-Y', strtotime($tgl1)->addmonth());
        setlocale(LC_TIME, 'id_ID.utf8');
        // $tgl_permohonan = strftime("%e %b %Y", $timestamp);
        $tgl4 = $formatted_tgl4;
        $tgl_arr4 = explode("-", $tgl4);
        $tanggal4 = $tgl_arr4[0];  // tgl
        $bulans4 = $tgl_arr4[1];    // bulan
        $tahun4 = $tgl_arr4[2];    //tahun
        $bulan4 = bulanShort($bulans4);
        $bulan4 = ucfirst($bulan4);
        $jatuhtempo = $tanggal4." ".$bulan4." ".$tahun4;

        // return $tgldaftar;
        // die();
        // setlocale(LC_TIME, 'IND');

        // $awalpasang = $awalpasang->formatLocalized('%e %B %Y');
        // $tgldaftar = $tgldaftar->formatLocalized('%e %B %Y');
        // $akhirpasang = $akhirpasang->formatLocalized('%e %B %Y');
        // $jatuhtempo2 = $jatuhtempo->formatLocalized('%e %B %Y');



        if($result1 === "biro" ){

        $dataBiro = SimulasiPajakReklame::join('vw_ref_biro_reklame', 'vw_ref_biro_reklame.no', '=', 'tbl_d_simulasi_reklame.idbiro')
        ->join('ref_rekl_jenis', 'ref_rekl_jenis.kode', '=', 'tbl_d_simulasi_reklame.kdjenis')
        ->join('vw_ref_kantor_reklame', 'tbl_d_simulasi_reklame.kode_kecamatan', '=', 'vw_ref_kantor_reklame.kd_kecamatan' )
        ->where('vw_ref_kantor_reklame.kd_dati2', $result->kode_dati2)
        ->where('tbl_d_simulasi_reklame.id', $id)
        ->first();

        $pdf = PDF::loadView('pdf/simulasi-pdf', compact('dataSimulasiReklame', 'dataBiro', 'awalpasang', 'tgldaftar', 'akhirpasang', 'jatuhtempo' ));
        return $pdf->stream('simulasi.pdf');

        }else{

        $dataBiro = SimulasiPajakReklame::join('ref_rekl_jenis', 'ref_rekl_jenis.kode', '=', 'tbl_d_simulasi_reklame.kdjenis')
        ->join('vw_ref_kantor_reklame', 'tbl_d_simulasi_reklame.kode_kecamatan', '=', 'vw_ref_kantor_reklame.kd_kecamatan' )
        ->where('vw_ref_kantor_reklame.kd_dati2', $result->kode_dati2)
        ->where('tbl_d_simulasi_reklame.id', $id)
        ->first();

        $pdf = PDF::loadView('pdf/simulasi-pdf-pribadi', compact('dataSimulasiReklame', 'dataBiro', 'awalpasang', 'tgldaftar', 'akhirpasang', 'jatuhtempo' ));
        return $pdf->stream('simulasi-pribadi.pdf');

        }
        // return $dataBiro;

    }

        }

        public function deleteSimulasiReklame(Request $request)
        {
            $idSimulasi = SimulasiPajakReklame::find($request->id);
            // return $idSimulasi;
            if (!empty($idSimulasi)) {
                $idSimulasi->is_delete = 0;
                $idSimulasi->save();

                return response()->json([
                    'type' => 'success',
                    'message' => 'Data berhasil dihapus'
                ], 200);
            }else{
                return response()->json([
                    'type' => 'error',
                    'message' => 'Data Gagal dihapus'
                ], 400);
            }

        }

 //===================================== end fungsi simulasi nota hitung ======================///
}
