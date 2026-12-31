<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<style> 
.atas {
  height: 70;
  background-image:url({{asset('template/esppt')}}/bg_head.png);
  background-repeat:repeat-x;
}
.sisi{
  background-image:url({{asset('template/esppt')}}/bg_side.png);
  background-repeat:repeat;
}

.sppt{
	background-color:#F4C60B;
}
</style>

</head>

<body>
@foreach($isi as $i)
<table width="855" height="657" border="0">
  <tr>
    <td width="31" height="59" class="atas">&nbsp;</td>
    <td width="768" align="left" valign="top" class="atas">Pemerintah Provinsi DKI Jakarta
      <br />
      Badan Pendapatan Daerah    </td>
    <td width="34" class="atas">&nbsp;</td>
  </tr>
  <tr>
    <td height="64" class="sisi">&nbsp;</td>
    <td><table width="744" height="54" border="0">
      <tr>
        <td width="121" valign="bottom">NOP : {{ $i->nop }}</td>
        <td width="607"><div align="center">E-SPPT PAJAK BUMI DAN BANGUNAN PERDESAAN DAN PERKOTAAN<br/ >
          TAHUN 2020 </div></td>
      </tr>
    </table></td>
    <td class="sisi">&nbsp;</td>
  </tr>
  <tr>
    <td class="sisi">&nbsp;</td>
    <td><table width="771" height="129" border="0">
      <tr>
        <td width="377">Letak Objek Pajak </td>
        <td width="375">Nama dan Alamat Wajib Pajak </td>
      </tr>
      <tr>
        <td height="98">{{ $i->jalan_op }}<br>{{ $i->nama_kel }}<br>{{ $i->nama_kec }}</td>
        <td>&nbsp;</td>
      </tr>
    </table></td>
    <td class="sisi">&nbsp;</td>
  </tr>
  <tr>
    <td class="sisi">&nbsp;</td>
    <td><table width="773" height="96" border="0">
      <tr>
        <td height="23">OBJEK PAJAK </td>
        <td>LUAS</td>
        <td>KELAS</td>
        <td>NJOP PER M2 (RP) </td>
        <td>TOTAL NJOP (RP) </td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
    </table></td>
    <td class="sisi">&nbsp;</td>
  </tr>
  <tr>
    <td height="129" class="sisi">&nbsp;</td>
    <td><table width="774" height="131" border="0">
      <tr>
        <td width="402">NJOP Sebagai dasar pengenaan PBB-P2 </td>
        <td width="136">=</td>
        <td width="214">&nbsp;</td>
        </tr>
      <tr>
        <td>NJOPTKP (NJOP Tidak Kena Pajak) </td>
        <td>=</td>
        <td>&nbsp;</td>
        </tr>
      <tr>
        <td>NJOP untuk penghitungan PBB-P2 </td>
        <td>=</td>
        <td>&nbsp;</td>
        </tr>
      <tr>
        <td>PBB-P2 yang Terhutang </td>
        <td>=</td>
        <td>&nbsp;</td>
        </tr>
    </table></td>
    <td class="sisi">&nbsp;</td>
  </tr>
  <tr>
    <td class="sisi">&nbsp;</td>
    <td><table width="775" height="82" border="0">
      <tr>
        <td width="480">PAJAK BUMI DAN BANGUNAN - P2 YANG HARUS DIBAYAR </td>
        <td width="278" align="right">RP. </td>
      </tr>
      <tr>
        <td height="38" colspan="2">&nbsp;</td>
        </tr>
    </table></td>
    <td class="sisi">&nbsp;</td>
  </tr>
  <tr>
    <td class="sisi">&nbsp;</td>
    <td>TGL. Jatuh Tempo : </td>
    <td class="sisi">&nbsp;</td>
  </tr>
  <tr>
    <td class="sisi">&nbsp;</td>
    <td><p>TEMPAT PEMBAYARAN :</p>
    <p>BANK DKI, BRI, BRI SYARIAH, BCA, BANK MANDIRI, BNI, ICB, BUMIPUTERA, INDOMARET, ALFAMART, TOKOPEDIA, TRAVELOKA, BUKALAPAK, GOPAY </p></td>
    <td class="sisi">&nbsp;</td>
  </tr>
  <tr>
    <td class="sisi">&nbsp;</td>
    <td><p>E-SPPT adalah dokumen tagihan PBB-P2 yang didapatkan melalui aplikasi web atau mobile dengan terlebih dahulu dilakukan verifikasi dengan beberapa informasi terkait objek pajak PBB-P2 tersebut. E-SPPT bukanlah salinan SPPT, salinan SPPT dapat diperoleh pada kantor UPPPD sesuai objek pajak. E-SPPT bukanlah bukti kepemilikan objek pajak PBB-P2 </p>
    </td>
    <td class="sisi">&nbsp;</td>
  </tr>
  <tr>
    <td class="atas">&nbsp;</td>
    <td class="atas">&nbsp;</td>
    <td class="atas">&nbsp;</td>
  </tr>
</table>
@endforeach
</body>
</html>
