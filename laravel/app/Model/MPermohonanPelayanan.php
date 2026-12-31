<?php

namespace App\Model;

use App\Observers\MPermohonanPelayananObserver;
use Illuminate\Database\Eloquent\Model;

class MPermohonanPelayanan extends Model
{
    protected $table = 'tbl_m_permohonan_pelayanan';
    protected $primaryKey = 'm_permohonan_id';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function jenis_pajak()
    {
        return $this->hasOne('App\Model\RefJenisPajakCT', 'id_jenis_pajak', 'id_jenis_pajak');
    }

    public function jenis_pelayanan()
    {
        return $this->hasOne('App\Model\RefJenisPelayananCT', 'id_jns_pelayanan', 'id_jenis_pelayanan');
    }

    public function status_pelayanan()
    {
        return $this->hasOne('App\Model\RefStatusPermohonan', 'status_id', 'status_permohonan');
    }

    public function unit_kewenangan()
    {
        return $this->hasOne('App\Model\Kantor', 'id', 'unit_kewenangan');
    }

    public function permohonan_petugas()
    {
        return $this->hasMany('App\Model\PermohonanPetugas', 'id_m_permohonan', 'm_permohonan_id');
    }

    public function user()
    {
        return $this->hasOne('App\Model\User', 'userid', 'm_user_id');
    }

    // protected static function boot()
    // {
    //     parent::boot();
    //     MPermohonanPelayanan::observe(MPermohonanPelayananObserver::class);
    // }
}
