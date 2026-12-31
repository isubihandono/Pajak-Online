<?php

namespace App\Model\Coretax;

use Illuminate\Database\Eloquent\Model;

class RefJenisPajak extends Model
{

    protected $connection = "coretax";
    protected $table = 'REF_JENIS_PAJAK';
    protected $primaryKey = 'id_jenis_pajak';
    public $timestamps = false;



    public function jenis_pelayanan() {
        return $this->hasMany('App\Model\RefJenisPelayananCT', 'id_jns_pajak', 'id_jenis_pajak');
    }

    public static function listJenisPajakSp2d(){
        return ['hotel', 'hiburan', 'parkir', 'pbbkb', 'penerangan', 'restoran'];
    }

}
