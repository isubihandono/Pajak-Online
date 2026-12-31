@extends('layouts.registerbsb2')
@section('title', 'eSPPT Download Information')
@section('content')
<div class="signup-box">

    <div class="logo text-center p-t-35 p-b-30">
        <!--<img src="{{asset('images/bprd_logo_white.png')}}" height="100">-->
    </div>
    <div class="col-lg-offset-2 col-md-offset-2 col-lg-8 col-md-8 col-sm-12 col-xs-12">
        <div class="card m-b-40" style="background-color:#ffffff;box-shadow: 0px 6px 10px 3px rgba(0,0,0,0.3),0px -1px 5px 3px rgba(0,0,0,0.2);border-radius: 10px;">
        @include('common.status')
        @include('common.errors')

        <div class="body p-t-0 p-b-0 p-l-0 p-r-0">
            <ul class="nav nav-tabs tab-col-none tab-nav-right text-center" role="tablist">
                <li role="presentation" class="active" style="width: 100%;">
                    <a href="#home" data-toggle="tab" style="border-radius: 10px 10px 0 0; height: 50px; color: #5E5E5F;">
                       Informasi Download eSPPT
                    </a>
                </li>

            </ul>
            @if(isset($err) && !empty($err))
                <div id="error" class="input-group">
                    <ul class="error col-red">
                        <li>{{$err}}</li>
                    </ul>
                </div>
            @endif

            <div class="tab-content p-b-40 p-t-20 p-l-20 p-r-20">
                <div role="tabpanel" class="tab-pane fade in active" id="home">
                    <div class="input-group">
                        <label class="form-label">Telah Di Download Sebanyak</label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="jml_download" id="jml_download" readonly="true" style="padding: 10px;" value="{{ $jml_download }} kali">
                            </div>
                        </div>
                        <label class="form-label">Terakhir Di Download Oleh <a href="" onclick="show_riwayat_unduhan(event)">(Riwayat Unduhan)</a></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="nama" id="nama" readonly="true" style="padding: 10px;" value="{{  isset($esppt->nama_pengunduh) ? $esppt->nama_pengunduh : '-' }}">
                            </div>
                        </div>
                        <label class="form-label">Terakhir Di Download Pada</label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="tgl_download" id="tgl_download" readonly="true" style="padding: 10px;" value="{{  isset($esppt->tgl_kirim) ? $esppt->tgl_kirim : '-' }}">
                            </div>
                        </div>
                        @if($versi!=null)
                        <label class="form-label">Versi Cetakan</label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="versi_cetakan" id="versi_cetakan" readonly="true" style="padding: 10px;" value="{{ $versi }}">
                            </div>
                        </div>
                        @endif
                        <label class="form-label">Unduh eSPPT</label>
                        <div class="input-group">
                            <div class="form-line">
                                <a href="{{ $url_download }}" target="_blank">ESPPT_{{ $esppt->nop }}_{{ $esppt->thn_pajak }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="clearfix"></div>

<!-- Modal Riwayat Pengunduhan -->
<div class="modal fade" id="riwayat-pengunduhan-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Riwayat Pengunduhan</h4>
            </div>
            <div class="modal-body">
                <table id="tbl-riwayat-pengunduhan" width="100%" class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Nama Pengunduh</th>
                            <th>Tanggal Unduh</th>
                        </tr>
                    </thead>
                </table>
            </div>
            <div class="modal-footer">
                <p align="center">Apabila terjadi pengunduhan oleh yang tidak berhak, dapat menghubungi Kantor Unit Pelayanan Pemungutan Pajak Daerah (UPPPD) setempat. <br>
                Alamat dan Kontak Kantor UPPPD bisa dilihat di <a href="https://bapenda.jakarta.go.id/pelayanan/upppd">https://bapenda.jakarta.go.id/pelayanan/upppd</a></p>
            </div>
        </div>
    </div>
</div>

<div class="col-xs-12 p-t-20" id="footer-register">
    <div class="container text-center">
        <div class="col-md-3 p-t-15 font-28 hidden-sm hidden-xs">
            <i class="fas fa-phone col-green"></i> 1500-177
        </div>
        <div class="col-md-6 p-t-15 font-14">
            <p class="text-muted small mb-4 mb-lg-0 col-black">
                &copy; Badan Pendapatan Daerah<br>
                Gedung Dinas Teknis Jl. Abdul Muis No.66<br>
                Jakarta Pusat - Daerah Khusus Ibukota Jakarta 10110
            </p>
            <p class="text-muted small mb-4 mb-lg-0 col-black"> Sertifikat elektronik dijamin oleh<br>
                <img src="{{asset('images/logo_bsre.png')}}" height="50">
            </p>
        </div>
        <div class="col-md-3 p-t-15 font-28 hidden-sm hidden-xs">
            <a href="https://www.facebook.com/Humaspajakjakarta" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fa fa-facebook-square"></i></a>
            <a href="https://www.instagram.com/humaspajakjakarta" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fa fa-instagram"></i></a>
            <a href="https://twitter.com/humaspajakjkt" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fa fa-twitter-square"></i></a>
        </div>
    </div>
</div>
@endsection

@push('style')
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<!-- Bootstrap Material Datetime Picker Css -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" />
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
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
    </style>
@endpush

@push('script')
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Jquery DataTable Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/jquery.dataTables.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
<script type="text/javascript">
    $('#tbl-riwayat-pengunduhan').DataTable({
        data: <?php echo $download_history ?>,
        searching: false,
        order: [],
        columns: [
            { data: "nama_pengunduh" },
            { data: "tgl_kirim" }
        ]
    });

    function show_riwayat_unduhan(e) {
        e.preventDefault();
        $('#riwayat-pengunduhan-modal').modal('show');
    }
</script>
@endpush
