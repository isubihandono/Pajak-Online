@extends('layouts.homebsbpetugas')

@section('content')
<!-- Basic Examples -->
@include('common.errors')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    Form Tambah Berita Popup
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-12">
                        <form action="{{ url('superadmin/popup/simpan') }}" method="POST" enctype="multipart/form-data" id="form-popup" name="form-popup">
                            @csrf
                            <input type="hidden" class="form-control" name="id" id="id" value="{{ $data->id ? $data->id : old('id') }}">
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <label class="">Judul Popup</label>
                                        <input type="text" class="form-control" name="judul_berita" id="judul_berita" placeholder="Masukan judul berita" title="Silahkan masukan judul berita" value="{{ $data->judul_berita ? $data->judul_berita : old('judul_berita') }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 padding-0">
                                <div class="col-sm-6 col-md-6">
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            <label class="">Tanggal Mulai</label>
                                            <input type="text" class="form-control datetime" name="tanggal_mulai" id="tanggal_mulai" placeholder="Pilih tanggal awal diterbikan popup" title="Pilih tanggal awal diterbikan popup" value="{{ $data->tanggal_mulai ? $data->tanggal_mulai : old('tanggal_mulai') }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            <label class="">Tanggal Berakhir</label>
                                            <input type="text" class="form-control datetime" name="tanggal_berakhir" id="tanggal_berakhir" placeholder="Pilih tanggal akhir diterbikan popup" title="Pilih tanggal akhir diterbikan popup"
                                                value="{{ $data->tanggal_berakhir ? $data->tanggal_berakhir : old('tanggal_berakhir') }}" required>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <label class="">Link Url</label>
                                        <input type="url" class="form-control" name="link_url" id="link_url" placeholder="Masukan link halaman untuk detial popup" title="Silahkan masukan link halaman untuk detial popup"
                                            value="{{ $data->link_url ? $data->link_url : old('link_url') }}">
                                    </div>
                                    <div class="help-info">awali dengan http://, https://, ftp:// dsb.</div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <label class="">Gambar Popup</label>
                                        <input type="file" class="form-control" name="attachment_path" id="attachment_path" placeholder="Pilih gambar popup" title="Silahkan pilih gambar popup"
                                            value="{{ $data->attachment_path ? $data->attachment_path : old('attachment_path') }}" {{ $data->attachment_path ? '' : 'required'  }}>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="input-group">
                                    <label class="">Status Aktif</label>
                                    <select class="form-control show-tick" id="status_aktif" name="status_aktif">
                                        <?php
                                           $selectedAktif = !$data->status_aktif ? 'selected' : '';
                                        ?>
                                        <option value="1" selected>Aktif</option>
                                        <option value="0" {{ $selectedAktif }}>Tidak Aktif</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <label class="">Deskripsi Popup</label>
                                        <textarea name="berita" id="berita" placeholder="Masukan deskripsi detail popup" title="Silahkan masukan deskripsi detail popup" class="form-control">{{ $data->berita ? $data->berita : old('berita') }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <input type="submit" value="Submit" class="btn btn-primary waves-effect">
                                <input type="reset" value="Reset" class="btn btn-warning waves-effect">
                                <a href="{{ url()->previous() }}" class="btn btn-danger waves-effect"> Kembali </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============== MODAL DIALOGUE ==================== -->
@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}"
    rel="stylesheet">
<!-- Bootstrap Select Css -->
<!-- DateTime Picker -->
<link
    href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
    rel="stylesheet">
<!-- Select2 -->
<link rel="stylesheet" href="{{ asset('ext/select2/css/select2.min.css') }}">
<style>
    .select2-container--default .select2-selection--single {
        border: unset !important;
    }

</style>
@endpush

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/jquery.dataTables.js') }}"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}"></script>
<!-- Select Plugin Js -->

<!-- Moment Plugin JS -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<!-- DateTime Picker -->
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js">
</script>
<!-- Select2 -->
<script src="{{ asset('ext/select2/js/select2.full.min.js') }}"></script>

