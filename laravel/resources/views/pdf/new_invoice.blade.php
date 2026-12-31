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
        margin-top: 3.6cm;
        margin-bottom: 2cm;
        margin-left: 2cm;
        margin-right: 2cm;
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
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<body>
    <htmlpageheader name="page-header">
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
    </htmlpageheader>

    <htmlpagefooter name="page-footer">
        <hr>
        <small>Daftar Kode Bayar</small>
    </htmlpagefooter>
    <table>
        <tr>
            <td width="50%">
                <h4>Data Wajib Pajak</h4><br>
                <strong>{{$dataWp->nm_wp_sppt}}</strong><br>
                {{ $dataWp->alamat_op }} RT. {{ Auth::user()->rt }} RW. {{ Auth::user()->rw }} <br>
                KELURAHAN {{ strtoupper(Auth::user()->kelurahan) }} <br>
                KECAMATAN {{ strtoupper(Auth::user()->kecamatan) }}
            </td>
            <td>
                <h4>Data Objek Pajak</h4><br>
                <table class="table">
                    <tr>
                        <th width="150">Nomor Objek Pajak PBB</th>
                        <th>{{$dataWp->nop}}</th>
                    </tr>
                    <tr>
                        <th>Alamat Objek Pajak</th>
                        <td>{{$dataWp->alamat_op}}</td>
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
            <td colspan="2">
                <br>
                <table class="table">
		    <tr>
			<th width="100">Tahapan Pelunasan</th>
                        <th width="200">Kode Bayar</th>
                        <th width="200">Nilai Pembayaran</th>
                        <th width="200">Tanggal Jatuh Tempo</th>
                    </tr>
                    @if($jumlahangsuran == 2)
                    <tr>
                        <th>Tahap 1</th>
                        <th>{{$kodes[1]}}</th>
                        <th>{{fnumber($wep[1])}}</th>
                        <th>31 Desember 2021</th>
                    </tr>
                    @endif
                    @if($jumlahangsuran == 3)
                    <tr>
                        <th>Tahap 1</th>
                        <th>{{$kodes[1]}}</th>
                        <th>{{fnumber($wep[1])}}</th>
                        <th>31 Desember 2021</th>
                    </tr>
                    <tr>
                        <th>Tahap 2</th>
                        <th>{{$kodes[2]}}</th>
                        <th>{{fnumber($wep[2])}}</th>
                        <th>31 Januari 2022</th>
                    </tr>
                    @endif
                    @if($jumlahangsuran == 4)
                    <tr>
                        <th>Tahap 1</th>
                        <th>{{$kodes[1]}}</th>
                        <th>{{fnumber($wep[1])}}</th>
                        <th>31 Desember 2021</th>
                    </tr>
                    <tr>
                        <th>Tahap 2</th>
                        <th>{{$kodes[2]}}</th>
                        <th>{{fnumber($wep[2])}}</th>
                        <th>31 Januari 2022</th>
                    </tr>
                    <tr>
                        <th>Tahap 3</th>
                        <th>{{$kodes[3]}}</th>
                        <th>{{fnumber($wep[3])}}</th>
                        <th>28 Februari 2022</th>
                    </tr>
                    @endif
                    @if($jumlahangsuran == 5)
                    <tr>
                        <th>Tahap 1</th>
                        <th>{{$kodes[1]}}</th>
                        <th>{{fnumber($wep[1])}}</th>
                        <th>31 Desember 2021</th>
                    </tr>
                    <tr>
                        <th>Tahap 2</th>
                        <th>{{$kodes[2]}}</th>
                        <th>{{fnumber($wep[2])}}</th>
                        <th>31 Januari 2022</th>
                    </tr>
                    <tr>
                        <th>Tahap 3</th>
                        <th>{{$kodes[3]}}</th>
                        <th>{{fnumber($wep[3])}}</th>
                        <th>28 Februari 2022</th>
                    </tr>
                    <tr>
                        <th>Tahap 4</th>
                        <th>{{$kodes[4]}}</th>
                        <th>{{fnumber($wep[4])}}</th>
                        <th>31 Maret 2022</th>
                    </tr>
                    @endif
                    @if($jumlahangsuran == 6)
                    <tr>
                        <th>Tahap 1</th>
                        <th>{{$kodes[1]}}</th>
                        <th>{{fnumber($wep[1])}}</th>
                        <th>31 Desember 2021</th>
                    </tr>
                    <tr>
                        <th>Tahap 2</th>
                        <th>{{$kodes[2]}}</th>
                        <th>{{fnumber($wep[2])}}</th>
                        <th>31 Januari 2022</th>
                    </tr>
                    <tr>
                        <th>Tahap 3</th>
                        <th>{{$kodes[3]}}</th>
                        <th>{{fnumber($wep[3])}}</th>
                        <th>28 Februari 2022</th>
                    </tr>
                    <tr>
                        <th>Tahap 4</th>
                        <th>{{$kodes[4]}}</th>
                        <th>{{fnumber($wep[4])}}</th>
                        <th>31 Maret 2022</th>
                    </tr>
                    <tr>
                        <th>Tahap 5</th>
                        <th>{{$kodes[5]}}</th>
                        <th>{{fnumber($wep[5])}}</th>
                        <th>30 April 2020</th>
                    </tr>
                    @endif
                    @if($jumlahangsuran == 7)
                    <tr>
                        <th>Tahap 1</th>
                        <th>{{$kodes[1]}}</th>
                        <th>{{fnumber($wep[1])}}</th>
                        <th>31 Desember 2021</th>
                    </tr>
                    <tr>
                        <th>Tahap 2</th>
                        <th>{{$kodes[2]}}</th>
                        <th>{{fnumber($wep[2])}}</th>
                        <th>31 Januari 2022</th>
                    </tr>
                    <tr>
                        <th>Tahap 3</th>
                        <th>{{$kodes[3]}}</th>
                        <th>{{fnumber($wep[3])}}</th>
                        <th>28 Februari 2022</th>
                    </tr>
                    <tr>
                        <th>Tahap 4</th>
                        <th>{{$kodes[4]}}</th>
                        <th>{{fnumber($wep[4])}}</th>
                        <th>31 Maret 2022</th>
                    </tr>
                    <tr>
                        <th>Tahap 5</th>
                        <th>{{$kodes[5]}}</th>
                        <th>{{fnumber($wep[5])}}</th>
                        <th>30 April 2020</th>
                    </tr>
                    <tr>
                        <th>Tahap 6</th>
                        <th>{{$kodes[6]}}</th>
                        <th>{{fnumber($wep[6])}}</th>
                        <th>31 Mei 2022</th>
                    </tr>
                    @endif
                    <tr>
                        <th>Kanal Pembayaran</th>
                        <td>{{$mbayarpajak->carabayar->parent->deskripsi}}</td>
                    </tr>
                    <tr>
                        <th>Nama Bank</th>
                        <td>{{$mbayarpajak->carabayar->deskripsi}}</td>
                    </tr>
                    <tr>
                        <th style="color: red;" colspan="2">Pembayaran Kode Bayar tahap pertama yang melewati tanggal 31 Desember 2021 maka keringanan 10% akan dibatalkan</th>
                    </tr>
                    <tr>
                        <th style="color: red;" colspan="2">Pembayaran Kode Bayar yang melewati tanggal jatuh tempo dikenakan sanksi administrasi 2% per bulan</th>
                    </tr>
                    <tr>
                        <th style="color: red;" colspan="2">Surat ini sebagai persetujuan permohonan pelunasan bertahap dan dimohon dibayar sebelum jatuh tempo</th>
                    </tr>
                </table>
            </td>
            
        </tr>
        <tr>
            <td colspan="2" style="text-align: right;">
                Tanggal Buat Kode Bayar : {{$mpelunasan->tgl_permohonan}}
                <h3>Total : Rp. {{fnumber($mpelunasan->jumlah_nilai_pajak)}}</h3>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <br>
                <hr>
                <h4>Cara Pembayaran</h4>
                @foreach($mbayarpajak->carabayar->petunjukbayar as $petunjuk)
                {!!$petunjuk->nomor!!}. {!!$petunjuk->deskripsi!!}<br>
                @endforeach
            </td>
        </tr>
        
    </table>
</body>
