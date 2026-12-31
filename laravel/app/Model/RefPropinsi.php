<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefPropinsi extends Model
{
    protected $connection = 'coretax';

    public $table = 'REF_PROPINSI';

    public $timestamps = false;

    protected $guarded = [];
}
