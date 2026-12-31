<?php
use App\Helpers\MyHelper;
?>
@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">SURAT PEMBERITAHUAN PAJAK DAERAH (SPTPD) - {{ $title }}</h1>
    </div>
</div>
@endsection

@section('content')
@include('common.status')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h3 style="text-align: center; font-size: 25px; padding-bottom: 50px;">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>
                    BADAN PENDAPATAN DAERAH <br>
                    <span style="font-size: 19px; margin-top: 10px; display: inline-block;">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</span>
                </h3>
                <hr>
                @include('common.errors')
                <form action=<?= url("/wp/{$slug}/add_detail_pelaporan/{$object->nop}") ?>  method="post" enctype="multipart/form-data" id="form-pelaporan">
                    @csrf
                    <table class="table table-bordered table-hover">
                        <tr>
                            <th width="150">Tahun Pajak <span style="color: red;">*</span></th>
                            <td>
                                <div class="input-group m-b-0">
                                    <select name="tahunpajak" class="form-control show-tick" id="tahun-pajak-pelaporan" required>
                                        <option value selected>--Pilih Tahun Pajak--</option>
                                        @for($date = '2014'; $date <= date('Y'); $date++)
                                            @php
                                            $selected = old('tahunpajak') == $date ? "selected" : '';
                                            @endphp
                                            <option {{$selected}} value="{{ $date }}"> {{ $date }} </option>
                                        @endfor
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Masa Pajak <span style="color: red;">*</span> </th>
                            <td>
                                <div class="input-group m-b-0">
                                    <select name="masapajak" class="form-control show-tick" id="masa-pajak-pelaporan" required>
                                        <option value selected>--Pilih Masa Pajak--</option>
                                        @foreach(bulan() as $key => $value)
                                            @php
                                            $selected = old('masapajak') == $key ? "selected" : '';
                                            @endphp
                                            <option {{$selected}} value="{{$key}}">{{$value}}</option>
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
                            <td>{{ $object->nama_op }}</td>
                        </tr>
                        <tr>
                            <th width="150">Alamat Objek Pajak</th>
                            <td> {{ $object->alamat_op }}</td>
                        </tr>
                    </table>

                    <h4>II. Diisi Oleh Pengusaha {{ ucfirst($slug) }} :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-2">
                            <h4>Klasifikasi Usaha</h4>
                        </div>
                        <div class="col-md-10" style="margin-top: 9px;">
                            @foreach ($klasifikasis as $klasifikasi)
                            <span class="input-group" style="margin-bottom: 0 !important;">
                                <input type="radio" name="klasifikasiusaha" value="{{ $klasifikasi->key_db }}" {{ $klasifikasi->key_db == $object->kdklasifikasi ? 'checked' : 'disabled' }} class="with-gap" id="ig_radio">
                                <label for="ig_radio"> {{ $klasifikasi->rownum }} {{ $klasifikasi->nm_sub_pajak }} </label>
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @if(count($infosptpd) > 0)
                    <h4>Fasilitas</h4>
                    <div class="row clearfix">
                        <div class="col-md-8 col-md-offset-2">
                            <table class="table table-bordered table-striped table-hover">
                                <tr>
                                    <th width="300">Nama :</th>
                                    <th></th>
                                    <th>Satuan</th>
                                </tr>
                                @foreach ($infosptpd as $fasilitas_object)
                                @php
                                $mandatory = $fasilitas_object->mandatory == 1 ? ' <span style="color: red;">*</span>' : '';
                                $required = $fasilitas_object->mandatory == 1 ? "required" : "";
                                @endphp
                                <tr>
                                    <td> {!! $fasilitas_object->nama.$mandatory !!}</td>
                                    <td>
                                        <div class="input-group m-b-0">
                                            <div class="form-line">
                                                @if ($fasilitas_object->tipe == "TEXT")
                                                    <input class="form-control" name="kodeinfo{{$fasilitas_object->id}}" type="text" placeholder="ex: Komputer" {{$required}}>
                                                @else
                                                    <input class="form-control currency"  onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' value="0" name="kodeinfo{{$fasilitas_object->id}}" type="text">
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $fasilitas_object->satuan }}</td>
                                </tr>
                                @endforeach
                            </table>
                        </div>
                    </div>
                    @endif

                    <h4>Data Pembayaran</h4>
                    <div class="row clearfix">
                        <div class="col-md-8 col-md-offset-2">
                            <table class="table table-bordered table-striped table-hover">
                                <tr>
                                    <th width="300" colspan="2">Pembayaran Dari :</th>
                                    <th>Dalam Rupiah (Rp.)</th>
                                </tr>
                                @php $key = 1 @endphp
                                @foreach ($omsets as $group => $groupOmset)
                                    @foreach ($groupOmset as $namaGroup => $group)
                                        @foreach ($group as $indexOmset => $omset)
                                            @php
                                            $isGrouping = ($omset->nm_lookup != $namaGroup && $indexOmset == 0)
                                            @endphp
                                            @if ($isGrouping)
                                                <tr>
                                                    <td style="width: 10px;">{{$key}})</td>
                                                    <td colspan="2"> {{ $namaGroup }} </td>
                                                </tr>
                                            @endif
                                            <tr>
                                                <td style="width: 10px;">{{ $omset->nm_lookup != $namaGroup ? "" : $key.')' }}</td>
                                                <td>{{ $omset->nm_lookup }} </td>
                                                <td>
                                                    <div class="input-group m-b-0">
                                                        <div class="form-line">
                                                            <input class="form-control currency data-pembayaran"  name="datapembayaran[{{$omset->id_param}}]" value="{{ old("datapembayaran.$omset->id_param", 0) }}" onKeyPress="return isNumberKey(event);"  onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' type="text">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                        @php $key++ @endphp
                                    @endforeach
                                @endforeach
                            </table>
                            <table class="table table-bordered table-striped table-hover">
                                <tr>
                                    <th width="300">Dasar Pengenaan Pajak (DPP)</th>
                                    <td>
                                        <div class="input-group m-b-0">
                                            <div class="form-line">
                                                <input id="dpp" class="form-control currency" name="dasarpengenaanpajak" value="{{ old('dasarpengenaanpajak', 0) }}" onKeyPress="return isNumberKey(event);" onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value="' type="text" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="300">Pajak Terutang ({{$tarifpajak}}% X DPP)</th>
                                    <td>
                                        <div class="input-group m-b-0">
                                            <div class="form-line">
                                                <input type="hidden" name="tarifpajak" value="{{$tarifpajak}}">
                                                <input id="pajak-terutang" class="form-control currency" name="pajakterutang" value="{{ old('pajakterutang',0) }}" onKeyPress="return isNumberKey(event);" onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' type="text" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="300">Sanksi Administrasi</th>
                                    <td>
                                        <div class="input-group m-b-0">
                                            <div class="form-line">
                                                <input id="sanksi-administrasi" class="form-control currency" name="sanksiadministrasi" value="{{ old("sanksiadministrasi",0) }}" onKeyPress="return isNumberKey(event);"  onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' type="text">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="300">Jumlah Pajak Yang Telah Dibayar</th>
                                    <td>
                                        <div class="input-group m-b-0">
                                            <div class="form-line">
                                                <input id="jumlah-pajak-yang-telah-dibayar" class="form-control currency" name="jumlahpajakyangtelahdibayar"  value="{{ old("jumlahpajakyangtelahdibayar", 0) }}" onKeyPress="return isNumberKey(event);"  onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' type="text">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="300">Pajak Kurang Bayar</th>
                                    <td>
                                        <div class="input-group m-b-0">
                                            <div class="form-line">
                                                <input id="pajak-kurang-bayar" class="form-control currency" name="pajakkurangbayar" value="{{ old("pajakkurangbayar", 0) }}"  onKeyPress="return isNumberKey(event);"   onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""'  type="text" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="300">Pajak Lebih Bayar</th>
                                    <td>
                                        <div class="input-group m-b-0">
                                            <div class="form-line">
                                                <input id="pajak-lebih-bayar" class="form-control currency" name="pajaklebihbayar" value="{{ old("pajaklebihbayar", 0) }}" onKeyPress="return isNumberKey(event);"   onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""'  type="text" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="300">Pajak Yang Harus Dibayar</th>
                                    <td>
                                        <div class="input-group m-b-0">
                                            <div class="form-line">
                                                <input id="pajak-yang-harus-dibayar" class="form-control currency" name="pajakyangharusdibayar" value="{{ old("pajakyangharusdibayar", 0) }}" onKeyPress="return isNumberKey(event);"   onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' type="text" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <h4>III Data Pendukung</h4>
                    <hr>
                    @foreach ($pendukungs as $data_pendukung)
                        @php
                        $required = $data_pendukung->ket_optional == '1' ? 'required = "required"' : '';
                        $required_span = $data_pendukung->ket_optional == '1' ? '<span class="col-red">*</span>' : '';
                        @endphp
                        <div class="row clearfix data-pendukung">
                            <div class="col-xs-1">
                                <img src="{{ asset('images/no-image.jpg') }}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung{{$data_pendukung->id_template_dok_pel}}" style="max-width: 80%; max-height: 80px; cursor: pointer;" onclick="upload_dokumen_pendukung('{{$data_pendukung->id_template_dok_pel}}');">
                                <input type="file" name="imagedokumenpendukung[{{$data_pendukung->id_template_dok_pel}}]" id="imagedokumenpendukung{{$data_pendukung->id_template_dok_pel}}" style="display: none;" accept="image/*;capture=camera" />
                            </div>
                            <div class="col-xs-9">
                                <a href="javascript:void(0);" onclick="upload_dokumen_pendukung('{{$data_pendukung->id_template_dok_pel}}');">
                                    {{$data_pendukung->lampiran_dokumen}}  {{$data_pendukung->data_pendukung}}</a> {!! $required_span !!}</p>
                                <span id="filename-dokumen-pendukung{{$data_pendukung->id_template_dok_pel}}"> </span>
                            </div>
                        </div>
                    @endforeach
                    <div class="row">
                        <div class="col-md-2">
                            <p class="font-bold">Syarat dan Ketentuan</p>
                        </div>
                        <div class="col-md-8 col-sm-10">
                        <div style="height: 200px; overflow-y: scroll; font-size: 11px; text-align: justify;">
                            <p>
                                BERDASARKAN PERMOHONAN AKUN PAJAK ONINE YANG SAYA AJUKAN DAN DATA/INFORMASI/ KETERANGAN YANG TELAH SAYA ISI SERTA JELASKAN DALAM FORMULIR REGISTRASI APLIKASI PAJAK ONLINE (UNTUK SELANJUTNYA DISEBUT SEBAGAI DATA), MAKA DENGAN INI SAYA MENYATAKAN SEBAGAI BERIKUT: <br>
                                <ol>
                                    <li>BAHWA SAYA MEMBERIKAN DATA DALAM KEADAAN SEHAT JASMANI DAN ROHANI DAN TIDAK DALAM KONDISI DIPAKSA;</li>
                                    <li>BAHWA SAYA ADALAH ORANG YANG BERHAK DAN BERWENANG DALAM MEMBERIKAN DATA;</li>
                                    <li>BAHWA DATA ADALAH BENAR DAN SAH DAN DAPAT DIPERTANGGUNGJAWABKAN KEBENARAN DAN KESAHIANNYA;</li>
                                    <li>BAHWA TANAH YANG DIMOHONKAN TIDAK ADA PERMASALAHAN DAN TIDAK DALAM SENGKETA KEPEMILIKAN DENGAN PIHAK MANAPUN, BAIK SENGKETA TERHADAP SUBYEK PEMEGANG HAK, MAUPUN OBYEK HAK, TANDA-TANDA BATAS ATAU TANAMAN/BANGUNAN YANG ADA DIATAS TANAH TERSEBUT;</li>
                                    <li>BAHWA AKAN MENGIKUTI SEMUA KETENTUAN YANG ADA PADA PELAYANAN YANG DIBERIKAN;</li>
                                    <li>BAHWA DATA TIDAK MELANGGAR PERATURAN PERUNDANG-UNDANGAN YANG BERLAKU;</li>
                                    <li>BAHWA DATA TELAH DIISI DENGAN CARA DAN PROSEDUR YANG BENAR DAN TIDAK TERJADI KESALAHAN APAPUN TERMASUK TETAPI TIDAK TERBATAS ATAS KESALAHAN PENULISAN, DALAM BENTUK DAN CARA APAPUN;</li>
                                    <li>BAHWA SAYA MENYADARI BAHWA APAPUN YANG DIKELUARKAN OLEH INSTANSI YANG DIMOHON BERDASARKAN PERMOHONAN DENGAN DATA INI (TERMASUK TETAPI TIDAK TERBATAS KEPADA INFORMASI, KETERANGAN, PENJELASAN, SURAT, SURAT KETERANGAN, SURAT KEPUTUSAN, SURAT PERSETUJUAN), TIDAK MEMBERIKAN HAK, KEWENANGAN, REKOMENDASI, PERSETUJUAN APAPUN KECUALI APA YANG BENAR-BENAR DISEBUTKAN DALAM SURAT KETERANGAN, SURAT KEPUTUSAN, SURAT PERSETUJUAN DAN/ATAU DALAM BENTUK APAPUN YANG DIBERIKAN OLEH INSTANSI DAN DAPAT DIBUKTIKAN DENGAN CARA-CARA YANG DIAKUI OLEH ATURAN PERUNDANG-UNDANGAN YANG BERLAKU SEBAGAI HASIL/AKIBAT DARI PERMOHONAN BERDASARKAN DATA;</li>
                                    <li>BAHWA SAYA TIDAK DAPAT MENCABUT, MENAMBAH, MENGURANGI, MENGUBAH, DAN/ATAU MEMODIFIKASI APAPUN DAN DALAM BENTUK APAPUN DATA, KECUALI DENGAN PERSETUJUAN KEPALA INSTANSI KEPADA SIAPA PERMOHONAN BERDASARKAN DATA INI DITUJUKAN;
                                    <li>BAHWA SAYA BERSEDIA MENANGGUNG BIAYA, PENGELUARAN, RETRIBUSI, PAJAK DAN ATAU BENTUK DAN HARGA BERAPAPUN YANG DIBEBANKAN KEPADA SAYA SEBAGAI AKIBAT DARI DIBERIKANNYA DATA DAN/ATAU PERNYATAAN INI;</li>
                                    <li>DALAM HAL DAN KONDISI APAPUN TERNYATA DARI ANGKA [1] SAMPAI DENGAN [10] PERNYATAAN TERSEBUT DAPAT DIBUKTIKAN SEBALIKNYA OLEH SIAPAPUN, MAKA SAYA BERSEDIA BERTANGGUNGJAWAB DAN BERSEDIA MENERIMA SANKSI HUKUMAN APAPUN YANG DIBEBANKAN KEPADA SAYA BERDASARKAN HUKUM /KEPUTUSAN PERADILAN/PERATURAN YANG BERLAKU DAN BERSEDIA MENANGGUNG DAN MELEPASKAN BEBAN/TANGGUNGJAWAB YANG DIBEBANKAN KEPADA SETIAP APARATUR NEGARA DAN/ATAU STAF/PEKERJA DIMANA INSTANSI KEPADA SIAPA PERMOHONAN INI SAYA TUJUKAN, SEBAGAI AKIBAT TIDAK TERBUKTINYA ANGKA [1] SAMPAI DENGAN [6] DARI PERNYATAAN SAYA TERSEBUT DI ATAS BERDASARKAN HUKUM/KEPUTUSAN PERADILAN/PERATURAN PERUNDANG-UNDANGAN YANG TERJADI SEBAGAI AKIBATNYA;</li>
                                    <li>BADAN PENDAPATAN DAERAH PROVINSI DKI JAKARTA TIDAK BERTANGGUNG JAWAB ATAS PIHAK-PIHAK YANG DIRUGIKAN SEBAGAI AKIBAT TIDAK TERBUKTINYA ANGKA [1] SAMPAI DENGAN [11] DARI PERNYATAAN SAYA TERSEBUT DI ATAS;</li>
                                </ol>
                            </p>
                        </div>
                            <input type="checkbox" name="agree" class="filled-in" id="agree" required>
                            <label for="agree">Saya setuju dengan pernyataan diatas <span style="color: red;">*</span></label>
                        </div>
                    </div>
                    <div class="col-red">
                        <p>Catatan:</p>
                        <ul style="list-style: none;">
                            <li>1. * Wajib diisi</li>
                        </ul>
                    </div>
                    <hr>
                    <a href="/wp/{{$slug}}" class="btn btn-lg bg-red waves-effect">Kembali</a>
                    <input id="submit" type="submit" class="btn btn-lg bg-blue waves-effect pull-right" value="Simpan">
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

