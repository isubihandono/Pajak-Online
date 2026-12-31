@extends('layouts.homebsbpetugas')

@section('content')
<!-- Basic Examples -->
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
                        @include('common.errors')
                        <form
                            action="{{ isset($data) ? url('superadmin/updateuser/'.$data->userid) : url('superadmin/storeuser') }}"
                            method="post">
                            @csrf
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <select name="jeniswp" id="jeniswp" class="form-control">
                                            @foreach($dataJenis as $jenis)
                                            <option value="{{$jenis->jeniswpid}}">{{$jenis->jeniswpid}} -
                                                {{$jenis->jeniswp}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nik_npwp_nokehakiman"
                                            maxlength="40" value="{{ isset($data) ? $data->nik_npwp_nokehakiman : ''}}"
                                            onkeypress="return isNumberKey(event);" required>
                                        <label class="form-label">NIK/NPWP No Kehakiman</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nama"
                                            value="{{ isset($data) ? $data->nama : ''}}">
                                        <label class="form-label" required>Nama</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="namatengah"
                                            value="{{ isset($data) ? $data->namatengah : ''}}">
                                        <label class="form-label">Nama Tengah</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="namaakhir"
                                            value="{{ isset($data) ? $data->namaakhir : ''}}">
                                        <label class="form-label">Nama Akhir</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="alamat"
                                            value="{{ isset($data) ? $data->alamat : ''}}">
                                        <label class="form-label">Alamat</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="rt"
                                            value="{{ isset($data) ? $data->rt : ''}}"
                                            onkeypress="return isNumberKey(event);">
                                        <label class="form-label">RT</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="rw"
                                            value="{{ isset($data) ? $data->rw : ''}}"
                                            onkeypress="return isNumberKey(event);">
                                        <label class="form-label">RW</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="kdpos" maxlength="5"
                                            value="{{ isset($data) ? $data->kdpos : ''}}"
                                            onkeypress="return isNumberKey(event);">
                                        <label class="form-label">Kode Pos</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="alamatemail" maxlength="40"
                                            value="{{ isset($data) ? $data->alamatemail : ''}}">
                                        <label class="form-label">Alamat Email</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="password">
                                        <label class="form-label">Password</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nohp"
                                            value="{{ isset($data) ? $data->nohp : ''}}"
                                            onkeypress="return isNumberKey(event);">
                                        <label class="form-label">No Hp</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="telp"
                                            value="{{ isset($data) ? $data->telp : ''}}"
                                            onkeypress="return isNumberKey(event);">
                                        <label class="form-label">Telp</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xs-3">
                                <?php
                                    $src = asset('images/no-image.jpg');
                                ?>
                                @if($data->srcfoto != null)
                                <?php $src = $href = url('images/WP/'. auth()->user()->nik_npwp_nokehakiman . 'depepe/' . $data->srcfoto) ?>
                                @endif
                                <img src="{{$src}}" class="img-responsive thumbnail" id="display-image"
                                    style="max-width: 80%; max-height: 80px; cursor: pointer;"
                                    onclick="upload_dokumen();">
                                <input type="file" name="srcfoto" id="srcfoto" style="display: none;"
                                    accept="image/*;capture=camera" />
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
<script type="text/javascript">
    function isNumberKey(evt) {
        var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;

        return true;
    }

    $('.datetime').bootstrapMaterialDatePicker({
        format: 'YYYY-MM-DD HH:mm:ss',
        clearButton: true,
        weekStart: 1
    });

    $('#jeniswp').select2();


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
