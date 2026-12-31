<?php

namespace Tests\Feature\API\History;

use Tests\Feature\API\AbstractHistory;
use Tests\Feature\API\Config;

class HistoryHotelTest extends AbstractHistory
{
    function _getCredentials()
    {
        return Config::CREDENTIAL_HOTEL;
    }

    function _getResponseStructure()
    {
        return [
            "id",
            "jenispajakId",
            "jenis",
            "kode",
            "kodebayar",
            "nop",
            "masa",
            "carabayarid",
            "tahun",
            "bulan",
            "jatuhtempo",
            "jumlah",
            "status",
            "ntpd",
        ];
    }

    function _getJenisPajakId()
    {
        return "5";
    }

    function _getJumlahHistory()
    {
        return 97;
    }

    function _getFilterSearch()
    {
        return 'id';
    }

    function testNopEmpty()
    {
        $headers = $this->_login();

        $jenisPajakId = $this->_getJenisPajakId();

        $response = $this->getJson('/api/history/?jenispajakId=' . $jenisPajakId, $headers)
            ->assertStatus(200)
            ->assertJson(
                [
                    "message" => [
                        "nop_like" => ["Objek Pajak harus diisi."]
                    ],
                    "status" => false
                ]
            );
    }
}
