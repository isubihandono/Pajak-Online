<?php

namespace Tests\Feature\V2;

use Tests\TestCase;
use App\Model\User;
use Laravel\Passport\Passport;

class BayarSetmaTest extends TestCase
{

    /***
     * test cek setma empty field
     */
    public function testCekSetmaValidasi(){
        $this->json('get','/api/v2/bayar/setoranmasa', [])
            ->assertStatus(422)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "Kolom Jenis Pajak harus diisi.",
                    "Kolom NOP harus diisi.",
                ],
            ]);
    }

    /***
     * test cek setma nop tidak terdaftar
     */
    public function testCekSetmaValidasiNopTidakTerdaftar(){
        $this->json('get','/api/v2/bayar/setoranmasa', [
            'jenispajak' => 'hotel',
            'nop' => '12312323',
        ])
            ->assertStatus(422)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "NOP yang anda masukan tidak valid.",
                ],
            ]);
    }

    /***
     * test cek setma nop valid dan terdaftar
     */
    public function testCekSetmaValidasiNopValid(){
        $this->json('get','/api/v2/bayar/setoranmasa', [
            'jenispajak' => 'hotel',
            'nop' => '219.12.04.13.0003',
        ])
            ->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    "nama",
                    "alamat"
                ]
            ])
            ->assertJsonFragment([
                "status" => true,
                "message" => [
                    "NOP Terdaftar.",
                ],
            ]);
    }

    /***
     * test cek setma nop valid dan terdaftar tidak sesuai jenis pajak
     */
    public function testCekSetmaValidasiNopTidakSesuaiJenisPajak(){
        $this->json('get','/api/v2/bayar/setoranmasa', [
            'jenispajak' => 'hiburan',
            'nop' => '219.12.04.13.0003',
        ])
            ->assertStatus(422)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "NOP yang anda masukan tidak valid.",
                ],
            ]);
    }

    /**
     * test validasi input api bayar setoran massa
     */
    public function testValidasiInputFormSetoranMasaNopTidakSesuaiJenisPajak()
    {
        $this->postJson('/api/v2/bayar/setoranmasa', [
            "jenispajak" => 'hiburan',
            "tahunpajak" => 2019,
            "masapajak" => 3,
            "pokok" => 1250000,
            "bunga" => 325000,
            "denda" => 12500,
            "kenaikan" => 35000,
            "nop" => "219.12.04.13.0003",
            "carabayar" => 6,
            "source" => "Jaki"
        ])
            ->assertStatus(422)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "NOP yang anda masukan tidak valid.",
                ],
            ]);
    }

    /**
     * test validasi input api bayar setoran massa
     */
    public function testValidasiInputFormSetoranMasa()
    {
        $this->postJson('/api/v2/bayar/setoranmasa', [
            "jenispajak" => 'hotel',
            "tahunpajak" => 2050,
            "masapajak" => "A",
            "pokok" => "B",
            "denda" => "C",
            "kenaikan" => "d",
            "bunga" => "e",
            "nop" => "",
            "carabayar" => 1000,
            "source" => "Jaki",
        ])
            ->assertStatus(422)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "Cara Bayar yang anda masukan tidak valid.",
                    "Kolom Pokok harus berupa angka.",
                    "Kolom Denda harus berupa angka.",
                    "Kolom Kenaikan harus berupa angka.",
                    "Kolom Bunga harus berupa angka.",
                    "Tahun pajak tidak boleh lebih dari " . date('Y') . ".",
                    "Kolom NOP harus diisi.",
                    "Tahun dan masa pajak tidak valid."
                ],
            ]);
    }

    /**
     * test Input Setoran Masa Berhasil
     */
    public function testInputSetoranMasa()
    {
        $this->postJson('/api/v2/bayar/setoranmasa', [
            "jenispajak" => 'hotel',
            "tahunpajak" => 2019,
            "masapajak" => 3,
            "pokok" => 1250000,
            "bunga" => 325000,
            "denda" => 12500,
            "kenaikan" => 35000,
            "nop" => "219.12.04.13.0003",
            "carabayar" => 6,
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
     * test Input Setoran Masa Berhasil Dengan Oauth
     */
    public function testInputSetoranMasaWithOauth()
    {
        $this->_loginOauth();

        $this->postJson('/api/v2/bayar/setoranmasa', [
            "jenispajak" => 'hotel',
            "tahunpajak" => 2019,
            "masapajak" => 3,
            "pokok" => 1250000,
            "bunga" => 325000,
            "denda" => 12500,
            "kenaikan" => 35000,
            "nop" => "219.12.04.13.0003",
            "carabayar" => 6,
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
}


