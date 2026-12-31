<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefJenisPelayananCT extends Model
{
    protected $table = 'REF_JENIS_PELAYANAN_NEW';
    protected $primaryKey = 'id_jns_pelayanan';
    public $timestamps = false;

    public static function getJenisPelayanan($jenisPajak){
        return self::where('id_jns_pajak', $jenisPajak)->where('status_aktif', 'Y')->orderBy('urut', 'asc')->get();
    }

    public function jenis_pajak() {
        return $this->belongsTo('App\Model\RefJenisPajakCT', 'id_jns_pajak', 'id_jenis_pajak');
    }

    public function jenis_pelayanan_detail() {
        return $this->hasMany('App\Model\RefJenisPelayananDetailCT', 'id_jns_pelayanan', 'id_jns_pelayanan');
    }
}
