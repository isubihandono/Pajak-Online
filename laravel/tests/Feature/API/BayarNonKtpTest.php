<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use Tests\Feature\API\Config;

class BayarNonKtp extends TestCase
{
    protected function _login()
    {
        $response = $this->postJson('/api/user/login', Config::CREDENTIAL_HOTEL);
        $this->assertTrue($this->isAuthenticated('api'));
        $token = $response->json('access_token');

        return ['Authorization' => "Bearer $token"];
    }

    public function testGetDetailSenmaFails()
    {
        $this->_login();
        $response = $this->getJson('/api/invoice/detail_senma')
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "pajak" => ["Kolom pajak harus diisi."],
                    "nop" => ["Kolom nop harus diisi."],
                ]
            ]);
    }
    public function testGetDetailSenmaNotExistPajak()
    {
        $this->_login();
        $response = $this->getJson('/api/invoice/detail_senma?' . http_build_query([
            'pajak' => 'restoran',
            'nop' => '101.06.05.05.0218x'
        ]))
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => false,
                "message" => "NOP tidak sesuai dengan jenis pajak"
            ]);
    }

    public function testGetDetailSenma()
    {
        $this->_login();
        $response = $this->getJson('/api/invoice/detail_senma?' . http_build_query([
            'pajak' => 'restoran',
            'nop' => '101.06.05.05.0218'
        ]))
            ->assertStatus(200)
            ->assertJsonStructure([
                "status",
                'data' => [
                    "object",
                    "type",
                    "duedate",
                    "jenissetoran",
                ]
            ]);
    }

    public function testPostSimpanSenma()
    {
        $this->_login();
        $response = $this->postJson('/api/invoice/bayar_senma', [
            'pajak' => 'restoran',
            'nop' => '109.99.05.01.0099	',
            'tahunpajak' => date('y'),
            'masapajak' => date('n'),
            'bank' => 1,
            "jumlah" => 200000,
            'setoran' => [
                5 => 200000,
            ]
        ])
            ->assertStatus(200)
            ->assertJsonStructure([
                "status",
                "message",
                'data' => [
                    "kode_bayar"
                ]
            ]);
    }

    public function testPostSimpanKetetapan()
    {
        $this->_login();
        $response = $this->postJson('/api/invoice/bayar_ketetapan', [
            'pajak' => 'hotel',
            'stpd' => '02200415041300002',
            'bank' => 1,
        ])
            ->assertStatus(200)
            ->assertJsonStructure([
                "status",
                "message",
                'data' => [
                    "kode_bayar"
                ]
            ]);
    }
}
