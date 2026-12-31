<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use App\Model\User;
use Laravel\Passport\Passport;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * user login with oauth
     */
    protected function _loginOauth(){

        $user = User::where('alamatemail', env('SAMPLE_ALAMATEMAIL_WP'))->first();
        Passport::actingAs($user, [], 'oauth');
    }
}
