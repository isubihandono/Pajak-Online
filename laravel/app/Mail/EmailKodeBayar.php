<?php

namespace App\Mail;

use App\Model\KodeBayarWait;
use App\Model\Register;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class EmailKodeBayar extends Mailable
{
    use Queueable, SerializesModels;

    public $kodebayar;
    public $attachment;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(KodeBayarWait $kodebayar, $path = '')
    {
        $this->kodebayar = $kodebayar;
        $this->attachment = $path;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

        if ($this->attachment === '') {
            return $this->view('mail-content.kodebayar');
        }
        return $this->view('mail-content.kodebayar')
            ->attach($this->attachment, [
                'as' => 'invoice_' . $this->kodebayar->kodebayar . '.pdf',
                'mime' => 'application/pdf',
            ]);
    }
}
