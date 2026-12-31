<?php

namespace App\Http\Controllers\V2;

use Illuminate\Http\Request;
use App\Model\CaraBayar;
use Illuminate\Support\Arr;


class CaraBayarController extends APIController
{

    /** Get All Cara Bayar */
    public function index()
    {
        $carabayar = CaraBayar::with('petunjukbayar')->where('isparent', 1)->where('isaktif', 1)->get();
        $result = [];
        $isQrisAvailable = false;
        foreach ($carabayar as $key => $cara) {
            $result[$key] = [
                'display' => $cara->deskripsi,
            ];

            if (strtolower($cara->deskripsi) == 'qris'){
                $isQrisAvailable = true;
            }

            if (count($cara->child) == 0){
                $result[$key]['value'] = $cara->carabayarid;
            }

            foreach ($cara->child as $keychild => $child) {
                $result[$key]['child'][$keychild] = [
                    'display' => $child->deskripsi,
                    'value' => $child->carabayarid,
                    'petunjukbayar' => $child->petunjukbayar->pluck('deskripsi'),
                ];
            }
        }

        if (!$isQrisAvailable){
            array_unshift($result, [
                'display' => 'Qris',
                'value' => 'qris',
            ]);
        }

        return $this->response([
            'status' => true,
            'data' => $result
        ]);
    }

    public function getQris(){
        return $this->response([
            'status' => true,
            'data' => [
                'display' => 'QRIS',
                'petunjukbayar' => config('bprd.bayar.qris.petunjukbayar')
            ]
        ]);
    }
}
