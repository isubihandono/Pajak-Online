<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RekDetail extends Model
{
    protected $table="VW_REK_DETAIL_DBLINK";

    public function kantor()
    {
        return $this->hasOne('App\Model\Kantor', 'unit_kewenangan_reklame', 'unit_kewenangan');
    }
}
