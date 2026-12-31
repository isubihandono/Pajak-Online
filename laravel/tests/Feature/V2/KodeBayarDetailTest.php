<?php

namespace Tests\Feature\V2;

use Tests\TestCase;

class KodeBayarDetailTest extends TestCase
{

    public function testEmptyParams(){
        $this->json('get','/api/v2/bayar/detail', [])
            ->assertStatus(422)
            ->assertJsonFragment([
                "status" => false,
                "message" => ["Kolom Kode Bayar harus diisi."]
            ]);
    }

    public function testKodeBayarTidakDitemukan(){
        $this->json('get','/api/v2/bayar/detail', [
            'kodebayar' => 'axasaesgda123'
        ])
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => false,
                "message" => ["Kode Bayar Tidak Ditemukan."]
            ]);
    }
    /***
     * get detail kode bayar pbb
     */
    public function testDetailKodeBayarPBB(){
        $this->json('get','/api/v2/bayar/detail', [
            'kodebayar' => '312106251415250007'
        ])
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => true,
                "message" => ["Kode Bayar Ditemukan."],
                "jenispajak" => "PBB"
            ])
            ->assertJsonStructure([
                "status",
                "message",
                "data" => [
                     "alamat_objek",
                    "bunga",
                    "carabayar" => [
                        "deskripsi",
                        "petunjukbayar"
                    ],
                    "creation_date",
                    "denda",
                    "expiry_date",
                    "jenispajak",
                    "kd_bayar",
                    "kd_pengesahan",
                    "ket_kdbayar",
                    "kode",
                    "kodebayar",
                    "masapajak",
                    "nama_objek",
                    "nilai",
                    "no_skpd",
                    "nopd",
                    "pokok",
                    "sanksi",
                    "thnpajak",
                ]
            ]);

    }
    /***
     * get detail kode bayar pat
     */
    public function testDetailKodeBayarPAT(){
        $this->json('get','/api/v2/bayar/detail', [
            'kodebayar' => '312003240412350002'
        ])
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => true,
                "message" => ["Kode Bayar Ditemukan."],
                "jenispajak" => "PAT"
            ])
            ->assertJsonStructure([
                "status",
                "message",
                "data" => [
                    "alamat_objek",
                    "bunga",
                    "carabayar" => [
                        "deskripsi",
                        "petunjukbayar"
                    ],
                    "creation_date",
                    "denda",
                    "expiry_date",
                    "jenispajak",
                    "kd_bayar",
                    "kd_pengesahan",
                    "ket_kdbayar",
                    "kode",
                    "kodebayar",
                    "masapajak",
                    "nama_objek",
                    "nilai",
                    "no_skpd",
                    "nopd",
                    "pokok",
                    "sanksi",
                    "thnpajak",
                ]
            ]);
    }
    /***
     * get detail kode bayar reklame
     */
    public function testDetailKodeBayarReklame(){
        $this->json('get','/api/v2/bayar/detail', [
            'kodebayar' => '312003180808250003'
        ])
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => true,
                "message" => ["Kode Bayar Ditemukan."],
                "jenispajak" => "Pajak Reklame"
            ])
            ->assertJsonStructure([
                "status",
                "message",
                "data" => [
                    "alamat_objek",
                    "bunga",
                    "carabayar" => [
                        "deskripsi",
                        "petunjukbayar"
                    ],
                    "creation_date",
                    "denda",
                    "expiry_date",
                    "jenispajak",
                    "kd_bayar",
                    "kd_pengesahan",
                    "ket_kdbayar",
                    "kode",
                    "kodebayar",
                    "masapajak",
                    "nama_objek",
                    "nilai",
                    "no_skpd",
                    "nopd",
                    "pokok",
                    "sanksi",
                    "thnpajak",
                ]
            ]);
    }
    /***
     * get detail kode bayar sp2d
     */
    public function testDetailKodeBayarSp2d(){
        $this->json('get','/api/v2/bayar/detail', [
            'kodebayar' => '312003310516010001'
        ])
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => true,
                "message" => ["Kode Bayar Ditemukan."],
                "jenispajak" => "Pajak Hotel"
            ])
            ->assertJsonStructure([
                "status",
                "message",
                "data" => [
                    "alamat_objek",
                    "bunga",
                    "carabayar" => [
                        "deskripsi",
                        "petunjukbayar"
                    ],
                    "creation_date",
                    "denda",
                    "expiry_date",
                    "jenispajak",
                    "kd_bayar",
                    "kd_pengesahan",
                    "ket_kdbayar",
                    "kode",
                    "kodebayar",
                    "masapajak",
                    "nama_objek",
                    "nilai",
                    "no_skpd",
                    "nopd",
                    "pokok",
                    "sanksi",
                    "thnpajak",
                ]
            ]);
    }

}
