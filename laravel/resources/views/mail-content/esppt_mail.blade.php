<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>Pajak Online | Badan Pendapatan Daerah - DKI Jakarta</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&subset=latin,cyrillic-ext" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css">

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

<?php
if ($status == 1 && isset($user->resetpasswordauth)) {
    $id = utf8_encode(base64_encode($user->userid));
    $authcode = utf8_encode(base64_encode($user->resetpasswordauth));
}
?>


<!-- Links In Alerts -->
@if ($status == 1)
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <!--
                <h2>
                    ESPPT - Verifikasi Registrasi dari {{ $esppt->thn_pajak }}.
                </h2>
            -->
            </div>
            <div class="body">
                <div>
                    <!-- <p>Dengan hormat,<br>
                        Terima kasih atas kesediaan anda mendaftarkan untuk memperoleh E-SPPT PBB-P2 tahun {{ $esppt->thn_pajak }}. Berikut kami sampaikan sebagai berikut:</p>

                    <ul>
                        <li>Verifikasi data Anda BERHASIL</li>
                        <li>NIK / NPWP {{ $user->nik_npwp_nokehakiman }} telah terdaftar di <a href="https://pajakonline.jakarta.go.id">pajakonline.jakarta.go.id</a> dengan email {{ $user->alamatemail }}. Silakan login menggunakan email tersebut.</li>
                        @if(isset($user->resetpasswordauth) && $isNewUserCreated)
                        <li>Untuk mengubah password anda pada aplikasi, silahkan klik <a href="{{url('/password-reset')}}/{{$id}}/{{$authcode}}">link</a> berikut.</li>
                        @endif
                        <li>Silakan klik link berikut untuk mendownload eSPPT anda: <a href="{{ $url_download_esppt }}" target="blank">eSPPT {{$esppt->nop}} {{$esppt->thn_pajak}}</a></li>
                    </ul>

                    <p>
                        Terima kasih,
                        <br><br>
                        Pajak Anda Membangun Jakarta
                        <br>
                        Maju Kotanya, Bahagia Warganya
                    </p> -->
                    <p> Hallo Sobat Pajak! </p>

                    <ul>
                        <li>PBB-P2 DKI JAKARTA TAHUN {{ $esppt->thn_pajak }} sudah bisa diunduh. </li>
                        <li>YUK langsung klik LINK berikut <a href="{{ $url_download_esppt }}" target="blank">eSPPT {{$esppt->nop}} {{$esppt->thn_pajak}}</a></li>
                        <li>Manfaatkan juga Kebijakan Keringanan Pembayaran PBB-P2 DKI Jakarta sesuai Pergub {{ $param['pergub']->param_value }}</li>
                    </ul>

                    <p>
                        {!! $param['slogan']->param_value !!}
                        <br>
                    </p>
                    <br>
                    <img src="{{ $param['path']->param_value }}" class="img" style="width:70%;height:auto;">
                    <br>
                    <p>
                        <b>Badan Pendapatan Daerah Provinsi DKI Jakarta</b><br>
                    </p>
                    Contact Center Bapenda: 1500-177 <br />
                    Web Chat:&nbsp;<a href="http://bapenda.jakarta.go.id/" target="_blank">http://bapenda.jakarta.go.id/</a> <br />
                    Twitter:&nbsp;<a href="https://twitter.com/humaspajakjkt" target="_blank">https://twitter.com/humaspajakjkt</a> <br />
                    Instagram:&nbsp;<a href="https://www.instagram.com/humaspajakjakarta/" target="_blank">https://www.instagram.com/humaspajakjakarta/</a> </p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
@else

<body class="theme-red">
    <p>Dengan hormat,</p>
    <p>Terima kasih atas kesediaan anda mendaftarkan untuk memperoleh E-SPPT PBB-P2 tahun
        {{ date('Y') }}.&nbsp; Berikut kami sampaikan sebagai berikut:
    </p>
    <ul>
        <li>Verifikasi data Anda GAGAL</li>
        <li>{{ $pesan_gagal }} </li>
        <li>Silakan perbaiki data registrasi E-SPPT PBB P2 anda dengan input kembali pada <a href="https://pajakonline.jakarta.go.id/esppt">https://pajakonline.jakarta.go.id/esppt</a> </li>
    </ul>
    <p>&nbsp;</p>
    <p>Terima kasih,</p>
    <p>Pajak Anda Membangun Jakarta<br />
        Maju Kotanya, Bahagia Warganya</p>
    <p>&nbsp;</p>
    <p><strong>Badan Pendapatan Daerah</strong><br />
        Provinsi DKI Jakarta<br />
        Gedung Dinas Teknis Abdul Muis Lt. 10, Jalan Abdul Muis No. 66 Petojo Selatan-Gambir, Jakarta Pusat <br />
        <br />
        Contact Center Bapenda: 1500-177 <br />
        Web Chat:&nbsp;<a href="http://bapenda.jakarta.go.id/" target="_blank">http://bapenda.jakarta.go.id/</a>
        <br />
        Twitter:&nbsp;<a href="https://twitter.com/humaspajakjkt" target="_blank">https://twitter.com/humaspajakjkt</a> <br />
        Instagram:&nbsp;<a href="https://www.instagram.com/humaspajakjakarta/" target="_blank">https://www.instagram.com/humaspajakjakarta/</a>
    </p>
</body>

@endif

</html>
