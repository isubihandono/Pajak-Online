@extends('layouts.registerbsb2')
@section('title', 'DAFTAR')
@section('content')
    <div class="signup-box">

        <div class="logo text-center p-t-35 p-b-30">
            <!--<img src="{{ asset('images/bprd_logo_white.png') }}" height="100">-->
        </div>
        <div class="col-lg-offset-2 col-md-offset-2 col-lg-8 col-md-8 col-sm-12 col-xs-12">
            <div class="card m-b-40"
                style="background-color:#ffffff;box-shadow: 0px 6px 10px 3px rgba(0,0,0,0.3),0px -1px 5px 3px rgba(0,0,0,0.2);border-radius: 10px;">
                @include('common.status')
                @include('common.errors')

                <form id="register_wp" method="POST" action="{{ url('/input_esppt') }}">
                    @csrf
                    <div class="body p-t-0 p-b-0 p-l-0 p-r-0">
                        <ul class="nav nav-tabs tab-col-none tab-nav-right text-center" role="tablist">
                            <li role="presentation" class="active" style="width: 100%;">
                                <a href="#home" data-toggle="tab"
                                    style="border-radius: 10px 10px 0 0; height: 50px; color: #5E5E5F;">
                                    Data Objek Pajak
                                </a>
                            </li>

                        </ul>
                        <div class="tab-content p-b-40 p-t-20 p-l-20 p-r-20">
                            <div role="tabpanel" class="tab-pane fade in active" id="home">
                                <div class="input-group">
                                    <input type="hidden" name="source" id="source" value="PajakOnline"></input>
                                    <label class="form-label">NOP PBB-P2<span class="col-red">*</span></label>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="nop" id="wp-nop"
                                                placeholder="NOP PBB P2" style="padding: 10px;" value="{{ old('nop') }}"
                                                required>
                                        </div>
                                    </div>



                                    <label class="form-label">Nama Wajib Pajak (Sesuai SPPT)<span
                                            class="col-red">*</span></label>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="nama" id="wp-nama"
                                                placeholder="Nama Lengkap" value="{{ old('nama') }}" required
                                                style="padding: 10px;">

                                        </div>
                                    </div>

                                    <label class="form-label">Tahun SPPT<span class="col-red">*</span></label>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input readonly type="text" class="form-control" name="thn_sppt" id="thn_sppt"
                                                placeholder="Tahun SPPT" value="{{ getTahunBerjalan() }}"
                                                style="padding: 10px;">

                                        </div>
                                    </div>

                                    <!-- <label class="form-label">Luas Bumi (Sesuai SPPT Tahun Konfirmasi)<span class="col-red">*</span></label>
                                        <div class="input-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="lbm" id="lbm" placeholder="Luas Bumi PBB P2" value="{{ old('lbm') }}" style="padding: 10px;">
                                            </div>
                                        </div> -->

                                    <!-- <label class="form-label">Luas Bangunan (Sesuai SPPT Tahun Konfirmasi)<span class="col-red">*</span></label>
                                        <div class="input-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="lbb" id="lbb" placeholder="Luas Bangunan PBB P2" value="{{ old('lbb') }}" style="padding: 10px;">
                                            </div>
                                        </div>
                                         -->
                                    <!-- <label class="form-label">Jumlah PBB yang Harus Dibayar (Sesuai SPPT Tahun Konfirmasi)<span class="col-red">*</span></label>
                                        <div class="input-group">
                                            <div class="form-line">

                                                <input type="text" class="form-control" name="jum_sppt" id="jum_sppt" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" value="{{ old('jum_sppt') }}" data-type="currency" placeholder="1,000,000.00" style="padding: 10px;">

                                            </div>
                                        </div> -->

                                </div>
                            </div>
                        </div>

                        <div class="body p-t-0 p-b-0 p-l-0 p-r-0">
                            <ul class="nav nav-tabs tab-col-none tab-nav-right text-center" role="tablist">
                                <li role="presentation" class="active" style="width: 100%;">
                                    <a href="#home" data-toggle="tab"
                                        style="border-radius: 10px 10px 0 0; height: 50px; color: #5E5E5F;">
                                        Data Pengunduh
                                    </a>
                                </li>

                            </ul>
                            <div class="tab-content p-b-40 p-t-20 p-l-20 p-r-20">
                                <div role="tabpanel" class="tab-pane fade in active" id="home">
                                    <div class="input-group">

                                        <div class="input-group">
                                            <input name="jeniswp" onchange="showFormWP();" type="radio" id="perorangan"
                                                class="with-gap radio-col-green" value="1" checked="checked" />
                                            <label for="perorangan">Perorangan</label>
                                            <input name="jeniswp" onchange="showFormWP();" type="radio" id="badan"
                                                class="with-gap radio-col-red" value="2" />
                                            <label for="badan">Badan</label>
                                        </div>
                                        <div id="formWP">
                                        </div>
                                        <div id="formWilayah">
                                        </div>

                                        <label class="form-label">Hubungan Pengunduh dengan Wajib Pajak sesuai SPPT<span
                                                class="col-red">*</span></label>
                                        <div class="input-group">
                                            <div class="form-line">
                                                <select id="hubungan" class="form-control" name="hubungan">
                                                    <option value="wajib pajak sendiri">Wajib Pajak Sendiri</option>
                                                    <option value="orang tua" style="z-index: 3">Orang tua</option>
                                                    <option value="suami istri" style="z-index: 3">Suami/Istri</option>
                                                    <option value="anak">Anak</option>
                                                    <option value="kuasa">Kuasa</option>
                                                </select>
                                            </div>
                                        </div>


                                        <label class="form-label">Nomor HP Pengunduh<span
                                                class="col-red">*</span></label>
                                        <div class="input-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="telp" id="telp"
                                                    value="{{ old('telp') }}" placeholder="Nomor Telepon"
                                                    style="padding: 10px; z-index: 1" >
                                            </div>
                                        </div>
                                        <label class="form-label">Alamat Email<span
                                                class="col-red">*</span></label>
                                        <div class="input-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="email" id="email"
                                                    value="{{ old('email') }}" placeholder="Alamat Email"
                                                    style="padding: 10px; z-index: 1" >
                                            </div>
                                        </div>
                                        <label class="form-label">Konfirmasi Alamat Email<span
                                                class="col-red">*</span></label>
                                        <div class="input-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="confirm-email"
                                                    id="confirm-email" placeholder="Ketikkan Kembali Alamat Email"
                                                    style="padding: 10px; z-index: 1" >
                                            </div>
                                        </div>

                                        <label class="form-label">Ketentuan Khusus<span
                                                class="col-red">*</span></label>
                                        <div
                                            style="height: 200px; overflow-y: scroll; font-size: 11px; text-align: justify;padding: 10px;">
                                            <p>
                                            <ol>
                                                <li>E-SPPT PBB-P2 bukanlah bukti kepemilikan hak;</li>
                                                <li>Informasi pada E-SPPT PBB-P2 ini adalah kondisi objek pajak per 1
                                                    Januari tahun pajak berjalan;</li>
                                                <li>Nilai Jual Objek Pajak PBB-P2 digunakan untuk tujuan perpajakan;</li>
                                                <li>Formulir E-SPPT PBB-P2 ini digunakan untuk keperluan penyampaian SPPT
                                                    PBB-P2 secara elektronik;</li>
                                                <li>Penyampaian E-SPPT PBB-P2 disamakan dengan SPPT PBB-P2 yang dicetak
                                                    secara massal;</li>
                                                <li>Formulir E-SPPT PBB-P2 ini telah diisi dengan benar;</li>
                                                <li>Kesalahan penulisan alamat email mengakibatkan notifikasi tidak diterima
                                                    pada email;</li>
                                                <li>Tanggal status terkirim merupakan tanggal diterimanya E-SPPT PBB-P2; dan
                                                </li>
                                                <li>Dengan mengisi dan mengirimkan formulir E-SPPT ini, kami mengetahui,
                                                    menyetujui, dan bertanggung jawab atas informasi dan ketentuan yang
                                                    berlaku.</li>
                                            </ol>
                                            </p>
                                        </div>

                                        <div class="form-group">
                                            <input type="checkbox" name="terms" id="terms" class="filled-in chk-col-red">
                                            <label for="terms">Saya setuju dengan ketentuan khusus diatas.</label>
                                        </div>

                                        <div class="input-group">
                                            <label for="captcha">Captcha</label>
                                            {!! NoCaptcha::renderJs() !!}
                                            {!! NoCaptcha::display() !!}
                                        </div>

                                        <div class="row">
                                            <div class="col-xs-6">
                                                <button class="btn btn-block bg-green waves-effect " id="btn-kirim"
                                                    style="border-radius: 10px;" type="submit">KIRIM</button>
                                            </div>

                                            <div class="col-xs-6">
                                                <a href="https://pajakonline.jakarta.go.id/esppt"
                                                    class="btn btn-block bg-red waves-effect"
                                                    style="border-radius: 10px;">BATAL</a>
                                            </div>

                                        </div>

                                        <div>
                                            <span class="col-red">*</span>) Wajib Diisi.
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>

                </form>
            </div>
        </div>
    </div>

    <div class="clearfix"></div>
    <div class="col-xs-12 p-t-20" id="footer-register">
        <div class="container text-center">
            <div class="col-md-3 p-t-15 font-28 hidden-sm hidden-xs">
                <i class="fas fa-phone col-green"></i> 1500-177
            </div>
            <div class="col-md-6 p-t-15 font-14">
                <p class="text-muted small mb-4 mb-lg-0 col-black">
                    &copy; Badan Pendapatan Daerah<br>
                    Gedung Dinas Teknis Jl. Abdul Muis No.66<br>
                    Jakarta Pusat - Daerah Khusus Ibukota Jakarta 10110
                </p>
                <p class="text-muted small mb-4 mb-lg-0 col-black"> Sertifikat elektronik dijamin oleh<br>
                    <img src="{{ asset('images/logo_bsre.png') }}" height="50">
                </p>
            </div>
            <div class="col-md-3 p-t-15 font-28 hidden-sm hidden-xs">
                <a href="https://www.facebook.com/Humaspajakjakarta" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i
                        class="fab fa-facebook-square"></i></a>
                <a href="https://www.instagram.com/humaspajakjakarta" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i
                        class="fab fa-instagram"></i></a>
                <a href="https://twitter.com/humaspajakjkt" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i
                        class="fab fa-twitter-square"></i></a>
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
    <link href="{{ asset('template/adminbsb/plugins/sweetalert/sweetalert.css') }}" rel="stylesheet" />
    <!-- Validation Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery/jquery.min.js"></script>
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-validation/jquery.validate.js"></script>
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-validation/localization/messages_id.js"></script>
    <style type="text/css">
        body {
            position: relative;
            margin: 0;
            padding-bottom: 165px;
            min-height: 100vh;
        }

        #footer-register {
            background: white;
            padding: 15px;
            font-size: 18px;
            line-height: 1;
            position: absolute;
            bottom: 0;
        }
    </style>
