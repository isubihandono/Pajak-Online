<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RewardsLaporStruk extends Model
{
    protected $table = 'REWARDS_TBL_LAPOR_STRUK';
    protected $primaryKey = 'ID';
    public $timestamps = false;
    public $sequence = 'SEQ_REWARDS_TBL_LAPOR_STRUK';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function infotambahans()
    {
        return $this->belongsToMany(RewardsInfoTambahan::class, 'rewards_tbl_data_lapor_struk', 'id_lapor_struk', 'id_info_tambahan_struk', 'id');
    }

    public function objekpajak()
    {
        return $this->belongsTo('App\Model\RewardsObjekPajak', 'objek_pajak_id', 'id');
    }
}
