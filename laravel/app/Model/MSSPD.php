<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MSSPD extends Model
{
    protected $table = 'TBL_M_SSPD';
    protected $primaryKey = 'sspdid';
    public $timestamps = false;
    public $guarded = [];

    public function dSSPD() {
        return $this->hasMany('App\Model\DSSPD', 'sspdid');
    }
}
