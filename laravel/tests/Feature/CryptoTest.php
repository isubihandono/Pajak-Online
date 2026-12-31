<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CryptoTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function testCryptoGivenDifferentResult()
    {
        $mypass = 'Ganteng123';

        $crpyt1 = crypt($mypass, '');
        $crpyt2 = crypt($mypass, '');
        $this->assertNotEquals( 
            $crpyt1, 
            $crpyt2, 
            "actual value is NOT equals to expected"
        ); 
    }


    public function testDecryptionUsingHash()
    {
        $mypass = 'Ganteng123';
        $crpyt1 = crypt($mypass, '');
        $this->assertTrue(hash_equals($crpyt1, crypt($mypass, $crpyt1)));
    }


    public function testCryptoStandarDESGivenSameResult()
    {
        $mypass = 'Ganteng123';

        $crpyt1 = crypt($mypass, 'cihuy');
        $crpyt2 = crypt($mypass, 'cihuy');
        $this->assertEquals( 
            $crpyt1, 
            $crpyt2, 
            "actual value is equals to expected"
        ); 
    }

    public function testCryptoStandarDESUsingAPP_KEY()
    {
        $longpassword = 'Ganteng123asdfasfi23-i99i9askdfknalskdfjl';

        $someStringReadFromENV = 'base64:PiqnZ/OQh4PAdGYb5d352qeLL3UiVVIj38OIuz8KDVw=';

        $crpyt1 = crypt($longpassword, $someStringReadFromENV);
        $crpyt2 = crypt($longpassword, $someStringReadFromENV);
        $this->assertEquals( 
            $crpyt1, 
            $crpyt2, 
            "actual value is equals to expected"
        ); 
    }

    public function testCryptoStandarDESUsingAPP_KEY_NOT_Equal()
    {
        $longpassword = 'Ganteng123asdfasfi23-i99i9askdfknalskdfjl';
        $longpassword2 = 'GantengXXXasdfasfi23-i99i9askdfknalskdfjl';

        $someStringReadFromENV = 'base64:PiqnZ/OQh4PAdGYb5d352qeLL3UiVVIj38OIuz8KDVw=';

        $crpyt1 = crypt($longpassword, $someStringReadFromENV);
        $crpyt2 = crypt($longpassword2, $someStringReadFromENV);
        $this->assertNotEquals( 
            $crpyt1, 
            $crpyt2, 
            "actual value is NOT equals to expected"
        ); 
    }

    public function testCryptoStandarDESUsingAPP_KEY_NOT_Equal_2()
    {
        $longpassword = 'Ganteng124';
        $longpassword2 = 'Ganteng123';

        $someStringReadFromENV = 'base64:PiqnZ/OQh4PAdGYb5d352qeLL3UiVVIj38OIuz8KDVw=';

        $crpyt1 = crypt($longpassword, $someStringReadFromENV);
        $crpyt2 = crypt($longpassword2, $someStringReadFromENV);
        // why it is equal???
        $this->assertEquals( 
            $crpyt1, 
            $crpyt2, 
            "actual value is NOT equals to expected"
        );
    }
}
