<?php

namespace App\Model\Reklame;

use Illuminate\Database\Eloquent\Model;

class RefReklWilayahPbb extends Model
{
    protected $connection = 'reklame';

    protected $table="ref_wilayah_pbb";

    public $timestamps = false;

    protected $guarded = [];
}
