@extends('layouts.homebsbppat')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-20">Formulir Edit Permohonan Pelayanan</h1>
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
                <form action="{{url('ppat/pelayanan/update_akta_dan_akta')}}" method="post" enctype="multipart/form-data" id="form-pelayanan">
                    @csrf<div>
                    <!-- Akta & Hak -->
                    <div>
                        <div class="row">
                            <label class="col-md-12 control-label">
                                <h4>Akta & Hak</h4>
                            </label>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label">Jenis Akta </label>
                                    </div>
                                    <div class="col-md-8">
                                    <select class="form-control" id="jenis_akta" name="jenis_akta" >
                                        <option value="" selected>Choose...</option>
                                        @foreach ($ref_akta as $data)
                                        <option value="{{ $data->id_param }}" > {{ $data->nm_lookup }}</option>
                                        @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label tanggal_akta">Tanggal Akta </label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="date" class="form-control tanggal_akta" name="tanggal_akta" id="tanggal_akta">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label nomor_akta">Nomor Akta </label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nomor_akta" id="nomor_akta">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label">Jenis Surat Hak </label>
                                    </div>
                                    <div class="col-md-8">
                                    <select class="form-control" id="jenis_hak" name="jenis_hak">
                                        <!-- <option value="{{-- $dtsertifikat->id_param --}}"> {{-- $dtsertifikat->nm_lookup --}}</option> -->
                                        <option value="{{ $dtsertifikat ? $dtsertifikat->id_param : '-' }}"> {{ $dtsertifikat ? $dtsertifikat->nm_lookup : '-' }}</option>
                                    </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label tanggal_surat_hak">Tanggal Surat Hak <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <!-- <input type="date" class="form-control" name="tanggal_surat_hak" id="tanggal_surat_hak" required> -->
                                        @if($dtakta == null)
                                        <input type="text" class="form-control" name="tanggal_surat_hak" id="tanggal_surat_hak" value="-" readonly>
                                        @else
                                        <input type="text" class="form-control tanggal_surat_hak" name="tanggal_surat_hak" id="tanggal_surat_hak" value="{{ \Carbon\Carbon::parse($dtakta->tgl_sertipikat)->format('Y-m-d') }}" readonly>
                                        @endif
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label nomor_surat_hak">Nomor Surat Hak <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        @if($dtakta == null)
                                        <input type="text" class="form-control" name="nomor_surat_hak" id="nomor_surat_hak" value="-" readonly>
                                        @else
                                        <input type="text" class="form-control" name="nomor_surat_hak" id="nomor_surat_hak" value="{{ $dtakta->no_sertipikat }}" readonly>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label tgl_diterima_hak">Tanggal Diterimanya Akta Pemberian Hak </label>
                            </div>
                            <div class="col-md-4">
                                <input type="date" class="form-control" name="tgl_diterima_hak" id="tgl_diterima_hak">
                            </div>
                        </div>
                    </div>
                    <input type="text" id="id_nopd" name="id_nopd" value="{{$id_nopd}}" style="display:none">
                    <hr>
                    <h4>DOKUMEN PENDUKUNG</h4>
                    <h5><span class="col-red">Perhatian :</span><h5>
                    <i>
                    <div>* File yang di input tidak boleh lebih dari 3MB</div>
                    <div>* File yang di input harus berformat (JPG, JPEG, PNG, PDF)</div></i>
                    <br>
                    <div id="dokumen"></div>

                    <a href="/ppat/pelayanan" class="btn btn-lg bg-red waves-effect">Kembali</a>
                    <input id="submit" type="submit" class="btn btn-lg bg-blue waves-effect pull-right" value="Simpan">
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
                <p>"Kolom bertanda (<span class="col-red">*</span>) harus diisi!"</p>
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
var datphp = '<?= json_encode($ref_hak) ?>'

    $(document).ready(function() {
        var req = 0;
        var pelayanan = {{$pelayanan}}
        var id_nopd = {{$id_nopd}}
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `get_list_dokumen_coretax?pelayanan=${pelayanan}&detail=${req}&id=${id_nopd}`,
            success: function(data) {
                $('#dokumen').html(data.html);
            },
            error: function(err) {
                swal("Oops", `Gagal mengambil data document pendukung: ${err.responseJSON.message}`, 'error');
            }
        })
    })

    $('#pelayanansubid').on('change', function(e){
        var req = this.value.substr(this.value.length-1, this.value.length);
        var pelayanan = {{$pelayanan}}
        var id_nopd = {{$id_nopd}}
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `get_list_dokumen_coretax?pelayanan=${pelayanan}&detail=${req}&id=${id_nopd}`,
            success: function(data) {
                $('#dokumen').html(data.html);
            },
            error: function(err) {
                swal("Oops", `Gagal mengambil data document pendukung: ${err.responseJSON.message}`, 'error');
            }
        });
    })

    function reset_data_pendukung() {
        // reset to default, just in case user update the list again
        $("#metode-data-pendukung-id").val("0").change();
        $('#data-pendukung').empty();
    }

    // Old Change jenis_pelayananan    
    function jenis_pelayanan_change_handler(obj) {
        // enable dropdown
        $('#metode-data-pendukung-id').removeAttr('disabled');
        selectedSubPelayanan = obj.value;
        reset_data_pendukung();
    }

    function upload_dokumen(id) {
        $('#dokumen'+id).trigger('click');
        $('#dokumen'+id).change(function() {
            readURL(this, id)
        })
    }

    function isImage(ext) {
        switch (ext.toLowerCase()) {
        case 'jpg':
        case 'jpeg':
        // case 'gif':
        // case 'bmp':
        case 'png':
        case 'pdf':
        // case 'xls':
        // case 'xlsx':
            //etc
            return true;
        }
        return false;
    }

    function readURL(input, id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                filename = $('#dokumen'+id).val();
                var parts = filename.split('.');
                var ext = parts[parts.length - 1];
                if (!isImage(ext)) {
                    swal("Perhatian", "File yang di input tidak sesuai ketentuan (JPG, JPEG, PNG, PDF).", "error");
                    $('#dokumen'+id).val('');
                    $('#dokumen_photo'+id).attr('src', "{{asset('images/no-image.jpg')}}");
                    $('#filename_dokumen'+id).html('');
                } else {
                    if (input.files[0].size > 3145728) {
                        swal("Perhatian", "File yang di input tidak boleh lebih dari 3MB.", "error");
                    } else {
                        if (ext == 'xls' || ext == 'xlsx') {
                            $('#dokumen_photo'+id).attr('src', "{{asset('images/excel.png')}}");
                        } else if (ext == 'pdf') {
                            $('#dokumen_photo'+id).attr('src', "{{asset('images/pdf.png')}}");
                        } else {
                            $('#dokumen_photo'+id).attr('src', e.target.result);
                        }
                        filename = $('#dokumen'+id).val();
                        $('#filename_dokumen'+id).html(filename);
                    }
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
   
$(document).ready(function() {
    $('#cek_nik_wp').val("{{ $data_tmp->npwpd_new }}");
    $('#nama_subjek').val("{{ $data_tmp->nama }}");
    $('#nama_objek').val("{{ $data_tmp->nama_op }}");
    $('#kawasan_objek').val("{{ $data_tmp->kawasan }}");
    $('#alamat_subjek').val("{{ str_replace("\r\n", "", $data_tmp->alamat) }}");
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
    $('select').selectpicker()
})

function getDataHak(data) {
    $('#jenis_hak').empty();
    $('#jenis_hak').selectpicker('refresh')
    if (data == "11002009") {
        $("#jenis_hak").append(`<option value="11004015"> Surat Keputusan Pemberian Hak dari BPN (SK Kantor Pertanahan)</option>`)
        // var optVal = '11004015'
        // var optTxt = 'Surat Keputusan Pemberian Hak dari BPN (SK Kantor Pertanahan)'
        // $('#jenis_hak').prepend(new Option(optTxt, optVal))
    } else {
        var jsonParsed = JSON.parse(datphp)
        for (var i = 0; i < jsonParsed.length; i++) {
            if(jsonParsed[i].id_param != "11004015"){
                $('#jenis_hak').append(`<option value="` + jsonParsed[i].id_param + `">` + jsonParsed[i].nm_lookup + `</option>`)
            }
        }
    }
    $('#jenis_hak').selectpicker('refresh')
}

function selectedJenisAkta() {
    var jenis_akta = $('#jenis_akta').val()
    getDataHak(jenis_akta)
}

$.validator.addMethod("noSpace", function(value, element) {
    return value.trim().length != 0;
}, "Input tidak boleh kosong");

$(function() {
        $('#form-pelayanan').validate({
            ignore: [],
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
            invalidHandler: function(event, validator) {
                $('#modal-alert').modal('show');
            },
            rules: {
                nama_ppat: {
                    required: true,
                    noSpace: true
                }
            },
            messages: {
                nama_ppat: {
                    required: "Nama harus diisi",
                    noSpace: "Input tidak boleh kosong"
                }
            }
        });
    });

//allow number only
function isNumberKey(evt)
{
    var charCode = (evt.which) ? evt.which : evt.keyCode
    if (charCode > 31 && (charCode < 48 || charCode > 57))
    return false;

    return true;
}

function validateNumberInput(input) {
    var pastedValue = event.clipboardData.getData('Text');
    if (isNaN(pastedValue)) {
        event.preventDefault();
    }
}
</script>
@endpush
