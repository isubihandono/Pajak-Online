<?php




// ===========PETUGAS============ //

use App\Helpers\EspptGenerator;
use App\Http\Controllers\Superadmin\PopupController;

Route::namespace('Petugas')->prefix('petugas')->group(function() {

    Route::namespace('Auth')->group(function() {
        // Authentication Routes
        Route::get('/login', 'LoginController@showLoginForm')->name('petugas.login');
        Route::post('/login', 'LoginController@login');
        Route::post('/logout', 'LoginController@logout')->name('petugas.logout');
        // Registration Routes
        Route::get('register', 'RegisterController@showRegistrationForm')->name('petugas.register');
        Route::post('register', 'RegisterController@register');

        //============Privacy Policy===============\\
        Route::get('privacy', 'LoginController@privacy')->name('petugas.privacy');;
    });

    Route::get('generate_sppt', function(){
         new EspptGenerator('317202000400702550', '2001', '1', true, null, null);
         return 'test';
    });
    // MESSAGING
    Route::resource('messaging', 'MessagingController');
    Route::post('messaging/user', 'MessagingController@get_detail_user');
    Route::post('messaging/datatables', 'MessagingController@get_thread_datatables');
    Route::post('messaging/detail_pelayanan', 'MessagingController@detail_pelayanan');
    Route::post('messaging/thread', 'MessagingController@storeThread');
    Route::post('messaging/thread/close', 'MessagingController@closeThread');
    Route::get('messaging/notif/list', 'MessagingController@get_list_messaging')->name('messaging.notif.list');
    Route::get('notification/list', 'MessagingController@get_notification');
    $jenispajak = ['hotel', 'hiburan', 'parkir', 'pbbkb', 'penerangan', 'restoran', 'reklame'];
    foreach ($jenispajak as $jenis) {
        Route::get('pelayanan/'.$jenis.'/detail/{nomorpenetapan}/{id}', 'PelayananController@master_detail');
        Route::post('pelayanan/'.$jenis.'/approve', 'PelayananController@masterApprove');
        Route::post('pelayanan/'.$jenis.'/reject', 'PelayananController@masterReject');
        Route::post('pelayanan/'.$jenis.'/message', 'PelayananController@masterMessage');
    }

    $jenis_pajak_id = ['1', '4', '5', '6', '8', '14'];
    foreach ($jenis_pajak_id as $jenisid) {
        Route::get('pelayanan/'.$jenisid.'/detail/{id}', 'PelayananController@pelayanan_detail');
        Route::post('pelayanan/'.$jenisid.'/approve', 'PelayananController@pelayanan_approve');
        Route::post('pelayanan/'.$jenisid.'/reject', 'PelayananController@pelayanan_reject');
        Route::post('pelayanan/'.$jenisid.'/message', 'PelayananController@pelayanan_message');
        Route::get('pelayanan/'.$jenisid.'/cetak/{id}', 'PelayananController@pelayanan_cetak');
        Route::get('pelayanan/'.$jenisid.'/detail_skp/{id}', 'PelayananController@pelayanan_detail_skp');
        Route::get('pelayanan/cetak_skp/{id}', 'PelayananController@cetak_skp');
        Route::post('pelayanan/'.$jenisid.'/approve_skp', 'PelayananController@pelayanan_approve_skp');
        Route::post('pelayanan/'.$jenisid.'/reject_skp', 'PelayananController@pelayanan_reject_skp');
        Route::get('pelayanan/download_dokumen_skp/{nik_npwp_kehakiman}/{filelampiran}', 'PelayananController@download_dokumen_skp');
    }

    Route::post('pelayanan/input_sipkb', 'PelayananController@input_sipkb');
    Route::get('pelayanan/get_keterangan_petugas/{id}', 'PelayananController@get_pesan_petugas');

    Route::get('pelayanan/reklame/cetaksptpd/{nomorketetapan}', 'PelayananController@cetakSptpd');
    Route::get('pelayanan/reklame/cetaksptpd/biro/{nomorketetapan}/{type?}', 'PelayananController@cetakSpopdBiro');


    Route::get('/', 'HomeController@index')->name('petugas.home');
    Route::get('verifikasi', 'HomeController@verifikasi');
    Route::get('pelayanan/get_status_permohonan', 'PelayananController@get_status_permohonan');
    Route::get('pelayanan/get_status_permohonan_bphtb', 'PelayananController@get_status_permohonan_bphtb');

    // Pelaporan
    Route::get('pelaporan/{id?}', 'PelaporanController@index');
    Route::get('pelaporan/cetak_sptpd/{id}/{jenispajak}', 'PelaporanController@cetakSptpd');
    Route::post('pelaporan/get_dtpelaporan', 'PelaporanController@get_dtpelaporan');
    Route::post('pelaporan/detail', 'PelaporanController@detail');
    Route::post('pelaporan/detailmessage', 'PelaporanController@detailMessage');
    Route::post('pelaporan/approve', 'PelaporanController@approve');
    Route::post('pelaporan/reject', 'PelaporanController@reject');

    ## Pelayanan Umum #####
    Route::get('umum/{id?}', 'PelayananController@umum');
    Route::get('pelayanan/get_list_layanan/{jenis_pajak_id}', 'PelayananController@get_jenis_pelayanan');
    Route::get('pelayanan/get_list_layanan_detail/{jenis_pajak_id}', 'PelayananController@get_jenis_pelayanan_detail');
    Route::post('pelayanan/get_dtpelayanan_umum', 'PelayananController@get_dtpelayanan_umum');
    Route::get('pelayanan/get_detail_layanan_umum/', 'PelayananController@get_detail_layanan_umum');
    Route::get('pelayanan/add_images/{m_permohonan_id}', 'PelayananController@add_images');
    Route::post('pelayanan/create_images_pelayanan/{m_permohonan_id}', 'PelayananController@create_images_pelayanan');
    Route::post('pelayanan/approve_pelayanan_general', 'PelayananController@approve_pelayanan_umum');
    Route::post('pelayanan/reject_pelayanan_umum', 'PelayananController@reject_pelayanan_umum');
    Route::get('pelayanan/get_berkas_sk/', 'PelayananController@get_berkas_sk');
    Route::get('pelayanan/cetak_permohonan_pelayanan/{m_permohonan_id}', 'PelayananController@cetak_permohonan_pelayanan');
    Route::get('pelayanan/download_dokumen/{filename}', 'PelayananController@download_dokumen');
    Route::get('pelayanan/download_dokumen_pbb/{filename}/{m_permohonan_id}', 'PelayananController@download_dokumen_pbb');
    Route::get('pelayanan/download_dokumen_bphtb/{filename}/{nik_npwp_kehakiman}/{jenis_pajak_id}', 'PelayananController@download_dokumen_bphtb');
    Route::get('pelayanan/preview_dokumen_bphtb/{filename}/{nik_npwp_kehakiman}/{jenis_pajak_id}', 'PelayananController@previewDokumen_bphtb');
    Route::get('pelayanan/preview_dokumen/{filename}', 'PelayananController@previewDokumen');


    // Pelayanan disposisi
    Route::get('pelayanan/disposisi', 'PelayananController@disposisi_index');
    Route::post('pelayanan/get_dtpelayanan_disposisi', 'PelayananController@get_dtpelayanan_disposisi');
    Route::post('pelayanan/input_disposisi_pelayanan', 'PelayananController@input_disposisi_pelayanan');
    // ESSPT YANG DIKECUALIKAN
    Route::get('/exclude-esppt', 'PelayananController@exclude_esspt')->name('exclude-esppt');
    Route::get('/template-exclude-esppt', 'PelayananController@download_template_massal');
    Route::post('/get_dtexclude', 'PelayananController@get_dtexclude');
    Route::post('/exclude_detail', 'PelayananController@exclude_detail');
    Route::post('/check_nop', 'PelayananController@check_nop');
    Route::post('/exclude-esppt', 'PelayananController@store_exclude');
    Route::post('/mass-exclude-esppt', 'PelayananController@mass_store_exclude');
    Route::post('/open-exclude-esppt', 'PelayananController@open_exclude');

    //ESPPT YANG TEREGISTER
    Route::get('/include-esppt', 'PelayananController@include_esspt')->name('include-esppt');
    Route::post('/get_dtinclude', 'PelayananController@get_dtinclude');
    Route::post('/include_detail', 'PelayananController@include_detail');
    Route::post('/delete_teregister', 'PelayananController@delete_teregister');


    // Layanan PBB
    Route::post('pelayanan/get_dtpbb/{jenispajak}/{pelayananid}/{ref_status}', 'PelayananController@get_dtpbb');
    Route::post('pelayanan/pbb/detail', 'PelayananController@pbb_detail');
    Route::get('pelayanan/pbb/get_detail_pbb', 'PelayananController@get_detail_pbb');
    Route::post('pelayanan/approve_pelayanan_pbb', 'PelayananController@approve_pelayanan_pbb');
    Route::get('pelayanan/download_permohonan_pbb/{filename}/{m_permohonan_id}', 'PelayananController@download_permohonan_pbb');
    Route::get('pelayanan/download_pernyataan_pbb/{filename}/{m_permohonan_id}', 'PelayananController@download_pernyataan_pbb');

    // Pelayanan
    Route::get('pelayanan/{id?}/{type?}', 'PelayananController@index');
    Route::post('pelayanan/get_dtbphtb', 'PelayananController@get_dtbphtb');
    //Route::post('pelayanan/get_dtbphtbnew', 'PelayananController@get_dtbphtbnew');
    Route::post('pelayanan/get_dtbphtbnew/pembebasan', 'PelayananController@get_dtbphtbnewpembebasan');
    Route::post('pelayanan/get_dtbphtbnew/pengurangan', 'PelayananController@get_dtbphtbnewpengurangan');
    Route::post('pelayanan/get_dtpelayanan/{jenispajak}/{pelayananid}', 'PelayananController@get_dtpelayanan');
    Route::post('pelayanan/get_dtbphtbnew/{jenispajak}/{pelayananid}/{ref_status}', 'PelayananController@get_dtbphtbnew');
    Route::post('pelayanan/get_dtempty', function() {
        $json_data = array(
            "draw" => 0,
            "recordsTotal" => 0,
            "recordsFiltered" => 0,
            "data" => [],
        );
        echo json_encode($json_data);
    });

    Route::post('pelayanan/bphtb/detail', 'PelayananController@bphtb_detail');
    Route::post('pelayanan/master/detail', 'PelayananController@master_detail');
    Route::post('pelayanan/bphtb/approve', 'PelayananController@bphtb_approve');
    Route::post('pelayanan/bphtb/reject', 'PelayananController@bphtb_reject');
    Route::post('pelayanan/bphtb/sign_request', 'PelayananController@bphtb_sign_request');
    Route::post('pelayanan/bphtb/sign_document', 'PelayananController@bphtb_sign_document');
    Route::get('pelayanan/bphtb/buktibayar/{kodedaftar}', 'PelayananController@buktibayar_bphtb');
    Route::get('pelayanan/bphtb/download_document/{token}/{id_signed}', 'PelayananController@bphtb_download_document');
    Route::post('pelayanan/bphtb/pemindahanbukuan', 'PelayananController@bphtb_pemindahbukuan');
    Route::post('pelayanan/bphtb/updatepemindahbukuan', 'PelayananController@update_pemindahbukuan');
    Route::post('pelayanan/bphtb/pemindahanbukuan_cek', 'PelayananController@bphtb_pemindahbukuan_cek');
    // Laporan
    Route::get('laporan', 'LaporanController@index');
    Route::get('laporan/export/bphtb/{status}', 'LaporanController@export_bphtb');
    // Filter Tanggal Awal dan Tanggal Akhir
    Route::get('/filter-awal-akhir-tanggal', 'HomeController@filter_awal_akhir_tanggal');
    // Filter Berdasarkan Semua
    Route::get('/filter-all', 'HomeController@filter_all');
    // Profil Petugas
    Route::get('/profil', 'HomeController@profil');
    // Edit Petugas
    Route::post('/profil/update/{id}','HomeController@profil_update');
    // Ganti Password
    Route::post('/profil/password/update', 'HomeController@profil_password_update');
    //ttd digital

    //tte per NOP
    Route::get('tte/pernop', 'TteCetakPernopController@index');
    Route::post('tte/pernop', 'TteCetakPernopController@create');
    Route::post('tte/pernop/insert', 'TteCetakPernopController@insertNop');
    Route::get('tte/pernop/history-data', 'TteCetakPernopController@history_data');
    Route::get('tte/pernop/template', 'TteCetakPernopController@downloadAction');

    //salinan esppt
    Route::post('tte/salinan_esppt', 'TteCetakSalinanEspptController@create');
    Route::get('tte/salinan_esppt', 'TteCetakSalinanEspptController@index');
    Route::get('tte/salinan_esppt/history-data', 'TteCetakSalinanEspptController@history_data');
    Route::post('tte/salinan_esppt/insert_salinan_esppt', 'TteCetakSalinanEspptController@insertNop');
    Route::post('tte/salinan_esppt/verifypassword', 'TteCetakSalinanEspptController@verify_tte_password');
    Route::get('tte/salinan_esppt/detail/{id}', 'TteCetakSalinanEspptController@detail');
    Route::get('tte/salinan_esppt/detail_salinan/{id}', 'TteCetakSalinanEspptController@detail_salinan');
    Route::get('tte/salinan_esppt/history-data-log', 'TteCetakSalinanEspptController@history_data_log');
    //tte masal
    Route::get('tte/massal', 'TteCetakMassalController@index');
    Route::post('tte/massal', 'TteCetakMassalController@create');
    Route::get('tte/massal/data', 'TteCetakMassalController@data');
    Route::get('tte/massal/history-data', 'TteCetakMassalController@history_data');
    Route::get('tte/massal/cekgagal', 'TteCetakMassalController@cek_gagal');
    Route::post('tte/massal/verifypassword', 'TteCetakMassalController@verify_tte_password');
    Route::get('ttdsk', 'TtdSuratKeluarController@index');
    Route::get('ttdsk/create', 'TtdSuratKeluarController@create');
    Route::post('ttdsk/list_nopd/{id}', 'TtdSuratKeluarController@list_nopd');
    Route::post('ttdsk/pemilik_nopd', 'TtdSuratKeluarController@pemilik_nopd');
    Route::post('ttdsk/nilai_ketetapan', 'TtdSuratKeluarController@nilai_ketetapan');
    Route::post('ttdsk/add', 'TtdSuratKeluarController@add');
    Route::post('ttdsk/detail', 'TtdSuratKeluarController@detail');
    Route::post('ttdsk/detail_penerima', 'TtdSuratKeluarController@detail_penerima');
    Route::post('ttdsk/add_penerima', 'TtdSuratKeluarController@add_penerima');
    Route::get('ttdsk/edit/{id}', 'TtdSuratKeluarController@edit');
    Route::post('ttdsk/update/{id}', 'TtdSuratKeluarController@update');
    Route::post('ttdsk/paraf_surat', 'TtdSuratKeluarController@paraf_surat');
    Route::post('ttdsk/reject_surat', 'TtdSuratKeluarController@reject_surat');
    Route::post('ttdsk/hapus_surat', 'TtdSuratKeluarController@hapus_surat');
    Route::post('ttdsk/ttde_surat', 'TtdSuratKeluarController@ttde_surat');
    Route::post('ttdsk/ttde_surat_bulk', 'TtdSuratKeluarController@ttde_surat_bulk');
    Route::post('ttdsk/reject_ttde_surat', 'TtdSuratKeluarController@reject_ttde_surat');
    Route::post('ttdsk/detail_rejector', 'TtdSuratKeluarController@detail_rejector');
    Route::post('ttdsk/reject_ttde_surat_bulk', 'TtdSuratKeluarController@reject_ttde_surat_bulk');
    Route::get('ttdsk/get_file_hcp/{filename}', 'TtdSuratKeluarController@get_file_hcp');
    Route::post('ttdsk/data', 'TtdSuratKeluarController@getDataSurat');

    // ================= SURAT KELUAR LHP PERGUB 60 ==================
    Route::get('ttdsk_lhp_pergub60', 'TtdSuratKeluarLhpPergub60Controller@index');
    Route::get('ttdsk_lhp_pergub60/create', 'TtdSuratKeluarLhpPergub60Controller@create');
    Route::post('ttdsk_lhp_pergub60/list_nopd/{id}', 'TtdSuratKeluarLhpPergub60Controller@list_nopd');
    Route::post('ttdsk_lhp_pergub60/pemilik_nopd', 'TtdSuratKeluarLhpPergub60Controller@pemilik_nopd');
    Route::post('ttdsk_lhp_pergub60/nilai_ketetapan', 'TtdSuratKeluarLhpPergub60Controller@nilai_ketetapan');
    Route::post('ttdsk_lhp_pergub60/add', 'TtdSuratKeluarLhpPergub60Controller@add');
    Route::post('ttdsk_lhp_pergub60/detail', 'TtdSuratKeluarLhpPergub60Controller@detail');
    Route::post('ttdsk_lhp_pergub60/detail_penerima', 'TtdSuratKeluarLhpPergub60Controller@detail_penerima');
    Route::post('ttdsk_lhp_pergub60/add_penerima', 'TtdSuratKeluarLhpPergub60Controller@add_penerima');
    Route::get('ttdsk_lhp_pergub60/edit/{id}', 'TtdSuratKeluarLhpPergub60Controller@edit');
    Route::post('ttdsk_lhp_pergub60/update/{id}', 'TtdSuratKeluarLhpPergub60Controller@update');
    Route::post('ttdsk_lhp_pergub60/paraf_surat', 'TtdSuratKeluarLhpPergub60Controller@paraf_surat');
    Route::post('ttdsk_lhp_pergub60/reject_surat', 'TtdSuratKeluarLhpPergub60Controller@reject_surat');
    Route::post('ttdsk_lhp_pergub60/hapus_surat', 'TtdSuratKeluarLhpPergub60Controller@hapus_surat');
    Route::post('ttdsk_lhp_pergub60/ttde_surat', 'TtdSuratKeluarLhpPergub60Controller@ttde_surat');
    Route::post('ttdsk_lhp_pergub60/ttde_surat_bulk', 'TtdSuratKeluarLhpPergub60Controller@ttde_surat_bulk');
    Route::post('ttdsk_lhp_pergub60/reject_ttde_surat', 'TtdSuratKeluarLhpPergub60Controller@reject_ttde_surat');
    Route::post('ttdsk_lhp_pergub60/detail_rejector', 'TtdSuratKeluarLhpPergub60Controller@detail_rejector');
    Route::post('ttdsk_lhp_pergub60/reject_ttde_surat_bulk', 'TtdSuratKeluarLhpPergub60Controller@reject_ttde_surat_bulk');

    // ================= SURAT KELUAR LHP PERGUB 60 ==================
    Route::get('ttdsk_skpdlb_pergub60', 'TtdSuratKeluarSkpdlbPergub60Controller@index');
    Route::get('ttdsk_skpdlb_pergub60/create', 'TtdSuratKeluarSkpdlbPergub60Controller@create');
    Route::post('ttdsk_skpdlb_pergub60/list_nopd/{id}', 'TtdSuratKeluarSkpdlbPergub60Controller@list_nopd');
    Route::post('ttdsk_skpdlb_pergub60/pemilik_nopd', 'TtdSuratKeluarSkpdlbPergub60Controller@pemilik_nopd');
    Route::post('ttdsk_skpdlb_pergub60/nilai_ketetapan', 'TtdSuratKeluarSkpdlbPergub60Controller@nilai_ketetapan');
    Route::post('ttdsk_skpdlb_pergub60/add', 'TtdSuratKeluarSkpdlbPergub60Controller@add');
    Route::post('ttdsk_skpdlb_pergub60/detail', 'TtdSuratKeluarSkpdlbPergub60Controller@detail');
    Route::post('ttdsk_skpdlb_pergub60/detail_penerima', 'TtdSuratKeluarSkpdlbPergub60Controller@detail_penerima');
    Route::post('ttdsk_skpdlb_pergub60/add_penerima', 'TtdSuratKeluarSkpdlbPergub60Controller@add_penerima');
    Route::get('ttdsk_skpdlb_pergub60/edit/{id}', 'TtdSuratKeluarSkpdlbPergub60Controller@edit');
    Route::post('ttdsk_skpdlb_pergub60/update/{id}', 'TtdSuratKeluarSkpdlbPergub60Controller@update');
    Route::post('ttdsk_skpdlb_pergub60/paraf_surat', 'TtdSuratKeluarSkpdlbPergub60Controller@paraf_surat');
    Route::post('ttdsk_skpdlb_pergub60/reject_surat', 'TtdSuratKeluarSkpdlbPergub60Controller@reject_surat');
    Route::post('ttdsk_skpdlb_pergub60/hapus_surat', 'TtdSuratKeluarSkpdlbPergub60Controller@hapus_surat');
    Route::post('ttdsk_skpdlb_pergub60/ttde_surat', 'TtdSuratKeluarSkpdlbPergub60Controller@ttde_surat');
    Route::post('ttdsk_skpdlb_pergub60/ttde_surat_bulk', 'TtdSuratKeluarSkpdlbPergub60Controller@ttde_surat_bulk');
    Route::post('ttdsk_skpdlb_pergub60/reject_ttde_surat', 'TtdSuratKeluarSkpdlbPergub60Controller@reject_ttde_surat');
    Route::post('ttdsk_skpdlb_pergub60/detail_rejector', 'TtdSuratKeluarSkpdlbPergub60Controller@detail_rejector');
    Route::post('ttdsk_skpdlb_pergub60/reject_ttde_surat_bulk', 'TtdSuratKeluarSkpdlbPergub60Controller@reject_ttde_surat_bulk');

    // ================= SURAT KELUAR PBK PERGUB 60 ==================
    Route::get('ttdsk_pbk_pergub60', 'TtdSuratKeluarPbkPergub60Controller@index');
    Route::get('ttdsk_pbk_pergub60/create', 'TtdSuratKeluarPbkPergub60Controller@create');
    Route::post('ttdsk_pbk_pergub60/list_nopd/{id}', 'TtdSuratKeluarPbkPergub60Controller@list_nopd');
    Route::post('ttdsk_pbk_pergub60/pemilik_nopd', 'TtdSuratKeluarPbkPergub60Controller@pemilik_nopd');
    Route::post('ttdsk_pbk_pergub60/nilai_ketetapan', 'TtdSuratKeluarPbkPergub60Controller@nilai_ketetapan');
    Route::post('ttdsk_pbk_pergub60/add', 'TtdSuratKeluarPbkPergub60Controller@add');
    Route::post('ttdsk_pbk_pergub60/detail', 'TtdSuratKeluarPbkPergub60Controller@detail');
    Route::post('ttdsk_pbk_pergub60/detail_penerima', 'TtdSuratKeluarPbkPergub60Controller@detail_penerima');
    Route::post('ttdsk_pbk_pergub60/add_penerima', 'TtdSuratKeluarPbkPergub60Controller@add_penerima');
    Route::get('ttdsk_pbk_pergub60/edit/{id}', 'TtdSuratKeluarPbkPergub60Controller@edit');
    Route::post('ttdsk_pbk_pergub60/update/{id}', 'TtdSuratKeluarPbkPergub60Controller@update');
    Route::post('ttdsk_pbk_pergub60/paraf_surat', 'TtdSuratKeluarPbkPergub60Controller@paraf_surat');
    Route::post('ttdsk_pbk_pergub60/reject_surat', 'TtdSuratKeluarPbkPergub60Controller@reject_surat');
    Route::post('ttdsk_pbk_pergub60/hapus_surat', 'TtdSuratKeluarPbkPergub60Controller@hapus_surat');
    Route::post('ttdsk_pbk_pergub60/ttde_surat', 'TtdSuratKeluarPbkPergub60Controller@ttde_surat');
    Route::post('ttdsk_pbk_pergub60/ttde_surat_bulk', 'TtdSuratKeluarPbkPergub60Controller@ttde_surat_bulk');
    Route::post('ttdsk_pbk_pergub60/reject_ttde_surat', 'TtdSuratKeluarPbkPergub60Controller@reject_ttde_surat');
    Route::post('ttdsk_pbk_pergub60/detail_rejector', 'TtdSuratKeluarPbkPergub60Controller@detail_rejector');
    Route::post('ttdsk_pbk_pergub60/reject_ttde_surat_bulk', 'TtdSuratKeluarPbkPergub60Controller@reject_ttde_surat_bulk');

    // ================= TINDAK LANJUT SURAT KELUAR ==================
    Route::get('tlsk', 'TlSuratKeluarController@index')->name('tlsk');
    Route::post('tlsk/update', 'TlSuratKeluarController@update');
    Route::post('tlsk/detail', 'TlSuratKeluarController@detail');

    // ================== REKAP =====================================
    Route::get('rekap/sk', 'RekapController@index_sk');
    Route::get('rekap/sk/export', 'RekapController@export_sk');
    Route::get('rekap/sptpd', 'RekapController@index_sptpd');
    Route::post('rekap/sptpd/get_dtsptpd', 'RekapController@get_dtsptpd');
    Route::get('rekap/sptpd/export', 'RekapController@export_sptpd');

    Route::post('rekap/pergub-60/get_dtrekapp60', 'RekapController@get_dtrekapp60');
    Route::get('rekap/pergub-60', 'RekapController@index_pergub60');
    Route::get('rekap/pergub-60/export', 'RekapController@export_pergub60');

    Route::post('rekap/detail_lhp_pergub-60/get_detail_lhp_dtrekapp60', 'RekapController@get_detail_lhp_dtrekapp60');
    Route::get('rekap/detail_lhp_pergub-60', 'RekapController@index_detail_lhp_pergub60');
    Route::get('rekap/detail_lhp_pergub-60/export', 'RekapController@export_detail_lhp_pergub60');

    Route::post('rekap/detail_kompensasi_pergub-60/get_detail_kompensasi_dtrekapp60', 'RekapController@get_detail_kompensasi_dtrekapp60');
    Route::get('rekap/detail_kompensasi_pergub-60', 'RekapController@index_detail_kompensasi_pergub60');
    Route::get('rekap/detail_kompensasi_pergub-60/export', 'RekapController@export_detail_kompensasi_pergub60');

    Route::post('rekap/progres_pergub60/get_progres_pergub60/{tipe}', 'RekapController@get_progres_pergub60');
    Route::get('rekap/progres_pergub60/{tipe}', 'RekapController@index_progres_pergub60');
    Route::get('rekap/progres_pergub60/export/{tipe}', 'RekapController@export_progres_pergub60');

    Route::post('rekap/detil_progres_pergub60/get_progres_pergub60/{tipe}', 'RekapController@get_detil_progres_pergub60');
    Route::get('rekap/detil_progres_pergub60/{tipe}', 'RekapController@index_detil_progres_pergub60');
    Route::get('rekap/detil_progres_pergub60/export/{tipe}', 'RekapController@export_detil_progres_pergub60');

    //Pelunasan Bertahap
    Route::get('pelunasan_bertahap', 'TtdSuratKeluarController@pelunasan_bertahap');
    Route::get('pelunasan_bertahap/details', 'TtdSuratKeluarController@pelunasan_bertahap_details');
    Route::post('pelunasan_bertahap/edit', 'TtdSuratKeluarController@pelunasan_bertahap_edit');
    Route::post('pelunasan_bertahap/tolak', 'TtdSuratKeluarController@pelunasan_bertahap_tolak');

    Route::get('rekap/wajib-pajak', 'RekapController@index_wp');
    Route::post('rekap/wajib-pajak/data', 'RekapController@get_recap_wp');

    Route::get('bphtb/pelayanan/pembatalan', 'PelayananController@bphtbPembatalan');
    Route::post('bphtb/pelayanan/pembatalan/data', 'PelayananController@getDataBphtbPembatalan');
    Route::post('bphtb/pelayanan/pembatalan/submit', 'PelayananController@bphtbPembatalanSubmit');


});

