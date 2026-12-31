<?php

use Illuminate\Http\Request;
use App\Helpers\EspptGenerator;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', 'FrontController@index')->middleware('guest');
Route::get('/faq', 'FrontController@faq');
Route::post('/faq', 'FrontController@search');
Route::get('/faq/{id}', 'FrontController@show_faq');
Route::get('/ref-faq', 'FrontController@refFaq');
Route::get('/ref-faq/{id}', 'FrontController@show_ref');

Route::get('/sso', 'SsoController@index')->middleware('guest');
Route::get('/sso/callback', 'SsoController@callback')->middleware('guest');

Route::get('/home', function () {
    return redirect('wp/home');
});
Route::get('generate_sppt_wp', function(){
    new EspptGenerator('317202000400702550', '2001', '1', true, null, null);
         return 'test';
});
// LOGIN REDESIGN
Route::get('/login2', function () {
    return view('auth.login2');
});

// LANDING
Route::get('/landing/bphtb', function () {
    return view('landing.bphtb');
});

//input esppt
Route::get('/esppt/input', function () {
    return view('auth.ines');
});


Route::get('/test_capcay', 'Auth\LoginController@showLoginForm');

Auth::routes();

Route::get('/imagespelayanan/{jeniswp}/{folder}/{nopel}/{filename}', 'FrontController@get_images_pelayanan');
Route::get('/cetak_sk_pelayananumum', 'FrontController@cetak_sk_pelayananumum');
Route::post('/read-messages', 'FrontController@read_messages');

Route::get('/images/{jeniswp}/{folder}/{filename}', 'FrontController@get_images');
Route::get('/get_file', 'FrontController@get_file')->name('get_file');


#==================================ESPPT===============================================#
Route::get('/esppt', 'WP\EspptController@index');
Route::get('/esppt/input', function () {
    return view('auth.ines');
});
Route::post('/input_esppt', 'WP\EspptController@input');
Route::get('/esppt/cetak/{id_kirim_sppt}', 'WP\EspptController@cetak_sppt_pbb');
Route::get('/esppt/download_information/{nop_thnpajak}', 'WP\EspptController@download_information');
Route::get('/esppt/download_esppt/{nop_thnpajak}', 'WP\EspptController@download_esppt');
Route::get('/esppt/download_esppt/pbb/{nop_thnpajak}', 'WP\EspptController@download_esppt_pbb');
Route::get('/esppt/download_esppt_salinan/{nop_thnpajak}', 'WP\EspptController@download_esppt_salinan');
Route::get('/esppt/downloadhcp/{file}', 'WP\EspptController@getFile');
Route::get('/esppt/salinan/downloadhcp/{file}', 'WP\EspptController@getFileSalinan');
Route::get('/esppt/salinan/downloadhcp_direct/{file}', 'WP\EspptController@getFileSalinanDirect');

//SALINAN ESPPT
Route::get('/esppt/download_salinan_esppt/{data}', 'WP\SalinanEspptController@download_salinan_esppt');
Route::get('/esppt/informasi_sppt', function () {
    return view('landing.cek_tunggakan');
});
Route::get('/test_blanko', 'WP\EspptController@test_blanko');


Route::get('/esppt/cetakTunggakan/{nop}', 'WP\EspptController@cetakTunggakan');
Route::get('/esppt/invoice', 'WP\InvoiceController@invoice');
Route::post('/esppt/invoice/getinvoice', 'WP\InvoiceController@get_invoice');
Route::post('/esppt/invoice/getriwayat', 'WP\InvoiceController@get_riwayat');
Route::post('/esppt/invoice/detail_riwayat', 'WP\InvoiceController@detail_riwayat');
Route::post('/esppt/invoice/pembayaran_setoran_masa', 'WP\InvoiceController@pembayaran_setoran_masa');
Route::post('/esppt/invoice-virtual-account', 'WP\InvoiceController@create_va');
Route::get('/wp/invoice', 'WP\InvoiceController@invoice');
Route::get('/esppt/invoice/cetak/{kodebayar}', 'WP\InvoiceController@cetak');
Route::post('/esppt/getinvoice', 'WP\InvoiceController@get_invoice');
Route::post('/invoice/pbbkb/pembayaran_setoran_masa', 'WP\InvoiceController@pembayaran_setoran_pbbkb');
Route::post('/invoice/pbbkb/simpan_setoran_pbbkb', 'WP\InvoiceController@simpan_setoran_pbbkb');
Route::post('/invoice/simpan_setoran_masa', 'WP\InvoiceController@simpan_setoran_masa');
Route::get('/esppt/tunggakan', 'WP\EspptController@tunggakan');
Route::get('/get/sppt/{nop}/{thn_pajak_sppt}', 'WP\EspptController@sppt_pbb');
Route::post('/esppt/cekTunggakan', 'WP\EspptController@cekTunggakan');
Route::get('/esppt/get_sppt_detail/{nop}/{thn_pajak}', 'WP\EspptController@get_detail_sppt');
Route::get('/esppt/get_qris_pembayaran/{nop_thn_pajak}', 'WP\EspptController@get_qris_pembayaran');
Route::get('refresh_captcha', 'WP\EspptController@refreshCaptcha')->name('refresh_captcha');

