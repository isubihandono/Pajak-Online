<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DatObjekBphtb extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_OBJEK_BPHTB';

    public $timestamps = false;

    protected $primaryKey = 'ID_NOPD_BPHTB';

    protected $guarded = [];
}

