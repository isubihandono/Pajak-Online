@extends('layouts.homebsbppat')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">SURAT SETORAN PAJAK DAERAH (SSPD) - BPHTB</h1>
    </div>
</div>
@endsection

@section('content')
<!-- Basic Examples -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                <h4 class="text-center">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</h4>
                <hr>
                <form action="{{url('ppat/objekpajak/bphtb/create_new')}}" enctype="multipart/form-data" method="post" id="addbphtb">
                    @csrf

                <!-- SUBJEK PAJAK -->
                    <div>
                        <div class="row">
                            <label class="col-md-12 control-label">
                                <h3>Subjek Pajak</h3>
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
                                            <input type="text" maxlength="16" class="form-control" name="nikwp" id="nikwp" onKeyPress="return isNumberKey(event);" id="nikwp" placeholder="Nomor Induk Kependudukan (NIK) Wajib Pajak" >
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
                    <div>
                        <div class="row">
                            <label class="col-md-12 control-label">
                                <h3>Objek Pajak</h3>
                            </label>
                        </div>

                        <label class="form-label nopinput">Nomor Objek Pajak (NOP) PBB</label>
                        <div class="row clearfix">
                            <div>
                                <div class="col-sm-3">
                                    <div class="form-group">checkDataWP
                                        <div class="form-line">
                                        <input type="text" class="form-control text-center" name="nop_objek" id="nop_objek" onKeyPress="return isNumberKey(event);" id="nop_objek" placeholder="Nomor Objek Pajak (NOP) PBB" readonly>
                                        </div>
                                        <img src="{{asset('images/loads.gif')}}" id="loadwp-nop" style="display: none;">
                                        <label id="nop_objek-error" class="error" for="nop_objek" style="display: none;"></label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h5>Letak tanah dan atau bangunan :</h5>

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

                        <div class="row">

                            <div class="col-md-4">
                                <label class="form-label">Kabupaten/Kota <span class="col-red">*</span></label>
                            </div>

                            <div class="col-md-4">
                                <input type="text" class="form-control" id="kabupaten" name="kabupaten" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Kecamatan <span class="col-red">*</span></label>
                            </div>

                            <div class="col-md-4">
                                <input type="text" class="form-control" id="kecamatan" name="kecamatan" required>
                                <input type="hidden" id="kdkecamatanop" name="kdkecamatanop">
                                <input type="hidden" id="kddati2op" name="kddati2op">
                                <input type="hidden" id="kdkelurahanop" name="kdkelurahanop">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                            <label class="form-label">Kelurahan <span class="col-red">*</span></label>
                            </div>

                            <div class="col-md-4">
                                <input type="text" class="form-control" id="kelurahan" name="kelurahan" required>
                            </div>
                        </div>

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
                 <hr>

                <!-- Perhitungan BPHTB Terhutang -->
                    <div>
                        <div class="row">
                            <label class="col-md-12 control-label">
                                <h3>Perhitungan BPHTB Terhutang</h3>
                            </label>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label jenis">Jenis Objek <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group" data-tip="This is the text of the tooltip2">
                                    <select class="custom-select" id="jenis_obj" name="jenis_obj" onchange="status_bphtb()" required>
                                        <option value="0">Choose...</option>
                                        <option value="1" >Objek Pajak</option>
                                        <option value="2" >Non Objek Pajak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn btn-primary" data-toggle="tooltip" data-placement="right" title="Non Objek Adalah Objek Pajak yang tidak dikenakan BPHTB berdasarkan Pasal 3 Ayat 4 Perda 18/2010">
                                    ?
                                </button>
                            </div>
                        </div>

                        <div id=jnshak class="row" style="display:none">
                            <div class="col-md-4">
                                <label class="form-label jenis_hak">Jenis perolehan hak atas tanah dan atau bangunan <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <select class="custom-select jenis_hak_tanah" name="jenis_hak_tanah" onchange="jml_npoptkp()"required>
                                        <option value="0" selected>Choose...</option>

                                        @foreach ($ref_jenis as $data)
                                        <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div id=jnshak-non class="row" style="display:none">
                            <div class="col-md-4">
                                <label class="form-label jenis_hak">Jenis perolehan hak atas tanah dan atau bangunan <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <select class="custom-select jenis_hak_tanah" name="jenis_hak_tanah_non" onchange="jml_npoptkp()"required>
                                        <option value="0" selected>Choose...</option>

                                        @foreach ($ref_jenis_non as $datas)
                                        <option value="{{ $datas->id_param }} {{ $datas->nom }}"> {{ $datas->nm_lookup }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label jenis_njop">Jenis NJOP <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group">
                                    <select class="custom-select" id="jenis_njop" name="jenis_njop" onchange='jenis_njopp(this)' required>
                                        <option value="0">Choose...</option>
                                        <option value="11012001" >SPPT Tahun Berjalan</option>
                                        <option value="11012002" >SK NJOP</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <button type="button" class="btn btn-primary" data-toggle="tooltip" data-placement="right" title="Jika SPPT PBB belum terbit maka pilih SK NJOP">
                                    ?
                                </button>
                            </div>
                        </div>

                        <div class="sk_njop">
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label no_sk_njop">Nomor SK NJOP <span class="col-red">*</span></label>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="no_sk_njop" id="no_sk_njop">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label tahun_njop">Tahun NJOP <span class="col-red">*</span></label>
                                </div>
                                <div class="col-md-2">
                                    <select id="tahun_njop" name="tahun_njop" class="form-control ">
                                        {{ $last= date('Y')-30 }}
                                        {{ $now = date('Y') }}

                                        @for ($i = $now; $i >= $last; $i--)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label jenis_transaksi">Harga transaksi / Nilai pasar <small>( Diisi luas tanah dan atau bangunan yang haknya diperoleh ): </small><span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="jenis_transaksi" id="jenis_transaksi"  readonly>
                            </div>
                            <div class="col-md-4">
                                <table>
                                    <tr>
                                        <td>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    Rp.
                                                </span>
                                                <div class="form-line">
                                                    <input type="text" class="form-control formattedNumberField" name="nilai_jenis_transaksi" value="0,00" id="nilai_jenis_transaksi" required>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <label class="form-label">Dalam hal harga transaksi tidak diketahui/tidak jelas/lebih rendah dari NJOP, maka:</label>
                            </div>
                        </div>

                        <table class="table table-bordered table-hover">
                            <tr class="text-center">
                                <th width="25%" rowspan="2">Uraian</th>
                                <th width="25%">Luas</th>
                                <th width="25%">NJOP PBB / m<sup>2</sup></th>
                                <th width="25%" rowspan="2">Luas X NJOP PBB / m<sup>2</sup></th>
                            </tr>
                            <tr class="text-center">
                                <td>(Diisi luas tanah dan atau bangunan yang haknya diperoleh)</td>
                                <td>(Diisi berdasarkan SPPT PBB tahun terjadinya perolehan hak / Tahun)</td>
                            </tr>
                            <tr>
                                <td>Tanah (Bumi) <span class="col-red">*</span></td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="luastanah" id="luastanah" onkeyup="hitung_tanah()" value="0,00" placeholder="Luas Tanah" >
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <span class="input-group-addon">
                                            Rp.
                                        </span>
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="njoptanah" id="njoptanah" onkeyup="hitung_tanah()" value="{{number_format($objekpajak->njop_bumi, 2, ',', '.')}}" placeholder="NJOP Tanah" >
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <span class="input-group-addon">
                                            Rp.
                                        </span>
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="luasnjoptanah" id="luasnjoptanah" value="0,00" readonly>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Bangunan <span class="col-red">*</span></td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="luasbangunan" id="luasbangunan" onkeyup="hitung_bangunan()" value="0,00" placeholder="Luas Bangunan" >
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <span class="input-group-addon">
                                            Rp.
                                        </span>
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="njopbangunan" id="njopbangunan" value="{{number_format($objekpajak->njop_bng, 2, ',', '.')}}" onkeyup="hitung_bangunan()" placeholder="NJOP Bangunan" >
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <span class="input-group-addon">
                                            Rp.
                                        </span>
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="luasnjopbangunan" id="luasnjopbangunan" readonly>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Tanah ( bumi ) Bersama <span class="col-red">*</span></td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="luas_tanah_bersama" id="luas_tanah_bersama" value="0,00" onkeyup="hitung_tanah_bersama()" placeholder="Luas Tanah Bersama" >
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <span class="input-group-addon">
                                            Rp.
                                        </span>
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="njop_tanah_bersama" id="njop_tanah_bersama" value="{{number_format($objekpajak->njop_bumi_bersama, 2, ',', '.')}}" onkeyup="hitung_tanah_bersama()" placeholder="NJOP Bangunan" >
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <span class="input-group-addon">
                                            Rp.
                                        </span>
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="luas_njop_tanah_bersama" id="luas_njop_tanah_bersama" readonly>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Bangunan Bersama <span class="col-red">*</span></td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="luas_bangunan_bersama" id="luas_bangunan_bersama" value="0,00" onkeyup="hitung_bangunan_bersama()" placeholder="Luas Bangunan Bersama" >
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <span class="input-group-addon">
                                            Rp.
                                        </span>
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="njop_bangunan_bersama" id="njop_bangunan_bersama" value="{{number_format($objekpajak->njop_bng_bersama, 2, ',', '.')}}" onkeyup="hitung_bangunan_bersama()" placeholder="NJOP Bangunan Bersama" >
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <span class="input-group-addon">
                                            Rp.
                                        </span>
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="luas_njop_bangunan_bersama" id="luas_njop_bangunan_bersama" readonly>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-right">NJOP Total <span class="col-red">*</span></th>
                                <td>
                                    <div class="input-group m-b-0">
                                        <span class="input-group-addon">
                                            Rp.
                                        </span>
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="njoptotal" id="njoptotal" value="0,00" readonly>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </table>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label jenis_transaksi">Jenis Transaksi Lelang atau bukan</label>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group">
                                <input type="text" class="form-control" name="jenis_transaksi_lelang" id="jenis_transaksi_lelang" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                 <hr>

                <!-- Penghitungan BPHTB ( Hanya diisi berdasarkan penghitungan Wajib Pajak ) -->
                    <div>
                        <div class="row">
                            <label class="col-md-12 control-label">
                                <h3>Penghitungan BPHTB ( Hanya diisi berdasarkan penghitungan Wajib Pajak )</h3>
                            </label>
                        </div>
                        <table class="table table-bordered table-hover">
                            <tr>
                                <td>
                                    DPP <span class="col-red">*</span>
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp.
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField" name="dpp_bphtb" id="dpp_bphtb" value="0,00" readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <input type="checkbox" name="aphb-checkbox" id="aphb-checkbox" onchange="toggleAPHB()">
                                    <label for="aphb-checkbox">APHB (APW) Akta pembagian hak bersama atau akta pembagian waris</label>
                                </td>
                            </tr>
                            <tr id="aphb-row" style="display: none;">
                                <td>
                                    jenis APHB
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <select width="250px" class="custom-select" id="jenis_aphb" name="jenis_aphb" onchange="hitungAPHB()">
                                        <option value="0" width="250px">Choose...</option>
                                        <option value="11001001" >Perhitungan Diawal</option>
                                        <option value="11001002" >Perhitungan Diakhir</option>
                                    </select>
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    Nilai APHB (ex. 1/5)
                                    &nbsp;&nbsp;
                                    <input type="text" class="text" id="nilai_aphb" onkeyup="hitung_aphb_awal()" name="nilai_aphb">
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                                    Nilai APHB Awal
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp.
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField" name="nilai_aphb_awal" id="nilai_aphb_awal"  readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                Nilai Perolehan Objek Pajak ( NPOP ) (memperhatikan nilai pada huruf C angka 1 atau huruf C angka 2 butir g) <span class="col-red">*</span>
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp.
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField" name="npop_bphtb" id="npop_bphtb"  readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                Nilai Perolehan Objek Pajak Tidak Kena Pajak ( NPOPTKP ) <span class="col-red">*</span>
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp.
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField" name="npoptkp_bphtb" onkeyup = "hitung_npopkp()" id="npoptkp_bphtb"  >
                                            </div>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                Nilai Perolehan Objek Pajak Kena Pajak ( NPOPKP ) <span class="col-red">*</span>
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp.
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField" name="npopkp_bphtb" id="npopkp_bphtb"  readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                Tarif <span class="col-red">*</span>
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField" name="tarif_bphtb" id="tarif_bphtb" onkeyup = "hitung_aphb_akhir()" readonly>
                                            </div>
                                            <span class="input-group-addon">
                                                %
                                            </span>
                                    </div>
                                </td>
                            </tr>

                            <tr id='aphb-akhir-row' style="display: none;">
                                <td>
                                Nilai APHB Jika Dihitung akhir <span class="col-red" >*</span>
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp.
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField" name="nilai_aphb_akhir" id="nilai_aphb_akhir"  readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr>


                            <tr>
                                <td>
                                Bea Perolehan Hak atas Tanah dan Bangunan yang terutang <span class="col-red">*</span>
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp.
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField" name="bphtb_terhutang" id="bphtb_terhutang"  readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr>
                            <!-- <tr>
                                <td>
                                    <input type="checkbox" id="pengenaan-checkbox" name="pengenaan-checkbox" onchange="togglePengenaan()">
                                    <label for="pengenaan-checkbox">Pengenaan</label>
                                </td>
                            </tr> -->
                            <!-- <tr id="pengenaan-row" style="display: none;">
                                <td>
                                Pengenaan 50% karena waris / hibah wasiat / pemberian hak pengelolaan
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <select width="250px" class="custom-select" id="select_pengenaan" name="select_pengenaan" onchange="hitung_pengenaan()">
                                        <option value="0,00" width="250px">Choose...</option>
                                        <option value="50,00" >Waris</option>
                                        <option value="50,00" >Hibah Wasiat</option>
                                        <option value="50,00" >pemberian Hak Kelola</option>
                                    </select>
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    Persentase
                                    &nbsp;&nbsp;
                                    <input type="text" class="text" id="persentase_pengenaan" name="persentase_pengenaan" value="0,00"> &nbsp; %
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                                    Nilai Pengenaan
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp.
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField" name="pengenaan_bphtb" id="pengenaan_bphtb"  readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr> -->

                            <tr>
                                <td>
                                Bea Perolehan Hak atas Tanah dan Bangunan yang sudah dibayar sebelumnya <span class="col-red">*</span>
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp.
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField" name="bphtb_sudah_dibayar" id="bphtb_sudah_dibayar"  readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr>

                            <tr id="row_pembebasan" class="row_pembebasan_cl" style="display: none;">
                                <td colspan='2'>
                                    <input type="checkbox" id="bphtb_pembebasan" class="bphtb_pembebasan_cl" name="bphtb_pembebasan" onchange="toggleAjukan()">
                                    <label for="bphtb_pembebasan">Ajukan Pengenaan 0% (Nol Persen) BPHTB untuk NPOP di bawah 2M  (Pergub 126/2017)</label>
                                </td>
                            </tr>
                            <tr id="pemotongan-row">
                                <td colspan="2">
                                    <input type="radio" id="tanpa-pemotongan-radio" name="pemotongan-radio-group" onchange="togglePemotongan()" checked>
                                    <label for="tanpa-pemotongan-radio">Tanpa Pemotongan</label>
                                    <!-- <input type="radio" id="pengenaan-radio" name="pemotongan-radio-group" onchange="togglePemotongan()" value="pengenaan">
                                    <label for="pengenaan-radio">Pengenaan</label> -->
                                    <input type="radio" id="pengurangan-radio" name="pemotongan-radio-group" onchange="togglePemotongan()" value="pengurangan">
                                    <label for="pengurangan-radio">Pengurangan</label>
                                </td>
                            </tr>
                            <tr id="pengenaan-row" style="display: none;">
                                <td>
                                Pengenaan 50% karena waris / hibah wasiat / pemberian hak pengelolaan
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <select width="250px" class="custom-select" id="select_pengenaan" name="select_pengenaan" onchange="hitung_pengenaan()" readonly>
                                        <option value="0,00" width="250px">Choose...</option>
                                        <option value="50,00" >Waris</option>
                                        <option value="50,00" >Hibah Wasiat</option>
                                        <option value="50,00" >pemberian Hak Kelola</option>
                                    </select>
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    Persentase
                                    &nbsp;&nbsp;
                                    <input type="text" class="text" id="persentase_pengenaan" name="persentase_pengenaan" value="0,00" readonly> &nbsp; %
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                                    Nilai Pengenaan
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp.
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField" name="pengenaan_bphtb" id="pengenaan_bphtb"  readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr>
                            <tr id="pengurangan-row" style="display: none;">
                                <td>
                                    <span>Persentase Pengurangan</span>
                                    <input type="text" class="formattedNumberField" name="persentase-pengurangan" id="persentase-pengurangan" oninput="calculatePengurangan()">
                                    <label for="persentase-pengurangan">%</label>
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp.
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField" name="jumlah-pengurangan" id="jumlah-pengurangan"  readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr>

                            <!-- <tr id="pengurangan-row"> -->
                                <!-- <td colspan='2'>
                                    Jenis Pajak
                                    &nbsp;&nbsp; &nbsp;&nbsp;&nbsp;
                                    <select width="2J0px" Pajakcustom-select" id="jenis_setoran" name="jenis_setoran">
                                        <option value="0" width="250px">Choose...</option>
                                        <option value="1" >Pajak Pengurangan</option>
                                        <option value="2" >Pajak Pembebasan</option>
                                        <option value="2" >Pajak Keringanan</option>
                                    </select>
                                </td> -->
                                <!-- <td>
                                    <table>
                                        <tr>
                                            <td>
                                                <input type="checkbox" id="pengurangan-checkbox" name="pengurangan-checkbox" onchange="togglePersentasePenguranganField()">
                                                <label for="pengurangan-checkbox">Pengurangan</label>
                                            </td>
                                            <td>
                                                <input type="text" class="formattedNumberField" name="persentase-pengurangan" id="persentase-pengurangan" oninput="calculatePengurangan()" disabled>
                                                <label for="persentase-pengurangan">%</label>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp.
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField" name="jumlah-pengurangan" id="jumlah-pengurangan"  readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr> -->

                            <!-- <tr>
                                <td>
                                No SK &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <input type="text" class="text" id="no_sk" name="no_sk">
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <button class="btn btn-primary waves-effect" type="button" onclick="cekNomorSk();">CARI</button>

                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                                    Nilai Pengurangan
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp.
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control" id="nilai_pengenaan_sk" name="nilai_pengenaan_sk" value="0" readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr> -->


                            <tr>
                                <td>
                                Bea Perolehan Hak atas Tanah dan Bangunan yang harus dibayar <span class="col-red">*</span>
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp.
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField bphtb_dibayar_cl" name="bphtb_dibayar" id="bphtb_dibayar" readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                Status SSPD <span class="col-red">*</span>
                                </td>
                                <td width="20%">
                                    <input type="text" class="form-control" name="status_sspd" id="status_sspd" readonly>
                                </td>
                            </tr>

                        </table>

                    </div>

                 <hr>

                <!-- Penjual -->
                    <div>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="control-label">
                                    <h3>Penjual</h3>
                                </label>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label jenis_penjual">Jenis Penjual <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-6">
                                    <select class="custom-select" id="jenis_penjual" name="jenis_penjual">
                                        <option value="0">Choose...</option>
                                        @foreach ($ref_jenis_penjual as $data)
                                        <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
                                        @endforeach
                                        <!-- <option value="1" >PERORANGAN</option>
                                        <option value="2" >BADAN</option> -->
                                    </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nik_penjual">NIK Penjual (Isi NPWP untuk Badan)<span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nik_penjual" id="nik_penjual" onKeyPress="return isNumberKey(event);" maxlength=16 required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label npwp_penjual">NPWP Penjual </label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="npwp_penjual" id="npwp_penjual" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nama_penjual">Nama Penjual <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nama_penjual" id="nama_penjual" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label alamat_penjual">Alamat Penjual </label>
                                    </div>
                                    <div class="col-md-8">
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" id="alamat_penjual" name="alamat_penjual"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="control-label">
                                    <h3>PPAT</h3>
                                </label>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nik_ppat">NIK PPAT</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" value="{{ $user->nik }}" name="nik_ppat" id="nik_ppat" readonly>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label npwp_ppat">NPWP PPAT</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" value="{{ $user->npwp }}" name="npwp_ppat" id="npwp_ppat" readonly>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nama_ppat">Nama PPAT</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" value="{{ $user->nama }}" name="nama_ppat" id="nama_ppat" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                 <hr>

                 <!-- Akta & Hak -->
                    <!-- <div>
                        <div class="row">
                            <label class="col-md-12 control-label">
                                <h3>Akta & Hak</h3>
                            </label>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label jenis_akta">Jenis Akta <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                    <select class="form-control" id="jenis_akta" name="jenis_akta" required>
                                    <option value="null" selected>Choose...</option>
                                        @foreach ($ref_akta as $data)
                                        <option value="{{ $data->lookup_id }}" > {{ $data->nm_lookup }}</option>
                                        @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label tanggal_akta">Tanggal Akta <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="date" class="form-control" name="tanggal_akta" id="tanggal_akta" required>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label nomor_akta">Nomor Akta <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nomor_akta" id="nomor_akta" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row">

                                    <div class="col-md-4">
                                        <label class="form-label jenis_hak">Jenis Surat Hak <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                    <select class="form-control" id="jenis_hak" name="jenis_hak" required>
                                    <option value="null" selected>Choose...</option>
                                        @foreach ($ref_hak as $data)
                                        <option value="{{ $data->lookup_id }}" > {{ $data->nm_lookup }}</option>
                                        @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label tanggal_surat_hak">Tanggal Surat Hak <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="date" class="form-control" name="tanggal_surat_hak" id="tanggal_surat_hak" required>
                                    </div>



                                    <div class="col-md-4">
                                        <label class="form-label nomor_surat_hak">Nomor Surat Hak <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nomor_surat_hak" id="nomor_surat_hak" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label tgl_diterima_hak">Tanggal Diterimanya Akta Pemberian Hak </label>
                            </div>
                            <div class="col-md-4">
                                <input type="date" class="form-control" name="tgl_diterima_hak" id="tgl_diterima_hak">
                            </div>
                        </div>
                    </div>
                 <hr> -->

                    <a class="btn btn-lg bg-red waves-effect" href="{{url('ppat/objekpajak/bphtb')}}">KEMBALI</a>
                    <button class="btn btn-lg bg-blue waves-effect pull-right" onclick="deleteLocalStorage();" type="submit">SIMPAN</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- #END# Basic Examples -->

<!-- Form Modal Kode Bayar -->
<div class="modal fade" id="form_kode_bayar" role="dialog">
    <div class="modal-dialog modal-md" role="document" style="padding-top: 15%;">
        <div class="modal-content text-center">
            <div class="modal-body">
                <img src="{{asset('images/warning.png')}}"><br>
                <h3>Perhatian!</h3>
                <p>"Anda ingin membuat kode bayar?"</p>
            </div>
            <div class="modal-footer text-center-imp" style="text-align: center;">
                <a href="{{url('ppat/objekpajak/bphtb')}}" class="btn bg-red col-white btn-link waves-effect">Tidak, nanti saja!</a>
                @if(!empty(Session::get('id_nopd')))
                <a href="{{ url('ppat/pembayaran/bphtb/kodebayarnew/') . '/' . Session::get('id_nopd') }}" class="btn bg-green col-white btn-link waves-effect">Ya, buat kode bayar!</a>
                @endif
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
                            <label class="form-label nik">NIK <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" maxlength="16" id="cek_nik_wp" name="cek_nik_wp" onKeyPress="return isNumberKey(event);" required>
                            <img src="{{asset('images/loads.gif')}}" id="loadnik_wp" style="display: none;">
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label nama_wp">Nama Wajib Pajak <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="nama_wp" name="nama_wp" style="text-transform:uppercase" required>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <button class="btn btn-primary waves-effect" type="button" onclick="checkIdentitasWP('cek_nik_wp');">CARI</button>
                            </div>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label alamat_wp">Alamat <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="alamat_wp" name="alamat_wp" style="text-transform:uppercase" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kelurahan_wp">Kelurahan <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="kelurahan_wp" name="kelurahan_wp" style="text-transform:uppercase" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kecamatan_wp">Kecamatan <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="kecamatan_wp" name="kecamatan_wp" style="text-transform:uppercase" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kabupaten_wp">Kabupaten <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="kabupaten_wp" name="kabupaten_wp" style="text-transform:uppercase" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label rt_wp">RT <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input maxlength="3" type="text" class="form-control" id="rt_wp" name="rt_wp" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label rw_wp">RW <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" maxlength="3" class="form-control" id="rw_wp" name="rw_wp" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label blok_wp">Blok <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="blok_wp" name="blok_wp" style="text-transform:uppercase" maxlength=5 required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kodepos_wp">Kode Pos <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" maxlength="8" class="form-control" id="kodepos_wp" name="kodepos_wp" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label prov_wp">Provinsi <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="prov_wp" name="prov_wp" style="text-transform:uppercase" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label telpwp">No Telepon/Handphone <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" maxlength="15" class="form-control" id="telpwp" name="telpwp" onKeyPress="return isNumberKey(event);" required>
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
                            <label class="form-label tgl_lahir">Tanggal Lahir <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" required>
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
                                    <input type="radio" id="status_perkawinan_wp" name="status_perkawinan_wp" class="custom-control-input">
                                    <label class="custom-control-label" for="status_perkawinan_wp">KAWIN </label>
                                </div>
                                <div class="col-md-4">
                                    <input type="radio" id="status_perkawinan_wp2" name="status_perkawinan_wp" class="custom-control-input">
                                    <label class="custom-control-label" for="status_perkawinan_wp2">TIDAK KAWIN </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kebangsaan_wp">Kebangsaan<span class="col-red">* </span></label>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="radio" id="kebangsaan_wp" name="kebangsaan_wp" class="custom-control-input">
                                    <label class="custom-control-label" for="kebangsaan_wp">INDONESIA</label>
                                </div>
                                <div class="col-md-4">
                                    <input type="radio" id="kebangsaan_wp2" name="kebangsaan_wp" class="custom-control-input">
                                    <label class="custom-control-label" for="kebangsaan_wp2">ASING</label>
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
                            <label class="form-label npwp_wp">NPWP <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="npwp_wp" name="npwp_wp" onKeyPress="return isNumberKey(event);" maxlength=16 required>
                        </div>
                    </div>
                    <br>

                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
                <button type="button" class="btn bg-blue col-white btn-link waves-effect" onclick="getLocalDataWP();" data-dismiss="modal">SIMPAN</button>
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
                <h4 class="modal-title text-center">Pendaftaran Wajib Pajak Badan </h4>
                <br>
                <form action="">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Jenis Pendaftaran <span class="col-red">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control" id="jenis_pendaftaran_badan">
                                <option value="0" selected>Choose...</option>
                                @foreach ($ref_jns_daftar as $data)
                                    <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
                                @endforeach
                                <!-- <option value="1">PERMOHONAN WAJIB PAJAK</option>
                                <option value="2">JABATAN </option> -->
                            </select>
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
                                    <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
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
                                    <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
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
                                    <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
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
                                    <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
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
                            <label class="form-label nama_wp_badan">Propinsi <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control show-tick" id="provinsi" name="provinsi" requiredd>
                                <option value="31">DKI JAKARTA</option>
                            </select>
                        </div>


                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kota_wp_badan">Kota / Kabupaten <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control" name="kota_wp_badan" id="kota_wp_badan" onchange="get_kecamatan();">
                                <option value="0">--Pilih Kabupaten/Kota--</option>
                                @foreach(list_kota() as $kd_dati2 => $nm_dati2)
                                    <option required="true" value="{{$kd_dati2}}" {{ ( $kd_dati2 == $selectedID) ? : '' }} >{{$nm_dati2}}</option>
                                @endforeach
                                <!-- <option value="0">--Pilih Kabupaten/Kota--</option>
                                <option value="01">KAB. KEPULAUAN SERIBU</option>
                                <option value="71">KOTA JAKARTA SELATAN</option>
                                <option value="72">KOTA JAKARTA TIMUR</option>
                                <option value="73">KOTA JAKARTA PUSAT</option>
                                <option value="74">KOTA JAKARTA BARAT</option>
                                <option value="75">KOTA JAKARTA UTARA</option> -->
                            </select>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kecamatan_wp_badan">Kecamatan <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <select required class="form-control show-tick" id="kecamatan_wp_badan" name="kecamatan_wp_badan" onchange="get_kelurahan();" >
                                <option  require="true"  value=""  >--Pilih Kecamatan--</option>
                            </select>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kelurahan_wp_badan">Kelurahan / Desa <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <select require class="form-control show-tick" id="kelurahan_wp_badan" name="kelurahan_wp_badan">
                                <option  require="true"  value=""  >--Pilih Kelurahan--</option>
                            </select>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kodepos_wp_badan">Kode Pos <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="kodepos_wp_badan" name="kodepos_wp_badan" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label tlp_wp_badan">No Telepon/Handphone <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="tlp_wp_badan" name="tlp_wp_badan" required>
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

<!-- form_daftar_perorangan -->
<div class="modal fade" data-backdrop="static" id="form_edit_nik" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" style="color:red;">Data tidak ditemukan.... </h4>
            </div>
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
                            <label class="form-label nik">NIK <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" maxlength="16" id="cek_nik_wp" name="cek_nik_wp" readonly>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label nama_wp">Nama Wajib Pajak <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="nama_wp" name="nama_wp" style="text-transform:uppercase" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label alamat_wp">Alamat <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="alamat_wp" name="alamat_wp" style="text-transform:uppercase" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kelurahan_wp">Kelurahan <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="kelurahan_wp" name="kelurahan_wp" style="text-transform:uppercase" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kecamatan_wp">Kecamatan <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="kecamatan_wp" name="kecamatan_wp" style="text-transform:uppercase" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kabupaten_wp">Kabupaten <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="kabupaten_wp" name="kabupaten_wp" style="text-transform:uppercase" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label rt_wp">RT <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input maxlength="3" type="text" class="form-control" id="rt_wp" name="rt_wp" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label rw_wp">RW <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" maxlength="3" class="form-control" id="rw_wp" name="rw_wp" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label blok_wp">Blok <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="blok_wp" name="blok_wp" style="text-transform:uppercase" maxlength=5 required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kodepos_wp">Kode Pos <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" maxlength="8" class="form-control" id="kodepos_wp" name="kodepos_wp" style="text-transform:uppercase" onKeyPress="return isNumberKey(event);" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label prov_wp">Provinsi <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="prov_wp" name="prov_wp" style="text-transform:uppercase" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label telpwp">No Telepon/Handphone <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" maxlength="15" class="form-control" id="telpwp" name="telpwp" onKeyPress="return isNumberKey(event);" required>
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
                            <label class="form-label tgl_lahir">Tanggal Lahir <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-4">
                            <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" required>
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
                                    <input type="radio" id="status_perkawinan_wp" name="status_perkawinan_wp" class="custom-control-input">
                                    <label class="custom-control-label" for="status_perkawinan_wp">KAWIN </label>
                                </div>
                                <div class="col-md-4">
                                    <input type="radio" id="status_perkawinan_wp2" name="status_perkawinan_wp" class="custom-control-input">
                                    <label class="custom-control-label" for="status_perkawinan_wp2">TIDAK KAWIN </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kebangsaan_wp">Kebangsaan<span class="col-red">* </span></label>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="radio" id="kebangsaan_wp" name="kebangsaan_wp" class="custom-control-input">
                                    <label class="custom-control-label" for="kebangsaan_wp">INDONESIA</label>
                                </div>
                                <div class="col-md-4">
                                    <input type="radio" id="kebangsaan_wp2" name="kebangsaan_wp" class="custom-control-input">
                                    <label class="custom-control-label" for="kebangsaan_wp2">ASING</label>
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

                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
                <button type="button" class="btn bg-blue col-white btn-link waves-effect" onclick="getLocalDataWP();" data-dismiss="modal">SIMPAN</button>
            </div>
        </div>
    </div>
</div>

<!-- form_daftar_badan -->
<div class="modal fade" data-backdrop="static" id="form_edit_npwp" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" style="color:red;">Data tidak ditemukan.... </h4>
            </div>
            <div class="modal-body">
                <h3 class="text-center col-black">NPWP PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                <h4 class="text-center">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</h4>
                <hr>
                <h4 class="modal-title text-center">Pendaftaran Wajib Pajak Badan </h4>
                <br>
                <form action="">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Jenis Pendaftaran <span class="col-red">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control" id="jenis_pendaftaran_badan">
                                <option value="0" selected>Choose...</option>
                                @foreach ($ref_jns_daftar as $data)
                                    <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
                                @endforeach
                            </select>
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
                                    <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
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
                            <select class="form-control" id="status_badan">
                                <option value="0" selected>Choose...</option>
                                @foreach ($ref_status_cabang as $data)
                                    <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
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
                            <select class="form-control" id="bentuk_badan">
                                <option value="0" selected>Choose...</option>
                                @foreach ($ref_bentuk_badan as $data)
                                    <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
                                @endforeach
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
                                    <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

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
                            <label class="form-label nama_wp_badan">Propinsi <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control show-tick" id="provinsi" name="provinsi" requiredd>
                                <option value="31">DKI JAKARTA</option>
                            </select>
                        </div>


                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kota_wp_badan">Kota / Kabupaten <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control" name="kota_wp_badan" id="kota_wp_badan" onchange="get_kecamatan();">
                                <option value="0">--Pilih Kabupaten/Kota--</option>
                                @foreach(list_kota() as $kd_dati2 => $nm_dati2)
                                    <option required="true" value="{{$kd_dati2}}" {{ ( $kd_dati2 == $selectedID) ? : '' }} >{{$nm_dati2}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kecamatan_wp_badan">Kecamatan <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <select required class="form-control show-tick" id="kecamatan_wp_badan" name="kecamatan_wp_badan" onchange="get_kelurahan();" >
                                <option  require="true"  value=""  >--Pilih Kecamatan--</option>
                            </select>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kelurahan_wp_badan">Kelurahan / Desa <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <select require class="form-control show-tick" id="kelurahan_wp_badan" name="kelurahan_wp_badan">
                                <option  require="true"  value=""  >--Pilih Kelurahan--</option>
                            </select>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label kodepos_wp_badan">Kode Pos <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="kodepos_wp_badan" name="kodepos_wp_badan" required>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label tlp_wp_badan">No Telepon/Handphone <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="tlp_wp_badan" name="tlp_wp_badan" required>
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
	});

    const listIdentitas = {
        nik: {},
        npwp: {},
    }

    var mymap = L.map('mapid').setView([-6.1779594, 106.8193448], 13);

    L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw', {
        maxZoom: 18,
        attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors, ' +
            'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
        id: 'mapbox/streets-v11',
        tileSize: 512,
        zoomOffset: -1
    }).addTo(mymap);

    function onMapClick(e) {
        console.log(e.latlng);
        $('#latitude').val(e.latlng.lat);
        $('#longitude').val(e.latlng.lng);
    }

    mymap.on('click', onMapClick);

    $(document).ready(function() {
        $('.npwp').hide();
        $('.sk_njop').hide();
        setValNPOPTKP();
        setNPOPTKP();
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

    $(document).ready(function() {
        $('#nop_objek').val("{{ $objekpajak->nop }}");
        $('#jalan').val("{{ $objekpajak->jalan_op }}");
        $('#blok_objek').val("{{ $objekpajak->blok_kav_no_op }}");
        $('#rtwp').val("{{ $objekpajak->rt_op }}");
        $('#rwwp').val("{{ $objekpajak->rw_op }}");
        $('#kabupaten').val("{{ $objekpajak->nm_dati2 }}");
        $('#kecamatan').val("{{ $objekpajak->nm_kecamatan }}");
        $('#kelurahan').val("{{ $objekpajak->nm_kelurahan }}");
        $('#kddati2op').val("{{ $objekpajak->kd_dati2 }}");
        $('#kdkecamatanop').val("{{ $objekpajak->kd_kecamatan }}");
        $('#kdkelurahanop').val("{{ $objekpajak->kd_kelurahan }}");
        $('#tarif_bphtb').val("5");
        $('#bphtb_sudah_dibayar').val("0");
        $('#luas_njop_tanah_bersama').val("0");
        $('#luas_njop_bangunan_bersama').val("0");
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
        $('#nikwp').inputmask('9999999999999999', { placeholder: '________________' });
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
                nikpenjual = $('#nikpenjual').val();
                npwpwp = $('#npwpwp').val();
                npwppenjual = $('#npwppenjual').val();
                if (nikwp.indexOf("_") >= 0) {
                    swal("Perhatian", "Inputan NIK Wajib Pajak tidak sesuai.", "error");
                    $('#nikwp').focus();
                } else if (npwpwp.indexOf("_") >= 0) {
                    swal("Perhatian", "Inputan NPWP Wajib Pajak tidak sesuai.", "error");
                    $('#npwpwp').focus();
                } else if (nikpenjual.indexOf("_") >= 0) {
                    swal("Perhatian", "Inputan NIK Penjual tidak sesuai.", "error");
                    $('#nikpenjual').focus();
                } else if (npwppenjual.indexOf("_") >= 0) {
                    swal("Perhatian", "Inputan NPWP Wajib Pajak tidak sesuai.", "error");
                    $('#npwppenjual').focus();
                } else {
                    $('#modal-loader').modal({backdrop: 'static', keyboard: false});
                    form.submit();
                }
            }
        });
    });

    $('#ppat').select2({
        placeholder: "Ketik Nama PPAT / Notaris",
        minimumInputLength: 2,
        allowClear: true,
        ajax: {
            url: "{{ url('/select_ppat') }}",
            dataType: 'json',
            data: function (params) {
                return {
                    q: $.trim(params.term)
                };
            },
            processResults: function (data) {
                return {
                    results: data
                };
            },
            cache: true
        }
    });

    function clean_number(numb){
        var x = parseInt(String(numb).replace(/\./gi, ""));
        return x;
    }

    function upload_dokumen(id) {
        $('#dokumen'+id).trigger('click');
        $('#dokumen'+id).change(function() {
            readURL(this, id)
        })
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
                <input type="hidden" name="identitas[${index}][telp_wp]" value="${data.telepon ?? ''}" readonly/>
                <input type="hidden" name="identitas[${index}][email_wp]" value="${data.email ?? ''}" readonly/></td>
                <input type="hidden" name="identitas[${index}][tempat_lahir]" value="${data.tmpt_lhr ?? ''}" readonly/>
                <input type="hidden" name="identitas[${index}][tgl_lahir]" value="${data.tgl_lhr ?? ''}" readonly/>
                <input type="hidden" name="identitas[${index}][blok_wp]" value="${data.blok ?? ''}" readonly/>
                <input type="hidden" name="identitas[${index}][kdpos_penjual_ktp]" id="kdpos_penjual_ktp" value="${data.kode_pos ?? ''}"></td>
                <td>
                    <button type="button" class="btn btn-success btn-xs" onclick="editForm(this,\'nik\', '${data.nik}');">Edit</button>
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
                    <input type="hidden" name="identitas[${index}][fax_wp_badan]" value="${data.fak ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][email_wp_badan]" value="${data.email ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][blok_wp_badan]" value="${data.blok_wp_badan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][no_wp_badan]" value="${data.no_wp_badan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][rt_wp_badan]" value="${data.rt_wp_badan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][rw_wp_badan]" value="${data.rw_wp_badan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][kota_wp_badan]" value="${data.kota_wp_badan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][kecamatan_wp_badan]" value="${data.kecamatan_wp_badan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][kelurahan_wp_badan]" value="${data.kelurahan_wp_badan ?? ''}" readonly/>
                    <input type="hidden" name="identitas[${index}][kodepos_wp_badan]" value="${data.kodepos_wp_badan ?? ''}" readonly/>
                </td>
                <td>
                    <button type="button" class="btn btn-success btn-xs" onclick="editForm(this,\'npwp\', '${data.npwp}');">Edit</button>
                    <button type="button" class="btn btn-danger btn-xs" onclick="deleteRow(this,\'npwp\', '${data.npwp}');">Delete</button>
                </td></tr>`;
            }
            index++;
        })

        $("#niknpwpshow").html(html);
    }

    $(document).ready(function(){
        generateIdentitas('nik');
    });

    function readURL(input, id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                filename = $('#dokumen'+id).val();
                var parts = filename.split('.');
                var ext = parts[parts.length - 1];
                if (!isImage(ext)) {
                    swal("Perhatian", "File yang di input tidak sesuai ketentuan (JPG, JPEG, PNG, PDF).", "error");
                    $('#dokumen'+id).val('');
                    $('#dokumen_photo'+id).attr('src', "{{asset('images/no-image.jpg')}}");
                    $('#filename_dokumen'+id).html('');
                } else {
                    if (input.files[0].size > 3145728) {
                        swal("Perhatian", "File yang di input tidak boleh lebih dari 3MB.", "error");
                    } else {
                        if (ext == 'xls' || ext == 'xlsx') {
                            $('#dokumen_photo'+id).attr('src', "{{asset('images/excel.png')}}");
                        } else if (ext == 'pdf') {
                            $('#dokumen_photo'+id).attr('src', "{{asset('images/pdf.png')}}");
                        } else {
                            $('#dokumen_photo'+id).attr('src', e.target.result);
                        }
                        filename = $('#dokumen'+id).val();
                        $('#filename_dokumen'+id).html(filename);
                    }
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function setValNPOPTKP() {
        const warisOption = 5, hakBaruOption =15;
        var npoptkp = $('#jenisperolehanbphtbid').find(':selected').data('npoptkp');
        $('#npoptkp').val(npoptkp);
        var jenis = $('#jenisperolehanbphtbid').find(':selected').val();
        if (jenis == 1) {
            $('#baliknama').show();
        } else {
            $('#baliknama').hide();
        }
        if(jenis == hakBaruOption || jenis == warisOption){
            $('.penjualInput').prop('', false);
            $('.mandatoryLabelPenjual').hide();
        } else{
            $('.penjualInput').prop('', true);
            $('.mandatoryLabelPenjual').show();
        }
        setNPOPTKP();
    }

    function terbilang(price) {
        console.log(price);
        $.get("{{url('/terbilang')}}/"+price, function(data) {
            $("#terbilang").html(data);
        });
    }

    function setNPOPTKP() {
        var luastanah = clean_number($('#luastanah').val());
        var njoptanah = clean_number($('#njoptanah').val());
        var luasbangunan = clean_number($('#luasbangunan').val());
        var njopbangunan = clean_number($('#njopbangunan').val());

        let luasTanahBersama = clean_number($('#luas_tanah_bersama').val());
        let njopTanahBersama = clean_number($('#njop_tanah_bersama').val());
        let luasBangunanBersama = clean_number($('#luas_bangunan_bersama').val());
        let njopBangunanBersama = clean_number($('#njop_bangunan_bersama').val());

        let luasNjopTanahBersama = luasTanahBersama * njopTanahBersama;
        let luasNjopBangunanBersama = luasBangunanBersama * njopBangunanBersama

        var luasnjoptanah = luastanah * njoptanah;
        var luasnjopbangunan = luasbangunan * njopbangunan;
        var njoptotal = luasnjoptanah + luasnjopbangunan + luasNjopTanahBersama + luasNjopBangunanBersama;

        var nilaipasar = clean_number($('#nilaipasar').val());

        $('#luas_njop_tanah_bersama').val(luasNjopTanahBersama);
        $('#luas_njop_bangunan_bersama').val(luasNjopBangunanBersama);

        $('#luasnjoptanah').val(luasnjoptanah);
        $('#luasnjopbangunan').val(luasnjopbangunan);
        $('#njoptotal').val(njoptotal);

        $('#dpp_bphtb').val(njoptotal);
        $('#npop_bphtb').val(njoptotal);
        $('#npopkp_bphtb').val(njoptotal);

        if (nilaipasar > njoptotal) {
            $('#npop').val(nilaipasar);
        } else {
            $('#npop').val(njoptotal);
        }
        var npop = clean_number($('#npop').val());
        var npoptkp = clean_number($('#npoptkp').val());
        var npopkp = npop - npoptkp;
        if (npopkp > 0) {
            $('#npopkp').val(npopkp);
        } else {
            $('#npopkp').val('0');
            console.log($('#npopkp').val());
        }
        var bphtbutang = 0.05 * npopkp;
        if (bphtbutang > 0) {
            $('#bphtbutang').val(bphtbutang);
        } else {
            $('#bphtbutang').val('0');
        }
        var jenispengenaan = clean_number($('#jenispengenaan').find(':selected').val());
        if (jenispengenaan > 0) {
            var pengenaan = 0.5 * bphtbutang;
        } else {
            var pengenaan = 0;
        }
        $('#pengenaan').val(pengenaan);
        var bphtbbayar = bphtbutang - pengenaan;
        if (bphtbbayar > 0) {
            bphtbbayar = bphtbbayar;
        } else {
            bphtbbayar = 0;
        }
        $('#bphtbbayar').val(bphtbbayar);
        $('#jumlahsetor').val(bphtbbayar);
        terbilang(bphtbbayar);
    }

    function getLocalDataWP() {
        let nik = ''
        let nama = ''
        let alamat = '';

        nik = localStorage.getItem("nik_wp");

        // if (nik == null){
            nik = $('#cek_nik_wp').val();
            nama = $('#nama_wp').val();
            // alamat = '';
            alamat = $('#alamat_wp').val();
            telepon = $('#telpwp').val();
            email = $('#emailwp').val();
            tempat_lahir = $('#tempat_lahir').val();
            tgl_lahir = $('#tgl_lahir').val();
            rt = $('#rt_wp').val();
            rw = $('#rw_wp').val();
            kel = $('#kelurahan_wp').val();
            kec = $('#kecamatan_wp').val();
            kabkot = $('#kabupaten_wp').val();
            prov = $('#prov_wp').val();
            kdpos = $('#kodepos_wp').val();
            blok = $('#blok_wp').val();
            npwp = $('#npwp_wp').val();
            // rt = localStorage.getItem("rt_wp");
            // rw = localStorage.getItem("rw_wp");
            // kel = localStorage.getItem("kelurahan_wp");
            // kec = localStorage.getItem("kecamatan_wp");
            // kabkot = localStorage.getItem("kabupaten_wp");
            // prov = localStorage.getItem("prov_wp");
            // kdpos = localStorage.getItem("kodepos_wp");
            // blok = localStorage.getItem("blok_wp");
        // } else {
        //     nik = localStorage.getItem("nik_wp");
        //     nama = localStorage.getItem("nama_wp");
        //     alamat = localStorage.getItem("alamat_wp");
        //     telepon = localStorage.getItem("telpwp");
        //     email = localStorage.getItem("emailwp");
        //     tempat_lahir = localStorage.getItem("tempat_lahir");
        //     tgl_lahir = localStorage.getItem("tgl_lahir");
        //     rt = localStorage.getItem("rt_wp");
        //     rw = localStorage.getItem("rw_wp");
        //     kel = localStorage.getItem("kelurahan_wp");
        //     kec = localStorage.getItem("kecamatan_wp");
        //     kabkot = localStorage.getItem("kabupaten_wp");
        //     prov = localStorage.getItem("prov_wp");
        //     kdpos = localStorage.getItem("kodepos_wp");
        //     blok = localStorage.getItem("blok_wp");
        // }

        // nik = $('#cek_nik_wp').val();
        // nama = localStorage.getItem("nama_wp");
        // alamat = localStorage.getItem("alamat_wp");
        // rt = localStorage.getItem("rt_wp");
        // rw = localStorage.getItem("rw_wp");
        // kel = localStorage.getItem("kel_wp");
        // kec = localStorage.getItem("kec_wp");
        // kabkot = localStorage.getItem("kabkot_wp");
        // prov = localStorage.getItem("prov_wp");
        // kdpos = localStorage.getItem("kdpos_wp");

        localStorage.setItem("nama_wp", nama);
        localStorage.setItem("nik_wp", nik);
        localStorage.setItem("alamat_wp", alamat);
        localStorage.setItem("rt_wp", rt);
        localStorage.setItem("rw_wp", rw);
        localStorage.setItem("kelurahan_wp", kel);
        localStorage.setItem("kecamatan_wp", kec);
        localStorage.setItem("kabupaten_wp", kabkot);
        localStorage.setItem("prov_wp", prov);
        localStorage.setItem("kdpos_wp", kdpos);
        localStorage.setItem("blok_wp", blok);
        localStorage.setItem("npwp_wp", npwp);


        console.log(nik);
        console.log(nama);
        console.log(alamat);
        console.log(telepon);
        console.log(email);
        console.log(tempat_lahir);
        console.log(tgl_lahir);
        console.log(rt);
        console.log(rw);
        console.log(kel);
        console.log(kec);
        console.log(kabkot);
        console.log(prov);
        console.log(kdpos);
        console.log(blok);

        saveData({
            nik : nik,
            nama : nama,
            alamat : alamat,
            telepon : telepon,
            email : email,
            tmpt_lhr : tempat_lahir,
            tgl_lhr : tgl_lahir,
            no_rt : rt,
            no_rw : rw,
            kelurahan : kel,
            kecamatan : kec,
            kab_kota : kabkot,
            provinsi : prov,
            kode_pos : kdpos,
            blok : blok,
        }, 'nik');

        generateIdentitas('nik');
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
            kota_wp_badan = $('#kota_wp_badan').val();
            kecamatan_wp_badan = $('#kecamatan_wp_badan').val();
            kelurahan_wp_badan = $('#kelurahan_wp_badan').val();
            kodepos_wp_badan = $('#kodepos_wp_badan').val();
            telepon = $('#tlp_wp_badan').val();
            fak = $('#fax_wp_badan').val();
            email = $('#email_wp_badan').val();
        }else{
            jenis_pendaftaran_badan = $('#jenis_pendaftaran_badan').val();
            kategori_badan = $('#kategori_badan').val();
            status_badan = $('#status_badan').val();
            bentuk_badan = $('#bentuk_badan').val();
            status_kepemilikan = $('#status_kepemilikan').val();
            npwp = localStorage.getItem("npwp_badan");
            nama = localStorage.getItem("nama_badan");
            alamat = localStorage.getItem("alamat_badan");
            blok_wp_badan = $('#blok_wp_badan').val();
            no_wp_badan = $('#no_wp_badan').val();
            rt_wp_badan = $('#rt_wp_badan').val();
            rw_wp_badan = $('#rw_wp_badan').val();
            kota_wp_badan = $('#kota_wp_badan').val();
            kecamatan_wp_badan = $('#kecamatan_wp_badan').val();
            kelurahan_wp_badan = $('#kelurahan_wp_badan').val();
            kodepos_wp_badan = $('#kodepos_wp_badan').val();
            telepon = $('#tlp_wp_badan').val();
            fak = $('#fax_wp_badan').val();
            email = $('#email_wp_badan').val();
        }
        console.log(jenis_pendaftaran_badan);
        console.log(kategori_badan);
        console.log(status_badan);
        console.log(bentuk_badan);
        console.log(status_kepemilikan);
        console.log(npwp);
        console.log(nama);
        console.log(alamat);
        console.log(blok_wp_badan);
        console.log(no_wp_badan);
        console.log(rt_wp_badan);
        console.log(rw_wp_badan);
        console.log(kota_wp_badan);
        console.log(kecamatan_wp_badan);
        console.log(kelurahan_wp_badan);
        console.log(kodepos_wp_badan);
        console.log(telepon);
        console.log(fak);
        console.log(email);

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
            kota_wp_badan: kota_wp_badan,
            kecamatan_wp_badan: kecamatan_wp_badan,
            kelurahan_wp_badan: kelurahan_wp_badan,
            kodepos_wp_badan: kodepos_wp_badan,
            telepon: telepon,
            fak: fak,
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

    function checkObjPajak(nop_objek) {
        $('#loadwp-nop').hide();
        $('#loadwp-nop').show();
        $.ajax({
            url: "{{url('objekpajak')}}",
            data: {_token: '{{ csrf_token() }}', nop_objek: $(`#${nop_objek}`).val()},
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                console.log(data);
                if (data) {
                     $('#jalan').val(data.jalan_wp);
                     $('#rwwp').val(data.rw_wp);
                     $('#rtwp').val(data.rt_wp);
                     $('#blok_objek').val(data.blok_kav_no_op);
                     $('#kecamatan').val(data.kecamatan_op);
                     $('#kabupaten').val(data.kota_op);
                     $('#kelurahan').val(data.kelurahan_op);
                     $('#loadwp-nop').hide();
                } else {
                    var html = '';
                         html +='<span>Data tidak ditemukan</span>';
                    $('#nop_objek-error').html(html);
                    $('#nop_objek-error').show();
                    $('#loadwp-nop').hide();
                }
            },
            error: function(data) {
                $('#loadwp-nop').hide();
                console.log(data);
            }
        });
    }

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

    //Perhitungan
        function hitung_tanah() {
            var tanah = $("#luastanah").val() ? parseFloat(replaceCurrency($("#luastanah").val())) : 0;
            var njoptanah = $("#njoptanah").val() ? parseFloat(replaceCurrency($("#njoptanah").val())) : 0;
            var total= tanah * njoptanah;
            $("#luasnjoptanah").val(currency(total));
            if(total){
                document.getElementById('luasnjoptanah').dispatchEvent(new Event('input'));
                hitung_njop_pbb();
            }
        }

        function hitung_bangunan() {
            var bangunan = $("#luasbangunan").val() ? parseFloat(replaceCurrency($("#luasbangunan").val())) : 0;
            var njopbangunan = $("#njopbangunan").val() ? parseFloat(replaceCurrency($("#njopbangunan").val())) : 0;
            $("#luasnjopbangunan").val(currency(bangunan * njopbangunan));
            if(bangunan && njopbangunan){
                document.getElementById('luasnjopbangunan').dispatchEvent(new Event('input'));
                hitung_njop_pbb();
            }
        }

        function hitung_tanah_bersama() {
            var tanah = $("#luas_tanah_bersama").val() ? parseFloat(replaceCurrency($("#luas_tanah_bersama").val())) : 0;
            var njoptanah = $("#njop_tanah_bersama").val() ? parseFloat(replaceCurrency($("#njop_tanah_bersama").val())) : 0;
            $("#luas_njop_tanah_bersama").val(currency(tanah * njoptanah));
            if(tanah && njoptanah){
                document.getElementById('luas_njop_tanah_bersama').dispatchEvent(new Event('input'));
                hitung_njop_pbb();
            }
        }

        function hitung_bangunan_bersama() {
            var bangunan = $("#luas_bangunan_bersama").val() ? parseFloat(replaceCurrency($("#luas_bangunan_bersama").val())) : 0;
            var njopbangunan = $("#njop_bangunan_bersama").val() ? parseFloat(replaceCurrency($("#njop_bangunan_bersama").val())) : 0;
            $("#luas_njop_bangunan_bersama").val(currency(bangunan * njopbangunan));
            if(bangunan && njopbangunan){
                document.getElementById('luas_njop_bangunan_bersama').dispatchEvent(new Event('input'));
                hitung_njop_pbb();
            }
        }

        function hitung_njop_pbb() {
            var njoptanah = $("#luasnjoptanah").val() ? parseFloat(replaceCurrency($("#luasnjoptanah").val())) : 0;
            var njopbangunan = $("#luasnjopbangunan").val() ? parseFloat(replaceCurrency($("#luasnjopbangunan").val())) : 0;
            var njoptanahbersama = $("#luas_njop_tanah_bersama").val() ? parseFloat(replaceCurrency($("#luas_njop_tanah_bersama").val())) : 0;
            var njopbangunanbersama = $("#luas_njop_bangunan_bersama").val() ? parseFloat(replaceCurrency($("#luas_njop_bangunan_bersama").val())) : 0;
            $("#njoptotal").val(currency(njoptanah + njopbangunan + njoptanahbersama + njopbangunanbersama));
            document.getElementById('njoptotal').dispatchEvent(new Event('input'));
            hitung_dpp();
            is_pembebasan_njop_total();
        }

        function hitung_dpp() {
            var harga = $("#nilai_jenis_transaksi").val() ? parseFloat(replaceCurrency($("#nilai_jenis_transaksi").val())) : 0;
            var njoptotal = $("#njoptotal").val() ? parseFloat(replaceCurrency($("#njoptotal").val())) : 0;
            var jns_transaksi = $("#jenis_transaksi").val();
            if(jns_transaksi == "NILAI LELANG"){
                $("#dpp_bphtb").val(currency(harga));
            }else {
                if (harga > njoptotal) {
                    $("#dpp_bphtb").val(currency(harga));
                } else {
                    $("#dpp_bphtb").val(currency(njoptotal));
                }
            }
            document.getElementById('dpp_bphtb').dispatchEvent(new Event('input'));
            hitung_aphb_awal();
            hitung_bhptb_bayar();
            if($('#pengenaan-radio').prop('checked')){
                resetPengenaan();
                resetPengurangan();
                hidePengurangan();
                hidePembebasan();
                resetBPHTBDibayar();
                $("bphtb_pembebasan").val(1);
                hitung_pengenaan();
            }

        }

        function hitungAPHB(){
            var jenisAphb = $('#jenis_aphb option:selected').val();

            if (jenisAphb == '11001001') {
                hitung_aphb_awal();
            } else {
                hitung_aphb_akhir();
            }
        }

        function hitung_aphb_awal() {
            var jenisAphb = $('#jenis_aphb option:selected').val();
            var pembagi_aphb = $("#nilai_aphb").val();

            var nilaiAphb = pembagi_aphb.length != 2 && pembagi_aphb ? eval(pembagi_aphb) : 0;

            var dpp = $("#dpp_bphtb").val() ? parseFloat(replaceCurrency($("#dpp_bphtb").val())) : 0;
            var npopkp = $("#npopkp_bphtb").val() ? parseFloat(replaceCurrency($("#npopkp_bphtb").val())) : 0;
            if (jenisAphb == '11001001') {
                $("#nilai_aphb_awal").val(currency( Math.ceil(dpp * nilaiAphb) ));
                $("#nilai_aphb").val(pembagi_aphb);
            } else {
                $("#nilai_aphb_awal").val(currency(0));
                $("#nilai_aphb").val(pembagi_aphb);
            }

            document.getElementById('nilai_aphb_awal').dispatchEvent(new Event('input'));
            document.getElementById('nilai_aphb').dispatchEvent(new Event('input'));

            hitung_npop();
            hitung_aphb_akhir();
        }

        function hitung_aphb_akhir() {
            var jenisAphb = $('#jenis_aphb option:selected').val();
            var pembagi_aphb = $("#nilai_aphb").val();
            var nilaiAphb = pembagi_aphb.length != 2 ? eval(pembagi_aphb) : 0;
            var npopkp = $("#npopkp_bphtb").val() ? parseFloat(clean_number($("#npopkp_bphtb").val())) : 0;
            var tarif = $("#tarif_bphtb").val() ? parseFloat(replaceCurrency($("#tarif_bphtb").val())) : 0;
             if (jenisAphb == '11001002') {
                $("#nilai_aphb_akhir").val(currency( Math.ceil(nilaiAphb * npopkp * (tarif / 100))));
                $("#nilai_aphb_awal").val(currency(0));
            } else {
                $("#nilai_aphb_akhir").val(currency(0));
            }


            document.getElementById('nilai_aphb_akhir').dispatchEvent(new Event('input'));
            hitung_bhptb_terutang();
        }
