<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefTemplateDokumenPelayanan extends Model
{
    protected $table = 'REF_TEMPLATE_DOKUMEN_PEL_NEW';
    protected $primaryKey = 'id_template_dok_pel';

    public $timestamps = false;

    public function jenis_pajak() {
        return $this->belongsTo('App\Model\RefJenisPajakCT', 'jenispajakid', 'id_jns_pajak');
    }

    public function detail_pelayanan()
    {
        return $this->belongsTo('App\Model\RefJenisPelayananDetailCT');
    }

    protected $guarded = [];
}
