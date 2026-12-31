<?php

namespace App\model;

use Illuminate\Database\Eloquent\Model;

class SSPDBPHTBPetugas extends Model
{
    protected $table = 'TBL_SSPD_BPHTB_PETUGAS';
	protected $primaryKey = 'id';
	public $timestamps = false;
	public $sequence = 'SEQ_TBL_SSPD_BPHTB_PETUGAS';

    public function dpetugas() {
        return $this->belongsTo('App\Model\Petugas', 'petugas', 'nik');
    }
}
