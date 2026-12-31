@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">BPHTB</h1>
    </div>
</div>
@endsection

@section('content')
@include('common.status')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card" style="border-radius: 20px;">
            <div class="body">
                <ul class="nav nav-tabs tab-nav-right col-blue" role="tablist">
                    <li class="active"><a href="#objekpajak" data-toggle="tab" class="col-blue"><i class="far fa-list-alt"></i>&nbsp;&nbsp;Objek Pajak</a></li>
                    <li><a href="#pembayaran" data-toggle="tab" class="col-blue"><i class="fas fa-hand-holding-usd"></i>&nbsp;&nbsp;Pembayaran</a></li>
                    {{-- <li><a href="#pelayanan" data-toggle="tab" class="col-blue"><i class="fas far fa-comments"></i>&nbsp;&nbsp;Pelayanan</a></li> --}}
                </ul>
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade in active" id="objekpajak">
                        <div class="row clearfix">
                            <div class="col-xs-12">
                                <a class="btn btn-primary pull-right m-t-15" href="{{ url('wp/bphtb/check') }}">Daftar BPHTB</a>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover dataTable" id="objek-table">
                                <thead>
                                    <tr>
                                        <th>Tanggal Input</th>
                                        <th>Kode Daftar</th>
                                        <th>Nama WP</th>
                                        <th>NOP</th>
                                        <th>Alamat OP</th>
                                        <th>Status</th>
                                        <th width="105">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(count($objeks))
                                    @foreach($objeks as $objek)
                                    <tr>
                                        <td>{{$objek->tgl_rekam}}</td>
                                        <td>{{$objek->kodedaftar}}</td>
                                        <td>{{$objek->namawp}}</td>
                                        <td>{{$objek->nop}}</td>
                                        <td>{{$objek->alamatop}}</td>
                                        <td>{{$objek->statusBPHTB->keterangan}}</td>
                                        <td class="text-center" width="120">
                                            <div class="loader{{$objek->sspdbphtbid}}" style="display: none;">
                                                <img src="{{asset('images/loads.gif')}}">
                                            </div>
                                            <div class="action{{$objek->sspdbphtbid}}">
                                                <a href="javascript:void(0);" title="detail" onclick="detail_bphtb('{{ $objek->sspdbphtbid }}');"><i class="glyphicon glyphicon-th-list"></i></a>
                                                @if($objek->status == 0)
                                                &nbsp;&nbsp;&nbsp;<a href="{{url('wp/bphtb/edit/'.$objek->sspdbphtbid)}}" title="edit"><i class="glyphicon glyphicon-edit"></i></a>
                                                &nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="kirim berkas" onclick="update_status('{{$objek->sspdbphtbid}}')"><i class="glyphicon glyphicon-ok"></i></a>
                                                <form id="update_status{{$objek->sspdbphtbid}}" method="post" action="{{url('wp/bphtb/update_status/'.$objek->sspdbphtbid)}}" style="display: none;">@csrf</form>
                                                @elseif($objek->status == 3)
                                                &nbsp;&nbsp;&nbsp;<a href="{{url('wp/bphtb/edit/'.$objek->sspdbphtbid)}}" title="edit"><i class="glyphicon glyphicon-edit"></i></a>
                                                <!-- &nbsp;&nbsp;&nbsp;<a href="{{url('wp/bphtb/edit_berkas/'.$objek->sspdbphtbid)}}" title="perbaikan dokumen"><i class="glyphicon glyphicon-briefcase"></i></a> -->
                                                @endif
                                                @if($objek->status == 0 || $objek->status == 1 || $objek->status == 2 || $objek->status == 3)
                                                &nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="hapus" onclick="delete_bphtb('{{$objek->sspdbphtbid}}')"><i class="glyphicon glyphicon-trash"></i></a>
                                                <form id="delete_bphtb{{$objek->sspdbphtbid}}" method="post" action="{{url('wp/bphtb/delete/'.$objek->sspdbphtbid)}}" style="display: none;">@csrf</form>
                                                @endif
                                                @if($objek->status == 2 || $objek->status == 3)
                                                &nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="detail" onclick="detail_info('{{ $objek->sspdbphtbid }}');"><i class="glyphicon glyphicon-envelope"></i></a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane fade in" id="pembayaran">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover dataTable" id="bayar-table">
                                <thead>
                                    <tr>
                                        <th>Tanggal Input</th>
                                        <th>No. Objek Pajak</th>
                                        <th>Kode Daftar</th>
                                        <th>Alamat OP</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(count($bayars))
                                    @foreach($bayars as $bayar)
                                    <?php
                                    if (!empty($bayar->rtop && !empty($bayar->rwop))) {
                                        $kdposop = !empty($bayar->kdposop) ? ' KODEPOS '.$bayar->kdposop : '';
                                        $bayar->alamatop = $bayar->alamatop.' RT. '.$bayar->rtop.' RW. '.$bayar->rwop.$kdposop;
                                    }
                                    $bayar->alamatop = $bayar->alamatop.' KELURAHAN '.kelurahan($bayar->kddati2op, $bayar->kdkecamatanop, $bayar->kdkelurahanop).' KECAMATAN '.kecamatan($bayar->kddati2op, $bayar->kdkecamatanop);
                                    ?>
                                    <tr>
                                        <td>{{$bayar->tgl_rekam}}</td>
                                        <td>{{$bayar->nop}}</td>
                                        <td>{{$bayar->kodedaftar}}</td>
                                        <td>{{$bayar->alamatop}}</td>
                                        <td>{{$bayar->statusbphtb->keterangan}}</td>
                                        <td class="text-center" width="120">
                                            <div class="loader{{$bayar->sspdbphtbid}}" style="display: none;">
                                                <img src="{{asset('images/loads.gif')}}">
                                            </div>
                                            <div class="action{{$bayar->sspdbphtbid}}">
                                                @if($bayar->status == 2)
                                                <a href="{{url('wp/bphtb/kodebayar/'.$bayar->kodedaftar)}}" class="btn btn-danger btn-block">Buat Kode Bayar</a>
                                                @elseif($bayar->status == 4)
                                                <a href="{{url('wp/bphtb/invoice/'.$bayar->kodedaftar)}}" class="btn btn-warning btn-block">Lihat Kode Bayar</a>
                                                <a href="javascript:void(0);" onclick="cekpembayaran('{{$bayar->sspdbphtbid}}', '{{$bayar->kodedaftar}}');" class="btn btn-info btn-block">Cek Pembayaran</a>
                                                @elseif($bayar->status == 5)
                                                <a href="javascript:void(0);" class="btn btn-info btn-block" onclick="editppatajb('{{$bayar->sspdbphtbid}}','{{$bayar->no_sk_ppat}}','{{$bayar->nm_ppat}}','{{$bayar->nosertifikat}}','{{$bayar->tglsertifikat}}','{{$bayar->jenisperolehanbphtbid}}')">Edit PPAT & No. AJB</a>
                                                <a href="javascript:void(0);" class="btn btn-warning btn-block" onclick="kirim_berkas('{{$bayar->sspdbphtbid}}', '{{$bayar->jenisperolehanbphtbid}}', '{{$bayar->nm_ppat}}', '{{$bayar->nosertifikat}}', '{{$bayar->tglsertifikat}}')">Kirim Berkas</a>
                                                <form id="kirim_berkas{{$bayar->sspdbphtbid}}" method="post" action="{{url('wp/bphtb/kirim_berkas/'.$bayar->sspdbphtbid)}}" style="display: none;">@csrf</form>
                                                <!-- <a href="javascript:void(0);" class="btn btn-warning btn-block" onclick="simpan_bphtb('{{$bayar->sspdbphtbid}}', '{{$bayar->jenisperolehanbphtbid}}', '{{$bayar->nm_ppat}}', '{{$bayar->nosertifikat}}', '{{$bayar->tglsertifikat}}')">Simpan BPHTB</a>
                                                <form id="simpan_bphtb{{$bayar->sspdbphtbid}}" method="post" action="{{url('wp/bphtb/simpan_bphtb/'.$bayar->sspdbphtbid)}}" style="display: none;">@csrf</form> -->
                                                @elseif($bayar->status == 6)
                                                <a href="javascript:void(0);" class="btn btn-info btn-block" onclick="kirim_ulang_kode('{{$bayar->sspdbphtbid}}')">Kirim Ulang Kode Verifikasi</a>
                                                <a href="javascript:void(0);" class="btn btn-warning btn-block" onclick="input_kode('{{$bayar->sspdbphtbid}}')">Input Kode Verifikasi</a>
                                                <form id="kirim_berkas{{$bayar->sspdbphtbid}}" method="post" action="{{url('wp/bphtb/kirim_berkas/'.$bayar->sspdbphtbid)}}" style="display: none;">@csrf</form>
                                                <form id="input_kode{{$bayar->sspdbphtbid}}" method="post" action="{{url('wp/bphtb/input_kode/'.$bayar->sspdbphtbid)}}" style="display: none;">
                                                    @csrf
                                                    <input type="hidden" name="kodeverifikasi" id="kodeverifikasi{{$bayar->sspdbphtbid}}">
                                                </form>
                                                <!-- @//elseif($bayar->status == 7)
                                                <a href="javascript:void(0);" class="btn btn-info btn-block" onclick="ajukan_tte('{{$bayar->sspdbphtbid}}', '{{$bayar->jenisperolehanbphtbid}}', '{{$bayar->nm_ppat}}', '{{$bayar->nosertifikat}}', '{{$bayar->tglsertifikat}}')">Ajukan TTE</a>
                                                <form id="ajukan_tte{{$bayar->sspdbphtbid}}" method="post" action="{{url('wp/bphtb/ajukan_tte/'.$bayar->sspdbphtbid)}}" style="display: none;">@csrf</form> -->
                                                @elseif($bayar->status == 9)
                                                <a href="{{url('wp/bphtb/buktibayar/'.$bayar->kodedaftar)}}" target="_blank" class="btn btn-success btn-block">Cetak SSPD BPHTB</a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @include('wp.partials._pelayanan', ['jenisPajak' => App\Model\JenisPajak::BPHTB, 'namaJenisPajak'=> 'bphtb'])
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============== MODAL DIALOGUE ==================== -->

