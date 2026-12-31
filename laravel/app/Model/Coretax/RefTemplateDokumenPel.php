<?php

namespace App\Model\Coretax;

use Illuminate\Database\Eloquent\Model;

class RefTemplateDokumenPel extends Model
{
    protected $connection = "coretax";
    protected $table = 'REF_TEMPLATE_DOKUMEN_PEL';
    protected $primaryKey = 'id_jns_pajak_det';
    public $timestamps = false;

}
