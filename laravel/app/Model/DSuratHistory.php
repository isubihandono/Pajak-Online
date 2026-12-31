<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DSuratHistory extends Model
{
    protected $table = 'k_d_data_surat_history';
    protected $primaryKey = 'd_surat_id';
    public $timestamps = false;
    protected $guarded = [];
}
