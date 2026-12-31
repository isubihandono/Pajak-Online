@extends('layouts.homebsb')
@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <ul class="nav nav-tabs tab-nav-right col-blue classTab" role="tablist" id="myTab">
                    <li class="active"><a data-toggle="tab" data-cek = "1" href="#riwayat" class="get_riwayat" ><i class="fas fa-clock"></i>&nbsp;&nbsp;Riwayat</a></li>
                    <li><a data-toggle="tab"  data-cek = "2" href="#kode_bayar" class="kd_bayar" ><i class="fas fa-hand-holding-usd"></i>&nbsp;&nbsp;Kode Bayar</a></li>
                </ul>
                <br>

                <div id="riwayat" class="tab-pane fade in active">

                    <div class="row clearfix" id="filter_riwayat">
                        <form id="form_cari" action="#">
                        <div class="col-md-2">
                            <label class="form-label" for="user-group">&nbsp;&nbsp;&nbsp;NOPD</label>
                            <div class="form-group">
                                <div class="form-line">
                                <input type="text" class="form-control" name="nopd_riwayat" id="nopd_riwayat" placeholder="NOPD" style="padding: 10px;">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label" for="user-group">&nbsp;&nbsp;&nbsp;NO SKPD</label>
                            <div class="form-group">
                                <div class="form-line">
                                <input type="text" class="form-control" name="no_skpd_riwayat" id="no_skpd_riwayat" placeholder="NO SKPD" style="padding: 10px;">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label" for="user-group">&nbsp;JENIS PAJAK</label>
                            <div class="form-group">
                                <div class="form-line">
                                    <select name="jenis_pajak_id" class="form-control show-tick"  id="jenis_pajak_id" >
                                        @if(count($jenisPajak))
                                            @foreach($jenisPajak as $pajak)
                                                <option value="{{$pajak->jenispajakid}}">{{$pajak->jenispajakid}} - {{$pajak->jenispajak}}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label" for="user-group">&nbsp;STATUS</label>
                            <div class="form-group">
                                <div class="form-line">
                                    <select name="status_riwayat" class="form-control show-tick"  id="status_riwayat" >
                                        <option selected="selected">ALL - Status </option>
                                        <option value="paid">Sudah dibayar</option>
                                        <option value="wait">Belum dibayar</option>
                                        <option value="expired">Kadaluarsa</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label" for="user-group">&nbsp;TAHUN</label>
                            <div class="form-group">
                                <div class="form-line">
                                    <select name="thn" class="form-control show-tick"  id="thn" >
                                        <option selected=”selected”>@php echo date('Y');@endphp</option>
                                        @php
                                        for($i=date('Y')-1; $i>=date('Y')-10; $i-=1){
                                            echo "<option value='$i'> $i </option>";
                                        }
                                        @endphp
                                    </select>
                                </div>
                            </div>
                        </div>



                        <div class="col-md-1">
                            <label class="form-label" for="user-group"></label>
                            <div class="form-group">
                                <button  type="submit" class="btn btn-primary btn-sm right" >CARI</button>
                            </div>
                        </div>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table id="tabel_riwayat" class="table table-bordered table-striped table-hover dataTable"  width="100%">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>KODE BAYAR</th>
                                    <th>VIRTUAL ACCOUNT</th>
                                    <th>NAMA OP</th>
                                    <th>NOPD</th>
                                    <th>JENIS PAJAK</th>
                                    <th>NO SKPD / STPD</th>
                                    <th>JUMLAH HARUS <br>DIBAYAR</th>
                                    <th>TANGGAL EXPIRED</th>
                                    <th>STATUS</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="kode_bayar" class="tab-pane fade">
                    <div class="row clearfix">
                            <div class="signup-box">
                                <div class="logo text-center p-t-35 p-b-30">
                                    <!--<img src="{{asset('images/bprd_logo_white.png')}}" height="100">-->
                                </div>
                                <div class="col-lg-offset-2 col-md-offset-2 col-lg-8 col-md-8 col-sm-12 col-xs-12">
                                    <div class="card m-b-40" style="background-color:#ffffff;box-shadow: 0px 6px 10px 3px rgba(0,0,0,0.3),0px -1px 5px 3px rgba(0,0,0,0.2);border-radius: 10px;">
                                    @include('common.status')
                                    @include('common.errors')

                                        <form id="register_wp" method="POST" action="{{url('/esppt/invoice/getinvoice')}}"  target="_blank">
                                        @csrf
                                        <div class="body p-t-0 p-b-0 p-l-0 p-r-0">

                                            <div class="tab-content p-b-40 p-t-20 p-l-20 p-r-20">
                                                <div role="tabpanel" class="tab-pane fade in active" id="home">
                                                    <div class="input-group">

                                                        <div class="input-group">
                                                        <div class="form-line">
                                                            <input name="jenis" onchange="showFormWP();" type="radio" id="setma" class="with-gap radio-col-green" value="1" checked="checked"/>
                                                            <label for="setma">Setoran Masa (Setma) / Setoran Perbaikan</label>
                                                            <input name="jenis" onchange="showFormWP();" type="radio" id="skpd" class="with-gap radio-col-red" value="2" />
                                                            <label for="skpd">Surat Ketetapan Pajak Daerah / Surat Tagihan Pajak Daerah</label>
                                                        </div>
                                                        </div>

                                                        <div id="formWP" class="input-group">
                                                        </div>

                                                        <div class="row">
                                                            <div class="text-center col-sm-12" name="tombol" id="tombol">

                                                            </div>
                                                        </div>

                                                        <div class="input-group">
                                                            <span class="col-red">*</span>) Wajib Diisi. <br>
                                                            <span class="col-red">*</span>) Silakan menggunakan NOPD baru untuk membuat kode bayar, silahkan cek NOPD masing - masing di menu jenis pajak.
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Riwayat Detail -->
<div class="modal fade" id="riwayat-detail" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <img src="{{asset('images/loader.gif')}}" id="detail-riwayat-loader"><br>
                    </div>
                    <div id = "detail-riwayat-content">
                        <table id="tbl-riwayat-detail" width="100%" class="table table-bordered table-striped table-hover">
                            <thead>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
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
               Please Wait... <br>
                Loading Data...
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

