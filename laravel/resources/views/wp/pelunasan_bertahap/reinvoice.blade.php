@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">Permohonan Pelunasan Bertahap PBB-P2</h1>
    </div>
</div>
@endsection

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>INVOICE TAHAPAN PEMBAYARAN - SELESAI</h2>
            </div>
            <div class="body">

                <div id="wizard_horizontal">
                    <h2>Informasi Rinci Invoice dan Kode Bayar Anda</h2>

                        <h4>Data Pemohon</h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th width="240">ID Pemohon</th>
                                <td id="namawp">{{$mpelunasan->nik_npwp_pemohon}}</td>
                            </tr>
                            <tr>
                                <th>Nama Pemohon</th>
                                <td id="alamatwp">{{$mpelunasan->nama_pemohon}}</td>
                            </tr>
                            <tr>
                                <th>Hubungan Pemohon dengan Wajib Pajak</th>
                                <td id="alamatwp">{{$mpelunasan->status_hub}}</td>
                            </tr>

                        </table>
                        <h4>Data Wajib Pajak </h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th width="240">Nama</th>
                                <td id="namawp">{{$dataWp->nm_wp_sppt}}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td id="alamatwp">{{$dataWp->alamat_wp}}</td>
                            </tr>
                        </table>
                        <h4>Data Objek Pajak </h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th width="240">Jenis Pajak</th>
                                <td id="jeniswp">PBB</td>
                            </tr>
                            <tr>
                                <th>Nomor Objek Pajak</th>
                                <td id="nop">{{$dataWp->nop}}</td>
                            </tr>
                            <tr>
                                <th>Alamat Objek Pajak</th>
                                <td id="propinsiop">{{$dataWp->alamat_op}}</td>
                            </tr>
                            <tr>
                                <th>Provinsi</th>
                                <td id="propinsiop">DKI JAKARTA</td>
                            </tr>
                            <tr>
                                <th>Kota/Kab</th>
                                <td id="kotaop">{{kota($dataWp->kd_dati2)}}</td>
                            </tr>
                            <tr>
                                <th>Kecamatan</th>
                                <td id="kecamatanop">{{kecamatan($dataWp->kd_dati2, $dataWp->kd_kecamatan)}}</td>
                            </tr>
                            <tr>
                                <th>Kelurahan</th>
                                <td id="kelurahanop">{{kelurahan($dataWp->kd_dati2, $dataWp->kd_kecamatan, $dataWp->kd_kelurahan)}}</td>
                            </tr>
                            <tr>
                                <th>Luas Bumi</th>
                                <td id="luasbumi">{{fnumber($dataWp->luas_bumi_sppt)}} m<sup>2</sup></td>
                            </tr>
                            <tr>
                                <th>Luas Bangunan</th>
                                <td id="luasbangunan">{{fnumber($dataWp->luas_bng_sppt)}} m<sup>2</sup></td>
                            </tr>
                        </table>
                        <h4>Jumlah Tahapan Pelunasan</h4>
                        <table class="table table-bordered table-striped table-hover">
                             <tr>
                                <th width="440">Pelunasan Tahap 1 <br>(minimal 33% dari total dan jatuh tempo pada 31 Okt 2022)</th>
                                <td width="50"><span>Rp.</span></td>
                                <th width="100"><input type="text" class="form-control text-right currency" name="cicilan[]" id="cicilan1" placeholder="Pembayaran Pertama 1/3" value="{{fnumber($wep[1])}}" style="padding: 10px;" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" readonly></td>
                                <td width="200"><h6>Kode Bayar 1 :</h6></td>
                                <td ><h6>{{$kodes[1]}}</h6></td>
                            </tr>
                            <tr>
                                <th>Pelunasan Tahap 2 <br>(50% dari sisa total dan jatuh tempo pada 30 Nov 2022)</th>
                                <td><span>Rp.</span></td>
                                <td><input type="text" class="form-control text-right currency" name="cicilan[]" id="cicilan2"  placeholder="Pembayaran Kedua 1/2 dari sisa" value="{{fnumber($wep[2])}}" style="padding: 10px;" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" readonly></td>
                                <td width="200"><h6>Kode Bayar 2 :</h6></td>
                                <td><h6>{{$kodes[2]}}</h6></td>
                            </tr>
                            <tr>
                                <th>Pelunasan Tahap 3 <br>(sisa pelunasan dan jatuh tempo pada 15 Des 2022)</th>
                                <td><span>Rp.</span></td>
                                <td><input type="text" class="form-control text-right currency" name="cicilan[]" id="cicilan3" placeholder="Pembayaran Sisa" value="{{fnumber($wep[3])}}" style="padding: 10px;" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" readonly></td>
                                <td width="200"><h6>Kode Bayar 3 :</h6></td>
                                <td><h6>{{$kodes[3]}}</h6></td>
                            </tr>
                            <tr>
                                <th>Total Pelunasan</th>
                                <td><span>Rp.</span></td>
                                <td style="text-align: left;" colspan="3">{{fnumber($dataWp->pbb_yg_harus_dibayar_sppt)}} </td>
                            </tr>
                            <tr>
                                 <td colspan="5">
                                    <br>
                                    <hr>
                                    <h4>Cara Pembayaran</h4>
                                    @foreach($mbayarpajak->carabayar->petunjukbayar as $petunjuk)
                                    {!!$petunjuk->nomor!!}. {!!$petunjuk->deskripsi!!}<br>
                                    @endforeach
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3">
                                <a href="{{url('wp/pelunasan/cetak_invoice/')}}/{{$nop}}" class="btn btn-info" role="button">Cetak Kode Bayar</a>
                                </td>
                                <td colspan="2">
                                <a href="{{url('wp/pelunasan_bertahap')}}" class="btn btn-info" role="button">Kembali</a>
                                </td>
                            </tr>
                        </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('style')
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<!-- Select2 -->
<link rel="stylesheet" href="{{ asset('ext/select2/css/select2.min.css') }}">
<!-- Bootstrap Material Datetime Picker Css -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" />
@endpush

