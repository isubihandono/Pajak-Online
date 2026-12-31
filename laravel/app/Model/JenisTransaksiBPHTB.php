<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class JenisTransaksiBPHTB extends Model
{
    protected $table = 'TBL_REF_JENIS_TRANSAKSI_BPHTB';
    protected $primaryKey = 'JenisTransaksiBPHTBid';
    public $timestamps = false;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function bphtbs() {
        return $this->hasMany('App\Model\BPHTB', 'JenisTransaksiBPHTBid', 'JenisTransaksiBPHTB');
    }
}
