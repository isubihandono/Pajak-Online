<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefTemplatePelayanan extends Model
{
    protected $connection = 'coretax';

    public $table = 'REF_TEMPLATE_PELAYANAN';

    public $timestamps = false;
}
