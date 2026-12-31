<?php

namespace Tests\Feature\API\Pajak;

use Tests\Feature\API\AbstractPajak;
use Tests\Feature\API\Config;

class PajakPKBTest extends AbstractPajak
{
    function _getJenisPajakId()
    {
        return "1";
    }

    function _getCredentials()
    {
        return Config::CREDENTIAL_PKB;
    }

    function _getJumlahPajak()
    {
        return 4;
    }

    function _getResponseStructure()
    {
        return [
            'jenispajakId',
            'jenispajakName',
            'nama_wp',
            'nik',
            'npwp',
            'alamat_op',
            'tahun_buat',
            'merk',
            'type',
            'cc',
            'nopd',
            'kepemilikan_ke',
            'nilai_jual',
            'masa_pajak',
            'status_blokir',
            'status_bdu',
        ];
    }
}
