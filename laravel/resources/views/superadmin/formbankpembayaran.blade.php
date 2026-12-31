@extends('layouts.homebsbpetugas')

@section('content')

@php
    $parentid = '';
    $isaktif = '';
    if(isset($data)) {
        $parentid = $data->parentid;
        $isaktif = $data->isaktif;
    }
@endphp

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    Create Bank Pembayaran
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-12">
                        @if(isset($data))
                        <form action="{{ url('superadmin/updatebankpembayaran/'.$data->carabayarid) }}" method="post">
                            @else
                            <form action="{{ url('superadmin/storebankpembayaran') }}" method="post">
                                @endif
                                @csrf
                                <div class="col-sm-12">
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            @foreach(carabayar() as $cara)
                                                <input name="carabayar" type="radio" id="cara{{$cara->carabayarid}}" class="with-gap radio-col-blue" value="{{ $cara->carabayarid }}" {{ $cara->carabayarid == $parentid ? 'checked' : '' }}>
                                                <label for="cara{{$cara->carabayarid}}">{{$cara->deskripsi}}</label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="deskripsi" value="{{ isset($data) ? $data->deskripsi : ''}}">
                                            <label class="form-label">Nama Bank</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group form-float">
                                        <label class="form-label">Is Aktif</label>
                                            <select class="form-control show-tick" name="isaktif">
                                                <option value="1" {{ $isaktif == 1 ? 'checked' : ''}}> Aktif </option>
                                                <option value="0" {{ $isaktif == 0 ? 'checked' : ''}}> Tidak Aktif </option>
                                            </select>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <input type="submit" value="Submit" class="btn btn-primary waves-effect">
                                    <input type="reset" value="Reset" class="btn btn-warning waves-effect">
                                    <a href="{{ url()->previous() }}"class="btn btn-danger waves-effect"> Kembali </a>
                                </div>
                            </form>
                    </div>
                </div>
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
<!-- DateTime Picker -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
@endpush

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/jquery.dataTables.js') }}"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>

<!-- Moment Plugin JS -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<!-- DateTime Picker -->
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>

<script type="text/javascript">

    function isNumberKey(evt)
    {
        var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;

        return true;
    }

    function upload_pdf(idlist) {
        $("#pdf-file").trigger("click");
        $("#pdf-file").change(function() {
            readURL(this, idlist)
        })
    }

    // function check_kd_bank_length(val) {
    //     if(val.length > 4) {
    //         swal('', 'Kode Bank tidak boleh lebih dari 4!', 'warning');
    //         $('.kd_bank').val('');
    //     }
    // }

    function readURL(input, idlist) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                filename = $('#pdf-file').val();
                var parts = filename.split('.');
                var ext = parts[parts.length - 1];
                if (!is_pdf(ext)) {
                    swal('','Format file harus PDF','warning')
                    $('#pdf-file').val('');
                    $('#show-pdf').attr('src', "{{asset('images/pdf.png')}}");
                } else {
                    $('#show-pdf').attr('src', e.target.result);
                    filename = $('#pdf-file').val();
                    $('#filename-text').html(filename);
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function is_pdf(ext) {
        switch (ext.toLowerCase()) {
            case 'pdf':
            return true;
        }
        return false;
    }
    $('.datetime').bootstrapMaterialDatePicker({
        format: 'YYYY-MM-DD',
        clearButton: true,
        weekStart: 1,
        time: false
    });

    // $('.datetime').bootstrapMaterialDatePicker({
    //     format: 'YYYY-MM-DD HH:mm:ss',
    //     clearButton: true,
    //     weekStart: 1
    // });
</script>
@endpush
