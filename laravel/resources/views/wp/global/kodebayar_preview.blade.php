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
    .table tr td, .table tr th {
        padding: 10px;
        border-top: 1px solid #eee;
        border-bottom: 1px solid #eee;
    }
</style>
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
        <small>Faktur Pembayaran [{{$kodebayar->kode}} - {{$kodebayar->kodebayar}}]</small>
    </htmlpagefooter>
    <table>
        <tr>
            <td>
                <br>
                <table class="table">
                    <tr>
                        <th width="140">Kode Bayar</th>
                        <th>{{$kodebayar->kodebayar}}</th>
                    </tr>
                    <tr>
                        <th>Kanal Pembayaran</th>
                        <td>{{$kodebayar->carabayar->parent != null ? $kodebayar->carabayar->parent->deskripsi : ""}}</td>
                    </tr>
                    <tr>
                        <th>Nama Bank</th>
                        <td>{{$kodebayar->carabayar->deskripsi}}</td>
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
                        <th>{{fnumber($kodebayar->pokok)}}</th>
                    </tr>
                    <tr>
                        <th>Nilai Bunga</th>
                        <td>{{$kodebayar->bunga}}</td>
                    </tr>
                    <tr>
                        <th>Nilai Denda</th>
                        <td>{{$kodebayar->denda}}</td>
                    </tr>
                    <tr>
                        <th>Nilai Sanksi</th>
                        <td>{{$kodebayar->sanksi}}</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: right;">
                Tanggal Buat Kode Bayar : {{$kodebayar->tglpermohonan}}
                <h3>Total:</h3>
                <h3>Rp. {{fnumber($kodebayar->pokok)}}</h3>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <br><hr>
                <h4>Cara Pembayaran</h4>
                @foreach($kodebayar->carabayar->petunjukbayar as $petunjuk)
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
            </td>
        </tr>
    </table>
</body>
