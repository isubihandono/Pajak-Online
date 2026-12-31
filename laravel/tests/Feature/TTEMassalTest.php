<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Model\Petugas;

class TTEMassalTest extends TestCase
{
    /**
     * Create TTE Massal Per Suban
     *
     * @return void
     */
    public function testPerSuban()
    {
        $this->withoutMiddleware();
        $listUsername = [
            '198509052011012016'
            ,'198203232011012015'
            ,'198508062011011011'
            ,'198110292002122001'
            ,'197705201998032005'
            ,'198804032011012016'
            ,'198111242011012013'
            ,'197707061996032001'
            ,'196807311997031003'
            ,'196605201993031002'
        ];

        foreach ($listUsername as $username) {
            $user = Petugas::where('username', $username)->first();

            if ($user){
                $userSession = $this->actingAs($user, 'web_petugas');
                $data = $userSession
                        ->json("get","petugas/tte/massal/data", [
                            "start" => 0,
                            "length"=> 1000,
                        ])
                        ->assertJsonStructure([
                            'draw', 'recordsTotal', 'recordsFiltered','data'
                        ]);

                    $userSession
                        ->post("petugas/tte/massal", [
                            "data" => $data->json("data"),
                                "passphrase"=>"#4321qwer*",
                                "retry" => "0"
                        ])
                        ->assertJson([
                            'status' => 'success',
                            'message' => 'Data berhasil disimpan',
                        ]);

            }
        }
    }

    /**
     * Create TTE Massal DKI Jakarta
     *
     * @return void
     */
    public function testPerDki()
    {
        $this->withoutMiddleware();
        $listUsernameKaUnit = [
            '197006041994032005',
            '196403041987031016',
            '196901021993032004',
            '197101291998031001',
            '196304281984032005',
            '197212311998031023',
            '196505131985082001',
            '196603201986031001',
            '196412061987101003',
            '196409241985031007',
            '196901111996032002',
            '197110221998031007',
            '197210151998032005',
            '197611011995111001',
            '197611011995111001',
            '197208191997032003',
            '196203261991092001',
            '196511051993092001',
            '197010261998031004',
            '197406011999031012',
            '197108271990111001',
            '196203281982031004',
            '196407171991112001',
            '196809011993101001',
            '196205121982101001',
            '196403031986092001',
            '196311071991022001',
            '197011131991031006',
            '197603211996021003',
            '197910202006041011',
            '196409241991031001',
            '197312121999031006',
            '196408121993011001',
            '197008081991082001',
            '196410171985031006',
            '196806011995031006',
            '196301031985091001',
            '196202101988111001',
            '197703171998031002',
            '196905021990031002',
            '197404171994031001',
            '197001281998032004',
            '197210021998032004',
            '197211281998031006',
        ];

        foreach ($listUsernameKaUnit as $username) {
            $user = Petugas::where('username', $username)->first();

            if ($user){
                $userSession = $this->actingAs($user, 'web_petugas');
                $data = $userSession
                            ->json("get","petugas/tte/massal/data", [
                                "start" => 0,
                                "length"=> 1000,
                            ])
                            ->assertJsonStructure([
                                'draw', 'recordsTotal', 'recordsFiltered','data'
                            ]);

                $userSession
                            ->post("petugas/tte/massal", [
                                "data" => $data->json("data"),
                                "passphrase"=>"#4321qwer*",
                                "retry" => "0"
                            ])
                            ->assertJson([
                                'status' => 'success',
                                'message' => 'Data berhasil disimpan',
                            ]);
            }
        }
    }
}
