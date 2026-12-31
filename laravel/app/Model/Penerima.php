<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Penerima extends Model
{
    // protected $connection = 'tsd';
    protected $table = 'k_surat_penerima';
    protected $primaryKey = 'id';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
}
