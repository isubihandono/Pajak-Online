<?php

namespace App\Http\Controllers\PPAT\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Auth\Events\Registered;
use App\Mail\RegisteredPPAT;
use Illuminate\Support\Facades\Mail;
use App\Model\PPAT;
use DB;
use File;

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
    protected $redirectTo = '/ppat';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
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
        $data['nik'] = preg_replace("/[^0-9]/", "", $data['ppat-nik']);
        return Validator::make($data, [
            'ppat-nama' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'max:16', 'min:16', 'unique:tbl_m_user_ppat'],
            'npwp' => ['required', 'string', 'max:15', 'min:15', 'unique:tbl_m_user_ppat'],
            'nohp' => ['required', 'string', 'max:255'],
            'alamatemail' => ['required', 'string', 'email', 'max:255', 'unique:tbl_m_user_ppat'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {
        $data['npwp'] = preg_replace("/[^0-9]/", "", $data['npwp']);
        $data['ppat-nik'] = preg_replace("/[^0-9]/", "", $data['ppat-nik']);
        $ppat = [
            // 'USERID' => $this->generateId(),
            'nik' => $data['ppat-nik'],
            'npwp' => $data['npwp'],
            'no_id' => $data['ppat-nik'],
            'no_sk' => $data['no_sk'],
            'alamat_kantor' => $data['alamat_kantor'],
            'wilayah_tugas' => $data['wilayah_tugas'],
            'nama' => $data['ppat-nama'],
            'nama_bpn' => $data['nama_bpn'],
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
            'alamatemail' => $data['alamatemail'],
            'password' => crypt($data['password'], ''),
            'kodeauthemail' => sha1(uniqid(mt_rand(), true))
        ];
        // dd($ppat);
        return PPAT::create($ppat);
    }

    private function generateId()
    {
        $dual = DB::table('DUAL')->select(DB::raw('SEQ_REGISTRASI_PPAT.NEXTVAL AS NEXTID'))->get()[0];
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

        event(new Registered($ppat = $this->create($request->all())));

        Mail::to($request->alamatemail)->send(new RegisteredPPAT($ppat));

        // $this->guard()->login($user);

        // return $this->registered($request, $user)
        //                 ?: redirect($this->redirectPath());

        return redirect('/registered-ppat/'.$request->alamatemail);
    }
}
