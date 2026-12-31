<?php
    use App\Helpers\MyHelper;
?>
<html>
    <head>
        <style>
            body {
                font-family: 'DejaVuSans';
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

            .f-normal {
                font-weight: normal;
                font-size: 14px;
            }

            .f-small {
                font-weight: normal;
                font-size: 11px;
            }

            .f-bold {
                font-weight: bold;
            }

            .t-left {
                text-align: left !important;
            }

            .t-right {
                text-align: right !important;
            }

            .t-center {
                text-align: center !important;
            }

            @page {
                header: page-header;
                footer: page-footer;
                sheet-size: 21cm 29.7cm;
                /* margin-top: 4.15cm; */
                margin-top: 2.54cm;

                margin-bottom: 2.54cm;
                margin-left: 2.54cm;
                margin-right: 2.54cm;
            }

            table {
                width: 100%;
                max-width: 100%;
                border-collapse: collapse;
                padding: 10px;
            }

            table th,
            td {
                border: 0.5px solid black;
                font-size: 12px;
                padding: 2px;
            }

            table.noborder th,
            table.noborder td {
                border: none !important;
            }

        </style>
    </head>
    <body>
        {{-- <htmlpageheader name="page-header">
            <div style="border: 1px solid black;padding:5px;background-color:black;" class="t-center">
                <span style="font-size:10px;color:white;font-style: italic;">
                    SPOPD Reklame ini bukan bentuk permohonan pendaftaran izin. Terhadap adanya pelanggaran ketentuan tentang izin, tata ruang, dan pelanggaran lainnya; maka reklame ini dapat ditertibkan oleh Organisasi Perangkat Daerah yang berwenang
                </span>
            </div>
            <div style="border: 1px solid black;">
                <table class="noborder">
                    <tr>
                        <td> <img class="img-letter" src="{{ public_path('images/jakarta.png') }}" style="width: 70px;"
                                class="img-responsive"> </td>
                        <td class="t-center">
                            <h4>PEMERINTAH PROVINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>
                                BADAN PENDAPATAN DAERAH</h4>
                                <h4>{{ MyHelper::generateUppd($data->unitkerja) }}</h4>
                                {{ $data->alamat.' Telp.'.$data->telp.' (Fax:'.$data->fax.')' }}
                        </td>
                    </tr>
                </table>
            </div>
        </htmlpageheader> --}}
        {{-- <h6 class="t-center" style="font-size: 15px; padding-top: -10px;">Nomor
            {{ $data->id_pelayanan == '25' ? 'POREKLAME'.$no_poreklame->id : ($data->nomorskpdlama) }} </h6> --}}
        <div style="padding-left:15px;padding-right:15px;padding-bottom:15px;">
            {{-- <div style="margin-top:5px;padding-bottom:5px;">
                <div class="row t-center" style="float:right;border: 1px solid black;width:200px">
                        <span style="font-size:9px;font-weight:bold;">POBIRO{{ $data->id }}</span>
                </div>
            </div> --}}

            {{-- <div class="" style="margin-top:5px;"></div> --}}

            {{-- <h4 class="t-center" style="padding-top:5px !important;margin-bottom:0px !important;" >TANDA TERIMA PELAYANAN</h4>
            <h5 class="t-center" style="padding-top: -20px;"> PAJAK REKLAME</h5>
            <h5 class="t-center" style="padding-top: -20px;"> PERMOHONAN {{ $data->id_pelayanan == '32' ? 'PENDAFTARAN' : 'PERPANJANGAN' }}</h5>
            <h5 class="t-center" style="padding-top: -20px;"> SEBAGAI PERUSAHAAN JASA PERIKLANAN (BIRO REKLAME)</h5> --}}


            <div style="margin-bottom:30px !important;">
                <table class="noborder" style="float:left;">
                    <tr >
                        <td style="width: 20px; height: 15px; text-align: left;">
                            Nomor</td>
                        <td style="width: 20px;text-align: center;">:</td>
                        <td style="width: 20px; height: 15px; text-align: left;">
                            -
                            </td>
                        <td style="width: 250px; height: 15px; text-align: right;">
                           Jakarta, {{ !empty($data->tgl_entri) ? \Carbon\Carbon::parse($data->tgl_entri)->format('d F Y') : (!empty($data->tglkirimkode) ? \Carbon\Carbon::parse($data->tglkirimkode)->format('d F Y') : '-' )  }} </td>
                    </tr>
                    <tr >
                        <td style="width: 20px; height: 15px; text-align: left;">
                            Lampiran</td>
                        <td style="width: 20px;text-align: center;">:</td>
                        <td style="height: 15px; text-align: left;">
                            -
                        </td>
                    </tr>
                    <tr >
                        <td style="width: 20px; height: 15px; text-align: left;">
                            Perihal</td>
                        <td style="width: 20px;text-align: center;">:</td>
                        <td style="height: 15px;">
                            Permohonan {{ $data->id_pelayanan == '32' ? 'Pendaftaran' : 'Perpanjangan' }} Perusahaan Jasa Periklanan / Biro Reklame
                        </td>
                    </tr>
                </table>
            </div>
            <div style="margin-top:20px;">
                <p>
                    Kepada Yth.
                    <br>
                    Kepala {{ $data->unitkerja }}
                    <br>
                    di
                    <br>
                    <span style="margin-left:15px !important;padding-left:15px !important;text-indent: 10%;">
                        Jakata
                    </span>
                    <div style="margin-top:20px;font-size:12px;margin-left:0px;text-align: justify;text-justify: inter-word;">
                        Dengan hormat,
                        <br>
                        <br>
                        Bersama ini kami mengajukan permohonan {{ $data->id_pelayanan == '32' ? 'pendaftaran' : 'perpanjangan' }} sebagai Perusahaan Jasa Periklanan / Biro Reklame terdaftar pada Badan Pendapatan Daerah Provinsi DKI Jakarta.
                        <br>
                        <br>
                        Berikut persyaratan administrasi dilampirkan:
                        <br>
                        <ol>
                            <li>Akta pendirian perusahaan dan perubahannya;</li>
                            <li>Dokumen Perizinan Berusaha dengan Nomor Induk Berusaha (NIB);</li>
                            <li>Nomor Pokok Wajib Pajak (NPWP) perusahaan;</li>
                            <li>KTP pengurus/penanggung jawab perusahaan;</li>
                            <li>KTP kuasa pemohon (jika permohonan dikuasakan);</li>
                            <li>Foto kantor dan/atau workshop;</li>
                            <li>Lunas tunggakan pajak reklame minimal 5 (lima) tahun pajak terakhir;</li>
                        </ol>
                        <br>
                        Demikian permohonan ini disampaikan. Atas perhatiannya, kami ucapkan terima kasih.
                    </div>
                </p>
                {{-- <table style="width:100%;">
                    <tr>
                        <td class="t-center f-small " style="width:3% !important;" >1.</td>
                        <td class="t-left f-small" style="width:30% !important;">Nama Perusahaan </td>
                        <td class="t-center f-small " style="width:3% !important;" >:</td>
                        <td class="t-left f-small" style="width:50% !important;ext-align: left;">{{ $data->namabiro }}</td>
                    </tr>
                    <tr>
                        <td class="t-center f-small " style="width:3% !important;" >2.</td>
                        <td class="t-left f-small" style="width:30% !important;">Alamat Perusahaan </td>
                        <td class="t-center f-small " style="width:3% !important;" >:</td>
                        <td class="t-left f-small" style="width:50% !important;ext-align: left;">{{ $data->alamatbiro }}</td>
                    </tr>
                    <tr>
                        <td class="t-center f-small " style="width:3% !important;" >3.</td>
                        <td class="t-left f-small" style="width:30% !important;">NIB </td>
                        <td class="t-center f-small " style="width:3% !important;" >:</td>
                        <td class="t-left f-small" style="width:50% !important;ext-align: left;">{{ $data->nib }}</td>
                    </tr>
                    <tr>
                        <td class="t-center f-small " style="width:3% !important;" >4.</td>
                        <td class="t-left f-small" style="width:30% !important;">NPWP </td>
                        <td class="t-center f-small " style="width:3% !important;" >:</td>
                        <td class="t-left f-small" style="width:50% !important;ext-align: left;">{{ $data->npwpbiro }}</td>
                    </tr>
                    <tr>
                        <td class="t-center f-small " style="width:3% !important;" >5.</td>
                        <td class="t-left f-small" style="width:30% !important;">Nama Penanggung Jawab </td>
                        <td class="t-center f-small " style="width:3% !important;" >:</td>
                        <td class="t-left f-small" style="width:50% !important;ext-align: left;">{{ $data->namapemilik }}</td>
                    </tr>
                    <tr>
                        <td class="t-center f-small " style="width:3% !important;" >6.</td>
                        <td class="t-left f-small" style="width:30% !important;">NIK Penanggung Jawab </td>
                        <td class="t-center f-small " style="width:3% !important;" >:</td>
                        <td class="t-left f-small" style="width:50% !important;ext-align: left;">{{ $data->nikpemilik }}</td>
                    </tr>
                    <tr>
                        <td class="t-center f-small " style="width:3% !important;" >7.</td>
                        <td class="t-left f-small" style="width:30% !important;">No. Telp / HP </td>
                        <td class="t-center f-small " style="width:3% !important;" >:</td>
                        <td class="t-left f-small" style="width:50% !important;ext-align: left;">{{ $data->telppemilik }}</td>
                    </tr>
                    <tr>
                        <td class="t-center f-small " style="width:3% !important;" >8.</td>
                        <td class="t-left f-small" style="width:30% !important;">Email </td>
                        <td class="t-center f-small " style="width:3% !important;" >:</td>
                        <td class="t-left f-small" style="width:50% !important;ext-align: left;">{{ $data->emailbiro }}</td>
                    </tr>
                </table> --}}
            </div>

        </div>

        <table class="noborder">
            <tr>
                <td style="text-align:center;width:60%;">
                </td>
                <td style="text-align:center;width:40%;">
                    Hormat Kami,
                    <br>
                    <img src="data:image/png;base64, {{ base64_encode($qrcodeWp) }}" width="100" height="100">
                    <br>
                    {{ $data->namapemilik }} <br>
                    {{ $data->nikpemilik }}
                </td>
            </tr>

            {{-- @if (!empty($petugasApproval))
                <tr>
                    <td style="font-size:10px">
                        Diterima : {{ !empty($petugasApproval->tgl) ? date('d F Y', strtotime($petugasApproval->tgl)) : '-' }}
                    </td>
                </tr>
            @endif

            <tr>
                <td style="font-size:10px">
                    Keterangan :
                    <p>Lembar 1. Badan Pajak dan Retrbusi Daerah</p>
                    <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2. Wajib Pajak</p>
                    <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;3. Dinas Pariwisata dan
                        Kebudayaan</p>
                </td>
            </tr> --}}
        </table>

    </body>
</html>

