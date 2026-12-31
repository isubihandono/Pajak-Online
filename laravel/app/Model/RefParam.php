<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefParam extends Model
{
    protected $connection = 'coretax';

    public $table = 'REF_PARAM';

    public $timestamps = false;

    protected $guarded = [];
}
