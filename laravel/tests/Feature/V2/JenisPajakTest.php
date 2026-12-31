<?php

namespace Tests\Feature\V2;

use Tests\TestCase;

class JenisPajakTest extends TestCase
{

    /**
     *  get list jenis pajak Setoran Masa
     */
    public function testJenisPajakSetoranMasa()
    {
        $headers = [];
        $this->json('get', '/api/v2/jenispajak/setoranmasa', [], $headers)
            ->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [['value' ,'display']]
            ])
            ->assertJsonFragment(
                [
                    "status" => true,
                ]
            );
    }

    /**
     *  get list jenis pajak skpd
     */
    public function testJenisPajakSkpd()
    {
        $headers = [];
        $this->json('get', '/api/v2/jenispajak/skpd', [], $headers)
            ->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    '*' => ['value' ,'display']
                ]
            ])
            ->assertJsonFragment(
                [
                    "status" => true,
                ]
            );
    }

}
