<?php

namespace App\Model\Coretax;

use Illuminate\Database\Eloquent\Model;

class RefSP2D extends Model
{
    protected $connection = 'coretax';

    protected $table = 'VW_REF_SP2D';
    public $timestamps = false;

    public function user() {
        return $this->belongsTo('App\Model\User', 'no_ktp', 'nik_npwp_nokehakiman');
    }

    public function kantor() {
        return $this->belongsTo('App\Model\Kantor', 'kodeunit', 'kodeunit_sp2d');
    }

    public function pajakuser() {
        return $this->belongsTo('App\Model\PajakUser', 'noobjekpajak', 'nop');
    }

    public function kodejenis() {
        return $this->belongsTo('App\Model\RefKodeJenis', 'kdklasifikasi', 'kd_pajak');
    }

    public function tarifpajak() {
        return $this->belongsTo('App\Model\RefTarifPajak', 'kdklasifikasi', 'kode');
    }
}
