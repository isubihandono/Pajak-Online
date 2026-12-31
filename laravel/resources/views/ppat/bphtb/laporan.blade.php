@extends('layouts.homebsbppat')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">LAPORAN - BPHTB</h1>
    </div>
</div>
@endsection

@section('content')
@include('common.status')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    Laporan - BPHTB
                </h2>
                <ul class="header-dropdown m-r--5">
                    <li class="dropdown">
                        <a class="btn btn-success" href="javascript:void(0);" data-toggle="modal" data-target="#bphtb-status">Export</a>
                    </li>
                </ul>
            </div>
            <div class="body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover dataTable" id="bphtb-table">
                        <thead>
                            <tr>
                                <th>Tanggal Input</th>
                                <th>Kode Daftar</th>
                                <th>Nama WP</th>
                                <th>NOP</th>
                                <th>Alamat Objek Pajak</th>
                                <th>Status</th>
                                <th>Diinput Oleh</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($bphtbs))
                            @foreach($bphtbs as $bphtb) 
                            <tr>
                                <td>{{$bphtb->tgl_rekam}}</td>
                                <td>{{$bphtb->kodedaftar}}</td>
                                <td>{{$bphtb->namawp}}</td>
                                <td>{{$bphtb->nop}}</td>
                                <td>{{$bphtb->alamatop}}</td>
                                <td>{{$bphtb->statusBPHTB->keterangan}}</td>
                                @if(trim($bphtb->sspd_input) == 'WP')
                                <td>{{$bphtb->user->nama}}</td>
                                @else
                                <td>{{$bphtb->namaPPAT->nama_bpn}}</td>
                                @endif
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
                <button type="button" class="btn btn-success waves-effect pull-right" onclick="export_bphtb();">Export</button>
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
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-select/js/bootstrap-select.js"></script>
<!-- Custom JS -->
<script type="text/javascript">
    $(function() {
        $('#bphtb-table').DataTable({
            dom: '<"col-md-6"l><"col-md-6"f>rt<"col-md-6"i><"col-md-6"p>',
            responsive: true
        });
    })

    function export_bphtb() {
        status = $('#status').val();
        window.location.href = "{{url('ppat/laporan/bphtb/export')}}/"+status;
        $('#bphtb-status').modal('hide');
    }
</script>
@endpush