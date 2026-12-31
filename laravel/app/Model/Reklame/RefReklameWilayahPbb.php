<?php

namespace App\Model\Reklame;

use Illuminate\Database\Eloquent\Model;

class RefReklameWilayahPbb extends Model
{
    protected $connection = 'reklame';

    public $table = 'ref_wilayah_pbb';

    public $timestamps = false;

    protected $guarded = [];
}
