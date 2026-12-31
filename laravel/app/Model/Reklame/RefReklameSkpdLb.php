<?php

namespace App\Model\Reklame;

use Illuminate\Database\Eloquent\Model;

class RefReklameSkpdLb extends Model
{
    protected $connection = 'reklame';

    protected $table="VIEW_SKPDLB_NEW";

    public $timestamps = false;

    protected $guarded = [];
}
