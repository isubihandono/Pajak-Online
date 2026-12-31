<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DatPembebasanBphtb extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_PEMBEBASAN_BPHTB';

    public $timestamps = false;

    protected $primaryKey = 'ID_PEMBEBASAN_BPHTB';
}