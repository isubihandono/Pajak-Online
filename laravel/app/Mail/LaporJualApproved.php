<?php

namespace App\Mail;

use App\Model\MasterPelayanan;
use App\Model\PelayananPetugas;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class LaporJualApproved extends Mailable
{
    use Queueable, SerializesModels;

    public $MPelayanan;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(MasterPelayanan $MPelayanan)
    {
        $this->MPelayanan = $MPelayanan;
        $this->MPelayanan->pesan_verifikasi = PelayananPetugas::where('idnopelayanan', $MPelayanan->id)->orderBy('id', 'desc')->first()->keterangan;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Berkas Pelayanan di Terima.')->view('mail-content.laporjual-approved');
    }
}
