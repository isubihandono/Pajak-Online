<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class PPATException extends Model
{
    protected $table = 'TBL_M_USER_PPAT_EXCEPTION';
    protected $primaryKey = 'userid';
    public $timestamps = false;
    public $incrementing = false;

    protected $guarded = [];

    
    public function ppat()
    {
        return $this->belongsTo('App\Model\PPAT', 'userid', 'userid');
    }
}
