<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Model\User;
use App\Model\PPAT;
use App\Model\Petugas;
use Mail;
use App\Mail\ResetPassword;
use App\Mail\ResetPasswordPPAT;
use App\Mail\ResetPasswordPetugas;
use Swift_SmtpTransport;
use Swift_Mailer;

class ResetPasswordController extends Controller
{
	public function sendResetEmail(Request $request)
	{
		$user = User::where('alamatemail', $request->alamatemail)->first();
		if ($user) {
            // if (!empty(config('services.second_mail.username'))) {
            //     $backup = Mail::getSwiftMailer();
            //     $transport = new Swift_SmtpTransport(config('services.second_mail.host'), config('services.second_mail.port'), config('services.second_mail.encryption'));
            //     $transport->setUsername(config('services.second_mail.username'));
            //     $transport->setPassword(config('services.second_mail.password'));
            //     $mailtrap = new Swift_Mailer($transport);

            //     Mail::setSwiftMailer($mailtrap);
            // }
			$user->resetpasswordauth = sha1(uniqid(mt_rand(), true));
			$user->save();
        	Mail::to($request->alamatemail)->send(new ResetPassword($user));
	        session()->flash('success', 'Link Reset Password sudah dikirim ke alamat email Anda. Silahkan cek email Anda untuk melakukan reset password!');
	        return redirect('password/reset');
		} else {
            session()->flash('error', 'Alamat Email tidak ditemukan.');
			return redirect('password/reset');
		}
	}

	public function passwordReset($id, $auth)
	{
		try {
			$id = utf8_decode(base64_decode($id));
			$auth = utf8_decode(base64_decode($auth));
			$user = User::where('userid', $id)->where('resetpasswordauth', $auth)->first();
			if ($user) {
				return view('auth.passwords.resetbsb', compact('user'));
			} else {
				session()->flash('error', 'Link reset password sudah expired, silakan reset password kembali.');
				return redirect('password/reset');
			}
		} catch (\Throwable $th) {
			session()->flash('error', 'Link reset password salah, silakan reset password kembali.');
			return redirect('password/reset');
		}
	}

	public function resetPassword(Request $request, $id, $auth)
	{
		$id_e = utf8_decode(base64_decode($id));
        $auth_e = utf8_decode(base64_decode($auth));
        $user = User::where('userid', $id_e)->where('resetpasswordauth', $auth_e)->first();
        if ($user) {
	        if ($request->password == $request->password_confirmation) {
				$user->resetpasswordauth = sha1(uniqid(mt_rand(), true));
	        	$user->password = crypt($request->password, '');
	        	$user->tglresetpassword = date('Y-m-d H:i:s');
	        	if ($user->save()) {
		            session()->flash('success', 'Password berhasil di ganti! Silahkan dicoba.');
					return redirect('login');
	        	} else {
		            session()->flash('error', 'Password gagal diganti! Silahkan coba kembali.');
					return redirect('password-reset/$id/$auth');
	        	}
	        } else {
	            session()->flash('error', 'Password tidak sama!');
				return redirect('password-reset/$id/$auth');
	        }
        } else {
            session()->flash('error', 'User tidak ditemukan!');
			return redirect('login');
        }
	}

	// PPAT
	public function sendResetEmailPPAT(Request $request)
	{
		$ppat = PPAT::where('alamatemail', $request->alamatemail)->first();
		if ($ppat) {
			$ppat->resetpasswordauth = sha1(uniqid(mt_rand(), true));
			$ppat->save();
        	Mail::to($request->alamatemail)->send(new ResetPasswordPPAT($ppat));
	        session()->flash('success', 'Link Reset Password sudah dikirim ke alamat email Anda. Silahkan cek email Anda untuk melakukan reset password!');
	        return redirect('ppat/password/reset');
		} else {
            session()->flash('error', 'Alamat Email tidak ditemukan.');
			return redirect('ppat/password/reset');
		}
	}

	public function passwordResetPPAT($id, $auth)
	{
		try {
			$id = utf8_decode(base64_decode($id));
			$auth = utf8_decode(base64_decode($auth));
			$ppat = PPAT::where('userid', $id)->where('resetpasswordauth', $auth)->first();
			if ($ppat) {
				return view('auth.passwords.resetbsbppat', compact('user'));
			} else {
				session()->flash('error', 'Link reset password sudah expired, silakan reset password kembali.');
				return redirect('ppat/password/reset');
			}
		} catch (\Throwable $th) {
			session()->flash('error', 'Link reset password salah, silakan reset password kembali.');
			return redirect('ppat/password/reset');
		}
	}

