<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TmpReg extends Model
{
    public $table = 'TMP_REG';

    public $timestamps = false;

    protected $primaryKey = 'id_pelayanan';

    protected $guarded = [];
}