#=======================================#
#===================================END ESPPT==========================================#

// Registrasi & Aktivasi
Route::get('/checkNIK', 'FrontController@checkNIK');
Route::post('/checkNIKV2', 'FrontController@checkNIKV2');
Route::post('/checkNPWPV2', 'FrontController@checkNPWPV2');
Route::post('/checkData', 'FrontController@checkData');
Route::post('/checkDataPerorangan', 'FrontController@checkDataPerorangan');
Route::post('/checkEmail', 'FrontController@checkEmail');
Route::post('/checkPPAT', 'FrontController@checkPPAT');
Route::get('/registered-user/{email}', 'FrontController@registered');
Route::get('/registered-ppat/{email}', 'FrontController@registered_ppat');
Route::get('/activation', 'Auth\RegisterController@activation_form')->name('activation');
Route::post('/activation', 'Auth\RegisterController@activation');
Route::get('/activate-user/{id}/{auth}', 'FrontController@activate')->name('activate-user');
Route::get('/activate-ppat/{id}/{auth}', 'FrontController@activate_ppat')->name('activate-ppat');
Route::post('/checkDataEncrypt', 'FrontController@checkDataEncrypt');

// ResetPassword
Route::post('/sendresetemail', 'ResetPasswordController@sendResetEmail');
Route::get('/password-reset/{id}/{auth}', 'ResetPasswordController@passwordReset');
Route::post('/password-reset/{id}/{auth}', 'ResetPasswordController@resetPassword');

// --PPAT
Route::get('ppat/password/reset', function() {
    return view('auth.passwords.emailbsbppat');
});
Route::post('ppat/sendresetemail', 'ResetPasswordController@sendResetEmailPPAT');
Route::get('ppat/password-reset/{id}/{auth}', 'ResetPasswordController@passwordResetPPAT');
Route::post('ppat/password-reset/{id}/{auth}', 'ResetPasswordController@resetPasswordPPAT');
// --Petugas
Route::get('petugas/password/reset', function() {
    return view('auth.passwords.emailbsbpetugas');
});
Route::post('petugas/sendresetemail', 'ResetPasswordController@sendResetEmailPetugas');
Route::get('petugas/password-reset/{id}/{auth}', 'ResetPasswordController@passwordResetPetugas');
Route::post('petugas/password-reset/{id}/{auth}', 'ResetPasswordController@resetPasswordPetugas');

// Reff Petugas
Route::get('/ref/pelayanan', function(Request $request)
{
    // echo $request->jenispajakid;
    return jenispelayanan($request->jenispajakid);
});

// DT Empty
Route::post('get_dtempty', function() {
    $json_data = array(
        "draw" => 0,
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => [],
    );
    echo json_encode($json_data);
});

//Download Petunjuk Registrasi
Route::get('/petunjuk_registrasi', 'FrontController@unduh_petunjuk_registrasi');

Route::post('get_kecamatan', function(Request $request)
{
    $kecamatans = list_kecamatan($request->kd_dati2);
    $list_kecamatan = '<option value="">--Pilih Kecamatan--</option>';
    foreach ($kecamatans as $kd_kecamatan => $nm_kecamatan) {
        $list_kecamatan .= '<option value="'.$kd_kecamatan.'">'.$nm_kecamatan.'</option>';
    }
    return $list_kecamatan;
});

