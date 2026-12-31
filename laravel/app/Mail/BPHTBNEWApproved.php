<?php

namespace App\Mail;

use App\Model\BPHTBNEW;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Request;
use App\Model\DatPelayananProses;
use App\Model\DatPelayanan;
use App\Helpers\Cetak;
use App\Helpers\HCPHelper;
use App\Component\HcpComponent;

class BPHTBNEWApproved extends Mailable
{
    use SerializesModels;

    public $bphtb;
    protected $pelayanan_proses;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    // public function __construct(BPHTBNEW $bphtb)
    // {
    //     $this->bphtb = $bphtb;
    // }
    public function __construct(DatPelayananProses $pelayanan_proses)
    {
        $this->pelayanan_proses = $pelayanan_proses;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // return $this
        // ->subject("Surat Tanda Terima")
        // ->view('mail-content.bphtb-approved');

        $file = "";
        $file_name = "";
        // $dokumen = Cetak::suratTandaTerima($this->pelayanan_proses->id_pelayanan_proses);
        $pelayanan = DatPelayanan::find($this->pelayanan_proses->id_pelayanan);
        $pelayanan->tgl_pelayanan = date('d F Y');
        // if ($dokumen && $pelayanan) {
        //     $response = (array) HCPHelper::showFile($dokumen->path_dokumen);
        //     $file_name = $dokumen->file_name;
        //     if ($response['error'] === false) {
        //         $file = $response['response']->body();
        //     }
        // }
        return $this->from(config('mail.from.address'), config('mail.from.name'))
            ->subject("Surat Tanda Terima")
            // ->attachData($file, $file_name)
            ->view(
                'mail-content.tanda-terima',
                ['pelayanan' => $pelayanan]
            )->with(['message' => $this]);
    }
}