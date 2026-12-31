<!DOCTYPE html>
<html>
<head>
	<title>Bukti Bayar</title>
	<style type="text/css">
    body {
        font-family: 'DejaVuSans';
    }
    p {
        font-size: 11px;
    }
    small {
        font-size: 8px;
        font-weight: normal;
    }
    h4 {
        font-size: 14px;
    }
    h5 {
        font-size: 13px;
    }
    @page {
        header: page-header;
        footer: page-footer;
        margin-top: 0.5cm;
        margin-bottom: 0.5cm;
        margin-left: 0.5cm;
        margin-right: 0.5cm;
    }
    .innertable {
        width: 100%;
    }
    .innertable th {
        font-weight: bold;
        text-align: center;
        border: 0px;
    }
    .innertable td {
        font-size: 11px;
        padding: 0px;
        vertical-align: top;
        border: 0px;
    }
    .table {
        width: 100%;
        border-collapse: collapse;
    }
    .table th {
        font-weight: bold;
        text-align: center;
    }
    .table td, .table th {
        font-size: 11px;
        padding: 5px;
        vertical-align: middle;
        border: solid 1px black;
    }
    .notable {
        width: 100%;
        border-collapse: collapse;
    }
    .notable td {
        font-size: 11px;
        padding: 2px;
        vertical-align: middle;
    }
    .smalltable {
        width: 100%;
        border-collapse: collapse;
    }
    .smalltable td {
        font-size: 7px;
        padding: 2px;
        vertical-align: middle;
    }
    .text-center {
    	text-align: center;
    }
    .text-right {
    	text-align: right;
    }
    .text-left {
    	text-align: left;
    }
    .text-justify {
    	text-align: justify;
    }
