@extends('layouts.homebsb')
@section('title')
    <div class="row clearfix">
        <div class="col-md-12 m-b-0">
            <h1 class="font-24">SURAT PENDAFTARAN OBJEK PAJAK DAERAH (SPOPD) - PAJAK REKLAME</h1>
        </div>
    </div>
@endsection

@section('content')
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="body">
                    <h3 style="text-align:center;margin-bottom:20px"> PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA <br>
                        BADAN PENDAPATAN DAERAH <br>
                        <span style="font-size: 19px; margin-top: 10px; display: inline-block;"> Jl. Abdul Muis No.66
                            Telp.3865580-85 Fax.3865788 Jakarta 10110 </span>
                    </h3>
                    {{-- <input type="hidden" name="nomor_penetapan" id="nomor_penetapan" value="{{ $dataDetail->nomorpenetapan }}">
                    <input type="hidden" name="id_pelayanan" id="id_pelayanan" value="{{ $pelayananid }}"> --}}
                    <h5 style="text-align:center;"> SURAT PENDAFTARAN OBJEK PAJAK DAERAH (SPOPD) <br>
                        PAJAK REKLAME <br>
                        <span style="font-size: 14px; margin-top: 10px; display: inline-block;"> NOMOR
                            {{ $dataDetail->nomorpenetapan }} </span>

                    </h5>
                    @include('common.errors')
                    <div class="form-spopd m-t-5 m-b-5">
                        <div class="form-spopd-warning" {{ $max_keterlambatan <= 1 ? 'style="display:none;"' : '' }}>
                            <div class="alert alert-warning">
                                <strong>Peringatan</strong>. Nomor SKPD yang anda input adalah reklame BDU (Belum Daftar
                                Ulang). Silahkan klik tombol
                                <strong>Tambah SPOPD</strong> , jika ingin menambahkan SPOPD lebih dari 1 tahun masa pajak.
                            </div>
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <button type="button" class="btn btn-success waves-effect btn-add-form-spopd">
                                        <i class="material-icons">add_circle_outline</i>
                                        <span>Tambah SPOPD</span>
                                    </button>
                                </div>
                            </div>

                        </div>
                        <div class="form-spopd-content">
                            <ul class="nav nav-tabs tab-nav-right form-spopd-tab-nav" role="tablist">
                            </ul>
                            <form action="{{ url('wp/reklame/createpelayananmultiple') }}" method="post"
                                enctype="multipart/form-data" id="form-perpanjangan">
                                @csrf
                                <input type="hidden" name="max_keterlambatan" id="max_keterlambatan"
                                    value="{{ $max_keterlambatan }}">
                                <input type="hidden" name="nomor_penetapan" id="nomor_penetapan"
                                    value="{{ $dataDetail->nomorpenetapan }}">
                                <input type="hidden" name="id_pelayanan" id="id_pelayanan" value="{{ $pelayananid }}">

                                <div class="tab-content form-spopd-tab-content">
                                </div>
                                <div>
                                    <label class="form-label">Syarat dan Ketentuan</label>
                                    {{-- <blockquote>
                                        <p>Dengan menyadari sepenuhnya akan segala akibat termasuk sanksi-sanksi sesuai
                                            dengan ketentuan Perundang-undangan yang berlaku, saya menyatakan bahwa apa yang
                                            telah saya beri tahukan di atas, beserta lampiran-lampirannya adalah benar dan
                                            lengkap.</p>
                                    </blockquote> --}}
                                    <div
                                        style="height: 200px; overflow-y: scroll; font-size: 11px; text-align: justify;padding: 10px;">
                                        <p>
                                            BERDASARKAN PERMOHONAN AKUN PAJAK ONINE YANG SAYA AJUKAN DAN DATA/INFORMASI/
                                            KETERANGAN YANG TELAH SAYA ISI SERTA JELASKAN DALAM FORMULIR REGISTRASI APLIKASI
                                            PAJAK ONLINE (UNTUK SELANJUTNYA DISEBUT SEBAGAI DATA), MAKA DENGAN INI SAYA
                                            MENYATAKAN SEBAGAI BERIKUT: <br>
                                            <ol>
                                                <li>BAHWA SAYA MEMBERIKAN DATA DALAM KEADAAN SEHAT JASMANI DAN ROHANI DAN TIDAK
                                                    DALAM KONDISI DIPAKSA;</li>
                                                <li>BAHWA SAYA ADALAH ORANG YANG BERHAK DAN BERWENANG DALAM MEMBERIKAN DATA;
                                                </li>
                                                <li>BAHWA DATA ADALAH BENAR DAN SAH DAN DAPAT DIPERTANGGUNGJAWABKAN KEBENARAN
                                                    DAN
                                                    KESAHIANNYA;</li>
                                                <li>BAHWA OBJEK PAJAK YANG DIMOHONKAN TIDAK ADA PERMASALAHAN DAN TIDAK DALAM
                                                    SENGKETA KEPEMILIKAN DENGAN PIHAK MANAPUN, BAIK SENGKETA TERHADAP SUBYEK
                                                    PEMEGANG HAK, MAUPUN OBYEK HAK, TANDA-TANDA BATAS ATAU TANAMAN/BANGUNAN YANG
                                                    ADA
                                                    DIATAS OBJEK PAJAK TERSEBUT;</li>
                                                <li>BAHWA AKAN MENGIKUTI SEMUA KETENTUAN YANG ADA PADA PELAYANAN YANG DIBERIKAN;
                                                </li>
                                                <li>BAHWA DATA TIDAK MELANGGAR PERATURAN PERUNDANG-UNDANGAN YANG BERLAKU;</li>
                                                <li>BAHWA DATA TELAH DIISI DENGAN CARA DAN PROSEDUR YANG BENAR DAN TIDAK TERJADI
                                                    KESALAHAN APAPUN TERMASUK TETAPI TIDAK TERBATAS ATAS KESALAHAN PENULISAN,
                                                    DALAM
                                                    BENTUK DAN CARA APAPUN;</li>
                                                <li>BAHWA SAYA MENYADARI BAHWA APAPUN YANG DIKELUARKAN OLEH INSTANSI YANG
                                                    DIMOHON
                                                    BERDASARKAN PERMOHONAN DENGAN DATA INI (TERMASUK TETAPI TIDAK TERBATAS
                                                    KEPADA
                                                    INFORMASI, KETERANGAN, PENJELASAN, SURAT, SURAT KETERANGAN, SURAT KEPUTUSAN,
                                                    SURAT PERSETUJUAN), TIDAK MEMBERIKAN HAK, KEWENANGAN, REKOMENDASI,
                                                    PERSETUJUAN
                                                    APAPUN KECUALI APA YANG BENAR-BENAR DISEBUTKAN DALAM SURAT KETERANGAN, SURAT
                                                    KEPUTUSAN, SURAT PERSETUJUAN DAN/ATAU DALAM BENTUK APAPUN YANG DIBERIKAN
                                                    OLEH
                                                    INSTANSI DAN DAPAT DIBUKTIKAN DENGAN CARA-CARA YANG DIAKUI OLEH ATURAN
                                                    PERUNDANG-UNDANGAN YANG BERLAKU SEBAGAI HASIL/AKIBAT DARI PERMOHONAN
                                                    BERDASARKAN
                                                    DATA;</li>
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
                                                    INSTANSI
                                                    KEPADA SIAPA PERMOHONAN INI SAYA TUJUKAN, SEBAGAI AKIBAT TIDAK TERBUKTINYA
                                                    ANGKA
                                                    [1] SAMPAI DENGAN [6] DARI PERNYATAAN SAYA TERSEBUT DI ATAS BERDASARKAN
                                                    HUKUM/KEPUTUSAN PERADILAN/PERATURAN PERUNDANG-UNDANGAN YANG TERJADI SEBAGAI
                                                    AKIBATNYA;</li>
                                                <li>BADAN PENDAPATAN DAERAH PROVINSI DKI JAKARTA TIDAK BERTANGGUNG JAWAB ATAS
                                                    PIHAK-PIHAK YANG DIRUGIKAN SEBAGAI AKIBAT TIDAK TERBUKTINYA ANGKA [1] SAMPAI
                                                    DENGAN [11] DARI PERNYATAAN SAYA TERSEBUT DI ATAS;</li>
                                                <li>APABILA DIKEMUDIAN HARI DITEMUKAN BAHWA REKLAME TERSEBUT TIDAK MEMILIKI IZIN ATAU MENYALAHI ATURAN YANG BERLAKU TERKAIT PENYELENGGARAAN REKLAME MAKA PEMILIK REKLAME BERSEDIA UNTUK REKLAMENYA DIBONGKAR TANPA MENUNTUT GANTI RUGI PAJAK YANG SUDAH DIBAYARKAN</li>
                                                <li class="text_uppercase">
                                                    Saya menyatakan bahwa isian pada formulir dan lampirannya adalah benar dan lengkap.
                                                </li>
                                                <li class="text_uppercase">
                                                    Terhadap adanya pelanggaran ketentuan tentang izin, tata ruang, dan pelanggaran lainnya; maka reklame ini dapat ditertibkan oleh Organisasi Perangkat Daerah yang berwenang.
                                                </li>
                                                <li class="text_uppercase">
                                                    Saya bersedia membongkar reklame setelah masa pajak berakhir dan melaporkan penutupannya ke UPPPD.
                                                </li>
                                                <li class="text_uppercase">
                                                    Apabila reklame tetap tayang dalam jangka waktu 30 hari setelah berakhirnya masa pajak, maka SKPD dapat diterbitkan untuk masa pajak setelah berakhirnya masa pajak dalam SPOPD ini.
                                                </li>
                                            </ol>
                                        </p>
                                    </div>
                                    <div class="form-group">
                                        <input type="checkbox" name="agreement" id="agreement" class="filled-in chk-col-red"
                                            required>
                                        <label for="agreement">Saya setuju untuk melanjutkan prosesnya</label>
                                    </div>
                                </div>
                                <div style="display: flex; justify-content: flex-end;">
                                    <a href="{{ url()->previous() }}" class="btn btn-danger waves-effect m-r-15"> Kembali
                                    </a>
                                    <input class="btn btn-primary waves-effect" type="submit" name="submit"
                                        value="Simpan">
                                </div>
                            </form>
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
                    <img src="{{ asset('images/loader.gif') }}"><br>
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
    <!-- DateTime Picker -->
    <link
        href="{{ asset('template/adminbsb') }}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
        rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.8.0/dist/leaflet.css"
        integrity="sha512-hoalWLoI8r4UszCkZ5kL8vayOGVae1oxXe/2A4AO6J9+580uKHDO3JdHb7NzwwzK5xr/Fs0W40kiNHxM9vyTtQ=="
        crossorigin="" />
