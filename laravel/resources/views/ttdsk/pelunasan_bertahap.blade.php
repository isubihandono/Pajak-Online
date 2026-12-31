@extends('layouts.homebsbpetugas')
@section('title', 'Daftar Pelunasan Bertahap')

@section('content')
    @include('common.status')
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <div class="row clearfix">
                        <div class="col-xs-12 col-sm-6">
                            <h2>Daftar Pelunasan Bertahap</h2>
                        </div>
                        <div class="col-xs-12 col-sm-6 align-right">
                            <a href="{{ url('/petugas/ttdsk/create') }}"
                                class="btn btn-primary waves-effect pull-right">TAMBAH</a>
                        </div>
                    </div>
                </div>
                <div class="body">
                    <div class="row">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover dataTable" id="ttdsk-table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NOP</th>
                                        <th>Tahun Pajak</th>
                                        <th>NIK NPWP Pemohon</th>
                                        <th>Nama Pemohon</th>
                                        <th>Alamat Objek</th>
                                        <th>Tanggal Permohonan</th>
                                        <th>Jumlah Nilai PBB</th>
                                        <th width="20">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($master_data as $data)
                                        <tr class="row-data">
                                            <td>{{ $data->id }}</td>
                                            <td>{{ $data->nop }}</td>
                                            <td>{{ $data->thn_pajak }}</td>
                                            <td>{{ $data->nik_npwp_pemohon }}</td>
                                            <td>{{ $data->nama_pemohon }}</td>
                                            <td>{{ $data->alamat_objek }}</td>
                                            <td>{{ $data->tgl_permohonan }}</td>
                                            <td>{{ $data->jumlah_nilai_pajak }}</td>
                                            <td>
                                                @if ($data->nomor_surat == '-' && empty($data->status))
                                                    <a href="javascript:void(0);" title="Edit Pelunasan"
                                                        onclick="detail_surat('{{ $data->id }}')"><i
                                                            class="glyphicon glyphicon-pencil"></i></a>
                                                @elseif ($data->status == 2)
                                                    <a href="javascript:void(0);" title="Info"
                                                        onclick="show_penolak({{ json_encode($data) }})"><i
                                                            class="glyphicon glyphicon-envelope"></i></a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- =========MODAL========= -->
    <!-- Detail Surat -->
    <div class="modal fade" id="modal-detail" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Detail Pelunasan Bertahap</h4>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <img src="{{ asset('images/loader.gif') }}" id="detail-loader"><br>
                    </div>
                    <div id="detail-content">
                        <table class="table table-hover table-striped table-bordered">
                            <tr>
                                <th width="200">NOP PBB</th>
                                <td id="nop"></td>
                            </tr>
                            <tr>
                                <th width="200">Tahun Pajak</th>
                                <td id="thn_pajak"></td>
                            </tr>
                            <tr>
                                <th width="200">Nama Pemohon</th>
                                <td id="nama_pemohon"></td>
                            </tr>
                            <tr>
                                <th width="200">Alamat Objek</th>
                                <td id="alamat_objek"></td>
                            </tr>
                            <tr>
                                <th width="200">Tanggal Permohonan</th>
                                <td id="tgl_permohonan"></td>
                            </tr>
                            <tr>
                                <th width="200">Luas Bumi</th>
                                <td id="luas_bumi"></td>
                            </tr>
                            <tr>
                                <th width="200">Luas Bangunan</th>
                                <td id="luas_bangunan"></td>
                            </tr>
                            <tr>
                                <th width="200">Jumlah Nilai PBB</th>
                                <td id="jumlah_nilai_pajak"></td>
                            </tr>
                            <tr>
                                <th width="200">Kepala Unit Pelayanan Pemungutan Pajak Daerah</th>
                                <td id="ka_unit_nama"></td>
                            </tr>
                            <tr>
                                <th width="200">NIP Kepala Unit Pelayanan Pemungutan Pajak Daerah</th>
                                <td id="ka_unit_nik"></td>
                            </tr>
                            <tr>
                                <th width="200">Kepala Subbidang Tata Usaha</th>
                                <td id="ka_sub_nama"></td>
                            </tr>
                            <tr>
                                <th width="200">NIP Kepala Subbidang Tata Usaha</th>
                                <td id="ka_sub_nik"></td>
                            </tr>
                        </table>
                    </div>
                    <div id="input-content">
                        <table class="table table-hover table-striped table-bordered">
                            <form method="post" action="{{ url('petugas/pelunasan_bertahap/edit') }}"
                                id="nomor-surat-ttdsk" enctype="multipart/form-data">
                                @csrf
                                <input type="text" name="nop_pelunasan" id="nop_pelunasan" hidden>
                                <input type="text" name="id_surat_pelusanan" id="id_surat_pelusanan" hidden>
                                <tr>
                                    <td>Nomor Surat</td>
                                    <td>:</td>
                                    <td><input type="text" class="form-control" name="no_surat" id="no_surat"></td>
                                </tr>

                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger waves-effect" id="tolak-permohonan"
                        onclick="tolak_permohonan($('#nop_pelunasan').val(),$('#id_surat_pelusanan').val())">Tolak</button>
                    <button type="submit" class="btn btn-primary waves-effect">Simpan</button>
                    </form>
                    <button type="button" class="btn btn-danger waves-effect" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-update-penerima" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Penerima</h4>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <!-- <img src="{{ asset('images/loader.gif') }}" id="penerima-loader"><br> -->
                    </div>
                    <div id="penerima-content">
                        <table class="table table-hover table-striped table-bordered" id="penerima-table">
                            <thead>
                                <tr>
                                    <th>Nama Tujuan</th>
                                    <th>Alamatan Tujuan</th>
                                    <th>Nama Penerima</th>
                                    <th>No Telepon Penerima</th>
                                    <th>Status Surat</th>
                                    <th>Add/Edit</th>
                                </tr>
                            </thead>
                            <tbody>



                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>Nama Tujuan</th>
                                    <th>Alamatan Tujuan</th>
                                    <th>Nama Penerima</th>
                                    <th>No Telepon Penerima</th>
                                    <th>Status Surat</th>
                                    <th>Add/Edit</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <!-- <div id="input-content">
                            <table class="table table-hover table-striped table-bordered">
                            <form method="post" action="{{ url('petugas/ttdsk/add_penerima') }}" id="create-ttdsk" enctype="multipart/form-data">
                                <tr>
                                    <td>Nama Penerima</td>
                                    <td>:</td>
                                    <td><input type="text" class="form-control" name="nomor_surat" id="nomor_surat" placeholder="Nama Penerima" required></td>
                                </tr>
                                <tr>
                                    <td>No Telp Penerima</td>
                                    <td>:</td>
                                    <td><input type="text" class="form-control" name="nomor_surat" id="nomor_surat" placeholder="Telp Penerima" required></td>
                                </tr>
                                <tr>
                                    <td colspan="3"><button type="submit" class="btn btn-lg btn-primary waves-effect pull-left">Simpan</button></td>
                                </tr>
                            </form>
                            </table>
                        </div> -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger waves-effect pull-right"
                        data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-form-penerima" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Penerima</h4>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <!-- <img src="{{ asset('images/loader.gif') }}" id="penerima-loader"><br> -->
                    </div>
                    <!-- <div id="penerima-content">
                            <table class="table table-hover table-striped table-bordered" id="penerima-table">
                                <thead>
                                    <tr>
                                        <th>Nama Tujuan</th>
                                        <th>Alamatan Tujuan</th>
                                        <th>Nama Penerima</th>
                                        <th>No Telepon Penerima</th>
                                        <th>Status Surat</th>
                                         <th>Add/Edit</th>
                                    </tr>
                                </thead>
                                <tbody>



                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Nama Tujuan</th>
                                        <th>Alamatan Tujuan</th>
                                        <th>Nama Penerima</th>
                                        <th>No Telepon Penerima</th>
                                        <th>Status Surat</th>
                                        <th>Add/Edit</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div> -->
                    <div id="input-content">
                        <table class="table table-hover table-striped table-bordered">
                            <form method="post" action="{{ url('petugas/ttdsk/add_penerima') }}" id="create-ttdsk"
                                enctype="multipart/form-data">
                                @csrf
                                <tr>
                                    <td>ID Surat</td>
                                    <td>:</td>
                                    <td><input type="text" class="form-control" name="id_surat" id="id_surat"
                                            readonly></td>
                                </tr>
                                <tr>
                                    <td>Nama Kepada</td>
                                    <td>:</td>
                                    <td><input type="text" class="form-control" name="nama_kepada" id="nama_kepada"
                                            disabled></td>
                                </tr>
                                <tr>
                                    <td>Alamat Kepada</td>
                                    <td>:</td>
                                    <td><input type="text" class="form-control" name="alamat_kepada"
                                            id="alamat_kepada" disabled></td>
                                </tr>
                                <tr>
                                    <td>Nama Penerima</td>
                                    <td>:</td>
                                    <td><input type="text" class="form-control" name="nama_penerima"
                                            id="nama_penerima" placeholder="Nama Penerima" required></td>
                                </tr>
                                <tr>
                                    <td>No Telp Penerima</td>
                                    <td>:</td>
                                    <td><input type="text" class="form-control" name="telp_penerima"
                                            id="telp_penerima" maxlength="13" placeholder="Telp Penerima" required></td>
                                </tr>
                                <tr>
                                    <td>Status Surat</td>
                                    <td>:</td>
                                    <td>
                                        <select class="form-control" id="status_surat" name="status_surat">
                                            <option class="form-control" value="1">DITERIMA</option>
                                            <option class="form-control" value="2">DITOLAK</option>
                                            <option class="form-control" value="3">TIDAK DITEMUKAN</option>
                                            <option class="form-control" value="4">BATAL/TIDAK DIKIRIMKAN</option>
                                        </select>
                                    </td>
                                </tr>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary waves-effect">Simpan</button>
                    </form>
                    <button type="button" class="btn btn-danger waves-effect" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail Reject -->
    <div class="modal fade" id="modal-detail-reject" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Detail Reject</h4>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <img src="{{ asset('images/loader.gif') }}" id="detail-reject-loader"><br>
                    </div>
                    <div id="detail-reject-content">
                        <table class="table table-hover table-striped table-bordered" id="detail-reject-table">

                        </table>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link waves-effect pull-right"
                        data-dismiss="modal">CLOSE</button>
                </div>
            </div>
        </div>
    </div>


