<?php

namespace Tests\Feature\V2;

use App\model\RefSP2D;
use Tests\TestCase;

class BayarSKPDTest extends TestCase
{

    /***
     * test cek skpd empty field
     */
    public function testCekSkpdValidasi(){
        $this->json('get','/api/v2/bayar/skpd', [])
            ->assertStatus(422)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "Kolom Jenis Pajak harus diisi.",
                    "Kolom Nomor SKPD/STPD harus diisi.",
                ],
            ]);
    }

    /***
     * test cek skpd nomor tidak terdaftar
     */
    public function testCekValidasiSKPDTidakTerdaftar(){
        $this->json('get','/api/v2/bayar/skpd', [
            'jenispajak' => 'hotel',
            'nomor' => '12312323',
        ])
            ->assertStatus(422)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "Nomor SKPD/STPD yang anda masukan tidak valid.",
                ],
            ]);
    }

    /***
     * test cek skpd nomor valid dan terdaftar
     */
    public function testCekValidasiSKPDValidSp2d(){
        $this->json('get','/api/v2/bayar/skpd', [
            'jenispajak' => 'restoran',
            'nomor' => '.4.0009.121.050.04.7',
        ])
            ->assertStatus(200)
            ->assertJsonStructure([
                "status",
                "message",
                "data"
            ])
            ->assertJsonFragment([
                "status" => true,
                "message" => [
                    "Nomor SKPD/STPD terdaftar.",
                ],
            ]);
    }

    /***
     * test cek skpd nomor valid dan terdaftar pat
     */
    public function testCekValidasiSKPDValidPAT(){
        $this->json('get','/api/v2/bayar/skpd', [
            'jenispajak' => 'pat',
            'nomor' => '10.07.10.0266.2012.09',
        ])
            ->assertStatus(200)
            ->assertJsonStructure([
                "status",
                "message",
                "data"
            ])
            ->assertJsonFragment([
                "status" => true,
                "message" => [
                    "Nomor SKPD/STPD terdaftar.",
                ],
            ]);
    }

    /***
     * test cek skpd nomor valid dan terdaftar reklame
     */
    public function testCekValidasiSKPDValidReklame(){
        $this->json('get','/api/v2/bayar/skpd', [
            'jenispajak' => 'reklame',
            'nomor' => '00010701981412122013',
        ])
            ->assertStatus(200)
            ->assertJsonStructure([
                "status",
                "message",
                "data"
            ])
            ->assertJsonFragment([
                "status" => true,
                "message" => [
                    "Nomor SKPD/STPD terdaftar.",
                ],
            ]);
    }

    /***
     * test cek skpd nomor valid dan terdaftar tidak sesuai jenis pajak
     */
    public function testCekValidasiSKPDValidTidakSesuaiJenisPajak(){
        $this->json('get','/api/v2/bayar/skpd', [
            'jenispajak' => 'hiburan',
            'nomor' => '.4.0009.121.050.04.7',
        ])
            ->assertStatus(422)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "Nomor SKPD/STPD yang anda masukan tidak valid.",
                ],
            ]);
    }

    /***
     * test bayar skpd nomor valid terdaftar dan kode bayar tersedia
     */
    public function testWithLoginBayarSKPDValidKodeBayarTersedia(){
        $this->_loginOauth();

        $this->json('post','/api/v2/bayar/skpd', [
                'jenispajak' => 'pat',
                'nomor' => '10.07.10.0266.2012.09',
                'source' => "Jaki",
                "carabayar" => 10,
            ])
            ->assertStatus(200)
            ->assertJsonStructure(
                [
                    'data' => ["kodebayar"],
                    "status",
                    "message"
                ]
            )
            ->assertJsonFragment([
                "status" => true
            ]);
    }

    /**
     * test validasi input api bayar skpd empty field
     */
    public function testValidasiInputFormSkpdEmptyField()
    {
        $this->postJson('/api/v2/bayar/skpd', [])
            ->assertStatus(422)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "Kolom Jenis Pajak harus diisi.",
                    "Kolom Nomor SKPD/STPD harus diisi.",
                    "Kolom Cara Bayar harus diisi.",
                    "Kolom Source harus diisi."
                ],
            ]);
    }

    /**
     * test validasi input api bayar skpd
     */
    public function testValidasiInputFormSkpd()
    {
        $this->postJson('/api/v2/bayar/skpd', [
            "jenispajak" => '123',
            "nomor" => '123123',
            "carabayar" => 1000,
        ])
            ->assertStatus(422)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "Cara Bayar yang anda masukan tidak valid.",
                    "Kolom Jenis Pajak yang dipilih tidak valid.",
                    "Kolom Source harus diisi.",
                ],
            ]);
    }

    /**
     * test validasi input api bayar skpd
     */
    public function testInputSkpdNoTidakDitemukan()
    {
        $this->postJson('/api/v2/bayar/skpd', [
            "jenispajak" => 'hotel',
            "nomor" => '123123',
            "carabayar" => '6',
            "source" => "Jaki"
        ])
            ->assertStatus(422)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "Nomor SKPD/STPD yang anda masukan tidak valid."
                ],
            ]);
    }

    /**
     * test validasi input api bayar skpd
     */
    public function testInputSkpdNoDitemukan()
    {
        $this->postJson('/api/v2/bayar/skpd', [
            "jenispajak" => 'hotel',
            "nomor" => '02210515041070008',
            "carabayar" => '6',
            "source" => "Jaki"
        ])
           ->assertStatus(200)
            ->assertJsonStructure([
                "status",
                "message",
                "data" =>  [
                    "kodebayar"
                ]
            ])
            ->assertJsonFragment([
                "status" => true,
                 "message"=> ["Kode Bayar Berhasil Disimpan"],
            ]);
    }

    /**
     * test validasi input api bayar skpd pat
     */
    public function testInputSkpdPAT()
    {
        $this->postJson('/api/v2/bayar/skpd', [
            "jenispajak" => 'pat',
            "nomor" => '012106210407080354',
            "carabayar" => '6',
            "source" => "Jaki",
        ])
           ->assertStatus(200)
            ->assertJsonStructure([
                "status",
                "message",
                "data" =>  [
                    "kodebayar"
                ]
            ])
            ->assertJsonFragment([
                "status" => true,
                "message"=> ["Bayar SKPD/STPD berhasil"],
            ]);
    }

    /**
     * test validasi input api bayar skpd reklame
     */
    public function testInputSkpdReklame()
    {
        $this->postJson('/api/v2/bayar/skpd', [
            "jenispajak" => 'reklame',
            "nomor" => '4110064701201120111',
            "carabayar" => '6',
            "source" => "Jaki"
        ])
           ->assertStatus(200)
            ->assertJsonStructure([
                "status",
                "message",
                "data" =>  [
                    "kodebayar"
                ]
            ])
            ->assertJsonFragment([
                "status" => true,
                "message"=> ["Bayar SKPD/STPD berhasil"],
            ]);
    }

}
