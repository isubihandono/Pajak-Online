<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Observers\MSuratObserver;

class MSurat extends Model
{
    // protected $connection = 'tsd';
    protected $table = 'k_m_data_surat';
    protected $primaryKey = 'm_surat_id';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function dSurat() {
        return $this->hasOne('App\Model\DSurat', 'm_surat_id');
    }

    public function statusSurat() {
        return $this->belongsTo('App\Model\StatusSurat', 'status_surat_id');
    }

    public function tipePenerima() {
        return $this->belongsTo('App\Model\TipePenerimaSurat', 'tipe_penerima_id');
    }

    public function kategori() {
        return $this->belongsTo('App\Model\KategoriSurat', 'kategori_surat_id');
    }

    public function pemarafSerta() {
        return $this->hasMany('App\Model\Pemaraf', 'm_surat_id');
    }

    public function penerimaSurat() {
        return $this->hasMany('App\Model\Penerima', 'm_surat_id');
    }

    public function tlSurat() {
        return $this->hasOne('App\Model\TlSurat', 'm_surat_id');
    }

    public function pembuatSurat()
    {
        return $this->hasOne('App\Model\Petugas', 'username', 'nip_pembuat_surat');
    }

    public function kaunituser()
    {
        return $this->hasOne('App\Model\Petugas', 'nik', 'nip_ttde');
    }

    public function dreject() {
        return $this->hasOne('App\Model\Rejector', 'm_surat_id');
    }

    public function kantor() {
        return $this->belongsTo('App\Model\Kantor', 'kantorid');
    }

    protected static function boot()
    {
        parent::boot();
        MSurat::observe(MSuratObserver::class);
    }
}
