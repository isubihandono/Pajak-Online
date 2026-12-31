<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MstKecamatan extends Model
{
    protected $table = 'DMP_VW_REF_KECAMATAN';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
}
