<?php

namespace App\Model;

use App\Observers\BPHTBObserver;
use Illuminate\Database\Eloquent\Model;

class BPHTB extends Model
{
    protected $table = 'TMP_SSPD_BPHTB';
    protected $primaryKey = 'sspdbphtbid';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function statusBPHTB() {
        return $this->belongsTo('App\Model\StatusBPHTB', 'status');
    }

    public function jenisPerolehan() {
        return $this->belongsTo('App\Model\JenisPerolehanBPHTB', 'jenisperolehanbphtbid');
    }

    public function namaPPAT() {
        return $this->belongsTo('App\Model\PPAT', 'ppat');
    }

    public function user() {
        return $this->belongsTo('App\Model\User', 'userid');
    }

    public function mbayarpajak() {
        return $this->hasOne('App\Model\MBayarPajak', 'kode', 'kodedaftar');
    }

    public function petugas() {
        return $this->hasOne('App\Model\Petugas', 'nik', 'nip_approve');
    }

    public function petugas_sign() {
        return $this->hasOne('App\Model\Petugas', 'nik', 'nip_sign');
    }

    protected static function boot()
    {
        parent::boot();
        BPHTB::observe(BPHTBObserver::class);
    }
}
