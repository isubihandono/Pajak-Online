<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DPelayananReklameHistory extends Model
{
    protected $table = 'TBL_D_PELAYANAN_REKLAME_HIST';
    public $timestamps = false;

    protected $guarded = [];
    protected $dates = ['akhirpasangbaru'];
}
