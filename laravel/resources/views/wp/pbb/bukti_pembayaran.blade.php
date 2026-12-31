<!DOCTYPE html>
<html>

<head>
	<title> Bukti Pembayaran - {{ $dataWp->nop }}</title>
	<style type="text/css">
		body {
			font-family: sans-serif;
			font-weight: normal;
		}

		ul {
			list-style: none;
		}

		@page {
			sheet-size: 210mm 360mm;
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
	</style>
</head>

<body>

	<table>
		<thead>
			<tr>
				<th style="padding-right: 90px;"> <img class="img-letter" src="{{ public_path('images/jakarta.png') }}" style="width: 70px;" class="img-responsive"> </th>
				<th>
					PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA <br> <br>
					BADAN PENDAPATAN DAERAH <br> <br>
					<span style="font-size: 12px; font-weight: normal; text-align: center;">
						JALAN ABDUL MUIS NO. 66 Telp. 3865580 - 85 Fax. 3865580
						JAKARTA 10110
					</span>
				</th>
			</tr>
		</thead>
	</table>

	<div style="border: 2px solid transparent; background: black; margin-top: 10px;"></div>

	<p style="text-align: center; font-weight: bold;"> SURAT SETORAN PAJAK DAERAH <br> ( SSPD ) </p>

	<div style="border: 0.5px solid transparent; background: black; margin-bottom: 10px;"></div>

	<table>
		<tr>
			<td>1. Nama Wajib Pajak </td>
			<td style="padding-left: 35px;"> : {{ Auth::user()->nama }} </td>
		</tr>
		<tr>
			<td>2. Alamat </td>
			<td style="padding-left: 35px;"> : {{ Auth::user()->alamat }} </td>
		</tr>
		<tr>
			<td> <br>
			<td>
		</tr>
		<tr>
			<td>3. NOP </td>
			<td style="padding-left: 35px;"> : {{ $dataWp->nop }} <br>
		</tr>
		<tr>
			<td>4. Tahun Pajak </td>
			<td style="padding-left: 35px;"> : {{ $dataWp->thn_pajak_sppt }} </td>
		</tr>
	</table>

	<!-- <p style="position: absolute; top: 280px; left: 245px;"> RT {{ Auth::user()->rt }} </p>
	<p style="position: absolute; top: 280px; left: 295px;"> RW {{ Auth::user()->rw }} </p>
	<p style="position: absolute; top: 280px; left: 500px;"> Kode Pos {{ Auth::user()->kdpos }} </p> -->

	<table>
		<tr>
			<td> 5. Besar Setoran :</td>
		</tr>
	</table>

	<table id="table-uraian">
		<thead>
			<tr>
				<th> No. </th>
				<th style="width: 300px;"> U R A I A N </th>
				<th style="width: 150px;"> BESAR SETORAN </th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td> 1 </td>
				<td> Nilai Ketetapan </td>
				<td> {{ fnumber($buktibayar->pokok) }}</td>
			</tr>
			<tr>
				<td style="border: none;text-align:center" colspan="2">Jumlah Setoran</td>
				<td> {{ fnumber($buktibayar->pokok) }} </td>
			</tr>

		</tbody>
	</table>

	<p> Terbilang : {{ strtoupper(terbilang($buktibayar->pokok)) }} RUPIAH <br> </p>


	<table style="border-collapse: collapse; width: 100%;">
		<tr>
			<th style="font-weight: normal; border: 0.5px solid black; width: 200px;"> Ruang untuk teraan mesin <br>
				Kas Register
				<br> <br> <br>
				<span style="font-weight: normal;"> Cap </span>
			</th>
			<th style="font-weight: normal;  border: 0.5px solid black; width: 200px;"> <br> Diterima oleh : <br> <br>
				<div style="position: absolute; top: 43.5%; left: 36.5%;"> 
				Petugas : <br>
				Tanggal : <br> <br>
				Tanda tangan : <br>
				Nama Jelas : <br> </div>
				<br> <br> <br> <br> <br> <br>
			</th>
			<th style="font-weight: normal;  width: 150px;  border: 0.5px solid black; width: 200px;"> Jakarta, ...................... <br> <br>
				<br>
				<span style="font-weight: normal;"> Penyetor, </span> <br> <br> <br> <br>
				<span style="font-weight: normal;"> (.............................) </span>
				<span style="font-weight: normal;"> Nama/Cap/Stempel </span> <br>
			</th>
		</tr>
	</table>

	<p style="padding: 10px; font-size: 12px; font-family: serif; border: 1px solid black; margin: 10px auto  0 auto; width: 380px; text-align: center;"> PEMBAYARAN SAH, BILA ADA TERAAN MESIN KAS REGISTER </p>

	<div style="padding-top: 40px; padding-left: 30px;">
		<p style="font-size: 12px; margin: 0; padding: 0;"> Lembar </p>
		<p style="font-size: 12px; margin: 0; padding: 0;"> 1 &nbsp;&nbsp; Wajib Pajak </p>
		<p style="font-size: 12px; margin: 0; padding: 0;"> 2 &nbsp;&nbsp; Badan Pendapatan Daerah </p>
		<p style="font-size: 12px; margin: 0; padding: 0;"> 3 &nbsp;&nbsp; Bank </p>
	</div>


</body>

</html>
