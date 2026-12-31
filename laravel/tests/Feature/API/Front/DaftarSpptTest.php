<?php

namespace Tests\Feature\API\Front;

use Tests\TestCase;

class DaftarSpptTest extends TestCase
{
    public function testValidasiDaftarSppt()
    {
        $response = $this->postJson('/api/daftarsppt', [])
            ->assertStatus(400)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "jeniswp" => [
                        "Kolom jeniswp harus diisi."
                    ],
                    "nama" => [
                        "Kolom nama harus diisi."
                    ],
                    "lbm" => [
                        "Kolom lbm harus diisi."
                    ],
                    "lbb" => [
                        "Kolom lbb harus diisi."
                    ],
                    "nop" => [
                        "Kolom nop harus diisi."
                    ],
                    "nik_pengunduh" => [
                        "Kolom nik pengunduh harus diisi."
                    ],
                    "tgl_bayar" => [
                        "Kolom tgl bayar harus diisi."
                    ],
                    "thn_bayar" => [
                        "Kolom thn bayar harus diisi."
                    ],
                    "jum_sppt" => [
                        "Kolom jum sppt harus diisi."
                    ],
                    "telp" => [
                        "Nomor telepon harus 10 sampai 12 digit"
                    ],
                    "email" => [
                        "Kolom email harus diisi."
                    ],
                    "hubungan" => [
                        "Kolom hubungan harus diisi."
                    ],
                    "setuju_ketentuan" => [
                        "Kolom setuju ketentuan harus diisi."
                    ]
                ],

            ]);
    }

    public function testDaftarSpptBerhasil()
    {
        $response = $this->postJson('/api/daftarsppt', [
            'jeniswp' => '1',
            'wilayah' => 'injakarta',
            'nik' => '1234567890123456',
            'nop' => '232333232323232323',
            'thn_bayar' => '2010',
            'tgl_bayar' => '2020-10-15',
            'nama' => '123123123123',
            'lbm' => '123123123123',
            'lbb' => '2131231231',
            'jum_sppt' => '1231231231232',
            'nama_pengunduh' => '23.23.332.323.232-3232.3',
            'nik_pengunduh' => '1234567890123456',
            'npwp_pengunduh' => '123123123',
            'telp' => '123123123123',
            'email' => 'lobin.hoop@gmail.com',
            'hubungan' => 'wp',
            'setuju_ketentuan' => 'true',
        ])
            ->dump()
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => true,
                "message" => "Data Berhasil Disimpan",
            ]);
    }
}
