@extends('layouts.homebsb')

@push('style')

<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />

<style media="screen">
    .klasifikasi .col-md-2 {
        width: auto !important;
    }

    .data-pendukung .col-xs-3 {
        width: 13% !important;
    }
</style>

@endpush

@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">SURAT PEMBERITAHUAN PAJAK DAERAH (SPTPD) - {{ $title }}</h1>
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

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul style="list-style: none;">
                            @foreach ($errors->all() as $error)
                            <li> {{ $error }} </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/wp/{{$url}}/update_pelaporan/{{$m_sptpd_sp2d->id}}/{{$object->nop}}/{{$masapajak}}/{{$tahunpajak}}" method="post" enctype="multipart/form-data">
                    @csrf

                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="150">Tahun Pajak<span style="color: red;">*</span></th>
                            <td>
                                <div class="row">
                                    <div class="col-md-4">
                                        <select class="form-control show-tick" id="tahun-pajak-detail-pelaporan" name="tahunpajak">
                                            <option value="{{ $tahunpajak }}" selected>{{$tahunpajak}}</option>
                                        </select>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Masa Pajak<span style="color: red;">*</span> </th>
                            <td>
                                <div class="row">
                                    <div class="col-md-4">
                                        <select class="form-control show-tick" id="masa-pajak-detail-pelaporan" name="masapajak">
                                            <option value="{{ $masapajak }}" selected>{{ bulan($masapajak) }}</option>
                                        </select>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </table>

                    <hr>

                    <h4>I. Identitas Wajib Pajak :</h4>

                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="150">Nama Wajib Pajak</th>
                            <td>{{ $object->nama_wp }} </td>
                        </tr>
                        <tr>
                            <th width="150">Alamat Wajib Pajak</th>
                            <td>{{ $object->alamat_wp }}</td>
                        </tr>
                        <tr>
                            <th width="150">NPWPD</th>
                            <td>{{ $object->npwp }}</td>
                        </tr>
                        <tr>
                            <th width="150">NOPD</th>
                            <td>{{ $object->nop }}</td>
                        </tr>
                        <tr>
                            <th width="150">Nama Objek/Usaha</th>
                            <td>{{ $object->unitkerja }}</td>
                        </tr>
                        <tr>
                            <th width="150">Alamat Objek Pajak</th>
                            <td> {{ $object->alamat_op }}</td>
                        </tr>
                    </table>

                    <h4>II. Diisi Oleh Pengusaha {{ $slug }} :</h4>

                    <div class="row klasifikasi">
                        <div class="col-md-2">
                            <h4>Klasifikasi Usaha</h4>
                        </div>
                        <div class="col-md-10" style="margin-top: 9px;">
                            @foreach ($klasifikasis as $klasifikasi)
                                <span class="input-group" style="margin-bottom: 0 !important;">
                                    <input type="radio" name="klasifikasiusaha" value="{{ $klasifikasi->kdklasifikasi }}" {{ $klasifikasi->kdklasifikasi == $object->kdklasifikasi ? 'checked' : 'disabled' }} class="with-gap" id="ig_radio">
                                    <label for="ig_radio"> {{ $klasifikasi->rownum }} {{ $klasifikasi->nama }} </label>
                                </span>
                            @endforeach
                        </div>
                    </div>

                @if(!empty($fasilitas))
                   <h4>Fasilitas</h4>

                    <table class="table table-bordered table-striped table-hover" style="width: 57.5% !important; margin-left: 13%;">
                        <tr>
                            <th width="300">Nama :</th>
                            <th width="500"></th>
                            <th>Satuan</th>
                        </tr>
                        @foreach ($fasilitas as $key => $fasilitas_object)
                        <tr>
                            <td> {{ $fasilitas_object->nama }} </td>
                            <td width="400">
                                <div class="input-group m-b-0">
                                    <div class="form-line">
                                        @if ($fasilitas_object->tipe == "TEXT")
                                            <input class="form-control" name="kodeinfo{{$fasilitas_object->id}}" value="{{$fasilitas_object->nilai}}" type="text">
                                        @else
                                            <input class="form-control currency"  onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' value="{{$fasilitas_object->nilai}}" name="kodeinfo{{$fasilitas_object->id}}" type="text">
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $fasilitas_object->satuan }}</td>
                        </tr>
                        @endforeach
                    </table>
                @else
                @endif

                    <h4>Data Pembayaran</h4>

                    <table class="table table-bordered table-striped table-hover" style="width: 50% !important; margin-left: 13%;">
                        <tr>
                            <th width="300">Pembayaran Dari :</th>
                            <th>Dalam Rupiah (Rp.)</th>
                        </tr>
                        @foreach ($data_pembayarans as $data_pembayaran)
                        <tr>
                            <td> {{ $data_pembayaran->rownum }} ) {{ $data_pembayaran->nama }} </td>
                            <td>
                                <div class="input-group m-b-0">
                                    <div class="form-line">
                                        <input type="hidden" name="kdfasilitas" value="{{ $data_pembayaran->kdfasilitas }}">
                                        <input class="form-control currency data-pembayaran" name="datapembayaran{{$data_pembayaran->rownum}}" onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' value="{{$data_pembayaran->jumlah}}" type="text">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </table>

                    <table class="table table-bordered table-striped table-hover" style="width: 50% !important; margin-left: 13%;">

                        <tr>
                            <th width="300">Dasar Pengenaan Pajak (DPP)</th>
                            <td>
                                <div class="input-group m-b-0">
                                    <div class="form-line">
                                        <input id="dpp" class="form-control currency" name="dasarpengenaanpajak" onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value="' value="{{ $m_sptpd_sp2d->dpp }}" type="text" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="300">Pajak Terutang ({{$tarif_pajak->tarifpajak}}% X DPP)</th>
                            <td>
                                <div class="input-group m-b-0">
                                    <div class="form-line">
                                        <input type="hidden" name="tarifpajak" value="{{$tarif_pajak->tarifpajak}}">
                                        <input id="pajak-terutang" class="form-control currency" name="pajakterutang"  onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' value="{{ $m_sptpd_sp2d->dpp * $tarif_pajak->tarifpajak / 100}}" type="text" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="300">Sanksi Administrasi</th>
                            <td>
                                <div class="input-group m-b-0">
                                    <div class="form-line">
                                        <input id="sanksi-administrasi" class="form-control currency" name="sanksiadministrasi"  onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' value="{{ $m_sptpd_sp2d->sanksiadministrasi }}" type="text">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="300">Jumlah Pajak Yang Telah Dibayar</th>
                            <td>
                                <div class="input-group m-b-0">
                                    <div class="form-line">
                                        <input class="form-control currency" id="jumlah-pajak-yang-telah-dibayar" name="jumlahpajakyangtelahdibayar" onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' value="{{ $m_sptpd_sp2d->pajaksudahbayar }}" type="text">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="300">Pajak Kurang Bayar</th>
                            <td>
                                <div class="input-group m-b-0">
                                    <div class="form-line">
                                        <input id="pajak-kurang-bayar" class="form-control currency" name="pajakkurangbayar"  onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' value="{{ $m_sptpd_sp2d->pajakkurangbayar }}"  type="text"  readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="300">Pajak Lebih Bayar</th>
                            <td>
                                <div class="input-group m-b-0">
                                    <div class="form-line">
                                        <input id="pajak-lebih-bayar" class="form-control currency" name="pajaklebihbayar"  onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' value="{{ $m_sptpd_sp2d->pajaklebihbayar }}"  type="text" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="300">Pajak Yang Harus Dibayar</th>
                            <td>
                                <div class="input-group m-b-0">
                                    <div class="form-line">
                                        <input id="pajak-yang-harus-dibayar" class="form-control currency" name="pajakyangharusdibayar"  onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' value="{{ $m_sptpd_sp2d->pajakkurangbayar }}"  type="text" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </table>

                    <h4>III Data Pendukung</h4>

                    <hr>

                    @php
                        $folder = auth()->user()->nik_npwp_nokehakiman.'depepe';
                    @endphp

                        @foreach ($data_pendukungs as $data_pendukung)
                            <div class="row clearfix data-pendukung">
                                <div class="col-xs-3">
                                    @if ($data_pendukung->filelampiran)
                                        <img src="{{ url('/images/WP/'.$folder.'/'.$data_pendukung->filelampiran) }}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung{{$data_pendukung->id}}" style="max-width: 80%; max-height: 80px; cursor: pointer;" onclick="upload_dokumen_pendukung('{{$data_pendukung->id}}');">
                                    @else
                                        <img src="{{ asset('/images/no-image.jpg') }}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung{{$data_pendukung->id}}" style="max-width: 80%; max-height: 80px; cursor: pointer;" onclick="upload_dokumen_pendukung('{{$data_pendukung->id}}');">
                                    @endif
                                        <input type="file" name="imagedokumenpendukung{{$data_pendukung->id}}" id="imagedokumenpendukung{{$data_pendukung->id}}" style="display: none;" accept="image/*;capture=camera" />
                                </div>
                                <div class="col-xs-9">
                                    <p class="m-b-10 font-bold"> {{$data_pendukung->deskripsi}} </p>
                                    <p> {{$data_pendukung->filelampiran}} </p>
                                    <span id="filename-dokumen-pendukung{{$data_pendukung->idpendukung}}"> </span>
                                </div>
                            </div>
                        @endforeach

                    <div class="row">
                        <div class="col-md-1">
                            <p class="font-bold">Syarat dan Ketentuan</p>
                        </div>
                        <div class="col-md-10">
                            <blockquote style="font-size: 15px;">
                                Demikian formulir ini diisi dengan sebenar-benarnya dan apabila terdapat ketidak benaran dalam <br> memenuhi kewajiban pengisian SPTPD ini,
                                saya bersedia dikenakan sanksi sesuai Peraturan <br> Daerah yang berlaku.
                            </blockquote>
                            <input type="checkbox" name="agree" class="filled-in" id="agree" required>
                            <label for="agree">Saya setuju dengan pernyataan diatas</label>
                        </div>
                    </div>

                    <div class="col-red" style="margin-left: 60px;">
                        <p>Catatan:</p>
                        <ul style="list-style: none;">
                            <li>1. * Wajib diisi</li>
                        </ul>
                    </div>

                    <hr>

                    <a href="/wp/{{$url}}" class="btn btn-lg bg-red waves-effect">Kembali</a>

                    <input id="submit" type="submit" class="btn btn-lg bg-blue waves-effect pull-right" value="Simpan">

                </form>

            </div>
        </div>
    </div>
