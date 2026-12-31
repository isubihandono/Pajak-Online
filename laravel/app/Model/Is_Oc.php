<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Is_Oc extends Model
{
    protected $table = 'TBL_REF_PETUGAS_IS_OC';
    protected $primaryKey = 'id';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
}
