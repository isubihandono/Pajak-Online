<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class VPermohonanPelayanan extends Model
{
    protected $table = 'V_PERMOHONAN_PELAYANAN';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

}
