@extends('layouts.homebsbpetugas')
@section('title', 'Tindak Lanjut Surat Keluar')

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
                </div>
            </div>
            <div class="body">
                <div class="row">
                    <div class="col-md-12 m-b-0">
                        <h4>Filter Berdasarkan</h4><hr>
                    </div>
                    <form>
                        <div class="col-md-3 m-b-0">
                            <label class="form-label">Kategori Surat</label>
                            <div class="input-group">
                                {{ Form::select('kategori_surat_id', [null=>'-- Pilih Kategori Surat --']+kategorisurat(), $preload['kategori_surat_id'], ['class'=>'form-control show-tick']) }}
                            </div>
                        </div>
                        <div class="col-md-3 m-b-0">
                            <label class="form-label">Tanggal Surat</label>
                            <div class="form-group">
                                <div class="form-line">
                                    <input type="text" class="datepicker form-control" name="tgl_surat" placeholder="Tanggal Surat" value="{{$preload['tgl_surat']}}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 m-b-0">
                            <label class="form-label">Tipe Penerima Surat</label>
                            <div class="input-group">
                                {{ Form::select('tipe_penerima_id', [null=>'-- Pilih Tipe Penerima Surat --']+tipepenerimasurat(), $preload['tipe_penerima_id'], ['class'=>'form-control show-tick']) }}
                            </div>
                        </div>
                        <div class="col-md-3 m-b-0">
                            <label class="form-label">Status TL</label>
                            <div class="input-group">
                                {{ Form::select('status_surat_id', [null=>'-- Pilih Status Surat --']+statustlsurat(), $preload['status_surat_id'], ['class'=>'form-control show-tick']) }}
                            </div>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary waves-effect pull-right">Submit Filter</button>
                        </div>
                    </form>
                </div>
                <div class="row">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover dataTable" id="ttdsk-table">
                            <thead>
                                <tr>
                                    <th>Kategori</th>
                                    <th>Tanggal Surat</th>
                                    <th>Tipe Penerima</th>
                                    <th>Nomor Surat</th>
                                    <th>Perihal</th>
                                    <th>Status TL Surat</th>
                                    <th width="80">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($list_surat as $surat)
                                <tr>
                                    <td>{{$surat->kategori->keterangan_kategori}}</td>
                                    <td>{{$surat->tgl_surat}}</td>
                                    <td>{{$surat->tipePenerima->keterangan_penerima}}</td>
                                    <td>{{$surat->nomor_surat}}</td>
                                    <td>{{$surat->perihal_surat}}</td>
                                    <?php
                                    $status = $surat->tlSurat ? $surat->tlSurat->statusTlSurat->nama_status : $surat->statusSurat->nama_status;
                                    ?>
                                    <td>{{$status}}</td>
                                    <td>
                                        <a href="javascript:void(0);" title="Detail Surat" onclick="detail_surat('{{$surat->m_surat_id}}')"><i class="glyphicon glyphicon-th-list"></i></a>
                                        @if($surat->tlSurat)
                                        <a href="javascript:void(0);" title="Detail TL Surat" onclick="detail_tl_surat('{{$surat->m_surat_id}}')"><i class="glyphicon glyphicon-modal-window"></i></a>
                                        @endif
                                        &nbsp;<a href="javascript:void(0);" title="Detail Surat" onclick="update_tl_surat('{{$surat->m_surat_id}}')"><i class="glyphicon glyphicon-pencil"></i></a>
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
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Detail Surat Keluar</h4>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <img src="{{asset('images/loader.gif')}}" id="detail-loader"><br>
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
                            <th>Penandatangan</th>
                            <td id="detail-nama_ttde"></td>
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
                            <th>Keterangan</th>
                            <td id="detail-keterangan"></td>
                        </tr>
                    </table>
                    <h5>Penerima Surat</h5>
                    <table id="detail-penerima" class="table table-bordered table-hover table-striped"></table>
                    <h5>Pemaraf Serta</h5>
                    <table id="detail-pemaraf" class="table table-bordered table-hover table-striped"></table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link waves-effect pull-right" data-dismiss="modal">CLOSE</button>
            </div>
        </div>
    </div>
</div>

