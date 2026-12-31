@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-20">Detail Permohonan Layanan</h1>
    </div>
</div>
@endsection

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h4 style="text-align: center;">Nomor Pelayanan : {{ $dataMPelayanan->no_pelayanan }}
                    <span style="text-align: center; font-size: 18px; margin-top: 10px; display: inline-block;" name="no_pelayanan" id="no_pelayanan"></span>
                </h4>
                @if ($satuan_disposisi)
                    <h5><p style="color: red">Status Permohonan : Disposisi Pimpinan / {{$satuan_disposisi}}</p></h5>
                @endif
                <hr>
                    @csrf
                    <h4>I. Identitas Pemohon :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                        <tr>
                            <td>Kriteria WAJIB PAJAK</td>
                            <td>
                                <div class="input-group">
                                <h5>{{ $dataMPelayanan->jenis_pemohon == 0 ? 'Orang Pribadi' : ($dataMPelayanan->jenis_pemohon == 1 ? 'Badan' : 'Orang Pribadi (Warga Negara Asing)') }}</h5>

                                </div>
                                @if($showNik)
                                    @if($dataMPelayanan->jenis_pemohon == 2)
                                        <div class="input-group">
                                            <label class="form-label">NIORA </label>
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control"  id="niorapemohon" name="niorapemohon" value="{{ $dataMPelayanan->nik_npwp_pemohon }}" placeholder="NIORA Pemohon" readonly>
                                            </div>
                                        </div>
                                    @else
                                    <div class="input-group">
                                        <label class="form-label">Nomor Induk Kependudukan (NIK)</label>
                                        <div class="form-line">
                                            <input type="text" style="text-transform:uppercase" class="form-control"  id="nikpemohon" name="nikpemohon" value="{{ $dataMPelayanan->nik_npwp_pemohon }}" placeholder="NIK Pemohon" readonly>
                                        </div>
                                    </div>
                                    @endif
                                @else
                                <div style="display:none">
                                    <label class="form-label">Nomor Pokok WAJIB PAJAK (NPWP)</label>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input type="text" style="text-transform:uppercase" class="form-control" id="npwppemohon" name="npwppemohon" value="{{ $dataMPelayanan->nik_npwp_pemohon }}" onKeyPress="return isNumberKey(event);" placeholder="NPWP Pemohon" readonly>
                                        </div>
                                    </div>
                                </div>
                                @endif

                            </td>
                        </tr>
                        <tr>
                            <th width="150">Nama Pemohon</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="nama" id="nama" placeholder="Nama WAJIB PAJAK" value="{{ $dataMPelayanan->nama_pemohon }}" maxlength="100" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @if($dataMPelayanan->id_jenis_pelayanan == '14015')
                        <tr>
                        <td>
                            <div id="status_wp" class="input-group">
                                <!-- <label class="form-label">Presentase Pengurangan (%) <span
                                        class="col-red">*</span></label> -->
                                <th width="150">Status Wajib pajak</th>
                                <div class="form-line">
                                    <input readonly type="text" class="form-control" name="status_wp" id="status_wp" maxlength="200" value="{{ $status_wp }}" >

                                </div>
                            </div>
                        </td>
                        </tr>
                        @if($dataMPelayanan->status_wp == '0')
                        <tr>
                            <td>
                                <div id="hubungan_wp" class="input-group">
                                    <!-- <label class="form-label">Presentase Pengurangan (%) <span
                                            class="col-red">*</span></label> -->
                                    <th width="150">Hubungan Dengan Wajib Pajak</th>
                                    <div class="form-line">
                                        @if($dataMPelayanan->id_hubungan_wp == '1')
                                            <input readonly type="text" class="form-control" name="hubungan_wp" id="hubungan_wp" maxlength="200" value="Suami">
                                        @elseif ($dataMPelayanan->id_hubungan_wp == '2')
                                            <input readonly type="text" class="form-control" name="hubungan_wp" id="hubungan_wp" maxlength="200" value="Istri">
                                        @elseif ($dataMPelayanan->id_hubungan_wp == '3')
                                            <input readonly type="text" class="form-control" name="hubungan_wp" id="hubungan_wp" maxlength="200" value="Anak">
                                         @elseif ($dataMPelayanan->id_hubungan_wp == '4')
                                            <input readonly type="text" class="form-control" name="hubungan_wp" id="hubungan_wp" maxlength="200" value="Cucu">
                                        @endif
                                    </div>
                                </div>
                            </td>
                            </tr>
                            @endif
                        <td>
                            <div id="no_sk_wp" class="input-group">
                                <!-- <label class="form-label">Presentase Pengurangan (%) <span
                                        class="col-red">*</span></label> -->
                                <th width="150">Nomor SK Wajib Pajak</th>
                                <div class="form-line">
                                    <input readonly type="text" class="form-control" name="no_sk_wp" id="no_sk_wp" maxlength="200" value="{{ $no_sk_wp}}" >

                                </div>
                            </div>
                        </td>
                        <td>
                            <div id="nama_sk" class="input-group">
                                <!-- <label class="form-label">Presentase Pengurangan (%) <span
                                        class="col-red">*</span></label> -->
                                <th width="150">Nama Yang Tertera Pada SK</th>
                                <div class="form-line">
                                    <input readonly type="text" class="form-control" name="nama_sk" id="nama_sk" maxlength="200" value="{{ $nama_sk_wp}}" >

                                </div>
                            </div>
                        </td>
                        @endif
                        <tr>
                            <th width="150">Alamat WAJIB PAJAK</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="alamat" id="alamat" value="{{ $dataMPelayanan->alamat_pemohon }}" maxlength="200" placeholder="ALAMAT WAJIB PAJAK" readonly>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        RT
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="rt" id="rt" onKeyPress="return isNumberKey(event);" maxlength="3" value="{{ $dataMPelayanan->rt_pemohon }}" placeholder="RT WAJIB PAJAK" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        RW
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="rw" id="rw" onKeyPress="return isNumberKey(event);" maxlength="3" value="{{ $dataMPelayanan->rw_pemohon }}" placeholder="RW WAJIB PAJAK" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Provinsi</td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="propinsi_wp" id="propinsi_wp" value="{{ $dataMPelayanan->prop_pemohon }}" maxlength="50" placeholder="Provinsi WAJIB PAJAK" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kota/Kab. Adm</td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="kabkot_wp" id="kabkot_wp" value="{{ $dataMPelayanan->dati2_pemohon }}" maxlength="50" placeholder="Kota/Kabupaten WAJIB PAJAK" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kecamatan</td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="kecamatan_wp" id="kecamatan_wp" value="{{ $dataMPelayanan->kec_pemohon }}" maxlength="50" placeholder="Kecamatan WAJIB PAJAK" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kelurahan</td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="kelurahan_wp" id="kelurahan_wp" maxlength="50" value="{{ $dataMPelayanan->kel_pemohon }}" placeholder="Kelurahan WAJIB PAJAK" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        </div>
                    </div>

                    <h4>II. Data Objek Pajak :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                        <tr>
                            <th width="150">NPWPD (Nomor Pokok WAJIB PAJAK Daerah)</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="npwpd" id="npwpd" maxlength="50" placeholder="NPWPD" value="{{ $dataMPelayanan->npwpd_pemohon }}" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">NOP PBB</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nopd" id="nopd" maxlength="50" placeholder="NOPD" value="{{ $dataMPelayanan->nopd_pemohon }}" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Tahun Pajak</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="tahun_pajak" id="tahun_pajak" maxlength="50" placeholder="NOPD" value="{{ $dataMPelayanan->tahun_pajak }}" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Nomor Ketetapan</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="no_ketetapan" id="no_ketetapan" maxlength="50" value="{{ $dataMPelayanan->no_ketetapan_pemohon }}" placeholder="NOMOR KETETAPAN/NOMOR SKPD" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Nama Objek Pajak</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="nama_objek" id="nama_objek" maxlength="50" value="{{ $dataMPelayanan->nama_op }}" placeholder="Nama Objek Pajak" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Alamat Objek Pajak</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="alamat_objek" id="alamat_objek" value="{{ $alamatop }}" maxlength="200" placeholder="Alamat Objek Pajak" readonly>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        RT Objek
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="rt_objek" id="rt_objek" onKeyPress="return isNumberKey(event);" maxlength="3" value="{{ $data_rtop }}" placeholder="RT Objek Pajak" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        RW Objek
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="rw_objek" id="rw_objek" onKeyPress="return isNumberKey(event);" maxlength="3" value="{{ $data_rwop }}" placeholder="RW Objek Pajak" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Provinsi Objek</td>
                            <td>
                                <div class="input-group">
                                    <input type="text" style="text-transform:uppercase" class="form-control" value="DKI Jakarta" readonly>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kota/Kab. Adm</td>
                            <td>
                                <div class="input-group">
                                    <input type="text" style="text-transform:uppercase" class="form-control" value="{{kota($kd_dati2)}}" readonly>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kecamatan</td>
                            <td>
                                <div class="input-group">
                                    <input type="text" style="text-transform:uppercase" class="form-control" value="{{kecamatan($kd_dati2, $kd_kecamatan)}}" readonly>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kelurahan</td>
                            <td>
                                <div class="input-group">
                                    <input type="text" style="text-transform:uppercase" class="form-control" value="{{kelurahan($kd_dati2, $kd_kecamatan, $kd_kelurahan)}}" readonly>
                                </div>
                            </td>
                        </tr>
                        </div>
                    </div>




                    <h4>III. Pilih Jenis Pajak :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                        <tr>
                            <td>Jenis Pajak</td>
                            <td>
                                <div class="input-group">
                                        <select disabled name="jenispajakid" class="form-control show-tick" onchange="jenis_pajak_change_handler(this);" id="jenispajakid">
                                            @if(count($jenisPajak))
                                                @foreach($jenisPajak as $pajak)
                                                    <option value="{{$pajak->jns_pajak}}" {{ $dataMPelayanan->id_jenis_pajak == $pajak->jns_pajak ? 'selected="selected"' : '' }}>{{$pajak->jns_pajak}} - {{$pajak->nama_pajak}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                </div>
                            </td>
                        </tr>
                        </div>
                    </div>

                    <h4>IV. Pilih Jenis Pelayanan :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                            <tr>
                                <td>Jenis Pelayanan</td>
                                <td>
                                    <div class="input-group">
                                        <select disabled name="pelayananid" class="form-control show-tick" onchange="jenis_pelayanan_change_handler(this);" id="pelayananid">
                                            @if(count($jenis_pelayanan))
                                                @foreach($jenis_pelayanan as $layanan)
                                                    <option value="{{$layanan->id_jns_pelayanan}}" {{ $dataMPelayanan->id_jenis_pelayanan == $layanan->id_jns_pelayanan ? 'selected="selected"' : '' }}>{{$layanan->urut}} - {{$layanan->nama}}</option>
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

                    <h4>V. Jenis Sub Pelayanan :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                        <tr>
                            <th width="150">Jenis Sub Pelayanan</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input readonly type="text" class="form-control" name="jenissubpelayananid" id="jenissubpelayananid" maxlength="200" placeholder="SUB PELAYANANAN" value="{{ $nama_sub_pelayanan }}" >
                                    </div>
                                </div>
                            </td>
                            @if($dataMPelayanan->id_jenis_pelayanan == '14007')
                            <td>
                                <div id="presentase" class="input-group">
                                    <!-- <label class="form-label">Presentase Pengurangan (%) <span
                                            class="col-red">*</span></label> -->
                                    <th width="150">Presentase Pengurangan (%)</th>
                                    <div class="form-line">
                                        <input readonly type="text" class="form-control" name="presentase" id="presentase" maxlength="200" value="{{ $presentase_pengajuan }}" >

                                    </div>
                                </div>
                            </td>
                            <td>
                                <div id="degradasi" class="input-group">
                                    <!-- <label class="form-label">Presentase Pengurangan (%) <span
                                            class="col-red">*</span></label> -->
                                    <th width="150">Nomor urut permohonan NOPD:</th>
                                    <div class="form-line">
                                        <input readonly type="text" class="form-control" name="degradasi" id="degradasi" maxlength="200" value="{{ $objek_ke }}" >

                                    </div>
                                </div>
                            </td>
                            @endif
                            @if($dataMPelayanan->id_jenis_pelayanan == '14002')
                            <td>Total Pemecahan</td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input readonly type="text" class="form-control" name="totalpemecahan" id="totalpemecahan" maxlength="200" placeholder="Total Pemecahan" value="{{ $dataMPelayanan->total_pemecahan }}" >
                                    </div>
                                </div>
                            </td>
                            @endif
                        </tr>
                    </div>
                    <h4>VI. Data Pendukung</h4>
                    @if ($cek_srt != 'kosong')
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="{{ url("wp/pelayanan/download_permohonan_pbb/$dataMPelayanan->nama_file_srt/$dataMPelayanan->m_permohonan_id") }}" target="blank" class="btn btn-primary">Download Surat Permohonan</a>
                    @endif
                    @if ($cek_pyt != 'kosong')
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="{{ url("wp/pelayanan/download_pernyataan_pbb/$dataMPelayanan->nama_file_pernyataan/$dataMPelayanan->m_permohonan_id") }}" target="blank" class="btn btn-primary">Download Surat Pernyataan</a>
                    @endif
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="{{$link}}" target="blank" class="btn btn-primary">Cetak E-SPPT PBB</a>
                    <hr>
                    @if ($jenis_dokumen != 1 || $jenis_dokumen == null)
                    <div class="col-black">
                        <h6><p style="color: red">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Lampiran Data Pendukung Dikirim Melalui Kurir / Pos</p></h6><br>
                    </div>
                    @else

                        <div class="col-black">
                                            <h6>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Lampiran Data yang Anda Upload</h6><br>
                        </div>
                        @foreach ($dataPendukung as $pendukung)
                            <div class="row clearfix data-pendukung">
                                <div class="col-xs-1" align="center">
                                    <?php
                                        $src = asset('images/no-image.jpg');
                                        $href = '';
                                    ?>
                                    @if($pendukung->dokumen != null)
                                        @if($pendukung->id_jenis_pelayanan == 14)
                                                <?php $href = url('wp/pelayanan/download_dokumen/' . str_replace('HCP://', '', $pendukung->lampiran_dokumen)); ?>
                                        @elseif($pendukung->filetype == 'pdf')
                                            <?php $src = url('images/pdf.png') ?>
                                            @if(str_contains($pendukung->lampiran_dokumen, 'HCP://'))
                                                <?php $href = url('wp/pelayanan/download_dokumen/'. str_replace('HCP://', '', $pendukung->lampiran_dokumen)) ?>
                                            @else
                                            <?php $href = url('imagespelayanan/WP/'.auth()->user()->nik_npwp_nokehakiman.'depepe/'.substr($pendukung->path_file, strripos($pendukung->path_file, '/') + 1).'/'. $pendukung->lampiran_dokumen) ?>
                                            @endif
                                        @elseif($pendukung->filetype == 'xls' || $pendukung->filetype == 'xlsx')
                                            <?php $src = url('images/excel.png') ?>
                                            @if(str_contains($pendukung->lampiran_dokumen, 'HCP://'))
                                                <?php $href = url('wp/pelayanan/download_dokumen/'. str_replace('HCP://', '', $pendukung->lampiran_dokumen)) ?>
                                            @else
                                                <?php $href = url('imagespelayanan/WP/'.auth()->user()->nik_npwp_nokehakiman.'depepe/'.substr($pendukung->path_file, strripos($pendukung->path_file, '/') + 1).'/'. $pendukung->lampiran_dokumen) ?>
                                            @endif
                                        @else
                                            @if(str_contains($pendukung->lampiran_dokumen, 'HCP://'))
                                            <?php $src = $href = url('wp/pelayanan/download_dokumen/'. str_replace('HCP://', '', $pendukung->lampiran_dokumen)) ?>
                                                <?php $href = url('wp/pelayanan/download_dokumen/'. str_replace('HCP://', '', $pendukung->lampiran_dokumen)) ?>
                                            @else
                                                <?php $src = $href = url('imagespelayanan/WP/'.auth()->user()->nik_npwp_nokehakiman.'depepe/'.substr($pendukung->path_file, strripos($pendukung->path_file, '/') + 1).'/'. $pendukung->lampiran_dokumen) ?>
                                            @endif
                                        @endif
                                    @endif
                                    <img src="{{$src}}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung{{$pendukung->dokumenid}}"
                                    style="max-width: 40%; max-height: 40px; cursor: pointer;"
                                    onclick="upload_dokumen_pendukung('{{$pendukung->dokumenid}}');">
                                </div>
                                <div class="col-xs-11">
                                    @if($pendukung->mandatory == 1)
                                        <p class="m-b-10 font-bold"> {{$pendukung->dokumen}} <span class="col-red">*</span>  </p>
                                    @else
                                        <p class="m-b-10 font-bold"> {{$pendukung->dokumen}}  </p>
                                    @endif
                                    @if($pendukung->lampiran_dokumen != 'NULL')
                                        <span id="filename-dokumen-pendukung{{$pendukung->dokumenid}}"><a href="{{$href}}" target="_blank">{{str_replace('HCP://', '', $pendukung->lampiran_dokumen)}}</a></span>
                                    @else
                                        <!-- <span id="filename-dokumen-pendukung{{$pendukung->dokumenid}}">Lampiran Data Pendukung Dikirim Melalui Kurir / Pos</span>  -->
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @endif
                    <hr>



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
                <p>"Kolom bertanda () harus diisi!"</p>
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
<!-- DateTime Picker -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
@endpush


@push('script')
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<!-- Moment Plugin JS -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<!-- DateTime Picker -->
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<script>
    $( document ).ready( togglePemohon );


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
                    pelayananDropdown.append($("<option />").val(pelayanan.id_jns_pelayanan).text(pelayanan.nama));
                });
                pelayananDropdown.selectpicker('refresh');
            },
            error: function(err) {
                swal("Oops", `Gagal mengambil data jenis layanan: ${err.responseJSON.message}`, 'error');
            }
        });
    }


    function upload_dokumen_pendukung(id) {
        $("#imagedokumenpendukung" + id).trigger("click");
        $("#imagedokumenpendukung" + id).change(function() {
            readURL(this, id)
            // console.log(id);
        })
    }

    function get_kecamatan() {
        var kd_dati2 = $('#kabkot').val();
        // console.log(kd_dati2);
        $.ajax({
            type: "POST",
            data: {
                kd_dati2: kd_dati2,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kecamatan')}}",
            success: function(data) {
                console.log(data);
                $('#kecamatan').html(data);
                $('#kecamatan').val('{{$kd_kecamatan}}');
               // alert($('#kecamatan').val);
                $('#kecamatan').selectpicker('refresh');
                get_kelurahan();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function get_kelurahan() {
        var kd_dati2 = $('#kabkot').val();
        var kd_kecamatan = $('#kecamatan').val();
        $.ajax({
            type: "POST",
            data: {
                kd_dati2: kd_dati2,
                kd_kecamatan: kd_kecamatan,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('get_kelurahan')}}",
            success: function(data) {
                $('#kelurahan').html(data);
                $('#kelurahan').val('{{$kd_kelurahan}}');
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
                    $('#display-image-dokumen-pendukung' + id).attr('src', "{{asset('images/no-image.jpg')}}");
                } else {
                    if (input.files[0].size > 3145728) {
                        swal("Perhatian", "File yang di input tidak boleh lebih dari 3MB.", "error");
                    } else {
                        if (ext == 'xls' || ext == 'xlsx') {
                            $('#display-image-dokumen-pendukung' + id).attr('src', "{{asset('images/excel.png')}}");
                        } else if (ext == 'pdf') {
                            $('#display-image-dokumen-pendukung' + id).attr('src', "{{asset('images/pdf.png')}}");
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


    /*function readURL(input, id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                filename = $('#imagedokumenpendukung' + id).val();
                //console.log(filename);
                var parts = filename.split('.');
                alert(parts);
                var ext = parts[parts.length - 1];
                alert(ext);
                if (!isImage(ext)) {
                    alert('file yang di input tidak betul.')
                    $('#imagedokumenpendukung' + id).val('');
                    $('#display-image-dokumen-pendukung' + id).attr('src', "{{asset('images/no-image.jpg')}}");
                    //console.log("masuk disini");
                } else {
                    if (input.files[0].size > 1048576) {
                        swal("Perhatian", "File yang di input tidak boleh lebih dari 1MB.", "error");
                    } else
                    {
                        //alert("masuk disni");
                        filename = $('#imagedokumenpendukung' + id).val();
                        //alert("Bismilah");
                        //alert(filename);
                        console.log(filename);
                        $('#filename-dokumen-pendukung' + id).html(filename);
                    }
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    */




    $('#nikpemohon').inputmask('9999999999999999');
    $('#npwppemohon').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });


    function isNumberKey(evt)
    {
        var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;

        return true;
    }

    function togglePemohon() {
        let jnsPemohon = $("#kriteria_wp").val();
        $('#divnikpemohon').show();
        $('#divnpwppemohon').hide();
        if(jnsPemohon === '0') {
            $('#nikpemohon').prop('required',true);
            $('#npwppemohon').prop('required',false);
        } else {
            $('#divnpwppemohon').show();
            $('#divnikpemohon').hide();
            $('#nikpemohon').prop('required',false);
            $('#npwppemohon').prop('required',true);
        };
    }


    $(function() {
        $('#tgl_penyerahan').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            clearButton: true,
            weekStart: 1,
            time: false
        });

        $('#nikpembeli').inputmask('99.99.99.999999.9999', { placeholder: '__.__.__.______.____' });
        $('#npwppembeli').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });

        $('#form-pelayanan').validate({
            ignore: "",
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
        $('#kabkot').val('{{$dataMPelayanan->dati2_objek}}');
        $('#kabkot').selectpicker('refresh');
        get_kecamatan();
        get_kelurahan();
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
            //etc
            return true;
        }
        return false;
    }

</script>
@endpush
