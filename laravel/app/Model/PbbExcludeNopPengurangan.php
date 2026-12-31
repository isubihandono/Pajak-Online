<?php

namespace App\model;

use Illuminate\Database\Eloquent\Model;

class PbbExcludeNopPengurangan extends Model
{
    protected $table = 'TBL_EXCLUDE_NOP_PENGURANGAN';
    protected $primaryKey = 'id';
    public $timestamps = false;
    public $sequence = "SQL_TBL_EXCLUDE_PBB_PENGURANGAN_ID";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
}
