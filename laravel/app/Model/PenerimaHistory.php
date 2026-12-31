<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class PenerimaHistory extends Model
{
    // protected $connection = 'tsd';
    protected $table = 'k_surat_penerima_history';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = [];
}
