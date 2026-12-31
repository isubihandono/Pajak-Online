<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Model\JenisPajak;
use Illuminate\Http\Request;
use App\Model\KodeBayarWait;
use App\Model\KodeBayarPaid;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmailKodeBayar;
use PDF;
use Exception;

class KodeBayarController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:api');
    }

    public function index(Request $request)
    {
        $rules = [
            'statusBayar' => ['required', Rule::in(["wait", "paid"])],
            'jenispajakid' => ['nullable', Rule::in(JenisPajak::allowed('jenispajakid')->pluck('jenispajakid'))],
            "_start" => "nullable|numeric",
            "_limit" => "nullable|numeric",

        ];
        $messages = [];
        $validator = Validator::make($request->all(['_limit', '_start', 'jenispajakid', 'statusBayar']), $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 200);
        }

        $user = auth('api')->user();
        $limit = $request->input('_limit');
        $start = $request->input('_start');
        $jenisPajak = $request->input('jenispajakid');
        $statusBayar = $request->input("statusBayar");

        if ($statusBayar == 'wait') {
            $kodeBayarType = KodeBayarWait::select('*')->with(['carabayar' => function ($query) {
                $query->with(['petunjukbayar']);
            }]);
        } else if ($statusBayar == "paid") {
            $kodeBayarType = KodeBayarPaid::select('*')->with(['carabayar' => function ($query) {
                $query->with(['petunjukbayar']);
            }]);
        } else {
            abort(404);
        }

        $query = $kodeBayarType->where('userid', $user->userid);
        if (!empty($jenisPajak))
            $query->where('jenispajakid', $jenisPajak);

        $totalPembayaran = $query->count();
        $item = $query->orderBy("TGLPERMOHONAN", "desc")
            ->offset($start)
            ->limit($limit);
        $listKodebayar = $item->get();
        $result = [];
        foreach ($listKodebayar as $key => $kodebayar) {
            $result[$key] = $kodebayar;
            $result[$key]["statusBayar"] = $statusBayar;
        }

        return response()->json([
            "data" => $result
        ])->withHeaders([
            'x-total-count' => intval($totalPembayaran),
            'x-total-filtered' => intval($totalPembayaran),
        ]);

        return response()->json(['data' => $result]);
    }

    function detail(Request $request)
    {
        // $user = Auth::user();

        $rules = [
            'kodebayar' => ['required'],
            'nop' => ['required'],
        ];

        $messages = [];
        $validator = Validator::make($request->all(['kodebayar', 'nop']), $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 200);
        }

        $kodeBayar = $request->input('kodebayar');
        $nop = $request->input('nop');
        $user = auth('api')->user();
        $queryKodeBayar = KodeBayarWait::select('*')->with(['carabayar' => function ($query) {
            $query->with(['petunjukbayar']);
        }])
            // ->where('userid', $user->userid)
            ->where('kodebayar', $kodeBayar)
            ->where('nopd', $nop);

        $result = $queryKodeBayar->firstOrFail();
        $result["statusBayar"] = "wait";

        return response()->json(['data' => $result]);
    }

    function kirim(Request $request)
    {
        $rules = [
            'kodebayar' => ['required'],
            'nop' => ['required'],
        ];

        $messages = [];
        $validator = Validator::make($request->all(['kodebayar', 'nop']), $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 200);
        }

        $kodeBayar = $request->input('kodebayar');
        $nop = $request->input('nop');
        $queryKodeBayar = KodeBayarWait::select('*')->with(['carabayar' => function ($query) {
            $query->with(['petunjukbayar']);
        }])
            // ->where('userid', $user->userid)
            ->where('kodebayar', $kodeBayar)
            ->where('nopd', $nop);

        $dataKodebayar = $queryKodeBayar->first();
        $response = [
            "status" => false,
            "message" => "Gagal mengirim email kode bayar",
        ];

        try {
            if ($dataKodebayar) {
                $this->generateDanKirimEmail($dataKodebayar);
                $response = ['status' => true, 'message' => 'Email detail kodebayar berhasil dikirim'];
            }
        } catch (Exception $error) {
            dd($error);
            $response = ['status' => false, 'message' => 'Email detail kodebayar gagal dikirim'];
        }

        return response()->json($response);
    }

    private function generateDanKirimEmail($kodebayar)
    {
        $pdf = PDF::loadView('wp.global.kodebayar_preview', compact('kodebayar'));
        $user = auth('api')->user();
        $folder = $user->nik_npwp_nokehakiman . 'depepe';
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $path = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
        $filePath = $path . '/invoice_' . $kodebayar->kodebayar . '.pdf';
        $pdf->save($filePath);
        Mail::to($user->alamatemail)->send(new EmailKodeBayar($kodebayar, $filePath));
    }
}
