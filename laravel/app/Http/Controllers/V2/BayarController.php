<?php

namespace App\Http\Controllers\V2;

use App\Helpers\MyHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Model\MBayarPajak;
use App\Model\DBayarPajak;
use App\Model\JenisPajak;
use App\Model\CaraBayarPBB;
use App\Model\MSSPD;
use App\Model\DSSPD;
use App\Model\RefJenisSetoran;
use App\Model\BillSP2D;
use App\Model\BillPAT;
use App\Model\BillPBB;
use App\Model\BillReklame;
use App\Model\RefReklame;
use App\Model\RefSP2D;
use App\Model\RefPBB;
use App\Model\KodeBayarWait;
use App\Model\KodeBayarHistory;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;
use Exception;
use DateTime;
use GuzzleHttp\Client;

class BayarController extends APIController
{
    private function _validasiSetma(Request $request){

        $typePajak = array_keys(JenisPajak::listSp2d());
        $rules = [
            'jenispajak' => ['required', Rule::in($typePajak)],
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
            'nop' => ['required', function ($attribute, $value, $fail) use ($request){
                $nop = MyHelper::formatNopCoretax($value);
                $hasil = RefSP2D::where('nop', $nop)->first();
                if ($hasil){
                    $listJenisPajak = JenisPajak::listSp2d();
                    if (isset($listJenisPajak[$request->jenispajak])){
                        $jenisPajak = $listJenisPajak[$request->jenispajak];
                        if (isset($jenisPajak['id']) && $jenisPajak['id'] != $hasil->kdjenispajak){
                            $fail(":attribute yang anda masukan tidak valid.", ['attribute' => $attribute]);
                        }
                    }
                }
                else $fail(":attribute yang anda masukan tidak valid.", ['attribute' => $attribute]);
            },],
            "pokok" => ["required", "min:1","numeric"],
            "denda" => ["nullable","numeric"],
            "kenaikan" => ["nullable","numeric"],
            "bunga" => ["nullable","numeric"],
            "source" => ["required"],
            "carabayar" => ["required", Rule::exists('TBL_REF_CARA_BAYAR', 'carabayarid')
                    ->where(function ($query) {
                        $query->where('isaktif', "1");
                    }),]
        ];

        $messages = [];
        $attributes = [
            'jenispajak' => 'Jenis Pajak',
            'carabayar' => 'Cara Bayar',
            'pokok' => 'Pokok',
            'bunga' => 'Bunga',
            'denda' => 'Denda',
            'kenaikan' => 'Kenaikan',
            'nop' => 'NOP',
            'tahunpajak' => 'Tahun Pajak',
            "source" => "Source"
        ];

        $this->validate($request, $rules, $messages, $attributes);
    }

    private function _getNilaiSetoranMasa($list){
        $total = 0;
        foreach ($list as $item){
            $total += $item;
        }

        return $total;
    }

    public function postSetma(Request $request){

        $this->_validasiSetma($request);

        $jenisPajak = JenisPajak::listSp2d($request->jenispajak);
        $userid = $this->_getUserId();

        $nop = MyHelper::formatNopCoretax($request->nop);
        $object = ref_sp2d($nop, false);
        $msspd = new MSSPD;
        $msspd->sspdid = sequences('SEQ_SSPD');
        $msspd->pajakuserid = $msspd->sspdid;
        $msspd->masapajak = $request->masapajak;
        $msspd->tahunpajak = $request->tahunpajak;
        $msspd->ipaddress = $request->ip();
        $msspd->noobjekpajak = $nop;

        $result = [
            "status" => false,
            "message" => ["Gagal Buat Kode Bayar."]
        ];

        DB::beginTransaction();
        try{
            if ($success = $msspd->save()) {
                $listSetoran = [
                    'pokok' => 0,
                    'bunga' => 0,
                    'denda' => 0,
                    'kenaikan' => 0,
                ];
                $jenissetoran = RefJenisSetoran::findByJenisPajak($jenisPajak['jenispajakid']);
                foreach ($jenissetoran as $jenis) {
                    $jumlah = 0;
                    foreach (array_keys($listSetoran) as $setoran) {
                        if ($jenis->jenissetoran == $setoran || ($setoran == 'kenaikan' && $jenis->jenissetoran == 'sanksi')) {
                            if ($request->has($setoran)){
                                $jumlah += $request->get($setoran);
                                $listSetoran[$setoran] += $jumlah;
                            }
                        }
                    }

                    $dsspd = new DSSPD;
                    $dsspd->id = sequences('SEQ_SSPD_DETAIL');
                    $dsspd->sspdid = $msspd->sspdid;
                    $dsspd->jenissetoranid = $jenis->jenissetoranid;
                    $dsspd->norekening = $object->kodejenis->kd_rekening;
                    $dsspd->jumlah = $jumlah;
                    $success = $dsspd->save() && $success;
                }

                $mbayarpajak = new MBayarPajak;
                $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
                $mbayarpajak->kodebayar = kodebayar($jenisPajak['koderef']);
                $mbayarpajak->kode = $msspd->sspdid;
                $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
                $mbayarpajak->userid = $userid;
                $mbayarpajak->carabayarid = $request->carabayar;
                $mbayarpajak->status = 0;
                $mbayarpajak->sspd_input = strtoupper($request->source);
                if ($success = $mbayarpajak->save() && $success) {
                    $dbayarpajak = new DBayarPajak;
                    $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
                    $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                    $dbayarpajak->pajakuserid = $userid;
                    $dbayarpajak->nilai = $this->_getNilaiSetoranMasa($listSetoran);
                    $dbayarpajak->thnpajak = $request->tahunpajak;
                    $dbayarpajak->masapajak = $request->masapajak;
                    $dbayarpajak->tanggal = date('Ymd');
                    $dbayarpajak->pokok = $listSetoran['pokok'];
                    $dbayarpajak->bunga = $listSetoran['bunga'];
                    $dbayarpajak->denda = $listSetoran['denda'];
                    $dbayarpajak->sanksi = $listSetoran['kenaikan'];
                    $dbayarpajak->nopd = $object->nop;
                    $dbayarpajak->npwpd = $object->npwp;
                    $dbayarpajak->no_skpd = 0;
                    $dbayarpajak->kd_rekening = $object->kodejenis->kd_rekening;
                    $dbayarpajak->kd_bunga = $object->kodejenis->kd_bunga;
                    $dbayarpajak->kd_denda = $object->kodejenis->kd_denda;
                    $dbayarpajak->kd_sanksi = $object->kodejenis->kd_sanksi;
                    $dbayarpajak->nama_objek = $object->nama_op;
                    $dbayarpajak->alamat_objek = $object->alamat_op;
                    if ($success = $dbayarpajak->save() && $success) {
                        $result = [
                            "status" => true,
                            "message" => ["Kode Bayar Berhasil Disimpan"],
                            "data" => [
                                "kodebayar" => $mbayarpajak->kodebayar,
                                "creation_date" =>  Carbon::createFromFormat('Y-m-d H:i:s', $mbayarpajak->tglpermohonan)->toDate(),
                                "expiry_date" => Carbon::createFromFormat('Y-m-d H:i:s', $mbayarpajak->tglpermohonan)->addDays(config('bprd.kode_bayar_expiry_after'))->toDate()
                            ]
                        ];
                    }
                }
            }

            if ($success){
                DB::commit();
            } else {
                throw new Exception("Gagal Buat Kode Bayar Setoran Masa");
            }
        } catch (Exception $ex) {
            Log::info($ex->getMessage());
            DB::rollBack();
        }

        return $this->response($result);
    }

