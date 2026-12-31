<?php

namespace Tests\Feature\V2\Oauth;


use Tests\TestCase;
use App\Model\User;
use Laravel\Passport\Passport;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Route;

class CheckBearerTokenTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        Route::middleware('api.checktoken')->any('/_test/api', function () {
            return 'OK';
        });
    }

    /**
     * Test Access Without authorization
     */
    public function testSuccessAccessWithoutToken()
    {
        $this->withoutExceptionHandling();

        $response = $this->get('_test/api');
        $response->assertStatus(Response::HTTP_OK);
    }

    /**
     * Success Success Access Using Oauth Bearer Token
     */
    public function testSuccessAccessWithToken()
    {
        $this->withoutExceptionHandling();

        $user = User::where('alamatemail', env('SAMPLE_ALAMATEMAIL_WP'))->first();
        Passport::actingAs($user, [], 'oauth');

        $response = $this->get('/_test/api');
        $response->assertStatus(Response::HTTP_OK);
    }

    /**
     * Success Using Basic Auth Only External API
     */
    public function testApiTokenNotValid()
    {
        $this->withoutExceptionHandling();

        $response = $this->get('/_test/api', ['Authorization' => 'Bearer asfdasdfasdf']);
        $response->assertStatus(401);
        $response->assertJsonFragment([
            "status" => false,
            "message" => ["Token tidak valid!"]
        ]);
    }

}
