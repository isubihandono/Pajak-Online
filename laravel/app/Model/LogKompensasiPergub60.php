<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class LogKompensasiPergub60 extends Model
{
    protected $table = 'TBL_LOG_KOMPENSASI_PERGUB60';
    protected $primaryKey = 'id';
    public $timestamps = false;

    public static function createLog($nopd, $pelayanan_sub_id, $message) {
        $log = new LogKompensasiPergub60;
        $log->nopd = $nopd;
        $log->status = $message;
        $log->tahun_pajak = '2021';
        $log->pelayanan_sub_id = $pelayanan_sub_id;
        $log->session_user = auth()->user()->nik_npwp_nokehakiman;

        $log->save();
    }
}
