<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class BPHTBNEW extends Model
{
    protected $table = 'TMP_DAT_SSPD_BPHTB';
    protected $primaryKey = 'ID_NOPD_BPHTB';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function user() {
        return $this->belongsTo('App\Model\User', 'userid');
    }

    public function statusBPHTB() {
        return $this->belongsTo('App\Model\StatusBPHTB', 'status');
    }

    public function jenisPerolehan() {
        return $this->belongsTo('App\Model\JenisPerolehanBPHTB', 'jenisperolehanbphtbid');
    }

    public function mbayarpajak() {
        return $this->hasOne('App\Model\MBayarPajak', 'kode', 'id_nopd');
    }

}
