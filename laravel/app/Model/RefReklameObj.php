<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefReklameObj extends Model
{
    protected $table="VW_REF_REKLAME_OBJ";

    public function masterpelayanan()
    {
        return $this->belongsTo('App\Model\MasterPelayanan', 'nomorpenetapan', 'no_ketetapan_lama');
    }

    public function kantor()
    {
        return $this->hasOne('App\Model\Kantor', 'unit_kewenangan_reklame', 'unit_kewenangan');
    }
}
