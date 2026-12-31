<?php

namespace Tests\Feature\API\History;

use Tests\Feature\API\AbstractHistory;
use Tests\Feature\API\Config;

class HistoryPATTest extends AbstractHistory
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
            "kode",
            "vakreg",
            "kodebayar",
            "nop",
            "masapajak",
            "carabayarid",
            "alamat",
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
        return "4";
    }

    function _getJumlahHistory()
    {
        return 25;
    }

    function _getFilterSearch()
    {
        return 'kode';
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
