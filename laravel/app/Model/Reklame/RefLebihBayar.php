<?php

namespace App\Model\Reklame;

use Illuminate\Database\Eloquent\Model;

class RefLebihBayar extends Model
{
    protected $connection = 'reklame';

    protected $table="M_LEBIH_BAYAR";

    public $timestamps = false;

    protected $guarded = [];
}
