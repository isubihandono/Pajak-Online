<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TipePenerimaSurat extends Model
{
    protected $table = 'k_ref_tipe_penerima_surat';
    protected $primaryKey = 'tipe_penerima_id';
    public $timestamps = false;

    protected $guarded = [];
}
