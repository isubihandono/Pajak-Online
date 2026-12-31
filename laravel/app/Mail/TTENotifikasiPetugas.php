<?php

namespace App\Mail;

use App\Model\MSurat;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class TTENotifikasiPetugas extends Mailable
{
    use Queueable, SerializesModels;

    public $noSurat;
    public $url;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(MSurat $mSurat)
    {
        $this->noSurat = $mSurat->nomor_surat;
        $this->url = url("/petugas/ttdsk?id=$mSurat->m_surat_id");
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject("Proses surat TTE.")->view('mail-content.notifikasi-tte-petugas');
    }
}
