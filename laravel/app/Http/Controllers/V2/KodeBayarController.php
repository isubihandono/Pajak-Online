<?php

namespace App\Http\Controllers\V2;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Model\MBayarPajak;
use App\Model\DBayarPajak;
use App\Model\JenisPajak;
use App\Model\RefSP2D;
use App\Model\RefPBB;
use App\Model\KodeBayarWait;
use App\Model\KodeBayarHistory;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;
use Exception;
use Illuminate\Validation\ValidationException;

class KodeBayarController extends APIController
{
    /**
     * Create a new Validator instance.
     *
     * @param  Illuminate\Http\Request $request
     * @param  array  $rules
     * @param  array  $messages
     * @param  array  $customAttributes
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validate(Request $request, array $rules, array $messages = [], array $customAttributes = [])
    {
        $validator = $this->getValidationFactory()->make(
            $request->all(), $rules, $messages, $customAttributes
        );

        if ($validator->fails()){
            $listErrors = [];
            foreach ($validator->errors()->toArray() as $errors){
                if (count($errors)){
                    foreach ($errors as $err){
                        $listErrors[] = $err;
                    }
                }
            }

            throw new ValidationException($validator, response([
                'status' => false,
                'message' => $listErrors
            ], '422'));
        }

        return $validator;
    }

    private function _getNilaiSetoranMasa($list){
        $total = 0;
        foreach ($list as $item){
            $total += $item;
        }

        return $total;
    }

    private function _validasiBuatKodeBayar(Request $request){
        $typePajak = array_keys(JenisPajak::listSp2d());
        $rules = [
            'list' => ["required", "array", "min:1"],
            'list.*.nop' => ['required', function ($attribute, $value, $fail) use ($request){
                $hasil = RefSP2D::where('nop', $value)->first();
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
            'list.*.jenispajak' => ['required', Rule::in($typePajak)],
            'list.*.kode' => ['required'],
            'list.*.pokok' => ['required', 'integer'],
            'list.*.bunga' => ['required', 'integer'],
            'list.*.sanksi' => ['required', 'integer'],
            'list.*.denda' => ['required', 'integer'],
            'list.*.masapajak' => ['required', 'integer'],
            'list.*.tahunpajak' => ['required', 'integer'],
            'list.*.no_skpd' => ['nullable'],
            'list.*.carabayar' => ['nullable', 'integer'],
            'list.*.tglpermohonan' => ['nullable', 'date'],
        ];

        $messages = [];
        $attributes = [
            'jenispajak' => 'Jenis Pajak',
            'nop' => 'NOP'
        ];

        return $this->validate($request, $rules, $messages, $attributes)->validated();
    }

    public function postBuatKodeBayar(Request $request){

        $validasiData = $this->_validasiBuatKodeBayar($request);

        $collectionData = collect($validasiData['list']);
        $listNop = $collectionData->groupBy('nop');

        $listNop = RefSP2D::with('kodejenis')->whereIn('nop', $listNop->keys())->get();

        $userid = $this->_getUserId();

        $result = [
            "status" => false,
            "message" => ["Gagal Buat Kode Bayar."]
        ];

        DB::beginTransaction();
        try{
            $listResponse = [];
            foreach ($collectionData as $data){
                $data['carabayar'] = $data['carabayar'] ?? 4;
                $data['no_skpd'] = $data['no_skpd'] ?? 0;
                $data['tglpermohonan'] = $data['tglpermohonan'] ?? date('Y-m-d H:i:s');

                $jenisPajak = JenisPajak::listSp2d($data['jenispajak']);
                $object = $listNop->firstWhere('nop', $data['nop']);

                if ($object == null){
                    $result["status"] = 400;
                    throw new Exception("Objek Pajak tidak ditemukan di VW_REF_SP2D");
                }else if ($object && $object->kodejenis == null){
                    throw new Exception("Kode Rekening Jenis Pajak tidak ditemukan di VW_REF_KODE_JENIS");
                }

                $listSetoran = [
                    'pokok' => $data['pokok'],
                    'bunga' => $data['bunga'],
                    'denda' => $data['denda'],
                    'sanksi' => $data['sanksi'],
                ];

                $mbayarpajak = new MBayarPajak;
                $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
                $mbayarpajak->kodebayar = kodebayar($jenisPajak['koderef']);
                $mbayarpajak->kode = $data['kode'];
                $mbayarpajak->tglpermohonan = $data['tglpermohonan'];
                $mbayarpajak->userid = $userid;
                $mbayarpajak->carabayarid = $data['carabayar'];
                $mbayarpajak->status = 0;
                if(!empty($data['jenisPelayanan'])) {
                    if($data['jenisPelayanan'] == 'ANGSURAN') {
                        $sspd_input = 'CTAS';
                    } else if($data['jenisPelayanan'] == 'PAKSA') {
                        $sspd_input = 'CPAK';
                    } else {
                        $sspd_input = 'CT';
                    }
                } else {
                    $sspd_input = 'CT';
                }
                $mbayarpajak->sspd_input = $sspd_input;
                if ($success = $mbayarpajak->save()) {
                    $dbayarpajak = new DBayarPajak;
                    $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
                    $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                    $dbayarpajak->pajakuserid = $userid;
                    $dbayarpajak->nilai = $this->_getNilaiSetoranMasa($listSetoran);
                    $dbayarpajak->thnpajak = $data['tahunpajak'];
                    $dbayarpajak->masapajak = $data['masapajak'];
                    $dbayarpajak->tanggal = date('Ymd');
                    $dbayarpajak->pokok = $listSetoran['pokok'];
                    $dbayarpajak->bunga = $listSetoran['bunga'];
                    $dbayarpajak->denda = $listSetoran['denda'];
                    $dbayarpajak->sanksi = $listSetoran['sanksi'];
                    $dbayarpajak->nopd = $object->nop;
                    $dbayarpajak->npwpd = $object->npwp;
                    $dbayarpajak->no_skpd = $data['no_skpd'];
                    $dbayarpajak->kd_rekening = $object->kodejenis->kd_rekening;
                    $dbayarpajak->kd_bunga = $object->kodejenis->kd_bunga;
                    $dbayarpajak->kd_denda = $object->kodejenis->kd_denda;
                    $dbayarpajak->kd_sanksi = $object->kodejenis->kd_sanksi;
                    $dbayarpajak->nama_objek = $object->nama_op;
                    $dbayarpajak->alamat_objek = $object->alamat_op;
                    $success = $success && $dbayarpajak->save();

                    if ($success){
                        $listResponse[] = [
                            "kodebayar" => $mbayarpajak->kodebayar,
                            "creation_date" =>  Carbon::createFromFormat('Y-m-d H:i:s', $mbayarpajak->tglpermohonan)->toDate(),
                        ];
                    }
                }
            }

            if ($success){
                $result = [
                    "status" => true,
                    "message" => ["Kode Bayar Berhasil Disimpan"],
                    "data" => $listResponse
                ];

                DB::commit();
            } else {
                throw new Exception("Gagal Buat Kode Bayar");
            }
        } catch (Exception $ex) {
            Log::info($ex);
            $result['message'][] = $ex->getMessage();
            DB::rollBack();
        }

        return $this->response($result);
    }

    public function postKodebayarPaksa(Request $request){
        $data = $request->list;
        $result = [];
        $detailPembayaran = $detailPembayaran = DB::table('VW_REF_KODE_JENIS')
        ->where('KD_PAJAK', '1400')->get();
        $detailPembayaran = $detailPembayaran[0];
        foreach ($data as $dt){
            if ($dt['jenispajak'] == 14){
                $object = RefPBB::where('NOP', $dt['nop'])->first();
    
                if(!empty($object)){
                    DB::beginTransaction();
                    try {
                        $listResponse = [];
                        $userid = $this->_getUserId();
                        $dt['carabayar'] = $dt['carabayar'] ?? 4;
                        $dt['no_skpd'] = $dt['no_skpd'] ?? 0;
                        $dt['tglpermohonan'] = $dt['tglpermohonan'] ?? date('Y-m-d H:i:s');
                        $listSetoran = [
                            'pokok' => $dt['pokok'],
                            'bunga' => $dt['bunga'],
                            'denda' => $dt['denda'],
                            'sanksi' => $dt['sanksi'],
                        ];

    
                        $mbayarpajak = new MBayarPajak;
                        $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
                        $mbayarpajak->kodebayar = kodebayar(14);
                        $mbayarpajak->kode = $dt['kode'];
                        $mbayarpajak->tglpermohonan = $dt['tglpermohonan'];
                        $mbayarpajak->userid = $userid;
                        $mbayarpajak->carabayarid = $dt['carabayar'];
                        $mbayarpajak->status = 0;
    
                        $sspd_input = 'CT';
                        if(!empty($dt['jenisPelayanan'])) {
                            $sspd_input = ($dt['jenisPelayanan'] == 'ANGSURAN') ? 'CTAS' : 'CPAK';
                        }
                        
    
                        $mbayarpajak->sspd_input = $sspd_input;
                        if ($success = $mbayarpajak->save()) {
                            $dbayarpajak = new DBayarPajak;
                            $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
                            $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                            $dbayarpajak->pajakuserid = $userid;
                            $dbayarpajak->nilai = $this->_getNilaiSetoranMasa($listSetoran);
                            $dbayarpajak->thnpajak = $dt['tahunpajak'];
                            $dbayarpajak->masapajak = $dt['masapajak'];
                            $dbayarpajak->tanggal = date('Ymd');
                            $dbayarpajak->pokok = $listSetoran['pokok'];
                            $dbayarpajak->bunga = $listSetoran['bunga'];
                            $dbayarpajak->denda = $listSetoran['denda'];
                            $dbayarpajak->sanksi = $listSetoran['sanksi'];
                            $dbayarpajak->nopd = $object->nop;
                            $dbayarpajak->npwpd = 0;
                            $dbayarpajak->no_skpd = $dt['no_skpd'];

                            // Mengganti baris berikut
                            $dbayarpajak->kd_rekening = $detailPembayaran->kd_rekening;
                            // $dbayarpajak->kd_rekening = '4111401';
                            
                            // Mengganti baris berikut
                            $dbayarpajak->kd_bunga = $detailPembayaran->kd_bunga;
                            // $dbayarpajak->kd_bunga = '4149713001';
    
                            // Mengganti baris berikut
                            $dbayarpajak->kd_denda = $detailPembayaran->kd_denda;
                            // $dbayarpajak->kd_denda = '4149713002';
    
                            // Mengganti baris berikut
                            $dbayarpajak->kd_sanksi = $detailPembayaran->kd_sanksi;
                            // $dbayarpajak->kd_sanksi = '4149713003';
    
                            $dbayarpajak->nama_objek = $dt['no_skpd'];
                            // $dbayarpajak->alamat_objek = 'asem';
                            $dbayarpajak->alamat_objek = $object->jalan_op ?? ''.$object->blok_kav_no_op ?? ''. $object->rt_op ?? ''. $object->rw_op ?? '-'. $object->kota_op ?? '-'. $object->kecamatan_op ?? '-'. $object->kelurahan_op ?? '-';
                            
                            $success = $success && $dbayarpajak->save();
                            
                            if ($success){
                                $listResponse[] = [
                                    "kodebayar" => $mbayarpajak->kodebayar,
                                    "creation_date" =>  Carbon::createFromFormat('Y-m-d H:i:s', $mbayarpajak->tglpermohonan)->toDate(),
                                ];
                            }
                        }
    
                        if ($success){
                            $result = [
                                "status" => true,
                                "message" => ["Kode Bayar Berhasil Disimpan"],
                                "data" => $listResponse
                            ];

                            DB::commit();

                        } else {            
                            throw new Exception("Gagal Buat Kode Bayar");
                        }
                    } catch (Exception $ex) {
                        Log::error($ex);
                        $result['message'][] = $ex->getMessage();
                        DB::rollBack();
                    }
                }
            } elseif ($dt['jenispajak'] == 8) {
                // $object = RefPBB::where('NOP', $dt['nop'])->first();
                $object = DB::table('vw_ref_reklame_baru')->where('nopd', $dt['nop'])->first();
    
                if(!empty($object)){
                    DB::beginTransaction();
                    try {
                        $listResponse = [];
                        $userid = $this->_getUserId();
                        $dt['carabayar'] = $dt['carabayar'] ?? 4;
                        $dt['no_skpd'] = $dt['no_skpd'] ?? 0;
                        $dt['tglpermohonan'] = $dt['tglpermohonan'] ?? date('Y-m-d H:i:s');
                        $listSetoran = [
                            'pokok' => $dt['pokok'],
                            'bunga' => $dt['bunga'],
                            'denda' => $dt['denda'],
                            'sanksi' => $dt['sanksi'],
                        ];

    
                        $mbayarpajak = new MBayarPajak;
                        $mbayarpajak->bayarpajakid = sequences('SEQ_M_BAYAR_PAJAK');
                        $mbayarpajak->kodebayar = kodebayar(14);
                        $mbayarpajak->kode = $dt['kode'];
                        $mbayarpajak->tglpermohonan = $dt['tglpermohonan'];
                        $mbayarpajak->userid = $userid;
                        $mbayarpajak->carabayarid = $dt['carabayar'];
                        $mbayarpajak->status = 0;
    
                        $sspd_input = 'CT';
                        if(!empty($dt['jenisPelayanan'])) {
                            $sspd_input = ($dt['jenisPelayanan'] == 'ANGSURAN') ? 'CTAS' : 'CPAK';
                        }
                        
    
                        $mbayarpajak->sspd_input = $sspd_input;
                        if ($success = $mbayarpajak->save()) {
                            $dbayarpajak = new DBayarPajak;
                            $dbayarpajak->bayarpajakdetilid = sequences('SEQ_M_BAYAR_PAJAK');
                            $dbayarpajak->bayarpajakid = $mbayarpajak->bayarpajakid;
                            $dbayarpajak->pajakuserid = $userid;
                            $dbayarpajak->nilai = $this->_getNilaiSetoranMasa($listSetoran);
                            $dbayarpajak->thnpajak = $dt['tahunpajak'];
                            $dbayarpajak->masapajak = $dt['masapajak'];
                            $dbayarpajak->tanggal = date('Ymd');
                            $dbayarpajak->pokok = $listSetoran['pokok'];
                            $dbayarpajak->bunga = $listSetoran['bunga'];
                            $dbayarpajak->denda = $listSetoran['denda'];
                            $dbayarpajak->sanksi = $listSetoran['sanksi'];
                            $dbayarpajak->nopd = $object->nopd;
                            $dbayarpajak->npwpd = 0;
                            $dbayarpajak->no_skpd = $dt['no_skpd'];

                            // Mengganti baris berikut
                            $dbayarpajak->kd_rekening = $detailPembayaran->kd_rekening;
                            // $dbayarpajak->kd_rekening = '4111401';
                            
                            // Mengganti baris berikut
                            $dbayarpajak->kd_bunga = $detailPembayaran->kd_bunga;
                            // $dbayarpajak->kd_bunga = '4149713001';
    
                            // Mengganti baris berikut
                            $dbayarpajak->kd_denda = $detailPembayaran->kd_denda;
                            // $dbayarpajak->kd_denda = '4149713002';
    
                            // Mengganti baris berikut
                            $dbayarpajak->kd_sanksi = $detailPembayaran->kd_sanksi;
                            // $dbayarpajak->kd_sanksi = '4149713003';
    
                            $dbayarpajak->nama_objek = $dt['no_skpd'];
                            // $dbayarpajak->alamat_objek = 'asem';
                            $dbayarpajak->alamat_objek = $object->alamat_op ?? '-';
                            
                            $success = $success && $dbayarpajak->save();
                            
                            if ($success){
                                $listResponse[] = [
                                    "kodebayar" => $mbayarpajak->kodebayar,
                                    "creation_date" =>  Carbon::createFromFormat('Y-m-d H:i:s', $mbayarpajak->tglpermohonan)->toDate(),
                                ];
                            }
                        }
    
                        if ($success){
                            $result = [
                                "status" => true,
                                "message" => ["Kode Bayar Berhasil Disimpan"],
                                "data" => $listResponse
                            ];

                            DB::commit();

                        } else {            
                            throw new Exception("Gagal Buat Kode Bayar");
                        }
                    } catch (Exception $ex) {
                        Log::error($ex);
                        $result['message'][] = $ex->getMessage();
                        DB::rollBack();
                    }
                }
            } 
        }
    
        return $this->response($result);
    }
    
  
}
