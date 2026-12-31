@extends('layouts.homebsbpetugas')
@section('title', 'Pelayanan Pajak')

@section('content')
<!-- Basic Examples -->
<div class="row clearfix">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="card">
            <div class="header">
                <h2>
                    PELAPORAN PAJAK
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-6">
                    	<label class="form-label" for="user-group">Jenis Pajak</label>
                        <div class="form-group">
                            <div class="form-line">
                            	{{ Form::select('jenispajak', [null=>"-- Pilih Jenis Pajak --"]+$jenispajaks, $jenisPajak, ['class'=>'form-control show-tick', 'id'=>'jenispajak', 'onchange'=>'update_pelaporan();']) }}
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Tipe File Download</label>
                                <select name="download_type" id="download_type" class="form-control show-tick">
                                    <option value="xlsx">Excel</option>
                                    <option value="csv">CSV</option>
                                </select>
                            </div>
                            <div class="col-md-6" style="margin-top: 20px">
                                <button onclick="handlerExport()" type="button" class="btn btn-primary waves-effect pull-right">Export</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-responsive dataTable" id="pelaporan-table">
                        <thead>
                            <tr>
                                <th>NOPD</th>
                                <th>Nama Objek Pajak</th>
                                <th>Tahun Pajak</th>
                                <th>Masa Pajak</th>
                                <th>Status</th>
                                <!-- <th>Keterangan</th> -->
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

<!-- DETAIL PELAPORAN -->
<div class="modal fade" id="pelaporan-detail" tabindex="-1" role="dialog">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title">SURAT PEMBERITAHUAN PAJAK DAERAH (SP2D) </h4>
			</div>
			<div class="modal-body">
                <div id="loader-detail-pelaporan" class="text-center">
                    <img src="{{asset('images/loader.gif')}}"><br>
                </div>
                <div id="data-detail-pelaporan">
    				<h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
    				<h4 class="text-center">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</h4>
    				<hr>
    				<p>
    					<h4>I. Identitas Wajib Pajak :</h4>
    					<hr>
    					<table class="table table-bordered table-striped table-hover">
    						<tr>
    							<th width="200">Nama Wajib Pajak</th>
    							<td id="namawp"></td>
    						</tr>
    						<tr>
    							<th>Alamat Wajib Pajak</th>
    							<td id="alamatwp"></td>
    						</tr>
    						<tr>
    							<th>Telp Wajib Pajak</th>
    							<td id="telp"></td>
    						</tr>
    						<tr>
    							<th>Email Wajib Pajak</th>
    							<td id="alamatemail"></td>
    						</tr>
    						<tr>
    							<th>NPWPD</th>
    							<td id="npwpd"></td>
    						</tr>
    						<tr>
    							<th>NOPD</th>
    							<td id="nopd"></td>
    						</tr>
    						<tr>
    							<th>Nama Objek/Usaha</th>
    							<td id="namaop"></td>
    						</tr>
    						<tr>
    							<th>Alamat Objek Pajak</th>
    							<td id="alamatop"></td>
    						</tr>
    					</table>
    					<h4>II. Data Usaha :</h4>
    					<hr>
    					<table class="table table-bordered table-striped table-hover">
    						<tr>
    							<th width="200">Klasifikasi Usaha</th>
    							<td id="klasifikasi"></td>
    						</tr>
                        </table>
                        <table id="detilpembayaran" class="table table-bordered table-striped table-hover">
    					</table>
    					<table class="table table-bordered table-striped table-hover">
                        	<tr>
                                <th width="500">Dasar Pengenaan Pajak (DPP)</th>
                                <td id="dpp" style='text-align: right'></td>
                            </tr>
                            <tr>
                                <th>Pajak Terutang</th>
                                <td id="pajakterutang" style='text-align: right'></td>
                            </tr>
                            <tr>
                                <th>Sanksi Administrasi</th>
                                <td id="sanksiadm" style='text-align: right'></td>
                            </tr>
                            <tr>
                                <th>Jumlah Pajak Yang Telah Dibayar</th>
                                <td id="pajaksudahbayar" style='text-align: right'></td>
                            </tr>
                            <tr>
                                <th>Pajak Kurang Bayar</th>
                                <td id="pajakkurangbayar" style='text-align: right'></td>
                            </tr>
                            <tr>
                                <th>Pajak Lebih Bayar</th>
                                <td id="pajaklebihbayar" style='text-align: right'></td>
                            </tr>
                            <tr>
                                <th>Pajak Yang Harus Dibayar</th>
                                <td id="pajakharusbayar" style='text-align: right'></td>
                            </tr>
    					</table>
    					<h4>III. Data Pendukung :</h4>
                        <hr>
                        <div id="datapendukung"></div>
    				</p>
                </div>
			</div>
		</div>
	</div>
