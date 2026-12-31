<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefJenisSubPelayananCT extends Model
{
    protected $table = 'REF_JENIS_PELAYANAN_DETAIL_NEW';
    protected $primaryKey = 'id_jns_pelayanan_det';
    public $timestamps = false;
}
