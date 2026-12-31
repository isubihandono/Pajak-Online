<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use Tests\Feature\API\Config;

class UserTest extends TestCase
{

    public function testDatabase()
    {
        // Make call to application...

        $this->assertDatabaseHas('tbl_m_user', [
            'alamatemail' => Config::CREDENTIAL['alamatemail']
        ]);
    }
    /**
     * Login Test without email and password
     *
     * @return void
     */
    public function testLoginWithoutEmailAndPassword()
    {
        $response = $this->json('POST', '/api/user/login');

        $response
            ->assertStatus(401)
            ->assertUnauthorized()
            ->assertJson([
                "error" => "Unauthorized"
            ]);
    }

    /**
     * Login Test
     *
     * @return void
     */
    public function testLogin()
    {
        $response = $this->json('POST', '/api/user/login', Config::CREDENTIAL);

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                "access_token",
                "token_type",
                "expires_in"
            ]);
    }


    /**
     *  get current user without access_token
     */
    public function testGetCurrentUserWithoutToken()
    {
        $headers = [];
        $this->json('post', '/api/user/me', [], $headers)
            ->assertStatus(401)
            ->assertJson([
                "error" => "Unauthenticated."
            ]);
    }


    /**
     *  get current user with access_token
     */
    public function testGetCurrentUser()
    {
        $response = $this->json('POST', '/api/user/login', Config::CREDENTIAL);
        $token = $response->json('access_token');

        $headers = ['Authorization' => "Bearer $token"];
        $this->json('post', '/api/user/me', [], $headers)
            ->assertStatus(200)
            ->assertJsonStructure([
                "id",
                "nama",
                "alamatemail"
            ]);
    }

    /**
     *  refresh a token without access token
     */
    public function testRefreshTokenWithout()
    {
        $headers = [];
        $this->json('post', '/api/user/refresh', [], $headers)
            ->assertStatus(401)
            ->assertJson([
                "error" => "Unauthorized"
            ]);
    }

    /**
     *  refresh a token with access_token
     */
    public function testRefreshToken()
    {
        $response = $this->json('POST', '/api/user/login', Config::CREDENTIAL);
        $token = $response->json('access_token');

        $headers = ['Authorization' => "Bearer $token"];
        $this->json('post', '/api/user/refresh', [], $headers)
            ->assertStatus(200)
            ->assertJsonStructure([
                "access_token",
                "token_type",
                "expires_in"
            ]);
    }


    /**
     *  logout current user with access_token
     */
    public function testLogoutCurrentUser()
    {
        $response = $this->json('POST', '/api/user/login', Config::CREDENTIAL);
        $token = $response->json('access_token');

        $headers = ['Authorization' => "Bearer $token"];
        $this->json('post', '/api/user/logout', [], $headers)
            ->assertStatus(200)
            ->assertJson([
                'status' => true
            ]);
    }

    /**
     *  logout current user with access_token
     */
    public function testLogoutCurrentUserWithoutToken()
    {
        $headers = [];
        $this->json('post', '/api/user/logout', [], $headers)
            ->assertStatus(401)
            ->assertJson([
                'error' => 'Unauthenticated.',
            ]);
    }

    /**
     *  test check nik tidak ditemukan
     */
    public function testCheckNikDataKosong()
    {
        $headers = [];
        $this->json('post', '/api/user/nik', ["id" => "Xxxxxxxxxxxxx", "type" => "nik", "jeniswp" => "1"], $headers)
            ->assertStatus(200)
            ->assertJson([
                "status" =>  false,
                "message" =>  "Data tidak ditemukan!",
            ]);
    }

    /**
     *  test check nik terdaftar
     */
    public function testCheckNikTerdaftar()
    {
        $headers = [];
        $this->json('post', '/api/user/nik', ["id" => "3174030112880001", "type" => "nik", "jeniswp" => "1"], $headers)
            ->assertStatus(200)
            ->assertJson([
                "status" =>  false,
                "message" =>  "Nomor Induk Kependudukan (NIK) sudah terdaftar. Masukkan Nomor Induk Kependudukan (NIK) lainnya!",
            ]);
    }

    // TODO: Register Testing
}
