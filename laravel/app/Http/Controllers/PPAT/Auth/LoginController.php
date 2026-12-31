<?php

namespace App\Http\Controllers\PPAT\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\LogLoginUser;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use App\Model\PPAT;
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
    protected $redirectTo = '/ppat';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('auth.loginbsb');
    }

    public function username()
    {
        return 'alamatemail_ppat';
    }

    protected function attemptLogin(Request $request)
    {
        if (config('app.env') == 'production') {
            $this->validate($request, [
                'g-recaptcha-response' => 'required|captcha',
            ]);
        }
        
        $check = PPAT::where('alamatemail', $request->alamatemail_ppat)->whereNotNull('tglaktivasi')
            ->where(function($query) {
                $query->whereNull('aktif');
                $query->orWhere('aktif', 1);
            })
            ->first();

        if ($check) {
            $user = PPAT::where([
                'alamatemail' => $request->alamatemail_ppat,
                'password' => crypt($request->password, $check->password),
            ])
            // ->addSelect(DB::raw("'PPAT' as STATUS_WP"))
            ->first();

            if ($user) {
                $this->guard()->login($user, $request->has('rememberme_ppat'));
                LogLoginUser::createLog($user->userid, "PPAT");
                return true;
            }
        }

        return false;
    }

    protected function guard()
    {
        return Auth::guard('web_ppat');
    }
}
