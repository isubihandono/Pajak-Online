<?php

namespace App\Model\Coretax;

use Illuminate\Database\Eloquent\Model;

class DatSptpd extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_SPTPD';

    public $timestamps = false;

    protected $primaryKey = 'id';

    protected $guarded = [];

    protected $dateFormat = 'Y-m-d';

    public function sptpdDetails()
    {
        return $this->hasMany(DatSptpdDetail::class, 'id_nop', 'id_nopd');
    }

    public function pelayanan(){
        return $this->hasOne(DatPelayanan::class, 'id_pelayanan', 'id_pelayanan');
    }

}
