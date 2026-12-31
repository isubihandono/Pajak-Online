<?php

namespace Tests\Feature\ExternalApi;


use Tests\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Support\Facades\Route;

class ExternalBasicAuthTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        Route::middleware('api.external')->any('/_test/api', function () {
            return 'OK';
        });
        Route::middleware('api.external:tgl_input')->any('/_test/signature', function () {
            return 'OK';
        });

    }

    /**
     * Test Access Without authorization
     */
    public function testForbidNonAuthExternalApi()
    {
        $this->withoutExceptionHandling();

        $response = $this->get('/_test/api');
        $response->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    /**
     * Success Using Basic Auth Only External API
     */
    public function testSuccessAuthExternalApi()
    {
        $this->withoutExceptionHandling();

        $response = $this->get('/_test/api', ['PHP_AUTH_USER' => 'jaki', 'PHP_AUTH_PW' => 'jaki']);
        $response->assertStatus(Response::HTTP_OK);
    }
    /**
     * Failed Using Basic Auth Only on Basic Auth With Signature External API
     */
    public function testFailedAuthBasicWithSignatureExternalApi()
    {
        $this->withoutExceptionHandling();

        $response = $this->get('/_test/signature', ['PHP_AUTH_USER' => 'jaki', 'PHP_AUTH_PW' => 'jaki']);
        $response->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    /**
     * Success Using Basic Auth With Signature External API
     */
    public function testSuccessAuthBasicWithSignatureExternalApi()
    {
        $this->withoutExceptionHandling();

        $response = $this->get('/_test/signature?tgl_input=12313132', ['PHP_AUTH_USER' => 'jaki', 'PHP_AUTH_PW' => 'jaki', 'X-Signature'=>'df0f14df6f55f26013737943f48b7f00793b88f06e9c8a060d2fdeba15c79e99']);
        $response->assertStatus(Response::HTTP_OK);
    }
}
