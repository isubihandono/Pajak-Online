<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MDokumenHistory extends Model
{
    protected $table = 'TBL_M_DOKUMEN_HIS';
    public $timestamps = false;
    // public $sequence = "SEQ_TBL_M_DOKUMEN";
    protected $primaryKey = "dokumenid";
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

}
