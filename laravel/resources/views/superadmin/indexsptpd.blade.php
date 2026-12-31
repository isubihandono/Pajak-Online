@extends('layouts.homebsbpetugas')
@section('title', 'Referensi Info SPTPD')

@section('content')
@include('common.status')
<!-- Basic Examples -->
<div class="row clearfix">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="card">
            <div class="header">
                <h2>
                    Info SPTPD
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-6">
                    	<label class="form-label" for="user-group">Info SPTPD</label>
                    </div>
                    <a href="{{ url('superadmin/sptpd/create') }}" class="btn btn-info waves-effect pull-right m-r-30"> Tambah </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-responsive dataTable" id="sptpd-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Jenis Pajak</th>
                                <th>Kode Info</th>
                                <th>Nama</th>
                                <th>Satuan</th>
                                <th>Tipe</th>
                                <th>Mandatory</th>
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
                <h4 class="modal-title">DETAIL INFO SPTPD</h4>
            </div>
            <div class="modal-body">
                <p>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140">ID</th>
                            <td id="id"></td>
                        </tr>
                        <tr>
                            <th width="140">Jenis Pajak</th>
                            <td id="jenispajak"></td>
                        </tr>
                        <tr>
                            <th width="140">Kode Info</th>
                            <td id="kodeinfo"></td>
                        </tr>
                        <tr>
                            <th width="140">Nama</th>
                            <td id="nama"></td>
                        </tr>
                        <tr>
                            <th width="140">Satuan</th>
                            <td id="satuan"></td>
                        </tr>
                        <tr>
                            <th width="140">Tipe</th>
                            <td id="tipe"></td>
                        </tr>
                        <tr>
                            <th width="140">Mandatory</th>
                            <td id="mandatory"></td>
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

    $('#sptpd-table').DataTable({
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
                data: "jenispajak.jenispajak"
            },
            {
                data: "kodeinfo"
            },
            {
                data: "nama"
            },
            {
                data: "satuan"
            },
            {
                data: "tipe"
            },
            {
                data: "mandatory"
            },
            {
                data: "keterangan",
                searchable: false,
                orderable: false
            }
        ]
    }).ajax.url("{{url('superadmin/get_dtsptpd')}}/").load();
    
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
                    url: "{{url('superadmin/sptpd/delete')}}"
                })
                .done(function(res) {
                    swal({
                        title: res.title,
                        text: res.text,
                        type: res.type,
                    }, function() {
                        window.location.replace("{{url('superadmin/sptpd')}}/");
                    })
                })
                .error(function(res) {
                    swal("Oops", "Gagal terkoneksi dengan server!", "error");
                });
        });
    }

    function detail(id) {
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                id: id,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('superadmin/sptpd/detail')}}",
            success: function(data) {
                $('#id').html(data.id);
                $('#jenispajak').html(data.jenispajak.jenispajak);
                $('#kodeinfo').html(data.kodeinfo);
                $('#nama').html(data.nama);
                $('#satuan').html(data.satuan);
                $('#tipe').html(data.tipe);
                $('#mandatory').html(data.mandatory);
                $('#detail').modal('show');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }
</script>
@endpush
