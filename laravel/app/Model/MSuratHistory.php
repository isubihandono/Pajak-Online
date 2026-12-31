<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MSuratHistory extends Model
{
    // protected $connection = 'tsd';
    protected $table = 'k_m_data_surat_history';
    protected $primaryKey = 'm_surat_id';
    public $timestamps = false;
    protected $guarded = [];
}
