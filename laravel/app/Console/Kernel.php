<?php

namespace App\Console;

use App\Model\Message;
use App\Model\Petugas;
use App\Model\RefReklameObj;
use App\Model\Thread;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Output\ConsoleOutput;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')
        //          ->hourly();
        $schedule->call(function() {
            Log::channel('ttelog')->info("Start fetching...");
            $petugas = Petugas::select(['userid', 'noktp', 'status_tte', 'keterangan_tte'])->get();
            $console = new ConsoleOutput();

            foreach ($petugas as $user) {
                $console->writeln('Get status TTE with userid : ' . $user->userid);
                try {
                    $user->getStatusEsign();

                    if($user->getOriginal('status_tte') != $user->status_tte || $user->getOriginal('keterangan_tte') != $user->keterangan_tte) {
                        $user->save();
                    }
                } catch (\Throwable $th) {
                    $message = $th->getMessage();
                    Log::channel('ttelog')->error("[Fetch Status TTE Petugas] Fetch status tte failed because: $message with details: ", $user->toArray());
                    continue;
                }
            }

            $console->writeln('Process completed');
            Log::channel('ttelog')->info("All petugas status TTE successfully fetched");

            Log::channel('reklamereminder')->info("Reminder WP object were due date on next 7 days : START");
            DB::beginTransaction();
            try {
                $getListWP = RefReklameObj::select('tbl_m_user.userid', 'tbl_m_user.nik_npwp_nokehakiman', 'tbl_m_user.nama', 'tbl_m_user.alamatemail')
                         ->join('tbl_m_user', function ($join) {
                            $join->on('vw_ref_reklame_obj.no_ktp', '=', 'tbl_m_user.nik_npwp_nokehakiman')
                                 ->orOn('vw_ref_reklame_obj.npwp_pusat', '=', 'tbl_m_user.nik_npwp_nokehakiman');
                         })
                         ->where(DB::RAW('(akhirpasang - 7)'), '=', Carbon::now()->startOfDay())
                         ->groupBy('tbl_m_user.nik_npwp_nokehakiman', 'tbl_m_user.nama', 'tbl_m_user.alamatemail', 'tbl_m_user.userid')
                         ->get();
                if (!empty($getListWP)) {
                    foreach ($getListWP as $wp) {
                        $getListObjekBaru = RefReklameObj::select(DB::RAW("(nopd || ' - ' || teks || ' ('|| to_char(akhirpasang, 'DD Mon YYYY') || ')') object_reklame"))
                            ->whereRaw("(NO_KTP='$wp->nik_npwp_nokehakiman' OR NPWP_PUSAT='$wp->nik_npwp_nokehakiman')")
                            ->where(DB::RAW('(akhirpasang - 7)'), '=', Carbon::now()->startOfDay())
                            ->orderBy('akhirpasang', 'asc')
                            ->get()
                            ->toArray();

                        $list_object = array_column($getListObjekBaru, 'object_reklame');
                        $messageReminder = '<p>Anda memiliki <b>'.count($list_object).'</b> objek reklame yang akan bdu dalam 7 hari kedepan. berikut daftar objek reklame terkait:</p><ul><li>'.implode('</li><li>', $list_object).'</li></ul>' ;

                        $thread = Thread::firstOrCreate([
                            'user_id' => $wp->userid,
                            'kantor_id' => null,
                            'subject' => 'Reminder objek reklame bdu dalam 7 hari'
                        ]);
                        $thread->save();

                        $message = new Message();
                        $message->thread_id = $thread->id;
                        $message->sender_name = "SYSTEM";
                        $message->sender_type = "SYSTEM";
                        $message->jabatan_petugas = "SYSTEM";
                        $message->message = $messageReminder;
                        $message->save();

                        DB::commit();
                    }
                    Log::channel('reklamereminder')->info("Reminder WP object were due date on next 7 days : DONE");
                }
            } catch (\Exception $e) {
                //throw $th;
                DB::rollBack();
                Log::channel('reklamereminder')->error("Send Reminder Error ".$e->getMessage());
            }

        })
        // ->everyMinute()
        ->daily();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
