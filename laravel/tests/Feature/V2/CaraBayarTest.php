<?php

namespace Tests\Feature\V2;

use Tests\TestCase;

class CaraBayarTest extends TestCase
{

    /**
     *  get list carabayar
     */
    public function testCaraBayar()
    {
        $headers = [];
        $this->json('get', '/api/v2/carabayar', [], $headers)
            ->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    '0' => [
                        'value',
                        'display'
                    ],
                    '1' => [
                        'display',
                        'child' => [
                            '*' => ['value', 'display', 'petunjukbayar']
                        ]
                    ]
                ]
            ])
            ->assertJsonFragment(
                [
                    "status" => true,
                ]
            );
    }

    /**
     *  get carabayar qris
     */
    public function testCaraBayarQris()
    {
        $headers = [];
        $this->json('get', '/api/v2/carabayar/qris', [], $headers)
            ->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    'display',
                    'petunjukbayar'
                ]
            ])
            ->assertJsonFragment(
                [
                    "status" => true,
                ]
            );
    }

}
