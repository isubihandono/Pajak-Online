@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-20">Formulir SKP Online</h1>
    </div>
</div>
@endsection

@section('content')
@include('common.status')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h3 style="text-align: center; font-size: 25px; padding-bottom: 50px;">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>
                    BADAN PENDAPATAN DAERAH <br>
                    <span style="font-size: 19px; margin-top: 10px; display: inline-block;">BADAN PENDAPATAN DAERAH PROVINSI DKI JAKARTA</span>
                </h3>
                <hr>
                <form action="{{url('wp/pkb/create_pelayanan_skp')}}" method="post" enctype="multipart/form-data" id="form-pelayanan">
                    @csrf
                    <!-- <tr> -->
                        <div colspan="2">
                            <input type="checkbox" name="biro_checkbox" id="biro_checkbox" value="1" onchange="toggleBiro()">
                            <label for="biro_checkbox">Kuasa / Pembeli Kendaraan</label>
                        </div>
                        
                        <div id="biro-row" style="display:none;">
                        <h4>Identitas Kuasa / Pembeli Kendaraan :</h4>
                            <div class="row klasifikasi">
                                <div class="col-md-12" style="margin-top: 9px;">
                                <tr>
                                    <td>Jenis Kuasa / Pembeli Kendaraan<span class="col-red">*</span></td>
                                    <td>
                                        <div class="input-group">
                                            <select class="form-control show-tick" id="jenis_kuasa" name="jenis_kuasa" onchange="toggleBiroJasa()">
                                                <option>--Pilih Jenis Kuasa / Pembeli Kendaraan--</option>
                                                <option value="90008001">Orang Pribadi</option>
                                                <option value="90008002">Badan</option>
                                            </select>
                                        </div>
                                        <div id="divnikkuasa" class="input-group">
                                                <label class="form-label">Nomor Induk Kependudukan (NIK) Kuasa / Pembeli Kendaraan<span class="col-red">*</span></label>
                                                <div class="form-line">
                                                    <input type="text" class="form-control" id="nik_kuasa" name="nik_kuasa" onKeyPress="return isNumberKey(event);" placeholder="NIK Kuasa / Pembeli Kendaraan" value="{{old('nik_kuasa')}}">
                                                </div>
                                            </div>
                                            <div id="divnpwpkuasa" style="display:none">
                                                <label class="form-label">Nomor Pokok Wajib Pajak (NPWP) Kuasa / Pembeli Kendaraan<span class="col-red">*</span></label>
                                                <div class="input-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" id="npwp_kuasa" name="npwp_kuasa" onKeyPress="return isNumberKey(event);" placeholder="NPWP Kuasa / Pembeli Kendaraan" value="{{old('npwp_kuasa')}}">
                                                    </div>
                                                </div>
                                            </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="150">Nama Kuasa / Pembeli Kendaraan<span class="col-red">*</span></th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="nama_kuasa" id="nama_kuasa" value="{{old('nama_kuasa')}}">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="150">Alamat Kuasa / Pembeli Kendaraan<span class="col-red">*</span></th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="alamat_kuasa" id="alamat_kuasa" maxlength="200" value="{{old('alamat_kuasa')}}">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-4">
                                                Blok Kuasa / Pembeli Kendaraan<span class="col-red">*</span>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="blok_kuasa" id="blok_kuasa" maxlength="10" value="{{old('blok_kuasa')}}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                RT Kuasa / Pembeli Kendaraan<span class="col-red">*</span>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="rt_kuasa" id="rt_kuasa" onKeyPress="return isNumberKey(event);" maxlength="3" value="{{old('rt_kuasa')}}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                RW Kuasa / Pembeli Kendaraan<span class="col-red">*</span>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="rw_kuasa" id="rw_kuasa" onKeyPress="return isNumberKey(event);" maxlength="3" value="{{old('rw_kuasa')}}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                <td>Kelurahan Kuasa / Pembeli Kendaraan<span class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="kelurahan_kuasa" id="kelurahan_kuasa" maxlength="50" value="{{old('kelurahan_kuasa')}}">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kecamatan Kuasa / Pembeli Kendaraan<span class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="kecamatan_kuasa" id='kecamatan_kuasa' maxlength="50" value="{{old('kecamatan_kuasa')}}">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kota/Kab. Adm Kuasa / Pembeli Kendaraan<span class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="kabkota_kuasa" id='kabkota_kuasa' maxlength="50" value="{{old('kabkota_kuasa')}}">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Provinsi Kuasa / Pembeli Kendaraan<span class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="provinsi_kuasa" id='provinsi_kuasa' maxlength="50" value="{{old('provinsi_kuasa')}}">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Nomor Telepon Kuasa / Pembeli Kendaraan<span class="col-red">*</span></th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="notelp_kuasa" id="notelp_kuasa" onKeyPress="return isNumberKey(event);" maxlength="13" value="{{old('notelp_kuasa')}}">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Email Kuasa / Pembeli Kendaraan</th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="email_kuasa" id="email_kuasa" value="{{old('email_kuasa')}}">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <!-- <tr>
                                    <th width="150">Merek</th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="merek" id="merek">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="150">Tipe</th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="type" id="type">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="150">Tahun Pembuatan</th>
                                    <td> 
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="thbuat" id="thbuat">
                                            </div>
                                        </div>
                                    </td>
                                </tr> -->
                                </div>
                            </div>
                        </div>
                    <!-- </tr> -->
                    <div id="wp-row">
                    <h4>I. Identitas Wajib Pajak :</h4>
                        <div class="row klasifikasi">
                            <div class="col-md-12" style="margin-top: 9px;">
                            <tr>
                                <td>Jenis Wajib Pajak<span class="col-red">*</span></td>
                                <td>
                                    <div class="input-group">
                                        <select class="form-control show-tick" id="jenis_wp" name="jenis_wp" onchange="toggleWP()" required>
                                            <option>--Pilih Jenis Wajib Pajak--</option>
                                            <option value="90008001">Orang Pribadi</option>
                                            <option value="90008002">Badan</option>
                                        </select>
                                    </div>
                                    @foreach ($objects as $object)
                                    @if(empty($object->noktp) || !$trimobj)
                                    <div id="divnikwp" class="input-group">
                                        <label class="form-label">Nomor Induk Kependudukan (NIK)<span class="col-red">*</span></label>
                                        <div class="form-line">
                                            <input type="text" class="form-control" id="nikwp" name="nikwp" onKeyPress="return isNumberKey(event);" placeholder="NIK WP" value="{{$object->noktp}}">
                                        </div>
                                    </div>
                                    @else
                                    <div id="divnikwp" class="input-group">
                                        <label class="form-label">Nomor Induk Kependudukan (NIK)<span class="col-red">*</span></label>
                                        <div class="form-line">
                                            <input type="text" class="form-control" id="nikwp" name="nikwp" onKeyPress="return isNumberKey(event);" placeholder="NIK WP" value="{{$object->noktp}}" readonly>
                                        </div>
                                    </div>
                                    @endif
                                    <div id="divnpwpwp" style="display:none">
                                        <label class="form-label">Nomor Pokok Wajib Pajak (NPWP)<span class="col-red">*</span></label>
                                        <div class="input-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" id="npwpwp" name="npwpwp" onKeyPress="return isNumberKey(event);" placeholder="NPWP WP" value="">
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </td>
                            </tr>
                            <tr>
                                <th width="150">Nama Wajib Pajak<span class="col-red">*</span></th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="nama" id="nama" value="{{$skp['nama']}}" required readonly>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th width="150">Alamat Wajib Pajak<span class="col-red">*</span></th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="alamat" id="alamat" maxlength="200" required value="{{$object->alamat}}" readonly>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-4">
                                            Blok<span class="col-red">*</span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" class="form-control" name="blok" id="blok" maxlength="10" required value="{{old('blok')}}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            RT<span class="col-red">*</span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" class="form-control" name="rt" id="rt" onKeyPress="return isNumberKey(event);" maxlength="3" required value="{{old('rt')}}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            RW<span class="col-red">*</span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" class="form-control" name="rw" id="rw" onKeyPress="return isNumberKey(event);" maxlength="3" required value="{{old('rw')}}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Provinsi<span class="col-red">*</span></td>
                                <td>
                                    <div class="input-group">
                                        <select class="form-control show-tick" id="provinsi" name="provinsi" required>
                                            <option value="31">DKI JAKARTA</option>
                                        </select>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kota/Kab. Adm<span class="col-red">*</span></td>
                                <td>
                                    <div class="input-group">
                                        <select class="form-control show-tick" id="kabkot_wp" name="kabkot_wp" onchange="get_kecamatan();" required>
                                            <option>--Pilih Kabupaten/Kota--</option>
                                            @foreach(list_kota() as $kd_dati2 => $nm_dati2)
                                            <option value="{{$kd_dati2}}">{{$nm_dati2}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kecamatan<span class="col-red">*</span></td>
                                <td>
                                    <div class="input-group">
                                        <select class="form-control show-tick" id="kecamatan_wp" name="kecamatan_wp" onchange="get_kelurahan();" required>
                                            <option value="31">--Pilih Kecamatan--</option>
                                        </select>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kelurahan<span class="col-red">*</span></td>
                                <td>
                                    <div class="input-group">
                                        <select class="form-control show-tick" id="kelurahan_wp" name="kelurahan_wp" required>
                                            <option value="31">--Pilih Kelurahan--</option>
                                        </select>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th>NOPOL<span class="col-red">*</span></th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="nopol" id="nopol" value="{{$skp['nopol']}}" required readonly>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th>Masa Pajak<span class="col-red">*</span></th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="masa_pajak" id="masa_pajak" value="{{$skp['pkblama']}}" required readonly>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th>Nomor Telepon Wajib Pajak<span class="col-red">*</span></th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="notelp" id="notelp" onKeyPress="return isNumberKey(event);" maxlength="13" required value="{{old('notelp')}}">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th>Email Wajib Pajak</th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="email" id="email" value="{{old('email')}}">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <!-- <tr>
                                <th width="150">Merek</th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="merek" id="merek">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th width="150">Tipe</th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="type" id="type">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th width="150">Tahun Pembuatan</th>
                                <td> 
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="thbuat" id="thbuat">
                                        </div>
                                    </div>
                                </td>
                            </tr> -->
                            </div>
                        </div>
                        <h4>II. Data Pendukung</h4>
                        <hr>
                        @foreach ($pendukungs as $data_pendukung)
                        <?php
                        $required = $data_pendukung->mandatory ? 'required' : '';
                        $required_span = $data_pendukung->mandatory ? '<span class="col-red">*</span>' : '';
                        $splj = !empty($data_pendukung->link_dokumen) ? '(<a href="'.url('documents/'.$data_pendukung->link_dokumen).'" target="_blank">'.$data_pendukung->keterangan_dokumen.'</a>)' : '';
                        ?>
                        <div class="row clearfix data-pendukung">
                            <div class="col-xs-3">
                                <img src="{{ asset('images/no-image.jpg') }}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung{{$data_pendukung->dokumenid}}" style="max-width: 80%; max-height: 80px; cursor: pointer;" onclick="upload_dokumen_pendukung('{{$data_pendukung->dokumenid}}');">
                                <input type="file" name="imagedokumenpendukung{{$data_pendukung->dokumenid}}" id="imagedokumenpendukung{{$data_pendukung->dokumenid}}" style="display: none;" accept="image/*;capture=camera" {{$required}} />
                            </div>
                            <div class="col-xs-9">
                                <p class="m-b-10 font-bold"> {{$data_pendukung->dokumen}} {!!$required_span!!} {!!$splj!!}</p>
                                <span id="filename-dokumen-pendukung{{$data_pendukung->dokumenid}}"> </span>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <p class="font-bold">Syarat dan Ketentuan</p>
                        </div>
                        <div class="col-md-9 col-sm-12">
                        <div style="height: 200px; overflow-y: scroll; font-size: 11px; text-align: justify;">
                            <p>
                                BERDASARKAN PERMOHONAN AKUN PAJAK ONLINE YANG SAYA AJUKAN DAN DATA/INFORMASI/ KETERANGAN YANG TELAH SAYA ISI SERTA JELASKAN DALAM FORMULIR REGISTRASI APLIKASI PAJAK ONLINE (UNTUK SELANJUTNYA DISEBUT SEBAGAI DATA), MAKA DENGAN INI SAYA MENYATAKAN SEBAGAI BERIKUT: <br>
                                <ol>
                                    <li>BAHWA SAYA MEMBERIKAN DATA DALAM KEADAAN SEHAT JASMANI DAN ROHANI DAN TIDAK DALAM KONDISI DIPAKSA;</li>
                                    <li>BAHWA SAYA ADALAH ORANG YANG BERHAK DAN BERWENANG DALAM MEMBERIKAN DATA;</li>
                                    <li>BAHWA DATA ADALAH BENAR DAN SAH DAN DAPAT DIPERTANGGUNGJAWABKAN KEBENARAN DAN KESAHIANNYA;</li>
                                    <li>BAHWA TANAH YANG DIMOHONKAN TIDAK ADA PERMASALAHAN DAN TIDAK DALAM SENGKETA KEPEMILIKAN DENGAN PIHAK MANAPUN, BAIK SENGKETA TERHADAP SUBYEK PEMEGANG HAK, MAUPUN OBYEK HAK, TANDA-TANDA BATAS ATAU TANAMAN/BANGUNAN YANG ADA DIATAS TANAH TERSEBUT;</li>
                                    <li>BAHWA AKAN MENGIKUTI SEMUA KETENTUAN YANG ADA PADA PELAYANAN YANG DIBERIKAN;</li>
                                    <li>BAHWA DATA TIDAK MELANGGAR PERATURAN PERUNDANG-UNDANGAN YANG BERLAKU;</li>
                                    <li>BAHWA DATA TELAH DIISI DENGAN CARA DAN PROSEDUR YANG BENAR DAN TIDAK TERJADI KESALAHAN APAPUN TERMASUK TETAPI TIDAK TERBATAS ATAS KESALAHAN PENULISAN, DALAM BENTUK DAN CARA APAPUN;</li>
                                    <li>BAHWA SAYA MENYADARI BAHWA APAPUN YANG DIKELUARKAN OLEH INSTANSI YANG DIMOHON BERDASARKAN PERMOHONAN DENGAN DATA INI (TERMASUK TETAPI TIDAK TERBATAS KEPADA INFORMASI, KETERANGAN, PENJELASAN, SURAT, SURAT KETERANGAN, SURAT KEPUTUSAN, SURAT PERSETUJUAN), TIDAK MEMBERIKAN HAK, KEWENANGAN, REKOMENDASI, PERSETUJUAN APAPUN KECUALI APA YANG BENAR-BENAR DISEBUTKAN DALAM SURAT KETERANGAN, SURAT KEPUTUSAN, SURAT PERSETUJUAN DAN/ATAU DALAM BENTUK APAPUN YANG DIBERIKAN OLEH INSTANSI DAN DAPAT DIBUKTIKAN DENGAN CARA-CARA YANG DIAKUI OLEH ATURAN PERUNDANG-UNDANGAN YANG BERLAKU SEBAGAI HASIL/AKIBAT DARI PERMOHONAN BERDASARKAN DATA;</li>
                                    <li>BAHWA SAYA TIDAK DAPAT MENCABUT, MENAMBAH, MENGURANGI, MENGUBAH, DAN/ATAU MEMODIFIKASI APAPUN DAN DALAM BENTUK APAPUN DATA, KECUALI DENGAN PERSETUJUAN KEPALA INSTANSI KEPADA SIAPA PERMOHONAN BERDASARKAN DATA INI DITUJUKAN;
                                    <li>BAHWA SAYA BERSEDIA MENANGGUNG BIAYA, PENGELUARAN, RETRIBUSI, PAJAK DAN ATAU BENTUK DAN HARGA BERAPAPUN YANG DIBEBANKAN KEPADA SAYA SEBAGAI AKIBAT DARI DIBERIKANNYA DATA DAN/ATAU PERNYATAAN INI;</li>
                                    <li>DALAM HAL DAN KONDISI APAPUN TERNYATA DARI ANGKA [1] SAMPAI DENGAN [10] PERNYATAAN TERSEBUT DAPAT DIBUKTIKAN SEBALIKNYA OLEH SIAPAPUN, MAKA SAYA BERSEDIA BERTANGGUNGJAWAB DAN BERSEDIA MENERIMA SANKSI HUKUMAN APAPUN YANG DIBEBANKAN KEPADA SAYA BERDASARKAN HUKUM /KEPUTUSAN PERADILAN/PERATURAN YANG BERLAKU DAN BERSEDIA MENANGGUNG DAN MELEPASKAN BEBAN/TANGGUNGJAWAB YANG DIBEBANKAN KEPADA SETIAP APARATUR NEGARA DAN/ATAU STAF/PEKERJA DIMANA INSTANSI KEPADA SIAPA PERMOHONAN INI SAYA TUJUKAN, SEBAGAI AKIBAT TIDAK TERBUKTINYA ANGKA [1] SAMPAI DENGAN [6] DARI PERNYATAAN SAYA TERSEBUT DI ATAS BERDASARKAN HUKUM/KEPUTUSAN PERADILAN/PERATURAN PERUNDANG-UNDANGAN YANG TERJADI SEBAGAI AKIBATNYA;</li>
                                    <li>BADAN PENDAPATAN DAERAH PROVINSI DKI JAKARTA TIDAK BERTANGGUNG JAWAB ATAS PIHAK-PIHAK YANG DIRUGIKAN SEBAGAI AKIBAT TIDAK TERBUKTINYA ANGKA [1] SAMPAI DENGAN [11] DARI PERNYATAAN SAYA TERSEBUT DI ATAS;</li>
                                </ol>
                            </p>
                        </div>
                            <input type="checkbox" name="agree" class="filled-in" id="agree" required>
                            <label for="agree">Saya setuju dengan pernyataan diatas <span style="color: red;">*</span></label>
                        </div>
                    </div>
                    <div class="col-red">
                        <p>Catatan:</p>
                        <ul style="list-style: none;">
                            <li>1. * Wajib diisi</li>
                            <li>2. Surat Pernyataan dilengkapi dengan materai</li>
                        </ul>
                    </div>
                    <hr>
                    <a href="/wp/pkb" class="btn btn-lg bg-red waves-effect">Kembali</a>
                    <input id="submit" type="submit" class="btn btn-lg bg-blue waves-effect pull-right" value="Simpan">
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Loader Modal -->
<div class="modal fade" id="modal-loader" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{asset('images/loader.gif')}}"><br>
                Mohon Menunggu.. <br>
                Sedang Mengunggah Dokumen dan Menyimpan Data..
            </div>
        </div>
    </div>
