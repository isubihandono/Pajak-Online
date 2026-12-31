@extends('layouts.homebsbpetugas')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 col-white m-b-10">
        <h1 class="font-24">PELAYANAN PAJAK</h1>
    </div>
</div>
@endsection

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h3 style="text-align: center; font-size: 25px; padding-bottom: 50px;">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>
                    BADAN PENDAPATAN DAERAH <br>
                    <span style="font-size: 19px; margin-top: 10px; display: inline-block;">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</span>
                </h3>
                <hr>
                <form action="{{url('/petugas/pelayanan/create_images_pelayanan')}}/{{$dataPelayanan->m_permohonan_id}}" method="post" enctype="multipart/form-data" id="form-pelayanan">
                    <input type="hidden" class="form-control" readonly id="m_permohonan_id" name="m_permohonan_id" value="{{$dataPelayanan->m_permohonan_id}}">
                    @csrf
                    <h4>I. Identitas Wajib Pajak :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                        <tr>
                            <th width="150">NO PELAYANAN</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="no_pelayanan" id="no_pelayanan" value="{{ $dataPelayanan->no_pelayanan }} " readonly >
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <th width="150">Jenis Pajak</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nama_pajak" id="nama_pajak" value="{{ $dataPelayanan->nama_pajak }} " readonly >
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <th width="150">Jenis Pelayanan</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nama" id="nama" value="{{ $dataPelayanan->nama }} " readonly >
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <th width="150">Jenis Sub Pelayanan</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nama" id="nama" value="{{ $dataPelayanan->nm_pelayanan_detail }} " readonly >
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Nama Wajib Pajak</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input readonly type="text" class="form-control" name="nama_pemohon" id="nama_pemohon" value="{{ $dataPelayanan->nama_pemohon }}" >
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Nama Objek Pajak</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input readonly type="text" class="form-control" name="nama_op" id="nama_op" value="{{ $dataPelayanan->nama_op }}" >
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <th width="150">Alamat Objek Pajak</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input readonly type="text" class="form-control" name="alamat_objek" id="alamat_objek" value="{{ $surat->alamat_objek }}" >
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <h4>Dokumen / SK Untuk diberikan Kepada WP</h4>
                    <hr>
                     <h4>III Data Pendukung</h4>
                    <hr>
                        
                    <div class="row clearfix data-pendukung">

                        <div class="col-xs-3">
                            <div class="form-group">
                                    <div class="form-line">
                                        <input required type="text" class="form-control" name="no_registrasi" id="no_registrasi" placeholder="Input No Registrasi Disini" />
                                    </div>
                                    <div class="form-line">
                                        <input type="text" class="datepicker form-control" name="tgl_registrasi" placeholder="Pilih Tanggal Registrasi">
                                    </div>
                                    <div class="form-line">
                                        <input required type="text" class="form-control" name="no_pelayanan_core" id="no_pelayanan_core" placeholder="Input No Pelayanan Core Disini" />
                                    </div>
                                    
                            </div>
                        <div class="col-xs-3">
                            <img src="{{ asset('images/no-image.jpg') }}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung{{$dataPelayanan->m_permohonan_id}}" style="max-width: 80%; max-height: 80px; cursor: pointer;" onclick="upload_dokumen_pendukung('{{$dataPelayanan->m_permohonan_id}}');">
                            <input type="file" name="imagedokumenpendukung{{$dataPelayanan->m_permohonan_id}}" id="imagedokumenpendukung{{$dataPelayanan->m_permohonan_id}}" style="display: none;" accept="image/*;capture=camera" />
                        </div>
                        <div class="col-xs-9">
                        <i class="glyphicon glyphicon-arrow-left"></i><p class="m-b-10 font-bold">Klik untuk Upload Dokumen</p>
                            <span id="filename-dokumen-pendukung{{$dataPelayanan->m_permohonan_id}}"> </span>
                        </div>
                    </div>
                    
                        </div>
                    </div>
                    
                    <hr>
                    <a href="/petugas/umum" class="btn btn-lg bg-red waves-effect">Kembali</a>
                    <input id="submit" type="submit" class="btn btn-lg bg-blue waves-effect pull-right" value="Simpan">
                    </div>
                    </div>
                </div>
                    </form>
                   
 
                    
                   

                        
                        
 
