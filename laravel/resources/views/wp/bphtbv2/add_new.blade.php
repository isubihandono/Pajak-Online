@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">SURAT SETORAN PAJAK DAERAH (SSPD) - BPHTB</h1>
    </div>
</div>
@endsection

@push('style')
<link rel="stylesheet" href="{{ asset('template/multi') }}/css/owl.carousel.css">
    <style media="screen">
        th {
            vertical-align: top;
        }

        th, td {
            padding-top: 4px;
        }
        .owl-prev {
            width: 15px;
            height: 100px;
            position: absolute;
            top: 40%;
            margin-left: -25px;
            display: block !important;
            border:0px solid black;
        }

        .owl-next {
            width: 15px;
            height: 100px;
            position: absolute;
            top: 40%;
            right: -25px;
            display: block !important;
            border:0px solid black;
        }
        .owl-prev i, .owl-next i {color: #0eb3f0;}
        #form_edit_nik {
            overflow-y: auto;
        }
        #form_edit_npwp {
            overflow-y: auto;
        }
    </style>
@endpush

@section('content')
<!-- Basic Examples -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                <h4 class="text-center">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</h4>
                <hr>
                <form action="{{ url('wp/objekpajak/bphtbv2/create_new') }}" enctype="multipart/form-data"
                        method="post" id="addbphtb">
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
                                            <input type="text" maxlength="16" class="form-control" name="nikwp" id="nikwp" placeholder="Nomor Induk Kependudukan (NIK) Wajib Pajak" >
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

                        <!-- <div class="alert alert-dismissible" role="alert" style="background-color: #0000FF;"> -->
                        <div class="alert bg-blue alert-dismissible" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <div style="display: flex; align-items: center; justify-content: center;">
                                <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>&nbsp;&nbsp;
                                <span>
                                    Terhadap perolehan hak secara bersama (kolektif), dimana yang
                                    memperoleh hak terdiri dari lebih dari 1 (satu) orang" silahkan
                                    tambahkan nama wajib pajak dengan melakukan pencarian kembali.
                                </span>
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
                                    <div class="form-group">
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
                                        <input type="text" class="form-control" name="blok_objek" id="blok_objek" placeholder="Blok/No" maxlength=20 >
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

                        <!-- <div class="row">
                            <div class="col-md-4">
                                <label class="form-label kordinat">Titik Kordinat </label>
                            </div>
                            <div class="col-md-8">
                                <div id="mapid"></div> -->
                                <!-- <label class="form-label kordinat">gambar peta disini</label> -->
                            <!-- </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4"></div>
                            <div class="col-md-4">
                                <label class="form-label latitude">Latitude</label>
                                <div class="form-line">
                                    <input type="text" class="form-control" name="latitude" id="latitude" value="{{-- $latitude --}}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label lognitude">Longitude</label>
                                <div class="form-line">
                                    <input type="text" class="form-control" name="longitude" id="longitude" value="{{-- $longitude --}}" readonly>
                                </div>
                            </div>
                        </div> -->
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
                                        <option value="">Choose...</option>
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
                                    <select class="custom-select jenis_hak_tanah" name="jenis_hak_tanah" id="jenis_hak_tanah" onchange="jml_npoptkp()">
                                        <option value="" selected>Choose...</option>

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
                                    <select class="custom-select jenis_hak_tanah" name="jenis_hak_tanah_non" id="jenis_hak_tanah_non" onchange="jml_npoptkp()">
                                        <option value="" selected>Choose...</option>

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
                                    {{-- <select class="custom-select" id="jenis_njop" name="jenis_njop" onchange='jenis_njopp(this)' required> --}}
                                        <select class="custom-select" id="jenis_njop" name="jenis_njop" onchange='jenis_njopp(this)' required>
                                        <option value="">Choose...</option>
                                        <!-- <option value="11012001" >SPPT Tahun Berjalan</option>
                                        <option value="11012002" >SK NJOP</option> -->
                                        @foreach ($ref_njop as $datas)
                                            <!-- <option value="{{-- $datas->id_param --}} {{-- $datas->nom --}}"> {{-- $datas->nm_lookup --}}</option> -->
                                            @if ($datas->id_param == 11012001)
                                                <option value="{{ $datas->id_param }} {{ $datas->nom }}"> {{ $datas->nm_lookup }} {{ date('Y') }}</option>
                                            @else
                                                <option value="{{ $datas->id_param }} {{ $datas->nom }}"> {{ $datas->nm_lookup }}</option>
                                            @endif
                                        @endforeach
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
                            <div class="row sk_njop_nomor">
                                <div class="col-md-4">
                                    <label class="form-label no_sk_njop">Nomor SK NJOP <span class="col-red">*</span></label>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="no_sk_njop" id="no_sk_njop">
                                </div>
                            </div>

                            <div class="row sk_njop_tahun">
                                <div class="col-md-4">
                                    <label class="form-label tahun_njop">Tahun NJOP <span class="col-red">*</span></label>
                                </div>
                                <div class="col-md-2">
                                    <select id="tahun_njop" name="tahun_njop" class="form-control " onchange="pilih_tahun()">
                                        {{-- {{ $last= date('Y')-30 }}
                                        {{ $now = date('Y') }}

                                        @for ($i = $now; $i >= $last; $i--)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor --}}
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label jenis_transaksi">Harga transaksi / Nilai pasar / Nilai lelang<span class="col-red">*</span></label>
                                <!-- <small>( Diisi luas tanah dan atau bangunan yang haknya diperoleh ): </small><span class="col-red">*</span></label> -->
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
                            <tr>
                                <td colspan="4">
                                    <input type="checkbox" name="aphb-checkbox" id="aphb-checkbox" onchange="toggleAPHB()">
                                    <!-- <label for="aphb-checkbox">APHB (APW) Akta pembagian hak bersama atau akta pembagian waris</label> -->
                                    <label for="aphb-checkbox">APHB Akta pembagian hak bersama atau Waris Sebagian Hak (WSH)</label>
                                </td>
                            </tr>
                            <tr id="aphb-row" style="display: none;">
                                <td>Jenis APHB</td>
                                <td>
                                    <select width="250px" class="custom-select" id="jenis_aphb" name="jenis_aphb" onchange="hitungAPHB()">
                                        <!-- <option value="0" width="250px">Choose...</option> -->
                                        <option value="11001001" >-</option>
                                    </select>
                                </td>
                                <td>Nilai APHB (ex. 1/5)</td>
                                <td>
                                    <input type="text" class="text" id="nilai_aphb" onchange="hitung_aphb_awal()" name="nilai_aphb" maxlength="5">
                                </td>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-right">NJOP Setelah APHB </th>
                                <td>
                                    <div class="input-group m-b-0">
                                        <span class="input-group-addon">
                                            Rp.
                                        </span>
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="nilai_aphb_awal" id="nilai_aphb_awal" value="0,00" readonly>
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
                            <tr id="row_lelang" class="row_lelang" style="display: none;">
                                <td>
                                    Perhitungan DPP Berdasarkan
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <select width="250px" class="custom-select" id="lelang_select" name="lelang_select" onchange="togglelelang()">
                                        <option value="0" width="250px">Choose...</option>
                                        <option value="1" >Perhitungan Nilai Lelang</option>
                                        <option value="2" >Perhitungan NJOP Total</option>
                                    </select>
                                </td>
                            </tr>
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
                            <!-- <tr>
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
                                        <option value="11001001" >Perhitungan Diawal</option> -->
                                        <!-- <option value="11001002" >Perhitungan Diakhir</option> -->
                                    <!-- </select>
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
                            </tr> -->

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
                                                <input type="text" class="form-control formattedNumberField" name="npoptkp_bphtb" onchange = "hitung_npopkp()" id="npoptkp_bphtb"  >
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

                            <tr id="row_pembebasan103" class="row_pembebasan103_cl">
                                <td colspan="2">
                                    <input type="checkbox" class="bphtb_pembebasan103_cl" name="pembebasan103-checkbox" id="pembebasan103-checkbox" onchange="toggleAjukan()">
                                    <label for="pembebasan103-checkbox">Ajukan Pembebasan</label>
                                </td>
                            </tr>
                            <tr id="pergub-pembebasan" style="display: none;">
                                <td>
                                    Pilih Pergub
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <select width="150px" class="custom-select" id="pilih_pergub" name="pilih_pergub" onchange="pilihpergub()">
                                        <option value="" width="150px">Choose...</option>
                                        <option value="1" >Pergub 103 Tahun 2011 (Untuk Veteran, PNS, TNI/Polri, Pensiunan & Hak Baru Melalui Program Pemerintah)</option>
                                        <option value="2" >Pergub 23 Tahun 2023 (Untuk Rumah Tapak Dengan Nilai Perolehan Hak Pertama Kali Dengan Nilai Perolehan Objek Pajak Sampai Dengan 2M)</option>
                                    </select>
                                </td>
                            </tr>
                            <tr id="pembebasan103-row" style="display: none;">
                                <td>
                                    Persentase Pembebasan Pergub 103
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <select width="150px" class="custom-select" id="persentase_pembebasan103" name="persentase_pembebasan103" onchange="hitungPembebasan103()">
                                        <option value="0" width="150px">Choose...</option>
                                        <option value="75" >75%</option>
                                        <!-- <option value="100" >100%</option> -->
                                    </select>
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp.
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField" name="nilai_pembebasan_103" id="nilai_pembebasan_103"  readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr>
                            <!-- <tr id="row_pembebasan" class="row_pembebasan_cl" style="display: none;">
                                <td colspan='2'>
                                    <input type="checkbox" id="bphtb_pembebasan" class="bphtb_pembebasan_cl" name="bphtb_pembebasan" onchange="toggleAjukan()">
                                    <label for="bphtb_pembebasan">Ajukan Pengenaan 0% (Nol Persen) BPHTB untuk NPOP di bawah 2M  (Pergub 126/2017)</label>
                                </td>
                            </tr> -->
                            <tr id="pemotongan-row">
                                <td colspan="2">
                                    <input type="radio" id="tanpa-pemotongan-radio" name="pemotongan-radio-group" onchange="togglePemotongan()" checked>
                                    <label for="tanpa-pemotongan-radio">Tanpa Pemotongan</label>
                                    <!-- <input type="radio" id="pengenaan-radio" name="pemotongan-radio-group" onchange="togglePemotongan()" value="pengenaan">
                                    <label for="pengenaan-radio">Pengenaan</label> -->
                                </td>
                            </tr>
                            <tr id="penguranganMapping-row">
                                <td colspan="2">
                                    <input type="radio" id="pengurangan-radio" name="pemotongan-radio-group" onchange="togglePemotongan()" value="pengurangan">
                                    <label for="pengurangan-radio">Pengurangan</label>
                                </td>
                            </tr>
                            <tr id="pengenaan-row" style="display: none;">
                                <td>
                                Pengenaan 50% karena waris / hibah wasiat
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <select width="250px" class="custom-select" id="select_pengenaan" name="select_pengenaan" onchange="hitung_pengenaan()" readonly>
                                        <option value="" width="250px">Choose...</option>
                                        <option value="50,00" >Hibah Wasiat</option>
                                        <option value="50,00" >Waris</option>
                                        <!-- <option value="50,00" >pemberian Hak Kelola</option> -->
                                    </select>
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    Persentase
                                    &nbsp;&nbsp;
                                    <input type="text" class="text only-number" id="persentase_pengenaan" name="persentase_pengenaan" value="0,00" readonly> &nbsp; %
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
                                Bea Perolehan Hak atas Tanah dan Bangunan yang sudah dibayar sebelumnya
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp.
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField" name="bphtb_sudah_dibayar" id="bphtb_sudah_dibayar" value="0,00" readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                Bea Perolehan Hak atas Tanah dan Bangunan yang masih harus dibayar
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp.
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField" name="bphtb_masih_dibayar" id="bphtb_masih_dibayar" readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr>

                            <tr id="kondisi_kompensasi" style="display: none;">
                                <td>
                                Bea Perolehan Hak atas Tanah dan Bangunan yang masih harus dibayar <span class="col-red">*</span>
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp.
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField bphtb_masih_dibayar_cl" name="bphtb_masih_dibayar" id="bphtb_masih_dibayar" readonly>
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
                    <div id="penjual_mandatory_utama">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="control-label">
                                    <h3>Penjual</h3>
                                </label>
                                <!-- <div id="penjual_mandatory_utama"> -->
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
                                        <input type="text" class="form-control" name="nik_penjual" id="nik_penjual" onKeyPress="return isNumberKey(event);" maxlength=16>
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
                                        <input type="text" class="form-control" name="nama_penjual" id="nama_penjual" maxlength=100>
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
                                <!-- </div> -->

                                <!-- <div id="penjual_mandatory" style="display:none;">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label jenis_penjual2">Jenis Penjual </label>
                                    </div>
                                    <div class="col-md-6">
                                    <select class="custom-select" id="jenis_penjual2" name="jenis_penjual2">
                                        <option value="0">Choose...</option>
                                        {{--@foreach ($ref_jenis_penjual as $data)--}}
                                        {{--<option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>--}}
                                        {{--@endforeach--}}
                                        <option value="1" >PERORANGAN</option>
                                        <option value="2" >BADAN</option>
                                    </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nik_penjual2">NIK Penjual (Isi NPWP untuk Badan)</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nik_penjual2" id="nik_penjual2" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label npwp_penjual2">NPWP Penjual </label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="npwp_penjual2" id="npwp_penjual2" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nama_penjual2">Nama Penjual </label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nama_penjual2" id="nama_penjual2">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label alamat_penjual2">Alamat Penjual </label>
                                    </div>
                                    <div class="col-md-8">
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" id="alamat_penjual2" name="alamat_penjual2"></textarea>
                                    </div>
                                </div>
                                </div> -->
                            </div>

                        </div>
                    </div>
                    <div id="ppat-rename">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="control-label">
                                    <h3>PPAT</h3>
                                </label>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nik_ppat">NIK PPAT</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="hidden" class="form-control" name="nik_ppat" id="nik_ppat"
                                        onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label npwp_ppat">NPWP PPAT</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="hidden" class="form-control" name="npwp_ppat" id="npwp_ppat"
                                        onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nama_ppat">Nama PPAT</label>
                                        <span class="col-red require" style="display:none">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nama_ppat" id="nama_ppat">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- <div id="lelang_mandatory" style="display:none">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="control-label">
                                    <h3>PEJABAT LELANG</h3>
                                </label>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nama_pejabat_lelang">Nama Pejabat Lelang</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nama_pejabat_lelang" id="nama_pejabat_lelang"
                                                required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> --}}

                    <div id="pemberi_hibah_mandatory_utama" style="display:none;">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="control-label">
                                    <h3>Pemberi Hibah</h3>
                                </label>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label jenis_penjual">Jenis Pemberi Hibah <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                    <select class="custom-select" id="jenis_penjual2" name="jenis_penjual2">
                                        <option value="0">Choose...</option>
                                        @foreach ($ref_jenis_penjual as $data)
                                        <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
                                        @endforeach
                                    </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nik_penjual">NIK Pemberi Hibah (Isi NPWP untuk Badan)<span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nik_penjual2" id="nik_penjual2" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label npwp_penjual">NPWP Pemberi Hibah </label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="npwp_penjual2" id="npwp_penjual2" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nama_penjual">Nama Pemberi Hibah <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nama_penjual2" id="nama_penjual2" maxlength=100>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label alamat_penjual">Alamat Pemberi Hibah </label>
                                    </div>
                                    <div class="col-md-8">
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" id="alamat_penjual2" name="alamat_penjual2"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="tukar_menukar_mandatory_utama" style="display:none;">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="control-label">
                                    <h3>Pemegang Hak Sebelumnya</h3>
                                </label>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label jenis_penjual">Jenis Pemegang Hak Sebelumnya <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                    <select class="custom-select" id="jenis_penjual3" name="jenis_penjual3">
                                        <option value="0">Choose...</option>
                                        @foreach ($ref_jenis_penjual as $data)
                                        <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
                                        @endforeach
                                    </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nik_penjual">NIK Pemegang Hak Sebelumnya (Isi NPWP untuk Badan)<span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nik_penjual3" id="nik_penjual3" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label npwp_penjual">NPWP Pemegang Hak Sebelumnya <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="npwp_penjual3" id="npwp_penjual3" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nama_penjual">Nama Pemegang Hak Sebelumnya <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nama_penjual3" id="nama_penjual3" maxlength=100>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label alamat_penjual">Alamat Pemegang Hak Sebelumnya </label>
                                    </div>
                                    <div class="col-md-8">
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" id="alamat_penjual3" name="alamat_penjual3"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="pemberi_hibah_wasiat_mandatory_utama" style="display:none;">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="control-label">
                                    <h3>Pemberi Hibah Wasiat</h3>
                                </label>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label jenis_penjual">Jenis Pemberi Hibah Wasiat <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                    <select class="custom-select" id="jenis_penjual4" name="jenis_penjual4">
                                        <option value="0">Choose...</option>
                                        @foreach ($ref_jenis_penjual as $data)
                                        <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
                                        @endforeach
                                    </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nik_penjual">NIK Pemberi Hibah Wasiat (Isi NPWP untuk Badan)</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nik_penjual4" id="nik_penjual4" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label npwp_penjual">NPWP Pemberi Hibah Wasiat </label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="npwp_penjual4" id="npwp_penjual4" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nama_penjual">Nama Pemberi Hibah Wasiat <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nama_penjual4" id="nama_penjual4" maxlength=100>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label alamat_penjual">Alamat Pemberi Hibah Wasiat </label>
                                    </div>
                                    <div class="col-md-8">
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" id="alamat_penjual4" name="alamat_penjual4"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="waris_mandatory_utama" style="display:none;">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="control-label">
                                    <h3>Pewaris</h3>
                                </label>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label jenis_penjual">Jenis Pewaris <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                    <select class="custom-select" id="jenis_penjual5" name="jenis_penjual5">
                                        <option value="0">Choose...</option>
                                        @foreach ($ref_jenis_penjual as $data)
                                        <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
                                        @endforeach
                                    </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nik_penjual">NIK Pewaris (Isi NPWP untuk Badan)</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nik_penjual5" id="nik_penjual5" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label npwp_penjual">NPWP Pewaris </label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="npwp_penjual5" id="npwp_penjual5" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nama_penjual">Nama Pewaris <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nama_penjual5" id="nama_penjual5" maxlength=100>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label alamat_penjual">Alamat Pewaris </label>
                                    </div>
                                    <div class="col-md-8">
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" id="alamat_penjual5" name="alamat_penjual5"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="pemasukan_dalam_peseroan_mandatory_utama" style="display:none;">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="control-label">
                                    <h3>Pemegang Hak Sebelumnya</h3>
                                </label>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label jenis_penjual">Jenis Pemegang Hak Sebelumnya <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                    <select class="custom-select" id="jenis_penjual6" name="jenis_penjual6">
                                        <option value="0">Choose...</option>
                                        @foreach ($ref_jenis_penjual as $data)
                                        <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
                                        @endforeach
                                    </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nik_penjual">NIK Pemegang Hak Sebelumnya (Isi NPWP untuk Badan)<span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nik_penjual6" id="nik_penjual6" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label npwp_penjual">NPWP Pemegang Hak Sebelumnya</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="npwp_penjual6" id="npwp_penjual6" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nama_penjual">Nama Pemegang Hak Sebelumnya <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nama_penjual6" id="nama_penjual6" maxlength=100>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label alamat_penjual">Alamat Pemegang Hak Sebelumnya </label>
                                    </div>
                                    <div class="col-md-8">
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" id="alamat_penjual6" name="alamat_penjual6"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="pemisahan_hak_mandatory_utama" style="display:none;">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="control-label">
                                    <h3>Pemegang Hak Sebelumnya</h3>
                                </label>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label jenis_penjual">Jenis Pemegang Hak Sebelumnya <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                    <select class="custom-select" id="jenis_penjual7" name="jenis_penjual7">
                                        <option value="0">Choose...</option>
                                        @foreach ($ref_jenis_penjual as $data)
                                        <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
                                        @endforeach
                                    </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nik_penjual">NIK Pemegang Hak Sebelumnya (Isi NPWP untuk Badan)</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nik_penjual7" id="nik_penjual7" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label npwp_penjual">NPWP Pemegang Hak Sebelumnya</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="npwp_penjual7" id="npwp_penjual7" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nama_penjual">Nama Pemegang Hak Sebelumnya <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nama_penjual7" id="nama_penjual7" maxlength=100>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label alamat_penjual">Alamat Pemegang Hak Sebelumnya </label>
                                    </div>
                                    <div class="col-md-8">
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" id="alamat_penjual7" name="alamat_penjual7"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="pemberian_hak_baru_mandatory_utama" style="display:none;">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="control-label">
                                    <h3>Kantor Pertanahan </h3>
                                </label>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label jenis_penjual">Jenis Kantor Pertanahan  <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                    <select class="custom-select" id="jenis_penjual8" name="jenis_penjual8">
                                        <option value="0">Choose...</option>
                                        @foreach ($ref_jenis_penjual as $data)
                                        <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
                                        @endforeach
                                    </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nik_penjual">NIK Kantor Pertanahan  (Isi NPWP untuk Badan)</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nik_penjual8" id="nik_penjual8" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label npwp_penjual">NPWP Kantor Pertanahan </label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="npwp_penjual8" id="npwp_penjual8" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nama_penjual">Nama Kantor Pertanahan  <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nama_penjual8" id="nama_penjual8" maxlength=100>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label alamat_penjual">Alamat Kantor Pertanahan  </label>
                                    </div>
                                    <div class="col-md-8">
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" id="alamat_penjual8" name="alamat_penjual8"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="hadiah_mandatory_utama" style="display:none;">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="control-label">
                                    <h3>Pemberi Hadiah </h3>
                                </label>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label jenis_penjual">Jenis Pemberi Hadiah  <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                    <select class="custom-select" id="jenis_penjual9" name="jenis_penjual9">
                                        <option value="0">Choose...</option>
                                        @foreach ($ref_jenis_penjual as $data)
                                        <option value="{{ $data->id_param }} {{ $data->nom }}"> {{ $data->nm_lookup }}</option>
                                        @endforeach
                                    </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nik_penjual">NIK Pemberi Hadiah (Isi NPWP untuk Badan)</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nik_penjual9" id="nik_penjual9" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label npwp_penjual">NPWP Pemberi Hadiah </label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="npwp_penjual9" id="npwp_penjual9" onKeyPress="return isNumberKey(event);" maxlength=16>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nama_penjual">Nama Pemberi Hadiah <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nama_penjual9" id="nama_penjual9" maxlength=100>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label alamat_penjual">Alamat Pemberi Hadiah </label>
                                    </div>
                                    <div class="col-md-8">
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" id="alamat_penjual9" name="alamat_penjual9"></textarea>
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

                 <a class="btn btn-lg bg-red waves-effect"
                 href="{{ url('wp/objekpajak/bphtbv2') }}">KEMBALI</a>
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
                <img src="{{ asset('images/warning.png') }}"><br>
                <h3>Perhatian!</h3>
                <p>"Anda ingin membuat kode bayar?"</p>
            </div>
            <div class="modal-footer text-center-imp" style="text-align: center;">
                <a href="{{ url('wp/objekpajak/bphtbv2') }}"
                    class="btn bg-red col-white btn-link waves-effect">Tidak, nanti saja!</a>
                @if (!empty(Session::get('id_nopd')))
                    <a href="{{ url('wp/pembayaran/bphtbv2/kodebayarnew/') . '/' . Session::get('id_nopd') }}"
                        class="btn bg-green col-white btn-link waves-effect">Ya, buat kode bayar!</a>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Form Modal Pengenaan DKI -->
