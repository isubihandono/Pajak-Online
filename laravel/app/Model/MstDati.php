<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MstDati extends Model
{
    protected $table = 'DMP_VW_REF_DATI2';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
}
