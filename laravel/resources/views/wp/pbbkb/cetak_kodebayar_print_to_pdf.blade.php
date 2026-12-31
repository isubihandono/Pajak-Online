<!DOCTYPE html>
<html>
<head>
    <title>PBB-KB | Cetak Kode Bayar</title>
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
            /* border-top: 0.1px solid #eee; */
            border-bottom: 0.1px solid #eee;
        }

        .table-pbbkb-pembayaran {
            margin-top: 10px;
        }

        .table-pbbkb-pembayaran tr td,
        .table-pbbkb-pembayaran tr th {
            border-bottom: 0.1px solid #eee;
        }
    </style>
</head>
<body>
    @if(!empty($mbayarpajak))
    <htmlpagefooter name="page-footer">
        <hr>
        <small>Tagihan Pembayaran [{{$mbayarpajak->kode}} - {{$mbayarpajak->kodebayar}}]</small>
    </htmlpagefooter>
    <table>
        <tr>
            <td>
                <strong style="font-size: 16px;">Tagihan Pembayaran [{{$mbayarpajak->kodebayar}}]</strong>
                <hr>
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
            <td width="50%">
                <h4>Data Wajib Pajak</h4><br>
                <strong>{{$object->nama_wp}}</strong><br>
                {{ $object->alamat_wp }} RT. {{ Auth::user()->rt }} RW. {{ Auth::user()->rw }} <br>
                KELURAHAN {{ strtoupper(Auth::user()->kelurahan) }} <br>
                KECAMATAN {{ strtoupper(Auth::user()->kecamatan) }}
            </td>
            <td>
                <h4>Data Objek Pajak</h4><br>
                <table class="table">
                    <tr>
                        <th width="145">Nomor Objek Pajak</th>
                        <th>{{$object->nop}}</th>
                    </tr>
                    <tr>
                        <th>Masa Pajak</th>
                        <td>{{bulan($mbayarpajak->dbayarpajak->masapajak)}}</td>
                    </tr>
                    <tr>
                        <th>Tahun Pajak</th>
                        <td>{{$mbayarpajak->dbayarpajak->thnpajak}}</td>
                    </tr>
                    <tr>
                        <th>No Ketetapan</th>
                        <td>{{$mbayarpajak->kode}}</td>
                    </tr>
                    <tr>
                        <th>Alamat Objek Pajak</th>
                        <td>{{$object->alamat_op}}</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <hr>
            </td>
        </tr>
        <tr>
            <td>
                <br>
                <table class="table">
                    <tr>
                        <th width="140">Kode Bayar</th>
                        <th>{{$mbayarpajak->kodebayar}}</th>
                    </tr>
                    <tr>
                        <th>Kanal Pembayaran</th>
                        <td>{{$mbayarpajak->carabayar->parent->deskripsi}}</td>
                    </tr>
                    <tr>
                        <th>Nama Bank</th>
                        <td>{{$mbayarpajak->carabayar->deskripsi}}</td>
                    </tr>
                    <tr>
                        <th style="color: red;" colspan="2">Kode Bayar ini hanya berlaku selama 14 Hari terhitung sejak tanggal Kode Bayar dibuat</th>
                    </tr>
                </table>
            </td>
            <td>
                <br>
                <table class="table">
                    <tr>
                        <th>Nilai Pokok</th>
                        <th>{{fnumber($mbayarpajak->dbayarpajak->pokok)}}</th>
                    </tr>
                    <tr>
                        <th>Nilai Bunga</th>
                        <td>{{fnumber($mbayarpajak->dbayarpajak->bunga)}}</td>
                    </tr>
                    <tr>
                        <th>Nilai Denda</th>
                        <td>{{fnumber($mbayarpajak->dbayarpajak->denda)}}</td>
                    </tr>
                    <tr>
                        <th>Nilai Sanksi</th>
                        <td>{{fnumber($mbayarpajak->dbayarpajak->sanksi)}}</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: right;">
                Tanggal Buat Kode Bayar : {{$mbayarpajak->tglpermohonan}}
                <h3>Total:</h3>
                <h3>Rp. {{fnumber($mbayarpajak->dbayarpajak->pokok + $mbayarpajak->dbayarpajak->bunga + $mbayarpajak->dbayarpajak->denda + $mbayarpajak->dbayarpajak->sanksi)}}</h3>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <br>
                <hr>
                <h4>Cara Pembayaran</h4>
                @foreach($mbayarpajak->carabayar->petunjukbayar as $petunjuk)
                  {!!$petunjuk->deskripsi!!}<br>
                @endforeach
            </td>
        </tr>
    </table>

    @endif

    @if($check_jenis_setoran->jenissetoran == "SETORAN MASA")
        <br> <br> <br><br><br><br><br><br><br><br><br><br><br><br><br>

            <table class="table-pbbkb-pembayaran">
                <tr>
                    <th>Nomor</th>
                    <th>Ayat</th>
                    <th>Jenis Pajak <br> (PBB-KB)</th>
                    <th>Jumlah</th>
                </tr>
                    @php
                        $jumlah = 0;
                    @endphp
                    @foreach($mbayarpajak->sspd_pbbkb->dSSPD as $key => $jenis)
                    @php
                    $jumlah += $jenis->jumlah
                    @endphp
                    <tr>
                        @if($key == 0)
                            <td>1</td>
                            <td></td>
                        @else
                            <td></td>
                            <td></td>
                        @endif
                        <td>{{$jenis->jenisSetoran->deskripsi}}</td>
                        <td class="text-right">{{ fnumber($jenis->jumlah) }}</td>
                    </tr>
                    @endforeach
                <tr>
                    <td style="visibility: hidden;"></td>
                    <td style="visibility: hidden;"></td>
                    <td>Jumlah</td>
                    <td class="text-right">{{ fnumber($jumlah) }}</td>
                </tr>
            </table>
    @endif

</body>
