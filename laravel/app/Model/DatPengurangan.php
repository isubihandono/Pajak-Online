<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DatPengurangan extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_PENGURANGAN';

    public $timestamps = false;

    protected $primaryKey = 'ID_PENGURANGAN';
}