@extends('layouts.homebsb')
@section('title')
    <div class="row clearfix">
        <div class="col-md-12 m-b-0">
            <h1 class="font-20">Formulir Tambah Permohonan Pelayanan</h1>
        </div>
    </div>
@endsection

@section('content')
<div class="alert bg-orange alert-dismissible" role="alert">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
            aria-hidden="true">×</span></button>
    <h4><i class="icon fa fa-exclamation-triangle"></i> Permohonan yang diajukan pada hari libur akan diproses pada hari kerja</h4>
</div>
<!-- Basic Examples -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                    <h3 style="text-align: center; font-size: 25px; padding-bottom: 50px;">PEMERINTAH PROPINSI DAERAH KHUSUS
                        IBUKOTA JAKARTA<br>
                        BADAN PENDAPATAN DAERAH <br>
                        <span style="font-size: 19px; margin-top: 10px; display: inline-block;">BADAN PENDAPATAN DAERAH
                            PROVINSI DKI JAKARTA</span>
                    </h3>
                    <h4 style="text-align: center;">Nomor Pelayanan :
                        <span style="text-align: center; font-size: 18px; margin-top: 10px; display: inline-block;"
                            name="no_pelayanan" id="no_pelayanan"></span>
                    </h4>
                    <hr>
                <form action="{{ url('wp/'.$slug.'/simpan_pelayanan_sp2d') }}" enctype="multipart/form-data" method="post" id="addbphtb">
                @csrf

                <h4>I. Pilih Jenis Pajak :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                            <tr>
                                <td>Jenis Pajak <span class="col-red">*</span></td>
                                <td>
                                    <div class="input-group">
                                        <!-- <select name="jenispajakid" class="form-control show-tick"
                                            onchange="jenis_pajak_change_handler(this);" id="jenispajakid">
                                            <option selected value="">--- Pilih Jenis Pajak ---</option>
                                            @if (count($jenisPajak))
                                                @foreach ($jenisPajak as $pajak)
                                                    <option value="{{ $pajak->jns_pajak }}">{{ $pajak->jns_pajak }}
                                                        -
                                                        {{ $pajak->nama_pajak }}</option>
                                                @endforeach
                                            @endif
                                        </select> -->
                                        <select name="jenispajakid" class="form-control show-tick" onchange="jenis_pajak_change_handler(this);" id="jenispajakid">
                                            @if(count($jenisPajak))
                                                @foreach($jenisPajak as $pajak)
                                                    @php
                                                        $namaPajak = DB::table('REF_JENIS_PAJAK_CT')->where('jns_pajak', $pajak->jns_pajak)->first();
                                                        $namaPajak = $namaPajak->nama_pajak;
                                                    @endphp
                                                    <option value="{{$pajak->jns_pajak}}"> {{$pajak->jns_pajak}} - {{$namaPajak}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </td>
                            </tr>
                        </div>
                    </div>

                <h4>II. Pilih Jenis Pelayanan :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                            <tr>
                                <td>Jenis Pelayanan <span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <!-- <select name="pelayananid" class="form-control show-tick"
                                                onchange="jenis_pelayanan_change_handler_new(this);"
                                                id="pelayananid">
                                                    <option value="">--- Pilih Jenis Pelayanan ---</option>
                                                    @if(count($jenis_pelayanan))
                                                        @foreach($jenis_pelayanan as $pelayanan)
                                                            <option value="{{$pelayanan->id_jns_pelayanan}}">{{$pelayanan->nama}}</option>
                                                        @endforeach
                                                    @endif
                                            </select> -->

                                            <select name="pelayananid" class="form-control show-tick" id="pelayananid" onchange="jenis_pelayanan_change_handler_new(this);" required>
                                                <option value="">--- Pilih Jenis Pelayanan ---</option>
                                                @if(count($jenis_pelayanan))
                                                    @foreach($jenis_pelayanan as $pelayanan)
                                                        <option value="{{$pelayanan->id_jns_pajak.'|'.$pelayanan->urut.'|'.$pelayanan->id_jns_pelayanan.'|'}}">{{$pelayanan->nama}}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </div>
                    </div>

                <h4>III. Pilih Jenis Sub Pelayanan :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                            <tr>
                                <td>Jenis Sub Pelayanan <span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <select name="pelayanansubid" class="form-control show-tick"
                                                onchange="jenis_pelayanan_change_handler(this);"
                                                id="pelayanansubid" required>
                                                <option value="">--- Pilih Jenis Sub Pelayanan ---</option>
                                            </select>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                            <div id="templatespopsp2d">
                                <tr>
                                    <td> <span class="col-red">Unduh Template SPOP </span></td>
                                    <td>
                                        <div>
{{--                                            <a target="blank" id="btnYoutube">--}}
{{--                                                <span class="col-blue">Panduan</span>--}}
{{--                                            </a>--}}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group">
                                            <a id="btndownloadspolspop" href="{{url('')}}" target="blank" class="btn btn-primary">Unduh Template</a>
                                        </div>
                                    </td>
                                </tr>
                            </div>
                        </div>
                    </div>

                <!-- SUBJEK PAJAK -->
                <h4>IV. Identitas Wajib Pajak (data Inputan sesuaikan dengan data lampiran) :</h4>
                    <div>
                        <div class="row">
                            <label class="col-md-12 control-label">
                                <h5>Silahkan masukan NIK / NPWP untuk menambah Subjek Pajak :</h5>
                            </label>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <label for="jenis">Jenis</label>
                            </div>
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="statuswp" id="gridRadios1" value="1" checked>
                                            <label class="form-check-label" for="gridRadios1">
                                            Orang Pribadi
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="statuswp" id="gridRadios2" value="2">
                                            <label class="form-check-label" for="gridRadios2">
                                            Badan
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="nikinput">
                            <label class="form-label nikinput">Nomor Induk Kependudukan (NIK) Wajib Pajak </label>
                            <div class="row clearfix">
                                <div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <div class="form-line">
                                            <input type="text" maxlength="16" class="form-control" name="nikwp" id="nikwp" id="nikwp" placeholder="Nomor Induk Kependudukan (NIK) Wajib Pajak" >
                                            </div>
                                            <img src="{{asset('images/loads.gif')}}" id="loadwp-nik" style="display: none;">
                                            <label id="nikwp-error" class="error" for="nikwp" style="display: none;"></label>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <button class="btn btn-primary waves-effect" type="button" onclick="checkDataWP('nik');">CARI</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="npwp">
                            <label class="form-label">Nomor Pokok Wajib Pajak (NPWP) Wajib Pajak </label>
                            <div class="row clearfix">
                                <div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <div class="form-line">
                                            <input type="text" class="form-control" name="npwpwp" id="npwpwp" onKeyPress="return isNumberKey(event);" placeholder="Nomor Pokok Wajib Pajak (NPWP) Wajib Pajak" >
                                            </div>
                                            <img src="{{asset('images/loads.gif')}}" id="loadwp-npwp" style="display: none;">
                                            <label id="npwpwp-error" class="error" for="npwpwp" style="display: none;"></label>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <button class="btn btn-primary waves-effect" type="button" onclick="checkDataWP('npwp');">CARI</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered" id="table-subjek" width="100%">
                                    <thead>
                                    <tr class="thead-light">
                                        <th width="20%" style="text-align:center">NIK/NPWP</th>
                                        <th width="24%" style="text-align:center">Nama</th>
                                        <th width="45%" style="text-align:center">Alamat</th>
                                        <th width="11%" style="text-align:center">Aksi</th>
                                    </tr>
                                    </thead>
                                    <tbody id="niknpwpshow">
                                    </tbody>
                                </table>
                            </div>
                            <input type="text" name="nama_penjual_ktp" id="nama_penjual_ktp" hidden>
                            <input type="text" name="alamat_penjual_ktp" id="alamat_penjual_ktp" hidden>
                            <input type="text" name="rt_penjual_ktp" id="rt_penjual_ktp" hidden>
                            <input type="text" name="rw_penjual_ktp" id="rw_penjual_ktp" hidden>
                            <input type="text" name="kelurahan_penjual_ktp" id="kelurahan_penjual_ktp" hidden>
                            <input type="text" name="kecamatan_penjual_ktp" id="kecamatan_penjual_ktp" hidden>
                            <input type="text" name="kabkot_penjual_ktp" id="kabkot_penjual_ktp" hidden>
                            <input type="text" name="provinsi_penjual_ktp" id="provinsi_penjual_ktp" hidden>
                            <input type="text" name="kdpos_penjual_ktp" id="kdpos_penjual_ktp" hidden>
                        </div>
                    </div>
                    <hr>

                <!-- OBJEK PAJAK -->
                <h4>V. Data Objek Pajak :</h4>
                    <br>
                    <div>
                        <!-- mutasi milik pelayanan yang memiliki id_pelayanan_det = 500200 atau semua sp2d yang berakhiran x002 -->
                        <div id="mutasi" style="display:none;">
                            <label class="form-label mutasi">NOPD (Nomor Objek Pajak Daerah)</label>
                            <button type="button" class="btn btn-primary" data-toggle="tooltip" style="padding: 1px 6px" data-placement="right"
                                    title=" NOPD adalah nomor yang diberikan kepada objek pajak sebagai sarana dalam administrasi perpajakan.">
                                    ?
                                </button>
                            <div class="row clearfix">
                                <div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <div class="form-line">
                                            <input type="text" class="form-control only-number" name="nopd" id="nopd" maxlength="50" placeholder="NOPD">
                                            </div>
                                            <img src="{{ asset('images/loads.gif') }}" style="display: none" id="loader-nopd">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <button class="btn btn-primary waves-effect" type="button" onclick="set_nopd($('#nopd').val())">CARI</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label kawasan">Nama</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="nama_op" id="nama_op" maxlength=50 readonly>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label kawasan">Kawasan</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="kawasan" id="kawasan" maxlength=50 readonly>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label jalan">Jalan <span class="col-red">*</span></label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="jalan2" id="jalan2"  readonly>
                                </div>
                            </div>

                            <div class="row clearfix">
                                <div class="col-xs-4">
                                    <label class="form-label">Blok/No</label>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="blok_objek" id="blok_objek" placeholder="Blok/No" maxlength=10 readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-4">
                                    <label class="form-label">RT. <span class="col-red">*</span></label>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="rtwp2" id="rtwp2" placeholder="RT." maxlength=3  readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-4">
                                    <label class="form-label">RW. <span class="col-red">*</span></label>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="rwwp2" id="rwwp2" placeholder="RW." maxlength=3  readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- provinsi,kota,kecamatan,kelurahan mutasi -->

                            <!-- batas akhir mutasi perubahan npwpd -->
                        </div>


                        <!-- objekBaru atau yang memiliki id_pelayanan_det = 500100 -->
                        <div id="objekBaru">
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label">Nama Objek Pajak <span class="col-red">*</span></label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="nama_op" id="nama_op" maxlength=50 required>
                                </div>
                            </div>

                            <!-- <h5>Letak tanah dan atau bangunan :</h5> -->
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label kawasan">Kawasan</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="kawasan" id="kawasan" maxlength=50>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label jalan">Jalan <span class="col-red">*</span></label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="jalan" id="jalan" required>
                                </div>
                            </div>

                            <div class="row clearfix">
                                <div class="col-xs-4">
                                    <label class="form-label">Blok/No</label>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="blok_objek" id="blok_objek" placeholder="Blok/No" maxlength=10 >
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-4">
                                    <label class="form-label">RT. <span class="col-red">*</span></label>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="rtwp" id="rtwp" placeholder="RT." maxlength=3 required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-4">
                                    <label class="form-label">RW. <span class="col-red">*</span></label>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="rwwp" id="rwwp" placeholder="RW." maxlength=3 required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- list provinsi,kota,kecamatan,kelurahan milik objekBaru -->
                            <tr>
                            <td>Provinsi Objek <span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="provinsi" name="provinsi" required>
                                        <option value="31">DKI JAKARTA</option>
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kota/Kab. Adm <span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="kabkot" name="kabkot" onchange="get_kecamatan();" required>
                                        <option value="">--Pilih Kabupaten/Kota--</option>
                                        @foreach (list_kota() as $kd_dati2 => $nm_dati2)
                                        <option value="{{ $kd_dati2 }}">{{ $nm_dati2 }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kecamatan <span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="kecamatan" name="kecamatan" onchange="get_kelurahan();" required>
                                        <option value="">--Pilih Kecamatan--</option>
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kelurahan <span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="kelurahan" name="kelurahan" required>
                                        <option value="{{ $kd_kel }}" {{ $kd_kel ? 'selected' : '' }}>--Pilih Kelurahan--</option>
                                    </select>
                                </div>
                            </td>
                        </tr>


                            <!-- label koordinat -->

                            <!-- batas objekBaru -->
                        </div>



                            <div id="objekBaruMaps">
                                <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label kordinat">Titik Kordinat </label>
                                </div>
                                <div class="col-md-8">
                                    <div id="mapid"></div>
                                    <!-- <label class="form-label kordinat">gambar peta disini</label> -->
                                </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4"></div>
                                    <div class="col-md-4">
                                        <label class="form-label latitude">Latitude</label>
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="latitude" id="latitude" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label lognitude">Longitude</label>
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="longitude" id="longitude" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>

                    </div>
                    <hr>

                    <h4>VI. Data Pendukung</h4>
                        <hr>

                        <div class="row klasifikasi">
                            <div class="col-md-12" style="margin-top: 9px;">
                                <tr>
                                    <td>Metode Penyampaian Data Pendukung<span class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <select id="metode-data-pendukung-id" name="jenis_dokumen"
                                                    class="form-control show-tick"
                                                    onchange="update_metode_penyampaian(this);">
                                                    {{-- <option value="0">--- Pilih Metode Penyampaian Data Pendukung ---
                                                    </option> --}}
                                                    <option value="1" selected>Upload Dokumen</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </div>

                            <div class="col-md-12">
                                <div class="klasifikasi data-pendukung" id="data-pendukung"></div>
                            </div>

                            <div class="col-md-12">
                                <div class="col-md-3">
                                    <p class="font-bold">Syarat dan Ketentuan</p>
                                </div>
                                <div class="col-md-9 col-sm-12">
                                    <div style="height: 200px; overflow-y: scroll; font-size: 11px; text-align: justify;">
                                        <p>
                                            BERDASARKAN PERMOHONAN AKUN PAJAK ONLINE YANG SAYA AJUKAN DAN DATA/INFORMASI/
                                            KETERANGAN YANG TELAH SAYA ISI SERTA JELASKAN DALAM FORMULIR REGISTRASI APLIKASI
                                            PAJAK ONLINE (UNTUK SELANJUTNYA DISEBUT SEBAGAI DATA), MAKA DENGAN INI SAYA
                                            MENYATAKAN SEBAGAI BERIKUT: <br>
                                        <ol>
                                            <li>BAHWA SAYA MEMBERIKAN DATA DALAM KEADAAN SEHAT JASMANI DAN ROHANI DAN TIDAK
                                                DALAM KONDISI DIPAKSA;</li>
                                            <li>BAHWA SAYA ADALAH ORANG YANG BERHAK DAN BERWENANG DALAM MEMBERIKAN DATA;
                                            </li>
                                            <li>BAHWA DATA ADALAH BENAR DAN SAH DAN DAPAT DIPERTANGGUNGJAWABKAN KEBENARAN
                                                DAN KESAHIANNYA;</li>
                                            <li>BAHWA TANAH YANG DIMOHONKAN TIDAK ADA PERMASALAHAN DAN TIDAK DALAM SENGKETA
                                                KEPEMILIKAN DENGAN PIHAK MANAPUN, BAIK SENGKETA TERHADAP SUBYEK PEMEGANG
                                                HAK, MAUPUN OBYEK HAK, TANDA-TANDA BATAS ATAU TANAMAN/BANGUNAN YANG ADA
                                                DIATAS TANAH TERSEBUT;</li>
                                            <li>BAHWA AKAN MENGIKUTI SEMUA KETENTUAN YANG ADA PADA PELAYANAN YANG DIBERIKAN;
                                            </li>
                                            <li>BAHWA DATA TIDAK MELANGGAR PERATURAN PERUNDANG-UNDANGAN YANG BERLAKU;</li>
                                            <li>BAHWA DATA TELAH DIISI DENGAN CARA DAN PROSEDUR YANG BENAR DAN TIDAK TERJADI
                                                KESALAHAN APAPUN TERMASUK TETAPI TIDAK TERBATAS ATAS KESALAHAN PENULISAN,
                                                DALAM BENTUK DAN CARA APAPUN;</li>
                                            <li>BAHWA SAYA MENYADARI BAHWA APAPUN YANG DIKELUARKAN OLEH INSTANSI YANG
                                                DIMOHON BERDASARKAN PERMOHONAN DENGAN DATA INI (TERMASUK TETAPI TIDAK
                                                TERBATAS KEPADA INFORMASI, KETERANGAN, PENJELASAN, SURAT, SURAT KETERANGAN,
                                                SURAT KEPUTUSAN, SURAT PERSETUJUAN), TIDAK MEMBERIKAN HAK, KEWENANGAN,
                                                REKOMENDASI, PERSETUJUAN APAPUN KECUALI APA YANG BENAR-BENAR DISEBUTKAN
                                                DALAM SURAT KETERANGAN, SURAT KEPUTUSAN, SURAT PERSETUJUAN DAN/ATAU DALAM
                                                BENTUK APAPUN YANG DIBERIKAN OLEH INSTANSI DAN DAPAT DIBUKTIKAN DENGAN
                                                CARA-CARA YANG DIAKUI OLEH ATURAN PERUNDANG-UNDANGAN YANG BERLAKU SEBAGAI
                                                HASIL/AKIBAT DARI PERMOHONAN BERDASARKAN DATA;</li>
                                            <li>BAHWA SAYA TIDAK DAPAT MENCABUT, MENAMBAH, MENGURANGI, MENGUBAH, DAN/ATAU
                                                MEMODIFIKASI APAPUN DAN DALAM BENTUK APAPUN DATA, KECUALI DENGAN PERSETUJUAN
                                                KEPALA INSTANSI KEPADA SIAPA PERMOHONAN BERDASARKAN DATA INI DITUJUKAN;
                                            <li>BAHWA SAYA BERSEDIA MENANGGUNG BIAYA, PENGELUARAN, RETRIBUSI, PAJAK DAN ATAU
                                                BENTUK DAN HARGA BERAPAPUN YANG DIBEBANKAN KEPADA SAYA SEBAGAI AKIBAT DARI
                                                DIBERIKANNYA DATA DAN/ATAU PERNYATAAN INI;</li>
                                            <li>DALAM HAL DAN KONDISI APAPUN TERNYATA DARI ANGKA [1] SAMPAI DENGAN [10]
                                                PERNYATAAN TERSEBUT DAPAT DIBUKTIKAN SEBALIKNYA OLEH SIAPAPUN, MAKA SAYA
                                                BERSEDIA BERTANGGUNGJAWAB DAN BERSEDIA MENERIMA SANKSI HUKUMAN APAPUN YANG
                                                DIBEBANKAN KEPADA SAYA BERDASARKAN HUKUM /KEPUTUSAN PERADILAN/PERATURAN YANG
                                                BERLAKU DAN BERSEDIA MENANGGUNG DAN MELEPASKAN BEBAN/TANGGUNGJAWAB YANG
                                                DIBEBANKAN KEPADA SETIAP APARATUR NEGARA DAN/ATAU STAF/PEKERJA DIMANA
                                                INSTANSI KEPADA SIAPA PERMOHONAN INI SAYA TUJUKAN, SEBAGAI AKIBAT TIDAK
                                                TERBUKTINYA ANGKA [1] SAMPAI DENGAN [6] DARI PERNYATAAN SAYA TERSEBUT DI
                                                ATAS BERDASARKAN HUKUM/KEPUTUSAN PERADILAN/PERATURAN PERUNDANG-UNDANGAN YANG
                                                TERJADI SEBAGAI AKIBATNYA;</li>
                                            <li>BADAN PENDAPATAN DAERAH PROVINSI DKI JAKARTA TIDAK BERTANGGUNG JAWAB ATAS
                                                PIHAK-PIHAK YANG DIRUGIKAN SEBAGAI AKIBAT TIDAK TERBUKTINYA ANGKA [1] SAMPAI
                                                DENGAN [11] DARI PERNYATAAN SAYA TERSEBUT DI ATAS;</li>
                                        </ol>
                                        </p>
                                    </div>
                                    <input type="checkbox" name="agree" class="filled-in" id="agree" required>
                                    <label for="agree">Saya setuju dengan pernyataan diatas <span
                                            style="color: red;">*</span></label>
                                </div>
                            </div>
                            <div class="col-red col-md-12">
                                <p>Catatan:</p>
                                <ul style="list-style: none;">
                                    <li>1. * Wajib diisi</li>
                                    <li>2. Surat Pernyataan dilengkapi dengan materai</li>

                                </ul>
                            </div>
                            <hr>
                </form>
                <div class="col-md-12">
                    <a class="btn btn-lg bg-red waves-effect" href="{{ url('wp/'.$slug.'/index_sp2d') }}">KEMBALI</a>
                    <button class="btn btn-lg bg-blue waves-effect pull-right" onclick="deleteLocalStorage();" type="submit">SIMPAN</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- #END# Basic Examples -->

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

<div class="modal fade" id="modal-loader-setdata" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{ asset('images/loader.gif') }}"><br>
                Mohon Menunggu.. <br>
                Sedang Mengambil Data..
            </div>
        </div>
    </div>
</div>

<!-- form_daftar_perorangan -->
<div class="modal fade" data-backdrop="static" id="form_daftar_nik" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" style="color:red;">Data tidak ditemukan.... </h4>
            </div>
            <div class="modal-body">
                <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                <h4 class="text-center">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</h4>
                <hr>
                <h4 class="modal-title text-center">Pendaftaran Wajib Pajak Pribadi </h4>
                <br>
                <form action="">

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label jenis_pendaftaran">Jenis Pendaftaran <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_pendaftaran" id="jenis_pendaftaran_1" value="1" checked>
                                <label class="form-check-label" for="jenis_pendaftaran_1">
                                PERMOHONAN WAJIB PAJAK
                                </label>
                            </div>
                            <!-- <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_pendaftaran" id="jenis_pendaftaran_2" value="2">
                                <label class="form-check-label" for="jenis_pendaftaran_2">
                                JABATAN
                                </label>
                            </div> -->
                        </div>
                    </div>

                    <div class="field_lhp">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Nomor LHV/LHP <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="lhv_lhp" name="lhv_lhp">
                            </div>
                        </div>
                    </div>
                    <hr>

                    <h4 class="modal-title">Identitas Wajib Pajak</h4>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kebangsaan_wp">Kebangsaan <span class="col-red">*</label>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="radio" id="kebangsaan_wp" name="kebangsaanwp" class="custom-control-input" value="90002001" checked>
                                    <label class="custom-control-label" for="kebangsaan_wp">INDONESIA</label>
                                </div>
                                <div class="col-md-4">
                                    <input type="radio" id="kebangsaan_wp2" name="kebangsaanwp" class="custom-control-input" value="90002002">
                                    <label class="custom-control-label" for="kebangsaan_wp2">ASING</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>

                    <div id="kebangsaan_indo">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label nik">NIK <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                {{-- <input type="text" class="form-control" maxlength="16" id="cek_nik_wp" name="cek_nik_wp" onKeyPress="return isNumberKey(event);" required> --}}
                                <input type="text" class="form-control" maxlength="16" id="cek_nik_wp" name="cek_nik_wp" required readonly>
                                <img src="{{asset('images/loads.gif')}}" id="loadnik_wp" style="display: none;">
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label nama_wp">Nama Wajib Pajak <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="nama_wp" name="nama_wp" style="text-transform:uppercase" required onchange="cekNamaNIKNew()">
                            </div>

                            {{-- <label id="nama_wp-error" style="color:red;" class="error" for="nama_wp" style="display: none;" ></label> --}}
                            {{-- <div class="col-sm-4">
                                <div class="form-group">
                                    <button class="btn btn-primary waves-effect" type="button" onclick="checkIdentitasWP('cek_nik_wp');">CARI</button>
                                </div>
                            </div> --}}
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label nama_wp">&nbsp;</label>
                            </div>
                            <div class="col-md-8">
                                <label id="nama_wp-error" style="color:red;" class="error" for="nama_wp" style="display: none;" ></label>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label alamat_wp">Alamat <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="alamat_wp" name="alamat_wp" style="text-transform:uppercase" required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label blok_wp">Blok <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="blok_wp" name="blok_wp" style="text-transform:uppercase" maxlength=10 required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label rt_wp">RT <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="rt_wp" name="rt_wp" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);" maxlength=3 required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label rw_wp">RW <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="rw_wp" name="rw_wp" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);" maxlength=3 required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label prov_wp">Provinsi <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <select class="custom-select" id="prov_wp" name="prov_wp" onchange="get_dati2_new();">
                                    <option value="0">--Pilih Provinsi--</option>
                                    @foreach ($ref_propinsi as $data)
                                    <option value="{{ $data->kd_propinsi }}"> {{ $data->nm_propinsi }}</option>
                                    @endforeach
                                </select>
                                <label id="dati2_wp-error"  style="color:red;" class="error" for="dati2_wp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label prov_wp">Kabupaten/Kota <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <select required class="form-control show-tick" id="dati2_wp" name="dati2_wp" onchange="get_kecamatan_new();" >
                                    <option  require="true"  value=""  >--Pilih Kabupaten/Kota--</option>
                                </select>
                                <label id="kabupaten_wp-error"  style="color:red;" class="error" for="kabupaten_wp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label kecamatan_wp">Kecamatan <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <select required class="form-control show-tick" id="kecamatan_wp" name="kecamatan_wp" onchange="get_kelurahan_new();" >
                                    <option  require="true"  value=""  >--Pilih Kecamatan--</option>
                                </select>
                                <label id="kecamatan_wp-error"  style="color:red;" class="error" for="kecamatan_wp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label kelurahan_wp">Kelurahan <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <select required class="form-control show-tick" id="kelurahan_wp" name="kelurahan_wp">
                                    <option  require="true"  value=""  >--Pilih Kelurahan--</option>
                                </select>
                                <label id="kelurahan_wp-error"  style="color:red;" class="error" for="kelurahan_wp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label kodepos_wp">Kode Pos</label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" maxlength="5" class="form-control" id="kodepos_wp" name="kodepos_wp" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);">
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label telpwp">No Telepon <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" maxlength="15" class="form-control" id="telpwp" name="telpwp" onKeyPress="return isNumberKey(event);" minlength="10" required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label hpwp">No Handphone <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" maxlength="15" class="form-control" id="hpwp" name="hpwp" onKeyPress="return isNumberKey(event);" minlength="10" required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label tempat_lahir">Tempat Lahir <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" style="text-transform:uppercase" required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label tgl_lahir">Tanggal Lahir (DD-MM-YYYY) <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label status_perkawinan_wp">Status Perkawinan</label>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <input type="radio" id="status_perkawinan_wp" name="status_perkawinan_wp" value="90001001" checked class="custom-control-input">
                                        <label class="custom-control-label" for="status_perkawinan_wp">KAWIN </label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="radio" id="status_perkawinan_wp2" name="status_perkawinan_wp" value="90001002" class="custom-control-input">
                                        <label class="custom-control-label" for="status_perkawinan_wp2">TIDAK KAWIN </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label emailwp">Email <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="email" class="form-control" id="emailwp" name="emailwp" required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label npwp_wp">NPWP</label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="npwp_wp" name="npwp_wp" onKeyPress="return isNumberKey(event);" maxlength=16>
                            </div>
                        </div>
                        <br>
                    </div>


                    <div id="kebangsaan_asing" style="display:none;">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label nik">NIORA <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" maxlength="16" id="niora" name="niora" required readonly>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label nama_wp_asing">Nama Wajib Pajak <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="nama_wp_asing" name="nama_wp_asing" style="text-transform:uppercase" required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label alamat_wp_asing">Alamat <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="alamat_wp_asing" name="alamat_wp_asing" style="text-transform:uppercase" required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label blok_wp_asing">Blok <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="blok_wp_asing" name="blok_wp_asing" style="text-transform:uppercase" maxlength=10 required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label rt_wp_asing">RT <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="rt_wp_asing" name="rt_wp_asing" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);" maxlength=3 required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label rw_wp_asing">RW <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="rw_wp_asing" name="rw_wp_asing" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);" maxlength=3 required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label prov_wp">Provinsi <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <select class="custom-select" id="prov_wp_asing" name="prov_wp_asing" onchange="get_dati2_new_asing();">
                                    <option value="0">--Pilih Provinsi--</option>
                                    @foreach ($ref_propinsi as $data)
                                    <option value="{{ $data->kd_propinsi }}"> {{ $data->nm_propinsi }}</option>
                                    @endforeach
                                </select>
                                <label id="prov_wp_asing-error"  style="color:red;" class="error" for="prov_wp_asing" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label prov_wp">Kabupaten/Kota <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <select required class="form-control show-tick" id="dati2_wp_asing" name="dati2_wp_asing" onchange="get_kecamatan_new_asing();" >
                                    <option  require="true"  value=""  >--Pilih Kabupaten/Kota--</option>
                                </select>
                                <label id="dati2_wp-error"  style="color:red;" class="error" for="dati2_wp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label kecamatan_wp">Kecamatan <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <select required class="form-control show-tick" id="kecamatan_wp_asing" name="kecamatan_wp_asing" onchange="get_kelurahan_new_asing();" >
                                    <option  require="true"  value=""  >--Pilih Kecamatan--</option>
                                </select>
                                <label id="kecamatan_wp_asing-error"  style="color:red;" class="error" for="kecamatan_wp_asing" style="display: none;"></label>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label kelurahan_wp">Kelurahan <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <select required class="form-control show-tick" id="kelurahan_wp_asing" name="kelurahan_wp_asing">
                                    <option  require="true"  value=""  >--Pilih Kelurahan--</option>
                                </select>
                                <label id="kelurahan_wp_asing-error"  style="color:red;" class="error" for="kelurahan_wp_asing" style="display: none;"></label>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label kodepos_wp_asing">Kode Pos</label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" maxlength="5" class="form-control" id="kodepos_wp_asing" name="kodepos_wp_asing" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);">
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label telpwp_asing">No Telepon <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" maxlength="15" class="form-control" id="telpwp_asing" name="telpwp_asing" onKeyPress="return isNumberKey(event);" minlength="10" required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label hpwp_asing">No Handphone <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" maxlength="15" class="form-control" id="hpwp_asing" name="hpwp_asing" onKeyPress="return isNumberKey(event);" minlength="10" required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label tempat_lahir_asing">Tempat Lahir <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="tempat_lahir_asing" name="tempat_lahir_asing" style="text-transform:uppercase" required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label tgl_lahir_asing">Tanggal Lahir (DD-MM-YYYY) <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="date" class="form-control" id="tgl_lahir_asing" name="tgl_lahir_asing" required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label status_perkawinan_wp_asing">Status Perkawinan</label>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <input type="radio" id="status_perkawinan_wp_asing" name="status_perkawinan_wp_asing" class="custom-control-input" value="90001001" checked>
                                        <label class="custom-control-label" for="status_perkawinan_wp_asing">KAWIN </label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="radio" id="status_perkawinan_wp2_asing" name="status_perkawinan_wp_asing" class="custom-control-input" value="90001002">
                                        <label class="custom-control-label" for="status_perkawinan_wp2_asing">TIDAK KAWIN </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label emailwp_asing">Email <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="email" class="form-control" id="emailwp_asing" name="emailwp_asing" required>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label negara_asal">Negara Asal <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="email" class="form-control" id="negara_asal" name="negara_asal">
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label no_paspor">No. KITAS/KITAP <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="email" class="form-control" id="no_paspor" name="no_paspor" onKeyPress="return isNumberKey(event);">
                            </div>
                        </div>
                        <br>
                    </div>

                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
                <button type="button" id='button_save_new' class="btn bg-blue col-white btn-link waves-effect" onclick="getLocalDataWP();">SIMPAN</button>
            </div>
        </div>
    </div>
