@extends('layouts.homebsbpetugas')
@section('title', "Pesan Layanan")

@push('style')
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<style>
.message {
    color: #0eb3f0;
    background-color: white;
}
.read{
    color: black;
    background-color: #f1f1f1 !important;
}
</style>
@endpush

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <ul class="nav nav-tabs tab-nav-right col-blue" role="tablist">
                    <li class="active"><a href="#daftarpesan" data-toggle="tab" class="col-blue"><i class="far fa-list-alt"></i>&nbsp;&nbsp;Daftar Pesan</a></li>
                </ul>
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade in active" id="daftarpesan">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover dataTable" id="pesan-table">
                                <thead>
                                    <tr>
                                        <th width="20">No</th>
                                        <th>Jenis</th>
                                        <th>Subjek</th>
                                        <th>Pengirim</th>
                                        <th>Jenis</th>
                                        <th>Status</th>
                                        <th width="80">Action</th>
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
    </div>
</div>

<div class="modal fade" id="modal-user" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <h2>Detail Wajib Pajak</h2>
                <table class="table table-bordered table-striped table-hover">
                    <tr>        
                        <th>NIK/NPWP</th>
                        <td id="nik_npwp_nokehakiman"></td>
                    </tr>
                    <tr>
                        <th>Jenis WP</th>
                        <td id="jeniswp"></td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td id="nama"></td>
                    </tr>
                    <tr>
                        <th>No HP</th>
                        <td id="nohp"></td>
                    </tr>
                    <tr>
                        <th>Telp</th>
                        <td id="telp"></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td id="alamatemail"></td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td id="alamat"></td>
                    </tr>
                    <tr>
                        <th>Kelurahan</th>
                        <td id="kelurahan"></td>
                    </tr>
                    <tr>
                        <th>Kecamatan</th>
                        <td id="kecamatan"></td>
                    </tr>
                    <tr>
                        <th>Kota/Kab</th>
                        <td id="kabkot"></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect"
                    data-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-pelayanan_detail" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <h2>Quick Overview</h2>
                <table class="table table-bordered table-striped table-hover">
                    <tbody id="pelayanan_detail"></tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect"
                    data-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/jquery.dataTables.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Custom JS -->


<script type="text/javascript">

    var t = $('#pesan-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        serverSide: true,
        processing: true,
        ajax: {
            url: "{{url('petugas/messaging/datatables')}}",
            dataType: "json",
            type: "POST",
            data: function(d) {
                d._token = "{{csrf_token()}}";
            }
        },
        columns: [
            {
                data: "no",
                searchable: false,
                orderable: false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { 
                data: "nama_jenis",
            },
            { data: "subject" },
            { 
                data: "nama",
                orderable: false,
            },
            { 
                data: "user_type",
                orderable: false,
            },
            { 
                data: "status",
                searchable: false,
                orderable: false,
             },
            {
                data: "action",
                searchable: true,
                orderable: false,
                className: "text-center"
            }
        ]
    });

    function detailUser(userid) {
        $('#waitingState-'+userid).hide();
        $('#loadingState-'+userid).show();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                userid,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('petugas/messaging/user')}}",
            success: function(data) {
                $('#nik_npwp_nokehakiman').html(data.nik_npwp_nokehakiman);
                $('#jeniswp').html(data.jeniswp);
                $('#nama').html(data.nama);
                $('#nohp').html(data.nohp);
                $('#telp').html(data.telp);
                $('#alamatemail').html(data.alamatemail);
                $('#alamat').html(data.alamat);
                $('#kelurahan').html(data.kelurahan);
                $('#kecamatan').html(data.kecamatan);
                $('#kabkot').html(data.kabkot);
                $('#waitingState-'+userid).show();
                $('#loadingState-'+userid).hide();
                $('#modal-user').modal('show').css('z-index', '1060');
            },
            error: function(data) {
                $('#waitingState-'+userid).show();
                $('#loadingState-'+userid).hide();
                console.log(data);
            }
        });
    }
    
    function detailPelayanan(threadId) {
        $('#waitingState-'+threadId).hide();
        $('#loadingState-'+threadId).show();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                threadId,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('petugas/messaging/detail_pelayanan')}}",
            success: function(data) {
                $('#pelayanan_detail').empty()
                $('#waitingState-'+threadId).show();
                $('#loadingState-'+threadId).hide();
                Object.keys(data).map((key) => {
                    $('#pelayanan_detail').append(`
                        <tr>
                            <th>${key}</th>
                            <td>${data[key]}</td>
                        </tr>
                    `)
                })
                $('#modal-pelayanan_detail').modal('show');
            },
            error: function(data) {
                $('#waitingState-'+threadId).show();
                $('#loadingState-'+threadId).hide();
            }
        });
    }

    // function detailPelayanan(id) {
    //     $('#pelayananState-'+id).hide();
    //     $('#loadingState-'+id).show();
    //     $.ajax({
    //         type: "POST",
    //         dataType: 'json',
    //         data: {
    //             id,
    //             _token: '{{ csrf_token() }}',
    //         },
    //         url: "{{url('petugas/messaging/detail_pelayanan')}}",
    //         success: function(res) {
    //             $('#pelayananState-'+id).show();
    //             $('#loadingState-'+id).hide();
    //             switch (res.jenis_thread_id) {
    //                 case 1:
    //                     renderDataPelayananUmum(res);
    //                     break;

    //                 case 2:
    //                     renderDataPelaporan(res);
    //                     break;
                
    //                 default:
    //                     break;
    //             }
    //         },
    //         error: function(data) {
    //             $('#pelayananState-'+id).show();
    //             $('#loadingState-'+id).hide();
    //             console.log(data);
    //         }
    //     });
    // }

    function renderDataPelayananUmum(master_data) {
        const { data } = master_data;

        $('#umum_jenis_pajak').html(data.jenis_pajak.nama_pajak);
        $('#umum_jenis_pelayanan').html(data.jenis_pelayanan.nama);
        $('#umum_nik_npwp_pemohon').html(data.nik_npwp_pemohon);
        $('#umum_nama_op').html(data.nama_op);
        $('#umum_alamat_objek').html(data.alamat_objek);
        $('#umum_kel_objek').html(data.kel_objek);
        $('#umum_kec_objek').html(data.kec_objek);
        $('#modal-pelayanan_umum').modal('show');    
    }

    function renderDataPelaporan(master_data) {
        const { data } = master_data;

        $('#pelaporan_jenis_pajak').html(data.jenispajak);
        $('#pelaporan_nopd').html(data.nopd);
        $('#pelaporan_tahunpajak').html(data.tahunpajak);
        $('#pelaporan_masapajak').html(data.masapajak);
        $('#modal-pelaporan').modal('show');    
    }
</script>
@endpush
