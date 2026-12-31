<?php

namespace App\Http\Controllers\API;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Model\MobileBillSPPT;
use App\Model\MobileInfoSPPT;

class InfoSpptController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /**
     * Get List Pajak Based On Jenis Pajak
     */
    public function index(Request $request)
    {
        $list = $request->all(["nop", "_start", "_limit"]);
        $nop = $list['nop'];

        $rules = [
            "nop" => "required",
            "_start" => "nullable|numeric",
            "_limit" => "nullable|numeric",
        ];
        $messages = [];
        $validator = Validator::make($list, $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->messages()
            ], 200);
        }

        $user = auth('api')->user();

        $query = MobileBillSPPT::where('NOP', $nop);
        $totalBill = $query->count();

        $limit = $request->input('_limit', '10');
        $start = $request->input('_start', '0');

        $order = 'thn_pajak_sppt';
        $dir = 'desc';

        $objects = $query
            ->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir)
            ->get();

        $result = [];
        foreach ($objects as $key => $pembayaran) {
            $nestedData = [];
            $nestedData['id'] = "$pembayaran->no_ketetapan";
            $nestedData['jenispajakId'] = 13;
            $nestedData['jenis'] = "ketetapan";
            $nestedData['kode'] = $pembayaran->thn_pajak_sppt;
            $nestedData['kodebayar'] = $pembayaran->kodebayar;
            $nestedData['nop'] = $pembayaran->nop;
            $nestedData['tahun'] = $pembayaran->thn_pajak_sppt;
            $nestedData['jumlah'] = (string) $pembayaran->jml_tagihan;
            $nestedData['status'] = $pembayaran->status_billing;
            $nestedData['ntpd'] = "";
            $result[] = $nestedData;
        }

        return response()->json([
            "data" => $result
        ])->withHeaders([
            'x-total-count' => intval($totalBill),
            'x-total-filtered' => intval($totalBill),
        ]);
    }

    /**
     * Get List Pajak Based On Jenis Pajak
     */
    public function detail(Request $request)
    {
        $list = $request->all(["nop", "tahun_pajak"]);
        $nop = $list['nop'];
        $tahun_pajak = $list['tahun_pajak'];

        $rules = [
            "nop" => "required",
            "tahun_pajak" => "required|numeric",
        ];
        $messages = [];
        $validator = Validator::make($list, $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->messages()
            ], 200);
        }

        $user = auth('api')->user();

        $no_ketetapan = $nop . $tahun_pajak;

        // $object = MobileInfoSPPT::where('NO_KETETAPAN', $no_ketetapan)->firstOrFail();
        $object = MobileInfoSPPT::where('KD_PROPINSI||KD_DATI2||KD_KECAMATAN||KD_KELURAHAN||KD_BLOK||NO_URUT||KD_JNS_OP||THN_PAJAK_SPPT', $no_ketetapan)->firstOrFail();

        $result = [
            "nop" => $nop,
            "tahun_pajak" => $tahun_pajak,
            "no_ketetapan" => $no_ketetapan,
            "luas_bumi" => (string) (int) $object->luas_bumi_sppt,
            "luas_bng" => (string) (int) $object->luas_bng_sppt,
            "njop_bumi" => (string) (int) $object->njop_bumi_sppt,
            "njop_bng" => (string) (int) $object->njop_bng_sppt,
            "luas_bumi_beban" => (string) (int) $object->luas_bumi_beban_sppt,
            "luas_bng_beban" => (string) (int) $object->luas_bng_beban,
            "njop_bumi_beban" => (string) (int) $object->njop_bumi_beban,
            "njop_bng_beban" => (string) (int) $object->njop_bng_beban_sppt,
            "njop" => (string) (int) $object->njop_sppt,
            "njoptkp" => (string) (int) $object->njoptkp_sppt,
            "tarif" => (string) (int) $object->tarif,
            "pbb_terhutang" => (string) (int) $object->pbb_terhutang_sppt,
            "pbb_yg_harus_dibayar" => (string) (int) $object->pbb_yg_harus_dibayar_sppt,
            "tgl_jatuh_tempo" => fdate($object->tgl_jatuh_tempo_sppt),
        ];

        return response()->json([
            "data" => $result
        ]);
    }
}
