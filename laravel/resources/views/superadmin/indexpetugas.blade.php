@extends('layouts.homebsbpetugas')
@section('title', 'Referensi Petugas')

@section('content')
@include('common.status')
<!-- Basic Examples -->
<div class="row clearfix">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="card">
            <div class="header">
                <h2>
                    PETUGAS
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-6">
                    	<label class="form-label" for="user-group">Petugas</label>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ url('superadmin/petugas/create') }}" class="btn btn-info waves-effect pull-right m-r-30"> Tambah </a>
                        <a href="{{ url('superadmin/petugas/export') }}" class="btn btn-warning waves-effect pull-right m-r-30"> Export </a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-responsive dataTable" id="petugas-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Nama</th>
                                <th>Role</th>
								<th>Kantor</th>
								<th>Status TTE</th>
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
                <h4 class="modal-title">DETAIL PETUGAS</h4>
            </div>
            <div class="modal-body">
                <p>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140">User ID</th>
                            <td id="userid"></td>
                        </tr>
                        <tr>
                            <th width="140">Username</th>
                            <td id="username"></td>
                        </tr>
                        <tr>
                            <th width="140">NIP</th>
                            <td id="nik"></td>
                        </tr>
                        <tr>
                            <th width="140">Nama</th>
                            <td id="nama"></td>
                        </tr>
						<tr>
                            <th width="140">Kantor</th>
                            <td id="kantor"></td>
                        </tr>
                        <tr>
                            <th width="140">No Hp</th>
                            <td id="nohp"></td>
                        </tr>
						<tr>
							<th width="140">Penandatanganan Digital</th>
							<td id="jabatanid"></td>
						</tr>
                        <tr>
                            <th width="140">No KTP</th>
                            <td id="noktp"></td>
                        </tr>
                        <tr>
                            <th>Status Super Admin</th>
                            <td id="superadmin"></td>
                        </tr>
                        <tr>
                            <th>Status Aktif</th>
                            <td id="aktif"></td>
                        </tr>
						<tr>
                            <th>Jabatan</th>
                            <td id="role"></td>
                        </tr>
						<tr>
                            <th>Status OC</th>
                            <td id="is_oc"></td>
                        </tr>
						<tr>
                            <th>Status Sertifikat Elektronik</th>
                            <td id="esign_status"></td>
                        </tr>
						<tr>
                            <th>Keterangan Sertifikat Elektronik</th>
                            <td id="esign_message"></td>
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

	$('#petugas-table').DataTable({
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
                data: "username"
            },
            {
                data: "nama"
            },
            {
                data: "petugas_role.keterangan"
            },
			{
				data: "unitkerja"
			},
			{
				data: "status_tte",
                searchable: false,
                orderable: false
			},
			{
				data: "aktif",
                searchable: false,
                orderable: false
			},
            {
                data: "keterangan",
                searchable: false,
                orderable: false
            }
        ]
    }).ajax.url("{{url('superadmin/get_dtpetugas')}}/").load();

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
                    url: "{{url('superadmin/petugas/delete')}}"
                })
                .done(function(res) {
                    swal({
                        title: res.title,
                        text: res.text,
                        type: res.type,
                    }, function() {
                        window.location.replace("{{url('superadmin/petugas')}}/");
                    })
                })
                .error(function(res) {
                    swal("Oops", "Gagal terkoneksi dengan server!", "error");
                });
        });
    }

    function detail(id) {
        $('#waitingState-' + id).hide();
        $('#loadingState-' + id).show();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                id: id,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('superadmin/petugas/detail')}}",
            success: function(data) {
				console.log(data)
                $('#userid').html(data.userid);
                $('#username').html(data.username);
                $('#nama').html(data.nama);
                $('#nik').html(data.nik);
                $('#alamatemail').html(data.alamatemail);
                $('#nohp').html(data.nohp);
                $('#jabatanid').html(data.petugas_jabatan && data.petugas_jabatan.keterangan);
                $('#noktp').html(data.noktp);
                $('#superadmin').html(data.petugas_superadmin && data.petugas_superadmin.keterangan);
                $('#aktif').html(data.petugas_aktif && data.petugas_aktif.keterangan);
				$('#role').html(data.petugas_role && data.petugas_role.keterangan);
				$('#is_oc').html(data.is_oc && data.is_oc.keterangan);
				$('#kantor').html(data.kantor.unitkerja);
				$('#esign_status').html(data.status_tte);
				$('#esign_message').html(data.keterangan_tte);
                $('#detail').modal('show');
                $('#waitingState-' + id).show();
                $('#loadingState-' + id).hide();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }
</script>
@endpush
