<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefWil extends Model
{
    protected $connection = 'coretax';
    protected $table = 'REF_WIL';

    public $timestamps = false;

    protected $primaryKey = 'id_wil';

    public function pembatalan() {
        return $this->hasMany('App\Model\TmpSspdBphtbBatal', 'id_wil', 'id_wil');
    }

}
