@extends('layouts.homebsbpetugas')
@section('title', 'Pelayanan Pajak')

@section('content')
<!-- Basic Examples -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    LAPORAN PAJAK
                </h2>
                <ul class="header-dropdown m-r--5">
                    <li class="dropdown">
                        <a class="btn btn-success" href="javascript:void(0);" onclick="export_laporan();">Export</a>
                    </li>
                </ul>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-6">
                        <label class="form-label" for="user-group">Jenis Pajak</label>
                        <div class="form-group">
                            <div class="form-line">
                                {{ Form::select('jenispajak', [null=>"-- Pilih Jenis Pajak --"]+jenispajak(), null, ['class'=>'form-control show-tick', 'id'=>'jenispajak', 'onchange'=>'update_pelayanan(this.value);']) }}
                            </div>
                        </div>
                        <label class="form-label" for="user-group">Jenis Pelayanan</label>
                        <div class="form-group">
                            <div class="form-line">
                                {{ Form::select('jenispelayanan', [null=>"-- Pilih Jenis Pelayanan --"], null, ['class'=>'form-control show-tick', 'id'=>'pelayanan', 'onchange'=>'update_table(this.value);']) }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover dataTable" id="pelayanan-table">
                        <thead>
                            <tr>
                                <th>Kode Daftar</th>
                                <th width="100">Pembuat SSPD</th>
                                <th>Nama Wajib Pajak</th>
                                <th>No Objek Pajak</th>
                                <th width="200">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DETAIL BPHTB -->
<div class="modal fade m-t-60" id="bphtb-status" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <label class="form-label">Status BPHTB</label>
                <div class="input-group m-b-0">
                    <select class="form-control show-tick" id="status" name="status">
                        <option value="all">Semua BPHTB</option>
                        @foreach(statusBPHTB() as $key => $status)
                        <option value="{{$key}}">{{$status}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success waves-effect pull-right" onclick="export_excel('bphtb');">Export</button>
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
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/jquery.dataTables.js') }}"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<script type="text/javascript">
    $(function() {
        var jenispajakid = $('#jenispajak').find(':selected').val();
        update_pelayanan(jenispajakid);
    });

    var table = $('#pelayanan-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f>rt<"col-md-6"i><"col-md-6"p>',
        responsive: true,
        serverSide: true,
        processing: true,
        ajax:{
            url: "{{url('petugas/pelayanan/get_dtempty')}}",
            dataType: "json",
            type: "POST",
            data:{ _token: "{{csrf_token()}}"}
        },
        columns: [
            {data: "kodedaftar"},
            {data: "sspd_input"},
            {data: "namawp"},
            {data: "nop"},
            {data: "status"}
        ]
    });

    var update_pelayanan = function(jenispajakid) {
        $.get('{{ url("ref/pelayanan") }}?jenispajakid=' + jenispajakid, function(data) {
            $('#pelayanan').html(data);
            $('#pelayanan').selectpicker('refresh');
            var pelayananid = $('#pelayanan').find(':selected').val();
            update_table(pelayananid);
        });
    }

    function update_table(pelayananid) {
        if (pelayananid == 18) {
            table.ajax.url("{{url('petugas/pelayanan/get_dtbphtb')}}").load();
        } else {
            table.ajax.url("{{url('petugas/pelayanan/get_dtempty')}}").load();
        }
    }

    function export_laporan() {
        var pelayananid = $('#pelayanan').find(':selected').val();
        if (pelayananid == 18) {
            $('#bphtb-status').modal('show');
        }
    }

    function export_excel(pelayanan) {
        if (pelayanan == 'bphtb') {
            var status = $('#status').val();
            window.location.href = "{{url('petugas/laporan/export/bphtb')}}/"+status;
            $('#bphtb-status').modal('hide');
        }
    }
</script>
@endpush
