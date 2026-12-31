<?php

namespace Tests\Feature\API\Pajak;

use Tests\Feature\API\AbstractPajak;
use Tests\Feature\API\Config;

class PajakReklameTest extends AbstractPajak
{
    function _getJenisPajakId()
    {
        return "8";
    }

    function _getCredentials()
    {
        return Config::CREDENTIAL_REKLAME;
    }

    function _getJumlahPajak()
    {
        return 219;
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
            "teks_reklame",
            "alamat_pasang",
            "luas",
            "jenis",
            "kewenangan",
            "deskripsi",
            "unit",
        ];
    }
}