<div class="modal fade" id="form_pengenaan" role="dialog">
    <div class="modal-dialog modal-md" role="document" style="padding-top: 15%;">
        <div class="modal-content text-center">
            <div class="modal-body">
                <img src="{{ asset('images/warning.png') }}"><br>
                <h3>Perhatian!</h3>
                <p>"Domisili NIK Wajib Pajak Bukan DKI Jakarta"</p>
            </div>
            <div class="modal-footer text-center-imp" style="text-align: center;">
                <button class="btn btn-lg bg-red waves-effect" onclick='$("#form_pengenaan").modal("hide")'>OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal Pehitungan NJOP -->
<div class="modal fade" id="form_njop" role="dialog">
    <div class="modal-dialog modal-md" role="document" style="padding-top: 15%;">
        <div class="modal-content text-center">
            <div class="modal-body">
                <img src="{{ asset('images/warning.png') }}"><br>
                <h3>Perhatian!</h3>
                <p>"Nilai NJOP Total tidak boleh 0. Pastikan luas tanah / luas tanah bersama dan luas bangunan / luas bangunan bersama terisi dengan benar!"</p>
            </div>
            <div class="modal-footer text-center-imp" style="text-align: center;">
                <button class="btn btn-lg bg-red waves-effect" onclick='$("#form_njop").modal("hide")'>OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal Petunjuk Persyaratan -->
<div class="modal fade" id="form_petunjuk" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body text-center">
                <div class="owl-carousel">
                    <div class="item">
                        <img src="{{ asset('images/pop_up_bphtb/Design_BPHTB_Peraturan_Baru_NPOPTKP.png') }}" class="img-fluid" style="max-width: 100%; height: auto;">
                    </div>
                    <div class="item">
                        <img src="{{ asset('images/pop_up_bphtb/Design_BPHTB_Pembebasan_100.png') }}" class="img-fluid" style="max-width: 100%; height: auto;">
                    </div>
                    <div class="item">
                        <img src="{{ asset('images/pop_up_bphtb/Design_BPHTB_Pengurangan.png') }}" class="img-fluid" style="max-width: 100%; height: auto;">
                    </div>
                    <div class="item">
                        <img src="{{ asset('images/pop_up_bphtb/Design_BPHTB_BPHTB_Non_Terhutang.png') }}" class="img-fluid" style="max-width: 100%; height: auto;">
                    </div>
                    <div class="item">
                        <img src="{{ asset('images/pop_up_bphtb/Design_BPHTB_Pembebasan.png') }}" class="img-fluid" style="max-width: 100%; height: auto;">
                    </div>
                    <div class="item">
                        <img src="{{ asset('images/pop_up_bphtb/Design_BPHTB_Pelayanan_PTSL_New.png') }}" class="img-fluid" style="max-width: 100%; height: 80vh;">
                    </div>
                </div>
            </div>
            <div class="modal-footer text-center">
                <button type="button" class="btn bg-blue col-white btn-link waves-effect"
                    data-dismiss="modal">Ya, Saya Mengerti</button>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal Kondisi pergub -->
<div class="modal fade" id="form_pergub" role="dialog">
    <div class="modal-dialog modal-md" role="document" style="padding-top: 15%;">
        <div class="modal-content text-center">
            <div class="modal-body">
                <img src="{{ asset('images/warning.png') }}"><br>
                <h3>Perhatian!</h3>
                <p>"Anda Tidak Bisa Mengajukan Pembebasan Untuk Rumah Tapak Dengan Nilai Perolehan Hak Pertama Kali Dengan Nilai Perolehan Objek Pajak Sampai Dengan 2M, Silahkan Cek Inputan Luas Tanah/Bangunan dan Luas Tanah/Bangunan Bersama"</p>
            </div>
            <div class="modal-footer text-center-imp" style="text-align: center;">
                <button class="btn btn-lg bg-red waves-effect" onclick='$("#form_pergub").modal("hide")'>OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal Kondisi pergub 2M-->
<div class="modal fade" id="form_2M" role="dialog">
    <div class="modal-dialog modal-md" role="document" style="padding-top: 15%;">
        <div class="modal-content text-center">
            <div class="modal-body">
                <img src="{{ asset('images/warning.png') }}"><br>
                <h3>Perhatian!</h3>
                <p>"Anda Tidak Bisa Mengajukan Pembebasan Untuk Rumah Tapak Dengan Nilai Perolehan Hak Pertama Kali Dengan Nilai Perolehan Objek Pajak Sampai Dengan 2M, Dikarenakan Objek Pajak Lebih Dari 2M"</p>
            </div>
            <div class="modal-footer text-center-imp" style="text-align: center;">
                <button class="btn btn-lg bg-red waves-effect" onclick='$("#form_2M").modal("hide")'>OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal Kondisi cek perolehan-->
<div class="modal fade" id="form_perolehan" role="dialog">
    <div class="modal-dialog modal-md" role="document" style="padding-top: 15%;">
        <div class="modal-content text-center">
            <div class="modal-body">
                <img src="{{ asset('images/warning.png') }}"><br>
                <h3>Perhatian!</h3>
                <p>"Jenis Perolehan yang bisa mengajukan sebagai berikut: Jual Beli, Hibah, Hibah Wasiat, Waris, Pemberian Hak Baru, Pemberian Hak Baru sebagai kelanjutan pelepasan hak, Pemberian hak baru di luar pelepasan hak"</p>
            </div>
            <div class="modal-footer text-center-imp" style="text-align: center;">
                <button class="btn btn-lg bg-red waves-effect" onclick='$("#form_perolehan").modal("hide")'>OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal Kondisi APHB-->
<div class="modal fade" id="form_aphb" role="dialog">
    <div class="modal-dialog modal-md" role="document" style="padding-top: 15%;">
        <div class="modal-content text-center">
            <div class="modal-body">
                <img src="{{ asset('images/warning.png') }}"><br>
                <h3>Perhatian!</h3>
                <p>"Tanda '/' harus ada dalam nilai APHB atau Angka pembilang serta Angka penyebut tidak boleh kosong, Contoh (1/2, 3/4, 5/6)"</p>
            </div>
            <div class="modal-footer text-center-imp" style="text-align: center;">
                <button class="btn btn-lg bg-red waves-effect" onclick='$("#form_aphb").modal("hide")'>OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal Kondisi WNA -->
<div class="modal fade" id="form_wna" role="dialog">
    <div class="modal-dialog modal-md" role="document" style="padding-top: 15%;">
        <div class="modal-content text-center">
            <div class="modal-body">
                <img src="{{ asset('images/warning.png') }}"><br>
                <h3>Perhatian!</h3>
                <p>"Pendaftaran BPHTB untuk wajib pajak orang asing (WNA) tidak dapat dilanjutkan karena Nilai Perolehan Objek Pajak kurang dari 3M (Rumah Susun) atau 5M (Rumah Tapak),
                    sesuai dengan Keputusan Menteri Agraria dan Tata Ruang/Kepala Badan Pertanahan Nasional Republik Indonesia Nomor 1241/SK-HK.02/IX/2022 Tentang Perolehan dan Harga Rumah Tempat Tinggal/
                    Hunian untuk Orang Asing"</p>
            </div>
            <div class="modal-footer text-center-imp" style="text-align: center;">
                <button class="btn btn-lg bg-red waves-effect" onclick='$("#form_wna").modal("hide")'>OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal Kondisi Edit Subjek NIk-->
<div class="modal fade" id="form_subjek_nik" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-md" role="document" style="padding-top: 15%;">
        <div class="modal-content text-center">
            <div class="modal-body">
                <img src="{{ asset('images/warning.png') }}"><br>
                <h3>Perhatian!</h3>
                <p>"Email atau No. Handphone masih kosong, silahkan dilengkapi!"</p>
            </div>
            <div class="modal-footer text-center-imp" style="text-align: center;">
                <!-- <button class="btn btn-lg bg-red waves-effect" onclick="editForm(this, 'nik', '${data.nik}')">OK</button> -->
                <button id="editNikFormButton" class="btn btn-lg bg-red waves-effect" onclick="">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal Kondisi Edit Subjek NPWP-->
