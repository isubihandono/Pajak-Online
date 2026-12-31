<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class PelayananPetugas extends Model
{
    protected $table = 'TBL_PELAYANAN_PETUGAS';
    public $timestamps = false;
	public $sequence = 'SEQ_TBL_PELAYANAN_PETUGAS';
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function persyaratans() {
        return $this->hasMany('App\Model\Persyaratan', 'pelayananid');
    }

    public function masterpelayanan() {
        return $this->belongsTo('App\Model\MasterPelayanan', 'id', 'idnopelayanan');
    }

    public function datapetugas()
    {
        return $this->hasOne('App\Model\Petugas', 'nik', 'petugas');
    }
}
