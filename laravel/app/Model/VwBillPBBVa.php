<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class VwBillPBBVa extends Model
{
    protected $table = 'VW_BILL_PBB_VA';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

}
