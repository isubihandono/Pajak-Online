<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>Pajak Online | Badan Pendapatan Daerah - DKI Jakarta</title>

    <!-- Google Fonts -->
    {{-- <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&subset=latin,cyrillic-ext" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css"> --}}


    <link href="{{asset('ext')}}/font/roboto/roboto.css" rel="stylesheet">
    <link href="{{asset('ext')}}/materialicon/material-icons.css" rel="stylesheet">

    <style type="text/css">
        /* Alerts ====================================== */
        .alert {
        padding: 15px;
        margin-bottom: 20px;
        box-sizing: border-box;
        -webkit-border-radius: 0;
        -moz-border-radius: 0;
        -ms-border-radius: 0;
        border-radius: 0;
        -webkit-box-shadow: none;
        -moz-box-shadow: none;
        -ms-box-shadow: none;
        box-shadow: none;
        border: none;
        color: #fff !important; }
        .alert .alert-link {
            color: #fff;
            text-decoration: underline;
            font-weight: bold; }
        .alert-success {
            color: white;
            background-color: #186812;
        }
        .alert-dismissible .close {
        color: #fff;
        opacity: 1;
        border: none;
        text-shadow: none; }
        .card .header h2 small {
            display: block;
            font-size: 12px;
            margin-top: 5px;
            color: #999;
            line-height: 15px;
        }
        code {
            padding: 2px 4px;
            font-size: 90%;
            color: #c7254e;
            background-color: #f9f2f4;
            border-radius: 4px;
        }
    </style>
</head>

<body class="theme-red">

    <section class="content">
        <div class="container-fluid">
            <div class="block-header">
                <h3>Pajak Online | Badan Pendapatan Daerah - DKI Jakarta</h3>
            </div>

            <!-- Links In Alerts -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                                Berkas Diterima.
                            </h2>
                        </div>
                        <div class="body">
                            <div class="alert alert-success">
                                {{-- <strong>Selamat</strong> Berkas Permohonan Pelayanan Perpanjangan Reklame Anda dengan Nomor Ketetapan {{$MPelayanan->pelayananreklame->nomorskpdlama}}, yang beralamat di {{$MPelayanan->pelayananreklame->alamatwpreklame}} dengan jangka waktu {{$MPelayanan->pelayananreklame->masapajak}} Hari <strong>Telah Diterima!.</strong> --}}

                                @if (in_array($MPelayanan->id_pelayanan, array('26', '27')))
                                    <strong>Selamat</strong> Berkas Permohonan Pelayanan {{ $MPelayanan->id_pelayanan == '26' ? 'Perpanjangan' : 'Pembetulan' }} Reklame Anda dengan Nomor Ketetapan {{$MPelayanan->pelayananreklame->nomorskpdlama}}, yang beralamat di {{$MPelayanan->pelayananreklame->alamatwpreklame}} dengan jangka waktu {{$MPelayanan->pelayananreklame->masapajak}} Hari <strong>Telah Diterima!.</strong>
                                @endif

                                @if($MPelayanan->id_pelayanan == 25)
                                    <strong>Selamat</strong> Berkas Permohonan Pelayanan Pendaftaran Baru Reklame Anda dengan teks {{$MPelayanan->pelayananreklame->teksreklame}}, yang beralamat di {{$MPelayanan->pelayananreklame->alamatpasang}} dengan jangka waktu {{$MPelayanan->pelayananreklame->masapajak}} Hari <strong>Telah Diterima!.</strong>
                                @endif

                                @if (in_array($MPelayanan->id_pelayanan, array('32', '33')))
                                    <strong>Selamat</strong> Berkas Permohonan Pelayanan {{ $MPelayanan->id_pelayanan == '32' ? 'Pendafaran Baru' : 'Perpanjangan' }} Perushaan Jasa Periklanan Anda, atas nama {{ $MPelayanan->pelayananbiro->namabiro }}, yang beralamat di {{ $MPelayanan->pelayananbiro->alamatbiro }} <strong>Telah Diterima!.</strong>
                                @endif
                                <p>
                                    Pesan dari Petugas: {{$MPelayanan->pesan_verifikasi}}
                                </p>
                                <br /><br />
                                Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- #END# Links In Alerts -->
        </div>
    </section>
</body>

</html>
