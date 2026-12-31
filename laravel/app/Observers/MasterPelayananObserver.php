<?php

namespace App\Observers;

use App\Model\MasterPelayanan;
use Exception;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use PhpParser\Node\Stmt\TryCatch;

class MasterPelayananObserver
{

    /**
     * Handle the m permohonan pelayanan "updated" event.
     *
     * @param  \App\MPermohonanPelayanan  $mPermohonanPelayanan
     * @return void
     */
    public function updated(MasterPelayanan $masterPelayanan)
    {
        if($masterPelayanan->isDirty('status')){
            $listStatus = [2,5];
            if (in_array($masterPelayanan->status, $listStatus)){
                $data = [
                    'nama_pelayanan' => $masterPelayanan->pelayanan->pelayanan,
                    'url' => url('/petugas/pelayanan', $masterPelayanan->id),
                ];

                $viewPelayanan = \App\Model\VMasterPelayanan::with('kantor')->where('id', $masterPelayanan->id)->first();
                if ($viewPelayanan){
                    $kantor = $viewPelayanan->kantor;
                    try{
                        if ($kantor && $kantor->email){
                            $content = new \App\Mail\PelayananNotifikasiPelayananBaru($data);
                            Mail::to($kantor->email)->send($content);
                        }
                    }catch(Exception $ex){
                        Log::error('kirim notifikasi email MasterPelayanan ' ,[$ex->getMessage()]);
                    }
                }
            }
        }
    }
}
