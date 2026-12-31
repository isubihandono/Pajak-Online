<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class PdkgSPTPDSP2D extends Model
{
    protected $table = 'TBL_D_PDKG_SPTPD_SP2D';
    public $timestamps = false;
    public $sequence = "SEQ_D_PDKG_SPTPD_SP2D";

    protected $guarded = [];
    
    public function msptpd() {
        return $this->belongsTo('App\Model\MSPTPDSP2D', 'idsptpd', 'id');
    }

    public function refpdkg()
    {
        return $this->belongsTo('App\Model\RefPDKGSPTPD', 'idpendukung', 'id');
    }
}
