<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use Tests\Feature\API\Config;

class KodeBayarTest extends TestCase
{

    protected function _login()
    {
        $response = $this->postJson('/api/user/login', Config::CREDENTIAL_KODEBAYAR);
        $this->assertTrue($this->isAuthenticated('api'));
        $token = $response->json('access_token');

        return ['Authorization' => "Bearer $token"];
    }

    public function testEmptyJenisPajakWait()
    {
        $headers = $this->_login();
        $response = $this->getJson('/api/kodebayar/?statusBayar=wait', $headers)
            ->assertStatus(200)
            ->assertJsonFragment(['statusBayar' => 'wait']);

        $response->assertJsonStructure([
            'data' => [
                [

                    "jenispajakid",
                    "jenispajak",
                    "bayarpajakid",
                    "kodebayar",
                    "tglpermohonan",
                    "userid",
                    "carabayarid",
                    "status",
                    "kode",
                    "sspd_input",
                    "ntpd",
                    "nilai",
                    "pokok",
                    "bunga",
                    "denda",
                    "sanksi",
                    "nopd",
                    "thnpajak",
                    "masapajak",
                    "no_skpd",
                    "statusBayar",
                ]
            ]
        ]);

        $response->assertHeader('x-total-count', count($response->json('data')));
    }

    public function testKodeBayarLimit()
    {
        $headers = $this->_login();
        $response = $this->getJson('/api/kodebayar/?statusBayar=wait&_start=0&_limit=10', $headers)
            ->assertStatus(200)
            ->assertJsonFragment(['statusBayar' => 'wait']);

        $response->assertJsonStructure([
            'data' => [
                [

                    "jenispajakid",
                    "jenispajak",
                    "bayarpajakid",
                    "kodebayar",
                    "tglpermohonan",
                    "userid",
                    "carabayarid",
                    "status",
                    "kode",
                    "sspd_input",
                    "ntpd",
                    "nilai",
                    "pokok",
                    "bunga",
                    "denda",
                    "sanksi",
                    "nopd",
                    "thnpajak",
                    "masapajak",
                    "no_skpd",
                    "statusBayar",
                ]
            ]
        ]);

        $this->assertCount(10, $response->json('data'));
    }

    public function testKodeBayarLimitJenisPajak()
    {
        $headers = $this->_login();
        $response = $this->getJson('/api/kodebayar/?statusBayar=wait&_start=0&_limit=10&jenispajakid=13', $headers)
            ->assertStatus(200)
            ->assertJsonFragment(["jenispajakid" => "13"])
            ->assertJsonFragment(['statusBayar' => 'wait']);

        $response->assertJsonStructure([
            'data' => [
                [

                    "jenispajakid",
                    "jenispajak",
                    "bayarpajakid",
                    "kodebayar",
                    "tglpermohonan",
                    "userid",
                    "carabayarid",
                    "status",
                    "kode",
                    "sspd_input",
                    "ntpd",
                    "nilai",
                    "pokok",
                    "bunga",
                    "denda",
                    "sanksi",
                    "nopd",
                    "thnpajak",
                    "masapajak",
                    "no_skpd",
                    "statusBayar",
                ]
            ]
        ]);

        $this->assertCount(1, $response->json('data'));
    }

    public function testValidasi()
    {
        $headers = $this->_login();
        $this->getJson('/api/kodebayar/?_limit=a&_start=xx&jenispajakid=2', $headers)
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => false,
                "message" =>  [
                    "_limit" => ["Kolom  limit harus berupa angka."],
                    "_start" => ["Kolom  start harus berupa angka."],
                    "statusBayar" => ["Kolom status bayar harus diisi."],
                    "jenispajakid" => ["Kolom jenispajakid yang dipilih tidak valid."]
                ]
            ]);

        $this->getJson('/api/kodebayar/?statusBayar=aing', $headers)
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => false,
                "message" =>  [
                    "statusBayar" => [
                        "Kolom status bayar yang dipilih tidak valid."
                    ]
                ]
            ]);
    }
}
