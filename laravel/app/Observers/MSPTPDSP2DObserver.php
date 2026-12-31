<?php

namespace App\Observers;

use App\Model\MSPTPDSP2D;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Exception;

class MSPTPDSP2DObserver
{

    /**
     * Handle the m s p t p d s p2 d "updated" event.
     *
     * @param  \App\Model\MSPTPDSP2D  $mSPTPDSP2D
     * @return void
     */
    public function updated(MSPTPDSP2D $mSPTPDSP2D)
    {
        if ($mSPTPDSP2D->isDirty('status')) {
            if ($mSPTPDSP2D->status == 2) {
                $this->_sendEmail($mSPTPDSP2D);
            }
        }
    }

    private function _sendEmail(MSPTPDSP2D $mSPTPDSP2D)
    {
        $kantor = null;
        if ($mSPTPDSP2D->refSP2D && $mSPTPDSP2D->refSP2D->kantor) {
            $kantor = $mSPTPDSP2D->refSP2D->kantor;
        };
        $data = [
            'nama_pelayanan' => "Pelaporan Pajak",
            'url' => url('/petugas/pelaporan', [$mSPTPDSP2D->id]),
        ];
        $content = new \App\Mail\PelayananNotifikasiPelaporan($data);

        if ($kantor && $kantor->email) {
            try {
                Mail::to($kantor->email)->send($content);
            } catch (Exception $error) {
                Log::error('kirim notifikasi email petugas MSPTPDSP2D', [$error->getMessage()]);
            }
        }
    }
}
