<?php

namespace App\Model\Coretax;

use Illuminate\Database\Eloquent\Model;

class RefParam extends Model
{
    const JENIS_DOKUMEN_SPTPD = 90035115;
    const JENIS_DOKUMEN_TANDA_TERIMA_SPTPD = 90035136;
    const STATUS_AKTIF = '90025001';
    const STATUS_BATAL = '90025003';
    const STATUS_SELESAI = '90025005';

    protected $connection = 'coretax';

    public $table = 'REF_PARAM';

    public $timestamps = false;

    protected $guarded = [];
}