</div>

<!-- Alert Hack -->
<div class="modal fade" id="modal-alert" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{asset('images/warning.png')}}"><br>
                <h3>Perhatian!</h3>
                <p>"Kolom bertanda (<span class="col-red">*</span>) harus diisi!"</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<!-- DateTime Picker -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
@endpush


@push('script')
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<!-- Moment Plugin JS -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<!-- DateTime Picker -->
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<script>
    function get_kecamatan() {
        var kd_dati2 = $('#kabkot_wp').val();
        $.ajax({
            type: "POST",
            data: {
                kd_dati2: kd_dati2,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kecamatan')}}",
            success: function(data) {
                console.log(data);
                $('#kecamatan_wp').html(data);
                $('#kecamatan_wp').selectpicker('refresh');
                get_kelurahan();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function get_kelurahan() {
        var kd_dati2 = $('#kabkot_wp').val();
        var kd_kecamatan = $('#kecamatan_wp').val();
        $.ajax({
            type: "POST",
            data: {
                kd_dati2: kd_dati2,
                kd_kecamatan: kd_kecamatan,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kelurahan')}}",
            success: function(data) {
                $('#kelurahan_wp').html(data);
                $('#kelurahan_wp').selectpicker('refresh');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function upload_dokumen_pendukung(id) {
        $("#imagedokumenpendukung" + id).trigger("click");
        $("#imagedokumenpendukung" + id).change(function() {
            readURL(this, id)
        })
    }

    $(function() {
        $('#tgl_penyerahan').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            clearButton: true,
            weekStart: 1,
            time: false
        });

        $('#nik_kuasa').inputmask('99.99.99.999999.9999', { placeholder: '__.__.__.______.____' });
        $('#npwp_kuasa').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });
        $('#nikwp').inputmask('99.99.99.999999.9999', { placeholder: '__.__.__.______.____' });
        $('#npwpwp').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });
        $('#nikpembeli').inputmask('99.99.99.999999.9999', { placeholder: '__.__.__.______.____' });
        $('#npwppembeli').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });

        $('#form-pelayanan').validate({
            ignore: "",
            highlight: function (input) {
                console.log(input);
                $(input).parents('.form-line').addClass('error');
            },
            unhighlight: function (input) {
                $(input).parents('.form-line').removeClass('error');
            },
            errorPlacement: function (error, element) {
                $(element).parents('.input-group').append(error);
                $(element).parents('.form-group').append(error);
            },
            invalidHandler: function(event, validator) {
                $('#modal-alert').modal('show');
            },
            submitHandler: function(form){
                $('#modal-loader').modal({backdrop: 'static', keyboard: false});
                form.submit();
            }
        });

        get_kecamatan();
        get_kelurahan();
    });

    function readURL(input, id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                filename = $('#imagedokumenpendukung' + id).val();
                var parts = filename.split('.');
                var ext = parts[parts.length - 1];
                if (!isImage(ext)) {
                    alert('file yang di input tidak betul.')
                    $('#imagedokumenpendukung' + id).val('');
                    $('#display-image-dokumen-pendukung' + id).attr('src', "{{asset('images/no-image.jpg')}}");
                } else {
                    if (input.files[0].size > 1048576) {
                        swal("Perhatian", "File yang di input tidak boleh lebih dari 1MB.", "error");
                    } else {
                        if (ext == 'xls' || ext == 'xlsx') {
                            $('#display-image-dokumen-pendukung' + id).attr('src', "{{asset('images/excel.png')}}");
                        } else if (ext == 'pdf') {
                            $('#display-image-dokumen-pendukung' + id).attr('src', "{{asset('images/pdf.png')}}");
                        } else {
                            $('#display-image-dokumen-pendukung' + id).attr('src', e.target.result);
                        }
                        filename = $('#imagedokumenpendukung' + id).val();
                        $('#filename-dokumen-pendukung' + id).html(filename);
                    }
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function isNumberKey(evt)
    {
        var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;

        return true;
    }

    function isImage(ext) {
        switch (ext.toLowerCase()) {
            case 'jpg':
            case 'jpeg':
            // case 'gif':
            // case 'bmp':
            case 'png':
            case 'pdf':
            case 'xls':
            case 'xlsx':
            //etc
            return true;
        }
        return false;
    }

    function toggleBiroJasa() {
        let jnsBiroJasa = $("#jenis_kuasa").val();
        $('#divnikkuasa').show();
        $('#divnpwpkuasa').hide();
        if(jnsBiroJasa == '90008001') {
            $('#nik_kuasa').prop('required',false);
            $('#npwp_kuasa').prop('required',false);
        } else {
            $('#divnikkuasa').hide();
            $('#divnpwpkuasa').show();
            $('#nik_kuasa').prop('required',false);
            $('#npwp_kuasa').prop('required',false);
        };
    }

    function toggleWP() {
        let jnsWP = $("#jenis_wp").val();
        $('#divnikwp').show();
        $('#divnpwpwp').hide();
        if(jnsWP == '90008001') {
            $('#nikwp').prop('required',true);
            $('#npwpwp').prop('required',false);
        } else {
            $('#divnpwpwp').show();
            $('#divnikwp').hide();
            $('#nikwp').prop('required',false);
            $('#npwpwp').prop('required',true);
        };
    }

    function toggleBiro(){
        var isBiro = $('#biro_checkbox').is(':checked');
        
        if(isBiro){
            $('#biro-row').show();
            $('#wp-row').show();
        } else {
            $('#biro-row').hide();
            $('#wp-row').show();
        }
    }

</script>
@endpush