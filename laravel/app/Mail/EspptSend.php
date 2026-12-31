<?php

namespace App\Mail;

use App\Model\BPHTB;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class EspptSend extends Mailable
{
    use Queueable, SerializesModels;

    public $esppt;
    public $user;
    public $status;
    public $attachmentPath;
    public $pesan_gagal;
    public $url_download_esppt;
    public $isNewUserCreated;
    public $param;


    /**
     * Create a new message instance.
     * @status; 1 = berhasil, 2 = gagal
     *
     * @return void
     */
    public function __construct($esppt, $user, $status, $attachmentPath, $pesan_gagal, $url_download_esppt, $isNewUserCreated, $param)
    {
        $this->esppt = $esppt;
        $this->user = $user;
        $this->status = $status;
        $this->attachmentPath = $attachmentPath;
        $this->pesan_gagal = $pesan_gagal;
        $this->url_download_esppt = $url_download_esppt;
        $this->isNewUserCreated = $isNewUserCreated;
        $this->param = $param;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        if($this->status == 1) {
            return $this->view('mail-content.esppt_mail')
                ->subject("eSPPT " .$this->esppt->nop ." " .$this->esppt->thn_pajak);
               /*  ->attach($this->attachmentPath, [
                    'mime' => 'application/pdf',
                ]); */
        } else {
            return $this->view('mail-content.esppt_mail')
                ->subject("Hasil Verifikasi eSPPT " .$this->esppt->nop ." " .date('Y'));
        }
    }
}
