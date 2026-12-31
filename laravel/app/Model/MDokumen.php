<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MDokumen extends Model
{
    protected $table = 'TBL_M_DOKUMEN';
    public $timestamps = false;
    public $sequence = "SEQ_TBL_M_DOKUMEN";
    protected $primaryKey = "dokumenid";
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

}
