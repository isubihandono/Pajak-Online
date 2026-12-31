<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use Tests\Feature\API\Config;

class InfoSpptTest extends TestCase
{

    protected function _getCredentials()
    {
        return Config::CREDENTIAL_PBB;
    }
    /**
     *  get jenis pajak without access_token
     */
    public function testGetJenisPajakWithoutLogin()
    {
        $headers = [];
        $this->json('get', '/api/sppt', [], $headers)
            ->assertStatus(401)
            ->assertJson([
                "error" => "Unauthenticated."
            ]);
    }


    protected function _login()
    {
        $response = $this->postJson('/api/user/login', $this->_getCredentials());
        $this->assertTrue($this->isAuthenticated('api'));
        $token = $response->json('access_token');

        return ['Authorization' => "Bearer $token"];
    }

    public function testValidasiListBill()
    {
        $headers = $this->_login();

        $this->getJson('/api/sppt/?nop=xxxxxxxxx', $headers)
            ->assertStatus(404);

        $this->getJson('/api/sppt/', $headers)
            ->assertStatus(200)->assertJson([
                "status" => false,
                "message" => [
                    "nop" => ["Kolom nop harus diisi."],
                ]
            ]);

        $this->getJson('/api/sppt/?nop=317304100201203310&_start=a&_limit=b', $headers)
            ->assertStatus(200)
            ->assertJson([
                "status" => false,
                "message" => [
                    "_start" => ["Kolom  start harus berupa angka."],
                    "_limit" => ["Kolom  limit harus berupa angka."],
                ]
            ]);
    }

    public function testGetListBill()
    {
        $headers = $this->_login();

        $this->getJson('/api/sppt/?nop=317304100201203310', $headers)
            ->assertStatus(200)
            ->assertJsonStructure([
                "data" => [
                    [
                        "id",
                        "jenispajakId",
                        "jenis",
                        "kode",
                        "kodebayar",
                        "nop",
                        "tahun",
                        "jumlah",
                        "status",
                        "ntpd",
                    ]
                ]
            ]);
    }

    public function testValidasiDetailBill()
    {
        $headers = $this->_login();

        $this->getJson('/api/sppt/detail', $headers)
            ->assertStatus(200)
            ->assertJson([
                "status" => false,
                "message" => [
                    "nop" => ["Kolom nop harus diisi."],
                    "tahun_pajak" => ["Kolom tahun pajak harus diisi."],
                ]
            ]);

        $this->getJson('/api/sppt/detail?nop=xxxx&tahun_pajak=xxxx', $headers)
            ->assertStatus(200)
            ->assertJson([
                "status" => false,
                "message" => [
                    "tahun_pajak" => ["Kolom tahun pajak harus berupa angka."],
                ]
            ]);
    }

    public function testGetDetailBill()
    {
        $headers = $this->_login();

        $this->getJson('/api/sppt/detail?nop=317304100201203310&tahun_pajak=2019', $headers)
            ->assertStatus(200)
            ->assertJsonStructure([
                "data" => [
                    "nop",
                    "tahun_pajak",
                    "no_ketetapan",
                    "luas_bumi",
                    "luas_bng",
                    "njop_bumi",
                    "njop_bng",
                    "luas_bumi_beban",
                    "luas_bng_beban",
                    "njop_bumi_beban",
                    "njop_bng_beban",
                    "njop",
                    "njoptkp",
                    "tarif",
                    "pbb_terhutang",
                    "pbb_yg_harus_dibayar",
                    "tgl_jatuh_tempo",
                ]
            ]);
    }
}
