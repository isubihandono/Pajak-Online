<?php

namespace Tests\Feature\V2;

use Tests\TestCase;

class KodeBayarTest extends TestCase
{

    /***
     * get history kode bayar without login
     */
    public function testHistoryKodeBayarWithoutLogin(){
        $this->json('get','/api/v2/bayar/history', [])
            ->assertStatus(401)
            ->assertJsonFragment([
                "error" => "Unauthenticated."
            ]);
    }

    /***
     * get history kode bayar with bad token
     */
    public function testHistoryKodeBayarWithBadToken(){
        $this->json('get','/api/v2/bayar/history', [], ["Authorization" => "Bearer ahay"])
            ->assertStatus(401)
            ->assertJsonFragment([
                "error" => "Unauthenticated."
            ]);
    }

    /***
     * get history kode bayar
     */
    public function testHistoryWithLoginAndInvalidParams(){

        $this->_loginOauth();

        $this->json('get','/api/v2/bayar/history', [
            'statusbayar' => "coba",
            "jenispajak" => "4",
            "order" => ["niloi", "ggg", "ccc"],
            "_limit" => "a",
            "_start" => "b"
        ] )
            ->assertStatus(422)
            ->assertJsonFragment([
                "status" => false,
                "message" => [
                    "Kolom Jenis Pajak yang dipilih tidak valid.",
                    "Kolom Status Bayar yang dipilih tidak valid.",
                    "Kolom Nama Sorting yang dipilih tidak valid.",
                    "Kolom Jenis Sorting yang dipilih tidak valid.",
                    "Kolom Start harus berupa angka.",
                    "Kolom Limit harus berupa angka.",
                ],
            ]);
    }

    /***
     * get history kode bayar without params
     */
    public function testHistoryWithLoginWithoutParams(){

        $this->_loginOauth();

        $this->json('get','/api/v2/bayar/history', [] )
            ->assertStatus(200)
            ->assertHeader('x-total-count')
            ->assertHeader('x-total-filtered')
            ->assertJsonStructure([
                "status",
                "data" => [
                    "*" => [
                        "jenispajak",
                        "ket_kdbayar",
                        "kodebayar",
                        "no_skpd",
                        "nopd",
                        "rn"
                    ]
                ]
            ])
            ->assertJsonFragment([
                "status" => true,
            ]);
    }

    /***
     * get history kode bayar with valid params
     */
    public function testHistoryWithLoginWithValidParams(){

        $this->_loginOauth();

        $this->json('get','/api/v2/bayar/history', [
            'statusbayar' => "expired",
            "jenispajak" => "hotel",
            "order" => ["nilai", "desc"],
            "_limit" => "10",
            "_start" => "0"
        ] )
            ->assertStatus(200)
            ->assertHeader('x-total-count')
            ->assertHeader('x-total-filtered', 10)
            ->assertJsonStructure([
                "status",
                "data" => [
                    "*" => [
                        "jenispajak",
                        "ket_kdbayar",
                        "kodebayar",
                        "no_skpd",
                        "nopd",
                        "rn"
                    ]
                ]
            ],
            [
                "status" => true,
                "data" => [
                    [
                        "jenispajak" => "Pajak Hotel",
                        "ket_kdbayar" => "Expired",
                        "kodebayar" => "111",
                        "no_skpd" => "111",
                        "nopd" => "111",
                        "rn" => "1"
                    ]
                ]
            ]);
    }

    /***
     * get history kode bayar with valid params and jenis pajak pbb
     */
    public function testHistoryWithLoginWithValidParamsPBB(){

        $this->_loginOauth();

        $this->json('get','/api/v2/bayar/history', [
            'statusbayar' => "expired",
            "jenispajak" => "pbb",
            "order" => ["nilai", "desc"],
            "_limit" => "5",
            "_start" => "0"
        ] )
            ->assertStatus(200)
            ->assertHeader('x-total-count')
            ->assertHeader('x-total-filtered', '5')
            ->assertJsonStructure([
                "status",
                "data" => [
                    "*" => [
                        "jenispajak",
                        "ket_kdbayar",
                        "kodebayar",
                        "no_skpd",
                        "nopd",
                        "rn"
                    ]
                ]
            ],
            [
                "status" => true,
                "data" => [
                    [
                        "jenispajak" => "Pajak Hotel",
                        "ket_kdbayar" => "Expired",
                        "kodebayar" => "111",
                        "no_skpd" => "111",
                        "nopd" => "111",
                        "rn" => "1"
                    ]
                ]
            ]);
    }
}
