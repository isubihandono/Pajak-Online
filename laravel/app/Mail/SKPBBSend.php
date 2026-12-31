<?php

namespace App\Mail;

use App\Model\BPHTB;
use App\Model\LogEmail;
use App\Model\MPermohonanPelayanan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class SKPBBSend extends Mailable
{
    use Queueable, SerializesModels;

    public $nopel;
    public $jnspelayanan;
    public $nama_dokumen_sk;
    public $path_dokumen_sk;
    public $m_permohonan_id;
    public $no_pelayanan;
    public $pelayanan;
    public $email;

    /**
     * Create a new message instance.
     * @status; 1 = berhasil, 2 = gagal
     *
     * @return void
     */
    public function __construct($nopel, $jnspelayanan, $nama_dokumen_sk, $path_dokumen_sk, $m_permohonan_id, $no_pelayanan, $email)
    {
        $this->nopel = $nopel;
        $this->jnspelayanan = $jnspelayanan;
        $this->nama_dokumen_sk = $nama_dokumen_sk;
        $this->path_dokumen_sk = $path_dokumen_sk;
        $this->m_permohonan_id = $m_permohonan_id;
        $this->no_pelayanan = $no_pelayanan;
        $this->email = $email;
        $this->pelayanan = MPermohonanPelayanan::where('nopel_sync', $nopel)->first();
    }

    /**
     * Build the message.
     *
     *
     * @return $this
     */
    public function build()
    {
        if($this->jnspelayanan == '14013') {
            return $this->view('mail-content.sk_pbb_mail')
                ->subject("Pemberitahuan Permohonan " .$this->jnspelayanan." SK-NJOP Nomor Permohonan : " .$this->no_pelayanan);
        } else {
            return $this->view('mail-content.sk_pbb_mail')
                ->subject("Pemberitahuan Permohonan " .$this->jnspelayanan." Nomor Permohonan : " .$this->no_pelayanan);
        }
    }

    public function handleSuccess()
    {
        Log::info('handle sukses email pbb');
        Log::info('Email sent successfully to: ' . $this->email);

        Log::info('Pelayanan ' . $this->pelayanan);

        // parent::send($mailer);
        $logEmail = new LogEmail();
        if(!empty($this->pelayanan)){
            $logEmail->id_jenis_pajak = $this->pelayanan->id_jenis_pajak;
            $logEmail->keterangan = 'Email Berhasil Dikirim';
            $logEmail->email = $this->email;
            $logEmail->status = 200;
            $logEmail->id_jenis_pelayanan = $this->pelayanan->id_jenis_pelayanan;
            $logEmail->id_pelayanan = $this->m_permohonan_id;
            $logEmail->no_pelayanan = $this->no_pelayanan;
            $logEmail->save();
        } else {
            $logEmail->id_jenis_pajak = 0;
            $logEmail->keterangan = 'SK Mutasi PBB Email Berhasil Dikirim';
            $logEmail->email = $this->email;
            $logEmail->status = 200;
            $logEmail->id_jenis_pelayanan = 0;
            $logEmail->id_pelayanan = '';
            $logEmail->no_pelayanan = $this->no_pelayanan;
            $logEmail->save();
        }
    }

    public function handleFailure($exception)
    {
        Log::error('handle failed email pbb');
        Log::error('Email sent successfully to: ' . $this->email);
        Log::error('Pelayanan ' . $this->pelayanan);
        $logEmail = new LogEmail();
        if(!empty($this->pelayanan)){
            $logEmail->id_jenis_pajak = $this->pelayanan->id_jenis_pajak;
            $logEmail->keterangan = 'Email Gagal Dikirim';
            $logEmail->email = $this->email;
            $logEmail->status = 400;
            $logEmail->id_jenis_pelayanan = $this->pelayanan->id_jenis_pelayanan;
            $logEmail->id_dokumen = $this->m_permohonan_id;
            $logEmail->message = $exception->getMessage();
            $logEmail->save();
        } else {
            $logEmail->id_jenis_pajak = 0;
            $logEmail->keterangan = 'SK Mutasi PBB Email Gagal Dikirim';
            $logEmail->email = $this->email;
            $logEmail->status = 400;
            $logEmail->id_jenis_pelayanan = 0;
            $logEmail->id_dokumen = '';
            $logEmail->message = $exception->getMessage();
            $logEmail->save();
        }
    }
}
