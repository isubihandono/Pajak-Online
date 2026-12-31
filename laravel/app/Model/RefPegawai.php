<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefPegawai extends Model
{
    protected $connection = 'coretax';

    public $table = 'REF_PEGAWAI';

    public $timestamps = false;

    protected $primaryKey = 'id';

    protected $guarded = [];
}

