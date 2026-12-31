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

    .f-bold {
        font-weight: bold;
    }

    .t-left {
        text-align: left;
    }

    .t-right {
        text-align: right;
    }

    .t-center {
        text-align: center;
    }

    @page {
        header: page-header;
        footer: page-footer;
        sheet-size: 200mm 330mm;
        margin-top: 1cm;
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

<body>
    <htmlpageheader name="page-header">
        <table class="noborder">
            <tr>
                <td> <img class="img-letter" src="{{ public_path('images/jakarta.png') }}" style="width: 70px;" class="img-responsive"> </td>
                <td class="t-center">
                    <h3>PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>
                        BADAN PENDAPATAN DAERAH</h3>
                    JALAN ABDUL MUIS NO. 66 Telp. 3865580 - 85 Fax. 3865580 JAKARTA 10110
                </td>
            </tr>
        </table>
        <hr style="height: 3px; color: #000;">
    </htmlpageheader>

    <h4 class="t-center" style="padding-top: 110px;">FORMULIR LAPOR JUAL KENDARAAN BERMOTOR</h4>
    <h5 class="t-center" style="padding-top: -10px;"> PAJAK KENDARAAN BERMOTOR </h5>


    <table class="noborder">
        <tr>
            <th style="text-decoration: underline;" class="t-left">I. Data Wajib Pajak :</th>
        </tr>
        <br><br>
        <tr>
            <th class="t-left f-normal" width="250">1. Nama Wajib Pajak</th>
            <td>: {{$dataDetail->nama_pelapor}} </td>
        </tr>
        <tr>
            <th class="t-left f-normal">3. Alamat Wajib Pajak</th>
            <td>: {{$dataDetail->alamat_pelapor}} <br> &nbsp; RT {{$dataDetail->rt_pelapor}} RW {{$dataDetail->rw_pelapor}}
            </td>
        </tr>
        <tr>
            <th class="t-left f-normal">4. Kelurahan</th>
            <td>: {{$dataDetail->kel_pelapor}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">5. Kecamatan</th>
            <td>: {{$dataDetail->kec_pelapor}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">6. Kota/Kab. Adm</th>
            <td>: {{$dataDetail->dati2_pelapor}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">7. Provinsi</th>
            <td>: {{$dataDetail->prov_pelapor}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">3. NIK/NPWP Wajib Pajak</th>
            <td>: {{$dataDetail->niknpwp_pelapor}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">4. Nomor Kendaraan</th>
            <td>: {{$dataDetail->nopol}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">5. Merek</th>
            <td>: {{$dataDetail->merekkbm}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">6. Tipe</th>
            <td>: {{$dataDetail->typekbm}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">7. Tahun Pembuatan</th>
            <td>: {{$dataDetail->thnbuatkbm}}</td>
        </tr>
    </table>

    <br>

    <table class="noborder">
        <tr>
            <th style="text-decoration: underline;" class="t-left">II. Data Pembeli :</th>
        </tr>
        <br><br>
        <tr>
            <th class="t-left f-normal" width="250">1. NIK/NPWP Pembeli</th>
            <td>: {{$dataDetail->niknpwp_pembeli}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal" width="250">2. Nama Pembeli</th>
            <td>: {{$dataDetail->nama_pembeli}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">3. Alamat Pembeli</th>
            <td>: {{$dataDetail->alamat_pembeli}} <br> &nbsp; RT {{$dataDetail->rt_pembeli}} RW {{$dataDetail->rw_pembeli}}
            </td>
        </tr>
        <tr>
            <th class="t-left f-normal">4. Kelurahan Pembeli</th>
            <td>: {{$dataDetail->kel_pembeli}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">5. Kecamatan Pembeli</th>
            <td>: {{$dataDetail->kec_pembeli}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">6. Kota/Kab. Adm Pembeli</th>
            <td>: {{$dataDetail->dati2_pembeli}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">7. Provinsi Pembeli</th>
            <td>: {{$dataDetail->prov_pembeli}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">8. Nomor Ponsel Pembeli</th>
            <td>: {{$dataDetail->ponsel_pembeli}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">9. Tanggal Penyerahan</th>
            <td>: {{date('d-m-Y',strtotime($dataDetail->tgl_penyerahan))}}</td>
        </tr>
    </table>

    <br><br><br><br>

    <table class="noborder">
        <tr>
            <td style="text-align:center">
                
            </td>
            <td width="10"></td>
            <td style="text-align:center">
                &nbsp; Jakarta, {{date('d-m-Y',strtotime($dataDetail->tglkirimkode))}} <br>
                Wajib Pajak/Penanggung Pajak,
                <br><br><br><br>
                {{$dataDetail->nama_pelapor}} 
            </td>
        </tr>
       
    </table>

</body>