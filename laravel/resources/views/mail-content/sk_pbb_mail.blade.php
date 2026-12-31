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
            color: #fff !important;
        }

        .alert .alert-link {
            color: #fff;
            text-decoration: underline;
            font-weight: bold;
        }

        .alert-success {
            color: white;
            background-color: #186812;
        }

        .alert-dismissible .close {
            color: #fff;
            opacity: 1;
            border: none;
            text-shadow: none;
        }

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
<!-- Links In Alerts -->
@if($jnspelayanan == 'SURAT KETERANGAN')
<body>
    <img src="{{url('/email-opened')}}/{{$no_pelayanan}}" alt="Pixel" style="width: 1px; height: 1px; display: none;">
    <p>Dengan hormat,</p>
    <P>
        <strong>Selamat</strong> permohonan pelayanan {{$jnspelayanan}} SK-NJOP anda dengan nomor pelayanan {{$no_pelayanan}} telah selesai diproses.
    </P>
    <p>
        Anda dapat mengunduh berkas terkait pada Link yang terlampir di bawah email ini.
    </p>
    <p>Link Download: <a href="https://bprd.jakarta.go.id/api/pdf{{$path_dokumen_sk}}{{$nama_dokumen_sk}}">Download SK</a></p>
    <footer>
    <p>Terimakasih,</p>
    <p>&nbsp;</p>
    <p><strong>Badan Pendapatan Daerah</strong><br />
        Provinsi DKI Jakarta<br />
        Gedung Dinas Teknis Abdul Muis Lt. 10, Jalan Abdul Muis No. 66 Petojo Selatan-Gambir, Jakarta Pusat <br />
        <br />
        Contact Center Bapenda: 1500-177 <br />
        Web Chat:&nbsp;<a href="http://bapenda.jakarta.go.id/" target="_blank">http://bapenda.jakarta.go.id/</a> <br />
        Twitter:&nbsp;<a href="https://twitter.com/humaspajakjkt" target="_blank">https://twitter.com/humaspajakjkt</a> <br />
        Instagram:&nbsp;<a href="https://www.instagram.com/humaspajakjakarta/" target="_blank">https://www.instagram.com/humaspajakjakarta/</a>
    </p>
</body>
@else
<body>
    <img src="{{url('/email-opened')}}/{{$no_pelayanan}}" alt="Pixel" style="width: 1px; height: 1px; display: none;">
    <p>Dengan hormat,</p>
    <P>
        <strong>Selamat</strong> permohonan pelayanan {{$jnspelayanan}} anda dengan nomor pelayanan {{$no_pelayanan}} telah selesai diproses.
    </P>
    <p>
        Anda dapat mengunduh berkas terkait pada Link yang terlampir di bawah email ini.
    </p>
    <p>Link Download: <a href="{{url('wp/pelayanan/download_dokumen_pbb/')}}/{{$nama_dokumen_sk}}/{{$m_permohonan_id}}">Download SK</a></p>
    <footer>
    <p>Terimakasih,</p>
    <p>&nbsp;</p>
    <p><strong>Badan Pendapatan Daerah</strong><br />
        Provinsi DKI Jakarta<br />
        Gedung Dinas Teknis Abdul Muis Lt. 10, Jalan Abdul Muis No. 66 Petojo Selatan-Gambir, Jakarta Pusat <br />
        <br />
        Contact Center Bapenda: 1500-177 <br />
        Web Chat:&nbsp;<a href="http://bapenda.jakarta.go.id/" target="_blank">http://bapenda.jakarta.go.id/</a> <br />
        Twitter:&nbsp;<a href="https://twitter.com/humaspajakjkt" target="_blank">https://twitter.com/humaspajakjkt</a> <br />
        Instagram:&nbsp;<a href="https://www.instagram.com/humaspajakjakarta/" target="_blank">https://www.instagram.com/humaspajakjakarta/</a>
    </p>
</body>
@endif
</html>