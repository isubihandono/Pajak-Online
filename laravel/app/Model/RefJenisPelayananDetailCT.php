<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefJenisPelayananDetailCT extends Model
{
    protected $table = 'REF_JENIS_PELAYANAN_DETAIL_NEW';
    protected $primaryKey = 'id_jns_pelayanan_det';

    public $timestamps = false;

    public function jenis_pelayanan() {
        return $this->belongsTo('App\Model\RefJenisPelayananCT', 'id_jns_pelayanan', 'id_jns_pelayanan');
    }
    
    public function jenis_pajak() {
        return $this->belongsTo('App\Model\RefJenisPajakCT', 'id_jns_pajak', 'id_jenis_pajak');
    }

    protected $guarded = [];
}
