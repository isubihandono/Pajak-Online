@extends('layouts.homebsbpetugas')

@section('content')
<!-- Basic Examples -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    {{isset($data) ? "Edit":"Create"}} persyaratan
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-12">
                        <form
                            action="{{ isset($data) ? url('superadmin/updatepersyaratan/'.$data->persyaratanid) : url('superadmin/storepersyaratan') }}"
                            method="post">
                            @csrf
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="jenispersyaratan" class="form-control select2-picker">
                                            <option value="" selected disabled>-- PILIH JENIS PAJAK --</option>
                                            @foreach($dataJenis as $jenis)
                                            <?php
                                                    $selectedPajak = "";
                                                    if(isset($data)){
                                                        if($jenis->jenispajakid == $data->jenispersyaratan){
                                                            $selectedPajak = "selected";
                                                        }else{
                                                            $selectedPajak = "disabled";
                                                        }
                                                    }
                                                ?>
                                            <option value="{{$jenis->jenispajakid}}" {{$selectedPajak}}>
                                                {{$jenis->jenispajakid}} - {{$jenis->jenispajak}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="pelayananid" class="form-control select2-picker">
                                            <option value="">-- PILIH JENIS PELAYANAN --</option>
                                            @foreach($dataPelayanan as $pelayanan)
                                            <?php
                                                    $selectedPelayanan = "";
                                                    if(isset($data)){
                                                        if($pelayanan->pelayananid == $data->pelayananid){
                                                            $selectedPelayanan = "selected";
                                                        }else{
                                                            $selectedPelayanan = "disabled";
                                                        }
                                                    }
                                                ?>
                                            <option value="{{$pelayanan->pelayananid}}" {{$selectedPelayanan}}>
                                                {{$pelayanan->pelayananid}} - {{$pelayanan->pelayanan}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="dokumenid[]" class="form-control selectpicker select2-picker"
                                            multiple id="dokumenid" onchange="return mandatory()">
                                            @foreach($dataDokumen as $dokumen)
                                            <?php
                                                    $selectedDokumen = "";
                                                    $checkedMandatory = "";
                                                    if(!empty($dokumen->idpersyaratan)){
                                                        $selectedDokumen = "selected";
                                                        if(!empty($dokumen->mandatory)){
                                                            $checkedMandatory = "checked";
                                                        }
                                                    }
                                                ?>
                                            <option value="{{$dokumen->dokumenid}}"
                                                data-mandatory="{{ $checkedMandatory }}" {{$selectedDokumen}}>
                                                {{$dokumen->dokumenid}} - {{$dokumen->dokumen}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <textarea rows="4" class="form-control no-resize" name="waktupelayanan"
                                            placeholder="Waktu Pelayanan">{{ isset($data) ? $data->waktupelayanan : ''}}</textarea>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-hover" id="mandatory-table">
                                        <thead>
                                            <tr>
                                                <th>Nama Dokumen</th>
                                                <th width="30px">Mandatory</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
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
<style>
    div.dropdown-menu.open {
        width: 100%;
    }

    ul.dropdown-menu.inner>li>a {
        white-space: initial;
    }

    .select2-container--default .select2-selection--single {
        border: unset !important;
    }

</style>
<!-- Select2 -->
<link rel="stylesheet" href="{{ asset('ext/select2/css/select2.min.css') }}">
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
<script>
    $(function () {
        mandatory();
        $('.select2-picker').select2();
    });

    function mandatory() {
        $("#mandatory-table").find("tr:gt(0)").remove();
        $("#dokumenid option:selected").each(function () {
            const $this = $(this);
            const $mandatory = $this.data('mandatory');
            if ($this.length) {
                const selText = $this.text();
                const selVal = $this.val();
                $('#mandatory-table').append('<tr><td>' + selText +
                    '</td><td><input type="checkbox" name="mandatoryid[' + selVal + ']" id="md_checkbox_' +
                    selVal + '" class="filled-in chk-col-red" ' + $mandatory + '><label for="md_checkbox_' +
                    selVal + '"></label></td></tr>');
            }
        });
    }

</script>
@endpush
