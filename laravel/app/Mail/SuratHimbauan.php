<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class SuratHimbauan extends Mailable
{
    use Queueable, SerializesModels;
    public $data_kontent;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data_kontent)
    {
        
        $this->data_kontent = $data_kontent;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail-content.surathimbauan');
    }
}
