<?php

namespace App\Mail;

use App\Model\BPHTB;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class BPHTBInvoice extends Mailable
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
        return $this->view('mail-content.bphtb-invoice')
                ->attach($this->bphtb->path.'/invoice_'.$this->bphtb->kodedaftar.'.pdf', [
                    'as' => 'invoice_'.$this->bphtb->kodedaftar.'.pdf',
                    'mime' => 'application/pdf',
                ]);
    }
}
