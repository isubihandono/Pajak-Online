<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DatSubjekPribadi extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_SUBJEK_PRIBADI';

    public $timestamps = false;

    protected $primaryKey = 'id_npwpd_op';

    protected $guarded = [];
}

