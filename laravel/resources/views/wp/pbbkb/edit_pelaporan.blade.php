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


    #refSptpdDesktripsi {
        border: 4px solid red;
        border-collapse: collapse;
    }

</style>

@endpush

@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">SURAT PEMBERITAHUAN PAJAK DAERAH (SPTPD) - PBB-KB</h1>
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

                <form action="/wp/pbbkb/update-pelaporan/{{$m_sptpd_sp2d->id}}" method="post" enctype="multipart/form-data" id="form-pelaporan-pbbkb">
                    @csrf

                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="150">Tahun Pajak<span style="color: red;">*</span></th>
                            <td>
                                <div class="input-group m-b-0">
                                    <select name="tahunpajak" class="form-control show-tick" id="tahun-pajak-pelaporan" required>
                                        <option value disabled>--Pilih Tahun Pajak--</option>
                                        @for($date = '2014'; $date <= date('Y'); $date++)
                                            <option value="{{ $date }}" {{($m_sptpd_sp2d->tahunpajak==$date) ? "selected":"disabled"}}>
                                                {{ $date }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Masa Pajak<span style="color: red;">*</span> </th>
                            <td>
                                <div class="input-group m-b-0">
                                    <select name="masapajak" class="form-control show-tick" id="masa-pajak-pelaporan" required>
                                        <option value disabled>--Pilih Masa Pajak--</option>
                                        @foreach(bulan() as $key => $value)
                                            <option value="{{$key}}" {{($m_sptpd_sp2d->masapajak==$key) ? "selected":"disabled"}}>{{$value}}</option>
                                        @endforeach
                                    </select>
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

                    <h4>II. Diisi Oleh Pengusaha PBB-KB :</h4>

                    <div class="row klasifikasi">
                        <div class="col-md-2">
                            <h4>Klasifikasi Usaha</h4>
                        </div>
                        <div class="col-md-10" style="margin-top: 10px;">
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
                        @foreach ($fasilitas as $fasilitas_object)
                        <tr>
                            <td>{{ $fasilitas_object->nama }}</td>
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

                    @foreach ($refSptpdPbbkbs as $refSptpdPbbkb)
                        <div class="panel-group" id="pbbkb_accordion_edit_<?= $refSptpdPbbkb->id ?>" role="tablist" aria-multiselectable="true">
                            <div class="panel panel-primary">
                                <div class="panel-heading" role="tab" id="pbbkb_headingOne_edit<?= $refSptpdPbbkb->id ?>">
                                    <h4 class="panel-title">
                                        <a role="button" data-toggle="collapse" data-parent="#pbbkb_accordion_edit_<?= $refSptpdPbbkb->id ?>" href="#pbbkb_collapseOne_edit<?= $refSptpdPbbkb->id ?>" aria-expanded="false" aria-controls="collapseOne_<?= $refSptpdPbbkb->id ?>" class="collapsed">
                                            {{ $refSptpdPbbkb->deskripsi }}
                                        </a>
                                    </h4>
                                </div>
                                <div id="pbbkb_collapseOne_edit<?= $refSptpdPbbkb->id ?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="pbbkb_headingOne_edit<?= $refSptpdPbbkb->id ?>" aria-expanded="false">
                                    <div class="panel-body">
                                        <span class="font-italic">Tarif Pajak PBBKB {{$refSptpdPbbkb->tarifpajak}} %</span>
                                        <input type="hidden" id="tarifPajak-edit-pelaporan{{$refSptpdPbbkb->id}}" value="{{$refSptpdPbbkb->tarifpajak}}">

                                        <table class="table table-bordered table-striped table-hover" style="width: 80%; margin-left: 13%;">
                                           <tr>
                                               <th width="300">Pembayaran Dari :</th>
                                               <th>Volume (Lt)</th>
                                               <th>DPP (Rupiah)</th>
                                               <th>PBBKB (Rupiah)</th>
                                           </tr>

                                           @php
                                               $sumVolume = 0;
                                               $sumDpp = 0;
                                               $sumPbbkb = 0;
                                           @endphp

                                           @foreach ($array_pembayarans[$refSptpdPbbkb->id] as $data_pembayaran)
                                            @php
                                                $sumVolume += $data_pembayaran->volume;
                                                $sumDpp    += $data_pembayaran->dpp;
                                                $sumPbbkb  += $data_pembayaran->pbbkb;
                                            @endphp
                                           <tr>
                                               <td> {{ $data_pembayaran->rownum }} ) {{ $data_pembayaran->nama }} </td>
                                               <td>
                                                   <div class="input-group m-b-0">
                                                       <div class="form-line">
                                                           <input name="volume{{$refSptpdPbbkb->id}}{{$data_pembayaran->rownum}}" id="volume-edit-pelaporan{{$refSptpdPbbkb->id}}{{$data_pembayaran->rownum}}" class="form-control currency" onKeyPress="return isNumberKey(event);" onkeyup="sumVolume()" value="{{ $data_pembayaran->volume }}" type="text">
                                                       </div>
                                                   </div>
                                               </td>
                                               <td>
                                                   <div class="input-group m-b-0">
                                                       <div class="form-line">
                                                           <input name="dpp{{$refSptpdPbbkb->id}}{{$data_pembayaran->rownum}}" id="dpp-edit-pelaporan{{$refSptpdPbbkb->id}}{{$data_pembayaran->rownum}}" class="form-control currency" onKeyPress="return isNumberKey(event);" onkeyup="sumDpp(this.value, $('#total-dpp-edit-pelaporan{{$refSptpdPbbkb->id}}').val(), {{$refSptpdPbbkb->id}}, {{$data_pembayaran->rownum}})" value="{{ $data_pembayaran->dpp }}"  type="text">
                                                       </div>
                                                   </div>
                                               </td>
                                               <td>
                                                   <div class="input-group m-b-0">
                                                       <div class="form-line">
                                                           <input name="pbbkb{{$refSptpdPbbkb->id}}{{$data_pembayaran->rownum}}" id="pbbkb-edit-pelaporan{{$refSptpdPbbkb->id}}{{$data_pembayaran->rownum}}" class="form-control currency"  onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' onKeyPress="return isNumberKey(event);" value="{{ $data_pembayaran->pbbkb }}" onkeyup="totalPbbkb()" type="text" readonly>
                                                       </div>
                                                   </div>
                                               </td>
                                           </tr>
                                           @endforeach
                                           <tr>
                                              <td>Total</td>
                                              <td>
                                                  <div class="input-group m-b-0">
                                                      <div class="form-line">
                                                          <input class="form-control currency" id="total-volume-edit-pelaporan{{$refSptpdPbbkb->id}}" onKeyPress="return isNumberKey(event);" value="{{ $sumVolume }}" type="text" readonly>
                                                      </div>
                                                  </div>
                                              </td>
                                              <td>
                                                  <div class="input-group m-b-0">
                                                      <div class="form-line">
                                                          <input class="form-control currency" id="total-dpp-edit-pelaporan{{$refSptpdPbbkb->id}}" onKeyPress="return isNumberKey(event);" value="{{ $sumDpp }}" type="text" readonly>
                                                      </div>
                                                  </div>
                                              </td>
                                              <td>
                                                  <div class="input-group m-b-0">
                                                      <div class="form-line">
                                                          <input class="form-control currency" id="total-pbbkb-edit-pelaporan{{$refSptpdPbbkb->id}}" onKeyPress="return isNumberKey(event);" value="{{ $sumPbbkb }}" type="text" readonly>
                                                      </div>
                                                  </div>
                                               </td>
                                           </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                         </div>
                        @endforeach

                    <h4>III Data Pendukung</h4>
                    <hr>
                    @php
                        $href = "";
                    @endphp
                    @foreach ($pendukungs as $pendukung)
                        <div class="row clearfix data-pendukung">
                            <div class="col-xs-3">
                                <?php $src = asset('images/no-image.jpg') ?>
                                @if($pendukung->filelampiran != null)
                                    @if($pendukung->filetype == 'pdf')
                                        <?php $src = url('images/pdf.png') ?>
                                        <?php $href = url('images/WP/'. auth()->user()->nik_npwp_nokehakiman . 'depepe/' . $pendukung->filelampiran) ?>
                                    @else
                                        <?php $src = $href = url('images/WP/'. auth()->user()->nik_npwp_nokehakiman . 'depepe/' . $pendukung->filelampiran) ?>
                                    @endif
                                @endif
                                <img src="{{$src}}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung{{$pendukung->idpendukung}}"
                                style="max-width: 80%; max-height: 80px; cursor: pointer;"
                                 onclick="upload_dokumen_pendukung('{{$pendukung->idpendukung}}');">
                                <input type="file" name="imagedokumenpendukung{{$pendukung->idpendukung}}" id="imagedokumenpendukung{{$pendukung->idpendukung}}" style="display: none;" accept="image/*;capture=camera" />
                            </div>
                            <div class="col-xs-9">
                                <p class="m-b-10 font-bold"> {{$pendukung->deskripsi}} </p>
                                <span id="filename-dokumen-pendukung{{$pendukung->idpendukung}}"><a href="{{$href}}" target="_blank">{{$pendukung->filelampiran}}</a></span>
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

                    <a href="/wp/pbbkb" class="btn btn-lg bg-red waves-effect">Kembali</a>

                    <input type="submit" class="btn btn-lg bg-blue waves-effect pull-right" value="Simpan">

                </form>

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

