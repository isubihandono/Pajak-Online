<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefJenisPajakCT extends Model
{
    protected $table = 'REF_JENIS_PAJAK_NEW';
    protected $primaryKey = 'id_jenis_pajak';
    public $timestamps = false;

    public function jenis_pelayanan() {
        return $this->hasMany('App\Model\RefJenisPelayananCT', 'id_jns_pajak', 'id_jenis_pajak');
    }
}
