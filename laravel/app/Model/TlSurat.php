<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TlSurat extends Model
{
    // protected $connection = 'tsd';
    protected $table = 'k_m_tl_data_surat';
    protected $primaryKey = 'tl_data_surat_id';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function mSurat() {
        return $this->belongsTo('App\Model\MSurat', 'm_surat_id');
    }

    public function statusTlSurat() {
    	return $this->belongsTo('App\Model\StatusTlSurat', 'status_surat_id');
    }
}
