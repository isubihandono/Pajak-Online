@extends('layouts.homebsbpetugas')

@section('content')
<!-- Basic Examples -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    Jenis Pelayanan
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-12">
                        <form
                            action="{{ isset($data) ? url('superadmin/updatepelayanan/'.$data->pelayananid) : url('superadmin/storepelayanan') }}"
                            method="post">
                            @csrf
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="pelayanan"
                                            value="{{ isset($data) ? $data->pelayanan : ''}}" required>
                                        <label class="form-label">Jenis Pelayanan</label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="form-line">
                                        <?php
                                            $selected = "";
                                            isset($data) ? (($data->statusaktif == 1) ? $selected="selected":"") : "";
                                        ?>
                                        <select name="statusaktif" class="form-control">
                                            <option value="0" selected>Tidak Aktif</option>
                                            <option value="1" {{$selected}}>Aktif</option>
                                        </select>
                                    </div>
                                </div>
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
@endpush

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/jquery.dataTables.js') }}"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}">
</script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<script type="text/javascript">

</script>
@endpush
