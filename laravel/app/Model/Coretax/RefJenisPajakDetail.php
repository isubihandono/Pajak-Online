<?php

namespace App\Model\Coretax;

use Illuminate\Database\Eloquent\Model;

class RefJenisPajakDetail extends Model
{

    protected $connection = "coretax";
    protected $table = 'REF_JENIS_PAJAK_DETAIL';
    protected $primaryKey = 'id_jns_pajak_det';
    public $timestamps = false;

}
