<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Helpers\KafkaHelper;
use PhpParser\Node\Stmt\TryCatch;
use Illuminate\Support\Facades\Crypt;
use Exception;

class KafkaHelperTest extends TestCase
{
    /**
     * No Brokerlist
     *
     * @return void
     */
    public function testWithoutBrokerlist()
    {
        $this->expectException(\Kafka\Exception::class);
        $this->expectExceptionMessage("No valid broker configured");

        $kafka = new KafkaHelper([
            // "brokerlist" => config('kafka.brokerlist'),
            "brokerVersion" => config('kafka.version'),
        ]);

        $kafka->produce(function () {
                return [
                    [
                        'topic' => 'ttereadmasal',
                        'value' => 'test....messages.',
                        'key' => 'testkey',
                    ],
                ];
        });
    }

    /**
     * no available topic
     */
    public function testWithoutTopic()
    {
        $kafka = new KafkaHelper([
            "brokerlist" => config('kafka.brokerlist'),
            "brokerVersion" => config('kafka.version'),
        ]);

        $kafka->produce(function () {
                return [
                    [
                        'topic' => 'test',
                        'value' => 'test....messages.',
                        'key' => 'testkey',
                    ],
                ];
        }, function ($result){
            // var_dump($result);
            // $this->assertArrayHasKey("data", $result);
        }, function ($result) {
            $this->assertEquals(1000, $result);
        });
    }

    /**
     * success produce
     */

    public function testSuccessProduce()
    {
        $kafka = new KafkaHelper([
            "brokerlist" => config('kafka.brokerlist'),
            "brokerVersion" => config('kafka.version'),
        ]);

        // $kafka->produce(function () {
        //         return [
        //             [
        //                 'topic' => 'ttereadmassal',
        //                 'value' => json_encode([[
        //                     "unit_id" => "55",
        //                     "kd_kelurahan" => "001",
        //                     "tarif" => ".01",
        //                     "insert_date" => "2021-01-08 10:36:14",
        //                     "status" => 0,
        //                     "thn_pajak" => "2022",
        //                     "passphrase" => Crypt::encryptString("Bsr3mantap.,!"),
        //                     "versi_cetakan" => 1,
        //                     "nik" => "0803202100007062",
        //                     "kd_dati2" => "71",
        //                     "kd_kecamatan" => "031",
        //                 ]]),
        //                 'key' => 'testkey',
        //             ],
        //         ];
        // }, function ($result){
        //     $this->assertArrayHasKey("data", $result);
        // });
    }

    // public function testProduceGenerateSppt()
    // {
    //     $kafka = new KafkaHelper([
    //         "brokerlist" => config('kafka.brokerlist'),
    //         "brokerVersion" => config('kafka.version'),
    //     ]);

    //     $kafka->produce(function () {
    //             return [
    //                 [
    //                     'topic' => 'generatesppt',
    //                     'value' => json_encode([
    //                         "unit_id" => "31",
    //                         "kd_kelurahan" => "007",
    //                         "tarif" => ".01",
    //                         "insert_date" => "2021-01-08 10:36:14",
    //                         "status" => 0,
    //                         "thn_pajak" => "2022",
    //                         "passphrase" => Crypt::encryptString("Bsr3mantap.,!"),
    //                         "versi_cetakan" => 1,
    //                         "nik" => "0803202100007062",
    //                         "kd_dati2" => "71",
    //                         "kd_kecamatan" => "060",
    //                         "nop" => "317106000701001830"
    //                     ]),
    //                     'key' => 'testkey',
    //                 ],
    //                 [
    //                     'topic' => 'generatesppt',
    //                     'value' => json_encode([
    //                         "unit_id" => "31",
    //                         "kd_kelurahan" => "006",
    //                         "tarif" => ".01",
    //                         "insert_date" => "2021-01-08 10:36:14",
    //                         "status" => 0,
    //                         "thn_pajak" => "2022",
    //                         "passphrase" => Crypt::encryptString("Bsr3mantap.,!"),
    //                         "versi_cetakan" => 1,
    //                         "nik" => "0803202100007062",
    //                         "kd_dati2" => "73",
    //                         "kd_kecamatan" => "010",
    //                         "nop" => "317301000600901810"
    //                     ]),
    //                     'key' => 'testkey',
    //                 ],
    //             ];
    //     }, function ($result){
    //         $this->assertArrayHasKey("data", $result);
    //     });
    // }
}
