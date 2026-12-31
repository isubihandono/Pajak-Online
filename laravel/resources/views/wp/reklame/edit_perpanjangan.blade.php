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

                    <h5 style="text-align:center;"> SURAT PENDAFTARAN OBJEK PAJAK DAERAH (SPOPD) <br>
                        PAJAK REKLAME <br>
                        <span style="font-size: 14px; margin-top: 10px; display: inline-block;"> NOMOR
                            {{ $dataDetail->nomorpenetapan }} </span>
                    </h5>

                    <form action="{{ url('wp/reklame/updatePelayanan') }}" method="post" enctype="multipart/form-data"
                        id="form-perpanjangan" name="form-perpanjangan">
                        <input type="hidden" class="form-control" readonly name="id_table_mpelayanan"
                            value="{{ $detailPelayanan->idmpelayanan }}">
                        <input type="hidden" class="form-control" readonly name="id_table_dpelayanan"
                            value="{{ $detailPelayanan->id }}">
                        @csrf
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <td>Unit Pengelola</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" readonly name="unitkerja"
                                                value="{{ $dataDetail->kantor->unitkerja }}">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Jenis Permohonan</td>
                                <td>
                                    {{-- {{ $masterPelayanan->id_pelayanan == 25 ? 'Pendaftaran Baru' : 'Perpanjangan' }} --}}
                                    <input id="baru" type="radio" value="BARU" name="jenispermohonan"
                                        {{ $masterPelayanan->id_pelayanan == 25 ? 'checked="checked"' : 'disabled' }}>
                                    <label for="baru"> Pendaftaran Baru </label>
                                    <input id="perpanjangan" type="radio" value="PERPANJANGAN" name="jenispermohonan"
                                        {{ $masterPelayanan->id_pelayanan == 26 ? 'checked="checked"' : 'disabled' }}>
                                    <label for="perpanjangan"> Perpanjangan </label>
                                </td>
                            </tr>
                            {{-- @if ($masterPelayanan->id_pelayanan == 25) --}}
                                <tr>
                                    <td>Jenis Wajib Pajak <span class="col-red">*</td>
                                    <td>
                                        <?php
                                        $biro = $detailPelayanan->jeniswp == 'BIRO' ? 'checked' : null;
                                        $pribadi = $detailPelayanan->jeniswp == 'PRIBADI' ? 'checked' : null;
                                        ?>
                                        <input id="biro" type="radio" value="BIRO" name="jeniswp"
                                            onclick="return checkWajibPajak();" required {{ $biro }}>
                                        <label for="biro"> Diselenggarakan Pihak Ketiga (Biro Reklame Terdaftar)
                                        </label>
                                        <br />
                                        <input id="pribadi" type="radio" value="PRIBADI" name="jeniswp"
                                            onclick="return checkWajibPajak();" required {{ $pribadi }}>
                                        <label for="pribadi"> Diselenggarakan Sendiri </label>
                                    </td>
                                </tr>
                            {{-- @elseif($masterPelayanan->id_pelayanan == 26)
                            @endif --}}

                            <tr id="dikuasakan" style="display:none">
                                <td>Di Kuasakan <span class="col-red">*</td>
                                <td>
                                    <?php
                                    $kuasa = $detailPelayanan->jeniskuasa == 'DIKUASAKAN' ? 'checked' : null;
                                    $tidakkuasa = $detailPelayanan->jeniskuasa == 'TIDAK DIKUASAKAN' ? 'checked' : null;
                                    ?>
                                    <input id="kuasa" type="radio" value="DIKUASAKAN" name="jeniskuasa"
                                        onclick="return checkKuasa()" {{ $kuasa }}>
                                    <label for="kuasa"> Dikuasakan </label>
                                    <input id="tidakkuasa" type="radio" value="TIDAK DIKUASAKAN" name="jeniskuasa"
                                        onclick="return checkKuasa()" {{ $tidakkuasa }}>
                                    <label for="tidakkuasa"> Tidak Dikuasakan </label>
                                </td>
                            </tr>
                        </table>
                        <div id="wizard_horizontal">
                            <h2>Data Pemilik</h2>

                            <hr>
                            <div id="diberikankuasa" style="display:none">
                                <h4>Nama Yang Diberikan Kuasa :</h4>
                                <hr>
                                <table class="table table-bordered table-striped table-hover">
                                    <tr>
                                        <td>Nama Kuasa</td>
                                        <td>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" class="form-control kuasa" readonly
                                                        name="namakuasa" id="namakuasa">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Alamat Kuasa</td>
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
                                        <td>Kelurahan Kuasa</td>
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
                                        <td>Kecamatan Kuasa</td>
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
                                        <td>Kota/Kab. Adm Kuasa</td>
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
                                        <td>Provinsi Kuasa</td>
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
                                        <td>Nomor Telepon Kuasa</td>
                                        <td>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" class="form-control kuasa"
                                                        name="nomortelpkuasa" id="notelpkuasa" readonly
                                                        onKeyPress="return isNumberKey(event);">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Email Kuasa</td>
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

                            {{-- <hr>
                        <h4>I. Data Pemilik Konstruksi :</h4>
                        <hr>

                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <td>Pemilik Konstruksi</td>
                                <td>
                                    <div class="input-group">
                                        <select class="form-control show-tick" id="wilayahtiang" name="wilayah" onchange="toggleWilayah('tiang')">
                                            <option disabled>-- Pilih Wilayah --</option>
                                            <option value="injakarta">Dalam Jakarta</option>
                                            <option value="outjakarta">Luar Jakarta / Badan Usaha</option>
                                        </select>
                                    </div>
                                    <div id="divniktiang" class="input-group">
                                        <label class="form-label">Nomor Induk Kependudukan (NIK)</label>
                                        <div class="form-line">
                                            <input type="text" class="form-control" id="niktiang" name="niktiang" onKeyPress="return isNumberKey(event);" onchange="checkData('tiang', 'nik');" placeholder="Nomor Induk Kependudukan (NIK)" value="{{ $detailPelayanan->niknpwppemilik }}">
                                        </div>
                                        <img src="{{asset('images/loads.gif')}}" id="niktiang-load" style="display: none;">
                                        <label id="niktiang-error" class="error" for="niktiang" style="display: none;"></label>
                                    </div>
                                    <div id="divnpwptiang" style="display:none">
                                        <label class="form-label">Nomor Pokok Wajib Pajak (NPWP)</label>
                                        <div class="input-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" id="npwptiang" name="npwptiang" onKeyPress="return isNumberKey(event);" onchange="checkData('tiang', 'npwp');" placeholder="Nomor Pokok Wajib Pajak (NPWP) Penjual" value="{{ $detailPelayanan->niknpwppemilik }}">
                                            </div>
                                            <img src="{{asset('images/loads.gif')}}" id="npwptiang-load" style="display: none;">
                                            <label id="npwptiang-error" class="error" for="npwptiang" style="display: none;"></label>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Nama Pemilik Konstruksi</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" value="{{ $detailPelayanan->namapemilik }}" class="form-control" readonly name="namapemilik" id="pemiliktiang">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Alamat Pemilik Konstruksi</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" value="{{ $detailPelayanan->alamatpemilik }}" class="form-control" readonly name="alamattiang" id="alamattiang">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        RT
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" value="{{ $detailPelayanan->rtpemilik }}" class="form-control" readonly name="rttiang" id="rttiang">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        RW
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" value="{{ $detailPelayanan->rwpemilik }}" class="form-control" readonly name="rwtiang" id="rwtiang">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        Kode Pos
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" value="{{ $detailPelayanan->kodepospemilik }}" class="form-control" readonly name="kdpostiang" id="kdpostiang">
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kelurahan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text"  value="{{ $detailPelayanan->kelpemilik }}" class="form-control" readonly name="kelurahantiang" id="kelurahantiang">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kecamatan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" value="{{ $detailPelayanan->kecpemilik }}" class="form-control" readonly name="kecamatantiang" id='kecamatantiang'>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kota/Kab. Adm</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" readonly value="{{ $detailPelayanan->dati2pemilik }}" name="kabkottiang" id='kabkottiang'>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Nomor Telepon Pemilik Konstruksi</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" value="{{ $detailPelayanan->telppemilik }}" name="telppemilik" id='notelptiang' onKeyPress="return isNumberKey(event);">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </table> --}}

                            <hr>
                            <h4>I. Data Pemilik Reklame :</h4>
                            <hr>

                            <table class="table table-bordered table-striped table-hover">
                                <tr>
                                    <td>No Identitas Pemilik</td>
                                    <td>
                                        <div class="input-group">
                                            <select class="form-control show-tick" id="wilayahproduk" name="wilayah"
                                                onchange="toggleWilayah('produk')" {{ $isReadonly }}>
                                                <option value="">-- Pilih Wilayah --</option>
                                                <option {{ $detailPelayanan->domisiliwp == 'pribadi' ? 'selected' : '' }}
                                                    value="pribadi">Pribadi</option>
                                                <option {{ $detailPelayanan->domisiliwp == 'pribadi' ? '' : 'selected' }}
                                                    value="badan">Badan Usaha</option>
                                            </select>
                                        </div>
                                        <div id="divnikproduk" class="input-group">
                                            <label class="form-label">Nomor Induk Kependudukan (NIK)</label>
                                            <div class="form-line">
                                                <input type="text" class="form-control" id="nikproduk"
                                                    name="nikproduk" {{ $isReadonly }} onKeyPress="return isNumberKey(event);"
                                                    onchange="checkData('produk', 'nik');"
                                                    placeholder="Nomor Induk Kependudukan (NIK)"
                                                    value="{{ $detailPelayanan->niknpwppemilikprod }}">
                                            </div>
                                            <img src="{{ asset('images/loads.gif') }}" id="nikproduk-load"
                                                style="display: none;">
                                            <label id="nikproduk-error" class="error" for="nikproduk"
                                                style="display: none;"></label>
                                        </div>
                                        <div id="divnpwpproduk" style="display:none">
                                            <label class="form-label">Nomor Pokok Wajib Pajak (NPWP)</label>
                                            <div class="input-group">
                                                <div class="form-line">
                                                    <input type="text" class="form-control" id="npwpproduk"
                                                        name="npwpproduk" {{ $isReadonly }} onKeyPress="return isNumberKey(event);"
                                                        onchange="checkData('produk', 'npwp');"
                                                        placeholder="Nomor Pokok Wajib Pajak (NPWP) Penjual"
                                                        value="{{ $detailPelayanan->niknpwppemilikprod }}">
                                                </div>
                                                <img src="{{ asset('images/loads.gif') }}" id="npwpproduk-load"
                                                    style="display: none;">
                                                <label id="npwpproduk-error" class="error" for="npwpproduk"
                                                    style="display: none;"></label>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Nama Pemilik Reklame</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" {{ $isReadonly }} class="form-control" name="namapemilikprod"
                                                    value="{{ $detailPelayanan->namapemilikprod }}" id="pemilikproduk">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Alamat Pemilik Reklame</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" {{ $isReadonly }} class="form-control" name="alamatprod"
                                                    value="{{ $detailPelayanan->alamatpemilikprod }}" id="alamatproduk">
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            RT
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" {{ $isReadonly }} class="form-control" name="rtprod"
                                                        value="{{ $detailPelayanan->rtpemilikprod }}" id="rtproduk">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            RW
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" {{ $isReadonly }} class="form-control" name="rwprod"
                                                        value="{{ $detailPelayanan->rwpemilikprod }}" id="rwproduk">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            Kode Pos
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" {{ $isReadonly }} class="form-control" name="kdposprod"
                                                        value="{{ $detailPelayanan->kodepospemilikprod }}"
                                                        id="kdposproduk">
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kelurahan</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" {{ $isReadonly }} class="form-control" name="kelurahanprod"
                                                    value="{{ $detailPelayanan->kelpemilikprod }}" id="kelurahanproduk">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kecamatan</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" {{ $isReadonly }} class="form-control" name="kecprod"
                                                    value="{{ $detailPelayanan->kecpemilikprod }}" id='kecamatanproduk'>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kota/Kab. Adm</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" {{ $isReadonly }} class="form-control" name="kabkotprod"
                                                    value="{{ $detailPelayanan->dati2pemilikprod }}" id='kabkotproduk'>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Nomor Telepon Pemilik Reklame</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" {{ $isReadonly }} class="form-control" name="notelpprod"
                                                    value="{{ $detailPelayanan->telppemilikprod }}" id='notelpproduk'
                                                    onKeyPress="return isNumberKey(event);">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>


                            <h2>Data Reklame</h2>
                            <hr>
                            <h4>II. Data Wajib Pajak :</h4>
                            <hr>

                            <table class="table table-bordered table-striped table-hover">
                                <tr>
                                    <td>Nama Wajib Pajak/ Badan Hukum Lama</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" {{ $isReadonly }} class="form-control" name="namawpreklame"
                                                    value="{{ $detailPelayanan->namawpreklame }}" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Alamat Wajib Pajak/ Badan Hukum Lama</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" {{ $isReadonly }} class="form-control" name="alamatreklame"
                                                    value="{{ $detailPelayanan->alamatwpreklame }}" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Wajib Pajak</td>
                                    <td>
                                        <?php
                                        $injakarta = $detailPelayanan->domisiliwp == 'pribadi' ? 'selected' : null;
                                        $outjakarta = $detailPelayanan->domisiliwp == 'badan' ? 'selected' : null;
                                        $nikwp = $detailPelayanan->domisiliwp == 'pribadi' ? 'value=' . $detailPelayanan->niknpwpwp : null;
                                        $npwpwp = $detailPelayanan->domisiliwp == 'badan' ? 'value=' . $detailPelayanan->niknpwpwp : null;
                                        ?>

                                        <div class="input-group">
                                            <select class="form-control show-tick" {{ $isReadonly }} id="wilayahwp" name="domisiliwp"
                                                onchange="toggleWilayah('wp')">
                                                <option disabled>-- Pilih Wilayah --</option>
                                                <option value="pribadi" {{ $injakarta }}>Pribadi</option>
                                                <option value="badan" {{ $outjakarta }}>Badan Usaha
                                                </option>
                                            </select>
                                        </div>
                                        <div id="divnikwp" class="input-group">
                                            <label class="form-label">Nomor Induk Kependudukan (NIK)
                                                {!! $masterPelayanan->id_pelayanan == 26 ? '' : '<span class="col-red">*</span>' !!}</label>
                                            <div class="form-line">
                                                <input type="text" {{ $isReadonly }} class="form-control" id="nikwp" name="nikwp"
                                                    onKeyPress="return isNumberKey(event);"
                                                    onchange="checkData('wp', 'nik');"
                                                    placeholder="Nomor Induk Kependudukan (NIK)"
                                                    {{ $masterPelayanan->id_pelayanan == 26 ? '' : 'required' }}
                                                    {{ $nikwp }}>
                                            </div>
                                            <img src="{{ asset('images/loads.gif') }}" id="nikwp-load"
                                                style="display: none;">
                                            <label id="nikwp-error" class="error" for="nikwp"
                                                style="display: none;"></label>
                                        </div>
                                        <div id="divnpwpwp" style="display:none">
                                            <label class="form-label">Nomor Pokok Wajib Pajak (NPWP)
                                                {{ $masterPelayanan->id_pelayanan == 26 ? '' : '<span class="col-red">*</span>' }}</label>
                                            <div class="input-group">
                                                <div class="form-line">
                                                    <input type="text" class="form-control" id="npwpwp"
                                                        name="npwpwp" onKeyPress="return isNumberKey(event);"
                                                        onchange="checkData('wp', 'npwp');" {{ $isReadonly }}
                                                        placeholder="Nomor Pokok Wajib Pajak (NPWP) Penjual"
                                                        {{ $masterPelayanan->id_pelayanan == 26 ? '' : 'required' }}
                                                        {{ $npwpwp }}>
                                                </div>
                                                <img src="{{ asset('images/loads.gif') }}" id="npwpwp-load"
                                                    style="display: none;">
                                                <label id="npwpwp-error" class="error" for="npwpwp"
                                                    style="display: none;"></label>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Nama Wajib Pajak/ Badan Hukum</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" id="pemilikwp" {{ $isReadonly }} class="form-control" name="namawp"
                                                    value="{{ $dataDetail->namawp }}" {{ $masterPelayanan->id_pelayanan == 26 ? '' : 'required' }}>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Alamat Wajib Pajak/ Badan Hukum</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" id="alamatwp" {{ $isReadonly }} class="form-control"
                                                    name="alamatwp" value="{{ $dataDetail->alamatwp }}" {{ $masterPelayanan->id_pelayanan == 26 ? '' : 'required' }}>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            RT
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" id="rtwp" {{ $isReadonly }} class="form-control"
                                                        name="rtwp" value="{{ $dataDetail->rtwp }}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            RW
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" id="rwwp" {{ $isReadonly }} class="form-control"
                                                        name="rwwp" value="{{ $dataDetail->rwwp }}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            Kode Pos
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" id="kdposwp" {{ $isReadonly }} class="form-control"
                                                        name="kdposwp" value="{{ $dataDetail->kdposwp }}">
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kelurahan</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" {{ $isReadonly }} id="kelurahanwp"
                                                    name="kelurahanwp" value="{{ $dataDetail->kelwp }}">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kecamatan</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" {{ $isReadonly }} id="kecamatanwp"
                                                    name="kecamatanwp" value="{{ $dataDetail->kecwp }}">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kota/Kab. Adm</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" {{ $isReadonly }} id="kabkotwp"
                                                    name="kabkotwp" value="{{ $dataDetail->dati2wp }}">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Email Wajib Pajak/ Badan Hukum <span class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" {{ $isReadonly }} name="emailwp" id="emailwp"
                                                    required value="{{ $detailPelayanan->emailwp }}">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Nomor Telepon/ HP/ Faks <span class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" {{ !empty($detailPelayanan->telpwp) ? $isReadonly : '' }} name="notelpwp"
                                                    id="notelpwp" required onKeyPress="return isNumberKey(event);"
                                                    value="{{ $detailPelayanan->telpwp }}">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Nama Biro Reklame<span id="biro-requred" class="col-red" style="display:none;">
                                            *</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <select name="idbiro" id="idbiro" class="form-control show-tick"
                                                    data-live-search="true" data-size="8" onchange="checkBiro();" {{ $isReadonly }}>
                                                    <option value="" selected>---Pilih Biro---</option>
                                                    @if (count($dataBiro))
                                                        @foreach ($dataBiro as $biro)
                                                            @if ($biro->no == $detailPelayanan->idbiro)
                                                                <option value="{{ $biro->no }}" selected>
                                                                    {{ $biro->no }} - {{ $biro->nama }}</option>
                                                            @else
                                                                <option value="{{ $biro->no }}">{{ $biro->no }} -
                                                                    {{ $biro->nama }}</option>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Nilai Kontrak<span id="nilaikontrak-requred" class="col-red"
                                            style="display:none;"> *</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control currency" name="nilai_kontrak"
                                                    readonly id="nilaikontrak"
                                                    value="{{ $detailPelayanan->nilai_kontrak }}">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Jenis Perhitungan Pajak</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="jenisperhitunganpajak"
                                                    id="jenisperhitunganpajak"
                                                    value="{{ empty($dataDetail->hitung_reklame) ? 'NILAI SEWA REKLAME' : ($dataDetail->hitung_reklame == 'N' ? 'NILAI SEWA REKLAME' : 'NILAI KONTRAK') }}"
                                                    readonly>
                                                <input type="hidden" class="form-control" name="kodejenisperhitungan"
                                                    id="kdperhitunganpajak"
                                                    value="{{ empty($dataDetail->hitung_reklame) ? 'N' : $dataDetail->hitung_reklame }}"
                                                    readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <hr>
                            <h4>III. Data Reklame :</h4>
                            <hr>

                            <table class="table table-bordered table-striped table-hover">
                                <tr>
                                    <td>Nomor Izin PTSP</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="nomorizinptsp"
                                                    maxlength="100" id="nomorizinptsp"
                                                    value="{{ $detailPelayanan->nomorizinptsp }}"
                                                    {{ $isReadonly }}>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Teks Reklame</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="teksreklame"
                                                    value="{{ $detailPelayanan->teksreklame }}"
                                                    {{ $isReadonly }}>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Jenis reklame</td>
                                    <td>
                                        @foreach ($dataJenis as $key => $val)
                                            <div class="col-sm-6" style="margin-bottom: 3px;">
                                                <input id="{{ $val->kode }}" type="radio" name="kodejenisreklame"
                                                    value="{{ $val->kode }}"
                                                    {{ $val->namajenis == $dataDetail->namajenis ? 'checked' : 'disabled' }} {{ $isReadonly }}>
                                                <label for="{{ $val->kode }}"> {{ $val->namajenis }} </label>
                                            </div>
                                        @endforeach
                                    </td>
                                </tr>
                                <tr style="display:none" id="masadetik">
                                    <td>Input Masa Detik Perhari <span class="col-red">*</span></td>
                                    <td>
                                        <div class="input-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="masadetik"
                                                    id="inputmasadetik" onKeyPress="return isNumberKey(event);"
                                                    min="1" max="86400"
                                                    value="{{ $detailPelayanan->masadetikperhari }}" {{ $isReadonly }}>
                                            </div>
                                            <span class="input-group-addon"> Detik</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Alamat/ Tempat Pemasangan</td>
                                    @if ($masterPelayanan->id_pelayanan == 26)
                                        <td>
                                            <table style="width:100%">
                                                <tr>
                                                    <td style="width:30px;">a.</td>
                                                    <td style="width:80px;">Nama Tempat</td>
                                                    <td>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control"
                                                                    name="tempatpasang"
                                                                    value="{{ $detailPelayanan->tempatpasang }}"
                                                                    {{ $isReadonly }}>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:30px;">b.</td>
                                                    <td style="width:80px;">Alamat Pemasangan</td>
                                                    <td>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control"
                                                                    name="alamatpasang"
                                                                    value="{{ $detailPelayanan->alamatpasang }}"
                                                                    {{ $isReadonly }}>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:30px;">c.</td>
                                                    <td style="width:80px;">No. Kavling</td>
                                                    <td>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control" name="nokavpasang"
                                                                    value="{{ $detailPelayanan->nokavpasang }}"
                                                                    {{ $isReadonly }}>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:30px;">d.</td>
                                                    <td style="width:80px;">Kelurahan</td>
                                                    <td>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control"
                                                                    name="kelurahanpemasangan"
                                                                    value="{{ $detailPelayanan->kelpasang }}"
                                                                    {{ $isReadonly }}>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:30px;">e.</td>
                                                    <td style="width:80px;">Kecamatan</td>
                                                    <td>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control"
                                                                    name="kecamatanpemasangan"
                                                                    value="{{ $detailPelayanan->kecpasang }}"
                                                                    {{ $isReadonly }}>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:30px;">f.</td>
                                                    <td style="width:80px;">Kota/Kab. Adm</td>
                                                    <td>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control"
                                                                    name="kabkotpemasangan"
                                                                    value="{{ $detailPelayanan->dati2pasang }}"
                                                                    {{ $isReadonly }}>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    @else
                                        <td>
                                            <table style="width:100%">
                                                <tr>
                                                    <td style="width:30px;">a.</td>
                                                    <td style="width:80px;">Nama Tempat</td>
                                                    <td>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control text_uppercase" value="{{ $detailPelayanan->tempatpasang }}" name="tempatpasang">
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
                                                                onchange="get_kecamatan();" required>
                                                                <option value="">--Pilih Kabupaten/Kota--</option>
                                                                @foreach (list_mst_kota() as $kd_dati2 => $nm_dati2)
                                                                    <option {{ $kd_dati2 == $dataDetail->kodedati2pasang ? 'selected' : '' }}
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
                                                            <select required class="form-control show-tick"
                                                                id="kecamatanpemasangan"
                                                                name="kecamatanpemasangan"
                                                                onchange="get_kelurahan();">
                                                                <option required="true" value="">--Pilih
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
                                                                name="kelurahanpemasangan" required>
                                                                <option required="true" value=""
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
                                                            {{-- <div class="form-line">
                                                                <input type="text" class="form-control"
                                                                    name="alamatpasang" id="alamatpasang"
                                                                    value=""
                                                                    onchange="getLongLat(this.value)">
                                                            </div> --}}

                                                            <select class="form-control show-tick"
                                                                id="alamatpemasangan" name="alamatpemasangan" data-live-search="true"
                                                                required>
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
                                                                    name="nokavpasang" id="nokavpasang"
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
                                                                    value="" maxlength="255">
                                                            </div>
                                                        </div>
                                                        <small class="col-red">*Gunakan isian ini untuk menambahkan keterangan data objek reklame anda. (Seperti : Kode Toko, Kode Reklame)</small>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    @endif
                                </tr>
                                <tr>
                                    <td style="width:25%">Titik Pasang</td>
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
                                                            class="form-control" name="longitude" value="{{ $dataDetail->longitude }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                Latitude
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" id="latitude"
                                                            class="form-control" name="latitude" value="{{ $dataDetail->latitude }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="form-group">
                                                    {{-- <i class="material-icons" style="cursor: pointer;" title="Cek Titik" onclick="checkByLonLat()">add_location</i> --}}
                                                    {{-- <input class="btn btn-info waves-effect" type="button" name="cek_titik" onclick="checkByLonLat()" value="Cek Titik"> --}}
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
                                {{-- <tr>
                                <td>NOP PBB</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="noppbbreklame" id="noppbb" value="{{ $detailPelayanan->noppbbreklame }}">
                                        </div>
                                    </div>
                                </td>
                            </tr> --}}
                                <tr>
                                    <td>No. Polisi</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="nopol"
                                                    value="{{ $dataDetail->nopol }}"
                                                    {{ $masterPelayanan->id_pelayanan == 26 ? 'readonly' : '' }}>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Keterangan Reklame</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="keteranganreklame"
                                                    value="{{ $dataDetail->keterangan }}"
                                                    {{ $masterPelayanan->id_pelayanan == 26 ? 'readonly' : '' }}>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Status Reklame</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                {{-- <input type="text" class="form-control" name="kodestatusreklame" value=" {{ $dataDetail->kodestatusreklame == 'T' : 'Tetap' : 'Tida' }}" readonly>
                                            <input type="hidden" class="form-control" name="kodestatusreklame" value="{{ $dataDetail->kodestatusreklame }}"> --}}
                                                <select class="form-control show-tick" id="kodestatusreklame"
                                                    name="kodestatusreklame" required
                                                    {{ $masterPelayanan->id_pelayanan == 26 ? 'disabled' : '' }}>
                                                    <option value="" selected="selected">--Pilih
                                                        Status Reklame--</option>
                                                    <option value="T"
                                                        {{ $detailPelayanan->kodestatusreklame == 'T' ? 'selected' : '' }}>
                                                        T E T
                                                        A P</option>
                                                    <option value="N"
                                                        {{ $detailPelayanan->kodestatusreklame == 'T' ? '' : 'selected' }}>
                                                        T I D
                                                        A K T E T A P</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                {{-- <tr>
                                <td>Status Lokasi Pemasangan</td>
                                <td>
                                    @foreach ($dataStatus as $key => $status)
                                    <input id="{{$status->kode_lokasi}}" type="radio" name="kodelokasipemasangan" value="{{$status->kode_lokasi}}" {{$status->nama_lokasi==$dataDetail->nama_lokasi ? 'checked' : "disabled"}}>
                                    <label for="{{$status->kode_lokasi}}"> {{$status->nama_lokasi}} </label>
                                    @endforeach
                                </td>
                            </tr> --}}
                                <tr>
                                    <td>Kode/Kelas Jalan</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="namakelasjalan" id="namakelasjalan"
                                                    value="{{ $dataDetail->namakelas }}" readonly >
                                                <input type="hidden" class="form-control" name="kodekelasjalan" id="kodekelasjalan"
                                                    value="{{ $dataDetail->kelasjalan }}"
                                                    {{ $masterPelayanan->id_pelayanan == 26 ? 'readonly' : '' }}>
                                                <input type="hidden" class="form-control" name="kodejalan" id="kodejalan"
                                                    value="{{ $dataDetail->kodejalan }}"
                                                    {{ $masterPelayanan->id_pelayanan == 26 ? 'readonly' : '' }}>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Tata letak Pemasangan Reklame</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                {{-- <input type="text" class="form-control" name="namaletakreklame" value="{{$dataDetail->nama_letak}}" readonly>
                                            <input type="hidden" class="form-control" name="kodeletakreklame" value="{{$dataDetail->letak_reklame}}" readonly> --}}
                                                <select class="form-control show-tick" id="kodeletakreklame"
                                                    name="kodeletakreklame" required>
                                                    <option value="" selected="selected">-- Pilih
                                                        Tata letak pemasangan --</option>
                                                    <option value="O"
                                                        {{ $dataDetail->kodeletakreklame == 'O' ? 'selected' : '' }}>LUAR
                                                        RUANGAN</option>
                                                    <option value="I"
                                                        {{ $dataDetail->kodeletakreklame == 'I' ? 'selected' : '' }}>DALAM
                                                        RUANGAN</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Ukuran Reklame</td>
                                    <td>
                                        <table width="75%">
                                            <tr>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="number" class="form-control" name="panjang1"
                                                                max="10000" onkeyup="return calculateLuas('1')"
                                                                onchange="return calculateLuas('1')"
                                                                oninput="this.value = Math.abs(this.value)" id="panjang1"
                                                                value="{{ $detailPelayanan->panjang1 }}"
                                                                {{ $masterPelayanan->id_pelayanan == 26 ? 'readonly' : '' }}>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>x</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="number" class="form-control" name="lebar1"
                                                                max="10000" onkeyup="return calculateLuas('1')"
                                                                onchange="return calculateLuas('1')"
                                                                oninput="this.value = Math.abs(this.value)" id="lebar1"
                                                                value="{{ $detailPelayanan->lebar1 }}"
                                                                {{ $masterPelayanan->id_pelayanan == 26 ? 'readonly' : '' }}>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>=</td>
                                                <td>
                                                    <div class="input-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control" name="total1"
                                                                value="{{ $detailPelayanan->panjang1 * $detailPelayanan->lebar1 }}"
                                                                id="total1" readonly>
                                                        </div>
                                                        <span class="input-group-addon"> m<sup>2</sup></span>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="number" class="form-control" name="panjang2"
                                                                max="10000" onkeyup="return calculateLuas('2')"
                                                                onchange="return calculateLuas('2')"
                                                                oninput="this.value = Math.abs(this.value)" id="panjang2"
                                                                value="{{ $detailPelayanan->panjang2 }}"
                                                                {{ $masterPelayanan->id_pelayanan == 26 ? 'readonly' : '' }}>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>x</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="number" class="form-control" name="lebar2"
                                                                max="10000" onkeyup="return calculateLuas('2')"
                                                                onchange="return calculateLuas('2')"
                                                                oninput="this.value = Math.abs(this.value)" id="lebar2"
                                                                value="{{ $detailPelayanan->lebar2 }}"
                                                                {{ $masterPelayanan->id_pelayanan == 26 ? 'readonly' : '' }}>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>=</td>
                                                <td>
                                                    <div class="input-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control" name="total2"
                                                                value="{{ $detailPelayanan->panjang2 * $detailPelayanan->lebar2 }}"
                                                                id="total2" readonly>
                                                        </div>
                                                        <span class="input-group-addon"> m<sup>2</sup></span>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="number" class="form-control" name="panjang3"
                                                                max="10000" onkeyup="return calculateLuas('3')"
                                                                onchange="return calculateLuas('3')"
                                                                oninput="this.value = Math.abs(this.value)" id="panjang3"
                                                                value="{{ $detailPelayanan->panjang3 }}"
                                                                {{ $masterPelayanan->id_pelayanan == 26 ? 'readonly' : '' }}>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>x</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="number" class="form-control" name="lebar3"
                                                                max="10000" onkeyup="return calculateLuas('3')"
                                                                onchange="return calculateLuas('3')"
                                                                oninput="this.value = Math.abs(this.value)" id="lebar3"
                                                                value="{{ $detailPelayanan->lebar3 }}"
                                                                {{ $masterPelayanan->id_pelayanan == 26 ? 'readonly' : '' }}>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>=</td>
                                                <td>
                                                    <div class="input-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control" name="total3"
                                                                value="{{ $detailPelayanan->panjang3 * $detailPelayanan->lebar3 }}"
                                                                id="total3" readonly>
                                                        </div>
                                                        <span class="input-group-addon"> m<sup>2</sup></span>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="number" class="form-control" name="panjang4"
                                                                max="10000" onkeyup="return calculateLuas('4')"
                                                                onchange="return calculateLuas('4')"
                                                                oninput="this.value = Math.abs(this.value)" id="panjang4"
                                                                value="{{ $detailPelayanan->panjang4 }}"
                                                                {{ $masterPelayanan->id_pelayanan == 26 ? 'readonly' : '' }}>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>x</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="number" class="form-control" name="lebar4"
                                                                max="10000" onkeyup="return calculateLuas('4')"
                                                                onchange="return calculateLuas('4')"
                                                                oninput="this.value = Math.abs(this.value)" id="lebar4"
                                                                value="{{ $detailPelayanan->lebar4 }}"
                                                                {{ $masterPelayanan->id_pelayanan == 26 ? 'readonly' : '' }}>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>=</td>
                                                <td>
                                                    <div class="input-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control" name="total4"
                                                                value="{{ $detailPelayanan->panjang4 * $detailPelayanan->lebar4 }}"
                                                                id="total4" readonly>
                                                        </div>
                                                        <span class="input-group-addon"> m<sup>2</sup></span>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <?php
                                                $luas = $detailPelayanan->panjang1 * $detailPelayanan->lebar1 + $detailPelayanan->panjang2 * $detailPelayanan->lebar2 + $detailPelayanan->panjang3 * $detailPelayanan->lebar3 + $detailPelayanan->panjang4 * $detailPelayanan->lebar4;
                                                ?>
                                                <td colspan="3">JUMLAH LUAS REKLAME</td>
                                                <td>=</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control" name="luasreklame"
                                                                readonly style="display:inline-block;width:75%"
                                                                id="luas" value="{{ $luas }}">
                                                            m<sup>2</sup>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                {{-- <tr>
                                <td>Tinggi Reklame (dari tanah sampai dengan ambang bawah bidang reklame) <span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="tinggireklame" maxlength="22" id="tinggireklame" value="{{$detailPelayanan->tinggireklame}}" required>
                                        </div>
                                    </div>
                                </td>
                            </tr> --}}
                                <tr>
                                    <td>Ketinggian Reklame (dari tanah sampai dengan ambang atas bidang reklame) <span
                                            class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="ketinggianreklame"
                                                    maxlength="22" id="ketinggianreklame"
                                                    value="{{ $detailPelayanan->tinggi + $detailPelayanan->lebar1 }}"
                                                    required {{ $masterPelayanan->id_pelayanan == 26 ? 'readonly' : '' }}>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                {{-- <tr>
                                <td>Melebihi Sempadan Jalan</td>
                                <td>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="lebihsempadan" value="{{$dataDetail->sempadan1}}"  readonly>
                                        </div>
                                        <span class="input-group-addon"> m<sup>2</sup></span>
                                    </div>
                                </td>
                            </tr> --}}
                                <tr>
                                    <td>Jumlah Muka</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="jumlahmuka"
                                                    value="{{ $detailPelayanan->jumlahmuka }}" id="muka" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Jumlah Pemasangan</td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="jumlahpemasangan"
                                                    value="{{ $dataDetail->jmlpasang }}" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                {{-- <tr>
                                <td>Jangka Waktu Pemasangan Lama</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="tglawal" value="{{ date('Y-m-d',strtotime($dataDetail->tglawalbaru)) }}" readonly style="width:43%;display:inline;">&nbsp;&nbsp;
                                            <sup>s</sup>/<sub>d</sub>&nbsp;&nbsp;
                                            <input type="text" class="form-control" name="tglakhir" value="{{ date('Y-m-d',strtotime($dataDetail->tglakhirbaru)) }}" readonly style="width:43%;display:inline;">
                                        </div>
                                    </div>
                                </td>
                            </tr> --}}
                                <tr>
                                    <td>Jangka Waktu Pemasangan Baru <span class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <?php
                                                $oldDate = new Carbon\Carbon($dataDetail->akhirpasang);
                                                $oldDate->addDays(1);
                                                ?>
                                                <input type="text" class="form-control" name="tglawalbaru"
                                                    id="awalpasangbaru" value="{{ date('Y-m-d', strtotime($awalpasangbaru)) }}"
                                                    style="width:43%;display:inline;" readonly>

                                                &nbsp;&nbsp;
                                                <sup>s</sup>/<sub>d</sub>&nbsp;&nbsp;

                                                <input type="text" class="datepicker form-control"
                                                    placeholder="Please choose a date..." data-dtp="dtp_hxvjg"
                                                    id="akhirpasangbaru" name="tglakhirbaru"
                                                    style="width:43%;display:inline;"
                                                    onchange="return validasiTanggalPemasangan()" required
                                                    value="{{ $akhirpasangbaru }}">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Masa Pajak</td>
                                    <td>
                                        <div class="input-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="masapajak"
                                                    id="masapajak" readonly value="{{ $detailPelayanan->masapajak }}">
                                            </div>
                                            <span class="input-group-addon"> Hari </span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Jenis Produk Reklame</td>
                                    <td>
                                        @foreach ($dataTipe as $key => $val)
                                            {{-- @php($firstPick = !$key ? 'checked' : 'disabled') --}}
                                            <div class="col-sm-6" style="margin-bottom: 3px;">
                                                <input id="{{ $val->kodetipe }}" type="radio" name="kodejenisproduk"
                                                    value="{{ $val->kodetipe }}" {!! $dataDetail->kodejenisproduk == $val->kodetipe ? 'checked' : 'disabled' !!}>
                                                <label for="{{ $val->kodetipe }}"> {{ $val->namatipe }} </label>
                                            </div>
                                        @endforeach
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width:25%">Ajukan Kompensasi</td>
                                    <td>
                                        <div class="col-sm-6" style="margin-bottom: 3px;">
                                            <input id="kompensasi_yes" type="radio" name="kompensasi" {{ !empty($masterPelayanan->no_skpdlb) ? 'checked': ''  }} class="form-control is_kompensasi" value="1">
                                            <label for="kompensasi_yes">Ya</label>
                                            <input id="kompensasi_no" type="radio" name="kompensasi" {{ !empty($masterPelayanan->no_skpdlb) ? '': 'checked'  }} class="form-control is_kompensasi" value="0">
                                            <label for="kompensasi_no">Tidak</label>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width:25%">
                                        {{-- <div class="d-flex" style="display: flex; align-items: center;position: relative;">
                                            <span style="margin-right:10px;">Ajukan Kompensasi ?</span>
                                            <input id="is_kompensasi" name="is_kompensasi" value="ya" type="checkbox" style="margin-left:5px;" {{ (empty($masterPelayanan->no_skpdlb) ? '' : 'checked="checked"') }}>
                                            <label for="is_kompensasi"></label>
                                        </div> --}}
                                    </td>
                                    <td>
                                        <div id="kompensasi_true" style="display: {{ (empty($masterPelayanan->no_skpdlb) ? 'none' : '') }};">
                                            <div class="form-group m-b-0">
                                                <div class="form-line">
                                                    <input type="text" class="form-control only-number" value="{{ (empty($masterPelayanan->no_skpdlb) ? '' : $masterPelayanan->no_skpdlb) }}" name="no_skpd_lb" maxlength="25" id="no_skpd_lb">
                                                </div>
                                            </div>
                                            <small class="col-red">*Silahkan masukkan nomor skpd yang akan diajukan (SKPD memiliki lebih bayar)</small>
                                        </div>
                                        <div id="kompensasi_false" style="display: {{ (empty($masterPelayanan->no_skpdlb) ? '' : 'none') }};">
                                            -
                                        </div>
                                        <img src="https://pajol.bapenda/images/loads.gif" id="is-kompensasi-load" style="display: none;">
                                    </td>
                                </tr>
                                <tr style="display:none">
                                    <td>Status Produk</td>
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
                            </table>
                            <input type="hidden" class="form-control" name="id_pelayanan" id="id_pelayanan"
                                value="{{ $pelayananid }}">
                            <input type="hidden" class="form-control" name="nopdreklame"
                                value="{{ $dataDetail->nopd }}">
                            <input type="hidden" class="form-control" name="nomorskpdlama" id="nomorskpdlama"
                                value="{{ $dataDetail->nomorskpdlama }}">
                            <input type="hidden" class="form-control" name="unit_kewenangan"
                                value="{{ $dataDetail->unit_kewenangan }}">
                            <input type="hidden" class="form-control" name="idmpelayanan" id="idmpelayanan" value="{{ $dataDetail->idmpelayanan }}">

                            <h2>Keterangan Tambahan</h2>

                            <hr>
                            <h4>IV. Keterangan :</h4>
                            <hr>

                            <div class="row clearfix">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <div class="form-line">
                                            <textarea rows="6" class="form-control no-resize" placeholder="Berikan keterangan tambahan..."
                                                name="keterangan">{{ $detailPelayanan->keterangan }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @foreach ($dataPendukung as $pendukung)
                                <div class="row clearfix data-pendukung">
                                    <div class="col-xs-3">
                                        <?php
                                        $src = asset('images/no-image.jpg');
                                        $href = '';
                                        ?>
                                        @foreach ($pendukungPelayanan as $pelayanan)
                                            @if ($pelayanan->dokumenid == $pendukung->dokumenid)
                                                @if (strtolower($pelayanan->filetype) == 'pdf')
                                                    <?php $src = url('images/pdf.png'); ?>
                                                    @if (str_contains($pelayanan->filelampiran, 'HCP://'))
                                                        <?php $href = url('wp/pelayanan/download_dokumen_khusus/' . str_replace('HCP://', '', $pelayanan->filelampiran)); ?>
                                                    @else
                                                        <?php $href = url('images/WP/' . $detailPelayanan->niknpwpkuasa . 'depepe/' . $pelayanan->filelampiran); ?>
                                                    @endif
                                                @elseif(strtolower($pelayanan->filetype) == 'xls' || strtolower($pelayanan->filetype) == 'xlsx')
                                                    <?php $src = url('images/excel.png'); ?>
                                                    @if (str_contains($pelayanan->filelampiran, 'HCP://'))
                                                        <?php $href = url('wp/pelayanan/download_dokumen_khusus/' . str_replace('HCP://', '', $pelayanan->filelampiran)); ?>
                                                    @else
                                                        <?php $href = url('images/WP/' . $detailPelayanan->niknpwpkuasa . 'depepe/' . $pelayanan->filelampiran); ?>
                                                    @endif
                                                @else
                                                    @if (str_contains($pelayanan->filelampiran, 'HCP://'))
                                                        <?php $src = $href = url('wp/pelayanan/download_dokumen_khusus/' . str_replace('HCP://', '', $pelayanan->filelampiran)); ?>
                                                        <?php $href = url('wp/pelayanan/download_dokumen_khusus/' . str_replace('HCP://', '', $pelayanan->filelampiran)); ?>
                                                    @else
                                                        <?php $src = $href = url('images/WP/' . $detailPelayanan->niknpwpkuasa . 'depepe/' . $pelayanan->filelampiran); ?>
                                                    @endif
                                                @endif
                                            @endif
                                        @endforeach
                                        <img src="{{ $src }}" class="img-responsive thumbnail"
                                            id="display-image-dokumen-pendukung{{ $pendukung->dokumenid }}"
                                            style="max-width: 80%; max-height: 80px;cursor: pointer;" onclick="upload_dokumen_pendukung('{{ $pendukung->dokumenid }}');">
                                        <input type="file" name="imagedokumenpendukung{{ $pendukung->dokumenid }}" id="imagedokumenpendukung{{ $pendukung->dokumenid }}" style="display: none;" accept="image/*;capture=camera" />
                                    </div>
                                    <div class="col-xs-9">
                                        <p class="m-b-10 font-bold"> {{ $pendukung->dokumen }} </p>
                                        <span id="filename-dokumen-pendukung{{ $pendukung->dokumenid }}">
                                            @if (!str_contains($src, 'images/no-image'))
                                                <a href="{{ $href }}" target="_blank">{{ $pendukung->dokumen }}</a>
                                                <i class="fas fa-trash text-danger" style="cursor: pointer;" title="Hapus dokumen {{ $pendukung->dokumen }}" onclick="hapusDokumen('{{ $pendukung->dokumenid  }}')"></i>
                                            @else
                                                -
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                            <div>
                                <label class="form-label">Syarat dan Ketentuan</label>
                                {{-- <blockquote>
                                <p>Dengan menyadari sepenuhnya akan segala akibat termasuk sanksi-sanksi sesuai dengan ketentuan Perundang-undangan yang berlaku, saya menyatakan bahwa apa yang telah saya beri tahukan di atas, beserta lampiran-lampirannya adalah benar dan lengkap.</p>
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
                                        <li>APABILA DIKEMUDIAN HARI DITEMUKAN BAHWA REKLAME TERSEBUT TIDAK MEMILIKI IZIN
                                            ATAU MENYALAHI ATURAN YANG BERLAKU TERKAIT PENYELENGGARAAN REKLAME MAKA PEMILIK
                                            REKLAME BERSEDIA UNTUK REKLAMENYA DIBONGKAR TANPA MENUNTUT GANTI RUGI PAJAK YANG
                                            SUDAH DIBAYARKAN</li>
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
                        </div>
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
    <script src="{{ asset('template/adminbsb') }}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>

    <script src="https://unpkg.com/leaflet@1.8.0/dist/leaflet.js" integrity="sha512-BB3hKbKWOc9Ez/TAwyWxNXeoV9c1v6FIeYiBieIWkpLjauysF18NzgR1MBNBXf8/KABdlkX68nAhlwcDFLGPCQ=="  crossorigin=""></script>

    <script type="text/javascript">
        var dokumen_removed = [];
        var skpdlb_valid = false;
        var map, marker;
        $(document).ready(function() {
            if ($("input[name='kodejenisreklame']:checked").val() == "0107") {
                $("#masadetik").show();
                $("#inputmasadetik").prop("required", true);
            }
            $(".form-line").removeClass("focused")
            for (index = 1; index <= 4; index++) {
                calculateLuas(index);
            }

            if ($('#id_pelayanan').val() == '25') {
                // console.log('{{ $dataDetail->kd_kecamatan }}');
                get_kecamatan();
            }

            map = L.map('map').setView([$('#latitude').val(), $('#longitude').val()], 17);
            L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 23,
                    attribution: '© OpenStreetMap'
                }).addTo(map);
            marker = L.marker([$('#latitude').val(), $('#longitude').val()]).addTo(map);
            marker.bindPopup('<b>Titik Pasang</b>').openPopup();
            map.on('click', function(e) {
                $('#longitude').val(e.latlng.lng);
                $('#latitude').val(e.latlng.lat);
                marker.setLatLng(e.latlng);
            });

            $('#alamatpemasangan').change(function() {
                console.log('Get Alamat Pemasangan');
                var alamat = $("#alamatpemasangan option:selected").text();
                var kabkota = $("#kabkotpemasangan option:selected").text();
                var jenis_reklame = $("input[name='kodejenisreklame']:checked").val();

                var alamats = alamat.replace(/JL./g, 'JALAN');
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

                //get kelas jalan
                console.log('Get Kelas Jalan');

                console.log(this.value);
                $.ajax({
                    url: "{{ url('wp/reklame/getKodeJalan/') }}",
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        kelas_jalan: this.value,
                        jenis_reklame: jenis_reklame,
                        _token: '{{ csrf_token() }}',
                    },
                    success: function(data) {
                        console.log(data);
                        $('#namakelasjalan').val(data.namakelas);
                        $('#kodekelasjalan').val(data.kelasjalan);
                        $('#kodejalan').val(data.kodejalan);

                    },
                    error: function(data) {
                        console.log('get address error');
                    }
                });
            });
        })

        $(function() {
            //Horizontal form basic
            // console.log($('#awalpasangbaru').val());
            // console.log(moment($('#awalpasangbaru').val()));
            $('.currency').inputmask('decimal', {
                'alias': 'numeric',
                'groupSeparator': '.',
                'autoGroup': true,
                'digits': 0,
                'radixPoint': ",",
                'digitsOptional': false,
                'allowMinus': false
            });

            $.AdminBSB.select.activate();
            $('#akhirpasangbaru').bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                clearButton: true,
                weekStart: 1,
                time: false,
                minDate: moment($('#awalpasangbaru').val()),
                maxDate: moment($('#awalpasangbaru').val()).add(1, 'Y').subtract(1, 'days')
            });
            $('#noppbb').inputmask('99.99.999.999.999.9999.9', {
                placeholder: '__.__.___.___.___.____._'
            });

            checkWajibPajak();
            var wilayah = "{{ $detailPelayanan->domisiliwp }}";
            if (wilayah == "injakarta") {
                $('#nikwp').val("{{ $detailPelayanan->niknpwpwp }}");
                $('#wilayahwp').change();
                $('#nikwp').change();
            } else {
                $('#npwpwp').val("{{ $detailPelayanan->niknpwpwp }}");
                $('#wilayahwp').change();
                $('#npwpwp').change();
            }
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
            let type = 'nik';
            console.log(wilayah);
            $('#divnik' + pemilik).show();
            $('#divnpwp' + pemilik).hide();
            if (pemilik === 'wp') {
                if ($('#id_pelayanan').val() != '26') {
                    $('#nik' + pemilik).prop('required', true);
                    $('#npwp' + pemilik).prop('required', false);
                }

            }
            if (wilayah == 'badan') {
                type = 'npwp';
                $('#divnpwp' + pemilik).show();
                $('#divnik' + pemilik).hide();
                if (pemilik === 'wp') {
                    if ($('#id_pelayanan').val() != '26') {

                        $('#nik' + pemilik).prop('required', false);
                        $('#npwp' + pemilik).prop('required', true);
                    }
                }
            };
        }

        function checkData(pemilik, type) {
            $('#nik' + pemilik + '-error').hide();
            $('#npwp' + pemilik + '-error').hide();
            $('#nik' + pemilik + '-load').hide();
            $('#npwp' + pemilik + '-load').hide();
            id = $('#' + type + pemilik).val();
            $('#' + type + pemilik + '-load').show();
            console.log($('#wilayah' + pemilik).val());
            if (type == 'npwp') {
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

        function checkWajibPajak() {
            var jeniswp = $("input[name='jeniswp']:checked").val();

            if (jeniswp == 'PRIBADI') {
                $('#dikuasakan').show();
                $('#kdperhitunganpajak').val("N");
                $('#biro-requred').hide();
                $("#nilaikontrak").prop("required", false);
                $("#kuasa").prop("required", true);
                $('#idbiro').prop('required', false);
                $('#idbiro').selectpicker('refresh');
            } else if (jeniswp == "BIRO") {
                $('#dikuasakan').hide();
                $('#diberikankuasa').hide();
                $('#jenisperhitunganpajak').val("NILAI KONTRAK");
                $('#kdperhitunganpajak').val("K");
                $('#kuasa').prop('checked', false);
                $('#tidakkuasa').prop('checked', false);
                $('#biro-requred').show();
                $("#kuasa").prop("required", false);
                $("#nilaikontrak").prop("required", true);
                $('#idbiro').prop('required', true);
                $('#idbiro').selectpicker('refresh');
            }
            checkBiro();
            checkKuasa();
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
                $("#nilaikontrak").val(null)
            }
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

        function check_skpdlb(val) {
            $.ajax({
                url: "{{ url('wp/reklame/checkSkpdlb/') }}",
                type: 'POST',
                dataType: 'json',
                data: {
                    skpd_lb: val,
                    _token: '{{ csrf_token() }}',
                },
                success: function(data) {
                    $('#is-kompensasi-load').hide();
                    swal("Perhatian", data.message, "success");
                    skpdlb_valid = true;
                },
                error: function(data) {
                    $('#is-kompensasi-load').hide();
                    swal("Peringatan",data.responseJSON.message, "error");
                    skpdlb_valid = false;
                },
                beforeSend: function( xhr ) {
                    $('#is-kompensasi-load').show();
                }
            });
        }

        $('.is_kompensasi').change(function() {
            // console.log(this.checked);
            if ($(this).val() == '1') {
                $('#kompensasi_true').css("display", "");
                $('#kompensasi_false').css("display", "none");
                if ($('#id_pelayanan').val() == '26') {
                    // console.log('{{ $dataDetail->kd_kecamatan }}');
                    $('#no_skpd_lb').val($('#nomorskpdlama').val());
                    $('#no_skpd_lb').prop('readonly', true);
                }
            }else{
                $('#kompensasi_true').css("display", "none");
                $('#kompensasi_false').css("display", "");
            }
        });
        $('#no_skpd_lb').on('blur', function(e) {
            if (e.target.value != '') {
                if ($('#id_pelayanan').val() != '26') {
                    check_skpdlb(e.target.value);
                }
            }
        });
        $('#no_skpd_lb').on('keyup', function(e) {
            if ((e.target.value != '') && (e.keyCode == 13)) {
                check_skpdlb(e.target.value);
            }
        });

        var form = $('#form-perpanjangan').show();
        form.validate({
            rules: {
                'agreement': {
                    required: true
                },
                'jeniswp': {
                    required: true
                },
                'emailwp': 'email'
            },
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
                var nilaikontrak = clean_number($('#nilaikontrak').val());
                let jeniswp = $("input[name='jeniswp']:checked").val().toLowerCase();

                if (nilaikontrak) {
                    var nomorpenetapan = '{{ $dataDetail->nomorpenetapan }}';
                    var masapajak = $('#masapajak').val();
                    var luas = $('#luas').val();
                    $('#modal-loader').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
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

                        standarNK = parseInt(standarNK);
                        nilaikontrak = parseInt(nilaikontrak);
                        if (nilaikontrak < standarNK) {
                            $('#modal-loader').modal('hide');
                            swal("Perhatian",
                                "Maaf nilai kontrak anda lebih kecil dari standard nilai kontrak!",
                                "error");
                        } else {
                            // form.submit();
                            var post_data = new FormData($('#form-perpanjangan')[0]);
                                post_data.append('list_hapus_dokumen', JSON.stringify(dokumen_removed));
                                post_data.append('no_skpdlb', skpdlb_valid ? $('#no_skpd_lb').val() : '');
                                post_data.append('nmkabkotpemasangan', alamat = $("#kabkotpemasangan option:selected").text());
                                post_data.append('nmkecamatanpemasangan', alamat = $("#kecamatanpemasangan option:selected").text());
                                post_data.append('nmkelurahanpemasangan', alamat = $("#kelurahanpemasangan option:selected").text());
                                post_data.append('alamatpasang', alamat = $("#alamatpemasangan option:selected").text());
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
                                    // console.log(data);
                                    // $.unblockUI();
                                    if (data.code == 200) {
                                        // eval(data.response.redirect);
                                        window.location.href = `{{ url('wp/reklame/') }}`;
                                    } else {
                                        swal("Perhatian", data.message, "error");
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
                        }
                    });
                } else {
                    // form.submit();
                    if ($('#id_pelayanan').val() != '26') {
                        skpdlb_valid = true;
                    }
                    var post_data = new FormData($('#form-perpanjangan')[0]);
                        post_data.append('list_hapus_dokumen', JSON.stringify(dokumen_removed));
                        post_data.append('no_skpdlb', skpdlb_valid ? $('#no_skpd_lb').val() : '');
                        post_data.append('nmkabkotpemasangan', alamat = $("#kabkotpemasangan option:selected").text());
                        post_data.append('nmkecamatanpemasangan', alamat = $("#kecamatanpemasangan option:selected").text());
                        post_data.append('nmkelurahanpemasangan', alamat = $("#kelurahanpemasangan option:selected").text());
                        post_data.append('alamatpasang', alamat = $("#alamatpemasangan option:selected").text());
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
                            // console.log(data);
                            // $.unblockUI();
                            if (data.code == 200) {
                                // eval(data.response.redirect);
                                window.location.href = `{{ url('wp/reklame/') }}`;
                            } else {
                                swal("Perhatian", data.message, "error");
                            }
                        },
                        error: function(data) {
                            // $.unblockUI();
                            $('#modal-loader').modal('hide');
                            // notif('error', data.statusText, data.responseJSON.response.message);
                        },
                        complete: function() {
                            $('#modal-loader').modal('hide');
                        }
                    });
                }
            }
        });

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
                            "]': 'Nama yang anda input tidak sesuai dengan nomor induk kependudukan'});"
                        );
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

        function hapusDokumen(doc_id){
            var id_mpelayanan = $('#idmpelayanan').val();
            var no_image = '{{ asset("images/no-image.jpg") }}';
            swal({
                title: "Konfirmasi ?",
                text: "Apakah anda sudah yakin utk menghapus berkas ini?",
                showCancelButton: true,
                closeOnConfirm: true,
                buttons: true,
                showLoaderOnConfirm: true,
            }, function(inputValue) {
                if (inputValue === false) return false;
                // $.ajax({
                //         type: "POST",
                //         dataType: 'json',
                //         data: {
                //             _token: '{{ csrf_token() }}',
                //             id_mpelayanan: id_mpelayanan,
                //             doc_id: doc_id
                //         },
                //         url: "{{ url('wp/reklame/hapusdokumen') }}"
                //     })
                //     .done(function(res) {
                        // swal({
                        //     title: "Berhasil!",
                        //     text: res.response,
                        //     type: 'success',
                        // }, function() {
                        //     // window.location.reload();
                        // })
                //     })
                //     .error(function(res) {
                //         swal("Oops", "Terjadi kesalahan saat memproses data", "error");
                //     });
                dokumen_removed.push({
                    'id_mpelayanan' : id_mpelayanan,
                    'doc_id' : doc_id
                });
                $('#display-image-dokumen-pendukung'+doc_id).attr("src", no_image);
                $('#filename-dokumen-pendukung'+doc_id).text('-');
            });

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
                    // if ($('#id_pelayanan').val() != '26') {
                        console.log('Set Data Kecamatan');
                        $('#kecamatanpemasangan').val('{{ $dataDetail->kd_kecamatan }}');
                        $('#kecamatanpemasangan').selectpicker('refresh');
                    //     get_kelurahan();
                    // }
                    // $('#kecamatanpemasangan').selectpicker('refresh');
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
                    $('#kelurahanpemasangan').val('{{ $dataDetail->kd_kelurahan }}');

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

            console.log(jenis_reklame);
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
                    $('#alamatpemasangan').val('{{ $dataDetail->kodejalan }}');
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


    </script>
@endpush
