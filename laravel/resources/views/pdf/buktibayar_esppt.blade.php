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
        <small>Tagihan Pembayaran [{{$data->kode}} - {{$data->kodebayar}}]</small>
    </htmlpagefooter>
    <table>
        <tr>
            <td width="50%">
                <h4>Data Wajib Pajak</h4><br>
                <strong>{{$dataWp->nama}}</strong><br>
                {{ $dataWp->alamat }} RT. {{ $dataWp->rt }} RW. {{ $dataWp->rw }} <br>
                KELURAHAN {{ strtoupper($dataWp->kelurahan) }} <br>
                KECAMATAN {{ strtoupper($dataWp->kecamatan) }}
            </td>
            <td>
                <h4>Data Objek Pajak</h4><br>
                <table class="table">
                    <tr>
                        <th width="145">Nomor Objek Pajak Daerah</th>
                        <th>{{$data->nopd}}</th>
                    </tr>
                    <tr>
                        <th width="145">Masa Pajak</th>
                        <th>{{ $bulan }}</th>
                    </tr>
                    <tr>
                        <th width="145">Tahun Pajak</th>
                        <th>{{$data->thnpajak}}</th>
                    </tr>
                    <tr>
                        <th>Alamat Objek Pajak</th>
                        <td><b>{{$data->alamat_op}}</b></td>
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
                        <th>{{$data->kodebayar}}</th>
                    </tr>
                    <tr>
                        <th>Kanal Pembayaran</th>
                        <td>{{$data->carabayar->parent->deskripsi}}</td>
                    </tr>
                    <tr>
                        <th>Nama Bank</th>
                        <td>{{$data->carabayar->deskripsi}}</td>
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
                        <th>{{fnumber($data->pokok)}}</th>
                    </tr>
                    <tr>
                        <th>Nilai Bunga</th>
                        <th>{{fnumber($data->bunga)}}</th>
                    </tr>
                    <tr>
                        <th>Nilai Denda</th>
                        <th>{{fnumber($data->denda)}}</th>
                    </tr>
                    <tr>
                        <th>Nilai Sanksi</th>
                        <th>{{fnumber($data->sanksi)}}</th>
                    </tr>
                    
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: right;">
                Tanggal Buat Kode Bayar : {{$data->tglpermohonan}}
                <h3>Total:</h3>
                <h3>Rp. {{fnumber($data->nilai)}}</h3>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <br>
                <hr>
                <h4>Cara Pembayaran</h4>
                @foreach($data->carabayar->petunjukbayar as $petunjuk)
                {!!$petunjuk->nomor!!}. {!!$petunjuk->deskripsi!!}<br>
                @endforeach
            </td>
        </tr>
    </table>
</body>
