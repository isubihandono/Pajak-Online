<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RefFaq extends Model
{
    protected $table = 'REF_FAQ';
    // protected $primaryKey = 'ID';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
}