    public function postSkpd(Request $request){

        $this->_validasiSkpd($request);

        $jenisPajak = JenisPajak::listskpd($request->jenispajak);

        $skpd = $request->nomor;

        $userid = $this->_getUserId();

        if ($userid != 0){
            $existingBayarPajak = KodeBayarWait::where('kode', $request->nomor)
                ->where('userid', $userid)
                ->orderBy('tglpermohonan', 'desc')
                ->first();

            if ($existingBayarPajak) {
                $date = Carbon::createFromFormat('Y-m-d H:i:s', $existingBayarPajak->tglpermohonan);
                $daysToAdd = 14;
                $date = $date->addDays($daysToAdd);
                if (Carbon::now()->lt($date)) {
                    return $this->response([
                        'status' => true,
                        'message' => ['Masih terdapat kode bayar yang aktif dengan kode ' . $existingBayarPajak->kodebayar . ' berlaku s.d ' . $date->format('d-m-Y H:i:s')],
                        'data' => [
                            'kodebayar' => $existingBayarPajak->kodebayar
                        ]
                    ]);
                }
            }
        }

        // handle non sp2d skpd
        if (isset($jenisPajak['type']) && $jenisPajak['type'] != 'SP2D'){
            if ($jenisPajak['type'] === 'Pat'){
                return $this->_generateKodeBayarPAT($request);
            }
            else if ($jenisPajak['type'] === 'Reklame'){
                return $this->_generateKodeBayarReklame($request);
            }
            abort(404);
        }

        $pembayarans = BillSP2D::where('i_skpd', $skpd)
            ->where('status', 'BLM LUNAS')
            ->first();

        $result = [
            "status" => false,
            "message" => ["Gagal Buat Kode Bayar SKPD"]
        ];

        DB::beginTransaction();
        try{
             if ($pembayarans) {
                $nopd = $pembayarans->kodeobjek;

                $dataWp = DB::selectOne("SELECT A.*, ( SELECT B.UNITKERJA from TBL_REF_KANTOR B where B.KODEUNIT_SP2D=A.KODEUNIT ) UNITKERJA from VW_REF_SP2D A WHERE NOP = ?", [$nopd]);
                if (!$dataWp) {
                    throw new Exception("Data Tidak Ditemukan");
                }

                $detailPembayaran = DB::selectOne("SELECT * FROM (
                    SELECT * FROM VW_REF_SP2D a, VW_BILL_SP2D b WHERE
                    STATUS = 'BLM LUNAS' AND
                    a.NOP = b.KODEOBJEK
                    AND i_skpd = ?
                    )a, VW_REF_KODE_JENIS b WHERE a.KDKLASIFIKASI = b.KD_PAJAK", [$skpd]);

                $vw_bill = DB::selectOne("SELECT * FROM VW_BILL_SP2D WHERE i_skpd = ?", [$skpd]);

                $sequenceNextId = DB::selectOne('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL');
                $kodebayar = kodebayar($jenisPajak['koderef']);

                $mbayarpajak = new MBayarPajak;
                $mbayarpajak->bayarpajakid = $sequenceNextId->nextid;
                $mbayarpajak->kodebayar = $kodebayar;
                $mbayarpajak->kode = $skpd;
                $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
                $mbayarpajak->userid = $userid;
                $mbayarpajak->carabayarid = $request->carabayar;
                $mbayarpajak->status = 0;
                $mbayarpajak->sspd_input = strtoupper($request->source);

                if ($success = $mbayarpajak->save()) {
                    $dual_d = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
                    $dbayarpajak = new DBayarPajak;
                    $dbayarpajak->bayarpajakdetilid = $dual_d->nextid;
                    $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                    $dbayarpajak->pajakuserid = $userid;
                    $jml = $vw_bill->pokok + $vw_bill->bunga + $vw_bill->denda + $vw_bill->kenaikan;
                    $tahun_skpd = substr($vw_bill->periode,1,4);
                    $bulan_skpd = substr($vw_bill->periode,5,2);
                    $dbayarpajak->nilai = $jml;
                    $dbayarpajak->thnpajak = $tahun_skpd;
                    $dbayarpajak->masapajak = $bulan_skpd;
                    $dbayarpajak->tanggal = date('Ymd');
                    $dbayarpajak->pokok = $vw_bill->pokok;
                    $dbayarpajak->bunga = $vw_bill->bunga;
                    $dbayarpajak->denda = $vw_bill->denda;
                    $dbayarpajak->sanksi = $vw_bill->kenaikan;
                    $dbayarpajak->nopd = $nopd;
                    $dbayarpajak->npwpd = 0;
                    $dbayarpajak->no_skpd = $skpd;
                    $dbayarpajak->kd_rekening = $detailPembayaran->kd_rekening;
                    $dbayarpajak->kd_bunga = $detailPembayaran->kd_bunga;
                    $dbayarpajak->kd_denda = $detailPembayaran->kd_denda;
                    $dbayarpajak->kd_sanksi = $detailPembayaran->kd_sanksi;
                    $dbayarpajak->nama_objek = $detailPembayaran->nama_op;
                    $dbayarpajak->alamat_objek = $detailPembayaran->alamat_op;
                    if ($success = $dbayarpajak->save() && $success) {
                        $result = [
                            "status" => true,
                            "message" => ["Kode Bayar Berhasil Disimpan"],
                            "data" => [
                                "kodebayar" => $kodebayar,
                                "creation_date" =>  Carbon::createFromFormat('Y-m-d H:i:s', $mbayarpajak->tglpermohonan)->toDate(),
                                "expiry_date" => Carbon::createFromFormat('Y-m-d H:i:s', $mbayarpajak->tglpermohonan)->addDays(config('bprd.kode_bayar_expiry_after'))->toDate()
                            ]
                        ];
                    }
                }

                if ($success){
                    DB::commit();
                } else {
                    throw new Exception("Gagal Buat Kode Bayar SKPD");
                }
            }
        }catch (Exception $ex){
            Log::info($ex->getMessage());
            DB::rollBack();
        }

        return $this->response($result, 200);
    }

