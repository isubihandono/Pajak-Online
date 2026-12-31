<?php

namespace Tests\Feature\API;

use Tests\TestCase;


abstract class AbstractHistory extends TestCase
{
    abstract function _getCredentials();

    abstract function _getResponseStructure();

    abstract function _getFilterSearch();

    abstract function _getJenisPajakId();

    abstract function _getJumlahHistory();

    protected function _login()
    {
        $response = $this->postJson('/api/user/login', $this->_getCredentials());
        $this->assertTrue($this->isAuthenticated('api'));
        $token = $response->json('access_token');

        return ['Authorization' => "Bearer $token"];
    }

    public function testHistoryPajakValidasi()
    {
        $headers = $this->_login();

        $this->getJson('/api/history/', $headers)
            ->assertStatus(404);

        $this->getJson('/api/history/?jenispajakId=2000&nop_like=1101SRD', $headers)
            ->assertStatus(404);

        $this->getJson('/api/history/?jenispajakId=2000', $headers)
            ->assertStatus(404);

        $this->getJson('/api/history/?jenispajakId=' . $this->_getJenisPajakId() . '&_limit=a&_start=b', $headers)
            ->assertStatus(200)->assertJson([
                "status" => false,
                "message" => [
                    "_start" => ["Kolom  start harus berupa angka."],
                    "_limit" => ["Kolom  limit harus berupa angka."],
                ]
            ]);
    }


    public function testGetPajakWithAccessToken()
    {
        $headers = $this->_login();

        $jenisPajakId = $this->_getJenisPajakId();

        $response = $this->getJson('/api/pajak/?jenispajakId=' . $jenisPajakId, $headers)
            ->assertStatus(200)
            ->assertJsonFragment(["jenispajakId" => $jenisPajakId]);

        $dataPajak = $response->json('data')[0];
        if (count($response->json('data')) > 1) {
            $dataPajak = $response->json('data')[1];
        }

        $response = $this->getJson('/api/history/?jenispajakId=' . $jenisPajakId . '&nop_like=' . $dataPajak['nopd'], $headers)
            ->assertStatus(200)
            ->assertJsonFragment(["jenispajakId" => $jenisPajakId])
            ->assertHeader('x-total-count', $this->_getJumlahHistory())
            ->assertJsonStructure([
                "data" => [
                    $this->_getResponseStructure()
                ]
            ]);

        $dataHistory = $response->json('data')[0];
        $response = $this->getJson('/api/history/?jenispajakId=' . $jenisPajakId . '&nop_like=' . $dataPajak['nopd'] . '&search[value]=' . $dataHistory[$this->_getFilterSearch()], $headers)
            ->assertStatus(200)
            ->assertJsonFragment(["jenispajakId" => $jenisPajakId])
            ->assertJsonCount(1, 'data')
            ->assertJsonStructure([
                "data" => [
                    $this->_getResponseStructure()
                ]
            ]);
    }

    public function getPajakNotExists()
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
