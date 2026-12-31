<?php

// =========== PPAT ============ //
Route::namespace('PPAT')->prefix('ppat')->group(function() {
    Route::namespace('Auth')->group(function() {
        // Authentication Routes
        Route::post('login', 'LoginController@login');
        Route::post('logout', 'LoginController@logout')->name('ppat.logout');
        // Registration Routes
        Route::get('register', 'RegisterController@showRegistrationForm')->name('ppat.register');
        Route::post('register', 'RegisterController@register');
    });

    Route::get('/', 'HomeController@index')->name('ppat.home');
    Route::post('change_password', 'HomeController@change_password');
    Route::post('edit_user', 'HomeController@edit_user');

    // ========== BPHTB ========== //
    /*
    // Objek Pajak
    //pajak BPHTB
    Route::get('objekpajak/bphtb', 'BPHTBController@index')->name('bphtb');
    Route::post('objekpajak/bphtb/detail', 'BPHTBController@detail');
    Route::get('objekpajak/bphtb/check', 'BPHTBController@check');
    Route::post('objekpajak/bphtb/pelaporan', 'BPHTBController@dataPelaporan');
    Route::get('objekpajak/bphtb/add', 'BPHTBController@add');
    Route::get('objekpajak/bphtb/add_new', 'BPHTBController@add_new');
    Route::post('objekpajak/bphtb/create', 'BPHTBController@create');
    Route::get('objekpajak/bphtb/upload_dokumen', 'BPHTBController@upload_dokumen');
    Route::post('objekpajak/bphtb/create_new', 'BPHTBController@create_new');
    Route::post('objekpajak/bphtb/create_new_dokumen', 'BPHTBController@create_new_dokumen');
    Route::get('objekpajak/bphtb/edit/{sspdbphtbid}', 'BPHTBController@edit');
    Route::post('objekpajak/bphtb/update_status/{sspdbphtbid}', 'BPHTBController@update_status');
    Route::post('objekpajak/bphtb/update/{sspdbphtbid}', 'BPHTBController@update');
    Route::get('objekpajak/bphtb/edit_berkas/{sspdbphtbid}', 'BPHTBController@edit_berkas');
    Route::post('objekpajak/bphtb/update_berkas/{sspdbphtbid}', 'BPHTBController@update_berkas');
    Route::post('objekpajak/bphtb/delete/{sspdbphtbid}', 'BPHTBController@delete');
    Route::post('objekpajak/bphtb/delete_bphtb/','BPHTBController@delete_bphtb');

    //pelayanan BPHTB
    Route::get('pelayanan', 'BPHTBController@pelayanan_bphtb_index');
    Route::post('get_dtpelayanan', 'BPHTBController@get_dtpelayanan');
    Route::get('pelayanan/tambah', 'BPHTBController@tambah_pelayanan');
    Route::get('pelayanan/tambah_bphtb', 'BPHTBController@tambah_pelayanan_bphtb');
    Route::get('pelayanan/tambah_bphtb_pembebasan', 'BPHTBController@tambah_pelayanan_bphtb_pembebasan');
    Route::get('pelayanan/tambah_bphtb_pengurangan', 'BPHTBController@tambah_pelayanan_bphtb_pengurangan');
    Route::get('pelayanan/tambah_bphtb_pembebasan_103', 'BPHTBController@tambah_pelayanan_bphtb_pembebasan_103');
    Route::get('pelayanan/edit_bphtb', 'BPHTBController@edit_pelayanan_bphtb');
    Route::get('pelayanan/edit_bphtb_pengurangan', 'BPHTBController@edit_pelayanan_bphtb_pengurangan');
    Route::get('pelayanan/edit_pelayanan_bphtb_pembebasan_103', 'BPHTBController@edit_pelayanan_bphtb_pembebasan_103');
    Route::get('pelayanan/cetak_sspd_bphtb', 'BPHTBController@cetak_sspd_bphtb');
    Route::get('pelayanan/cetak_sspd_bphtb_unverified/{id_nopd}', 'BPHTBController@cetak_sspd_bphtb_unverified');
    Route::get('pelayanan/cetak_sspd_bphtb_unverified_pengenaan/{id_nopd}', 'BPHTBController@cetak_sspd_bphtb_unverified_pengenaan');
    Route::get('pelayanan/show_verifikasi_sspd', 'BPHTBController@show_verifikasi_sspd');
    Route::get('pelayanan/cetak_suket_nihil', 'BPHTBController@cetak_suket_nihil');
    Route::get('pelayanan/cetak_suket_nihil_no_pengenaan', 'BPHTBController@cetak_suket_nihil_no_pengenaan');
    Route::get('pelayanan/download_dokumen_bphtb/{filename}/{nik_npwp_kehakiman}/{jenis_pajak_id}', 'BPHTBController@download_dokumen_bphtb');
    Route::get('pelayanan/cetak_sk_pengurangan', 'BPHTBController@cetak_sk_pengurangan');
    Route::get('pelayanan/cetak_sk_pembebasan_103', 'BPHTBController@cetak_sk_pembebasan_103');

    Route::get('pelayanan/pengenaan', 'BPHTBController@pelayanan_pengenaan');
    Route::post('pelayanan/simpan/pengenaan', 'BPHTBController@simpan_pelayanan_pengenaan');
    Route::post('pelayanan/edit/pengenaan', 'BPHTBController@edit_pelayanan_pengenaan');
    Route::get('pelayanan/delete_pelayanan_pengenaan/{id_nopd}','BPHTBController@delete_pelayanan_pengenaan');

    Route::post('pelayanan/simpan_pelayanan', 'BPHTBController@create_pelayanan');
    Route::post('pelayanan/edit_pelayanan', 'BPHTBController@edit_pelayanan');
    Route::post('pelayanan/simpan_pelayanan/pembebasan', 'BPHTBController@create_pelayanan_pembebasan');
    Route::post('pelayanan/edit_pelayanan/pembebasan', 'BPHTBController@edit_pelayanan_pembebasan');
    Route::post('pelayanan/simpan_pelayanan/pengurangan', 'BPHTBController@create_pelayanan_pengurangan');
    Route::post('pelayanan/edit_pelayanan/pengurangan', 'BPHTBController@edit_pelayanan_pengurangan');
    Route::post('pelayanan/simpan_pelayanan/pembebasan103', 'BPHTBController@create_pelayanan_pembebasan_103');
    Route::post('pelayanan/edit_pelayanan/pembebasan103', 'BPHTBController@edit_pelayanan_pembebasan_103');

    Route::get('get_list_layanan/{jenis_pajak_id}', 'BPHTBController@get_jenis_pelayanan');
    Route::get('get_list_layanan_detail/{jenis_pajak_id}', 'BPHTBController@get_jenis_pelayanan_detail');
    Route::get('pelayanan/get_list_sub_layanan/{jenis_pelayanan_id}', 'BPHTBController@get_jenis_sub_pelayanan');

    // Jenis Dokumen
    Route::get('pelayanan/get_list_dokumen/{pelayanan_id}', 'BPHTBController@get_jenis_dokumen');

    Route::get('pelayanan/get_kantor_pelayanan', 'BPHTBController@get_kantor_pelayanan');

    Route::get('pelayanan/get_list_dokumen_coretax', 'BPHTBController@get_list_dokumen_coretax');

    // Pembayaran
    Route::get('pembayaran/bphtb', 'BPHTBController@pembayaran');
    Route::get('pembayaran/bphtb/kodebayar/{kodedaftar}', 'BPHTBController@kodebayar');
    Route::get('pembayaran/bphtb/kodebayarnew/{id_nopd}', 'BPHTBController@kodebayarnew');
    Route::post('pembayaran/bphtb/bayar/{kodedaftar}', 'BPHTBController@bayar');
    Route::post('pembayaran/bphtb/bayarnew/{id_nopd}', 'BPHTBController@bayarnew');
    Route::get('pembayaran/bphtb/invoice/{kodedaftar}', 'BPHTBController@invoice');
    Route::get('pembayaran/bphtb/invoice/{kodedaftar}/pdf', 'BPHTBController@invoice_pdf');
    Route::get('pembayaran/bphtb/invoice_new/{id_nopd}', 'BPHTBController@invoice_new');
    Route::get('pembayaran/bphtb/invoice_new/{id_nopd}/pdf', 'BPHTBController@invoice_pdf_new');
    Route::get('pembayaran/bphtb/invoice_bphtb/{id_nopd}', 'BPHTBController@invoice_bphtb');

    Route::get('pembayaran/bphtb/buktibayar/{kodedaftar}', 'BPHTBController@buktibayar');
    Route::post('pembayaran/bphtb/cekpembayaran', 'BPHTBController@cekpembayaran');
    Route::post('pembayaran/bphtb/cekpembayarannew', 'BPHTBController@cekpembayarannew');
    Route::post('pembayaran/bphtb/cekpembayaranrtgs', 'BPHTBController@cekpembayaranrtgs');
    Route::post('pembayaran/bphtb/update_ajb', 'BPHTBController@update_ajb');
    Route::post('pembayaran/bphtb/ajukan_tte/{sspdbphtbid}', 'BPHTBController@ajukan_tte');
    Route::post('pembayaran/bphtb/kirim_berkas/{sspdbphtbid}', 'BPHTBController@kirim_berkas');
    Route::post('pembayaran/bphtb/input_kode/{sspdbphtbid}', 'BPHTBController@input_kode');
    Route::post('pembayaran/bphtb/simpan_bphtb/{sspdbphtbid}', 'BPHTBController@simpan_bphtb');
    Route::post('pembayaran/bphtb/get_dokumen_ajb', 'BPHTBController@get_dokumen_ajb');
    */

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

     // ============ PELAYANAN ============== //
    Route::get('pelayanan/pbb/get_kantor_pelayanan', 'PelayananController@get_kantor_pelayanan');
    Route::get('pelayanan/pbb', 'PelayananController@index')->name('Pelayanan Pajak');
    Route::get('pelayanan/pbb/tambah', 'PelayananController@tambah_pelayanan');
    Route::post('pelayanan/pbb/simpan_pelayanan', 'PelayananController@create_pelayanan');
    Route::get('pelayanan/pbb/download_dokumen/{filename}', 'PelayananController@download_dokumen');
    Route::get('pelayanan/pbb/detail/{id}', 'PelayananController@detail_wp');
    Route::post('pelayanan/pbb/get_dtpelayanan', 'PelayananController@get_dtpelayanan');
    Route::get('pelayanan/pbb/get_keterangan_petugas/{m_permohonan_id}', 'PelayananController@get_pesan_petugas');
    Route::delete('pelayanan/pbb/delete/{m_permohonan_id}', 'PelayananController@delete_permohonan_pelayanan');
    Route::post('pelayanan/pbb/request_otp/', 'PelayananController@request_otp');
    Route::post('pelayanan/pbb/input_kode_verifikasi_otp/', 'PelayananController@input_otp_dan_kirim_berkas');
    // Dropdown
    Route::get('pelayanan/pbb/get_list_layanan/{jenis_pajak_id}', 'PelayananController@get_jenis_pelayanan');

    Route::get('pelayanan/pbb/get_list_sub_layanan/{jenis_pelayanan_id}', 'PelayananController@get_jenis_sub_pelayanan');

    Route::get('pelayanan/pbb/get_list_layanan_detail/{jenis_pajak_id}', 'PelayananController@get_jenis_pelayanan_detail');

    // Jenis Dokumen
    Route::get('pelayanan/pbb/get_list_dokumen/{pelayanan_id}', 'PelayananController@get_jenis_dokumen');
    Route::get('pelayanan/pbb/get_prev_dokumen/{idPemohon}/{pelayanan_id}', 'PelayananController@getPrevDoc');
    // Edit Pelayanan

    // TES QUERY
    Route::get('pelayanan/pbb/getnopel', 'PelayananController@get_nopel');


    Route::get('pelayanan/pbb/edit_pelayanan/{m_permohonan_id}', 'PelayananController@edit_pelayanan');
    Route::get('pelayanan/pbb/details_pelayanan/{m_permohonan_id}', 'PelayananController@details_pelayanan');
    Route::post('pelayanan/pbb/update_pelayanan/{m_permohonan_id}', 'PelayananController@update_pelayanan');

    // Cetak Tanda Terima
    Route::get('pelayanan/pbb/cetak_permohonan_pelayanan/{m_permohonan_id}', 'PelayananController@cetak_permohonan_pelayanan');
    Route::get('pelayanan/pbb/get_detail_layanan_user/', 'PelayananController@get_detail_layanan_user');
    Route::get('pelayanan/pbb/get_berkas_sk/', 'PelayananController@get_berkas_sk');

    // Kompensasi Pergub 60
    Route::get('pelayanan/pbb/check_pergub60/{nopd}', 'PelayananController@check_pergub60');
    Route::get('pelayanan/pbb/check_salinan_esppt/{nopd}/{tahun_pajak}', 'PelayananController@check_salinan_esppt');
    Route::post('pelayanan/pbb/save_rejected_nopd', 'PelayananController@saveRejectedNopd');
    Route::post('pelayanan/pbb/save_rejected_nopd_salinan_esppt', 'PelayananController@saveRejectedNopdSalinanEsppt');


    // Laporan
    Route::get('laporan/bphtb', 'BPHTBController@laporan');
    Route::get('laporan/bphtb/export/{status}', 'BPHTBController@export');

    // MESSAGING
    Route::post('messaging/thread', 'MessagingController@storeThread');
    Route::post('messaging/datatables', 'MessagingController@get_thread_datatables');
    Route::resource('messaging', 'MessagingController');

    Route::namespace('BPHTB')->group(function() {
        Route::prefix('pelayanan/bphtb')->group(function() {
            Route::get('pembetulan/show_verifikasi_petugas/{id_nopd}', 'PembetulanController@getVerifikasiPetugas');
            Route::get('pembetulan/get-detail/{id_nopd}', 'PembetulanController@getInfo');
            Route::get('pembetulan/get-list-dokumen', 'PembetulanController@getListDokumen');
            Route::get('pembetulan/upload-berkas/{id_nopd}', 'PembetulanController@getUploadBerkas');
            Route::post('pembetulan/upload-berkas/{id_nopd}', 'PembetulanController@postUploadBerkas');
            Route::get('pembetulan/cetak-sspd/{id_nopd}', 'PembetulanController@getSspd');
            Route::get('pembetulan/cetak-lampiran/{id_lampiran}/{file_path}', 'PembetulanController@getLampiran');
        });
        Route::prefix('pembayaran/bphtb')->group(function() {
            Route::get('pembetulan/kodebayar/{id_nopd}', 'PembetulanController@getKodebayar');
            Route::get('pembetulan/invoice/{id_nopd}', 'PembetulanController@getInvoice');
            Route::get('pembetulan/invoice_bphtb/{id_nopd}', 'PembetulanController@getInvoicePdf');
            Route::post('pembetulan/kodebayar/{id_nopd}', 'PembetulanController@postKodebayar');
            Route::post('pembetulan/cekpembayaran/{id_nopd}', 'PembetulanController@getCekPembayaran');
        });
    });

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