</div>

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

<!-- Loader Modal -->
<div class="modal fade" id="modal-loader" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{asset('images/loader.gif')}}"><br>
                Mohon Menunggu.. <br>
                Sedang Menyiapkan Data..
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

<style media="screen">

#fit_profile_photo {
	margin-top: 5px;
	margin-left: 3px;
}

.image-relative {
	position: relative;
}

.material-icons.email {
	font-size: 30px !important;
}

.profile-overlay, .poster-overlay {
	height: 100%;
	width: 100%;
	position: absolute;
	background-color: rgba(0, 0, 0, 0.4);
	display: none;
	top: 0;
	left: 0;
}

.profile-overlay img, .poster-overlay img {
	margin: 0;
	position: absolute;
	top: 50%;
	left: 50%;
	transform: translate(-50%, -50%);
}

.text {
	padding: 5px 10px 0 5px !important;
}

.sidebar .user-info .info-container {
	top: 23px !important;
	left: 5px !important;
}

.sidebar .user-info {
	font-size: 13px !important;
	padding: 0 !important;
	white-space: normal !important;
}

.sidebar .user-info .info-container .email {
	white-space: normal !important;
}

.sidebar .user-info .info-container .user-helper-dropdown {
	top: 28px !important;
	right: 20px !important;
}

.email {
	margin-left: 2px !important;
}

.col-md-2 {
	width: 20% !important;
}

.col-filter-jenis-pajak {
	margin-top: 20px;
}

.col-filter-tanggal {
	margin-top: 20px;
}

.card-filter-jenis-pajak {
	height: 150px;
}

.card-filter-tanggal {
	height: 150px;
}

</style>

