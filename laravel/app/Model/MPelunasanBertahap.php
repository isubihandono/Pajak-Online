<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MPelunasanBertahap extends Model
{
    protected $table = 'TBL_M_PELUNASAN_BERTAHAP_2020';
    protected $primaryKey = 'id';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function dpelunasanbertahap() {
        return $this->hasOne('App\Model\DPelunasanBertahap', 'id');
    }



}
