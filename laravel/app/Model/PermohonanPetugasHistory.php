<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class PermohonanPetugasHistory extends Model
{
    protected $table = 'TBL_PERMOHONAN_PETUGAS_HISTORY';
    protected $primaryKey = 'ID_HIS';
    public $timestamps = false;
}
