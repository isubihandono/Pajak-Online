@extends('layouts.homebsbpetugas')
@section('title', 'Pendaftaran Objek ')

@section('content')
<!-- Basic Examples -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    PENDAFTARAN OBJEK
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <form>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <div class="form-line">
                                    <table>
                                        <tr><td><label class="control-label">Jenis Pajak</label></td><td>
                                        <select name="jenispajak" class="form-control">
                                            <option value=""></option>
                                            <option value="bphtb">BPHTB</option>
                                        </select></td></tr>     
                                        <tr><td><label class="control-label">Jenis Pendaftaran</label></td><td>
                                        <select name="jenispendaftaran" class="form-control">
                                            <option value=""></option>
                                            <option value="baru">Baru</option>
                                        </select></td></tr>
                                    </table>         
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <button class="btn btn-primary waves-effect" type="submit">CARI</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover dataTable" id="verifikasi-table">
                        <thead>
                            <tr>
                                <th>Kode Daftar</th>
                                <th>Nama Wajib Pajak</th>
                                <th>Nama Pemilik</th>
                                <th>No Objek Pajak</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="header">
                <a class="btn btn-danger" href="{{ url('/petugas') }}">Kembali</a>
            </div>    
        </div>
    </div>
</div>
<!-- #END# Basic Examples -->
@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
@endpush

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/jquery.dataTables.js') }}"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<script type="text/javascript">
    $(function() {
        $('#verifikasi-table').DataTable({
            dom: '<"col-md-6"l><"col-md-6"f>rt<"col-md-6"i><"col-md-6"p>',
            responsive: true
        });
    })
</script>
@endpush