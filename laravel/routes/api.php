<?php


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::namespace('API')->group(function () {
    Route::prefix('user')->group(function () {
        Route::post('nik', 'UserController@nik');
        Route::post('login', 'UserController@login');
        Route::post('register', 'UserController@register');
        Route::post('logout', 'UserController@logout');
        Route::post('me', 'UserController@me');
        Route::post('refresh', 'UserController@refresh');
        Route::post('forgot-password', 'UserController@forgetPassword');
        Route::post('resend', 'UserController@resendemail');
    });

    Route::post('esppt', 'EspptController@input');
    Route::get('esppt/list_hubungan', 'EspptController@hubunganPengunduh');
    Route::get('esppt/riwayatunduh', 'EspptController@riwayatUnduh');
    Route::post('esppt/input_esppt_internal', 'EspptController@input_esppt_internal')->middleware(['internalonly']);

    Route::get('jenispajak', 'JenisPajakController@index');

    Route::get('pajak', 'PajakController@index');

    Route::get('history', 'HistoryBayarController@index');
    Route::get('kodebayar', 'KodeBayarController@index');
    Route::get('kodebayar/detail', 'KodeBayarController@detail');
    Route::get('buktibayar', 'BuktiBayarController@index');
    Route::post('payment', 'BayarController@index');
    Route::post('payment/setoran_masa', 'BayarController@simpan_setoran_masa');


    Route::get('invoice/detail_senma', 'BayarNonKtpController@senma');
    Route::post('invoice/bayar_senma', 'BayarNonKtpController@simpan_setoran_masa');
    Route::post('invoice/bayar_ketetapan', 'BayarNonKtpController@ketetapan');

    Route::get('carabayar', 'CaraBayarController@index');

    Route::get('sppt', 'InfoSpptController@index');
    Route::get('sppt/detail', 'InfoSpptController@detail');

    //Jakarta Rewards
    Route::get('objekpajak', 'JakartaRewardsController@objekpajak');
    Route::get('poin', 'JakartaRewardsController@poin');
    Route::get('infotambahan', 'JakartaRewardsController@infotambahan');

    Route::get('laporanobjekpajak', 'JakartaRewardsController@laporanobjekpajak');
    Route::get('laporanreceipt', 'JakartaRewardsController@laporanreceipt');
    Route::post('laporanobjek', 'JakartaRewardsController@saveobjekpajak');
    Route::post('laporanreceipt', 'JakartaRewardsController@savereceipt');

    Route::get('pkb-detail', 'FrontController@pkbdetailv2');
    Route::get('cari-sppt', 'FrontController@sppt');
    Route::get('sppt-detail', 'FrontController@spptdetail');
    Route::post('daftarsppt', 'FrontController@daftarsppt');

    Route::post('kodebayar/kirim', 'KodeBayarController@kirim');
    Route::get('payment/skpd', 'BayarController@skpd');
    Route::post('payment/skpd', 'BayarController@bayarskpd');

    Route::get('pajak-history', 'PajakController@gethistory');

    // API REKLAME BCA
    Route::post('validasi-pelayanan', 'APIReklameBCA@validasiPelayanan');
    Route::post('get-data-ketetapan', 'APIReklameBCA@getDataBCA');
    Route::post('get-data-history', 'APIReklameBCA@getDataHistory');
    Route::post('login-api', 'APIReklameBCA@loginBCA');
    Route::post('create-perpanjangan', 'APIReklameBCA@createPerpanjanganBCA');
    Route::get('get-persyaratan-bca', 'APIReklameBCA@getPersyaratanBCA');
    Route::post('edit-perpanjangan', 'APIReklameBCA@editPerpanjanganReklame');
    Route::get('download-sptpd-reklame/{nomorpenetapan}', 'APIReklameBCA@cetakSpopd');
    Route::get('download-dokumen-reklame/{filename}', 'APIReklameBCA@downloadDokumenBca');
    Route::get('download-epenneng-reklame/{noskpd}', 'APIReklameBCA@generateEpenneng');




    // SKB PNA
    Route::prefix('skb-pna')->group(function () {
        Route::post('generate-sk-tte', 'SkbPnaController@cetak_pkb_skb');
    });

    Route::prefix('skb-pna-hotel')->group(function () {
        Route::post('generate-sk-tte-acara', 'SkbPnaController@cetak_phr_skb_acara');
        Route::post('generate-sk-tte-id-card', 'SkbPnaController@cetak_phr_skb_id_card');
        Route::post('generate-sk-tte-hotel', 'SkbPnaController@cetak_acara_hotel_skb');
    });

    // TTE SKPD REKLAME
    Route::prefix('simr')->group(function() {
        Route::post('esign_skpd_stpd_reklame', 'SIMReklameController@esign_skpd_stpd_reklame');
        Route::post('get_skpd_file', 'SIMReklameController@get_skpd_file');

        Route::post('esign_ketatapan_reklame', 'SIMReklameController@esign_ketetapan_reklame');
        Route::post('pembetulan_esign_reklame', 'SIMReklameController@pembetulan_esign_reklame');
        Route::post('pembatalan_skpd_baru', 'SIMReklameController@pembatalan_skpd_baru');



        //Reject Permohonan
        Route::post('permohonan/action', 'SIMReklameController@action_permohonan');
    });

    // TTDE SK NJKB
    Route::prefix('njkb')->group(function () {
        Route::post('ttde_sk_njkb', 'NjkbController@ttde_sk_njkb');
        Route::post('cek_ttde_sk', 'NjkbController@cek_ttde_sk');
        Route::get('tesApi/{nomor}', 'NjkbController@tesApi');
    });

    //CHAT BOT
    Route::prefix('chatBot')->group(function () {
        Route::post('verifikasi_email', 'ChatBotController@verifikasi_email');
        Route::post('getlist_objek_pajak', 'ChatBotController@getlist_objek_pajak');
        Route::post('getinfo_jenis_pajak', 'ChatBotController@getinfo_jenis_pajak');
        Route::post('cek_status_pelayanan', 'ChatBotController@cek_status_pelayanan');
        Route::post('getlist_phone_blast', 'ChatBotController@getlist_phone_blast');
        Route::post('wa_blast_tagihan', 'ChatBotController@wa_blast_tagihan');
        Route::post('wa_blast_umum', 'ChatBotController@wa_blast_umum');

    });
    // SEND EMAIL PBB
    Route::prefix('sendEmail')->group(function() {
        Route::post('PBB', 'SendEmailPBB@send_email_pbb');
    });
});