	public function resetPasswordPPAT(Request $request, $id, $auth)
	{
		$id_e = utf8_decode(base64_decode($id));
        $auth_e = utf8_decode(base64_decode($auth));
        $ppat = PPAT::where('userid', $id_e)->where('resetpasswordauth', $auth_e)->first();
        if ($ppat) {
	        if ($request->password == $request->password_confirmation) {
				$ppat->resetpasswordauth = sha1(uniqid(mt_rand(), true));
	        	$ppat->password = crypt($request->password, '');
	        	$ppat->tglresetpassword = date('Y-m-d H:i:s');
	        	if ($ppat->save()) {
		            session()->flash('success', 'Password berhasil di ganti! Silahkan dicoba.');
					return redirect('login');
	        	} else {
		            session()->flash('error', 'Password gagal diganti! Silahkan coba kembali.');
					return redirect('ppat/password-reset/$id/$auth');
	        	}
	        } else {
	            session()->flash('error', 'Password tidak sama!');
				return redirect('ppat/password-reset/$id/$auth');
	        }
        } else {
            session()->flash('error', 'User tidak ditemukan!');
			return redirect('login');
        }
	}

	// Petugas
	public function sendResetEmailPetugas(Request $request)
	{
		$petugas = Petugas::where('nik', $request->nik)->first();
		if ($petugas) {
            if (empty($petugas->alamatemail)) {
                session()->flash('error', 'Alamat email anda belum di setting, silahkan hubungi bagian PUSDATIN untuk melakukan update email anda.');
                return redirect('petugas/password/reset');
            }else if ($petugas->alamatemail !== $request->alamatemail){
                session()->flash('error', 'Alamat email yang anda masukan tidak sesuai');
                return redirect('petugas/password/reset');
            }else{
                // if (!empty(config('services.second_mail.username'))) {
                //     $backup = Mail::getSwiftMailer();
                //     $transport = new Swift_SmtpTransport(config('services.second_mail.host'), config('services.second_mail.port'), config('services.second_mail.encryption'));
                //     $transport->setUsername(config('services.second_mail.username'));
                //     $transport->setPassword(config('services.second_mail.password'));
                //     $mailtrap = new Swift_Mailer($transport);

                //     Mail::setSwiftMailer($mailtrap);
                // }
                $petugas->resetpasswordauth = sha1(uniqid(mt_rand(), true));
                $petugas->save();
                Mail::to($request->alamatemail)->send(new ResetPasswordPetugas($petugas));
                // Mail::mailer('smtp2')->to($request->alamatemail)->send(new ResetPasswordPetugas($petugas));
                session()->flash('success', 'Link Reset Password sudah dikirim ke alamat email Anda. Silahkan cek email Anda untuk melakukan reset password!');

                if (!empty($backup))
                    Mail::setSwiftMailer($backup);
                return redirect('petugas/password/reset');
            }

		} else {
            session()->flash('error', 'NIK tidak ditemukan.');
			return redirect('petugas/password/reset');
		}
	}

	public function passwordResetPetugas($id, $auth)
	{
		try {
			$id = utf8_decode(base64_decode($id));
			$auth = utf8_decode(base64_decode($auth));
			$petugas = Petugas::where('userid', $id)->where('resetpasswordauth', $auth)->first();
			if ($petugas) {
				return view('auth.passwords.resetbsbpetugas', compact('user'));
			} else {
				session()->flash('error', 'Link reset password sudah expired, silakan reset password kembali.');
				return redirect('petugas/password/reset');
			}
		} catch (\Throwable $th) {
			session()->flash('error', 'Link reset password salah, silakan reset password kembali.');
			return redirect('petugas/password/reset');
		}
	}

	public function resetPasswordPetugas(Request $request, $id, $auth)
	{
		$id_e = utf8_decode(base64_decode($id));
        $auth_e = utf8_decode(base64_decode($auth));
        $petugas = Petugas::where('userid', $id_e)->where('resetpasswordauth', $auth_e)->first();
        if ($petugas) {
	        if ($request->password == $request->password_confirmation) {
				$petugas->resetpasswordauth = sha1(uniqid(mt_rand(), true));
	        	$petugas->password = crypt($request->password, '');
	        	if ($petugas->save()) {
		            session()->flash('success', 'Password berhasil di ganti! Silahkan dicoba.');
					return redirect('petugas/login');
	        	} else {
		            session()->flash('error', 'Password gagal diganti! Silahkan coba kembali.');
					return redirect('petugas/password-reset/$id/$auth');
	        	}
	        } else {
	            session()->flash('error', 'Password tidak sama!');
				return redirect('petugas/password-reset/$id/$auth');
	        }
        } else {
            session()->flash('error', 'User tidak ditemukan!');
			return redirect('petugas/login');
        }
	}
}