@endpush

@push('script')
    <!-- Input Mask Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>

    <!-- Moment Plugin JS -->
    <script src="{{ asset('template/adminbsb') }}/plugins/momentjs/moment.js"></script>
    <script src="{{ asset('template/adminbsb/plugins/sweetalert/sweetalert.min.js') }}"></script>
    <script
        src="{{ asset('template/adminbsb') }}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js">
    </script>
    <script type="text/javascript">
        $('#nik_pengunduh').inputmask('9999999999999999', {
            placeholder: '________________',
            removeMaskOnSubmit: true
        });
        $('#npwp_pengunduh').inputmask('999999999999999', {
            placeholder: '_______________',
            removeMaskOnSubmit: true
        });
        $('#wp-nop').inputmask('99.99.999.999.999-9999.9', {
            placeholder: '__________________',
            removeMaskOnSubmit: true
        });

        var $validate_register = $('#register_wp').validate({
            rules: {
                // 'terms': {
                //     required: true
                // },
                'nama_pengunduh': {
                    required: true
                },
                'nik_pengunduh': {
                    required: true
                },
                'npwp_pengunduh': {
                    required: true
                },
                // 'telp': {
                //     required: true
                // },
                // 'lbm': {
                //     required: true
                // },
                // 'lbb': {
                //     required: true
                // },
                // 'jum_sppt': {
                //     required: true
                // },
                // 'thn_bayar': {
                //     required: true
                // },
                // 'tgl_bayar': {
                //     required: true
                // },
                // 'email': {
                //     required: true,
                //     email: true
                // },
                // 'confirm-email': {
                //     equalTo: "#email"
                // }
            },
            ignore: [],
            errorClass: 'error',
            successClass: 'validation-valid-label',
            highlight: function(element, errorClass) {
                if ($(element).hasClass('select2')) {
                    $(element).removeClass(errorClass);
                    $(element).next().children().children().addClass('is-invalid').removeClass('is-valid');
                } else {
                    $(element).removeClass(errorClass);
                    $(element).closest('.form-control').addClass('is-invalid').removeClass('is-valid');
                }
            },
            unhighlight: function(element, errorClass) {
                if ($(element).hasClass('select2')) {
                    $(element).removeClass(errorClass);
                    $(element).next().children().children().removeClass('is-invalid').addClass('is-valid');
                } else {
                    $(element).removeClass(errorClass);
                    $(element).closest('.form-control').removeClass('is-invalid').addClass('is-valid');
                }
            },
            errorPlacement: function(error, element) {
                if (element.parents('div').hasClass("checker") || element.parents('div').hasClass("choice") ||
                    element.parent().hasClass('bootstrap-switch-container')) {
                    if (element.parents('label').hasClass('checkbox-inline') || element.parents('label')
                        .hasClass('radio-inline')) {
                        error.appendTo(element.parent().parent().parent().parent());
                    } else {
                        error.appendTo(element.parent().parent().parent().parent().parent());
                    }
                } else if (element.parents('div').hasClass('checkbox') || element.parents('div').hasClass(
                        'radio')) {
                    error.appendTo(element.parent().parent().parent());
                } else if (element.parents('div').hasClass('has-feedback')) {
                    error.appendTo(element.parent());
                } else if (element.parents('label').hasClass('checkbox-inline') || element.parents('label')
                    .hasClass('radio-inline')) {
                    error.appendTo(element.parent().parent());
                } else if (element.hasClass('file-input')) {
                    error.appendTo(element.parent().parent().parent().parent().parent().last());
                } else if (element.parent().hasClass('uploader') || element.parents().hasClass('input-group')) {
                    error.appendTo(element.parent().parent());
                } else if (element.parent().hasClass('select-search')) {
                    error.appendTo(element.parent().parent());
                } else if (element.hasClass('form-check-input-styled') && (element[0].type == 'radio')) {
                    error.appendTo(element.parent().parent().parent().parent().parent().last());
                } else if (element.hasClass('form-check-input-styled') && (element[0].type == 'checkbox')) {
                    error.appendTo(element.parent().parent().parent().parent().parent().parent().parent()
                        .last());
                } else if (element.hasClass('select2') && element.next('.select2-container').length) {
                    error.insertAfter(element.next('.select2-container'));
                } else if (element.hasClass('summernote')) {
                    // error.insertAfter(element);
                    error.insertAfter(element.next('.note-editor'));
                } else {

                    error.insertAfter(element);
                }
            },
            validClass: "validation-valid-label",
        });

        // Retain form value when on-submit error
        $('#wp-nop').val("<?php echo old('nop'); ?>");
        $('#hubungan').val("<?php echo old('hubungan'); ?>");
        let old_jenis_wp = <?php echo old('jeniswp') != null ? old('jeniswp') : -1; ?>;
        if (old_jenis_wp != -1) {
            if (old_jenis_wp == 1) {
                $('#perorangan').prop('checked', true);
                $('#wp-wilayah').val("<?php echo old('wilayah'); ?>");
            } else if (old_jenis_wp == 2) {
                $('#badan').prop('checked', true);
            }
        }

        $('#tgl_bayar').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            clearButton: true,
            weekStart: 1,
            time: false,
            lang: 'id-ID'
        });


        //Currency
        $("input[data-type='currency']").on({
            keyup: function() {
                formatCurrency($(this));
            },
            blur: function() {
                formatCurrency($(this), "blur");
            }
        });


        function formatNumber(n) {
            // format number 1000000 to 1,234,567
            return n.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ",")
        }


        function formatCurrency(input, blur) {
            // appends $ to value, validates decimal side
            // and puts cursor back in right position.

            // get input value
            var input_val = input.val();

            // don't validate empty input
            if (input_val === "") {
                return;
            }

            // original length
            var original_len = input_val.length;

            // initial caret position
            var caret_pos = input.prop("selectionStart");

            // check for decimal
            if (input_val.indexOf(".") >= 0) {

                // get position of first decimal
                // this prevents multiple decimals from
                // being entered
                var decimal_pos = input_val.indexOf(".");

                // split number by decimal point
                var left_side = input_val.substring(0, decimal_pos);
                var right_side = input_val.substring(decimal_pos);

                // add commas to left side of number
                left_side = formatNumber(left_side);

                // validate right side
                right_side = formatNumber(right_side);

                // On blur make sure 2 numbers after decimal
                if (blur === "blur") {
                    right_side += "00";
                }

                // Limit decimal to only 2 digits
                right_side = right_side.substring(0, 2);

                // join number by .
                input_val = left_side + "." + right_side;

            } else {
                // no decimal entered
                // add commas to number
                // remove all non-digits
                input_val = formatNumber(input_val);
                input_val = input_val;

                // final formatting
                // if (blur === "blur") {
                //   input_val += ".00";
                // }
            }

            // send updated string to input
            input.val(input_val);

            // put caret back in the right position
            var updated_len = input_val.length;
            caret_pos = updated_len - original_len + caret_pos;
            input[0].setSelectionRange(caret_pos, caret_pos);
        }



        $(function() {
            showFormWP();
            $('#datepicker').bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                clearButton: true,
                weekStart: 1,
                time: false,
                lang: 'id-ID'
            });


        });


        function showFormWP() {
            var html =
                // '<label class="form-label">Wilayah <span class="col-red">*</span></label>'+
                // '<div class="input-group">'+
                //     '<select class="form-control show-tick" id="wp-wilayah" name="wilayah" onchange="checkData();">'+
                //         '<option disabled>-- Pilih Wilayah --</option>'+
                //         '<option value="injakarta">Dalam Jakarta</option>'+
                //         '<option value="outjakarta">Luar Jakarta</option>'+
                //     '</select>'+
                // '</div>'+

                '<label class="form-label">Nama Pengunduh <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input type="text" class="form-control esppt-reg-el" name="nama_pengunduh" id="nama_pengunduh" placeholder="Nama pengunduh sesuai KTP" title="Nama pengunduh sesuai KTP" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadnama_pengunduh" style="display: none;">' +
                '</div>' +
                '<label class="form-label">Alamat Pengunduh <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input type="text" class="form-control esppt-reg-el" name="alamat" id="alamat" placeholder="Alamat pengunduh sesuai KTP" title="Alamat pengunduh sesuai KTP" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadalamat" style="display: none;">' +
                '</div>' +
                '<label class="form-label">RT <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input type="number" class="form-control esppt-reg-el" name="rt" id="rt" placeholder="Nomor RT pengunduh sesuai KTP" title="Nomor RT pengunduh sesuai KTP" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadrt" style="display: none;">' +
                '</div>' +
                '<label class="form-label">RW <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input type="number" class="form-control esppt-reg-el" name="rw" id="rw" placeholder="Nomor RW pengunduh sesuai KTP" title="Nomor RW pengunduh sesuai KTP" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadrw" style="display: none;">' +
                '</div>' +
                '<label class="form-label">Kelurahan <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input type="text" class="form-control esppt-reg-el" name="kelurahan" id="kelurahan" placeholder="Kelurahan pengunduh sesuai KTP" title="Kelurahan pengunduh sesuai KTP" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadkelurahan" style="display: none;">' +
                '</div>' +
                '<label class="form-label">Kecamatan <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input type="text" class="form-control esppt-reg-el" name="kecamatan" id="kecamatan" placeholder="Kecamatan pengunduh sesuai KTP" title="Kecamatan pengunduh sesuai KTP" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadkecamatan" style="display: none;">' +
                '</div>' +
                '<label class="form-label">Kabupaten/Kota <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input type="text" class="form-control esppt-reg-el" name="kabupaten" id="kabupaten" placeholder="Kabupaten/Kota pengunduh sesuai KTP" title="Kabupaten/Kota pengunduh sesuai KTP" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadkabupaten" style="display: none;">' +
                '</div>' +
                '<label class="form-label">Provinsi <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<select class="form-control show-tick " id="wp-wilayah" name="wilayah" onchange="selectProvinsi(this.value)">'+
                '<option value="DKI Jakarta">DKI JAKARTA</option>'+
                '<option value="Luar DKI Jakarta">LUAR DKI JAKARTA</option>'+
                '</select>'+
                '<div class="form-line" id="provinsi-name-show" style="display:none;">' +
                '<input type="text" class="form-control esppt-reg-el" name="provinsi" id="provinsi" placeholder="Provinsi pengunduh sesuai KTP" title="Provinsi pengunduh sesuai KTP" value="DKI JAKARTA" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadprovinsi" style="display: none;">' +
                '</div>' +
                '<label class="form-label">Nomor Induk Kependudukan (NIK) <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                // '<input type="text" class="form-control esppt-reg-el" name="nik" id="nik" placeholder="Nomor Induk Kependudukan (NIK)" required style="padding: 10px;" maxlength="16" minlength="16">' +
                '<input type="text" class="form-control esppt-reg-el" name="nik" onkeyup="if (this.value.length > 15) checkDataPerorangan();" id="nik" placeholder="Nomor Induk Kependudukan (NIK)" required style="padding: 10px;" maxlength="16" minlength="16" onchange="if (this.value.length > 15) checkDataPerorangan();">' +
                // '<input type="text" class="form-control esppt-reg-el" name="nik" maxlength="16" minlength="16" id="nik" placeholder="Nomor Induk Kependudukan (NIK)" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadnik" style="display: none;">' +

                '</div>' +
                // '<label class="form-label">Wilayah <span class="col-red">*</span></label>'+
                // '<div class="input-group">'+
                //     '<select class="form-control show-tick" id="wp-wilayah" name="wilayah">'+
                //         '<option value="injakarta">Dalam Jakarta</option>'+
                //         '<option value="outjakarta">Luar Jakarta</option>'+
                //     '</select>'+
                // '</div>'+
                // '<div class="input-group">' +
                // '<div class="form-line">' +
                // '<input type="text" class="form-control" name="wilayah" id="wp-wilayah" placeholder="Wilayah" readonly style="padding: 10px;">' +
                // '</div>' +
                // '<img src="{{ asset('images/loads.gif') }}" id="loadwp-wilayah" style="display: none;">' +
                // '</div>' +
                // '<label class="form-label">Wilayah <span class="col-red">*</span></label>' +
                // '<div class="input-group">' +
                // '<input name="wilayah" type="radio" id="wp-wilayah-dki"' +
                // 'class="with-gap radio-col-green" value="DKI Jakarta" checked="checked" />' +
                // '<label for="wp-wilayah-dki">DKI Jakarta</label>' +
                // '<input name="wilayah"  type="radio" id="wp-wilayah-outdki"' +
                // 'class="with-gap radio-col-green" value="Luar DKI Jakarta" />' +
                // '<label for="wp-wilayah-outdki">Luar DKI Jakarta</label>' +
                // '</div>' +
                '<input type="hidden" class="form-control" name="wp-provinsi" id="wp-provinsi">' +
                '<input type="hidden" class="form-control" name="wilayah_code" id="wp-wilayah_code">' +
                '<input type="hidden" class="form-control" name="kabkot" id="wp-kabkot">' +
                '<input type="hidden" class="form-control" name="kdpos" id="wp-kdpos">'

            ;

            var npwp = '<label class="form-label">Nomor Pokok Wajib Pajak (NPWP)  <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input type="text" class="form-control" name="npwp" id="wp-npwp" placeholder="Nomor Pokok Wajib Pajak (NPWP) " required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadwp-npwp" style="display: none;">' +
                '<label id="wp-npwp-error" class="error" for="wp-npwp" style="display: none;"></label>' +
                '</div>';
            if ($('#perorangan').is(':checked')) {
                $('#formWP').html(html);
                $('#wp-nik').inputmask('9999999999999999', {
                    placeholder: '',
                    removeMaskOnSubmit: true
                });
                $('#wp-npwp').inputmask('99.999.999.9-999.999', {
                    placeholder: '__.___.___._-___.___',
                    removeMaskOnSubmit: true
                });

                // Retain old value for wilayah
                let wilayah = "<?php echo old('wilayah'); ?>";
                $('#wp-wilayah').val(wilayah).change();
                $('#wp-wilayah').selectpicker();

                // Show hubungan pengunduh: anak, suami/istri & orang tua
                $("#hubungan option[value='orang tua']").show();
                $("#hubungan option[value='suami istri']").show();
                $("#hubungan option[value='anak']").show();
                $('#hubungan').selectpicker('refresh');
            } else if ($('#badan').is(':checked')) {
                $('#formWP').html(npwp);
                $('#formWilayah').html('');
                $('#wp-npwp').inputmask('99.999.999.9-999.999', {
                    placeholder: '__.___.___._-___.___',
                    removeMaskOnSubmit: true
                });

                // Retain old value for npwp
                let old_npwp = "<?php echo old('npwp'); ?>"
                $('#wp-npwp').val(old_npwp);

                // Hide hubungan pengunduh: anak, suami/istri & orang tua
                $("#hubungan option[value='orang tua']").hide();
                $("#hubungan option[value='suami istri']").hide();
                $("#hubungan option[value='anak']").hide();
                $('#hubungan').selectpicker('refresh');
            }
        }

        // Perubahan ke menjagi
        function selectWilayah() {
            var inn =
                '<label class="form-label">Nomor Induk Kependudukan (NIK) Pengunduh<span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input type="text" class="form-control" name="nik" id="wp-nik" placeholder="Nomor Induk Kependudukan (NIK)" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadwp-nik" style="display: none;">' +
                '<label id="wp-nik-error" class="error" for="wp-nik" style="display: none;"></label>' +
                '</div>';
            var npwp =
                '<label class="form-label">Nomor Pokok Wajib Pajak (NPWP) Pengunduh<span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input type="text" class="form-control" name="npwp" id="wp-npwp" placeholder="Nomor Pokok Wajib Pajak (NPWP) " required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadwp-npwp" style="display: none;">' +
                '<label id="wp-npwp-error" class="error" for="wp-npwp" style="display: none;"></label>' +
                '</div>';
            if ($('#wp-wilayah').val() == 'injakarta') {
                $('#formWilayah').html(inn);
                $('#wp-nik').inputmask('9999999999999999', {
                    placeholder: '________________',
                    removeMaskOnSubmit: true
                });

                // Retain old value for nik
                let old_nik = "<?php echo old('nik'); ?>"
                $('#wp-nik').val(old_nik);
            } else if ($('#wp-wilayah').val() == 'outjakarta') {
                $('#formWilayah').html(npwp);
                $('#wp-npwp').inputmask('99.999.999.9-999.999', {
                    placeholder: '__.___.___._-___.___',
                    removeMaskOnSubmit: true
                });

                // Retain old value for npwp
                let old_npwp = "<?php echo old('npwp'); ?>"
                $('#wp-npwp').val(old_npwp);
            }
            // $('#wp-wilayah').selectpicker();
        }

        function checkData() {
            $('#wp-nama').val('');
            type = 'npwp';
            id = $('#wp-npwp').val();
            $('#loadwp-nik').hide();
            $('#loadwp-npwp').hide();
            jeniswp = $('input[name=jeniswp]:checked').val();
            if ($('#perorangan').is(':checked')) {
                if ($('#wp-wilayah').val() == 'injakarta') {
                    type = 'nik';
                    id = $('#wp-nik').val();
                }
            }
            $('#loadwp-' + type).show();
            if (jeniswp) {
                $.ajax({
                    url: "{{ url('checkData') }}",
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id,
                        type: type,
                        jeniswp: jeniswp
                    },
                    type: 'POST',
                    dataType: 'json',
                    success: function(data) {
                        if (data.valid) {
                            $('#wp-nama').val(data.nama);
                            $('#wp-alamat').val(data.alamat);
                            $('#wp-provinsi').val(data.provinsi);
                            $('#wp-kabkot').val(data.kabkot);
                            $('#wp-kecamatan').val(data.kecamatan);
                            $('#wp-kelurahan').val(data.kelurahan);
                            $('#wp-kdpos').val(data.kdpos);
                            $('#wp-rt').val(data.rt);
                            $('#wp-rw').val(data.rw);
                            $('#wp-' + type + '-error').hide();
                        } else {
                            $('#wp-' + type + '-error').html(data.message);
                            $('#wp-' + type + '-error').show();
                        }
                        $('#loadwp-' + type).hide();
                    },
                    error: function(data) {
                        console.log(data);
                        $('#loadwp-' + type).hide();
                    }
                });
            } else {
                alert('silahkan pilih dulu jenis wajib pajak');
                $('#loadwp-' + type).hide();
            }
        }

        function checkDataPerorangan() {
            if ($('#register_wp').valid()) {
                $.ajax({
                    url: "{{ url('checkNIKV2') }}",
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: $('#nik').val(),
                        type: 'nik',
                        jeniswp: '1',
                        nama: $('#nama_pengunduh').val(),
                        alamat: $('#alamat').val(),
                        rt: $('#rt').val(),
                        rw: $('#rw').val(),
                        kelurahan: $('#kelurahan').val(),
                        kecamatan: $('#kecamatan').val(),
                        kabupaten: $('#kabupaten').val(),
                        provinsi: $('#provinsi').val()
                    },
                    type: 'POST',
                    dataType: 'json',
                    beforeSend: function() {
                        $('#loadnik').css('display', '');
                    },
                    success: function(data) {
                        $('#loadnik').css('display', 'none');
                        let status_check = data.valid;
                        if (data.NAMA_LGKP == 'Tidak Sesuai') {
                            $validate_register.showErrors({
                                'nama_pengunduh': 'Tidak Sesuai'
                            });
                            status_check = false;
                        }
                        if (data.NIK == 'Tidak Sesuai') {

                            $validate_register.showErrors({
                                'nik': 'Tidak Sesuai'
                            });
                            status_check = false;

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

                        if (data.PROP_NAME == 'Tidak Sesuai') {
                            $validate_register.showErrors({
                                'provinsi': 'Tidak Sesuai'
                            });
                            status_check = false;
                        }



                        $('#wp-kdpos').val('');
                        $('#wp-kabkot').val($('#kabupaten').val());

                        if (status_check) {
                            $('#register_wp').validate();
                            // if (data.NO_PROP == 31) {
                            //     $('#wp-wilayah').val('DKI Jakarta');
                            //     $('#wp-provinsi').val('injakarta');
                            //     $('#wp-wilayah_code').val('injakarta');
                            // } else {
                            //     $('#wp-wilayah').val('Luar DKI Jakarta');
                            //     $('#wp-provinsi').val('outjakarta');
                            //     $('#wp-wilayah_code').val('outjakarta');
                            // }

                            // if (data.PROP)
                            $("#hubungan").rules("add", {
                                required: true
                            });
                            $("#telp").rules("add", {
                                required: true
                            });
                            $("#email").rules("add", {
                                required: true
                            });
                            $("#confirm-email").rules("add", {
                                required: true,
                                equalTo: "#email"
                            });
                            $("#terms").rules("add", {
                                required: true
                            });
                            $('.esppt-reg-el').prop('readonly', 'true');
                        } else {
                            $('#nik').val('');
                            // $('.error:first input').focus();
                            document.getElementById('register_wp').scrollIntoView();
                            if (data.message != null) {
                                swal("Perhatian", data.message, "error");
                            }else{
                                swal("Perhatian", 'Mohon cek kembali inputan yang ada masukkan sebelumnya', "error");
                            }
                        }
                        /*
                            valid' => true,
                            'NIK' => $response->NIK,
                            'NAMA_LGKP' => $response->NAMA_LGKP,
                            'NO_PROP' => $response->NO_PROP,
                            'NO_KAB' => $response->NO_KAB,
                            'ALAMAT' => $response->ALAMAT,
                            'NO_RT' => $response->NO_RT,
                            'NO_RW' => $response->NO_RW,
                            'KEL_NAME' => $response->KEL_NAME,
                            'KEC_NAME' => $response->KEC_NAME,
                        */
                        // $('#wp-nama').val(data.nama);
                        // $('#wp-alamat').val(data.alamat);
                        // $('#wp-provinsi').val(data.provinsi);
                        // $('#wp-kabkot').val(data.kabkot);
                        // $('#wp-kecamatan').val(data.kecamatan);
                        // $('#wp-kelurahan').val(data.kelurahan);
                        // $('#wp-kdpos').val(data.kdpos);
                        // $('#wp-rt').val(data.rt);
                        // $('#wp-rw').val(data.rw);
                        //$('#wp-'+type+'-error').hide();
                        //} else {
                        //alert("else");
                        // $('#wp-' + type + '-error').html(data.message);
                        // $('#wp-' + type + '-error').show();
                        // // }
                        // $('#loadwp-' + type).hide();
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
            }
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

        //allow number only
        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;

            return true;
        }

        function selectProvinsi(prov) {
            if (prov == 'Luar DKI Jakarta') {
                $('#provinsi-name-show').show();
                $('#provinsi').val('');
                $('#wp-provinsi').val('outjakarta');
                $('#wp-wilayah_code').val('outjakarta');
            }else{
                $('#provinsi').val('DKI JAKARTA');
                $('#provinsi-name-show').hide();
                $('#wp-provinsi').val('injakarta');
                $('#wp-wilayah_code').val('injakarta');
            }
        }

    </script>
@endpush
