<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class VRetribusi extends Model
{
    protected $connection = 'oracle2';
    protected $table = 'V_PENDAPATAN';
    const CREATED_AT= 'tanggal_penetapan';
    const UPDATED_AT= null;    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
    protected $fillable=['*'];
}
