@extends('layouts.homebsbpetugas')
@section('title', 'Tanda Tangan Digital Surat Keluar')

@section('content')
    @include('common.status')
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <div class="row clearfix">
                        <div class="col-xs-12 col-sm-6">
                            <h2>Daftar Surat Keluar</h2>
                        </div>
                        <div class="col-xs-12 col-sm-6 align-right">
                            <a href="{{ url('/petugas/ttdsk/create') }}"
                                class="btn btn-primary waves-effect pull-right">TAMBAH</a>
                        </div>
                    </div>
                </div>
                <div class="body">
                    <div class="col-md-12 m-b-5">
                        <h4>Filter Berdasarkan</h4>
                        <hr>
                    </div>

                    <div class="row">


                        <div class="col-md-3 m-b-0">
                            <label class="form-label">Kategori Surat</label>
                            <div class="input-group">
                                {{ Form::select('kategori_surat_id', [null => '-- Pilih Kategori Surat --'] + kategorisurat(), $preload['kategori_surat_id'], ['class' => 'form-control show-tick', 'id' => 'kategori_surat_id']) }}
                            </div>
                        </div>
                        <div class="col-md-3 m-b-0">
                            <label class="form-label">Tanggal Surat</label>
                            <div class="form-group">
                                <div class="form-line">
                                    <input type="text" class="datepicker form-control" name="tgl_surat"
                                        id="tgl_surat" placeholder="Tanggal Surat"
                                        value="{{ $preload['tgl_surat'] }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 m-b-0">
                            <label class="form-label">Tipe Penerima Surat</label>
                            <div class="input-group">
                                {{ Form::select('tipe_penerima_id', [null => '-- Pilih Tipe Penerima Surat --'] + tipepenerimasurat(), $preload['tipe_penerima_id'], ['class' => 'form-control show-tick', 'id' => 'tipe_penerima_id']) }}
                            </div>
                        </div>
                        <div class="col-md-3 m-b-0">
                            <label class="form-label">Status</label>
                            <div class="input-group">
                                {{ Form::select('status_surat_id', [null => '-- Pilih Status Surat --'] + statussurat(), $preload['status_surat_id'], ['class' => 'form-control show-tick', 'id' => 'status_surat_id']) }}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="col-md-3 m-b-0">
                                    <label class="form-label">Status Valid</label>
                                    <div class="input-group">
                                        {{ Form::select('valid_surat_id', [null => '-- Pilih Status Valid Surat --'] + statusvalidsurat(), $preload['valid_surat_id'], ['class' => 'form-control show-tick', 'id' => 'valid_surat_id']) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-warning alert-dismissible collapse alert-filter" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            <span class="error-filter-text"></span>
                        </div>
                        <div class="col-md-12">
                            <button type="button" class="btn btn-primary waves-effect pull-right submit-filter">Submit
                                Filter</button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover dataTable" id="ttdsk-table">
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
                                        <th>Kategori</th>
                                        <th>Tanggal Surat</th>
                                        <th>Pembuat Surat</th>
                                        <th>Tipe Penerima</th>
                                        <th>Nomor Surat</th>
                                        <th>Perihal</th>
                                        <th>Status Surat</th>
                                        <th>Kevalidan Surat</th>
                                        <th width="80">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="row clearfix">
                            <div class="col-xs-12">
                                <form id="ttdsk-button" style="margin-top: 15px">
                                    <button type="submit" id="ttd-btn"
                                        class="btn btn-lg btn-primary waves-effect pull-right" style="margin-right: 10px"
                                        disabled>Tanda Tangani Surat</button>
                                    <button type="submit" id="reject-btn"
                                        class="btn btn-lg btn-primary waves-effect pull-right" style="margin-right: 10px"
                                        disabled>Reject Surat</button>
                                </form>
                            </div>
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
                    <h4 class="modal-title">Detail Surat Keluar Edited</h4>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <img src="{{ asset('images/loader.gif') }}" id="detail-loader"><br>
                    </div>
                    <div id="detail-content">
                        <table class="table table-hover table-striped table-bordered">
                            <tr>
                                <th>Tanggal Rekam</th>
                                <td id="detail-tgl_rekam"></td>
                            </tr>
                            <tr>
                                <th>NIP Pembuat</th>
                                <td id="detail-nip_pembuat_surat"></td>
                            </tr>
                            <tr>
                                <th>Kategori Surat</th>
                                <td id="detail-kategori_surat"></td>
                            </tr>
                            <tr>
                                <th>Nomor Surat</th>
                                <td id="detail-nomor_surat"></td>
                            </tr>
                            <tr>
                                <th>Tanggal Surat</th>
                                <td id="detail-tgl_surat"></td>
                            </tr>
                            <tr>
                                <th>Perihal</th>
                                <td id="detail-perihal_surat"></td>
                            </tr>
                            <tr>
                                <th>Tipe Penerima</th>
                                <td id="detail-tipe_penerima"></td>
                            </tr>
                            <tr>
                                <th>File Dokumen</th>
                                <td id="detail-nama_file"></td>
                            </tr>
                            <tr>
                                <th>Jenis Pajak</th>
                                <td id="detail-jenis_pajak"></td>
                            </tr>
                            <tr>
                                <th>NOPD</th>
                                <td id="detail-nopd"></td>
                            </tr>
                            <tr>
                                <th>NPWPD</th>
                                <td id="detail-npwpd"></td>
                            </tr>
                            <tr>
                                <th>Nomor Ketetapan</th>
                                <td id="detail-nomor_ketetapan"></td>
                            </tr>
                            <tr>
                                <th>Nilai Ketetapan</th>
                                <td id="detail-nilai_ketetapan"></td>
                            </tr>
                            <tr>
                                <th>Pesan Reject</th>
                                <td id="detail-rejector"></td>
                            </tr>
                            <tr>
                                <th>Keterangan</th>
                                <td id="detail-keterangan"></td>
                            </tr>
                        </table>
                        <h5>Penerima Surat</h5>
                        <table id="detail-penerima" class="table table-bordered table-hover table-striped"></table>
                        <h5>Pemaraf Serta</h5>
                        <table id="detail-pemaraf" class="table table-bordered table-hover table-striped"></table>
                        <h5>Penandatangan</h5>
                        <table>
                            <tr>
                                <th>NIP</th>
                                <td id="detail-nip_ttde"></td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td id="detail-nama_ttde"></td>
                            </tr>
                            <tr>
                                <th>Jabatan</th>
                                <td id="detail-jabatan_ttde"></td>
                            </tr>
                            <tr>
                                <th>Posisi Tanda Tangan Elektronik</th>
                                <td id="detail-posisi-ttd"></td>
                            </tr>
                            <tr>
                                <th>Status Surat</th>
                                <td id="detail-status_surat"></td>
                            </tr>
                            <tr>
                                <th>Status Valid Surat</th>
                                <td id="detail-status_valid_surat"></td>
                            </tr>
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
                    <button type="button" class="btn btn-link waves-effect pull-right"
                        data-dismiss="modal">CLOSE</button>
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
                                            readonly>
                                    </td>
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
                                <tr>
                                    <td colspan="3"><button type="submit"
                                            class="btn btn-lg btn-primary waves-effect pull-left">Simpan</button></td>
                                </tr>
                            </form>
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
                            <thead>
                                <tr>
                                    <th class="text-center">Nama Rejector</th>
                                    <th class="text-center">Keterangan Reject</th>
                                    <th class="text-center">Tanggal Reject</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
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
        var ttdsk_table;
        var user_active = {
            nik : "{{ $user->nik }}",
            username : "{{ $user->username }}"
        };

        $(function() {
            $('.datepicker').bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                clearButton: true,
                weekStart: 1,
                time: false,
                lang: 'id-ID'
            });

            // $('#ttdsk-table').DataTable({
            //     dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
            //     responsive: true,
            //     order: [],
            //     "language": {
            //         "lengthMenu": "_MENU_ data per halaman",
            //         "zeroRecords": "Tidak ada data",
            //         "info": "Halaman ke _PAGE_ dari _PAGES_",
            //         "infoEmpty": "Tidak ada data",
            //         "search": "Pencarian:",
            //         "paginate": {
            //             "previous": "Sebelumnya",
            //             "next": "Selanjutnya",
            //         },
            //     },
            //     "aoColumnDefs": [{
            //             "bSortable": false,
            //             "aTargets": [0]
            //         },
            //         {
            //             "bSearchable": false,
            //             "aTargets": [0]
            //         }
            //     ]
            // });

            ttdsk_table = $('#ttdsk-table').DataTable({
                dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
                responsive: true,
                serverSide: true,
                processing: true,
                destroy: true,
                columnDefs: [{
                        "searchable": false,
                        "orderable": false,
                        "targets": 0
                    },
                    {
                        className: "text-center",
                        targets: 6
                    },
                    {
                        className: "text-center",
                        targets: 5
                    },
                    {
                        className: "text-center",
                        targets: 2
                    }
                ],
                ajax: {
                    url: "{{ url('petugas/ttdsk/data') }}",
                    dataType: "json",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}"
                    }
                },
                "language": {
                    "lengthMenu": "Menampilkan _MENU_ Per Halaman",
                    "zeroRecords": "Tidak ada data",
                    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                    "infoEmpty": "Tidak ada data",
                    "search": "Pencarian:",
                    "paginate": {
                        "previous": "Halaman Sebelumnya",
                        "next": "Halaman Selanjutnya",
                    },
                    "processing": '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>'

                },
                columns: [{
                        data: "nip_ttde",
                        searchable: false,
                        orderable: false,
                        render: function(data, type, row, meta) {
                            if (data == user_active.nik && row['status_surat_id'] == '3') {
                                return '<div class="checkbox"><input type="checkbox" name="id[]" id="dt-row-'+row['m_surat_id']+'" class="editor-active filled-in chk-col-blue"><label for="dt-row-'+row['m_surat_id']+'"></label></div>';
                            }else {
                                return '<div class="checkbox"><label><input type="checkbox" name="id[]" id="dt-row-disabled'+row['m_surat_id']+'" class="editor-active filled-in chk-col-blue" disabled><label></label></label></div>'
                            }
                        }
                    },
                    {
                        data: "kategori",
                        render: function(data, type, row, meta) {
                            return data.keterangan_kategori;
                        }
                    },
                    {
                        data: "tgl_surat",
                        render: function(data, type, row, meta) {
                            return '<span class="font-bold font-13">' + moment(data).format('DD-MM-Y') +
                                '</span>';
                        }
                    },
                    {
                        data: "pembuat_surat",
                        render: function(data, type, row, meta) {
                            return data != null ? data.nama+' ('+data.username+')' : '-';
                        }
                    },
                    {
                        data: "tipe_penerima",
                        render: function(data, type, row, meta) {
                            return data != null ? data.keterangan_penerima : '-';
                        }
                    },
                    {
                        data: "nomor_surat"
                    },
                    {
                        data: "perihal_surat"
                    },
                    {
                        data: "status_surat",
                        render: function(data, type, row, meta) {
                            return data != null ? data.nama_status : '-';
                        }
                    },
                    {
                        data: "is_not_valid",
                        render: function(data, type, row, meta) {
                            return data == '0' ? 'Valid' : 'Tidak Valid';
                        }
                    },
                    {
                        data: "action",
                        searchable: false,
                        orderable: false,
                    }
                ]
            });

            $('.submit-filter').click(function() {
                console.log('filter ttdsk');

                var kategori_surat_id = $('#kategori_surat_id').val();
                var tgl_surat = $('#tgl_surat').val();
                var tipe_penerima_id = $('#tipe_penerima_id').val();
                var status_surat_id = $('#status_surat_id').val();
                var valid_surat_id = $('#valid_surat_id').val();

                if (!$('#kategori_surat_id').val() && !$('#tgl_surat').val() && !$('#tipe_penerima_id').val() && !$('#status_surat_id').val() && !$('#valid_surat_id').val()) {
                    console.log('show alert');
                    $('.error-filter-text').text('Harap isi salah satu filter, sebelum melakukan submit');
                    $('.alert-filter').removeClass('collapse');
                    return;
                }

                ttdsk_table.destroy();
                ttdsk_table = $('#ttdsk-table').DataTable({
                    dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
                    responsive: true,
                    serverSide: true,
                    processing: true,
                    destroy: true,
                    columnDefs: [{
                            searchable: false,
                            orderable: false,
                            targets: 0
                        },
                        {
                            className: "text-center",
                            targets: 6
                        },
                        {
                            className: "text-center",
                            targets: 5
                        },
                        {
                            className: "text-center",
                            targets: 2
                        }
                    ],
                    ajax: {
                        url: "{{ url('petugas/ttdsk/data') }}",
                        dataType: "json",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            kategori_surat_id : $('#kategori_surat_id').val(),
                            tgl_surat : $('#tgl_surat').val(),
                            tipe_penerima_id : $('#tipe_penerima_id').val(),
                            status_surat_id : $('#status_surat_id').val(),
                            valid_surat_id : $('#valid_surat_id').val()
                        }
                    },
                    "language": {
                        "lengthMenu": "Menampilkan _MENU_ Per Halaman",
                        "zeroRecords": "Tidak ada data",
                        "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                        "infoEmpty": "Tidak ada data",
                        "search": "Pencarian:",
                        "paginate": {
                            "previous": "Halaman Sebelumnya",
                            "next": "Halaman Selanjutnya",
                        },
                        "processing": '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>'

                    },
                    columns: [{
                            data: "nip_ttde",
                            searchable: false,
                            orderable: false,
                            render: function(data, type, row, meta) {
                                console.log(data);
                                console.log(user_active.nik);
                                if (data == user_active.nik && row['status_surat_id'] == '3') {
                                    return '<div class="checkbox"><input type="checkbox" name="id[]" id="dt-row-'+row['m_surat_id']+'" class="editor-active filled-in chk-col-blue"><label for="dt-row-'+row['m_surat_id']+'"></label></div>';
                                }else {
                                    return '<div class="checkbox"><label><input type="checkbox" name="id[]" id="dt-row-disabled'+row['m_surat_id']+'" class="editor-active filled-in chk-col-blue" disabled><label></label></label></div>'
                                }
                            }
                        },
                        {
                            data: "kategori",
                            render: function(data, type, row, meta) {
                                return data.keterangan_kategori;
                            }
                        },
                        {
                            data: "tgl_surat",
                            render: function(data, type, row, meta) {
                                return '<span class="font-bold font-13">' + moment(data).format('DD-MM-Y') +
                                    '</span>';
                            }
                        },
                        {
                            data: "pembuat_surat",
                            render: function(data, type, row, meta) {
                                return data != null ? data.nama+' ('+data.username+')' : '-';
                            }
                        },
                        {
                            data: "tipe_penerima",
                            render: function(data, type, row, meta) {
                                return data != null ? data.keterangan_penerima : '-';
                            }
                        },
                        {
                            data: "nomor_surat"
                        },
                        {
                            data: "perihal_surat"
                        },
                        {
                            data: "status_surat",
                            render: function(data, type, row, meta) {
                                return data != null ? data.nama_status : '-';
                            }
                        },
                        {
                            data: "is_not_valid",
                            render: function(data, type, row, meta) {
                                return data == '0' ? 'Valid' : 'Tidak Valid';
                            }
                        },
                        {
                            data: "action",
                            searchable: false,
                            orderable: false,
                        }
                    ]
                });
            });
        })

        function detail_surat(id) {
            $('#modal-detail').modal('show');
            $('#detail-loader').show();
            $('#detail-content').hide();
            //$('#detail-content').empty();
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                url: "{{ url('petugas/ttdsk/detail') }}",
                success: function(data) {
                    console.log(data);
                    if (data.status_surat_id == "2" || (parseInt(data.m_surat_id_reject) == data.m_surat_id)) {
                        $('#detail-rejector').html(
                            '<a href="javascript:void(0);"  class="btn btn-danger btn-xs" ' +
                            'title="Detail Rejector" onclick="detail_rejector(' + data.m_surat_id + ')">' +
                            'Detail Rejector</a>');
                    } else {
                        $('#detail-rejector').html('');
                    }



                    $('#detail-tgl_rekam').html(data.tgl_rekam);
                    $('#detail-nip_pembuat_surat').html(data.nip_pembuat_surat);
                    $('#detail-kategori_surat').html(data.kategori_surat);
                    $('#detail-tgl_surat').html(data.tgl_surat);
                    $('#detail-nomor_surat').html(data.nomor_surat);
                    $('#detail-perihal_surat').html(data.perihal_surat);
                    $('#detail-tipe_penerima').html(data.penerima_tipe);
                    $('#detail-nama_file').html(data.file_surat);
                    $('#detail-jenis_pajak').html(data.jenis_pajak);
                    $('#detail-nopd').html(data.nopd);
                    $('#detail-npwpd').html(data.npwpd);
                    $('#detail-nomor_ketetapan').html(data.nomor_ketetapan);
                    $('#detail-nilai_ketetapan').html(data.nilai_ketetapan);
                    $('#detail-keterangan').html(data.keterangan);
                    $('#detail-penerima').html(data.penerima);
                    $('#detail-pemaraf').html(data.pemaraf);
                    $('#detail-nip_ttde').html(data.nip_ttde);
                    $('#detail-nama_ttde').html(data.nama_ttde);
                    $('#detail-jabatan_ttde').html(data.jabatan_ttde);
                    $('#detail-status_surat').html(data.status_surat);
                    $('#detail-status_valid_surat').html(data.status_valid);
                    $('#detail-content').show();
                    $('#detail-loader').hide();
                },
                error: function(data) {
                    console.log(data);
                    $('#detail-loader').hide();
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
                    error: function(error) {
                        if (error.responseJSON.message == null) {
                            swal('Gagal TTE!', 'Terjadi kesalahan saat melakukan prosess', 'error');
                        } else {
                            let {
                                responseJSON: {
                                    message
                                }
                            } = error;
                            if (message.includes('not supported')) {
                                message = "Versi pdf tidak didukung, gunakan versi pdf 1.5!";
                            }
                            swal('Gagal TTE!', message, 'error');
                        }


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
                    //    {"data": "alamat_kepada"},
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

        // var oTable = $('#ttdsk-table').dataTable({
        //     // stateSave: true,
        //     "aoColumnDefs": [{
        //             "bSortable": false,
        //             "aTargets": [0]
        //         },
        //         {
        //             "bSearchable": false,
        //             "aTargets": [0]
        //         }
        //     ],
        //     "order": [
        //         [2, 'desc']
        //     ]
        // });

        // var allPages = oTable.fnGetNodes();

        // $.fn.dataTable.ext.errMode = 'none';

        // $('#select-all').on('click', function() {
        //     if ($(this).hasClass('allChecked')) {
        //         $('input[type="checkbox"]:not(:disabled)', allPages).prop('checked', false);
        //     } else {
        //         $('input[type="checkbox"]:not(:disabled)', allPages).prop('checked', true);
        //     }
        //     $(this).toggleClass('allChecked');
        //     updateCheckbox()
        // });

        $('#select-all').click(function(e){
            var table= $(e.target).closest('table');
            $('td input:checkbox',table).prop('checked',this.checked);
            updateCheckbox()
        });

        $("form button[type=submit]").click(function() {
            $("button[type=submit]", $(this).parents("form")).removeAttr("clicked");
            $(this).attr("clicked", "true");
        });

        $('#ttdsk-table tbody').on('change', 'input[type="checkbox"]', function() {
            console.log('here');
            updateCheckbox()
        });

        $('#ttdsk-button').on('submit', function(e) {
            var button = $("button[type=submit][clicked=true]").attr("id");
            var data = []
            $('input[type="checkbox"][id^="dt-row-"]:not(:disabled)').each(function() {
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
