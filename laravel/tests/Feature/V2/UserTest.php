<?php

namespace Tests\Feature\V2;

use Tests\TestCase;

class UserTest extends TestCase
{
    /**
     * Login Test without email and password
     *
     * @return void
     */
    public function testGetUserWithoutToken()
    {
        $response = $this->json('get', '/api/v2/user/me', []);

        $response
            ->assertStatus(401)
            ->assertUnauthorized()
            ->assertJson([
                "error" => "Unauthenticated."
            ]);
    }

    /**
     * Login Test without email and password
     *
     * @return void
     */
    public function testGetUserWithBadToken()
    {
        $response = $this->json('get', '/api/v2/user/me', [], ['Authorization' => 'Bearer aaaaa']);

        $response
            ->assertStatus(401)
            ->assertUnauthorized()
            ->assertJson([
                "error" => "Unauthenticated."
            ]);
    }

    /**
     * Login Test without email and password
     *
     * @return void
     */
    public function testGetUserWithToken()
    {
        $this->_loginOauth();

        $response = $this->json('get', '/api/v2/user/me');

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                "status",
                "data" => [
                    "jeniswp",
                    "alamat",
                    "nohp",
                    "npwp",
                    "noktp"
                ]
            ]);
    }

}
