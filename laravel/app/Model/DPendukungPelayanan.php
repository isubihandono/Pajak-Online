<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DPendukungPelayanan extends Model
{
    protected $table = 'TBL_D_PDKG_PELAYANAN';
    public $timestamps = false;
    public $sequence = "SEQ_TBL_D_PDKG_PELAYANAN";
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
}
