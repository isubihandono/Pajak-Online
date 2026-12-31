<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DSSPD extends Model
{
    protected $table = 'TBL_D_SSPD';
    protected $primaryKey = 'id';
    public $timestamps = false;
    public $guarded = [];

    public function mSSPD() {
        return $this->belongsTo('App\Model\MSSPD', 'sspdid');
    }

    public function jenisSetoran() {
        return $this->belongsTo('App\Model\RefJenisSetoran', 'jenissetoranid');
    }
}
