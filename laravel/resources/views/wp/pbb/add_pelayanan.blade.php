@extends('layouts.homebsb')
@section('title')
    <div class="row clearfix">
        <div class="col-md-12 m-b-0">
            <h1 class="font-20">Formulir Tambah Permohonan Pelayanan</h1>
        </div>
    </div>
@endsection
<style>
        .modal-content {
            background-color: #ff6666;
            border: none;
            color: #fff;
        }
        .modal-header h4 {
            font-weight: bold;
            color: #fff;
        }
        .form-group label {
            font-weight: bold;
            color: #000;
        }
        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }
        .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }
        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
        }
        /* Gaya untuk input tanggal */
        .datepicker {
            background-color: #fff;
            color: #495057;
            border: 1px solid #ced4da;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            border-radius: 0.25rem;
        }
        .datepicker:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        /* Gaya untuk input teks */
        .form-control {
            border: 1px solid #ced4da;
        }
</style>


@section('content')
@include('common.status')
<div class="alert bg-orange alert-dismissible" role="alert">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
            aria-hidden="true">×</span></button>
    <h4><i class="icon fa fa-exclamation-triangle"></i> Permohonan yang diajukan pada hari libur akan diproses pada hari kerja</h4>
</div>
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
                    <h4 style="text-align: center;">Nomor Pelayanan :
                        <span style="text-align: center; font-size: 18px; margin-top: 10px; display: inline-block;"
                            name="no_pelayanan" id="no_pelayanan"></span>
                    </h4>
                    <hr>
                    <form action="{{ url('wp/pbb/simpan_pelayanan') }}" method="post" enctype="multipart/form-data"
                        id="form-pelayanan">
                        @csrf


                        <h4>I. Pilih Jenis Pajak :</h4>
                        <div class="row klasifikasi">
                            <div class="col-md-12" style="margin-top: 9px;">
                                <tr>
                                    <td>Jenis Pajak <span class="col-red">*</span></td>
                                    <td>
                                        <div class="input-group">
                                            <!-- <select name="jenispajakid" class="form-control show-tick"
                                                onchange="jenis_pajak_change_handler(this);" id="jenispajakid">
                                                <option selected value="">--- Pilih Jenis Pajak ---</option>
                                                @if (count($jenisPajak))
                                                    @foreach ($jenisPajak as $pajak)
                                                        <option value="{{ $pajak->jns_pajak }}">{{ $pajak->jns_pajak }}
                                                            -
                                                            {{ $pajak->nama_pajak }}</option>
                                                    @endforeach
                                                @endif
                                            </select> -->
                                            <select name="jenispajakid" class="form-control show-tick" onchange="jenis_pajak_change_handler(this);" id="jenispajakid">
                                                @if(count($jenisPajak))
                                                    @foreach($jenisPajak as $pajak)
                                                        <option value="{{$pajak->jns_pajak}}">{{$pajak->jns_pajak}} - {{$pajak->nama_pajak}}</option>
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
                                        <div class="form-group">
                                            <div class="form-line">
                                                <!-- <select name="pelayananid" class="form-control show-tick"
                                                    onchange="jenis_pelayanan_change_handler_new(this);"
                                                    id="pelayananid">
                                                        <option value="">--- Pilih Jenis Pelayanan ---</option>
                                                        @if(count($jenis_pelayanan))
                                                            @foreach($jenis_pelayanan as $pelayanan)
                                                                <option value="{{$pelayanan->id_jns_pelayanan}}">{{$pelayanan->nama}}</option>
                                                            @endforeach
                                                        @endif
                                                </select> -->

                                                <select name="pelayananid" class="form-control show-tick" id="pelayananid" onchange="jenis_pelayanan_change_handler_new(this);">
                                                    <option value="">--- Pilih Jenis Pelayanan ---</option>
                                                    @if(count($jenis_pelayanan))
                                                        @foreach($jenis_pelayanan as $pelayanan)
                                                            <option value="{{$pelayanan->id_jns_pajak.'|'.$pelayanan->urut.'|'.$pelayanan->id_jns_pelayanan.'|'}}">{{$pelayanan->nama}}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </div>
                        </div>

                        <h4>III. Pilih Jenis Sub Pelayanan :</h4>
                        <div class="row klasifikasi">
                            <div class="col-md-12" style="margin-top: 9px;">
                                <tr>
                                    <td>Jenis Sub Pelayanan <span class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <select name="pelayanansubid" class="form-control show-tick"
                                                    onchange="jenis_pelayanan_change_handler(this);"
                                                    id="pelayanansubid">
                                                    <option value="">--- Pilih Jenis Sub Pelayanan ---</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </div>

                            <div id="ttlpemecahan" class="col-md-6" style="margin-top: 9px;">
                                <tr>
                                    <td>Total Pemecahan <span class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="number" style="text-transform:uppercase" class="form-control"
                                                       name="totalpemecahan" id="totalpemecahan" placeholder="Total Pemecssssahan" value=2
                                                onkeyup="isInputTotalPemecahan()" onclick="isInputTotalPemecahan()">
                                            </div>
                                        </div>
                                    </td>
                                    <td> <span class="col-red">Unduh Template SPOP & LSPOP, diketik dengan huruf kapital dan unggah kembali dalam bentuk PDF, dengan ukuran maksimal 3 MB dan maksimal pemecahan 50 NOP </span></td>
                                    <td>
                                        <div>
                                            <a href="https://youtu.be/DRhapL-HKoI" target="blank">
                                                <span class="col-blue">Panduan Mutasi Pemecahan PBB</span>
                                            </a>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group">
                                            <a id="btndownloadspolspop" href="{{url('wp/pbb/download_template_spop/template_spop.xlsx')}}" target="blank" class="btn btn-primary">Unduh Template</a>
                                        </div>
                                    </td>
                                </tr>
                            </div>
                        </div>

                        <h4>IV. Identitas Pemohon :</h4>
                        <!--Tes-->
                        <div class="row klasifikasi">
                            <div class="col-md-12" style="margin-top: 9px;">
                                <tr>
                                    <td>Kriteria Pemohon</td>
                                    <td>
                                        <div class="input-group">
                                            <select class="form-control show-tick" id="kriteria_wp" name="kriteria_wp"
                                                onchange="togglePemohon()">
                                                <option disabled>-- Perorangan/Badan --</option>
                                                <option value="0">Orang Pribadi</option>
                                                <option value="2">Orang Pribadi (Warga Negara Asing)</option>
                                                <option value="1">Badan</option>
                                            </select>
                                        </div>
                                        <div id="divnikpemohon" class="input-group">
                                            <label class="form-label">Nomor Induk Kependudukan (NIK) <span
                                                    class="col-red">*</span></label>
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control"
                                                    id="nikpemohon" name="nikpemohon" placeholder="NIK Pemohon" onchange="ceknikwp('cek_nik_wp')">
                                                <input type="text" style="text-transform:uppercase; display:none;" class="form-control"
                                                    id="statusnik" name="statusnik" disabled>
                                            </div>
                                            <p id="nik_salah" style="color: crimson; display: none;">NIK dan Nama Tidak Ditemukan</p>
                                        </div>
                                        <div id="divnpwppemohon" style="display:none">
                                            <label class="form-label">Nomor Pokok WAJIB PAJAK (NPWP) <span
                                                    class="col-red">*</span></label>
                                            <div class="input-group">
                                                <div class="form-line">
                                                    <input type="text" style="text-transform:uppercase"
                                                        class="form-control" id="npwppemohon" name="npwppemohon"
                                                        onKeyPress="return isNumberKey(event);" placeholder="NPWP Pemohon" onchange="ceknikwp('npwp')">
                                                </div>
                                            </div>
                                        </div>
                                        <div id="divniorapemohonasing" style="display:none">
                                            <label class="form-label">NIORA <span
                                                    class="col-red">*</span></label>
                                            <div class="input-group">
                                                <div class="form-line">
                                                    <input type="text" style="text-transform:uppercase" class="form-control"
                                                        id="niorapemohon" name="niorapemohon" placeholder="NIORA Pemohon">
                                                </div>
                                            </div>
                                        </div>
                                        <div id="presentase" style="display:none" class="input-group">
                                            <label class="form-label">Presentase Pengurangan (%) <span
                                                    class="col-red">*</span></label><button type="button" class="btn btn-primary" data-toggle="tooltip" style="padding: 1px 6px" data-placement="right"
                                                    title="Isian Presentase tidak boleh lebih dari 50%">
                                                    ?
                                                </button>
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control"
                                                    id="presentase" name="presentase"
                                                    onKeyPress="return isNumberKey(event);" placeholder="Presentase Pengurangan (isi angka saja, contoh. 80)">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <div id="namapemohon">
                                    <tr>
                                        <th width="150">Nama Pemohon <span class="col-red">*</span></th>
                                        <td>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" style="text-transform:uppercase" class="form-control"
                                                        name="nama" id="nama" placeholder="Nama Pemohon" maxlength="100"
                                                        onchange="ceknikwp('cek_nik_wp')" required>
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
                                                        name="nama_pemohon_asing" id="nama_pemohon_asing" placeholder="Nama Pemohon Asing" maxlength="100">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </div>
                                <div id="pembebasan" style="display: none">
                                    <tr>
                                        <td>Status <span id="status_menu"></span><span class="col-red">*</span></td>
                                        <td>
                                            <div class="input-group">
                                                <select class="form-control show-tick" id="status_wp" name="status_wp" onchange="cek_status()">
                                                    <option value="1">Hidup</option>
                                                    <option value="0">Wafat</option>
                                                </select>
                                            </div>
                                        </td>
                                    </tr>
                                    <div id="hubungan_wp" style="display: none">
                                        <tr>
                                            <td>Status <span></span><span class="col-red">*</span></td>
                                            <td>
                                                <div class="input-group">
                                                    <select class="form-control show-tick" id="hubungan_wp" name="hubungan_wp">
                                                        <option value="1">Suami</option>
                                                        <option value="2">Istri</option>
                                                        <option value="3">Anak</option>
                                                        <option value="4">Cucu</option>
                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                    </div>
                                    <tr>
                                        <td>Nomor SK <span class="col-red">*</span>&nbsp;<button type="button" class="btn btn-primary" data-toggle="tooltip" style="padding: 1px 6px" data-placement="right"
                                            title="SK Dosen & Tenaga Kependidikan, SK Guru & Tenaga Kependidikan, SK Mantan Gubernur dan Wakil, SK Veteran, SK Pahlawan Nasional,SK Pensiunan PNS, SK Perintis Kemerdekaan, SK Purnawirawan TNI/POLRI, SK Tanda Kehormatan, SK Mantan Presiden dan Wakil">
                                            ?
                                        </button></td>
                                        <td>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" style="text-transform:uppercase" class="form-control"
                                                        name="no_sk" id="no_sk" placeholder="Nomor SK" maxlength="100" required>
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
                                                        name="nama_sk" id="nama_sk" placeholder="Nama yang tertera pada SK" maxlength="100"
                                                        required>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </div>
                                <tr>
                                    <th width="150">Alamat Pemohon <span class="col-red">*</span></th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control"
                                                    name="alamat" id="alamat" maxlength="200"
                                                    placeholder="Alamat Pemohon" required>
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
                                                            placeholder="RT Pemohon" required>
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
                                                            placeholder="RW Pemohon" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <div id="prop_non_pembebasan">
                                    <tr>
                                        <td>Provinsi <span class="col-red">*</span></td>
                                        <td>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" style="text-transform:uppercase" class="form-control"
                                                        name="propinsi_wp" id="propinsi_wp" maxlength="50"
                                                        placeholder="Provinsi Pemohon" required>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </div>
                                <div id="prop_pembebasan" style="display: none">
                                    <tr>
                                        <td>Provinsi <span class="col-red">*</span></td>
                                        <td>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" style="text-transform:uppercase" class="form-control"
                                                        name="propinsi_wp_pembebasan" id="propinsi_wp_pembebasan" maxlength="50" value="DKI JAKARTA"
                                                        placeholder="Provinsi Pemohon" readonly required>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </div>
                                <tr>
                                    <td>Kota/Kab. Adm <span class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control"
                                                    name="kabkot_wp" id="kabkot_wp" maxlength="50"
                                                    placeholder="Kota/Kabupaten Pemohon" required>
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
                                                    name="kecamatan_wp" id="kecamatan_wp" maxlength="50"
                                                    placeholder="Kecamatan Pemohon" required>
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
                                                    placeholder="Kelurahan Pemohon" required>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </div>
                        </div>

                        <h4>V. Data Objek Pajak :</h4>
                        <div class="row klasifikasi">
                            <div class="col-md-12" style="margin-top: 9px;">
                                <div id="npwp">
                                    <tr>
                                        <th width="150">NPWPD (Nomor Pokok Wajib Pajak Daerah)</th>
                                        <td>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" class="form-control" name="npwpd" id="npwpd"
                                                        maxlength="50" placeholder="NPWPD">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </div>
                                <tr>
                                    <th width="150">
                                        <span id="nopd-label">NOP PBB</span>
                                        <span class="col-red" id="nopd-mandatory" style="display: none">*</span>
                                        <button type="button" class="btn btn-primary" data-toggle="tooltip" style="padding: 1px 6px" data-placement="right"
                                            title="NOP PBB adalah singkatan dari Nomor Objek Pajak (NOP) Pajak Bumi dan Bangunan (PBB). Nomor ini berfungsi sebagai identitas objek pajak dalam sarana administrasi perpajakan yang dibutuhkan wajib pajak PBB. NOP diberikan oleh Badan Pendapatan Daerah. NOP diawali dengan kode 31 (Tiga Satu).">
                                            ?
                                        </button>
                                        <img src="{{ asset('images/loads.gif') }}" style="display: none" id="loader-nopd">
                                    </th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control only-number" name="nopd" id="nopd"
                                                    maxlength="50" placeholder="NOP PBB">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="150">Tahun Pajak</th><span class="col-red" id="th_pajak-mandatory" style="display: none">*</span>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control only-number" name="tahun_pajak"
                                                    id="tahun_pajak" maxlength="4" minlength="4" placeholder="Tahun Pajak">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <div id="degradasi" style="display : none">
                                    <tr>
                                        <th width="150">
                                            <span id="nopd-label">Nomor urut permohonan NOPD:</span>
                                            <span class="col-red" id="nopd-mandatory">*</span>
                                            <button type="button" class="btn btn-primary" data-toggle="tooltip" style="padding: 1px 6px" data-placement="right"
                                            title="Nomor urut yang mengidentifikasi urutan pengajuan permohonan NOPD, dimulai dari nomor 1 untuk permohonan pertama dan seterusnya. Permohonan hanya dapat mengajukan maksimal 3 NOP">
                                            ?
                                        </button>
                                        </th>
                                        <td>
                                            <div class="form-group">
                                                <select class="form-control show-tick" id="objek_ke" name="objek_ke">
                                                    <option value="0">Pilih</option>
                                                    <option value="1">1 (Pertama)</option>
                                                    <option value="2">2 (Kedua)</option>
                                                    <option value="3">3 (Ketiga)</option>
                                                </select>

                                            </div>
                                        </td>
                                    </tr>
                                </div>
                                <div id="noket">
                                    <tr>
                                        <th width="150">Nomor Ketetapan Sebelumnya</th>
                                        <td>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" class="form-control" name="no_ketetapan"
                                                        id="no_ketetapan" maxlength="50"
                                                        placeholder="NOMOR KETETAPAN/NOMOR SKPD">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </div>
                                <div id="namaobjek">
                                    <tr>
                                        <th width="150">Nama Objek Pajak</th>
                                        <td>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" style="text-transform:uppercase" class="form-control"
                                                        name="nama_objek" id="nama_objek" maxlength="50"
                                                        placeholder="Nama Objek Pajak">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </div>
                                <tr>
                                    <th width="150">Alamat Objek Pajak <span class="col-red">*</span></th>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control"
                                                    name="alamat_objek" id="alamat_objek" maxlength="200"
                                                    placeholder="Alamat Objek Pajak" required>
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
                                            <select class="form-control show-tick" id="provinsi" name="provinsi" required readonly>
                                                <option value="31">DKI JAKARTA</option>
                                            </select>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kota/Kab. Adm <span class="col-red">*</span></td>
                                    <td>
                                        <div class="input-group">
                                            <select class="form-control show-tick" id="kabkot" name="kabkot" onchange="get_kecamatan();"  required readonly>
                                                <option value="">--Pilih Kabupaten/Kota--</option>
                                                @foreach (list_mst_kota() as $kd_dati2 => $nm_dati2)
                                                    <!-- <option required="true" value="{{ $kd_dati2 }}"
                                                        {{ $kd_dati2 == $selectedID ? 'selected' : '' }}>
                                                        {{ $nm_dati2 }}</option> -->
                                                    <option required="true" value="{{ $kd_dati2 }}">
                                                        {{ $nm_dati2 }}</option>

                                                        <!-- Set Default -->
                                                        <!-- {{ $kd_dati2 = '71' }}
                                                        {{ $kcid = '010' }}
                                                        {{ $klid = '001' }} -->
                                                        <!-- End Set Default -->
                                                @endforeach
                                            </select>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kecamatan <span class="col-red">*</span></td>
                                    <td>
                                        <div class="input-group">
                                            <select class="form-control show-tick" id="kecamatan" name="kecamatan" onchange="get_kelurahan();" required readonly>
                                            <option required="true" value="">--Pilih Kecamatan--</option>
                                            </select>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kelurahan <span class="col-red">*</span></td>
                                    <td>
                                        <div class="input-group">
                                            <select class="form-control show-tick" id="kelurahan" name="kelurahan" required readonly>
                                                <option required="true" value="{{ $kd_kel }}"
                                                    {{ $kd_kel ? 'selected' : '' }} selected="selected">--Pilih
                                                    Kelurahan--</option>
                                            </select>
                                        </div>
                                    </td>
                                </tr>
                            </div>
                        </div>

                        <h4>VI. Data Pendukung</h4>
                        <hr>

                        <div class="row klasifikasi">
                            <div class="col-md-12" style="margin-top: 9px;">
                                <tr>
                                    <td>Metode Penyampaian Data Pendukung<span class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <select id="metode-data-pendukung-id" name="jenis_dokumen"
                                                    class="form-control show-tick"
                                                    onchange="update_metode_penyampaian(this);">
                                                    {{-- <option value="0">--- Pilih Metode Penyampaian Data Pendukung ---
                                                    </option> --}}
                                                    <option value="1" selected>Upload Dokumen</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </div>


                                <div id="buttonDoc" style="display:none" class="col-md-12">
                                    <button onClick="loadDoc();" href="" class="btn btn-primary waves-effect pull-left" type="button" >Gunakan Dokumen Sebelumnya</button>
                                </div>


                            <div class="col-red col-md-12">

                                Format Formulir dapat diunduh pada <a target="_blank"
                                    href="https://bapenda.jakarta.go.id/document/category/download-formulir-pajak-daerah">
                                    Web Bapenda </a><br>
                                Dokumen harus dalam bentuk PDF, JPG, JPEG atau PNG dengan ukuran maksimal 3 MB
                            </div>

                            <div class="col-md-12">
                                <div class="klasifikasi data-pendukung" id="data-pendukung"></div>
                            </div>

                            <div class="col-md-12">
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
                                            <li>BAHWA SAYA ADALAH ORANG YANG BERHAK DAN BERWENANG DALAM MEMBERIKAN DATA;
                                            </li>
                                            <li>BAHWA DATA ADALAH BENAR DAN SAH DAN DAPAT DIPERTANGGUNGJAWABKAN KEBENARAN
                                                DAN KESAHIANNYA;</li>
                                            <li>BAHWA TANAH YANG DIMOHONKAN TIDAK ADA PERMASALAHAN DAN TIDAK DALAM SENGKETA
                                                KEPEMILIKAN DENGAN PIHAK MANAPUN, BAIK SENGKETA TERHADAP SUBYEK PEMEGANG
                                                HAK, MAUPUN OBYEK HAK, TANDA-TANDA BATAS ATAU TANAMAN/BANGUNAN YANG ADA
                                                DIATAS TANAH TERSEBUT;</li>
                                            <li>BAHWA AKAN MENGIKUTI SEMUA KETENTUAN YANG ADA PADA PELAYANAN YANG DIBERIKAN;
                                            </li>
                                            <li>BAHWA DATA TIDAK MELANGGAR PERATURAN PERUNDANG-UNDANGAN YANG BERLAKU;</li>
                                            <li>BAHWA DATA TELAH DIISI DENGAN CARA DAN PROSEDUR YANG BENAR DAN TIDAK TERJADI
                                                KESALAHAN APAPUN TERMASUK TETAPI TIDAK TERBATAS ATAS KESALAHAN PENULISAN,
                                                DALAM BENTUK DAN CARA APAPUN;</li>
                                            <li>BAHWA SAYA MENYADARI BAHWA APAPUN YANG DIKELUARKAN OLEH INSTANSI YANG
                                                DIMOHON BERDASARKAN PERMOHONAN DENGAN DATA INI (TERMASUK TETAPI TIDAK
                                                TERBATAS KEPADA INFORMASI, KETERANGAN, PENJELASAN, SURAT, SURAT KETERANGAN,
                                                SURAT KEPUTUSAN, SURAT PERSETUJUAN), TIDAK MEMBERIKAN HAK, KEWENANGAN,
                                                REKOMENDASI, PERSETUJUAN APAPUN KECUALI APA YANG BENAR-BENAR DISEBUTKAN
                                                DALAM SURAT KETERANGAN, SURAT KEPUTUSAN, SURAT PERSETUJUAN DAN/ATAU DALAM
                                                BENTUK APAPUN YANG DIBERIKAN OLEH INSTANSI DAN DAPAT DIBUKTIKAN DENGAN
                                                CARA-CARA YANG DIAKUI OLEH ATURAN PERUNDANG-UNDANGAN YANG BERLAKU SEBAGAI
                                                HASIL/AKIBAT DARI PERMOHONAN BERDASARKAN DATA;</li>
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
                                                INSTANSI KEPADA SIAPA PERMOHONAN INI SAYA TUJUKAN, SEBAGAI AKIBAT TIDAK
                                                TERBUKTINYA ANGKA [1] SAMPAI DENGAN [6] DARI PERNYATAAN SAYA TERSEBUT DI
                                                ATAS BERDASARKAN HUKUM/KEPUTUSAN PERADILAN/PERATURAN PERUNDANG-UNDANGAN YANG
                                                TERJADI SEBAGAI AKIBATNYA;</li>
                                            <li>BADAN PENDAPATAN DAERAH PROVINSI DKI JAKARTA TIDAK BERTANGGUNG JAWAB ATAS
                                                PIHAK-PIHAK YANG DIRUGIKAN SEBAGAI AKIBAT TIDAK TERBUKTINYA ANGKA [1] SAMPAI
                                                DENGAN [11] DARI PERNYATAAN SAYA TERSEBUT DI ATAS;</li>
                                            <li>SURAT PERMOHONAN INI DIAJUKAN DAN TELAH DISETUJUI OLEH WAJIB PAJAK/PENANGGUNG
                                                PAJAK SELAKU PEMOHON MELALUI APLIKASI PAJAK ONLINE;</li>
                                            <li>PEMOHON BERTANGGUNG JAWAB PENUH ATAS SURAT PERMOHONAN YANG DIAJUKAN MELALUI
                                                APLIKASI PAJAK ONLINE DAN DIBENTUK DALAM DOKUMEN ELEKTRONIK DENGAN KODE UNIK QR</li>
                                        </ol>
                                        </p>
                                    </div>
                                    <input type="checkbox" name="agree" class="filled-in" id="agree" required>
                                    <label for="agree">Saya setuju dengan pernyataan diatas <span
                                            style="color: red;">*</span></label>
                                </div>
                            </div>
                            <div class="col-red col-md-12">
                                <p>Catatan:</p>
                                <ul style="list-style: none;">
                                    <li>1. * Wajib diisi</li>
                                    {{-- <li>2. Surat Pernyataan dilengkapi dengan materai</li> --}}

                                </ul>
                            </div>
                            <hr>

                            <input type="hidden" id="prevDocument" name="prevDocument">

                            <div class="col-md-12">
                                    <a href="/wp/pbb/index" class="btn btn-lg bg-red waves-effect">Kembali</a>
                                    <input id="submit" type="submit" class="btn btn-lg bg-blue waves-effect pull-right"
                                        value="Simpan">
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
  <!-- Modal download -->
  <div class="modal fade" id="modaldownload" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background:#ff6666">
                <h4 class="font-weight-bold text-center text-white">Permohonan pengurangan tidak memenuhi syarat karena melewati jangka waktu 3 bulan sejak diterimanya SPPT</h4>
                <h4 class="font-weight-bold text-center text-white">Konfirmasi tanggal download ESPPT</h4>
            </div>
            <div class="modal-body">
                <form id="dateForm">
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="unduhCheckbox" name="unduhCheckbox" onclick="toggleInputs()">
                            <label class="form-check-label" for="unduhCheckbox">Saya menyatakan dengan sesungguhnya bahwa SPPT PBB-P2 baru saya unduh pada tanggal :</label>
                        </div><br>
                        <div id="download_sppt" style="display: none">
                            <label for="penerima_sppt" class="form-check-label">Tanggal Download <span class="col-red" id="nopd-mandatory">*</span></label>
                            <input type="text" class="form-control datepicker" id="downloadDate" name="downloadDate" placeholder="Pilih tanggal" readonly>
                            <br>
                            <label for="penerima_sppt" class="form-check-label">Penerima SPPT <span class="col-red" id="nopd-mandatory">*</span></label>
                            <input type="text" style="background-color: #ededed" class="form-control" id="penerima_sppt" name="penerima" placeholder="Penerima SPPT" required>
                        <br><br>
                            <span class="col-red" id="nopd-mandatory">(*) Wajib diisi</span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="validasi()" class="btn btn-success btn-lg">Submit</button>
                <button type="button" class="btn btn-secondary btn-lg" data-dismiss="modal">Close</button>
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

      <!-- Modal degradasi -->
      <div class="modal fade" id="modaldegradasi" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header" style="background:#f5bf55">
                <h4 class="font-weight-bold text-center" style="color:#fff">Anda Sudah Pernah Melakukan Permohonan Pengurangan</h4>
                <h4 class="font-weight-bold text-center"style="color:#fff">Dengan Data Permohonan Sebagai Berikut</h4>
            </div>
            <div class="modal-body">



              <div>

                <table class="table table-bordered" style="background-color: #fff;
                border: 1px solid #dee2e6;">
        <thead>
          <tr>
            <th scope="col">NIK</th>
            <th scope="col">NOP PBB</th>
            <th scope="col">Tahun Pajak</th>
            <th scope="col">Objek Ke</th>
          </tr>
        </thead>
        <tbody>
        </tbody>
      </table>

              </div>


            </div>
            <div class="modal-footer">
                <p id="footer-degradasi" style="color: #fa6a6a; text-align: left;"></p>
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
    <div class="modal fade" id="modal-loader-setdata" role="dialog">
        <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <img src="{{ asset('images/loader.gif') }}"><br>
                    Mohon Menunggu.. <br>
                    Sedang Mengambil Data..
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Notifikasi Pengurangan -->
    <div class="modal fade" id="notifikasi-pengurangan" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <img style="width: 100%" src="{{ asset('images/notifikasi-pengurangan.png') }}">
                </div>
                <div class="modal-footer text-center">
                    <button type="button" class="btn bg-red col-white btn-link waves-effect"
                        data-dismiss="modal">OK</button>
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
        $('#modaldegradasi').on('hidden.bs.modal', function () {
            $('body').css('overflow', 'auto');
        });
        // $('#nikpemohon').inputmask('9999999999999999');
        $('#npwppemohon').inputmask('99.999.999.9-999.999', {
            placeholder: '__.___.___._-___.___'
        });

        $('#presentase input').on('input', function() {
            if ($(this).val() > 50) {
                $(this).val('');
            }
        });

        var noImage = "{{ asset('images/no-image.jpg') }}";

        function jenis_pajak_change_handler(obj) {
            $.ajax({
                type: 'GET',
                dataType: 'json',
                url: `{{ url('wp/pelayanan/get_list_layanan/${obj.value}?addMode') }}`,
                success: function(data) {
                    let pelayananDropdown = $("#pelayananid");
                    $('#data-pendukung').empty(); //bersihin html jenis dokumen

                    pelayananDropdown.empty();
                    pelayananDropdown.selectpicker('refresh');

                    pelayananDropdown.append($("<option />").val("").text("--- Pilih Jenis Pelayanan ---"));
                    //var y= $("#pelayananid").val();
                    //alert(y);
                    data.map((pelayanan) => {
                        pelayananDropdown.append($("<option />").val(pelayanan.id_jns_pajak + '|' +
                            pelayanan.urut + '|' + pelayanan.id_jns_pelayanan).text(pelayanan
                            .nama));
                    });
                    pelayananDropdown.selectpicker('refresh');
                    //jenis_pelayanan_change_handler_new(obj);
                },
                error: function(err) {
                    swal("Oops", `Gagal mengambil data jenis layanan: ${err.responseJSON.message}`, 'error');
                }
            });
            // reset_data_pendukung();
        }

        function jenis_pelayanan_change_handler_new(obj) {
            $('#ttlpemecahan').hide()
            let jnsPelayanan = $("#pelayananid").val();
            selectedSubPelayanan = '';
            $('#presentase').hide();
            if (jnsPelayanan === '14|7|14007|'){
                $('#presentase').show();
                $('#notifikasi-pengurangan').modal('show');
            } else {
                $('#presentase').hide();
            };
            if (jnsPelayanan === '14|15|14015|'){
                $('#pembebasan').show();
                $('#no_sk').prop('required', true);
                $('#nama_sk').prop('required', true);
                $('#prop_pembebasan').show();
                $('#prop_non_pembebasan').hide();
                $('#propinsi_wp').prop('required', false);
                // Menonaktifkan select dan memilih opsi "Orang Pribadi"
                $('#kriteria_wp').prop('disabled', true);
                $('#kriteria_wp').val('0');
            } else {
                $('#pembebasan').hide();
                $('#no_sk').prop('required', false);
                $('#nama_sk').prop('required', false);
                $('#prop_pembebasan').hide();
                $('#prop_non_pembebasan').show();
                $('#propinsi_wp_pembebasan').prop('required', false);
                // Mengaktifkan kembali select dan mengatur nilai default ke "Orang Pribadi"
                $('#kriteria_wp').prop('disabled', false);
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

        function reset_data_pendukung() {
            // reset to default, just in case user update the list again
            $("#metode-data-pendukung-id").val("1").change();
            $('#data-pendukung').empty();
        }

        // Old  Change jenis_pelayananan
        const kompensasiPergub60 = "1401001";
        const salinanEsppt = ["1400500", "1400701", "1400702", "1400703", "1400704", "1400705", "1400710", "1400707", "1400708", "1400711", "1400709", "1400706"];


        // let filterCheckKompensasi = ["1401001", "1401002", "1400500", "1400711", "14007112", "1400713", "1400714", "14007115", "1400716", "1400716", "1400717", "1400718", "1400719", "1400720", "1400721", "1400722", "1400723", "1400724", "1400725", "1400726"];

        let filterCheckKompensasi = ["1401001", "1401002", "1400500", "1400711", "1400712", "1400713", "1400714", "1400715", "1400716", "1400717", "1400718", "1400719", "1400720", "1400721", "1400722", "1400723", "1400724", "1400725", "1400726", "1402401","1401800","1402501","1401301","1401501","1401502","1401503","1401504","1401505","1401506","1401507","1401508","1401509","1401510","1401511","1401512","1401513","1400728","1400729","1401800","1401801", "1400201"];
        // let filterCheckKompensasi = $("#pelayanansubid").val();
        let validKompensasiPergub60 = undefined;
        let validSalinanEsppt = undefined;
        let today = new Date();
        let subPelSelected = '';
        let idPelayanan = '';
        // alert(idPelayanan);
        function jenis_pelayanan_change_handler(obj) {
            // sini
            var cek_pela = $('#pelayananid').val();
            var cek_pel = cek_pela.split('|')[2];
            if(cek_pel == '14015'){
                var cek_sub = $('#pelayanansubid').find("option:selected").text();
                $("#status_menu").text(cek_sub);
            }
            // enable dropdown
            $('#metode-data-pendukung-id').removeAttr('disabled');
            selectedSubPelayanan = obj.value;
            subPelSelected = obj.value.split("|").pop();
            var npwp = document.getElementById("npwp");
            var noket = document.getElementById("noket");
            var namaobjek = document.getElementById("namaobjek");
            if(subPelSelected == 1402401 || 1402501){
                npwp.style.display = "none";
                noket.style.display = "none";
                namaobjek.style.display = "none";
            } else{
                npwp.style.display = "block";
                noket.style.display = "block";
                namaobjek.style.display = "block";
            }
            // alert(subPelSelected);
            idPelayanan = $('#pelayananid').val().split("|").pop();
            // alert(idPelayanan);
            reset_data_pendukung();
            if (!filterCheckKompensasi.includes(subPelSelected)) {
                console.log('not included');
                validKompensasiPergub60 = undefined
                validSalinanEsppt = undefined
                $("#nopd").val("").prop('type', 'text').attr('maxlength', 50).attr('minlength', undefined).attr('onchange',
                    '');
                $('#tahun_pajak').val("").prop('readonly', false);
                $('#nopd-mandatory').hide();
                $('#nopd-label').html('NOPD (Nomor Objek Pajak Daerah)')
                $('#option-kurir').attr('disabled', false);
                $('#kabkot option:not(:selected)').attr('disabled', false);
                $('#kabkot').selectpicker('refresh')
                $('#kecamatan option:not(:selected)').attr('disabled', false);
                $('#kecamatan').selectpicker('refresh')
            } else {
                validKompensasiPergub60 = true
                validSalinanEsppt = true
                if (subPelSelected == salinanEsppt) {
                    $("#nopd")
                        .val("").prop('type', 'number').attr('maxlength', 18).attr('minlength', 18)
                        .attr('onchange', 'if (this.value.length <= 18) checkSalinanEsppt(this);');
                    $("#tahun_pajak")
                        .val("").prop('type', 'text').attr('maxlength', 4).attr('minlength', 4)
                        .attr('onchange', 'if (this.value.length <= 4) checkSalinanEsppt(this);');

                    $('#nopd-mandatory').show();
                    $('#nopd-label').html('NOP PBB')
                    $('#option-kurir').attr('disabled', true);
                } else {
                    $("#nopd").addClass('only-number')
                        .val("").prop('type', 'text').attr('maxlength', 18).attr('minlength', 18).prop('autocomplete',"off").attr('onKeyup', 'if (this.value.length >= 18) checkKompensasiPergub60(this);');
                    $("#tahun_pajak")
                        .val("").prop('type', 'text').attr('maxlength', 4).attr('minlength', 4)
                        .attr('onchange', 'if (this.value.length <= 4) checkKompensasiPergub60(this);');
                    $("#nikpemohon")
                        .val("").prop('type', 'number').attr('maxlength', 16).attr('minlength', 16);
                    // $("#npwppemohon")
                    //     .val("").prop('type', 'number').attr('maxlength', 15).attr('minlength', 15);

                    if(subPelSelected==1401002){
                        $('#tahun_pajak').val('2021').prop('readonly', true);
                    }else if(subPelSelected==1401301){
                        $('#tahun_pajak').val({{ date('Y') }});
                    }else{
                        $('#tahun_pajak').val("").prop('readonly', false);
                    }
                    $('#nopd-mandatory').show();
                    $('#nopd-label').html('NOP PBB')
                    $('#option-kurir').attr('disabled', true);
                }
            }
            $('#metode-data-pendukung-id').selectpicker('refresh')
        }

        let statusKompensasiPergub60 = '';
        async function checkKompensasiPergub60(evt) {
            let cek = evt.value;
            let cek2 = $('#tahun_pajak').val();
            let nopd = $('#nopd').val();
            var cek_pela = $('#pelayanansubid').val();
            $('#degradasi').hide();
            $('#degradasi').val('0');
                // let tahun = $('#tahun_pajak').val();
                validKompensasiPergub60 = false
                console.log(subPelSelected);

                set_alamat(nopd);
                if(cek2.length != 0){
                    if(cek_pela == '14007|14|14|7|1400714' || cek_pela == '14007|13|14|7|1400713'){
                        degradasi();
                    }
                }

                // Autoload dokumen pendukung
                let metodePenyampaianId = $("#metode-data-pendukung-id").val();
                update_metode_penyampaian(metodePenyampaianId);

                await $.ajax({
                    type: 'GET',
                    dataType: 'json',
                    url: `{{ url('wp/pelayanan/check_pergub60') }}/` + nopd,
                    data: {
                        // 'tahun': tahun,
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



            // if (cek.length == 18 && cek2.length < 4){
            //     let nopd = evt.value;
            //     let tahun = $('#tahun_pajak').val();
            //     validKompensasiPergub60 = false
            //     console.log(subPelSelected);

            //     // set_kota(nopd);
            //     // set_kecamatan(nopd);
            //     // set_kelurahan(nopd);
            //     set_alamat(nopd);

            //     // Autoload dokumen pendukung
            //     let metodePenyampaianId = $("#metode-data-pendukung-id").val();
            //     update_metode_penyampaian(metodePenyampaianId);

            //     await $.ajax({
            //         type: 'GET',
            //         dataType: 'json',
            //         url: `{{ url('wp/pelayanan/check_pergub60') }}/` + nopd,
            //         data: {
            //             'tahun': tahun,
            //             'idsubpelayanan': subPelSelected,
            //             'idpelayanan': idPelayanan
            //         },
            //         success: function(data) {
            //             $('#loader-nopd').hide()
            //             statusKompensasiPergub60 = data.message;

            //             if (data.valid) {
            //                 // statusKompensasiPergub60 = `Anda berhak mendapatkan kompensasi PBB Pergub 60`;
            //                 validKompensasiPergub60 = true
            //                 swal("Berhasil", statusKompensasiPergub60, "success");

            //             }
            //         },
            //         error: function(err) {
            //             $('#loader-nopd').hide();
            //             swal("Oops", `Gagal mengecek NOPD: ${err.responseJSON.message}`, 'error');
            //         }
            //     });
            //     await saveResponseKompensasiPergub60(statusKompensasiPergub60, nopd, subPelSelected)
            // }else {
            //     let nopd = $('#nopd').val();
            //     // let tahun = $('#tahun_pajak').val();
            //     validKompensasiPergub60 = false
            //     console.log(subPelSelected);

            //     set_alamat(nopd);

            //     // Autoload dokumen pendukung
            //     let metodePenyampaianId = $("#metode-data-pendukung-id").val();
            //     update_metode_penyampaian(metodePenyampaianId);

            //     await $.ajax({
            //         type: 'GET',
            //         dataType: 'json',
            //         url: `{{ url('wp/pelayanan/check_pergub60') }}/` + nopd,
            //         data: {
            //             // 'tahun': tahun,
            //             'idsubpelayanan': subPelSelected,
            //             'idpelayanan': idPelayanan
            //         },
            //         success: function(data) {
            //             $('#loader-nopd').hide()
            //             statusKompensasiPergub60 = data.message;

            //             if (data.valid) {
            //                 // statusKompensasiPergub60 = `Anda berhak mendapatkan kompensasi PBB Pergub 60`;
            //                 validKompensasiPergub60 = true
            //                 swal("Berhasil", statusKompensasiPergub60, "success");

            //             }
            //         },
            //         error: function(err) {
            //             $('#loader-nopd').hide();
            //             swal("Oops", `Gagal mengecek NOPD: ${err.responseJSON.message}`, 'error');
            //         }
            //     });
            //     await saveResponseKompensasiPergub60(statusKompensasiPergub60, nopd, subPelSelected)
            // }


        }


        async function saveResponseKompensasiPergub60(status, nopd, subPelSelected) {
            $.ajax({
                type: 'POST',
                url: `{{ url('wp/pelayanan/save_rejected_nopd') }}`,
                data: {
                    nopd,
                    subPelSelected,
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

            if (nopd.length < 18) return false
            validSalinanEsppt = false
            $('#loader-nopd').show()

            $('#kabkot option:not(:selected)').attr('disabled', false);
            $('#kabkot').selectpicker('refresh')
            $('#kecamatan option:not(:selected)').attr('disabled', false);
            $('#kecamatan').selectpicker('refresh')

            await $.ajax({
                type: 'GET',
                dataType: 'json',
                url: `{{ url('wp/pelayanan/check_nopd') }}/` + nopd + `/` + tahunpajak,
                success: function(data) {
                    $('#loader-nopd').hide()
                    if (data.valid) {
                        statusSalinanEsppt = `NOP yang Anda input valid`;
                        swal("Berhasil", `NOP yang Anda input valid`, "success");
                        validSalinanEsppt = true
                    }
                },
                error: function(err) {
                    $('#loader-nopd').hide()
                    swal("Oops", `NOP yang Anda input invalid: ${err.responseJSON.message}`, 'error');
                }
            });
            //saveResponseSalinanEsppt(statusSalinanEsppt, nopd, tahunpajak)

            let kabkot = nopd.substring(2, 4);
            let kecamatan = nopd.substring(4, 7);
            let kelurahan = nopd.substring(7, 10);

            await $('#kabkot').val(kabkot)
            await $('#kabkot option:not(:selected)').attr('disabled', true);
            await $('#kabkot').selectpicker('refresh')
            // await get_kecamatan();
            await $('#kecamatan').val(kecamatan.toString())
            await $('#kecamatan option:not(:selected)').attr('disabled', true);
            await $('#kecamatan').selectpicker('refresh')
            await get_kelurahan();
            await $('#kelurahan').val(kelurahan.toString())
            await $('#kelurahan option:not(:selected)').attr('disabled', true);
            await $('#kelurahan').selectpicker('refresh')
        }

        // async function saveResponseSalinanEsppt (status, nopd, tahunpajak) {
        //     $.ajax({
        //         url: `{{ url('wp/pelayanan/save_rejected_nopd_salinan_esppt') }}`,
        //         type: 'POST',
        //         data: {
        //             nopd,
        //             status,
        //             tahunpajak,
        //             "_token": '{{ csrf_token() }}',
        //         },
        //         success: function(data) {

        //         },
        //         error: function(err) {
        //             $('#loader-nopd').hide()
        //             swal("Oops", `Gagal menyimpan response: ${err.responseJSON.message}`, 'error');
        //         }
        //     });
        // }

        // $('#kabkot option:not(:selected)').attr('disabled', false);
        // $('#kabkot').selectpicker('refresh')
        // $('#kecamatan option:not(:selected)').attr('disabled', false);
        // $('#kecamatan').selectpicker('refresh')

        // await $.ajax({
        //     type: 'GET',
        //     dataType: 'json',
        //     url: `{{ url('wp/pelayanan/check_salinan_esppt') }}/` + nopd + `/` + tahunpajak,
        //     success: function(data) {
        //         $('#loader-nopd').hide()
        //         if (data.valid) {
        //             statusKompensasiPergub60 = `Anda berhak mendapatkan salinan esppt`;
        //             swal("Berhasil", `Anda berhak mendapatkan salinan esppt`, "success");
        //             validSalinanEsppt = true
        //         } else {
        //             statusSalinanEsppt = data.message;
        //             swal("Oops", data.message, 'error');
        //         }
        //     },
        //     error: function(err) {
        //         $('#loader-nopd').hide()
        //         swal("Oops", `Gagal mengecek NOPD: ${err.responseJSON.message}`, 'error');
        //     }
        // });
        // saveResponseSalinanEsppt(statusSalinanEsppt, nopd, tahunpajak)

        // let kabkot = nopd.substring(2, 4);
        // let kecamatan = nopd.substring(4, 7);
        // await $('#kabkot').val(kabkot)
        // await $('#kabkot option:not(:selected)').attr('disabled', true);
        // await $('#kabkot').selectpicker('refresh')
        // await get_kecamatan();
        // await $('#kecamatan').val(kecamatan.toString())
        // await $('#kecamatan option:not(:selected)').attr('disabled', true);
        // await $('#kecamatan').selectpicker('refresh')
        // await get_kelurahan();
        // }

        async function saveResponseSalinanEsppt(status, nopd, tahunpajak) {
            $.ajax({
                url: `{{ url('wp/pelayanan/save_rejected_nopd_salinan_esppt') }}/`,
                type: 'POST',
                data: {
                    nopd,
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

        var isDokNew = false;
        function update_metode_penyampaian(obj) {
            if ( selectedSubPelayanan != ""){
                if (obj.value == 1) {
                    isDokNew = true;
                    add_dokumen_pelayanan(selectedSubPelayanan);
                    $('#buttonDoc').show();
                } else if (obj.value == 2) {
                    isDokNew = true;
                    add_alamat_pelayanan(selectedSubPelayanan);
                    $('#buttonDoc').hide();
                }
            }
        }

        $(document).ready(function () {$('#ttlpemecahan').hide();
        // Inisialisasi datepicker
        $('.datepicker').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            minDate: '2023-04-01',
            maxDate: moment().format('YYYY-MM-DD'),
            clearButton: true,
            time: false,
            clearText: 'Bersihkan',
            cancelText: 'Batal',
            nowButton: true,
            nowText: 'Hari Ini'
        });

        $('#ttlpemecahan').hide();
        $('#pelayanansubid').on('change', function () {
            let val = $(this).val();
            try {
                let valArray = val.split('|');
                let lengthArray = valArray.length;

                let valueSubPel = valArray[lengthArray - 1];

                if(valueSubPel === '1400201') {
                    $('#ttlpemecahan').show();
                    var curentUrl      = window.location.href;
                    let url =  curentUrl.replace("tambah-pelayanan", "download_template_spop");
                    let fileName = "template_spop.xlsx";
                    let finaleUrl = url+"/"+fileName
                    // $('#btndownloadspolspop').attr("href", finaleUrl)
                    //add hrf on button;
                } else {
                    $('#ttlpemecahan').hide();
                }
            } catch (e) {

            }
        });
        });

        function loadDoc(){
            isDokNew = false;
            edit_dokumen_pelayanan(selectedSubPelayanan);
        }

        var filePendukung = [];
        function viewPrevDoc(obj, isUrl){
            if(isUrl)
                window.open(obj, "_blank");
            else {
                var addr = $('#'+obj.id).html();
                console.log(addr);
                window.open(URL.createObjectURL(addr), "_blank");
            };
        }

        function add_alamat_pelayanan(obj) {
            // 2 API call, alamat + document
            var kd_dati2 = $('#kabkot').val();
            var kd_kecamatan = $('#kecamatan').val();
            var kd_kelurahan = $('#kelurahan').val();

            if (kd_kecamatan == '--Pilih Kecamatan--') {
                alert("Kecamatan Belum Dipilih");
                reset_data_pendukung();
                return false;
            }
            if (kd_kelurahan == '--Pilih kelurahan--') {
                alert("Kelurahan Belum Dipilih");
                reset_data_pendukung();
                return false;
            }

            $.ajax({
                type: 'GET',
                dataType: 'json',
                url: `{{ url('wp/pelayanan/get_kantor_pelayanan') }}`,
                data: {
                    kabkota: kd_dati2,
                    kecamatan: kd_kecamatan,
                    kelurahan: kd_kelurahan
                },
                success: function(kantor) {
                    $('#data-pendukung').empty(); //bersihin html jenis dokumen
                    let html = '';
                    html += '<div class="col-xs-8">';
                    html += '<p class="m-b-10 font-bold">Silakan kirim dokumen ke alamat berikut ini:</p>';
                    html += '<p class="m-b-10 font-bold">' + kantor.unitkerja + '</p>';
                    html += '<p class="m-b-10 font-bold">' + kantor.namalokasi + '</p>';
                    html += '<p class="m-b-10 font-bold">' + kantor.alamat + '</p>';
                    html += '<p class="m-b-10 font-bold"> Telp: ' + kantor.telp + ' Fax: ' + kantor.fax +
                        '</p>';
                    html += '</div>';
                    html += '<br><br>';
                    $('#data-pendukung').append(html);
                    $.ajax({
                        type: 'GET',
                        dataType: 'json',
                        url: `{{ url('wp/pelayanan/get_list_dokumen/${obj}') }}`,
                        success: function(datas) {
                            let data = datas.pendukung
                            for (var i = 0; i < data.length; i++) {
                                html = '';
                                html += '<div class="row clearfix data-pendukung">';
                                html += '<div class="col-xs-8">';
                                html += '<p class="m-b-10 font-bold" style="margin-left: 5%"> ' + (+
                                    i + 1) + '. ' + data[i].dokumen + '</p>';
                                html += '<span id="filename-dokumen-pendukung' + data[i].dokumenid +
                                    '"> </span>';
                                html += '</div>';
                                html += '</div>';
                                $('#data-pendukung').append(html);
                            }
                        },
                        error: function(err) {
                            swal("Oops",
                                `Gagal mengambil data jenis dokumen: ${err.responseJSON.message}`,
                                'error');
                        }
                    });
                },
                error: function(err) {
                    swal("Oops", `Gagal mengambil data kantor pelayanan: ${err.responseJSON.message}`, 'error');
                }
            });
        }

        // Old Change jenis_pelayananan
        function add_dokumen_pelayanan(obj) {
            $.ajax({
                type: 'GET',
                dataType: 'json',
                url: `{{ url('wp/pelayanan/get_list_dokumen/${obj}') }}`,

                success: function(data) {
                    $('#data-pendukung').empty(); //bersihin html jenis dokumen
                    let html = '';
                    html += '<br><br>';
                    $('#data-pendukung').append(html);
                    const dataPendukung = data["pendukung"];
                    const prevDataPendukung = data["prevDataPendukung"];
                    const prevNoPermohonan = data["prevNoPermohonan"];
                    const noUser = data["noUser"];
                    for (var i = 0; i < dataPendukung.length; i++) {
                        var $required = (dataPendukung[i].mandatory) == 1 ? 'required' : '';
                        var $required_span = (dataPendukung[i].mandatory) == 1 ?
                            '<span class="col-red">*</span>' : '';

                        var fileDownload;
                        var linkDownload;
                        fileDownload = dataPendukung[i].file_download;

                        if (fileDownload != null && fileDownload.includes("http")) {
                            linkDownload = "(<a href='"+fileDownload;
                        } else {
                            linkDownload = "(<a href='{{ url('documents/') }}/"+dataPendukung[i].file_download;
                        }

                        var $template = (dataPendukung[i].flag_download) == 1 ? linkDownload+"' target='_blank'>" + "Unduh Template Disini" + "</a>)" : "";
                        let prevDokumen = '';
                        let linkPrevDokumen = '';
                        let prevData = '';
                        // alert(dataPendukung[i].file_download);

                        if (prevDataPendukung !== null) {
                            if (prevDataPendukung[i] && prevDataPendukung[i].lampiran_dokumen !== null) {
                                if (prevDataPendukung[i].lampiran_dokumen.includes("HCP://")) {
                                    prevDokumen = prevDataPendukung[i].lampiran_dokumen.replace("HCP://", "");
                                    linkPrevDokumen =
                                        `{{ url('wp/pelayanan/download_dokumen/${prevDokumen}') }}`
                                    prevData =
                                        `(<a href=${linkPrevDokumen} target='_blank'>"${prevDokumen}"</a>)`;
                                } else {
                                    prevDokumen = prevDataPendukung[i].lampiran_dokumen;
                                    linkPrevDokumen =
                                        `{{ url('imagespelayanan/WP/${noUser}depepe/${prevNoPermohonan}/${prevDokumen}') }}`
                                    prevData =
                                        `(<a href=${linkPrevDokumen} target='_blank'>"${prevDokumen}"</a>)`;
                                }
                            }

                        }

                        html = '';
                        html += '<div class="row clearfix data-pendukung">';
                        html += '<div class="col-xs-1">';
                        html +=
                            '<img src="{{ asset('images/no-image.jpg') }}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung' +
                            dataPendukung[i].dokumenid +
                            '" style="max-width: 60%; max-height: 60px; cursor: pointer;" onclick="upload_dokumen_pendukung(' +
                            dataPendukung[i].dokumenid + ');">';
                        html += '<input type="file" name="imagedokumenpendukung' + dataPendukung[i].dokumenid +
                            '" id="imagedokumenpendukung' + dataPendukung[i].dokumenid +
                            '" style="display: none;" accept="image/*;capture=camera" ' + $required + ' />';
                        html += '</div>';
                        html += '<div class="col-xs-6">'

                        html += '<p class="m-b-10 font-bold"> ' + dataPendukung[i].dokumen + ' ' +
                            $required_span + ' ' + $template + '</p>';
                        html += '<span id="filename-dokumen-pendukung' + dataPendukung[i].dokumenid +
                            '"> </span>';
                        html += '</div>';
                        // html +=    '<div class="col-xs-3" />'

                        html += '</div>';

                        $('#data-pendukung').append(html);
                    }
                },
                error: function(err) {
                    swal("Oops", `Gagal mengambil data jenis dokumen: ${err.responseJSON.message}`, 'error');
                }
            });
        }
        // $("#nopd").addClass('only-number')
        //     .val("").prop('type', 'text').attr('maxlength', 18).attr('minlength', 18).prop('autocomplete',"off").attr('onKeyup', 'if (this.value.length >= 18) checkKompensasiPergub60(this);');


        // $("#nama").val("").prop('type', 'text').prop('autocomplete',"off").attr('onKeyup', 'ceknikwp();');

        // $("#nikpemohon").addClass('only-number')
        //                 .val("").prop('type', 'text').attr('maxlength', 16).attr('minlength', 16)
        //                 .attr('onKeyup', 'if (this.value.length >= 16) ceknikwp();');
        $("#submit").prop('disabled', true);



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


            var jnsSubpelayanan = $('#pelayanansubid').val();
            var jnsArr = jnsSubpelayanan.split('|');
            var jnsValue = jnsArr[jnsArr.length - 1];
            jnsPelayanan = $('#pelayananid').val()+jnsValue;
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

                    if(jenis == "cek_nik_wp") {
                        if(data.valid) {
                            var cek_pela1 = $('#pelayanansubid').val();
                            if (cek_pela1 == '14007|14|14|7|1400714' || cek_pela1 == '14007|13|14|7|1400713') {
                                // aksi jika kondisi terpenuhi
                            } else {
                                $('#statusnik').val('1');
                                $("#submit").prop('disabled', false);
                                $('#modal-loader').modal('hide');
                            }

                            swal(data.message, "", "success");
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
                            var cek_pela2 = $('#pelayanansubid').val();
                            if (cek_pela2 == '14007|14|14|7|1400714' || cek_pela2 == '14007|13|14|7|1400713') {
                                // aksi jika kondisi terpenuhi
                            } else {
                                $('#statusnik').val('1');
                                $("#submit").prop('disabled', false);
                                $('#modal-loader').modal('hide');
                            }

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

        async function set_alamat(nopd) {
            $('#modal-loader-setdata').modal('show');
            $('#alamat_objek').val('');
            $('#rt_objek').val('');
            $('#rw_objek').val('');
            $('#kecamatan').empty();
            $('#kabkot').empty();
            $('#kelurahan').empty();
            let tahunan = $('#tahun_pajak').val();
            await $.ajax({
                type: "POST",
                dataType: 'json',
                data: {_token: '{{ csrf_token() }}', nopd:nopd},
                url: "{{ url('wp/pbb/pelayanan/set_alamat') }}",
                success: function(data) {
                    console.log(data);
                        $('#modal-loader-setdata').modal('hide');
                        if ( data[3] != ""){
                            // let jalan = data[3].split(':');
                            // let rt1 = jalan[2].replace('RW','');
                            // let rt2 = rt1.replace(' ','');
                            // let rt = rt2.replace(' ','');
                            // let rw = jalan[3].replace(' ','');
                            $('#alamat_objek').val(data[3]);
                            $('#rt_objek').val(data[4]);
                            $('#rw_objek').val(data[5]);
                        }
                        $('#kabkot').html(data[0]);
                        $('#kabkot option[value=""]').remove();
                        $('#kabkot').selectpicker('refresh');
                        $('#kecamatan').html(data[1]);
                        $('#kecamatan option[value=""]').remove();
                        $('#kecamatan').selectpicker('refresh');
                        $('#kelurahan').html(data[2]);
                        $('#kelurahan option[value=""]').remove();
                        $('#kelurahan').selectpicker('refresh');
                },
                error: function(data) {
                    console.log(data);
                    $('#modal-loader-setdata').modal('hide');
                }
            });

        }

        function degradasi() {
            $('#modal-loader-setdata').modal('show');
            var tahunan = $('#tahun_pajak').val();
            var nik_pemohon = $('#nikpemohon').val();
            $('#degradasi').show();
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {_token: '{{ csrf_token() }}', tahunan: tahunan, nik_pemohon: nik_pemohon},
                url: "{{ url('wp/pbb/pelayanan/degradasi') }}",
                success: function(data) {
                    console.log(data);
                    if(data.status == 2){
                        $('#modaldegradasi tbody').empty();
                        $('#footer-degradasi').empty();
                        var $tableBody = $('#modaldegradasi tbody');
                        var nop_pbb = data.nop_pbb.replace(/[\[\]"\\"]/g, '');
                        var nik = data.nik_npwp.replace(/[\[\]"\\"]/g, '');
                        var tahun_pajak = data.tahun_pajak.replace(/[\[\]"\\"]/g, '');
                        var objek = data.objek.replace(/[\[\]"\\"]/g, '');
                        arr_nik = nik.split(',');
                        arr_nop_pbb = nop_pbb.split(',');
                        arr_tahun_pajak = tahun_pajak.split(',');
                        arr_objek = objek.split(',');
                        console.log(nik);
                        var tahun_pajak = data.tahun_pajak.replace(/[\[\]"\\"]/g, '');
                        for (var i = 0; i < arr_nik.length; i++) {
                            var $row = $('<tr>');
                            $row.append($('<td>').text(arr_nik[i]));
                            $row.append($('<td>').text(arr_nop_pbb[i]));
                            $row.append($('<td>').text(arr_tahun_pajak[i]));
                            $row.append($('<td>').text(arr_objek[i]));
                            $tableBody.append($row);
                        }
                        if(arr_nik.length >= 3){
                            $('#footer-degradasi').text('*Anda telah melakukan permohonan pengurangan 3 kali. Anda sudah tidak bisa melakukan permohonan lagi.');
                            $('#statusnik').val('0');
                            $("#submit").prop('disabled', true);
                        } else {
                            $('#objek_ke option[value=0]').attr('disabled', 'disabled');
                            $('#objek_ke option[value=1]').removeAttr('disabled')
                            $('#objek_ke option[value=2]').removeAttr('disabled')
                            $('#objek_ke option[value=3]').removeAttr('disabled')
                            $('#statusnik').val('1');
                            $("#submit").prop('disabled', false);
                            var obj1 = 0;
                            var obj2 = 0;
                            var obj3 = 0;
                            for (var i = 0; i < arr_objek.length; i++) {
                                if (arr_objek[i] == '1') {
                                    obj1 = 1;
                                } else if (arr_objek[i] == '2') {
                                    obj2 = 1;
                                } else if (arr_objek[i] == '3') {
                                    obj3 = 1;
                                }
                            }
                            $('#degradasi').show();
                            if (obj1 == 1) {
                                $('#objek_ke option[value=1]').attr('disabled', 'disabled');
                            }
                            if (obj2 == 1) {
                                $('#objek_ke option[value=2]').attr('disabled', 'disabled');
                            }
                            if (obj3 == 1) {
                                $('#objek_ke option[value=3]').attr('disabled', 'disabled');
                            }

                            $('#objek_ke').selectpicker('refresh');

                        }
                        if(arr_nik.length >= 1){
                            $('#modaldegradasi').modal('show');
                        }


                    }
                    else {
                            $('#statusnik').val('1');
                            $("#submit").prop('disabled', false);
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseText);
                    $('#modal-loader-setdata').modal('hide');
                }
            });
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
                    $('#kecamatan').html(data);
                    $('#kecamatan').selectpicker('refresh');
                    //alert(data);
                    // get_kelurahan();
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }

        async function get_kelurahan() {
            var kd_dati2 = $('#kabkot').val();
            var kd_kecamatan = $('#kecamatan').val();
            var kd_kelurahan = $('#kelurahan').val();

            await $.ajax({
                type: "POST",
                data: {
                    kd_dati2: kd_dati2,
                    kd_kecamatan: kd_kecamatan,
                    _token: '{{ csrf_token() }}',
                },
                url: "{{ url('get_mst_kelurahan') }}",
                success: function(data) {
                    $('#kelurahan').html(data);

                    $('#kelurahan').selectpicker('refresh');
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }

        function upload_dokumen_pendukung(id) {
            $("#imagedokumenpendukung" + id).trigger("click");
            $("#imagedokumenpendukung" + id).change(function() {
                readURL(this, id)
            })
        }

        function prev_dokumen_pendukung(cb, id, doc) {
            // console.log(id);
            // console.log(doc.path_file);
            if (cb.checked) {
                // remove required
                // $('#imagedokumenpendukung' + id).required = false; // doesnt work
                document.getElementById("imagedokumenpendukung" + id).required = false;
            } else {
                // add required
                // $('#imagedokumenpendukung' + id).required = true;
                document.getElementById("imagedokumenpendukung" + id).required = true;
            }
        }


        $(function() {
            // global variable
            var selectedSubPelayanan;
            document.getElementById("metode-data-pendukung-id").disabled = true;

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
                submitHandler: function(form,event) {
                    // event.preventDefault();
                    $('#modal-loader').modal('show');
                    var select_metode_penyampaian = $('#metode-data-pendukung-id').val();
                    var kd_kecamatan = $('#kecamatan').val();
                    if (kd_kecamatan == '--Pilih Kecamatan--') {
                        $('#modal-alert').modal('show');
                        return false;
                    }

                    // if (validKompensasiPergub60 == false) {
                    //     swal("Gagal", `Periksa kembali inputan NOP anda`, 'error');
                    //     return false;
                    // }

                    // if (validSalinanEsppt == false) {
                    //     swal("Gagal", `Periksa kembali inputan NOP anda`, 'error');
                    //     return false;
                    // }

                    var kd_kelurahan = $('#kelurahan').val();
                    if (kd_kelurahan == '--Pilih kelurahan--') {
                        alert("Kelurahan Belum Dipilih");
                        $('#modal-alert').modal('show');
                        return false;
                    }
                    let nama_sk = $('#nama_sk').val();
                    let no_sk_wp = $("#no_sk").val();
                    let jnsPelayanan = $("#pelayananid").val();
                    if (jnsPelayanan === '14|15|14015'){
                        if(no_sk_wp == ""){
                            alert("Nomor SK Belum Diisi");
                            $('#modal-alert').modal('show');
                        }else if(nama_sk == ""){
                            alert("Nama Yang Tertera Pada SK Belum Diisi");
                            $('#modal-alert').modal('show');
                        }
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
                    // $('#modal-loader').modal({
                    //     backdrop: 'static',
                    //     keyboard: false
                    // });
                    if(isDokNew)
                        $("#prevDocument").val("");
                    else
                        $("#prevDocument").val(JSON.stringify(prevDocument));

                    let pelayanansubid = $("#pelayanansubid").val();
                    let tahun = $("#tahun_pajak").val();
                    let nopd = $("#nopd").val();
                    var tgl_download = $('#downloadDate').val();
                    var penerima_sppt = $('#penerima_sppt').val();
                    $.ajax({
                        type: "POST",
                        dataType: 'json',
                        data: {_token: '{{ csrf_token() }}', pelayanansubid:pelayanansubid, tahun:tahun, nopd:nopd, tgl_download:tgl_download, penerima_sppt:penerima_sppt},
                        url: "{{ url('wp/pbb/pelayanan/validasi') }}",
                        success: function(data) {
                            var statusnik = $('#statusnik').val();
                            if(data == 1 && statusnik == 1){
                            submit_pel();
                            } else if(data == 2){
                                $('#modal-loader').modal('hide');
                                $('#modaldownload').modal('show');
                                return false;
                            }
                            else{
                                $('#modal-loader').modal('hide');
                                swal("Gagal", data, "error");
                                return false;
                            }
                            },
                        error: function(data) {
                            return false;
                        }
                    });
                    // form.submit();
                }
            });

            get_kecamatan();
            get_kelurahan();
        });

        function validasi(){
            $('#modal-loader').modal('show');
            let pelayanansubid = $("#pelayanansubid").val();
                    let tahun = $("#tahun_pajak").val();
                    let nopd = $("#nopd").val();
                    var tgl_download = $('#downloadDate').val();
                    var penerima_sppt = $('#penerima_sppt').val();
                    $.ajax({
                        type: "POST",
                        dataType: 'json',
                        data: {_token: '{{ csrf_token() }}', pelayanansubid:pelayanansubid, tahun:tahun, nopd:nopd, tgl_download:tgl_download, penerima_sppt:penerima_sppt},
                        url: "{{ url('wp/pbb/pelayanan/validasi') }}",
                        success: function(data) {
                            var statusnik = $('#statusnik').val();
                            if(data == 1 && statusnik == 1){
                            submit_pel();
                            } else if(data == 2){
                                $('#modal-loader').modal('hide');
                                $('#modaldownload').modal('show');
                                return false;
                            }
                            else{
                                $('#modal-loader').modal('hide');
                                swal("Gagal", data, "error");
                                return false;
                            }
                            },
                        error: function(data) {
                            return false;
                        }
                    });
        }

        function submit_pel() {
            var formData = new FormData($('#form-pelayanan')[0]);
            var tgl_download = $('#downloadDate').val();
            var penerima_sppt = $('#penerima_sppt').val();
            formData.append('penerima_sppt', penerima_sppt); // Tambahkan data penerima_sppt ke formData
            formData.append('tgl_download', tgl_download); // Tambahkan data tgl_download ke formData

            $.ajax({
                type: "POST",
                contentType: false,
                cache: false,
                processData: false,
                enctype: 'multipart/form-data',
                url: "{{ url('wp/pbb/simpan_pelayanan') }}",
                data: formData,
                success: function(data) {
                    $('#modal-loader').modal('hide');
                    swal({
                        title: "Sukses",
                        text: "Permohonan berhasil dibuat",
                        type: "success",
                        confirmButtonColor: "#33b5e5"
                    }, function(isConfirm) {
                        window.location.href = "{{ url('wp/pbb/index') }}";
                    });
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

        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;

            return true;
        }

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
                $('#nama_pemohon_asing').prop('required', false);
                $('#nama').val('');
                $('#nikpemohon').val('');
                $('#statusnik').val('');
                $("#submit").prop('disabled', true);
                $("#nama").on("change", function(event) {
                ceknikwp('cek_nik_wp');
                } );
                $('#namapemohon').show();
                $('#namaasing').hide();
            }  else if (jnsPemohon === '2') {
                $('#divniorapemohonasing').show();
                $('#divnpwppemohon').hide();
                $('#divnikpemohon').hide();
                $('#niorapemohon').prop('required', true);
                $('#nama_pemohon_asing').prop('required', true);
                $('#nikpemohon').prop('required', false);
                $('#npwppemohon').prop('required', false);
                $('#nama').prop('required', false);
                $('#nama').val('');
                $('#niorapemohon').val('');
                $('#statusnik').val('1');
                $("#submit").prop('disabled', false);
                $('#namaasing').show();
                $('#namapemohon').hide();
            } else {
                $('#divnpwppemohon').show();
                $('#divnikpemohon').hide();
                $('#divniorapemohonasing').hide();
                $('#niorapemohon').prop('required', false);
                $('#nama_pemohon_asing').prop('required', false);
                $('#nikpemohon').prop('required', false);
                $('#npwppemohon').prop('required', true);
                $('#nama').val('');
                $('#nikpemohon').val('');
                $('#statusnik').val('');
                $("#submit").prop('disabled', true);
                $("#nama").off("change");
                $("#nama").removeAttr("onchange");
                $('#namaasing').hide();
                $('#namapemohon').show();
            };
        }

        var prevDocument = [];
        function edit_dokumen_pelayanan(obj) {
            let jnsPemohon = $("#kriteria_wp").val();
            if (jnsPemohon === '0'){
                var id = $('#nikpemohon').val();
                var msgId = "NIK Tidak boleh kosong"
            } else if (jnsPemohon === '2'){
                var id = $('#niorapemohon').val();
                var msgId = "NIORA Tidak boleh kosong"
            } else {
                var id = $('#npwppemohon').val();
                var msgId = "NPWP Tidak boleh kosong"
            }
            if (id == "") {
                // alert("Tidak ada dokumen sebelumnya");
                swal("Gagal", msgId, 'error');
                reset_data_pendukung();
                return false;
            }

            $('#modal-loader-setdata').modal('show');
            $.ajax({
                type: 'GET',
                dataType: 'json',
                url: `{{ url('wp/pelayanan/get_prev_dokumen') }}`+'/'+id+'/'+selectedSubPelayanan,
                success: function(data) {
                    $('#data-pendukung').empty(); //bersihin html jenis dokumen
                    let html = '';
                    html += '<br><br>';
                    $('#data-pendukung').append(html);

                    filePendukung = data["filePendukung"];
                    const dataPendukung = data["filePendukung"];
                    prevDocument = dataPendukung;

                    var $required = '', $required_span = '', $splj = '', url = '', fileNm = '';

                    for (var i = 0; i < dataPendukung.length; i++) {
                        $required = (dataPendukung[i].mandatory) == 1 ? 'required' : '';
                        $required_span = (dataPendukung[i].mandatory) == 1 ?
                            '<span class="col-red">*</span>' : '';
                        $splj = '';
                        var FileNmArr = dataPendukung[i].nama_file.split("/");
                        fileNm = FileNmArr.slice(-1)[0];
                        url = "{{url('')}}/wp/pelayanan/download_dokumen/"+fileNm;
                        // alert(url);
                        if($.trim(fileNm) != '' && $.trim(fileNm) != 'none'){
                            // $splj = `<br/><a onclick="viewPrevDoc('`+url+`', true);" href='#'>Lihat dokumen terdahulu</a>`;
                            $splj = `<br/><a href='`+url+`'>Lihat dokumen terdahulu</a>`;
                            $required = '';
                        } else {
                            $splj = `<br/><span class="col-red">Tidak ada dokumen sebelumnya</span>`;
                        };

                        html = '';
                        html += '<div class="row clearfix data-pendukung">';
                        html += '<div class="col-xs-1">';
                        html +=
                            '<img src="'+noImage+'" class="img-responsive thumbnail" id="display-image-dokumen-pendukung' +
                            dataPendukung[i].id_template_dok_pel +
                            '" style="max-width: 60%; max-height: 60px; cursor: pointer;" name="use_prev_document[]" onclick="upload_dokumen_pendukung(' +
                            dataPendukung[i].id_template_dok_pel + ');">';

                        html += '<input type="file" name="imagedokumenpendukung' + dataPendukung[i].id_template_dok_pel +
                            '" id="imagedokumenpendukung' + dataPendukung[i].id_template_dok_pel +
                            '" style="display: none;" accept="image/*;capture=camera" ' + $required + ' />';

                        html += '</div>';
                        html += '<div class="col-xs-6">'
                        html += '<p class="m-b-10 font-bold"> ' + dataPendukung[i].lampiran_dokumen + ' ' +
                            $required_span + ' ' + $splj + '</p>';
                        //html += '<u><span style="cursor;" class="viewNewDok" id="filename-dokumen-pendukung' + dataPendukung[i].id_template_dok_pel + '"> </span></u>';

                        html += `<a id="filename-dokumen-pendukung` + dataPendukung[i].id_template_dok_pel + `" onclick="viewPrevDoc(this, false);" href='#'></a>`;



                        //<u><span style="cursor;" class="viewNewDok" id="filename-dokumen-pendukung' + dataPendukung[i].id_template_dok_pel + '"> </span></u>';

                        html += '</div>';
                        html +=    '<div class="col-xs-3" />'

                        $('#data-pendukung').append(html);
                        $('#modal-loader-setdata').modal('hide');
                    }
                },
                error: function(err) {
                    $('#modal-loader-setdata').modal('hide');
                    swal("Gagal", `Gagal mengambil data history dokumen sebelumnya`, 'error');
                }
            });
        }
        function toggleInputs() {
            var checkbox = document.getElementById('unduhCheckbox');
            var penerimaInput = document.getElementById('download_sppt');

            if (checkbox.checked) {
                penerimaInput.style.display = 'block';
            } else {
                penerimaInput.style.display = 'none';
            }
        }

        function isInputTotalPemecahan() {
            let valuePemecahan = $('#totalpemecahan').val()
            if (valuePemecahan === '' || valuePemecahan === null || valuePemecahan < 2) {
                $('#totalpemecahan').val(2)
            }

            if (valuePemecahan > 50) {
                $('#totalpemecahan').val(50)
            }
            var curentUrl      = window.location.href;
            let url =  curentUrl.replace("tambah-pelayanan", "download_template_spop");
            let fileName = "template_spop.xlsx";
            let finaleUrl = url+"/"+fileName
            // $('#btndownloadspolspop').attr("href", finaleUrl)
        }
     </script>
@endpush
