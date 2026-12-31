<?php

namespace Tests\Feature\API\History;

use Tests\Feature\API\AbstractHistory;
use Tests\Feature\API\Config;

class HistoryReklameTest extends AbstractHistory
{
    function _getCredentials()
    {
        return Config::CREDENTIAL_REKLAME;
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
            "masapajak",
            "carabayarid",
            "tahunpajak",
            "bulanpajak",
            "teks",
            "luas",
            "alamat",
            "jatuhtempo",
            "jumlah",
            "status",
            "ntpd",
        ];
    }

    function _getJenisPajakId()
    {
        return "8";
    }

    function _getJumlahHistory()
    {
        return 10;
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
