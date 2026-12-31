<?php

namespace App\Mail;

use App\Model\MPelunasanBertahap;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class SuratKeluar extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($nomor_surat)
    {
        $this->pelunasan_bertahap = MPelunasanBertahap::where("nomor_surat", $nomor_surat)->first();
        $this->attachment = $this->pelunasan_bertahap->path_sk;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        if ($this->attachment === '') {
            return $this->view('mail-content.suratkeluar');
        }

        return $this->view('mail-content.suratkeluar')
        ->attach($this->attachment, [
            'as' => $this->pelunasan_bertahap->file_name,
            'mime' => 'application/pdf',
        ]);
    }
}
