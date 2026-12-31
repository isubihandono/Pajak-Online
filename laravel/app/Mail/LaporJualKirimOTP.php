<?php

namespace App\Mail;

use App\Model\DPelayananLaporJual;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class LaporJualKirimOTP extends Mailable
{
    use Queueable, SerializesModels;

    public $DPelayanan;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(DPelayananLaporJual $DPelayanan)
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
        return $this->subject('Kode Verifikasi Permohonan Lapor Jual Kendaraan')->view('mail-content.laporjual-otp');
    }
}
