@extends('layouts.homebsbpetugas')

@section('content')
<!-- Basic Examples -->
@include('common.errors')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    User
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-12">
                        <form
                            action="{{ isset($data) ? url('superadmin/berita/'.$data->id) : url('superadmin/berita') }}"
                            method="post" enctype="multipart/form-data">
                            @csrf
                            @if($data->id) @method('put') @endif
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="judul_berita"
                                            value="{{ $data->judul_berita ? $data->judul_berita : old('judul_berita') }}">
                                        <label class="form-label">Judul Berita</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control datetime" name="tanggal_mulai"
                                            value="{{ $data->tanggal_mulai ? $data->tanggal_mulai : old('tanggal_mulai') }}">
                                        <label class="form-label">Tanggal Mulai</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control datetime" name="tanggal_berakhir"
                                            value="{{ $data->tanggal_berakhir ? $data->tanggal_berakhir : old('tanggal_berakhir') }}">
                                        <label class="form-label">Tanggal Berakhir</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="link_url"
                                            value="{{ $data->link_url ? $data->link_url : old('link_url') }}">
                                        <label class="form-label">Link Url</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <label class="">Attachment Path</label>
                                        <input type="file" class="form-control" name="attachment_path"
                                            value="{{ $data->attachment_path ? $data->attachment_path : old('attachment_path') }}">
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
                                        <label class="">Berita</label>
                                        <textarea name="berita">{{ $data->berita ? $data->berita : old('berita') }}</textarea>
                                        <label>Mohon untuk copy paste sebuah artikel/file Microsoft Word menggunakan paste dengan CTRL + Shift + V</label>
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
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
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
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}">
</script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>

<!-- Moment Plugin JS -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<!-- DateTime Picker -->
<script
    src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js">
</script>
<!-- Select2 -->
<script src="{{ asset('ext/select2/js/select2.full.min.js') }}"></script>
<script src="{{ asset('ext/ckeditor/ckeditor.js') }}"></script>
<script type="text/javascript">
    CKEDITOR.config.extraPlugins = "justify";
    CKEDITOR.replace('berita', {
        filebrowserUploadUrl: '{{ route("berita.upload", ["_token" => csrf_token() ]) }}'
    });

    $('.datetime').bootstrapMaterialDatePicker({
        format: 'YYYY-MM-DD',
        clearButton: true,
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
