<?php

namespace Tests\Feature\V2;

use Tests\TestCase;

class JenisSetoranTest extends TestCase
{

    /**
     *  get list jenis setoran
     */
    public function testJenisSetoranValidasi()
    {
        $this->markTestSkipped('must be revisited.');
        $headers = [];
        $this->json('get', '/api/v2/jenissetoran', [], $headers)
            ->assertStatus(422)
            ->assertJsonStructure([
                'status',
                'message'
            ])
            ->assertJsonFragment(
                [
                    "status" => false,
                    "message" => ["Kolom Jenis Pajak harus diisi."]
                ]
            );
    }

    /**
     *  get list jenis setoran
     */
    public function testJenisSetoranHotel()
    {
        $this->markTestSkipped('must be revisited.');
        $headers = [];
        $this->json('get', '/api/v2/jenissetoran', [
            'jenispajak' => 'pbbkb'
        ], $headers)
            ->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    '*' => ['value', 'display']
                ]
            ])
            ->assertJsonFragment(
                [
                    "status" => true,
                ]
            );
    }

}
