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
                <ul class="nav nav-tabs tab-nav-right col-blue" role="tablist">
                    <li class="active"><a href="#objekpajak" data-toggle="tab" class="col-blue"><i class="far fa-list-alt"></i>&nbsp;&nbsp;Objek Pajak</a></li>
                    <li><a href="#pembayaran" data-toggle="tab" class="col-blue"><i class="fas fa-hand-holding-usd"></i>&nbsp;&nbsp;Pembayaran</a></li>
                </ul>
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade in active" id="objekpajak">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover dataTable" id="pat-table">
                                <thead>
                                    <tr>
                                        <th width="20">No</th>
                                        <th>NOPD</th>
                                        <th>Nama Wajib Pajak</th>
                                        <th>VAKREG</th>
                                        <th>Alamat</th>
                                        <th>Luah</th>
                                        <th width="80">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(count($objects))
                                        @foreach($objects as $object)
                                            <tr>
                                                <td></td>
                                                <td>{{$object->nopd}}</td>
                                                <td>{{$object->nama_wp}}</td>
                                                <td>{{$object->vakreg}}</td>
                                                <td>{{$object->alamat_op}}</td>
                                                <td>{{$object->luah}}</td>

                                                <td class="text-center">
                                                    <a href="javascript:void(0);" title="detail" onclick="detail_object('{{ $object->nopd }}');" id="waitingState-{{$object->nopd}}"><i class="glyphicon glyphicon-th-list"></i></a>
                                                    <img src="{{asset('images/loads.gif')}}" alt="Loading" style="display:none;" id="loadingState-{{$object->nopd}}">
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
                                <label class="form-label" for="user-group">Nama Objek Pajak</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="nopd" class="form-control show-tick" data-live-search="true" id="nopd" onchange="update_dtpembayaran();">
                                            @if(count($objects))
                                                @foreach($objects as $object)
                                                    <option value="{{$object->nopd}}">{{$object->nama_wp}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover dataTable" id="pembayaran-table" width="100%">
                                        <thead>
                                            <tr>
                                                <th width="20">No</th>
                                                <th>Nomor SKPD</th>
                                                <th>Bulan SKPD</th>
                                                <th>Tahun SKPD</th>
                                                <th>VAKREG</th>
                                                <th>Alamat Objek</th>
                                                <th>Nilai Ketetapan</th>
                                                <th>Status Bayar</th>
                                                <th width="80">Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane fade in" id="pelaporan">
                        <div class="row clearfix">
                            <div class="col-md-12">
                                <label class="form-label" for="user-group">Nama Objek Pajak</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="nopd" class="form-control show-tick" data-live-search="true" id="nopd" onchange="update_dtpembayaran();">
                                            @if(count($objects))
                                                @foreach($objects as $object)
                                                    <option value="{{$object->nopd}}">{{$object->nopd}} - {{$object->nama_wp}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover dataTable" id="pelaporan-table" width="100%">
                                        <thead>
                                            <tr>
                                                <th width="20">No</th>
                                                <th>Nomor SKPD</th>
                                                <th>Bulan SKPD</th>
                                                <th>Tahun SKPD</th>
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

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============== MODAL DIALOGUE ==================== -->

<!-- DETAIL OBJECT -->
<div class="modal fade" id="pat-detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header">
                <h4 class="modal-title">SURAT PENDAFTARAN OBJEK PAJAK DAERAH (SPOD) - {{$title}} </h4>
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
                            <th>VAKREG</th>
                            <td id="vakreg"></td>
                        </tr>
                        <tr>
                            <th>Nama Wajib Pajak</th>
                            <td id="nama_wp"></td>
                        </tr>
                        <tr>
                            <th>Alamat Objek Pajak</th>
                            <td id="alamat_op"></td>
                        </tr>
                        <tr>
                            <th>Luah</th>
                            <td id="luah"></td>
                        </tr>
                        <tr>
                            <th>NOPD</th>
                            <td id="no_pajak_daerah"></td>
                        </tr>
                        <tr>
                            <th>Kantor Tempat Pelayanan Verifikasi</th>
                            <td id="unitkerja"></td>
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
        var t = $('#pat-table').DataTable({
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
    })

    var table = $('#pembayaran-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        serverSide: true,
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
            {data: "nomor_skpd"},
            {data: "bulan_skpd"},
            {data: "tahun_skpd"},
            {data: "vakreg"},
            {data: "alamat_objek"},
            {data: "pajak_terutang"},
            {data: "status_bayar"},
            {data: "keterangan",searchable: false,orderable: false}
        ]
    });

    // var table = $('#pelaporan-table').DataTable({
    //     dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
    //     responsive: true,
    //     serverSide: true,
    //     ajax: {
    //         url: "{{url('get_dtempty')}}",
    //         dataType: "json",
    //         type: "POST",
    //         data: {
    //             _token: "{{csrf_token()}}"
    //         }
    //     },
    //     columns: [{
    //             data: "no",
    //             searchable: false,
    //             orderable: false,
    //             render: function(data, type, row, meta) {
    //                 return meta.row + meta.settings._iDisplayStart + 1;
    //             }
    //         },
    //         {data: "nomor_skpd"},
    //         {data: "bulan_skpd"},
    //         {data: "tahun_skpd"},
    //         {text: "<a style='margin: 0 15px 0 0;' href='javascript:void(0);'><i class='glyphicon glyphicon-edit'></i></a><a href='javascript:void(0);'><i class='glyphicon glyphicon-print'></i></a>"}
    //     ]
    // });

    function update_dtpembayaran() {
        nopd = $('#nopd').val();
        table.ajax.url("{{url('wp/pat/get_dtpembayaran/')}}/" + nopd).load();
    }

    function detail_object(nopd) {
        $('#waitingState-' + nopd).hide();
        $('#loadingState-' + nopd).show();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                nopd: nopd,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('wp/pat/detail')}}",
            success: function(data) {
                $('#vakreg').html(data.vakreg);
                $('#nama_wp').html(data.nama_wp);
                $('#alamat_op').html(data.alamat_op);
                $('#luah').html(data.luah);
                $('#no_pajak_daerah').html(data.nopd);
                $('#unitkerja').html(data.unitkerja);
                $('#pat-detail').modal('show');
                $('#waitingState-' + nopd).show();
                $('#loadingState-' + nopd).hide();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }
</script>
@endpush
