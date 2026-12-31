<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RewardsObjekPajak extends Model
{
    protected $table = 'REWARDS_TBL_OBJEK_PAJAK';
    protected $primaryKey = 'ID';
    public $timestamps = false;
    public $sequence = 'SEQ_REWARDS_TBL_OBJEK_PAJAK';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function struks()
    {
        return $this->hasMany('App\Model\RewardsLaporStruk', 'objek_pajak_id');
    }
}
