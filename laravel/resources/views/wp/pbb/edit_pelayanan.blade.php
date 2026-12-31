@extends('layouts.homebsb')
@section('title')
    <div class="row clearfix">
        <div class="col-md-12 m-b-0">
            <h1 class="font-20">Formulir Ubah Permohonan Pelayanan</h1>
        </div>
    </div>
@endsection

@section('content')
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
                    <h4 style="text-align: center;">Nomor Pelayanan : {{ $dataMPelayanan->no_pelayanan }}
                        <span style="text-align: center; font-size: 18px; margin-top: 10px; display: inline-block;"
                            name="no_pelayanan" id="no_pelayanan"></span>
                    </h4>
                    <hr>
                    <form action="{{ url('wp/pbb/update_pelayanan') }}/{{$dataMPelayanan->m_permohonan_id}}" method="post"
                        enctype="multipart/form-data" id="form-pelayanan">
                        @csrf
                        <input type="hidden" name="isEdit" id="isEdit" value="true">
                        <h4>I. Pilih Jenis Pajak :</h4>
                        <div class="row klasifikasi">
                            <div class="col-md-12" style="margin-top: 9px;">
                                <tr>
                                    <td>Jenis Pajak <span class="col-red">*</span></td>
                                    <td>
                                        <div class="input-group">
                                            <select disabled name="jenispajakid" class="form-control show-tick"
                                                onchange="jenis_pajak_change_handler(this);" id="jenispajakid">
                                                @if (count($jenisPajak))
                                                    @foreach ($jenisPajak as $pajak)
                                                        <option value="{{ $pajak->jns_pajak }}"
                                                            {{ $dataMPelayanan->id_jenis_pajak == $pajak->jns_pajak ? 'selected="selected"' : '' }}>
                                                            {{ $pajak->jns_pajak }} - {{ $pajak->nama_pajak }}</option>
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
                                        <div class="input-group">
                                            <select disabled name="pelayananid" class="form-control show-tick"
                                                onchange="jenis_pelayanan_change_handler_new(this);" id="pelayananid">
                                                @if (count($jenis_pelayanan))
                                                    @foreach ($jenis_pelayanan as $layanan)
                                                        <option value="{{ $layanan->id_jns_pelayanan }}"
                                                            {{ $dataMPelayanan->id_jenis_pelayanan == $layanan->id_jns_pelayanan ? 'selected="selected"' : '' }}>
                                                            {{ $layanan->urut }} - {{ $layanan->nama }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                        {{-- <div class="form-group">
                                        <div class="form-line">
                                            <select name="pelayananid" class="form-control show-tick" onchange="jenis_pelayanan_change_handler(this);" id="pelayananid" ></select>
                                        </div>
                                    </div> --}}
                                    </td>
                                </tr>
                            </div>
                        </div>

                        <h4>III. Jenis Sub Pelayanan :</h4>
                        <div class="row klasifikasi">
                            <div class="col-md-12" style="margin-top: 9px;">
                                <tr>
                                    <th width="150">Jenis Sub Pelayanan</th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input readonly type="text" class="form-control"
                                                    name="jenissubpelayananid" id="jenissubpelayananid"
                                                    placeholder="SUB PELAYANANAN" value="{{ $nama_sub_pelayanan }}">
                                            </div>
                                        </div>
                                    </td>
                                    <div style="display: none">
                                        <input  readonly type="text" class="form-control"
                                        name="kodesubpelayanan" id="kodesubpelayanan"
                                        placeholder="kodesubpelayanan" value="{{ $kode_sub_pelayanan }}">
                                    </div>
                                </tr>
                            </div>
                            @if($dataMPelayanan->id_jenis_pelayanan == '14002')
                                <div id="ttlpemecahan" class="col-md-5" style="margin-top: 9px;">
                                    <tr>
                                        <td>Total Pemecahan <span class="col-red">*</span></td>
                                        <td>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input readonly type="number" style="text-transform:uppercase" class="form-control"
                                                           name="totalpemecahan" id="totalpemecahan" placeholder="Total Pemecahan" value={{$dataMPelayanan->total_pemecahan}}>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </div>
                            @endif

                        </div>


                        <h4>IV. Identitas Pemohon :</h4>
                        <div class="row klasifikasi">
                            <div class="col-md-12" style="margin-top: 9px;">
                                <tr>
                                    <td>Kriteria WAJIB PAJAK</td>
                                    <td>
                                        <div class="input-group">
                                            <select class="form-control show-tick" id="kriteria_wp" name="kriteria_wp"
                                                onchange="togglePemohon()">
                                                <option disabled>-- Perorangan/Badan --</option>
                                                <option value="0"
                                                    {{ $dataMPelayanan->jenis_pemohon == 0 ? 'selected="selected"' : '' }}>
                                                    Orang Pribadi</option>
                                                <option value="2"
                                                    {{ $dataMPelayanan->jenis_pemohon == 2 ? 'selected="selected"' : '' }}>
                                                    Orang Pribadi (Warga Negara Asing)</option>
                                                <option value="1"
                                                    {{ $dataMPelayanan->jenis_pemohon == 1 ? 'selected="selected"' : '' }}>
                                                    Badan</option>
                                            </select>
                                        </div>
                                        <div id="divnikpemohon" class="input-group">
                                            <label class="form-label">Nomor Induk Kependudukan (NIK)<span
                                                    class="col-red">*</span></label>
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control"
                                                    id="nikpemohon" name="nikpemohon"
                                                    value="{{ $dataMPelayanan->nik_npwp_pemohon }}"
                                                    onKeyPress="return isNumberKey(event);" placeholder="NIK Pemohon" onchange="ceknikwp('cek_nik_wp')">
                                                    <input type="text" style="text-transform:uppercase; display:none;" class="form-control"
                                                    id="statusnik" name="statusnik" readonly value="1">
                                            </div>
                                        </div>
                                        <div id="divnpwppemohon" style="display:none">
                                            <label class="form-label">Nomor Pokok WAJIB PAJAK (NPWP)<span
                                                    class="col-red">*</span></label>
                                            <div class="input-group">
                                                <div class="form-line">
                                                    <input type="text" style="text-transform:uppercase"
                                                        class="form-control" id="npwppemohon" name="npwppemohon"
                                                        value="{{ $dataMPelayanan->nik_npwp_pemohon }}"
                                                        onKeyPress="return isNumberKey(event);" placeholder="NPWP Pemohon">
                                                </div>
                                            </div>
                                        </div>
                                        <div id="divniorapemohonasing" style="display:none">
                                            <label class="form-label">NIORA <span
                                                    class="col-red">*</span></label>
                                            <div class="input-group">
                                                <div class="form-line">
                                                    <input type="text" style="text-transform:uppercase" class="form-control"
                                                        id="niorapemohon" name="niorapemohon" value="{{ $dataMPelayanan->nik_npwp_pemohon }}" placeholder="NIORA Pemohon">
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <div id="namapemohon">
                                    <tr>
                                        <th width="150">Nama Pemohon<span class="col-red">*</span></th>
                                        <td>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" style="text-transform:uppercase" class="form-control"
                                                        name="nama" id="nama" placeholder="Nama Pemohon"
                                                        value="{{ $dataMPelayanan->nama_pemohon }}" maxlength="100" onchange="ceknikwp('cek_nik_wp')" required>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </div>
                                <div id="namaasing" style="display:none">
                                    <tr>
                                        <th width="150">Nama Pemohon Asing <span class="col-red">*</span></th>
                                        <td>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" style="text-transform:uppercase" class="form-control"
                                                        name="nama_pemohon_asing" id="nama_pemohon_asing" placeholder="Nama Pemohon Asing"
                                                        value="{{ $dataMPelayanan->nama_pemohon }}" maxlength="100" required>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </div>
                                @if($dataMPelayanan->id_jenis_pelayanan == '14015')
                                <div id="pembebasan">
                                    <tr>
                                        <td>Status Wajib Pajak <span id="status_menu"></span><span class="col-red">*</span></td>
                                        <td>
                                            <div class="input-group">
                                                <select class="form-control show-tick" id="status_wp" name="status_wp" onchange="cek_status()">
                                                    @if($dataMPelayanan->status_wp == '1')
                                                        <option selected value="1">Hidup</option>
                                                        <option value="0">Wafat</option>
                                                    @else
                                                        <option value="1">Hidup</option>
                                                        <option selected value="0">Wafat</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </td>
                                    </tr>
                                    @if($dataMPelayanan->status_wp == '0')
                                    <div id="hubungan_wp">
                                        Hubungan Dengan WP <span></span><span class="col-red">*</span></td>
                                        <div class="input-group">
                                            <select class="form-control show-tick" id="hubungan_wp" name="hubungan_wp">
                                                <option value="1" {{$dataMPelayanan->id_hubungan_wp == '1' ? 'selected' : ''}}>Suami</option>
                                                <option value="2" {{$dataMPelayanan->id_hubungan_wp == '2' ? 'selected' : ''}}>Istri</option>
                                                <option value="3" {{$dataMPelayanan->id_hubungan_wp == '3' ? 'selected' : ''}}>Anak</option>
                                                <option value="4" {{$dataMPelayanan->id_hubungan_wp == '4' ? 'selected' : ''}}>Cucu</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                        @endif
                                    <tr>
                                        <td>Nomor SK Wajib Pajak <span class="col-red">*</span>&nbsp;<button type="button" class="btn btn-primary" data-toggle="tooltip" style="padding: 1px 6px" data-placement="right"
                                            title="SK Dosen & Tenaga Kependidikan, SK Guru & Tenaga Kependidikan, SK Mantan Gubernur dan Wakil, SK Veteran, SK Pahlawan Nasional,SK Pensiunan PNS, SK Perintis Kemerdekaan, SK Purnawirawan TNI/POLRI, SK Tanda Kehormatan, SK Mantan Presiden dan Wakil">
                                            ?
                                        </button></td>
                                        <td>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" style="text-transform:uppercase" class="form-control"
                                                        name="no_sk" id="no_sk" placeholder="Nomor SK WAJIB PAJAK" value="{{ $dataMPelayanan->no_sk_wp }}" maxlength="100" required>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th with="150">Nama yang tertera pada SK (tanpa gelar)<span class="col-red">*</span>&nbsp;<button type="button" class="btn btn-primary" data-toggle="tooltip" style="padding: 1px 6px" data-placement="right"
                                            title="SK Dosen & Tenaga Kependidikan, SK Guru & Tenaga Kependidikan, SK Mantan Gubernur dan Wakil, SK Veteran, SK Pahlawan Nasional,SK Pensiunan PNS, SK Perintis Kemerdekaan, SK Purnawirawan TNI/POLRI, SK Tanda Kehormatan, SK Mantan Presiden dan Wakil">
                                            ?
                                        </button></th>
                                        <td>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" style="text-transform:uppercase" class="form-control"
                                                        name="nama_sk" id="nama_sk" placeholder="Nama yang tertera pada SK" value="{{ $dataMPelayanan->nama_sk_wp }}" maxlength="100"
                                                        required>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </div>
                                @endif
                                <tr>
                                    <th width="150">Alamat Pemohon <span class="col-red">*</span></th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control"
                                                    name="alamat" id="alamat"
                                                    value="{{ $dataMPelayanan->alamat_pemohon }}" maxlength="200"
                                                    placeholder="ALAMAT WAJIB PAJAK" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                RT <span class="col-red">*</span>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" style="text-transform:uppercase"
                                                            class="form-control" name="rt" id="rt"
                                                            onKeyPress="return isNumberKey(event);" maxlength="3"
                                                            value="{{ $dataMPelayanan->rt_pemohon }}"
                                                            placeholder="RT WAJIB PAJAK" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                RW <span class="col-red">*</span>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" style="text-transform:uppercase"
                                                            class="form-control" name="rw" id="rw"
                                                            onKeyPress="return isNumberKey(event);" maxlength="3"
                                                            value="{{ $dataMPelayanan->rw_pemohon }}"
                                                            placeholder="RW WAJIB PAJAK" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Provinsi <span class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control"
                                                    name="propinsi_wp" id="propinsi_wp"
                                                    value="{{ $dataMPelayanan->prop_pemohon }}" maxlength="50"
                                                    placeholder="Provinsi WAJIB PAJAK" required>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kota/Kab. Adm <span class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control"
                                                    name="kabkot_wp" id="kabkot_wp"
                                                    value="{{ $dataMPelayanan->dati2_pemohon }}" maxlength="50"
                                                    placeholder="Kota/Kabupaten WAJIB PAJAK" required>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kecamatan <span class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control"
                                                    name="kecamatan_wp" id="kecamatan_wp"
                                                    value="{{ $dataMPelayanan->kec_pemohon }}" maxlength="50"
                                                    placeholder="Kecamatan WAJIB PAJAK" required>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kelurahan <span class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control"
                                                    name="kelurahan_wp" id="kelurahan_wp" maxlength="50"
                                                    value="{{ $dataMPelayanan->kel_pemohon }}"
                                                    placeholder="Kelurahan WAJIB PAJAK" required>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </div>
                        </div>

                        <h4>V. Data Objek Pajak :</h4>
                        <div class="row klasifikasi">
                            <div class="col-md-12" style="margin-top: 9px;">
                                <tr>
                                    <th width="150">NPWPD (Nomor Pokok Wajib Pajak Daerah)</th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="npwpd" id="npwpd" maxlength="50" value="{{ $dataMPelayanan->npwpd_pemohon }}" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="150">
                                        NOP PBB

                                        <img src="{{ asset('images/loads.gif') }}" style="display: none"
                                            id="loader-nopd">
                                    </th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="nopd" id="nopd" maxlength="50" value="{{ $dataMPelayanan->nopd_pemohon }}" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="150">Tahun Pajak</th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="tahun_pajak" id="tahun_pajak" maxlength="4" value="{{ $dataMPelayanan->tahun_pajak }}" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="150">Nomor Ketetapan Sebelumnya</th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="no_ketetapan"
                                                    id="no_ketetapan" maxlength="50"
                                                    value="{{ $dataMPelayanan->no_ketetapan_pemohon }}"
                                                    placeholder="NOMOR KETETAPAN/NOMOR SKPD">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="150">Nama Objek Pajak</th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control"
                                                    name="nama_objek" id="nama_objek" maxlength="50"
                                                    value="{{ $dataMPelayanan->nama_op }}"
                                                    placeholder="Nama Objek Pajak">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="150">Alamat Objek Pajak <span class="col-red">*</span></th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control"
                                                    name="alamat_objek" id="alamat_objek" value="{{ $alamatop }}"
                                                    maxlength="200" placeholder="Alamat Objek Pajak" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                RT Objek <span class="col-red">*</span>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" style="text-transform:uppercase"
                                                            class="form-control" name="rt_objek" id="rt_objek"
                                                            onKeyPress="return isNumberKey(event);" maxlength="3"
                                                            value="{{ $dataMPelayanan->rt_op }}"
                                                            placeholder="RT Objek Pajak" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                RW Objek <span class="col-red">*</span>
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <input type="text" style="text-transform:uppercase"
                                                            class="form-control" name="rw_objek" id="rw_objek"
                                                            onKeyPress="return isNumberKey(event);" maxlength="3"
                                                            value="{{ $dataMPelayanan->rw_op }}"
                                                            placeholder="RW Objek Pajak" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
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
                                        <!-- <div class="input-group">
                                            <input type="text" style="text-transform:uppercase" class="form-control" value="{{kota($kd_dati2)}}" readonly>
                                        </div> -->
                                        <div class="input-group">
                                            <select class="form-control show-tick" id="kabkot" name="kabkot" onchange="get_kecamatan();" required readonly>
                                                <option value="{{ $kd_dati2 }}">{{ $dataMPelayanan->dati2_objek }} </option>
                                            </select>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kecamatan <span class="col-red">*</span></td>
                                    <td>
                                        <!-- <div class="input-group">
                                            <input type="text" style="text-transform:uppercase" class="form-control" value="{{kecamatan($kd_dati2, $kd_kecamatan)}}" readonly>
                                        </div> -->
                                        <div class="input-group">
                                            <select class="form-control show-tick" id="kecamatan" name="kecamatan" onchange="get_kelurahan();" required readonly>
                                                <option value="{{ $kd_kecamatan }}">{{ $dataMPelayanan->kec_objek }} </option>
                                            </select>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                <td>Kelurahan <span class="col-red">*</span></td>
                                    <td>
                                        <!-- <div class="input-group">
                                            <input type="text" style="text-transform:uppercase" class="form-control" value="{{kelurahan($kd_dati2, $kd_kecamatan, $kd_kelurahan)}}" readonly>
                                        </div> -->
                                        <div class="input-group">
                                            <select class="form-control show-tick" id="kelurahan" name="kelurahan" required readonly>
                                                <option value="{{ $kd_kelurahan }}">{{ $dataMPelayanan->kel_objek }}</option>
                                            </select>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                <td>Nomor urut permohonan NOPD: <span class="col-red">*</span></td>
                                    <td>
                                        <!-- <div class="input-group">
                                            <input type="text" style="text-transform:uppercase" class="form-control" value="{{kelurahan($kd_dati2, $kd_kecamatan, $kd_kelurahan)}}" readonly>
                                        </div> -->
                                        <div class="input-group">
                                            <select class="form-control show-tick" id="objek_ke" name="objek_ke">
                                                @if($dataMPelayanan->id_jenis_pelayanan != '14007')
                                                    <option disabled selected value="0">Bukan Pengurangan</option>
                                                @else
                                                    @if($dataMPelayanan->objek_ke == 1)
                                                        <option selected value="1">Pertama</option>
                                                        <option value="2">Kedua</option>
                                                        <option value="3">Ketiga</option>
                                                    @elseif($dataMPelayanan->objek_ke == 2)
                                                        <option value="1">Pertama</option>
                                                        <option selected value="2">Kedua</option>
                                                        <option value="3">Ketiga</option>
                                                    @elseif($dataMPelayanan->objek_ke == 3)
                                                        <option value="1">Pertama</option>
                                                        <option value="2">Kedua</option>
                                                        <option selected value="3">Ketiga</option>
                                                    @else
                                                        <option value="0">Bukan Pengurangan</option>
                                                        <option value="1">1 (Pertama)</option>
                                                        <option value="2">2 (Kedua)</option>
                                                        <option value="3">3 (Ketiga)</option>
                                                    @endif
                                                @endif
                                            </select>
                                        </div>

                                    </td>
                                </tr>




                            </div>
                        </div>


                        <h4>VI Data Pendukung</h4>
                        <hr>

                        @if ($jenis_dokumen != 1 || $jenis_dokumen == null)
                            <div class="col-black">
                                <h6>
                                    <p style="color: red">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Lampiran Data Pendukung
                                        Dikirim Melalui Kurir / Pos</p>
                                </h6><br>
                            </div>
                        @else


                            <div class="col-red">

                                Format Formulir dapat diunduh pada <a target="_blank"
                                    href="https://bapenda.jakarta.go.id/document/category/download-formulir-pajak-daerah">
                                    Web Bapenda </a><br>
                                Dokumen harus dalam bentuk PDF, JPG, JPEG atau PNG dengan ukuran maksimal 3 MB
                            </div>

                            <br><br>

                            @foreach ($dataPendukung as $pendukung)

                                <div class="row clearfix data-pendukung">
                                    <div class="col-xs-1" align="center">
                                        <?php
                                        $src = asset('images/no-image.jpg');
                                        $href = '';
                                        ?>
                                        @if ($pendukung->dokumen != null)
                                            @if($pendukung->id_jenis_pelayanan == 14)
                                                <?php $href = url('wp/pelayanan/download_dokumen/' . str_replace('HCP://', '', $pendukung->lampiran_dokumen)); ?>
                                            @elseif ($pendukung->filetype == 'pdf')
                                                <?php $src = url('images/pdf.png'); ?>
                                                @if (str_contains($pendukung->lampiran_dokumen, 'HCP://'))
                                                    <?php $href = url('wp/pelayanan/download_dokumen/' . str_replace('HCP://', '', $pendukung->lampiran_dokumen)); ?>
                                                @else
                                                    <!-- <?php $href = url('imagespelayanan/WP/' . auth()->user()->nik_npwp_nokehakiman . 'depepe/' . substr($pendukung->path_file, strripos($pendukung->path_file, '/') + 1) . '/' . $pendukung->lampiran_dokumen); ?> -->
                                                    <?php $href = url('wp/pelayanan/download_dokumen/' . str_replace('HCP://', '', $pendukung->lampiran_dokumen)); ?>
                                                @endif
                                            @elseif($pendukung->filetype == 'xls' || $pendukung->filetype == 'xlsx')
                                                <?php $src = url('images/excel.png'); ?>
                                                @if (str_contains($pendukung->lampiran_dokumen, 'HCP://'))
                                                    <?php $href = url('wp/pelayanan/download_dokumen/' . str_replace('HCP://', '', $pendukung->lampiran_dokumen)); ?>
                                                @else
                                                    <?php $href = url('imagespelayanan/WP/' . auth()->user()->nik_npwp_nokehakiman . 'depepe/' . substr($pendukung->path_file, strripos($pendukung->path_file, '/') + 1) . '/' . $pendukung->lampiran_dokumen); ?>
                                                @endif
                                            @else
                                                @if (str_contains($pendukung->lampiran_dokumen, 'HCP://'))
                                                    <?php $src = $href = url('wp/pelayanan/download_dokumen/' . str_replace('HCP://', '', $pendukung->lampiran_dokumen)); ?>
                                                    <?php $href = url('wp/pelayanan/download_dokumen/' . str_replace('HCP://', '', $pendukung->lampiran_dokumen)); ?>
                                                @else
                                                    <?php $src = $href = url('imagespelayanan/WP/' . auth()->user()->nik_npwp_nokehakiman . 'depepe/' . substr($pendukung->path_file, strripos($pendukung->path_file, '/') + 1) . '/' . $pendukung->lampiran_dokumen); ?>
                                                @endif
                                            @endif


                                        @endif
                                        <div>

                                            <img src="{{ $src }}" class="img-responsive thumbnail"
                                                id="display-image-dokumen-pendukung{{ $pendukung->dokumenid }}"
                                                style="max-width: 40%; max-height: 40px; cursor: pointer;"
                                                onclick="upload_dokumen_pendukung('{{ $pendukung->dokumenid }}');">
                                            @if ($pendukung->mandatory == 1 && $pendukung->dokumen == null)
                                                <input required type="file"
                                                    name="imagedokumenpendukung{{ $pendukung->dokumenid }}"
                                                    id="imagedokumenpendukung{{ $pendukung->dokumenid }}"
                                                    style="display: none;" accept="image/*;capture=camera" />
                                            @else
                                                <input type="file"
                                                    name="imagedokumenpendukung{{ $pendukung->dokumenid }}"
                                                    id="imagedokumenpendukung{{ $pendukung->dokumenid }}"
                                                    style="display: none;" accept="image/*;capture=camera" />
                                            @endif

                                        </div>
                                    </div>
                                    <div class="col-xs-11">
                                        @if ($pendukung->mandatory == 1)
                                            <p class="m-b-10 font-bold"> {{ $pendukung->dokumen }} <span
                                                    class="col-red">*</span> </p>
                                        @else
                                            <p class="m-b-10 font-bold"> {{ $pendukung->dokumen }} </p>
                                        @endif
                                        @if ($pendukung->lampiran_dokumen != 'NULL')
                                            <span id="prev-filename-dokumen-pendukung{{ $pendukung->dokumenid }}"><a
                                                    href="{{ $href }}"
                                                    target="_blank">{{ str_replace('HCP://', '', $pendukung->lampiran_dokumen) }}</a></span>
                                        @else
                                            <span id="prev-filename-dokumen-pendukung{{ $pendukung->dokumenid }}">Tidak ada
                                                file
                                                yang di upload</span>
                                        @endif
                                        <span id="filename-dokumen-pendukung{{ $pendukung->dokumenid }}" span>
                                    </div>
                                </div>
                            @endforeach
                        @endif



                        <div class="row">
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
                                        <li>BAHWA SAYA ADALAH ORANG YANG BERHAK DAN BERWENANG DALAM MEMBERIKAN DATA;</li>
                                        <li>BAHWA DATA ADALAH BENAR DAN SAH DAN DAPAT DIPERTANGGUNGJAWABKAN KEBENARAN DAN
                                            KESAHIANNYA;</li>
                                        <li>BAHWA TANAH YANG DIMOHONKAN TIDAK ADA PERMASALAHAN DAN TIDAK DALAM SENGKETA
                                            KEPEMILIKAN DENGAN PIHAK MANAPUN, BAIK SENGKETA TERHADAP SUBYEK PEMEGANG HAK,
                                            MAUPUN OBYEK HAK, TANDA-TANDA BATAS ATAU TANAMAN/BANGUNAN YANG ADA DIATAS TANAH
                                            TERSEBUT;</li>
                                        <li>BAHWA AKAN MENGIKUTI SEMUA KETENTUAN YANG ADA PADA PELAYANAN YANG DIBERIKAN;
                                        </li>
                                        <li>BAHWA DATA TIDAK MELANGGAR PERATURAN PERUNDANG-UNDANGAN YANG BERLAKU;</li>
                                        <li>BAHWA DATA TELAH DIISI DENGAN CARA DAN PROSEDUR YANG BENAR DAN TIDAK TERJADI
                                            KESALAHAN APAPUN TERMASUK TETAPI TIDAK TERBATAS ATAS KESALAHAN PENULISAN, DALAM
                                            BENTUK DAN CARA APAPUN;</li>
                                        <li>BAHWA SAYA MENYADARI BAHWA APAPUN YANG DIKELUARKAN OLEH INSTANSI YANG DIMOHON
                                            BERDASARKAN PERMOHONAN DENGAN DATA INI (TERMASUK TETAPI TIDAK TERBATAS KEPADA
                                            INFORMASI, KETERANGAN, PENJELASAN, SURAT, SURAT KETERANGAN, SURAT KEPUTUSAN,
                                            SURAT PERSETUJUAN), TIDAK MEMBERIKAN HAK, KEWENANGAN, REKOMENDASI, PERSETUJUAN
                                            APAPUN KECUALI APA YANG BENAR-BENAR DISEBUTKAN DALAM SURAT KETERANGAN, SURAT
                                            KEPUTUSAN, SURAT PERSETUJUAN DAN/ATAU DALAM BENTUK APAPUN YANG DIBERIKAN OLEH
                                            INSTANSI DAN DAPAT DIBUKTIKAN DENGAN CARA-CARA YANG DIAKUI OLEH ATURAN
                                            PERUNDANG-UNDANGAN YANG BERLAKU SEBAGAI HASIL/AKIBAT DARI PERMOHONAN BERDASARKAN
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
                                            DIBEBANKAN KEPADA SETIAP APARATUR NEGARA DAN/ATAU STAF/PEKERJA DIMANA INSTANSI
                                            KEPADA SIAPA PERMOHONAN INI SAYA TUJUKAN, SEBAGAI AKIBAT TIDAK TERBUKTINYA ANGKA
                                            [1] SAMPAI DENGAN [6] DARI PERNYATAAN SAYA TERSEBUT DI ATAS BERDASARKAN
                                            HUKUM/KEPUTUSAN PERADILAN/PERATURAN PERUNDANG-UNDANGAN YANG TERJADI SEBAGAI
                                            AKIBATNYA;</li>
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
                        <div class="col-red">
                            <p>Catatan:</p>
                            <ul style="list-style: none;">
                                <li>1. * Wajib diisi</li>
                                <li>2. Surat Pernyataan dilengkapi dengan materai</li>
                            </ul>
                        </div>
                        <hr>
                        <a href="{{ url('/wp/pbb/index') }}" class="btn btn-lg bg-red waves-effect">Kembali</a>
                        <input id="submit" type="submit" class="btn btn-lg bg-blue waves-effect pull-right" value="Simpan">
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal tagihan -->
    <div class="modal fade" id="modaltagihan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header" style="background:#ff6666">
                <h4 class="font-weight-bold text-center" style="color:#fff">Anda Memiliki Tunggakan Pajak</h4>
                <h4 class="font-weight-bold text-center"style="color:#fff">Silahkan Hubungi UPPPD Terkait</h4>
            </div>
            <div class="modal-body">



              <div>

                <table class="table table-bordered" style="background-color: #fff;
                border: 1px solid #dee2e6;">
        <thead>
          <tr>
            <th scope="col">Jenis Pajak</th>
            <th scope="col">NOPD/NOPOL</th>
            <th scope="col">Jumlah Tunggakan</th>
          </tr>
        </thead>
        <tbody>
        </tbody>
      </table>

              </div>


            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary btn-lg" data-dismiss="modal">Close</button>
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

    <!-- Alert Hack -->
    <div class="modal fade" id="modal-alert" role="dialog">
        <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <img src="{{ asset('images/warning.png') }}"><br>
                    <h3>Perhatian!</h3>
                    <p>"Kolom bertanda (<span class="col-red">*</span>) harus diisi!"</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-red col-white btn-link waves-effect"
                        data-dismiss="modal">OK</button>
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
    <!-- Select Plugin Js -->
    <script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
    <!-- Validation Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-validation/jquery.validate.js"></script>
    <script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
    <!-- Moment Plugin JS -->
    <script src="{{ asset('template/adminbsb') }}/plugins/momentjs/moment.js"></script>
    <!-- DateTime Picker -->
    <script
        src="{{ asset('template/adminbsb') }}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js">
    </script>
    <!-- Validation Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-validation/jquery.validate.js"></script>
    <script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
    <script>
        $('#modaltagihan').on('hidden.bs.modal', function () {
            $('body').css('overflow', 'auto');
        });
        const kompensasiPergub60 = "1401001";
        let filterCheckKompensasi = ["1401001", "1401002"];
        const salinanEsppt = "1400500";
        let validKompensasiPergub60 = undefined;
        let validSalinanEsppt = undefined;
        let currentIdJenisPelayananDetail = '{{ $jenis_sub_pelayanan->id_jns_pelayanan_det }}';
        let statusKompensasiPergub60 = '';

        async function checkKompensasiPergub60(evt) {
            let nopd = evt.value;
            validKompensasiPergub60 = false
            console.log(subPelSelected);

            set_kota(nopd);
            set_kecamatan(nopd);
            set_kelurahan(nopd);

            await $.ajax({
                type: 'GET',
                dataType: 'json',
                url: `{{ url('wp/pelayanan/check_pergub60') }}/` + nopd,
                data: {
                    'tahun': $('#tahun_pajak').val(),
                    'idsubpelayanan': subPelSelected,
                    'idpelayanan': idPelayanan
                },
                success: function(data) {
                    $('#loader-nopd').hide()
                    statusKompensasiPergub60 = data.message;

                    if (data.valid) {
                        // statusKompensasiPergub60 = `Anda berhak mendapatkan kompensasi PBB Pergub 60`;
                        validKompensasiPergub60 = true
                        swal("Berhasil", statusKompensasiPergub60, "success");

                    }
                },
                error: function(err) {
                    $('#loader-nopd').hide();
                    swal("Oops", `Gagal mengecek NOPD: ${err.responseJSON.message}`, 'error');
                }
            });
            await saveResponseKompensasiPergub60(statusKompensasiPergub60, nopd, subPelSelected)

        }
        function cek_status(){
            var status_wp_cek = $('#status_wp').val();
            if(status_wp_cek == '0'){
                $('#hubungan_wp').show();
                $('#hubungan_wp').prop('required',true);
            } else {
                $('#hubungan_wp').hide();
                $('#hubungan_wp').prop('required',false);
            }

        }

        async function checkKompensasiPergub60(evt) {
            // let nopd = $('#nopd').val();
            let nopd = evt.value;
            // if (nopd.length < 18 || currentIdJenisPelayananDetail != kompensasiPergub60) return false
            validKompensasiPergub60 = false

            set_kota(nopd);
            set_kecamatan(nopd);
            set_kelurahan(nopd);

            $('#loader-nopd').show()

            $('#kabkot option:not(:selected)').attr('disabled', false);
            $('#kabkot').selectpicker('refresh')
            $('#kecamatan option:not(:selected)').attr('disabled', false);
            $('#kecamatan').selectpicker('refresh')
            let subPelSelected = $('#jenissubpelayananid').val().split("|").pop();
            let idPelayanan = $('#pelayananid').val().split("|").pop();
            console.log(currentIdJenisPelayananDetail);
            // await $.ajax({
            //     type: 'GET',
            //     dataType: 'json',
            //     url: `{{ url('wp/pelayanan/check_pergub60') }}/` + nopd + '?isEdit=true',
            //     success: function(data) {
            //         $('#loader-nopd').hide()
            //         if (data.valid) {
            //             statusKompensasiPergub60 = `Anda berhak mendapatkan kompensasi PBB Pergub 60`;
            //             swal("Berhasil", `Anda berhak mendapatkan kompensasi PBB Pergub 60`, "success");
            //             validKompensasiPergub60 = true
            //         } else {
            //             statusKompensasiPergub60 = data.message;
            //             swal("Oops", data.message, 'error');
            //         }
            //     },
            //     error: function(err) {
            //         $('#loader-nopd').hide()
            //         swal("Oops", `Gagal mengecek NOPD: ${err.responseJSON.message}`, 'error');
            //     }
            // });
            await $.ajax({
                type: 'GET',
                dataType: 'json',
                url: `{{ url('wp/pelayanan/check_pergub60') }}/` + nopd + '?isEdit=true',
                data: {
                    'tahun': $('#tahun_pajak').val(),
                    'idsubpelayanan': currentIdJenisPelayananDetail,
                    'idpelayanan': idPelayanan
                },
                success: function(data) {
                    $('#loader-nopd').hide()
                    statusKompensasiPergub60 = data.message;
                    if (data.valid) {
                        // statusKompensasiPergub60 = `Anda berhak mendapatkan kompensasi PBB Pergub 60`;

                        swal("Berhasil", statusKompensasiPergub60, "success");
                        validKompensasiPergub60 = true
                    // } else {
                    //     swal("Oops", statusKompensasiPergub60, 'error');
                    }
                },
                error: function(err) {
                    $('#loader-nopd').hide();
                    swal("Oops", `Gagal mengecek NOPD: ${err.responseJSON.message}`, 'error');
                }
            });
            await saveResponseKompensasiPergub60(statusKompensasiPergub60, currentIdJenisPelayananDetail)

            let kabkot = nopd.substring(2, 4);
            let kecamatan = nopd.substring(4, 7);

            await $('#kabkot').val(kabkot)
            await $('#kabkot option:not(:selected)').attr('disabled', true);
            await $('#kabkot').selectpicker('refresh')
            // await get_kecamatan();
            await $('#kecamatan').val(kecamatan.toString())
            await $('#kecamatan').selectpicker('refresh')
            await $('#kecamatan option:not(:selected)').attr('disabled', true);
            await $('#kecamatan').selectpicker('refresh')
            // await get_kelurahan();
        }

        async function saveResponseKompensasiPergub60(status, currentIdJenisPelayananDetail) {
            let nopd = $('#nopd').val();
            $.ajax({
                type: 'POST',
                url: `{{ url('wp/pelayanan/save_rejected_nopd') }}/`,
                data: {
                    nopd,
                    currentIdJenisPelayananDetail,
                    status,
                    "_token": '{{ csrf_token() }}',
                },
                success: function(data) {

                },
                error: function(err) {
                    $('#loader-nopd').hide()
                    swal("Oops", `Gagal menyimpan response: ${err.responseJSON.message}`, 'error');
                }
            });
        }

        let statusSalinanEsppt = '';
        async function checkSalinanEsppt(evt) {
            let nopd = $('#nopd').val();
            let tahunpajak = $('#tahun_pajak').val();

            if($('#nopd').val() == ''){
                swal("Gagal", `NOP harus diisi`, 'error');
                return false;
            }

            if($('#tahun_pajak').val() == ''){
                swal("Gagal", `Tahun pajak harus diisi`, 'error');
                return false;
            }

            if (nopd.length < 18 || currentIdJenisPelayananDetail != salinanEsppt) return false
            validSalinanEsppt = false
            $('#loader-nopd').show()

            $('#kabkot option:not(:selected)').attr('disabled', false);
            $('#kabkot').selectpicker('refresh')
            $('#kecamatan option:not(:selected)').attr('disabled', false);
            $('#kecamatan').selectpicker('refresh')

            await $.ajax({
                type: 'GET',
                dataType: 'json',
                url: `{{ url('wp/pelayanan/check_salinan_esppt') }}/` + nopd + `/` + tahunpajak,
                success: function(data) {
                    $('#loader-nopd').hide()
                    if (data.valid) {
                        statusSalinanEsppt = `NOP yang Anda input valid`;
                        swal("Berhasil", `NOP yang Anda input valid`, "success");
                        validSalinanEsppt = true
                    } else {
                        statusSalinanEsppt = data.message;
                        swal("Oops", data.message, 'error');
                    }
                },
                error: function(err) {
                    $('#loader-nopd').hide()
                    swal("Oops", `NOP yang Anda input invalid: ${err.responseJSON.message}`, 'error');
                }
            });

            let kabkot = nopd.substring(2, 4);
            let kecamatan = nopd.substring(4, 7);

            await $('#kabkot').val(kabkot)
            await $('#kabkot option:not(:selected)').attr('disabled', true);
            await $('#kabkot').selectpicker('refresh')
            // await get_kecamatan();
            await $('#kecamatan').val(kecamatan.toString())
            await $('#kecamatan').selectpicker('refresh')
            await $('#kecamatan option:not(:selected)').attr('disabled', true);
            await $('#kecamatan').selectpicker('refresh')
            // await get_kelurahan();
        }


        $(document).ready(function() {
            togglePemohon()

            if (filterCheckKompensasi.includes(currentIdJenisPelayananDetail)) {
                $("#nopd").addClass('only-number').prop('type', 'text').attr('maxlength', 18).prop('autocomplete',
                    "off").attr('minlength', 18).attr('onKeyup',
                    'if (this.value.length >= 18) checkKompensasiPergub60(this);');
                $('#tahun_pajak').attr('disabled', true);
                validKompensasiPergub60 = false
                // checkKompensasiPergub60()
            } else if (currentIdJenisPelayananDetail == salinanEsppt) {
                $("#nopd").prop('type', 'number').attr('maxlength', 18).attr('minlength', 18)
                    .attr('onKeyup', 'checkSalinanEsppt(this)');
                $("#tahun_pajak")
                    .prop('type', 'number').attr('maxlength', 4).attr('minlength', 4)
                    .attr('onKeyup', 'checkSalinanEsppt(this)');
                validSalinanEsppt = false
                // checkSalinanEsppt()
            }


        });

        function jenis_pajak_change_handler(obj) {
            $.ajax({
                type: 'GET',
                dataType: 'json',
                url: `{{ url('wp/pelayanan/get_list_layanan/${obj.value}') }}`,
                success: function(data) {
                    let pelayananDropdown = $("#pelayananid");

                    pelayananDropdown.empty();

                    pelayananDropdown.append($("<option />").val("").text("--- Pilih Jenis Pelayanan ---"));
                    data.map((pelayanan) => {
                        pelayananDropdown.append($("<option />").val(pelayanan.id_jns_pelayanan).text(
                            pelayanan.nama));
                    });
                    pelayananDropdown.selectpicker('refresh');
                },
                error: function(err) {
                    swal("Oops", `Gagal mengambil data jenis layanan: ${err.responseJSON.message}`, 'error');
                }
            });
        }
        function jenis_pelayanan_change_handler_new(obj) {
            let jnsPelayanan = $("#pelayananid").val();
            alert(jnsPelayanan);
            selectedSubPelayanan = '';
            $('#presentase').hide();
            if (jnsPelayanan === '14007'){
                $('#presentase').show();
            } else {
                $('#presentase').hide();
            };
            if (jnsPelayanan === '14015'){
                $('#pembebasan').show();
                $('#no_sk').prop('required',true);
                $('#nama_sk').prop('required', true);
                $('#prop_pembebasan').show();
                $('#prop_non_pembebasan').hide();
                $('#propinsi_wp').prop('required', false);
            } else{
                $('#pembebasan').hide();
                $('#no_sk').prop('required',false);
                $('#nama_sk').prop('required', false);
                $('#prop_pembebasan').hide();
                $('#prop_non_pembebasan').show();
                $('#propinsi_wp_pembebasan').prop('required', false);
            }
            $.ajax({
                type: 'GET',
                dataType: 'json',
                url: `{{ url('wp/pbb/get_list_sub_layanan/${obj.value}') }}`,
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


        function upload_dokumen_pendukung(id) {
            // console.log(id, "masuk sini");
            $("#imagedokumenpendukung" + id).trigger("click");
            $("#imagedokumenpendukung" + id).change(function() {
                readURL(this, id)
            })
        }

        async function set_kota(nopd) {
            let kabkot = nopd.substring(2, 4);

            await $.ajax({
                type: "POST",
                data: {
                    kd_dati2: kabkot,
                    _token: '{{ csrf_token() }}',
                },
                url: "{{ url('pick_kota') }}",
                success: function(data) {
                    // alert("masuk disini");
                    // alert(data);
                    $('#kabkot').html(data);
                    $('#kabkot option[value=""]').remove();
                    $('#kabkot').selectpicker('refresh');

                    //alert(data);
                    // get_kelurahan();
                },
                error: function(data) {
                    console.log(data);
                }
            });

        }

        async function set_kecamatan(nopd) {
            let kabkot = nopd.substring(2, 4);
            let kecamatan = nopd.substring(4, 7);

            await $.ajax({
                type: "POST",
                data: {
                    kd_dati2: kabkot,
                    kcid: kecamatan,
                    _token: '{{ csrf_token() }}',
                },
                url: "{{ url('pick_kecamatan') }}",
                success: function(data) {
                    // alert("masuk disini");
                    // alert(data);
                    $('#kecamatan').html(data);
                    $('#kecamatan option[value=""]').remove();
                    $('#kecamatan').selectpicker('refresh');
                    //alert(data);
                    // get_kelurahan();
                },
                error: function(data) {
                    console.log(data);
                }
            });

        }

        async function set_kelurahan(nopd) {
            let kabkot = nopd.substring(2, 4);
            let kecamatan = nopd.substring(4, 7);
            let kelurahan = nopd.substring(7, 10);

            await $.ajax({
                type: "POST",
                data: {
                    kd_dati2: kabkot,
                    kcid: kecamatan,
                    klid: kelurahan,
                    _token: '{{ csrf_token() }}',
                },
                url: "{{ url('pick_kelurahan') }}",
                success: function(data) {
                    // alert(data);
                    $('#kelurahan').html(data);
                    $('#kelurahan option[value=""]').remove();
                    $('#kelurahan').selectpicker('refresh');
                    //alert(data);
                    // get_kelurahan();
                },
                error: function(data) {
                    console.log(data);
                }
            });

        }

        async function get_kecamatan() {
            var kd_dati2 = $('#kabkot').val();
            // console.log(kd_dati2);
            await $.ajax({
                type: "POST",
                data: {
                    kd_dati2: kd_dati2,
                    _token: '{{ csrf_token() }}',
                },
                url: "{{ url('get_kecamatan') }}",
                success: function(data) {
                    // console.log(data);
                    $('#kecamatan').html(data);
                    $('#kecamatan').val('{{ $kd_kecamatan }}');
                    // alert($('#kecamatan').val);
                    $('#kecamatan').selectpicker('refresh');
                    get_kelurahan();
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }

        async function get_kelurahan() {
            var kd_dati2 = $('#kabkot').val();
            var kd_kecamatan = $('#kecamatan').val();
            await $.ajax({
                type: "POST",
                data: {
                    kd_dati2: kd_dati2,
                    kd_kecamatan: kd_kecamatan,
                    _token: '{{ csrf_token() }}',
                },
                url: "{{ url('get_kelurahan') }}",
                success: function(data) {
                    $('#kelurahan').html(data);
                    $('#kelurahan').val('{{ $kd_kelurahan }}');
                    $('#kelurahan').selectpicker('refresh');
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }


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
                        if (input.files[0].size > 3048576) {
                            swal("Perhatian", "File yang di input tidak boleh lebih dari 3MB.", "error");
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


         function ceknikwp(jenis) {
            let type = '';
            let id_no = '';
            let nama = '';
            let jnsPelayanan = '';
            // id_no = $('#nikpemohon').val();
            // nama = $('#nama').val();
            // console.log(id_no);

            if (jenis == "cek_nik_wp") {
                type = 'nik'
                id_no = $('#nikpemohon').val()
                nama = $('#nama').val()
                if(id_no == '' || nama == ''){
                    $('#statusnik').val('0');
                    $("#submit").prop('disabled', true);
                    return;
                }
            } else {
                type = 'npwp'
                id_no = $('#npwppemohon').val()
            }

            jnspjk = $('#jenispajakid').val();
            kodesubpelayanan = $('#kodesubpelayanan').val();
            jnsPelayanan = jnspjk+'|'+'13'+'|'+$('#pelayananid').val()+'|'+kodesubpelayanan;
            // console.log($('#cek_nik_wp').val());
            $('#modal-loader').modal('show');
            $.ajax({
                url: "{{url('checkDataPenjualBPHTB')}}",
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id_no,
                    nama: nama,
                    jnsPelayanan: jnsPelayanan,
                    type: type,
                    },
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#modal-loader').modal('hide');

                    // console.log(data);
                    if(jenis == "cek_nik_wp") {
                        if(data.valid) {
                            swal(data.message, "", "success");
                            $('#statusnik').val('1');
                            $("#submit").prop('disabled', false);
                            $('#modal-loader').modal('hide');
                        } else {
                            if(data.message_id == '01' || data.message_id == '02'){
                                var pesan = data.message ;
                            }
                            else if(data.message_id == '03'){
                                $('#modaltagihan tbody').empty();
                                nopd = data.nopd.replace(/[\[\]"\\"]/g, '');
                                jns_pajak = data.jns_pajak.replace(/[\[\]"\\"]/g, '');
                                nilai = data.nilai.replace(/[\[\]"\\"]/g, '');
                                arr_jns_pajak = jns_pajak.split(',');
                                arr_nilai = nilai.split(',');
                                arr_nopd = nopd.split(',');
                                var $tableBody = $('#modaltagihan tbody');
                                for (var i = 0; i < arr_jns_pajak.length; i++) {
                                    var formattedNilai = (parseInt(arr_nilai[i])).toLocaleString('id-ID', { style: 'currency', currency: 'IDR' });
                                    var $row = $('<tr>');
                                    $row.append($('<td>').text(arr_jns_pajak[i]));
                                    $row.append($('<td>').text(arr_nopd[i]));
                                    $row.append($('<td>').text(formattedNilai).css('text-align', 'right'));
                                    $tableBody.append($row);
                                }

                                // tampilkan modal
                                $('#modaltagihan').modal('show');
                            }
                            else {
                                var pesan = 'Data tidak ditemukan, NIK tidak ada pada data Dukcapil';
                            }
                            swal(pesan, "", "error");
                            $('#modal-loader').modal('hide');
                            $('#statusnik').val('0');
                            $("#submit").prop('disabled', true);
                        }
                    }else{
                        if(data.valid) {
                            $('#statusnik').val('1');
                            $("#submit").prop('disabled', false);
                            $('#modal-loader').modal('hide');
                            $('#nama').val(data.nama);
                            $('#alamat').val(data.alamat);

                        } else {
                            swal(data.message, "", "error");
                            $('#statusnik').val('0');
                            $("#submit").prop('disabled', true);
                        }
                        }
                },
                error: function(data) {
                    // $('#loadwp-'+type).hide();
                    $('#modal-loader').modal('hide');
                    $('#statusnik').val('0');
                    $("#submit").prop('disabled', true);
                    // console.log(data);
                }
            });
        }



        // function readURL(input, id) {
        //     if (input.files && input.files[0]) {
        //         var reader = new FileReader();
        //         reader.onload = function(e) {
        //             filename = $('#imagedokumenpendukung' + id).val();
        //             //console.log(filename);
        //             var parts = filename.split('.');
        //             alert(parts);
        //             var ext = parts[parts.length - 1];
        //             alert(ext);
        //             if (!isImage(ext)) {
        //                 alert('file yang di input tidak betul.')
        //                 $('#imagedokumenpendukung' + id).val('');
        //                 $('#display-image-dokumen-pendukung' + id).attr('src', "{{ asset('images/no-image.jpg') }}");
        //                 //console.log("masuk disini");
        //             } else {
        //                 if (input.files[0].size > 1048576) {
        //                     swal("Perhatian", "File yang di input tidak boleh lebih dari 1MB.", "error");
        //                 } else
        //                 {
        //                     //alert("masuk disni");
        //                     filename = $('#imagedokumenpendukung' + id).val();
        //                     //alert("Bismilah");
        //                     //alert(filename);
        //                     console.log(filename);
        //                     $('#filename-dokumen-pendukung' + id).html(filename);
        //                 }
        //             }
        //         }
        //         reader.readAsDataURL(input.files[0]);
        //     }
        // }




        $('#nikpemohon').inputmask('9999999999999999');
        $('#npwppemohon').inputmask('99.999.999.9-999.999', {
            placeholder: '__.___.___._-___.___'
        });


        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;

            return true;
        }

        function togglePemohon() {
            let jnsPemohon = $("#kriteria_wp").val();
            $('#divnikpemohon').show();
            $('#divnpwppemohon').hide();
            $('#divniorapemohonasing').hide();
            $('#namapemohon').show();
            $('#namaasing').hide();
            if (jnsPemohon === '0') {
                $('#nikpemohon').prop('required', true);
                $('#npwppemohon').prop('required', false);
                $('#niorapemohon').prop('required', false);
            } else if (jnsPemohon === '2') {
                $('#divnpwppemohon').hide();
                $('#divnikpemohon').hide();
                $('#divniorapemohonasing').show();
                $('#niorapemohon').prop('required', true);
                $('#nikpemohon').prop('required', false);
                $('#npwppemohon').prop('required', false);
                $('#namapemohon').hide();
                $('#namaasing').show();
            } else {
                $('#divnpwppemohon').show();
                $('#divnikpemohon').hide();
                $('#divniorapemohonasing').hide();
                $('#nikpemohon').prop('required', false);
                $('#npwppemohon').prop('required', true);
                $('#niorapemohon').prop('required', false);
                $('#namapemohon').show();
                $('#namaasing').hide();
            };
        }


        $(function() {
            $('#tgl_penyerahan').bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                clearButton: true,
                weekStart: 1,
                time: false
            });

            $('#nikpembeli').inputmask('99.99.99.999999.9999', {
                placeholder: '__.__.__.______.____'
            });
            $('#npwppembeli').inputmask('99.999.999.9-999.999', {
                placeholder: '__.___.___._-___.___'
            });

            $('#form-pelayanan').validate({
                ignore: "",
                highlight: function(input) {
                    console.log(input);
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
                    $('#modal-alert').modal('show');
                },
                submitHandler: function(form) {
                    // Dropdown

                    var kd_kecamatan = $('#kecamatan').val();
                    if (kd_kecamatan == '--Pilih Kecamatan--') {
                        console.log("masuk disini");
                        $('#modal-alert').modal('show');
                        return false;
                    }

                    var kd_kelurahan = $('#kelurahan').val();
                    if (kd_kelurahan == '--Pilih kelurahan--') {
                        alert("Kelurahan Belum Dipilih");
                        $('#modal-alert').modal('show');
                        return false;
                    }

                    var sub_pelayanan = $('#pelayanansubid').val();
                    if (sub_pelayanan == "") {

                        alert("Jenis Pelayanan Sub Harap dipilih");
                        $('#modal-alert').modal('show');
                        return false;
                    }

                    var pelayanan = $('#pelayananid').val();
                    if (pelayanan == "") {

                        alert("Jenis Pelayanan Harus dipilih");
                        $('#modal-alert').modal('show');
                        return false;
                    }

                    var jenispajak = $('#jenispajakid').val();
                    if (jenispajak == "") {
                        alert("Jenis Pajak belum dipilih");
                        $('#modal-alert').modal('show');
                        return false;

                    }

                    if (validKompensasiPergub60 == false) {
                        swal("Gagal", `Periksa kembali inputan NOP anda`, 'error');
                        return false;
                    }

                    if (validSalinanEsppt == false) {
                        swal("Gagal", `Periksa kembali inputan NOP anda`, 'error');
                        return false;
                    }

                    // $('#modal-loader').modal({
                    //     backdrop: 'static',
                    //     keyboard: false
                    // });
                    form.submit();
                }
            });
            // $('#kabkot').val('{{ $dataMPelayanan->dati2_objek }}');
            $('#kabkot').selectpicker('refresh');
            // get_kecamatan();
            // get_kelurahan();
        });

        function isImage(ext) {
            switch (ext.toLowerCase()) {
                case 'jpg':
                case 'jpeg':
                    // case 'gif':
                    // case 'bmp':
                case 'png':
                case 'pdf':
                case 'xls':
                case 'xlsx':
                case 'zip':
                case 'rar':
                    //etc
                    return true;
            }
            return false;
        }
    </script>
@endpush
