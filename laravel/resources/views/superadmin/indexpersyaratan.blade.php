@extends('layouts.homebsbpetugas')
@section('title', 'Referensi Persyaratan Dokumen (SLA)')

@section('content')
@include('common.status')
<!-- Basic Examples -->
<div class="row clearfix">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="card">
            <div class="header">
                <h2>
                    Persyaratan Dokumen
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-6">
                    	<label class="form-label" for="user-group">Persyaratan Dokumen</label>
                    </div>
                    <a href="{{ url('superadmin/persyaratan/create') }}" class="btn btn-info waves-effect pull-right m-r-30"> Tambah </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-responsive dataTable" id="persyaratan-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Persyaratan ID</th>
                                <th>Jenis Pajak</th>
                                <th>Jenis Pelayanan</th>
                                <th>Waktu Pelayanan</th>
                                <th>Input Time</th>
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

<!-- ============== MODAL DIALOGUE ==================== -->

<div class="modal fade" id="detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">DETAIL PERSYARATAN DOKUMEN</h4>
            </div>
            <div class="modal-body">
                <p>
                    <table class="table table-bordered table-striped table-hover">
						<tr>
                            <th width="140">Input By</th>
                            <td id="input-by"></td>
                        </tr>
                        <tr>
                            <th width="140">Input Time</th>
                            <td id="input-time"></td>
                        </tr>
                        <tr>
                            <th width="140">Jenis Pajak</th>
                            <td id="namajenispajak"></td>
                        </tr>
						<tr>
                            <th width="140">Jenis Pelayanan</th>
                            <td id="namajenispelayanan"></td>
                        </tr>
                        <tr>
                            <th width="140">Waktu Pelayanan</th>
                            <td id="waktu-pelayanan"></td>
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

     $('#persyaratan-table').DataTable({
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
                data: "persyaratanid"
            },
            {
                data: "namajenispajak"
            },
            {
                data: "namapelayanan"
            },
            {
                data: "waktupelayanan"
            },
            {
                data: "inputtime"
            },
            {
                data: "keterangan",
                searchable: false,
                orderable: false
            }
        ]
    }).ajax.url("{{url('superadmin/get_dtpersyaratan')}}/").load();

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
                    url: "{{url('superadmin/persyaratan/delete')}}"
                })
                .done(function(res) {
                    swal({
                        title: "Berhasil!",
                        text: res.text,
                        type: res.type,
                    }, function() {
                        window.location.replace("{{url('superadmin/persyaratan')}}/");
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
			url: "{{url('superadmin/persyaratan/detail')}}",
			success: function(data) {
				$('#persyaratan-id').html(data.persyaratanid);
				$('#namajenispelayanan').html(data.namajenispelayanan);
				$('#namajenispajak').html(data.namajenispajak);
				$('#waktu-pelayanan').html(data.waktupelayanan);
				$('#input-time').html(data.inputtime);
				$('#input-by').html(data.inputby);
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
