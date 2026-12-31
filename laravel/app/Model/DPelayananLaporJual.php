<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DPelayananLaporJual extends Model
{
    protected $table = 'TBL_D_PELAYANAN_LAPORJUAL';
    public $timestamps = false;
    public $sequence = "SEQ_TBL_D_PELAYANAN_LAPORJUAL";
    

    public function masterPelayanan() {
        return $this->belongsTo('App\Model\MasterPelayanan', 'masterpelayananid');
    }
}
