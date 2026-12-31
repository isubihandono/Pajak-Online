<?php

namespace Tests\Feature\V2\Front;

use Tests\TestCase;

class CariInfoSpptTest extends TestCase
{
    public function testValidasiInfoSppt()
    {
        $response = $this->getJson('/api/v2/cari-sppt', [])
            ->assertStatus(400)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "nop" => [
                        "Kolom nop harus diisi."
                    ],
                    "source" => [
                        "Kolom source harus diisi."
                    ]
                ],

            ]);
    }

    public function testSpptTidakDitemukan()
    {
        $this->json('get', '/api/v2/cari-sppt', [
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

    public function testSpptDitemukan()
    {
        $this->json('get', '/api/v2/cari-sppt', [
            "nop" => "317101000100400130",
            "source" => "Jaki",
        ])
            ->assertStatus(200)
            ->assertJsonFragment(
                [
                    "status" => true,
                    "message" => ""
                ]
            )
            ->assertJsonStructure([
                "status",
                "message",
                "data" => [
                    "*" => [
                        "id",
                        "jenis",
                        "jenispajakId",
                        "jumlah_pbb_yang_harus_dibayar",
                        "kode",
                        "nop",
                        "ntpd",
                        "status",
                        "tahun",
                    ]
                ],
            ]);
    }

    public function testDetailSpptDitemukan()
    {
        $this->json('get', '/api/v2/sppt-detail', [
            "nop" => "317101000100400130",
            "tahun_pajak" => "2019",
            "source" => "PajakMobile",
        ])
            ->assertStatus(200)
            ->assertJsonStructure(
                [
                    "data" => [
                        "isQrisAllowed",
                        "luas_bng",
                        "luas_bng_beban",
                        "luas_bumi",
                        "luas_bumi_beban",
                        "njop",
                        "njop_bng",
                        "njop_bng_beban",
                        "njop_bumi",
                        "njop_bumi_beban",
                        "njoptkp",
                        "no_ketetapan",
                        "nop",
                        "pbb_terhutang",
                        "pbb_yg_harus_dibayar",
                        "tahun_pajak",
                        "tarif",
                        "tgl_jatuh_tempo",
                    ],
                ]
                )
            ->assertJsonFragment([
                "status" => true,
            ]);
    }
}
