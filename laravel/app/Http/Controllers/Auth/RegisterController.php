<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Auth\Events\Registered;
use App\Mail\RegisteredUser;
use App\Model\PPAT;
use Illuminate\Support\Facades\Mail;
use App\Model\Register;
use App\Model\User;
use DB;
use File;
use Swift_SmtpTransport;
use Swift_Mailer;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showRegistrationForm()
    {
        return view('auth.register2');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        $data['npwp'] = preg_replace("/[^0-9]/", "", $data['npwp']);
        $rules = [
            'nama' => ['required', 'string', 'max:255'],
            'nohp' => ['required', 'string', 'max:255'],
            'alamatemail' => ['required', 'string', 'email', 'max:255', 'unique:tbl_m_user'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'g-recaptcha-response' => ['required','captcha'],
        ];
        if($data['jeniswp'] != 1){
            $rules['npwp'] = ['required', 'string', 'max:15', 'min:15', 'unique:tbl_m_user,nik_npwp_nokehakiman'];
        }
        if (isset($data['nik'])) {
            $data['nik'] = preg_replace("/[^0-9]/", "", $data['nik']);
            $rules['nik'] = ['required', 'string', 'max:16', 'min:16', 'unique:tbl_m_user,nik_npwp_nokehakiman'];
        }
        return Validator::make($data, $rules);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {

        if (isset($data['npwp'])) {
            $data['npwp'] = preg_replace("/[^0-9]/", "", $data['npwp']);
        }
        if (isset($data['nik'])) {
            $data['nik'] = preg_replace("/[^0-9]/", "", $data['nik']);
        }
        return Register::create([
            'registrasiid' => $this->generateId(),
            'jeniswp' => $data['jeniswp'],
            'nama' => $data['nama'],
            'nik_npwp_nokehakiman' => $data['jeniswp'] == 1 ? $data['nik'] : $data['npwp'],
            'npwp' => $data['npwp'],
            'alamat' => $data['alamat'],
            'provinsi' => $data['provinsi'],
            'kabkot' => $data['kabkot'],
            'kecamatan' => $data['kecamatan'],
            'kelurahan' => $data['kelurahan'],
            'rt' => $data['rt'],
            'rw' => $data['rw'],
            'kdpos' => $data['kdpos'],
            'telp' => $data['telp'],
            'nohp' => $data['nohp'],
            'itemverifikasi1' => $data['npwp'],
            'itemverifikasi2' => $data['nama'],
            'alamatemail' => $data['alamatemail'],
            'password' => crypt($data['password'], ''),
            'kodeauthemail' => sha1(uniqid(mt_rand(), true)),
            'status' => 4,
            'kantorid' => 0,
        ]);
    }

    private function generateId()
    {
        $dual = DB::table('DUAL')->select(DB::raw('SEQ_REGISTRASI.NEXTVAL AS NEXTID'))->get()[0];
        return $dual->nextid;
    }

    /**
     * Handle a registration request for the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request)
    {
        $request->merge(['alamatemail' => strtolower($request->alamatemail)]);

        $this->validator($request->all())->validate();
        event(new Registered($register = $this->create($request->all())));

        // if (!empty(config('services.second_mail.username'))) {
        //     $transport = new Swift_SmtpTransport(config('services.second_mail.host'), config('services.second_mail.port'), config('services.second_mail.encryption'));
        //     $transport->setUsername(config('services.second_mail.username'));
        //     $transport->setPassword(config('services.second_mail.password'));
        //     $mailtrap = new Swift_Mailer($transport);

        //     Mail::setSwiftMailer($mailtrap);
        // }

        Mail::to($request->alamatemail)->send(new RegisteredUser($register));


        //old email setting
        //Mail::to($request->alamatemail)->send(new RegisteredUser($register));
        //end

        // $this->guard()->login($user);

        // return $this->registered($request, $user)
        //                 ?: redirect($this->redirectPath());

        return redirect('/registered-user/'.$request->alamatemail);
    }

    public function activation_form()
    {
        $type = request()->type ? request()->type : 'wp';

        return view('auth.activation', compact('type'));
    }

    public function activation(Request $request)
    {
        if (config('app.env') == 'production') {
            $this->validate($request, [
                'g-recaptcha-response' => 'required|captcha',
            ]);
        }

        $route = 'activate-ppat';
        $data = PPAT::where('nik', $request->niknpwp)->where('alamatemail', $request->alamat_email)->whereNull('tglaktivasi');
        $checkExisting = PPAT::where('nik', $request->niknpwp)->where('alamatemail', $request->alamat_email)->whereNotNull('tglaktivasi');

        if($request->type == 'wp') {
            $route = 'activate-user';
            $data = Register::where('nik_npwp_nokehakiman', $request->niknpwp)
                ->where('alamatemail', $request->alamat_email);
            $checkExisting = User::where('alamatemail', $request->alamat_email)->where('nik_npwp_nokehakiman', $request->niknpwp);
        }

        if($checkExisting->first()) {
            return redirect()->back()->withErrors(["Akun anda sudah aktif, silakan login dengan akun yang sudah ada."]);
        }

        $data = $data->first();

        if($data && Hash::check($request->password, $data->password)) {
            $id = $request->type == "wp" ? utf8_encode(base64_encode($data->registrasiid)):utf8_encode(base64_encode($data->userid));
            $authcode = utf8_encode(base64_encode($data->kodeauthemail));

            return redirect()->route($route, [$id, $authcode]);
        }

        return redirect()->back()->withErrors(["Tidak dapat menemukan akun yang anda daftarkan, silakan perbaiki isian anda atau lakukan registrasi ulang."]);
    }
}
