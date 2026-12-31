<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DPersyaratan extends Model
{
    protected $table = 'TBL_D_PERSYARATAN';
    protected $primaryKey = 'persyaratandetilid';
    public $timestamps = false;
    public $sequence = "SEQ_TBL_D_PERSYARATAN";
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function dpersyaratan(){
        return $this->belongsTo('App\Model\MPersyaratan', 'persyaratanid', 'persyaratanid');
    }
}