    private function _validasiGetSetoranMasa(Request $request){
        $typePajak = array_keys(JenisPajak::listSp2d());
        $rules = [
            'jenispajak' => ['required', Rule::in($typePajak)],
            'nop' => ['required', function ($attribute, $value, $fail) use ($request){
                $nop = MyHelper::formatNopCoretax($value);
                $hasil = RefSP2D::where('nop', $nop)->first();
                if ($hasil){
                    $listJenisPajak = JenisPajak::listSp2d();
                    if (isset($listJenisPajak[$request->jenispajak])){
                        $jenisPajak = $listJenisPajak[$request->jenispajak];
                        if (isset($jenisPajak['id']) && $jenisPajak['id'] != $hasil->kdjenispajak){
                            $fail(":attribute yang anda masukan tidak valid.", ['attribute' => $attribute]);
                        }
                    }
                }
                else $fail(":attribute yang anda masukan tidak valid.", ['attribute' => $attribute]);
            },],
        ];

        $messages = [];
        $attributes = [
            'jenispajak' => 'Jenis Pajak',
            'nop' => 'NOP'
        ];

        $this->validate($request, $rules, $messages, $attributes);
    }

    public function getSetma(Request $request){
        $this->_validasiGetSetoranMasa($request);

        $nop = MyHelper::formatNopCoretax($request->nop);
        $pajak = RefSP2D::where('nop', $nop)->first();

        return $this->response([
            'status' => true,
            'message' => ["NOP Terdaftar."],
            'data' => [
                'nama' => $pajak->nama_op,
                'alamat' => $pajak->alamat_op,
            ]
        ]);
    }

    private function _validasiSkpd(Request $request, $withCaraBayar = true) {
        $listJenisPajak = JenisPajak::listskpd();
        $typePajak = array_keys($listJenisPajak);
        $rules = [
            'jenispajak' => ['required', Rule::in($typePajak)],
            'nomor' => ['required'],
        ];
        if (isset($listJenisPajak[$request->jenispajak])){
            $jenisPajak = $listJenisPajak[$request->jenispajak];
            if ($jenisPajak['type'] === 'SP2D'){
                $rules['nomor'] = ['required',  function ($attribute, $value, $fail) use ($request){
                    $hasil = BillSP2D::where('i_skpd', $value)
                                ->join('vw_ref_sp2d', function($join) {
                                    $join->on('vw_bill_sp2d.kodeobjek', '=', 'vw_ref_sp2d.nop');
                                })
                                //->where('status', 'BLM LUNAS')
                                ->first();

                    if ($hasil){
                        $listJenisPajak = JenisPajak::listskpd();
                        if (isset($listJenisPajak[$request->jenispajak])){
                            $jenisPajak = $listJenisPajak[$request->jenispajak];
                            if (isset($jenisPajak['id']) && $jenisPajak['id'] != $hasil->kdjenispajak){
                                $fail(":attribute yang anda masukan tidak valid.", ['attribute' => $attribute]);
                            }
                            else if (isset($jenisPajak['id']) && $jenisPajak['id'] == $hasil->kdjenispajak && $hasil->status != 'BLM LUNAS'){
                                $fail(":attribute Sudah Dibayar");
                            }
                        }
                    }
                    else $fail(":attribute yang anda masukan tidak valid.", ['attribute' => $attribute]);
                },];
            } else if ($jenisPajak['type'] === 'Pat'){
                $rules['nomor'] = ['required',  function ($attribute, $value, $fail) use ($request){
                    $hasil = BillPAT::where('nomor_skpd', $value)
                                ->orderBy('bulan_skpd', 'desc')
                                ->first();
                    if ($hasil){
                        if ($hasil->status_bayar != 'BELUM DIBAYAR'){
                                $fail(":attribute Sudah Dibayar");
                        }
                    }
                    else $fail(":attribute yang anda masukan tidak valid.", ['attribute' => $attribute]);
                },];
            } else if ($jenisPajak['type'] === 'Reklame'){
                $rules['nomor'] = ['required',  function ($attribute, $value, $fail) use ($request){
                    $hasil = BillReklame::where('no_skpd', $value)
                                ->first();
                    if ($hasil){
                        if ($hasil->status_bayar != 'BELUM DIBAYAR'){
                                $fail(":attribute Sudah Dibayar");
                        }
                    }
                    else $fail(":attribute yang anda masukan tidak valid.", ['attribute' => $attribute]);
                },];
            }
        }
        $messages = [];
        $attributes = [
            'jenispajak' => 'Jenis Pajak',
            'nomor' => 'Nomor SKPD/STPD',
        ];

        if ($withCaraBayar){
            $rules['carabayar'] = ["required", Rule::exists('TBL_REF_CARA_BAYAR', 'carabayarid')
                    ->where(function ($query) {
                        $query->where('isaktif', "1");
                    }),];
            $rules['source'] = ['required'];
            $attributes['carabayar'] = 'Cara Bayar';
            $attributes['source'] = 'Source';
        }

        $this->validate($request, $rules, $messages, $attributes);
    }

