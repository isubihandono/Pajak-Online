<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DPelayananReklame extends Model
{
    protected $table = 'TBL_D_PELAYANAN_REKLAME';
    public $timestamps = false;
    public $sequence = "SEQ_TBL_D_PELAYANAN_REKLAME";
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
    protected $dates = ['akhirpasangbaru'];

    public function kantor()
    {
        return $this->hasOne('App\Model\Kantor', 'unit_kewenangan_reklame', 'unit_kewenangan');
    }
}
