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
@if($status == 'Diterima')
<body class="theme-red">

    <section class="content">
        <div class="container-fluid">
            <div class="block-header">
                <h3 style="color:black">Pajak Online | Badan Pendapatan Daerah - DKI Jakarta</h3>
            </div>

            <!-- Links In Alerts -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2 style="color: #7ebf8f">
                                Berkas Diterima.
                            </h2>
                        </div>
                        <div class="body">
                            <div>
                                <p style="color:black">Berkas Permohonan Pelayanan Anda dengan Nomor Pelayanan {{ $MPelayanan->no_pelayanan }} <strong style="color: #7ebf8f">Telah {{ $status }}!</strong>.</p>
                                <p style="color:black">
                                    Pesan dari Petugas: {{ $permohonanPetugas->keterangan }}
                                </p>
                                <br/><br/>
                                <p style="color:black">
                                Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- #END# Links In Alerts -->
        </div>
    </section>
</body>
@else
<body class="theme-red">

    <section class="content">
        <div class="container-fluid">
            <div class="block-header">
                <h3 style="color: black">Pajak Online | Badan Pendapatan Daerah - DKI Jakarta</h3>
            </div>

            <!-- Links In Alerts -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2  style="color: #ff5e5e">
                                Berkas Ditolak.
                            </h2>
                        </div>
                        <div class="body">
                            <div >
                                <p style="color: black">Berkas Permohonan Pelayanan Anda dengan Nomor Pelayanan {{ $MPelayanan->no_pelayanan }}<strong style="color: #ff5e5e">Telah {{ $status }}!</strong>.</p>
                                <p style="color: black">
                                    Pesan dari Petugas: {{ $permohonanPetugas->keterangan }}
                                </p>
                                <br /><br />
                                <p style="color: black"> Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- #END# Links In Alerts -->
        </div>
    </section>
</body>
@endif

</html>
