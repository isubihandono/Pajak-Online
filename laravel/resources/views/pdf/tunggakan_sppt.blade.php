<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<style>

body {
			font-family: sans-serif;
			font-weight: normal;
		}

#table-uraian {
			border-collapse: collapse;
			margin: 10px auto;
		}

		#table-uraian tr th {
			font-weight: normal;
			padding: 5px;
			border: 1px solid black;
		}

		#table-uraian tr td {
			border: 1px solid black;
			padding: 4px;
		}

.biru{
	background-color:#165BE9;
}
.merah{
	background-color:#FF0000;
}
</style>

</head>

<body>
{{-- <table width="855" height="657" class="table-uraian" border="0">
  <tr>
    <td width="768" align="left" valign="top" class="atas">Pemerintah Provinsi DKI Jakarta
      <br />
      Badan Pendapatan Daerah    </td>
  </tr>
  <tr>
    <td><p>Tunggakan SPPT adalah print out status tagihan PBB-P2 yang didapatkan melalui aplikasi web atau mobile dengan terlebih dahulu dilakukan verifikasi dengan beberapa informasi terkait objek pajak PBB-P2 tersebut.</p>
    </td>
  </tr>
</table> --}}
<p>
    Pemerintah Provinsi DKI Jakarta <br>
    Badan Pendapatan Daerah
</p>
<p style="text-align: justify; text-justify: inter-word;">
    Tunggakan SPPT adalah print out status tagihan PBB-P2 yang didapatkan melalui aplikasi web atau mobile dengan terlebih dahulu dilakukan verifikasi dengan beberapa informasi terkait objek pajak PBB-P2 tersebut.
</p>
<table style="margin-bottom: 5px !important;">
    <tr>
        <td>Tanggal Cetakan Rincian</td>
        <td>: {{ date('d-M-Y') }}</td>
    </tr>
    <tr>
        <td>NOP</td>
        <td>: {{ $nop }}</td>
    </tr>
</table>

<table border="1" style="margin-top:10px !important;">
  <thead>
    <tr>
        {{-- <th><center>NOP</center></th> --}}
        <th><center>Tahun Pajak</center></th>
        <th><center>Pokok PBB Harus Dibayar</center></th>
        <th><center>Denda Adm 2% PerBulan</center></th>
        <th><center>Jumlah S/d Hari ini</center></th>
        <th><center>Status Pembayaran</center></th>
    </tr>
   </thead>
   <tbody>
        @if (!empty($validasi))
            @foreach($validasi as $valid)
                <tr>
                    {{-- <td>{{ $valid->nop }}</td> --}}
                    <td><center>{{ $valid->thn_pajak_sppt }}</center></td>
                    <td>Rp. {{ number_format($valid->piutang) }}</td>
                    <td>Rp. {{ number_format($valid->denda) }}</td>
                    <td>Rp. {{ number_format($valid->tot_piutang) }}</td>
                    <td class="{{ ($valid->status_pembayaran == 'LUNAS') ? 'biru' : 'merah' }}">{{ $valid->status_pembayaran }}</td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="6" class="text-center"><center>Tidak ada tunggakan atas NOP tersebut</center></td>
            </tr>
        @endif
   </tbody>
</table>
<p>
    Catatan : <br>
    {{ (!empty($catatan) && count($catatan) > 0) ? $catatan[0]->catatan : '-' }}
</p>
<!-- <pagebreak></pagebreak> -->

</body>
</html>
