<?php

namespace Tests\Feature\API\Front;

use Tests\TestCase;

class CariInfoPkbTest extends TestCase
{
    public function testValidasiInfoPkb()
    {
        $response = $this->getJson('/api/pkb-detail', [])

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

    public function testPkbTidakDitemukan()
    {
        $response = $this->json('get', '/api/pkb-detail', [
            "nop" => "B 6521 BXW",
            "ktp" => "3173070509620005",
            "source" => "PajakMobile",
        ])
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => false,
                "message" => "Data tidak Ditemukan",
                "data" => [],
            ]);
    }

    public function testPkbDitemukan()
    {
        $response = $this->json('get', '/api/pkb-detail', [
            "nop" => "B 6521 BXW",
            "ktp" => "3173070509620002",
            "source" => "PajakMobile",
        ])
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => true,
                "message" => "",
                "data" => [
                    "jenispajakId" => "1",
                    "jenispajakName" => "Pajak Kendaraan Bermotor",
                    "nama_wp" => "IR TOHARSO",
                    "nik" => "3173070509620002",
                    "npwp" => "-",
                    "alamat_op" => "BUMI KEMANGGISAN INDAH/D/5 RT5/1JB",
                    "tahun_buat" => "2009",
                    "merk" => "4909V4",
                    "type" => "9B",
                    "cc" => "00150",
                    "nopd" => "B 6521 BXW",
                    "kepemilikan_ke" => "1",
                    "nilai_jual" => "Rp. 7.600.000",
                    "masa_pajak" => "27 August 2021",
                    "status_blokir" => "TIDAK DIBLOKIR",
                    "status_bdu" => "-"
                ],

            ]);
    }
}
