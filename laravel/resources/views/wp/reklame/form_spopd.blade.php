<table class="table table-bordered table-striped table-hover" style="width: 100%">
    <tr>
        <td style="width:25%">Unit Pengelola</td>
        <td>
            <div class="form-group">
                <div class="form-line">
                    <input type="text" class="form-control" readonly name="unitkerja[{{ $formid }}]"
                        value="{{ $dataDetail->kantor->unitkerja }}">
                    <input type="hidden" class="form-control" readonly name="unitkewenanganreklame[{{ $formid }}]"
                        value="{{ $dataDetail->kantor->unit_kewenangan_reklame }}">
                </div>
            </div>
        </td>
    </tr>
    <tr>
        <td style="width:25%">Jenis Permohonan</td>
        <td>
            {{-- <input id="baru{{ $formid }}" type="radio" value="BARU"
                name="jenispermohonan[{{ $formid }}]" disabled>
            <label for="baru{{ $formid }}"> Pendaftaran Baru </label> --}}
            <input id="perpanjangan{{ $formid }}" type="radio" value="PERPANJANGAN"
                name="jenispermohonan[{{ $formid }}]" checked>
            <label for="perpanjangan{{ $formid }}"> Perpanjangan </label>
        </td>
    </tr>
    {{-- <tr>
        <td>Jenis Wajib Pajak <span class="col-red">*</td>
        <td>
            <input id="biro{{ $formid }}" type="radio" value="BIRO" name="jeniswp[{{ $formid }}]"
                onclick="return checkWajibPajak(`{{ $formid }}`);" required>
            <label for="biro{{ $formid }}"> Diselenggarakan Pihak Ketiga (Biro Reklame Terdaftar) </label> <br />
            <input id="pribadi{{ $formid }}" type="radio" value="PRIBADI" name="jeniswp[{{ $formid }}]"
                onclick="return checkWajibPajak(`{{ $formid }}`);" required>
            <label for="pribadi{{ $formid }}"> Diselenggarakan Sendiri </label>
        </td>
    </tr> --}}
    <tr id="dikuasakan{{ $formid }}" style="display:none">
        <td style="width:25%">Status Kuasa <span class="col-red">*</td>
        <td>
            <input id="kuasa{{ $formid }}" type="radio" value="DIKUASAKAN"
                name="jeniskuasa[{{ $formid }}]" onclick="return checkKuasa(`{{ $formid }}`)">
            <label for="kuasa{{ $formid }}"> Sebagai Penerima Kuasa </label> <br>
            <input id="tidakkuasa{{ $formid }}" type="radio" value="TIDAK DIKUASAKAN"
                name="jeniskuasa[{{ $formid }}]" onclick="return checkKuasa(`{{ $formid }}`)">
            <label for="tidakkuasa{{ $formid }}"> Tidak Dikuasakan </label>
        </td>
    </tr>
