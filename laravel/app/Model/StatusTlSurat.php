<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class StatusTlSurat extends Model
{
    // protected $connection = 'tsd';
    protected $table = 'k_ref_status_tl_data_surat';
    protected $primaryKey = 'status_surat_id';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
}