Route::post('get_kelurahan', function(Request $request)
{
    $kelurahans = list_kelurahan($request->kd_dati2, $request->kd_kecamatan);
    $list_kelurahan = '<option value="">--Pilih kelurahan--</option>';
    foreach ($kelurahans as $kd_kelurahan => $nm_kelurahan) {
        $list_kelurahan .= '<option value="'.$kd_kelurahan.'">'.$nm_kelurahan.'</option>';
    }
    return $list_kelurahan;
});

Route::post('pick_kota', function(Request $request)
{
    $kota = pick_kota($request->kd_dati2);
    $list_kota = '<option value="">--Pilih Kabupaten/Kota--</option>';
    foreach ($kota as $kd_dati2 => $nm_dati2) {
        $list_kota .= '<option value="'.$kd_dati2.'" selected>'.$nm_dati2.'</option>';
    }
    return $list_kota;
});

Route::post('pick_kecamatan', function(Request $request)
{
    $kecamatans = pick_kecamatan($request->kd_dati2, $request->kcid);
    $list_kecamatan = '<option value="">--Pilih Kecamatan--</option>';
    foreach ($kecamatans as $kd_kecamatan => $nm_kecamatan) {
        $list_kecamatan .= '<option value="'.$kd_kecamatan.'" selected>'.$nm_kecamatan.'</option>';
    }
    return $list_kecamatan;
});

Route::post('pick_kelurahan', function(Request $request)
{
    $kelurahans = pick_kelurahan($request->kd_dati2, $request->kcid, $request->klid);
    $list_kelurahan = '<option value="">--Pilih kelurahan--</option>';
    foreach ($kelurahans as $kd_kelurahan => $nm_kelurahan) {
        $list_kelurahan .= '<option value="'.$kd_kelurahan.'" selected>'.$nm_kelurahan.'</option>';
    }
    return $list_kelurahan;
});
Route::post('get_dati2_coretax', function(Request $request)
{
    $kotas = pick_kota_coretax($request->kd_propinsi);
    $list_kota = '<option value="">--Pilih Kabupaten/Kota--</option>';
    foreach ($kotas as $kd_dati2 => $nm_dati2) {
        $list_kota .= '<option value="'.$kd_dati2.'">'.$nm_dati2.'</option>';
    }
    return $list_kota;
});

Route::post('get_kecamatan_coretax', function(Request $request)
{
    $kecamatans = pick_kecamatan_coretax($request->kd_propinsi,$request->kd_dati2);
    $list_kecamatan = '<option value="">--Pilih Kecamatan--</option>';
    foreach ($kecamatans as $kd_kecamatan => $nm_kecamatan) {
        $list_kecamatan .= '<option value="'.$kd_kecamatan.'">'.$nm_kecamatan.'</option>';
    }
    return $list_kecamatan;
});

Route::post('get_kelurahan_coretax', function(Request $request)
{
    $kelurahans = pick_kelurahan_coretax($request->kd_propinsi, $request->kd_dati2, $request->kd_kecamatan);
    $list_kelurahan = '<option value="">--Pilih kelurahan--</option>';
    foreach ($kelurahans as $kd_kelurahan => $nm_kelurahan) {
        $list_kelurahan .= '<option value="'.$kd_kelurahan.'">'.$nm_kelurahan.'</option>';
    }
    return $list_kelurahan;
});

Route::get('/checkDataPenjual', 'FrontController@checkDataPenjual');
Route::post('/checkNIKPerorangan', 'FrontController@checkNIKPerorangan');
Route::post('/update_subjek', 'FrontController@update_subjek');
Route::get('/objekpajak', 'FrontController@objekpajak');

Route::get('/ws/testing', 'FrontController@testing_ws')->name('ws.testing');
Route::get('/popup/active', 'FrontController@popup_active')->name('popup.active');

Route::get('/get_file_hcp/{filename}', 'FrontController@get_file_hcp')->name('get_file_hcp_new');

Route::get('/reklame/informasi_qr/{no_nopd}', 'FrontController@detailReklame')->name('reklame.information.detail');

