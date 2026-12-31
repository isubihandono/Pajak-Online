<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Observers\MasterPelayananObserver;

class MasterPelayanan extends Model
{
    protected $table = 'TBL_MASTER_PELAYANAN';
    public $timestamps = false;
    public $sequence = "SEQ_TBL_MASTER_PELAYANAN";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function pemohonWP(){
        return $this->hasOne('App\Model\User', 'nik_npwp_nokehakiman', 'entri_by');
    }

    public function pelayananreklame(){
        return $this->hasOne('App\Model\DPelayananReklame', 'idmpelayanan', 'id');
    }

    public function detailperpanjangan(){
        return $this->hasOne('App\Model\RekDetailPerpanjangan', 'nomorpenetapan', 'no_ketetapan_lama');
    }

    public function pelayananlaporjual(){
        return $this->hasOne('App\Model\DPelayananLaporJual', 'masterpelayananid', 'id');
    }

    public function pelayananskponline(){
        return $this->hasOne('App\Model\DPelayananSKPOnline', 'masterpelayananid', 'id');
    }

    public function pendukungreklame(){
        return $this->hasMany('App\Model\DPendukungPelayanan', 'idmpelayanan');
    }

    public function pendukungPelayanan(){
        return $this->hasMany('App\Model\DPendukungPelayanan', 'idmpelayanan');
    }

    public function lokasipasang(){
        return $this->hasOneThrough('App\Model\RefStatusLokasi','App\Model\DPelayananReklame','idmpelayanan','kode_lokasi','id','kodelokasipemasangan');
    }

    public function letakreklame(){
        return $this->hasOneThrough('App\Model\RefLetakReklame','App\Model\DPelayananReklame','idmpelayanan','kode_letak','id','kodeletakreklame');
    }

    public function statuspelayanan(){
        return $this->hasOne('App\Model\RefStsPelayanan', 'id', 'status');
    }

    public function kantor()
    {
        return $this->hasOneThrough('App\Model\Kantor','App\Model\DPelayananReklame','idmpelayanan','unit_kewenangan_reklame','id','unit_kewenangan');
    }

    public function petugas(){
        return $this->hasOneThrough('App\Model\Petugas', 'App\Model\PelayananPetugas', 'idnopelayanan', 'nik','id','petugas');
    }

    public function pelayananpetugas()
    {
        return $this->hasMany('App\Model\PelayananPetugas', 'idnopelayanan');
    }

    public function pelayanan(){
        return $this->belongsTo('App\Model\Pelayanan', 'id_pelayanan', 'pelayananid');
    }

    public function samsat(){
        return $this->hasOne('App\Model\RefPKB','nopol','nop');
    }

    public function pelayananbiro(){
        return $this->hasOne('App\Model\DPelayananReklameBiro', 'idmpelayanan', 'id');
    }

    // protected static function boot()
    // {
    //     parent::boot();
    //     MasterPelayanan::observe(MasterPelayananObserver::class);
    // }
}
