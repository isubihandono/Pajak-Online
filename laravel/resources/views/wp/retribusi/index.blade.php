@extends('layouts.homebsb')

@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">{{$title}}</h1>
    </div>
</div>
<style>
.bd-skrd-modal-lg .modal-dialog {
    display: table;
    position: relative;
    margin: 0 auto;
    top: calc(50% - 24px);
}

.bd-skrd-modal-lg .modal-dialog .modal-content-skrd {
    background-color: transparent;
    border: none;
    text-align: center;
}
</style>

@endsection

@section('content')
@include('common.status')
<div id="loading"></div>
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <?php
                $activehome = empty(Session::get('tabactive')) ? 'active' : '';
                $activepelayanan = Session::get('tabactive') == 'pelayanan' ? 'active' : '';
                ?>
                <ul class="nav nav-tabs tab-nav-right col-blue" role="tablist">
                    <li class="{{$activehome}}"><a href="#objekpajak" data-toggle="tab" class="col-blue"><i
                                class="far fa-list-alt"></i>&nbsp;&nbsp;Data Objek Retribusi</a></li>

                </ul>
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade in {{$activehome}}" id="objekpajak">
                        <div class="row">
                            <div class="col-sm-4"> Cari Tagihan Retribusi </div>
                            <div class="col-md-12 d-inline-flex">

                                <div class="col-md-6">

                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="number" class="form-control" name="nik" id="nik"
                                                placeholder="NIK/NPWP" style="padding: 10px;">
                                        </div>
                                    </div>
                                </div>



                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <button class="btn btn-primary" id="cari">Cari
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover dataTable"
                                id="retribusi_table">
                                <thead>
                                    <tr>
                                       
                                        <th>Nomor SKRD</th>
                                        <th>Tanggal Terbit</th>
                                        <th>Tanggal Jatuh Tempo</th>
                                        <th>Nama Pungutan Retribusi</th>
                                        <th>Nilai Retribusi</th>
                                        <th>Status Pembayaran</th>
                                        <th>Tanggal Pembayaran</th>
                                        <th width="80">Aksi </th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div role="tabpanel" class="tab-pane fade in" id="pembayaran">
                        <div class="row clearfix">
                            <div class="col-md-12">
                                <label class="form-label" for="user-group">Pembayaran</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="nopol" class="form-control show-tick" data-live-search="true"
                                            id="nop" onchange="update_dtpembayaran();">
                                            <option selected disabled>-- Pilih Objek --</option>

                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover dataTable"
                                id="pembayaran-table" width="100%">
                                <thead>
                                    <tr>

                                        <th>Nama</th>
                                        <th>Alamat</th>
                                        <th>Merek</th>
                                        <th>Type</th>
                                        <th>PKB Pokok</th>
                                        <th>PKB Denda</th>
                                        <th>Tanggal Pembayaran</th>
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
    </div>
</div>


<!-- Loader Modal -->
<div class="modal fade" id="modal-loader" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{asset('images/loader.gif')}}"><br>
                Mohon Menunggu..<br>
                Sedang Mengambil Data..
            </div>
        </div>
    </div>
</div>

<div id="skrd-loader" class="modal fade bd-skrd-modal-lg" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content-skrd">
            <div style="text-align:center">
                <i class="fa fa-spinner fa-spin fa-3x fa-fw"></i>
                <span class="sr-only">Loading...</span>
            </div>


        </div>
    </div>
</div>






@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}"
    rel="stylesheet">
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
@endpush

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/jquery.dataTables.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js">
</script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Custom JS -->



<script type="text/javascript">
$(document).ready(function() {

    var nik = '{{$user->nik_npwp_nokehakiman}}';
    $("#nik").val(nik);
    dtTable(nik);

    $("#cari").click(function() {
        var inpnik = $("#nik").val();
        if (inpnik.length == '') {

            swal({
                title: "Mohon maaf!",
                text: "NIK/NPWP harap diisi!",
                type: "warning"
            }).then(function() {
                $("#nik").focus();
                return false;
            });

        } else {
            storeLogSearch(inpnik);
            dtTable(inpnik);
        }

    })


});