Route::namespace('Superadmin')->prefix('superadmin')->middleware('superadmin')->group(function() {

    Route::post('petunjukpembayaran/create', 'SuperController@createreferensi');
    Route::get('/petugas/export', 'SuperController@exportpetugas');
    $jenisref = ['dokumen', 'pelayanan', 'persyaratan', 'petugas', 'user', 'ppat', 'sptpd', 'infoperwakilannegaraasing', 'kanalpembayaran', 'bankpembayaran', 'petunjukpembayaran', 'jpelayanandetail', 'dokumenpelayanan', 'jenispelayanan'];
    foreach($jenisref as $ref){
        Route::get($ref, "SuperController@indexreferensi");
        Route::get($ref."/create", 'SuperController@createreferensi');

        Route::post($ref."/delete", 'SuperController@delete'.$ref);
        Route::post('get_dt'.$ref, 'SuperController@get_dt'.$ref);
        Route::post("store".$ref, 'SuperController@store'.$ref);
        Route::get("edit".$ref."/{id}", 'SuperController@edit'.$ref);
        Route::post("update".$ref."/{id}", 'SuperController@update'.$ref);
        Route::post($ref."/detail", 'SuperController@detail'.$ref);
    }
    Route::post('/berita/get_datatables', 'BeritaController@get_datatables');
    Route::post('/berita/upload', 'BeritaController@upload')->name('berita.upload');
    Route::resource('berita', 'BeritaController');
    Route::post('/ref_faq/get_datatables', 'RefFaqController@get_datatables');
    Route::resource('ref_faq', 'RefFaqController');

    Route::post('/ref_faq/{ref_id}/get_datatables', 'FaqController@get_datatables');
    Route::get('/ref_faq/{ref_id}/faq', 'FaqController@index');
    Route::post('/ref_faq/{ref_id}/faq', 'FaqController@store');
    Route::get('/ref_faq/{ref_id}/faq/create', 'FaqController@create');
    Route::get('/ref_faq/{ref_id}/faq/{id}', 'FaqController@show');
    Route::delete('/ref_faq/{ref_id}/faq/{id}', 'FaqController@destroy');
    Route::put('/ref_faq/{ref_id}/faq/{id}', 'FaqController@update');

    Route::post('/getdatatablenamabank/{carabayarid}', 'SuperController@get_datatable_nama_bank');
    Route::post('/petunjukbayar', 'SuperController@petunjuk_bayar');
    Route::post('/tambahpetunjukbayar', 'SuperController@tambah_petunjuk_bayar');
    Route::post('/getPelayanan', 'SuperController@getPelayanan');
    Route::post('/getDetail', 'SuperController@getDetail');
    Route::post('/getNoUrutDokumen', 'SuperController@getNoUrutDokumen');
    Route::resource('ppat-exception', 'PPATExceptionController');
    Route::post('ppat-exception/get_datatables', 'PPATExceptionController@get_datatables');

    //POPUP MENU
    Route::get('/popup', 'PopupController@index')->name('popup.index');
    Route::get('/popup/detail/{id}', 'PopupController@detail')->name('popup.detail');
    Route::get('/popup/form', 'PopupController@form')->name('popup.form');
    Route::get('/popup/form/{id}', 'PopupController@form')->name('popup.form.edit');
    Route::post('/popup/simpan', 'PopupController@createPopup')->name('popup.form.submit');
    Route::post('/popup/get_datatables', 'PopupController@get_datatables');
    Route::delete('/popup/{id}', 'PopupController@destroy')->name('popup.delete');


});
// Route::post('/popup/form/simpan', 'Superadmin\PopupController@createPopup')->name('popup.form.submit');
Route::get('text/stampdoc', 'FrontController@stampText')->name('text.stamp.manual');