@push('style')
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
@endpush

@push('script')
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<script>
    $(document).on("keyup", ".data-pembayaran", function() {
        var sum = 0;
        $(".data-pembayaran").each(function(){
            sum += clean_number($(this).val());
        });
        $("#dpp").val(clean_number(sum));
        tarifpajak = '{{$tarifpajak}}';
        $("#pajak-terutang").val(sum/100*tarifpajak);

        perhitungan_pajak();

        jumlah_pajak_telah_dibayar();
    });

    $('#form-pelaporan').validate({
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
            swal("Perhatian", "Kolom bertanda (*) harus diisi!\ndan Anda harus menyetujui Syarat dan Ketentuan untuk melanjutkan!", "error");
        },
        submitHandler: function(form) {
            if($("#agree")[0].checked == false) {
                swal("Perhatian", "Anda Harus Menyetujui Untuk Melanjutkan", "error");
            } else {
                $('#modal-loader').modal({backdrop: 'static', keyboard: false});
                form.submit();
            }
        }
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
        var kurangBayar = (pajakTerutang + sanksiAdministrasi)-jumlahPajakYangTelahDibayar;
        var lebihBayar  = jumlahPajakYangTelahDibayar-(pajakTerutang+sanksiAdministrasi);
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

        $('.form-line').removeClass('focused');

    });

    function check_masa_pajak(object) {
        var nop = '{{ $object->nop }}';
        var month = $('#masa-pajak-pelaporan').val();
        var year = $('#tahun-pajak-pelaporan').val();
        var now = Date.now();

        jumlah_pajak_telah_dibayar();

        $.ajax({
            url: '/wp/{{$slug}}/'+nop+'/'+month+'/'+year+'/validate_masa_pajak',
            type: 'GET',
            dataType: 'json',
        })
        .done(function(data) {
            if(data.laporan > 0) {
                swal("Perhatian", "Pelaporan untuk Masa dan Tahun Pajak ini sudah dilaporkan!", "warning");
            }
        })
        .fail(function(data) {});

        var result = new Date(year, month, '01');

        if(month == 0) {
            $("#jumlah-pajak-yang-telah-dibayar").val(0)
        }

        if (result >= now) {
            $(object).val('').selectpicker('refresh');
            swal('Perhatian!', 'Setoran Masa untuk Bulan dan Tahun ini Belum tersedia.', 'error');
        }
    }

    $('#masa-pajak-pelaporan').on('change', function() {
        check_masa_pajak(this);
    });

    $('#tahun-pajak-pelaporan').on('change', function() {
        check_masa_pajak(this);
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

    function jumlah_pajak_telah_dibayar() {
        var nop = '{{ $object->nop }}';
        var masapajak = $('#masa-pajak-pelaporan').val();
        var tahunpajak = $('#tahun-pajak-pelaporan').val();
        $.ajax({
            url: '/wp/{{$slug}}/'+ nop + '/' + masapajak + '/' + tahunpajak +'/jumlah_pajak_telah_dibayar',
            type: 'GET',
            dataType: 'json'
        })
        .done(function(data) {
            if (data.jumlahbayar > 0) {
                $("#jumlah-pajak-yang-telah-dibayar").val(data.jumlahbayar);
                $("#sanksi-administrasi").val(data.jumlahbunga);
            } else {
                $("#jumlah-pajak-yang-telah-dibayar").val(0);
                $("#sanksi-administrasi").val(0);
            }
            perhitungan_pajak();
        })
        .fail(function(data) {})
    }

    function isNumberKey(evt)
    {
        var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;

        return true;
    }

    function isImage(ext) {
        switch (ext.toLowerCase()) {
            case 'jpg':
            case 'jpeg':
            case 'png':
            case 'pdf':
            case 'xls':
            case 'xlsx':

            return true;
        }
        return false;
    }
</script>

@endpush