function dtTable(nik) {
    $(".dataTables_processing").css({
        "width": "0%",
        "margin": "auto"
    });
    // console.log(nik);
    var table = $('#retribusi_table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        processing: true,
        serverSide: true,
        order: [[ 2, "asc" ], [ 5, "desc" ]],
        
        // order: [2, 'asc'],   
        "bDestroy": true,
        "language": {
            "lengthMenu": "Menampilkan _MENU_ Per Halaman",
            "zeroRecords": "Tidak ada data",
            "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
            //"infoEmpty": "Tidak ada data",
            "search": "Pencarian:",
            "paginate": {
                "previous": "Sebelumnya",
                "next": "Selanjutnya",
            },
            processing: '<div style="text-align:center"><i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span> </div>',
        },

       
        ajax: {
            url: "{{ url('/wp/retribusi/get-data-retribusi') }}",
            dataType: "json",
            type: "POST",
            data: {
                nik:nik,
                _token: "{{csrf_token()}}"
            }
        },
        columns: [
            
            {
                data: 'no_skrd',
                name: 'no_skrd',
                searchable: true
            },
            {
                data: 'tanggal_penetapan',
                name: 'tanggal_terbit',
                searchable: true
            },
            {
                data: 'tanggal_jatuh_tempo',
                name: 'tanggal_jatuh_tempo'
            },
            {
                data: 'nama_rekening_pokok',
                name: 'nama_rekening_pokok'
            },
            {
                data: 'nilai_retribusi',
                name: 'nilai_retribusi'
            },

            {
                data: 'status',
                name: 'status',
                searchable: true

            },

            {
                data: 'tanggal_transaksi',
                name: 'tanggal_transaksi',
                orderable: true,
            },


            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: true
            },
        ]
    });
}



function storeLogSearch(id) {
    $.ajax({
            url: '{{url("wp/retribusi/search-log")}}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                nik: id
            },
            dataType: 'json',
        })
        .done(function(data) {

        })
        .fail(function(data) {

        });
}

function storeLogCetakSKRD(id, nik) {
    $.ajax({
            url: '{{url("wp/retribusi/cetak-skrd-log")}}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                nop: id,
                nik: nik
            },
            dataType: 'json',
        })
        .done(function(data) {

        })
        .fail(function(data) {

        });
}


function storeLogCetakSSRD(id, nik) {
    $.ajax({
            url: '{{url("wp/retribusi/cetak-ssrd-log")}}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                nop: id,
                nik: nik
            },
            dataType: 'json',
        })
        .done(function(data) {

        })
        .fail(function(data) {

        });
}

function cetakSKRD(id, nik) {
    storeLogCetakSKRD(id,nik);
    $("#skrd-loader").modal("show");
    $.ajax({
        url: "{{url('wp/retribusi/cetak-skrd')}}",
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            id: id
        },
        dataType: 'json',
        success: function(data) {
            $("#skrd-loader").modal("hide");

            if (data.error == true) {
                swal({
                    title: "Mohon maaf!",
                    text: "Data Tidak ditemukan!",
                    type: "warning"
                })

            } else {
                var url = '{{url("wp/retribusi/get-skrd")}}' + "/" + id;
                window.open(url, '_blank');
                
            }

        }

    });

}


function cetakSSRD(id, nik) {
    //id = '2220000911'; //untuk testing curl body json_encode true/false
    storeLogCetakSSRD(id,nik);
    $("#skrd-loader").modal("show");
    $.ajax({
        url: "{{url('wp/retribusi/cetak-ssrd')}}",
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            id: id,
           
        },
        dataType: 'json',
        success: function(data) {
            $("#skrd-loader").modal("hide");
            if (data.error == true) {
                swal({
                    title: "Mohon maaf!",
                    text: "Data Tidak ditemukan!",
                    type: "warning"
                })
            } else {
                var url = '{{url("wp/retribusi/get-ssrd")}}' + "/" + id;
                window.open(url, '_blank');
                // window.location.href = '{{url("wp/retribusi/get-skrd")}}' + "/" + id, '_blank';
            }

        }

    });

}
</script>
@endpush