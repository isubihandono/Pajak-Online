<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MParameter extends Model
{
    protected $table = 'TBL_M_PARAMETER';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];



}
