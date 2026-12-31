@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">PBB-KB</h1>
    </div>
</div>
@endsection

@section('content')
@include('common.status')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <ul class="nav nav-tabs tab-nav-right col-blue" role="tablist">
                    <li class="active"><a href="#objekpajak" data-toggle="tab" class="col-blue"><i class="far fa-list-alt"></i>&nbsp;&nbsp;Objek Pajak</a></li>
                    <li><a href="#pembayaran" data-toggle="tab" class="col-blue"><i class="fas fa-hand-holding-usd"></i>&nbsp;&nbsp;Pembayaran</a></li>
                    <li><a href="#pelaporan" data-toggle="tab" class="col-blue"><i class="fas fa-file-alt"></i>&nbsp;&nbsp;Pelaporan</a></li>
                    <li><a href="#pelayanan" data-toggle="tab" class="col-blue"><i class="far fa-comments"></i>&nbsp;&nbsp;Pelayanan</a></li>
                </ul>
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade in active" id="objekpajak">
                        <div class="row clearfix">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover dataTable" id="global-table">
                                    <thead>
                                        <tr>
                                            <th width="20">No</th>
                                            <th>Nomor Objek Pajak</th>
                                            <th>NPWPD</th>
                                            <th>Nama Objek Pajak</th>
                                            <th>Alamat Objek Pajak</th>
                                            <th width="80">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(count($objects))
                                            @foreach($objects as $object)
                                            @php
                                                $nopHasQoute = '\''.$object->nop.'\'';
                                            @endphp
                                            <tr>
                                                <td></td>
                                                <td>{{$object->nop}}</td>
                                                <td>{{$object->npwp}}</td>
                                                <td>{{$object->nama_op}}</td>
                                                <td>{{$object->alamat_op}}</td>
                                                <td class="text-center">
                                                    <a href="javascript:void(0);" title="detail" onclick="detail_object('{{ $object->nop }}');" id="waitingStateSp2d-"><i class="glyphicon glyphicon-th-list"></i></a>
                                                    <img src="{{asset('images/loads.gif')}}" alt="Loading" style="display:none;" id="loadingStateSp2d-">
                                                </td>
                                            </tr>
                                            @endforeach
                                         @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane fade in" id="pembayaran">
                        <div id="pembayaran_setoran" class="pull-right"></div>
                        <div class="row clearfix">
                            <div class="col-md-12">
                                <label class="form-label" for="user-group">Nama Objek Pajak</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select class="form-control show-tick" data-live-search="true" id="nop" onchange="update_dtpembayaran();">
                                            @if(count($objects))
                                                @foreach($objects as $object)
                                                    <option value="{{$object->nop}}">[{{ $object->nop }}] {{$object->nama_op}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="row clearfix">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover dataTable" id="pembayaran-data-table" width="100%">
                                            <thead>
                                                <tr>
                                                    <th width="20">No</th>
                                                    <th>No Ketetapan </th>
                                                    <th>Jenis</th>
                                                    <th>Masa Pajak</th>
                                                    <th>Tahun Pajak</th>
                                                    <th>Jatuh Tempo</th>
                                                    <th>Jumlah</th>
                                                    <th>Status Pembayaran</th>
                                                    <th width="80">Keterangan</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane fade in" id="pelaporan">
                        <span id="container-button-add-detail-pelaporan"></span>
                        <div class="row clearfix">
                            <div class="col-md-12">
                                <label class="form-label" for="user-group">Nama Objek Pajak</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select class="form-control show-tick" data-live-search="true" id="detail-objek-pelaporan-nop" onchange="updateDataTablePelaporan();">
                                            @if(count($objects))
                                                @foreach($objects as $object)
                                                    <option value="{{$object->nop}}">[{{ $object->nop }}] {{$object->nama_op}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover dataTable" id="pelaporan-data-table" width="100%">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Tanggal Input</th>
                                                <th>Nomor Objek Pajak</th>
                                                <th>Masa Pajak</th>
                                                <th>Tahun Pajak</th>
                                                <th>Status</th>
                                                <th width="80">Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane fade in" id="pelayanan">
                        <p> ..... </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============== MODAL DIALOGUE ==================== -->

<!-- CEK NTPD -->
<div class="modal fade" id="cek-ntpd-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-small" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4>CEK NTPD</h4>
            </div>
            <div class="modal-body">
                <div class="form-line">
                    <input type="text" class="form-control" id="cek-ntpd-value">
                    <input type="hidden" id="cek-ntpd-kodebayar-value">
                    <input type="hidden" id="masapajak-value">
                    <input type="hidden" id="tahunpajak-value">
                    <input type="hidden" id="nop-value">
                    <input type="hidden" id="jumlah-value">
                    <input type="hidden" id="jenissetoran-value">
                    <input type="hidden" id="sspdid-value">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="saveCekNtpdValue()" class="btn bg-blue col-white btn-link waves-effect">CEK</button>
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>

<!-- DETAIL OBJECT -->
<div class="modal fade" id="global-detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">DETAIL OBJEK PAJAK DAERAH - Pajak PBB-KB</h4>
            </div>
            <div class="modal-body">
                <div id="loader-detail-object" class="text-center">
                    <img src="{{asset('images/loader.gif')}}"><br>
                </div>

                <div id="data-detail-object">
                    <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                    <h4 class="text-center">JALAN ABDUL MUIS NO.66 TELP. 3865580-85 Fax. 3865788 Jakarta 10160</h4>
                    <hr>
                    <p>
                        <h4>I. Data Wajib Pajak </h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th width="140">Nama Wajib Pajak</th>
                                <td>{{ auth()->user()->nama }}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ auth()->user()->alamat }}</td>
                            </tr>
                            <tr>
                                <th>Kodya/Kabupaten</th>
                                <td> {{ auth()->user()->kabkot }}</td>
                            </tr>
                            <tr>
                                <th>Kecamatan</th>
                                <td>{{ auth()->user()->kecamatan }}</td>
                            </tr>
                            <tr>
                                <th>Kelurahan</th>
                                <td>{{ auth()->user()->kelurahan }}</td>
                            </tr>
                            <tr>
                                <th>No. Telp/Fax</th>
                                <td>{{ auth()->user()->telp }}</td>
                            </tr>
                            <tr>
                                <th>NIK / NPWP</th>
                                <td>{{ auth()->user()->nik_npwp_nokehakiman }}</td>
                            </tr>
                        </table>
                        <h4>II. Data Objek Pajak </h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th>Nama Pemilik</th>
                                <td id="namawp"></td>
                            </tr>
                            <tr>
                                <th>Alamat Pemilik</th>
                                <td id="alamatwp"></td>
                            </tr>
                            <tr>
                                <th>Nama Objek Pajak</th>
                                <td id="namaop"></td>
                            </tr>
                            <tr>
                                <th>Alamat Objek Pajak</th>
                                <td id="alamatop"></td>
                            </tr>
                            <tr>
                                <th>NPWPD</th>
                                <td id="npwp"></td>
                            </tr>
                            <tr>
                                <th>Klasifikasi</th>
                                <td id="klasifikasi"></td>
                            </tr>
                            <tr>
                                <th>Kantor Tempat Pelayanan Verifikasi</th>
                                <td id="unit-kerja"></td>
                            </tr>
                        </table>
                    </p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>

