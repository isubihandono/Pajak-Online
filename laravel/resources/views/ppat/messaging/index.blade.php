@extends('layouts.homebsbppat')
@section('title')
    <div class="row clearfix">
        <div class="col-md-12 m-b-0">
            <h1 class="font-24">Pesan Layanan</h1>
        </div>
    </div>
@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<style>
.message {
    color: #0eb3f0;
    background-color: white;
    cursor: pointer;
}

.message::hover{
    box-shadow: inset 1px 0 0 #dadce0, inset -1px 0 0 #dadce0, 0 1px 2px 0 rgb(60 64 67 / 30%), 0 1px 3px 1px rgb(60 64 67 / 15%);
    z-index: 2;
}
.read{
    color: black;
    background-color: #f1f1f1 !important;
}
</style>
@endpush

@section('content')
@include('common.status')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <ul class="nav nav-tabs tab-nav-right col-blue" role="tablist">
                    <li class="active"><a href="#daftarpesan" data-toggle="tab" class="col-blue"><i class="far fa-list-alt"></i>&nbsp;&nbsp;Daftar Pesan</a></li>
                </ul>
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade in active" id="daftarpesan">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover dataTable" id="pesan-table">
                                <thead>
                                    <tr>
                                        <th width="20">No</th>
                                        <th width="35%">Subjek</th>
                                        <th>Pengirim</th>
                                        <th width="100">Status</th>
                                        <th width="80">Action</th>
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
    </div>
</div>
@endsection

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/jquery.dataTables.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Custom JS -->


<script type="text/javascript">
    var t = $('#pesan-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        serverSide: true,
        processing: true,
        ajax: {
            url: "{{url('ppat/messaging/datatables')}}",
            dataType: "json",
            type: "POST",
            data: function(d) {
                d._token = "{{csrf_token()}}";
            }
        },
        columns: [
            {
                data: "no",
                searchable: false,
                orderable: false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { data: "subject" },
            { 
                data: "unitkerja",
                orderable: false,
            },
            { 
                data: "status",
                searchable: false,
                orderable: false,
             },
            {
                data: "action",
                searchable: true,
                orderable: false,
                className: "text-center"
            }
        ]
    });

</script>
@endpush