<!-- Detail TL Surat -->
<div class="modal fade" id="modal-detail_tl" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Detail TL Surat Keluar</h4>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <img src="{{asset('images/loader.gif')}}" id="detail-loader_tl"><br>
                </div>
                <div id="detail-content_tl">
                    <table id="detail-surat_tl" class="table table-hover table-striped table-bordered">
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link waves-effect pull-right" data-dismiss="modal">CLOSE</button>
            </div>
        </div>
    </div>
</div>

<!-- Update TL Surat Keluar -->
<div class="modal fade" id="modal-tl_surat" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tindak Lanjut Surat Keluar</h4>
            </div>
            <div class="modal-body">
                <form id="form_update_tl" method="post" action="{{url('tlsk/update')}}" enctype="multipart/form-data">  
                    @csrf
                    <label class="form-label">Status TL Surat <span class="col-red">*</span></label>
                    <input type="hidden" id="m_surat_id" name="m_surat_id">
                    <div class="input-group">
                        {{ Form::select('status_surat_id', statustlsurat(), null, ['class'=>'form-control show-tick', 'id'=>'status_surat_id', 'onchange'=>'cek_status_tl();']) }}
                    </div>
                    <div id="dikirim">
                        <label class="form-label">Nama Pengirim <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" id="nama_pengirim" name="nama_pengirim" placeholder="Nama Pengirim" required>
                            </div>
                        </div>
                        <label class="form-label">NIP Pengirim</label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" id="nip_pengirim" name="nip_pengirim" placeholder="NIP Pengirim">
                            </div>
                        </div>
                        <label class="form-label">Tanggal Pengiriman <span class="col-red">*</span></label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" class="datepicker form-control" id="tgl_kirim" name="tgl_kirim" placeholder="Tanggal Pengiriman" required>
                            </div>
                        </div>
                    </div>
                    <div id="diterima">
                        <label class="form-label">Nama Penerima <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" id="nama_penerima" name="nama_penerima" placeholder="Nama Penerima" required>
                            </div>
                        </div>
                        <label class="form-label">Status Penerima</label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" id="status_penerima" name="Status_penerima" placeholder="Status Penerima">
                            </div>
                        </div>
                        <label class="form-label">Tanggal Diterima <span class="col-red">*</span></label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" class="datepicker form-control" id="tgl_diterima" name="tgl_diterima" placeholder="Tanggal Diterima" required>
                            </div>
                        </div>
                        <label class="form-label">Nomor Kontak Penerima</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" class="form-control" id="no_kontak_penerima" name="no_kontak_penerima" placeholder="Nomor Kontak Penerima">
                            </div>
                        </div>
                    </div>
                    <label class="form-label">Keterangan <span class="col-red">*</span></label>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control" id="keterangan" name="keterangan" placeholder="Keterangan" required>
                        </div>
                    </div>
                    <div id="block-foto">
                        <div class="row clearfix">
                            <div class="col-xs-12 m-b-0">
                                <div style="width: 100px; float: left; margin-right: 15px;">
                                    <img src="{{ asset('images/no-image.jpg') }}" class="img-responsive thumbnail" id="thumb_foto" style="width: 100px; cursor: pointer;" onclick="upload_foto();">
                                    <input type="file" id="foto" name="foto" style="display: none;" accept="image/*;capture=camera" required />
                                </div>
                                <div style="float: left;">
                                    <strong>Foto</strong> <span class="col-red">*</span><br>
                                    <span id="filename_foto"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-xs-12">
                            <button type="submit" class="btn btn-lg btn-primary waves-effect pull-right">Simpan</button>
                            <button type="button" class="btn btn-link waves-effect" data-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Alert Hack -->
<div class="modal fade" id="modal-alert" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{asset('images/warning.png')}}"><br>
                <h3>Perhatian!</h3>
                <p>"Kolom bertanda (<span class="col-red">*</span>) harus diisi!"</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">OK</button>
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
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- Bootstrap Material Datetime Picker Css -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" />
@endpush

