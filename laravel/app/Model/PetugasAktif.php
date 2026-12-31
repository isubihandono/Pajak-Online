<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class PetugasAktif extends Model
{
    protected $table = 'TBL_REF_PETUGAS_AKTIF';
    protected $primaryKey = 'id';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
}