</div>
@endsection

@push('script')

<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>

<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>

<script>


    $(document).on("keyup", ".data-pembayaran", function() {
        var sum = 0;
        $(".data-pembayaran").each(function(){
            sum += clean_number($(this).val());
        });
        $("#dpp").val(sum);

        $("#pajak-terutang").val(sum*{{$tarif_pajak->tarifpajak}}/100);

        perhitungan_pajak();
    });

    $(document).on("keyup", "#jumlah-pajak-yang-telah-dibayar", function() {
        perhitungan_pajak();
    })

    $(document).on("keyup", "#sanksi-administrasi", function() {
        perhitungan_pajak();
    })

    function perhitungan_pajak() {
        var pajakTerutang = clean_number($("#pajak-terutang").val());
        var jumlahPajakYangTelahDibayar = clean_number($("#jumlah-pajak-yang-telah-dibayar").val());
        var sanksiAdministrasi = clean_number($("#sanksi-administrasi").val());
        var kurangBayar = (pajakTerutang+sanksiAdministrasi)-jumlahPajakYangTelahDibayar;
        var lebihBayar = jumlahPajakYangTelahDibayar-(pajakTerutang+sanksiAdministrasi);
        $("#pajak-kurang-bayar").val(Math.max(0, kurangBayar));
        $("#pajak-lebih-bayar").val(Math.max(0, lebihBayar));
        $("#pajak-yang-harus-dibayar").val(Math.max(0, kurangBayar));
    }

    function clean_number(numb)
    {
        var x = parseInt(String(numb).replace(/\./gi, ''));
        if (x > 0) {
            return x;
        } else {
            return 0;
        }
    }

    $(function() {

        $('.currency').inputmask('decimal', {
            'alias': 'numeric',
            'groupSeparator': '.',
            'autoGroup': true,
            'digits': 0,
            'radixPoint': ",",
            'digitsOptional': false,
            'allowMinus': false
        });

        // $('.currency').blur(
        //     function(event) {
        //         if($('.currency').val()) {
        //             return $('.currency').val(0);
        //         } else {
        //             return $('.currency').val();
        //         }
        //     }
        // )

        // $('.currency').on('focus', function() {
        //     if($(this).val(0)) {
        //         return $(this).val();
        //     }
        // })
        //

    $('.form-line').removeClass('focused');

    $("#submit").click(function() {
             if($("#agree")[0].checked == false) {
                alert("Anda Harus Menyetujui Untuk Melanjutkan");
                return false;
             }
        });
    });

    function upload_dokumen_pendukung(id) {
        $("#imagedokumenpendukung" + id).trigger("click");
        $("#imagedokumenpendukung" + id).change(function() {
            readURL(this, id)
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
                        }  else {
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

    $('#masa-pajak-detail-pelaporan').on('change', function() {
        var nop = '{{ $object->nop }}';
        var month = this.value;
        var year = $('#tahun-pajak-detail-pelaporan').val();
        var now = Date.now();

        get_jumlah_pajak_yang_telah_dibayar(nop, month, year);

        $.ajax({
            url: '/wp/{{$url}}/'+nop+'/'+month+'/'+year+'/validate_masa_pajak',
            type: 'GET',
            dataType: 'json',
        })
        .done(function(data) {
            if(data.laporan > 0) {
             $('#masa-pajak-detail-pelaporan').val(0).trigger("change")
             $('#tahun-pajak-detail-pelaporan').val(0).trigger("change")
             $('li.selected').removeClass('selected');
             alert('Masa Pajak telah dilaporkan');
          }
        })
        .fail(function(data) {
            console.log(data);
        });

        var result = new Date(year, month - 1, '01');

        if(month == 0) {
            $("#jumlah-pajak-yang-telah-dibayar").val(0)
        }

        if (result >= now) {
            this.value = 0;
            $('li.selected').removeClass('selected');
            alert('Anda tidak bisa memilih masa pajak lebih dari bulan Sekarang');
        }
    });

    $('#tahun-pajak-detail-pelaporan').on('change', function() {
        var nop = '{{ $object->nop }}';
        var month = $('#masa-pajak-detail-pelaporan').val();
        var year = this.value;
        var now = Date.now();

        $.ajax({
            url: '/wp/{{$url}}/'+nop+'/'+month+'/'+year+'/validate_masa_pajak',
            type: 'GET',
            dataType: 'json',
        })
        .done(function(data) {
            if(data.laporan > 0) {
             $('#masa-pajak-detail-pelaporan').val(0).trigger("change")
             $('#tahun-pajak-detail-pelaporan').val(0).trigger("change")
             $('li.selected').removeClass('selected');
             alert('Masa Pajak telah dilaporkan');
          }
        })
        .fail(function(data) {
            console.log(data);
        });

        var result = new Date(year, month - 1, '01');

        if(year == 0) {
            $("#jumlah-pajak-yang-telah-dibayar").val(0)
        }

        if (result >= now) {
            this.value = 0;
            $('li.selected').removeClass('selected');
            alert('Anda tidak bisa memilih masa pajak lebih dari bulan Sekarang');
         }
    })

    function get_jumlah_pajak_yang_telah_dibayar(nop, masapajak, tahunpajak) {
        $.ajax({
            url: '/wp/{{$url}}/'+ nop + '/' + masapajak + '/' + tahunpajak +'/jumlah-pajak-yang-telah-dibayar',
            type: 'GET',
            dataType: 'json'
        })
        .done(function(data) {
            console.log(data)
           $("#jumlah-pajak-yang-telah-dibayar").val(data.jumlahbayar);
        })
        .fail(function(data) {
            console.log(data);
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
</script>

@endpush
