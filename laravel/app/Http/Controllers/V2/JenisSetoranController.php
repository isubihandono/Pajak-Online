<?php

namespace App\Http\Controllers\V2;

use App\Model\JenisPajak;
use App\model\RefJenisSetoran;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class JenisSetoranController extends APIController
{

    private function _validasi(Request $request){
        $typePajak = array_keys(JenisPajak::listSp2d());
        $rules = [
            'jenispajak' => ['required', Rule::in($typePajak)],
        ];
        $messages = [];
        $attributes = [
            'jenispajak' => 'Jenis Pajak',
        ];

        $this->validate($request, $rules, $messages, $attributes);
    }

    /**
     * Get Jenis Setoran
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $this->_validasi($request);

        $jenisPajak = JenisPajak::listSp2d($request->jenispajak);

        $jenisSetoran = RefJenisSetoran::findByJenisPajak($jenisPajak['jenispajakid']);

        $result = [];
        foreach ($jenisSetoran as $setoran){
            $result[] = [
                'value' => $setoran->getJenisSetoranIdentifier(),
                "display" => $setoran->deskripsi,
            ];
        }

        return $this->response([
            'status' => true,
            'data' => $result
        ]);
    }
}
