<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Persyaratan extends Model
{
    protected $table = 'TBL_M_PERSYARATAN';
    protected $primaryKey = 'persyaratanid';
    public $timestamps = false;
    public $sequence = "SEQ_TBL_M_PERSYARATAN";
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function pelayanan() {
        return $this->belongsTo('App\Model\Pelayanan', 'pelayananid');
    }

    public function jenispajak() {
        return $this->hasOne('App\Model\JenisPajak', 'jenispajakid', 'jenispersyaratan');
    }

    public function dpersyaratan(){
        return $this->hasMany('App\Model\DPersyaratan', 'persyaratanid', 'persyaratanid');
    }
}
