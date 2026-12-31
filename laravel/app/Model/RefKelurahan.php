<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefKelurahan extends Model
{
    protected $connection = 'coretax';

    public $table = 'REF_KELURAHAN';

    public $timestamps = false;

    protected $guarded = [];
}
