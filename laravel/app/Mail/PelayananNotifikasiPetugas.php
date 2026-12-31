<?php

namespace App\Mail;

use App\Model\MPermohonanPelayanan;
use App\Model\PermohonanPetugas;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class PelayananNotifikasiPetugas extends Mailable
{
    use Queueable, SerializesModels;

    public $MPelayanan;
    public $permohonanPetugas;
    public $status;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(MPermohonanPelayanan $MPelayanan, PermohonanPetugas $permohonanPetugas, $status)
    {
        $this->MPelayanan = $MPelayanan;
        $this->permohonanPetugas = $permohonanPetugas;
        $this->status = $status;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject("Berkas Pelayanan di $this->status.")->view('mail-content.pelayanan-notifikasi-petugas');
    }
}