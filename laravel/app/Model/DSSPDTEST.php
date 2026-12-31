<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DSSPDTEST extends Model
{
    protected $table = 'D_SSPD_TEST';
    protected $primaryKey = 'id';
    public $timestamps = false;
    public $guarded = [];

    public function jenisSetoran() {
        return $this->belongsTo('App\Model\RefJenisSetoran', 'jenissetoranid');
    }
}
