<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use Tests\Feature\API\Config;

class JenisPajakTest extends TestCase
{

    /**
     *  get jenis pajak without access_token
     */
    public function testGetJenisPajakWithoutLogin()
    {
        $headers = [];
        $this->json('get', '/api/jenispajak', [], $headers)
            ->assertStatus(401)
            ->assertJson([
                "error" => "Unauthenticated."
            ]);
    }


    /**
     *  get jenis pajak with access_token
     */
    public function testGetJenisPajakWithAccessToken()
    {
        $this->assertTrue($this->hasCredentials(Config::CREDENTIAL, 'api'));
        $this->assertFalse($this->isAuthenticated('api'));

        $response = $this->json('POST', '/api/user/login', Config::CREDENTIAL);
        $token = $response->json('access_token');

        $this->assertTrue($this->isAuthenticated('api'));

        $headers = ['Authorization' => "Bearer $token"];

        $this->getJson('/api/jenispajak', $headers)
            ->assertStatus(200)
            ->assertJsonStructure([
                "data" => [
                    [
                        "id",
                        "jenispajak",
                        "keterangan",
                        "namalabel",
                        "isSenma",
                    ]
                ]
            ]);
    }
}
