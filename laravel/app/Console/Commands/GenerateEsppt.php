<?php

namespace App\Console\Commands;

use App\Helpers\EspptGenerator;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Exception;

class GenerateEsppt extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'esppt:generate {nop : NOP esppt nop yang akan digenerate} {tahun? : Tahun esppt yang akan digenerate default tahun berjalan} {cetakan? : Cetakan ke berapa} {detail? : Detail esppt} {tagihan? : Tagihan esppt}';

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
         $nop = $this->argument('nop');
         $tahun = $this->argument('tahun');
         $cetakan = $this->argument('cetakan');
         $detail = $this->argument('detail');
         $tagihan = $this->argument('tagihan');

         if (!$tahun){
             $tahun = date('Y');
         }

         if (!$cetakan){
             $cetakan = 1;
         }

         $result = 0;

         try{
            if (!empty($detail) && !empty($tagihan)){
                $detail = json_decode(base64_decode($detail));
                $tagihan = json_decode(base64_decode($tagihan));
            }

            new EspptGenerator($nop, $tahun, $cetakan, true, $detail, $tagihan);

            $result = 1;
         }catch(Exception $ex){
                if ($ex->getMessage() == 'Gagal Generate Qris') {
                    $result = 2;
                }
             Log::error("Generate esppt pdf command failed $nop $tahun $cetakan", [$ex]);
         }

         echo $result;
    }
}
