<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DBayarSPTPDPBBKB extends Model
{
    protected $table = 'TBL_D_BAYAR_SPTPD_PBBKB';
    public $timestamps = false;
    public $sequence = 'SEQ_TBL_D_BAYAR_SPTPD_PBBKB';

    protected $guarded = [];

    public function msptpd() {
        return $this->belongsTo('App\Model\MSPTPDSP2D', 'idsptpd', 'id');
    }
}
