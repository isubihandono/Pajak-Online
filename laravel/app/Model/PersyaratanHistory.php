<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class PersyaratanHistory extends Model
{
    protected $table = 'TBL_M_PERSYARATAN_HIS';
    protected $primaryKey = 'persyaratanid';
    public $timestamps = false;
}
