<?php

namespace App\Model;

// use Illuminate\Database\Eloquent\Model;
use Yajra\Oci8\Eloquent\OracleEloquent as Model;

class PembayaranKodeBayar extends Model
{
    protected $table = 'PEMBAYARAN_KODE_BAYAR_DBLINK'; // synonym oracle
    protected $primaryKey = 'kd_bayar';
    public $timestamps = false;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function bank() {
        return $this->belongsTo('App\Model\RefBank', 'kd_bank');
    }

    public function mbayarpajak() {
        return $this->belongsTo('App\Model\MBayarPajak', 'kd_bayar', 'kodebayar');
    }
}
