<?php

namespace App\Model\Coretax;

use Illuminate\Database\Eloquent\Model;

class DatDokumen extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_DOKUMEN';

    public $timestamps = false;

    protected $guarded = [];
}
