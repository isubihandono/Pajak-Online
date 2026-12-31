<?php

// ===========WAJIB PAJAK============ //
Route::namespace('WP')->prefix('wp')->group(function() {
    Route::get('/home', 'HomeController@index')->name('home');
    Route::get('/profile', 'HomeController@index')->name('profile');
    Route::get('/edit/{id}', 'HomeController@edit')->name('edit');
    Route::post('/edit_user/{id}', 'HomeController@edit_user')->name('edit_user');
    Route::post('change_password', 'HomeController@change_password');
    Route::post('/detailbulking', 'HomeController@detailBulking');

    //jaki
    Route::get('/jaki_homepkb', 'JakiController@index');
    Route::get('/jaki_pkb', 'JakiController@jaki_pkb');
    Route::get('/jaki_loadPage/{page}', 'JakiController@jaki_loadPage');
    Route::get('/jaki_getProfilKB', 'JakiController@getProfilKB');

    Route::get('/jaki_getDataSKPOnline', 'JakiController@getDataSKPOnline');
    Route::post('/jaki_postDataSKPOnline', 'JakiController@saveDataSKPOnline');

    Route::post('/jaki_delDataSKPOnline', 'JakiController@deleteDataSKPOnline');

    Route::get('/jaki_getDataLaporJual', 'JakiController@getDataLaporJual');
    Route::post('/jaki_postDataLaporJual', 'JakiController@saveDataLaporJual');
    Route::post('/jaki_delDataLaporJual', 'JakiController@deleteDataLaporJual');

    Route::post('/jaki_isNPWPValid', 'JakiController@getDataNPWP');

    Route::post('/jaki_isNIKValid', 'JakiController@getDataNIK');

    Route::get('/jaki_downloadFile', 'JakiController@downloadFile');
    Route::get('/jaki_downloadFileSKP', 'JakiController@downloadFileSKP');
    Route::get('/jaki_downloadFileEncode', 'JakiController@downloadFileEncode');
    Route::get('/jaki_downloadPajakOnlineFile', 'JakiController@downloadPajakOnlineFile');
    Route::get('/jaki_test123', 'JakiController@test123');
    Route::get('/jaki_homeretribusi', 'RetribusiControllerMobile@index')->name('retribusi');

    // Route::get('/jaki_homeretribusi', 'RetribusiControllerMobile@jaki_retribusi')->name('retribusi');
    Route::post('/jaki_homeretribusi/get-data-retribusi', 'RetribusiControllerMobile@jsonRetribusi');
    Route::post('/jaki_homeretribusi/get-data-retribusi-filter-status', 'RetribusiControllerMobile@jsonRetribusiStatus');
    Route::post('/jaki_homeretribusi/get-data-retribusi-filter-tahun', 'RetribusiControllerMobile@jsonRetribusiTahun');
    Route::post('/jaki_homeretribusi/store-log', 'RetribusiControllerMobile@storelogRetribusi');
    Route::post('/jaki_homeretribusi/search-log', 'RetribusiControllerMobile@storelogRetribusiActionSearch');
    Route::post('/jaki_homeretribusi/cetak-ssrd-log', 'RetribusiControllerMobile@storelogRetribusiActionCetakSSRD');
    Route::post('/jaki_homeretribusi/cetak-skrd-log', 'RetribusiControllerMobile@storelogRetribusiActionCetakSKRD');
    Route::post('/jaki_homeretribusi/cetak-skrd', 'RetribusiControllerMobile@cetakSKRD');
    Route::post('/jaki_homeretribusi/cetak-ssrd', 'RetribusiControllerMobile@cetakSSRD');
    Route::get('/jaki_homeretribusi/detail-data/{nik}', 'RetribusiControllerMobile@detailRetribusi');
    Route::get('/jaki_homeretribusi/get-skrd/{no_penetapan}', 'RetribusiControllerMobile@pdfSKRD');
    Route::get('/jaki_homeretribusi/get-ssrd/{no_penetapan}', 'RetribusiControllerMobile@pdfSSRD');


    Route::get('/jaki_home_lacak_permohonan', 'JakiController@jaki_home_lacak_permohonan')->name('lacak-permohonan');
    Route::post('/jaki_home_lacak_permohonan/get-data-pajak', 'JakiController@getDataPajak');

    // MESSAGING
    Route::post('messaging/thread', 'MessagingController@storeThread');
    Route::post('messaging/datatables', 'MessagingController@get_thread_datatables');
    Route::resource('messaging', 'MessagingController');

    // ****** SP2D ****** //
    // ============ Data Table Pembayaran ============== //
    Route::post('/get_dtpembayaran/{slug}/{nop}', 'HomeController@get_dtpembayaran');
     // ============ Data Table Pelaporan ============== //
    Route::post('/get-data-table-pelaporan/{slug}/{nop}', 'SP2DController@getDataTablePelaporan');
    // ============ Detail Object ======== //
    Route::post('/detail-object', 'HomeController@detailObject');
    // ============ Bukti Pembayaran ============== //
    Route::get('/get/bukti_pembayaran/{nop}/{masapajak}/{tahunpajak}/{i_skpd}/{jenissetoran}', 'HomeController@buktibayar')->name('buktibayar')->middleware('signed');
    Route::get('/get/bukti_pembayaran/{nop}/{jenissetoran}/{ketetapan}', 'HomeController@buktibayarKetetapan')->name('buktibayarketetapan')->middleware('signed');
    // ============ Detail Bonbill ======== //
    Route::post('/detail-bonbill', 'SP2DController@detailBonbill');
    // Cetak SK Bonbill
    Route::get('cetak_permohonan_bonbill/{id_pelayanan}', 'SP2DController@cetak_permohonan_bonbill');

    // ============ Get Data Pna List Penerima =========== //
    Route::get('/get-detail-pna-list-penerima', 'HomeController@get_detail_pna_list_penerima');

    // =========== Cek NPTD =================================//
    Route::post('/cek-ntpd', 'HomeController@saveNtpd');

    // ========== Download Manual Book =====================//
    Route::get('/manual_book', 'HomeController@download_manual_book');
    Route::get('/virtual-account', 'VirtualAccountController@index')->name('virtual-account');
    Route::get('/virtual-account/{id}', 'VirtualAccountController@getDetail');
    Route::post('/virtual-account', 'VirtualAccountController@create');
    Route::post('/virtual-account/search', 'VirtualAccountController@search');
    Route::get('/virtual-account/cetak_invoice/{noVa}', 'VirtualAccountController@cetak_invoice');
    Route::post('/virtual-account/cancel/{noVa}', 'VirtualAccountController@cancel');


    // ============ SP2D =============== //

     Route::namespace('SP2D')->group(function() {
        $sp2ds = ['hotel', 'hiburan', 'parkir', 'pbbkb', 'penerangan', 'restoran'];
        foreach ($sp2ds as $sp2d){
            Route::prefix($sp2d)->group(function(){
                Route::get('/', 'SP2DController@index');
                Route::get('/detail-object', 'SP2DController@getDetail');
                Route::post('/data-pembayaran/{nop}', 'SP2DController@postDataPembayaran');
                Route::get('/add_detail_pelaporan/{nop}', 'SP2DController@getTambahPelaporan');
                Route::post('/add_detail_pelaporan/{nop}', 'SP2DController@postTambahPelaporan');
                Route::post('/get-data-table-pelaporan/{nop}', 'SP2DController@getDataTablePelaporan');
                Route::post('/detail-pelaporan/{nop}', 'SP2DController@getDetailPelaporan');
                Route::get('/input_setoran_masa/{nop}', 'SP2DController@getInputSetoranMasa');
                Route::post('/pembayaran_setoran_masa', 'SP2DController@postInputSetoranMasa');
                Route::post('/simpan_setoran_masa', 'SP2DController@postSimpanInputSetoranMasa');
                Route::get('/cetak_kodebayar/{kodebayar}', 'SP2DController@getCetakKodebayar');
                Route::get('/cetak_kodebayar_pdf/{kodebayar}', 'SP2DController@getCetakKodebayarPdf');
                Route::get('/buktibayar/{kode}/{jenissetoran}', 'SP2DController@getBuktibayar');
                Route::post('/detail_pelaporan/{id}', 'SP2DController@postDetailPelaporan');
                Route::get('/cetak_pelaporan_sptpd/{id}', 'SP2DController@getCetakPelaporanSptpd');
                Route::get('/cetak_tandaterima_sptpd/{id}', 'SP2DController@getCetakTandaTerima');
                Route::get('/kodebayar/{nop}/{kode}', 'SP2DController@kodebayar');
                Route::post('/bayar/{nop}/{kode}', 'SP2DController@bayar');
                // Route::post('/mass_insert/import', 'SP2DController@import');
                // Route::get('/mass_insert','SP2DController@mass_insert');
                // Route::get('/mass_insert/template', 'SP2DController@template');
                Route::get('/edit_pelaporan/{id}', 'SP2DController@edit_pelaporan');
                Route::post('/update_pelaporan/{id}', 'SP2DController@update_pelaporan');
                Route::delete('/hapus_pelaporan/{id}', 'SP2DController@hapus_pelaporan');
                Route::post('/kirim_berkas_pelaporan/{id}', 'SP2DController@kirim_berkas_pelaporan');
                Route::get('/dokumen_pendukung/{id_sptpd}/{id_lampiran}', 'SP2DController@getDownloadDokumenPendukung');
                Route::post('/kirim_data_pelaporan/{id}', 'SP2DController@kirim_data_pelaporan');
                Route::post('/input_kode_verifikasi_pelaporan/{id}', 'SP2DController@input_kode_verifikasi_pelaporan');
                Route::post('/kirim_ulang_kode_pelaporan/{id}', 'SP2DController@kirim_ulang_kode_pelaporan');
                Route::post('/detail_message_pelaporan', 'SP2DController@detailMessage');

                Route::get('/{nop}/{masapajak}/{tahunpajak}/validate_masa_pajak/{id_sptpd?}', 'SP2DController@validate_masa_pajak');
                Route::get('/{nop}/{masapajak}/{tahunpajak}/jumlah_pajak_telah_dibayar/{id_sptpd?}', 'SP2DController@jumlah_pajak_telah_dibayar');
                Route::get('/pembayaran/batch', 'SP2DController@formPembayaranBatch');
                Route::post('/pembayaran/batch/submit', 'SP2DController@formPembayaranBatchSubmit');
                Route::post('/pembayaran/kodebayar/batal', 'SP2DController@batalKodeBayar');
                Route::get('/add_pelaporan_batch/{nop}', 'SP2DController@getTambahPelaporanBatch');
                Route::post('/add_pelaporan_batch', 'SP2DController@postTambahPelaporanBatch');
                Route::get('/{nop}/{masapajak}/{tahunpajak}/jumlah_pajak_telah_dibayar_sum/{id_sptpd?}', 'SP2DController@jumlah_pajak_telah_dibayar_sum');



            });

            Route::get($sp2d.'/index_sp2d', '\App\Http\Controllers\wp\SP2DController@index_sp2d');
            Route::get($sp2d.'/tambah-pelayanan-sp2d', '\App\Http\Controllers\wp\SP2DController@tambah_pelayanan_sp2d')->name('add.pelayanan_new');
            Route::get($sp2d.'/get_list_sub_layanan/{jenis_pelayanan_id}', '\App\Http\Controllers\wp\SP2DController@get_jenis_sub_pelayanan_sp2d');
            Route::post($sp2d.'/get_dtpelayanan_sp2d', '\App\Http\Controllers\wp\SP2DController@get_dtpelayanan_sp2d');
            Route::post($sp2d.'/simpan_pelayanan_sp2d', '\App\Http\Controllers\wp\SP2DController@create_pelayanan_sp2d');
            Route::post($sp2d.'/pelayanan/set_alamat', '\App\Http\Controllers\wp\SP2DController@set_alamat');
            Route::post($sp2d.'/pelayanan/set_nopd', '\App\Http\Controllers\wp\SP2DController@set_nopd');
            Route::get($sp2d.'/downloadMutasi/{filename}/{nik_npwp_kehakiman}/{jenis_pajak_id}', '\App\Http\Controllers\wp\SP2DController@downloadMutasi');
            Route::get($sp2d.'/edit_pelayanan_sp2d/{id_pelayanan}', '\App\Http\Controllers\wp\SP2DController@edit_pelayanan_sp2d');
            Route::post($sp2d.'/update_pelayanan_sp2d/{id_pelayanan}', '\App\Http\Controllers\wp\SP2DController@update_pelayanan_sp2d');
            Route::get($sp2d.'/get_list_dokumen_sp2d/{pelayanan_id}/{id_pelayanan}', '\App\Http\Controllers\wp\SP2DController@get_jenis_dokumen_sp2d');
            Route::get($sp2d.'/get_list_dokumen_sp2d_insert/{pelayanan_id}', '\App\Http\Controllers\wp\SP2DController@get_jenis_dokumen_sp2d_insert');
            Route::get($sp2d.'/details_pelayanan_sp2d/{id_pelayanan}', '\App\Http\Controllers\wp\SP2DController@details_pelayanan_sp2d');
            Route::get($sp2d.'/cetak_tanda_terima/{id_pel_detail}', '\App\Http\Controllers\wp\SP2DController@cetak_tanda_terima');
            Route::get($sp2d.'/cetak_surat_pengukuhan/{id_pel_detail}', '\App\Http\Controllers\wp\SP2DController@cetak_surat_pengukuhan');
            Route::get($sp2d.'/cetak_nopd/{id_pel_detail}', '\App\Http\Controllers\wp\SP2DController@cetak_nopd');
            Route::get($sp2d.'/cetak_npwpd/{id_pel_detail}', '\App\Http\Controllers\wp\SP2DController@cetak_npwpd');
            Route::get($sp2d.'/download_dokumen_sp2d/{filename}/{nik_npwp_kehakiman}/{jenis_pajak_id}', '\App\Http\Controllers\wp\SP2DController@download_dokumen_sp2d');
            Route::post($sp2d.'/message_petugas/{id_pelayanan}', '\App\Http\Controllers\wp\SP2DController@message_petugas');
            Route::get($sp2d.'/tambah-bonbill', 'SP2DController@tambah_bonbill');
            Route::get($sp2d.'/check_npwp/{npwp}', 'SP2DController@check_npwp');
            Route::get($sp2d.'/check_nopd/{nopd}', 'SP2DController@check_nopd');
            Route::post($sp2d.'/store_bonbill', 'SP2DController@store_bonbill');

            Route::get($sp2d.'/download_template_spop/{filename}', '\App\Http\Controllers\wp\SP2DController@download_template_spop');
        }
    });
    Route::post('/cekharilibur', '\App\Http\Controllers\wp\SP2D\SP2DController@cekHariLibur');
    Route::post('/cekinterest', '\App\Http\Controllers\wp\SP2D\SP2DController@cekInterest');
    // ============ Bahan Bakar Kendaraan Bermotor  ============== //

    // Route::get('/pbbkb/cetak_kodebayar/{kodebayar}', 'PBBKBController@cetakKodebayar');
    // Route::get('/pbbkb/cetak_kodebayar_pdf/{kodebayar}', 'PBBKBController@cetakKodeBayarPdf');

    Route::get('/pbbkb/input_setoran_masa/{nop}', 'PBBKBController@input_setoran_masa');
    Route::post('/pbbkb/simpan_setoran_masa', 'PBBKBController@simpan_setoran_masa');
    Route::post('/pbbkb/pembayaran_setoran_masa', 'PBBKBController@pembayaran_setoran_masa');

    Route::get('/pbbkb/buktibayar/{kode}/{jenissetoran}', 'PBBKBController@buktibayar');

    Route::post('/pbbkb/input-kode-verifikasi-pelaporan/{id}', 'PBBKBController@input_kode_verifikasi_pelaporan');
    Route::post('/pbbkb/kirim-ulang-kode-pelaporan/{id}', 'PBBKBController@kirim_ulang_kode_pelaporan');

    Route::get('/pbbkb/kodebayar/{nop}/{kode}', 'PBBKBController@kodebayar');
    Route::post('/pbbkb/bayar/{nop}/{kode}', 'PBBKBController@bayar');

    Route::get('/pbbkb/cetak-pelaporan-sptpd/{id}', 'PBBKBController@cetakPelaporanSptpd');
    Route::get('/pbbkb/add-detail-pelaporan/{nop}', 'PBBKBController@addDetailPelaporan');
    Route::get('/pbbkb/edit-pelaporan/{id}', 'PBBKBController@editPelaporan');
    Route::get('/pbbkb/detail-pelaporan/{nop}/{id}/{masapajak}/{tahunpajak}', 'PBBKBController@detailPelaporan');
    Route::post('/pbbkb-data-table-pelaporan/{nop}', 'PBBKBController@pbbkbDataTablePelaporan');
    Route::post('/pbbkb/kirim-berkas-pelaporan/{id}', 'PBBKBController@kirimBerkasPelaporan');
    Route::post('/pbbkb/store-pelaporan/{id}', 'PBBKBController@storePelaporan');
    Route::post('/pbbkb/update-pelaporan/{id}', 'PBBKBController@updatePelaporan');
    Route::delete('/pbbkb/{id}/hapus-pelaporan', 'PBBKBController@destroyPelaporan');

    Route::get('/pbbkb/{nop}/get_detail_objects_pelaporan', 'PBBKBController@get_detail_objects_pelaporan');
    Route::get('/pbbkb/{nop}/{masapajak}/{tahunpajak}/validate_masa_pajak', 'PBBKBController@validate_masa_pajak');

    Route::get('/pbbkb/mass_insert', 'PBBKBController@mass_insert');
    Route::get('/pbbkb/mass_insert/template', 'PBBKBController@template');

    Route::post('/detailbulkingPbbkb', 'PBBKBController@detailBulking');

    // ============ PAT ============== //
    Route::get('pat', 'PATController@index')->name('pat');
    Route::post('pat/detail', 'PATController@pat_detail');
    Route::post('pat/get_dtpembayaran/{nopd}', 'PATController@get_dtpembayaran');
    Route::get('pat/kodebayar/{nopd}/{nomor_skpd}', 'PATController@kodebayar');
    Route::post('pat/pembayaran/generatekodebayar/{nopd}/{nomor_skpd}', 'PATController@generateKodeBayar');
    Route::get('pat/faktur/{nopd}/{nomor_skpd}', 'PATController@faktur');
    Route::get('pat/cetak/invoice/{nopd}/{nomor_skpd}', 'PATController@cetak');
    Route::get('pat/get/bukti_pembayaran/{nopd}/{nomor_skpd}', 'PATController@buktibayar');

    // ============ Reklame ============== //
    Route::get('reklame', 'ReklameController@index')->name('reklame');
    Route::post('reklame/detail', 'ReklameController@reklame_detail');
    Route::post('reklame/get_dtpembayaran/{nopd}', 'ReklameController@get_dtpembayaran');
    Route::post('reklame/get_histori/{nik_npwp}', 'ReklameController@get_dtpembayaran');
    Route::get('reklame/kodebayar/{nopd}/{nomor_skpd}', 'ReklameController@kodebayar');
    Route::post('reklame/pembayaran/generatekodebayar/{nopd}/{nomor_skpd}', 'ReklameController@generateKodeBayar');
    Route::get('reklame/faktur/{nopd}/{nomor_skpd}', 'ReklameController@faktur');
    Route::get('reklame/cetak/invoice/{nopd}/{nomor_skpd}', 'ReklameController@cetak');
    Route::get('reklame/get/bukti_pembayaran/{nomor_skpd}', 'ReklameController@buktibayar');
    Route::get('reklame/perpanjangan/edit/{nomorpenetapan}/{pelayananid}/{id}', 'ReklameController@editperpanjangan');
    Route::post('reklame/get_dtpelayanan/{jenispelayanan}', 'ReklameController@get_dtpelayanan');
    Route::get('reklame/detailpelayanan/{nomorpenetapan}/{id}', 'ReklameController@detailPelayanan');
    Route::post('reklame/createpelayananmultiple', 'ReklameController@createPelayananMultiple');
    Route::post('reklame/updatePelayanan', 'ReklameController@updatePelayanan');
    Route::post('reklame/validasi', 'ReklameController@validasiPelayanan');
    Route::post('reklame/checkNK', 'ReklameController@checkNK');
    Route::post('reklame/approveBerkas', 'ReklameController@approveBerkas');
    Route::post('reklame/deleteBerkas', 'ReklameController@deleteBerkas');
    Route::post('reklame/kirimUlangKode', 'ReklameController@kirimUlangKode');
    Route::post('reklame/inputKode', 'ReklameController@inputKode');
    Route::get('reklame/perpanjangan/cetak/{nomorpenetapan}', 'ReklameController@cetakSpopd');
    Route::get('reklame/perpanjangan/{nomorpenetapan}/{pelayananid}', 'ReklameController@perpanjangan');
    Route::post('reklame/pelayanan/message', 'ReklameController@message');
    Route::get('reklame/pelayanan/form/spopd', 'ReklameController@formSpopd');

    Route::get('reklame/objekbaru/{pelayananid}', 'ReklameController@objekbaruForm');
    Route::get('reklame/getAlamatPemasangan', 'ReklameController@getAlamatPemasangan');
    Route::get('reklame/getKodeJalan', 'ReklameController@getKodeJalan');
    Route::post('reklame/createpelayanan', 'ReklameController@createPelayanan');

    Route::post('reklame/get_objek_pajak_pengguna', 'ReklameController@get_objek_pajak');
    Route::post('reklame/hapusdokumen', 'ReklameController@removeDokumenPelayanan');
    Route::post('reklame/checkSkpdlb', 'ReklameController@checkSkpdlb');
    Route::get('reklame/pembetulan/{nomorpenetapan}/{pelayananid}', 'ReklameController@pembetulan');
    Route::post('reklame/createpelayananpembetulan', 'ReklameController@createPelayananPembetulan');

    Route::get('reklame/biro/baru', 'ReklameController@biroBaruForm');
    Route::post('reklame/biro/simpan', 'ReklameController@biroSubmit');
    Route::post('reklame/biro/validasi', 'ReklameController@biroValidasi');
    Route::get('reklame/biro/perpanjangan/{nomorbiro}', 'ReklameController@biroBaruForm');
    Route::get('reklame/biro/cetak/{nomorpenetapan}', 'ReklameController@cetakSpopdBiro');
    Route::get('reklame/biro/pelayanan/{nomorpenetapan}/{type?}', 'ReklameController@biroDetail');
    Route::get('reklame/biro/cetak/{nomorpenetapan}/{type?}', 'ReklameController@cetakSpopdBiro');


     // ============ SIMULASI NOTA HITUNG ============== //
    Route::get('reklame/simulasi/reklame', 'ReklameController@simulasiPajakReklame');
    Route::post('reklame/simulasi/nota-hitung', 'ReklameController@simulasiNotaHitung')->name('wp.simulasi.reklame');
    Route::post('reklame/simulasi/simpan-simulasi', 'ReklameController@SimpansimulasiNotaHitung')->name('ibnu');
    Route::post('reklame/get-simulasi/index/{id}', 'ReklameController@getSimulasiIndex');
    Route::get('reklame/generate/simulasi-pdf/{id}', 'ReklameController@generateSimulasiPdf');
    Route::post('reklame/delete-simulasi', 'ReklameController@deleteSimulasiReklame');



    // ============ PBB ============== //
    Route::get('pbb', 'PBBController@index')->name('pbb');
    Route::post('pbb/detail', 'PBBController@pbb_detail');

    Route::post('pbb/get_dtpembayaran/{nop}', 'PBBController@get_dtpembayaran');
    Route::get('pbb/kodebayar/{nop}/{tahun_pajak}', 'PBBController@kodebayar');
    Route::post('pbb/pembayaran/generatekodebayar/{nop}/{tahun_pajak}', 'PBBController@generateKodeBayar');
    Route::get('pbb/faktur/{kode}/{nop}', 'PBBController@faktur');
    Route::get('pbb/cetak/invoice/{kode}/{nop}', 'PBBController@cetak');
    Route::get('pbb/get/bukti_pembayaran/{kode}/{nop}', 'PBBController@buktibayar');
    Route::get('pbb/get/sppt/{nop_thn_pajak_sppt}', 'PBBController@sppt_pbb');
    Route::post('pbb/get_riwayat_esppt', 'PBBController@get_riwayat_esppt');
    Route::get('pbb/get_detail_riwayat_esppt/{nop_thn_pajak}', 'PBBController@detail_riwayat_esppt');

    Route::get('pbb/index', 'PelayananController@index_pbb')->name('index.pbb');
    Route::get('pbb/tambah-pelayanan', 'PelayananController@tambah_pelayanan_pbb')->name('add.pelayanan_new');
    Route::post('pbb/simpan_pelayanan', 'PelayananController@create_pelayanan_pbb');
    Route::post('pbb/get_dtpelayanan', 'PelayananController@get_dtpelayanan_pbb');
    Route::get('pbb/edit_pelayanan/{m_permohonan_id}', 'PelayananController@edit_pelayanan_pbb');
    Route::get('pbb/details_pelayanan/{m_permohonan_id}', 'PelayananController@details_pelayanan_pbb');
    Route::post('pbb/update_pelayanan/{m_permohonan_id}', 'PelayananController@update_pelayanan_pbb');
    Route::post('pbb/pelayanan/validasi', 'PelayananController@validasi_pbb');
    Route::get('pelayanan/download_dokumen_pbb/{filename}/{m_permohonan_id}', 'PelayananController@download_dokumen_pbb');
    Route::post('pbb/pelayanan/set_alamat', 'PelayananController@set_alamat');
    Route::get('pbb/get_list_sub_layanan/{jenis_pelayanan_id}', 'PelayananController@get_jenis_sub_pelayanan_pbb');
    Route::get('pelayanan/download_permohonan_pbb/{filename}/{m_permohonan_id}', 'PelayananController@download_permohonan_pbb');
    Route::get('pelayanan/update_permohonan_pbb/{filename}/{m_permohonan_id}', 'PelayananController@update_permohonan_pbb');
    Route::get('pelayanan/download_pernyataan_pbb/{filename}/{m_permohonan_id}', 'PelayananController@download_pernyataan_pbb');
    Route::post('pbb/pelayanan/degradasi', 'PelayananController@degradasi_pbb');
    Route::get('pbb/download_template_spop/{filename}', 'PelayananController@download_template_spop');

    // ============ PKB ============== //
    Route::get('pkb', 'PKBController@index')->name('pkb');
    Route::post('pkb/detail', 'PKBController@pkb_detail');
    Route::post('pkb/get_dtpembayaran/{nopol}', 'PKBController@get_dtpembayaran');
    Route::post('pkb/get_dtpelayanan', 'PKBController@get_dtpelayanan');
    Route::get('pkb/add_detail_pelayanan/{nopol}', 'PKBController@add_detail_pelayanan');

    Route::post('pkb/create_pelayanan', 'PKBController@create_pelayanan');

    Route::get('pkb/detail_pelayanan/{nopol}', 'PKBController@detail_pelayanan');
    Route::get('pkb/edit_pelayanan/{nopol}/{niknpwppelapor}/{id}', 'PKBController@edit_pelayanan');
    Route::post('pkb/approve_pelayanan', 'PKBController@approve_pelayanan');
    Route::post('pkb/delete_pelayanan', 'PKBController@delete_pelayanan');
    Route::post('pkb/kirim_ulang_kode', 'PKBController@kirim_ulang_kode');
    Route::post('pkb/input_kode', 'PKBController@input_kode');
    Route::post('pkb/message_pelayanan', 'PKBController@message_pelayanan');
    Route::post('pkb/update_pelayanan', 'PKBController@update_pelayanan');

    Route::get('pkb/count_pelayanan/{nopol}', 'PKBController@count_pelayanan');
    Route::get('pkb/cetak/{id}', 'PKBController@pelayanan_cetak');




    // ============ RETRIBUSI ============== //
    Route::get('retribusi', 'RetribusiController@index')->name('retribusi');
    Route::post('retribusi/get-data-retribusi', 'RetribusiController@jsonRetribusi');
   // Route::get('retribusi/get-data-retribusi/{nik}', 'RetribusiController@jsonRetribusi');
    Route::post('retribusi/store-log', 'RetribusiController@storelogRetribusi');


    Route::post('retribusi/search-log', 'RetribusiController@storelogRetribusiActionSearch');
    Route::post('retribusi/cetak-ssrd-log', 'RetribusiController@storelogRetribusiActionCetakSSRD');
    Route::post('retribusi/cetak-skrd-log', 'RetribusiController@storelogRetribusiActionCetakSKRD');

    Route::post('retribusi/cetak-skrd', 'RetribusiController@cetakSKRD');
    Route::post('retribusi/cetak-ssrd', 'RetribusiController@cetakSSRD');
    Route::get('retribusi/detail-data/{nik}', 'RetribusiController@detailRetribusi');
    Route::get('retribusi/get-skrd/{no_penetapan}', 'RetribusiController@pdfSKRD');
    Route::get('retribusi/get-ssrd/{no_penetapan}', 'RetribusiController@pdfSSRD');



    // ============ BPHTB ============== //
    // Objek Pajak
    Route::get('bphtb', 'BPHTBController@index')->name('bphtb');
    Route::post('bphtb/detail', 'BPHTBController@detail');
    Route::get('bphtb/check', 'BPHTBController@check');
    Route::get('bphtb/add', 'BPHTBController@add');
    Route::post('bphtb/create', 'BPHTBController@create');
    Route::get('bphtb/edit/{sspdbphtbid}', 'BPHTBController@edit');
    Route::post('bphtb/update_status/{sspdbphtbid}', 'BPHTBController@update_status');
    Route::post('bphtb/update/{sspdbphtbid}', 'BPHTBController@update');
    Route::get('bphtb/edit_berkas/{sspdbphtbid}', 'BPHTBController@edit_berkas');
    Route::post('bphtb/update_berkas/{sspdbphtbid}', 'BPHTBController@update_berkas');
    Route::post('bphtb/delete/{sspdbphtbid}', 'BPHTBController@delete');
    // Pembayaran
    Route::get('bphtb/kodebayar/{kodedaftar}', 'BPHTBController@kodebayar');
    Route::post('bphtb/bayar/{kodedaftar}', 'BPHTBController@bayar');
    Route::get('bphtb/invoice/{kodedaftar}', 'BPHTBController@invoice');
    Route::get('bphtb/invoice/{kodedaftar}/pdf', 'BPHTBController@invoice_pdf');
    Route::get('bphtb/buktibayar/{kodedaftar}', 'BPHTBController@buktibayar');
    Route::post('bphtb/cekpembayaran', 'BPHTBController@cekpembayaran');
    Route::post('bphtb/cekpembayaranrtgs', 'BPHTBController@cekpembayaranrtgs');
    Route::post('bphtb/update_ajb', 'BPHTBController@update_ajb');
    Route::post('bphtb/ajukan_tte/{sspdbphtbid}', 'BPHTBController@ajukan_tte');
    Route::post('bphtb/kirim_berkas/{sspdbphtbid}', 'BPHTBController@kirim_berkas');
    Route::post('bphtb/input_kode/{sspdbphtbid}', 'BPHTBController@input_kode');
    Route::post('bphtb/simpan_bphtb/{sspdbphtbid}', 'BPHTBController@simpan_bphtb');
    Route::post('bphtb/get_dokumen_ajb', 'BPHTBController@get_dokumen_ajb');

    // ============ PELAYANAN ============== //
    Route::get('pelayanan/get_kantor_pelayanan', 'PelayananController@get_kantor_pelayanan');
    Route::get('pelayanan', 'PelayananController@index')->name('Pelayanan Pajak');
    Route::get('pelayanan/tambah', 'PelayananController@tambah_pelayanan');
    Route::post('pelayanan/simpan_pelayanan', 'PelayananController@create_pelayanan');
    Route::get('pelayanan/download_dokumen/{filename}', 'PelayananController@download_dokumen');
    Route::get('pelayanan/detail/{id}', 'PelayananController@detail_wp');
    Route::post('pelayanan/get_dtpelayanan', 'PelayananController@get_dtpelayanan');
    Route::get('pelayanan/get_keterangan_petugas/{m_permohonan_id}', 'PelayananController@get_pesan_petugas');
    Route::delete('pelayanan/delete/{m_permohonan_id}', 'PelayananController@delete_permohonan_pelayanan');
    Route::post('pelayanan/request_otp/', 'PelayananController@request_otp');
    Route::post('pelayanan/input_kode_verifikasi_otp/', 'PelayananController@input_otp_dan_kirim_berkas');
    // Dropdown
    Route::get('pelayanan/get_list_layanan/{jenis_pajak_id}', 'PelayananController@get_jenis_pelayanan');

    Route::get('pelayanan/get_list_sub_layanan/{jenis_pelayanan_id}', 'PelayananController@get_jenis_sub_pelayanan');

    Route::get('pelayanan/get_list_layanan_detail/{jenis_pajak_id}', 'PelayananController@get_jenis_pelayanan_detail');
    // Jenis Dokumen
    Route::get('pelayanan/get_list_dokumen/{pelayanan_id}', 'PelayananController@get_jenis_dokumen');
    Route::get('pelayanan/get_prev_dokumen/{idPemohon}/{pelayanan_id}', 'PelayananController@getPrevDoc');
    // Edit Pelayanan

    // TES QUERY
    Route::get('pelayanan/getnopel', 'PelayananController@get_nopel');


    Route::get('pelayanan/edit_pelayanan/{m_permohonan_id}', 'PelayananController@edit_pelayanan');
    Route::get('pelayanan/details_pelayanan/{m_permohonan_id}', 'PelayananController@details_pelayanan');
    Route::post('pelayanan/update_pelayanan/{m_permohonan_id}', 'PelayananController@update_pelayanan');

    // Cetak Tanda Terima
    Route::get('pelayanan/cetak_permohonan_pelayanan/{m_permohonan_id}', 'PelayananController@cetak_permohonan_pelayanan');
    Route::get('pelayanan/get_detail_layanan_user/', 'PelayananController@get_detail_layanan_user');
    Route::get('pelayanan/get_berkas_sk/', 'PelayananController@get_berkas_sk');

    // Kompensasi Pergub 60
    Route::get('pelayanan/check_pergub60/{nopd}', 'PelayananController@check_pergub60');
    Route::get('pelayanan/check_salinan_esppt/{nopd}/{tahun_pajak}', 'PelayananController@check_salinan_esppt');
    Route::post('pelayanan/save_rejected_nopd', 'PelayananController@saveRejectedNopd');
    Route::post('pelayanan/save_rejected_nopd_salinan_esppt', 'PelayananController@saveRejectedNopdSalinanEsppt');


    // ============ PELUNASAN BERTAHAP ============== //
    Route::get('/pelunasan_bertahap/pelunasan', function () {
        return view('wp.pelunasan_bertahap.relaksasi');
    });
    Route::post('pelunasan_bertahap/previewKodeBayar', 'BertahapController@previewKodeBayar');
    Route::post('pelunasan_bertahap/newgeneratekodebayar/{nop}/{tahun_pajak}', 'BertahapController@newGenerateKodeBayar');

    Route::get('pelunasan_bertahap', 'BertahapController@index');
    Route::post('pelunasan_bertahap/daftar_pelunasan/get_dtpelunasan', 'BertahapController@get_dtpelunasan');
    Route::get('pelunasan_bertahap/details', 'BertahapController@details');
    Route::get('pelunasan_bertahap/cetak_invoice/{id}', 'BertahapController@cetak_invoice');
    Route::get('pelunasan_bertahap/test_view', 'BertahapController@testView');


    //Pelayanan Per Jenis Pajak
    Route::get('{namaJenisPajak}/pelayanan/tambah', 'PelayananPajakController@tambahPelayananJenisPajak');
    Route::post('{namaJenisPajak}/pelayanan/tambah', 'PelayananPajakController@tambahPelayananJenisPajakPost');
    Route::post('{namaJenisPajak}/pelayanan/get_dtpelayanan', 'PelayananPajakController@getDataPelayanan');
    Route::get('{namaJenisPajak}/pelayanan/details_pelayanan/{m_permohonan_id}', 'PelayananPajakController@getDetailPelayanan');
    Route::get('{namaJenisPajak}/pelayanan/edit_pelayanan/{m_permohonan_id}', 'PelayananPajakController@getEditPelayanan');
    Route::post('{namaJenisPajak}/pelayanan/edit_pelayanan/{m_permohonan_id}', 'PelayananPajakController@postEditPelayanan');
    Route::get('{namaJenisPajak}/pelayanan/get_list_dokumen/{pelayanan_id}', 'PelayananPajakController@getJenisDokumen');

    // ============ PKB SKP ONLINE ============== //
    Route::post('pkb/get_dtpelayananskp', 'PKBController@get_dtpelayananskp');
    Route::get('pkb/add_detail_pelayanan_skp/{nopol}/{nopol_tanpa_plat}', 'PKBController@add_detail_pelayanan_skp');
    Route::get('pkb/checkskp', 'PKBController@checkskp');
    Route::get('pkb/detail_pelayanan_skp/{id}', 'PKBController@detail_pelayanan_skp');
    Route::post('pkb/create_pelayanan_skp', 'PKBController@create_pelayanan_skp');
    Route::get('pkb/edit_pelayanan_skp/{id}', 'PKBController@edit_pelayanan_skp');
    Route::post('pkb/update_pelayanan_skp', 'PKBController@update_pelayanan_skp');
    Route::get('pkb/download_dokumen_skp/{nik_npwp_kehakiman}/{filelampiran}', 'PKBController@download_dokumen_skp');
    Route::get('pkb/cetak_skp/{id}', 'PKBController@cetak_skp');
    Route::get('pkb/delete_dokumen_skp/{nik_npwp_kehakiman}/{filelampiran}', 'PKBController@delete_dokumen_skp');
    Route::post('pkb/modal_cetak_skp/', 'PKBController@modal_cetak_skp');
    Route::post('pkb/message_pelayanan_skp', 'PKBController@message_pelayanan_skp');


    // ========== BPHTB WP ========== //
    /*
    // Objek Pajak
    //pajak BPHTB
    Route::get('objekpajak/bphtbnew', 'BPHTBNEWController@index')->name('bphtb');
    Route::post('objekpajak/bphtbnew/detail', 'BPHTBNEWController@detail');
    Route::get('objekpajak/bphtbnew/check', 'BPHTBNEWController@check');
    Route::get('objekpajak/bphtbnew/add', 'BPHTBNEWController@add');
    Route::get('objekpajak/bphtbnew/add_new', 'BPHTBNEWController@add_new');
    Route::post('objekpajak/bphtbnew/pelaporan', 'BPHTBNEWController@dataPelaporan');
    Route::post('objekpajak/bphtbnew/create', 'BPHTBNEWController@create');
    Route::get('objekpajak/bphtbnew/upload_dokumen', 'BPHTBNEWController@upload_dokumen');
    Route::post('objekpajak/bphtbnew/create_new', 'BPHTBNEWController@create_new');
    Route::post('objekpajak/bphtbnew/create_new_dokumen', 'BPHTBNEWController@create_new_dokumen');
    Route::get('objekpajak/bphtbnew/edit/{sspdbphtbid}', 'BPHTBNEWController@edit');
    Route::post('objekpajak/bphtbnew/update_status/{sspdbphtbid}', 'BPHTBNEWController@update_status');
    Route::post('objekpajak/bphtbnew/update/{sspdbphtbid}', 'BPHTBNEWController@update');
    Route::get('objekpajak/bphtbnew/edit_berkas/{sspdbphtbid}', 'BPHTBNEWController@edit_berkas');
    Route::post('objekpajak/bphtbnew/update_berkas/{sspdbphtbid}', 'BPHTBNEWController@update_berkas');
    Route::post('objekpajak/bphtbnew/delete/{sspdbphtbid}', 'BPHTBNEWController@delete');
    Route::post('objekpajak/bphtbnew/delete_bphtb/','BPHTBNEWController@delete_bphtb');

    //pelayanan BPHTB WP
    // Route::get('pelayanan', 'BPHTBNEWController@pelayanan_bphtb_index');
    Route::post('get_dtpelayanan', 'BPHTBNEWController@get_dtpelayanan');
    // Route::get('pelayanan/tambah', 'BPHTBNEWController@tambah_pelayanan');
    Route::get('pelayanan/tambah_bphtb', 'BPHTBNEWController@tambah_pelayanan_bphtb');
    Route::get('pelayanan/tambah_bphtb_pembebasan', 'BPHTBNEWController@tambah_pelayanan_bphtb_pembebasan');
    Route::get('pelayanan/tambah_bphtb_pengurangan', 'BPHTBNEWController@tambah_pelayanan_bphtb_pengurangan');
    Route::get('pelayanan/tambah_bphtb_pembebasan_103', 'BPHTBNEWController@tambah_pelayanan_bphtb_pembebasan_103');
    Route::get('pelayanan/edit_bphtb', 'BPHTBNEWController@edit_pelayanan_bphtb');
    Route::get('pelayanan/edit_bphtb_pengurangan', 'BPHTBNEWController@edit_pelayanan_bphtb_pengurangan');
    Route::get('pelayanan/edit_pelayanan_bphtb_pembebasan_103', 'BPHTBNEWController@edit_pelayanan_bphtb_pembebasan_103');
    Route::get('pelayanan/cetak_sspd_bphtb', 'BPHTBNEWController@cetak_sspd_bphtb');
    Route::get('pelayanan/cetak_sspd_bphtb_unverified/{id_nopd}', 'BPHTBNEWController@cetak_sspd_bphtb_unverified');
    Route::get('pelayanan/cetak_sspd_bphtb_unverified_pengenaan/{id_nopd}', 'BPHTBNEWController@cetak_sspd_bphtb_unverified_pengenaan');
    Route::get('pelayanan/show_verifikasi_sspd', 'BPHTBNEWController@show_verifikasi_sspd');
    Route::get('pelayanan/cetak_suket_nihil', 'BPHTBNEWController@cetak_suket_nihil');
    Route::get('pelayanan/cetak_suket_nihil_no_pengenaan', 'BPHTBNEWController@cetak_suket_nihil_no_pengenaan');
    Route::get('pelayanan/download_dokumen_bphtb/{filename}/{nik_npwp_kehakiman}/{jenis_pajak_id}', 'BPHTBNEWController@download_dokumen_bphtb');
    Route::get('pelayanan/cetak_sk_pengurangan', 'BPHTBNEWController@cetak_sk_pengurangan');
    Route::get('pelayanan/cetak_sk_pembebasan_103', 'BPHTBNEWController@cetak_sk_pembebasan_103');

    Route::get('pelayanan/pengenaan', 'BPHTBNEWController@pelayanan_pengenaan');
    Route::post('pelayanan/simpan/pengenaan', 'BPHTBNEWController@simpan_pelayanan_pengenaan');
    Route::post('pelayanan/edit/pengenaan', 'BPHTBNEWController@edit_pelayanan_pengenaan');
    Route::get('pelayanan/delete_pelayanan_pengenaan/{id_nopd}','BPHTBNEWController@delete_pelayanan_pengenaan');

    Route::post('pelayanan/simpan_pelayanan_bphtb', 'BPHTBNEWController@create_pelayanan');
    Route::post('pelayanan/edit_pelayanan_bphtb', 'BPHTBNEWController@edit_pelayanan');
    Route::post('pelayanan/simpan_pelayanan/pembebasan', 'BPHTBNEWController@create_pelayanan_pembebasan');
    Route::post('pelayanan/edit_pelayanan/pembebasan', 'BPHTBNEWController@edit_pelayanan_pembebasan');
    Route::post('pelayanan/simpan_pelayanan/pengurangan', 'BPHTBNEWController@create_pelayanan_pengurangan');
    Route::post('pelayanan/edit_pelayanan/pengurangan', 'BPHTBNEWController@edit_pelayanan_pengurangan');
    Route::post('pelayanan/simpan_pelayanan/pembebasan103', 'BPHTBNEWController@create_pelayanan_pembebasan_103');
    Route::post('pelayanan/edit_pelayanan/pembebasan103', 'BPHTBNEWController@edit_pelayanan_pembebasan_103');

    Route::get('get_list_layanan/{jenis_pajak_id}', 'BPHTBNEWController@get_jenis_pelayanan');
    Route::get('get_list_layanan_detail/{jenis_pajak_id}', 'BPHTBNEWController@get_jenis_pelayanan_detail');
    Route::get('pelayanan/get_list_sub_layanan/{jenis_pelayanan_id}', 'BPHTBNEWController@get_jenis_sub_pelayanan');

    // Jenis Dokumen BPHTB WP
    Route::get('pelayanan/get_list_dokumen/{pelayanan_id}', 'BPHTBNEWController@get_jenis_dokumen');

    Route::get('pelayanan/get_kantor_pelayanan', 'BPHTBNEWController@get_kantor_pelayanan');

    Route::get('pelayanan/get_list_dokumen_coretax', 'BPHTBNEWController@get_list_dokumen_coretax');

    // Pembayaran BPHTB WP
    Route::get('pembayaran/bphtbnew', 'BPHTBNEWController@pembayaran');
    Route::get('pembayaran/bphtbnew/kodebayar/{kodedaftar}', 'BPHTBNEWController@kodebayar');
    Route::get('pembayaran/bphtbnew/kodebayarnew/{id_nopd}', 'BPHTBNEWController@kodebayarnew');
    Route::post('pembayaran/bphtbnew/bayar/{kodedaftar}', 'BPHTBNEWController@bayar');
    Route::post('pembayaran/bphtbnew/bayarnew/{id_nopd}', 'BPHTBNEWController@bayarnew');
    Route::get('pembayaran/bphtbnew/invoice/{kodedaftar}', 'BPHTBNEWController@invoice');
    Route::get('pembayaran/bphtbnew/invoice/{kodedaftar}/pdf', 'BPHTBNEWController@invoice_pdf');
    Route::get('pembayaran/bphtbnew/invoice_new/{id_nopd}', 'BPHTBNEWController@invoice_new');
    Route::get('pembayaran/bphtbnew/invoice_new/{id_nopd}/pdf', 'BPHTBNEWController@invoice_pdf_new');
    Route::get('pembayaran/bphtbnew/invoice_bphtb/{id_nopd}', 'BPHTBNEWController@invoice_bphtb');
    Route::get('pembayaran/bphtbnew/buktibayar/{kodedaftar}', 'BPHTBNEWController@buktibayar');
    Route::post('pembayaran/bphtbnew/cekpembayaran', 'BPHTBNEWController@cekpembayaran');
    Route::post('pembayaran/bphtbnew/cekpembayarannew', 'BPHTBNEWController@cekpembayarannew');
    Route::post('pembayaran/bphtbnew/cekpembayaranrtgs', 'BPHTBNEWController@cekpembayaranrtgs');
    Route::post('pembayaran/bphtbnew/update_ajb', 'BPHTBNEWController@update_ajb');
    Route::post('pembayaran/bphtbnew/ajukan_tte/{sspdbphtbid}', 'BPHTBNEWController@ajukan_tte');
    Route::post('pembayaran/bphtbnew/kirim_berkas/{sspdbphtbid}', 'BPHTBNEWController@kirim_berkas');
    Route::post('pembayaran/bphtbnew/input_kode/{sspdbphtbid}', 'BPHTBNEWController@input_kode');
    Route::post('pembayaran/bphtbnew/simpan_bphtb/{sspdbphtbid}', 'BPHTBNEWController@simpan_bphtb');
    Route::post('pembayaran/bphtbnew/get_dokumen_ajb', 'BPHTBNEWController@get_dokumen_ajb');
    */
    Route::namespace('BPHTB')->group(function() {
        Route::prefix('pelayanan/bphtb')->group(function() {
            Route::get('pembetulan/show_verifikasi_petugas/{id_nopd}', 'PembetulanController@getVerifikasiPetugas');
            Route::get('pembetulan/get-detail/{id_nopd}', 'PembetulanController@getInfo');
            Route::get('pembetulan/get-list-dokumen', 'PembetulanController@getListDokumen');
            Route::get('pembetulan/upload-berkas/{id_nopd}', 'PembetulanController@getUploadBerkas');
            Route::post('pembetulan/upload-berkas/{id_nopd}', 'PembetulanController@postUploadBerkas');
            Route::get('pembetulan/cetak-sspd/{id_nopd}', 'PembetulanController@getSspd');
            Route::get('pembetulan/cetak-lampiran/{id_nopd}/{id_lampiran}', 'PembetulanController@getLampiran');
        });
        Route::prefix('pembayaran/bphtb')->group(function() {
            Route::get('pembetulan/kodebayar/{id_nopd}', 'PembetulanController@getKodebayar');
            Route::get('pembetulan/invoice/{id_nopd}', 'PembetulanController@getInvoice');
            Route::get('pembetulan/invoice_bphtb/{id_nopd}', 'PembetulanController@getInvoicePdf');
            Route::post('pembetulan/kodebayar/{id_nopd}', 'PembetulanController@postKodebayar');
            Route::post('pembetulan/cekpembayaran/{id_nopd}', 'PembetulanController@getCekPembayaran');
        });
    });
    Route::get('pelayanan/download_dokumen_khusus/{filename}', 'PelayananController@download_dokumen_khusus');
    Route::get('pelayanan/download_dokumen_hcp/{filename}', 'PelayananController@download_dokumen_hcp');
    Route::get('reklame/epenneg/generate/{no_skpd}', 'ReklameController@generateEpenneng');
    Route::get('reklame/cekbdu', 'ReklameController@cekBdu');
    Route::get('reklame/export/objek', 'ReklameController@exportObject');
    Route::get('pelayanan/download_dokumen_khusus_reklame/{filename}/{idmpelayanan}', 'PelayananController@download_dokumen_khusus_reklame');

    // ========== BPHTB WP V2 ========== //

    // Objek Pajak
    //pajak BPHTB
    Route::get('objekpajak/bphtbv2', 'BPHTBV2Controller@index')->name('bphtb');
    Route::post('objekpajak/bphtbv2/detail', 'BPHTBV2Controller@detail');
    Route::get('objekpajak/bphtbv2/check', 'BPHTBV2Controller@check');
    Route::get('objekpajak/bphtbv2/add_new', 'BPHTBV2Controller@add_new');
    Route::post('objekpajak/bphtbv2/pelaporan', 'BPHTBV2Controller@dataPelaporan');
    Route::post('objekpajak/bphtbv2/create_new', 'BPHTBV2Controller@create_new');
    Route::post('objekpajak/bphtbv2/delete_bphtb/','BPHTBV2Controller@delete_bphtb');
    Route::post('objekpajak/bphtbv2/detail_pesan', 'BPHTBV2Controller@detail_pesan');
    Route::post('objekpajak/bphtbv2/get_info_pembatalan', 'BPHTBV2Controller@info_pembatalan');
    Route::post('objekpajak/bphtbv2/detail_pembatalan', 'BPHTBV2Controller@detail_pembatalan');

    //pelayanan BPHTB WP
    Route::get('pelayanan/tambah_bphtb', 'BPHTBV2Controller@tambah_pelayanan_bphtb');
    Route::get('pelayanan/tambah_bphtb_pembebasan', 'BPHTBV2Controller@tambah_pelayanan_bphtb_pembebasan');
    Route::get('pelayanan/tambah_bphtb_pengurangan', 'BPHTBV2Controller@tambah_pelayanan_bphtb_pengurangan');
    Route::get('pelayanan/tambah_bphtb_pembebasan_103', 'BPHTBV2Controller@tambah_pelayanan_bphtb_pembebasan_103');
    Route::get('pelayanan/tambah_bphtb_pengenaan', 'BPHTBV2Controller@tambah_pelayanan_bphtb_pengenaan');
    Route::get('pelayanan/tambah_bphtb_pembebasan23', 'BPHTBV2Controller@tambah_pelayanan_bphtb_pembebasan23');
    Route::get('pelayanan/edit_bphtb', 'BPHTBV2Controller@edit_pelayanan_bphtb');
    Route::get('pelayanan/edit_bphtb_pengurangan', 'BPHTBV2Controller@edit_pelayanan_bphtb_pengurangan');
    Route::get('pelayanan/edit_pelayanan_bphtb_pembebasan_103', 'BPHTBV2Controller@edit_pelayanan_bphtb_pembebasan_103');
    Route::get('pelayanan/cetak_sspd_bphtb', 'BPHTBV2Controller@cetak_sspd_bphtb');
    Route::get('pelayanan/cetak_sspd_bphtb_unverified/{id_nopd}', 'BPHTBV2Controller@cetak_sspd_bphtb_unverified');
    Route::get('pelayanan/cetak_sspd_bphtb_unverified_pengenaan/{id_nopd}', 'BPHTBV2Controller@cetak_sspd_bphtb_unverified_pengenaan');
    Route::get('pelayanan/show_verifikasi_sspd', 'BPHTBV2Controller@show_verifikasi_sspd');
    Route::get('pelayanan/cetak_suket_nihil', 'BPHTBV2Controller@cetak_suket_nihil');
    Route::get('pelayanan/cetak_suket_nihil_no_pengenaan', 'BPHTBV2Controller@cetak_suket_nihil_no_pengenaan');
    Route::get('pelayanan/download_dokumen_bphtb/{nopd}/{filename}/{nik_npwp_kehakiman}/{jenis_pajak_id}', 'BPHTBV2Controller@download_dokumen_bphtb');
    Route::get('pelayanan/cetak_sk_pengurangan', 'BPHTBV2Controller@cetak_sk_pengurangan');
    Route::get('pelayanan/cetak_sk_pembebasan_103', 'BPHTBV2Controller@cetak_sk_pembebasan_103');
    Route::get('pelayanan/cetak_surat_himbauan', 'BPHTBV2Controller@cetak_surat_himbauan');
    Route::get('pelayanan/download_dokumen_bphtb_old/{filename}/{nik_npwp_kehakiman}/{jenis_pajak_id}', 'BPHTBV2Controller@download_dokumen_bphtb_old');

    Route::get('pelayanan/pengenaan', 'BPHTBV2Controller@pelayanan_pengenaan');
    Route::post('pelayanan/simpan/pengenaan', 'BPHTBV2Controller@simpan_pelayanan_pengenaan');
    Route::post('pelayanan/edit/pengenaan', 'BPHTBV2Controller@edit_pelayanan_pengenaan');
    Route::get('pelayanan/delete_pelayanan_pengenaan/{id_nopd}','BPHTBV2Controller@delete_pelayanan_pengenaan');

    Route::post('pelayanan/simpan_pelayanan_bphtb', 'BPHTBV2Controller@create_pelayanan');
    Route::post('pelayanan/edit_pelayanan_bphtb', 'BPHTBV2Controller@edit_pelayanan');
    Route::post('pelayanan/simpan_pelayanan/pembebasan', 'BPHTBV2Controller@create_pelayanan_pembebasan');
    Route::post('pelayanan/edit_pelayanan/pembebasan', 'BPHTBV2Controller@edit_pelayanan_pembebasan');
    Route::post('pelayanan/simpan_pelayanan/pengurangan', 'BPHTBV2Controller@create_pelayanan_pengurangan');
    Route::post('pelayanan/edit_pelayanan/pengurangan', 'BPHTBV2Controller@edit_pelayanan_pengurangan');
    Route::post('pelayanan/simpan_pelayanan/pembebasan103', 'BPHTBV2Controller@create_pelayanan_pembebasan_103');
    Route::post('pelayanan/edit_pelayanan/pembebasan103', 'BPHTBV2Controller@edit_pelayanan_pembebasan_103');
    Route::post('pelayanan/simpan_pelayanan/pengenaan', 'BPHTBV2Controller@create_pelayanan_pengenaan');
    Route::post('pelayanan/edit_pelayanan/pengenaan', 'BPHTBV2Controller@edit_pelayanan_pengenaan_126');
    Route::post('pelayanan/simpan_pelayanan/pembebasan23', 'BPHTBV2Controller@create_pelayanan_pembebasan23');
    Route::post('pelayanan/edit_pelayanan/pembebasan23', 'BPHTBV2Controller@edit_pelayanan_pembebasan23');
    Route::get('pelayanan/preview_dokumen_bphtb/{nopd}/{filename}/{nik_npwp_kehakiman}/{jenis_pajak_id}', 'BPHTBV2Controller@previewDokumen_bphtb');
    Route::get('pelayanan/preview_dokumen_bphtb_old/{filename}/{nik_npwp_kehakiman}/{jenis_pajak_id}', 'BPHTBV2Controller@previewDokumen_bphtb_old');
    Route::get('pelayanan/view_update_akta_dan_hak', 'BPHTBV2Controller@edit_akta_dan_hak');
    Route::post('pelayanan/update_akta_dan_akta', 'BPHTBV2Controller@update_akta_dan_akta');

    Route::get('get_list_layanan/{jenis_pajak_id}', 'BPHTBV2Controller@get_jenis_pelayanan');
    Route::get('get_list_layanan_detail/{jenis_pajak_id}', 'BPHTBV2Controller@get_jenis_pelayanan_detail');
    Route::get('pelayanan/get_list_sub_layanan/{jenis_pelayanan_id}', 'BPHTBV2Controller@get_jenis_sub_pelayanan');

    // Jenis Dokumen BPHTB WP
    // Route::get('pelayanan/get_list_dokumen/{pelayanan_id}', 'BPHTBV2Controller@get_jenis_dokumen');

    Route::get('pelayanan/get_kantor_pelayanan', 'BPHTBV2Controller@get_kantor_pelayanan');

    Route::get('pelayanan/get_list_dokumen_coretax', 'BPHTBV2Controller@get_list_dokumen_coretax');

    // Pembayaran BPHTB WP
    Route::get('pembayaran/bphtbv2/kodebayarnew/{id_nopd}', 'BPHTBV2Controller@kodebayarnew');
    Route::post('pembayaran/bphtbv2/bayarnew/{id_nopd}', 'BPHTBV2Controller@bayarnew');
    Route::get('pembayaran/bphtbv2/invoice_new/{id_nopd}', 'BPHTBV2Controller@invoice_new');
    Route::get('pembayaran/bphtbv2/invoice_new/{id_nopd}/pdf', 'BPHTBV2Controller@invoice_pdf_new');
    Route::get('pembayaran/bphtbv2/invoice_bphtb/{id_nopd}', 'BPHTBV2Controller@invoice_bphtb');
    Route::post('pembayaran/bphtbv2/cekpembayarannew', 'BPHTBV2Controller@cekpembayarannew');
});
