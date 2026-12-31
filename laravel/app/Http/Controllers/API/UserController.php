<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use Tymon\JWTAuth\Exceptions\JWTException;
use App\Mail\ResetPassword;
use App\Model\User;
use Illuminate\Auth\Events\Registered;
use App\Mail\RegisteredUser;
use App\Http\Controllers\API\Auth\ApiRegister;
use App\Http\Controllers\API\Auth\ApiCheck;
use App\Model\Register;
use Exception;

class UserController extends Controller
{

    use ApiRegister, ApiCheck;

    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login', 'refresh', 'forgetPassword', 'nik', 'register', 'resendemail']]);
    }

    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function login()
    {
        $credentials = request(['alamatemail', 'password']);

        try {
            // try login
            if (!$token = auth('api')->attempt($credentials)) {
                $user = User::where('alamatemail', $credentials['alamatemail'])->count();
                if ($user == 0) {
                    $res = Register::where('alamatemail', $credentials['alamatemail'])->whereNull('tglaktivasi')->orderBy('registrasiid', 'desc')->first();
                    if ($res)
                        return response()->json([
                            'status' => 1,
                            'message' => "User belum diaktivasi",
                        ], 200);
                }

                return response()->json(['status' => false, 'message' => 'Alamat email atau password salah, user tidak ditemukan'], 200);
            }
        } catch (JWTException $error) {
            return response()->json(['status' => false, 'message' => 'Alamat email atau password salah, user tidak ditemukan'], 200);
        }

        return $this->respondWithToken($token);
    }

    /**
     * Resend email activation
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function resendemail(Request $request)
    {
        $register = Register::where('alamatemail', $request->alamatemail)->whereNull('tglaktivasi')->orderBy('registrasiid', 'desc')->first();

        $response = ['status' => false, 'message' => 'User email tidak ditemukan'];
        try {
            if ($register) {
                Mail::to($request->alamatemail)->send(new RegisteredUser($register));
                $response = ['status' => true, 'message' => 'Email Aktivasi berhasil dikirim'];
            }
        } catch (Exception $error) {
            $response = ['status' => false, 'message' => 'Email Aktivasi gagal dikirim'];
        }

        return response()->json($response, 200);
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me()
    {
        $authUser = auth('api')->user();

        return response()->json([
            'id' => $authUser->userid,
            'nama' => $authUser->nama,
            'alamatemail' => $authUser->alamatemail,
            'nik' => $authUser->nik_npwp_nokehakiman,
            'alamat' => $authUser->alamat,
            'kota' => $authUser->kabkot,
            'kecamatan' => $authUser->kecamatan,
            'kelurahan' => $authUser->kelurahan,
            'telp' => $authUser->telp,
        ]);
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        $validator = $this->registerValidator($request->all());
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->messages()
            ], 200);
        }

        event(new Registered($register = $this->registerUser($request->all())));

        Mail::to($request->alamatemail)->send(new RegisteredUser($register));

        return response()->json(["status" =>  true, "message" => "Registrasi Berhasil"]);
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth('api')->logout();

        return response()->json(['status' => true]);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        try {
            if (!$token = auth('api')->refresh()) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
        } catch (JWTException $error) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $this->respondWithToken($token);
    }


    /**
     * Send Reset Email.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function forgetPassword(Request $request)
    {
        $user = User::where('alamatemail', $request->alamatemail)->first();
        $result = [];
        if ($user) {
            $user->resetpasswordauth = sha1(uniqid(mt_rand(), true));
            $user->save();
            Mail::to($request->alamatemail)->send(new ResetPassword($user));
            $result["status"] = true;
        } else {
            $result["status"] = false;
            return response()->json($result, 401);
        }

        return response()->json($result);
    }

    /** Get NIK Information */
    public function nik(Request $request)
    {
        $registeredid = User::where('nik_npwp_nokehakiman', $request->id)->first();
        $data = [
            "status" => false
        ];
        if ($request->type == 'nik') {
            if ($registeredid) {
                $data['message'] = 'Nomor Induk Kependudukan (NIK) sudah terdaftar. Masukkan Nomor Induk Kependudukan (NIK) lainnya!';
            } else {
                $data = $this->checkNIK($request->id);
            }
        } else {
            if ($registeredid) {
                $data['message'] = 'Nomor Pokok Wajib Pajak (NPWP) sudah terdaftar. Masukkan Nomor Pokok Wajib Pajak (NPWP) lainnya!';
            } else {
                $data = $this->checkNPWP($request->id);
                if ($data['status']) {
                    if($data['jeniswp'] == 'BADAN' || $data['jeniswp'] == 'BENDAHARAWAN'){
                        $jeniswp = 2;
                    }else{
                        $jeniswp = 1;
                    }
                    //$jeniswp = $data['jeniswp'] == 'BADAN' ? 2 : 1;
                    if (isset($data["data"]['jeniswp']) && $request->jeniswp != $jeniswp) {
                        $data['status'] = false;
                        $data['message'] = 'NPWP yang anda masukkan tidak sesuai dengan jenis wajib pajak yang anda pilih.';
                    }
                }
            }
        }

        return response()->json($data);
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60
        ]);
    }
}
