<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Model\RewardsLaporStruk;
use App\Model\RewardsObjekPajak;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use Exception;

class JakartaRewardsController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /**
     * Get Poin Jakarta Rewards
     *
     * @return \Illuminate\Http\JsonResponse ['data' => ['jumlah', 'periode']]
     */
    public function poin()
    {
        $user = auth('api')->user();
        $userid = $user->userid;

        $query = "SELECT * FROM REWARDS_TBL_POIN LEFT JOIN REWARDS_REF_PERIODE ON REWARDS_REF_PERIODE.ID = REWARDS_TBL_POIN.PERIODE_ID and sysdate between  REWARDS_REF_PERIODE.periode_awal and REWARDS_REF_PERIODE.periode_akhir WHERE REWARDS_TBL_POIN.USER_ID = ? ";
        $object = DB::selectOne($query, [$userid]);

        $result = [];
        if ($object) {
            $result = [
                "jumlah" => $object->poin ? (int) $object->poin : 0,
                "periode" =>  $object->periode_akhir ? fdate($object->periode_akhir) : "",
            ];
        } else {
            $result = [
                "jumlah" =>  0,
                "periode" =>  "Periode belum ditentukan."
            ];
        }

        return response()->json(['data' => $result]);
    }

    /**
     * Get Info Tambahan
     *
     * @return \Illuminate\Http\JsonResponse ['data' => [[id, name]]]
     */
    public function infotambahan()
    {
        $query = "SELECT * FROM REWARDS_REF_INFO_STRUK";
        $objects = DB::select($query);

        $result = [];
        foreach ($objects as $object) {
            $result[] = [
                'id' => (string) $object->id,
                'name' => $object->nama_info,
            ];
        }

        return response()->json(['data' => $result]);
    }

    /**
     * Get All Objek Pajak
     * @param string nama_like Objek Pajak Name
     * @param string alamat_like Alamat Objek Pajak
     * @param int _limit Perpage limit
     * @param int _start Start index
     *
     * @return \Illuminate\Http\JsonResponse ['data' => [[id, jenispajak, nama, alamat, kelurahan, kecamatan, dati2, sejak, kapasitas, biayarata, koordinat, foto, status]]]
     */
    public function objekpajak(Request $request)
    {
        $rules = [
            "alamat_like" => "nullable",
            "nama_like" => "nullable",
            "_start" => "nullable|numeric",
            "_limit" => "nullable|numeric",
        ];

        $messages = [];
        $validator = Validator::make($request->all(['alamat_like', 'nama_like', '_start', '_limit']), $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 200);
        }

        $nama = $request->input("nama_like", "");
        $alamat = $request->input("alamat_like", "");

        $totalObjek = 0;
        $objeks = [];

        $limit = $request->input('_limit', 10);
        $start = $request->input('_start', 0);

        if ($nama != "" || $alamat != "") {
            $totalObjek = RewardsObjekPajak::whereRaw('lower(nama) LIKE (?)', "%{$nama}%")
                ->whereRaw('lower(alamat) LIKE (?)', "%{$alamat}%")
                ->count();

            $objeks = RewardsObjekPajak::whereRaw('lower(nama) LIKE (?)', "%{$nama}%")
                ->whereRaw('lower(alamat) LIKE (?)', "%{$alamat}%")
                ->offset($start)
                ->limit($limit)
                ->get();
        }

        $totalFiltered = $totalObjek;

        $data = array();
        foreach ($objeks as $objek) {
            $data[] = [
                "id" =>  $objek->id,
                "jenispajak" => $objek->jenis_pajak,
                "nopd" => $objek->nopd ? $objek->nopd : "",
                "nama" => $objek->nama ? $objek->nama  : "",
                "alamat" => $objek->alamat ? $objek->alamat  : "",
                "kelurahan" => $objek->kelurahan ? $objek->kelurahan  : "",
                "kecamatan" => $objek->kecamatan ? $objek->kecamatan  : "",
                "dati" => $objek->dati2 ? $objek->dati2  : "",
                "sejak" => fdate($objek->tanggal_operasi),
                "kapasitas" => $objek->kapasitas ? $objek->kapasitas  : "",
                "biayarata" => $objek->biayarata ? $objek->biayarata  : "",
                "koordinat" => $objek->koordinat ? $objek->koordinat  : "",
                "foto" => $objek->foto ? $objek->foto  : "",
                "status" => $objek->statu ? $objek->statu  : "",
            ];
        }

        return response()->json([
            "data" => $data
        ])->withHeaders([
            'x-total-count' => intval($totalObjek),
            'x-total-filtered' => intval($totalFiltered),
        ]);
    }

    /**
     * Get All Laporan Objek Pajak Pribadi
     * @param search Search Paramater
     * @param _limit Perpage limit
     * @param _start Start index
     *
     * @return \Illuminate\Http\JsonResponse ['data' => [[id, jenispajak, nama, alamat, kelurahan, kecamatan, dati2, sejak, kapasitas, biayarata, koordinat, foto, status]]]
     */
    public function laporanobjekpajak(Request $request)
    {
        $rules = [
            "search" => "nullable",
            "_start" => "nullable|numeric",
            "_limit" => "nullable|numeric",
        ];

        $messages = [];
        $validator = Validator::make($request->all(['search', '_start', '_limit']), $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 200);
        }

        $search = $request->input("search", "");
        $user = auth('api')->user();
        $userid = $user->userid;

        $totalObjek = RewardsObjekPajak::where('user_id', $userid)
            ->count();
        $totalFiltered = $totalObjek;

        $limit = $request->input('_limit', 10);
        $start = $request->input('_start', 0);

        if (empty($search)) {
            $objeks = RewardsObjekPajak::where('user_id', $userid)
                ->offset($start)
                ->limit($limit)
                ->get();
        } else {
            $objeks = RewardsObjekPajak::where('user_id', $userid)->where(function ($query) use ($search) {
                $query->orWhereRaw('lower(nama) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(alamat) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(tanggal_operasi) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(nopd) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(jenis_pajak) LIKE (?)', "%{$search}%");
            })
                ->offset($start)
                ->limit($limit)
                ->get();

            $totalFiltered = $objeks->count();
        }

        $data = array();
        foreach ($objeks as $objek) {
            $data[] = [
                "id" =>  $objek->id,
                "jenispajak" => $objek->jenis_pajak,
                "nopd" => $objek->nopd ? $objek->nopd : "",
                "nama" => $objek->nama ? $objek->nama  : "",
                "alamat" => $objek->alamat ? $objek->alamat  : "",
                "kelurahan" => $objek->kelurahan ? $objek->kelurahan  : "",
                "kecamatan" => $objek->kecamatan ? $objek->kecamatan  : "",
                "dati" => $objek->dati2 ? $objek->dati2  : "",
                "sejak" => fdate($objek->tanggal_operasi),
                "kapasitas" => $objek->kapasitas ? $objek->kapasitas  : "",
                "biayarata" => $objek->biayarata ? $objek->biayarata  : "",
                "koordinat" => $objek->koordinat ? $objek->koordinat  : "",
                "foto" => $objek->foto ? $objek->foto  : "",
                "status" => $objek->status ? $objek->status  : "",
            ];
        }

        return response()->json([
            "data" => $data
        ])->withHeaders([
            'x-total-count' => intval($totalObjek),
            'x-total-filtered' => intval($totalFiltered),
        ]);
    }

    /**
     * Get All Laporan Objek Pajak Pribadi
     * @param string search Search Paramater
     * @param int _limit Perpage limit
     * @param int _start Start index
     *
     * @return \Illuminate\Http\JsonResponse ['data' => [[id, objekpajak, no_struk, tgl_struk, jam_struk, nilai_struk, foto, status, infotambahans]]]
     */
    public function laporanreceipt(Request $request)
    {
        $rules = [
            "search" => "nullable",
            "_start" => "nullable|numeric",
            "_limit" => "nullable|numeric",
        ];

        $messages = [];
        $validator = Validator::make($request->all(['search', '_start', '_limit']), $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 200);
        }

        $search = $request->input("search", "");
        $user = auth('api')->user();
        $userid = $user->userid;

        $totalReceipt = RewardsLaporStruk::where('user_id', $userid)
            ->count();
        $totalFiltered = $totalReceipt;

        $limit = $request->input('_limit', 10);
        $start = $request->input('_start', 0);

        if (empty($search)) {
            $receipts = RewardsLaporStruk::with(['objekpajak', 'infotambahans'])->where('user_id', $userid)
                ->offset($start)
                ->limit($limit)
                ->get();
        } else {
            $receipts = RewardsLaporStruk::with(['objekpajak', 'infotambahans'])->where('user_id', $userid)->where(function ($query) use ($search) {
                $query->orWhereRaw('lower(nomor_struk) LIKE (?)', "%{$search}%");
            })
                ->offset($start)
                ->limit($limit)
                ->get();

            $totalFiltered = $receipts->count();
        }

        $data = array();
        foreach ($receipts as $receipt) {
            $dataObjek = [];
            if ($receipt->objekpajak) {
                $objek = $receipt->objekpajak;
                $dataObjek = [
                    "id" =>  $objek->id,
                    "jenispajak" => $objek->jenis_pajak,
                    "nopd" => $objek->nopd ? $objek->nopd : "",
                    "nama" => $objek->nama ? $objek->nama  : "",
                    "alamat" => $objek->alamat ? $objek->alamat  : "",
                    "kelurahan" => $objek->kelurahan ? $objek->kelurahan  : "",
                    "kecamatan" => $objek->kecamatan ? $objek->kecamatan  : "",
                    "dati" => $objek->dati2 ? $objek->dati2  : "",
                    "sejak" => fdate($objek->tanggal_operasi),
                    "kapasitas" => $objek->kapasitas ? $objek->kapasitas  : "",
                    "biayarata" => $objek->biayarata ? $objek->biayarata  : "",
                    "koordinat" => $objek->koordinat ? $objek->koordinat  : "",
                    "foto" => $objek->foto ? $objek->foto  : "",
                    "status" => $objek->status ? $objek->status  : "",
                ];
            }
            $data[] = [
                "id" => (string) $receipt->id,
                "objekpajak" => $dataObjek,
                "no_struk" => $receipt->nomor_struk ? $receipt->nomor_struk : "",
                "tgl_struk" => $receipt->tanggal_struk ? fdate($receipt->tanggal_struk) : "",
                "jam_struk" => $receipt->jam_struk ? $receipt->jam_struk : "",
                "nilai_struk" => $receipt->nilai_struk ? $receipt->nilai_struk : "",
                "foto" => $receipt->foto_struk ? $receipt->foto_struk : "",
                "status" => $receipt->status ? $receipt->status : "",
                "infotambahans" => $receipt->infotambahans,
            ];
        }

        return response()->json([
            "data" => $data
        ])->withHeaders([
            'x-total-count' => intval($totalReceipt),
            'x-total-filtered' => intval($totalFiltered),
        ]);
    }

    /**
     * Get All Laporan Objek Pajak Pribadi
     * @param string jenisobjek Jenis Objek Pajak
     * @param string nopd NOPD
     * @param string nama Nama Objek Pajak
     * @param string alamat Jam Struk
     * @param string kelurahan Jam Struk
     * @param string kecamatan Jam Struk
     * @param string dati Jam Struk
     * @param string sejak Jam Struk
     * @param int kapasitas Nilai Total Struk
     * @param int biaya Nilai Total Struk
     * @param int lat Nilai Total Struk
     * @param int lng Nilai Total Struk
     * @param file receipt Gambar Struk
     * @param file foto Gambar Objek Pajak
     *
     * @return \Illuminate\Http\JsonResponse ['status' , 'message']
     */
    public function saveobjekpajak(Request $request)
    {
        $rules = [
            "jenisobjek" => "required",
            "nopd" => "nullabel",
            "nama" => "required",
            "alamat" => "nullable",
            "kelurahan" => "nullable",
            "kecamatan" => "nullable",
            "dati" => "nullable",
            "sejak" => "nullable",
            "kapasitas" => "required",
            "biaya" => "required|numeric",
            "lng" => "required|numeric",
            "lat" => "required|numeric",
            'receipt' => 'required|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'foto' => 'required|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];

        $messages = [];
        $validator = Validator::make($request->only([
            'jenisobjek', 'nopd', 'nama', 'alamat', 'kelurahan',
            'kecamatan', 'dati', 'sejak', 'kapasitas', 'biaya', 'lng', 'lat',
            'foto', 'receipt'
        ]), $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 200);
        }

        $status = false;

        $user = auth('api')->user();
        $userid = $user->userid;

        $kel =  "";
        $kec = "";
        $dati2 = "";
        try {
            $wilayah = getWilayahByLatLong($request->input('lat', ''), $request->input('lng', ''));
            $kel = $wilayah["kelurahan"];
            $kec = $wilayah["kecamatan"];
            $dati2 = $wilayah["dati2"];
        } catch (Exception $error) {
            return response()->json([
                "status" => false,
                "message" => $error->getMessage()
            ], 200);
        }

        $objekPajak = new RewardsObjekPajak();
        $objekPajak->user_id = $userid;
        $objekPajak->JENIS_PAJAK = $request->input('jenisobjek');
        $objekPajak->NOPD = $request->input('nopd', '');
        $objekPajak->NAMA = $request->input('nama', '');
        $objekPajak->ALAMAT = $request->input('alamat', '');
        $objekPajak->KELURAHAN = $kel;
        $objekPajak->KECAMATAN = $kec;
        $objekPajak->DATI2 = $dati2;
        $objekPajak->TANGGAL_OPERASI = $request->input('sejak', '');
        $objekPajak->KAPASITAS = $request->input('kapasitas', '');
        $objekPajak->BIAYA_RATA2_PERORANG = $request->input('biaya', '');
        $objekPajak->KOORDINAT_OBJEK = join(', ', [$request->input('lat', ''), $request->input('lng', '')]);

        if ($request->hasFile('receipt')) {
            $receipt = $request->file('receipt');
            $folder = $user->nik_npwp_nokehakiman . 'jakrewards';
            $pajakonlinefiles = config('bprd.pajakonlinefiles');
            $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
            $filename = date('dmyhis') . '_receipt.' . $receipt->getClientOriginalExtension();
            $objekPajak->foto_struk = $filename;
            $receipt->move($destination, $filename);
        }
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $folder = $user->nik_npwp_nokehakiman . 'jakrewards';
            $pajakonlinefiles = config('bprd.pajakonlinefiles');
            $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
            $filename = date('dmyhis') . '_foto.' . $foto->getClientOriginalExtension();
            $objekPajak->FOTO_OBJEK = $filename;
            $foto->move($destination, $filename);
        }

        $status = $objekPajak->save();

        $result = [
            'status' => $status,
            'message' =>  $status ? "Data berhasil disimpan" : "Data gagal disimpan",
        ];

        return response()->json($result);
    }

    /**
     * Save Laporan Struk
     * @param string tanggal Tanggal Receipt
     * @param string objek_pajak_id Objek Pajak
     * @param string nostruk Struk Number
     * @param string jam_struk Jam Struk
     * @param int nilai_struk Nilai Total Struk
     * @param array infotambahans List of info tambahan
     * @param file receipt
     *
     * @return \Illuminate\Http\JsonResponse ['status' , 'message']
     */
    public function savereceipt(Request $request)
    {
        $rules = [
            "tanggal" => "required",
            "objek_pajak_id" => "required",
            "nostruk" => "required",
            "jam_struk" => "required",
            "nilai_struk" => "required|numeric",
            "infotambahans" => "required",
            'receipt' => 'required|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];

        $messages = [];
        $validator = Validator::make($request->only(['tanggal', 'objek_pajak_id', 'nostruk', 'jam_struk', 'nilai_struk', 'infotambahans', 'receipt']), $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 200);
        }

        $status = false;

        $user = auth('api')->user();
        $userid = $user->userid;

        $laporStruk = new RewardsLaporStruk;
        $laporStruk->user_id = $userid;
        $laporStruk->objek_pajak_id = $request->input('objek_pajak_id');
        $laporStruk->nomor_struk = $request->input('nostruk', '');
        $laporStruk->tanggal_struk = $request->input('tanggal');
        $laporStruk->jam_struk = $request->input('jam_struk');
        $laporStruk->nilai_struk = $request->input('nilai_struk');

        if ($request->hasFile('receipt')) {
            $receipt = $request->file('receipt');
            $folder = $user->nik_npwp_nokehakiman . 'jakrewards';
            $pajakonlinefiles = config('bprd.pajakonlinefiles');
            $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
            $filename = date('dmyhis') . '_receipt.' . $receipt->getClientOriginalExtension();
            $laporStruk->foto_struk = $filename;
            $receipt->move($destination, $filename);
        }

        $status = $laporStruk->save();

        $infoTambahans = $request->input('infotambahans');

        $laporStruk->infotambahans()->attach($infoTambahans, ['id_lapor_struk' => $laporStruk->ID, 'status' => 1]);

        $result = [
            'status' => $status,
            'message' =>  $status ? "Data berhasil disimpan" : "Data gagal disimpan",
        ];

        return response()->json($result);
    }
}
