<?php

namespace App\Mail;

use App\Model\MSPTPDSP2D;
use App\Model\SPTPDPetugas;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class SPTPDRejected extends Mailable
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
        $this->sptpd->pesan_verifikasi = SPTPDPetugas::where('idsptpd', $sptpd->id)->orderBy('id', 'desc')->first()->keterangan;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail-content.sptpd-rejected');
    }
}
