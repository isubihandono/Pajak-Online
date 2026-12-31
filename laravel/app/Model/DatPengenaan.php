<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DatPengenaan extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_PENGENAAN';

    public $timestamps = false;

    protected $primaryKey = 'id_pengenaan';

    protected $guarded = [];
}