<!-- DETAIL PELAPORAN MODAL -->
<div class="modal fade" id="detail-pelaporan-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div id="loader-detail" class="text-center">
                    <img src="{{asset('images/loader.gif')}}"><br>
                </div>
                <div id="data-detail">
                    <h4 class="modal-title" style="text-align: center; font-size: 25px; padding-bottom: 50px;">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>
                        BADAN PENDAPATAN DAERAH <br>
                        <span style="font-size: 19px; margin-top: 10px; display: inline-block;">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</span>
                    </h4>
                    <table class="table table-bordered table-striped table-hover" id="append-select">
                        <tr>
                            <th width="309">Tahun Pajak<span style="color: red;">*</span></th>
                            <td id="tahun-pajak"></td>
                        </tr>
                        <tr>
                            <th width="309">Masa Pajak<span style="color: red;">*</span> </th>
                            <td id="masa-pajak"></td>
                        </tr>
                    </table>

                    <hr>

                    <h4>I. Identitas Wajib Pajak :</h4>

                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th>Nama Wajib Pajak</th>
                            <td id="nama-wajib-pajak"> </td>
                        </tr>
                        <tr>
                            <th>Alamat Wajib Pajak</th>
                            <td id="alamat-wajib-pajak"> </td>
                        </tr>
                        <tr>
                            <th>NPWPD</th>
                            <td id="npwpd"> </td>
                        </tr>
                        <tr>
                            <th>NOPD</th>
                            <td id="nopd"> </td>
                        </tr>
                        <tr>
                            <th>Nama Objek/Usaha</th>
                            <td id="nama-objek-usaha"> </td>
                        </tr>
                        <tr>
                            <th>Alamat Objek Pajak</th>
                            <td id="alamat-objek-pajak"> </td>
                        </tr>
                        <tr>
                            <th>Kantor Tempat Pelayanan Verifikasi</th>
                            <td id="unit-kerja-pelaporan"> </td>
                        </tr>
                    </table>

                    <h4>II. Diisi Oleh Pengusaha :</h4>

                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="200">
                                <h4>Klasifikasi Usaha</h4>
                            </th>
                            <td id="klasifikasi-usaha"> </td>
                        </tr>
                    </table>

                    <div id="checkFasilitas">
                        <h4>Fasilitas</h4>

                        <table class="table table-bordered table-striped table-hover" style="width: 65% !important;">
                            <thead>
                                <tr>
                                    <th width="500">Nama :</th>
                                    <th width="200"></th>
                                    <th>Satuan</th>
                                </tr>
                            </thead>
                            <tbody id="fasilitas"></tbody>
                        </table>
                    </div>

                    <div id="pembayaran-pbbkb"></div>

                     <table class='table table-bordered table-striped table-hover' style='width: 100%;'>
                        <tr>
                            <th width='300'><h4 style="font-size: 16px;">TOTAL PEMUNGUTAN PBB-KB :</h4></th>
                            <td id="pemungutan-pbbkb" class="text-right font-bold" style="font-size: 18px;"> </td>
                        </tr>
                     </table>

                     <div id="data-pendukung"></div>

                </div>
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
                Mohon Menunggu.. <br>
                Sedang Menyiapkan Data..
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
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Jquery DataTable Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/jquery.dataTables.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Custom JS -->
<script type="text/javascript">
    $(function() {

        $('.currency').inputmask('decimal', {
            'alias': 'numeric',
            'groupSeparator': '.',
            'autoGroup': true,
            'digits': 0,
            'radixPoint': ",",
            'digitsOptional': false,
            'allowMinus': false
        });

        var global_table = $('#global-table').DataTable({
            dom: '"<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
            responsive: true,
            columnDefs: [{
                searchable: false,
                orderable: false,
                targets: 0
            }]
        });

        global_table.on('order.dt search.dt', function() {
            global_table.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        update_dtpembayaran();
        updateDataTablePelaporan();
    })

    var table = $('#pembayaran-data-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        serverSide: true,
        processing: true,
        responsive: true,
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
                data: "sspdid"
            },
            {
                data: "jenissetoran"
            },
            {
                data: "masapajak"
            },
            {
                data: "tahunpajak"
            },
            {
                data: "jatuh_tempo"
            },
            {
                data: "jumlah",
                className: "text-right"
            },
            {
                data: "status"
            },
            {
                data: "keterangan",
                searchable: false,
                orderable: false
            }
        ]
    });

    function update_dtpembayaran() {
        nop = $('#nop').val();
        if (nop) {
            $("#pembayaran_setoran").html('<a href="/wp/pbbkb/input_setoran_masa/' + nop + '" class="btn btn-primary waves-effect"> Input Setoran Pajak </a>');
        }
        table.ajax.url("{{url('wp/get_dtpembayaran/')}}/pbbkb/" + nop).load();
    }

    var dataTablePelaporan = $('#pelaporan-data-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        serverSide: true,
        processing: true,
        responsive: true,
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
                data: "tglentri"
            },
            {
                data: "nopd"
            },
            {
                data: "masapajak"
            },
            {
                data: "tahunpajak"
            },
            {
                data: "status"
            },
            {
                data: "keterangan",
                searchable: false,
                orderable: false
            }
        ]
    });
    function updateDataTablePelaporan() {
        detailObjekPelaporanNop = $('#detail-objek-pelaporan-nop').val();
        if (detailObjekPelaporanNop) {
            $("#container-button-add-detail-pelaporan").css("float", "right").html(
                '<a href="/wp/pbbkb/add-detail-pelaporan/' + detailObjekPelaporanNop + '" class="btn btn-info waves-effect" style="margin-right: 8px;"> Tambah </a>' +
                '<a href="/wp/pbbkb/mass_insert/" class="btn btn-info waves-effect">Tambah Massal</a>'
            );
        }
        dataTablePelaporan.ajax.url("{{url('/wp/pbbkb-data-table-pelaporan')}}/"+detailObjekPelaporanNop).load();
    }
    function triggerCekNtpdModal(kodebayar, nop, ntpd, jenissetoran, masapajak, tahunpajak, jumlah, sspdid) {
        $("#sspdid-value").val(sspdid);
        $("#tahunpajak-value").val(tahunpajak);
        $("#masapajak-value").val(masapajak);
        $("#jenissetoran-value").val(jenissetoran);
        $("#nop-value").val(nop);
        $("#jumlah-value").val(jumlah);
        $("#cek-ntpd-value").val(ntpd);
        $("#cek-ntpd-kodebayar-value").val(kodebayar);
        $('#cek-ntpd-modal').modal('show');
    }
    function saveCekNtpdValue() {
        var sspdidValue = $("#sspdid-value").val();
        var tahunpajakValue = $("#tahunpajak-value").val();
        var masapajakValue = $("#masapajak-value").val();
        var jenissetoranValue = $("#jenissetoran-value").val();
        var nopValue = $("#nop-value").val();
        var jumlahValue = $("#jumlah-value").val();
        var ntpdValue = $("#cek-ntpd-value").val();
        var kodebayarValue = $("#cek-ntpd-kodebayar-value").val();

        $.ajax({
                url: '/wp/cek-ntpd',
                type: 'POST',
                dataType: 'JSON',
                data: {
                    sspdid: sspdidValue,
                    tahunpajak: tahunpajakValue,
                    masapajak: masapajakValue,
                    jenissetoran: jenissetoranValue,
                    kodebayar: kodebayarValue,
                    nop: nopValue,
                    jumlah: jumlahValue,
                    ntpdValue: ntpdValue,
                    _token: '{{ csrf_token() }}'
                }
            })
            .done(function(data) {
                if (data.status == "error") {
                    swal("Gagal!", data.message, "error");
                } else {
                    $('#cek-ntpd-modal').modal('hide');
                    swal("Berhasil!", data.message, "success");
                }
            })
            .fail(function(data) {
                console.log(data);
            })
    }
    function kirimBerkas(id) {
        swal({
            title: "Apakah Anda yakin ingin Kirim Berkas ini?",
            text: "",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Kirim!",
            cancelButtonText: "Tidak!",
            closeOnConfirm: false
        }, function isCancel() {
            if(!isCancel) return;
            $.ajax({
                    url: '/wp/pbbkb/kirim-berkas-pelaporan/'+ id,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                    },
                    dataType: 'json',
                })
                .done(function(data) {
                    swal("Berkas Berhasil Dikirim!", "", "success");
                    location.reload();
                })
                .fail(function(data) {
                    console.log(data);
                });
        });
    }
    function hapusPelaporan(id) {
        swal({
            title: "Apakah Anda yakin ingin menghapus Laporan ini?",
            text: "",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Hapus!",
            cancelButtonText: "Tidak!",
            closeOnConfirm: false
        }, function isDelete() {
            if (!isDelete) return;
            $.ajax({
                url: '/wp/pbbkb/' + id + '/hapus-pelaporan',
                type: 'DELETE',
                dataType: 'json',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function() {
                    swal("Laporan Berhasil Dihapus!", "", "success");
                    location.reload();
                }
            });
        });
    }
    function detailPelaporan(nop, id, masapajak, tahunpajak) {
        $('#detail-pelaporan-modal').modal('show');
        $('#waitingStateDetailPelaporan-' + id).hide();
        $('#loadingStateDetailPelaporan-' + id).show();
        $('#loader-detail').show();
        $('#data-detail').hide();
        $.ajax({
            type: "GET",
            dataType: 'json',
            url: "/wp/pbbkb/detail-pelaporan/" + nop + "/" + id + "/" + masapajak + "/" + tahunpajak,
            success: function(data) {
                $("#tahun-pajak").html(data.msptpdsp2d.tahunpajak);
                $("#masa-pajak").html(bulan(data.msptpdsp2d.masapajak));
                $("#nama-wajib-pajak").html(data.object.nama_wp);
                $("#alamat-wajib-pajak").html(data.object.alamat_wp);
                $("#npwpd").html(data.object.npwp);
                $("#nopd").html(data.object.nop);
                $("#nama-objek-usaha").html(data.object.nama_op);
                $("#alamat-objek-pajak").html(data.object.alamat_op);
                $("#klasifikasi-usaha").html(data.object.klasifikasi);
                $("#unit-kerja-pelaporan").html(data.msptpdsp2d.ref_s_p2_d.kantor.unitkerja);

                if (data.checkFasilitas.length == 0) {
                    $("#checkFasilitas").css('display', 'none');
                } else {
                    $("#checkFasilitas").css('display', 'block');
                    $("#fasilitas").html(data.trFasilitas)
                }

                $("#pembayaran-pbbkb").html(data.dataPembayarans);

                $("#pemungutan-pbbkb").html(data.pemungutanPbbkb);

                $("#data-pendukung").html(data.dataPendukungs);

                $('#detail-pelaporan-modal').modal('show');

                $('#waitingStateDetailPelaporan-' + id).show();
                $('#loadingStateDetailPelaporan-' + id).hide();

                $('#loader-detail').hide();
                $('#data-detail').show();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }
    function detail_pelaporan(nop) {
        window.location.href = '/wp/pbbkb/' + nop + '/pelaporan';
    }

    function kirimUlangKode(id) {
        $('#loader'+id).show();
        $('#action'+id).hide();
        $.ajax({
            url: '{{url("/wp")}}/pbbkb/'+'kirim-ulang-kode-pelaporan'+'/'+id,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
            },
            dataType: 'json',
        })
        .done(function(data) {
            swal("Data Berhasil Dikirim!", "", "success");
            $('#loader'+id).hide();
            $('#action'+id).show();
        })
        .fail(function(data) {
            console.log(data);
            $('#loader'+id).hide();
            $('#action'+id).show();
        });
    }

    var inputKode = function(id) {
        swal({
            title: "Input Kode Verifikasi!",
            text: "Dengan ini saya setuju dengan ketentuan dan persyaratan yang berlaku!",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Saya Setuju!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Kode Verifikasi"
        }, function (inputValue) {
            if (inputValue === false) return false;
            if (inputValue === "") {
                swal.showInputError("Kode Verifikasi harus diisi!"); return false
            }
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', id: id, keterangan: inputValue},
                url: '{{url("/wp")}}/pbbkb/'+'input-kode-verifikasi-pelaporan'+'/'+id,
                success: function(data) {
                    if (data.status == 'success') {
                        swal("Berhasil!", data.message, "success");
                        updateDataTablePelaporan();
                    } else {
                        swal("Yaaaahh!", data.message, "error");
                    }
                },
                error: function(data) {
                    console.log(data);
                }
            });
        });
    }

    function clean_number(numb) {
        var x = parseInt(String(numb).replace(/\./gi, ''));
        if (x > 0) {
            return x;
        } else {
            return 0;
        }
    }
    function detail_object(nop) {
        var totalObjects = {{ count($objects) }}

        var waiting = $('#waitingStateSp2d-').hide();
        var loading = $('#loadingStateSp2d-').show();

        $('#loader-detail-object').show();
        $('#data-detail-object').hide();
        $('#global-detail').modal('show');
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                _token: '{{ csrf_token() }}',
                nop: nop
            },
            url: "{{url('wp/detail-object')}}",
            success: function(data) {
                $('#namawp').html(data.nama_wp);
                $('#alamatwp').html(data.alamat_wp);
                $('#npwpwp').html(data.npwp);
                $('#nikwp').html(data.alamat_wp);
                $('#propinsiwp').html(data.propinsiwp);
                $('#kotawp').html(data.kotawp);
                $('#kecamatanwp').html(data.kecamatanwp);
                $('#kelurahanwp').html(data.kelurahanwp);

                $('#namaop').html(data.nama_op);
                $('#alamatop').html(data.alamat_op);
                $('#npwp').html(data.npwp);
                $('#npwp-pelaporan').html(data.npwp);
                $('#klasifikasi').html(data.klasifikasi);
                $('#unit-kerja').html(data.unitkerja);

                $('#loader-detail-object').hide();
                $('#data-detail-object').show();

                $('#waitingStateSp2d-').show();
                $('#loadingStateSp2d-').hide();
            },
            error: function(data) {
                console.log(data)
            }
        });
    }
    function bulan(bulan) {
        switch (bulan) {
            case '1' || '01':
                return bulan = 'JANUARI';
                break;
            case '2' || '02':
                return bulan = 'FEBRUARI';
            case '3' || '03':
                return bulan = 'MARET';
            case '4' || '04':
                return bulan = 'APRIL';
            case '5' || '05':
                return bulan = 'MEI';
            case '6' || '06':
                return bulan = 'JUNI';
            case '7' || '07':
                return bulan = 'JULI';
            case '8' || '08':
                return bulan = 'AGUSTUS';
            case '9' || '09':
                return bulan = 'SEPTEMBER';
            case '10':
                return bulan = 'OKTOBER';
            case '11':
                return bulan = 'NOVEMBER';
            case '12':
                return bulan = 'DESEMBER';
            default:
        }
    }
</script>
@endpush
