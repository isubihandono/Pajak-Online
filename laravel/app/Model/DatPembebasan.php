<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DatPembebasan extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_PEMBEBASAN';

    public $timestamps = false;

    protected $primaryKey = 'ID_PEMBEBASAN';
}