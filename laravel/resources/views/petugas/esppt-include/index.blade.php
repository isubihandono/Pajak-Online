@extends('layouts.homebsbpetugas')
@section('title', 'Pelayanan ESPPT yang teregister')

@section('content')
@include('common.status')
<!-- Basic Examples -->
<div class="row clearfix">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="card">
            <div class="header">
                <div class="row">
                    <div class="col-md-6">
                        <h2>List pengunduh ESPPT</h2>
                    </div>
                </div>
            </div>
            <div class="body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-responsive dataTable" id="esppt-table">
                        <thead>
                            <tr>
                                <th style="width: 10px">No.</th>
                                <th>NIK</th>
                                <th>NOP</th>
                                <th>Email</th>
                                <th>Nama WP</th>
                                {{-- <th>Status</th>
                                <th>Pengunduh</th> --}}
                                <th style="width: 50px">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
			</div>
		</div>
	</div>
</div>

<!-- DETAIL OBJECT -->
<div class="modal fade" id="detail" tabindex="-1" role="dialog" aria-labelledby="detailTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">DETAIL NOP dan PENGUNDUH</h4>
            </div>
            <div class="modal-body">
                <p>

                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th style="width: 300px">NOP</th>
                            <td id="nop"></td>
                        </tr>
                    </table>

                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th style="width: 300px">NIK WP</th>
                            <td id="nik_wp"></td>
                        </tr>
                        <tr>
                            <th>NAMA WP</th>
                            <td id="nama_wp"></td>
                        </tr>
                        <tr>
                            <th>NPWP WP</th>
                            <td id="npwp_wp"></td>
                        </tr>
                        <tr>
                            <th>LOKASI WP</th>
                            <td id="lokasi_wp"></td>
                        </tr>
                        {{-- <tr>
                            <th>JENIS WP</th>
                            <td id="jenis_wp"></td>
                        </tr> --}}
                    </table>

                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th style="width: 300px">NAMA PENGUNDUH</th>
                            <td id="nama_pengunduh"></td>
                        </tr>
                        <tr>
                            <th>NIK PENGUNDUH</th>
                            <td id="nik_pengunduh"></td>
                        </tr>
                        <tr>
                            <th>NPWP PENGUNDUH</th>
                            <td id="npwp_pengunduh"></td>
                        </tr>
                        <tr>
                            <th>NOMOR HP</th>
                            <td id="no_hp"></td>
                        </tr>
                        <tr>
                            <th>ALAMAT EMAIL</th>
                            <td id="alamat_email"></td>
                        </tr>
                        <tr>
                            <th>STATUS HUBUNGAN</th>
                            <td id="status_hub"></td>
                        </tr>
                        <tr>
                            <th>TANGGAL INPUT</th>
                            <td id="tanggal_input"></td>
                        </tr>
                        {{-- <tr>
                            <th>JENIS PENGUNDUH</th>
                            <td id="jenis_pengunduh"></td>
                        </tr> --}}
                    </table>
{{-- 
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th>LUAS BUMI</th>
                            <td id="luas_bumi"></td>
                        </tr>
                        <tr>
                            <th>LUAS BANGUNAN</th>
                            <td id="luas_bangunan"></td>
                        </tr>
                        <tr>
                            <th>JUMLAH PBB DIBAYAR LALU</th>
                            <td id="jml_pbb_dibyr_lalu"></td>
                        </tr>
                    </table> --}}
{{-- 
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th>TAHUN PAJAK</th>
                            <td id="tahun_pajak"></td>
                        </tr>
                        <tr>
                            <th>TANGGAL KIRIM</th>
                            <td id="tgl_kirim"></td>
                        </tr>
                        <tr>
                            <th>STATUS</th>
                            <td id="status"></td>
                        </tr>
                        <tr>
                            <th>KETERANGAN GAGAL</th>
                            <td id="keterangan_gagal"></td>
                        </tr>
                        <tr>
                            <th>THN SPT KONFIRMASI</th>
                            <td id="thn_spt_konfirmasi"></td>
                        </tr>
                        <tr>
                            <th>TGL BAYAR KONFIRMASI</th>
                            <td id="tgl_bayar_konfirmasi"></td>
                        </tr>
                        <tr>
                            <th>SOURCE</th>
                            <td id="source"></td>
                        </tr>
                    </table> --}}
                   
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL HAPUS OBJECT -->
<div class="modal fade" id="modal-hapus" role="dialog" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="createModalLabel">Hapus Pengunduh ESPPT</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="myform">
            @csrf
            <div class="modal-body">
                <input type="text" hidden id="id_row_hapus">
                <table class="table table-bordered table-striped table-hover">
                  
                    <tr>
                        <td>Nomor Surat<label style="color:red">*</label></td>
                        <td>
                          <input id="no_surat" type="text" class="form-control" name="no_surat" required>
                        </td>
                    </tr>
                    <tr>
                        <td>Alasan Hapus<label style="color:red">*</label></td>
                        <td><textarea id="keterangan" name="keterangan" cols="45" rows="10" required></textarea></td>
                    </tr>
               
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" id="submit-hapus">Hapus</button>
            </div>
        </form>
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
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- Bootstrap Select Css -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('ext/select2/css/select2.min.css') }}">
@endpush

