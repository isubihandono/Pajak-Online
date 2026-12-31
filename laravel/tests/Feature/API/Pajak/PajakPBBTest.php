<?php

namespace Tests\Feature\API\Pajak;

use Tests\Feature\API\AbstractPajak;
use Tests\Feature\API\Config;

class PajakPBBTest extends AbstractPajak
{
    function _getJenisPajakId()
    {
        return "13";
    }

    function _getJumlahPajak()
    {
        return "1";
    }

    function _getCredentials()
    {
        return Config::CREDENTIAL_PBB;
    }

    function _getResponseStructure()
    {
        return [
            'jenispajakId',
            'jenispajakName',
            'nopd',
            'nama_wp',
            'nik',
            'npwp',
            'alamat_op',
            'blok_op',
            'rt_op',
            'rw_op',
            'kota_op',
            'kecamatan_op',
            'kelurahan_op',
            'luas_tanah',
            'luas_bng',
            'luas_bumibersama',
            'luas_bangunanbersama',
        ];
    }
}
