<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class LogRetribusi extends Model
{
    //protected $connection = 'oracle';
    protected $primaryKey = 'id';
    protected $table = 'LOG_RETRIBUSI';
    public $timestamps = false;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
    
}
