<!DOCTYPE html>
<html>
<head>
	<title>   Bukti Pembayaran - {{ $dataWp->nopd }}</title>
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
				<th style="padding-right: 90px;"> <img class="img-letter" src="{{ public_path('images/jakarta.png') }}"  style="width: 70px;" class="img-responsive"> </th>
				<th>
					PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA  <br>  <br>
					BADAN PENDAPATAN DAERAH  <br>  <br>
					<span style="font-size: 12px; font-weight: normal; text-align: center;">
						JALAN ABDUL MUIS NO. 66 Telp. 3865580 - 85  Fax. 3865580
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
		 	<td>2. Alamat  </td>
		 	<td style="padding-left: 35px;"> : {{ Auth::user()->alamat }} 	 </td>
		</tr>
		<tr>
			<td> <br> <td>
		</tr>
		<tr>
		 	<td>3. NPWPD  </td>
		 	<td style="padding-left: 35px;"> : {{ $dataWp->npwpd }} <br>
		</tr>
		<tr>
		 	<td>4. NOPD  </td>
		 	<td style="padding-left: 35px;"> : {{ $dataWp->nopd }} <br>
		</tr>
		<tr>
			<td>5. Masa Pajak </td>
			<td style="padding-left: 35px;"> : {{ $buktibayar ? bulan(+$buktibayar->bulan_skpd) : ''  }}</td>
		</tr>
		<tr>
			<td>6. Tahun Pajak </td>
			<td style="padding-left: 35px;"> : {{ $buktibayar->tahun_skpd }}</td>
		</tr>
		<tr>
			<td colspan="5"> 7. Setoran ( beri tanda ✔️ pada salah kotak dibawah ini ) </td>
		</tr>
	</table>

	<p style="position: absolute; top: 280px; left: 260px;"> RT {{ Auth::user()->rt }} </p>
	<p style="position: absolute; top: 280px; left: 310px;"> RW {{ Auth::user()->rw }} </p>
	<p style="position: absolute; top: 280px; left: 500px;"> Kode Pos {{ Auth::user()->kdpos }} </p>

	<table style="margin: 0 auto 0 24px;">
		<tr>
			<td style="width: 25px; height: 25px; border: 1px solid black; text-align: center;">  </td>
			<td> Masa </td>
			<td> : &nbsp; Bulan : {{ bulan(+$buktibayar->bulan_skpd) }} </td>
			<td> &nbsp; Tahun : {{ $buktibayar->tahun_skpd }} </td>
		</tr>

		<tr>
			<td style="width: 25px; height: 25px; border: 1px solid black;"> ✔️ </td>
			<td> SKPD </td>
			<td> : &nbsp;&nbsp;&nbsp; {{ $nomor_skpd }} </td>
		</tr>

	</table>

	<table>
		<tr>
			<td> 8. Besar Setoran :</td>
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
				<td>  1 </td>
				<td>  Nilai Ketetapan </td>
				<td> {{ fnumber($buktibayar->jumlah_bayar) }}</td>
			</tr>
			 <tr>
			 	<td style="border: none;"></td>
			 	<td style="border: none;"></td>
			 	<td> {{ fnumber($buktibayar->jumlah_bayar) }} </td>
			</tr>

		</tbody>
	</table>

	<p style="position: absolute; top: 41.2%; left: 20%;"> Jumlah Setoran </p>

	<p> Terbilang :  {{ terbilang($buktibayar->jumlah_bayar) }} <br>  </p>


	<table style="border-collapse: collapse; width: 100%;">
		<tr>
			<th style="font-weight: normal; border: 0.5px solid black; width: 200px;"> Ruang untuk teraan mesin <br>
				 Kas Register
				 <br> <br> <br>
				 <span style="font-weight: normal;"> Cap </span>
			</th>
			<th style="font-weight: normal;  border: 0.5px solid black; width: 200px;"> <br> Diterima oleh : <br> <br>
				 <div style="position: absolute; top: 53.5%; left: 36.5%;"> Petugas : </div> <br>
				 <div style="position: absolute; top: 55%; left: 36.5%;"> Tanggal :  </div> <br>
				 <br> <br>
				 <div style="position: absolute; top: 57.5%; left: 36.5%;"> Tanda tangan : </div> <br>
				 <div style="position: absolute; top: 59%; left: 36.5%;"> Nama Jelas : </div> <br> <br> <br> <br>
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


	<p style="position: absolute; top: 67%; left: 55px; font-size: 12px;"> Lembar </p>

	<div style="padding-top: 40px; padding-left: 30px;">
		<p style="font-size: 12px; margin: 0; padding: 0;"> 1 &nbsp;&nbsp; Wajib Pajak </p>
		<p style="font-size: 12px; margin: 0; padding: 0;"> 2 &nbsp;&nbsp; Badan Pendapatan Daerah </p>
		<p style="font-size: 12px; margin: 0; padding: 0;"> 3 &nbsp;&nbsp; Bank </p>
	</div>


</body>
</html>
