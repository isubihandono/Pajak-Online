<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RejectorHistory extends Model
{
    // protected $connection = 'tsd';
    protected $table = 'k_surat_reject_remarks_history';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = [];
}