<!-- DETAIL BPHTB -->
<div class="modal fade" id="bphtb-detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header">
                <h4 class="modal-title">SURAT SETORAN PAJAK DAERAH (SSPD) - BPHTB </h4>
            </div>
            <div class="modal-body">
                <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                <h4 class="text-center">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</h4>
                <hr>
                <p>
                    <h4>A. Data Wajib Pajak </h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140">Nama Wajib Pajak</th>
                            <td id="namawp"></td>
                        </tr>
                        <tr>
                            <th>NIK Wajib Pajak</th>
                            <td id="nikwp"></td>
                        </tr>
                        <tr>
                            <th>NPWP Wajib Pajak</th>
                            <td id="npwpwp"></td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td id="alamatwp"></td>
                        </tr>
                        <tr>
                            <th>Provinsi</th>
                            <td id="propinsiwp"></td>
                        </tr>
                        <tr>
                            <th>Kabupaten/Kota</th>
                            <td id="kotawp"></td>
                        </tr>
                        <tr>
                            <th>Kecamatan</th>
                            <td id="kecamatanwp"></td>
                        </tr>
                        <tr>
                            <th>Kelurahan</th>
                            <td id="kelurahanwp"></td>
                        </tr>
                        <tr>
                            <th>Nama Penjual</th>
                            <td id="namapenjual"></td>
                        </tr>
                        <tr>
                            <th>Alamat Penjual</th>
                            <td id="alamatpenjual"></td>
                        </tr>
                    </table>
                    <h4>B. Data Objek Pajak </h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140">Nomor Objek Pajak (NOP) PBB</th>
                            <td id="nop"></td>
                        </tr>
                        <tr>
                            <th>Letak tanah dan atau bangunan</th>
                            <td id="alamatop"></td>
                        </tr>
                        <tr>
                            <th>Provinsi</th>
                            <td id="propinsiop"></td>
                        </tr>
                        <tr>
                            <th>Kabupaten/Kota</th>
                            <td id="kotaop"></td>
                        </tr>
                        <tr>
                            <th>Kecamatan</th>
                            <td id="kecamatanop"></td>
                        </tr>
                        <tr>
                            <th>Kelurahan</th>
                            <td id="kelurahanop"></td>
                        </tr>
                        <tr>
                            <th>Jenis perolehan hak atas tanah dan atau bangunan</th>
                            <td id="jenisperolehan"></td>
                        </tr>
                        <tr>
                            <th>Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB</th>
                            <td id="nosertifikat"></td>
                        </tr>
                        <tr>
                            <th>Tanggal Sertifikat / SKBPN / Risalah Lelang / No. AJB</th>
                            <td id="tglsertifikat"></td>
                        </tr>
                        <tr>
                            <th>Nama PPAT</th>
                            <td id="nm_ppat"></td>
                        </tr>
                    </table>
                    <h4>C. PERHITUNGAN BPHTB TERUTANG</h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th colspan="2">1. Harga Transaksi / Nilai Pasar (Diisi luas tanah dan atau bangunan yang haknya diperoleh) </th>
                            <th width="150" id="nilaipasar"></th>
                        </tr>
                        <tr>
                            <td width="140">a. Luas Bumi</td><td colspan="2" id="luastanah"></td>
                        </tr>
                        <tr>
                            <td>b. Luas Bangunan</td><td colspan="2" id="luasbangunan"></td>
                        </tr>
                    </table>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th colspan="4">2. Dalam hal harga tidak diketahui/tidak jelas/lebih rendah dari NJOP maka </th>
                        </tr>
                        <tr>
                            <th>Uraian</th>
                            <th>Luas</th>
                            <th>NJOP PBB / m<sup>2</sup></th>
                            <th>Luas X NJOP PBB / m<sup>2</sup></th>
                        </tr>
                        <tr>
                            <td>Tanah (Bumi)</td>
                            <td id="luastanah1"></td>
                            <td id="njoptanah"></td>
                            <td id="luasnjoptanah"></td>
                        </tr>
                        <tr>
                            <td>Bangunan</td>
                            <td id="luasbangunan1"></td>
                            <td id="njopbangunan"></td>
                            <td id="luasnjopbangunan"></td>
                        </tr>
                        <tr>
                            <td colspan="2"></td>
                            <td>NJOP PBB</td>
                            <td id="njoptotal"></td>
                        </tr>
                    </table>
                    <h4>D. PENGHITUNGAN BPHTB ( Hanya diisi berdasarkan penghitungan Wajib Pajak )</h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140" colspan="2">Nilai Perolehan Objek Pajak ( NPOP )</th>
                            <td id="npop"></td>
                        </tr>
                        <tr>
                            <th width="140" colspan="2">Nilai Perolehan Objek Pajak Tidak Kena Pajak ( NPOPTKP )</th>
                            <td id="npoptkp"></td>
                        </tr>
                        <tr>
                            <th width="140" colspan="2">Nilai Perolehan Objek Pajak Kena Pajak ( NPOPKP )</th>
                            <td id="npopkp"></td>
                        </tr>
                        <tr>
                            <th width="140" colspan="2">Bea Perolehan Hak atas Tanah dan Bangunan yang terutang</th>
                            <td id="bphtb_terutang"></td>
                        </tr>
                        <tr>
                            <th width="140" colspan="2">Pengenaan 50% karena waris / hibah wasiat / pemberian hak pengelolaan *)</th>
                            <td id="nilai_pengenaan"></td>
                        </tr>
                        <tr>
                            <th width="140" colspan="2">Bea Perolehan Hak atas Tanah dan Bangunan yang harus dibayar</th>
                            <td id="nilaibphtb"></td>
                        </tr>
                    </table>
                    <h4>E. Jumlah Setoran berdasarkan</h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140" colspan="2">Penghitungan Wajib Pajak</th>
                        </tr>
                        <tr>
                            <th width="140">Jumlah Yang Disetor</th>
                            <td id="nilaibphtb1"></td>
                        </tr>
                        <tr>
                            <th width="140">Terbilang</th>
                            <td id="terbilangbphtb"></td>
                        </tr>
                    </table>
                    <h4>F. Dokumen Pendukung</h4>
                    <hr>
                    <div id="dokumen"></div>
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>

