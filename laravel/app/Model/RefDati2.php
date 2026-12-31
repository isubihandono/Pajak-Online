<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefDati2 extends Model
{
    protected $connection = 'coretax';

    public $table = 'REF_DATI2';

    public $timestamps = false;

    protected $guarded = [];
}
