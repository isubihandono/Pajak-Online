<?php

namespace App\Mail;

use App\Model\MasterPelayanan;
use App\Model\MPelunasanBertahap;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ReklameSkpdApproved extends Mailable
{
    use Queueable, SerializesModels;
    public $MPelayanan;
    public $attachment;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($nomor_surat, $path_attachment)
    {
        $this->MPelayanan = MasterPelayanan::join('k_m_data_surat', 'tbl_master_pelayanan.no_ketetapan_baru', '=', 'k_m_data_surat.nomor_surat')
                            ->where([
                                ['k_m_data_surat.nomor_surat', '=', $nomor_surat]
                            ])->first();
        $this->attachment = $path_attachment;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail-content.reklame_stpd_tte')
        ->attach($this->attachment, [
            'as' => $this->MPelayanan->nama_file,
            'mime' => 'application/pdf',
        ]);
    }
}
