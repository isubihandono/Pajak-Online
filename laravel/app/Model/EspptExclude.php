<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class EspptExclude extends Model
{
    protected $table = 'TBL_EXCLUDE_NOP_ESPPT';
    public $timestamps = false;
    protected $primaryKey = 'nop_id';
    public $sequence = 'SEQ_EXCLUDE_ESPPT';
    protected $guarded = [];

    public function unit() {
        return $this->belongsTo('App\Model\Kantor', 'unit_id');
    }
}