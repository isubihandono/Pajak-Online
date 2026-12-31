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
                            <h2>Tambah Surat Keluar</h2>
                        </div>
                        <div class="col-xs-12 col-sm-6 align-right">
                            <a href="{{ url('/petugas/ttdsk') }}" class="btn btn-primary waves-effect pull-right">Kembali</a>
                        </div>
                    </div>
                </div>
                <div class="body">
                    @include('common.errors')
                    <form method="post" action="{{ url('petugas/ttdsk/add') }}" id="create-ttdsk"
                        enctype="multipart/form-data">
                        @csrf
                        <label class="form-label">Nomor Surat <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="nomor_surat" id="nomor_surat"
                                    placeholder="Nomor Surat" required>
                            </div>
                        </div>
                        <label class="form-label">Tanggal Surat <span class="col-red">*</span></label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" class="datepicker form-control" name="tgl_surat" id="tgl_surat"
                                    placeholder="Tanggal Surat" required>
                            </div>
                        </div>
                        <label class="form-label">Kategori Penerima Surat <span class="col-red">*</span></label>
                        <div class="input-group">
                            <select class="form-control" id="kategori_penerima" name="kategori_penerima">
                                <option class="form-control" value="Wajib Pajak">Pilih WP atau Non WP</option>
                                <option class="form-control" value="1">Wajib Pajak</option>
                                <option class="form-control" value="2">NON Wajib Pajak</option>
                            </select>
                        </div>

                        <div id="jp" style="display:none">
                            <label class="form-label">Jenis Pajak<span class="col-red">*</span></label>
                            <div class="input-group">
                                {{ Form::select('jenis_pajak_id', [null => '-- Pilih Jenis Pajak --'] + jenispajak(), null, ['class' => 'form-control show-tick', 'id' => 'jenis_pajak_id', 'onchange' => 'get_nopd();']) }}
                            </div>
                        </div>
                        <div id="ks" style="display:none">
                            <label class="form-label">Kategori Surat <span class="col-red">*</span></label>
                            <div class="input-group" id>
                                {{ Form::select('kategori_surat_wp', [null => '-- Pilih Kategori Surat --'] + kategorisurat(), null, ['class' => 'form-control show-tick', 'id' => 'kategori_surat_id', 'required' => 'required']) }}
                            </div>
                        </div>
                        <div id="ksn" style="display:none">
                            <label class="form-label">Kategori Surat <span class="col-red">*</span></label>
                            <div class="input-group" id>
                                {{ Form::select('kategori_surat', [null => '-- Pilih Kategori Surat --'] + kategorisurat_wp(), null, ['class' => 'form-control show-tick', 'id' => 'kategori_surat_id', 'required' => 'required']) }}
                            </div>
                        </div>
                        <div id="selain-wp">
                            <div class="row">
                                <div class="col-xs-6">
                                    <label class="form-label">Penerima Surat <span
                                            class="col-red">*</span></label>
                                </div>
                                <div class="col-xs-6">
                                    <button type="button" class="btn btn-primary waves-effect pull-right"
                                        onclick="add_penerima();">Tambah Penerima</button>
                                </div>
                            </div>
                            <table class="table table-striped table-bordered table-hover" id="table-penerima">
                                <thead>
                                    <tr>
                                        <th>Nama Penerima</th>
                                        <th>Alamat Penerima</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="tr-empty text-center">
                                        <td colspan="3"><i>Tidak ada data</i></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <label class="form-label">Perihal <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="perihal_surat" id="perihal_surat"
                                    id="perihal_surat" placeholder="Perihal Surat" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-6">
                                <label class="form-label">Pemaraf Serta <span class="col-red">*</span></label>
                            </div>
                            <div class="col-xs-6">
                                <button type="button" class="btn btn-primary waves-effect pull-right"
                                    onclick="add_pemaraf();">Tambah Pemaraf</button>
                            </div>
                        </div>
                        <table class="table table-striped table-bordered table-hover" id="table-pemaraf">
                            <thead>
                                <tr>
                                    <th>Username Pemaraf Serta</th>
                                    <th>Nama Pemaraf Serta</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="tr-empty text-center">
                                    <td colspan="3"><i>Tidak ada data</i></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="col-md-6">
                            <label class="form-label">KA Unit <span class="col-red">*</span></label>
                            <div class="input-group">
                                <?php $ka = listpetugas(Auth::User()->kantorid); ?>
                                <select class="form-control show-tick" id="ka_unit" data-live-search="true" name="ka_unit"
                                    id="ka_unit" required="required">
                                    <option value="" selected="selected" style="margin-left: 30px;">-- Pilih KA Unit --
                                    </option>
                                    @foreach ($ka as $nip => $nama_w_role)
                                        <option value="{{ $nip }}" style="margin-left: 30px;">{{ $nama_w_role }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Posisi Halaman Tanda Tangan Elektronik<span
                                    class="col-red">*</span></label>
                            <div class="input-group">
                                <div class="form-line">
                                    <input class="form-control" type="number" id="posisi_ttd" name="posisi_ttd" value="1"
                                        min="1" step="1">
                                </div>
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-xs-12 m-b-0">
                                <div style="width: 100px; float: left; margin-right: 15px;">
                                    <img src="{{ asset('images/no-image.jpg') }}" class="img-responsive thumbnail"
                                        id="thumb_surat" style="width: 100px; cursor: pointer;" onclick="upload_dokumen();">
                                    <input type="file" name="file_surat" id="file_surat" style="display: none;"
                                        accept="image/*;capture=camera" required />
                                </div>
                                <div style="float: left;">
                                    <strong>File Surat</strong> <span class="col-red">*</span><br>
                                    - Kosongkan 7 baris di akhir halaman Dokumen untuk bagian Tanda Tangan Elektronik<br>
                                    <span id="filename_surat"></span>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row clearfix">
                            <div class="col-xs-12">
                                <button type="submit" class="btn btn-lg btn-primary waves-effect pull-right">Simpan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Tambah Penerima Surat -->
    <div class="modal fade" id="add_penerima" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Penerima Surat</h4>
                </div>
                <div class="modal-body">
                    <label class="form-label">Nama Penerima <span class="col-red">*</span></label>
                    <div class="input-group">
                        <div class="form-line">
                            <input type="text" class="form-control" id="nama_penerima" placeholder="Nama Penerima"
                                required>
                        </div>
                    </div>
                    <label class="form-label">Alamat Penerima <span class="col-red">*</span></label>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control" id="alamat_penerima" placeholder="Alamat Penerima"
                                required>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-xs-12">
                            <button type="button" class="btn btn-lg btn-primary waves-effect pull-right"
                                onclick="push_penerima();">Tambahkan</button>
                            <button type="button" class="btn btn-link waves-effect" data-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tambah Penerima Surat -->
    <div class="modal fade" id="add_pemaraf" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Pemaraf Serta</h4>
                </div>
                <div class="modal-body">
                    <label class="form-label">Pilih Pemaraf Serta <span class="col-red">*</span></label>
                    <!-- <div class="input-group">
                        {{ Form::select('pemaraf_serta', [null => '-- Pilih Pemaraf Serta --'] + listpetugas(Auth::User()->kantorid), null, ['class' => 'form-control show-tick', 'id' => 'pemaraf_serta', 'data-live-search' => 'true']) }}
                    </div> -->
                    <div class="input-group">
                        <?php $ka = listpetugas(Auth::User()->kantorid); ?>
                        <select class="form-control show-tick" data-live-search="true" name="pemaraf_serta"
                            id="pemaraf_serta">
                            <option value="" selected="selected" style="margin-left: 30px;">-- Pilih Pemaraf Serta --
                            </option>
                            @foreach ($ka as $nip => $nama_w_role)
                                <option value="{{ $nip }}" style="margin-left: 30px;">{{ $nama_w_role }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row clearfix">
                        <div class="col-xs-12">
                            <button type="button" class="btn btn-lg btn-primary waves-effect pull-right"
                                onclick="push_pemaraf();">Tambahkan</button>
                            <button type="button" class="btn btn-link waves-effect" data-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Hack -->
    <div class="modal fade" id="modal-alert" role="dialog">
        <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <img src="{{ asset('images/warning.png') }}"><br>
                    <h3>Perhatian!</h3>
                    <p>"Kolom bertanda (<span class="col-red">*</span>) harus diisi!"</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-red col-white btn-link waves-effect"
                        data-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Loader Modal -->
    <div class="modal fade" id="modal-loader" role="dialog">
        <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <img src="{{ asset('images/loader.gif') }}"><br>
                    Bentar.. <br>
                    Lagi Upload Dokuman dan Simpan Data..
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <!-- Bootstrap Select Css -->
    <link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
    <!-- Bootstrap Material Datetime Picker Css -->
    <link
        href="{{ asset('template/adminbsb') }}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
        rel="stylesheet" />
@endpush

@push('script')
    <!-- Select Plugin Js -->
    <script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
    <!-- Input Mask Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
    <!-- Moment Plugin Js -->
    <script src="{{ asset('template/adminbsb/plugins/momentjs/moment-with-locales.js') }}"></script>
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
        $.validator.addMethod("valueNotEquals", function(value, element, arg) {
            return arg !== value;
        }, "Value must not equal arg.");

        $(document).ready(function() {
            $('#kategori_penerima').change(function() {
                if ($(this).val() == 1) {
                    $('#jp').show();
                    $('#ks').show();
                    $('#ksn').hide();
                } else {
                    $('#jp').hide();
                    $('#ks').hide();
                    $('#ksn').show();
                }

            });
        });
        $(function() {
            $('.datepicker').bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                clearButton: true,
                weekStart: 1,
                time: false,
                lang: 'id-ID'
            });

            $('.currency').inputmask('decimal', {
                'alias': 'numeric',
                'groupSeparator': '.',
                'autoGroup': true,
                'digits': 0,
                'radixPoint': ",",
                'digitsOptional': false,
                'allowMinus': false,
                'rightAlign': false
            });

            $('.tahun').inputmask('decimal', {
                'alias': 'numeric',
                'digits': 0,
                'digitsOptional': false,
                'allowMinus': false,
                'rightAlign': false,
                'max': '{{ date('Y') }}',
            });

            reset_form();
            cek_tipe_penerima();
            get_nopd();
            cek_masa_tahun();

            $('#create-ttdsk').validate({
                rules: {
                    kategori_penerima: {
                        valueNotEquals: "Wajib Pajak"
                    }
                },
                messages: {
                    kategori_penerima: {
                        valueNotEquals: "Kolom ini diperlukan!"
                    }
                },
                highlight: function(input) {
                    console.log(input);
                    $(input).parents('.form-line').addClass('error');
                },
                unhighlight: function(input) {
                    $(input).parents('.form-line').removeClass('error');
                },
                errorPlacement: function(error, element) {
                    $(element).parents('.input-group').append(error);
                    $(element).parents('.form-group').append(error);
                },
                invalidHandler: function(event, validator) {
                    $('#modal-alert').modal('show');
                },
                submitHandler: function(form) {
                    file_surat = $('#file_surat').val();
                    tipe = $('#tipe_penerima_id').val();
                    penerima = $('#table-penerima tbody tr').not(".tr-empty").length;
                    nama_wp = $('#nama_penerima_wp').val();
                    alamat_wp = $('#alamat_penerima_wp').val();
                    pemaraf = $('#table-pemaraf tbody tr').not(".tr-empty").length;
                    if ((tipe != 1 && penerima < 1) || (tipe == 1 && (nama_wp == '' || alamat_wp ==
                        '')) || file_surat == '' || pemaraf < 1) {
                        $('#modal-alert').modal('show');
                    } else {
                        $('#modal-loader').modal({
                            backdrop: 'static',
                            keyboard: false
                        });
                        form.submit();
                    }
                }
            });
        });

        function reset_form_modal() {
            $('#nama_penerima').val('');
            $('#alamat_penerima').val('');
            $('#pemaraf_serta').val('');
            $('#pemaraf_serta').selectpicker('refresh');
        }

        function reset_form() {
            $('#nama_penerima_wp').val('');
            $('#alamat_penerima_wp').val('');
        }

        function add_penerima() {
            reset_form_modal();
            $('#add_penerima').modal('show');
        }

        function add_pemaraf() {
            reset_form_modal();
            $('#add_pemaraf').modal('show');
        }

        function cek_tipe_penerima() {
            tipe = $('#tipe_penerima_id').val();
            if (tipe == '1') {
                $('#nopd-pick').show();
                $('#selain-wp').hide();
            } else {
                $('#nopd-pick').hide();
                $('#selain-wp').show();
            }
        }

        function get_nopd() {
            cek_masa_tahun();
            reset_form();
            $('#load-nopd').show();
            jenispajak = $('#jenis_pajak_id').val();
            $.ajax({
                url: "{{ url('petugas/ttdsk/list_nopd') }}/" + jenispajak,
                data: {
                    _token: '{{ csrf_token() }}'
                },
                type: 'POST',
                success: function(data) {
                    console.log(data);
                    $('#nopd').html(data);
                    $('#nopd').selectpicker('refresh');
                    $('#load-nopd').hide();
                    cek_penerima();
                },
                error: function(data) {
                    $('#load-nopd').hide();
                    console.log(data);
                }
            });
        }

        function cek_penerima() {
            nopd = $('#nopd').val();
            jenispajak = $('#jenis_pajak_id').val();
            if (jenispajak != '') {
                $('#load-penerima_wp').show();
                $.ajax({
                    url: "{{ url('petugas/ttdsk/pemilik_nopd') }}",
                    data: {
                        _token: '{{ csrf_token() }}',
                        nopd: nopd,
                        jenispajak: jenispajak
                    },
                    type: 'POST',
                    dataType: 'json',
                    success: function(data) {
                        console.log(data);
                        $('#nama_penerima_wp').val(data.nama);
                        $('#alamat_penerima_wp').val(data.alamat);
                        $('#npwpd').val(data.npwpd);
                        $('#nomor_ketetapan').html(data.ketetapan);
                        $('#nomor_ketetapan').selectpicker('refresh');
                        $('#load-penerima_wp').hide();
                        get_nilai_ketetapan();
                    },
                    error: function(data) {
                        $('#load-penerima_wp').hide();
                        console.log(data);
                    }
                });
            }
        }

        function get_nilai_ketetapan() {
            cek_masa_tahun();
            jenispajak = $('#jenis_pajak_id').val();
            ketetapan = $('#nomor_ketetapan').val();
            if (jenispajak && ketetapan) {
                $('#load-ketetapan').show();
                $.ajax({
                    url: "{{ url('petugas/ttdsk/nilai_ketetapan') }}",
                    data: {
                        _token: '{{ csrf_token() }}',
                        ketetapan: ketetapan,
                        jenispajak: jenispajak
                    },
                    type: 'POST',
                    success: function(data) {
                        console.log(data);
                        $('#nilai_ketetapan').val(data);
                        $('#load-ketetapan').hide();
                    },
                    error: function(data) {
                        console.log(data);
                        $('#load-ketetapan').hide();
                    }
                });
            } else {
                $('#nilai_ketetapan').val('');
            }
        }

        function cek_masa_tahun() {
            jenispajak = $('#jenis_pajak_id').val();
            ketetapan = $('#nomor_ketetapan').val();
            var sp2d = ['05', '06', '07', '10', '09'];
            if (sp2d.indexOf(jenispajak) >= 0) {
                $('#masa_tahun').show();
                if (ketetapan) {
                    $('#masa_tahun').hide();
                    $('#masa_pajak').val('').selectpicker('refresh');
                    $('#tahun_pajak').val('');
                    $('#label_ketetapan').html('Nilai Ketetapan')
                } else {
                    $('#label_ketetapan').html('Nilai Setoran Masa')
                }
            } else {
                $('#masa_tahun').hide();
            }
        }

        function push_penerima() {
            nama = $('#nama_penerima').val();
            alamat = $('#alamat_penerima').val();
            if (nama == '' || alamat == '') {
                swal("Perhatian", "Kolom bertanda (*) harus diisi!", "error");
            } else if (nama.length > 100) {
                swal("Perhatian", "Nama penerima tidak boleh lebih dari 100 karakter!", "error");
            } else {
                $('#table-penerima tr.tr-empty').remove();
                lastnum = $('#table-penerima tr:last').data('rownum');
                if (lastnum) {
                    rownum = lastnum + 1;
                } else {
                    rownum = 1;
                }
                tr = '<tr id="penerima' + rownum + '" data-rownum="' + rownum + '"><td>' + nama +
                    '<input type="hidden" name="penerima[' + rownum + '][nama]" value="' + nama + '"></td><td>' + alamat +
                    '<input type="hidden" name="penerima[' + rownum + '][alamat]" value="' + alamat +
                    '"></td><td><a href="javascript:void(0);" onclick="remove_penerima(\'' + rownum +
                    '\');">Hapus</a></td></tr>';
                $('#table-penerima tbody').append(tr);
                $('#add_penerima').modal('hide');
            }
        }

        function remove_penerima(rownum) {
            swal({
                title: "Yakin?",
                text: "Ga jadi nambahin penerima ini.",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Ya, Saya Yakin!",
                cancelButtonText: "Eh, Ngga!",
            }, function() {
                $('#penerima' + rownum).remove();
                if ($('#table-penerima tbody tr').length == 0) {
                    $('#table-penerima').append(
                        '<tr class="tr-empty text-center"><td colspan="3"><i>Tidak ada data</i></td></tr>');
                }
            });
        }

        function push_pemaraf() {
            pemaraf_username = $('#pemaraf_serta').val();
            pemaraf_name = $('#pemaraf_serta option:selected').html();

            console.log("Test");

            if (pemaraf_username == '') {
                swal("Perhatian", "Pilih dulu Pemaraf Serta-nya dong!", "error");
            } else {
                cek_pemaraf = $('#table-pemaraf').find('[data-pemaraf_username="' + pemaraf_username + '"]').length;

                console.log(pemaraf_username + "-" + pemaraf_name);

                if (cek_pemaraf > 0) {
                    swal("Perhatian", "Orang ini udah ada di list!", "error");
                } else {
                    $('#table-pemaraf tr.tr-empty').remove();
                    tr = '<tr id="pemaraf' + pemaraf_username + '" data-pemaraf_username="' + pemaraf_username + '"><td>' +
                        pemaraf_username + '<input type="hidden" name="pemaraf[' + pemaraf_username +
                        '][username]" value="' + pemaraf_username + '"></td><td>' + pemaraf_name +
                        '<input type="hidden" name="pemaraf[' + pemaraf_username + '][nama]" value="' + pemaraf_name +
                        '"></td><td><a href="javascript:void(0);" onclick="remove_pemaraf(\'' + pemaraf_username +
                        '\');">Hapus</a></td></tr>';
                    $('#table-pemaraf tbody').append(tr);
                    $('#add_pemaraf').modal('hide');
                }
            }
        }

        function remove_pemaraf(nip) {
            swal({
                title: "Yakin?",
                text: "Ga jadi nambahin pemaraf serta dengan nip " + nip + " ini.",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Ya, Saya Yakin!",
                cancelButtonText: "Eh, Ngga!",
            }, function() {
                $('#pemaraf' + nip).remove();
                if ($('#table-pemaraf tbody tr').length == 0) {
                    $('#table-pemaraf').append(
                        '<tr class="tr-empty text-center"><td colspan="3"><i>Tidak ada data</i></td></tr>');
                }
            });
        }

        function upload_dokumen() {
            $('#file_surat').trigger('click');
            $('#file_surat').change(function() {
                readURL(this)
            })
        }

        function isImage(ext) {
            switch (ext.toLowerCase()) {
                // case 'jpg':
                // case 'jpeg':
                // // case 'gif':
                // // case 'bmp':
                // case 'png':
                case 'pdf':
                    // case 'xls':
                    // case 'xlsx':
                    //etc
                    return true;
            }
            return false;
        }

        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    filename = $('#file_surat').val();
                    var parts = filename.split('.');
                    var ext = parts[parts.length - 1];
                    if (!isImage(ext)) {
                        swal("Perhatian", "File yang di input tidak sesuai ketentuan (PDF).", "error");
                        $('#file_surat').val('');
                        $('#thumb_surat').attr('src', "{{ asset('images/no-image.jpg') }}");
                        $('#filename_surat').html('');
                    } else {
                        if (input.files[0].size > 10485760) {
                            swal("Perhatian", "File yang di input tidak boleh lebih dari 10MB.", "error");
                        } else {
                            $('#thumb_surat').attr('src', "{{ asset('images/pdf.png') }}");
                            filename = $('#file_surat').val();
                            $('#filename_surat').html(filename);
                        }
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endpush