@push('script')
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<!-- Jquery DataTable Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/jquery.dataTables.js') }}"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}"></script>
<script src="{{ asset('ext/select2/js/select2.full.min.js') }}"></script>
{{-- DATE PICKER --}}
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<script type="text/javascript">

    var esppt = $('#esppt-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        serverSide: true,
        processing: true,
        ajax: {
            url: "{{url('get_dtempty')}}",
            dataType: "json",
            type: "POST",
            data: {
                _token: "{{csrf_token()}}"
            }
        },
        columns: [
            {
                data: "no",
                searchable: false,
                orderable: false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                data: "nik_wp"
            },
            {
                data: "nop"
            },
            {
                data: "alamat_email"
            },
            {
                data: "nama_wp"
            },
            // {
            //     data: "status_hub"
            // },
            // {
            //     data: "nama_pengunduh"
            // },
            {
                data: "action",
                searchable: true,
                orderable: false,
                className: "text-center"
            }
        ]
    });

    $(document).ready(() => { 
        esppt.ajax.url("{{url('petugas/get_dtinclude')}}/").load();
        $('.select2').select2();
    })

    function detail(nop_id) {
        $('#modal-loader').modal('show')

        $.ajax({
            url: "{{url('petugas/include_detail')}}",
            type: 'POST',
            data: {
                nop_id: nop_id,
				_token : '{{ csrf_token() }}'
            }
        })
        .done(function(datas) {
            console.log(datas);
            let data = datas[0]

            $('#nop').html(data.nop);
            
            $('#nik_wp').html(data.nik_wp);
            $('#nama_wp').html(data.nama_wp);
            $('#npwp_wp').html(data.npwp_wp);
            $('#lokasi_wp').html(data.lokasi_wp);
            $('#jenis_wp').html(data.jenis_wp);

            $('#nama_pengunduh').html(data.nama_pengunduh);
            $('#nik_pengunduh').html(data.nik_pengunduh);
            $('#npwp_pengunduh').html(data.npwp_pengunduh);
            $('#no_hp').html(data.no_hp);
            $('#alamat_email').html(data.alamat_email);
            $('#status_hub').html(data.status_hub);
            $('#lokasi_pengunduh').html(data.lokasi_pengunduh);
            $('#tanggal_input').html(data.tanggal_input);
            $('#jenis_pengunduh').html(data.jenis_pengunduh);

            $('#luas_bumi').html(data.luas_bumi);
            $('#luas_bangunan').html(data.luas_bangunan);
            $('#jml_pbb_dibyr_lalu').html(data.jml_pbb_dibyr_lalu);


            $('#thn_pajak').html(data.thn_pajak);
            $('#tgl_kirim').html(data.tgl_kirim);
            $('#status').html(data.status);
            $('#keterangan_gagal').html(data.keterangan_gagal);
            $('#thn_spt_konfirmasi').html(data.thn_spt_konfirmasi);
            $('#tgl_bayar_konfirmasi').html(data.tgl_bayar_konfirmasi);
            $('#source').html(data.source);


            $('#detail').modal('show')
            $('#modal-loader').modal('hide')
        })
		.fail(function(data) {
            console.log(data);
        })
    }

    function remove(params) {
        $('#modal-hapus').modal('show')
        $('#id_row_hapus').val(params)
        
        // if (confirm("are u sure")) {
        //     console.log("ok");
        //     $('#modal-loader').modal('show')
        //     let id_nop = params

        //     $.ajax({
        //         url: "{{url('petugas/delete_teregister')}}",
        //         type: 'POST',
        //         data: {
        //             id_nop,
        //             _token : '{{ csrf_token() }}'
        //         }
        //     })
        //     .done(data => {

        //         if (data.status_insert == "success") {
        //             swal("Deleted...", "row be deleted", "success");
        //         }
        //         location.reload()
        //         $('#modal-loader').modal('hide')
        //         console.log(data);
        //     })
        //     .catch(err => {
        //         swal("Error", "Deleted unsuccessfully", "error");
        //         console.log("gagal");
        //     })
        // } else {
        //     swal("Error", "Delete canceled", "error");
        //     console.log("gagal");
        // }

    }

    $('#submit-hapus').on('click', function () {
        event.preventDefault()
        let no_surat = $("#no_surat").val()
        let keterangan = $('#keterangan').val()
        let id_nop = $('#id_row_hapus').val()
        console.log(id_nop);

        if (no_surat.length == 0 || keterangan.length == 0) {
            swal("Error", "field harus diisi", "error");
        } else {

            swal({
            text: "Anda Yakin Akan Menghapus Nop Terdaftar ?",
            icon: "warning",
            buttons: true,
            dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    $('#modal-loader').modal('show')

                    $.ajax({
                        url: "{{url('petugas/delete_teregister')}}",
                        type: 'POST',
                        data: {
                            no_surat,
                            keterangan,
                            id_nop,
                            _token : '{{ csrf_token() }}'
                        }
                    })
                    .done(data => {

                        if (data.status_insert == "success") {
                            swal("Hapus NOP terdaftar sukses..", {
                            icon: "success",
                            });
                        }
                        location.reload()
                        $('#modal-loader').modal('hide')
                        console.log(data);
                    })
                    .catch(err => {
                        swal("Error", "Deleted unsuccessfully", "error");
                        console.log("gagal");
                    })
                       
                } else {
                    swal("hapus dibatalkan");
                }
            });
        }


        // if (confirm("Anda Yakin Akan Menghapus Nop Terdaftar ?")) {
        //     console.log("ok");
        //     $('#modal-loader').modal('show')

        //     $.ajax({
        //         url: "{{url('petugas/delete_teregister')}}",
        //         type: 'POST',
        //         data: {
        //             no_surat,
        //             keterangan,
        //             id_nop,
        //             _token : '{{ csrf_token() }}'
        //         }
        //     })
        //     .done(data => {

        //         if (data.status_insert == "success") {
        //             swal("Deleted...", "row be deleted", "success");
        //         }
        //         location.reload()
        //         $('#modal-loader').modal('hide')
        //         console.log(data);
        //     })
        //     .catch(err => {
        //         swal("Error", "Deleted unsuccessfully", "error");
        //         console.log("gagal");
        //     })
        // } else {
        //     swal("Error", "Delete canceled", "error");
        //     console.log("gagal");
        // }

    })


</script>
@endpush
