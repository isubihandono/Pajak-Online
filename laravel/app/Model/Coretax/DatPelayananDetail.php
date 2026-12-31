<?php

namespace App\Model\Coretax;

use Illuminate\Database\Eloquent\Model;

class DatPelayananDetail extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_PELAYANAN_DETAIL';

    public $timestamps = false;

    protected $primaryKey = 'id_pelayanan_detail';

    protected $guarded = [];

    protected $dateFormat = 'Y-m-d';

    const STATUS_SELESAI = '90025005';

    public function sptpd()
    {
        return $this->hasOne(DatSptpd::class, 'id_nopd', 'id_nopd');
    }

}
