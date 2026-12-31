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
use App\Model\BillSp2dNtpd;
use App\Model\BillSP2D;
use App\Model\BillPBB;
use App\Model\RefReklame;
use App\Model\BillReklame;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Auth, PDF;

class BuktiBayarController extends Controller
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
        $list = $request->all(['jenispajakId', 'kode', "nop", "jenissetoran"]);

        $id = $list["jenispajakId"];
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
        $tahun_sppt = $request->input('kode');
        $jenissetoran = $request->input('nop');
        $kode = $nop . $tahun_sppt;
        $dataWp = BillPBB::where("kode", $kode)->where('nop', $nop)->firstOrFail();

        if (!$dataWp) {
            abort(404);
        }

        // $buktibayar = DB::select("SELECT
        // (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(TGL_JATUH_TEMPO_PEMBAYARAN),'DDMMYYYY') ,JML_BAYAR)+JML_BAYAR) POKOK FROM VW_BILL_PBB
        // WHERE NOP = '" . $nop . "' AND KODE='".$kode."'")[0];
        $buktibayar = DB::selectOne("SELECT
        PIUTANG_POKOK POKOK, PIUTANG_BUNGA BUNGA, PIUTANG_SANKSI SANKSI, PIUTANG_DENDA DENDA, JML_BAYAR TOTAL FROM VW_BILL_PBB
        WHERE NOP = '" . $nop . "' AND KODE='" . $kode . "'");
        // dd($dataWp,$buktibayar);
        $pdf = PDF::loadView('wp.pbb.bukti_pembayaran', compact('dataWp', 'buktibayar'));
        return $pdf->stream('bukti_pembayaran.pdf');
    }

    /**
     * Type Pajak SP2D
     */
    private function _getSP2D(Request $request, $id, $option, $nop)
    {
        $kode = $request->input('kode');
        $jenissetoran = $request->input('jenis');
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

    /**
     * Type Pajak PAT Pajak
     */
    private function _getPAT($request, $id, $option, $nop)
    {
        $nomor_skpd = $request->input('kode');
        $nopd = $request->input('nop');

        $dataWp = DB::select("SELECT A.*, (SELECT B.UNITKERJA from TBL_REF_KANTOR B where B.KODEUNIT_PAT=A.UNIT_ID ) UNITKERJA from VW_REF_PAT A WHERE NOPD='$nopd'")[0];
        $buktibayar = DB::select("SELECT jumlah_bayar,tahun_skpd,bulan_skpd FROM VW_BILL_PAT WHERE NOMOR_SKPD='$nomor_skpd'")[0];
        // dd($dataWp,$buktibayar);
        $pdf = PDF::loadView('wp.pat.bukti_pembayaran', compact('dataWp', 'buktibayar', 'nomor_skpd'));
        return $pdf->stream('bukti_pembayaran.pdf');
    }

    /**
     * Type Pajak Reklame
     */
    private function _getReklame($request, $id, $option, $nopd)
    {
        $nomor_skpd = $request->input('kode');
        $dataWp = RefReklame::where('nomorpenetapan', $nomor_skpd)->first();
        $dataBill = BillReklame::where('no_skpd', $dataWp->nomorpenetapan)->get();
        $buktibayar = DB::select("SELECT
        bayar as total_bayar, pemilik, alamat_pemilik FROM VW_BILL_REKLAME WHERE NO_SKPD='$nomor_skpd'")[0];
        $pdf = PDF::loadView('wp.reklame.bukti_pembayaran', compact('dataWp', 'buktibayar', 'dataBill'));

        return $pdf->stream('bukti_pembayaran.pdf');
    }
}
