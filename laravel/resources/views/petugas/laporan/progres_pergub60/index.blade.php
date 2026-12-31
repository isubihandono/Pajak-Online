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
                            Laporan Progres Pajak Online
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
                                <th>DATI 2</th>
                                <th>KECAMATAN</th>
                                <th>PERMOHONAN</th>
                                <th>PERMOHONAN BLM DIKIRIM WP</th>
                                <th>PROSES INPUT KODE OTP EMAIL</th>
                                <th>PROSES VERIFIKASI PETUGAS</th>
                                <th>PROSES BERKAS DITOLAK</th>
                                <th>BELUM DI DISPOSISI</th>
                                <th>PROSES PERMOHONAN KE SISTEM</th>
                                <th>PROSES PERMOHONAN TIDAK MASUK SISTEM</th>
                                <th>PERMOHONAN TIDAK VALID</th>
                                <th>PROSES TANDA TERIMA DI SIM-PBB</th>
                                <th>PROSES PLH DI SIM-PBB</th>
                                <th>PROSES SKPBLD DI SIM-PBB</th>
                                <th>PROSES PBK DI SIM-PBB</th>
                                <th>PROSES PELAYANAN SELESAI DI PAJAK ONLINE</th>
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
                d.tipe = "{{$tipe}}";
                d.tipe_pergub = $('#tipe_pergub').find(':selected').val();
			}
		},

		columns: [
			{data: "nm_dati2"},
            {data: "nm_kecamatan"},
			{data: "permohonan_pajol", orderable:false, searchable:false},
			{data: "permohonan_belum_dikirim_wp", orderable:false, searchable:false},
            {data: "proses_input_kode_otp_email", orderable:false, searchable:false},
			{data: "proses_verifikasi_petugas", orderable:false, searchable:false},
			{data: "proses_berkas_ditolak", orderable:false, searchable:false},
			{data: "belum_di_disposisi", orderable:false, searchable:false},
			{data: "proses_permohonan_kedalam_sistem", orderable:false, searchable:false},
			{data: "proses_permohonan_tidak_masuk_kesistem", orderable:false, searchable:false},
			{data: "permohonan_tidak_valid", orderable:false, searchable:false},
			{data: "proses_tanda_terima_di_simpbb", orderable:false, searchable:false},
			{data: "proses_lhp_di_simpbb", orderable:false, searchable:false},
			{data: "proses_skpdlb_di_simpbb", orderable:false, searchable:false},
			{data: "proses_pbk_di_simpbb", orderable:false, searchable:false},
			{data: "proses_pelayanan_selesai_di_pajak_online", orderable:false, searchable:false},
		]
	});

    $(document).ready(function() {
        setTimeout(function(){ //this will prevent ajax call to preventing render ui
        console.log('get dataaa table');
            table.ajax.url("{{url('petugas/rekap/progres_pergub60/get_progres_pergub60/'.$tipe)}}").load();
         }, 1200);
    })

    function get_data_by_tipe_pergub()
    {
        table = $('#pelaporan-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        serverSide: true,
        processing: true,
        destroy:true,
        ajax:{
            url: "{{url('petugas/rekap/progres_pergub60/get_progres_pergub60/'.$tipe)}}",
            dataType: "json",
            type: "POST",
            data: function(d) {
                d._token = "{{csrf_token()}}";
                d.jenispajak = $('#jenispajak').find(':selected').val();
                d.tipe = "{{$tipe}}";
                d.tipe_pergub = $('#tipe_pergub').find(':selected').val();
            }
        },

        columns: [
            {data: "nm_dati2"},
            {data: "nm_kecamatan"},
            {data: "permohonan_pajol", orderable:false, searchable:false},
            {data: "permohonan_belum_dikirim_wp", orderable:false, searchable:false},
            {data: "proses_input_kode_otp_email", orderable:false, searchable:false},
            {data: "proses_verifikasi_petugas", orderable:false, searchable:false},
            {data: "proses_berkas_ditolak", orderable:false, searchable:false},
            {data: "belum_di_disposisi", orderable:false, searchable:false},
            {data: "proses_permohonan_kedalam_sistem", orderable:false, searchable:false},
            {data: "proses_permohonan_tidak_masuk_kesistem", orderable:false, searchable:false},
            {data: "permohonan_tidak_valid", orderable:false, searchable:false},
            {data: "proses_tanda_terima_di_simpbb", orderable:false, searchable:false},
            {data: "proses_lhp_di_simpbb", orderable:false, searchable:false},
            {data: "proses_skpdlb_di_simpbb", orderable:false, searchable:false},
            {data: "proses_pbk_di_simpbb", orderable:false, searchable:false},
            {data: "proses_pelayanan_selesai_di_pajak_online", orderable:false, searchable:false},
        ]
        });
    }

    const handlerExport = () => {
        let download_type = $('#download_type').val();
        let search = $("input[type='search']").val();
        let tipe_pergub = $('#tipe_pergub').val();
        window.open(`{{ url("petugas/rekap/progres_pergub60/export/".$tipe) }}?download_type=${download_type}&tipe_pergub=${tipe_pergub}&search=${search}`);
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
