<?php

namespace App\Mail;

use App\Model\BPHTB;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class BPHTBApproved extends Mailable
{
    use Queueable, SerializesModels;

    public $bphtb;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(BPHTB $bphtb)
    {
        $this->bphtb = $bphtb;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail-content.bphtb-approved');
    }
}
