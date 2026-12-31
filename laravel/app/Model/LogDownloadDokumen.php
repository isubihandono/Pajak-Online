<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class LogDownloadDokumen extends Model
{
    protected $table = 'LOG_DOWNLOAD_DOKUMEN';

    protected $primaryKey = 'ID_LOG';
    
    public $timestamps = false;

    protected $guarded = [];


}
