<?php

namespace Tests\Feature\API\History;

use Tests\Feature\API\AbstractHistory;
use Tests\Feature\API\Config;

class HistoryPKBTest extends AbstractHistory
{
    function _getCredentials()
    {
        return Config::CREDENTIAL_PAT;
    }

    function _getResponseStructure()
    {
        return [
            "id",
            "jenispajakId",
            "jenis",
            "kodebayar",
            "nop",
            "nama",
            "merk",
            "type",
            "pokok",
            "tglbayar",
            "denda",
            "jumlah",
            "ntpd",
            "alamat",
        ];
    }

    function _getFilterSearch()
    {
        return 'tglbayar';
    }

    function _getJenisPajakId()
    {
        return "1";
    }

    function _getJumlahHistory()
    {
        return 5;
    }

    public function testGetPajakWithAccessToken()
    {
        $headers = $this->_login();

        $jenisPajakId = $this->_getJenisPajakId();

        $response = $this->getJson('/api/pajak/?jenispajakId=' . $jenisPajakId, $headers)
            ->assertStatus(200)
            ->assertJsonFragment(["jenispajakId" => $jenisPajakId]);

        $dataPajak = $response->json('data')[1];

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
}
