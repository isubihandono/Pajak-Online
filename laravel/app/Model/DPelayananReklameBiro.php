<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DPelayananReklameBiro extends Model
{
    protected $table = 'TBL_D_PELAYANAN_REKLAME_BIRO';
    public $timestamps = false;
    public $sequence = "SEQ_TBL_D_PELAYANAN_REKLAME_BIRO";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
    protected $dates = ['akhirpasangbaru'];

    public function kantor()
    {
        return $this->hasOne('App\Model\Kantor', 'unit_kewenangan_reklame', 'unitkewenangan');
    }
}
