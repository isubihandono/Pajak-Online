<style>
    body {
        font-family: 'DejaVuSans';
    }

    p {
        font-size: 12px;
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
        /* border:1; */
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
        /* border:1; */
    }
</style>
<head>
    <meta charset="UTF-8">
    
  </head>
<body>
    <table class="noborder">
        <tr>
            <th style="width : 50px;" class="t-left f-normal">Nomor</th>
            <td style="width: 2%;">:</td>
            <td>{{$no_pelayanan}} </td><td class="t-right">Jakarta, {{$tgl_permohonan}} </td>
        </tr>
        <tr>
            <th class="t-left f-normal">Sifat</th>
            <td>:</td>
            <td> Penting</td><td class="t-center"></td>
        </tr>
        <?php

            $kotas = substr(strstr($kantor, "Jakarta"), 0);
            $upppd = str_replace($kotas, '', $kantor);
        ?>
        <tr>
            <th class="t-left f-normal" style="vertical-align: top;">Lampiran<br>Hal</th>
            <td style="vertical-align: top;">:<br>:</td>
            <td style="vertical-align: top; width:45%;"> 1 Berkas<br>
                 Permohonan Pengurangan<br>{{$alasan}}</td><td class="t-right"><p>Kepada: Yth. Kepala  {{$upppd}}<br>{{$kotas}} <br> di Jakarta</p></td>
        </tr>
    </table>
    <br><br>
    <p style="text-align: justify;"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        Berdasarkan {{$pergub}}, bersama ini kami mengajukan permohonan pengurangan PBB-P2 wajib pajak oleh pribadi, 
        sebagai berikut : 
    </p>
    <p>Yang bertanda tangan di bawah ini</p>
    <table class="noborder">
        <tr>
            <th class="t-left f-normal" width="250">1. Nama Wajib Pajak</th>
            <td>: {{$nama_wp}}  </td>
        </tr>
        <tr>
            <th class="t-left f-normal">2. Alamat</th>
            <td>: {{$alamat_wp}}
            </td>
        </tr>
        <tr>
            <th class="t-left f-normal">3. Kelurahan</th>
            <td>: {{$kelurahan}} </td>
        </tr>
        <tr>
            <th class="t-left f-normal">4. kecamatan</th>
            <td>: {{$kecamatan}} </td>
        </tr>
        <tr>
            <th class="t-left f-normal">5. Kabupaten/Kota</th>
            <td>: {{$kota}} </td>
        </tr>
        <tr>
            <th class="t-left f-normal">6. Nomor Telepon</th>
            <td>: {{$no_hp}} </td>
        </tr>
        <tr>
            <th class="t-left f-normal">7. Objek Pajak</th>   
            <td> </td>
        </tr>
        <tr>
            <th class="t-left f-normal">&nbsp;&nbsp;&nbsp;a. Nomor Objek Pajak</th>
            <td>: {{$nop_pbb}} </td>
        </tr>
        <tr>
            <th class="t-left f-normal">&nbsp;&nbsp;&nbsp;b. Alamat Objek PBB-P2</th>
            <td>: {{$alamat_op}} </td>
        </tr>
        <tr>
            <th class="t-left f-normal">&nbsp;&nbsp;&nbsp;c. Tahun PBB-P2 Terutang</th>
            <td>: {{$tahun_pajak}} </td>
        </tr>
        <tr>
            <th class="t-left f-normal">&nbsp;&nbsp;&nbsp;d. Presentase Permohonan</th>
            <td>: {{$presentase}}%</td>
        </tr>
    </table>
    <p>Dengan alasan sebagai berikut:<br>
        &nbsp;&nbsp;&nbsp;<i><b>{{$alasan}}<br>
    </i></b></p>
    <p> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        Demikian disampaikan untuk dapat dipertimbangkan, atas perhatiannya diucapkan terima kasih.
    </p>
        <br><br><br><br>
    <table class="noborder">
        <tr>
            <td style="text-align:center">
                
            </td>
            <td width="10"></td>
            <td style="text-align:center">
                &nbsp; Jakarta,{{$tgl_permohonan}}<br>
                Wajib Pajak/Penanggung Pajak,
                <br>
                <div>
                    <div style="display: none;">
                        {{$link=url("wp/pelayanan/download_permohonan_pbb/$filename/$pelayanan->m_permohonan_id")}}
                    </div>
                    <img src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(100)->generate($link)) !!} "></div>
                {{$nama_wp}}
            </td>
        </tr>
       
    </table>
    <div style="position:absolute; bottom:30px; left:0; margin-top: 80px;">
        <h4 style="margin-bottom: 10px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Ketentuan:</h4>
        <ul style="list-style-type: square; font-size: 10px;">
            <li style="margin-bottom: 5px;">Surat Permohonan ini diajukan dan telah disetujui oleh Wajib Pajak/Penanggung Pajak selaku Pemohon melalui aplikasi Pajak Online.</li>
            <li style="margin-bottom: 5px;">Pemohon bertanggung jawab penuh atas surat permohonan yang diajukan melalui aplikasi Pajak Online dan dibentuk dalam dokumen elektronik dengan kode unik QR</li>
        </ul>
    </div>

</body>

{{-- <script src="{{ asset('template/adminbsb') }}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
    <!-- Select Plugin Js -->
    <script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
    <!-- Validation Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-validation/jquery.validate.js"></script>
    <script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
    <!-- Moment Plugin JS -->
    <script src="{{ asset('template/adminbsb') }}/plugins/momentjs/moment.js"></script> --}}
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
    {{-- <script src="https://cdn.jsdelivr.net/jsbarcode/3.6.0/jsbarcode.min.js"></script>
    <script>
        // Ambil nomor Pelayanan
        const nomorPelayanan = '{{$no_pelayanan}}';
    
        // Tampilkan barcode menggunakan nomor Pelayanan
        JsBarcode("#barcode", nomorPelayanan, {
            format: "pharmacode",
            lineColor: "#0aa",
            width: 4,
            height: 40,
            displayValue: false
        });
    </script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jsbarcode/3.11.5/JsBarcode.all.min.js"></script>

    <script>
        const nomorPelayanan = '{{$no_pelayanan}}';
      function initBarcode() {
        // kode untuk menginisialisasi barcode
        JsBarcode("#barcode", nomorPelayanan, {
          format: "pharmacode",
          lineColor: "#0aa",
          width: 4,
          height: 40,
          displayValue: false
        });
      }
    </script>
    