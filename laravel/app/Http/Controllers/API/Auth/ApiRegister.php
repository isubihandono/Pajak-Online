<?php

namespace App\Http\Controllers\API\Auth;

use Illuminate\Support\Facades\Validator;
use App\Model\Register;
use DB;

trait ApiRegister
{
    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function registerValidator(array $data)
    {
        $rules = [
            'nama' => ['required', 'string', 'max:255'],
            'npwp' => ['required', 'string', 'max:15', 'min:15', 'unique:tbl_m_user,nik_npwp_nokehakiman'],
            'nohp' => ['required', 'string', 'max:255'],
            'alamatemail' => ['required', 'string', 'email', 'max:255', 'unique:tbl_m_user'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ];
        if (isset($data['nik'])) {
            $data['nik'] = preg_replace("/[^0-9]/", "", $data['nik']);
            $rules['nik'] = ['required', 'string', 'max:16', 'min:16', 'unique:tbl_m_user,nik_npwp_nokehakiman'];
        }
        if (isset($data['npwp'])) {
            $data['npwp'] = preg_replace("/[^0-9]/", "", $data['npwp']);
        }
        return Validator::make($data, $rules);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function registerUser(array $data)
    {
        $data['npwp'] = preg_replace("/[^0-9]/", "", $data['npwp']);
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
            'rt' => isset($data['rt']) ? $data['rt'] : '',
            'rw' => isset($data['rw']) ? $data['rw'] : '',
            'kdpos' => isset($data['kdpos']) ? $data['kdpost'] : '',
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
}