@endpush

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/jquery.dataTables.js') }}"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<script type="text/javascript">
    $(document).ready(function() {
        var jenispajak = $('#jenispajak').val();
        if (jenispajak > 0) {
            update_pelaporan(jenispajak);
        }
    })

	var table = $('#pelaporan-table').DataTable({
		responsive: true,
		serverSide: true,
		processing: true,
        search: {
            "search": "{{ $nopd ? $nopd : "" }}"
        },
		ajax:{
			url: "{{url('petugas/pelayanan/get_dtempty')}}",
			dataType: "json",
			type: "POST",
			data: function(d) {
				d._token = "{{csrf_token()}}";
                d.jenispajak = $('#jenispajak').find(':selected').val();
			}
		},
		columns: [
			{data: "nopd"},
			{data: "nama_op"},
			{data: "tahunpajak"},
			{data: "masapajak"},
			{data: "status"},
			// {data: "info", searchable: false, orderable: false}
		],
        order: [[ 3, 'asc' ]]
	});

    $('#pelaporan-table').on('processing.dt', function ( e, settings, processing ) {
        $('#modal-loader').modal(processing ? 'show' : 'hide');
    });
    
    const handlerExport = () => {
        let jenispajak = $('#jenispajak').val();
        let download_type = $('#download_type').val();

        window.open(`{{ url("petugas/rekap/sptpd/export") }}?jenispajak=${jenispajak}&download_type=${download_type}`, '_blank')
    }

	function update_pelaporan() {
		table.ajax.url("{{url('petugas/rekap/sptpd/get_dtsptpd')}}").load();
	}

	function detail_pelaporan(id) {
        $('#loader-detail-pelaporan').show();
        $('#data-detail-pelaporan').hide();
        $('#pelaporan-detail').modal('show');
        // clean up previous data
        $('#namawp').html('');
        $('#alamatwp').html('');
        $('#npwpd').html('');
        $('#nopd').html('');
        $('#namaop').html('');
        $('#alamatop').html('');
        $('#klasifikasi').html('');
        $('#detilpembayaran').html('');
        $('#dpp').html('');
        $('#pajakterutang').html('');
        $('#sanksiadm').html('');
        $('#pajaksudahbayar').html('');
        $('#pajakkurangbayar').html('');
        $('#pajaklebihbayar').html('');
        $('#pajakharusbayar').html('');

        var jenispajak = $('#jenispajak').find(':selected').val();
        
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id, jenispajak:jenispajak},
            url: "{{ url('petugas/pelaporan/detail') }}",
            success: function(data) {
                // I
                $('#namawp').html(data.nama_wp);
                $('#alamatwp').html(data.alamat_wp);
                $('#npwpd').html(data.npwp);
                $('#telp').html(data.telp);
                $('#alamatemail').html(data.alamatemail);
                $('#nopd').html(data.nop);
                $('#namaop').html(data.nama_op);
                $('#alamatop').html(data.alamat_op);
                // II
                $('#klasifikasi').html(data.klasifikasi);
                $('#detilpembayaran').append(data.detilbayar);
                $('#dpp').html(data.dpp);
                $('#pajakterutang').html(data.pajakterutang);
                $('#sanksiadm').html(data.sanksiadministrasi);
                $('#pajaksudahbayar').html(data.pajaksudahbayar);
                $('#pajakkurangbayar').html(data.pajakkurangbayar);
                $('#pajaklebihbayar').html(data.pajaklebihbayar);
                $('#pajakharusbayar').html(data.pajakkurangbayar);
                if(jenispajak == '08'){
                    $("#data-pembayaran").append(data.dataPembayarans);
                }
               
                // III
                $('#datapendukung').html(data.dokumen);
                $('#loader-detail-pelaporan').hide();
                $('#data-detail-pelaporan').show();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    var approve = function(id) {
        swal({
            title: "Terima Berkas!",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Ya, Saya yakin!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Keterangan",
            animation: "slide-from-top",
            text: `<textarea id='approveTextArea' style='width:100%;height:15vh' maxlength="1999" placeholder='Apakah Anda yakin akan menerima Berkas Pelayanan ini?'></textarea>`,
            html: true,
        }, function (inputValue) {
            if (inputValue === false) return false;
            const keterangan = $('#approveTextArea').val();
            if (keterangan === "") {
                swal.showInputError("Keterangan harus diisi!"); return false
            }
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', id: id, keterangan: keterangan},
                url: "{{ url('petugas/pelaporan/approve') }}",
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal("Berhasil!", data.message, "success");
                        update_pelaporan();
                    } else {
                        swal("Gagal!", data.message, "error");
                    }
                },
                error: function(data) {
                    console.log(data);
                }
            });
        });
    }

    var reject = function(id) {
        swal({
            title: "Tolak Berkas!",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Ya, Saya yakin!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Keterangan",
            animation: "slide-from-top",
            text: `<textarea id='rejectTextArea' style='width:100%;height:15vh' maxlength="1999" placeholder='Apakah Anda yakin akan menolak Berkas Pelayanan ini?'></textarea>`,
            html: true,
        }, function (inputValue) {
            if (inputValue === false) return false;
            const keterangan = $('#rejectTextArea').val();
            if (keterangan === "") {
                swal.showInputError("Keterangan harus diisi!"); return false
            }
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', id: id, keterangan: keterangan},
                url: "{{ url('petugas/pelaporan/reject') }}",
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal("Berhasil!", data.message, "success");
                        update_pelaporan();
                    } else {
                        swal("Yaaaahh!", data.message, "error");
                    }
                },
                error: function(data) {
                    console.log(data);
                }
            });
        });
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


    const sendChat = function(id, jenis) {
        swal({
            title: "Anda akan kirim pesan terkait pelayanan ini",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Kirim!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Isi Pesan",
            animation: "slide-from-top",
            text: `<textarea id='pesanTextarea' style='width:100%;height:15vh' maxlength="100" placeholder='Isi pesan ...'></textarea>`,
            html: true,
        }, function (inputValue) {
            const pesanTextarea = $('#pesanTextarea').val();
            if (inputValue === false) return false;
            if (pesanTextarea === "") {
                swal.showInputError("Isi pesan harus diisi!"); return false
            }
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', master_id: id, pesanTextarea, jenis},
                url: "{{ url('petugas/messaging/thread') }}",
                success: function(data) {
                    swal({
                        // title: data.success ? "Berhasil!" : "Gagal",
                        title: data.message,
                        icon: data.success ? "success" : "error",
                        text: "Apakah anda mau melanjutkan ke halaman pesan?",
                        showCancelButton: true,
                    }, function(input) {
                        if (input) {
                            window.location.href = data.link;
                        }
                    })
                },
                error: function(data) {
                    console.log(data);
                }
            });
        });
    }
</script>
@endpush
