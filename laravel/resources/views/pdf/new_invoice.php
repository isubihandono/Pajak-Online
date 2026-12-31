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

    .p-left-10 {
        padding-left: 10px;
    }

    .f-normal {
        font-weight: normal;
    }

    .f-bold {
        font-weight: bold;
    }

    .t-left {
        text-align: left;
    }

    .t-right {
        text-align: right;
        padding-right: 10px;
    }

    .t-center {
        text-align: center;
    }

    @page {
        header: page-header;
        footer: page-footer;
        margin-top: 3.6cm;
        margin-bottom: 1cm;
        margin-left: 1cm;
        margin-right: 1cm;
    }

    table {
        width: 100%;
        max-width: 100%;
        border-collapse: collapse;
        padding: 10px;
    }

    table th, td {
        border: 0.5px solid black;
        font-size: 12px;
        padding: 2px;
    }

    table.noborder td {
        border: none !important;
        font-size: 12px;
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
        <small>Faktur Pembayaran </small>
    </htmlpagefooter>
    <table>
        <tr>
            <td width="50%">
                <h4>Data Wajib Pajak</h4><br>
                <strong></strong><br>
                 RT.  RW.  <br>
                KELURAHAN  <br>
                KECAMATAN 
            </td>
            <td>
                <h4>Data Objek Pajak</h4><br>
                <table class="table">
                    <tr>
                        <th width="145">Nomor Objek Pajak Daerah</th>
                        <th></th>
                    </tr>
                    <tr>
                        <th>Alamat Objek Pajak</th>
                        <td></td>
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
                        <th width="300">Kode Bayar Pelunasan Tahap 1</th>
                        <th></th>
                        <th width="300">Nilai Pembayaran 1 </th>
                        <th></th>
                        <th width="200">Tanggal Jatuh Tempo </th>
                        <th>31 Oktober 2020</th>
                    </tr>
                    <tr>
                        <th>Kode Bayar Pelunasan Tahap 2</th>
                        <th></th>
                        <th>Nilai Pembayaran 2</th>
                        <th></th>
                        <th>Tanggal Jatuh Tempo </th>
                        <th>30 Nopember 2020</th>
                    </tr>
                    <tr>
                        <th>Kode Bayar Pelunasan Tahap 3</th>
                        <th></th>
                        <th>Nilai Pembayaran 3</th>
                        <th></th>
                        <th>Tanggal Jatuh Tempo </th>
                        <th>15 Desember 2020</th>
                    </tr>
                    <tr>
                        <th>Kanal Pembayaran</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th>Nama Bank</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th>Nama Bank</th>
                        <td></td>
                    </tr>
                </table>
            </td>
            
        </tr>
        <tr>
            <td colspan="2" style="text-align: right;">
                Tanggal Buat Kode Bayar : 
                <h3>Total: Rp. </h3>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <br>
                <hr>
                <h4>Cara Pembayaran</h4>
                
            </td>
        </tr>
    </table>
</body>