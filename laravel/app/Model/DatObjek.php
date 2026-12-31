<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DatObjek extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_OBJEK';

    public $timestamps = false;

    protected $primaryKey = 'id_nopd';

    protected $guarded = [];

    public function wil()
    {
        return $this->hasOne(\App\Model\RefWil::class, 'id_wil', 'id_wil');
    }
}
