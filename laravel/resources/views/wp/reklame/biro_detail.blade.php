@extends('layouts.homebsb')
@section('title')
    <div class="row clearfix">
        <div class="col-md-12 m-b-0">
            <h1 class="font-24">SURAT PERMOHONAN PENDAFTARAN PERUSAHAAN JASA PERIKLANAN - PAJAK REKLAME</h1>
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
                        <div class="form-spopd-content">
                            <ul class="nav nav-tabs tab-nav-right form-spopd-tab-nav" role="tablist">
                            </ul>
                            <form action="{{ url('wp/reklame/biro/simpan') }}" method="POST"
                                enctype="multipart/form-data" id="form-perpanjangan">
                                @csrf
                                <input type="hidden" name="id_pelayanan" id="id_pelayanan" value="{{ $pelayananid }}">
                                <input type="hidden" name="idpermohonan" id="idpermohonan" value="{{ !empty($biro) ? $biro->id : '' }}">
                                <input type="hidden" name="id_table_mpelayanan" id="id_table_mpelayanan" value="{{ !empty($pelayanan) ? $pelayanan->idmpelayanan : '' }}">


                                <input type="hidden" name="nomorbiro" id="nomorbiro" value="{{ !empty($pelayanan) ? $pelayanan->no_ketetapan_lama : '' }}">

                                <div class="tab-content form-spopd-tab-content">
                                    <table class="table table-bordered table-striped table-hover" style="width: 100%">
                                        <tr>
                                            <td style="width:25%">Jenis Permohonan</td>
                                            <td>
                                                @if ($pelayananid == '32')
                                                    <input id="baru" type="radio" value="BIRO BARU" name="jenispermohonan"
                                                    checked {{ $type == 'detil' ? 'disabled' : '' }}>
                                                    <label for="baru"> Pendaftaran Baru </label>
                                                @endif
                                                @if ($pelayananid == '33')
                                                    <input id="baru" type="radio" value="BIRO PERPANJANGAN" name="jenispermohonan"
                                                    checked {{ $type == 'detil' ? 'disabled' : '' }}>
                                                    <label for="baru"> Perpanjangan <b>{{ !empty($pelayanan) ? $pelayanan->no_ketetapan_lama : '' }}</b> </label>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr id="dikuasakan">
                                            <td style="width:25%">Status Kuasa <span class="col-red">*</td>
                                            <td>
                                                <input id="kuasa" type="radio" value="DIKUASAKAN" name="jeniskuasa"
                                                    onclick="return checkKuasa()" {{ $biro->jeniskuasa == 'DIKUASAKAN' ? 'checked' : '' }} {{ $type == 'detil' ? 'disabled' : '' }}>
                                                <label for="kuasa"> Sebagai Penerima Kuasa </label> <br>
                                                <input id="tidakkuasa" type="radio" value="TIDAK DIKUASAKAN"
                                                    name="jeniskuasa" onclick="return checkKuasa()" {{ $biro->jeniskuasa == 'DIKUASAKAN' ? '' : 'checked' }} {{ $type == 'detil' ? 'disabled' : '' }}>
                                                <label for="tidakkuasa"> Tidak Dikuasakan </label>
                                            </td>
                                        </tr>
                                    </table>
                                    <div id="wizard_horizontal">
                                        <div id="diberikankuasa" {{ $biro->jeniskuasa == 'DIKUASAKAN' ? '' : 'style=display:none' }} >
                                            <h4>Nama Yang Diberikan Kuasa :</h4>
                                            <hr>
                                            <table class="table table-bordered table-striped table-hover"
                                                style="width: 100%">
                                                <tr>
                                                    <td style="width:25%">NIK Kuasa</td>
                                                    <td>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control" id="niknpwpkuasa"
                                                                    name="niknpwpkuasa" readonly
                                                                    value="{{ $biro->nikkuasa }}" {{ $type == 'detil' ? 'disabled' : '' }}>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:25%">Nama Kuasa</td>
                                                    <td>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control kuasa" readonly
                                                                    name="namakuasa" id="namakuasa" value="{{ $biro->namakuasa }}" {{ $type == 'detil' ? 'disabled' : '' }}>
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
                                                                    name="alamatkuasa" id="alamatkuasa" value="{{ $biro->alamatkuasa }}" {{ $type == 'detil' ? 'disabled' : '' }}>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            RT
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control kuasa"
                                                                        readonly name="rtkuasa" id="rtkuasa" value="{{ $biro->rtkuasa }}" {{ $type == 'detil' ? 'disabled' : '' }}>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            RW
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control kuasa"
                                                                        readonly name="rwkuasa" id="rwkuasa" value="{{ $biro->rwkuasa }}" {{ $type == 'detil' ? 'disabled' : '' }}>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            Kode Pos
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control kuasa"
                                                                        readonly name="kodeposkuasa" id="kdposkuasa" value="{{ $biro->kodeposkuasa }}" {{ $type == 'detil' ? 'disabled' : '' }}>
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
                                                                    name="kelurahankuasa" id="kelurahankuasa" value="{{ $biro->kelnamakuasa }}" {{ $type == 'detil' ? 'disabled' : '' }}>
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
                                                                    name="kecamatankuasa" id="kecamatankuasa"  value="{{ $biro->kecnamakuasa }}" {{ $type == 'detil' ? 'disabled' : '' }}>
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
                                                                    name="kabkotkuasa" id="kabkotkuasa" value="{{ $biro->datinamakuasa }}" {{ $type == 'detil' ? 'disabled' : '' }}>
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
                                                                    name="provinsikuasa" id="provinsikuasa" {{ $type == 'detil' ? 'disabled' : '' }}>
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
                                                                    name="nomortelpkuasa" id="notelpkuasa" readonly
                                                                    onKeyPress="return isNumberKey(event);" value="{{ $biro->telpkuasa }}" {{ $type == 'detil' ? 'disabled' : '' }}>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width:25%">Email Kuasa</td>
                                                    <td>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="email" class="form-control kuasa"
                                                                    name="emailkuasa" readonly id="emailkuasa" value="{{ $biro->emailkuasa }}" {{ $type == 'detil' ? 'disabled' : '' }}>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>

                                        {{-- <h2>Data Pemilik Perusahaan Jasa Periklanan</h2>
                                        <hr> --}}
                                        <div class="header p-l-0">
                                            <h4>I. Data Pemilik Perusahaan Jasa Periklanan :</h4>
                                        </div>

                                        <table class="table table-bordered table-striped table-hover" style="width: 100%">
                                            <tr>
                                                <td style="width:25%">Nomor Induk Kependudukan (NIK)</td>
                                                <td>
                                                    <div>
                                                        <div class="input-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control"
                                                                    id="nikpemilik" name="nikpemilik"
                                                                    onKeyPress="return isNumberKey(event);"
                                                                    onchange="checkData('pemilik', 'nik');"
                                                                    placeholder="Nomor Induk Kependudukan (NIK) Pemilik"  value="{{ !empty($biro) ? $biro->nikpemilik : '' }}" {{ $pelayananid == '33' ? 'readonly' : '' }} {{ $type == 'detil' ? 'disabled' : '' }}>
                                                            </div>
                                                            <img src="{{ asset('images/loads.gif') }}"
                                                                id="nikpemilik-load" style="display: none;">
                                                            <label id="nikpemilik-error" class="error" for="nikpemilik"
                                                                style="display: none;"></label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Nomor Pokok Wajib Pajak (NPWP)</td>
                                                <td>
                                                    <div>
                                                        <div class="input-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control"
                                                                    id="npwppemilik" name="npwppemilik"
                                                                    onKeyPress="return isNumberKey(event);"
                                                                    onchange="checkData('pemilik', 'nik');"
                                                                    placeholder="Nomor Pokok Wajib Pajak (NPWP) Pemilik" value="{{ !empty($biro) ? $biro->npwppemilik : '' }}" {{ $pelayananid == '33' ? 'readonly' : '' }} {{ $type == 'detil' ? 'disabled' : '' }}>
                                                            </div>
                                                            <img src="{{ asset('images/loads.gif') }}"
                                                                id="npwppemilik-load" style="display: none;">
                                                            <label id="npwppemilik-error" class="error" for="npwppemilik"
                                                                style="display: none;"></label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Nama Pemilik Perusahaan Periklanan</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control"
                                                                name="namapemilik" id="namapemilik"
                                                                onchange="checkData('pemilik', 'nik');" value="{{ !empty($biro) ? $biro->namapemilik : '' }}" required {{ $pelayananid == '33' ? 'readonly' : '' }} {{ $type == 'detil' ? 'disabled' : '' }}>
                                                        </div>
                                                        <label id="namapemilik-error" class="error"
                                                            for="namapemilik" style="display: none;"></label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Alamat Pemilik Perusahaan Periklanan</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control"
                                                                name="alamatpemilik" id="alamatpemilik" maxlength="120" value="{{ !empty($biro) ? $biro->alamatpemilik : '' }}"  {{ $pelayananid == '33' ? 'readonly required' : '' }} {{ $type == 'detil' ? 'disabled' : '' }}>
                                                        </div>
                                                    </div>
                                                    @if ($pelayananid == '32')
                                                        <div class="col-sm-4">
                                                            RT
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control only-number" maxlength="3"
                                                                        name="rtpemilik" id="rtpemilik" value="{{ !empty($biro) ? $biro->rtpemilik : '' }}"  {{ $pelayananid == '33' ? 'readonly required' : '' }} {{ $type == 'detil' ? 'disabled' : '' }}>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            RW
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control only-number" maxlength="3"
                                                                        name="rwpemilik" id="rwpemilik" value="{{ !empty($biro) ? $biro->rwpemilik : '' }}" required {{ $pelayananid == '33' ? 'readonly required' : '' }} {{ $type == 'detil' ? 'disabled' : '' }}>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            Kode Pos
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control only-number" maxlength="5"
                                                                        name="kodepospemilik" id="kodepospemilik" value="{{ !empty($biro) ? $biro->kodepospemilik : '' }}" required {{ $pelayananid == '33' ? 'readonly required' : '' }}  {{ $type == 'detil' ? 'disabled' : '' }}>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if ($pelayananid == '32')
                                                <tr>
                                                    <td style="width:25%">Kelurahan</td>
                                                    <td>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control"
                                                                    name="kelurahanpemilik" id="kelurahanpemilik" value="{{ !empty($biro) ? $biro->kelnamapemilik : '' }}" required {{ $type == 'detil' ? 'disabled' : '' }}>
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
                                                                    name="kecamatanpemilik" id='kecamatanpemilik' value="{{ !empty($biro) ? $biro->kecnamapemilik : '' }}" required {{ $type == 'detil' ? 'disabled' : '' }}>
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
                                                                    name="kabkotapemilik" id='kabkotapemilik' value="{{ !empty($biro) ? $biro->datinamapemilik : '' }}" required {{ $type == 'detil' ? 'disabled' : '' }}>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                            <tr>
                                                <td style="width:25%">Nomor Telepon</td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control" name="telppemilik"
                                                                id='telppemilik' onKeyPress="return isNumberKey(event);" value="{{ !empty($biro) ? $biro->telppemilik : '' }}" {{ $pelayananid == '33' ? 'readonly' : '' }} required {{ $type == 'detil' ? 'disabled' : '' }}>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>

                                        <div class="header p-l-0">
                                            <h4>II. Data Perusahaan Jasa Periklanan :</h4>
                                            <div class="alert alert-warning is-data-wajib-pajak-alert"
                                                style="display: none;">
                                                Karena diselenggarakan sendiri, isian data wajib pajak disamakan dengan data
                                                pemilik reklame
                                            </div>
                                        </div>
                                        <table class="table table-bordered table-striped table-hover" style="width:100%">

                                            <tr class="is-data-wajib-pajak">
                                                <td style="width:25%">Nomor Pokok Wajib Pajak (NPWP)<span class="col-red">*</span></td>
                                                <td>
                                                    <div id="divnpwpwp">
                                                        <div class="input-group">
                                                            <div class="form-line">
                                                                <input type="text" class="form-control" id="npwpbiro"
                                                                    name="npwpbiro" onKeyPress="return isNumberKey(event);"
                                                                    onchange="checkData('biro', 'npwp');"
                                                                    placeholder="Nomor Pokok Wajib Pajak (NPWP) Badan" value="{{ !empty($biro) ? $biro->npwpbiro : '' }}" {{ $pelayananid == '33' ? 'readonly' : '' }} required {{ $type == 'detil' ? 'disabled' : '' }}>
                                                            </div>
                                                            <img src="{{ asset('images/loads.gif') }}" id="npwpbiro-load"
                                                                style="display: none;">
                                                            <label id="npwpbiro-error" class="error" for="npwpbiro"
                                                                style="display: none;"></label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr class="is-data-wajib-pajak">
                                                <td style="width:25%">Nama Perusahaan Jasa Periklanan <span class="col-red">*</span></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" id="namabiro" class="form-control is-auto-filled-biro"
                                                                name="namabiro" value="{{ !empty($biro) ? $biro->namabiro : '' }}" {{ $pelayananid == '33' ? 'readonly' : '' }} onchange="checkData('biro', 'npwp');"
                                                                {{ $type == 'detil' ? 'disabled' : '' }} >
                                                        </div>
                                                        <label id="namabiro-error" class="error" for="namabiro"
                                                            style="display: none;"></label>
                                                    </div>
                                                </td>
                                            </tr>
                                            @if ($pelayananid == '32')
                                            <tr class="is-data-wajib-pajak" id="domisili-perushaan">
                                                <td style="width:25%">Domisili Perusahaan Jasa Periklanan<span class="col-red">*</span></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select class="form-control show-tick" id="domisilibiro" name="domisilibiro" onchange="check_domisili(this.value);" {{ $pelayananid == '33' ? '' : 'required' }} {{ $type == 'detil' ? 'disabled' : '' }}>
                                                                <option value="">--Pilih Domisili--</option>
                                                                <option value="DKI" {{ $biro->domisilibiro == 'DKI' ? 'selected' : '' }}>DKI JAKARTA</option>
                                                                <option value="LUARDKI" {{ $biro->domisilibiro == 'DKI' ? '' : 'selected' }}>LUAR DKI JAKARTA</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endif
                                            <tr class="is-data-wajib-pajak">
                                                <td style="width:25%">Alamat Perusahaan Jasa Periklanan <span class="col-red">*</span></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" id="alamatbiro" class="form-control is-auto-filled-biro"
                                                                name="alamatbiro" value="{{ !empty($biro) ? $biro->alamatbiro : '' }}" {{ $pelayananid == '33' ? 'readonly' : '' }} required {{ $type == 'detil' ? 'disabled' : '' }}>
                                                        </div>
                                                    </div>
                                                    @if ($pelayananid == '32')
                                                        <div class="row">
                                                            <div class="col-sm-4">
                                                                RT <span class="col-red">*</span>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text" id="rtbiro" class="form-control only-number "
                                                                            name="rtbiro" maxlength="3" value="{{ !empty($biro) ? $biro->rtbiro : '' }}" required {{ $type == 'detil' ? 'disabled' : '' }}>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                RW <span class="col-red">*</span>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text" id="rwbiro" class="form-control only-number "
                                                                            name="rwbiro" maxlength="3" value="{{ !empty($biro) ? $biro->rwbiro : '' }}" required {{ $type == 'detil' ? 'disabled' : '' }}>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                Kode Pos <span class="col-red">*</span>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text" id="kodeposbiro" class="form-control only-number "
                                                                            name="kodeposbiro" maxlength="5" value="{{ !empty($biro) ? $biro->kodeposbiro : '' }}" required {{ $type == 'detil' ? 'disabled' : '' }}>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    @if (!empty($biro) && $biro->domisilibiro == 'LUARDKI')
                                                        <div class="row" id="domisiliout">
                                                            <div class="col-sm-3 col-md-3">
                                                                Provinsi <span class="col-red">*</span>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text" id="provinsibiro" name="provinsibiro" class="form-control is-auto-filled-biro" value="{{ !empty($biro) ? $biro->provnamabiro : '' }}" required {{ $type == 'detil' ? 'disabled' : '' }}>
                                                                        <input type="hidden" id="kodeprovinsibiro" name="kodeprovinsibiro" class="form-control is-auto-filled-biro" value="{{ !empty($biro) ? $biro->provkodebiro : '' }}" {{ $type == 'detil' ? 'disabled' : '' }}>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-3 col-md-3">
                                                                Kota/Kab. Adm. <span class="col-red">*</span>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        {{-- <select class="form-control show-tick" id="kabkotaupppd" name="kabkotaupppd" onchange="get_kecamatan();" required>
                                                                            <option value="">--Pilih Kabupaten/Kota--</option>
                                                                            @foreach (list_kota() as $kd_dati2 => $nm_dati2)
                                                                                <option required="true" value="{{ $kd_dati2 }}">{{ $nm_dati2 }}</option>
                                                                            @endforeach
                                                                        </select> --}}
                                                                        <input type="text" id="kabkotabiro" name="kabkotabiro" class="form-control is-auto-filled-biro " value="{{ !empty($biro) ? $biro->datinamabiro : '' }}" required {{ $type == 'detil' ? 'disabled' : '' }}>
                                                                        <input type="hidden" id="kodekabkotabiro" value="{{ !empty($biro) ? $biro->datikodebiro : '' }}" name="kodekabkotabiro" class="form-control" {{ $type == 'detil' ? 'disabled' : '' }}>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-3 col-md-3">
                                                                Kecamatan <span class="col-red">*</span>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        {{-- <select required class="form-control show-tick" id="kecamatanupppd" name="kecamatanupppd" onchange="get_kelurahan();" required>
                                                                            <option required="true" value="">--Pilih Kecamatan--</option>
                                                                        </select> --}}
                                                                        <input type="text" id="kecbiro" value="{{ !empty($biro) ? $biro->kecnamabiro : '' }}" name="kecbiro" class="form-control is-auto-filled-biro" required {{ $type == 'detil' ? 'disabled' : '' }}>
                                                                        <input type="hidden" id="kodekecbiro" name="kodekecbiro" value="{{ !empty($biro) ? $biro->kodekecbiro : '' }}" class="form-control" {{ $type == 'detil' ? 'disabled' : '' }} >
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-3 col-md-3">
                                                                Kelurahan <span class="col-red">*</span>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        {{-- <select class="form-control show-tick" id="kelurahanupppd" name="kelurahanupppd" required>
                                                                            <option required="true" value="" selected="selected">--Pilih Kelurahan--</option>
                                                                        </select> --}}
                                                                        <input type="text" value="{{ !empty($biro) ? $biro->kelnamabiro : '' }}" id="kelbiro" name="kelbiro" class="form-control is-auto-filled-biro" required {{ $type == 'detil' ? 'disabled' : '' }}>
                                                                        <input type="hidden" value="{{ !empty($biro) ? $biro->kodekelbiro : '' }}" id="kodekelbiro" name="kodekelbiro" class="form-control" {{ $type == 'detil' ? 'disabled' : '' }}>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif

                                                </td>
                                            </tr>
                                            <tr id="upppdtujuan">
                                                <td style="width:25%"><span class="textdomisili">{{ ($biro->domisilibiro == 'LUARDKI') ? 'Tujuan UPPPD Permohonan' : 'Wilayah Perusahaan Jasa Periklanan' }}</span><span class="col-red">*</span></td>
                                                <td>
                                                    @if ($pelayananid == '32')
                                                        <div class="row">
                                                            <div class="col-sm-4 col-md-4">
                                                                Kota/Kab. Adm. <span class="col-red">*</span>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <select class="form-control show-tick" id="kabkotaupppd" name="kabkotaupppd" onchange="get_kecamatan(this.value, 'upppd');" required {{ $type == 'detil' ? 'disabled' : '' }}>
                                                                            <option value="">--Pilih Kabupaten/Kota--</option>
                                                                            @foreach (list_kota() as $kd_dati2 => $nm_dati2)
                                                                                <option {{ $biro->kantor->kd_dati2 == $kd_dati2 ? 'selected' : '' }} value="{{ $kd_dati2 }}">{{ $nm_dati2 }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-4 col-md-4">
                                                                Kecamatan <span class="col-red">*</span>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <select required class="form-control show-tick" id="kecamatanupppd" name="kecamatanupppd" onchange="get_kelurahan(this.value, 'upppd');" required {{ $type == 'detil' ? 'disabled' : '' }}>
                                                                            <option value="{{ $biro->kantor->kd_kecamatan }}">{{ ($biro->domisilibiro == 'LUARDKI') ?  $upppd_tujuan->nm_kecamatan : $biro->kecnamabiro }}</option>
                                                                        </select>
                                                                        {{-- <select required class="form-control show-tick" id="kecamatanupppd" name="kecamatanupppd" onchange="get_kelurahan(this.value, 'upppd');" required>
                                                                            <option required="true" value="">--Pilih Kecamatan--</option>
                                                                        </select> --}}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            @if ($biro->domisilibiro !== 'LUARDKI')
                                                                <div class="col-sm-4 col-md-4">
                                                                    Kelurahan <span class="col-red">*</span>
                                                                    <div class="form-group">
                                                                        <div class="form-line">
                                                                            <select class="form-control show-tick" id="kelurahanupppd" name="kelurahanupppd" required>
                                                                                <option value="{{ $biro->kelnamabiro }}" selected="selected">{{ $biro->kelkodebiro }}</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif

                                                        </div>
                                                    @else
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" id="unitkerja" class="form-control"
                                                                name="unitkerja" value="{{ !empty($biro) ? $biro->kantor->unitkerja : '' }}" {{ $pelayananid == '33' ? 'readonly' : '' }} required {{ $type == 'detil' ? 'disabled' : '' }}>
                                                            <input type="hidden" id="unitkewenanganreklame" class="form-control"
                                                                name="unitkewenanganreklame" value="{{ !empty($biro) ? $biro->unitkewenangan : '' }}" {{ $pelayananid == '33' ? 'readonly' : '' }} required>
                                                            <input type="hidden" id="kabkotaupppd" class="form-control"
                                                                name="kabkotaupppd" value="{{ !empty($biro) ? $biro->kantor->kd_dati2 : '' }}" {{ $pelayananid == '33' ? 'readonly' : '' }} required>
                                                            <input type="hidden" id="kecamatanupppd" class="form-control"
                                                                name="kabkotaupppd" value="{{ !empty($biro) ? $biro->kantor->kd_kecamatan : '' }}" {{ $pelayananid == '33' ? 'readonly' : '' }} required>
                                                        </div>
                                                    </div>
                                                    @endif
                                                </td>
                                            </tr>
                                            {{-- <tr class="is-data-wajib-pajak">
                                                <td style="width:25%">Kota/Kab. Adm. <span class="col-red">*</span></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select class="form-control show-tick" id="kabkotaupppd" name="kabkotaupppd" onchange="get_kecamatan();" required>
                                                                <option value="">--Pilih Kabupaten/Kota--</option>
                                                                @foreach (list_kota() as $kd_dati2 => $nm_dati2)
                                                                    <option required="true" value="{{ $kd_dati2 }}">{{ $nm_dati2 }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr class="is-data-wajib-pajak">
                                                <td style="width:25%">Kecamatan <span class="col-red">*</span></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select required class="form-control show-tick" id="kecamatanupppd" name="kecamatanupppd" onchange="get_kelurahan();" required>
                                                                <option required="true" value="">--Pilih Kecamatan--</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr class="is-data-wajib-pajak">
                                                <td style="width:25%">Kelurahan <span class="col-red">*</span></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select class="form-control show-tick" id="kelurahanupppd" name="kelurahanupppd" required>
                                                                <option required="true" value="" selected="selected">--Pilih Kelurahan--</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr> --}}
                                            <tr class="is-data-wajib-pajak">
                                                <td style="width:25%">NIB <span class="col-red">*</span></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" id="nib" class="form-control" {{ $type == 'detil' ? 'disabled' : '' }}
                                                                name="nib" value="{{ !empty($biro) ? $biro->nib : '' }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            TMT AWAL <span class="col-red">*</span>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" id="tmtawal" class="form-control" {{ $type == 'detil' ? 'disabled' : '' }}  name="tmtawal" value="{{ !empty($biro) ? $biro->tmtawal : '' }}" required >
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            TMT AKHIR <span class="col-red">*</span>
                                                            <div class="form-group">
                                                                <div class="form-line">
                                                                    <input type="text" id="tmtakhir" class="form-control" {{ $type == 'detil' ? 'disabled' : '' }} name="tmtakhir" value="{{ !empty($biro) ? $biro->tmtakhir : '' }}" >
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Email Perushaan Jasa Periklanan <span class="col-red">*</span></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="email" class="form-control" name="emailbiro" id="emailbiro" value="{{ $biro->emailbiro }}" required {{ $type == 'detil' ? 'disabled' : '' }}>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width:25%">Nomor Telepon/ HP/ Faks <span class="col-red">*</span></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" class="form-control only-number" name="telpbiro" id="telpbiro" required onKeyPress="return isNumberKey(event);" value="{{ !empty($biro) ? $biro->telpbiro : '' }}" {{ $type == 'detil' ? 'disabled' : '' }}>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                        </table>

                                        <h4>III. Keterangan Tambahan:</h4>
                                        <hr>

                                        <div class="row clearfix">
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <textarea rows="6" class="form-control no-resize text_uppercase" id="keterangan" placeholder="Berikan keterangan tambahan..."
                                                            name="keterangan" maxlength="255" {{ $type == 'detil' ? 'disabled' : '' }}>{{ $biro->keterangan }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- @foreach ($dataPendukung as $pendukung)
                                            <div class="row clearfix data-pendukung">
                                                <div class="col-xs-1">
                                                    <img src="{{ asset('images/no-image.jpg') }}"
                                                        class="img-responsive thumbnail"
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
                                                    <span id="filename-dokumen-pendukung{{ $pendukung->dokumenid }}">
                                                    </span>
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
                                                            <p class="m-b-8 font-bold col-red">Gunakan dokumen terdahulu
                                                                (<a href="{{ url('wp/pelayanan/download_dokumen_khusus/' . str_replace('HCP://', '', $pendukung->filelampiran)) }}"
                                                                    target="_blank">{{ str_replace('HCP://', '', $pendukung->filelampiran) }}</a>)
                                                            </p>
                                                        </div>
                                                    @else
                                                        <p class="m-b-8 font-bold col-red">Tidak ada dokumen terdahulu</p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach --}}

                                        @foreach ($dataPendukung as $pendukung)
                                            <div class="row clearfix data-pendukung">
                                                <div class="col-xs-3">
                                                    <?php
                                                    $src = asset('images/no-image.jpg');
                                                    $href = '';
                                                    ?>
                                                    {{-- @foreach ($pendukungPelayanan as $pelayanan) --}}
                                                        {{-- @if ($pelayanan->dokumenid == $pendukung->dokumenid) --}}
                                                            @if (strtolower($pendukung->filetype_exist) == 'pdf')
                                                                <?php $src = url('images/pdf.png'); ?>
                                                                @if (str_contains($pendukung->filelampiran_exist, 'HCP://'))
                                                                    <?php $href = url('wp/pelayanan/download_dokumen_khusus_reklame/' . str_replace('HCP://', '', $pendukung->filelampiran_exist).'/'.$pendukung->idmpelayanan_exist); ?>
                                                                @else
                                                                    <?php $href = url('images/WP/' . $biro->niknpwpkuasa . 'depepe/' . $pendukung->filelampiran_exist); ?>
                                                                @endif
                                                            @elseif(strtolower($pendukung->filelampiran_exist) == 'xls' || strtolower($pendukung->filelampiran_exist) == 'xlsx')
                                                                <?php $src = url('images/excel.png'); ?>
                                                                @if (str_contains($pendukung->filelampiran_exist, 'HCP://'))
                                                                    <?php $href = url('wp/pelayanan/download_dokumen_khusus_reklame/' . str_replace('HCP://', '', $pendukung->filelampiran_exist).'/'.$pendukung->idmpelayanan_exist); ?>
                                                                @else
                                                                    <?php $href = url('images/WP/' . $biro->niknpwpkuasa . 'depepe/' . $pendukung->filelampiran_exist); ?>
                                                                @endif
                                                            @else
                                                                @if (str_contains($pendukung->filelampiran_exist, 'HCP://'))

                                                                    <?php $src = $href = url('wp/pelayanan/download_dokumen_khusus_reklame/' . str_replace('HCP://', '', $pendukung->filelampiran_exist).'/'.$pendukung->idmpelayanan_exist); ?>
                                                                @else
                                                                    <?php $src = $href = url('images/WP/' . $biro->niknpwpkuasa . 'depepe/' . $pendukung->filelampiran_exist); ?>
                                                                @endif
                                                            @endif
                                                        {{-- @endif --}}
                                                    {{-- @endforeach --}}
                                                    @if ($type !== 'edit')
                                                        <a href="{{ $href }}" target="_blank" Title="Unduk berkas {{ $pendukung->dokumen }}">
                                                            <img src="{{ $src }}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung{{ $pendukung->dokumenid }}" style="max-width: 80%; max-height: 80px;cursor: pointer;" >
                                                        </a>
                                                    @else
                                                        <img src="{{ $src }}" class="img-responsive thumbnail"
                                                        id="display-image-dokumen-pendukung{{ $pendukung->dokumenid }}"
                                                        style="max-width: 80%; max-height: 80px;cursor: pointer;" onclick="upload_dokumen_pendukung('{{ $pendukung->dokumenid }}');">
                                                        <input type="file" name="imagedokumenpendukung{{ $pendukung->dokumenid }}" id="imagedokumenpendukung{{ $pendukung->dokumenid }}" style="display: none;" accept="image/*;capture=camera" {{ $type == 'detil' ? 'disabled' : '' }}/>
                                                    @endif
                                                </div>
                                                <div class="col-xs-9">
                                                    <p class="m-b-10 font-bold"> {{ $pendukung->dokumen }} </p>
                                                    @if ($type == 'edit')
                                                        <span id="filename-dokumen-pendukung{{ $pendukung->dokumenid }}">
                                                            @if (!str_contains($src, 'images/no-image'))
                                                                <a href="{{ $href }}" target="_blank">{{ $pendukung->dokumen }}</a>
                                                                <i class="fas fa-trash text-danger" style="cursor: pointer;" title="Hapus dokumen {{ $pendukung->dokumen }}" onclick="hapusDokumen('{{ $pendukung->dokumenid  }}')"></i>
                                                            @else
                                                                -
                                                            @endif
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach

                                    </div>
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
                                            BERDASARKAN PERMOHONAN PENDAFTARAN PERUSAHAAN JASA PERIKLANAN YANG SAYA AJUKAN DAN DATA/INFORMASI/
                                            KETERANGAN YANG TELAH SAYA ISI SERTA JELASKAN DALAM FORMULIR REGISTRASI APLIKASI
                                            PAJAK ONLINE (UNTUK SELANJUTNYA DISEBUT SEBAGAI DATA), MAKA DENGAN INI SAYA
                                            MENYATAKAN SEBAGAI BERIKUT: <br>
                                            <ol>
                                                <li>BERSEDIA DITETAPKAN SEBAGAI WAJIB PAJAK DAN WAJIB MEMENUHI KETENTUAN PERATURAN PERUNDANGAN-UNDANGAN PAJAK DAERAH;</li>
                                                <li>BERSEDIA MEMENUHI KETENTUAN PERIZINAN DAN MENYEDIAKAN TENAGA AHLI BERSERTIFIKASI SESUAI KETENTUAN YANG BERLAKU;
                                                </li>
                                                <li>BERSEDIA UNTUK DITERTIBKAN REKLAMENYA OLEH ORGANISASI PERANGKAT DAERAH YANG BERWENANG JIKA TERBUKTI ADA PELANGGARAN KETENTUAN IZIN, TATA RUANG, DAN PELANGGARAN LAINNYA;</li>
                                                <li>HARUS MENGHENTIKAN TAYANGAN REKLAME SETELAH MASA PAJAK BERAKHIR DAN MELAPORKANNYA. APABILA REKLAME TETAP TAYANG DALAM JANGKA WAKTU 30 HARI SETELAH BERAKHIRNYA MASA PAJAK, MAKA SKPD BARU DAPAT DITERBITKAN SECARA JABATAN;</li>
                                                <li>BERSEDIA MEMBERIKAN AKSES (DATA) BERUPA LOG PROOF UNTUK REKLAME LED/VIDEOTRON DAN/ATAU CCTV UNTUK REKLAME BILBOARD;
                                                </li>
                                            </ol>
                                        </p>
                                    </div>
                                    @if ($type == 'edit')
                                        <div class="form-group">
                                            <input type="checkbox" name="agreement" id="agreement"
                                                class="filled-in chk-col-red" required>
                                            <label for="agreement">Saya setuju untuk melanjutkan prosesnya</label>
                                        </div>
                                    @endif
                                </div>
                                <div style="display: flex; justify-content: flex-end;">
                                    <a href="{{ url()->previous() }}" class="btn btn-danger waves-effect m-r-15">
                                        Kembali
                                    </a>
                                    @if ($type == 'edit')
                                        <input class="btn btn-primary waves-effect" type="submit" name="submit" value="Simpan">
                                    @endif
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
        $(window).keydown(function(event) {
            if (event.keyCode == 13) {
                event.preventDefault();
                return false;
            }
        });
        var valid_to_submit = true;
        var skpdlb_valid = false;

        var map, marker;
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
                    console.log($('input[name=kompensasi].is_kompensasi:checked').val());
                //     var hasil = false;
                if (valid_to_submit) {
                    var post_data = new FormData($('#form-perpanjangan')[0]);
                    // post_data.append('form_multiple', $('.form-spopd-nav-list').length);
                    post_data.append('nmkabkotpemasangan', alamat = $("#kabkotpemasangan option:selected")
                        .text());
                    post_data.append('nmkecamatanpemasangan', alamat = $("#kecamatanpemasangan option:selected")
                        .text());
                    post_data.append('nmkelurahanpemasangan', alamat = $("#kelurahanpemasangan option:selected")
                        .text());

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
            if ($("input[name='kodejenisreklame']:checked").val() == "0107") {
                $("#masadetik").show();
                $("#inputmasadetik").prop("required", true);
            }


            $('.is_kompensasi').change(function() {
                console.log($(this).val());
                if ($(this).val() == '1') {
                    $('#kompensasi_true').css("display", "");
                    $('#kompensasi_false').css("display", "none");
                }else{
                    $('#kompensasi_true').css("display", "none");
                    $('#kompensasi_false').css("display", "");
                    $('#no_skpd_lb').val('');
                    skpdlb_valid = false;
                }
            });
            $('#no_skpd_lb').on('blur', function(e) {
                // console.log($('#is_kompensasi').is(":checked"));
                if (e.target.value != '') {
                    check_skpdlb(e.target.value);
                }
            });
            $('#no_skpd_lb').on('keyup', function(e) {
                if ((e.target.value != '') && (e.keyCode == 13)) {
                    check_skpdlb(e.target.value);
                }
            });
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

            // map = L.map('map').setView(["-6.1780197908383965", "106.81855556190779"], 17);
            // L.tileLayer(
            //     'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            //         maxZoom: 23,
            //         attribution: '© OpenStreetMap'
            //     }).addTo(map);
            // marker = L.marker(["-6.1780197908383965", "106.81855556190779"]).addTo(map);
            // marker.bindPopup('<b>Titik Pasang</b>').openPopup();
            // map.on('click', function(e) {
            //     $('#longitude').val(e.latlng.lng);
            //     $('#latitude').val(e.latlng.lat);
            //     marker.setLatLng(e.latlng);
            // });
            // $('#longitude').val(data[0].lon);
            // $('#latitude').val(data[0].lat);




            $('#alamatpemasangan').change(function() {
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
                    },
                    error: function(data) {
                        console.log('get address error');
                    }
                });
            });
            $('#tmtakhir').bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                clearButton: true,
                weekStart: 1,
                time: false,
                // minDate: moment(),
                // maxDate: moment().add(1, 'Y').subtract(1, 'days')
            });
            $('#tmtawal').bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                clearButton: true,
                weekStart: 1,
                time: false,
                // maxDate: moment().add(1, 'months').format("YYYY-MM-DD")
            }).on('change', function(e, date){
                // console.log(date);
                // console.log('here')
                // console.log(moment(date, 'YYYY-MM-DD'));
                // console.log(moment(date, 'YYYY-MM-DD').add(1, 'Y').subtract(1, 'days'));
                $('#tmtakhir').val('');
                $('#tmtakhir').bootstrapMaterialDatePicker('setMinDate', date);
                $('#tmtakhir').bootstrapMaterialDatePicker('setMaxDate', moment(date, 'YYYY-MM-DD').add(5, 'Y').subtract(1, 'days'));

            });
        });

        $(function() {

            $.AdminBSB.select.activate();

        });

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

                $('#pemilik' + pemilik).prop('required', true);
                $('#alamat' + pemilik).prop('required', true);
                $('#rt' + pemilik).prop('required', true);
                $('#rw' + pemilik).prop('required', true);
                $('#kdpos' + pemilik).prop('required', true);
                $('#kelurahan' + pemilik).prop('required', true);
                $('#kecamatan' + pemilik).prop('required', true);
                $('#kabkot' + pemilik).prop('required', true);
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
            console.log('Check Data');
            // console.log($('#wilayah' + pemilik).val());
            $('#nik' + pemilik + '-error').hide();
            $('#npwp' + pemilik + '-error').hide();
            $('#nik' + pemilik + '-load').hide();
            $('#npwp' + pemilik + '-load').hide();
            id = $('#' + type + pemilik).val();
            if (type == 'npwp') {
                $('#' + type + pemilik + '-load').show();
                // if () {
                    $.ajax({
                        url: "{{ url('checkNPWPV2') }}",
                        data: {
                            _token: '{{ csrf_token() }}',
                            id: id,
                            type: type,
                            is_detil:true
                        },
                        type: 'POST',
                        dataType: 'json',
                        success: function(data) {

                            if (data.provinsi == 'DKI JAKARTA') {
                                $('.textdomisili').text('Wilayah Perushaan Jasa Periklanan');
                                $('#domisilibiro').val('DKI');
                                $('#domisiliout').show();
                                $('#upppdtujuan').hide();
                                $('#kodekel' + pemilik).val(data.kd_kelurahan);
                                $('#kodekec' + pemilik).val(data.kd_kecamatan);
                                $('#kodekabkota' + pemilik).val(data.kd_dati);
                            }else{
                                $('#domisilibiro').val('LUARDKI');
                                $('#domisiliout').show();
                                $('#upppdtujuan').show();
                                $('.textdomisili').text('UPPPD Tujuan Permohonan');
                                $('#kodekel' + pemilik).val();
                                $('#kodekec' + pemilik).val();
                                $('#kodekabkota' + pemilik).val();
                            }

                            $('#nama' + pemilik).val(data.nama);
                            $('#alamat' + pemilik).val(data.alamat);
                            $('#rt' + pemilik).val(data.rt);
                            $('#rw' + pemilik).val(data.rw);
                            $('#kdpos' + pemilik).val(data.kdpos);
                            $('#kel' + pemilik).val(data.kelurahan);
                            $('#kec' + pemilik).val(data.kecamatan);
                            $('#kabkota' + pemilik).val(data.kabkot);
                            $('#provinsi' + pemilik).val(data.provinsi);
                            $('#rt'+pemilik).prop('readonly', false);
                            $('#rw'+pemilik).prop('readonly', false);
                            $('#kdpos'+pemilik).prop('readonly', false);

                            $('#email' + pemilik).val(data.email);
                            $('#telp' + pemilik).val(data.telp);

                            $('#' + type + pemilik + '-load').hide();
                            $('.is-auto-filled-biro').prop('readonly', true);
                            $('#domisili-perushaan').hide();

                            if (!data.valid) {
                                $('#' + type + pemilik + '-error').html(data.message);
                                $('#' + type + pemilik + '-error').show();
                                $('.is-auto-filled-biro').prop('readonly', false);
                                $('#domisili-perushaan').show();
                            }
                        },
                        error: function(data) {
                            $('#' + type + pemilik + '-load').hide();
                            console.log(data);
                        }
                    });
                // }

            } else if (type == 'nik') {
                // if ($('#wilayah' + pemilik).val() == 'pribadi') {
                    checkNIK({
                        'type': type,
                        'pemilik': pemilik,
                        'nik': id,
                        'nama': $('#nama' + pemilik).val(),
                        'formid': pemilik.substring(pemilik.length - 1)
                    });
                // }
            }
        }

        function checkWajibPajak() {

            var jeniswp = $("input[name='jeniswp']:checked").val();
            console.log(jeniswp);
            if (jeniswp == 'PRIBADI') {
                $('#dikuasakan').show();
                $('#kdperhitunganpajak').val("N");
                $('#biro-requred').hide();
                $("#nilaikontrak").prop("required", false);
                $("#kuasa").prop("required", true);
                $('#idbiro').prop('required', false);
                $('#idbiro').selectpicker('refresh');
                $('.is-biro').hide();
                readonlyWajibPajak();
                $('.is-data-wajib-pajak').hide();
                $('.is-data-wajib-pajak-alert').show();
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
                $('.is-biro').show();
                $('.is-data-wajib-pajak').show();
                $('.is-data-wajib-pajak-alert').hide();

            }
            checkBiro();
            checkKuasa();
        }

        function checkKuasa() {
            var jeniskuasa = $("input[name='jeniskuasa']:checked").val();
            if (jeniskuasa == 'DIKUASAKAN') {
                $('#diberikankuasa').show();
                // if ($('#id_pelayanan') == '32') {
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
                // }

            } else {
                $('#diberikankuasa').hide();
                if ($('#id_pelayanan') == '32') {
                    $('#nikpemilik').val('{{ $user->nik_npwp_nokehakiman }}');
                    $('#namapemilik').val('{{ $user->nama }}');
                    $('#alamatpemilik').val('{{ $user->alamat }}');
                    $('#rtpemilik').val('{{ $user->rt }}');
                    $('#rwpemilik').val('{{ $user->rw }}');
                    $('#kodepospemilik').val('{{ $user->kdpos }}');
                    $('#kelurahanpemilik').val('{{ $user->kelurahan }}');
                    $('#kecamatanpemilik').val('{{ $user->kecamatan }}');
                    $('#kabkotapemilik').val('{{ $user->kabkot }}');
                    $('#telppemilik').val('{{ $user->telp }}');
                    $('#emailpemilik').val('{{ $user->alamatemail }}');
                    $('#provinsipemilik').val('{{ $user->provinsipemilik }}');
                }
                $('.kuasa').val('');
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
            $("#nilaikontrak").val(null);
        }

        function validasiTanggalPemasangan() {
            var awalpasangbaru = moment($("#awalpasangbaru").val());
            var akhirpasangbaru = moment($("#akhirpasangbaru").val());
            var batasakhirpasang = moment($("#awalpasangbaru").val()).add(1, 'Y').subtract(1, 'days');

            var difdate = akhirpasangbaru.diff(awalpasangbaru, 'days');



            // new Date(batasakhirpasang.setFullYear(awalpasangbaru.getFullYear() + 1));
            // new Date(batasakhirpasang.setDate(awalpasangbaru.getDate() - 1));
            // var difdate = akhirpasangbaru - awalpasangbaru;
            // difdate = Math.ceil(difdate / (1000 * 3600 * 24));
            // if ($('#akhirpasangbaru').val().length > 0 && akhirpasangbaru > awalpasangbaru) {
            if ($('#akhirpasangbaru').val() && (akhirpasangbaru > batasakhirpasang)) {
                swal("Perhatian", "Maksimal Perpanjangan adalah 1 Tahun", "error");
                $('#akhirpasangbaru').val('');
                $('#masapajak').val('');
            } else {
                $('#masapajak').val(difdate + 1);
            }
            // } else {
            //     swal("Perhatian", "Masa Pajak Berakhir terbaru salah!", "error");
            //     $('#akhirpasangbaru').val('');
            //     $('#masapajak').val('');
            // }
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

        function checkJenis(jenisreklame) {
            // 0600
            // console.log('Check jenis');
            // console.log(jenisreklame);
            // console.log($.inArray( jenisreklame, ['0900', '0107', '1000'] ) );
            if ($.inArray(jenisreklame, ['0900', '0107', '1000']) >= 0) {
                console.log('show');
                $("#masadetik").show();
                $("#inputmasadetik").prop("required", true);
            } else {
                console.log('hide');
                $("#masadetik").hide();
                $("#inputmasadetik").prop("required", false);
            }

            if (jenisreklame == '0600') {
                $('.is-policeno').show();
            } else {
                $('.is-policeno').hide();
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
                        console.log();
                        $('#nama' + request.pemilik + '-error').html(
                            'Nama yang anda input tidak sesuai dengan nomor induk kependudukan');
                        $('#nama' + request.pemilik + '-error').show();
                        $('#nama' + request.pemilik).parents('.form-line').addClass('error');
                        $('#nama' + request.pemilik).attr("aria-invalid", true);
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
                        $('#nama' + request.pemilik).parents('.form-line').removeClass('error');
                        $('#nama' + request.pemilik + '-error').html('');
                        $('#nama' + request.pemilik + '-error').hide();
                        $('#' + request.pemilik).attr("aria-invalid", false);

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

        async function get_kecamatan(val, type) {
            var kd_dati2 = val;
            await $.ajax({
                type: "POST",
                data: {
                    kd_dati2: kd_dati2,
                    _token: '{{ csrf_token() }}',
                },
                url: "{{ url('get_kecamatan') }}",
                success: function(data) {
                    //alert("masuk disini");
                    //alert(data);
                    $('#kecamatan'+type).html(data);
                    $('#kecamatan'+type).selectpicker('refresh');
                    //alert(data);
                    get_kelurahan();
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }

        async function get_kelurahan(val, type) {
            var kd_dati2 = $('#kabkota'+type).val();
            var kd_kecamatan = val;
            var kd_kelurahan = $('#kelurahan'+type).val();

            await $.ajax({
                type: "POST",
                data: {
                    kd_dati2: kd_dati2,
                    kd_kecamatan: kd_kecamatan,
                    _token: '{{ csrf_token() }}',
                },
                url: "{{ url('get_kelurahan') }}",
                success: function(data) {
                    $('#kelurahan'+type).html(data);

                    $('#kelurahan'+type).selectpicker('refresh');

                    // get_kelas_jalan();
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
                    $('#alamatpemasangan').selectpicker('refresh');
                    // console.log(data);
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }

        function readonlyWajibPajak() {
            $('#nikwp').prop('required', false);
            $('#nikwp').prop('readonly', true);
            $('#pemilikwp').prop('required', false);
            $('#pemilikwp').prop('readonly', true);
            $('#alamatwp').prop('required', false);
            $('#alamatwp').prop('readonly', true);
            $('#rtwp').prop('required', false);
            $('#rtwp').prop('readonly', true);
            $('#rwwp').prop('required', false);
            $('#rwwp').prop('readonly', true);
            $('#kdposwp').prop('required', false);
            $('#kdposwp').prop('readonly', true);
            $('#kelurahanwp').prop('required', false);
            $('#kelurahanwp').prop('readonly', true);
            $('#kecamatanwp').prop('required', false);
            $('#kecamatanwp').prop('readonly', true);
            $('#kabkotwp').prop('required', false);
            $('#kabkotwp').prop('readonly', true);
            $('#wilayahwp').prop('required', false);
            $('#wilayahwp').prop('disabled', true);
        }

        function getAkhirPasang() {
            console.log($('#awalpasangbaru').val());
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

        function check_domisili(data) {
            console.log('here');
            if (data == 'DKI') {
                $('.textdomisili').text('Wilayah Perushaan Jasa Periklanan');
                $('#domisiliout').hide();
            }else{
                $('#domisiliout').show();
                $('.textdomisili').text('UPPPD Tujuan Permohonan');
            }
        }
    </script>
@endpush
