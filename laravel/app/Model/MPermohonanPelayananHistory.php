<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MPermohonanPelayananHistory extends Model
{
    protected $table = 'TBL_M_PERMOHONAN_PELAYANAN_HISTORY';
    protected $primaryKey = 'M_PERMOHONAN_ID';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function jenis_pajak() {
        return $this->hasOne('App\Model\RefJenisPajakCT', 'jns_pajak', 'id_jns_pajak');
    }

    public function jenis_pelayanan() {
        return $this->hasOne('App\Model\RefJenisPelayananCT', 'id_jns_pelayanan', 'id_jenis_pelayanan');
    }

    public function status_pelayanan() {
        return $this->hasOne('App\Model\RefStatusPermohonan', 'status_id', 'status_permohonan');
    }

    public function unit_kewenangan() {
        return $this->hasOne('App\Model\Kantor', 'id', 'unit_kewenangan');
    }

    public function permohonan_petugas() {
        return $this->hasMany('App\Model\PermohonanPetugas', 'id_m_permohonan', 'm_permohonan_id');
    }
}
