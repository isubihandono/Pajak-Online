@extends('layouts.homebsbppat')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">PENDAFTARAN PERMOHONAN PENGENAAN 0% (PERGUB 126 TAHUN 2017)</h1>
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
                <form action="{{url('ppat/pelayanan/edit/pengenaan')}}" enctype="multipart/form-data" method="post" id="addbphtb">
                    @csrf

                    <!-- <div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Tanggal Register<span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="date" class="form-control" id="tgl_register" name="tgl_register">
                            </div>
                            
                            <div class="col-md-2">
                                <label for="">Tanggal SSPD<span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="date" class="form-control" id="tgl_sspd" name="tgl_sspd">
                            </div>
                        
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Nomor Buku Register<span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="no_register" name="no_register">
                            </div>

                            <div class="col-md-2">
                                <label for="">Nomor Form SSPD<span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="no_form_sspd" name="no_form_sspd">
                            </div>
                        </div>
                    </div>
                    
                    <hr>-->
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
                                    <!--<div class="col-md-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="statuswp" id="gridRadios2" value="2">
                                            <label class="form-check-label" for="gridRadios2">
                                            Badan
                                            </label>
                                        </div>
                                    </div> -->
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
                                            <input type="text" class="form-control" name="nikwp" id="nikwp" onKeyPress="return isNumberKey(event);" id="nikwp" placeholder="Nomor Induk Kependudukan (NIK) Wajib Pajak" required readonly>
                                            </div>
                                            <img src="{{asset('images/loads.gif')}}" id="loadwp-nik" style="display: none;">
                                            <label id="nikwp-error" class="error" for="nikwp" style="display: none;"></label>
                                        </div>
                                    </div>
                                    <!--<div class="col-sm-4">
                                        <div class="form-group">
                                            <button class="btn btn-primary waves-effect" type="button" onclick="checkDataWP('nik');">CARI</button>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                        </div>
        
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered" id="table-subjek" width="100%">
                                    <thead>
                                    <tr class="thead-light" style="background-color: lightgray">
                                        <th width="15%" style="text-align:center">NIK/NPWP</th>
                                        <th width="25%" style="text-align:center">Nama</th>
                                        <th width="50%" style="text-align:center">Alamat</th>
                                    </tr>
                                    </thead>
                                    <tbody id="niknpwpshow">
                                        <tr>
                                            <td class="column_name" data-column_name="nik"><input type="text" style="border:0;width:100%;text-align:center" name="nik_wp" value="{{$data_tmp->npwpd}}" readonly/></td>
                                            <td class="column_name" data-column_name="nama"><input type="text" style="border:0;width:100%;text-align:center" name="nm_wp" value="{{ $data_tmp->nama }}" readonly/></td>
                                            <td class="column_name" data-column_name="alamat"><input type="text" style="border:0;width:100%;text-align:center" name="alamat_wp" value="{{ $data_tmp->alamat }}" readonly/></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <input type="text" name="nama_penjual_ktp" id="nama_penjual_ktp" hidden>
                            <input type="text" name="alamat_penjual_ktp" id="alamat_penjual_ktp" hidden>
                        </div>

                    </div>
                 <hr>
                 <!-- Daftar Transaksi Subjek Pajak -->
                 <!--pengenaan 0% pergub 126 tahun 2017 atau keringanan pergub 60 tahun 2021 -->
                @if($tmp_reg->id_jenis_pelayanan_det == '1101800' || $tmp_reg->id_jenis_pelayanan_det == '1101702')
                <div class="form-group row">
                    <label class="col-md-12 control-label">
                        <h4><u>Daftar Transaksi Subjek Pajak</u></h4>
                    </label>
                </div>
                <table class="table table-bordered" id="table-trx" width="100%">
                    <tr class="thead-light">
                        <th width="5%" style="text-align:center">No</th>
                        <th width="15%" style="text-align:center">NOP PBB</th>
                        <th width="15%" style="text-align:center">Nama Objek Pajak</th>
                        <th width="10%" style="text-align:center">Tanggal SSPD</th>
                        <th width="10%" style="text-align:center">Jenis Perolehan</th>
                        <th width="30%" style="text-align:center">Alamat</th>
                        <th width="15%" style="text-align:center">Jumlah Pembayaran</th>
                    </tr>
                    <?php $no = 0;?>
                        @foreach ($daftarTransaksi as $key => $objek)
                            <tr>
                                <td style="text-align:center">{!! $no+1 !!}</td>
                                <td style="text-align:center">{!! $objek->nop_pbb?$objek->nop_pbb:'-'!!}</td>
                                <td style="text-align:center">{{ $objek->nama_op }}</td>
                                <td>{{ $objek->tgl_sspd?date('d-m-Y',strtotime($objek->tgl_sspd)):'-' }}</td>
                                <td>{{ $objek->kd_perolehan?$objek->kd_perolehan:'-' }}</td>
                                <td>{{ $objek->alamat_op }}</td>
                                <td style="text-align:right">{{number_format($objek->nilai_total_dibayar, 2, ',', '.')}}</td>
                            </tr>
                            <?php $no++?>
                        @endforeach
                </table>
                @else
                <?php $no = 0; ?>
                @endif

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
                                        <input type="text" class="form-control text-center" name="nop_objek" id="nop_objek" value="{{ $data_tmp->nop_pbb }}" onKeyPress="return isNumberKey(event);" id="nop_objek" placeholder="Nomor Objek Pajak (NOP) PBB" readonly>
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
                                <input type="text" class="form-control" name="kawasan" id="kawasan" readonly>
                            </div>
                        </div>
        
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label jalan">Jalan <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="jalan" id="jalan" readonly>
                            </div>
                        </div>
        
                        <div class="row clearfix">
                            <div class="col-xs-4">
                                <label class="form-label">Blok/No</label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="blok_objek" id="blok_objek" placeholder="Blok/No" maxlength=20 readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-4">
                                <label class="form-label">RT. <span class="col-red">*</span></label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="rtwp" id="rtwp" placeholder="RT." maxlength=3 readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-4">
                                <label class="form-label">RW. <span class="col-red">*</span></label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="rwwp" id="rwwp" placeholder="RW." maxlength=3 readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
        
                        <div class="row">
        
                            <div class="col-md-4">
                                <label class="form-label">Kabupaten/Kota <span class="col-red">*</span></label>
                            </div>

                            <div class="col-md-4">
                                <input type="text" class="form-control" id="kabupaten" name="kabupaten" readonly>
                            </div>
                        </div>
        
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Kecamatan <span class="col-red">*</span></label>
                            </div>

                            <div class="col-md-4">
                                <input type="text" class="form-control" id="kecamatan" name="kecamatan" readonly>
                                <input type="hidden" id="kdkecamatanop" name="kdkecamatanop" readonly>   
                                <input type="hidden" id="kddati2op" name="kddati2op" readonly>
                                <input type="hidden" id="kdkelurahanop" name="kdkelurahanop" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                            <label class="form-label">Kelurahan <span class="col-red">*</span></label>
                            </div>

                            <div class="col-md-4">
                                <input type="text" class="form-control" id="kelurahan" name="kelurahan" readonly>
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
                                <label class="form-label jenis">Jenis permohonan <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group">
                                    <select class="custom-select" id="jenis_obj" name="jenis_obj" onchange="status_bphtb()" readonly>
                                        <option selected value="{{ $data_tmp->id_jenis_objek}}" >
                                            @if($data_tmp->id_jenis_objek == 1)
                                                Objek Pajak 
                                            @elseif ($data_tmp->id_jenis_objek == 2)
                                                Bukan Objek Pajak
                                            @else 
                                                -
                                            @endif
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label jenis">Jenis perolehan hak atas tanah dan atau bangunan <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <select class="custom-select" id="jenis_hak_tanah" name="jenis_hak_tanah" readonly>
                                        <option selected value="{{ $jenis_perolehan->id_param}}">
                                            {{$jenis_perolehan->nm_lookup}}
                                        </option>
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
                                    <select class="custom-select" id="jenis_njop" name="jenis_njop" onchange='jenis_njopp(this)'>
                                        <option selected value="{{ $data_tmp->id_jenis_njop}}" >
                                            @if($data_tmp->id_jenis_njop == 11012001)
                                                SPPT Tahun Berjalan
                                            @elseif ($data_tmp->id_jenis_njop == 11012002)
                                                SK NJOP
                                            @else 
                                                -
                                            @endif
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
        
                        <div class="sk_njop">
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label no_sk_njop">Nomor SK NJOP <span class="col-red">*</span></label>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="no_sk_njop" id="no_sk_njop" value="{{$data_tmp->no_sk_njop}}" readonly>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label tahun_njop">Tahun NJOP <span class="col-red">*</span></label>
                                </div>
                                <div class="col-md-2">
                                    <select id="tahun_njop" name="tahun_njop" class="form-control ">
                                            <option value="{{ $data_tmp->tahun_njop }}">{{ $data_tmp->tahun_njop }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
        
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label jenis_transaksi">Harga transaksi / Nilai pasar <small>( Diisi luas tanah dan atau bangunan yang haknya diperoleh ): </small><span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-2">
                                <select class="custom-select" id="jenis_transaksi" name="jenis_transaksi" readonly>
                                    <option selected value="11011002" >HARGA TRANSAKSI</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <table>
                                    <tr>
                                        <td>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    Rp. 
                                                </span>
                                                <div class="form-line">
                                                    <input type="text" class="form-control formattedNumberField" name="nilai_jenis_transaksi" value="{{number_format($data_tmp->hrgtransaksi, 2, ',', '.')}}" id="nilai_jenis_transaksi" readonly>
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
                                            <input type="text" class="form-control formattedNumberField" name="luastanah" id="luastanah" onkeyup="hitung_tanah()" value="{{number_format($data_tmp->luas_bumi, 2, ',', '.')}}" placeholder="Luas Tanah" readonly>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <span class="input-group-addon">
                                            Rp. 
                                        </span>
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="njoptanah" id="njoptanah" onkeyup="hitung_tanah()" value="{{number_format($data_tmp->njopbumim2, 2, ',', '.')}}" placeholder="NJOP Tanah" readonly>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <span class="input-group-addon">
                                            Rp. 
                                        </span>
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="luasnjoptanah" id="luasnjoptanah" value="{{number_format($data_tmp->njopbumi, 2, ',', '.')}}" readonly>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Bangunan <span class="col-red">*</span></td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="luasbangunan" id="luasbangunan" onkeyup="hitung_bangunan()" value="{{number_format($data_tmp->luasbangunan, 2, ',', '.')}}" placeholder="Luas Bangunan" readonly>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <span class="input-group-addon">
                                            Rp. 
                                        </span>
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="njopbangunan" id="njopbangunan" value="{{number_format($data_tmp->njopbangunanm2, 2, ',', '.')}}" onkeyup="hitung_bangunan()" placeholder="NJOP Bangunan" readonly>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <span class="input-group-addon">
                                            Rp. 
                                        </span>
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="luasnjopbangunan" id="luasnjopbangunan" value="{{number_format($data_tmp->njopbangunan, 2, ',', '.')}}" readonly>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Tanah ( bumi ) Bersama <span class="col-red">*</span></td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="luas_tanah_bersama" id="luas_tanah_bersama" value="{{number_format($data_tmp->luasbumibersama, 2, ',', '.')}}" onkeyup="hitung_tanah_bersama()" placeholder="Luas Tanah Bersama" readonly>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <span class="input-group-addon">
                                            Rp. 
                                        </span>
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="njop_tanah_bersama" id="njop_tanah_bersama" value="{{number_format($data_tmp->njopbumibersamam2, 2, ',', '.')}}" onkeyup="hitung_tanah_bersama()" placeholder="NJOP Bangunan" readonly>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <span class="input-group-addon">
                                            Rp. 
                                        </span>
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="luas_njop_tanah_bersama" id="luas_njop_tanah_bersama" value="{{number_format($data_tmp->njopbumibersama, 2, ',', '.')}}" readonly>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Bangunan Bersama <span class="col-red">*</span></td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="luas_bangunan_bersama" id="luas_bangunan_bersama" value="{{number_format($data_tmp->luasbangunanbersama, 2, ',', '.')}}" onkeyup="hitung_bangunan_bersama()" placeholder="Luas Bangunan Bersama" readonly>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <span class="input-group-addon">
                                            Rp. 
                                        </span>
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="njop_bangunan_bersama" id="njop_bangunan_bersama" value="{{number_format($data_tmp->njopbangunanbersamam2, 2, ',', '.')}}" onkeyup="hitung_bangunan_bersama()" placeholder="NJOP Bangunan Bersama" readonly>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <span class="input-group-addon">
                                            Rp. 
                                        </span>
                                        <div class="form-line">
                                            <input type="text" class="form-control formattedNumberField" name="luas_njop_bangunan_bersama" id="luas_njop_bangunan_bersama" value="{{number_format($data_tmp->njopbangunanbersama, 2, ',', '.')}}" readonly>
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
                                            <input type="text" class="form-control formattedNumberField" name="njoptotal" id="njoptotal" value="{{number_format($data_tmp->njop_total, 2, ',', '.')}}" readonly>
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
                                    <select class="custom-select" id="jenis_transaksi_lelang" name="jenis_transaksi_lelang">
                                        <option selected value="11006001" >BUKAN LELANG</option>
                                    </select>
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
                                                <input type="text" class="form-control formattedNumberField" name="dpp_bphtb" id="dpp_bphtb" value="{{number_format($data_tmp->dpp, 2, ',', '.')}}" readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr>
                            <!--<tr>
                                <td colspan="2">
                                    <input type="checkbox" name="is-aphb" id="is-aphb" onclick="toggleAPHB()" readonly>
                                    <label for="is-aphb">APHB</label>
                                </td>
                            </tr>
                            <tr id="APHB-row" style="display: none;">
                                <td>
                                    jenis APHB
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <select width="250px" class="custom-select" id="jenis_aphb" name="jenis_aphb">
                                        <option value="0" width="250px">Choose...</option>
                                        <option value="1" >Perhitungan Diawal</option>
                                        <option value="2" >Perhitungan Diakhir</option>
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
                                                <input type="text" class="form-control formattedNumberField" name="npop_bphtb" id="npop_bphtb" value="{{number_format($data_tmp->npop, 2, ',', '.')}}" readonly>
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
                                                <input type="text" class="form-control formattedNumberField" name="npoptkp_bphtb" value="{{number_format($data_tmp->npoptkp, 2, ',', '.')}}" onkeyup = "hitung_npopkp()" id="npoptkp_bphtb"  >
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
                                                <input type="text" class="form-control formattedNumberField" name="npopkp_bphtb" id="npopkp_bphtb" value="{{number_format($data_tmp->npopkp, 2, ',', '.')}}" readonly>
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
                                                <input type="text" class="form-control formattedNumberField" name="tarif_bphtb" id="tarif_bphtb" value="{{number_format($data_tmp->tarif, 2, ',', '.')}}" onkeyup = "hitung_aphb_akhir()" readonly>
                                            </div>
                                            <span class="input-group-addon">    
                                                %   
                                            </span>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                Nilai APHB Jika Dihitung akhir <span class="col-red">*</span>
                                </td>
                                <td width="20%">
                                    <div class="input-group m-b-0">
                                            <span class="input-group-addon">
                                                Rp. 
                                            </span>
                                            <div class="form-line">
                                                <input type="text" class="form-control formattedNumberField" name="nilai_aphb_akhir" id="nilai_aphb_akhir" readonly>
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
                                                <input type="text" class="form-control formattedNumberField" name="bphtb_terhutang" id="bphtb_terhutang" value="{{number_format($data_tmp->bphtb_terutang, 2, ',', '.')}}" readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr>

                            <!-- <tr>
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

                            <!--<tr id="row_pembebasan" style="display: none;">
                                <td colspan='2'>
                                    <input type="checkbox" id="bphtb_pembebasan" name="bphtb_pembebasan" value="2">
                                    <label for="bphtb_pembebasan">Ajukan Pembebasan Pajak untuk NJOP di bawah 2M</label>
                                </td>
                            </tr> -->

                            <!-- <tr id="pengurangan-row">
                                 <td colspan='2'>
                                    Jenis Pajak
                                    &nbsp;&nbsp; &nbsp;&nbsp;&nbsp;
                                    <select width="2J0px" Pajakcustom-select" id="jenis_setoran" name="jenis_setoran">
                                        <option value="0" width="250px">Choose...</option>
                                        <option value="1" >Pajak Pengurangan</option>
                                        <option value="2" >Pajak Pembebasan</option>
                                        <option value="2" >Pajak Keringanan</option>
                                    </select>
                                </td> -->
                                <!--<td>
                                    <table>
                                        <tr>
                                            <td>
                                                <input type="checkbox" id="pengurangan-checkbox" name="pengurangan-checkbox" onclick="togglePersentasePenguranganField()">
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
                            </tr>
                            
                            <tr>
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
                                                <input type="text" class="form-control formattedNumberField" name="bphtb_dibayar" id="bphtb_dibayar" value="{{number_format($data_tmp->bphtb_harus_dibayar_sspd, 2, ',', '.')}}" readonly>
                                            </div>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                Status SSPD <span class="col-red">*</span>
                                </td>
                                <td width="20%">
                                    <input type="text" class="form-control formattedNumberField" name="status_sspd" id="status_sspd" readonly>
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
                                        <label class="form-label jenis_penjual">Jenis Penjual</label>
                                    </div>
                                    <div class="col-md-6">
                                    <select class="custom-select" id="jenis_penjual" name="jenis_penjual">
                                        <option selected value="{{ $data_tmp->id_jenis_penjual}}" >
                                            @if($data_tmp->id_jenis_penjual == 11010001)
                                                PERORANGAN
                                            @elseif ($data_tmp->id_jenis_penjual == 11010002)
                                                BADAN
                                            @else 
                                                -
                                            @endif
                                        </option>
                                    </select>
                                    </div>
                                </div>
        
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nik_penjual">NIK Penjual</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nik_penjual" id="nik_penjual" value="{{$data_tmp->nik_penjual}}" readonly>
                                    </div>
                                </div>
        
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label npwp_penjual">NPWP Penjual</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="npwp_penjual" id="npwp_penjual" value="{{$data_tmp->npwp_penjual}}" readonly>
                                    </div>
                                </div>
        
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nama_penjual">Nama Penjual</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nama_penjual" id="nama_penjual" value="{{$data_tmp->nama_penjual}}" readonly>
                                    </div>
                                </div>
        
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label alamat_penjual">Alamat Penjual</label>
                                    </div>
                                    <div class="col-md-8">
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" id="alamat_penjual" name="alamat_penjual" readonly>{{$data_tmp->alamat_penjual}}</textarea>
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
                                        <input type="text" class="form-control" name="nik_ppat" id="nik_ppat" value="{{$data_tmp->nik_ppat}}" readonly>
                                    </div>
                                </div>
        
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label npwp_ppat">NPWP PPAT</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="npwp_ppat" id="npwp_ppat" value="{{$data_tmp->npwp_ppat}}" readonly>
                                    </div>
                                </div>
        
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label nama_ppat">Nama PPAT</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nama_ppat" id="nama_ppat" value="{{$data_tmp->nama_ppat}}" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                 <hr>
                 <h4>DOKUMEN PENDUKUNG</h4>
                 <h5><span class="col-red">Perhatian :</span><h5>
                 <i>
                 <div>* File yang di input tidak boleh lebih dari 3MB</div>
                 <div>* File yang di input harus berformat (JPG, JPEG, PNG, PDF)</div></i>
                 <br>
                    <input type="text" id="id_nopd" name="id_nopd" value="{{$data_tmp->id_nopd}}" style="display:none">
                    <hr>
                    <?php $dokpel = DB::select('SELECT  A.id_template_dok_pel,A.ket_optional, A.lampiran_dokumen, A.nm_sub_detail, A.id_jenis_dokumen, C.file_name, C.status_penelitian_formil, C.keterangan
                                FROM    BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL A
                                        INNER JOIN BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEROLEHAN B
                                                ON B.ID_JNS_PAJAK = A.ID_JNS_PAJAK
                                                AND B.URUT_PELAYANAN = A.URUT_PELAYANAN
                                                AND B.URUT_DETAIL_PELAYANAN = A.URUT_DETAIL_PELAYANAN
                                                AND B.URUT_DOKUMEN = A.URUT_DOKUMEN
                                        -- LEFT JOIN BPHTB_TBL_DAT_DOKUMEN C
                                        --         ON C.ID_JENIS_DOKUMEN = A.ID_JENIS_DOKUMEN
                                        --         AND C.ID_NOPD = '. $data_tmp->id_nopd .'
                                        LEFT JOIN BPHTB_TBL_DAT_PELAYANAN_LAMPIRAN C
                                                ON C.ID_JENIS_DOKUMEN = A.ID_JENIS_DOKUMEN
                                                AND C.ID_PELAYANAN = '. $datPelDetail->id_pelayanan .'
                                        LEFT JOIN BPHTB_TBL_DAT_PELAYANAN_DETAIL D
                                                ON C.ID_PELAYANAN = D.ID_PELAYANAN
                                                AND D.ID_NOPD = '. $data_tmp->id_nopd .'
                                WHERE   A.ID_JNS_PAJAK = 11
                                AND     A.URUT_PELAYANAN = 18
                                AND     A.URUT_DETAIL_PELAYANAN = 0
                                AND     B.ID_PEROLEHAN = ' . $data_tmp->kd_perolehan . '
                                ORDER BY A.id_template_dok_pel ASC ');?>
                    @foreach($dokpel as $dokumen)
                    <?php
                    $required = $dokumen->ket_optional == '1' ? 'required' : '';
                    $required_span = $dokumen->ket_optional == '1' ? '<span class="col-red">*</span>' : '';

                    $filename = str_replace("HCP://", "", $dokumen->file_name);
                    $ext = substr($filename, -4);
                    $nik_npwp_kehakiman = $data_tmp->nik_ppat;
                    $jenis_pajak_id = 11;
                    $blank = $filename;

                    if(!empty($ext)) {
                        if($ext == '.pdf' || $ext == '.PDF') {
                            $src = url('images/pdf.png');
                            $href = url('ppat/pelayanan/download_dokumen_bphtb_old/'. str_replace('/', '+', $filename)."/".$nik_npwp_kehakiman."/".$jenis_pajak_id);
                        } elseif ($ext == '.jpg' || $ext == '.png' || $ext == 'jpeg' || $ext == '.JPG' || $ext == '.PNG' || $ext == 'JPEG') {
                            $src = $href = url('ppat/pelayanan/download_dokumen_bphtb_old/'. str_replace('/', '+', $filename)."/".$nik_npwp_kehakiman."/".$jenis_pajak_id);
                            $href = url('ppat/pelayanan/download_dokumen_bphtb_old/'. str_replace('/', '+', $filename)."/".$nik_npwp_kehakiman."/".$jenis_pajak_id);
                        }
                    } else {
                        $src = asset('images/no-image.jpg');
                    }
                    ?>
                    <div class="row clearfix">
                        <div class="col-xs-12">
                            <div style="width: 125px; float: left; margin-right: 15px;">
                                <img src="{{$src}}" class="img-responsive thumbnail" id="dokumen_photo{{$dokumen->id_template_dok_pel}}" style="width: 125px; height:130px; cursor: pointer;" onclick="upload_dokumen('{{$dokumen->id_template_dok_pel}}');">
                                <input type="file" name="dokumen{{$dokumen->id_template_dok_pel}}" id="dokumen{{$dokumen->id_template_dok_pel}}" 
                                style="display: none;" accept="image/*;capture=camera" />
                            </div>
                            <?php if($dokumen->keterangan == 'N') :?>
                                <div style="float: left;">
                                    <a href="javascript:void(0);" onclick="upload_dokumen('{{$dokumen->id_template_dok_pel}}');"><strong>{{$dokumen->lampiran_dokumen}}</strong></a> {!!$required_span!!}<br>
                                    <span id="filename_dokumen{{$dokumen->id_template_dok_pel}}"></span>
                                    <!-- <span id="filename_dokumen{{$filename}}" class="col-red"><br><a href="{{$href}}" target="_blank">{{$blank}}</a></span> -->
                                    <span id="filename_dokumen<?=$filename?>" class="col-red">
                                    <?php if ($filename) : ?>
                                    <br>
                                    <button type="button" class="btn bg-blue col-white btn-link waves-effect" id="filename_dokumen<?=$filename?>" onclick="window.open('<?=$href?>', '_blank')">
                                        <i class="glyphicon glyphicon-download"></i> Download Berkas Sebelumnya
                                    </button>
                                    <?php endif; ?>
                                    </span>
                                    <br><br>
                                    <div style="width: 500px; float: left; margin-right: 15px;">
                                        <input type="text" class="form-control" value="<?=$dokumen->keterangan?>" readonly>
                                    </div>
                                </div>
                            <?php endif; ?>
                                <div style="float: left;">
                                    <a href="javascript:void(0);" onclick="upload_dokumen('{{$dokumen->id_template_dok_pel}}');"><strong>{{$dokumen->lampiran_dokumen}}</strong></a> {!!$required_span!!}<br>
                                    <span id="filename_dokumen{{$dokumen->id_template_dok_pel}}"></span>
                                    <!-- <span id="filename_dokumen{{$filename}}" class="col-red"><br><a href="{{$href}}" target="_blank">{{$blank}}</a></span> -->
                                    <span id="filename_dokumen<?=$filename?>" class="col-red">
                                    <?php if ($filename) : ?>
                                    <br>
                                    <button type="button" class="btn bg-blue col-white btn-link waves-effect" id="filename_dokumen<?=$filename?>" onclick="window.open('<?=$href?>', '_blank')">
                                        <i class="glyphicon glyphicon-download"></i> Download Berkas Sebelumnya
                                    </button>
                                    <?php endif; ?>
                                    </span>
                                </div>
                        </div>
                    </div>
                    @endforeach
                    
                    <a class="btn btn-lg bg-red waves-effect" href="{{url('ppat/pelayanan/edit_bphtb?q=' . $data_tmp->id_nopd)}}">KEMBALI</a>
                    <button class="btn btn-lg bg-blue waves-effect pull-right" type="submit">SIMPAN</button>
                </form>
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

var mymap = L.map('mapid').setView(["{{ $data_tmp->lat }}", "{{ $data_tmp->lon }}"], 13);

    L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw', {
        maxZoom: 18,
        attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors, ' +
            'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
        id: 'mapbox/streets-v11',
        tileSize: 512,
        zoomOffset: -1
    }).addTo(mymap);

    var marker = L.marker(["{{ $data_tmp->lat }}", "{{ $data_tmp->lon }}"]).addTo(mymap);

    // Disable drag and zoom handlers.
    mymap.dragging.disable();
    mymap.touchZoom.disable();
    mymap.doubleClickZoom.disable();
    mymap.scrollWheelZoom.disable();
    mymap.keyboard.disable();

    $(document).ready(function() {
        $('#nikwp').val("{{ $data_tmp->npwpd }}");
        $('#latitude').val("{{ $data_tmp->lat }}");
        $('#longitude').val("{{ $data_tmp->lon }}");

        //objek
        $('#kawasan').val("{{ $data_tmp->kawasan }}");
        $('#jalan').val("{{ $data_tmp->jalan }}");
        $('#blok_objek').val("{{ $data_tmp->blok_no }}");
        $('#rtwp').val("{{ $data_tmp->rt }}");
        $('#rwwp').val("{{ $data_tmp->rw }}");
        $('#kabupaten').val("{{ $data_tmp->kota }}");
        $('#kelurahan').val("{{ $data_tmp->kelurahan }}");
        $('#kecamatan').val("{{ $data_tmp->kecamatan }}");
        $('#tarif_bphtb').val("5");

        //penjual
        
        $('#jenis_penjual').val("{{ $data_tmp->id_jenis_penjual }}");
    })

   function jenis_njopp(params) {
       console.log("masuk oii");
       if (params.value == 2) {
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

    //allow number only
    function isNumberKey(evt)
    {
        var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;

        return true;
    }

    $(document).ready(function () {
        var bphtb_dibayars = $("#bphtb_dibayar").val()
        if (bphtb_dibayars == "0,00" || bphtb_dibayars == "0" || bphtb_dibayars == 0) {
            $("#status_sspd").val("SSPD NIHIL")
        } else {
            $("#status_sspd").val("SSPD TERUTANG")
        }
    })
    
</script>
@endpush