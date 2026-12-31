@extends('layouts.homebsbpetugas')

@section('content')
<!-- Basic Examples -->

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    Petugas
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-12">
                        <form
                            action="{{ isset($data) ? url('superadmin/updatepetugas/'.$data->userid) : url('superadmin/storepetugas') }}"
                            method="post">
                            @csrf
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="username"
                                            value="{{ isset($data) ? $data->username : ''}}" required maxlength="50">
                                        <label class="form-label">Username</label>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nik"
                                            value="{{ isset($data) ? $data->nik : ''}}" required maxlength="20">
                                        <label class="form-label">NIP</label>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="noktp"
                                            value="{{ isset($data) ? $data->noktp : ''}}" required maxlength="16">
                                        <label class="form-label">Nomor KTP</label>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nohp"
                                            value="{{ isset($data) ? $data->nohp : ''}}" required maxlength="20">
                                        <label class="form-label">Nomor HP</label>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nama"
                                            value="{{ isset($data) ? $data->nama : ''}}" required maxlength="50">
                                        <label class="form-label">Nama Petugas</label>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="email" class="form-control" name="alamatemail"
                                            value="{{ isset($data) ? $data->alamatemail : ''}}" required maxlength="40">
                                        <label class="form-label">Email Petugas</label>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="password">
                                        <label class="form-label">Password Petugas</label>
                                    </div>
                                </div>

                                <label for="kantor">Kantor</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="kantorid" class="form-control select2-picker" required>
                                            <option value="" disabled>-- PILIH KANTOR --</option>
                                            @foreach($dataKantor as $kantor)
                                            <?php
												$selected = "";
												isset($data) ? (($kantor->id == $data->kantorid) ? $selected="selected":"") : "";
											?>
                                            <option value="{{$kantor->id}}" {{$selected}}>{{$kantor->unitkerja}}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <label for="superadmin">Status Superadmin</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="superadmin" class="form-control show-tick">
                                            @foreach($data_petugas_superadmin as $superadmin)
                                            <?php
												$selected = "";
												isset($data) ? (($superadmin->id == $data->superadmin) ? $selected = "selected" : "") : "";
											?>
                                            <option value="{{$superadmin->id}}" {{$selected}}>
                                                {{$superadmin->keterangan}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <label for="role">Jabatan</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="role" class="form-control show-tick select2-picker" required>
                                            @foreach($data_petugas_role as $role)
                                            <?php
												 $selected = "";
												 isset($data) ? (($role->id == $data->role_jabatan) ? $selected = "selected" : "") : "";
											 ?>
                                            <option value="{{$role->id}}" {{$selected}}>{{$role->keterangan}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <label for="status_aktif">Status Aktif</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="aktif" class="form-control show-tick">
                                            @forelse($data_petugas_aktif as $aktif)
                                            <?php
												 $selected = "";
												 isset($data) ? (($aktif->id == $data->aktif) ? $selected = "selected" : "") : "";
											 ?>
                                            <option value="{{$aktif->id}}" {{$selected}}>{{$aktif->keterangan}}</option>
                                            @empty
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <label for="status_oc">Status OC</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="is_oc" class="form-control show-tick">
                                            @forelse($data_is_oc as $is_oc)
                                            <?php
												 $selected = "";
												 isset($data) ? (($is_oc->id == $data->is_oc) ? $selected = "selected" : "") : "";
											 ?>
                                            <option value="{{$is_oc->id}}" {{$selected}}>{{$is_oc->keterangan}}</option>
                                            @empty
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <?php $esignable = isset($data->jabatanid) ? ($data->jabatanid == 1 ? 'checked' : '') : ''; ?>
                                <input type="checkbox" name="esignable" id="esignable" class="filled-in chk-col-green"
                                    {{$esignable}}>
                                <label for="esignable"><em>Penandatangan eSign</em></label>
                                <br><br>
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
<!-- Select2 -->
<script src="{{ asset('ext/select2/js/select2.full.min.js') }}"></script>
<script type="text/javascript">
    $('.select2-picker').select2();

</script>
@endpush