</div>

<!-- form_daftar_badan -->
<div class="modal fade" data-backdrop="static" id="form_daftar_npwp" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" style="color:red;">Data tidak ditemukan.... </h4>
            </div>
            <div class="modal-body">
                <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                <h4 class="text-center">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</h4>
                <hr>
                <h4 class="modal-title text-center">Pendaftaran Wajib Pajak Badan SP2D </h4>
                <br>
                <form action="">
                    <div class="row">

                        <div class="col-md-4">
                            <label class="form-label npwp_badan">NPWP <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="cek_npwp_badan" name="cek_npwp_badan" onKeyPress="return isNumberKey(event);" required>
                            <img src="{{asset('images/loads.gif')}}" id="loadnik_wp_badan" style="display: none;">
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <button class="btn btn-primary waves-effect" type="button" onclick="checkIdentitasWP('cek_npwp_badan');">CARI</button>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Jenis Pendaftaran <span class="col-red">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            {{-- <select class="form-control" id="jenis_pendaftaran_badan">
                                <option value="0" selected>Choose...</option>
                                @foreach ($ref_jns_daftar as $data)
                                    <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
                                @endforeach
                                <!-- <option value="1">PERMOHONAN WAJIB PAJAK</option>
                                <option value="2">JABATAN </option> -->
                            </select> --}}
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_pendaftaran" id="jenis_pendaftaran_badan" value="1" checked>
                                <label class="form-check-label" for="jenis_pendaftaran_badan">
                                PERMOHONAN WAJIB PAJAK
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Kategori <span class="col-red">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control" id="kategori_badan">
                                <option value="0" selected>Choose...</option>
                                @foreach ($ref_kategori as $data)
                                    <option value="{{ $data->id_param }}"> {{ $data->nm_lookup }}</option>
                                @endforeach
                                <!-- <option value="1">ORANG PRIBADI</option>
                                <option value="2">BADAN</option>
                                <option value="3">BENDAHARA</option>
                                <option value="4">PENYELENGGARA KEGIATAN</option> -->
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Status (Pusat/Cabang) <span class="col-red">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control" id="status_badan">
                                <option value="0" selected>Choose...</option>
                                @foreach ($ref_status_cabang as $data)
                                    <option value="{{ $data->id_param }}"> {{ $data->nm_lookup }}</option>
                                @endforeach
                                <!-- <option value="1">PUSAT / INDUK </option>
                                <option value="2">CABANG  </option> -->
                            </select>
                        </div>
                    </div>

                    <hr>
                    <h4 class="modal-title text-center">Identitas Wajib Pajak Selain Bendahara </h4>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Bentuk Badan<span class="col-red">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control" id="bentuk_badan">
                                <option value="0" selected>Choose...</option>
                                @foreach ($ref_bentuk_badan as $data)
                                    <option value="{{ $data->id_param }}"> {{ $data->nm_lookup }}</option>
                                @endforeach
                                <!-- <option value="1"> PERSEROAN TERBATAS (PT)</option>
                                <option value="2">PERSEROAN KOMANDITER (CV) </option>
                                <option value="3">PERSEROAN LAINNYA</option>
                                <option value="4">BUMN / BUMD</option>
                                <option value="5">FIRMA (fa)</option>
                                <option value="6">KONGSI</option>
                                <option value="7">KOPERASI</option>
                                <option value="8">PERSEKUTUAN</option>
                                <option value="9">LAINNYA</option> -->
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Permodalan/Kepemilikan<span class="col-red">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control" id="status_kepemilikan">
                                <option value="0" selected>Choose...</option>
                                @foreach ($ref_permodalan_pemilikan as $data)
                                    <option value="{{ $data->id_param }}"> {{ $data->nm_lookup }}</option>
                                @endforeach
                                <!-- <option value="1">PMA </option>
                                <option value="2">PMDN </option>
                                <option value="3">PEMERINTAH</option>
                                <option value="4">LAINNYA</option> -->
                            </select>
                        </div>
                    </div>



                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label nama_wp_badan">Nama Wajib Pajak <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="nama_wp_badan" name="nama_wp_badan" style="text-transform:uppercase" required>
                        </div>
                    </div>

                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Alamat Tempat Kedudukan :</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Jalan <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <textarea class="form-control" id="jalan_badan" name="jalan_badan" rows="3" style="text-transform:uppercase"></textarea>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-1">
                            <label class="form-label">Blok</label>
                        </div>
                        <div class="col-md-2">
                            <input type="text" class="form-control" id="blok_wp_badan" name="blok_wp_badan" required>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">NO <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-2">
                            <input type="text" class="form-control" id="no_wp_badan" name="no_wp_badan" required>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">RT <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-2">
                            <input type="text" class="form-control" id="rt_wp_badan" name="rt_wp_badan" required>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">RW <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-2">
                            <input type="text" class="form-control" id="rw_wp_badan" name="rw_wp_badan" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label prov_wp">Provinsi <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <select class="custom-select" id="provinsi_wp_badan" name="provinsi_wp_badan" onchange="get_dati2_badan_new();">
                                <option value="0">--Pilih Provinsi--</option>
                                @foreach ($ref_propinsi as $data)
                                <option value="{{ $data->kd_propinsi }}"> {{ $data->nm_propinsi }}</option>
                                @endforeach
                            </select>
                            <label id="dati2_wp-error"  style="color:red;" class="error" for="dati2_wp" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label prov_wp">Kabupaten/Kota <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <select required class="form-control show-tick" id="kota_wp_badan" name="kota_wp_badan" onchange="get_kecamatan_badan_new();" >
                                <option  require="true"  value=""  >--Pilih Kabupaten/Kota--</option>
                            </select>
                            <label id="kabupaten_wp-error"  style="color:red;" class="error" for="kabupaten_wp" style="display: none;"></label>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kecamatan_wp_badan">Kecamatan <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <select required class="form-control show-tick" id="kecamatan_wp_badan" name="kecamatan_wp_badan" onchange="get_kelurahan_badan_new();" >
                                <option  require="true"  value=""  >--Pilih Kecamatan--</option>
                            </select>
                            <label id="kecamatan_wp_badan-error"  style="color:red;" class="error" for="kecamatan_wp_badan" style="display: none;"></label>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kelurahan_wp_badan">Kelurahan <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <select required class="form-control show-tick" id="kelurahan_wp_badan" name="kelurahan_wp_badan">
                                <option  require="true"  value=""  >--Pilih Kelurahan--</option>
                            </select>
                            <label id="kelurahan_wp_badan-error"  style="color:red;" class="error" for="kelurahan_wp_badan" style="display: none;"></label>
                        </div>
                    </div>
                    <br>



                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kodepos_wp_badan">Kode Pos</label>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="kodepos_wp_badan" name="kodepos_wp_badan">
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label tlp_wp_badan">No Telepon <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="tlp_wp_badan" name="tlp_wp_badan" required>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label hp_wp_badan">No Handphone <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="hp_wp_badan" name="hp_wp_badan" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label fax_wp_badan">No Faksimile <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="fax_wp_badan" name="fax_wp_badan" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label email_wp_badan">Email <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <input type="email" class="form-control" id="email_wp_badan" name="email_wp_badan" required>
                        </div>
                    </div>
                    <br>

                    <hr>

                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
                <button type="button" class="btn bg-blue col-white btn-link waves-effect" onclick="getLocalDataBadan();" data-dismiss="modal">SIMPAN</button>
            </div>
        </div>
    </div>
