<?php

namespace App\Http\Controllers\V2;

use App\Model\JenisPajak;

class JenisPajakController extends APIController
{
    /**
     * Get Jenis Pajak SETMA
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSetma()
    {
        $jenispajak = JenisPajak::listSp2d();
        $result = [];
        foreach ($jenispajak as $key => $jenis) {
            $result[] = [
                'value' => $key,
                'display' => $jenis['name']
            ];
        }

        return $this->response([
            'status' => true,
            'data'=> $result
        ]);
    }

    /**
     * Get Jenis Pajak SKPD
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSkpd()
    {
        $jenispajak = JenisPajak::listskpd();
        $result = [];
        foreach ($jenispajak as $key => $jenis) {
            $result[] = [
                'value' => $key,
                'display' => $jenis['name']
            ];
        }

        return $this->response([
            'status' => true,
            'data'=> $result
        ]);
    }
}
