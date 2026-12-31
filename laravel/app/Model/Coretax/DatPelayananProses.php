<?php

namespace App\Model\Coretax;

use Illuminate\Database\Eloquent\Model;

class DatPelayananProses extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_PELAYANAN_PROSES';

    public $timestamps = false;

    protected $primaryKey = 'id_pelayanan_proses';

    protected $guarded = [];
}
