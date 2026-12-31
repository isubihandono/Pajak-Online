@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-20">Detail Permohonan Layanan</h1>
    </div>
</div>
@endsection

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h4 style="text-align: center;">Nomor Pelayanan : {{ $dataMPelayanan->no_pelayanan }}
                    <span style="text-align: center; font-size: 18px; margin-top: 10px; display: inline-block;" name="no_pelayanan" id="no_pelayanan"></span>
                </h4>
                <hr>
                    @csrf
                    <h4>I. Identitas Pemohon :</h4>
                        <div class="row klasifikasi">
                            <div class="col-md-12" style="margin-top: 9px;">
                                <tr>
                                    <td>
                                        @if($showNik)
                                        <div class="input-group">
                                            <label class="form-label">Nomor Induk Kependudukan (NIK)</label>
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control"  id="nikpemohon" name="nikpemohon" value="{{ $dataMPelayanan->npwpd_new }}" placeholder="NIK Pemohon" readonly>
                                            </div>
                                        </div>
                                        @else
                                        <div style="input-group">
                                            <label class="form-label">Nomor Pokok WAJIB PAJAK (NPWP)</label>
                                            <div class="input-group">
                                                <div class="form-line">
                                                    <input type="text" style="text-transform:uppercase" class="form-control" id="npwppemohon" name="npwppemohon" value="{{ $dataMPelayanan->npwpd_new }}" onKeyPress="return isNumberKey(event);" placeholder="NPWP Pemohon" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th width="150">Nama WAJIB PAJAK</th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="nama" id="nama" placeholder="Nama WAJIB PAJAK" value="{{ $dataMPelayanan->nama_wp }}" maxlength="100" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="150">Alamat WAJIB PAJAK</th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                            @if($PelayananMutasiSP2D)
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="alamat" id="alamat" value="{{ $dataMPelayanan->alamat }}" maxlength="200" placeholder="ALAMAT WAJIB PAJAK" readonly>
                                            @elseif(empty($dataMPelayanan->id_npwpd_op))
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="alamat" id="alamat" value="{{ $dataMPelayanan->jalan_badan }}" maxlength="200" placeholder="ALAMAT WAJIB PAJAK" readonly>
                                            @else 
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="alamat" id="alamat" value="{{ $dataMPelayanan->jalan_huni }}" maxlength="200" placeholder="ALAMAT WAJIB PAJAK" readonly>
                                            @endif
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                RT
                                                <div class="form-group">
                                                    <div class="form-line">
                                                    @if($PelayananMutasiSP2D)
                                                        <input type="text" style="text-transform:uppercase" class="form-control" name="rt" id="rt" onKeyPress="return isNumberKey(event);" maxlength="3" value="{{ $dataObjekSP2D->rt }}" placeholder="RT WAJIB PAJAK" readonly>
                                                    @else 
                                                        <input type="text" style="text-transform:uppercase" class="form-control" name="rt" id="rt" onKeyPress="return isNumberKey(event);" maxlength="3" value="{{ $dataMPelayanan->rt }}" placeholder="RT WAJIB PAJAK" readonly>
                                                    @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                RW
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        @if($PelayananMutasiSP2D)
                                                            <input type="text" style="text-transform:uppercase" class="form-control" name="rw" id="rw" onKeyPress="return isNumberKey(event);" maxlength="3" value="{{ $dataObjekSP2D->rw }}" placeholder="RW WAJIB PAJAK" readonly>
                                                        @else 
                                                            <input type="text" style="text-transform:uppercase" class="form-control" name="rw" id="rw" onKeyPress="return isNumberKey(event);" maxlength="3" value="{{ $dataMPelayanan->rw }}" placeholder="RW WAJIB PAJAK" readonly>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Provinsi</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                @if($PelayananMutasiSP2D)
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="propinsi_wp" id="propinsi_wp"  maxlength="50" placeholder="Provinsi WAJIB PAJAK" value="{{ $dataObjekSP2D->propinsi }}" readonly>
                                                @else 
                                                    <input type="text" style="text-transform:uppercase" class="form-control" name="propinsi_wp" id="propinsi_wp"  maxlength="50" placeholder="Provinsi WAJIB PAJAK" value="{{ $dataMPelayanan->propinsi }}" readonly>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kota/Kab. Adm</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                @if($PelayananMutasiSP2D)
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="kabkot_wp" id="kabkot_wp"  maxlength="50" placeholder="Kota/Kabupaten WAJIB PAJAK" value="{{ $dataObjekSP2D->kota }}" readonly>
                                                @else 
                                                    <input type="text" style="text-transform:uppercase" class="form-control" name="kabkot_wp" id="kabkot_wp"  maxlength="50" placeholder="Kota/Kabupaten WAJIB PAJAK" value="{{ $dataMPelayanan->kota }}" readonly>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kecamatan</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                @if($PelayananMutasiSP2D)
                                                    <input type="text" style="text-transform:uppercase" class="form-control" name="kecamatan_wp" id="kecamatan_wp"  maxlength="50" placeholder="Kecamatan WAJIB PAJAK" value="{{ $dataObjekSP2D->kecamatan }}" readonly>
                                                @else 
                                                    <input type="text" style="text-transform:uppercase" class="form-control" name="kecamatan_wp" id="kecamatan_wp"  maxlength="50" placeholder="Kecamatan WAJIB PAJAK" value="{{ $dataMPelayanan->kecamatan }}" readonly>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kelurahan</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                @if($PelayananMutasiSP2D)
                                                    <input type="text" style="text-transform:uppercase" class="form-control" name="kelurahan_wp" id="kelurahan_wp" maxlength="50"  placeholder="Kelurahan WAJIB PAJAK" value="{{ $dataObjekSP2D->kelurahan }}" readonly>
                                                @else 
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="kelurahan_wp" id="kelurahan_wp" maxlength="50"  placeholder="Kelurahan WAJIB PAJAK" value="{{ $dataMPelayanan->kelurahan }}" readonly>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </div>
                        </div>

                        <h4>II. Data Objek Pajak :</h4>
                        <div class="row klasifikasi">
                            <div class="col-md-12" style="margin-top: 9px;">
                                <tr>
                                    <th width="150">NOPD (Nomor Objek Pajak Daerah)</th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="nopd" id="nopd" maxlength="50" placeholder="NOPD" value="{{ $dataMPelayanan->nopd_new }}" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="150">Nama Objek Pajak</th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="nama_objek" id="nama_objek" maxlength="50" value="{{ $dataMPelayanan->nama_op }}" placeholder="Nama Objek Pajak" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="150">Kawasan Objek Pajak</th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="kawasan_objek" id="kawasan_objek" maxlength="50" value="{{ $dataMPelayanan->kawasan }}" placeholder="Kawasan Objek Pajak" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="150">Alamat Objek Pajak</th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="alamat_objek" id="alamat_objek" maxlength="200" value="{{ $dataMPelayanan->alamat_op }}" placeholder="Alamat Objek Pajak" readonly>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-4">
                                                Blok / No
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" style="text-transform:uppercase" class="form-control" name="blok_no" id="blok_no" onKeyPress="return isNumberKey(event);" value="{{ $dataMPelayanan->blok_no }}" maxlength="3" placeholder="Blok / No Objek Pajak" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                RT Objek
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" style="text-transform:uppercase" class="form-control" name="rt_objek" id="rt_objek" onKeyPress="return isNumberKey(event);" value="{{ $dataMPelayanan->rt }}" maxlength="3" placeholder="RT Objek Pajak" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                RW Objek
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" style="text-transform:uppercase" class="form-control" name="rw_objek" id="rw_objek" onKeyPress="return isNumberKey(event);" value="{{ $dataMPelayanan->rw }}" maxlength="3"  placeholder="RW Objek Pajak" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Provinsi Objek</td>
                                    <td>
                                        <div class="input-group">
                                            <input type="text" style="text-transform:uppercase" class="form-control" value="{{ $dataMPelayanan->propinsi }}" readonly>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kota/Kab. Adm</td>
                                    <td>
                                        <div class="input-group">
                                            <input type="text" style="text-transform:uppercase" value="{{ $dataMPelayanan->kota }}" class="form-control" readonly>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kecamatan</td>
                                    <td>
                                        <div class="input-group">
                                            <input type="text" style="text-transform:uppercase" value="{{ $dataMPelayanan->kecamatan }}" class="form-control"  readonly>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kelurahan</td>
                                    <td>
                                        <div class="input-group">
                                            <input type="text" style="text-transform:uppercase" value="{{ $dataMPelayanan->kelurahan }}" class="form-control"  readonly>
                                        </div>
                                    </td>
                                </tr> 
                            </div>
                        </div>
                        
                        <h4>III. Jenis Pajak :</h4>
                        <div class="row klasifikasi">
                            <div class="col-md-12" style="margin-top: 9px;">
                                <tr>
                                    <td>Jenis Pajak</td>
                                    <td>
                                        <div class="input-group">
                                            @foreach($jenisPajak as $jns_pjk)
                                            <input type="text" style="text-transform:uppercase" value="{{ $jns_pjk->nama_pajak }}" class="form-control"  readonly>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                            </div>
                        </div>

                        <h4>IV. Jenis Pelayanan :</h4>
                        <div class="row klasifikasi">
                            <div class="col-md-12" style="margin-top: 9px;">
                                <tr>
                                    <td>Jenis Pelayanan</td>
                                    <td>
                                        <div class="input-group">
                                            @foreach($jenis_pelayanan as $jns_pel)
                                            <input type="text" style="text-transform:uppercase" value="{{ $jns_pel->nama }}" class="form-control"  readonly>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                            </div>
                        </div>

                        <h4>V. Jenis Sub Pelayanan :</h4>
                        <div class="row klasifikasi">
                            <div class="col-md-12" style="margin-top: 9px;">
                                <tr>
                                    <th width="150">Jenis Sub Pelayanan</th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                            <input type="text" style="text-transform:uppercase" value="{{ $jenis_sub_pelayanan[0]['nm_pelayanan_detail'] }}" class="form-control"  readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </div>
                        </div>

                        <h4>VI. Data Pendukung</h4>
                        <hr>
                            <div class="col-black">
                                <h6>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Lampiran Data yang Anda Upload</h6><br>
                            </div>
                            @foreach ($dataPendukung as $pendukung)
                            <div class="row clearfix data-pendukung">

                            @if($PelayananMutasiSP2D)
                                <div id="mutasi">
                                    <div class="col-xs-1" align="center">
                                        <?php
                                            $src = asset('images/no-image.jpg');
                                            $href = '';
                                        ?>
                                        @if($PelayananMutasiSP2D && $pendukung->ext == '.pdf')
                                            <?php $src = url('images/pdf.png') ?>
                                            <a href="{{ url('wp/'.$slug.'/downloadMutasi/'. $pendukung->file_name.'/'.$nik_npwp_kehakiman.'/'.$global) }}" class="download-link" style="color: blue; cursor: pointer;margin-left:21px;">{{ $pendukung->file_name }}</a>
                                        @else($PelayananMutasiSP2D && $pendukung->ext != '.pdf')
                                            <?php $src = "http://10.15.90.96/assets/LOGO%20BAPENDA-01.png"; ?>
                                            <a href="{{ url('wp/'.$slug.'/downloadMutasi/'. $pendukung->file_name.'/'.$nik_npwp_kehakiman.'/'.$global) }}" class="download-link" style="color: blue; cursor: pointer;margin-left:21px;">{{ $pendukung->file_name }}</a>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <div id="objekBaru">
                                    <div class="col-xs-1" align="center">
                                        <?php
                                            $src = asset('images/no-image.jpg');
                                            $href = '';
                                        ?>
                                        @if($pendukung->ext == '.pdf')
                                            <?php $src = url('images/pdf.png') ?>
                                            <?php $href = url('wp/'.$slug.'/download_dokumen_sp2d/'. str_replace('/', '+', $pendukung->file_name)."/".$nik_npwp_kehakiman."/".$global) ?>
                                        @else
                                            <?php $src = "http://10.15.90.96/assets/LOGO%20BAPENDA-01.png"; ?>
                                            <?php $href = url('wp/'.$slug.'/download_dokumen_sp2d/'. str_replace('/', '+', $pendukung->file_name)."/".$nik_npwp_kehakiman."/".$global) ?>                                      
                                        @endif
                                        <img src="{{$src}}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung{{$pendukung->id_template_dok_pel}}"
                                        style="max-width: 40%; max-height: 40px; cursor: pointer;"
                                        onclick="upload_dokumen_pendukung('{{$pendukung->id_template_dok_pel}}');">
                                    </div>

                                    <div class="col-xs-11">
                                        @if($pendukung->ket_optional == 1)
                                            <p class="m-b-10 font-bold"> {{$pendukung->lampiran_dokumen}} {{$pendukung->nm_sub_detail}} <span class="col-red">*</span>  </p> 
                                        @else
                                            <p class="m-b-10 font-bold"> {{$pendukung->lampiran_dokumen}}  </p> 
                                        @endif
                                        @if($pendukung->file_name != 'NULL')
                                            <span id="filename-dokumen-pendukung{{$pendukung->id_template_dok_pel}}"><a href="{{$href}}" target="_blank">{{$pendukung->file_name}}</a></span> 
                                        @endif
                                    </div>
                                </div>
                            @endif

                            </div>
                            @endforeach
                        <hr>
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

