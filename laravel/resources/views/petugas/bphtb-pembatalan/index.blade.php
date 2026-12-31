@extends('layouts.homebsbpetugas')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 col-white m-b-10">
        <h1 class="font-24">PEMBATALAN PERMOHONAN PELAYANAN BPHTB</h1>
    </div>
</div>
@endsection
@section('content')
@include('common.status')
<!-- Basic Examples -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    PEMBATALAN PERMOHONAN PELAYANAN BPHTB
                </h2>
            </div>
            <div class="body">
                <form id="ttdsk-button" name="ttdsk-button" action="POST" style="margin-top: 15px">
                    @csrf
                    <div class="row clearfix">
                        <div class="table-responsive">
                            <!-- DATA TABLE PENELITIAN VALIDASI BPHTB -->
                            <div id="dt-bphtb">
                                <table class="table table-bordered table-striped table-hover dataTable" id="bphtb-pembatalan-table" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th style="">
                                                <div class="checkbox">
                                                    <label>
                                                        <input name="select_all" value="1" id="select-all" type="checkbox"
                                                            class="filled-in chk-col-blue" />
                                                        <label for="select-all"></label>
                                                    </label>
                                                </div>
                                            </th>
                                            <th>NOPD</th>
                                            <th>Nama Wajib Pajak</th>
                                            <th>No Objek Pajak</th>
                                            <th>Tanggal Input</th>
                                            <th>Status</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                            <!-- END DATA TABLE PENELITIAN VALIDASI BPHTB -->
                        </div>
                    </div>
                    <div class="row">
                        <div class="row clearfix">
                            <div class="col-xs-12">
                                <button type="submit" id="reject-btn" name="reject-btn" class="btn btn-lg btn-danger waves-effect pull-right" style="margin-right: 10px" disabled>Batalkan</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ============== MODAL DIALOGUE ==================== -->

<p style="color: red"></p>

<!-- Pesan Petugas -->
<div class="modal fade" id="pesan-petugas-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header">
                <h4 class="modal-title">Pesan Petugas</h4>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped table-hover">
                    <tr>
                        <th width="140">Pesan</th>
                        <td id="pesan_petugas"></td>
                    </tr>
                    <tr>
                        <th>Tanggal Respon</th>
                        <td id="pesan_tgl_respon"></td>
                    </tr>
                    <tr>
                        <th>Tanggal Approve</th>
                        <td id="pesan_tgl_approve"></td>
                    </tr>
                    <tr>
                        <th>NIP Pemroses</th>
                        <td id="pesan_nip_pemroses"></td>
                    </tr>
                </table>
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
               Please Wait... <br>
                Loading Data...
            </div>
        </div>
    </div>
</div>

@include('petugas.modalpelayanan')
@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<link href="{{ asset('ext/sweetalert/swal-forms.css') }}" rel="stylesheet" />

@endpush

