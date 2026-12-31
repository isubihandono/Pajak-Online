<?php

namespace Tests\Feature\V2;

use Tests\TestCase;

class BayarRetribusiTest extends TestCase
{

    /***
     * test cek retribusi empty params
     */
    public function testCekRetribusiFailed(){
        $this->json('get','/api/v2/bayar/retribusi', [])
            ->assertStatus(422)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "Kolom Nomor Penetapan harus diisi.",
                ],
            ]);
    }

    /***
     * test cek retribusi with params nomorpenetapan tidak valid
     */
    public function testCekRetribusiNoPenetapanTidakValid(){
        $this->json('get','/api/v2/bayar/retribusi', [
            "no_penetapan" => 'asdfasdfasdf',
        ])
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "Nomor Penetapan Tidak Ditemukan.",
                ],
            ]);
    }

    /***
     * test cek retribusi with params nomor penetapan valid
     */
    public function testCekRetribusiNoPenetapanValid(){
        $this->json('get','/api/v2/bayar/retribusi', [
            "no_penetapan" => '2200010165',
        ])
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => true
            ])
            ->assertJsonStructure([
                "status",
                "data" => [
                    "alamat",
                    "jumlah_bayar",
                    "jumlah_denda",
                    "jumlah_pokok",
                    "kode_akun",
                    "nama",
                    "nama_akun",
                    "no_identitas",
                    "no_penetapan",
                    "ntpd",
                    "pengurangan_denda",
                    "pengurangan_pokok",
                    "status",
                    "tgl_bayar",
                    "tgl_jatuh_tempo",
                    "tgl_penetapan",
                ]
            ]);
    }

}


