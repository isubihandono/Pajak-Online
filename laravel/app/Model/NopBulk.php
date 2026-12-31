<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class NopBulk extends Model
{
    protected $table = "S_CETAK_ESPPT";
    protected $guarded = [];
  
    protected $fillable = [
        'ID', 'UNIT_ID', 'THN_PAJAK', 'KD_KELURAHAN', 'TARIF', 'VERSI_CETAKAN',
        'NOP', 'INSERT_DATE', 'STATUS', 'PASSPHRASE', 'NIK'
    ];
}
