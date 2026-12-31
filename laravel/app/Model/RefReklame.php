<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefReklame extends Model
{
    protected $table="VW_REF_REKLAME";

    public function masterpelayanan()
    {
        return $this->belongsTo('App\Model\MasterPelayanan', 'nomorpenetapan', 'no_ketetapan_lama');
    }

    public function kodejenis()
    {
        return $this->hasOne('App\Model\RefKodeJenisReklame', 'kd_pajak', 'kdjenis');
    }

    public function kantor()
    {
        return $this->hasOne('App\Model\Kantor', 'unit_kewenangan_reklame', 'unit_kewenangan');
    }
}
