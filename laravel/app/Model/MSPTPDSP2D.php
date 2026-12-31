<?php

namespace App\Model;

use App\Observers\MSPTPDSP2DObserver;
use Illuminate\Database\Eloquent\Model;

class MSPTPDSP2D extends Model
{
    protected $table = 'TBL_M_SPTPD_SP2D';
    public $timestamps = false;
    public $primarykey = 'id';
    public $guarded = [];
    public $sequence = 'SEQ_M_SPTPD_SP2D'; // default primarykey = id

	const STATUS_ONPROGRESS = 2;
	const STATUS_APPROVE = 4;
	const STATUS_REJECT = 3;

    public function bayarSPTPD() {
        return $this->hasMany('App\Model\DBayarSPTPDSP2D', 'idsptpd');
    }

    public function infoSPTPD() {
        return $this->hasMany('App\Model\InfoSPTPDSP2D', 'idsptpd');
    }

    public function refSP2D() {
        return $this->belongsTo('App\Model\RefSP2D', 'nopd', 'nop');
    }

    public function pdkgSPTPD() {
        return $this->hasMany('App\Model\PdkgSPTPDSP2D', 'idsptpd');
    }

    public function statusPelaporan() {
        return $this->belongsTo('App\Model\StatusPelaporan', 'status', 'id');
    }

    // protected static function boot()
    // {
    //     parent::boot();
    //     MSPTPDSP2D::observe(MSPTPDSP2DObserver::class);
    // }
}