</style>
</head>
<body>
	@foreach(buktibayar_rangkap() as $lembar => $untuk)
	<table class="table">
		<tr>
			<td class="text-center" rowspan="2" width="130">
				<img src="{{public_path('images/jakarta.png')}}" style="width: 70px;">
			</td>
			<td class="text-center">
				<h5>SURAT SETORAN PAJAK DAERAH<br>
                BEA PEROLEHAN HAK ATAS TANAH DAN BANGUNAN</h5>
                <h4>(SSPD - BPHTB)</h4>
			</td>
			<td class="text-center" rowspan="2" width="150">
				{{$mbayarpajak->bphtb->kodedaftar}}<br><br>
				<strong>{{$lembar}}</strong><br>
				<small>{{$untuk}}</small>
			</td>
		</tr>
		<tr>
			<td class="text-center">BERFUNGSI SEBAGAI SURAT PEMBERITAHUAN PAJAK DAERAH (SPTPD)</td>
		</tr>
		<tr>
			<td colspan="3">
				<b>BADAN PENDAPATAN DAERAH PROVINSI DKI JAKARTA:</b>
			</td>
		</tr>
		<tr>
			<td colspan="3">
				<b>PERHATIAN:</b> Bacalah petunjuk pengisian pada halaman belakan lembar ini terlebih dahulu.
			</td>
		</tr>
		<tr>
			<td colspan="3">
				<table class="innertable">
					<tr>
						<td width="20">
							A.
						</td>
						<td>
							<table class="notable">
								<tr>
									<td width="140">1. Nama Wajib Pajak</td>
									<td colspan="5">: <b>{{$mbayarpajak->bphtb->namawp}}</b></td>
								</tr>
								<tr>
									<td>2. NPWP (Badan)</td>
									<td colspan="5">: <b>{{$mbayarpajak->bphtb->npwpwp}}</b></td>
								</tr>
								<tr>
									<td>3. NIK (Perorangan)</td>
									<td colspan="5">: <b>{{$mbayarpajak->bphtb->nikwp}}</b></td>
								</tr>
								<tr>
									<td>4. Alamat Wajib Pajak</td>
									<td colspan="5">: <b>{{$mbayarpajak->bphtb->alamatwp}}</b></td>
								</tr>
								<tr>
									<td>5. Kelurahan/Desa</td>
									<td>: <b>{{$mbayarpajak->bphtb->kelurahanwp}}</b></td>
									<td width="90">6. Kecamatan</td>
									<td colspan="3">: <b>{{$mbayarpajak->bphtb->kecamatanwp}}</b></td>
								</tr>
								<tr>
									<td>7. Kabupaten/Kota</td>
									<td width="240">: <b>{{$mbayarpajak->bphtb->kotawp}}</b></td>
									<td width="60">8. RT/RW</td>
									<td>: <b>{{$mbayarpajak->bphtb->rtwp}}</b>/<b>{{$mbayarpajak->bphtb->rwwp}}</b></td>
									<td width="90">9. Kode Pos</td>
									<td>: <b>{{$mbayarpajak->bphtb->kdposwp}}</b></td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td colspan="3">
				<table class="innertable">
					<tr>
						<td width="20">
							B.
						</td>
						<td>
							<table class="notable">
								<tr>
									<td width="200">1. Nomor Objek Pajak (NOP) PBB</td>
									<td colspan="3">: <b>{{$mbayarpajak->bphtb->nop}}</b></td>
								</tr>
								<tr>
									<td>2. Letak tanah dan atau bangunan</td>
									<td colspan="3">: <b>{{$mbayarpajak->bphtb->alamatop}}</b></td>
								</tr>
								<tr>
									<td>3. Kelurahan/Desa</td>
									<td width="240">: <b>{{kelurahan($mbayarpajak->bphtb->kddati2op, $mbayarpajak->bphtb->kdkecamatanop, $mbayarpajak->bphtb->kdkelurahanop)}}</b></td>
									<td width="90">4. Kecamatan</td>
									<td>: <b>{{kecamatan($mbayarpajak->bphtb->kddati2op, $mbayarpajak->bphtb->kdkecamatanop)}}</b></td>
								</tr>
								<tr>
									<td>5. Kabupaten/Kota</td>
									<td>: <b>{{kota($mbayarpajak->bphtb->kddati2op)}}</b></td>
									<td width="60">6. RT/RW</td>
									<td>: <b>{{$mbayarpajak->bphtb->rtop}}</b>/<b>{{$mbayarpajak->bphtb->rwop}}</b></td>
								</tr>
								<tr>
									<td colspan="4">7. Jenis Perolehan hak atas tanah dan bangunan : <b>{{jenisperolehan($mbayarpajak->bphtb->jenisperolehanbphtbid)}}</b></td>
								</tr>
								<tr>
									<td>8. Nomor Sertifikat</td>
									<td colspan="3">: <b>{{$mbayarpajak->bphtb->nosertifikat}}</b></td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td colspan="3">
				<table class="innertable">
					<tr>
						<td width="20">
							C.
						</td>
						<td>
							PERHITUNGAN BPHTB TERUTANG<br>
							1. Harga transaksi / Nilai pasar <small>(diisi luas tanah dan atau bangunan yang hak nya diperoleh) : </small> Rp. <b>{{fnumber($mbayarpajak->bphtb->nilaipasar)}}</b><br>
							&emsp;&nbsp;a. Luas Bumi : <b>{{$mbayarpajak->bphtb->luastanah}}</b>m<sup>2</sup><br>
							&emsp;&nbsp;b. Luas Bangunan : <b>{{$mbayarpajak->bphtb->luasbangunan}}</b>m<sup>2</sup><br>
							2. Dalam hal harga transaksi tidak diketahui/tidak jelas/tidak rendah dari NJOP, maka : <br>
							<table class="table">
								<tr>
									<th width="20%">Uraian</th>
									<th width="25%">Luas<br><small>(Diisi luas tanah dan atau bangunan yang haknya diperoleh)</small></th>
									<th width="30%">NJOP PBB/m<sup>2</sup><br><small>(Diisi berdasarkan SPPT PBB tahun terjadinya perolehan hak/tahun ........)</small></th>
									<th width="25%">Luas x NJOP PBB/m<sup>2</sup></th>
								</tr>
								<tr>
									<td>Tanah (Bumi)</td>
									<td class="text-right"><b>{{$mbayarpajak->bphtb->luastanah}}</b>m<sup>2</sup></td>
									<td>Rp. <b>{{fnumber($mbayarpajak->bphtb->njoptanah)}}</b></td>
									<td>Rp. <b>{{fnumber($mbayarpajak->bphtb->luastanah * $mbayarpajak->bphtb->njoptanah)}}</b></td>
								</tr>
								<tr>
									<td>Bangunan</td>
									<td class="text-right"><b>{{$mbayarpajak->bphtb->luasbangunan}}</b>m<sup>2</sup></td>
									<td>Rp. <b>{{fnumber($mbayarpajak->bphtb->njopbangunan)}}</b></td>
									<td>Rp. <b>{{fnumber($mbayarpajak->bphtb->luasbangunan * $mbayarpajak->bphtb->njopbangunan)}}</b></td>
								</tr>
								<tr>
									<td colspan="3" style="border: 0px;" class="text-right">NJOP PBB</td>
									<td>Rp. <b>{{fnumber($mbayarpajak->bphtb->njoptotal)}}</b></td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td colspan="3">
				<table class="innertable">
					<tr>
						<td width="20">
							D.
						</td>
						<td>
							PENGHITUNGAN BPHTB <small>(Hanya diisi berdasarkan penghitungan wajib pajak)</small>
							<table class="table">
								<tr>
									<td colspan="2">Nilai Perolehan Objek Pajak (NPOP)</td>
									<th width="20">1</th>
									<td width="200">Rp. <b>{{fnumber($mbayarpajak->bphtb->npop)}}</b></td>
								</tr>
								<tr>
									<td colspan="2">Nilai Perolehan Objek Pajak Tidak Kena Pajak (NPOPTKP)</td>
									<th>2</th>
									<td>Rp. <b>{{fnumber($mbayarpajak->bphtb->npoptkp)}}</b></td>
								</tr>
								<tr>
									<td colspan="2">Nilai Perolehan Objek Pajak Kena Pajak (NPOPKP)</td>
									<th>3</th>
									<td>Rp. <b>{{fnumber($mbayarpajak->bphtb->npopkp)}}</b></td>
								</tr>
								<tr>
									<td colspan="2">Bea Perolehan Hak atas Tanah dan Bangunan yang terutang</td>
									<th>4</th>
									<td>Rp. <b>{{fnumber($mbayarpajak->bphtb->bphtb_terutang)}}</b></td>
								</tr>
								<tr>
									<td colspan="2">Pengenaan 50% karena waris/hibah wasiat/pemberian hak pengelolaan</td>
									<th>5</th>
									<td>Rp. <b>{{fnumber($mbayarpajak->bphtb->nilai_pengenaan)}}</b></td>
								</tr>
								<tr>
									<td colspan="2">Bea Perolehan Hak atas Tanah dan Bangunan yang harus dibayar</td>
									<th>6</th>
									<td>Rp. <b>{{fnumber($mbayarpajak->bphtb->nilaibphtb)}}</b></td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td colspan="3">
				<table class="innertable">
					<tr>
						<td width="20">
							E.
						</td>
						<td>
							Jumlah Setoran Berdasarkan
							<table class="notable">
								<tr>
									<td width="15"><input type="checkbox" checked="checked"></td>
									<td colspan="2">a. Penghitungan Wajib Pajak</td>
								</tr>
								<tr>
									<td><input type="checkbox"></td>
									<td>b. SPTD / SKPDKB / SKPDKB *)</td>
									<td>Nomor: _____________________ Tanggal : ______________________</td>
								</tr>
								<tr>
									<td><input type="checkbox"></td>
									<td>c. Pengurangan dihitung sendiri karena</td>
									<td>____% Berdasarkan Peraturan KDH No. _________</td>
								</tr>
								<tr>
									<td><input type="checkbox"></td>
									<td colspan="2">d. </td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td colspan="3">
				<table class="innertable">
					<tr>
						<td style="border-right: solid 1px black;" width="50%">
							JUMLAH YANG DISETOR (dengan angka) Rp. <b>{{fnumber($mbayarpajak->dbayarpajak->nilai)}}</b><br>
							Dengan Huruf : <b>{{terbilang($mbayarpajak->dbayarpajak->nilai, 'rupiah')}}</b>
						</td>
						<th>
							<br>Untuk disetorkan ke rekening KAS UMUM DAERAH<br><br>
							___ ___ ___ ___ ___<br>&nbsp;
						</th>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td colspan="3">
				<table class="smalltable text-center">
					<tr>
						<td width="20%">
							JAKARTA, <b> {{fdate($mbayarpajak->pembayaran->tgl_pembayaran_sppt)}}</b> <br>
							WAJIB PAJAK/PENYETOR<br><br><br>
							<u>{{$mbayarpajak->bphtb->namawp}}</u><br>
							Nama lengkap dan tanda tangan
						</td>
						<td width="23%">
							MENGETAHUI :<br>
							PPAT/NOTARIS<br><br><br>
							@if($mbayarpajak->bphtb->ppat)
							<u>{{$mbayarpajak->bphtb->nm_ppat}}</u>
							@else
							______________________________________
							@endif
							<br>
							Nama lengkap, stempel dan tanda tangan
						</td>
						<td width="29%">
							DITERIMA OLEH TEMPAT PEMBAYARAN PBHTB<br>
							WAJIB PAJAK/PENYETOR<br><br><br>
							<u>{{$mbayarpajak->pembayaran->bank->nm_bank}}</u><br>
							NTPD: {{$mbayarpajak->pembayaran->kd_pengesahan}}
						</td>
						<td width="28%" align="left">
							<table width="100%" style="border-collapse: collapse;">
								<tr>
									<td>
										<img src="{{public_path('images/bprd_b.png')}}" height="50">
									</td>
									<td>
										Ditandatangani Secara Elektronik Oleh:<br><br>
										<span><u><b>{{strtoupper($mbayarpajak->bphtb->petugas_sign->nama)}}</b></u><br>
										NIP. {{strtoupper($mbayarpajak->bphtb->petugas_sign->nik)}}<br></span>
										<strong>BADAN PENDAPATAN DAERAH<br>
										PROVINSI DKI JAKARTA</strong>
									</td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td colspan="3">
				<table class="smalltable">
					<tr>
						@if ($mbayarpajak->bphtb->statuswp == 1)
						<td width="150">
							<img src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(100)->generate('https://bprd.jakarta.go.id/api/pdf/ebphtb/'.$mbayarpajak->bphtb->nikwp.'depepe/buktibayar_'.$mbayarpajak->bphtb->kodedaftar.'.pdf')) !!}" style="height: 50px;">
							<!-- <img src="{{public_path('images/logo.png')}}" style="margin-left:50px; height: 36px; padding:7px;" class="img-responsive"> -->
						</td>
						@else
						<td width="150">
							<img src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(100)->generate('https://bprd.jakarta.go.id/api/pdf/ebphtb/'.$mbayarpajak->bphtb->npwpwp.'depepe/buktibayar_'.$mbayarpajak->bphtb->kodedaftar.'.pdf')) !!}" style="height: 50px;">
							<!-- <img src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(100)->generate(config('bprd.site_url').'/pembayaran/bphtb/buktibayar/'.$mbayarpajak->bphtb->kodedaftar)) !!}" style="height: 50px;"> -->
							<!-- <img src="{{public_path('images/logo.png')}}" style="margin-left:50px; height: 36px; padding:7px;" class="img-responsive"> -->
						</td>
						@endif
						<td>
							✔️ UU ITE No 11 Tahun 2008 Pasal 5 ayat 1<br>
							&emsp;"<i>Informasi Elektronik dan/atau Dokumen Elektronik dan/atau hasil cetaknya merupakan alat bukti hukum yang sah.</i>"<br>
							✔️ Dokumen ini telah ditandatangani secara elektronik menggunakan <b>sertifikat elektronik</b> yang diterbitkan <b>BSrE</b><br>
							✔️ Surat ini dapat dibuktikan keasliannya dengan menscan kode QR pada dokumen sspd bphtb ini dan informasi akan ditampilkan dalam browser.
						</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>
	@if($lembar != 'Lembar 6')
	<pagebreak>
	@endif
	@endforeach
</body>
</html>
