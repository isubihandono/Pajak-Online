<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DatSubjekBadan extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_SUBJEK_BADAN';

    public $timestamps = false;

    protected $primaryKey = 'id_npwpd_badan';

    protected $guarded = [];
}
