<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MSPTPDBulk extends Model
{
    protected $table = 'TBL_M_SPTPD_BULK';
    const CREATED_AT= 'tglentri';
    const UPDATED_AT= null;    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
    protected $fillable=['entriby','filelaporan','filependukung','status','keterangan'];
}
