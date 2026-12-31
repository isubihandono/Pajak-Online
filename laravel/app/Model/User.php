<?php

namespace App\Model;

use Laravel\Passport\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;
use yajra\Oci8\Eloquent\OracleEloquent as Eloquent;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'TBL_M_USER';
    protected $primaryKey = 'userid';
    public $timestamps = false;
    public $sequence = "SEQ_USER";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    public function unreadMessageCounter()
    {
        if(!auth()->guard('web')->check()) return;

        $counter = 0;
        $userid = $this->userid;
        $counter = DB::table('thread')
            ->join('message', 'thread.id', '=', 'message.thread_id')
            ->where('message.seen', 0)
            // ->where('message.sender_id', "!=", $userid)
            ->whereRaw("(message.sender_name = 'SYSTEM' OR message.SENDER_TYPE='PETUGAS')")
            ->where('thread.user_id', $userid)
            ->count();

        return $counter;
    }
    
    public function jenis_wp()
    {
        return $this->belongsTo('App\Model\JenisWajibPajak', 'jeniswp', 'jeniswpid');
    }
}