<!-- DETAIL INFO -->
<div class="modal fade" id="bphtb-info" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header">
                <h4 class="modal-title">DETAIL INFORMASI </h4>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped table-hover">
                    <tr>
                        <th width="140">Pesan</th>
                        <td id="pesan_verifikasi" style="white-space: pre-wrap"></td>
                    </tr>
                    <tr>
                        <th>Tanggal Verifikasi</th>
                        <td id="tgl_verifikasi"></td>
                    </tr>
                    <tr>
                        <th>NIP Pemroses</th>
                        <td id="nip_approve"></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- EDIT PPAT dan AJB -->
<div class="modal fade" id="bphtb-update" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header">
                <h4 class="modal-title">EDIT PPAT & AJB</h4>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{url('wp/bphtb/update_ajb')}}" id="update_ajb" enctype="multipart/form-data">
                    @csrf
                    <label class="form-label" id="ppat-label"></label>
                    <div class="input-group">
                        <select id="ppat" name="ppat" class="form-control" style="width: 100%;"></select>
                        <input type="hidden" name="sspdbphtbid" id="sspdbphtbid">
                    </div>
                    <label class="form-label">Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB <span class="col-red">*</span></label>
                    <div class="input-group">
                        <div class="form-line">
                            <input type="text" class="form-control" name="nosertifikat" id="edit_nosertifikat" placeholder="Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB" required>
                        </div>
                    </div>
                    <label class="form-label">Tanggal Sertifikat / SKBPN / Risalah Lelang / No. AJB <span class="col-red">*</span></label>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="datepicker form-control" name="tglsertifikat" id="edit_tglsertifikat" placeholder="Tanggal Sertifikat / SKBPN / Risalah Lelang / No. AJB" required>
                        </div>
                    </div>
                    <div class="loadajb text-center">
                        <img src="{{asset('images/loads.gif')}}">
                    </div>
                    <div class="dokumenajb">
                        <div class="row clearfix">
                            <div class="col-xs-3">
                                <img src="" class="img-responsive thumbnail" id="dokumen_photo156" style="max-width: 100%; max-height: 100px; cursor: pointer;" onclick="upload_dokumen('156');">
                                <input type="file" name="dokumen156" id="dokumen156" style="display: none;" accept="image/*;capture=camera" required />
                            </div>
                            <div class="col-xs-9">
                                <a href="javascript:void(0);" onclick="upload_dokumen('156');" id="dokumen-text"></a><br>
                                <span id="filename_dokumen156"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-xs-12">
                            <button type="submit" class="btn btn-lg btn-primary waves-effect pull-right" id="update_ajb-button">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Loader Modal -->
