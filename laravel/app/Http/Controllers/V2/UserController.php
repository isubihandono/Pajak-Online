<?php

namespace App\Http\Controllers\V2;

class UserController extends APIController
{

    public function __construct()
    {
        $this->middleware('auth:oauth');
    }

    private function _generateAlamatUser($user){
        return "$user->alamat, $user->kelurahan, $user->kecamatan. RT $user->rt / RW  $user->rw Kode Pos $user->kdpos";
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getMe()
    {
        $authUser = auth('oauth')->user();

        return $this->response([
            "status" => true,
            "data" => [
                'jeniswp' => jeniswp($authUser->jeniswp),
                'alamat' => $this->_generateAlamatUser($authUser),
                'nohp' => $authUser->nohp,
                'npwp' => $authUser->npwp,
                'noktp' => $authUser->jeniswp == '1' ? $authUser->nik_npwp_nokehakiman : '-'
            ]
        ]);
    }
}