<script src="{{ asset('ext/jquery-validation/jquery.validate.js') }}"></script>
{{-- <script src="{{ asset('ext/ckeditor/ckeditor.js') }}"></script> --}}
<script type="text/javascript">
    // CKEDITOR.config.extraPlugins = "justify";
    // CKEDITOR.replace('berita', {
    //     filebrowserUploadUrl: '{{ route("berita.upload", ["_token" => csrf_token() ]) }}'
    // });

    $('#form-popup').validate({
        ignore: [],
        highlight: function(input) {
            $(input).parents('.form-line').addClass('error');
        },
        unhighlight: function(input) {
            $(input).parents('.form-line').removeClass('error');
        },
        errorPlacement: function(error, element) {
            $(element).parents('.input-group').append(error);
            $(element).parents('.form-group').append(error);
        },
        invalidHandler: function(event, validator) {
            swal("Perhatian",
                "Kolom bertanda (*) harus diisi!\ndan Anda harus menyetujui Syarat dan Ketentuan untuk melanjutkan!",
                "error");
        },
        submitHandler: function(form, event) {
            event.preventDefault();
            console.log('ready submit');
            // console.log(valid_to_submit);

            // if ((!skpdlb_valid) && ($('#no_skpd_lb').val())) {
            //     check_skpdlb($('#no_skpd_lb').val());
            // }
            // form.submit();
            // var nilaikontrak = clean_number($('#nilaikontrak').val());
            // let jeniswp = $("input[name='jeniswp']:checked").val().toLowerCase();
            // form.submit();
            // if (nilaikontrak) {
            //     var masapajak = $('#masapajak').val();
            //     var luas = $('#luas').val();
                // console.log($('input[name=kompensasi].is_kompensasi:checked').val());
            //     var hasil = false;
            // if (valid_to_submit) {
                var post_data = new FormData($('#form-popup')[0]);

                $.ajax({
                    url: $('#form-popup').attr("action"),
                    type: 'POST',
                    data: post_data,
                    processData: false,
                    contentType: false,
                    dataType: "JSON",
                    beforeSend: function() {
                        // block_page('Data sedang di proses . . ');
                        $('#modal-loader').modal({
                            backdrop: 'static',
                            keyboard: false
                        });
                    },
                    success: function(data) {
                        console.log(data);
                        // $.unblockUI();
                        if (data.code == 200) {
                            // eval(data.response.redirect);
                            window.location.href = `{{ url('superadmin/popup') }}`;
                        } else {
                            swal("Perhatian", data.message, "error");
                            $('#modal-loader').modal('hide');
                        }
                    },
                    error: function(data) {
                        $('#modal-loader').modal('hide');
                        // $.unblockUI();
                        // notif('error', data.statusText, data.responseJSON.response.message);
                    },
                    complete: function() {
                        $('#modal-loader').modal('hide');
                    }
                });


            // } else {
            //     form.submit();
            // }
        }
    });

    $('.datetime').bootstrapMaterialDatePicker({
        format: 'YYYY-MM-DD',
        clearButton: true,
        minDate:moment(),
        weekStart: 1,
        time: false
    });

    function upload_dokumen() {
        $("#srcfoto").trigger("click");
        $("#srcfoto").change(function() {
            readURL(this)
        })
    }

    function readURL(input, id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                filename = $('#srcfoto').val();
                var parts = filename.split('.');
                var ext = parts[parts.length - 1];
                if (!isImage(ext)) {
                    alert('file yang di input tidak betul.')
                    $('#srcfoto').val('');
                    $('#display-image').attr('src', "{{asset('images/no-image.jpg')}}");
                } else {
                    if (input.files[0].size > 3145728) {
                        swal("Perhatian", "File yang di input tidak boleh lebih dari 3MB.", "error");
                    } else {
                        $('#display-image').attr('src', e.target.result);
                        filename = $('#srcfoto' + id).val();
                        $('#filename').html(filename);
                    }
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function isImage(ext) {
        switch (ext.toLowerCase()) {
            case 'jpg':
            case 'jpeg':
            // case 'gif':
            // case 'bmp':
            case 'png':
            case 'pdf':
            case 'xls':
            case 'xlsx':
            //etc
            return true;
        }
        return false;
    }
</script>
@endpush
