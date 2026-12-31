<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Kantor extends Model
{
    protected $table = 'TBL_REF_KANTOR';
    protected $primaryKey = 'id';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
}
