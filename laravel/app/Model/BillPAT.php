<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class BillPAT extends Model
{
    protected $table="VW_BILL_PAT";

    const BELUM_DIBAYAR = 'BELUM DIBAYAR';

    public function mbayarpajak(){
        return $this->hasOne('App\Model\MBayarPajak','kode','nomor_skpd');
    }

    public function refPat(){
        return $this->belongsTo('App\Model\RefPAT', 'nopd', 'nopd');
    }
}
