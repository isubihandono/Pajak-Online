<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class BillSP2D extends Model
{
    protected $table = 'VW_BILL_SP2D';
    public $timestamps = false;

    public function pembayaranSP2D() {
        return $this->belongsTo('App\Model\PembayaranSP2D', 'kode', 'sspdid');
    }

    public function refSP2D() {
        return $this->belongsTo('App\Model\RefSP2D', 'kodeobjek', 'nop');
    }
}
