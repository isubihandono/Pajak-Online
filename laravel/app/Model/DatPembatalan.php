<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DatPembatalan extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_PEMBATALAN';

    public $timestamps = false;

    protected $primaryKey = 'id_pembatalan';

    protected $guarded = [];
}