<div class="modal fade" id="form_subjek_npwp" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-md" role="document" style="padding-top: 15%;">
        <div class="modal-content text-center">
            <div class="modal-body">
                <img src="{{ asset('images/warning.png') }}"><br>
                <h3>Perhatian!</h3>
                <p>"Email atau No. Handphone masih kosong, silahkan dilengkapi!"</p>
            </div>
            <div class="modal-footer text-center-imp" style="text-align: center;">
                <!-- <button class="btn btn-lg bg-red waves-effect" onclick="editForm(this, 'nik', '${data.npwp}')">OK</button> -->
                <button id="editNpwpFormButton" class="btn btn-lg bg-red waves-effect" onclick="">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal Kondisi Edit Subjek NPWP-->
<div class="modal fade" id="form_jmlhTransaksi" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-md" role="document" style="padding-top: 15%;">
        <div class="modal-content text-center">
            <div class="modal-body">
                <img src="{{ asset('images/warning.png') }}"><br>
                <h3>Perhatian!</h3>
                <p>"Berdasarkan Perda nomor 1 tahun 2024, NPOPTKP anda 0 Rupiah dikarenakan perolehan bukan hak pertama!"</p>
            </div>
            <div class="modal-footer text-center-imp" style="text-align: center;">
                <!-- <button id="jmlhTransaksiButton" class="btn btn-lg bg-red waves-effect" onclick="">OK</button> -->
                <button class="btn btn-lg bg-red waves-effect" onclick='$("#form_jmlhTransaksi").modal("hide")'>OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal Kondisi Daftar Transaksi-->
<div class="modal fade" id="form_daftarTransaksi" role="dialog">
    <div class="modal-dialog modal-md" role="document" style="padding-top: 15%;">
        <div class="modal-content text-center">
            <div class="modal-body">
                <img src="{{ asset('images/warning.png') }}"><br>
                <h3>Perhatian!</h3>
                <p>"Berdasarkan Perda nomor 1 tahun 2024, NPOPTKP anda 0 Rupiah dikarenakan perolehan bukan hak pertama!"</p>
            </div>
            <div class="modal-footer text-center-imp" style="text-align: center;">
                <button class="btn btn-lg bg-red waves-effect" onclick='$("#form_daftarTransaksi").modal("hide")'>OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal Kondisi Tahun NJOP-->
<div class="modal fade" id="form_kondisi_thn_njop" role="dialog">
    <div class="modal-dialog modal-md" role="document" style="padding-top: 15%;">
        <div class="modal-content text-center">
            <div class="modal-body">
                <img src="{{ asset('images/warning.png') }}"><br>
                <h3>Perhatian!</h3>
                <p>"Nilai Perolehan Objek Pajak Tidak Kena Pajak ( NPOPTKP ) tidak sesuai dengan Tahun NJOP!"</p>
            </div>
            <div class="modal-footer text-center-imp" style="text-align: center;">
                <button class="btn btn-lg bg-red waves-effect" onclick='$("#form_kondisi_thn_njop").modal("hide")'>OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal Mapping Jenis Perolehan Pengurangan -->
<div class="modal fade" id="form_mapping_perolehan_pengurangan" role="dialog">
    <div class="modal-dialog modal-md" role="document" style="padding-top: 15%;">
        <div class="modal-content text-center">
            <div class="modal-body">
                <img src="{{ asset('images/warning.png') }}"><br>
                <h3><span class="col-red">Perhatian!</span></h3>
                <i>
                <div>WP dapat mengajukan permohonan :</div>
                <br>
                <div>* Pengurangan</div>
                <br>
                <div>* Pengenaan</div>
                <br>
                <div>* Pembebasan</div></i>
            </div>
            <div class="modal-footer text-center-imp" style="text-align: center;">
                <button class="btn btn-lg bg-red waves-effect" onclick='$("#form_mapping_perolehan_pengurangan").modal("hide")'>OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal Mapping Jenis Perolehan Pengenaan -->
<div class="modal fade" id="form_mapping_perolehan_pengenaan" role="dialog">
    <div class="modal-dialog modal-md" role="document" style="padding-top: 15%;">
        <div class="modal-content text-center">
            <div class="modal-body">
                <img src="{{ asset('images/warning.png') }}"><br>
                <h3><span class="col-red">Perhatian!</span></h3>
                <i>
                <div>WP dapat mengajukan permohonan :</div>
                <br>
                <div>* Pengenaan</div>
                <br>
                <div>* Pembebasan</div></i>
            </div>
            <div class="modal-footer text-center-imp" style="text-align: center;">
                <button class="btn btn-lg bg-red waves-effect" onclick='$("#form_mapping_perolehan_pengenaan").modal("hide")'>OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal Mapping Jenis Perolehan Pengenaan -->
<div class="modal fade" id="form_mapping_perolehan" role="dialog">
    <div class="modal-dialog modal-md" role="document" style="padding-top: 15%;">
        <div class="modal-content text-center">
            <div class="modal-body">
                <img src="{{ asset('images/warning.png') }}"><br>
                <h3><span class="col-red">Perhatian!</span></h3>
                <i>
                <div>WP dapat mengajukan permohonan :</div>
                <br>
                <div>* Pembebasan</div></i>
            </div>
            <div class="modal-footer text-center-imp" style="text-align: center;">
                <button class="btn btn-lg bg-red waves-effect" onclick='$("#form_mapping_perolehan").modal("hide")'>OK</button>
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
                            <div class="col-md-8">
                                <div class="row">
                                    @foreach ($ref_perkawinan as $ik => $vk)
                                        <div class="col-md-3">
                                            <input type="radio" id="status_perkawinan_wp{{$vk->id_param}}" name="status_perkawinan_wp" value="{{$vk->id_param}}" {{$ik == 0 ? "checked" : ""}} class="custom-control-input">
                                            <label class="custom-control-label" for="status_perkawinan_wp{{$vk->id_param}}" style="font-size: 89%;">{{$vk->nm_lookup}}</label>
                                        </div>
                                    @endforeach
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
                                <label class="form-label ktpel">NIK KTP-el WNA </label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" maxlength="16" id="ktpel" name="ktpel" >
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label niora">NIORA/No. KITAP </label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" maxlength="16" id="niora" name="niora" >
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label no_paspor">No. Paspor <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="no_paspor" name="no_paspor" required>
                            </div>
                        </div>
                        <br>

                        <!-- <div class="row">
                            <div class="col-md-4">
                                <label class="form-label tgl_akhir_paspor">Tanggal Akhir Paspor (DD-MM-YYYY) <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="date" class="form-control" id="tgl_akhir_paspor" name="tgl_akhir_paspor" required>
                            </div>
                        </div>
                        <br> -->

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
                                <label class="form-label prov_wp">Provinsi </label>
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
                                <label class="form-label prov_wp">Kabupaten/Kota </label>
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
                                <label class="form-label kecamatan_wp">Kecamatan </label>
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
                                <label class="form-label kelurahan_wp">Kelurahan </label>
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
                            <div class="col-md-8">
                                <div class="row">
                                    @foreach ($ref_perkawinan as $ik => $vk)
                                        <div class="col-md-3">
                                            <input type="radio" id="status_perkawinan_wp_asing{{$vk->id_param}}" name="status_perkawinan_wp_asing" value="{{$vk->id_param}}" {{$ik == 0 ? "checked" : ""}} class="custom-control-input">
                                            <label class="custom-control-label" for="status_perkawinan_wp_asing{{$vk->id_param}}" style="font-size: 89%;">{{$vk->nm_lookup}}</label>
                                        </div>
                                    @endforeach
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
                <h4 class="modal-title text-center">Pendaftaran Wajib Pajak Badan </h4>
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
                                {{-- <option value="0" selected>Choose...</option> --}}
                                {{-- <option value="2">BADAN</option> --}}
                                @foreach ($ref_kategori as $data)
                                    @if ($data->id_param == '90008002')
                                        <option value="{{ $data->id_param }}"> {{ $data->nm_lookup }}</option>
                                    @endif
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
                            <select class="custom-select" id="provinsi" name="provinsi" onchange="get_dati2_badan_new();">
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
                <button type="button" class="btn bg-blue col-white btn-link waves-effect" onclick="getLocalDataBadan();" >SIMPAN</button>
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
                            <div class="col-md-8">
                                <div class="row">
                                    @foreach ($ref_perkawinan as $ik => $vk)
                                        <div class="col-md-3">
                                            <input type="radio" id="status_perkawinan_wp_edit{{$vk->id_param}}" name="status_perkawinan_wp" value="{{$vk->id_param}}" {{$ik == 0 ? "checked" : ""}} class="custom-control-input">
                                            <label class="custom-control-label" for="status_perkawinan_wp_edit{{$vk->id_param}}" style="font-size: 89%;">{{$vk->nm_lookup}}</label>
                                        </div>
                                    @endforeach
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
                                <label class="form-label ktpel">NIK KTP-el WNA </label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" maxlength="16" id="ktpel_edit" name="ktpel_edit" >
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label niora">NIORA/No. KITAP </label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" maxlength="16" id="niora_edit" name="niora" >
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label no_paspor">No. Paspor <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="email" class="form-control" id="no_paspor_edit" name="no_paspor">
                            </div>
                        </div>
                        <br>
                        <!-- <div class="row">
                            <div class="col-md-4">
                                <label class="form-label tgl_akhir_paspor">Tanggal Akhir Paspor (DD-MM-YYYY) <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="date" class="form-control" id="tgl_akhir_paspor_edit" name="tgl_akhir_paspor_edit" required>
                            </div>
                        </div>
                        <br> -->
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
                            <div class="col-md-8">
                                <div class="row">
                                    @foreach ($ref_perkawinan as $ik => $vk)
                                        <div class="col-md-3">
                                            <input type="radio" id="status_perkawinan_wp_asing_edit{{$vk->id_param}}" name="status_perkawinan_wp_asing" value="{{$vk->id_param}}" {{$ik == 0 ? "checked" : ""}} class="custom-control-input">
                                            <label class="custom-control-label" for="status_perkawinan_wp_asing_edit{{$vk->id_param}}" style="font-size: 89%;">{{$vk->nm_lookup}}</label>
                                        </div>
                                    @endforeach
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
                        <div class="col-md-8">
                            <div class="row">
                                @foreach ($ref_perkawinan as $ik => $vk)
                                    <div class="col-md-3">
                                        <input type="radio" id="status_perkawinan_wp_edit{{$vk->id_param}}" name="status_perkawinan_wp" value="{{$vk->id_param}}" {{$ik == 0 ? "checked" : ""}} class="custom-control-input">
                                        <label class="custom-control-label" for="status_perkawinan_wp_edit{{$vk->id_param}}" style="font-size: 89%;">{{$vk->nm_lookup}}</label>
                                    </div>
                                @endforeach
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
                                {{-- <option value="0" selected>Choose...</option> --}}
                                {{-- <option value="2" selected>Badan</option> --}}
                                @foreach ($ref_kategori as $data)
                                    @if ($data->id_param == '90008002')
                                        <option value="{{ $data->id_param }}"> {{ $data->nm_lookup }}</option>
                                    @endif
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

                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
                <button type="button" class="btn bg-blue col-white btn-link waves-effect" onclick="getLocalDataBadanEdit();">SIMPAN</button>
            </div>
        </div>
    </div>
</div>
<input type='hidden' id="jumlah_transaksi"/>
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

    <script src="{{asset('template/multi')}}/js/owl.carousel.min.js"></script>

@if(!empty(Session::get('id_nopd')))
    <script type="text/javascript">
        $(document).ready(function(){
            $('#form_kode_bayar').modal("show");
            $('#form_petunjuk').modal("hide");
        });
    </script>
@else
    @if(Session::has('njop_total') && Session::has('non_objek'))
        @if(Session::get('njop_total') == '0' && Session::get('non_objek') == '2')
            <script type="text/javascript">
                $(document).ready(function(){
                    $('#form_njop').modal("show");
                    $('#form_petunjuk').modal("hide");
                });
            </script>
        @endif
    @elseif(Session::has('njop_total') && Session::has('bphtb_pembebasan'))
        @if(Session::get('njop_total') == '0' && Session::get('bphtb_pembebasan') == '1')
            <script type="text/javascript">
                $(document).ready(function(){
                    $('#form_njop').modal("show");
                    $('#form_petunjuk').modal("hide");
                });
            </script>
        @endif
    @elseif(Session::has('njop_total'))
        @if(Session::get('njop_total') == '0')
            <script type="text/javascript">
                $(document).ready(function(){
                    $('#form_njop').modal("show");
                    $('#form_petunjuk').modal("hide");
                });
            </script>
        @endif
    @else
    <script type="text/javascript">
        let nikPPAT = $('.nik_ppat').css('display','none');
        let npwpPPAT = $('.npwp_ppat').css('display','none');
        $('#form_petunjuk').modal("show");

        const ob = {
            center: true,
            items:1,
            loop:true,
            autoPlay:true,
            autoPlayTimeout:100,
            autoPlayHoverPause:true,
            navigation : true,
            navigationText : ['<i class="fa fa-angle-left fa-2x" aria-hidden="true"></i>','<i class="fa fa-angle-right fa-2x" aria-hidden="true"></i>'],
            responsiveClass:true,
            responsive:{
                0:{
                    items:1,
                    // nav:true
                },
                600:{
                    items:1,
                    // nav:false
                },
                1000:{
                    items:1,
                    // nav:true,
                    // loop:false
                }
            }
        };

        $('.owl-carousel').owlCarousel(ob);
    </script>
    @endif
@endif

<!-- @if(Session::has('cek_pengenaan') && Session::has('bphtb_pembebasan'))
    @if(Session::get('cek_pengenaan') == 'false' && Session::get('bphtb_pembebasan') == '1')
        <script type="text/javascript">
            $(document).ready(function(){
                $('#form_pengenaan').modal("show");
                $('#form_petunjuk').modal("hide");
            });
        </script>
    @endif
@endif -->
@if(Session::has('daftarTransaksi'))
    @if(Session::get('daftarTransaksi') == 'true')
        <script type="text/javascript">
            $(document).ready(function(){
                $('#form_daftarTransaksi').modal("show");
                $('#form_petunjuk').modal("hide");
            });
        </script>
    @endif
@endif
@if(Session::has('cek_thn_njop') && Session::has('npoptkp'))
    @if(Session::get('cek_thn_njop') == 'true' && Session::get('npoptkp') == '250000000')
        <script type="text/javascript">
            $(document).ready(function(){
                $('#form_kondisi_thn_njop').modal("show");
                $('#form_petunjuk').modal("hide");
            });
        </script>
    @endif
@elsif(Session::has('cek_thn_njop') && Session::has('npoptkp'))
    @if(Session::get('cek_thn_njop') == 'true' && Session::get('npoptkp') == '1000000000')
        <script type="text/javascript">
            $(document).ready(function(){
                $('#form_kondisi_thn_njop').modal("show");
                $('#form_petunjuk').modal("hide");
            });
        </script>
    @endif
@elsif(Session::has('cek_thn_njop') && Session::has('npoptkp'))
    @if(Session::get('cek_thn_njop') == 'false' && Session::get('npoptkp') == '80000000')
        <script type="text/javascript">
            $(document).ready(function(){
                $('#form_kondisi_thn_njop').modal("show");
                $('#form_petunjuk').modal("hide");
            });
        </script>
    @endif
@elsif(Session::has('cek_thn_njop') && Session::has('npoptkp'))
    @if(Session::get('cek_thn_njop') == 'false' && Session::get('npoptkp') == '350000000')
        <script type="text/javascript">
            $(document).ready(function(){
                $('#form_kondisi_thn_njop').modal("show");
                $('#form_petunjuk').modal("hide");
            });
        </script>
    @endif
@endif
@if(Session::has('cek_perolehan') && Session::has('pilih_pergub'))
    @if(Session::get('cek_perolehan') == 'false' && Session::get('pilih_pergub') == '2')
        <script type="text/javascript">
            $(document).ready(function(){
                $('#form_perolehan').modal("show");
                $('#form_petunjuk').modal("hide");
            });
        </script>
    @endif
