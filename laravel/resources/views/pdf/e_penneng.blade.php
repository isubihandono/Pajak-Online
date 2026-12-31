<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>Pajak Online Jakarta | Badan Pendapatan Daerah - DKI Jakarta</title>
    <!-- Favicon-->
    <link rel="icon" href="{{ asset('images') }}/icon.png" type="image/x-icon">
    <link href="{{ asset('ext/font/roboto/roboto.css') }}" rel="stylesheet">
    <link href="{{ asset('ext/materialicon/material-icons.css') }}" rel="stylesheet">

    <!-- Bootstrap Core Css -->
    <link href="{{ asset('template/adminbsb/plugins/bootstrap/css/bootstrap.css') }}" rel="stylesheet">

    <!-- Waves Effect Css -->
    <link href="{{ asset('template/adminbsb/plugins/node-waves/waves.css') }}" rel="stylesheet" />

    <!-- Animation Css -->
    <link href="{{ asset('template/adminbsb/plugins/animate-css/animate.css') }}" rel="stylesheet" />

    <!-- Font Css -->
    <link href="{{ asset('ext/font/font.css') }}" rel="stylesheet">

    <!-- Custom Css -->
    <link href="{{ asset('template/adminbsb/css/new_style.css') }}" rel="stylesheet">
    <style>
        body {
            /* font-family: 'DejaVuSans'; */
        }

        p {
            font-size: 11px;
        }

        small {
            font-size: 9px;
        }

        h4 {
            font-size: 14px;
        }

        h5 {
            font-size: 13px;
        }

        .p-left-10 {
            padding-left: 10px;
        }

        .f-normal {
            font-weight: normal;
        }

        .f-bold {
            font-weight: bold;
        }

        .t-left {
            text-align: left;
        }

        .t-right {
            text-align: right;
            padding-right: 10px;
        }

        .t-center {
            text-align: center;
        }

        @page {
            header: page-header;
            footer: page-footer;
            margin-top: 0.1cm;
            margin-bottom: 0.1cm;
            margin-left: 0.1cm;
            margin-right: 0.1cm;
        }

        table {
            width: 100%;
            max-width: 100%;
            border-collapse: collapse;
            padding: 10px;
        }

        table th, td {
            border: 0.5px solid black;
            font-size: 16px;
            padding: 0px 5px 0px 5px;
        }

        table.noborder td {
            border: none !important;
            font-size: 13px;
        }

        .w-border {
            border: 1px solid black !important;
        }
    </style>
</head>

