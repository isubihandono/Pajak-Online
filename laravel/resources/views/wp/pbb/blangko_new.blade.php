<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <?php
    $year = date('Y');
    // $blangko = "/blanxkon_" .$year. ".png";
    $blangko = "/blanko_2022.jpg";
    $blangkoPaperSize = [210, 215]; // [width, height]

    // Width percentage / persentase lebar blangko
    function wp($percentage){
      $blangkoPaperSize = [210, 215]; // [width, height]
      echo (($percentage / 100) * $blangkoPaperSize[0]) . 'mm';
    }

    // Height percentage / persentase tinggi blangko
    function hp($percentage){
      $blangkoPaperSize = [210, 215]; // [width, height]
      echo (($percentage / 100) * $blangkoPaperSize[1]) . 'mm';
    }
  ?>
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
  <title>Elektronik SPPT PBB - {{$data->nop}}</title>

  <style type="text/css">
    /* @font-face {
      font-family: FXMatrix105MonoComprRegular;
      src: url({{asset('font/FXMatrix105MonoComprRegular.otf')}});
    } */

    body {
      font-family: sans-serif;
      font-weight: normal;
    }

    ul {
      list-style: none;
    }

    @page {
      margin: 0;
    }

    @page blanko {
      margin: 0;
      sheet-size: 210mm 215mm;
    }

    @page perhatian {
      sheet-size: 210mm 230mm;
    }

    @page daftar_tunggakan {
      sheet-size: 210mm 330mm;
    }

    @page promo_qris {
      sheet-size: 210mm 330mm;
    }

    @page qris {
      sheet-size: 210mm 210mm;
    }

    .blanko-body {
      width: <?=$blangkoPaperSize[0]?>mm;
      height: <?=$blangkoPaperSize[1]?>mm;
      z-index: 99;
      page: blanko;
    }

    .blanko-image {
      position: absolute;
      bottom: 0;
      right: 0;
      z-index: 2;
      background-color: red;
      page: blanko;
    }

    .blanko-year {
      position: absolute;
      bottom: <?php hp(84.47) ?>;
      right: <?php wp(7) ?>;
      text-align: right;
      font-family: sans-serif;
      font-weight: bold;
      font-size: 18px;
      color: rgb(42, 43, 43);
      z-index: 6;
    }

    .blanko-qr {
      position: absolute;
      right: <?php wp(37.3) ?>;
      bottom: <?php hp(3.7) ?>;
      z-index: 6;
    }

    .tte {
      position: absolute;
      right: <?php wp(4) ?>;
      bottom: <?php hp(3.5) ?>;
      height: <?php hp(12.9) ?>;
      width: <?php hp(12.9) ?>;
      /* background: red; */
      z-index: 6;
    }

    .blanko-table {
      margin: 0mm <?php wp(5.2) ?> 0mm <?php wp(3.3) ?>;
      font-size: 13px;
      font-family: 'fxmatrix', sans-serif;
      font: 'fxmatrix', sans-serif;
      font-weight: normal;
      color: #4e2d5f !important;
      opacity: 0.1 !important;
      padding-right: 0 !important;
    }

    .table-perhatian {
      margin: 30px;
      padding: 20px;
      border: 1px solid #000000;
      border-radius: 30px;
    }
    .perhatian-disclaimer {
      margin: 30px;
      padding: 20px;
      color: #FFFFFF;
      font-size: 17px;
      font-weight: bold;
      text-align: center;
      border-radius: 30px;
      border: 2px solid #ff8585;
      background: #ff4646;
    }

    .pengurangan-label {
      position: absolute;
      left: <?php wp(5.1) ?>;
      bottom: <?php hp(41.2) ?>;
      font-size: 12px;
      z-index: 6;
    }

    .pengurangan-value {
      position: absolute;
      right: <?php wp(5.7) ?>;
      bottom: <?php hp(41.2) ?>;
      font-size: 13px;
      font-family: 'fxmatrix', sans-serif;
      font: 'fxmatrix', sans-serif;
      font-weight: normal;
      color: #4e2d5f !important;
      z-index: 2;
    }

    .table-uraian {
      padding: 10mm;
    }

    .table-uraian table tr td,
    .table-uraian table tr th {
      padding: 6px 0;
    }

    .green {
      font-weight: 500;
      color: #28a745;
    }

    .red {
      font-weight: 500;
      color: #dc3545;
    }

    .qris-image {
      /* position: absolute; */
      left:20;
      right: 0;
      top: 20;
      bottom: 0;
      /* left:15;
      right: 20;
      top: 500;
      bottom: 100; */
      background-image: url({{ public_path('images/informasi_sppt_qris.jpeg') }});
      background-size: contain;
      background-position: bottom center;
      z-index: 1;
    }

    .qris-qr-image {
      position: absolute;
      /* top: <?php hp(24.8) ?>;
      right: <?php wp(2.9) ?>;
      width: <?php wp(28.4) ?>; */
      /* top: <?php hp(105) ?>;*/
      margin-top: -270px;
      margin-left:<?php wp(65) ?> !important;
      /* right: <?php wp(18) ?> !important; */
      width: <?php wp(17.4) ?>;
      z-index: 2;
    }



    .table-body tr td,
    .table-body tr th {
      border: 0px solid black;
      border-collapse: collapse;
    }

    .table-body .special {
      height: 150px;
    }

    .font {
      font-size: 12px;
      left: 8%
    }
  </style>