    private function _getBillSkpd(Request $request){
        $listJenisPajak = JenisPajak::listskpd();
        $result = [];
        if (isset($listJenisPajak[$request->jenispajak])){
            $jenisPajak = $listJenisPajak[$request->jenispajak];
            if ($jenisPajak['type'] === 'SP2D'){
                $dataBill = BillSP2D::where('i_skpd', $request->nomor)
                        ->join('vw_ref_sp2d', function($join) {
                            $join->on('vw_bill_sp2d.kodeobjek', '=', 'vw_ref_sp2d.nop');
                        })
                        ->where('status', 'BLM LUNAS')
                        ->first();

                $result = [
                    'nama' => $dataBill->nama_op,
                    'alamat' => $dataBill->alamat_op,
                    'jumlah' => $dataBill->pokok + $dataBill->bunga + $dataBill->denda + $dataBill->kenaikan,
                    'pokok' => $dataBill->pokok,
                    'bunga' => $dataBill->bunga,
                    'denda' => $dataBill->denda,
                    'kenaikan' => $dataBill->kenaikan,
                    'jatuh_tempo' => Carbon::createFromFormat('Y-m-d H:i:s',$dataBill->d_jatuh_tempo)->toDate(),
                ];
            } else if ($jenisPajak['type'] === 'Pat'){
                $dataBill = BillPAT::where('nomor_skpd', $request->nomor)
                            ->orderBy('bulan_skpd', 'desc')
                            ->where('status_bayar', BillPAT::BELUM_DIBAYAR)
                            ->first();

                $result = [
                    'nama' => $dataBill->nama_wp,
                    'alamat' => $dataBill->alamat_objek,
                    'jumlah' => $dataBill->jumlah_bayar,
                    'pokok' => $dataBill->jumlah_bayar,
                    'bunga' => 0,
                    'denda' => 0,
                    'kenaikan' => 0,
                    'jatuh_tempo' => Carbon::createFromFormat('Y-m-d H:i:s',$dataBill->tgl_jth_tempo_bayar)->toDate(),
                ];
            } else if ($jenisPajak['type'] === 'Reklame'){
                $dataBill = BillReklame::where('no_skpd', $request->nomor)
                    ->where(function ($query) {
                        $query->where('status_bayar', BillReklame::BELUM_DIBAYAR);
                    })->first();

                $result = [
                    'nama' => $dataBill->pemilik,
                    'alamat' => $dataBill->alamat_pemilik,
                    'jumlah' => $dataBill->total_bayar,
                    'pokok' => $dataBill->total_pajak,
                    'bunga' => $dataBill->tambahan_denda,
                    'denda' => $dataBill->bunga_tlb,
                    'kenaikan' => 0,
                    'jatuh_tempo' => Carbon::createFromFormat('Y-m-d H:i:s',$dataBill->batas_penyetoran)->toDate(),
                ];
            }
        }

        return $result;
    }

    /**
     * Validate apakah nomor skpd sudah jatuh tempo
     */
    private function _validateIsNomorSkpdLewatJatuhTempo($detailSkpd){
        if ($detailSkpd && Carbon::now()->gt($detailSkpd['jatuh_tempo'])){
            return true;
        }

        return false;
    }

    public function getSkpd(Request $request){
        $this->_validasiSkpd($request, false);

        $detailSkpd = $this->_getBillSkpd($request);

        $response = [
            'status' => true,
            'message' => ["Nomor SKPD/STPD terdaftar."],
            'data' => $detailSkpd,
        ];

        return $this->response($response);
    }


    private function _validasiPBB(Request $request){
        $rules = [
            "nop" => ["required", Rule::exists('VW_BILL_PBB', 'NOP')],
            "thn_pajak" => ["required", Rule::exists('VW_BILL_PBB', 'THN_PAJAK_SPPT')],
            "carabayar" => ["required", Rule::exists('TBL_REF_CARA_BAYAR', 'carabayarid')],
            "source" => ["required"]
        ];
        $messages = [];
        $attributes = [
            'nop' => 'NOP',
            'thn_pajak' => 'Tahun Pajak',
            'carabayar' => 'Cara Bayar',
            'source' => 'Source'
        ];

        $this->validate($request, $rules, $messages, $attributes);
    }

    public function postPBB(Request $request){

        $this->_validasiPBB($request);

        $nop = $request->nop;

        $userid = $this->_getUserId();
        $tahun_pajak = $request->thn_pajak;

        if ($userid != 0){
            $existingBayarPajak = KodeBayarWait::where('kode', $nop . $tahun_pajak)
                ->where('userid', $userid)
                ->orderBy('tglpermohonan', 'desc')
                ->first();

            if ($existingBayarPajak) {
                $date = Carbon::createFromFormat('Y-m-d H:i:s', $existingBayarPajak->tglpermohonan);
                $daysToAdd = 14;
                $date = $date->addDays($daysToAdd);
                if (Carbon::now()->lt($date)) {
                    return $this->response([
                            "status" => true,
                            "message" => ['Masih terdapat kode bayar yang aktif dengan kode ' . $existingBayarPajak->kodebayar . ' berlaku s.d ' . $date->format('d-m-Y H:i:s')],
                            "data" => [
                                "kodebayar" => $existingBayarPajak->kodebayar
                            ]
                        ]);
                }
            }
        }

        $pembayarans = BillPBB::where('NOP', $nop)
            ->selectRaw('ROWIDTOCHAR(rowid) as "rowid"')
            ->select('nop', 'thn_pajak_sppt', 'pbb_yg_harus_dibayar_sppt', 'tgl_jatuh_tempo_pembayaran')
            ->where('THN_PAJAK_SPPT', $tahun_pajak)
            ->first();
        //var_dump($pembayarans);
        $result = [
            "status" => false,
            "message" => ["Gagal Buat Kode Bayar PBB"]
        ];

        DB::beginTransaction();
        try{
             if ($pembayarans) {
                $nopd = $pembayarans->nop;

                $dataWp = BillPBB::where('nop', $nopd)->selectRaw('ROWIDTOCHAR(rowid) as "rowid"')
                ->select('nop', 'thn_pajak_sppt', 'pbb_yg_harus_dibayar_sppt', 'tgl_jatuh_tempo_pembayaran')->where('thn_pajak_sppt', $tahun_pajak)->firstOrFail();
                if (!$dataWp) {
                    throw new Exception("Data Tidak Ditemukan");
                }

                $detailPembayaran = DB::selectOne("SELECT
                b.KD_REKENING, b.KD_SANKSI, b.KD_BUNGA, b.KD_DENDA, NULL NOSKPD,
                a.NM_WP NAMA, JALAN_OP || ' ' || BLOK_KAV_NO_OP ALAMAT
                FROM VW_REF_PBB a LEFT JOIN VW_REF_KODE_JENIS b
                ON a.KDJENIS = b.KD_PAJAK
                WHERE a.NOP = '" . $nopd . "'");

                $vw_bill = DB::selectOne("SELECT
                PIUTANG_POKOK POKOK, PIUTANG_BUNGA BUNGA, PIUTANG_SANKSI SANKSI, PIUTANG_DENDA DENDA, JML_BAYAR TOTAL FROM VW_BILL_PBB
                WHERE NOP = '" . $nopd . "' AND THN_PAJAK_SPPT = '" . $tahun_pajak . "'");

                $sequenceNextId = DB::selectOne('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL');
                $kodebayar = kodebayar("14");
                //var_dump($kodebayar);
                $mbayarpajak = new MBayarPajak;
                $mbayarpajak->bayarpajakid = $sequenceNextId->nextid;
                $mbayarpajak->kodebayar = $kodebayar;
                $mbayarpajak->kode = $dataWp->nop . $dataWp->thn_pajak_sppt;
                $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
                $mbayarpajak->userid = $userid;
                $mbayarpajak->carabayarid = $request->carabayar;
                $mbayarpajak->status = 0;
                $mbayarpajak->sspd_input = strtoupper($request->source);

                if ($success = $mbayarpajak->save()) {
                    $dual_d = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
                    $dbayarpajak = new DBayarPajak;
                    $dbayarpajak->bayarpajakdetilid = $dual_d->nextid;
                    $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                    $dbayarpajak->pajakuserid = 0;
                    $dbayarpajak->nilai = $vw_bill->total;
                    $dbayarpajak->thnpajak = $dataWp->thn_pajak_sppt;
                    $dbayarpajak->masapajak = 0;
                    $dbayarpajak->tanggal = date('Ymd');
                    $dbayarpajak->pokok = $vw_bill->pokok;
                    $dbayarpajak->bunga = $vw_bill->bunga;
                    $dbayarpajak->denda = $vw_bill->denda;
                    $dbayarpajak->sanksi = $vw_bill->sanksi;
                    $dbayarpajak->nopd = $nopd;
                    $dbayarpajak->npwpd = 0;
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
                            "message" => "Kode Bayar Berhasil Disimpan",
                            "data" => [
                                "kode_bayar" => $mbayarpajak->kodebayar,
                                "creation_date" =>  Carbon::createFromFormat('Y-m-d H:i:s', $mbayarpajak->tglpermohonan)->toDate(),
                                "expiry_date" => Carbon::createFromFormat('Y-m-d H:i:s', $mbayarpajak->tglpermohonan)->addDays(config('bprd.kode_bayar_expiry_after'))->toDate()
                            ]
                        ];
                    }
                }

                if ($success){
                    DB::commit();
                } else {
                    throw new Exception("Gagal Buat Kode Bayar PBB");
                }
            }
        }catch (Exception $ex){
            Log::info($ex->getMessage());
            DB::rollBack();
        }

        return $this->response($result, 200);
    }

