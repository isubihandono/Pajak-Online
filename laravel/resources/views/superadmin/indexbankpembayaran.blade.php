@extends('layouts.homebsbpetugas')
@section('title', 'Referensi Bank Pembayaran')

@section('content')
@include('common.status')
<!-- Basic Examples -->
<div class="row clearfix">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="card">
            <div class="header">
                <h2>
                    Bank Pembayaran
                </h2>
            </div>
            <div class="body">

				<div class="row clearfix">
					<a href="{{ url('superadmin/bankpembayaran/create') }}" target="_blank" class="btn btn-info waves-effect pull-right m-r-30"> Tambah </a>
				</div>

				<div class="row clearfix">
					<div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
						<select class="form-control show-tick" onchange="trigger_datatable_nama_bank(this.value)">
								<option value="pilih_kanal_bank" selected="selected">-- Pilih Kanal Bank --</option>
							@foreach (\App\Model\CaraBayar::where('isparent', 1)->get() as $val)
								<option value="{{ $val->carabayarid }}"> {{ $val->deskripsi }}</option>
							@endforeach
						</select>
					</div>
				</div>

				<div class="row clearfix">
					<div class="table-responsive">
						<table class="table table-bordered table-striped table-hover bank-pembayaran-datatable">
							<thead>
								<tr>
									<th>No</th>
									<th>Nama Bank</th>
									<th>Status Aktif</th>
									<th></th>
								</tr>
							</thead>
							<tbody></tbody>
						</table>
					</div>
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

	var datatable_nama_bank = $('.bank-pembayaran-datatable').DataTable({
		dom: '"<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
		responsive: true,
		serverSide: true,
		processing: true,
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
			{
				data: "deskripsi"
			},
			{
				data: "status"
			},
			{
				data: "option"
			}
		]
	});

	function trigger_datatable_nama_bank(val) {
		if(val !== 'pilih_kanal_bank') {
			var carabayarid = val;
			datatable_nama_bank.ajax.url('/superadmin/getdatatablenamabank/' + carabayarid).load();
		}
	}

    function hapus(carabayarid){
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
                    url: "{{url('superadmin/bankpembayaran/delete')}}"
                })
                .done(function(res) {
                    swal({
                        title: res.title,
                        text: res.text,
                        type: res.type,
                    }, function() {
                        window.location.replace("{{url('superadmin/bankpembayaran')}}/");
                    })
                })
                .error(function(res) {
                    swal("Oops", "Gagal terkoneksi dengan server!", "error");
                });
        });
    }
</script>
@endpush