<body>
    <div class="signup-box">
        <div class="col-lg-offset-4 col-md-offset-2 col-lg-4 col-md-8 col-sm-12 col-xs-12">
            <div class="card m-b-10" style="background-color:#ffffff;box-shadow: 0px 6px 10px 3px rgba(0,0,0,0.3),0px -1px 5px 3px rgba(0,0,0,0.2);border-radius: 10px;">
                <div class="body p-t-0 p-b-0 p-l-0 p-r-0">
                    {{-- <ul class="nav nav-tabs tab-col-none tab-nav-right text-center" role="tablist">
                        <li role="presentation" class="active" style="width: 100%;">
                            <a href="javascript:;" data-toggle="tab"
                                style="border-radius: 10px 10px 0 0; height: 60px; color: #5E5E5F;">
                                Informasi Detail Reklame
                            </a>
                        </li>
                    </ul> --}}
                    <div style="border: 1px solid black;padding:5px;background-color:black;" class="t-center">
                        <span style="font-size:10px;color:white;font-style: italic;">
                            Peneng Reklame ini bukan bentuk izin. Terhadap adanya pelanggaran ketentuan tentang izin, tata ruang, dan pelanggaran lainnya; maka reklame ini dapat ditertibkan oleh Organisasi Perangkat Daerah yang berwenang
                        </span>
                    </div>
                    <div>
                        <h3 style="color: #5E5E5F; " class="text-center">
                            E-Penneng | Bapenda Provinsi DKI Jakarta
                        </h3>
                        <hr>
                    </div>
                    <div style="margin-top:0px !important;padding-top:0px !important;">
                        <table class="noborder">
                            <tbody>
                                <tr>
                                    <td colspan="3" class="align-center">
                                        <img src="data:image/png;base64, {{ base64_encode($qrcode) }}" style="border: 5px solid #555 !important;">
                                    </td>
                                </tr>
                                <tr class="w-border">
                                    <td style="width:30% !important;">
                                        <label class="form-label">NOMOR e-SKPD</label>
                                    </td>
                                    <td style="width:5% !important;">
                                        :
                                    </td>
                                    <td style="width:60% !important;">
                                        {{ $dataDetail->no_skpd }}
                                    </td>
                                </tr>
                                <tr class="w-border">
                                    <td style="width:30% !important;">
                                        <label class="form-label">TEKS</label>
                                    </td>
                                    <td style="width:5% !important;">
                                        :
                                    </td>
                                    <td style="width:60% !important;">
                                        {{ $dataDetail->teks }}
                                    </td>
                                </tr>
                                <tr class="w-border">
                                    <td style="width:30% !important;">
                                        <label class="form-label">LOKASI PASANG</label>
                                    </td>
                                    <td style="width:5% !important;">
                                        :
                                    </td>
                                    <td style="width:60% !important;">

                                        {{ $dataDetail->alamat_pasang . ', ' . $dataDetail->namakelurahan . ', ' . $dataDetail->namakecamatan . ', ' . $dataDetail->namawilayah }}
                                    </td>
                                </tr>
                                <tr class="w-border">
                                    <td style="width:30% !important;">
                                        <label class="form-label">MASA PAJAK</label>
                                    </td>
                                    <td style="width:5% !important;">
                                        :
                                    </td>
                                    <td style="width:60% !important;">

                                        {{-- {{ !empty($dataDetail->masapajak) ? $dataDetail->masapajak.' Hari' : '' }} {{ !empty($dataDetail->masadetik) ? $dataDetail->masadetik.' Detik' : '' }} --}}
                                        {{ \Carbon\Carbon::parse($dataDetail->pasang_awal)->format('F Y') . ' s/d ' . \Carbon\Carbon::parse($dataDetail->pasang_akhir)->format('F Y') }}
                                    </td>
                                </tr>
                                <tr class="w-border">
                                    <td style="width:30% !important;">
                                        <label class="form-label">WAKTU PEMASANGAN</label>
                                    </td>
                                    <td style="width:5% !important;">
                                        :
                                    </td>
                                    <td style="width:60% !important;">

                                        {{ \Carbon\Carbon::parse($dataDetail->pasang_awal)->format('d F Y') . ' s/d ' . \Carbon\Carbon::parse($dataDetail->pasang_akhir)->format('d F Y') }}
                                    </td>
                                </tr>

                                <tr class="w-border">
                                    <td style="width:30% !important;">
                                        <label class="form-label">LUAS</label>
                                    </td>
                                    <td style="width:5% !important;">
                                        :
                                    </td>
                                    <td style="width:60% !important;">
                                         {{ $dataDetail->luas }} M<sup>2</sup>
                                    </td>
                                </tr>
                                <tr class="w-border">
                                    <td style="width:30% !important;">
                                        <label class="form-label">STATUS BAYAR</label>
                                    </td>
                                    <td style="width:5% !important;">
                                        :
                                    </td>
                                    <td style="width:60% !important;">
                                         {{ ($dateDiff < 0 ) ? 'Sudah tidak berlaku / belum daftar ulang' : $dataDetail->status_bayar }}
                                    </td>
                                </tr>
                                <tr class="w-border">
                                    <td style="width:30% !important;">
                                        <label class="form-label">KOORDINAT</label>
                                    </td>
                                    <td style="width:5% !important;">
                                        :
                                    </td>
                                    <td style="width:60% !important;">
                                        {{ $dataDetail->latitude.', '.$dataDetail->longitude }}
                                    </td>
                                </tr>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
