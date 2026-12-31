<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Browser;

class LogLacakPermohonan extends Model
{
    protected $table = 'LOG_LACAK_PERMOHONAN';
    protected $primaryKey = 'id_log_lacak';
    public $timestamps = false;

    public static function createLog() {
        $log = new LogLacakPermohonan;
        $agent = 'desktop';
        if(Browser::isMobile()) $agent = 'mobile';
        if(Browser::isTablet()) $agent = 'tablet';

        $log->browser_name = Browser::browserFamily();
        $log->browser_type = Browser::browserVersion();
        $log->device_name = Browser::deviceFamily();
        $log->device_type = Browser::deviceModel();
        $log->platform_name = Browser::platformFamily();
        $log->platform_version = Browser::platformVersion();
        // $log->log_ip = $_SERVER['REMOTE_ADDR'];
        $log->log_ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? null;
        $log->log_date = date('Y-m-d H:i:s');
        $log->log_agent = $agent;
        $log->source = 'JAKI';

        $log->save();
    }
}
