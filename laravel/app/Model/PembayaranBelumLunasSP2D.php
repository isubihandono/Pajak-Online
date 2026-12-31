<?php

namespace App\model;

// use Illuminate\Database\Eloquent\Model;
use Yajra\Oci8\Eloquent\OracleEloquent as Model;

class PembayaranBelumLunasSP2D extends Model
{
    protected $table = 'VW_SP2D_PEMBAYARAN_BLM_LUNAS';
    public $timestamps = false;
}
