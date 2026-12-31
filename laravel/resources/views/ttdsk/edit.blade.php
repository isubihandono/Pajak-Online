@extends('layouts.homebsbpetugas')
@section('title', 'Tanda Tangan Digital Surat Keluar')

@section('content')
@include('common.status')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <div class="row clearfix">
                    <div class="col-xs-12 col-sm-6">
                        <h2>Edit Surat Keluar #{{$surat->m_surat_id}}</h2>
                    </div>
                    <div class="col-xs-12 col-sm-6 align-right">
                        <a href="{{url('petugas/ttdsk')}}" class="btn btn-primary waves-effect pull-right">Kembali</a>
                    </div>
                </div>
            </div>
            <div class="body">
                <form method="post" action="{{url('petugas/ttdsk/update/'.$surat->m_surat_id)}}" id="create-ttdsk" enctype="multipart/form-data">
                    @csrf
                    <div class="row clearfix">
                        <div class="col-xs-12 m-b-0">
                            <div style="width: 100px; float: left; margin-right: 15px;">
                                <img src="{{ asset('images/upload.png') }}" class="img-responsive thumbnail" id="thumb_surat" style="width: 100px; cursor: pointer;" onclick="upload_dokumen();">
                                <input type="file" name="file_surat" id="file_surat" style="display: none;" accept="image/*;capture=camera" />
				<h6><i>Klik Untuk Upload dokument</i><br>
                                - Kosongkan 7 baris di akhir halaman Dokumen untuk bagian Tanda Tangan Elektronik<br>
				</h6>
			    </div>
                            <div style="float: left;">
                                <b>Nomer Surat : {{$surat->nomor_surat}} </b><br>
                                <b>Tanggal Surat : {{$surat->tgl_surat}} </b><br>
                                <b>Perihal: {{$surat->perihal_surat}} </b><br>
                                <strong>File Surat</strong> <span class="col-red">*</span><br>
                                - Kosongkan 7 baris di akhir halaman Dokumen untuk bagian Tanda Tangan Elektronik<br>
                                <span id="filename_surat"><a href="{{$file_path}}" target="_blank">{{$surat->nama_file}}</a></span>
                            </div>
                        </div>
                       
                    </div>
                    <hr>
                    <div class="row clearfix">
                        <div class="col-xs-12">
                            <button type="submit" class="btn btn-lg btn-primary waves-effect pull-right">Simpan</button>
                        </div>
                    </div>
                </form>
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

<!-- Loader Modal -->
<div class="modal fade" id="modal-loader" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{asset('images/loader.gif')}}"><br>
                Bentar.. <br>
                Lagi Upload Dokuman dan Simpan Data..
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<!-- Bootstrap Material Datetime Picker Css -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" />
@endpush

