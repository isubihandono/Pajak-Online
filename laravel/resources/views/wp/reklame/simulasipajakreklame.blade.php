@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">SIMULASI NOTA PERHITUNGAN JASA PERIKLANAN- PAJAK REKLAME</h1>
    </div>
</div>
@endsection

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h3 style="text-align:center;margin-bottom:20px"> PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA <br>
                    BADAN PENDAPATAN DAERAH <br>
                    <span style="font-size: 19px; margin-top: 10px; display: inline-block;"> Jl. Abdul Muis No.66
                        Telp.3865580-85 Fax.3865788 Jakarta 10110 </span>
                    </h3>
                    
                    <h5 style="text-align:center;"> SURAT PERMOHONAN {{ ($pelayananid == '32') ? 'PENDAFTARAN' : 'PERPANJANGAN' }} PERUSAHAAN JASA PERIKLANAN <br>
                        PAJAK REKLAME
                    </h5>
                    @include('common.errors')
                    <div class="form-spopd m-t-5 m-b-5">
                        {{-- form 1 --}}
                        <div class="form-spopd-content">
                            <ul class="nav nav-tabs tab-nav-right form-spopd-tab-nav" role="tablist">
                            </ul>
                            <div id="hitungSimulasi">
                                <form method="POST" name="registration">
                                    @csrf
                                    <div class="tab-content form-spopd-tab-content">
                                        <div id="wizard_horizontal">
                                            <div class="header p-l-0">
                                                <h4>I. Data Input Reklame :</h4>
                                                <div class="alert alert-warning is-data-wajib-pajak-alert"
                                                style="display: none;">
                                                Karena diselenggarakan sendiri, isian data wajib pajak disamakan dengan data
                                                pemilik reklame
                                            </div>
                                        </div>
                                        
                                        
                                        
                                        
                                        <table class="table table-bordered table-striped table-hover" style="width:100%">
                                            
                                            <tr class="is-data-wajib-pajak">
                                                <td style="width:25%"> <label class="form-label">Jenis Penyelenggara <span class="col-red">*</span></label></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select class="form-control show-tick" id="jenisPenyelenggara"
                                                            name="jenis_penyelenggara">
                                                            <option value="sendiri">Pribadi</option>
                                                            <option value="biro"> Pihak Ketiga/Biro Reklame</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        
                                        
                                        <tr class="is-data-wajib-pajak" id="formbiroreklame" style="display: none"  >
                                            <td style="width:25%"><label class="form-label">Nama Biro Reklame<span class="col-red">*</span></label></span><span id="biro-requred"
                                                class="col-red" style="display:none;"> *</span></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select name="idbiro" id="idbiro"
                                                            class="form-control show-tick" data-live-search="true"
                                                            data-size="8" onchange="checkBiro();">
                                                            <option value="" selected>---Pilih Biro---</option>
                                                            
                                                            @foreach ($dataBiro as $biro)
                                                            <option value="{{ $biro->no }}">
                                                                {{ $biro->no }} - {{ $biro->nama }}
                                                            </option>
                                                            @endforeach
                                                            
                                                        </select>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        
                                        <tr class="is-data-wajib-pajak">
                                            <td style="width:25%"> <label class="form-label">Tanggal Pendaftaran<span class="col-red">*</span></label></span></td>
                                            <td>
                                                <div class="input-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="tgldaftar" id="tgldaftar" placeholder="Pilih Tanggal Pendaftaran" value="" style="padding: 10px;">
                                                    </div>
                                                </div>
                                                
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width:25%"> <label class="form-label">Jangka Waktu Pemasangan Reklame <span class="col-red">*</span></label></span></td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text"
                                                        class="datepicker form-control awalpasang"
                                                        data-dtp="dtp_hxvjg" name="awalpasang"
                                                        id="awalpasang" value=""
                                                        placeholder="Silahkan pilih tanggal awal pemasangan"
                                                        data-placeholder="Silahkan pilih tanggal awal pemasangan"
                                                        style="width:43%;display:inline;">
                                                        
                                                        &nbsp;&nbsp;
                                                        <sup>s</sup>/<sub>d</sub>&nbsp;&nbsp;
                                                        
                                                        <input type="text"
                                                        class="datepicker form-control akhirpasang"
                                                        data-dtp="dtp_hxvjg" id="akhirpasang"
                                                        name="akhirpasang" style="width:43%;display:inline;"
                                                        placeholder="Silahkan pilih tanggal akhir pemasangan"
                                                        data-placeholder="Silahkan pilih tanggal akhir pemasangan"
                                                        onchange="return validasiTanggalPemasangan()">
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width:25%"><label class="form-label">Masa Pajak <span class="col-red">*</span></label></span></td>
                                            <td>
                                                <div class="input-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="masapajak"
                                                        id="masapajak" readonly>
                                                    </div>
                                                    <span class="input-group-addon"> Hari </span>
                                                </div>
                                            </td>
                                        </tr>
                                        
                                        
                                        <tr>
                                            <td style="width:25%"><label class="form-label">Ketinggian Reklame<span class="col-red">*</span></label></span></td>
                                            <td>
                                                <div class="input-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="tinggi"
                                                        id="tinggi" onkeyup="switchSlider(this)">
                                                    </div>
                                                    {{-- <span class="input-group-addon"> m2 </span> --}}
                                                    
                                                </div>
                                                {{-- <div id="div1" class="col-red"></div> --}}
                                            </td>
                                        </tr>
                                        
                                        
                                        <tr>
                                            <td style="width:25%"><label class="form-label">Ukuran Reklame <span class="col-red">*</span></label></span></td>
                                            <td>
                                                <table width="100%">
                                                    <tr>
                                                        <td>Muka 1 :</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    {{-- <input type="number" class="form-control"
                                                                    max="10000"
                                                                    oninput="this.value = Math.abs(this.value)"
                                                                    name="panjang1"
                                                                    onkeyup="return calculateLuas('1')"
                                                                    onchange="return calculateLuas('1')"
                                                                    id="panjang1"> --}}
                                                                    <input type="text" class="form-control only-number" name="panjang1" id="panjang1" class="text" size="8" onkeyup="return calculateLuas('1')"
                                                                    onchange="return calculateLuas('1')">
                                                                    <input type="text" style="display:none"
                                                                    name="panjang1_lama">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>x</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    {{-- <input type="number" class="form-control"
                                                                    max="10000"
                                                                    oninput="this.value = Math.abs(this.value)"
                                                                    name="lebar1"
                                                                    onkeyup="return calculateLuas('1')"
                                                                    onchange="return calculateLuas('1')"
                                                                    id="lebar1"> --}}
                                                                    <input type="text" class="form-control only-number" name="lebar1" id="lebar1" class="text" size="8" onkeyup="return calculateLuas('1')"
                                                                    onchange="return calculateLuas('1')">
                                                                    <input type="text" style="display:none"
                                                                    name="lebar1_lama">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>=</td>
                                                        <td>
                                                            <div class="input-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control"
                                                                    name="total1" id="total1" readonly>
                                                                </div>
                                                                <span class="input-group-addon"> m<sup>2</sup></span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Muka 2 :</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    {{-- <input type="number" class="form-control"
                                                                    max="10000"
                                                                    oninput="this.value = Math.abs(this.value)"
                                                                    name="panjang2"
                                                                    onkeyup="return calculateLuas('2')"
                                                                    onchange="return calculateLuas('2')"
                                                                    id="panjang2"> --}}
                                                                    <input type="text" class="form-control only-number" name="panjang2" id="panjang2" class="text" size="8" onkeyup="return calculateLuas('2')"
                                                                    onchange="return calculateLuas('2')">
                                                                    <input type="text" style="display:none"
                                                                    name="panjang2_lama">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>x</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    {{-- <input type="number" class="form-control"
                                                                    max="10000"
                                                                    oninput="this.value = Math.abs(this.value)"
                                                                    name="lebar2"
                                                                    onkeyup="return calculateLuas('2')"
                                                                    onchange="return calculateLuas('2')"
                                                                    id="lebar2"> --}}
                                                                    <input type="text" class="form-control only-number" name="lebar2" id="lebar2" class="text" size="8" onkeyup="return calculateLuas('2')"
                                                                    onchange="return calculateLuas('2')">
                                                                    <input type="text" style="display:none"
                                                                    name="lebar2_lama">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>=</td>
                                                        <td>
                                                            <div class="input-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control"
                                                                    name="total2" id="total2" readonly>
                                                                </div>
                                                                <span class="input-group-addon"> m<sup>2</sup></span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Muka 3 :</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    {{-- <input type="number" class="form-control"
                                                                    max="10000"
                                                                    oninput="this.value = Math.abs(this.value)"
                                                                    name="panjang3"
                                                                    onkeyup="return calculateLuas('3')"
                                                                    onchange="return calculateLuas('3')"
                                                                    id="panjang3"> --}}
                                                                    <input type="text" class="form-control only-number" name="panjang3" id="panjang3" class="text" size="8" onkeyup="return calculateLuas('3')"
                                                                    onchange="return calculateLuas('3')">
                                                                    <input type="text" style="display:none"
                                                                    name="panjang3_lama">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>x</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    {{-- <input type="number" class="form-control"
                                                                    max="10000"
                                                                    oninput="this.value = Math.abs(this.value)"
                                                                    name="lebar3"
                                                                    onkeyup="return calculateLuas('3')"
                                                                    onchange="return calculateLuas('3')"
                                                                    id="lebar3"> --}}
                                                                    <input type="text" class="form-control only-number" name="lebar3" id="lebar3" class="text" size="8" onkeyup="return calculateLuas('3')"
                                                                    onchange="return calculateLuas('3')">
                                                                    <input type="text" style="display:none"
                                                                    name="lebar3_lama">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>=</td>
                                                        <td>
                                                            <div class="input-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control"
                                                                    name="total3" id="total3" readonly>
                                                                </div>
                                                                <span class="input-group-addon"> m<sup>2</sup></span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Muka 4 :</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    {{-- <input type="number" class="form-control"
                                                                    max="10000"
                                                                    oninput="this.value = Math.abs(this.value)"
                                                                    name="panjang4"
                                                                    onkeyup="return calculateLuas('4')"
                                                                    onchange="return calculateLuas('4')"
                                                                    id="panjang4"> --}}
                                                                    <input type="text" class="form-control only-number" name="panjang4" id="panjang4" class="text" size="8" onkeyup="return calculateLuas('4')"
                                                                    onchange="return calculateLuas('4')">
                                                                    <input type="text" style="display:none"
                                                                    name="panjang4_lama">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>x</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    {{-- <input type="number" class="form-control"
                                                                    max="10000"
                                                                    oninput="this.value = Math.abs(this.value)"
                                                                    name="lebar4"
                                                                    onkeyup="return calculateLuas('4')"
                                                                    onchange="return calculateLuas('4')"
                                                                    id="lebar4"> --}}
                                                                    <input type="text" class="form-control only-number" name="lebar4" id="lebar4" class="text" size="8" onkeyup="return calculateLuas('4')"
                                                                    onchange="return calculateLuas('4')">
                                                                    <input type="text" style="display:none"
                                                                    name="lebar4_lama">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>=</td>
                                                        <td>
                                                            <div class="input-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control"
                                                                    name="total4" id="total4" readonly>
                                                                </div>
                                                                <span class="input-group-addon"> m<sup>2</sup></span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="4">JUMLAH LUAS REKLAME</td>
                                                        <td>=</td>
                                                        <td valign="middle">
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control"
                                                                    name="luas" readonly
                                                                    style="display:inline-block;width:90%"
                                                                    id="luas">
                                                                    <input type="hidden" class="form-control"
                                                                    name="luasreklame_lama">
                                                                    m<sup>2</sup>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="6"><span class="text-danger text-bold">1 skpd
                                                            terdiri maksimal 4 muka, untuk muka selebihnya di
                                                            lakukan proses input kembali (note)</span></td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            
                                            <tr class="is-data-wajib-pajak">
                                                <td style="width:25%"> <label class="form-label">Letak<span class="col-red">*</span></label></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select class="form-control show-tick" id="letak"
                                                            name="letak">
                                                            <option value="" selected="selected">-- Pilih
                                                                Tata letak pemasangan --</option>
                                                                <option value="O">LUAR RUANGAN</option>
                                                                <option value="I">DALAM RUANGAN</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            
                                            
                                            <tr class="is-data-wajib-pajak">
                                                <td style="width:25%"> <label class="form-label">Perhitungan<span class="col-red">*</span></label></td>
                                                <td>
                                                    
                                                    
                                                    <div class="form-group">
                                                        <div class="form-line" id="jenisPerhitungan">
                                                            <select class="form-control show-tick" name="perhitungan" id="perhitungan" disabled>
                                                                {{-- <option value="K">KONTRAK</option> --}}
                                                                <option value="N">NSR (Nilai Sewa Reklame)</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            
                                            <tr class="is-data-wajib-pajak" style="display: none;">
                                                <td style="width:25%"> <label class="form-label">Perhitungan hasil<span class="col-red">*</span></label></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" id="perhitungan_hasil" class="form-control"
                                                            name="perhitungan_hasil" readonly>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            
                                            <tr class="is-data-wajib-pajak" style="display: none;">
                                                <td style="width:25%"> <label class="form-label">Kode Kecamatan<span class="col-red">*</span></label></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" id="kode_kecamatan" class="form-control"
                                                            name="kode_kecamatan" readonly>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            
                                            <tr class="is-data-wajib-pajak" style="display: none;">
                                                <td style="width:25%"> <label class="form-label">Kode Kecamatan<span class="col-red">*</span></label></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" id="kode_dati2" class="form-control"
                                                            name="kode_dati2" readonly>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            
                                            
                                            <tr id="kontrakhide">
                                                <td style="width:25%"> <label class="form-label">Kontrak<span class="col-red">*</span></label></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" id="kontrak" class="form-control is-auto-filled-biro format-rupiah"
                                                            name="kontrak" placeholder="Input Kontrak" onkeyup="switchSlider(this)">
                                                        </div>
                                                        <label id="namabiro-error" class="error" for="namabiro"
                                                        style="display: none;"></label>
                                                    </div>
                                                </td>
                                            </tr>
                                            
                                            
                                            <tr class="is-data-wajib-pajak">
                                                <td style="width:25%"> <label class="form-label">Jenis Reklame<span class="col-red">*</span></label></td>
                                                <td>
                                                    @foreach ($dataJenis as $key => $val)
                                                    <div class="col-sm-6" style="margin-bottom: 3px;">
                                                        <input id="{{ $val->kode }}" type="radio"
                                                        name="kdjenis" id="kdjenis" value="{{ $val->kode }}"
                                                        onchange="checkJenis(`{{ $val }}`)">
                                                        <label for="{{ $val->kode }}">
                                                            {{ $val->namajenis }} </label>
                                                        </div>
                                                        @endforeach
                                                    </td>
                                                </tr>
                                                
                                                <tr id="formmasadetik">
                                                    <td style="width:25%"><label class="form-label">Input Masa Detik Per Hari <span class="col-red">*</span></label></span></td>
                                                    
                                                    <td>
                                                        <div class="input-group">
                                                            <div class="form-line">
                                                                <input type="text" id="masadetik" class="form-control is-auto-filled-biro"
                                                                name="masadetik">
                                                            </div>
                                                            <label id="namabiro-error" class="error" for="namabiro"
                                                            style="display: none;"></label>
                                                        </div>
                                                    </td>
                                                </tr>
                                                
                                                
                                                <tr>
                                                    <td style="width:25%"><label class="form-label">Alamat / Tempat Pemasangan <span class="col-red">*</span></label></span></td>
                                                    <td>
                                                        <table style="width:100%">
                                                            <tr>
                                                                <td style="width:30px;">a.</td>
                                                                <td style="width:80px;">Nama Tempat</td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <div class="form-line">
                                                                            <input type="text" class="form-control text_uppercase" maxlength="100" name="tempatpasang" id="tempatpasang">
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width:30px;">b.</td>
                                                                <td style="width:80px;">Kota/Kab. Adm</td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <select class="form-control show-tick"
                                                                        id="kabkotpemasangan" name="kabkotpemasangan"
                                                                        onchange="get_kecamatan();">
                                                                        <option value="">--Pilih Kabupaten/Kota--</option>
                                                                        @foreach (list_mst_kota() as $kd_dati2 => $nm_dati2)
                                                                        <option required="false"
                                                                        value="{{ $kd_dati2 }}">
                                                                        {{ $nm_dati2 }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width:30px;">c.</td>
                                                            <td style="width:80px;">Kecamatan</td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <select class="form-control show-tick"
                                                                    id="kecamatanpemasangan"
                                                                    name="kecamatanpemasangan"
                                                                    onchange="get_kelurahan();">
                                                                    <option required="false" value="">--Pilih
                                                                        Kecamatan--</option>
                                                                    </select>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width:30px;">d.</td>
                                                            <td style="width:80px;">Kelurahan</td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <select class="form-control show-tick"
                                                                    id="kelurahanpemasangan"
                                                                    name="kelurahanpemasangan">
                                                                    <option required="false" value=""
                                                                    selected="selected">--Pilih
                                                                    Kelurahan--</option>
                                                                </select>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width:30px;">e.</td>
                                                        <td style="width:80px;">Alamat Pemasangan</td>
                                                        <td>
                                                            <div class="form-group">
                                                                
                                                                
                                                                <select class="form-control show-tick"
                                                                id="alamatpemasangan" name="alamatpemasangan" data-live-search="true">
                                                                <option value="" >--Pilih
                                                                    Alamat Pemasangan--</option>
                                                                </select>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width:30px;">f.</td>
                                                        <td style="width:80px;">No. Kavling</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control text_uppercase"
                                                                    name="nokavpasang" id="nokavpasang" maxlength="100"
                                                                    value="">
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width:30px;">g.</td>
                                                        <td style="width:80px;">Keterangan</td>
                                                        <td>
                                                            <div class="form-group m-b-0 p-b-0">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control text_uppercase"
                                                                    name="keterangan_objek" id="keterangan_objek"
                                                                    value="" maxlength="150">
                                                                </div>
                                                            </div>
                                                            <small class="col-red">*Gunakan isian ini untuk menambahkan keterangan data objek reklame anda. (Seperti : Kode Toko, Kode Reklame)</small>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width:25%"><label class="form-label">Titik Pasang <span class="col-red">*</span></label></span></td>
                                            <td>
                                                <div id="map" style="height: 300px;"></div>
                                                
                                                
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        Pencarian Alamat :
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control"
                                                                name="alamat_titik_pasang"
                                                                id="alamat_titik_pasang" value=""
                                                                onchange="getLongLat(this.value)">
                                                            </div>
                                                            <img src="{{ asset('images/loads.gif') }}"
                                                            id="alamat-titik-pasang-load" style="display: none;">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row align-items-center"
                                                style="display: flex !important; align-items: center !important;">
                                                <div class="col-sm-4">
                                                    Longitude
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" id="longitude"
                                                            class="form-control only-number" name="longitude">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    Latitude
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" id="latitude"
                                                            class="form-control only-number" name="latitude">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-2">
                                                    <div class="form-group">
                                                        
                                                        <button type="button" class="btn btn-info waves-effect"
                                                        onclick="checkByLonLat()">
                                                        <i class="material-icons">add_location</i>
                                                        <span>CEK TITIK</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </td>
                                </tr>
                                
                                <tr class="is-data-wajib-pajak" style="display: none;">
                                    <td style="width:25%"> <label class="form-label">Kota<span class="col-red">*</span></label></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" id="kota" class="form-control"
                                                name="kota" readonly>
                                            </div>
                                            <label id="namabiro-error" class="error" for="namabiro"
                                            style="display: none;"></label>
                                        </div>
                                    </td>
                                </tr>
                                
                                <tr class="is-data-wajib-pajak" style="display: none;">
                                    <td style="width:25%"> <label class="form-label">Kecamatan<span class="col-red">*</span></label></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" id="kecamatan" class="form-control"
                                                name="kecamatan" readonly>
                                            </div>
                                            <label id="namabiro-error" class="error" for="namabiro"
                                            style="display: none;"></label>
                                        </div>
                                    </td>
                                </tr>
                                
                                <tr class="is-data-wajib-pajak" style="display: none;">
                                    <td style="width:25%"> <label class="form-label">Kelurahan<span class="col-red">*</span></label></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" id="kelurahan" class="form-control"
                                                name="kelurahan" readonly>
                                            </div>
                                            <label id="namabiro-error" class="error" for="namabiro"
                                            style="display: none;"></label>
                                        </div>
                                    </td>
                                </tr>
                                
                                <tr class="is-data-wajib-pajak" style="display: none;">
                                    <td style="width:25%"> <label class="form-label">Alamatjalan<span class="col-red">*</span></label></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" id="alamatjalan" class="form-control"
                                                name="alamatjalan" readonly>
                                            </div>
                                            <label id="namabiro-error" class="error" for="namabiro"
                                            style="display: none;"></label>
                                        </div>
                                    </td>
                                </tr>
                                
                                
                                <tr class="is-data-wajib-pajak" style="display: none;">
                                    <td style="width:25%"> <label class="form-label">Kode Jenis2<span class="col-red">*</span></label></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" id="kdjenis2" class="form-control is-auto-filled-biro"
                                                name="kdjenis2" placeholder="Input Kode Objek" readonly>
                                            </div>
                                            <label id="namabiro-error" class="error" for="namabiro"
                                            style="display: none;"></label>
                                        </div>
                                    </td>
                                </tr>
                                
                                <tr class="is-data-wajib-pajak" style="display: none;">
                                    <td style="width:25%"> <label class="form-label">Jenis Objek<span class="col-red">*</span></label></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" id="kdobjek" class="form-control is-auto-filled-biro"
                                                name="kdobjek" placeholder="Input Kode Objek">
                                            </div>
                                            <label id="namabiro-error" class="error" for="namabiro"
                                            style="display: none;"></label>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="is-data-wajib-pajak" style="display: none;">
                                    <td style="width:25%"> <label class="form-label">Kode Jalan<span class="col-red">*</span></label></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" id="kdjalan" class="form-control is-auto-filled-biro"
                                                name="kdjalan" readonly>
                                            </div>
                                            <label id="namabiro-error" class="error" for="namabiro"
                                            style="display: none;"></label>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="is-data-wajib-pajak">
                                    <td style="width:25%"> <label class="form-label">Jumlah Pasang<span class="col-red">*</span></label></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="number" id="jmlpasang" class="form-control is-auto-filled-biro"
                                                name="jmlpasang" placeholder="Input Jumlah Pasang">
                                            </div>
                                            <label id="namabiro-error" class="error" for="namabiro"
                                            style="display: none;"></label>
                                        </div>
                                    </td>
                                </tr>
                                
                                <tr class="is-data-wajib-pajak">
                                    <td style="width:25%"><label class="form-label">Pengenal <span class="col-red">*</span></label></span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="col-sm-6" style="margin-bottom: 3px;">
                                                <input id="tidak" type="radio" name="pengenal_kirim" value="Tidak" checked>
                                                <label for="tidak">Tidak</label>
                                            </div>
                                            <div class="col-sm-6" style="margin-bottom: 3px;">
                                                <input id="ya" type="radio" name="pengenal_kirim" value="Ya">
                                                <label for="ya">Ya </label>
                                            </div>
                                        </div>
                                        <div class="form-line">  
                                            <label id="namabiro-error" class="error" for="namabiro"
                                            style="display: none;"></label>
                                        </div>  
                                    </td>
                                </tr>
                                
                                <tr class="is-data-wajib-pajak">
                                    <td style="width:25%"><label class="form-label">Pemda <span class="col-red">*</span></label></span></td>
                                    <td>
                                        <div class="form-group"> 
                                            <div class="col-sm-6" style="margin-bottom: 3px;">
                                                <input id="nonpemda" type="radio" name="pemda" value="N" checked>
                                                <label for="nonpemda">Non Pemda</label>
                                            </div>
                                            <div class="col-sm-6" style="margin-bottom: 3px;">
                                                <input id="pemda" type="radio" name="pemda" value="P">
                                                <label for="pemda">Pemda </label>
                                            </div>
                                        </div>
                                        <div class="form-line">  
                                            <label id="namabiro-error" class="error" for="namabiro"
                                            style="display: none;"></label>
                                        </div>     
                                    </td>
                                </tr>
                                
                                
                                <tr class="is-data-wajib-pajak">
                                    <td style="width:25%"><label class="form-label">Isi Materi Reklame <span class="col-red">*</span></label></span></td>
                                    <td>
                                        <div class="form-group"> 
                                            <div id="jenisRadio">
                                                <div class="col-sm-6" style="margin-bottom: 3px;">
                                                    <input type="radio" id="lain_lain" name="is_radios" value="lain-lain" checked>
                                                    <label for="lain_lain">Lainnya</label><br/>
                                                </div>
                                                <div class="col-sm-6" style="margin-bottom: 3px;">
                                                    <input type="radio" id="is_rokok" name="is_radios" value="is_rokok">
                                                    <label for="is_rokok">Rokok</label><br/>
                                                </div>
                                                <div class="col-sm-6" style="margin-bottom: 3px;">
                                                    <input type="radio" id="is_alkohol" name="is_radios" value="is_alkohol">
                                                    <label for="is_alkohol">Minuman Keras</label>
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="form-line">  
                                            <label id="namabiro-error" class="error" for="namabiro"
                                            style="display: none;"></label>
                                        </div>     
                                    </td>
                                </tr>
                                
                                <tr class="is-data-wajib-pajak" style="display: none">
                                    <td style="width:25%">Isi Materi Reklame<span class="col-red">*</span></td>
                                    <td>
                                        <div class="input-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" id="isimateri" name="isimateri">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                
                                
                            </table>
                            
                        </div>
                        
                        <div style="display: grid; justify-center: flex-end; margin-left: 100px; margin-right: 100px;">
                            <button class="btn btn-primary waves-effect" type="submit">HITUNG PAJAK REKLAME</button>
                        </div>
                    </form>
                </div>
            </div>
            
            {{-- form 2 --}}
            <div id="hide">
                
                
                <div class="tab-content form-spopd-tab-content"><br>
                    <table class="table table-bordered table-striped table-hover" style="width:100%">
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%"> <label class="form-label">Tampil NSR Awal<span class="col-red">*</span></label></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="tampil_nsr_awal" name="tampil_nsr_awal" value="" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">persen_pengenaan<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="persen_pengenaan" name="persen_pengenaan" value="" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak">
                            <td style="width:25%">Keterangan<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="keterangan" name="keterangan" value="" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">pajakrokok<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="pajakrokok" name="pajakrokok" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">dpp<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="dpp" name="dpp" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">pajakketinggian<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="pajakketinggian" name="pajakketinggian" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">pokokpajak<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="pokokpajak" name="pokokpajak" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">pajakLED100m<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="pajakLED100m" name="pajakLED100m" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">denda<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="denda" name="denda" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak">
                            <td style="width:25%">Total Pokok Pajak Sebelum Pengenaan<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="totalpokokpajak_sebelum_pengenaan" name="totalpokokpajak_sebelum_pengenaan" value="" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">grand_totalpokokpajak<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="grand_totalpokokpajak" name="grand_totalpokokpajak" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">totalpokokpajak<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="totalpokokpajak" name="totalpokokpajak" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">jambong<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="jambong" name="jambong" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">kodeobjek<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="kodeobjek" name="kodeobjek" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">kontrak<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="kontrak_hasil" name="kontrak_hasil" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">tampilnsr<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="tampilnsr" name="tampilnsr" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">nsr<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="nsr" name="nsr" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">nsr_awal<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="nsr_awal" name="nsr_awal" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak">
                            <td style="width:25%">NSR Akhir<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="nsr_akhir" name="nsr_akhir" value="" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">pengenal<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="pengenal" name="pengenal">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">pengurangan_pengenal<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="pengurangan_pengenal" name="pengurangan_pengenal" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">status_pengenal_jalan<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="status_pengenal_jalan" name="status_pengenal_jalan" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">pengurangan_pengenal_jalan<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="pengurangan_pengenal_jalan" name="pengurangan_pengenal_jalan" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">satuan<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="satuan" name="satuan" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">kelasjalan<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="kelasjalan" name="kelasjalan" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">today<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="today" name="today" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">masatayang<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="masatayang" name="masatayang" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">perda<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="perda" name="perda" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">faktor_pengurangan<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="faktor_pengurangan" name="faktor_pengurangan" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">nilai_setelah_pengenaan<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="nilai_setelah_pengenaan" name="nilai_setelah_pengenaan" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">snk_harian<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="snk_harian" name="snk_harian" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr class="is-data-wajib-pajak" style="display:none;">
                            <td style="width:25%">nk_standar_wp<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="nk_standar_wp" name="nk_standar_wp" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
                <div>
                    
                    
                    
                </div>
                <div style="display: flex; justify-content: flex-end;">
                    <a href="{{ url()->previous() }}" class="btn btn-danger waves-effect m-r-15">
                        Kembali
                    </a>
                    {{-- <input class="btn btn-primary waves-effect" type="submit" name="submit" value="Simpan"> --}}
                    <button type="submit" class="btn btn-primary waves-effect" onclick="simpanYa()">Simpan</button>
                </div>
            </div>
            
        </div>
    </div>
</div>
</div>
</div>

<!-- Loader Modal -->
<div class="modal fade" id="modal-loader" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{ asset('images/loader.gif') }}"><br>
                Mohon Menunggu.. <br>
                Sedang Mengunggah Dokumen dan Menyimpan Data..
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<!-- DateTime Picker -->
<link
href="{{ asset('template/adminbsb') }}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.8.0/dist/leaflet.css"
integrity="sha512-hoalWLoI8r4UszCkZ5kL8vayOGVae1oxXe/2A4AO6J9+580uKHDO3JdHb7NzwwzK5xr/Fs0W40kiNHxM9vyTtQ=="
crossorigin="" />
@endpush

