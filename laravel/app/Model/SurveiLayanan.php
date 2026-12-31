<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SurveiLayanan extends Model
{
    protected $table = 'TBL_SURVEI_LAYANAN';
    // protected $primaryKey = 'ID';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public static function getActive()
    {
        return SurveiLayanan::select("link")->where("STATUS_AKTIF", 1)->first();
    }

}
