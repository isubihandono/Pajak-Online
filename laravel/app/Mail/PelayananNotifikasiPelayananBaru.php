<?php

namespace App\Mail;

use App\Model\MPermohonanPelayanan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PelayananNotifikasiPelayananBaru extends Mailable
{
    use Queueable, SerializesModels;

    public $pelayanan;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($pelayanan)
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
        return $this->subject('Notifikasi Permohonan Pelayanan Baru di Pajak Online')->view('mail-content.pelayanan-notifikasi-pelayanan-baru');
    }
}
