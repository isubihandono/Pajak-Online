<?php

namespace App\Model\Reklame;

use Illuminate\Database\Eloquent\Model;

class RefWpPemilik extends Model
{
    protected $connection = 'reklame';

    protected $table="wp_pemilik";

    public $timestamps = false;

    protected $guarded = [];
}
