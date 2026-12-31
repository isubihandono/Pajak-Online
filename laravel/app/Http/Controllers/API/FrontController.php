<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Model\RegEsppt;
use App\Model\MobileInfoSPPT;
use DB;
use DateTime;

class FrontController extends Controller
{

    public function pkbdetailv2(Request $request)
    {
        $list = $request->all(["nop", "source"]);
        $rules = [
            "nop" => "required|max:10",
            "source" => "required"

        ];
        $messages = [];
        $validator = Validator::make($list, $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 400);
        }

        // Get data kendaraan using d2d
        $tes = intval(preg_replace('/[^0-9]+/', '', $list["nop"]),10);
        $tes2 = preg_replace('/[^a-zA-Z]+/', '', $list["nop"]);
        $ambil_awal = substr($list["nop"], 0, 1);
        $ambil_akhir = substr($list["nop"], - 3);
        $jumlah_nol = strlen($tes);
        $angka_nol = 4 - $jumlah_nol;
        $nol = "";
        for($i=1;$i<=$angka_nol;$i++) {
            $nol .= '0';
        }
        $detailKendaraan = $this->_getKendaraanByNopol(
            str_replace(" ", "", preg_replace('/[^a-zA-Z]+/', '', $ambil_awal).' '.$nol.$tes.' '.preg_replace('/[^a-zA-Z]+/', '', $ambil_akhir)),
            $list["source"],
            isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? explode(",", $_SERVER['HTTP_X_FORWARDED_FOR'])[0] : $_SERVER['REMOTE_ADDR']
        );
        $isKendaraanDitemukan = strpos($detailKendaraan['status'], "TIDAK DITEMUKAN") !== false ? false : true;
        $dataKendaraan = [
            "jenispajakId" => "1",
            "jenispajakName" => "Pajak Kendaraan Bermotor",
            "npwp" => "-",
            "tahun_buat" => isset($detailKendaraan["tahun"]) ? $detailKendaraan["tahun"] : "",
            "nama_merk" => isset($detailKendaraan["merek"]) ? $detailKendaraan["merek"] : "",
            "nama_tipe" => isset($detailKendaraan["tipe"]) ? $detailKendaraan["tipe"] : "",
            "nopd" => preg_replace('/[^a-zA-Z]+/', '', $ambil_awal).' '.$nol.$tes.' '.preg_replace('/[^a-zA-Z]+/', '', $ambil_akhir),
            "kepemilikan_ke" => isset($detailKendaraan["milikke"]) ? (int)$detailKendaraan["milikke"] : "",
            "nilai_jual" => isset($detailKendaraan['nilaijual']) ? $detailKendaraan['nilaijual'] : 0,
            "masa_pajak" => isset($detailKendaraan['masapajak']) ? fdate($detailKendaraan['masapajak']) : "",
            "status_blokir" => (strpos($detailKendaraan['status'], "SUDAH DIJUAL") || strpos($detailKendaraan['status'], "BLOKIR")) !== false ? $detailKendaraan['status'] : "TIDAK DIBLOKIR",
            "status_bdu" => "-"
        ];

