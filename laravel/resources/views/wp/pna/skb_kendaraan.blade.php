<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta http-equiv="Content-Type" content="text/html"/>
  <!-- <title>Untitled Document</title> -->

  <style type="text/css">
  body {
    background: #FFFFFF;
    font-size: 18pt !important;
    font-family: Arial, Helvetica, sans-serif !important;
  }
  .output-body {
    font-size: 19pt !important;
  }
  .borderan{
    border: 1px solid #000000;
  }
  #rcorners2 {
    border-radius: 25px;
    border: 2px solid #000000;
    padding: 20px;
    width: 700px;
    height: auto;
  }
  page[size="A4"] {
    background: white;
    width: 21cm;
    height: 33cm;
    display: block;
    margin: 0 0;
    /* margin-bottom: 0.5cm; */
    /* box-shadow: 0 0 0.5cm rgba(0,0,0,0.5); */
  }
  @media print {
    body, page, page[size="A4"] {
      width: 21cm;
      height: 33cm;
      margin: 0;
      box-shadow: 0;
    }
  }
  .style1 {font-size: xx-small}
  </style>
</head>

<body>
  <page>
    <table width="100%" border="0">
      <tr>
        <td height="105">
          <table width="100%" height="136" border="0">
            <tr>
              <td width="143" height="132" align="center"><img src="{{ public_path('images/jakarta.png') }}" width="140" /></td>
              <td width="100%" align="center">
                <h4>PEMERINTAH PROVINSI DAERAH KHUSUS IBUKOTA JAKARTA</h4>
                <h2>BADAN PENDAPATAN DAERAH</h2>
                <p>
                  Jalan Abdul Muis No. 66 . Telepon 3865580-3865585, Faksimile 3865889<br />
                  Website : bapenda.jakarta.go.id <br />
                  J A K A R T A
                </p>
                <p align="right" class="style1">Kode Pos : 10160</p>
              </td>
            </tr>
          </table>
        </td>
      </tr>

      <tr>
        <td colspan="2"><hr /></td>
      </tr>

      <tr>
        <td valign="top">
          <table width="100%" border="0" class="output-body">
            <tr>
              <td height="280" align="left">
                <table border="0">
                  <tbody>
                    <tr>
                      <td rowspan="2">
                          <br/>
                          <br/>
                        <table border="0">
                          <tbody>
                            <tr align="left">
                              <td style="vertical-align: top; width: 120px;">Nomor</td>
                              <td style="vertical-align: top; width: 9px;">:</td>
                              <td style="vertical-align: top; width: 266px;">{{$data->noskb}}</td>
                              <td style="vertical-align: top; width: 150px;">&nbsp;</td>
                              <td style="vertical-align: top; width: 23px;" align="left" valign="top"></td>
                              <td style="vertical-align: top;" align="left" valign="top" colspan="2">{{$data->date}}</td>
                            </tr>
                            <tr>
                              <td style="vertical-align: top; width: 120px;">Sifat</td>
                              <td style="vertical-align: top; width: 9px;">:</td>
                              <td style="vertical-align: top; width: 266px;">Penting</td>
                            </tr>
                            <tr>
                              <td style="vertical-align: top; width: 120px;">Lampiran</td>
                              <td style="vertical-align: top; width: 9px;">:</td>
                              <td style="vertical-align: top; width: 266px;">-</td>
                              <td style="vertical-align: top; width: 150px;">&nbsp;</td>
                              <td style="vertical-align: top; width: 23px;" align="left" valign="top"></td>
                              <td style="vertical-align: top; width: 369px;" align="left" valign="top">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Kepada</td>
                            </tr>
                            <tr align="left">
                              <td style="vertical-align: top; width: 120px;">Hal</td>
                              <td style="vertical-align: top; width: 9px;">:</td>
                              <td style="vertical-align: top; width: 366px;">Surat Keterangan Bebas PKB dan BBN-KB {{$data->namapemohon}}</td>
                              <td style="vertical-align: top; width: 150px;">&nbsp;</td>
                              <td style="vertical-align: top; width: 23px;" align="left" valign="top">Yth.</td>
                              <td style="vertical-align: top; width: 369px;" align="left" valign="top">
                                {{$data->namapemohon}}<br />
                                di <br />
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Jakarta
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </td>
                    </tr>
                  </tbody>
                </table>
                <h1>&nbsp;</h1>
              </td>
            </tr>
          </table>
        </td>
      </tr>

      <tr>
        <td>
          <table class="output-body" width="100%" border="0">
            <tr>
              <td style="width: 140px;">&nbsp;</td>
              <td align="justify" valign="top">
                <p style="text-align: justify">
                  &nbsp;&nbsp;&nbsp;&nbsp;Sehubungan dengan surat {{$data->ket_setneg}} Nomor {{$data->no_surat}} tanggal {{$data->tgl_surat}} Perihal Permohonan Perpanjangan
                  STNK &amp; TNKB dan Pembebasan PKB &amp; BBNKB {{$data->namapemohon}} di Jakarta dan Nota Diplomatik {{$data->namapemohon}} {{$data->no_diplomatik}} {{$data->tgl_nota_diplomatik}} yang kami
                  terima lengkap pada tanggal {{$data->tglproses}}, bersama ini dengan hormat disampaikan bahwa kendaraan bermotor dengan data sebagai berikut:<br />
                </p>
                <br />
                <table width="100%" border="0">
                  <tr>
                    <td width="50">1.</td>
                    <td width="400">Nama</td>
                    <td width="22">:</td>
                    <td width="100%">{{$data->nama_wp}}</td>
                  </tr>
                  <tr>
                    <td>2.</td>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td>{{$data->jabatan}}</td>
                  </tr>
                  <tr>
                    <td>3.</td>
                    <td>PNA / OI</td>
                    <td>:</td>
                    <td>{{$data->namapemohon}}</td>
                  </tr>
                  <tr>
                    <td>4.</td>
                    <td>Merek/Tipe</td>
                    <td>:</td>
                    <td>{{$data->merk}} {{$data->tipe}}</td>
                  </tr>
                  <tr>
                    <td>5.</td>
                    <td>Tahun</td>
                    <td>:</td>
                    <td>{{$data->tahun}}</td>
                  </tr>
                  <tr>
                    <td>6.</td>
                    <td>Nomor Rangka/VIN</td>
                    <td>:</td>
                    <td>{{$data->nomorrangka}}</td>
                  </tr>
                  <tr>
                    <td>7.</td>
                    <td>Nomor Mesin</td>
                    <td>:</td>
                    <td>{{$data->nomormesin}}</td>
                  </tr>
                  @if($data->plat_no!=NULL || $data->plat_no!="")
                  <tr>
                    <td>8.</td>
                    <td>Nomor Regident</td>
                    <td>:</td>
                    <td>{{$data->plat_no}}</td>
                  </tr>
                  @endif
                </table>
                <p>
                  <br />
                  termasuk dalam objek pajak yang dibebaskan dari PKB dan BBN-KB berdasarkan Pasal
                  6 dan Pasal 7 Peraturan Gubernur Nomor 101 Tahun 2017 tentang Pembebasan,
                  Kelebihan Pembayaran dan Penagihan Pajak Daerah Kepada Perwakilan Negara Asing,
                  Pejabat Perwakilan Negara Asing dan Badan atau Perwakilan Lembaga Internasional Sebagaimana telah diubah beberapa kali terakhir sesuai dengan Peraturan Gubernur Nomor 6 Tahun 2021.
                </p>
                <br>
                <p>&nbsp;&nbsp;&nbsp;&nbsp;Demikian disampaikan agar Surat Keterangan ini digunakan sebagaimana mestinya.</p>
              </td>
            </tr>
            <br><br>
            <tr>
              <td align="left" valign="top" colspan="2">
                <p>&nbsp;</p>
                <p>Tembusan :</p>
                <ol>
                  <li>Kepala Biro Kerja Sama Teknik Luar Negeri Kemensetneg RI;</li>
                  <li>Kepala Biro Kepala Daerah dan Kerjasama Luar Negeri;</li>
                </ol>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </page>
</body>

</html>
