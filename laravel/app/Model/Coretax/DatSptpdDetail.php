<?php

namespace App\Model\Coretax;

use Illuminate\Database\Eloquent\Model;

class DatSptpdDetail extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_SPTPD_DETAIL';

    public $timestamps = false;

    protected $primaryKey = 'id_dat_sptpd_detail';

    protected $guarded = [];

    protected $dateFormat = 'Y-m-d';

    public function fasilitas()
    {
        return $this->hasOne(\App\Model\Coretax\RefParam::class, 'id_param', 'id_fasilitas');
    }


}
