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



	<div style="border: 2px solid; background: black; margin-top: 10px;"></div>

	<p style="text-align: center; font-weight: bold;"> SURAT SETORAN PAJAK DAERAH <br> ( SSPD ) </p>

	<div style="border: 0.5px solid; background: black; margin-bottom: 10px;"></div>

	<table>
		<tr>
		 	<td>1. Nama Wajib Pajak </td>
		 	<td style="padding-left: 35px;"> : {{ $buktibayar->pemilik }}</td>
		</tr>
		<tr>
		 	<td>2. Alamat  </td>
		 	<td style="padding-left: 35px;"> : {{ $buktibayar->alamat_pemilik }}</td>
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
			<td style="padding-left: 35px;"> : -</td>
		</tr>
		<tr>
			<td>6. Tahun Pajak </td>
			<td style="padding-left: 35px;"> : -</td>
		</tr>
		<tr>
			<td colspan="5"> 7. Setoran ( beri tanda ✔️ pada salah kotak dibawah ini ) </td>
		</tr>
	</table>

	<table style="margin: 0 auto 0 24px;">
		<tr>
			<td style="width: 25px; height: 25px; border: 1px solid black; text-align: center;">  ✔️ </td>
			<td> Nomor Ketetapan </td>
			<td> : </td>
			<td>{{$dataWp->nomorpenetapan}}</td>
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
				<td> {{ fnumber($buktibayar->total_bayar) }}</td>
			</tr>
			 <tr>
			 	<td style="border: none; text-align: center;" colspan="2">Jumlah Setoran</td>
			 	<td> {{ fnumber($buktibayar->total_bayar) }} </td>
			</tr>

		</tbody>
	</table>

	<p>Terbilang : {{ strtoupper(terbilang($buktibayar->total_bayar)) }} RUPIAH<br></p>

	<table style="border-collapse: collapse; width: 30%;margin-left:60%">
		<tr>
			<!-- <td style="font-weight: normal;  border: 0.5px solid black; width: 200px;" valign="top">

			</td>
			<td style="font-weight: normal;  border: 0.5px solid black; width: 200px;"> <br> Diterima oleh :<br> <br>
				<div style="position: absolute; top: 67.5%; left: 36.5%;"> Petugas : </div> <br>
				<div style="position: absolute; top: 69%; left: 36.5%;"> Tanggal :  </div> <br>
				<br> <br>
				<div style="position: absolute; top: 71.5%; left: 36.5%;">Tanda tangan :</div> <br>
				<div style="position: absolute; top: 73%; left: 36.5%;">Nama Jelas :</div> <br> <br> <br> <br>
			</td> -->
			<td style="font-weight: normal;  width: 150px;  border: 0.5px solid black; width: 200px;text-align:center">
				<span style="font-weight: normal;"> Penyetor, </span> <br> <br> <br> <br>
				<span style="font-weight: normal;"> {{$dataWp->pemilik}}</span> <br>
 				<span style="font-weight: normal;"> Nama/Cap/Stempel </span> <br>
			</td>
		</tr>
	</table>

	<!-- <p style="padding: 10px; font-size: 12px; font-family: serif; border: 1px solid black; margin: 10px auto  0 auto; width: 380px; text-align: center;"> PEMBAYARAN SAH, BILA ADA TERAAN MESIN KAS REGISTER </p> -->

	<div style="padding-top: 40px; padding-left: 30px;">
		<p style="font-size: 12px; margin: 0; padding: 0;">Lembar</p>
	 	<p style="font-size: 12px; margin: 0; padding: 0;"> 1 &nbsp;&nbsp;Wajib Pajak</p>
	 	<p style="font-size: 12px; margin: 0; padding: 0;"> 2 &nbsp;&nbsp;Badan Pendapatan Daerah</p>
	 	<p style="font-size: 12px; margin: 0; padding: 0;"> 3 &nbsp;&nbsp;Bank</p>
	</div>

	<div style="margin-top:10%; font-size: 12px; border: 1px solid black; margin: 10px auto; width: auto;">
		<p style="text-align:center; padding:0px; margin: 0px;">
			<table style="border-collapse: collapse; font-size:12px; margin: 20px auto; width: 80%;">
				<thead>
					<tr>
						<th style="border:1px solid black;">No</th>
						<th style="border:1px solid black;">NTPD</th>
						<th style="border:1px solid black;">Tanggal Bayar</th>
					</tr>
				</thead>
				<tbody>
					@foreach($dataBill as $index=>$bill)
						<tr style="font-size:12 px;">
							<td style="border:1px solid black;padding: 5px;text-align:center">{{$index+1}}</td>
							<td style="border:1px solid black;padding: 5px;">{{$bill->nobukti}}</td>
							<td style="border:1px solid black;padding: 5px;text-align:center">{{date('d-m-Y', strtotime($bill->tgbayar))}}</td>
						</tr>
					@endforeach
				</tbody>
			</table>
		</p>
	</div>

</body>
</html>