<div class="modal fade" id="modal-loader" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{asset('images/loader.gif')}}"><br>
                Mohon Menunggu.. <br>
                Sedang Mengunggah Dokumen dan Menyimpan Data..
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- Select2 -->
<link rel="stylesheet" href="{{ asset('ext/select2/css/select2.min.css') }}">
<!-- Bootstrap Material Datetime Picker Css -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" />
@endpush

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/jquery.dataTables.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
<!-- Select2 -->
<script src="{{ asset('ext/select2/js/select2.full.min.js') }}"></script>
<!-- Moment Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<!-- Bootstrap Material Datetime Picker Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<!-- Custom JS -->
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<!-- Custom JS -->
<script type="text/javascript">
    $(function() {
        $('#objek-table').DataTable({
            dom: '<"col-md-6"l><"col-md-6"f>rt<"col-md-6"i><"col-md-6"p>',
            responsive: true,
            order: [[ 0, "desc" ]],
            "language": {
               "lengthMenu": "Menampilkan _MENU_ Per Halaman",
               "zeroRecords": "Tidak ada data",
               "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
               "infoEmpty": "Tidak ada data",
               "search": "Pencarian:",
               "paginate": {
                   "previous": "Halaman Sebelumnya",
                   "next": "Halaman Selanjutnya",
               },
           },
        });

        $('#bayar-table').DataTable({
            dom: '<"col-md-6"l><"col-md-6"f>rt<"col-md-6"i><"col-md-6"p>',
            responsive: true,
            order: [[ 0, "desc" ]],
            "language": {
               "lengthMenu": "Menampilkan _MENU_ Per Halaman",
               "zeroRecords": "Tidak ada data",
               "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
               "infoEmpty": "Tidak ada data",
               "search": "Pencarian:",
               "paginate": {
                   "previous": "Halaman Sebelumnya",
                   "next": "Halaman Selanjutnya",
               },
           },
        });

        $('.datepicker').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            clearButton: true,
            weekStart: 1,
            time: false
        });

        $('#update_ajb').validate({
            ignore: [],
            highlight: function (input) {
                console.log(input);
                $(input).parents('.form-line').addClass('error');
            },
            unhighlight: function (input) {
                $(input).parents('.form-line').removeClass('error');
            },
            errorPlacement: function (error, element) {
                $(element).parents('.input-group').append(error);
                $(element).parents('.form-group').append(error);
            },
            invalidHandler: function(event, validator) {
                swal("Perhatian", "Kolom bertanda (*) harus diisi!", "error");
            },
            submitHandler: function(form){
                $('#bphtb-update').modal('hide');
                $('#modal-loader').modal({backdrop: 'static', keyboard: false});
                form.submit();
            }
        });
    })

    function detail_bphtb(id) {
        $('.action'+id).hide();
        $('.loader'+id).show();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('wp/bphtb/detail') }}",
            success: function(data) {
                // A
                $('#namawp').html(data.namawp);
                $('#nikwp').html(data.nikwp);
                $('#npwpwp').html(data.npwpwp);
                $('#alamatwp').html(data.alamatwp);
                $('#propinsiwp').html(data.propinsiwp);
                $('#kotawp').html(data.kotawp);
                $('#kecamatanwp').html(data.kecamatanwp);
                $('#kelurahanwp').html(data.kelurahanwp);
                $('#namapenjual').html(data.namapenjual);
                $('#alamatpenjual').html(data.alamatpenjual);
                // B
                $('#nop').html(data.nop);
                $('#alamatop').html(data.alamatop);
                $('#propinsiop').html(data.propinsiop);
                $('#kotaop').html(data.kotaop);
                $('#kecamatanop').html(data.kecamatanop);
                $('#kelurahanop').html(data.kelurahanop);
                $('#jenisperolehan').html(data.jenisperolehan);
                $('#nosertifikat').html(data.nosertifikat);
                $('#tglsertifikat').html(data.tglsertifikat);
                $('#nm_ppat').html(data.nm_ppat);
                // C
                $('#nilaipasar').html(data.nilaipasar);
                $('#luastanah').html(data.luastanah);
                $('#luasbangunan').html(data.luasbangunan);
                $('#luastanah1').html(data.luastanah);
                $('#luasbangunan1').html(data.luasbangunan);
                $('#njoptanah').html(data.njoptanah);
                $('#njopbangunan').html(data.njopbangunan);
                $('#luasnjoptanah').html(data.luasnjoptanah);
                $('#luasnjopbangunan').html(data.luasnjopbangunan);
                $('#njoptotal').html(data.njoptotal);
                $('#npop').html(data.npop);
                $('#npopkp').html(data.npopkp);
                $('#npoptkp').html(data.npoptkp);
                $('#bphtb_terutang').html(data.bphtb_terutang);
                $('#nilai_pengenaan').html(data.nilai_pengenaan);
                $('#nilaibphtb').html(data.nilaibphtb);
                $('#nilaibphtb1').html(data.nilaibphtb);
                $('#terbilangbphtb').html(data.terbilangbphtb);
                $('#dokumen').html(data.dokumen);
                $('#bphtb-detail').modal('show');
                $('.action'+id).show();
                $('.loader'+id).hide();
            },
            error: function(data) {
                $('.action'+id).show();
                $('.loader'+id).hide();
                console.log(data);
            }
        });
    }

    function detail_info(id) {
        $('.action'+id).hide();
        $('.loader'+id).show();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('wp/bphtb/detail') }}",
            success: function(data) {
                $('#pesan_verifikasi').html(data.pesan_verifikasi);
                $('#tgl_verifikasi').html(data.tgl_verifikasi);
                $('#nip_approve').html(data.nip_approve);
                $('#bphtb-info').modal('show');
                $('.action'+id).show();
                $('.loader'+id).hide();
            },
            error: function(data) {
                $('.action'+id).show();
                $('.loader'+id).hide();
                console.log(data);
            }
        });
    }

    var update_status = function(id) {
        swal({
            title: "Apakah Anda Yakin?",
            text: "Setelah data diproses, SSPD BPHTB akan diperiksa oleh Petugas.",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Saya Yakin!",
            cancelButtonText: "Batal",
            showLoaderOnConfirm: true,
            closeOnConfirm: false
        }, function () {
            $('#update_status'+id).submit();
        });
    }

    var delete_bphtb = function(id) {
        swal({
            title: "Apakah Anda Yakin?",
            text: "Akan menghapus data BPHTB ini.",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Saya Yakin!",
            cancelButtonText: "Batal",
            showLoaderOnConfirm: true,
            closeOnConfirm: false
        }, function () {
            $('#delete_bphtb'+id).submit();
        });
    }

    // Pembayaran

    function cekpembayaran(id, kodedaftar) {
        $('.action'+id).hide();
        $('.loader'+id).show();
        $.ajax({
            url: "{{url('wp/bphtb/cekpembayaran')}}",
            data: {_token: '{{ csrf_token() }}', kodedaftar:kodedaftar},
            type: 'POST',
            dataType: 'json',
            success: function(data) {
                if (data.valid) {
                    swal({
                        title: "Berhasil!",
                        text: data.message,
                        type: 'success',
                    }, function() {
                        location.reload();
                    });
                } else {
                    swal("Gagal!", data.message, "error");
                }
                $('.action'+id).show();
                $('.loader'+id).hide();
            },
            error: function(data) {
                $('.action'+id).show();
                $('.loader'+id).hide();
                console.log(data);
            }
        });
    }

    function inputntpd(sspdbphtbid) {
        $('#sspdbphtbid').val(sspdbphtbid);
        $('#input-ntpd').modal('show');
    }

    function cekpembayaranrtgs() {
        ntpd = $('#ntpd').val();
        sspdbphtbid = $('#sspdbphtbid').val();
        if (ntpd) {
            $('.action'+id).hide();
            $('.loader'+id).show();
            $.ajax({
                url: "{{url('wp/bphtb/cekpembayaranrtgs')}}",
                data: {_token: '{{ csrf_token() }}', ntpd:ntpd, sspdbphtbid:sspdbphtbid},
                type: 'POST',
                dataType: 'json',
                success: function(data) {
                    if (data.valid) {
                        swal("Berhasil!", data.message, "success");
                        setInterval(function(){
                            location.reload();
                        }, 1000);
                    } else {
                        swal("Gagal!", data.message, "error");
                    }
                    $('.action'+id).show();
                    $('.loader'+id).hide();
                },
                error: function(data) {
                    $('.action'+id).show();
                    $('.loader'+id).hide();
                    console.log(data);
                }
            });
        } else {
            swal("NTPD", "Wajib Diisi!", "error");
        }
    }

    $('#ppat').select2({
        placeholder: "Ketik Nama PPAT / Notaris",
        minimumInputLength: 2,
        allowClear: true,
        ajax: {
            url: "{{ url('/select_ppat_bpn') }}",
            dataType: 'json',
            data: function (params) {
                return {
                    q: $.trim(params.term)
                };
            },
            processResults: function (data) {
                return {
                    results: data
                };
            },
            cache: true
        }
    });

    function editppatajb(id,no_sk_ppat,nm_ppat,nosertifikat,tglsertifikat,jenisperolehanbphtbid) {
        $('#sspdbphtbid').val(id);
        $('#edit_nosertifikat').val(nosertifikat);
        $('#edit_tglsertifikat').val(tglsertifikat);
        console.log(nosertifikat, tglsertifikat);
        var jenis = ['1', '2', '3', '4', '6', '7', '10', '11', '12', '13'];
        if (jenis.indexOf(jenisperolehanbphtbid) >= 0) {
            $('#ppat').attr('required', true);
            $('#ppat-label').html('PPAT / Notaris (Data Realtime dari BPN) <span class="col-red">*</span>');
        } else {
            $('#ppat').attr('required', false);
            $('#ppat-label').html('PPAT / Notaris (Data Realtime dari BPN)');
        }
        if (nm_ppat && no_sk_ppat) {
            var newData = {
                id: no_sk_ppat+' ]===[ '+nm_ppat,
                text: nm_ppat
            };
            var newOption = new Option(newData.text, newData.id, false, false);
            $('#ppat').append(newOption).trigger('change');
        }
        $('.dokumenajb').hide();
        $('.loadajb').show();
        $.ajax({
            url: "{{url('wp/bphtb/get_dokumen_ajb')}}",
            data: {_token: '{{ csrf_token() }}', id:id},
            type: 'POST',
            dataType: 'json',
            success: function(data) {
                $('#dokumen_photo156').attr('src', data.src);
                $('#filename_dokumen156').html('<a href="'+data.url+'" target="_blank">'+data.dokumen+'</a>');
                $('#dokumen-text').html('<strong>'+data.dokumen_name+' <span class="col-red">*</span></strong>');
                if (data.dokumen != 'no-image.jpg') {
                    $('#dokumen156').attr('required', false);
                }
                $('.dokumenajb').show();
                $('.loadajb').hide();
            },
            error: function(data) {
                $('.dokumenajb').show();
                $('.loadajb').hide();
                console.log(data);
            }
        });
        $('#bphtb-update').modal('show');
    }

    var kirim_berkas = function(id,jenisperolehanbphtbid,nm_ppat,nosertifikat,tglsertifikat) {
        if (nosertifikat == '' || tglsertifikat == '') {
            swal("Wajib Diisi!", "Tanggal dan Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB wajib diisi!", "error");
        } else {
            var jenis = ['1', '2', '3', '4', '6', '7', '10', '11', '12', '13'];
            if (jenis.indexOf(jenisperolehanbphtbid) >= 0 && nm_ppat == '') {
                swal("Wajib Diisi!", "Nama PPAT, Tanggal dan Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB wajib diisi!", "error");
            } else {
                swal({
                    title: "Apakah Anda Yakin?",
                    text: "Setelah berkas dikirim, Data PPAT dan Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB tidak dapat diedit kembali.",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Ya, Saya Yakin!",
                    cancelButtonText: "Batal",
                    showLoaderOnConfirm: true,
                    closeOnConfirm: false
                }, function () {
                    $.ajax({
                        url: "{{url('wp/bphtb/get_dokumen_ajb')}}",
                        data: {_token: '{{ csrf_token() }}', id:id},
                        type: 'POST',
                        dataType: 'json',
                        success: function(data) {
                            if (data.dokumen != 'no-image.jpg') {
                                $('#kirim_berkas'+id).submit();
                            } else {
                                swal("Wajib Diisi!", "Dokumen AJB yang sudah dinomorkan harus di upload!", "error");
                            }
                        },
                        error: function(data) {
                            console.log(data);
                        }
                    });
                });
            }
        }
    }

    var kirim_ulang_kode = function(id) {
        swal({
            title: "Apakah Anda Yakin?",
            text: "Ingin meminta Kode Verifikasi yang baru.",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Saya Yakin!",
            cancelButtonText: "Batal",
            showLoaderOnConfirm: true,
            closeOnConfirm: false
        }, function () {
            $('#kirim_berkas'+id).submit();
        });
    }

    var input_kode = function(id) {
        swal({
            title: "Input Kode Verifikasi!",
            text: "Silahkan masukkan Kode Verifikasi yang telah dikirim ke email Anda:",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Submit!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Kode Verifikasi"
        }, function (inputValue) {
            $('#kodeverifikasi'+id).val(inputValue);
            $('#input_kode'+id).submit();
        });
    }

    var ajukan_tte = function(id) {
        swal({
            title: "Apakah Anda Yakin?",
            text: "Setelah data diajukan untuk penandatanganan secara digital, maka dokumen akan ditandatangani secara digital oleh petugas.",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Saya Yakin!",
            cancelButtonText: "Batal",
            showLoaderOnConfirm: true,
            closeOnConfirm: false
        }, function () {
            $('#ajukan_tte'+id).submit();
        });
    }

    var simpan_bphtb = function(id,jenisperolehanbphtbid,nm_ppat,nosertifikat,tglsertifikat) {
        if (nosertifikat == '' || tglsertifikat == '') {
            swal("Wajib Diisi!", "Tanggal dan Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB wajib diisi!", "error");
        } else {
            var jenis = ['1', '2', '3', '4', '6', '7', '10', '11', '12', '13'];
            if (jenis.indexOf(jenisperolehanbphtbid) >= 0 && nm_ppat == '') {
                swal("Wajib Diisi!", "Nama PPAT, Tanggal dan Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB wajib diisi!", "error");
            } else {
                swal({
                    title: "Apakah Anda Yakin?",
                    text: "Setelah data disimpan, Data PPAT dan Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB tidak dapat diedit kembali.",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Ya, Saya Yakin!",
                    cancelButtonText: "Batal",
                    showLoaderOnConfirm: true,
                    closeOnConfirm: false
                }, function () {
                    $('#simpan_bphtb'+id).submit();
                });
            }
        }
    }

    function upload_dokumen(id) {
        $('#dokumen'+id).trigger('click');
        $('#dokumen'+id).change(function() {
            readURL(this, id)
        })
    }

    function isImage(ext) {
        switch (ext.toLowerCase()) {
        case 'jpg':
        case 'jpeg':
        // case 'gif':
        // case 'bmp':
        case 'png':
        case 'pdf':
        // case 'xls':
        // case 'xlsx':
            //etc
            return true;
        }
        return false;
    }

    function readURL(input, id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                filename = $('#dokumen'+id).val();
                var parts = filename.split('.');
                var ext = parts[parts.length - 1];
                if (!isImage(ext)) {
                    swal("Perhatian", "File yang di input tidak sesuai ketentuan (JPG, JPEG, PNG, PDF).", "error");
                    $('#dokumen'+id).val('');
                    $('#dokumen_photo'+id).attr('src', "{{asset('images/no-image.jpg')}}");
                    $('#filename_dokumen'+id).html('');
                } else {
                    if (input.files[0].size > 3145728) {
                        swal("Perhatian", "File yang di input tidak boleh lebih dari 3MB.", "error");
                    } else {
                        if (ext == 'xls' || ext == 'xlsx') {
                            $('#dokumen_photo'+id).attr('src', "{{asset('images/excel.png')}}");
                        } else if (ext == 'pdf') {
                            $('#dokumen_photo'+id).attr('src', "{{asset('images/pdf.png')}}");
                        } else {
                            $('#dokumen_photo'+id).attr('src', e.target.result);
                        }
                        filename = $('#dokumen'+id).val();
                        $('#filename_dokumen'+id).html(filename);
                    }
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
