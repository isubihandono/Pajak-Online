<?php

namespace App\Model;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class TblApiAuth extends Authenticatable
{
    use Notifiable;

    protected $table = 'TBL_API_AUTH';
    protected $primaryKey = 'ID';
    public $timestamps = false;
    public $sequence = 'SEQ_TBL_API_AUTH';
    const CREATED_AT = 'CREATE_AT';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

}
