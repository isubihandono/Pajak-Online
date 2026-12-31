<?php

namespace App\Model;

use Yajra\Oci8\Eloquent\OracleEloquent as Model;

class BillReklame extends Model
{
    protected $table="VW_BILL_REKLAME";

    const BELUM_DIBAYAR = "BELUM DIBAYAR";

    public function mbayarpajak(){
        return $this->hasOne('App\Model\MBayarPajak','kode','no_skpd');
    }

    public function refReklame(){
        return $this->belongsTo('App\Model\RefReklame', 'nopd', 'nopd');
    }
}