@push('script')

<!-- JQuery Steps Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-steps/jquery.steps.js"></script>

<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Select2 -->
<script src="{{ asset('ext/select2/js/select2.full.min.js') }}"></script>
<!-- Moment Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<!-- Bootstrap Material Datetime Picker Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>


<script type="text/javascript">

$(function() {
    //Horizontal form basic
    $('#wizard_horizontal').steps({
        headerTag: 'h2',
        bodyTag: 'section',
        transitionEffect: 'slideLeft',
        onInit: function (event, currentIndex) {
            setButtonWavesEffect(event);
        },
        onStepChanged: function (event, currentIndex, priorIndex) {
            setButtonWavesEffect(event);
        }
    });

    $('.currency').inputmask('decimal',
        {
            'alias': 'numeric',
            'groupSeparator': '.',
            'autoGroup': true,
            'digits': 0,
            'radixPoint': ",",
            'digitsOptional': false,
            'allowMinus': false,
            'rightAlign': false
        }
    );
});

$('#register_wp').validate({
    rules: {
        'terms': {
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
    },
});







function setButtonWavesEffect(event) {
    $(event.currentTarget).find('[role="menu"] li a').removeClass('waves-effect');
    $(event.currentTarget).find('[role="menu"] li:not(.disabled) a').addClass('waves-effect');
}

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
            $('#pembayaran tr:last').after(data);
        },
        error: function(data) {
            console.log(data);
        }
    });
}



//remove masking currency
function clean_number(numb){
    var x = parseInt(String(numb).replace(/\./gi, ""));
    return x;
}

//allow number only
function isNumberKey(evt)
{
    var charCode = (evt.which) ? evt.which : evt.keyCode
    if (charCode > 31 && (charCode < 48 || charCode > 57))
    return false;

    return true;
}

</script>
@endpush
