<?php

namespace App\Http\Controllers;

use App\Events\RealTimeMessage;
use App\Helpers\HCPHelper;
use Illuminate\Http\Request;
use DB;
use File;
use App\Model\Petugas;
use App\Model\LogLoginUser;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Auth;

class SsoController extends Controller
{
    public function index(Request $request)
    {

        Session::put('state', $state = Str::random(40));

        $query = http_build_query([
            'client_id' => config('services.sso_server.client_id'),
            'redirect_uri' => config('app.url').'/sso/callback',
            'response_type' => 'code',
            'scope' => 'get-user-info',
            'state' => $state,
        ]);

        $token = Session::put('sso_token', null);

        if ($token !== null){
            $nipPengguna = $this->getDataPengguna($token);
            if ($nipPengguna){
                if ($result = $this->authenticateUser($nipPengguna)){
                    return $result;
                }
            }
        }
        return redirect(config('services.sso_server.url').'/oauth/authorize?'.$query);

    }

    public function callback(Request $request)
    {
        try {
            $state = Session::pull('state');

            $error  = $request->get('error', null);
            if ($error && $error === "access_denied"){
                return redirect(url(config('services.sso_server.url').'/sso/callback?error='.$error));
            }

            // return json_encode($state);


            // throw_unless(
            //     strlen($state) > 0 && $state === $request->state,
            //     InvalidArgumentException::class
            // );

            $http = new Client;

            $response = $http->post(config('services.sso_server.url').'/oauth/token', [
                'form_params' => [
                    'grant_type' => 'authorization_code',
                    'client_id' => config('services.sso_server.client_id'),
                    'client_secret' => config('services.sso_server.client_secret'),
                    'redirect_uri' => config('app.url').'/sso/callback',
                    'code' => $request->code,
                ]
            ]);

            $dataToken = json_decode((string) $response->getBody(), true);
            // dd($dataToken);
            if (empty($dataToken)) {
                return redirect(url(config('services.sso_server.url').'/sso/callback?error=access_denied'));
            }

            $token = $dataToken['access_token'];

            session([
                'is_sso' => true,
                'sso_token' => $token,
            ]);

            $nipPengguna = $this->getDataPengguna($token);

            if ($nipPengguna){
            if ($result = $this->authenticateUser($nipPengguna)){

                return $result;
            }
            }

            return redirect(url(config('services.sso_server.url').'/sso/callback?error=user_notfound'));
        } catch (\Exception $e) {
            return json_encode($e->getMessage());
        }

    }

    public function getDataPengguna($token){
        try {
            $http = new Client;

            $response = $http->get(config('services.sso_server.url').'/api/v1/me', [
                'headers' => [
                    'Authorization' => "Bearer $token"
                ],
                'verify' => false
            ]);

            $dataPengguna = json_decode((string) $response->getBody(), true);

            if (isset($dataPengguna['data']['nip_pegawai'])) {
                return $dataPengguna['data']['nip_pegawai'];
            }

            return false;
        }catch (\Exception $e) {
            return json_encode($e->getMessage());
        }
    }

    public function authenticateUser($nipPengguna){
        // $user = $this->employeeRepository->findByUsername($nipPengguna);
        $user = Petugas::where('username', $nipPengguna)->first();

        if ($user){
            Auth::guard('web_petugas')->login($user);
            LogLoginUser::createLog($user->userid, "PETUGAS");
            return redirect('/petugas');
        }

        return false;
    }

}
