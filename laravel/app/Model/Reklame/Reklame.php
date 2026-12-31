<?php

namespace App\Model\Reklame;

use Illuminate\Database\Eloquent\Model;

class Reklame extends Model
{
    protected $connection = 'reklame';

    public $table = 'REKLAME';

    public $timestamps = false;

    protected $guarded = [];
}
