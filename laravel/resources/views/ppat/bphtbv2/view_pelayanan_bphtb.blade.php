@extends('layouts.homebsbppat')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-20">Detail Permohonan Pelayanan</h1>
    </div>
</div>
@endsection

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h3 style="text-align: center; font-size: 25px; padding-bottom: 50px;">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>
                    BADAN PENDAPATAN DAERAH <br>
                    <span style="font-size: 19px; margin-top: 10px; display: inline-block;">BADAN PENDAPATAN DAERAH PROVINSI DKI JAKARTA</span>
                </h3>
                <h4 style="text-align: center;">Nomor Pelayanan : {{ $nopel }}
                    <span style="text-align: center; font-size: 18px; margin-top: 10px; display: inline-block;" name="no_pelayanan" id="no_pelayanan"></span>
                
                </h4>
                <hr>
                <form action="{{url('ppat/pelayanan/edit_pelayanan')}}" method="post" enctype="multipart/form-data" id="form-pelayanan">
                    @csrf<div>
                </div>
                    <div>
                        <h4>Subjek Pajak :</h4>
                        <br>
                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label nik">NIK </label>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label nik">: {{ $data_tmp->npwpd }}</label>
                            </div>
                        </div>
    
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Nama </label>
                            </div>
                            <div class="col-md-4">
                                <label for="">: {{ $data_tmp->nama }}</label>
                            </div>
                        </div>
    
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Alamat </label>
                            </div>
                            <div class="col-md-4">
                                <label for="">: {{ $data_tmp->alamat }}</label>
                            </div>
                        </div>
                        <hr>
                    </div>

                    <div>
                        <h4>Objek Pajak :</h4>
                        <br>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">NOP PBB </label>
                            </div>
                            <div class="col-md-4">
                                <label for="">: {{ $data_tmp->nop_pbb }}</label>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <label for="">NOPD </label>
                            </div>
                            <div class="col-md-4">
                                <label for="">: {{ $data_tmp->nopd }}</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Alamat </label>
                            </div>
                            <div class="col-md-4">
                                <label for="">: {{ $data_tmp->jalan }} RT {{ $data_tmp->rt }} RW {{ $data_tmp->rw }} Kel. {{ $data_tmp->kelurahan }} Kec. {{ $data_tmp->kecamatan }} Kab/Kota {{ $data_tmp->kota }}</label>
                            </div>
                        </div>

                        <!-- <div class="row">
                            <div class="col-md-2">
                                <label for="">Koordinat </label>
                            </div>
                            <div class="col-md-4">
                                <label for="">: Latitude  {{-- $data_tmp->lat --}}</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for=""></label>
                            </div>
                            <div class="col-md-4">
                                <label for=""> Longitude  {{-- $data_tmp->lon --}}</label>
                            </div>
                        </div> -->
                        
                    </div>
                    <hr>
                    <div>
                        <div class="row">
                            <label class="col-md-12 control-label">
                                <h4>Detil Pembayaran</h4>
                            </label>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Nomor NTPD Bayar </label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" value="{{ $detailpembayaran->kd_pengesahan }}" id="nomor_ntpd" name="nomor_ntpd" readonly> 
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label">Tanggal Bayar </label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" value="{{ $detailpembayaran->tgl_pembayaran }}" name="tgl_bayar" id="tgl_bayar" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Tempat bayar </label>
                            </div>
                            <div class="col-md-4">
                                <select class="form-control" name="tempat_bayar" id="tempat_bayar" readonly>
                                    <option value="{{ $tempat_pembayaran->id_param }}">{{ $tempat_pembayaran->nm_lookup }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Total Pembayaran </label>
                            </div>
                            <div class="col-md-4">
                                <table style="width:500px">
                                    <tr>
                                        <td>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    Rp. 
                                                </span>
                                                <div class="form-line">
                                                    <input type="text" class="form-control formattedNumberField" name="pokok" value="{{ $detailpembayaran->jml_yg_dibayar }}" id="total_pembayaran" readonly>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Pokok </label>
                            </div>
                            <div class="col-md-4">
                                <table style="width:500px">
                                    <tr>
                                        <td>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    Rp. 
                                                </span>
                                                <div class="form-line">
                                                    <input type="text" class="form-control formattedNumberField" name="pokok" value="{{ $detailpembayaran->jml_pokok }}" id="pokok" readonly>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Sanksi </label>
                            </div>
                            <div class="col-md-4">
                                <table style="width:500px">
                                    <tr>
                                        <td>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    Rp. 
                                                </span>
                                                <div class="form-line">
                                                    <input type="text" class="form-control formattedNumberField" name="denda" value="{{ $detailpembayaran->jml_sanksi }}" id="denda" readonly>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Denda </label>
                            </div>
                            <div class="col-md-4">
                                <table style="width:500px">
                                    <tr>
                                        <td>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    Rp. 
                                                </span>
                                                <div class="form-line">
                                                    <input type="text" class="form-control formattedNumberField" name="sanksi" value="{{ $detailpembayaran->jml_denda }}" id="sanksi" readonly>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Bunga </label>
                            </div>
                            <div class="col-md-4">
                                <table style="width:500px">
                                    <tr>
                                        <td>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    Rp. 
                                                </span>
                                                <div class="form-line">
                                                    <input type="text" class="form-control formattedNumberField" name="bunga" value="{{ $detailpembayaran->jml_bunga }}" id="bunga" readonly>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <table class="table table-bordered table-sm" width="100%">
                        <tr class="thead-light">
                            <h4>Verifikasi</h4>
                        </tr>
                        <tr>
                            <td width="40%">
                                <div>
                                    <label for="">Tanggal Verifikasi</label>
                                </div>
                                <div>
                                    <label for="">Catatan</label>
                                </div>
                                <div>
                                    <label for="">Approval KKP</label>
                                </div>
                                <div>
                                    <label for="">Penandatangan SSPD BPHTB</label>
                                </div>
                                <div>
                                    <label for="">Diverifikasi Oleh</label>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <label for="">{{ $lhpbphtb->tgl_verifikasi }}</label>
                                </div>
                                <div>
                                    <label for="">{{ !empty($lhpbphtb->catatan_verifikasi) ? $lhpbphtb->catatan_verifikasi : '-' }}</label>
                                </div>
                                <div>
                                    @if (!empty($lhpbphtb->nip_approval_verifikasi))
                                        <label for="">{{ $lhpbphtb->nip_approval_verifikasi. ' '.$lhpbphtb->pegawai->nama }}</label>
                                    @else
                                        <label for="">-</label>
                                    @endif
                                </div>
                                <div>
                                    @if (!empty($lhpbphtb->nip_esign_verifikasi))
                                        <label for="">{{ $lhpbphtb->nip_esign_verifikasi. ' '. $lhpbphtb->pegawaiEsign->nama }}</label>
                                    @else
                                        <label for="">-</label>
                                    @endif
                                </div>
                                <div>
                                    @if (!empty($lhpbphtb->nip_verifikasi))
                                        <label for="">{{ $lhpbphtb->nip_verifikasi. ' '.$lhpbphtb->pegawaiVerifikasi->nama }}</label>
                                    @else
                                        <label for="">-</label>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    </table>
                    <input type="text" id="id_nopd" name="id_nopd" value="{{$id_nopd}}" style="display:none">

                    <a href="/ppat/objekpajak/bphtbv2" class="btn btn-lg bg-red waves-effect">Kembali</a>
                </form>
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
                Mohon Menunggu.. <br>
                Sedang Mengunggah Dokumen dan Menyimpan Data..
            </div>
        </div>
    </div>
</div>

<!-- Alert Hack -->
<div class="modal fade" id="modal-alert" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{asset('images/warning.png')}}"><br>
                <h3>Perhatian!</h3>
                <p>"Kolom bertanda () harus diisi!"</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<!-- DateTime Picker -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
