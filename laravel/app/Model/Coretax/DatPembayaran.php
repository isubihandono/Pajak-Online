<?php

namespace App\Model\Coretax;

use Illuminate\Database\Eloquent\Model;

class DatPembayaran extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_PEMBAYARAN';

    public $timestamps = false;

    protected $primaryKey = 'id_bayar';

    protected $guarded = [];

    const STATUS_AKTIF = '90025001';

}
