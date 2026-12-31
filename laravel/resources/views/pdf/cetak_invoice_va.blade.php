<!DOCTYPE html>
<html>
<head>
    <title>Cetak Invoice Virtual Account</title>
    <style type="text/css">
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

        @page {
            header: page-header;
            footer: page-footer;
            margin-header: 5mm; /* <any of the usual CSS values for margins> */
            margin-footer: 5mm;
            margin-top: 1.5cm;
            margin-bottom: 0.5cm;
            margin-left: 0.5cm;
            margin-right: 0.5cm;
        }

        table {
            width: 100%;
            text-align: left;
            vertical-align: top;
        }

        th {
            font-weight: bold;
            font-size: 11px;
            text-align: left;
            padding: 0;
        }

        td {
            font-size: 11px;
            padding: 0;
        }

        .table {
            width: 100%;
            max-width: 100%;
            margin-bottom: 20px;
        }

        .table tr td,
        .table tr th {
            padding: 10px;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
        }
    </style>
</head>
<body>
    <htmlpageheader name="page-header">
        <strong>Tagihan Pembayaran</strong>
        <hr>
    </htmlpageheader>
    <htmlpagefooter name="page-footer">
        <hr>
        <small>Tagihan Pembayaran</small>
    </htmlpagefooter>
    <table>
        <tr>
            <td>
                <img src="{{public_path('images/logo.png')}}" style="height:70px;" class="img-responsive">
            </td>
            <td style="text-align: right; padding-top: 20px;">
                <h5 class="col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h5>
                <p>Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</p>
            </td>
        </tr>
    </table>
    <hr>
    <table>
        <tr>
            <td>
                <br>
                <table class="table">
                    <tr>
                        <th width="200">Nomor Virtual Account</th>
                        <td>{{$history['active']['noVa']}}</td>
                    </tr>
                    <tr>
                        <th width="200">Atas Nama</th>
                        <td>Pemprov DKI Jakarta</td>
                    </tr>
                    <tr>
                        <th width="200">Nama Bank</th>
                        <td>Bank {{$history['active']['namaBank']}}</td>
                    </tr>
                </table>
                <table class="table">
                <tr>
                    <th>Kodebayar</th>
                    <th>NOPD</th>
                    <th>Jenis Pajak</th>
                    <th>No. SKPD/STPD/SPPT</th>
                    <th>Jumlah Tagihan</th>
                </tr>
                @foreach($history['active']['dataSet'] as $item)
                    <tr>
                        <td>{{$item['kodebayar']}}</td>
                        <td>{{$item['nopd']}}</td>
                        <td>{{$item['jenispajak']}}</td>
                        <td>{{$item['noskpd']}}</td>
                        <td>{{$item['jumlah']}}</td>
                    </tr>
                @endforeach
                </table>
                <table class="table">
                    <tr>
                        <th style="color: red;" colspan="2">Virtual Account ini hanya berlaku selama 14 Hari terhitung sejak tanggal dibuat</th>
                    </tr>
                </table>
            </td>
        </tr>
        <table class="table">
            <tr>
                <td width="200">Total: </td>
                <td>{{$history['active']['totalTagihan']}}</td>
            </tr>
            <tr>
                <td width="200">Biaya Administrasi Bank: </td>
                <td>{{$history['active']['totalObjek']}} Objek x {{$history['active']['biaya_administrasi']}} = {{$history['active']['biaya_administrasi_xbill']}}</td>
            </tr>
            <tr>
                <th width="200">Total Transfer Termasuk Biaya Administrasi Bank: </th>
                <th>{{$history['active']['totalTagihan_jumlh_transaksi']}}</th>
            </tr>
        </table>
        <tr>
            <td colspan="2">
                <br>
                <hr>
                <h4>Cara Pembayaran</h4>
                @foreach($carabayar4 as $cara)
                <b>{{$cara->deskripsi}}</b><br>
                @endforeach
                @foreach($petunjukbayarvirtual4 as $petunjuk)
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
                <br>
                @foreach($carabayar5 as $cara)
                <b>{{$cara->deskripsi}}</b><br>
                @endforeach
                @foreach($petunjukbayarvirtual5 as $petunjuk)
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
                <br>
                @foreach($carabayar2 as $cara)
                <b>{{$cara->deskripsi}}</b><br>
                @endforeach
                @foreach($petunjukbayarvirtual2 as $petunjuk)
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
                <br>
                @foreach($carabayar1 as $cara)
                <b>{{$cara->deskripsi}}</b><br>
                @endforeach
                @foreach($petunjukbayarvirtual1 as $petunjuk)
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
                <br>
                @foreach($carabayar3 as $cara)
                <b>{{$cara->deskripsi}}</b><br>
                @endforeach
                @foreach($petunjukbayarvirtual3 as $petunjuk)
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
                <br>
                @foreach($carabayar6 as $cara)
                <b>{{$cara->deskripsi}}</b><br>
                @endforeach
                @foreach($petunjukbayarvirtual6 as $petunjuk)
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
                <br>
                @foreach($carabayar7 as $cara)
                <b>{{$cara->deskripsi}}</b><br>
                @endforeach
                @foreach($petunjukbayarvirtual7 as $petunjuk)
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
                <br>
                @foreach($carabayar8 as $cara)
                <b>{{$cara->deskripsi}}</b><br>
                @endforeach
                @foreach($petunjukbayarvirtual8 as $petunjuk)
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
            </td>
        </tr>
    </table>
</body>
