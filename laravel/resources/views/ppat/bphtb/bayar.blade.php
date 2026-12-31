@extends('layouts.homebsbppat')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">PEMBAYARAN - BPHTB</h1>
    </div>
</div>
@endsection

@section('content')
@include('common.status')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    Pembayaran - BPHTB
                </h2>
            </div>
            <div class="body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover dataTable" id="bayar-table">
                        <thead>
                            <tr>
                                <th>Tanggal Input</th>
                                <th>No. Objek Pajak</th>
                                <th>Kode Daftar</th>
                                <th>Alamat OP</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($bphtbs))
                            @foreach($bphtbs as $bphtb)
                            <?php
                            if (!empty($bphtb->rtop && !empty($bphtb->rwop))) {
                                $kdposop = !empty($bphtb->kdposop) ? ' KODEPOS '.$bphtb->kdposop : '';
                                $bphtb->alamatop = $bphtb->alamatop.' RT. '.$bphtb->rtop.' RW. '.$bphtb->rwop.$kdposop;
                            }
                            $bphtb->alamatop = $bphtb->alamatop.' KELURAHAN '.kelurahan($bphtb->kddati2op, $bphtb->kdkecamatanop, $bphtb->kdkelurahanop).' KECAMATAN '.kecamatan($bphtb->kddati2op, $bphtb->kdkecamatanop);
                            $bphtb->nosertifikat = preg_replace("/[^a-zA-Z0-9]+/", "", $bphtb->nosertifikat);
                            ?>
                            <tr>
                                <td>{{$bphtb->tgl_rekam}}</td>
                                <td>{{$bphtb->nop}}</td>
                                <td>{{$bphtb->kodedaftar}}</td>
                                <td>{{$bphtb->alamatop}}</td>
                                <td>{{optional($bphtb->statusBPHTB)->keterangan}}</td>
                                <td class="text-center" width="120">
                                    <div class="loader{{$bphtb->sspdbphtbid}}" style="display: none;">
                                        <img src="{{asset('images/loads.gif')}}">
                                    </div>
                                    <div class="action{{$bphtb->sspdbphtbid}}">
                                        @if($bphtb->status == 2)
                                        <a href="{{url('ppat/pembayaran/bphtb/kodebayar/'.$bphtb->kodedaftar)}}" class="btn btn-danger btn-block">Buat Kode Bayar</a>
                                        @elseif($bphtb->status == 4)
                                        <a href="{{url('ppat/pembayaran/bphtb/invoice/'.$bphtb->kodedaftar)}}" class="btn btn-warning btn-block">Lihat Kode Bayar</a>
                                        <a href="javascript:void(0);" onclick="cekpembayaran('{{$bphtb->sspdbphtbid}}','{{$bphtb->kodedaftar}}');" class="btn btn-info btn-block">Cek Pembayaran</a>
                                        @elseif($bphtb->status == 5)
                                        <a href="javascript:void(0);" class="btn btn-info btn-block" onclick="editppatajb('{{$bphtb->sspdbphtbid}}','{{$bphtb->nosertifikat}}','{{$bphtb->tglsertifikat}}','{{$bphtb->jenisperolehanbphtbid}}')">Edit No. AJB</a>
                                        <a href="javascript:void(0);" class="btn btn-warning btn-block" onclick="kirim_berkas('{{$bphtb->sspdbphtbid}}', '{{$bphtb->jenisperolehanbphtbid}}', '{{$bphtb->nosertifikat}}', '{{$bphtb->tglsertifikat}}')">Kirim Berkas</a>
                                        <form id="kirim_berkas{{$bphtb->sspdbphtbid}}" method="post" action="{{url('ppat/pembayaran/bphtb/kirim_berkas/'.$bphtb->sspdbphtbid)}}" style="display: none;">@csrf</form>
                                        <!-- <a href="javascript:void(0);" class="btn btn-warning btn-block" onclick="simpan_bphtb('{{$bphtb->sspdbphtbid}}', '{{$bphtb->jenisperolehanbphtbid}}', '{{$bphtb->nosertifikat}}', '{{$bphtb->tglsertifikat}}')">Simpan BPHTB</a>
                                        <form id="simpan_bphtb{{$bphtb->sspdbphtbid}}" method="post" action="{{url('ppat/pembayaran/bphtb/simpan_bphtb/'.$bphtb->sspdbphtbid)}}" style="display: none;">@csrf</form> -->
                                        @elseif($bphtb->status == 6)
                                        <a href="javascript:void(0);" class="btn btn-info btn-block" onclick="kirim_ulang_kode('{{$bphtb->sspdbphtbid}}')">Kirim Ulang Kode Verifikasi</a>
                                        <a href="javascript:void(0);" class="btn btn-warning btn-block" onclick="input_kode('{{$bphtb->sspdbphtbid}}')">Input Kode Verifikasi</a>
                                        <form id="kirim_berkas{{$bphtb->sspdbphtbid}}" method="post" action="{{url('ppat/pembayaran/bphtb/kirim_berkas/'.$bphtb->sspdbphtbid)}}" style="display: none;">@csrf</form>
                                        <form id="input_kode{{$bphtb->sspdbphtbid}}" method="post" action="{{url('ppat/pembayaran/bphtb/input_kode/'.$bphtb->sspdbphtbid)}}" style="display: none;">
                                            @csrf
                                            <input type="hidden" name="kodeverifikasi" id="kodeverifikasi{{$bphtb->sspdbphtbid}}">
                                        </form>
                                        <!-- @//elseif($bphtb->status == 7)
                                        <a href="javascript:void(0);" class="btn btn-info btn-block" onclick="ajukan_tte('{{$bphtb->sspdbphtbid}}', '{{$bphtb->jenisperolehanbphtbid}}', '{{$bphtb->nosertifikat}}', '{{$bphtb->tglsertifikat}}')">Ajukan TTE</a>
                                        <form id="ajukan_tte{{$bphtb->sspdbphtbid}}" method="post" action="{{url('ppat/pembayaran/bphtb/ajukan_tte/'.$bphtb->sspdbphtbid)}}" style="display: none;">@csrf</form> -->
                                        @elseif($bphtb->status == 9)
                                        <a href="{{url('ppat/pembayaran/bphtb/buktibayar/'.$bphtb->kodedaftar)}}" target="_blank" class="btn btn-success btn-block">Cetak SSPD BPHTB</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>        
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============== MODAL DIALOGUE ==================== -->
<!-- EDIT PPAT dan AJB -->
<div class="modal fade" id="bphtb-update" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">EDIT PPAT & AJB</h4>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{url('ppat/pembayaran/bphtb/update_ajb')}}" id="update_ajb" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="sspdbphtbid" id="sspdbphtbid">
                    <label class="form-label">Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB <span class="col-red">*</span></label>
                    <div class="input-group">
                        <div class="form-line">
                            <input type="text" class="form-control" name="nosertifikat" id="nosertifikat" placeholder="Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB" required>
                        </div>
                    </div>
                    <label class="form-label">Tanggal Sertifikat / SKBPN / Risalah Lelang / No. AJB <span class="col-red">*</span></label>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="datepicker form-control" name="tglsertifikat" id="tglsertifikat" placeholder="Tanggal Sertifikat / SKBPN / Risalah Lelang / No. AJB" required>
                        </div>
                    </div>
                    <div class="loadajb text-center">
                        <img src="{{asset('images/loads.gif')}}">
                    </div>
                    <div class="dokumenajb">
                        <div class="row clearfix">
                            <div class="col-xs-3">
                                <img src="" class="img-responsive thumbnail" id="dokumen_photo156" style="max-width: 100%; max-height: 100px; cursor: pointer;" onclick="upload_dokumen('156');">
                                <input type="file" name="dokumen156" id="dokumen156" style="display: none;" accept="image/*;capture=camera" required />
                            </div>
                            <div class="col-xs-9">
                                <a href="javascript:void(0);" onclick="upload_dokumen('156');" id="dokumen-text"></a><br>
                                <span id="filename_dokumen156"></span>
                            </div>
                        </div>
                    </div>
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

