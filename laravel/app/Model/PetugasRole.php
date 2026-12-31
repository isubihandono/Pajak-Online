<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class PetugasRole extends Model
{
    protected $table = 'TBL_REF_PETUGAS_ROLE';
    protected $primaryKey = 'id';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
}
