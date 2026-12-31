<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class LogEmail extends Model
{
    protected $table = 'log_email';
    protected $primaryKey = 'id_log_email';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
}
