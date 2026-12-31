@extends('layouts.homebsbpetugas')

@section('content')

@php
    $pna_ref_kdnegara = \App\Model\PNARefKdnegara::all();

    $option = "";
    $url_pdf = "";
    $kd_negara = "";
    if(isset($data)) {
        $kd_negara = $data->kdnegara;
        $url_pdf = $data->urlpdf;
        if($data->isvalid === "Y") {
            $option .= '<option value="Y" selected> Yes </option>';
            $option .= '<option value="N"> No </option>';
        } else {
            $option .= '<option value="Y"> Yes </option>';
            $option .= '<option value="N" selected> No </option>';
        }
    } else {
        $option .= '<option value="Y"> Yes </option>';
        $option .= '<option value="N"> No </option>';
    }
@endphp
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    Info Perwakilan Negara Asing
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-12">
                        @if(isset($data))
                        <form action="{{ url('superadmin/updateinfoperwakilannegaraasing/'.$data->idlist) }}" method="post" enctype="multipart/form-data">
                            @else
                            <form action="{{ url('superadmin/storeinfoperwakilannegaraasing') }}" method="post"  enctype="multipart/form-data">
                                @endif
                                @csrf
                                <div class="col-sm-12">
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            <select class="form-control show-tick" name="kdnegara">
                                                @foreach ($pna_ref_kdnegara as $val)
                                                    <option value="{{ $val->kodenegara }}" {{ $val->kodenegara == $kd_negara ? 'selected' : '' }}>{{ $val->namanegara }} </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="noidcard" value="{{ isset($data) ? $data->noidcard : ''}}">
                                            <label class="form-label">No ID Card</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="namapna" value="{{ isset($data) ? $data->namapna : ''}}">
                                            <label class="form-label">Nama PNA</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="jabatanpna" value="{{ isset($data) ? $data->jabatanpna : ''}}">
                                            <label class="form-label">Jabatan PNA</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="alamatpna" value="{{ isset($data) ? $data->alamatpna : ''}}">
                                            <label class="form-label">Alamat PNA</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            <br><br>
                                            <label class="form-label">URL PDF</label>
                                            <img src="{{ asset('images/pdf.png') }}" class="img-responsive thumbnail" id="display-pdf" style="max-width: 80%; max-height: 80px; cursor: pointer;" onclick="upload_pdf('{{ isset($data) ? $data->idlist : ''}}');">
                                            <input type="file" name="pdf" id="pdf-file" style="display: none;" accept="image/*;capture=camera"/>
                                            <span id="filename-text"> <a href="{{ url('/images/WP/data-pna/'.$url_pdf) }}" target="_blank">{{ $url_pdf }}</a></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            <label class="form-label" style="top: -20px; !important;">Is Valid</label>
                                            <select class="form-control show-tick" name="isvalid">
                                                {!! $option !!}
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            <input type="text" class="form-control datetime" name="tglsk" value="{{ isset($data) ? $data->tglsk : ''}}">
                                            <label class="form-label">Tgl SK</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="nosk" value="{{ isset($data) ? $data->nosk : ''}}" onkeypress="return isNumberKey(event);">
                                            <label class="form-label">No SK</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            <input type="text" class="form-control datetime" name="berlakusampai" value="{{ isset($data) ? $data->berlakusampai : ''}}">
                                            <label class="form-label">Berlaku Sampai</label>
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

<!-- ============== MODAL DIALOGUE ==================== -->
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