//here
        $("#nilai_jenis_transaksi").keyup(function() {
            is_pembebasan();
            hitung_dpp();
        });

        function hitung_npop() {
            var dpp = $("#dpp_bphtb").val() ? parseFloat(replaceCurrency($("#dpp_bphtb").val())) : 0;
            var aphbAwal = $("#nilai_aphb_awal").val() ? parseFloat(replaceCurrency($("#nilai_aphb_awal").val())) : 0;

            if (aphbAwal > 0) {
                $("#npop_bphtb").val(currency(aphbAwal));
            } else {
                $("#npop_bphtb").val(currency(dpp));
            }
            document.getElementById('npop_bphtb').dispatchEvent(new Event('input'));
            hitung_npopkp();
        }

        function hitung_npopkp() {
            var npop = $("#npop_bphtb").val() ? parseFloat(replaceCurrency($("#npop_bphtb").val())) : 0;
            var npoptkp = $("#npoptkp_bphtb").val() ? parseFloat(replaceCurrency($("#npoptkp_bphtb").val())) : 0;

            if ((npop - npoptkp) < 0) {
                $("#npopkp_bphtb").val(0);
            } else {
                $("#npopkp_bphtb").val(currency(npop - npoptkp));
            }

            document.getElementById('npopkp_bphtb').dispatchEvent(new Event('input'));

            status_bphtb();
            hitung_bhptb_terutang();
        }

        function hitung_bhptb_terutang() {
            //console.log('hitung_bhptb_terutang');
            var npopkp = $("#npopkp_bphtb").val() ? parseFloat(replaceCurrency($("#npopkp_bphtb").val())) : 0;
            var tarif = $("#tarif_bphtb").val() ? parseFloat(replaceCurrency($("#tarif_bphtb").val())) : 0;
            var aphbAkhir = $("#nilai_aphb_akhir").val() ? parseFloat(replaceCurrency($("#nilai_aphb_akhir").val())) : 0;
            if (aphbAkhir == 0) {
                $("#bphtb_terhutang").val(currency( Math.ceil(npopkp * (tarif / 100))));
                $("#bphtb_dibayar").val(currency( Math.ceil(npopkp * (tarif / 100))));
            } else {
                $("#bphtb_terhutang").val(currency(aphbAkhir));
                $("#bphtb_dibayar").val(currency(aphbAkhir));
            }
            document.getElementById('bphtb_terhutang').dispatchEvent(new Event('input'));
            //hitung_pengenaan();
        }

        function hitung_pengenaan() {
            //console.log('hitung_pengenaan');
            var pengenaan = $('#select_pengenaan option:selected').val();
            var aphbAkhir = $("#nilai_aphb_akhir").val() ? parseFloat(replaceCurrency($("#nilai_aphb_akhir").val())) : 0;
            var terutang = $("#bphtb_terhutang").val() ? parseFloat(replaceCurrency($("#bphtb_terhutang").val())) : 0;

            var persen_pengenaan_sspd = parseFloat(replaceCurrency($('#select_pengenaan option:selected').attr('value')));
            var persen = persen_pengenaan_sspd; //PENGENAAN 0%
            if(pengenaan){
                $("#persentase_pengenaan").val(currency(persen_pengenaan_sspd));
                if (aphbAkhir == 0) {
                    var a =$("#pengenaan_bphtb").val(currency( Math.ceil(terutang * (persen / 100))));
                } else {
                    var a =$("#pengenaan_bphtb").val(currency( Math.ceil(aphbAkhir * (persen / 100))));
                }
            }else{
                    $("#pengenaan_bphtb").val(currency(0));
                    $("#persentase_pengenaan").val(currency(0));
            }

            document.getElementById('pengenaan_bphtb').dispatchEvent(new Event('input'));
            document.getElementById('persentase_pengenaan').dispatchEvent(new Event('input'));
            hitung_bhptb_bayar();
            console.log(pengenaan_bphtb);
        }

        function hitung_bhptb_bayar() {
            //console.log('hitung_bhptb_bayar');
            var aphbAkhir = $("#nilai_aphb_akhir").val() ? parseFloat(replaceCurrency($("#nilai_aphb_akhir").val())) : 0;
            var terutang = $("#bphtb_terhutang").val() ? parseFloat(replaceCurrency($("#bphtb_terhutang").val())) : 0;
            var pengenaan = $("#pengenaan_bphtb").val() ? parseFloat(replaceCurrency($("#pengenaan_bphtb").val())) : 0;
            var bphtbSudahBayar = $("#bphtb_sudah_dibayar").val() ? parseFloat(replaceCurrency($("#bphtb_sudah_dibayar").val())) : 0;
            var pengurangan = $("#jumlah-pengurangan").val() ? parseFloat(replaceCurrency($("#jumlah-pengurangan").val())) : 0;

            if (aphbAkhir == 0) {
                $("#bphtb_dibayar").val(currency((terutang - pengenaan) - bphtbSudahBayar - pengurangan));
            } else {
                $("#bphtb_dibayar").val(currency((aphbAkhir - pengenaan) - bphtbSudahBayar - pengurangan));
            }

            var final_calc = $("#bphtb_dibayar").val();
            if (final_calc == "0,00" || final_calc == "0" || final_calc == 0) {
                $("#status_sspd").val("SSPD NIHIL")
            } else {
                $("#status_sspd").val("SSPD TERHUTANG")
            }
            document.getElementById('bphtb_dibayar').dispatchEvent(new Event('input'));
        }

        $("#select_pengenaan").change(function() {
            if (this.value) {
                var aphbAkhir = $("#nilai_aphb_akhir").val() ? parseFloat(replaceCurrency($("#nilai_aphb_akhir").val())) : 0;
                var terutang = $("#bphtb_terhutang").val() ? parseFloat(replaceCurrency($("#bphtb_terhutang").val())) : 0;

                var persen =  parseFloat(replaceCurrency($('#select_pengenaan option:selected').attr('value')));
                if (aphbAkhir == 0) {
                    $("#pengenaan_bphtb").val(currency( Math.ceil(terutang * (persen / 100))));
                } else {
                    $("#pengenaan_bphtb").val(currency( Math.ceil(aphbAkhir * (persen / 100))));
                }
            } else {
                $("#pengenaan_bphtb").val(currency(0));
            }
            document.getElementById('pengenaan_bphtb').dispatchEvent(new Event('input'));
            hitung_bhptb_bayar();
        });

        function status_bphtb() {

            var jenisObj = $('#jenis_obj option:selected').val();
            // alert(jenisObj);
            if (jenisObj == 1) {
                $("#status_sspd").val("SSPD TERHUTANG");
                $('#jnshak').show();
                $('#jnshak-non').hide();

            } else{ //PENGENAAN jenis objek non objek
                $("#status_sspd").val("SSPD NIHIL");
                $('#jnshak-non').show();
                $('#jnshak').hide();
                $("#npoptkp_bphtb").val(0);

            }

            document.getElementById('status_sspd').dispatchEvent(new Event('input'));
            document.getElementById('jenis_obj').readonly = true;
        }

        function jml_npoptkp() {

            let jenis_perolehan = $('.jenis_hak_tanah option:selected').val();

            jenis_perolehan_arr = jenis_perolehan.split(" ");

            console.log(jenis_perolehan_arr[1]);

            if(jenis_perolehan_arr[0] == 11003001){
                $("#jenis_transaksi").val("HARGA TRANSAKSI");
                $("#jenis_transaksi_lelang").val("BUKAN LELANG");

            } else if(jenis_perolehan_arr[0] == 11003008){
                $("#jenis_transaksi").val("NILAI LELANG");
                $("#jenis_transaksi_lelang").val("LELANG");

            } else if(jenis_perolehan_arr[0] == 11003005){
                $("#jenis_transaksi").val("NILAI PASAR");
                $("#jenis_transaksi_lelang").val("BUKAN LELANG");
                displayPengenaan();
                $("#pengenaan-radio").prop("checked", true);
                var options = document.getElementById("select_pengenaan").options;
                for (var i = 0; i < options.length; i++) {
                    if (options[i].text == "Waris") {
                        $('#select_pengenaan').empty();
                        $('#select_pengenaan').selectpicker('refresh');
                        $('#select_pengenaan').append(`<option value="50,00">Waris</option>`)
                        $('#select_pengenaan').selectpicker('refresh');
                        break;
                    }
                }
                $("#persentase_pengenaan").val("50,00");
                hitung_pengenaan();
            } else if(jenis_perolehan_arr[0] == 11003004){
                $("#jenis_transaksi").val("NILAI PASAR");
                $("#jenis_transaksi_lelang").val("BUKAN LELANG");
                displayPengenaan();
                $("#pengenaan-radio").prop("checked", true);
                var options = document.getElementById("select_pengenaan").options;
                for (var i = 0; i < options.length; i++) {
                    if (options[i].text == "Hibah Wasiat") {
                        $('#select_pengenaan').empty();
                        $('#select_pengenaan').selectpicker('refresh');
                        $('#select_pengenaan').append(`<option value="50,00">Hibah Wasiat</option>`)
                        $('#select_pengenaan').selectpicker('refresh');
                        break;
                    }
                }
                $("#persentase_pengenaan").val("50,00");
                hitung_pengenaan();
            }else{
                $("#jenis_transaksi").val("NILAI PASAR");
                $("#jenis_transaksi_lelang").val("BUKAN LELANG");
            }

            $("#npoptkp_bphtb").val(jenis_perolehan_arr[1]);

            document.getElementById('jenis_transaksi').dispatchEvent(new Event('input'));
            document.getElementById('jenis_transaksi_lelang').dispatchEvent(new Event('input'));
            document.getElementById('npoptkp_bphtb').dispatchEvent(new Event('input'));

            is_pembebasan();
        }

    function get_kecamatan() {
        var kd_dati2 = $('#kota_wp_badan').val();
        $.ajax({
            type: "POST",
            data: {
                kd_dati2: kd_dati2,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kecamatan')}}",
            success: function(data) {

                $('#kecamatan_wp_badan').html(data);
                $('#kecamatan_wp_badan').selectpicker('refresh');
                get_kelurahan();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function get_kelurahan() {
        var kd_dati2 = $('#kota_wp_badan').val();
        var kd_kecamatan = $('#kecamatan_wp_badan').val();
        var kd_kelurahan = $('#kelurahan_wp_badan').val();

        $.ajax({
            type: "POST",
            data: {
                kd_dati2: kd_dati2,
                kd_kecamatan: kd_kecamatan,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kelurahan')}}",
            success: function(data) {
                $('#kelurahan_wp_badan').html(data);

                $('#kelurahan_wp_badan').selectpicker('refresh');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    //TODO
    function calculatePengurangan(){
        var terutang = $("#bphtb_terhutang").val() ? parseFloat(replaceCurrency($("#bphtb_terhutang").val())) : 0;
        var pengenaan = $("#pengenaan_bphtb").val() ? parseFloat(replaceCurrency($("#pengenaan_bphtb").val())) : 0;
        var bphtbSudahBayar = 0;
        var persen = $("#persentase-pengurangan").val() ? parseFloat(replaceCurrency($("#persentase-pengurangan").val())) : 0;
        var jumlahPengurangan = (terutang - pengenaan - bphtbSudahBayar) * persen / 100;

        $('#jumlah-pengurangan').val(currency(jumlahPengurangan));
        hitung_bhptb_bayar();
    }

    function is_pembebasan() {
        var bphtb_pembebasan_style = document.getElementById('row_pembebasan').style;
        let limit = 2000000000;
        let value = parseInt($('#nilai_jenis_transaksi').val().replaceAll('.', ''), 10);
        console.log(bphtb_pembebasan_style.display);

        let jnsPerolehanPengenaan = ["11003001","11003003","11003004","11003005","11003015","11003016","11003017"];
        let jnsPerolehanSelected = $('.jenis_hak_tanah option:selected').val();
        jnsPerolehanSelected_arr = jnsPerolehanSelected.split(" ");

        if (value < limit && value > 0 && jnsPerolehanPengenaan.includes(jnsPerolehanSelected_arr[0]) ) {
            bphtb_pembebasan_style.display = 'table-row';
            $('#bphtb_pembebasan').val(1);
        } else {
            bphtb_pembebasan_style.display = 'none';
            $('#bphtb_pembebasan').val(0);
            document.getElementById("bphtb_pembebasan").checked = false;
            displayPemotongan();
        }
    }

    function is_pembebasan_njop_total() {
        var bphtb_pembebasan_style = document.getElementById('row_pembebasan').style;
        let limit = 2000000000;
        let value = parseInt($('#njoptotal').val().replaceAll('.', ''), 10);
        console.log(bphtb_pembebasan_style.display);
        if (value < limit && value > 0) {
            bphtb_pembebasan_style.display = 'table-row';
            $('#bphtb_pembebasan').val(1);
        } else {
            bphtb_pembebasan_style.display = 'none';
            $('#bphtb_pembebasan').val(0);
        }
    }

    function toggleAjukan() {
        var isAjukan = $('.bphtb_pembebasan_cl').prop('checked');
        $("#status_sspd").val("");
        $('#bphtb_dibayar').val("");
        if (isAjukan) {
            hidePemotongan();
            hidePengurangan();
            $('#bphtb_dibayar').val(0);
            $("#status_sspd").val("SSPD NIHIL");
        } else if ($('#pengurangan-radio').is(':checked')){
            hitung_bhptb_bayar();
            $("#status_sspd").val("SSPD TERHUTANG");
            displayPemotongan();
            displayPengurangan();
        } else{
            hitung_bhptb_bayar();
            $("#status_sspd").val("SSPD TERHUTANG");
            displayPemotongan();
            togglePemotongan();
        }
    }

    function toggleAPHB(){
        var isAPHB = $('#aphb-checkbox').is(':checked');

        if(isAPHB){
            toggleAjukan();
            displayPemotongan();
            displayPengenaan();
            displayAPHBAkhir();
            displayAPHB();
            // hidePemotongan();
        } else {
            toggleAjukan();
            displayPemotongan();
            displayPengenaan();
            hideAPHBAkhir();
            hideAPHB();
            // displayPemotongan();
        }

        resetAPHB();
        resetPemotongan();
        hitung_njop_pbb();
    }

    function displayAPHB(){
        $('#aphb-row').css("display", "table-row");
    }

    function hideAPHB(){
        $('#aphb-row').css("display", "none");
    }

    function displayAPHBAkhir(){
        $('#aphb-akhir-row').css("display", "table-row");
    }

    function hideAPHBAkhir(){
        $('#aphb-akhir-row').css("display", "none");
    }

    function resetAPHB(){
        $('#jenis_aphb option:eq(0)').prop('selected', true);
        var text = $('#jenis_aphb option:selected').html();
        $('button[data-id="jenis_aphb"] span.filter-option').html(text);

        var selectionList = $('button[data-id="jenis_aphb"]')
            .parent()
            .children('div.dropdown-menu.open')
            .children('ul[role="menu"]')
            .children();

        selectionList.each(function(i) {
            if(i == 0){
                $(this).addClass('selected');
            } else {
                $(this).removeClass('selected');
            }
        });

        $('#nilai_aphb').val('');
        $('#nilai_aphb_awal').val('');
    }

    function displayPemotongan(){
        $('#pemotongan-row').css("display", "table-row");
    }

    function hidePemotongan(){
        $('#pemotongan-row').css("display", "none");
    }

    function resetPemotongan(){
        //TODO
        resetPengenaan();
        resetPengurangan();
        hidePengenaan();
        hidePengurangan();

        $('input[name="pemotongan-radio-group"]')
            .each(function(i){
                if(i==0){
                    $(this).prop('checked', true);
                } else {
                    $(this).prop('checked', false);
                }
            });
    }

    function displayPengenaan(){
        $('#pengenaan-row').css("display", "table-row");
    }

    function hidePengenaan(){
        $('#pengenaan-row').css("display", "none");
        return true;
    }

    function resetPengenaan(){
        $('#select_pengenaan option:eq(0)').prop('selected', true);
        var text = $('#select_pengenaan option:selected').html();
        $('button[data-id="select_pengenaan"] span.filter-option').html(text);

        var selectionList = $('button[data-id="select_pengenaan"]')
            .parent()
            .children('div.dropdown-menu.open')
            .children('ul[role="menu"]')
            .children();

        selectionList.each(function(i) {
            if(i == 0){
                $(this).addClass('selected');
            } else {
                $(this).removeClass('selected');
            }
        });

        $('#persentase_pengenaan').val('');
        $('#pengenaan_bphtb').val('');
    }

    function displayPengurangan(){
        $('#pengurangan-row').css("display", "table-row");
        return true;
    }

    function hidePengurangan(){
        $('#pengurangan-row').css("display", "none");
    }

    function resetPengurangan(){
        $('#persentase-pengurangan').val('');
        $('#jumlah-pengurangan').val('');
    }

    function hidePembebasan() {
        $('.row_pembebasan_cl').css("display", "none");
    }

    function resetBPHTBDibayar() {
        var pengenaan_rad = $('#pengenaan-radio').prop('checked');
        $("#bphtb_dibayar").val("");
        $("#status_sspd").val("");
        if (pengenaan_rad) {
            displayPengenaan();
            $("#status_sspd").val("SSPD NIHIL");
            $("#bphtb_dibayar").val(0);
        }
    }

    function togglePemotongan(){
        var dpp_bphtb = $("#dpp_bphtb").val() ? parseFloat(replaceCurrency($("#dpp_bphtb").val())) : 0;

        if($('#pengenaan-radio').prop('checked')){
            resetPengenaan();
            resetPengurangan();
            hidePengurangan();
            hidePembebasan();
            resetBPHTBDibayar();
            $("bphtb_pembebasan").val(1);
        } else if($('#pengurangan-radio').is(':checked')){
            resetPengenaan();
            resetPengurangan();
            var dis_pengurangan = displayPengurangan();
            hidePengenaan();

            if (dis_pengurangan) {
                if(dpp_bphtb < 2000000000){

                    $('.row_pembebasan_cl').css("display", "table-row");
                }
                $("#status_sspd").val("SSPD TERHUTANG");
            }
            hitung_bhptb_bayar();
        } else {
            resetPemotongan();

            if(dpp_bphtb < 2000000000){
                $('.row_pembebasan_cl').css("display", "table-row");
            }
            $("#status_sspd").val("SSPD TERHUTANG");
            hitung_bhptb_bayar();
        }
    }

    function editForm(obj, type, niknpwp){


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
                    $('#cek_nik_wp').val(data.nik);

                    $('#form_edit_'+type).modal("show")
                    // saveData(data, type);
                    // generateIdentitas(type);
                } else {
                    $('#form_edit_'+type).modal("show")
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

</script>
@endpush
