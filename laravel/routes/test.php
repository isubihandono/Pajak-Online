<?php

use App\Model\RekDetailPerpanjangan;
use App\Model\DPelayananReklame;
use App\Model\RefReklJenis;

// TEST AREA
Route::get('/esign/get_access_token', 'TestAreaController@esign_get_access_token');
Route::get('/esign/send_sign_request/{token}', 'TestAreaController@esign_send_sign_request');
Route::get('/esign/sign_document/{token}/{id_signed}', 'TestAreaController@esign_sign_document');
Route::get('/esign/download_document/{token}/{id_signed}', 'TestAreaController@esign_download_document');
Route::post('/wp/hotel/mass_insert/testing','TestAreaController@testingImport');
Route::get('/testlayout', function() {
    $pdf = PDF::loadView('test');
    return $pdf->stream('test.pdf');
});
Route::get('/esign/baru', 'TestAreaController@esign_api_baru');

Route::get('/bukti_pembayaran', 'TestAreaController@bukti_pembayaran');

Route::get('/test', function() {

    // $pna_list_penerima = App\Model\PNARefKdnegara::select('namanegara')->first();
    //
    // dd($pna_list_penerima);

    // $tglawal = '01-jun-2019';
    // $tglakhir = '12-jun-2019';
    // $tglawal1 = '\''.$tglawal.'\'';
    // $tglakhir1 = '\''.$tglakhir.'\'';
    //
    // DB::setDateFormat('DD-MON-YYYY');
    //
    // $sql='select tgl_pembayaran_sppt, substr(kd_bayar,9,2) kdjenispajak, count(*) jumlah, sum(jml_pokok+jml_sanksi+jml_denda+jml_bunga) total, sum(jml_pokok) pokok, sum(jml_sanksi) sanksi, sum(jml_denda) denda, sum (jml_bunga) bunga from PEMBAYARAN_KODE_BAYAR_DBLINK where tgl_pembayaran_sppt >= '.$tglawal1.' and tgl_pembayaran_sppt <= '.$tglakhir1.' and rev_flag is null group by tgl_pembayaran_sppt, substr(kd_bayar,9,2)';
    // $table = DB::select($sql);
    //
    // $query = DB::table('PEMBAYARAN_KODE_BAYAR_DBLINK')->count();
    //
    // dd($table);

    // return view('test');

    // return view('test');

    // $dataJenis = RefReklJenis::all()->toArray();
    // $dataJenis = array_chunk($dataJenis, 2);
    // $data = DPelayananReklame::where('nomorskpdlama', '01000711801207092012')->first();
    // $dataDetail = RekDetailPerpanjangan::where('nomorpenetapan', '01000711801207092012')->first();
    // $jenisPerhitungan = "NILAI KONTRAK";
    // if($data->kodejenisperhitungan == "N"){
    //     $jenisPerhitungan = "NILAI SEWA REKLAME";
    // }
    // // dd($dataJenis, $data, $dataDetail);
    //
    $pdf = PDF::loadView('pdf/laporan_hasil_penelitian_bphtb');
    return $pdf->stream('laporan_hasil_penelitian_bphtb.pdf');
});

Route::get('/test2', function() {
    $pdf = PDF::loadView('pdf/tanda_bukti_pendaftaran_pajak_air_tanah');
    return $pdf->stream('tanda_bukti_pendaftaran_pajak_air_tanah');
});
