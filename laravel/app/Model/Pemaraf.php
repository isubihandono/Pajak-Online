<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Pemaraf extends Model
{
    // protected $connection = 'tsd';
    protected $table = 'k_surat_pemaraf';
    protected $primaryKey = 'id';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function surat()
    {
        return $this->belongsTo('App\Model\MSurat', 'm_surat_id');
    }

    public function user()
    {
        return $this->belongsTo('App\Model\Petugas', 'nip_pemaraf', 'nik');
    }
}
