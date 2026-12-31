<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class InfoSPTPDSP2D extends Model
{
    protected $table   = 'TBL_INFO_SPTPD_SP2D';
    protected $primaryKey = 'id';
    public $timestamps = false;
    public $sequence = 'SEQ_TBL_INFO_SPTPD_SP2D';

    public function msptpd() {
        return $this->belongsTo('App\Model\MSPTPDSP2D', 'idsptpd', 'id');
    }

    public function refInfo() {
        return $this->belongsTo('App\Model\RefInfoSPTPD', 'kodeinfo', 'kodeinfo');
    }
}
