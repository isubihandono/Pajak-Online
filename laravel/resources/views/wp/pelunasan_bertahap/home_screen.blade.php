@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">{{$title}}</h1>
    </div>
</div>
@endsection

@section('content')
@include('common.status')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade in active"  id="pelayanan">
                        <!-- <span id="container-button-add-detail-pelayanan"></span> -->
                    <!--    @if ($date <= "2021-12-20") dikomen ama orang ganteng-->
                        <!--div class="col-md-12">
                            <a href="javascript:void(0);" onClick="tambah();" class="btn btn-primary waves-effect pull-right">Tambah Permohonan Pelunasan</a>
                        </div-->
                     <!--     @endif  -->
                        <div class="row clearfix">
                            <div class="col-md-12">
                                {{-- @if($user['alamatemail'] == "bayu.asmoro28@gmail.com") --}}
                                @if(date('Ymd') <= '20230415')
                                    <a href="javascript:void(0);" onClick="tambah();" class="btn btn-primary waves-effect pull-right">Tambah Permohonan Pelunasan</a>
                                @endif
                            </div>
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover dataTable" id="pelunasan-data-table" width="100%">
                                        <thead>
                                            <tr>
                                            <th>No</th>
                                            <th>NOP PBB</th>
                                            <th>NIK/NPWP Pemohon</th>
                                            <th>Nama Pemohon</th>
                                            <th>Alamat Objek</th>
                                            <th>Tanggal Permohonan</th>
                                            <th>Jumlah Nilai PBB</th>
                                            <th>Status</th>
                                            <th width="100">Keterangan</th>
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
        </div>
    </div>
</div>




<!-- DETAIL PELAYANAN-->
<div class="modal fade" id="foto-detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">DETAIL PERMOHONAN PELUNASAN </h4>
            </div>
            <div class="modal-body">
                <div id="loader-detail-foto" class="text-center">
                    <img src="{{asset('images/loader.gif')}}"><br>
                </div>
                <div id="data-detail-foto">
                    <p>

                        <table class="table table-bordered table-striped table-hover">

                            <tr>
                                <th width="200">NOP PBB</th>
                                <td id ="nop" ></td>
                            </tr>

                            <tr>
                                <th width="200">Tatun Pajak</th>
                                <td id ="thn_pajak" ></td>
                            </tr>
                            <tr>
                                <th width="200">Nama Pemohon</th>
                                <td id ="nama_pemohon" ></td>
                            </tr>

                            <tr>
                                <th width="200">Alamat Objek</th>
                                <td id ="alamat_objek" ></td>
                            </tr>

                            <tr>
                                <th width="200">Tanggal Permohonan</th>
                                <td id ="tgl_permohonan" ></td>
                            </tr>

                            <tr>
                                <th width="200">Luas Bumi</th>
                                <td id ="luas_bumi" ></td>
                            </tr>

                            <tr>
                                <th width="200">Luas Bangunan</th>
                                <td id ="luas_bangunan" ></td>
                            </tr>
                            <tr>
                                <th width="200">Jumlah Nilai PBB</th>
                                <td id ="jumlah_nilai_pajak" ></td>
                            </tr>
                            <tr>
                                <th width="200">Terbilang</th>
                                <td id ="terbilang" ></td>
                            </tr>
                            <tr>
                                <th width="200">Pesan Petugas</th>
                                <td id ="alasan" ></td>
                            </tr>
                            </table>






                    </p>
                </div>
            </div>
        </div>
    </div>
</div>








<!-- LOADER MODAL -->
<div class="modal fade" id="modal-loader" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{asset('images/loader.gif')}}"><br>
                Mohon Menunggu.. <br>
                Sedang Menyiapkan Data..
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
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Jquery DataTable Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/jquery.dataTables.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Custom JS -->
<script type="text/javascript">




function tambah() {

window.location.replace("{{url('wp/pelunasan_bertahap/pelunasan')}}/");
}


$('#pelunasan-data-table').on('processing.dt', function ( e, settings, processing ) {
        if (processing) {
            $('#modal-loader').modal({backdrop: false});
        } else {
            $('#modal-loader').modal('hide');
        }
    });







    var tablePelunasan = $('#pelunasan-data-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        serverSide: true,
        processing: true,
        "language": {
           "lengthMenu": "Menampilkan _MENU_ Per Halaman",
           "zeroRecords": "Tidak ada data",
           "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
           "infoEmpty": "Tidak ada data",
           "search": "Pencarian (No Pelayanan / Status):",
           "paginate": {
               "previous": "Halaman Sebelumnya",
               "next": "Halaman Selanjutnya",
           },
       },
       ajax: {
        url: "{{url('wp/pelunasan_bertahap/daftar_pelunasan/get_dtpelunasan')}}",
            dataType: "json",
            type: "POST",
            data: function(d) {
                d._token = "{{csrf_token()}}";
                //alert("masuk sini");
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
            {data: "nop"},
            {data: "nik_npwp_pemohon"},
            {data: "nama_pemohon"},
            {data: "alamat_objek"},
            {data: "tgl_permohonan"},
            {data: "jumlah_nilai_pajak"},
            {data: "status"},
            {data: "keterangan",searchable: false,orderable: false}
        ]
    });



    function details(id)
    {
        $('#loader-detail-foto').show();
        $('#data-detail-foto').hide();
        $('#foto-detail').modal('show');
        // clean up previous data
        $('#nop').html('');
        $('#thn_pajak').html('');
        $('#terbilang').html('');
        $('#nama_pemohon').html('');
        $('#alamat_objek').html('');
        $('#tgl_permohonan').html('');
        $('#luas_bumi').html('');
        $('#luas_bangunan').html('');
        $('#jumlah_nilai_pajak').html('');
        $('#status_permohonan').html('');

        //$('#kel_objek').html('');
        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                    _token: '{{ csrf_token() }}',
                    id: id
            },
            url: "{{ url('wp/pelunasan_bertahap/details') }}",
            //url: "{{url("/petugas/pelayanan/get_detail_layanan_umum")}}' +`/${m_permohonan_id}",
            success: function(data) {
                console.log("masuk disini");
                // I
                $('#nop').html(data.nop);
                $('#thn_pajak').html(data.thn_pajak);
                $('#terbilang').html(data.terbilang);
                $('#nama_pemohon').html(data.nama_pemohon);
                $('#alamat_objek').html(data.alamat_objek);
                $('#tgl_permohonan').html(data.tgl_permohonan);
                $('#luas_bangunan').html(data.luas_bumi);
                $('#luas_bumi').html(data.luas_bangunan);
                $('#jumlah_nilai_pajak').html(data.jumlah_nilai_pajak);
                $('#status_permohonan').html(data.status_permohonan);
                $('#alasan').html(data.alasan);


                $('#loader-detail-foto').hide();
                $('#data-detail-foto').show();
            },
            error: function(data) {
                console.log(data);
                alert("error");
            }
        });
    }



</script>
@endpush
