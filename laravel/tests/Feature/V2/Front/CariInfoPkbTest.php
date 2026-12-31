<?php

namespace Tests\Feature\V2\Front;

use Tests\TestCase;

class CariInfoPkbTest extends TestCase
{
    public function testValidasiInfoPkb()
    {
        $this->getJson('/api/v2/pkb-detail', [])
            ->assertStatus(400)
            ->assertJsonFragment([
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

    public function testPkbTidakDitemukan()
    {
        $this->json('get', '/api/v2/pkb-detail', [
            "nop" => "B 6521 BXX",
            "ktp" => "3173070509620005",
            "source" => "PajakMobile",
        ])
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => false,
                "message" => "Data tidak Ditemukan",
            ]);
    }

    public function testPkbDitemukan()
    {
        $this->json('get', '/api/v2/pkb-detail', [
            "nop" => "B 6521 BXW",
            "ktp" => "3173070509620002",
            "source" => "PajakMobile",
        ])
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => true,
                "message" => "",
            ]);
    }
}
