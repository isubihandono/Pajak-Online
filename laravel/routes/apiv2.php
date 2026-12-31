<?php

/*
|--------------------------------------------------------------------------
| API Routes V2
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::namespace('V2')->group(function () {
    Route::post('esppt', '\App\Http\Controllers\API\EspptController@input')->middleware(['api.external']);
    Route::get('esppt/list_hubungan', '\App\Http\Controllers\API\EspptController@hubunganPengunduh');
    Route::get('esppt/riwayatunduh', '\App\Http\Controllers\API\EspptController@riwayatUnduh');
    Route::post('esppt/input_esppt_internal', '\App\Http\Controllers\API\EspptController@input_esppt_internal')->middleware(['internalonly']);

    Route::get('pkb-detail', '\App\Http\Controllers\API\FrontController@pkbdetailv2');
    Route::get('cari-sppt', '\App\Http\Controllers\API\FrontController@sppt');
    Route::get('cari-sppt-manless', '\App\Http\Controllers\API\FrontController@spptManless');
    Route::get('sppt-detail', '\App\Http\Controllers\API\FrontController@spptdetail');
    Route::post('daftarsppt', '\App\Http\Controllers\API\FrontController@daftarsppt');

    Route::get('bayar/setoranmasa', 'BayarController@getSetma');
    Route::post('bayar/setoranmasa', 'BayarController@postSetma');
    Route::get('bayar/hitung_bunga_setma', 'BayarController@hitung_bunga');
    Route::get('bayar/skpd', 'BayarController@getSkpd');
    Route::post('bayar/skpd', 'BayarController@postSkpd');
    Route::post('bayar/qris_pembayaran_pbb', 'BayarController@qris_pembayaran_pbb');
    Route::post('bayar/pbb', 'BayarController@postPBB');
    Route::get('bayar/detail', 'BayarController@detail_history_kodebayar');
    Route::get('bayar/history', 'BayarController@history_kodebayar')->middleware('auth:oauth');
    Route::get('bayar/history-coretax', 'BayarController@history_kodebayar_coretax')->middleware('api.external');
    Route::get('carabayar', 'CaraBayarController@index');
    Route::get('jenispajak/setoranmasa', 'JenisPajakController@getSetma');
    Route::get('jenispajak/skpd', 'JenisPajakController@getSkpd');
    Route::get('user/me', 'UserController@getMe');

    Route::post('kodebayar', 'KodeBayarController@postBuatKodeBayar')->middleware(['api.external']);
    Route::post('kodebayar/paksa', 'KodeBayarController@postKodebayarPaksa')->middleware(['api.external']);

    Route::get('carabayar/qris', 'CaraBayarController@getQris');
    Route::get('bayar/retribusi', 'BayarController@getDetailRetribusi');


});
