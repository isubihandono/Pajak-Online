<?php

// ===========REFF============ //
Route::post('/checkDataPenjual', 'FrontController@checkDataPenjual');
Route::get('/select_ppat', 'FrontController@select_ppat');
Route::get('/select_ppat_bpn', 'FrontController@select_ppat_bpn');
Route::get('/terbilang/{price}', 'FrontController@terbilang');
Route::post('/checkBank', 'FrontController@checkBank');
Route::post('/checkCaranya', 'FrontController@checkCaranya');
Route::get('/checkDataPenjualBPHTB', 'FrontController@checkDataPenjualBPHTB');
Route::get('/print_srt_permohonan/{id_jenis_pelayanan}/{m_permohonan_id}', 'FrontController@print_srt_permohonan');
