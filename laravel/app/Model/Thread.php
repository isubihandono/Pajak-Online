<?php

namespace App\Model;

use App\Events\SendWPChat;
use Illuminate\Database\Eloquent\Model;

class Thread extends Model
{
    protected $table = 'THREAD';
    // protected $primaryKey = 'sspdid';
    public $timestamps = false;
    public $guarded = [];
    public $sequence = "SEQ_THREAD";

    public function jenis_thread()
    {
        return $this->belongsTo('App\Model\RefJenisThread', 'jenis_thread_id', 'id');
    }

    public function pelayanan_umum()
    {
        return $this->belongsTo('App\Model\RefJenisThread', 'jenis_thread_id', 'id');
    }

    public function kantor()
    {
        return $this->belongsTo('App\Model\Kantor');
    }

    public function messages()
    {
        return $this->hasMany('App\Model\Message');
    }

    public function user()
    {
        return $this->belongsTo('App\Model\User', 'user_id', 'userid');
    }

    public function ppat()
    {
        return $this->belongsTo('App\Model\PPAT', 'user_id', 'userid');
    }

    public function readMessages(array $fromWhichActor)
    {
        $currentUserId = auth()->id();
        if (count($this->messages) <= 0 || !$currentUserId) return $this;
        foreach ($this->messages as $msg) {
            $fromSystem = $msg->sender_name == "SYSTEM";
            if (in_array($msg->sender_type, $fromWhichActor) || $fromSystem) {
                $msg->seen = 1;
                $msg->save();
            }
        }
    }

    public static function generateMessageBySystem($body)
    {
        $thread = Thread::firstOrCreate([
            'user_id' => auth()->user()->userid,
            'kantor_id' => null
        ]);

        $sanitizedString = strip_tags($body);
        $limitedString = substr_replace($sanitizedString, " ...", 99);
        $thread->subject = $limitedString; 

        $message = new Message;
        $message->thread_id = $thread->id;
        $message->sender_name = "SYSTEM";
        $message->sender_type = "SYSTEM";
        $message->jabatan_petugas = "SYSTEM";
        $message->message = $body;
        $message->save();

        // event(new SendWPChat($message->toArray()));
        $thread->save();

        return $message;
    }
}
