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
                sheet-size: 216mm 356mm;
                margin-top: 0.5cm;
                margin-bottom: 0.5cm;
                margin-left: 0.5cm;
                margin-right: 0.5cm;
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
        {{-- <htmlpageheader name="page-header"> --}}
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
                                <h4>{{ MyHelper::generateUppd($data->kantor->unitkerja) }}</h4>
                                {{ $data->kantor->alamat.' Telp.'.$data->kantor->telp.' (Fax:'.$data->kantor->fax.')' }}
                        </td>
                    </tr>
                </table>
            </div>
        {{-- </htmlpageheader> --}}
        {{-- <h6 class="t-center" style="font-size: 15px; padding-top: -10px;">Nomor
            {{ $data->id_pelayanan == '25' ? 'POREKLAME'.$no_poreklame->id : ($data->nomorskpdlama) }} </h6> --}}
        <div style="border: 1px solid black;padding-left:15px;padding-right:15px;">
            <div style="margin-top:5px;padding-bottom:5px;">
                <div class="row t-center" style="float:right;border: 1px solid black;width:200px">
                    {{-- <div class="t-right" style="width:100px;"> --}}
                        <span style="font-size:9px;font-weight:bold;">POREKLAME{{ $no_poreklame->id }}</span>
                    {{-- </div> --}}
                </div>
            </div>

            <h4 class="t-center" style="padding-top:0px !important;margin-top:0px !important;" >SURAT PENDAFTARAN OBJEK PAJAK DAERAH ELEKTRONIK</h4>
            <h5 class="t-center" style="padding-top: -20px;"> PAJAK REKLAME (e-SPOPD Reklame)</h5>
            <div style="margin-bottom:15px !important;">
                <table class="noborder" style="float:left;">
                    <tr >
                        <td style="width: 20px; height: 15px; border: 1.5px solid black; text-align: center;">
                            {{ $data->id_pelayanan == '25' ? '✔️' : '' }}</td>
                        <td style="text-align: left;">Daftar baru</td>
                        <td style="width: 20px; height: 15px; border: 1.5px solid black; text-align: center;">
                            {{ $data->id_pelayanan == '26' || $data->id_pelayanan == '27' ? '✔️' : '' }}</td>
                        <td style="text-align: left;">{{ $data->id_pelayanan != '27' ? 'Perpanjangan' : 'Pembetulan'  }}, nomor SKPD sebelumnya</td>
                        <td style="width: 250px; height: 15px; border: 1.5px solid black; text-align: center;">
                            {{ $data->id_pelayanan == '25' ? '' : ($data->nomorskpdlama) }}</td>
                    </tr>
                </table>
            </div>
            <div style="padding-top: 5px;"></div>
            <table class="noborder">
                <tr >
                    <td style="width: 20px; height: 15px; border: 1.5px solid black; text-align: center;">
                        </td>
                    <td style="border: 0 solid black; text-align: left;">Perpanjangan otomatis saat masa pajak berakhir, untuk:</td>
                    <td style="width: 20px; height: 15px; border: 1.5px solid black; text-align: center;"></td>
                    <td style="text-align: left;">1 bulan</td>
                    <td style="width: 20px; height: 15px; border: 1.5px solid black; text-align: center;"></td>
                    <td style="text-align: left;">3 bulan</td>
                    <td style="width: 20px; height: 15px; border: 1.5px solid black; text-align: center;"></td>
                    <td style="text-align: left;">6 bulan</td>
                    <td style="width: 20px; height: 15px; border: 1.5px solid black; text-align: center;"></td>
                    <td style="text-align: left;">12 bulan</td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="9" style="font-size:8px;" class="t-left">
                        Catatan: e-SKPD hasil perpanjangan otomatis akan dikirimkan ke alamat email atau akun pajak online
                    </td>
                </tr>
            </table>
        </div>

        <div style="border: 1px solid black;padding:5px;">
            <span style="font-size:12px; font-weight:bold;">A. PEMILIK PRODUK/JASA/MATERI</span>
            <table class="noborder" style="width:100%;">
                <tr>
                    <td style="width:50% !important;">
                        <table  style="width:100% !important;">
                            <tr>
                                <td class="t-center f-small " style="width:10% !important;" >1.</td>
                                <td class="t-left f-small" style="width:30% !important;">Nama </td>
                                <td class="t-left f-small" style="width:50% !important;">: {{ $data->namapemilikprod }}</td>
                            </tr>
                            <tr>
                                <td class="t-center f-small " style="width:10% !important;" >2.</td>
                                <td class="t-left f-small" style="width:30% !important;">NIK/NPWP </td>
                                <td class="t-left f-small" style="width:50% !important;">: {{ $data->niknpwppemilikprod }}</td>
                            </tr>
                            <tr>
                                <td class="t-center f-small " style="width:10% !important;" >3.</td>
                                <td class="t-left f-small" style="width:30% !important;">Nomor Telepon/HP </td>
                                <td class="t-left f-small" style="width:50% !important;">: {{ $data->telppemilikprod }}</td>
                            </tr>
                            <tr>
                                <td class="t-center f-small " style="width:10% !important;" >4.</td>
                                <td class="t-left f-small" style="width:30% !important;">E-mail </td>
                                <td class="t-left f-small" style="width:50% !important;">: -</td>
                            </tr>
                        </table>
                    </td>
                    <td style="width:50% !important;">
                        <table  style="width:100% !important;">
                            <tr>
                                <td class="t-center f-small " style="width:10% !important;" >5.</td>
                                <td class="t-left f-small" style="width:30% !important;">Alamat </td>
                                <td class="t-left f-small" style="width:50% !important;">: {{ substr($data->alamatpemilikprod, 0, 27).(strlen($data->alamatpemilikprod) > 27 ? '...' : '') }}</td>
                            </tr>
                            <tr>
                                <td class="t-center f-small " style="width:10% !important;" ></td>
                                <td class="t-left f-small" style="width:30% !important;">Kelurahan </td>
                                <td class="t-left f-small" style="width:50% !important;">: {{ $data->kelpemilikprod }}</td>
                            </tr>
                            <tr>
                                <td class="t-center f-small " style="width:10% !important;" ></td>
                                <td class="t-left f-small" style="width:30% !important;">Kecamatan </td>
                                <td class="t-left f-small" style="width:50% !important;">: {{ $data->kecpemilikprod }}</td>
                            </tr>
                            <tr>
                                <td class="t-center f-small " style="width:10% !important;" ></td>
                                <td class="t-left f-small" style="width:30% !important;">Kota</td>
                                <td class="t-left f-small" style="width:50% !important;">: {{ $data->dati2pemilikprod }}</td>
                            </tr>
                        </table>
                    </td>

                </tr>
            </table>
        </div>
        <div style="border: 1px solid black;padding:5px;">
            <span style="font-size:12px; font-weight:bold;">B. WAJIB PAJAK</span><span style="font-size:7px; font-weight:bold;"> (Pemilik produk/jasa/materi reklame atau Pihak Ketiga jika penyelenggaraan reklame dikerjasamakan dengan Pihak Ketiga)</span>
            <table class="noborder" style="width:100%;">
                <tr>
                    <td style="width: 50% !important;">
                        <table style="width:100% !important;">
                            <tr>
                                <td class="t-center f-small " style="width:10% !important;" >1.</td>
                                <td class="t-left f-small" style="width:30% !important;">Nama </td>
                                <td class="t-left f-small" style="width:50% !important;">: {{ $data->namawpreklame }}</td>
                            </tr>
                            <tr>
                                <td class="t-center f-small " style="width:10% !important;" >2.</td>
                                <td class="t-left f-small" style="width:30% !important;">NIK/NPWP </td>
                                <td class="t-left f-small" style="width:50% !important;">: {{ $data->niknpwpwp }}</td>
                            </tr>
                            <tr>
                                <td class="t-center f-small " style="width:10% !important;" >3.</td>
                                <td class="t-left f-small" style="width:30% !important;">Nomor Telepon/HP </td>
                                <td class="t-left f-small" style="width:50% !important;">: {{ $data->telpwp }}</td>
                            </tr>
                            <tr>
                                <td class="t-center f-small " style="width:10% !important;" >4.</td>
                                <td class="t-left f-small" style="width:30% !important;">E-mail </td>
                                <td class="t-left f-small" style="width:50% !important;">: {{ $data->emailwp }}</td>
                            </tr>
                        </table>
                    </td>
                    <td style="width: 50% !important;">
                        <table  style="width:100% !important;">
                            <tr>
                                <td class="t-center f-small " style="width:10% !important;" >5.</td>
                                <td class="t-left f-small" style="width:30% !important;">Alamat </td>
                                <td class="t-left f-small" style="width:50% !important;">:
                                    {{ substr($data->alamatwpreklame, 0, 27).(strlen($data->alamatwpreklame) > 27 ? '...' : '') }}</td>
                            </tr>
                            <tr>
                                <td class="t-center f-small " style="width:10% !important;" ></td>
                                <td class="t-left f-small" style="width:30% !important;">Kelurahan </td>
                                <td class="t-left f-small" style="width:50% !important;">: {{ $data->kelwp }}</td>
                            </tr>
                            <tr>
                                <td class="t-center f-small " style="width:10% !important;" ></td>
                                <td class="t-left f-small" style="width:30% !important;">Kecamatan </td>
                                <td class="t-left f-small" style="width:50% !important;">: {{ $data->kecwp }}</td>
                            </tr>
                            <tr>
                                <td class="t-center f-small " style="width:10% !important;" ></td>
                                <td class="t-left f-small" style="width:30% !important;">Kota</td>
                                <td class="t-left f-small" style="width:50% !important;">: {{ $data->dati2wp }}</td>
                            </tr>
                        </table>
                    </td>

                </tr>
            </table>
        </div>
        <div style="border: 1px solid black;padding:5px;">
            <span style="font-size:12px; font-weight:bold;">C. OBJEK PAJAK</span>
            <table class="noborder" style="width:100%;">
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" >1.</td>
                    <td class="t-left f-small" style="width:30% !important;">Teks/Isi/Materi Reklame </td>
                    <td class="t-left f-small" style="width:50% !important;border: 1.5px solid black; text-align: left;">: {{ $data->teksreklame }}</td>
                </tr>
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" >2.</td>
                    <td class="t-left f-small" style="width:30% !important;">Jenis Reklame </td>
                    <td class="t-left f-small" style="width:50% !important; text-align: left;">: {{ $data->namajenis }}</td>
                </tr>
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" >3.</td>
                    <td class="t-left f-small" style="width:30% !important;">Alamat Reklame </td>
                    <td class="t-left f-small" style="width:50% !important; text-align: left;">: {{ $data->alamatpasang }}</td>
                </tr>
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" ></td>
                    <td class="t-left f-small" style="width:30% !important;"></td>
                    <td class="t-left f-small" style="width:50% !important; text-align: left;">
                        <table style="width:100%;">
                            <tr>
                                <td style="width:20% !important;">  Kelurahan</td>
                                <td style="width:30% !important;">: {{ $data->kelpasang }}</td>
                                <td style="width:20% !important;">Kota</td>
                                <td style="width:30% !important;">: {{ $data->dati2pasang }}</td>
                            </tr>
                            <tr>
                                <td style="width:20% !important;">  Kecamatan</td>
                                <td colspan="3" style="width:80% !important;">: {{ $data->kecpasang }}</td>
                            </tr>
                            <tr>
                                <td style="width:20% !important;">  Ket. Lokasi</td>
                                <td colspan="3" style="width:80% !important;">: {{ $data->tempatpasang }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" >4.</td>
                    <td class="t-left f-small" style="width:30% !important;">Koordinat Reklame </td>
                    <td class="t-left f-small" style="width:50% !important; text-align: left;">: {{ $data->latitude.', '.$data->longitude }}</td>
                </tr>
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" >5.</td>
                    <td class="t-left f-small" style="width:30% !important;">Status Reklame</td>
                    <td class="t-left f-small" style="width:50% !important; text-align: left;">: {{ $data->kodestatusreklame == 'T' ? 'TETAP' : 'TIDAK TETAP' }}</td>
                </tr>
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" >6.</td>
                    <td class="t-left f-small" style="width:30% !important;">Tata Letak Pemasangan</td>
                    <td class="t-left f-small" style="width:50% !important; text-align: left;">: {{ $data->kodeletakreklame == 'O' ? 'LUAR RUANGAN' : ($data->kodeletakreklame == 'I' ? 'DALAM RUANGAN' : 'MENEMPEL PADA BANGUNAN') }}</td>
                </tr>
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" >7.</td>
                    <td class="t-left f-small" style="width:30% !important;">Luas Reklame</td>
                    <td class="t-left f-small" style="width:50% !important; text-align: left;"></td>
                </tr>
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" ></td>
                    <td class="t-left f-small" style="width:30% !important;">a) Jumlah Reklame</td>
                    <td class="t-left f-small" style="width:50% !important; text-align: left;">: {{ $data->jumlahpemasangan }} Buah</td>
                </tr>
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" ></td>
                    <td class="t-left f-small" style="width:30% !important;vertical-align:top !important;">b) Ukuran Reklame</td>
                    <td class="t-left f-small" style="width:50% !important; text-align: left;">
                        <table>
                            <tr>
                                <td style="width:25% !important;">Muka 1 =</td>
                                <td class="t-center" style="width:15% !important;">P X L =</td>
                                <td class="t-right" style="width:10% !important;">{{ $data->panjang1 }}</td>
                                <td class="t-center" style="width:5% !important;">m</td>
                                <td class="t-center" style="width:5% !important;">x</td>
                                <td class="t-right" style="width:10% !important;">{{ $data->lebar1 }}</td>
                                <td class="t-center" style="width:5% !important;">m</td>
                                <td class="t-center" style="width:5% !important;">=</td>
                                <td class="t-right" style="width:10% !important;">{{ $data->panjang1 * $data->lebar1 }} </td>
                                <td style="width:5% !important;">m<sup>2</sup></td>
                            </tr>
                            <tr>
                                <td style="width:25% !important;">Muka 2 =</td>
                                <td class="t-center" style="width:15% !important;">P X L =</td>
                                <td class="t-right" style="width:10% !important;">{{ $data->panjang2 }}</td>
                                <td class="t-center" style="width:5% !important;">m</td>
                                <td class="t-center" style="width:5% !important;">x</td>
                                <td class="t-right" style="width:10% !important;">{{ $data->lebar2 }}</td>
                                <td class="t-center" style="width:5% !important;">m</td>
                                <td class="t-center" style="width:5% !important;">=</td>
                                <td class="t-right" style="width:10% !important;">{{ $data->panjang2 * $data->lebar2 }}</td>
                                <td style="width:5% !important;">m<sup>2</sup></td>
                            </tr>
                            <tr>
                                <td style="width:25% !important;">Muka 3 =</td>
                                <td class="t-center" style="width:15% !important;">P X L =</td>
                                <td class="t-right" style="width:10% !important;">{{ $data->panjang3 }}</td>
                                <td class="t-center" style="width:5% !important;">m</td>
                                <td class="t-center" style="width:5% !important;">x</td>
                                <td class="t-right" style="width:10% !important;">{{ $data->lebar3 }}</td>
                                <td class="t-center" style="width:5% !important;">m</td>
                                <td class="t-center" style="width:5% !important;">=</td>
                                <td style="width:10% !important;" class="t-right">{{ $data->panjang3 * $data->lebar3 }} </td>
                                <td style="width:5% !important;">m<sup>2</sup></td>
                            </tr>
                            <tr>
                                <td style="width:25% !important;">Muka 4 =</td>
                                <td class="t-center" style="width:15% !important;">P X L =</td>
                                <td class="t-right" style="width:10% !important;">{{ $data->panjang4 }}</td>
                                <td class="t-center" style="width:5% !important;">m</td>
                                <td class="t-center" style="width:5% !important;">x</td>
                                <td class="t-right" style="width:10% !important;">{{ $data->lebar4 }}</td>
                                <td class="t-center" style="width:5% !important;">m</td>
                                <td class="t-center" style="width:5% !important;">=</td>
                                <td class="t-right" style="width:10% !important;">{{ $data->panjang4 * $data->lebar4 }} </td>
                                <td style="width:5% !important;">m<sup>2</sup></td>
                            </tr>
                            <?php
                            $luas = $data->panjang1 * $data->lebar1 + $data->panjang2 * $data->lebar2 + $data->panjang3 * $data->lebar3 + $data->panjang4 * $data->lebar4;
                            ?>
                            <tr>
                                <td colspan="7" style="width:70% !important;" class="t-center">Ukuran reklame/titik</td>
                                <td class="t-center" style="width:10% !important;">=</td>
                                <td class="t-right" style="width:10% !important;">{{ $luas }} </td>
                                <td style="width:5% !important;">m<sup>2</sup></td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" ></td>
                    <td class="t-left f-small" style="width:30% !important;">c) Total luas reklame</td>
                    <td class="t-left f-small" style="width:50% !important; text-align: left;">
                        <table >
                            <tr>
                                <td colspan="4" style="width:67% !important;">{{ $data->jumlahpemasangan }} Buah x {{ $luas }} m<sup>2</sup></td>
                                <td class="t-center" style="width:10% !important;">=</td>
                                <td class="t-right" style="width:10% !important; border: 1px solid black;border-right:1px !important;">{{ $data->jumlahpemasangan * $luas }} </td>
                                <td style="width:5% !important;border: 1px solid black;border-left:1px !important;">&nbsp;m<sup>2</sup></td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" >8.</td>
                    <td class="t-left f-small" style="width:30% !important;">Waktu Pemasangan</td>
                    <td class="t-left f-small" style="width:50% !important; text-align: left;">: {{ date('d-m-Y', strtotime($data->tglawalbaru)).' s/d '.date('d-m-Y', strtotime($data->tglakhirbaru)) }} </td>
                </tr>
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" >9.</td>
                    <td class="t-left f-small" style="width:30% !important;">Jangka Waktu Penyelenggaraan</td>
                    <td class="t-left f-small" style="width:50% !important; text-align: left;">: {{ $data->masapajak }} Hari {{ in_array($data->kodejenisreklame, array('0107', '0900', '1000')) ? '('.$data->masadetikperhari.' detik/hari)' : '' }}</td>
                </tr>
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" >10.</td>
                    <td class="t-left f-small" style="width:30% !important;">Ketinggian Reklame</td>
                    <td class="t-left f-small" style="width:50% !important; text-align: left;">: {{ $data->ketinggianreklame }} m</td>
                </tr>
            </table>
        </div>
        <div style="border: 1px solid black;padding:5px;">
            <span style="font-size:12px; font-weight:bold;">D. PEMINDAHBUKUAN/KOMPENSASI</span>
            <table class="noborder" style="width:100%;">
                <tr>
                    <td colspan="8" class="t-left f-small ">
                        <div style="padding-left:10px !important;">
                            Terhadap adanya kelebihan pembayaran pajak pada keputusan berikut:
                        </div>
                    </td>
                </tr>
                {{-- <tr>
                    <td class="t-center f-small " style="width:5% !important;" >1)</td>
                    <td class="t-left f-small" style="width:15% !important;">Bukti Pemindahbukuan,</td>
                    <td class="t-left f-small" style="width:10% !important; text-align: right;">nomor :</td>
                    <td class="t-left f-small" style="width:20% !important; text-align: left;border: 1px solid black;"></td>
                    <td class="t-left f-small" style="width:10% !important; text-align: right;">tanggal :</td>
                    <td class="t-left f-small" style="width:15% !important; text-align: left;border: 1px solid black;"></td>
                    <td class="t-left f-small" style="width:10% !important; text-align: right;">Rp. :</td>
                    <td class="t-left f-small" style="width:15% !important; text-align: left;border: 1px solid black;"></td>
                </tr>
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" >2)</td>
                    <td class="t-left f-small" style="width:15% !important;">SK Kompensasi,</td>
                    <td class="t-left f-small" style="width:10% !important; text-align: right;">nomor :</td>
                    <td class="t-left f-small" style="width:20% !important; text-align: left;border: 1px solid black;"></td>
                    <td class="t-left f-small" style="width:10% !important; text-align: right;">tanggal :</td>
                    <td class="t-left f-small" style="width:15% !important; text-align: left;border: 1px solid black;"></td>
                    <td class="t-left f-small" style="width:10% !important; text-align: right;">Rp. :</td>
                    <td class="t-left f-small" style="width:15% !important; text-align: left;border: 1px solid black;"></td>
                </tr> --}}
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" >1)</td>
                    <td class="t-left f-small" style="width:15% !important;">SKPD Sebelumnya</td>
                    <td class="t-left f-small" style="width:10% !important; text-align: right;">nomor :</td>
                    <td class="t-left f-small" style="width:20% !important; text-align: left;border: 1px solid black;">
                        {{ (!empty($data->no_skpdlb)) ? $data->no_skpdlb : '' }}
                    </td>
                    <td class="t-left f-small" style="width:10% !important; text-align: right;">tanggal :</td>
                    <td class="t-left f-small" style="width:15% !important; text-align: left;border: 1px solid black;">
                        {{ ((!empty($data->no_skpdlb)) && !empty($skpdlb)) ? date('d F Y', strtotime($skpdlb->tglterbit)) : '' }}
                    </td>
                    {{-- <td class="t-left f-small" style="width:10% !important; text-align: right;">Rp. :</td>
                    <td class="t-left f-small" style="width:15% !important; text-align: left;border: 1px solid black;"></td> --}}
                </tr>
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" >
                        <div style="height: 50px !important; width:50px !important; overflow:hidden;border: 1px solid black;">
                            {!! (!empty($data->no_skpdlb)) ? '&#10003;' : '&nbsp;&nbsp;&nbsp;' !!}
                        </div>
                    </td>
                    <td class="t-left f-small" colspan="7">agar dipindahbukukan/dikompensasikan ke pembayaran SKPD Reklame ini.</td>
                </tr>
            </table>
        </div>
        <div style="border: 1px solid black;padding:5px;">
            <span style="font-size:12px; font-weight:bold;">E. PERNYATAAN WAJIB PAJAK</span>
            <table class="noborder" style="width:100%;">
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" >
                        <div style="height: 50px; width:50px; overflow:hidden;border: 1px solid black;">
                            &#10003;
                        </div>
                    </td>
                    <td class="t-left f-small" style="width:95% !important;">Saya menyatakan bahwa isian pada formulir dan lampirannya adalah benar dan lengkap.</td>
                </tr>
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" >
                        <div style="height: 50px; width:50px; overflow:hidden;border: 1px solid black;">
                            &#10003;
                        </div>
                    </td>
                    <td class="t-left f-small" style="width:95% !important;">Terhadap adanya pelanggaran ketentuan tentang izin, tata ruang, dan pelanggaran lainnya; maka reklame ini dapat ditertibkan oleh Organisasi Perangkat Daerah yang berwenang.</td>
                </tr>
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" >
                        <div style="height: 50px; width:50px; overflow:hidden;border: 1px solid black;">
                            &#10003;
                        </div>
                    </td>
                    <td class="t-left f-small" style="width:95% !important;">Saya bersedia membongkar reklame setelah masa pajak berakhir dan melaporkan penutupannya ke UPPPD.</td>
                </tr>
                <tr>
                    <td class="t-center f-small " style="width:5% !important;" >
                        <div style="height: 50px; width:50px; overflow:hidden;border: 1px solid black;">
                            &#10003;
                        </div>
                    </td>
                    <td class="t-left f-small" style="width:95% !important;">Apabila reklame tetap tayang dalam jangka waktu 30 hari setelah berakhirnya masa pajak, maka SKPD dapat diterbitkan untuk masa pajak setelah berakhirnya masa pajak dalam SPOPD ini.</td>
                </tr>
            </table>
            <div style="padding-top:50px !important;margin-top:50px !important;"></div>
            <br>
            <table class="noborder">
                <tr>
                    <td style="text-align:center">
                        <span class="t-small">Tanggal Terima Dokumen: </span>{{ (!empty($petugasApproval) && !empty($petugasApproval->tgl)) ?
                        \Carbon\Carbon::parse($petugasApproval->tgl)->format('d F Y') : '-' }}
                        <br>
                        Petugas Penerima,
                        <br>
                        <img src="data:image/png;base64, {{ base64_encode($qrcodeApproval) }}" width="100" height="100">
                        <br>
                        {{ (!empty($petugasApproval) && $petugasApproval->id) ? $petugasApproval->nama : '' }} <br>
                        NIP. {{ (!empty($petugasApproval) && $petugasApproval->id) ? $petugasApproval->nik : '' }} <br> <br>
                    </td>
                    <td width="10"></td>
                    <td style="text-align:center">
                        <span class="t-small">Tanggal Kirim Dokumen: </span> {{ !empty($data->tgl_entri) ? \Carbon\Carbon::parse($data->tglkirimkode)->format('d F Y') : (!empty($data->tglkirimkode) ? \Carbon\Carbon::parse($data->tglkirimkode)->format('d F Y') : '-' )  }} <br>
                        Wajib Pajak,
                        <br>
                        <img src="data:image/png;base64, {{ base64_encode($qrcodeWp) }}" width="100" height="100">
                        <br>
                        {{ $data->namawpreklame }} <br>
                        Nama Jelas/Tanda Tangan/Cap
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
        </div>
        <div style="border: 1px solid black;padding:5px;background-color:black;" class="t-center">
            <span style="font-size:10px;color:white;font-style: italic;">
                Dokumen ditandatangani secara elektronik (termasuk hasil cetakannya) tidak memerlukan tanda tangan dan stempel basah
            </span>
        </div>
        {{-- <pagebreak /> --}}

        {{-- <table class="noborder">
            <tr>
                <td>
                    .......................................................................................................................................................................................
                    <br>
                    .......................................................................................................................................................................................
                    <p style="font-size: 12px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Dengan menyadari sepenuhnya akan segala
                        akibat termasuk sanksi-sanksi sesuai dengan ketentuan Perundangan-undangan yang berlaku, saya
                        menyatakan bahwa apa yang telah saya beri tahukan di atas, beserta lampiran lampirannya adalah benar
                        dan lengkap.</p>
                </td>
            </tr>
        </table>


        <table class="noborder">
            <tr>
                <td style="text-align:center">
                    <br>
                    Petugas Penerima,
                    <br><br><br>
                    <br><br>
                    {{ $petugasApproval->id ? $petugasApproval->nama : '' }} <br>
                    NIP. {{ $petugasApproval->id ? $petugasApproval->nik : '' }} <br> <br>
                </td>
                <td width="10"></td>
                <td style="text-align:center">

                    &nbsp; Jakarta, {{ !empty($data->tgl_entri) ? date('d F Y', strtotime($data->tgl_entri)) : '-' }} <br>
                    Wajib Pajak/Penanggung Pajak,
                    <br><br><br>
                    <br><br>
                    {{ $data->namawpreklame }} <br>
                    Nama Jelas/Tanda Tangan/Cap
                </td>
            </tr>

            @if (!empty($petugasApproval))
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
            </tr>
        </table> --}}

    </body>
</html>