Route::post('get_kota', function(Request $request)
{
    $kota = list_kota();
    $list_kota = '<option value="">--Pilih Kabupaten/Kota--</option>';
    foreach ($kota as $kd_dati2 => $nm_dati2) {
        $list_kota .= '<option value="'.$kd_dati2.'" selected>'.$nm_dati2.'</option>';
    }
    return $list_kota;
});

Route::get('reklame/monitoring/progress', 'FrontController@monitoringReklameProgress');
Route::post('reklame/monitoring/progress/data', 'FrontController@dataMonitoringReklameProgress');
Route::post('reklame/monitoring/uppd/data', 'FrontController@dataMonitoringReklamePerUppd');
Route::get('reklame/monitoring/status/data', 'FrontController@dataMonitoringReklameStatus');
Route::get('reklame/monitoring/stats/data', 'FrontController@dataMonitoringReklameStats');


Route::get('dokumen/download/{filename}', 'FrontController@checkDocumentFromHCP');

Route::get('dokumen/pna/download/{filename}', 'FrontController@get_pna_docs');

Route::get('check-string', function(Request $request)
{
    $text = 'EDokumen_Bapenda_012307120802040126_2/PBK/REK/2023 130723080625().pdf';
    $list_kota = preg_replace('/[\s\/]+/', '_', $text);

    return $list_kota;
});


Route::post('get_mst_kota', function(Request $request)
{
    $kota = list_mst_kota();
    $list_kota = '<option value="">--Pilih Kabupaten/Kota--</option>';
    foreach ($kota as $kd_dati2 => $nm_dati2) {
        $list_kota .= '<option value="'.$kd_dati2.'" selected>'.$nm_dati2.'</option>';
    }
    return $list_kota;
});

Route::post('get_mst_kecamatan', function(Request $request)
{
    $kecamatans = list_mst_kecamatan($request->kd_dati2);
    $list_kecamatan = '<option value="">--Pilih Kecamatan--</option>';
    foreach ($kecamatans as $kd_kecamatan => $nm_kecamatan) {
        $list_kecamatan .= '<option value="'.$kd_kecamatan.'">'.$nm_kecamatan.'</option>';
    }
    return $list_kecamatan;
});

Route::post('get_mst_kelurahan', function(Request $request)
{
    $kelurahans = list_mst_kelurahan($request->kd_dati2, $request->kd_kecamatan);
    $list_kelurahan = '<option value="">--Pilih kelurahan--</option>';
    foreach ($kelurahans as $kd_kelurahan => $nm_kelurahan) {
        $list_kelurahan .= '<option value="'.$kd_kelurahan.'">'.$nm_kelurahan.'</option>';
    }
    return $list_kelurahan;
});


Route::post('pick_mst_kota', function(Request $request)
{
    $kota = pick_mst_kota($request->kd_dati2);
    $list_kota = '<option value="">--Pilih Kabupaten/Kota--</option>';
    foreach ($kota as $kd_dati2 => $nm_dati2) {
        $list_kota .= '<option value="'.$kd_dati2.'" selected>'.$nm_dati2.'</option>';
    }
    return $list_kota;
});

Route::post('pick_mst_kecamatan', function(Request $request)
{
    $kecamatans = pick_mst_kecamatan($request->kd_dati2, $request->kcid);
    $list_kecamatan = '<option value="">--Pilih Kecamatan--</option>';
    foreach ($kecamatans as $kd_kecamatan => $nm_kecamatan) {
        $list_kecamatan .= '<option value="'.$kd_kecamatan.'" selected>'.$nm_kecamatan.'</option>';
    }
    return $list_kecamatan;
});

Route::post('pick_mst_kelurahan', function(Request $request)
{
    $kelurahans = pick_mst_kelurahan($request->kd_dati2, $request->kcid, $request->klid);
    $list_kelurahan = '<option value="">--Pilih kelurahan--</option>';
    foreach ($kelurahans as $kd_kelurahan => $nm_kelurahan) {
        $list_kelurahan .= '<option value="'.$kd_kelurahan.'" selected>'.$nm_kelurahan.'</option>';
    }
    return $list_kelurahan;
});

Route::get('/email-opened/{no_pelayanan}', 'FrontController@trackEmailOpened')->name('email.opened');
Route::get('/func/testing', 'FrontController@testing_function');
