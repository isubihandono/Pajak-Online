<?php

namespace Tests\Feature\V2;

use Tests\TestCase;

class EspptTest extends TestCase
{

    private $_auth = ['PHP_AUTH_USER' => 'jaki', 'PHP_AUTH_PW' => 'jaki'];

    /**
     *  get list hubungan esppt
     */
    public function testListHubunganTanpaJenis()
    {
        $headers = [];
        $this->json('get', '/api/v2/esppt/list_hubungan', [], $headers)
            ->assertStatus(200)
            ->assertJson(
                [
                    "status" => false,
                    "message" => [
                        'jeniswp' => ["Kolom jeniswp harus diisi."]
                    ]
                ]
            );
    }

    /**
     *  get list hubungan esppt
     */
    public function testListHubungan()
    {
        $headers = [];
        $this->json('get', '/api/v2/esppt/list_hubungan?jeniswp=2', [], $headers)
            ->assertStatus(200)
            ->assertJson(
                [
                    "status" => true,
                    "data" => [
                        [
                            "value" => "wajib pajak sendiri",
                            "display" => "Wajib Pajak Sendiri"
                        ],
                        [
                            "value" => "kuasa",
                            "display" => "Kuasa"
                        ]
                    ]
                ]
            );
    }

    /**
     *  get riwayat unduhan esppt
     */
    public function testRiwayatUnduhTanpaAlamatEmail()
    {
        $headers = [];
        $this->json('get', '/api/v2/esppt/riwayatunduh', [], $headers)
            ->assertStatus(400)
            ->assertJson(
                [
                    "status" => false,
                    "message" => ["alamatemail" => ["Kolom alamatemail harus diisi."]]
                ]
            );
    }

    /**
     *  get riwayat unduhan esppt
     */
    public function testRiwayatUnduh()
    {
        $headers = [];
        $this->json('get', '/api/v2/esppt/riwayatunduh', [
            'alamatemail' => 'lobin.hoop@gmail.com'
        ], $headers)
            ->assertStatus(200)
            ->assertJsonStructure([
                'data'
            ]);
    }

    /**
     * Register Esppt Gagal NOP Tidak Ditemukan
     */
    public function testApiEspptGagalTidakValid()
    {
        $response = $this->postJson('/api/v2/esppt', [
            'jeniswp' => '1',
            'wilayah' => 'injakarta',
            // 'nop' => '232333232323232323',
            // 'alamat' => '123123',
            'thn_sppt' => '2010',
            'nama' => '123123123123',
            'nama_pengunduh' => '123123123123',
            'nik' => '1234567890123456',
            'npwp' => '123123123123123',
            'telp' => '123123123123',
            'email' => 'lobin.hoop@gmail.com',
            'hubungan' => 'wp',
            'source' => 'mainless',
            'rt'=> 1,
            'rw'=> 1,
            'kabkot'=> 1,
            'kelurahan'=> 1,
            'kecamatan'=> 1,
            'provinsi'=> 1,
        ],
        $this->_auth)
            ->assertStatus(400)
            ->assertJsonFragment([
                "status" => false,
                "message" => ["Kolom alamat harus diisi.","Kolom nop harus diisi."],
            ]);
    }

    /**
     * Register Esppt Gagal NOP Tidak Ditemukan
     */
    public function testApiEspptGagalTidakDitemukan()
    {
        $response = $this->postJson('/api/v2/esppt', [
            'jeniswp' => '1',
            'wilayah' => 'injakarta',
            'nop' => '232333232323232323',
            'alamat' => '123123',
            'thn_sppt' => '2010',
            'nama' => '123123123123',
            'nama_pengunduh' => '123123123123',
            'nik' => '1234567890123456',
            'npwp' => '123123123123123',
            'telp' => '123123123123',
            'email' => 'lobin.hoop@gmail.com',
            'hubungan' => 'wp',
            'source' => 'mainless',
            'rt'=> 1,
            'rw'=> 1,
            'kabkot'=> 1,
            'kelurahan'=> 1,
            'kecamatan'=> 1,
            'provinsi'=> 1,
        ],
        $this->_auth)
            ->assertStatus(400)
            ->assertJsonFragment([
                "status" => false,
                "message" => ["NOP/SPPT belum tersedia"],
            ]);
    }

    /**
     * Register Esppt Berhasil
     */
    public function testApiEspptBerhasil()
    {
        $response = $this->postJson('/api/v2/esppt', [
            'jeniswp' => '1',
            'wilayah' => 'injakarta',
            'nop' => '317205000100101330',
            'alamat' => 'JL AHMAD YANI, JEND.I BLOK/KAV/NO/OP: A-22 RT: 009 RW: 06',
            'thn_sppt' => '2010',
            'nama' => 'DARWIS MIRSAN',
            'nama_pengunduh' => 'DARWIS MIRSAN',
            'nik' => '1234567890123456',
            'npwp' => '123123123123123',
            'telp' => '123123123123',
            'email' => 'lobin.hoop@gmail.com',
            'hubungan' => 'wp',
            'source' => 'mainless',
            'rt'=> 1,
            'rw'=> 1,
            'kabkot'=> 1,
            'kelurahan'=> 1,
            'kecamatan'=> 1,
            'provinsi'=> 1,
        ],
        $this->_auth)
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => true,
            ])
            ->assertJsonStructure([
                'status',
                'message',
                'data'
            ]);
    }
}
