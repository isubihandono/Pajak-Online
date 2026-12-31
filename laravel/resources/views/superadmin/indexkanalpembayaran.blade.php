@extends('layouts.homebsbpetugas')
@section('title', 'Referensi Kanal Pembayaran')

@section('content')
@include('common.status')

<div class="row clearfix">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="card">
            <div class="header">
                <h2>
                    Kanal Pembayaran
                </h2>
            </div>
            <div class="body">
				<div class="row clearfix">
					<a href="{{ url('superadmin/kanalpembayaran/create') }}" target="_blank" class="btn btn-info waves-effect pull-right m-r-30"> Tambah </a>
				</div>
				<div class="table-responsive">
					<table class="table table-bordered table-striped table-hover table-responsive dataTable kanal-pembayaran-datatable">
						<thead>
							<tr>
								<th>Kanal</th>
								<th></th>
							</tr>
						</thead>
						<tbody>
							@foreach ($kanal_pembayaran as $val)
							<tr>
								<td>{{ $val->deskripsi }}</td>
								<td>
									&nbsp;&nbsp;<a href="javascript:void(0)" onclick="hapus('{{ $val->carabayarid }}')"><i class="glyphicon glyphicon-trash"></i></a>
									&nbsp;&nbsp;<a href="{{ url('superadmin/editkanalpembayaran/'.$val->carabayarid) }}"><i class="glyphicon glyphicon-edit"></i></a>
								</td>
							</tr>
							@endforeach
						</tbody>
					</table>
				</div>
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

	$('.kanal-pembayaran-datatable').DataTable({
		dom: '"<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
		responsive: true,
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

    function hapus(carabayarid) {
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
                        carabayarid: carabayarid,
                        _token: '{{ csrf_token() }}',
                    },
                    url: "{{url('superadmin/kanalpembayaran/delete')}}"
                })
                .done(function(res) {
                    swal({
                        title: res.title,
                        text: res.text,
                        type: res.type,
                    }, function() {
                        window.location.replace("{{url('superadmin/kanalpembayaran')}}/");
                    })
                })
                .error(function(res) {
                    swal("Oops", "Gagal terkoneksi dengan server!", "error");
                });
        });
    }
</script>
@endpush
