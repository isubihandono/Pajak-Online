<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RekDetailPerpanjangan extends Model
{
    protected $table="VW_REKLAME_DETAIL_PERPANJANGAN";

    public function kantor()
    {
        return $this->hasOne('App\Model\Kantor', 'unit_kewenangan_reklame', 'unit_kewenangan');
    }
}