@endpush

@push('script')
    <!-- Input Mask Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
    <!-- JQuery Steps JS -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-steps/jquery.steps.js"></script>
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-validation/jquery.validate.js"></script>

    <!-- Select Plugin Js -->
    <script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
    <!-- Moment Plugin JS -->
    <script src="{{ asset('template/adminbsb') }}/plugins/momentjs/moment.js"></script>
    <!-- DateTime Picker -->
    <script
        src="{{ asset('template/adminbsb') }}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js">
    </script>
    <script src="https://unpkg.com/leaflet@1.8.0/dist/leaflet.js"
        integrity="sha512-BB3hKbKWOc9Ez/TAwyWxNXeoV9c1v6FIeYiBieIWkpLjauysF18NzgR1MBNBXf8/KABdlkX68nAhlwcDFLGPCQ=="
        crossorigin=""></script>

    <script type="text/javascript">
        $(window).keydown(function(event){
            if(event.keyCode == 13) {
                event.preventDefault();
                return false;
            }
        });
        var valid_to_submit = true;
        var skpdlb_valid = false;
        var skpdlb_valid_list = [];


        function setAktifSkpdlb(id, value) {
            // console.log(id);
            // console.log($('#is_kompensasi'+id).is(":checked"));

            if (value == 1) {
                $('#kompensasi_true'+id).css("display", "");
                $('#kompensasi_false'+id).css("display", "none");
                $('#no_skpd_lb'+id).val($('#nomor_penetapan').val());
                $('#no_skpd_lb'+id).prop('readonly', true);
            }else{
                $('#kompensasi_true'+id).css("display", "none");
                $('#kompensasi_false'+id).css("display", "");
                // $('#no_skpd_lb' + last_id).val($('#nomor_penetapan').val());
                var no_skpdlb = $('#no_skpd_lb'+id).val();
                skpdlb_valid = false;
                skpdlb_valid_list.splice(skpdlb_valid_list.indexOf(no_skpdlb), 1);
                $('#no_skpd_lb'+id).val('');
                $('#no_skpd_lb'+id).prop('readonly', false);
            }
        }

        function check_skpdlb(val, id) {
            if ($('#is_kompensasi'+id).is(":checked")) {
                $.ajax({
                    url: "{{ url('wp/reklame/checkSkpdlb/') }}",
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        skpd_lb: val,
                        _token: '{{ csrf_token() }}',
                    },
                    success: function(data) {
                        $('#is-kompensasi'+id+'-load').hide();
                        swal("Perhatian", data.message, "success");
                        skpdlb_valid = true;
                        skpdlb_valid_list.push(val);
                    },
                    error: function(data) {
                        $('#is-kompensasi'+id+'-load').hide();
                        swal("Peringatan",data.responseJSON.message, "error");
                        skpdlb_valid = false;
                    },
                    beforeSend: function( xhr ) {
                        $('#is-kompensasi'+id+'-load').show();
                    }
                });
            }
        }

        var $validate_perpanjangan = $('#form-perpanjangan').validate({
            rules: {
                'agreement': {
                    required: true
                },
                'jeniswp': {
                    required: true
                },
                'emailwp': 'email'
            },
            ignore: [],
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
                swal("Perhatian",
                    "Kolom bertanda (*) harus diisi!\ndan Anda harus menyetujui Syarat dan Ketentuan untuk melanjutkan!",
                    "error");
            },
            submitHandler: function(form, event) {
                event.preventDefault();
                // console.log('ready submit');
                // console.log(valid_to_submit);
                // form.submit();
                // var nilaikontrak = clean_number($('#nilaikontrak').val());
                // let jeniswp = $("input[name='jeniswp']:checked").val().toLowerCase();
                // form.submit();
                // if (nilaikontrak) {
                //     var nomorpenetapan = '{{ $dataDetail->nomorpenetapan }}';
                //     var masapajak = $('#masapajak').val();
                //     var luas = $('#luas').val();

                //     var hasil = false;
                if (valid_to_submit) {
                    var post_data = new FormData($('#form-perpanjangan')[0]);
                    post_data.append('form_multiple', $('.form-spopd-nav-list').length);
                    post_data.append('skpdlb_list', skpdlb_valid_list);

                    $.ajax({
                        url: $('#form-perpanjangan').attr("action"),
                        type: 'POST',
                        data: post_data,
                        processData: false,
                        contentType: false,
                        dataType: "JSON",
                        beforeSend: function() {
                            // block_page('Data sedang di proses . . ');
                            $('#modal-loader').modal({
                                backdrop: 'static',
                                keyboard: false
                            });
                        },
                        success: function(data) {
                            console.log(data);
                            // $.unblockUI();
                            if (data.code == 200) {
                                // eval(data.response.redirect);
                                window.location.href = `{{ url('wp/reklame/') }}`;
                            } else {
                                swal("Perhatian", data.message, "error");
                            }
                            $('#modal-loader').modal('hide');
                        },
                        error: function(data) {
                            // $.unblockUI();
                            // notif('error', data.statusText, data.responseJSON.response.message);
                        },
                        complete: function() {

                        }
                    });
                } else {

                }

                // } else {
                //     form.submit();
                // }
            }
        });
        $(document).ready(function() {
            if ($("input[name='kodejenisreklame']:checked").val() == "0107") {
                $("#masadetik").show();
                $("#inputmasadetik").prop("required", true);
            }
            $(".form-line").removeClass("focused");
            for (index = 1; index <= 4; index++) {
                calculateLuas(index);
            }
            $('.btn-add-form-spopd').click(function() {
                var last_id = $('.form-spopd-nav-list').length;
                var max_id = parseInt($('#max_keterlambatan').val());
                $.ajax({
                    url: "{{ url('wp/reklame/pelayanan/form/spopd') }}",
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: last_id,
                        nomor_penetapan: $('#nomor_penetapan').val(),
                        id_pelayanan: $('#id_pelayanan').val()
                    },
                    type: 'GET',
                    success: function(data) {
                        $('.form-spopd-tab-nav').append(
                            '<li role="presentation" class="form-spopd-nav-list"><a href="#form-spopd-' +
                            (last_id + 1) +
                            '" data-toggle="tab" aria-expanded="false">Form SPOPD ' + (
                                last_id + 1) + '</a></li>'
                        ).last();

                        $('.form-spopd-tab-content').append(
                            '<div role="tabpanel" class="tab-pane fade" id="form-spopd-' + (
                                last_id + 1) + '">' + data + '</div>'
                        ).last();

                        $('.form-spopd-tab-nav li:last-child a').tab('show');
                        var awal_pasang = $('#awalpasangbaru' + last_id).data('awalPasang');
                        var batas_pasang = $('#akhirpasangbaru' + last_id).data('batasPasang');
                        $('#no_skpd_lb' + last_id).val($('#nomor_penetapan').val());

                        $('.akhirpasangbaru').bootstrapMaterialDatePicker({
                            format: 'YYYY-MM-DD',
                            clearButton: true,
                            weekStart: 1,
                            time: false,
                            minDate: awal_pasang,
                            maxDate: batas_pasang
                        });

                        $('.currency').inputmask('decimal', {
                            'alias': 'numeric',
                            'groupSeparator': '.',
                            'autoGroup': true,
                            'digits': 0,
                            'radixPoint': ",",
                            'digitsOptional': false,
                            'allowMinus': false
                        });

                        $('.nilaikontrak').change(function() {
                            if ($(this).val() < 1) {
                                eval("$validate_perpanjangan.showErrors({'nilai_kontrak[" +
                                    last_id +
                                    "]': 'Inputan tidak boleh kurang dari 1'});");
                                $(this).val('');
                                $validate_perpanjangan.valid();
                            }
                        });

                        $(".only-number").on("keypress keyup blur", function (event) {
                            $(this).val(
                                $(this)
                                .val()
                                .replace(/[^\d.]/ig, "")
                            );
                            if (!$.inArray(event.which, [44, 46, 188, 190]  ) && (event.which < 48 || event.which > 57)) {
                                event.preventDefault();
                            }
                        });

                        $('.txt-skpdlb').on('blur', function(e) {
                            console.log(e);
                            console.log(e.target.dataset.id);

                            if (e.target.value != '') {
                                check_skpdlb(e.target.value, e.target.dataset.id);
                            }
                        });
                        $('.txt-skpdlb').on('keyup', function(e) {
                            if ((e.target.value != '') && (e.keyCode == 13)) {
                                console.log(e);
                            console.log(e.target.dataset.id);

                                check_skpdlb(e.target.value, e.target.dataset.id);
                            }
                        });

                        // console.log($('#alamatpasang'+last_id).val());
                        // console.log($('#nokavpasang'+last_id).val());
                        // console.log($('#kelurahanpemasangan'+last_id).val());
                        // console.log($('#kecamatanpemasangan'+last_id).val());
                        // console.log($('#kabkotpemasangan'+last_id).val());
                        var alamat = $('#alamatpasang' + last_id).val().replace(/JL./g,
                        'JALAN');
                        $.ajax({
                            url: "https://nominatim.openstreetmap.org/search.php?q=" +
                                alamat + ',' + $('#kelurahanpemasangan' + last_id)
                            .val() + ',' + $('#kecamatanpemasangan' + last_id).val() +
                                ',' + $('#kabkotpemasangan' + last_id).val() +
                                '&polygon_geojson=1&format=jsonv2',
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                console.log('get map address');
                                console.log(data);
                                if (data.length > 0) {
                                    eval("var map" + last_id + " = L.map('map" +
                                        last_id + "').setView([" + data[0].lat +
                                        ", " + data[0].lon + "], 17);");
                                    eval("L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 23, attribution: '© OpenStreetMap' }).addTo(map" +
                                        last_id + ")");
                                    eval("var marker" + last_id + " = L.marker([" +
                                        data[0].lat + ", " + data[0].lon +
                                        "]).addTo(map" + last_id + ");");
                                    eval("marker" + last_id +
                                        ".bindPopup('<b>Titik Pasang</b>').openPopup();"
                                        );
                                    eval("map" + last_id +
                                        ".on('click', function(e) { $('#longitude" +
                                        last_id +
                                        "').val(e.latlng.lng); $('#latitude" +
                                        last_id +
                                        "').val(e.latlng.lat); marker" +
                                        last_id + ".setLatLng(e.latlng); });");

                                    $('#longitude' + last_id).val(data[0].lon);
                                    $('#latitude' + last_id).val(data[0].lat);

                                } else {
                                    eval("var map" + last_id + " = L.map('map" +
                                        last_id +
                                        "').setView(['-6.1780197908383965', '106.81855556190779'], 17);"
                                        );
                                    eval("L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 23, attribution: '© OpenStreetMap' }).addTo(map" +
                                        last_id + ")");
                                    eval("var marker" + last_id +
                                        " = L.marker(['-6.1780197908383965', '106.81855556190779']).addTo(map" +
                                        last_id + ");");
                                    eval("marker" + last_id +
                                        ".bindPopup('<b>Titik Pasang</b>').openPopup();"
                                        );
                                    eval("map" + last_id +
                                        ".on('click', function(e) { $('#longitude" +
                                        last_id +
                                        "').val(e.latlng.lng); $('#latitude" +
                                        last_id +
                                        "').val(e.latlng.lat); marker" +
                                        last_id + ".setLatLng(e.latlng); });");

                                    $('#longitude' + last_id).val(
                                        '106.81855556190779');
                                    $('#latitude' + last_id).val(
                                        '-6.1780197908383965');
                                }
                            },
                            error: function(data) {
                                console.log('get address error');
                                $('#' + type + pemilik + '-load').hide();
                            }
                        });
                        // var map = L.map('map'+last_id).setView([51.505, -0.09], 13);
                        // L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        //     maxZoom: 19,
                        //     attribution: '© OpenStreetMap'
                        // }).addTo(map);
                        // console.log(map);
                    },
                    error: function(data) {
                        console.log(data);
                    }
                });

                if (last_id >= max_id) {
                    $('.form-spopd-warning').html('');
                }

            });
        });

        $(function() {
            //Horizontal form basic

            $.AdminBSB.select.activate();
            // $('.akhirpasangbaru').bootstrapMaterialDatePicker({
            //     format: 'YYYY-MM-DD',
            //     clearButton: true,
            //     weekStart: 1,
            //     time: false
            // });
            $('#noppbb').inputmask('99.99.999.999.999.9999.9', {
                placeholder: '__.__.___.___.___.____._'
            });

            // checkWajibPajak();
            $(".btn-add-form-spopd").ready(function() {
                $(".btn-add-form-spopd").trigger('click');
            });

            $('input:text.checked-require').on('keyup', function() {
                console.log('here');
            });
        });

        function setButtonWavesEffect(event) {
            $(event.currentTarget).find('[role="menu"] li a').removeClass('waves-effect');
            $(event.currentTarget).find('[role="menu"] li:not(.readonly) a').addClass('waves-effect');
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
                    if (input.files[0].size > 3145728) {
                        swal("Perhatian", "File yang di input tidak boleh lebih dari 3MB.", "error");
                    } else {
                        if (!isImage(ext)) {
                            alert('file yang di input tidak betul.')
                            $('#imagedokumenpendukung' + id).val('');
                            $('#display-image-dokumen-pendukung' + id).attr('src',
                                "{{ asset('images/no-image.jpg') }}");
                        } else {
                            if (ext == 'xls' || ext == 'xlsx') {
                                $('#display-image-dokumen-pendukung' + id).attr('src',
                                    "{{ asset('images/excel.png') }}");
                            } else if (ext == 'pdf') {
                                $('#display-image-dokumen-pendukung' + id).attr('src',
                                    "{{ asset('images/pdf.png') }}");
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

        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;

            return true;
        }

        function toggleWilayah(pemilik) {
            let wilayah = $("#wilayah" + pemilik).val();
            // let type = 'nik';
            if (wilayah === 'pribadi') {
                $('#nik' + pemilik).prop('required', true);
                $('#divnik' + pemilik).show();
                $('#divnpwp' + pemilik).hide();
                $('#npwp' + pemilik).prop('required', false);

                //set off readonly
                $('#pemilik' + pemilik).prop('readonly', false);
                $('#alamat' + pemilik).prop('readonly', false);
                $('#rt' + pemilik).prop('readonly', false);
                $('#rw' + pemilik).prop('readonly', false);
                $('#kdpos' + pemilik).prop('readonly', false);
                $('#kelurahan' + pemilik).prop('readonly', false);
                $('#kecamatan' + pemilik).prop('readonly', false);
                $('#kabkot' + pemilik).prop('readonly', false);

            } else {
                $('#divnpwp' + pemilik).show();
                $('#divnik' + pemilik).hide();
                $('#nik' + pemilik).prop('required', false);
                $('#npwp' + pemilik).prop('required', true);
                //set off readonly
                $('#pemilik' + pemilik).prop('readonly', true);
                $('#alamat' + pemilik).prop('readonly', true);
                $('#rt' + pemilik).prop('readonly', true);
                $('#rw' + pemilik).prop('readonly', true);
                $('#kdpos' + pemilik).prop('readonly', true);
                $('#kelurahan' + pemilik).prop('readonly', true);
                $('#kecamatan' + pemilik).prop('readonly', true);
                $('#kabkot' + pemilik).prop('readonly', true);
            }
            // if (wilayah == 'badanusaha') {
            //     type = 'npwp';
            //     $('#divnpwp' + pemilik).show();
            //     $('#divnik' + pemilik).hide();
            //     if (pemilik === 'pribadi') {
            //         $('#nik' + pemilik).prop('required', false);
            //         $('#npwp' + pemilik).prop('required', true);
            //     }
            // };
        }

        function checkData(pemilik, type) {
            console.log($('#wilayah' + pemilik).val());
            $('#nik' + pemilik + '-error').hide();
            $('#npwp' + pemilik + '-error').hide();
            $('#nik' + pemilik + '-load').hide();
            $('#npwp' + pemilik + '-load').hide();
            id = $('#' + type + pemilik).val();
            if (type == 'npwp') {
                $('#' + type + pemilik + '-load').show();
                $.ajax({
                    url: "{{ url('checkNPWPV2') }}",
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id,
                        type: type
                    },
                    type: 'POST',
                    dataType: 'json',
                    success: function(data) {
                        $('#pemilik' + pemilik).val(data.nama);
                        $('#alamat' + pemilik).val(data.alamat);
                        $('#rt' + pemilik).val(data.rt);
                        $('#rw' + pemilik).val(data.rw);
                        $('#kdpos' + pemilik).val(data.kdpos);
                        $('#kelurahan' + pemilik).val(data.kelurahan);
                        $('#kecamatan' + pemilik).val(data.kecamatan);
                        $('#kabkot' + pemilik).val(data.kabkot);

                        $('#' + type + pemilik + '-load').hide();
                        if (!data.valid) {
                            $('#' + type + pemilik + '-error').html(data.message);
                            $('#' + type + pemilik + '-error').show();
                        }
                    },
                    error: function(data) {
                        $('#' + type + pemilik + '-load').hide();
                        console.log(data);
                    }
                });
            } else if (type == 'nik') {
                if ($('#wilayah' + pemilik).val() == 'pribadi') {
                    checkNIK({
                        'type': type,
                        'pemilik': pemilik,
                        'nik': id,
                        'nama': $('#pemilik' + pemilik).val(),
                        'formid': pemilik.substring(pemilik.length - 1)
                    });
                }
            }
        }

        function checkWajibPajak(id = null) {
            if (id != null) {
                var jeniswp = $("input[name='jeniswp[" + id + "]']:checked").val();
                if (jeniswp == 'PRIBADI') {
                    $('#dikuasakan' + id).show();
                    $('#kdperhitunganpajak' + id).val("N");
                    $('#biro-requred' + id).hide();
                    $("#nilaikontrak" + id).prop("required", false);
                    $("#kuasa" + id).prop("required", true);
                    $('#idbiro' + id).prop('required', false);
                    $('#idbiro' + id).selectpicker('refresh');
                } else if (jeniswp == "BIRO") {
                    $('#dikuasakan' + id).hide();
                    $('#diberikankuasa' + id).hide();
                    $('#jenisperhitunganpajak' + id).val("NILAI KONTRAK");
                    $('#kdperhitunganpajak' + id).val("K");
                    $('#kuasa' + id).prop('checked', false);
                    $('#tidakkuasa' + id).prop('checked', false);
                    $('#biro-requred' + id).show();
                    $("#kuasa" + id).prop("required", false);
                    $("#nilaikontrak" + id).prop("required", true);
                    $('#idbiro' + id).prop('required', true);
                    $('#idbiro' + id).selectpicker('refresh');
                }
                checkBiro(id);
                checkKuasa(id);
            }
        }

        function checkKuasa(id = null) {
            if (id != null) {
                var jeniskuasa = $("input[name='jeniskuasa[" + id + "]']:checked").val();
                if (jeniskuasa == 'DIKUASAKAN') {
                    $('#diberikankuasa' + id).show();
                    $('#namakuasa' + id).val('{{ $user->nama }}');
                    $('#alamatkuasa' + id).val('{{ $user->alamat }}');
                    $('#rtkuasa' + id).val('{{ $user->rt }}');
                    $('#rwkuasa' + id).val('{{ $user->rw }}');
                    $('#kdposkuasa' + id).val('{{ $user->kdpos }}');
                    $('#kelurahankuasa' + id).val('{{ $user->kelurahan }}');
                    $('#kecamatankuasa' + id).val('{{ $user->kecamatan }}');
                    $('#kabkotkuasa' + id).val('{{ $user->kabkot }}');
                    $('#notelpkuasa' + id).val('{{ $user->telp }}');
                    $('#emailkuasa' + id).val('{{ $user->alamatemail }}');
                    $('#provinsikuasa' + id).val('{{ $user->provinsi }}');
                } else {
                    $('#diberikankuasa' + id).hide();
                    $('.kuasa' + id).val('')
                }
            }

        }

        function checkBiro(id = null) {
            if (id != null) {
                var idbiro = $('#idbiro' + id).val();
                var jeniswp = $("input[name='jeniswp[" + id + "]']:checked").val();
                if (idbiro) {
                    $('#nilaikontrak-requred' + id).show();
                    $('#nilaikontrak' + id).prop('readonly', false);
                    $('#nilaikontrak' + id).prop('required', true);
                    $('#jenisperhitunganpajak' + id).val("NILAI KONTRAK");
                    $('#kdperhitunganpajak' + id).val("K");
                } else {
                    $('#nilaikontrak' + id).prop('readonly', true);
                    $('#nilaikontrak' + id).prop('required', false);
                    $('#nilaikontrak-requred' + id).hide();
                    if (jeniswp == 'PRIBADI') {
                        $('#jenisperhitunganpajak' + id).val("NILAI SEWA REKLAME");
                        $('#kdperhitunganpajak' + id).val("N");
                    }
                }
                $("#nilaikontrak" + id).val(null)
            }
        }

        function validasiTanggalPemasangan(id = null) {
            if (id != null) {
                var awalpasangbaru = new Date($("#awalpasangbaru" + id).val());
                var akhirpasangbaru = new Date($("#akhirpasangbaru" + id).val());
                var batasakhirpasang = new Date($("#awalpasangbaru" + id).val());
                new Date(batasakhirpasang.setFullYear(awalpasangbaru.getFullYear() + 1));
                new Date(batasakhirpasang.setDate(awalpasangbaru.getDate() - 1));
                var difdate = akhirpasangbaru - awalpasangbaru;
                difdate = Math.ceil(difdate / (1000 * 3600 * 24));
                if ($('#akhirpasangbaru' + id).val().length > 0 && akhirpasangbaru > awalpasangbaru) {
                    if (akhirpasangbaru > batasakhirpasang) {
                        swal("Perhatian", "Maksimal Perpanjangan adalah 1 Tahun", "error");
                        $('#akhirpasangbaru' + id).val('');
                        $('#masapajak' + id).val('');
                    } else {
                        $('#masapajak' + id).val(difdate + 1);
                    }
                } else {
                    swal("Perhatian", "Masa Pajak Berakhir terbaru salah!", "error");
                    $('#akhirpasangbaru' + id).val('');
                    $('#masapajak' + id).val('');
                }
            }

        }

        function calculateLuas(index) {
            let panjang = $('#panjang' + index).val();
            let lebar = $('#lebar' + index).val();
            let calc = panjang * lebar;
            let hasilTotal = Math.round(calc * 100) / 100;
            $('#total' + index).val(hasilTotal);
            let luas = 0;
            let muka = 0;
            for (i = 1; i <= 4; i++) {
                luas = luas + parseFloat($('#total' + i).val());
                if (parseFloat($('#total' + i).val()) > 0) {
                    muka = muka + 1;
                }
            }
            luas = Math.round(luas * 100) / 100;
            $('#luas').val(luas);
            $('#muka').val(muka);
        }

        function clean_number(numb) {
            var x = parseInt(String(numb).replace(/\./gi, ''));
            if (x > 0) {
                return x;
            } else {
                return 0;
            }
        }

        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;

            return true;
        }

        function checkJenis(jenisreklame, formid) {
            if ($.inArray(jenisreklame, [0900, 0107, 1000])) {
                $("#masadetik" + formid).show();
                $("#inputmasadetik" + formid).prop("required", true);
            } else {
                $("#masadetik" + formid).hide();
                $("#inputmasadetik" + formid).prop("required", false);
            }
        }

        function checkNK(id) {
            console.log(id);
            var nilaikontrak = clean_number($('#nilaikontrak' + id).val());
            var masapajak = $('#masapajak' + id).val();
            var luas = $('#luas' + id).val();
            var nomorpenetapan = $('#nomor_penetapan').val();
            var hasil = false;
            $.ajax({
                url: "{{ url('wp/reklame/checkNK') }}",
                data: {
                    _token: '{{ csrf_token() }}',
                    nomorpenetapan: nomorpenetapan,
                    masapajak: masapajak,
                    luas: luas
                },
                type: 'POST',
                async: false,
                error: function(standarNK) {
                    console.log(standarNK);
                }
            }).then(function(standarNK) {
                // console.log(standarNK);
                // standarNK = parseInt(standarNK);
                // nilaikontrak = parseInt(nilaikontrak);
                if (nilaikontrak < standarNK) {
                    swal("Perhatian",
                        "Maaf nilai kontrak anda lebih kecil dari standard nilai kontrak!",
                        "error");
                }
            });
        }

        function checkPerhitungan(id) {
            console.log($('#kdperhitunganpajak' + id).val());
            if ($('#kdperhitunganpajak' + id).val() == 'K') {
                $('#idbiro' + id).prop('required', true);
                $('#idbiro' + id).selectpicker('refresh');
                $('#nilaikontrak' + id).prop('readonly', false);
                $('#nilaikontrak' + id).prop('required', true);
            } else {
                $('#idbiro' + id).prop('required', false);
                $('#idbiro' + id).selectpicker('refresh');
                $('#nilaikontrak' + id).val('');
                $('#nilaikontrak' + id).prop('readonly', true);
                $('#nilaikontrak' + id).prop('required', false);
            }
        }

        // var $validate_perpanjangan = $('#form-perpanjangan').show();


        function checkNIK(request) {
            $.ajax({
                url: "{{ url('checkNIKV2') }}",
                data: {
                    _token: '{{ csrf_token() }}',
                    id: request.nik,
                    type: 'nik',
                    jeniswp: '1',
                    nama: request.nama,
                    formid: request.formid
                },
                type: 'POST',
                dataType: 'json',
                beforeSend: function() {
                    // $('#loadnik').css('display', '');
                    $('#' + request.type + request.pemilik + '-load').show();
                },
                success: function(data) {
                    $('#' + request.type + request.pemilik + '-load').hide();
                    console.log(request.pemilik);
                    let status_check = data.valid;
                    if (data.NAMA_LGKP == 'Tidak Sesuai') {
                        $('#pemilik' + request.pemilik + '-error').html(
                            'Nama yang anda input tidak sesuai dengan nomor induk kependudukan');
                        $('#pemilik' + request.pemilik + '-error').show();
                        $('#pemilik' + request.pemilik).parents('.form-line').addClass('error');
                        $('#pemilik' + request.pemilik).attr("aria-invalid", true);
                        valid_to_submit = false;
                        eval("$validate_perpanjangan.showErrors({'nama" + request.formid + "[" + request
                            .formid +
                            "]': 'Nama yang anda input tidak sesuai dengan nomor induk kependudukan'});");
                        $validate_perpanjangan.valid();
                    } else {
                        // $validate_perpanjangan.showErrors({
                        //     comp: 'Tidak Sesuai'
                        // });
                        $('#pemilik' + request.pemilik).parents('.form-line').removeClass('error');
                        $('#pemilik' + request.pemilik + '-error').html('');
                        $('#pemilik' + request.pemilik + '-error').hide();
                        $('#pemilik' + request.pemilik).attr("aria-invalid", false);

                        valid_to_submit = true;
                    }


                    // if (data.ALAMAT == 'Tidak Sesuai') {

                    //     $validate_register.showErrors({
                    //         'alamat': 'Tidak Sesuai'
                    //     });
                    //     status_check = false;
                    // }
                    // if (data.NO_RT == 'Tidak Sesuai') {

                    //     $validate_register.showErrors({
                    //         'rt': 'Tidak Sesuai'
                    //     });
                    //     status_check = false;
                    // }
                    // if (data.NO_RW == 'Tidak Sesuai') {
                    //     $validate_register.showErrors({
                    //         'rw': 'Tidak Sesuai'
                    //     });
                    //     status_check = false;
                    // }
                    // if (data.KEL_NAME == 'Tidak Sesuai') {
                    //     $validate_register.showErrors({
                    //         'kelurahan': 'Tidak Sesuai'
                    //     });
                    //     status_check = false;
                    // }
                    // if (data.KEC_NAME == 'Tidak Sesuai') {
                    //     $validate_register.showErrors({
                    //         'kecamatan': 'Tidak Sesuai'
                    //     });
                    //     status_check = false;
                    // }
                    // if (data.KAB_NAME == 'Tidak Sesuai') {
                    //     $validate_register.showErrors({
                    //         'kabupaten': 'Tidak Sesuai'
                    //     });
                    //     status_check = false;
                    // }

                    // if (data.PROP_NAME == 'Tidak Sesuai') {
                    //     $validate_register.showErrors({
                    //         'provinsi': 'Tidak Sesuai'
                    //     });
                    //     status_check = false;
                    // }





                },
                error: function(data) {
                    console.log(data);
                    // $('#wp-' + type + '-error').html(
                    //     "Layanan pengecekan sedang mengalami gangguan, silakan coba beberapa saat lagi!"
                    // );
                    // $('#wp-' + type + '-error').show();
                    // $('#loadwp-' + type).hide();
                }
            });
            // jeniswp = $('input[name=jeniswp]:checked').val();
            // if ($('#perorangan').is(':checked')) {
            //     type = 'nik';
            //     id = $('#wp-nik').val();
            //     nama = $('#wp-nama').val();
            //     alamat = $('#wp-alamat').val();
            //     rt = $('#wp-rt').val();
            //     rw = $('#wp-rw').val();
            //     kelurahan = $('#wp-kelurahan').val();
            //     kecamatan = $('#wp-kecamatan').val();
            //     kabupaten = $('#wp-kabupaten').val();
            // }

            // $('#loadwp-'+type).show();
            // if (jeniswp) {
            //
            // } else {
            //     alert('silahkan pilih dulu jenis wajib pajak');
            //     $('#loadwp-'+type).hide();
            // }
        }

        function copyDataForm(formid, type) {
            var form_before = parseInt(formid) - 1;
            console.log('type : ' + type);
            console.log('form now : ' + formid);
            console.log('form before : ' + form_before);


            if ($('#copy_' + type+formid).is(':checked')) {
                $('#wilayah' + type + formid).val($('#wilayah' + type + form_before).val());
                $('#wilayah' + type + formid).change();
                if ($('#wilayah' + type + form_before).val() == 'pribadi') {
                    $('#nik' + type + formid).val($('#nik' + type + form_before).val());
                    $('#nik' + type + formid).change();

                    $('#pemilik' + type + formid).val($('#pemilik' + type + form_before).val());
                    $('#pemilik' + type + formid).change();

                    $('#alamat' + type + formid).val($('#alamat' + type + form_before).val());
                    $('#rt' + type + formid).val($('#rt' + type + form_before).val());
                    $('#rw' + type + formid).val($('#rw' + type + form_before).val());
                    $('#kdpos' + type + formid).val($('#kdpos' + type + form_before).val());
                    $('#kelurahan' + type + formid).val($('#kelurahan' + type + form_before).val());
                    $('#kecamatan' + type + formid).val($('#kecamatan' + type + form_before).val());
                    $('#kabkot' + type + formid).val($('#kabkot' + type + form_before).val());
                    $('#notelp' + type + formid).val($('#notelp' + type + form_before).val());
                    $('#notelp' + type + formid).val($('#notelp' + type + form_before).val());
                } else {
                    $('#npwp' + type + formid).val($('#npwp' + type + form_before).val());
                    $('#npwp' + type + formid).change();
                }

                if (type == 'wp') {
                    $('#email' + type + formid).val($('#email' + type + form_before).val());
                    $('#notelp' + type + formid).val($('#notelp' + type + form_before).val());
                    $('#notelp' + type + formid).val($('#notelp' + type + form_before).val());

                }
            } else {
                $('#nik' + type + formid).val('');
                $('#pemilik' + type + formid).val('');
                $('#alamat' + type + formid).val('');
                $('#rt' + type + formid).val('');
                $('#rw' + type + formid).val('');
                $('#kdpos' + type + formid).val('');
                $('#kelurahan' + type + formid).val('');
                $('#kecamatan' + type + formid).val('');
                $('#kabkot' + type + formid).val('');
                $('#notelp' + type + formid).val('');
                $('#notelp' + type + formid).val('');
                $('#npwp' + type + formid).val('');
            }
            //wilayahtiang


        }

        function onMapClick(e, formid) {
            console.log(e);
            console.log(formid);

            // alert("You clicked the map at " + e.latlng);
            eval("marker" + formid + ".setLatLng(e.latlng);");
        }
    </script>
@endpush
