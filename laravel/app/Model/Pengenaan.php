<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Pengenaan extends Model
{
    protected $table = 'TBL_REF_PENGENAAN_50';
    protected $primaryKey = 'pengenaanid';
    public $timestamps = false;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function bphtbs() {
        return $this->hasMany('App\Model\BPHTB', 'pengenaanid', 'jenispengenaan');
    }
}
