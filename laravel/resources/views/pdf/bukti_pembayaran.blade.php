<!DOCTYPE html>
<html>

<head>
    <title>Bukti Pembayaran - {{ $object->nop }}</title>
    <style type="text/css">
        body {
            font-family: sans-serif;
            font-weight: normal;
        }

        ul {
            list-style: none;
        }

        @page {
            sheet-size: 210mm 360mm;
        }

        #table-uraian {
            border-collapse: collapse;
            margin: 10px auto;
        }

        #table-uraian tr th {
            font-weight: normal;
            padding: 5px;
            border: 1px solid black;
        }

        #table-uraian tr td {
            border: 1px solid black;
            padding: 4px;
        }

    </style>
</head>

<body>

    <table>
        <thead>
            <tr>
                <th style="padding-right: 90px;"> <img class="img-letter"
                        src="{{ public_path('images/jakarta.png') }}" style="width: 70px;" class="img-responsive">
                </th>
                <th>
                    PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA <br> <br>
                    BADAN PENDAPATAN DAERAH <br> <br>
                    <span style="font-size: 12px; font-weight: normal; text-align: center;">
                        JALAN ABDUL MUIS NO. 66 Telp. 3865580 - 85 Fax. 3865580
                        JAKARTA 10110
                    </span>
                </th>
            </tr>
        </thead>
    </table>

    <div style="border: 2px solid transparent; background: black; margin-top: 10px;"></div>

    <p style="text-align: center; font-weight: bold;"> SURAT SETORAN PAJAK DAERAH <br> ( SSPD ) </p>

    <div style="border: 0.5px solid transparent; background: black; margin-bottom: 10px;"></div>

    <table>
        <tr>
            <td>1. Nama Wajib Pajak</td>
            <td style="padding-left: 35px;"> : {{ $object->nama_wp }} </td>
        </tr>
        <tr>
            <td>2. Alamat</td>
            <td style="padding-left: 35px;"> : {{ $object->alamat_wp }} </td>
        </tr>
        <tr>
            <td><br>
            <td>
        </tr>
        <tr>
            <td>3. NPWPD </td>
            <td style="padding-left: 35px;"> : {{ $object->npwp }}<br>
        </tr>
        <tr>
            <td>4. NOPD </td>
            <td style="padding-left: 35px;"> : {{ $object->nop }}<br>
        </tr>
        <tr>
            <td>5. Jenis Pajak </td>
            <td style="padding-left: 35px;"> : {{ $object->jenis_pajak }}<br>
        </tr>

        <tr>
            <td>6. Nama Objek Pajak </td>
            <td style="padding-left: 35px;"> : {{ $object->nama_op }}<br>
        </tr>

        <tr>
            <td>7. Alamat Objek Pajak </td>
            <td style="padding-left: 35px;"> : {{ $object->alamat_op }}<br>
        </tr>

        @if ($buktibayar->jenis == 'SETORAN MASA' || $buktibayar->jenis == 'SETORAN PERBAIKAN')
            <tr>
                <td>8. Masa Pajak </td>
                <td style="padding-left: 35px;"> : {{ bulan((int) $bulan) }}</td>
            </tr>
            <tr>
                <td>9. Tahun Pajak </td>
                <td style="padding-left: 35px;"> : {{ $tahun }}</td>
            </tr>
        @else
            <tr>
                <td>8. Masa Pajak </td>
                <td style="padding-left: 35px;"> : ..........</td>
            </tr>
            <tr>
                <td>9. Tahun Pajak </td>
                <td style="padding-left: 35px;"> : ..........</td>
            </tr>
        @endif
        <tr>
            <td colspan="5"> 7. Setoran ( beri tanda ✔️ pada salah kotak dibawah ini )</td>
        </tr>
    </table>

    <p style="position: absolute; top: 280px; left: 245px;"> RT {{ $object->rt_wp }}</p>
    <p style="position: absolute; top: 280px; left: 295px;"> RW {{ $object->rw_wp }}</p>
    <p style="position: absolute; top: 280px; left: 485px;"> Kode Pos {{ $object->kodepos_wp }}</p>

    <table style="margin: 0 auto 0 24px;">
        @if ($buktibayar->jenis == 'SETORAN MASA')
            <tr>
                <td style="width: 25px; height: 25px; border: 1px solid black; text-align: center;"> ✔️</td>
                <td> Masa </td>
                <td> : &nbsp; Bulan : {{ isset($bulan) ? bulan((int) $bulan) : '' }}</td>
                <td> &nbsp; Tahun : {{ isset($tahun) ? $tahun : '' }}</td>
            </tr>
        @else
            <tr>
                <td style="width: 25px; height: 25px; border: 1px solid black;"> </td>
                <td> Masa </td>
                <td> : &nbsp; Bulan : ......................................</td>
                <td> &nbsp; Tahun : ................................</td>
            </tr>
        @endif
        @if ($buktibayar->jenis == 'SKPD')
            <tr>
                <td style="width: 25px; height: 25px; border: 1px solid black; text-align: center;"> ✔️ </td>
                <td> SKPD </td>
                <td> : &nbsp; No.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    {{ !empty($buktibayar->i_skpd) ? $buktibayar->i_skpd : '' }}</td>
            </tr>
        @else
            <tr>
                <td style="width: 25px; height: 25px; border: 1px solid black; text-align: center;"> </td>
                <td> SKPD </td>
                <td> : &nbsp; No.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;......................................</td>
            </tr>
        @endif

        @if ($buktibayar->jenis == 'SKPDB')
            <tr>
                <td style="width: 25px; height: 25px; border: 1px solid black; text-align: center;">✔️</td>
                <td> SKPDKB </td>
                <td> : &nbsp; No.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    {{ !empty($buktibayar->i_skpd) ? $buktibayar->i_skpd : '' }}</td>
            </tr>
        @else
            <tr>
                <td style="width: 25px; height: 25px; border: 1px solid black;"></td>
                <td> SKPDKB </td>
                <td> : &nbsp; No.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;......................................</td>
            </tr>
        @endif

        @if ($buktibayar->jenis == 'SKPDKBT')
            <tr>
                <td style="width: 25px; height: 25px; border: 1px solid black; text-align: center;">✔️</td>
                <td> SKPDKBT </td>
                <td> : &nbsp; No.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    {{ !empty($buktibayar->i_skpd) ? $buktibayar->i_skpd : '' }}</td>
            </tr>
        @else
            <tr>
                <td style="width: 25px; height: 25px; border: 1px solid black;"></td>
                <td> SKPDKBT </td>
                <td> : &nbsp; No.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;......................................</td>
            </tr>
        @endif
        @if ($buktibayar->jenis == 'STPD')
            <tr>
                <td style="width: 25px; height: 25px; border: 1px solid black; text-align: center;"> ✔️ </td>
                <td> STPD </td>
                <td> : &nbsp; No.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    {{ !empty($buktibayar->i_skpd) ? $buktibayar->i_skpd : '' }}</td>
            </tr>
        @else
            <tr>
                <td style="width: 25px; height: 25px; border: 1px solid black;"></td>
                <td> STPD </td>
                <td> : &nbsp; No.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;......................................</td>
            </tr>
        @endif

        <tr>
            <td style="width: 25px; height: 25px; border: 1px solid black;"></td>
            <td> .................</td>
            <td> : &nbsp;&nbsp;&nbsp;.............................................</td>
        </tr>
    </table>

    <table>
        <tr>
            <td>8. Besar Setoran :</td>
        </tr>
    </table>

    <table id="table-uraian">
        <thead>
            <tr>
                <th> No. </th>
                <th style="width: 300px;"> U R A I A N </th>
                <th style="width: 150px;"> BESAR SETORAN </th>
            </tr>
        </thead>
        <tbody>
            <?php $total = $buktibayar->pokok_dibayar + $buktibayar->bunga_dibayar + $buktibayar->denda_dibayar + $buktibayar->kenaikan_dibayar; ?>
            <tr>
                <td>1</td>
                <td>Pokok</td>
                <td>Rp. {{ fnumber($buktibayar->pokok_dibayar) }}</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Bunga</td>
                <td>Rp. {{ fnumber($buktibayar->bunga_dibayar) }}</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Denda</td>
                <td>Rp. {{ fnumber($buktibayar->denda_dibayar) }}</td>
            </tr>
            <tr>
                <td>4</td>
                <td>Sanksi</td>
                <!-- <td>Rp. {{ fnumber($buktibayar->sanksi) }}</td> -->
                <td>Rp. {{ fnumber($buktibayar->kenaikan_dibayar) }}</td>
            </tr>
            <tr>
                <td style="border: none;"></td>
                <td style="border: none;text-align:right;">Jumlah Setoran</td>
                <td>
                    Rp.{{ fnumber($total) }}
                </td>
            </tr>

        </tbody>
    </table>

    {{-- <p style="position: absolute; top: 54.9%; left: 20%;">Jumlah Setoran</p> --}}

    <p>Terbilang : {{ strtoupper(terbilang($total)) }} RUPIAH<br></p>

    <table style="border-collapse: collapse; width: 30%;margin-left:60%">
        <tr>
            <!-- <td style="font-weight: normal;  border: 0.5px solid black; width: 200px;" valign="top">

   </td>
   <td style="font-weight: normal;  border: 0.5px solid black; width: 200px;"> <br> Diterima oleh :<br> <br>
    <div style="position: absolute; top: 67.5%; left: 36.5%;"> Petugas : </div> <br>
    <div style="position: absolute; top: 69%; left: 36.5%;"> Tanggal :  </div> <br>
    <br> <br>
    <div style="position: absolute; top: 71.5%; left: 36.5%;">Tanda tangan :</div> <br>
    <div style="position: absolute; top: 73%; left: 36.5%;">Nama Jelas :</div> <br> <br> <br> <br>
   </td> -->
            <td style="font-weight: normal;  width: 150px;  border: 0.5px solid black; width: 200px;text-align:center">
                <span style="font-weight: normal;"> Penyetor, </span> <br> <br> <br> <br>
                <span style="font-weight: normal;"> {{ $object->nama_op }}</span> <br>
                <span style="font-weight: normal;"> Nama/Cap/Stempel </span> <br>
            </td>
        </tr>
    </table>

    <!-- <p style="padding: 10px; font-size: 12px; font-family: serif; border: 1px solid black; margin: 10px auto  0 auto; width: 380px; text-align: center;">PEMBAYARAN SAH, BILA ADA TERAAN MESIN KAS REGISTER</p> -->


    <div style="padding-top: 40px; padding-left: 30px;">
        <p style="font-size: 12px; margin: 0; padding: 0;">Lembar</p>
        <p style="font-size: 12px; margin: 0; padding: 0;"> 1 &nbsp;&nbsp;Wajib Pajak</p>
        <p style="font-size: 12px; margin: 0; padding: 0;"> 2 &nbsp;&nbsp;Badan Pendapatan Daerah</p>
        <p style="font-size: 12px; margin: 0; padding: 0;"> 3 &nbsp;&nbsp;Bank</p>
    </div>

    <div style="margin-top:10%; font-size: 12px; border: 1px solid black; margin: 10px auto; width: auto;">
        <p style="text-align:center; padding:0px; margin: 0px;">
        <table style="border-collapse: collapse; font-size:12px; margin: 20px auto; width: 80%;">
            <thead>
                <tr>
                    <th style="border:1px solid black;">No</th>
                    <th style="border:1px solid black;">NTPD</th>
                    <th style="border:1px solid black;">Tanggal Bayar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dataNTPD as $index => $ntpd)
                    <tr style="font-size:12 px;">
                        <td style="border:1px solid black;padding: 5px;text-align:center">{{ $index + 1 }}</td>
                        <td style="border:1px solid black;padding: 5px;">{{ $ntpd->ntpd }}</td>
                        <td style="border:1px solid black;padding: 5px;text-align:center">
                            {{ date('d-m-Y', strtotime($ntpd->tanggal)) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </p>
    </div>

    @if (request()->segment(2) === 'pbbkb')

        {{-- BREAK TO PAGE 2 --}}
        @if (!empty($mbayarpajak))
            <br><br><br><br>

            <table style="width: 100%; border: 0.5px solid black;">
                <tr>
                    <th style="text-align: left; padding: 5px;">
                        PEMERINTAH PROPINSI DKI JAKARTA <br>
                        DINAS PENDAPATAN DAERAH <br>
                        Propinsi DKI Jakarta <br>
                        Jl. Abdul Muis No 66 Lt. 12
                        Jakarta Pusat
                    </th>
                    <td style="text-align: center;  padding: 5px; font-weight: bold;">
                        S S P D <br>
                        ( SURAT SETORAN PAJAK DAERAH ) <br>
                        Tahun :2019
                    </td>
                </tr>
            </table>

            <table style="width: 100%; border: 0.5px solid black;">
                <tr>
                    <th style="text-align: left; padding: 5px; font-weight: normal;">Nama</th>
                    <td>: PT PERTAMINA ( PERSERO ) MOR III</td>
                </tr>
                <tr>
                    <th style="text-align: left; padding: 5px; font-weight: normal;">Alamat</th>
                    <td>: Jl. Kramat Raya No. 59 Jakarta 10450</td>
                </tr>
                <tr>
                    <th style="text-align: left; padding: 5px; font-weight: normal;">N P W P D </th>
                    <td>: 11.3.01.04.0.2191</td>
                </tr>
                <tr>
                    <th style="text-align: left; padding: 5px; font-weight: normal;">Menyetor berdasarkan :</th>
                    <td><br><br><br>
                        <ol>
                            <li>SPTPD</li>
                            <li>SK. Pembetulan</li>
                            <li>SK. Keberatan</li>
                            <li>Lain-lain</li>
                        </ol>
                    </td>
                </tr>
            </table>

            @php
                $jumlah = 0;
            @endphp
            <table style="width: 100%; border: 0.5px solid black;">
                <tr>
                    <th style="font-weight: normal;">Nomor</th>
                    <th style="font-weight: normal;">Ayat</th>
                    <th style="font-weight: normal;">Jenis Pajak <br> (PBB-KB)</th>
                    <th style="font-weight: normal;">Jumlah</th>
                </tr>

                @foreach ($mbayarpajak->sspd_pbbkb->dSSPD as $key => $jenis)
                    @php
                        $jumlah += $jenis->jumlah;
                    @endphp
                    <tr>
                        @if ($key == 0)
                            <td style="text-align: center;">1</td>
                            <td></td>
                        @else
                            <td></td>
                            <td></td>
                        @endif
                        <td>{{ $jenis->jenisSetoran->deskripsi }}</td>
                        <td style="text-align: right;">{{ fnumber($jenis->jumlah) }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td style="visibility: hidden;"></td>
                    <td style="visibility: hidden;"></td>
                    <td>Jumlah</td>
                    <td style="text-align: right;">{{ fnumber($jumlah) }}</td>
                </tr>
            </table>


            <table style="width: 100%; border: 0.5px solid black;">
                <tr>
                    <th style="font-weight: normal; text-align: left">Dengan Huruf : <span
                            style="font-style: italic;">{{ terbilang($jumlah) }}</span></th>
                </tr>
            </table>
        @endif

        <table style="width: 100%; border: 0.5px solid black;">
            <tr>
                <th style="padding-bottom: 80px; border-right: 0.5px solid black; font-weight: normal;">
                    <p>Ruang untuk Teraan <br> Kas Register/ Tanda Tangan <br> Petugas Penerima
                </th>
                <th style="text-align: left; border-right: 0.5px solid black; font-weight: normal;">
                    <p>Diterima oleh <br> Petugas Tempat Pembayaran <br><br> Tanggal :<br><br>Tanda Tangan :
                        <br><br>Nama Terang :</p>
                </th>
                <th style="font-weight: normal;">
                    <p>JAKARTA, 15/04/2019 <br> Penyetor <br><br><br>Ismid</p>
                </th>
            </tr>
        </table>


    @endif

</body>

</html>
