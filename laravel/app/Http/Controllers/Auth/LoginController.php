<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\LogLoginUser;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Model\User;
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
    protected $redirectTo = 'wp/home';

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

    public function showLoginForm()
    {
        return view('auth.login2');
    }

    public function username()
    {
        return 'alamatemail';
    }

    protected function attemptLogin(Request $request)
    {
        if (config('app.env') == 'production') {
            $this->validate($request, [
                'g-recaptcha-response' => 'required|captcha',
                'alamatemail' => 'required',
                'password' => 'required',
            ]);
        }
        
        $check = User::where('alamatemail', $request->alamatemail)->whereNotNull('tglaktivasi')->first();

        if ($check) {
            $user = User::where([
                'alamatemail' => $request->alamatemail,
                'password' => crypt($request->password, $check->password),
            ])->first();
            if ($user) {
                $this->guard()->login($user, $request->has('rememberme'));
                if(isset($request->pln)){
                    $request->session()->put('pln', $request->pln);
                }
                LogLoginUser::createLog(auth()->id(), "WP");
                return true;
            }
        }

        return false;
    }
}
