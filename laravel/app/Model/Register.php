<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use yajra\Oci8\Eloquent\OracleEloquent as Eloquent;

class Register extends Model
{
    protected $table = 'TBL_M_REGISTRASI';
    protected $primaryKey = 'registrasiid';
    public $timestamps = false;

    protected $guarded = [];
}
