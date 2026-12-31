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
                padding: 10px;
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
            <h5 class="t-center">SURAT PERNYATAAN</h5>
            {{-- <h4 class="t-center" style="padding-top:5px !important;margin-bottom:0px !important;" >TANDA TERIMA PELAYANAN</h4>
            <h5 class="t-center" style="padding-top: -20px;"> PAJAK REKLAME</h5>
            <h5 class="t-center" style="padding-top: -20px;"> PERMOHONAN {{ $data->id_pelayanan == '32' ? 'PENDAFTARAN' : 'PERPANJANGAN' }}</h5>
            <h5 class="t-center" style="padding-top: -20px;"> SEBAGAI PERUSAHAAN JASA PERIKLANAN (BIRO REKLAME)</h5> --}}


            <div style="padding-top:30px !important;font-size:12px;">
                Yang bertanda tangan di bawah ini :
                <br>
                <br>
                <table class="noborder" style="width:100%;">
                    <tr style="height:50px !important;">
                        <td style="width: 25%; text-align: left;">
                            NIK
                        </td>
                        <td style="width: 2%;text-align: center;">:</td>
                        <td style="text-align: left;">{{ $data->nikpemilik }}</td>
                    </tr>
                    <tr style="height:50px !important;">
                        <td style="width: 25%; text-align: left;">Nama</td>
                        <td style="width: 2%;text-align: center;">:</td>
                        <td style="text-align: left;">{{ $data->namapemilik }}</td>
                    </tr>
                    <tr style="height:50px !important;">
                        <td style="width: 25%; text-align: left;">Alamat Pemilik</td>
                        <td style="width: 2%;text-align: center;">:</td>
                        <td style="text-align: left;">{{ $data->alamatpemilik }}</td>
                    </tr>
                    <tr style="height:50px !important;">
                        <td style="width: 25%; text-align: left;">Nama Perusahaan</td>
                        <td style="width: 2%;text-align: center;">:</td>
                        <td style="text-align: left;">{{ $data->namabiro }}</td>
                    </tr>
                </table>
            </div>
            <div style="margin-top:20px;">
                <p>
                    Dengan ini menyatakan hal-hal sebagai berikut :
                    <div style="margin-top:10px;font-size:12px;margin-left:0px;text-align: justify;text-justify: inter-word;">
                        <ol >
                            <li>Bersedia ditetapkan sebagai Wajib Pajak dan wajib memenuhi ketentuan peraturan perundangan-undangan pajak daerah;</li>
                            <li>Bersedia memenuhi ketentuan perizinan dan menyediakan tenaga ahli bersertifikasi sesuai ketentuan yang berlaku;</li>
                            <li>Bersedia untuk ditertibkan reklamenya oleh Organisasi Perangkat Daerah yang berwenang jika terbukti ada pelanggaran ketentuan izin, tata ruang, dan pelanggaran lainnya;</li>
                            <li>Harus menghentikan tayangan reklame setelah masa pajak berakhir dan melaporkannya. Apabila reklame tetap tayang dalam jangka waktu 30 hari setelah berakhirnya masa pajak, maka SKPD baru dapat diterbitkan bukan berdasarkan surat pendaftaran objek pajak; dan</li>
                            <li>Bersedia memberikan akses (data) berupa log proof untuk reklame LED/Videotron dan/atau CCTV untuk reklame billboard.</li>
                        </ol>
                        <br>
                        Demikian surat pernyataan ini, saya buat dengan sebenarnya dan tanpa paksaan dari pihak manapun.
                    </div>
                </p>
            </div>
        </div>

        <table class="noborder">
            <tr>
                <td style="text-align:center;width:60%;">
                </td>
                <td style="text-align:center;width:40%;">
                    Jakarta, {{ !empty($data->tgl_entri) ? \Carbon\Carbon::parse($data->tgl_entri)->format('d F Y') : (!empty($data->tglkirimkode) ? \Carbon\Carbon::parse($data->tglkirimkode)->format('d F Y') : '-' )  }}
                    <br>
                    Yang membuat pernyataan,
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

