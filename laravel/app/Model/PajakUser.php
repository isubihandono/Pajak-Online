<?php

namespace App\model;

use Illuminate\Database\Eloquent\Model;

class PajakUser extends Model
{
    protected $table = 'TBL_D_PAJAK_USER';
    protected $primaryKey = 'pajakuserid';
    public $timestamps = false;
}