@push('script')

<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<script>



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

        $('.form-line').removeClass('focused');

        $('#form-pelaporan-pbbkb').validate({
            highlight: function(input) {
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
                swal("Perhatian", "Kolom bertanda (*) harus diisi!\ndan Anda harus menyetujui Syarat dan Ketentuan untuk melanjutkan!", "error");
            },
            submitHandler: function(form) {
                checkValidate(form)
            }
        });

    });

    $(document).on("keyup", ".data-pembayaran", function() {
        var sum = 0;
        $(".data-pembayaran").each(function(){
            sum += clean_number($(this).val());
        });
        $("#dpp").val(sum);

        $("#pajak-terutang").val(sum*{{$tarif_pajak->tarifpajak}}/100);

        perhitunganPajak();
    });

    $(document).on("keyup", "#jumlah-pajak-yang-telah-dibayar", function() {
        perhitunganPajak();
    })

    $(document).on("keyup", "#sanksi-administrasi", function() {
        perhitunganPajak();
    })

    var lengthDataPembayarans = {{ count($array_pembayarans[1]) }}
    var lengthRefSptpd = {{ count($refSptpdPbbkbs) }}

    function sumVolume()
    {
        var total = []
        for (var i = 1; i<=lengthRefSptpd; i++) {
            total[i] = 0
            for (var z = 1; z<=lengthDataPembayarans; z++) {
                total[i] += clean_number($("#volume-edit-pelaporan"+i+z).val())
            }
        }
        for (var i = 1; i<=lengthRefSptpd; i++) {
            $("#total-volume-edit-pelaporan"+i).val(total[i])
        }
    }

    function sumDpp(thisVal, totalDpp, i, z)
    {
        var sumDpp = clean_number(thisVal) + clean_number(totalDpp)
        var tarifPajak = $("#tarifPajak-edit-pelaporan"+i).val()
        var pbbkb = clean_number(thisVal) * tarifPajak / 100
        var pbbkbVal = clean_number($("#pbbkb-edit-pelaporan"+i+z).val(Math.ceil(pbbkb)));

        var total = []
        for (var i = 1; i<=lengthRefSptpd; i++) {
            total[i] = 0
            for (var z = 1; z<=lengthDataPembayarans; z++) {
                total[i] += clean_number($("#dpp-edit-pelaporan"+i+z).val())
            }
        }
        for (var i = 1; i<=lengthRefSptpd; i++) {
            $("#total-dpp-edit-pelaporan"+i).val(total[i])
        }
        totalPbbkb()
    }

    function totalPbbkb()
    {
        var total = []
        for (var i = 1; i<=lengthRefSptpd; i++) {
             total[i] = 0
             for (var z = 1; z<=lengthDataPembayarans; z++) {
                 total[i] += clean_number($("#pbbkb-edit-pelaporan"+i+z).val())
             }
        }
        for (var i = 1; i<=lengthRefSptpd; i++) {
            $("#total-pbbkb-edit-pelaporan"+i).val(total[i])
        }
    }

    function perhitunganPajak() {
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

    function checkValidate(form) {
        var continu = true;
        var lengthDataPembayarans = {{ count($data_pembayarans) }}
        var lengthRefSptpd = {{ count($refSptpdPbbkbs) }}
        for (var i = 1; i <= lengthRefSptpd; i++) {
            for (var z = 1; z <= lengthDataPembayarans; z++) {
            var volume = clean_number($("#volume-edit-pelaporan"+i+z).val())
            var dpp = clean_number($("#dpp-edit-pelaporan"+i+z).val())

            if(volume > 0 && dpp == 0) {
                continu = false;
                $("#dpp-edit-pelaporan"+i+z).focus()
                swal('','Dpp tidak boleh kosong!','warning')
                break;
            } else if (volume == 0 && dpp > 0) {
                continu = false;
                $("#volume-edit-pelaporan"+i+z).focus()
                swal('','Volume tidak boleh kosong!','warning')
                break;
            }

            }
        }
        if( continu == true) {
            $('#modal-loader').modal({backdrop: 'static', keyboard: false});
            form.submit()
        }
    }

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
            reader.readAsDataURL(input.files[0]);
        }
    }

    $('#masa-pajak-detail-pelaporan').on('change', function() {
        var nop = '{{ $object->nop }}';
        var month = this.value;
        var year = $('#tahun-pajak-detail-pelaporan').val();
        var now = Date.now();

        getjJumlahPajakTelahDibayar(nop, month, year);

        $.ajax({
            url: '/wp/pbbkb/'+nop+'/'+month+'/'+year+'/validate_masa_pajak',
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
            url: '/wp/pbbkb/'+nop+'/'+month+'/'+year+'/validate_masa_pajak',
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

    function getjJumlahPajakTelahDibayar(nop, masapajak, tahunpajak) {
        $.ajax({
            url: '/wp/pbbkb/'+ nop + '/' + masapajak + '/' + tahunpajak +'/jumlah-pajak-yang-telah-dibayar',
            type: 'GET',
            dataType: 'json'
        })
        .done(function(data) {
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

    function isNumberKey(evt)
    {
        var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;

        return true;
    }
</script>

@endpush
