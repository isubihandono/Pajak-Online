<?php

namespace App\Mail;

use App\Model\BPHTB;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class Sp2dInvoice extends Mailable
{
    use Queueable, SerializesModels;

    public $sp2d;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(BPHTB $sp2d)
    {
        $this->sp2d = $sp2d;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail-content.sp2d-invoice')
                ->attach($this->bphtb->path.'/invoice_'.$this->bphtb->kodedaftar.'.pdf', [
                    'as' => 'invoice_'.$this->bphtb->kodedaftar.'.pdf',
                    'mime' => 'application/pdf',
                ]);
    }
}