</div>

<!-- form_daftar_perorangan indonesia -->
<div class="modal fade" data-backdrop="static" id="form_edit_nik" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                <h4 class="text-center">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</h4>
                <hr>
                <h4 class="modal-title text-center">Edit Data Wajib Pajak Pribadi </h4>
                <br>
                <form action="">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label jenis_pendaftaran">Jenis Pendaftaran <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_pendaftaran" id="jenis_pendaftaran_1" value="1" checked>
                                <label class="form-check-label" for="jenis_pendaftaran_1">
                                PERMOHONAN WAJIB PAJAK
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="field_lhp">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Nomor LHV/LHP <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="lhv_lhp" name="lhv_lhp">
                            </div>
                        </div>
                    </div>
                    <hr>
                    <h4 class="modal-title">Identitas Wajib Pajak</h4>
                    <div id='kebangsaan_indo_edit'>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label kebangsaan_wp">Kebangsaan<span class="col-red">* </span></label>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <input type="radio" id="kebangsaan_wp_edit" value='90002001' name="kebangsaan_wp" class="custom-control-input" disabled='disabled'>
                                        <label class="custom-control-label" for="kebangsaan_wp_edit">INDONESIA</label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="radio" id="kebangsaan_wp2_edit" value='90002002' name="kebangsaan_wp" class="custom-control-input" disabled='disabled'>
                                        <label class="custom-control-label" for="kebangsaan_wp2_edit">ASING</label>
                                    </div>
                                    <input type='hidden' id="kebangsaan_wp_edit_hidden" name='kebangsaan_wp' />
                                </div>
                                <label id="kebangsaan_wp-error"  style="color:red;" class="error" for="kebangsaan_wp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label nik">NIK <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" maxlength="16" id="cek_nik_wp_edit" name="cek_nik_wp" readonly>
                                <label id="cek_nik_wp-error" style="color:red;" class="error" for="cek_nik_wp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label nama_wp">Nama Wajib Pajak <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="nama_wp_edit" name="nama_wp" style="text-transform:uppercase" required onchange="cekNamaNIK()">
                                <label id="nama_wp-error" style="color:red;" class="error" for="nama_wp" style="display: none;" ></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label alamat_wp">Alamat <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="alamat_wp_edit" name="alamat_wp" style="text-transform:uppercase" required>
                                <label id="alamat_wp-error" style="color:red;" class="error" for="alamat_wp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label prov_wp">Provinsi <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <select class="custom-select" id="prov_wp_edit" name="prov_wp" onchange="get_dati2_edit(null,null,null);">
                                    <option value="0">--Pilih Provinsi--</option>
                                    @foreach ($ref_propinsi as $data)
                                    <option value="{{ $data->kd_propinsi }}"> {{ $data->nm_propinsi }}</option>
                                    @endforeach
                                </select>
                                <label id="prov_wp_edit-error"  style="color:red;" class="error" for="prov_wp_edit" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label prov_wp">Kabupaten/Kota<span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <select required class="form-control show-tick" id="kabupaten_wp_edit" name="kabupaten_wp" onchange="get_kecamatan_edit(null,null);" >
                                    <option  require="true"  value=""  >--Pilih Kabupaten/Kota--</option>
                                </select>
                                <label id="kabupaten_wp_edit-error"  style="color:red;" class="error" for="kabupaten_wp_edit" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label kecamatan_wp">Kecamatan <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <select required class="form-control show-tick" id="kecamatan_wp_edit" name="kecamatan_wp" onchange="get_kelurahan_edit(null);" >
                                    <option  require="true"  value=""  >--Pilih Kecamatan--</option>
                                </select>
                                <label id="kecamatan_wp_edit-error"  style="color:red;" class="error" for="kecamatan_wp_edit" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label kelurahan_wp">Kelurahan <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <select required class="form-control show-tick" id="kelurahan_wp_edit" name="kelurahan_wp">
                                    <option  require="true"  value=""  >--Pilih Kelurahan--</option>
                                </select>
                                <label id="kelurahan_wp_edit-error"  style="color:red;" class="error" for="kelurahan_wp_edit" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label rt_wp">RT <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input maxlength="3" type="text" class="form-control" id="rt_wp_edit" name="rt_wp" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);" required>
                                <label id="rt_wp-error"  style="color:red;" class="error" for="rt_wp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label rw_wp">RW <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" maxlength="3" class="form-control" id="rw_wp_edit" name="rw_wp" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);" required>
                                <label id="rw_wp-error"  style="color:red;" class="error" for="rw_wp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label blok_wp">Blok <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="blok_wp_edit" name="blok_wp" style="text-transform:uppercase" maxlength=5 required>
                                <label id="blok_wp-error"  style="color:red;" class="error" for="blok_wp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label kodepos_wp">Kode Pos</label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" maxlength="8" class="form-control" id="kodepos_wp_edit" name="kodepos_wp" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);" required>
                                <label id="kodepos_wp-error" style="color:red;"  class="error" for="kodepos_wp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label telpwp">No Telepon <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" maxlength="15" class="form-control" id="telpwp_edit" name="telpwp" onKeyPress="return isNumberKey(event);" required>
                                <label id="telpwp-error" style="color:red;"  class="error" for="telpwp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label hpwp">No Handphone <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" maxlength="15" class="form-control" id="hpwp_edit" name="hpwp" onKeyPress="return isNumberKey(event);" required>
                                <label id="hpwp-error" style="color:red;"  class="error" for="hpwp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label tempat_lahir">Tempat Lahir <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="tempat_lahir_edit" name="tempat_lahir" style="text-transform:uppercase" required>
                                <label id="tempat_lahir-error"  style="color:red;" class="error" for="tempat_lahir" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label tgl_lahir">Tanggal Lahir (DD-MM-YYYY) <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="date" class="form-control" id="tgl_lahir_edit" name="tgl_lahir" required>
                                <label id="tgl_lahir-error"  style="color:red;" class="error" for="tgl_lahir" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label status_perkawinan_wp">Status Perkawinan<span class="col-red">* </span></label>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <input type="radio" id="status_perkawinan_wp_edit" value='90001001' name="status_perkawinan_wp" class="custom-control-input">
                                        <label class="custom-control-label" for="status_perkawinan_wp_edit">KAWIN </label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="radio" id="status_perkawinan_wp2_edit" value='90001002' name="status_perkawinan_wp" class="custom-control-input">
                                        <label class="custom-control-label" for="status_perkawinan_wp2_edit">TIDAK KAWIN </label>
                                    </div>
                                    <input type='hidden' id="status_perkawinan_wp_edit_hidden" name='status_perkawinan_wp' />
                                </div>
                                <label id="status_perkawinan_wp-error"  style="color:red;"  class="error" for="status_perkawinan_wp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label emailwp">Email <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="email" class="form-control" id="emailwp_edit" name="emailwp" required>
                                <label id="emailwp-error"  style="color:red;" class="error" for="emailwp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label npwp_wp">NPWP</label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="npwp_wp_edit" name="npwp_wp" onKeyPress="return isNumberKey(event);" maxlength=16>
                                <label id="npwp_wp-error" class="error" for="npwp_wp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                    </div>

                    <div id='kebangsaan_asing_edit' style="display:none;">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label kebangsaan_wp">Kebangsaan<span class="col-red">* </span></label>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <input type="radio" id="kebangsaan_wp_asing_edit" value='90002001' name="kebangsaan_wp" class="custom-control-input" disabled='disabled'>
                                        <label class="custom-control-label" for="kebangsaan_wp_edit">INDONESIA</label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="radio" id="kebangsaan_wp2_asing_edit" value='90002002' name="kebangsaan_wp" class="custom-control-input" disabled='disabled'>
                                        <label class="custom-control-label" for="kebangsaan_wp2_asing_edit">ASING</label>
                                    </div>
                                    <input type='hidden' id="kebangsaan_wp_edit_hidden" name='kebangsaan_wp' />
                                </div>
                                <label id="kebangsaan_wp-error"  style="color:red;" class="error" for="kebangsaan_wp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label nik">NIORA <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" maxlength="16" id="niora_edit" name="niora" required readonly>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label nama_wp_asing">Nama Wajib Pajak <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="nama_wp_asing_edit" name="nama_wp_asing" style="text-transform:uppercase" required>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label alamat_wp_asing">Alamat <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="alamat_wp_asing_edit" name="alamat_wp_asing" style="text-transform:uppercase" required>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label blok_wp_asing">Blok <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="blok_wp_asing_edit" name="blok_wp_asing" style="text-transform:uppercase" maxlength=10 required>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label rt_wp_asing">RT <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="rt_wp_asing_edit" name="rt_wp_asing" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);" maxlength=3 required>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label rw_wp_asing">RW <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="rw_wp_asing_edit" name="rw_wp_asing" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);" maxlength=3 required>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label prov_wp">Provinsi <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <select class="custom-select" id="prov_wp_asing_edit" name="prov_wp_asing" onchange="get_dati2_asing_edit(null,null,null);">
                                    <option value="0">--Pilih Provinsi--</option>
                                    @foreach ($ref_propinsi as $data)
                                    <option value="{{ $data->kd_propinsi }}"> {{ $data->nm_propinsi }}</option>
                                    @endforeach
                                </select>
                                <label id="prov_wp_asing-error"  style="color:red;" class="error" for="prov_wp_asing" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label prov_wp">Kabupaten/Kota <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <select required class="form-control show-tick" id="kabupaten_wp_asing_edit" name="kabupaten_wp_asing" onchange="get_kecamatan_asing_edit(null,null);" >
                                    <option  require="true"  value=""  >--Pilih Kabupaten/Kota--</option>
                                </select>
                                <label id="kabupaten_wp-error"  style="color:red;" class="error" for="kabupaten_wp" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label kecamatan_wp">Kecamatan <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <select required class="form-control show-tick" id="kecamatan_wp_asing_edit" name="kecamatan_wp_asing" onchange="get_kelurahan_asing_edit(null);" >
                                    <option  require="true"  value=""  >--Pilih Kecamatan--</option>
                                </select>
                                <label id="kecamatan_wp_asing-error"  style="color:red;" class="error" for="kecamatan_wp_asing" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label kelurahan_wp">Kelurahan <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <select required class="form-control show-tick" id="kelurahan_wp_asing_edit" name="kelurahan_wp_asing">
                                    <option  require="true"  value=""  >--Pilih Kelurahan--</option>
                                </select>
                                <label id="kelurahan_wp_asing-error"  style="color:red;" class="error" for="kelurahan_wp_asing" style="display: none;"></label>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label kodepos_wp_asing">Kode Pos</label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" maxlength="5" class="form-control" id="kodepos_wp_asing_edit" name="kodepos_wp_asing" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);">
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label telpwp_asing">No Telepon <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" maxlength="15" class="form-control" id="telpwp_asing_edit" name="telpwp_asing" onKeyPress="return isNumberKey(event);" minlength="10" required>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label hpwp_asing">No Handphone <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" maxlength="15" class="form-control" id="hpwp_asing_edit" name="hpwp_asing" onKeyPress="return isNumberKey(event);" minlength="10" required>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label tempat_lahir_asing">Tempat Lahir <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="tempat_lahir_asing_edit" name="tempat_lahir_asing" style="text-transform:uppercase" required>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label tgl_lahir_asing">Tanggal Lahir (DD-MM-YYYY) <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="date" class="form-control" id="tgl_lahir_asing_edit" name="tgl_lahir_asing" required>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label status_perkawinan_wp_asing">Status Perkawinan edit</label>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <input type="radio" id="status_perkawinan_wp_asing_edit" name="status_perkawinan_wp_asing" class="custom-control-input" value="90001001">
                                        <label class="custom-control-label" for="status_perkawinan_wp_asing">KAWIN </label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="radio" id="status_perkawinan_wp2_asing_edit" name="status_perkawinan_wp_asing" class="custom-control-input" value="90001002">
                                        <label class="custom-control-label" for="status_perkawinan_wp2_asing">TIDAK KAWIN </label>
                                    </div>
                                    <input type='hidden' id="status_perkawinan_wp_asing_edit_hidden" name='status_perkawinan_wp_asing' />
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label emailwp_asing">Email <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="email" class="form-control" id="emailwp_asing_edit" name="emailwp_asing" required>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label negara_asal">Negara Asal <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="email" class="form-control" id="negara_asal_edit" name="negara_asal">
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label no_paspor">No. KITAS/KITAP <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="email" class="form-control" id="no_paspor_edit" name="no_paspor" onKeyPress="return isNumberKey(event);">
                            </div>
                        </div>
                        <br>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
                <button type="button" id="button_save" class="btn bg-blue col-white btn-link waves-effect" onclick="getLocalDataWPEdit();" data-dismiss="modal">SIMPAN</button>
            </div>
        </div>
    </div>
</div>

<!-- form_daftar_perorangan indonesia -->
<div class="modal fade" data-backdrop="static" id="form_edit_nik" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                <h4 class="text-center">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</h4>
                <hr>
                <h4 class="modal-title text-center">Edit Data Wajib Pajak Pribadi </h4>
                <br>
                <form action="">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label jenis_pendaftaran">Jenis Pendaftaran <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_pendaftaran" id="jenis_pendaftaran_1" value="1" checked>
                                <label class="form-check-label" for="jenis_pendaftaran_1">
                                PERMOHONAN WAJIB PAJAK
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="field_lhp">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Nomor LHV/LHP <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="lhv_lhp" name="lhv_lhp">
                            </div>
                        </div>
                    </div>
                    <hr>
                    <h4 class="modal-title">Identitas Wajib Pajak</h4>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kebangsaan_wp">Kebangsaan<span class="col-red">* </span></label>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="radio" id="kebangsaan_wp_edit" value='90002001' name="kebangsaan_wp" class="custom-control-input" disabled='disabled'>
                                    <label class="custom-control-label" for="kebangsaan_wp_edit">INDONESIA</label>
                                </div>
                                <div class="col-md-4">
                                    <input type="radio" id="kebangsaan_wp2_edit" value='90002002' name="kebangsaan_wp" class="custom-control-input" disabled='disabled'>
                                    <label class="custom-control-label" for="kebangsaan_wp2_edit">ASING</label>
                                </div>
                                <input type='hidden' id="kebangsaan_wp_edit_hidden" name='kebangsaan_wp' />
                            </div>
                            <label id="kebangsaan_wp-error"  style="color:red;" class="error" for="kebangsaan_wp" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label nik">NIK <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" maxlength="16" id="cek_nik_wp_edit" name="cek_nik_wp" readonly>
                            <label id="cek_nik_wp-error" style="color:red;" class="error" for="cek_nik_wp" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label nama_wp">Nama Wajib Pajak <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="nama_wp_edit" name="nama_wp" style="text-transform:uppercase" required onchange="cekNamaNIK()">
                            <label id="nama_wp-error" style="color:red;" class="error" for="nama_wp" style="display: none;" ></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label alamat_wp">Alamat <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-8">
                            <input type="text" class="form-control" id="alamat_wp_edit" name="alamat_wp" style="text-transform:uppercase" required>
                            <label id="alamat_wp-error" style="color:red;" class="error" for="alamat_wp" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label prov_wp">Provinsi <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <select class="custom-select" id="prov_wp_edit" name="prov_wp" onchange="get_dati2_edit(null,null,null);">
                                <option value="0">--Pilih Provinsi--</option>
                                @foreach ($ref_propinsi as $data)
                                <option value="{{ $data->kd_propinsi }}"> {{ $data->nm_propinsi }}</option>
                                @endforeach
                            </select>
                            <label id="prov_wp_edit-error"  style="color:red;" class="error" for="prov_wp_edit" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label prov_wp">Kabupaten/Kota<span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <select required class="form-control show-tick" id="kabupaten_wp_edit" name="kabupaten_wp" onchange="get_kecamatan_edit(null,null);" >
                                <option  require="true"  value=""  >--Pilih Kabupaten/Kota--</option>
                            </select>
                            <label id="kabupaten_wp_edit-error"  style="color:red;" class="error" for="kabupaten_wp_edit" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kecamatan_wp">Kecamatan <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <select required class="form-control show-tick" id="kecamatan_wp_edit" name="kecamatan_wp" onchange="get_kelurahan_edit(null);" >
                                <option  require="true"  value=""  >--Pilih Kecamatan--</option>
                            </select>
                            <label id="kecamatan_wp_edit-error"  style="color:red;" class="error" for="kecamatan_wp_edit" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kelurahan_wp">Kelurahan <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <select required class="form-control show-tick" id="kelurahan_wp_edit" name="kelurahan_wp">
                                <option  require="true"  value=""  >--Pilih Kelurahan--</option>
                            </select>
                            <label id="kelurahan_wp_edit-error"  style="color:red;" class="error" for="kelurahan_wp_edit" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label rt_wp">RT <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input maxlength="3" type="text" class="form-control" id="rt_wp_edit" name="rt_wp" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);" required>
                            <label id="rt_wp-error"  style="color:red;" class="error" for="rt_wp" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label rw_wp">RW <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" maxlength="3" class="form-control" id="rw_wp_edit" name="rw_wp" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);" required>
                            <label id="rw_wp-error"  style="color:red;" class="error" for="rw_wp" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label blok_wp">Blok <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="blok_wp_edit" name="blok_wp" style="text-transform:uppercase" maxlength=5 required>
                            <label id="blok_wp-error"  style="color:red;" class="error" for="blok_wp" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kodepos_wp">Kode Pos</label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" maxlength="8" class="form-control" id="kodepos_wp_edit" name="kodepos_wp" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);" required>
                            <label id="kodepos_wp-error" style="color:red;"  class="error" for="kodepos_wp" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label telpwp">No Telepon <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" maxlength="15" class="form-control" id="telpwp_edit" name="telpwp" onKeyPress="return isNumberKey(event);" required>
                            <label id="telpwp-error" style="color:red;"  class="error" for="telpwp" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label hpwp">No Handphone <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" maxlength="15" class="form-control" id="hpwp_edit" name="hpwp" onKeyPress="return isNumberKey(event);" required>
                            <label id="hpwp-error" style="color:red;"  class="error" for="hpwp" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label tempat_lahir">Tempat Lahir <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="tempat_lahir_edit" name="tempat_lahir" style="text-transform:uppercase" required>
                            <label id="tempat_lahir-error"  style="color:red;" class="error" for="tempat_lahir" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label tgl_lahir">Tanggal Lahir (DD/MM/YYYY) <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="date" class="form-control" id="tgl_lahir_edit" name="tgl_lahir" required>
                            <label id="tgl_lahir-error"  style="color:red;" class="error" for="tgl_lahir" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label status_perkawinan_wp">Status Perkawinan<span class="col-red">* </span></label>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="radio" id="status_perkawinan_wp_edit" value="90001001" name="status_perkawinan_wp" class="custom-control-input">
                                    <label class="custom-control-label" for="status_perkawinan_wp_edit">KAWIN </label>
                                </div>
                                <div class="col-md-4">
                                    <input type="radio" id="status_perkawinan_wp2_edit" value='90001002' name="status_perkawinan_wp" class="custom-control-input">
                                    <label class="custom-control-label" for="status_perkawinan_wp2_edit">TIDAK KAWIN </label>
                                </div>
                                <input type='hidden' id="status_perkawinan_wp_edit_hidden" name='status_perkawinan_wp' />
                            </div>
                            <label id="status_perkawinan_wp-error"  style="color:red;"  class="error" for="status_perkawinan_wp" style="display: none;"></label>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label emailwp">Email <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="email" class="form-control" id="emailwp_edit" name="emailwp" required>
                            <label id="emailwp-error"  style="color:red;" class="error" for="emailwp" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label npwp_wp">NPWP</label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="npwp_wp_edit" name="npwp_wp" onKeyPress="return isNumberKey(event);" maxlength=16>
                            <label id="npwp_wp-error" class="error" for="npwp_wp" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
                <button type="button" id="button_save" class="btn bg-blue col-white btn-link waves-effect" onclick="getLocalDataWPEdit();" data-dismiss="modal">SIMPAN</button>
            </div>
        </div>
    </div>