@push('script')
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Jquery DataTable Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/jquery.dataTables.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
<!-- Moment Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<!-- Bootstrap Material Datetime Picker Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<!-- Custom JS -->
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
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
            responsive: true,
            order: [[ 0, "desc" ]],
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

        $('#form_update_tl').validate({
            highlight: function (input) {
                console.log(input);
                $(input).parents('.form-line').addClass('error');
            },
            unhighlight: function (input) {
                $(input).parents('.form-line').removeClass('error');
            },
            errorPlacement: function (error, element) {
                $(element).parents('.input-group').append(error);
                $(element).parents('.form-group').append(error);
            },
            submitHandler: function(form) {
                foto = $('#foto').val();
                status = $('#status_surat_id').val();
                if (!foto && status != 4) {
                    swal("Perhatian", "Foto harus di isi.", "error");
                } else {
                    $('#modal-loader').modal({backdrop: 'static', keyboard: false});
                    form.submit();
                }
            }
        });
    })

    function detail_surat(id) {
        $('#modal-detail').modal('show');
        $('#detail-loader').show();
        $('#detail-content').hide();
        $.ajax({
            type: "POST",
            dataType: "json",
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('ttdsk/detail') }}",
            success: function(data) {
                $('#detail-tgl_rekam').html(data.tgl_rekam);
                $('#detail-nip_pembuat_surat').html(data.nip_pembuat_surat);
                $('#detail-kategori_surat').html(data.kategori_surat);
                $('#detail-tgl_surat').html(data.tgl_surat);
                $('#detail-nomor_surat').html(data.nomor_surat);
                $('#detail-perihal_surat').html(data.perihal_surat);
                $('#detail-tipe_penerima').html(data.penerima_tipe);
                $('#detail-nama_ttde').html(data.nama_ttde);
                $('#detail-nama_file').html(data.file_surat);
                $('#detail-jenis_pajak').html(data.jenis_pajak);
                $('#detail-nopd').html(data.nopd);
                $('#detail-npwpd').html(data.npwpd);
                $('#detail-keterangan').html(data.keterangan);
                $('#detail-penerima').html(data.penerima);
                $('#detail-pemaraf').html(data.pemaraf);
                $('#detail-content').show();
                $('#detail-loader').hide();
            },
            error: function(data) {
                console.log(data);
                $('#detail-loader').hide();
            }
        });
    }

    function detail_tl_surat(id) {
        $('#modal-detail_tl').modal('show');
        $('#detail-loader_tl').show();
        $('#detail-content_tl').hide();
        $.ajax({
            type: "POST",
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('tlsk/detail') }}",
            success: function(data) {
                $('#detail-surat_tl').html(data);
                $('#detail-content_tl').show();
                $('#detail-loader_tl').hide();
            },
            error: function(data) {
                console.log(data);
                $('#detail-loader').hide();
            }
        });
    }

    function cek_status_tl() {
        status = $('#status_surat_id').val();
        if (status == 1) {
            $('#dikirim').show();
            $('#diterima').show();
            $('#block-foto').show();
        } else if (status == 4) {
            $('#dikirim').hide();
            $('#diterima').hide();
            $('#block-foto').hide();
        } else {
            $('#dikirim').show();
            $('#diterima').hide();
            $('#block-foto').show();
        }
    }

    function update_tl_surat(id) {
        cek_status_tl();
        $("#m_surat_id").val(id);
        $('#modal-tl_surat').modal('show');        
    }

    function upload_foto() {
        $('#foto').trigger('click');
        $('#foto').change(function() {
            readURL(this)
        })
    }

    function isImage(ext) {
        switch (ext.toLowerCase()) {
        case 'jpg':
        case 'jpeg':
        case 'gif':
        case 'bmp':
        case 'png':
        // case 'pdf':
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
                filename = $('#foto').val();
                var parts = filename.split('.');
                var ext = parts[parts.length - 1];
                if (!isImage(ext)) {
                    swal("Perhatian", "File yang di input tidak sesuai ketentuan (image).", "error");
                    $('#foto').val('');
                    $('#thumb_foto').attr('src', "{{asset('images/no-image.jpg')}}");
                    $('#filename_foto').html('');
                } else {
                    if (input.files[0].size > 3145728) {
                        swal("Perhatian", "File yang di input tidak boleh lebih dari 3MB.", "error");
                    } else {
                        $('#thumb_foto').attr('src', e.target.result);
                        filename = $('#file_surat').val();
                        $('#filename_foto').html(filename);
                    }
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
