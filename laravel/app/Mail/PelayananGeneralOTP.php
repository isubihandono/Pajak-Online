<?php

namespace App\Mail;

use App\Model\MPermohonanPelayanan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class PelayananGeneralOTP extends Mailable
{
    use Queueable, SerializesModels;

    public $pelayanan;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(MPermohonanPelayanan $pelayanan)
    {
        $this->pelayanan = $pelayanan;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Kode Verifikasi Permohonan Pelayanan')->view('mail-content.pelayanan-general-otp');
    }
}
