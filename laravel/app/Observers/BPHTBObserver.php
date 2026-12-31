<?php

namespace App\Observers;

use App\Model\BPHTB;
use App\Model\JenisPajak;
use App\Model\DokumenPendukung;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Exception;

class BPHTBObserver
{
    private $_listStatus = [1,8 ,6,7,5];
    /**
     * Handle the b p h t b "created" event.
     *
     * @param  \App\BPHTB  $bPHTB
     * @return void
     */
    public function created(BPHTB $bPHTB)
    {
        if($bPHTB->isDirty('status')){
            if (in_array($bPHTB->status, $this->_listStatus)){
                $this->_sendEmail($bPHTB);
            }
        }
    }

    /**
     * Handle the b p h t b "updated" event.
     *
     * @param  \App\BPHTB  $bPHTB
     * @return void
     */
    public function updated(BPHTB $bPHTB)
    {
        if($bPHTB->isDirty('status')){
            if (in_array($bPHTB->status, $this->_listStatus)){
                $this->_sendEmail($bPHTB);
            }
        }
    }

    private function _sendEmail($bPHTB){
        $jenisPelayanan = DokumenPendukung::where([
                'jenispajakid' => JenisPajak::BPHTB,
                'nomorobjekpajak' => $bPHTB->kodedaftar,
                'objekpajakid' => $bPHTB->sspdbphtbid,
        ])->first();

        $data = [
            'nama_pelayanan' => ($jenisPelayanan) ? $jenisPelayanan->pelayanan->pelayanan : "Pelayanan BPHTB",
            'url' => url('/petugas/pelayanan', [$bPHTB->sspdbphtbid, 'bphtb']),
        ];
        $content = new \App\Mail\PelayananNotifikasiPelayananBaru($data);
        $kantor = \App\Model\Kantor::where('id', $bPHTB->kantorid)->first();

        if ($kantor && $kantor->email){
            try{
                Mail::to($kantor->email)->send($content);
            }catch(Exception $error){
                Log::error('kirim notifikasi email BPHTB ' , [$error->getMessage()]);
            }
        }
    }
}
