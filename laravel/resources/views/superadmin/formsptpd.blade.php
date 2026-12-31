@extends('layouts.homebsbpetugas')

@section('content')
<!-- Basic Examples -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    {{isset($data) ? "Update" : "Create"}} Info SPTPD
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-12">
                        <form
                            action="{{ isset($data) ? url('superadmin/updatesptpd/'.$data->id) : url('superadmin/storesptpd') }}"
                            method="post">
                            @csrf
                            <div class="form-group">
                                <div class="form-line">
                                    <select name="jenispajak" class="form-control show-tick">
                                        @forelse($dataJenis as $jenis)
                                        <option value="{{$jenis->pajakrefid}}">{{$jenis->pajakrefid}} -
                                            {{$jenis->jenispajak}}</option>
                                        @empty
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="kodeinfo"
                                            value="{{ isset($data) ? $data->kodeinfo :''}}">
                                        <label class="form-label">Kode Info</label>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nama"
                                            value="{{ isset($data) ? $data->nama : ''}}">
                                        <label class="form-label">Nama</label>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="satuan"
                                            value="{{ isset($data) ? $data->satuan : ''}}">
                                        <label class="form-label">Satuan</label>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="tipe"
                                            value="{{ isset($data) ? $data->tipe : ''}}">
                                        <label class="form-label">Tipe</label>
                                    </div>
                                </div>
                                <?php
                                    $selectedMandatory = isset($data) ? ($data->mandatory==1 ? "selected" : '') : '';
                                ?>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="mandatory" class="form-control show-tick">
                                            <option value="0" selected>Tidak Mandatory</option>
                                            <option value="1" {{$selectedMandatory}}>Mandatory</option>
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
