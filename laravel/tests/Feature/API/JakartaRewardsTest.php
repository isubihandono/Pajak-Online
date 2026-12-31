<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use Tests\Feature\API\Config;

class JakartaRewardsTest extends TestCase
{

    /**
     *  get poin jakarta rewards with access_token
     */
    public function testGetPoinWithAccessToken()
    {
        $this->assertTrue($this->hasCredentials(Config::CREDENTIAL, 'api'));
        $this->assertFalse($this->isAuthenticated('api'));

        $response = $this->json('POST', '/api/user/login', Config::CREDENTIAL);
        $token = $response->json('access_token');

        $this->assertTrue($this->isAuthenticated('api'));

        $headers = ['Authorization' => "Bearer $token"];

        $this->getJson('/api/poin', $headers)
            ->assertStatus(200)
            ->assertJsonStructure([
                "data" => [
                    "jumlah",
                    "periode"
                ]
            ]);
    }

    /**
     *  get info tambahan with access_token
     */
    public function testGetInfoTambahanWithAccessToken()
    {
        $this->assertTrue($this->hasCredentials(Config::CREDENTIAL, 'api'));
        $this->assertFalse($this->isAuthenticated('api'));

        $response = $this->json('POST', '/api/user/login', Config::CREDENTIAL);
        $token = $response->json('access_token');

        $this->assertTrue($this->isAuthenticated('api'));

        $headers = ['Authorization' => "Bearer $token"];

        $this->getJson('/api/infotambahan', $headers)
            ->assertStatus(200)
            ->assertJsonStructure([
                "data" => [
                    [
                        "id", "name"
                    ]
                ]
            ]);
    }

    /**
     *  get objek pajak with access_token
     */
    public function testGetObjekPajakWithAccessToken()
    {
        $this->assertTrue($this->hasCredentials(Config::CREDENTIAL, 'api'));
        $this->assertFalse($this->isAuthenticated('api'));

        $response = $this->json('POST', '/api/user/login', Config::CREDENTIAL);
        $token = $response->json('access_token');

        $this->assertTrue($this->isAuthenticated('api'));

        $headers = ['Authorization' => "Bearer $token"];

        $this->getJson('/api/objekpajak', $headers)
            ->assertStatus(200)
            ->assertJsonStructure([
                "data" => [
                    [
                        "id",
                        "jenispajak",
                        "nopd",
                        "nama",
                        "alamat",
                        "kelurahan",
                        "kecamatan",
                        "dati",
                        "sejak",
                        "kapasitas",
                        "biayarata",
                        "koordinat",
                        "foto",
                        "status",
                    ]
                ]
            ]);
    }

    /**
     *  get laporan objek pajak with access_token
     */
    public function testGetLaporanObjekPajakWithAccessToken()
    {
        $this->assertTrue($this->hasCredentials(Config::CREDENTIAL, 'api'));
        $this->assertFalse($this->isAuthenticated('api'));

        $response = $this->json('POST', '/api/user/login', Config::CREDENTIAL);
        $token = $response->json('access_token');

        $this->assertTrue($this->isAuthenticated('api'));

        $headers = ['Authorization' => "Bearer $token"];

        $this->getJson('/api/laporanobjekpajak', $headers)
            ->assertStatus(200)
            ->assertJsonStructure([
                "data" => [
                    [
                        "id",
                        "jenispajak",
                        "nopd",
                        "nama",
                        "alamat",
                        "kelurahan",
                        "kecamatan",
                        "dati",
                        "sejak",
                        "kapasitas",
                        "biayarata",
                        "koordinat",
                        "foto",
                        "status",
                    ]
                ]
            ]);
    }

    /**
     *  get laporan struk with access_token
     */
    public function testGetLaporanStrukWithAccessToken()
    {
        $this->assertTrue($this->hasCredentials(Config::CREDENTIAL, 'api'));
        $this->assertFalse($this->isAuthenticated('api'));

        $response = $this->json('POST', '/api/user/login', Config::CREDENTIAL);
        $token = $response->json('access_token');

        $this->assertTrue($this->isAuthenticated('api'));

        $headers = ['Authorization' => "Bearer $token"];

        $this->getJson('/api/laporanreceipt', $headers)
            ->assertStatus(200)
            ->assertJsonStructure([
                "data" => [
                    [
                        "id",
                        "objekpajak",
                        "no_struk",
                        "tgl_struk",
                        "jam_struk",
                        "nilai_struk",
                        "foto",
                        "status",
                        "infotambahans",
                    ]
                ]
            ]);
    }
}
