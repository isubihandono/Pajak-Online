<?php

namespace Tests\Feature\API;

use Tests\TestCase;

abstract class AbstractPajak extends TestCase
{
    abstract function _getCredentials();

    abstract function _getResponseStructure();

    abstract function _getJenisPajakId();

    abstract function _getJumlahPajak();


    protected function _login()
    {
        $response = $this->postJson('/api/user/login', $this->_getCredentials());
        $this->assertTrue($this->isAuthenticated('api'));
        $token = $response->json('access_token');

        return ['Authorization' => "Bearer $token"];
    }
    /**
     * Pajak PKB
     */
    public function testGetPajakWithAccessToken()
    {
        $headers = $this->_login();

        $jenisPajakId = $this->_getJenisPajakId();

        $response = $this->getJson('/api/pajak/?jenispajakId=' . $jenisPajakId, $headers)
            ->assertStatus(200)
            ->assertJsonFragment(["jenispajakId" => $jenisPajakId])
            ->assertJsonCount($this->_getJumlahPajak(), 'data')
            ->assertJsonStructure([
                "data" => [
                    $this->_getResponseStructure()
                ]
            ]);

        $nopd = $response->json('data')[0]["nopd"];

        $response = $this->getJson('/api/pajak/?jenispajakId=' . $jenisPajakId . '&nopd_like=' . $nopd, $headers)
            ->assertStatus(200)
            ->assertJsonFragment(["jenispajakId" => $jenisPajakId])
            ->assertJsonCount(1, 'data')
            ->assertJsonStructure([
                "data" => [
                    $this->_getResponseStructure()
                ]
            ]);
    }

    public function testPajakNotExists()
    {
        $headers = $this->_login();
        $nopd = 'XXXXX';
        $this->getJson('/api/pajak/?jenispajakId=' . $this->_getJenisPajakId() . '&nopd_like=' . $nopd, $headers)
            ->assertStatus(200)
            ->assertJsonCount(0, 'data')
            ->assertJsonStructure([
                "data" => []
            ]);
    }
}
