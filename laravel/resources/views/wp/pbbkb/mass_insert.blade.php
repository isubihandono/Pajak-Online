@extends('layouts.homebsb')

@push('style')
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
@endpush
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24"> TAMBAH MASSAL - PBB-KB</h1>
    </div>
</div>
@endsection

@section('content')
@include('common.status')
@include('common.errors')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    PELAPORAN PAJAK SECARA MASSAL
                    <a href="{{url('wp/pbbkb/mass_insert/template')}}" class="btn btn-success waves-effect pull-right">Download Template</a>
                </h2>
            </div>
            <div class="body">
                <form action="{{url('wp/pbbkb/mass_insert/import')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="form-control" name="koderef" value="{{ $kode }}">
                    <label>Data Laporan</label>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="file" class="form-control" name="dataLaporan" value="{{old('dataLaporan')}}">
                            <small>Supported filetype xls, xlsx</small>
                        </div>
                    </div>
                    <label>Data Lampiran</label>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="file" class="form-control" name="dataLampiran" value="{{old('dataLampiran')}}">
                            <small>Supported filetype zip</small>
                        </div>
                    </div>
                    <input type="submit" value="Upload" class="btn btn-primary m-b-5 waves-effect">
                    <a class="btn btn-danger m-b-5 waves-effect" href="/wp/{{request()->segment(2)}}">Kembali</a>
                </form>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover dataTable" id="mass-table" width="100%">
                        <thead>
                            <tr>
                                <th width="20">ID</th>
                                <th>Entri By </th>
                                <th>Tanggal Entri</th>
                                <th>File Laporan</th>
                                <th>File Pendukung</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th>Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($objects as $data)
                            <tr>
                                <th>{{$data->id}}</th>
                                <th>{{$data->entriby}}</th>
                                <th>{{$data->tglentri}}</th>
                                <th>{!!$data->filelaporan!!}</th>
                                <th>{!!$data->filependukung!!}</th>
                                <th>{{$data->status}}</th>
                                <th>{{$data->keterangan}}</th>
                                <th>
                                    <a href="javascript:void(0);" title="detail" onclick="detail_object('{{ $data->id }}');" id="waitingState-{{$data->id}}"><i class="glyphicon glyphicon-th-list"></i></a>
                                    <img src="{{asset('images/loads.gif')}}" alt="Loading" style="display:none;" id="loadingState-{{$data->id}}">
                                </th>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="bulking-detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">DETAIL TAMBAH MASSAL</h4>
            </div>
            <div class="modal-body">
                <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                <h4 class="text-center">JALAN ABDUL MUIS NO.66 TELP. 3865580-85 Fax. 3865788 Jakarta 10160</h4>
                <hr>
                <p>
                    <h3>I. Hasil Input Master </h3>
                    <hr>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover dataTable" id="master-table" width="100%">
                            <thead>
                                <tr>
                                    <th>NOPD</th>
                                    <th>Masa Pajak</th>
                                    <th>Tahun Pajak</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <h3>II. Hasil Input Detail </h3>
                    <hr>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover dataTable" id="detail-table" width="100%">
                            <thead>
                                <tr>
                                    <th>NOPD</th>
                                    <th>Masa Pajak</th>
                                    <th>Tahun Pajak</th>
                                    <th>ID Jenis Pajak</th>
                                    <th>ID Fasilitas</th>
                                    <th>Volume</th>
                                    <th>Dpp</th>
                                    <th>PBB-KB</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <h3>III. Hasil Input Pendukung </h3>
                    <hr>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover dataTable" id="pendukung-table" width="100%">
                            <thead>
                                <tr>
                                    <th>NOPD</th>
                                    <th>Masa Pajak</th>
                                    <th>Tahun Pajak</th>
                                    <th>ID Pendukung</th>
                                    <th>Nama File</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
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
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>

<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>

<script>
    $(function() {
        var global_table = $('#mass-table').DataTable({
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
    })

    function detail_object(id) {
        $('#waitingState-' + id).hide();
        $('#loadingState-' + id).show();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                id: id,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('wp/detailbulkingPbbkb')}}",
            success: function(data) {
                $('#id').html(data.id);
                var table = $('#master-table').DataTable({
                    retrieve: true,
                    dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
                    data: data['master'],
                    columns: [
                        {data: "nopd"},
                        {data: "masapajak"},
                        {data: "tahunpajak"},
                    ]
                });
                $('#detail-table').DataTable({
                    retrieve: true,
                    dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
                    data: data['detail'],
                    columns: [
                        {data: "[].msptpd.nopd"},
                        {data: "[].msptpd.masapajak"},
                        {data: "[].msptpd.tahunpajak"},
                        {data: "[].idjenispbbkb"},
                        {data: "[].idfasilitas"},
                        {data: "[].volume"},
                        {data: "[].dpp"},
                        {data: "[].pbbkb"},
                    ]
                });
                $('#pendukung-table').DataTable({
                    retrieve: true,
                    dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
                    data: data['pendukung'],
                    columns: [
                        {data: "[].msptpd.nopd"},
                        {data: "[].msptpd.masapajak"},
                        {data: "[].msptpd.tahunpajak"},
                        {data: "[].idpendukung"},
                        {data: "[].filelampiran"},
                    ]
                });
                $('#bulking-detail').modal('show');
                $('#waitingState-' + id).show();
                $('#loadingState-' + id).hide();
            },
            error: function(data) {
                console.log(data);
                $('#waitingState-' + id).show();
                $('#loadingState-' + id).hide();
            }
        });
    }
</script>
@endpush
