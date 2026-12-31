<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class PetugasPasswordHistory extends Model
{

    protected $table = 'TBL_M_USER_PETUGAS_PASSWORD_HISTORY';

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
        'password'
    ];

}
