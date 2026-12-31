<?php

namespace App\Mail;

use App\Model\Petugas;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ResetPasswordPetugas extends Mailable
{
    use Queueable, SerializesModels;

    public $petugas;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Petugas $petugas)
    {
        $this->petugas = $petugas;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail-content.reset_password_petugas');
    }
}
