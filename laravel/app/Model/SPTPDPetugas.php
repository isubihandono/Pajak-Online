<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SPTPDPetugas extends Model
{
    protected $table = 'TBL_SPTPD_PETUGAS';
	protected $primaryKey = 'id';
	public $timestamps = false;
	public $sequence = 'SEQ_TBL_SPTPD_PETUGAS';

    public function dpetugas() {
        return $this->belongsTo('App\Model\Petugas', 'petugas', 'nik');
    }
}