@elseif(Session::has('cek_tanah_bangunan') && Session::has('pilih_pergub'))
    @if(Session::get('cek_tanah_bangunan') == 'true' && Session::get('pilih_pergub') == '2')
        <script type="text/javascript">
            $(document).ready(function(){
                $('#form_pergub').modal("show");
                $('#form_petunjuk').modal("hide");
            });
        </script>
    @endif
@elseif(Session::has('cek_tanah_bangunan_bersama') && Session::has('pilih_pergub'))
    @if(Session::get('cek_tanah_bangunan_bersama') == 'true' && Session::get('pilih_pergub') == '2')
        <script type="text/javascript">
            $(document).ready(function(){
                $('#form_pergub').modal("show");
                $('#form_petunjuk').modal("hide");
            });
        </script>
    @endif
@elseif(Session::has('cek_limit') && Session::has('pilih_pergub'))
    @if(Session::get('cek_limit') == 'true' && Session::get('pilih_pergub') == '2')
        <script type="text/javascript">
            $(document).ready(function(){
                $('#form_2M').modal("show");
                $('#form_petunjuk').modal("hide");
            });
        </script>
    @endif
@elseif(Session::has('kondisi_aphb_angka') && Session::has('kondisi_aphb_huruf'))
    @if(Session::get('kondisi_aphb_angka') == 'true' && Session::get('kondisi_aphb_huruf') == 'true')
        <script type="text/javascript">
            $(document).ready(function(){
                $('#form_aphb').modal("show");
                $('#form_petunjuk').modal("hide");
            });
        </script>
    @endif
@elseif(Session::has('cek_kondisi_wna'))
    @if(Session::get('cek_kondisi_wna') == 'true')
        <script type="text/javascript">
            $(document).ready(function(){
                $('#form_wna').modal("show");
                $('#form_petunjuk').modal("hide");
            });
        </script>
    @endif