@push('script')
{{-- TAMBAH UNTUK SELECT 2  --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- Jquery DataTable Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/jquery.dataTables.js') }}"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<script src="{{ asset('ext/sweetalert/swal-forms.js') }}"></script>

<script type="text/javascript">
    $('#bphtb-table').on('processing.dt', function ( e, settings, processing ) {
        if (processing) {
            $('#modal-loader').modal({backdrop: false});
        } else {
            $('#modal-loader').modal('hide');
        }
    });
    var bphtb_table ;
    $(document).ready(function() {
        var jenispajak = $('#jenispajak').val();
        if (jenispajak > 0) {
            update_pelayanan(jenispajak);
        }
        $('#bphtb-pembatalan-table tbody').on('change', 'input[type="checkbox"]', function() {
            console.log('here');
            updateCheckbox()
        });
        console.log('here');
        bphtb_table = $('#bphtb-pembatalan-table').DataTable({
            dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
            responsive: true,
            serverSide: true,
            processing: true,
            ordering: true,
            ajax:{
                url: "{{url('petugas/bphtb/pelayanan/pembatalan/data')}}",
                dataType: "json",
                type: "POST",
                data:{ _token: "{{csrf_token()}}"}
            },
            columns: [
                {
                    data: "id_nopd_bphtb",
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row, meta) {
                        return '<div class="checkbox"><input type="checkbox" name="id_nopd_bphtb[]" value="'+row['id_nopd_bphtb']+'" id="dt-row-'+row['id_nopd_bphtb']+'" class="editor-active filled-in chk-col-blue"><label for="dt-row-'+row['id_nopd_bphtb']+'"></label></div>';
                    }
                },
                {
                    data: "dat_object",
                    render: function(data, type, row, meta) {
                        return data == null ? '-' : data.nopd;
                    }
                },
                {
                    data: "user",
                    render: function(data, type, row, meta) {
                        return row['sspd_input'] == 'WP' ? (data == null ? '-' : data.nama) : (row['ppat'] == null ? '-' : row['ppat'].nama);
                    }
                },
                {data: "nop"},
                {data: "tgl_rekam"},
                {data: "statusbphtb.keterangan"},
                {
                    data: "id_nopd_bphtb",
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row, meta) {
                        return '<a href="javascript:void(0)" onclick="return batalPermohonan(' +data + ');" title="Batalkan"><i class="text-danger material-icons">close</i></a>';
                    }
                }
            ]
        });

        $('#select-all').click(function(e){
            var table= $(e.target).closest('table');
            $('td input:checkbox',table).prop('checked',this.checked);
            updateCheckbox()
        });

        $('#ttdsk-button').on('submit', function(e) {
            e.preventDefault();
            console.log('here ready submit');
            var button = $("button[type=submit][clicked=true]").attr("id");
            var post_data = new FormData($('#ttdsk-button')[0]);
            var data = []
            // $('input[type="checkbox"][id^="dt-row-"]:not(:disabled)', allPages).each(function() {
            //     if (this.checked) {
            //         data.push(this.id.replace('disabled', '').replace('dt-row-', ''))
            //     }
            // });
            swal({
                title: "Batalkan Permohonan !",
                text: "Silahkan masukan alasan pembatalan ?",
                type: "input",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                closeOnConfirm: false,
                confirmButtonText: "Ya",
                cancelButtonText: "Batal",
                showLoaderOnConfirm: true,
                inputPlaceholder: "masukan alasan pembatalan ?"
            }, function(inputValue) {
                if (inputValue === false) return false;
                if (inputValue === "") {
                    swal.showInputError("Silahkan masukan alasan pembatalan ?");
                    return false
                }
                post_data.append('keterangan', inputValue);
                $.ajax({
                    type: "POST",
                    data: post_data,
                    processData: false,
                    contentType: false,
                    dataType: "JSON",
                    url: "{{ url('petugas/bphtb/pelayanan/pembatalan/submit') }}",
                    success: function(data) {
                        if (data.success) {
                            swal({
                                title: "Berhasil!",
                                text: data.message,
                                type: "success",
                            }, function() {
                                location.reload();
                            })
                        } else {
                            swal("Gagal!", data.message, "error");
                        }
                    },
                    error: function(data) {
                        console.log(data);
                    }
                });
            });
        });
    });



    function updateCheckbox() {
        $('input[type="checkbox"][id^="dt-row-"]:not(:disabled):not(:checked)').each(function() {
            updateButtonTTD(true)
        });
        $('input[type="checkbox"][id^="dt-row-"]:not(:disabled):checked').each(function() {
            updateButtonTTD(false)
        });
    }

    function updateButtonTTD(enable) {
        $('#reject-btn').prop("disabled", enable);
    }

    function batalPermohonan(id)
    {
        // swal({
        //         title: "Batalkan Permohonan !",
        //         text: "Silahkan masukan alasan pembatalan ?",
        //         type: "input",
        //         showCancelButton: true,
        //         confirmButtonColor: "#DD6B55",
        //         closeOnConfirm: false,
        //         confirmButtonText: "Ya",
        //         cancelButtonText: "Batal",
        //         showLoaderOnConfirm: true,
        //         inputPlaceholder: "masukan alasan pembatalan ?"
        //     }, function(inputValue) {
        //         if (inputValue === false) return false;
        //         if (inputValue === "") {
        //             swal.showInputError("Silahkan masukan alasan pembatalan ?");
        //             return false
        //         }
        //         // post_data.append('keterangan', inputValue);
        //         $.ajax({
        //             type: "POST",
        //             data: {
        //                 'id_nopd_bphtb' : id,
        //                 'keterangan' : inputValue,
        //                 '_token': '{{ csrf_token() }}',
        //             },
        //             // processData: false,
        //             // contentType: false,
        //             dataType: "JSON",
        //             url: "{{ url('petugas/bphtb/pelayanan/pembatalan/submit') }}",
        //             success: function(data) {
        //                 if (data.status) {
        //                     swal({
        //                         title: "Berhasil!",
        //                         text: data.message,
        //                         type: data.valid ? "success" : 'danger',
        //                     }, function() {
        //                         location.reload();
        //                     })
        //                 } else {
        //                     swal("Gagal!", data.message, "error");
        //                 }
        //             },
        //             error: function(data) {
        //                 console.log(data);
        //             }
        //         });
        //     });

        swal.withForm({
            title: 'Batalkan Permohonan',
            text: 'Silahkan masukkan alasan pembatalan',
            showCancelButton: true,
            confirmButtonColor: '#DD6B55',
            confirmButtonText: 'Batalkan',
            closeOnConfirm: true,
            formFields: [
                { id: 'nomor_sk', placeholder: 'Nomor SK Pembatalan', title:'Silahkan masukan nomor SK', required:true },
                { id: 'tanggal_sk', type: 'date', placeholder: 'Tanggal SK', title:'Silahkan masukan tanggal SK', required:true },
                { id: 'keterangan', placeholder: 'Alasan pembatalan', title:'Silahkan masukan alasan pembatalan', required:true }
            ]
        }, function (isConfirm) {
            // do whatever you want with the form data
            console.log(this.swalForm) // { name: 'user name', nickname: 'what the user sends' }
            if (this.swalForm.nomor_sk === '' || this.swalForm.tanggal_sk === '' || this.swalForm.keterangan === '') return false;
            if (this.swalForm.nomor_sk === "") {
                swal.showInputError("Silahkan masukan nomor SK pembatalan ?");
                return false
            }
            if (this.swalForm.tanggal_sk === "") {
                swal.showInputError("Silahkan masukan tanggal SK pembatalan ?");
                return false
            }
            if (this.swalForm.keterangan === "") {
                swal.showInputError("Silahkan masukan alasan pembatalan ?");
                return false
            }
            // post_data.append('keterangan', inputValue);
            $.ajax({
                type: "POST",
                data: {
                    'id_nopd_bphtb' : id,
                    'keterangan' : this.swalForm.keterangan,
                    'nomor_sk': this.swalForm.nomor_sk,
                    'tanggal_sk':this.swalForm.tanggal_sk,
                    '_token': '{{ csrf_token() }}',
                },
                // processData: false,
                // contentType: false,
                dataType: "JSON",
                url: "{{ url('petugas/bphtb/pelayanan/pembatalan/submit') }}",
                success: function(data) {
                    if (data.status) {
                        swal({
                            title: "Berhasil!",
                            text: data.message,
                            type: data.valid ? "success" : 'danger',
                        }, function() {
                            location.reload();
                        })
                    } else {
                        swal("Gagal!", data.message, "error");
                    }
                },
                error: function(data) {
                    console.log(data);
                }
            });
        })
    }




    // function detail_info(id) {
    //     $('#load'+id).show();
    //     $('#info'+id).hide();
    //     $.ajax({
    //         type: "POST",
    //         dataType: 'json',
    //         data: {_token: '{{ csrf_token() }}', id:id},
    //         url: "{{ url('petugas/pelayanan/bphtb/detail') }}",
    //         success: function(data) {
    //             $('#load'+id).hide();
    //             $('#info'+id).show();
    //             $('#pesan_verifikasi').html(data.pesan_verifikasi);
    //             $('#tgl_verifikasi').html(data.tgl_verifikasi);
    //             $('#nip_approve').html(data.nip_approve);
    //             $('#message-info').modal('show');
    //         },
    //         error: function(data) {
    //             console.log(data);
    //             $('#load'+id).hide();
    //             $('#info'+id).show();
    //         }
    //     });
    // }

    // var approve = function(id) {
    //     swal({
    //         title: "Terima Berkas!",
    //         showCancelButton: true,
    //         closeOnConfirm: false,
    //         confirmButtonText: "Ya, Saya yakin!",
    //         showLoaderOnConfirm: true,
    //         inputPlaceholder: "Keterangan",
    //         animation: "slide-from-top",
    //         text: `<textarea id='approveTextArea' style='width:100%;height:15vh' maxlength="1999" placeholder='Apakah Anda yakin akan menerima Berkas Pelayanan ini?'></textarea>`,
    //         html: true,
    //     }, function (inputValue) {
    //         if (inputValue === false) return false;
    //         const keterangan = $('#approveTextArea').val();
    //         if (keterangan === "") {
    //             swal.showInputError("Keterangan harus diisi!"); return false
    //         }
    //         $.ajax({
    //             type: "POST",
    //             dataType: "json",
    //             data: {_token: '{{ csrf_token() }}', sspdbphtbid: id, keterangan},
    //             url: "{{ url('petugas/pelayanan/bphtb/approve') }}",
    //             success: function(data) {
    //                 if (data.status == 'success') {
    //                     console.log(data);
    //                     swal({
    //                         title: "Berhasil!",
    //                         text: data.text,
    //                         type: "success",
    //                     }, function() {
    //                         window.location.replace("{{url('petugas/pelayanan')}}/");
    //                     })
    //                 } else {
    //                     swal("Gagal!", data.message, "error");
    //                 }
    //             },
    //             error: function(data) {
    //                 console.log(data);
    //             }
    //         });
    //     });
    // }

    // var reject = function(id) {
    //     swal({
    //         title: "Tolak Berkas!",
    //         showCancelButton: true,
    //         closeOnConfirm: false,
    //         confirmButtonText: "Ya, Saya yakin!",
    //         showLoaderOnConfirm: true,
    //         inputPlaceholder: "Keterangan",
    //         animation: "slide-from-top",
    //         text: `<textarea id='rejectTextArea' style='width:100%;height:15vh' maxlength="1999" placeholder='Apakah Anda yakin akan menolak Berkas Pelayanan ini?'></textarea>`,
    //         html: true,
    //     }, function (inputValue) {
    //         if (inputValue === false) return false;
    //         const keterangan = $('#rejectTextArea').val();
    //         if (keterangan === "") {
    //             swal.showInputError("Keterangan harus diisi!"); return false
    //         }
    //         $.ajax({
    //             type: "POST",
    //             dataType: "json",
    //             data: {_token: '{{ csrf_token() }}', sspdbphtbid: id, keterangan},
    //             url: "{{ url('petugas/pelayanan/bphtb/reject') }}",
    //             success: function(data) {
    //                 if (data.status == 'success') {
    //                     console.log(data);
    //                     swal({
    //                         title: "Berhasil!",
    //                         text: data.text,
    //                         type: "success",
    //                     }, function() {
    //                         window.location.replace("{{url('petugas/pelayanan')}}/");
    //                     })
    //                 } else {
    //                     swal("Yaaaahh!", data.message, "error");
    //                 }
    //             },
    //             error: function(data) {
    //                 console.log(data);
    //             }
    //         });
    //     });
    // }

    // var masterapprove = function(id) {
    //     swal({
    //         title: "Terima Berkas!",
    //         text: "Apakah Anda yakin akan menerima berkas pelayanan ini?",
    //         type: "input",
    //         showCancelButton: true,
    //         closeOnConfirm: false,
    //         confirmButtonText: "Ya, Saya yakin!",
    //         showLoaderOnConfirm: true,
    //         inputPlaceholder: "Keterangan"
    //     }, function (inputValue) {
    //         if (inputValue === false) return false;
    //         if (inputValue === "") {
    //             swal.showInputError("Keterangan harus diisi!"); return false
    //         }
    //         $.ajax({
    //             type: "POST",
    //             dataType: "json",
    //             data: {_token: '{{ csrf_token() }}', id: id, keterangan: inputValue},
    //             url: "{{ url('petugas/pelayanan/reklame/approve') }}",
    //             success: function(data) {
    //                 if (data.status == 'success') {
    //                     console.log(data);
    //                     swal({
    //                         title: "Berhasil!",
    //                         text: data.message,
    //                         type: "success",
    //                     }, function() {
    //                         window.location.replace("{{url('petugas/pelayanan')}}/");
    //                     })
    //                 } else {
    //                     swal("Gagal!", data.message, "error");
    //                 }
    //             },
    //             error: function(data) {
    //                 console.log(data);
    //             }
    //         });
    //     });
    // }

    // var masterreject = function(id) {
    //     swal({
    //         title: "Tolak Berkas!",
    //         text: "Apakah Anda yakin akan menolak berkas pelayanan ini?",
    //         type: "input",
    //         showCancelButton: true,
    //         closeOnConfirm: false,
    //         confirmButtonText: "Ya, Saya yakin!",
    //         showLoaderOnConfirm: true,
    //         inputPlaceholder: "Keterangan"
    //     }, function (inputValue) {
    //         if (inputValue === false) return false;
    //         if (inputValue === "") {
    //             swal.showInputError("Keterangan harus diisi!"); return false
    //         }
    //         $.ajax({
    //             type: "POST",
    //             dataType: "json",
    //             data: {_token: '{{ csrf_token() }}', id: id, keterangan: inputValue},
    //             url: "{{ url('petugas/pelayanan/reklame/reject') }}",
    //             success: function(data) {
    //                 if (data.status == 'success') {
    //                     console.log(data);
    //                     swal({
    //                         title: "Berhasil!",
    //                         text: data.message,
    //                         type: "success",
    //                     }, function() {
    //                         window.location.replace("{{url('petugas/pelayanan')}}/");
    //                     })
    //                 } else {
    //                     swal("Yaaaahh!", data.message, "error");
    //                 }
    //             },
    //             error: function(data) {
    //                 console.log(data);
    //             }
    //         });
    //     });
    // }

    // function master_message(id) {
    //     // $('#pelaporan-info').modal('show');
    //     $.ajax({
    //         type: "POST",
    //         dataType: 'json',
    //         data: {_token: '{{ csrf_token() }}', id:id},
    //         url: "{{ url('petugas/pelayanan/reklame/message') }}",
    //         success: function(data) {
    //             console.log(data)
    //             $('#pesan_verifikasi').html(data.keterangan);
    //             $('#tgl_verifikasi').html(data.tgl);
    //             $('#nip_approve').html(data.petugas);
    //             // $('#loader-detail-info').hide();
    //             $('#message-info').modal('show');
    //         },
    //         error: function(data) {
    //             console.log(data);
    //         }
    //     });
    // }

    // //GENERIC PELAYANAN
    // var pelayanan_approve = function(jenis_pajak_id,id) {
    //     swal({
    //         title: "Terima Berkas Pelayanan",
    //         text: "Apakah Anda yakin akan menerima berkas pelayanan ini?",
    //         type: "input",
    //         showCancelButton: true,
    //         closeOnConfirm: false,
    //         confirmButtonText: "Ya, Saya yakin!",
    //         showLoaderOnConfirm: true,
    //         inputPlaceholder: "Keterangan"
    //     }, function (inputValue) {
    //         if (inputValue === false) return false;
    //         if (inputValue === "") {
    //             swal.showInputError("Keterangan harus diisi!"); return false
    //         }

    //         var vUrlA = "{{ url('petugas/pelayanan') }}/"+jenis_pajak_id+"/approve";

    //         $.ajax({
    //             type: "POST",
    //             dataType: "json",
    //             data: {_token: '{{ csrf_token() }}', id: id, jenis_pajak_id: jenis_pajak_id, keterangan: inputValue},
    //             url: vUrlA,
    //             success: function(data) {
    //                 if (data.status == 'success') {
    //                     console.log(data);
    //                     swal({
    //                         title: "Berhasil!",
    //                         text: data.message,
    //                         type: "success",
    //                     }, function() {
    //                         window.location.replace("{{url('petugas/pelayanan')}}/");
    //                     })
    //                 } else {
    //                     swal("Gagal!", data.message, "error");
    //                 }
    //             },
    //             error: function(data) {
    //                 console.log(data);
    //             }
    //         });
    //     });
    // }

    // var pelayanan_reject = function(jenis_pajak_id,id) {
    //     swal({
    //         title: "Tolak Berkas Pelayanan",
    //         text: "Apakah Anda yakin akan menolak berkas pelayanan ini?",
    //         type: "input",
    //         showCancelButton: true,
    //         closeOnConfirm: false,
    //         confirmButtonText: "Ya, Saya yakin!",
    //         showLoaderOnConfirm: true,
    //         inputPlaceholder: "Keterangan"
    //     }, function (inputValue) {
    //         if (inputValue === false) return false;
    //         if (inputValue === "") {
    //             swal.showInputError("Keterangan harus diisi!"); return false
    //         }

    //         var vUrlR = "{{ url('petugas/pelayanan/') }}/"+jenis_pajak_id+"/reject";

    //         $.ajax({
    //             type: "POST",
    //             dataType: "json",
    //             data: {_token: '{{ csrf_token() }}', id: id, jenis_pajak_id: jenis_pajak_id, keterangan: inputValue},
    //             url: vUrlR,
    //             success: function(data) {
    //                 if (data.status == 'success') {
    //                     console.log(data);
    //                     swal({
    //                         title: "Berhasil!",
    //                         text: data.message,
    //                         type: "success",
    //                     }, function() {
    //                         window.location.replace("{{url('petugas/pelayanan')}}/");
    //                     })
    //                 } else {
    //                     swal("Gagal!", data.message, "error");
    //                 }
    //             },
    //             error: function(data) {
    //                 console.log(data);
    //             }
    //         });
    //     });
    // }

    // function pelayanan_message(jenis_pajak_id, id) {
    //     // $('#pelaporan-info').modal('show');
    //     var vUrlM = "{{ url('petugas/pelayanan/') }}/"+jenis_pajak_id+"/message";

    //     $.ajax({
    //         type: "POST",
    //         dataType: 'json',
    //         data: {_token: '{{ csrf_token() }}', id:id, jenis_pajak_id: jenis_pajak_id},
    //         url: vUrlM,
    //         success: function(data) {
    //             console.log(data)
    //             $('#pesan_verifikasi').html(data.keterangan);
    //             $('#tgl_verifikasi').html(data.tgl);
    //             $('#nip_approve').html(data.petugas);
    //             $('#message-info').modal('show');
    //         },
    //         error: function(data) {
    //             console.log(data);
    //         }
    //     });
    // }

    // const sendChat = function(id, jenis) {
    //     swal({
    //         title: "Anda akan kirim pesan terkait pelayanan ini",
    //         showCancelButton: true,
    //         closeOnConfirm: false,
    //         confirmButtonText: "Kirim!",
    //         showLoaderOnConfirm: true,
    //         inputPlaceholder: "Isi Pesan",
    //         animation: "slide-from-top",
    //         text: `<textarea id='pesanTextarea' style='width:100%;height:15vh' maxlength="100" placeholder='Isi pesan ...'></textarea>`,
    //         html: true,
    //     }, function (inputValue) {
    //         const pesanTextarea = $('#pesanTextarea').val();
    //         if (inputValue === false) return false;
    //         if (pesanTextarea === "") {
    //             swal.showInputError("Isi pesan harus diisi!"); return false
    //         }
    //         $.ajax({
    //             type: "POST",
    //             dataType: "json",
    //             data: {_token: '{{ csrf_token() }}', master_id: id, pesanTextarea, jenis},
    //             url: "{{ url('petugas/messaging/thread') }}",
    //             success: function(data) {
    //                 swal({
    //                     // title: data.success ? "Berhasil!" : "Gagal",
    //                     title: data.message,
    //                     icon: data.success ? "success" : "error",
    //                     text: "Apakah anda mau melanjutkan ke halaman pesan?",
    //                     showCancelButton: true,
    //                 }, function(input) {
    //                     if (input) {
    //                         window.location.href = data.link;
    //                     }
    //                 })
    //             },
    //             error: function(data) {
    //                 console.log(data);
    //             }
    //         });
    //     });
    // }

    // function get_pesan_petugas(m_permohonan_id) {
    //     $('#action'+m_permohonan_id).hide();
    //     $('#loader'+m_permohonan_id).show();

    //     $.ajax({
    //         type: 'GET',
    //         dataType: 'json',
    //         url: `{{ url('petugas/pelayanan/get_keterangan_petugas/${m_permohonan_id}') }}`,
    //         success: function(data) {
    //             if(data) {
    //                 $('#pesan_petugas').html(data.keterangan);
    //                 $('#pesan_tgl_respon').html(data.tgl_rekam);
    //                 $('#pesan_tgl_approve').html(data.tgl_approve);
    //                 $('#pesan_nip_pemroses').html(data.nip_petugas);
    //             }
    //             $('#pesan-petugas-modal').modal('show');

    //             $('#action'+m_permohonan_id).show();
    //             $('#loader'+m_permohonan_id).hide();
    //         },
    //         error: function(err) {
    //             swal("Oops", `Gagal mengambil data: ${err.responseJSON.message}`, 'error');
    //             $('#action'+m_permohonan_id).show();
    //             $('#loader'+m_permohonan_id).hide();
    //         }
    //     });
    // }

    // function delete_pelayanan(m_permohonan_id) {
    //     swal({
    //         title: "Apakah Anda yakin ingin menghapus Permohonan Pelayanan ini?",
    //         text: "",
    //         type: "warning",
    //         showCancelButton: true,
    //         confirmButtonColor: "#DD6B55",
    //         confirmButtonText: "Ya, Hapus!",
    //         cancelButtonText: "Tidak!",
    //         showLoaderOnConfirm: true,
    //         closeOnConfirm: false
    //     }, function isDelete() {
    //         if (!isDelete) return;
    //         $.ajax({
    //             url: '{{url("/petugas/pelayanan/delete")}}' +`/${m_permohonan_id}`,
    //             type: 'DELETE',
    //             dataType: 'json',
    //             data: {
    //                 _token: '{{ csrf_token() }}'
    //             },
    //             success: function(data) {
    //                 swal("Laporan Berhasil Dihapus!", "", "success");
    //                 update_table();
    //             },
    //             error: function(err) {
    //                 swal("Oops", `Gagal menghapus permohonan: ${err.responseJSON.message}`, 'error');
    //             }
    //         });
    //     });
    // }

</script>
@endpush
