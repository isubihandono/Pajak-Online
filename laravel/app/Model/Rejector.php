<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Rejector extends Model
{
    // protected $connection = 'tsd';
    protected $table = 'k_surat_reject_remarks';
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
