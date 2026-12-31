<?php

namespace App\Http\Controllers\Petugas\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\LogLoginUser;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use App\Model\Petugas;
use DB;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/petugas/profil';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('guest:web_petugas')->except('logout');
        $this->middleware('guest:web_ppat')->except('logout');
    }

    function gotoSSO(){
        return redirect('https://coretax.jakarta.go.id');
    }

    public function showLoginForm()
    {
        // if(config('app.env') !== 'local') return $this->gotoSSO();
        return view('auth.login_petugas2');
    }

    public function privacy()
    {
        return view('auth.privacy');
    }

    public function username()
    {
        return 'username';
    }

    protected function attemptLogin(Request $request)
    {
        // if (config('app.env') == 'production') {
        //     $this->validate($request, [
        //         'g-recaptcha-response' => 'required|captcha',
        //     ]);
        // }

        $check = Petugas::where('username', $request->username)->first();
        if ($check) {

            //dd($request->username);

            $user = Petugas::where([
                'username' => $request->username,
                'password' => crypt($request->password, $check->password),
            ])->first();

            //dd($user);

            if ($user) {
                $this->guard()->login($user, $request->has('remember'));
                LogLoginUser::createLog($user->userid, "PETUGAS");
                return true;
            }
        }

        return false;
    }

    public function logout(Request $request)
    {
        $this->guard()->logout();
        $request->session()->invalidate();
        return $this->gotoSSO();
        //return redirect()->route('petugas.login');
    }

    protected function guard()
    {
        return Auth::guard('web_petugas');
    }
}
