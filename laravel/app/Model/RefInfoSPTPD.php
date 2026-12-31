<?php

namespace App\model;

use Illuminate\Database\Eloquent\Model;

class RefInfoSPTPD extends Model
{
    protected $table = 'TBL_REF_INFO_SPTPD';
    public $timestamps = false;
    protected $guarded = [];
    public $sequence = "SEQ_TBL_REF_INFO_SPTPD";

    public function jenispajak(){
        return $this->hasOne('App\Model\JenisPajak', 'pajakrefid', 'jenispajak');
    }
}
