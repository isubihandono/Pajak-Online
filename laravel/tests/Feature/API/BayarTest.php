<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use Tests\Feature\API\Config;

class Bayar extends TestCase
{
    protected function _login()
    {
        $response = $this->postJson('/api/user/login', Config::CREDENTIAL_HOTEL);
        $this->assertTrue($this->isAuthenticated('api'));
        $token = $response->json('access_token');

        return ['Authorization' => "Bearer $token"];
    }

    public function testValidasiInputFormSetoranMasa()
    {
        $headers = $this->_login();
        $response = $this->postJson('/api/payment/setoran_masa', [
            "type" => 12,
            "tahunpajak" => 2050,
            "masapajak" => "A",
            "jumlah" => "a",
            "pokok" => "B",
            "denda" => "C",
            "kenaikan" => "d",
            "bunga" => "e",
            "nop" => "",
            "bank" => 1000,
        ])
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "type" => ["Kolom type yang dipilih tidak valid."],
                    "tahunpajak" => ["Tahun pajak tidak boleh lebih dari " . date('Y') . "."],
                    "jumlah" => ["Kolom jumlah harus berupa angka."],
                    "nop" => ["Kolom nop harus diisi."],
                    "bank" => ["Kolom bank yang dipilih tidak valid."],
                    "masapajak" =>  ["Tahun dan masa pajak tidak valid."]
                ],

            ]);
    }

    public function testInputSetoranMasa()
    {
        $headers = $this->_login();
        $response = $this->postJson('/api/payment/setoran_masa', [
            "type" => 5,
            "tahunpajak" => 2019,
            "masapajak" => 3,
            "jumlah" => 1297500,
            "pokok" => 1250000,
            "denda" => 12500,
            "kenaikan" => 35000,
            "bunga" => 325000,
            "nop" => "219.12.04.13.0003",
            "bank" => 6
        ])
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => true,
                "message" => "Data Berhasil Disimpan",
            ]);
    }
}
