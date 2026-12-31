<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class PetunjukBayarPBB extends Model
{
    protected $table = 'TBL_REF_PETUNJUK_BAYAR_PBB';
    protected $primaryKey = 'petunjukbayarid';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function carabayar() {
        return $this->hasMany('App\Model\CaraBayarPBB', 'carabayarid');
    }
}
