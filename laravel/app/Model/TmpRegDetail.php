<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TmpRegDetail extends Model
{
    public $table = 'TMP_REG_DETAIL';

    public $timestamps = false;

    protected $primaryKey = 'id_pelayanan_detail';

    protected $guarded = [];
}