@include('common.status')
<!-- Basic Examples -->

@include('petugas.modalpelayanan')
@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<!-- Bootstrap Material Datetime Picker Css -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" />
@endpush

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/jquery.dataTables.js') }}"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}"></script>
<!-- Moment Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<!-- Bootstrap Material Datetime Picker Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<script type="text/javascript">
    $(function() {
        $('.datepicker').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            clearButton: true,
            weekStart: 1,
            time: false,
            lang: 'id-ID'
        });
    })

    $(document).ready(function() {
        var jenispajak = $('#jenispajak').val();
        if (jenispajak > 0) {
            update_pelayanan(jenispajak);
        }
    })
    var pelayanan = $('#pelayanan-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        serverSide: true,
        processing: true,
        ajax:{
            url: "{{url('petugas/pelayanan/get_dtempty')}}",
            dataType: "json",
            type: "POST",
            data:{ _token: "{{csrf_token()}}"}
        },
        columns: [
            {data: "nop"},
            {data: "no_ketetapan_lama"},
            {data: "tgl_entri"},
            {data: "jenispermohonan"},
            {data: "status", searchable: false},
            {data: "info", searchable: false, orderable: false}
        ]
    });

    var bphtb = $('#bphtb-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        serverSide: true,
        processing: true,
        ajax:{
            url: "{{url('petugas/pelayanan/get_dtempty')}}",
            dataType: "json",
            type: "POST",
            data:{ _token: "{{csrf_token()}}"}
        },
        columns: [
            {data: "kodedaftar"},
            {data: "sspd_input"},
            {data: "namawp"},
            {data: "nop"},
            {data: "status"},
            {data: "info", searchable: false, orderable: false}
        ]
    });

    var update_pelayanan = function(jenispajakid) {
        $('#loadingState').show();
        $.get('{{ url("ref/pelayanan") }}?jenispajakid=' + jenispajakid, function(data) {
            $('#pelayanan').html(data);
            $('#pelayanan').selectpicker('refresh');
            update_table(jenispajakid);
            $('#loadingState').hide();
        });
    }

    function upload_foto() {
        $('#foto').trigger('click');
        $('#foto').change(function() {
            readURL(this)
        })
    }

    function update_table(jenispajak) {
        var jenispajak = $('#jenispajak').val();
        var pelayananid = $('#pelayanan').val();
        if (pelayananid != null) {
            if (pelayananid == 18) {
                $('#dt-bphtb').show();
                $('#dt-pelayanan').hide();
                bphtb.ajax.url("{{url('petugas/pelayanan/get_dtbphtb')}}").load();
            } else {
                $('#dt-bphtb').hide();
                $('#dt-pelayanan').show();
                pelayanan.ajax.url("{{url('petugas/pelayanan/get_dtpelayanan/')}}/"+jenispajak+"/"+pelayananid).load();
            }
        }
    }

    function upload_dokumen_pendukung(id) {
        //alert(id);
        //alert($("#imagedokumenpendukung" + id));
        $("#imagedokumenpendukung" + id).trigger("click");
        $("#imagedokumenpendukung" + id).change(function() {
            readURL(this, id)
            //console.log(id);
        })
    }

    /*   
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
    */

    function readURL(input, id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                filename = $('#imagedokumenpendukung' + id).val();
                var parts = filename.split('.');
                var ext = parts[parts.length - 1];
                if (!isImage(ext)) {
                    alert('file yang di input tidak betul.')
                    $('#imagedokumenpendukung' + id).val('');
                    $('#display-image-dokumen-pendukung' + id).attr('src', "{{asset('images/no-image.jpg')}}");
                } else {
                    if (input.files[0].size > 3145728) {
                        swal("Perhatian", "File yang di input tidak boleh lebih dari 3MB.", "error");
                    } else {
                        if (ext == 'xls' || ext == 'xlsx') {
                            $('#display-image-dokumen-pendukung' + id).attr('src', "{{asset('images/excel.png')}}");
                        } else if (ext == 'pdf') {
                            $('#display-image-dokumen-pendukung' + id).attr('src', "{{asset('images/pdf.png')}}");
                        } else {
                            $('#display-image-dokumen-pendukung' + id).attr('src', e.target.result);
                        }
                        filename = $('#imagedokumenpendukung' + id).val();
                        $('#filename-dokumen-pendukung' + id).html(filename);
                    }
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    
    function detail_bphtb(id) {
        $('#load'+id).show();
        $('#info'+id).hide();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('petugas/pelayanan/bphtb/detail') }}",
            success: function(data) {
                $('#load'+id).hide();
                $('#info'+id).show();
                // A
                $('#namawp').html(data.namawp);
                $('#nikwp').html(data.nikwp);
                $('#npwpwp').html(data.npwpwp);
                $('#alamatwp').html(data.alamatwp);
                $('#propinsiwp').html(data.propinsiwp);
                $('#kotawp').html(data.kotawp);
                $('#kecamatanwp').html(data.kecamatanwp);
                $('#kelurahanwp').html(data.kelurahanwp);
                $('#namapenjual').html(data.namapenjual);
                $('#alamatpenjual').html(data.alamatpenjual);
                // B
                $('#nop').html(data.nop);
                $('#alamatop').html(data.alamatop);
                $('#propinsiop').html(data.propinsiop);
                $('#kotaop').html(data.kotaop);
                $('#kecamatanop').html(data.kecamatanop);
                $('#kelurahanop').html(data.kelurahanop);
                $('#jenisperolehan').html(data.jenisperolehan);
                $('#nosertifikat').html(data.nosertifikat);
                $('#tglsertifikat').html(data.tglsertifikat);
                $('#nm_ppat').html(data.nm_ppat);
                // C
                $('#nilaipasar').html(data.nilaipasar);
                $('#luastanah').html(data.luastanah);
                $('#luasbangunan').html(data.luasbangunan);
                $('#luastanah1').html(data.luastanah);
                $('#luasbangunan1').html(data.luasbangunan);
                $('#njoptanah').html(data.njoptanah);
                $('#njopbangunan').html(data.njopbangunan);
                $('#luasnjoptanah').html(data.luasnjoptanah);
                $('#luasnjopbangunan').html(data.luasnjopbangunan);
                $('#njoptotal').html(data.njoptotal);
                $('#npop').html(data.npop);
                $('#npopkp').html(data.npopkp);
                $('#npoptkp').html(data.npoptkp);
                $('#bphtb_terutang').html(data.bphtb_terutang);
                $('#nilai_pengenaan').html(data.nilai_pengenaan);
                $('#nilaibphtb').html(data.nilaibphtb);
                $('#nilaibphtb1').html(data.nilaibphtb);
                $('#terbilangbphtb').html(data.terbilangbphtb);
                $('#dokumen').html(data.dokumen);
                $('#bphtb-detail').modal('show');
            },
            error: function(data) {
                console.log(data);
                $('#load'+id).hide();
                $('#info'+id).show();
            }
        });
    }

    function detail_pelayanan(id) {
        $('#loadingState-'+id).show();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('petugas/pelayanan/master/detail') }}",
            success: function(data) {
                $("#kuasa").html(data.pelayananreklame.kuasa);

                // WAJIB PAJAK
                $('#pelayanannamawp').html(data.pelayananreklame.namawp);
                $('#pelayanannikwp').html(data.pelayananreklame.niknpwp);
                $('#pelayananalamatwp').html(data.pelayananreklame.alamatwp);
                $('#pelayananrtwp').html(data.pelayananreklame.rtwp);
                $('#pelayananrwwp').html(data.pelayananreklame.rwwp);
                $('#pelayanankelurahanwp').html(data.pelayananreklame.kelwp);
                $('#pelayanankecamatanwp').html(data.pelayananreklame.kecwp);
                $('#pelayanankotawp').html(data.pelayananreklame.dati2wp);
                $('#pelayanantelpwp').html(data.pelayananreklame.telpwp);
                $('#pelayananemailwp').html(data.pelayananreklame.email);

                // TIANG
                $('#pelayanannamatiang').html(data.pelayananreklame.namapemilik);
                $('#pelayananniktiang').html(data.pelayananreklame.niknptiang);
                $('#pelayananalamattiang').html(data.pelayananreklame.alamatpemilik);
                $('#pelayananrttiang').html(data.pelayananreklame.rtpemilik);
                $('#pelayananrwtiang').html(data.pelayananreklame.rwpemilik);
                $('#pelayanankodepostiang').html(data.pelayananreklame.kodepospemilik);
                $('#pelayanankelurahantiang').html(data.pelayananreklame.kelpemilik);
                $('#pelayanankecamatantiang').html(data.pelayananreklame.kecpemilik);
                $('#pelayanankotatiang').html(data.pelayananreklame.dati2pemilik);
                $('#pelayanantelptiang').html(data.pelayananreklame.telppemilik);

                // PRODUK
                $('#pelayanannamaproduk').html(data.pelayananreklame.namapemilikprod);
                $('#pelayanannikproduk').html(data.pelayananreklame.niknptiangprod);
                $('#pelayananalamatproduk').html(data.pelayananreklame.alamatpemilikprod);
                $('#pelayananrtproduk').html(data.pelayananreklame.rtpemilikprod);
                $('#pelayananrwproduk').html(data.pelayananreklame.rwpemilikprod);
                $('#pelayanankodeposproduk').html(data.pelayananreklame.kodepospemilikprod);
                $('#pelayanankelurahanproduk').html(data.pelayananreklame.kelpemilikprod);
                $('#pelayanankecamatanproduk').html(data.pelayananreklame.kecpemilikprod);
                $('#pelayanankotaproduk').html(data.pelayananreklame.dati2pemilikprod);
                $('#pelayanantelpproduk').html(data.pelayananreklame.telppemilikprod);

                // REKLAME
                $('#pelayananteksreklame').html(data.pelayananreklame.teksreklame);
                $('#pelayanannamajenis').html(data.pelayananreklame.jenisreklame);
                $('#pelayanannamabadanhukum').html(data.pelayananreklame.namabadanhukum);
                $('#pelayananalamatbadanhukum').html(data.pelayananreklame.alamatbadanhukum);
                $('#pelayananrtbadanhukum').html(data.pelayananreklame.rtbadanhukum);
                $('#pelayananrwbadanhukum').html(data.pelayananreklame.rwbadanhukum);
                $('#pelayanankodeposbadanhukum').html(data.pelayananreklame.kodeposbadanhukum);
                $('#pelayanankelurahanbadanhukum').html(data.pelayananreklame.kelbadanhukum);
                $('#pelayanankecamatanbadanhukum').html(data.pelayananreklame.kecbadanhukum);
                $('#pelayanankotabadanhukum').html(data.pelayananreklame.dati2badanhukum);
                $('#pelayanantelpbadanhukum').html(data.pelayananreklame.telpbadanhukum);
                $('#pelayanantempatpasangreklame').html(data.pelayananreklame.tempatpasang);
                $('#pelayananalamatpasangreklame').html(data.pelayananreklame.alamatpasang);
                $('#pelayananrtreklame').html(data.pelayananreklame.rtpasang);
                $('#pelayananrwreklame').html(data.pelayananreklame.rwpasang);
                $('#pelayanankelurahanreklame').html(data.pelayananreklame.kelpasang);
                $('#pelayanankecamatanreklame').html(data.pelayananreklame.kecpasang);
                $('#pelayanankotareklame').html(data.pelayananreklame.dati2pasang);

                $('#pelayanankelasjalan').html(data.pelayananreklame.kelasjalan);
                $('#pelayananletakreklame').html(data.letakreklame.nama_letak);
                $('#pelayanantinggireklame').html(data.pelayananreklame.tinggireklame);
                $('#pelayananlokasipemasangan').html(data.lokasipasang.nama_lokasi);
                $('#pelayananketinggianreklame').html(data.pelayananreklame.ketinggianreklame);
                $('#pelayananrabreklame').html(data.pelayananreklame.rab);
                $('#pelayanansempadanreklame').html(data.pelayananreklame.lebihsempadan);
                $('#pelayananmukareklame').html(data.pelayananreklame.jumlahmuka);
                $('#pelayananpemasanganreklame').html(data.pelayananreklame.jumlahpemasangan);
                $('#pelayananmasapajakreklame').html(data.pelayananreklame.masapajak);
                $('#pelayananketerangan').html(data.pelayananreklame.keterangan);
                $('#loadingState-'+id).hide();

                $('#pelayanan-detail').modal('show');
            },
            error: function(data) {
                $('#loadingState-'+id).hide();
                console.log(data);
            }
        });
    }

    function detail_info(id) {
        $('#load'+id).show();
        $('#info'+id).hide();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('petugas/pelayanan/bphtb/detail') }}",
            success: function(data) {
                $('#load'+id).hide();
                $('#info'+id).show();
                $('#pesan_verifikasi').html(data.pesan_verifikasi);
                $('#tgl_verifikasi').html(data.tgl_verifikasi);
                $('#nip_approve').html(data.nip_approve);
                $('#message-info').modal('show');
            },
            error: function(data) {
                console.log(data);
                $('#load'+id).hide();
                $('#info'+id).show();
            }
        });
    }

    var approve = function(id) {
        swal({
            title: "Terima Berkas!",
            text: "Apakah Anda yakin akan menerima Berkas Pelayanan ini?",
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
                data: {_token: '{{ csrf_token() }}', sspdbphtbid: id, keterangan: inputValue},
                url: "{{ url('petugas/pelayanan/bphtb/approve') }}",
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal({
                            title: "Berhasil!",
                            text: data.text,
                            type: "success",
                        }, function() {
                            window.location.replace("{{url('petugas/pelayanan')}}/");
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

    var reject = function(id) {
        swal({
            title: "Tolak Berkas!",
            text: "Apakah Anda yakin akan menolak Berkas Pelayanan ini?",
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
                data: {_token: '{{ csrf_token() }}', sspdbphtbid: id, keterangan: inputValue},
                url: "{{ url('petugas/pelayanan/bphtb/reject') }}",
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal({
                            title: "Berhasil!",
                            text: data.text,
                            type: "success",
                        }, function() {
                            window.location.replace("{{url('petugas/pelayanan')}}/");
                        })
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


    function isImage(ext) {
        switch (ext.toLowerCase()) {
            case 'jpg':
            case 'jpeg':
            // case 'gif':
            // case 'bmp':
            case 'png':
            case 'pdf':
            case 'xls':
            case 'xlsx':
            //etc
            return true;
        }
        return false;
    }
    function sign_bphtb(id) {
        $('#load'+id).show();
        $('#info'+id).hide();
        $.ajax({
            type: "POST",
            dataType: "json",
            data: {_token: '{{ csrf_token() }}', sspdbphtbid: id},
            url: "{{ url('petugas/pelayanan/bphtb/sign_request') }}",
            success: function(data) {
                if (data.status == 'success') {
                    $('#load'+id).hide();
                    $('#info'+id).show();
                    swal({
                        title: "Passphrase!",
                        text: "Silahkan masukkan Passphrase Anda:",
                        type: "input",
                        inputType: "password",
                        showCancelButton: true,
                        closeOnConfirm: false,
                        confirmButtonText: "Submit!",
                        showLoaderOnConfirm: true,
                        inputPlaceholder: "Passphrase"
                    }, function (inputValue) {
                        if (inputValue === false) return false;
                        if (inputValue === "") {
                            swal.showInputError("Passphrase harus diisi!"); return false
                        }
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            // data: {_token: '{{ csrf_token() }}', file: data.file, sspdbphtbid: id, token: data.token, passphrase: inputValue, id_signed:data.id_signed},
                            data: {_token: '{{ csrf_token() }}', file: data.file, sspdbphtbid: id, passphrase: inputValue},
                            url: "{{ url('petugas/pelayanan/bphtb/sign_document') }}",
                            success: function(dt) {
                                console.log(dt.status);
                                if (dt.status == 'success') {
                                    swal({
                                        title: "Berhasil!",
                                        text: data.message,
                                        type: 'success',
                                    }, function() {
                                        location.reload();
                                    });
                                } else {
                                    swal.showInputError(dt.message); return false
                                }
                            },
                            error: function(dt) {
                                swal.showInputError("Koneksi Gagal! Silahkan coba lagi."); return false
                            }
                        });
                    });
                } else {
                    $('#load'+id).hide();
                    $('#info'+id).show();
                    swal("Yaaaahh!", data.message, "error");
                }
            },
            error: function(data) {
                $('#load'+id).hide();
                $('#info'+id).show();
                console.log(data);
            }
        });
    }

    var masterapprove = function(id) {
        swal({
            title: "Terima Berkas!",
            text: "Apakah Anda yakin akan menerima berkas pelayanan ini?",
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
                url: "{{ url('petugas/pelayanan/reklame/approve') }}",
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal({
                            title: "Berhasil!",
                            text: data.message,
                            type: "success",
                        }, function() {
                            window.location.replace("{{url('petugas/pelayanan')}}/");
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

    var masterreject = function(id) {
        swal({
            title: "Tolak Berkas!",
            text: "Apakah Anda yakin akan menolak berkas pelayanan ini?",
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
                url: "{{ url('petugas/pelayanan/reklame/reject') }}",
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal({
                            title: "Berhasil!",
                            text: data.message,
                            type: "success",
                        }, function() {
                            window.location.replace("{{url('petugas/pelayanan')}}/");
                        })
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

    function master_message(id) {
        // $('#pelaporan-info').modal('show');
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('petugas/pelayanan/reklame/message') }}",
            success: function(data) {
                console.log(data)
                $('#pesan_verifikasi').html(data.keterangan);
                $('#tgl_verifikasi').html(data.tgl);
                $('#nip_approve').html(data.petugas);
                // $('#loader-detail-info').hide();
                $('#message-info').modal('show');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    //GENERIC PELAYANAN
    var pelayanan_approve = function(jenis_pajak_id,id) {
        swal({
            title: "Terima Berkas Pelayanan",
            text: "Apakah Anda yakin akan menerima berkas pelayanan ini?",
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

            var vUrlA = "{{ url('petugas/pelayanan') }}/"+jenis_pajak_id+"/approve";

            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', id: id, jenis_pajak_id: jenis_pajak_id, keterangan: inputValue},
                url: vUrlA,
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal({
                            title: "Berhasil!",
                            text: data.message,
                            type: "success",
                        }, function() {
                            window.location.replace("{{url('petugas/pelayanan')}}/");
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

    var pelayanan_reject = function(jenis_pajak_id,id) {
        swal({
            title: "Tolak Berkas Pelayanan",
            text: "Apakah Anda yakin akan menolak berkas pelayanan ini?",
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

            var vUrlR = "{{ url('petugas/pelayanan/') }}/"+jenis_pajak_id+"/reject";

            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', id: id, jenis_pajak_id: jenis_pajak_id, keterangan: inputValue},
                url: vUrlR,
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal({
                            title: "Berhasil!",
                            text: data.message,
                            type: "success",
                        }, function() {
                            window.location.replace("{{url('petugas/pelayanan')}}/");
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

    function pelayanan_message(jenis_pajak_id, id) {
        // $('#pelaporan-info').modal('show');
        var vUrlM = "{{ url('petugas/pelayanan/') }}/"+jenis_pajak_id+"/message";

        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id, jenis_pajak_id: jenis_pajak_id},
            url: vUrlM,
            success: function(data) {
                console.log(data)
                $('#pesan_verifikasi').html(data.keterangan);
                $('#tgl_verifikasi').html(data.tgl);
                $('#nip_approve').html(data.petugas);
                $('#message-info').modal('show');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    var input_sipkb = function(jenis_pajak_id,id) {
        swal({
            title: "Tandai input SI-PKB",
            text: "Apakah Anda yakin data ini sudah di input ke SI-PKB?",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Ya, Saya yakin!",
            showLoaderOnConfirm: true,
        }, function(inputValue) {
            if (inputValue === false) return false;
            var vUrlA = "{{ url('petugas/pelayanan') }}/input_sipkb";
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', id: id},
                url: vUrlA,
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal({
                            title: "Berhasil!",
                            text: data.message,
                            type: "success",
                        }, function() {
                            window.location.replace("{{url('petugas/pelayanan')}}/");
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
</script>
@endpush
