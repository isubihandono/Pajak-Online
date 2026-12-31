<?php

namespace App\Observers;

use App\Model\MPermohonanPelayanan;
use Exception;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class MPermohonanPelayananObserver
{

    /**
     * Handle the m permohonan pelayanan "updated" event.
     *
     * @param  \App\Model\MPermohonanPelayanan  $mPermohonanPelayanan
     * @return void
     */
    public function updated(MPermohonanPelayanan $mPermohonanPelayanan)
    {
        //when status is changed
        if($mPermohonanPelayanan->isDirty('status_permohonan')){
            $listStatus = [3,5];
            if (in_array($mPermohonanPelayanan->status_permohonan, $listStatus)){
                $data = [
                    'nama_pelayanan' => $mPermohonanPelayanan->jenis_pelayanan->nama,
                    'url' => url('/petugas/umum', $mPermohonanPelayanan->m_permohonan_id),
                ];
                $content = new \App\Mail\PelayananNotifikasiPelayananBaru($data);
                $kantor = \App\Model\Kantor::where('id', $mPermohonanPelayanan->unit_kewenangan)->first();

                if ($kantor && $kantor->email){
                    try{
                        // Mail::to($kantor->email)->send($content);
                    }catch(Exception $error){
                        Log::error('kirim email notifikasi MPermohonanaPelayanan' , [$error->getMessage()]);
                    }
                }
            }
        }
    }
}
