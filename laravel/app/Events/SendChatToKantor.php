<?php

namespace App\Events;

use App\Model\Thread;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

/**
 * NOTES
 *
 * KONSEPnya buat channel per thread
 * how to know user inside the thread V
 * Channel: KonsultasiWP.{thread_id}
 * event sendToWp listened by wp
 * event sendToKantor listened by petugas
 *
 * problem
 * how to know other petugas send message?
 * use thread_id as key
 *
 * while on other page except messages how to get thread_id ?
 * ans:
 *
 * new concept
 * petugas listen to channel App.Petugas.Kantorid
 * and broadcast event sendWPChat and sendchattokantor
 *
 * WP listen to channel KonsultasiWP.User.{userid}
 * and broadcast event sendChatToKantor
 *
 */

class SendChatToKantor implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $data, $kantor_id;
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
        $thread = Thread::find($data['thread_id']);
        $this->kantor_id = $thread->kantor_id;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\PrivateChannel
     */
    public function broadcastOn()
    {
        return new PrivateChannel('App.Petugas.' . $this->kantor_id);
    }

    public function broadcastWith()
    {
        return $this->data;
    }
}
