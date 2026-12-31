<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class BillSp2dNtpd extends Model
{
    protected $table = 'VW_BILL_SP2D_NTPD';
    public $timestamps = false;

    // public function pembayaranSP2D() {
    //     return $this->belongsTo('App\Model\PembayaranSP2D', 'kode', 'sspdid');
    // }

    // public function refSP2D() {
    //     return $this->belongsTo('App\Model\RefSP2D', 'kodeobjek', 'nop');
    // }
}
