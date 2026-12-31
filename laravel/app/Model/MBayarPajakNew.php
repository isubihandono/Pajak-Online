<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MBayarPajakNew extends Model
{
    protected $table = 'VW_M_BAYAR_PAJAK';
    protected $primaryKey = 'bayarpajakid';
    public $timestamps = false;

    const KODEBAYAR_BELUM_DIBAYAR = 2;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function dbayarpajak() {
        return $this->hasOne('App\Model\DBayarPajakNew', 'bayarpajakid');
    }

    public function bphtb() {
        return $this->belongsTo('App\Model\BPHTB', 'kode', 'kodedaftar');
    }

    public function bphtbn() {
        return $this->belongsTo('App\Model\BPHTBNEW', 'kode', 'id_nopd');
    }

    public function carabayar() {
        return $this->belongsTo('App\Model\CaraBayar', 'carabayarid');
    }

    public function pembayaran() {
        return $this->belongsTo('App\Model\PembayaranKodeBayar', 'kodebayar', 'kd_bayar');
    }

    public function pembayaransp2d() {
        return $this->belongsTo('App\Model\PembayaranSP2D', 'kode', 'sspdid');
    }

    public function sspd_pbbkb() {
        return $this->belongsTo('App\Model\MSSPD', 'kode', 'sspdid');
    }
}
