<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class JenisWajibPajak extends Model
{
    protected $table = 'TBL_REF_JNS_WAJIB_PAJAK';
    protected $primaryKey = 'jeniswpid';
    public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

}
