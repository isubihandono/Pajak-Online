<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RewardsInfoTambahan extends Model
{
    protected $table = 'REWARDS_REF_INFO_STRUK';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
}
