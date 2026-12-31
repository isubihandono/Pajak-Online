<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DBayarSPTPDSP2D extends Model
{
    protected $table = 'TBL_D_BAYAR_SPTPD_SP2D';
    public $timestamps = false;
    public $sequence = 'SEQ_D_BAYAR_SPTPD_SP2D';

    protected $guarded = [];

	public function fasilitas() {
		return $this->belongsTo('App\Model\RefFasilitas', 'idfasilitas','kdfasilitas');
    }

    public function msptpd() {
        return $this->belongsTo('App\Model\MSPTPDSP2D', 'idsptpd', 'id');
    }
}
