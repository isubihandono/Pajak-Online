@extends('layouts.homebsbpetugas')
@section('title', 'Referensi Info Perwakilan Negara Asing')

@section('content')
@include('common.status')
<div class="row clearfix">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="card">
            <div class="header">
                <h2>
                    INFO PERWAKILAN NEGARA ASING
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <a href="{{ url('superadmin/infoperwakilannegaraasing/create') }}" class="btn btn-info waves-effect pull-right m-r-30"> Tambah </a>
                </div>

				<div class="row">
					<div class="col-md-12">
		                <div class="table-responsive">
		                    <table class="table table-bordered table-striped table-hover" id="info-data-table">
		                        <thead>
		                            <tr>
										<th>No</th>
										<th>Kode Negara</th>
										<th>No ID Card</th>
										<th>Nama PNA</th>
										<th>Jabatan PNA</th>
										<th>Link PDF</th>
										<th>Keterangan</th>
		                            </tr>
		                        </thead>
								<tbody>
									@if(count($pna_list_penerima))
										@foreach($pna_list_penerima as $val)
										<tr>
											<td>{{$val->rownum}}</td>
											<td>{{$val->namanegara}}</td>
											<td>{{$val->noidcard}}</td>
											<td>{{$val->namapna}}</td>
											<td>{{$val->jabatanpna}}</td>
											<td><a href="{{ url('/images/WP/data-pna/'.$val->urlpdf) }}" target="_blank">{{$val->urlpdf}}</a></td>
											<td>
												&nbsp;&nbsp;<a href="javascript:void(0);"  onclick="read_modal_pna_list_penerima('{{ $val->idlist }}');" id="waitingStateSp2d-{{ str_replace('.', '', $val->idlist) }}"><i class="glyphicon glyphicon-list"></i></a>
												&nbsp;&nbsp;<a href="javascript:void(0);"  onclick="delete_pna_list_penerima('{{ $val->idlist }}');" id="waitingStateSp2d-{{ str_replace('.', '', $val->idlist) }}"><i class="glyphicon glyphicon-trash"></i></a>
												&nbsp;&nbsp;<a href="{{url('/superadmin/editinfoperwakilannegaraasing/'.$val->idlist)}}"><i class="glyphicon glyphicon-edit"></i></a>
											</td>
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
	</div>
</div>

<!-- DETAIL MODAL PNA LIST PENERIMA -->
<div class="modal fade" id="modal-detail-pna-list-penerima" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">DETAIL PNA LIST PENERIMA</h4>
            </div>
            <div class="modal-body">
                <div id="loader-detail-pna-list-penerima" class="text-center">
                    <img src="{{asset('images/loader.gif')}}"><br>
                </div>
                <div id="data-detail-pna-list-penerima">
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th>ID List</th>
                            <td id="id-list"></td>
                        </tr>
                        <tr>
                            <th>KD Negara</th>
                            <td id="kd-negara"></td>
                        </tr>
						<tr>
                            <th>No ID Card</th>
                            <td id="no-id-card"></td>
                        </tr>
                        <tr>
                            <th>Nama PNA</th>
                            <td id="nama-pna"></td>
                        </tr>
                        <tr>
                            <th>Jabatan PNA</th>
                            <td id="jabatan-pna"></td>
                        </tr>
                        <tr>
                            <th>Alamat PNA</th>
                            <td id="alamat-pna"></td>
                        </tr>
                        <tr>
                            <th>URL PDF</th>
                            <td id="url-pdf"></td>
                        </tr>
                        <tr>
                            <th>Is Valid</th>
                            <td id="is-valid"></td>
                        </tr>
                        <tr>
                            <th>Tgl SK</th>
                            <td id="tgl-sk"></td>
                        </tr>
                        <tr>
                            <th>No SK</th>
                            <td id="no-sk"></td>
                        </tr>
                        <tr>
                            <th>Berlaku Sampai</th>
                            <td id="berlaku-sampai"></td>
                        </tr>
                        <tr>
                            <th>NIP Input</th>
                            <td id="nip-input"></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
                </div>
            </div>

        </div>
    </div>
</div>


