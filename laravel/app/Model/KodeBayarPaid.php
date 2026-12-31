<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class KodeBayarPaid extends KodeBayar
{
    protected $table = 'VW_MOBILE_KODEBAYAR_PAID';
    
    public function user()
    {
        return $this->belongsTo('App\Model\User','userid', 'userid');
    }
}