@endpush


@push('script')
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<!-- Moment Plugin JS -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<!-- DateTime Picker -->
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<script type="text/javascript">

$('#nikpemohon').inputmask('9999999999999999');
$('#npwppemohon').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });


$(document).ready(function() {
    document.getElementById('tgl_pelayanan').value = moment().format('YYYY-MM-DD');
    document.getElementById('tgl_permohonan').value = moment().format('YYYY-MM-DD');
})

$(document).ready(function() {
    $('#cek_nik_wp').val("{{ $data_tmp->npwpd }}");
    $('#nama_subjek').val("{{ $data_tmp->nama }}");
    $('#nama_objek').val("{{ $data_tmp->nama_op }}");
    $('#alamat_subjek').val("{{ $data_tmp->alamat }}");
    $('#nomor_ntpd').val("{{ $generate_ntpd }}");
    $('#jalan_objek').val("{{ $data_tmp->jalan }}");
    $('#blok_objek').val("{{ $data_tmp->blok_no }}");
    $('#rt_objek').val("{{ $data_tmp->rt }}");
    $('#rw_objek').val("{{ $data_tmp->rw }}");
    $('#kota_objek').val("{{ $data_tmp->kota }}");
    $('#kecamatan_objek').val("{{ $data_tmp->kecamatan }}");
    $('#kelurahan_objek').val("{{ $data_tmp->kelurahan }}");
    $('#nopd_objek').val("{{ $data_tmp->nopd }}");
    $('#nop_pbb').val("{{ $data_tmp->nop_pbb }}");
    $('#id_npwpd').val("{{ $data_tmp->id_npwpd }}")
})

</script>
@endpush
