<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\EspptSend;
use App\Model\MParameter;
use App\Model\RegEsppt;
use Exception;
use stdClass;

class EmailSppt extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'esppt:email {nop : NOP esppt yang akan diemail} {tahun? : Tahun esppt yang akan digenerate default tahun berjalan} {cetakan? : Cetakan ke berapa}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Kirim Email Esppt ke WP';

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

        if (!$tahun) {
            $tahun = date('Y');
        }

        if (!$cetakan) {
            $cetakan = 1;
        }

        $result = 0;

        $query = "SELECT *FROM (
                    SELECT TBL_REGISTER_ESPPT.*, ROW_NUMBER() OVER (PARTITION BY ALAMAT_EMAIL ORDER BY ID DESC)  AS rn
                    FROM TBL_REGISTER_ESPPT
                        WHERE NOP = ?
                        AND status = 'berhasil'
                        AND THN_PAJAK  = ? AND NOT EXISTS (SELECT NOP FROM TBL_EXCLUDE_NOP_ESPPT WHERE TBL_EXCLUDE_NOP_ESPPT.NOP = TBL_REGISTER_ESPPT.NOP)) WHERE  rn = 1";

        $listRegister = DB::SELECT($query, [$nop, $tahun - 1]);
        $param['slogan'] = MParameter::where('ID', 2)->first();
        $param['path'] = MParameter::where('ID', 3)->first();
        $param['pergub'] = MParameter::where('ID', 4)->first();


        try {
            if (count($listRegister) > 0){
                $bulkData = [];
                foreach ($listRegister as $key => $data) {
                    $data->thn_pajak = $tahun;
                    $data->tgl_kirim = date('Y-m-d H:i:s');
                    $data->tanggal_input = date('Y-m-d H:i:s');
                    $data->source = RegEsppt::SOURCE_BATCH_EMAIL;
                    //remove unused column
                    unset($data->rn);
                    unset($data->id);
                    $bulkData[$key] = (array) $data;

                    $user = new stdClass();
                    $user->alamatemail = $data->alamat_email;
                    if($data->jenis_wp == 1 && $data->lokasi_wp == 'injakarta')
                        $user->nik_npwp_nokehakiman = $data->nik_pengunduh;
                    else
                        $user->nik_npwp_nokehakiman = $data->npwp_pengunduh;
                    $register = new stdClass();
                    $register->nop = $nop;
                    $register->thn_pajak = $tahun;
                    $destination = "";
                    $dataQR = [
                        'nop' => $nop,
                        'thn_pajak' => $tahun,
                        'versi_cetakan' => $cetakan
                        // tambahin versi esppt
                    ];
                    $QRLinkDownloadInformation = url("/esppt/download_information/") .'/' .encrypt($dataQR);
                    // Mail::to($data->alamat_email)->send(new EspptSend($register, $user, 1, $destination, null, $QRLinkDownloadInformation, false));
                }

                RegEsppt::insert($bulkData);
                foreach ($listRegister as $key => $data) {
                    $data->thn_pajak = $tahun;
                    $data->tgl_kirim = date('Y-m-d H:i:s');
                    $data->tanggal_input = date('Y-m-d H:i:s');
                    $data->source = RegEsppt::SOURCE_BATCH_EMAIL;
                    //remove unused column
                    unset($data->rn);
                    unset($data->id);
                    $bulkData[$key] = (array) $data;

                    $user = new stdClass();
                    $user->alamatemail = $data->alamat_email;
                    if($data->jenis_wp == 1 && $data->lokasi_wp == 'injakarta')
                        $user->nik_npwp_nokehakiman = $data->nik_pengunduh;
                    else
                        $user->nik_npwp_nokehakiman = $data->npwp_pengunduh;
                    $register = new stdClass();
                    $register->nop = $nop;
                    $register->thn_pajak = $tahun;
                    $destination = "";
                    $dataQR = [
                        'nop' => $nop,
                        'thn_pajak' => $tahun,
                        'versi_cetakan' => $cetakan
                        // tambahin versi esppt
                    ];
                    $QRLinkDownloadInformation = url("/esppt/download_information/") .'/' .encrypt($dataQR);
                    Mail::to($data->alamat_email)->send(new EspptSend($register, $user, 1, $destination, null, $QRLinkDownloadInformation, false, $param));
                }
            }

            $result = 1;
        } catch (Exception $ex) {
            Log::error("kirim email esppt command failed $nop $tahun $cetakan", [$ex]);
        }

        echo $result;
    }
}
