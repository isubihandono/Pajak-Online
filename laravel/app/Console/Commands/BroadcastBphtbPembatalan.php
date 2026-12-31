<?php

namespace App\Console\Commands;

use App\Mail\BPHTBPembatalan;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BroadcastBphtbPembatalan extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bphtb:pembatalan';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Broadcast pembatalan permohonan bphtb';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        //
        try {
            $get_data_broadcast_email = DB::table('DATA_EMAIL_BLASTBPHTB_TRANS232023')
                                        ->select('alamat_email', 'nop', 'email_up3d')
                                        ->whereNotNull('alamat_email')
                                        ->whereRaw("tgl_cut_off > to_date('2023-09-09','YYYY-MM-DD')")
                                        ->get();
            Log::info($get_data_broadcast_email->count());
        if (!empty($get_data_broadcast_email)) {
            foreach ($get_data_broadcast_email as $item) {
                Log::info("Send Email Pembatalan Permohonan BPHTB");
                Log::info("Email ".$item->alamat_email);
                Log::info("Email ".$item->nop);
        // Mail::to('bayu.asmoro28@gmail.com')->send(new BPHTBPembatalan('1404514022'));

                Mail::to($item->alamat_email)->cc(empty($item->email_up3d) ? env('mail_username') : $item->email_up3d)->send(new BPHTBPembatalan($item->nop));
                if (Mail::failures()) {
                    // throw new Exception('NOP '.$item->nop.' gagal kirim email');
                    Log::info('Gagal Kirim Email');
                }
            }
        }
        } catch (\Exception $e) {
            Log::info('error '.$e->getMessage());
        }

        Log::info("Pembatalan Permohonan BPHTB");

    }
}
