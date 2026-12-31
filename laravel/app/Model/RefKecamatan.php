<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefKecamatan extends Model
{
    protected $connection = 'coretax';

    public $table = 'REF_KECAMATAN';

    public $timestamps = false;

    protected $guarded = [];
}
