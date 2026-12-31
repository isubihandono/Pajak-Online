<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Model\CaraBayar;


class CaraBayarController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /** Get All Cara Bayar */
    public function index(Request $request)
    {
        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
        $result = [];
        foreach ($carabayar as $key => $cara) {
            $result[$key] = $cara;
            // $result[$key]['child'] = [];
            foreach ($cara->child as $keychild => $child) {
                $result[$key]['child'][$keychild] = $child;
                $result[$key]['child'][$keychild]['petunjukbayar'] = $child->petunjukbayar;
            }
        }

        return response()->json(['data' => $result]);
    }
}
