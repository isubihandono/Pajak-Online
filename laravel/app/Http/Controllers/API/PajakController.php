<?php

namespace App\Http\Controllers\API;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\RefSP2D;
use App\Model\RefReklameObj;
use App\Model\BPHTB;
use App\Model\JenisPajak;
use App\Model\MobileLogSPPT;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class PajakController extends Controller
{

    /**
     * List Jenis Pajak
     * @type    Jenis Pajak
     * @id      SPPD KDJENISPAJAK
     * @key     Jenis Pajak Id
     */
    private $_listPajak = array(
        '1' => array(
            'type' => 'PKB',
            'id' => 1,
        ),
        // '2' => array(
        //     'type' => 'BBNKB',
        // ),
        '3' => array(
            'name' => 'PBBKB',
            'type' => 'SP2D',
            'id' => '03',
        ),
        '4' => array(
            'type' => 'PAT',
        ),
        '5' => array(
            'name' => 'Pajak Hotel',
            'type' => 'SP2D',
            'id' => '04',
        ),
        '6' => array(
            'name' => 'Pajak Restoran',
            'type' => 'SP2D',
            'id' => '05'
        ),
        '7' => array(
            'name' => 'Pajak Hiburan',
            'type' => 'SP2D',
            'id' => '06'
        ),
        '8' => array(
            'type' => 'Reklame',
            'name' => 'Pajak Reklame',
            'id' => '8'
        ),
        '9' => array(
            'name' => 'Pajak Penerangan Jalan',
            'type' => 'SP2D',
            'id' => '08'
        ),
        '10' => array(
            'name' => 'Pajak Parkir',
            'type' => 'SP2D',
            'id' => '11'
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

    /** */
    private function _getPKBNIK($nik_npwp_nokehakiman)
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "http://10.15.90.192:3110/getPKBNIK/?NIKNPWP=$nik_npwp_nokehakiman",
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

        $filtered = array_filter($objects, function ($var) {
            return (isset($var['STATUS_BLOKIR']) && $var['STATUS_BLOKIR'] == 'TIDAK DIBLOKIR');
        });
        return $filtered;
    }

    /**
     * Get List Pajak Based On Jenis Pajak
     */
    public function index(Request $request)
    {
        $list = $request->all(["jenispajakId", "nopd_like"]);

        $id = $list["jenispajakId"];
        $nop = $list["nopd_like"];
        if (isset($id) && isset($this->_listPajak[$id])) {
            $stringFunction = '_get' . $this->_listPajak[$id]['type'];
            $objects = $this->$stringFunction($request, $id, $this->_listPajak[$id], $nop);

            return response()->json(['data' => $objects]);
        } else {
            return abort('404');
        }
    }

    /**
     * Type Pajak PBB
     */
    private function _getPBB(Request $request, $id, $option, $nop)
    {
        $user = auth('api')->user();
        $title = 'Pajak Bumi dan Bangunan';

        $filterUser = $request->input("user", 1);
        if ($filterUser == 1) {
            $query = "SELECT * FROM VW_REF_PBB WHERE NO_KTP='$user->nik_npwp_nokehakiman' and nop like ?";
            $objects = DB::select($query, ["%" . $nop . "%"]);
        } else {
            $query = "SELECT * FROM VW_REF_PBB WHERE nop = ?";
            $objects = DB::select($query, [$nop]);
        }

        $log = $request->input("log", 0);
        if ($log == 1) {
            $log = new MobileLogSPPT();
            $log->TANGGALCARI = date('Y-m-d H:i:s');
            $log->NOP = $nop;
            $log->NIKNPWP = $user->nik_npwp_nokehakiman;
            $log->save();
        }

        $result = [];
        foreach ($objects as $key => $value) {
            $result[$key]['jenispajakId'] = $id;
            $result[$key]['jenispajakName'] = $title;
            $result[$key]['nopd'] = $value->nop;
            $result[$key]['nama_wp'] = $value->nm_wp;
            $result[$key]['nik'] = trim($value->no_ktp);
            $result[$key]['npwp'] = trim($value->npwp);
            $result[$key]['alamat_op'] = $value->jalan_op;
            $result[$key]['blok_op'] = $value->blok_kav_no_op;
            $result[$key]['rt_op'] = $value->rt_op;
            $result[$key]['rw_op'] = $value->rw_op;
            $result[$key]['kota_op'] = $value->kota_op;
            $result[$key]['kecamatan_op'] = $value->kecamatan_op;
            $result[$key]['kelurahan_op'] = $value->kelurahan_op;
            $result[$key]['luas_tanah'] = $value->total_luas_bumi;
            $result[$key]['luas_bng'] = $value->total_luas_bng;
            $result[$key]['luas_bumibersama'] = '-';
            $result[$key]['luas_bangunanbersama'] = '-';
        }

        return $result;
    }

    /**
     * Type Pajak SP2D
     */
    private function _getSP2D(Request $request, $id, $option, $nop)
    {
        $user = auth('api')->user();
        $jenisid = $option['id'];
        $query = RefSP2D::with('kantor')->where('kdjenispajak', $jenisid);
        if ($nop != null) {
            $query->where('nop', 'like', '%' . $nop . '%');
        }

        $duedate = false;
        if (date('d') > 15) {
            $workDay = checkHolidayDate(date('15mY'));
            if (date('Y-m-d') > $workDay) {
                $duedate = true;
            }
        }
        $query->where('no_ktp', $user->nik_npwp_nokehakiman);
        $objects = $query->get();

        $result = [];
        foreach ($objects as $key => $value) {
            $result[$key]['jenispajakId'] = $id;
            $result[$key]['jenispajakName'] = $value->jenis_pajak;
            $result[$key]['nopd'] = $value->nop;
            $result[$key]['nama_wp'] = trim($value->nama_wp);
            $result[$key]['nama_op'] = trim($value->nama_op);
            $result[$key]['nik'] = trim($value->no_ktp);
            $result[$key]['npwp'] = $value->npwp;
            $result[$key]['alamat_op'] = $value->alamat_op;
            $result[$key]['alamat_wp'] = $value->alamat_wp;
            $result[$key]['rt_wp'] = $value->rt_wp;
            $result[$key]['rw_wp'] = $value->rw_wp;
            $result[$key]['kodepos_wp'] = $value->kodepos_wp;
            $result[$key]['klasifikasi'] = $value->klasifikasi;
            $result[$key]['unit'] = $value->kantor->unitkerja;
            $result[$key]['due_date'] = $duedate;
        }

        return $result;
    }

    /**
     * Type Pajak PAT Pajak
     */
    private function _getPAT(Request $request, $id, $option, $nop)
    {
        $user = auth('api')->user();
        $title = 'Pajak Air Tanah';
        $query = "SELECT A.*, (SELECT B.UNITKERJA from TBL_REF_KANTOR B where B.KODEUNIT_PAT=A.UNIT_ID ) UNITKERJA FROM VW_REF_PAT A WHERE (A.NO_KTP='$user->nik_npwp_nokehakiman' OR A.NPWP_PUSAT='$user->nik_npwp_nokehakiman') and A.NOPD like ?";
        $objects = DB::select($query, ['%' . $nop . '%']);

        $result = [];
        foreach ($objects as $key => $value) {
            $result[$key]['jenispajakId'] = $id;
            $result[$key]['jenispajakName'] = $title;
            $result[$key]['nopd'] = $value->nopd;
            $result[$key]['nama_wp'] = trim($value->nama_wp);
            $result[$key]['nik'] = trim($value->no_ktp);
            $result[$key]['npwp'] = $value->npwpd;
            $result[$key]['alamat_op'] = $value->alamat_op;
            $result[$key]['vakreg'] = $value->vakreg;
            $result[$key]['luah'] = $value->luah;
            $result[$key]['unit'] = $value->unitkerja;
        }

        return $result;
    }

    /**
     * Type Pajak Reklame
     */
    private function _getReklame(Request $request, $id, $option, $nop)
    {
        $user = auth('api')->user();
        $title = "Pajak Reklame";
        $objects = RefReklameObj::select('*')->with('kantor')
            ->whereRaw("(NO_KTP='$user->nik_npwp_nokehakiman' OR NPWP_PUSAT='$user->nik_npwp_nokehakiman') and nopd like ?")
            ->setBindings(['%' . $nop . '%'])
            ->get();

        $result = [];
        foreach ($objects as $key => $value) {
            $result[$key]['jenispajakId'] = $id;
            $result[$key]['jenispajakName'] = $title;
            $result[$key]['nopd'] = $value->nopd;
            $result[$key]['nama_wp'] = trim($value->pemilik);
            $result[$key]['nik'] = trim($value->no_ktp);
            $result[$key]['npwp'] = $value->npwpd;
            $result[$key]['alamat_op'] = $value->alamat_pemilik;
            $result[$key]['teks_reklame'] = $value->teks;
            $result[$key]['alamat_pasang'] = $value->alamat_pasang;
            $result[$key]['luas'] = $value->luas;
            $result[$key]['jenis'] = $value->jenis;
            $result[$key]['kewenangan'] = $value->unit_kewenangan;
            $result[$key]['deskripsi'] = $value->desc_streklame;
            $result[$key]['unit'] = $value->kantor->unitkerja;
        }

        return $result;
    }

    /**
     * Type Pajak PKB
     */
    private function _getPKB(Request $request, $id, $option, $nop)
    {
        $user = auth('api')->user();
        $title = 'Pajak Kendaraan Bermotor';
        $ws = $this->_getPKBNIK($user->nik_npwp_nokehakiman);

        $listKendaraan = [];
        foreach ($ws as $kendaraan) {
            $nopol = substr(str_replace(" ", "", $kendaraan["NOPD"]), 1);
            $listKendaraan[$nopol] = $kendaraan;
        }

        $nop = substr(str_replace(" ", "", $nop), 1);
        $stringListKendaraan = implode("','", array_keys($listKendaraan));
        $query = "select * from vw_ref_pkb where nopol in ('$stringListKendaraan') and nopol like ?";
        $objects = (array) DB::select($query, ['%' . $nop . '%']);

        $result = [];
        foreach ($objects as $key => $value) {
            $result[$key]['jenispajakId'] = $id;
            $result[$key]['jenispajakName'] = $title;
            $result[$key]['nama_wp'] = $value->nama;
            $result[$key]['nik'] = $value->noktp;
            $result[$key]['npwp'] = '-';
            $result[$key]['alamat_op'] = $value->alamat;
            $result[$key]['tahun_buat'] = $value->thbuat;
            $result[$key]['merk'] = trim($value->merek);
            $result[$key]['type'] = trim($value->type);
            $result[$key]['cc'] = $value->cc;
            if ($listKendaraan[$value->nopol]) {
                $result[$key]['nopd'] = $listKendaraan[$value->nopol]['NOPD'];
                $result[$key]['kepemilikan_ke'] = $listKendaraan[$value->nopol]['KEPEMILIKAN_KE'];
                $result[$key]['nilai_jual'] = "Rp. " . fnumber($listKendaraan[$value->nopol]['NILAI_JUAL']);
                $result[$key]['masa_pajak'] = fdate($listKendaraan[$value->nopol]['MASA_PAJAK']);
                $result[$key]['status_blokir'] = $listKendaraan[$value->nopol]['STATUS_BLOKIR'];
                $result[$key]['status_bdu'] = $listKendaraan[$value->nopol]['STATUS_BDU'];
            }
        }

        return $result;
    }

    /**
     * Type Pajak BPHTB
     */
    private function _getBPHTB(Request $request, $id, $option)
    {
        $user = auth('api')->user();
        $title = 'BPHTB';
        $objects = BPHTB::where(DB::raw("TRIM(sspd_input)"), 'WP')->where('userid', $user->userid)->orderBy('tgl_rekam', 'DESC')->get();

        $result = [];
        foreach ($objects as $key => $value) {
            $result[$key]['jenispajakId'] = $id;
            $result[$key]['jenispajakName'] = $title;
            $result[$key]['nopd'] = $value->nop;
            $result[$key]['nama_wp'] = trim($value->namawp);
            $result[$key]['nik'] = trim($value->nikwp);
            $result[$key]['npwp'] = trim($value->npwpwp);
            $result[$key]['alamat_op'] = $value->alamatop;
        }

        return $result;
    }

    function gethistory(Request $request)
    {
        $rules = [
            'nopd' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 200);
        }
        $nopd = $request->nopd;
        $user = auth('api')->user();
        $object = RefReklameObj::select('nopd', 'luas', 'alamat_pasang', 'teks', 'pemilik', 'jenis', 'desc_streklame', 'unit_kewenangan')
            ->with('kantor')
            ->whereRaw("(NO_KTP='$user->nik_npwp_nokehakiman' OR NPWP_PUSAT='$user->nik_npwp_nokehakiman')")
            ->where('nopd', $nopd)
            ->first();


        $result = [
            "status" => false,
            "message" => "Data tidak ditemukan",
            "data" => []
        ];

        if ($object) {
            $objectHistori = DB::select("SELECT A.*,
                (SELECT B.UNITKERJA FROM  TBL_REF_KANTOR B WHERE B.UNIT_KEWENANGAN_REKLAME=A.UNIT_KEWENANGAN ) UNITKERJA,
                (SELECT NAMAJENIS FROM  TBL_REF_KODE_JENIS_REKLAME C WHERE C.KDJNS=A.KDJENIS ) NAMAJENIS
                FROM VW_REF_REKLAME A WHERE A.nopd='$nopd'");

            $data = [];
            foreach ($objectHistori as $key => $obj) {
                $data[$key]["alamatpasang"] = $obj->alamat_pasang;
                $data[$key]["alamatpemilik"] = $obj->alamat_pemilik;
                $data[$key]["desc_streklame"] = $obj->desc_streklame;
                $data[$key]["kdjenis"] = $obj->kdjenis;
                $data[$key]["keterangan"] = $obj->keterangan;
                $data[$key]["kodedaftar"] = $obj->kodedaftar;
                $data[$key]["luas"] = $obj->luas;
                $data[$key]["muka"] = $obj->muka;
                $data[$key]["namajenis"] = $obj->namajenis;
                $data[$key]["noktp"] = $obj->no_ktp;
                $data[$key]["nomorpenetapan"] = $obj->nomorpenetapan;
                $data[$key]["nopd"] = $obj->nopd;
                $data[$key]["nopol"] = $obj->nopol;
                $data[$key]["npwppusat"] = $obj->npwp_pusat;
                $data[$key]["npwpd"] = $obj->npwpd;
                $data[$key]["pasangakhir"] =  fdate($obj->pasang_akhir);
                $data[$key]["pasangawal"] =  fdate($obj->pasang_awal);
                $data[$key]["pemilik"] = $obj->pemilik;
                $data[$key]["teks"] = $obj->teks;
                $data[$key]["tglterbit"] = $obj->tglterbit;
                $data[$key]["total_pajak"] = $obj->total_pajak;
                $data[$key]["unit_kewenangan"] = $obj->unit_kewenangan;
                $data[$key]["unitkerja"] = $obj->unitkerja;
            }

            $result = [
                "status" => true,
                "data" => $data,
            ];
        }

        return response()->json($result);
    }
}
