@extends('layouts.homebsb')
@section('title')
    <div class="row clearfix">
        <div class="col-md-12 m-b-0">
            <h1 class="font-24">{{$title}}</h1>
        </div>
    </div>
@endsection

@section('content')
@include('common.status')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <?php
                $activehome = empty(Session::get('tabactive')) ? 'active' : '';
                $activepelayanan = Session::get('tabactive') == 'pelayanan' ? 'active' : '';
                ?>
                <ul class="nav nav-tabs tab-nav-right col-blue" role="tablist">
                    <li class="{{$activehome}}"><a href="#objekpajak" data-toggle="tab" class="col-blue"><i class="far fa-list-alt"></i>&nbsp;&nbsp;Objek Pajak</a></li>
                    <li><a href="#pembayaran" data-toggle="tab" class="col-blue"><i class="fas fa-hand-holding-usd"></i>&nbsp;&nbsp;Histori Pembayaran</a></li>
                    <li class="{{$activepelayanan}}"><a href="#pelayanan" data-toggle="tab" class="col-blue"><i class="far fa-comments"></i>&nbsp;&nbsp;Pelayanan</a></li>
                    @if(!isset($objects['pesan']))
                    @foreach($objects as $object)
                    <!-- @if($object['NOPD'] == "B 3887 THC" || $object['NOPD'] == "B 1995 R" || $object['NOPD'] == "B 4645 BRO" ) -->
                    <!-- <li><a href="#pelayanan" data-toggle="tab" class="col-blue"><i class="far fa-comments"></i>&nbsp;&nbsp;Lapor Jual</a></li> -->
                    <!-- @endif -->
                    @endforeach
                    @endif
                </ul>
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade in {{$activehome}}" id="objekpajak">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover dataTable" id="kendaraan-table">
                                <thead>
                                    <tr>
                                        <th width="20">No</th>
                                        <th>No. Polisi</th>
                                        <th>Nama Pemilik</th>
                                        <th>Status Pajak</th>
                                        <th>Status Blokir</th>
                                        <th>Masa Pajak</th>
                                        <th width="80">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!isset($objects['pesan']))
                                        @foreach($objects as $object)
                                            <tr>
                                                <td></td>
                                                <td>{{$object['NOPD']}}</td>
                                                <td>{{$object['NAMA']}}</td>
                                                <td>{{$object['STATUS_BDU']}}</td>
                                                <td>{{$object['STATUS_BLOKIR']}}</td>
                                                <td>{{fdate($object['MASA_PAJAK'])}}</td>

                                                <td class="text-center">
                                                    <a href="javascript:void(0);" title="detail" onclick="detail_object('{{ $object['NOPD'] }}');" id="waitingState-{{$object['NOPD']}}"><i class="glyphicon glyphicon-th-list"></i></a>
                                                    <img src="{{asset('images/loads.gif')}}" alt="Loading" style="display:none;" id="loadingState-{{$object['NOPD']}}">
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane fade in" id="pembayaran">
                        <div class="row clearfix">
                            <div class="col-md-12">
                                <label class="form-label" for="user-group">Nomor Kendaraan</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="nopol" class="form-control show-tick" data-live-search="true" id="nop" onchange="update_dtpembayaran();">
                                            <option selected disabled>-- Pilih Objek --</option>
                                            @if(!isset($objects['pesan']))
                                                @foreach($objects as $object)
                                                    <option value="{{$object['NOPD']}}">{{$object['NOPD']}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover dataTable" id="pembayaran-table" width="100%">
                                <thead>
                                    <tr>
                                        <th width="20">No</th>
                                        <th>Nama</th>
                                        <th>Alamat</th>
                                        <th>Merek</th>
                                        <th>Type</th>
                                        <th>PKB Pokok</th>
                                        <th>PKB Denda</th>
                                        <th>Tanggal Pembayaran</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane fade in {{$activepelayanan}}"  id="pelayanan">
                        <span id="container-button-add-detail-pelayanan"></span>
                        <div class="row clearfix">
                            <div class="col-md-12">
                                <label class="form-label" for="user-group">Jenis Pelayanan</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="pelayananid" class="form-control show-tick" data-live-search="true" onchange="update_dtpelayanan();" id="pelayananid">
                                            <option value="" disabled>--- Pilih Jenis Pelayanan ---</option>
                                            @if(count($jenisPelayanan))
                                                @foreach($jenisPelayanan as $pelayanan)
                                                    <option value="{{$pelayanan->pelayananid}}">{{$pelayanan->pelayananid}} - {{$pelayanan->pelayanan}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div id="dt-lp">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover dataTable" id="pelayanan-table" width="100%">
                                            <thead>
                                                <tr>
                                                <th width="20">No</th>
                                                <th>No. Kendaraan</th>
                                                <th>Tanggal Penyerahan</th>
                                                <th>Nama Pembeli</th>
                                                <th>Status</th>
                                                <th width="80">Keterangan</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div id="dt-skp" style="display: none;">
                                <div class="col-md-12">
                                    <a class="btn btn-info pull-right" href="{{ url('wp/pkb/checkskp') }}">Tambah Pelayanan SKP</a>
                                </div>
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover dataTable" id="pelayanan-table-skp" width="100%">
                                            <thead>
                                                <tr>
                                                <!-- <th width="20">No</th> -->
                                                <th>No. Kendaraan</th>
                                                <th>Nama  Wajib Pajak</th>
                                                <th>Tanggal Permohonan</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            @if(count($dpel))
                                                @foreach($dpel as $dpels)
                                                    <tr>
                                                        <!-- <td></td> -->
                                                        <td>B {{$dpels->nopol_wp}}</td>
                                                        <td>{{$dpels->nama_wp}}</td>
                                                        <td>{{$dpels->tglsubmit}}</td>
                                                        <td>{{$dpels->keterangan}}</td>

                                                        <td class="text-center">
                                                        @if($dpels->mp_status == 2)
                                                        <!-- <a href="javascript:void(0);" title="detail" onclick="detail_skp('{{ $dpels->nopol_wp }}');" id="waitingState-{{$dpels->nopol_wp}}"><i class="glyphicon glyphicon-th-list"></i></a>
                                                        <img src="{{asset('images/loads.gif')}}" alt="Loading" style="display:none;" id="loadingState-{{$dpels->nopol_wp}}"> -->
                                                        <a href="{{url('wp/pkb/detail_pelayanan_skp/'.$dpels->id)}}" title='Detail' id='waitingState-{{$dpels->id}}' ><i class='glyphicon glyphicon-th-list'></i></a>
                                                        @elseif($dpels->mp_status == 4 || $dpels->mp_status == 5)
                                                        <a href="javascript:void(0);" onclick="modal_cetak_skp('{{ $dpels->id }}');" title="Cetak Berkas"><i class="glyphicon glyphicon-print"></i></a>
                                                        <!-- <a href="{{url('wp/pkb/cetak_skp/'.$dpels->id)}}" class="btn btn-warning btn-block">Cetak Berkas</a> -->
                                                        @elseif($dpels->mp_status == 3)
                                                        <a href="{{url('wp/pkb/edit_pelayanan_skp/'.$dpels->id)}}" title="Ubah Berkas"><i class="glyphicon glyphicon-pencil"></i></a>
                                                        &nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" onclick="message_pelayanan_skp('{{ $dpels->id }}');" title="Pesan Petugas"><i class="glyphicon glyphicon-envelope"></i></a>
                                                        @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============== MODAL DIALOGUE ==================== -->

<!-- DETAIL OBJECT -->
<div class="modal fade" id="pkb-detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">SURAT PENDAFTARAN OBJEK PAJAK DAERAH (SPOD) - PAJAK KENDARAAN BERMOTOR </h4>
            </div>
            <div class="modal-body">
                <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                <h4 class="text-center">JALAN ABDUL MUIS NO.66 TELP. 3865580-85 Fax. 3865788 Jakarta 10160</h4>
                <hr>
                <p>
                    <h4>I. Data Wajib Pajak </h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140">Nama Wajib Pajak</th>
                            <td> {{ $user->nama }} </td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td> {{ $user->alamat }}</td>
                        </tr>
                        <tr>
                            <th>Kodya/Kabupaten</th>
                            <td {{ $user->kabkot }}</td> </tr> <tr>
                            <th>Kecamatan</th>
                            <td> {{ $user->kecamatan }}</td>
                        </tr>
                        <tr>
                            <th>Kelurahan</th>
                            <td> {{ $user->kelurahan }}</td>
                        </tr>
                        <tr>
                            <th>No. Telp/Fax</th>
                            <td> {{ $user->telp }}</td>
                        </tr>
                        <tr>
                            <th>NIK / NPWP</th>
                            <td> {{ $user->nik_npwp_nokehakiman }}</td>
                        </tr>
                    </table>
                    <h4>II. Data Objek Pajak </h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                        <tr>
                            <th>No. Pol</th>
                            <td class="modal_detail" id="nopol"></td>
                        </tr>
                        <tr>
                            <th>Nama Pemilik</th>
                            <td class="modal_detail" id="nama"></td>
                        </tr>
                        <tr>
                            <th>Merek</th>
                            <td class="modal_detail" id="merek"></td>
                        </tr>
                        <tr>
                            <th>Type</th>
                            <td class="modal_detail" id="type"></td>
                        </tr>
                        <tr>
                            <th>Alamat Objek Pajak</th>
                            <td class="modal_detail" id="alamat_op"></td>
                        </tr>
                        <tr>
                            <th>Kepemilikan Ke</th>
                            <td class="modal_detail" id="kepemilikan_ke"></td>
                        </tr>
                        <tr>
                            <th>Nilai Jual</th>
                            <td class="modal_detail" id="nilai_jual"></td>
                        </tr>
                        <tr>
                            <th>Tahun Buat</th>
                            <td class="modal_detail" id="tahun_buat"></td>
                        </tr>
                        <tr>
                            <th>Status Blokir</th>
                            <td class="modal_detail" id="status_blokir"></td>
                        </tr>
                        <tr>
                            <th>Status Tunggakan</th>
                            <td class="modal_detail" id="status_bdu"></td>
                        </tr>
                        <tr>
                            <th>CC</th>
                            <td class="modal_detail" id="cc"></td>
                        </tr>
                        <tr>
                            <th>Masa Pajak</th>
                            <td class="modal_detail" id="masa_pajak"></td>
                        </tr>
                        </tr>
                    </table>
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>

<!-- DETAIL SKP -->
<div class="modal fade" id="pkb-detail-skp" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">SURAT PENDAFTARAN OBJEK PAJAK DAERAH (SPOD) - PAJAK KENDARAAN BERMOTOR </h4>
            </div>
            <div class="modal-body">
                <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                <h4 class="text-center">JALAN ABDUL MUIS NO.66 TELP. 3865580-85 Fax. 3865788 Jakarta 10160</h4>
                <hr>
                <p>
                    <h4>I. Data Wajib Pajak </h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140">Nama Wajib Pajak</th>
                            <td> {{ $user->nama }} </td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td> {{ $user->alamat }}</td>
                        </tr>
                        <tr>
                            <th>Kodya/Kabupaten</th>
                            <td {{ $user->kabkot }}</td> </tr> <tr>
                            <th>Kecamatan</th>
                            <td> {{ $user->kecamatan }}</td>
                        </tr>
                        <tr>
                            <th>Kelurahan</th>
                            <td> {{ $user->kelurahan }}</td>
                        </tr>
                        <tr>
                            <th>No. Telp/Fax</th>
                            <td> {{ $user->telp }}</td>
                        </tr>
                        <tr>
                            <th>NIK / NPWP</th>
                            <td> {{ $user->nik_npwp_nokehakiman }}</td>
                        </tr>
                    </table>
                    <h4>II. Data Objek Pajak </h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                        <tr>
                            <th>No. Pol</th>
                            <td class="modal_detail_skp" id="nopol_wp"></td>
                        </tr>
                        <tr>
                            <th>Nama Pemilik</th>
                            <td class="modal_detail_skp" id="nama_wp"></td>
                        </tr>
                        <tr>
                            <th>Merek</th>
                            <td class="modal_detail_skp" id="merek"></td>
                        </tr>
                        <tr>
                            <th>Type</th>
                            <td class="modal_detail_skp" id="type"></td>
                        </tr>
                        <tr>
                            <th>Alamat Objek Pajak</th>
                            <td class="modal_detail_skp" id="alamat_wp"></td>
                        </tr>
                        <tr>
                            <th>Kepemilikan Ke</th>
                            <td class="modal_detail_skp" id="kepemilikan_ke_wp"></td>
                        </tr>
                        <tr>
                            <th>Nilai Jual</th>
                            <td class="modal_detail_skp" id="nilai_jual_wp"></td>
                        </tr>
                        <tr>
                            <th>Tahun Buat</th>
                            <td class="modal_detail_skp" id="tahun_buat_wp"></td>
                        </tr>
                        <tr>
                            <th>Status Blokir</th>
                            <td class="modal_detail_skp" id="status_blokir_wp"></td>
                        </tr>
                        <tr>
                            <th>Status Tunggakan</th>
                            <td class="modal_detail_skp" id="status_bdu_wp"></td>
                        </tr>
                        <tr>
                            <th>CC</th>
                            <td class="modal_detail_skp" id="cc_wp"></td>
                        </tr>
                        <tr>
                            <th>Masa Pajak</th>
                            <td class="modal_detail_skp" id="masa_pajak_wp"></td>
                        </tr>
                        </tr>
                    </table>
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>

<!-- DETAIL INFO -->
<div class="modal fade" id="message-info" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Pesan dari Petugas</h4>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped table-hover">
                    <tr>
                        <th width="140">Pesan</th>
                        <td id="pesan_verifikasi"></td>
                    </tr>
                    <tr>
                        <th>Tanggal Verifikasi</th>
                        <td id="tgl_verifikasi"></td>
                    </tr>
                    <tr>
                        <th>NIP Petugas</th>
                        <td id="nip_approve"></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="skp-cetak" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">BERKAS - SKP </h4>
            </div>
            <div class="modal-body">
                <h5 class="text-center col-black">Tunjukkan berkas berikut ke loket penagihan / SKP di Samsat yang sesuai dengan Domisili wajib pajak!</h5>
                <hr>
                <p>
                    <h5>Silahkan download berkas dibawah ini</h5>
                    <hr>
                    <div id="keterangan"></div>
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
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
                Mohon Menunggu..<br>
                Sedang Mengambil Data..
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
@endpush

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/jquery.dataTables.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Custom JS -->


<script type="text/javascript">
    $(function() {
        var t = $('#kendaraan-table').DataTable({
            dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
            responsive: true,
            columnDefs: [{
                searchable: false,
                orderable: false,
                targets: 0
            }],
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
        t.on('order.dt search.dt', function() {
            t.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();
        update_dtpembayaran();
        pelayananid = '{{Session::get('pelayananid')}}';
        $('#pelayananid').val(pelayananid);
        $('#pelayananid').selectpicker('refresh');
        update_dtpelayanan();
    })

    var table = $('#pembayaran-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        serverSide: true,
        processing: true,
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
        ajax: {
            url: "{{url('get_dtempty')}}",
            dataType: "json",
            type: "POST",
            data: {
                _token: "{{csrf_token()}}"
            }
        },
        columns: [{
                data: "no",
                searchable: false,
                orderable: false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                data: "nama"
            },
            {
                data: "alamat"
            },
            {
                data: "merek"
            },
            {
                data: "type"
            },
            {
                data: "pkbpk"
            },
            {
                data: "pkbdd"
            },
            {
                data: "tglbay"
            },
        ]
    });

    $('#pelayanan-table').on('processing.dt', function ( e, settings, processing ) {
        if (processing) {
            $('#modal-loader').modal({backdrop: false});
        } else {
            $('#modal-loader').modal('hide');
        }
    });

    var tablePelayanan = $('#pelayanan-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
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
        columns: [{
                data: "no",
                searchable: false,
                orderable: false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                data: "nopol"
            },
            {
                data: "tgl_penyerahan"
            },
            {
                data: "nama_pembeli"
            },
            {
                data: "status"
            },
            {
                data: "keterangan",
                searchable: false,
                orderable: false,
                className: "text-center"
            }
        ]
    });

    $('#pelayanan-table-skp').on('processing.dt', function ( e, settings, processing ) {
        if (processing) {
            $('#modal-loader').modal({backdrop: false});
        } else {
            $('#modal-loader').modal('hide');
        }
    });

    // var tablePelayananskp = $('#pelayanan-table-skp').DataTable({
    //     dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
    //     responsive: true,
    //     "language": {
    //        "lengthMenu": "Menampilkan _MENU_ Per Halaman",
    //        "zeroRecords": "Tidak ada data",
    //        "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
    //        "infoEmpty": "Tidak ada data",
    //        "search": "Pencarian:",
    //        "paginate": {
    //            "previous": "Halaman Sebelumnya",
    //            "next": "Halaman Selanjutnya",
    //        },
    //    },
    //     columns: [{
    //             data: "no",
    //             searchable: false,
    //             orderable: false,
    //             render: function(data, type, row, meta) {
    //                 return meta.row + meta.settings._iDisplayStart + 1;
    //             }
    //         },
    //         {
    //             data: "nopol_wp"
    //         },
    //         {
    //             data: "nama_wp"
    //         },
    //         {
    //             data: "tglpermohonan"
    //         },
    //         {
    //             data: "status"
    //         }
    //     ]
    // });

    var tablePelayananskp = $('#pelayanan-table-skp').DataTable({
            dom: '<"col-md-6"l><"col-md-6"f>rt<"col-md-6"i><"col-md-6"p>',
            responsive: true,
            order: [ 2, "desc" ]
    });


    function update_dtpembayaran() {
        nop = $('#nop').val();
        table.ajax.url("{{url('wp/pkb/get_dtpembayaran/')}}/" + nop).load();
    }

    function update_dtpelayanan() {
        var pelayananid = $('#pelayananid').val();
        if (pelayananid == 155) {
            $('#modal-loader').modal({backdrop: 'static', keyboard: false});
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    pelayananid: pelayananid,
                    _token: '{{ csrf_token() }}',
                },
                url: "{{url('wp/pkb/get_dtpelayanan')}}",
                success: function(data) {
                    $('#dt-lp').show();
                    $('#dt-skp').hide();
                    tablePelayanan.clear();
                    tablePelayanan.rows.add(data);
                    tablePelayanan.draw();
                    $('#modal-loader').modal('hide');
                },
                error: function(data) {
                    $('#modal-loader').modal('hide');
                    console.log(data);
                }
            });
        } else if(pelayananid == 157){
            $('#modal-loader').modal({backdrop: 'static', keyboard: false});
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    pelayananid: pelayananid,
                    _token: '{{ csrf_token() }}',
                },
                url: "{{url('wp/pkb/get_dtpelayananskp')}}",
                success: function(data) {
                    $('#dt-lp').hide();
                    $('#dt-skp').show();
                    // tablePelayananskp.clear();
                    tablePelayananskp.data;
                    // tablePelayananskp.draw();
                    $('#modal-loader').modal('hide');
                },
                error: function(data) {
                    $('#modal-loader').modal('hide');
                    console.log(data);
                }
            });
        } else {
            tablePelayanan.clear().draw();
            // tablePelayananskp.clear().draw();
        }
    }
    function detail_skp(nopol) {
        $('#waitingState-' + nopol).hide();
        $('#loadingState-' + nopol).show();
        $('.modal_detail_skp').html('');
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                nopol: nopol,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('wp/pkb/detail_skp')}}",
            success: function(data) {
                console.log(data);
                $('#nopol_wp').html(data.NOPD);
                $('#nama_wp').html(data.NAMA);
                $('#merek').html(data.merk);
                $('#type').html(data.type);
                $('#alamat_wp').html(data.ALAMAT_OP);
                $('#kepemilikan_ke_wp').html(data.KEPEMILIKAN_KE);
                $('#nilai_jual_wp').html(data.NILAI_JUAL);
                $('#tahun_buat_wp').html(data.TAHUN_BUAT);
                $('#status_bdu_wp').html(data.STATUS_BDU);
                $('#status_blokir_wp').html(data.STATUS_BLOKIR);
                $('#cc_wp').html(data.CC);
                $('#masa_pajak_wp').html(data.MASA_PAJAK);
                $('#pkb-detail-skp').modal('show');
                $('#waitingState-' + nopol).show();
                $('#loadingState-' + nopol).hide();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function update_dtpelayananskp() {
        var pelayananid = $('#pelayananid').val();
        if (pelayananid == 157) {
            $('#modal-loader').modal({backdrop: 'static', keyboard: false});
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    pelayananid: pelayananid,
                    _token: '{{ csrf_token() }}',
                },
                url: "{{url('wp/pkb/get_dtpelayananskp')}}",
                success: function(data) {
                    tablePelayananskp.clear();
                    tablePelayananskp.rows.add(data);
                    tablePelayananskp.draw();
                    $('#modal-loader').modal('hide');
                },
                error: function(data) {
                    $('#modal-loader').modal('hide');
                    console.log(data);
                }
            });
        } else {
            tablePelayananskp.clear().draw();
        }
    }

    function detail_object(nopol) {
        $('#waitingState-' + nopol).hide();
        $('#loadingState-' + nopol).show();
        $('.modal_detail').html('');
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                nopol: nopol,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('wp/pkb/detail')}}",
            success: function(data) {
                console.log(data);
                $('#nopol').html(data.nopol);
                $('#nama').html(data.nama);
                $('#merek').html(data.merk);
                $('#type').html(data.type);
                $('#alamat_op').html(data.ALAMAT_OP);
                $('#kepemilikan_ke').html(data.KEPEMILIKAN_KE);
                $('#nilai_jual').html(data.NILAI_JUAL);
                $('#tahun_buat').html(data.TAHUN_BUAT);
                $('#status_bdu').html(data.STATUS_BDU);
                $('#status_blokir').html(data.STATUS_BLOKIR);
                $('#cc').html(data.CC);
                $('#masa_pajak').html(data.MASA_PAJAK);
                $('#pkb-detail').modal('show');
                $('#waitingState-' + nopol).show();
                $('#loadingState-' + nopol).hide();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function tambah(detailNopol) {

        window.location.replace("{{url('wp/pkb/laporjual')}}/"+detailNopol);
    }

    function approve_pelayanan(id){
        swal({
            title: "Kirim Permohonan",
            text: "Apakah anda yakin?",
            showCancelButton: true,
            closeOnConfirm: false,
            buttons: true,
            showLoaderOnConfirm: true,
            confirmButtonText: "Ya",
            cancelButtonText: "Tidak",
        }, function(inputValue) {
            if (inputValue === false) return false;
            $.ajax({
                    type: "POST",
                    dataType: 'json',
                    data: {
                        id: id,
                        _token: '{{ csrf_token() }}',
                    },
                    url: "{{url('wp/pkb/approve_pelayanan')}}"
                })
                .done(function(res) {
                    swal({
                        title: "Berhasil!",
                        text: res.text,
                        type: res.type,
                    }, function() {
                        update_dtpelayanan();
                        // window.location.replace("{{url('wp/pkb')}}/");
                    })
                })
                .error(function(res) {
                    swal("Oops", "Gagal terkoneksi dengan server!", "error");
                });
        });
    }

    function delete_pelayanan(id){
        swal({
            title: "Hapus Permohonan",
            text: "Apakah anda yakin?",
            showCancelButton: true,
            closeOnConfirm: false,
            buttons: true,
            type: "warning",
            showLoaderOnConfirm: true,
            confirmButtonText: "Ya",
            cancelButtonText: "Tidak",
        }, function(inputValue) {
            if (inputValue === false) return false;
            $.ajax({
                    type: "POST",
                    dataType: 'json',
                    data: {
                        id: id,
                        _token: '{{ csrf_token() }}',
                    },
                    url: "{{url('wp/pkb/delete_pelayanan')}}"
                })
                .done(function(res) {
                    swal({
                        title: "Berhasil!",
                        text: res.text,
                        type: res.type,
                    }, function() {
                        update_dtpelayanan();
                        // window.location.replace("{{url('wp/pkb')}}/");
                    })
                })
                .error(function(res) {
                    swal("Oops", "Gagal terkoneksi dengan server!", "error");
                });
        });
    }

    function kirim_ulang_kode(id) {
        $('#loader'+id).show();
        $('#action'+id).hide();
        $.ajax({
            url: '{{url("wp/pkb/kirim_ulang_kode")}}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}', id:id
            },
            dataType: 'json',
        })
        .done(function(data) {
            swal("Data Berhasil Dikirim", "", "success");
            $('#loader'+id).hide();
            $('#action'+id).show();
        })
        .fail(function(data) {
            console.log(data);
            $('#loader'+id).hide();
            $('#action'+id).show();
        });
    }

    var input_kode = function(id) {
        swal({
            title: "Kode Verifikasi!",
            text: "Input kode verifikasi dari OTP yang dikirimkan ke email anda",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Setuju",
            cancelButtonText: "Batal",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Kode Verifikasi"
        }, function (inputValue) {
            if (inputValue === false) return false;
            if (inputValue === "") {
                swal.showInputError("Kode Verifikasi harus diisi"); return false
            }
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', id: id, kodeverifikasi: inputValue},
                url: '{{url("wp/pkb/input_kode")}}',
                success: function(data) {
                    if (data.status == 'success') {
                        swal("Berhasil!", data.message, "success");
                        update_dtpelayanan();
                    } else {
                        swal("Whoops!", data.message, "error");
                    }
                },
                error: function(data) {
                    console.log(data);
                }
            });
        });
    }

    function message_pelayanan(id) {

        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('wp/pkb/message_pelayanan') }}",
            success: function(data) {
                //console.log(data)
                $('#pesan_verifikasi').html(data.keterangan);
                $('#tgl_verifikasi').html(data.tgl);
                $('#nip_approve').html(data.petugas);
                $('#message-info').modal('show');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }
    function message_pelayanan_skp(id) {

        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('wp/pkb/message_pelayanan_skp') }}",
            success: function(data) {
                //console.log(data)
                $('#pesan_verifikasi').html(data.keterangan);
                $('#tgl_verifikasi').html(data.tgl);
                $('#nip_approve').html(data.petugas);
                $('#message-info').modal('show');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }
    function modal_cetak_skp(id) {
        $('.action'+id).hide();
        $('.loader'+id).show();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('wp/pkb/modal_cetak_skp/') }}",
            success: function(data) {
                // A
                console.log(data);
                $('#keterangan').html(data.keterangan);
                $('#skp-cetak').modal('show');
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


</script>
@endpush