    /*
     *  Generate Kode Bayar SKPD Reklame
     */
    private function _generateKodeBayarReklame(Request $request){
        $skpd = $request->nomor;
        $userid = $this->_getUserId();

        $pembayarans = BillReklame::where('no_skpd', $skpd)
                ->where('status_bayar', BillReklame::BELUM_DIBAYAR)
                ->first();

        $nopd = $pembayarans->nopd;

        $detailPembayaran = RefReklame::with('kodejenis')->where('nomorpenetapan', $skpd)->first();

        $vw_bill = DB::selectOne("SELECT (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)+total_bayar) total_bayar, tambahan_denda, total_pajak, (FUNC_HITUNG_BUNGA_PAJAK(TO_CHAR(TRUNC(BATAS_PENYETORAN),'DDMMYYYY') ,total_bayar)) bunga_tlb FROM VW_BILL_REKLAME WHERE NO_SKPD=?", [$skpd]);

        $kodebayar = kodebayar("8");

        $mbayarpajak = new MBayarPajak;
        $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
        $mbayarpajak->kodebayar = $kodebayar;
        $mbayarpajak->kode = $skpd;
        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
        $mbayarpajak->userid = $userid;
        $mbayarpajak->carabayarid = $request->carabayar;
        $mbayarpajak->status = 0;
        $mbayarpajak->sspd_input = strtoupper($request->source);

        $result = [
            "status" => false,
            "message" => ["Gagal Buat Kode Bayar SKPD"]
        ];

        DB::beginTransaction();
        try{

            if ($success = $vw_bill && $mbayarpajak->save()) {
                $dbayarpajak = new DBayarPajak;
                $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
                $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                $dbayarpajak->pajakuserid = $userid;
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
                $dbayarpajak->no_skpd = $skpd;
                $dbayarpajak->kd_rekening = $detailPembayaran->kodejenis->kd_rekening;
                $dbayarpajak->kd_bunga = $detailPembayaran->kodejenis->kd_bunga;
                $dbayarpajak->kd_denda = $detailPembayaran->kodejenis->kd_denda;
                $dbayarpajak->kd_sanksi = $detailPembayaran->kodejenis->kd_sanksi;
                $dbayarpajak->nama_objek = $detailPembayaran->pemilik;
                $dbayarpajak->alamat_objek = $detailPembayaran->alamat_pemilik;
                if ($success = $dbayarpajak->save() && $success) {
                    $result = [
                        "status" => true,
                        "message" => ["Bayar SKPD/STPD berhasil"],
                        "data" => [
                            "kodebayar" => $mbayarpajak->kodebayar,
                            "creation_date" =>  Carbon::createFromFormat('Y-m-d H:i:s', $mbayarpajak->tglpermohonan)->toDate(),
                            "expiry_date" => Carbon::createFromFormat('Y-m-d H:i:s', $mbayarpajak->tglpermohonan)->addDays(config('bprd.kode_bayar_expiry_after'))->toDate()
                        ]
                    ];
                }
            }

            if ($success){
                DB::commit();
            } else {
                throw new Exception("Gagal Buat Kode Bayar Pajak Reklame");
            }
        } catch (Exception $ex) {
            Log::info($ex->getMessage());
            DB::rollBack();
        }

        return $this->response($result);
    }

