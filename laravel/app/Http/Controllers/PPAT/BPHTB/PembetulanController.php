<?php

namespace App\Http\Controllers\PPAT\BPHTB;

use App\Http\Controllers\BPHTB\PembetulanController as BPHTBPembetulanController;

class PembetulanController extends BPHTBPembetulanController
{

    public function _generateRoutePath(){
        return 'ppat';
    }
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:web_ppat');
    }

}