        // Construct perkiraan tagihan template
        $dataKendaraan["tagihan_pajak"]["pnbppengesahan"] = isset($detailKendaraan["pnbppengesahan"]) ? $detailKendaraan["pnbppengesahan"] : 0;
        $dataKendaraan["tagihan_pajak"]["pnbplat"] = isset($detailKendaraan["pnbplat"]) ? $detailKendaraan["pnbplat"] : 0;
        $dataKendaraan["tagihan_pajak"]["pnbpcetakstnk"] = isset($detailKendaraan["pnbpcetakstnk"]) ? $detailKendaraan["pnbpcetakstnk"] : 0;
        $dataKendaraan["tagihan_pajak"]["pnbpnopil"] = isset($detailKendaraan["pnbpnopil"]) ? $detailKendaraan["pnbpnopil"] : 0;
        $dataKendaraan["tagihan_pajak"]["pokokpkb"] = isset($detailKendaraan["pokokpkb"]) ? $detailKendaraan["pokokpkb"] : 0;
        $dataKendaraan["tagihan_pajak"]["dendapkb"] = isset($detailKendaraan["dendapkb"]) ? $detailKendaraan["dendapkb"] : 0;
        $dataKendaraan["tagihan_pajak"]["pokokswdkllj"] = isset($detailKendaraan["pokokswdkllj"]) ? $detailKendaraan["pokokswdkllj"] : 0;
        $dataKendaraan["tagihan_pajak"]["dendaswdkllj"] = isset($detailKendaraan["dendaswdkllj"]) ? $detailKendaraan["dendaswdkllj"] : 0;
        $dataKendaraan["tagihan_pajak"]["total_tagihan"] = isset($detailKendaraan["jumlahbayar"]) ? $detailKendaraan["jumlahbayar"] : 0;

        // Enrich with last payment data
        $master_kendaraan = DB::table("SYNONYM_TBL_MASTER_KENDARAAN")
        ->where("nomor_polisi",
            str_replace(" ", "", substr($list["nop"], 1))
        )->first();

        if($dataKendaraan["status_blokir"] == "DIBLOKIR" ||
            strpos($detailKendaraan['status'], "MASA PAJAK HABIS") !== false ||
            strpos($detailKendaraan['status'], "JATUH TEMPO > 1 TAHUN") !== false
        ) {
            if(isset($master_kendaraan)) {
                $dataKendaraan["pembayaran_pkb_pokok_terakhir"] = (int) ltrim($master_kendaraan->pkb_pokok, '0');
                $dataKendaraan["tanggal_pembayaran_pkb_pokok_terakhir"] = fdate(DateTime::createFromFormat("dmY", $master_kendaraan->tanggal_kasir)->format("d-m-Y"));
            } else {
                $dataKendaraan["pembayaran_pkb_pokok_terakhir"] = "";
                $dataKendaraan["tanggal_pembayaran_pkb_pokok_terakhir"] = "";
            }
        } else {
            // $dataKendaraan["pembayaran_pkb_pokok_terakhir"] = isset($detailKendaraan['pokokpkb']) ? $detailKendaraan['pokokpkb'] : 0;
            $dataKendaraan["pembayaran_pkb_pokok_terakhir"] = isset($master_kendaraan) ? (int) ltrim($master_kendaraan->pkb_pokok, '0') : ""; // awlays use payment data from Database
            $dataKendaraan["tanggal_pembayaran_pkb_pokok_terakhir"] = isset($detailKendaraan['tglbayar']) ? fdate($detailKendaraan['tglbayar']) : "";
        }

        // Logging
        DB::table('log_informasi_pkb')->insert(
            array('nopol' => $list['nop'], 'nik' => '1234567812345678', 'status' => $isKendaraanDitemukan ? 'KETEMU' : "TIDAK KETEMU", 'source' => $list["source"])
        );