</div>

<!-- form_daftar_badan -->
<div class="modal fade" data-backdrop="static" id="form_edit_npwp" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                <h4 class="text-center">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</h4>
                <form action="">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label npwp_badan">NPWP <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="cek_npwp_badan_edit" name="cek_npwp_badan" onKeyPress="return isNumberKey(event);" required readonly>
                            <img src="{{asset('images/loads.gif')}}" id="loadnik_wp_badan" style="display: none;">
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Jenis Pendaftaran <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_pendaftaran" id="jenis_pendaftaran_badan_edit" value="1" checked>
                                <label class="form-check-label" for="jenis_pendaftaran_badan">
                                PERMOHONAN WAJIB PAJAK
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Kategori <span class="col-red">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control" id="kategori_badan_edit">
                                <option value="0" selected>Choose...</option>
                                @foreach ($ref_kategori as $data)
                                    <option value="{{ $data->id_param }}"> {{ $data->nm_lookup }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Status (Pusat/Cabang) <span class="col-red">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control" id="status_badan_edit">
                                <option value="0" selected>Choose...</option>
                                @foreach ($ref_status_cabang as $data)
                                    <option value="{{ $data->id_param }}"> {{ $data->nm_lookup }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <hr>
                    <h4 class="modal-title text-center">Identitas Wajib Pajak Selain Bendahara </h4>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Bentuk Badan<span class="col-red">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control" id="bentuk_badan_edit">
                                <option value="0" selected>Choose...</option>
                                @foreach ($ref_bentuk_badan as $data)
                                    <option value="{{ $data->id_param }}"> {{ $data->nm_lookup }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Permodalan/Kepemilikan<span class="col-red">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control" id="status_kepemilikan_edit">
                                <option value="0" selected>Choose...</option>
                                @foreach ($ref_permodalan_pemilikan as $data)
                                    <option value="{{ $data->id_param }}"> {{ $data->nm_lookup }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <br>
                    <h4 class="modal-title text-center">Identitas Wajib Pajak Selain Bendahara </h4>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label nama_wp_badan">Nama Wajib Pajak <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="nama_wp_badan_edit" name="nama_wp_badan" style="text-transform:uppercase" required>
                        </div>
                    </div>

                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Alamat Tempat Kedudukan :</label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Jalan <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <textarea class="form-control" id="jalan_badan_edit" name="jalan_badan" rows="3" style="text-transform:uppercase"></textarea>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-1">
                            <label class="form-label">Blok</label>
                        </div>
                        <div class="col-md-2">
                            <input type="text" class="form-control" id="blok_wp_badan_edit" name="blok_wp_badan" required>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">NO <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-2">
                            <input type="text" class="form-control" id="no_wp_badan_edit" name="no_wp_badan" required>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">RT <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-2">
                            <input type="text" class="form-control" id="rt_wp_badan_edit" name="rt_wp_badan" required>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">RW <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-2">
                            <input type="text" class="form-control" id="rw_wp_badan_edit" name="rw_wp_badan" required>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label prov_wp">Provinsi <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <select class="custom-select" id="provinsi_edit" name="provinsi" onchange="get_dati2_badan_edit(null,null,null);">
                                <option value="0">--Pilih Provinsi--</option>
                                @foreach ($ref_propinsi as $data)
                                <option value="{{ $data->kd_propinsi }}"> {{ $data->nm_propinsi }}</option>
                                @endforeach
                            </select>
                            <label id="provinsi_edit-error"  style="color:red;" class="error" for="provinsi_edit" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label prov_wp">Kabupaten/Kota<span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <select required class="form-control show-tick" id="kota_wp_badan_edit" name="kota_wp_badan" onchange="get_kecamatan_badan_edit(null,null);" >
                                <option  require="true"  value=""  >--Pilih Kabupaten/Kota--</option>
                            </select>
                            <label id="kota_wp_badan_edit-error"  style="color:red;" class="error" for="kota_wp_badan_edit" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kecamatan_wp">Kecamatan <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <select required class="form-control show-tick" id="kecamatan_wp_badan_edit" name="kecamatan_wp_badan" onchange="get_kelurahan_badan_edit(null);" >
                                <option  require="true"  value=""  >--Pilih Kecamatan--</option>
                            </select>
                            <label id="kecamatan_wp_badan_edit-error"  style="color:red;" class="error" for="kecamatan_wp_badan_edit" style="display: none;"></label>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kelurahan_wp">Kelurahan <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <select required class="form-control show-tick" id="kelurahan_wp_badan_edit" name="kelurahan_wp_badan">
                                <option  require="true"  value=""  >--Pilih Kelurahan--</option>
                            </select>
                            <label id="kecamatan_wp_badan-error"  style="color:red;" class="error" for="kecamatan_wp_badan" style="display: none;"></label>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kodepos_wp_badan">Kode Pos </label>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="kodepos_wp_badan_edit" name="kodepos_wp_badan">
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label tlp_wp_badan">No Telepon <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="tlp_wp_badan_edit" name="tlp_wp_badan" required>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label hp_wp_badan">No Handphone <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="hp_wp_badan_edit" name="hp_wp_badan" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label fax_wp_badan">No Faksimile </label>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="fax_wp_badan_edit" name="fax_wp_badan" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label email_wp_badan">Email <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <input type="email" class="form-control" id="email_wp_badan_edit" name="email_wp_badan" required>
                        </div>
                    </div>
                    <br>

                    <hr>

                    <div class="modal-footer">
                        <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
                        <button type="button" class="btn bg-blue col-white btn-link waves-effect" onclick="getLocalDataBadanEdit();" data-dismiss="modal">SIMPAN</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
    <!-- Bootstrap Select Css -->
    <link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('ext/select2/css/select2.min.css') }}">
    <!-- Bootstrap Material Datetime Picker Css -->
    <link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" />
@endpush

@push('script')
    <!-- Input Mask Plugin Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
    <!-- Select Plugin Js -->
    <script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
    <!-- Select2 -->
    <script src="{{ asset('ext/select2/js/select2.full.min.js') }}"></script>
    <!-- Moment Plugin Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
    <!-- Bootstrap Material Datetime Picker Plugin Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
    <!-- Validation Plugin Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
    <script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>

@if(!empty(Session::get('id_nopd')))
    <script type="text/javascript">
        $(document).ready(function(){
            $('#form_kode_bayar').modal("show");
        });
    </script>
@endif
    <script type="text/javascript">
        $(function () {
            $('[data-toggle="tooltip"]').tooltip();
            $(".only-number").on("keypress keyup blur", function(event) {
                $(this).val(
                    $(this)
                    .val()
                    .replace(/[^\d].+/, "")
                );
                if (event.which < 48 || event.which > 57) {
                    event.preventDefault();
                }
            });
            $('#persentase_pengenaan').change(function() {
                if (($('.jenis_hak_tanah option:selected').val() == "11003004 350000000") && ($(
                        '#select_pengenaan option:selected').text() == 'Hibah Wasiat')) {
                    var persenPengenaan = parseFloat($(this).val());
                    if ([0, 50].includes(persenPengenaan)) {
                        // hitung_pengenaan();
                        console.log('hitung pengenaan');
                        var aphbAkhir = $("#nilai_aphb_akhir").val() ? parseFloat(replaceCurrency($("#nilai_aphb_akhir").val())) : 0;
                        var terutang = $("#bphtb_terhutang").val() ? parseFloat(replaceCurrency($("#bphtb_terhutang").val())) : 0;
                        if (aphbAkhir == 0) {
                            var a = $("#pengenaan_bphtb").val(currency(Math.ceil(terutang * (persenPengenaan / 100))));
                        } else {
                            var a = $("#pengenaan_bphtb").val(currency(Math.ceil(aphbAkhir * (persenPengenaan / 100))));
                        }
                    } else {
                        $('#persentase_pengenaan').val(currency(0));
                        $("#pengenaan_bphtb").val(currency(0));
                        $('#persentase_pengenaan').focus();
                        swal("Perhatian", "Nilai persentase pengenaan hanya diperbolehkan 0 / 50 %",
                            "error");
                        // $('#persentase_pengenaan').after('Persentase hanya diperbolehkan 0 / 50 %');
                    }
                }

                hitung_bhptb_bayar();
            });
        });

        // var mymap = L.map('mapid').setView([-6.1779594, 106.8193448], 13);

        const listIdentitas = {
            nik: {},
            npwp: {},
        }

        // L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw', {
        //     maxZoom: 18,
        //     attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors, ' +
        //         'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
        //     id: 'mapbox/streets-v11',
        //     tileSize: 512,
        //     zoomOffset: -1
        // }).addTo(mymap);

        // function onMapClick(e) {
        //     console.log(e.latlng);
        //     $('#latitude').val(e.latlng.lat);
        //     $('#longitude').val(e.latlng.lng);
        // }

        // mymap.on('click', onMapClick);

        map = L.map('mapid').setView(["-6.1780197908383965", "106.81855556190779"], 17);
        L.tileLayer(
            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 23,
                attribution: '© OpenStreetMap'
            }).addTo(map);
        marker = L.marker(["-6.1780197908383965", "106.81855556190779"]).addTo(map);
        marker.bindPopup('<b>Titik Kordinat</b>').openPopup();
        map.on('click', function(e) {
            $('#longitude').val(e.latlng.lng);
            $('#latitude').val(e.latlng.lat);
            marker.setLatLng(e.latlng);
        });

    $(document).ready(function() {
        $('.npwp').hide();
        $('.sk_njop').hide();
        $('[name="statuswp"]').change(() => {
            let typeWp = $('[name="statuswp"]:checked').val() == 2 ? 'npwp' : 'nik';
            $('.nikinput').show();
            $('.npwp').hide();
            if($('[name="statuswp"]:checked').val() == 2){
                $('.nikinput').hide();
                $('.npwp').show();
                $('#nikwp').val('');
            }
            generateIdentitas(typeWp);
            console.log($(this).val(),  $('[name="statuswp"]:checked').val());
        })
        $('[name="kebangsaanwp"]').change(() => {
            // let typeWNA = $('[name="kebangsaan_wp"]:checked').val() == 2;
            $('#kebangsaan_asing').hide();
            $('#kebangsaan_indo').show();
            if($('[name="kebangsaanwp"]:checked').val() == 90002002){
                document.getElementById("button_save_new").disabled = false;
                $('#kebangsaan_asing').show();
                $('#kebangsaan_indo').hide();
            }
            // generateIdentitas(typeWNA);
            console.log($(this).val(),  $('[name="kebangsaanwp"]:checked').val());
        })
    })

        $(document).ready(function() {
            $('.field_lhp').hide();
            $('[name="jenis_pendaftaran"]').change(() => {
                if($('[name="jenis_pendaftaran"]:checked').val() == 2){
                    $('.field_lhp').show();
                } else {
                    $('.field_lhp').hide();
                }
            })
        })

    function jenis_njopp(params) {
        console.log("masuk oii");
        if (params.value == 11012002) {
            $('.sk_njop').show();
        } else {
            $('.sk_njop').hide();
        }
    }

        $(function() {
            $('#wilayah').selectpicker();
            $('#wilayahwp').selectpicker();
            $('#nikpenjual').inputmask('9999999999999999', { placeholder: '________________' });
            $('#npwppenjual').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });
            // $('#nikwp').inputmask('9999999999999999', { placeholder: '________________' });
            $('#npwpwp').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });
            $('.currency').inputmask('decimal',
                {
                    'alias': 'numeric',
                    'groupSeparator': '.',
                    'autoGroup': true,
                    'digits': 0,
                    'radixPoint': ",",
                    'digitsOptional': false,
                    'allowMinus': false,
                    'rightAlign': false
                }
            );

            $(".numeric").inputmask('Regex', {regex: "^[0-9]{1,15}(\\.\\d{1,2})?$"});

            /*
            $('.datepicker').bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                clearButton: true,
                weekStart: 1,
                time: false
            }); */

            $('#addbphtb').validate({
                ignore: [],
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
                    nikwp = $('#nikwp').val();
                    nikpenjual = $('#nik_penjual').val();
                    npwpwp = $('#npwpwp').val();
                    npwppenjual = $('#npwp_penjual').val();
                    if (nikwp.indexOf("_") >= 0) {
                        swal("Perhatian", "Inputan NIK Wajib Pajak tidak sesuai.", "error");
                        $('#nikwp').focus();
                    } else if (npwpwp.indexOf("_") >= 0) {
                        swal("Perhatian", "Inputan NPWP Wajib Pajak tidak sesuai.", "error");
                        $('#npwpwp').focus();
                    } else if (nikpenjual.indexOf("_") >= 0) {
                        swal("Perhatian", "Inputan NIK Penjual tidak sesuai.", "error");
                        $('#nik_penjual').focus();
                    } else if (npwppenjual.indexOf("_") >= 0) {
                        swal("Perhatian", "Inputan NPWP Wajib Pajak tidak sesuai.", "error");
                        $('#npwp_penjual').focus();
                    } else {
                        $('#modal-loader').modal({backdrop: 'static', keyboard: false});
                        form.submit();
                    }
                }
            });
        });

        function clean_number(numb){
            var x = parseInt(String(numb).replace(/\./gi, ""));
            return x;
        }

        function isImage(ext) {
            switch (ext.toLowerCase()) {
            case 'jpg':
            case 'jpeg':
            // case 'gif':
            // case 'bmp':
            case 'png':
            case 'pdf':
            // case 'xls':
            // case 'xlsx':
                //etc
                return true;
            }
            return false;
        }

        function saveData(data, type){
            if (type == 'npwp'){
                listIdentitas[type] = {};
            }
            listIdentitas[type][data[type]] = data;
            localStorage.setItem('ebphtb.listIdentitas', JSON.stringify(listIdentitas));
        }

        function deleteRow(obj, type, niknpwp){
            $(obj).parents('tr').remove();
            delete listIdentitas[type][niknpwp];

            localStorage.setItem('ebphtb.listIdentitas', JSON.stringify(listIdentitas));
        }

    function generateIdentitas(type){
        var html = '';
        let index = 0;
        Object.values(listIdentitas[type]).forEach((data) => {
            if (type == 'nik'){
                html +=`<tr id="row-nik-${data.nik}">
                <td class="column_name" data-column_name="nik"><input type="text" style="border:0;width:100%;text-align:center" name="identitas[${index}][nik_wp]" value="${data.nik}" readonly/></td>
                <td class="column_name" data-column_name="nama"><input type="text" style="border:0;width:100%;text-align:center" name="identitas[${index}][nm_wp]" value="${data.nama}" readonly/></td>
                <td class="column_name" data-column_name="alamat"><input type="text" style="border:0;width:100%;text-align:center" name="identitas[${index}][alamat_wp]" value="${data.alamat}" readonly/>
                <input type="hidden" name="identitas[${index}][nama_penjual_ktp]" id="nama_penjual_ktp" value="${data.nama ?? ''}">
                <input type="hidden" name="identitas[${index}][alamat_penjual_ktp]" id="alamat_penjual_ktp" value="${data.alamat ?? ''}">
                <input type="hidden" name="identitas[${index}][rt_penjual_ktp]" id="rt_penjual_ktp" value="${data.no_rt ?? ''}">
                <input type="hidden" name="identitas[${index}][rw_penjual_ktp]" id="rw_penjual_ktp" value="${data.no_rw ?? ''}">
                <input type="hidden" name="identitas[${index}][kelurahan_penjual_ktp]" id="kelurahan_penjual_ktp" value="${data.kelurahan ?? ''}">
                <input type="hidden" name="identitas[${index}][kecamatan_penjual_ktp]" id="kecamatan_penjual_ktp" value="${data.kecamatan ?? ''}">
                <input type="hidden" name="identitas[${index}][kabkot_penjual_ktp]" id="kabkot_penjual_ktp" value="${data.kab_kota ?? ''}">
                <input type="hidden" name="identitas[${index}][provinsi_penjual_ktp]" id="provinsi_penjual_ktp" value="${data.provinsi ?? ''}">
                <input type="hidden" name="identitas[${index}][kd_kelurahan_penjual_ktp]" id="kd_kelurahan_penjual_ktp" value="${data.kd_kelurahan ?? ''}">
                <input type="hidden" name="identitas[${index}][kd_kecamatan_penjual_ktp]" id="kd_kecamatan_penjual_ktp" value="${data.kd_kecamatan ?? ''}">
                <input type="hidden" name="identitas[${index}][kd_kabkot_penjual_ktp]" id="kd_kabkot_penjual_ktp" value="${data.kd_dati2 ?? ''}">
                <input type="hidden" name="identitas[${index}][kd_provinsi_penjual_ktp]" id="kd_provinsi_penjual_ktp" value="${data.kd_propinsi ?? ''}">
                <input type="hidden" name="identitas[${index}][telp_wp]" value="${data.telepon ?? ''}" readonly/>
                <input type="hidden" name="identitas[${index}][hp_wp]" value="${data.hp ?? ''}" readonly/>
                <input type="hidden" name="identitas[${index}][email_wp]" value="${data.email ?? ''}" readonly/></td>
                <input type="hidden" name="identitas[${index}][tempat_lahir]" value="${data.tmpt_lhr ?? ''}" readonly/>
                <input type="hidden" name="identitas[${index}][tgl_lahir]" value="${data.tgl_lhr ?? ''}" readonly/>
                <input type="hidden" name="identitas[${index}][blok_wp]" value="${data.blok ?? ''}" readonly/>
                <input type="hidden" name="identitas[${index}][kebangsaan_wp]" value="${data.kebangsaan ?? ''}" readonly/>
                <input type="hidden" name="identitas[${index}][status_perkawinan_wp]" value="${data.status_perkawinan ?? ''}" readonly/>
                <input type="hidden" name="identitas[${index}][negara_asal]" value="${data.negara_asal ?? ''}" readonly/>
                <input type="hidden" name="identitas[${index}][no_paspor]" value="${data.no_paspor ?? ''}" readonly/>
                <input type="hidden" name="identitas[${index}][kdpos_penjual_ktp]" id="kdpos_penjual_ktp" value="${data.kode_pos ?? ''}"></td>
                <td>
                    <button type="button" class="btn btn-warning btn-xs" onclick="editForm(this,\'nik\', '${data.nik}');">Edit</button>
                    <button type="button" class="btn btn-danger btn-xs" onclick="deleteRow(this,\'nik\', '${data.nik}');">Delete</button>
                </td></tr>`;
            } else {
                html +=`<tr id="row-npwp-${data.npwp}">
                <td class="column_name" data-column_name="identitas[${index}][npwp]">${data.npwp}</td>
                <td class="column_name" data-column_name="identitas[${index}][nama]"><input type="text" style="border:0;width:100%;text-align:center" name="nama_badan" value="${data.nama}" readonly/></td>
                <td class="column_name" data-column_name="identitas[${index}][alamat]"><input type="text" style="border:0;width:100%;text-align:center" name="alamat_badan" value="${data.alamat}" readonly/>
                    <input type="hidden" name="identitas[${index}][nama_badan]" value="${data.nama ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][npwpwp]" value="${data.npwp ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][alamat_badan]" value="${data.alamat ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][jenis_pendaftaran_badan]" value="${data.jenis_pendaftaran_badan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][kategori_badan]" value="${data.kategori_badan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][status_badan]" value="${data.status_badan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][bentuk_badan]" value="${data.bentuk_badan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][status_kepemilikan]" value="${data.status_kepemilikan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][tlp_wp_badan]" value="${data.telepon ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][hp_wp_badan]" value="${data.hp ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][fax_wp_badan]" value="${data.fax ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][email_wp_badan]" value="${data.email ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][blok_wp_badan]" value="${data.blok_wp_badan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][no_wp_badan]" value="${data.no_wp_badan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][rt_wp_badan]" value="${data.rt_wp_badan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][rw_wp_badan]" value="${data.rw_wp_badan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][kd_provinsi]" value="${data.kd_provinsi ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][kd_kota_wp_badan]" value="${data.kd_kab_kota ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][kd_kecamatan_wp_badan]" value="${data.kd_kecamatan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][kd_kelurahan_wp_badan]" value="${data.kd_kelurahan ?? ''}" readonly/>

                    <input type="hidden" name="identitas[${index}][provinsi]" value="${data.provinsi ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][kota_wp_badan]" value="${data.kota_wp_badan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][kecamatan_wp_badan]" value="${data.kecamatan_wp_badan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][kelurahan_wp_badan]" value="${data.kelurahan_wp_badan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][kodepos_wp_badan]" value="${data.kodepos_wp_badan ?? ''}" readonly/>
                </td>
                <td>
                    <button type="button" class="btn btn-warning btn-xs" onclick="editForm(this,\'npwp\', '${data.npwp}');">Edit</button>
                    <button type="button" class="btn btn-danger btn-xs" onclick="deleteRow(this,\'npwp\', '${data.npwp}');">Delete</button>
                </td></tr>`;
            }
            index++;
        })

            $("#niknpwpshow").html(html);
        }

        $(document).ready(function(){
            generateIdentitas('nik');
            $('#templatespopsp2d').hide()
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
                        $('#display-image-dokumen-pendukung' + id).attr('src', noImage);
                    } else {
                        if (input.files[0].size > 1048576) {
                            swal("Perhatian", "File yang di input tidak boleh lebih dari 1MB.", "error");
                        } else {
                            if (ext == 'xls' || ext == 'xlsx') {
                                $('#display-image-dokumen-pendukung' + id).attr('src',
                                    "{{ asset('images/excel.png') }}");
                            } else if (ext == 'pdf') {
                                $('#display-image-dokumen-pendukung' + id).attr('src',
                                    "{{ asset('images/pdf.png') }}");
                            } else if (ext == 'zip') {
                                $('#display-image-dokumen-pendukung' + id).attr('src',
                                    "{{ asset('images/zip.png') }}");
                            } else if (ext == 'rar') {
                                $('#display-image-dokumen-pendukung' + id).attr('src',
                                    "{{ asset('images/rar.png') }}");
                            }  else {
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

        function terbilang(price) {
            console.log(price);
            $.get("{{url('/terbilang')}}/"+price, function(data) {
                $("#terbilang").html(data);
            });
        }

    function getLocalDataWP() {
        let nik = ''
        let nama = ''
        let alamat = '';
        let negara_asal = '';
        let no_paspor = '';
        let npwp = '';
        let regex = /^08\d{8,10}$/;


        if($('[name="kebangsaanwp"]:checked').val() == 90002001){
            nama_provinsi = $("#prov_wp option:selected").text();
            nama_dati2 = $("#dati2_wp option:selected").text();
            nama_kecamatan = $("#kecamatan_wp option:selected").text();
            nama_kelurahan = $("#kelurahan_wp option:selected").text();

            kebangsaan = $('#kebangsaan_wp').val();
            nik = $('#cek_nik_wp').val();
            nama = $('#nama_wp').val();
            alamat = $('#alamat_wp').val();
            blok = $('#blok_wp').val();
            rt = $('#rt_wp').val();
            rw = $('#rw_wp').val();
            kel = $('#kelurahan_wp').val();
            kec = $('#kecamatan_wp').val();
            kabkot = $('#dati2_wp').val();
            prov = $('#prov_wp').val();
            kdpos = $('#kodepos_wp').val();
            telepon = $('#telpwp').val();
            hp = $('#hpwp').val();
            tempat_lahir = $('#tempat_lahir').val();
            tgl_lahir = $('#tgl_lahir').val();
            email = $('#emailwp').val();
            npwp = $('#npwp_wp').val();
            status_perkawinan = $('#status_perkawinan_wp').val();
        } else{
            nama_provinsi = $("#prov_wp_asing option:selected").text();
            nama_dati2 = $("#dati2_wp_asing option:selected").text();
            nama_kecamatan = $("#kecamatan_wp_asing option:selected").text();
            nama_kelurahan = $("#kelurahan_wp_asing option:selected").text();
            kebangsaan = $('#kebangsaan_wp2').val();
            nik = $('#niora').val();
            nama = $('#nama_wp_asing').val();
            alamat = $('#alamat_wp_asing').val();
            blok = $('#blok_wp_asing').val();
            rt = $('#rt_wp_asing').val();
            rw = $('#rw_wp_asing').val();
            kel = $('#kelurahan_wp_asing').val();
            kec = $('#kecamatan_wp_asing').val();
            kabkot = $('#dati2_wp_asing').val();
            prov = $('#prov_wp_asing').val();
            kdpos = $('#kodepos_wp_asing').val();
            telepon = $('#telpwp_asing').val();
            hp = $('#hpwp_asing').val();
            tempat_lahir = $('#tempat_lahir_asing').val();
            tgl_lahir = $('#tgl_lahir_asing').val();
            email = $('#emailwp_asing').val();
            negara_asal = $('#negara_asal').val();
            no_paspor = $('#no_paspor').val();
            status_perkawinan = $('#status_perkawinan_wp_asing').val();
        }


        if (nik == ""){
            swal("NIK tidak boleh kosong", "", "error");
            return;
        }
        if (nama == ""){
            swal("Nama Wajib Pajak tidak boleh kosong", "", "error");
            return;
        }
        if (alamat == ""){
            swal("Alamat tidak boleh kosong", "", "error");
            return;
        }
        if (blok == ""){
            swal("Blok tidak boleh kosong", "", "error");
            return;
        }
        if (rt == ""){
            swal("RT tidak boleh kosong", "", "error");
            return;
        }
        if (rw == ""){
            swal("RW tidak boleh kosong", "", "error");
            return;
        }
        if (kel == ""){
            swal("Kelurahan tidak boleh kosong", "", "error");
            return;
        }
        if (kec == ""){
            swal("Kecamatan tidak boleh kosong", "", "error");
            return;
        }
        if (kabkot == ""){
            swal("Kabupaten/Kota tidak boleh kosong", "", "error");
            return;
        }
        if (prov == ""){
            swal("Provinsi tidak boleh kosong", "", "error");
            return;
        }
        if (telepon == ""){
            swal("No Telepon tidak boleh kosong","", "error");
            return;
        }
        if (hp == ""){
            swal("No Handphone tidak boleh kosong","", "error");
            return;
        }
        if (!regex.test(hp)) {
            swal("No Handphone harus sesuai format 08xxxxxxxxxx dan atau minimal 10 angka","", "error");
            return;
        }
        if (tempat_lahir == ""){
            swal("Tempat Lahir tidak boleh kosong", "", "error");
            return;
        }
        if (!tgl_lahir){
            swal("Tanggal Lahir tidak boleh kosong", "", "error");
            return;
        }
        if (email == ""){
            swal("Email tidak boleh kosong", "", "error");
            return;
        }

    // if($('[name="kebangsaanwp"]:checked').val() == 1){
    //     localStorage.setItem("nama_wp", nama);
    //     localStorage.setItem("nik_wp", nik);
    //     localStorage.setItem("alamat_wp", alamat);
    //     localStorage.setItem("rt_wp", rt);
    //     localStorage.setItem("rw_wp", rw);
    //     localStorage.setItem("kelurahan_wp", kel);
    //     localStorage.setItem("kecamatan_wp", kec);
    //     localStorage.setItem("kabupaten_wp", kabkot);
    //     localStorage.setItem("prov_wp", prov);
    //     localStorage.setItem("kdpos_wp", kdpos);
    //     localStorage.setItem("blok_wp", blok);
    //     localStorage.setItem("npwp_wp", npwp);
    //     localStorage.setItem("telepon", telepon);
    //     localStorage.setItem("tempat_lahir", tempat_lahir);
    //     localStorage.setItem("tgl_lahir", tgl_lahir);
    //     localStorage.setItem("status_perkawinan", status_perkawinan);
    //     localStorage.setItem("kebangsaan", kebangsaan);
    //     localStorage.setItem("email", email);
    // }

        saveData({
            nik : nik,
            nama : nama,
            alamat : alamat,
            telepon : telepon,
            hp : hp,
            email : email,
            tmpt_lhr : tempat_lahir,
            tgl_lhr : tgl_lahir,
            no_rt : rt,
            no_rw : rw,
            kd_kel : '',
            kd_kelurahan : kel,
            kd_kecamatan : kec,
            kd_kab_kota : kabkot,
            kd_provinsi : prov,
            kelurahan : kel,
            kelurahan : nama_kelurahan,
            kecamatan : nama_kecamatan,
            kab_kota : nama_dati2,
            provinsi : nama_provinsi,
            kode_pos : kdpos,
            no_blok : blok,
            kebangsaan : kebangsaan,
            negara_asal : negara_asal,
            no_paspor : no_paspor,
            status_perkawinan : status_perkawinan,
            npwp : npwp,

        }, 'nik');

            generateIdentitas('nik');
            $('#form_daftar_nik').modal('hide');
        }

        function getLocalDataBadan() {
            let npwp = ''
            let nama = ''
            let alamat = '';

        npwp = localStorage.getItem("npwp_badan");
        if(npwp == null){
            jenis_pendaftaran_badan = $('#jenis_pendaftaran_badan').val();
            kategori_badan = $('#kategori_badan').val();
            status_badan = $('#status_badan').val();
            bentuk_badan = $('#bentuk_badan').val();
            status_kepemilikan = $('#status_kepemilikan').val();
            npwp = $('#cek_npwp_badan').val();
            nama = $('#nama_wp_badan').val();
            alamat = $('#jalan_badan').val();
            blok_wp_badan = $('#blok_wp_badan').val();
            no_wp_badan = $('#no_wp_badan').val();
            rt_wp_badan = $('#rt_wp_badan').val();
            rw_wp_badan = $('#rw_wp_badan').val();
            provinsi = $('#provinsi').val();
            kota_wp_badan = $('#kota_wp_badan').val();
            kecamatan_wp_badan = $('#kecamatan_wp_badan').val();
            kelurahan_wp_badan = $('#kelurahan_wp_badan').val();
            kodepos_wp_badan = $('#kodepos_wp_badan').val();
            telepon = $('#tlp_wp_badan').val();
            hp = $('#hp_wp_badan').val();
            fax = $('#fax_wp_badan').val();
            email = $('#email_wp_badan').val();
        }else{
            jenis_pendaftaran_badan = $('#jenis_pendaftaran_badan').val();
            kategori_badan = $('#kategori_badan').val();
            status_badan = $('#status_badan').val();
            bentuk_badan = $('#bentuk_badan').val();
            status_kepemilikan = $('#status_kepemilikan').val();
            // npwp = localStorage.getItem("npwp_badan");
            // nama = localStorage.getItem("nama_badan");
            // alamat = localStorage.getItem("alamat_badan");
            npwp = $('#cek_npwp_badan').val();
            nama = $('#nama_wp_badan').val();
            alamat = $('#jalan_badan').val();
            blok_wp_badan = $('#blok_wp_badan').val();
            no_wp_badan = $('#no_wp_badan').val();
            rt_wp_badan = $('#rt_wp_badan').val();
            rw_wp_badan = $('#rw_wp_badan').val();
            provinsi = $('#provinsi').val();
            kota_wp_badan = $('#kota_wp_badan').val();
            kecamatan_wp_badan = $('#kecamatan_wp_badan').val();
            kelurahan_wp_badan = $('#kelurahan_wp_badan').val();
            kodepos_wp_badan = $('#kodepos_wp_badan').val();
            telepon = $('#tlp_wp_badan').val();
            hp = $('#hp_wp_badan').val();
            fax = $('#fax_wp_badan').val();
            email = $('#email_wp_badan').val();
        }

            nama_provinsi = $("#provinsi option:selected").text();
            nama_dati2 = $("#kota_wp_badan option:selected").text();
            nama_kecamatan = $("#kecamatan_wp_badan option:selected").text();
            nama_kelurahan = $("#kelurahan_wp_badan option:selected").text();


        saveData({
            jenis_pendaftaran_badan: jenis_pendaftaran_badan,
            kategori_badan: kategori_badan,
            status_badan: status_badan,
            bentuk_badan: bentuk_badan,
            status_kepemilikan: status_kepemilikan,
            npwp: npwp,
            nama: nama,
            alamat: alamat,
            blok_wp_badan: blok_wp_badan,
            no_wp_badan: no_wp_badan,
            rt_wp_badan: rt_wp_badan,
            rw_wp_badan: rw_wp_badan,
            provinsi: provinsi,
            kota_wp_badan: kota_wp_badan,
            kecamatan_wp_badan: kecamatan_wp_badan,
            kelurahan_wp_badan: kelurahan_wp_badan,
            nm_provinsi: nama_provinsi,
            nm_kota_wp_badan: nama_dati2,
            nm_kecamatan_wp_badan: nama_kecamatan,
            nm_kelurahan_wp_badan: nama_kelurahan,
            kodepos_wp_badan: kodepos_wp_badan,
            telepon: telepon,
            hp: hp,
            fax: fax,
            email: email,
        }, 'npwp');

            generateIdentitas('npwp');
        }

        function checkIdentitasWP(jenis) {

            let type = ''
            let id_no = '';
            let nama = '';

            if (jenis == "cek_nik_wp") {
                type = 'nik'
                id_no = $('#cek_nik_wp').val()
                nama = $('#nama_wp').val()
                if(id_no == '' || nama == ''){
                    swal("NIK dan Nama Wajib Pajak tidak boleh kosong", "", "error");
                    return;
                }
            } else {
                type = 'npwp'
                id_no = $('#cek_npwp_badan').val()
            }

            console.log(id_no);

            // console.log($('#cek_nik_wp').val());
            $('#loadnik_wp').show();
            $('#loadnik_wp_badan').show();
            $.ajax({
                url: "{{url('checkDataPenjualBPHTB')}}",
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id_no,
                    nama: nama,
                    type: type,
                    },
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#loadnik_wp').hide();
                    $('#loadnik_wp_badan').hide();

                console.log(data);
                if(jenis == "cek_nik_wp") {
                    if(data.valid) {
                        // $('#tanggal_lahir_wp').attr('type', 'text');
                        // $('#nama_wp').val(data.nama)
                        // $('#tempat_lahir_wp').val(data.tempat_lahir)
                        // $('#tanggal_lahir_wp').val(data.tanggal_lahir)
                        // localStorage.setItem("nama_wp", data.nama);
                        // localStorage.setItem("nik_wp", id_no);
                        // localStorage.setItem("alamat_wp", data.alamat);
                        // localStorage.setItem("rt_wp", data.rt);
                        // localStorage.setItem("rw_wp", data.rw);
                        // localStorage.setItem("kelurahan_wp", data.kelurahan);
                        // localStorage.setItem("kecamatan_wp", data.kecamatan);
                        // localStorage.setItem("kabupaten_wp", data.kabkot);
                        // localStorage.setItem("prov_wp", data.provinsi);
                        // localStorage.setItem("kdpos_wp", data.kdpos);
                        // localStorage.setItem("blok_wp", data.blok);

                        swal(data.message, "", "success");
                    } else {
                        swal(data.message, "", "error");
                        $('#nama_wp').val('')
                    }
                } else {
                    if(data.valid) {
                        $('#nama_wp_badan').val(data.nama)
                        $('#jalan_badan').val(data.alamat)
                        localStorage.setItem("nama_badan", data.nama);
                        localStorage.setItem("alamat_badan", data.alamat);
                        localStorage.setItem("npwp_badan", data.id_no);
                    } else {
                        swal(data.message, "", "error");
                        $('#nama_wp_badan').val('')
                        $('#jalan_badan').val('')
                    }
                }

                },
                error: function(data) {
                    $('#loadwp-'+type).hide();
                    console.log(data);
                }
            });
        }

        function cekNomorSk() {

            let no_sk = $('#no_sk').val();
            console.log(no_sk, "masuk ke cek no_sk");
        }

    function checkDataWP(type) {
        $('#nama_wp').val('')
        $('#tempat_lahir_wp').val('')
        $('#tanggal_lahir_wp').val('')
        $('#nama_wp_badan').val('')
        $('#jalan_badan').val('')
        $('#cek_nik_wp').val('')
        $('#cek_npwp_badan').val('')

            $('#nikwp-error').hide();
            $('#npwpwp-error').hide();
            $('#namawp').val('');
            $('#alamatwp').val('');
            $('#propinsiwp').val('');
            $('#kotawp').val('');
            $('#kecamatanwp').val('');
            $('#kelurahanwp').val('');
            // $('#rtwp').val('');
            // $('#rwwp').val('');
            $('#kdposwp').val('');
            $('#loadwp-nik').hide();
            $('#loadwp-npwp').hide();
            $('#loadwp-'+type).show();

        $.ajax({
            url: "{{url('checkDataPenjual')}}",
            data: {
                _token: '{{ csrf_token() }}',
                 id: $(`#${type}wp`).val(),
                 type: type
                 },
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                console.log(data, "dari checkDataWP");
                if (data.valid){
                    if(type == 'npwp'){
                        data.npwp = $(`#${type}wp`).val();
                    }

                    saveData(data, type);
                    generateIdentitas(type);
                } else {
                    nikwp = $('#nikwp').val()

                    $('#cek_nik_wp').val(nikwp)
                    $('#niora').val(nikwp)

                    $('#form_daftar_'+type).modal("show")
                    $('#'+type+'wp-error').html(data.message);
                    $('#'+type+'wp-error').show();
                }

                    $('#loadwp-'+type).hide();
                },
                error: function(data) {
                    $('#loadwp-'+type).hide();
                    console.log(data);
                }
            });
        }

        // function checkObjPajak(nop_objek) {
        //     $('#loadwp-nop').hide();
        //     $('#loadwp-nop').show();
        //     $.ajax({
        //         url: "{{url('objekpajak')}}",
        //         data: {_token: '{{ csrf_token() }}', nop_objek: $(`#${nop_objek}`).val()},
        //         type: 'GET',
        //         dataType: 'json',
        //         success: function(data) {
        //             console.log(data);
        //             if (data) {
        //                 $('#jalan').val(data.jalan_wp);
        //                 $('#rwwp').val(data.rw_wp);
        //                 $('#rtwp').val(data.rt_wp);
        //                 $('#blok_objek').val(data.blok_kav_no_op);
        //                 $('#kecamatan').val(data.kecamatan_op);
        //                 $('#kabupaten').val(data.kota_op);
        //                 $('#kelurahan').val(data.kelurahan_op);
        //                 $('#loadwp-nop').hide();
        //             } else {
        //                 var html = '';
        //                     html +='<span>Data tidak ditemukan</span>';
        //                 $('#nop_objek-error').html(html);
        //                 $('#nop_objek-error').show();
        //                 $('#loadwp-nop').hide();
        //             }
        //         },
        //         error: function(data) {
        //             $('#loadwp-nop').hide();
        //             console.log(data);
        //         }
        //     });
        // }

        $.ajax({
            statusCode: {
                500: function() {
                    console.log('NOP tidak terdaftar');
                }
            }
        })

        $(document).on('click', '.deletenik', function(){
            var button_id = $(this).attr("id");
            localStorage.removeItem("nama_wp");
            localStorage.removeItem("nik_wp");
            localStorage.removeItem("alamat_wp");
            localStorage.removeItem("kelurahan_wp");
            localStorage.removeItem("kecamatan_wp");
            localStorage.removeItem("kabupaten_wp");
            localStorage.removeItem("prov_wp");
            localStorage.removeItem("rt_wp");
            localStorage.removeItem("rw_wp");
            localStorage.removeItem("kodepos_wp");

            $('#row-'+button_id+'').remove();

            console.log($('#row-'+button_id+'').remove());

        });

        $(document).on('click', '.deletenpwp', function(){
            var button_npwp = $(this).attr("id");
            localStorage.removeItem("nama_badan");
            localStorage.removeItem("alamat_badan");
            localStorage.removeItem("npwp_badan");
            $('#row-'+button_npwp+'').remove();

            console.log($('#row-'+button_npwp+'').remove());
        });

        function deleteLocalStorage(){
            localStorage.removeItem("nama_wp");
            localStorage.removeItem("nik_wp");
            localStorage.removeItem("alamat_wp");
            localStorage.removeItem("kelurahan_wp");
            localStorage.removeItem("kecamatan_wp");
            localStorage.removeItem("kabupaten_wp");
            localStorage.removeItem("prov_wp");
            localStorage.removeItem("rt_wp");
            localStorage.removeItem("rw_wp");
            localStorage.removeItem("kodepos_wp");
            localStorage.removeItem("nama_badan");
            localStorage.removeItem("alamat_badan");
            localStorage.removeItem("npwp_badan");
        }

        function checkData(type) {
            $('#nikpenjual-error').hide();
            $('#npwppenjual-error').hide();
            $('#namapenjual').val('');
            $('#alamatpenjual').val('');
            $('#load-nik').hide();
            $('#load-npwp').hide();
            $('#load-'+type).show();
            $.ajax({
                url: "{{url('checkDataPenjual')}}",
                data: {_token: '{{ csrf_token() }}', id: $(`#${type}penjual`).val(), type: type},
                type: 'POST',
                dataType: 'json',
                success: function(data) {
                    if (data.valid) {
                        $('#namapenjual').val(data.nama);
                        $('#alamatpenjual').val(data.alamat);
                    } else {
                        $('#'+type+'penjual-error').html(data.message);
                        $('#'+type+'penjual-error').show();
                    }
                    $('#load-'+type).hide();
                },
                error: function(data) {
                    $('#load-'+type).hide();
                }
            });
        }
        //allow number only
        function isNumberKey(evt)
        {
            var charCode = (evt.which) ? evt.which : evt.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;

            return true;
        }

    function cekNamaNIK() {
        $('#nama_wp-error').html('');
        $('#nama_wp-error').hide();
        document.getElementById("button_save").disabled = false;

        let type = 'nik'
        let nik = $('#cek_nik_wp_edit').val();
        let nama = $('#nama_wp_edit').val();

        $.ajax({
            url: "{{url('checkNIKV2')}}",
            data: {_token: '{{ csrf_token() }}', id: nik, nama: nama},
            type: 'POST',
            dataType: 'json',
            success: function(data) {
                if (data.valid) {
                    // $('#namapenjual').val(data.nama);
                    // $('#alamatpenjual').val(data.alamat);
                    if(data.NAMA_LGKP == 'Tidak Sesuai'){
                        $('#nama_wp-error').html(data.NAMA_LGKP);
                        $('#nama_wp-error').show();
                        document.getElementById("button_save").disabled = true;
                        //$('#nama_wp_edit').val('');
                    }
                } else {
                    $('#nama_wp-error').html(data.message);
                    $('#nama_wp-error').show();
                    document.getElementById("button_save").disabled = true;
                }
                //$('#load-'+type).hide();
            },
            error: function(data) {
               // $('#load-'+type).hide();
            }
        });
    }

    function cekNamaNIKNew() {
        $('#nama_wp-error').html('');
        $('#nama_wp-error').hide();
        document.getElementById("button_save_new").disabled = false;

        let type = 'nik'
        let nik = $('#cek_nik_wp').val();
        let nama = $('#nama_wp').val();

        $.ajax({
            url: "{{url('checkNIKV2')}}",
            data: {_token: '{{ csrf_token() }}', id: nik, nama: nama},
            type: 'POST',
            dataType: 'json',
            success: function(data) {
                if (data.valid) {
                    if(data.NAMA_LGKP == 'Tidak Sesuai'){
                        $('#nama_wp-error').html(data.NAMA_LGKP);
                        $('#nama_wp-error').show();
                        document.getElementById("button_save_new").disabled = true;
                        //$('#nama_wp').val('');
                    }
                } else {
                    $('#nama_wp-error').html(data.message);
                    $('#nama_wp-error').show();
                    document.getElementById("button_save_new").disabled = true;
                }
                //$('#load-'+type).hide();
            },
            error: function(data) {
               // $('#load-'+type).hide();
            }
        });
    }

        function get_kecamatan() {
            var kd_dati2 = $('#kabkot').val();
            $.ajax({
                type: "POST",
                data: {
                    kd_dati2: kd_dati2,
                    _token: '{{ csrf_token() }}',
                },
                url: "{{url('get_kecamatan')}}",
                success: function(data) {

                    $('#kecamatan').html(data);
                    $('#kecamatan').selectpicker('refresh');
                    get_kelurahan();
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }

        function get_kelurahan() {
            var kd_dati2 = $('#kabkot').val();
            var kd_kecamatan = $('#kecamatan').val();
            var kd_kelurahan = $('#kelurahan').val();

            $.ajax({
                type: "POST",
                data: {
                    kd_dati2: kd_dati2,
                    kd_kecamatan: kd_kecamatan,
                    _token: '{{ csrf_token() }}',
                },
                url: "{{url('get_kelurahan')}}",
                success: function(data) {
                    $('#kelurahan').html(data);

                    $('#kelurahan').selectpicker('refresh');
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }

    //new
    function get_dati2_new() {
        var prov_wp = $('#prov_wp').val();
        $.ajax({
            type: "POST",
            data: {
                kd_propinsi: prov_wp,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_dati2_coretax')}}",
            success: function(data) {

                $('#dati2_wp').html(data);
                $('#dati2_wp').selectpicker('refresh');
                get_kecamatan_new();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }
    function get_kecamatan_new() {
        var prov_wp = $('#prov_wp').val();
        var dati2_wp = $('#dati2_wp').val();
        $.ajax({
            type: "POST",
            data: {
                kd_propinsi: prov_wp,
                kd_dati2: dati2_wp,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kecamatan_coretax')}}",
            success: function(data) {

                $('#kecamatan_wp').html(data);
                $('#kecamatan_wp').selectpicker('refresh');
                get_kelurahan_new();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function get_kelurahan_new() {
        var prov_wp = $('#prov_wp').val();
        var kd_dati2 = $('#dati2_wp').val();
        var kd_kecamatan = $('#kecamatan_wp').val();
        var kd_kelurahan = $('#kelurahan_wp').val();

        $.ajax({
            type: "POST",
            data: {
                kd_propinsi: prov_wp,
                kd_dati2: kd_dati2,
                kd_kecamatan: kd_kecamatan,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kelurahan_coretax')}}",
            success: function(data) {
                $('#kelurahan_wp').html(data);
                $('#kelurahan_wp').selectpicker('refresh');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function get_dati2_badan_new(id_prov) {
        var prov_wp = $('#provinsi_wp_badan').val();
        console.log('Kode Provinsi : '+prov_wp);
        console.log('Kode Provinsi onchange : '+id_prov);
        $.ajax({
            type: "POST",
            data: {
                kd_propinsi: prov_wp,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_dati2_coretax')}}",
            success: function(data) {

                $('#kota_wp_badan').html(data);
                $('#kota_wp_badan').selectpicker('refresh');
                get_kecamatan_new();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }
    function get_kecamatan_badan_new(id_kec) {
        var prov_wp = $('#provinsi_wp_badan').val();
        var dati2_wp = $('#kota_wp_badan').val();
        $.ajax({
            type: "POST",
            data: {
                kd_propinsi: prov_wp,
                kd_dati2: dati2_wp,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kecamatan_coretax')}}",
            success: function(data) {

                $('#kecamatan_wp_badan').html(data);
                $('#kecamatan_wp_badan').selectpicker('refresh');
                get_kelurahan_new();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function get_kelurahan_badan_new() {
        var prov_wp = $('#provinsi_wp_badan').val();
        var kd_dati2 = $('#kota_wp_badan').val();
        var kd_kecamatan = $('#kecamatan_wp_badan').val();
        var kd_kelurahan = $('#kelurahan_wp_badan').val();

        $.ajax({
            type: "POST",
            data: {
                kd_propinsi: prov_wp,
                kd_dati2: kd_dati2,
                kd_kecamatan: kd_kecamatan,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kelurahan_coretax')}}",
            success: function(data) {
                $('#kelurahan_wp_badan').html(data);
                $('#kelurahan_wp_badan').selectpicker('refresh');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    //asing
    function get_dati2_new_asing() {
        var prov_wp = $('#prov_wp_asing').val();
        $.ajax({
            type: "POST",
            data: {
                kd_propinsi: prov_wp,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_dati2_coretax')}}",
            success: function(data) {

                $('#dati2_wp_asing').html(data);
                $('#dati2_wp_asing').selectpicker('refresh');
                get_kecamatan_new_asing();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }
    function get_kecamatan_new_asing() {
        var prov_wp = $('#prov_wp_asing').val();
        var dati2_wp = $('#dati2_wp_asing').val();
        $.ajax({
            type: "POST",
            data: {
                kd_propinsi: prov_wp,
                kd_dati2: dati2_wp,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kecamatan_coretax')}}",
            success: function(data) {

                $('#kecamatan_wp_asing').html(data);
                $('#kecamatan_wp_asing').selectpicker('refresh');
                get_kelurahan_new_asing();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function get_kelurahan_new_asing() {
        var prov_wp = $('#prov_wp_asing').val();
        var kd_dati2 = $('#dati2_wp_asing').val();
        var kd_kecamatan = $('#kecamatan_wp_asing').val();
        var kd_kelurahan = $('#kelurahan_wp_asing').val();

        $.ajax({
            type: "POST",
            data: {
                kd_propinsi: prov_wp,
                kd_dati2: kd_dati2,
                kd_kecamatan: kd_kecamatan,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kelurahan_coretax')}}",
            success: function(data) {
                $('#kelurahan_wp_asing').html(data);
                $('#kelurahan_wp_asing').selectpicker('refresh');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }
    //end new

    //edit wp
    function get_dati2_edit(kd_dati2,kd_kecamatan,kd_kelurahan) {
        var prov_wp = $('#prov_wp_edit').val();

        $.ajax({
            type: "POST",
            data: {
                kd_propinsi: prov_wp,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_dati2_coretax')}}",
            success: function(data) {
                $('#kabupaten_wp_edit').html(data);
                $('#kabupaten_wp_edit').val(kd_dati2);
                $('#kabupaten_wp_edit').selectpicker('refresh');
                get_kecamatan_edit(kd_kecamatan,kd_kelurahan);
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function get_kecamatan_edit(kd_kecamatan,kd_kelurahan) {
        var prov_wp = $('#prov_wp_edit').val();
        var dati2_wp = $('#kabupaten_wp_edit').val();

        $.ajax({
            type: "POST",
            data: {
                kd_propinsi: prov_wp,
                kd_dati2: dati2_wp,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kecamatan_coretax')}}",
            success: function(data) {
                $('#kecamatan_wp_edit').html(data);
                $('#kecamatan_wp_edit').val(kd_kecamatan);
                $('#kecamatan_wp_edit').selectpicker('refresh');
                get_kelurahan_edit(kd_kelurahan);
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function get_kelurahan_edit(kd_kelurahan) {
        var prov_wp = $('#prov_wp_edit').val();
        var kd_dati2 = $('#kabupaten_wp_edit').val();
        var kd_kecamatan = $('#kecamatan_wp_edit').val();

        $.ajax({
            type: "POST",
            data: {
                kd_propinsi: prov_wp,
                kd_dati2: kd_dati2,
                kd_kecamatan: kd_kecamatan,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kelurahan_coretax')}}",
            success: function(data) {
                $('#kelurahan_wp_edit').html(data);
                $('#kelurahan_wp_edit').val(kd_kelurahan);
                $('#kelurahan_wp_edit').selectpicker('refresh');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function get_dati2_asing_edit(kd_dati2,kd_kecamatan,kd_kelurahan) {
        var prov_wp = $('#prov_wp_asing_edit').val();

        $.ajax({
            type: "POST",
            data: {
                kd_propinsi: prov_wp,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_dati2_coretax')}}",
            success: function(data) {
                $('#kabupaten_wp_asing_edit').html(data);
                $('#kabupaten_wp_asing_edit').val(kd_dati2);
                $('#kabupaten_wp_asing_edit').selectpicker('refresh');
                get_kecamatan_asing_edit(kd_kecamatan,kd_kelurahan);
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function get_kecamatan_asing_edit(kd_kecamatan,kd_kelurahan) {
        var prov_wp = $('#prov_wp_asing_edit').val();
        var dati2_wp = $('#kabupaten_wp_asing_edit').val();

        $.ajax({
            type: "POST",
            data: {
                kd_propinsi: prov_wp,
                kd_dati2: dati2_wp,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kecamatan_coretax')}}",
            success: function(data) {
                $('#kecamatan_wp_asing_edit').html(data);
                $('#kecamatan_wp_asing_edit').val(kd_kecamatan);
                $('#kecamatan_wp_asing_edit').selectpicker('refresh');
                get_kelurahan_asing_edit(kd_kelurahan);
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function get_kelurahan_asing_edit(kd_kelurahan) {
        var prov_wp = $('#prov_wp_asing_edit').val();
        var kd_dati2 = $('#kabupaten_wp_asing_edit').val();
        var kd_kecamatan = $('#kecamatan_wp_asing_edit').val();

        $.ajax({
            type: "POST",
            data: {
                kd_propinsi: prov_wp,
                kd_dati2: kd_dati2,
                kd_kecamatan: kd_kecamatan,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kelurahan_coretax')}}",
            success: function(data) {
                $('#kelurahan_wp_asing_edit').html(data);
                $('#kelurahan_wp_asing_edit').val(kd_kelurahan);
                $('#kelurahan_wp_asing_edit').selectpicker('refresh');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    //badan
    function get_dati2_badan_edit(kd_dati2,kd_kecamatan,kd_kelurahan) {
        var prov_wp = $('#provinsi_edit').val();

        $.ajax({
            type: "POST",
            data: {
                kd_propinsi: prov_wp,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_dati2_coretax')}}",
            success: function(data) {
                $('#kota_wp_badan_edit').html(data);
                $('#kota_wp_badan_edit').val(kd_dati2);
                $('#kota_wp_badan_edit').selectpicker('refresh');
                get_kecamatan_badan_edit(kd_kecamatan,kd_kelurahan);
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function get_kecamatan_badan_edit(kd_kecamatan,kd_kelurahan) {
        var prov_wp = $('#provinsi_edit').val();
        var dati2_wp = $('#kota_wp_badan_edit').val();

        $.ajax({
            type: "POST",
            data: {
                kd_propinsi: prov_wp,
                kd_dati2: dati2_wp,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kecamatan_coretax')}}",
            success: function(data) {
                $('#kecamatan_wp_badan_edit').html(data);
                $('#kecamatan_wp_badan_edit').val(kd_kecamatan);
                $('#kecamatan_wp_badan_edit').selectpicker('refresh');

                get_kelurahan_badan_edit(kd_kelurahan);
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function get_kelurahan_badan_edit(kd_kelurahan) {
        var prov_wp = $('#provinsi_edit').val();
        var kd_dati2 = $('#kota_wp_badan_edit').val();
        var kd_kecamatan = $('#kecamatan_wp_badan_edit').val();

        $.ajax({
            type: "POST",
            data: {
                kd_propinsi: prov_wp,
                kd_dati2: kd_dati2,
                kd_kecamatan: kd_kecamatan,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kelurahan_coretax')}}",
            success: function(data) {
                console.log(data);
                $('#kelurahan_wp_badan_edit').html(data);
                $('#kelurahan_wp_badan_edit').val(kd_kelurahan);
                $('#kelurahan_wp_badan_edit').selectpicker('refresh');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function editForm(obj, type, niknpwp){
        if(type == 'nik'){
            data_local =  JSON.parse(localStorage.getItem('ebphtb.listIdentitas'));

            nama_wp = data_local.nik[niknpwp].nama;
            nik_wp = data_local.nik[niknpwp].nik;
            alamat_wp = data_local.nik[niknpwp].alamat;
            rt_wp = data_local.nik[niknpwp].no_rt;
            rw_wp = data_local.nik[niknpwp].no_rw;
            kelurahan_wp = data_local.nik[niknpwp].kelurahan;
            kecamatan_wp = data_local.nik[niknpwp].kecamatan;
            kabupaten_wp = data_local.nik[niknpwp].kab_kota;
            propinsi_wp = data_local.nik[niknpwp].provinsi;
            kd_kelurahan_wp = data_local.nik[niknpwp].kd_kelurahan;
            kd_kecamatan_wp = data_local.nik[niknpwp].kd_kecamatan;
            kd_kabupaten_wp = data_local.nik[niknpwp].kd_kab_kota;
            kd_propinsi_wp = data_local.nik[niknpwp].kd_provinsi;
            kdpos_wp = data_local.nik[niknpwp].kode_pos;
            blok_wp = data_local.nik[niknpwp].no_blok;
            npwp_wp = data_local.nik[niknpwp].npwp;
            telepon = data_local.nik[niknpwp].telepon;
            hp = data_local.nik[niknpwp].hp;
            tempat_lahir = data_local.nik[niknpwp].tmpt_lhr;

            var dt = data_local.nik[niknpwp].tgl_lhr.split('-');
            var tgl_lahir = dt[2] +"-"+ dt[1] +"-"+ dt[0];


            status_perkawinan = data_local.nik[niknpwp].status_perkawinan;
            kebangsaan = data_local.nik[niknpwp].kebangsaan;
            email = data_local.nik[niknpwp].email;
            negara_asal = data_local.nik[niknpwp].negara_asal;
            no_paspor = data_local.nik[niknpwp].no_paspor;

            if(kebangsaan == '90002001'){//INDO
                $('#cek_nik_wp_edit').val(nik_wp);
                $('#nama_wp_edit').val(nama_wp);
                $('#alamat_wp_edit').val(alamat_wp);
                $('#prov_wp_edit').val(kd_propinsi_wp);
                $('#prov_wp_edit').selectpicker('refresh');
                get_dati2_edit(kd_kabupaten_wp,kd_kecamatan_wp,kd_kelurahan_wp);
                get_kecamatan_edit(kd_kecamatan_wp,kd_kelurahan_wp);
                get_kelurahan_edit(kd_kelurahan_wp);
                $('#rt_wp_edit').val(rt_wp);
                $('#rw_wp_edit').val(rw_wp);
                $('#blok_wp_edit').val(blok_wp);
                $('#kodepos_wp_edit').val(kdpos_wp);
                $('#npwp_wp_edit').val(npwp_wp);
                $('#telpwp_edit').val(telepon);
                $('#hpwp_edit').val(hp);
                $('#tempat_lahir_edit').val(tempat_lahir);

                $('#tgl_lahir_edit').val(tgl_lahir);
                $('#emailwp_edit').val(email);
                $('#status_perkawinan_wp_edit').val(status_perkawinan);
                $('#status_perkawinan_wp_edit').attr('checked', true);
                $('#kebangsaan_wp_edit').val(kebangsaan);
                $('#kebangsaan_wp_edit_hidden').val(kebangsaan);
                $('#status_perkawinan_wp_edit_hidden').val(status_perkawinan);
                if(status_perkawinan == 90001002){
                    $('#status_perkawinan_wp2_edit').attr('checked', true);
                }else{
                    $('#status_perkawinan_wp_edit').attr('checked', true);
                }

                if(kebangsaan == 90002002){
                    $('#kebangsaan_wp2_edit').attr('checked', true);
                }else{
                    $('#kebangsaan_wp_edit').attr('checked', true);
                }

                $('#form_edit_'+type).modal('show');
                $('#kebangsaan_asing_edit').hide();
                $('#kebangsaan_indo_edit').show();
            }else{ //ASING
                $('#niora_edit').val(nik_wp);
                $('#nama_wp_asing_edit').val(nama_wp);
                $('#alamat_wp_asing_edit').val(alamat_wp);
                $('#prov_wp_asing_edit').val(kd_propinsi_wp);
                $('#prov_wp_asing_edit').selectpicker('refresh');
                get_dati2_asing_edit(kd_kabupaten_wp,kd_kecamatan_wp,kd_kelurahan_wp);
                get_kecamatan_asing_edit(kd_kecamatan_wp,kd_kelurahan_wp);
                get_kelurahan_asing_edit(kd_kelurahan_wp);
                $('#rt_wp_asing_edit').val(rt_wp);
                $('#rw_wp_asing_edit').val(rw_wp);
                $('#blok_wp_asing_edit').val(blok_wp);
                $('#kodepos_wp_asing_edit').val(kdpos_wp);
               // $('#npwp_wp_edit').val(npwp_wp);
                $('#telpwp_asing_edit').val(telepon);
                $('#hpwp_asing_edit').val(hp);
                $('#tempat_lahir_asing_edit').val(tempat_lahir);
                $('#tgl_lahir_asing_edit').val(tgl_lahir);
                $('#status_perkawinan_wp_asing_edit').val(status_perkawinan);
                $('#status_perkawinan_wp_asing_edit_hidden').val(status_perkawinan);
                $('#kebangsaan_wp2_asing_edit').val(kebangsaan);
                $('#kebangsaan_wp_edit_hidden').val(kebangsaan);


                $('#emailwp_asing_edit').val(email);
                $('#negara_asal_edit').val(negara_asal);
                $('#no_paspor_edit').val(no_paspor);
                if(status_perkawinan == 90001002){
                    $('#status_perkawinan_wp2_asing_edit').attr('checked', true);
                }else{
                    $('#status_perkawinan_wp_asing_edit').attr('checked', true);
                }

                if(kebangsaan == 90002002){
                    $('#kebangsaan_wp2_asing_edit').attr('checked', true);
                }else{
                    $('#kebangsaan_wp_asing_edit').attr('checked', true);
                }


                $('#form_edit_'+type).modal('show');
                $('#kebangsaan_asing_edit').show();
                $('#kebangsaan_indo_edit').hide();
            }

        }else if(type == 'npwp'){
            data_local =  JSON.parse(localStorage.getItem('ebphtb.listIdentitas'));

            jenis_pendaftaran_badan = data_local.npwp[niknpwp].jenis_pendaftaran_badan;
            kategori_badan = data_local.npwp[niknpwp].kategori_badan;
            status_badan = data_local.npwp[niknpwp].status_badan;
            bentuk_badan = data_local.npwp[niknpwp].bentuk_badan;
            status_kepemilikan = data_local.npwp[niknpwp].status_kepemilikan;
            nama = data_local.npwp[niknpwp].nama;
            jeniswp = data_local.npwp[niknpwp].jeniswp;
            alamat = data_local.npwp[niknpwp].alamat;
            npwp = data_local.npwp[niknpwp].npwp;
            badan_hukum = data_local.npwp[niknpwp].badan_hukum;
            fax = data_local.npwp[niknpwp].fax;
            rt = data_local.npwp[niknpwp].rt_wp_badan;
            rw = data_local.npwp[niknpwp].rw_wp_badan;
            blok = data_local.npwp[niknpwp].blok_wp_badan;
            no = data_local.npwp[niknpwp].no_wp_badan;
            telp = data_local.npwp[niknpwp].telepon;
            hp = data_local.npwp[niknpwp].hp;
            email = data_local.npwp[niknpwp].email;
            kd_kecamatan = data_local.npwp[niknpwp].kd_kecamatan;
            kd_kelurahan = data_local.npwp[niknpwp].kd_kelurahan;
            kd_kab_kota = data_local.npwp[niknpwp].kd_kab_kota;
            kd_provinsi = data_local.npwp[niknpwp].kd_provinsi;
            kecamatan_wp_badan = data_local.npwp[niknpwp].kecamatan_wp_badan;
            kelurahan_wp_badan = data_local.npwp[niknpwp].kelurahan_wp_badan;
            kota_wp_badan = data_local.npwp[niknpwp].kota_wp_badan;
            provinsi = data_local.npwp[niknpwp].provinsi;
            kodepos_wp_badan = data_local.npwp[niknpwp].kodepos_wp_badan;

            $('#kategori_badan_edit').val(kategori_badan);
            $('#kategori_badan_edit').selectpicker('refresh');

            $('#status_badan_edit').val(status_badan);
            $('#status_badan_edit').selectpicker('refresh');
            $('#bentuk_badan_edit').val(bentuk_badan);
            $('#bentuk_badan_edit').selectpicker('refresh');
            $('#status_kepemilikan_edit').val(status_kepemilikan);
            $('#status_kepemilikan_edit').selectpicker('refresh');
            $('#kodepos_wp_badan_edit').val(kodepos_wp_badan);
            $('#no_wp_badan_edit').val(no);


            $('#cek_npwp_badan_edit').val(npwp);
            $('#nama_wp_badan_edit').val(nama);
            $('#jalan_badan_edit').val(alamat);
            $('#blok_wp_badan_edit').val(blok);
            $('#rt_wp_badan_edit').val(rt);
            $('#rw_wp_badan_edit').val(rw);

            $('#tlp_wp_badan_edit').val(telp);
            $('#hp_wp_badan_edit').val(hp);
            $('#fax_wp_badan_edit').val(fax);
            $('#email_wp_badan_edit').val(email);

            $('#provinsi_edit').val(kd_provinsi);
            $('#provinsi_edit').selectpicker('refresh');

            get_dati2_badan_edit(kd_kab_kota,kd_kecamatan,kd_kelurahan);
            get_kecamatan_badan_edit(kd_kecamatan,kd_kelurahan);
            get_kelurahan_badan_edit(kd_kelurahan);

            $('#form_edit_'+type).modal('show');
        }
    }

    function getLocalDataBadanEdit() {
        let npwp = ''
        let nama = ''
        let alamat = '';

        jenis_pendaftaran_badan = $('#jenis_pendaftaran_badan_edit').val();
        kategori_badan = $('#kategori_badan_edit').val();
        status_badan = $('#status_badan_edit').val();
        bentuk_badan = $('#bentuk_badan_edit').val();
        status_kepemilikan = $('#status_kepemilikan_edit').val();

        npwp = $('#cek_npwp_badan_edit').val();
        nama = $('#nama_wp_badan_edit').val();
        alamat = $('#jalan_badan_edit').val();
        blok_wp_badan = $('#blok_wp_badan_edit').val();
        no_wp_badan = $('#no_wp_badan_edit').val();
        rt_wp_badan = $('#rt_wp_badan_edit').val();
        rw_wp_badan = $('#rw_wp_badan_edit').val();
        provinsi = $('#provinsi_edit').val();
        kota_wp_badan = $('#kota_wp_badan_edit').val();
        kecamatan_wp_badan = $('#kecamatan_wp_badan_edit').val();
        kelurahan_wp_badan = $('#kelurahan_wp_badan_edit').val();
        kodepos_wp_badan = $('#kodepos_wp_badan_edit').val();
        telepon = $('#tlp_wp_badan_edit').val();
        hp = $('#hp_wp_badan_edit').val();
        fax = $('#fax_wp_badan_edit').val();
        email = $('#email_wp_badan_edit').val();
        type = 'npwp';

        nama_provinsi = $("#provinsi_edit option:selected").text();
        nama_dati2 = $("#kota_wp_badan_edit option:selected").text();
        nama_kecamatan = $("#kecamatan_wp_badan_edit option:selected").text();
        nama_kelurahan = $("#kelurahan_wp_badan_edit option:selected").text();

        if (npwp == ""){
            swal("NPWP tidak boleh kosong", "", "error");
            return;
        }
        if (nama == ""){
            swal("Nama Wajib Pajak tidak boleh kosong", "", "error");
            return;
        }
        if (alamat == ""){
            swal("Alamat tidak boleh kosong", "", "error");
            return;
        }
        if (no_wp_badan == ""){
            swal("Blok tidak boleh kosong", "", "error");
            return;
        }
        if (rt_wp_badan == ""){
            swal("RT tidak boleh kosong", "", "error");
            return;
        }
        if (rw_wp_badan == ""){
            swal("RW tidak boleh kosong", "", "error");
            return;
        }
        if (kelurahan_wp_badan == ""){
            swal("Kelurahan tidak boleh kosong", "", "error");
            return;
        }
        if (kecamatan_wp_badan == ""){
            swal("Kecamatan tidak boleh kosong", "", "error");
            return;
        }
        if (kota_wp_badan == ""){
            swal("Kabupaten/Kota tidak boleh kosong", "", "error");
            return;
        }

        if (telepon == ""){
            swal("No Telepon tidak boleh kosong","", "error");
            return;
        }
        if (hp == ""){
            swal("No Handphone tidak boleh kosong","", "error");
            return;
        }

            if (email == ""){
                swal("Email tidak boleh kosong", "", "error");
                return;
            }

        $('#loadnik_wp').show();
        $('#loadnik_wp_badan').show();

        saveData({
            jenis_pendaftaran_badan: jenis_pendaftaran_badan,
            kategori_badan: kategori_badan,
            status_badan: status_badan,
            bentuk_badan: bentuk_badan,
            status_kepemilikan: status_kepemilikan,
            npwp: npwp,
            nama: nama,
            alamat: alamat,
            blok_wp_badan: blok_wp_badan,
            no_wp_badan: no_wp_badan,
            rt_wp_badan: rt_wp_badan,
            rw_wp_badan: rw_wp_badan,
            provinsi: provinsi,
            kota_wp_badan: kota_wp_badan,
            kecamatan_wp_badan: kecamatan_wp_badan,
            kelurahan_wp_badan: kelurahan_wp_badan,
            nm_provinsi: nama_provinsi,
            nm_kota_wp_badan: nama_dati2,
            nm_kecamatan_wp_badan: nama_kecamatan,
            nm_kelurahan_wp_badan: nama_kelurahan,
            kodepos_wp_badan: kodepos_wp_badan,
            telepon: telepon,
            hp: hp,
            fax: fax,
            email: email,
        }, 'npwp');

        generateIdentitas('npwp');
    }

        function saveSubjek(data_subjek,subjek_detail,type) {
            $.ajax({
                url: "{{url('update_subjek')}}",
                data: {
                    _token: '{{ csrf_token() }}',
                    data_subjek: data_subjek,
                    subjek_detail: subjek_detail,
                    type: type

                },
                type: 'POST',
                dataType: 'json',

                success: function(data) {
                    $('#loadnik_wp').hide();
                    $('#loadnik_wp_badan').hide();
                        if(data.valid) {
                            swal(data.message, "Berhasil update data subjek", "success");
                        } else {
                            swal(data.message, "", "error");
                        }
                },
                error: function(data) {
                    $('#loadwp-'+type).hide();
                    console.log(data);
                }
            });
        }

        function getLocalDataWPEdit() {
            let nik = ''
            let nama = ''
            let alamat = '';
        let nama_provinsi = '';
        let nama_dati2 = '';
        let nama_kecamatan = '';
        let nama_kelurahan = '';
        let npwp = '';
        let regex = /^08\d{8,10}$/;

        kebangsaan = $('#kebangsaan_wp_edit_hidden').val();
        if(kebangsaan == 90002001){
            nama_provinsi = $("#prov_wp_edit option:selected").text();
            nama_dati2 = $("#kabupaten_wp_edit option:selected").text();
            nama_kecamatan = $("#kecamatan_wp_edit option:selected").text();
            nama_kelurahan = $("#kelurahan_wp_edit option:selected").text();


            nik = $('#cek_nik_wp_edit').val();
            nama = $('#nama_wp_edit').val();
            alamat = $('#alamat_wp_edit').val();
            blok = $('#blok_wp_edit').val();
            rt = $('#rt_wp_edit').val();
            rw = $('#rw_wp_edit').val();
            kel = $('#kelurahan_wp_edit').val();

            kec = $('#kecamatan_wp_edit').val();
            kabkot = $('#kabupaten_wp_edit').val();
            prov = $('#prov_wp_edit').val();
            kdpos = $('#kodepos_wp_edit').val();
            telepon = $('#telpwp_edit').val();
            hp = $('#hpwp_edit').val();
            tempat_lahir = $('#tempat_lahir_edit').val();
            var dt = $('#tgl_lahir_edit').val().split('-');
            var tgl_lahir = dt[2] +"-"+ dt[1] +"-"+ dt[0];

            //tgl_lahir = $('#tgl_lahir_edit').val();
            email = $('#emailwp_edit').val();
            npwp = $('#npwp_wp_edit').val();
            kebangsaan = $('#kebangsaan_wp_edit_hidden').val();
            status_perkawinan = $('#status_perkawinan_wp_edit_hidden').val();
        }else{
            nama_provinsi = $("#prov_wp_asing_edit option:selected").text();
            nama_dati2 = $("#kabupaten_wp_asing_edit option:selected").text();
            nama_kecamatan = $("#kecamatan_wp_asing_edit option:selected").text();
            nama_kelurahan = $("#kelurahan_wp_asing_edit option:selected").text();
            kebangsaan = $('#kebangsaan_wp_edit_hidden').val();
            nik = $('#niora_edit').val();
            nama = $('#nama_wp_asing_edit').val();
            alamat = $('#alamat_wp_asing_edit').val();
            blok = $('#blok_wp_asing_edit').val();
            rt = $('#rt_wp_asing_edit').val();
            rw = $('#rw_wp_asing_edit').val();
            kel = $('#kelurahan_wp_asing_edit').val();
            kec = $('#kecamatan_wp_asing_edit').val();
            kabkot = $('#kabupaten_wp_asing_edit').val();
            prov = $('#prov_wp_asing_edit').val();
            kdpos = $('#kodepos_wp_asing_edit').val();
            telepon = $('#telpwp_asing_edit').val();
            hp = $('#hpwp_asing_edit').val();
            tempat_lahir = $('#tempat_lahir_asing_edit').val();
            var dt = $('#tgl_lahir_asing_edit').val().split('-');
            var tgl_lahir = dt[2] +"-"+ dt[1] +"-"+ dt[0];
            //tgl_lahir = $('#tgl_lahir_asing_edit').val();
            email = $('#emailwp_asing_edit').val();
            negara_asal = $('#negara_asal_edit').val();
            no_paspor = $('#no_paspor_edit').val();
            status_perkawinan = $('#status_perkawinan_wp_asing_edit_hidden').val();
        }


        type = 'nik';


        if (nik == ""){
            swal("NIK tidak boleh kosong", "", "error");
            return;
        }
        if (nama == ""){
            swal("Nama Wajib Pajak tidak boleh kosong", "", "error");
            return;
        }
        if (alamat == ""){
            swal("Alamat tidak boleh kosong", "", "error");
            return;
        }
        if (blok == ""){
            swal("Blok tidak boleh kosong", "", "error");
            return;
        }
        if (rt == ""){
            swal("RT tidak boleh kosong", "", "error");
            return;
        }
        if (rw == ""){
            swal("RW tidak boleh kosong", "", "error");
            return;
        }
        if (kel == ""){
            swal("Kelurahan tidak boleh kosong", "", "error");
            return;
        }
        if (kec == ""){
            swal("Kecamatan tidak boleh kosong", "", "error");
            return;
        }
        if (kabkot == ""){
            swal("Kabupaten/Kota tidak boleh kosong", "", "error");
            return;
        }
        if (prov == ""){
            swal("Provinsi tidak boleh kosong", "", "error");
            return;
        }
        if (telepon == ""){
            swal("No Telepon tidak boleh kosong","", "error");
            return;
        }
        if (hp == ""){
            swal("No Handphone tidak boleh kosong","", "error");
            return;
        }
        if (!regex.test(hp)) {
            swal("No Handphone harus sesuai format 08xxxxxxxxxx dan atau minimal 10 angka","", "error");
            return;
        }
        if (tempat_lahir == ""){
            swal("Tempat Lahir tidak boleh kosong", "", "error");
            return;
        }
        if (!tgl_lahir){
            swal("Tanggal Lahir tidak boleh kosong", "", "error");
            return;
        }
        if (email == ""){
            swal("Email tidak boleh kosong", "", "error");
            return;
        }

        $('#loadnik_wp').show();
        $('#loadnik_wp_badan').show();

        saveData({
            nik : nik,
            nama : nama,
            alamat : alamat,
            alamat_lgkp : alamat,
            telepon : telepon,
            hp : hp,
            email : email,
            tmpt_lhr : tempat_lahir,
            tgl_lhr : tgl_lahir,
            no_rt : rt,
            no_rw : rw,
            kd_kel : '',
            kd_kelurahan : kel,
            kd_kecamatan : kec,
            kd_kab_kota : kabkot,
            kd_provinsi : prov,
            npwp : npwp,
            kelurahan : nama_kelurahan,
            kecamatan : nama_kecamatan,
            kab_kota : nama_dati2,
            provinsi : nama_provinsi,
            kode_pos : kdpos,
            no_blok : blok,
            kebangsaan : kebangsaan,
            negara_asal : negara_asal,
            no_paspor : no_paspor,
            status_perkawinan : status_perkawinan,
        }, 'nik');

        generateIdentitas('nik');
    }

        function jenis_pelayanan_change_handler(obj) {
            let subPelOcr = {
                '700100' : 'https://youtu.be/DRhapL-HKoI|wp/hiburan/download_template_spop/hiburan_template_spop.docx',
                '600100' : 'https://youtu.be/DRhapL-HKoI|wp/restoran/download_template_spop/restoran_template_spop.docx',
                '500100' : 'https://youtu.be/DRhapL-HKoI|wp/hotel/download_template_spop/hotel_template_spop.docx',
                '1000100' : 'https://youtu.be/DRhapL-HKoI|wp/parkir/download_template_spop/parkir_template_spop.docx',
                '300100' : 'https://youtu.be/DRhapL-HKoI|wp/pbbkb/download_template_spop/pbbkb_template_spop.docx'
            };

            let hrefDownloadSpop = $('#btndownloadspolspop').attr('href');

            $('#templatespopsp2d').hide();
            var cek_pela = $('#pelayananid').val();
            var cek_pel = cek_pela.split('|')[2];
            // enable dropdown
            $('#metode-data-pendukung-id').removeAttr('disabled');
            selectedSubPelayanan = obj.value;
            subPelSelected = obj.value.split("|").pop();
            var npwp = document.getElementById("npwp");
            var noket = document.getElementById("noket");
            var namaobjek = document.getElementById("namaobjek");
            // alert(subPelSelected);
            idPelayanan = $('#pelayananid').val().split("|").pop();

            let findSubPelOcr = subPelOcr.hasOwnProperty(subPelSelected);

            if (subPelOcr.hasOwnProperty(subPelSelected)) {
                $('#templatespopsp2d').show();

                let attributeSpopTemplate = subPelOcr[subPelSelected];

                let attrArray = attributeSpopTemplate.split('|');
                let urlYoutube = attrArray[0];
                let urlDownload = hrefDownloadSpop+'/'+attrArray[1];

                $('#btndownloadspolspop').attr('href', urlDownload);
                $('#btnYoutube').attr('href', urlYoutube);
            }

            // alert(idPelayanan);
            reset_data_pendukung();

            $('#metode-data-pendukung-id').selectpicker('refresh')

            //mutasi perubahan npwpd sp2d
            if (cek_pel == 5002 || cek_pel == 6002 || cek_pel == 7002 || cek_pel == 3002 || cek_pel == 10002) {
                let mutasi = document.getElementById('mutasi');
                let objekBaru = document.getElementById('objekBaru');
                let objekBaruMaps = document.getElementById('objekBaruMaps');
                mutasi.style.display = 'block';
                objekBaru.style.display = 'none';
                objekBaruMaps.style.display = 'none';
                document.getElementById('jalan').removeAttribute('required');
                document.getElementById('rtwp').removeAttribute('required');
                document.getElementById('rwwp').removeAttribute('required');
                document.getElementById('provinsi').removeAttribute('required');
                document.getElementById('kabkot').removeAttribute('required');
                document.getElementById('kecamatan').removeAttribute('required');
                document.getElementById('kelurahan').removeAttribute('required');
            }
            else {
                let mutasi = document.getElementById('mutasi');
                let objekBaru = document.getElementById('objekBaru');
                let objekBaruMaps = document.getElementById('objekBaruMaps');
                mutasi.style.display = 'none';
                objekBaru.style.display = 'block';
                objekBaruMaps.style.display = 'block';
                document.getElementById('provinsi').setAttribute('required', true);
                document.getElementById('kabkot').setAttribute('required', true);
                document.getElementById('kecamatan').setAttribute('required', true);
                document.getElementById('kelurahan').setAttribute('required', true);
            }
        }

        function jenis_pelayanan_change_handler_new(obj) {
            let jnsPelayanan = $("#pelayananid").val();

            selectedSubPelayanan = '';

            $('#presentase').hide();
            $('#pembebasan').hide();
            $('#no_sk').prop('required',false);
            $('#nama_sk').prop('required', false);
            $('#prop_pembebasan').hide();
            $('#prop_non_pembebasan').show();
            $('#propinsi_wp_pembebasan').prop('required', false);

            $.ajax({
                type: 'GET',
                dataType: 'json',
                url: `{{ url('wp/'.$slug.'/get_list_sub_layanan/${obj.value}') }}`,
                success: function(data) {
                    let pelayananDropdown = $("#pelayanansubid");
                    pelayananDropdown.selectpicker('refresh');
                    $('#data-pendukung').empty(); //bersihin html jenis dokumen
                    //$('#pelayanansubid').html(data);

                    pelayananDropdown.empty();

                    pelayananDropdown.append($("<option />").val("").text("--- Pilih Jenis Sub Pelayanan ---"));
                    //alert(pelayananDropdown.append($("<option />").val("").text("--- Pilih Sub Jenis Pelayanan ---")))
                    data.map((pelayanan) => {
                        if(pelayanan.status_aktif == 'Y'){
                            pelayananDropdown.append($("<option />").val(pelayanan.id_jns_pelayanan + '|' +
                                pelayanan.urut_detail_pelayanan + '|' + pelayanan.id_jns_pajak +
                                '|' + pelayanan.urut + '|' + pelayanan.id_jns_pelayanan_det).text(
                                pelayanan.nm_pelayanan_detail));
                        }
                    });
                    pelayananDropdown.selectpicker('refresh');
                },
                error: function(err) {
                    swal("Oops", `Gagal mengambil data jenis Sub layanan: ${err.responseJSON.message}`,
                        'error');
                }
            });
            reset_data_pendukung();
        }

        function reset_data_pendukung() {
            // reset to default, just in case user update the list again
            $("#metode-data-pendukung-id").val("1").change();
            $('#data-pendukung').empty();
        }

        var isDokNew = false;
        function update_metode_penyampaian(obj) {
            if ( selectedSubPelayanan != ""){
                if (obj.value == 1) {
                    isDokNew = true;
                    add_dokumen_pelayanan(selectedSubPelayanan);
                    $('#buttonDoc').show();
                } else if (obj.value == 2) {
                    isDokNew = true;
                    add_alamat_pelayanan(selectedSubPelayanan);
                    $('#buttonDoc').hide();
                }
            }
        }

        // Old Change jenis_pelayananan
        function add_dokumen_pelayanan(obj) {
            $.ajax({
                type: 'GET',
                dataType: 'json',
                // url: `{{ url('wp/pelayanan/get_list_dokumen/${obj}') }}`,
                url: `{{ url('wp/'.$slug.'/get_list_dokumen_sp2d_insert/${obj}') }}`,

                success: function(data) {
                    $('#data-pendukung').empty(); //bersihin html jenis dokumen
                    let html = '';
                    html += '<br><br>';
                    $('#data-pendukung').append(html);
                    const dataPendukung = data["pendukung"];
                    const prevDataPendukung = data["prevDataPendukung"];
                    const prevNoPermohonan = data["prevNoPermohonan"];
                    const noUser = data["noUser"];
                    for (var i = 0; i < dataPendukung.length; i++) {
                        var $required = (dataPendukung[i].mandatory) == 1 ? 'required' : '';
                        var $required_span = (dataPendukung[i].mandatory) == 1 ?
                            '<span class="col-red">*</span>' : '';

                        var fileDownload;
                        var linkDownload;
                        fileDownload = dataPendukung[i].file_download;

                        if (fileDownload != null && fileDownload.includes("http")) {
                            linkDownload = "(<a href='"+fileDownload;
                        } else {
                            linkDownload = "(<a href='{{ url('documents/') }}/"+dataPendukung[i].file_download;
                        }

                        var $template = (dataPendukung[i].flag_download) == 1 ? linkDownload+"' target='_blank'>" + "Unduh Template Disini" + "</a>)" : "";
                        let prevDokumen = '';
                        let linkPrevDokumen = '';
                        let prevData = '';
                        // alert(dataPendukung[i].file_download);

                        if (prevDataPendukung !== null) {
                            if (prevDataPendukung[i] && prevDataPendukung[i].lampiran_dokumen !== null) {
                                if (prevDataPendukung[i].lampiran_dokumen.includes("HCP://")) {
                                    prevDokumen = prevDataPendukung[i].lampiran_dokumen.replace("HCP://", "");
                                    linkPrevDokumen =
                                        `{{ url('wp/pelayanan/download_dokumen/${prevDokumen}') }}`
                                    prevData =
                                        `(<a href=${linkPrevDokumen} target='_blank'>"${prevDokumen}"</a>)`;
                                } else {
                                    prevDokumen = prevDataPendukung[i].lampiran_dokumen;
                                    linkPrevDokumen =
                                        `{{ url('imagespelayanan/WP/${noUser}depepe/${prevNoPermohonan}/${prevDokumen}') }}`
                                    prevData =
                                        `(<a href=${linkPrevDokumen} target='_blank'>"${prevDokumen}"</a>)`;
                                }
                            }

                        }

                        html = '';
                        html += '<div class="row clearfix data-pendukung">';
                        html += '<div class="col-xs-1">';
                        html +=
                            '<img src="{{ asset('images/no-image.jpg') }}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung' +
                            dataPendukung[i].dokumenid +
                            '" style="max-width: 60%; max-height: 60px; cursor: pointer;" onclick="upload_dokumen_pendukung(' +
                            dataPendukung[i].dokumenid + ');">';
                        html += '<input type="file" name="imagedokumenpendukung' + dataPendukung[i].dokumenid +
                            '" id="imagedokumenpendukung' + dataPendukung[i].dokumenid +
                            '" style="display: none;" accept="image/*;capture=camera" ' + $required + ' />';
                        html += '</div>';
                        html += '<div class="col-xs-6">'

                        html += '<p class="m-b-10 font-bold"> ' + dataPendukung[i].dokumen + ' ' +
                            $required_span + ' ' + $template + '</p>';
                        html += '<span id="filename-dokumen-pendukung' + dataPendukung[i].dokumenid +
                            '"> </span>';
                        html += '</div>';
                        // html +=    '<div class="col-xs-3" />'

                        html += '</div>';

                        $('#data-pendukung').append(html);
                    }
                },
                error: function(err) {
                    swal("Oops", `Gagal mengambil data jenis dokumen: ${err.responseJSON.message}`, 'error');
                }
            });
        }

        async function set_alamat() {
            var nop_objek = $('#nop_objek').val();
            console.log(nop_objek);
            $('#modal-loader-setdata').modal('show');
            $('#jalan').val('');
            $('#blok_objek').val('');
            $('#rtwp').val('');
            $('#rwwp').val('');
            $('#kabupaten').empty();
            $('#kecamatan').empty();
            $('#kelurahan').empty();
            await $.ajax({
                type: "POST",
                dataType: 'json',
                data: {_token: '{{ csrf_token() }}', nop_objek:nop_objek},
                url: "{{ url('wp/'.$slug.'/pelayanan/set_alamat') }}",
                success: function(data) {
                    console.log(data);
                        $('#modal-loader-setdata').modal('hide');
                        if ( data[3] != ""){
                            // let jalan = data[3].split(':');
                            // let rt1 = jalan[2].replace('RW','');
                            // let rt2 = rt1.replace(' ','');
                            // let rt = rt2.replace(' ','');
                            // let rw = jalan[3].replace(' ','');
                            $('#jalan').val(data[3]);
                            $('#rtwp').val(data[4]);
                            $('#rwwp').val(data[5]);
                            $('#blok_objek').val(data[6]);
                        }
                        $('#kabupaten').html(data[0]);
                        $('#kabupaten option[value=""]').remove();
                        $('#kabupaten').selectpicker('refresh');
                        $('#kecamatan').html(data[1]);
                        $('#kecamatan option[value=""]').remove();
                        $('#kecamatan').selectpicker('refresh');
                        $('#kelurahan').html(data[2]);
                        $('#kelurahan option[value=""]').remove();
                        $('#kelurahan').selectpicker('refresh');
                },
                error: function(data) {
                    console.log(data);
                    $('#modal-loader-setdata').modal('hide');
                }
            });

        }

        function upload_dokumen_pendukung(id) {
            $("#imagedokumenpendukung" + id).trigger("click");
            $("#imagedokumenpendukung" + id).change(function() {
                readURL(this, id)
            })
        }

        async function set_nopd(nopd) {
            var nop_objek = $('#nopd').val();
            $('#modal-loader-setdata').modal('show');
            $('#jalan').val('');
            $('#blok_objek').empty();
            $('#rtwp').val('');
            $('#rwwp').val('');
            $('#nama_op').val('');
            $('#kawasan').val('');
            // $('#kecamatan').empty();
            // $('#kabkot').empty();
            // $('#kelurahan').empty();
            let tahunan = $('#tahun_pajak').val();
            await $.ajax({
                type: "POST",
                dataType: 'json',
                data: {_token: '{{ csrf_token() }}', nopd:nopd},
                url: "{{ url('wp/'.$slug.'/pelayanan/set_nopd') }}",
                success: function(data) {
                    console.log(data);
                        $('#modal-loader-setdata').modal('hide');
                        if ( data[3] != ""){
                            $('#jalan2').val(data[3]);
                            $('#rtwp2').val(data[4]);
                            $('#rwwp2').val(data[5]);
                            $('#blok_objek').val(data[6]);
                            $('#nama_op').val(data[7]);
                            $('#kawasan').val(data[8]);
                        }
                        // $('#kabkot').html(data[0]);
                        // $('#kabkot option[value=""]').remove();
                        // $('#kabkot').selectpicker('refresh');
                        // $('#kecamatan').html(data[1]);
                        // $('#kecamatan option[value=""]').remove();
                        // $('#kecamatan').selectpicker('refresh');
                        // $('#kelurahan').html(data[2]);
                        // $('#kelurahan option[value=""]').remove();
                        // $('#kelurahan').selectpicker('refresh');
                },
                error: function(data) {
                    console.log(data);
                    $('#modal-loader-setdata').modal('hide');
                }
            });
        }

    </script>
@endpush
