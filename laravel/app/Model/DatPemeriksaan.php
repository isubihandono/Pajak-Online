<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DatPemeriksaan extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_PEMERIKSAAN';

    public $timestamps = false;

    protected $primaryKey = 'ID_PEMERIKSAAN';

    protected $guarded = [];
}

