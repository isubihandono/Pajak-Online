<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DPermohonanPelayananHistory extends Model
{
    protected $table = 'TBL_D_PERMOHONAN_PELAYANAN_HISTORY';
    protected $primaryKey = 'D_PERMOHONAN_ID';
    public $timestamps = false;
}
