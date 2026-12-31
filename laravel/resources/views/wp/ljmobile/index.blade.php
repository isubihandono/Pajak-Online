@extends('layouts.homebsb')
@section('title')
    <div class="row clearfix">
        <div class="col-md-12 m-b-0">
            <h1 class="font-20">{{$title}}</h1>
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
                $activepelayanan = empty(Session::get('tabactive')) == 'pelayanan' ? 'active' : '';
                ?>
                <ul class="nav nav-tabs tab-nav-right col-blue" role="tablist">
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
                            <!-- <div class="col-md-12"> -->
                                <!-- <div class="table-responsive">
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
                                </div> -->
                            <!-- </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade in {{$activepelayanan}}"  id="pelayanan">
                        <span id="container-button-add-detail-pelayanan"></span>
                        <div class="row clearfix">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover dataTable" id="pelayanan-table1" width="100%">
                                        <thead>
                                            <tr>
                                            <th width="20%">No</th>
                                            <th width="50%">No. Kendaraan</th>
                                            <th style="display:none;">Tanggal Penyerahan</th>
                                            <th style="display:none;">Nama Pembeli</th>
                                            <th style="display:none;">Status</th>
                                            <th style="display:none;">Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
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

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade in {{$activepelayanan}}"  id="pelayanan">
                        <span id="container-button-add-detail-pelayanan"></span>
                        <div class="row clearfix">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover dataTable" id="pelayanan-table2" width="100%">
                                        <thead>
                                            <tr>
                                            <th width="20">No</th>
                                            <th style="display:none;">No. Kendaraan</th>
                                            <th width="50%">Tanggal Penyerahan</th>
                                            <th style="display:none;">Nama Pembeli</th>
                                            <th style="display:none;">Status</th>
                                            <th style="display:none;">Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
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

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade in {{$activepelayanan}}"  id="pelayanan">
                        <span id="container-button-add-detail-pelayanan"></span>
                        <div class="row clearfix">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover dataTable" id="pelayanan-table3" width="100%">
                                        <thead>
                                            <tr>
                                            <th width="20">No</th>
                                            <th style="display:none;">No. Kendaraan</th>
                                            <th style="display:none;">Tanggal Penyerahan</th>
                                            <th width="50%">Nama Pembeli</th>
                                            <th style="display:none;">Status</th>
                                            <th style="display:none;">Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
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

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade in {{$activepelayanan}}"  id="pelayanan">
                        <span id="container-button-add-detail-pelayanan"></span>
                        <div class="row clearfix">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover dataTable" id="pelayanan-table4" width="100%">
                                        <thead>
                                            <tr>
                                            <th width="20">No</th>
                                            <th style="display:none;">No. Kendaraan</th>
                                            <th style="display:none;">Tanggal Penyerahan</th>
                                            <th style="display:none;">Nama Pembeli</th>
                                            <th width="50%">Status</th>
                                            <th style="display:none;">Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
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

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade in {{$activepelayanan}}"  id="pelayanan">
                        <span id="container-button-add-detail-pelayanan"></span>
                        <div class="row clearfix">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover dataTable" id="pelayanan-table5" width="100%">
                                        <thead>
                                            <tr>
                                            <th width="20">No</th>
                                            <th style="display:none;">No. Kendaraan</th>
                                            <th style="display:none;">Tanggal Penyerahan</th>
                                            <th style="display:none;">Nama Pembeli</th>
                                            <th style="display:none;">Status</th>
                                            <th width="50%">Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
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


