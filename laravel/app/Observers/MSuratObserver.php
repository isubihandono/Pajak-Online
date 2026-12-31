<?php

namespace App\Observers;

use App\Model\MSurat;
use App\Model\StatusSurat;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Exception;

class MSuratObserver
{
    /**
     * Handle the m surat "updated" event.
     *
     * @param  \App\MSurat  $mSurat
     * @return void
     */
    public function updated(MSurat $mSurat)
    {
        if ($mSurat->isDirty('status_surat_id')) {
            if ($mSurat->status_surat_id == StatusSurat::MENUNGGU_APPROVAL_PEMARAF) {
                $this->_kirimEmailPemaraf($mSurat);
            } else if ($mSurat->status_surat_id == StatusSurat::MENUNGGU_APPROVAL_KAUNIT) {
                $this->_kirimEmailKepalaUnit($mSurat);
            } else if (in_array($mSurat->status_surat_id, [StatusSurat::REJECT_DARI_KAUNIT, StatusSurat::REJECT_DARI_PEMARAF])) {
                $this->_kirimEmailPembuatSurat($mSurat);
            } else if (
                $mSurat->status_surat_id == StatusSurat::DITANDATANGANI_KAUNIT
                && $mSurat->sumber == 'PNA'
            ) {
                $this->_kirimEmailWP($mSurat);
            }
        }
    }


    private function _kirimEmailPemaraf(MSurat $mSurat)
    {
        $content = new \App\Mail\TTENotifikasiPetugas($mSurat);
        $daftarPemaraf = $mSurat->pemarafSerta;

        try {
            $listEmail = [];
            if ($daftarPemaraf) {
                foreach ($daftarPemaraf as $pemaraf) {
                    $pemarafUser = $pemaraf->user;
                    if ($pemarafUser && $pemarafUser->alamatemail) {
                        $listEmail[] = $pemarafUser->alamatemail;
                    }
                }
            }

            if (count($listEmail) > 0) {
                Mail::to($listEmail)->send($content);
            }
        } catch (Exception $error) {
            Log::error('kirim notifikasi email MSurat Pemaraf', [$error->getMessage()]);
        }
    }

    private function _kirimEmailKepalaUnit(MSurat $mSurat)
    {
        $content = new \App\Mail\TTENotifikasiPetugas($mSurat);
        $kaunit = $mSurat->kaunituser;

        try {
            if ($kaunit && $kaunit->alamatemail) {
                Mail::to($kaunit->alamatemail)->send($content);
            }
        } catch (Exception $error) {
            Log::error('kirim notifikasi email MSurat Ka Unit', [$error->getMessage()]);
        }
    }

    private function _kirimEmailPembuatSurat(MSurat $mSurat)
    {
        $content = new \App\Mail\TTENotifikasiPetugas($mSurat);
        $pembuatSurat = $mSurat->pembuatSurat;

        try {
            if ($pembuatSurat && $pembuatSurat->alamatemail) {
                Mail::to($pembuatSurat->alamatemail)->send($content);
            }
        } catch (Exception $error) {
            Log::error('kirim notifikasi email MSurat Pembuat Surat', [$error->getMessage()]);
        }
    }

    private function _kirimEmailWP(MSurat $mSurat)
    {
        $wp = DB::selectOne(
            "SELECT * FROM PNA_M_PERMOHONAN@DBLINK_PKB WHERE NOSURAT = ?",
            [$mSurat->nomor_surat]
        );
        $content = new \App\Mail\TTENotifikasiPemohon($mSurat->nomor_surat);
        $content->attach($mSurat->file_path);

        try {
            if ($wp && $wp->email) {
                Mail::to($wp->email)->send($content);
            }
        } catch (Exception $error) {
            Log::error('kirim notifikasi email MSurat WP Pemohon', [$error->getMessage()]);
        }
    }
}
