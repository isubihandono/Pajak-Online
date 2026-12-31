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

    <h4 class="t-center" style="padding-top: 110px;">FORMULIR SKP KENDARAAN BERMOTOR</h4>
    <h5 class="t-center" style="padding-top: -10px;"> PAJAK KENDARAAN BERMOTOR </h5>


    <table class="noborder">
        <tr>
            <th style="text-decoration: underline;" class="t-left">I. Data Wajib Pajak :</th>
        </tr>
        <br><br>
        <tr>
            <th class="t-left f-normal" width="250">1. Nama Wajib Pajak</th>
            <td>: {{$data->nama_wp}} </td>
        </tr>
        <tr>
            <th class="t-left f-normal">3. Alamat Wajib Pajak</th>
            <td>: {{$data->alamat_wp}} <br> &nbsp; RT {{$data->rt_wp}} RW {{$data->rw_wp}}
            </td>
        </tr>
        <tr>
            <th class="t-left f-normal">4. Kelurahan</th>
            <td>: {{$data->kelurahan_wp}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">5. Kecamatan</th>
            <td>: {{$data->kecamatan_wp}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">6. Kota/Kab. Adm</th>
            <td>: {{$data->kabkot_wp}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">7. Provinsi</th>
            <td>: {{$data->provinsi_wp}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">3. NIK/NPWP Wajib Pajak</th>
            <td>: {{$data->niknpwp_wp}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">4. Nomor Kendaraan</th>
            <td>: {{$data->nopol_wp}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">5. Masa Pajak</th>
            <td>: {{$data->masa_pajak_wp}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">6. Nomor Telepon Wajib Pajak</th>
            <td>: {{$data->no_telp_wp}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">7. Email Wajib Pajib</th>
            <td>: {{$data->email_wp}}</td>
        </tr>
    </table>

    <br>

    <table class="noborder">
        <tr>
            <th style="text-decoration: underline;" class="t-left">II. Data Kuasa :</th>
        </tr>
        <br><br>
        <tr>
            <th class="t-left f-normal" width="250">1. NIK/NPWP Kuasa</th>
            <td>: {{$data->niknpwp_kuasa}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal" width="250">2. Nama Kuasa</th>
            <td>: {{$data->nama_kuasa}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">3. Alamat Kuasa</th>
            <td>: {{$data->alamat_kuasa}} <br> &nbsp; RT {{$data->rt_kuasa}} RW {{$data->rw_kuasa}}
            </td>
        </tr>
        <tr>
            <th class="t-left f-normal">4. Kelurahan Kuasa</th>
            <td>: {{$data->kelurahan_kuasa}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">5. Kecamatan Kuasa</th>
            <td>: {{$data->kecamatan_kuasa}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">6. Kota/Kab. Adm Kuasa</th>
            <td>: {{$data->kabkota_kuasa}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">7. Provinsi Kuasa</th>
            <td>: {{$data->provinsi_kuasa}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">8. Nomor Ponsel Kuasa</th>
            <td>: {{$data->no_telp_kuasa}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">9. Email Kuasa</th>
            <td>: {{$data->email_kuasa}}</td>
        </tr>
    </table>

    <br><br><br><br>

    <table class="noborder">
        <tr>
            <td style="text-align:center">
                
            </td>
            <td width="10"></td>
            <td style="text-align:center">
                &nbsp; Jakarta, {{date('d-m-Y',strtotime($data->tglpermohonan))}} <br>
                Wajib Pajak/Penanggung Pajak,
                <br><br><br><br>
                {{$data->nama_wp}} 
            </td>
        </tr>
       
    </table>

</body>