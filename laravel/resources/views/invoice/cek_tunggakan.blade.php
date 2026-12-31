@extends('layouts.registerbsb2')
@section('title', 'DAFTAR')
@section('content')
<div class="signup-box">

    <div class="logo text-center p-t-35 p-b-30">
        <img src="{{asset('images/bprd_logo_white.png')}}" height="100">
    </div>
    <div class="col-lg-offset-4 col-md-offset-2 col-lg-4 col-md-8 col-sm-12 col-xs-12">
        <div class="card m-b-40" style="background-color:#ffffff;box-shadow: 0px 6px 10px 3px rgba(0,0,0,0.3),0px -1px 5px 3px rgba(0,0,0,0.2);border-radius: 10px;">
        @include('common.status')
        @include('common.errors')

            <form id="register_wp" method="POST" action="{{url('/esppt/cekTunggakan')}}">                             
            @csrf
            <div class="body p-t-0 p-b-0 p-l-0 p-r-0">
                <ul class="nav nav-tabs tab-col-none tab-nav-right text-center" role="tablist">
                    <li role="presentation" class="active" style="width: 100%;">
                        <a href="#home" data-toggle="tab" style="border-radius: 10px 10px 0 0; height: 60px; color: #5E5E5F;">
                        Informasi SPPT PBB-P2
                        </a>
                    </li>
                    
                </ul>
                <div class="tab-content p-b-20 p-t-20 p-l-20 p-r-20">
                    <div role="tabpanel" class="tab-pane fade in active" id="home">
                        <div class="input-group">                    
                            <label class="form-label">NOP PBB-P2 (Sesuai SPPT)</label>
                            <div class="input-group">
                                <div class="form-line">
                                    <input type="text" class="form-control" name="nop" id="nop" placeholder="Contoh: 317301000100100100" style="padding: 10px;">
                                </div>
                            </div>
                            <!--
                            <div class="input-group">
                            <label for="captcha">Captcha</label>
                            {!! NoCaptcha::renderJs() !!}
                            {!! NoCaptcha::display() !!}
                            </div>
                            -->
                            
                            
                            <div class="row">
                                <div class="col-sm-12">
                                    <button class="btn btn-block bg-green waves-effect" style="border-radius: 10px;" type="submit">Cari</button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="text-center col-sm-12">
                                    <a href="{{url('/esppt')}}"><em>Kembali ke Halaman E-SPPT</em></a>
                                </div>         
                            </div>

                        </div>
                    </div>
                </div>
            </div>                                
            </form>
        </div>
    </div>
</div>


@if(!empty($validasi))
<div class="clearfix"></div>
<div class="col-xs-12 p-t-20">
    <div class="container text-center">
    <div class="card"  style="border-radius: 10px;">
        <div class="header">
            <h2>
            Daftar Nilai SPPT PBB-P2 Seluruh Tahun
            </h2>
        </div>
        <div class="body">
            <div class="row clearfix">
                    <div class="table-responsive">
                        <!-- DATA TABLE PELAYANAN -->
                        @if(!empty($validasi))
                        <div id="tunggakan">
                            <table class="table table-bordered table-striped table-hover dataTable" id="pelayanan-table">
                                <thead>
                                    <tr>
                                        <th><center>NOP</center></th>
                                        <th><center>Tahun SPPT</center></th>
                                        <th><center>Nilai PBB-P2</center></th>
                                        <th><center>Tanggal Pembayaran</center></th>
                                        <th><center>Status Pembayaran</center></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($validasi as $valid)
                                    <tr>
                                        <td>{{ $valid->NOP }}</td> 
                                        <td>{{ $valid->thn_pajak_sppt }}</td> 
                                        <td>Rp. {{ number_format($valid->PBB_YG_HARUS_DIBAYAR_SPPT) }}</td> 
                                        <td>{{ date('d-m-Y',strtotime($data->tgl_last_bayar)) }}</td> 
                                        @if($valid->status_pembayaran == 'LUNAS') {
                                            <td class="bg-blue">{{ $valid->status_pembayaran }}</td> 
                                        @} else {
                                            <td class="bg-red">{{ $valid->status_pembayaran }}</td> 
                                        @} 
                                        @endif    
                                    </tr> 
                                    @endforeach
                                   
                                </tbody>
                            </table>
                        </div>
                        
                          @endif  
                    </div>
            </div>                                      
        </div>
    </div>
    </div>                                        

</div>

<div class="clearfix"></div>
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
    </style>
@endpush

@push('script')
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>

<!-- Moment Plugin JS -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>

<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<script type="text/javascript">
    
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

      
</script>
@endpush
