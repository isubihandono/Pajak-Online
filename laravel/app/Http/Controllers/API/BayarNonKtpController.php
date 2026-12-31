<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Model\BillPAT;
use App\Model\BillReklame;
use App\Model\BillSp2D;
use App\Model\RefReklame;
use App\Model\CaraBayar;
use App\Model\MBayarPajak;
use App\Model\DBayarPajak;
use App\Model\MSSPD;
use App\Model\DSSPD;
use App\Model\PembayaranSP2D;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class BayarNonKtpController extends Controller
{
    const JENISPAJAK = "PBB-KB";
    const KODEJENISPAJAKSP2D = "03";
    const KODEJENISPAJAKREF = "09";

    public function __construct()
    {
        $this->middleware('auth:api');
    }

    public function senma(request $request)
    {
        //validate input
        $list = $request->all(['pajak', "nop"]);
        $allowedType = ["hotel", "restoran", "hiburan", "parkir", "ppj", "pbbkb"];
        $rules = [
            "pajak" => ['required', Rule::in($allowedType)],
            "nop" => "required",
        ];
        $messages = [];
        $validator = Validator::make($list, $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 200);
        }

        $nop = $request->nop;
        $url = $request->pajak;
        $slug = $url;
        if ($slug == 'hotel') {
            $kodejenispajakref = '05';
        } else if ($slug == 'restoran') {
            $kodejenispajakref = '06';
        } else if ($slug == 'hiburan') {
            $kodejenispajakref = '07';
        } else if ($slug == 'parkir') {
            $kodejenispajakref = '10';
        } else if ($slug == 'ppj') {
            $kodejenispajakref = '09';
        } else if ($slug == 'pbbkb') {
            $kodejenispajakref = '03';
        }

        if ($url == 'pbbkb') {
            $jenispajak = self::KODEJENISPAJAKSP2D;
            $object = ref_sp2d_nop($nop);
            if ($object->jenis_pajak != 'Pajak Bahan Bakar Kendaraan Bermotor' || $object == 'not') {
                return response()->json([
                    "status" => false,
                    "message" => "NOP tidak sesuai dengan jenis pajak"
                ], 200);
            }
            $duedate = false;
            if (date('d') > 15) {
                $workDay = checkHolidayDate(date('15mY'));
                if (date('Y-m-d') > $workDay) {
                    $duedate = true;
                }
            }
            $jenissetoran = jenisSetoran($jenispajak);
        } else {
            $object = ref_sp2d_nop($nop);
            $pajak = "";
            if ($object != 'not') {
                $ambil = explode(' ', $object->jenis_pajak);
                $pajak = trim($ambil[1]);
            }
            if ($object == 'not' || $object->jenis_pajak == 'Pajak Bahan Bakar Kendaraan Bermotor' || strtoupper($pajak) != strtoupper($url)) {
                return response()->json([
                    "status" => false,
                    "message" => "NOP tidak sesuai dengan jenis pajak"
                ], 200);
            }
            $duedate = false;
            if (date('d') > 15) {
                $workDay = checkHolidayDate(date('15mY'));
                if (date('Y-m-d') > $workDay) {
                    $duedate = true;
                }
            }
            $jenissetoran = jenisSetoran($kodejenispajakref);
        }

        return response()->json([
            "status" => true,
            "data" => [
                "object" => $object,
                "type" => $url,
                "duedate" => $duedate,
                "jenissetoran" => $jenissetoran,
            ]
        ], 200);
    }

    function ketetapan(request $request)
    {
        //validate input
        $list = $request->all(['pajak', "bank", "stpd"]);
        $allowedType = ["hotel", "restoran", "hiburan", "parkir", "reklame", "pat"];
        $rules = [
            "pajak" => ['required', Rule::in($allowedType)],
            'stpd' => 'required|max:49',
            'bank' => 'required',
        ];
        $messages = [];
        $validator = Validator::make($list, $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 200);
        }
        $carabayar = $request->bank;
        $skpd = $request->stpd;
        if ($request->pajak == 'PAT') {
            $pembayarans = BillPAT::where('nomor_skpd', $request->stpd)
                ->where('status_bayar', 'BELUM DIBAYAR')
                ->orderBy('bulan_skpd', 'desc')->first();
            if (!($pembayarans)) {
                return response()->json([
                    "status" => false,
                    "message" => "nomor skpd sudah dibayar / tidak ditemukan"
                ], 200);
            }
            $nopd = $pembayarans->nopd;

            return $this->generateKodeBayarPAT($nopd, $skpd, $carabayar);
        } else if ($request->pajak == 'REKLAME') {
            $pembayarans = BillReklame::where('no_skpd', $request->stpd)
                ->where('status_bayar', 'BELUM DIBAYAR')
                ->first();
            if (!($pembayarans)) {
                return response()->json([
                    "status" => false,
                    "message" => "nomor skpd sudah dibayar / tidak ditemukan"
                ], 200);
            }
            $nopd = $pembayarans->nopd;
            return $this->generateKodeBayarReklame($nopd, $skpd, $carabayar);
        } else {
            $pembayarans = BillSp2D::where('i_skpd', $request->stpd)
                ->where('status', 'BLM LUNAS')
                ->first();
            if (!($pembayarans)) {
                return response()->json([
                    "status" => false,
                    "message" => "nomor skpd sudah dibayar / tidak ditemukan"
                ], 200);
            }
            $nopd = $pembayarans->kodeobjek;
            $slug = $request->pajak;
            if ($slug == 'hotel') {
                $kodejenispajakref = '05';
            } else if ($slug == 'restoran') {
                $kodejenispajakref = '06';
            } else if ($slug == 'hiburan') {
                $kodejenispajakref = '07';
            } else if ($slug == 'parkir') {
                $kodejenispajakref = '10';
            }
            return $this->generateKodeBayarSP2D($nopd, $skpd, $carabayar, $kodejenispajakref);
        }
    }


    #=========================SKPD===================================#

    public function generateKodeBayarSP2D($nopd, $nomor_skpd, $carabayars, $kodejenispajakref)
    {
        $userid = auth('api')->user()->userid;

        $dataWp = DB::select("SELECT A.*, (SELECT B.UNITKERJA from TBL_REF_KANTOR B where B.KODEUNIT_SP2D=A.KODEUNIT) UNITKERJA from VW_REF_SP2D A WHERE NOP='$nopd'")[0];
        if (!$dataWp) {
            return response()->json([
                "status" => false,
                "message" => "nop tidak sesuai/ditemukan"
            ], 200);
        }

        // $detailPembayaran = DB::select("SELECT
        // NULL NPWP, a.NAMA_WP NAMA, a.ALAMAT_OP ALAMAT, '".$nomor_skpd."' NOSKPD, b.KD_REKENING, b.KD_SANKSI, b.KD_BUNGA, b.KD_DENDA
        // FROM VW_BILL_SP2D a LEFT JOIN VW_REF_KODE_JENIS b
        // ON a.KDJENIS = b.KD_PAJAK
        // WHERE a.VAKREG = '".$dataWp->vakreg."'")[0];

        $detailPembayaran = DB::select("SELECT * FROM (
            SELECT * FROM VW_REF_SP2D a, VW_BILL_SP2D b WHERE
            STATUS = 'BLM LUNAS' AND
            a.NOP = b.KODEOBJEK
            AND i_skpd = '$nomor_skpd'
            )a, VW_REF_KODE_JENIS b WHERE a.KDKLASIFIKASI = b.KD_PAJAK")[0];

        $vw_bill = DB::select("SELECT * FROM VW_BILL_SP2D WHERE i_skpd='$nomor_skpd'")[0];

        $carabayar = CaraBayar::where('isparent', 1)->get();

        $sequenceNextId = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
        $kodebayar = kodebayar($kodejenispajakref);

        $mbayarpajak = new MBayarPajak;
        $mbayarpajak->bayarpajakid = $sequenceNextId->nextid;
        $mbayarpajak->kodebayar = $kodebayar;
        $mbayarpajak->kode = $nomor_skpd;
        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
        $mbayarpajak->userid = $userid;
        $mbayarpajak->carabayarid = $carabayars;
        $mbayarpajak->status = 0;
        $mbayarpajak->sspd_input = 'WP';

        $result = [
            "status" => false,
            "message" => ["Pembayaran Gagal Disimpan"]
        ];

        if ($mbayarpajak->save()) {
            $dual_d = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
            $dbayarpajak = new DBayarPajak;
            $dbayarpajak->bayarpajakdetilid = $dual_d->nextid;
            $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
            $dbayarpajak->pajakuserid = $userid;
            $jml = $vw_bill->pokok + $vw_bill->bunga + $vw_bill->denda;
            $tahun_skpd = substr($vw_bill->d_skpd, 0, 4);
            $bulan_skpd = substr($vw_bill->d_skpd, 5, 2);
            $dbayarpajak->nilai = $jml;
            $dbayarpajak->thnpajak = $tahun_skpd;
            $dbayarpajak->masapajak = $bulan_skpd;
            $dbayarpajak->tanggal = date('Ymd');
            $dbayarpajak->pokok = $vw_bill->pokok;
            $dbayarpajak->bunga = $vw_bill->bunga;
            $dbayarpajak->denda = $vw_bill->denda;
            $dbayarpajak->sanksi = 0;
            $dbayarpajak->nopd = $nopd;
            $dbayarpajak->npwpd = 0;
            $dbayarpajak->no_skpd = $nomor_skpd;
            $dbayarpajak->kd_rekening = $detailPembayaran->kd_rekening;
            $dbayarpajak->kd_bunga = $detailPembayaran->kd_bunga;
            $dbayarpajak->kd_denda = $detailPembayaran->kd_denda;
            $dbayarpajak->kd_sanksi = $detailPembayaran->kd_sanksi;
            $dbayarpajak->nama_objek = $detailPembayaran->nama_op;
            $dbayarpajak->alamat_objek = $detailPembayaran->alamat_op;

            if ($dbayarpajak->save()) {
                $result = [
                    "status" => true,
                    "message" => "Data Berhasil Disimpan",
                    "data" => [
                        "kode_bayar" => $mbayarpajak->kodebayar
                    ]
                ];
            }
        }

        return response()->json($result, 200);
    }


    public function generateKodeBayarPAT($nopd, $nomor_skpd, $carabayars)
    {
        $userid = auth('api')->user()->userid;

        $dataWp = DB::select("SELECT A.*, (SELECT B.UNITKERJA from TBL_REF_KANTOR B where B.KODEUNIT_PAT=A.UNIT_ID ) UNITKERJA from VW_REF_PAT A WHERE NOPD='$nopd'")[0];

        $detailPembayaran = DB::select("SELECT
        NULL NPWP, a.NAMA_WP NAMA, a.ALAMAT_OP ALAMAT, '" . $nomor_skpd . "' NOSKPD, b.KD_REKENING, b.KD_SANKSI, b.KD_BUNGA, b.KD_DENDA
        FROM VW_REF_PAT a LEFT JOIN VW_REF_KODE_JENIS b
        ON a.KDJENIS = b.KD_PAJAK
        WHERE a.VAKREG = '" . $dataWp->vakreg . "'")[0];
        $vw_bill = DB::select("SELECT jumlah_bayar,tahun_skpd,bulan_skpd FROM VW_BILL_PAT WHERE NOMOR_SKPD='$nomor_skpd'")[0];

        $carabayar = CaraBayar::where('isparent', 1)->get();

        $sequenceNextId = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
        $kodebayar = kodebayar("4");

        $mbayarpajak = new MBayarPajak;
        $mbayarpajak->bayarpajakid = $sequenceNextId->nextid;
        $mbayarpajak->kodebayar = $kodebayar;
        $mbayarpajak->kode = $nomor_skpd;
        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
        $mbayarpajak->userid = $userid;
        $mbayarpajak->carabayarid = $carabayars;
        $mbayarpajak->status = 0;
        $mbayarpajak->sspd_input = 'WP';

        $result = [
            "status" => false,
            "message" => ["Pembayaran Gagal Disimpan"]
        ];

        if ($mbayarpajak->save()) {
            $dual_d = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
            $dbayarpajak = new DBayarPajak;
            $dbayarpajak->bayarpajakdetilid = $dual_d->nextid;
            $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
            $dbayarpajak->pajakuserid = $userid;
            $dbayarpajak->nilai = $vw_bill->jumlah_bayar;
            $dbayarpajak->thnpajak = $vw_bill->tahun_skpd;
            $dbayarpajak->masapajak = $vw_bill->bulan_skpd;
            $dbayarpajak->tanggal = date('Ymd');
            $dbayarpajak->pokok = $vw_bill->jumlah_bayar;
            $dbayarpajak->bunga = 0;
            $dbayarpajak->denda = 0;
            $dbayarpajak->sanksi = 0;
            $dbayarpajak->nopd = $nopd;
            $dbayarpajak->npwpd = 0;
            $dbayarpajak->no_skpd = $nomor_skpd;
            $dbayarpajak->kd_rekening = $detailPembayaran->kd_rekening;
            $dbayarpajak->kd_bunga = $detailPembayaran->kd_bunga;
            $dbayarpajak->kd_denda = $detailPembayaran->kd_denda;
            $dbayarpajak->kd_sanksi = $detailPembayaran->kd_sanksi;
            $dbayarpajak->nama_objek = $detailPembayaran->nama;
            $dbayarpajak->alamat_objek = $detailPembayaran->alamat;
            if ($dbayarpajak->save()) {
                $result = [
                    "status" => true,
                    "message" => "Data Berhasil Disimpan",
                    "data" => [
                        "kode_bayar" => $mbayarpajak->kodebayar
                    ]
                ];
            }
        }

        return response()->json($result, 200);
    }

    public function generateKodeBayarReklame($nopd, $no_skpd, $carabayars)
    {
        $user = auth('api')->user();

        $detailPembayaran = RefReklame::with('kodejenis')->where('nomorpenetapan', $no_skpd)->first();

        $dataWp = RefReklame::where('nomorpenetapan', $no_skpd)->first();

        //--perbaikan denda tlb yang selisih---- 18 Mar 2020
        // $vw_bill = DB::select("SELECT
        // (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)+total_bayar) total_bayar, tambahan_denda, total_pajak FROM VW_BILL_REKLAME WHERE NO_SKPD='$no_skpd'")[0];

        $vw_bill = DB::select("SELECT (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)+total_bayar) total_bayar, tambahan_denda, total_pajak, (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)) bunga_tlb FROM VW_BILL_REKLAME WHERE NO_SKPD='$no_skpd'")[0];

        $carabayar = CaraBayar::where('isparent', 1)->get();

        $kodebayar = kodebayar("8");

        $mbayarpajak = new MBayarPajak;
        $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
        $mbayarpajak->kodebayar = $kodebayar;
        $mbayarpajak->kode = $no_skpd;
        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
        $mbayarpajak->userid = $user->userid;
        $mbayarpajak->carabayarid = $carabayars;
        $mbayarpajak->status = 0;
        $mbayarpajak->sspd_input = 'WP';

        $result = [
            "status" => false,
            "message" => ["Pembayaran Gagal Disimpan"]
        ];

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
                $result = [
                    "status" => true,
                    "message" => "Data Berhasil Disimpan",
                    "data" => [
                        "kode_bayar" => $mbayarpajak->kodebayar
                    ]
                ];
            }
        }

        return response()->json($result, 200);
    }

    #=====================================END SKPD========================================#


    #=========================Setma Non PBBKB========================#
    public function simpan_setoran_masa(Request $request)
    {
        $userid = auth('api')->user()->userid;

        $list = $request->all(['pajak', "nop", "bank", "tahunpajak", "masapajak", "jumlah", "setoran"]);
        $allowedType = ["hotel", "restoran", "hiburan", "parkir", "pbbkb"];
        $rules = [
            "pajak" => ['required', Rule::in($allowedType)],
            'nop' => 'required|max:49',
            'bank' => 'required',
            "tahunpajak" => [
                "required",
                function ($attribute, $value, $fail) {
                    if ($value > date('Y')) {
                        $fail('Tahun pajak tidak boleh lebih dari ' . date('Y') . '.');
                    }
                    if ($value < 1) {
                        $fail('Tahun pajak tidak boleh kurang dari 1.');
                    }
                }
            ],
            "setoran" => 'required|array',
            "masapajak"  => [
                "required",
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->tahunpajak >= date('Y') && $value > date('n')) {
                        $fail('Tahun dan masa pajak tidak valid.');
                    }
                }
            ],
            "jumlah" => 'required|numeric',
        ];
        $messages = [];
        $validator = Validator::make($list, $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 200);
        }

        $slug = $request->pajak;

        if ($slug === "pbbkb") {
            return $this->simpan_setoran_pbbkb($request);
        }
        $title = $slug;
        $jenispajak = strtoupper($slug);
        if ($slug == 'hotel') {
            $kodejenispajakref = '05';
        } else if ($slug == 'restoran') {
            $kodejenispajakref = '06';
        } else if ($slug == 'hiburan') {
            $kodejenispajakref = '07';
        } else if ($slug == 'parkir') {
            $kodejenispajakref = '10';
        } else if ($slug == 'ppj') {
            $kodejenispajakref = '09';
        } else if ($slug == 'pbbkb') {
            $kodejenispajakref = '03';
        }
        $object = ref_sp2d_nop($request->nop);
        $msspd = new MSSPD;
        $msspd->sspdid = sequences('SEQ_SSPD');
        $msspd->pajakuserid = $msspd->sspdid;
        $msspd->masapajak = $request->masapajak;
        $msspd->tahunpajak = $request->tahunpajak;
        $msspd->ipaddress = $request->ip();
        $msspd->noobjekpajak = $request->nop;

        $result = [
            "status" => false,
            "message" => ["Pembayaran Gagal Disimpan"]
        ];
        if ($msspd->save()) {
            $pokok = 0;
            $bunga = 0;
            $denda = 0;
            $sanksi = 0;
            $jenissetoran = jenisSetoran($kodejenispajakref);
            foreach ($jenissetoran as $jenis) {
                $setoran = 'setoran.' . $jenis->jenissetoranid;
                $dsspd = new DSSPD;
                $dsspd->id = sequences('SEQ_SSPD_DETAIL');
                $dsspd->sspdid = $msspd->sspdid;
                $dsspd->jenissetoranid = $jenis->jenissetoranid;
                $dsspd->norekening = $object->kodejenis->kd_rekening;
                $dsspd->jumlah = $request->input($setoran);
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
            $mbayarpajak->kodebayar = kodebayar($kodejenispajakref);
            $mbayarpajak->kode = $msspd->sspdid;
            $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
            $mbayarpajak->userid = $userid;
            $mbayarpajak->carabayarid = $request->bank;
            $mbayarpajak->status = 0;
            $mbayarpajak->sspd_input = 'WP';
            if ($mbayarpajak->save()) {
                $dbayarpajak = new DBayarPajak;
                $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
                $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                $dbayarpajak->pajakuserid = $userid;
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
                    // $this->cetak_kodebayar_pdf($mbayarpajak->kodebayar, $title, $slug);
                    // $pdf = PDF::loadView('wp.global.invoice_pdf', compact('title', 'object', 'mbayarpajak'));
                    $result = [
                        "status" => true,
                        "message" => "Data Berhasil Disimpan",
                        "data" => [
                            "kode_bayar" => $mbayarpajak->kodebayar
                        ]
                    ];
                }
            }
        }

        return response()->json($result, 200);
    }

    #======================================PBBKB FUNCTION======================================#
    private function simpan_setoran_pbbkb(Request $request)
    {
        $userid = auth('api')->user()->userid;

        $jenispajak = self::KODEJENISPAJAKSP2D;
        $title = $jenispajak;
        $slug = $jenispajak;
        $object = ref_sp2d_nop($request->nop);
        $msspd = new MSSPD;
        $msspd->sspdid = sequences('SEQ_SSPD');
        $msspd->pajakuserid = $msspd->sspdid;
        $msspd->masapajak = $request->masapajak;
        $msspd->tahunpajak = $request->tahunpajak;
        $msspd->ipaddress = $request->ip();
        $msspd->noobjekpajak = $request->nop;

        $result = [
            "status" => false,
            "message" => ["Pembayaran Gagal Disimpan"]
        ];
        if ($msspd->save()) {
            $pokok = 0;
            $bunga = 0;
            $denda = 0;
            $sanksi = 0;
            $jenissetoran = jenisSetoran($jenispajak);
            foreach ($jenissetoran as $jenis) {
                $setoran = 'setoran' . $jenis->jenissetoranid;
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
            $mbayarpajak->userid = $userid;
            $mbayarpajak->carabayarid = $request->bank;
            $mbayarpajak->status = 0;
            $mbayarpajak->sspd_input = 'WP';
            if ($mbayarpajak->save()) {
                $dbayarpajak = new DBayarPajak;
                $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
                $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                $dbayarpajak->pajakuserid = $userid;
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
                    // $this->cetak_kodebayar_pdf($mbayarpajak->kodebayar, $title, $slug);
                    // $pdf = PDF::loadView('wp.global.invoice_pdf', compact('title', 'object', 'mbayarpajak'));
                    $result = [
                        "status" => true,
                        "message" => "Data Berhasil Disimpan",
                        "data" => [
                            "kode_bayar" => $mbayarpajak->kodebayar
                        ]
                    ];
                }
            }
        }

        return response()->json($result, 200);
    }
}
