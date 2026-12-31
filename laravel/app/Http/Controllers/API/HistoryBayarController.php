<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use App\Model\JenisPajak;
use App\Model\PembayaranSP2D;
use App\Model\RefSP2D;
use App\Model\RefReklameObj;
use App\Model\BPHTB;
use App\Model\BillPKB;
use App\Model\BillPBB;
use App\Model\BillPAT;
use App\Model\BillPATStatus;
use App\Model\BillReklame;

class HistoryBayarController extends Controller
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

    private function _setJenis($slug)
    {
        if ($slug == 'hotel') {
            $this->kodejenispajakref = '05';
        } else if ($slug == 'restoran') {
            $this->kodejenispajakref = '06';
        } else if ($slug == 'hiburan') {
            $this->kodejenispajakref = '07';
        } else if ($slug == 'parkir') {
            $this->kodejenispajakref = '10';
        } else if ($slug == 'ppj') {
            $this->kodejenispajakref = '09';
        } else if ($slug == 'pbbkb') {
            $this->kodejenispajakref = '03';
        }
    }

    public function index(Request $request)
    {
        $list = $request->all(["jenispajakId", "nop_like"]);

        $id = $list["jenispajakId"];
        $nop = $list["nop_like"];
        if (isset($id) && isset($this->_listPajak[$id])) {
            $stringFunction = '_get' . $this->_listPajak[$id]['type'];
            return $this->$stringFunction($request, $id, $this->_listPajak[$id], $nop);
        } else {
            return abort('404');
        }
    }

    /**
     * Type Pajak PBB
     */
    private function _getPBB($request, $id, $option, $nop)
    {

        $rules = [
            'search.value' => ['nullable'],
            'nop_like' => ['required'],
            'jenispajakid' => ['nullable', Rule::in(JenisPajak::allowed('jenispajakid')->pluck('jenispajakid'))],
            "_start" => "nullable|numeric",
            "_limit" => "nullable|numeric",
        ];

        $messages = [
            'nop_like.required' => 'Objek Pajak harus diisi.',
        ];

        $validator = Validator::make($request->all(['_limit', '_start', 'jenispajakid', 'search.value', 'nop_like']), $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->messages()
            ], 200);
        }

        $user = auth('api')->user();
        $query = "SELECT count(*) as jumlah FROM VW_REF_PBB WHERE NO_KTP='$user->nik_npwp_nokehakiman' and nop like ?";
        $object = DB::selectOne($query, ["%" . $nop . "%"]);

        if ($object->jumlah == 0) {
            abort(404);
        }

        $columns = array(
            0 => 'no',
            1 => 'nop',
            2 => 'alamat_op',
            3 => 'thn_pajak_sppt',
            4 => 'luas_bumi_sppt',
            5 => 'luas_bng_sppt',
            6 => 'keterangan'
        );

        $query = BillPBB::with('mbayarpajak')->where('nop', $nop);

        $totalPembayaran = $query->count();
        $totalFiltered = $totalPembayaran;

        $limit = $request->input('_limit');
        $start = $request->input('_start');
        $ordercolumn = $request->input('order.0.column');
        if (empty($ordercolumn)) {
            $ordercolumn = 0;
        }
        $order = $columns[$ordercolumn];
        $dir = $request->input('order.0.dir');
        if ($order == 'no') {
            $order = 'thn_pajak_sppt';
            $dir = 'desc';
        }

        if (empty($request->input('search.value'))) {
            $pembayarans = $query
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            // var_dump($pembayarans);
        } else {
            $search = $request->input('search.value');
            $pembayaran = $query->where(function ($query) use ($search) {
                $query->orWhereRaw('lower(alamat_op) LIKE (?)', "%{$search}%")
                    ->orwhereRaw('lower(thn_pajak_sppt) LIKE (?)', "%{$search}%")
                    ->orwhereRaw('lower(status_pembayaran) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(pbb_yg_harus_dibayar_sppt) LIKE (?)', "%{$search}%");
            });
            $pembayarans = $pembayaran
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $totalFiltered = $pembayaran->count();
        }


        $data = [];
        foreach ($pembayarans as $pembayaran) {
            $nestedData['id'] = "";
            $nestedData['jenispajakId'] = $id;
            $nestedData['jenis'] = "ketetapan";
            $nestedData['kode'] = $pembayaran->thn_pajak_sppt;
            $nestedData['kodebayar'] = $pembayaran->kdbayar;
            $nestedData['nop'] = $pembayaran->nop;
            $nestedData['masa'] = $pembayaran->masapajak > 0 ? bulan($pembayaran->masapajak) : '';
            $nestedData['carabayarid'] = $pembayaran->carabayarid;
            $nestedData['alamat'] = $pembayaran->alamat_op;
            $nestedData['tahun'] = $pembayaran->thn_pajak_sppt;
            $nestedData['bulan'] = $pembayaran->masapajak;
            $nestedData['jatuhtempo'] = fdate($pembayaran->tgl_jatuh_tempo_pembayaran);
            $nestedData['jumlah'] = (string) fnumber($pembayaran->pbb_yg_harus_dibayar_sppt);
            $nestedData['status'] = $pembayaran->status_pembayaran;
            $nestedData['ntpd'] = "";
            $data[] = $nestedData;
        }

        return response()->json([
            "data" => $data
        ])->withHeaders([
            'x-total-count' => intval($totalPembayaran),
            'x-total-filtered' => intval($totalFiltered),
        ]);
    }

    /**
     * Type Pajak SP2D
     */
    private function _getSP2D($request, $id, $option, $nop)
    {

        $user = auth('api')->user();
        $jenisid = $option['id'];
        $query = RefSP2D::where('kdjenispajak', $jenisid);
        if ($nop != null) {
            $query->where('nop', 'like', '%' . $nop . '%');
        }
        $query->where('no_ktp', $user->nik_npwp_nokehakiman);

        if ($query->count() == 0) {
            abort(404);
        }

        $rules = [
            'search.value' => ['nullable'],
            'nop_like' => ['required'],
            'jenispajakid' => ['nullable', Rule::in(JenisPajak::allowed('jenispajakid')->pluck('jenispajakid'))],
            "_start" => "nullable|numeric",
            "_limit" => "nullable|numeric",
        ];

        $messages = [
            'nop_like.required' => 'Objek Pajak harus diisi.',
        ];

        $validator = Validator::make($request->all(['_limit', '_start', 'jenispajakid', 'search.value', 'nop_like']), $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->messages()
            ], 200);
        }

        $columns = array(
            0 => 'no',
            1 => 'id',
            2 => 'jenissetoran',
            3 => 'masapajak',
            4 => 'tahunpajak',
            5 => 'jatuh_tempo',
            6 => 'jumlah',
            7 => 'status',
            8 => 'keterangan'
        );

        $query = PembayaranSP2D::where('kodeobjek', $nop);

        $totalPembayaran = $query->count();
        $totalFiltered = $totalPembayaran;

        $ordercolumn = $request->input('order.0.column');
        if (empty($ordercolumn)) {
            $ordercolumn = 0;
        }
        $limit = $request->input('_limit');
        $start = $request->input('_start');
        $order = $columns[$ordercolumn];
        $dir = (!empty($request->input('order.0.dir')) ? $request->input('order.0.dir') : 'asc');
        $search = $request->input('search.value');

        if (empty($search)) {
            if ($order == 'no') {
                $pembayarans = $query
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy('tahunpajak', 'desc')
                    ->orderBy('masapajak', 'desc')
                    ->get();
            } else {
                $pembayarans = $query
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();
            }
        } else {
            $pembayaran = $query->where(function ($query) use ($search) {
                $query->orWhereRaw('lower(jenissetoran) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(masapajak) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(tahunpajak) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(jatuh_tempo) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(sspdid) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(jumlah) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(status) LIKE (?)', "%{$search}%");
            });

            $totalFiltered = $pembayaran->count();

            if ($order == 'no') {
                $pembayarans = $pembayaran
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy('tahunpajak', 'desc')
                    ->orderBy('masapajak', 'desc')
                    ->get();
            } else {
                $pembayarans = $pembayaran
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();
            }
        }

        $data = array();
        if (!empty($pembayarans)) {
            foreach ($pembayarans as $pembayaran) {
                $nestedData['id'] = $pembayaran->sspdid;
                $nestedData['jenispajakId'] = $id;
                $nestedData['jenis'] = $pembayaran->jenissetoran;
                $nestedData['kode'] = $pembayaran->sspdid;
                $nestedData['kodebayar'] = $pembayaran->kodebayar;
                $nestedData['nop'] = $pembayaran->kodeobjek;
                $nestedData['masa'] = $pembayaran->masapajak > 0 ? bulan($pembayaran->masapajak) : '';
                $nestedData['carabayarid'] = $pembayaran->carabayarid;
                $nestedData['tahun'] = $pembayaran->tahunpajak;
                $nestedData['bulan'] = $pembayaran->masapajak;
                $nestedData['jatuhtempo'] = fdate($pembayaran->jatuh_tempo);
                $nestedData['jumlah'] = (string) fnumber($pembayaran->jumlah);
                $nestedData['status'] = $pembayaran->status;
                $nestedData['ntpd'] = $pembayaran->ntpd;
                $data[] = $nestedData;
            }
        }

        return response()->json([
            "data" => $data
        ])->withHeaders([
            'x-total-count' => intval($totalPembayaran),
            'x-total-filtered' => intval($totalFiltered),
        ]);
    }

    /**
     * Type Pajak PAT Pajak
     */
    private function _getPAT($request, $id, $option, $nop)
    {
        $rules = [
            'search.value' => ['nullable'],
            'nop_like' => ['required'],
            'jenispajakid' => ['nullable', Rule::in(JenisPajak::allowed('jenispajakid')->pluck('jenispajakid'))],
            "_start" => "nullable|numeric",
            "_limit" => "nullable|numeric",
        ];

        $messages = [
            'nop_like.required' => 'Objek Pajak harus diisi.',
        ];

        $validator = Validator::make($request->all(['_limit', '_start', 'jenispajakid', 'search.value', 'nop_like']), $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->messages()
            ], 200);
        }

        $user = auth('api')->user();
        $query = "SELECT COUNT(*) as jumlah FROM VW_REF_PAT WHERE (NO_KTP='$user->nik_npwp_nokehakiman' OR NPWP_PUSAT='$user->nik_npwp_nokehakiman') and NOPD like ?";
        $object = DB::selectOne($query, ['%' . $nop . '%']);
        if ($object->jumlah < 1) {
            abort(404);
        }

        $columns = array(
            0 => 'no',
            1 => 'nopd',
            2 => 'bulan_skpd',
            3 => 'tahun_skpd',
            4 => 'vakreg',
            5 => 'alamat_op',
            6 => 'keterangan',
        );

        $query = BillPATStatus::with('mbayarpajak')->where('nopd', $nop);

        $totalPembayaran = $query->count();
        $totalFiltered = $totalPembayaran;

        $limit = $request->input('_limit');
        $start = $request->input('_start');
        $ordercolumn = $request->input('order.0.column');
        if (empty($ordercolumn)) {
            $ordercolumn = 0;
        }
        $order = $columns[$ordercolumn];
        $dir = $request->input('order.0.dir');
        if ($order == 'no') {
            $order = 'nopd';
            $dir = 'asc';
        }

        if (empty($request->input('search.value'))) {
            $pembayarans = BillPATStatus::with('mbayarpajak')->where('nopd', $nop)->orderBy('tahun_skpd', 'desc')->orderBy('bulan_skpd', 'desc')
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $pembayaran = BillPATStatus::with('mbayarpajak')->where('nopd', $nop)->orderBy('tahun_skpd', 'desc')->orderBy('bulan_skpd', 'desc')
                ->where(function ($query) use ($search) {
                    $query->orWhereRaw('lower(bulan_skpd) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tahun_skpd) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(vakreg) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(pajak_terutang) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(alamat_objek) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(status_bayar) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(nomor_skpd) LIKE (?)', "%{$search}%");
                });
            $pembayarans = $pembayaran
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $totalFiltered = count($pembayarans);
        }
        $data = [];
        foreach ($pembayarans as $pembayaran) {
            $nestedData['id'] = $pembayaran->nomor_skpd;
            $nestedData['jenispajakId'] = $id;
            $nestedData['jenis'] = "ketetapan";
            $nestedData['kode'] = $pembayaran->nomor_skpd;
            $nestedData['vakreg'] = $pembayaran->vakreg;
            $nestedData['kodebayar'] = $pembayaran->kodebayar;
            $nestedData['nop'] = $pembayaran->nopd;
            $nestedData['masapajak'] = $pembayaran->bulan_pemakaian > 0 ? bulan((int) $pembayaran->bulan_pemakaian) : '';
            $nestedData['carabayarid'] = "";
            $nestedData['alamat'] = $pembayaran->alamat_objek;
            $nestedData['tahun'] = $pembayaran->tahun_pemakaian;
            $nestedData['bulan'] = $pembayaran->bulan_pemakaian;
            $nestedData['jatuhtempo'] = fdate($pembayaran->tgl_jth_tempo_bayar);
            $nestedData['jumlah'] = fnumber($pembayaran->pajak_terutang);
            $nestedData['status'] = $pembayaran->status_bayar;
            $nestedData['ntpd'] = $pembayaran->ntpd;
            $data[] = $nestedData;
        }

        return response()->json([
            "data" => $data
        ])->withHeaders([
            'x-total-count' => intval($totalPembayaran),
            'x-total-filtered' => intval($totalFiltered),
        ]);
    }

    /**
     * Type Pajak Reklame
     */
    private function _getReklame($request, $id, $option, $nopd)
    {

        $rules = [
            'search.value' => ['nullable'],
            'nop_like' => ['required'],
            'jenispajakid' => ['nullable', Rule::in(JenisPajak::allowed('jenispajakid')->pluck('jenispajakid'))],
            "_start" => "nullable|numeric",
            "_limit" => "nullable|numeric",
        ];

        $messages = [
            'nop_like.required' => 'Objek Pajak harus diisi.',
        ];

        $validator = Validator::make($request->all(['_limit', '_start', 'jenispajakid', 'search.value', 'nop_like']), $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->messages()
            ], 200);
        }

        $user = auth('api')->user();
        $object = RefReklameObj::select('*')
            ->whereRaw("(NO_KTP='$user->nik_npwp_nokehakiman' OR NPWP_PUSAT='$user->nik_npwp_nokehakiman') and nopd = ?")
            ->setBindings([$nopd]);
        if ($object->count() < 1) {
            abort(404);
        }

        $columns = array(
            0 => 'no',
            1 => 'no_skpd',
            2 => 'teks',
            3 => 'alamat_pasang',
            4 => 'luas',
            5 => 'keterangan',
        );

        $totalPembayaran = BillReklame::with('mbayarpajak')->where('nopd', $nopd)->count();
        $totalFiltered = $totalPembayaran;

        $limit = $request->input('length');
        $start = $request->input('start');
        $ordercolumn = $request->input('order.0.column');
        if (empty($ordercolumn)) {
            $ordercolumn = 0;
        }
        $order = $columns[$ordercolumn];
        $dir = $request->input('order.0.dir');
        if ($order == 'no') {
            $order = 'no_skpd';
            $dir = 'asc';
        }
        if (empty($request->input('search.value'))) {
            $pembayarans = BillReklame::with('mbayarpajak')->where('nopd', $nopd)
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $pembayaran = BillReklame::with('mbayarpajak')->where('nopd', $nopd)->where(function ($query) use ($search) {
                $query->orWhereRaw('lower(no_skpd) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(teks) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(alamat_pasang) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(status_bayar) LIKE (?)', "%{$search}%")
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
        foreach ($pembayarans as $pembayaran) {
            $nestedData['id'] = $pembayaran->no_skpd;
            $nestedData['jenispajakId'] = $id;
            $nestedData['jenis'] = "ketetapan";
            $nestedData['kode'] = $pembayaran->no_skpd;
            $nestedData['kodebayar'] = !empty($pembayaran->mbayarpajak['kodebayar']) ? $pembayaran->mbayarpajak["kodebayar"] : "";
            $nestedData['nop'] = $pembayaran->nopd;
            $nestedData['masapajak'] = '';
            $nestedData['carabayarid'] = "";
            $nestedData['tahunpajak'] = "";
            $nestedData['bulanpajak'] = "";
            $nestedData['teks'] = $pembayaran->teks;
            $nestedData['luas'] = $pembayaran->luas;
            $nestedData['alamat'] = $pembayaran->alamat_pasang;
            $nestedData['jatuhtempo'] = "";
            $nestedData['jumlah'] = fnumber($pembayaran->total_bayar);
            $nestedData['status'] = $pembayaran->status_bayar;
            if ($pembayaran->status_bayar == "BELUM DIBAYAR" && !empty($pembayaran->mbayarpajak['kodebayar'])) {
                $nestedData['status'] = 'INVOICE';
            }
            $nestedData['ntpd'] = "";
            $data[] = $nestedData;
        }

        return response()->json([
            "data" => $data
        ])->withHeaders([
            'x-total-count' => intval($totalPembayaran),
            'x-total-filtered' => intval($totalFiltered),
        ]);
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
     * Type Pajak PKB
     */
    private function _getPKB($request, $id, $option, $nop)
    {
        $rules = [
            'search.value' => ['nullable'],
            'jenispajakid' => ['nullable', Rule::in(JenisPajak::allowed('jenispajakid')->pluck('jenispajakid'))],
            "_start" => "nullable|numeric",
            "_limit" => "nullable|numeric",

        ];
        $messages = [];
        $validator = Validator::make($request->all(['_limit', '_start', 'jenispajakid', 'search.value']), $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->messages()
            ], 200);
        }

        $user = auth('api')->user();

        $ws = $this->_getPKBNIK($user->nik_npwp_nokehakiman);

        $listKendaraan = [];
        foreach ($ws as $kendaraan) {
            $nopolKey = substr(str_replace(" ", "", $kendaraan["NOPD"]), 1);
            $listKendaraan[$nopolKey] = $kendaraan;
        }

        $columns = array(
            0 => 'no',
            1 => 'nama',
            2 => 'alamat',
            3 => 'merek',
            4 => 'type',
            5 => 'pkbpk',
            6 => 'pkbdd'
        );

        if (isset($nop)) {
            $nopol = substr(str_replace(" ", "", $nop), 1);

            $arrayListKendaraan  = [$nopol];
            if (!isset($listKendaraan[$nopol])) {
                abort(404);
            }
        } else {
            $arrayListKendaraan = array_keys($listKendaraan);
        }

        $query = BillPKB::whereIn('nopol', $arrayListKendaraan);
        $totalPembayaran = $query->count();

        $totalFiltered = $totalPembayaran;

        $limit = $request->input('_limit');
        $start = $request->input('_start');

        $ordercolumn = $request->input('order.0.column');
        if (empty($ordercolumn)) {
            $ordercolumn = 0;
        }
        $order = $columns[$ordercolumn];
        $dir = $request->input('order.0.dir');
        if ($order == 'no') {
            $order = 'tglbay';
            $dir = 'desc';
        }
        if (empty($request->input('search.value'))) {
            $pembayarans = $query
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $pembayaran = $query->where(function ($query) use ($search) {
                $query->orWhereRaw('lower(nama) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(alamat) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(merek) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(type) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(pkbpk) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(pkbdd) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(tglbay) LIKE (?)', "%{$search}%");
            });
            $pembayarans = $pembayaran
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $totalFiltered = $pembayaran->count();
        }

        $result = [];
        foreach ($pembayarans as $pembayaran) {
            $nestedData['id'] = $pembayaran->rn;
            $nestedData['jenispajakId'] = $id;
            $nestedData['jenis'] = "ketetapan";
            $nestedData['kodebayar'] = "";
            $nestedData['alamat'] = $pembayaran->alamat;
            $nestedData['nop'] = $pembayaran->nopol;
            $nestedData['nama'] = $pembayaran->nama;
            $nestedData['merk'] = $pembayaran->merek;
            $nestedData['type'] = $pembayaran->type;
            $nestedData['pokok'] = $pembayaran->pkbpk;
            $nestedData['tglbayar'] = $pembayaran->tglbay;
            $nestedData['denda'] = $pembayaran->pkbdd;
            $nestedData['jumlah'] = $pembayaran->pkbpk;
            $nestedData['ntpd'] = "";
            $result[] = $nestedData;
        }

        return response()->json([
            "data" => $result
        ])->withHeaders([
            'x-total-count' => intval($totalPembayaran),
            'x-total-filtered' => intval($totalFiltered),
        ]);
    }

    /**
     * Type Pajak BPHTB
     */
    private function _getBPHTB($request, $id, $option, $nop)
    {
        $user = auth('api')->user();
        $limit = $request->input('_limit');
        $start = $request->input('_start');
        $query = BPHTB::where(DB::raw("TRIM(sspd_input)"), 'WP')
            ->where('userid', $user->userid)->whereIn('status', [2, 4, 5, 6, 7, 8, 9]);

        if ($nop != null) {
            $query->where("nop", 'like', '%' . $nop . '%');
        }

        $bayars = $query->offset($start)->limit($limit)->get();

        $totalPembayaran = BPHTB::where(DB::raw("TRIM(sspd_input)"), 'WP')
            ->where('userid', $user->userid)->whereIn('status', [2, 4, 5, 6, 7, 8, 9])->count();

        $result = [];
        foreach ($bayars as $key => $value) {
            $result[$key]['id'] = $value->kodedaftar;
            $result[$key]['jenispajakId'] = $id;
            $result[$key]['jenis'] = "ketetapan";
            $result[$key]['kodebayar'] = $value->kodedaftar;
            $result[$key]['kodeobjek'] = $value->nop;
            $result[$key]['masapajak'] = "";
            $result[$key]['carabayarid'] = "";
            $result[$key]['tahunpajak'] = "";
            $result[$key]['bulanpajak'] = "";
            $result[$key]['jatuh_tempo'] = "";
            $result[$key]['jumlah'] = fnumber($value->nilaibphtb);
            $result[$key]['status'] = $value->statusbphtb->keterangan;
            $result[$key]['ntpd'] = "";
        }

        return response()->json([
            "data" => $result
        ])->withHeaders([
            'x-total-count' => intval($totalPembayaran),
            'x-total-filtered' => intval($totalPembayaran),
        ]);
    }
}