<div class="modal fade" id="edit-modal-detail-pna-list-penerima" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">DETAIL PNA LIST PENERIMA</h4>
            </div>
            <div class="modal-body">
                <div id="loader-detail-pna-list-penerima" class="text-center">
                    <img src="{{asset('images/loader.gif')}}"><br>
                </div>
                <div id="data-detail-pna-list-penerima">
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th>ID List</th>
                            <td><input class="form-control" id="id-list-edit" type="text"></td>
                        </tr>
                        <tr>
                            <th>KD Negara</th>
                            <td><input class="form-control" id="kd-negara-edit" type="text"></td>
                        </tr>
						<tr>
                            <th>No ID Card</th>
                            <td><input class="form-control" id="no-id-card-edit" type="text"></td>
                        </tr>
                        <tr>
                            <th>Nama PNA</th>
                            <td><input class="form-control" id="nama-pna-edit" type="text"></td>
                        </tr>
                        <tr>
                            <th>Jabatan PNA</th>
                            <td><input class="form-control" id="jabatan-pna-edit" type="text"></td>
                        </tr>
                        <tr>
                            <th>Alamat PNA</th>
                            <td><input class="form-control" id="alamat-pna-edit" type="text"></td>
                        </tr>
                        <tr>
                            <th>URL PDF</th>
                            <td><input class="form-control" id="url-pdf-edit" type="text"></td>
                        </tr>
                        <tr>
                            <th>Is Valid</th>
                            <td><input class="form-control" id="is-valid-edit" type="text"></td>
                        </tr>
                        <tr>
                            <th>Tgl SK</th>
                            <td><input class="form-control" id="tgl-sk-edit" type="text"></td>
                        </tr>
                        <tr>
                            <th>No SK</th>
                            <td><input class="form-control" id="no-sk-edit" type="text"></td>
                        </tr>
                        <tr>
                            <th>Berlaku Sampai</th>
                            <td><input class="form-control" id="berlaku-sampai-edit" type="text"></td>
                        </tr>
                        <tr>
                            <th>NIP Input</th>
                            <td><input class="form-control" id="nipinput-edit" type="text"></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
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

	var info_data_table = $('#info-data-table').DataTable({
		dom: '"<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
		responsive: true,
		columnDefs: [{
			searchable: false,
			orderable: false,
			targets: 0
		}],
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

	info_data_table.on('order.dt search.dt', function() {
		info_data_table.column(0, {
			search: 'applied',
			order: 'applied'
		}).nodes().each(function(cell, i) {
			cell.innerHTML = i + 1;
		});
	}).draw();

	function read_modal_pna_list_penerima(idlist) {
        $('#loader-detail-pna-list-penerima').show();
        $('#data-detail-pna-list-penerima').hide();
        $('#modal-detail-pna-list-penerima').modal('show');
        $.ajax({
            url: "{{url('superadmin/infoperwakilannegaraasing/detail')}}",
            type: 'POST',
            data: {
                idlist : idlist,
				_token : '{{ csrf_token() }}'
            }
        })
        .done(function(data) {
            $('#id-list').html(data.idlist);
            $('#kd-negara').html(data.kdnegara);
            $('#no-id-card').html(data.noidcard);
            $('#nama-pna').html(data.namapna);
            $('#jabatan-pna').html(data.jabatanpna);
            $('#alamat-pna').html(data.alamatpna);
            $('#url-pdf').html('<a href="/images/WP/data-pna/'+data.urlpdf+'" target="_blank">'+data.urlpdf+'</a>');
            $('#is-valid').html(data.isvalid);
            $('#tgl-sk').html(data.tglsk);
            $('#no-sk').html(data.nosk);
            $('#berlaku-sampai').html(fdate(data.berlakusampai));
            $('#nip-input').html(data.nipinput);

            $('#loader-detail-pna-list-penerima').hide();
            $('#data-detail-pna-list-penerima').show();
        })
		.fail(function(data) {
            console.log(data);
        })
    }

	function delete_pna_list_penerima(idlist){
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
						idlist: idlist,
						_token: '{{ csrf_token() }}',
					},
					url: "{{url('superadmin/infoperwakilannegaraasing/delete')}}"
				})
				.done(function(res) {
					swal({
						title: res.title,
						text: res.text,
						type: res.type,
					}, function() {
						if(res.constraint === false) window.location.replace("{{url('superadmin/infoperwakilannegaraasing')}}/");
					})
				})
				.error(function(res) {
					swal("Oops", "Gagal terkoneksi dengan server!", "error");
				});
		});
	}

	function fdate(date) {
        var months = [ "Januari", "Februari", "Maret", "April", "Mei", "Juni",
               	"Juli", "Agustus", "September", "Oktober", "November", "Desember" ];

        var d = new Date(date),
            month = '' + (d.getMonth() + 1),
            day = '' + d.getDate(),
            year = d.getFullYear();

        if (month.length < 2) month = '0' + month;
        if (day.length < 2) day = '0' + day;

        var month_name = months[(d.getMonth())];

        return [day, month_name, year].join(' ');
    }

</script>
@endpush
