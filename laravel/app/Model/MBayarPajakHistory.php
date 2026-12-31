<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MBayarPajakHistory extends Model
{
    protected $table = 'TBL_M_BAYAR_PAJAK_HISTORY';
    protected $primaryKey = 'bayarpajakid';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function dbayarpajak() { //padahal ini ke D_BAYAR_PAJAK_HISTORY
        return $this->hasOne('App\Model\DBayarPajakHistory', 'bayarpajakid');
    }

    public function bphtb() {
        return $this->belongsTo('App\Model\BPHTB', 'kode', 'kodedaftar');
    }

    public function carabayar() {
        return $this->belongsTo('App\Model\CaraBayar', 'carabayarid');
    }

    public function pembayaran() {
        return $this->belongsTo('App\Model\PembayaranKodeBayar', 'kodebayar', 'kd_bayar');
    }

    // public function pembayaransp2d() {
    //     return $this->belongsTo('App\Model\PembayaranSP2D', 'kode', 'sspdid');
    // }

    // public function sspd_pbbkb() {
    //     return $this->belongsTo('App\Model\MSSPD', 'kode', 'sspdid');
    // }
}
