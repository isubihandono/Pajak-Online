<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class PemarafHistory extends Model
{
    // protected $connection = 'tsd';
    protected $table = 'k_surat_pemaraf_history';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = [];
}
