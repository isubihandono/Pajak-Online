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
    <p style="text-align: center;  text-decoration: underline;"> <b>
        SURAT PERNYATAAN
    </b></p>
    <br>
    {{-- <p style="text-align: justify;"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        Berdasarkan {{$pergub}}, bersama ini kami mengajukan permohonan pengurangan PBB-P2 wajib pajak oleh pribadi, 
        sebagai berikut : 
    </p> --}}
    <p>Saya yang bertanda tangan di bawah ini :</p>
    <table class="noborder">
        <tr>
            <th class="t-left f-normal" width="250">Nama</th>
            <td>: {{$nama_wp}}  </td>
        </tr>
        <tr>
            <th class="t-left f-normal">Alamat Wajib Pajak</th>
            <td>: {{$alamat_wp}}
            </td>
        </tr>
        <tr>
            <th class="t-left f-normal">NOP</th>
            <td>: {{$nop_pbb}}</td>
        </tr>
        <tr>
            <th class="t-left f-normal">Alamat Objek Pajak</th>
            <td>: {{$alamat_op}} </td>
        </tr>
    </table>
    <br><br>
    <?php

    $kotas = substr(strstr($kantor, "Jakarta"), 0);
    $upppd = str_replace($kotas, '', $kantor);
?>
    <p style="text-align: justify; line-height: 2;">Dengan ini menyatakan bahwa saya tidak 
        keberatan atas keputusan pemberian pengurangan PBB-P2 
        Tahun {{$tahun_pajak}} yang diberikan oleh Suku Badań Pendapatan Daerah
        Kota Administrasi {{$kotas}}.<br>
        Demikian surat ini saya buat dengan sebenarnya. Atas perhatian dan kerjasamanya diucapkan terima kasih. 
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
                        {{$link=url("wp/pelayanan/download_pernyataan_pbb/$filename_pernyataan/$pelayanan->m_permohonan_id")}}
                    </div>
                    <img src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(100)->generate($link)) !!} "></div>
                {{$nama_wp}}
            </td>
        </tr>
       
    </table>
    

</body>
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
    