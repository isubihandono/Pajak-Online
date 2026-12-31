<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

abstract class KodeBayar extends Model
{
    protected $table = null;
    public $timestamps = false;

    public function carabayar()
    {
        return $this->belongsTo('App\Model\CaraBayar', 'carabayarid', 'carabayarid');
    }
}
