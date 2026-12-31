<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use Tests\Feature\API\Config;

class PajakTest extends TestCase
{
    /**
     *  get pajak with jenis pajak without access_token
     */
    public function testGetPajakWithoutLogin()
    {
        $headers = [];
        $this->getJson('/api/pajak', $headers)
            ->assertStatus(401)
            ->assertJson([
                "error" => "Unauthenticated."
            ]);
    }

    /**
     *  get pajak dengan jenis yang tidak ada menggunakan access_token
     */
    public function testGetPajakWithAccessTokenNotExists()
    {
        $response = $this->postJson('/api/user/login', Config::CREDENTIAL);
        $this->assertTrue($this->isAuthenticated('api'));
        $token = $response->json('access_token');

        $headers = ['Authorization' => "Bearer $token"];

        //BBNKB
        $this->getJson('/api/pajak/?jenispajakId=2', $headers)
            ->assertStatus(404);

        //BPHTB
        $this->getJson('/api/pajak/?jenispajakId=11', $headers)
            ->assertStatus(404);

        //ROKOK
        $this->getJson('/api/pajak/?jenispajakId=12', $headers)
            ->assertStatus(404);
    }
}
