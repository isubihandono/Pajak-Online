@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">Cek Invoice</h1>
    </div>
</div>
@endsection

@section('content')
@include('common.status')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <div class="col-lg-offset-2 col-md-offset-2 col-lg-8 col-md-8 col-sm-12 col-xs-12">
                    <div class="card m-b-40" style="background-color:#ffffff;box-shadow: 0px 6px 10px 3px rgba(0,0,0,0.3),0px -1px 5px 3px rgba(0,0,0,0.2);border-radius: 10px;">
                    @include('common.status')
                    @include('common.errors')

                    <form id="register_wp" method="POST" action="{{url('/esppt/getinvoice')}}">                             
                    @csrf
                    <div class="body p-t-0 p-b-0 p-l-0 p-r-0">
                        <ul class="nav nav-tabs tab-col-none tab-nav-right text-center" role="tablist">
                            <li role="presentation" class="active" style="width: 100%;">
                                <a href="#home" data-toggle="tab" style="border-radius: 10px 10px 0 0; height: 50px; color: #5E5E5F;">
                                Formulir Permohonan Cetak Invoice
                                </a>
                            </li>
                            
                        </ul>
                        <div class="tab-content p-b-40 p-t-20 p-l-20 p-r-20">
                            <div role="tabpanel" class="tab-pane fade in active" id="home">
                                <div class="input-group">                    
                                    
                                    <div class="input-group">
                                    <div class="form-line">
                                        <input name="jenis" onchange="showFormWP();" type="radio" id="setma" class="with-gap radio-col-green" value="1"/>
                                        <label for="setma">Setoran Masa (Setma)</label>
                                        <input name="jenis" onchange="showFormWP();" type="radio" id="skpd" class="with-gap radio-col-red" value="2" />
                                        <label for="skpd">Surat Ketetapan Pajak Daerah / Surat Tagihan Pajak Daerah</label>
                                    </div>
                                    </div>

                                    <div id="formWP">
                                    </div>

                                    <div class="input-group">
                                    <label for="captcha">Captcha</label>
                                    {!! NoCaptcha::renderJs() !!}
                                    {!! NoCaptcha::display() !!}
                                    </div>
                                    
                                    
                                    
                                    <div class="row">
                                        <div class="col-xs-6">
                                            <button class="btn btn-block bg-green waves-effect" style="border-radius: 10px;" type="submit">KIRIM</button>
                                        </div>

                                        <div class="col-xs-6">
                                            <a href="https://pajakonline.jakarta.go.id/esppt" class="btn btn-block bg-blue waves-effect" style="border-radius: 10px;"><i class="glyphicon glyphicon-th-list"></i> KEMBALI</a>
                                        </div>            
                                        
                                    </div>                    

                                    <div>
                                        <span class="col-red">*</span>) Wajib Diisi.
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

    function showFormWP() {
        $('#type').val('');
        var html = '<label class="form-label">Jenis Pajak<span class="col-red">*</span></label>'+
                    '<div class="input-group">'+ 
                        '<select class="form-control show-tick" id="wp-wilayah" name="pajak">'+
                            '<option>-- Pilih Jenis Pajak --</option>'+
                            '<option value="hotel">Pajak Hotel</option>'+
                            '<option value="restoran">Pajak Restoran</option>'+
                            '<option value="hiburan">Pajak Hiburan</option>'+
                            '<option value="parkir">Pajak Parkir</option>'+
                            '<option value="penerangan">Pajak Penerangan</option>'+
                            '<option value="pbbkb">Pajak PBBKB</option>'+
                        '</select>'+
                    '</div>'+
                    '<label class="form-label">NOPD<span class="col-red">*</span></label>'+
                    '<div class="input-group">'+
                        '<div class="form-line">'+
                            '<input type="text" class="form-control" name="nop" id="nop" placeholder="Nomor Objek Pajak Daerah" required style="padding: 10px;">'+
                        '</div>'+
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
                    
        var npwp = '<label class="form-label">Wilayah <span class="col-red">*</span></label>'+
                    '<div class="input-group">'+
                        '<select class="form-control show-tick" id="wp-wilayah" name="pajak">'+
                            '<option>-- Pilih Wilayah --</option>'+
                            '<option value="PAT">Pajak Air Tanah</option>'+
                            '<option value="REKLAME">Reklame</option>'+
                        '</select>'+
                    '</div>'+
                    '<label class="form-label">No SKPD/STPD<span class="col-red">*</span></label>'+
                    '<div class="input-group">'+
                        '<div class="form-line">'+
                            '<input type="text" class="form-control" name="skpd" id="skpd" placeholder="Nomor SKPD/STPD" required style="padding: 10px;">'+
                        '</div>'+
                        '<img src="{{asset("images/loads.gif")}}" id="loadwp-npwp" style="display: none;">'+
                        '<label id="wp-npwp-error" class="error" for="wp-npwp" style="display: none;"></label>'+
                    '</div>';
        if ($('#setma').is(':checked')) {
            $('#formWP').html(html);
            $('#wp-nik').inputmask('9999999999999999', { placeholder: '________________' });
            $('#wp-npwp').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });
            $('#wp-wilayah').selectpicker();
        } else if ($('#skpd').is(':checked')) {
            $('#formWP').html(npwp);
            $('#wp-npwp').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });
        }
    }
</script>
@endpush