@endsection

@push('style')
    <!-- Bootstrap Select Css -->
    <link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
    <!-- JQuery DataTable Css -->
    <link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}"
        rel="stylesheet">
    <!-- Bootstrap Material Datetime Picker Css -->
    <link
        href="{{ asset('template/adminbsb') }}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
        rel="stylesheet" />
@endpush

@push('script')
    <!-- Select Plugin Js -->
    <script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
    <!-- Jquery DataTable Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-datatable/jquery.dataTables.js"></script>
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js">
    </script>
    <!-- Moment Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/momentjs/moment.js"></script>
    <!-- Bootstrap Material Datetime Picker Plugin Js -->
    <script
        src="{{ asset('template/adminbsb') }}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js">
    </script>
    <!-- Custom JS -->
    <!-- Validation Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-validation/jquery.validate.js"></script>
    <script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
    <!-- Custom JS -->
    <script type="text/javascript">
        $(function() {
            $('.datepicker').bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                clearButton: true,
                weekStart: 1,
                time: false,
                lang: 'id-ID'
            });

            $('#ttdsk-table').DataTable({
                dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
                // responsive: true,
                order: [],
                "language": {
                    "lengthMenu": "_MENU_ data per halaman",
                    "zeroRecords": "Tidak ada data",
                    "info": "Halaman ke _PAGE_ dari _PAGES_",
                    "infoEmpty": "Tidak ada data",
                    "search": "Pencarian:",
                    "paginate": {
                        "previous": "Sebelumnya",
                        "next": "Selanjutnya",
                    },
                },
            });

        });

        function tolak_permohonan(nop, idsurat) {
            $('#modal-detail').modal('hide');
            swal({
                title: "Konfirmasi",
                text: "Tolak permohonan ?",
                type: "input",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                closeOnConfirm: false,
                confirmButtonText: "Ya",
                cancelButtonText: "Batal",
                showLoaderOnConfirm: true,
                inputPlaceholder: "Alasan ditolak?"
            }, function(inputValue) {
                if (inputValue === false) return false;
                if (inputValue === "") {
                    swal.showInputError("Masukkan alasan penolakan");
                    return false
                }
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: idsurat,
                        nop: nop,
                        alasan: inputValue
                    },
                    url: "{{ url('petugas/pelunasan_bertahap/tolak') }}",
                    success: function(data) {
                        if (data.status) {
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
        }

        function show_penolak(data) {
            $('#modal-detail-reject').modal('show');
            $('#detail-reject-loader').show();
                var content_table = "<thead>" +
                                '<tr> <th class="text-center">Alasan</th> <th>'+ data.alasan+'</th></tr>'+
                                '<tr> <th class="text-center">Tgl Pemroses</th> <th>'+ data.tgl_pemroses+'</th></tr>'+
                                '<tr> <th class="text-center">NIP Pemroses</th> <th>'+ data.nip_pemroses+'</th></tr></thead>';
            $("#detail-reject-table").html(content_table);
            $('#modal-detail-reject').modal('show');
            $('#detail-reject-loader').hide();
        }

        function detail_surat(id) {
            $('#modal-detail').modal('show');
            $('#detail-loader').show();
            $('#detail-content').hide();
            // clean up previous data
            $('#nop').html('');
            $('#thn_pajak').html('');
            $('#nama_pemohon').html('');
            $('#alamat_objek').html('');
            $('#tgl_permohonan').html('');
            $('#luas_bumi').html('');
            $('#luas_bangunan').html('');
            $('#jumlah_nilai_pajak').html('');
            $('#status_permohonan').html('');


            $.ajax({
                type: "GET",
                dataType: 'json',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                url: "{{ url('petugas/pelunasan_bertahap/details') }}",
                success: function(data) {
                    console.log(data);
                    if (data.error == "ka_unit not found") {
                        alert(
                            "Maaf Kepala Unit anda belum tersedia, silahkan hubungi Help Desk untuk info lebih lanjut."
                            );
                        $('#modal-detail').modal('hide');
                        $('#detail-content').hide();
                        $('#detail-loader').hide();
                    } else if (data.error == "ka_sub not found") {
                        alert(
                            "Maaf Kepala Sub Bidang Tata Usaha anda belum tersedia, silahkan hubungi Help Desk untuk info lebih lanjut."
                            );
                        $('#modal-detail').modal('hide');
                        $('#detail-content').hide();
                        $('#detail-loader').hide();
                    }
                    // I
                    $('#id_surat_pelusanan').val(data.id_surat);
                    $('#nop').html(data.nop);
                    $('#thn_pajak').html(data.thn_pajak);
                    $('#nama_pemohon').html(data.nama_pemohon);
                    $('#alamat_objek').html(data.alamat_objek);
                    $('#tgl_permohonan').html(data.tgl_permohonan);
                    $('#luas_bangunan').html(data.luas_bumi);
                    $('#luas_bumi').html(data.luas_bangunan);
                    $('#jumlah_nilai_pajak').html(data.jumlah_nilai_pajak);
                    $('#status_permohonan').html(data.status_permohonan);
                    $('#nop_pelunasan').val(data.nop);
                    $('#ka_unit_nik').html(data.ka_unit_nik);
                    $('#ka_unit_nama').html(data.ka_unit_nama);
                    $('#ka_sub_nik').html(data.ka_sub_nik);
                    $('#ka_sub_nama').html(data.ka_sub_nama);

                    $('#detail-content').show();
                    $('#detail-loader').hide();
                },
                error: function(data) {
                    console.log(data);
                    alert("error");
                }
            });
        }

        function detail_rejector(id) {
            $('#modal-detail-reject').modal('show');
            $('#detail-reject-loader').show();
            $('#detail-reject-content').hide();
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                url: "{{ url('petugas/ttdsk/detail_rejector') }}",
                success: function(data) {

                    console.log(data);

                    var tr_str = '';
                    $.each(data, function(i, v) {
                        tr_str += "<tr>" +
                            "<td align='left'>" + v.nama_rejector + "</td>" +
                            "<td align='left'>" + v.keterangan_reject + "</td>" +
                            "<td align='center'>" + v.tgl_reject + "</td>" +
                            "</tr>";
                    });
                    $("#detail-reject-table tbody").html(tr_str);
                    $('#detail-reject-content').show();
                    $('#detail-reject-loader').hide();
                },
                error: function(data) {
                    console.log(data);
                    $('#detail-reject-loader').hide();
                }
            });
        }

        function hapus_surat(id) {
            swal({
                title: "Hapus Surat!",
                text: "Surat yang ini mau dihapus?",
                type: "warning",
                showCancelButton: true,
                closeOnConfirm: false,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Ya",
                cancelButtonText: "Batal",
                showLoaderOnConfirm: true,
            }, function() {
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id
                    },
                    url: "{{ url('petugas/ttdsk/hapus_surat') }}",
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
        }

        function paraf_surat(id) {
            swal({
                title: "Paraf Surat!",
                text: "Surat yang ini mau diparaf?",
                type: "warning",
                showCancelButton: true,
                closeOnConfirm: false,
                confirmButtonText: "Ya",
                cancelButtonText: "Batal",
                showLoaderOnConfirm: true,
            }, function() {
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id
                    },
                    url: "{{ url('petugas/ttdsk/paraf_surat') }}",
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
        }

        function reject_surat(id) {
            swal({
                title: "Tolak Surat!",
                text: "Surat ini mau ditolak?",
                type: "input",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                closeOnConfirm: false,
                confirmButtonText: "Ya",
                cancelButtonText: "Batal",
                showLoaderOnConfirm: true,
                inputPlaceholder: "Alasan ditolak?"
            }, function(inputValue) {
                if (inputValue === false) return false;
                if (inputValue === "") {
                    swal.showInputError("Alasan ditolaknya kenapa?");
                    return false
                }
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id,
                        keterangan: inputValue
                    },
                    url: "{{ url('petugas/ttdsk/reject_surat') }}",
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
        }

        function reject_ttde_surat(id) {
            swal({
                title: "Tolak Surat!",
                text: "Surat ini mau ditolak?",
                type: "input",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                closeOnConfirm: false,
                confirmButtonText: "Ya",
                cancelButtonText: "Batal",
                showLoaderOnConfirm: true,
                inputPlaceholder: "Alasan ditolak?"
            }, function(inputValue) {
                if (inputValue === false) return false;
                if (inputValue === "") {
                    swal.showInputError("Alasan ditolaknya kenapa?");
                    return false
                }
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id,
                        keterangan: inputValue
                    },
                    url: "{{ url('petugas/ttdsk/reject_ttde_surat') }}",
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
        }

        function ttde_surat(id) {
            swal({
                title: "Tanda Tangani Surat!",
                text: "Masukkan Passphrase TTE Anda.",
                type: "input",
                inputType: "password",
                showCancelButton: true,
                closeOnConfirm: false,
                confirmButtonText: "Submit!",
                showLoaderOnConfirm: true,
                inputPlaceholder: "Passphrase"
            }, function(inputValue) {
                if (inputValue === false) return false;
                if (inputValue === "") {
                    swal.showInputError("Isi dong Passphrase-nya!");
                    return false
                }
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id,
                        passphrase: inputValue
                    },
                    url: "{{ url('petugas/ttdsk/ttde_surat') }}",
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
                        swal.showInputError("Koneksi Gagal! Silahkan coba lagi.");
                        return false
                    }
                });
            });
        }

        function open_modal_update_penerima_surat(id) {
            $('#modal-update-penerima').modal('show');
            // $('#penerima-loader').show();
            $('#detail-loader').show();

            $('#penerima-table').DataTable({
                paging: false,
                searching: false,
                "processing": true,
                "serverSide": true,
                dataType: "json",
                "ajax": {
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id
                    },
                    url: "{{ url('petugas/ttdsk/detail_penerima') }}",
                    type: "POST",

                    order: [
                        [1, 'asc']
                    ],
                },
                aoColumns: [{
                        "mData": "nama_kepada"
                    },
                    {
                        "mData": "alamat_kepada"
                    },
                    {
                        "mData": "nama_penerima"
                    },
                    {
                        "mData": "no_telp_penerima"
                    },
                    {
                        "mData": "status"
                    },
                    {
                        "mData": null,
                        "bSortable": false,
                        "mRender": function(o) {
                            return `<a href="javascript:void(0);" title="Update Penerima Surat" onclick="open_modal_form_penerima_surat(${o.id},'${o.nama_kepada}','${o.alamat_kepada}')"><i class="glyphicon glyphicon-plus"></i></a>`;
                        }

                    }
                ],

            });
        }

        function open_modal_form_penerima_surat(id, nama, alamat) {
            $('#modal-update-penerima').modal('hide');
            $('#modal-form-penerima').modal('show');
            $('#id_surat').val(id);
            $('#nama_kepada').val(nama);
            $('#alamat_kepada').val(alamat);

        }

        function updateButtonTTD(enable) {
            $('#ttd-btn').prop("disabled", enable);
            $('#reject-btn').prop("disabled", enable);
        }

        function updateCheckbox() {
            $('input[type="checkbox"][id^="dt-row-"]:not(:disabled):not(:checked)').each(function() {
                updateButtonTTD(true)
            });
            $('input[type="checkbox"][id^="dt-row-"]:not(:disabled):checked').each(function() {
                updateButtonTTD(false)
            });
        }

        var oTable = $('#ttdsk-table').dataTable({
            stateSave: true
        });

        var allPages = oTable.fnGetNodes();

        $.fn.dataTable.ext.errMode = 'none';

        $('#select-all').on('click', function() {
            if ($(this).hasClass('allChecked')) {
                $('input[type="checkbox"]:not(:disabled)', allPages).prop('checked', false);
            } else {
                $('input[type="checkbox"]:not(:disabled)', allPages).prop('checked', true);
            }
            $(this).toggleClass('allChecked');
            updateCheckbox()
        });

        $("form button[type=submit]").click(function() {
            $("button[type=submit]", $(this).parents("form")).removeAttr("clicked");
            $(this).attr("clicked", "true");
        });

        $('#ttdsk-table tbody').on('change', 'input[type="checkbox"]', function() {
            updateCheckbox()
        });

        $('#ttdsk-button').on('submit', function(e) {
            var button = $("button[type=submit][clicked=true]").attr("id");
            var data = []
            $('input[type="checkbox"][id^="dt-row-"]:not(:disabled)', allPages).each(function() {
                if (this.checked) {
                    data.push(this.id.replace('disabled', '').replace('dt-row-', ''))
                }
            });
            if (button === 'ttd-btn') {
                swal({
                    title: "Tanda Tangani Surat!",
                    text: "Masukkan Passphrase TTE Anda.",
                    type: "input",
                    inputType: "password",
                    showCancelButton: true,
                    closeOnConfirm: false,
                    confirmButtonText: "Submit!",
                    showLoaderOnConfirm: true,
                    inputPlaceholder: "Passphrase"
                }, function(inputValue) {
                    if (inputValue === false) return false;
                    if (inputValue === "") {
                        swal.showInputError("Isi dong Passphrase-nya!");
                        return false
                    }
                    $.ajax({
                        type: "POST",
                        dataType: "json",
                        data: {
                            _token: '{{ csrf_token() }}',
                            data: data,
                            passphrase: inputValue
                        },
                        url: "{{ url('petugas/ttdsk/ttde_surat_bulk') }}",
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
                            swal.showInputError("Koneksi Gagal! Silahkan coba lagi.");
                            return false
                        }
                    });
                });
            } else {
                swal({
                    title: "Tolak Surat!",
                    text: "Surat ini mau ditolak?",
                    type: "input",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    closeOnConfirm: false,
                    confirmButtonText: "Ya",
                    cancelButtonText: "Batal",
                    showLoaderOnConfirm: true,
                    inputPlaceholder: "Alasan ditolak?"
                }, function(inputValue) {
                    if (inputValue === false) return false;
                    if (inputValue === "") {
                        swal.showInputError("Alasan ditolaknya kenapa?");
                        return false
                    }
                    $.ajax({
                        type: "POST",
                        dataType: "json",
                        data: {
                            _token: '{{ csrf_token() }}',
                            data: data,
                            keterangan: inputValue
                        },
                        url: "{{ url('petugas/ttdsk/reject_ttde_surat_bulk') }}",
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
            }
            e.preventDefault();
        });
    </script>
@endpush
