<?php

namespace App\Console\Commands;

use App\Model\Petugas;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Output\ConsoleOutput;

class SyncEsign extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'esign:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command sync esign';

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
    }
}
