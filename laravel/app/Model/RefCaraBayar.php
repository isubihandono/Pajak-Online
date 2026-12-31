<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefCaraBayar extends Model
{

    const TYPE_VIRTUAL_ACCOUNT = 'VA';

    protected $table = 'REF_CARABAYAR';
    protected $primaryKey = 'carabayarid';
    public $sequence = 'SEQ_TBL_REF_CARA_BAYAR';
    public $timestamps = false;

    protected $guarded = [];

    public function petunjukBayar()
    {
        return $this->hasMany('App\Model\RefPetunjukBayar', 'carabayarid');
    }

    public function child()
    {
        return $this->hasMany('App\Model\RefCaraBayar', 'parentid', 'carabayarid');
    }

    public function parent()
    {
        return $this->belongsTo('App\Model\RefCaraBayar', 'parentid', 'carabayarid');
    }

}
