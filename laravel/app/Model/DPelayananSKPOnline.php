<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DPelayananSKPOnline extends Model
{
    protected $table = 'TBL_D_PELAYANAN_SKPONLINE';
    public $timestamps = false;
    public $sequence = "SEQ_TBL_D_PELAYANAN_SKPONLINE";
    
    public function masterPelayanan() {
        return $this->belongsTo('App\Model\MasterPelayanan', 'masterpelayananid');
    }
}