<!-- Alert Hack -->
<div class="modal fade" id="modal-alert" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{asset('images/warning.png')}}"><br>
                <h3>Perhatian!</h3>
                <p>"Kolom bertanda () harus diisi!"</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
 @endsection



@push('style')
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<!-- DateTime Picker -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
@endpush


@push('script')
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<!-- Moment Plugin JS -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<!-- DateTime Picker -->
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<script>
    $( document ).ready( togglePemohon );


    function jenis_pajak_change_handler(obj) {
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `{{ url('wp/pelayanan/get_list_layanan/${obj.value}') }}`,
            success: function(data) {
                let pelayananDropdown = $("#pelayananid");

                pelayananDropdown.empty();

                pelayananDropdown.append($("<option />").val("").text("--- Pilih Jenis Pelayanan ---"));
                data.map((pelayanan) => {
                    pelayananDropdown.append($("<option />").val(pelayanan.id_jns_pelayanan).text(pelayanan.nama));
                });
                pelayananDropdown.selectpicker('refresh');
            },
            error: function(err) {
                swal("Oops", `Gagal mengambil data jenis layanan: ${err.responseJSON.message}`, 'error');
            }
        });
    }


    function upload_dokumen_pendukung(id) {
        $("#imagedokumenpendukung" + id).trigger("click");
        $("#imagedokumenpendukung" + id).change(function() {
            readURL(this, id)
            // console.log(id);
        })
    }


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


    /*function readURL(input, id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                filename = $('#imagedokumenpendukung' + id).val();
                //console.log(filename);
                var parts = filename.split('.');
                alert(parts);
                var ext = parts[parts.length - 1];
                alert(ext);
                if (!isImage(ext)) {
                    alert('file yang di input tidak betul.')
                    $('#imagedokumenpendukung' + id).val('');
                    $('#display-image-dokumen-pendukung' + id).attr('src', "{{asset('images/no-image.jpg')}}");
                    //console.log("masuk disini");
                } else {
                    if (input.files[0].size > 1048576) {
                        swal("Perhatian", "File yang di input tidak boleh lebih dari 1MB.", "error");
                    } else
                    {
                        //alert("masuk disni");
                        filename = $('#imagedokumenpendukung' + id).val();
                        //alert("Bismilah");
                        //alert(filename);
                        console.log(filename);
                        $('#filename-dokumen-pendukung' + id).html(filename);
                    }
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    */

    

    
    $('#nikpemohon').inputmask('9999999999999999');
    $('#npwppemohon').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });
    
    
    function isNumberKey(evt)
    {
        var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;

        return true;
    }

    function togglePemohon() {
        let jnsPemohon = $("#kriteria_wp").val();
        $('#divnikpemohon').show();
        $('#divnpwppemohon').hide();
        if(jnsPemohon === '0') {
            $('#nikpemohon').prop('required',true);
            $('#npwppemohon').prop('required',false);
        } else {
            $('#divnpwppemohon').show();
            $('#divnikpemohon').hide();
            $('#nikpemohon').prop('required',false);
            $('#npwppemohon').prop('required',true);
        };
    }


    $(function() {
        $('#tgl_penyerahan').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            clearButton: true,
            weekStart: 1,
            time: false
        });

        $('#nikpembeli').inputmask('99.99.99.999999.9999', { placeholder: '__.__.__.______.____' });
        $('#npwppembeli').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });

        $('#form-pelayanan').validate({
            ignore: "",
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
                $('#modal-alert').modal('show');
            },
            submitHandler: function(form){
                $('#modal-loader').modal({backdrop: 'static', keyboard: false});
                form.submit();
            }
        });
    });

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

</script>
@endpush
