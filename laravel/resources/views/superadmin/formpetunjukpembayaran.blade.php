@extends('layouts.homebsbpetugas')

@section('content')

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    Create Petunjuk Pembayaran
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-12">

                        {{-- @if(!isset($data))

                        @endif --}}

                        @if(isset($data))
                        <form action="{{ url('superadmin/updatepetunjukpembayaran/'.$data->petunjukbayarid) }}" method="post">
                            @else
                            <form action="{{ url('superadmin/storepetunjukpembayaran') }}" method="post">
                                <input type="hidden" name="nomor" value="{{ $increment }}">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover table-stripe">
                                        <tr>
                                            <td>
                                            @foreach(carabayar() as $cara)
                                                <input name="carabayar" type="radio" class="with-gap radio-col-blue" value="{{$cara->carabayarid}}" {{ $cara->carabayarid == $carabayar ? 'checked' : 'disabled' }}>
                                                <label>{{$cara->deskripsi}}</label>
                                            @endforeach <br>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                            @foreach (\App\Model\CaraBayar::where('parentid', $carabayar)->where('isaktif', 1)->get() as $val)
                                                <input name="bank" type="radio" class="with-gap radio-col-blue" value="{{$val->carabayarid}}" {{ $val->carabayarid == $bank ? 'checked' : 'disabled'}}>
                                                <label>{{$val->deskripsi}}</label>
                                            @endforeach
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> Nomor {{ $increment }}</td>
                                        </tr>
                                    </table>
                                </div>
                                @endif
                                @csrf
                                <div class="col-sm-12">
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            <textarea name="petunjukbayar"> {{ isset($data) ? $data->deskripsi : ''}} </textarea>
                                        </div>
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
<!-- Tiny MCE -->
<script src="{{asset('template/adminbsb')}}/plugins/tinymce/tinymce.min.js"> </script>

<script type="text/javascript">

    tinymce.init({
        force_br_newlines : true,
        force_p_newlines : false,
        forced_root_block : '',
        selector:'textarea'
    });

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
</script>
@endpush
