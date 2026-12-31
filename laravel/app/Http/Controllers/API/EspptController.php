<?php

namespace App\Http\Controllers\API;

use App\Helpers\RiwayatUnduhanEsppt;
use App\Http\Controllers\wp\EspptController as BaseEspptController;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use App\Model\RegEsppt;
use DB;

class EspptController extends BaseEspptController
{
    use RiwayatUnduhanEsppt;

    private $_hubungan = [
        '1' => [
            ["value" => "wajib pajak sendiri", "display" => 'Wajib Pajak Sendiri'],
            ["value" => "orang tua", "display" => 'Orang Tua'],
            ["value" => "suami istri", "display" => 'Suami/Istri'],
            ["value" => "anak", "display" => 'Anak'],
            ["value" => "kuasa", "display" => 'Kuasa']
        ],
        '2' => [
            ["value" => "wajib pajak sendiri", "display" => 'Wajib Pajak Sendiri'],
            ["value" => "kuasa", "display" => 'Kuasa']
        ]
    ];
    private $_listJenisWp = ['1', '2'];


    protected function _validateInputEsppt(Request $request)
    {
        $v = Validator::make(
            $request->all(),
            [
                'source' => 'required',
                'nop' => 'required',
                'telp' => 'required|digits_between:10,13',
                'jeniswp' => ['required', Rule::in($this->_listJenisWp)],
                'hubungan' => ['required'],
                'nama' => 'required',
                'thn_sppt' => 'required|numeric',
                'email' => 'required|email',
            ],
            [
                'telp.digits_between' => 'Nomor telepon harus 10 sampai 13 digit',
            ]
        );

        $v->sometimes('wilayah', 'required|in:injakarta,outjakarta', function ($input) {
            return true;
        });

        $v->sometimes('nik', 'required|digits:16', function ($input) {
            // return $input->jeniswp != 2 && $input->wilayah != 'outjakarta';
            return $input->jeniswp == 1;

        });
        $v->sometimes('nama_pengunduh', 'required', function ($input) {
            return $input->jeniswp == 1;
        });
        $v->sometimes('alamat', 'required', function ($input) {
            return $input->jeniswp == 1;
        });
        $v->sometimes('rt', 'required', function ($input) {
            return $input->jeniswp == 1;
        });
        $v->sometimes('rw', 'required', function ($input) {
            return $input->jeniswp == 1;
        });
        $v->sometimes('kelurahan', 'required', function ($input) {
            return $input->jeniswp == 1;
        });
        $v->sometimes('kecamatan', 'required', function ($input) {
            return $input->jeniswp == 1;
        });
        $v->sometimes('kabkot', 'required', function ($input) {
            return $input->jeniswp == 1;
        });
        $v->sometimes('provinsi', 'required', function ($input) {
            return $input->jeniswp == 1;
        });
        $v->sometimes('npwp', 'required|digits:15', function ($input) {
            if ($input->jeniswp == 2) return true;
            // return $input->jeniswp == 1 && $input->wilayah == 'outjakarta';
        });
        $v->validate();
    }

    public function input(Request $request)
    {
        try {
            return parent::input($request);
        } catch (ValidationException $error) {
            return response()->json([
                "status" => false,
                "message" => collect(array_values($error->validator->errors()->toArray()))
                    ->map(function($val) {
                        return implode(", ", $val);
                    })
            ], 400);
        }
    }

    protected function _response($validateSPPT)
    {
        if ($validateSPPT["valid"] === false) {
            return response()->json([
                "status" => false,
                "message" => $validateSPPT["message"]
            ], 400);
        } else {
            return response()->json([
                "status" => true,
                "message" =>
                "Terima kasih Anda sudah melakukan Registrasi E-SPPT di Pajak Online DKI Jakarta." . "<br/>" .
                    "Mohon menunggu verifikasi sistem untuk data yang telah anda input." . "<br/>" .
                    "Apabila verifikasi berhasil kami akan mengirimkan E-SPPT ke alamat email pengunduh, namun jika gagal kami akan mengirimkan pesan kesalahan data pada email pengunduh.",
                "data" => [
                    "link" => $validateSPPT["link_download"],
                ]
            ], 200);
        }
    }

