<?php

namespace Tests\Feature\API\Front;

use Tests\TestCase;

class CariInfoSpptTest extends TestCase
{
    public function testValidasiInfoSppt()
    {
        $response = $this->getJson('/api/cari-sppt', [])

            ->assertStatus(400)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "nop" => [
                        "Kolom nop harus diisi."
                    ],
                    "ktp" => [
                        "Kolom ktp harus diisi."
                    ],
                    "source" => [
                        "Kolom source harus diisi."
                    ]
                ],

            ]);
    }

    public function testSpptTidakDitemukan()
    {
        $response = $this->json('get', '/api/cari-sppt', [
            "nop" => "31.73.232344123123",
            "ktp" => "3173070509620005",
            "source" => "PajakMobile",
        ])
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => false,
                "message" => "Data tidak ditemukan",
                "data" => [],
            ]);
    }

    public function testDetailPkbDitemukan()
    {
        $response = $this->json('get', '/api/sppt-detail', [
            "nop" => "317304100201203310",
            "tahun_pajak" => "2019",
            "source" => "PajakMobile",
        ])
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => true,
                "message" => "",
                "data" => [
                    "isQrisAllowed" => false,
                    "luas_bng" => "18",
                    "luas_bng_beban" => "0",
                    "luas_bumi" => "9",
                    "luas_bumi_beban" => "0",
                    "njop" => "52011000",
                    "njop_bng" => "17424000",
                    "njop_bng_beban" => "0",
                    "njop_bumi" => "34587000",
                    "njop_bumi_beban" => "0",
                    "njoptkp" => "0",
                    "no_ketetapan" => "3173041002012033102019",
                    "nop" => "317304100201203310",
                    "pbb_terhutang" => "5201",
                    "pbb_yg_harus_dibayar" => "0",
                    "tahun_pajak" => "2019",
                    "tarif" => "0.01",
                    "tgl_jatuh_tempo" => "16 September 2019"
                ],
            ]);
    }
}
