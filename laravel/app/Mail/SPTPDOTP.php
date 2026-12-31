<?php

namespace App\Mail;

use App\Model\MSPTPDSP2D;
use App\Model\SPTPDPetugas;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class SPTPDOTP extends Mailable
{
    use Queueable, SerializesModels;

    public $sptpd;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(MSPTPDSP2D $sptpd)
    {
        $this->sptpd = $sptpd;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Kode Verifikasi SPTPTD')->view('mail-content.sptpd-otp');
    }
}