<!-- Loader Modal -->
<div class="modal fade" id="modal-loader" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{asset('images/loader.gif')}}"><br>
                Bentar.. <br>
                Lagi nyiapin data..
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
    
    $('#pelayanan-table1').on('processing.dt', function ( e, settings, processing ) {
        if (processing) {
            $('#modal-loader').modal({backdrop: false});
        } else {
            $('#modal-loader').modal('hide');
        }
    });

    var tablePelayanan1 = $('#pelayanan-table1').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        // "language": {
        //    "lengthMenu": "Menampilkan _MENU_ Per Halaman",
        //    "zeroRecords": "Tidak ada data",
        //    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
        //    "infoEmpty": "Tidak ada data",
        //    "search": "Pencarian:",
        //    "paginate": {
        //        "previous": "Halaman Sebelumnya",
        //        "next": "Halaman Selanjutnya",
        //    },
    //    },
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
            }
        ]
    });

    var tablePelayanan2 = $('#pelayanan-table2').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        // "language": {
        //    "lengthMenu": "Menampilkan _MENU_ Per Halaman",
        //    "zeroRecords": "Tidak ada data",
        //    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
        //    "infoEmpty": "Tidak ada data",
        //    "search": "Pencarian:",
        //    "paginate": {
        //        "previous": "Halaman Sebelumnya",
        //        "next": "Halaman Selanjutnya",
        //    },
    //    },
        columns: [{
                data: "no",
                searchable: false,
                orderable: false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                data: "tgl_penyerahan"
            }
        ]
    });

    var tablePelayanan3 = $('#pelayanan-table3').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        // "language": {
        //    "lengthMenu": "Menampilkan _MENU_ Per Halaman",
        //    "zeroRecords": "Tidak ada data",
        //    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
        //    "infoEmpty": "Tidak ada data",
        //    "search": "Pencarian:",
        //    "paginate": {
        //        "previous": "Halaman Sebelumnya",
        //        "next": "Halaman Selanjutnya",
        //    },
    //    },
        columns: [{
                data: "no",
                searchable: false,
                orderable: false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                data: "nama_pembeli"
            }
        ]
    });

    var tablePelayanan4 = $('#pelayanan-table4').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        // "language": {
        //    "lengthMenu": "Menampilkan _MENU_ Per Halaman",
        //    "zeroRecords": "Tidak ada data",
        //    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
        //    "infoEmpty": "Tidak ada data",
        //    "search": "Pencarian:",
        //    "paginate": {
        //        "previous": "Halaman Sebelumnya",
        //        "next": "Halaman Selanjutnya",
        //    },
    //    },
        columns: [{
                data: "no",
                searchable: false,
                orderable: false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                data: "status"
            }
        ]
    });

    var tablePelayanan5 = $('#pelayanan-table5').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        // "language": {
        //    "lengthMenu": "Menampilkan _MENU_ Per Halaman",
        //    "zeroRecords": "Tidak ada data",
        //    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
        //    "infoEmpty": "Tidak ada data",
        //    "search": "Pencarian:",
        //    "paginate": {
        //        "previous": "Halaman Sebelumnya",
        //        "next": "Halaman Selanjutnya",
        //    },
    //    },
        columns: [{
                data: "no",
                searchable: false,
                orderable: false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                data: "keterangan",
                searchable: false,
                orderable: false,
                className: "text-center"
            }
        ]
    });

    function update_dtpembayaran() {
        nop = $('#nop').val();
        table.ajax.url("{{url('jaki/ljmobile/get_dtpembayaran/')}}/" + nop).load();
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
                url: "{{url('jaki/ljmobile/get_dtpelayanan')}}",
                success: function(data) {
                    tablePelayanan1.clear();
                    tablePelayanan1.rows.add(data);
                    tablePelayanan1.draw();
                    tablePelayanan2.clear();
                    tablePelayanan2.rows.add(data);
                    tablePelayanan2.draw();
                    tablePelayanan3.clear();
                    tablePelayanan3.rows.add(data);
                    tablePelayanan3.draw();
                    tablePelayanan4.clear();
                    tablePelayanan4.rows.add(data);
                    tablePelayanan4.draw();
                    tablePelayanan5.clear();
                    tablePelayanan5.rows.add(data);
                    tablePelayanan5.draw();
                    $('#modal-loader').modal('hide');
                },
                error: function(data) {
                    $('#modal-loader').modal('hide');
                    console.log(data);
                }
            });
        } else {
            tablePelayanan1.clear().draw();
            tablePelayanan2.clear().draw();
            tablePelayanan3.clear().draw();
            tablePelayanan4.clear().draw();
            tablePelayanan5.clear().draw();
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
            url: "{{url('jaki/ljmobile/detail')}}",
            success: function(data) {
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
        
        window.location.replace("{{url('jaki/ljmobile/laporjual')}}/"+detailNopol);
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
                    url: "{{url('jaki/ljmobile/approve_pelayanan')}}"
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
                    url: "{{url('jaki/ljmobile/delete_pelayanan')}}"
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
            url: '{{url("jaki/ljmobile/kirim_ulang_kode")}}',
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
                url: '{{url("jaki/ljmobile/input_kode")}}',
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
            url: "{{ url('jaki/ljmobile/message_pelayanan') }}",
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
    
</script>
@endpush
