@extends('layouts.homebsb')
@section('title')
    <div class="row clearfix">
        <div class="col-md-12 m-b-0">
            <h1 class="font-24">SURAT PENDAFTARAN OBJEK PAJAK DAERAH (SPOPD) - PAJAK REKLAME</h1>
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
                    {{-- <input type="hidden" name="nomor_penetapan" id="nomor_penetapan" value="{{ $dataDetail->nomorpenetapan }}">
                    <input type="hidden" name="id_pelayanan" id="id_pelayanan" value="{{ $pelayananid }}"> --}}
                    <h5 style="text-align:center;"> SURAT PENDAFTARAN OBJEK PAJAK DAERAH (SPOPD) <br>
                        PAJAK REKLAME <br>
                        <span style="font-size: 14px; margin-top: 10px; display: inline-block;"> NOMOR
                            {{ $dataDetail->nomorpenetapan }} </span>

                    </h5>
                    @include('common.errors')
                    <div class="form-spopd m-t-5 m-b-5">
                        <div class="form-spopd-content">
                            <ul class="nav nav-tabs tab-nav-right form-spopd-tab-nav" role="tablist">
                            </ul>
                            <form action="{{ url('wp/reklame/createpelayananpembetulan') }}" method="post"
                                enctype="multipart/form-data" id="form-perpanjangan">
                                @csrf
                                <input type="hidden" name="nomor_penetapan" id="nomor_penetapan"
                                    value="{{ $dataDetail->nomorpenetapan }}">
                                <input type="hidden" name="id_pelayanan" id="id_pelayanan" value="{{ $pelayananid }}">

                                <table class="table table-bordered table-striped table-hover" style="width: 100%">
                                    <tr>
                                        <td style="width:25%">Unit Pengelola</td>
                                        <td>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" class="form-control" readonly name="unitkerja"
                                                        value="{{ $dataDetail->kantor->unitkerja }}">
                                                    <input type="hidden" class="form-control" readonly name="unitkewenanganreklame"
                                                        value="{{ $dataDetail->kantor->unit_kewenangan_reklame }}">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width:25%">Jenis Permohonan</td>
                                        <td>
                                            {{-- <input id="baru" type="radio" value="BARU"
                                                name="jenispermohonan" disabled>
                                            <label for="baru"> Pendaftaran Baru </label> --}}

                                            <input id="pembetulan" type="radio" value="PEMBETULAN"
                                                name="jenispermohonan" checked>
                                            <label for="pembetulan"> Pembetulan </label>
                                        </td>
                                    </tr>
                                    {{-- <tr>
                                        <td>Jenis Wajib Pajak <span class="col-red">*</td>
                                        <td>
                                            <input id="biro" type="radio" value="BIRO" name="jeniswp"
                                                onclick="return checkWajibPajak(``);" required>
                                            <label for="biro"> Diselenggarakan Pihak Ketiga (Biro Reklame Terdaftar) </label> <br />
                                            <input id="pribadi" type="radio" value="PRIBADI" name="jeniswp"
                                                onclick="return checkWajibPajak(``);" required>
                                            <label for="pribadi"> Diselenggarakan Sendiri </label>
                                        </td>
                                    </tr> --}}
                                    <tr id="dikuasakan" style="display:none">
                                        <td style="width:25%">Status Kuasa <span class="col-red">*</td>
                                        <td>
                                            <input id="kuasa" type="radio" value="DIKUASAKAN"
                                                name="jeniskuasa" onclick="return checkKuasa()">
                                            <label for="kuasa"> Sebagai Penerima Kuasa </label> <br>
                                            <input id="tidakkuasa" type="radio" value="TIDAK DIKUASAKAN"
                                                name="jeniskuasa" onclick="return checkKuasa()">
                                            <label for="tidakkuasa"> Tidak Dikuasakan </label>
                                        </td>
                                    </tr>
                                </table>

                                <div id="wizard_horizontal">

                                    <div id="diberikankuasa" style="display:none">
                                        <h4>Nama Yang Diberikan Kuasa :</h4>
                                        <hr>
                                        <table class="table table-bordered table-striped table-hover" style="width:100%">
                                            <tr>
                                                <td style="width:25%">Nama Kuasa</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control kuasa" readonly
                                                                name="namakuasa" id="namakuasa">
                                                            <input type="hidden" class="form-control" id="niknpwpkuasa"
                                                                name="niknpwpkuasa"
                                                                value="{{ auth()->user()->nik_npwp_nokehakiman }}">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Alamat Kuasa</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control kuasa" readonly
                                                                name="alamatkuasa" id="alamatkuasa">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        RT
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control kuasa" readonly
                                                                    name="rtkuasa" id="rtkuasa">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        RW
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control kuasa" readonly
                                                                    name="rwkuasa" id="rwkuasa">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        Kode Pos
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control kuasa" readonly
                                                                    name="kodeposkuasa" id="kdposkuasa">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Kelurahan Kuasa</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control kuasa" readonly
                                                                name="kelurahankuasa" id="kelurahankuasa">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Kecamatan Kuasa</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control kuasa" readonly
                                                                name="kecamatankuasa" id="kecamatankuasa">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Kota/Kab. Adm Kuasa</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control kuasa" readonly
                                                                name="kabkotkuasa" id="kabkotkuasa">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Provinsi Kuasa</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control kuasa" readonly
                                                                name="provinsikuasa" id="provinsikuasa">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Nomor Telepon Kuasa</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control kuasa"
                                                                name="nomortelpkuasa" id="notelpkuasa"
                                                                readonly onKeyPress="return isNumberKey(event);">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Email Kuasa</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="email" class="form-control kuasa" name="emailkuasa"
                                                                readonly id="emailkuasa">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>

                                    {{-- <div class="header p-l-0">
                                        <h4 data-toggle="collapse" data-target="#data-pemilik-konstruksi" style="cursor: pointer;">I. Data Pemilik Konstruksi :</h4>
                                        @if ($formid > 0)
                                            <ul class="header-dropdown m-r--5">
                                                <li>
                                                    <input type="checkbox" id="copy_tiang" name="copy_tiang" onchange="copyDataForm(``,`tiang`)" class="filled-in">
                                                    <label for="copy_tiang">Salin dari halaman sebelumnya</label>
                                                </li>
                                            </ul>
                                        @endif
                                    </div>

                                    <div id="data-pemilik-konstruksi" class="collapse">
                                        <table class="table table-bordered table-striped table-hover" style="width:100%">
                                            <tr>
                                                <td style="width:25%">Pemilik Konstruksi</td>
                                                <td>
                                                    <div class="input-group">
                                                        <select class="form-control show-tick" id="wilayahtiang"
                                                            name="wilayah" onchange="toggleWilayah('tiang')">
                                                            <option value="">-- Pilih Wilayah --</option>
                                                            <option value="pribadi">Pribadi</option>
                                                            <option value="badanusaha">Badan Usaha</option>
                                                        </select>
                                                    </div>
                                                    <div id="divniktiang" class="input-group">
                                                        <label class="form-label">Nomor Induk Kependudukan (NIK)</label>
                                                        <div class="form-line">
                                                            <input type="text" class="form-control" id="niktiang"
                                                                name="niktiang" onKeyPress="return isNumberKey(event);"
                                                                onchange="checkData('tiang', 'nik');"
                                                                placeholder="Nomor Induk Kependudukan (NIK)">
                                                        </div>
                                                        <img src="{{ asset('images/loads.gif') }}" id="niktiang-load"
                                                            style="display: none;">
                                                        <label id="niktiang-error" class="error" for="niktiang"
                                                            style="display: none;"></label>
                                                    </div>
                                                    <div id="divnpwptiang" style="display:none">
                                                        <label class="form-label">Nomor Pokok Wajib Pajak (NPWP)</label>
                                                        <div class="input-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control" id="npwptiang"
                                                                    name="npwptiang" onKeyPress="return isNumberKey(event);"
                                                                    onchange="checkData('tiang', 'npwp');"
                                                                    placeholder="Nomor Pokok Wajib Pajak (NPWP) Penjual">
                                                            </div>
                                                            <img src="{{ asset('images/loads.gif') }}" id="npwptiang-load"
                                                                style="display: none;">
                                                            <label id="npwptiang-error" class="error"
                                                                for="npwptiang" style="display: none;"></label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Nama Pemilik Konstruksi</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control checked-require" readonly name="namapemilik"
                                                                id="pemiliktiang" onchange="checkData('tiang', 'nik');">
                                                        </div>
                                                        <label id="pemiliktiang-error" class="error" for="pemiliktiang"
                                                            style="display: none;"></label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Alamat Pemilik Konstruksi</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control checked-require" readonly name="alamattiang"
                                                                id="alamattiang">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        RT
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control checked-require" readonly name="rttiang"
                                                                    id="rttiang">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        RW
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control checked-require" readonly name="rwtiang"
                                                                    id="rwtiang">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        Kode Pos
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control checked-require" readonly
                                                                    name="kdpostiang" id="kdpostiang">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Kelurahan</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control checked-require" readonly
                                                                name="kelurahantiang" id="kelurahantiang">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Kecamatan</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control checked-require" readonly
                                                                name="kecamatantiang" id='kecamatantiang'>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Kota/Kab. Adm</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control checked-require" readonly name="kabkottiang"
                                                                id='kabkottiang'>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Nomor Telepon Pemilik Konstruksi</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control" name="telppemilik"
                                                                id='notelptiang' onKeyPress="return isNumberKey(event);">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </div> --}}

                                    {{-- <h4>II. Data Pemilik Reklame :</h4> --}}
                                    <h2>Data Pemilik</h2>
                                    <div class="header p-l-0">
                                        <h4 data-toggle="collapse" data-target="#data-pemilik-reklame-" style="cursor: pointer;">I. Data Pemilik
                                            Reklame : </h4>

                                        <ul class="header-dropdown m-r--5">
                                            <li>
                                                <i class="fas fa-expand-arrows-alt" data-toggle="collapse" data-target="#data-pemilik-reklame-"
                                                    style="cursor: pointer;" title="Expand / Collapse"></i>
                                            </li>
                                        </ul>

                                    </div>
                                    {{-- <hr> --}}
                                    <div id="data-pemilik-reklame-" class="collapse">
                                        <table class="table table-bordered table-striped table-hover" style="width: 100%">
                                            <tr>
                                                <td style="width:25%">Identitas Pemilik Reklame</td>
                                                <td>
                                                    <div class="input-group">
                                                        <select class="form-control show-tick" id="wilayahproduk"
                                                            name="wilayahproduk"
                                                            onchange="toggleWilayah('produk')">
                                                            <option value="">-- Pilih Wilayah --</option>
                                                            <option value="pribadi" {{ $statusHistory == 'PAJOL' ? ($pelayananExist->jenispemilikprod == 'pribadi' ? 'selected' : '') : ''}}>Pribadi</option>
                                                            <option value="badanusaha" {{ $statusHistory == 'PAJOL' ? ($pelayananExist->jenispemilikprod == 'badanusaha' ? 'selected' : '') : ''}}>Badan Usaha</option>
                                                        </select>
                                                    </div>
                                                    <div id="divnikproduk" class="input-group" {{ $statusHistory == 'PAJOL' ? ($pelayananExist->jenispemilikprod == 'pribadi' ? '' : 'style=display:none') : ''}}>
                                                        <label class="form-label">Nomor Induk Kependudukan (NIK)</label>
                                                        <div class="form-line">
                                                            <input type="text" class="form-control" id="nikproduk"
                                                                name="nikproduk" onKeyPress="return isNumberKey(event);"
                                                                onchange="checkData('produk', 'nik');"
                                                                placeholder="Nomor Induk Kependudukan (NIK)" value="{{ (!empty($wp_pemilik)) ?$wp_pemilik->noppen : '' }}">
                                                        </div>
                                                        <img src="{{ asset('images/loads.gif') }}" id="nikproduk-load"
                                                            style="display: none;">
                                                        <label id="nikproduk-error" class="error"
                                                            for="nikproduk" style="display: none;"></label>
                                                    </div>
                                                    <div id="divnpwpproduk" {{ $statusHistory == 'PAJOL' ? ($pelayananExist->jenispemilikprod == 'pribadi' ? 'style=display:none' : '') : ''}}>
                                                        <label class="form-label">Nomor Pokok Wajib Pajak (NPWP)</label>
                                                        <div class="input-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control" id="npwpproduk"
                                                                    name="npwpproduk" onKeyPress="return isNumberKey(event);"
                                                                    onchange="checkData('produk', 'npwp');"
                                                                    placeholder="Nomor Pokok Wajib Pajak (NPWP) Penjual" value="{{ (!empty($wp_pemilik)) && $wp_pemilik->npwp_pusat != '-' ? $wp_pemilik->npwp_pusat : '' }}">
                                                            </div>
                                                            <img src="{{ asset('images/loads.gif') }}" id="npwpproduk-load"
                                                                style="display: none;">
                                                            <label id="npwpproduk-error" class="error"
                                                                for="npwpproduk" style="display: none;"></label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Nama Pemilik Reklame</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control"
                                                                name="namapemilikprod" id="pemilikproduk"
                                                                onchange="checkData('produk', 'nik');" value="{{ (!empty($wp_pemilik)) ? $wp_pemilik->nama : '' }}">
                                                        </div>
                                                        <label id="pemilikproduk-error" class="error"
                                                            for="pemilikproduk" style="display: none;"></label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Alamat Pemilik Reklame</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control"
                                                                name="alamatprod" id="alamatproduk" value="{{ (!empty($wp_pemilik)) ? $wp_pemilik->alamat : '' }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        RT
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control"
                                                                    name="rtprod" id="rtproduk" value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->rtpemilikprod : '' }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        RW
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control"
                                                                    name="rwprod" id="rwproduk" value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->rwpemilikprod : '' }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        Kode Pos
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control"
                                                                    name="kdposprod" id="kdposproduk" value="{{ (!empty($wp_pemilik)) ? $wp_pemilik->kdpos : '' }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Kelurahan</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control"
                                                                name="kelurahanprod" id="kelurahanproduk" value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->kelpemilikprod : '' }}">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Kecamatan</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control"
                                                                name="kecamatanprod" id='kecamatanproduk' value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->kecpemilikprod : '' }}">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Kota/Kab. Adm</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control"
                                                                name="kabkotprod" id='kabkotproduk' value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->dati2pemilikprod : '' }}">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Nomor Telepon Pemilik Reklame</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control" name="notelpprod"
                                                                id='notelpproduk' onKeyPress="return isNumberKey(event);" value="{{ (!empty($wp_pemilik)) ? $wp_pemilik->no_hp : '' }}">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>


                                    <h2>Data Reklame</h2>
                                    <hr>
                                    {{-- <h4>III. Data Wajib Pajak :</h4> --}}
                                    <div class="header p-l-0">
                                        <h4 data-toggle="collapse" data-target="#data-wajib-pajak-" style="cursor: pointer;">II. Data Wajib Pajak :
                                        </h4>

                                        <ul class="header-dropdown m-r--5">

                                            <li>
                                                <i class="fas fa-expand-arrows-alt" data-toggle="collapse" data-target="#data-wajib-pajak-"
                                                    style="cursor: pointer;" title="Expand / Collapse"></i>
                                            </li>
                                        </ul>

                                    </div>
                                    <div id="data-wajib-pajak-" class="collapse">
                                        <table class="table table-bordered table-striped table-hover" style="width: 100%">
                                            <tr>
                                                <td style="width:25%">Nama Wajib Pajak/ Badan Hukum Lama</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control" name="namawpreklame"
                                                                value="{{ $dataDetail->nama }}" >
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Alamat Wajib Pajak/ Badan Hukum Lama</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control" name="alamatreklame"
                                                                value="{{ $dataDetail->alamat }}" >
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Wajib Pajak</td>
                                                <td>
                                                    <div class="input-group">
                                                        <select class="form-control show-tick" id="wilayahwp"
                                                            name="domisiliwp"
                                                            onchange="toggleWilayah('wp')">
                                                            <option value="">-- Pilih Jenis --</option>
                                                            <option value="pribadi" {{ $statusHistory == 'PAJOL' ? ($pelayananExist->domisiliwp == 'pribadi' ? 'selected' : '') : ''}}>Pribadi</option>
                                                            <option value="badanusaha" {{ $statusHistory == 'PAJOL' ? ($pelayananExist->domisiliwp == 'badanusaha' ? 'selected' : '') : ''}}>Badan Usaha</option>
                                                        </select>
                                                    </div>
                                                    <div id="divnikwp" class="input-group" {{ $statusHistory == 'PAJOL' ? ($pelayananExist->domisiliwp == 'pribadi' ? '' : 'style=display:none') : ''}}>
                                                        <label class="form-label">Nomor Induk Kependudukan (NIK) </label>
                                                        <div class="form-line">
                                                            <input type="text" class="form-control" id="nikwp"
                                                                name="nikwp" onKeyPress="return isNumberKey(event);"
                                                                onchange="checkData('wp', 'nik');"
                                                                placeholder="Nomor Induk Kependudukan (NIK)" value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->niknpwpwp : ''}}">
                                                        </div>
                                                        <img src="{{ asset('images/loads.gif') }}" id="nikwp-load"
                                                            style="display: none;">
                                                        <label id="nikwp-error" class="error" for="nikwp"
                                                            style="display: none;"></label>
                                                    </div>
                                                    <div id="divnpwpwp" {{ $statusHistory == 'PAJOL' ? ($pelayananExist->domisiliwp == 'badanusaha' ? '' : 'style=display:none') : ''}}>
                                                        <label class="form-label">Nomor Pokok Wajib Pajak (NPWP) </label>
                                                        <div class="input-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control" id="npwpwp"
                                                                    name="npwpwp" onKeyPress="return isNumberKey(event);"
                                                                    onchange="checkData('wp', 'npwp');"
                                                                    placeholder="Nomor Pokok Wajib Pajak (NPWP) Penjual" value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->niknpwpwp : ''}}">
                                                            </div>
                                                            <img src="{{ asset('images/loads.gif') }}" id="npwpwp-load"
                                                                style="display: none;">
                                                            <label id="npwpwp-error" class="error"
                                                                for="npwpwp" style="display: none;"></label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Nama Wajib Pajak/ Badan Hukum</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" id="pemilikwp" class="form-control"
                                                                name="namawp"
                                                                onchange="checkData('wp', 'nik');"   value="">
                                                        </div>
                                                        <label id="pemilikwp-error" class="error"
                                                            for="pemilikwp" style="display: none;"></label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Alamat Wajib Pajak/ Badan Hukum</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" id="alamatwp" class="form-control"
                                                                name="alamatwp" value="">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        RT
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" id="rtwp" class="form-control"
                                                                    name="rtwp"  value="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        RW
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" id="rwwp" class="form-control"
                                                                    name="rwwp"  value="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        Kode Pos
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" id="kdposwp" class="form-control"
                                                                    name="kdposwp" value="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Kelurahan</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control" id="kelurahanwp"
                                                                name="kelurahanwp" value="">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Kecamatan</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control" id="kecamatanwp"
                                                                name="kecamatanwp" value="">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Kota/Kab. Adm</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control" id="kabkotwp"
                                                                name="kabkotwp"  value="">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Email Wajib Pajak/ Badan Hukum </td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control" name="emailwp"
                                                                id="emailwp" value="">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Nomor Telepon/ HP/ Faks </td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control" name="notelpwp"
                                                                id="notelpwp" onKeyPress="return isNumberKey(event);" value="">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="{{ (!empty($dataDetail->kodebiro) ? '' : 'display:none;') }}">
                                                <td style="width:25%">Nama Biro Reklame<span id="biro-requred" class="col-red"
                                                        > *</span></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select name="idbiro" id="idbiro"
                                                                class="form-control show-tick" data-live-search="true" data-size="8"
                                                                onchange="checkBiro();">
                                                                <option value="" selected>---Pilih Biro---</option>
                                                                @if (count($dataBiro))
                                                                    @foreach ($dataBiro as $biro)
                                                                        <option value="{{ $biro->no }}" {{ $biro->no == $dataDetail->kodebiro ? 'selected="selected"' : '' }}>{{ $biro->no }} -
                                                                            {{ $biro->nama }}
                                                                        </option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="{{ (!empty($dataDetail->kodebiro) ? '' : 'display:none;') }}">
                                                <td style="width:25%">Nilai Kontrak<span id="nilaikontrak-requred"
                                                        class="col-red" > *</span></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control currency nilaikontrak"
                                                                name="nilai_kontrak" maxlength="18"
                                                                id="nilaikontrak" value="{{ $dataDetail->kontrak}}">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Jenis Perhitungan Pajak</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control"
                                                                name="jenisperhitunganpajak"
                                                                value="{{ empty($dataDetail->hitung_reklame) ? 'NILAI SEWA REKLAME' : ($dataDetail->hitung_reklame == 'N' ? 'NILAI SEWA REKLAME' : 'NILAI KONTRAK') }}"
                                                                id="jenisperhitunganpajak" readonly>
                                                            <input type="hidden" class="form-control"
                                                                name="kodejenisperhitungan"
                                                                id="kdperhitunganpajak"
                                                                value="{{ empty($dataDetail->hitung_reklame) ? 'N' : $dataDetail->hitung_reklame }}"
                                                                readonly>
                                                            {{-- <select name="kodejenisperhitungan" id="kdperhitunganpajak" class="form-control show-tick" data-live-search="true" data-size="8" onchange="checkPerhitungan(``);">
                                                                <option value="" selected>---Pilih Jenis Perhitungan Pajak---</option>
                                                                <option value="N" selected>NILAI SEWA REKLAME</option>
                                                                <option value="K" selected>NILAI KONTRAK</option>
                                                            </select> --}}
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>

                                    <hr>
                                    <h4>III. Data Reklame :</h4>
                                    <hr>

                                    <table class="table table-bordered table-striped table-hover" style="width: 100%">

                                        <tr>
                                            <td style="width:25%">Teks Reklame</td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="teks" maxlength="100" value="{{ $dataDetail->teks }}">
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width:25%">Jenis reklame</td>
                                            <td>
                                                @foreach ($dataJenis as $key => $val)
                                                    <div class="col-sm-6" style="margin-bottom: 3px;">
                                                        <input id="{{ $val->kode }}-" type="radio"
                                                            name="kodejenisreklame" value="{{ $val->kode }}"
                                                            {{ $val->namajenis == $dataDetail->namajenis ? 'checked' : '' }}
                                                            onclick="checkJenis(`{{ $val->kode }}`, ``)"
                                                            onchange="checkJenis(`{{ $val->kode }}`, ``)">
                                                        <label for="{{ $val->kode }}-"> {{ $val->namajenis }} </label>
                                                    </div>
                                                @endforeach
                                            </td>
                                        </tr>
                                        <tr {{ in_array($dataDetail->jenis, ['0107', '0900', '1000']) ? '' : 'style=display:none;' }}
                                            id="masadetik">
                                            <td style="width:25%">Input Masa Detik Per hari <span class="col-red">*</span></td>
                                            <td>
                                                <div class="input-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="masadetik"
                                                            id="inputmasadetik" value="{{ $dataDetail->masadetik }}"
                                                            onKeyPress="return isNumberKey(event);" min="0" max="86400" >
                                                    </div>
                                                    <span class="input-group-addon"> Detik</span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width:25%">Alamat/ Tempat Pemasangan</td>
                                            <td>
                                                <table style="width:100%">
                                                    <tr>
                                                        <td style="width:30px;">a.</td>
                                                        <td style="width:80px;">Nama Tempat</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control text_uppercase" name="tempatpasang" value="{{ $dataDetail->nama }}" >
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width:30px;">b.</td>
                                                        <td style="width:80px;">Kota/Kab. Adm</td>
                                                        <td>
                                                            <div class="form-group">
                                                                {{-- <select class="form-control show-tick"
                                                                    id="kabkotpemasangan" name="kabkotpemasangan" > --}}
                                                                    {{-- @foreach (list_kota() as $kd_dati2 => $nm_dati2)
                                                                        <option required="true"
                                                                            value="{{ $kd_dati2 }}" {{ $kd_dati2 == $wilayah_reklame->kd_dati2 ? 'selected="selected"' : ''  }}>
                                                                            {{ $nm_dati2 }}</option>
                                                                    @endforeach --}}
                                                                {{-- </select> --}}
                                                                <input type="text" name="dati2pasang" class="form-control" id="dati2pasang" value="<?= $wilayah_reklame->namawilayah ?>" readonly>
                                                                <input type="hidden" name="kodedati2pasang" id="kodedati2pasang" value="<?= $wilayah_reklame->kd_dati2 ?>" readonly>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width:30px;">c.</td>
                                                        <td style="width:80px;">Kecamatan</td>
                                                        <td>
                                                            <div class="form-group">
                                                                {{-- <select required class="form-control show-tick"
                                                                    id="kecamatanpemasangan"
                                                                    name="kecamatanpemasangan"
                                                                    onchange="get_kelurahan();" disabled>
                                                                    <option required="true" value="{{ $wilayah_reklame->kd_kecamatan }}">{{ $wilayah_reklame->namakecamatan }}</option>
                                                                </select> --}}
                                                                <input type="text" name="kecpasang" class="form-control" id="kecpasang" value="<?= $wilayah_reklame->namakecamatan ?>" readonly>
                                                                <input type="hidden" name="kodekecpasang" id="kodekecpasang" value="<?= $wilayah_reklame->kd_kecamatan ?>" readonly>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width:30px;">d.</td>
                                                        <td style="width:80px;">Kelurahan</td>
                                                        <td>
                                                            <div class="form-group">
                                                                {{-- <select class="form-control show-tick"
                                                                    id="kelurahanpemasangan"
                                                                    name="kelurahanpemasangan" required disabled>
                                                                    <option required="true" value="{{ $wilayah_reklame->kd_kelurahan }}"
                                                                        selected="selected">{{ $wilayah_reklame->nm_kelurahan }}</option>
                                                                </select> --}}
                                                                <input type="text" name="kelpasang" class="form-control" id="kelpasang" value="<?= $wilayah_reklame->namakelurahan ?>" readonly>
                                                                <input type="hidden" name="kodekelpasang" id="kodekelpasang" value="<?= $wilayah_reklame->kd_kelurahan ?>" readonly>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width:30px;">e.</td>
                                                        <td style="width:80px;">Alamat Pemasangan</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control"
                                                                        name="alamatpasang" id="alamatpasang"
                                                                        value="{{ $dataDetail->namajalan }}"
                                                                        onchange="getLongLat(this.value)" readonly>
                                                                </div>

                                                                {{-- <select class="form-control show-tick"
                                                                    id="alamatpemasangan" name="alamatpemasangan" data-live-search="true"
                                                                    required disabled>
                                                                    <option value="" >--Pilih
                                                                        Alamat Pemasangan--</option>
                                                                </select> --}}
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
                                                                        name="nokavpasang" id="nokavpasang"
                                                                        value="{{ $dataDetail->nokav }}" disabled>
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
                                                                        value="{{ $dataDetail->keterangan_objek }}" maxlength="255">
                                                                </div>
                                                            </div>
                                                            <small class="col-red">*Gunakan isian ini untuk menambahkan keterangan data objek reklame anda. (Seperti : Kode Toko, Kode Reklame)</small>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width:25%">Titik Pasang</td>
                                            <td>
                                                <div id="map" style="height: 300px;"></div>
                                                <div class="col-sm-4">
                                                    Longitude
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" id="longitude" class="form-control" name="longitude">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    Latitude
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" id="latitude" class="form-control" name="latitude">
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        {{-- <tr>
                                            <td style="width:25%">NOP PBB</td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="noppbbreklame"
                                                            id="noppbb">
                                                    </div>
                                                </div>
                                            </td>
                                        </tr> --}}
                                        {{-- <tr>
                                            <td style="width:25%">No. Polisi</td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="nopol"
                                                            value="{{ $dataDetail->nopol }}" readonly>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr> --}}
                                        <tr>
                                            <td style="width:25%">Keterangan Reklame</td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="keteranganreklame"
                                                            value="{{ $dataDetail->keterangan }}" >
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        {{-- <tr>
                                            <td style="width:25%">Status Reklame</td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="kodestatusreklame"
                                                            value="{{ $dataDetail->desc_streklame }}" >
                                                        <input type="hidden" class="form-control" name="kodestatusreklame"
                                                            value="{{ $dataDetail->status_reklame }}">
                                                    </div>
                                                </div>
                                            </td>
                                        </tr> --}}
                                        <tr>
                                            <td style="width:25%">Status Reklame</td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        {{-- <input type="text" class="form-control"
                                                            name="kodestatusreklame">
                                                        <input type="hidden" class="form-control"
                                                            name="kodestatusreklame"> --}}

                                                        <select class="form-control show-tick" id="kodestatusreklame"
                                                            name="kodestatusreklame" required>
                                                            <option value="" >--Pilih
                                                                Status Reklame--</option>
                                                            <option value="T" {{ $dataDetail->status_reklame == 'T' ? 'selected="selected"' : '' }} >T E T A P</option>
                                                            <option value="N" {{ $dataDetail->status_reklame == 'N' ? 'selected="selected"' : '' }}>T I D A K T E T A P</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        {{-- <tr>
                                            <td>Status Lokasi Pemasangan</td>
                                            <td>
                                                @foreach ($dataStatus as $key => $status)
                                                    <input id="{{ $status->kode_lokasi }}" type="radio"
                                                        name="kodelokasipemasangan" value="{{ $status->kode_lokasi }}"
                                                        {{ $status->nama_lokasi == $dataDetail->nama_lokasi ? 'checked' : 'disabled' }}>
                                                    <label for="{{ $status->kode_lokasi }}"> {{ $status->nama_lokasi }} </label>
                                                @endforeach
                                            </td>
                                        </tr> --}}
                                        <tr>
                                            <td style="width:25%">Kode/Kelas Jalan</td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="namakelasjalan"
                                                            value="{{ $dataDetail->namakelas }}" readonly>
                                                        <input type="hidden" class="form-control" name="kodekelasjalan"
                                                            value="{{ $dataDetail->kodejalan }}" readonly>
                                                        <input type="hidden" class="form-control" name="kelasjalan"
                                                        value="{{ $dataDetail->kelasjalan }}" readonly>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        {{-- <tr>
                                            <td style="width:25%">Tata letak Pemasangan Reklame</td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="namaletakreklame"
                                                            value="{{ $dataDetail->nama_letak }}" readonly>
                                                        <input type="hidden" class="form-control" name="kodeletakreklame"
                                                            value="{{ $dataDetail->letak_reklame }}" readonly>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr> --}}
                                        <tr>
                                            <td style="width:25%">Tata letak Pemasangan Reklame</td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <select class="form-control show-tick" id="kodeletakreklame"
                                                            name="kodeletakreklame" required>
                                                            <option value="" >-- Pilih
                                                                Tata letak pemasangan --</option>
                                                            <option value="O" {{ $dataDetail->letak_reklame == 'O' ? 'selected="selected"' : '' }}>LUAR RUANGAN</option>
                                                            <option value="I" {{ $dataDetail->letak_reklame == 'I' ? 'selected="selected"' : '' }}>DALAM RUANGAN</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width:25%">Jumlah Pemasangan</td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="jumlahpemasangan"
                                                            value="{{ $dataDetail->jmlpasang }}" >
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width:25%">Ukuran Reklame</td>
                                            <td>
                                                <table width="100%">
                                                    <tr>
                                                        <td >Muka 1 :</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control decimal" max="10000"

                                                                        name="panjang1" onkeyup="return calculateLuas('1')"
                                                                        onchange="return calculateLuas('1')" id="panjang1"
                                                                        value="{{ $dataDetail->panjang1 }}" >
                                                                    <input type="number" style="display:none"
                                                                        name="panjang1_lama"
                                                                        value="{{ $dataDetail->panjang1 }}" readonly>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>x</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control decimal" max="10000"

                                                                        name="lebar1" onkeyup="return calculateLuas('1')"
                                                                        onchange="return calculateLuas('1')" id="lebar1"
                                                                        value="{{ $dataDetail->lebar1 }}" >
                                                                    <input type="number" style="display:none"
                                                                        name="lebar1_lama" value="{{ $dataDetail->lebar1 }}">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>=</td>
                                                        <td>
                                                            <div class="input-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control" name="total1"
                                                                        value="{{ $dataDetail->panjang1 * $dataDetail->lebar1 }}"
                                                                        id="total1" readonly>
                                                                </div>
                                                                <span class="input-group-addon"> m<sup>2</sup></span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td >Muka 2 :</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control decimal"  max="10000"

                                                                        name="panjang2" onkeyup="return calculateLuas('2')"
                                                                        onchange="return calculateLuas('2')" id="panjang2"
                                                                        value="{{ $dataDetail->panjang2 }}" >
                                                                    <input type="number" style="display:none"
                                                                        name="panjang2_lama"
                                                                        value="{{ $dataDetail->panjang2 }}">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>x</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control decimal" max="10000"

                                                                        name="lebar2" onkeyup="return calculateLuas('2')"
                                                                        onchange="return calculateLuas('2')" id="lebar2"
                                                                        value="{{ $dataDetail->lebar2 }}" >
                                                                    <input type="number" style="display:none"
                                                                        name="lebar2_lama" value="{{ $dataDetail->lebar2 }}">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>=</td>
                                                        <td>
                                                            <div class="input-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control" name="total2"
                                                                        value="{{ $dataDetail->panjang2 * $dataDetail->lebar2 }}"
                                                                        id="total2" readonly>
                                                                </div>
                                                                <span class="input-group-addon"> m<sup>2</sup></span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td >Muka 3 :</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control decimal" max="10000"

                                                                        name="panjang3" onkeyup="return calculateLuas('3')"
                                                                        onchange="return calculateLuas('3')" id="panjang3"
                                                                        value="{{ $dataDetail->panjang3 }}" >
                                                                    <input type="number" style="display:none"
                                                                        name="panjang3_lama"
                                                                        value="{{ $dataDetail->panjang3 }}">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>x</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control decimal" max="10000"

                                                                        name="lebar3" onkeyup="return calculateLuas('3')"
                                                                        onchange="return calculateLuas('3')" id="lebar3"
                                                                        value="{{ $dataDetail->lebar3 }}" >
                                                                    <input type="number" style="display:none"
                                                                        name="lebar3_lama" value="{{ $dataDetail->lebar3 }}">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>=</td>
                                                        <td>
                                                            <div class="input-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control" name="total3"
                                                                        value="{{ $dataDetail->panjang3 * $dataDetail->lebar3 }}"
                                                                        id="total3" readonly>
                                                                </div>
                                                                <span class="input-group-addon"> m<sup>2</sup></span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td >Muka 4 :</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control decimal" max="10000"

                                                                        name="panjang4" onkeyup="return calculateLuas('4')"
                                                                        onchange="return calculateLuas('4')" id="panjang4"
                                                                        value="{{ $dataDetail->panjang4 }}" >
                                                                    <input type="number" style="display:none"
                                                                        name="panjang4_lama"
                                                                        value="{{ $dataDetail->panjang4 }}">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>x</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control decimal" max="10000"

                                                                        name="lebar4" onkeyup="return calculateLuas('4')"
                                                                        onchange="return calculateLuas('4')" id="lebar4"
                                                                        value="{{ $dataDetail->lebar4 }}" >
                                                                    <input type="number" style="display:none"
                                                                        name="lebar4_lama" value="{{ $dataDetail->lebar4 }}">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>=</td>
                                                        <td>
                                                            <div class="input-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control" name="total4"
                                                                        value="{{ $dataDetail->panjang4 * $dataDetail->lebar4 }}"
                                                                        id="total4" readonly>
                                                                </div>
                                                                <span class="input-group-addon"> m<sup>2</sup></span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <?php
                                                        $luas = $dataDetail->panjang1 * $dataDetail->lebar1 + $dataDetail->panjang2 * $dataDetail->lebar2 + $dataDetail->panjang3 * $dataDetail->lebar3 + $dataDetail->panjang4 * $dataDetail->lebar4;
                                                        ?>
                                                        <td colspan="4">JUMLAH LUAS REKLAME</td>
                                                        <td>=</td>
                                                        <td valign="middle">
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control"
                                                                        name="luasreklame" readonly
                                                                        style="display:inline-block;width:75%" id="luas"
                                                                        value="{{ $luas }}">
                                                                    <input type="hidden" class="form-control"
                                                                        name="luasreklame_lama" readonly
                                                                        value="{{ $luas }}">
                                                                    m<sup>2</sup>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        {{-- <tr>
                                            <td>Tinggi Reklame (dari tanah sampai dengan ambang bawah bidang reklame) <span class="col-red">*</span>
                                            </td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="tinggireklame"
                                                            id="tinggireklame" value="{{ $dataDetail->tinggi }}"
                                                            maxlength="22" required readonly>
                                                        <input type="hidden" class="form-control" name="tinggireklame_lama"
                                                            value="{{ $dataDetail->tinggi }}" readonly>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr> --}}

                                        {{-- <tr>
                                            <td>Melebihi Sempadan Jalan</td>
                                            <td>
                                                <div class="input-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="lebihsempadan"
                                                            value="{{ $dataDetail->sempadan1 }}" readonly>
                                                    </div>
                                                    <span class="input-group-addon"> m<sup>2</sup></span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width:25%">Jumlah Muka</td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="jumlahmuka"
                                                            value="{{ $dataDetail->muka }}" id="muka" readonly>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr> --}}

                                        {{-- <tr>
                                            <td style="width:25%">Jangka Waktu Pemasangan Lama</td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="tglawal"
                                                            value="{{ \Carbon\Carbon::parse($awalpasang)->format('Y-m-d') }}" readonly
                                                            style="width:43%;display:inline;">&nbsp;&nbsp;
                                                        <sup>s</sup>/<sub>d</sub>&nbsp;&nbsp;
                                                        <input type="text" class="form-control" name="tglakhir"
                                                            value="{{ \Carbon\Carbon::parse($akhirpasang)->format('Y-m-d') }}" readonly
                                                            style="width:43%;display:inline;">
                                                    </div>
                                                </div>
                                            </td>
                                        </tr> --}}
                                        <tr>
                                            <td style="width:25%">Jangka Waktu Pemasangan Baru <span class="col-red">*</span></td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="form-line">

                                                        <input type="text" class="form-control" name="tglawalbaru"
                                                            id="awalpasangbaru"
                                                            value="{{ \Carbon\Carbon::parse($awalpasang)->format('Y-m-d') }}" style="width:43%;display:inline;"  readonly>

                                                        &nbsp;&nbsp;
                                                        <sup>s</sup>/<sub>d</sub>&nbsp;&nbsp;

                                                        <input type="text" class="datepicker form-control akhirpasangbaru"
                                                            placeholder="Please choose a date..."
                                                            data-dtp="dtp_hxvjg" id="akhirpasangbaru" value="{{ \Carbon\Carbon::parse($akhirpasang)->format('Y-m-d') }}" data-batas-pasang="{{ \Carbon\Carbon::parse($awalpasang)->addYears(1)->subDays(1)->format('Y-m-d') }}"
                                                            name="tglakhirbaru" style="width:43%;display:inline;"
                                                            onchange="return validasiTanggalPemasangan()" required>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width:25%">Masa Pajak</td>
                                            <td>
                                                <div class="input-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="masapajak"
                                                            id="masapajak" value="{{ $dataDetail->masapajak }}" readonly>
                                                    </div>
                                                    <span class="input-group-addon"> Hari </span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width:25%">Ketinggian Reklame (dari tanah sampai dengan ambang bawah bidang reklame) <span
                                                    class="col-red">*</span>
                                            </td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control " name="ketinggianreklame"
                                                            id="ketinggianreklame"
                                                            value="{{ $dataDetail->tinggi + $dataDetail->lebar1 }}" maxlength="22" required
                                                            >
                                                        <input type="hidden" class="form-control"
                                                            name="ketinggianreklame_lama"
                                                            value="{{ $dataDetail->tinggi + $dataDetail->lebar1 }}" readonly>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width:25%">Isi Materi Reklame</td>
                                            <td>
                                                @foreach ($dataTipe as $key => $val)
                                                    @php($firstPick = !$key ? 'checked' : '')
                                                    <div class="col-sm-6" style="margin-bottom: 3px;">
                                                        <input id="{{ $val->kodetipe }}-" type="radio"
                                                            name="kodejenisproduk" value="{{ $val->kodetipe }}"
                                                            {{ $firstPick }}>
                                                        <label for="{{ $val->kodetipe }}-"> {{ $val->namatipe }} </label>
                                                    </div>
                                                @endforeach
                                            </td>
                                        </tr>
                                        {{-- <tr>
                                            <td style="width:25%">Nomor Izin PTSP</td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control text_uppercase" name="nomorizinptsp"
                                                            maxlength="100" id="nomorizinptsp">
                                                    </div>
                                                </div>
                                            </td>
                                        </tr> --}}
                                        <tr>
                                            <td>
                                                <div id="kompensasi_true" style="display: none;">
                                                    <div class="form-group m-b-0">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control only-number txt-skpdlb " data-id="" name="no_skpd_lb" maxlength="25" id="no_skpd_lb">
                                                        </div>
                                                    </div>
                                                    <small class="col-red">*Silahkan masukkan nomor skpd yang akan diajukan (SKPD sebelumnya), lalu Tekan <b>Enter</b></small>
                                                </div>
                                                <div id="kompensasi_false" >
                                                    -
                                                </div>
                                                <img src="https://pajol.bapenda/images/loads.gif" id="is-kompensasi-load" style="display: none;">
                                            </td>
                                        </tr>
                                        <tr style="display:none">
                                            <td style="width:25%">Status Produk</td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" name="statusproduk"
                                                            value="{{ $dataDetail->produk_reklame }}" readonly>
                                                        <input type="hidden" class="form-control" name="kodeprodukreklame"
                                                            value="{{ $dataDetail->kd_produk_reklame }}" readonly>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        {{-- <tr>
                                            <td>Tanda Pengenal Usaha</td>
                                            <td>
                                                <div class="input-group">
                                                    <select class="form-control show-tick" id="tandapengenal"
                                                        name="pengenal">
                                                        <option value="">-- Pilih Tanda Pengenal Usaha--</option>
                                                        <option value="Ya">Ya</option>
                                                        <option value="Tidak">Tidak</option>
                                                    </select>
                                                </div>
                                            </td>
                                        </tr> --}}
                                    </table>
                                    <input type="hidden" class="form-control" name="id_pelayanan"
                                        id="id_pelayanan" value="{{ $pelayananid }}">
                                    <input type="hidden" class="form-control" name="nopdreklame"
                                        id="nopd_reklame" value="{{ $dataDetail->nopd }}">
                                    <input type="hidden" class="form-control" name="nomorskpdlama"
                                        id="nomor_skpd_lama" value="{{ $dataDetail->nomorpenetapan }}">
                                    <input type="hidden" class="form-control" name="unit_kewenangan"
                                        id="unit_kewenagnan" value="{{ $dataDetail->unit_kewenangan }}">

                                    {{-- tambahan request sim-r --}}
                                    <input type="hidden" class="form-control" name="npwpd"
                                    id="npwpd" value="{{ (!empty($wp_pemilik)) ? $wp_pemilik->npwpd : '' }}">


                                    <h2>Keterangan Tambahan</h2>

                                    <hr>
                                    <h4>IV. Keterangan :</h4>
                                    <hr>

                                    <div class="row clearfix">
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <textarea rows="6" class="form-control no-resize" id="keterangan"
                                                        placeholder="Berikan keterangan tambahan..." name="keterangan" maxlength="255"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if (!empty($dataPendukung))
                                        @foreach ($dataPendukung as $pendukung)
                                            <div class="row clearfix data-pendukung">
                                                <div class="col-xs-1">
                                                    <img src="{{ asset('images/no-image.jpg') }}" class="img-responsive thumbnail"
                                                        id="display-image-dokumen-pendukung{{ $pendukung->dokumenid }}"
                                                        style="max-width: 80%; max-height: 80px; cursor: pointer;"
                                                        onclick="upload_dokumen_pendukung('{{ $pendukung->dokumenid }}');">
                                                    <input type="file"
                                                        name="imagedokumenpendukung{{ $pendukung->dokumenid }}"
                                                        id="imagedokumenpendukung{{ $pendukung->dokumenid }}"
                                                        style="display: none;" accept="image/*;capture=camera" />
                                                </div>
                                                <div class="col-xs-6">
                                                    <p class="m-b-10 font-bold"> {{ $pendukung->dokumen }} </p>
                                                    <span id="filename-dokumen-pendukung{{ $pendukung->dokumenid }}"> </span>
                                                </div>
                                                <div class="col-xs-3">
                                                    @if (!empty($pendukung->filelampiran))
                                                        <div class="col-xs-1">
                                                            <label>
                                                                <input type="checkbox" class="filled-in"
                                                                    style="margin-left: 50%;left: 0px; opacity: 100"
                                                                    name="use_last_document[{{ $pendukung->dokumenid }}]"
                                                                    value="{{ $pendukung->filelampiran }}">
                                                            </label>
                                                        </div>
                                                        <div class="col-xs-10">
                                                            <p class="m-b-8 font-bold col-red">Gunakan dokumen terdahulu (<a
                                                                    href="{{ url('wp/pelayanan/download_dokumen_khusus/' . str_replace('HCP://', '', $pendukung->filelampiran)) }}"
                                                                    target="_blank">{{ str_replace('HCP://', '', $pendukung->filelampiran) }}</a>)</p>
                                                        </div>
                                                    @else
                                                        <p class="m-b-8 font-bold col-red">Tidak ada dokumen terdahulu</p>
                                                    @endif

                                                </div>
                                            </div>
                                        @endforeach
                                    @endif

                                </div>

                                <div>
                                    <label class="form-label">Syarat dan Ketentuan</label>
                                    {{-- <blockquote>
                                        <p>Dengan menyadari sepenuhnya akan segala akibat termasuk sanksi-sanksi sesuai
                                            dengan ketentuan Perundang-undangan yang berlaku, saya menyatakan bahwa apa yang
                                            telah saya beri tahukan di atas, beserta lampiran-lampirannya adalah benar dan
                                            lengkap.</p>
                                    </blockquote> --}}
                                    <div
                                        style="height: 200px; overflow-y: scroll; font-size: 11px; text-align: justify;padding: 10px;">
                                        <p>
                                            BERDASARKAN PERMOHONAN AKUN PAJAK ONINE YANG SAYA AJUKAN DAN DATA/INFORMASI/
                                            KETERANGAN YANG TELAH SAYA ISI SERTA JELASKAN DALAM FORMULIR REGISTRASI APLIKASI
                                            PAJAK ONLINE (UNTUK SELANJUTNYA DISEBUT SEBAGAI DATA), MAKA DENGAN INI SAYA
                                            MENYATAKAN SEBAGAI BERIKUT: <br>
                                            <ol>
                                                <li>BAHWA SAYA MEMBERIKAN DATA DALAM KEADAAN SEHAT JASMANI DAN ROHANI DAN TIDAK
                                                    DALAM KONDISI DIPAKSA;</li>
                                                <li>BAHWA SAYA ADALAH ORANG YANG BERHAK DAN BERWENANG DALAM MEMBERIKAN DATA;
                                                </li>
                                                <li>BAHWA DATA ADALAH BENAR DAN SAH DAN DAPAT DIPERTANGGUNGJAWABKAN KEBENARAN
                                                    DAN
                                                    KESAHIANNYA;</li>
                                                <li>BAHWA OBJEK PAJAK YANG DIMOHONKAN TIDAK ADA PERMASALAHAN DAN TIDAK DALAM
                                                    SENGKETA KEPEMILIKAN DENGAN PIHAK MANAPUN, BAIK SENGKETA TERHADAP SUBYEK
                                                    PEMEGANG HAK, MAUPUN OBYEK HAK, TANDA-TANDA BATAS ATAU TANAMAN/BANGUNAN YANG
                                                    ADA
                                                    DIATAS OBJEK PAJAK TERSEBUT;</li>
                                                <li>BAHWA AKAN MENGIKUTI SEMUA KETENTUAN YANG ADA PADA PELAYANAN YANG DIBERIKAN;
                                                </li>
                                                <li>BAHWA DATA TIDAK MELANGGAR PERATURAN PERUNDANG-UNDANGAN YANG BERLAKU;</li>
                                                <li>BAHWA DATA TELAH DIISI DENGAN CARA DAN PROSEDUR YANG BENAR DAN TIDAK TERJADI
                                                    KESALAHAN APAPUN TERMASUK TETAPI TIDAK TERBATAS ATAS KESALAHAN PENULISAN,
                                                    DALAM
                                                    BENTUK DAN CARA APAPUN;</li>
                                                <li>BAHWA SAYA MENYADARI BAHWA APAPUN YANG DIKELUARKAN OLEH INSTANSI YANG
                                                    DIMOHON
                                                    BERDASARKAN PERMOHONAN DENGAN DATA INI (TERMASUK TETAPI TIDAK TERBATAS
                                                    KEPADA
                                                    INFORMASI, KETERANGAN, PENJELASAN, SURAT, SURAT KETERANGAN, SURAT KEPUTUSAN,
                                                    SURAT PERSETUJUAN), TIDAK MEMBERIKAN HAK, KEWENANGAN, REKOMENDASI,
                                                    PERSETUJUAN
                                                    APAPUN KECUALI APA YANG BENAR-BENAR DISEBUTKAN DALAM SURAT KETERANGAN, SURAT
                                                    KEPUTUSAN, SURAT PERSETUJUAN DAN/ATAU DALAM BENTUK APAPUN YANG DIBERIKAN
                                                    OLEH
                                                    INSTANSI DAN DAPAT DIBUKTIKAN DENGAN CARA-CARA YANG DIAKUI OLEH ATURAN
                                                    PERUNDANG-UNDANGAN YANG BERLAKU SEBAGAI HASIL/AKIBAT DARI PERMOHONAN
                                                    BERDASARKAN
                                                    DATA;</li>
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
                                                    INSTANSI
                                                    KEPADA SIAPA PERMOHONAN INI SAYA TUJUKAN, SEBAGAI AKIBAT TIDAK TERBUKTINYA
                                                    ANGKA
                                                    [1] SAMPAI DENGAN [6] DARI PERNYATAAN SAYA TERSEBUT DI ATAS BERDASARKAN
                                                    HUKUM/KEPUTUSAN PERADILAN/PERATURAN PERUNDANG-UNDANGAN YANG TERJADI SEBAGAI
                                                    AKIBATNYA;</li>
                                                <li>BADAN PENDAPATAN DAERAH PROVINSI DKI JAKARTA TIDAK BERTANGGUNG JAWAB ATAS
                                                    PIHAK-PIHAK YANG DIRUGIKAN SEBAGAI AKIBAT TIDAK TERBUKTINYA ANGKA [1] SAMPAI
                                                    DENGAN [11] DARI PERNYATAAN SAYA TERSEBUT DI ATAS;</li>
                                                <li>APABILA DIKEMUDIAN HARI DITEMUKAN BAHWA REKLAME TERSEBUT TIDAK MEMILIKI IZIN ATAU MENYALAHI ATURAN YANG BERLAKU TERKAIT PENYELENGGARAAN REKLAME MAKA PEMILIK REKLAME BERSEDIA UNTUK REKLAMENYA DIBONGKAR TANPA MENUNTUT GANTI RUGI PAJAK YANG SUDAH DIBAYARKAN</li>
                                                <li class="text_uppercase">
                                                    Saya menyatakan bahwa isian pada formulir dan lampirannya adalah benar dan lengkap.
                                                </li>
                                                <li class="text_uppercase">
                                                    Terhadap adanya pelanggaran ketentuan tentang izin, tata ruang, dan pelanggaran lainnya; maka reklame ini dapat ditertibkan oleh Organisasi Perangkat Daerah yang berwenang.
                                                </li>
                                                <li class="text_uppercase">
                                                    Saya bersedia membongkar reklame setelah masa pajak berakhir dan melaporkan penutupannya ke UPPPD.
                                                </li>
                                                <li class="text_uppercase">
                                                    Apabila reklame tetap tayang dalam jangka waktu 30 hari setelah berakhirnya masa pajak, maka SKPD dapat diterbitkan untuk masa pajak setelah berakhirnya masa pajak dalam SPOPD ini.
                                                </li>
                                            </ol>
                                        </p>
                                    </div>
                                    <div class="form-group">
                                        <input type="checkbox" name="agreement" id="agreement" class="filled-in chk-col-red"
                                            required>
                                        <label for="agreement">Saya setuju untuk melanjutkan prosesnya</label>
                                    </div>
                                </div>
                                <div style="display: flex; justify-content: flex-end;">
                                    <a href="{{ url()->previous() }}" class="btn btn-danger waves-effect m-r-15"> Kembali
                                    </a>
                                    <input class="btn btn-primary waves-effect" type="submit" name="submit"
                                        value="Simpan">
                                </div>
                            </form>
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
        $(window).keydown(function(event){
            if(event.keyCode == 13) {
                event.preventDefault();
                return false;
            }
        });
        var valid_to_submit = true;
        var skpdlb_valid = false;
        var skpdlb_valid_list = [];


        function setAktifSkpdlb(id) {
            // console.log(id);
            // console.log($('#is_kompensasi'+id).is(":checked"));

            if ($('#is_kompensasi'+id).is(":checked")) {
                $('#kompensasi_true'+id).css("display", "");
                $('#kompensasi_false'+id).css("display", "none");
                $('#no_skpd_lb'+id).val($('#nomor_penetapan').val());
                $('#no_skpd_lb'+id).prop('readonly', true);
            }else{
                $('#kompensasi_true'+id).css("display", "none");
                $('#kompensasi_false'+id).css("display", "");
                // $('#no_skpd_lb' + last_id).val($('#nomor_penetapan').val());
                var no_skpdlb = $('#no_skpd_lb'+id).val();
                skpdlb_valid = false;
                skpdlb_valid_list.splice(skpdlb_valid_list.indexOf(no_skpdlb), 1);
                $('#no_skpd_lb'+id).val('');
                $('#no_skpd_lb'+id).prop('readonly', false);
            }
        }

        function check_skpdlb(val, id) {
            if ($('#is_kompensasi'+id).is(":checked")) {
                $.ajax({
                    url: "{{ url('wp/reklame/checkSkpdlb/') }}",
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        skpd_lb: val,
                        _token: '{{ csrf_token() }}',
                    },
                    success: function(data) {
                        $('#is-kompensasi'+id+'-load').hide();
                        swal("Perhatian", data.message, "success");
                        skpdlb_valid = true;
                        skpdlb_valid_list.push(val);
                    },
                    error: function(data) {
                        $('#is-kompensasi'+id+'-load').hide();
                        swal("Peringatan",data.responseJSON.message, "error");
                        skpdlb_valid = false;
                    },
                    beforeSend: function( xhr ) {
                        $('#is-kompensasi'+id+'-load').show();
                    }
                });
            }
        }

        var $validate_perpanjangan = $('#form-perpanjangan').validate({
            rules: {
                'agreement': {
                    required: true
                },
                'jeniswp': {
                    required: true
                },
                'emailwp': 'email'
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
            invalidHandler: function(event, validator) {
                swal("Perhatian",
                    "Kolom bertanda (*) harus diisi!\ndan Anda harus menyetujui Syarat dan Ketentuan untuk melanjutkan!",
                    "error");
            },
            submitHandler: function(form, event) {
                event.preventDefault();
                console.log('ready submit');
                console.log(valid_to_submit);

                // if ((!skpdlb_valid) && ($('#no_skpd_lb').val())) {
                //     check_skpdlb($('#no_skpd_lb').val());
                // }
                // form.submit();
                // var nilaikontrak = clean_number($('#nilaikontrak').val());
                // let jeniswp = $("input[name='jeniswp']:checked").val().toLowerCase();
                // form.submit();
                // if (nilaikontrak) {
                //     var masapajak = $('#masapajak').val();
                //     var luas = $('#luas').val();

                //     var hasil = false;
                if (valid_to_submit) {
                    var post_data = new FormData($('#form-perpanjangan')[0]);
                    // post_data.append('form_multiple', $('.form-spopd-nav-list').length);
                    // post_data.append('nmkabkotpemasangan', alamat = $("#kabkotpemasangan option:selected")
                    //     .text());
                    // post_data.append('nmkecamatanpemasangan', alamat = $("#kecamatanpemasangan option:selected")
                    //     .text());
                    // post_data.append('nmkelurahanpemasangan', alamat = $("#kelurahanpemasangan option:selected")
                    //     .text());
                    // post_data.append('alamatpasang', alamat = $("#alamatpemasangan option:selected").text());
                    // post_data.append('alamatpasang', alamat = $("#alamatpemasangan option:selected").text());
                    post_data.append('no_skpdlb', (skpdlb_valid && ($('#is_kompensasi').is(":checked") == true)) ? $('#no_skpd_lb').val() : '');


                    $.ajax({
                        url: $('#form-perpanjangan').attr("action"),
                        type: 'POST',
                        data: post_data,
                        processData: false,
                        contentType: false,
                        dataType: "JSON",
                        beforeSend: function() {
                            // block_page('Data sedang di proses . . ');
                            $('#modal-loader').modal({
                                backdrop: 'static',
                                keyboard: false
                            });
                        },
                        success: function(data) {
                            console.log(data);
                            // $.unblockUI();
                            if (data.code == 200) {
                                // eval(data.response.redirect);
                                window.location.href = `{{ url('wp/reklame/') }}`;
                            } else {
                                swal("Perhatian", data.message, "error");
                                $('#modal-loader').modal('hide');
                            }
                        },
                        error: function(data) {
                            $('#modal-loader').modal('hide');
                            // $.unblockUI();
                            // notif('error', data.statusText, data.responseJSON.response.message);
                        },
                        complete: function() {
                            $('#modal-loader').modal('hide');
                        }
                    });
                } else {

                }

                // } else {
                //     form.submit();
                // }
            }
        });
        $(document).ready(function() {
            $('.decimal').keydown(function (e) {
                console.log('decimal execute');
                //Get the occurence of decimal operator
                var match = $(this).val().match(/\./g);
                if(match!=null){
                    // Allow: backspace, delete, tab, escape and enter
                    if ($.inArray(e.keyCode, [46,8, 9, 27, 13, 110]) !== -1 ||
                        // Allow: Ctrl+A
                        (e.keyCode == 65 && e.ctrlKey === true) ||
                        // Allow: home, end, left, right
                        (e.keyCode >= 35 && e.keyCode <= 39)) {
                    // let it happen, don't do anything
                        return;
                    }  // Ensure that it is a number and stop the keypress
                    else if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105 )&&(e.keyCode==190)) {
                        e.preventDefault();
                    }
                }
                else{
                    // Allow: backspace, delete, tab, escape, enter and .
                    if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 110, 190]) !== -1 ||
                        // Allow: Ctrl+A
                        (e.keyCode == 65 && e.ctrlKey === true) ||
                        // Allow: home, end, left, right
                        (e.keyCode >= 35 && e.keyCode <= 39)) {
                            // let it happen, don't do anything
                            return;
                        }
                        // Ensure that it is a number and stop the keypress
                    if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
                        e.preventDefault();
                    }
                }
            });

            $('.decimal').keyup(function () {
                if ($(this).val().indexOf('.') != -1) {
                    if ($(this).val().split(".")[1].length > 3) {
                        if (isNaN(parseFloat(this.value))) return;
                        this.value = parseFloat(this.value).toFixed(3);
                    }
                }
            });
            if ($("input[name='kodejenisreklame']:checked").val() == "0107") {
                $("#masadetik").show();
                $("#inputmasadetik").prop("required", true);
            }
            $(".form-line").removeClass("focused");
            for (index = 1; index <= 4; index++) {
                calculateLuas(index);
            }

            var awal_pasang = $('#awalpasangbaru').data('awalPasang');
            var batas_pasang = $('#akhirpasangbaru').data('batasPasang');

            $('.akhirpasangbaru').bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                clearButton: true,
                weekStart: 1,
                time: false,
                minDate: awal_pasang,
                maxDate: batas_pasang
            });

            $('.currency').inputmask('decimal', {
                'alias': 'numeric',
                'groupSeparator': '.',
                'autoGroup': true,
                'digits': 0,
                'radixPoint': ",",
                'digitsOptional': false,
                'allowMinus': false
            });

            $('.nilaikontrak').change(function() {
                if ($(this).val() < 1) {
                    eval("$validate_perpanjangan.showErrors({'nilai_kontrak[" +
                        last_id +
                        "]': 'Inputan tidak boleh kurang dari 1'});");
                    $(this).val('');
                    $validate_perpanjangan.valid();
                }
            });

            $(".only-number").on("keypress keyup blur", function (event) {
                $(this).val(
                    $(this)
                    .val()
                    .replace(/[^\d.]/ig, "")
                );
                if (!$.inArray(event.which, [44, 46, 188, 190]  ) && (event.which < 48 || event.which > 57)) {
                    event.preventDefault();
                }
            });

            getLongLat(null);

            // var kd_dati2 = $('#kabkotpemasangan').val();

            // $.ajax({
            //     type: "POST",
            //     data: {
            //         kd_dati2: $('#kabkotpemasangan').val(),
            //         _token: '{{ csrf_token() }}',
            //     },
            //     url: "{{ url('get_kecamatan') }}",
            //     success: function(data) {
            //         console.log('get data kecamatan sukses');
            //         //alert("masuk disini");
            //         //alert(data);
            //         $('#kecamatanpemasangan').html(data);
            //         $('#kecamatanpemasangan').val("{{ $wilayah_reklame->kd_kecamatan }}");
            //         $('#kecamatanpemasangan').selectpicker('refresh');
            //         //alert(data);
            //         // console.log()
            //         // get_kelurahan();
            //         //get kelurahan
            //         $.ajax({
            //             type: "POST",
            //             data: {
            //                 kd_dati2: $('#kabkotpemasangan').val(),
            //                 kd_kecamatan: "{{ $wilayah_reklame->kd_kecamatan }}",
            //                 _token: '{{ csrf_token() }}',
            //             },
            //             url: "{{ url('get_kelurahan') }}",
            //             success: function(data) {
            //                 $('#kelurahanpemasangan').html(data);
            //                 $('#kelurahanpemasangan').val("{{ $wilayah_reklame->kd_kelurahan }}");
            //                 $('#kelurahanpemasangan').selectpicker('refresh');

            //                 // get_kelas_jalan();

            //                 //get kelas jalan
            //                 $.ajax({
            //                     type: "GET",
            //                     data: {
            //                         kd_dati2: $('#kabkotpemasangan').val(),
            //                         kd_kecamatan: "{{ $wilayah_reklame->kd_kecamatan }}",
            //                         jenis_reklame: "{{ $dataDetail->jenis }}",
            //                         _token: '{{ csrf_token() }}',
            //                     },
            //                     url: "{{ url('wp/reklame/getAlamatPemasangan/') }}",
            //                     success: function(data) {
            //                         $('#alamatpemasangan').html(data);
            //                         $('#alamatpemasangan').val("{{ $dataDetail->kodejalan }}");
            //                         $('#alamatpemasangan').selectpicker('refresh');
            //                         // console.log(data);

            //                         //get map
            //                         var alamat = $('#alamatpemasangan').val().replace(/JL./g,'JALAN');
            //                         $.ajax({
            //                             url: "https://nominatim.openstreetmap.org/search.php?q=" +
            //                                 alamat + ',' + $('#kelurahanpemasangan')
            //                             .val() + ',' + $('#kecamatanpemasangan').val() +
            //                                 ',' + $('#kabkotpemasangan').val() +
            //                                 '&polygon_geojson=1&format=jsonv2',
            //                             type: 'GET',
            //                             dataType: 'json',
            //                             success: function(data) {
            //                                 console.log('get map address');
            //                                 console.log(data);
            //                                 if (data.length > 0) {
            //                                     var map  = L.map('map').setView([data[0].lat ,data[0].lon], 17);
            //                                     L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 23, attribution: '© OpenStreetMap' }).addTo(map);
            //                                     var marker = L.marker([data[0].lat, data[0].lon]).addTo(map);
            //                                     marker.bindPopup('<b>Titik Pasang</b>').openPopup();
            //                                     map.on('click', function(e) {
            //                                         $('#longitude').val(e.latlng.lng);
            //                                         $('#latitude').val(e.latlng.lat);
            //                                         marker.setLatLng(e.latlng);
            //                                     });

            //                                     $('#longitude').val(data[0].lon);
            //                                     $('#latitude').val(data[0].lat);

            //                                 } else {
            //                                     var map  = L.map('map').setView(['-6.1780197908383965', '106.81855556190779'], 17);
            //                                     L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 23, attribution: '© OpenStreetMap' }).addTo(map);
            //                                     var marker = L.marker(['-6.1780197908383965', '106.81855556190779']).addTo(map);
            //                                     marker.bindPopup('<b>Titik Pasang</b>').openPopup();
            //                                     map.on('click', function(e) {
            //                                         $('#longitude').val(e.latlng.lng);
            //                                         $('#latitude').val(e.latlng.lat);
            //                                         marker.setLatLng(e.latlng);
            //                                     });

            //                                     $('#longitude').val('106.81855556190779');
            //                                     $('#latitude').val('-6.1780197908383965');
            //                                 }
            //                             },
            //                             error: function(data) {
            //                                 console.log('get address error');
            //                                 $('#' + type + pemilik + '-load').hide();
            //                             }
            //                         });
            //                     },
            //                     error: function(data) {
            //                         console.log(data);
            //                     }
            //                 });
            //             },
            //             error: function(data) {
            //                 console.log(data);
            //             }
            //         });
            //     },
            //     error: function(data) {
            //         console.log(data);
            //     }
            // });

            // if (!$('#kabkotpemasangan').val()) {
            //     console.log('get kecamatan');
                // get_kecamatan();
            // }



            $('.btn-add-form-spopd').click(function() {
                var last_id = $('.form-spopd-nav-list').length;
                var max_id = parseInt($('#max_keterlambatan').val());
                $.ajax({
                    url: "{{ url('wp/reklame/pelayanan/form/spopd') }}",
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: last_id,
                        nomor_penetapan: $('#nomor_penetapan').val(),
                        id_pelayanan: $('#id_pelayanan').val()
                    },
                    type: 'GET',
                    success: function(data) {
                        $('.form-spopd-tab-nav').append(
                            '<li role="presentation" class="form-spopd-nav-list"><a href="#form-spopd-' +
                            (last_id + 1) +
                            '" data-toggle="tab" aria-expanded="false">Form SPOPD ' + (
                                last_id + 1) + '</a></li>'
                        ).last();

                        $('.form-spopd-tab-content').append(
                            '<div role="tabpanel" class="tab-pane fade" id="form-spopd-' + (
                                last_id + 1) + '">' + data + '</div>'
                        ).last();

                        $('.form-spopd-tab-nav li:last-child a').tab('show');

                        $('#no_skpd_lb' + last_id).val($('#nomor_penetapan').val());


                        $('.txt-skpdlb').on('blur', function(e) {
                            console.log(e);
                            console.log(e.target.dataset.id);

                            if (e.target.value != '') {
                                check_skpdlb(e.target.value, e.target.dataset.id);
                            }
                        });
                        $('.txt-skpdlb').on('keyup', function(e) {
                            if ((e.target.value != '') && (e.keyCode == 13)) {
                                console.log(e);
                            console.log(e.target.dataset.id);

                                check_skpdlb(e.target.value, e.target.dataset.id);
                            }
                        });

                        // console.log($('#alamatpasang'+last_id).val());
                        // console.log($('#nokavpasang'+last_id).val());
                        // console.log($('#kelurahanpemasangan'+last_id).val());
                        // console.log($('#kecamatanpemasangan'+last_id).val());
                        // console.log($('#kabkotpemasangan'+last_id).val());
                        var alamat = $('#alamatpemasangan' + last_id).val().replace(/JL./g,
                        'JALAN');
                        $.ajax({
                            url: "https://nominatim.openstreetmap.org/search.php?q=" +
                                alamat + ',' + $('#kelurahanpemasangan' + last_id)
                            .val() + ',' + $('#kecamatanpemasangan' + last_id).val() +
                                ',' + $('#kabkotpemasangan' + last_id).val() +
                                '&polygon_geojson=1&format=jsonv2',
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                console.log('get map address');
                                console.log(data);
                                if (data.length > 0) {
                                    eval("var map" + last_id + " = L.map('map" +
                                        last_id + "').setView([" + data[0].lat +
                                        ", " + data[0].lon + "], 17);");
                                    eval("L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 23, attribution: '© OpenStreetMap' }).addTo(map" +
                                        last_id + ")");
                                    eval("var marker" + last_id + " = L.marker([" +
                                        data[0].lat + ", " + data[0].lon +
                                        "]).addTo(map" + last_id + ");");
                                    eval("marker" + last_id +
                                        ".bindPopup('<b>Titik Pasang</b>').openPopup();"
                                        );
                                    eval("map" + last_id +
                                        ".on('click', function(e) { $('#longitude" +
                                        last_id +
                                        "').val(e.latlng.lng); $('#latitude" +
                                        last_id +
                                        "').val(e.latlng.lat); marker" +
                                        last_id + ".setLatLng(e.latlng); });");

                                    $('#longitude' + last_id).val(data[0].lon);
                                    $('#latitude' + last_id).val(data[0].lat);

                                } else {
                                    eval("var map" + last_id + " = L.map('map" +
                                        last_id +
                                        "').setView(['-6.1780197908383965', '106.81855556190779'], 17);"
                                        );
                                    eval("L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 23, attribution: '© OpenStreetMap' }).addTo(map" +
                                        last_id + ")");
                                    eval("var marker" + last_id +
                                        " = L.marker(['-6.1780197908383965', '106.81855556190779']).addTo(map" +
                                        last_id + ");");
                                    eval("marker" + last_id +
                                        ".bindPopup('<b>Titik Pasang</b>').openPopup();"
                                        );
                                    eval("map" + last_id +
                                        ".on('click', function(e) { $('#longitude" +
                                        last_id +
                                        "').val(e.latlng.lng); $('#latitude" +
                                        last_id +
                                        "').val(e.latlng.lat); marker" +
                                        last_id + ".setLatLng(e.latlng); });");

                                    $('#longitude' + last_id).val(
                                        '106.81855556190779');
                                    $('#latitude' + last_id).val(
                                        '-6.1780197908383965');
                                }
                            },
                            error: function(data) {
                                console.log('get address error');
                                $('#' + type + pemilik + '-load').hide();
                            }
                        });
                        // var map = L.map('map'+last_id).setView([51.505, -0.09], 13);
                        // L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        //     maxZoom: 19,
                        //     attribution: '© OpenStreetMap'
                        // }).addTo(map);
                        // console.log(map);
                    },
                    error: function(data) {
                        console.log(data);
                    }
                });

                if (last_id >= max_id) {
                    $('.form-spopd-warning').html('');
                }

            });
        });

        $(function() {
            //Horizontal form basic

            $.AdminBSB.select.activate();
            // $('.akhirpasangbaru').bootstrapMaterialDatePicker({
            //     format: 'YYYY-MM-DD',
            //     clearButton: true,
            //     weekStart: 1,
            //     time: false
            // });
            $('#noppbb').inputmask('99.99.999.999.999.9999.9', {
                placeholder: '__.__.___.___.___.____._'
            });

            // checkWajibPajak();
            $(".btn-add-form-spopd").ready(function() {
                $(".btn-add-form-spopd").trigger('click');
            });

            $('input:text.checked-require').on('keyup', function() {
                console.log('here');
            });
        });

        function setButtonWavesEffect(event) {
            $(event.currentTarget).find('[role="menu"] li a').removeClass('waves-effect');
            $(event.currentTarget).find('[role="menu"] li:not(.readonly) a').addClass('waves-effect');
        }

        function upload_dokumen_pendukung(id) {
            $("#imagedokumenpendukung" + id).trigger("click");
            $("#imagedokumenpendukung" + id).change(function() {
                readURL(this, id)
            })
        }

        function readURL(input, id) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    filename = $('#imagedokumenpendukung' + id).val();
                    var parts = filename.split('.');
                    var ext = parts[parts.length - 1];
                    if (input.files[0].size > 3145728) {
                        swal("Perhatian", "File yang di input tidak boleh lebih dari 3MB.", "error");
                    } else {
                        if (!isImage(ext)) {
                            alert('file yang di input tidak betul.')
                            $('#imagedokumenpendukung' + id).val('');
                            $('#display-image-dokumen-pendukung' + id).attr('src',
                                "{{ asset('images/no-image.jpg') }}");
                        } else {
                            if (ext == 'xls' || ext == 'xlsx') {
                                $('#display-image-dokumen-pendukung' + id).attr('src',
                                    "{{ asset('images/excel.png') }}");
                            } else if (ext == 'pdf') {
                                $('#display-image-dokumen-pendukung' + id).attr('src',
                                    "{{ asset('images/pdf.png') }}");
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

        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;

            return true;
        }

        function toggleWilayah(pemilik) {
            let wilayah = $("#wilayah" + pemilik).val();
            // let type = 'nik';
            if (wilayah === 'pribadi') {
                $('#nik' + pemilik).prop('required', true);
                $('#divnik' + pemilik).show();
                $('#divnpwp' + pemilik).hide();
                $('#npwp' + pemilik).prop('required', false);

                //set off readonly
                $('#pemilik' + pemilik).prop('readonly', false);
                $('#alamat' + pemilik).prop('readonly', false);
                $('#rt' + pemilik).prop('readonly', false);
                $('#rw' + pemilik).prop('readonly', false);
                $('#kdpos' + pemilik).prop('readonly', false);
                $('#kelurahan' + pemilik).prop('readonly', false);
                $('#kecamatan' + pemilik).prop('readonly', false);
                $('#kabkot' + pemilik).prop('readonly', false);

            } else {
                $('#divnpwp' + pemilik).show();
                $('#divnik' + pemilik).hide();
                $('#nik' + pemilik).prop('required', false);
                $('#npwp' + pemilik).prop('required', true);
                //set off readonly
                $('#pemilik' + pemilik).prop('readonly', true);
                $('#alamat' + pemilik).prop('readonly', true);
                $('#rt' + pemilik).prop('readonly', true);
                $('#rw' + pemilik).prop('readonly', true);
                $('#kdpos' + pemilik).prop('readonly', true);
                $('#kelurahan' + pemilik).prop('readonly', true);
                $('#kecamatan' + pemilik).prop('readonly', true);
                $('#kabkot' + pemilik).prop('readonly', true);
            }
            // if (wilayah == 'badanusaha') {
            //     type = 'npwp';
            //     $('#divnpwp' + pemilik).show();
            //     $('#divnik' + pemilik).hide();
            //     if (pemilik === 'pribadi') {
            //         $('#nik' + pemilik).prop('required', false);
            //         $('#npwp' + pemilik).prop('required', true);
            //     }
            // };
        }

        function checkData(pemilik, type) {
            console.log($('#wilayah' + pemilik).val());
            $('#nik' + pemilik + '-error').hide();
            $('#npwp' + pemilik + '-error').hide();
            $('#nik' + pemilik + '-load').hide();
            $('#npwp' + pemilik + '-load').hide();
            id = $('#' + type + pemilik).val();
            if (type == 'npwp') {
                $('#' + type + pemilik + '-load').show();
                $.ajax({
                    url: "{{ url('checkNPWPV2') }}",
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id,
                        type: type
                    },
                    type: 'POST',
                    dataType: 'json',
                    success: function(data) {
                        $('#pemilik' + pemilik).val(data.nama);
                        $('#alamat' + pemilik).val(data.alamat);
                        $('#rt' + pemilik).val(data.rt);
                        $('#rw' + pemilik).val(data.rw);
                        $('#kdpos' + pemilik).val(data.kdpos);
                        $('#kelurahan' + pemilik).val(data.kelurahan);
                        $('#kecamatan' + pemilik).val(data.kecamatan);
                        $('#kabkot' + pemilik).val(data.kabkot);

                        $('#' + type + pemilik + '-load').hide();
                        if (!data.valid) {
                            $('#' + type + pemilik + '-error').html(data.message);
                            $('#' + type + pemilik + '-error').show();
                        }
                    },
                    error: function(data) {
                        $('#' + type + pemilik + '-load').hide();
                        console.log(data);
                    }
                });
            } else if (type == 'nik') {
                if ($('#wilayah' + pemilik).val() == 'pribadi') {
                    checkNIK({
                        'type': type,
                        'pemilik': pemilik,
                        'nik': id,
                        'nama': $('#pemilik' + pemilik).val(),
                        'formid': pemilik.substring(pemilik.length - 1)
                    });
                }
            }
        }

        function checkWajibPajak(id = null) {
            if (id != null) {
                var jeniswp = $("input[name='jeniswp[" + id + "]']:checked").val();
                if (jeniswp == 'PRIBADI') {
                    $('#dikuasakan' + id).show();
                    $('#kdperhitunganpajak' + id).val("N");
                    $('#biro-requred' + id).hide();
                    $("#nilaikontrak" + id).prop("required", false);
                    $("#kuasa" + id).prop("required", true);
                    $('#idbiro' + id).prop('required', false);
                    $('#idbiro' + id).selectpicker('refresh');
                } else if (jeniswp == "BIRO") {
                    $('#dikuasakan' + id).hide();
                    $('#diberikankuasa' + id).hide();
                    $('#jenisperhitunganpajak' + id).val("NILAI KONTRAK");
                    $('#kdperhitunganpajak' + id).val("K");
                    $('#kuasa' + id).prop('checked', false);
                    $('#tidakkuasa' + id).prop('checked', false);
                    $('#biro-requred' + id).show();
                    $("#kuasa" + id).prop("required", false);
                    $("#nilaikontrak" + id).prop("required", true);
                    $('#idbiro' + id).prop('required', true);
                    $('#idbiro' + id).selectpicker('refresh');
                }
                checkBiro(id);
                checkKuasa(id);
            }
        }

        function checkKuasa() {
            var jeniskuasa = $("input[name='jeniskuasa']:checked").val();
            if (jeniskuasa == 'DIKUASAKAN') {
                $('#diberikankuasa').show();
                $('#namakuasa').val('{{ $user->nama }}');
                $('#alamatkuasa').val('{{ $user->alamat }}');
                $('#rtkuasa').val('{{ $user->rt }}');
                $('#rwkuasa').val('{{ $user->rw }}');
                $('#kdposkuasa').val('{{ $user->kdpos }}');
                $('#kelurahankuasa').val('{{ $user->kelurahan }}');
                $('#kecamatankuasa').val('{{ $user->kecamatan }}');
                $('#kabkotkuasa').val('{{ $user->kabkot }}');
                $('#notelpkuasa').val('{{ $user->telp }}');
                $('#emailkuasa').val('{{ $user->alamatemail }}');
                $('#provinsikuasa').val('{{ $user->provinsi }}');
            } else {
                $('#diberikankuasa').hide();
                $('.kuasa').val('')
            }
        }

        function checkBiro() {
            var idbiro = $('#idbiro').val();
            var jeniswp = $("input[name='jeniswp']:checked").val();
            if (idbiro) {
                $('#nilaikontrak-requred').show();
                $('#nilaikontrak').prop('readonly', false);
                $('#nilaikontrak').prop('required', true);
                $('#jenisperhitunganpajak').val("NILAI KONTRAK");
                $('#kdperhitunganpajak').val("K");
            } else {
                $('#nilaikontrak').prop('readonly', true);
                $('#nilaikontrak').prop('required', false);
                $('#nilaikontrak-requred').hide();
                if (jeniswp == 'PRIBADI') {
                    $('#jenisperhitunganpajak').val("NILAI SEWA REKLAME");
                    $('#kdperhitunganpajak').val("N");
                }
            }
            $("#nilaikontrak" + id).val(null)
        }

        function validasiTanggalPemasangan() {

                var awalpasangbaru = new Date($("#awalpasangbaru").val());
                var akhirpasangbaru = new Date($("#akhirpasangbaru").val());
                var batasakhirpasang = new Date($("#awalpasangbaru").val());
                new Date(batasakhirpasang.setFullYear(awalpasangbaru.getFullYear() + 1));
                new Date(batasakhirpasang.setDate(awalpasangbaru.getDate() - 1));
                var difdate = akhirpasangbaru - awalpasangbaru;
                difdate = Math.ceil(difdate / (1000 * 3600 * 24));
                if ($('#akhirpasangbaru').val().length > 0 && akhirpasangbaru > awalpasangbaru) {
                    if (akhirpasangbaru > batasakhirpasang) {
                        swal("Perhatian", "Maksimal Perpanjangan adalah 1 Tahun", "error");
                        $('#akhirpasangbaru').val('');
                        $('#masapajak').val('');
                    } else {
                        $('#masapajak').val(difdate + 1);
                    }
                } else {
                    swal("Perhatian", "Masa Pajak Berakhir terbaru salah!", "error");
                    $('#akhirpasangbaru').val('');
                    $('#masapajak').val('');
                }

        }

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

        function clean_number(numb) {
            var x = parseInt(String(numb).replace(/\./gi, ''));
            if (x > 0) {
                return x;
            } else {
                return 0;
            }
        }

        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;

            return true;
        }

        function checkJenis(jenisreklame, formid) {
            if ($.inArray(jenisreklame, [0900, 0107, 1000])) {
                $("#masadetik" + formid).show();
                $("#inputmasadetik" + formid).prop("required", true);
            } else {
                $("#masadetik" + formid).hide();
                $("#inputmasadetik" + formid).prop("required", false);
            }
        }

        function checkNK(id) {
            console.log(id);
            var nilaikontrak = clean_number($('#nilaikontrak' + id).val());
            var masapajak = $('#masapajak' + id).val();
            var luas = $('#luas' + id).val();
            var nomorpenetapan = $('#nomor_penetapan').val();
            var hasil = false;
            $.ajax({
                url: "{{ url('wp/reklame/checkNK') }}",
                data: {
                    _token: '{{ csrf_token() }}',
                    nomorpenetapan: nomorpenetapan,
                    masapajak: masapajak,
                    luas: luas
                },
                type: 'POST',
                async: false,
                error: function(standarNK) {
                    console.log(standarNK);
                }
            }).then(function(standarNK) {
                // console.log(standarNK);
                // standarNK = parseInt(standarNK);
                // nilaikontrak = parseInt(nilaikontrak);
                if (nilaikontrak < standarNK) {
                    swal("Perhatian",
                        "Maaf nilai kontrak anda lebih kecil dari standard nilai kontrak!",
                        "error");
                }
            });
        }

        function checkPerhitungan(id) {
            console.log($('#kdperhitunganpajak' + id).val());
            if ($('#kdperhitunganpajak' + id).val() == 'K') {
                $('#idbiro' + id).prop('required', true);
                $('#idbiro' + id).selectpicker('refresh');
                $('#nilaikontrak' + id).prop('readonly', false);
                $('#nilaikontrak' + id).prop('required', true);
            } else {
                $('#idbiro' + id).prop('required', false);
                $('#idbiro' + id).selectpicker('refresh');
                $('#nilaikontrak' + id).val('');
                $('#nilaikontrak' + id).prop('readonly', true);
                $('#nilaikontrak' + id).prop('required', false);
            }
        }

        // var $validate_perpanjangan = $('#form-perpanjangan').show();


        function checkNIK(request) {
            $.ajax({
                url: "{{ url('checkNIKV2') }}",
                data: {
                    _token: '{{ csrf_token() }}',
                    id: request.nik,
                    type: 'nik',
                    jeniswp: '1',
                    nama: request.nama,
                    formid: request.formid
                },
                type: 'POST',
                dataType: 'json',
                beforeSend: function() {
                    // $('#loadnik').css('display', '');
                    $('#' + request.type + request.pemilik + '-load').show();
                },
                success: function(data) {
                    $('#' + request.type + request.pemilik + '-load').hide();
                    console.log(request.pemilik);
                    let status_check = data.valid;
                    if (data.NAMA_LGKP == 'Tidak Sesuai') {
                        $('#pemilik' + request.pemilik + '-error').html(
                            'Nama yang anda input tidak sesuai dengan nomor induk kependudukan');
                        $('#pemilik' + request.pemilik + '-error').show();
                        $('#pemilik' + request.pemilik).parents('.form-line').addClass('error');
                        $('#pemilik' + request.pemilik).attr("aria-invalid", true);
                        valid_to_submit = false;
                        eval("$validate_perpanjangan.showErrors({'nama" + request.formid + "[" + request
                            .formid +
                            "]': 'Nama yang anda input tidak sesuai dengan nomor induk kependudukan'});");
                        $validate_perpanjangan.valid();
                    } else {
                        // $validate_perpanjangan.showErrors({
                        //     comp: 'Tidak Sesuai'
                        // });
                        $('#pemilik' + request.pemilik).parents('.form-line').removeClass('error');
                        $('#pemilik' + request.pemilik + '-error').html('');
                        $('#pemilik' + request.pemilik + '-error').hide();
                        $('#pemilik' + request.pemilik).attr("aria-invalid", false);

                        valid_to_submit = true;
                    }


                    // if (data.ALAMAT == 'Tidak Sesuai') {

                    //     $validate_register.showErrors({
                    //         'alamat': 'Tidak Sesuai'
                    //     });
                    //     status_check = false;
                    // }
                    // if (data.NO_RT == 'Tidak Sesuai') {

                    //     $validate_register.showErrors({
                    //         'rt': 'Tidak Sesuai'
                    //     });
                    //     status_check = false;
                    // }
                    // if (data.NO_RW == 'Tidak Sesuai') {
                    //     $validate_register.showErrors({
                    //         'rw': 'Tidak Sesuai'
                    //     });
                    //     status_check = false;
                    // }
                    // if (data.KEL_NAME == 'Tidak Sesuai') {
                    //     $validate_register.showErrors({
                    //         'kelurahan': 'Tidak Sesuai'
                    //     });
                    //     status_check = false;
                    // }
                    // if (data.KEC_NAME == 'Tidak Sesuai') {
                    //     $validate_register.showErrors({
                    //         'kecamatan': 'Tidak Sesuai'
                    //     });
                    //     status_check = false;
                    // }
                    // if (data.KAB_NAME == 'Tidak Sesuai') {
                    //     $validate_register.showErrors({
                    //         'kabupaten': 'Tidak Sesuai'
                    //     });
                    //     status_check = false;
                    // }

                    // if (data.PROP_NAME == 'Tidak Sesuai') {
                    //     $validate_register.showErrors({
                    //         'provinsi': 'Tidak Sesuai'
                    //     });
                    //     status_check = false;
                    // }





                },
                error: function(data) {
                    console.log(data);
                    // $('#wp-' + type + '-error').html(
                    //     "Layanan pengecekan sedang mengalami gangguan, silakan coba beberapa saat lagi!"
                    // );
                    // $('#wp-' + type + '-error').show();
                    // $('#loadwp-' + type).hide();
                }
            });
            // jeniswp = $('input[name=jeniswp]:checked').val();
            // if ($('#perorangan').is(':checked')) {
            //     type = 'nik';
            //     id = $('#wp-nik').val();
            //     nama = $('#wp-nama').val();
            //     alamat = $('#wp-alamat').val();
            //     rt = $('#wp-rt').val();
            //     rw = $('#wp-rw').val();
            //     kelurahan = $('#wp-kelurahan').val();
            //     kecamatan = $('#wp-kecamatan').val();
            //     kabupaten = $('#wp-kabupaten').val();
            // }

            // $('#loadwp-'+type).show();
            // if (jeniswp) {
            //
            // } else {
            //     alert('silahkan pilih dulu jenis wajib pajak');
            //     $('#loadwp-'+type).hide();
            // }
        }

        function copyDataForm(formid, type) {
            var form_before = parseInt(formid) - 1;
            if ($('#copy_' + type).is(':checked')) {
                $('#wilayah' + type + formid).val($('#wilayah' + type + form_before).val());
                $('#wilayah' + type + formid).change();
                if ($('#wilayah' + type + form_before).val() == 'pribadi') {
                    $('#nik' + type + formid).val($('#nik' + type + form_before).val());
                    $('#nik' + type + formid).change();

                    $('#pemilik' + type + formid).val($('#pemilik' + type + form_before).val());
                    $('#pemilik' + type + formid).change();

                    $('#alamat' + type + formid).val($('#alamat' + type + form_before).val());
                    $('#rt' + type + formid).val($('#rt' + type + form_before).val());
                    $('#rw' + type + formid).val($('#rw' + type + form_before).val());
                    $('#kdpos' + type + formid).val($('#kdpos' + type + form_before).val());
                    $('#kelurahan' + type + formid).val($('#kelurahan' + type + form_before).val());
                    $('#kecamatan' + type + formid).val($('#kecamatan' + type + form_before).val());
                    $('#kabkot' + type + formid).val($('#kabkot' + type + form_before).val());
                    $('#notelp' + type + formid).val($('#notelp' + type + form_before).val());
                    $('#notelp' + type + formid).val($('#notelp' + type + form_before).val());
                } else {
                    $('#npwp' + type + formid).val($('#npwp' + type + form_before).val());
                    $('#npwp' + type + formid).change();
                }

                if (type == 'wp') {
                    $('#email' + type + formid).val($('#email' + type + form_before).val());
                    $('#notelp' + type + formid).val($('#notelp' + type + form_before).val());
                    $('#notelp' + type + formid).val($('#notelp' + type + form_before).val());

                }
            } else {
                $('#nik' + type + formid).val('');
                $('#pemilik' + type + formid).val('');
                $('#alamat' + type + formid).val('');
                $('#rt' + type + formid).val('');
                $('#rw' + type + formid).val('');
                $('#kdpos' + type + formid).val('');
                $('#kelurahan' + type + formid).val('');
                $('#kecamatan' + type + formid).val('');
                $('#kabkot' + type + formid).val('');
                $('#notelp' + type + formid).val('');
                $('#notelp' + type + formid).val('');
                $('#npwp' + type + formid).val('');
            }
            //wilayahtiang


        }

        function onMapClick(e, formid) {
            console.log(e);
            console.log(formid);

            // alert("You clicked the map at " + e.latlng);
            eval("marker" + formid + ".setLatLng(e.latlng);");
        }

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
                    // $('#kecamatanpemasangan').val("{{ $wilayah_reklame->kd_kecamatan }}");
                    $('#kecamatanpemasangan').selectpicker('refresh');
                    //alert(data);
                    // console.log()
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
                    // $('#kelurahanpemasangan').val("{{ $wilayah_reklame->kd_kelurahan }}");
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
            var jenis_reklame = $("input[name='kodejenisreklame']:checked").val();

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
                    // $('#alamatpemasangan').val("{{ $dataDetail->kodejalan }}");
                    $('#alamatpemasangan').selectpicker('refresh');
                    // console.log(data);
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }

        function getLongLat(alamats)
        {
            var alamat = (alamats == null) ? $('#alamatpasang').val() : alamats;
            $.ajax({
                url: "https://nominatim.openstreetmap.org/search.php?q=" + alamat + ',' + $('#kelpasang').val() + ',' + $('#kecpasang').val() + ',' + $('#dati2pasang').val() + '&polygon_geojson=1&format=jsonv2',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log('get map address');
                    console.log(data);
                    if (data.length > 0) {
                        var map  = L.map('map').setView([data[0].lat,data[0].lon], 17);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 23, attribution: '© OpenStreetMap' }).addTo(map);
                        var marker = L.marker([ data[0].lat  , data[0].lon ]).addTo(map);
                        marker.bindPopup('<b>Titik Pasang</b>').openPopup();
                        map.on('click', function(e) {
                            $('#longitude').val(e.latlng.lng);
                            $('#latitude').val(e.latlng.lat);
                            marker.setLatLng(e.latlng);
                        });

                        $('#longitude').val(data[0].lon);
                        $('#latitude').val(data[0].lat);
                    } else {
                        var map = L.map('map').setView(['-6.1780197908383965', '106.81855556190779'], 17);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 23, attribution: '© OpenStreetMap' }).addTo(map);
                        var marker = L.marker(['-6.1780197908383965', '106.81855556190779']).addTo(map);
                            marker.bindPopup('<b>Titik Pasang</b>').openPopup();

                        map.on('click', function(e) {
                            $('#longitude').val(e.latlng.lng);
                            $('#latitude').val(e.latlng.lat);
                            marker.setLatLng(e.latlng);
                        });
                        $('#longitude').val('106.81855556190779');
                        $('#latitude').val('-6.1780197908383965');
                    }
                },
                error: function(data) {
                    console.log('get address error');
                    $('#' + type + pemilik + '-load').hide();
                }
            });
        }
    </script>
@endpush
