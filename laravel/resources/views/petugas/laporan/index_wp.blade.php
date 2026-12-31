@extends('layouts.homebsbpetugas')
@section('title', 'Referensi User')

@section('content')
@include('common.status')
<!-- Basic Examples -->
<div class="row clearfix">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="card">
            <div class="header">
                <h2>
                   Daftar Wajib Pajak
                </h2>
            </div>
            <div class="body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-responsive dataTable" id="user-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIK/NPWP</th>
                                <th>Nama</th>
                                <th>Alamat Email</th>
                                <th>Status</th>
                                <th>Aksi</th>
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
                <h4 class="modal-title">DETAIL USER</h4>
            </div>
            <div class="modal-body">
                <p>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140">Nama</th>
                            <td id="nama"></td>
                        </tr>
                        <tr>
                            <th width="140">Alamat Email</th>
                            <td id="alamatemail"></td>
                        </tr>
                        <tr>
                            <th width="140">Jenis WP</th>
                            <td id="jeniswp"></td>
                        </tr>
                        <tr>
                            <th width="140" id="npwplabel">NIK</th>
                            <td id="nik_npwp"></td>
                        </tr>
                        <tr>
                            <th width="140">NPWP</th>
                            <td id="npwp"></td>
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
                            <th width="140">Tanggal Registrasi</th>
                            <td id="tglregistrasi"></td>
                        </tr>
                        <tr>
                            <th width="140">Tanggal Aktivasi</th>
                            <td id="tglaktivasi"></td>
                        </tr>
                        <tr>
                            <th>Foto</th>
                            <td>
                                <img src="{{asset('images/no-image.jpg')}}" class="img-responsive thumbnail" id="srcfoto"
                                style="max-width: 80%; max-height: 80px;">
                            </td>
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

    $('#user-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        serverSide: true,
        processing: true,
        ajax: {
            url: "{{url('petugas/rekap/wajib-pajak/data')}}/",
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
                data: "nik_npwp_nokehakiman",
                render: function(data, type, row, meta) {
                    return data == null ? '-' : data;
                }
            },
            {
                data: "nama",
                render: function(data, type, row, meta) {
                    return data == null ? '-' : data;
                }
            },
            {
                data: "alamatemail",
                render: function(data, type, row, meta) {
                    return data == null ? '-' : data;
                }
            },
            {
                data: "status",
                // searchable: false,
                orderable: false,
                render: function(data, type, row, meta) {
                    return data == null ? '-' : data;
                }
            },
            {
                data:"userid",
                render: function(data, type, row, meta) {
                    return '<a href="javascript:void(0)" onclick="return detail(`'+data+'`);" title="Lihat Detail"><i class="glyphicon glyphicon-list"></i></a>';
                }
            }
        ]
    });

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
            url: "{{url('superadmin/user/detail')}}",
            success: function(data) {
                $('#nama').html(data.nama);
                $('#alamatemail').html(data.alamatemail);

                $('#jeniswp').html(data.npwp == 1 ? 'Pribadi' : "Badan" );
                $('#npwplabel').html(data.npwp == 1 ? "NIK" : "NPWP Pusat");
                $('#nik_npwp').html(data.nik_npwp_nokehakiman);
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
                $('#aktif').html(data.aktif);
                $('#srcfoto').attr('src', @json(asset('images/no-image.jpg')));
                if(data.srcfoto) {
                    $('#srcfoto').attr('src', data.srcfoto);
                }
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
