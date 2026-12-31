<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class BillBPHTB extends Model
{
    protected $table="VW_BILL_BPHTB";

    const BELUM_DIBAYAR = 'BELUM DIBAYAR';

    public function mbayarpajak(){
        return $this->hasOne('App\Model\MBayarPajak','kode','no_ketetapan');
    }
}
