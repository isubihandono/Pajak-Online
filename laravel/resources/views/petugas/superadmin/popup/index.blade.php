@extends('layouts.homebsbpetugas')
@section('title', 'Referensi Bertia')

@section('content')
@include('common.status')
<!-- Basic Examples -->
<div class="row clearfix">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="card">
            <div class="header">
                <h2>
                    Daftar Berita Popup
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-6">
                    	<label class="form-label" for="user-group">Berita Popup</label>
                    </div>
                    <a href="{{ url('superadmin/popup/form') }}" class="btn btn-info waves-effect pull-right m-r-30"> Tambah </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-responsive dataTable" id="user-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Berakhir</th>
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
                <h4 class="modal-title">DETAIL POPUP</h4>
            </div>
            <div class="modal-body">
                <p>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140">Tanggal Rekam</th>
                            <td id="tanggal_rekam"></td>
                        </tr>
                        <tr>
                            <th width="140">Tanggal Mulai</th>
                            <td id="tanggal_mulai"></td>
                        </tr>
                        <tr>
                            <th width="140">Tanggal Berakhir</th>
                            <td id="tanggal_berakhir"></td>
                        </tr>
                        <tr>
                            <th width="140">Link Url</th>
                            <td>
                                <a href="" id="link_url" target="_blank">Link</a>
                            </td>
                        </tr>
                        <tr>
                            <th width="140">Attachment</th>
                            <td >
                                <a href="" id="attachment_path" target="_blank">Link</a>
                            </td>
                        </tr>
                        <tr>
                            <th width="140">Status Aktif</th>
                            <td id="status_aktif"></td>
                        </tr>
                        <tr>
                            <th width="140">Judul Berita</th>
                            <td id="judul_berita"></td>
                        </tr>
                        <tr>
                            <th width="140">Berita</th>
                            <td id="berita"></td>
                        </tr>
                        <tr>
                            <th width="140">NIP Pembuat</th>
                            <td id="nip_pembuat"></td>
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
    $(document).ready(function () {
        active();
    });
    let t = $('#user-table').DataTable({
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
                data: "judul_berita"
            },
            {
                data: "tanggal_mulai",
                searchable: false,
            },
            {
                data: "tanggal_berakhir",
                searchable: false,
            },
            {
                data: "status_aktif"
            },
            {
                data: "keterangan",
                searchable: false,
                orderable: false
            }
        ]
    }).ajax.url("{{url('superadmin/popup/get_datatables')}}/").load();

    function hapus(id){
        swal({
            title: "Delete Data.",
            text: "Apakah anda yakin menghapus nya?",
            showCancelButton: true,
            closeOnConfirm: false,
            buttons: true,
            type: "warning",
            showLoaderOnConfirm: true,
        }, function(inputValue) {
            if (inputValue === false) return false;
            $.ajax({
                    type: "DELETE",
                    dataType: 'json',
                    data: {
                        _token: '{{ csrf_token() }}',
                    },
                    url: "{{url('superadmin/popup')}}/" + id
                })
                .done(function(res) {
                    swal({
                        title: "Berhasil",
                        text: "Berhasil menghapus data!",
                        type: "success",
                    }, function() {
                        t.ajax.url("{{url('superadmin/popup/get_datatables')}}/").load()
                    })
                })
                .error(function(res) {
                    swal("Oops", "Gagal terkoneksi dengan server!", "error");
                });
        });
    }

    function detail(id) {
        $.ajax({
            url: "{{url('superadmin/popup/detail/')}}/"+id,
            success: function(data) {
                $('#tanggal_rekam').html(data.tanggal_rekam);
                $('#judul_berita').html(data.judul_berita);
                $('#tanggal_mulai').html(data.tanggal_mulai);
                $('#tanggal_berakhir').html(data.tanggal_berakhir);
                if(data.link_url) {
                    $('#link_url').attr('href', data.link_url).show();
                } else {
                    $('#link_url').attr('href', "").hide();
                }
                if(data.attachment_path) {
                    $('#attachment_path').attr('href', `/get_file?file=${data.attachment_path}`).show();
                } else {
                    $('#attachment_path').attr('href', "").hide();
                }
                $('#tanggal_mulai').html(data.tanggal_mulai);
                $('#status_aktif').html(data.status_aktif == 1 ? 'Aktif' : "Tidak Aktif" );
                $('#nip_pembuat').html(data.nip_pembuat);
                $('#berita').html(data.berita);

                $('#detail').modal('show');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function active() {
        $.ajax({
            url: "{{url('superadmin/popup/active/')}}/",
            success: function(data) {
                console.log('success');
                console.log(data);
            },
            error: function(data) {
                console.log(data);
            }
        });
    }
</script>
@endpush
