<?php

namespace App\Model;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use yajra\Oci8\Eloquent\OracleEloquent as Eloquent;

class PPATHistory extends Authenticatable
{
    use Notifiable;

    protected $table = 'TBL_M_USER_PPAT_HIS';
    protected $primaryKey = 'userid';
    public $timestamps = false;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];
}
