<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DBayarSPTPDPenerangan extends Model
{
    protected $table = 'TBL_D_BAYAR_SPTPD_PENERANGAN';
    public $timestamps = false;
    public $sequence = 'SEQ_D_BAYAR_SPTPD_PENERANGAN';

    protected $guarded = [];

	public function fasilitas() {
		return $this->belongsTo('App\Model\RefFasilitas', 'idfasilitas','kdfasilitas');
    }

    public function msptpd() {
        return $this->belongsTo('App\Model\MSPTPDSP2D', 'idsptpd', 'id');
    }
}
