<?php

namespace App\Mail;

use App\Model\MPermohonanPelayanan;
use App\Model\PermohonanPetugas;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class TTENotifikasiPemohon extends Mailable
{
    use Queueable, SerializesModels;

    public $noSurat;
    public $status;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(String $noSurat)
    {
        $this->noSurat = $noSurat;
    }

    public function setStatus(String $status)
    {
        $this->status = $status;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject("Proses surat TTE telah selesai.")->view('mail-content.notifikasi-tte-pemohon');
    }
}
