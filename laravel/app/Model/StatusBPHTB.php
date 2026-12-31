<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class StatusBPHTB extends Model
{
    protected $table = 'TBL_REF_STATUS_BPHTB';
    public $timestamps = false;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function bphtbs() {
        return $this->hasMany('App\Model\BPHTB', 'status', 'id');
    }
}
