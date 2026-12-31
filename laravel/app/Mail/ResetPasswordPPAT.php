<?php

namespace App\Mail;

use App\Model\PPAT;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ResetPasswordPPAT extends Mailable
{
    use Queueable, SerializesModels;

    public $ppat;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(PPAT $ppat)
    {
        $this->ppat = $ppat;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail-content.reset_password_ppat');
    }
}
