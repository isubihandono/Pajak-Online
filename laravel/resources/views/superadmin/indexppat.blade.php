@extends('layouts.homebsbpetugas')
@section('title', 'Referensi PPAT')

@section('content')
@include('common.status')
<!-- Basic Examples -->
<div class="row clearfix">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="card">
            <div class="header">
                <h2>
                    List PPAT
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-6">
                    	<label class="form-label" for="user-group">PPAT</label>
                    </div>
                    <a href="{{ url('superadmin/ppat/create') }}" class="btn btn-info waves-effect pull-right m-r-30"> Tambah </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-responsive dataTable" id="ppat-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>User ID</th>
                                <th>Nama</th>
                                <th>Nama BPN</th>
                                <th>Alamat Kantor</th>
                                <th>NIK</th>
                                <th>Email</th>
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
                <h4 class="modal-title">DETAIL PPAT</h4>
            </div>
            <div class="modal-body">
                <p>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140">User ID</th>
                            <td id="userid"></td>
                        </tr>
                        <tr>
                            <th width="140">NIK</th>
                            <td id="nik"></td>
                        </tr>
                        <tr>
                            <th width="140">NPWP</th>
                            <td id="npwp"></td>
                        </tr>
                        <tr>
                            <th width="140">No. ID</th>
                            <td id="no_id"></td>
                        </tr>
                        <tr>
                            <th width="140">No. SK</th>
                            <td id="no_sk"></td>
                        </tr>
                        <tr>
                            <th width="140">Alamat Kantor</th>
                            <td id="alamat_kantor"></td>
                        </tr>
                        <tr>
                            <th width="140">Wilayah Tugas</th>
                            <td id="wilayah_tugas"></td>
                        </tr>
						<tr>
                            <th width="140">Nama</th>
                            <td id="nama"></td>
                        </tr>
                        <tr>
                            <th width="140">Nama BPN</th>
                            <td id="nama_bpn"></td>
                        </tr>
                        <tr>
                            <th width="140">Alamat</th>
                            <td id="alamat"></td>
                        </tr>
                        <tr>
                            <th width="140">Kode Pos</th>
                            <td id="kdpos"></td>
                        </tr>
                        <tr>
                            <th width="140">RT</th>
                            <td id="rt"></td>
                        </tr>
                        <tr>
                            <th width="140">RW</th>
                            <td id="rw"></td>
                        </tr>
                        <tr>
                            <th width="140">Kelurahan</th>
                            <td id="kelurahan"></td>
                        </tr>
                        <tr>
                            <th width="140">Kecamatan</th>
                            <td id="kecamatan"></td>
                        </tr>
                        <tr>
                            <th width="140">Kab/Kota</th>
                            <td id="kabkot"></td>
                        </tr>
                        <tr>
                            <th width="140">Provinsi</th>
                            <td id="provinsi"></td>
                        </tr>
                        <tr>
                            <th width="140">Alamat Email</th>
                            <td id="alamatemail"></td>
                        </tr>
                        <tr>
                            <th>Foto</th>
                            <td>
                                <img src="{{asset('images/no-image.jpg')}}" class="img-responsive thumbnail" id="srcfoto"
                                style="max-width: 80%; max-height: 80px;">
                            </td>
                        </tr>
                        <tr>
                            <th width="140">Tanggal Registrasi</th>
                            <td id="tglregistrasi"></td>
                        </tr>
                        <tr>
                            <th width="140">Tanggal Aktivasi</th>
                            <td id="tglaktivasi"></td>
                        </tr>
                        <tr>
                            <th>Aktif</th>
                            <td id="aktif"></td>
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

    $('#ppat-table').DataTable({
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
                data: "userid"
            },
            {
                data: "nama"
            },
            {
                data: "nama_bpn"
            },
            {
                data: "alamat_kantor"
            },
            {
                data: "nik"
            },
            {
                data: "alamatemail"
            },
            {
                data: "keterangan",
                searchable: false,
                orderable: false
            }
        ]
    }).ajax.url("{{url('superadmin/get_dtppat')}}/").load();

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
                    url: "{{url('superadmin/ppat/delete')}}"
                })
                .done(function(res) {
                    swal({
                        title: res.title,
                        text: res.text,
                        type: res.type,
                    }, function() {
                        window.location.replace("{{url('superadmin/ppat')}}/");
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
            url: "{{url('superadmin/ppat/detail')}}",
            success: function(data) {
                $('#userid').html(data.userid);
				$('#nama-registrasi').html(data.userid);
                $('#nik').html(data.nik);
                $('#npwp').html(data.npwp);
                $('#no_id').html(data.no_id);
                $('#no_sk').html(data.no_sk);
                $('#alamat_kantor').html(data.alamat_kantor);
                $('#wilayah_tugas').html(data.wilayah_tugas);
                $('#nama').html(data.nama);
                $('#nama_bpn').html(data.nama_bpn);
                $('#alamat').html(data.alamat);
                $('#rt').html(data.rt);
                $('#rw').html(data.rw);
                $('#kdpos').html(data.kdpos);
                $('#alamatemail').html(data.alamatemail);
                $('#tglregistrasi').html(data.tglregistrasi);
                $('#tglaktivasi').html(data.tglaktivasi);
                $('#nohp').html(data.nohp);
                $('#kelurahan').html(data.kelurahan);
                $('#kecamatan').html(data.kecamatan);
                $('#kabkot').html(data.kabkot);
                $('#provinsi').html(data.provinsi);
                $('#aktif').html(data.aktif ? "Aktif" : "Tidak Aktif");
                $('#srcfoto').attr('src', @json(asset('images/no-image.jpg')));
                if(data.srcfoto) {
                    $('#srcfoto').attr('src', data.srcfoto);
                }
                $('#detail').modal('show');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }
</script>
@endpush
