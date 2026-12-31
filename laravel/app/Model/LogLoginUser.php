<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Browser;

class LogLoginUser extends Model
{
    protected $table = 'TBL_LOG_LOGIN_USER';
    protected $primaryKey = 'id';
    public $timestamps = false;

    public static function createLog($user_id, $user_type) {
        $log = new LogLoginUser;
        $agent = 'desktop';
        if(Browser::isMobile()) $agent = 'mobile';
        if(Browser::isTablet()) $agent = 'tablet';

        $log->user_type = $user_type;
        $log->user_id = $user_id;
        $log->browser_name = Browser::browserFamily();
        $log->browser_version = Browser::browserVersion();
        $log->device_name = Browser::deviceFamily();
        $log->device_type = Browser::deviceModel();
        $log->platform_name = Browser::platformFamily();
        $log->platform_version = Browser::platformVersion();
        $log->agent = $agent;

        $log->save();
    }
}
