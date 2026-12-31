<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TmpRegProses extends Model
{
    public $table = 'TMP_REG_PROSES';

    public $timestamps = false;

    protected $primaryKey = 'id_pelayanan_proses';

    protected $guarded = [];
}
