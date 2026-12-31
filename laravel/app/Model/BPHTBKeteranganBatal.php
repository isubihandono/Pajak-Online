<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class BPHTBKeteranganBatal extends Model
{
    protected $table = 'BPHTB_KETERANGAN_BATAL';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function bphtbbatal() {
        return $this->belongsTo('App\Model\TmpSppdBphtbBatal', 'id_nopd', 'id_nopd_bphtb');
    }
}
