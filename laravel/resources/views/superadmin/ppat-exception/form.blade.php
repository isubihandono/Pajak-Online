@extends('layouts.homebsbpetugas')

@section('content')
<!-- Basic Examples -->
@include('common.errors')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    Pengecualian PPAT
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-12">
                        <form
                            action="{{ isset($data) ? url('superadmin/ppat-exception/'.$data->id) : url('superadmin/ppat-exception') }}"
                            method="post" enctype="multipart/form-data">
                            @csrf
                            @if($data->id) @method('put') @endif
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <select name="userid" class="form-control select2-picker" id="userid" onchange="handleChange()">
                                            <option value="" selected disabled>-- PILIH PPAT --</option>
                                            @foreach($ppats as $ppat)
                                            <option value="{{$ppat->userid}}" data-nik="{{$ppat->nik}}" data-npwp="{{$ppat->npwp}}">
                                                {{$ppat->nik}} - {{$ppat->nama}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="nik" id="nik">
                            <input type="hidden" name="npwp" id="npwp">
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
<!-- Moment Plugin JS -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<!-- DateTime Picker -->
<script
    src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js">
</script>
<!-- Select2 -->
<script src="{{ asset('ext/select2/js/select2.full.min.js') }}"></script>
<script type="text/javascript">
    $(function () {
        $('.select2-picker').select2();
    });

    const handleChange = () => {
        let selected = $('#userid').find(':selected') 
        $('#nik').val(selected.data('nik'));
        $('#npwp').val(selected.data('npwp'));
    }
</script>
@endpush
