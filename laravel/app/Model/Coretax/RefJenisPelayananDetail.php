<?php

namespace App\Model\Coretax;

use Illuminate\Database\Eloquent\Model;

class RefJenisPelayananDetail extends Model
{

    protected $connection = "coretax";
    protected $table = 'REF_JENIS_PELAYANAN_DETAIL';
    protected $primaryKey = 'id_jns_pelayanan_det';
    public $timestamps = false;

}
