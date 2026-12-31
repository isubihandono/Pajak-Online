<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MPermohonanPelunasan extends Model 
{
    protected $table = 'tbl_m_pelunasan_bertahap_2020_bak';
    protected $primaryKey = 'id';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

   
}
