<?php

namespace Tests\Feature\API;

use Tests\TestCase;

class EspptTest extends TestCase
{

    public function testInputEspptEmptyParameter()
    {
        $response = $this->postJson('/api/esppt', [])
            ->assertStatus(400)
            ->assertJsonFragment([
                "status" => false,
                "message" =>  [
                    "Kolom email harus diisi.",
                    "Kolom hubungan harus diisi.",
                    "Kolom jeniswp harus diisi.",
                    "Kolom nama harus diisi.",
                    "Kolom nik harus diisi.",
                    "Kolom nop harus diisi.",
                    "Kolom source harus diisi.",
                    "Kolom telp harus diisi.",
                    "Kolom thn sppt harus diisi.",
                    "Kolom wilayah harus diisi.",
                ]
                ]);
    }

    public function testInputEspptValidData()
    {
        $response = $this->postJson('/api/esppt', [
            "nop" => "317501000504109950",
            "hubungan" => "anak",
            "source" => "jaki",
            "jeniswp" => 1,
            "nama" => "LIE HERU SANJAYA",
            "thn_sppt" => "2020",
            "email" => "lobin.hoop@gmail.com",
            "wilayah" => "injakarta",
            "nik" => "3173052201520001",
            'telp' => '0265778123123',
        ])
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => true,
                "message" =>  "Terima kasih Anda sudah melakukan Registrasi E-SPPT di Pajak Online DKI Jakarta." . "<br/>" .
                    "Mohon menunggu verifikasi sistem untuk data yang telah anda input." . "<br/>" .
                    "Apabila verifikasi berhasil kami akan mengirimkan E-SPPT ke alamat email pengunduh, namun jika gagal kami akan mengirimkan pesan kesalahan data pada email pengunduh.",
            ]);
    }

    public function testGetHubunganEmptyParameter()
    {
        $response = $this->getJson('/api/esppt/list_hubungan', [])
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => false,
                "message" =>  [
                    "jeniswp" => ["Kolom jeniswp harus diisi."],
                ]
            ]);
    }
    public function testGetHubunganWithJenisJenis()
    {
        $response = $this->getJson('/api/esppt/list_hubungan?jeniswp=2')
            ->assertStatus(200)
            ->assertJsonFragment(
                [
                    "status" => true,
                    "data" => [
                        [
                            "value" => "wajib pajak sendiri",
                            "display" => "Wajib Pajak Sendiri"
                        ],
                        [
                            "display" => "Kuasa",
                            "value"=> "kuasa"
                        ],
                    ],
                ]
            );
    }

    public function testGetRiwayatEspptEmptyParameter()
    {
        $response = $this->get('/api/esppt/riwayatunduh', [])
            ->assertStatus(400)
            ->assertJsonFragment([
                "status" => false,
                "message" =>  [
                    "alamatemail" => ["Kolom alamatemail harus diisi."],
                ]
            ]);
    }

    public function testGetRiwayatEspptEmailParameter()
    {
        $response = $this->json('get', '/api/esppt/riwayatunduh', ['alamatemail' => 'tes.pajakonline@gmail.com'])
            ->assertStatus(200)
            ->assertHeader('x-total-count')
            ->assertHeader('x-total-filtered')
            ->assertJsonStructure([
                'data' => [
                    ["rn", "nop", "thn_pajak", "tgl_kirim"]
                ]
            ]);
    }
}
