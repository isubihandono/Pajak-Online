<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DBayarPajakHistory extends Model
{
    protected $table = 'TBL_D_BAYAR_PAJAK_HISTORY';
    protected $primaryKey = 'bayarpajakdetilid';
    public $timestamps = false;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function mbayarpajakhistory() {
        return $this->belongsTo('App\Model\MBayarPajak', 'bayarpajakid');
    }

    // public function refSP2D() {
    //     return $this->belongsTo('App\Model\RefSP2D', 'nopd', 'nop');
    // }
}
