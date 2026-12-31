<?php
/*
|--------------------------------------------------------------------------
| API Routes V2 - Jakarta Rewards
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::namespace('V2')->group(function () {
    Route::prefix('sidata')->group(function () {
        Route::post('cetakHimbauan', 'SidataController@cetak_himbauan');
        Route::post('riwayatSurat', 'SidataController@riwayat_surat');
        Route::post('statusSurat', 'SidataController@status_surat');
        Route::post('sendMailHimbauan', 'SidataController@send_mail_himbauan');
        Route::post('sendMailHimbauanSuban', 'SidataController@send_mail_himbauan_suban');
        Route::post('test', 'SidataController@test');
    });
});
