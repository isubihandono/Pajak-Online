<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TmpSspdBphtbBatal extends Model
{
    protected $table = 'TEMP_DAT_SSPD_BPHTB_BATAL';
    public $primaryKey = 'ID_NOPD_BPHTB';
    public $timestamps = false;

    protected $guarded = [];

    public function statusbphtb() {
        return $this->belongsTo('App\Model\StatusBPHTB', 'id_status_sspd');
    }

    public function jenisPerolehan() {
        return $this->belongsTo('App\Model\JenisPerolehanBPHTB', 'jenisperolehanbphtbid');
    }

    public function user() {
        return $this->belongsTo('App\Model\User', 'nik_wp', 'nik_npwp_nokehakiman');
    }

    public function ppat() {
        return $this->belongsTo('App\Model\PPAT', 'nik_ppat', 'nik');
    }

    public function refwils() {
        return $this->hasOne(RefWil::class, 'id_wil', 'id_wil');
    }

    public function datObject() {
        return $this->hasOne(\App\Model\DatObjek::class,'id_nopd','id_nopd');
    }
}
