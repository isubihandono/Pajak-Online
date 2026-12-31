<?php

namespace Tests\Feature\API\Pajak;

use Tests\Feature\API\AbstractPajak;
use Tests\Feature\API\Config;

class PajakPATTest extends AbstractPajak
{
    function _getJenisPajakId()
    {
        return "4";
    }

    function _getCredentials()
    {
        return Config::CREDENTIAL_PAT;
    }

    function _getJumlahPajak()
    {
        return 1;
    }

    function _getResponseStructure()
    {
        return [
            "jenispajakId",
            "jenispajakName",
            "nopd",
            "nama_wp",
            "nik",
            "npwp",
            "alamat_op",
            "vakreg",
            "luah",
            "unit",
        ];
    }
}
