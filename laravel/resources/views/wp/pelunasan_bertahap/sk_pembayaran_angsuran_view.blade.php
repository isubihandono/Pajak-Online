<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIM-PBB</title>
    <!-- Bootstrap -->
    <link href="{{asset('template/adminbsb')}}/plugins/bootstrap/css/bootstrap.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="{{asset('ext/font')}}/font.css" rel="stylesheet">
    <!-- PBB Custom CSS -->
    <link href="{{asset('template/adminbsb')}}/css/style.css" rel="stylesheet">
    <style type="text/css">
      body {
        /* /font-family: Arial, Helvetica, sans-serif; */
        font-family: Arial;
        background-color: white;
      }
      ol.alphabetic-list {
          list-style-type: lower-alpha;
      }
</style>
  </head>
  <body class="sk">
    <div class="row" role="main">
      <div class="x_panel" id="content">
        <div class="x_content">
          <section class="content invoice" style="margin: 50px 40px 0 40px;">
            <!-- header row -->
            <!-- <img src="assets/img/logo.png" style="position: absolute; top: 0px; height: 80px; width: 80px;"> -->
            <div class="row" >
              <div class="col-12" style="text-align: center;">
                <img src="{{asset('images')}}/jakarta.png" style="height: 80; width: 80px;">
              </div>
            </div>
            <?php
            $nama_pendek = strtoupper($data->NM_KANTOR);
            $replace = "UNIT PELAYANAN PEMUNGUTAN PAJAK DAERAH";
            $find = "UPPPD";
            $nama_kantor_panjang = str_replace($find,$replace,$nama_pendek);?>
            <p style="text-align: center; width: 100%;padding:20px;">
              <br><b><?php echo strtoupper($nama_kantor_panjang); ?></b>
              <br>BADAN PENDAPATAN DAERAH
              <br>PROVINSI DAERAH KHUSUS IBUKOTA JAKARTA
              <hr>
              <!-- <br><?php echo $data->AL_KANTOR; ?> -->
            </p>

            <!-- header row -->
            <div class="row">
              <div class="col-xs-12" style="text-align: center;">
                <p style="text-align: center; width: 100%;">
                  KEPUTUSAN KEPALA
                  <!--KEPALA SUKU DINAS PELAYANAN PAJAK <?php echo $data->NM_PROVINSI;?> -->
                  <!-- <br><?php echo $data->NM_KANTOR3;?> -->
                  <?php echo strtoupper($nama_kantor_panjang); ?>
                  <br>NOMOR <?php echo $data->NOMOR_SURAT;?>
                  <br>TENTANG
                  <br>PERSETUJUAN PEMBAYARAN SECARA ANGSURAN PBB-P2 <!--SKPD/SPPT-PBB-P2/SKPDKB/SKPDKBT/STPD/
                    <br>SURAT KEPUTUSAN PEMBETULAN/SURAT KEPUTUSAN KEBERATAN ATAU PUTUSAN BANDING/
                    <br>PENINJAUAN KEMBALI MAHKAMAH AGUNG*)-->
                  <br>DENGAN RAHMAT TUHAN YANG MAHA ESA
                  <br>KEPALA <?php echo strtoupper($nama_kantor_panjang); ?><br><br>
                </p>
              </div>
            </div>
            <!-- menimbang row -->



            <table style="width: 100%;">
              <tr>
                <td valign="top" style="width: 80px;">
                  Menimbang :
                </td>
              </tr>
            </table>
                <ol class="alphabetic-list" style="text-align: justify">
                  <li>Bahwa berdasarkan surat permohonan angsuran pembayaran pajak yang diajukan oleh Wajib Pajak <?php echo $data->NAMA_WP;?> Nomor <?php echo $data->NO_SRT_PERMOHONAN;?> tanggal <?php echo $data->TGL_SURAT_PERMOHONAN2;?> berdasarkan SPPT PBB-P2 Tahun Pajak <?php echo $data->THN_PAJAK_PERMOHONAN; ?> sebesar Rp&nbsp;<?php echo number_format($data->TOTAL_BAYAR,0, ',' , '.' );?></li>
                  <li>Bahwa setelah dilakukan penelitian, ternyata alasan dan bukti yang disampaikan oleh Wajib Pajak dalam mengajukan permohonan untuk mengangsur kekurangan pembayaran pajak yang masih harus dibayar berdasarkan SPPT PBB-P2 telah memenuhi persyaratan sebagaimana dimaksud dalam Peraturan Gubernur Nomor 5 Tahun 2023 tentang Kebijakan Penetapan Dan Pembayaran Pajak Bumi Dan Bangunan Perdesaan Dan Perkotaan Sebagai Upaya Pemulihan Ekonomi Tahun 2023.</li>
                  <li>Bahwa berdasarkan pertimbangan sebagaimana dimaksud dalam huruf a dan huruf b, perlu menetapkan Keputusan Kepala <?php echo ucwords(strtolower($nama_kantor_panjang)); ?> tentang Persetujuan Angsuran Pembayaran Pajak Berdasarkan SPPT PBB-P2.</li>
                </ol>
            <table style="width: 100%;">
              <tr>
                <td valign="top">
                  Mengingat :
                </td>
              </tr>
            </table>
                <ol type="1" style="text-align: justify">
                  <li>Peraturan Daerah Nomor 6 Tahun 2010 tentang Ketentuan Umum Pajak Daerah;</li>
                  <li>Peraturan Daerah Nomor 16 Tahun 2011 tentang Pajak Bumi dan Bangunan Perdesaan dan Perkotaan;</li>
                  <li>Peraturan Gubernur Nomor 57 Tahun 2022 tentang Organisasi Dan Tata Kerja Perangkat Daerah;</li>
                  <li>Peraturan Gubernur Nomor 5 Tahun 2023 tentang Kebijakan Penetapan Dan Pembayaran Pajak Bumi Dan Bangunan Perdesaan Dan Perkotaan Sebagai Upaya Pemulihan Ekonomi Tahun 2023;</li>
                </ol>
            <!-- header row -->
            <div class="row">
              <div class="col-xs-12">
                <p style="text-align: center; width: 100%;"><br>MEMUTUSKAN :<br><br></p>
              </div>
            </div>
            <table style="width: 100%">
              <tr>
                <td valign="top" style="width: 80px">
                  Menetapkan
                </td>
                <td valign="top" style="width: 10px">:</td>
                <td>
                  <p class="text-justify">KEPUTUSAN KEPALA <?php echo strtoupper($nama_kantor_panjang); ?> TENTANG PERSETUJUAN PEMBAYARAN SECARA ANGSURAN PBB-P2.</p>
                </td>
              </tr>
              <tr>
                <td valign="top">
                  KESATU
                </td>
                <td valign="top">:</td>
                <td>
                  <p>
                    berdasarkan penelitian permohonan Wajib Pajak:
                  </p>
                  <br>
                  <table style="padding-left: 25px;">
                    <tbody>
                      <tr>
                        <td style="width: 200px;">Nama </td>
                        <td>: <?php echo $data->NAMA_WP; ?></td>
                      </tr>
                      <!--
                        <tr>
                          <td>NPWPD/NOPD </td><td>: <?php //echo $data->NPWPD_NOPD; ?></td>
                        </tr>
                        -->
                      <tr>
                        <td>NOP PBB-P2 </td>
                        <td>: <?php echo $data->NOP_PBB_P2; ?>&nbsp;&nbsp;</td>
                      </tr>

                      <tr>
                        <td>Tahun Pajak </td>
                        <td>: <?php echo $data->THN_PAJAK_PERMOHONAN; ?>&nbsp;&nbsp;</td>
                      </tr>
                      <tr>
                        <td>Alamat </td>
                        <td>: <?php echo $data->ALAMAT_WP; ?></td>
                      </tr>
                      <!--
                        <tr>
                          <td>Kelurahan </td><td>: <?php echo $data->KELURAHAN_WP; ?></td>
                        </tr>
                        <tr>
                          <td>Kota </td><td>: <?php echo $data->KOTA_WP; ?></td>
                        </tr>
                        -->
                    </tbody>
                  </table>
                  </p><br>
                  <div class="container row print-break"></div>
                  <p class="text-justify">dengan ini diberikan persetujuan untuk melakukan pembayaran secara angsuran atas NOP <?php echo $data->NOP_PEMOHON;?> Tahun Pajak <?php echo $data->THN_PAJAK_PERMOHONAN;?> sebesar Rp&nbsp;<?php echo number_format($data->TOTAL_BAYAR,0, ',' , '.' );?> sebanyak <?php echo $data->TENOR;?> kali dengan ketentuan sebagai berikut:</p>
                  <p>
                  <table class="table-bordered"  style="padding-left: 25px; border: 1px solid grey">
                    <tbody>
                      <tr>
                        <th class="text-center" style="width: 80px;">Angsuran Ke</td>
                        <th class="text-center" style="width: 140px;">Kode Bayar</td>
                        <th class="text-center" style="width: 140px;">Angsuran</td>
                        <th class="text-center" style="width: 120px;">Jatuh Tempo Pembayaran</td>
                      </tr>
                      @foreach($data->DATA_ANGSURAN as $angsuran)
                          <tr>
                            <td align="center">{{ $angsuran['TAHAPAN_KE'] }}</td>
                            <td align="center">{{ $angsuran['KD_BAYAR'] }}</td>
                            <td align="right">{{ number_format($angsuran['PBB_TERHUTANG'],0, ',' , '.' ) }}</td>
                            <td align="center">{{ $angsuran['TGL_MAX_BAYAR'] }}</td>
                          </tr>
                      @endforeach
                    </tbody>
                  </table>
                  </p>
                  <br>
                </td>
              </tr>
              <tr>
                <td valign="top">
                  KEDUA
                </td>
                <td valign="top">:</td>
                <td>
                  <p class="text-justify">Terhadap sisa pokok pajak yang belum dilakukan pembayaran dan telah melewati jatuh tempo jadwal pembayaran angsuran terakhir maka tidak diberikan keringanan dan dikenakan sanksi administrasi sesuai dengan ketentuan peraturan perundang-undangan. </p>
                </td>
              </tr>
              <br>
              <tr>
                <td valign="top">
                  KETIGA
                </td>
                <td valign="top">:</td>
                <td>
                  <p class="text-justify">Keputusan Kepala <?php echo ucwords(strtolower($nama_kantor_panjang)); ?> ini mulai berlaku pada tanggal ditetapkan.</p>
                </td>
              </tr>
            </table>
            <!-- ttd kepala row -->
            <div class="row">
              <div class="col-xs-6 pull-right">
                <div class="table-responsive">
                  <p class="text-center">
                    <br>Ditetapkan di Jakarta,
                    <br>Pada tanggal <?php echo $data->TGL_SURAT2; ?>
                  </p>
                  <p class="text-center">KEPALA
                      <?php
                        echo strtoupper($nama_kantor_panjang);
                        ?>
                  </p>
                  <p class="text-center" style="margin-left: 10px;"><br><br><br><?php echo $data->NAMA_KAKAP;?>
                    <br>NIP <?php echo $data->NIP_KAKAP;?>
                  </p>
                </div>
              </div>
            </div>
            <!-- /.row -->
            <!-- salinan row -->
            <div class="row">
              <div class="col-xs-12">
                <div class="table-responsive col-xs-12">
                  <p>Tembusan :
                    <br>Kepala Badan Pendapatan Daerah - Provinsi DKI Jakarta
                  </p>

                </div>
              </div>
            </div>
            <!-- /.row -->
          </section>
        </div>
      </div>
    </div>
  </body>
</html>
