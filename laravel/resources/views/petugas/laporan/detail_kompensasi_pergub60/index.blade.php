@extends('layouts.homebsbpetugas')
@section('title', 'Laporan')

@section('content')
<!-- Basic Examples -->
<div class="row clearfix">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="card">
            <div class="header">
                <div class="row">
                    <div class="col-lg-6 col-md-6">
                        <h2>
                            Laporan Status Kompensasi
                        </h2>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="row">
                            <div class="col-md-4">
                                <select name="tipe_pergub" id="tipe_pergub" class="form-control show-tick" onchange=get_data_by_tipe_pergub()>
                                    <option value="">Pilih</option>
                                    <option value="60">Pergub 60</option>
                                    <option value="104">Pergub 104</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <select name="download_type" id="download_type" class="form-control show-tick">
                                    <option value="xlsx">Excel</option>
                                    <option value="csv">CSV</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button onclick="handlerExport()" type="button" class="btn btn-primary waves-effect">Export</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-responsive dataTable" id="pelaporan-table">
                        <thead>
                            <tr>
                                <th>TGL REKAM</th>
                                <th>NOMOR SURAT</th>
                                <th>TGL SURAT</th>
                                <th>NAMA PEMBUAT SURAT</th>
                                <th>NIP PEMBUAT SURAT</th>
                                <th>NAMA PEMARAF</th>
                                <th>NIP PEMARAF</th>
                                <th>TGL PARAF</th>
                                <th>NAMA TTDE</th>
                                <th>NIP TTDE</th>
                                <th>TGL TTDE</th>
                                <th>NOPD PEMOHON</th>
                                <th>TAHUN PAJAK</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
			</div>
		</div>
	</div>
</div>

<!-- ============== MODAL DIALOGUE ==================== -->

<!-- DETAIL INFO -->
<div class="modal fade" id="pelaporan-info" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">DETAIL INFORMASI </h4>
            </div>
            <div class="modal-body">
                <div id="loader-detail-info" class="text-center">
                    <img src="{{asset('images/loader.gif')}}"><br>
                </div>
                <div id="data-detail-info">
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140">Pesan</th>
                            <td id="pesan_verifikasi" style="white-space: pre-line"></td>
                        </tr>
                        <tr>
                            <th>Tanggal Verifikasi</th>
                            <td id="tgl_verifikasi"></td>
                        </tr>
                        <tr>
                            <th>NIP Pemroses</th>
                            <td id="nip_approve"></td>
                        </tr>
                    </table>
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
@endpush

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/jquery.dataTables.js') }}"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<script type="text/javascript">
	var table = $('#pelaporan-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        serverSide: true,
        processing: true,
        destroy:true,
		ajax:{
			url: "{{url('petugas/pelayanan/get_dtempty')}}",
			dataType: "json",
			type: "POST",
			data: function(d) {
				d._token = "{{csrf_token()}}";
                d.jenispajak = $('#jenispajak').find(':selected').val();
                d.tipe_pergub = $('#tipe_pergub').find(':selected').val();
			}
		},

		columns: [
			{data: "tgl_rekam"},
            {data: "nomor_surat"},
			{data: "tgl_surat", orderable:false, searchable:false},
			{data: "nama_pembuat_surat", orderable:false, searchable:false},
            {data: "nip_pembuat_surat", orderable:false, searchable:false},
			{data: "nama_pemaraf", orderable:false, searchable:false},
			{data: "nip_pemaraf", orderable:false, searchable:false},
			{data: "tgl_paraf", orderable:false, searchable:false},
			{data: "nama_ttde", orderable:false, searchable:false},
			{data: "nip_ttde", orderable:false, searchable:false},
			{data: "tgl_ttde", orderable:false, searchable:false},
			{data: "nopd_pemohon", orderable:false, searchable:false},
			{data: "thn_pajak", orderable:false, searchable:false},
		]
	});

    $(document).ready(function() {
        setTimeout(function(){ //this will prevent ajax call to preventing render ui
            table.ajax.url("{{url('petugas/rekap/detail_kompensasi_pergub-60/get_detail_kompensasi_dtrekapp60')}}").load();
         }, 1200);
    })
    function get_data_by_tipe_pergub()
    {
            var table = $('#pelaporan-table').DataTable({
            dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
            responsive: true,
            serverSide: true,
            processing: true,
            destroy:true,
            ajax:{
                url: "{{url('petugas/rekap/detail_kompensasi_pergub-60/get_detail_kompensasi_dtrekapp60')}}",
                dataType: "json",
                type: "POST",
                data: function(d) {
                    d._token = "{{csrf_token()}}";
                    d.jenispajak = $('#jenispajak').find(':selected').val();
                    d.tipe_pergub = $('#tipe_pergub').find(':selected').val();
                }
            },

            columns: [
                {data: "tgl_rekam"},
                {data: "nomor_surat"},
                {data: "tgl_surat", orderable:false, searchable:false},
                {data: "nama_pembuat_surat", orderable:false, searchable:false},
                {data: "nip_pembuat_surat", orderable:false, searchable:false},
                {data: "nama_pemaraf", orderable:false, searchable:false},
                {data: "nip_pemaraf", orderable:false, searchable:false},
                {data: "tgl_paraf", orderable:false, searchable:false},
                {data: "nama_ttde", orderable:false, searchable:false},
                {data: "nip_ttde", orderable:false, searchable:false},
                {data: "tgl_ttde", orderable:false, searchable:false},
                {data: "nopd_pemohon", orderable:false, searchable:false},
                {data: "thn_pajak", orderable:false, searchable:false},
            ]
        });
    }

    const handlerExport = () => {
        let download_type = $('#download_type').val();
        let search = $("input[type='search']").val();
        let tipe_pergub = $('#tipe_pergub').val();
        window.open(`{{ url("petugas/rekap/detail_kompensasi_pergub-60/export") }}?download_type=${download_type}&tipe_pergub=${tipe_pergub}&search=${search}`);
    }

    function detail_info(id) {
        $('#loader-detail-info').show();
        $('#data-detail-info').hide();
        $('#pelaporan-info').modal('show');
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('petugas/pelaporan/detailmessage') }}",
            success: function(data) {
                console.log(data)
                $('#pesan_verifikasi').html(data.keterangan);
                $('#tgl_verifikasi').html(data.tgl);
                $('#nip_approve').html(data.petugas);
                $('#loader-detail-info').hide();
                $('#data-detail-info').show();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }
</script>
@endpush
