<?php

namespace Tests\Unit;

use App\Helpers\KafkaHelper;
use Tests\TestCase;
use DB;

class SendEmailMassalTest extends TestCase
{
    /**
     * Create TTE Massal Per Suban
     *
     * @return void
     */
    public function testSendEmailGagal()
    {
        $data = DB::table('d_cetak_esppt')->whereDate('INSERT_DATE', '<', date('2021-05-03 16:25:00'))->get();

        $listMessage = [];
        foreach ($data as $row){
            $rowData = [
                'nop' => $row->nop,
                'thn_pajak' => $row->thn_pajak,
                'versi_cetakan' => $row->versi_cetakan
            ];
            $listMessage[] = [
                "topic" => 'emailsppt',
                "value" => json_encode($rowData),
                'key' =>  'email_'.getFileSpptName($rowData),
            ];
        }

        $kafka = new KafkaHelper([
            "brokerlist" => config('kafka.brokerlist'),
            "brokerVersion" => config('kafka.version'),
        ]);

        $kafka->produce(function () use ($listMessage) {
            return $listMessage;
        }, function ($result){
            $this->assertArrayHasKey("data", $result);
        });

    }
}

