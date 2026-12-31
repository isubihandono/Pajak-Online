<?php

namespace Tests\Feature\V2;

use App\Model\KodeBayarWait;
use Tests\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class KodeBayarCoretaxTest extends TestCase
{

    use DatabaseTransactions;

    private $_cred = ['PHP_AUTH_USER' => 'coretax', 'PHP_AUTH_PW' => 'coretax123`'];

    /**
     * post buat kode bayar tanpa login
     */
    public function testBuatKodeBayarWithoutLogin(){
        $this->json('post','/api/v2/kodebayar', [
        ])
        ->assertStatus(Response::HTTP_UNAUTHORIZED)
            ->assertJsonFragment([
                "status" => false
            ]);;
    }

    /**
     * post buat kode bayar dengan login
     */
    public function testBuatKodeBayarWithLogin(){
        $this->json('post','/api/v2/kodebayar', [],
                $this->_cred
            )
            ->assertStatus(422)
            ->assertJsonFragment([
                "status" => false
            ]);;
    }

    /***
     * post buat kode bayar NOP Tidak Ditemukan
     */
    public function testBuatKodeBayarNopTidakDitemukan(){
        $this->json('post','/api/v2/kodebayar', [
            'list' => [
                [
                    'jenispajak' => 'hotel',
                    'nop' => '0374030003210400022',
                    'kode' => '037403000321040002',
                    'sanksi' => '4423',
                    'denda' => '2323',
                    'bunga' => '444',
                    'pokok' => '444',
                    'masapajak' => 2,
                    'tahunpajak' => 2022,
                    'tglpermohonan' => '2023-05-01 10:00:00',
                ],
            ]
        ],$this->_cred)
            ->assertStatus(422)
            ->assertJsonFragment([
                "status" => false
            ]);
    }

    /***
     * post buat single kode bayar berhasil
     */
    public function testBuatKodeBayarSingleBerhasil(){
        $this->json('post','/api/v2/kodebayar', [
            'list' => [
                [
                    'jenispajak' => 'hotel',
                    'nop' => '037403000321040002',
                    'kode' => '037403000321040002',
                    'sanksi' => '4423',
                    'denda' => '2323',
                    'bunga' => '444',
                    'pokok' => '444',
                    'masapajak' => 2,
                    'tahunpajak' => 2022,
                    'tglpermohonan' => '2023-05-01 10:00:00',
                ],
            ]
            ],$this->_cred)
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => true
            ]);
    }

    /***
     * post buat kode bayar multiple
     */
    public function testBuatMultipleKodeBayarBerhasil(){
        $this->json('post','/api/v2/kodebayar', [
            'list' => [
                [
                    'jenispajak' => 'hotel',
                    'nop' => '037403000321040002',
                    'kode' => '037403000321040002',
                    'sanksi' => '4423',
                    'denda' => '2323',
                    'bunga' => '444',
                    'pokok' => '444',
                    'masapajak' => 2,
                    'tahunpajak' => 2022,
                    'tglpermohonan' => '2023-05-01 10:00:00',
                ],
                [
                    'jenispajak' => 'hotel',
                    'nop' => '067304000323010039',
                    'kode' => '067304000323010039',
                    'sanksi' => '4423',
                    'denda' => '2323',
                    'bunga' => '444',
                    'pokok' => '444',
                    'masapajak' => 2,
                    'tahunpajak' => 2022,
                    'tglpermohonan' => '2023-05-01 10:00:00',
                ],
            ]
            ],$this->_cred)
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => true
            ]);
    }

    /***
     * post buat kodebayar gagal karena rekening tidak ditemukan
     */
    public function testBuatKodeBayarKodeJenisRekeningTidakDitemukan(){
        $this->json('post','/api/v2/kodebayar', [
            'list' => [
                 [
                    'jenispajak' => 'hotel',
                    'nop' => '107104000121040001',
                    'kode' => '107104000121040001',
                    'sanksi' => '4423',
                    'denda' => '2323',
                    'bunga' => '444',
                    'pokok' => '444',
                    'masapajak' => 2,
                    'tahunpajak' => 2022,
                    'tglpermohonan' => '2023-05-01 10:00:00',
                ]
            ]
                 ],$this->_cred)
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => false
            ]);
    }

    /***
     * post buat kodebayar berhasil tanpa tanggal permohonan
     */
    public function testBuatKodeBayarTanpaTanggalPermohonan(){
        $this->json('post','/api/v2/kodebayar', [
            'list' => [
                 [
                    'jenispajak' => 'hotel',
                    'nop' => '067304000323010039',
                    'kode' => '067304000323010039',
                    'sanksi' => '4423',
                    'denda' => '2323',
                    'bunga' => '444',
                    'pokok' => '444',
                    'masapajak' => 2,
                    'tahunpajak' => 2022,
                    'no_skpd' => '12312.23',
                ]
            ]
                 ],$this->_cred)
                ->assertStatus(200)
                ->assertJsonFragment([
                    "status" => true
                ]);
    }


    public function testGetHistoryKodebayarWithoutLogin(){
         $this->json('get','/api/v2/bayar/history-coretax', [],)
            ->assertStatus(Response::HTTP_UNAUTHORIZED)
            ->assertJsonFragment([
                "status" => false
            ]);
    }

    public function testGetHistoryKodebayarWithLogin(){
         $this->json('get','/api/v2/bayar/history-coretax', [], $this->_cred)
            ->assertStatus(Response::HTTP_OK)
            ->dump()
            ->assertJsonFragment([
                "status" => true
            ]);
    }

    /***
     * get history kode bayar
     */
    public function testHistoryWithLoginAndInvalidParams(){

        $this->json('get','/api/v2/bayar/history-coretax', [
            'statusbayar' => "coba",
            "jenispajak" => "4",
            "order" => ["niloi", "ggg", "ccc"],
            "_limit" => "a",
            "_start" => "b"
        ] , $this->_cred)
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

        $this->json('get','/api/v2/bayar/history-coretax', [] , $this->_cred)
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
        $this->json('get','/api/v2/bayar/history-coretax', [
            // 'statusbayar' => "expired",
            "jenispajak" => "hotel",
            "order" => ["nilai", "desc"],
            "_limit" => "10",
            "_start" => "0"
        ], $this->_cred)
            ->assertStatus(200)
            ->assertHeader('x-total-count')
            ->assertHeader('x-total-filtered', 0)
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
     * post buat kodebayar gagal karena rekening tidak ditemukan
     */
    public function testBuatKodeBayarKodeBayarHotel(){
        $this->json('post','/api/v2/kodebayar', [
            'list' => [
                 [
                    'jenispajak' => 'hotel',
                    'nop' => '057301000217050001',
                    'kode' => '057301000217050001',
                    'sanksi' => '4423',
                    'denda' => '2323',
                    'bunga' => '444',
                    'pokok' => '444',
                    'masapajak' => 2,
                    'tahunpajak' => 2023,
                    'tglpermohonan' => '2023-05-01 10:00:00',
                ]
            ]
                 ],$this->_cred)
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => true
            ]);

            $viewKodeBayar = app(KodeBayarWait::class)->getTable();

            $this->assertDatabaseHas($viewKodeBayar, [
                'nopd' => '057301000217050001',
                'status' => "2",
                'thnpajak' => "2023"
            ]);
    }

    /***
     * post buat kodebayar gagal karena rekening tidak ditemukan
     */
    public function testBuatKodeBayarKodeBayarPbbkb(){
        $response = $this->json('post','/api/v2/kodebayar', [
            'list' => [
                 [
                    'jenispajak' => 'pbbkb',
                    'nop' => '1061903000001',
                    'kode' => '1061903000001',
                    'sanksi' => '4423',
                    'denda' => '2323',
                    'bunga' => '444',
                    'pokok' => '444',
                    'masapajak' => 2,
                    'tahunpajak' => 2023,
                    'tglpermohonan' => '2023-05-01 10:00:00',
                ]
            ]
                 ],$this->_cred)
            ->assertStatus(200)
            ->assertJsonFragment([
                "status" => true
            ]);

            $content = $response->decodeResponseJson();

            $viewKodeBayar = app(KodeBayarWait::class)->getTable();

            $this->assertDatabaseHas($viewKodeBayar, [
                'kodebayar' => $content['data'][0]['kodebayar'],
                'nopd' => '1061903000001',
                'sspd_input' => 'CT  ',
                'masapajak' => "2",
                'thnpajak' => "2023"
            ]);
    }

    /***
     * get history kode bayar with valid params and jenis pajak pbb
     */
    public function testHistoryWithLoginWithValidParamsPBB(){

        $this->json('get','/api/v2/bayar/history-coretax', [
            'statusbayar' => "expired",
            "jenispajak" => "pbb",
            "order" => ["nilai", "desc"],
            "_limit" => "5",
            "_start" => "0"
        ], $this->_cred)
            ->assertStatus(200)
            ->assertHeader('x-total-count')
            ->assertHeader('x-total-filtered', 0)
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