@push('script')
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Moment Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/momentjs/moment-with-locales.js') }}"></script>
<!-- Bootstrap Material Datetime Picker Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<!-- Custom JS -->
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<!-- Custom JS -->
<script type="text/javascript">
    $(function () {
        $('.datepicker').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            clearButton: true,
            weekStart: 1,
            time: false,
            lang: 'id-ID'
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

        $('#create-ttdsk').validate({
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
            submitHandler: function(form){
                tipe = $('#tipe_penerima_id').val();
                penerima = $('#table-penerima tbody tr').length;
                nama_wp = $('#nama_penerima_wp').val();
                alamat_wp = $('#alamat_penerima_wp').val();
                pemaraf = $('#table-pemaraf tbody tr').length;
                if ( file_surat == '') {
                    $('#modal-alert').modal('show');
                } else {
                    $('#modal-loader').modal({backdrop: 'static', keyboard: false});
                    form.submit();
                }
            }
        });
    });

    function reset_form_modal() {
        $('#nama_penerima').val('');
        $('#alamat_penerima').val('');
        $('#pemaraf_serta').val('');
        $('#pemaraf_serta').selectpicker('refresh');
    }

    function reset_form() {
        $('#nopd').val('');
        $('#nama_penerima_wp').val('');
        $('#alamat_penerima_wp').val('');
    }


    function cek_tipe_penerima() {
        tipe = $('#tipe_penerima_id').val();
        if (tipe == '1') {
            $('#nopd-pick').show();
            $('#selain-wp').hide();
        } else {
            $('#nopd-pick').hide();
            $('#selain-wp').show();
        }
    }



    function push_penerima() {
        nama = $('#nama_penerima').val();
        alamat = $('#alamat_penerima').val();
        if (nama == '' || alamat == '') {
            swal("Perhatian", "Kolom bertanda (*) harus diisi!", "error");
        } else {
            $('#table-penerima tr.tr-empty').remove();
            lastnum = $('#table-penerima tr:last').data('rownum');
            if (lastnum) {
                rownum = lastnum + 1;
            } else {
                rownum = 1;
            }
            tr = '<tr id="penerima'+rownum+'" data-rownum="'+rownum+'"><td>'+nama+'<input type="hidden" name="penerima['+rownum+'][nama]" value="'+nama+'"></td><td>'+alamat+'<input type="hidden" name="penerima['+rownum+'][alamat]" value="'+alamat+'"></td><td><a href="javascript:void(0);" onclick="remove_penerima(\''+rownum+'\');">Hapus</a></td></tr>';
            $('#table-penerima tbody').append(tr);
            $('#add_penerima').modal('hide');
        }
    }

    function remove_penerima(rownum) {
        swal({
            title: "Yakin?",
            text: "Ga jadi nambahin penerima ini.",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Saya Yakin!",
            cancelButtonText: "Eh, Ngga!",
        }, function () {
            $('#penerima'+rownum).remove();
            if ($('#table-penerima tbody tr').length == 0) {
                $('#table-penerima').append('<tr class="tr-empty text-center"><td colspan="3"><i>Tidak ada data</i></td></tr>');
            }
        });
    }

    function push_pemaraf() {
        pemaraf_nip = $('#pemaraf_serta').val();
        pemaraf_name = $('#pemaraf_serta option:selected').html();
        if (pemaraf_nip == '') {
            swal("Perhatian", "Pilih dulu Pemaraf Serta-nya dong!", "error");
        } else {
            cek_pemaraf = $('#table-pemaraf').find('[data-pemaraf_nip="'+pemaraf_nip+'"]').length;
            if (cek_pemaraf > 0) {
                swal("Perhatian", "Orang ini udah ada di list!", "error");
            } else {
                $('#table-pemaraf tr.tr-empty').remove();
                tr = '<tr id="pemaraf'+pemaraf_nip+'" data-pemaraf_nip="'+pemaraf_nip+'"><td>'+pemaraf_nip+'<input type="hidden" name="pemaraf['+pemaraf_nip+'][nip]" value="'+pemaraf_nip+'"></td><td>'+pemaraf_name+'<input type="hidden" name="pemaraf['+pemaraf_nip+'][nama]" value="'+pemaraf_name+'"></td><td><a href="javascript:void(0);" onclick="remove_pemaraf(\''+pemaraf_nip+'\');">Hapus</a></td></tr>';
                $('#table-pemaraf tbody').append(tr);
                $('#add_pemaraf').modal('hide');
            }
        }
    }

    function remove_pemaraf(nip) {
        swal({
            title: "Yakin?",
            text: "Ga jadi nambahin pemaraf serta dengan nip "+nip+" ini.",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Saya Yakin!",
            cancelButtonText: "Eh, Ngga!",
        }, function () {
            $('#pemaraf'+nip).remove();
            if ($('#table-pemaraf tbody tr').length == 0) {
                $('#table-pemaraf').append('<tr class="tr-empty text-center"><td colspan="3"><i>Tidak ada data</i></td></tr>');
            }
        });
    }

    function upload_dokumen() {
        $('#file_surat').trigger('click');
        $('#file_surat').change(function() {
            readURL(this)
        })
    }

    function isImage(ext) {
        switch (ext.toLowerCase()) {
        // case 'jpg':
        // case 'jpeg':
        // // case 'gif':
        // // case 'bmp':
        // case 'png':
        case 'pdf':
        // case 'xls':
        // case 'xlsx':
            //etc
            return true;
        }
        return false;
    }

    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                filename = $('#file_surat').val();
                var parts = filename.split('.');
                var ext = parts[parts.length - 1];
                if (!isImage(ext)) {
                    swal("Perhatian", "File yang di input tidak sesuai ketentuan (PDF).", "error");
                    $('#file_surat').val('');
                    $('#thumb_surat').attr('src', "{{asset('images/no-image.jpg')}}");
                    $('#filename_surat').html('');
                } else {
                    if (input.files[0].size > 10485760) {
                        swal("Perhatian", "File yang di input tidak boleh lebih dari 10MB.", "error");
                    } else {
                        $('#thumb_surat').attr('src', "{{asset('images/pdf.png')}}");
                        filename = $('#file_surat').val();
                        $('#filename_surat').html(filename);
                    }
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
