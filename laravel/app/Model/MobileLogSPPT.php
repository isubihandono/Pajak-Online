<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MobileLogSPPT extends Model
{
    protected $table = 'TBL_MOBILE_INFO_SPPT';
    public $timestamps = false;
    public $sequence = "SEQ_TBL_MOBILE_INFO_SPPT";
    protected $primaryKey = "id";
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
}
