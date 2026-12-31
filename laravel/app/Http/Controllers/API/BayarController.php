<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Model\MBayarPajak;
use App\Model\DBayarPajak;
use App\Model\CaraBayar;
use App\Model\MSSPD;
use App\Model\DSSPD;
use App\Model\BillPBB;
use App\Model\BillSP2D;
use App\Model\RefReklame;
use App\Model\RefReklameObj;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class BayarController extends Controller
{
    /**
     * List Jenis Pajak
     * @type    Jenis Pajak
     * @id      SPPD KDJENISPAJAK
     * @key     Jenis Pajak Id
     */
    private $_listPajak = array(
        // '1' => array(
        //     'type' => 'PKB',
        //     'id' => 1,
        // ),
        // '2' => array(
        //     'type' => 'BBNKB',
        // ),
        '3' => array(
            'name' => 'PBBKB',
            'type' => 'SP2D',
            'id' => '03',
            'koderef' => '03'
        ),
        '4' => array(
            'type' => 'PAT',
        ),
        '5' => array(
            'name' => 'Pajak Hotel',
            'type' => 'SP2D',
            'id' => '04',
            'koderef' => '05',
        ),
        '6' => array(
            'name' => 'Pajak Restoran',
            'type' => 'SP2D',
            'id' => '05',
            'koderef' => '06',
        ),
        '7' => array(
            'name' => 'Pajak Hiburan',
            'type' => 'SP2D',
            'id' => '06',
            'koderef' => '07'

        ),
        '8' => array(
            'type' => 'Reklame',
            'name' => 'Pajak Reklame',
            'id' => '8'
        ),
        '9' => array(
            'name' => 'Pajak Penerangan Jalan',
            'type' => 'SP2D',
            'id' => '08',
            'koderef' => '09'
        ),
        '10' => array(
            'name' => 'Pajak Parkir',
            'type' => 'SP2D',
            'id' => '11',
            'koderef' => '10'
        ),
        // '11' => array(
        //     'type' => 'BPHTB',
        // ),
        // '12' => array(
        //     'name' => 'Pajak Rokok',
        //     'type' => 'Rokok',
        // ),
        '13' => array(
            'type' => 'PBB',
        ),
    );

    public function __construct()
    {
        $this->middleware('auth:api');
    }

    private function _setJenis($slug)
    {
        if ($slug == '5') {
            $this->kodejenispajakref = '05';
        } else if ($slug == '6') {
            $this->kodejenispajakref = '06';
        } else if ($slug == '7') {
            $this->kodejenispajakref = '07';
        } else if ($slug == '10') {
            $this->kodejenispajakref = '10';
        } else if ($slug == '9') {
            $this->kodejenispajakref = '09';
        } else if ($slug == '3') {
            $this->kodejenispajakref = '03';
        }
    }

    public function index(Request $request)
    {
        //validate input
        $caraBayarList = CaraBayar::where('carabayarid', '>', 0)->pluck('carabayarid')->toArray();
        $list = $request->all(['type', 'kode', "nop", "bank"]);
        $allowedType = array_keys($this->_listPajak);
        $rules = [
            'type' => ['required', Rule::in($allowedType)],
            "nop" => "required",
            "kode" => "required",
            "bank" => ["required", Rule::in($caraBayarList)]
        ];
        $messages = [];
        $validator = Validator::make($list, $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 200);
        }

        $id = $list["type"];
        $nop = $list["nop"];
        if (isset($id) && isset($this->_listPajak[$id])) {
            $stringFunction = '_get' . $this->_listPajak[$id]['type'];
            return $this->$stringFunction($request, $id, $this->_listPajak[$id], $nop);
        } else {
            return response()->json(['data' => []]);
        }
    }

    /**
     * Type Pajak PBB
     */
    private function _getPBB($request, $id, $option, $nop)
    {
        $request->all(["type", "nop", "kode", "bank"]);
        $user = auth('api')->user();
        $nik_npwp_nokehakiman = $user->nik_npwp_nokehakiman;

        //check if this nop is current user nop
        // $query = "SELECT count(*) as jumlah FROM VW_REF_PBB WHERE NO_KTP='$user->nik_npwp_nokehakiman' and nop like ?";
        // $object = DB::selectOne($query, ["%" . $nop . "%"]);

        // // if not show 404 page
        // if ($object->jumlah == 0) {
        //     abort(404);
        // }

        $tahun_pajak = $request->kode;
        $userid = $user->userid;

        $detailPembayaran = DB::select("SELECT
        b.KD_REKENING, b.KD_SANKSI, b.KD_BUNGA, b.KD_DENDA, NULL NOSKPD,
        a.NM_WP NAMA, JALAN_OP || ' ' || BLOK_KAV_NO_OP ALAMAT
        FROM VW_REF_PBB a LEFT JOIN VW_REF_KODE_JENIS b
        ON a.KDJENIS = b.KD_PAJAK
        WHERE a.NOP = '" . $nop . "'")[0];

        $dataWp = BillPBB::where('nop', $nop)->where('thn_pajak_sppt', $tahun_pajak)->firstOrFail(); //should be $user

        $vw_bill = DB::select("SELECT
        JML_TAGIHAN POKOK, PIUTANG_BUNGA BUNGA, PIUTANG_SANKSI SANKSI, PIUTANG_DENDA DENDA, JML_BAYAR TOTAL FROM VW_BILL_PBB
        WHERE NOP = '" . $nop . "' AND THN_PAJAK_SPPT = '" . $tahun_pajak . "'")[0];

        $sequenceNextId = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
        $kodebayar = kodebayar("14");

        $mbayarpajak = new MBayarPajak;
        $mbayarpajak->bayarpajakid = $sequenceNextId->nextid;
        $mbayarpajak->kodebayar = $kodebayar;
        $mbayarpajak->kode = $dataWp->nop . $dataWp->thn_pajak_sppt;
        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
        $mbayarpajak->userid = $userid;
        $mbayarpajak->carabayarid = $request->bank;
        $mbayarpajak->status = 0;
        $mbayarpajak->sspd_input = 'WP';

        $result = [
            "status" => false,
            "message" => "Gagal Disimpan"
        ];

        if ($mbayarpajak->save()) {
            $dual_d = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
            $dbayarpajak = new DBayarPajak;
            $dbayarpajak->bayarpajakdetilid = $dual_d->nextid;
            $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
            $dbayarpajak->pajakuserid = $userid;
            $dbayarpajak->nilai = $vw_bill->total;
            $dbayarpajak->thnpajak = $dataWp->thn_pajak_sppt;
            $dbayarpajak->masapajak = 0;
            $dbayarpajak->tanggal = date('Ymd');
            $dbayarpajak->pokok = $vw_bill->pokok;
            $dbayarpajak->bunga = $vw_bill->bunga;
            $dbayarpajak->denda = $vw_bill->denda;
            $dbayarpajak->sanksi = $vw_bill->sanksi;
            $dbayarpajak->nopd = $nop;
            $dbayarpajak->npwpd = $nik_npwp_nokehakiman;
            $dbayarpajak->no_skpd = 0;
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

    /**
     * Type Pajak SP2D
     */
    private function _getSP2D($request, $id, $option, $nop)
    {
        $request->all(["type", "nop", "kode", "bank"]);
        $kode = $request->kode;
        $object = ref_sp2d($nop);
        $bill_sp2d = bill_sp2d($nop, $kode);
        if (checkmpajak($kode)) {
            return response()->json([
                "status" => false,
                "message" => "Data tidak ditemukan."
            ], 200);
        }

        $user = auth('api')->user();
        $mbayarpajak = new MBayarPajak;
        $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
        $mbayarpajak->kodebayar = kodebayar($option["koderef"]);
        $mbayarpajak->kode = $kode;
        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
        $mbayarpajak->userid = $user->userid;
        $mbayarpajak->carabayarid = $request->bank;
        $mbayarpajak->status = 0;
        $mbayarpajak->sspd_input = 'WP';

        $result = [
            "status" => false,
            "message" => "Gagal Disimpan"
        ];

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

    /**
     * Type Pajak PAT Pajak
     */
    private function _getPAT($request, $id, $option, $nop)
    {
        $user = auth('api')->user();
        $nomor_skpd = $request->kode;
        $userid = $user->userid;
        $nopd = $nop;

        //Check if current nop is user nop
        $query = "SELECT COUNT(*) as jumlah FROM VW_REF_PAT WHERE (NO_KTP='$user->nik_npwp_nokehakiman' OR NPWP_PUSAT='$user->nik_npwp_nokehakiman') and NOPD like ?";
        $object = DB::selectOne($query, ['%' . $nop . '%']);
        if ($object->jumlah < 1) {
            abort(404);
        }

        $dataWp = DB::select("SELECT A.*, (SELECT B.UNITKERJA from TBL_REF_KANTOR B where B.KODEUNIT_PAT=A.UNIT_ID ) UNITKERJA from VW_REF_PAT A WHERE NOPD='$nopd'")[0];

        $detailPembayaran = DB::select("SELECT
        NULL NPWP, a.NAMA_WP NAMA, a.ALAMAT_OP ALAMAT, '" . $nomor_skpd . "' NOSKPD, b.KD_REKENING, b.KD_SANKSI, b.KD_BUNGA, b.KD_DENDA
        FROM VW_REF_PAT a LEFT JOIN VW_REF_KODE_JENIS b
        ON a.KDJENIS = b.KD_PAJAK
        WHERE a.VAKREG = '" . $dataWp->vakreg . "'")[0];

        $vw_bill = DB::select("SELECT npwpd, nomor_skpd, jumlah_bayar,tahun_skpd,bulan_skpd FROM VW_BILL_PAT WHERE NOMOR_SKPD='$nomor_skpd'")[0];

        $sequenceNextId = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
        $kodebayar = kodebayar("4");

        $mbayarpajak = new MBayarPajak;
        $mbayarpajak->bayarpajakid = $sequenceNextId->nextid;
        $mbayarpajak->kodebayar = $kodebayar;
        $mbayarpajak->kode = $nomor_skpd;
        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
        $mbayarpajak->userid = $userid;
        $mbayarpajak->carabayarid = $request->bank;
        $mbayarpajak->status = 0;
        $mbayarpajak->sspd_input = 'WP';

        $result = [
            "status" => false,
            "message" => "Gagal Disimpan"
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
            $dbayarpajak->npwpd = $vw_bill->npwpd;
            $dbayarpajak->no_skpd = $vw_bill->nomor_skpd;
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

    /**
     * Type Pajak Reklame
     */
    private function _getReklame($request, $id, $option, $nopd)
    {
        $no_skpd = $request->kode;
        $user = auth('api')->user();

        //check if nop is current user nop
        $object = RefReklameObj::select('*')
            ->whereRaw("(NO_KTP='$user->nik_npwp_nokehakiman' OR NPWP_PUSAT='$user->nik_npwp_nokehakiman') and nopd = ?")
            ->setBindings([$nopd]);
        if ($object->count() < 1) {
            abort(404);
        }

        $detailPembayaran = RefReklame::with('kodejenis')->where('nomorpenetapan', $no_skpd)->first();

        $dataWp = RefReklame::where('nomorpenetapan', $no_skpd)->first();

        //--perbaikan denda tlb yang selisih---- 18 Mar 2020
        // $vw_bill = DB::select("SELECT
        // (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)+total_bayar) total_bayar, tambahan_denda, total_pajak FROM VW_BILL_REKLAME WHERE NO_SKPD='$no_skpd'")[0];

        $vw_bill = DB::selectOne("SELECT (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)+total_bayar) total_bayar, tambahan_denda, total_pajak, (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)) bunga_tlb FROM VW_BILL_REKLAME WHERE NO_SKPD='$no_skpd'");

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

        $result = [
            "status" => false,
            "message" => "Gagal Disimpan"
        ];

        if ($vw_bill && $mbayarpajak->save()) {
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


    /** Bayar Setoran Masa */
    public function simpan_setoran_masa(Request $request)
    {
        $caraBayarList = CaraBayar::where('carabayarid', '>', 0)->pluck('carabayarid')->toArray();
        $rules = [
            'type' => ['required', Rule::in(["5", "6", "10", "7"])],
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
            "masapajak"  => [
                "required",
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->tahunpajak >= date('Y') && $value > date('n')) {
                        $fail('Tahun dan masa pajak tidak valid.');
                    }
                }
            ],
            "nop" => ["required"],
            "jumlah" => ["required", "min:1", "numeric"],
            "pokok" => "required|min:1:numeric",
            "denda" => "nullable:numeric",
            "kenaikan" => "nullable:numeric",
            "bunga" => "nullable:numeric",
            "bank" => ["required", Rule::in($caraBayarList)]
        ];
        $messages = [];
        $validator = Validator::make($request->all(['type', 'tahunpajak', 'masapajak', 'pokok', 'denda', 'kenaikan', 'bunga', "jumlah", "nop", "bank"]), $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 200);
        }

        $this->_setJenis($request->type);

        $user = auth('api')->user();
        $object = ref_sp2d($request->nop);
        $msspd = new MSSPD;
        $msspd->sspdid = sequences('SEQ_SSPD');
        $msspd->pajakuserid = $msspd->sspdid;
        $msspd->masapajak = $request->masapajak;
        $msspd->tahunpajak = $request->tahunpajak;
        $msspd->ipaddress = $request->ip();
        $msspd->noobjekpajak = $request->nop;

        $result = [
            "status" => false,
            "message" => "Gagal Disimpan"
        ];
        if ($msspd->save()) {
            $pokok = 0;
            $bunga = 0;
            $denda = 0;
            $sanksi = 0;
            $jenissetoran = jenisSetoran($this->kodejenispajakref);
            foreach ($jenissetoran as $jenis) {
                $jumlah = 0;
                if ($jenis->jenissetoran == 'pokok') {
                    $jumlah += $request->pokok;
                    $pokok += $jumlah;
                }
                if ($jenis->jenissetoran == 'bunga') {
                    $jumlah += $request->bunga;
                    $bunga += $jumlah;
                }
                if ($jenis->jenissetoran == 'denda') {
                    $jumlah += $request->denda;
                    $denda += $jumlah;
                }
                if ($jenis->jenissetoran == 'sanksi') {
                    $jumlah += $request->kenaikan;
                    $sanksi += $jumlah;
                }
                $dsspd = new DSSPD;
                $dsspd->id = sequences('SEQ_SSPD_DETAIL');
                $dsspd->sspdid = $msspd->sspdid;
                $dsspd->jenissetoranid = $jenis->jenissetoranid;
                $dsspd->norekening = $object->kodejenis->kd_rekening;
                $dsspd->jumlah = $jumlah;
                $dsspd->save();
            }

            $mbayarpajak = new MBayarPajak;
            $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
            $mbayarpajak->kodebayar = kodebayar($this->kodejenispajakref);
            $mbayarpajak->kode = $msspd->sspdid;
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

    function skpd(Request $request)
    {
        $rules = [
            'skpd' => 'required|max:49',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 200);
        }

        $pembayarans = BillSP2D::where('i_skpd', $request->skpd)
            ->where('status', 'BLM LUNAS')
            ->first();

        $result = [
            "status" => false,
            "message" => "SKPD/STPD tidak sesuai/ditemukan",
        ];

        if ($pembayarans) {
            $result = [
                "status" => true,
                "message" => "SKPD/STPD ditemukan",
            ];
        }

        return response()->json($result, 200);
    }

    function bayarskpd(Request $request)
    {
        $caraBayarList = CaraBayar::where('carabayarid', '>', 0)->pluck('carabayarid')->toArray();
        $rules = [
            'skpd' => 'required|max:49',
            'pajak' => 'required',
            "bank" => ["required", Rule::in($caraBayarList)]
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 200);
        }

        $carabayar = $request->bank;
        $skpd = $request->skpd;

        $pembayarans = BillSP2D::where('i_skpd', $skpd)
            ->where('status', 'BLM LUNAS')
            ->first();

        $result = [
            "status" => false,
            "message" => "SKPD/STPD tidak sesuai/ditemukan",
        ];

        if ($pembayarans) {
            $nopd = $pembayarans->kodeobjek;
            $slug = $request->pajak;
            $this->_setJenis($slug);

            $kodebayar = $this->_generateKodeBayarSP2D($nopd, $skpd, $carabayar, $this->kodejenispajakref);
            if ($kodebayar !== false) {
                $result = [
                    "status" => true,
                    "message" => "Bayar SKPD/STPD berhasil",
                    "data" => [
                        "kode_bayar" => $kodebayar,
                    ]
                ];
            }
        }

        return response()->json($result, 200);
    }

    private function _generateKodeBayarSP2D($nopd, $nomor_skpd, $carabayars, $kodejenispajakref)
    {

        $userid = auth('api')->user()->userid;

        $dataWp = DB::selectOne("SELECT A.*, (SELECT B.UNITKERJA from TBL_REF_KANTOR B where B.KODEUNIT_SP2D=A.KODEUNIT) UNITKERJA from VW_REF_SP2D A WHERE NOP='$nopd'");
        if (!$dataWp) {
            return false;
        }

        // $detailPembayaran = DB::select("SELECT
        // NULL NPWP, a.NAMA_WP NAMA, a.ALAMAT_OP ALAMAT, '".$nomor_skpd."' NOSKPD, b.KD_REKENING, b.KD_SANKSI, b.KD_BUNGA, b.KD_DENDA
        // FROM VW_BILL_SP2D a LEFT JOIN VW_REF_KODE_JENIS b
        // ON a.KDJENIS = b.KD_PAJAK
        // WHERE a.VAKREG = '".$dataWp->vakreg."'")[0];

        $detailPembayaran = DB::selectOne("SELECT * FROM (
            SELECT * FROM VW_REF_SP2D a, VW_BILL_SP2D b WHERE
            STATUS = 'BLM LUNAS' AND
            a.NOP = b.KODEOBJEK
            AND i_skpd = '$nomor_skpd'
            )a, VW_REF_KODE_JENIS b WHERE a.KDKLASIFIKASI = b.KD_PAJAK");

        $vw_bill = DB::selectOne("SELECT * FROM VW_BILL_SP2D WHERE i_skpd='$nomor_skpd'");

        $sequenceNextId = DB::selectOne('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL');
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
                return $kodebayar;
            }
        }

        return false;
    }
}
