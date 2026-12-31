<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefBank extends Model
{
    protected $table = 'REF_BANK';
    protected $primaryKey = 'kd_bank';
    public $timestamps = false;
    public $incrementing = false;

    protected $guarded = [];
}
