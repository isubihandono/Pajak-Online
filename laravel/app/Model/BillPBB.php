<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class BillPBB extends Model
{
    protected $table="VW_BILL_PBB_PAJOL";

    public function mbayarpajak(){
        return $this->hasOne('App\Model\MBayarPajak','kode','kode');
    }

    public function refPbb(){
        return $this->belongsTo('App\Model\RefPBB', 'nop', 'nop');
    }
}
