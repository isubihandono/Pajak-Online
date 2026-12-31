<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DokumenPendukungCoreTax extends Model
{
    protected $connection = 'coretax';

    protected $table = 'DAT_DOKUMEN ';
    protected $primaryKey = 'id_dokumen';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

}