<!-- Bootstrap Material Datetime Picker Css -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" />
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery/jquery.min.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb')}}/plugins/jquery-validation/localization/messages_id.js"></script>
    <style type="text/css">
        body
        {
            position: relative;
            margin: 0;
            padding-bottom: 165px;
            min-height: 100vh;
        }
        #footer-register {
            background: white;
            padding: 15px;
            font-size: 18px;
            line-height: 1;
            position: absolute;
            bottom: 0;
        }

        .form-control {
            margin:3px 0; // form top and bottom margin
        }

        .form-horizontal .control-label{
            text-align: left;
        }
    </style>
@endpush

@push('script')
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Jquery DataTable Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/jquery.dataTables.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
<!-- Moment Plugin JS -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>

<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>

<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>

<script type="text/javascript">



    var cek = $('#myTab a[href="#{{ old('tab') }}"]').tab('show');
    if(typeof cek[0] == 'object'){
        $('#riwayat').css("display", "none");
    }


    var nopd_riwayat 	= '';
	var no_skpd_riwayat	= '';
	var status_riwayat	= '';
    var jenis_pajak_id	= 'ALL';
    var thn	= '';


    $('.get_riwayat').on('click', function(e){
        e.preventDefault();
        $('#kode_bayar').css("display", "none");
        $('#riwayat').css("display", "");
        table.ajax.reload();

    });

    $('.kd_bayar').on('click', function(e){
        e.preventDefault();
        $('#kode_bayar').css("display", "");
        $('#riwayat').css("display", "none");


    });


    $('#form_cari').on('submit', function(e) {
        e.preventDefault();
        $('#tabel_riwayat').dataTable().fnClearTable();
		nopd_riwayat 	= $('#nopd_riwayat').val() ? $('#nopd_riwayat').val() : '';
		no_skpd_riwayat	= $('#no_skpd_riwayat').val() ? $('#no_skpd_riwayat').val() : '';
		status_riwayat	= $('#status_riwayat').val() ? $('#status_riwayat').val() : '';
        jenis_pajak_id	= $('#jenis_pajak_id').val() ? $('#jenis_pajak_id').val() : 'ALL';
        thn	= $('#thn').val() ? $('#thn').val() : '';
        table.ajax.reload();
	});

    $('#tabel_riwayat').on('processing.dt', function ( e, settings, processing ) {
        if (processing) {
            $('#modal-loader').modal({backdrop: false});
        } else {
            $('#modal-loader').modal('hide');
        }
    });


    var table = $('#tabel_riwayat').DataTable({

            dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
            responsive: true,
            serverSide: false,
            processing: true,
            ajax: {
                url: "{{url('/esppt/invoice/getriwayat')}}",
                dataType: "json",
                type: "POST",
                data : function (d) {
                    d._token = "{{csrf_token()}}";
                    d.nopd = nopd_riwayat;
                    d.skpd = no_skpd_riwayat;
                    d.jenis_pajak_id = jenis_pajak_id;
                    d.status = status_riwayat;
                    d.thn = thn;
                }
            },
            language: {
               lengthMenu: "Menampilkan _MENU_ Per Halaman",
               zeroRecords: "Tidak ada data",
               info: "Menampilkan halaman _PAGE_ dari _PAGES_",
               infoEmpty: "Tidak ada data",
               search: "Pencarian:",
               paginate: {
                   previous: "Halaman Sebelumnya",
                   next: "Halaman Selanjutnya",
               },
            },
            columns: [{
                    data: "no",
                    searchable: true,
                    orderable: true,
                    render: function(data, type, row, meta) {
                       // console.log(row);
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {data: "kodebayar"},
                // {data: "noVa"},
                {data: "noVa", "defaultContent": "-"},
                {data: "nama_objek"},
                {data: "nopd"},
                {data: "jenispajak"},
                {data: "no_skpd"},
                {data: "nilai"},
                {data: "tglpermohonan"},
                {
                    searchable: true,
                    orderable: true,
                    render: function(data, type, row, meta) {
                        var status = '';
                        if(row.status_riwayat == 'expired'){
                            status = 'Kadaluarsa';
                        }else if(row.status_riwayat == 'wait'){
                            status = 'Belum dibayar';
                        }else{
                            status = 'Sudah dibayar';
                        }

                        return status;
                    }

                },
                {
                    searchable: false,
                    orderable: false,
                    className: 'text-center',
                    render: function(data, type, row, meta) {
                        return `
                            <a href="javascript:void(0);" onclick="detail_riwayat('${row.kodebayar}','${row.status_riwayat}')"><i class="fas fa-clock"></i>&nbsp;&nbsp;Detail</a>&nbsp;&nbsp;${row.keterangan}</a>`;
                    }

                }
            ]

        });


    function detail_riwayat(kodebayar, status_riwayat) {
        $('#riwayat-detail').modal('show');
        $('#detail-riwayat-loader').show();
        $('#detail-riwayat-content').hide();


        $.ajax({
            type: "POST",
            dataType: "json",
            data: {_token: '{{ csrf_token() }}', kodebayar:kodebayar, status_riwayat:status_riwayat},
            url: "{{ url('esppt/invoice/detail_riwayat') }}",
            success: function(data) {
                var tr_str = '';
                var tr_carabayar = '' ;
                var tr_carabayaratm = '' ;
                var tr_carabayarteller = '' ;
                var tr_carabayarebanking = '' ;
                var tr_carabayarjakone = '' ;
                var tr_carabayarmbanking = '';
                var tr_carabayarmos = '';
                var tr_carabayarcms = '';
                var tr_petunjukbayar = '';
                var tr_petunjukbayaratm = '';
                var tr_petunjukbayarteller = '';
                var tr_petunjukbayarebanking = '';
                var tr_petunjukbayarjakone = '';
                var tr_petunjukbayarmbanking = '';
                var tr_petunjukbayarmos = '';
                var tr_petunjukbayarcms = '';
                var no = 1;
                $.each(data, function(i, v) {
                    tr_str += "<tr><td>NOPD</td><td align='left'>" + v.nopd + "</td></tr>" +
                              "<tr><td>NOMOR SKPD</td><td align='left'>" + v.no_skpd + "</td></tr>" +
                              "<tr><td>NAMA OBJEK</td><td align='left'>" + v.nama_wp + "</td></tr>" +
                              "<tr><td>ALAMAT OBJEK</td><td align='left'>" + v.alamat_wp + "</td></tr>" +
                              "<tr><td colspan='2'>&nbsp;</td></tr>" +
                              "<tr><td>NOMOR VIRTUAL ACCOUNT</td><td align='left'>" + v.noVa + "</td></tr>" +
                              "<tr><td>JUMLAH HARUS DIBAYAR</td><td align='left'>" + v.nilai + "</td></tr>" +
                              "<tr><td>POKOK</td><td align='left'>" + v.pokok + "</td></tr>" +
                              "<tr><td>BUNGA</td><td align='left'>" + v.bunga + "</td></tr>" +
                              "<tr><td>DENDA</td><td align='left'>" + v.denda + "</td></tr>" +
                              "<tr><td>SANKSI</td><td align='left'>" + v.sanksi + "</td></tr>" +
                              "<tr><td>TAHUN PAJAK</td><td align='left'>" + v.thnpajak + "</td></tr>" +
                              "<tr><td>MASA PAJAK</td><td align='left'>" + v.masapajak + "</td></tr> <br>" +
                              "<tr><td colspan='2'>&nbsp;</td></tr>" +
                              "<tr><td><b>CARA BAYAR</b></td><td align='left'><b>" + v.carabayar.deskripsi + "</b></td></tr>"
                              ;

                    var carabayarid = v.carabayar.petunjukbayarva;
                    if (carabayarid) {
                        Object.keys(v.carabayar.petunjukbayarvapetunjuk).forEach(a => {
                            var petunjuk = v.carabayar.petunjukbayarvapetunjuk[a].deskripsi;
                            var rpl_petunjuk = petunjuk;
                                rpl_petunjuk = rpl_petunjuk;
                            tr_petunjukbayar += "<tr><td colspan='2' style='padding-top:2px; padding-bottom:2px;'>&nbsp;</td></tr>"+"<tr><td colspan='2' align='left' style='padding-top:2px; padding-bottom:2px;'><b>"+rpl_petunjuk+"</b></td></tr>";
                        })
                        Object.keys(v.carabayar.petunjukbayarva).forEach(a => {
                            var nomor = v.carabayar.petunjukbayarva[a].nomor;
                            var rpl_nomor = nomor.replace("<p>", "");
                                rpl_nomor = rpl_nomor.replace("</p>", "");
                            var deskripsi = v.carabayar.petunjukbayarva[a].deskripsi;
                            var rpl_deskripsi = deskripsi.replace("<p>", "");
                                rpl_deskripsi = rpl_deskripsi.replace("</p>", "");
                            tr_carabayar += "<tr><td colspan='2' align='left' style='padding-top:2px; padding-bottom:2px;'>"+rpl_nomor+". "+ rpl_deskripsi + "</td></tr>";
                        })
                    }
                    var carabayarid = v.carabayar.petunjukbayarvaatm;
                    if (carabayarid) {
                        Object.keys(v.carabayar.petunjukbayarvapetunjukatm).forEach(a => {
                            var petunjuk = v.carabayar.petunjukbayarvapetunjukatm[a].deskripsi;
                            var rpl_petunjuk = petunjuk;
                                rpl_petunjuk = rpl_petunjuk;
                            tr_petunjukbayaratm += "<tr><td colspan='2' style='padding-top:2px; padding-bottom:2px;'>&nbsp;</td></tr>"+"<tr><td colspan='2' align='left' style='padding-top:2px; padding-bottom:2px;'><b>"+rpl_petunjuk+"</b></td></tr>";
                        })
                        Object.keys(v.carabayar.petunjukbayarvaatm).forEach(a => {
                            var nomor = v.carabayar.petunjukbayarva[a].nomor;
                            var rpl_nomor = nomor.replace("<p>", "");
                                rpl_nomor = rpl_nomor.replace("</p>", "");
                            var deskripsi = v.carabayar.petunjukbayarvaatm[a].deskripsi;
                            var rpl_deskripsi = deskripsi.replace("<p>", "");
                                rpl_deskripsi = rpl_deskripsi.replace("</p>", "");
                            tr_carabayaratm += "<tr><td colspan='2' align='left' style='padding-top:2px; padding-bottom:2px;'>"+rpl_nomor+". "+ rpl_deskripsi + "</td></tr>";
                        })
                    }
                    var carabayarid = v.carabayar.petunjukbayarvateller;
                    if (carabayarid) {
                        Object.keys(v.carabayar.petunjukbayarvapetunjukteller).forEach(a => {
                            var petunjuk = v.carabayar.petunjukbayarvapetunjukteller[a].deskripsi;
                            var rpl_petunjuk = petunjuk;
                                rpl_petunjuk = rpl_petunjuk;
                            tr_petunjukbayarteller += "<tr><td colspan='2' style='padding-top:2px; padding-bottom:2px;'>&nbsp;</td></tr>"+"<tr><td colspan='2' align='left' style='padding-top:2px; padding-bottom:2px;'><b>"+rpl_petunjuk+"</b></td></tr>";
                        })
                        Object.keys(v.carabayar.petunjukbayarvateller).forEach(a => {
                            var nomor = v.carabayar.petunjukbayarva[a].nomor;
                            var rpl_nomor = nomor.replace("<p>", "");
                                rpl_nomor = rpl_nomor.replace("</p>", "");
                            var deskripsi = v.carabayar.petunjukbayarvateller[a].deskripsi;
                            var rpl_deskripsi = deskripsi.replace("<p>", "");
                                rpl_deskripsi = rpl_deskripsi.replace("</p>", "");
                            tr_carabayarteller += "<tr><td colspan='2' align='left' style='padding-top:2px; padding-bottom:2px;'>"+rpl_nomor+". "+ rpl_deskripsi + "</td></tr>";
                        })
                    }
                    var carabayarid = v.carabayar.petunjukbayarvaebanking;
                    if (carabayarid) {
                        Object.keys(v.carabayar.petunjukbayarvapetunjukebanking).forEach(a => {
                            var petunjuk = v.carabayar.petunjukbayarvapetunjukebanking[a].deskripsi;
                            var rpl_petunjuk = petunjuk;
                                rpl_petunjuk = rpl_petunjuk;
                            tr_petunjukbayarebanking += "<tr><td colspan='2' style='padding-top:2px; padding-bottom:2px;'>&nbsp;</td></tr>"+"<tr><td colspan='2' align='left' style='padding-top:2px; padding-bottom:2px;'><b>"+rpl_petunjuk+"</b></td></tr>";
                        })
                        Object.keys(v.carabayar.petunjukbayarvaebanking).forEach(a => {
                            var nomor = v.carabayar.petunjukbayarva[a].nomor;
                            var rpl_nomor = nomor.replace("<p>", "");
                                rpl_nomor = rpl_nomor.replace("</p>", "");
                            var deskripsi = v.carabayar.petunjukbayarvaebanking[a].deskripsi;
                            var rpl_deskripsi = deskripsi.replace("<p>", "");
                                rpl_deskripsi = rpl_deskripsi.replace("</p>", "");
                            tr_carabayarebanking += "<tr><td colspan='2' align='left' style='padding-top:2px; padding-bottom:2px;'>"+rpl_nomor+". "+ rpl_deskripsi + "</td></tr>";
                        })
                    }
                    var carabayarid = v.carabayar.petunjukbayarvajakone;
                    if (carabayarid) {
                        Object.keys(v.carabayar.petunjukbayarvapetunjukjakone).forEach(a => {
                            var petunjuk = v.carabayar.petunjukbayarvapetunjukjakone[a].deskripsi;
                            var rpl_petunjuk = petunjuk;
                                rpl_petunjuk = rpl_petunjuk;
                            tr_petunjukbayarjakone += "<tr><td colspan='2' style='padding-top:2px; padding-bottom:2px;'>&nbsp;</td></tr>"+"<tr><td colspan='2' align='left' style='padding-top:2px; padding-bottom:2px;'><b>"+rpl_petunjuk+"</b></td></tr>";
                        })
                        Object.keys(v.carabayar.petunjukbayarvajakone).forEach(a => {
                            var nomor = v.carabayar.petunjukbayarva[a].nomor;
                            var rpl_nomor = nomor.replace("<p>", "");
                                rpl_nomor = rpl_nomor.replace("</p>", "");
                            var deskripsi = v.carabayar.petunjukbayarvajakone[a].deskripsi;
                            var rpl_deskripsi = deskripsi.replace("<p>", "");
                                rpl_deskripsi = rpl_deskripsi.replace("</p>", "");
                            tr_carabayarjakone += "<tr><td colspan='2' align='left' style='padding-top:2px; padding-bottom:2px;'>"+rpl_nomor+". "+ rpl_deskripsi + "</td></tr>";
                        })
                    }
                    var carabayarid = v.carabayar.petunjukbayarvambanking;
                    if (carabayarid) {
                        Object.keys(v.carabayar.petunjukbayarvapetunjukmbanking).forEach(a => {
                            var petunjuk = v.carabayar.petunjukbayarvapetunjukmbanking[a].deskripsi;
                            var rpl_petunjuk = petunjuk;
                                rpl_petunjuk = rpl_petunjuk;
                            tr_petunjukbayarmbanking += "<tr><td colspan='2' style='padding-top:2px; padding-bottom:2px;'>&nbsp;</td></tr>"+"<tr><td colspan='2' align='left' style='padding-top:2px; padding-bottom:2px;'><b>"+rpl_petunjuk+"</b></td></tr>";
                        })
                        Object.keys(v.carabayar.petunjukbayarvambanking).forEach(a => {
                            var nomor = v.carabayar.petunjukbayarva[a].nomor;
                            var rpl_nomor = nomor.replace("<p>", "");
                                rpl_nomor = rpl_nomor.replace("</p>", "");
                            var deskripsi = v.carabayar.petunjukbayarvambanking[a].deskripsi;
                            var rpl_deskripsi = deskripsi.replace("<p>", "");
                                rpl_deskripsi = rpl_deskripsi.replace("</p>", "");
                            tr_carabayarmbanking += "<tr><td colspan='2' align='left' style='padding-top:2px; padding-bottom:2px;'>"+rpl_nomor+". "+ rpl_deskripsi + "</td></tr>";
                        })
                    }
                    var carabayarid = v.carabayar.petunjukbayarvampos;
                    if (carabayarid) {
                        Object.keys(v.carabayar.petunjukbayarvapetunjukmpos).forEach(a => {
                            var petunjuk = v.carabayar.petunjukbayarvapetunjukmpos[a].deskripsi;
                            var rpl_petunjuk = petunjuk;
                                rpl_petunjuk = rpl_petunjuk;
                            tr_petunjukbayarmos += "<tr><td colspan='2' style='padding-top:2px; padding-bottom:2px;'>&nbsp;</td></tr>"+"<tr><td colspan='2' align='left' style='padding-top:2px; padding-bottom:2px;'><b>"+rpl_petunjuk+"</b></td></tr>";
                        })
                        Object.keys(v.carabayar.petunjukbayarvampos).forEach(a => {
                            var nomor = v.carabayar.petunjukbayarvampos[a].nomor;
                            var rpl_nomor = nomor.replace("<p>", "");
                                rpl_nomor = rpl_nomor.replace("</p>", "");
                            var deskripsi = v.carabayar.petunjukbayarvampos[a].deskripsi;
                            var rpl_deskripsi = deskripsi.replace("<p>", "");
                                rpl_deskripsi = rpl_deskripsi.replace("</p>", "");
                            tr_carabayarmos += "<tr><td colspan='2' align='left' style='padding-top:2px; padding-bottom:2px;'>"+rpl_nomor+". "+ rpl_deskripsi + "</td></tr>";
                        })
                    }
                    var carabayarid = v.carabayar.petunjukbayarvacms;
                    if (carabayarid) {
                        Object.keys(v.carabayar.petunjukbayarvapetunjukcms).forEach(a => {
                            var petunjuk = v.carabayar.petunjukbayarvapetunjukcms[a].deskripsi;
                            var rpl_petunjuk = petunjuk;
                                rpl_petunjuk = rpl_petunjuk;
                            tr_petunjukbayarcms += "<tr><td colspan='2' style='padding-top:2px; padding-bottom:2px;'>&nbsp;</td></tr>"+"<tr><td colspan='2' align='left' style='padding-top:2px; padding-bottom:2px;'><b>"+rpl_petunjuk+"</b></td></tr>";
                        })
                        Object.keys(v.carabayar.petunjukbayarvacms).forEach(a => {
                            var nomor = v.carabayar.petunjukbayarvacms[a].nomor;
                            var rpl_nomor = nomor.replace("<p>", "");
                                rpl_nomor = rpl_nomor.replace("</p>", "");
                            var deskripsi = v.carabayar.petunjukbayarvacms[a].deskripsi;
                            var rpl_deskripsi = deskripsi.replace("<p>", "");
                                rpl_deskripsi = rpl_deskripsi.replace("</p>", "");
                            tr_carabayarcms += "<tr><td colspan='2' align='left' style='padding-top:2px; padding-bottom:2px;'>"+rpl_nomor+". "+ rpl_deskripsi + "</td></tr>";
                        })
                    }
                    Object.keys(v.carabayar.petunjukbayar).forEach(a => {
                        var deskripsi = v.carabayar.petunjukbayar[a].deskripsi;
                        var rpl_deskripsi = deskripsi.replace("<p>", "");
                            rpl_deskripsi = rpl_deskripsi.replace("</p>", "");
                        tr_carabayar += "<tr><td colspan='2' align='left' style='padding-top:2px; padding-bottom:2px;'>"+no+". "+ rpl_deskripsi + "</td></tr>";
                        no++;
                    })

                });

                $("#tbl-riwayat-detail tbody").html(tr_str+tr_petunjukbayarteller+tr_carabayarteller+tr_petunjukbayarebanking+tr_carabayarebanking+tr_petunjukbayaratm+tr_carabayaratm+tr_petunjukbayar+tr_carabayar+tr_petunjukbayarjakone+tr_carabayarjakone+tr_petunjukbayarmbanking+tr_carabayarmbanking+tr_petunjukbayarmos+tr_carabayarmos+tr_petunjukbayarcms+tr_carabayarcms);
                $('#detail-riwayat-content').show();
                $('#detail-riwayat-loader').hide();
            },
            error: function(data) {
                console.log(data);
                $('#detail-riwayat-loader').hide();
            }
        });
    }




    $('#cek_nop').validate({
        rules: {
            'nop': {
                required: true
            }
        },
        highlight: function (input) {
            console.log(input);
            $(input).parents('.form-line').addClass('error');
        },
        unhighlight: function (input) {
            $(input).parents('.form-line').removeClass('error');
        },
        errorPlacement: function (error, element) {
            $(element).parents('.input-group').append(error);
            $(element).parents('.form-group').append(error);
        }
    });

    function checkBank(id, deskripsi) {
        $.ajax({
            url: "{{url('checkBank')}}",
            data: {_token: '{{ csrf_token() }}', id: id, deskripsi: deskripsi},
            type: 'POST',
            success: function(data) {
                console.log(data);
                $('#bank').remove();
                $('#caranya').remove();
                $('#konfirmasi').remove();
                $('.carabayarva').remove();
                $('#pembayaran tr:last').after(data);
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function checkCaranya(id) {
        $.ajax({
            url: "{{url('checkCaranya')}}",
            data: {_token: '{{ csrf_token() }}', id: id},
            type: 'POST',
            success: function(data) {
                console.log(data);
                $('#caranya').remove();
                $('#konfirmasi').remove();
                $('.carabayarva').remove();
                $('#pembayaran tr:last').after(data);
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    $(function() {
        showFormWP();
    });

    function showFormWP() {
        $('#type').val('');
        var html = '<label class="form-label">Jenis Pajak<span class="col-red">*</span></label>'+
                    '<div class="input-group">'+
                        '<select class="form-control show-tick" id="wp-wilayah" name="pajak">'+
                            '<option>-- Pilih Jenis Pajak --</option>'+
                            '<option value="hotel">PBJT Jasa Perhotelan</option>'+
                            '<option value="restoran">PBJT Jasa Makanan/Minuman</option>'+
                            '<option value="hiburan">PBJT Jasa Kesenian dan Hiburan</option>'+
                            '<option value="parkir">PBJT Jasa Parkir</option>'+
                            '<option value="pbbkb">PBJT Jasa PBBKB</option>'+
                        '</select>'+
                    '<label class="form-label">NOPD <span class="col-red">*</span></label>'+
                        '<div class="form-line">'+
                            '<input type="text" class="form-control" name="nop" id="nop" placeholder="Nomor Objek Pajak Daerah" required style="padding: 10px;">'+
                        '</div>';

        var nanti = '<label class="form-label">Masa Pajak<span class="col-red">*</span></label>'+
                    '<div class="input-group">'+
                        '<div class="form-line">'+
                            '<input type="text" class="form-control" name="masapajak" id="masapajak" placeholder="Masa Pajak" required style="padding: 10px;">'+
                        '</div>'+
                        '<img src="{{asset("images/loads.gif")}}" id="loadwp-npwp" style="display: none;">'+
                        '<label id="wp-npwp-error" class="error" for="wp-npwp" style="display: none;"></label>'+
                    '</div>'+
                    '<label class="form-label">Tahun Pajak<span class="col-red">*</span></label>'+
                    '<div class="input-group">'+
                        '<div class="form-line">'+
                            '<input type="text" class="form-control" name="tahunpajak" id="tahunpajak" placeholder="Tahun Pajak" required style="padding: 10px;">'+
                        '</div>'+
                        '<img src="{{asset("images/loads.gif")}}" id="loadwp-npwp" style="display: none;">'+
                        '<label id="wp-npwp-error" class="error" for="wp-npwp" style="display: none;"></label>'+
                    '</div>'+
                    '<label class="form-label">Pokok Pajak<span class="col-red">*</span></label>'+
                    '<div class="input-group">'+
                        '<div class="form-line">'+
                            '<input type="text" class="form-control" name="pokok" id="pokok" placeholder="Nilai Pokok Pajak" required style="padding: 10px;">'+
                        '</div>'+
                        '<img src="{{asset("images/loads.gif")}}" id="loadwp-npwp" style="display: none;">'+
                        '<label id="wp-npwp-error" class="error" for="wp-npwp" style="display: none;"></label>'+
                    '</div>'+
                    '<label class="form-label">Bunga<span class="col-red">*</span></label>'+
                    '<div class="input-group">'+
                        '<div class="form-line">'+
                            '<input type="text" class="form-control" name="bunga" id="bunga" placeholder="Bunga Pajak" required style="padding: 10px;">'+
                        '</div>'+
                        '<img src="{{asset("images/loads.gif")}}" id="loadwp-npwp" style="display: none;">'+
                        '<label id="wp-npwp-error" class="error" for="wp-npwp" style="display: none;"></label>'+
                    '</div>'+
                    '<label class="form-label">Sanksi Pajak<span class="col-red">*</span></label>'+
                    '<div class="input-group">'+
                        '<div class="form-line">'+
                            '<input type="text" class="form-control" name="sanksi" id="sanksi" placeholder="sanksi Pajak" required style="padding: 10px;">'+
                        '</div>'+
                        '<img src="{{asset("images/loads.gif")}}" id="loadwp-npwp" style="display: none;">'+
                        '<label id="wp-npwp-error" class="error" for="wp-npwp" style="display: none;"></label>'+
                    '</div>'+
                    '<label class="form-label">Denda Pajak<span class="col-red">*</span></label>'+
                    '<div class="input-group">'+
                        '<div class="form-line">'+
                            '<input type="text" class="form-control" name="denda" id="denda" placeholder="denda Pajak" required style="padding: 10px;">'+
                        '</div>'+
                        '<img src="{{asset("images/loads.gif")}}" id="loadwp-npwp" style="display: none;">'+
                        '<label id="wp-npwp-error" class="error" for="wp-npwp" style="display: none;"></label>'+
                    '</div>';

        var npwp = '<label class="form-label">Jenis Pajak<span class="col-red">*</span></label>'+
                    '<div class="input-group">'+
                        '<select class="form-control show-tick" id="wp-wilayah" name="pajak">'+
                            '<option>-- Pilih Jenis Pajak --</option>'+
                            '<option value="PAT">Pajak Air Tanah</option>'+
                            '<option value="REKLAME">Pajak Reklame</option>'+
                            '<option value="hotel">PBJT Jasa Perhotelan</option>'+
                            '<option value="restoran">PBJT Jasa Makanan/Minuman </option>'+
                            '<option value="hiburan">PBJT Jasa Kesenian dan Hiburan</option>'+
                            '<option value="parkir">PBJT Jasa Parkir</option>'+
                            '<option value="bphtb">Pajak BPHTB</option>'+
                        '</select>'+
                        '<label class="form-label">No SKPD/STPD<span class="col-red">*</span></label>'+
                        '<div class="form-line">'+
                            '<input type="text" class="form-control" name="stpd" id="stpd" placeholder="Isi Nomor SKPD/STPD" required style="padding: 10px;">'+
                        '</div>'+
                        '<img src="{{asset("images/loads.gif")}}" id="loadwp-npwp" style="display: none;">'+
                        '<label id="wp-npwp-error" class="error" for="wp-npwp" style="display: none;"></label>'+
                            '<table class="table table-bordered table-striped table-hover" id="pembayaran">'+
                                '<tr>'+
                                    '<th width="200">Pilih Metode Pembayaran</th>'+
                                    '<td id="carabayar">'+
                                        '<div class="input-group">'+
                                        '@foreach($carabayar as $cara)'+
                                            '<input name="carabayar" type="radio" id="cara{{$cara->carabayarid}}" class="with-gap radio-col-blue" value="{{$cara->carabayarid}}" onchange="checkBank(\'{{$cara->carabayarid}}\', \'{{$cara->deskripsi}}\');">'+
                                            '<label for="cara{{$cara->carabayarid}}">{{$cara->deskripsi}}</label>'+
                                        '@endforeach'+
                                        '</div>'+
                                    '</td>'+
                                '</tr>'+
                            '</table>';

                    var tombol = '<div class="text-center" width="100%">'+
                                 '<div class="col-sm-12">'+
                                 '<button class="btn btn-block bg-green waves-effect" style="border-radius: 10px;" type="submit">KIRIM</button>'+
                                 '</div>'+
                                 '</div>';

        if ($('#setma').is(':checked')) {
            $('#formWP').html(html);
            $('#tombol').html(tombol);
            // $('#nop').inputmask('999.99.99.99.9999', { placeholder: '________________' });
            $('#wp-npwp').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });
            //$('#wp-wilayah').selectpicker();
        } else if ($('#skpd').is(':checked')) {
            $('#formWP').html(npwp);
            // $('#tombol').html('');
            $('#tombol').html(tombol);
           // $('#stpd').inputmask('99.99.99.9999.9999.99', { placeholder: '__.__.__.____.____.__' });
        }
                    '</div>'

    }

    document.addEventListener('alpine:init', () => {
        Alpine.store('virtualAccount', {
            getIsVaAktif: function (){
                return this.aktif.noVa != '';
            },
            confirmationVaAktif: function(opt){
                const options = opt || {
                    title: "Simpan Virtual Account?",
                    text: `Terdapat Tagihan Virtual Account Aktif yang belum terbayarkan <br/>dengan detail Tagihan:<br/>
                    <div class="jumbotron">
                        <div class="row">
                            <div class="col-sm-6">
                                <div>No. Virtual Account</div>
                                <h5 x-text="'${this.aktif.noVa}'"></h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 ">
                                <div>Total Tagihan</div>
                                <h5 x-text="'${this.aktif.totalTagihan}'"></h5>
                            </div>
                            <div class="col-sm-6 ">
                                <div>Status</div>
                                <h5 x-text="'${this.aktif.status}'"></h5>
                            </div>
                        </div>
                    </div>
                    Dengan melakukan <b>Proses Tagihan Baru</b>, maka Virtual Account Aktif sebelumnya akan dibatalkan<hr/>`,
                    html: true,
                    type: "info",
                    showCancelButton: true,
                    confirmButtonColor: "#1f91f3",
                    confirmButtonText: "Proses Tagihan Baru",
                    cancelButtonText: "Batal",
                };
                return new Promise((resolve) => {
                    if (this.getIsVaAktif())
                        swal(options, (value) => resolve(value))
                    else
                        resolve(true);
                });
            },
            prosesVirtualAccount: function(){
                this.setLoading(true);
                $.ajax({
                    url: "{{url('esppt/invoice-virtual-account')}}",
                    dataType: "json",
                    type: "POST",
                    data: { _token: '{{ csrf_token() }}', list: this.getListChecked(), bank: this.selectedBank},
                    success: (response) => {
                        if (response.status){
                            this.removeStorage();
                            swal({
                                title: "Berhasil!",
                                text: response.message,
                                type: 'success',
                            }, () => {
                                this.resetVirtualAccount(response);
                            });
                        } else {
                            toastr.error(response.message)
                        }
                        this.setLoading(false);
                    },
                    error: (err, response, test, as) => {
                        toastr.error("Terjadi kesalahan. Silahkan hubungi administrator!")
                        this.setLoading(false);
                    }
                });
            },
            editVirtualAccount: function () {
                this.confirmationEditVaAktif().then(isConfirmed => {
                    if (isConfirmed){
                        var datatable = this.tableCreate.DataTable();
                        var listInTablesAktif = $("#table-list-tagihan-aktif").DataTable().rows().data();
                        datatable.rows().remove();
                        if (listInTablesAktif.length > 0){
                            datatable.rows.add(listInTablesAktif).draw();
                        }
                        this.hitungTagihan();
                        this.showCreate = true;
                        $('#tab-virtual-account a[href="#create"]').tab('show')
                    }
                });
            },
            confirmationEditVaAktif: function(){
                return this.confirmationVaAktif({
                    title: "Edit Virtual Account?",
                    text: `Dengan melakukan Edit Virtual Account, maka Virtual Account aktif sebelumnya akan dibatalkan<hr/>`,
                    html: true,
                    type: "info",
                    showCancelButton: true,
                    confirmButtonColor: "#1f91f3",
                    confirmButtonText: "Lanjutkan",
                    cancelButtonText: "Kembali",
                });
            },
            confirmationVaAktif: function(opt){
                const options = opt || {
                    title: "Simpan Virtual Account?",
                    text: `Terdapat Tagihan Virtual Account Aktif yang belum terbayarkan <br/>dengan detail Tagihan:<br/>
                    <div class="jumbotron">
                        <div class="row">
                            <div class="col-sm-6">
                                <div>No. Virtual Account</div>
                                <h5 x-text="'${this.aktif.noVa}'"></h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 ">
                                <div>Total Tagihan</div>
                                <h5 x-text="'${this.aktif.totalTagihan}'"></h5>
                            </div>
                            <div class="col-sm-6 ">
                                <div>Status</div>
                                <h5 x-text="'${this.aktif.status}'"></h5>
                            </div>
                        </div>
                    </div>
                    Dengan melakukan <b>Proses Tagihan Baru</b>, maka Virtual Account Aktif sebelumnya akan dibatalkan<hr/>`,
                    html: true,
                    type: "info",
                    showCancelButton: true,
                    confirmButtonColor: "#1f91f3",
                    confirmButtonText: "Proses Tagihan Baru",
                    cancelButtonText: "Batal",
                };
                return new Promise((resolve) => {
                    if (this.getIsVaAktif())
                        swal(options, (value) => resolve(value))
                    else
                        resolve(true);
                });
            }
        })
    })

    function batalKodeBayar(kodebayar, slug, tipe){
        swal({
            title: "Konfirmasi",
            icon:"question",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Batalkan!",
            showLoaderOnConfirm: true,
            // inputPlaceholder: "Isi Pesan",
            animation: "slide-from-top",
            text: "Anda yakin untuk membatalkan kodebayar "+kodebayar+" ?",
            // html: true,
        }, function (inputValue) {
            // const pesanTextarea = $('#pesanTextarea').val();
            console.log(inputValue);
            if (inputValue) {
                $.ajax({
                    url: '{{url("/wp")}}/'+slug+'/'+'pembayaran/kodebayar/batal',
                    type: "POST",
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                            "content"
                        ),
                    },
                    data: { kodebayar: kodebayar, tipe: tipe },
                    dataType: "JSON",
                    beforeSend: function () {
                        // block_page('Data sedang di proses . . ');
                    },
                    success: function (data) {
                        swal({
                            // title: data.success ? "Berhasil!" : "Gagal",
                            title: 'Informasi',
                            icon: data.status ? "success" : "error",
                            text: data.message,
                            showCancelButton: false,
                        }, function(input) {
                            window.location.reload();
                        })
                    },
                    error: function (data) {

                    },
                    complete: function () {
                        // $.unblockUI();
                    },
                });
            }
        });
    }
</script>
@endpush
