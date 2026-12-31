<?php

namespace Tests\Unit;

use PHPUnit\Framework\MockObject\MockObject;
use Tests\TestCase;
use App\Helpers\MyHelper;

class HelperTest extends TestCase
{
    /**
     * Get Wilayah By Lat Long
     *
     * @return void
     */
    public function testGetWilayahByLatLong()
    {
        $list = [
            [
                ['-6.231860', '106.847338'],
                [
                    "dati2" => "JAKARTA SELATAN",
                    "kecamatan" => "TEBET",
                    "kelurahan" => "TEBET BARAT",
                ]
            ],
            [
                ['-6.194031', '106.832587'],
                [
                    "dati2" => "JAKARTA PUSAT",
                    "kecamatan" => "MENTENG",
                    "kelurahan" => "GONDANGDIA",
                ]
            ],
            [
                ['', ''],
                ['kelurahan' => '', 'kecamatan' => '', 'dati2' => '']
            ]
        ];

        foreach ($list as $wilayah)
            $this->assertEquals($wilayah[1], getWilayahByLatLong($wilayah[0][0], $wilayah[0][1]));
    }

    public function testFileSpptName(){
        $data = [
            "ESPPT_123123123123_2020_2.pdf" => ["thn_pajak" => "2020","nop" => "123123123123 ", "versi_cetakan"=>"2  "],
            "ESPPT_123123123144_2021_1.pdf" => ["thn_pajak" => "2021","nop" => "123123123144 ", "versi_cetakan"=>"1  "]
        ];

        foreach ($data as $namaFile => $sppt) {
            $this->assertEquals($namaFile, getFileSpptName($sppt));
        }
    }

    public function testFileSpptHcpPath(){
        $data = [
            "2020/ESPPT_123123123123_2020_2.pdf" => ["thn_pajak" => "2020","nop" => "123123123123 ", "versi_cetakan"=>"2  "],
            "2021/ESPPT_123123123144_2021_1.pdf" => ["thn_pajak" => "2021","nop" => "123123123144 ", "versi_cetakan"=>"1  "]
        ];

        foreach ($data as $namaFile => $sppt) {
            $this->assertEquals($namaFile, getHcpEspptPath($sppt));
        }
    }

    public function testGetStatusTTE(){
        $data = [
            [
                ' - ' => [
                    'cetakan' => 0,
                    'gagal' => 0,
                    'berhasil' => 0,
                    'total' => '2000',
                ]
                ],
            [
                'On Progress' => [
                    'cetakan' => 1,
                    'gagal' => 1,
                    'berhasil' => 1,
                    'total' => '2000',
                ]
                ],
            [
                'Selesai' => [
                    'cetakan' => 2,
                    'gagal' => 1999,
                    'berhasil' => 1,
                    'total' => '2000',
                ]
                ],
                [
                    'On Progress' => [
                        'cetakan' => 1,
                        'gagal' => 0,
                        'berhasil' => 0,
                        'total' => '2000',
                    ]
                    ],
        ];

        foreach ($data as $testData){
            foreach ($testData as $status => $cetakan){
                $this->assertEquals($status, getStatusTTE((object)$cetakan));
            }

        }
    }

    /**
     * Test DateTime with Timezone to Date
     *
     * @return void
     */
    public function testTimeWithTimezoneToDate()
    {
        $this->assertEquals(formatTanggalWithTz("2021-10-28T17:00:00.000Z"), '2021-10-29');
        $this->assertEquals(formatTanggalWithTz("2021-04-29T17:00:00.000Z"), '2021-04-30');
        $this->assertEquals(formatTanggalWithTz("2021-04-29T17:00:00.000Z"), '2021-04-30');
        $this->assertEquals(formatTanggalWithTz("2021-04-29T24:00:00.000Z"), '2021-04-30');
        $this->assertEquals(formatTanggalWithTz("2021-04-29T02:00:00.000Z"), '2021-04-29');
        $this->assertEquals(formatTanggalWithTz("2021-03-29T02:00:00.000Z"), '2021-03-29');
        $this->assertEquals(formatTanggalWithTz("2021-04-29T09:00:00.000Z"), '2021-04-29');
        $this->assertEquals(formatTanggalWithTz("2021-04-29"), '2021-04-29');
        $this->assertEquals(formatTanggalWithTz("2020/04/29"), '2020-04-29');
    }

    /**
     * Test Fungsi Terbilang From Number
     *
     * @return void
     */
    public function testTerbilang()
    {
        $data = [
            "000" => "nol",
            "0" =>  "nol",
            "10" =>  "sepuluh",
            "230" =>  "dua ratus tiga puluh",
            "4551" =>  "empat ribu lima ratus lima puluh satu",
            "23510" =>  "dua puluh tiga ribu lima ratus sepuluh",
            "345310" =>  "tiga ratus empat puluh lima ribu tiga ratus sepuluh",
            "3893108" =>  "tiga juta delapan ratus sembilan puluh tiga ribu seratus delapan",
            "123456789" =>  "seratus dua puluh tiga juta empat ratus lima puluh enam ribu tujuh ratus delapan puluh sembilan",
            "3134567890" =>  "tiga milyar seratus tiga puluh empat juta lima ratus enam puluh tujuh ribu delapan ratus sembilan puluh",
            "12290383740" =>  "dua belas milyar dua ratus sembilan puluh  juta tiga ratus delapan puluh tiga ribu tujuh ratus empat puluh",
            "120290383740" =>  "seratus dua puluh  milyar dua ratus sembilan puluh  juta tiga ratus delapan puluh tiga ribu tujuh ratus empat puluh",
            "2120290383740" =>  "dua trilyun seratus dua puluh  milyar dua ratus sembilan puluh  juta tiga ratus delapan puluh tiga ribu tujuh ratus empat puluh",
        ];

        $dataSuffix = [
            "0" =>  "nol rupiah",
            "10" =>  "sepuluh rupiah",
            "230" =>  "dua ratus tiga puluh  rupiah",
            "4551" =>  "empat ribu lima ratus lima puluh satu rupiah",
        ];

        foreach ($data as $angka => $terbilang) {
            $this->assertEquals($terbilang, terbilang($angka));
        }

        foreach ($dataSuffix as $angka => $terbilang) {
            $this->assertEquals($terbilang, terbilang($angka, ' rupiah'));
        }
    }

    function testFormatTanggalJatuhTempoSkpdSp2d(){
        $list = [
            '06-DEC-14' => '2014-12-06',
            '02-MAY-15' => '2015-05-02',
            '06-JAN-19' => '2019-01-06',
            '25-OCT-15' => '2015-10-25',
            '27-AUG-15' => '2015-08-27'
        ];

        foreach ($list as $tanggalAwal => $tanggalHasil){
            $this->assertEquals(formatTanggalJatuhTempoSkpdSp2d($tanggalAwal), $tanggalHasil);
        }
    }

    public function testFormatNopSp2dLama(){
        $list = [
            '057307000223030026' => '057307000223030026',
            '12345678901234' => '12345678901234',
            '1234567890123' => '1234567890123',
            '1234567890123' => '123.45.67.89.0123',
            1234567890134 => '123.45.67.89.0134',
        ];

        foreach ($list as $key => $nop){
            $this->assertEquals($nop, MyHelper::formatNopSp2dLama($key));
        }
    }
}
