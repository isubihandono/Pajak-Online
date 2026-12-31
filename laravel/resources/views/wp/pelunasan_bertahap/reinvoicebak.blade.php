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
        <small>Kode Bayar Tahapan Pelunasan</small>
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
                        <th width="145">Nomor Objek Pajak Daerah</th>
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
            <td>
                <br>
                <table class="table">
                    <tr>
                        <th width="140">Kode Bayar Pelunasan 1</th>
                        <th>{{$kodes[1]}}</th>
                        <th width="140">Pelunasan 1</th>
                        <th>{{fnumber($wep[1])}}</th>
                    </tr>
                    <tr>
                        <th width="140">Kode Bayar Pelunasan 2</th>
                        <th>{{$kodes[2]}}</th>
                        <th width="140">Pelunasan 2</th>
                        <th>{{fnumber($wep[2])}}</th>
                    </tr>
                    <tr>
                        <th width="140">Kode Bayar Pelunasan 3</th>
                        <th>{{$kodes[3]}}</th>
                        <th width="140">Pelunasan 3</th>
                        <th>{{fnumber($wep[3])}}</th>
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
            
        </tr>
        <tr>
            <td colspan="2" style="text-align: right;">
                Tanggal Buat Kode Bayar : {{$mbayarpajak->tglpermohonan}}
                <h3>Total:</h3>
                <h3>Rp. {{fnumber($dataWp->pbb_yg_harus_dibayar_sppt)}}</h3>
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
        <tr>
            <td colspan="2" align="center">
                <br>
                <hr>
                <a href="{{url('wp/pelunasan/cetak_invoice/')}}/{{$nop}}" class="btn btn-info" role="button">Cetak Kode Bayar</a>
                <a href="{{url('wp/pelunasan_bertahap')}}" class="btn btn-info" role="button">Kembali</a>
            </td>
        </tr>
    </table>
</body>