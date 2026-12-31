<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DPermohonanPelayanan extends Model
{
    protected $table = 'TBL_D_PERMOHONAN_PELAYANAN';
    protected $primaryKey = 'd_permohonan_id';
    public $timestamps = false;

    public function jenispajak(){
        return $this->belongsTo('App\Model\JenisPajak', 'jenispajakid','id_jenis_pajak');
    }
}


