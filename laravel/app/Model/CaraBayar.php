<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CaraBayar extends Model
{
    protected $table = 'TBL_REF_CARA_BAYAR';
    protected $primaryKey = 'carabayarid';
    public $sequence = 'SEQ_TBL_REF_CARA_BAYAR';
    public $timestamps = false;

    protected $guarded = [];

    public function petunjukbayar()
    {
        return $this->hasMany('App\Model\PetunjukBayar', 'carabayarid')->orderByRaw('to_number(nomor)');
    }

    public function child()
    {
        return $this->hasMany('App\Model\CaraBayar', 'parentid', 'carabayarid');
    }

    public function parent()
    {
        return $this->belongsTo('App\Model\CaraBayar', 'parentid', 'carabayarid');
    }

    public function petunjukbayarva()
    {
        return $this->hasMany('App\Model\RefPetunjukBayar', 'carabayarid')->orderByRaw('to_number(nomor)');
    }

    public function petunjukbayarvaatm()
    {
        return $this->hasMany('App\Model\RefPetunjukBayar', 'carabayarid')->orderByRaw('to_number(nomor)');
    }

    public function petunjukbayarvajakone()
    {
        return $this->hasMany('App\Model\RefPetunjukBayar', 'carabayarid')->orderByRaw('to_number(nomor)');
    }

    public function petunjukbayarvateller()
    {
        return $this->hasMany('App\Model\RefPetunjukBayar', 'carabayarid')->orderByRaw('to_number(nomor)');
    }

    public function petunjukbayarvaebanking()
    {
        return $this->hasMany('App\Model\RefPetunjukBayar', 'carabayarid')->orderByRaw('to_number(nomor)');
    }

    public function petunjukbayarvapetunjuk()
    {
        return $this->hasMany('App\Model\RefPetunjukBayar', 'carabayarid')->orderByRaw('to_number(nomor)');
    }

    public function petunjukbayarvapetunjukatm()
    {
        return $this->hasMany('App\Model\RefPetunjukBayar', 'carabayarid')->orderByRaw('to_number(nomor)');
    }

    public function petunjukbayarvapetunjukjakone()
    {
        return $this->hasMany('App\Model\RefPetunjukBayar', 'carabayarid')->orderByRaw('to_number(nomor)');
    }

    public function petunjukbayarvapetunjukteller()
    {
        return $this->hasMany('App\Model\RefPetunjukBayar', 'carabayarid')->orderByRaw('to_number(nomor)');
    }

    public function petunjukbayarvapetunjukebanking()
    {
        return $this->hasMany('App\Model\RefPetunjukBayar', 'carabayarid')->orderByRaw('to_number(nomor)');
    }

    public function petunjukbayarvambanking()
    {
        return $this->hasMany('App\Model\RefPetunjukBayar', 'carabayarid')->orderByRaw('to_number(nomor)');
    }

    public function petunjukbayarvampos()
    {
        return $this->hasMany('App\Model\RefPetunjukBayar', 'carabayarid')->orderByRaw('to_number(nomor)');
    }

    public function petunjukbayarvacms()
    {
        return $this->hasMany('App\Model\RefPetunjukBayar', 'carabayarid')->orderByRaw('to_number(nomor)');
    }

    public function petunjukbayarvapetunjukmbanking()
    {
        return $this->hasMany('App\Model\RefPetunjukBayar', 'carabayarid')->orderByRaw('to_number(nomor)');
    }

    public function petunjukbayarvapetunjukmpos()
    {
        return $this->hasMany('App\Model\RefPetunjukBayar', 'carabayarid')->orderByRaw('to_number(nomor)');
    }

    public function petunjukbayarvapetunjukcms()
    {
        return $this->hasMany('App\Model\RefPetunjukBayar', 'carabayarid')->orderByRaw('to_number(nomor)');
    }
}
