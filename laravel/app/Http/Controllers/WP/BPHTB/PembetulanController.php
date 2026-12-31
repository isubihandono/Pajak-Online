<?php

namespace App\Http\Controllers\WP\BPHTB;

use App\Http\Controllers\BPHTB\PembetulanController as BPHTBPembetulanController;

class PembetulanController extends BPHTBPembetulanController
{

    protected $_routePath = 'wp';
    protected $routeHome = 'wp/objekpajak/bphtbv2';

    protected function _generateRoutePath(){
        return 'wp';
    }
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:web');
    }

}