</table>
<div id="wizard_horizontal{{ $formid }}">

    <div id="diberikankuasa{{ $formid }}" style="display:none">
        <h4>Nama Yang Diberikan Kuasa :</h4>
        <hr>
        <table class="table table-bordered table-striped table-hover" style="width:100%">
            <tr>
                <td style="width:25%">Nama Kuasa</td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control kuasa" readonly
                                name="namakuasa[{{ $formid }}]" id="namakuasa{{ $formid }}">
                            <input type="hidden" class="form-control" id="niknpwpkuasa{{ $formid }}"
                                name="niknpwpkuasa[{{ $formid }}]"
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
                                name="alamatkuasa[{{ $formid }}]" id="alamatkuasa{{ $formid }}">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        RT
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" class="form-control kuasa" readonly
                                    name="rtkuasa[{{ $formid }}]" id="rtkuasa{{ $formid }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        RW
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" class="form-control kuasa" readonly
                                    name="rwkuasa[{{ $formid }}]" id="rwkuasa{{ $formid }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        Kode Pos
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" class="form-control kuasa" readonly
                                    name="kodeposkuasa[{{ $formid }}]" id="kdposkuasa{{ $formid }}">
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
                                name="kelurahankuasa[{{ $formid }}]" id="kelurahankuasa{{ $formid }}">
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
                                name="kecamatankuasa[{{ $formid }}]" id="kecamatankuasa{{ $formid }}">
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
                                name="kabkotkuasa[{{ $formid }}]" id="kabkotkuasa{{ $formid }}">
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
                                name="provinsikuasa[{{ $formid }}]" id="provinsikuasa{{ $formid }}">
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
                                name="nomortelpkuasa[{{ $formid }}]" id="notelpkuasa{{ $formid }}"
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
                            <input type="email" class="form-control kuasa" name="emailkuasa[{{ $formid }}]"
                                readonly id="emailkuasa{{ $formid }}">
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
                    <input type="checkbox" id="copy_tiang" name="copy_tiang" onchange="copyDataForm(`{{ $formid }}`,`tiang`)" class="filled-in">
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
                        <select class="form-control show-tick" id="wilayahtiang{{ $formid }}"
                            name="wilayah[{{ $formid }}]" onchange="toggleWilayah('tiang{{ $formid }}')">
                            <option value="">-- Pilih Wilayah --</option>
                            <option value="pribadi">Pribadi</option>
                            <option value="badanusaha">Badan Usaha</option>
                        </select>
                    </div>
                    <div id="divniktiang{{ $formid }}" class="input-group">
                        <label class="form-label">Nomor Induk Kependudukan (NIK)</label>
                        <div class="form-line">
                            <input type="text" class="form-control" id="niktiang{{ $formid }}"
                                name="niktiang[{{ $formid }}]" onKeyPress="return isNumberKey(event);"
                                onchange="checkData('tiang{{ $formid }}', 'nik');"
                                placeholder="Nomor Induk Kependudukan (NIK)">
                        </div>
                        <img src="{{ asset('images/loads.gif') }}" id="niktiang{{ $formid }}-load"
                            style="display: none;">
                        <label id="niktiang{{ $formid }}-error" class="error" for="niktiang{{ $formid }}"
                            style="display: none;"></label>
                    </div>
                    <div id="divnpwptiang{{ $formid }}" style="display:none">
                        <label class="form-label">Nomor Pokok Wajib Pajak (NPWP)</label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" id="npwptiang{{ $formid }}"
                                    name="npwptiang[{{ $formid }}]" onKeyPress="return isNumberKey(event);"
                                    onchange="checkData('tiang{{ $formid }}', 'npwp');"
                                    placeholder="Nomor Pokok Wajib Pajak (NPWP) Penjual">
                            </div>
                            <img src="{{ asset('images/loads.gif') }}" id="npwptiang{{ $formid }}-load"
                                style="display: none;">
                            <label id="npwptiang{{ $formid }}-error" class="error"
                                for="npwptiang{{ $formid }}" style="display: none;"></label>
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Nama Pemilik Konstruksi</td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control checked-require" readonly name="namapemilik[{{ $formid }}]"
                                id="pemiliktiang{{ $formid }}" onchange="checkData('tiang{{ $formid }}', 'nik');">
                        </div>
                        <label id="pemiliktiang{{ $formid }}-error" class="error" for="pemiliktiang{{ $formid }}"
                            style="display: none;"></label>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Alamat Pemilik Konstruksi</td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control checked-require" readonly name="alamattiang[{{ $formid }}]"
                                id="alamattiang{{ $formid }}">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        RT
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" class="form-control checked-require" readonly name="rttiang[{{ $formid }}]"
                                    id="rttiang{{ $formid }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        RW
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" class="form-control checked-require" readonly name="rwtiang[{{ $formid }}]"
                                    id="rwtiang{{ $formid }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        Kode Pos
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" class="form-control checked-require" readonly
                                    name="kdpostiang[{{ $formid }}]" id="kdpostiang{{ $formid }}">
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
                                name="kelurahantiang[{{ $formid }}]" id="kelurahantiang{{ $formid }}">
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
                                name="kecamatantiang[{{ $formid }}]" id='kecamatantiang{{ $formid }}'>
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Kota/Kab. Adm</td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control checked-require" readonly name="kabkottiang[{{ $formid }}]"
                                id='kabkottiang{{ $formid }}'>
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Nomor Telepon Pemilik Konstruksi</td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control" name="telppemilik[{{ $formid }}]"
                                id='notelptiang{{ $formid }}' onKeyPress="return isNumberKey(event);">
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </div> --}}

    {{-- <h4>II. Data Pemilik Reklame :</h4> --}}
    {{-- <h2>Data Pemilik</h2> --}}
    <div class="header p-l-0">
        <div class="row justify-content-center d-flex flex-wrap align-items-center padding-0 margin-0" style="justify-content: center;">
            <div class="col-md-9 padding-0 margin-0">
                <h4 data-toggle="collapse" data-target="#data-pemilik-reklame-{{ $formid }}" style="cursor: pointer;">A.Pemilik Produk / Jasa / Materi : </h4>
            </div>
            <div class="col-md-3 padding-0 margin-0">
                <ul class="header-dropdown m-r--5">

                    @if ($formid > 0)
                        <li>
                            <input type="checkbox" id="copy_produk{{ $formid }}" name="copy_produk[]"
                                onchange="copyDataForm(`{{ $formid }}`,`produk`)" class="filled-in">
                            <label for="copy_produk{{ $formid }}">Salin dari halaman sebelumnya</label>
                        </li>
                    @endif
                    <li>
                        <i class="fas fa-expand-arrows-alt" data-toggle="collapse" data-target="#data-pemilik-reklame-{{ $formid }}"
                            style="cursor: pointer;" title="Expand / Collapse"></i>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    {{-- <hr> --}}
    <div id="data-pemilik-reklame-{{ $formid }}" class="collapse">
        <table class="table table-bordered table-striped table-hover" style="width: 100%">
            <tr>
                <td style="width:25%">Identitas Pemilik Reklame</td>
                <td>
                    <div class="input-group">
                        <select class="form-control show-tick" id="wilayahproduk{{ $formid }}"
                            name="wilayahproduk[{{ $formid }}]"
                            onchange="toggleWilayah('produk{{ $formid }}')">
                            <option value="">-- Pilih Wilayah --</option>
                            <option value="pribadi" {{ $statusHistory == 'PAJOL' ? ($pelayananExist->jenispemilikprod == 'pribadi' ? 'selected' : '') : (!empty($dataDetail->noppen) && ($dataDetail->noppen != '-') ? 'selected' : '')}}>Pribadi</option>
                            <option value="badanusaha" {{ $statusHistory == 'PAJOL' ? ($pelayananExist->jenispemilikprod == 'badanusaha' ? 'selected' : '') : (!empty($dataDetail->npwp_pusat) && ($dataDetail->npwp_pusat != '-') ? 'selected' : '')}}>Badan Usaha</option>
                        </select>
                    </div>
                    <div id="divnikproduk{{ $formid }}" class="input-group" {{ $statusHistory == 'PAJOL' ? ($pelayananExist->jenispemilikprod == 'pribadi' ? '' : 'style=display:none') : (!empty($dataDetail->noppen) && ($dataDetail->noppen != '-') ? '' : 'style=display:none')}}>
                        <label class="form-label">Nomor Induk Kependudukan (NIK)</label>
                        <div class="form-line">
                            <input type="text" class="form-control" id="nikproduk{{ $formid }}"
                                name="nikproduk[{{ $formid }}]" onKeyPress="return isNumberKey(event);"
                                onchange="checkData('produk{{ $formid }}', 'nik');"
                                placeholder="Nomor Induk Kependudukan (NIK)" value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->niknpwppemilikprod : (!empty($dataDetail->noppen) && ($dataDetail->noppen != '-') ? $dataDetail->noppen : '') }}">
                        </div>
                        <img src="{{ asset('images/loads.gif') }}" id="nikproduk{{ $formid }}-load"
                            style="display: none;">
                        <label id="nikproduk{{ $formid }}-error" class="error"
                            for="nikproduk{{ $formid }}" style="display: none;"></label>
                    </div>
                    <div id="divnpwpproduk{{ $formid }}" {{ $statusHistory == 'PAJOL' ? ($pelayananExist->jenispemilikprod == 'pribadi' ? 'style=display:none' : '') : (!empty($dataDetail->npwp_pusat) && ($dataDetail->npwp_pusat != '-') ? '' : 'style=display:none')}}>
                        <label class="form-label">Nomor Pokok Wajib Pajak (NPWP)</label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" id="npwpproduk{{ $formid }}"
                                    name="npwpproduk[{{ $formid }}]" onKeyPress="return isNumberKey(event);"
                                    onchange="checkData('produk{{ $formid }}', 'npwp');"
                                    placeholder="Nomor Pokok Wajib Pajak (NPWP) Penjual" value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->niknpwppemilikprod : (!empty($dataDetail->npwp_pusat) && ($dataDetail->npwp_pusat != '-') ? $dataDetail->npwp_pusat : '') }}">
                            </div>
                            <img src="{{ asset('images/loads.gif') }}" id="npwpproduk{{ $formid }}-load"
                                style="display: none;">
                            <label id="npwpproduk{{ $formid }}-error" class="error"
                                for="npwpproduk{{ $formid }}" style="display: none;"></label>
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Nama Pemilik Reklame</td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control" readonly
                                name="namapemilikprod[{{ $formid }}]" id="pemilikproduk{{ $formid }}"
                                onchange="checkData('produk{{ $formid }}', 'nik');" value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->namapemilikprod : $dataDetail->nama }}">
                        </div>
                        <label id="pemilikproduk{{ $formid }}-error" class="error"
                            for="pemilikproduk{{ $formid }}" style="display: none;"></label>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Alamat Pemilik Reklame</td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control" readonly
                                name="alamatprod[{{ $formid }}]" id="alamatproduk{{ $formid }}" value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->alamatpemilikprod : $dataDetail->alamat }}">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        RT
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" class="form-control" readonly
                                    name="rtprod[{{ $formid }}]" id="rtproduk{{ $formid }}" value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->rtpemilikprod : '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        RW
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" class="form-control" readonly
                                    name="rwprod[{{ $formid }}]" id="rwproduk{{ $formid }}" value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->rwpemilikprod : '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        Kode Pos
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" class="form-control" readonly
                                    name="kdposprod[{{ $formid }}]" id="kdposproduk{{ $formid }}" value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->kodepospemilikprod : '' }}">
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
                            <input type="text" class="form-control" readonly
                                name="kelurahanprod[{{ $formid }}]" id="kelurahanproduk{{ $formid }}" value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->kelpemilikprod : '' }}">
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Kecamatan</td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control" readonly
                                name="kecamatanprod[{{ $formid }}]" id='kecamatanproduk{{ $formid }}' value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->kecpemilikprod : '' }}">
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Kota/Kab. Adm</td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control" readonly
                                name="kabkotprod[{{ $formid }}]" id='kabkotproduk{{ $formid }}' value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->dati2pemilikprod : '' }}">
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Nomor Telepon Pemilik Reklame</td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control" name="notelpprod[{{ $formid }}]"
                                id='notelpproduk{{ $formid }}' onKeyPress="return isNumberKey(event);" value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->telppemilikprod : '' }}">
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </div>


    {{-- <h2>Data Reklame</h2>
    <hr> --}}
    {{-- <h4>III. Data Wajib Pajak :</h4> --}}
    <div class="header p-l-0">
        <div class="row justify-content-center d-flex flex-wrap align-items-center padding-0 margin-0" style="justify-content: center;">
            <div class="col-md-9 padding-0 margin-0">
                <h4 data-toggle="collapse" data-target="#data-wajib-pajak-{{ $formid }}" style="cursor: pointer;">B. Wajib Pajak
                    <small>(Pemilik produk/jasa/materi reklame atau Pihak Ketiga jika penyelenggaraan reklame dikerjasamakan dengan Pihak Ketiga) :</small>
                </h4>
            </div>
            <div class="col-md-3 padding-0 margin-0">
                <ul class="header-dropdown m-r--5">
                    @if ($formid > 0)
                        <li>
                            <input type="checkbox" id="copy_wp{{ $formid }}" name="copy_wp[]"
                                onchange="copyDataForm(`{{ $formid }}`,`wp`)" class="filled-in">
                            <label for="copy_wp{{ $formid }}">Salin dari halaman sebelumnya</label>
                        </li>
                    @endif
                    <li>
                        <i class="fas fa-expand-arrows-alt" data-toggle="collapse" data-target="#data-wajib-pajak-{{ $formid }}"
                            style="cursor: pointer;" title="Expand / Collapse"></i>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div id="data-wajib-pajak-{{ $formid }}" class="collapse">
        <table class="table table-bordered table-striped table-hover" style="width: 100%">
            <tr>
                <td style="width:25%">Nama Wajib Pajak/ Badan Hukum Lama</td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control" name="namawpreklame[{{ $formid }}]"
                                value="{{ $dataDetail->nama }}" readonly>
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Alamat Wajib Pajak/ Badan Hukum Lama</td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control" name="alamatreklame[{{ $formid }}]"
                                value="{{ $dataDetail->alamat }}" readonly>
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Wajib Pajak</td>
                <td>
                    <div class="input-group">
                        <select class="form-control show-tick" id="wilayahwp{{ $formid }}"
                            name="domisiliwp[{{ $formid }}]"
                            onchange="toggleWilayah('wp{{ $formid }}')">
                            <option value="">-- Pilih Jenis --</option>
                            <option value="pribadi" {{ $statusHistory == 'PAJOL' ? ($pelayananExist->domisiliwp == 'pribadi' ? 'selected' : '') : (!empty($dataDetail->noppen) && ($dataDetail->noppen != '-') ? 'selected' : '')}}>Pribadi</option>
                            <option value="badanusaha" {{ $statusHistory == 'PAJOL' ? ($pelayananExist->domisiliwp == 'badanusaha' ? 'selected' : '') : (!empty($dataDetail->npwp_pusat) && ($dataDetail->npwp_pusat != '-') ? 'selected' : '') }}>Badan Usaha</option>
                        </select>
                    </div>
                    <div id="divnikwp{{ $formid }}" class="input-group" {{ $statusHistory == 'PAJOL' ? ($pelayananExist->domisiliwp == 'pribadi' ? '' : 'style=display:none') : (!empty($dataDetail->noppen) && ($dataDetail->noppen != '-') ? '' : 'style=display:none')}}>
                        <label class="form-label">Nomor Induk Kependudukan (NIK) </label>
                        <div class="form-line">
                            <input type="text" class="form-control" id="nikwp{{ $formid }}"
                                name="nikwp[{{ $formid }}]" onKeyPress="return isNumberKey(event);"
                                onchange="checkData('wp{{ $formid }}', 'nik');"
                                placeholder="Nomor Induk Kependudukan (NIK)" value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->niknpwpwp : (!empty($dataDetail->noppen) && ($dataDetail->noppen != '-') ? $dataDetail->noppen : '')}}">
                        </div>
                        <img src="{{ asset('images/loads.gif') }}" id="nikwp{{ $formid }}-load"
                            style="display: none;">
                        <label id="nikwp{{ $formid }}-error" class="error" for="nikwp{{ $formid }}"
                            style="display: none;"></label>
                    </div>
                    <div id="divnpwpwp{{ $formid }}" {{ $statusHistory == 'PAJOL' ? ($pelayananExist->domisiliwp == 'badanusaha' ? '' : 'style=display:none') : (!empty($dataDetail->npwp_pusat) && ($dataDetail->npwp_pusat != '-') ? '' : 'style=display:none')}}>
                        <label class="form-label">Nomor Pokok Wajib Pajak (NPWP) </label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" id="npwpwp{{ $formid }}"
                                    name="npwpwp[{{ $formid }}]" onKeyPress="return isNumberKey(event);"
                                    onchange="checkData('wp{{ $formid }}', 'npwp');"
                                    placeholder="Nomor Pokok Wajib Pajak (NPWP) Penjual" value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->niknpwpwp : (!empty($dataDetail->npwp_pusat) && ($dataDetail->npwp_pusat != '-') ? $dataDetail->npwp_pusat : '')}}">
                            </div>
                            <img src="{{ asset('images/loads.gif') }}" id="npwpwp{{ $formid }}-load"
                                style="display: none;">
                            <label id="npwpwp{{ $formid }}-error" class="error"
                                for="npwpwp{{ $formid }}" style="display: none;"></label>
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Nama Wajib Pajak/ Badan Hukum</td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" id="pemilikwp{{ $formid }}" class="form-control"
                                name="namawp[{{ $formid }}]"
                                onchange="checkData('wp{{ $formid }}', 'nik');" readonly  value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->namawp : $dataDetail->nama}}">
                        </div>
                        <label id="pemilikwp{{ $formid }}-error" class="error"
                            for="pemilikwp{{ $formid }}" style="display: none;"></label>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Alamat Wajib Pajak/ Badan Hukum</td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" id="alamatwp{{ $formid }}" class="form-control"
                                name="alamatwp[{{ $formid }}]" readonly value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->alamatwp : $dataDetail->alamat}}">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        RT
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" id="rtwp{{ $formid }}" class="form-control"
                                    name="rtwp[{{ $formid }}]" readonly value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->rtwp : ''}}">
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        RW
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" id="rwwp{{ $formid }}" class="form-control"
                                    name="rwwp[{{ $formid }}]" readonly value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->rwwp : ''}}">
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        Kode Pos
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" id="kdposwp{{ $formid }}" class="form-control"
                                    name="kdposwp[{{ $formid }}]" readonly value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->kdposwp : ''}}">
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
                            <input type="text" class="form-control" id="kelurahanwp{{ $formid }}"
                                name="kelurahanwp[{{ $formid }}]" readonly value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->kelwp : ''}}">
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Kecamatan</td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control" id="kecamatanwp{{ $formid }}"
                                name="kecamatanwp[{{ $formid }}]" readonly value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->kecwp : ''}}">
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Kota/Kab. Adm</td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control" id="kabkotwp{{ $formid }}"
                                name="kabkotwp[{{ $formid }}]" readonly value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->dati2wp : ''}}">
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Email Wajib Pajak/ Badan Hukum </td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control" name="emailwp[{{ $formid }}]"
                                id="emailwp{{ $formid }}" required value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->emailwp : auth()->user()->alamatemail}}">
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Nomor Telepon/ HP/ Faks </td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control" name="notelpwp[{{ $formid }}]"
                                id="notelpwp{{ $formid }}" onKeyPress="return isNumberKey(event);" value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->telpwp : ''}}">
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Nama Biro Reklame<span id="biro-requred" class="col-red"
                        style="display:none;"> *</span></td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <select name="idbiro[{{ $formid }}]" id="idbiro{{ $formid }}"
                                class="form-control show-tick" data-live-search="true" data-size="8"
                                onchange="checkBiro({{ $formid }});" @readonly(true)>
                                <option value="" >---Pilih Biro---</option>
                                @if (count($dataBiro))
                                    @foreach ($dataBiro as $biro)
                                        <option {{ $biro->no == $dataDetail->kodebiro ? 'selected' : '' }} value="{{ $biro->no }}">{{ $biro->no }} -
                                            {{ $biro->nama }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="width:25%">Nilai Kontrak<span id="nilaikontrak-requred{{ $formid }}"
                        class="col-red" style="display:none;"> *</span></td>
                <td>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" class="form-control currency nilaikontrak"
                                name="nilai_kontrak[{{ $formid }}]" maxlength="18" readonly
                                id="nilaikontrak{{ $formid }}" value="{{ $statusHistory == 'PAJOL' ? $pelayananExist->nilaikontrak : (!empty($dataDetail->kontrak) ? $dataDetail->kontrak : '')}}">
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
                                name="jenisperhitunganpajak[{{ $formid }}]"
                                value="{{ empty($dataDetail->hitung_reklame) ? 'NILAI SEWA REKLAME' : ($dataDetail->hitung_reklame == 'N' ? 'NILAI SEWA REKLAME' : 'NILAI KONTRAK') }}"
                                id="jenisperhitunganpajak{{ $formid }}" readonly>
                            <input type="hidden" class="form-control"
                                name="kodejenisperhitungan[{{ $formid }}]"
                                id="kdperhitunganpajak{{ $formid }}"
                                value="{{ empty($dataDetail->hitung_reklame) ? 'N' : $dataDetail->hitung_reklame }}"
                                readonly>
                            {{-- <select name="kodejenisperhitungan[{{ $formid }}]" id="kdperhitunganpajak{{ $formid }}" class="form-control show-tick" data-live-search="true" data-size="8" onchange="checkPerhitungan(`{{ $formid }}`);">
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
    <h4>C. Objek Pajak :</h4>
    <hr>

    <table class="table table-bordered table-striped table-hover" style="width: 100%">

        <tr>
            <td style="width:25%">Teks Reklame</td>
            <td>
                <div class="form-group">
                    <div class="form-line">
                        <input type="text" class="form-control" name="teks" maxlength="100" value="{{ $dataDetail->teks }}"
                            readonly>
                    </div>
                </div>
            </td>
        </tr>
        <tr>
            <td style="width:25%">Jenis reklame</td>
            <td>
                @foreach ($dataJenis as $key => $val)
                    <div class="col-sm-6" style="margin-bottom: 3px;">
                        <input id="{{ $val->kode }}-{{ $formid }}" type="radio"
                            name="kodejenisreklame[{{ $formid }}]" value="{{ $val->kode }}"
                            {{ $val->namajenis == $dataDetail->namajenis ? 'checked' : 'disabled' }}
                            onclick="checkJenis(`{{ $val->kode }}`, `{{ $formid }}`)"
                            onchange="checkJenis(`{{ $val->kode }}`, `{{ $formid }}`)">
                        <label for="{{ $val->kode }}-{{ $formid }}"> {{ $val->namajenis }} </label>
                    </div>
                @endforeach
            </td>
        </tr>
        <tr {{ in_array($dataDetail->jenis, ['0107', '0900', '1000']) ? '' : 'style=display:none;' }}
            id="masadetik{{ $formid }}">
            <td style="width:25%">Input Masa Detik Per hari <span class="col-red">*</span></td>
            <td>
                <div class="input-group">
                    <div class="form-line">
                        <input type="text" class="form-control" name="masadetik[{{ $formid }}]"
                            id="inputmasadetik{{ $formid }}" value="{{ $dataDetail->masadetik }}"
                            onKeyPress="return isNumberKey(event);" min="0" max="86400" readonly>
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
                                    <input type="text" class="form-control"
                                        name="tempatpasang[{{ $formid }}]" value="{{ $dataDetail->nama }}"
                                        readonly>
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
                                        name="alamatpasang[{{ $formid }}]"
                                        id="alamatpasang{{ $formid }}" value="{{ $dataDetail->namajalan }}"
                                        readonly>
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
                                    <input type="text" class="form-control"
                                        name="nokavpasang[{{ $formid }}]"
                                        id="nokavpasang{{ $formid }}" value="{{ $dataDetail->nokav }}"
                                        readonly>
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
                                        name="kelurahanpemasangan[{{ $formid }}]"
                                        id="kelurahanpemasangan{{ $formid }}"
                                        value="{{ $dataDetail->namakelurahan }}" readonly>
                                    <input type="hidden" class="form-control"
                                        name="kodekelpasang[{{ $formid }}]"
                                        id="kodekelpasang{{ $formid }}"
                                        value="{{ $wilayah_reklame->kd_kelurahan }}" readonly>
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
                                        id="kecamatanpemasangan{{ $formid }}"
                                        name="kecamatanpemasangan[{{ $formid }}]"
                                        value="{{ $dataDetail->namakecamatan }}" readonly>
                                    <input type="hidden" class="form-control"
                                        name="kodekecpasang[{{ $formid }}]"
                                        id="kodekecpasang{{ $formid }}"
                                        value="{{ $wilayah_reklame->kd_kecamatan }}" readonly>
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
                                        name="kabkotpemasangan[{{ $formid }}]"
                                        id="kabkotpemasangan{{ $formid }}"
                                        value="{{ $dataDetail->namawilayah }}" readonly>
                                    <input type="hidden" class="form-control"
                                        name="kodedati2pasang[{{ $formid }}]"
                                        id="kodedati2pasang{{ $formid }}"
                                        value="{{ $wilayah_reklame->kd_dati2 }}" readonly>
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
                                    <input type="text" class="form-control"
                                        name="keterangan_objek[{{ $formid }}]" id="keterangan_objek{{ $formid }}"
                                        value="{{ $dataDetail->keterangan_objek }}">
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
                <div id="map{{ $formid }}" style="height: 300px;"></div>
                <div class="col-sm-4">
                    Longitude
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" id="longitude{{ $formid }}" class="form-control"
                                name="longitude[{{ $formid }}]" readonly>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    Latitude
                    <div class="form-group">
                        <div class="form-line">
                            <input type="text" id="latitude{{ $formid }}" class="form-control"
                                name="latitude[{{ $formid }}]" readonly>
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
                        <input type="text" class="form-control" name="noppbbreklame[{{ $formid }}]"
                            id="noppbb{{ $formid }}">
                    </div>
                </div>
            </td>
        </tr> --}}
        {{-- <tr>
            <td style="width:25%">No. Polisi</td>
            <td>
                <div class="form-group">
                    <div class="form-line">
                        <input type="text" class="form-control" name="nopol[{{ $formid }}]"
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
                        <input type="text" class="form-control" name="keteranganreklame[{{ $formid }}]"
                            value="{{ $dataDetail->keterangan }}" readonly>
                    </div>
                </div>
            </td>
        </tr>
        <tr>
            <td style="width:25%">Status Reklame</td>
            <td>
                <div class="form-group">
                    <div class="form-line">
                        <input type="text" class="form-control" name="descstatusreklame[{{ $formid }}]"
                            value="{{ $dataDetail->desc_reklame }}" readonly>
                        <input type="hidden" class="form-control" name="kodestatusreklame[{{ $formid }}]"
                            value="{{ $dataDetail->status_reklame }}">
                    </div>
                </div>
            </td>
        </tr>
        {{-- <tr>
            <td>Status Lokasi Pemasangan</td>
            <td>
                @foreach ($dataStatus as $key => $status)
                    <input id="{{ $status->kode_lokasi }}" type="radio"
                        name="kodelokasipemasangan[{{ $formid }}]" value="{{ $status->kode_lokasi }}"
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
                        <input type="text" class="form-control" name="namakelasjalan[{{ $formid }}]"
                            value="{{ $dataDetail->namakelas }}" readonly>
                        <input type="hidden" class="form-control" name="kodekelasjalan[{{ $formid }}]"
                            value="{{ $dataDetail->kodejalan }}" readonly>
                        <input type="hidden" class="form-control" name="kelasjalan[{{ $formid }}]"
                        value="{{ $dataDetail->kelasjalan }}" readonly>
                    </div>
                </div>
            </td>
        </tr>
        <tr>
            <td style="width:25%">Tata letak Pemasangan Reklame</td>
            <td>
                <div class="form-group">
                    <div class="form-line">
                        <input type="text" class="form-control" name="namaletakreklame[{{ $formid }}]"
                            value="{{ $dataDetail->nama_letak }}" readonly>
                        <input type="hidden" class="form-control" name="kodeletakreklame[{{ $formid }}]"
                            value="{{ $dataDetail->letak_reklame }}" readonly>
                    </div>
                </div>
            </td>
        </tr>
        <tr>
            <td style="width:25%">Jumlah Pemasangan</td>
            <td>
                <div class="form-group">
                    <div class="form-line">
                        <input type="text" class="form-control" name="jumlahpemasangan[{{ $formid }}]"
                            value="{{ $dataDetail->jmlpasang }}" readonly>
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
                                    <input type="number" class="form-control" max="10000"
                                        oninput="this.value = Math.abs(this.value)"
                                        name="panjang1[{{ $formid }}]" onkeyup="return calculateLuas('1')"
                                        onchange="return calculateLuas('1')" id="panjang1{{ $formid }}"
                                        value="{{ $dataDetail->panjang1 }}" readonly>
                                    <input type="number" style="display:none"
                                        name="panjang1_lama[{{ $formid }}]"
                                        value="{{ $dataDetail->panjang1 }}" readonly>
                                </div>
                            </div>
                        </td>
                        <td>x</td>
                        <td>
                            <div class="form-group">
                                <div class="form-line">
                                    <input type="number" class="form-control" max="10000"
                                        oninput="this.value = Math.abs(this.value)"
                                        name="lebar1[{{ $formid }}]" onkeyup="return calculateLuas('1')"
                                        onchange="return calculateLuas('1')" id="lebar1{{ $formid }}"
                                        value="{{ $dataDetail->lebar1 }}" readonly>
                                    <input type="number" style="display:none"
                                        name="lebar1_lama[{{ $formid }}]" value="{{ $dataDetail->lebar1 }}">
                                </div>
                            </div>
                        </td>
                        <td>=</td>
                        <td>
                            <div class="input-group">
                                <div class="form-line">
                                    <input type="text" class="form-control" name="total1[{{ $formid }}]"
                                        value="{{ $dataDetail->panjang1 * $dataDetail->lebar1 }}"
                                        id="total1{{ $formid }}" readonly>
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
                                    <input type="number" class="form-control" max="10000"
                                        oninput="this.value = Math.abs(this.value)"
                                        name="panjang2[{{ $formid }}]" onkeyup="return calculateLuas('2')"
                                        onchange="return calculateLuas('2')" id="panjang2{{ $formid }}"
                                        value="{{ $dataDetail->panjang2 }}" readonly>
                                    <input type="number" style="display:none"
                                        name="panjang2_lama[{{ $formid }}]"
                                        value="{{ $dataDetail->panjang2 }}">
                                </div>
                            </div>
                        </td>
                        <td>x</td>
                        <td>
                            <div class="form-group">
                                <div class="form-line">
                                    <input type="number" class="form-control" max="10000"
                                        oninput="this.value = Math.abs(this.value)"
                                        name="lebar2[{{ $formid }}]" onkeyup="return calculateLuas('2')"
                                        onchange="return calculateLuas('2')" id="lebar2{{ $formid }}"
                                        value="{{ $dataDetail->lebar2 }}" readonly>
                                    <input type="number" style="display:none"
                                        name="lebar2_lama[{{ $formid }}]" value="{{ $dataDetail->lebar2 }}">
                                </div>
                            </div>
                        </td>
                        <td>=</td>
                        <td>
                            <div class="input-group">
                                <div class="form-line">
                                    <input type="text" class="form-control" name="total2[{{ $formid }}]"
                                        value="{{ $dataDetail->panjang2 * $dataDetail->lebar2 }}"
                                        id="total2{{ $formid }}" readonly>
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
                                    <input type="number" class="form-control" max="10000"
                                        oninput="this.value = Math.abs(this.value)"
                                        name="panjang3[{{ $formid }}]" onkeyup="return calculateLuas('3')"
                                        onchange="return calculateLuas('3')" id="panjang3{{ $formid }}"
                                        value="{{ $dataDetail->panjang3 }}" readonly>
                                    <input type="number" style="display:none"
                                        name="panjang3_lama[{{ $formid }}]"
                                        value="{{ $dataDetail->panjang3 }}">
                                </div>
                            </div>
                        </td>
                        <td>x</td>
                        <td>
                            <div class="form-group">
                                <div class="form-line">
                                    <input type="number" class="form-control" max="10000"
                                        oninput="this.value = Math.abs(this.value)"
                                        name="lebar3[{{ $formid }}]" onkeyup="return calculateLuas('3')"
                                        onchange="return calculateLuas('3')" id="lebar3{{ $formid }}"
                                        value="{{ $dataDetail->lebar3 }}" readonly>
                                    <input type="number" style="display:none"
                                        name="lebar3_lama[{{ $formid }}]" value="{{ $dataDetail->lebar3 }}">
                                </div>
                            </div>
                        </td>
                        <td>=</td>
                        <td>
                            <div class="input-group">
                                <div class="form-line">
                                    <input type="text" class="form-control" name="total3[{{ $formid }}]"
                                        value="{{ $dataDetail->panjang3 * $dataDetail->lebar3 }}"
                                        id="total3{{ $formid }}" readonly>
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
                                    <input type="number" class="form-control" max="10000"
                                        oninput="this.value = Math.abs(this.value)"
                                        name="panjang4[{{ $formid }}]" onkeyup="return calculateLuas('4')"
                                        onchange="return calculateLuas('4')" id="panjang4{{ $formid }}"
                                        value="{{ $dataDetail->panjang4 }}" readonly>
                                    <input type="number" style="display:none"
                                        name="panjang4_lama[{{ $formid }}]"
                                        value="{{ $dataDetail->panjang4 }}">
                                </div>
                            </div>
                        </td>
                        <td>x</td>
                        <td>
                            <div class="form-group">
                                <div class="form-line">
                                    <input type="number" class="form-control" max="10000"
                                        oninput="this.value = Math.abs(this.value)"
                                        name="lebar4[{{ $formid }}]" onkeyup="return calculateLuas('4')"
                                        onchange="return calculateLuas('4')" id="lebar4{{ $formid }}"
                                        value="{{ $dataDetail->lebar4 }}" readonly>
                                    <input type="number" style="display:none"
                                        name="lebar4_lama[{{ $formid }}]" value="{{ $dataDetail->lebar4 }}">
                                </div>
                            </div>
                        </td>
                        <td>=</td>
                        <td>
                            <div class="input-group">
                                <div class="form-line">
                                    <input type="text" class="form-control" name="total4[{{ $formid }}]"
                                        value="{{ $dataDetail->panjang4 * $dataDetail->lebar4 }}"
                                        id="total4{{ $formid }}" readonly>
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
                                        name="luasreklame[{{ $formid }}]" readonly
                                        style="display:inline-block;width:75%" id="luas{{ $formid }}"
                                        value="{{ $luas }}">
                                    <input type="hidden" class="form-control"
                                        name="luasreklame_lama[{{ $formid }}]" readonly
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
                        <input type="text" class="form-control" name="tinggireklame[{{ $formid }}]"
                            id="tinggireklame{{ $formid }}" value="{{ $dataDetail->tinggi }}"
                            maxlength="22" required readonly>
                        <input type="hidden" class="form-control" name="tinggireklame_lama[{{ $formid }}]"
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
                        <input type="text" class="form-control" name="lebihsempadan[{{ $formid }}]"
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
                        <input type="text" class="form-control" name="jumlahmuka[{{ $formid }}]"
                            value="{{ $dataDetail->muka }}" id="muka{{ $formid }}" readonly>
                    </div>
                </div>
            </td>
        </tr> --}}

        <tr>
            <td style="width:25%">Jangka Waktu Pemasangan Lama</td>
            <td>
                <div class="form-group">
                    <div class="form-line">
                        <input type="text" class="form-control" name="tglawal[{{ $formid }}]"
                            value="{{ \Carbon\Carbon::parse($awalpasang)->format('Y-m-d') }}" readonly
                            style="width:43%;display:inline;">&nbsp;&nbsp;
                        <sup>s</sup>/<sub>d</sub>&nbsp;&nbsp;
                        <input type="text" class="form-control" name="tglakhir[{{ $formid }}]"
                            value="{{ \Carbon\Carbon::parse($akhirpasang)->format('Y-m-d') }}" readonly
                            style="width:43%;display:inline;">
                    </div>
                </div>
            </td>
        </tr>
        <tr>
            <td style="width:25%">Jangka Waktu Pemasangan Baru <span class="col-red">*</span></td>
            <td>
                <div class="form-group">
                    <div class="form-line">
                        <?php
                        $oldDate = new Carbon\Carbon($akhirpasang);
                        $oldDate->addDays(1);

                        $batasDate = new Carbon\Carbon($akhirpasang);
                        $batasDate->addYears(1);
                        ?>
                        <input type="text" class="form-control" name="tglawalbaru[{{ $formid }}]"
                            id="awalpasangbaru{{ $formid }}"
                            value="{{ date('Y-m-d', strtotime($oldDate)) }}" style="width:43%;display:inline;"
                            data-awal-pasang="{{ $oldDate }}" readonly>

                        &nbsp;&nbsp;
                        <sup>s</sup>/<sub>d</sub>&nbsp;&nbsp;

                        <input type="text" class="datepicker form-control akhirpasangbaru"
                            data-batas-pasang="{{ $batasDate }}" placeholder="Please choose a date..."
                            data-dtp="dtp_hxvjg" id="akhirpasangbaru{{ $formid }}"
                            name="tglakhirbaru[{{ $formid }}]" style="width:43%;display:inline;"
                            onchange="return validasiTanggalPemasangan(`{{ $formid }}`)" required>
                    </div>
                </div>
            </td>
        </tr>
        <tr>
            <td style="width:25%">Masa Pajak</td>
            <td>
                <div class="input-group">
                    <div class="form-line">
                        <input type="text" class="form-control" name="masapajak[{{ $formid }}]"
                            id="masapajak{{ $formid }}" readonly>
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
                        <input type="text" class="form-control only-number" name="ketinggianreklame[{{ $formid }}]"
                            id="ketinggianreklame{{ $formid }}"
                            value="{{ $dataDetail->tinggi }}" maxlength="22" required
                            >
                        <input type="hidden" class="form-control"
                            name="ketinggianreklame_lama[{{ $formid }}]"
                            value="{{ $dataDetail->tinggi }}" readonly>
                    </div>
                </div>
            </td>
        </tr>
        <tr>
            <td style="width:25%">Isi Materi Reklame</td>
            <td>
                @foreach ($dataTipe as $key => $val)
                    @php($firstPick = !$key ? 'checked' : 'disabled')
                    <div class="col-sm-6" style="margin-bottom: 3px;">
                        <input id="{{ $val->kodetipe }}-{{ $formid }}" type="radio"
                            name="kodejenisproduk[{{ $formid }}]" value="{{ $val->kodetipe }}"
                            {!! $dataDetail->tipe_reklame == $val->kodetipe ? 'checked' : 'disabled' !!}>
                        <label for="!!{ $val->kodetipe }}-{{ $formid }}"> {{ $val->namatipe }} </label>
                    </div>
                @endforeach
            </td>
        </tr>
        {{-- <tr>
            <td style="width:25%">Nomor Izin PTSP</td>
            <td>
                <div class="form-group">
                    <div class="form-line">
                        <input type="text" class="form-control text_uppercase" name="nomorizinptsp[{{ $formid }}]"
                            maxlength="100" id="nomorizinptsp{{ $formid }}">
                    </div>
                </div>
            </td>
        </tr> --}}
        <tr>
            <td style="width:25%">Ajukan Kompensasi</td>
            <td>
                <div class="col-sm-6" style="margin-bottom: 3px;">
                    <input id="kompensasi_yes{{ $formid }}" type="radio" name="kompensasi[{{ $formid }}]" class="form-control is_kompensasi" value="1" onchange="setAktifSkpdlb(`{{ $formid }}`,`1`,)">
                    <label for="kompensasi_yes{{ $formid }}">Ya</label>
                    <input id="kompensasi_no{{ $formid }}" type="radio" name="kompensasi[{{ $formid }}]" class="form-control is_kompensasi" value="0" onchange="setAktifSkpdlb(`{{ $formid }}`,`0`)">
                    <label for="kompensasi_no{{ $formid }}">Tidak</label>
                </div>
            </td>
        </tr>
        <tr>
            <td style="width:25%">
                {{-- <div class="d-flex" style="display: flex; align-items: center;position: relative;">
                    <span style="margin-right:10px;">Ajukan Kompensasi ?</span>
                    <input id="is_kompensasi{{ $formid }}" name="is_kompensasi[{{ $formid }}]" value="ya" type="checkbox" onchange="setAktifSkpdlb(`{{ $formid }}`)" style="margin-left:5px;">
                    <label for="is_kompensasi{{ $formid }}"></label>
                </div> --}}
            </td>
            <td>
                <div id="kompensasi_true{{ $formid }}" style="display: none;">
                    <div class="form-group m-b-0">
                        <div class="form-line">
                            <input type="text" class="form-control only-number txt-skpdlb " data-id="{{ $formid }}" name="no_skpd_lb[{{ $formid }}]" maxlength="25" id="no_skpd_lb{{ $formid }}">
                        </div>
                    </div>
                    <small class="col-red">*Silahkan masukkan nomor skpd yang akan diajukan (SKPD sebelumnya), lalu Tekan <b>Enter</b></small>
                </div>
                <div id="kompensasi_false{{ $formid }}" >
                    -
                </div>
                <img src="https://pajol.bapenda/images/loads.gif" id="is-kompensasi{{ $formid }}-load" style="display: none;">
            </td>
        </tr>
        <tr style="display:none">
            <td style="width:25%">Status Produk</td>
            <td>
                <div class="form-group">
                    <div class="form-line">
                        <input type="text" class="form-control" name="statusproduk[{{ $formid }}]"
                            value="{{ $dataDetail->produk_reklame }}" readonly>
                        <input type="hidden" class="form-control" name="kodeprodukreklame[{{ $formid }}]"
                            value="{{ $dataDetail->kd_produk_reklame }}" readonly>
                    </div>
                </div>
            </td>
        </tr>
        {{-- <tr>
            <td>Tanda Pengenal Usaha</td>
            <td>
                <div class="input-group">
                    <select class="form-control show-tick" id="tandapengenal{{ $formid }}"
                        name="pengenal[{{ $formid }}]">
                        <option value="">-- Pilih Tanda Pengenal Usaha--</option>
                        <option value="Ya">Ya</option>
                        <option value="Tidak">Tidak</option>
                    </select>
                </div>
            </td>
        </tr> --}}
    </table>
    <input type="hidden" class="form-control" name="id_pelayanan[{{ $formid }}]"
        id="id_pelayanan{{ $formid }}" value="{{ $pelayananid }}">
    <input type="hidden" class="form-control" name="nopdreklame[{{ $formid }}]"
        id="nopd_reklame{{ $formid }}" value="{{ $dataDetail->nopd }}">
    <input type="hidden" class="form-control" name="nomorskpdlama[{{ $formid }}]"
        id="nomor_skpd_lama{{ $formid }}" value="{{ $dataDetail->nomorpenetapan }}">
    <input type="hidden" class="form-control" name="unit_kewenangan[{{ $formid }}]"
        id="unit_kewenagnan{{ $formid }}" value="{{ $dataDetail->unit_kewenangan }}">


    {{-- <h2>Keterangan Tambahan</h2>

    <hr> --}}
    <h4>D. Keterangan :</h4>
    <hr>

    <div class="row clearfix">
        <div class="col-sm-12">
            <div class="form-group">
                <div class="form-line">
                    <textarea rows="6" class="form-control no-resize" id="keterangan{{ $formid }}"
                        placeholder="Berikan keterangan tambahan..." name="keterangan[{{ $formid }}]" maxlength="255"></textarea>
                </div>
            </div>
        </div>
    </div>

    @if ($formid == 0)
        @foreach ($dataPendukung as $pendukung)
            <div class="row clearfix data-pendukung">
                <div class="col-xs-1">
                    <img src="{{ asset('images/no-image.jpg') }}" class="img-responsive thumbnail"
                        id="display-image-dokumen-pendukung{{ $pendukung->dokumenid . $formid }}"
                        style="max-width: 80%; max-height: 80px; cursor: pointer;"
                        onclick="upload_dokumen_pendukung('{{ $pendukung->dokumenid . $formid }}');">
                    <input type="file"
                        name="imagedokumenpendukung{{ $pendukung->dokumenid }}[{{ $formid }}]"
                        id="imagedokumenpendukung{{ $pendukung->dokumenid }}{{ $formid }}"
                        style="display: none;" accept="image/*;capture=camera" />
                </div>
                <div class="col-xs-6">
                    <p class="m-b-10 font-bold"> {{ $pendukung->dokumen }} {!! $pendukung->mandatory == 1 ? '<span class="col-red">*</span>' : '' !!} </p>
                    <span id="filename-dokumen-pendukung{{ $pendukung->dokumenid }}{{ $formid }}"> </span>
                </div>
                <div class="col-xs-3">
                    @if (!empty($pendukung->filelampiran))
                        <div class="col-xs-1">
                            <label>
                                <input type="checkbox" class="filled-in"
                                    style="margin-left: 50%;left: 0px; opacity: 100"
                                    name="use_last_document[{{ $formid }}][{{ $pendukung->dokumenid }}]"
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
