<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class JenisPerolehanBPHTB extends Model
{
    protected $table = 'TBL_REF_JNS_PEROLEHAN_BPHTB';
    protected $primaryKey = 'jnsperolehanid';
    public $timestamps = false;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function bphtbs() {
        return $this->hasMany('App\Model\BPHTB', 'jenisperolehanbphtbid', 'jnsperolehanid');
    }
}
