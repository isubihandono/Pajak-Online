<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefUnit extends Model
{
    protected $connection = 'coretax';

    public $table = 'REF_UNIT';

    public $timestamps = false;

    // protected $primaryKey = 'id_wil';

}