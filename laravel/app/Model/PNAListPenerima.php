<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class PNAListPenerima extends Model
{
    protected $table = 'PNA_LIST_PENERIMA';
    protected $primaryKey = 'idlist';
    protected $guarded = [];
    public $sequence = 'SEQ_PNA_LIST_PENERIMA';
    public $timestamps = false;

    public function kodenegara(){
        return $this->hasOne('App\Model\PNARefKdnegara', 'kodenegara', 'kdnegara');
    }
}
