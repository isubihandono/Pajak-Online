<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MstKelurahan extends Model
{
    protected $table = 'DMP_VW_REF_KELURAHAN';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
}
