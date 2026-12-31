<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DSurat extends Model
{
    // protected $connection = 'tsd';
    protected $table = 'k_d_data_surat';
    protected $primaryKey = 'd_surat_id';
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

    public function jenisPajak() {
        return $this->belongsTo('App\Model\JenisPajak', 'jenis_pajak_id', 'jenispajakid');
    }
}
