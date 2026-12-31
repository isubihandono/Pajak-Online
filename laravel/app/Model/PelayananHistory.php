<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class PelayananHistory extends Model
{
    protected $table = 'TBL_M_PELAYANAN_HIS';
    protected $primaryKey = 'pelayananid';
    public $timestamps = false;
    public $sequence = "SEQ_TBL_M_PELAYANAN";
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function persyaratans() {
        return $this->hasMany('App\Model\Persyaratan', 'pelayananid');
    }
}
