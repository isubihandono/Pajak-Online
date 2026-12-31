<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <?php
    $year = date('Y');
    // $blangko = "/blanxkon_" .$year. ".png";
    $blangko = "/blanko_compressed.jpeg";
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
      sheet-size: <?=$blangkoPaperSize[0]?>mm <?=$blangkoPaperSize[1]?>mm;
    }

    @page blanko {
      sheet-size: <?=$blangkoPaperSize[0]?>mm <?=$blangkoPaperSize[1]?>mm;
    }

    @page daftar_tunggakan {
      sheet-size: 210mm 330mm;
    }

    @page qris {
      sheet-size: 210mm 210mm;
    }

    .blanko-body {
      position: relative;
      width: <?=$blangkoPaperSize[0]?>mm;
      height: <?=$blangkoPaperSize[1]?>mm;
      z-index: 1;
      page: blanko;
    }

    .blanko-image {
      position: absolute;
      left:0;
      right: 0;
      top: 0;
      bottom: 0;
      background-image: url({{ public_path('images/') }}<?=$blangko ?>);
      background-size: contain;
      background-position: bottom center;
      z-index: 2;
    }

    .blanko-year {
      position: absolute;
      top: <?php hp(10.432) ?>;
      right: <?php wp(8.5) ?>;
      text-align: right;
      font-family: sans-serif;
      font-weight: bold;
      font-size: 17px;
      color: rgb(42, 43, 43);
      z-index: 2;
    }

    .blanko-qr {
      position: absolute;
      right: <?php wp(37.3) ?>;
      bottom: <?php hp(3.7) ?>;
      z-index: 2;
    }

    .blanko-table {
      margin: 0mm <?php wp(5.2) ?> 0mm <?php wp(3.3) ?>;
      font-size: 13px;
      font-family: 'fxmatrix', sans-serif;
      font: 'fxmatrix', sans-serif;
      font-weight: normal;
      color: #4e2d5f !important;
      opacity: 0.1 !important;
      /* letter-spacing: 1mm !important; */
      padding-right: 0 !important;
      /* background: rgba(0,0,0,.2); */
    }

    .pengurangan-label {
      position: absolute;
      left: <?php wp(6.2) ?>;
      top: <?php hp(54.5) ?>;
      font-size: 12px;
      z-index: 2;
    }

    .pengurangan-value {
      position: absolute;
      right: <?php wp(5.7) ?>;
      top: <?php hp(54.5) ?>;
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
      position: absolute;
      left:0;
      right: 0;
      top: 0;
      bottom: 0;
      background-image: url({{ public_path('images/informasi_sppt_low_res.jpg') }});
      background-size: contain;
      background-position: bottom center;
      z-index: 1;
    }

    .qris-qr-image {
      position: absolute;
      top: <?php hp(24.8) ?>;
      right: <?php wp(2.9) ?>;
      width: <?php wp(28.4) ?>;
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
  <div class="blanko-image">
    <div style="height: <?=$blangkoPaperSize[0]?>mm; width: <?=$blangkoPaperSize[1]?>mm;"></div>
  </div>

  <div class="blanko-year">
    {{ $data->thn_pajak_sppt }}
  </div>

  <div class="blanko-qr">
    <img style="height: 27mm; margin: 0 auto" src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(1080)->generate($QRLinkDownloadInformation)) !!} ">
  </div>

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
          <td height="<?php hp(7.2) ?>"></td>
        </tr>
        <tr>
          <td colspan="2" align="left" style="padding-left: <?php wp(1.2) ?>">
            {{ str_replace("UNIT PELAYANAN PEMUNGUTAN PAJAK DAERAH", "UPPPD", $data->unit)}}
          </td>
        </tr>
        <tr>
          <td valign="bottom" style="height: <?php hp(7.8) ?>; padding-left: <?php wp(8) ?>">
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

    <div style="height: <?php hp(2.1) ?>"></div>

    <table width="100%" class="blanko-table">
      <tr>
        <td align="right">
          {{ fnumber($data->pbb_yg_harus_dibayar_sppt) }}
        </td>
      </tr>
      <tr>
        <td style="padding-left: <?php wp(2.5) ?>;">
          {{ strtoupper(terbilang($data->pbb_yg_harus_dibayar_sppt, ' RUPIAH')) }}
        </td>
      </tr>
    </table>

    <div style="height: <?php hp(1.4) ?>"></div>

    <table width="100%" class="blanko-table">
      <tbody>
        <tr>
          <td width="50%" align="right">
            <!-- {{ date('d-m-Y',strtotime($data->tgl_jatuh_tempo_sppt)) }} -->
            {{ $data->tgl_jatuh_tempo_sppt_formatted }}
          </td>
          <td width="50%" align="center">
            {{ $data->nama_dati2 }}, {{ $data->tgl_terbit_sppt_formatted }}
          </td>
        </tr>
        <tr>
          <td width="50%" style="height: <?php hp(1.4) ?>"></td>
          <td width="50%" style="height: <?php hp(1.4) ?>"></td>
        </tr>
        <tr>
          <td width="50%" rowspan="5" align="left" valign="top" style="padding-top: <?php hp(1) ?>; padding-left: <?php wp(2.8) ?>; font-size: 11px;">
            {{ str_replace(",", ", ", $data->nm_tp) }}
          </td>
          <td width="50%" align="center">
            {{ str_replace("UNIT PELAYANAN PEMUNGUTAN PAJAK DAERAH", "UPPPD", $data->unit)}}
          </td>
        </tr>
        <tr>
          <td width="50%" align="center">
            <!-- <img style="height: 11mm; margin: 0 auto" src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(80)->generate($QRLinkDownloadInformation)) !!} "> -->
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

    <table width="65%" class="blanko-table">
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
    </table>
  </div>

  <!-- BR untuk ganti ke halaman ke 2 -->
  <pagebreak ... page-selector="daftar_tunggakan" ... />

  <div class="table-uraian">
    <h3 style="text-align: center; margin: 0;">PEMERINTAH PROVINSI DKI JAKARTA</h3>
    <h1 style="text-align: center; margin: 0;">BADAN PENDAPATAN DAERAH</h1>

    <div style="height: 4mm"></div>

    <div style="text-align: center; margin: 0;">Daftar nilai tunggakan SPPT, status tagihan PBB-P2 dan data pembayaran yang telah dilakukan.</div>

    <div style="height: 6mm"></div>

    <table border="0" width="100%" style="border-spacing: 0px; border-style: outset; border-collapse: collapse;">
      <thead>
        <tr>
          <th><center>NOP</center></th>
          <th><center>Tahun SPPT</center></th>
          <th><center>Nilai PBB-P2</center></th>
          <th><center>Tanggal Pembayaran</center></th>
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
          @if(date('d-m-Y',strtotime($valid->tgl_last_bayar)) == '01-01-1970')
          <td align="center">-</td>
          @else
          <td align="center">{{date('d-m-Y',strtotime($valid->tgl_last_bayar))}}</td>
          @endif
          @if($valid->status_pembayaran == 'LUNAS')
            <td align="center" class="green">{{ $valid->status_pembayaran }}</td>
          @else
            <td align="center" class="red">{{ $valid->status_pembayaran }}</td>
          @endif
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>



  <!-- BR untuk ganti ke halaman ke 3 -->
  <pagebreak ... page-selector="qris" ... />

  <div class="qris-image">
    <div style="height: <?=$blangkoPaperSize[0]?>mm; width: <?=$blangkoPaperSize[0]?>mm;"></div>
  </div>

  <div class="qris-qr-image">
    @if($data->isJatuhTempo == false && isset($data->tgl_jatuh_tempo_sppt) && isset($qrisResponse) && $qrisResponse[39] == "00")
    <img src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(1080)->generate(explode(';',$qrisResponse['61'])[1])) !!} ">
    @else
    <img src="{{public_path('images/qris/QRIS_not_available.png')}}">
    @endif
  </div>
</body>

</html>
