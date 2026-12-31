<?php

namespace App\Mail;

use App\Model\BPHTB;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class BPHTBPembatalan extends Mailable
{
    use Queueable, SerializesModels;

    public $nop;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(String $nop)
    {
        $this->nop = $nop;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail-content.bphtb-pembatalan');
    }
}
