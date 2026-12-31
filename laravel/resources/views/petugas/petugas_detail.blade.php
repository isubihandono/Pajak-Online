@extends('layouts.homebsbpetugas')
@section('title', 'Pelayanan Pajak')

@section('content')

<!-- ============== MODAL DIALOGUE ==================== -->

<!-- DETAIL PELAPORAN -->
<div class="modal fade" id="pelaporan-detail" tabindex="-1" role="dialog">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title">FORMULIR PERMOHONAN PELAYANAN </h4>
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
    							<td id="nama_pemohon"></td>
    						</tr>
    						<tr>
    							<th>Alamat Wajib Pajak</th>
    							<td ></td>
    						</tr>
    						<tr>
    							<th>NPWPD</th>
    							<td ></td>
    						</tr>
    						<tr>
    							<th>NOPD</th>
    							<td ></td>
    						</tr>
    						<tr>
    							<th>Nama Objek/Usaha</th>
    							<td ></td>
    						</tr>
    						<tr>
    							<th>Alamat Objek Pajak</th>
    							<td ></td>
    						</tr>
    					</table>
    					
    					<h4>III. Data Pendukung :</h4>
                        <hr>
                        <div ></div>
    				</p>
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

	

	function detail_pelaporan(id) {
        $('#loader-detail-pelaporan').show();
        $('#data-detail-pelaporan').hide();
        $('#pelaporan-detail').modal('show');
        // clean up previous data
        $('#nama_pemohon').html('');
        //$('#alamatwp').html('');
        //$('#npwpd').html('');
        //$('#nopd').html('');
        //$('#namaop').html('');
        //$('#alamatop').html('');
        //$('#klasifikasi').html('');
        //$('#detilpembayaran').html('');
        //$('#dpp').html('');
        //$('#pajakterutang').html('');
        //$('#sanksiadm').html('');
        //$('#pajaksudahbayar').html('');
        //$('#pajakkurangbayar').html('');
        //$('#pajaklebihbayar').html('');
        //$('#pajakharusbayar').html('');
        //var jenispajak = $('#jenispajak').find(':selected').val();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id, jenispajak:jenispajak},
            url: "{{ url('petugas/pelayanan/get_detail_layanan_umum') }}",
            success: function(data) {
                // I
                $('#nama_pemohon').html(data.nama_pemohon);
                //$('#alamatwp').html(data.alamat_wp);
                //$('#npwpd').html(data.npwp);
                //$('#nopd').html(data.nop);
                //$('#namaop').html(data.nama_op);
                //$('#alamatop').html(data.alamat_op);
                // II
                //$('#klasifikasi').html(data.klasifikasi);
                //$('#detilpembayaran').append(data.detilbayar);
                //$('#dpp').html(data.dpp);
                //$('#pajakterutang').html(data.pajakterutang);
                //$('#sanksiadm').html(data.sanksiadministrasi);
                //$('#pajaksudahbayar').html(data.pajaksudahbayar);
                //$('#pajakkurangbayar').html(data.pajakkurangbayar);
                //$('#pajaklebihbayar').html(data.pajaklebihbayar);
                //$('#pajakharusbayar').html(data.pajakkurangbayar);
                // III
                //$('#datapendukung').html(data.dokumen);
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
            text: "Apakah Anda yakin akan menerima Berkas Pelaporan ini?",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Ya, Saya yakin!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Keterangan"
        }, function (inputValue) {
            if (inputValue === false) return false;
            if (inputValue === "") {
                swal.showInputError("Keterangan harus diisi!"); return false
            }
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', id: id, keterangan: inputValue},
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
            text: "Apakah Anda yakin akan menolak Berkas Pelaporan ini?",
            type: "input",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            closeOnConfirm: false,
            confirmButtonText: "Ya, Saya yakin!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Keterangan"
        }, function (inputValue) {
            if (inputValue === false) return false;
            if (inputValue === "") {
                swal.showInputError("Keterangan harus diisi!"); return false
            }
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', id: id, keterangan: inputValue},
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

</script>
@endpush
