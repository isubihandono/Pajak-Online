<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DatPelayananDetail extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_PELAYANAN_DETAIL';

    public $timestamps = false;

    protected $primaryKey = 'id_pelayanan_detail';

    protected $guarded = [];
}