    /***
     * Generate Kode Bayar SKPD Pajak Air Tanah
     */
    private function _generateKodeBayarPAT(Request $request){
        $skpd = $request->nomor;
        $userid = $this->_getUserId();

        $pembayarans = BillPAT::where('nomor_skpd', $skpd)
            ->where('status_bayar', BillPAT::BELUM_DIBAYAR)
            ->orderBy('bulan_skpd', 'desc')->first();

        $nopd = $pembayarans->nopd;

        $dataWp = DB::selectOne("SELECT A.*, (SELECT B.UNITKERJA from TBL_REF_KANTOR B where B.KODEUNIT_PAT=A.UNIT_ID ) UNITKERJA from VW_REF_PAT A WHERE NOPD=?" ,[$nopd]);

        if (!$dataWp){
            abort(404);
        }

        $detailPembayaran = DB::selectOne("SELECT
            NULL NPWP, a.NAMA_WP NAMA, a.ALAMAT_OP ALAMAT, '".$skpd."' NOSKPD, b.KD_REKENING, b.KD_SANKSI, b.KD_BUNGA, b.KD_DENDA
            FROM VW_REF_PAT a LEFT JOIN VW_REF_KODE_JENIS b
            ON a.KDJENIS = b.KD_PAJAK
            WHERE a.VAKREG = ?", [$dataWp->vakreg]);

        $vw_bill=DB::selectOne("SELECT jumlah_bayar,tahun_skpd,bulan_skpd FROM VW_BILL_PAT WHERE NOMOR_SKPD=?", [$skpd]);

        $sequenceNextId = DB::selectOne('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL');

        $kodebayar = kodebayar("4");

        $mbayarpajak = new MBayarPajak;
        $mbayarpajak->bayarpajakid = $sequenceNextId->nextid;
        $mbayarpajak->kodebayar = $kodebayar;
        $mbayarpajak->kode = $skpd;
        $mbayarpajak->tglpermohonan = date('Y-m-d H:i:s');
        $mbayarpajak->userid = $userid;
        $mbayarpajak->carabayarid = $request->carabayar;
        $mbayarpajak->status = 0;
        $mbayarpajak->sspd_input = strtoupper($request->source);

        $result = [
            "status" => false,
            "message" => ["Gagal Buat Kode Bayar SKPD"]
        ];

        try{

            if($success = $mbayarpajak->save()) {
                $dual_d = DB::select('SELECT SEQ_M_BAYAR_PAJAK.NEXTVAL AS NEXTID FROM DUAL')[0];
                $dbayarpajak = new DBayarPajak;
                $dbayarpajak->bayarpajakdetilid = $dual_d->nextid;
                $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                $dbayarpajak->pajakuserid = $userid;
                $dbayarpajak->nilai = $vw_bill->jumlah_bayar;
                $dbayarpajak->thnpajak = $vw_bill->tahun_skpd;
                $dbayarpajak->masapajak = (int) $vw_bill->bulan_skpd;
                $dbayarpajak->tanggal = date('Ymd');
                $dbayarpajak->pokok = $vw_bill->jumlah_bayar;
                $dbayarpajak->bunga = 0;
                $dbayarpajak->denda = 0;
                $dbayarpajak->sanksi = 0;
                $dbayarpajak->nopd = $nopd;
                $dbayarpajak->npwpd = 0;
                $dbayarpajak->no_skpd = $skpd;
                $dbayarpajak->kd_rekening = $detailPembayaran->kd_rekening;
                $dbayarpajak->kd_bunga = $detailPembayaran->kd_bunga;
                $dbayarpajak->kd_denda = $detailPembayaran->kd_denda;
                $dbayarpajak->kd_sanksi = $detailPembayaran->kd_sanksi;
                $dbayarpajak->nama_objek = $detailPembayaran->nama;
                $dbayarpajak->alamat_objek = $detailPembayaran->alamat;
                if ($success = $dbayarpajak->save() && $success) {
                    $result = [
                        "status" => true,
                        "message" => ["Bayar SKPD/STPD berhasil"],
                        "data" => [
                            "kodebayar" => $mbayarpajak->kodebayar,
                            "creation_date" =>  Carbon::createFromFormat('Y-m-d H:i:s', $mbayarpajak->tglpermohonan)->toDate(),
                            "expiry_date" => Carbon::createFromFormat('Y-m-d H:i:s', $mbayarpajak->tglpermohonan)->addDays(config('bprd.kode_bayar_expiry_after'))->toDate()
                        ]
                    ];
                }
            }

            if ($success){
                DB::commit();
            } else {
                throw new Exception("Gagal Buat Kode Bayar Pajak PAT");
            }
        } catch (Exception $ex) {
            Log::info($ex->getMessage());
            DB::rollBack();
        }
        return $this->response($result);
    }

    private function _validasiQRISPBB(Request $request){
        $rules = [
            "nop" => ["required", Rule::exists('VW_REF_SAL_SPPT_PBB', 'NOP')],
            "thn_pajak" => ["required", Rule::exists('VW_REF_SAL_SPPT_PBB', 'THN_PAJAK_SPPT')],
            "source" => ["required"]
        ];
        $messages = [];
        $attributes = [
            'nop' => 'NOP',
            'thn_pajak' => 'Tahun Pajak',
            'source' => 'Source'
        ];

        $this->validate($request, $rules, $messages, $attributes);
    }

    public function qris_pembayaran_pbb(Request $request){
        $result = [
            "status" => false,
            "message" => ["Tidak dapat melakukan pembayaran melalui QRIS"]
        ];

        $this->_validasiQRISPBB($request);

        try {
            $nop = $request->nop;
            $thn_pajak = $request->thn_pajak;
            $source = $request->source;

            $data=DB::SELECT( "SELECT * FROM VW_REF_SAL_SPPT_PBB WHERE NOP='$nop' AND THN_PAJAK_SPPT='$thn_pajak'")[0];
            $qrisData = DB::SELECT("SELECT QRIS_RESULT FROM TBL_M_QRIS WHERE PRODUCT_CODE='100085;QR;$nop;$thn_pajak' ORDER BY CREATED_DT DESC");
            $adminFee = config('bprd.bayar.qris.adminfee');
            $limitQris = config('bprd.bayar.qris.limit');
            $qrisResponse = "";

            //var_dump($qrisData);

            // Set jam jatuh tempo ke 23:59
            $data->tgl_jatuh_tempo_sppt = (new DateTime($data->tgl_jatuh_tempo_sppt))->setTime('23', '59', '59');
            // $data->tgl_jatuh_tempo_sppt = (new DateTime('2022-12-01 12:59:59'))->setTime('23', '59', '59');
            $data->isJatuhTempo = $data->tgl_jatuh_tempo_sppt < new DateTime();
            $qrExpiry = custom_date_diff(new DateTime(), $data->tgl_jatuh_tempo_sppt, 'minutes');

            if($data->isJatuhTempo == false && ($data->pbb_yg_harus_dibayar_sppt+$adminFee) <= $limitQris) {
                if(count($qrisData) > 0) {
                    $qrisResponse = json_decode($qrisData[0]->qris_result, true);

                    // Retry to get newer QR when bit 39 response != sukses
                    if(!array_key_exists("39", $qrisResponse) || $qrisResponse["39"] != "00") {
                        $qrisResponse = getQris('913304', '100085', $nop, $qrExpiry, $source, $thn_pajak);
                    }
                } else if(count($qrisData) < 1) {
                    $qrisResponse = getQris('913304', '100085', $nop, $qrExpiry, $source, $thn_pajak);
                }

                if(array_key_exists("status", $qrisResponse) && $qrisResponse["status"] == "error") {
                    $result["message"] = ["Terjadi kesalahan pada service QRIS"];
                }
                else if ($qrisResponse["39"] == "00") {
                    $result = [
                        "status" => true,
                        "data" => [
                            "StringQR" => explode(';',$qrisResponse['61'])[1]
                        ]
                    ];
                }
            }
        } catch(Exception $ex) {
            Log::info($ex->getMessage());
        }

        return $this->response($result);
    }

    private function _validasiBunga(Request $request){
        $listJenisPajak = JenisPajak::listskpd();
        $typePajak = array_keys($listJenisPajak);
        $rules = [
            'jenispajak' => ['required', Rule::in($typePajak)],
            'thn_pajak' => ['required'],
            'masa_pajak' => ['required'],
            'nilai_pokok' => ['required']
        ];

        $messages = [];
        $attributes = [
            'jenispajak' => 'Jenis Pajak',
            'thn_pajak' => 'Tahun Pajak',
            'masa_pajak' => 'Massa Pajak',
            'nilai_pokok' => 'Nilai Pokok'
        ];
        $this->validate($request, $rules, $messages);
    }

    public function hitung_bunga(Request $request)
    {
        $result = [
            "status" => false,
            "message" => ["Pastikan Tahun dan Nilai Pokok hanya angka!!!"]
        ];

        $this->_validasiBunga($request);
        try {
            $tahun_pajak = $request->thn_pajak;
            $masa_pajak = $request->masa_pajak;
            $nilai_pokok = $request->nilai_pokok;

            $getTodayMonth = date('m');
            $getTodayYear = date('Y');
            $resultYear = ($getTodayYear - $tahun_pajak) * 12;
            $resultMonth = ($getTodayMonth - $masa_pajak - 1);
            $interest = ($resultMonth + $resultYear);
            $duedate = false;

            if (date('d') > 15) {
                $workDay = checkHolidayDate(date('15mY'));
                if (date('Y-m-d') > $workDay) {
                    $duedate = true;
                }
            }

            if ($duedate) {
                $interest = $interest + 1;
            }

            $interest = $interest * 2/100;

            if($interest >= 0.48) {
                $interest = 0.48;
            }

            $hasil = $interest * $request->nilai_pokok;
            $hasil = max(0, $hasil);
                $result = [
                    "status" => true,
                    "data" => [
                        "Bunga" => $hasil
                    ]
                ];
        } catch(Exception $ex) {
            Log::info($ex->getMessage());
        }
        return $this->response($result);
    }

    private function _validasiDetailHistory(Request $request){
        $rules = [
            "kodebayar" => ["required"]
        ];
        $messages = [];
        $attributes = [
            'kodebayar' => 'Kode Bayar'
        ];

        $this->validate($request, $rules, $messages, $attributes);
    }

    private function _validasiHistory(Request $request){

        $typePajak = array_keys(JenisPajak::listAll());
        $rules = [
            'statusbayar' => ['nullable', Rule::in(["wait", "paid", "expired"])],
            'order.0' => ['nullable', Rule::in(["nilai"])],
            'order.1' => ['nullable', Rule::in(["asc", 'desc'])],
            'jenispajak' => ['nullable', Rule::in($typePajak)],
            "_start" => "nullable|numeric",
            "_limit" => "nullable|numeric"
        ];
        $messages = [];
        $attributes = [
            'statusbayar' => 'Status Bayar',
            'jenispajak' => 'Jenis Pajak',
            'order.0' => 'Nama Sorting',
            'order.1' => 'Jenis Sorting',
            '_start' => 'Start',
            '_limit' => 'Limit'
        ];

        $this->validate($request, $rules, $messages, $attributes);
    }

    private function _validasiHistoryCoretax(Request $request){

        $typePajak = array_keys(JenisPajak::listAll());
        $rules = [
            'statusbayar' => ['nullable', Rule::in(["wait", "paid", "expired"])],
            'nopd' => ['nullable'],
            'no_skpd' => ['nullable'],
            'tahun' => ['nullable', 'numeric'],
            'order.0' => ['nullable', Rule::in(["nilai", "tglpermohonan"])],
            'order.1' => ['nullable', Rule::in(["asc", 'desc'])],
            'jenispajak' => ['nullable', Rule::in($typePajak)],
            "_start" => "nullable|numeric",
            "_limit" => "nullable|numeric"
        ];
        $messages = [];
        $attributes = [
            'statusbayar' => 'Status Bayar',
            'tahun_pajak' => 'Tahun Pajak',
            'nopd' => 'NOPD',
            'no_skpd' => 'NO SKPD',
            'tahun_pajak' => 'Tahun Pajak',
            'statusbayar' => 'Status Bayar',
            'jenispajak' => 'Jenis Pajak',
            'order.0' => 'Nama Sorting',
            'order.1' => 'Jenis Sorting',
            '_start' => 'Start',
            '_limit' => 'Limit'
        ];

        $this->validate($request, $rules, $messages, $attributes);
    }

    /**
     * Get History Kode Bayar Coretax
     */
    public function history_kodebayar_coretax(Request $request){
        $result = [
            "status" => false,
            "message" => ["Kesalahan Data!!!"]
        ];

        $this->_validasiHistoryCoretax($request);

        try{
            $userid = $this->_getUserId();
            $limit = $request->input('_limit', config("bprd.default_limit"));
            $start = $request->input('_start', 0);
            $jenisPajak = $request->input('jenispajak');
            $statusBayar = $request->input('statusbayar');
            $nopd = $request->input('nopd');
            $no_skpd = $request->input('no_skpd');
            $tahun_pajak = $request->input('tahun_pajak');
            $sorting = $request->input('order', ["nilai", "desc"]);

            $query = KodeBayarHistory::select('NOPD','NO_SKPD', 'KODEBAYAR', 'JENISPAJAK', 'KET_KDBAYAR', 'NILAI', 'TGLPERMOHONAN');

            if ($statusBayar == 'wait') {
                $query->where('KET_KDBAYAR', 'Belum Dibayar');
            } else if ($statusBayar == 'paid') {
                $query->where('KET_KDBAYAR', 'Sudah Dibayar');
            } else if ($statusBayar == 'expired') {
                $query->where('KET_KDBAYAR', 'Kadaluarsa');
            }

            $query->where('userid', $userid);

            if (!empty($tahun_pajak)){
                $query->where('thnpajak', $tahun_pajak);
            }
            if (!empty($nopd)){
                $query->where('nopd', $nopd);
            }
            if (!empty($no_skpd)){
                $query->where('no_skpd', $no_skpd);
            }

            if (!empty($jenisPajak)){
                $detailJenisPajak = JenisPajak::listAll($jenisPajak);
                if (isset($detailJenisPajak['jenispajakid'])){
                    $query->where('jenispajakid', $detailJenisPajak['jenispajakid']);
                }
            }

            $query->where("sspd_input", $request->source);

            $totalPembayaran = $query->count();

            $item = $query->orderBy($sorting[0], $sorting[1])
                ->offset($start)
                ->limit($limit);

            $item = $query->get();

            return $this->response([
                "status" => true,
                "data" => $item
            ])->withHeaders([
                'x-total-count' => intval($totalPembayaran),
                'x-total-filtered' => intval($item->count()),
            ]);
        } catch(Exception $ex) {
            Log::info($ex->getMessage());
        }
        return $this->response($result);
    }

    public function history_kodebayar(Request $request, $type = null)
    {
        $result = [
            "status" => false,
            "message" => ["Kesalahan Data!!!"]
        ];

        $this->_validasiHistory($request);

        try{
            $userid = $this->_getUserId();
            $limit = $request->input('_limit', config("bprd.default_limit"));
            $start = $request->input('_start', 0);
            $jenisPajak = $request->input('jenispajak');
            $statusBayar = $request->input('statusbayar');
            $sorting = $request->input('order', ["nilai", "desc"]);

            $query = KodeBayarHistory::select('NOPD','NO_SKPD', 'KODEBAYAR', 'JENISPAJAK', 'KET_KDBAYAR');

            if ($statusBayar == 'wait') {
                $query->where('KET_KDBAYAR', 'Belum Dibayar');
            } else if ($statusBayar == 'paid') {
                $query->where('KET_KDBAYAR', 'Sudah Dibayar');
            } else if ($statusBayar == 'expired') {
                $query->where('KET_KDBAYAR', 'Kadaluarsa');
            }

            $query->where('userid', $userid);

            if (!empty($jenisPajak)){
                $detailJenisPajak = JenisPajak::listAll($jenisPajak);
                if (isset($detailJenisPajak['jenispajakid'])){
                    $query->where('jenispajakid', $detailJenisPajak['jenispajakid']);
                }
            }

            if ($type !== null){
                $query->where("sspd_input", $type);
            }

            $totalPembayaran = $query->count();

            $item = $query->orderBy($sorting[0], $sorting[1])
                ->offset($start)
                ->limit($limit);

            $item = $query->get();

            return $this->response([
                "status" => true,
                "data" => $item
            ])->withHeaders([
                'x-total-count' => intval($totalPembayaran),
                'x-total-filtered' => intval($item->count()),
            ]);
        } catch(Exception $ex) {
            Log::info($ex->getMessage());
        }
        return $this->response($result);
    }

    public function detail_history_kodebayar(Request $request)
    {
        $response = [
            "status" => false,
            "message" => ["Kode Bayar Tidak Ditemukan."]
        ];

        $this->_validasiDetailHistory($request);

        try{
            $kodeBayar = $request->input('kodebayar');
            $queryKodeBayar = KodeBayarHistory::select('*')->with(['carabayar' => function ($query) {
                $query->with(['petunjukbayar']);
            }])
            ->where('kodebayar', $kodeBayar);

            $result = $queryKodeBayar->firstOrFail();
            $result = $result->toArray();

            $listJenisPajak = JenisPajak::listskpd();
            $nama_pajak = str_replace("Pajak ", "", $result['jenispajak']);

            if (isset($listJenisPajak[strtolower($nama_pajak)])){
                $jenisPajak = $listJenisPajak[strtolower($nama_pajak)];
                if ($jenisPajak['type'] === 'SP2D'){
                    $nop = MyHelper::formatNopCoretax($result['nopd']);
                    $hasil = RefSP2D::where('nop', $nop)->first();
                    $result['nama_objek'] =  $hasil->nama_op;
                    $result['alamat_objek'] =  $hasil->alamat_op;
                } else if ($jenisPajak['type'] === 'Pat'){
                    $hasil = BillPAT::where('NOPD', $result['nopd'])->first();
                    $result['nama_objek'] =  $hasil->nama_wp;
                    $result['alamat_objek'] =  $hasil->alamat_objek;
                } else if ($jenisPajak['type'] === 'Reklame'){
                    $hasil = RefReklame::where('nopd', $result['nopd'])->first();
                    $result['nama_objek'] =  $hasil->pemilik;
                    $result['alamat_objek'] =  $hasil->alamat_pasang;
                }
            }else if($result['jenispajak'] === 'PBB') {
                $hasil = RefPBB::where('nop', $result['nopd'])->first();
                $result['nama_objek'] =  $hasil->nm_wp;
                $result['alamat_objek'] =  $hasil->jalan_op;
            }

            $result['creation_date'] = Carbon::createFromFormat('Y-m-d H:i:s', $result['tglpermohonan'])->toDate();
            $result['expiry_date'] = Carbon::createFromFormat('Y-m-d H:i:s', $result['tglpermohonan'])->addDays(config('bprd.kode_bayar_expiry_after'))->toDate();
            $result['carabayar'] = collect($result['carabayar'])->only('deskripsi', 'petunjukbayar');
            $result['carabayar']['petunjukbayar'] = collect($result['carabayar']['petunjukbayar'])->map(function($item, $key) {
                return $item['deskripsi'];
            });

            $result = collect($result)->forget(['bayarpajakid','tglpermohonan','status','ntpd','sspd_input', 'jenispajakid','userid','carabayarid'])->toArray();

            $response = [
                'status'=> true,
                'message' => ['Kode Bayar Ditemukan.'],
                'data' => $result
            ];

        } catch(Exception $ex) {
            Log::info($ex);
            Log::info($ex->getMessage());
        }

        return $this->response($response);
    }

    private function _validasiDetailRetribusi(Request $request){
        $rules = [
            "no_penetapan" => ["required"]
        ];
        $messages = [];
        $attributes = [
            'no_penetapan' => 'Nomor Penetapan'
        ];

        $this->validate($request, $rules, $messages, $attributes);
    }

    public function getDetailRetribusi(Request $request) {
        $response = [
            "status" => false,
            "message" => ["Nomor Penetapan Tidak Ditemukan."]
        ];

        $this->_validasiDetailRetribusi($request);

        try{
            $no_penetapan = $request->input('no_penetapan');
            $credentials = config('bprd.retribusi.penetapan.token');
            $url = config('bprd.retribusi.penetapan.url');

            $client = new Client([
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $credentials
                ]
            ]);

            $clientResponse = $client->post($url,
                [
                    'body' => json_encode(
                        [
                            'no_penetapan' => $no_penetapan
                        ]
                    )
                ]
            )->getBody()->getContents();

            $decodedResponse = json_decode($clientResponse);

            if ($decodedResponse->data && empty($decodedResponse->error)){
                $response = [
                    "status" => true,
                    "data" => $decodedResponse->data
                ];
            }
        }catch(Exception $ex) {
            Log::info($ex->getMessage());
        }

        return $this->response($response);
    }
}
