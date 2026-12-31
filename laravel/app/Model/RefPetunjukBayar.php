<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefPetunjukBayar extends Model
{
    protected $table = 'REF_PETUNJUK_BAYAR';
    protected $primaryKey = 'petunjukbayarid';
    public $timestamps = false;
    public $sequence = 'SEQ_TBL_REF_PETUNJUK_BAYAR';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function carabayar() {
        return $this->hasMany('App\Model\RefCaraBayar', 'carabayarid');
    }
}
