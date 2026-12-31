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
                <form action="{{url('ppat/objekpajak/bphtb/update/'.$bphtb->sspdbphtbid)}}" enctype="multipart/form-data" method="post" id="addbphtb">
                    @csrf
                    <h4>A. Data Wajib Pajak :</h4>
                    <hr>
                    <div class="input-group">
                        <?php
                        $badan = $bphtb->statuswp == 2 ? 'checked' : '';
                        $perorangan = $bphtb->statuswp == 1 ? 'checked' : '';
                        ?>
                        <input name="statuswp" type="radio" id="statuswp_badan" class="with-gap radio-col-blue" value="2" {{$badan}}>
                        <label for="statuswp_badan">Badan Hukum</label>
                        <input name="statuswp" type="radio" id="statuswp_pemilik" class="with-gap radio-col-blue" value="1" {{$perorangan}}>
                        <label for="statuswp_pemilik">Pemilik/Penanggung Pajak</label>
                    </div>
                    <label class="form-label nikinput">Nomor Induk Kependudukan (NIK) Wajib Pajak <span class="col-red">*</span></label>
                    <div class="input-group nikinput">
                        <div class="form-line">
                            <input type="text" class="form-control" name="nikwp" id="nikwp" value="{{$bphtb->nikwp}}" onKeyPress="return isNumberKey(event);" onchange="checkDataWP('nik');" placeholder="Nomor Induk Kependudukan (NIK) Wajib Pajak" required maxlength="20">
                        </div>
                        <img src="{{asset('images/loads.gif')}}" id="loadwp-nik" style="display: none;">
                        <label id="nikwp-error" class="error" for="nikwp" style="display: none;"></label>
                    </div>
                    <label class="form-label">Nomor Pokok Wajib Pajak (NPWP) Wajib Pajak <span class="col-red">*</span></label>
                    <div class="input-group">
                        <div class="form-line">
                            <input type="text" class="form-control" name="npwpwp" id="npwpwp" value="{{$bphtb->npwpwp}}" onKeyPress="return isNumberKey(event);" onchange="checkDataWP('npwp');" placeholder="Nomor Pokok Wajib Pajak (NPWP) Wajib Pajak" required maxlength="59">
                        </div>
                        <img src="{{asset('images/loads.gif')}}" id="loadwp-npwp" style="display: none;">
                        <label id="npwpwp-error" class="error" for="npwpwp" style="display: none;"></label>
                    </div>
                    <label class="form-label">Nama Wajib Pajak <span class="col-red">*</span></label>
                    <div class="input-group">
                        <div class="form-line">
                            <input type="text" class="form-control" name="namawp" id="namawp" value="{{$bphtb->namawp}}" placeholder="Nama Wajib Pajak" required readonly>
                        </div>
                    </div>
                    <label class="form-label">Alamat Wajib Pajak <span class="col-red">*</span></label>
                    <div class="input-group">
                        <div class="form-line">
                            <input type="text" class="form-control" name="alamatwp" id="alamatwp" value="{{$bphtb->alamatwp}}" placeholder="Alamat Wajib Pajak" maxlength=100 required>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-xs-4">
                            <label class="form-label">RT. <span class="col-red">*</span></label>
                            <div class="input-group">
                                <div class="form-line">
                                    <input type="text" class="form-control" name="rtwp" id="rtwp" value="{{$bphtb->rtwp}}" placeholder="RT." maxlength=3 required>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-4">
                            <label class="form-label">RW. <span class="col-red">*</span></label>
                            <div class="input-group">
                                <div class="form-line">
                                    <input type="text" class="form-control" name="rwwp" id="rwwp" value="{{$bphtb->rwwp}}" placeholder="RW." maxlength=3 required>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-4">
                            <label class="form-label">Kode Pos <span class="col-red">*</span></label>
                            <div class="input-group">
                                <div class="form-line">
                                    <input type="text" class="form-control" name="kdposwp" id="kdposwp" value="{{$bphtb->kdposwp}}" placeholder="Kode Pos" maxlength=5 minlength=5 required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <label class="form-label">Provinsi <span class="col-red">*</span></label>
                    <div class="input-group">
                        <div class="form-line">
                            <input type="text" class="form-control" name="propinsiwp" id="propinsiwp" value="{{$bphtb->propinsiwp}}" placeholder="Provinsi" required maxlength="100">
                        </div>
                    </div>
                    <label class="form-label">Kabupaten/Kota <span class="col-red">*</span></label>
                    <div class="input-group">
                        <div class="form-line">
                            <input type="text" class="form-control" name="kotawp" id="kotawp" value="{{$bphtb->kotawp}}" placeholder="Kabupaten/Kota" maxlength=30 required>
                        </div>
                    </div>
                    <label class="form-label">Kecamatan <span class="col-red">*</span></label>
                    <div class="input-group">
                        <div class="form-line">
                            <input type="text" class="form-control" name="kecamatanwp" id="kecamatanwp" value="{{$bphtb->kecamatanwp}}" placeholder="Kecamatan" maxlength=30 required>
                        </div>
                    </div>
                    <label class="form-label">Kelurahan <span class="col-red">*</span></label>
                    <div class="input-group">
                        <div class="form-line">
                            <input type="text" class="form-control" name="kelurahanwp" id="kelurahanwp" value="{{$bphtb->kelurahanwp}}" placeholder="Kelurahan" maxlength=30 required>
                        </div>
                    </div>
                    <label class="form-label">No. Telp/Handphone <span class="col-red">*</span></label>
                    <div class="input-group">
                        <div class="form-line">
                            <input type="text" class="form-control numeric" maxlength=15 name="telpwp" id="telpwp" value="{{$bphtb->telpwp}}" placeholder="No. Telp/Handphone" required>
                        </div>
                    </div>
                    <h5>DATA PENJUAL</h5><hr>
                    <label class="form-label">Nomor Induk Kependudukan (NIK) Penjual <span class="col-red penjuallabel">*</span></label>
                    <div class="input-group">
                        <div class="form-line">
                            <input type="text" class="form-control penjualinput" name="nikpenjual" id="nikpenjual" onKeyPress="return isNumberKey(event);" id="nikpenjual" placeholder="Nomor Induk Kependudukan (NIK) Penjual" value="{{$bphtb->nikpenjual}}" required maxlength="20">
                        </div>
                        <img src="{{asset('images/loads.gif')}}" id="load-nik" style="display: none;">
                        <label id="nikpenjual-error" class="error" for="nikpenjual" style="display: none;"></label>
                    </div>
                    <label class="form-label">Nomor Pokok Wajib Pajak (NPWP) Penjual <span class="col-red penjuallabel">*</span></label>
                    <div class="input-group">
                        <div class="form-line">
                            <input type="text" class="form-control penjualinput" name="npwppenjual" id="npwppenjual" onKeyPress="return isNumberKey(event);" id="npwppenjual" placeholder="Nomor Pokok Wajib Pajak (NPWP) Penjual" value="{{$bphtb->npwppenjual}}" required maxlength="60">
                        </div>
                        <img src="{{asset('images/loads.gif')}}" id="load-npwp" style="display: none;">
                        <label id="npwppenjual-error" class="error" for="npwppenjual" style="display: none;"></label>
                    </div>
                    <label class="form-label">Nama Penjual <span class="col-red penjuallabel">*</span></label>
                    <div class="input-group">
                        <div class="form-line">
                            <input type="text" class="form-control penjualinput" name="namapenjual" id="namapenjual" placeholder="Nama Lengkap" value="{{$bphtb->namapenjual}}" required>
                        </div>
                    </div>
                    <label class="form-label">Alamat Penjual <span class="col-red penjuallabel">*</span></label>
                    <div class="input-group">
                        <div class="form-line">
                            <input type="text" class="form-control penjualinput" name="alamatpenjual" id="alamatpenjual" placeholder="Alamat Lengkap" value="{{$bphtb->alamatpenjual}}" required>
                        </div>
                    </div>
                    <h4>B. Data Objek Pajak :</h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="180">Nomor Objek Pajak (NOP) PBB</th>
                            <td>{{$bphtb->nop}}</td>
                        </tr>
                        <tr>
                            <th>Letak tanah dan atau bangunan</th>
                            <td>{{$bphtb->alamatop}}</td>
                        </tr>
                        <tr>
                            <th>Kode POS</th>
                            <td>
                                <div class="form-line">
                                    <input type="text" class="form-control" name="kdposop" id="kdposop" placeholder="Kode POS" maxlength=5 minlength=5 value="{{$bphtb->kdposop}}">
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>Kabupaten/Kota</th>
                            <td>{{kota($bphtb->kddati2op)}}</td>
                        </tr>
                        <tr>
                            <th>Kecamatan</th>
                            <td>{{kecamatan($bphtb->kddati2op, $bphtb->kdkecamatanop)}}</td>
                        </tr>
                        <tr>
                            <th>Kelurahan</th>
                            <td>{{kelurahan($bphtb->kddati2op, $bphtb->kdkecamatanop, $bphtb->kdkelurahanop)}}</td>
                        </tr>
                    </table>
                    <h5>Perhitungan BPHTB Terutang</h5>
                    <hr>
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
                                        <input type="text" class="form-control text-right currency" name="luastanah" id="luastanah" oninput="setNPOPTKP();" onKeyPress="return isNumberKey(event);" placeholder="Luas Tanah" value="{{$bphtb->luastanah}}" required>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="input-group m-b-0">
                                    <span class="input-group-addon">
                                        Rp. 
                                    </span>
                                    <div class="form-line">
                                        <input type="text" class="form-control text-right currency" name="njoptanah" id="njoptanah" oninput="setNPOPTKP();" onKeyPress="return isNumberKey(event);" placeholder="NJOP Tanah" value="{{$bphtb->njoptanah}}" required>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="input-group m-b-0">
                                    <span class="input-group-addon">
                                        Rp. 
                                    </span>
                                    <div class="form-line">
                                        <input type="text" class="form-control text-right currency" name="luasnjoptanah" id="luasnjoptanah" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Bangunan <span class="col-red">*</span></td>
                            <td>
                                <div class="input-group m-b-0">
                                    <div class="form-line">
                                        <input type="text" class="form-control text-right currency" name="luasbangunan" id="luasbangunan" oninput="setNPOPTKP();" onKeyPress="return isNumberKey(event);" placeholder="Luas Bangunan" value="{{$bphtb->luasbangunan}}" required>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="input-group m-b-0">
                                    <span class="input-group-addon">
                                        Rp. 
                                    </span>
                                    <div class="form-line">
                                        <input type="text" class="form-control text-right currency" name="njopbangunan" id="njopbangunan" oninput="setNPOPTKP();" onKeyPress="return isNumberKey(event);" placeholder="NJOP Bangunan" value="{{$bphtb->njopbangunan}}" required>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="input-group m-b-0">
                                    <span class="input-group-addon">
                                        Rp. 
                                    </span>
                                    <div class="form-line">
                                        <input type="text" class="form-control text-right currency" name="luasnjopbangunan" id="luasnjopbangunan" readonly>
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
                                        <input type="text" class="form-control text-right currency" name="njoptotal" id="njoptotal" required readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th colspan="3" class="text-right">Harga Transaksi Nilai Pasar <span class="col-red">*</span></th>
                            <td>
                                <div class="input-group m-b-0">
                                    <span class="input-group-addon">
                                        Rp. 
                                    </span>
                                    <div class="form-line">
                                        <input type="text" class="form-control text-right currency" name="nilaipasar" id="nilaipasar" oninput="setNPOPTKP();" onKeyPress="return isNumberKey(event);" value="{{$bphtb->nilaipasar}}" required>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </table>
                    <label class="form-label">Jenis perolehan hak atas tanah dan atau bangunan <span class="col-red">*</span></label>
                    <div class="input-group">
                        <select class="form-control show-tick" id="jenisperolehanbphtbid" name="jenisperolehanbphtbid" onchange="setValNPOPTKP();" required>
                            <option value="">-- Pilih Jenis perolehan hak atas tanah dan atau bangunan --</option>
                            @foreach(jenisPerolehanAll() as $perolehan)
                            <?php $selected = $perolehan->jnsperolehanid == $bphtb->jenisperolehanbphtbid ? ' selected' : '' ?>
                            <option{{$selected}} value="{{$perolehan->jnsperolehanid}}" data-npoptkp="{{$perolehan->npoptkp}}">{{$perolehan->jenisperolehan}}</option>
                            @endforeach
                        </select>
                    </div>
                    <label class="form-label">Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB</label>
                    <div class="input-group">
                        <div class="form-line">
                            <input type="text" class="form-control" name="nosertifikat" id="nosertifikat" placeholder="Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB" value="{{$bphtb->nosertifikat}}" maxlength="70">
                        </div>
                    </div>
                    <label class="form-label">Tanggal Sertifikat / SKBPN / Risalah Lelang / No. AJB</label>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="datepicker form-control" name="tglsertifikat" id="tglsertifikat" placeholder="Tanggal Sertifikat / SKBPN / Risalah Lelang / No. AJB" value="{{$bphtb->tglsertifikat}}">
                        </div>
                    </div>
                    <label class="form-label">Jenis Transaksi <span class="col-red">*</span></label>
                    <div class="input-group">
                        <select class="form-control show-tick" id="jenistransaksi" name="jenistransaksi" required>
                            <option value="">-- Pilih Jenis Transaksi --</option>
                            @foreach(jenisTransaksiBPHTB() as $key => $transaksi)
                            <?php $selected = $key == $bphtb->jenistransaksi ? ' selected' : '' ?>
                            <option{{$selected}} value="{{$key}}">{{$transaksi}}</option>
                            @endforeach
                        </select>
                    </div>
                    <label class="form-label">Jenis Pengenaan 50%</label>
                    <div class="input-group">
                        <select class="form-control show-tick" id="jenispengenaan" name="jenispengenaan" onchange="setNPOPTKP();">
                            <option value="">-- Pilih Jenis Pengenaan --</option>
                            @foreach(pengenaan() as $key => $pengenaan)
                            <?php $selected = $key == $bphtb->jenispengenaan ? ' selected' : '' ?>
                            <option{{$selected}} value="{{$key}}">{{$pengenaan}}</option>
                            @endforeach
                        </select>
                    </div>
                    <h4>C. PENGHITUNGAN BPHTB (Hanya diisi berdasarkan penghitungan Wajib Pajak)</h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th class="text-right">Nilai Perolehan Objek Pajak (NPOP) <span class="col-red">*</span></th>
                            <td width="25%">
                                <div class="input-group m-b-0">
                                    <span class="input-group-addon">
                                        Rp. 
                                    </span>
                                    <div class="form-line">
                                        <input type="text" class="form-control text-right currency" name="npop" id="npop" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-right">Nilai Perolehan Objek Pajak Tidak Kena Pajak (NPOPTKP) <span class="col-red">*</span></th>
                            <td>
                                <div class="input-group m-b-0">
                                    <span class="input-group-addon">
                                        Rp. 
                                    </span>
                                    <div class="form-line">
                                        <input type="text" class="form-control text-right currency" name="npoptkp" id="npoptkp" oninput="setNPOPTKP();" onKeyPress="return isNumberKey(event);" value="{{$bphtb->npoptkp}}" required readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-right">Nilai Perolehan Objek Pajak Kena Pajak (NPOPKP) <span class="col-red">*</span></th>
                            <td>
                                <div class="input-group m-b-0">
                                    <span class="input-group-addon">
                                        Rp. 
                                    </span>
                                    <div class="form-line">
                                        <input type="text" class="form-control text-right currency" name="npopkp" id="npopkp" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-right">Bea Perolehan Hak atas Tanah dan Bangunan yang terutang <span class="col-red">*</span></th>
                            <td>
                                <div class="input-group m-b-0">
                                    <span class="input-group-addon">
                                        Rp. 
                                    </span>
                                    <div class="form-line">
                                        <input type="text" class="form-control text-right currency" name="bphtbutang" id="bphtbutang" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-right">Pengenaan 50% <span class="col-red">*</span></th>
                            <td>
                                <div class="input-group m-b-0">
                                    <span class="input-group-addon">
                                        Rp. 
                                    </span>
                                    <div class="form-line">
                                        <input type="text" class="form-control text-right currency" name="pengenaan" id="pengenaan" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-right">Bea Perolehan Hak atas Tanah dan Bangunan yang harus dibayar <span class="col-red">*</span></th>
                            <td>
                                <div class="input-group m-b-0">
                                    <span class="input-group-addon">
                                        Rp. 
                                    </span>
                                    <div class="form-line">
                                        <input type="text" class="form-control text-right currency" name="bphtbbayar" id="bphtbbayar" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </table>
                    <h4>D. JUMLAH SETORAN BERDASARKAN</h4>
                    <hr>
                    <div class="input-group">
                        <input name="setoran" type="radio" id="setoran" class="with-gap radio-col-blue" value="1" checked>
                        <label for="setoran">Penghitungan Wajib Pajak </label>
                    </div>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <td width="25%">Jumlah yang disetor <span class="col-red">*</span></td>
                            <td>
                                <div class="input-group m-b-0">
                                    <span class="input-group-addon">
                                        Rp. 
                                    </span>
                                    <div class="form-line">
                                        <input type="text" class="form-control currency" name="jumlahsetor" id="jumlahsetor" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Terbilang</td>
                            <td id="terbilang"></td>
                        </tr>
                    </table>
                    <h4>E. DOKUMEN PENDUKUNG</h4>
                    <hr>
                    @foreach(dokumen_uploads(44) as $dokumen)
                    <?php 
                    $folder = Auth::User()->nik.'depepe';
                    $info = get_dokumen_info($bphtb->sspdbphtbid, $dokumen->dokumenid, $folder, 'PPAT');
                    $required_span = $dokumen->mandatory ? '<span class="col-red">*</span>' : '';
                    ?>
                    <div class="row clearfix">
                        <div class="col-xs-12">
                            <div style="width: 100px; float: left; margin-right: 15px;">
                                <img src="{{$info->src}}" class="img-responsive thumbnail" id="dokumen_photo{{$dokumen->dokumenid}}" style="max-width: 100%; max-height: 100px; cursor: pointer;" onclick="upload_dokumen('{{$dokumen->dokumenid}}');">
                                <input type="file" name="dokumen{{$dokumen->dokumenid}}" id="dokumen{{$dokumen->dokumenid}}" style="display: none;" accept="image/*;capture=camera" />
                            </div>
                            <div style="float: left;">
                                <a href="javascript:void(0);" onclick="upload_dokumen('{{$dokumen->dokumenid}}');"><strong>{{$dokumen->dokumen}}</strong></a> {!!$required_span!!}<br>
                                <span id="filename_dokumen{{$dokumen->dokumenid}}"><a href="{{url('images/PPAT/'.$folder.'/'.$info->dokumen)}}" target="_blank">{{$info->dokumen}}</a></span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    <div id="baliknama" style="display: none;">
                        <label class="form-label">Balik Nama SPPT PBB (optional)</label>
                        <blockquote>
                            <p>Dengan men ceklist point di bawah ini maka saya setuju untuk dilakukan balik nama pada SPPT PBB saya secara otomatis.</p>
                        </blockquote>
                        <div class="form-group">
                            <?php $checked = $bphtb->flag_balik_pbb == 1 ? ' checked' : '' ?>
                            <input type="checkbox" name="flag_balik_pbb" id="flag_balik_pbb" class="filled-in chk-col-red" value="1"{{$checked}}>
                            <label for="flag_balik_pbb">Saya setuju untuk dilakukan balik nama SPPT PBB pada NOP ini setelah pembayaran BPHTB berhasil</label>
                        </div>
                    </div>
                    <p>
                        Catatan<br>
                        <span class="col-red">*</span>) Wajib diisi<br>
                    </p>
                    <hr>
                    <a class="btn btn-lg bg-red waves-effect" href="{{url('ppat/objekpajak/bphtb')}}">KEMBALI</a>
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
<script type="text/javascript">
    $(document).ready(function() {
        setValNPOPTKP();
        setNPOPTKP();
        $('[name="statuswp"]').change(() => {
            $('.nikinput').show();
            if($('[name="statuswp"]:checked').val() == 2){
                $('.nikinput').hide();
                $('#nikwp').prop('required', false).val('');
            }
        })
    })

    $(function() {
        $('#wilayah').selectpicker();
        $('#nikpenjual').inputmask('9999999999999999', { placeholder: '________________' });
        $('#npwppenjual').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });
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

        $('.datepicker').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            clearButton: true,
            weekStart: 1,
            time: false
        });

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
                $('#modal-loader').modal({backdrop: 'static', keyboard: false});
                form.submit();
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
                    alert('file yang di input tidak betul.')
                    $('#dokumen'+id).val('');
                    $('#dokumen_photo'+id).attr('src', "{{asset('images/no-image.jpg')}}");
                    $('#filename_dokumen'+id).html('');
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
            $('.penjualinput').prop('required', false);
            $('.penjuallabel').hide();
        } else{
            $('.penjualinput').prop('required', true);
            $('.penjuallabel').show();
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
        var luasnjoptanah = luastanah * njoptanah;
        var luasnjopbangunan = luasbangunan * njopbangunan;
        var njoptotal = luasnjoptanah + luasnjopbangunan;
        var nilaipasar = clean_number($('#nilaipasar').val());

        $('#luasnjoptanah').val(luasnjoptanah);
        $('#luasnjopbangunan').val(luasnjopbangunan);
        $('#njoptotal').val(njoptotal);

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


    function checkDataWP(type) {
        $('#nikwp-error').hide();
        $('#npwpwp-error').hide();
        $('#namawp').val('');
        $('#alamatwp').val('');
        $('#propinsiwp').val('');
        $('#kotawp').val('');
        $('#kecamatanwp').val('');
        $('#kelurahanwp').val('');
        $('#rtwp').val('');
        $('#rwwp').val('');
        $('#kdposwp').val('');
        $('#loadwp-nik').hide();
        $('#loadwp-npwp').hide();
        $('#loadwp-'+type).show();

        $.ajax({
            url: "{{url('checkDataPenjual')}}",
            data: {_token: '{{ csrf_token() }}', id: $(`#${type}wp`).val(), type: type},
            type: 'POST',
            dataType: 'json',
            success: function(data) {
                console.log(data);
                if (data.valid) {
                    $('#namawp').val(data.nama);
                    // $('#alamatwp').val(data.alamat);
                    // $('#propinsiwp').val(data.provinsi);
                    // $('#kotawp').val(data.kabkot);
                    // $('#kecamatanwp').val(data.kecamatan);
                    // $('#kelurahanwp').val(data.kelurahan);
                    // $('#rtwp').val(data.rt);
                    // $('#rwwp').val(data.rw);
                    // $('#kdposwp').val(data.kdpos);
                } else {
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
</script>
@endpush
