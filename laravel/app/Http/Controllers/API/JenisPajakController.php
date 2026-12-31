<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Model\JenisPajak;

class JenisPajakController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /**
     * Get Jenis Pajak
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $jenispajak = JenisPajak::allowed(['jenispajakid as id', 'jenispajak', 'keterangan', 'namalabel'])->get()->toArray();
        $result = [];
        $listSenma = [5, 6, 7, 10];
        $listSp2d = JenisPajak::sp2d();
        foreach ($jenispajak as $key => $jenis) {
            $result[$key] = $jenis;
            $result[$key]['isSenma'] = in_array($jenis['id'], $listSenma);
            $result[$key]['isSp2d'] = in_array($jenis['id'], $listSp2d);
        }

        return response()->json(['data' => $result]);
    }
}
