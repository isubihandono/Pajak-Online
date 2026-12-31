<?php

namespace Tests\Feature\API\Pajak;

use Tests\Feature\API\AbstractPajak;
use Tests\Feature\API\Config;

class PajakHotelTest extends AbstractPajak
{
    function _getJenisPajakId()
    {
        return "5";
    }

    function _getCredentials()
    {
        return Config::CREDENTIAL_HOTEL;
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
            "nama_op",
            "nik",
            "npwp",
            "alamat_op",
            "alamat_wp",
            "rt_wp",
            "rw_wp",
            "kodepos_wp",
            "klasifikasi",
            "unit",
            "due_date",
        ];
    }
}
