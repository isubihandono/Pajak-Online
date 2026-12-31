<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefTemplateDokumenPel extends Model
{
    protected $connection = 'coretax';
    protected $table = 'REF_TEMPLATE_DOKUMEN_PEL';
    protected $primaryKey = 'id_template_dok_pel';

    public $timestamps = false;


    protected $guarded = [];
}
