<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class KodeBayarWait extends KodeBayar
{
    protected $table = 'VW_MOBILE_KODEBAYAR_WAIT';

    public function carabayar()
    {
        return $this->belongsTo('App\Model\CaraBayar', 'carabayarid');
    }
    
    public function user()
    {
        return $this->belongsTo('App\Model\User','userid', 'userid');
    }
}