<!-- Input NTPD -->
<div class="modal fade" id="input-ntpd" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Input NTPD</h4>
            </div>
            <div class="modal-body">
                <label class="form-label">NTPD <span class="col-red">*</span></label>
                <div class="input-group">
                    <div class="form-line">
                        <input type="text" class="form-control" name="ntpd" id="ntpd" placeholder="NTPD" required>
                        <input type="hidden" name="sspdbphtbid" id="sspdbphtbid">
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-xs-12">
                        <button type="button" class="btn btn-lg btn-primary waves-effect pull-right" onclick="cekpembayaranrtgs();">Cek</button>
                    </div>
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
                Sedang Mengunggah Dokumen dan Menyimpan Data..
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- Bootstrap Material Datetime Picker Css -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" />
@endpush

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/jquery.dataTables.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
<!-- Moment Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<!-- Bootstrap Material Datetime Picker Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<!-- Custom JS -->
<script type="text/javascript">
    $(function() {
        $('#bayar-table').DataTable({
            dom: '<"col-md-6"l><"col-md-6"f>rt<"col-md-6"i><"col-md-6"p>',
            responsive: true,
            order: [[ 0, "desc" ]]
        });

        $('.datepicker').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            clearButton: true,
            weekStart: 1,
            time: false
        });

        $('#update_ajb').validate({
            ignore: [],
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
            invalidHandler: function(event, validator) {
                swal("Perhatian", "Kolom bertanda (*) harus diisi!", "error");
            },
            submitHandler: function(form){
                $('#bphtb-update').modal('hide');
                $('#modal-loader').modal({backdrop: 'static', keyboard: false});
                form.submit();
            }
        });
    })

    function cekpembayaran(id, kodedaftar) {
        $('.action'+id).hide();
        $('.loader'+id).show();
        $.ajax({
            url: "{{url('ppat/pembayaran/bphtb/cekpembayaran')}}",
            data: {_token: '{{ csrf_token() }}', kodedaftar:kodedaftar},
            type: 'POST',
            dataType: 'json',
            success: function(data) {
                if (data.valid) {
                    swal({
                        title: "Berhasil!",
                        text: data.message,
                        type: 'success',
                    }, function() {
                        location.reload();
                    });
                } else {
                    swal("Hmmm!", data.message, "error");
                }
                $('.action'+id).show();
                $('.loader'+id).hide();
            },
            error: function(data) {
                $('.action'+id).show();
                $('.loader'+id).hide();
                console.log(data);
            }
        });
    }

    function inputntpd(sspdbphtbid) {
        $('#sspdbphtbid').val(sspdbphtbid);
        $('#input-ntpd').modal('show');
    }

    function cekpembayaranrtgs() {
        ntpd = $('#ntpd').val();
        sspdbphtbid = $('#sspdbphtbid').val();
        if (ntpd) {
            $('.action'+id).hide();
            $('.loader'+id).show();
            $.ajax({
                url: "{{url('ppat/pembayaran/bphtb/cekpembayaranrtgs')}}",
                data: {_token: '{{ csrf_token() }}', ntpd:ntpd, sspdbphtbid:sspdbphtbid},
                type: 'POST',
                dataType: 'json',
                success: function(data) {
                    if (data.valid) {
                        swal("Berhasil!", data.message, "success");
                        setInterval(function(){
                            location.reload();
                        }, 1000);
                    } else {
                        swal("Gagal!", data.message, "error");
                    }
                    $('.action'+id).show();
                    $('.loader'+id).hide();
                },
                error: function(data) {
                    $('.action'+id).show();
                    $('.loader'+id).hide();
                    console.log(data);
                }
            });
        } else {
            swal("NTPD", "Wajib Diisi!", "error");
        }
    }

    function editppatajb(id,nosertifikat,tglsertifikat) {
        $('#sspdbphtbid').val(id);
        $('#nosertifikat').val(nosertifikat);
        $('#tglsertifikat').val(tglsertifikat);
        $('.dokumenajb').hide();
        $('.loadajb').show();
        $.ajax({
            url: "{{url('ppat/pembayaran/bphtb/get_dokumen_ajb')}}",
            data: {_token: '{{ csrf_token() }}', id:id},
            type: 'POST',
            dataType: 'json',
            success: function(data) {
                console.log(data);
                $('#dokumen_photo156').attr('src', data.src);
                $('#filename_dokumen156').html('<a href="'+data.url+'" target="_blank">'+data.dokumen+'</a>');
                $('#dokumen-text').html('<strong>'+data.dokumen_name+' <span class="col-red">*</span></strong>');
                if (data.dokumen != 'no-image.jpg') {
                    $('#dokumen156').attr('required', false);
                }
                $('.dokumenajb').show();
                $('.loadajb').hide();
            },
            error: function(data) {
                $('.dokumenajb').show();
                $('.loadajb').hide();
                console.log(data);
            }
        });
        $('#bphtb-update').modal('show');
    }

    var kirim_berkas = function(id,jenisperolehanbphtbid,nosertifikat,tglsertifikat) {
        if (nosertifikat == '' || tglsertifikat == '') {
            swal("Wajib Diisi!", "Tanggal dan Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB wajib diisi!", "error");
        } else {
            var jenis = ['1', '2', '3', '4', '6', '7', '10', '11', '12', '13'];
            if (jenis.indexOf(jenisperolehanbphtbid) >= 0 && nosertifikat == '') {
                swal("Wajib Diisi!", "Tanggal dan Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB wajib diisi!", "error");
            } else {
                swal({
                    title: "Apakah Anda Yakin?",
                    text: "Setelah berkas dikirim, Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB tidak dapat diedit kembali.",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Ya, Saya Yakin!",
                    cancelButtonText: "Batal",
                    showLoaderOnConfirm: true,
                    closeOnConfirm: false
                }, function () {
                    $.ajax({
                        url: "{{url('ppat/pembayaran/bphtb/get_dokumen_ajb')}}",
                        data: {_token: '{{ csrf_token() }}', id:id},
                        type: 'POST',
                        dataType: 'json',
                        success: function(data) {
                            if (data.dokumen != 'no-image.jpg') {
                                $('#kirim_berkas'+id).submit();
                            } else {
                                swal("Wajib Diisi!", "Dokumen AJB yang sudah dinomorkan harus di upload!", "error");
                            }
                        },
                        error: function(data) {
                            console.log(data);
                        }
                    });
                });
            }
        }
    }

    var kirim_ulang_kode = function(id) {
        swal({
            title: "Apakah Anda Yakin?",
            text: "Ingin meminta Kode Verifikasi yang baru.",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Saya Yakin!",
            cancelButtonText: "Batal",
            showLoaderOnConfirm: true,
            closeOnConfirm: false
        }, function () {
            $('#kirim_berkas'+id).submit();
        });
    }

    var input_kode = function(id) {
        swal({
            title: "Input Kode Verifikasi!",
            text: "Silahkan masukkan Kode Verifikasi yang telah dikirim ke email Anda:",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Submit!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Kode Verifikasi"
        }, function (inputValue) {
            $('#kodeverifikasi'+id).val(inputValue);
            $('#input_kode'+id).submit();
        });
    }

    var ajukan_tte = function(id) {
        swal({
            title: "Apakah Anda Yakin?",
            text: "Setelah data diajukan untuk penandatanganan secara digital, maka dokumen akan ditandatangani secara digital oleh petugas.",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Saya Yakin!",
            cancelButtonText: "Batal",
            showLoaderOnConfirm: true,
            closeOnConfirm: false
        }, function () {
            $('#ajukan_tte'+id).submit();
        });
    }

    var simpan_bphtb = function(id,nosertifikat,tglsertifikat) {
        if (nosertifikat == '' || tglsertifikat == '') {
            swal("Wajib Diisi!", "Tanggal dan Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB wajib diisi!", "error");
        } else {
            swal({
                title: "Apakah Anda Yakin?",
                text: "Setelah data disimpan, Data PPAT dan Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB tidak dapat diedit kembali.",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Ya, Saya Yakin!",
                cancelButtonText: "Batal",
                showLoaderOnConfirm: true,
                closeOnConfirm: false
            }, function () {
                $('#simpan_bphtb'+id).submit();
            });
        }
    }

    function upload_dokumen(id) {
        $('#dokumen'+id).trigger('click');
        $('#dokumen'+id).change(function() {
            readURL(this, id)
        })
    }

    function isImage(ext) {
        switch (ext.toLowerCase()) {
        case 'jpg':
        case 'jpeg':
        // case 'gif':
        // case 'bmp':
        case 'png':
        case 'pdf':
        // case 'xls':
        // case 'xlsx':
            //etc
            return true;
        }
        return false;
    }

    function readURL(input, id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                filename = $('#dokumen'+id).val();
                var parts = filename.split('.');
                var ext = parts[parts.length - 1];
                if (!isImage(ext)) {
                    swal("Perhatian", "File yang di input tidak sesuai ketentuan (JPG, JPEG, PNG, PDF).", "error");
                    $('#dokumen'+id).val('');
                    $('#dokumen_photo'+id).attr('src', "{{asset('images/no-image.jpg')}}");
                    $('#filename_dokumen'+id).html('');
                } else {
                    if (input.files[0].size > 3145728) {
                        swal("Perhatian", "File yang di input tidak boleh lebih dari 3MB.", "error");
                    } else {
                        if (ext == 'xls' || ext == 'xlsx') {
                            $('#dokumen_photo'+id).attr('src', "{{asset('images/excel.png')}}");
                        } else if (ext == 'pdf') {
                            $('#dokumen_photo'+id).attr('src', "{{asset('images/pdf.png')}}");
                        } else {
                            $('#dokumen_photo'+id).attr('src', e.target.result);
                        }
                        filename = $('#dokumen'+id).val();
                        $('#filename_dokumen'+id).html(filename);
                    }
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush