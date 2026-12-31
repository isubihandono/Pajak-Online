<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CaraBayarPBB extends Model
{
    protected $table = 'TBL_REF_CARA_BAYAR_PBB';
    protected $primaryKey = 'carabayarid';
    public $timestamps = false;

    protected $guarded = [];

    public function petunjukbayar()
    {
        return $this->hasMany('App\Model\PetunjukBayarPBB', 'carabayarid')->orderByRaw('to_number(nomor)');
    }

    public function child()
    {
        return $this->hasMany('App\Model\CaraBayarPBB', 'parentid', 'carabayarid');
    }

    public function parent()
    {
        return $this->belongsTo('App\Model\CaraBayarPBB', 'parentid', 'carabayarid');
    }
}
