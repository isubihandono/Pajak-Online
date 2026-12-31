@extends('layouts.homebsbpetugas')
@section('title', 'Referensi Bank Pembayaran')

@section('content')
@include('common.status')

<div class="row clearfix">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="card">
            <div class="header">
                <h2>
                    Petunjuk Pembayaran
                </h2>
            </div>
        	<div class="body">
				<form action="/superadmin/petunjukpembayaran/create" method="post">
					@csrf
					<input id="tambah" type="submit" class="btn btn-info waves-effect pull-right m-r-30 m-b-10" value="Tambah" disabled>
					<table class="table table-bordered table-striped table-hover" id="pembayaran">
						<tr>
							<th width="200">Pilih Kanal Bank</th>
							<td id="carabayar">
								<div class="input-group">
								@foreach(carabayar() as $cara)
									<input name="carabayar" type="radio" id="cara{{$cara->carabayarid}}" class="with-gap radio-col-blue" value="{{$cara->carabayarid}}" onchange="checkBank('{{$cara->carabayarid}}', '{{$cara->deskripsi}}');">
									<label for="cara{{$cara->carabayarid}}">{{$cara->deskripsi}}</label>
								@endforeach
								</div>
							</td>
						</tr>
					</table>
				</form>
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

	function checkCaranya(id) {
        $.ajax({
            url: "/superadmin/petunjukbayar",
            data: {
				_token: '{{ csrf_token() }}',
				id: id
			},
            type: 'POST',
            success: function(data) {
				$("#tambah").prop('disabled', false);
				$(".tr-pembayaran").remove();
                $('#pembayaran tr:last').after(data);
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

	function checkBank(id, deskripsi) {
        $.ajax({
            url: "{{url('checkBank')}}",
            data: {_token: '{{ csrf_token() }}', id: id, deskripsi: deskripsi},
            type: 'POST',
            success: function(data) {
				$(".tr-pembayaran").remove();
                $('#bank').remove();
                $('#pembayaran tr:last').after(data);
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function hapus(petunjukbayarid) {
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
                        petunjukbayarid: petunjukbayarid,
                        _token: '{{ csrf_token() }}',
                    },
                    url: "{{url('superadmin/petunjukpembayaran/delete')}}"
                })
                .done(function(res) {
                    swal({
                        title: res.title,
                        text: res.text,
                        type: res.type,
                    }, function() {
                        window.location.replace("{{url('superadmin/petunjukpembayaran')}}/");
                    })
                })
                .error(function(res) {
                    swal("Oops", "Gagal terkoneksi dengan server!", "error");
                });
        });
    }

</script>
@endpush