</head>

<body>
  <pagebreak ... page-selector="blanko" ... />

  <div class="blanko-image">
    <img src="{{ public_path('images/') }}<?=$blangko ?>" style="height: 100%; width: 100%; margin: 0">
  </div>

  <div class="blanko-year">
    {{ $data->thn_pajak_sppt }}
  </div>

  <div class="tte">
    <div class="tte">
      <!-- SPACE UNTUK TTE  -->
    </div>
  </div>

  <!-- <div class="blanko-qr">
    <img style="height: 27mm; margin: 0 auto" src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(1080)->generate($QRLinkDownloadInformation)) !!} ">
  </div> -->

  <div class="pengurangan-label">
    Pembebasan / Pengurangan / Pembetulan Pengenaan
  </div>
  <div class="pengurangan-value">
    {{ fnumber($data->faktor_pengurang_sppt) }}
  </div>


  <div class="blanko-body">
    <table width="100%" class="blanko-table">
      <tbody>
        <tr>
          <td height="<?php hp(7.1) ?>"></td>
        </tr>
        <tr>
          <td colspan="2" align="left">
            {{ str_replace("UNIT PELAYANAN PEMUNGUTAN PAJAK DAERAH", "UPPPD", $data->unit)}}
          </td>
        </tr>
        <tr>
          <td valign="bottom" style="height: <?php hp(7.8) ?>; padding-left: <?php wp(6) ?>">
            {{ $data->nop }}
          </td>
          <td align="right" style="padding-top: <?php hp(1.4) ?>; padding-right: <?php wp(4) ?>">
            <!-- {{ $data->thn_pajak_sppt }} -->
            &nbsp;
          </td>
        </tr>
        <tr>
          <td valign="top" width="51%" style="padding-left: <?php wp(3) ?>; padding-right: <?php wp(3) ?>; padding-top: <?php hp(2.4) ?>">
            {{ str_replace(" BLOK/KAV/NO/OP:", "", $data->jalan_op) }}<br>
            {{ $data->nama_kel }}<br>
            {{ $data->nama_kec }}<br>
            {{ $data->nama_dati2 }}
          </td>
          <td valign="top" width="49%" style="padding-left: <?php wp(3) ?>; padding-top: <?php hp(2.4) ?>">
            {{ $data->nm_wp_sppt }}<br>
            {{ $data->jln_wp_sppt." ".$data->blok_kav_no_wp_sppt }}<br>
            RT: {{ $data->rt_wp_sppt }} RW: {{ $data->rw_wp_sppt }}<br>
            {{ $data->kelurahan_wp_sppt }}<br>
            {{ $data->kota_wp_sppt." ".$data->kd_pos_wp_sppt }}</td>
          </td>
        </tr>
      </tbody>
    </table>

    <div style="height: <?php hp(5.2) ?>"></div>

    <table width="100%" class="blanko-table">
      <tbody>
        <tr>
          <td style="padding-left: <?php wp(3) ?>;">
            BUMI
          </td>
          <td align="right">
            {{ $data->total_luas_bumi }}
          </td>
          <td width="8.5%" align="right">
            {{ $data->kelas_bumi }}
          </td>
          <td width="27%" align="right">
            {{ fnumber($data->njop_bumi_m2) }}
          </td>
          <td width="29%" align="right">
            {{ fnumber($data->njop_bumi_total) }}
          </td>
        </tr>

        <tr>
          <td style="padding-left: <?php wp(3) ?>;">
            BANGUNAN
          </td>
          <td align="right">
            {{ $data->total_luas_bang }}
          </td>
          <td width="8.5%" align="right">
            {{ $data->kelas_bang }}
          </td>
          <td width="27%" align="right">
            {{ fnumber($data->njop_bang_m2) }}
          </td>
          <td width="29%" align="right">
            {{ fnumber($data->njop_bang_total) }}
          </td>
        </tr>

        @if($data->total_luas_bumi_bersama!=null)
        <tr>
          <td style="padding-left: <?php wp(3) ?>;">
            BUMI BERSAMA
          </td>
          <td align="right">
            {{ $data->total_luas_bumi_bersama }}
          </td>
          <td width="8.5%" align="right">
            {{ $data->kelas_bumi_bersama }}
          </td>
          <td width="27%" align="right">
            {{ fnumber($data->njop_bumi_bersama_m2) }}
          </td>
          <td width="29%" align="right">
            {{ fnumber($data->njop_bumi_bersama_total) }}
          </td>
        </tr>

        <tr>
          <td style="padding-left: <?php wp(3) ?>;">
            BANGUNAN BERSAMA
          </td>
          <td align="right">
            {{ $data->total_luas_bang_bersama }}
          </td>
          <td width="8.5%" align="right">
            {{ $data->kelas_bang_bersama }}
          </td>
          <td width="27%" align="right">
            {{ fnumber($data->njop_bang_bersama_m2) }}
          </td>
          <td width="29%" align="right">
            {{ fnumber($data->njop_bang_bersama_total) }}
          </td>
        </tr>
        @else
        <tr>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td>&nbsp;</td>
        </tr>
        @endif
      </tbody>
    </table>

    <table width="100%" class="blanko-table">
      <tbody>
        <tr>
          <td width="38%">
            &nbsp;
          </td>
          <td>
            &nbsp;
          </td>
          <td>
            &nbsp;
          </td>
          <td width="29%" align="right">
            {{ fnumber($data->njop_sppt) }}
          </td>
        </tr>

        <tr>
          <td width="38%">
            &nbsp;
          </td>
          <td>
            &nbsp;
          </td>
          <td>
            &nbsp;
          </td>
          <td width="29%" align="right">
            {{ fnumber($data->njoptkp_sppt) }}
          </td>
        </tr>

        <tr>
          <td width="38%" style="height: <?php hp(3.7) ?>">
            &nbsp;
          </td>
          <td>
            &nbsp;
          </td>
          <td>
            &nbsp;
          </td>
          <td width="29%" align="right" valign="top">
            {{ fnumber($data->njop_sppt-$data->njoptkp_sppt) }}
          </td>
        </tr>

        <tr>
          <td width="38%">
            &nbsp;
          </td>
          <td colspan="2">
            0{{ $data->tarif }}% x {{ fnumber($data->njop_sppt-$data->njoptkp_sppt) }}
          </td>
          <td width="21%" align="right">
            {{ fnumber($data->pbb_terhutang_sppt) }}
          </td>
        </tr>
      </tbody>
    </table>

    <div style="height: <?php hp(2) ?>"></div>

    <table width="100%" class="blanko-table">
      <tr>
        <td align="right">
          {{ fnumber($data->pbb_yg_harus_dibayar_sppt) }}
        </td>
      </tr>
      <tr>
        <td style="padding-left: <?php wp(1.4) ?>; height: <?php hp(4) ?>; padding-top:0;padding-bottom:0; margin-bottom:0;margin-top:0; vertical-align:top">
          {{ strtoupper($data->terbilang) }}
        </td>
      </tr>
    </table>

    <table width="100%" class="blanko-table">
      <tbody>
        <tr>
          <td width="50%" align="right">
            {{ $data->tgl_jatuh_tempo_sppt_formatted }}
          </td>
          <td width="50%" align="center">
            {{ $data->nama_dati2 }}, {{ $data->tgl_terbit_sppt_formatted }}
          </td>
        </tr>
        <tr>
          <td width="50%" style="height: <?php hp(1.4) ?>"></td>
          <td width="50%" align="center">
            {{ strtoupper($data->jabatan) }}
          </td>
        </tr>
        <tr>
          <td width="50%" rowspan="5" align="left" valign="top" style="padding-top: <?php hp(0.5) ?>; padding-left: <?php wp(1.8) ?>; font-size: 11px;">
            {{ str_replace(",", ", ", $data->nm_tp) }}
          </td>
          <td width="50%" align="center">
            {{ str_replace("UNIT PELAYANAN PEMUNGUTAN PAJAK DAERAH", "UPPPD", $data->unit)}}
          </td>
        </tr>
        <tr>
          <td width="50%" align="center">
            &nbsp;
          </td>
        </tr>
        <tr>
          <td width="50%" align="center">
            {{ strtoupper($data->nama_kepala) }}
          </td>
        </tr>
        <tr>
          <td width="50%" align="center">
            NIP. {{ $data->nip_kepala }}
          </td>
        </tr>
      </tbody>
    </table>

    <div style="height: <?php hp(4.4) ?>"></div>

    <!-- <table width="65%" class="blanko-table">
      <tbody>
        <tr>
          <td rowspan="5" width="32%">
            &nbsp;
          </td>
          <td colspan="3">
            {{ $data->nm_wp_sppt }}
          </td>
        </tr>
        <tr>
          <td width="15%">
            &nbsp;
          </td>
          <td colspan="2">
            {{ $data->nama_kec }}
          </td>
        </tr>
        <tr>
          <td width="15%">
            &nbsp;
          </td>
          <td colspan="2">
            {{ $data->nama_kel }}
          </td>
        </tr>
        <tr>
          <td colspan="3">
            {{ $data->nop }}
          </td>
        </tr>
        <tr>
          <td colspan="2">
            {{ $data->thn_pajak_sppt }} / {{ fnumber($data->pbb_yg_harus_dibayar_sppt) }}
          </td>
          <td align="right">
            &nbsp;
          </td>
        </tr>
      </tbody>
    </table> -->
  </div>

  <!-- BR untuk ganti ke halaman ke 2 -->
  <pagebreak ... page-selector="perhatian" ... />

  <div>
    <div style="height: 10px"></div>

    <div class="table-perhatian">
      <h2 align="center">P E R H A T I A N</h2>
      <table>
        <tbody>
          <tr>
            <td valign="top" width="20px">1.</td>
            <td colspan="2">NOP adalah Nomor Objek Pajak (NOP) dalam administrasi PBB</td>
          </tr>
          <tr>
            <td valign="top">2.</td>
            <td colspan="2">Pajak yang terutang berdasarkan SPPT harus dilunasi selambat-lambatnya 6 (enam) bulan sejak diterimanya SPPT oleh Wajib Pajak</td>
          </tr>
          <tr>
            <td valign="top">3.</td>
            <td colspan="2">Pembayaran dilakukan di tempat-tempat pembayaran dan dengan mekanisme yang telah ditentukan</td>
          </tr>
          <tr>
            <td valign="top">4.</td>
            <td colspan="2">Pajak yang terutang yang tidak dibayar pada tanggal jatuh tempo, dikenakan sanksi sebagai berikut:</td>
          </tr>
          <tr>
            <td></td>
            <td valign="top" width="20px">a.</td>
            <td>Denda administrasi 2% sebulan dari jumlah pajak yang terutang yang tidak dibayar maksimum 24 bulan sebesar 48%, atau</td>
          </tr>
          <tr>
            <td></td>
            <td valign="top">b.</td>
            <td>Ditagih dengan surat paksa yang diikuti dengan penyitaan dan pelelangan atas kekayaan Wajib Pajak</td>
          </tr>
          <tr>
            <td valign="top">5.</td>
            <td colspan="2">Apabila dalam SPPT ini ada hal-hal yang meragukan, Wajib Pajak dapat menghubungi UPPPD Setempat atau melalui call center badan pendapatan daerah 1500177. Untuk mengetahui validitas esppt ini dapat dilakukan dengan cara memindai barcode tanda tangan elektronik.</td>
          </tr>
          <tr>
            <td valign="top">6.</td>
            <td colspan="2">Keberatan harus diajukan dalam jangka waktu 3 (tiga) bulan sejak tanggal diterimanya SPPT</td>
          </tr>
          <tr>
            <td valign="top">7.</td>
            <td colspan="2">Permohonan pengurangan pajak yang disebabkan karena kondisi tertentu lainnya, yang ada hubungannya dengan Wajib Pajak dan atau karena sebab-sebab tertentu lainnya, harus diajukan selambat-lambatnya 3 (tiga) bulan sejak diterimanya SPPT</td>
          </tr>
          <tr>
            <td valign="top">8.</td>
            <td colspan="2">Pengajuan keberatan, banding dan pengurangan, tidak menunda kewajiban membayar pajak</td>
          </tr>
          <tr>
            <td valign="top">9.</td>
            <td colspan="2">Batas waktu tersebut pada butir 6 dan 7 dapat diperpanjang, jika Wajib Pajak dapat membuktikan bahwa hal tersebut di luar kemampuannya</td>
          </tr>
          <tr>
            <td valign="top">10.</td>
            <td colspan="2">Apabila ada perubahan data objek dan/atau subjek pajak, baik seluruhnya atau sebagian, Wajib Pajak harus melaporkan perubahan tersebut melalui pajak online atau dapat langsung ke UPPPD setempat untuk dilakukan pemutakhiran data.</td>
          </tr>
          <tr>
            <td valign="top">11.</td>
            <td colspan="2">Tarif PBB:</td>
          </tr>
          <tr>
            <td></td>
            <td valign="top">a.</td>
            <td>0,01% untuk NJOP < Rp200.000.000</td>
          </tr>
          <tr>
            <td></td>
            <td valign="top">b.</td>
            <td>0,1% &nbsp; untuk NJOP Rp200.000.000 s.d. < Rp2.000.000.000</td>
          </tr>
          <tr>
            <td></td>
            <td valign="top">c.</td>
            <td>0,2% &nbsp; untuk NJOP Rp2.000.000.000 s.d. < Rp10.000.000.000</td>
          </tr>
          <tr>
            <td></td>
            <td valign="top">d.</td>
            <td>0,3% &nbsp; untuk NJOP &ge; Rp10.000.000.000</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="perhatian-disclaimer">
      SEGALA BENTUK PELAYANAN PAJAK DAERAH TIDAK DIPUNGUT BIAYA
    </div>
  </div>
  <pagebreak ... page-selector="promo_qris" ... />
  <div style="height: <?php hp(50) ?>">
    <table width="100%" border="0">
        <tr>
            <td align="center"><img src="{{public_path('images/img_blanko_esppt_peraturan.jpg')}}"></td>
        </tr>
    </table>
  </div>
  <div style="height: <?php hp(50) ?>;border-top:1px solid black;" >
    @if($data->isShowPage4)
    <div class="qris-image">
        <div style="width: 130mm; height: 122mm;"></div>

      </div>

      <div class="qris-qr-image">
        @if($data->isJatuhTempo == false && isset($data->tgl_jatuh_tempo_sppt) && isset($qrisResponse) && $qrisResponse[39] == "00")
        <img src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(1080)->generate(explode(';',$qrisResponse['61'])[1])) !!} ">
        @else
        <img src="{{public_path('images/qris/QRIS_not_available.png')}}">
        @endif
      </div>
      @endif
  </div>

  <!-- BR untuk ganti ke halaman ke 3 -->
  <pagebreak ... page-selector="daftar_tunggakan" ... />

  <div class="table-uraian">
    <h3 style="text-align: center; margin: 0;">PEMERINTAH PROVINSI DKI JAKARTA</h3>
    <h1 style="text-align: center; margin: 0;">BADAN PENDAPATAN DAERAH</h1>

    <div style="height: 4mm"></div>

    {{-- <div style="text-align: center; margin: 0;">Data Ketetapan dan Pembayaran PBB-P2 {!! isset($tanggalCetak) ? 'Per Tanggal '.$tanggalCetak : "" !!}.</div> --}}
    <div style="text-align: center; margin: 0;">Data Tunggakan PBB-P2 {!! isset($tanggalCetak) ? 'Per Tanggal '.$tanggalCetak : "" !!}.</div>

    <div style="height: 6mm"></div>

    <table border="0" width="100%" style="border-spacing: 0px; border-style: outset; border-collapse: collapse;">
      <thead>
        <tr>
          <th><center>NOP</center></th>
          <th><center>Tahun SPPT</center></th>
          <th><center>Nilai PBB-P2</center></th>
          {{-- <th><center>Tanggal Pembayaran</center></th> --}}
          <th><center>Status Pembayaran</center></th>
        </tr>
      </thead>

      <!-- <div style="height: 2mm"></div> -->

      <tbody border="0">
        @foreach($validasi as $valid)
        <tr style="height: 1px; background: #555555"></tr>
        <tr>
          <td>{{ $valid->nop }}</td>
          <td align="center">{{ $valid->thn_pajak_sppt }}</td>
          <td align="right">Rp. {{ number_format($valid->pbb_yg_harus_dibayar_sppt) }}</td>
          {{-- @if(date('d-m-Y',strtotime($valid->tgl_last_bayar)) == '01-01-1970')
          <td align="center">-</td>
          @else
          <td align="center">{{date('d-m-Y',strtotime($valid->tgl_last_bayar))}}</td>
          @endif --}}
          @if($valid->status_pembayaran == 'LUNAS')
            <td align="center" class="green">{{ $valid->status_pembayaran }}</td>
          @else
            <td align="center" class="red">{{ $valid->status_pembayaran }}</td>
          @endif
        </tr>
        @endforeach
        @for($i = count($validasi); $i <= 10 ; $i ++)
        <tr style="height: 1px; "></tr>
        <tr style="color:white">
          <td style="color: white">{{ $i }}</td>
        </tr>
        @endfor
      </tbody>
    </table>
    <div style="height: 6mm"></div>
    <div style="height: 6mm"></div>


  </div>


</body>

</html>