    public function hubunganPengunduh(Request $request)
    {
        $rules = [
            'jeniswp' => ['required', Rule::in($this->_listJenisWp)],
        ];
        $validator = Validator::make($request->all(['jeniswp']), $rules);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 200);
        }

        $reponse = [
            "status" => true,
            "data" => []
        ];

        if (isset($this->_hubungan[$request->jeniswp])) {
            $reponse['data'] = $this->_hubungan[$request->jeniswp];
        }

        return response()->json($reponse, 200);
    }

    public function riwayatUnduh(Request $request)
    {
        $request->merge(['alamatemail' => strtolower($request->alamatemail)]);
        $rules = [
            'alamatemail' => ['required', 'email'],
        ];

        $validator = Validator::make($request->all(['alamatemail']), $rules);
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ], 400);
        }

        $totalEsppt = RegEsppt::select('nop','thn_pajak', DB::raw('MAX(tgl_kirim) as tgl_kirim'))
                    ->where('alamat_email', $request->alamatemail)
                    ->where('status', 'berhasil')
                    ->groupBy('NOP','THN_PAJAK')
                    ->toBase()
                    ->getCountForPagination();

        $totalFiltered = $totalEsppt;

        $order = 'tgl_kirim';
        $dir = 'desc';

        $riwayat_esppt_query = RegEsppt::select('TBL_REGISTER_ESPPT.nop','TBL_REGISTER_ESPPT.thn_pajak', DB::raw('MAX(TBL_REGISTER_ESPPT.tgl_kirim) as tgl_kirim'), 'vw_ref_pbb.jalan_op', 'vw_ref_pbb.blok_kav_no_op')
            ->where('TBL_REGISTER_ESPPT.alamat_email', $request->alamatemail)
            ->join('vw_ref_pbb', function($join) {
                $join->on('tbl_register_esppt.nop', '=', 'vw_ref_pbb.nop');
            })
            ->where('TBL_REGISTER_ESPPT.status', 'berhasil')
            ->groupBy('TBL_REGISTER_ESPPT.NOP','TBL_REGISTER_ESPPT.THN_PAJAK', 'vw_ref_pbb.jalan_op', 'vw_ref_pbb.blok_kav_no_op');

        $riwayat_esppt = $riwayat_esppt_query
            ->orderBy($order, $dir)
            ->get();

        $totalFiltered = $riwayat_esppt_query->toBase()->getCountForPagination();

        $condition = $this->_getConditionVersiCetakan($riwayat_esppt);
        $listCetakan = $this->_getVersiCetakan($condition);
        $riwayat_esppt = $this->_getRiwayatEsppt($riwayat_esppt, $listCetakan);

        return response()->json([
            "data" => $riwayat_esppt
        ])->withHeaders([
            'x-total-count' => intval($totalEsppt),
            'x-total-filtered' => intval($totalFiltered),
        ]);
    }

    // Remove unnecessary data then add encrypted_nop_thn_pajak, link_download
    protected function _getRiwayatEsppt($riwayatEsppt, $listVersiCetakan = []){
        $result = [];
        foreach ($riwayatEsppt as $idx => $esppt){
            $temp = new RegEsppt;
            $temp->rn = $idx+1;
            $temp->nop = $esppt->nop;
            $temp->thn_pajak = $esppt->thn_pajak;
            $temp->tgl_kirim = $esppt->tgl_kirim;

            $dataCetakan = [ 'nop' => $esppt->nop, 'thn_pajak' => $esppt->thn_pajak];
            if ($esppt->thn_pajak > $this->_tahunVersiLama){
                $key = implode('_', $dataCetakan);
                if (isset($listVersiCetakan[$key])){
                    $dataCetakan['versi_cetakan'] = $listVersiCetakan[$key];
                }
            }

            $temp->alamat_op =  $esppt->jalan_op ." " .$esppt->blok_kav_no_op;
            $encrypted_nop_thn_pajak = encrypt($dataCetakan);
            $temp->link_download = url("/esppt/download_esppt/") . "/" . $encrypted_nop_thn_pajak;
            $temp->riwayat_unduh = RegEsppt::select("nama_pengunduh", "tgl_kirim as tgl_unduh")
                ->where(['nop' => $esppt->nop, 'thn_pajak' => $esppt->thn_pajak, 'status' => 'berhasil'])
                ->orderBy('tgl_kirim', 'desc')->get();

            $result[] = $temp;
        }

        return $result;
    }

    public function input_esppt_internal(Request $request)
    {
        try {
            return parent::input_esppt_internal($request);
        } catch (ValidationException $error) {
            return response()->json([
                "status" => false,
                "message" => collect(array_values($error->validator->errors()->toArray()))
                    ->map(function($val) {
                        return implode(", ", $val);
                    })
            ], 400);
        }
    }
}
