<?php
    // ============ Lapor Jual Mobile ============== //
    Route::get('ljmobile', 'LJMobileController@index')->name('ljmobile');
    Route::post('ljmobile/detail', 'LJMobileController@pkb_detail');
    Route::post('ljmobile/get_dtpembayaran/{nopol}', 'LJMobileController@get_dtpembayaran');
    Route::post('ljmobile/get_dtpelayanan', 'LJMobileController@get_dtpelayanan');
    Route::get('ljmobile/add_detail_pelayanan/{nopol}', 'LJMobileController@add_detail_pelayanan');

    Route::post('ljmobile/create_pelayanan', 'LJMobileController@create_pelayanan');

    Route::get('ljmobile/detail_pelayanan/{nopol}', 'LJMobileController@detail_pelayanan');
    Route::get('ljmobile/edit_pelayanan/{nopol}/{niknpwppelapor}/{id}', 'LJMobileController@edit_pelayanan');
    Route::post('ljmobile/approve_pelayanan', 'LJMobileController@approve_pelayanan');
    Route::post('ljmobile/delete_pelayanan', 'LJMobileController@delete_pelayanan');
    Route::post('ljmobile/kirim_ulang_kode', 'LJMobileController@kirim_ulang_kode');
    Route::post('ljmobile/input_kode', 'LJMobileController@input_kode');
    Route::post('ljmobile/message_pelayanan', 'LJMobileController@message_pelayanan');
    Route::post('ljmobile/update_pelayanan', 'LJMobileController@update_pelayanan');

    Route::get('ljmobile/count_pelayanan/{nopol}', 'LJMobileController@count_pelayanan');
    Route::get('ljmobile/cetak/{id}', 'LJMobileController@pelayanan_cetak');

?>