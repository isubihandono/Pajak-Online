<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class BPHTBHistory extends Model
{
    protected $table = 'TMP_SSPD_BPHTB_HISTORY';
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

    public function mbayarpajak() {
        return $this->hasOne('App\Model\MBayarPajak', 'kode', 'kodedaftar');
    }

    public function petugas() {
        return $this->hasOne('App\Model\Petugas', 'nik', 'nip_approve');
    }
}