@push('script')
<!-- Input Mask Plugin Js -->
<script src="{{ asset('template/adminbsb') }}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- JQuery Steps JS -->
<script src="{{ asset('template/adminbsb') }}/plugins/jquery-steps/jquery.steps.js"></script>
<script src="{{ asset('template/adminbsb') }}/plugins/jquery-validation/jquery.validate.js"></script>

<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Moment Plugin JS -->
<script src="{{ asset('template/adminbsb') }}/plugins/momentjs/moment.js"></script>
<!-- DateTime Picker -->
<script
src="{{ asset('template/adminbsb') }}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js">
</script>
<script src="https://unpkg.com/leaflet@1.8.0/dist/leaflet.js"
integrity="sha512-BB3hKbKWOc9Ez/TAwyWxNXeoV9c1v6FIeYiBieIWkpLjauysF18NzgR1MBNBXf8/KABdlkX68nAhlwcDFLGPCQ=="
crossorigin=""></script>

<script type="text/javascript">
    
    
    $(document).ready(function() {
        $('#kontrak').val('0');
        $("#perhitungan").val("N");
        $("#kontrakhide").hide();
        $("#perhitungan_hasil").val("N");
        $("#akhirpasang").prop("disabled", true)
        
        
        $('#jenisPenyelenggara').on('change', function(e){
            if ($("#jenisPenyelenggara").val() == "sendiri") {
                $('#jenisPerhitungan').html(`
                <select class="form-control show-tick" id="perhitungan" name="perhitungan" disabled="true">
                    <option value="N">NSR (Nilai Sewa Reklame)</option>
                </select>
                `)
                $("#formbiroreklame").hide();
                $("#idbiro").prop("required", false);
                $("#kontrakhide").hide();
                $('#perhitungan_hasil').val("N");
                
            }else{
                $('#jenisPerhitungan').html(`
                <select class="form-control show-tick" id="perhitungan" name="perhitungan">
                    <option value="K">KONTRAK</option>
                    <option value="N" id="perhitungannsr"()>NSR (Nilai Sewa Reklame)</option>
                </select>
                `)
                $("#formbiroreklame").show();
                $("#idbiro").prop("required", true);
                $("#kontrakhide").show();
                $('#perhitungan_hasil').val("K");
            }
        })
    });
    
    
    // $(document).ready(function() {
        
        //             $('#perhitungannsr').on('change', function(e){
            //                 alert('sdaasd')
            
            
            //             })
            //         });
            
            $(document).ready(function() {
                var txt = $(this).find("option:selected").val();
                $('#jenisPerhitungan').on('change', function() {
                    
                    if ($("#perhitungan").val() == "N") {
                        $('#perhitungan_hasil').val("N");
                        $("#kontrakhide").hide();
                    }else{
                        $('#perhitungan_hasil').val("K");
                        $("#kontrakhide").show();
                    }
                    // $('#perhitungan_hasil').val(txt);
                });
            });
            
            
            $(document).ready(function () {
                $("form[name='registration']").validate({
                    rules: {
                        tinggi: {
                            required: true,
                            number: true
                        },
                        awalpasang: {
                            required: true
                        },
                        // luas: {
                            //     required: true,
                            //     // rangelength: [10, 12],
                            //     number: true
                            // },
                            akhirpasang: {
                                required: true
                            },
                            tempatpasang: {
                                required: true
                            },
                            kabkotpemasangan: {
                                required: true
                            },
                            kecamatanpemasangan: {
                                required: true
                            },
                            kelurahanpemasangan: {
                                required: true
                            },
                            alamatpemasangan: {
                                required: true
                            },
                            jmlpasang: {
                                required: true,
                                number: true
                            },
                            panjang1: {
                                required: true
                            },
                            lebar1: {
                                required: true
                            }
                        },
                        ignore: [],
                        highlight: function(input) {
                            $(input).parents('.form-line').addClass('error');
                        },
                        unhighlight: function(input) {
                            $(input).parents('.form-line').removeClass('error');
                        },
                        errorPlacement: function(error, element) {
                            $(element).parents('.input-group').append(error);
                            $(element).parents('.form-group').append(error);
                        },
                        messages: {
                            tinggi: {
                                required: 'Kolom tinggi Harus di Isi',
                                number: "Input Hanya Boleh di Isi dengan Angka"
                            },
                            awalpasang: {
                                required: 'Kolom Harus di Isi',
                            },
                            akhirpasang: {
                                required: 'Kolom Harus di Isi',
                            },
                            luas: {
                                required: 'Kolom Luas Harus di Isi',
                                number: "Input Hanya Boleh di Isi dengan Angka"
                            },
                            tempatpasang: {
                                required: 'Kolom Nama Tempat Harus di Isi',
                                
                            },
                            kabkotpemasangan: {
                                required: 'Kolom Kota Harus di Isi',
                            },
                            kecamatanpemasangan: {
                                required: 'Kolom Kecamatan Harus di Isi',
                            },
                            kelurahanpemasangan: {
                                required: 'Kolom Kelurahan Harus di Isi',
                            },
                            alamatpemasangan: {
                                required: 'Kolom Alamat Harus di Isi',
                            },
                            jmlpasang: {
                                required: 'Kolom Jumlah Pasang Harus di Isi',
                                number: "Input Hanya Boleh di Isi dengan Angka",
                            },
                            panjang1: {
                                required: 'Kolom ini harus diisi'
                            },
                            lebar1: {
                                required: 'kolom ini harus diisi'
                            }
                        },
                        submitHandler: function (form) {
                            return false; 
                        }
                    });
                });
                //     switchSlider = function (e){
                    //     if (!e.value || e.value < 0) e.value=0;
                    // }
                    
                    $(".form-line").removeClass("focused");
                    for (index = 1; index <= 4; index++) {
                        calculateLuas(index);
                    }
                    $('.currency').inputmask('decimal', {
                        'alias': 'numeric',
                        'groupSeparator': '.',
                        'autoGroup': true,
                        'digits': 0,
                        'radixPoint': ",",
                        'digitsOptional': false,
                        'allowMinus': false
                    });
                    function calculateLuas(index) {
                        let panjang = $('#panjang' + index).val();
                        let lebar = $('#lebar' + index).val();
                        let calc = panjang * lebar;
                        let hasilTotal = Math.round(calc * 100) / 100;
                        $('#total' + index).val(hasilTotal);
                        let luas = 0;
                        let muka = 0;
                        for (i = 1; i <= 4; i++) {
                            luas = luas + parseFloat($('#total' + i).val());
                            if (parseFloat($('#total' + i).val()) > 0) {
                                muka = muka + 1;
                            }
                        }
                        luas = Math.round(luas * 100) / 100;
                        $('#luas').val(luas);
                        $('#muka').val(muka);
                    }
                    
                    
                    
                    
                    
                    $(document).ready(function() {
                        $('.format-rupiah').keyup(function() {
                            var bilangan = $('#kontrak').val();
                            var result = formatRupiah(bilangan)
                            $('#kontrak').val(result);
                        });
                    });
                    
                    function formatRupiah(angka, prefix)
                    {
                        var number_string = angka.replace(/[^,\d]/g, '').toString(),
                        split    = number_string.split(','),
                        sisa     = split[0].length % 3,
                        rupiah     = split[0].substr(0, sisa),
                        ribuan     = split[0].substr(sisa).match(/\d{3}/gi);
                        
                        if (ribuan) {
                            separator = sisa ? '.' : '';
                            rupiah += separator + ribuan.join('.');
                        }
                        
                        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                        return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
                    }
                    
                    $(document).ready(function() {
                        if ($("input[name='kdjenis']:checked").val() == "0107") {
                            
                            $("#formmasadetik").show();
                            $("#masadetik").prop("required", true);
                            
                        }
                        // fungsi show_request
                        $("#hide").hide();
                        var details = {};
                    });
                    var map
                    
                    
                    /// CEK NOTA REKLAME
                    $('#hitungSimulasi form').on('submit', function(e) {
                        e.preventDefault();
                        const data = $(this).serialize();
                        $.ajax({
                            url: "{{ url('wp/reklame/simulasi/nota-hitung') }}",
                            type: 'POST',
                            dataType: 'JSON',
                            data,
                            success: function(response) {
                                if (response.type == 'success') {
                                    const currency = new Intl.NumberFormat('id-ID', {
                                        style: 'currency',
                                        currency: 'IDR',
                                    })
                                    // console.log(currency.format(3500));
                                    // currency.format(response.data.totalpokokpajak_sebelum_pengenaan)
                                    
                                    var converRp = currency.format(response.data.totalpokokpajak_sebelum_pengenaan);
                                    var convertNsr = currency.format(response.data.nsr_akhir);
                                    
                                    $('#tampil_nsr_awal').val(response.data.tampil_nsr_awal)
                                    $('#persen_pengenaan').val(response.data.persen_pengenaan)
                                    $('#keterangan').val(response.data.keterangan)
                                    $('#pajakrokok').val(response.data.pajakrokok)
                                    $('#dpp').val(response.data.dpp)
                                    $('#pajakketinggian').val(response.data.pajakketinggian)
                                    $('#pokokpajak').val(response.data.pokokpajak)
                                    $('#pajakLED100m').val(response.data.pajakLED100m)
                                    $('#denda').val(response.data.denda)
                                    $('#totalpokokpajak_sebelum_pengenaan').val(converRp)
                                    $('#grand_totalpokokpajak').val(response.data.grand_totalpokokpajak)
                                    $('#totalpokokpajak').val(response.data.totalpokokpajak)
                                    $('#jambong').val(response.data.jambong)
                                    $('#kodeobjek').val(response.data.kodeobjek)
                                    $('#kontrak').val(response.data.kontrak)
                                    $('#kontrak_hasil').val(response.data.kontrak)
                                    $('#tampilnsr').val(response.data.tampilnsr)
                                    $('#nsr').val(response.data.nsr)
                                    $('#nsr_awal').val(response.data.nsr_awal)
                                    $('#nsr_akhir').val(convertNsr)
                                    $('#pengenal').val(response.data.pengenal)
                                    $('#pengurangan_pengenal').val(response.data.pengurangan_pengenal)
                                    $('#status_pengenal_jalan').val(response.data.status_pengenal_jalan)
                                    $('#pengurangan_pengenal_jalan').val(response.data.pengurangan_pengenal_jalan)
                                    $('#satuan').val(response.data.satuan)
                                    $('#kelasjalan').val(response.data.kelasjalan)
                                    $('#today').val(response.data.today)
                                    $('#masatayang').val(response.data.masatayang)
                                    $('#perda').val(response.data.perda)
                                    $('#faktor_pengurangan').val(response.data.faktor_pengurangan)
                                    $('#nilai_setelah_pengenaan').val(response.data.nilai_setelah_pengenaan)
                                    $('#snk_harian').val(response.data.snk_harian)
                                    $('#nk_standar_wp').val(response.data.nk_standar_wp)
                                    $('#tampil_nsr_awal').val(response.data.tampil_nsr_awal)
                                    $("#hide").show();
                                }
                            },
                            error(error) {
                                console.log(error);
                            }
                            // error: function(response) {
                                //     console.log('get address error');
                                // }
                            });
                        });
                        
                        $("#hide #submit").on('submit', function(e) {
                            e.preventDefault();
                            var a = 'restu';
                            $.ajax({
                                url: "{{ url('reklame/simulasi/restu') }}",
                                type: 'POST',
                                dataType: "JSON",
                                cache: false,
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data:{
                                    "a" : a,
                                },
                                success: function(response) {
                                    
                                },
                                
                                error: function(jqXhr, json, errorThrown) {
                                    
                                }
                            });
                            
                        });
                        
                        /// END
                        
                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                            }
                        });
                        
                        $('#tgldaftar').bootstrapMaterialDatePicker({
                            format: 'YYYY-MM-DD',
                            // startDate: 'dateToday',
                            clearButton: true,
                            weekStart: 1,
                            time: false,
                            minDate : new Date(),
                            lang: 'id-ID'
                        }).bootstrapMaterialDatePicker('setDate', new Date(new Date().getFullYear(), new Date().getMonth(), new Date().getDate()));;
                        
                        $('#awalpasang').bootstrapMaterialDatePicker({
                            format: 'YYYY-MM-DD',
                            clearButton: true,
                            weekStart: 1,
                            time: false,
                            lang: 'id-ID'
                        });
                        $('#akhirpasang').bootstrapMaterialDatePicker({
                            format: 'YYYY-MM-DD',
                            clearButton: true,
                            weekStart: 1,
                            time: false,
                            lang: 'id-ID'
                        });
                        
                        $('.awalpasang').bootstrapMaterialDatePicker({
                            format: 'YYYY-MM-DD',
                            clearButton: true,
                            weekStart: 1,
                            time: false,
                            maxDate: moment().add(1, 'months').format("YYYY-MM-DD")
                        }).on('change', function(e, date){
                            // console.log(date);
                            // console.log('here')
                            // console.log(moment(date, 'YYYY-MM-DD'));
                            // console.log(moment(date, 'YYYY-MM-DD').add(1, 'Y').subtract(1, 'days'));
                            $('.akhirpasang').val('');
                            $('.akhirpasang').bootstrapMaterialDatePicker('setMinDate', date);
                            $('.akhirpasang').prop("disabled", false).bootstrapMaterialDatePicker('setMaxDate', moment(date, 'YYYY-MM-DD').add(1, 'Y').subtract(1, 'days'));
                            // $( '#tgldaftar' ).bootstrapMaterialDatePicker({dateFormat: 'YYYY-MM-DD', minDate : new Date()});
                            // $("#akhirpasang"); 
                        });
                        
                        
                        
                        
                        async function get_kecamatan() {
                            var kd_dati2 = $('#kabkotpemasangan').val();
                            await $.ajax({
                                type: "POST",
                                data: {
                                    kd_dati2: kd_dati2,
                                    _token: '{{ csrf_token() }}',
                                },
                                url: "{{ url('get_mst_kecamatan') }}",
                                success: function(data) {
                                    //alert("masuk disini");
                                    //alert(data);
                                    $('#kecamatanpemasangan').html(data);
                                    $('#kecamatanpemasangan').selectpicker('refresh');
                                    //alert(data);
                                    get_kelurahan();
                                },
                                error: function(data) {
                                    console.log(data);
                                }
                            });
                        }
                        
                        async function get_kelurahan() {
                            var kd_dati2 = $('#kabkotpemasangan').val();
                            var kd_kecamatan = $('#kecamatanpemasangan').val();
                            var kd_kelurahan = $('#kelurahanpemasangan').val();
                            
                            await $.ajax({
                                type: "POST",
                                data: {
                                    kd_dati2: kd_dati2,
                                    kd_kecamatan: kd_kecamatan,
                                    _token: '{{ csrf_token() }}',
                                },
                                url: "{{ url('get_mst_kelurahan') }}",
                                success: function(data) {
                                    $('#kelurahanpemasangan').html(data);
                                    
                                    $('#kelurahanpemasangan').selectpicker('refresh');
                                    
                                    get_kelas_jalan();
                                },
                                error: function(data) {
                                    console.log(data);
                                }
                            });
                        }
                        
                        async function get_kelas_jalan() {
                            var kd_dati2 = $('#kabkotpemasangan').val();
                            var kd_kecamatan = $('#kecamatanpemasangan').val();
                            var jenis_reklame = $("input[name='kdjenis']:checked").val();
                            
                            await $.ajax({
                                type: "GET",
                                data: {
                                    kd_dati2: kd_dati2,
                                    kd_kecamatan: kd_kecamatan,
                                    jenis_reklame: jenis_reklame,
                                    _token: '{{ csrf_token() }}',
                                },
                                url: "{{ url('wp/reklame/getAlamatPemasangan/') }}",
                                success: function(data) {
                                    $('#alamatpemasangan').html(data);
                                    $('#alamatpemasangan').selectpicker('refresh');
                                    // console.log(data);
                                },
                                error: function(data) {
                                    console.log(data);
                                }
                            });
                        }
                        
                        function getLongLat(val) {
                            val = val.toUpperCase();
                            var alamats = val.replace(/JL./g, 'JALAN');
                            $('#alamat-titik-pasang-load').show();
                            $.ajax({
                                url: "https://nominatim.openstreetmap.org/search.php?q=" + alamats +
                                '&polygon_geojson=1&format=jsonv2',
                                type: 'GET',
                                dataType: 'json',
                                success: function(data) {
                                    $('#alamat-titik-pasang-load').hide();
                                    if (data.length > 0) {
                                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                            maxZoom: 23,
                                            attribution: '© OpenStreetMap'
                                        }).addTo(map);
                                        map.removeLayer(marker);
                                        map.panTo([data[0].lat, data[0].lon]);
                                        marker = L.marker([data[0].lat, data[0].lon]).addTo(map);
                                        marker.bindPopup('<b>Titik Pasang</b>').openPopup();
                                        map.on('click', function(e) {
                                            $('#longitude').val(e.latlng.lng);
                                            $('#latitude').val(e.latlng.lat);
                                            marker.setLatLng(e.latlng);
                                        });
                                        $('#longitude').val(data[0].lon);
                                        $('#latitude').val(data[0].lat);
                                        
                                    } else {
                                        swal("Perhatian",
                                        "Alamat yang anda masukkan tidak ditemukan !",
                                        "error");
                                    }
                                },
                                error: function(data) {
                                    $('#alamat-titik-pasang-load').hide();
                                    console.log('get address error');
                                    $('#' + type + pemilik + '-load').hide();
                                }
                            });
                        }
                        
                        function checkByLonLat() {
                            var lon = $('#longitude').val();
                            var lat = $('#latitude').val();
                            if ((!lon) || (!lat)) {
                                swal("Perhatian",
                                "Nilai " + (!lon ? 'longitude' : 'latitude') + " belum di masukkan !",
                                "error");
                            } else {
                                map.removeLayer(marker);
                                map.panTo([lat, lon]);
                                marker = L.marker([lat, lon]).addTo(map);
                                marker.bindPopup('<b>Titik Pasang</b>').openPopup();
                            }
                        }
                        
                        map = L.map('map').setView(["-6.1780197908383965", "106.81855556190779"], 17);
                        L.tileLayer(
                        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            maxZoom: 23,
                            attribution: '© OpenStreetMap'
                        }).addTo(map);
                        marker = L.marker(["-6.1780197908383965", "106.81855556190779"]).addTo(map);
                        marker.bindPopup('<b>Titik Pasang</b>').openPopup();
                        map.on('click', function(e) {
                            $('#longitude').val(e.latlng.lng);
                            $('#latitude').val(e.latlng.lat);
                            marker.setLatLng(e.latlng);
                        });
                        
                        $('#alamatpemasangan').change(function() {
                            var alamat = $("#alamatpemasangan option:selected").text();
                            var kabkota = $("#kabkotpemasangan option:selected").text();
                            var jenis_reklame = $("input[name='kdjenis']:checked").val();
                            
                            
                            var alamats = alamat.replace(/JL./g, 'JALAN');
                            // alert($.trim(kabkota))
                            $.ajax({
                                url: "https://nominatim.openstreetmap.org/search.php?q=" + alamats + ',' + $
                                .trim(kabkota) + '&polygon_geojson=1&format=jsonv2',
                                type: 'GET',
                                dataType: 'json',
                                success: function(data) {
                                    if (data.length > 0) {
                                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                            maxZoom: 23,
                                            attribution: '© OpenStreetMap'
                                        }).addTo(map);
                                        marker = L.marker([data[0].lat, data[0].lon]).addTo(map);
                                        marker.bindPopup('<b>Titik Pasang</b>').openPopup();
                                        map.on('click', function(e) {
                                            $('#longitude').val(e.latlng.lng);
                                            $('#latitude').val(e.latlng.lat);
                                            marker.setLatLng(e.latlng);
                                            
                                        });
                                        map.panTo([data[0].lat, data[0].lon]);
                                        map.setView([data[0].lat, data[0].lon], 17);
                                        $('#longitude').val(data[0].lon);
                                        $('#latitude').val(data[0].lat);
                                    }
                                },
                                error: function(data) {
                                    console.log('get address error');
                                }
                            });
                            //alert(this.value)
                            $('#kdjalan').val(this.value);
                        });
                        
                        function checkJenis(jenisreklame) {
                            // 0600
                            var jenisreklame = JSON.parse(jenisreklame);
                            $('#kdobjek').val(jenisreklame.kodeobjek)
                            $('#kdjenis2').val(jenisreklame.kode)
                            // console.log(jenisreklame.kode)
                            
                            if ($.inArray(jenisreklame.kode, ['0900', '0107', '1000']) >= 0) {
                                //console.log('show');
                                $("#formmasadetik").show();
                                $("#masadetik").prop("required", true);
                            } else {
                                $('#masadetik').val('0');
                                //console.log('hide');
                                $("#formmasadetik").hide();
                                $("#masadetik").prop("required", false);
                            }
                            
                            // alert(jenisreklame)
                            
                        }
                        
                        function validasiTanggalPemasangan() {
                            var awalpasang = moment($("#awalpasang").val());
                            var akhirpasang = moment($("#akhirpasang").val());
                            var batasakhirpasang = moment($("#awalpasang").val()).add(1, 'Y').subtract(1, 'days');
                            
                            var difdate = akhirpasang.diff(awalpasang, 'days');
                            
                            
                            if ($('#akhirpasang').val() && (akhirpasang > batasakhirpasang)) {
                                
                                swal("Perhatian", "Maksimal Perpanjangan adalah 1 Tahun", "error");
                                $('#akhirpasang').val('');
                                $('#masapajak').val('');
                            } else {
                                
                                $('#masapajak').val(difdate + 1);
                            }
                            
                        }
                        
                        $(document).ready(function() {
                            
                            $('#kabkotpemasangan').on('change', function() {
                                var txt = $(this).find("option:selected").text();
                                $('#kota').val(txt);
                            });
                        });
                        
                        $(document).ready(function() {
                            $('#kecamatanpemasangan').on('change', function() {
                                var txt = $(this).find("option:selected").text();
                                $('#kecamatan').val(txt);
                            });
                        });
                        
                        $(document).ready(function() {
                            $('#kecamatanpemasangan').on('change', function() {
                                var txt = $(this).find("option:selected").val();
                                $('#kode_kecamatan').val(txt);
                            });
                        });
                        
                        $(document).ready(function() {
                            
                            $('#kabkotpemasangan').on('change', function() {
                                var txt = $(this).find("option:selected").val();
                                $('#kode_dati2').val(txt);
                            });
                        });
                        
                        $(document).ready(function() {
                            $('#kelurahanpemasangan').on('change', function() {
                                var txt = $(this).find("option:selected").text();
                                $('#kelurahan').val(txt);
                            });
                        });
                        
                        $(document).ready(function() {
                            $('#alamatpemasangan').on('change', function() {
                                var txt = $(this).find("option:selected").text();
                                $('#alamatjalan').val(txt);
                            });
                        });
                        
                        $(document).ready(function() {
                            $("input:radio[name=is_radios]").click(function(){
                                var isimateria = $("input[name='is_radios']:checked").val();
                                $('#isimateri').val(isimateria);
                            });	
                            
                        });
                        
                        $(document).ready(function() {
                            $('[name="tinggi"]').keyup(function(){
                                if(parseInt($(this).val()) > 999999999){
                                    $('#div1').html('value cannot be greater then 999999999');
                                    $(this).val('');
                                }
                                else if(parseInt($(this).val()) < 0)
                                {
                                    // alert('Tidak dapat input dibawah 0')
                                    swal("Tidak dapat input dibawah 0");
                                    // $('#div1').html('Tidak dapat input dibawah 0');
                                    $(this).val('');
                                }
                                else
                                {$('#div1').html('');}
                            });
                        });
                        
                        function simpanYa(){
                            
                            var tgldaftar = $("#tgldaftar").val();    
                            var awalpasang = $("#awalpasang").val();
                            var akhirpasang = $("#akhirpasang").val();
                            var tinggi = $("#tinggi").val();
                            var pengenal_kirim = $("#pengenal_kirim").val();
                            var luas = $("#luas").val();
                            var letak = $("#letak").val();
                            var perhitungan = $("#perhitungan").val();
                            var kontrak = $("#kontrak").val();
                            var kdjenis = $("#kdjenis2").val();
                            var kdobjek = $("#kdobjek").val();
                            var kdjalan = $("#kdjalan").val();
                            var pengenal = $("#pengenal").val();
                            var jmlpasang = $("#jmlpasang").val();
                            var masadetik = $("#masadetik").val();
                            var tempatpasang = $("#tempatpasang").val();
                            var tampil_nsr_awal = $("#tampil_nsr_awal").val();
                            var persen_pengenaan = $("#persen_pengenaan").val();
                            var keterangan = $("#keterangan").val();
                            var pajakrokok = $("#pajakrokok").val();
                            var dpp = $("#dpp").val();
                            var pajakketinggian = $("#pajakketinggian").val();
                            var pokokpajak = $("#pokokpajak").val();
                            var pajakLED100m = $("#pajakLED100m").val();
                            var denda = $("#denda").val();
                            var totalpokokpajak_sebelum_pengenaan = $("#totalpokokpajak_sebelum_pengenaan").val();
                            var grand_totalpokokpajak = $("#grand_totalpokokpajak").val();
                            var totalpokokpajak = $("#totalpokokpajak").val();
                            var jambong = $("#jambong").val();
                            var kodeobjek = $("#kodeobjek").val();
                            var kontrak_hasil = $("#kontrak").val();
                            var tampilnsr = $("#tampilnsr").val();
                            var nsr = $("#nsr").val();
                            var nsr_awal = $("#nsr_awal").val();
                            var nsr_akhir = $("#nsr_akhir").val();
                            var pengenal = $("#pengenal").val();
                            var pengurangan_pengenal = $("#pengurangan_pengenal").val();
                            var status_pengenal_jalan = $("#status_pengenal_jalan").val();
                            var pengurangan_pengenal_jalan = $("#pengurangan_pengenal_jalan").val();
                            var satuan = $("#satuan").val();
                            var kelasjalan = $("#kelasjalan").val();
                            var today = $("#today").val();
                            var masatayang = $("#masatayang").val();
                            var perda = $("#perda").val();
                            var faktor_pengurangan = $("#faktor_pengurangan").val();
                            var nilai_setelah_pengenaan = $("#nilai_setelah_pengenaan").val();
                            var snk_harian = $("#snk_harian").val();
                            var nk_standar_wp = $("#nk_standar_wp").val();
                            var is_rokok = $("#is_rokok").val();
                            var is_alkohol = $("#is_alkohol").val();
                            var pemda = $("#pemda").val();
                            var masapajak = $("#masapajak").val();
                            var kabkotpemasangan = $("#kabkotpemasangan").val();
                            var kecamatanpemasangan = $("#kecamatanpemasangan").val();
                            var kelurahanpemasangan = $("#kelurahanpemasangan").val();
                            var alamatpemasangan = $("#alamatpemasangan").val();
                            var nokavpasang = $("#nokavpasang").val();
                            var keterangan_objek = $("#keterangan_objek").val();
                            var alamat_titik_pasang = $("#alamat_titik_pasang").val();
                            var longitude = $("#longitude").val();
                            var latitude = $("#latitude").val();
                            var idbiro = $("#idbiro").val();
                            var jenisPenyelenggara = $("#jenisPenyelenggara").val();
                            var kota = $("#kota").val();
                            var kecamatan = $("#kecamatan").val();
                            var kelurahan = $("#kelurahan").val();
                            var alamatjalan = $("#alamatjalan").val();
                            var panjang1 = $("#panjang1").val();
                            var lebar1 = $("#lebar1").val();
                            var lebar1_lama = $("#lebar1_lama").val();
                            var panjang2 = $("#panjang2").val();
                            var panjang2_lama = $("#panjang2_lama").val();
                            var lebar2 = $("#lebar2").val();
                            var lebar2_lama = $("#lebar2_lama").val();
                            var panjang3 = $("#panjang3").val();
                            var panjang3_lama = $("#panjang3_lama").val();
                            var lebar3 = $("#lebar3").val();
                            var lebar3_lama = $("#lebar3_lama").val();
                            var panjang4 = $("#panjang4").val();
                            var panjang4_lama = $("#panjang4_lama").val();
                            var lebar4 = $("#lebar4").val();
                            var luasreklame_lama = $("#luasreklame_lama").val();
                            var perhitungan_hasil = $("#perhitungan_hasil").val();
                            var kode_kecamatan = $("#kode_kecamatan").val();
                            var kode_dati2 = $("#kode_dati2").val();
                            var isimateri = $("#isimateri").val();
                            // var data = 'a=2';
                            
                            details = {      
                                tgldaftar: tgldaftar,
                                awalpasang: awalpasang,
                                akhirpasang: akhirpasang,
                                masapajak: masapajak,
                                tempatpasang: tempatpasang,
                                idbiro: idbiro,
                                jenisPenyelenggara: jenisPenyelenggara,
                                kabkotpemasangan: kabkotpemasangan,
                                kecamatanpemasangan: kecamatanpemasangan,
                                kelurahanpemasangan: kelurahanpemasangan,
                                alamatpemasangan: alamatpemasangan,
                                nokavpasang: nokavpasang,
                                keterangan_objek: keterangan_objek,
                                alamat_titik_pasang: alamat_titik_pasang,
                                longitude: longitude,
                                latitude: latitude,
                                tinggi: tinggi,
                                luas: luas,
                                letak: letak,
                                pengenal_kirim: pengenal_kirim,
                                perhitungan: perhitungan,
                                kontrak: kontrak,
                                kdjenis: kdjenis,
                                kdobjek: kdobjek,
                                kdjalan: kdjalan,
                                jmlpasang: jmlpasang,
                                masadetik: masadetik,
                                pemda: pemda,
                                is_rokok: is_rokok,
                                is_alkohol: is_alkohol,                                 
                                tampil_nsr_awal: tampil_nsr_awal,
                                persen_pengenaan: persen_pengenaan,
                                keterangan: keterangan,
                                pajakrokok: pajakrokok,
                                dpp: dpp,
                                pajakketinggian: pajakketinggian,
                                pokokpajak: pokokpajak,
                                pajakLED100m: pajakLED100m,
                                denda: denda,
                                totalpokokpajak_sebelum_pengenaan: totalpokokpajak_sebelum_pengenaan,
                                grand_totalpokokpajak: grand_totalpokokpajak,
                                totalpokokpajak: totalpokokpajak,
                                jambong: jambong,
                                nsr: nsr,
                                nsr_awal: nsr_awal,
                                nsr_akhir: nsr_akhir,
                                kodeobjek: kodeobjek,
                                tampilnsr: tampilnsr,
                                pengenal: pengenal,
                                status_pengenal_jalan: status_pengenal_jalan,
                                pengurangan_pengenal: pengurangan_pengenal,
                                pengurangan_pengenal_jalan: pengurangan_pengenal_jalan,
                                satuan: satuan,
                                kelasjalan: kelasjalan,
                                today: today,
                                masatayang: masatayang,
                                perda: perda,
                                faktor_pengurangan: faktor_pengurangan,
                                nilai_setelah_pengenaan: nilai_setelah_pengenaan,
                                snk_harian: snk_harian,
                                nk_standar_wp: nk_standar_wp,
                                kota: kota,
                                kecamatan: kecamatan,
                                kelurahan: kelurahan,
                                alamatjalan: alamatjalan,
                                panjang1: panjang1,
                                lebar1:lebar1,
                                lebar1_lama:lebar1_lama,
                                panjang2:panjang2,
                                panjang2_lama:panjang2_lama,
                                lebar2:lebar2,
                                lebar2_lama:lebar2_lama,
                                panjang3:panjang3,
                                panjang3_lama:panjang3_lama,
                                lebar3:lebar3,
                                lebar3_lama:lebar3_lama,
                                panjang4:panjang4,
                                panjang4_lama:panjang4_lama,
                                lebar4:lebar4,
                                luasreklame_lama:luasreklame_lama,
                                perhitungan_hasil:perhitungan_hasil,
                                kode_kecamatan: kode_kecamatan,
                                kode_dati2: kode_dati2,
                                isimateri: isimateri                
                            }
                            //  console.log(details)
                            // var data = 'id='+ id  & 'name='+ name;
                            $.ajax({
                                url: "{{ route('ibnu') }}",
                                method: "POST",
                                dataType: "JSON",
                                cache: false,
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: details,
                                success: function(response) {
                                    swal({
                                        title: "SUKSES",
                                        text: response.message,
                                        type: "success",
                                        confirmButtonColor: "#DD6B55",
                                        confirmButtonText: "OKE",
                                        closeOnConfirm: false
                                    }, function () {
                                        var url = "{{ url('wp/reklame') }}";
                                        location.href = url;
                                    });
                                    
                                    
                                }
                            });
                            
                        }
                        
                    </script>
                    
                    
                    @endpush
                    