        return response()->json(
            [
                "status" => $isKendaraanDitemukan,
                "message" => $isKendaraanDitemukan ? "" : "Data tidak Ditemukan",
                "data" => $dataKendaraan
            ],
            200
        );
    }

    public function pkbdetail(Request $request)
    {
        $list = $request->all(["nop", "ktp", "source"]);

        $rules = [
            "nop" => "required|max:10",
            "ktp" => 'required|max:16',
            "source" => "required"

        ];
        $messages = [];
        $validator = Validator::make($list, $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 400);
        }

        $kendaraan = $this->_getKendaraanByNik($list["ktp"]);

        // dd($kendaraan);

        $isKendaraanDitemukan = count($kendaraan) > 0;

        $dataKendaraan = [];
        if ($isKendaraanDitemukan) {
            $filteredKendaraan = $this->_filterKendaraan($kendaraan, $list['nop']);
            $isKendaraanSesuaiNopDitemukan = count($filteredKendaraan) > 0;
            $isKendaraanDitemukan = $isKendaraanDitemukan && $isKendaraanSesuaiNopDitemukan;
            if ($isKendaraanSesuaiNopDitemukan) {
                $dataKendaraan = [
                    "jenispajakId" => "1",
                    "jenispajakName" => "Pajak Kendaraan Bermotor",
                    "nama_wp" => $filteredKendaraan["nama"],
                    "nik" => $list["ktp"],
                    "npwp" => "-",
                    "alamat_op" => $filteredKendaraan["alamat"],
                    "tahun_buat" => $filteredKendaraan["tbt"],
                    "merk" => $filteredKendaraan["merek"],
                    "type" => $filteredKendaraan["jenis"],
                    "cc" => $filteredKendaraan["cc"],
                    "nopd" => $filteredKendaraan["nopol"],
                    "kepemilikan_ke" => $filteredKendaraan["milike"],
                    "nilai_jual" => "Rp. " . fnumber($filteredKendaraan['jual']),
                    "masa_pajak" => fdate($filteredKendaraan['thbs']),
                    "status_blokir" => $filteredKendaraan["blokir"] == 0 ? "TIDAK DIBLOKIR" : "DIBLOKIR",
                    "status_bdu" => "-"
                ];

                // Enrich with merk and type data
                $detailKendaraan = $this->_getKendaraanByNopol(
                    str_replace(" ", "", $filteredKendaraan["nopol"]),
                    $list["source"],
                    explode(",", $_SERVER['HTTP_X_FORWARDED_FOR'])[0]
                );
                $dataKendaraan["nama_merk"] = $detailKendaraan["merk"];
                $dataKendaraan["nama_tipe"] = $detailKendaraan["type"];

                // Enrich with last payment data
                $master_kendaraan = DB::table("SYNONYM_TBL_MASTER_KENDARAAN")
                    ->where("nomor_polisi",
                        str_replace(" ", "", substr($filteredKendaraan["nopol"], 1))
                    )->first();
                if(isset($master_kendaraan)) {
                    $dataKendaraan["pembayaran_pkb_pokok_terakhir"] = ltrim($master_kendaraan->pkb_pokok, '0');;
                    $dataKendaraan["tanggal_pembayaran_pkb_pokok_terakhir"] = DateTime::createFromFormat("dmY", $master_kendaraan->tanggal_kasir)->format("d-m-Y");
                } else {
                    $dataKendaraan["pembayaran_pkb_pokok_terakhir"] = "";
                    $dataKendaraan["tanggal_pembayaran_pkb_pokok_terakhir"] = "";
                }

                // Logging
                DB::table('log_informasi_pkb')->insert(
                    array('nopol' => $list['nop'], 'nik' => $list['ktp'], 'status' => 'KETEMU', 'source' => $list["source"])
                );
            } else {
                // Logging
                DB::table('log_informasi_pkb')->insert(
                    array('nopol' => $list['nop'], 'nik' => $list['ktp'], 'status' => 'TIDAK KETEMU', 'source' => $list["source"])
                );
            }
        }

        return response()->json(
            [
                "status" => $isKendaraanDitemukan,
                "message" => $isKendaraanDitemukan ? "" : "Data tidak Ditemukan",
                "data" => $dataKendaraan
            ],
            200
        );
    }

    private function _filterKendaraan($listKendaraan, $nopol)
    {
        $filtered = [];
        for ($i = 1; $i < count($listKendaraan); $i++) {
            if (
                isset($listKendaraan["kendaraan-$i"])
                && isset($listKendaraan["kendaraan-$i"]["nopol"])
                && strtolower($listKendaraan["kendaraan-$i"]["nopol"]) == strtolower($nopol)
            ) {
                return [
                    "nik" => $listKendaraan["nik"],
                    "nama" => $listKendaraan["nama"],
                    "alamat" => $listKendaraan["alamat"],
                    "nopol" => $listKendaraan["kendaraan-$i"]["nopol"],
                    "jenis" => $listKendaraan["kendaraan-$i"]["jenis"],
                    "merek" => $listKendaraan["kendaraan-$i"]["merek"],
                    "tbt" => $listKendaraan["kendaraan-$i"]["tbt"],
                    "cc" => $listKendaraan["kendaraan-$i"]["cc"],
                    "plat" => $listKendaraan["kendaraan-$i"]["plat"],
                    "thbs" => $listKendaraan["kendaraan-$i"]["thbs"],
                    "jual" => $listKendaraan["kendaraan-$i"]["jual"],
                    "blokir" => $listKendaraan["kendaraan-$i"]["blokir"],
                    "milike" => $listKendaraan["kendaraan-$i"]["milike"],
                ];
            }
        }

        return $filtered;
    }

    private function _getKendaraanByNik($nik)
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "http://10.15.90.192:3110/wrapperKendaraanByNik/$nik",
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

    private function _getKendaraanByNopol($nopol, $source, $requestor_ip) {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "http://10.15.90.192:3110/wrapperKendaraanByNopolJaki/$nopol?source=" .$source,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                "cache-control: no-cache",
                "content-type: application/x-www-form-urlencoded",
                "x-forwarded-for: $requestor_ip"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);
        $objects = json_decode($response, true);

        return $objects;
    }

    public function sppt(Request $request)
    {
        $list = $request->all(["nop", "ktp", "source"]);
        $nop = $list['nop'];
        $source = $list['source'];

        $rules = [
            "nop" => "required|max:18",
            "source" => "required"
        ];

        $messages = [];
        $validator = Validator::make($list, $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 400);
        }

        $objects = DB::select("SELECT (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) AS NOP, THN_PAJAK_SPPT,
            PBB_YG_HARUS_DIBAYAR_SPPT, TGL_LAST_BAYAR, CASE WHEN PBB_YG_HARUS_DIBAYAR_SPPT = 0 THEN 'LUNAS' WHEN PIUTANG_POKOK <= 0 THEN 'LUNAS' ELSE 'BELUM LUNAS' END AS STATUS_PEMBAYARAN  from SYNONYM_V_BIG_BOOK_SPPT
            WHERE (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) = ? AND STATUS_PEMBAYARAN_SPPT != 2
            ORDER BY THN_PAJAK_SPPT DESC",
            [$nop]
        );
        // $totalBill = $query->count();

        // $limit = $request->input('_limit', '10');
        // $start = $request->input('_start', '0');

        $order = 'thn_pajak_sppt';
        $dir = 'desc';

        $totalBill = count($objects);
            // ->offset($start)
            // ->limit($limit)
            // ->orderBy($order, $dir)
            // ->get();

        $result = [];
        foreach ($objects as $key => $pembayaran) {
            $nestedData = [];
            $nestedData['id'] = "$pembayaran->nop$pembayaran->thn_pajak_sppt";
            $nestedData['jenispajakId'] = 13;
            $nestedData['jenis'] = "ketetapan";
            $nestedData['kode'] = $pembayaran->thn_pajak_sppt;
            // $nestedData['kodebayar'] = $pembayaran->kodebayar;
            $nestedData['nop'] = $pembayaran->nop;
            $nestedData['tahun'] = $pembayaran->thn_pajak_sppt;
            $nestedData['jumlah_pbb_yang_harus_dibayar'] = (string) $pembayaran->pbb_yg_harus_dibayar_sppt;
            $nestedData['status'] = $pembayaran->status_pembayaran;
            $nestedData['ntpd'] = "";
            $result[] = $nestedData;
        }

        // Logging
        DB::table('tbl_informasi_sppt')->insert(
            array('nop' => $nop, 'nik' => $list['ktp'], 'source' => $source)
        );

        return response()->json([
            "status" => $totalBill > 0,
            "message" => $totalBill > 0 ? "" : "Data tidak ditemukan",
            "data" => $result
        ])->withHeaders([
            'x-total-count' => $totalBill,
            'x-total-filtered' => $totalBill,
        ]);
    }

    /**
     * Get List Pajak Based On Jenis Pajak
     */
    public function spptdetail(Request $request)
    {
        $list = $request->all(["nop", "tahun_pajak", "source"]);
        $nop = $list['nop'];
        $tahun_pajak = $list['tahun_pajak'];
        $source = $list['source'];
        $rules = [
            "nop" => "required|max:18",
            "tahun_pajak" => "required|numeric",
            "source" => "required"
        ];

        $messages = [];
        $validator = Validator::make($list, $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 400);
        }

        $no_ketetapan = $nop . $tahun_pajak;
        // return json_encode($no_ketetapan);
        $object = MobileInfoSPPT::where('NO_KETETAPAN', $no_ketetapan)->first();
        if (empty($object)) {
            return response()->json([
                "status" => false,
                "message" => "Data tidak ditemukan"
            ], 400);
        }
        $piutang_pokok = (string) (int) $object->piutang_pokok;
        $isPaid = 0;
        if($piutang_pokok <= 0){
            $isPaid = 1;
        }else{
            $isPaid = 0;
        }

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
            "tarif" => (string) (float) $object->tarif,
            "pbb_terhutang" => (string) (int) $object->pbb_terhutang_sppt,
            "pbb_yg_harus_dibayar" => (string) (int) $object->pbb_yg_harus_dibayar_sppt,
            "tgl_jatuh_tempo" => fdate($object->tgl_jatuh_tempo_sppt),
            "alamat_objek" => (string) $object->alamat_op,
            "isPaid" => $isPaid == 1? true : false
        ];


        // Check QRIS Payment Eligibility
        $adminFee = config('bprd.bayar.qris.adminfee');
        $limitQris = config('bprd.bayar.qris.limit');
        $object->tgl_jatuh_tempo_sppt = (new DateTime($object->tgl_jatuh_tempo_sppt))->setTime('23', '59', '59');
        $object->isJatuhTempo = $object->tgl_jatuh_tempo_sppt < new DateTime();

        if ($object->isJatuhTempo == false && ($object->pbb_yg_harus_dibayar_sppt + $adminFee) <= $limitQris && $object->tgl_last_bayar == null) {

            // Construct QR Link
            $dataQR = [
                'nop' => $nop,
                'thn_pajak' => $tahun_pajak
            ];
            $result["urlQris"] = url("/esppt/get_qris_pembayaran/") . '/' . encrypt($dataQR) . "?source=$source";

            $result["isQrisAllowed"] = true;
        } else {
            $result["isQrisAllowed"] = false;
        }

        return response()->json([
            "status" => true,
            "data" => $result
        ]);
    }

    public function daftarsppt(Request $request)
    {
        $list = $request->all([
            'jeniswp',
            'wilayah',
            'nik',
            'npwp',
            'nop',
            'thn_bayar',
            'tgl_bayar',
            'nama',
            'lbm',
            'lbb',
            'jum_sppt',
            'nama_pengunduh',
            'nik_pengunduh',
            'npwp_pengunduh',
            'telp',
            'email',
            'hubungan',
            'setuju_ketentuan'
        ]);

        $rules = [
            'jeniswp' => 'required|in:1,2',
            'nama' => 'required',
            'lbm' => 'required|numeric',
            'lbb' => 'required|numeric',
            'nop' => 'required|numeric|digits:18',
            'nik_pengunduh' => 'required|numeric|digits:16',
            'npwp_pengunduh' => 'required|numeric|digits:15',
            'tgl_bayar' => 'required|date_format:Y-m-d',
            'thn_bayar' => 'required|numeric|digits:4',
            'jum_sppt' => 'required|numeric',
            'telp' => 'digits_between:10,12',
            'email' => 'required|email',
            'hubungan' => 'required|in:wp,ortu,suami,anak,kuasa',
            'setuju_ketentuan' => 'required',
        ];
        $messages = [
            'telp.digits_between' => 'Nomor telepon harus 10 sampai 12 digit',
            'wilayah.in' => 'Wilayah harus dipilih'
        ];

        $validator = Validator::make($list, $rules, $messages);

        $validator->sometimes(['wilayah'], 'required|in:injakarta,outjakarta', function ($input) {
            return $input->jeniswp == 1;
        });

        $validator->sometimes(['nik'], 'required|numeric|digits:16', function ($input) {
            return $input->jeniswp == 1 && $input->wilayah == 'injakarta';
        });

        $validator->sometimes(['npwp'], 'required|numeric|digits:15', function ($input) {
            if ($input->jeniswp == 2) return true;
            return $input->jeniswp == 1 && $input->wilayah == 'outjakarta';
        });

        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 400);
        }

        $jenis_wp = $request->jeniswp;
        $nop = $request->nop;
        $nik = $request->nik;
        $npwp = $request->npwp;
        $nama = $request->nama;
        $luas_bumi = $request->lbm;
        $luas_bangunan = $request->lbb;
        $jum_sppt = remove_mask($request->jum_sppt);
        $njop = remove_mask($request->njop);
        $nama_pengunduh = $request->nama_pengunduh;
        $nama_pengunduh = $request->nama_pengunduh;
        $nik_pengunduh = $request->nik_pengunduh;
        $npwp_pengunduh = $request->npwp_pengunduh;
        $hp_pengunduh = $request->telp;
        $thn_bayar = $request->thn_bayar;
        $tgl_bayar = $request->tgl_bayar;
        $email = $request->email;
        $hubungan = $request->hubungan;
        $wilayah = $request->wilayah;



        #===================proses input to DB================#
        $regsppt = new RegEsppt;
        $regsppt->nop = $nop;
        $regsppt->nama_wp = $nama;
        $regsppt->luas_bumi =  $luas_bumi;
        $regsppt->luas_bangunan = $luas_bangunan;
        $regsppt->JML_PBB_DIBYR_LALU = $jum_sppt;
        $regsppt->nama_pengunduh = $nama_pengunduh;
        $regsppt->nik_pengunduh = $nik_pengunduh;
        $regsppt->npwp_pengunduh = $npwp_pengunduh;
        $regsppt->no_hp = $hp_pengunduh;
        $regsppt->alamat_email = $email;
        $regsppt->status_hub = $hubungan;
        $regsppt->status = 0;
        $regsppt->jenis_wp = $jenis_wp;
        $regsppt->THN_sppt_KONFIRMASI = $thn_bayar;
        $regsppt->tgl_bayar_konfirmasi = $tgl_bayar;
        $regsppt->thn_pajak = date('Y');
        $pajakonlinefiles = config('bprd.pajakonlinefiles');

        if ($jenis_wp == 1) {
            $regsppt->lokasi_wp = $wilayah;
            if ($wilayah == 'injakarta') $regsppt->nik_wp = $nik;
            if ($wilayah == 'outjakarta') $regsppt->npwp_wp = $npwp;
        } else {
            $regsppt->npwp_wp = $npwp;
        }

        $status = false;
        if ($regsppt->save()) {
            $status = true;
        }

        return response()->json([
            "status" => $status,
            "message" => $status ? "Data Berhasil Disimpan" : "Proses gagal.",
        ]);
    }

    public function spptManless(Request $request)
    {
        $list = $request->all(["nop", "ktp", "source"]);
        $nop = $list['nop'];
        $source = $list['source'];

        $rules = [
            "nop" => "required|max:18",
            "source" => "required"
        ];

        $messages = [];
        $validator = Validator::make($list, $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 400);
        }

        if($source != 'MANLESS'){
            return response()->json([
                "status" => false,
                "message" => "Source tidak ditemukan"
            ], 400);
        }

        $objects = DB::select("SELECT 
        (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) AS NOP, 
        THN_PAJAK_SPPT,
        PBB_YG_HARUS_DIBAYAR_SPPT, 
        TGL_LAST_BAYAR, 
        CASE 
            WHEN PBB_YG_HARUS_DIBAYAR_SPPT = 0 THEN 'LUNAS' 
            WHEN PIUTANG_POKOK <= 0 THEN 'LUNAS' 
            ELSE 'BELUM LUNAS' 
        END AS STATUS_PEMBAYARAN,
        NJOP_SPPT,
        NJOPTKP_SPPT,
        TGL_JATUH_TEMPO_PEMBAYARAN,
        JML_BAYAR_POKOK,
        0 AS KENAIKAN,
        0 AS DENDA,
        BUNGA,
        JML_BAYAR_BUNGA,
        (JML_BAYAR_POKOK + JML_BAYAR_BUNGA) AS JUMLAH_PEMBAYARAN,
        NM_WP_SPPT,
        ALAMAT_WP,
        NAMA_OP,
        ALAMAT_OP  
           from SYNONYM_V_BIG_BOOK_SPPT
            WHERE (KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) = ? AND STATUS_PEMBAYARAN_SPPT != 2
            ORDER BY THN_PAJAK_SPPT DESC",
            [$nop]
        );
        // $totalBill = $query->count();

        // $limit = $request->input('_limit', '10');
        // $start = $request->input('_start', '0');

        $order = 'thn_pajak_sppt';
        $dir = 'desc';

        $totalBill = count($objects);
            // ->offset($start)
            // ->limit($limit)
            // ->orderBy($order, $dir)
            // ->get();

        $result = [];
        foreach ($objects as $key => $pembayaran) {
            $nestedData = [];
            $nestedData['id'] = "$pembayaran->nop$pembayaran->thn_pajak_sppt";
            $nestedData['jenispajakId'] = 13;
            $nestedData['jenis'] = "ketetapan";
            $nestedData['kode'] = $pembayaran->thn_pajak_sppt;
            // $nestedData['kodebayar'] = $pembayaran->kodebayar;
            $nestedData['nop'] = $pembayaran->nop;
            $nestedData['nama_wp'] = $pembayaran->nm_wp_sppt;
            $nestedData['alamat_wp'] = $pembayaran->alamat_wp;
            $nestedData['nama_op'] = $pembayaran->nama_op;
            $nestedData['alamat_op'] = $pembayaran->alamat_op;
            $nestedData['tahun'] = $pembayaran->thn_pajak_sppt;
            $nestedData['jumlah_pbb_yang_harus_dibayar'] = (string) $pembayaran->pbb_yg_harus_dibayar_sppt;
            $nestedData['status'] = $pembayaran->status_pembayaran;
            $nestedData['ntpd'] = "";
            $nestedData['tgl_last_bayar'] = $pembayaran->tgl_last_bayar;
            $nestedData['njop'] = $pembayaran->njop_sppt;
            $nestedData['njoptkp'] = $pembayaran->njoptkp_sppt;
            $nestedData['tgl_jatuh_tempo'] = $pembayaran->tgl_jatuh_tempo_pembayaran;
            $nestedData['bayar_pokok'] = $pembayaran->jml_bayar_pokok;
            $nestedData['kenaikan'] = $pembayaran->kenaikan;
            $nestedData['denda'] = $pembayaran->denda;
            $nestedData['bunga'] = $pembayaran->bunga;
            $nestedData['bayar_bunga'] = $pembayaran->jml_bayar_bunga;
            $nestedData['jumlah_pembayaran'] = $pembayaran->jumlah_pembayaran;
            $result[] = $nestedData;
        }

        // Logging
        DB::table('tbl_informasi_sppt')->insert(
            array('nop' => $nop, 'nik' => $list['ktp'], 'source' => $source)
        );

        return response()->json([
            "status" => $totalBill > 0,
            "message" => $totalBill > 0 ? "" : "Data tidak ditemukan",
            "data" => $result
        ])->withHeaders([
            'x-total-count' => $totalBill,
            'x-total-filtered' => $totalBill,
        ]);
    }
}
