@extends('layouts.homebsb')
@section('title')
    <div class="row clearfix">
        <div class="col-md-12 m-b-0">
            <h1 class="font-20">Formulir Ubah Permohonan Pelayanan</h1>
        </div>
    </div>
@endsection

@section('content')
<div class="alert bg-orange alert-dismissible" role="alert">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
            aria-hidden="true">×</span></button>
    <h4><i class="icon fa fa-exclamation-triangle"></i> Permohonan yang diajukan pada hari libur akan diproses pada hari kerja</h4>
</div>
<!-- Basic Examples -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                    <h3 style="text-align: center; font-size: 25px; padding-bottom: 50px;">PEMERINTAH PROPINSI DAERAH KHUSUS
                        IBUKOTA JAKARTA<br>
                        BADAN PENDAPATAN DAERAH <br>
                        <span style="font-size: 19px; margin-top: 10px; display: inline-block;">BADAN PENDAPATAN DAERAH
                            PROVINSI DKI JAKARTA</span>
                    </h3>
                    <h4 style="text-align: center;">Nomor Pelayanan : {{ $dataMPelayanan->no_pelayanan }}
                        <span style="text-align: center; font-size: 18px; margin-top: 10px; display: inline-block;"
                            name="no_pelayanan" id="no_pelayanan"></span>
                    </h4>
                    <hr>
                <!-- <form action="{{ url('wp/'.$slug.'/simpan_pelayanan_sp2d') }}" enctype="multipart/form-data" method="post" id="addbphtb"> -->
                <form action="{{ url('wp/'.$slug.'/update_pelayanan_sp2d') }}/{{$dataMPelayanan->id_pelayanan}}" method="post"
                        enctype="multipart/form-data" id="addbphtb">
                @csrf

                <h4>I. Pilih Jenis Pajak :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                            <tr>
                                <td>Jenis Pajak <span class="col-red">*</span></td>
                                <td>
                                    <div class="input-group">
                                        <select name="jenispajakid" class="form-control show-tick" onchange="jenis_pajak_change_handler(this);" id="jenispajakid">
                                            @if(count($jenisPajak))
                                                @foreach($jenisPajak as $pajak)
                                                    <option value="{{$pajak->jns_pajak}}">{{$pajak->jns_pajak}} - {{$pajak->nama_pajak}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </td>
                            </tr>
                        </div>
                    </div>

                <h4>II. Pilih Jenis Pelayanan :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                            <tr>
                                <td>Jenis Pelayanan <span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <select name="pelayananid" class="form-control show-tick" id="pelayananid">
                                                <!-- <option value="">--- Pilih Jenis Pelayanan ---</option> -->
                                                @if(count($jenis_pelayanan))
                                                    @foreach($jenis_pelayanan as $pelayanan)
                                                        <option value="{{$pelayanan->id_jns_pajak.'|'.$pelayanan->urut.'|'.$pelayanan->id_jns_pelayanan.'|'}}">{{$pelayanan->nama}}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </div>
                    </div>

                <h4>III. Pilih Jenis Sub Pelayanan :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                            <tr>
                                <td>Jenis Sub Pelayanan <span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <select name="pelayanansubid" class="form-control show-tick"
                                                id="pelayanansubid">
                                                <!-- <option value="">--- Pilih Jenis Sub Pelayanan ---</option> -->
                                                <option value="5001|0|5|1|500100">{{ $jenis_sub_pelayanan[0]['nm_pelayanan_detail'] }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </div>
                    </div>
                    <hr>

                <!-- OBJEK PAJAK -->
                <h4>IV. Data Objek Pajak :</h4>
                    <br>
                    <div>
                        <!-- objekBaru atau yang memiliki id_pelayanan_det = 500100 -->
                        <div id="objekBaru">
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label">NOPD <span class="col-red">*</span></label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="nopd" id="nopd" placeholder="NOPD" value="{{ $dataMPelayanan->nopd_new }}" readonly>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label">Nama Objek Pajak <span class="col-red">*</span></label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="nama_op" id="nama_op" maxlength=50 value="{{ $dataMPelayanan->nama_op }}" required>
                                </div>
                            </div>

                            <!-- <h5>Letak tanah dan atau bangunan :</h5> -->
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label kawasan">Kawasan</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="kawasan" id="kawasan" maxlength=50 value="{{ $dataMPelayanan->kawasan }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label jalan">Jalan <span class="col-red">*</span></label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="jalan" id="jalan" value="{{ $dataMPelayanan->alamat_op }}" required>
                                </div>
                            </div>

                            <div class="row clearfix">
                                <div class="col-xs-4">
                                    <label class="form-label">Blok/No</label>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="blok_objek" id="blok_objek" placeholder="Blok/No" value="{{ $dataMPelayanan->blok_no }}" maxlength=10 >
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-4">
                                    <label class="form-label">RT. <span class="col-red">*</span></label>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="rtwp" id="rtwp" placeholder="RT." value="{{ $dataMPelayanan->rt }}" maxlength=3 required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-4">
                                    <label class="form-label">RW. <span class="col-red">*</span></label>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="rwwp" id="rwwp" placeholder="RW." value="{{ $dataMPelayanan->rw }}" maxlength=3 required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- list provinsi,kota,kecamatan,kelurahan milik objekBaru -->
                            <tr>
                            <td>Provinsi Objek <span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="provinsi" name="provinsi" required>
                                        <option value="31">DKI JAKARTA</option>
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kota/Kab. Adm <span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="kabkot" name="kabkot" onchange="get_kecamatan();" required>
                                        <option value="{{ $ref_dati2->nm_dati2 }}">{{ $ref_dati2->nm_dati2 }} </option>
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kecamatan <span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="kecamatan" name="kecamatan" onchange="get_kelurahan();" required>
                                        <option value="{{ $ref_kecamatan->nm_kecamatan }}">{{ $ref_kecamatan->nm_kecamatan }} </option> 
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kelurahan <span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="kelurahan" name="kelurahan" required>
                                        <option value="{{ $ref_kelurahan->nm_kelurahan }}">{{ $ref_kelurahan->nm_kelurahan }}</option> 
                                    </select>
                                </div>
                            </td>
                        </tr>
                        </div>
                    </div>
                    <hr>

                    <h4>V. Data Pendukung</h4>
                        <hr>

                        <div class="row klasifikasi">
                            <div class="col-md-12" style="margin-top: 9px;">
                                <tr>
                                    <td>Metode Penyampaian Data Pendukung<span class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <select id="metode-data-pendukung-id" name="jenis_dokumen"
                                                    class="form-control show-tick"
                                                    onchange="update_metode_penyampaian(this);">
                                                    {{-- <option value="0">--- Pilih Metode Penyampaian Data Pendukung ---
                                                    </option> --}}
                                                    <option value="1" selected>Upload Dokumen</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </div>

                            <div class="col-md-12">
                                <div class="klasifikasi data-pendukung" id="data-pendukung"></div>
                            </div>

                            <div class="col-md-12">
                                <div class="col-md-3">
                                    <p class="font-bold">Syarat dan Ketentuan</p>
                                </div>
                                <div class="col-md-9 col-sm-12">
                                    <div style="height: 200px; overflow-y: scroll; font-size: 11px; text-align: justify;">
                                        <p>
                                            BERDASARKAN PERMOHONAN AKUN PAJAK ONLINE YANG SAYA AJUKAN DAN DATA/INFORMASI/
                                            KETERANGAN YANG TELAH SAYA ISI SERTA JELASKAN DALAM FORMULIR REGISTRASI APLIKASI
                                            PAJAK ONLINE (UNTUK SELANJUTNYA DISEBUT SEBAGAI DATA), MAKA DENGAN INI SAYA
                                            MENYATAKAN SEBAGAI BERIKUT: <br>
                                        <ol>
                                            <li>BAHWA SAYA MEMBERIKAN DATA DALAM KEADAAN SEHAT JASMANI DAN ROHANI DAN TIDAK
                                                DALAM KONDISI DIPAKSA;</li>
                                            <li>BAHWA SAYA ADALAH ORANG YANG BERHAK DAN BERWENANG DALAM MEMBERIKAN DATA;
                                            </li>
                                            <li>BAHWA DATA ADALAH BENAR DAN SAH DAN DAPAT DIPERTANGGUNGJAWABKAN KEBENARAN
                                                DAN KESAHIANNYA;</li>
                                            <li>BAHWA TANAH YANG DIMOHONKAN TIDAK ADA PERMASALAHAN DAN TIDAK DALAM SENGKETA
                                                KEPEMILIKAN DENGAN PIHAK MANAPUN, BAIK SENGKETA TERHADAP SUBYEK PEMEGANG
                                                HAK, MAUPUN OBYEK HAK, TANDA-TANDA BATAS ATAU TANAMAN/BANGUNAN YANG ADA
                                                DIATAS TANAH TERSEBUT;</li>
                                            <li>BAHWA AKAN MENGIKUTI SEMUA KETENTUAN YANG ADA PADA PELAYANAN YANG DIBERIKAN;
                                            </li>
                                            <li>BAHWA DATA TIDAK MELANGGAR PERATURAN PERUNDANG-UNDANGAN YANG BERLAKU;</li>
                                            <li>BAHWA DATA TELAH DIISI DENGAN CARA DAN PROSEDUR YANG BENAR DAN TIDAK TERJADI
                                                KESALAHAN APAPUN TERMASUK TETAPI TIDAK TERBATAS ATAS KESALAHAN PENULISAN,
                                                DALAM BENTUK DAN CARA APAPUN;</li>
                                            <li>BAHWA SAYA MENYADARI BAHWA APAPUN YANG DIKELUARKAN OLEH INSTANSI YANG
                                                DIMOHON BERDASARKAN PERMOHONAN DENGAN DATA INI (TERMASUK TETAPI TIDAK
                                                TERBATAS KEPADA INFORMASI, KETERANGAN, PENJELASAN, SURAT, SURAT KETERANGAN,
                                                SURAT KEPUTUSAN, SURAT PERSETUJUAN), TIDAK MEMBERIKAN HAK, KEWENANGAN,
                                                REKOMENDASI, PERSETUJUAN APAPUN KECUALI APA YANG BENAR-BENAR DISEBUTKAN
                                                DALAM SURAT KETERANGAN, SURAT KEPUTUSAN, SURAT PERSETUJUAN DAN/ATAU DALAM
                                                BENTUK APAPUN YANG DIBERIKAN OLEH INSTANSI DAN DAPAT DIBUKTIKAN DENGAN
                                                CARA-CARA YANG DIAKUI OLEH ATURAN PERUNDANG-UNDANGAN YANG BERLAKU SEBAGAI
                                                HASIL/AKIBAT DARI PERMOHONAN BERDASARKAN DATA;</li>
                                            <li>BAHWA SAYA TIDAK DAPAT MENCABUT, MENAMBAH, MENGURANGI, MENGUBAH, DAN/ATAU
                                                MEMODIFIKASI APAPUN DAN DALAM BENTUK APAPUN DATA, KECUALI DENGAN PERSETUJUAN
                                                KEPALA INSTANSI KEPADA SIAPA PERMOHONAN BERDASARKAN DATA INI DITUJUKAN;
                                            <li>BAHWA SAYA BERSEDIA MENANGGUNG BIAYA, PENGELUARAN, RETRIBUSI, PAJAK DAN ATAU
                                                BENTUK DAN HARGA BERAPAPUN YANG DIBEBANKAN KEPADA SAYA SEBAGAI AKIBAT DARI
                                                DIBERIKANNYA DATA DAN/ATAU PERNYATAAN INI;</li>
                                            <li>DALAM HAL DAN KONDISI APAPUN TERNYATA DARI ANGKA [1] SAMPAI DENGAN [10]
                                                PERNYATAAN TERSEBUT DAPAT DIBUKTIKAN SEBALIKNYA OLEH SIAPAPUN, MAKA SAYA
                                                BERSEDIA BERTANGGUNGJAWAB DAN BERSEDIA MENERIMA SANKSI HUKUMAN APAPUN YANG
                                                DIBEBANKAN KEPADA SAYA BERDASARKAN HUKUM /KEPUTUSAN PERADILAN/PERATURAN YANG
                                                BERLAKU DAN BERSEDIA MENANGGUNG DAN MELEPASKAN BEBAN/TANGGUNGJAWAB YANG
                                                DIBEBANKAN KEPADA SETIAP APARATUR NEGARA DAN/ATAU STAF/PEKERJA DIMANA
                                                INSTANSI KEPADA SIAPA PERMOHONAN INI SAYA TUJUKAN, SEBAGAI AKIBAT TIDAK
                                                TERBUKTINYA ANGKA [1] SAMPAI DENGAN [6] DARI PERNYATAAN SAYA TERSEBUT DI
                                                ATAS BERDASARKAN HUKUM/KEPUTUSAN PERADILAN/PERATURAN PERUNDANG-UNDANGAN YANG
                                                TERJADI SEBAGAI AKIBATNYA;</li>
                                            <li>BADAN PENDAPATAN DAERAH PROVINSI DKI JAKARTA TIDAK BERTANGGUNG JAWAB ATAS
                                                PIHAK-PIHAK YANG DIRUGIKAN SEBAGAI AKIBAT TIDAK TERBUKTINYA ANGKA [1] SAMPAI
                                                DENGAN [11] DARI PERNYATAAN SAYA TERSEBUT DI ATAS;</li>
                                        </ol>
                                        </p>
                                    </div>
                                    <input type="checkbox" name="agree" class="filled-in" id="agree" required>
                                    <label for="agree">Saya setuju dengan pernyataan diatas <span
                                            style="color: red;">*</span></label>
                                </div>
                            </div>
                            <div class="col-red col-md-12">
                                <p>Catatan:</p>
                                <ul style="list-style: none;">
                                    <li>1. * Wajib diisi</li>
                                    <li>2. Surat Pernyataan dilengkapi dengan materai</li>

                                </ul>
                            </div>
                            <hr>
                </form>
                <div class="col-md-12">
                    <a class="btn btn-lg bg-red waves-effect" href="{{ url('wp/'.$slug.'/index_sp2d') }}">KEMBALI</a>
                    <button class="btn btn-lg bg-blue waves-effect pull-right" type="submit">SIMPAN</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- #END# Basic Examples -->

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
                <p>"Kolom bertanda (<span class="col-red">*</span>) harus diisi!"</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-loader-setdata" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{ asset('images/loader.gif') }}"><br>
                Mohon Menunggu.. <br>
                Sedang Mengambil Data..
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
    <!-- Bootstrap Select Css -->
    <link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('ext/select2/css/select2.min.css') }}">
    <!-- Bootstrap Material Datetime Picker Css -->
    <link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" />
@endpush

@push('script')
    <!-- Input Mask Plugin Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
    <!-- Select Plugin Js -->
    <script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
    <!-- Select2 -->
    <script src="{{ asset('ext/select2/js/select2.full.min.js') }}"></script>
    <!-- Moment Plugin Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
    <!-- Bootstrap Material Datetime Picker Plugin Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
    <!-- Validation Plugin Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
    <script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>

@if(!empty(Session::get('id_nopd')))
    <script type="text/javascript">
        $(document).ready(function(){
            $('#form_kode_bayar').modal("show");
        });
    </script>
@endif
<script type="text/javascript">
    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
        $(".only-number").on("keypress keyup blur", function(event) {
            $(this).val(
                $(this)
                .val()
                .replace(/[^\d].+/, "")
            );
            if (event.which < 48 || event.which > 57) {
                event.preventDefault();
            }
        });
        add_dokumen_pelayanan();
    });

    var mymap = L.map('mapid').setView([-6.1779594, 106.8193448], 13);

    L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw', {
        maxZoom: 18,
        attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors, ' +
            'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
        id: 'mapbox/streets-v11',
        tileSize: 512,
        zoomOffset: -1
    }).addTo(mymap);

    function onMapClick(e) {
        console.log(e.latlng);
        $('#latitude').val(e.latlng.lat);
        $('#longitude').val(e.latlng.lng);
    }

    mymap.on('click', onMapClick);

    function clean_number(numb){
        var x = parseInt(String(numb).replace(/\./gi, ""));
        return x;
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
                filename = $('#imagedokumenpendukung' + id).val();
                var parts = filename.split('.');
                var ext = parts[parts.length - 1];
                if (!isImage(ext)) {
                    alert('file yang di input tidak betul.')
                    $('#imagedokumenpendukung' + id).val('');
                    $('#display-image-dokumen-pendukung' + id).attr('src', noImage);
                } else {
                    if (input.files[0].size > 1048576) {
                        swal("Perhatian", "File yang di input tidak boleh lebih dari 1MB.", "error");
                    } else {
                        if (ext == 'xls' || ext == 'xlsx') {
                            $('#display-image-dokumen-pendukung' + id).attr('src',
                                "{{ asset('images/excel.png') }}");
                        } else if (ext == 'pdf') {
                            $('#display-image-dokumen-pendukung' + id).attr('src',
                                "{{ asset('images/pdf.png') }}");
                        } else if (ext == 'zip') {
                            $('#display-image-dokumen-pendukung' + id).attr('src',
                                "{{ asset('images/zip.png') }}");
                        } else if (ext == 'rar') {
                            $('#display-image-dokumen-pendukung' + id).attr('src',
                                "{{ asset('images/rar.png') }}");
                        }  else {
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

    $(document).on('click', '.deletenik', function(){
        var button_id = $(this).attr("id");
        localStorage.removeItem("nama_wp");
        localStorage.removeItem("nik_wp");
        localStorage.removeItem("alamat_wp");
        localStorage.removeItem("kelurahan_wp");
        localStorage.removeItem("kecamatan_wp");
        localStorage.removeItem("kabupaten_wp");
        localStorage.removeItem("prov_wp");
        localStorage.removeItem("rt_wp");
        localStorage.removeItem("rw_wp");
        localStorage.removeItem("kodepos_wp");

        $('#row-'+button_id+'').remove();

        console.log($('#row-'+button_id+'').remove());

    });

    $(document).on('click', '.deletenpwp', function(){
        var button_npwp = $(this).attr("id");
        localStorage.removeItem("nama_badan");
        localStorage.removeItem("alamat_badan");
        localStorage.removeItem("npwp_badan");
        $('#row-'+button_npwp+'').remove();

        console.log($('#row-'+button_npwp+'').remove());
    });

    //allow number only
    function isNumberKey(evt)
    {
        var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;

        return true;
    }

    function get_kecamatan() {
        var kd_dati2 = $('#kabkot').val();
        $.ajax({
            type: "POST",
            data: {
                kd_dati2: kd_dati2,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kecamatan')}}",
            success: function(data) {

                $('#kecamatan').html(data);
                $('#kecamatan').selectpicker('refresh');
                get_kelurahan();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function get_kelurahan() {
        var kd_dati2 = $('#kabkot').val();
        var kd_kecamatan = $('#kecamatan').val();
        var kd_kelurahan = $('#kelurahan').val();

        $.ajax({
            type: "POST",
            data: {
                kd_dati2: kd_dati2,
                kd_kecamatan: kd_kecamatan,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kelurahan')}}",
            success: function(data) {
                $('#kelurahan').html(data);

                $('#kelurahan').selectpicker('refresh');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function saveSubjek(data_subjek,subjek_detail,type) {
        $.ajax({
            url: "{{url('update_subjek')}}",
            data: {
                _token: '{{ csrf_token() }}',
                data_subjek: data_subjek,
                subjek_detail: subjek_detail,
                type: type

            },
            type: 'POST',
            dataType: 'json',

            success: function(data) {
                $('#loadnik_wp').hide();
                $('#loadnik_wp_badan').hide();
                    if(data.valid) {
                        swal(data.message, "Berhasil update data subjek", "success");
                    } else {
                        swal(data.message, "", "error");
                    }
            },
            error: function(data) {
                $('#loadwp-'+type).hide();
                console.log(data);
            }
        });
    }

    function jenis_pelayanan_change_handler(obj) {
        var cek_pela = $('#pelayananid').val();
        var cek_pel = cek_pela.split('|')[2];
        // enable dropdown
        $('#metode-data-pendukung-id').removeAttr('disabled');
        selectedSubPelayanan = obj.value;
        subPelSelected = obj.value.split("|").pop();
        var npwp = document.getElementById("npwp");
        var noket = document.getElementById("noket");
        var namaobjek = document.getElementById("namaobjek");
        // alert(subPelSelected);
        idPelayanan = $('#pelayananid').val().split("|").pop();
        // alert(idPelayanan);
        reset_data_pendukung();

        $('#metode-data-pendukung-id').selectpicker('refresh')

        //mutasi perubahan npwpd sp2d
        if (cek_pel == 5002 || cek_pel == 6002 || cek_pel == 7002 || cek_pel == 3002 || cek_pel == 10002) {
            let mutasi = document.getElementById('mutasi');
            let objekBaru = document.getElementById('objekBaru');
            let objekBaruMaps = document.getElementById('objekBaruMaps');
            mutasi.style.display = 'block';
            objekBaru.style.display = 'none';
            objekBaruMaps.style.display = 'none';
            document.getElementById('jalan').removeAttribute('required');
            document.getElementById('rtwp').removeAttribute('required');
            document.getElementById('rwwp').removeAttribute('required');
            document.getElementById('provinsi').removeAttribute('required');
            document.getElementById('kabkot').removeAttribute('required');
            document.getElementById('kecamatan').removeAttribute('required');
            document.getElementById('kelurahan').removeAttribute('required');
        }
        else {
            let mutasi = document.getElementById('mutasi');
            let objekBaru = document.getElementById('objekBaru');
            let objekBaruMaps = document.getElementById('objekBaruMaps');
            mutasi.style.display = 'none';
            objekBaru.style.display = 'block';
            objekBaruMaps.style.display = 'block';
            document.getElementById('provinsi').setAttribute('required', true);
            document.getElementById('kabkot').setAttribute('required', true);
            document.getElementById('kecamatan').setAttribute('required', true);
            document.getElementById('kelurahan').setAttribute('required', true);
        }
    }

    function jenis_pelayanan_change_handler_new(obj) {
        let jnsPelayanan = $("#pelayananid").val();

        selectedSubPelayanan = '';

        $('#presentase').hide();
        $('#pembebasan').hide();
        $('#no_sk').prop('required',false);
        $('#nama_sk').prop('required', false);
        $('#prop_pembebasan').hide();
        $('#prop_non_pembebasan').show();
        $('#propinsi_wp_pembebasan').prop('required', false);

        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `{{ url('wp/'.$slug.'/get_list_sub_layanan/${obj.value}') }}`,
            success: function(data) {
                let pelayananDropdown = $("#pelayanansubid");
                pelayananDropdown.selectpicker('refresh');
                $('#data-pendukung').empty(); //bersihin html jenis dokumen
                //$('#pelayanansubid').html(data);

                pelayananDropdown.empty();

                pelayananDropdown.append($("<option />").val("").text("--- Pilih Jenis Sub Pelayanan ---"));
                //alert(pelayananDropdown.append($("<option />").val("").text("--- Pilih Sub Jenis Pelayanan ---")))
                data.map((pelayanan) => {
                    if(pelayanan.status_aktif == 'Y'){
                        pelayananDropdown.append($("<option />").val(pelayanan.id_jns_pelayanan + '|' +
                            pelayanan.urut_detail_pelayanan + '|' + pelayanan.id_jns_pajak +
                            '|' + pelayanan.urut + '|' + pelayanan.id_jns_pelayanan_det).text(
                            pelayanan.nm_pelayanan_detail));
                    }
                });
                pelayananDropdown.selectpicker('refresh');
            },
            error: function(err) {
                swal("Oops", `Gagal mengambil data jenis Sub layanan: ${err.responseJSON.message}`,
                    'error');
            }
        });
        reset_data_pendukung();
    }

    function reset_data_pendukung() {
        // reset to default, just in case user update the list again
        $("#metode-data-pendukung-id").val("1").change();
        $('#data-pendukung').empty();
    }

    var isDokNew = false;
    function update_metode_penyampaian(obj) {
        if ( selectedSubPelayanan != ""){
            if (obj.value == 1) {
                isDokNew = true;
                add_dokumen_pelayanan(selectedSubPelayanan);
                $('#buttonDoc').show();
            } else if (obj.value == 2) {
                isDokNew = true;
                add_alamat_pelayanan(selectedSubPelayanan);
                $('#buttonDoc').hide();
            }
        }
    }

    // Old Change jenis_pelayananan
    function add_dokumen_pelayanan() {
        var obj = '5001|0|5|1|500100';
        var dataMPelayanan = <?php echo json_encode($dataMPelayanan->id_pelayanan); ?>;
        // var url = `{{ url('wp/'.$slug.'/get_list_dokumen_sp2d/${obj}') }}`;

        $.ajax({
            type: 'GET',
            dataType: 'json',
            // url = url.replace('${obj}', obj + '/' + dataMPelayanan.id_pelayanan);
            url: `{{ url('wp/'.$slug.'/get_list_dokumen_sp2d/${obj}/${dataMPelayanan}') }}`,

            success: function(data) {
                $('#data-pendukung').empty(); //bersihin html jenis dokumen
                let html = '';
                html += '<br><br>';
                $('#data-pendukung').append(html);
                const dataPendukung = data["pendukung"];
                const prevDataPendukung = data["prevDataPendukung"];
                const prevNoPermohonan = data["prevNoPermohonan"];
                const noUser = data["noUser"];
                for (var i = 0; i < dataPendukung.length; i++) {
                    var $required = (dataPendukung[i].mandatory) == 1 ? 'required' : '';
                    var $required_span = (dataPendukung[i].mandatory) == 1 ?
                        '<span class="col-red">*</span>' : '';

                    var fileDownload;
                    var linkDownload;
                    fileDownload = dataPendukung[i].file_download;

                    if (fileDownload != null && fileDownload.includes("http")) {
                        linkDownload = "(<a href='" + fileDownload;
                    } else {
                        linkDownload = "(<a href='{{ url('documents/') }}/" + dataPendukung[i].file_download;
                    }

                    var $template = (dataPendukung[i].flag_download) == 1 ? linkDownload + "' target='_blank'>" + "Unduh Template Disini" + "</a>)" : "";
                    let prevDokumen = '';
                    let linkPrevDokumen = '';
                    let prevData = '';

                    if (prevDataPendukung !== null) {
                        if (prevDataPendukung[i] && prevDataPendukung[i].lampiran_dokumen !== null) {
                            if (prevDataPendukung[i].lampiran_dokumen.includes("HCP://")) {
                                prevDokumen = prevDataPendukung[i].lampiran_dokumen.replace("HCP://", "");
                                linkPrevDokumen =
                                    `{{ url('wp/pelayanan/download_dokumen/${prevDokumen}') }}`
                                prevData =
                                    `(<a href=${linkPrevDokumen} target='_blank'>"${prevDokumen}"</a>)`;
                            } else {
                                prevDokumen = prevDataPendukung[i].lampiran_dokumen;
                                linkPrevDokumen =
                                    `{{ url('imagespelayanan/WP/${noUser}depepe/${prevNoPermohonan}/${prevDokumen}') }}`
                                prevData =
                                    `(<a href=${linkPrevDokumen} target='_blank'>"${prevDokumen}"</a>)`;
                            }
                        }
                    }

                    html = '';
                    html += '<div class="row clearfix data-pendukung">';
                    html += '<div class="col-xs-1">';
                    html +=
                        '<img src="{{ asset('images/no-image.jpg') }}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung' +
                        dataPendukung[i].dokumenid +
                        '" style="max-width: 60%; max-height: 60px; cursor: pointer;" onclick="upload_dokumen_pendukung(' +
                        dataPendukung[i].dokumenid + ');">';
                    html += '<input type="file" name="imagedokumenpendukung' + dataPendukung[i].dokumenid +
                        '" id="imagedokumenpendukung' + dataPendukung[i].dokumenid +
                        '" style="display: none;" accept="image/*;capture=camera" />';
                    html += '</div>';
                    html += '<div class="col-xs-6">'

                    html += '<p class="m-b-10 font-bold"> ' + dataPendukung[i].dokumen + ' ' +
                        $required_span + ' ' + $template + '</p>';
                    html += '<span id="filename-dokumen-pendukung' + dataPendukung[i].dokumenid +
                        '"> </span>';
                    html += '</div>';

                    html += '<div class="col-xs-3">';
                    if (dataPendukung[i].ext !== null) {
                        html += '<a href="{{ url('wp/'.$slug.'/download_dokumen_sp2d/') }}/' + encodeURIComponent(dataPendukung[i].file_name.replace('/', '+')) + '/{{ $nik_npwp_kehakiman }}/{{ $global }}" download class="btn btn-primary">Unduh Dokumen Sebelumnya</a>';
                    }
                    html += '</div>';

                    $('#data-pendukung').append(html);
                }
            },
            error: function(err) {
                swal("Oops", `Gagal mengambil data jenis dokumen: ${err.responseJSON.message}`, 'error');
            }
        });
    }

    async function set_alamat() {
        var nop_objek = $('#nop_objek').val();
        console.log(nop_objek);
        $('#modal-loader-setdata').modal('show');
        $('#jalan').val('');
        $('#blok_objek').val('');
        $('#rtwp').val('');
        $('#rwwp').val('');
        $('#kabupaten').empty();
        $('#kecamatan').empty();
        $('#kelurahan').empty();
        await $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', nop_objek:nop_objek},
            url: "{{ url('wp/'.$slug.'/pelayanan/set_alamat') }}",
            success: function(data) {
                console.log(data);
                    $('#modal-loader-setdata').modal('hide');
                    if ( data[3] != ""){
                        // let jalan = data[3].split(':');
                        // let rt1 = jalan[2].replace('RW','');
                        // let rt2 = rt1.replace(' ','');
                        // let rt = rt2.replace(' ','');
                        // let rw = jalan[3].replace(' ','');
                        $('#jalan').val(data[3]);
                        $('#rtwp').val(data[4]);
                        $('#rwwp').val(data[5]);
                        $('#blok_objek').val(data[6]);
                    }
                    $('#kabupaten').html(data[0]);
                    $('#kabupaten option[value=""]').remove();
                    $('#kabupaten').selectpicker('refresh');
                    $('#kecamatan').html(data[1]);
                    $('#kecamatan option[value=""]').remove();
                    $('#kecamatan').selectpicker('refresh');
                    $('#kelurahan').html(data[2]);
                    $('#kelurahan option[value=""]').remove();
                    $('#kelurahan').selectpicker('refresh');
            },
            error: function(data) {
                console.log(data);
                $('#modal-loader-setdata').modal('hide');
            }
        });

    }

    function upload_dokumen_pendukung(id) {
        $("#imagedokumenpendukung" + id).trigger("click");
        $("#imagedokumenpendukung" + id).change(function() {
            readURL(this, id)
        })
    }

    async function set_nopd(nopd) {
        var nop_objek = $('#nopd').val();
        $('#modal-loader-setdata').modal('show');
        $('#jalan').val('');
        $('#blok_objek').empty();
        $('#rtwp').val('');
        $('#rwwp').val('');
        $('#nama_op').val('');
        $('#kawasan').val('');
        // $('#kecamatan').empty();
        // $('#kabkot').empty();
        // $('#kelurahan').empty();
        let tahunan = $('#tahun_pajak').val();
        await $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', nopd:nopd},
            url: "{{ url('wp/'.$slug.'/pelayanan/set_nopd') }}",
            success: function(data) {
                console.log(data);
                    $('#modal-loader-setdata').modal('hide');
                    if ( data[3] != ""){
                        $('#jalan2').val(data[3]);
                        $('#rtwp2').val(data[4]);
                        $('#rwwp2').val(data[5]);
                        $('#blok_objek').val(data[6]);
                        $('#nama_op').val(data[7]);
                        $('#kawasan').val(data[8]);
                    }
                    // $('#kabkot').html(data[0]);
                    // $('#kabkot option[value=""]').remove();
                    // $('#kabkot').selectpicker('refresh');
                    // $('#kecamatan').html(data[1]);
                    // $('#kecamatan option[value=""]').remove();
                    // $('#kecamatan').selectpicker('refresh');
                    // $('#kelurahan').html(data[2]);
                    // $('#kelurahan option[value=""]').remove();
                    // $('#kelurahan').selectpicker('refresh');
            },
            error: function(data) {
                console.log(data);
                $('#modal-loader-setdata').modal('hide');
            }
        });
    }
</script>
@endpush