@endif
    <script type="text/javascript">
        var identityResult;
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
                } else if (($('.jenis_hak_tanah option:selected').val() == "11003005 350000000") && ($(
                        '#select_pengenaan option:selected').text() == 'Waris')) {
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

    $(document).ready(function() {
        // Untuk Kondisi kompensasi
        //  $("#nilai_aphb_akhir, #bphtb_terhutang, #pengenaan_bphtb, #bphtb_sudah_dibayar, #jumlah-pengurangan, #nilai_pembebasan_103, #jenis_obj").on("input", function() {
        //     hitung_bhptb_bayar();
        // });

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
            // $('#bphtb_sudah_dibayar').val("0");
            $('#luas_njop_tanah_bersama').val("0");
            $('#luas_njop_bangunan_bersama').val("0");
        })

    function jenis_njopp(params) {
        var currentYear = new Date().getFullYear();
        var targetYear = 1998; //2013 sebelum
        currentYear = params.value == 11012002 ? currentYear : currentYear - 1;

            $('#tahun_njop').empty().selectpicker('refresh');
            for (var i = targetYear; i <= currentYear; i++) {
                $('#tahun_njop').append($('<option>', {
                    value: i,
                    text: i
                }));
            }
            $('#tahun_njop').selectpicker('refresh');
            $('#tahun_njop').val(currentYear).selectpicker('refresh');
        if (params.value == 11012002) {
            $('#no_sk_njop').prop('required',true);
            $('.sk_njop').show();
            $('.sk_njop_nomor').show();
            $('.sk_njop_tahun').show();
        } else {
            $('#no_sk_njop').prop('required',false);
            if (params.value == 11012003) {
                $('.sk_njop').show();
                $('.sk_njop_nomor').hide();
                $('.sk_njop_tahun').show();
            }else{
                $('.sk_njop').hide();
                $('.sk_njop_nomor').hide();
                $('.sk_njop_tahun').hide();
            }
        }
        status_bphtb();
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

        $('#ppat2').select2({
            placeholder: "Ketik Nama PPAT / Notaris",
            minimumInputLength: 2,
            allowClear: true,
            ajax: {
                url: "{{ url('/select_ppat_bpn') }}",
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

        // $('#nama_ppat').select2();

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
            jml_npoptkp();
        }

        function deleteRow(obj, type, niknpwp){
            $(obj).parents('tr').remove();
            delete listIdentitas[type][niknpwp];
            cekDataarr = cekDataarr.filter(item => item.nik !== niknpwp);

            let niksWithZeroTransactions = cekDataarr.filter(item => item.jumlahTransaksi === 0).map(item => item.nik);
            if (niksWithZeroTransactions.length === 0){
                niksWithZeroTransactions = cekDataarr.filter(item => item.jumlahTransaksi === 1).map(item => item.nik);
                }

                $('#nikwp').val(niksWithZeroTransactions[0]);
                var niwkpinput = $('#nikwp').val(niksWithZeroTransactions[0]);

            localStorage.setItem('ebphtb.listIdentitas', JSON.stringify(listIdentitas));

            if (type == 'nik'){

            if (cekDataarr.some(obj => obj.jumlahTransaksi === 0)) {
                cekData = 0;
                $('#jumlah_transaksi').val(cekData);
            } else {
                cekData = 1;
                $('#jumlah_transaksi').val(cekData);
            }
            checkDataWP('nik');
            jml_npoptkp();

            }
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
                <input type="hidden" name="identitas[${index}][niora]" value="${data.niora ?? ''}" readonly/>
                <input type="hidden" name="identitas[${index}][no_paspor]" value="${data.no_paspor ?? ''}" readonly/>
                <input type="hidden" name="identitas[${index}][tgl_akhir_paspor]" value="${data.tgl_akhir_paspor ?? ''}" readonly/>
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
        let niora = ''
        let nama = ''
        let alamat = '';
        let negara_asal = '';
        let no_paspor = '';
        let tgl_akhir_paspor = '';
        let npwp = '';
        // let regex = /^08\d{8,10}$/;
        let regex = /^08\d{8,11}$/;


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
            // status_perkawinan = $('#status_perkawinan_wp').val();
            status_perkawinan = $("input[name='status_perkawinan_wp']:checked").val();

        } else{
            nama_provinsi = $("#prov_wp_asing option:selected").text();
            nama_dati2 = $("#dati2_wp_asing option:selected").text();
            nama_kecamatan = $("#kecamatan_wp_asing option:selected").text();
            nama_kelurahan = $("#kelurahan_wp_asing option:selected").text();
            kebangsaan = $('#kebangsaan_wp2').val();
            nik = $('#ktpel').val();
            niora = $('#niora').val();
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
            tgl_akhir_paspor = $('#tgl_akhir_paspor').val();
            // status_perkawinan = $('#status_perkawinan_wp_asing').val();
            status_perkawinan = $("input[name='status_perkawinan_wp_asing']:checked").val();
        }


        if($('[name="kebangsaanwp"]:checked').val() == 90002001){
            if (nik == ""){
                swal("NIK tidak boleh kosong", "", "error");
                return;
            }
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
        if(kebangsaan != 90002002) {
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
            niora : niora,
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
            tgl_akhir_paspor : tgl_akhir_paspor,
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
            // console.log(identityResult);
            var similariry = similarityPercentage(identityResult.nama, $('#nama_wp_badan').val());
            // console.log('similariry is '+similariry);

            if (parseFloat(similariry) < 75) {
                swal('Nama yang anda masukan kurang sesuai dengan data NPWP', "", "error");
                return;
            }else{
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
                $('#form_daftar_npwp').modal('toggle');
            }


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
                        identityResult = data;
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

    var flag = false;
    var cekData = 0;
    let cekDataarr =[];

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

                if (data.valid == true){
                cekDataarr.push({ 'nik': data.nik, 'jumlahTransaksi': data.jumlahTransaksi });
                }else{
                    cekDataarr.push({ 'nik': $('#nikwp').val(), 'jumlahTransaksi': 0});
                }

                if (cekDataarr.some(obj => obj.jumlahTransaksi === 0)) {
                        cekData = 0;
                    } else {
                        cekData = 1;
                    }

                // console.log(data, "dari checkDataWP");
                var is_statuswp = $('input[name="statuswp"]:checked').val();
                if (data.valid){
                    console.log(data.status);
                    if (data.status == false) {
                        $('#'+type+'wp-error').html(data.message);
                        $('#'+type+'wp-error').show();
                    }else{
                        type = data.kd_jeniswp == '90008002' ? 'npwp' : 'nik';
                        // if(type == 'npwp'){
                        //     data.npwp = $(`#${type}wp`).val();
                        // }

                        if (data.email == null || data.email == '' || data.hp == null || data.hp == '') {
                            saveData(data, type);
                            generateIdentitas(type);
                            if(is_statuswp == '1') {
                                // editForm(this, 'nik', data.nik);
                                $('#form_subjek_nik').modal("show");
                                $('#editNikFormButton').attr('onclick', `editForm(this, 'nik', '${data.nik}')`);
                            } else {
                                // editForm(this, 'npwp', data.npwp);
                                $('#form_subjek_npwp').modal("show");
                                $('#editNpwpFormButton').attr('onclick', `editForm(this, 'npwp', '${data.npwp}')`);
                            }
                            // $('#editNikFormButton').data('nik', data.nik);
                            // $('#editNpwpFormButton').data('npwp', data.npwp);
                        } else {
                            saveData(data, type);
                            generateIdentitas(type);
                        }

                        if (data.jumlahTransaksi == 1) {
                            if (flag == false) {
                                $('#form_jmlhTransaksi').modal("show");
                                // $('#jmlhTransaksiButton').attr('onclick', `jmlhTransaksiForm('${data.jumlahTransaksi}')`);
                                // $('#jmlhTransaksiButton').attr('onclick', `jmlhTransaksiForm()`);
                                $('#jumlah_transaksi').val(data.jumlahTransaksi);
                                if (data.jumlahTransaksi == 1) {
                                    flag = false;
                                } else {
                                    flag = true;
                                }
                            } else {
                                $('#jumlah_transaksi').val(0);
                                flag = true;
                            }
                        } else {
                            $('#jumlah_transaksi').val(0);
                            flag = true;
                        }
                    }
                } else {
                    $('#jumlah_transaksi').val(0);
                    flag = true;
                    nikwp = $('#nikwp').val()

                    $('#cek_nik_wp').val(nikwp)
                    $('#ktpel').val(nikwp)

                    $('#form_daftar_'+type).modal("show")
                    $('#'+type+'wp-error').html(data.message);
                    $('#'+type+'wp-error').show();
                }
                $('#loadwp-'+((is_statuswp == '1') ? 'nik' : 'npwp')).hide()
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

        //Perhitungan
            function hitung_tanah() {
                var tanah = $("#luastanah").val() ? parseFloat(replaceCurrency($("#luastanah").val())) : 0;
                var njoptanah = $("#njoptanah").val() ? parseFloat(replaceCurrency($("#njoptanah").val())) : 0;
                var total= tanah * njoptanah;
                $("#luasnjoptanah").val(currency(total));
                if(total){
                    document.getElementById('luasnjoptanah').dispatchEvent(new Event('input'));
                    hitung_njop_pbb();
                    status_bphtb();
                    resetCekPembebasan103();
                    hitung_bhptb_bayar();
                    resetPilihPergub();
                    hidePilihPergub();
                }
            }

            function hitung_bangunan() {
                var bangunan = $("#luasbangunan").val() ? parseFloat(replaceCurrency($("#luasbangunan").val())) : 0;
                var njopbangunan = $("#njopbangunan").val() ? parseFloat(replaceCurrency($("#njopbangunan").val())) : 0;
                $("#luasnjopbangunan").val(currency(bangunan * njopbangunan));
                if(bangunan && njopbangunan){
                    document.getElementById('luasnjopbangunan').dispatchEvent(new Event('input'));
                    hitung_njop_pbb();
                    status_bphtb();
                    resetCekPembebasan103();
                    hitung_bhptb_bayar();
                    resetPilihPergub();
                    hidePilihPergub();
                }
            }

            function hitung_tanah_bersama() {
                var tanah = $("#luas_tanah_bersama").val() ? parseFloat(replaceCurrency($("#luas_tanah_bersama").val())) : 0;
                var njoptanah = $("#njop_tanah_bersama").val() ? parseFloat(replaceCurrency($("#njop_tanah_bersama").val())) : 0;
                $("#luas_njop_tanah_bersama").val(currency(tanah * njoptanah));
                if(tanah && njoptanah){
                    document.getElementById('luas_njop_tanah_bersama').dispatchEvent(new Event('input'));
                    hitung_njop_pbb();
                    status_bphtb();
                    resetCekPembebasan103();
                    hitung_bhptb_bayar();
                    resetPilihPergub();
                    hidePilihPergub();
                }
            }

            function hitung_bangunan_bersama() {
                var bangunan = $("#luas_bangunan_bersama").val() ? parseFloat(replaceCurrency($("#luas_bangunan_bersama").val())) : 0;
                var njopbangunan = $("#njop_bangunan_bersama").val() ? parseFloat(replaceCurrency($("#njop_bangunan_bersama").val())) : 0;
                $("#luas_njop_bangunan_bersama").val(currency(bangunan * njopbangunan));
                if(bangunan && njopbangunan){
                    document.getElementById('luas_njop_bangunan_bersama').dispatchEvent(new Event('input'));
                    hitung_njop_pbb();
                    status_bphtb();
                    resetCekPembebasan103();
                    hitung_bhptb_bayar();
                    resetPilihPergub();
                    hidePilihPergub();
                }
            }

            function hitung_njop_pbb() {
                console.log('hitung');
                var njoptanah = $("#luasnjoptanah").val() ? parseFloat(replaceCurrency($("#luasnjoptanah").val())) : 0;
                var njopbangunan = $("#luasnjopbangunan").val() ? parseFloat(replaceCurrency($("#luasnjopbangunan").val())) : 0;
                var njoptanahbersama = $("#luas_njop_tanah_bersama").val() ? parseFloat(replaceCurrency($("#luas_njop_tanah_bersama").val())) : 0;
                var njopbangunanbersama = $("#luas_njop_bangunan_bersama").val() ? parseFloat(replaceCurrency($("#luas_njop_bangunan_bersama").val())) : 0;
                $("#njoptotal").val(currency(njoptanah + njopbangunan + njoptanahbersama + njopbangunanbersama));
                document.getElementById('njoptotal').dispatchEvent(new Event('input'));
                hitung_dpp();
                is_pembebasan_njop_total();
                jml_npoptkp();
                hitung_bhptb_terutang();
                hitung_pengenaan();
            }

            function hitung_dpp() {
                var harga = $("#nilai_jenis_transaksi").val() ? parseFloat(replaceCurrency($("#nilai_jenis_transaksi").val())) : 0;
                var njoptotal = $("#njoptotal").val() ? parseFloat(replaceCurrency($("#njoptotal").val())) : 0;
                var jns_transaksi = $("#jenis_transaksi").val();
                var aphb = $("#nilai_aphb_awal").val() ? parseFloat(replaceCurrency($("#nilai_aphb_awal").val())) : 0;
                var isAPHB = $('#aphb-checkbox').is(':checked');
                // if(jns_transaksi == "NILAI LELANG"){
                //     $("#dpp_bphtb").val(currency(harga));
                // }else {
                var jenisObj = $('#jenis_obj option:selected').val();
                if(jenisObj == 1) {
                    var value_dpp = 0;
                    if(isAPHB) {
                        if (harga > aphb) {
                            value_dpp = harga;
                        } else {
                            value_dpp = aphb;
                        }
                    } else {
                        $("#jenis_aphb").val("0");
                        if (harga > njoptotal) {
                            value_dpp = harga;
                        } else {
                            value_dpp = njoptotal;
                        }
                    }
                } else {
                    var value_dpp = 0;
                    $("#jenis_aphb").val("0");
                }
                $("#dpp_bphtb").val(currency(value_dpp));
                // }
                document.getElementById('dpp_bphtb').dispatchEvent(new Event('input'));

                if(!isAPHB) {
                    hitung_aphb_awal();
                    hitung_bhptb_bayar();
                } else {
                    hitung_bhptb_bayar();
                }
                hitung_pembebasan_75();
                hitung_pembebasan_100();

                if($('#pengenaan-radio').prop('checked')){
                    resetPengenaan();
                    resetPengurangan();
                    // resetPembebasan103();
                    resetCekPembebasan103();
                    resetPilihPergub();
                    hidePembebasan103();
                    hidePengurangan();
                    hidePembebasan();
                    resetBPHTBDibayar();
                    $("bphtb_pembebasan").val(1);
                    hitung_pengenaan();
                } else if($('#pembebasan103-checkbox').prop('checked')){
                    resetPengenaan();
                    resetPengurangan();
                    hidePengurangan();
                    hidePembebasan();
                    resetBPHTBDibayar();
                    $("bphtb_pembebasan").val(2);
                }

                // Kondisi Pergub 126
                // var bphtb_pembebasan_style = document.getElementById('row_pembebasan').style;
                // let limit = 2000000000;

                // let jnsPerolehanPengenaan = ["11003001","11003003","11003004","11003005","11003015","11003016","11003017"];
                // let jnsPerolehanSelected = $('.jenis_hak_tanah option:selected').val();
                // jnsPerolehanSelected_arr = jnsPerolehanSelected.split(" ");

                // console.log('pembebasan :' + bphtb_pembebasan_style.display);
                // console.log('value :' + value_dpp);
                // console.log('perolehan :' + jnsPerolehanSelected_arr[0]);
                // if (value_dpp < limit && jnsPerolehanPengenaan.includes(jnsPerolehanSelected_arr[0]) ) {
                //     bphtb_pembebasan_style.display = 'table-row';
                //     $('#bphtb_pembebasan').val(1);
                // } else {
                //     bphtb_pembebasan_style.display = 'none';
                //     $('#bphtb_pembebasan').val(0);
                //     resetPembebasan();
                // }
            }

            function hitungAPHB(){
                var jenisAphb = $('#jenis_aphb option:selected').val();
                $("#nilai_aphb").val('');
                $('#nilai_aphb').focus();
                if (jenisAphb == '11001001') {
                    hitung_aphb_awal();
                } else if(jenisAphb == '11001002') {
                    hitung_aphb_akhir();
                } else{
                    resetAPHB();
                    resetPemotongan();
                    hitung_njop_pbb();
                }
            }

            function hitung_aphb_awal() {
                var jenisAphb = $('#jenis_aphb option:selected').val();
                var pembagi_aphb = $("#nilai_aphb").val();
                var isAPHB = $('#aphb-checkbox').is(':checked');
                var splitNilai = pembagi_aphb.split("/");

                if (splitNilai.length == 2) {
                    var angkaDepan = parseInt(splitNilai[0]);
                    var angkaBelakang = parseInt(splitNilai[1]);

                    if (angkaDepan == 0) {
                        swal("Perhatian", "Angka pembilang tidak boleh 0 atau kosong, contohnya (1/2, 2/3, 5/6)", "error");
                        $("#nilai_aphb").val("");
                        $('#aphb-checkbox').prop('checked', false);
                        $("#aphb-row").hide();
                    } else if(angkaBelakang == 0) {
                        swal("Perhatian", "Angka penyebut tidak boleh 0 atau kosong, contohnya (1/2, 2/3, 5/6)", "error");
                        $("#nilai_aphb").val("");
                        $('#aphb-checkbox').prop('checked', false);
                        $("#aphb-row").hide();
                    } else if (angkaDepan >= angkaBelakang) {
                        swal("Perhatian", "Angka pembilang harus lebih kecil dari angka penyebut, contohnya (1/2, 2/3, 5/6)", "error");
                        $("#nilai_aphb").val("");
                        $('#aphb-checkbox').prop('checked', false);
                        $("#aphb-row").hide();
                    }
                }

                var nilaiAphb = pembagi_aphb.length != 2 && pembagi_aphb ? eval(pembagi_aphb) : 0;
                var dpp = $("#dpp_bphtb").val() ? parseFloat(replaceCurrency($("#dpp_bphtb").val())) : 0;
                var njoptotal = $("#njoptotal").val() ? parseFloat(replaceCurrency($("#njoptotal").val())) : 0;

                var npopkp = $("#npopkp_bphtb").val() ? parseFloat(replaceCurrency($("#npopkp_bphtb").val())) : 0;
                if (jenisAphb == '11001001') {
                    $("#nilai_aphb_awal").val(currency( Math.ceil(njoptotal * nilaiAphb) ));
                    $("#nilai_aphb").val(pembagi_aphb);
                } else {
                    $("#nilai_aphb_awal").val(currency(0));
                    $("#nilai_aphb").val(pembagi_aphb);
                }

                document.getElementById('nilai_aphb_awal').dispatchEvent(new Event('input'));
                document.getElementById('nilai_aphb').dispatchEvent(new Event('input'));

                if(isAPHB) {
                    hitung_dpp();
                    hitung_npop();
                    hitung_aphb_akhir();
                    hitung_pengenaan();
                }
                hitung_npop();
                hitung_aphb_akhir();
                hitung_pengenaan();
            }

            function hitung_aphb_akhir() {
                var jenisAphb = $('#jenis_aphb option:selected').val();
                var pembagi_aphb = $("#nilai_aphb").val();
                var nilaiAphb = pembagi_aphb.length != 2 ? eval(pembagi_aphb) : 0;

                var npopkp = $("#npopkp_bphtb").val() ? parseFloat(clean_number($("#npopkp_bphtb").val())) : 0;
                var tarif = $("#tarif_bphtb").val() ? parseFloat(replaceCurrency($("#tarif_bphtb").val())) : 0;



                if (jenisAphb == '11001002') {
                    var dpp = $("#dpp_bphtb").val() ? parseFloat(replaceCurrency($("#dpp_bphtb").val())) : 0;
                    var npoptkp_bphtb = $('#npoptkp_bphtb').val() ? parseFloat(replaceCurrency($("#npoptkp_bphtb").val())) : 0;

                    $('#npop_bphtb').val(dpp);

                    $('#npopkp_bphtb').val(dpp - npoptkp_bphtb);
                    npopkp = $("#npopkp_bphtb").val() ? parseFloat(clean_number($("#npopkp_bphtb").val())) : 0;
                    tarif = $("#tarif_bphtb").val() ? parseFloat(replaceCurrency($("#tarif_bphtb").val())) : 0;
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
                hitung_npop();
                status_bphtb();
                displayPemotongan();
                displayPengurangan();
                resetCekPembebasan103();
                resetPilihPergub();
                hidePilihPergub();
                toggleAjukan();
            });

            function hitung_npop() {
                var dpp = $("#dpp_bphtb").val() ? parseFloat(replaceCurrency($("#dpp_bphtb").val())) : 0;
                var aphbAwal = $("#nilai_aphb_awal").val() ? parseFloat(replaceCurrency($("#nilai_aphb_awal").val())) : 0;

                if (aphbAwal > dpp) {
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

                let jenis_perolehan = $('.jenis_hak_tanah option:selected').val();
                jenis_perolehan_arr = jenis_perolehan.split(" ");

                var tahun_njop = $('#tahun_njop').val();
                var jns_njop = $('#jenis_njop').val();

                if ((jenis_perolehan_arr[0] == 11003004 || jenis_perolehan_arr[0] == 11003005) && cekData == 1 && (jns_njop == 11012001 || tahun_njop == 2024)) {
                    if (![0].includes(npoptkp)) {
                        status_bphtb();
                        swal("Perhatian", "NPOPTKP hanya diperbolehkan 0 ", "error");
                    } else {
                        if ((npop - npoptkp) < 0) {
                            $("#npopkp_bphtb").val(0);
                        } else {
                            $("#npopkp_bphtb").val(currency(npop - npoptkp));
                        }
                    }
                }else if ((jenis_perolehan_arr[0] == 11003004 || jenis_perolehan_arr[0] == 11003005) && jns_njop == 11012003) {
                    if (![0, 80000000, 350000000].includes(npoptkp)) {
                        status_bphtb();
                        swal("Perhatian", "NPOPTKP hanya diperbolehkan 0 / 80000000 / 350000000", "error");
                    } else {
                        if ((npop - npoptkp) < 0) {
                            $("#npopkp_bphtb").val(0);
                        } else {
                            $("#npopkp_bphtb").val(currency(npop - npoptkp));
                        }
                    }
                }else if ((jenis_perolehan_arr[0] == 11003004 || jenis_perolehan_arr[0] == 11003005) && jns_njop == 11012002 && tahun_njop < 2024) {
                    if (![0, 80000000, 350000000].includes(npoptkp)) {
                        status_bphtb();
                        swal("Perhatian", "NPOPTKP hanya diperbolehkan 0 / 80000000 / 350000000", "error");
                    } else {
                        if ((npop - npoptkp) < 0) {
                            $("#npopkp_bphtb").val(0);
                        } else {
                            $("#npopkp_bphtb").val(currency(npop - npoptkp));
                        }
                    }
                }
                else if (jenis_perolehan_arr[0] == 11003004 || jenis_perolehan_arr[0] == 11003005) {
                    if (![0, 80000000, 250000000, 350000000, 1000000000].includes(npoptkp)) {
                        status_bphtb();
                        swal("Perhatian", "NPOPTKP hanya diperbolehkan 0 / 80000000/ 250000000 / 350000000 / 1000000000", "error");
                    } else {
                        if ((npop - npoptkp) < 0) {
                            $("#npopkp_bphtb").val(0);
                        } else {
                            $("#npopkp_bphtb").val(currency(npop - npoptkp));
                        }
                    }
                }
                else if((jenis_perolehan_arr[0] != 11003004 || jenis_perolehan_arr[0] != 11003005) && cekData == 1 && (jns_njop == 11012001 || tahun_njop == 2024)){
                    if (![0].includes(npoptkp)) {
                        status_bphtb();
                        swal("Perhatian", "NPOPTKP hanya diperbolehkan 0 ", "error");
                    } else {
                        if ((npop - npoptkp) < 0) {
                            $("#npopkp_bphtb").val(0);
                        } else {
                            $("#npopkp_bphtb").val(currency(npop - npoptkp));
                        }
                    }
                }
                else if((jenis_perolehan_arr[0] != 11003004 || jenis_perolehan_arr[0] != 11003005) && jns_njop == 11012003){
                    if (![0, 80000000].includes(npoptkp)) {
                        status_bphtb();
                        swal("Perhatian", "NPOPTKP hanya diperbolehkan 0 / 80000000", "error");
                    } else {
                        if ((npop - npoptkp) < 0) {
                            $("#npopkp_bphtb").val(0);
                        } else {
                            $("#npopkp_bphtb").val(currency(npop - npoptkp));
                        }
                    }
                }
                else if((jenis_perolehan_arr[0] != 11003004 || jenis_perolehan_arr[0] != 11003005) && jns_njop == 11012002 && tahun_njop < 2024){
                    if (![0, 80000000].includes(npoptkp)) {
                        status_bphtb();
                        swal("Perhatian", "NPOPTKP hanya diperbolehkan 0 / 80000000", "error");
                    } else {
                        if ((npop - npoptkp) < 0) {
                            $("#npopkp_bphtb").val(0);
                        } else {
                            $("#npopkp_bphtb").val(currency(npop - npoptkp));
                        }
                    }
                }
                else {
                    if (![0, 80000000, 250000000].includes(npoptkp)) {
                        status_bphtb();
                        swal("Perhatian", "NPOPTKP hanya diperbolehkan 0 / 80000000 / 250000000", "error");
                    } else {
                        if ((npop - npoptkp) < 0) {
                            $("#npopkp_bphtb").val(0);
                        } else {
                            $("#npopkp_bphtb").val(currency(npop - npoptkp));
                        }
                    }
                }

                /*if (jenis_perolehan_arr[0] == 11003004 || jenis_perolehan_arr[0] == 11003005) {
                    if (![0, 250000000, 350000000, 1000000000].includes(npoptkp)) {
                        status_bphtb();
                        swal("Perhatian", "NPOPTKP hanya diperbolehkan 0 / 250000000 / 350000000 / 1000000000", "error");
                    } else {
                        if ((npop - npoptkp) < 0) {
                            $("#npopkp_bphtb").val(0);
                        } else {
                            $("#npopkp_bphtb").val(currency(npop - npoptkp));
                        }
                    }
                } else {
                    if (![0, 80000000, 250000000].includes(npoptkp)) {
                        status_bphtb();
                        swal("Perhatian", "NPOPTKP hanya diperbolehkan 0 / 80000000 / 250000000", "error");
                    } else {
                        if ((npop - npoptkp) < 0) {
                            $("#npopkp_bphtb").val(0);
                        } else {
                            $("#npopkp_bphtb").val(currency(npop - npoptkp));
                        }
                    }
                }*/

                document.getElementById('npopkp_bphtb').dispatchEvent(new Event('input'));

                // status_bphtb();
                hitung_bhptb_terutang();

                calculatePengurangan();
                hitung_aphb_akhir();
                hitung_pengenaan();
            }

            function hitung_bhptb_terutang() {
                //console.log('hitung_bhptb_terutang');
                var npopkp = $("#npopkp_bphtb").val() ? parseFloat(replaceCurrency($("#npopkp_bphtb").val())) : 0;
                var tarif = $("#tarif_bphtb").val() ? parseFloat(replaceCurrency($("#tarif_bphtb").val())) : 0;
                var aphbAkhir = $("#nilai_aphb_akhir").val() ? parseFloat(replaceCurrency($("#nilai_aphb_akhir").val())) : 0;
                if (aphbAkhir == 0) {
                    $("#bphtb_terhutang").val(currency( Math.ceil(npopkp * (tarif / 100))));
                    $("#bphtb_dibayar").val(currency( Math.ceil(npopkp * (tarif / 100))));
                    $("#bphtb_masih_dibayar").val(currency( Math.ceil(npopkp * (tarif / 100))));
                } else {
                    $("#bphtb_terhutang").val(currency(aphbAkhir));
                    $("#bphtb_dibayar").val(currency(aphbAkhir));
                    $("#bphtb_masih_dibayar").val(currency(aphbAkhir));
                }
                document.getElementById('bphtb_terhutang').dispatchEvent(new Event('input'));
                //hitung_pengenaan();
            }

            function hitung_pengenaan() {
                //console.log('hitung_pengenaan');

                // if ($('#pengenaan-row').css())
                if ($('#pengenaan-row').css("display") == 'table-row') {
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
            }

            function hitung_bhptb_bayar() {
                //console.log('hitung_bhptb_bayar');
                var aphbAkhir = $("#nilai_aphb_akhir").val() ? parseFloat(replaceCurrency($("#nilai_aphb_akhir").val())) : 0;
                var terutang = $("#bphtb_terhutang").val() ? parseFloat(replaceCurrency($("#bphtb_terhutang").val())) : 0;
                var pengenaan = $("#pengenaan_bphtb").val() ? parseFloat(replaceCurrency($("#pengenaan_bphtb").val())) : 0;
                var bphtbSudahBayar = $("#bphtb_sudah_dibayar").val() ? parseFloat(replaceCurrency($("#bphtb_sudah_dibayar").val())) : 0;
                var pengurangan = $("#jumlah-pengurangan").val() ? parseFloat(replaceCurrency($("#jumlah-pengurangan").val())) : 0;
                var pembebasan_103 = $("#nilai_pembebasan_103").val() ? parseFloat(replaceCurrency($("#nilai_pembebasan_103").val())) : 0;

                if (aphbAkhir == 0) {
                    $("#bphtb_dibayar").val(currency((terutang - pengenaan) - bphtbSudahBayar - pengurangan - pembebasan_103));
                    // if (bphtbSudahBayar != 0) {
                    //     hidePenguranganMapping();
                    //     hideCekPembebasan103();
                    //     hidePembebasan();
                    //     displayKompensasi();
                    //     $("#bphtb_dibayar").val(currency((terutang - pengenaan) - pengurangan - pembebasan_103));
                    // } else {
                    //     displayPenguranganMapping();
                    //     displayCekPembebasan103();
                    //     displayPembebasan();
                    //     hideKompensasi();
                    //     $("#bphtb_dibayar").val(currency((terutang - pengenaan) - bphtbSudahBayar - pengurangan - pembebasan_103));
                    // }
                    $("#bphtb_masih_dibayar").val(currency((terutang - pengenaan) - bphtbSudahBayar - pengurangan - pembebasan_103));
                } else {
                    $("#bphtb_dibayar").val(currency((aphbAkhir - pengenaan) - bphtbSudahBayar - pengurangan - pembebasan_103));
                }

                var final_calc = $("#bphtb_dibayar").val();
                var final_calc_bphtb_masih_dibayar = $("#bphtb_masih_dibayar").val();
                if (final_calc == "0,00" || final_calc == "0" || final_calc == 0 || final_calc_bphtb_masih_dibayar == "0,00" || final_calc_bphtb_masih_dibayar == "0" || final_calc_bphtb_masih_dibayar == 0) {
                    $("#status_sspd").val("SSPD NIHIL")
                } else {
                    $("#status_sspd").val("SSPD TERHUTANG")
                }
                document.getElementById('bphtb_dibayar').dispatchEvent(new Event('input'));
                document.getElementById('bphtb_masih_dibayar').dispatchEvent(new Event('input'));

                var jenisObj = $('#jenis_obj option:selected').val();

                if(jenisObj == 1) {
                    is_pembebasan();
                } else {
                    status_bphtb();
                }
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
                let jenis_perolehan = $('.jenis_hak_tanah option:selected').val();
                jenis_perolehan_arr = jenis_perolehan.split(" ");

                var jenisObj = $('#jenis_obj option:selected').val();

                if (jenisObj == 1) {
                    $("#status_sspd").val("SSPD TERHUTANG");
                    $('#jnshak').show();
                    $('#jnshak-non').hide();
                    displayPemotongan();
                    // displayPembebasan();
                    displayCekPembebasan103();
                    $('#jenis_hak_tanah').prop('required',true);
                    $('#jenis_hak_tanah_non').prop('required',false);

                    if(jenis_perolehan_arr[0] == 11003001 || jenis_perolehan_arr[0] == 11003003 || jenis_perolehan_arr[0] == 11003007 || jenis_perolehan_arr[0] == 11003015 || jenis_perolehan_arr[0] == 11003016 || jenis_perolehan_arr[0] == 11003017){
                        displayPenguranganMapping();
                    } else {
                        hidePenguranganMapping();
                    }

                    var tahun_njop = $('#tahun_njop').val();
                    //var jmlhTransaksi = $('#jumlah_transaksi').val();
                    var jmlhTransaksi = cekData;
                    var jns_njop = $('#jenis_njop').val();

                    /*if (tahun_njop == 2024 || jns_njop == 11012001) {
                        if (jmlhTransaksi == 1) {
                            $("#npoptkp_bphtb").val(0);
                        } else {
                            $("#npoptkp_bphtb").val(jenis_perolehan_arr[1]);
                        }
                    } else {
                        if (jenis_perolehan_arr[0] == 11003004 || jenis_perolehan_arr[0] == 11003005) {
                            $("#npoptkp_bphtb").val(350000000);
                        } else {
                            $("#npoptkp_bphtb").val(80000000);
                        }
                    }*/

                    if((tahun_njop > 2024 && (jns_njop != 11012001 || jns_njop != 11012003)) && (jenis_perolehan_arr[0] == 11003004 || jenis_perolehan_arr[0] == 11003005)){
                        if (jmlhTransaksi == 1) {
                            $("#npoptkp_bphtb").val(0);
                        } else {
                            $("#npoptkp_bphtb").val(1000000000);
                        }
                    }
                    else if((tahun_njop > 2024 && (jns_njop != 11012001 || jns_njop != 11012003)) && (jenis_perolehan_arr[0] != 11003004 || jenis_perolehan_arr[0] != 11003005)){
                        if (jmlhTransaksi == 1) {
                            $("#npoptkp_bphtb").val(0);
                        } else {
                            $("#npoptkp_bphtb").val(250000000);
                        }
                    }
                    else if (tahun_njop == 2024 || jns_njop == 11012001) {
                        if (jmlhTransaksi == 1) {
                            $("#npoptkp_bphtb").val(0);
                        } else {
                            $("#npoptkp_bphtb").val(jenis_perolehan_arr[1]);
                        }
                    } else {
                        if (jenis_perolehan_arr[0] == 11003004 || jenis_perolehan_arr[0] == 11003005) {
                            $("#npoptkp_bphtb").val(350000000);
                        } else {
                            $("#npoptkp_bphtb").val(80000000);
                        }
                    }

                    if($('[name="statuswp"]:checked').val() == 1) {
                        var nikwp = $('#nikwp').val();
                        if (nikwp) {
                            var data_local = JSON.parse(localStorage.getItem('ebphtb.listIdentitas'));
                            kebangsaan = data_local.nik[nikwp].kebangsaan;

                            if (kebangsaan == 90002002) {
                                hidePemotongan();
                                hidePenguranganMapping();
                                hideCekPembebasan103();
                            }
                        }
                    }

                    // var validasi_kebangsaan = $('#kebangsaan_wp2').val();
                    // if(validasi_kebangsaan == 90002002){
                    //     hidePemotongan();
                    //     hidePenguranganMapping();
                    //     hideCekPembebasan103();
                    // } else {
                    //     displayPemotongan();
                    //     displayPenguranganMapping();
                    //     displayCekPembebasan103();
                    // }
                } else{ //PENGENAAN jenis objek non objek
                    $("#status_sspd").val("SSPD NIHIL");
                    $('#jnshak-non').show();
                    $('#jnshak').hide();
                    $("#npoptkp_bphtb").val(0);
                    hidePemotongan();
                    hidePengurangan();
                    hidePenguranganMapping();
                    // hidePembebasan();
                    hidePembebasan103();
                    hideCekPembebasan103();
                    resetPemotongan();
                    $('#jenis_hak_tanah_non').prop('required',true);
                    $('#jenis_hak_tanah').prop('required',false);
                }

                document.getElementById('status_sspd').dispatchEvent(new Event('input'));
                document.getElementById('jenis_obj').readonly = true;
            }

            function pilih_tahun(){
                let jenis_perolehan = $('.jenis_hak_tanah option:selected').val();
                jenis_perolehan_arr = jenis_perolehan.split(" ");

                var tahun_njop = $('#tahun_njop').val();
                    var jmlhTransaksi = $('#jumlah_transaksi').val();
                    var jns_njop = $('#jenis_njop').val();
                    if (tahun_njop < 2024){
                        if (jenis_perolehan_arr[0] == 11003004 || jenis_perolehan_arr[0] == 11003005) {
                            $("#npoptkp_bphtb").val(350000000);
                        } else {
                            $("#npoptkp_bphtb").val(80000000);
                        }
                    }else{
                        jml_npoptkp();
                    }
            }

            function jml_npoptkp() {
                let jenis_perolehan = $('.jenis_hak_tanah option:selected').val();

                jenis_perolehan_arr = jenis_perolehan.split(" ");

                console.log(jenis_perolehan_arr[1]);
                console.log(jenis_perolehan_arr[0]);
                $("#persentase_pengenaan").prop('readonly', true);
                if(jenis_perolehan_arr[0] == 11003001){
                    $("#jenis_transaksi").val("HARGA TRANSAKSI");
                    $("#jenis_transaksi_lelang").val("BUKAN LELANG");
                    hidePengenaan();
                    hideCekLelang();
                    resetCekLelang();
                    $('#select_pengenaan').prop('required', false);
                } else if(jenis_perolehan_arr[0] == 11003008){
                    $("#jenis_transaksi").val("NILAI LELANG");
                    $("#jenis_transaksi_lelang").val("LELANG");
                    hidePengenaan();
                    // displayCekLelang();
                    $('#select_pengenaan').prop('required', false);
                } else if(jenis_perolehan_arr[0] == 11003005){
                    $("#jenis_transaksi").val("NILAI PASAR");
                    $("#jenis_transaksi_lelang").val("BUKAN LELANG");
                    displayPengenaan();
                    hideCekLelang();
                    resetCekLelang();
                    $("#pengenaan-radio").prop("checked", true);
                    $('#select_pengenaan').prop('required', false);
                    $('#pembebasan103-checkbox').click(function() {
                        if ($(this).is(':checked')) {
                            $('#select_pengenaan').prop('required', false);
                        } else {
                            $('#select_pengenaan').prop('required', true);
                        }
                    });

                    var options = document.getElementById("select_pengenaan").options;
                    var found = false;
                    for (var i = 0; i < options.length; i++) {
                        if (options[i].text == "Waris") {
                            found = true;
                            break;
                        }
                    }
                    if (!found) {
                        $('#select_pengenaan').empty();
                        $('#select_pengenaan').append(`<option value="50,00">Waris</option>`);
                        $('#select_pengenaan').selectpicker('refresh');
                    }
                    $("#persentase_pengenaan").val("50,00");
                    $("#persentase_pengenaan").prop('readonly', false);
                    hitung_pengenaan();
                } else if(jenis_perolehan_arr[0] == 11003004){

                    $("#jenis_transaksi").val("NILAI PASAR");
                    $("#jenis_transaksi_lelang").val("BUKAN LELANG");
                    displayPengenaan();
                    hideCekLelang();
                    resetCekLelang();
                    $("#pengenaan-radio").prop("checked", true);
                    $('#select_pengenaan').prop('required', false);
                    $('#pembebasan103-checkbox').click(function() {
                        if ($(this).is(':checked')) {
                            $('#select_pengenaan').prop('required', false);
                        } else {
                            $('#select_pengenaan').prop('required', true);
                        }
                    });

                    var options = document.getElementById("select_pengenaan").options;
                    console.log(options);
                    var found = false;
                    for (var i = 0; i < options.length; i++) {
                        if (options[i].text == "Hibah Wasiat") {
                            found = true;
                            break;
                        }
                    }
                    if (!found) {
                        $('#select_pengenaan').empty();
                        $('#select_pengenaan').append(`<option value="50,00">Hibah Wasiat</option>`);
                        $('#select_pengenaan').selectpicker('refresh');
                    }
                    $("#persentase_pengenaan").val("50,00");
                    $("#persentase_pengenaan").prop('readonly', false);
                    hitung_pengenaan();

                // if(jenis_perolehan_arr[0] == 11003005){
                //     $("#jenis_transaksi").val("NILAI PASAR");
                //     $("#jenis_transaksi_lelang").val("BUKAN LELANG");
                //     displayPengenaan();
                //     hideCekLelang();
                //     resetCekLelang();
                //     $("#pengenaan-radio").prop("checked", true);
                //     var options = document.getElementById("select_pengenaan").options;
                //     for (var i = 0; i < options.length; i++) {
                //         if (options[i].text == "Waris") {
                //             $('#select_pengenaan').empty();
                //             $('#select_pengenaan').selectpicker('refresh');
                //             $('#select_pengenaan').append(`<option value="50,00">Waris</option>`)
                //             $('#select_pengenaan').selectpicker('refresh');
                //             break;
                //         }
                //     }
                //     $("#persentase_pengenaan").val("50,00");
                //     $("#persentase_pengenaan").prop('readonly', false);
                //     hitung_pengenaan();
                // } else if(jenis_perolehan_arr[0] == 11003004){

                //     $("#jenis_transaksi").val("NILAI PASAR");
                //     $("#jenis_transaksi_lelang").val("BUKAN LELANG");
                //     displayPengenaan();
                //     hideCekLelang();
                //     resetCekLelang();
                //     $("#pengenaan-radio").prop("checked", true);
                //     var options = document.getElementById("select_pengenaan").options;
                //     console.log(options);
                //     for (var i = 0; i < options.length; i++) {
                //         if (options[i].text == "Hibah Wasiat") {
                //             $('#select_pengenaan').empty();
                //             $('#select_pengenaan').selectpicker('refresh');
                //             $('#select_pengenaan').append(`<option value="50,00">Hibah Wasiat</option>`)
                //             $('#select_pengenaan').selectpicker('refresh');
                //             break;
                //         }
                //     }
                //     $("#persentase_pengenaan").val("50,00");
                //     $("#persentase_pengenaan").prop('readonly', false);
                //     hitung_pengenaan();

                }else{
                    $("#jenis_transaksi").val("NILAI PASAR");
                    $("#jenis_transaksi_lelang").val("BUKAN LELANG");
                    hidePengenaan();
                    hideCekLelang();
                    resetCekLelang();
                    $('#select_pengenaan').prop('required', false);
                }

                // if(jenis_perolehan_arr[0] == 11003005 || jenis_perolehan_arr[0] == 11003015 || jenis_perolehan_arr[0] == 11003016 || jenis_perolehan_arr[0] == 11003017){
                //     $('#penjual_mandatory').show();
                //     $('#penjual_mandatory_utama').hide();
                // } else{
                //     $('#penjual_mandatory').hide();
                //     $('#penjual_mandatory_utama').show();
                // }

                // if(jenis_perolehan_arr[0] == 11003001 || jenis_perolehan_arr[0] == 11003018 || jenis_perolehan_arr[0] == 11003008){ // sebelum
                if(jenis_perolehan_arr[0] == 11003001 || jenis_perolehan_arr[0] == 11003018){
                    $('#penjual_mandatory_utama').show();
                    $('#pemberi_hibah_mandatory_utama').hide();
                    $('#tukar_menukar_mandatory_utama').hide();
                    $('#pemberi_hibah_wasiat_mandatory_utama').hide();
                    $('#waris_mandatory_utama').hide();
                    $('#pemasukan_dalam_peseroan_mandatory_utama').hide();
                    $('#pemisahan_hak_mandatory_utama').hide();
                    $('#pemberian_hak_baru_mandatory_utama').hide();
                    $('#hadiah_mandatory_utama').hide();
                    $('#ppat-rename').show();
                    $('#ppat-rename h3').text('PPAT');
                    $('#ppat-rename .nama_ppat').text('Nama PPAT');
                    $('#ppat-rename #nik_ppat').attr('value','0000000000000000');
                    $('#ppat-rename #npwp_ppat').attr('value','000000000000000');
                    $('.require').hide();
                }else if(jenis_perolehan_arr[0] == 11003008){
                    $('#penjual_mandatory_utama').show();
                    $('#pemberi_hibah_mandatory_utama').hide();
                    $('#tukar_menukar_mandatory_utama').hide();
                    $('#pemberi_hibah_wasiat_mandatory_utama').hide();
                    $('#waris_mandatory_utama').hide();
                    $('#pemasukan_dalam_peseroan_mandatory_utama').hide();
                    $('#pemisahan_hak_mandatory_utama').hide();
                    $('#pemberian_hak_baru_mandatory_utama').hide();
                    $('#hadiah_mandatory_utama').hide();
                    $('#ppat-rename h3').text('PEJABAT LELANG');
                    $('#ppat-rename .nama_ppat').text('Nama PEJABAT LELANG');
                    $('#ppat-rename #nik_ppat').attr('value','0000000000000000');
                    $('#ppat-rename #npwp_ppat').attr('value','0000000000000000');
                    $('#nama_ppat').attr('required', 'required');
                    $('.require').show();
                }else if (jenis_perolehan_arr[0] == 11003003) {
                    $('#pemberi_hibah_mandatory_utama').show();
                    $('#penjual_mandatory_utama').hide();
                    $('#tukar_menukar_mandatory_utama').hide();
                    $('#pemberi_hibah_wasiat_mandatory_utama').hide();
                    $('#waris_mandatory_utama').hide();
                    $('#pemasukan_dalam_peseroan_mandatory_utama').hide();
                    $('#pemisahan_hak_mandatory_utama').hide();
                    $('#pemberian_hak_baru_mandatory_utama').hide();
                    $('#hadiah_mandatory_utama').hide();
                     $('#ppat-rename h3').text('PPAT');
                    $('#ppat-rename .nama_ppat').text('Nama PPAT');
                    $('#ppat-rename #nik_ppat').attr('value','0000000000000000');
                    $('#ppat-rename #npwp_ppat').attr('value','000000000000000');
                    $('.require').hide();
                } else if (jenis_perolehan_arr[0] == 11003002 || jenis_perolehan_arr[0] == 11003010 || jenis_perolehan_arr[0] == 11003011 || jenis_perolehan_arr[0] == 11003012) {
                    $('#tukar_menukar_mandatory_utama').show();
                    $('#pemberi_hibah_mandatory_utama').hide();
                    $('#penjual_mandatory_utama').hide();
                    $('#pemberi_hibah_wasiat_mandatory_utama').hide();
                    $('#waris_mandatory_utama').hide();
                    $('#pemasukan_dalam_peseroan_mandatory_utama').hide();
                    $('#pemisahan_hak_mandatory_utama').hide();
                    $('#pemberian_hak_baru_mandatory_utama').hide();
                    $('#hadiah_mandatory_utama').hide();
                     $('#ppat-rename h3').text('PPAT');
                    $('#ppat-rename .nama_ppat').text('Nama PPAT');
                    $('#ppat-rename #nik_ppat').attr('value','0000000000000000');
                    $('#ppat-rename #npwp_ppat').attr('value','000000000000000');
                    $('.require').hide();
                } else if (jenis_perolehan_arr[0] == 11003004) {
                    $('#pemberi_hibah_wasiat_mandatory_utama').show();
                    $('#tukar_menukar_mandatory_utama').hide();
                    $('#pemberi_hibah_mandatory_utama').hide();
                    $('#penjual_mandatory_utama').hide();
                    $('#waris_mandatory_utama').hide();
                    $('#pemasukan_dalam_peseroan_mandatory_utama').hide();
                    $('#pemisahan_hak_mandatory_utama').hide();
                    $('#pemberian_hak_baru_mandatory_utama').hide();
                    $('#hadiah_mandatory_utama').hide();
                     $('#ppat-rename h3').text('PPAT');
                    $('#ppat-rename .nama_ppat').text('Nama PPAT');
                    $('#ppat-rename #nik_ppat').attr('value','0000000000000000');
                    $('#ppat-rename #npwp_ppat').attr('value','000000000000000');
                    $('.require').hide();
                } else if (jenis_perolehan_arr[0] == 11003005) {
                    $('#waris_mandatory_utama').show();
                    $('#pemberi_hibah_wasiat_mandatory_utama').hide();
                    $('#tukar_menukar_mandatory_utama').hide();
                    $('#pemberi_hibah_mandatory_utama').hide();
                    $('#penjual_mandatory_utama').hide();
                    $('#pemasukan_dalam_peseroan_mandatory_utama').hide();
                    $('#pemisahan_hak_mandatory_utama').hide();
                    $('#pemberian_hak_baru_mandatory_utama').hide();
                    $('#hadiah_mandatory_utama').hide();
                     $('#ppat-rename h3').text('PPAT');
                    $('#ppat-rename .nama_ppat').text('Nama PPAT');
                    $('#ppat-rename #nik_ppat').attr('value','0000000000000000');
                    $('#ppat-rename #npwp_ppat').attr('value','000000000000000');
                    $('.require').hide();
                } else if (jenis_perolehan_arr[0] == 11003006) {
                    $('#pemasukan_dalam_peseroan_mandatory_utama').show();
                    $('#waris_mandatory_utama').hide();
                    $('#pemberi_hibah_wasiat_mandatory_utama').hide();
                    $('#tukar_menukar_mandatory_utama').hide();
                    $('#pemberi_hibah_mandatory_utama').hide();
                    $('#penjual_mandatory_utama').hide();
                    $('#pemisahan_hak_mandatory_utama').hide();
                    $('#pemberian_hak_baru_mandatory_utama').hide();
                    $('#hadiah_mandatory_utama').hide();
                     $('#ppat-rename h3').text('PPAT');
                    $('#ppat-rename .nama_ppat').text('Nama PPAT');
                    $('#ppat-rename #nik_ppat').attr('value','0000000000000000');
                    $('#ppat-rename #npwp_ppat').attr('value','000000000000000');
                    $('.require').hide();
                } else if (jenis_perolehan_arr[0] == 11003007 || jenis_perolehan_arr[0] == 11003009) {
                    $('#pemisahan_hak_mandatory_utama').show();
                    $('#pemasukan_dalam_peseroan_mandatory_utama').hide();
                    $('#waris_mandatory_utama').hide();
                    $('#pemberi_hibah_wasiat_mandatory_utama').hide();
                    $('#tukar_menukar_mandatory_utama').hide();
                    $('#pemberi_hibah_mandatory_utama').hide();
                    $('#penjual_mandatory_utama').hide();
                    $('#pemberian_hak_baru_mandatory_utama').hide();
                    $('#hadiah_mandatory_utama').hide();
                     $('#ppat-rename h3').text('PPAT');
                    $('#ppat-rename .nama_ppat').text('Nama PPAT');
                    $('#ppat-rename #nik_ppat').attr('value','0000000000000000');
                    $('#ppat-rename #npwp_ppat').attr('value','000000000000000');
                    $('.require').hide();
                } else if (jenis_perolehan_arr[0] == 11003015 || jenis_perolehan_arr[0] == 11003016 || jenis_perolehan_arr[0] == 11003017) {
                    $('#pemberian_hak_baru_mandatory_utama').show();
                    $('#pemisahan_hak_mandatory_utama').hide();
                    $('#pemasukan_dalam_peseroan_mandatory_utama').hide();
                    $('#waris_mandatory_utama').hide();
                    $('#pemberi_hibah_wasiat_mandatory_utama').hide();
                    $('#tukar_menukar_mandatory_utama').hide();
                    $('#pemberi_hibah_mandatory_utama').hide();
                    $('#penjual_mandatory_utama').hide();
                    $('#hadiah_mandatory_utama').hide();
                    $('#ppat-rename h3').text('Kepala Kantor Pertanahan');
                    $('#ppat-rename .nama_ppat').text('Nama Kepala Kantor Pertanahan');
                    $('#ppat-rename #nik_ppat').attr('value','0000000000000000');
                    $('#ppat-rename #npwp_ppat').attr('value','000000000000000');
                    $('.require').hide();
                } else if (jenis_perolehan_arr[0] == 11003013) {
                    $('#hadiah_mandatory_utama').show();
                    $('#pemberian_hak_baru_mandatory_utama').hide();
                    $('#pemisahan_hak_mandatory_utama').hide();
                    $('#pemasukan_dalam_peseroan_mandatory_utama').hide();
                    $('#waris_mandatory_utama').hide();
                    $('#pemberi_hibah_wasiat_mandatory_utama').hide();
                    $('#tukar_menukar_mandatory_utama').hide();
                    $('#pemberi_hibah_mandatory_utama').hide();
                    $('#penjual_mandatory_utama').hide();
                     $('#ppat-rename h3').text('PPAT');
                    $('#ppat-rename .nama_ppat').text('Nama PPAT');
                    $('#ppat-rename #nik_ppat').attr('value','0000000000000000');
                    $('#ppat-rename #npwp_ppat').attr('value','000000000000000');
                    $('.require').hide();
                } else {
                    $('#penjual_mandatory_utama').hide();
                    $('#pemberi_hibah_mandatory_utama').hide();
                    $('#tukar_menukar_mandatory_utama').hide();
                    $('#pemberi_hibah_wasiat_mandatory_utama').hide();
                    $('#waris_mandatory_utama').hide();
                    $('#pemasukan_dalam_peseroan_mandatory_utama').hide();
                    $('#pemisahan_hak_mandatory_utama').hide();
                    $('#pemberian_hak_baru_mandatory_utama').hide();
                    $('#hadiah_mandatory_utama').hide();
                    $('#ppat-rename').hide();
                    // $('#ppat-rename h3').text('PPAT');
                    // $('#ppat-rename .nama_ppat').text('Nama PPAT');
                    // $('#ppat-rename #nik_ppat').attr('value','0000000000000000');
                    // $('#ppat-rename #npwp_ppat').attr('value','000000000000000');
                    // $('.require').hide();
                }

                // if(jenis_perolehan_arr[0] == 11003001 || jenis_perolehan_arr[0] == 11003003 || jenis_perolehan_arr[0] == 11003007){
                //     $('#form_mapping_perolehan_pengurangan').modal("show");
                // } else if(jenis_perolehan_arr[0] == 11003001 || jenis_perolehan_arr[0] == 11003003 || jenis_perolehan_arr[0] == 11003004 || jenis_perolehan_arr[0] == 11003005 || jenis_perolehan_arr[0] == 11003015 || jenis_perolehan_arr[0] == 11003016 || jenis_perolehan_arr[0] == 11003017){
                //     $('#form_mapping_perolehan_pengenaan').modal("show");
                // } else {
                //     $('#form_mapping_perolehan').modal("show");
                // }

                var tahun_njop = $('#tahun_njop').val();
                var jmlhTransaksi = $('#jumlah_transaksi').val();
                var jns_njop = $('#jenis_njop').val();

                // if (jmlhTransaksi != 0) {
                if (tahun_njop == 2024 || jns_njop == 11012001) {
                    if (jmlhTransaksi == 1) {
                        $("#npoptkp_bphtb").val(0);
                    } else {
                        $("#npoptkp_bphtb").val(jenis_perolehan_arr[1]);
                    }
                } else {
                    if (jenis_perolehan_arr[0] == 11003004 || jenis_perolehan_arr[0] == 11003005) {
                        $("#npoptkp_bphtb").val(350000000);
                    } else {
                        $("#npoptkp_bphtb").val(80000000);
                    }
                }
                // }
                hitung_npopkp();
                document.getElementById('jenis_transaksi').dispatchEvent(new Event('input'));
                document.getElementById('jenis_transaksi_lelang').dispatchEvent(new Event('input'));
                document.getElementById('npoptkp_bphtb').dispatchEvent(new Event('input'));

                is_pembebasan();
                status_bphtb();
                resetPemotongan();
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

    function get_dati2_badan_new() {
        var prov_wp = $('#provinsi').val();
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
    function get_kecamatan_badan_new() {
        var prov_wp = $('#provinsi').val();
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
        var prov_wp = $('#provinsi').val();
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

    //TODO
        function calculatePengurangan(){
            var terutang = $("#bphtb_terhutang").val() ? parseFloat(replaceCurrency($("#bphtb_terhutang").val())) : 0;
            var pengenaan = $("#pengenaan_bphtb").val() ? parseFloat(replaceCurrency($("#pengenaan_bphtb").val())) : 0;
            var bphtbSudahBayar = 0;
            var persen = $("#persentase-pengurangan").val() ? parseFloat(replaceCurrency($("#persentase-pengurangan").val())) : 0;
            var jumlahPengurangan = (terutang - pengenaan - bphtbSudahBayar) * persen / 100;
            // $('#jumlah-pengurangan').val(currency(jumlahPengurangan));
            $('#jumlah-pengurangan').val(currency( Math.ceil(jumlahPengurangan)));
            hitung_bhptb_bayar();
        }

        function is_pembebasan() {
            // var bphtb_pembebasan_style = document.getElementById('row_pembebasan').style;
            // let limit = 2000000000;
            // let value = parseInt($('#nilai_jenis_transaksi').val().replaceAll('.', ''), 10);
            // console.log(bphtb_pembebasan_style.display);

            // let jnsPerolehanPengenaan = ["11003001","11003003","11003004","11003005","11003015","11003016","11003017"];
            // let jnsPerolehanSelected = $('.jenis_hak_tanah option:selected').val();
            // jnsPerolehanSelected_arr = jnsPerolehanSelected.split(" ");

            // if (value < limit && jnsPerolehanPengenaan.includes(jnsPerolehanSelected_arr[0]) ) {
            //     bphtb_pembebasan_style.display = 'table-row';
            //     $('#bphtb_pembebasan').val(1);
            // } else {
            //     bphtb_pembebasan_style.display = 'none';
            //     $('#bphtb_pembebasan').val(0);
            //     document.getElementById("bphtb_pembebasan").checked = false;
            //     displayPemotongan();
            // }
        }

        function is_pembebasan_njop_total() {
            // var bphtb_pembebasan_style = document.getElementById('row_pembebasan').style;
            // let limit = 2000000000;
            // let value = parseInt($('#njoptotal').val().replaceAll('.', ''), 10);
            // console.log(bphtb_pembebasan_style.display);
            // if (value < limit) {
            //     bphtb_pembebasan_style.display = 'table-row';
            //     $('#bphtb_pembebasan').val(1);
            // } else {
            //     bphtb_pembebasan_style.display = 'none';
            //     $('#bphtb_pembebasan').val(0);
            // }
        }

        function toggleAjukan() {
            // var isAjukan = $('.bphtb_pembebasan_cl').prop('checked');
            var isAjukanPembebasan103 = $('.bphtb_pembebasan103_cl').prop('checked');
            let jenis_perolehan = $('.jenis_hak_tanah option:selected').val();
            jenis_perolehan_arr = jenis_perolehan.split(" ");
            $("#status_sspd").val("");
            $('#bphtb_dibayar').val("");
            $('#bphtb_masih_dibayar').val("");
            // $('#pengurangan-radio').val(""); // Set Uncheck
            $("#pengurangan-radio").prop("checked", false)
            $('#persentase-pengurangan').val(""); // Nolkan nilai pengurangan
            // if (isAjukan) {
            //     hidePemotongan();
            //     hidePengurangan();
            //     hidePembebasan103();
            //     hideCekPembebasan103();
            //     hidePenguranganMapping();
            //     hidePengenaan();
            //     resetPengenaan();
            //     $('#bphtb_dibayar').val(0);
            //     $("#status_sspd").val("SSPD NIHIL");
            //     $('#nilai_pembebasan_103').prop('required',false);
            // } else
            if ($('#pengurangan-radio').is(':checked')){
                hitung_bhptb_bayar();
                $("#status_sspd").val("SSPD TERHUTANG");
                displayPemotongan();
                displayPengurangan();
                displayPenguranganMapping();
                hidePembebasan103();
                hideCekPembebasan103();
                hidePengenaan();
                resetPengenaan();
                hidePilihPergub();
                resetPilihPergub();
                $('#nilai_pembebasan_103').prop('required',false);
            } else if (isAjukanPembebasan103){
                $('#pilih_pergub').prop('required',true);
                var pergub = $('#pilih_pergub option:selected').val();

                if(pergub == 1) {
                    $('#nilai_pembebasan_103').prop('required',true);
                } else if (pergub == 2) {
                    $('#nilai_pembebasan_103').prop('required',false);
                }

                var jenisPembebasan103 = $('#persentase_pembebasan103 option:selected').val();
                if(jenisPembebasan103 == '100'){
                    $('#bphtb_dibayar').val(0);
                    $('#bphtb_masih_dibayar').val(0);
                    $("#status_sspd").val("SSPD NIHIL");
                } else if (jenisPembebasan103 == '75'){
                    hitung_bhptb_bayar();
                    $("#status_sspd").val("SSPD TERHUTANG");
                }
                hidePemotongan();
                hidePengurangan();
                hidePembebasan();
                hidePenguranganMapping();
                // displayPembebasan103();
                displayPilihPergub();
                hidePengenaan();
                resetPengenaan();
            } else if(jenis_perolehan_arr[0] == 11003004 || jenis_perolehan_arr[0] == 11003005) {
                hitung_bhptb_bayar();
                $("#status_sspd").val("SSPD TERHUTANG");
                displayPemotongan();
                togglePemotongan();
                hidePembebasan103();
                displayCekPembebasan103();
                displayPengenaan();
                hitung_pengenaan();
                hidePilihPergub();
                resetPilihPergub();
                $('#nilai_pembebasan_103').prop('required',false);
            } else{
                hitung_bhptb_bayar();
                $("#status_sspd").val("SSPD TERHUTANG");
                displayPemotongan();
                togglePemotongan();
                hidePembebasan103();
                displayCekPembebasan103();
                displayPenguranganMapping();
                hidePilihPergub();
                resetPilihPergub();
                $('#nilai_pembebasan_103').prop('required',false);
            }
        }

        function togglelelang(){
            var isLelang = $('#lelang_select option:selected').val();
            var harga = $("#nilai_jenis_transaksi").val() ? parseFloat(replaceCurrency($("#nilai_jenis_transaksi").val())) : 0;
            var njoptotal = $("#njoptotal").val() ? parseFloat(replaceCurrency($("#njoptotal").val())) : 0;

            if (isLelang == '1') {
                $("#dpp_bphtb").val(currency(harga));
            } else if(isLelang == '2') {
                $("#dpp_bphtb").val(currency(njoptotal));
            } else if (harga > njoptotal && isLelang == '0') {
                $("#dpp_bphtb").val(currency(harga));
            } else if (harga < njoptotal && isLelang == '0') {
                $("#dpp_bphtb").val(currency(njoptotal));
            }

            document.getElementById('dpp_bphtb').dispatchEvent(new Event('input'));
            hitung_aphb_awal();
            hitung_bhptb_bayar();
        }

        function toggleAPHB(){
            var isAPHB = $('#aphb-checkbox').is(':checked');

            if(isAPHB){
                toggleAjukan();
                displayPemotongan();
                displayPengenaan();
                displayAPHBAkhir();
                displayAPHB();
                displayPenguranganMapping();
                // hidePemotongan();
            } else {
                toggleAjukan();
                displayPemotongan();
                displayPengenaan();
                hideAPHBAkhir();
                hideAPHB();
                displayCekPembebasan103();
                displayPenguranganMapping();
                // displayPemotongan();
            }

            resetAPHB();
            resetPemotongan();
            hitung_njop_pbb();
            toggleAjukan();
            displayPemotongan();
            displayCekPembebasan103();
            displayPenguranganMapping();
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
            // resetPembebasan103();
            resetCekPembebasan103();
            resetPembebasan();
            resetPilihPergub();
            hidePilihPergub();
            hidePembebasan103();
            // hidePengenaan();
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

        function displayPembebasan103(){
            $('#pembebasan103-row').css("display", "table-row");
            return true;
        }

        function hidePembebasan103(){
            $('#pembebasan103-row').css("display", "none");
        }

        function resetPembebasan103(){
            // $('#pembebasan103-checkbox').prop('checked', false);

            $('#persentase_pembebasan103 option:eq(0)').prop('selected', true);
            var text = $('#persentase_pembebasan103 option:selected').html();
            $('button[data-id="persentase_pembebasan103"] span.filter-option').html(text);

            var selectionList = $('button[data-id="persentase_pembebasan103"]')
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

            $('#nilai_pembebasan_103').val('');
        }

        function displayCekPembebasan103(){
            $('.row_pembebasan103_cl').css("display", "table-row");
            return true;
        }

        function hideCekPembebasan103(){
            $('.row_pembebasan103_cl').css("display", "none");
        }

        function resetCekPembebasan103(){
            $('#pembebasan103-checkbox').prop('checked', false);

            $('#persentase_pembebasan103 option:eq(0)').prop('selected', true);
            var text = $('#persentase_pembebasan103 option:selected').html();
            $('button[data-id="persentase_pembebasan103"] span.filter-option').html(text);

            var selectionList = $('button[data-id="persentase_pembebasan103"]')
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

            $('#nilai_pembebasan_103').val('');
        }

        function displayPengenaan(){
            $('#pengenaan-row').css("display", "table-row");
        }

        function hidePengenaan(){
            $('#pengenaan-row').css("display", "none");
            $('#persentase_pengenaan').val('');
            $('#pengenaan_bphtb').val('');
            hitung_aphb_akhir();
            // hitung_tanah();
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

        function displayPenguranganMapping(){
            $('#penguranganMapping-row').css("display", "table-row");
            return true;
        }

        function hidePenguranganMapping(){
            $('#penguranganMapping-row').css("display", "none");
        }

        function displayPembebasan() {
            $('.row_pembebasan_cl').css("display", "table-row");
            return true;
        }

        function hidePembebasan() {
            $('.row_pembebasan_cl').css("display", "none");
        }

        function resetPembebasan() {
            $('#bphtb_pembebasan').prop('checked', false); // Mereset checkbox

            var text = $('label[for="bphtb_pembebasan"]').html();
            $('button[data-id="bphtb_pembebasan"] span.filter-option').html(text);

            var selectionList = $('button[data-id="bphtb_pembebasan"]')
                .parent()
                .find('div.dropdown-menu.open ul[role="menu"] li');

            selectionList.each(function(i) {
                if (i === 0) {
                    $(this).addClass('selected');
                } else {
                    $(this).removeClass('selected');
                }
            });
        }

        function displayCekLelang(){
            $('.row_lelang').css("display", "table-row");
            return true;
        }

        function hideCekLelang(){
            $('.row_lelang').css("display", "none");
        }

        function displayKompensasi(){
            $('#kondisi_kompensasi').css("display", "table-row");
            return true;
        }

        function hideKompensasi(){
            $('#kondisi_kompensasi').css("display", "none");
        }

        function resetCekLelang(){
            $('#lelang_select option:eq(0)').prop('selected', true);
            var text = $('#lelang_select option:selected').html();
            $('button[data-id="lelang_select"] span.filter-option').html(text);

            var selectionList = $('button[data-id="lelang_select"]')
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

            hitung_dpp();
        }

        function resetBPHTBDibayar() {
            var pengenaan_rad = $('#pengenaan-radio').prop('checked');
            $("#bphtb_dibayar").val("");
            $("#bphtb_masih_dibayar").val("");
            $("#status_sspd").val("");
            if (pengenaan_rad) {
                displayPengenaan();
                $("#status_sspd").val("SSPD NIHIL");
                $("#bphtb_dibayar").val(0);
                $("#bphtb_masih_dibayar").val(0);
            }
        }

        function togglePemotongan(){
            var dpp_bphtb = $("#dpp_bphtb").val() ? parseFloat(replaceCurrency($("#dpp_bphtb").val())) : 0;

            if($('#pengenaan-radio').prop('checked')){
                console.log('pemotongan case 1');
                resetPengenaan();
                resetPengurangan();
                hidePengurangan();
                hidePembebasan();
                resetBPHTBDibayar();
                jml_npoptkp();
                hitung_bhptb_bayar();
                // resetPembebasan103();
                resetCekPembebasan103();
                hidePembebasan103();


                $("bphtb_pembebasan").val(1);
                document.getElementById("persentase-pengurangan").required = false;
            } else if($('#pengurangan-radio').is(':checked')){
                console.log('pemotongan case 2');

                resetPengenaan();
                resetPengurangan();
                var dis_pengurangan = displayPengurangan();
                hidePengenaan();
                // resetPembebasan103();
                resetCekPembebasan103();
                resetPilihPergub();
                hidePembebasan103();

                if (dis_pengurangan) {
                    if(dpp_bphtb < 2000000000){

                        $('.row_pembebasan_cl').css("display", "table-row");
                    }
                    $("#status_sspd").val("SSPD TERHUTANG");
                    document.getElementById("persentase-pengurangan").required = true;
                }
                hitung_bhptb_bayar();
            } else if($('#pembebasan103-checkbox').is(':checked')){
                console.log('pemotongan case 4');

                resetPengurangan();
                // var dis_pembebasan_103 = displayPembebasan103();
                var dis_pembebasan_103 = displayPilihPergub();
                hidePengenaan();
                hidePengurangan();

                $("bphtb_pembebasan").val(2);
            } else {
                console.log('pemotongan case 3');

                resetPemotongan();

                if(dpp_bphtb < 2000000000){
                    $('.row_pembebasan_cl').css("display", "table-row");
                }
                $("#status_sspd").val("SSPD TERHUTANG");
                document.getElementById("persentase-pengurangan").required = false;
                resetPengenaan();
                resetPengurangan();
                // resetPembebasan103();
                resetCekPembebasan103();

                resetBPHTBDibayar();
                jml_npoptkp();

                hitung_bhptb_bayar();
            }

        }

    function editForm(obj, type, niknpwp){
        if(type == 'nik'){
            $('#form_subjek_nik').modal("hide");
            data_local =  JSON.parse(localStorage.getItem('ebphtb.listIdentitas'));

            nama_wp = data_local.nik[niknpwp].nama;
            nik_wp = data_local.nik[niknpwp].nik;
            niora = data_local.nik[niknpwp].niora;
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
            tgl_akhir_paspor = data_local.nik[niknpwp].tgl_akhir_paspor;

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
                $('#status_perkawinan_wp_edit'+status_perkawinan).attr('checked', true);
                // if(status_perkawinan == 90001002){
                //     $('#status_perkawinan_wp2_edit').attr('checked', true);
                // }else{
                //     $('#status_perkawinan_wp_edit').attr('checked', true);
                // }

                if(kebangsaan == 90002002){
                    $('#kebangsaan_wp2_edit').attr('checked', true);
                }else{
                    $('#kebangsaan_wp_edit').attr('checked', true);
                }

                $('#form_edit_'+type).modal('show');
                $('#kebangsaan_asing_edit').hide();
                $('#kebangsaan_indo_edit').show();
            }else{ //ASING
                $('#ktpel_edit').val(nik_wp);
                $('#niora_edit').val(niora);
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
                $('#tgl_akhir_paspor_edit').val(tgl_akhir_paspor);
                $('#status_perkawinan_wp_asing_edit'+status_perkawinan).attr('checked', true);
                // if(status_perkawinan == 90001002){
                //     $('#status_perkawinan_wp2_asing_edit').attr('checked', true);
                // }else{
                //     $('#status_perkawinan_wp_asing_edit').attr('checked', true);
                // }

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
            $('#form_subjek_npwp').modal("hide");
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
        //penambahan cek data npwp dengan nama
        $.ajax({
            url: "{{url('checkDataPenjualBPHTB')}}",
            data: {
                _token: '{{ csrf_token() }}',
                id: npwp,
                nama: nama,
                type: 'npwp',
            },
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                var similariry = similarityPercentage(data.nama, $('#nama_wp_badan_edit').val());

                if (parseFloat(similariry) < 75) {
                    swal('Nama yang anda masukan kurang sesuai dengan data NPWP', "", "error");
                    return;
                }else{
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
                    $('#form_edit_npwp').modal('toggle');
                }
            },
            error: function(data) {
                $('#loadwp-'+type).hide();
                console.log(data);
            }
        });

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
        // let regex = /^08\d{8,10}$/;
        let regex = /^08\d{8,11}$/;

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
            nik = $('#ktpel_edit').val();
            niora = $('#niora_edit').val();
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
            tgl_akhir_paspor = $('#tgl_akhir_paspor_edit').val();
            status_perkawinan = $('#status_perkawinan_wp_asing_edit_hidden').val();
        }


        type = 'nik';


        if(kebangsaan == 90002001){
            if (nik == ""){
                swal("NIK tidak boleh kosong", "", "error");
                return;
            }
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
        if(kebangsaan != 90002002) {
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
            niora : niora,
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
            tgl_akhir_paspor : tgl_akhir_paspor,
            status_perkawinan : status_perkawinan,
        }, 'nik');

        generateIdentitas('nik');
    }

        function hitungPembebasan103(){
            var jenisPembebasan103 = $('#persentase_pembebasan103 option:selected').val();
            $("#nilai_pembebasan_103").val('');
            $('#nilai_pembebasan_103').focus();
            if (jenisPembebasan103 == '75') {
                hitung_pembebasan_75();
            } else if(jenisPembebasan103 == '100') {
                hitung_pembebasan_100();
            } else{
                resetPembebasan103();
                resetBPHTBDibayar();
                // $("#nilai_pembebasan_103").val(currency(0));
                // resetAPHB();
                // resetPemotongan();
                // hitung_njop_pbb();
            }
        }

        function hitung_pembebasan_75() {
            var jenisPembebasan103 = $('#persentase_pembebasan103 option:selected').val();
            var pembagi_aphb = $("#jenisPembebasan103").val();

            var terutang = $("#bphtb_terhutang").val() ? parseFloat(replaceCurrency($("#bphtb_terhutang").val())) : 0;
            var jumlahPembebasan103 = (terutang) * 75 / 100;

            if (jenisPembebasan103 == '75') {
                $('#nilai_pembebasan_103').val(currency( Math.ceil(jumlahPembebasan103)));
            }

            document.getElementById('nilai_pembebasan_103').dispatchEvent(new Event('input'));
            hitung_bhptb_bayar();
            hidePemotongan();
            hidePengurangan();
            hidePembebasan();
            hidePenguranganMapping();
        }

        function hitung_pembebasan_100() {
            var jenisPembebasan103 = $('#persentase_pembebasan103 option:selected').val();
            var pembagi_aphb = $("#jenisPembebasan103").val();

            var terutang = $("#bphtb_terhutang").val() ? parseFloat(replaceCurrency($("#bphtb_terhutang").val())) : 0;
            var jumlahPembebasan103 = (terutang) * 100 / 100;

            if (jenisPembebasan103 == '100') {
                $('#nilai_pembebasan_103').val(currency( Math.ceil(jumlahPembebasan103)));
            }

            document.getElementById('nilai_pembebasan_103').dispatchEvent(new Event('input'));
            hitung_bhptb_bayar();
        }

        function displayPilihPergub(){
            $('#pergub-pembebasan').css("display", "table-row");
            return true;
        }

        function hidePilihPergub(){
            $('#pergub-pembebasan').css("display", "none");
        }

        function resetPilihPergub(){
            $('#pilih_pergub option:eq(0)').prop('selected', true);
            $('#pilih_pergub').prop('required',false);
            var text = $('#pilih_pergub option:selected').html();
            $('button[data-id="pilih_pergub"] span.filter-option').html(text);

            var selectionList = $('button[data-id="pilih_pergub"]')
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

            $('#nilai_pembebasan_103').val('');
        }

        function pilihpergub(){
            var pergub = $('#pilih_pergub option:selected').val();

            if (pergub == '1') {
                displayPembebasan103();
                toggleAjukan();
            } else if(pergub == '2') {
                $('#bphtb_pembebasan').val(3);
                $('#bphtb_dibayar').val(0);
                $('#bphtb_masih_dibayar').val(0);
                $("#status_sspd").val("SSPD NIHIL");
                hidePembebasan103();
                resetPembebasan103();
            } else {
                hidePembebasan103();
                resetPembebasan103();
                toggleAjukan();
            }
        }

        //cek kesesuaian nama
        function stringComparingDist(str1, str2) {
            const m = str1.length;
            const n = str2.length;
            const matrix = Array.from({ length: m + 1 }, () => Array(n + 1).fill(0));

            for (let i = 0; i <= m; i++) {
                for (let j = 0; j <= n; j++) {
                    if (i === 0) {
                        matrix[i][j] = j;
                    } else if (j === 0) {
                        matrix[i][j] = i;
                    } else {
                        const cost = str1.charAt(i - 1) !== str2.charAt(j - 1) ? 1 : 0;
                        matrix[i][j] = Math.min(
                            matrix[i - 1][j] + 1,
                            matrix[i][j - 1] + 1,
                            matrix[i - 1][j - 1] + cost
                        );
                    }
                }
            }

            return matrix[m][n];
        }


        function similarityPercentage(str1, str2) {
            const distance = stringComparingDist(str1, str2);
            const maxLength = Math.max(str1.length, str2.length);
            const similarity = (1 - distance / maxLength) * 100;
            return similarity.toFixed(2);
        }

    </script>
@endpush
