<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RegEsppt extends Model
{
    protected $table = 'tbl_register_esppt';
    protected $primaryKey = 'id';
    public $timestamps = false;

    const JUMLAH_EMAIL_MAX_TERDAFTAR_DLM_ESPPT = 50;
    const SOURCE_BATCH_EMAIL = 'BatchEmail';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    // protected $guarded = [];

    // public function mbayarpajak() {
    //     return $this->belongsTo('App\Model\MBayarPajak', 'bayarpajakid');
    // }

    // public function refSP2D() {
    //     return $this->belongsTo('App\Model\RefSP2D', 'nopd', 'nop');
    // }
}
