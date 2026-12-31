<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class LogSalinanEsppt extends Model
{
    protected $table = 'TBL_SALINAN_ESPPT_LOG';
    protected $primaryKey = 'id';
    public $timestamps = false;

    public static function createLog($nopd, $message, $tahun_pajak) {

        $log = new LogSalinanEsppt;
        $log->nopd = $nopd;
        $log->keterangan_error = $message;
        $log->pelayanan_sub_id = '1400500';
        $log->session_user = auth()->user()->nik_npwp_nokehakiman;

        $log->save();
    }
}
