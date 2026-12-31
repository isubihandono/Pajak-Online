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
    Route::prefix('jakrewards')->group(function () {
        Route::get('myString', 'JakartaRewardsController@getMyString');
        Route::get('jenispajak/jakrewards', 'JakartaRewardsController@getJenispajak');
        Route::post('uploadResi', 'JakartaRewardsController@uploadResi');
        Route::get('downloadResi', 'JakartaRewardsController@downloadResi');
        Route::get('cekPeriodeAktif', 'JakartaRewardsController@cekPeriodeAktif');
        Route::get('cekPeriodeAktifResi', 'JakartaRewardsController@cekPeriodeAktifResi');
        Route::post('submitResi', 'JakartaRewardsController@submitResi');
        Route::get('getObjekPajak', 'JakartaRewardsController@getObjekPajak');
        Route::get('getDetailPoin', 'JakartaRewardsController@getDetailPoin')->where(['resiId' => '[0-9]+']);
        Route::get('getRiwayatPoin', 'JakartaRewardsController@getRiwayatPoin');
        Route::get('getRekapPoinPeriodeAktif', 'JakartaRewardsController@getRekapPoinPeriodeAktif');
        Route::get('getTotalPoin', 'JakartaRewardsController@getTotalPoin');

    });
});
