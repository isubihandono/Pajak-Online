<?php

namespace App\Mail;

use App\Model\DPelayananReklame;
use App\Model\SPTPDPetugas;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class PelayananOTP extends Mailable
{
    use Queueable, SerializesModels;

    public $DPelayanan;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(DPelayananReklame $DPelayanan)
    {
        $this->DPelayanan = $DPelayanan;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Kode Verifikasi Pelayanan Perpanjangan Reklame')->view('mail-content.pelayanan-otp');
    }
}
