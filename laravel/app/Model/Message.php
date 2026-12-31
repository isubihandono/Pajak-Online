<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'MESSAGE';
    // public $timestamps = true;
    public $guarded = [];
    public $sequence = "SEQ_MESSAGE";

    public function thread()
    {
        return $this->belongsTo('App/Model/Thread');
    }

    public function scopeUnread() {
        return $this->where('seen', 0);
    }

    public function user()
    {
        return $this->belongsTo('App\Model\User', 'sender_id', 'userid');
    }

    public function petugas()
    {
        return $this->belongsTo('App\Model\Petugas', 'sender_id', 'userid');
    }

    public function checkSenderType()
    {
        # code...
    }
}
