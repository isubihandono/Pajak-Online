<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class EspptExcludeHapus extends Model
{
    protected $table = 'TBL_EXCLUDE_NOP_ESPPT_HAPUS';
    public $timestamps = false;
    public $incrementing = false;
    protected $guarded = [];

    public function unit() {
        return $this->belongsTo('App\Model\Kantor', 'unit_id');
    }
}