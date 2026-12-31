@extends('layouts.homebsbpetugas')
@section('title', 'Referensi Jenis Pelayanan')

@section('content')
@include('common.status')
<!-- Basic Examples -->
<div class="row clearfix">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="card">
            <div class="header">
                <h2>
                    JENIS PELAYANAN
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-6">
                    	<label class="form-label" for="user-group">Jenis Pelayanan</label>
                    </div>
                    <a href="{{ url('superadmin/pelayanan/create') }}" class="btn btn-info waves-effect pull-right m-r-30"> Tambah </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-responsive dataTable" id="pelayanan-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Pelayanan ID</th>
                                <th>Jenis Pelayanan</th>
                                <th>Input Time</th>
                                <th>Status Aktif</th>
                                <th>Action</th>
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

<!-- DETAIL OBJECT -->
<div class="modal fade" id="detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">DETAIL PELAYANAN</h4>
            </div>
            <div class="modal-body">
                <hr>
                <p>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140">Pelayanan ID</th>
                            <td id="pelayananid"></td>
                        </tr>
                        <tr>
                            <th>Nama Pelayanan</th>
                            <td id="pelayanan"></td>
                        </tr>
                        <tr>
                            <th>Input Time</th>
                            <td id="inputtime"></td>
                        </tr>
                        <tr>
                            <th>Status Aktif</th>
                            <td id="statusaktif"></td>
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
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/jquery.dataTables.js') }}"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<script type="text/javascript">
    
    $('#pelayanan-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        serverSide: true,
        processing: true,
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
                data: "pelayananid"
            },
            {
                data: "pelayanan"
            },
            {
                data: "inputtime"
            },
            {
                data: "statusaktif"
            },
            {
                data: "keterangan",
                searchable: false,
                orderable: false
            }
        ]
    }).ajax.url("{{url('superadmin/get_dtpelayanan')}}/").load();

    function hapus(id){
        swal({
            title: "Delete Berkas.",
            text: "Apakah anda yakin menghapus nya?",
            showCancelButton: true,
            closeOnConfirm: false,
            buttons: true,
            type: "warning",
            showLoaderOnConfirm: true,
        }, function(inputValue) {
            if (inputValue === false) return false;
            $.ajax({
                    type: "POST",
                    dataType: 'json',
                    data: {
                        id: id,
                        _token: '{{ csrf_token() }}',
                    },
                    url: "{{url('superadmin/pelayanan/delete')}}"
                })
                .done(function(res) {
                    swal({
                        title: res.title,
                        text: res.text,
                        type: res.type,
                    }, function() {
                        if(res.constraint === false) window.location.replace("{{url('superadmin/pelayanan')}}/");
                    })
                })
                .error(function(res) {
                    swal("Oops", "Gagal terkoneksi dengan server!", "error");
                });
        });
    }

    function detail(id) {
        // $('#waitingState-' + id).hide();
        // $('#loadingState-' + id).show();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                id: id,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('superadmin/pelayanan/detail')}}",
            success: function(data) {
                $('#pelayananid').html(data.pelayananid);
                $('#pelayanan').html(data.pelayanan);
                $('#inputtime').html(data.inputtime);
                $('#statusaktif').html(data.statusaktif);
                $('#detail').modal('show');
                // $('#waitingState-' + id).show();
                // $('#loadingState-' + id).hide();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }
</script>
@endpush
