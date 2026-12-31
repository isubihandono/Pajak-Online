<?php

namespace App\Console\Commands;

use App\Helpers\EsignSppt;
use App\Helpers\EspptGenerator;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Exception;

class EsignSpptCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'esppt:esign';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate Esppt PDF File';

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


         try{
             $pajakonlinefiles = config('bprd.pajakonlinefiles');

            $nama_file = "pdf_tanda_terima.pdf";
            $file = "$pajakonlinefiles/esppt/".$nama_file;
            new EsignSppt($file, $nama_file);

            $result = true;
         }catch(Exception $ex){
             Log::error("Gagal esign", [$ex]);
         }

         echo $result;
    }
}
