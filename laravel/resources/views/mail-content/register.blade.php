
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

            <?php
                $id = utf8_encode(base64_encode($register->registrasiid));
                $authcode = utf8_encode(base64_encode($register->kodeauthemail));
            ?>

            <!-- Links In Alerts -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                                Aktifasi
                                <small>User <code>{{ $register->nama }}</code> .</small>
                            </h2>
                        </div>
                        <div class="body">
                            <div class="alert alert-success">
                                <strong>Selamat</strong> Registrasi User anda di Pajak Online DKI Jakarta berhasil <br />
                                Untuk mengaktifkan User anda, Silahkan klik link berikut :<a href="{{config('bprd.site_url')}}/activate-user/{{$id}}/{{$authcode}}" class="alert-link">Klik Disini</a>.<br /><br />
                                Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- #END# Links In Alerts -->
        </div>
    </section>

<script type="text/javascript">

    $(function () {
        //
    })
</script>
</body>

</html>
